#!/usr/bin/env php
<?php
declare(strict_types=1);
require __DIR__ . '/_cli.php';

performRequirementCheck(FreshRSS_Context::systemConf()->db['type'] ?? '');

$cliOptions = new class extends CliOptionsParser {
	public string $user;

	public function __construct() {
		$this->addRequiredOption('user', (new CliOption('user')));
		parent::__construct();
	}
};

if (!empty($cliOptions->errors)) {
	fail('FreshRSS error: ' . array_shift($cliOptions->errors) . "\n" . $cliOptions->usage);
}

$username = cliInitUser($cliOptions->user);

echo 'FreshRSS applying labels to existing articles for user “', $username, "”…\n";

$nbEntries = FreshRSS_Factory::createEntryDao()->count();
$nbLabels = $nbEntries < 0 ? false : FreshRSS_feed_Controller::applyLabelActions($nbEntries);
if ($nbLabels === false) {
	fail('FreshRSS error: database error while applying labels, see the logs of user: ' . $username);
}

invalidateHttpCache($username);

echo "FreshRSS applied {$nbLabels} labels for {$username}\n";

done(true);
