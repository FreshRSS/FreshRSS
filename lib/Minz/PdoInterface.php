<?php
declare(strict_types=1);

/**
 * MINZ - Copyright 2011 Marien Fressinaud
 * Licensed under AGPL3 <https://www.gnu.org/licenses/>
 */

/**
 * Interface implemented by all the database connection wrappers,
 * useful e.g. as an intersection type in {@see Minz_ModelPdo}.
 */
interface Minz_PdoInterface {
	public function dbType(): string;

	public function prefix(): string;

	public function setPrefix(string $prefix): void;
}
