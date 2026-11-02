<?php
/**
 * Static submission-card layout for TTM detail pages (UI-only, non-clickable).
 * Expects variables prepared by the parent view.
 */
$cardTitle = $cardTitle ?? '';
$cardTicket = $cardTicket ?? '';
$statusLabel = $statusLabel ?? 'Pending';
$statusBadgeClass = $statusBadgeClass ?? 'badge-pending';
$isCompleted = !empty($isCompleted);
$hasCustomColor = !empty($processCateColor);
$cardClasses = 'submission-card ttm-detail-submission-card'
    . ($isCompleted ? ' is-completed' : '')
    . ($hasCustomColor ? ' card-custom-color' : '');
$cardAccentStyle = $hasCustomColor
    ? 'style="--card-accent-color:' . htmlspecialchars($processCateColor, ENT_QUOTES, 'UTF-8') . ';"'
    : '';

$hasSubmissionDuration = isset($dynamic_labels->submission_duration_list)
    && isset($auditDuration) && trim((string) $auditDuration) !== '';
$hasProxyDate = isset($dynamic_labels->proxy_date_list)
    && isset($proxyDate) && trim((string) $proxyDate) !== '';
$hasSubmittedBy = isset($dynamic_labels->submitted_by_list)
    && isset($auditedBy) && trim((string) $auditedBy) !== '';
