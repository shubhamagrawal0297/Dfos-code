<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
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

<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<?php if($id_clm->is_display): ?>
			<th><?=$id_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audit_date_clm->is_display): ?>
			<th><?=$audit_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($checksheet_clm->is_display): ?>
			<th><?=$checksheet_clm->columnName;?></th>
			<?php endif;?>

			<?php if($site_clm->is_display): ?>
			<th><?=$site_clm->columnName;?></th>
			<?php endif;?>

			<?php if($plant_clm->is_display): ?>
			<th><?=$plant_clm->columnName;?></th>
			<?php endif;?>

			<?php if($area_clm->is_display): ?>
			<th><?=$area_clm->columnName;?></th>
			<?php endif;?>

			<?php if($audited_by_clm->is_display): ?>
			<th><?=$audited_by_clm->columnName;?></th>
			<?php endif;?>
			
			<?php if($section_clm->is_display): ?>
			<th><?=$section_clm->columnName;?></th>
			<?php endif;?>

			<?php if($question_clm->is_display): ?>
			<th><?=$question_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_clm->is_display): ?>
			<th><?=$answer_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_remark_clm->is_display): ?>
			<th><?=$answer_remark_clm->columnName;?></th>
			<?php endif;?>

			<?php if($answer_image_clm->is_display): ?>
			<th><?=$answer_image_clm->columnName;?></th>
			<?php endif;?>

			<?php if($responsiblity_clm->is_display): ?>
			<th><?=$responsiblity_clm->columnName;?></th>
			<?php endif;?>

			<?php if($target_date_clm->is_display): ?>
			<th><?=$target_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($nc_status_clm->is_display): ?>
			<th><?=$nc_status_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_date_clm->is_display): ?>
			<th><?=$completion_date_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_remark_clm->is_display): ?>
			<th><?=$completion_remark_clm->columnName;?></th>
			<?php endif;?>

			<?php if($completion_image_clm->is_display): ?>
			<th><?=$completion_image_clm->columnName;?></th>
			<?php endif;?>

		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($nc_list as $key => $value) {
			$value->task_responsibility_name = "";
			if($value->task_responsibility_id){
                $taskuser_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->task_responsibility_id),"firstname,lastname,user_id");
                $value->task_responsibility_name = $taskuser_data ? $taskuser_data[0]->firstname." ".$taskuser_data[0]->lastname : "";
            }else{
            	if($value->workflow_userids){
	                $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);
	            }
            }

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),"firstname,lastname,user_id");
            $auditor_data = $auditor_data ? $auditor_data[0] : array();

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
					<a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$value->answer_image;?>" target="_blank" rel="noopener noreferrer">View Image</a>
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

<script type="text/javascript">
	var table = $('#sample_1').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
</script>