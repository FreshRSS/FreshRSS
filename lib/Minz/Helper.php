<?php
declare(strict_types=1);

/**
 * MINZ - Copyright 2011 Marien Fressinaud
 * Licensed under AGPL3 <https://www.gnu.org/licenses/>
*/

/**
 * The Minz_Helper class contains some misc. help functions
 */
final class Minz_Helper {

	/**
	 * Wrapper for htmlspecialchars.
	 * Force UTF-8 value and can be used on array too.
	 *
	 * @phpstan-template T of mixed
	 * @param T $var
	 * @return T
	 */
	public static function htmlspecialchars_utf8(mixed $var, int $flags = ENT_COMPAT): mixed {
		if (is_array($var)) {
			// @phpstan-ignore return.type
			return array_map(fn($v) => self::htmlspecialchars_utf8($v, $flags), $var);
		} elseif (is_string($var)) {
			// @phpstan-ignore return.type
			return htmlspecialchars($var, $flags, 'UTF-8');
		} else {
			return $var;
		}
	}
}
