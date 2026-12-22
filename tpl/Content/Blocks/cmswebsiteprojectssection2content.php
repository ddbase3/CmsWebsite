<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section">
	<div class="cms-container cms-project-grid">
		<article class="cms-project"><div class="cms-project__visual cms-project__visual--atlas" aria-hidden="true"><span class="cms-project__chip"><?php echo $e($t['project_1_chip']); ?></span><div class="cms-project__shape cms-project__shape--sphere"></div></div><div class="cms-project__details"><div><span class="cms-kicker"><?php echo $e($t['one_type']); ?></span><h2><?php echo $e($t['one_title']); ?></h2><p><?php echo $e($t['one_text']); ?></p></div><span class="cms-project__number">01</span></div></article>
		<article class="cms-project"><div class="cms-project__visual cms-project__visual--nord" aria-hidden="true"><span class="cms-project__chip"><?php echo $e($t['project_2_chip']); ?></span><div class="cms-project__shape cms-project__shape--arches"></div></div><div class="cms-project__details"><div><span class="cms-kicker"><?php echo $e($t['two_type']); ?></span><h2><?php echo $e($t['two_title']); ?></h2><p><?php echo $e($t['two_text']); ?></p></div><span class="cms-project__number">02</span></div></article>
		<article class="cms-project"><div class="cms-project__visual cms-project__visual--pulse" aria-hidden="true"><span class="cms-project__chip"><?php echo $e($t['project_3_chip']); ?></span><div class="cms-project__shape cms-project__shape--grid"></div></div><div class="cms-project__details"><div><span class="cms-kicker"><?php echo $e($t['three_type']); ?></span><h2><?php echo $e($t['three_title']); ?></h2><p><?php echo $e($t['three_text']); ?></p></div><span class="cms-project__number">03</span></div></article>
	</div>
</section>
