<style type="text/css">
	.table.table-striped thead th {
	    border: 0;
	    background: #10ABD7;
	    color: white;
	    vertical-align: middle;
	}
	button.dt-button, div.dt-button, a.dt-button{
	    background: #10ABD7;
	    padding: 5px 19px;
	    color: white;
	    font-size: 15px;
	    text-align: right;
	    border: 0;
	}
	button.dt-button:hover:not(.disabled), div.dt-button:hover:not(.disabled), a.dt-button:hover:not(.disabled){
	    background: #10ABD7;
	    border: 0;
	}
	.dt-buttons{
	    float: left;
	    margin-left: 22px;
	}
	.dataTables_wrapper.no-footer .dataTables_scrollBody{
		border-bottom: 0px; 
	}

	.btnDepartment{
		background: white !important;
	    color: #000;
	    font-size: 16px;
	    border: 2px solid lightgray; 
	}
	.btnDepartmentActive{
		border: 2px solid black !important; 
	}
	.btnLabelList{
	    display: block;
		font-size: 17px;
		color: black;
	    margin-bottom: 5px;
	}

	.sticky-col {
	  position: sticky;
	  position: -webkit-sticky;
	  background-color: white;
	}

	.first-col {
	  width: 300px;
	  min-width: 300px;
	  max-width: 300px;
	  left: 0px;
	}
</style>
<style>
	.btn_green{
		background:#64c051 !important;
	}
	.btn_red{
		background: orange !important;
	}
	.deviation_color{
		background: #FFCCCB !important;
	}
	.yes_repeated_nc{
		background: #ff215c !important;
	}
</style>

