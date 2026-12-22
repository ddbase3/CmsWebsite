<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteIndexSection3Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteindexsection3content'; }
	public function getFields(): array { return ['spotlight_label' => 'text', 'spotlight_title' => 'text', 'spotlight_text' => 'text', 'spotlight_link' => 'text', 'link_1_url' => 'url']; }
}
