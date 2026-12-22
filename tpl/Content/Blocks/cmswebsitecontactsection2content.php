<?php
	$t = $this->_['fields'];
	$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="cms-section"><div class="cms-container cms-contact-layout"><div class="cms-contact-layout__intro"><p class="cms-eyebrow"><?php echo $e($t['notice_label']); ?></p><h2><?php echo $e($t['notice_title']); ?></h2><p><?php echo $e($t['notice_text']); ?></p></div>
	<div class="cms-contact-panel"><span class="cms-contact-panel__symbol" aria-hidden="true">&#10022;</span><h3><?php echo $e($t['panel_title']); ?></h3><p><?php echo $e($t['panel_text']); ?></p><div class="cms-contact-panel__links"><a class="cms-button cms-button--dark" href="<?php echo $e($t['link_1_url']); ?>"><?php echo $e($t['panel_projects']); ?> <span aria-hidden="true">&rarr;</span></a><a class="cms-text-link" href="<?php echo $e($t['link_2_url']); ?>"><?php echo $e($t['panel_home']); ?> <span aria-hidden="true">&rarr;</span></a></div></div>
</div></section>
