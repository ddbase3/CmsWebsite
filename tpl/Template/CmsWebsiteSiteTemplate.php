<?php
	$data = $this->_['cms'];
	$slots = $data['slots'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="<?php echo $e($data['language']); ?>">
<head>
<?php echo $data['head']; ?>
<meta name="theme-color" content="#111d35">
<link rel="stylesheet" href="<?php echo $e($this->_['stylesheet']); ?>">
</head>
<body>
<div class="cms-site">
	<a class="cms-skip-link" href="#cms-main"><?php echo $e($this->_['skipLabel']); ?></a>
	<header class="cms-site-header"><div class="cms-container cms-site-header__inner"><?php echo $slots['header_brand']; ?><?php echo $slots['header_navigation']; ?></div></header>
	<main id="cms-main" tabindex="-1"><?php echo $slots['main_content']; ?><?php if ($slots['sidebar_content'] !== ''): ?><aside><?php echo $slots['sidebar_content']; ?></aside><?php endif; ?></main>
	<footer class="cms-site-footer">
		<div class="cms-container cms-site-footer__grid">
			<div><?php echo $slots['footer_brand']; ?></div>
			<div><?php echo $slots['footer_explore_heading']; ?><?php echo $slots['footer_explore_navigation']; ?></div>
			<div><?php echo $slots['footer_info_heading']; ?><?php echo $slots['footer_info_navigation']; ?></div>
		</div>
		<div class="cms-container cms-site-footer__bottom"><?php echo $slots['footer_bottom']; ?></div>
		<?php echo $slots['footer_content']; ?>
	</footer>
</div>
</body>
</html>
