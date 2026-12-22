<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<strong class="cms-site-footer__brand"><?php echo $e($t['brand_name']); ?> <span><?php echo $e($t['brand_suffix']); ?></span></strong><p><?php echo $e($t['footer_description']); ?></p>
