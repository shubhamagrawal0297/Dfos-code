<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormCronJobNewController extends CI_Controller {

	public function __construct(){
        //error_reporting(E_ALL);
		//ini_set('display_errors', '1');
        parent::__construct();
    }

    public function auditStatusSecondaryForm(){

    	return false;
    	
    	//cronjob/formviaform/secondary-ifblock-status
    	//Run every 2 minutes

    	$fromdate = date('Y-m-d H:i:s', strtotime('-2 minutes'));
		$todate = date('Y-m-d H:i:s');

		$this->db->select('fvf_main_form_id,fvf_main_audit_id,is_secondary_audit,linked_mainaudit_id');
		$this->db->from('form_via_form_main_audits');
		$this->db->where("nc_id",NULL);
		$this->db->where('deleted_at', '0000-00-00 00:00:00');
		$this->db->where('is_draft_save', 0);
		$this->db->where('updated_at >=', $fromdate);
		$this->db->where('updated_at <=', $todate);
		$auditquery = $this->db->get();
		if ($auditquery->num_rows() === 0) {
		    return false;
		}
		$audits = $auditquery->result();

		foreach($audits as $audit_data):

			//@kiran@14082023 - Update cron-status
			$this->db->where('fvf_main_audit_id', $audit_data->fvf_main_audit_id);
    		$this->db->update('form_via_form_main_audits', ['ifblock_cron_status'=>1]);
    		//End

			$form_id = $audit_data->fvf_main_form_id;
			$audit_data->audit_id = $audit_data->fvf_main_audit_id;
	        if($audit_data->is_secondary_audit == 1):
	        	$linkFormData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit_data->fvf_main_form_id),"linked_main_form")[0] ?? "";
	        	$form_id = $linkFormData->linked_main_form;
	        	$audit_data->audit_id = $audit_data->linked_mainaudit_id;
	        endif;

			$this->db->select("id,left_form_id,right_form_id,left_form_type,question_id,answer_value,operator,unique_id,if_block_users");
	        $this->db->where("form_id",$form_id);
	        $res = $this->db->get("form_via_form_if_blocks");
	        if (!$res->num_rows() > 0):
	            continue;
	        endif;
	        $condtion_res = $res->result();
	        $conditions = array();
	        foreach($condtion_res as $keyc => $cnd):
	        	$conditions[$cnd->right_form_id][$cnd->unique_id][] = $cnd;
	        endforeach;
	        
			$formq = $this->db->query("SELECT fvf_main_form_id,fvf_main_form_name FROM form_via_form_main_forms WHERE deleted_at = '0000-00-00 00:00:00' AND (linked_main_form = ".$form_id.") AND fvf_main_form_id NOT IN (SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE linked_mainaudit_id = ".$audit_data->audit_id." AND deleted_at = '0000-00-00 00:00:00')");
			if (!$formq->num_rows() > 0):
	            continue;
	        endif;
	        $forms = $formq->result();

			foreach($forms as $form):
				
				$form_conditions = $conditions[$form->fvf_main_form_id] ?? false;
				if(!$form_conditions)continue;


				/*
					-> If block conditions:
					-> First, retrieve the list of conditions for this form.
					-> Convert the conditions into group conditions based on Uniqueid.
					-> Iterate through the group conditions and check if the condition's operator is OR. If any of the conditions match, set the form as auditable and return the status as pending.
					-> Iterate through the group conditions and check if the condition's operator is AND. All of the conditions must match for the form to be auditable. If all conditions match, set the form as auditable and return the status as pending.
					-> If the group condition has no operator, the IF condition should match.
				*/

				$conditionMatch = false;
		        foreach($form_conditions as $conditionArray):
		        	$isOrCondition = false;
					$isAndCondition = false;
					$isUniqueMatched = [];
					$orConditionsQuery = "";
					$is_first_or = isset($conditionArray[1]) && $conditionArray[1]->operator == 'OR' ?? false;
                	$is_first_and = isset($conditionArray[1]) && $conditionArray[1]->operator == 'AND' ?? false;
                	foreach ($conditionArray as $condition):
                		if ($condition->operator == 'OR' || $is_first_or == true):
				            $isOrCondition = true;
				            $orConditionsQuery .= "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.") OR ";
				        endif;
				        if ($condition->operator == 'AND' || count($conditionArray) == 1 || $is_first_and == true):
				        	$isAndCondition = true;
				            $conditionQuery = "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.")";
				            $argcheck = $condition;
				            $argcheck->fvf_main_audit_id = $audit_data->audit_id;
				            $argcheck->conditionQuery = $conditionQuery;
					        $isMatchedQ = $this->checkIFCondition($argcheck);
					        if($isMatchedQ):
					        	$isUniqueMatched[] = true;
					        endif;
					    endif;
                	endforeach;

                	if ($isOrCondition && $orConditionsQuery) {
				        $orConditionsQuery = rtrim($orConditionsQuery, ' OR ');
				        $orConditionsQuery = '(' . $orConditionsQuery . ')';
				        $argcheck = $conditionArray[0];
			            $argcheck->fvf_main_audit_id = $audit_data->audit_id;
			            $argcheck->conditionQuery = $orConditionsQuery;
				        $isMatchedQ = $this->checkIFCondition($argcheck);
				        if($isMatchedQ):
				        	$isUniqueMatched[] = true;
				        endif;
				    }

				    if($isOrCondition && count($isUniqueMatched) > 0):
						$conditionMatch = $conditionArray[0];
						break;
					elseif($isAndCondition && count($isUniqueMatched) == count($conditionArray)):
						$conditionMatch = $conditionArray[0];
						break;
					endif;
		        endforeach;

		        $ifblock_id = $conditionMatch ? $conditionMatch->id : NULL;
				$insert_data = array(
					"audit_id"=>$audit_data->audit_id,
					"form_id"=>$form->fvf_main_form_id,
					"ifblock_id"=>$conditionMatch->id ? $conditionMatch->id : 0,
					"ifblock_users"=>$conditionMatch->if_block_users ? $conditionMatch->if_block_users : NULL,
					"created_at"=>CURRENT_DATETIME
				);
				$alreadyData = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$insert_data['audit_id'],"form_id"=>$insert_data['form_id']),"id")[0] ?? "";
				if(!$alreadyData){
					$this->Sitefunction->insertData("form_via_form_ifblock_status",$insert_data);
				}else{
					$this->Sitefunction->updateData("form_via_form_ifblock_status","id",$alreadyData->id,$insert_data);
				}
			endforeach;
		endforeach;
    }

    function checkIFCondition($argcheck){
		if ($argcheck->left_form_type == 1) {//Mainform
            $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$argcheck->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$argcheck->conditionQuery)->num_rows() > 0;
        }
        if ($argcheck->left_form_type == 3) {//Secondary
            $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE linked_mainaudit_id = ".$argcheck->fvf_main_audit_id." AND fvf_main_form_id = ".$argcheck->left_form_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$argcheck->conditionQuery)->num_rows() > 0;
        }
        return isset($isMatchedQ) && $isMatchedQ ? true : false;
	}

	public function twilioTest(){
		echo "Disabled";die();
		$to = "9913574230";
		$phone = $this->Sitefunction->validateAndFormatPhoneNumber($to);
		if(!$phone){
			echo "Not a valid number";
			return false;
		}
		$textMessage = "Hello, Challan generated for non-compliance. Please follow the compliance & wear proper PPE's. Thanks. Powered by DFOS.";
		$this->Sitefunction->send_text_message($phone,$textMessage);
	}
}
?>