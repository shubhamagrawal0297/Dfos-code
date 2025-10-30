<div class="modal-body">
	<style type="text/css">
		#sample_2 > thead{
			background: rgb(30,62,158) !important;
	    	color: white;
		}
		#sample_2 td,#sample_2 th{
			padding: 10px !important;
		}
	</style>

	<input type="hidden" name="add_idArr"  id="add_idArr" >
	<input type="hidden" name="remove_idArr"  id="remove_idArr" > 
	<input type="hidden" name="add_fvf_main_audit_id" id="add_fvf_main_audit_id" >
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
	<table id="sample_2" class="table-bordered display nowrap" style="width:100%">
		<thead>
			<tr>
				<th>Section Name</th>
				<th>Observation</th>
				<th>SAP</th>
			</tr>
		</thead>
		<tbody>
			<?php


			    //$defaultCheckArr = array();
				foreach ($sectiondata as $key => $value):
			
					$array_sect = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value->fvf_section_id);
					$questions_answer = $this->FormViaFormReportModel->getMainAuditReportRemarksSectionQuestionanswers($array_sect);

					//print_r($questions_answer)
					foreach ($questions_answer as $keyQ => $value_q):
						$question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value_q->fvf_main_field_id),"fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3")[0] ?? "";
						if($value_q->answer_remark != '') {  
	                      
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
<div class="modal-footer">
	<button type="button" id="idar" class="btn btn-primary">Save</button>
     &nbsp;&nbsp;&nbsp;&nbsp;
    <?php if($main_audit->is_draft_save == 0 && $main_audit->approve_status == 1) : ?>
	<button type="button" id="send_detail" onclick="mqtt()" class="btn btn-warning">
    	Save And Send Observations To SAP    
    </button>
    <?php endif;?>
    <!-- <a href="https://dfos.azurewebsites.net/getApi/getApi_new.php" target="_blank">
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
</div>
<script type="text/javascript">
	// $('#sample_2').DataTable( {
    //     dom: 'Bfrtip',
    //     order: [],
    //     buttons: [
    //         {extend: 'excel', text: 'Export to Excel'}	//'excel'
    //     ],
    // } );
</script>

<script type="text/javascript">

	function updateButtonState() {
		var checkedCount = $('.checkbox:checked').length; // Count checked checkboxes
		// alert(checkedCount);
		// $('#send_detail').prop('disabled', checkedCount === 0); // Enable/disable button based on checked count
		if (checkedCount === 0) {
			$('#send_detail').hide(); // Hide button if no checkboxes are checked
		} else {
			$('#send_detail').show(); // Show button if at least one checkbox is checked
		}
	}
	$(document).ready(function() {
		// Call the function initially to set the initial state of the button
		updateButtonState();
	});

  var idArr = []; var popArr = [];


	function chnageRemarkStatus(fvf_main_ans_id, thisid){
        updateButtonState();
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
</script>