<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteProjectsSection3Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteprojectssection3content'; }
	public function getFields(): array { return ['closing_label' => 'text', 'closing_title' => 'text', 'closing_text' => 'text', 'closing_link' => 'text', 'link_1_url' => 'url']; }
}
