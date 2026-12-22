<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteContactSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitecontactsection2content'; }
	public function getFields(): array { return ['notice_label' => 'text', 'notice_title' => 'text', 'notice_text' => 'text', 'panel_title' => 'text', 'panel_text' => 'text', 'panel_projects' => 'text', 'panel_home' => 'text', 'link_1_url' => 'url', 'link_2_url' => 'url']; }
}
