<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section cms-section--tint">
	<div class="cms-container"><div class="cms-section-intro"><p class="cms-eyebrow"><?php echo $e($t['values_label']); ?></p><h2><?php echo $e($t['values_title']); ?></h2></div>
		<div class="cms-card-grid cms-card-grid--three">
			<article class="cms-card"><span class="cms-card__index">01</span><h3><?php echo $e($t['value_one_title']); ?></h3><p><?php echo $e($t['value_one_text']); ?></p></article>
			<article class="cms-card"><span class="cms-card__index">02</span><h3><?php echo $e($t['value_two_title']); ?></h3><p><?php echo $e($t['value_two_text']); ?></p></article>
			<article class="cms-card"><span class="cms-card__index">03</span><h3><?php echo $e($t['value_three_title']); ?></h3><p><?php echo $e($t['value_three_text']); ?></p></article>
		</div>
	</div>
</section>
