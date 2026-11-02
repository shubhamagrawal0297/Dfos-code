<?php
$icon = isset($icon) ? $icon : 'user';
$label = isset($label) ? $label : '';
$value = isset($value) ? $value : '';
if ($label === '' && $value === '') {
    return;
}
?>
<span class="activity-detail-meta-row">
    <span class="card-field-icon" aria-hidden="true">
        <?php if ($icon === 'calendar') { ?>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        <?php } else { ?>
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
        </svg>
        <?php } ?>
    </span>
    <strong><?= $label ?></strong><span class="activity-detail-meta-value"><?= $value ?></span>
</span>
