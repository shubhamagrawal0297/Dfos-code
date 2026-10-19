<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
?>
<?php $this->load->view("layout/header");?>
<style>
	.tab_btncolor_green{
		background: green !important;
		border: 2px solid green;
		color:white !important;
		font-size: 15px;
	}
	.nav-item > .active{
		border: 2px solid black;
		background: none;
	}
	.tab_btncolor_yellow{
		background: yellow !important;
		border: 2px solid yellow;
		color:black !important;
		font-size: 15px;
	}
	.tab_btncolor_red{
		background: red !important;
		border: 2px solid red;
		color:black !important;
		font-size: 15px;
	}
	.detailblock{
		padding: 10px;
	    box-shadow: 0px 1px 7px -1px black;
	    margin-bottom: 15px;
	}

	.detailblocki{
		padding: 10px;
	    border: 4px solid red !important;
	    margin-bottom: 15px; 
	}
	.detailblock > p{
		margin-bottom: 0.5rem;
		font-size: 15px;
	}
	.subFormBtn{
		border: 0;
		padding: 15px;
		margin-bottom: 10px;
		font-size: 15px;
		text-align:left;
	}
	.audit_edit_btn{
		float: right;
		cursor: pointer;
		font-size: 20px;
	}
</style>
<div class="m-content">
	<div class="m-portlet m-portlet--mobile">
		<!-- <div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<strong>Audited By</strong> : <?=$other_data->audited_by;?> &nbsp; | &nbsp;
						<strong>Date</strong> : <?=date("d M, Y h:i A",strtotime($other_data->audited_date));?>
					</h3>
				</div>
			</div>
		</div> -->
		<div class="m-portlet__body">

			<ul class="nav nav-pills nav-fill" role="tablist">

				<li class="nav-item">
					<a class="nav-link active tab_btncolor_green'" data-toggle="tab" href="#audit_detailtab">
						Uploaded Data
					</a>
				</li>
			
			</ul>
			
			<div class="tab-content">
				<div class="tab-pane <?=$is_action_tab_selected ? '' : 'active';?>" id="audit_detailtab" role="tabpanel">
					<div class="auditdata">
						<?php foreach ($data as $key => $value) {

							if(strpos($key, 'tag') === false){
								continue;
							}
							$tag_id = str_replace('tag', '', $key);
							
							
							$tag_data  = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$tag_id);
						 ?>
						<div class="detailblock">
							
							<label><strong> <?=$tag_data->tag_type;?></strong></label>
							<p>Value: <?=$value;?></p>
							
						</div>
						<?php } ?>
						
					</div>
				</div>




				<?php 
				//$url  = site_url()."api/v2/formviaform/mainform/answer-data-view?user_id=".$this->user_id."&fvf_main_ans_id=".$fvf_main_ans_id;
                //$data['audit_data'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

               ?>
				<?php if($other_data->is_action_tab): ?>
				<div class="tab-pane <?=$is_action_tab_selected ? 'active' : '';?>" id="audit_taskdetailtab" role="tabpanel">
					<div class="taskdata">
						<?php foreach ($audit_data->task_detail as $key => $value): ?>

							   
               
							
							<div class="detailblock">
								<p><strong>Question : </strong><?=$value->question_name;?></p>
								<p><strong>Ans : </strong><?=$value->answer;?></p>
								<p><strong>Task Status : </strong><?=$value->task_status_name;?></p>
								<p><strong>Task Responsibility : </strong><?=$value->task_responsibility_name;?></p>
								<p><strong>Task Assigned By : </strong><?=$value->task_assigned_by;?></p>
								<p><strong>Task Target Date : </strong><?=$value->task_target_date;?></p>
								<?php if($value->task_status == 2): ?>
									<p><strong>Task Completion Date : </strong><?=$value->task_completion_date;?></p>
									<?php if($value->task_completion_image):?>
									<img style="border: 1px solid black;" src="<?=$value->task_completion_image;?>" width="100" height="100">
									<?php endif;?>
								<?php endif;?>

								<?php if($value->ncform_obj->is_nc_detail_btn):?>
									<a href="<?=site_url();?>admin/web/formviaform/main/auditedform/detail/<?=$value->ncform_obj->nc_audit_id;?>" target="_blank" rel="noopener" class="btn btn-primary">NC Audit Detail</a>
								<?php endif;?>

								<?php if($value->nc_approve_data):?>
									<p class="mt-2"><strong>NC approve status : </strong><?=$value->nc_approve_data->nc_approve_status_name;?></p>
									<p><strong>NC approval remark : </strong><?=$value->nc_approve_data->nc_approver_remark;?></p>
									<p><strong>NC approved by : </strong><?=$value->nc_approve_data->nc_approved_by;?></p>
								<?php endif;?>

								<?php if($value->is_task_release_btn):?>
									<form method="post" action="<?=site_url();?>admin/web/formviaform/main/task/release">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="id" value="<?=$value->fvf_main_ans_id;?>">
										<div class="col-md-12 mb-4 mt-4">
											<button type="Submit" name="btn_release" class="btn btn-primary col-md-4">NC Release</button>
										</div>
									</form>
								<?php endif;?>

								<?php if($value->is_task_accept_btn) : ?>
									<form method="post" action="<?=site_url();?>admin/web/formviaform/main/task/accept" enctype="multipart/form-data">

										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

										<input type="hidden" name="id" value="<?=$value->fvf_main_ans_id;?>">
										<input type="hidden" name="audit_id" value="<?=$other_data->fvf_main_audit_id;?>">
										<input type="hidden" name="form_type" value="main_form">
										<div class="col-md-12 mb-4 mt-4">
											<button type="Submit" name="btn_accept" class="btn btn-primary col-md-7">Accept</button>
										</div>
									</form>
								<?php endif;?>

								<?php if($value->is_task_submit) : ?>
								<hr>
								<form method="post" action="<?=site_url();?>admin/web/formviaform/task/insert" enctype="multipart/form-data">

									<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">

									<input type="hidden" name="id" value="<?=$value->fvf_main_ans_id;?>">
									<input type="hidden" name="audit_id" value="<?=$other_data->fvf_main_audit_id;?>">
									<input type="hidden" name="form_type" value="main_form">
									<div class="col-md-12">
										<div class="form-group m-form__group row">
											<label>Task Completion Image</label>
											<input type="file" accept="image/*" name="task_completion_image" class="form-control" onchange="readImageUpload(this);" <?=$value->is_task_completion_image_required ? "required" : "";?>>
											<img id="imagepreview" src="" alt="" />
										</div>
										<div class="form-group m-form__group row">
											<label>Task Remark</label>
											<input type="text" name="task_remark" class="form-control" <?=$value->is_countermeasure_required ? "required" : "";?>>
										</div>
										<div class="form-group m-form__group row">
											<label>Task Completion Date</label>
											<input type="text" class="form-control m_datepicker_completiondate" name="task_completion_date" required="" <?=$value->is_dynamic_completion_date ? "value='".date('Y-m-d')."'" : '';?> >
										</div>
										<button type="Submit" class="btn btn-success">
											Submit
										</button>
									</div>
								</form>
								<?php endif;?>

								<?php if($value->is_nc_apr_btn):?>
									<hr>
									<form method="post" action="<?=site_url();?>admin/web/formviaform/main/task/nc-approve">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="fvf_main_ans_id" value="<?=$value->fvf_main_ans_id;?>">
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
								<?php endif;?>

								<?php if($value->ncform_obj->is_nc_form_btn):
									set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
									?>
									<hr>
									<div class="col-md-12 mb-4 mt-4">
										<a href="<?=site_url();?>admin/web/formviaform/main/formfields/<?=$value->ncform_obj->nc_form_id;?>?nc_id=<?=$value->ncform_obj->nc_id;?>" class="btn btn-primary col-md-7"><?=$value->ncform_obj->nc_form_name;?></a>
									</div>
								<?php endif;?>

							</div>
						<?php endforeach;?>
					</div>
				</div>
				<?php endif;?>
				<?php if($other_data->is_approve_tab): ?>
				<div class="tab-pane <?=$is_approve_tab_selected ? 'active' : '';?>" id="audit_approvaldetailtab" role="tabpanel">
					<div class="approvaldata">
						<?php
							if($audit_data->approval_history):
								foreach($audit_data->approval_history as $apr_detail):
						?>
							<div class="detailblock">
								<p><strong>Status : </strong><?=$apr_detail->approve_status_name;?></p>
								<p><strong>Approval Date : </strong><?=$apr_detail->approve_date !='0000-00-00 00:00:00' ? $apr_detail->approve_date : "";?></p>
								<p><strong>Approver Name : </strong><?=$apr_detail->approver_name;?></p>
								<p><strong>Approver Remark : </strong><?=$apr_detail->approver_remark;?></p>
							</div>
						<?php 
								endforeach;
							else:
						?>
							<div class="detailblock">
								<p><strong>Status : </strong><?=$audit_data->approve_detail->approve_status;?></p>
								<p><strong>Approval Date : </strong><?=$audit_data->approve_detail->approve_date !='0000-00-00 00:00:00' ? $audit_data->approve_detail->approve_date : "";?></p>
								<p><strong>Approver Name : </strong><?=$audit_data->approve_detail->approver_name;?></p>
								<p><strong>Approver Remark : </strong><?=$audit_data->approve_detail->approver_remark;?></p>
							</div>
						<?php endif;?>

						<?php if($audit_data->approve_detail->is_apr_rjc_btn):?>
						<div class="detailblock">
							<div>
								<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/web/formviaform/main/auditedform/approval/store">

									<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
									
									<input type="hidden" name="fvf_main_audit_id" value="<?=$fvf_main_audit_id;?>">

									<div class="col-md-12" style="margin-top: 20px;">
										<label>Remark</label>
										<textarea class="form-control" name="approver_remark"></textarea>
									</div>

									<div class="col-12">
						                <div class="mt-3">
							                <button type="Submit" name="btn_approve" value="btn_approve" class="btn btn-success buttons_apporval" style="background: green;">
							                    Approve
							                </button>
							                <button type="Submit" name="btn_reject" value="btn_reject" class="btn btn-danger buttons_apporval" style="background: red;">
							                    Reject
							                </button>
						                </div>
						            </div>
					        	</form>
							</div>
						</div>
						<?php endif;?>
					</div>
				</div>
				<?php endif;?>
			</div>

			<?php if(!$other_data->is_onlyNcDetail):?>
			<div class="subformdata">
				<hr><h4 style="color:blue;">External Forms</h4>
				<div class="SubForms col-md-12">
					<?php
						foreach ($subformlist as $key => $value) {
					?>
						<?php if(!$value->is_auditable_form && $value->audit_status=='Pending'):?>
							<a class="btn btn-primary col-md-7 subFormBtn" style="background: grey !important;pointer-events:none;color:white;"><?=$value->fvf_sub_form_name;?></a>
						<?php endif;?>
						<?php if($value->audit_status=='Completed'):
							//$url_completed = site_url()."admin/web/formviaform/sub/auditedform/detail/".$fvf_main_audit_id."?fvf_sub_form_id=".$value->fvf_sub_form_id;
							$url_completed = site_url()."admin/web/formviaform/subform/audits/".$fvf_main_audit_id."/".$value->fvf_sub_form_id;
						?>
							<a href="<?=$url_completed;?>" class="btn btn-primary col-md-7 subFormBtn" style="background: green !important;color:white;">
								<p><strong><?=$value->fvf_sub_form_name;?></strong></p>
								<p><strong>Last Audited By : </strong> <?=$value->audited_by;?></p>
								<p><strong>Last Audit Date : </strong> <?=date("d M, Y h:i A",strtotime($value->audit_date_time));?></p>
							</a>
						<?php endif;?>

						<?php 
							$url_pending = site_url()."admin/web/formviaform/sub/formfields/".$value->fvf_sub_form_id."?fvf_main_audit_id=".$fvf_main_audit_id."&fvf_main_form_id=".$other_data->fvf_main_form_id;
							if($value->is_auditable_form && $value->audit_status == "Pending"):
						?>
							<a href="<?=$url_pending;?>" class="btn btn-primary col-md-7 subFormBtn" style="background: yellow !important;color:black;"><?=$value->fvf_sub_form_name;?></a>
						<?php endif;?>

						<?php if($value->is_allow_multiple_audit_new): ?>
							<a href="<?=$url_pending;?>"><i class="fa fa-plus-circle" style="font-size: 40px;margin: 15px;color: black;"></i>
						<?php endif;?>

					<?php } ?>
				</div>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<!-- Audit edit model -->
