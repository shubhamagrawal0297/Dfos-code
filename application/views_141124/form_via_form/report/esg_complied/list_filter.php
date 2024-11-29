<?php
	$avg_fields = array(49986);
?>
<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>Report</th>
			<?php foreach($months as $mkey => $month):?>
				<th><?=$month;?></th>
			<?php endforeach;?>
			<?php if($type == 'ytd'):?>
				<th>Aggregate</th>
			<?php endif;?>
		</tr>
	</thead>
	<tbody>
		<?php $data_compare = array();?>
		<?php foreach($audits as $sections):?>
			<?php foreach($sections as $section):?>
				<tr>
					<td class="sectionbg" style="border:0;border-left:1px solid white;border-bottom:1px solid white; "><?=$section->section_name;?></td>
					<?php foreach($months as $mkey => $month):?>
						<td class="sectionbg" style="border:0;"></td>
					<?php endforeach;?>
					<?php if($type == 'ytd'):?>
						<td class="sectionbg"></td>
					<?php endif;?>
				</tr>
				<?php foreach($section->questions as $key => $question):?>
				<tr>
					<td class="<?=$question->is_hide_question ? 'yellowbg' : 'blackbg';?>"><?=$question->question_name;?></td>
					<?php
						$avg_array = array();
						foreach($question->ans_object as $mkey => $ans_data):
							if($ans_data->answer !='-'){
								$avg_array[] = $ans_data->answer;
							}
					?>
						<?php
							/*if($type == 'yoy' && in_array($question->question_id,$avg_fields)):
								$arg_c = array("area_id"=>$area_id,"year"=>$ans_data->year,"question_id"=>$question->question_id);
								$avg_count = $this->FormViaFormEsgMonitoringReportModel->yearlyAuditCount($arg_c);
								$ans_data->answer = $avg_count ? round( ( $ans_data->answer / $avg_count ),2) : 0;
							endif;*/
						?>
						<td><?=$ans_data->answer;?></td>
					<?php endforeach;?>
					
					<?php if($type == 'ytd'):?>
						<?php
							$arg_question = (object) array("is_hide_question"=>$question->is_hide_question,"esg_answer_formula"=>$question->esg_answer_formula,"question_id"=>$question->question_id);
							$arg = array("question"=>$arg_question,"area_id"=>$area_id ?? '',"year"=>$filterYear,"data_compare"=>$data_compare,"user_id"=>$user_id,"user_role"=>$user_role,"module_id"=>$module_id);
							$answer_total = $this->FormViaFormEsgMonitoringReportModel->yearlyQuestionAnswer($arg);
							$data_compare[] = $answer_total;
						?>
						
						<td>
							
							<?php 
                            
                            
							if($question->question_id == '111177'){
                                  echo $answer_111177 = $answer_total->answer;
							}
							// if($question->question_id == '111183'){
                            //       $answer_111183 = $answer_total->answer;
							// }
							// if($question->question_id == '111186'){
                            //       $answer_111186 = $answer_total->answer;
							// }

							/*if($question->question_id == '111185'){
                                
                                $number_111185 = ($answer_111183 - $answer_111186); 
                                echo $number_111185; 
                            }*/
                            elseif($question->question_id == '111156'){

								$number = ($answer_total->answer/12); 
                                $formatted_number = round($number);
                                echo $formatted_number;
							} 
                           
                            elseif($question->question_id == '111178'){
                                
                                $number_111178 = ($answer_111177/$formatted_number); 
                                 if(is_nan($number_111178) != true && is_infinite($number_111178) !=true){
                                	$formatted_number_111178 = round($number_111178, 2);
			                    }
			                    else
			                    {
			                    	$formatted_number_111178 = 0;	
			                    }
                                echo $formatted_number_111178;
                            }
                            

							else {
							    echo $answer_total->answer;
							} ?>
							
						</td>
					<?php endif;?>
				</tr>
				<?php endforeach;?>
			<?php endforeach;?>
		<?php endforeach;?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        sort:false,
        paginate:false,
        buttons: [
            {extend: 'excel', text: 'Export to Excel',header: true,filename: "ESG_monitoring_report.xls"}	//'excel'
        ],
    });
</script>