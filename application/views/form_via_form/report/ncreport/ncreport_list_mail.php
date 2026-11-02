<?php
	// $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"nc_report"));
	$id_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"id");
	$audit_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_date");
	$checksheet_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"checksheet");
	$site_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"site");
	$plant_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"plant");
	$area_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area");
	$audited_by_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audited_by");
	$question_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"question");
	$section_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"section");
	$answer_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"answer");
	$answer_remark_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"answer_remark");
	$answer_image_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"answer_image");
	$responsiblity_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"responsiblity");
	$target_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"target_date");
	$nc_status_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"nc_status");
	$completion_date_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"completion_date");
	$completion_remark_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"completion_remark");
	$completion_image_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"completion_image");
?>
<div class="table-responsive">
<table id="sample_1" class=" table-bordered display nowrap " border='1px' style="width:100%;border-collapse: collapse;">
	<thead style="background-color: rgb(30,62,158) !important; color: #ffffff !important;">
		<tr>
			<?php if($id_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$id_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audit_date_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$audit_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($checksheet_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$checksheet_clm->columnName;?></th>
			<?php endif;?>

			<?php if($site_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$site_clm->columnName;?></th>
			<?php endif;?>

			<?php if($plant_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$plant_clm->columnName;?></th>
			<?php endif;?>

			<?php if($area_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$area_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audited_by_clm->is_display): ?>
			<th align='center' style=' font-weight:bold; padding:5px;'><?=$audited_by_clm->columnName;?></th>
			<?php endif;?>
			
			<?php if($section_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$section_clm->columnName;?></th>
			<?php endif;?>

			<?php if($question_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$question_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$answer_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_remark_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$answer_remark_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_image_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$answer_image_clm->columnName;?></th>
			<?php endif;?>

			<?php if($responsiblity_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$responsiblity_clm->columnName;?></th>
			<?php endif;?>

			<?php if($target_date_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$target_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($nc_status_clm->is_display): ?>
			<th align='center'   style=' font-weight:bold; padding:5px;'><?=$nc_status_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_date_clm->is_display): ?>
			<th align='center'  style=' font-weight:bold; padding:5px;'><?=$completion_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_remark_clm->is_display): ?>
			<th align='center' style=' font-weight:bold; padding:5px;'><?=$completion_remark_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_image_clm->is_display): ?>
			<th align='center' style=' font-weight:bold; padding:5px;'><?=$completion_image_clm->columnName;?></th>
			<?php endif;?>

		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($nc_list as $key => $value) {
			$value->task_responsibility_name = "";
			if($value->task_responsibility_id){
                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->task_responsibility_name = $taskuser_data ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";
            }else{
            	if($value->workflow_userids){
	                $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);
	            }
            }
            $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);

            $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,"area_id"=>$value->area_id);
			$infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
	?>
		<tr>
			<?php if($id_clm->is_display): ?>
			<td><?=$value->fvf_main_ans_id;?></td>
			<?php endif;?>
			
			<?php if($audit_date_clm->is_display): ?>
			<td><?=date("d/m/Y h:i A",strtotime($value->audit_date));?></td>
			<?php endif;?>
			
			<?php if($checksheet_clm->is_display): ?>
			<td><?=$value->fvf_main_form_name;?></td>
			<?php endif;?>
			
			<?php if($site_clm->is_display): ?>
			<td><?=$infra_data->site_name;?></td>
			<?php endif;?>
			
			<?php if($plant_clm->is_display): ?>
			<td><?=$infra_data->plant_name;?></td>
			<?php endif;?>
			
			<?php if($area_clm->is_display): ?>
			<td><?=$infra_data->area_name;?></td>
			<?php endif;?>
			
			<?php if($audited_by_clm->is_display): ?>						
			<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
			<?php endif;?>
				
			<?php if($section_clm->is_display): ?>
			<td><?=$value->fvf_section_name;?></td>
			<?php endif;?>

			<?php if($question_clm->is_display): ?>
			<td><?=$value->fvf_main_field_name;?></td>
			<?php endif;?>
			
			<?php if($answer_clm->is_display): ?>
			<td><?=$value->answer;?></td>
			<?php endif;?>
			
			<?php if($answer_remark_clm->is_display): ?>
			<td><?=$value->answer_remark;?></td>
			<?php endif;?>
			
			<?php if($answer_image_clm->is_display): ?>
			<td>
				<?php if($value->answer_image):?>
					<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$value->answer_image;?>" width="100">
					<a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$value->answer_image;?>" target="_blank" >Answer Image</a>
				<?php endif;?>
			</td>
			<?php endif;?>
			
			<?php if($responsiblity_clm->is_display): ?>
			<td><?=$value->task_responsibility_name;?></td>
			<?php endif;?>
			
			<?php if($target_date_clm->is_display): ?>
			<td><?=$value->task_target_date;?></td>
			<?php endif;?>
			
			<?php if($nc_status_clm->is_display): ?>
			<td><?=$value->task_status_name;?></td>
			<?php endif;?>
			
			<?php if($completion_date_clm->is_display): ?>
			<td><?=$value->task_completion_date;?></td>
			<?php endif;?>

			<?php if($completion_remark_clm->is_display): ?>
			<td><?=$value->task_remark;?></td>
			<?php endif;?>

			<?php if($completion_image_clm->is_display): ?>
			<td>
				<?php if($value->task_completion_image):?>
					<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$value->task_completion_image;?>" width="100">
				<?php endif;?>
			</td>
			<?php endif;?>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>
</div>