<div class="modal fade" id="auditEditModel" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="padding:10px;">
        <h5 class="modal-title">
          Audit Edit
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="line-height: 20px;">
          <span aria-hidden="true">
            &times;
          </span>
        </button>
      </div>
      <div class="modal-body">
      	<div class="audit_edit_view">
      	</div>
      </div>
    </div>
  </div>
</div>
<!-- Audit edit model -->

<?php $this->load->view("layout/footer");?>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
    $(document).on('focus', '.m_datepicker_completiondate',function(){
        $(this).datepicker({
            todayHighlight:true,
            format:'yyyy-mm-dd',
            autoclose:true
        })
    });
</script>
<script type="text/javascript">
	$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
	  	/*$('#sample_1').dataTable({
	        order: [],
	    });
	    $('#sample_2').dataTable({
	        order: [],
	    });*/
	});
</script>
<script type="text/javascript">
	function viewoptionaudit(thiselement,id){
		$("#optionaudit"+id).toggle();
	}
</script>

<script type="text/javascript">
	$(document).on('click', '.audit_edit_btn', function(e){
		var fvf_main_ans_id = $(this).attr("rel");
		$.ajax({
            type: 'GET',
            url: site_url+"admin/web/formviaform/webaudit/mainform/audit-edit-view",
            data : {fvf_main_ans_id:fvf_main_ans_id},
            success: function (data){
            	$(".audit_edit_view").html(data);
			    $('#auditEditModel').modal('toggle');
            }
        });
	});
</script>