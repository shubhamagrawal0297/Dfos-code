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

//echo '<pre>';print_r($subformquestions);die();
?>
<style type="text/css">.editAnswer{text-decoration: underline;cursor: pointer;}</style>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<?php if($sr_no->is_display): ?>
				<th><?=$sr_no->columnName;?></th>
			<?php endif;?>
			<?php foreach ($formquestions as $key => $value) : ?>
				<?php if($value->fvf_main_field_id == '15544' || $value->fvf_main_field_id == '15545' || $value->fvf_main_field_id == '15546' || $value->fvf_main_field_id == '15547') { ?>
				<th><?=$value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;?></th>
				<?php } ?>
			<?php endforeach;?>
			<th>Barcode No</th>
			<th>CBU Code</th>
			<th>MRP</th>
			<th>Min Wt</th>
			<th>Max Wt</th>
			<th>Avg Wt</th>
			<th>Corrected Avg Wt</th>
			<th>Sample Size</th>
			<th>Red Defect</th>
			<th>Amber Defect</th>
			<th>Price Lot</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			foreach ($formaudits as $key => $value) : 

				$auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
				$area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id),"department_name");
		?>
			<tr>
				<?php if($sr_no->is_display): ?>
					<td><?=$key+1;?></td>
				<?php endif;?>
				<?php
				$rpn_array = array();
				$allAnser = array();
				$correctedAvg = 0;
				$concern_array = array();
				$red_defect = 0;
				$amber_defect = 0;
				foreach ($formquestions as $keyQ => $value_q) : 
					if($value_q->fvf_main_field_id == '15544' || $value_q->fvf_main_field_id == '15545' || $value_q->fvf_main_field_id == '15546' || $value_q->fvf_main_field_id == '15547') {
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);

				?>
					<td>
						<?php 
						foreach ($multiAnswers as $keyAns => $answer_data) :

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
						
							if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):
						?>
								<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" width="100" class="mb-3">
								
								<!-- <strong style="word-break: break-word;">
									<a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/answer_images/<?=$answer_data->answer_image;?></a>
								</strong> -->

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
				<?php }if($value_q->fvf_main_field_type == 'Number' && $value_q->fvf_section_id == 3025){

					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
					foreach ($multiAnswers as $keyAns => $answer_data) :
						$allAnser[] = $answer_data ? $answer_data->answer : 0;
					endforeach;
				}else if($value_q->fvf_main_field_type ==  'Dropdown' && $value_q->fvf_main_field_id == '15497'){
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
					foreach ($multiAnswers as $keyAns => $answer_data) :
						$hidequestionaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_main_ans_id);
						if(!empty($hidequestionaudit) && $hidequestionaudit[0]->fvf_main_op_quest_answer == 'Red'){
							$red_defect = !empty($hidequestionaudit[1]->fvf_main_op_quest_answer) ? $hidequestionaudit[1]->fvf_main_op_quest_answer : '';
						}else if(!empty($hidequestionaudit) && $hidequestionaudit[0]->fvf_main_op_quest_answer == 'Amber'){
							$amber_defect = !empty($hidequestionaudit[1]->fvf_main_op_quest_answer) ? $hidequestionaudit[1]->fvf_main_op_quest_answer : '';

						}
					endforeach;

				} ?>
				<?php endforeach;?>
				<?php 
				$cbu_code = 0;
				$mrp = 0;
				$barcode = "";
				$price_lot = 0;
				foreach ($subformquestions as $keyQs => $value_qs) : 
					if($value_qs->fvf_sub_field_id == '1953') {
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_qs->fvf_sub_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswersNew($array_answer);
					if(!empty($multiAnswers[0]->answer)){
						$cbu_code = substr($multiAnswers[0]->answer, 0, 7);
					}
				}
				if(!empty($cbu_code)){
					$mainauditId = $this->db->query("select fvf_main_audit_id from form_via_form_main_audit_answers where answer = '".$cbu_code."'")->row()->fvf_main_audit_id;
					if(!empty($mainauditId)){
						$array_answer = array("fvf_main_audit_id"=>$mainauditId,"question_id"=>31530);
						$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
						$barcode = !empty($multiAnswers) ? $multiAnswers[0]->answer : '';

						$array_answerMRP = array("fvf_main_audit_id"=>$mainauditId,"question_id"=>31533);
						$multiAnswersMRP = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answerMRP);
						$mrp = !empty($multiAnswersMRP) ? $multiAnswersMRP[0]->answer : '';

						$array_answerlot = array("fvf_main_audit_id"=>$mainauditId,"question_id"=>31533);
						$multiAnswerslot = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answerlot);
						$price_lot = !empty($multiAnswerslot) ? $multiAnswerslot[0]->answer : '';
					}
				}
				?>
				<?php endforeach;?>
				<td><?=$barcode;?></td>
				<td><?=$cbu_code;?></td>
				<td><?=$mrp;?></td>
				<td><?=(!empty($allAnser) ? min($allAnser) : 0);?></td>
				<td><?=(!empty($allAnser) ? max($allAnser) : 0);?></td>
				<td>
					<?php 
						if(!empty($allAnser)){
							$avgArray = is_array($allAnser) ? array_filter($allAnser) : [];
							$average = round(array_sum($avgArray) / count($avgArray),2);
							$correctedAvg = round($average * 0.234,2);
							echo $average;
						}
					?>
				</td>
				<td><?=$correctedAvg;?></td>
				<td>16</td>
				<td><?=$red_defect;?></td>
				<td><?=$amber_defect;?></td>
				<td><?=$price_lot;?></td>
				
			</tr>
		<?php endforeach;?>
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