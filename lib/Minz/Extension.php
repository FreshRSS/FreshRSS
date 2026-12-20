<?php
declare(strict_types=1);

/**
 * The extension base class.
 *
 * @phpstan-type ExtensionMetadata array{name:string,entrypoint:string,author?:string,description?:string,version?:string,type?:'system'|'user',path:string}
 */
abstract class Minz_Extension {
	private readonly string $name;
	private readonly string $entrypoint;
	private readonly string $path;
	private string $author;
	private string $description;
	private string $version;
	/** @var 'system'|'user' */
	private string $type;
	/** @var array<string,mixed>|null */
	private ?array $user_configuration = null;
	/** @var array<string,mixed>|null */
	private ?array $system_configuration = null;

	/** @var array{0:'system',1:'user'} */
	public static array $authorized_types = [
		'system',
		'user',
	];

	private bool $is_enabled;

	/** @var array<string,string> */
	protected array $csp_policies = [];

	/**
	 * The constructor to assign specific information to the extension.
	 *
	 * Available fields are:
	 * - name: the name of the extension (required).
	 * - entrypoint: the extension class name (required).
	 * - path: the pathname to the extension files (required).
	 * - author: the name and / or email address of the extension author.
	 * - description: a short description to describe the extension role.
	 * - version: a version for the current extension.
	 * - type: "system" or "user" (default).
	 *
	 * @param ExtensionMetadata $meta_info
	 * contains information about the extension.
	 */
	final public function __construct(array $meta_info) {
		if (!is_string($meta_info['name'] ?? null) || $meta_info['name'] === '') {
			throw new Minz_ExtensionException('Invalid `name` info!');
		}
		$this->name = $meta_info['name'];

		if (!is_string($meta_info['entrypoint'] ?? null) || $meta_info['entrypoint'] === '') {
			throw new Minz_ExtensionException('Invalid `entrypoint` info!', $this->name);
		}
		$this->entrypoint = $meta_info['entrypoint'];

		if (!is_string($meta_info['path'] ?? null) || $meta_info['path'] === '') {
			throw new Minz_ExtensionException('Invalid `path` info!', $this->name);
		}
		$this->path = $meta_info['path'];

		$this->author = $meta_info['author'] ?? '';
		$this->description = $meta_info['description'] ?? '';
		$this->version = isset($meta_info['version']) ? (string)$meta_info['version'] : '0.1';
		$this->setType($meta_info['type'] ?? 'user');

		$this->is_enabled = false;
	}

	/**
	 * Used when installing an extension (e.g. update the database scheme).
	 *
	 * @return string|true true if the extension has been installed or a string explaining the problem.
	 */
	public function install() {
		return true;
	}

	/**
	 * Used when uninstalling an extension (e.g. revert the database scheme to
	 * cancel changes from install).
	 *
	 * @return string|true true if the extension has been uninstalled or a string explaining the problem.
	 */
	public function uninstall() {
		return true;
	}

	/**
	 * Call at the initialization of the extension (i.e. when the extension is
	 * enabled by the extension manager).
	 * @return void
	 * @throws Minz_Exception
	 */
	public function init() {
		$this->migrateExtensionUserPath();
	}

	/**
	 * Set the current extension to enable.
	 */
	final public function enable(): void {
		$this->is_enabled = true;
	}

	final public function disable(): void {
		$this->is_enabled = false;
	}

	/**
	 * Return if the extension is currently enabled.
	 *
	 * @return bool true if extension is enabled, false otherwise.
	 */
	final public function isEnabled(): bool {
		return $this->is_enabled;
	}

	/**
	 * Return the content of the configure view for the current extension.
	 *
	 * @return string|false html content from ext_dir/configure.phtml, false if it does not exist.
	 */
	final public function getConfigureView(): string|false {
		$filename = $this->path . '/configure.phtml';
		if (!file_exists($filename)) {
			return false;
		}

		ob_start();
		include $filename;
		return ob_get_clean();
	}

	/**
	 * Handle the configure action.
	 * @return void
	 * @throws Minz_Exception
	 */
	public function handleConfigureAction() {
		$this->migrateExtensionUserPath();
	}

