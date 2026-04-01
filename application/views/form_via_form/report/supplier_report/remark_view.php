
<style type="text/css">
	#sample_2 > thead{
		background: rgb(30,62,158) !important;
		color: white;
	}
	.custom-excel-btn{
		background: rgb(30, 62, 158) !important;
    	color: white !important;
	}
</style>
<div class="m-portlet__body">
	<div class="row">
		<div class="col-md-12">
			<input type="hidden" name="add_idArr"  id="add_idArr" >
			<input type="hidden" name="remove_idArr"  id="remove_idArr" > 
			<input type="hidden" name="add_fvf_main_audit_id" id="add_fvf_main_audit_id" >
			<input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $fvf_main_form_id ?>"> <!-- @maulik@20092024 - ##sendObservationsBOT -->
			<?php
				$defaultCheckArr = array();
				foreach ($sectiondata as $key => $value):
			
					$array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
					$questions_answer = $this->FormViaFormReportModel->getMainAuditReportRemarksSectionQuestionanswers($array_sect);

					//print_r($questions_answer)
					foreach ($questions_answer as $keyQ => $value_q):
						$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value_q->fvf_main_field_id),"fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
						if($value_q->answer_remark != '') {  
							
							if($value_q->is_remark_checked == 0  || $value_q->is_remark_checked ==1) {
							$defaultCheckArr[] = $value_q->fvf_main_ans_id;
						}
							
						?>
						
						<?php
					}
					endforeach;
				?>
			<?php
				endforeach;
			?>
			<?php $defaultArr = implode(',', $defaultCheckArr); ?>
			<input type="hidden" name="defaultCheckArr" value="<?php echo $defaultArr; ?>">
			<table id="sample_2" class="table table-bordered resourceTbl mb-0" style="width: 100% !important;">
				<thead>
					<tr>
						<th>Section Name</th>
						<th>Observation</th>
						<th>SAP</th>
					</tr>
				</thead>
				<tbody>
					<?php

						$isAnyPendingSap = 0;//@kiran@11102024

						//$defaultCheckArr = array();
						foreach ($sectiondata as $key => $value):
					
							$array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
							$questions_answer = $this->FormViaFormReportModel->getMainAuditReportRemarksSectionQuestionanswers($array_sect);

							//print_r($questions_answer)
							foreach ($questions_answer as $keyQ => $value_q):
								$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value_q->fvf_main_field_id),"fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
								if($value_q->answer_remark != '') {  
									
									//@kiran@11102024
									if($value_q->is_remark_checked == 0){
										$isAnyPendingSap = 1;
									}

								?>

							<tr>
								<td><?=($value->fvf_section_name ?? '');?></td> <!-- $value_q->fvf_main_ans_id; -->
								<td><?=$value_q->answer_remark;?></td>
								<td><input type="checkbox" id="is_defaultans_accept" onchange="chnageRemarkStatus('<?php echo $value_q->fvf_main_ans_id; ?>',this)" name="is_defaultans_accept" class="checkbox" <?= $value_q->is_remark_checked == 0  || $value_q->is_remark_checked ==1 ? "checked" : " ";?>></td>
							</tr>
						<?php
							}
							endforeach;
						?>
					<?php
						endforeach;
					?>


					<?php
						foreach ($sub_audits as $key => $value) {

					?>
						<tr style="background: #10ABD7 !important;color:white">
							<th class="borderremove"><?=$value->fvf_sub_form_name;?></th>
						</tr>

						<tr>
							<th class="questiontd">Remark</th>
							
						</tr>
							
					<?php 
						$sub_formdata = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id));
						foreach ($sub_formdata as $keyQ => $value_q){
							if($value_q->answer_remark != '') {
					?>
						
						<tr>
							
							<td><?=$value_q->answer_remark;?></td>
							
						</tr>
					<?php }
							}
						}
					?>

				</tbody>
			</table>
		</div>
	</div>
