<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteProjectsSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteprojectssection2content'; }
	public function getFields(): array { return ['one_type' => 'text', 'one_title' => 'text', 'one_text' => 'text', 'two_type' => 'text', 'two_title' => 'text', 'two_text' => 'text', 'three_type' => 'text', 'three_title' => 'text', 'three_text' => 'text', 'project_1_chip' => 'text', 'project_2_chip' => 'text', 'project_3_chip' => 'text']; }
}
