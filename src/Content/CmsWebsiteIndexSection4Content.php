<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteIndexSection4Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteindexsection4content'; }
	public function getFields(): array { return ['cta_label' => 'text', 'cta_title' => 'text', 'cta_text' => 'text', 'cta_link' => 'text', 'link_1_url' => 'url']; }
}