</div>
<div class="m-portlet__foot m-portlet__foot--fit">
	<div class="m-form__actions">
		<div class="row">
			<div class="col-12">
				<?php if(!empty($sectiondata) && count($sectiondata) > 0) : ?>
					<?php if($isAnyPendingSap == 1 && $main_audit->is_draft_save == 0): ?>
						<button type="button" id="send_observations" class="btn btn-warning">
							Save And Send Observations To SAP 
						</button>
					<?php endif;?>
				<?php endif;?>
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
			</div>
		</div>
	</div>
</div>
<!-- <div class="modal-footer"> -->
	<!-- <button type="button" id="testSAP" onclick="SAPSend('<?=$fvf_main_audit_id;?>')" class="btn btn-blueButton ">Test SAP</button> -->
	&nbsp;&nbsp;&nbsp;&nbsp;
	<!-- <button type="button" id="idar" class="btn btn-primary">Save</button> -->
     &nbsp;&nbsp;&nbsp;&nbsp;
    <?php // if($main_audit->is_draft_save == 0 && $main_audit->approve_status == 1) : ?>
		<?php // if(!empty($sectiondata) && count($sectiondata) > 0) : ?>
			<!-- <button type="button" id="send_detail" onclick="mqtt()" class="btn btn-warning">
				Save And Send Observations To SAP 
			</button> -->
			<!-- @maulik@20092024 - ##sendObservationsBOT -->
			<!-- <button type="button" id="send_detail" onclick="sendObservationsBOT('<?=$fvf_main_audit_id;?>', '<?=$fvf_main_form_id;?>')" class="btn btn-warning">
				Save And Send Observations To SAP 
			</button> -->
			<!-- @maulik@11-10-2024 - ## new change in supplier audit report - remove test sap and save button -->
			<!-- @maulik@23-01-2025 - ## Send observation button show only completed audits not in draft audits -->
			<?php // if($isAnyPendingSap == 1 && $main_audit->is_draft_save == 0):?>
			<!-- <button type="button" id="send_observations" class="btn btn-warning">
				Save And Send Observations To SAP 
			</button> -->
			<?php // endif;?>
		<?php // endif;?>
    <?php // endif;?>
    <!-- <a href="https://<?=HERO_URL?>/getApi/getApi_new.php" target="_blank">
	<button type="button" class="btn btn-warning">
        Send SAP    
    </button>
    </a>
    &nbsp;&nbsp;&nbsp;&nbsp;
	<button type="button" id="idar" class="btn btn-primary">
        Save    
    </button> -->
    <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">
        Close
    </button> -->
<!-- </div> -->
<script type="text/javascript">
	// $('#sample_2').DataTable( {
    //     dom: 'Bfrtip',
    //     order: [],
    //     buttons: [
    //         {extend: 'excel', text: 'Export to Excel'}	//'excel'
    //     ],
    // } );

	$('#sample_2').dataTable({
		"paging":    false,
		"ordering":  false,
		"info":      false,
		"searching": false,
		"dom": 'Bfrtip', // <--- This is the missing piece
		"buttons": [
			{
				extend: 'excel', 
				text: 'Excel',
				className: 'btn btn-success custom-excel-btn', // Optional: adds styling
				init: function(api, node, config) {
					$(node).css({
						'background-color': 'rgb(30, 62, 158) !important',
						'color': 'white !important',
						'border': 'none',
						'padding': '8px 15px',
						'border-radius': '4px',
						'font-weight': 'bold'
					});
				}
			}
		]
	});
</script>

<style type="text/css">
	.custom-excel-btn{
		background: rgb(30, 62, 158) !important;
    	color: white !important;
	}
</style>

