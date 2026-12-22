<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section cms-section--cta">
	<div class="cms-container cms-callout"><div><p class="cms-eyebrow cms-eyebrow--on-dark"><?php echo $e($t['cta_label']); ?></p><h2><?php echo $e($t['cta_title']); ?></h2><p><?php echo $e($t['cta_text']); ?></p></div><a class="cms-button cms-button--light" href="<?php echo $e($t['link_1_url']); ?>"><?php echo $e($t['cta_link']); ?> <span aria-hidden="true">&rarr;</span></a></div>
</section>
