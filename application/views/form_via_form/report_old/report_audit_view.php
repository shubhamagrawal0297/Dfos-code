<?php 
$user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
$SITE_ID = $this->session->userdata("is_user_logged_in")['SITE_ID'];
$PLANT_ID = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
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
	.lableName{
		font-size: 14px;
    	color: #1589C2;
	}
</style>
<div class="m-content">
	<div class="row">
		<div class="col-md-12">
			<div class="AuditView" style="border-radius: 0;text-align: center;">
				<strong style="text-align: center;font-size: 15px;">Audit Report View</strong>
			</div>
			<div class="AuditView">
				<div class="AuditData row">
					<div class="col-md-12">
						<style type="text/css">
							.borderremove {
								border-left: 0 !important;
								border-right: 0  !important;
							}
							.questiontd{
								background: green;
								color: white;
							}
						</style>
						<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
							<thead>
								<tr>
									<th class="borderremove"><?=$main_audit->fvf_main_form_name;?></th>
									<th class="borderremove"></th>
									<th><?=$main_audit->audited_by;?></th>
									<th><?=date("d/m/Y h:i A",strtotime($main_audit->created_at));?></th>
								</tr>
							</thead>
							<tbody>
								<tr>
									<th class="questiontd">Question</th>
									<th class="questiontd">Answer</th>
									<th class="questiontd">Answer Image</th>
									<th class="questiontd">Remark</th>
								</tr>
								<?php
									foreach ($sectiondata as $key => $value):
								?>
									<tr>
										<td class="borderremove"></td>
										<td class="borderremove"><strong><?=$value->fvf_section_name;?></strong></td>
										<td class="borderremove"></td>
										<td class="borderremove"></td>
									</tr>
									<?php
										$array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
										$questions_answer = $this->FormViaFormReportModel->getMainAuditReportSectionQuestionanswers($array_sect);
										$sum = 0;
										foreach ($questions_answer as $keyQ => $value_q):
											if(is_numeric($value_q->answer)){
												$sum += $value_q->answer;
											}
									?>
										<tr>
											<td><strong><?=$value_q->fvf_main_field_name;?></strong></td>
											<td><?=$value_q->answer;?></td>
											<td>
												<?php if($value_q->answer_image){ ?>
													<img src="<?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?>" width="100">
													&nbsp;&nbsp;<strong style="word-break: break-word;">
														<a href="<?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?>" target="_blank" rel="noopener noreferrer"><?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?></a>
													</strong>
												<?php } ?>
											</td>
											<td><?=$value_q->answer_remark;?></td>
										</tr>
									<?php
										endforeach;
									?>
									<?php if($main_audit->view_score_form==0 && $is_screen !='audit') { ?>
										<tr>
											<td class="borderremove"></td>
											<td class="borderremove">Total Score : <strong><?=$sum;?></strong></td>
											<td class="borderremove"></td>
											<td class="borderremove"></td>
										</tr>
									<?php } ?>
								<?php
									endforeach;
								?>

								<?php
									foreach ($sub_audits as $key => $value) {
								?>
									<tr style="background: #10ABD7 !important;color:white">
										<th class="borderremove"><?=$value->fvf_sub_form_name;?></th>
										<th class="borderremove"></th>
										<th><?=$value->audited_by;?></th>
										<th><?=date("d/m/Y h:i A",strtotime($value->created_at));?></th>
									</tr>

									<tr>
										<th class="questiontd">Question</th>
										<th class="questiontd">Answer</th>
										<th class="questiontd">Answer Image</th>
										<th class="questiontd">Remark</th>
									</tr>
										
								<?php 
									$sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id));
										foreach ($sub_formdata as $keyQ => $value_q) {
								?>
									<tr>
										<td><strong><?=$value_q->fvf_sub_field_name;?></strong></td>
										<td><?=$value_q->answer;?></td>
										<td>
											<?php if($value_q->answer_image){ ?>
												<img src="<?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?>" width="100">
												&nbsp;&nbsp;<strong style="word-break: break-word;">
													<a href="<?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?>" target="_blank" rel="noopener noreferrer"><?=site_url();?>uploads/form_via_form/answer_images/<?=$value_q->answer_image;?></a>
												</strong>
											<?php } ?>
										</td>
										<td><?=$value_q->answer_remark;?></td>
									</tr>
								<?php
										}
									}
								?>

							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view("layout/footer");?>
<?php $this->load->view("layout/DatatableJsCss");?>

<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        "paging": false,
        aoColumnDefs: [
        	{
                bSortable: false,
                aTargets: [ 0 ]
            },
            {
                bSortable: false,
                aTargets: [ 1 ]
            },
            {
                bSortable: false,
                aTargets: [ 2 ]
            },
            {
                bSortable: false,
                aTargets: [ 3 ]
            }
        ]
    });
</script>

<script type="text/javascript">
	$('.DynamicSelect').select2({
		placeholder:"--- Select Value ---"
    });
</script>