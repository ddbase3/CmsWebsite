<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteAboutSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteaboutsection2content'; }
	public function getFields(): array { return ['story_label' => 'text', 'story_title' => 'text', 'story_text_one' => 'text', 'story_text_two' => 'text', 'quote' => 'text']; }
}