	/**
	 * @return non-empty-string
	 */
	final public function getName(): string {
		return $this->name;
	}
	/**
	 * @return non-empty-string
	 */
	final public function getEntrypoint(): string {
		return $this->entrypoint;
	}
	/**
	 * @return non-empty-string
	 */
	final public function getPath(): string {
		return $this->path;
	}
	/** Return whether the extension is shipped with FreshRSS, i.e. is not a third-party one. */
	final public function isCore(): bool {
		return dirname($this->path) === CORE_EXTENSIONS_PATH;
	}
	final public function getAuthor(): string {
		return $this->author;
	}
	final public function getDescription(): string {
		return $this->description;
	}
	final public function getVersion(): string {
		return $this->version;
	}
	/** @return 'system'|'user' */
	final public function getType(): string {
		return $this->type;
	}

	/** @param 'user'|'system' $type */
	private function setType(string $type): void {
		if (!in_array($type, ['user', 'system'], true)) {
			throw new Minz_ExtensionException('invalid `type` info', $this->name);
		}
		$this->type = $type;
	}

	/** Return the user-specific, extension-specific, folder where this extension can save user-specific data */
	final protected function getExtensionUserPath(): string {
		$username = Minz_User::name() ?: '_';
		return USERS_PATH . "/{$username}/extensions/{$this->getEntrypoint()}";
	}

	private function migrateExtensionUserPath(): void {
		$username = Minz_User::name() ?: '_';
		$old_extension_user_path = USERS_PATH . "/{$username}/extensions/{$this->getName()}";
		$new_extension_user_path = $this->getExtensionUserPath();
		if (is_dir($old_extension_user_path)) {
			rename($old_extension_user_path, $new_extension_user_path);
		}
	}

	/** Return whether a user-specific, extension-specific, file exists */
	final public function hasFile(string $filename): bool {
		if ($filename === '' || str_contains($filename, '..')) {
			return false;
		}
		return file_exists($this->getExtensionUserPath() . '/' . $filename);
	}

	/** Return the motification time of the user-specific, extension-specific, file or null if it does not exist */
	final public function mtimeFile(string $filename): ?int {
		if (!$this->hasFile($filename)) {
			return null;
		}
		return @filemtime($this->getExtensionUserPath() . '/' . $filename) ?: null;
	}

	/** Return the user-specific, extension-specific, file content or null if it does not exist */
	final public function getFile(string $filename): ?string {
		if (!$this->hasFile($filename)) {
			return null;
		}
		$content = @file_get_contents($this->getExtensionUserPath() . '/' . $filename);
		return is_string($content) ? $content : null;
	}

	/**
	 * Return the url for a given file.
	 *
	 * @param string $filename name of the file to serve.
	 * @param '' $type MIME type of the file to serve. Deprecated: always use the file extension.
	 * @param bool $isStatic indicates if the file is a static file or a user file. Default is static.
	 * @return string url corresponding to the file.
	 */
	final public function getFileUrl(string $filename, string $type = '', bool $isStatic = true): string {
		if ($isStatic) {
			$dir = basename($this->path);
			$file_name_url = urlencode("{$dir}/static/{$filename}");
			$mtime = @filemtime("{$this->path}/static/{$filename}");
			return Minz_Url::display("/ext.php?f={$file_name_url}&amp;{$mtime}", 'php');
		} else {
			$username = Minz_User::name();
			if ($username == null) {
				return '';
			}
			return Minz_Url::display(['c' => 'extension', 'a' => 'serve', 'params' => [
				'x' => $this->getName(),
				'f' => $filename,
				'm' => $this->mtimeFile($filename),	// cache-busting
			]]);
		}
	}

	/**
	 * Register a controller in the Dispatcher.
	 *
	 * @param string $base_name the base name of the controller. Final name will be FreshExtension_<base_name>_Controller.
	 */
	final protected function registerController(string $base_name): void {
		Minz_Dispatcher::registerController($base_name, $this->path);
	}

	/**
	 * Register the views in order to be accessible by the application.
	 */
	final protected function registerViews(): void {
		Minz_View::addBasePathname($this->path);
	}

	/**
	 * Register i18n files from ext_dir/i18n/
	 */
	final protected function registerTranslates(): void {
		$i18n_dir = $this->path . '/i18n';
		Minz_Translate::registerPath($i18n_dir);
	}

	/**
	 * Register a new hook.
	 *
	 * @param Minz_HookType|string $hook_name the hook name (must exist).
	 * @param callable $hook_function the function name to call (must be callable).
	 * @param int $priority the priority of the hook, default priority is 0, the higher the value the lower the priority
	 */
	final protected function registerHook(Minz_HookType|string $hook_name, $hook_function, int $priority = Minz_Hook::DEFAULT_PRIORITY): void {
		Minz_ExtensionManager::addHook($hook_name, $hook_function, $priority);
	}