<!--  export as excel  -->
<iframe id="txtArea1" style="display:none"></iframe>
<button id="btnExport" class="dt-button buttons-excel buttons-html5" onclick="exportReportToExcel(this);"> Export </button>
<!--  end  -->

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
	<thead>
		<tr class="dateTR">
			<th rowspan="2" class="sticky-col first-col" style="background: #00A6D9 !important;">Question Name</th>
			<th rowspan="2" style="background: #00A6D9 !important;">Section Name</th>
			<th rowspan="2" style="background: #00A6D9 !important;">Is Repeated NC</th>
			<?php
			$array_arg = $user_data;
			$date_list = $this->AuditDatabaseModel->getChecksheetSubmittedRecordDate($array_arg);

			if(empty($date_list)) { 
				$date_list = array();
			}
			
			$list_date = $date_list;

			foreach ($list_date as $key => $value) {
			?>
				<th colspan="2" style="background: grey !important;border-right: 1px solid white;"><a href="<?=site_url();?>admin/audit/auditallquestion/<?=$value->audit_unique_id;?>" style="text-decoration: underline;color: #fff;"><?=date("d/m/Y",strtotime($value->created_at));?></a></th>
			<?php 
				}
			?>
		</tr>
		<tr class="columnTR">
			
			<?php
				foreach ($list_date as $key => $value) {
					$auditor_detail = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
			?>
				<th colspan="2" style="border-right: 1px solid white;"><?=$auditor_detail !='' ? $auditor_detail->firstname." ".$auditor_detail->lastname : "";?></th>
			<?php 
				}
			?>
		</tr>

		<tr>
			<td colspan="1" class="sticky-col first-col"><b>Total Score</b></td>
			<td></td>
			<td></td>
			<?php
			if($list_date !=''){
				foreach ($list_date as $key => $value) {
					$total_score_max = $this->AuditDatabaseModel->getOutOfValueOfTotalScore($value->audit_unique_id);
			?>
			<td colspan="2" style="text-align: center;"><b>
				<?php if($value->total_score !=0) { 
					echo $value->total_score.' Out of '.$total_score_max;
				 } 
				?>
				</b>
			</td>
			<?php
					}
				}
			?>
		</tr>

		<tr>
			<td colspan="1" class="sticky-col first-col">Deviation Status</td>
			<td colspan="2" style="border-left:0px;"></td>
			<?php
				foreach ($list_date as $key => $value) {
					$audit_deviation_status = $this->AuditDatabaseModel->checkAuditNotOkStatus($value->audit_unique_id);
					$class_deviation = $audit_deviation_status == 'Deviation' ? "btn_red" : "btn_green";
					$audit_status_label = $audit_deviation_status == 'Deviation' ? "Contain NC" : "All Ok";
			?>
				<th class="<?=$class_deviation;?>" colspan="2"><?=$audit_status_label;?></th>
				<!-- <th>Location Name</th>  --><!-- remove colspan=2 from above if you want to display location name -->
			<?php 
				}
			?>
		</tr>
	</thead>
	<tbody>
		<?php

			if($audit_list){

				$temp_section = 0;
				$temp_section_name = "";

				foreach ($audit_list as $key => $value) {

					$repeated_ncdata = $this->AuditDatabaseModel->checkIsRepeatedNCQuestion($value->question_id);
					$is_repeated_nc_value = $repeated_ncdata !='' ? "Yes" : "No";
					$repeatd_class = $is_repeated_nc_value == "Yes" ? "yes_repeated_nc" : "";

					$question_data = $this->Sitefunction->getIdWiseData("questions","question_id",$value->question_id);
		?>

		<!-- scoring section wise -->
		<?php if($temp_section && $value->section_id == $temp_section){ }else{ if($temp_section){ ?>
	    	<tr style="background: lightgrey;">
				<td colspan="1" class="sticky-col first-col" style="background: lightgrey;"><b>Score (<?=$temp_section_name;?>) </b></td>
				<td></td>
				<td></td>
				<?php
				if($list_date){
					foreach ($list_date as $keyD => $value_date) {
						$total_section_score = $this->AuditDatabaseModel->getSectionWiseScoreValue($value_date->audit_unique_id,$temp_section);
				?>
				<td colspan="2" style="text-align: center;"><b>
					<?php echo $total_section_score ? $total_section_score : ""; ?>
					</b>
				</td>
				<?php
						}
					}
				?>
			</tr>
	    <?php } $temp_section = $value->section_id;$temp_section_name = $value->section_name; } ?>
	    <!-- end scoring section wise -->

		<tr>
			<td class="sticky-col first-col">
				<?=$value->question_name_value ? $value->question_name_value : $value->question_name;?>
			</td>
			<td>
				<?=$value->section_name;?>
			</td>
			<td class="<?=$repeatd_class;?>">
				<?php if($is_repeated_nc_value == "Yes") { ?>

					<a class="ncDetailPopup" data-toggle="modal" data-target="#ncDetailModel<?=$value_d->audit_id;?>" style="text-decoration: underline;cursor: pointer;color:white;">Repeated NC</a>

					<div class="modal fade" id="ncDetailModel<?=$value_d->audit_id;?>" tabindex="-1" role="dialog" aria-hidden="true">
						<div class="modal-dialog" role="document">
							<div class="modal-content">
								<div class="modal-header">
									<h5 class="modal-title">
										NC Detail
									</h5>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close">
										<span aria-hidden="true">
											&times;
										</span>
									</button>
								</div>
								<div class="modal-body">
									<p><strong>Question Name </strong> : <?=$repeated_ncdata->question_name;?> </p>
									<p><strong>Answer </strong> : <?=$repeated_ncdata->answer;?> </p>
									<?php
									$auditedby_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$repeated_ncdata->user_id);
									?>
									<p><strong>Audited By</strong> : <?=$auditedby_data !='' ? $auditedby_data->firstname." ".$auditedby_data->lastname : "";?></p>
									<p><strong>Audited Date</strong> : <?=date("d M, Y h:i A",strtotime($repeated_ncdata->created_at));?></p>
								</div>
								<div class="modal-footer">
									<div style="text-align: left;width: 100%;">
										<strong>Note : </strong> Marked as Repeated NC
									</div>
									<button type="button" class="btn btn-secondary" data-dismiss="modal">
										Close
									</button>
								</div>
							</div>
						</div>
					</div>

				<?php } else { ?>
					<?=$is_repeated_nc_value;?>
				<?php } ?>
			</td>

			<?php
				
				foreach ($list_date as $key1 => $value_date_1) {
					$array_arg = $user_data;
					$array_arg->question_id = $value->question_id;
					$array_arg->audit_unique_id = $value_date_1->audit_unique_id;
					$date_list = $this->AuditDatabaseModel->getChecksheetSubmittedRecordDate($array_arg);
					
					if(!empty($date_list !=''))
					{
						foreach ($date_list as $keyD => $value_d) {

							$deviation_color = $value_d->ans_option_note == "NotOk" ? "deviation_color" : "";
			?>

						<?php if($value_d->ans_option_note == "NotOk") { ?>
							<td colspan="2" style="text-align: center;" class="<?=$deviation_color;?>"><a class="auditAnsDetail" data-toggle="modal" data-target="#action_model<?=$value_d->audit_id;?>" style="text-decoration: underline;cursor: pointer;"><?=isset($value_d->answer) ? $value_d->answer : '';?> <?=isset($value_d->is_scoring_value_comment) && $value_d->is_scoring_value_comment !='' ? ' / '.$value_d->is_scoring_value_comment : '';?></a></td>
						<?php } else { ?>
							<td colspan="2" style="text-align: center;"><?=isset($value_d->answer) ? $value_d->answer : '';?> <?=isset($value_d->is_scoring_value_comment) && $value_d->is_scoring_value_comment !='' ? ' / '.$value_d->is_scoring_value_comment : '';?></td>
						<?php } ?>

						<!-- <td colspan="2" style="text-align: center;" class="<?=$deviation_color;?>"><a href="" class="auditAnsDetail" data-toggle="modal" data-target="#action_model<?=$value_d->audit_id;?>"><?=isset($value_d->answer) ? $value_d->answer : '';?> <?=isset($value_d->is_scoring_value_comment) && $value_d->is_scoring_value_comment !='' ? ' / '.$value_d->is_scoring_value_comment : '';?></a></td> -->

						<div class="modal fade" id="action_model<?=$value_d->audit_id;?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
							<div class="modal-dialog" role="document">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title" id="exampleModalLabel">
											Deviation Detail
										</h5>
										<button type="button" class="close" data-dismiss="modal" aria-label="Close">
											<span aria-hidden="true">
												&times;
											</span>
										</button>
									</div>
									<div class="modal-body">
										<p><strong>Section Name </strong> : <?=$value->section_name;?> </p>
										<p><strong>Question Name </strong> : <?=$value->question_name;?> </p>
										<p><strong>Answer </strong> : <?=$value_d->answer;?> </p>
										<p><strong>Answer Remark</strong> : <?=$value_d->answer_remark;?> </p>
										<p><strong>Comment Value</strong> : <?=$value_d->is_value_comment;?> </p>
										<p><strong>Description</strong> : <?=$value_d->answer_description;?> </p>

										<?php 
											$task_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value_d->task_responsibility_id);
										?>
										<p><strong>Task Assigned</strong> : <?=$task_user !='' ? $task_user->firstname." ".$task_user->lastname : "";?> </p>

										<p><strong>Task Date</strong> : <?=$value_d->task_target_date !='0000-00-00' ? date("d/m/Y",strtotime($value_d->task_target_date)) : '';?> </p>
										<p><strong>Counter Measure</strong> : <?=$value_d->task_counter_measure;?> </p>
										<p><strong>Task Remark</strong> : <?=$value_d->task_remark;?> </p>
										<p><strong>Task Completion Date</strong> : <?=$value_d->task_completion_date !='0000-00-00' ? $value_d->task_completion_date : '';?> </p>
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-secondary" data-dismiss="modal">
											Close
										</button>
									</div>
								</div>
							</div>
						</div>
			<?php
					}

					} else { 

						if($question_data && $question_data->question_status == 1){
							echo "<td colspan='2'>Deactivated Question</td>"; 
						}else{
							echo "<td colspan='2' style='background-color:#dbf4fd;'>Question Not Available</td>";
						}
					}
				}
			?>
		</tr>

		<!-- scoring section wise -->
		<?php if($key+1 == count($audit_list)) { ?>
	    	<tr style="background: lightgrey;">
				<td colspan="1" class="sticky-col first-col"  style="background: lightgrey;"><b>Score (<?=$temp_section_name;?>) </b></td>
				<td></td>
				<td></td>
				<?php
				if($list_date){
					foreach ($list_date as $keyD => $value_date) {
						$total_section_score = $this->AuditDatabaseModel->getSectionWiseScoreValue($value_date->audit_unique_id,$temp_section);
				?>
				<td colspan="2" style="text-align: center;"><b>
					<?php echo $total_section_score ? $total_section_score : ""; ?>
					</b>
				</td>
				<?php
						}
					}
				?>
			</tr>
	    <?php } ?>
	    <!-- end scoring section wise -->

		<?php
			}
		?>

		<tr>
			<td colspan="1" class="sticky-col first-col"><b>Total Count</b></td>
			<td></td>
			<td></td>
			<?php
			if($list_date !=''){
				foreach ($list_date as $key => $value) {
					$total_count = $this->AuditDatabaseModel->getAnswerValueFromAudit($value->audit_unique_id);
			?>
			<td colspan="2" style="text-align: center;">
				<b>
				<?=$total_count;?> 
				</b>
			</td>
			<?php
					}
				}
			?>
		</tr>

		<?php 
			}else{
		?>
			No record found.
		<?php
			}
		?>
	</tbody>
