<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-hero cms-hero--home">
	<div class="cms-container cms-hero__grid">
		<div class="cms-hero__copy">
			<p class="cms-eyebrow cms-eyebrow--on-dark"><span></span><?php echo $e($t['eyebrow']); ?></p>
			<h1><?php echo $e($t['headline_a']); ?><br><em><?php echo $e($t['headline_b']); ?></em></h1>
			<p class="cms-lead cms-lead--on-dark"><?php echo $e($t['intro']); ?></p>
			<div class="cms-actions">
				<a class="cms-button cms-button--light" href="<?php echo $e($t['link_1_url']); ?>"><?php echo $e($t['primary_action']); ?> <span aria-hidden="true">&rarr;</span></a>
				<a class="cms-button cms-button--outline" href="<?php echo $e($t['link_2_url']); ?>"><?php echo $e($t['secondary_action']); ?></a>
			</div>
		</div>
		<div class="cms-hero__art" aria-hidden="true">
			<div class="cms-orbit cms-orbit--one"></div>
			<div class="cms-orbit cms-orbit--two"></div>
			<div class="cms-art-card cms-art-card--back"><span><?php echo $e($t['art_tag_one']); ?></span><strong>01</strong></div>
			<div class="cms-art-card cms-art-card--front"><span><?php echo $e($t['art_tag_two']); ?></span><span class="cms-art-card__bars"><i></i><i></i><i></i></span><strong><?php echo $e($t['art_caption']); ?></strong></div>
			<div class="cms-art-note"><?php echo $e($t['art_note']); ?></div>
		</div>
	</div>
	<div class="cms-container cms-hero__foot">
		<span><?php echo $e($t['hero_foot_a']); ?></span>
		<span><?php echo $e($t['hero_foot_b']); ?></span>
	</div>
</section>
