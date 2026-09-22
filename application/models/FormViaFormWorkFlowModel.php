<?php

Class FormViaFormWorkFlowModel extends CI_Model
{
    public function getMainFormSubFormWorkflowQuestions($array_arg){
        $mainform_questions = array();

        $res = $this->db->query("SELECT fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_form_id as form_id,'main' as form_type,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = fvf.fvf_main_form_id) as form_name,fvf_main_field_workflow_is_volunteer,fvf_main_field_workflow_users,fvf_main_field_workflow_targetdate FROM form_via_form_main_fields as fvf WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND fvf_main_field_type = 'Dropdown' AND deleted_at = '0000-00-00 00:00:00'");
        if ($res->num_rows() > 0){
            $mainform_questions = $res->result();
        }

        $subform_questions = array();

        $res_s = $this->db->query("SELECT fvf_sub_field_id as question_id,fvf_sub_field_name as question_name,fvf_sub_form_id as form_id,'sub' as form_type,(SELECT fvf_sub_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = fvf.fvf_sub_form_id) as form_name FROM form_via_form_sub_fields as fvf WHERE fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00') AND fvf_sub_field_type = 'Dropdown' AND deleted_at = '0000-00-00 00:00:00'");
        if ($res_s->num_rows() > 0){
            $subform_questions = $res_s->result();
        }

        return array_merge($mainform_questions,$subform_questions);

    }

    public function getMainFormSubFormWorkflowNCQuestions($array_arg){
        $mainform_questions = array();

        $res = $this->db->query("SELECT fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_form_id as form_id,'main' as form_type,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = fvf.fvf_main_form_id) as form_name,fvf_main_field_workflow_is_volunteer,fvf_main_field_workflow_users,fvf_main_field_workflow_targetdate FROM form_via_form_main_fields as fvf WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND is_nc_flag = '1' AND deleted_at = '0000-00-00 00:00:00'");
        if ($res->num_rows() > 0){
            $mainform_questions = $res->result();
        }
        return $mainform_questions;

        // $subform_questions = array();

        // $res_s = $this->db->query("SELECT fvf_sub_field_id as question_id,fvf_sub_field_name as question_name,fvf_sub_form_id as form_id,'sub' as form_type,(SELECT fvf_sub_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = fvf.fvf_sub_form_id) as form_name FROM form_via_form_sub_fields as fvf WHERE fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00') AND fvf_sub_field_type = 'Dropdown' AND deleted_at = '0000-00-00 00:00:00'");
        // if ($res_s->num_rows() > 0){
        //     $subform_questions = $res_s->result();
        // }

        // return array_merge($mainform_questions,$subform_questions);

    }
    public function getWorkFlowList($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $res = $this->db->get("form_via_form_workflows");
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                if($value->form_type == "main"){

                    $res_main_form = $this->db->query("SELECT fvf_main_form_name as question_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$value->form_id."'");
                    $value->question_form_name = $res_main_form->row() ? $res_main_form->row()->question_form_name : "";

                    $res_main = $this->db->query("SELECT fvf_main_field_name as question_name FROM form_via_form_main_fields WHERE fvf_main_field_id = '".$value->question_id."'");
                    $value->question_name = $res_main->row() ? $res_main->row()->question_name : "";
                    $res_op = $this->db->query("SELECT fvf_main_field_option_name as option_name FROM form_via_form_main_field_options WHERE fvf_main_field_option_id = '".$value->option_id."'");
                    $value->option_name = $res_op->row() ? $res_op->row()->option_name : "";
                }
                if($value->form_type == "sub"){

                    $res_sub_form = $this->db->query("SELECT fvf_sub_form_name as question_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$value->form_id."'");
                    $value->question_form_name = $res_sub_form->row() ? $res_sub_form->row()->question_form_name : "";
                    
                    $res_sub = $this->db->query("SELECT fvf_sub_field_name as question_name FROM form_via_form_sub_fields WHERE fvf_sub_field_id = '".$value->question_id."'");
                    $value->question_name = $res_sub->row() ? $res_sub->row()->question_name : "";
                    $res_op = $this->db->query("SELECT fvf_sub_field_option_name as option_name FROM form_via_form_sub_field_options WHERE fvf_sub_field_option_id = '".$value->option_id."'");
                    $value->option_name = $res_op->row() ? $res_op->row()->option_name : "";
                }

                $res_subform = $this->db->query("SELECT fvf_sub_form_name as subform_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$value->subform_id."'");
                $value->subform_name = $res_subform->row() ? $res_subform->row()->subform_name : "";

                $data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
    }

    public function getSubFormsOfMainForm($array_arg){
        $sql = "SELECT * FROM form_via_form_sub_forms WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00'";
        if($array_arg['form_type'] == "sub"){
            $sql .=" AND fvf_sub_form_id NOT IN (SELECT fvf_sub_form_id FROM form_via_form_sub_fields WHERE fvf_sub_field_id = '".$array_arg['question_id']."')";
        }
        $res_s = $this->db->query($sql);
        if ($res_s->num_rows() > 0){
            return $res_s->result();
        }else{
            return array();
        }
    }
    public function getQuestionAnsOptions($question_id,$form_type){
        if($form_type == "main"){
            $this->db->select("fvf_main_field_option_id as option_id,fvf_main_field_option_name as option_name");
            $this->db->where("fvf_main_field_id",$question_id);
            $res = $this->db->get("form_via_form_main_field_options");
        }
        if($form_type == "sub"){
            $this->db->select("fvf_sub_field_option_id as option_id,fvf_sub_field_option_name as option_name");
            $this->db->where("fvf_sub_field_id",$question_id);
            $res = $this->db->get("form_via_form_sub_field_options");
        }
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkAlreadyWorkFlow($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("question_id",$array_arg['question_id']);
        $this->db->where("option_id",$array_arg['option_id']);
        $this->db->where("connector_id IN (SELECT fvf_node_connector_id FROM form_via_form_node_connector WHERE deleted_at = '0000-00-00 00:00:00')");
        if(isset($array_arg['id']) && $array_arg['id']){
            $this->db->where("fvf_workflow_id !=",$array_arg['id']);
        }
        $res = $this->db->get("form_via_form_workflows");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $data;
        }else{
            return "";
        }
    }
    
    public function checkAuditAnswerForWorkflow($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        $this->db->where("fvf_main_field_option_id",$array_arg['option_id']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            $wdata = $res->row();
            return $wdata;
        }else{
            return "";
        }
    }

    public function checkWorkflowFormAudited($array_arg){
        $this->db->where("fvf_sub_field_id",$array_arg['question_id']);
        $this->db->where("fvf_sub_field_option_id",$array_arg['option_id']);
        $this->db->where("fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."')");
        $res = $this->db->get("form_via_form_sub_audit_answers");
        if ($res->num_rows() > 0){
            $wdata = $res->row();
            return $wdata;
        }else{
            return "";
        }
    }

    public function getWorkflowlistApi($fvf_main_form_id){
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $res = $this->db->get("form_via_form_workflows");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getSubFormWorkflowsApi($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' AND fvf_sub_form_id = '".$array_arg['subform_id']."')");
        $res = $this->db->get("form_via_form_workflows");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getWorkflowAuditData($array_arg){
        $this->db->where("fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' AND fvf_sub_form_id = '".$array_arg['subform_id']."')");
        $this->db->where("fvf_sub_field_type","Dropdown");
        $this->db->where("fvf_sub_field_id",$array_arg['question_id']);
        $res = $this->db->get("form_via_form_sub_audit_answers");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $data;
        }else{
            return "";
        }
    }

    public function checkWorkflowAssinedFormAudited($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_sub_form_id",$array_arg['subform_id']);
        $res = $this->db->get("form_via_form_sub_audits");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $data;
        }else{
            return "";
        }
    }

    /* Termination flow */

    public function checkAlreadyProcessTerminationFlow($array_arg)
    {
        $this->db->select('op.*,qa.fvf_sub_field_name');
        $this->db->from("form_via_form_sub_field_options op");
        $this->db->join("form_via_form_sub_fields qa", 'op.fvf_sub_field_id = qa.fvf_sub_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_sub_form_id",$array_arg['subform_id']);
        $this->db->where("op.is_process_termination",1);
        $this->db->group_by("op.fvf_sub_field_option_id");
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_sub_field_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }
    //to check one question for one form is set for termination process #vipin@22mar2023
    public function checkAlreadyProcessMainTerminationFlow($array_arg)
    {
        $this->db->select('op.*,qa.fvf_main_field_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['mainform_id']);
        $this->db->where("op.is_process_termination",1);
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_main_field_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }

    public function getProcessTermiFlowList($array_arg){
        $this->db->select('op.*,op.fvf_sub_field_option_name as option_name,"sub" as form_type,op.fvf_sub_field_option_id as field_option_id,qa.fvf_sub_field_name as question_name,(SELECT fvf_sub_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = qa.fvf_sub_form_id) as question_form_name');
        $this->db->from("form_via_form_sub_field_options op");
        $this->db->join("form_via_form_sub_fields qa", 'op.fvf_sub_field_id = qa.fvf_sub_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."')");
        $this->db->where("op.is_process_termination",1);
        $this->db->group_by("op.fvf_sub_field_option_id");
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    // to get all process termination option values #vipin@22mar2023
    public function getProcessMainTermiFlowList($array_arg){
        $this->db->select('op.*,op.fvf_main_field_option_name as option_name,"main" as form_type,op.fvf_main_field_option_id as field_option_id,qa.fvf_main_field_name as question_name,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = qa.fvf_main_form_id) as question_form_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."')");
        $this->db->where("op.is_process_termination",1);
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    // to get all process termination option values #vipin@08Dec2023
    public function getProcessMainTermiFlowListNew($array_arg){
        $this->db->select('op.*,op.fvf_main_field_option_name as answer_value,"main" as form_type,op.fvf_main_field_option_id as id,qa.fvf_main_field_name as question_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("op.is_process_termination",1);
        // $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkTerminationProcessFlow($array_arg){
        $this->db->select('fvf_sub_field_option_id');
        $this->db->where("is_process_termination",1);
        $this->db->where("fvf_sub_field_option_id IN (SELECT fvf_sub_field_option_id FROM form_via_form_sub_audit_answers WHERE fvf_sub_audit_id = '".$array_arg['fvf_sub_audit_id']."')");
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $data;
        }else{
            return "";
        }
    }

    /* end */

    /* Option color flow*/
    public function getOptionColorFlowList($array_arg){
        $this->db->select('op.*,op.fvf_main_field_option_name as option_name,qa.fvf_main_field_name as question_name,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = qa.fvf_main_form_id) as question_form_name,op.fvf_main_field_option_id');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("op.fvf_main_field_option_color !=","");
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function checkAlreadyOptionColorFlow($array_arg)
    {
        $this->db->select('op.*,qa.fvf_main_field_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("op.fvf_main_field_option_color !=","");
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_main_field_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }
    /* end*/

    /*Formlevel workflow*/
    public function userlistWorkflow(){
        
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->db->select("CONCAT(firstname,' ',lastname) as name,user_id");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $this->db->where("company_id",$company_id);
        $this->db->where("(FIND_IN_SET('".$module_id."', user_modules) OR user_modules = '')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    public function getOptionLevelWorkFlowList($array_arg){
        $this->db->select('op.*,op.fvf_main_field_option_name as option_name,qa.fvf_main_field_name as question_name,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = qa.fvf_main_form_id) as question_form_name,op.fvf_main_field_option_id');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        //$this->db->where("(op.fvfmain_optionworkflow_users != '' OR op.fvfmain_optionworkflow_users IS NOT NULL)");
        $this->db->where("op.fvfmain_optionworkflow_users !=",'');
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getOptionLevelWorkFlowListNCUser($array_arg){
        $this->db->select('mf.*,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = mf.fvf_main_form_id) as question_form_name');
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mf.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("mf.is_nc_flag",'1');
        $this->db->where("(mf.fvfmain_optionworkflow_ncusers != '' AND mf.fvfmain_optionworkflow_ncusers IS NOT NULL)");
        $res = $this->db->get("form_via_form_main_fields as mf");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function checkAlreadyOptionLevelFlow($array_arg)
    {
        $this->db->select('op.*,qa.fvf_main_field_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("op.fvfmain_optionworkflow_users !=","");
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_main_field_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }
    /*end*/

    /* New workflow check sub form*/

    public function getWorkflowMainFormQuestion($array_arg){
        
        //$res = $this->db->query("SELECT GROUP_CONCAT(subform_id) as subform_ids FROM `form_via_form_workflows` fw JOIN form_via_form_main_audit_answers fmaudit ON fw.form_id = fmaudit.fvf_main_form_id AND fw.question_id = fmaudit.fvf_main_field_id AND Find_in_set(fw.option_id, (CASE when (fmaudit.fvf_main_field_type = 'Number' OR fmaudit.fvf_main_field_type = 'Scoring' ) THEN fmaudit.answer ELSE fmaudit.fvf_main_field_option_id END ) ) WHERE fw.form_type = 'main' AND fmaudit.fvf_main_audit_id=".$array_arg['fvf_main_audit_id']." AND fw.subform_id NOT IN (SELECT fvf_sub_form_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$array_arg['fvf_main_audit_id'].")");

        //Return main form all workflow and check data with audit table
        $res = $this->db->query("SELECT *,(CASE WHEN fm.fvf_main_ans_id IS NOT NULL THEN 1 ELSE 0 END) as is_audited
        FROM form_via_form_workflows w
        LEFT JOIN
        form_via_form_main_audit_answers fm 
        ON ( w.form_id = fm.fvf_main_form_id
        AND w.question_id = fm.fvf_main_field_id 
        AND Find_in_set(w.option_id, (CASE when (fm.fvf_main_field_type = 'Number' OR fm.fvf_main_field_type = 'Scoring' ) THEN fm.answer ELSE fm.fvf_main_field_option_id END ) ) AND fm.fvf_main_audit_id='".$array_arg['fvf_main_audit_id']."' ) WHERE w.fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND w.form_type='main' order by w.next_connector_id desc");

        if ($res->num_rows() > 0){
            
            $result = $res->result();
            
            $data = array();

            foreach ($result as $key => $value) {
                
                $is_audited_check = 0;
                
                //checking for multiple if blocks
                if($value->next_connector_id){
                    foreach ($result as $keyC => $val_check) {
                       if ($val_check->connector_id === $value->next_connector_id) {
                            if($val_check->is_audited && $value->is_audited){
                                $is_audited_check = 1;
                            }
                       }
                   }
                }

                // Checking for single if block
                if(!$value->next_connector_id && $value->is_audited){
                    $is_audited_check = 1;
                    foreach ($result as $keyC => $val_check) {
                       if ($value->connector_id === $val_check->next_connector_id) {
                            $is_audited_check = 0;
                       }
                   }
                }

                if($is_audited_check){
                    //Checking is sub form audited
                    $check_subaudited = $this->db->query("SELECT fvf_sub_form_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' AND fvf_sub_form_id = '".$value->subform_id."'");
                    if($check_subaudited->num_rows() > 0){
                        $data[] = $value->subform_id;
                        continue;
                    }
                    $data[] = $value->subform_id;
                }
            }

            return (object) array("subform_ids"=>implode(',',$data));

        }else{
            return "";
        } 
    }
    
    public function getWorkflowSubFormQuestion($array_arg){
        
        //$res = $this->db->query("SELECT GROUP_CONCAT(subform_id) as subform_ids FROM `form_via_form_workflows` fw JOIN form_via_form_sub_audit_answers fsaudit ON fw.form_id = fsaudit.fvf_sub_form_id AND fw.question_id = fsaudit.fvf_sub_field_id AND Find_in_set(fw.option_id, (CASE when (fsaudit.fvf_sub_field_type = 'Number' OR fsaudit.fvf_sub_field_type = 'Scoring' ) THEN fsaudit.answer ELSE fsaudit.fvf_sub_field_option_id END ) )  WHERE fw.form_type = 'sub' AND fsaudit.fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id =".$array_arg['fvf_main_audit_id'].") AND fw.subform_id NOT IN (SELECT fvf_sub_form_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$array_arg['fvf_main_audit_id'].")");
        
        //Return main form all workflow and check data with audit table
        $res = $this->db->query("SELECT *,(CASE WHEN fm.fvf_sub_ans_id IS NOT NULL THEN 1 ELSE 0 END) as is_audited
        FROM form_via_form_workflows w
        LEFT JOIN
        form_via_form_sub_audit_answers fm 
        ON ( w.form_id = fm.fvf_sub_form_id
        AND w.question_id = fm.fvf_sub_field_id 
        AND Find_in_set(w.option_id, (CASE when (fm.fvf_sub_field_type = 'Number' OR fm.fvf_sub_field_type = 'Scoring' ) THEN fm.answer ELSE fm.fvf_sub_field_option_id END ) ) 
        AND fm.fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."') )
        WHERE w.fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND w.form_type='sub' order by w.next_connector_id desc");

        if ($res->num_rows() > 0){
            
            $result = $res->result();
            
            $data = array();

            foreach ($result as $key => $value) {
                
                $is_audited_check = 0;
                
                //checking for multiple if blocks
                if($value->next_connector_id){
                    foreach ($result as $keyC => $val_check) {
                       if ($val_check->connector_id === $value->next_connector_id) {
                            if($val_check->is_audited && $value->is_audited){
                                $is_audited_check = 1;
                            }
                       }
                   }
                }

                // Checking for single if block
                if(!$value->next_connector_id && $value->is_audited){
                    $is_audited_check = 1;
                    foreach ($result as $keyC => $val_check) {
                       if ($value->connector_id === $val_check->next_connector_id) {
                            $is_audited_check = 0;
                       }
                   }
                }

                if($is_audited_check){
                    //Checking is sub form audited
                    $check_subaudited = $this->db->query("SELECT fvf_sub_form_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' AND fvf_sub_form_id = '".$value->subform_id."'");
                    if($check_subaudited->num_rows() > 0){
                        $data[] = $value->subform_id;
                        continue;
                    }
                    $data[] = $value->subform_id;
                }
            }
            
            return (object) array("subform_ids"=>implode(',',$data));

        }else{
            return "";
        }
    }
    /* end*/

    /* Sub form workflow */
    public function getSubFormWorkflowQuestions($array_arg){
        $data = array();
        
        $answer_types_ar = array('Dropdown','Radio','Resource','Material','User','Checkbox','Number','Scoring');
        //$answer_types_ar = array('Dropdown');
        $answer_types = "'" . implode ( "', '", $answer_types_ar ) . "'";

        if($array_arg->left_node_type == "main_form"){
            $res = $this->db->query("SELECT fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_form_id as form_id,'main' as form_type,fvf_main_field_type as answer_type,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = fvf.fvf_main_form_id) as form_name FROM form_via_form_main_fields as fvf WHERE fvf_main_form_id = ".$array_arg->left_node_id." AND fvf_main_field_type IN (".$answer_types.") AND deleted_at = '0000-00-00 00:00:00'");
            if ($res->num_rows() > 0){
                $data = $res->result();
            }
        }
        if($array_arg->left_node_type == "sub_form"){
            /*@kiran@8-5-2023 commented for form fields connector issue */
            //$res = $this->db->query("SELECT fvf_sub_field_id as question_id,fvf_sub_field_name as question_name,fvf_sub_form_id as form_id,'sub' as form_type,fvf_sub_field_type as answer_type,(SELECT fvf_sub_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = fvf.fvf_sub_form_id) as form_name FROM form_via_form_sub_fields as fvf WHERE fvf_sub_form_id = ".$array_arg->left_node_id." AND fvf_sub_field_type IN (".$answer_types.") AND deleted_at = '0000-00-00 00:00:00'");

            /*@kiran@8-5-2023 The query matched the modified form_fields node with the node1 column of the node connector table, which includes subforms in the sub_node_no table.*/
            $res = $this->db->query("SELECT sf.fvf_sub_field_id as question_id,sf.fvf_sub_field_name as question_name,sf.fvf_sub_form_id as form_id,'sub' as form_type,sf.fvf_sub_field_type as answer_type,sm.fvf_sub_form_name as form_name FROM form_via_form_sub_fields sf JOIN form_via_form_sub_forms sm ON sf.fvf_sub_form_id = sm.fvf_sub_form_id WHERE sf.deleted_at = '0000-00-00 00:00:00' AND sm.deleted_at = '0000-00-00 00:00:00' AND sf.fvf_sub_field_type IN (".$answer_types.") AND sub_node_no = ".$array_arg->node1." AND sm.fvf_main_form_id = ".$array_arg->fvf_main_form_id."");
            if ($res->num_rows() > 0){
                $data = $res->result();
            }
        }
        return $data;
    }

     /*  get all question of left attach form to If Block depending on main form,sub form 
    *   Created By: Vipin
    *   Created At: 24 May 2023
    */
    public function getIfBlockWorkflowQuestions($array_arg){
        $data = array();
        if($array_arg->left_node_type == "main_form"){
            $res = $this->db->query("SELECT fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_form_id as form_id,'main' as form_type,fvf_main_field_type as answer_type,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = fvf.fvf_main_form_id) as form_name FROM form_via_form_main_fields as fvf WHERE fvf_main_form_id = ".$array_arg->left_node_id."  AND deleted_at = '0000-00-00 00:00:00'");
            if ($res->num_rows() > 0){
                $data = $res->result();
            }
        }
        if($array_arg->left_node_type == "sub_form"){
            $res = $this->db->query("SELECT sf.fvf_sub_field_id as question_id,sf.fvf_sub_field_name as question_name,sf.fvf_sub_form_id as form_id,'sub' as form_type,sf.fvf_sub_field_type as answer_type,sm.fvf_sub_form_name as form_name FROM form_via_form_sub_fields sf JOIN form_via_form_sub_forms sm ON sf.fvf_sub_form_id = sm.fvf_sub_form_id WHERE sf.deleted_at = '0000-00-00 00:00:00' AND sm.deleted_at = '0000-00-00 00:00:00'  AND sub_node_no = ".$array_arg->node1." AND sm.fvf_main_form_id = ".$array_arg->fvf_main_form_id."");
            if ($res->num_rows() > 0){
                $data = $res->result();
            }
        }
        if($array_arg->left_node_type == "secondary_form"){
            //@kiran@20-6-23 commented
            //$connector_if_data = $this->db->get_where('form_via_form_node_connector',array('node2'=>$array_arg->left_node_id,'nodeName'=>'secondary_form','fvf_main_form_id'=>$array_arg->fvf_main_form_id))->row();
            //@kiran@20-6-23 error related to formid //@kiran@28082025 - Connector ifblock issue resolved
            $connector_if_data = $this->db->get_where('form_via_form_node_connector',array('node2'=>$array_arg->node1,'nodeName'=>'secondary_form','fvf_main_form_id'=>$array_arg->fvf_main_form_id))->row();
            if($connector_if_data == null){
                return $data;
            }
            $res = $this->db->query("SELECT fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_form_id as form_id,'secondary' as form_type,fvf_main_field_type as answer_type,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = fvf.fvf_main_form_id) as form_name FROM form_via_form_main_fields as fvf WHERE fvf_main_form_id = ".$connector_if_data->typeID."  AND deleted_at = '0000-00-00 00:00:00'");
            if ($res->num_rows() > 0){
                $data = $res->result();
            }
        }
        return $data;
    }
    public function getSubformWorkflowListNew($array_arg){
        
        $this->db->where("connector_id",$array_arg->fvf_node_connector_id);
        $res = $this->db->get("form_via_form_workflows");
        
        if ($res->num_rows() > 0){
            
            $value = $res->row();

            if($value->form_type == "main"){

                $res_main_form = $this->db->query("SELECT fvf_main_form_name as question_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$value->form_id."'");
                $value->question_form_name = $res_main_form->row() ? $res_main_form->row()->question_form_name : "";

                $res_main = $this->db->query("SELECT fvf_main_field_name as question_name,fvf_main_field_type FROM form_via_form_main_fields WHERE fvf_main_field_id = '".$value->question_id."'");
                $value->question_name = $res_main->row() ? $res_main->row()->question_name : "";
                
                $answer_type = $res_main->row()->fvf_main_field_type;

                if($answer_type !="Number" && $answer_type !="Scoring" && $answer_type !="Textbox"){
                    $res_op = $this->db->query("SELECT fvf_main_field_option_name as option_name FROM form_via_form_main_field_options WHERE fvf_main_field_option_id = '".$value->option_id."'");
                    $value->option_name = $res_op->row() ? $res_op->row()->option_name : "";
                }else{
                    $value->option_name = $value->option_id;
                }

            }

            if($value->form_type == "sub"){

                $res_sub_form = $this->db->query("SELECT fvf_sub_form_name as question_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$value->form_id."'");
                $value->question_form_name = $res_sub_form->row() ? $res_sub_form->row()->question_form_name : "";
                
                $res_sub = $this->db->query("SELECT fvf_sub_field_name as question_name,fvf_sub_field_type FROM form_via_form_sub_fields WHERE fvf_sub_field_id = '".$value->question_id."'");
                $value->question_name = $res_sub->row() ? $res_sub->row()->question_name : "";

                $answer_type = $res_sub->row()->fvf_sub_field_type;

                if($answer_type !="Number" && $answer_type !="Scoring" && $answer_type !="Textbox"){
                    $res_op = $this->db->query("SELECT fvf_sub_field_option_name as option_name FROM form_via_form_sub_field_options WHERE fvf_sub_field_option_id = '".$value->option_id."'");
                    $value->option_name = $res_op->row() ? $res_op->row()->option_name : "";
                }else{
                    $value->option_name = $value->option_id;
                }
            }
            return $value;
        }else{
            return "";
        }
    }
    /*  get all list of all condition save in IF Block
    *   1=>Main Form ;2=>Sub Form ;3=>Secondary Form 
    *   Created By: Vipin
    *   Created At: 24 May 2023
    */
    public function getIfBlockWorkflowListNew($array_arg){
        //get all if block assign userlist #12june2023
        //@mitesh@19092026#IfBlockListMemory - avoid FIND_IN_SET subquery per row (OOM on large connectors)
        $this->db->select('*');
        $this->db->where("connector_id",$array_arg->fvf_node_connector_id);
        $this->db->where("deleted_at",null); //@kiran@12112025#ifblocksoftdelete
        $res = $this->db->get("form_via_form_if_blocks");
        
        if ($res->num_rows() > 0){
            
            $data = $res->result();
            $userNameMap = $this->buildIfBlockUserNameMap($data);
            $questionMetaMap = $this->buildIfBlockQuestionMetaMap($data);

            $result = array();
            foreach ($data as $value) {
                $value->assigned_user = $this->resolveIfBlockAssignedUserNames($value->if_block_users, $userNameMap);

                if($value->left_form_type == "1" || $value->left_form_type == "3"){
                    $metaKey = 'main_' . $value->question_id;
                    $formKey = 'main_form_' . $value->left_form_id;
                    $value->question_form_name = isset($questionMetaMap[$formKey]) ? $questionMetaMap[$formKey] : "";
                    $value->question_name = isset($questionMetaMap[$metaKey]) ? $questionMetaMap[$metaKey] : "";
                }

                if($value->left_form_type == "2"){
                    $metaKey = 'sub_' . $value->question_id;
                    $formKey = 'sub_form_' . $value->left_form_id;
                    $value->question_form_name = isset($questionMetaMap[$formKey]) ? $questionMetaMap[$formKey] : "";
                    $value->question_name = isset($questionMetaMap[$metaKey]) ? $questionMetaMap[$metaKey] : "";
                }
                $result[] = $value;
            }

            $result1 = array();
            foreach ($result as  $value) {
                $result1[$value->unique_id][] = $value;
            }
            
            return $result1;
        }else{
            return "";
        }
    }

    //@mitesh@19092026#IfBlockListMemory
    private function buildIfBlockUserNameMap($data)
    {
        $allUserIds = array();
        foreach ($data as $value) {
            if (empty($value->if_block_users)) {
                continue;
            }
            foreach (explode(',', $value->if_block_users) as $uid) {
                $uid = trim($uid);
                if ($uid !== '' && ctype_digit($uid)) {
                    $allUserIds[$uid] = true;
                }
            }
        }

        if (empty($allUserIds)) {
            return array();
        }

        $this->db->select("user_id, CONCAT(firstname, ' ', lastname) AS full_name", false);
        $this->db->where_in('user_id', array_map('intval', array_keys($allUserIds)));
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $rows = $this->db->get('users')->result();

        $map = array();
        foreach ($rows as $row) {
            $map[(string) $row->user_id] = $row->full_name;
        }
        return $map;
    }

    //@mitesh@19092026#IfBlockListMemory
    private function resolveIfBlockAssignedUserNames($ifBlockUsers, $userNameMap)
    {
        if ($ifBlockUsers === null || $ifBlockUsers === '') {
            return '';
        }

        $names = array();
        foreach (explode(',', $ifBlockUsers) as $uid) {
            $uid = trim($uid);
            if ($uid !== '' && isset($userNameMap[$uid])) {
                $names[] = $userNameMap[$uid];
            }
        }
        return implode(',', $names);
    }

    //@mitesh@19092026#IfBlockListMemory
    private function buildIfBlockQuestionMetaMap($data)
    {
        $mainQuestionIds = array();
        $mainFormIds = array();
        $subQuestionIds = array();
        $subFormIds = array();

        foreach ($data as $value) {
            if ($value->left_form_type == "1" || $value->left_form_type == "3") {
                if (!empty($value->question_id)) {
                    $mainQuestionIds[(int) $value->question_id] = true;
                }
                if (!empty($value->left_form_id)) {
                    $mainFormIds[(int) $value->left_form_id] = true;
                }
            }
            if ($value->left_form_type == "2") {
                if (!empty($value->question_id)) {
                    $subQuestionIds[(int) $value->question_id] = true;
                }
                if (!empty($value->left_form_id)) {
                    $subFormIds[(int) $value->left_form_id] = true;
                }
            }
        }

        $map = array();

        if (!empty($mainFormIds)) {
            $this->db->select('fvf_main_form_id, fvf_main_form_name');
            $this->db->where_in('fvf_main_form_id', array_keys($mainFormIds));
            foreach ($this->db->get('form_via_form_main_forms')->result() as $row) {
                $map['main_form_' . $row->fvf_main_form_id] = $row->fvf_main_form_name;
            }
        }

        if (!empty($mainQuestionIds)) {
            $this->db->select('fvf_main_field_id, fvf_main_field_name');
            $this->db->where_in('fvf_main_field_id', array_keys($mainQuestionIds));
            foreach ($this->db->get('form_via_form_main_fields')->result() as $row) {
                $map['main_' . $row->fvf_main_field_id] = $row->fvf_main_field_name;
            }
        }

        if (!empty($subFormIds)) {
            $this->db->select('fvf_sub_form_id, fvf_sub_form_name');
            $this->db->where_in('fvf_sub_form_id', array_keys($subFormIds));
            foreach ($this->db->get('form_via_form_sub_forms')->result() as $row) {
                $map['sub_form_' . $row->fvf_sub_form_id] = $row->fvf_sub_form_name;
            }
        }

        if (!empty($subQuestionIds)) {
            $this->db->select('fvf_sub_field_id, fvf_sub_field_name');
            $this->db->where_in('fvf_sub_field_id', array_keys($subQuestionIds));
            foreach ($this->db->get('form_via_form_sub_fields')->result() as $row) {
                $map['sub_' . $row->fvf_sub_field_id] = $row->fvf_sub_field_name;
            }
        }

        return $map;
    }
    public function getWorkflowMaterialResourceUserAnsOptions($ids,$answer_type){
        if(!$ids){return array(); }
        $ids_ex = explode(',', $ids);
        if($answer_type == "Resource"){
            $this->db->select("location_id as option_id,location_name as option_name");
            $this->db->where_in("location_id",$ids_ex);
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("locations");
            if ($res->num_rows() > 0){
                return $res->result();
            }
            return array();
        }
        if($answer_type == "Material"){
            $this->db->select("material_id as option_id,material_name as option_name");
            $this->db->where_in("material_id",$ids_ex);
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("materials_new");
            if ($res->num_rows() > 0){
                return $res->result();
            }
            return array();
        }
        if($answer_type == "User"){
            
            $this->db->select("user_id as option_id,CONCAT(firstname,' ',lastname) as option_name");
            $this->db->where_in("user_id",$ids_ex);
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("users");
            if ($res->num_rows() > 0){
                return $res->result();
            }
            return array();
        }
    }
    /* end*/

    //@kiran@7-8-2023 new workflow conditions
    public function getWorkflowConditionsApi($question_id){
        $this->db->select("id,answer_value,user_ids,is_user_dropdown,target_date_days");
        $this->db->where("question_id",$question_id);
        $this->db->from("form_via_form_action_node_conditions");
        $res = $this->db->get();
        if(!$res->num_rows() > 0)return (object)array();
        $result = $res->result();
        $data = array();
        foreach($result as $condition):
            $condition->workflow_user_names = "";
            $condition->workflow_target_date = "";
            $condition->user_id_ar = (object)array();
            if($condition->is_user_dropdown):
                $condition->user_id_ar = $this->User->getUserdataFromIds($condition->user_ids) ?? (object)array();
            else:
                $condition->workflow_user_names = $this->User->getUsernamesFromIds($condition->user_ids);
            endif;
            if($condition->target_date_days !==''):
                $condition->workflow_target_date = date('Y-m-d',strtotime('+ '.$condition->target_date_days." days"));
            endif;
            $data[] = $condition;
        endforeach;
        return $data;
    }
}

?>