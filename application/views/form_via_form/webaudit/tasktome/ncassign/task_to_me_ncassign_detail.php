<!-- //@kiran@09092025#ncassigntab_itc -->
<?php $this->load->view("layout/header"); ?>
<style>
	.view-detailbtn {
		background-color: black;
		color: white;
	}
	.dynamic-buttons>a {
		margin-right: 10px;
	}
    .apr-detail-btn > i{
        cursor: pointer;
        margin-left: 10px;
        color:black;
        font-size: 15px;
    }
    .Approved{
        background: #28A745;
        color:white;
    }
    .Rejected{
        background: #9B2929;
        color:white;
    }
    .Pending{
        background: #FFC107;
        color:black;
    }
    /* Increase question column width */
    #sample_1 thead th:nth-child(2),
    #sample_1 tbody td:nth-child(2) {
        width: 400px !important; /* Adjust width as needed */
        min-width: 400px !important;
        max-width: 400px !important;
        word-wrap: break-word;
        white-space: normal !important;
    }
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<?php
					//@mitesh-14062024-Tasktome filter and and on click of card redirect it to applied filter when click on back button
					// Get the previous URL from the cookie
					$backUrl = get_ttm_previous_url_cookie();
					// Check if the cookie exists and set a default value if it doesn't
					if (!$backUrl) {
						$backUrl = site_url() . "admin/web/formviaform/approval/audit-list?activebtn={$approval_data->activebtn}";
						if ($screen == 'ttm') {
							$backUrl = site_url() . "admin/web/formviaform/tasktome/approval/audit-list";
						}
					}
                    if($_GET['backUrl']){
                        $backUrl = $_GET['backUrl'];
                    }
					?>
					<h3 class="m-portlet__head-text">
						<a href="<?= $backUrl; ?>" class="btn btn-secondary" style="background: #ccc">BACK</a>
                        <span class="ml-2">NC assign detail #<?= $audit_id ?></span>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<div class="">
				<div class="row">
                    <div class="col-md-12 mb-2">
                        <?php $this->load->view("layout/flash_messages"); ?>
                        <div class="col-md-12 mb-3 row">
                            <strong>Obtained Percentage : <?=$obtained_score_percentage ?? 0;?> % </strong>
                        </div>
                        <!-- //@kiran@01102025 -->
                        <div class="col-md-12 mb-3 row">
                            <strong>Note: </strong> <span class="ml-2">Assign NC is mandatory for the checkpoints with an obtained score of less than max score.</span>
                        </div>
                        <!-- end -->
                        <table class="table table-responsive table-bordered" id="sample_1">
                            <thead>
                                <tr>
                                    <th>Section</th>
                                    <th>Question</th>
                                    <th>Detail</th>
                                    <th>Max score</th>
                                    <th>Score Obtained</th>
                                    <th>Observation</th>
                                    <th>NC assign</th>
                                    <th>Action Remark</th>
                                    <th>Target Date</th>
                                    <!-- Closure form questions -->
                                    <?php foreach($closureform_questions as $cquestion):?>
                                        <th><?=$cquestion->fvf_main_field_name;?>
                                    <?php endforeach;?>
                                    <!-- end -->
                                    <th>NC status</th>
                                    <th width="100">Quality approval</th>
                                    <th width="100">Operation approval</th>
                                    <th width="100">Campus approval</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    function stripSpecialChars($string) {
                                        // allow only letters, numbers, space, . , -
                                        return preg_replace('/[^a-zA-Z0-9\s\.\,\-]/', '', $string);
                                    }
                                    foreach($answers as $answerData) :

                                        //@kiran@26092025 - NC approval JSON parse issue resolved
                                        if($answerData->ops_approval_data){
                                            $answerData->ops_approval_data->nc_approver_remark = stripSpecialChars($answerData->ops_approval_data->nc_approver_remark);
                                        }
                                        if($answerData->answer_remark){
                                            $answerData->answer_remark = stripSpecialChars($answerData->answer_remark);
                                        }
                                        if($answerData->fvf_main_field_name){
                                            $answerData->fvf_main_field_name = stripSpecialChars($answerData->fvf_main_field_name);
                                        }
                                        if($answerData->answer){
                                            $answerData->answer = stripSpecialChars($answerData->answer);
                                        }
                                        if($answerData->task_remark){
                                            $answerData->task_remark = stripSpecialChars($answerData->task_remark);
                                        }
                                        //end@kiran
                                        $answerJson = json_encode($answerData);
                                ?>
                                    <tr>
                                        <td><?= $answerData->fvf_section_name ?></td>
                                        <td>
                                            <?= $answerData->fvf_main_field_name ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-info view-detail-btn" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-auditid="<?=$answerData->fvf_main_audit_id;?>">View Detail</button>
                                        </td>
                                        <td><?= $answerData->fvf_max_question_number ?></td>
                                        <td><?= $answerData->answer; ?></td>
                                        <td><?= $answerData->answer_remark ?></td>
                                        <td>
                                            <?php if($answerData->is_ncassign_btn == 1):?>
                                                <button class="btn btn-sm btn-primary assignNCBtn" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-rel='<?=$answerJson;?>'>Assign NC</button>
                                            <?php else:?>
                                                <?=$answerData->task_responsibility_name;?>
                                            <?php endif;?>
                                        </td>
                                        <td><?=$answerData->task_remark;?></td>
                                        <td><?=$answerData->task_target_date !='0000-00-00' ? $answerData->task_target_date : '';?></td>
                                        <!-- Closure form answers -->
                                        <?php foreach($closureform_questions as $cquestion):?>
                                        <td>
                                            <?php 
                                            if(isset($answerData->closure_audit_ans) && !empty($answerData->closure_audit_ans)):
                                                echo isset($answerData->closure_audit_ans->{$cquestion->fvf_main_field_id}->answer) ? $answerData->closure_audit_ans->{$cquestion->fvf_main_field_id}->answer : '';
                                            endif;
                                            ?>
                                        </td>
                                        <?php endforeach;?>
                                        <!-- end -->
                                        <td> <?=$answerData->nc_status_name;?> </td>
                                        <td class="<?=$answerData->qps_apr_status_name;?>">
                                            <?php if($answerData->is_qps_apr_btn == 1):?>
                                                <button class="btn btn-sm btn-primary approveNCbtn" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-rel='<?=$answerJson;?>' data-type="qps_approval">Approve/Reject</button>
                                            <?php else:?>
                                                <?=$answerData->qps_apr_status_name;?>
                                                <?php if(isset($answerData->qps_approval_data) && $answerData->qps_approval_data):?>
                                                    <a class="apr-detail-btn" data-rel='<?=json_encode($answerData->qps_approval_data);?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                                <?php endif;?>
                                            <?php endif;?>
                                        </td>
                                        <td class="<?=$answerData->ops_apr_status_name;?>">
                                            <?php if($answerData->is_ops_apr_btn == 1):?>
                                                <button class="btn btn-sm btn-primary approveNCbtn" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-rel='<?=$answerJson;?>' data-type="ops_approval">Approve/Reject</button>
                                            <?php else:?>
                                                <?=$answerData->ops_apr_status_name;?>
                                                <?php if(isset($answerData->ops_approval_data) && $answerData->ops_approval_data):?>
                                                    <a class="apr-detail-btn" data-rel='<?=json_encode($answerData->ops_approval_data);?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                                <?php endif;?>
                                            <?php endif;?>
                                        </td>
                                        <td class="<?=$answerData->cps_apr_status_name;?>">
                                            <?=$answerData->cps_apr_status_name;?>
                                            <?php if(isset($answerData->cps_approval_data) && $answerData->cps_approval_data):?>
                                                <a class="apr-detail-btn" data-rel='<?=json_encode($answerData->cps_approval_data);?>' data-toggle="modal" data-target="#ncapprovaldetailmodel"><i class="fa fa-eye"></i></a>
                                            <?php endif;?>
                                            <?php if($answerData->is_cps_apr_btn == 1):?>
                                                <button class="btn btn-sm btn-primary approveNCbtn mt-2" type="button" rel="<?=$answerData->fvf_main_ans_id;?>" data-rel='<?=$answerJson;?>' data-factory='<?=json_encode($factoryAuditData);?>' data-type="cps_approval">Approve/Reject</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <script>
                            $(document).ready(function() {
                                $('.select2').select2();
                            });
                        </script>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="modalContainer">
    <!-- Modal content will be loaded here via AJAX -->
