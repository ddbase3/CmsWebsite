<?php
	$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
	$json = static fn($value): string => json_encode($value, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR);
	$strings = $this->_['strings'];
?>
<!doctype html>
<html lang="<?php echo $escape($strings['locale']); ?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width,initial-scale=1">
	<title><?php echo $escape($strings['title']); ?></title>
	<script src="<?php echo $escape($this->_['loader']); ?>"></script>
	<script>AssetLoader.loadCssAsync(<?php echo $json($this->_['css']); ?>);</script>
</head>
<body>
<main>
	<h1><?php echo $escape($strings['title']); ?></h1>
	<?php if ($this->_['user'] !== null): ?>
		<p><?php echo $escape($strings['authenticated']); ?></p>
		<p><a href="<?php echo $escape($this->_['workspace']); ?>"><?php echo $escape($strings['workspace']); ?></a></p>
		<form action="<?php echo $escape($this->_['action']); ?>" method="post">
			<button type="submit" name="logout" value="1"><?php echo $escape($strings['logout']); ?></button>
		</form>
	<?php else: ?>
		<?php if ($this->_['failed']): ?><p role="alert"><?php echo $escape($strings['failed']); ?></p><?php endif; ?>
		<form action="<?php echo $escape($this->_['action']); ?>" method="post">
			<label><?php echo $escape($strings['username']); ?> <input type="text" name="username" autocomplete="username" required maxlength="255"></label>
			<label><?php echo $escape($strings['password']); ?> <input type="password" name="password" autocomplete="current-password" required></label>
			<button type="submit" name="login" value="1"><?php echo $escape($strings['submit']); ?></button>
		</form>
	<?php endif; ?>
</main>
</body>
</html>
