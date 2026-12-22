<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<a class="cms-brand" href="<?php echo $e($t['brand_url']); ?>" aria-label="<?php echo $e($t['brand_home']); ?>"><span class="cms-brand__symbol" aria-hidden="true"><span></span><span></span><span></span><span></span></span><span class="cms-brand__text"><?php echo $e($t['brand_name']); ?><span><?php echo $e($t['brand_suffix']); ?></span></span></a>
