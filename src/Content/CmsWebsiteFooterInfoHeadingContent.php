<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteFooterInfoHeadingContent extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitefooterinfoheadingcontent'; }
	public function getFields(): array { return ['footer_info' => 'text']; }
}
