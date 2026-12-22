<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section cms-section--space">
	<div class="cms-container">
		<div class="cms-section-intro cms-section-intro--split">
			<div><p class="cms-eyebrow"><?php echo $e($t['intro_label']); ?></p><h2><?php echo $e($t['intro_title']); ?></h2></div>
			<p><?php echo $e($t['intro_text']); ?></p>
		</div>
		<div class="cms-card-grid cms-card-grid--three">
			<article class="cms-card"><span class="cms-card__index">01</span><div class="cms-card__symbol cms-card__symbol--violet" aria-hidden="true">&#9638;</div><h3><?php echo $e($t['feature_one_title']); ?></h3><p><?php echo $e($t['feature_one_text']); ?></p></article>
			<article class="cms-card"><span class="cms-card__index">02</span><div class="cms-card__symbol cms-card__symbol--mint" aria-hidden="true">&#9673;</div><h3><?php echo $e($t['feature_two_title']); ?></h3><p><?php echo $e($t['feature_two_text']); ?></p></article>
			<article class="cms-card"><span class="cms-card__index">03</span><div class="cms-card__symbol cms-card__symbol--peach" aria-hidden="true">&#10022;</div><h3><?php echo $e($t['feature_three_title']); ?></h3><p><?php echo $e($t['feature_three_text']); ?></p></article>
		</div>
	</div>
</section>
