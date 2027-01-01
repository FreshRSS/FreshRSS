<?php
declare(strict_types=1);

final class FreshRSS_text_Util {
	/**
	 * Compute a diff as HTML marking the changes between two lists of text lines.
	 * Delegated to a `plain_text_diff` hook when provided by an extension, which allows Git-diff-like,
	 * word-level or side-by-side implementations: it must return a string of already HTML-escaped inner HTML,
	 * wrapped by the caller in `<pre class="text-plain">`, or null to decline to the next extension or to the fallback.
	 * The fallback is a plain list of the inserted (➕) and deleted (➖) lines, HTML-escaped.
	 *
	 * @param list<string> $previousLines
	 * @param list<string> $lines
	 * @return string Empty when the two lists contain exactly the same lines.
	 */
	public static function diffPlainText(array $previousLines, array $lines): string {
		$diff = Minz_ExtensionManager::callHook(Minz_HookType::PlainTextDiff, $previousLines, $lines);
		if (is_string($diff)) {
			return $diff;
		}

		$previousCounts = array_count_values($previousLines);
		$insertions = [];
		foreach ($lines as $line) {
			if (($previousCounts[$line] ?? 0) > 0) {
				$previousCounts[$line]--;
			} else {
				$insertions[] = $line;
			}
		}
		$lineCounts = array_count_values($lines);
		$deletions = [];
		foreach ($previousLines as $line) {
			if (($lineCounts[$line] ?? 0) > 0) {
				$lineCounts[$line]--;
			} else {
				$deletions[] = $line;
			}
		}
		$diff = '';
		if ($insertions !== []) {
			$diff .= "➕\n" . implode("\n", $insertions);
		}
		if ($deletions !== []) {
			$diff .= ($diff === '' ? '' : "\n") . "➖\n" . implode("\n", $deletions);
		}
		return $diff === '' ? '' : htmlspecialchars($diff);
	}
}
