<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteFooterBottomContent extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitefooterbottomcontent'; }
	public function getFields(): array { return ['footer_copyright' => 'text', 'footer_disclaimer' => 'text']; }
}
