<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteServicesSection1Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteservicessection1content'; }
	public function getFields(): array { return ['eyebrow' => 'text', 'headline' => 'text', 'intro' => 'text']; }
}
