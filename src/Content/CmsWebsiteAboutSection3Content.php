<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteAboutSection3Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsiteaboutsection3content'; }
	public function getFields(): array { return ['values_label' => 'text', 'values_title' => 'text', 'value_one_title' => 'text', 'value_one_text' => 'text', 'value_two_title' => 'text', 'value_two_text' => 'text', 'value_three_title' => 'text', 'value_three_text' => 'text']; }
}
