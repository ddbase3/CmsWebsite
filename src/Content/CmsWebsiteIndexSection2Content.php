<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteIndexSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteindexsection2content'; }
	public function getFields(): array { return ['intro_label' => 'text', 'intro_title' => 'text', 'intro_text' => 'text', 'feature_one_title' => 'text', 'feature_one_text' => 'text', 'feature_two_title' => 'text', 'feature_two_text' => 'text', 'feature_three_title' => 'text', 'feature_three_text' => 'text']; }
}
