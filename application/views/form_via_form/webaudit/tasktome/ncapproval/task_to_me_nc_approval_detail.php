<?php
//@kiran@25062024#ncapprovalweb 
$this->load->view("layout/header");
?>
<style>
    .view-detailbtn {
        background-color: black;
        color: white;
    }

    .dynamic-buttons>a {
        margin-right: 10px;
    }
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title" style="width: 100%;">
                    <?php
                    //@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
                    // Get the previous URL from the cookie
                    $backUrl = get_ttm_previous_url_cookie();
                    // Check if the cookie exists and set a default value if it doesn't
                    if (!$backUrl && !empty($approval_data)) {
                        $backUrl = site_url() . "admin/web/formviaform/tasktome/nc-approval-list?activebtn={$approval_data->activebtn}";
                    }
                    ?>
                    <h3 class="m-portlet__head-text">
                        NC Approve/Reject
                        <a href="<?= $backUrl; ?>" class="btn btn-secondary" style="background: #ccc;float:right;">BACK</a>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <div class="col-md-12">
                <form action="<?= site_url(); ?>admin/web/formviaform/tasktome/nc-approval-store" method="Post">
                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" />
                    <input type="hidden" name="fvf_main_audit_id" value="<?= $audit_id; ?>">
                    <div class="row">
                        <div class="col-md-12">
                            <div style="text-align: right;">
                                <?php
                                //@kiran@04062024 - detail screen as activity
                                $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $audit_id), "linked_mainaudit_id,fvf_main_audit_id")[0] ?? "";
                                $linked_mainaudit_id = $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $audit_id;
                                ?>
                                <a href="<?= site_url() ?>admin/web/formviaform/main/auditedform/list/detail/<?= $linked_mainaudit_id; ?>?is_screen=audit_approval" class="btn btn-dark float-right">View-details</a>
                            </div>
                            <div class="detailblock">
                                <p><strong>Section Name : </strong><?= $nc_detail ? $nc_detail->fvf_section_name : ''; ?></p>
                                <p><strong><?= $dynamicLabel->app_question ?> : </strong><?= $nc_detail ? $nc_detail->fvf_main_field_name : ''; ?></p>
                                <p><strong><?= $dynamicLabel->app_answer ?> : </strong><?= $nc_detail ? $nc_detail->answer : ''; ?></p>
                                <?php if (!empty($nc_detail->answer_remark)) : ?>
                                    <p><strong>Remark : </strong><?= $nc_detail ? $nc_detail->answer_remark : ''; ?></p>
                                <?php endif; ?>
                                <?php if (!empty($nc_detail->task_remark)) : ?>
                                    <p><strong>Task Remark : </strong><?=  $nc_detai ? $nc_detail->task_remark : ''; ?></p>
                                <?php endif; ?>
                                <?php if (!empty($nc_detail->task_status_name)) : ?>
                                    <p><strong>Task Status : </strong><?=  $nc_detail ? $nc_detail->task_status_name : ''; ?></p>
                                <?php endif; ?>

                                <?php if (!empty($nc_detail->task_responsibility_name)) : ?>
                                    <p><strong>Task Responsibility : </strong><?= $nc_detail ?  $nc_detail->task_responsibility_name : ''; ?></p>
                                <?php endif; ?>

                                <?php if (!empty($nc_detail->task_assigned_by)) : ?>
                                    <p><strong>Task Assigned By : </strong><?=  $nc_detail ? $nc_detail->task_assigned_by : ''; ?></p>
                                <?php endif; ?>

                                <?php if (!empty($nc_detail->task_target_date)) : ?>
                                    <p><strong>Task Target Date : </strong><?= $nc_detail ?  $nc_detail->task_target_date : ''; ?></p>
                                <?php endif; ?>
                                <?php
                                //@kiran@13062024 answer image show issue 
                                if ($nc_detail->answer_image_url) :
                                ?>
                                    <p>
                                        <strong>Answer Image : </strong><br>
                                        <?php
                                        $multi_ans = explode(',', $nc_detail->answer_image_url);
                                        foreach ($multi_ans as $img_url) :
                                        ?>
                                            <img style="cursor: pointer;" title="Click here to preview" onclick="showDetails('<?= $img_url; ?>')" src="<?= $img_url; ?>" width="100">
                                        <?php
                                        endforeach;
                                        ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($nc_detail->task_status == 2) : ?>
                                    <p><strong>Task Completion Date : </strong><?= $nc_detail->task_completion_date; ?></p>
                                    <?php if ($nc_detail->task_completion_image) : ?>
                                        <img title="Click here to preview" onclick="showDetails('<?= $nc_detail->task_completion_image; ?>')" style="border: 1px solid black; cursor: pointer;" src="<?= $nc_detail->task_completion_image; ?>" width="100" height="100">
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php if (!empty(get_object_vars($nc_detail->nc_approve_data))) : ?>
                                    <?php
                                    if ($nc_detail->nc_approve_data->nc_approve_status_name) {
                                    ?>
                                        <p class="mt-2"><strong>NC approve status : </strong><?= $nc_detail->nc_approve_data->nc_approve_status_name; ?></p>
                                    <?php
                                    }
                                    if ($nc_detail->nc_approve_data->nc_approver_remark) {
                                    ?>
                                        <p><strong>NC approval remark : </strong><?= $nc_detail->nc_approve_data->nc_approver_remark; ?></p>
                                    <?php
                                    }
                                    ?>
                                    <?php
                                    if ($nc_detail->nc_approve_data->nc_approved_by) {
                                    ?>
                                        <p><strong>NC approved by : </strong><?= $nc_detail->nc_approve_data->nc_approved_by; ?></p>
                                    <?php
                                    }
                                    ?>
                                <?php endif; ?>

                                <?php if ($nc_detail->is_nc_apr_btn) : ?>
                                    <hr>
                                    <form method="post" action="<?= site_url(); ?>admin/web/formviaform/main/task/nc-approve">
                                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
                                        <input type="hidden" name="fvf_main_ans_id" value="<?= $nc_detail->fvf_main_ans_id; ?>">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <label>NC Approval Remark</label>
                                                <textarea class="form-control" name="nc_approver_remark"></textarea>
                                            </div>
                                            <div class="col-md-4 mb-4 mt-4">
                                                <button type="Submit" name="nc_approve_status" class="btn btn-success" style="width:100%;" value="1">NC Approve</button>
                                            </div>
                                            <div class="col-md-4 mb-4 mt-4">
                                                <button type="Submit" name="nc_approve_status" class="btn btn-danger" style="width:100%;" value="2">NC Reject</button>
                                            </div>
                                            <div class="col-md-4 mb-4 mt-4">
                                                <button type="Submit" name="nc_approve_status" class="btn btn-warning" style="width:100%;" value="3">NC Return</button>
                                            </div>
                                        </div>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view("layout/footer"); ?>
<?php
$this->load->view("layout/image_preview");
?>