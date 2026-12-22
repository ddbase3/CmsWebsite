<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteFooterExploreHeadingContent extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitefooterexploreheadingcontent'; }
	public function getFields(): array { return ['footer_explore' => 'text']; }
}