$hasAuditDate = isset($dynamic_labels->audit_date_list) && !empty($auditDate);
$hasTicketRow = isset($dynamic_labels->ticket_no_list) && $cardTicket !== '';
$hasTagSerial = isset($dynamic_labels->tag_serial_id_list) && !empty($tagSerialId);
$answerJson = isset($answer_json) && is_array($answer_json) ? $answer_json : [];
$dynamicAnswerCount = 0;
foreach ($answerJson as $ans) {
    $answerValue = isset($ans->answer) ? trim((string) $ans->answer) : '';
    if (!empty($ans->fvf_main_field_type) && $ans->fvf_main_field_type === 'MultipleImage') {
        $imageParts = $answerValue !== '' ? array_filter(array_map('trim', explode(',', $answerValue))) : [];
        if (!empty($imageParts)) {
            $dynamicAnswerCount++;
        }
    } elseif ($answerValue !== '') {
        $dynamicAnswerCount++;
    }
}
$hasFixedTopPrimary = $hasSubmittedBy || $hasAuditDate;
$hasFixedTop = $hasFixedTopPrimary || $hasProxyDate;
$hasDynamicBottom = ($dynamicAnswerCount > 0) || $hasTagSerial;
$hasCardContent = $hasFixedTop || $hasDynamicBottom || !empty($card_body_html);
?>
<div class="<?= $cardClasses ?>" <?= $cardAccentStyle ?>>
    <div class="card-status-strip"></div>
    <div class="card-inner">
        <div class="card-header-row">
            <span class="card-form-icon" aria-hidden="true">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                </svg>
            </span>
            <div class="card-title-marquee" title="<?= htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8') ?>">
                <h3 class="card-title"><span class="card-title-text"><?= htmlspecialchars($cardTitle, ENT_QUOTES, 'UTF-8') ?></span></h3>
            </div>
            <span class="card-status-badge <?= $statusBadgeClass ?>">
                <span class="badge-dot"></span>
                <?= htmlspecialchars($statusLabel, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <?php if ($hasTicketRow || $hasSubmissionDuration) { ?>
        <div class="card-ticket-duration-row">
            <div class="card-ticket-duration-line1">
                <?php if ($hasTicketRow) { ?>
                <div class="card-ticket-id-group">
                    <span class="card-ticket-id"># <?= htmlspecialchars($cardTicket, ENT_QUOTES, 'UTF-8') ?></span>
                    <button
                        type="button"
                        class="copy-audit-id-btn card-no-nav"
                        data-copy-value="<?= htmlspecialchars($cardTicket, ENT_QUOTES, 'UTF-8') ?>"
                        onclick="copyAuditId(this); return false;"
                    >
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <rect x="9" y="9" width="13" height="13" rx="2"/>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                        </svg>
                        <span class="copy-tooltip">Copy</span>
                    </button>
                </div>
                <?php } ?>
                <?php if ($hasSubmissionDuration) { ?>
                <div class="card-ticket-right-col">
                    <div class="card-duration-col">
                        <span class="card-field-icon" aria-hidden="true">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <polyline points="12 6 12 12 16 14"/>
                            </svg>
                        </span>
                        <span class="card-ticket-id"><?= htmlspecialchars($dynamic_labels->submission_duration_list, ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="card-duration-value"><?= htmlspecialchars($auditDuration, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
        <?php } ?>

        <?php if ($hasCardContent || $hasTicketRow) { ?>
        <div class="card-divider"></div>
        <?php } ?>

        <?php if ($hasFixedTop) { ?>
        <div class="card-fixed-top-row<?= !$hasDynamicBottom && empty($card_body_html) ? ' card-fixed-top-row--before-footer' : '' ?>">
            <div class="card-fixed-top">
                <div class="card-fixed-fields-stack">
                    <?php if ($hasFixedTopPrimary) { ?>
                    <div class="card-meta-grid card-meta-grid--fixed-top">
                        <?php if ($hasSubmittedBy) { ?>
                        <div class="card-meta-item">
                            <div class="card-label-row">
                                <span class="card-field-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                        <circle cx="12" cy="7" r="4"/>
                                    </svg>
                                </span>
                                <span class="meta-label"><?= htmlspecialchars($dynamic_labels->submitted_by_list, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <span class="meta-value"><?= htmlspecialchars($auditedBy, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <?php } ?>
                        <?php if ($hasAuditDate) { ?>
                        <div class="card-meta-item">
                            <div class="card-label-row">
                                <span class="card-field-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                        <line x1="16" y1="2" x2="16" y2="6"/>
                                        <line x1="8" y1="2" x2="8" y2="6"/>
                                        <line x1="3" y1="10" x2="21" y2="10"/>
                                    </svg>
                                </span>
                                <span class="meta-label"><?= htmlspecialchars($dynamic_labels->audit_date_list, ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <span class="meta-value"><?= (new DateTime($auditDate))->format('d M Y, h:i a') ?></span>
                        </div>
                        <?php } ?>
                    </div>
                    <?php } ?>

                    <?php if ($hasProxyDate) { ?>
                    <div class="card-stack-field">
                        <div class="card-label-row">
                            <span class="card-field-icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                            </span>
                            <span class="meta-label"><?= htmlspecialchars($dynamic_labels->proxy_date_list, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <span class="meta-value"><?= htmlspecialchars($proxyDate, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if ($hasDynamicBottom) { ?>
        <div class="card-body-row<?= $hasFixedTop ? ' card-body-row--dynamic' : '' ?>">
            <div class="card-body-fields">
                <div class="card-fields-stack card-fields-stack--dynamic">
                    <?php if ($dynamicAnswerCount > 0) { ?>
                    <div class="card-dynamic-answers-wrap">
                        <div class="card-dynamic-answers-panel">
                            <?php foreach ($answerJson as $ans) {
                                if (!empty($ans->fvf_main_field_type) && $ans->fvf_main_field_type === 'MultipleImage') {
                                    continue;
                                }
                                $answerValue = isset($ans->answer) ? trim((string) $ans->answer) : '';
                                if ($answerValue === '') {
                                    continue;
                                }
                                $answerLabel = (isset($ans->question_prefix) && trim((string) $ans->question_prefix) !== '')
                                    ? trim((string) $ans->question_prefix)
                                    : '';
                                if ($answerLabel === '' && !empty($dynamic_labels->app_answer)) {
                                    $answerLabel = $dynamic_labels->app_answer;
                                }
                            ?>
                            <div class="card-stack-field<?= $answerLabel === '' ? ' card-stack-field--value-only' : '' ?>">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <?php if ($answerLabel !== '') { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                        <?php } else { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                                        </svg>
                                        <?php } ?>
                                    </span>
                                    <?php if ($answerLabel !== '') { ?>
                                    <span class="meta-label"><?= htmlspecialchars($answerLabel, ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php } ?>
                                </div>
                                <span class="meta-value"><pre><?= nl2br($answerValue) ?></pre></span>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php } ?>

                    <?php if ($hasTagSerial) { ?>
                    <div class="card-stack-field">
                        <div class="card-label-row">
                            <span class="card-field-icon" aria-hidden="true">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                                </svg>
                            </span>
                            <span class="meta-label"><?= htmlspecialchars($dynamic_labels->tag_serial_id_list, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <span class="meta-value"># <?= htmlspecialchars($tagSerialId, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php } ?>

        <?php if (!empty($card_body_html)) { ?>
        <div class="card-divider"></div>
        <div class="ttm-detail-card-body">
            <?= $card_body_html ?>
        </div>
        <?php } ?>
    </div>
</div>
