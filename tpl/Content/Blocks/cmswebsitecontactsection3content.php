<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section cms-section--tint cms-section--short"><div class="cms-container cms-next"><div><p class="cms-eyebrow"><?php echo $e($t['closing_label']); ?></p><h2><?php echo $e($t['closing_title']); ?></h2></div><a class="cms-text-link" href="<?php echo $e($t['link_1_url']); ?>"><?php echo $e($t['closing_link']); ?> <span aria-hidden="true">&rarr;</span></a></div></section>
