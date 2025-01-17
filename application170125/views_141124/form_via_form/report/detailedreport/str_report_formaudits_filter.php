<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr style="background-color: #C2C4D1;">
			<th></th>
			<th></th>
			<th colspan="10"><center>CONTAINER PLANNING FORM</center></th>
			<th colspan="24"><center>CONTAINER INSPECTION RECORD</center></th>
			<th><center>CONTAINER APPROVAL STATUS</center></th>
			<th colspan="30"><center>LOADING ADVICE</center></th>
			<th colspan="11"><center>FUMIGATION ADVICE</center></th>
			<th colspan="2"><center>FINAL STATUS</center></th>
		</tr>
		<tr>
			
			<th>Sr.No</th>
			<th>Date Time</th>
			<?php foreach ($formquestions as $key => $value) : ?>
				<th><?=$value->fvf_main_field_name;?></th>
			<?php endforeach;?>
			<?php foreach ($subformquestions as $key => $value) : ?>
				<th><?=$value->fvf_sub_field_name;?></th>
			<?php endforeach;?>
			
		</tr>
	</thead>
	<tbody style="color: black;">
		<?php 
			foreach ($formaudits as $key => $value) : 
				$auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
		?>
			<tr>

				<td><?=$key+1;?></td>
				<td><?=$value->created_at;?></td>
				<?php foreach ($formquestions as $keyQ => $value_q) : 
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					$answer_data = $this->FormViaFormReportModel->detailedReportFormAuditAnswers($array_answer);
					
				?>
					<td>
						<?php 
						
						if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):?>
							<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
							<strong style="word-break: break-word;">
								<a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a>
							</strong>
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
						<strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a></strong>
						<?php else: ?>
							<?=$answer_data ? $answer_data->answer : "No Data Available";?>
							<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>
						<?php endif;?>
					</td>

				<?php endforeach;?>
                <?php
					$lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
				?>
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