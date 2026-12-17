<?php

// SPDX-FileCopyrightText: 2026 Alexandre Alapetite
// SPDX-License-Identifier: BSD-3-Clause

// Polyfill PHP 8.4+ `Dom\` classes approximated using legacy `DOM*` classes,
// and optional CSS selector API approximated using `GT\CssXPath` library.

declare(strict_types=1);

namespace Dom;

const HTML_NO_DEFAULT_NS = 2147483648;

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses -- Polyfilled `Dom\` classes best co-exist in this file.

// Hide from PHPStan to avoid divergent signature shapes of the legacy aliases,
// and also skip when legacy `ext-dom` is unavailable
if (!defined('__PHPSTAN_RUNNING__') && class_exists(\DOMDocument::class, false)) {
    if (\PHP_VERSION_ID >= 80300) {
        // The polyfilled classes that cannot use `registerNodeClass()`
        // (aliasing internal classes requires PHP 8.3+):
        class_alias(\DOMComment::class, 'Dom\Comment', false);
        class_alias(\DOMDocument::class, 'Dom\Document', false);
        class_alias(\DOMNode::class, 'Dom\Node', false);
        class_alias(\DOMNodeList::class, 'Dom\NodeList', false);
        class_alias(\DOMText::class, 'Dom\Text', false);
    }

    /**
     * Optional PHP 8.4+ CSS selector API, requiring `GT\CssXPath` library.
     */
    trait CssSelectors
    {
        private function cssXPath(): ?XPath
        {
            /** @var \DOMDocument|null $document */
            $document = $this->ownerDocument ?? $this;
            return $document instanceof \DOMDocument ? new XPath($document) : null;
        }

        /**
         * Translates a CSS selector to an XPath expression.
         *
         * @param string $selectors CSS selector
         * @param string $prefix e.g. `.//` to search descendants of the context node
         * @throws \DOMException if the CSS selector cannot be translated
         */
        private function cssToXPath(string $selectors, string $prefix): string
        {
            if (!class_exists(\GT\CssXPath\Translator::class)) {
                // https://github.com/PhpGt/CssXPath
                throw new \DOMException('CSS selectors are not available: missing the `GT\CssXPath` package');
            }
            try {
                return (new \GT\CssXPath\Translator($selectors, $prefix))->asXPath();
            } catch (\Throwable $e) {
                throw new \DOMException('Invalid CSS selector: ' . substr($selectors, 0, 100), 0, $e);
            }
        }

        /**
         * Returns the first descendant element matching the CSS selector, or null.
         *
         * @return \Dom\Element|null
         */
        public function querySelector(string $selectors)
        {
            $result = $this->querySelectorAll($selectors);
            return $result->length === 0 ? null : $result->item(0);
        }

        /**
         * Returns the descendant elements matching the CSS selector.
         *
         * @return \Dom\NodeList<\Dom\Element>
         * @throws \DOMException if the CSS selector cannot be translated
         */
        public function querySelectorAll(string $selectors)
        {
            $xpath = $this->cssXPath();
            if ($xpath === null) {
                // No owner document (e.g. a detached node): empty result
                return $this->getElementsByTagName('_');
            }
            try {
                return $xpath->query($this->cssToXPath($selectors, './/'), $this);
            } catch (\Throwable $e) {
                throw $e instanceof \DOMException ? $e : new \DOMException('Invalid CSS selector: ' . substr($selectors, 0, 100), 0, $e);
            }
        }

        /**
         * Whether this element matches the given CSS selector.
         *
         * @throws \DOMException if the CSS selector cannot be translated
         */
        public function matches(string $selectors): bool
        {
            $xpath = $this->cssXPath();
            if ($xpath === null) {
                return false;
            }
            try {
                $result = $xpath->query($this->cssToXPath($selectors, 'descendant-or-self::'));
            } catch (\Throwable $e) {
                throw $e instanceof \DOMException ? $e : new \DOMException('Invalid CSS selector: ' . substr($selectors, 0, 100), 0, $e);
            }
            for ($i = 0; $i < $result->length; $i++) {
                $candidate = $result->item($i);
                if ($candidate !== null && $candidate->isSameNode($this)) {
                    return true;
                }
            }
            return false;
        }
    }

    /**
     * Character encoding of the document, used when serialising it, like the native `Dom\Document::characterSet` property.
     */
    trait DocumentCharset
    {
        /** @var string */
        public string $characterSet = 'UTF-8';

        /**
         * Native reference: `dom_html_document_encoding_write()` in `ext/dom/html_document.c` of php-src
         * @return string|null The canonical name of UTF-8 aliases, the given encoding when supported by `mbstring`/`iconv`, or `null` when unsupported
         */
        private static function matchEncoding(string $charset): ?string
        {
            if (preg_match('/^utf-?8$/i', $charset) === 1) {
                return 'UTF-8';
            }
            if (function_exists('mb_convert_encoding')) {
                try {
                    if (@mb_convert_encoding('a', $charset, 'UTF-8') !== false) {
                        return $charset;
                    }
                } catch (\Throwable $e) {
                    // The label is unsupported by that build of `mbstring`
                }
            }
            if (function_exists('iconv')) {
                if (@iconv('UTF-8', $charset, 'a') !== false) {
                    return $charset;
                }
                // WHATWG labels such as `x-mac-cyrillic`, natively available, may be known only as `mac-cyrillic` by iconv.
                if (preg_match('/^x-(.+)$/i', $charset, $matches) === 1
                    && @iconv('UTF-8', $matches[1], 'a') !== false) {
                    return $charset;
                }
            }
            return null;
        }
    }

    /**
     * Equivalent of native `Dom\Element` (PHP 8.4+),
     * registered as the element class of `XMLDocument` below and the base class of `HTMLElement`.
     * @property-read string $innerHTML
     * @property-read \Dom\Element|null $firstElementChild
     */
    class Element extends \DOMElement
    {
        use CssSelectors;

        /**
         * Native `Dom\Element::getAttribute()` return null when the attribute is missing
         * @return string|null
         */
        #[\ReturnTypeWillChange]
        public function getAttribute($qualifiedName)
        {
            return $this->hasAttribute($qualifiedName) ? parent::getAttribute($qualifiedName) : null;
        }

        /**
         * Native `Dom\Element::innerHTML` read-only property.
         * Native reference: `dom_element_inner_html_read()` in `inner_outer_html_mixin.c` of php-src.
         * @return mixed
         */
        public function __get(string $name)
        {
            if ($name === 'innerHTML') {
                $document = $this->ownerDocument;
                if ($document === null) {
                    return '';
                }
                $html = '';
                if ($document instanceof HTMLDocument) {
                    foreach ($this->childNodes as $child) {
                        $html .= $document->saveHTML($child);
                    }
                } else {
                    foreach ($this->childNodes as $child) {
                        $html .= $document->saveXML($child);
                    }
                }
                return $html;
            }
            if ($name === 'firstElementChild') {
                return $this->firstElementChildCompat();
            }
            trigger_error('Undefined property: ' . get_class($this) . '::$' . $name, E_USER_WARNING);
            return null;
        }

        public function __isset(string $name): bool
        {
            if ($name === 'firstElementChild') {
                return $this->firstElementChildCompat() !== null;
            }
            return $name === 'innerHTML';
        }

        /**
         * @return \DOMElement|null
         */
        private function firstElementChildCompat()
        {
            if (property_exists($this, 'firstElementChild')) {
                return $this->firstElementChild;
            }
            // For PHP < 8.0
            for ($node = $this->firstChild; $node !== null; $node = $node->nextSibling) {
                if ($node->nodeType === XML_ELEMENT_NODE) {
                    return $node;
                }
            }
            return null;
        }

        public function __set(string $name, $value): void
        {
            trigger_error('Creation of dynamic property ' . get_class($this) . '::$' . $name . ' is not supported by this polyfill', E_USER_WARNING);
        }
    }

    /**
     * Equivalent of native `Dom\HTMLElement` (PHP 8.4+),
     * registered as the element class of `HTMLDocument` below,
     * and marking elements created by the legacy HTML parser.
     */
    final class HTMLElement extends Element
    {
    }

    /**
     * Maps `\Dom\HTMLDocument::createFromString()` onto `\DOMDocument::loadHTML()`.
     */
    final class HTMLDocument extends \DOMDocument
    {
        use CssSelectors;
        use DocumentCharset;

        /** Regular expression matching a declared encoding, e.g. `charset` inside a `<meta>` tag, or `encoding` inside an XML declaration */
        private const ENCODING_LABEL = '#(<(?:meta\b[^>]*?[\s;]charset|\?xml\b[^>]*?\sencoding)\s*=\s*)(["\']?)([\\w.-]+)\2#i';


        public function __construct()
        {
            parent::__construct();
            $this->registerNodeClass(\DOMElement::class, HTMLElement::class);
        }

        /**
         * @return static
         */
        public static function createFromString(string $source, ?int $options = null, ?string $overrideEncoding = null)
        {
            $document = new self();
            if ($overrideEncoding !== null) {
                trigger_error('`$overrideEncoding` is not supported by this polyfill', E_USER_WARNING);
            }
            $options = ($options ?? 0) | LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_HTML_NODEFDTD;

            // HTML standard encoding sniffing on first 1024 bytes:
            $probe = substr($source, 0, 1024);
            $injectEncoding = false;

            $bom = '';
            if (strncmp($probe, "\xEF\xBB\xBF", 3) === 0) {
                $bom = 'UTF-8';    // UTF-8
            } elseif (strncmp($probe, "\xFF\xFE\x00\x00", 4) === 0) {
                $bom = 'UTF-32LE'; // UTF-32 Little Endian
            } elseif (strncmp($probe, "\x00\x00\xFE\xFF", 4) === 0) {
                $bom = 'UTF-32BE'; // UTF-32 Big Endian
            } elseif (strncmp($probe, "\xFF\xFE", 2) === 0) {
                $bom = 'UTF-16LE'; // UTF-16 Little Endian
            } elseif (strncmp($probe, "\xFE\xFF", 2) === 0) {
                $bom = 'UTF-16BE'; // UTF-16 Big Endian
            }

            if ($bom === 'UTF-8') {
                // Neutralise a potentially contradictory encoding
                $labelFixed = (string)preg_replace(self::ENCODING_LABEL, '$1$2utf-8$2', substr($source, 0, 4096));
                if ($labelFixed !== '') {
                    $source = $labelFixed . substr($source, 4096);
                }
            } elseif ($bom === '' && $probe !== '') {
                if (preg_match(self::ENCODING_LABEL, $probe, $matches) === 1) {
                    // The source itself declares a legacy encoding: convert the whole document to UTF-8, like the native parser.
                    $converted = self::convertEncoding($source, $matches[3]);
                    if (is_string($converted)) {
                        $declareUtf8 = (string)preg_replace(self::ENCODING_LABEL, '$1$2utf-8$2', substr($converted, 0, 4096));
                        $source = '<?xml encoding="UTF-8"?>' . ($declareUtf8 === '' ? $converted : $declareUtf8 . substr($converted, 4096));
                        $injectEncoding = true;
                    }
                } else {
                    // If the source does not declare an encoding, let the parser treat it as UTF-8.
                    $source = '<?xml encoding="UTF-8">' . $source;
                    $injectEncoding = true;
                }
            }
            // UTF-16/32 BOMs are left untouched: the parser decodes from the BOM

            try {
                // `HTML_NO_DEFAULT_NS` is unknown to the legacy `loadHTML()`
                /** @var \DOMDocument $document */
                $document->loadHTML($source, $options & ~HTML_NO_DEFAULT_NS);
            } catch (\ValueError $e) {
                // the native API silently creates an empty document.
            }

            if ($injectEncoding) {
                // Remove the injected declaration, which would otherwise be serialised
                foreach ($document->childNodes as $child) {
                    if ($child instanceof \DOMProcessingInstruction && $child->target === 'xml') {
                        $document->removeChild($child);
                        break;
                    }
                }
            }

            // Like the native `Dom\Document::characterSet`, reflecting the encoding detected by the parser.
            $document->characterSet = self::matchEncoding($document->encoding ?? 'UTF-8') ?? 'UTF-8';

            // Spares the extra XPath pass on the vast majority of documents, which have no `<image>`
            if (stripos($source, '<image') !== false) {
                self::renameImageToImg($document);
            }

            return $document;
        }

        /**
         * Rename `<image>` to `<img>`, as the native HTML parser does outside SVG and MathML.
         * libxml keeps `<image>` and parses it as a container, wrapping the content that follows it,
         * so its children are moved out to become siblings of the new `<img>`.
         */
        private static function renameImageToImg(\DOMDocument $document): void
        {
            $xpath = new \DOMXPath($document);
            $images = $xpath->query('//image[not(ancestor::svg) and not(ancestor::math)]');
            if ($images === false) {
                return;
            }
            foreach ($images as $image) {
                $parent = $image->parentNode;
                if (!$image instanceof \DOMElement || $parent === null) {
                    continue;
                }
                $img = $document->createElement('img');
                foreach ($image->attributes as $attribute) {
                    $img->setAttribute($attribute->nodeName, $attribute->nodeValue ?? '');
                }
                $parent->insertBefore($img, $image);
                while ($image->firstChild !== null) {
                    $parent->insertBefore($image->firstChild, $image);
                }
                $parent->removeChild($image);
            }
        }

        /**
         * Convert a document declaring a non-UTF-8 legacy encoding to UTF-8, like the native PHP 8.4+ parser does.
         * Best-effort with the available libraries (`mbstring`, `iconv`):
         * returns `null` when the declared charset cannot be converted, to leave the document as-is.
         */
        private static function convertEncoding(string $source, string $charset): ?string
        {
            if ($charset === '' || preg_match('/^(?:utf-?8|us-ascii|ascii)$/i', $charset) === 1) {
                return null;
            }
            if (function_exists('mb_convert_encoding')) {
                try {
                    $converted = @mb_convert_encoding($source, 'UTF-8', $charset);
                } catch (\Throwable $e) {
                    $converted = null;
                }
                if (is_string($converted) && $converted !== '') {
                    return $converted;
                }
            }
            if (function_exists('iconv')) {
                $converted = @iconv($charset, 'UTF-8//IGNORE', $source);
                if (is_string($converted) && $converted !== '') {
                    return $converted;
                }
                // WHATWG labels such as `x-mac-cyrillic`, natively available, may be known only as `mac-cyrillic` by iconv.
                if (preg_match('/^x-(.+)$/i', $charset, $matches) === 1) {
                    $converted = @iconv($matches[1], 'UTF-8//IGNORE', $source);
                    if (is_string($converted) && $converted !== '') {
                        return $converted;
                    }
                }
            }
            return null;
        }

        /**
         * Normalise to `attr=""` for parity.
         * It also emits end tags for void elements (e.g. `</source>`).
         *
         * Returns `''` instead of `false` in case of error, for parity with the
         * native `Dom\HTMLDocument::saveHTML()`, which always returns a string.
         */
        public function saveHTML(?\DOMNode $node = null): string
        {
            // `$encoding` is `null` when the document was parsed as UTF-8 without any declaration
            $encoding = $this->encoding;
            $charset = self::matchEncoding($this->characterSet) ?? '';
            $switch = $charset !== '' && strcasecmp($charset, $encoding ?? '') !== 0;
            if ($switch) {
                // Like the native `Dom\Document::characterSet`, controlling the encoding of the serialised output:
                try {
                    $this->encoding = $charset;
                } catch (\Throwable $e) {
                    $switch = false;
                }
            }
            try {
                if ($node === null && in_array(strtolower($this->encoding ?? 'utf-8'), ['utf-8', 'utf8'], true)) {
                    // For a whole document, the legacy serialiser only knows the charset from `<meta http-equiv="Content-Type">`,
                    // and otherwise writes non-ASCII characters as HTML entities, also inside `<script>`, where they are not decoded.
                    // Node by node, it writes UTF-8, but skips the doctype.
                    $html = '';
                    foreach ($this->childNodes as $child) {
                        $html .= $child instanceof \DOMDocumentType ? '<!DOCTYPE ' . $child->name . '>' : parent::saveHTML($child);
                    }
                } else {
                    $html = parent::saveHTML($node);
                }
            } finally {
                if ($switch && $encoding !== null) {
                    try {
                        $this->encoding = $encoding;
                    } catch (\Throwable $e) {
                        // Best effort: e.g. libxml 2.11 errors when the original encoding was null.
                    }
                }
            }
            if ($html === false) {
                return '';
            }
            // Drop void-element end tags emitted for e.g. `<source>`:
            $html = preg_replace(
                '#(<(area|base|br|col|embed|hr|img|input|link|meta|param|source|track|wbr)\b[^>]*?>)</\2>#i',
                '$1',
                $html
            ) ?? $html;
            return (string) preg_replace_callback('#<[\w:-]+[^>]*?>#', static function (array $match): string {
                $bools = 'allowfullscreen|async|autofocus|autoplay|checked|controls|default|defer|disabled|formnovalidate|hidden|' .
                    'inert|ismap|itemscope|loop|multiple|muted|nomodule|novalidate|open|playsinline|readonly|required|reversed|selected';
                // Only scan outside quoted attribute values, which have no raw `"`:
                $parts = preg_split('#(="[^"]*")#', $match[0], -1, PREG_SPLIT_DELIM_CAPTURE);
                if ($parts === false) {
                    return $match[0];
                }
                foreach ($parts as $i => $part) {
                    if ($i % 2 === 0) {
                        $replaced = preg_replace('#\s(' . $bools . ')(?=[\s/>])#i', ' $1=""', $part);
                        if ($replaced !== null) {
                            $parts[$i] = $replaced;
                        }
                    }
                }
                return implode('', $parts);
            }, $html) ?: $html;
        }
    }

    final class XMLDocument extends \DOMDocument
    {
        use CssSelectors;
        use DocumentCharset;

        public function __construct()
        {
            parent::__construct();
            $this->registerNodeClass(\DOMElement::class, Element::class);
        }

        /**
         * Maps `\Dom\XMLDocument::createFromString()` onto `\DOMDocument::loadXML()`.
         * Like the native implementation, throws upon a malformed XML document.
         *
         * @return static
         */
        public static function createFromString(string $source, ?int $options = null, ?string $overrideEncoding = null)
        {
            $document = new self();
            if ($overrideEncoding !== null) {
                // Parity divergence from the native implementation.
                trigger_error('`$overrideEncoding` is not supported by this polyfill', E_USER_WARNING);
            }
            $options = ($options ?? 0) | LIBXML_NOERROR | LIBXML_NOWARNING;
            if ($source === '') {
                $message = 'Argument #1 ($source) must not be empty';
                // `\ValueError` requires PHP 8.0+
                throw class_exists(\ValueError::class) ? new \ValueError($message) : new \Exception($message);
            }
            /** @var \DOMDocument $document */
            if (@$document->loadXML($source, $options) !== true
                || $document->documentElement === null) {
                throw new \DOMException('XML fragment is not well-formed', 12);
            }

            // Like the native `Dom\Document::characterSet`, reflecting the encoding read by the parser
            $document->characterSet = self::matchEncoding($document->encoding ?? 'UTF-8') ?? 'UTF-8';

            return $document;
        }

        /**
         * Serialises using the `characterSet` encoding.
         * @param int $options
         * @return string|false (TODO: Update to that native type when dropping PHP 7.4)
         */
        #[\ReturnTypeWillChange]
        public function saveXML(?\DOMNode $node = null, $options = 0)
        {
            $encoding = $this->encoding;
            $charset = self::matchEncoding($this->characterSet) ?? '';
            $switch = $charset !== '' && strcasecmp($charset, $encoding ?? '') !== 0;
            if ($switch) {
                try {
                    $this->encoding = $charset;
                } catch (\Throwable $e) {
                    $switch = false;
                }
            }
            try {
                return parent::saveXML($node, $options ?? 0);
            } finally {
                if ($switch && $encoding !== null) {
                    try {
                        $this->encoding = $encoding;
                    } catch (\Throwable $e) {
                        // Best effort: e.g. libxml 2.11 errors when the original encoding was null.
                    }
                }
            }
        }
    }

    /**
     * On the legacy path, the parser never puts elements in any namespace,
     * so rewrite queries written for the namespaced PHP 8.4 parser (e.g. `xh:body//xh:img`).
     */
    final class XPath extends \DOMXPath
    {
        /** @var array<string, true> */
        private $registeredPrefixes = [];

        /**
         * @param string $prefix
         * @param string $namespaceURI
         */
        public function registerNamespace($prefix, $namespaceURI): bool
        {
            $this->registeredPrefixes[$prefix] = true;
            return parent::registerNamespace($prefix, $namespaceURI);
        }

        private function translate(string $expression): string
        {
            if ($this->registeredPrefixes === []) {
                return $expression;
            }
            foreach (array_keys($this->registeredPrefixes) as $prefix) {
                // NCName-boundary safe:
                $translated = preg_replace('/(?<![\\w.\\-])' . preg_quote($prefix, '/') . ':/', '', $expression);
                if ($translated !== null) {
                    $expression = $translated;
                }
            }
            return $expression;
        }

        /**
         * The native API throws upon an invalid expression, rather than returning `false`.
         *
         * @param string $expression
         * @param \DOMNode|null $contextNode
         */
        public function query($expression, $contextNode = null, $registerNodeNS = true): \DOMNodeList
        {
            $translated = $this->translate($expression);
            $result = @parent::query($translated, $contextNode, $registerNodeNS);
            if ($result === false) {
                $message = 'Invalid XPath expression: ' . substr($translated, 0, 100);
                // \ValueError requires PHP 8.0+
                throw class_exists(\ValueError::class) ? new \ValueError($message) : new \Exception($message);
            }
            return $result;
        }
    }
}

// phpcs:enable PSR1.Classes.ClassDeclaration.MultipleClasses
