<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section cms-section--tint">
	<div class="cms-container cms-highlight">
		<div class="cms-highlight__visual" aria-hidden="true"><span>01</span><span>02</span><span>03</span><i></i></div>
		<div><p class="cms-eyebrow"><?php echo $e($t['spotlight_label']); ?></p><h2><?php echo $e($t['spotlight_title']); ?></h2><p><?php echo $e($t['spotlight_text']); ?></p><a class="cms-text-link" href="<?php echo $e($t['link_1_url']); ?>"><?php echo $e($t['spotlight_link']); ?> <span aria-hidden="true">&rarr;</span></a></div>
	</div>
</section>
