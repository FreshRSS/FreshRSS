<?php

// SPDX-FileCopyrightText: 2004-2023 Ryan Parman, Sam Sneddon, Ryan McCue
// SPDX-License-Identifier: BSD-3-Clause

declare(strict_types=1);

namespace SimplePie;

use InvalidArgumentException;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use SimplePie\Cache\Base;
use SimplePie\Cache\BaseDataCache;
use SimplePie\Cache\CallableNameFilter;
use SimplePie\Cache\DataCache;
use SimplePie\Cache\NameFilter;
use SimplePie\HTTP\Client;
use SimplePie\HTTP\ClientException;
use SimplePie\HTTP\FileClient;
use SimplePie\HTTP\Psr18Client;

/**
 * Used for data cleanup and post-processing
 *
 *
 * This class can be overloaded with {@see \SimplePie\SimplePie::set_sanitize_class()}
 *
 * @todo Move to using an actual HTML parser (this will allow tags to be properly stripped, and to switch between HTML and XHTML), this will also make it easier to shorten a string while preserving HTML tags
 */
class Sanitize implements RegistryAware
{
    // Private vars
    /** @var string */
    public $base = '';

    // Options
    /** @var bool */
    public $remove_div = true;
    /** @var string */
    public $image_handler = '';
    /** @var string[] */
    public $strip_htmltags = ['base', 'blink', 'body', 'doctype', 'embed', 'font', 'form', 'frame', 'frameset', 'html', 'iframe', 'input', 'marquee', 'meta', 'noscript', 'object', 'param', 'script', 'style'];
    /** @var bool */
    public $encode_instead_of_strip = false;
    /** @var string[] */
    public $strip_attributes = ['bgsound', 'expr', 'id', 'style', 'onclick', 'onerror', 'onfinish', 'onmouseover', 'onmouseout', 'onfocus', 'onblur', 'lowsrc', 'dynsrc'];
    /** @var string[] */
    public $rename_attributes = [];
    /** @var array<string, string[]> */
    public $allowed_html_elements_with_attributes = [];
    /** @var string[] */
    public $allowed_html_attributes = [];
    /** @var bool */
    public $allow_data_attr = true;
    /** @var bool */
    public $allow_aria_attr = true;
    /** @var string[] */
    public $disallowed_uri_schemes = ['javascript'];
    /** @var array<string, array<string, string>> */
    public $add_attributes = ['audio' => ['preload' => 'none'], 'iframe' => ['sandbox' => 'allow-scripts allow-same-origin'], 'video' => ['preload' => 'none']];
    /** @var bool */
    public $strip_comments = false;
    /** @var string */
    public $output_encoding = 'UTF-8';
    /** @var bool */
    public $enable_cache = true;
    /** @var string */
    public $cache_location = './cache';
    /** @var string&(callable(string): string) */
    public $cache_name_function = 'md5';

    /**
     * @var NameFilter
     */
    private $cache_namefilter;

    /**
     * Maximum times `sanitize()` re-sanitizes content that a Web browser would not read back into the same tree,
     * before giving up on the markup of the content and keeping only its text.
     */
    private const MAX_PASSES = 4;

    /** @var int */
    public $timeout = 10;
    /** @var string */
    public $useragent = '';
    /** @var bool */
    public $force_fsockopen = false;
    /** @var array<string, string|string[]> */
    public $replace_url_attributes = [];
    /**
     * @var array<int, mixed> Custom curl options
     * @see SimplePie::set_curl_options()
     */
    private $curl_options = [];

    /** @var Registry */
    public $registry;

    /**
     * @var DataCache|null
     */
    private $cache = null;

    /**
     * @var int Cache duration (in seconds)
     */
    private $cache_duration = 3600;

    /**
     * List of domains for which to force HTTPS.
     * @see \SimplePie\Sanitize::set_https_domains()
     * Array is a tree split at DNS levels. Example:
     * array('biz' => true, 'com' => array('example' => true), 'net' => array('example' => array('www' => true)))
     * @var true|array<string, true|array<string, true|array<string, array<string, true|array<string, true|array<string, true>>>>>>
     */
    public $https_domains = [];

    /**
     * @var Client|null
     */
    private $http_client = null;

    public function __construct()
    {
        // Set defaults
        $this->set_url_replacements(null);
    }

    /**
     * @return void
     */
    public function remove_div(bool $enable = true)
    {
        $this->remove_div = (bool) $enable;
    }

    /**
     * @param string|false $page
     * @return void
     */
    public function set_image_handler($page = false)
    {
        if ($page) {
            $this->image_handler = (string) $page;
        } else {
            $this->image_handler = '';
        }
    }

