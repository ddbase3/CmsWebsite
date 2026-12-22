<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Auth;

use Base3\CoreFoundation\Api\IAssetResolver;
use Base3\CoreFoundation\Api\IMvcView;
use Base3\CoreFoundation\Api\IModuleRegistry;
use Base3\CoreFoundation\Api\IOutput;
use Base3\CoreFoundation\Configuration\Api\IConfiguration;
use Base3\CoreFoundation\Usermanager\Api\IUsermanager;

/** Project-owned login page using the configured native BASE3 authentication chain. */
final class CmsWebsiteLogin implements IOutput {

	public function __construct(
		private readonly IUsermanager $users,
		private readonly IConfiguration $configuration,
		private readonly IAssetResolver $assets,
		private readonly IMvcView $view,
		private readonly IModuleRegistry $modules
	) {}

	public static function getName(): string {
		return 'cmswebsitelogin';
	}

	public function getOutput(string $out = 'html', bool $final = false): string {
		if ($out !== 'html' || !$final) return '';
		$base = (array)$this->configuration->get('base');
		$prefix = rtrim((string)(parse_url((string)($base['url'] ?? '/'), PHP_URL_PATH) ?: '/'), '/');
		$this->view->setPath($this->modules->requireModulePath('CmsWebsite'));
		$this->view->loadBricks('Login');
		$strings = $this->view->getBricks('login');
		if ($strings === null) throw new \RuntimeException('Missing project login translations.');
		$this->view->setTemplate('Auth/Login.php');
		$this->view->assign('strings', $strings);
		$this->view->assign('user', $this->users->getUser());
		$this->view->assign('failed', ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['login']));
		$this->view->assign('action', $prefix . '/index.php?name=cmswebsitelogin&out=html');
		$this->view->assign('workspace', $prefix . '/index.php?name=contentworkspace&out=html');
		$this->view->assign('loader', $this->assets->resolve('plugin/ClientStack/assets/assetloader/assetloader.min.js'));
		$this->view->assign('css', $this->assets->resolve('plugin/CmsWebsite/assets/site/site.css'));
		if (!headers_sent()) {
			header('Content-Type: text/html; charset=utf-8');
			header('Cache-Control: no-store');
		}
		return $this->view->loadTemplate();
	}
}
