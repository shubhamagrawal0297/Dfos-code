<?php
	$module_id = $this->session->userdata("is_user_logged_in")['module_id'];
	
	$report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id"=>$module_id,"report_type"=>"form_report"));
	$id = array_search('is_secondary_filter', array_column($report_columns, 'report_column_type'));
    if($id !== false){
    $is_secondary_filter = $report_columns[$id];
    // $is_secondary_filter->is_display = $is_secondary_filter->is_column_dipslay;
    
	}
	else
	{
		$is_secondary_filter->is_display = false;
	}
	// print_r($report_columns); 
	// exit;
	$sr_no = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sr_no");
	$area_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"area_column");
	$sku_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"sku_column");
	$breadkdown_raised = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_raised");
	$breadkdown_closed = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breadkdown_closed");
	$breakdown_completionRemark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionRemark");
	$breakdown_completionImage = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"breakdown_completionImage");
	$start_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"start_date");
	$end_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"end_date");
	$mttr_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mttr_column");
	$mttr2_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mttr2_column");
	$prod_loss_bd = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"prod_loss_bd");
	$qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"audit_qr_code");

	$qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"qty");
	$qty_approved_by = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"qty_approved_by");
	$mttr_secondary = $this->ReportColumnDynamicModel->findReportColumnName($report_columns,"mttr_secondary");
?>
<style type="text/css">
	.editAnswer
	{
		text-decoration: underline;
		cursor: pointer;
	}
	table.dataTable thead th, table.dataTable thead td {
	    padding: 10px 18px;
	    border-bottom: 1px solid #111;
	    background: #1e3e9e;
	    color: #fff;
	}
	.image-cell
	{
		display: flex;
		align-items: center;
		max-width: 300px !important;
		overflow: scroll !important;
	}

