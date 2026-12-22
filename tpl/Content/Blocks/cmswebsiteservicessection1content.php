<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-page-hero cms-page-hero--mint">
	<div class="cms-container cms-page-hero__inner"><p class="cms-eyebrow"><?php echo $e($t['eyebrow']); ?></p><h1><?php echo $e($t['headline']); ?></h1><p class="cms-lead"><?php echo $e($t['intro']); ?></p></div>
</section>
