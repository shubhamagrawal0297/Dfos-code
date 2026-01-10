<!-- //@kiran@28082024#labauditreport -->
<div class="modal-body">
	<style tpe="text/css">
		#sample_2 > thead{
			background: rgb(30,62,158) !important;
	    	color: white;
		}
	</style>
	<input type="hidden" name="add_idArr"  id="add_idArr" >
	<input type="hidden" name="remove_idArr"  id="remove_idArr" > 
	<input type="hidden" name="add_fvf_main_audit_id" id="add_fvf_main_audit_id" >
	<input type="hidden" name="fvf_main_form_id" id="fvf_main_form_id" value="<?= $fvf_main_form_id ?>"> 
	<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
		<thead>
			<tr>
				<th>Section Name</th>
				<th>Observation</th>
				<!-- <th>SAP</th> -->
			</tr>
		</thead>
		<tbody>
			<?php
				foreach ($sectiondata as $key => $value) 
				{
					//@kiran@04102024#labauditreportchanges - Remarks of Non-Confiorming & Needs Improvement to be shown. &  In sections if the remarks is same in multiple questions all the remarks to be shown.
					$questions_answer = [];
					$this->db->select('ans.fvf_main_ans_id,ans.answer_remark,ans.is_remark_checked,ans.fvf_section_name,ans.fvf_main_field_type,qn.fvf_main_field_info,qn.fvf_main_field_info2,qn.fvf_main_field_info3,qnop.is_option_remark_required');
					$this->db->from('form_via_form_main_audit_answers ans');
					$this->db->join('form_via_form_main_fields qn','ans.fvf_main_field_id = qn.fvf_main_field_id');
					$this->db->join('form_via_form_main_field_options qnop','qn.fvf_main_field_id = qnop.fvf_main_field_id AND qnop.fvf_main_field_option_id = ans.fvf_main_field_option_id','LEFT');
					$this->db->where('ans.fvf_main_audit_id',$fvf_main_audit_id);
					$this->db->where('ans.fvf_section_id',$value->fvf_section_id);
					$this->db->where('ans.deleted_at','0000-00-00 00:00:00');
					$this->db->where("ans.answer_remark !=",'');
					$this->db->where("qnop.is_option_remark_required",1);
					$qnQuery = $this->db->get();
					if($qnQuery->num_rows() > 0){
						$questions_answer = $qnQuery->result();
					}
					//End

					foreach ($questions_answer as $keyQ => $value_q) {
						
						if($value_q->is_remark_checked == 0  || $value_q->is_remark_checked ==1) {
							$defaultCheckArr[] = $value_q->fvf_main_ans_id;
						}
				?>
					<tr>
						<td><?=($value->fvf_section_name ?? '');?></td>
						<td><?=$value_q->answer_remark;?></td>
						<!-- <td><input type="checkbox" id="is_defaultans_accept" onchange="chnageRemarkStatus('<?php echo $value_q->fvf_main_ans_id; ?>',this)" name="is_defaultans_accept" class="checkbox" <?= $value_q->is_remark_checked == 0  || $value_q->is_remark_checked ==1 ? "checked" : " ";?>></td> -->
					</tr>
				<?php
				}
				?>
			<?php
				}
			?>
		</tbody>
	</table>
	<!-- @maulik@20092024 - ##sendObservationsBOTLabAuditReport -->
	<?php $defaultArr = implode(',', $defaultCheckArr); ?>
	<input type="hidden" name="defaultCheckArr" value="<?php echo $defaultArr; ?>">
</div>
<div class="modal-footer">
	<!-- <button type="button" id="testSAP" onclick="SAPSend('<?=$fvf_main_audit_id;?>')" class="btn btn-blueButton ">Test SAP</button> -->
	&nbsp;&nbsp;&nbsp;&nbsp;
	<!-- <button type="button" id="idar" class="btn btn-primary">Save</button> -->
     &nbsp;&nbsp;&nbsp;&nbsp;
	<?php if(!empty($sectiondata) && count($sectiondata) > 0) : ?>
		<!-- @maulik@27092024 - ##sendObservationsBOTLabAuditReport -->
		<!-- @kiran@04102024#labauditreportchanges - Feature - Lab Reports Changes (Save & Send observation to SAP to be shown when the audit is approved.) -->
		<?php if($main_audit->approve_status == 1):?>
			<button type="button" id="send_observations" class="btn btn-warning">
				Send Observations To SAP 
			</button>
		<?php endif;?>
	<?php endif;?>
