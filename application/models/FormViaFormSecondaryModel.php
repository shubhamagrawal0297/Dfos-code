<?php

class FormViaFormSecondaryModel extends CI_Model
{
	protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
	protected $table_form_via_form_main_audits = 'form_via_form_main_audits';

	public function getSecondaryFormListApi($arg)
	{
		//@mitesh@25052026#FlowyChanges
		$this->db->select('fv.fvf_main_form_id, fv.fvf_main_form_name, fv.is_secondary, fv.is_section_wise_audit, fv.is_section_show, fv.is_section_shift_audit, fv.is_allow_multiple_audit, fv.is_lastsubmitdate_show,fv.is_hide_disabled_subform,fv.assigned_users,fv.form_sequence');
		$this->db->from($this->table_form_via_form_main_forms.' fv');
		$this->db->where('fv.deleted_at', '0000-00-00 00:00:00');
		$this->db->where('fv.linked_main_form', $arg->fvf_main_form_id);
		$this->db->where('fv.is_secondary', 1);
		//$this->db->where('FIND_IN_SET('.$arg->user_id.', fv.assigned_users)', null, false);
		/*$this->db->group_start();
		$this->db->where('fv.assigned_users IS NULL');
		$this->db->or_where('fv.assigned_users', '');
		$this->db->or_where('FIND_IN_SET('.$arg->user_id.', fv.assigned_users)', null, false);
		$this->db->group_end();*/
		$this->db->order_by('fv.form_sequence', 'ASC');
		$this->db->order_by('fv.created_at', 'ASC');
		//end@mitesh@25052026#FlowyChanges

		$query = $this->db->get();

		if(!$query->num_rows() > 0){
			return array();
		}

		$result = $query->result();
		$auditedFormids = [];
		$data = array();

		//@kiran@31082023 - check termination-categorization
        $mainform_id = $arg->fvf_main_form_id;
        $terminationCateForms = $this->FormViaFormSecondaryModel->getTerminationCategorizationForms([$mainform_id]);

		$is_termination_check = 0;
        if($terminationCateForms['termination'] && is_array($terminationCateForms['termination'])):
            $terminationcheck = array_filter($terminationCateForms['termination'],function ($item) use ($mainform_id){
                return $item->fvf_main_form_id == $mainform_id;
            });
            $is_termination_check = empty($terminationcheck) ? 0 : 1;
        endif;
        if($is_termination_check):
            $terminationfar = is_array($terminationCateForms['termination']) ? array_column($terminationCateForms['termination'], 'left_node_id') : [];
            $is_terminate_mainform = 0;
            $is_terminate_sndform = 0;
            if(in_array($mainform_id,$terminationfar)):
                $argt = (object)array("form_id"=>$mainform_id,"type"=>1,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$mainform_id);
                $is_terminate_mainform = $this->checkProcessTermination($argt);
                $is_terminate_sndform = 0;
            endif;
        endif;

		foreach($result as $form):
			
			$form->secondary_audit_status = "1";//1-Pending//2-Completed//3-disabled
			$form->linked_mainaudit_id = $arg->fvf_main_audit_id;

			/*
            If the form is audited, there is no need to check other conditions. Simply return the data of the form audit.
            */
            $checkAuditQ = $this->db->query("SELECT fvf_main_audit_id,created_at,user_id,COUNT(*) as total_audit FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$form->fvf_main_form_id." AND linked_mainaudit_id = ".$arg->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save !=1 AND is_secondary_audit = 1 ORDER BY created_at DESC");
            $auditData = $checkAuditQ->num_rows() > 0 ? $checkAuditQ->row() : false;

            /*@kiran@17072023-31082023 - Process termination Secondary-form*/
			if ($is_termination_check) {
                if ($is_terminate_mainform)continue;
                if (!$is_terminate_sndform) {
                    if (in_array($form->fvf_main_form_id, $terminationfar)) {
                        $argt = (object)array("form_id"=>$form->fvf_main_form_id,"type"=>2,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$arg->fvf_main_form_id);
						$is_terminate_sndform = $this->checkProcessTermination($argt);
                    }
                }
                if($is_terminate_sndform && !$auditData->total_audit > 0)continue;
            }
            //End

			//@kiran@08082023 - check assigned users exits
			$assigned_users = explode(',',$form->assigned_users);
			if(!in_array($arg->user_id,$assigned_users))continue;
			//End
			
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

            /*@kiran@13-6-2023 section-wise audit*/
			$form->fvf_section_id = "";
            if($form->is_section_wise_audit == 1 && $form->is_section_show != 1):
            	$this->load->model('FormViaFormMainModel');
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$form->fvf_main_form_id,"user_id"=>$arg->user_id));
                $form->fvf_section_id = $sectionData->fvf_section_id ?? "";
            endif;
			/* end*/

            /*@kiran@23-6-2023 check if secondary forms in a sequential manner*/
            $nodeData = $this->checkFormInSequence($form->fvf_main_form_id,$arg->fvf_main_form_id);
            if($nodeData && $nodeData->preview_form_id):
            	$auditQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$nodeData->preview_form_id." AND linked_mainaudit_id = ".$arg->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save !=1 AND is_secondary_audit = 1 LIMIT 1");
            	$is_formaudited = $auditQ->num_rows() > 0 ? 1 : 0;
            	$form->secondary_audit_status = $is_formaudited ? "1" : "3";
            	if($form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3)continue;
            	$data[] = $form;
                continue;
            endif;
            /*end*/
			
			// @kiran@27-6-23 secondary form show based on ifblock_status table
			//Status stored via cronjob : cronjob/formviaform/secondary-ifblock-status

			$ifstatus_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("form_id"=>$form->fvf_main_form_id,"audit_id"=>$arg->fvf_main_audit_id),"ifblock_id,ifblock_users")[0] ?? "";
			if(!$ifstatus_data):
				$form->secondary_audit_status = "1";//Pending
				$data[] = $form;
				continue;
			endif;
			
			if($ifstatus_data->ifblock_id == 0):
				$form->secondary_audit_status = "3";//disabled
				if($form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3)continue;
				$data[] = $form;
				continue;
			endif;

			$form->secondary_audit_status = "1";
			if($ifstatus_data->ifblock_users && is_string($ifstatus_data->ifblock_users)):
				$ifblock_users_ex =  array_filter(explode(',',$ifstatus_data->ifblock_users));
				$form->secondary_audit_status = in_array($arg->user_id,$ifblock_users_ex) ? "1" : "3";
			endif;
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
		$this->db->where("deleted_at",null); //@kiran@12112025#ifblocksoftdelete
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

	//@kiran@06072023 - Show a yellow dot in the activity list by checking if there are any pending secondary forms to submit based on the user_id.
	public function checkAnyPendingForm($arg){
		
		$this->db->select('fv.fvf_main_form_id, fv.fvf_main_form_name, fv.is_secondary, fv.is_section_wise_audit, fv.is_section_show, fv.is_section_shift_audit, fv.is_allow_multiple_audit, fv.is_lastsubmitdate_show,fv.is_hide_disabled_subform,fv.assigned_users');
		$this->db->from($this->table_form_via_form_main_forms.' fv');
		$this->db->where('fv.deleted_at', '0000-00-00 00:00:00');
		$this->db->where('fv.linked_main_form', $arg->fvf_main_form_id);
		$this->db->where('fv.is_secondary', 1);
		//$this->db->where('FIND_IN_SET('.$arg->user_id.', fv.assigned_users)', null, false);
		//@mitesh@25052026#FlowyChanges
		$this->db->order_by('fv.form_sequence', 'ASC');
		$this->db->order_by('fv.created_at', 'ASC');
		//end@mitesh@25052026#FlowyChanges

		$query = $this->db->get();

		if(!$query->num_rows() > 0){
			return 0;
		}

		$result = $query->result();

		/*@kiran@17072023 - Process termination main-form*/
		$argt = (object)array("form_id"=>$arg->fvf_main_form_id,"type"=>1,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$arg->fvf_main_form_id);
		$is_terminate_mainform = $this->checkProcessTermination($argt);
		$is_terminate_sndform = 0;
		/*end*/

		$this->db->select('fvf_main_form_id');
        $this->db->from('form_via_form_main_audits');
        $this->db->where('linked_mainaudit_id', $audit->fvf_main_audit_id);
        $this->db->where_in('fvf_main_form_id', $secondaryFormIds);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('is_draft_save !=', 1);
        $this->db->where('is_secondary_audit', 1);
        $this->db->order_by("created_at","desc");
        $auditedFormsQuery = $this->db->get();
        $auditedForms = array_column($auditedFormsQuery->result_array(), 'fvf_main_form_id');

		foreach($result as $form):
			
			$form->secondary_audit_status = "1";
			$form->linked_mainaudit_id = $arg->fvf_main_audit_id;
			
            /*@kiran@17072023 - Process termination Secondary-form*/
            if($is_terminate_mainform)continue;
            if(!$is_terminate_sndform):
				$argt = (object)array("form_id"=>$form->fvf_main_form_id,"type"=>2,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$arg->fvf_main_form_id);
				$is_terminate_sndform = $this->checkProcessTermination($argt);
			endif;
			if($is_terminate_sndform && !in_array($form->fvf_main_form_id,$auditedForms))continue;
			/*end*/

			//@kiran@08082023 - check assigned users exits
			$assigned_users = explode(',',$form->assigned_users);
			if(!in_array($arg->user_id,$assigned_users))continue;
			//End

            if(in_array($form->fvf_main_form_id,$auditedForms)):
                continue;
            endif;

            $nodeData = $this->checkFormInSequence($form->fvf_main_form_id,$arg->fvf_main_form_id);
            if($nodeData && $nodeData->preview_form_id):
                if (in_array($nodeData->preview_form_id, $auditedForms)):
                    return 1;
                endif;
                continue;
            endif;

            $ifstatus_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("form_id"=>$form->fvf_main_form_id,"audit_id"=>$arg->fvf_main_audit_id),"ifblock_id,ifblock_users")[0] ?? false;
            if(!$ifstatus_data):
                return 1;
            endif;
            if($ifstatus_data->ifblock_id == 0):
                continue;
            endif;
            
            if($ifstatus_data->ifblock_users && is_string($ifstatus_data->ifblock_users)):
                $ifblock_users_ex = array_filter(explode(',',$ifstatus_data->ifblock_users));
                if(isset($user_id) && in_array($user_id,$ifblock_users_ex)):
                    return 1;
                endif;
            else:
                return 1;
            endif;
			
			/*$ifstatus_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("form_id"=>$form->fvf_main_form_id,"audit_id"=>$arg->fvf_main_audit_id),"ifblock_id,ifblock_users")[0] ?? "";
			if(!$ifstatus_data):
				$form->secondary_audit_status = "1";//Pending
				if($form->secondary_audit_status === "1")return 1;
			endif;
			
			if($ifstatus_data->ifblock_id == 0):
				$form->secondary_audit_status = "3";//disabled
				continue;
			endif;
			
			$form->secondary_audit_status = "1";
			if($ifstatus_data->ifblock_users):
				$ifblock_users_ex = array_filter(explode(',',$ifstatus_data->ifblock_users));
				$form->secondary_audit_status = in_array($arg->user_id,$ifblock_users_ex) ? "1" : "3";
			endif;
			if($form->secondary_audit_status === "1")return 1;*/

		endforeach;

		return 0;//No-Pending Form found
	}

	//@kiran@17072023 - Check process termination flow
	public function checkProcessTermination($arg){
		
		$form_id = $arg->form_id;
		$mainform_id = $arg->mainform_id;
	    $audit_id = $arg->audit_id;
	    $type = $arg->type;
	    
	    /*//@kiran@22082023
	    $this->db->select('fvf.id');
	    $this->db->from('form_via_form_processcate_conditions fvf');
	    $this->db->join('form_via_form_main_audit_answers fmaa', 'fvf.question_id = fmaa.fvf_main_field_id');
	    
	    if($arg->type == 1):
	    	$this->db->where('fmaa.fvf_main_audit_id = ' . $audit_id . '');
	    else:
	    	$this->db->where('fmaa.linked_mainaudit_id = ' . $audit_id . '');
	    endif;
	    $this->db->where("fvf.form_id",$mainform_id);
	    $this->db->where('fvf.left_form_id', $form_id);
	    $this->db->where('fvf.process_type', 2);
	    $this->db->where("fmaa.deleted_at","0000-00-00 00:00:00");
	    $this->db->where('fmaa.answer', 'fvf.answer_value', false);
	    $this->db->order_by('fmaa.created_at', 'DESC');
	    $this->db->limit(1);*/

	    //@kiran@22082023
		$this->db->select('fvf.id')
		    ->from('form_via_form_processcate_conditions fvf')
		    ->join('form_via_form_main_audit_answers fmaa', 'fvf.question_id = fmaa.fvf_main_field_id')
		    ->where('fvf.form_id', $mainform_id)
		    ->where('fvf.answer_value = fmaa.answer')
		    ->where('fmaa.deleted_at', '0000-00-00 00:00:00')
		    ->where('fvf.left_form_id', $form_id)
		    ->where('process_type', 2);
		if ($arg->type == 1) {
		    $this->db->where('fmaa.fvf_main_audit_id', $audit_id);
		} else {
		    $this->db->where('fmaa.linked_mainaudit_id', $audit_id);
		}
		$this->db->order_by('fmaa.created_at', 'DESC')
		    ->limit(1);
		$query = $this->db->get();

	    if ($query->num_rows() === 0) {
	        return false;
	    }

	    $result = $query->row();
	    return $result->id;
	}

	public function getSecondaryFormListByMainForm($main_form_id)
	{
		$where = array(
			'linked_main_form'=>$main_form_id,
			'deleted_at' => '0000-00-00 00:00:00'
		);
		$secondary_form_list = $this->db->select('fvf_main_form_id,fvf_main_form_name')->from('form_via_form_main_forms')->where($where)->get()->result();
		return $secondary_form_list;
	}

	//@kiran@01082023 - Secondary-list-loader-check
	public function secondaryLoaderCheckApi($arg) {
	    $audit_id = $arg->audit_id;
	    $form_id = $arg->form_id;

	    // Check if there is an if-block
	    $ifblockData = $this->Sitefunction->fetchData("form_via_form_if_blocks", array("form_id" => $form_id, "right_form_type" => 3,"deleted_at"=>null), "id")[0] ?? false;
	    if (!$ifblockData) return 0;

	    // Get last-audited form
	    $lastAuditData = $this->db->query("SELECT fvf_main_audit_id, fvf_main_form_id as form_id, is_secondary_audit, created_at FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND (linked_mainaudit_id = ? OR fvf_main_audit_id = ?) ORDER BY updated_at DESC LIMIT 0,1", array($audit_id, $audit_id))->row();

	    if ($lastAuditData->is_secondary_audit == 1) {
	        $ifblockData = $this->Sitefunction->fetchData("form_via_form_if_blocks", array("left_form_id" => $lastAuditData->form_id, "right_form_type" => 3,"deleted_at"=>null), "id, right_form_id")[0] ?? false;
	        if (!$ifblockData) return 0;

	        $right_form_id = $ifblockData->right_form_id;
	        $ifblock_check = $this->Sitefunction->fetchData("form_via_form_ifblock_status", array("audit_id" => $audit_id, "form_id" => $right_form_id), "id, created_at")[0] ?? false;
	        return $ifblock_check && strtotime($ifblock_check->created_at) >= strtotime($lastAuditData->created_at) ? 0 : 1;
	    } else {
	        $ifblock_check = $this->Sitefunction->fetchData("form_via_form_ifblock_status", array("audit_id" => $audit_id), "id")[0] ?? false;
	        return $ifblock_check ? 0 : 1;
	    }
	}

	//@kiran@16-08-2023
	public function checkIFConditionApi($argcheck){
		if ($argcheck->left_form_type == 1) {//Mainform
            $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$argcheck->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$argcheck->conditionQuery)->num_rows() > 0;
        }
        if ($argcheck->left_form_type == 3) {//Secondary
            $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE linked_mainaudit_id = ".$argcheck->fvf_main_audit_id." AND fvf_main_form_id = ".$argcheck->left_form_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$argcheck->conditionQuery)->num_rows() > 0;
        }
        return isset($isMatchedQ) && $isMatchedQ ? true : false;
	}

	//@kiran@31082023 - get-termination-categorization-forms
	public function getTerminationCategorizationForms($form_ids){
		$this->db->select('fvf_main_form_id,left_node_id,left_node_type,nodeName');
		$this->db->where_in('fvf_main_form_id',$form_ids);
		$this->db->where("(nodeName = 'non-conformity' OR nodeName = 'withdraw')");
		$query = $this->db->get('form_via_form_node_connector');
		if(!$query->num_rows() > 0)return false;
		$result = $query->result();
		$terminationar = [];
		$categorizationar = [];
		foreach ($result as $item) {
		    if ($item->nodeName == 'non-conformity') {
		        $terminationar[] = $item;
		    } elseif ($item->nodeName == 'withdraw') {
		        $categorizationar[] = $item;
		    }
		}
		return array('termination' => $terminationar, 'categorization' => $categorizationar);
	}

	/*@kiran@04092023 - New secondary-form list api*/
	public function getSecondaryFormListNewApi($arg){
		//@mitesh@25052026#FlowyChanges
		$sql = "SELECT fv.fvf_main_form_id, fv.fvf_main_form_name, fv.is_secondary, fv.is_section_wise_audit, fv.is_section_show, fv.is_section_shift_audit, fv.is_allow_multiple_audit, fv.is_lastsubmitdate_show , fv.is_approval_required, fv.is_hide_disabled_subform, fv.assigned_users, fv.form_sequence, a.fvf_main_audit_id, a.user_id as auditor_id, a.created_at as audit_date,a.updated_at as audit_update_date FROM {$this->table_form_via_form_main_forms} fv LEFT JOIN form_via_form_main_audits a ON (fv.fvf_main_form_id = a.fvf_main_form_id AND a.deleted_at = '0000-00-00 00:00:00' AND a.linked_mainaudit_id = ?) WHERE fv.deleted_at = '0000-00-00 00:00:00' AND fv.linked_main_form = ? AND fv.is_secondary = 1 AND fv.fvf_main_form_status = 0 GROUP BY fv.fvf_main_form_id ORDER BY CASE WHEN a.fvf_main_audit_id IS NOT NULL THEN 0 ELSE 1 END, fv.form_sequence ASC, fv.created_at ASC";
		//end@mitesh@25052026#FlowyChanges
		$query = $this->db->query($sql, array($arg->fvf_main_audit_id, $arg->fvf_main_form_id));
		if(!$query->num_rows() > 0)return array();

		$result = $query->result();

		/*Termination-condition-check*/
        $is_termination_check = 0;
        $mainform_id = $arg->fvf_main_form_id;
        $terminationCateForms = $this->FormViaFormSecondaryModel->getTerminationCategorizationForms([$mainform_id]);
        if($terminationCateForms['termination'] && is_array($terminationCateForms['termination'])):
            $terminationcheck = array_filter($terminationCateForms['termination'],function ($item) use ($mainform_id){
                return $item->fvf_main_form_id == $mainform_id;
            });
            $is_termination_check = empty($terminationcheck) ? 0 : 1;
        endif;
        if($is_termination_check):
            $terminationfar = is_array($terminationCateForms['termination']) ? array_column($terminationCateForms['termination'], 'left_node_id') : [];
            $is_terminate_mainform = 0;
            $is_terminate_sndform = 0;
            if(in_array($mainform_id,$terminationfar)):
                $argt = (object)array("form_id"=>$mainform_id,"type"=>1,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$mainform_id);
                $is_terminate_mainform = $this->checkProcessTermination($argt);
                $is_terminate_sndform = 0;
            endif;
        endif;
        /*End-termination*/

        /*If-block status-data*/
        $ifstatus_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$arg->fvf_main_audit_id),"ifblock_id,ifblock_users,form_id,is_auditable,is_terminate,created_at") ?? false;
        /*end*/

		$pending_forms = [];
		$disabled_forms = [];
		$completed_forms = [];

		//Match if-block in flowy
		$query = "SELECT fvf_node_connector_id FROM form_via_form_node_connector WHERE fvf_main_form_id = ? AND nodeName = 'deviation' LIMIT 1";
		$checkifblock = $this->db->query($query, array($arg->fvf_main_form_id));
		$is_statusapi = true;
		if($checkifblock->num_rows() > 0):
			$is_statusapi = false;
			if($ifstatus_data){
				/*Retrieve the last cron-update time and compare it with the last-audit time. If the last-audit time is greater than the last update time, it means the cron job has not been updated. If it is less than, it means the cron job has been updated, and you can return the pending and disabled forms to the user.*/
				usort($ifstatus_data, function($a, $b) {
				    return strtotime($b->created_at) - strtotime($a->created_at);
				});
				$firstItem = reset($ifstatus_data);
				$lastAuditData = $this->db->query("SELECT fvf_main_audit_id, fvf_main_form_id as form_id, is_secondary_audit, updated_at FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND (linked_mainaudit_id = ? OR fvf_main_audit_id = ?) ORDER BY updated_at DESC LIMIT 0,1", array($arg->fvf_main_audit_id, $arg->fvf_main_audit_id))->row();
				$updt_check = $firstItem && strtotime($firstItem->created_at) >= strtotime($lastAuditData->updated_at) ? 1 : 0;
				if($updt_check == 1){
					$is_statusapi = true;
				}
			}
		endif;

		$this->load->model('FormViaFormMainModel');

		foreach($result as $form):
			
			$form->linked_mainaudit_id = $arg->fvf_main_audit_id;
			
			//Check form audited on not
			if($form->fvf_main_audit_id):

				/*@kiran@10102023 - Check process-termination completed-forms*/
				if ($is_termination_check && !$is_terminate_sndform && in_array($form->fvf_main_form_id, $terminationfar)):
				    $argt = (object)array("form_id"=>$form->fvf_main_form_id,"type"=>2,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$arg->fvf_main_form_id);
					$is_terminate_sndform = $this->checkProcessTermination($argt);
				endif;
				/*end*/

				$assigned_users = $form->assigned_users && is_string($form->assigned_users) ? explode(',',$form->assigned_users) : [];
				if(!in_array($arg->user_id,$assigned_users))continue;

				$total_audit = "1";
				$form->secondary_audit_status = "2";
				if($form->is_allow_multiple_audit):
					$auditCountdata = $this->db->query("SELECT COUNT(fvf_main_audit_id) as total_audit FROM form_via_form_main_audits a WHERE a.deleted_at = '0000-00-00 00:00:00' AND a.linked_mainaudit_id = ".$arg->fvf_main_audit_id." AND a.fvf_main_form_id = ".$form->fvf_main_form_id)->row();
					$total_audit = $auditCountdata->total_audit ?? $total_audit;
				endif;

                $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$form->auditor_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$form->fvf_main_audit_id.".png";
                $auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $form->lastaudit_data = (object) array(
                    "fvf_main_audit_id"=>$form->fvf_main_audit_id,
                    "created_at"=>$form->audit_date,
                    "total_audit"=>$total_audit,
                    "auditQRcode"=>$auditQRcode,
                    "audited_by"=>$audited_by
                );
                $completed_forms[] = $form;
                continue;
			endif;

			//@kiran@18032024#ifblockapproval - Remove pending forms from list if main-audit is rejected
			if($form->is_approval_required == 1):
				$linkAudit = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id" => $arg->fvf_main_audit_id],"approve_status")[0] ?? false;
				if($linkAudit && $linkAudit->approve_status !=1)://Approval action not taken
					continue;
				endif;
			endif;
			//end@kiran@18032024#ifblockapproval

			//Check-termination-flow
			if ($is_termination_check) {
                if ($is_terminate_mainform)continue;
                if (!$is_terminate_sndform) {
                    if (is_array($terminationfar) && in_array($form->fvf_main_form_id, $terminationfar)) {
                        $argt = (object)array("form_id"=>$form->fvf_main_form_id,"type"=>2,"audit_id"=>$arg->fvf_main_audit_id,"mainform_id"=>$arg->fvf_main_form_id);
						$is_terminate_sndform = $this->checkProcessTermination($argt);
                    }
                }
                //if($is_terminate_sndform && !$auditData->total_audit > 0)continue;
                //@kiran@10102023 - Check process-termination completed-forms
                if($is_terminate_sndform)continue;
            }
            
            //Check-form-assigned
            $assigned_users = is_string($form->assigned_users) ?  explode(',',$form->assigned_users) : [];
			if(!in_array($arg->user_id,$assigned_users))continue;

			//If-status api not called then return no-data
			$check_ifblock_cnd = $this->Sitefunction->fetchData("form_via_form_if_blocks",array("right_form_id"=>$form->fvf_main_form_id,"right_form_type"=>3,"deleted_at"=>null),"id")[0] ?? "";
			if(!$is_statusapi && $check_ifblock_cnd){
            	//continue;
            	//@kiran@22092023 - Ifblock multiple form open not auditable issue resolved
            	$current_formid = $form->fvf_main_form_id;
				$check_ifblock_id = array_reduce($ifstatus_data, function ($carry, $item) use ($current_formid) {
				    if ($item->form_id == $current_formid && $item->ifblock_id > 0) {
				        return $item;
				    }
				    return $carry;
				}, null);
				if(!$check_ifblock_id)continue;
            }

			$form->fvf_section_id = "";
            if($form->is_section_wise_audit == 1 && $form->is_section_show != 1):
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$form->fvf_main_form_id,"user_id"=>$arg->user_id));
                $form->fvf_section_id = $sectionData->fvf_section_id ?? "";
            endif;

            $nodeData = $this->checkFormInSequence($form->fvf_main_form_id,$arg->fvf_main_form_id);
            if($nodeData && $nodeData->preview_form_id):
            	$preview_form_id = $nodeData->preview_form_id;
            	$nodeAudit = array_filter($result,function ($item) use ($preview_form_id){
	                return $item->fvf_main_form_id == $preview_form_id && $item->fvf_main_audit_id != NULL;
	            });
	            $form->secondary_audit_status = empty($nodeAudit) ? "3" : "1";
            	if(!$form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3){
            		$disabled_forms[] = $form;
            	}
            	if($form->secondary_audit_status == 1){
            		$pending_forms[] = $form;
            	}
                continue;
            endif;

            $current_formid = $form->fvf_main_form_id;
            $ifstatus_formdata = array_reduce($ifstatus_data, function ($carry, $item) use ($current_formid) {
			    if ($item->form_id == $current_formid) {
			        return $item;
			    }
			    return $carry;
			}, null);
			if(!$ifstatus_formdata && !$check_ifblock_cnd):
				$form->secondary_audit_status = "1";
				$pending_forms[] = $form;
				continue;
			endif;

			//@kiran@03112023
			if($ifstatus_formdata && $ifstatus_formdata->is_auditable == 1 && $ifstatus_formdata->ifblock_id == 0):
                $form->secondary_audit_status = "1";
				$pending_forms[] = $form;
				continue;
            endif;
			
			if($ifstatus_formdata && $ifstatus_formdata->ifblock_id == 0):
				$form->secondary_audit_status = "3";
				if(!$form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3){
            		$disabled_forms[] = $form;
            	}
				continue;
			endif;

			$form->secondary_audit_status = "1";
			if($ifstatus_formdata && $ifstatus_formdata->ifblock_users):
				$ifblock_users_ex = array_filter(explode(',',$ifstatus_formdata->ifblock_users));
				$form->secondary_audit_status = in_array($arg->user_id,$ifblock_users_ex) ? "1" : "3";
			endif;
			if(!$form->is_hide_disabled_subform == 1 && $form->secondary_audit_status == 3){
        		$disabled_forms[] = $form;
        	}
        	if($form->secondary_audit_status == 1){
        		$pending_forms[] = $form;
        	}
		endforeach;

		return array("pending_forms"=>$pending_forms,"disabled_forms"=>$disabled_forms,"completed_forms"=>$completed_forms);
	}

}
?>