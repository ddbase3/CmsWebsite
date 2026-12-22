<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section">
	<div class="cms-container"><div class="cms-section-intro"><p class="cms-eyebrow"><?php echo $e($t['section_label']); ?></p><h2><?php echo $e($t['section_title']); ?></h2></div>
		<div class="cms-service-list">
			<article class="cms-service-row"><span>01 /</span><div><h3><?php echo $e($t['one_title']); ?></h3><p><?php echo $e($t['one_text']); ?></p></div><span class="cms-service-row__symbol" aria-hidden="true">&#10022;</span></article>
			<article class="cms-service-row"><span>02 /</span><div><h3><?php echo $e($t['two_title']); ?></h3><p><?php echo $e($t['two_text']); ?></p></div><span class="cms-service-row__symbol" aria-hidden="true">&#9673;</span></article>
			<article class="cms-service-row"><span>03 /</span><div><h3><?php echo $e($t['three_title']); ?></h3><p><?php echo $e($t['three_text']); ?></p></div><span class="cms-service-row__symbol" aria-hidden="true">&#9638;</span></article>
			<article class="cms-service-row"><span>04 /</span><div><h3><?php echo $e($t['four_title']); ?></h3><p><?php echo $e($t['four_text']); ?></p></div><span class="cms-service-row__symbol" aria-hidden="true">&#9671;</span></article>
		</div>
	</div>
</section>