</style>
<table id="sample_1" class="table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<?php if($sr_no->is_display): ?>
				<th><?=$sr_no->columnName;?></th>
			<?php endif;?>

			<?php if($start_dateColumn->is_display): ?>
				<th><?=$start_dateColumn->columnName;?></th>
			<?php endif;?>

			<?php if($area_column->is_display): ?>
				<th><?=$area_column->columnName;?></th>
			<?php endif;?>

			<!-- maulik@15-02-24 sku column added -->
			<?php if($sku_column->is_display): ?>
				<th><?=$sku_column->columnName;?></th>
			<?php endif;?>
			<!-- end -->

			<?php if($formdata->is_fvf_main_resource): ?>
				<th><?=$formdata->fvf_main_resource_question ? $formdata->fvf_main_resource_question : "Resource";?></th>
			<?php endif;?>

			<?php if($formdata->fvf_main_subresource_question): ?>
				<th><?=$formdata->fvf_main_subresource_question;?></th>
			<?php endif;?>

			<?php foreach ($formquestions as $key => $value) : ?>
				<th><?=$value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;?></th>
				
				<?php if($value->fvf_main_field_type == 'Material' && $value->is_value && $qty->is_display): ?><th>Qty</th><?php endif;?>
				<?php if($value->is_value_approval && $qty_approved_by->is_display):?><th>Approved By</th><?php endif;?>

			<?php endforeach;?>

			<?php if($formdata->is_hira_checksheet):?>
				<th>RPN</th>
				<th>Risk Category</th>
			<?php endif;?>
			<?php
				$tmp_subform_id = 0;
				foreach ($subformquestions as $key => $value) : 

					if($tmp_subform_id != $value->fvf_sub_form_id){
						$subform_data = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$value->fvf_sub_form_id),"fvf_sub_form_name");
						$subform_name = $subform_data[0]->fvf_sub_form_name ?? "";
						echo "<th>".$subform_name." Submission Date</th>";
					}
					$tmp_subform_id = $value->fvf_sub_form_id;

			?>
				<th><?=$value->fvf_sub_field_mask_name ? $value->fvf_sub_field_mask_name : $value->fvf_sub_field_name;?></th>
			<?php endforeach;?>
			
			<!-- <th>Breakdown Question</th> -->
			<?php if($breadkdown_raised->is_display): ?>
				<th><?=$breadkdown_raised->columnName;?></th>
			<?php endif;?>
			<?php if($breadkdown_closed->is_display): ?>
				<th><?=$breadkdown_closed->columnName;?></th>
			<?php endif;?>
			<?php if($breakdown_completionRemark->is_display): ?>
				<th><?=$breakdown_completionRemark->columnName;?></th>
			<?php endif;?>
			<?php if($breakdown_completionImage->is_display): ?>
				<th><?=$breakdown_completionImage->columnName;?></th>
			<?php endif;?>
			
			<?php if($end_dateColumn->is_display): ?>
				<th><?=$end_dateColumn->columnName;?></th>
			<?php endif;?>

			<?php if($mttr_column->is_display): ?>
				<th><?=$mttr_column->columnName;?></th>
			<?php endif;?>

			<?php if($mttr2_column->is_display): ?>
				<th><?=$mttr2_column->columnName;?></th>
			<?php endif;?>
			
			<?php if($prod_loss_bd->is_display): ?>
				<th><?=$prod_loss_bd->columnName;?></th>
			<?php endif;?>

			<?php if($qrcode_clm->is_display): ?>
			<th><?=$qrcode_clm->columnName;?></th>
			<?php endif;?>
			<?php if(!$is_secondary_filter->is_display && !empty($secondaryFormQue)){ 
				foreach($secondaryFormQue as $v_value){
					$secondaryFormData = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$v_value->fvf_main_form_id,"fvf_main_form_name",array(),"","","","row");
					$secondaryFormQuestion = ($secondaryFormData->fvf_main_form_name ?? '').' - '.($v_value->fvf_main_field_name ?? "");
					echo '<th>'.$secondaryFormQuestion.'</th>';		

				}
			} ?>
			<?php if(!empty($secondaryFormId) && !empty($secondaryFormQueFilter)){ 
				$secondaryFormData = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields",array("field" =>"fvf_main_field_id","value"=>$secondaryFormQueFilter),"fvf_main_field_name,fvf_main_field_id");
				foreach($secondaryFormData as $v_value){
					$secondaryFormQuestion = $v_value->fvf_main_field_name ?? "";
					echo '<th>'.$secondaryFormQuestion.'</th>';		

				}
			} ?>

			<?php if($mttr_secondary->is_display) : ?>
				<th><?=$mttr_secondary->columnName;?></th>
				<th>Closure Details Submission Date</th>
			<?php endif; ?>

		</tr>
	</thead>
	<tbody>
		<?php 
			$main_ans_total = array();
			$sub_ans_total = array();
			$qty_sum = array();
			foreach ($formaudits as $key => $value) : 

				$auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id,"deleted_at"=>"0000-00-00 00:00:00"),"firstname,lastname")[0] ?? "";
				$area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id,"deleted_at"=>"0000-00-00 00:00:00"),"department_name")[0] ?? "";
				$audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00"),"sku_id")[0] ?? "";
				$sku_name = $this->Sitefunction->fetchData("material_types",array("materialtype_id"=>$audit_data->sku_id,"deleted_at"=>"0000-00-00 00:00:00"),"material_type")[0] ?? "";
		?>
			<tr>
				<?php if($sr_no->is_display): ?>
					<td><?=$key+1;?></td>
				<?php endif;?>

				<?php if($start_dateColumn->is_display): ?>
					<td><?=$value->created_at;?></td>
				<?php endif;?>

				<?php if($area_column->is_display): ?>
					<td><?=$area_data->department_name ?? "";?></td>
				<?php endif;?>

				<!-- maulik@15-02-24 sku column added -->
				<?php if($sku_column->is_display): ?>
					<td><?=$sku_name->material_type ?? "";?></td>
				<?php endif;?>
				<!-- end -->

				<?php if($formdata->is_fvf_main_resource) :
					$resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id,"deleted_at"=>"0000-00-00 00:00:00"),"location_name")[0] ?? "";
				?>
					<td><?=$resource_data ? $resource_data->location_name : "";?></td>
				<?php endif;?>

				<?php if($formdata->fvf_main_subresource_question) :
					$subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$value->subresource_id,"deleted_at"=>"0000-00-00 00:00:00"),"subresource_name")[0] ?? "";
				?>
					<td><?=$subresource_data ? $subresource_data->subresource_name : "";?></td>
				<?php endif;?>
				
				<?php

				$rpn_array = array();
				$concern_array = array();


				// echo "<pre>";
				foreach ($formquestions as $keyQ => $value_q) : 
					
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id);
					$multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
					// echo "<pre>"; print_r($multiAnswers);

				?>
					<td>
						<?php 

						foreach ($multiAnswers as $keyAns => $answer_data) :

							// print_r($answer_data);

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
						
							if(($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image) || $answer_data->fvf_main_field_type == "MultipleImage"):

								if($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer){
									// echo "<pre>"; print_r($answer_data->answer); echo "</pre>";
									// $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer,$value->created_at);
									// @Nilesh@12052026## if answer is multiple image type then answer column will store image name instead of image path, so we need to get image path using image name and created date
									$images = $answer_data->answer && is_string($answer_data->answer) ? explode(',', $answer_data->answer) : [];
									$attach_urls = array();
									if(count($images) > 0){
										$attach_urls[] = "<div class='image-cell'>";
										foreach ($images as $value_v) {
											$a_url = $this->ImageUpload->getAnswerImageUrl($value_v, $value->created_at);
											if (!empty($a_url)) {
												$attach_urls[] = '<img onclick="showDetails(\'' . $a_url . '\')" src="' . $a_url . '" alt="'.$value_v.'" style="width:70px; height:70px; margin-right:5px;">';
											}
										}
										$attach_urls[] = "</div>";
									}
									if(!empty($attach_urls)){
										echo implode(', ', $attach_urls);
									}
									// end@Nilesh
								}else{
									$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image,$value->created_at);
									if($hideq_imgurl){ ?>
										<img onclick="showDetails('<?=$hideq_imgurl;?>')" src="<?=$hideq_imgurl;?>" width="100" class="mb-3" alt="<?=$answer_data->answer;?>" >
										<strong style="word-break: break-word;">
											<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
										</strong>
									<?php }
								}

								// @Nilesh@12052026##if multiple image type not working image view like this 
								if($hideq_imgurl && ($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer ||  $answer_data->answer_image)): ?>
								<!-- <img src="<?=$hideq_imgurl;?>" width="100" class="mb-3" alt="<?=$answer_data->answer;?>" >
								<strong style="word-break: break-word;">
									<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
								</strong> -->
								<?php endif;?>

								<?php else: ?>
									
									<?php if(count((array)$answer_data) == $keyAns): echo '<hr style="border-color:black">'; endif;
									?>

									<?php 
										if(in_array($value_q->fvf_main_field_type,['Textbox','DateTime','Number'])):
											$json_ans = json_encode(array("answer_id"=>$answer_data->fvf_main_ans_id,"answer"=>$answer_data->answer,"question"=>$answer_data->fvf_main_field_name,'answer_type'=>$value_q->fvf_main_field_type,"type"=>'main'));
									?>
										<span class="editAnswer" rel='<?=$json_ans;?>'><?=$answer_data ? $answer_data->answer : "";?></span>
									<?php else:?>
										<!-- @Nilesh@12052026##attachment must be downloaded -->
										<?php if($answer_data->fvf_main_field_type == 'Attachment' && $answer_data->answer) : ?>
											<?php 
												$answer_attachmentar = array();
												if ($answer_data->answer) :
													$images_ans_attch = $answer_data->answer && is_string($answer_data->answer) ? explode(',', $answer_data->answer) : [];
													foreach ($images_ans_attch as $valueans_attch) {
														$attach_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/answertype_attachment/" . $valueans_attch;
														if(file_exists($attach_url)){
															$answer_attachmentar[] = '<a href="' . site_url() . $attach_url . '" target="_blank">' . $valueans_attch . '</a>';
														}
													}
												endif;	
												if(!empty($answer_attachmentar)){
													echo implode(', ', $answer_attachmentar);
												}
											?>
										<?php else: ?>
											<?=$answer_data ? $answer_data->answer : "";?> 
										<?php endif;?>
										<!-- @Nilesh@end -->
									<?php endif;?>
									
									<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>

									<?php if(in_array($value_q->fvf_main_field_type,['no_answer_type','Number']) && is_numeric($answer_data->answer)): $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer; endif; ?>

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
									<?php if($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer):
										$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer,$valuehide->created_at);
										if($hideq_imgurl):
									?>
										<img src="<?=$hideq_imgurl;?>" width="50">

										<strong style="word-break: break-word;">
											<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
										</strong>
										<?php endif;?>

									<?php else:?>
										<?=$valuehide->fvf_main_op_quest_answer;?>
										<?php if($valuehide->is_value):?>
											(Qty: <?=$valuehide->is_value;?>)
										<?php endif;?>
									<?php endif;?>
								</p>

							<?php endforeach; endif;?>

						<?php endforeach;?>

						<?php
							if($value_q->esg_answer_formula && $value_q->is_hide_question):
								$arg_esg = array("fvf_main_audit_id"=>$answer_data->fvf_main_audit_id,"esg_answer_formula"=>$value_q->esg_answer_formula,"answer"=>$answer_data->answer);
								$answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
								$main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
								echo $answer_calculated;
							endif;
						?>

					</td>

					<?php if($value_q->fvf_main_field_type == 'Material' && $value_q->is_value && $qty->is_display):
						$qty_sum[$value_q->fvf_main_field_id][] = $answer_data->is_value;
					?>
						<th><?=$answer_data->is_value;?></th>
					<?php endif;?>
					<?php 
						if($value_q->is_value_approval && $qty_approved_by->is_display):
							$qty_approved_by_name = $this->Sitefunction->fetchData("users",array("user_id"=>$answer_data->is_value_approvedby,"deleted_at"=>"0000-00-00 00:00:00"),"GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
					?>
					<th><?=$qty_approved_by_name;?></th>
					<?php endif;?>

				<?php endforeach;?>

				<?php if($formdata->is_hira_checksheet):?>
					<?php 
						$rpn_value = 1;
						foreach($rpn_array as $rpn_ar){
			                $rpn_value = $rpn_value * $rpn_ar;
			            }
			            $risk_type = "Insignificant Risk";
			            if(in_array($rpn_value,[48,64])){
			            	$risk_type = "Intolerable Risk";
			            }else if(in_array($rpn_value,[8,9])){
			            	$risk_type = "Tolerable Risk";
			            }else if(in_array($rpn_value,[1,2,3,4])){
			            	$risk_type = "Insignificant Risk";
			            }else if($rpn_value >= 12 || (is_array($concern_array) && in_array("yes",$concern_array))){
			            	$risk_type = "Significant Risk";
			            }
			        ?>
					<td><?=$rpn_value;?></td>
					<td><?=$risk_type;?></td>
				<?php endif;?>
				
				<?php 
				$tmp_subform_id = 0;
				$subformdata = 0;
				foreach ($subformquestions as $keyQs => $value_qs) : 
					
					$array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_qs->fvf_sub_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswersNew($array_answer);

					// echo $this->db->last_query();

					if($tmp_subform_id != $value_qs->fvf_sub_form_id){
						// $audited_subform = $multiAnswers[0] ? date('d/m/Y h:i A',strtotime($multiAnswers[0]->created_at)) : "";
						$audited_subform = $multiAnswers[0] ? date('Y-m-d H:i:s ',strtotime($multiAnswers[0]->created_at)) : "";
						echo "<td>".$audited_subform."</td>";

						if(!$subformdata){
							$subformdata = $multiAnswers[0];
						}
					}
					$tmp_subform_id = $value_qs->fvf_sub_form_id;

				?>
					<td>
						<?php
							foreach ($multiAnswers as $keyAns => $answer_data) : 
							$hidequestionsubaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_sub_ans_id);
						?>

							<?php if($answer_data->fvf_sub_field_type == "no_answer_type" && $answer_data->answer_image):
								
								$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image,$value->created_at);
								if($hideq_imgurl):
							?>
								<img src="<?=$hideq_imgurl;?>" width="100" class="mb-3">
							
								<strong style="word-break: break-word;"><a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a></strong>
							<?php endif;?>

							<?php else: ?>
								
								<?php 
									if(in_array($answer_data->fvf_sub_field_type,['Textbox','DateTime'])):
										$json_ans = json_encode(array("answer_id"=>$answer_data->fvf_sub_ans_id,"answer"=>$answer_data->answer,"question"=>$answer_data->fvf_sub_field_name,'answer_type'=>$answer_data->fvf_sub_field_type,"type"=>'sub'));
								?>
									<span class="editAnswer" rel='<?=$json_ans;?>'><?=$answer_data ? $answer_data->answer : "";?></span>
								<?php else:?>
									<?=$answer_data ? $answer_data->answer : "";?>
								<?php endif;?>

								<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>

								<?php if($value_q->fvf_sub_field_type == 'Number'): $sub_ans_total[$value_q->fvf_sub_field_id][] = $answer_data->answer; endif; ?>

							<?php endif;?>

							<?php
								if($hidequestionsubaudit) :
									echo "<hr>"; 
									foreach ($hidequestionsubaudit as $valuesubhide) :
							?>
								<p style="margin-bottom: 3px;"><strong><?=$valuesubhide->opt_question_name;?></strong> : <?=$valuesubhide->fvf_sub_op_quest_answer;?></p>
								
							<?php endforeach; endif;?>
							
						<?php endforeach;?>

					</td>

				<?php endforeach;?>

				<?php
					$lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
				?>

				<?php if($breadkdown_raised->is_display): ?>
					<td><?=$auditor_data ? $auditor_data->firstname." ".$auditor_data->lastname : "";?></td>
				<?php endif;?>

				<?php if($breadkdown_closed->is_display): ?>
					<td><?=$lastncdata ? $lastncdata->closed_by : "";?></td>
				<?php endif;?>

				<?php if($breakdown_completionRemark->is_display): ?>
					<td><?=$lastncdata ? $lastncdata->task_remark : "";?></td>
				<?php endif;?>

				<?php if($breakdown_completionImage->is_display): ?>
					<td><?php if($lastncdata->task_completion_image):?>
							<img src="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" width="100" class="mb-3">
							<!-- <strong style="word-break: break-word;"><a href="<?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?>" target="_blank"><?=site_url().IMAGES_UPLOAD_DISPLAY_PATH;?>form_via_form/task_images/<?=$lastncdata->task_completion_image;?></a></strong> -->
						<?php endif;?>
					</td>
				<?php endif;?>

				<?php if($end_dateColumn->is_display): ?>
					<td><?=$lastncdata ? $lastncdata->task_completion_at : "";?></td>
				<?php endif;?>

				<?php if($mttr_column->is_display): ?>
					<td><?php
							if($lastncdata):
								$seconds  = strtotime($lastncdata->task_completion_at) - strtotime($value->created_at);
								$time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
								// echo $time_diff;
								echo trim($time_diff, ' minutes');
							else:
								echo "Not applicable";
							endif;
						?>
					</td>
				<?php endif;?>

				<?php if($mttr2_column->is_display): ?>
					<td><?php
							if($subformdata):
								$seconds  = strtotime($subformdata->created_at) - strtotime($value->created_at);
								$time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
								// echo $time_diff;
								echo trim($time_diff, ' minutes');
							else:
								echo "Not applicable";
							endif;
						?>
					</td>
				<?php endif;?>

				<?php if($prod_loss_bd->is_display): ?>
					<td><?php 
						if($lastncdata):
							echo $time_diff;
						endif;
						?>
					</td>
				<?php endif;?>

				<?php if($qrcode_clm->is_display): ?>
				<td>
					<?php
						$qrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
						$is_qrcode = file_exists($qrpath) ? "yes" : NULL;
						if($is_qrcode):
					?>
						<a href="<?=site_url().$qrpath;?>" target="_blank"><img src="<?=site_url().$qrpath;?>" width="50"></a>
					<?php endif;?>
				</td>
				<?php endif;?>
				<?php $secondryformdata = ""; ?>
				
				<?php if(!$is_secondary_filter->is_display && !empty($secondaryFormQue)){ 
					// !empty($secondaryFormId) &&
						//vipin#240702023
					foreach ($secondaryFormQue as $v_value) { ?>
						<td>

					<?php $array_answer = array("linked_mainaudit_id"=>$value->fvf_main_audit_id,"question_id"=>$v_value->fvf_main_field_id);
					// echo $this->db->last_query();
					$multiAnswers = $this->FormViaFormReportModel->detailedReportSecondaryFormAuditAnswersNew($array_answer);

					// echo '<pre>';
					// echo $this->db->last_query();
					// echo 
					// echo date('Y-m-d H:i:s');
						foreach ($multiAnswers as $keyAns => $answer_data) :
							if(!$secondryformdata){
								$secondryformdata = $answer_data; 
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
						
							if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):

								$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image,$value->created_at);
								if($hideq_imgurl):
						?>
								<img src="<?=$hideq_imgurl;?>" width="100" class="mb-3">
								<strong style="word-break: break-word;">
									<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
								</strong>
								<?php endif;?>

								<?php else: ?>
									
									<?php if(count((array)$answer_data) == $keyAns): echo '<hr style="border-color:black">'; endif;
									?>

									<?php 
										if(in_array($value_q->fvf_main_field_type,['Textbox','DateTime','Number'])):
											$json_ans = json_encode(array("answer_id"=>$answer_data->fvf_main_ans_id,"answer"=>$answer_data->answer,"question"=>$answer_data->fvf_main_field_name,'answer_type'=>$value_q->fvf_main_field_type,"type"=>'main'));
									?>
										<!-- <span class="editAnswer" rel='<?=$json_ans;?>'><?=$answer_data ? $answer_data->answer : "";?></span> -->
										<?=$answer_data ? $answer_data->answer : "";?>
									<?php else:?>
										<!-- @Nilesh@12052026##attachment must be downloaded -->
										 <?php if($answer_data->fvf_main_field_type == 'Attachment' && $answer_data->answer) : ?>
											<?php 
												$answer_attachmentar = array();
												if ($answer_data->answer) :
													$images_ans_attch = $answer_data->answer && is_string($answer_data->answer) ? explode(',', $answer_data->answer) : [];
													foreach ($images_ans_attch as $valueans_attch) {
														$attach_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/answertype_attachment/" . $valueans_attch;
														if(file_exists($attach_url)){
															$answer_attachmentar[] = '<a href="' . site_url() . $attach_url . '" target="_blank">' . $valueans_attch . '</a>';
														}
													}
												endif;	
												if(!empty($answer_attachmentar)){
													echo implode(', ', $answer_attachmentar);
												}
											?>
										<?php else: ?>
											<?=$answer_data ? $answer_data->answer : "";?> 
										<?php endif;?>
										<!-- end@Nilesh -->
									<?php endif;?>
									
									<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>

									<?php if(in_array($value_q->fvf_main_field_type,['no_answer_type','Number']) && is_numeric($answer_data->answer)): $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer; endif; ?>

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
									<?php if($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer):
										$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer,$valuehide->created_at);
										if($hideq_imgurl):
									?>
										<img src="<?=$hideq_imgurl;?>" width="50">

										<strong style="word-break: break-word;">
											<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
										</strong>
										<?php endif;?>

									<?php else:?>
										<?=$valuehide->fvf_main_op_quest_answer;?>
										<?php if($valuehide->is_value):?>
											(Qty: <?=$valuehide->is_value;?>)
										<?php endif;?>
									<?php endif;?>
								</p>

							<?php endforeach; endif;?>

						<?php endforeach;?>

						<?php
							if($value_q->esg_answer_formula && $value_q->is_hide_question):
								$arg_esg = array("fvf_main_audit_id"=>$answer_data->fvf_main_audit_id,"esg_answer_formula"=>$value_q->esg_answer_formula,"answer"=>$answer_data->answer);
								$answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
								$main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
								echo $answer_calculated;
							endif;
						?>

					</td>

				<?php }} ?>
				<?php if(!empty($secondaryFormId) && !empty($secondaryFormQueFilter)){ 
						//vipin#240702023
					foreach ($secondaryFormData as $v_value) { ?>
						<td>

					<?php $array_answer = array("linked_mainaudit_id"=>$value->fvf_main_audit_id,"question_id"=>$v_value->fvf_main_field_id);
					
					$multiAnswers = $this->FormViaFormReportModel->detailedReportSecondaryFormAuditAnswersNew($array_answer);
					// echo '<pre>';
					// echo $this->db->last_query();
					// echo 
					// echo date('Y-m-d H:i:s');
						foreach ($multiAnswers as $keyAns => $answer_data) :
							if(!$secondryformdata){
								$secondryformdata = $answer_data; 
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
						
							if($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image):

								$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image,$value->created_at);
								if($hideq_imgurl):
						?>
								<img src="<?=$hideq_imgurl;?>" width="100" class="mb-3">
								<strong style="word-break: break-word;">
									<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
								</strong>
								<?php endif;?>

								<?php else: ?>
									
									<?php if(count((array)$answer_data) == $keyAns): echo '<hr style="border-color:black">'; endif;
									?>

									<?php 
										if(in_array($value_q->fvf_main_field_type,['Textbox','DateTime','Number'])):
											$json_ans = json_encode(array("answer_id"=>$answer_data->fvf_main_ans_id,"answer"=>$answer_data->answer,"question"=>$answer_data->fvf_main_field_name,'answer_type'=>$value_q->fvf_main_field_type,"type"=>'main'));
									?>
										<!-- <span class="editAnswer" rel='<?=$json_ans;?>'><?=$answer_data ? $answer_data->answer : "";?></span> -->
										<?=$answer_data ? $answer_data->answer : "";?>
									<?php else:?>
										<!-- @Nilesh@12052026##attachment must be downloaded -->
										<?php if($answer_data->fvf_main_field_type == 'Attachment' && $answer_data->answer) : ?>
											<?php 
												$answer_attachmentar = array();
												if ($answer_data->answer) :
													$images_ans_attch = $answer_data->answer && is_string($answer_data->answer) ? explode(',', $answer_data->answer) : [];
													foreach ($images_ans_attch as $valueans_attch) {
														$attach_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/answertype_attachment/" . $valueans_attch;
														if(file_exists($attach_url)){
															$answer_attachmentar[] = '<a href="' . site_url() . $attach_url . '" target="_blank">' . $valueans_attch . '</a>';
														}
													}
												endif;	
												if(!empty($answer_attachmentar)){
													echo implode(', ', $answer_attachmentar);
												}
											?>
										<?php else: ?>
											<?=$answer_data ? $answer_data->answer : "";?> 
										<?php endif;?>
										<!-- end@Nilesh -->
									<?php endif;?>
									
									<?=$answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;".$answer_data->answer_remark.")" : "";?>

									<?php if(in_array($value_q->fvf_main_field_type,['no_answer_type','Number']) && is_numeric($answer_data->answer)): $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer; endif; ?>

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
									<?php if($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer):
										$hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer,$valuehide->created_at);
										if($hideq_imgurl):
									?>
										<img src="<?=$hideq_imgurl;?>" width="50">

										<strong style="word-break: break-word;">
											<a href="<?=$hideq_imgurl;?>" target="_blank"><?=$hideq_imgurl;?></a>
										</strong>
										<?php endif;?>

									<?php else:?>
										<?=$valuehide->fvf_main_op_quest_answer;?>
										<?php if($valuehide->is_value):?>
											(Qty: <?=$valuehide->is_value;?>)
										<?php endif;?>
									<?php endif;?>
								</p>

							<?php endforeach; endif;?>

						<?php endforeach;?>

						<?php
							if($value_q->esg_answer_formula && $value_q->is_hide_question):
								$arg_esg = array("fvf_main_audit_id"=>$answer_data->fvf_main_audit_id,"esg_answer_formula"=>$value_q->esg_answer_formula,"answer"=>$answer_data->answer);
								$answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
								$main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
								echo $answer_calculated;
							endif;
						?>

					</td>

				<?php }} ?>
				<?php if($mttr_secondary->is_display) : ?>
					<td>
						<?php
							if($secondryformdata):
								$seconds  = strtotime($secondryformdata->created_at) - strtotime($value->created_at);
								$time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
								// echo $time_diff;
								echo trim($time_diff, ' minutes');
							else:
								echo "Not applicable";
							endif;
						?>
					</td>
					<td><?=$secondryformdata->created_at ?? ''?></td>
				<?php endif; ?>

			</tr>
		<?php endforeach;?>

		<!--  Total row -->
		<?php if($formaudits): ?>
		<tr style="background-color: #69c369;">

			<?php if($sr_no->is_display): ?>
				<th>Total</th>
			<?php endif;?>

			<?php if($start_dateColumn->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($sku_column->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($area_column->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($formdata->is_fvf_main_resource): ?>
				<th></th>
			<?php endif;?>

			<?php if($formdata->fvf_main_subresource_question): ?>
				<th></th>
			<?php endif;?>

			<?php 
			foreach ($formquestions as $key => $value) : ?>
				<th><?=$main_ans_total[$value->fvf_main_field_id] && is_array($main_ans_total[$value->fvf_main_field_id]) ? array_sum($main_ans_total[$value->fvf_main_field_id]) : '';?></th>

				<?php if($value->fvf_main_field_type == 'Material' && $value->is_value && $qty->is_display): ?>
					<th><?=$qty_sum[$value->fvf_main_field_id] && is_array($qty_sum[$value->fvf_main_field_id]) ? array_sum($qty_sum[$value->fvf_main_field_id]) : '';?></th>
				<?php endif;?>
				<?php if($value->is_value_approval && $qty_approved_by->is_display):?><th></th><?php endif;?>

			<?php endforeach;?>

			<?php if($formdata->is_hira_checksheet):?>
				<th></th>
				<th></th>
			<?php endif;?>

			<?php
				$tmp_subform_id = 0;  
				foreach ($subformquestions as $key => $value) : 
					if($tmp_subform_id != $value->fvf_sub_form_id){
						echo "<th></th>";
					}
					$tmp_subform_id = $value->fvf_sub_form_id;
			?>
				<th><?=$sub_ans_total[$value->fvf_main_field_id] && is_array($sub_ans_total[$value->fvf_main_field_id]) ? array_sum($sub_ans_total[$value->fvf_main_field_id]) : '';?></th>
			<?php endforeach;?>
			
			<!-- <th>Breakdown Question</th> -->
			<?php if($breadkdown_raised->is_display): ?>
				<th></th>
			<?php endif;?>
			<?php if($breadkdown_closed->is_display): ?>
				<th></th>
			<?php endif;?>
			<?php if($breakdown_completionRemark->is_display): ?>
				<th></th>
			<?php endif;?>
			<?php if($breakdown_completionImage->is_display): ?>
				<th></th>
			<?php endif;?>
			
			<?php if($end_dateColumn->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($mttr_column->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($mttr2_column->is_display): ?>
				<th></th>
			<?php endif;?>
			
			<?php if($prod_loss_bd->is_display): ?>
				<th></th>
			<?php endif;?>

			<?php if($qrcode_clm->is_display): ?>
				<th></th>
			<?php endif;?>
			
			<?php if(!$is_secondary_filter->is_display && !empty($secondaryFormQue)){
				foreach($secondaryFormQue as $v_v){
					echo '<th></th>';	
				}
			 ?>
			<?php } ?>
			<?php if(!empty($secondaryFormId) && !empty($secondaryFormQueFilter)){
				foreach($secondaryFormData as $v_v){
					echo '<th></th>';	
				}
			 ?>
			<?php } ?>
			
			<?php if($mttr_secondary->is_display) : ?>
				<th></th>
				<th></th>
			<?php endif; ?>
		</tr>
		<?php endif;?>
		<!--  end total row  -->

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
	<?php if(!$is_secondary_filter->is_display){ ?>
		window.onload = (event) => {
  			console.log("page is fully loaded");
    		$('.is_secondary_filter').hide();
		};
	<?php } ?>
    $('#sample_1').dataTable({
        order: [],
        dom: 'Bfrtip',
        scrollCollapse: true,
    	scrollY: '50vh',
    	scrollX: '50vh',
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
        //"paging": false,
    });

</script>