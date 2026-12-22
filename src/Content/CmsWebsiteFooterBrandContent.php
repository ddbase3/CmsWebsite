<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteFooterBrandContent extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitefooterbrandcontent'; }
	public function getFields(): array { return ['brand_suffix' => 'text', 'footer_description' => 'text', 'brand_name' => 'text']; }
}
