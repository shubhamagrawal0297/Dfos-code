<?php
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header"); ?>
<style>
.tab_btncolor_green {
    background: green !important;
    border: 2px solid green;
    color: white !important;
    font-size: 15px;
}

.nav-item>.active {
    border: 2px solid black;
    background: none;
}

.tab_btncolor_yellow {
    background: yellow !important;
    border: 2px solid yellow;
    color: black !important;
    font-size: 15px;
}

.tab_btncolor_red {
    background: red !important;
    border: 2px solid red;
    color: black !important;
    font-size: 15px;
}

.detailblock {
    padding: 10px;
    box-shadow: 0px 1px 7px -1px black;
    margin-bottom: 15px;
}

.detailblock>p {
    margin-bottom: 0.5rem;
    font-size: 15px;
}

.subFormBtn {
    border: 0;
    padding: 15px;
    margin-bottom: 10px;
    font-size: 15px;
    text-align: left;
}
</style>
<div class="m-content">
    <div class="m-portlet m-portlet--mobile">
        <div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <!-- <a href="<?= $_SERVER['HTTP_REFERER'] ?>" class="btn btn-secondary"
                            style="background: #ccc">BACK</a>&nbsp; &nbsp;&nbsp; &nbsp; -->
                        <a href="<?= site_url() ?>admin/web/formviaform/main/auditedforms/approval/list"
                            class="btn btn-secondary" style="background: #ccc">BACK</a>&nbsp;
                        &nbsp;&nbsp; &nbsp;
                        <strong>Audited By</strong> : <?= $other_data->audited_by; ?> &nbsp; | &nbsp;
                        <strong>Date</strong> : <?= date("d M, Y h:i A", strtotime($other_data->audited_date)); ?>
                    </h3>
                </div>
            </div>
        </div>
        <div class="m-portlet__body">
            <ul class="nav nav-pills nav-fill" role="tablist">
                <li class="nav-item">
                    <a class="nav-link <?= $other_data->audit_status_name == 'Submitted' ? 'tab_btncolor_green' : ''; ?>"
                        data-toggle="tab" href="#audit_detailtab">
                        Audit Details
                    </a>
                </li>
                <?php if ($other_data->is_approve_tab) : ?>
                <li class="nav-item">
                    <a class="nav-link active <?= $audit_data->approve_detail->approve_status == 'Approved' ? 'tab_btncolor_green' : ($audit_data->approve_detail->approve_status == 'Rejected' ? 'tab_btncolor_red' : 'tab_btncolor_yellow'); ?>"
                        data-toggle="tab" href="#audit_approvaldetailtab">
                        Approval Details
                    </a>
                </li>
                <?php endif; ?>
            </ul>
            <div class="tab-content">
                <div class="tab-pane" id="audit_detailtab" role="tabpanel">
                    <div class="auditdata">
                        <div class="detailblock">
                            <label><strong>Infra Data</strong></label>
                            <?php if ($audit_data->infra_data->site_name) : ?>
                            <p><strong><?= $audit_data->infra_data->site_label; ?> : </strong>
                                <?= $audit_data->infra_data->site_name; ?></p>
                            <?php endif; ?>
                            <?php if ($audit_data->infra_data->plant_name) : ?>
                            <p><strong><?= $audit_data->infra_data->plant_label; ?> : </strong>
                                <?= $audit_data->infra_data->plant_name; ?></p>
                            <?php endif; ?>
                            <?php if ($audit_data->infra_data->area_name) : ?>
                            <p><strong><?= $audit_data->infra_data->area_label; ?> : </strong>
                                <?= $audit_data->infra_data->area_name; ?></p>
                            <?php endif; ?>
                            <?php if ($audit_data->infra_data->resource_name) : ?>
                            <p><strong><?= $audit_data->infra_data->resource_question; ?> : </strong>
                                <?= $audit_data->infra_data->resource_name; ?></p>
                            <?php endif; ?>
                            <?php if ($audit_data->infra_data->subresource_name) : ?>
                            <p><strong><?= $audit_data->infra_data->subresource_question; ?> : </strong>
                                <?= $audit_data->infra_data->subresource_name; ?></p>
                            <?php endif; ?>
                            <?php if ($audit_data->infra_data->proxy_date) : ?>
                            <p><strong><?= $audit_data->infra_data->proxydate_question; ?> : </strong>
                                <?= $audit_data->infra_data->proxy_date; ?></p>
                            <?php endif; ?>
                        </div>
                        <?php foreach ($audit_data->audit_detail as $key => $value) : ?>
                        <div class="detailblock">
                            <p><strong>Section : </strong><?= $value->fvf_section_name; ?></p>
                            <p><strong>Question : </strong><?= $value->fvf_main_field_name; ?></p>
                            <?php if ($value->fvf_main_field_type == "Attachment") : ?>
                            <p><strong>Ans : </strong><a href="<?= $value->answer; ?>"
                                    target="_blank" rel="noopener noreferrer"><?= $value->answer; ?></a></p>
                            <?php elseif ($value->fvf_main_field_type == 'MultipleImage' && $value->answer) : ?>
                            <?php
									$multi_ans = explode(',', $value->answer);
									foreach ($multi_ans as $img_url) :
									?>
                            <img src="<?= $img_url; ?>" width="100">
                            <?php
									endforeach;
									?>
                            <?php else : ?>
                            <p><strong>Ans : </strong><?= $value->answer; ?></p>
                            <?php endif; ?>
                            <p><strong>Remark : </strong><?= $value->answer_remark; ?></p>

                            <?php if ($value->answer_image) : ?>
                            <p>
                                <strong>Answer Image : </strong><br>
                                <img src="<?= $value->answer_image; ?>" width="100" height="50">
                            </p>
                            <?php endif; ?>

                            <?php if ($value->option_audit) : ?>
                            <button class="btn btn-primary"
                                onclick="return viewoptionaudit(this,'<?= $value->fvf_main_ans_id; ?>')">View</button>
                            <div id="optionaudit<?= $value->fvf_main_ans_id; ?>" style="display: none;">
                                <?php
										foreach ($value->option_audit as $key_opa => $value_opa) :
										?>
                                <div class="detailblock mt-3">
                                    <p><strong>Question : </strong><?= $value_opa->opt_question_name; ?></p>
                                    <p><strong>Ans : </strong><?= $value_opa->fvf_main_op_quest_answer; ?></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if ($other_data->is_approve_tab) : ?>
                <div class="tab-pane active" id="audit_approvaldetailtab" role="tabpanel">
                    <div class="approvaldata">
                        <?php
							if ($audit_data->approval_history) :
								foreach ($audit_data->approval_history as $apr_detail) :
							?>
                        <div class="detailblock">
                            <p><strong>Status : </strong><?= $apr_detail->approve_status_name; ?></p>
                            <p><strong>Approval Date :
                                </strong><?= $apr_detail->approve_date != '0000-00-00 00:00:00' ? $apr_detail->approve_date : ""; ?>
                            </p>
                            <p><strong>Approver Name : </strong><?= $apr_detail->approver_name; ?></p>
                            <p><strong>Approver Remark : </strong><?= $apr_detail->approver_remark; ?></p>
                        </div>
                        <?php
								endforeach;
							else :
								?>
                        <div class="detailblock">
                            <p><strong>Status : </strong><?= $audit_data->approve_detail->approve_status; ?></p>
                            <p><strong>Approval Date :
                                </strong><?= $audit_data->approve_detail->approve_date != '0000-00-00 00:00:00' ? $audit_data->approve_detail->approve_date : ""; ?>
                            </p>
                            <p><strong>Approver Name : </strong><?= $audit_data->approve_detail->approver_name; ?></p>
                            <p><strong>Approver Remark : </strong><?= $audit_data->approve_detail->approver_remark; ?>
                            </p>
                        </div>
                        <?php endif; ?>

                        <?php if ($audit_data->approve_detail->is_apr_rjc_btn) : ?>
                        <div class="detailblock">
                            <div>
                                <form class="m-form m-form--fit m-form--label-align-right" method="post"
                                    action="<?= site_url(); ?>admin/web/formviaform/main/auditedform/approval/store">

                                    <input type="hidden" name="csrf_token"
                                        value="<?= $this->security->get_csrf_hash(); ?>" />

                                    <input type="hidden" name="fvf_main_audit_id" value="<?= $fvf_main_audit_id; ?>">

                                    <div class="col-md-12" style="margin-top: 20px;">
                                        <label>Remark</label>
                                        <textarea class="form-control" name="approver_remark"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <div class="mt-3">
                                            <button type="Submit" name="btn_approve" value="btn_approve"
                                                class="btn btn-success buttons_apporval" style="background: green;">
                                                Approve
                                            </button>
                                            <button type="Submit" name="btn_reject" value="btn_reject"
                                                class="btn btn-danger buttons_apporval" style="background: red;">
                                                Reject
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view("layout/footer"); ?>

<script type="text/javascript">
$('.DynamicSelect').select2({
    placeholder: "--- Select Value ---"
});
$(document).on('focus', '.m_datepicker_completiondate', function() {
    $(this).datepicker({
        todayHighlight: true,
        format: 'yyyy-mm-dd',
        autoclose: true
    })
});
</script>
<script type="text/javascript">
$('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
    /*$('#sample_1').dataTable({
	        order: [],
	    });
	    $('#sample_2').dataTable({
	        order: [],
	    });*/
});
</script>
<script type="text/javascript">
function viewoptionaudit(thiselement, id) {
    $("#optionaudit" + id).toggle();
}
</script>