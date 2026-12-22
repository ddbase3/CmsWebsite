<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Template;

use Base3\CoreFoundation\Api\IAssetResolver;
use Base3\CoreFoundation\Api\IMvcView;
use Base3\CoreFoundation\Api\IModuleRegistry;
use Base3\UiFoundation\Api\IPageTemplate;

/** Example project-specific CMS layout. The CMS core owns none of this design. */
final class CmsWebsitePageTemplate implements IPageTemplate {

	private array $data = [];

	public function __construct(private readonly IMvcView $view, private readonly IAssetResolver $assets, private readonly IModuleRegistry $modules) {}

	public static function getName(): string {
		return 'cmswebsitepagetemplate';
	}

	public function getSlots(): array {
		return [
			'header_navigation' => ['type' => 'navigation'],
			'main_content' => ['type' => 'content'],
			'sidebar_content' => ['type' => 'content'],
			'footer_content' => ['type' => 'content']
		];
	}

	public function setData($data): void {
		if (!is_array($data)) throw new \InvalidArgumentException('Page template data must be an array.');
		$this->data = $data;
	}

	public function getOutput(string $out = 'html', bool $final = false): string {
		if ($out !== 'html' || $final) return '';
		$this->view->setPath($this->modules->requireModulePath('CmsWebsite'));
		$this->view->setTemplate('Template/CmsWebsitePageTemplate.php');
		$this->view->loadBricks('Site');
		$this->view->assign('skipLabel', (string)($this->view->getBricks('site')['skip_to_content']));
		$this->view->assign('cms', $this->data);
		$this->view->assign('stylesheet', $this->assets->resolve('plugin/CmsWebsite/assets/site/site.css'));
		return $this->view->loadTemplate();
	}
}
