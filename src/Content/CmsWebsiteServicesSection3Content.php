<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteServicesSection3Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteservicessection3content'; }
	public function getFields(): array { return ['process_label' => 'text', 'process_title' => 'text', 'process_text' => 'text', 'process_link' => 'text', 'link_1_url' => 'url']; }
}
