<?php
declare(strict_types=1);

final class UserCSSExtension extends Minz_Extension {
	public string $css_rules = '';
	private const FILENAME = 'style.css';

	#[\Override]
	public function init(): void {
		parent::init();

		$this->registerTranslates();
		if ($this->hasFile(self::FILENAME)) {
			Minz_View::appendStyle($this->getFileUrl(self::FILENAME, isStatic: false));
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
			$css_rules = Minz_Request::paramString('css-rules', plaintext: true);
			$this->saveFile(self::FILENAME, $css_rules);
			FreshRSS_UserDAO::touch();
			// Redirect (Post/Redirect/Get) so the next page is built after the save,
			// with a fresh cache-busting URL for the updated stylesheet; back to the slider if saved from it
			$params = ['e' => $this->getName()];
			if (Minz_Request::paramBoolean('slider')) {
				$params += ['slider' => '1', '#' => 'slider'];
			}
			Minz_Request::good(_t('feedback.conf.updated'), ['c' => 'extension', 'a' => 'configure', 'params' => $params]);
		}

		$this->css_rules = '';
		if ($this->hasFile(self::FILENAME)) {
			$this->css_rules = htmlspecialchars($this->getFile(self::FILENAME) ?? '', ENT_NOQUOTES, 'UTF-8');
		}
	}
}