</table>
</div>

<script src="https://cdn.jsdelivr.net/gh/linways/table-to-excel@v1.0.4/dist/tableToExcel.js"></script>
<script type="text/javascript">

	function exportReportToExcel() {
	  let table = document.getElementsByTagName("table"); // you can use document.getElementById('tableId') as well by providing id to the table tag
	  TableToExcel.convert(table[0], { // html code may contain multiple tables so here we are refering to 1st table tag
	    name: `techfiles_report.xlsx`, // fileName you could use any name
	    sheet: {
	      name: 'TechFiles Report' // sheetName
	    }
	  });
	}

	function fnExcelReport()
	{
		//https://stackoverflow.com/questions/22317951/export-html-table-data-to-excel-using-javascript-jquery-is-not-working-properl

	    var tab_text="<table border='2px'><tr bgcolor='#87AFC6'>";
	    var textRange; var j=0;
	    tab = document.getElementById('sample_1'); // id of table
	    
	    for(j = 0 ; j < tab.rows.length ; j++) 
	    {     
	        tab_text=tab_text+tab.rows[j].innerHTML+"</tr>";
	        //tab_text=tab_text+"</tr>";
	    }

	    tab_text=tab_text+"</table>";
	    tab_text= tab_text.replace(/<A[^>]*>|<\/A>/g, "");//remove if u want links in your table
	    tab_text= tab_text.replace(/<img[^>]*>/gi,""); // remove if u want images in your table
	    tab_text= tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

	    var ua = window.navigator.userAgent;
	    var msie = ua.indexOf("MSIE "); 

	    if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./))      // If Internet Explorer
	    {
	        txtArea1.document.open("txt/html","replace");
	        txtArea1.document.write(tab_text);
	        txtArea1.document.close();
	        txtArea1.focus(); 
	        sa=txtArea1.document.execCommand("SaveAs",true,"TechFiles.xls");
	    }  
	    else                 //other browser not tested on IE 11
	        sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));  

	    return (sa);
	}
</script>