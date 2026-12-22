<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section">
	<div class="cms-container cms-story-grid">
		<div class="cms-story-grid__label"><span class="cms-big-number">01<span>.</span></span><p><?php echo $e($t['story_label']); ?></p></div>
		<div class="cms-prose"><h2><?php echo $e($t['story_title']); ?></h2><p><?php echo $e($t['story_text_one']); ?></p><p><?php echo $e($t['story_text_two']); ?></p><blockquote><?php echo $e($t['quote']); ?></blockquote></div>
	</div>
</section>
