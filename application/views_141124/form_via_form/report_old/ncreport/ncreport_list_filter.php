<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				ID
			</th>
			<th>
				Audit Date
			</th>
			<th>
				Checksheet
			</th>
			<th>
				Audited By
			</th>
			<th>
				Question
			</th>
			<th>
				Answer
			</th>
			<th>
				Answer Remark
			</th>
			<th>
				Answer Image
			</th>
			<th>
				Responsiblity
			</th>
			<th>
				Target Date
			</th>
			<th>
				NC Status
			</th>
			<th>
				Completion Date
			</th>
			<th>
				Completion Remark
			</th>
			<th>
				Completion Image
			</th>
			<th>
				Approval Status
			</th>
			<th>
				Approve Date
			</th>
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
	?>
		<tr>
			<td><?=$value->fvf_main_ans_id;?></td>
			<td><?=date("d/m/Y h:i A",strtotime($value->audit_date));?></td>
			<td><?=$value->fvf_main_form_name;?></td>						
			<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
			<td><?=$value->fvf_main_field_name;?></td>
			<td><?=$value->answer;?></td>
			<td><?=$value->answer_remark;?></td>
			<td>
				<?php if($value->answer_image):?>
					<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$value->answer_image;?>" width="100">
				<?php endif;?>
			</td>
			<td><?=$value->task_responsibility_name;?></td>
			<td><?=$value->task_target_date;?></td>
			<td><?=$value->task_status_name;?></td>
			<td><?=$value->task_completion_date;?></td>
			<td><?=$value->task_remark;?></td>
			<td>
				<?php if($value->task_completion_image):?>
					<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$value->task_completion_image;?>" width="100">
				<?php endif;?>
			</td>
			<td class="<?=$value->approve_status_name;?>"><?=$value->approve_status_name;?></td>
			<td><?=$value->approved_at !='0000-00-00 00:00:00' ? $value->approved_at : "";?></td>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>