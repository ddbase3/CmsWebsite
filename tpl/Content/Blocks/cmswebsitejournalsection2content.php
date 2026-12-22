<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section"><div class="cms-container"><div class="cms-section-intro cms-section-intro--split"><div><p class="cms-eyebrow"><?php echo $e($t['section_label']); ?></p><h2><?php echo $e($t['section_title']); ?></h2></div><p><?php echo $e($t['section_text']); ?></p></div>
	<div class="cms-journal-grid">
		<article class="cms-journal-card"><div class="cms-journal-card__visual cms-journal-card__visual--one" aria-hidden="true"><span>01</span></div><div class="cms-journal-card__body"><span class="cms-kicker"><?php echo $e($t['one_category']); ?></span><h3><?php echo $e($t['one_title']); ?></h3><p><?php echo $e($t['one_text']); ?></p><span class="cms-journal-card__tag"><?php echo $e($t['one_note']); ?></span></div></article>
		<article class="cms-journal-card"><div class="cms-journal-card__visual cms-journal-card__visual--two" aria-hidden="true"><span>02</span></div><div class="cms-journal-card__body"><span class="cms-kicker"><?php echo $e($t['two_category']); ?></span><h3><?php echo $e($t['two_title']); ?></h3><p><?php echo $e($t['two_text']); ?></p><span class="cms-journal-card__tag"><?php echo $e($t['two_note']); ?></span></div></article>
		<article class="cms-journal-card"><div class="cms-journal-card__visual cms-journal-card__visual--three" aria-hidden="true"><span>03</span></div><div class="cms-journal-card__body"><span class="cms-kicker"><?php echo $e($t['three_category']); ?></span><h3><?php echo $e($t['three_title']); ?></h3><p><?php echo $e($t['three_text']); ?></p><span class="cms-journal-card__tag"><?php echo $e($t['three_note']); ?></span></div></article>
	</div>
</div></section>
