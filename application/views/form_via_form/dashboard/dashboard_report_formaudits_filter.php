<?php // echo('<pre>'); print_r($formquestions);exit; ?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Sr.No</th>
			<?php if($formdata->fvf_main_resource_question): ?>
				<th><?=$formdata->fvf_main_resource_question;?></th>
			<?php endif;?>
			<?php foreach ($formquestions as $key => $value) : ?>
				<th><?=$value->fvf_main_field_name;?></th>
			<?php endforeach;?>
			<?php foreach ($subformquestions as $key => $value) : ?>
				<th><?=$value->fvf_sub_field_name;?></th>
			<?php endforeach;?>
			
			<!-- <th>Breakdown Question</th> -->
			<?php if(isset($module_id) && $module_id == '400') : ?>
				<th>Tag Raised By</th>
				<th>Tag Closed By</th>
				<th>Closure Remark</th>
				<th>Closure Image</th>
				<th>Start Time</th>
				<th>End Time</th>
			<?php else: ?>
				<th>Breakdown Raised By</th>
				<th>Breakdown Closed By</th>
				<th>Breakdown Completion Remark</th>
				<th>Breakdown Completion Image</th>
				<th>Start Time</th>
				<th>End Time</th>
				<th>MTTR</th>
				<th>Prod loss B/D Hrs</th>
			<?php endif;?>
			
		</tr>
	</thead>
	<tbody>
		<?php 
			foreach ($formaudits as $key => $value) : 
				$auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
		?>
			<tr>
				<td><?=$key+1;?></td>
				<?php if($formdata->fvf_main_resource_question) :
					$resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id); 
				?>
					<td><?=$resource_data ? $resource_data->location_name : "";?></td>
				<?php endif;?>
				
				<?php foreach ($formquestions as $keyQ => $value_q) : 
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id,"form_type"=>$form_type);
					$answer_data = $this->FormViaFormDashboardModel->dashboardReportDetailedReportFormAuditAnswers($array_answer);
				?>
					<td>
						<?php 
						if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):?>
							<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
							<!-- <strong style="word-break: break-word;">
								<a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a>
							</strong> -->
						<?php else: ?>
							<?=$answer_data ? $answer_data->answer : "";?>
							<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>
						<?php endif;?>
					</td>
				<?php endforeach;?>
				
				<?php foreach ($subformquestions as $keyQs => $value_qs) : 
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_qs->fvf_sub_field_id);
					$answer_data = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswers($array_answer);
				?>
					<td>
						<?php if($answer_data->fvf_sub_field_type == "no_answer_type" && $answer_data->answer_image):?>
						<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
					<!-- 	<strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a></strong> -->
						<?php else: ?>
							<?=$answer_data ? $answer_data->answer : "";?>
							<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>
						<?php endif;?>
					</td>

				<?php endforeach;?>

				<?php
					if(isset($form_type) && $form_type == 'open_nc'){

						$lastncdata = array();
					}else{
						$lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
					}
				?>
				<!-- <td><?=$lastncdata ? $lastncdata->fvf_main_field_name : "";?></td> -->
				<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
				<td><?=$lastncdata ? $lastncdata->closed_by : "";?></td>
				<td><?=$lastncdata ? $lastncdata->task_remark : "";?></td>
				<td><?php if($lastncdata->task_completion_image):?>
						<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" width="100" class="mb-3">
						<!-- <strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?></a></strong> -->
					<?php endif;?>
				</td>

				<td><?=$value->created_at;?></td>
				<td>
					<?=$lastncdata ? $lastncdata->task_completion_at : "";?>
				</td>
				<?php if(isset($module_id) && $module_id == '400') : ?>
				<?php else :?>
				<td><?php
						if($lastncdata):
							$seconds  = strtotime($lastncdata->task_completion_at) - strtotime($value->created_at);
							$time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
							echo $time_diff;
						else:
							echo "Not applicable";
						endif;
					?>
				</td>
				<td><?php 
					if($lastncdata):
						echo $time_diff;
					endif;
					?>
				</td>
				<?php  endif; ?>
			</tr>
		<?php endforeach;?>
	</tbody>
</table>


<script type="text/javascript">
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        //"paging": false,
    });
</script>