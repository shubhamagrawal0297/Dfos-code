<style>
    .ttm-nc-accordion-head-inner {
        display: flex;
        flex-direction: column;
        width: 100%;
    }
    .ttm-nc-card-header-band {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 16px;
        background: #F8FAFC;
        border-bottom: 1px solid #E9EAEC;
    }
    .ttm-nc-form-title-row {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        min-width: 0;
        margin: 0;
    }
    .ttm-nc-card-form-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #D1FAE5;
        color: #059669;
    }
    .ttm-nc-card-form-icon svg {
        width: 14px;
        height: 14px;
        display: block;
    }
    .ttm-nc-card-header-title {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
        line-height: 1.35;
    }
    .ttm-nc-card-preview {
        padding: 16px;
        background: #ffffff;
    }

    p {
        margin-bottom: 0.25rem;
    }

    .detailblock {
        margin-bottom: 15px;
        padding: 0px 15px 0px 15px;
    }
    .detailblock.ttm-nc-submit-panel {
        margin-bottom: 0;
        padding: 0 !important;
    }
    .ttm-nc-submit-panel .ttm-nc-submit-form {
        display: flex !important;
        flex-direction: column !important;
        width: 100%;
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .ttm-nc-submit-panel .ttm-nc-submit-panel__body {
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 24px !important;
        box-sizing: border-box;
        width: 100%;
    }
    .ttm-nc-submit-panel .ttm-nc-submit-panel__footer {
        display: flex !important;
        justify-content: flex-end;
        align-items: center;
        width: 100%;
        margin: 0;
        padding: 16px 24px !important;
        border-top: 1px solid #E9EAEC;
        background: #FAFBFC;
        box-sizing: border-box;
    }
    .ttm-nc-submit-panel .ttm-nc-form-field {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    .ttm-nc-submit-panel .ttm-nc-submit-btn {
        float: none !important;
        margin: 0 !important;
    }

    hr {
        padding-top: 0px;
        padding-bottom: 0px;
    }

    .detail-success {
        border-left: 8px solid #198754;
    }

    .detail-0 {
        border-left: 8px solid #f7bd02;
    }
    .detail-1 {
        border-left: 8px solid #f7bd02;
    }
    .detail-2 {
        border-left: 8px solid #598527;
    }
    .detail-3 {
        border-left: 8px solid #AEAEAE;
    }

    h4 {
        color: #000;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head {
        padding: 0.5rem 0.5rem;
        border-bottom: 1px solid #ebedf2;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode>i {
        font-size: 2rem;
        margin-right: 8px;
    }

    .m-accordion.m-accordion--bordered .m-accordion__item .m-accordion__item-body,
    .m-accordion.m-accordion--default .m-accordion__item .m-accordion__item-body {
        border-top: 0px solid #ebedf2;
    }

    .subFormBtn {
        text-align: left;
        margin-bottom: 10px;
    }

    .m-accordion .m-accordion__item .m-accordion__item-head.collapsed .m-accordion__item-mode>i:before {
        content: "\f113";
    }

    .m-accordion .m-accordion__item .m-accordion__item-head .m-accordion__item-mode>i:before {
        content: "\f110";
    }
</style>
<style>
    .edit_icon {
        float: right;
        cursor: pointer;
        font-size: 20px;
    }

    .ncBorder {
        padding: 10px;
        border: 4px solid red !important;
    }

    .ncBorderGreen {
        padding: 10px;
        border: 4px solid green !important;
    }
</style>
<div class="m-accordion m-accordion--default m-accordion--solid" id="m_accordion_nclist" role="tablist">
    <?php foreach ($nc_detail as $key => $value) : ?>
        <?php
        //@mitesh@23062026#NCPendingCardTone - UI-only tone class for matching header/content label colors by task status
        $ncCardToneClass = 'ttm-nc-card-tone-pending';
        if ((int) $value->task_status === 2) {
            $ncCardToneClass = 'ttm-nc-card-tone-completed';
        } elseif ((int) $value->task_status === 3) {
            $ncCardToneClass = 'ttm-nc-card-tone-hold';
        }
        if (isset($screen) && ($screen == 'question_list' || $screen == 'task_to_me')) {
        ?>
            <div class="m-accordion__item lineno-78 main_form_accordian detail-<?= (int) $value->task_status ?> <?= $ncCardToneClass ?>">
                <div class="m-accordion__item-head collapsed" role="tab" id="m_accordion_nclist_item_nc_tab_head" data-toggle="collapse" href="#m_accordion_nclist_item_nc_tab_body" aria-expanded="false">
                    <div class="ttm-nc-accordion-head-inner detail-<?=$value->task_status?> <?= $ncCardToneClass ?>">
                        <div class="ttm-nc-card-header-band">
                            <div class="ttm-nc-form-title-row">
                                <span class="card-field-icon ttm-nc-card-form-icon" aria-hidden="true">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                        <polyline points="14 2 14 8 20 8"></polyline>
                                        <line x1="16" y1="13" x2="8" y2="13"></line>
                                        <line x1="16" y1="17" x2="8" y2="17"></line>
                                    </svg>
                                </span>
                                <h4 class="ttm-nc-card-header-title"><?= $value->fvf_main_form_name; ?></h4>
                            </div>
                            <span class="m-accordion__item-mode">
                                <i class="la la-plus"></i>
                            </span>
                        </div>
                        <?php if (isset($screen) && $screen === 'task_to_me') { ?>
                        <div class="ttm-nc-card-preview">
                            <div class="activity-detail-nc-header-stack">
                                <?php ttm_nc_detail_render_header_field('Section Name', $value->fvf_section_name, 'section'); ?>
                                <?php ttm_nc_detail_render_header_field($dynamicLabel->app_question, $value->fvf_main_field_name, 'question'); ?>
                                <?php ttm_nc_detail_render_header_field($dynamicLabel->app_answer, $value->answer, 'answer'); ?>
                            </div>
                        </div>
                        <?php } else { ?>
                        <div class="ttm-nc-card-preview">
                            Section Name : <?= $value->fvf_section_name; ?><br>
                            <b><?= $dynamicLabel->app_question ?> <?= $value->fvf_main_field_name; ?></b>
                            <br>
                            <b><?= $dynamicLabel->app_answer ?></b> <?= $value->answer; ?>
                            <br>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="m-accordion__item-body collapse" id="m_accordion_nclist_item_nc_tab_body" role="tabpanel" aria-labelledby="m_accordion_nclist_item_nc_head" data-parent="#m_accordion_nclist">
                    <div class="row detailblock">
                        <!-- @maulik@22-07-2024 - commented due to duplicate div -->
                        <!-- <?php if (!empty($other_data->infra_object)): ?>
                    <div class="row col-md-12 ">
                        <?php foreach ($other_data->infra_object as $infraKey => $infraValue): ?>
                            <p class="col-md-6"><strong><?= $infraKey ?> : </strong><?= $infraValue; ?></p>
                        <?php endforeach; ?>
                    <div>
                    <hr/>
                <?php endif; ?> -->
                        <!-- end@maulik -->

                        <div class="row col-md-12">
                            <?php if (isset($screen) && $screen === 'task_to_me') { ?>
                            <div class="activity-detail-infra-grid col-md-12">
                                <?php if (!empty($other_data->infra_object)) : ?>
                                    <?php foreach ($other_data->infra_object as $infraKey => $infraValue) :
                                        ttm_nc_detail_render_field($infraKey, $infraValue);
                                    endforeach; ?>
                                <?php endif; ?>

                                <?php if ($value->answer_remark) :
                                    $remarkLabel = $value->answer_remark_label ? $value->answer_remark_label : 'Remark';
                                    ttm_nc_detail_render_field($remarkLabel, $value->answer_remark, ['icon' => 'remark']);
                                endif; ?>

                                <?php
                                ttm_nc_detail_render_field('Task Remark', $value->task_remark, ['icon' => 'remark']);
                                ttm_nc_detail_render_field('Task Status', $value->task_status_name, ['icon' => 'status']);
                                ttm_nc_detail_render_field('Task Responsibility', $value->task_responsibility_name, ['icon' => 'user']);
                                ttm_nc_detail_render_field('Task Assigned By', $value->task_assigned_by, ['icon' => 'user']);
                                ttm_nc_detail_render_field('Task Target Date', $value->task_target_date, ['icon' => 'calendar']);
                                ?>

                                <?php if ($value->answer_image_url) :
                                    ob_start();
                                    $multi_ans = explode(',', $value->answer_image_url);
                                    foreach ($multi_ans as $img_url) {
                                        echo '<img src="' . htmlspecialchars($img_url, ENT_QUOTES, 'UTF-8') . '" width="100" alt="">';
                                    }
                                    ttm_nc_detail_render_field('Answer Image', ob_get_clean(), ['icon' => 'image', 'allow_html' => true, 'images' => true, 'full_width' => true]);
                                endif; ?>

                                <?php if ($value->task_status == 2) :
                                    ttm_nc_detail_render_field('Task Completion Date', $value->task_completion_date, ['icon' => 'calendar']);
                                    if ($value->task_completion_image) :
                                        ob_start();
                                ?>
                                        <a class="pt-2" href="<?= $value->task_completion_image; ?>" target="_blank" rel="noopener noreferrer">
                                            <img style="border: 1px solid #E9EAEC;margin-top:8px;border-radius:6px" src="<?= $value->task_completion_image; ?>" width="100" height="100" alt="">
                                        </a>
                                <?php
                                        ttm_nc_detail_render_field('Task Completion Image', ob_get_clean(), ['icon' => 'image', 'allow_html' => true, 'images' => true, 'full_width' => true]);
                                    endif;
                                endif; ?>

                                <?php if (!empty(get_object_vars($value->nc_approve_data))) :
                                    ttm_nc_detail_render_field('NC approval status', $value->nc_approve_data->nc_approve_status_name, ['icon' => 'status']);
                                    ttm_nc_detail_render_field('NC approval remark', $value->nc_approve_data->nc_approver_remark, ['icon' => 'remark']);
                                    ttm_nc_detail_render_field('NC approved/rejected by', $value->nc_approve_data->nc_approved_by, ['icon' => 'user']);
                                endif; ?>

                                <?php if ($value->ncform_obj->is_nc_detail_btn && $value->ncform_obj->is_allow_multiple_audit) :
                                    ttm_nc_detail_render_field('Closure Form Name', $value->ncform_obj->nc_form_name, ['icon' => 'document']);
                                    ttm_nc_detail_render_field('Total Submission', $value->ncform_obj->total_audit, ['icon' => 'default']);
                                endif; ?>
                            </div>
                            <?php } else { ?>

                            <?php if (!empty($other_data->infra_object)): ?>
                                <?php foreach ($other_data->infra_object as $infraKey => $infraValue): ?>
                                    <p class="col-md-6"><strong><?= $infraKey ?> : </strong><?= $infraValue; ?></p>
                                <?php endforeach; ?>
                                <hr />
                            <?php endif; ?>

                            <?php if ($value->answer_remark) : ?>
                                <p class="col-md-6"><strong><?=$value->answer_remark_label ? $value->answer_remark_label : 'Remark :';?> </strong><?= $value->answer_remark; ?></p>
                                <br>
                            <?php endif; ?>

                            <?php if ($value->task_remark) : ?>
                                <p class="col-md-6"><strong>Task Remark : </strong><?= $value->task_remark; ?></p>
                                <br>
                            <?php endif; ?>
                            <?php if ($value->task_status_name) : ?>
                                <p class="col-md-6"><strong>Task Status : </strong><?= $value->task_status_name; ?></p>  
                                <br>
                            <?php endif; ?>
                            <?php if ($value->task_status == 1 && $value->rejection_remark) : ?>
                                <p class="col-md-6">
                                    <strong>Rejection Remark : </strong><?= $value->rejection_remark; ?>
                                </p>  
                                <br>
                            <?php endif; ?>

                            <?php if ($value->task_responsibility_name) : ?>
                                <p class="col-md-6"><strong>Task Responsibility : </strong><?= $value->task_responsibility_name; ?></p>
                                <br>
                            <?php endif; ?>

                            <?php if ($value->task_assigned_by) : ?>
                                <p class="col-md-6"><strong>Task Assigned By : </strong><?= $value->task_assigned_by; ?></p>
                                <br>
                            <?php endif; ?>

                            <?php 
                            if ($value->task_target_date) : ?>
                                <p class="col-md-6"><strong>Task Target Date : </strong><?= $value->task_target_date; ?></p>
                                <br>
                            <?php endif; ?>
                            <?php if ($value->answer_image_url) : ?>
                                <p class="col-md-6">
                                    <strong>Answer Image : </strong><br>
                                    <?php
                                    $multi_ans = explode(',', $value->answer_image_url);
                                    foreach ($multi_ans as $img_url) :
                                    ?>
                                        <img src="<?= $img_url; ?>" width="100">
                                    <?php
                                    endforeach;
                                    ?>
                                </p>
                                <br>
                            <?php endif; ?>

                            <?php if ($value->task_status == 2) : ?>
                                <p class="col-md-6"><strong>Task Completion Date : </strong><?= $value->task_completion_date; ?>
                                    <br>
                                </p>

                                <?php if ($value->task_completion_image) { ?>
                                    <p class="col-md-12"><strong>Task Completion Image : </strong><br>
                                        <a class="pt-2" href="<?= $value->task_completion_image; ?>" target="_blank" rel="noopener noreferrer">
                                            <img style="border: 1px solid black;margin-top:8px" src="<?= $value->task_completion_image; ?>" width="100" height="100">
                                        </a>
                                        <br>
                                    </p>
                            <?php
                                }
                            endif;
                            ?>

                            <?php if (!empty(get_object_vars($value->nc_approve_data))) : ?>
                                <br>
                                <p class="mt-2 col-md-6"><strong>NC approval status : </strong><?= $value->nc_approve_data->nc_approve_status_name; ?></p><br>
                                <p class="col-md-6"><strong>NC approval remark : </strong><?= $value->nc_approve_data->nc_approver_remark; ?></p><br>
                                <p class="col-md-6"><strong>NC approved/rejected by : </strong><?= $value->nc_approve_data->nc_approved_by; ?></p><br>
                            <?php endif; ?>

                            <?php if ($value->ncform_obj->is_nc_detail_btn) : ?>
                                <?php if ($value->ncform_obj->is_allow_multiple_audit) : ?>
                                    <div class="col-md-12 pl-0 ml-0">
                                        <br>
                                        <p class="col-md-6"><strong>Closure Form Name : </strong><?= $value->ncform_obj->nc_form_name; ?></p>
                                        <p class="col-md-6"><strong>Total Submission : </strong><?= $value->ncform_obj->total_audit; ?></p>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                            <?php } ?>

                            <?php if ($value->is_task_release_btn) : ?>
                                <div class="col-md-12">
                                    <form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/release">
                                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
                                        <div class="row col-md-12 mb-4 mt-4">
                                            <button type="Submit" name="btn_release" class="btn btn-primary col-md-4">NC Release</button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php
                            //@kiran@28062024 - Hide NC accept flow in case of closure form assigned
                            if ($value->is_task_accept_btn && !$value->ncform_obj) :
                            ?>
                                <div class="col-md-12">
                                    <form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/accept" enctype="multipart/form-data">
                                        <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                                        <input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
                                        <input type="hidden" name="audit_id" value="<?= $other_data->fvf_main_audit_id; ?>">
                                        <input type="hidden" name="form_type" value="main_form">
                                        <div class="row col-md-12 mb-4 mt-4">
                                            <button type="Submit" name="btn_accept" class="btn btn-primary col-md-7">Accept</button>
                                        </div>
                                    </form>
                                </div>
                            <?php endif; ?>

                            <?php if ($value->ncform_obj->is_nc_form_btn && $screen != 'task_to_me' && false) :
                                set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);
                            ?>
                                <hr>
                                <div class="col-md-12 mb-4 mt-4 pl-0 pr-0">
                                    <a href="<?= site_url(); ?>admin/web/formviaform/main/formfields/<?= $value->ncform_obj->nc_form_id; ?>?nc_id=<?= $value->ncform_obj->nc_id; ?>&redirect=tasktome_nc&backbtn=<?= base64_encode(current_url() . '?' . $_SERVER['QUERY_STRING']) ?>" class="btn btn-primary col-md-12"><?= $value->ncform_obj->nc_form_name; ?></a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
</div>
<?php
        }

        if (isset($url_nc_audit_id) && $url_nc_audit_id) {
            //@mitesh@26042024-get all closureform audit id from nc id (Get it from URL query string)
            //$result = $query = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) AS audit_ids FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND nc_audit_id = ".$url_nc_audit_id);
            //@kiran@27062024
            // $result = $query = $this->db->query("SELECT GROUP_CONCAT(fvf_main_audit_id) AS audit_ids,fvf_main_form_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND nc_id = ".$url_nc_audit_id);
            // if($result)
            // {
            //     $closureAuditIds = $result->row();
            //     if($closureAuditIds)
            //     {
            //         foreach($closureAuditIds as $cAuditId)
            //         {
            //             $url = site_url() . "api/v3/formviaform/audit-detail-forms/".$cAuditId."?user_id=" . $user_id ."&module_id=".$module_id."&screen_name=question_list";
            //             $main_form = $this->Sitefunction->callAPIv5("GET", $url, "", $authorization);

            //             $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/".$cAuditId."?user_id=" . $user_id ."&module_id=".$module_id ."&fvf_main_form_id=" . $cAuditId->fvf_main_form_id ."&filter_status=2";
            //             $data = $this->Sitefunction->callAPI("GET", $url, "", $authorization);

            //             $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details",[
            //                 'main_form'=>$main_form->main_form,
            //                 'secondary_forms'=>$data->forms,
            //                 'dynamic_labels'=>$dynamic_labels
            //             ]);
            //         }
            //     }
            // }

            /*
            ** Code commented by @mitesh@19092024 - As there is new api developed which is called below
            **
            //@kiran@30072024#ncsecondaryclosure
            $ncAuditsQ = $this->db->query("SELECT fvf_main_audit_id,fvf_main_form_id,module_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND nc_id = " . $url_nc_audit_id);
            if ($ncAuditsQ->num_rows() > 0):
                $ncAuditsData = $ncAuditsQ->result();
                foreach ($ncAuditsData as $ncAudit):

                    $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/" . $ncAudit->fvf_main_audit_id . "?user_id=" . $user_id . "&module_id=" . $ncAudit->module_id . "&screen_name=question_list";
                    $main_form = $this->Sitefunction->callAPIv5("GET", $url, "", $authorization);

                    $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/" . $ncAudit->fvf_main_audit_id . "?user_id=" . $user_id . "&module_id=" . $ncAudit->module_id . "&fvf_main_form_id=" . $ncAudit->fvf_main_form_id . "&filter_status=2";
                    $secondaryData = $this->Sitefunction->callAPI("GET", $url, "", $authorization);

                    $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/" . $ncAudit->fvf_main_audit_id . "?user_id=" . $user_id . "&module_id=" . $ncAudit->module_id . "&fvf_main_form_id=" . $ncAudit->fvf_main_form_id . "&filter_status=1";
                    $secondaryFormPending = $this->Sitefunction->callAPI("GET", $url, "", $authorization);

                    $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
                        'main_form' => $main_form->main_form,
                        'secondary_forms' => $secondaryData->forms,
                        'dynamic_labels' => $dynamic_labels,
                        'page_screen' => 'ncclosure_secondary'
                    ]);

                    //Pending forms
                    if ($secondaryFormPending && $secondaryFormPending->forms) :
                        foreach ($secondaryFormPending->forms as $pendingform) :
                            if ($pendingform->secondary_audit_status == '1') :

                                set_audit_previous_url_cookie(current_url() . '?' . $_SERVER['QUERY_STRING']);

                                $current_url = base_url(uri_string()) . '?' . $_SERVER['QUERY_STRING'];
                                $url_pending = site_url() . "admin/web/formviaform/main/formfields/" . $pendingform->fvf_main_form_id . "?linked_mainaudit_id=" . $pendingform->linked_mainaudit_id . "&redirect=ncclosure_secondary";
                                if ($pendingform->is_section_wise_audit) {
                                    if ($pendingform->is_section_show) {
                                        $url_pending = site_url() . "admin/web/formviaform/main/section/" . $pendingform->fvf_main_form_id . "?linked_mainaudit_id=" . $pendingform->linked_mainaudit_id . "&redirect=ncclosure_secondary";
                                    }
                                    if ($pendingform->fvf_section_id && !$pendingform->is_section_show) {
                                        $url_pending .= "&fvf_section_id=" . $pendingform->fvf_section_id;
                                    }
                                }
?>
                    <a class="btn btn-primary <?= ($pendingform->is_allow_multiple_audit) ? 'col-md-12' : 'col-md-12' ?> subFormBtn" style="background: yellow !important;margin-bottom:10px;color:black;text-decoration: none;" href="<?= $url_pending; ?>"><?= $pendingform->fvf_main_form_name; ?></a>
<?php
                            endif;
                        endforeach;
                    endif;

                endforeach;
            endif;
            //end@kiran@30072024#ncsecondaryclosure
            **
            */

            #NewAPICall - @mitesh@19092024
            if ($nc_detail && isset($nc_detail[0])) {
                $fvf_main_form_id = $nc_detail[0]->fvf_main_form_id;
                $ncFormObject = $nc_detail[0]->ncform_obj;
                $url = site_url() . "api/v4/formviaform/task-to-me/nc-closure-secondary-forms/$url_nc_audit_id?nc_id=$url_nc_audit_id&user_id=$user_id&screen_name=nc_closure";
                $ncAuditsData = $this->Sitefunction->callAPI("GET", $url, "", $authorization);
                $plusSignDisplayedMF = [];
                $showPlusSignForMF = true;
                foreach ($ncAuditsData as $ncAudit) {
                    if (!in_array($ncAudit->main_form->fvf_main_form_id, $plusSignDisplayedMF)) { #in_array if starts
                        $plusSignDisplayedMF[] = $ncAudit->main_form->fvf_main_form_id;
                        $showPlusSignForMF = true;
                    } else {
                        $showPlusSignForMF = false;
                    }
                    $this->load->view("form_via_form/webaudit/activity/audit_activity_main_form_details", [
                        'main_form' => $ncAudit->main_form,
                        'secondary_forms' => $ncAudit->secondary_forms,
                        'dynamic_labels' => $dynamic_labels,
                        'page_screen' => 'ncclosure_secondary',
                        'ncFormObject' => $ncFormObject, //@mitesh@11122024 - To show plus icon in front of colsureform in case of multiple allow
                        'showPlusSignForMF' => $showPlusSignForMF, //@mitesh@11122024 - To show plus icon in front of colsureform in case of multiple allow
                        'showExpandIcon' => false //@bhavesh@31122025 - To hide expand icon
                    ]);
                }
            }
            #../NewAPICall - @mitesh@19092024
        }

        if (
            isset($screen) && $screen == 'task_to_me'
            && ($value->is_task_release_btn || $value->is_task_accept_btn || $value->is_task_submit)
        ) {
            //@mitesh@25062024-Old view that to be shown on click of completed nc card
?>
    <div class="detailblock ttm-nc-submit-panel detail-<?= $value->task_status ?> <?= $ncCardToneClass ?>">

        <?php if ($value->is_task_release_btn) : ?>
            <form class="ttm-nc-submit-panel__form" method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/release">
                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />
                <input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
                <div class="ttm-nc-submit-panel__footer">
                    <button type="Submit" name="btn_release" class="btn btn-primary">NC Release</button>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($value->is_task_accept_btn) : ?>
            <form class="ttm-nc-submit-panel__form" method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/accept" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

                <input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
                <input type="hidden" name="audit_id" value="<?= $other_data->fvf_main_audit_id; ?>">
                <input type="hidden" name="form_type" value="main_form">
                <div class="ttm-nc-submit-panel__footer">
                    <button type="Submit" name="btn_accept" class="btn btn-primary">Accept</button>
                </div>
            </form>
        <?php endif; ?>

        <?php if ($value->is_task_submit) : ?>
            <form class="ttm-nc-submit-panel__form ttm-nc-submit-form" method="post" action="<?= site_url(); ?>admin/web/formviaform/task/insert" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= $this->security->get_csrf_hash(); ?>" />

                <input type="hidden" name="id" value="<?= $value->fvf_main_ans_id; ?>">
                <input type="hidden" name="audit_id" value="<?= $other_data->fvf_main_audit_id; ?>">
                <input type="hidden" name="form_type" value="main_form">
                <div class="ttm-nc-submit-panel__body">
                    <div class="ttm-nc-form-field">
                        <label for="ttm_nc_task_completion_image_<?= (int) $value->fvf_main_ans_id ?>">Task Completion Image</label>
                        <input id="ttm_nc_task_completion_image_<?= (int) $value->fvf_main_ans_id ?>" type="file" accept="image/*" name="task_completion_image" class="form-control" onchange="readImageUpload(this);" <?= $value->is_task_completion_image_required ? "required" : ""; ?>>
                        <img id="imagepreview" src="" alt="" />
                    </div>
                    <div class="ttm-nc-form-field">
                        <label for="ttm_nc_task_remark_<?= (int) $value->fvf_main_ans_id ?>">Task Remark</label>
                        <input id="ttm_nc_task_remark_<?= (int) $value->fvf_main_ans_id ?>" type="text" name="task_remark" class="form-control" <?= $value->is_countermeasure_required ? "required" : ""; ?>>
                    </div>
                    <div class="ttm-nc-form-field">
                        <label for="ttm_nc_task_completion_date_<?= (int) $value->fvf_main_ans_id ?>">Task Completion Date</label>
                        <input id="ttm_nc_task_completion_date_<?= (int) $value->fvf_main_ans_id ?>" autocomplete="off" type="text" class="form-control m_datepicker_completiondate" name="task_completion_date" required="" <?= $value->is_dynamic_completion_date ? "value='" . date('Y-m-d') . "'" : ''; ?>>
                    </div>
                </div>
                <div class="ttm-nc-submit-panel__footer">
                    <button type="Submit" class="btn btn-success ttm-nc-submit-btn">Submit</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
<?php
        }
?>
<?php endforeach; ?>