<?php if($typefilter == 'Date') { ?>
	<style type="text/css">
		.monthFilterDiv{
			display: none;
		}
	</style>
<?php }else{ ?>
	<style type="text/css">
		.monthFilterDiv{
			display: inline-flex;
		}
	</style>
<?php } ?>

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

<div class="form-group">
	<br>
	<button rel="Date" class="btn success typeFilter<?=$typefilter == 'Date' ? ' BtnActive' : '';?> ">Today</button>
	<button rel="Month" class="btn primary typeFilter<?=$typefilter == 'Month' ? ' BtnActive' : '';?>">Monthly</button>
</div>

<!--  export as excel  -->
<iframe id="txtArea1" style="display:none"></iframe>
<button id="btnExport" class="dt-button buttons-excel buttons-html5" onclick="fnExcelReport();"> Export </button>
<!--  end  -->

<div class="table-responsive">
<table class="table table-striped table-bordered table-hover" id="sample_1" width="100%">
	<thead>
		<tr class="dateTR">
			<th rowspan="2" style="background: #00A6D9 !important;">Question Name</th>
			<th rowspan="2" style="background: #00A6D9 !important;">Section Name</th>
			<th rowspan="2" style="background: #00A6D9 !important;">Is Repeated NC</th>
			<?php
			
			$array_arg = array("checksheet_id"=>$checksheet_id,"month"=>$month,"location_id"=>$location_id,"department_id"=>$department_id,"year"=>$year);
			$date_list = $this->ChecksheetAuditModel->getChecksheetSubmittedRecordDate($array_arg);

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
			<td colspan="3">Deviation Status</td>
			<?php
				foreach ($list_date as $key => $value) {
					$audit_deviation_status = $this->ChecksheetAuditModel->checkAuditNotOkStatus($value->audit_unique_id);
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

			if($audit_list !=''){

				foreach ($audit_list as $key => $value) {

					$repeated_ncdata = $this->ChecksheetAuditModel->checkIsRepeatedNCQuestion($value->question_id);
					$is_repeated_nc_value = $repeated_ncdata !='' ? "Yes" : "No";
					$repeatd_class = $is_repeated_nc_value == "Yes" ? "yes_repeated_nc" : "";
		?>
		<tr>
			<td>
				<?=$value->question_name_value ? $value->question_name_value : $value->question_name;?>
			</td>
			<td>
				<?=$value->section_name;?>
			</td>
			<td class="<?=$repeatd_class;?>">
				<?php if($is_repeated_nc_value == "Yes") { ?>

					<a class="ncDetailPopup" data-toggle="modal" data-target="#ncDetailModel<?=$value_d->audit_id;?>" style="text-decoration: underline;cursor: pointer;"><?=$is_repeated_nc_value;?></a>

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

					$array_arg = array("checksheet_id"=>$checksheet_id,"month"=>$month,"question_id"=>$value->question_id,"audit_unique_id"=>$value_date_1->audit_unique_id,"location_id"=>$location_id);
					$date_list = $this->ChecksheetAuditModel->getChecksheetSubmittedRecordDate($array_arg);
					
					if(!empty($date_list !=''))
					{
						foreach ($date_list as $key => $value_d) {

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

					} else { echo "<td colspan='2'></td>"; }
				}
			?>
		</tr>
		<?php
			}
		?>

		<tr>
			<td colspan="2"><b>Total Score</b></td>
			<?php
			if($list_date !=''){
				foreach ($list_date as $key => $value) {
					$total_score_max = $this->ChecksheetAuditModel->getOutOfValueOfTotalScore($value->audit_unique_id);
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


<script type="text/javascript">
    $('#sample_1').DataTable( {
        order: [],
        dom: 'lBfrtip',
        "scrollX": true,
        paging:false,
        ordering:false,
        /*buttons: [
	        {
	            extend: 'excel',
	            text: 'Export',
	            key: {
	                key: 'p',
	                altkey: true
	            }
	        }
	    ],*/
	    /*fixedHeader: {
		    header: true,
		    footer: true
		}*/
    } );
</script>

<script type="text/javascript">
	$('.typeFilter').on('click',function(e){
	    e.preventDefault();
	    var typefilter = $(this).attr("rel");
	    var month = $(".monthAuditFilter option:selected").val();
	    var checksheet_id = $(".btnChecksheetActive").attr("rel");
	    if(typefilter !='')
	    {
	        $.ajax({
	            type: 'GET',
	            url: site_url+"admin/audit/ChecksheetAuditController/auditDetailFilterMonth",
	            data : {month:month,checksheet_id:checksheet_id,typefilter:typefilter},
	            success: function (data)
	            {
	                $("#filter_div").html(data);
	            }
	        });
	    }
	}); 
</script>

<script type="text/javascript">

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