<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteAboutSection4Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteaboutsection4content'; }
	public function getFields(): array { return ['next_label' => 'text', 'next_title' => 'text', 'next_link' => 'text', 'link_1_url' => 'url']; }
}
