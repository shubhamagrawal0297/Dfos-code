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
	.detailblock{
		padding: 10px;
	    box-shadow: 0px 1px 7px -1px black;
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
	}
</style>
<div class="m-content">
	<button class="btn btn-secondary mb-2" onclick="history.go(-1)">Back</button>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
			<div class="m-portlet__head-caption">
				<div class="m-portlet__head-title">
					<h3 class="m-portlet__head-text">
						<strong>Audited By</strong> : <?=$other_data->audited_by;?> &nbsp; | &nbsp;
						<strong>Date</strong> : <?=date("d M, Y h:i A",strtotime($other_data->audited_date));?>
					</h3>
				</div>
			</div>
		</div>
		<div class="m-portlet__body">
			<ul class="nav nav-pills nav-fill" role="tablist">
				<li class="nav-item">
					<a class="nav-link active tab_btncolor_green" data-toggle="tab" href="#audit_detailtab">
						Audit Details
					</a>
				</li>
				<?php if($other_data->is_action_tab): ?>
				<li class="nav-item">
					<a class="nav-link tab_btncolor_yellow" data-toggle="tab" href="#audit_taskdetailtab">
						Action Details
					</a>
				</li>
				<?php endif;?>
				<?php if($other_data->is_approve_tab): ?>
				<li class="nav-item">
					<a class="nav-link tab_btncolor_yellow" data-toggle="tab" href="#audit_approvaldetailtab">
						Approval Details
					</a>
				</li>
				<?php endif;?>
			</ul>

            <style type="text/css">
					.detailarea{
						padding: 10px;
                        border: 4px solid red !important;
                        margin-bottom: 15px;
					}
					
		   </style>
			<div class="tab-content">
				<div class="tab-pane active" id="audit_detailtab" role="tabpanel">
					<div class="auditdata">
						<?php foreach ($audit_data->audit_detail as $key => $value): ?>

							

                             
                               <?php 
                                $fetch = $this->db->query("SELECT is_nc_marked FROM form_via_form_sub_audit_answers  WHERE fvf_sub_ans_id  = '".$value->fvf_sub_ans_id."'");  
                                
                                $is_nc_marked = $fetch->result()[0]->is_nc_marked ?? 0;
                                ?>

                                
							<!-- <div class="detailblock"> -->
							<div  <?php if($is_nc_marked == 1) { ?> class="detailarea" <?php } else { ?> class="detailblock" <?php } ?>>
								<p><strong>Question : </strong><?=$value->fvf_sub_field_name;?></p>
								
								<?php if($value->fvf_sub_field_type == "Attachment"):?>
									<p><strong>Ans : </strong><a href="<?=$value->answer;?>" target="_blank" rel="noopener noreferrer"><?=$value->answer;?></a></p>
								<?php else:?>
									<p><strong>Ans : </strong><?=$value->answer;?></p>
								<?php endif;?>

								<p><strong>Remark : </strong><?=$value->answer_remark;?></p>
								
								<?php if($value->answer_image): ?>
								<p>
									<strong>Answer Image : </strong><br>
									<img src="<?=$value->answer_image;?>" width="100" height="50">
								</p>
								<?php endif;?>

								<?php if($value->option_audit): ?>
									<button class="btn btn-primary" onclick="return viewoptionaudit(this,'<?=$value->fvf_sub_ans_id;?>')">View</button>
									<div id="optionaudit<?=$value->fvf_sub_ans_id;?>" style="display: none;">
										<?php
											foreach ($value->option_audit as $key_opa => $value_opa):
										?>
											<div class="detailblock mt-3">
												<p><strong>Question : </strong><?=$value_opa->opt_question_name;?></p>
												<p><strong>Ans : </strong><?=$value_opa->fvf_sub_op_quest_answer;?></p>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif;?>
							</div>
						<?php endforeach;?>
					</div>
				</div>
				<?php if($other_data->is_action_tab): ?>
				<div class="tab-pane" id="audit_taskdetailtab" role="tabpanel">
					<div class="taskdata">
						<?php foreach ($audit_data->task_detail as $key => $value): ?>
							<div class="detailblock">
								<p><strong>Question : </strong><?=$value->question_name;?></p>
								<p><strong>Ans : </strong><?=$value->answer;?></p>
								<p><strong>Task Status : </strong><?=$value->task_status_name;?></p>
								<p><strong>Task Responsibility : </strong><?=$value->task_responsibility_name;?></p>
								<p><strong>Task Target Date : </strong><?=$value->task_target_date;?></p>
								<?php if($value->task_status == 2): ?>
									<p><strong>Task Completion Date : </strong><?=$value->task_completion_date;?></p>
									<?php if($value->task_completion_image):?>
									<img style="border: 1px solid black;" src="<?=$value->task_completion_image;?>" width="100" height="100">
									<?php endif;?>
								<?php endif;?>

								<?php if($value->is_task_submit && $value->ncform_obj->is_nc_form_btn == 0) : ?>
								<hr>
								<form method="post" action="<?=site_url();?>admin/web/formviaform/task/insert" enctype="multipart/form-data">
									<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
									<input type="hidden" name="id" value="<?=$value->fvf_sub_ans_id;?>">
									<input type="hidden" name="audit_id" value="<?=$other_data->fvf_sub_audit_id;?>">
									<input type="hidden" name="form_type" value="sub_form">
									<div class="col-md-12">
										<div class="form-group m-form__group row">
											<label>Task Completion Image</label>
											<input type="file" accept="image/*" name="task_completion_image" class="form-control" onchange="readImageUpload(this);" <?=$value->is_task_completion_image_required ? "required" : "";?>>
											<img id="imagepreview" src="" alt="" />
										</div>
										<div class="form-group m-form__group row">
											<label>Task Remark</label>
											<input type="text" name="task_remark" class="form-control">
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

                                
                                <?php 
                                      $check_subaudited = $this->db->query("SELECT count(nc_id) as count, user_id, created_at,fvf_sub_audit_id,fvf_sub_form_id,fvf_main_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$value->ncform_obj->fvf_main_audit_id."' AND nc_id = '".$value->question_id."'"); 
                                ?>

                                <?php 
                                $fvf_sub_audit_id = $check_subaudited->result()[0]->fvf_sub_audit_id; 
                                $fvf_sub_form_id = $check_subaudited->result()[0]->fvf_sub_form_id;
                                $fvf_main_audit_id = $check_subaudited->result()[0]->fvf_main_audit_id;
                                ?>
                                <?php if($check_subaudited->result()[0]->count > 0) { ?>
								<div class="SubForms col-md-12">
									  <?php $url = base_url().'admin/web/formviaform/sub/audited/form/detail/'.$fvf_main_audit_id.'?fvf_sub_audit_id='.$fvf_sub_audit_id.'&fvf_sub_form_id='.$fvf_sub_form_id ;  ?>
									 <a href="<?php echo $url; ?>" class="btn btn-primary col-md-7 subFormBtn" style="background: green !important;color:white;">
								     <p><strong><?=$value->ncform_obj->nc_form_name;?></strong></p>

								     <?php  
                                            $value->audited_by = "";
								            $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id = '".$check_subaudited->result()[0]->user_id."'");
								            if($res->num_rows() > 0){
								                $value->audited_by = $res->row()->name;
								            }

                                      ?>
								     <p><strong>Last Audited By : </strong> <?php echo $value->audited_by ; ?></p>
								     <p><strong>Last Audit Date : </strong> <?=date("d M, Y h:i A",strtotime($check_subaudited->result()[0]->created_at));?></p>
							         </a>
						         </div>
						         <?php } ?>



								<?php if($value->ncform_obj->is_nc_form_btn && $check_subaudited->result()[0]->count == 0):?>
									<hr>
									<div class="col-md-12 mb-4 mt-4">
										<!-- <a href="<?=site_url();?>admin/web/formviaform/main/formfields/<?=$value->ncform_obj->nc_form_id;?>?nc_id=<?=$value->ncform_obj->nc_id;?>&id=<?= $value->ncform_obj->nc_form_id; ?>" class="btn btn-primary col-md-7"><?=$value->ncform_obj->nc_form_name;?></a> -->
                                        <?php echo $ncform_obj->nc_id; ?>
										<a href="<?=site_url();?>admin/web/formviaform/sub/audits/formfields/<?=$value->ncform_obj->nc_form_id;?>?fvf_main_form_id=<?=$value->ncform_obj->fvf_main_form_id;?>&fvf_main_audit_id=<?= $value->ncform_obj->fvf_main_audit_id; ?>&fvf_sub_form_id=<?= $value->ncform_obj->fvf_sub_form_id; ?>&fvf_sub_audit_id=<?= $value->ncform_obj->fvf_sub_audit_id; ?>&question_id=<?=$value->question_id; ?>" class="btn btn-primary col-md-7"><?=$value->ncform_obj->nc_form_name;?></a>
									</div>
								<?php endif;?>
                               


                               
                              

							</div>
						<?php endforeach;?>
					</div>
				</div>
				<?php endif;?>
				<?php if($other_data->is_approve_tab): ?>
				<div class="tab-pane" id="audit_approvaldetailtab" role="tabpanel">
					<div class="approvaldata">
						<div class="detailblock">
							<p><strong>Status : </strong><?=$audit_data->approve_detail->approve_status;?></p>
							<p><strong>Approval Date : </strong><?=$audit_data->approve_detail->approve_date !='0000-00-00 00:00:00' ? $audit_data->approve_detail->approve_date : "";?></p>
							<p><strong>Approver Name : </strong><?=$audit_data->approve_detail->approver_name;?></p>
							<?php if($audit_data->approve_detail->is_apr_rjc_btn):?>
								<div>
									<form class="m-form m-form--fit m-form--label-align-right" method="post" action="<?=site_url();?>admin/web/formviaform/sub/auditedform/approval/store">
										<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
										<input type="hidden" name="fvf_sub_audit_id" value="<?=$fvf_sub_audit_id;?>">
										<div class="col-12" style="margin-top: 20px;">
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
							<?php endif;?>
						</div>
					</div>
				</div>
				<?php endif;?>
			</div>
		</div>
	</div>
</div>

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
	});
</script>
<script type="text/javascript">
	function viewoptionaudit(thiselement,id){
		$("#optionaudit"+id).toggle();
	}
</script>