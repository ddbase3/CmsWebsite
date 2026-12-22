<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteServicesSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteservicessection2content'; }
	public function getFields(): array { return ['section_label' => 'text', 'section_title' => 'text', 'one_title' => 'text', 'one_text' => 'text', 'two_title' => 'text', 'two_text' => 'text', 'three_title' => 'text', 'three_text' => 'text', 'four_title' => 'text', 'four_text' => 'text']; }
}
