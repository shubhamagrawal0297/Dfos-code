<?php foreach($activity_list as $data)
{ 
    if($activity_type == 2)
    { //Draft Audit
        $url = site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id;
    }
    else
    {
        $url = site_url()."admin/web/formviaform/main/auditedform/list/detail/".$data->fvf_main_audit_id;
    }

    $isCompleted    = ($data->process_cate_auditcolor == '' && $data->audit_workflow_status == '2');
    $hasCustomColor = ($data->process_cate_auditcolor != '');
    $processCateTone = $hasCustomColor ? activity_process_cate_tone($data->process_cate_auditcolor) : '';
    /* Pending (incl. draft list): default yellow — same as My Submission. Green only when completed. */
    $cardClasses = 'submission-card'
        . ($isCompleted    ? ' is-completed'    : '')
        . ($hasCustomColor ? ' card-custom-color' : '')
        . ($processCateTone === 'pass' ? ' card-cate-pass' : '')
        . ($processCateTone === 'fail' ? ' card-cate-fail' : '');
    $cardAccentStyle = $hasCustomColor
        ? 'style="--card-accent-color:' . htmlspecialchars($data->process_cate_auditcolor, ENT_QUOTES, 'UTF-8') . ';"'
        : '';

    $dynamicAnswerCount = 0;
    if($data->answer_json){
        foreach($data->answer_json as $ans){
            $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
            if($ans->fvf_main_field_type == "MultipleImage"){
                $imageParts = $answerValue !== '' ? array_filter(array_map('trim', explode(",", $answerValue))) : [];
                if(!empty($imageParts)){
                    $dynamicAnswerCount++;
                }
            } elseif($answerValue !== ''){
                $dynamicAnswerCount++;
            }
        }
    }
    $hasSubmissionDuration = isset($dynamic_labels->submission_duration_list)
        && isset($data->audit_duration) && trim($data->audit_duration) !== '';
    $hasProxyDate = isset($dynamic_labels->proxy_date_list)
        && isset($data->proxyDate) && trim($data->proxyDate) !== '';
    $hasTagSerial = isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id;
    $hasResource = ($data->resource_label && $data->resource_name);
    $hasSubmittedBy = isset($dynamic_labels->submitted_by_list)
        && isset($data->audited_by) && trim($data->audited_by) !== '';
    $hasAuditDate = isset($dynamic_labels->audit_date_list) && !empty($data->created_at);

    $hasTicketRow = isset($dynamic_labels->ticket_no_list) || $hasSubmissionDuration;
    $hasFixedTopPrimary = $hasSubmittedBy || $hasAuditDate;
    $hasFixedTop = $hasFixedTopPrimary || $hasProxyDate;
    $hasDynamicBottom = ($dynamicAnswerCount > 0) || $hasTagSerial || $hasResource;
    $hasQr = isset($dynamic_labels->audit_qr_list) && !empty($data->auditQRcode);
    $hasCardContent = $hasFixedTop || $hasDynamicBottom || $hasQr;
?>
<div class="col-md-6">
    <div class="card-link">
        <div class="<?=$cardClasses?>" <?=$cardAccentStyle?>>

            <div class="card-status-strip"></div>

            <div class="card-inner">

                <!-- Header: icon + title + status -->
                <div class="card-header-row">
                    <span class="card-form-icon" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                            <line x1="16" y1="13" x2="8" y2="13"/>
                            <line x1="16" y1="17" x2="8" y2="17"/>
                        </svg>
                    </span>
                    <?php
                    //@mitesh@21092026#ShowUiNumberInActivity
                    $activityFormDisplayName = activity_form_display_name($data->fvf_main_form_name, $data);
                    ?>
                    <div class="card-title-marquee" title="<?=htmlspecialchars($activityFormDisplayName, ENT_QUOTES, 'UTF-8')?>">
                        <h3 class="card-title"><span class="card-title-text"><?=htmlspecialchars($activityFormDisplayName, ENT_QUOTES, 'UTF-8')?></span></h3>
                    </div>
                    <span class="card-status-badge <?=($data->audit_workflow_status == '2' ? 'badge-completed' : 'badge-pending')?>">
                        <span class="badge-dot"></span>
                        <?=($data->audit_workflow_status == '2' ? 'Completed' : 'Pending')?>
                    </span>
                </div>

                <div class="card-audit-align">
                <?php if($hasTicketRow){ ?>
                <div class="card-ticket-duration-row">
                    <div class="card-ticket-duration-line1">
                        <?php if(isset($dynamic_labels->ticket_no_list)){ ?>
                        <div class="card-ticket-id-group">
                            <span class="card-ticket-id"># <?=$data->fvf_main_audit_id?></span>
                            <button
                                class="copy-audit-id-btn card-no-nav"
                                data-copy-value="<?=$data->fvf_main_audit_id?>"
                                onclick="event.stopPropagation(); copyAuditId(this); return false;"
                            >
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                </svg>
                                <span class="copy-tooltip">Copy</span>
                            </button>
                        </div>
                        <?php } ?>
                        <?php if($hasSubmissionDuration || $data->is_total_score == 1){ ?>
                        <div class="card-ticket-right-col">
                            <?php if($hasSubmissionDuration){ ?>
                            <div class="card-duration-col">
                                <span class="card-field-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polyline points="12 6 12 12 16 14"/>
                                    </svg>
                                </span>
                                <span class="card-ticket-id"><?=$dynamic_labels->submission_duration_list?></span>
                                <span class="card-duration-value"><?=$data->audit_duration?></span>
                            </div>
                            <?php } ?>
                            <?php if($data->is_total_score == 1){ ?>
                            <div class="card-score-line">
                                <span class="card-field-icon card-score-icon" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <circle cx="12" cy="12" r="6"/>
                                        <circle cx="12" cy="12" r="2"/>
                                    </svg>
                                </span>
                                <span class="card-score-inline">
                                    <span class="card-score-label">Score</span>
                                    <span class="card-score-value"><?=$data->actual_max_score?></span>
                                </span>
                            </div>
                            <?php } ?>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>

                <?php if($hasCardContent || $hasTicketRow){ ?>
                <div class="card-divider"></div>
                <?php } ?>

                <?php if($hasFixedTop || $hasQr){ ?>
                <div class="card-fixed-top-row<?=!$hasFixedTop ? ' card-fixed-top-row--qr-only' : ''?><?=!$hasDynamicBottom ? ' card-fixed-top-row--before-footer' : ''?>">
                    <?php if($hasFixedTop){ ?>
                    <div class="card-fixed-top">
                        <div class="card-fixed-fields-stack">
                        <?php if($hasFixedTopPrimary){ ?>
                        <div class="card-meta-grid card-meta-grid--fixed-top">
                            <?php if($hasSubmittedBy){ ?>
                            <div class="card-meta-item">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->submitted_by_list?></span>
                                </div>
                                <span class="meta-value"><?=$data->audited_by?></span>
                            </div>
                            <?php } ?>
                            <?php if($hasAuditDate){ ?>
                            <div class="card-meta-item card-meta-item--audit-date">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                            <line x1="16" y1="2" x2="16" y2="6"/>
                                            <line x1="8" y1="2" x2="8" y2="6"/>
                                            <line x1="3" y1="10" x2="21" y2="10"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->audit_date_list?></span>
                                </div>
                                <span class="meta-value"><?=(new DateTime($data->created_at))->format('d M Y, h:i a')?></span>
                            </div>
                            <?php } ?>
                        </div>
                        <?php } ?>

                        <?php if($hasProxyDate){ ?>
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
                                    <span class="meta-label"><?=$dynamic_labels->proxy_date_list?></span>
                                </div>
                                <span class="meta-value"><?=$data->proxyDate?></span>
                            </div>
                        <?php } ?>
                        </div><!-- /.card-fixed-fields-stack -->
                    </div>
                    <?php } ?>

                    <?php if($hasQr){ ?>
                    <div class="card-body-qr">
                        <a class="card-qr-link card-no-nav" target="_blank" rel="noopener noreferrer" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>" onclick="event.stopPropagation();">
                            <img src="<?=$data->auditQRcode;?>" width="80" height="80" onerror="this.closest('.card-body-qr').remove();">
                        </a>
                    </div>
                    <?php } ?>
                </div>
                <?php } ?>
                </div>

                <?php if($hasDynamicBottom){ ?>
                <!-- Dynamic answers -->
                <div class="card-body-row<?=($hasFixedTop || $hasQr) ? ' card-body-row--dynamic' : ''?>">
                    <div class="card-body-fields">

                        <div class="card-fields-stack card-fields-stack--dynamic">
                        <?php if($dynamicAnswerCount > 0){ ?>
                        <div class="card-dynamic-answers-wrap">
                            <div class="card-dynamic-answers-panel">
                        <?php
                        if($data->answer_json){
                            foreach($data->answer_json as $ans)
                            {
                                if($ans->fvf_main_field_type != "MultipleImage")
                                {
                                    $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
                                    if($answerValue === ''){
                                        continue;
                                    }
                                    $answerLabel = (isset($ans->question_prefix) && trim($ans->question_prefix) !== '') ? trim($ans->question_prefix) : '';
                        ?>
                            <div class="card-stack-field<?=($answerLabel === '' ? ' card-stack-field--value-only' : '')?>">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <?php if($answerLabel !== ''){ ?>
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
                                    <?php if($answerLabel !== ''){ ?>
                                    <span class="meta-label"><?=$answerLabel?></span>
                                    <?php } ?>
                                </div>
                                <span class="meta-value"><pre><?=nl2br($answerValue)?></pre></span>
                            </div>
                        <?php
                                }
                            }
                        } ?>
                        <?php if($data->answer_json){
                            foreach($data->answer_json as $ans)
                            {
                                if($ans->fvf_main_field_type == "MultipleImage")
                                {
                                    $answerValue = isset($ans->answer) ? trim($ans->answer) : '';
                                    $images = $answerValue !== '' ? array_filter(array_map('trim', explode(",", $answerValue))) : [];
                                    if(empty($images)){
                                        continue;
                                    }
                                    $answerLabel = (isset($ans->question_prefix) && trim($ans->question_prefix) !== '') ? trim($ans->question_prefix) : '';
                        ?>
                            <div class="card-stack-field card-stack-field--images<?=($answerLabel === '' ? ' card-stack-field--value-only' : '')?>">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <?php if($answerLabel !== ''){ ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                        <?php } else { ?>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <polyline points="21 15 16 10 5 21"/>
                                        </svg>
                                        <?php } ?>
                                    </span>
                                    <?php if($answerLabel !== ''){ ?>
                                    <span class="meta-label"><?=$answerLabel?></span>
                                    <?php } ?>
                                </div>
                                <span class="meta-value meta-value--images">
                                    <?php foreach($images as $img){ ?>
                                        <img
                                            src="<?=$img?>"
                                            alt="Image"
                                            width="20"
                                            height="20"
                                            title="Click here to preview"
                                            class="cursor_pointer"
                                            style="border-radius:4px"
                                            onclick="event.stopPropagation();showDetails('<?=$img?>',true,'Activity Screen')"
                                        />
                                    <?php } ?>
                                </span>
                            </div>
                        <?php
                                }
                            }
                        } ?>
                            </div>
                            <button type="button" class="card-view-more-btn card-no-nav" hidden onclick="return toggleCardDynamicAnswers(this, event);">
                                View more
                            </button>
                        </div>
                        <?php } ?>

                        <?php if($hasTagSerial){ ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                            <line x1="7" y1="7" x2="7.01" y2="7"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$dynamic_labels->tag_serial_id_list?></span>
                                </div>
                                <span class="meta-value"># <?=$data->tag_serial_id?></span>
                            </div>
                        <?php } ?>

                        <?php if($hasResource){ ?>
                            <div class="card-stack-field">
                                <div class="card-label-row">
                                    <span class="card-field-icon" aria-hidden="true">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                            <circle cx="12" cy="7" r="4"/>
                                        </svg>
                                    </span>
                                    <span class="meta-label"><?=$data->resource_label?></span>
                                </div>
                                <span class="meta-value"><?=$data->resource_name?></span>
                            </div>
                        <?php } ?>
                        </div><!-- /.card-fields-stack -->
                    </div><!-- /.card-body-fields -->
                </div><!-- /.card-body-row -->
                <?php } ?>

                <!-- Footer: actions left, View Details right -->
                <div class="card-footer-bar">
                    <div class="card-footer-row">

                    <?php if(($activity_type == 1 || $activity_type == 3) && $data->is_clone_icon == 1){ //Audited audit List - Show clone icon if assigned to checksheet
                    $redirectionUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&is_clone_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                    set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
                    ?>
                        <a href="<?=$redirectionUrl?>" title="Clone Audit" class="clone-icon-btn card-action-btn card-no-nav" onclick="event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            <span>Clone</span>
                        </a>

                    <?php } elseif($activity_type == 2){ //Draft Audit List - Show Delete Draft icon ?>

                        <a href="javascript:void(0)" title="Delete Draft" class="delete-draft-btn card-action-btn card-action-btn--danger card-no-nav" data-audit-id="<?=$data->fvf_main_audit_id?>" onclick="event.stopPropagation(); return false;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                            </svg>
                            <span>Delete</span>
                        </a>

                    <?php } ?>

                    <?php //@kiran@06062025#allowauditresubmit - 386658
                    if($data->enable_audit_resubmission == 1):
                        $resubmitUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&is_clone_icon=1&is_resubmit_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                    ?>
                        <a target="_blank" rel="noopener noreferrer" href="<?=$resubmitUrl?>" title="Re-submit Audit" class="clone-icon-btn card-action-btn card-action-btn--primary card-no-nav" onclick="event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="1 4 1 10 7 10"/>
                                <path d="M3.51 15a9 9 0 1 0 .49-3.89"/>
                            </svg>
                            <span>Re-submit</span>
                        </a>
                    <?php endif;?>

                    <?php
                    #start@mitesh@05042025#FeatureAuditEdit
                    if(($data->enable_edit_auditing == 1) && ($activity_type == 1 || $activity_type == 3))
                    {
                        $editUrl = activity_audit_edit_url($data); //@mitesh@17062026#AuditEditLoadPreviousAnswers - Changed: use section-wise Edit URL (formlist rules) instead of always draft/section/list so previous answers load correctly
                    ?>
                        <a target="_blank" rel="noopener noreferrer" href="<?=$editUrl?>" title="Edit Audit" class="clone-icon-btn card-action-btn card-action-btn--primary card-no-nav" onclick="event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                            <span>Edit</span>
                        </a>
                    <?php
                    }
                    #end@mitesh@05042025#FeatureAuditEdit
                    ?>

                    </div><!-- /.card-footer-row -->

                    <?php $cardPrimaryActionLabel = ($activity_type == 2) ? 'Open Draft' : 'View Details'; ?>
                    <a href="<?=$url?>" target="_blank" rel="noopener noreferrer" title="<?=$cardPrimaryActionLabel?>" class="card-action-btn card-action-btn--primary card-no-nav" onclick="event.stopPropagation();">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                            <polyline points="15 3 21 3 21 9"/>
                            <line x1="10" y1="14" x2="21" y2="3"/>
                        </svg>
                        <span><?=$cardPrimaryActionLabel?></span>
                    </a>
                </div><!-- /.card-footer-bar -->

            </div><!-- /.card-inner -->
        </div><!-- /.submission-card -->
    </div><!-- /.card-link -->
</div><!-- /.col-md-6 -->
<?php } ?>

<!-- @kiran@26042024#norecordmsgnewui -->
<?php if(empty($activity_list)):?>
    <!-- @kiran@16092025 - No record found image in task to me  -->
    <div class="col-md-12">
        <div class="no-record-div">
            <img src="<?=site_url();?>assets/image_used/No_record_found.jpg" />
        </div> 
    </div>
    <!-- end -->
<?php endif;?>
