<?php

Class Dynamic_label_model extends CI_Model {
	
    public function __destruct() {
        $this->db->close();
    }


    /*  GET list of dynamic label
    *   Created By: Vipin
    *   Created At: 28oct2023
    *   Logic Modified : 08-Dec-2023@kiran
    */
    public function dynamicLabelApi($arg){
        
        $check_module = "";
        if($arg->module_id):
            $check_module = " AND module_id = {$arg->module_id}";
        else:
            $check_module = " AND company_id = {$arg->company_id}";
        endif;
        if($arg->is_web == '1'){
            $this->db->select("nd.label_slug,(CASE WHEN ndm.web_name IS NOT NULL THEN ndm.web_name ELSE nd.label_name END) as label_name,ndm.is_column_display");
        }
        else{
            $this->db->select("nd.label_slug,(CASE WHEN ndm.app_name IS NOT NULL THEN ndm.app_name ELSE nd.label_name END) as label_name,ndm.is_column_display");
        }
        $this->db->from("new_dynamic_label nd");
        $this->db->join("new_dynamic_label_modulwise ndm","ndm.dynamic_label_id = nd.id {$check_module} ","left");
        if($arg->module_id):
            $this->db->where("(ndm.module_id = {$arg->module_id} OR ndm.module_id IS NULL)");
            $this->db->where('nd.label_type',2);
        else:
            $this->db->where("(ndm.company_id = {$arg->company_id} OR ndm.company_id IS NULL)");
            $this->db->where('nd.label_type',1);
        endif;
        
        //@kiran@14032024-Dynamic audit & detail screen
        if($arg->is_flag):
            $this->db->where("is_flag",1);
        endif;
        
        $this->db->where('(ndm.is_column_display = 1 OR ndm.is_column_display IS NULL OR nd.is_on_off = 0)');
        $this->db->order_by('nd.created_at','desc');
        $res = $this->db->get();

        //echo $this->db->last_query();die();

        if(!$res->num_rows() > 0){
            return false;
        }
        return $res->result();
    }


    public function dynamicLabelListApi($arg){

        $this->db->select('
            ans.user_id,
            ans.fvf_main_ans_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_form_id,
            ans.task_responsibility_id,
            ans.workflow_userids,
            ans.workflow_type,
            ans.fvf_main_field_name,
            ans.answer,
            ans.created_at,
            ans.task_status,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        if($arg->filter_status == 1)://Pending
            $this->db->where('ans.task_status !=',2);
        endif;
        if($arg->filter_status == 2)://Completed
            $this->db->where('ans.task_status',2);
        endif;
        $this->db->where('ans.is_nc_marked',1);
        $this->db->where("(ans.task_responsibility_id = {$arg->user_id} OR find_in_set({$arg->user_id},ans.workflow_userids))");
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->order_by("ans.created_at", "desc");
        
        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }
    
    //@kiran@22072025#areainActivityTTm - 391542 - Area to be shown in Activity & TTM listing screen.
    public function getDynamicSingleLabel($arg){
        if(!isset($arg->module_id) || empty($arg->module_id)){
            return false;
        }
        $this->db->select('nd.label_slug,(CASE WHEN ndm.web_name IS NOT NULL THEN ndm.web_name ELSE nd.label_name END) as label_name');
        $this->db->from('new_dynamic_label nd');
        $this->db->join('new_dynamic_label_modulwise ndm', 'ndm.dynamic_label_id = nd.id AND ndm.module_id = '.$arg->module_id, 'left');
        $this->db->where('nd.label_slug', $arg->label_slug);
        $this->db->where('nd.is_on_off', 1);
        if($arg->is_web == '1'){
            $this->db->where('ndm.web_name IS NOT NULL');
        } else {
            $this->db->where('ndm.app_name IS NOT NULL');
        }
        $this->db->where('(ndm.is_column_display = 1 OR ndm.is_column_display IS NULL OR nd.is_on_off = 0)');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return false;
        }
        return $res->row();
    }
    //end@kiran

}
?>