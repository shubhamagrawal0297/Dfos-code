<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
$user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
$Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
?>
<?php $this->load->view("layout/header");?>

<style type="text/css">
	.AuditView{
		background: white;
	    padding: 16px;
	    border-radius: 14px;
	    margin-bottom: 15px;
	}
	.AuditView > p{
		font-size: 13px;
	}
	.Approved{
		background: green;
		color: white;
	}
	.Rejected{
		background: red;
		color:white;
	}
	.Pending{
		background: orange;
		color:black;
	}
	.line-connect{
	   	width: 5%;text-align: center;font-size: 30px;border-top: 3px dotted #7d7c7c; float: left; margin: 6% 2% 0 2%;/*height: 32px;*/
	}
	.line-connect:last-child{ display: none; }
	.subFormBtn{ color: #fff !important; }
	.subforminfo{
		float: right;
	    font-size: 18px;
	    cursor: pointer;
	}
	.subcircle{
		font-size: 25px;
	}
	.nav-item > .active{
		background: none;
		border-radius: 0;
	}
	.nav-item{
		border: 1px solid black;
	}
</style>
<div class="m-content">
	<div style="display: block;text-align: right;">
		<a href="<?=site_url();?>admin/web/formviaform/main/formlist" class="btn btn-primary" style="margin-bottom: 10px;text-align: right;">My Forms</a>
	</div>
	<div class="m-portlet m-portlet--mobile">
		<div class="m-portlet__head">
            <div class="m-portlet__head-caption">
                <div class="m-portlet__head-title">
                    <h3 class="m-portlet__head-text">
                        <?=$title_name;?>
                    </h3>
                </div>
            </div>
        </div>
		<div class="m-portlet__body">
			<ul class="nav nav-pills nav-fill" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" data-toggle="tab" href="#audit_listtab">
						My Submissions
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" data-toggle="tab" href="#draft_listtab">
						My Draft
					</a>
				</li>
			</ul>
			<div class="tab-content">
				<div class="tab-pane active" id="audit_listtab" role="tabpanel">
					<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>
									ID
								</th>
								<th>
									Submission Date
								</th>
								<th>
									Proxy Date
								</th>
								<th>
									Main Form Name
								</th>
								<th>
									Resource Name
								</th>
								<th>
									Submitted By
								</th>
								<th>
									Answer
								</th>
								<th>
									Answer Image
								</th>
								<th>
									QRcode
								</th>
								<th>
									 Score (Actual / Maximum)
								</th>
								<th>
									Submission Duration
								</th>
								<th>
									Clone
								</th>
							</tr>
						</thead>
						<tbody>
						<?php
							foreach ($audit_list as $key => $value) {
								//@kiran@16-6-23 show resource name only-web
								$resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id),"location_name as resource_name")[0] ?? "";
								if(!$value->is_draft_save):
						?>
							<!-- <tr style="background: <?=$value->fvf_main_field_option_color;?>"> -->
							<tr style="background:<?=$value->process_cate_auditcolor;?>">
								<td>
									<a href="<?=site_url();?>admin/web/formviaform/main/auditedform/detail/<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
		                        </td>
								<td><?=date("d/m/Y H:i:s",strtotime($value->created_at));?></td>
								<td><?=date("d/m/Y",strtotime($value->proxy_date));?></td>
								<td><?=$value->fvf_main_form_name;?>
									<i class="fa fa-info-circle subforminfo" data-toggle="modal" data-target="#subformnames<?=$value->fvf_main_audit_id;?>"></i>
									<div class="modal fade" id="subformnames<?=$value->fvf_main_audit_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title">
														Sub Forms
													</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
												</div>
												<div class="modal-body">
													<?php foreach ($value->subform_data as $key_sub => $value_sub) :?>
														<div class="mb-2">
															<i class="fa fa-circle-o subcircle mr-2" style="color: <?=$value_sub->sub_audit_status_name == 'Pending' ? 'yellow' : 'green';?>"></i>
															<strong style="vertical-align:text-bottom;"><?=$value_sub->fvf_sub_form_name;?></strong>
														</div>
													<?php endforeach;?>
												</div>
											</div>
										</div>
									</div>
								</td>
								<td><?=$resource_data->resource_name ?? "";?></td>
								<td><?=$value->audited_by;?></td>
								<td><?=$screentype == "tasklist" ? $value->fvf_form_main_question_answer : $value->answer;?></td>
								<td>
									<?php if($value->fvf_form_main_image_question_image):?>
										<img src="<?=$value->fvf_form_main_image_question_image;?>" width="50" height="50">
									<?php endif;?>
								</td>
								<td>
									<?php if($value->auditQRcode):?>
										<a href="<?=$value->auditQRcode;?>"><img src="<?=$value->auditQRcode;?>" width="50" height="50"></a>
									<?php endif;?>
								</td>
								<td><?=$value->actual_max_score;?></td>
								<td><?=$value->audit_duration;?></td>
								<td>
									<?php if($value->is_clone_icon):?>
										<a href="<?=site_url();?>admin/web/formviaform/main/audit-clone/<?=$value->fvf_main_audit_id;?>/<?=$value->fvf_main_form_id;?>">
											<i class="fa fa-clone" style="cursor:pointer;font-size: 20px;"></i>
										</a>
									<?php endif;?>
									<?php if($value->is_pending_ext_form == 1):?>
										<i class="fa fa fa-circle ml-2" style="font-size:1.5rem;color: yellow;"></i>
									<?php endif;?>
								</td>
							</tr>
						<?php
								endif;
							}
						?>
						</tbody>
					</table>
				</div>
				<div class="tab-pane" id="draft_listtab" role="tabpanel">
					<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
						<thead>
							<tr>
								<th>
									ID
								</th>
								<th>
									Submission Date
								</th>
								<th>
									Main Form Name
								</th>
								<th>
									Submitted By
								</th>
								<th>
									Answer
								</th>
								<th>
									Answer Image
								</th>
								<th>
									QRcode
								</th>
								<th>
									Submission Duration
								</th>
							</tr>
						</thead>
						<tbody>
						<?php
							foreach ($audit_list as $key => $value) {
								if($value->is_draft_save == 1):
						?>
							<tr style="background: <?=$value->fvf_main_field_option_color;?>">
								<td>
									<a href="<?=site_url();?>admin/web/formviaform/main/section/<?=$value->fvf_main_form_id;?>?fvf_main_audit_id=<?=$value->fvf_main_audit_id;?>" class="btn btn-light-primary font-weight-bold"><?=$value->fvf_main_audit_id;?></a>
		                        </td>
								<td><?=date("d/m/Y H:i:s",strtotime($value->created_at));?></td>
								<td><?=$value->fvf_main_form_name;?>
									<i class="fa fa-info-circle subforminfo" data-toggle="modal" data-target="#subformnames<?=$value->fvf_main_audit_id;?>"></i>
									<div class="modal fade" id="subformnames<?=$value->fvf_main_audit_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
										<div class="modal-dialog" role="document">
											<div class="modal-content">
												<div class="modal-header">
													<h5 class="modal-title">
														Sub Forms
													</h5>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
												</div>
												<div class="modal-body">
													<?php foreach ($value->subform_data as $key_sub => $value_sub) :?>
														<div class="mb-2">
															<i class="fa fa-circle-o subcircle mr-2" style="color: <?=$value_sub->sub_audit_status_name == 'Pending' ? 'yellow' : 'green';?>"></i>
															<strong style="vertical-align:text-bottom;"><?=$value_sub->fvf_sub_form_name;?></strong>
														</div>
													<?php endforeach;?>
												</div>
											</div>
										</div>
									</div>
								</td>
								<td><?=$value->audited_by;?></td>
								<td><?=$screentype == "tasklist" ? $value->fvf_form_main_question_answer : $value->answer;?></td>
								<td>
									<?php if($value->fvf_form_main_image_question_image):?>
										<img src="<?=$value->fvf_form_main_image_question_image;?>" width="50" height="50">
									<?php endif;?>
								</td>
								<td>
									<?php if($value->auditQRcode):?>
										<a href="<?=$value->auditQRcode;?>"><img src="<?=$value->auditQRcode;?>" width="50" height="50"></a>
									<?php endif;?>
								</td>
								<td><?=$value->audit_duration;?></td>
							</tr>
						<?php
								endif;
							}
						?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>
<script type="text/javascript">
    $('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
    $('#sample_2').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>
<script type="text/javascript">
	$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
	});
</script>