    /**
     * @return void
     */
    public function set_registry(\SimplePie\Registry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * @param (string&(callable(string): string))|NameFilter $cache_name_function
     * @param class-string<Cache> $cache_class
     * @return void
     */
    public function pass_cache_data(bool $enable_cache = true, string $cache_location = './cache', $cache_name_function = 'md5', string $cache_class = Cache::class, ?DataCache $cache = null)
    {
        $this->enable_cache = $enable_cache;

        if ($cache_location) {
            $this->cache_location = $cache_location;
        }

        if (!is_string($cache_name_function) && !$cache_name_function instanceof NameFilter) {
            throw new InvalidArgumentException(sprintf(
                '%s(): Argument #3 ($cache_name_function) must be of type %s',
                __METHOD__,
                NameFilter::class
            ), 1);
        }

        // BC: $cache_name_function could be a callable as string
        if (is_string($cache_name_function)) {
            // trigger_error(sprintf('Providing $cache_name_function as string in "%s()" is deprecated since SimplePie 1.8.0, provide as "%s" instead.', __METHOD__, NameFilter::class), \E_USER_DEPRECATED);
            $this->cache_name_function = $cache_name_function;

            $cache_name_function = new CallableNameFilter($cache_name_function);
        }

        $this->cache_namefilter = $cache_name_function;

        if ($cache !== null) {
            $this->cache = $cache;
        }
    }

    /**
     * Set a PSR-18 client and PSR-17 factories
     *
     * Allows you to use your own HTTP client implementations.
     */
    final public function set_http_client(
        ClientInterface $http_client,
        RequestFactoryInterface $request_factory,
        UriFactoryInterface $uri_factory
    ): void {
        $this->http_client = new Psr18Client($http_client, $request_factory, $uri_factory);
    }

    /**
     * @deprecated since SimplePie 1.9.0, use \SimplePie\Sanitize::set_http_client() instead.
     * @param class-string<File> $file_class
     * @param array<int, mixed> $curl_options
     * @return void
     */
    public function pass_file_data(string $file_class = File::class, int $timeout = 10, string $useragent = '', bool $force_fsockopen = false, array $curl_options = [])
    {
        // trigger_error(sprintf('SimplePie\Sanitize::pass_file_data() is deprecated since SimplePie 1.9.0, please use "SimplePie\Sanitize::set_http_client()" instead.'), \E_USER_DEPRECATED);
        if ($timeout) {
            $this->timeout = $timeout;
        }

        if ($useragent) {
            $this->useragent = $useragent;
        }

        if ($force_fsockopen) {
            $this->force_fsockopen = $force_fsockopen;
        }

        $this->curl_options = $curl_options;
        // Invalidate the registered client.
        $this->http_client = null;
    }

    /**
     * @param string[]|string|false $tags Set a list of tags to strip, or set empty string to use default tags, or false to strip nothing.
     * @return void
     */
    public function strip_htmltags($tags = ['base', 'blink', 'body', 'doctype', 'embed', 'font', 'form', 'frame', 'frameset', 'html', 'iframe', 'input', 'marquee', 'meta', 'noscript', 'object', 'param', 'script', 'style'])
    {
        if ($tags) {
            if (is_array($tags)) {
                $this->strip_htmltags = $tags;
            } else {
                $this->strip_htmltags = explode(',', $tags);
            }
        } else {
            $this->strip_htmltags = [];
        }
    }

    /**
     * @param array<string,string[]> $tags Set array of allowed HTML elements with their allowed attributes.
     * Note that `<html>`, `<head>`, `<body>`, `<div>` are always allowed.
     * Preferred over {@see Sanitize::strip_htmltags()}.
     */
    public function allowed_html_elements_with_attributes(array $tags = []): void
    {
        $this->strip_htmltags = [];
        $this->strip_attributes = [];
        $this->allowed_html_elements_with_attributes = $tags;
    }

    /**
     * @param string[] $attrs Set default array of allowed HTML attributes.
     */
    public function allowed_html_attributes(array $attrs = []): void
    {
        $this->allowed_html_attributes = $attrs;
    }

    /**
     * @param bool $allow Whether data-* should be allowed or not
     */
    public function allow_data_attr(bool $allow = true): void
    {
        $this->allow_data_attr = $allow;
    }

    /**
     * @param bool $allow Whether aria-* should be allowed or not
     */
    public function allow_aria_attr(bool $allow = true): void
    {
        $this->allow_aria_attr = $allow;
    }

    /**
     * @param string[] $schemes List of URI schemes (protocols) to disallow
     */
    public function disallow_uri_schemes(array $schemes = ['javascript']): void
    {
        $this->disallowed_uri_schemes = $schemes;
    }

    /**
     * @return void
     */
    public function encode_instead_of_strip(bool $encode = false)
    {
        $this->encode_instead_of_strip = $encode;
    }

    /**
     * @param string[]|string $attribs
     * @return void
     */
    public function rename_attributes($attribs = [])
    {
        if ($attribs) {
            if (is_array($attribs)) {
                $this->rename_attributes = $attribs;
            } else {
                $this->rename_attributes = explode(',', $attribs);
            }
        } else {
            $this->rename_attributes = [];
        }
    }

    /**
     * @param string[]|string $attribs
     * @return void
     */
    public function strip_attributes($attribs = ['bgsound', 'expr', 'id', 'style', 'onclick', 'onerror', 'onfinish', 'onmouseover', 'onmouseout', 'onfocus', 'onblur', 'lowsrc', 'dynsrc'])
    {
        if ($attribs) {
            if (is_array($attribs)) {
                $this->strip_attributes = $attribs;
            } else {
                $this->strip_attributes = explode(',', $attribs);
            }
        } else {
            $this->strip_attributes = [];
        }
    }

    /**
     * @param array<string, array<string, string>> $attribs
     * @return void
     */
    public function add_attributes(array $attribs = ['audio' => ['preload' => 'none'], 'iframe' => ['sandbox' => 'allow-scripts allow-same-origin'], 'video' => ['preload' => 'none']])
    {
        $this->add_attributes = $attribs;
    }

    /**
     * @return void
     */
    public function strip_comments(bool $strip = false)
    {
        $this->strip_comments = $strip;
    }

    /**
     * @return void
     */
    public function set_output_encoding(string $encoding = 'UTF-8')
    {
        $this->output_encoding = $encoding;
    }

    /**
     * Set element/attribute key/value pairs of HTML attributes
     * containing URLs that need to be resolved relative to the feed
     *
     * Defaults to |a|@href, |area|@href, |audio|@src, |blockquote|@cite,
     * |del|@cite, |form|@action, |iframe|@src, |img|@longdesc, |img|@src,
     * |input|@src, |ins|@cite, |q|@cite, |source|@src, |video|@src
     *
     * @since 1.0
     * @param array<string, string|string[]>|null $element_attribute Element/attribute key/value pairs, null for default
     * @return void
     */
    public function set_url_replacements(?array $element_attribute = null)
    {
        if ($element_attribute === null) {
            $element_attribute = [
                'a' => 'href',
                'area' => 'href',
                'audio' => 'src',
                'blockquote' => 'cite',
                'del' => 'cite',
                'form' => 'action',
                'iframe' => 'src',
                'img' => [
                    'longdesc',
                    'src'
                ],
                'input' => 'src',
                'ins' => 'cite',
                'q' => 'cite',
                'source' => 'src',
                'video' => [
                    'poster',
                    'src'
                ]
            ];
        }
        $this->replace_url_attributes = $element_attribute;
    }

    /**
     * Set the list of domains for which to force HTTPS.
     * @see \SimplePie\Misc::https_url()
     * Example array('biz', 'example.com', 'example.org', 'www.example.net');
     *
     * @param string[] $domains list of domain names ['biz', 'example.com', 'example.org', 'www.example.net']
     *
     * @return void
     */
    public function set_https_domains(array $domains)
    {
        $this->https_domains = [];
        foreach ($domains as $domain) {
            $domain = trim($domain, ". \t\n\r\0\x0B");
            $segments = array_reverse(explode('.', $domain));
            /** @var true|array<string, true|array<string, true|array<string, array<string, true|array<string, true|array<string, true>>>>>> */ // Needed for PHPStan.
            $node = &$this->https_domains;
            foreach ($segments as $segment) {//Build a tree
                if ($node === true) {
                    break;
                }
                if (!isset($node[$segment])) {
                    $node[$segment] = [];
                }
                $node = &$node[$segment];
            }
            $node = true;
        }
    }

    /**
     * Check if the domain is in the list of forced HTTPS.
     *
     * @return bool
     */
    protected function is_https_domain(string $domain)
    {
        $domain = trim($domain, '. ');
        $segments = array_reverse(explode('.', $domain));
        $node = &$this->https_domains;
        foreach ($segments as $segment) {//Explore the tree
            if (isset($node[$segment])) {
                $node = &$node[$segment];
            } else {
                break;
            }
        }
        return $node === true;
    }

    /**
     * Force HTTPS for selected Web sites.
     *
     * @return string
     */
    public function https_url(string $url)
    {
        return (
            strtolower(substr($url, 0, 7)) === 'http://'
            && ($parsed = parse_url($url, PHP_URL_HOST)) !== false // Malformed URL
            && $parsed !== null // Missing host
            && $this->is_https_domain($parsed) // Should be forced?
        ) ? substr_replace($url, 's', 4, 0) // Add the 's' to HTTPS
        : $url;
    }

    /**
     * @param int-mask-of<SimplePie::CONSTRUCT_*> $type
     * @param string $base
     * @return string Sanitized data; false if output encoding is changed to something other than UTF-8 and conversion fails
     */
    public function sanitize(string $data, int $type, string $base = '')
    {
        $data = trim($data);
        if ($data !== '' || $type & \SimplePie\SimplePie::CONSTRUCT_IRI) {
            if ($type & \SimplePie\SimplePie::CONSTRUCT_MAYBE_HTML) {
                if (preg_match('/(&(#(x[0-9a-fA-F]+|[0-9]+)|[a-zA-Z0-9]+)|<\/[A-Za-z][^\x09\x0A\x0B\x0C\x0D\x20\x2F\x3E]*' . \SimplePie\SimplePie::PCRE_HTML_ATTRIBUTE . '>)/', $data)) {
                    $type |= \SimplePie\SimplePie::CONSTRUCT_HTML;
                } else {
                    $type |= \SimplePie\SimplePie::CONSTRUCT_TEXT;
                }
            }

            if ($type & \SimplePie\SimplePie::CONSTRUCT_BASE64) {
                $data = base64_decode($data);
            }

            if ($type & (\SimplePie\SimplePie::CONSTRUCT_HTML | \SimplePie\SimplePie::CONSTRUCT_XHTML)) {
                $nativeHtml5 = Parser::has_native_html5();
                for ($pass = 0; ; $pass++) {
                    /** @var int-mask-of<SimplePie::CONSTRUCT_*> $type */
                    // Retry without a synthetic div: repairing mis-nesting can close it before the last sibling.
                    $data = $this->preprocess($data, $pass === 0 ? $type : SimplePie::CONSTRUCT_XHTML);

                    // NB: Unlike with the legacy DOM API, parsing never fails (no recovery needed).
                    // Without HTML_NO_DEFAULT_NS, elements are parsed into their proper
                    // namespaces (XHTML, SVG, MathML), which makes the HTML5 serialiser
                    // emit void elements correctly ("<img>", no "</img>" end tag), and
                    // allows the XPath queries below to use registered prefixes.
                    $document = \Dom\HTMLDocument::createFromString($data, LIBXML_NOERROR);

                    $xpath = new \Dom\XPath($document);
                    // Register the namespaces used by the HTML parser, for the prefixed
                    // XPath queries below. Unprefixed name tests would only match
                    // elements in no namespace, i.e. none.
                    $xpath->registerNamespace('xh', 'http://www.w3.org/1999/xhtml');
                    $xpath->registerNamespace('svg', 'http://www.w3.org/2000/svg');
                    $xpath->registerNamespace('mml', 'http://www.w3.org/1998/Math/MathML');

                    // Strip comments
                    if ($this->strip_comments) {
                        /** @var \Dom\NodeList<\Dom\Comment> */
                        $comments = $xpath->query('//comment()');

                        foreach ($comments as $comment) {
                            $parentNode = $comment->parentNode;
                            assert($parentNode !== null, 'For PHPStan, comment must have a parent');
                            $parentNode->removeChild($comment);
                        }
                    }

                    $this->flatten_raw_text_elements($document, $nativeHtml5);

                    if (!empty($this->rename_attributes)) {
                        foreach ($this->rename_attributes as $attrib) {
                            $this->rename_attr($attrib, $xpath);
                        }
                    }

                    // Set the base before processing allowed nodes so `srcset` URLs
                    // can be absolutised, and keep only allowed HTML elements and
                    // attributes (this also rewrites `<img>`/`<source>` `srcset`).
                    $this->base = $base;
                    if (!empty($this->allowed_html_elements_with_attributes)) {
                        $this->enforce_allowed_html_nodes($document, $this->allow_data_attr, $this->allow_aria_attr);
                    }

                    // Strip out HTML tags and attributes that might cause various security problems.
                    // Based on recommendations by Mark Pilgrim at:
                    // https://web.archive.org/web/20110902041826/http://diveintomark.org:80/archives/2003/06/12/how_to_consume_rss_safely
                    if ($this->strip_htmltags) {
                        foreach ($this->strip_htmltags as $tag) {
                            $this->strip_tag($tag, $document, $xpath, $type);
                        }
                    }

                    if ($this->strip_attributes) {
                        foreach ($this->strip_attributes as $attrib) {
                            $this->strip_attr($attrib, $xpath);
                        }
                    }

                    if ($this->add_attributes) {
                        foreach ($this->add_attributes as $tag => $valuePairs) {
                            $this->add_attr($tag, $valuePairs, $document);
                        }
                    }

                    // Unwrapped XHTML can have several siblings. Check the same fragment we will serialize.
                    $body = $document->getElementsByTagName('body')->item(0);
                    $content = $body;
                    if ($pass === 0) {
                        $first = $body !== null ? $body->firstElementChild : null;
                        $wrapped = $first !== null && $first->localName === 'div';
                        if ($wrapped) {
                            $content = $first;
                        }
                    }
                    if (!$nativeHtml5 || $content === null) {
                        break;
                    }
                    $data = $content->innerHTML;
                    if ($this->parses_back($data)) {
                        break;
                    }
                    if ($pass === self::MAX_PASSES) {
                        $content->replaceChildren($document->createTextNode($content->textContent ?? ''));
                        break;
                    }
                }

                // Replace relative URLs and blocks disallowed URI schemes (protocols)
                foreach ($this->replace_url_attributes as $element => $attributes) {
                    $this->replace_urls($document, $element, $attributes);
                }

                // MathML and SVG allow href on arbitrary descendants,
                // so require a walk of the DOM
                if ($this->disallowed_uri_schemes !== []
                    && ($document->getElementsByTagName('math')->length > 0
                        || $document->getElementsByTagName('svg')->length > 0)) {
                    $this->block_disallowed_schemes_in_descendants($document);
                }

                // If image handling (caching, etc.) is enabled, cache and rewrite all the image tags.
                if ($this->image_handler !== '' && $this->enable_cache) {
                    $images = $document->getElementsByTagName('img');

                    foreach ($images as $img) {
                        if ($img->hasAttribute('src')) {
                            $src = $img->getAttribute('src') ?? '';
                            $image_url = $this->cache_namefilter->filter($src);
                            $cache = $this->get_cache($image_url);

                            if ($cache->get_data($image_url, false)) {
                                $img->setAttribute('src', $this->image_handler . $image_url);
                            } else {
                                try {
                                    $file = $this->get_http_client()->request(
                                        Client::METHOD_GET,
                                        $src,
                                        ['X-FORWARDED-FOR' => $_SERVER['REMOTE_ADDR']]
                                    );
                                } catch (ClientException $th) {
                                    continue;
                                }

                                if ((!Misc::is_remote_uri($file->get_final_requested_uri()) || ($file->get_status_code() === 200 || $file->get_status_code() > 206 && $file->get_status_code() < 300))) {
                                    if ($cache->set_data($image_url, ['headers' => $file->get_headers(), 'body' => $file->get_body_content()], $this->cache_duration)) {
                                        $img->setAttribute('src', $this->image_handler . $image_url);
                                    } else {
                                        trigger_error("$this->cache_location is not writable. Make sure you've set the correct relative or absolute path, and that the location is server-writable.", E_USER_WARNING);
                                    }
                                }
                            }
                        }
                    }
                }

                $data = $content !== null ? $content->innerHTML : '';
                if ($wrapped && !$this->remove_div) {
                    $data = '<div>' . $data . '</div>';
                }
            }

            if ($type & \SimplePie\SimplePie::CONSTRUCT_IRI) {
                $absolute = $this->registry->call(Misc::class, 'absolutize_url', [$data, $base]);
                if ($absolute !== false) {
                    $data = $absolute;
                }
            }

            if ($type & (\SimplePie\SimplePie::CONSTRUCT_TEXT | \SimplePie\SimplePie::CONSTRUCT_IRI)) {
                $data = htmlspecialchars($data, ENT_COMPAT, 'UTF-8');
            }

            if ($this->output_encoding !== 'UTF-8') {
                // This really returns string|false but changing encoding is uncommon and we are going to deprecate it, so let’s just lie to PHPStan in the interest of cleaner annotations.
                /** @var string */
                $data = $this->registry->call(Misc::class, 'change_encoding', [$data, 'UTF-8', $this->output_encoding]);
            }
        }
        return $data;
    }

    /**
     * Tell whether a Web browser reading the given markup as the content of a Web page would build the same HTML
     * as the serialization the markup comes from. Otherwise, e.g. `<button><div><button></button></div></button>`
     * stays in the article, but its second `<button>` would close, for the Web browser, the first one, which the article
     * content is inside, and scatter the rest of the article outside of it.
     * Only meaningful with the native `Dom\HTMLDocument` of PHP 8.4+, whose parser matches Web browsers,
     * unlike the legacy parser of PHP < 8.4 and its polyfill.
     */
    private function parses_back(string $html): bool
    {
        // As a Web browser would read the markup in the middle of the Web page: UTF-8, rather than trusting a `<meta charset>`
        $document = \Dom\HTMLDocument::createFromString('<!DOCTYPE html><html><head></head><body><div>' . $html . '</div></body></html>', \LIBXML_NOERROR, 'UTF-8');
        $body = $document->getElementsByTagName('body')->item(0);
        $div = $body !== null ? $body->firstElementChild : null;
        if (!$div instanceof \Dom\Element) {
            return false;
        }
        // `saveHtml()` puts line feeds around e.g. the content of `<pre>`, which serialization of the read-back tree keeps
        return str_replace(["\r", "\n"], '', $div->innerHTML) === str_replace(["\r", "\n"], '', $html);
    }

    /**
     * Elements whose content is read by Web browsers as text up to their first matching end tag,
     * whereas HTML parsers may build child elements in them: all of them in the legacy libxml2
     * parser (under PHP 8.4), and `<noscript>` in `Dom\HTMLDocument`, because server-side
     * parsing of the HTML5 parser has scripting disabled.
     * Serializing such child elements would let e.g. `<xmp><a title="<!--</xmp><img>-->">`
     * end the element early in a browser and turn the rest of the attribute value into live markup.
     * `<script>` and `<style>` are not listed because libxml2 already parses their content as text.
     * @var list<string>
     */
    private const RAW_TEXT_ELEMENTS = [
        'iframe',
        'noembed',
        'noframes',
        'noscript',
        'plaintext',
        'textarea',
        'title',
        'xmp',
    ];

    /**
     * Replace the content of raw text elements by its text only.
     *
     * Serializing child elements there would let e.g. `<xmp><a title="<!--</xmp><img>-->">`
     * end the element early in a browser and turn the rest of the attribute value into live markup.
     *
     * The legacy libxml2 parser (under PHP 8.4) builds child elements in all of the listed elements,
     * whereas the native HTML5 parser (PHP 8.4+) only does in `<noscript>`, whose text children `saveHtml()`
     * serializes literally, without escaping markup characters in attribute values.
     * @param \Dom\Document|\DOMDocument $document
     */
    private function flatten_raw_text_elements($document, bool $nativeHtml5): void
    {
        $names = $nativeHtml5 ? ['noscript'] : self::RAW_TEXT_ELEMENTS;
        $outermostElements = [];
        foreach ($names as $name) {
            // Much faster than an XPath query, as long as the DOM is not modified while iterating the live collection
            /** @var \Dom\Element|\DOMElement $element */
            foreach ($document->getElementsByTagName($name) as $element) {
                if (!$element->hasChildNodes()) {
                    continue;
                }
                // Flattening the outermost element already removes all its descendant elements,
                // so the descendants may be left to it rather than flattened one by one:
                // flattening N nested copies separately copies their text N times, whereas flattening the outermost one is enough.
                for ($ancestor = $element->parentNode; $ancestor !== null; $ancestor = $ancestor->parentNode) {
                    if ($ancestor instanceof \Dom\Element
                        && in_array($ancestor->localName, $names, true)) {
                        continue 2;
                    }
                }
                $outermostElements[] = $element;
            }
        }
        foreach ($outermostElements as $element) {
            $text = $element->textContent;
            while (($child = $element->firstChild) !== null) {
                // This also removes comments and processing instructions, which `textContent` omits
                $element->removeChild($child);
            }
            if ($text !== '') {
                $ownerDocument = $element->ownerDocument;
                assert($ownerDocument !== null, 'For PHPStan, element must have an owner document');
                // Not `new \Dom\Text($text)`, which the `Dom\` polyfill (PHP < 8.4) does not implement
                $element->appendChild($ownerDocument->createTextNode($text));
            }
        }
    }

    /**
     * @param int-mask-of<SimplePie::CONSTRUCT_*> $type
     * @return string
     */
    protected function preprocess(string $html, int $type)
    {
        $ret = '';
        $html = preg_replace('%</?(?:html|body)[^>]*?'.'>%is', '', $html);
        if ($type & ~\SimplePie\SimplePie::CONSTRUCT_XHTML) {
            // Atom XHTML constructs are wrapped with a div by default
            // Note: No protection if $html contains a stray </div>!
            $html = '<div>' . $html . '</div>';
            $ret .= '<!DOCTYPE html>';
            $content_type = 'text/html';
        } else {
            $ret .= '<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">';
            $content_type = 'application/xhtml+xml';
        }

        $ret .= '<html><head>';
        $ret .= '<meta http-equiv="Content-Type" content="' . $content_type . '; charset=utf-8" />';
        $ret .= '</head><body>' . $html . '</body></html>';
        return $ret;
    }

    /**
     * @param \Dom\Document|\DOMDocument $document
     * @param array<string>|string $attributes
     * @return void
     */
    public function replace_urls($document, string $tag, $attributes)
    {
        if (!is_array($attributes)) {
            $attributes = [$attributes];
        }

        if (!is_array($this->strip_htmltags) || !in_array($tag, $this->strip_htmltags)) {
            $elements = $document->getElementsByTagName($tag);
            foreach ($elements as $element) {
                foreach ($attributes as $attribute) {
                    if ($element->hasAttribute($attribute)) {
                        $rawValue = $element->getAttribute($attribute) ?? '';
                        $value = $this->registry->call(Misc::class, 'absolutize_url', [$rawValue, $this->base]);
                        $uri = is_string($value) ? $value : $rawValue;
                        // Block disallowed URI protocols (e.g. javascript:), otherwise force HTTPS where applicable
                        if ($this->disallowed_uri_schemes !== [] && !$this->is_allowed_uri($tag, $attribute, $uri)) {
                            $element->setAttribute($attribute, 'unsafe:' . $uri);
                        } elseif (is_string($value)) {
                            $element->setAttribute($attribute, $this->https_url($value));
                        }
                    }
                }
            }
        }
    }

    /**
     * @param array<int, string> $match
     * @return string
     */
    public function do_strip_htmltags(array $match)
    {
        if ($this->encode_instead_of_strip) {
            if (isset($match[4]) && !in_array(strtolower($match[1]), ['script', 'style'])) {
                $match[1] = htmlspecialchars($match[1], ENT_COMPAT, 'UTF-8');
                $match[2] = htmlspecialchars($match[2], ENT_COMPAT, 'UTF-8');
                return "&lt;$match[1]$match[2]&gt;$match[3]&lt;/$match[1]&gt;";
            } else {
                return htmlspecialchars($match[0], ENT_COMPAT, 'UTF-8');
            }
        } elseif (isset($match[4]) && !in_array(strtolower($match[1]), ['script', 'style'])) {
            return $match[4];
        } else {
            return '';
        }
    }

    /**
     * Keep only allowed HTML elements (tags) and their allowed attributes,
     * and rewrite `srcset` URLs on `<img>` and `<source>`.
     *
     * @param \Dom\Node|\DOMNode|\DOMElement|\Dom\Element $element
     */
    protected function enforce_allowed_html_nodes($element, bool $allow_data_attr = true, bool $allow_aria_attr = true): void
    {
        if ($element instanceof \DOMElement || $element instanceof \Dom\Element) {
            // NB: `tagName` of namespaced HTML elements is uppercased by libxml.
            // Use `localName` instead, which is ASCII-lowercased as per HTML,
            // except for case-adjusted SVG/MathML tag names (e.g. `foreignObject`).
            $tag = $element->localName;
            $parent = $element->parentNode;
            if (!in_array($tag, ['html', 'head', 'body', 'div'], true)
                && !isset($this->allowed_html_elements_with_attributes[$tag])) {
                if (!in_array($tag, ['script', 'style', 'svg', 'math', 'template', 'annotation', 'annotation-xml', 'malignmark', 'mglyph'], true)) {
                    // Preserve children inside the disallowed element
                    $nextSibling = $element->nextSibling;
                    while ($element->firstChild !== null) {
                        $child = $element->firstChild;
                        if ($child instanceof \DOMText || $child instanceof \Dom\Text) {
                            $child->nodeValue = htmlspecialchars($child->nodeValue ?? '', ENT_QUOTES, 'UTF-8');
                        }
                        if ($parent !== null) {
                            if ($nextSibling !== null) {
                                $parent->insertBefore($child, $nextSibling);
                            } else {
                                $parent->appendChild($child);
                            }
                        }
                        $this->enforce_allowed_html_nodes($child, $allow_data_attr, $allow_aria_attr);
                    }
                }
                if ($parent !== null) {
                    if ($element instanceof \DOMElement) {
                        $parent->removeChild($element);
                    } elseif ($parent instanceof \Dom\Element || $parent instanceof \Dom\Document) {
                        $parent->removeChild($element);
                    }
                    return;
                }
            }
            $allowed_attrs = array_merge($this->allowed_html_elements_with_attributes[$tag] ?? [], $this->allowed_html_attributes);
            $attributes = $element->attributes ?? [];
            for ($i = $attributes->length - 1; $i >= 0; $i--) {
                $attrNode = $attributes[$i];
                $attr = $attrNode->nodeName;
                // Skip data-*, aria-* if allowed
                if (($allow_data_attr && substr($attr, 0, 5) === 'data-')
                    || ($allow_aria_attr && substr($attr, 0, 5) === 'aria-')) {
                    continue;
                }

                if (!in_array($attr, $allowed_attrs, true)) {
                    $element->removeAttributeNode($attrNode);
                }
            }

            if (in_array($tag, ['img', 'source'], true) && $element->hasAttribute('srcset')) {
                $this->rewrite_img_srcset($element);
            }
        }
        if ($element instanceof \DOMElement || $element instanceof \Dom\Element || $element instanceof \DOMDocument || $element instanceof \Dom\Document) {
            for ($i = $element->childNodes->length - 1; $i >= 0; $i--) {
                $child = $element->childNodes->item($i);
                if ($child !== null) {
                    $this->enforce_allowed_html_nodes($child, $allow_data_attr, $allow_aria_attr);
                }
            }
        }
    }

    public function is_allowed_scheme(string $uri): bool
    {
        $pos = strpos($uri, ':');
        if ($pos === false) {
            return true;
        }
        $scheme = strtolower(substr($uri, 0, $pos));
        if (!ctype_alnum($scheme)) {
            return false;
        }
        return !in_array($scheme, $this->disallowed_uri_schemes, true);
    }

    /**
     * Elements/attributes on which a `data:` URI carrying an image is still allowed
     * even when the `data` scheme is otherwise disallowed. Such URIs are inert
     * (an `<img>` never executes script), whereas `data:` on navigational or framing
     * attributes (`<a href>`, `<iframe src>`, ...) may load attacker-controlled HTML.
     * @var array<string, list<string>>
     */
    private const DATA_IMAGE_URI_ALLOWED = [
        'image' => ['src'],
        'img' => ['src'],
        'video' => ['poster'],
    ];

    /**
     * Like {@see is_allowed_scheme()}, but aware of the element and attribute the URI sits on,
     * so that `data:image/...` can stay allowed on image-bearing attributes while `data:` is
     * blocked elsewhere (e.g. `<a href="data:text/html,...">`, `<iframe src="data:...">`).
     */
    public function is_allowed_uri(string $tag, string $attribute, string $uri): bool
    {
        $pos = strpos($uri, ':');
        if ($pos !== false && strtolower(substr($uri, 0, $pos)) === 'data'
            && in_array('data', $this->disallowed_uri_schemes, true)
            && in_array($attribute, self::DATA_IMAGE_URI_ALLOWED[strtolower($tag)] ?? [], true)
            && preg_match('%^data:image/[a-z0-9.+-]+[;,]%i', $uri) === 1) {
            return true;
        }
        return $this->is_allowed_scheme($uri);
    }

    /**
     * Block disallowed URI schemes (protocols) on elements carrying an href attribute.
     *
     * This handles MathML and SVG elements which permit href on arbitrary descendant elements
     * For SVG, also checks xlink:href attribute.
     *
     * @param \Dom\Document|\DOMDocument $document
     */
    private function block_disallowed_schemes_in_descendants($document): void
    {
        // Note: content is parsed via the HTML5 parser, which does not namespace-process attributes
        // A single pass over the DOM, in document order. Querying the descendants of every `<math>` and `<svg>`
        // with XPath would reach an element once for each such ancestor, which does not scale for `<math><math>...`
        $root = null; // The outermost `<math>` or `<svg>` enclosing the current node, or `null` outside of any
        $node = $document->documentElement;
        while ($node !== null) {
            if ($node instanceof \Dom\Element) {
                if ($root === null && in_array($node->localName, ['math', 'svg'], true)) {
                    $root = $node;
                }
                if ($root !== null && $node->hasAttribute('href')) {
                    $href = $node->getAttribute('href') ?? '';
                    if (!$this->is_allowed_scheme($href)) {
                        $node->setAttribute('href', 'unsafe:' . $href);
                    }
                }
                if ($root !== null && $node->hasAttribute('xlink:href')) {
                    $href = $node->getAttribute('xlink:href') ?? '';
                    if (!$this->is_allowed_scheme($href)) {
                        $node->setAttribute('xlink:href', 'unsafe:' . $href);
                    }
                }
            }
            // Move on in document order: down to the first child if there is one,
            // otherwise to the next sibling of the nearest ancestor-or-self having one
            $next = $node->firstChild;
            while ($next === null && $node !== null) {
                if ($node === $root) {
                    $root = null;
                }
                $next = $node->nextSibling;
                if ($next === null) {
                    $node = $node->parentNode;
                }
            }
            $node = $next;
        }
    }

    /**
     * @param \Dom\Document|\DOMDocument $document
     * @param int-mask-of<SimplePie::CONSTRUCT_*> $type
     * @return void
     */
    protected function strip_tag(string $tag, $document, \Dom\XPath $xpath, int $type)
    {
        $body = $document->getElementsByTagName('body')->item(0);
        if ($body === null) {
            return;
        }
        // Much faster than an XPath query. Matches the tag in any namespace (e.g. `image` exists in both XHTML and SVG).
        // Copied into an array, as the live collection would skip elements when they are removed while iterating.
        $elements = iterator_to_array($body->getElementsByTagName($tag), false);

        if ($this->encode_instead_of_strip) {
            foreach ($elements as $element) {
                if (!$element instanceof \DOMElement && !$element instanceof \Dom\Element) {
                    continue;
                }
                $fragment = $document->createDocumentFragment();

                // For elements which aren't script or style, include the tag itself
                if (!in_array($tag, ['script', 'style'])) {
                    $text = '<' . $tag;
                    $attrs = [];
                    foreach ($element->attributes as $name => $attr) {
                        $value = $attr->value;

                        // In XHTML, empty values should never exist, so we repeat the value
                        if (empty($value) && ($type & \SimplePie\SimplePie::CONSTRUCT_XHTML)) {
                            $value = $name;
                        }
                        // For HTML, empty is fine
                        elseif (empty($value) && ($type & \SimplePie\SimplePie::CONSTRUCT_HTML)) {
                            $attrs[] = $name;
                            continue;
                        }

                        // Standard attribute text
                        $attrs[] = $name . '="' . $attr->value . '"';
                    }
                    $text .= ' ' . implode(' ', $attrs);
                    $text .= '>';
                    $fragment->appendChild($document->createTextNode($text));
                }

                $number = $element->childNodes->length;
                for ($i = $number; $i > 0; $i--) {
                    if (($child = $element->childNodes->item(0)) !== null) {
                        $fragment->appendChild($child);
                    }
                }

                if (!in_array($tag, ['script', 'style'])) {
                    $fragment->appendChild($document->createTextNode('</' . $tag . '>'));
                }

                $parentNode = $element->parentNode;
                if ($element instanceof \DOMElement) {
                    if ($parentNode !== null) {
                        $parentNode->replaceChild($fragment, $element);
                    }
                } elseif ($parentNode instanceof \Dom\Element || $parentNode instanceof \Dom\Document) {
                    $parentNode->replaceChild($fragment, $element);
                }
            }

            return;
        } elseif (in_array($tag, ['script', 'style'])) {
            foreach ($elements as $element) {
                if (($parentNode = $element->parentNode) !== null) {
                    $parentNode->removeChild($element);
                }
            }

            return;
        } else {
            foreach ($elements as $element) {
                $fragment = $document->createDocumentFragment();
                $number = $element->childNodes->length;
                for ($i = $number; $i > 0; $i--) {
                    if (($child = $element->childNodes->item(0)) !== null) {
                        $fragment->appendChild($child);
                    }
                }

                if (($parentNode = $element->parentNode) !== null) {
                    $parentNode->replaceChild($fragment, $element);
                }
            }
        }
    }

    /**
     * @return void
     */
    protected function strip_attr(string $attrib, \Dom\XPath $xpath)
    {
        try {
            $elements = $xpath->query('//*[@' . $attrib . ']');
        } catch (\Throwable $ex) {
            throw new \SimplePie\Exception(sprintf(
                '%s(): Possibly malformed expression, check argument #1 ($attrib)',
                __METHOD__
            ), 1);
        }

        /** @var \Dom\Element $element */
        foreach ($elements as $element) {
            $element->removeAttribute($attrib);
        }
    }

    /**
     * @return void
     */
    protected function rename_attr(string $attrib, \Dom\XPath $xpath)
    {
        try {
            $elements = $xpath->query('//*[@' . $attrib . ']');
        } catch (\Throwable $ex) {
            throw new \SimplePie\Exception(sprintf(
                '%s(): Possibly malformed expression, check argument #1 ($attrib)',
                __METHOD__
            ), 1);
        }

        /** @var \Dom\Element $element */
        foreach ($elements as $element) {
            $element->setAttribute('data-sanitized-' . $attrib, $element->getAttribute($attrib) ?? '');
            $element->removeAttribute($attrib);
        }
    }

    /**
     * @param array<string, string> $valuePairs
     * @param \Dom\Document|\DOMDocument $document
     * @return void
     */
    protected function add_attr(string $tag, array $valuePairs, $document)
    {
        $elements = $document->getElementsByTagName($tag);
        /** @var \Dom\Element $element */
        foreach ($elements as $element) {
            foreach ($valuePairs as $attrib => $value) {
                $element->setAttribute($attrib, $value);
            }
        }
    }

    /**
     * Get a DataCache
     *
     * @param string $image_url Only needed for BC, can be removed in SimplePie 2.0.0
     *
     * @return DataCache
     */
    private function get_cache(string $image_url = ''): DataCache
    {
        if ($this->cache === null) {
            // @trigger_error(sprintf('Not providing as PSR-16 cache implementation is deprecated since SimplePie 1.8.0, please use "SimplePie\SimplePie::set_cache()".'), \E_USER_DEPRECATED);
            $cache = $this->registry->call(Cache::class, 'get_handler', [
                $this->cache_location,
                $image_url,
                Base::TYPE_IMAGE
            ]);

            return new BaseDataCache($cache);
        }

        return $this->cache;
    }

    /**
     * Get a HTTP client
     */
    private function get_http_client(): Client
    {
        if ($this->http_client === null) {
            $this->http_client = new FileClient(
                $this->registry,
                [
                    'timeout' => $this->timeout,
                    'redirects' => 5,
                    'useragent' => $this->useragent,
                    'force_fsockopen' => $this->force_fsockopen,
                    'curl_options' => $this->curl_options,
                ]
            );
        }

        return $this->http_client;
    }

    /**
     * Give every URL in `srcset` the same treatment `replace_urls()` gives a
     * single-URL attribute: absolutise against the document base, block a
     * disallowed URI scheme, force HTTPS where configured. `srcset` holds a
     * list rather than one URL, so it cannot go in `replace_url_attributes`
     * and nothing else in the pipeline touches it.
     *
     * For `<img>` only, when `src` is empty or a recognised placeholder
     * (lazy-loading pattern), write the smallest `Nw` entry (or, failing
     * that, the lowest-density `Nx` entry) as a fallback. The browser uses
     * `srcset` for actual selection; `src` only loads when `srcset` can't be
     * honoured (legacy browsers, non-browser API consumers), so the smallest
     * is the safest fallback by bandwidth and is never larger than what
     * `srcset` would have picked. This runs before `replace_urls()`, so that
     * `src` still goes through the normal single-URL pass afterwards.
     *
     * @param \DOMElement|\Dom\Element $element
     */
    private function rewrite_img_srcset($element): void
    {
        $entries = $this->parse_srcset($element->getAttribute('srcset') ?? '');
        if ($entries === []) {
            return;
        }
        $absolutised = [];
        foreach ($entries as $e) {
            $abs = $this->registry->call(Misc::class, 'absolutize_url', [$e['url'], $this->base]);
            if (!is_string($abs) || $abs === '') {
                continue;
            }
            // Same condition as replace_urls(), but a blocked entry is dropped
            // instead of being kept with an `unsafe:` prefix: an entry the
            // browser must never pick has no reason to stay in the candidate
            // list, and unlike `src` the attribute tolerates being shorter.
            if ($this->disallowed_uri_schemes !== [] && !$this->is_allowed_uri($element->localName ?? '', 'srcset', $abs)) {
                continue;
            }
            $absolutised[] = ['url' => $this->https_url($abs), 'descriptor' => $e['descriptor'], 'w' => $e['w'], 'x' => $e['x']];
        }
        if ($absolutised === []) {
            $element->removeAttribute('srcset');
            return;
        }
        $element->setAttribute('srcset', implode(', ', array_map(
            static function (array $e): string {
                return $e['descriptor'] === '' ? $e['url'] : $e['url'] . ' ' . $e['descriptor'];
            },
            $absolutised
        )));

        // `<source>` (inside `<picture>`) has no `src` attribute; only `<img>`
        // needs a fallback `src` rewrite when its current value is a placeholder.
        // `localName` instead is ASCII-lowercased as per HTML (contrary to `tagName`).
        if ($element->localName !== 'img') {
            return;
        }
        $current = $element->getAttribute('src') ?? '';
        if (!$this->is_placeholder_src($current)) {
            return;
        }
        $candidates = array_values(array_filter($absolutised, static function (array $e): bool {
            return $e['w'] > 0;
        }));
        if ($candidates !== []) {
            usort($candidates, static function (array $a, array $b): int {
                return $a['w'] <=> $b['w'];
            });
        } else {
            $candidates = array_values(array_filter($absolutised, static function (array $e): bool {
                return $e['x'] > 0.0;
            }));
            usort($candidates, static function (array $a, array $b): int {
                return $a['x'] <=> $b['x'];
            });
        }
        if ($candidates === []) {
            return;
        }
        $element->setAttribute('src', $candidates[0]['url']);
    }

    /**
     * A `src` value is treated as a lazy-load placeholder if it is empty,
     * matches the de-facto universal 1x1 transparent GIF marker (base64
     * encoding of the GIF89a header for a 1x1 transparent image), or is
     * any other `data:` URI under 128 characters. The threshold sits
     * between common placeholder sizes (~70-120 chars) and the smallest
     * useful inline rasters (~200+ chars).
     */
    private function is_placeholder_src(string $src): bool
    {
        return $src === '' ||
            (strpos($src, 'data:') === 0 &&
                (strlen($src) < 128 || strpos($src, 'data:image/gif;base64,R0lGODlh') === 0));
    }

    /**
     * Follows the WHATWG srcset parsing algorithm rather than splitting on
     * every comma: a URL is a run of non-whitespace, so unencoded commas
     * inside URLs (Cloudinary, WordPress image CDNs) do not break entries
     * apart. A comma only separates entries when it ends a URL or follows
     * a descriptor.
     *
     * @return list<array{url: string, descriptor: string, w: int, x: float}>
     *         `descriptor` is `''` when the source entry has no descriptor
     *         (browser implies `1x`, so `x` is 1.0); `w` is 0 and `x` is
     *         0.0 when the descriptor is not of that kind. Both are used
     *         when picking a fallback `src`.
     */
    private function parse_srcset(string $srcset): array
    {
        $out = [];
        $len = strlen($srcset);
        $pos = 0;
        while ($pos < $len) {
            // Skip whitespace and separating commas
            while ($pos < $len && (ctype_space($srcset[$pos]) || $srcset[$pos] === ',')) {
                $pos++;
            }
            $start = $pos;
            while ($pos < $len && !ctype_space($srcset[$pos])) {
                $pos++;
            }
            $url = (string) substr($srcset, $start, $pos - $start);
            if ($url === '') {
                break;
            }
            $descriptor = '';
            if (substr($url, -1) === ',') {
                // Trailing comma terminates the entry: URL without descriptor
                $url = rtrim($url, ',');
            } else {
                $end = strpos($srcset, ',', $pos);
                if ($end === false) {
                    $end = $len;
                }
                $descriptor = trim((string) substr($srcset, $pos, $end - $pos));
                $pos = $end;
            }
            if ($url === '') {
                continue;
            }
            $w = (preg_match('/^(\d+)w$/', $descriptor, $m) === 1) ? (int)$m[1] : 0;
            $x = $descriptor === '' ? 1.0
                : ((preg_match('/^(\d+(?:\.\d+)?)x$/', $descriptor, $m) === 1) ? (float)$m[1] : 0.0);
            $out[] = ['url' => $url, 'descriptor' => $descriptor, 'w' => $w, 'x' => $x];
        }
        return $out;
    }
}

class_alias('SimplePie\Sanitize', 'SimplePie_Sanitize');