</div>
<!-- NC approval detail -->
<div class="modal fade" id="ncapprovaldetailmodel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 700px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ncapprovaldetailmodel">Approval Detail</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="approval-detail-data">
                    <!-- JS based -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->
<?php $this->load->view("layout/footer"); ?>
<?php $this->load->view("layout/DatatableJsCss"); ?>
<script>
    $(document).ready(function() {
        $('#sample_1').DataTable({
            "paging":   true,
            "ordering": false,
            //"info":     false
        });
    });
</script>
<script>
    // Assign NC button click handler
    $(".assignNCBtn").on('click', function(e) {
        
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        modalContainer.html('');

        let answer_id = $(this).attr('rel');
        let answerJsonData = $(this).attr('data-rel');

        if (!answer_id) {
            alert('Invalid answer ID.');
            return;
        }

        // API endpoint (keep ID in URL)
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/get_assign_nc_modal/' + answer_id;

        $.ajax({
            url: urlcall,
            type: 'POST',
            data: { answerJson: answerJsonData },  // send JSON as POST payload
            success: function(response) {
                
                $("body").append(response);

                // Show the modal
                $('#assignncmodal_' + answer_id).modal('show');

                // Remove modal when closed
                $('#assignncmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });


    // Approve NC button click handler
    $(".approveNCbtn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        // Clear any existing modal content
        modalContainer.html('');
        let answer_id = $(this).attr('rel');
        let apr_type = $(this).attr('data-type');
        let answerJsonData = $(this).attr('data-rel');
        let factoryauditdata = $(this).attr('data-factory');
        if(!answer_id) {
            alert('Invalid answer ID.');
            return;
        }
        // Assign NC button click handler
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/ncassign/get_appprove_nc_modal/' + answer_id;
        $.ajax({
            url: urlcall,
            type: 'POST',
            data: { answerJson: answerJsonData, factoryauditdata : factoryauditdata,  apr_type : apr_type},
            success: function(response) {
                $("body").append(response);
                // Show the modal
                $('#approvencmodal_' + answer_id).modal('show');
                // Remove the modal from the DOM when it's closed
                $('#approvencmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });

    //View-approval-detail
    $(".apr-detail-btn").on('click',function(e){
        e.preventDefault();
        let aprdata = $(this).attr('data-rel');
        if (aprdata) {
            let data = JSON.parse(aprdata);
            let html = '';
            html += `<div><b>Question :</b> ${data.fvf_main_field_name} </div>`;
            html += `<div><b>Approval status :</b> ${data.nc_approve_status_name} </div>`;
            html += `<div><b>Approved By :</b> ${data.nc_approved_by} </div>`;
            html += `<div><b>Remark :</b> ${data.nc_approver_remark} </div>`;
            html += `<div><b>Approved at :</b> ${data.approved_at} </div>`;
            $('.approval-detail-data').html(html);
        } else {
            $('.approval-detail-data').html('<div>No approval data available.</div>');
        }
    })

    //@kiran@29092025 - View detail button click handler
    $(".view-detail-btn").on('click', function(e) {
        e.preventDefault();
        let modalContainer = $('#modalContainer');
        // Clear any existing modal content
        modalContainer.html('');
        let answer_id = $(this).attr('rel');
        let fvf_main_audit_id = $(this).attr('data-auditid');
        if(!answer_id) {
            alert('Invalid answer ID.');
            return;
        }
        // Assign NC button click handler
        let urlcall = '<?= site_url() ?>admin/web/formviaform/tasktome/get_answerdetail_model/' + answer_id;
        $.ajax({
            url: urlcall,
            type: 'POST',
            data: {fvf_main_audit_id : fvf_main_audit_id},
            success: function(response) {
                $("body").append(response);
                // Show the modal
                $('#answerdetailmodal_' + answer_id).modal('show');
                // Remove the modal from the DOM when it's closed
                $('#answerdetailmodal_' + answer_id).on('hidden.bs.modal', function () {
                    $(this).remove();
                });
            },
            error: function() {
                alert('Failed to load the modal. Please try again.');
            }
        });
    });

</script>