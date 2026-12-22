<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteBrandContent extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitebrandcontent'; }
	public function getFields(): array { return ['brand_home' => 'text', 'brand_suffix' => 'text', 'brand_url' => 'url', 'brand_name' => 'text']; }
}
