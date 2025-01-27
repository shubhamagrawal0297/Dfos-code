<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"form_report"));

	$sr_no = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sr_no");
	$area_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area_column");
	$breadkdown_raised = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_raised");
	$breadkdown_closed = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_closed");
	$breakdown_completionRemark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionRemark");
	$breakdown_completionImage = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionImage");
	$start_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"start_date");
	$end_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"end_date");
	$mttr_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mttr_column");
	$prod_loss_bd = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"prod_loss_bd");
	$qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_qr_code");
?>
<style type="text/css">.editAnswer{text-decoration: underline;cursor: pointer;}</style>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<?php if($sr_no->is_display): ?>
				<th><?=$sr_no->columnName;?></th>
			<?php endif;?>

			<?php if($area_column->is_display): ?>
				<th><?=$area_column->columnName;?></th>
			<?php endif;?>
			<?php if($formdata->fvf_main_resource_question): ?>
				<th><?=$formdata->fvf_main_resource_question;?></th>
			<?php endif;?>
			<?php foreach ($formList[0]->formquestions as $key => $value) : ?>
				<?php if(is_array($mainfieldids) && in_array($value->fvf_main_field_id,$mainfieldids)) : ?>
				<th><?=$value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;?></th>
			<?php endif; ?>
			<?php endforeach;?>
			<?php if($breadkdown_raised->is_display): ?>
				<th>Operator</th>
			<?php endif;?>
			<th>Cycle time</th>
			<th>Total cavity</th>
			<th>Total Shots</th>
			<th>100% Target</th>
			<th>Running Time</th>
			<th>Target Production</th>
			<th>Total Production</th>
			<th>Good Production</th>
			<th>Diffrence</th>
			<th>Plant Utilisation%</th>
			<th>Production Efficiency</th>
			<th>Yield</th>
			<th>OEE</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$i_counter = 0;
		foreach ($formList as $key => $mainformdata) {
			$formdata = $mainformdata->formdata;
			foreach ($mainformdata->formaudits as $key => $value) : 
				$component_list = array();
				$cavity_cycle = array();
				$dttotal = array();
				$total_shot = 0;
				$rejection_count = 0;
				$plant_available_time = 0;
				$movement_data = 0;
				$i_counter++;
				$auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
				$area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id),"department_name");
				$tag_id =  "";
				$resource_id = !empty($value->resource_id) ? $value->resource_id : 0;
				if($resource_id == 2090){
					$tag_id = "tag1488";
				}else if($resource_id == 2091){
					$tag_id = "tag1495";
				}else if($resource_id == 2092){
					$tag_id = "tag1502";
				}
				if(!empty($resource_id) && !empty($tag_id)){
					$total_shotDta = $this->db->query("select max(".$tag_id.") - min(".$tag_id.") as tota_shot from plc_floattable_".$resource_id." where date(created_at) between '".$fromdate."' and '".$todate."'");
					$total_shot = $total_shotDta->num_rows() > 0 ? $total_shotDta->row()->tota_shot : 0;

				} ?>
			<tr>
				<?php if($sr_no->is_display): ?>
					<td><?=$i_counter;?></td>
				<?php endif;?>
				<?php if($area_column->is_display): ?>
					<td><?=$area_data ? $area_data[0]->department_name : "";?></td>
				<?php endif;?>
				<?php if($formdata->fvf_main_resource_question) :
					$resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id); 
				?>
					<td><?=$resource_data ? $resource_data->location_name : "";?></td>
				<?php endif;?>
				<?php
				$rpn_array = array();
				$concern_array = array();
				foreach ($mainformdata->formquestions as $keyQ => $value_q) : 
					if(is_array($mainfieldids) && in_array($value_q->fvf_main_field_id,$mainfieldids)) {
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
					if(is_array($planttime_ids) && in_array($value_q->fvf_main_field_id,$planttime_ids)){
						$plant_available_time = $multiAnswers[0]->answer;
					}if(is_array($movement_dt) && in_array($value_q->fvf_main_field_id,$movement_dt)){
						$movement_data = $multiAnswers[0]->answer;
					}
				?>
					<td>
						<?php 

						foreach ($multiAnswers as $keyAns => $answer_data) :
							if(is_array($component_ids) && in_array($value_q->fvf_main_field_id,$component_ids)){
								$component_list[] = $answer_data->answer;
							}
							
							if(is_array($total_dt) && in_array($value_q->fvf_main_field_id,$total_dt)){
								$dttotal[] = $answer_data->answer;
							}
							if($value_q->is_rpn_question && $answer_data->answer){
								$rpn_array[] = $answer_data->answer;
							}
							if($value_q->is_concern_question && $answer_data->answer){
								$concern_array[] = strtolower($answer_data->answer);
							}
							

							$api_parameters_display = array();

							if($value_q->fvf_main_field_type == "Api" && $value_q->api_url && $value_q->api_param_name){
		                        $api_arg = array("api_url"=>$value_q->api_url,"api_param_name"=>$value_q->api_param_name,"api_parameters"=>$value_q->api_parameters,"company_id"=>$this->session->userdata('company_data')['company_id']);
		                        $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($api_arg);
		                        if($apitype_data){
			                        $api_parameters_display = $apitype_data[0]->api_parameters_object;
		                        }
		                    }

							$hidequestionaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_main_ans_id);
							// if(in_array($value_q->fvf_main_field_id,$rejected_dt)){
							// 	// echo "<pre>";
							// 	print_r($hidequestionaudit);
							// }
						
							if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):
						?>
								<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
								<?php else: ?>
									
									<?php if(count($answer_data) == $keyAns): echo '<hr style="border-color:black">'; endif;?>

									<?php 
										if(in_array($answer_data->fvf_main_field_type,['Textbox','DateTime'])):
											$json_ans = json_encode(array("answer_id"=>$answer_data->fvf_main_ans_id,"answer"=>$answer_data->answer,"question"=>$answer_data->fvf_main_field_name,'answer_type'=>$answer_data->fvf_main_field_type,"type"=>'main'));
									?>
										<span class="editAnswer" rel='<?=$json_ans;?>'><?=$answer_data ? $answer_data->answer : "";?></span>
									<?php else:?>
										<?=$answer_data ? $answer_data->answer : "";?>
									<?php endif;?>
									
									<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>

							<?php endif;?>

							<?php if($api_parameters_display): ?>
								<hr>
								<?php foreach ($api_parameters_display as $apifields): ?>
									<p style="margin-bottom: 3px;"><strong><?=$apifields->key;?></strong> : <?=$apifields->value;?>
								<?php endforeach;?>
							<?php endif;?>

							<?php
								if($hidequestionaudit) :
									echo "<hr>"; 
									foreach ($hidequestionaudit as $valuehide) :
										if(is_array($rejected_dt) && in_array($value_q->fvf_main_field_id,$rejected_dt) && $valuehide->answer_type == 'Number'){
											$rejection_count = $rejection_count +  $valuehide->fvf_main_op_quest_answer;
										}
								?>
								<p style="margin-bottom: 3px;">
									<strong><?=$valuehide->opt_question_name;?></strong> : 
									<?php if($valuehide->answer_type == "Image"):?>
										<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$valuehide->fvf_main_op_quest_answer;?>" width="50">
									<?php else:?>
										<?=$valuehide->fvf_main_op_quest_answer;?>
									<?php endif;?>
								</p>

							<?php endforeach; endif;?>

						<?php endforeach;?>

					</td>
					<?php } ?>
				<?php endforeach;?>
				<?php if($breadkdown_raised->is_display): ?>
					<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
				<?php endif;?>
				<?php if(!empty($component_list)) : ?>
					<?php // echo "<pre>";print_r($component_list); ?>
					<?php foreach ($component_list as $kkey => $kvalue) {
						$mainFormAuditData = $this->db->query("select ad.fvf_main_audit_id from form_via_form_main_audits as ad join form_via_form_main_audit_answers as an on an.fvf_main_audit_id = ad.fvf_main_audit_id where an.answer = '".$kvalue."' and an.fvf_main_field_id = 34650 and an.fvf_main_form_id = 1147 and ad.deleted_at = '0000-00-00 00:00:00' and an.deleted_at = '0000-00-00 00:00:00'");
						$mainFormAuditId = $mainFormAuditData->num_rows() > 0 ? $mainFormAuditData->row()->fvf_main_audit_id : '';
						if(!empty($mainFormAuditId)){
							$cavity_cycle[$kkey]['cycle_time'] = $this->db->query("select answer from form_via_form_main_audit_answers where fvf_main_audit_id = ".$mainFormAuditId." and fvf_main_form_id = 1147 and fvf_main_field_id = 34651 and deleted_at = '0000-00-00 00:00:00'")->row()->answer;
							$cavity_cycle[$kkey]['cavity'] = $this->db->query("select answer from form_via_form_main_audit_answers where fvf_main_audit_id = ".$mainFormAuditId." and fvf_main_form_id = 1147 and fvf_main_field_id = 34652 and deleted_at = '0000-00-00 00:00:00'")->row()->answer;
						}
					} ?>
				<?php endif; ?>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php
						$jk = 0; 
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							echo $cvalue['cycle_time'];
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							echo $cvalue['cavity'];
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td><?=!empty($total_shot) ? $total_shot : 0;?></td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$cavity = !empty($cvalue['cavity']) ? $cvalue['cavity'] : 0; 
							$cycle_time = !empty($cvalue['cycle_time']) ? $cvalue['cycle_time'] : 0;
							$target_value = round((3600 / ($cycle_time * $plant_available_time * $cavity)),2);
							$cavity_cycle[$ckey]['target_value'] = $target_value;
							echo $target_value;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
				<?php 
					if(!empty($dttotal)){
						$jk = 0;
						foreach ($dttotal as $dkey => $dvalue) {
							$jk++;
							$running_time = $plant_available_time - $dvalue;
							$cavity_cycle[$dkey]['running_time'] = $running_time;
							echo $running_time;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						}
					}
				?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$cavity = !empty($cvalue['cavity']) ? $cvalue['cavity'] : 0; 
							$cycle_time = !empty($cvalue['cycle_time']) ? $cvalue['cycle_time'] : 0;
							$running_time = !empty($cvalue['running_time']) ? $cvalue['running_time'] : 0;
							if(!empty($cavity) && !empty($cycle_time) && !empty($running_time)){
								$target_production = round((3600 / ($cycle_time * $running_time * $cavity)),2);
							}else{
								$target_production = 0;
							}
							$cavity_cycle[$ckey]['target_production'] = $target_production;
							echo $target_production;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$cavity = !empty($cvalue['cavity']) ? $cvalue['cavity'] : 0; 
						
							$total_production = round(($total_shot * $cavity),2);
							$cavity_cycle[$ckey]['total_production'] = $total_production;
							echo $total_production;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$totalproduction = !empty($cvalue['total_production']) ? $cvalue['total_production'] : 0; 
							if($totalproduction > 0){
								$good_production = round(($totalproduction - $rejection_count),2);
							}else{
								$good_production = 0;
							}
							$cavity_cycle[$ckey]['good_production'] = $good_production;
							echo $good_production;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>

				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$good_production = !empty($cvalue['good_production']) ? $cvalue['good_production'] : 0; 
							if($good_production > 0){
								$total_diffrence = round(($good_production - $movement_data),2);
							}else{
								$total_diffrence = 0;
							}
							$cavity_cycle[$ckey]['total_diffrence'] = $total_diffrence;
							echo $total_diffrence;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$running_time = !empty($cvalue['running_time']) ? $cvalue['running_time'] : 0;
							$plant_utilisation = round((($running_time / $plant_available_time) * 100),2);
							$cavity_cycle[$ckey]['plant_utilisation'] = $plant_utilisation;
							echo $plant_utilisation;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$totalproduction = !empty($cvalue['total_production']) ? $cvalue['total_production'] : 0; 
							$target_production = !empty($cvalue['target_production']) ? $cvalue['target_production'] : 0; 
							if($totalproduction > 0 && $target_production > 0){
								$production_efficiency = round((($totalproduction / $target_production) * 100),2);
							}else{
								$production_efficiency = 0;
							}
							$cavity_cycle[$ckey]['production_efficiency'] = $production_efficiency;
							echo $production_efficiency;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$totalproduction = !empty($cvalue['total_production']) ? $cvalue['total_production'] : 0; 
							$good_production = !empty($cvalue['good_production']) ? $cvalue['good_production'] : 0; 
							if($totalproduction > 0 && $good_production > 0){
								$total_yield = round((($good_production / $totalproduction) * 100),2);
							}else{
								$total_yield = 0;
							}
							$cavity_cycle[$ckey]['total_yield'] = $total_yield;
							echo $total_yield;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				
				</td>
				<td>
					<?php if(!empty($cavity_cycle)) : ?>
						<?php 
						$jk = 0;
						foreach ($cavity_cycle as $ckey => $cvalue) {
							$jk++;
							$plant_utilisation = !empty($cvalue['plant_utilisation']) ? $cvalue['plant_utilisation'] : 0; 
							$production_efficiency = !empty($cvalue['production_efficiency']) ? $cvalue['production_efficiency'] : 0; 
							$total_yield = !empty($cvalue['total_yield']) ? $cvalue['total_yield'] : 0; 
							if($plant_utilisation > 0 && $production_efficiency > 0 && $total_yield > 0){
								$total_oee = round((($plant_utilisation * $production_efficiency * $total_yield) / 1000000),2);
							}else{
								$total_oee = 0;
							}
							$cavity_cycle[$ckey]['total_oee'] = $total_oee;
							echo $total_oee;
							if(count($cavity_cycle) > $jk){
								echo '<hr style="border-color:black">'; 
							}
						} ?>
					<?php endif;?>
				</td>
			</tr>
		<?php endforeach;?>
	<?php } ?>
	</tbody>
</table>

<!-- Edit model -->
<div class="modal fade" id="auditEdit" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Audit Answer</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="auditEditData"></div>
            </div>
        </div>
    </div>
</div>
<!-- End edit model -->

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