<!-- <script type="text/javascript">

  var idArr = []; var popArr = [];


	function chnageRemarkStatus(fvf_main_ans_id, thisid){
        
         var is_remark_checked;
         var is_checked_status = $(thisid).is(':checked');

         if(is_checked_status == true){
         	 idArr.push(fvf_main_ans_id);
         }else{
         	 idArr.pop(fvf_main_ans_id);
         	 popArr.push(fvf_main_ans_id);
         }
         $("#add_idArr").val(idArr);

         $("#remove_idArr").val(popArr);
     }

	//@kiran@04092024
    $('#idar').on('click',function(e){
		e.preventDefault();
		var add_idArr = $('input[name=add_idArr').val();
		var remove_idArr = $('input[name=remove_idArr').val();
		var defaultCheckArr = $('input[name=defaultCheckArr').val();
		$.ajax({
            type:'post',
            url: site_url+'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
            data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
            success:function(response){
				$("#consumption_model").modal('hide');
            }
	    });
	});
</script> -->

<script type="text/javascript">
	// @maulik@10102024 - ##sendObservationsBOTSupplierAuditReport new change
	$('#send_observations').on('click', function(e)
	{
		e.preventDefault();
		var fvf_main_audit_id = '<?=$fvf_main_audit_id;?>';
		var fvf_main_form_id = '<?=$fvf_main_form_id;?>';

		// Proceed with sending observations if all are not checked
		var add_idArr = $('input[name=add_idArr]').val();
		var remove_idArr = $('input[name=remove_idArr]').val();
		var defaultCheckArr = $('input[name=defaultCheckArr]').val();
		
		$.ajax({
			type:'post',
			url: site_url + 'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
			data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
			success:function(response){
				sendObservationsBOT(fvf_main_audit_id, fvf_main_form_id);
			}
		});
	});
</script>

<!-- @maulik@20092024 - ##sendObservationsBOTSupplierAuditReport -->
<script type="text/javascript">
	var idArr = []; var popArr = [];
	function chnageRemarkStatus(fvf_main_ans_id, thisid){
		var is_remark_checked;
		var is_checked_status = $(thisid).is(':checked');
		if(is_checked_status == true){
			idArr.push(fvf_main_ans_id);
		}else{
		idArr.pop(fvf_main_ans_id);
			popArr.push(fvf_main_ans_id);
		}
		$("#add_idArr").val(idArr);
		$("#remove_idArr").val(popArr);
    }
	function sendObservationsBOT(fvf_main_audit_id, fvf_main_form_id){
		var add_idArr = $('input[name=add_idArr').val();
		var remove_idArr = $('input[name=remove_idArr').val();
		var defaultCheckArr = $('input[name=defaultCheckArr').val();

		$.ajax({
			type:'post',
			url: site_url+'admin/form_via_form/FormViaFormReportController/callBotToSendObservation',
			data:{
				"audit_id": fvf_main_audit_id,
				"form_id": fvf_main_form_id,
				add_idArr:add_idArr, 
				remove_idArr:remove_idArr, 
				defaultCheckArr:defaultCheckArr,
				type:"checking",
				fvf_main_audit_id:fvf_main_audit_id
			},
			success:function(response){
				Swal.fire("Success!", "Data Send To Sap Successfully.", "success");
				$("#consumption_model").modal('hide');
			}
		});
	}
</script>
<!-- end -->

<!-- @maulik@10102024 - ##sendObservationsBOTSupplierAuditReport new change -->
<script type="text/javascript">
	//Code commented by @kiran@11102024 : 5:34pm
	// $(document).ready(function() {
	// 	var fvf_main_audit_id = '<?=$fvf_main_audit_id;?>';
		
	// 	// Check if all remarks are set to 1 on page load
	// 	$.ajax({
	// 		type: 'post',
	// 		url: site_url + 'admin/form_via_form/FormViaFormReportController/checkAllRemarksStatus',
	// 		data: { fvf_main_audit_id: fvf_main_audit_id },
	// 		success: function(response) {
	// 			var res = JSON.parse(response);
	// 			console.log('res',res)
	// 			if (res.allChecked) {
	// 				$('#send_observations').attr('disabled', true);
	// 			}
	// 		}
	// 	});
	// });
</script>