	/** @param 'system'|'user' $type */
	private function isConfigurationEnabled(string $type): bool {
		if (!class_exists('FreshRSS_Context', false)) {
			return false;
		}

		switch ($type) {
			case 'system': return FreshRSS_Context::hasSystemConf();
			case 'user': return FreshRSS_Context::hasUserConf();
			default:
				return false;
		}
	}

	/** @param 'system'|'user' $type */
	private function isExtensionConfigured(string $type): bool {
		switch ($type) {
			case 'user':
				$conf = FreshRSS_Context::userConf();
				break;
			case 'system':
				$conf = FreshRSS_Context::systemConf();
				break;
			default:
				return false;
		}

		if (!$conf->hasParam('extensions')) {
			return false;
		}

		return array_key_exists($this->getName(), $conf->extensions);
	}

	/**
	 * @return array<string,mixed>
	 * @deprecated Use typed versions instead. Will soon be marked as private.
	 * @internal
	 */
	final protected function getSystemConfiguration(): array {
		if ($this->isConfigurationEnabled('system') && $this->isExtensionConfigured('system')) {
			return FreshRSS_Context::systemConf()->extensions[$this->getName()];
		}
		return [];
	}

	/**
	 * @return array<string,mixed>
	 * @deprecated Use typed versions instead. Will soon be marked as private.
	 * @internal
	 */
	final protected function getUserConfiguration(): array {
		if ($this->isConfigurationEnabled('user') && $this->isExtensionConfigured('user')) {
			return FreshRSS_Context::userConf()->extensions[$this->getName()];
		}
		return [];
	}

	/**
	 * @deprecated Use typed versions instead. Will soon be marked as private.
	 * @internal
	 */
	final public function getSystemConfigurationValue(string $key, mixed $default = null): mixed {
		if (!is_array($this->system_configuration)) {
			$this->system_configuration = $this->getSystemConfiguration();
		}

		if (array_key_exists($key, $this->system_configuration)) {
			return $this->system_configuration[$key];
		}
		return $default;
	}

	/**
	 * @param non-empty-string $key
	 * @return array<int|string,mixed>|null
	 */
	final public function getSystemConfigurationArray(string $key): ?array {
		/** @phpstan-ignore method.deprecated */
		$a = $this->getSystemConfigurationValue($key);
		return is_array($a) ? $a : null;
	}

	/** @param non-empty-string $key */
	final public function getSystemConfigurationBool(string $key): ?bool {
		/** @phpstan-ignore method.deprecated */
		$a = $this->getSystemConfigurationValue($key);
		return is_bool($a) ? $a : null;
	}

	/** @param non-empty-string $key */
	final public function getSystemConfigurationInt(string $key): ?int {
		/** @phpstan-ignore method.deprecated */
		$a = $this->getSystemConfigurationValue($key);
		return is_numeric($a) ? (int)$a : null;
	}

	/** @param non-empty-string $key */
	final public function getSystemConfigurationString(string $key): ?string {
		/** @phpstan-ignore method.deprecated */
		$a = $this->getSystemConfigurationValue($key);
		return is_string($a) ? $a : null;
	}

	/**
	 * @deprecated Use typed versions instead. Will soon be marked as private.
	 * @internal
	 */
	final public function getUserConfigurationValue(string $key, mixed $default = null): mixed {
		if (!is_array($this->user_configuration)) {
			$this->user_configuration = $this->getUserConfiguration();
		}

		if (array_key_exists($key, $this->user_configuration)) {
			return $this->user_configuration[$key];
		}
		return $default;
	}

	/**
	 * @param non-empty-string $key
	 * @return array<int|string,mixed>|null
	 */
	final public function getUserConfigurationArray(string $key): ?array {
		// @phpstan-ignore-next-line method.deprecated
		$a = $this->getUserConfigurationValue($key);
		return is_array($a) ? $a : null;
	}

	/** @param non-empty-string $key */
	final public function getUserConfigurationBool(string $key): ?bool {
		// @phpstan-ignore-next-line method.deprecated
		$a = $this->getUserConfigurationValue($key);
		return is_bool($a) ? $a : null;
	}

	/** @param non-empty-string $key */
	final public function getUserConfigurationInt(string $key): ?int {
		// @phpstan-ignore-next-line method.deprecated
		$a = $this->getUserConfigurationValue($key);
		return is_numeric($a) ? (int)$a : null;
	}

