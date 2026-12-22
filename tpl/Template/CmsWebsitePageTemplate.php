<?php
	$data = $this->_['cms'];
	$page = $data['page'];
	$slots = $data['slots'];
	$escape = static fn(?string $value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="<?php echo $escape($data['language']); ?>">
<head>
<?php echo $data['head']; ?>
<script type="module">await AssetLoader.loadCssAsync(<?php echo json_encode($this->_['stylesheet'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>);</script>
</head>
<body>
<a class="cms-skip" href="#cms-main"><?php echo $escape($this->_['skipLabel']); ?></a>
<header class="cms-site-header">
<?php echo $slots['header_navigation']; ?>
</header>
<div class="cms-layout">
<main id="cms-main" tabindex="-1">
<h1><?php echo $escape($page['title']); ?></h1>
<?php echo $slots['main_content']; ?>
</main>
<?php if ($slots['sidebar_content'] !== ''): ?>
<aside><?php echo $slots['sidebar_content']; ?></aside>
<?php endif; ?>
</div>
<footer><?php echo $slots['footer_content']; ?></footer>
</body>
</html>
