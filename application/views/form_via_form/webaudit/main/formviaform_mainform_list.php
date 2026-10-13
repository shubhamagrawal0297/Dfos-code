<?php
//@mitesh@31072026#MyFormsNewUI - list row partial used by initial render + AJAX load-more/search
// White clipboard + pencil icon for solid blue/orange rounded squares (matches screenshot)
$mfListClipboardIcon = '<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M14.5 3.5H15.5C16.6046 3.5 17.5 4.39543 17.5 5.5V16.5C17.5 17.6046 16.6046 18.5 15.5 18.5H8.5C7.39543 18.5 6.5 17.6046 6.5 16.5V5.5C6.5 4.39543 7.39543 3.5 8.5 3.5H9.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><rect x="9.5" y="1.75" width="5" height="3.5" rx="1" stroke="currentColor" stroke-width="1.7"/><path d="M9.25 9H14.75" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M9.25 12.25H13.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M14.2 14.1L19.35 8.95C19.95 8.35 20.85 8.35 21.45 8.95C22.05 9.55 22.05 10.45 21.45 11.05L16.3 16.2C16.05 16.45 15.7 16.6 15.35 16.65L13.55 16.95C13.25 17 13 16.75 13.05 16.45L13.35 14.65C13.4 14.3 13.55 13.95 13.8 13.7Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M18.35 9.95L20.05 11.65" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';

$uatStatusText = (isset($uat_status_text) && $uat_status_text !== '') ? $uat_status_text : 'Awaiting UAT';

foreach ($req_data as $key => $value) {
    //@mitesh@31072026#MyFormsNewUI - Live=1, Under UAT=15
    $workflowStatus = isset($value['workflow_approve_status']) ? (int)$value['workflow_approve_status'] : 1;
    $isUat = ($workflowStatus === 15);
    $statusClass = $isUat ? 'mf-form-card--uat' : 'mf-form-card--live';
    $showLastSubmit = !empty($value['last_audited_date']) && (int)$value['is_lastsubmitdate_show'] === 1;
?>
    <a class="mf-form-card <?= $statusClass ?>" href="<?= htmlspecialchars($value['url'], ENT_QUOTES, 'UTF-8'); ?>" <?= $value['is_tblank']; ?>>
        <div class="mf-form-card__icon" aria-hidden="true">
            <?= $mfListClipboardIcon ?>
        </div>
        <div class="mf-form-card__main">
            <div class="mf-form-card__title" title="<?= htmlspecialchars($value['fvf_main_form_name'], ENT_QUOTES, 'UTF-8'); ?>">
                <span class="mf-form-card__title-text"><?= htmlspecialchars($value['fvf_main_form_name'], ENT_QUOTES, 'UTF-8'); ?></span>
            </div>
            <?php if ($showLastSubmit): ?>
                <div class="mf-form-card__meta">
                    <span class="mf-form-card__meta-label">Last submitted on</span>
                    <span class="mf-form-card__meta-date"><?= date("d F Y h:i A", strtotime($value['last_audited_date'])); ?></span>
                </div>
            <?php endif; ?>
        </div>
        <div class="mf-form-card__status">
            <?php if ($isUat): ?>
                <span class="mf-badge mf-badge--uat"><span class="mf-badge__dot mf-badge__dot--outline"></span> <?= htmlspecialchars($uatStatusText, ENT_QUOTES, 'UTF-8') ?></span>
                <!-- <span class="mf-form-card__status-note">UAT in progress</span> -->
            <?php else: ?>
                <span class="mf-badge mf-badge--live"><span class="mf-badge__dot"></span> Live</span>
            <?php endif; ?>
        </div>
        <div class="mf-form-card__chevron" aria-hidden="true">
            <i class="fa fa-angle-right"></i>
        </div>
    </a>
<?php } ?>