	/** @param non-empty-string $key */
	final public function getUserConfigurationString(string $key): ?string {
		// @phpstan-ignore-next-line method.deprecated
		$a = $this->getUserConfigurationValue($key);
		return is_string($a) ? $a : null;
	}

	/**
	 * @param 'system'|'user' $type
	 * @param array<string,mixed> $configuration
	 */
	private function setConfiguration(string $type, array $configuration): void {
		switch ($type) {
			case 'system':
				$conf = FreshRSS_Context::systemConf();
				break;
			case 'user':
				$conf = FreshRSS_Context::userConf();
				break;
			default:
				return;
		}

		if ($conf->hasParam('extensions')) {
			$extensions = $conf->extensions;
		} else {
			$extensions = [];
		}
		$extensions[$this->getName()] = $configuration;

		$conf->extensions = $extensions;
		$conf->save();
	}

	/**
	 * @param array<string,mixed> $configuration
	 * @deprecated Use {@see setSystemConfigurationValue()} instead. Will soon be marked as private.
	 * @internal
	 */
	final protected function setSystemConfiguration(array $configuration): void {
		$this->setConfiguration('system', $configuration);
		$this->system_configuration = $configuration;
	}

	/**
	 * @param non-empty-string $key
	 * @param array<string,mixed>|mixed|null $value
	 */
	final protected function setSystemConfigurationValue(string $key, $value = null): void {
		if (!is_array($this->system_configuration)) {
			/** @phpstan-ignore method.deprecated */
			$this->system_configuration = $this->getSystemConfiguration();
		}

		if (isset($this->system_configuration[$key]) && $value === null) {
			unset($this->system_configuration[$key]);
		} elseif ($value !== null) {
			$this->system_configuration[$key] = $value;
		}

		$this->setConfiguration('system', $this->system_configuration);
	}

	/**
	 * @param array<string,mixed> $configuration
	 * @deprecated Use {@see setUserConfigurationValue()} instead. Will soon be marked as private.
	 * @internal
	 */
	final protected function setUserConfiguration(array $configuration): void {
		$this->setConfiguration('user', $configuration);
		$this->user_configuration = $configuration;
	}

	/**
	 * @param non-empty-string $key
	 * @param array<string,mixed>|mixed|null $value
	 */
	final protected function setUserConfigurationValue(string $key, $value = null): void {
		if (!is_array($this->user_configuration)) {
			/** @phpstan-ignore method.deprecated */
			$this->user_configuration = $this->getUserConfiguration();
		}

		if (isset($this->user_configuration[$key]) && $value === null) {
			unset($this->user_configuration[$key]);
		} elseif ($value !== null) {
			$this->user_configuration[$key] = $value;
		}

		$this->setConfiguration('user', $this->user_configuration);
	}

	/** @phpstan-param 'system'|'user' $type */
	private function removeConfiguration(string $type): void {
		if (!$this->isConfigurationEnabled($type) || !$this->isExtensionConfigured($type)) {
			return;
		}

		switch ($type) {
			case 'system':
				$conf = FreshRSS_Context::systemConf();
				break;
			case 'user':
				$conf = FreshRSS_Context::userConf();
				break;
			default:
				return;
		}

		$extensions = $conf->extensions;
		unset($extensions[$this->getName()]);
		if (empty($extensions)) {
			$extensions = [];
		}
		$conf->extensions = $extensions;
		$conf->save();
	}

	final protected function removeSystemConfiguration(): void {
		$this->removeConfiguration('system');
		$this->system_configuration = null;
	}

	final protected function removeUserConfiguration(): void {
		$this->removeConfiguration('user');
		$this->user_configuration = null;
	}

	final protected function saveFile(string $filename, string $content): void {
		$path = $this->getExtensionUserPath();

		if (!file_exists($path)) {
			mkdir($path, 0777, true);
		}

		file_put_contents("{$path}/{$filename}", $content);
	}

	final protected function removeFile(string $filename): void {
		$path = $path = $this->getExtensionUserPath() . '/' . $filename;
		if (file_exists($path)) {
			unlink($path);
		}
	}

	/**
	 * @param array<string,string> $policies
	 */
	public function amendCsp(array &$policies): void {
		foreach ($this->csp_policies as $policy => $source) {
			if (isset($policies[$policy])) {
				$policies[$policy] .= ' ' . $source;
			} else {
				$policies[$policy] = $source;
			}
		}
	}
}
