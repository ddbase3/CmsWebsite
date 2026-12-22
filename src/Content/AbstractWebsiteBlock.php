<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

use Base3\ContentManagement\Api\IStructuredContentType;
use Base3\ContentManagement\Api\IContentTemplate;
use Base3\ContentManagement\Content\StructuredContentFields;
use Base3\CoreFoundation\Api\IMvcView;
use Base3\CoreFoundation\Api\IModuleRegistry;

/** Project layout and declared scalar fields; all editorial values come from CMS storage. */
abstract class AbstractWebsiteBlock implements IStructuredContentType, IContentTemplate {
	public function __construct(private readonly IMvcView $view, private readonly IModuleRegistry $modules) {}
	public function getContentType(): string { return static::getName(); }
	public function allowedChildren(): ?array { return []; }
	public function getEditorDefinition(string $locale): array {
		$this->view->setPath($this->modules->requireModulePath('CmsWebsite'));
		$this->view->loadBricks('Blocks', $locale);
		$labels = $this->view->getBricks(static::getName());
		if ($labels === null) throw new \RuntimeException('Missing website block translations.');
		return ['label' => $labels['label'], 'fields' => array_intersect_key($labels, $this->getFields())];
	}
	public function render(array $node, array $children): string {
		$fields = array_intersect_key($node['fields'] ?? [], $this->getFields()) + array_fill_keys(array_keys($this->getFields()), '');
		foreach ($this->getFields() as $key => $kind) if ($kind === 'url' && !StructuredContentFields::validUrl($fields[$key])) $fields[$key] = '';
		$this->view->setPath($this->modules->requireModulePath('CmsWebsite'));
		$this->view->setTemplate('Content/Blocks/' . static::getName() . '.php');
		$this->view->assign('fields', $fields);
		return $this->view->loadTemplate();
	}
}
