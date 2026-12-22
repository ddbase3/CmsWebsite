<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteAboutSection1Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteaboutsection1content'; }
	public function getFields(): array { return ['eyebrow' => 'text', 'headline' => 'text', 'intro' => 'text']; }
}
