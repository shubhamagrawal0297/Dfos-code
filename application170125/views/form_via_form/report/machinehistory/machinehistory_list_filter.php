<table id="sample_1" class="table-responsive table-bordered display nowrap" style="width:100%">
	<thead>
		<tr>
			<th>
				Date
			</th>
			<th>
				Type Of Activity
			</th>
			<th>
				Form Name
			</th>
			<th>
				Machine Name
			</th>
			<th>
				Problem
			</th>
			<th>
				Action Taken
			</th>
			<th>
				Corrective Action
			</th>
			<th>
				Root Cause
			</th>
			<th>
				Part / Consumable Replaced
			</th>
			<th>
				Spare Cost
			</th>
			<th>
				Attended by
			</th>
			<th>
				Slip Recd
			</th>
			<th>
				Handed over
			</th>
			<th>
				Total B/D Time
			</th>
			<th>
				Work done Sign
			</th>
		</tr>
	</thead>
	<tbody>
	<?php
		foreach ($audit_list as $key => $value) {
			
			$module_data = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$value->module_id);
			
			$mainq_answer = "";
			$nc_status = "";
			$corrective_action = "";
			$rootcause = "N/A";
			$spare_partused = "";
			$spare_partused_cost = "";
			$attended_by = "";
			$approved_by = "";
			$workdone_sign = "";

			if($value->module_id == $breakdown_module_id){
				
				$array_q = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"fvf_main_field_id"=>$mainform_field_problem_desc_id);
				$mainq_data = $this->FormViaFormReportModel->getMachineHistoryBreakdownMainQuestionAnswer($array_q);
				$mainq_answer = $mainq_data->answer;
				
				$nc_status = $this->FormViaFormMainModel->checkTaskStatus($value->fvf_main_audit_id);

				$array_s = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"fvf_sub_form_id"=>$subform_closure_id,"fvf_sub_field_id"=>$subform_closure_field_id);
				$subform_closurdata = $this->FormViaFormReportModel->getMachineHistorySubformData($array_s);
				$corrective_action = $subform_closurdata ? $subform_closurdata->answer : "";

				$array_s['fvf_sub_form_id'] = $subform_capa_id;
				$array_s['fvf_sub_field_id'] = $subform_capa_field_id;
				$subform_capadata = $this->FormViaFormReportModel->getMachineHistorySubformData($array_s);
				$rootcause = $subform_capadata ? $subform_capadata->answer : "";

				$array_s = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"fvf_sub_form_id"=>$subform_closure_id,"fvf_sub_field_id"=>$subform_closure_sparepart_field_id);
				$subform_spare_prtused = $this->FormViaFormReportModel->getMachineHistorySubformData($array_s);
				$spare_partused = $subform_spare_prtused ? $subform_spare_prtused->answer : "";

				if($subform_spare_prtused){
                	$array_mt = array("material_name"=>$subform_spare_prtused->answer);
                	$materials_data = $this->FormViaFormReportModel->getMachineHistoryMaterialDataFromName($array_mt);
                	$spare_partused_cost = $materials_data ? $materials_data->material_cost : "";
                }

				$lastnc_data = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
				$attended_by = $lastnc_data ? $lastnc_data->closed_by : "";
				$workdone_sign = $lastnc_data ? $lastnc_data->closed_by : "";

			}

			if($value->module_id == $maintance_module_id){

				$array_q = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"option_name"=>$maintenance_option_name_label);
				$mainq_data = $this->FormViaFormReportModel->getMachineHistoryMaintenanceMainQuestionAnswer($array_q);
				$mainq_answer = $mainq_data->fvf_main_field_name;

				$nc_status = "Closed";

				$user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $attended_by = $user_data ? $user_data->firstname." ".$user_data->lastname : "";

                $lastnc_data = "";

                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);
                $workdone_sign = $user_data ? $user_data->firstname." ".$user_data->lastname : "";

                if($mainq_data){
	                $array_cat = array("fvf_main_ans_id"=>$mainq_data->fvf_main_ans_id);
	                $corrective_action_data = $this->FormViaFormReportModel->getMachineHistoryMaitenanceCorrectiveActionData($array_cat);
	                if($corrective_action_data){
		                
		                $corrective_action = $corrective_action_data->fvf_main_op_quest_answer == 'Repaired' ? "Repaired" : "Replace";

		                $spare_partused = $corrective_action_data ? $corrective_action_data->fvf_main_op_quest_answer : "";

		                $array_mt = array("material_name"=>$spare_partused);
		                $materials_data = $this->FormViaFormReportModel->getMachineHistoryMaterialDataFromName($array_mt);
		                $spare_partused_cost = $materials_data ? $materials_data->material_cost : "";
	                }
                }

			}

			/*$question_machine = "Machine Number & Name";
			$array_m = array("question_name"=>$question_machine,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
			$machine_question_data = $this->FormViaFormReportModel->getMachineHistoryMachineQuestionData($array_m);
			$machine_name = $machine_question_data ? $machine_question_data->answer : "";*/
			$machine_name = "";
			if($value->resource_id){
	            $resource_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->resource_id);
	            $machine_name = $resource_data ? $resource_data->location_name : "";
	        }
			
	?>
		<tr>
			<td><?=date("d/m/Y h:i A",strtotime($value->created_at));?></td>
			<td><?=$module_data->module_name;?></td>
			<td><?=$value->fvf_main_form_name;?></td>
			<td><?=$machine_name;?></td>
			<td><?=$mainq_answer;?></td>
			<td><?=$nc_status;?></td>
			<td><?=$corrective_action;?></td>
			<td><?=$rootcause;?></td>
			<td><?=$spare_partused;?></td>
			<td><?=$spare_partused_cost;?></td>
			<td><?=$attended_by;?></td>
			<td><?=date("h:i A",strtotime($value->created_at));?></td>
			<td><?=$lastnc_data ? date("h:i A",strtotime($lastnc_data->task_completion_at)) : "";?></td>
			<td>
				<?php
					if($lastnc_data && $lastnc_data->task_completion_at){
						$diff_seconds = strtotime($lastnc_data->task_completion_at) - strtotime($value->created_at);
						$array_format = array("seconds"=>$diff_seconds);
						$time_diff = $this->Sitefunction->convertSecondsToFormats($array_format);
						echo $time_diff;
					}
				?>
			</td>
			<td><?=$workdone_sign;?></td>
		</tr>
	<?php
		}
	?>
	</tbody>
</table>

<script type="text/javascript">
	$('#sample_1').dataTable({
        dom: 'Bfrtip',
        order: [],
        buttons: [
            {extend: 'excel', text: 'Export to Excel'}	//'excel'
        ],
    });
</script>