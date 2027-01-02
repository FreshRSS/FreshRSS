<?php
declare(strict_types=1);

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class navMenuTest extends \PHPUnit\Framework\TestCase {
	private string $username;

	#[\Override]
	protected function setUp(): void {
		FreshRSS_Context::initSystem();
		Minz_Session::init('FreshRSS', volatile: true);
		Minz_Translate::init('en');
		$this->username = 'phpunit-navmenu-' . bin2hex(random_bytes(4));
		mkdir(USERS_PATH . '/' . $this->username);
		file_put_contents(USERS_PATH . '/' . $this->username . '/config.php',
			'<?php return ' . var_export(['passwordHash' => ''], true) . ';');
		FreshRSS_Context::systemConf()->auth_type = 'none';
		Minz_Session::_params([Minz_User::CURRENT_USER => $this->username]);
		self::assertTrue(FreshRSS_Auth::giveAccess());
	}

	#[\Override]
	protected function tearDown(): void {
		recursive_unlink(USERS_PATH . '/' . $this->username);
	}

	private static function renderNavMenu(): Dom\XPath {
		Minz_Request::_controllerName('index');
		Minz_Request::_actionName('normal');
		Minz_Request::_params([]);
		FreshRSS_Context::updateUsingRequest(false);

		$view = new FreshRSS_View();
		$view->_path('../layout/nav_menu.phtml');
		// Fragment of a page, so prefix with `<!DOCTYPE html>`
		$doc = Dom\HTMLDocument::createFromString('<!DOCTYPE html>' . $view->renderToString(), Dom\HTML_NO_DEFAULT_NS);
		return new Dom\XPath($doc);
	}

	public function testIconOnlyControlsHaveAccessibleNames(): void {
		$xpath = self::renderNavMenu();
		$names = [
			'//div[@id="nav_menu_toggle_aside"]/button' => 'Toggle sidebar',
			'//a[@id="toggle-read"]' => 'Show read',
			'//a[@id="toggle-unread"]' => 'Show unread',
			'//a[@id="toggle-starred"]' => 'Show favourites',
			'//a[@id="toggle-non-starred"]' => 'Show non-favourites',
			'//a[@id="toggle-search"]' => 'Search words or #tags',
			'//div[@id="dropdown-search-wrapper"]//button[@type="submit"]' => 'Search',
			'//a[@id="toggle-userqueries"]' => 'User queries',
			'//div[@id="nav_menu_queries"]//li[contains(concat(" ", normalize-space(@class), " "), " dropdown-header ")]/a' => 'Configuration',
			'//div[@id="nav_menu_read"]/a[contains(concat(" ", normalize-space(@class), " "), " dropdown-toggle ")]' => 'Open menu',
			'//div[@id="nav_menu_views"]/a[contains(concat(" ", normalize-space(@class), " "), " view-normal ")]' => 'Normal view',
			'//div[@id="nav_menu_views"]/a[contains(concat(" ", normalize-space(@class), " "), " view-global ")]' => 'Global view',
			'//div[@id="nav_menu_views"]/a[contains(concat(" ", normalize-space(@class), " "), " view-reader ")]' => 'Reading view',
			'//a[@id="actualize"]' => 'Update feeds',
		];
		foreach ($names as $query => $name) {
			$nodes = $xpath->query($query);
			self::assertSame(1, $nodes->length, $query);
			$node = $nodes->item(0);
			self::assertInstanceOf(Dom\Element::class, $node, $query);
			self::assertSame($name, $node->getAttribute('aria-label'), $query);
		}
	}
}
