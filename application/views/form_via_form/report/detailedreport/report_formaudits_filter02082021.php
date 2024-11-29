<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Sr.No</th>

			<?php if($formdata->fvf_main_resource_question): ?>
				<th><?=$formdata->fvf_main_resource_question;?></th>
			<?php endif;?>

			<?php foreach ($formquestions as $key => $value) : ?>
				<th><?=$value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;?></th>
			<?php endforeach;?>

			<?php foreach ($subformquestions as $key => $value) : ?>
				<th><?=$value->fvf_sub_field_mask_name ? $value->fvf_sub_field_mask_name : $value->fvf_sub_field_name;?></th>
			<?php endforeach;?>
			
			<!-- <th>Breakdown Question</th> -->
			<th><?=$module_id == 400 ? "Tag" : "Breakdown";?> Raised By</th>
			<th><?=$module_id == 400 ? "Tag" : "Breakdown";?> Closed By</th>
			<th><?=$module_id == 400 ? "Closure" : "Breakdown Completion";?> Remark</th>
			<th><?=$module_id == 400 ? "Closure" : "Breakdown Completion";?> Image</th>

			<th>Start Time</th>
			<th>End Time</th>

			<?php if($module_id !=400) : ?>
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
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					$answer_data = $this->FormViaFormReportModel->detailedReportFormAuditAnswers($array_answer);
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

					if (strpos(strtolower($value_qs->fvf_sub_field_name), 'spare part used') !== false && $answer_data->answer == "Yes") {
						$partused_data = $this->FormViaFormReportModel->sparePartUsedNameHideQuestion($answer_data->fvf_sub_ans_id);
						$answer_data->answer = $partused_data ? $answer_data->answer." (".$partused_data->fvf_sub_op_quest_answer.")" : $answer_data->answer;
					}

				?>
					<td>
						<?php if($answer_data->fvf_sub_field_type == "no_answer_type" && $answer_data->answer_image):?>
						<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
						<!-- <strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a></strong> -->
						<?php else: ?>
							<?=$answer_data ? $answer_data->answer : "";?>
							<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>
						<?php endif;?>
					</td>

				<?php endforeach;?>

				<?php
					$lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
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

				<?php if($module_id !=400) : ?>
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
				<?php endif;?>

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