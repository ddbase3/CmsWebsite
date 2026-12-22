<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<strong><?php echo $e($t['footer_explore']); ?></strong>
