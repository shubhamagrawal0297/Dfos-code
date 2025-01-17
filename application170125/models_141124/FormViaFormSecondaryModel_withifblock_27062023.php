<?php

class FormViaFormSecondaryModel extends CI_Model
{
	protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
	protected $table_form_via_form_main_audits = 'form_via_form_main_audits';

	public function getSecondaryFormListApi($arg)
	{
		$this->db->select('fv.fvf_main_form_id, fv.fvf_main_form_name, fv.is_secondary, fv.is_section_wise_audit, fv.is_section_show, fv.is_section_shift_audit, fv.is_allow_multiple_audit, fv.is_lastsubmitdate_show,fv.is_hide_disabled_subform');
		$this->db->from($this->table_form_via_form_main_forms.' fv');
		$this->db->where('fv.deleted_at', '0000-00-00 00:00:00');
		$this->db->where('fv.linked_main_form', $arg->fvf_main_form_id);
		$this->db->where('fv.is_secondary', 1);
		$this->db->where('FIND_IN_SET('.$arg->user_id.', fv.assigned_users)', null, false);
		/*$this->db->group_start();
		$this->db->where('fv.assigned_users IS NULL');
		$this->db->or_where('fv.assigned_users', '');
		$this->db->or_where('FIND_IN_SET('.$arg->user_id.', fv.assigned_users)', null, false);
		$this->db->group_end();*/
		$this->db->order_by("created_at","asc");

		$query = $this->db->get();

		if(!$query->num_rows() > 0){
			return array();
		}

		$result = $query->result();
		$auditedFormids = [];
		$data = array();

		foreach($result as $form):
			
			$form->secondary_audit_status = "1";//1-Pending//2-Completed//3-disabled
			$form->linked_mainaudit_id = $arg->fvf_main_audit_id;

			/*@kiran@13-6-2023 section-wise audit*/
			$form->fvf_section_id = "";
            if($form->is_section_wise_audit == 1 && $form->is_section_show != 1):
            	$this->load->model('FormViaFormMainModel');
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$form->fvf_main_form_id,"user_id"=>$arg->user_id));
                $form->fvf_section_id = $sectionData->fvf_section_id ?? "";
            endif;
			/* end*/

			/*
            If the form is audited, there is no need to check other conditions. Simply return the data of the form audit.
            */
            $checkAuditQ = $this->db->query("SELECT fvf_main_audit_id,created_at,user_id,COUNT(*) as total_audit FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$form->fvf_main_form_id." AND linked_mainaudit_id = ".$arg->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save !=1 AND is_secondary_audit = 1 ORDER BY created_at DESC");
            $auditData = $checkAuditQ->num_rows() > 0 ? $checkAuditQ->row() : false;
            if($auditData && $auditData->total_audit > 0):
            	array_push($auditedFormids,$form->fvf_main_form_id);
                $form->secondary_audit_status = "2";//Completed
                $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$auditData->user_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$auditData->fvf_main_audit_id.".png";
                $auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $form->lastaudit_data = (object) array(
                    "fvf_main_audit_id"=>$auditData->fvf_main_audit_id,
                    "created_at"=>$auditData->created_at,
                    "total_audit"=>$auditData->total_audit,
                    "auditQRcode"=>$auditQRcode,
                    "audited_by"=>$audited_by
                );
                $data[] = $form;
                continue;
            endif;

            /*@kiran@23-6-2023 check if secondary forms in a sequential manner*/
            $nodeData = $this->checkFormInSequence($form->fvf_main_form_id,$arg->fvf_main_form_id);
            if($nodeData && $nodeData->preview_form_id):
            	$form->secondary_audit_status = $auditedFormids && in_array($nodeData->preview_form_id,$auditedFormids) ? "1" : "3";
            	if($form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3)continue;
            	$data[] = $form;
                continue;
            endif;
            /*end*/
			
			/*
				*) If block conditions:
				-> First, retrieve the list of conditions for this form.
				-> Convert the conditions into group conditions based on Uniqueid.
				-> Iterate through the group conditions and check if the condition's operator is OR. If any of the conditions match, set the form as auditable and return the status as pending.
				-> Iterate through the group conditions and check if the condition's operator is AND. All of the conditions must match for the form to be auditable. If all conditions match, set the form as auditable and return the status as pending.
				-> If the group condition has no operator, the IF condition should match.
			*/
			$conditions = $this->getFormIfConditions($form->fvf_main_form_id);
			if(!$conditions):
				$form->secondary_audit_status = "1";//Pending
				$data[] = $form;
				continue;
			endif;
			$conditionMatch = false;
			$conditionMatchUsers = false;
			foreach ($conditions as $conditionArray) :
				
				$isOrCondition = false;
				$isAndCondition = false;
				$isUniqueMatched = [];
				$orConditionsQuery = "";//@kiran@20-6-23 Changed logic of OR query because it's takes to much time

				$is_first_or = $conditionArray[1]->operator == 'OR' ?? false;
                $is_first_and = $conditionArray[1]->operator == 'AND' ?? false;

				foreach ($conditionArray as $keyC => $condition) {
			        if ($condition->operator == 'OR' || $is_first_or == true) {
			            $isOrCondition = true;
			            $orConditionsQuery .= "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.") OR ";
			        }
			        if ($condition->operator == 'AND' || count($conditionArray) == 1 || $is_first_and == true) {
			            $isAndCondition = true;
			            $conditionQuery = "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.")";
			            $argcheck = $condition;
			            $argcheck->fvf_main_audit_id = $arg->fvf_main_audit_id;
			            $argcheck->conditionQuery = $conditionQuery;
				        $isMatchedQ = $this->checkIFCondition($argcheck);
				        if($isMatchedQ):
				        	$isUniqueMatched[] = true;
				        endif;
			        }
			    }

			    if ($isOrCondition && $orConditionsQuery) {
			        $orConditionsQuery = rtrim($orConditionsQuery, ' OR ');
			        $orConditionsQuery = '(' . $orConditionsQuery . ')';
			        $argcheck = $conditionArray[0];
		            $argcheck->fvf_main_audit_id = $arg->fvf_main_audit_id;
		            $argcheck->conditionQuery = $orConditionsQuery;
			        $isMatchedQ = $this->checkIFCondition($argcheck);
			        if($isMatchedQ):
			        	$isUniqueMatched[] = true;
			        endif;
			    }
				
				if($isOrCondition && count($isUniqueMatched) > 0):
					$conditionMatch = true;
					$conditionMatchUsers = $conditionArray[0]->if_block_users ?? "";
					break;
				elseif($isAndCondition && count($isUniqueMatched) == count($conditionArray)):
					$conditionMatch = true;
					$conditionMatchUsers = $conditionArray[0]->if_block_users ?? "";
					break;
				elseif(!$isAndCondition && !$isOrCondition && count($isUniqueMatched) > 0):
					$conditionMatch = true;
					$conditionMatchUsers = $conditionArray[0]->if_block_users ?? "";
					break;
				endif;
			endforeach;

			$form->secondary_audit_status = "3";
			if($conditionMatch):
				$conditionMatchUsers_ex = $conditionMatchUsers ? array_filter(explode(',',$conditionMatchUsers)) : array();
				$form->secondary_audit_status = empty($conditionMatchUsers_ex) ? "1" : (in_array($arg->user_id,$conditionMatchUsers_ex) ? "1" : "3");
			endif;

			//If this flag is enabled, it means that the disabled form should not be visible to the user.
			if($form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3)continue;
			
			$data[] = $form;

		endforeach;

		return $data;
	}
	
	function checkFormInSequence($secondary_id,$mainform_id){
		$this->db->select('fvf_node_connector_id');
		$this->db->select('(SELECT typeID FROM form_via_form_node_connector WHERE node2 = fnc.node1 AND fvf_main_form_id = fnc.fvf_main_form_id AND nodeName = "secondary_form") AS preview_form_id');
		$this->db->from('form_via_form_node_connector AS fnc');
		$this->db->where('fvf_main_form_id', $mainform_id);
		$this->db->where('typeID', $secondary_id);
		$query = $this->db->get();
		if($query->num_rows() === 0)return false;
		return $query->row();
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

	function getFormIfConditions($form_id){
        $this->db->select("left_form_id,left_form_type,question_id,answer_value,operator,unique_id,if_block_users");
        $this->db->where("right_form_id",$form_id);
        $this->db->where("right_form_type",3);
        $res = $this->db->get("form_via_form_if_blocks");
        if (!$res->num_rows() > 0){
            return false;
        }
        $data = $res->result();
        $groupedArray = array_reduce($data, function ($result, $item) {
            $result[$item->unique_id][] = $item;
            return $result;
        }, []);
        return $groupedArray;
    }

	public function getSecondaryAuditListApi($arg)
	{
		$this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number');
		$this->db->from($this->table_form_via_form_main_audits);
		$this->db->where("is_secondary_audit",1);
        $this->db->where("linked_mainaudit_id",$arg->linked_mainaudit_id);
        $this->db->where("fvf_main_form_id",$arg->fvf_main_form_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("nc_id",NULL);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get();
        if(!$res->num_rows() > 0){
        	return array();
        }
        $result = $res->result();
        $data = array();

        $form_data = $this->db->get_where($this->table_form_via_form_main_forms,array('fvf_main_form_id' => $arg->fvf_main_form_id))->row();

        foreach ($result as $audit) {
            $audit->fvf_main_form_id = $arg->fvf_main_form_id;  
            $audit->form_name = $form_data->fvf_main_form_name;  
            $audit->audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$audit->user_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$audit->fvf_main_audit_id.".png";
            $audit->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
            $data[] =  $audit;
        }
        return $data;
	}
}
?>