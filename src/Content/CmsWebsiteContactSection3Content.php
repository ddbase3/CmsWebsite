<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteContactSection3Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitecontactsection3content'; }
	public function getFields(): array { return ['closing_label' => 'text', 'closing_title' => 'text', 'closing_link' => 'text', 'link_1_url' => 'url']; }
}
