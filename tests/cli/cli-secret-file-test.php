#!/usr/bin/env php
<?php
declare(strict_types=1);
require __DIR__ . '/../../cli/_cli.php';

// Test harness for cliReadSecretFile(), launched by CliReadSecretFileTest in a separate process,
// so that a failing secret (which ends the process through fail()) does not abort PHPUnit.
$argv = $_SERVER['argv'] ?? null;
$source = is_array($argv) && isset($argv[1]) && is_string($argv[1]) ? $argv[1] : '';

echo base64_encode(cliReadSecretFile($source)), "\n";
