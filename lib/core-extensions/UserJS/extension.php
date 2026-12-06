<?php
declare(strict_types=1);

final class UserJSExtension extends Minz_Extension {
	public string $js_rules = '';
	private const FILENAME = 'script.js';

	#[\Override]
	public function init(): void {
		parent::init();

		$this->registerTranslates();
		if ($this->hasFile(self::FILENAME)) {
			Minz_View::appendScript($this->getFileUrl(self::FILENAME, isStatic: false));
		}
	}

	#[\Override]
	public function handleConfigureAction(): void {
		parent::init();

		$this->registerTranslates();

		if (FreshRSS_Auth::requestReauth()) {
			return;
		}

		if (Minz_Request::isPost()) {
			$js_rules = Minz_Request::paramString('js-rules', plaintext: true);
			$this->saveFile(self::FILENAME, $js_rules);
			FreshRSS_UserDAO::touch();
			// Redirect (Post/Redirect/Get) so the next page is built after the save,
			// with a fresh cache-busting URL for the updated script; back to the slider if saved from it
			$params = ['e' => $this->getName()];
			if (Minz_Request::paramBoolean('slider')) {
				$params += ['slider' => '1', '#' => 'slider'];
			}
			Minz_Request::good(_t('feedback.conf.updated'), ['c' => 'extension', 'a' => 'configure', 'params' => $params]);
		}

		$this->js_rules = '';
		if ($this->hasFile(self::FILENAME)) {
			$this->js_rules = htmlspecialchars($this->getFile(self::FILENAME) ?? '', ENT_NOQUOTES, 'UTF-8');
		}
	}
}
