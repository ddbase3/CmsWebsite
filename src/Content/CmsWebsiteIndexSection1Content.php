<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteIndexSection1Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteindexsection1content'; }
	public function getFields(): array { return ['eyebrow' => 'text', 'headline_a' => 'text', 'headline_b' => 'text', 'intro' => 'text', 'primary_action' => 'text', 'secondary_action' => 'text', 'art_tag_one' => 'text', 'art_tag_two' => 'text', 'art_caption' => 'text', 'art_note' => 'text', 'hero_foot_a' => 'text', 'hero_foot_b' => 'text', 'link_1_url' => 'url', 'link_2_url' => 'url']; }
}
