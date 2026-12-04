<?php
$unitLabel = isset($unitLabel) ? $unitLabel : '';
$unitTip = isset($unitTip) ? $unitTip : '';
$unitRequired = !empty($unitRequired);
?>
<span class="model-head-label"><?= htmlspecialchars($unitLabel, ENT_QUOTES, 'UTF-8'); ?><?php if ($unitRequired) { ?><span class="req-star">*</span><?php } ?></span>
<?php if ($unitTip !== '') { ?>
<button type="button" class="model-info" data-tip="<?= htmlspecialchars($unitTip, ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?= htmlspecialchars($unitTip, ENT_QUOTES, 'UTF-8'); ?>">
	<img src="<?= site_url(); ?>assets/image_used/info-circle-gray.svg" alt="">
	<span class="model-info-tip"><?= htmlspecialchars($unitTip, ENT_QUOTES, 'UTF-8'); ?></span>
</button>
<?php } ?>
