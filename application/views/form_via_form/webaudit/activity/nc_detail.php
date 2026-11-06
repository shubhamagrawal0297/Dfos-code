<?php
if (!function_exists('nc_detail_display_date')) {
    function nc_detail_display_date($date)
    {
        $date = trim((string) $date);
        if ($date === '' || strpos($date, '0000-00-00') === 0) {
            return '—';
        }
        return $date;
    }
}
if (!function_exists('nc_detail_clean_label')) {
    function nc_detail_clean_label($label)
    {
        $label = trim((string) $label);
        return trim($label, " \t\n\r\0\x0B:-");
    }
}
if (!function_exists('nc_detail_render_field')) {
    function nc_detail_render_field($label, $value, $options = [])
    {
        if ($value === null || $value === '') {
            return;
        }
        $label = nc_detail_clean_label($label);
        if ($label === '') {
            $label = 'Details';
        }
        $isStatus = !empty($options['status']);
        $statusBadgeClass = 'nc-detail-status-badge';
        if ($isStatus && strcasecmp(trim((string) $value), 'Completed') === 0) {
            $statusBadgeClass .= ' nc-detail-status-badge--completed';
        }
        ?>
        <div class="nc-detail-field">
            <div class="nc-detail-field__label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></div>
            <div class="nc-detail-field__value<?= $isStatus ? ' is-status' : ''; ?>">
                <?php if ($isStatus) { ?>
                    <span class="<?= $statusBadgeClass; ?>"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); ?></span>
                <?php } else { ?>
                    <?= $value; ?>
                <?php } ?>
            </div>
        </div>
        <?php
    }
}
?>
<style>
    /* Loaded via AJAX — scoped to NC modal host (no body class required) */
    .nc-detail-modal__host .nc-detail-panel,
    [class*="nc_detail_view"] .nc-detail-panel {
        font-family: inherit;
    }
    .nc-detail-modal__host .nc-detail-card,
    [class*="nc_detail_view"] .nc-detail-card {
        background: #FFFFFF;
        border: 1px solid #E5E7EB;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06);
    }
    .nc-detail-modal__host .nc-detail-overview,
    [class*="nc_detail_view"] .nc-detail-overview {
        padding: 14px 16px;
        background: #FFFFFF;
        border-bottom: 1px solid #E5E7EB;
    }
    .nc-detail-modal__host .nc-detail-fields--overview .nc-detail-field,
    [class*="nc_detail_view"] .nc-detail-fields--overview .nc-detail-field {
        padding: 4px 0;
        background: transparent;
        border: none;
        border-radius: 0;
        gap: 12px;
    }
    .nc-detail-modal__host .nc-detail-section,
    [class*="nc_detail_view"] .nc-detail-section {
        padding: 12px 16px 14px;
    }
    .nc-detail-modal__host .nc-detail-section + .nc-detail-section,
    [class*="nc_detail_view"] .nc-detail-section + .nc-detail-section {
        border-top: 1px solid #F1F5F9;
    }
    .nc-detail-modal__host .nc-detail-section__title,
    [class*="nc_detail_view"] .nc-detail-section__title {
        margin: 0 0 8px;
        font-size: 11px;
        font-weight: 700;
        color: #94A3B8;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .nc-detail-modal__host .nc-detail-fields,
    [class*="nc_detail_view"] .nc-detail-fields {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .nc-detail-modal__host .nc-detail-field,
    [class*="nc_detail_view"] .nc-detail-field {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 7px 10px;
        background: #F8FAFC;
        border: 1px solid #F1F5F9;
        border-radius: 8px;
    }
    .nc-detail-modal__host .nc-detail-field__label,
    [class*="nc_detail_view"] .nc-detail-field__label {
        flex: 0 0 108px;
        width: 108px;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        line-height: 1.35;
        text-align: left;
    }
    .nc-detail-modal__host .nc-detail-field__value,
    [class*="nc_detail_view"] .nc-detail-field__value {
        flex: 1 1 auto;
        min-width: 0;
        font-size: 14px;
        font-weight: 500;
        color: #111827;
        line-height: 1.4;
        word-break: break-word;
        text-align: left;
    }
    .nc-detail-modal__host .nc-detail-fields--overview .nc-detail-field__label,
    [class*="nc_detail_view"] .nc-detail-fields--overview .nc-detail-field__label {
        text-transform: none;
        font-size: 12px;
        color: #475569;
    }
    .nc-detail-modal__host .nc-detail-fields--overview .nc-detail-field__value,
    [class*="nc_detail_view"] .nc-detail-fields--overview .nc-detail-field__value {
        font-weight: 500;
        color: #111827;
    }
    .nc-detail-modal__host .nc-detail-status-badge,
    [class*="nc_detail_view"] .nc-detail-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        background: #FEF3C7;
        color: #92400E;
        border: 1px solid #FDE68A;
    }
    .nc-detail-modal__host .nc-detail-status-badge--completed,
    [class*="nc_detail_view"] .nc-detail-status-badge--completed {
        background: #047857;
        color: #FFFFFF;
        border-color: #065F46;
    }
    .nc-detail-modal__host .nc-detail-media,
    [class*="nc_detail_view"] .nc-detail-media {
        padding: 0 18px 14px;
    }
    .nc-detail-modal__host .nc-detail-media__label,
    [class*="nc_detail_view"] .nc-detail-media__label {
        margin: 0 0 8px;
        font-size: 11px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .nc-detail-modal__host .nc-detail-media__grid,
    [class*="nc_detail_view"] .nc-detail-media__grid {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .nc-detail-modal__host .nc-detail-media__img,
    [class*="nc_detail_view"] .nc-detail-media__img {
        width: 88px;
        height: 88px;
        border: 1px solid #E5E7EB;
        border-radius: 8px;
        cursor: pointer;
        object-fit: cover;
    }
    .nc-detail-modal__host .nc-detail-actions,
    [class*="nc_detail_view"] .nc-detail-actions {
        padding: 14px 18px 16px;
        border-top: 1px solid #F1F5F9;
        background: #FAFBFC;
    }
    .nc-detail-modal__host .nc-detail-actions__multi,
    [class*="nc_detail_view"] .nc-detail-actions__multi {
        display: flex;
        align-items: stretch;
        gap: 10px;
    }
    .nc-detail-modal__host .nc-detail-actions__link,
    [class*="nc_detail_view"] .nc-detail-actions__link {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        border-radius: 10px !important;
        padding: 12px 14px !important;
    }
    .nc-detail-modal__host .nc-detail-actions__meta,
    [class*="nc_detail_view"] .nc-detail-actions__meta {
        margin-top: 6px;
        font-size: 12px;
        opacity: 0.92;
    }
    .nc-detail-modal__host .nc-detail-actions__add,
    [class*="nc_detail_view"] .nc-detail-actions__add {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        flex-shrink: 0;
    }
    .nc-detail-modal__host .nc-detail-actions__add .fa,
    [class*="nc_detail_view"] .nc-detail-actions__add .fa {
        font-size: 30px;
        color: #374151;
    }
    .nc-detail-modal__host .nc-detail-actions__btn,
    [class*="nc_detail_view"] .nc-detail-actions__btn {
        border-radius: 8px !important;
        font-weight: 600;
        padding: 8px 16px !important;
    }
    @media (max-width: 480px) {
        .nc-detail-modal__host .nc-detail-field,
        [class*="nc_detail_view"] .nc-detail-field {
            flex-direction: column;
            gap: 4px;
        }
        .nc-detail-modal__host .nc-detail-field__label,
        [class*="nc_detail_view"] .nc-detail-field__label {
            flex: none;
            max-width: none;
        }
    }
</style>

<?php if (!empty($nc_details) && !empty($nc_details->nc_detail)) { ?>
<div class="nc-detail-panel">
    <?php foreach ($nc_details->nc_detail as $nc_detail) { ?>
        <div class="nc-detail-card">
            <div class="nc-detail-overview">
                <div class="nc-detail-fields nc-detail-fields--overview">
                    <?php if (!empty($nc_detail->fvf_section_name)) {
                        nc_detail_render_field('Section Name', htmlspecialchars($nc_detail->fvf_section_name, ENT_QUOTES, 'UTF-8'));
                    }
                    if (!empty($nc_detail->fvf_main_field_name)) {
                        nc_detail_render_field('Question', htmlspecialchars($nc_detail->fvf_main_field_name, ENT_QUOTES, 'UTF-8'));
                    }
                    if (!empty($nc_detail->answer)) {
                        nc_detail_render_field('Answer', htmlspecialchars($nc_detail->answer, ENT_QUOTES, 'UTF-8'));
                    } ?>
                </div>
            </div>

            <?php if ($nc_detail->answer_image_url) { ?>
                <div class="nc-detail-media">
                    <p class="nc-detail-media__label">Answer image</p>
                    <div class="nc-detail-media__grid">
                        <?php
                        foreach (explode(',', $nc_detail->answer_image_url) as $img_url) :
                        ?>
                            <img class="nc-detail-media__img" title="Click to preview"
                                onclick="event.stopPropagation(); showDetails('<?= $img_url; ?>')"
                                src="<?= $img_url; ?>" alt="">
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php } ?>

            <?php if (
                !empty($nc_detail->answer_remark) ||
                !empty($nc_detail->task_remark) ||
                !empty($nc_detail->task_status_name) ||
                !empty($nc_detail->task_target_date) ||
                !empty($nc_detail->task_responsibility_name) ||
                !empty($nc_detail->task_assigned_by) ||
                !empty($nc_detail->task_completion_date)
            ) { ?>
                <div class="nc-detail-section">
                    <p class="nc-detail-section__title">Task &amp; assignment</p>
                    <div class="nc-detail-fields">
                        <?php
                        if (!empty($nc_detail->answer_remark)) {
                            $remarkLabel = $nc_detail->answer_remark_label ? nc_detail_clean_label($nc_detail->answer_remark_label) : 'Remark';
                            nc_detail_render_field($remarkLabel, htmlspecialchars($nc_detail->answer_remark, ENT_QUOTES, 'UTF-8'));
                        }
                        if (!empty($nc_detail->task_remark)) {
                            nc_detail_render_field('Task remarks', htmlspecialchars($nc_detail->task_remark, ENT_QUOTES, 'UTF-8'));
                        }
                        if (!empty($nc_detail->task_status_name)) {
                            nc_detail_render_field('Status', htmlspecialchars($nc_detail->task_status_name, ENT_QUOTES, 'UTF-8'), ['status' => true]);
                        }
                        if (!empty($nc_detail->task_target_date)) {
                            nc_detail_render_field('Target date', nc_detail_display_date($nc_detail->task_target_date));
                        }
                        if (!empty($nc_detail->task_responsibility_name)) {
                            nc_detail_render_field('Responsibility', htmlspecialchars($nc_detail->task_responsibility_name, ENT_QUOTES, 'UTF-8'));
                        }
                        if (!empty($nc_detail->task_assigned_by)) {
                            nc_detail_render_field('Assigned by', htmlspecialchars($nc_detail->task_assigned_by, ENT_QUOTES, 'UTF-8'));
                        }
                        if (!empty($nc_detail->task_completion_date)) {
                            nc_detail_render_field('Completion date', nc_detail_display_date($nc_detail->task_completion_date));
                        }
                        ?>
                    </div>
                </div>
            <?php } ?>

            <?php if (!empty($nc_detail->task_completion_image)) { ?>
                <div class="nc-detail-media">
                    <p class="nc-detail-media__label">Completion image</p>
                    <div class="nc-detail-media__grid">
                        <img class="nc-detail-media__img" title="Click to preview"
                            onclick="event.stopPropagation(); showDetails('<?= $nc_detail->task_completion_image; ?>')"
                            src="<?= $nc_detail->task_completion_image; ?>" alt="">
                    </div>
                </div>
            <?php } ?>

            <?php if (!empty($nc_detail->ncform_obj) && !empty($nc_detail->ncform_obj->is_nc_detail_btn)) { ?>
                <div class="nc-detail-actions">
                    <?php if ($nc_detail->ncform_obj->is_allow_multiple_audit) {
                        set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
                    ?>
                        <div class="nc-detail-actions__multi">
                            <a href="<?= site_url(); ?>admin/web/formviaform/nc/auditedforms/<?= $nc_detail->ncform_obj->nc_id; ?>"
                                class="btn btn-success nc-detail-actions__link">
                                <span><?= $nc_detail->ncform_obj->nc_form_name; ?></span>
                                <span class="nc-detail-actions__meta">Total submission: <?= $nc_detail->ncform_obj->total_audit; ?></span>
                            </a>
                            <a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $nc_detail->ncform_obj->nc_form_id; ?>?nc_id=<?= $nc_detail->ncform_obj->nc_id; ?>&backbtn=<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>"
                                class="nc-detail-actions__add" title="Add submission"><i class="fa fa-plus-circle"></i></a>
                        </div>
                    <?php } else { ?>
                        <a href="<?= site_url(); ?>admin/web/formviaform/main/auditedform/list/detail/<?= $nc_detail->ncform_obj->nc_audit_id; ?>?is_screen=closure_form_audit"
                            target="_blank" rel="noopener noreferrer" class="btn btn-primary nc-detail-actions__btn">NC submission detail</a>
                    <?php } ?>
                </div>
            <?php } ?>

            <?php if (
                !empty($value->nc_approve_data->nc_approve_status_name) ||
                !empty($value->nc_approve_data->nc_approver_remark) ||
                !empty($value->nc_approve_data->nc_approved_by)
            ) { ?>
                <div class="nc-detail-section">
                    <p class="nc-detail-section__title">Approval</p>
                    <div class="nc-detail-fields">
                        <?php
                        if (!empty($value->nc_approve_data->nc_approve_status_name)) {
                            nc_detail_render_field('Approve status', htmlspecialchars($value->nc_approve_data->nc_approve_status_name, ENT_QUOTES, 'UTF-8'), ['status' => true]);
                        }
                        if (!empty($value->nc_approve_data->nc_approver_remark)) {
                            nc_detail_render_field('Approval remark', htmlspecialchars($value->nc_approve_data->nc_approver_remark, ENT_QUOTES, 'UTF-8'));
                        }
                        if (!empty($value->nc_approve_data->nc_approved_by)) {
                            nc_detail_render_field('Approved by', htmlspecialchars($value->nc_approve_data->nc_approved_by, ENT_QUOTES, 'UTF-8'));
                        }
                        ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
</div>
<?php } ?>