</div>
<script type="text/javascript">
	$('#sample_2').DataTable( {
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    } );
</script>

<script type="text/javascript">
  	// var idArr = []; var popArr = [];
	// function chnageRemarkStatus(fvf_main_ans_id, thisid){
    //      var is_remark_checked;
    //      var is_checked_status = $(thisid).is(':checked');
    //      if(is_checked_status == true){
    //      	 idArr.push(fvf_main_ans_id);
    //      }else{
    //      	 idArr.pop(fvf_main_ans_id);
    //      	 popArr.push(fvf_main_ans_id);
    //      }
    //      $("#add_idArr").val(idArr);
    //      $("#remove_idArr").val(popArr);
    // }
	//@kiran@04092024
    // $('#idar').on('click',function(e){
	// 	e.preventDefault();
	// 	var add_idArr = $('input[name=add_idArr').val();
	// 	var remove_idArr = $('input[name=remove_idArr').val();
	// 	var defaultCheckArr = $('input[name=defaultCheckArr').val();
	// 	$.ajax({
    //         type:'post',
    //         url: site_url+'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
    //         data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
    //         success:function(response){
	// 			$("#consumption_model").modal('hide');
    //         }
	//     });
	// });

	// $('#send_observations').on('click', function(e){
	// 	e.preventDefault();
	// 	var add_idArr = $('input[name=add_idArr').val();
	// 	var remove_idArr = $('input[name=remove_idArr').val();
	// 	var defaultCheckArr = $('input[name=defaultCheckArr').val();
	// 	var fvf_main_audit_id = '<?=$fvf_main_audit_id;?>';
	// 	var fvf_main_form_id = '<?=$fvf_main_form_id;?>';
	// 	$.ajax({
    //         type:'post',
    //         url: site_url+'admin/form_via_form/FormViaFormReportController/remarkViewStatus',
    //         data: { add_idArr:add_idArr, remove_idArr:remove_idArr, defaultCheckArr:defaultCheckArr },
    //         success:function(response){
	// 			sendObservationsBOTLabAuditReport(fvf_main_audit_id, fvf_main_form_id);
	// 			// $("#consumption_model").modal('hide');
    //         }
	//     });
	// });
	// @maulik@10102024 - ##sendObservationsBOTLabAuditReport new change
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
				sendObservationsBOTLabAuditReport(fvf_main_audit_id, fvf_main_form_id);
			}
		});
	});
</script>

<!-- @maulik@20092024 - ##sendObservationsBOTLabAuditReport -->
<script type="text/javascript">
	function sendObservationsBOTLabAuditReport(fvf_main_audit_id, fvf_main_form_id){	
		var add_idArr = $('input[name=add_idArr').val();
		var remove_idArr = $('input[name=remove_idArr').val();
		var defaultCheckArr = $('input[name=defaultCheckArr').val();
		$.ajax({
			type:'post',
			url: site_url+'admin/form_via_form/FormViaFormReportController/callBotToSendObservationLabAudit',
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
<!-- @maulik@10102024 - ##sendObservationsBOTLabAuditReport new change -->
<script type="text/javascript">
	$(document).ready(function() {
		var fvf_main_audit_id = '<?=$fvf_main_audit_id;?>';
		
		// Check if all remarks are set to 1 on page load
		$.ajax({
			type: 'post',
			url: site_url + 'admin/form_via_form/FormViaFormReportController/checkAllRemarksStatus',
			data: { fvf_main_audit_id: fvf_main_audit_id },
			success: function(response) {
				var res = JSON.parse(response);
				console.log('res',res)
				if (res.allChecked) {
					$('#send_observations').attr('disabled', true);
				}
			}
		});
	});
</script>