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
    $isDraft        = ($activity_type == 2);
    $hasCustomColor = ($data->process_cate_auditcolor != '');
    $cardClasses = 'submission-card'
        . ($isCompleted    ? ' is-completed'    : '')
        . ($isDraft        ? ' is-draft'        : '')
        . ($hasCustomColor ? ' card-custom-color' : '');
?>
<div class="col-md-6 mt-2">
    <div onclick="window.open('<?=$url?>','_blank')" class="card-link">
        <div class="<?=$cardClasses?>">

            <!-- Left accent strip — colour overridden by custom auditcolor when present -->
            <div class="card-status-strip" <?=($data->process_cate_auditcolor != "" ? "style='background:$data->process_cate_auditcolor;'" : "")?>></div>

            <div class="card-inner" <?=($data->process_cate_auditcolor != "" ? "style='--card-accent-color:$data->process_cate_auditcolor'" : "")?>>

                <!-- ── Card Header ── -->
                <div class="card-head">
                    <div class="card-title-row">
                        <span class="card-form-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                <polyline points="14 2 14 8 20 8"/>
                                <line x1="16" y1="13" x2="8" y2="13"/>
                                <line x1="16" y1="17" x2="8" y2="17"/>
                                <polyline points="10 9 9 9 8 9"/>
                            </svg>
                        </span>
                        <h3 class="card-title"><?=$data->fvf_main_form_name?></h3>
                        <span class="card-status-badge <?=($data->audit_workflow_status == '2' ? 'badge-completed' : 'badge-pending')?>">
                            <span class="badge-dot"></span>
                            <?=($data->audit_workflow_status == '2' ? 'Completed' : 'Pending')?>
                        </span>
                    </div>

                    <!-- QR code + total score (existing conditionals) -->
                    <div class="card-extras">
                        <?php if(isset($dynamic_labels->audit_qr_list) && !empty($data->auditQRcode)): ?>
                            <a target="_blank" href="<?=site_url().'admin/checksheet/audit/qrcode/scanner/'.$data->fvf_main_audit_id;?>" onclick="event.stopPropagation()">
                                <img src="<?=$data->auditQRcode;?>" width="52px" style="border-radius:4px;" onerror="this.parentElement.remove();">
                            </a>
                        <?php endif;?>
                        <?php if($data->is_total_score == 1){ ?>
                            <span class="card-score-badge">Score: <?=$data->actual_max_score?></span>
                        <?php } ?>
                    </div>
                </div>

                <!-- Ticket number -->
                <?php if(isset($dynamic_labels->ticket_no_list)){ ?>
                    <span class="card-ticket">
                        # <?=$data->fvf_main_audit_id?>
                        <button
                            class="copy-audit-id-btn"
                            data-copy-value="<?=$data->fvf_main_audit_id?>"
                            onclick="event.stopPropagation(); copyAuditId(this);"
                        >
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            <span class="copy-tooltip">Copy</span>
                        </button>
                        <?php if(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id){ ?>
                            &nbsp;&middot;&nbsp; <?=$dynamic_labels->tag_serial_id_list?>: <?=$data->tag_serial_id?>
                        <?php } ?>
                    </span>
                <?php } elseif(isset($dynamic_labels->tag_serial_id_list) && isset($data->tag_serial_id) && $data->tag_serial_id){ ?>
                    <span class="card-ticket"><?=$dynamic_labels->tag_serial_id_list?>: <?=$data->tag_serial_id?></span>
                <?php } ?>

                <div class="card-divider"></div>

                <!-- Resource name -->
                <?php if($data->resource_label && $data->resource_name){ ?>
                    <div class="card-meta-item" style="margin-bottom:8px;">
                        <span class="meta-label"><?=$data->resource_label?></span>
                        <span class="meta-value"><?=$data->resource_name?></span>
                    </div>
                <?php } ?>

                <!-- Answer JSON — text fields (@mitesh@31032025 DisplayPrefixInBold) -->
                <?php if($data->answer_json){
                    foreach($data->answer_json as $ans)
                    {
                        if($ans->fvf_main_field_type != "MultipleImage")
                        { //@mitesh@10062025#Activity_List_Image_Preview
                ?>
                    <div class="card-meta-item" style="margin-bottom:6px;">
                        <span class="meta-label"><?=$ans->question_prefix ? $ans->question_prefix : $dynamic_labels->app_answer?></span>
                        <span class="meta-value"><pre><?=nl2br($ans->answer)?></pre></span>
                    </div>
                <?php
                        }
                    }
                } ?>

                <!-- Meta grid: proxy date / duration / submitted by / audit date -->
                <div class="card-meta-grid">
                    <?php if(isset($dynamic_labels->proxy_date_list)){ ?>
                        <div class="card-meta-item">
                            <span class="meta-label"><?=$dynamic_labels->proxy_date_list?></span>
                            <span class="meta-value"><?=$data->proxyDate?></span>
                        </div>
                    <?php } ?>
                    <?php if(isset($dynamic_labels->submission_duration_list)){ ?>
                        <div class="card-meta-item">
                            <span class="meta-label"><?=$dynamic_labels->submission_duration_list?></span>
                            <span class="meta-value mono"><?=$data->audit_duration?></span>
                        </div>
                    <?php } ?>
                    <?php if(isset($dynamic_labels->submitted_by_list)){ ?>
                        <div class="card-meta-item">
                            <span class="meta-label"><?=$dynamic_labels->submitted_by_list?></span>
                            <span class="meta-value"><?=$data->audited_by?></span>
                        </div>
                    <?php } ?>
                    <?php if(isset($dynamic_labels->audit_date_list)){ ?>
                        <div class="card-meta-item">
                            <span class="meta-label"><?=$dynamic_labels->audit_date_list?></span>
                            <span class="meta-value"><?=(new DateTime($data->created_at))->format('d M Y, h:i a')?></span>
                        </div>
                    <?php } ?>
                </div>

                <!-- Answer JSON — MultipleImage fields (@mitesh@31032025, @mitesh@10062025) -->
                <?php if($data->answer_json){
                    foreach($data->answer_json as $ans)
                    {
                        if($ans->fvf_main_field_type == "MultipleImage")
                        {
                            $images = explode(",",$ans->answer);
                ?>
                    <div class="mb-2">
                        <span class="meta-label"><?=$ans->question_prefix ? $ans->question_prefix : $dynamic_labels->app_answer?></span>
                        <div style="display:flex;overflow-x:auto;max-width:100%;">
                            <div style="display:flex;gap:10px;padding-right:10px;">
                                <?php foreach($images as $img){ if($img){ ?>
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
                                <?php } } ?>
                            </div>
                        </div>
                    </div>
                <?php
                        }
                    }
                } ?>

                <!-- ── Card Footer — action buttons ── -->
                <div class="card-footer-row">

                    <?php if(($activity_type == 1 || $activity_type == 3) && $data->is_clone_icon == 1){ //Audited audit List - Show clone icon if assigned to checksheet
                    $redirectionUrl = site_url().'admin/web/formviaform/main/formfields/'.$data->fvf_main_form_id."?fvf_main_audit_id=".$data->fvf_main_audit_id."&is_clone_icon=1&backbtn=" . base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']);
                    set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
                    ?>
                        <a href="<?=$redirectionUrl?>" title="Clone Audit" class="clone-icon-btn card-action-btn" onclick="event.stopPropagation();">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                            <span>Clone</span>
                        </a>

                    <?php } elseif($activity_type == 2){ //Draft Audit List - Show Delete Draft icon ?>

                        <a href="javascript:void(0)" title="Delete Draft" class="delete-draft-btn card-action-btn card-action-btn--danger" data-audit-id="<?=$data->fvf_main_audit_id?>" onclick="event.stopPropagation();">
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
                        <a target="_blank" href="<?=$resubmitUrl?>" title="Re-submit Audit" class="clone-icon-btn card-action-btn">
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
                        $editUrl = site_url()."admin/web/formviaform/main/draft/section/list/".$data->fvf_main_form_id."/".$data->fvf_main_audit_id."?is_audit_edit=1";
                    ?>
                        <a target="_blank" href="<?=$editUrl?>" title="Edit Audit" class="clone-icon-btn card-action-btn card-action-btn--primary" onclick="event.stopPropagation();">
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
