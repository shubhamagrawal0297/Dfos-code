<?php
if (!function_exists('ttm_nc_detail_icon_for_label')) {
    function ttm_nc_detail_icon_for_label($label, $explicit = null)
    {
        if ($explicit) {
            return $explicit;
        }
        $key = strtolower(trim((string) $label));
        $key = trim($key, " \t\n\r\0\x0B:-");
        if ($key === '') {
            return 'default';
        }
        if (strpos($key, 'section') !== false) {
            return 'section';
        }
        if (strpos($key, 'question') !== false) {
            return 'question';
        }
        if (strpos($key, 'answer') !== false && strpos($key, 'remark') === false && strpos($key, 'image') === false) {
            return 'answer';
        }
        if (strpos($key, 'remark') !== false) {
            return 'remark';
        }
        if (strpos($key, 'status') !== false) {
            return 'status';
        }
        if (strpos($key, 'image') !== false) {
            return 'image';
        }
        if (strpos($key, 'responsibility') !== false || strpos($key, 'assigned') !== false || strpos($key, 'approved') !== false || strpos($key, 'rejected by') !== false || strpos($key, 'submitted') !== false) {
            return 'user';
        }
        if (strpos($key, 'duration') !== false) {
            return 'duration';
        }
        if (strpos($key, 'ticket') !== false) {
            return 'ticket';
        }
        if (strpos($key, 'closure') !== false || strpos($key, 'submission') !== false || strpos($key, 'form name') !== false) {
            return 'document';
        }
        if (strpos($key, 'date') !== false) {
            return 'calendar';
        }
        return 'default';
    }
}

if (!function_exists('ttm_nc_detail_icon_svg')) {
    function ttm_nc_detail_icon_svg($icon, $question = false)
    {
        $icon = $question ? 'question' : $icon;
        ob_start();
        ?>
        <span class="card-field-icon<?= $icon === 'question' ? ' card-field-icon--question' : '' ?>" aria-hidden="true">
            <?php if ($icon === 'question') { ?>
            <svg width="14" height="14" viewBox="-2 -2 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7.9 20A9 9 0 1 0 4 16.1L2 22z"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
            <?php } elseif ($icon === 'answer') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                <line x1="7" y1="7" x2="7.01" y2="7"/>
            </svg>
            <?php } elseif ($icon === 'section') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
                <line x1="16" y1="13" x2="8" y2="13"/>
                <line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
            <?php } elseif ($icon === 'remark') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <?php } elseif ($icon === 'status') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
            <?php } elseif ($icon === 'image') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2"/>
                <circle cx="8.5" cy="8.5" r="1.5"/>
                <polyline points="21 15 16 10 5 21"/>
            </svg>
            <?php } elseif ($icon === 'document') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <?php } elseif ($icon === 'duration') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="12 6 12 12 16 14"/>
            </svg>
            <?php } elseif ($icon === 'ticket') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 9V7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4Z"/>
                <path d="M13 5v14"/>
            </svg>
            <?php } elseif ($icon === 'user') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <?php } elseif ($icon === 'calendar') { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            <?php } else { ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/>
                <line x1="12" y1="16" x2="12" y2="12"/>
                <line x1="12" y1="8" x2="12.01" y2="8"/>
            </svg>
            <?php } ?>
        </span>
        <?php
        return ob_get_clean();
    }
}

if (!function_exists('ttm_nc_detail_clean_label')) {
    function ttm_nc_detail_clean_label($label)
    {
        $label = trim((string) $label);
        return trim($label, " \t\n\r\0\x0B:-");
    }
}

if (!function_exists('ttm_nc_detail_status_pill_class')) {
    function ttm_nc_detail_status_pill_class($value, $statusCode = null)
    {
        if ($statusCode !== null && $statusCode !== '') {
            switch ((int) $statusCode) {
                case 1:
                    return 'ttm-nc-status-pill--approved';
                case 2:
                    return 'ttm-nc-status-pill--rejected';
                case 3:
                    return 'ttm-nc-status-pill--return';
                default:
                    return 'ttm-nc-status-pill--pending';
            }
        }
        $key = strtolower(trim((string) $value));
        if (strpos($key, 'approv') !== false && strpos($key, 'reject') === false) {
            return 'ttm-nc-status-pill--approved';
        }
        if (strpos($key, 'reject') !== false) {
            return 'ttm-nc-status-pill--rejected';
        }
        if (strpos($key, 'return') !== false) {
            return 'ttm-nc-status-pill--return';
        }
        return 'ttm-nc-status-pill--pending';
    }
}

if (!function_exists('ttm_nc_detail_render_field')) {
    function ttm_nc_detail_render_field($label, $value, $options = [])
    {
        $allowEmpty = !empty($options['allow_empty']);
        if (!$allowEmpty && ($value === null || $value === '')) {
            return;
        }
        $label = ttm_nc_detail_clean_label($label);
        if ($label === '') {
            return;
        }
        $icon = ttm_nc_detail_icon_for_label($label, isset($options['icon']) ? $options['icon'] : null);
        $fullWidth = !empty($options['full_width']);
        $allowHtml = !empty($options['allow_html']);
        $statusPill = !empty($options['status_pill']);
        $itemClass = $fullWidth ? ' activity-detail-infra-item--full' : '';
        if (!empty($options['duration'])) {
            $itemClass .= ' activity-detail-infra-item--duration';
        }
        ?>
        <div class="activity-detail-infra-item<?= $itemClass ?>">
            <div class="card-label-row">
                <?= ttm_nc_detail_icon_svg($icon) ?>
                <span class="meta-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <span class="meta-value<?= !empty($options['images']) ? ' meta-value--images' : '' ?><?= $statusPill ? ' meta-value--status-pill' : '' ?>">
                <?php if ($statusPill) {
                    $pillClass = ttm_nc_detail_status_pill_class(
                        $value,
                        isset($options['status_code']) ? $options['status_code'] : null
                    );
                    ?>
                <span class="ttm-nc-status-pill <?= $pillClass ?>"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></span>
                <?php } elseif ($allowHtml) {
                    echo $value;
                } else {
                    echo htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
                } ?>
            </span>
        </div>
        <?php
    }
}

if (!function_exists('ttm_nc_detail_render_header_field')) {
    function ttm_nc_detail_render_header_field($label, $value, $icon = null)
    {
        if ($value === null || trim((string) $value) === '') {
            return;
        }
        $label = ttm_nc_detail_clean_label($label);
        if ($label === '') {
            return;
        }
        $icon = ttm_nc_detail_icon_for_label($label, $icon);
        ?>
        <div class="activity-detail-nc-stack-field">
            <div class="card-label-row">
                <?= ttm_nc_detail_icon_svg($icon) ?>
                <span class="meta-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <span class="meta-value"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <?php
    }
}

if (!function_exists('ttm_nc_detail_render_form_label')) {
    function ttm_nc_detail_render_form_label($label, $icon = null)
    {
        $label = ttm_nc_detail_clean_label($label);
        if ($label === '') {
            return;
        }
        $icon = ttm_nc_detail_icon_for_label($label, $icon);
        ?>
        <div class="card-label-row ttm-nc-form-label-row">
            <?= ttm_nc_detail_icon_svg($icon) ?>
            <label class="meta-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label>
        </div>
        <?php
    }
}
