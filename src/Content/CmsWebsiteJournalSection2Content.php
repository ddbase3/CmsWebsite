<?php declare(strict_types=1);

namespace Base3\CmsWebsite\Content;

final class CmsWebsiteJournalSection2Content extends AbstractWebsiteBlock {
	public static function getName(): string { return 'cmswebsitejournalsection2content'; }
	public function getFields(): array { return ['section_label' => 'text', 'section_title' => 'text', 'section_text' => 'text', 'one_category' => 'text', 'one_title' => 'text', 'one_text' => 'text', 'one_note' => 'text', 'two_category' => 'text', 'two_title' => 'text', 'two_text' => 'text', 'two_note' => 'text', 'three_category' => 'text', 'three_title' => 'text', 'three_text' => 'text', 'three_note' => 'text']; }
}
