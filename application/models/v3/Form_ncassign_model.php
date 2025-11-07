<?php
//@kiran@09092025#ncassigntab_itc
Class Form_ncassign_model extends CI_Model {
    
    public function __destruct() {
        $this->db->close();
    }
    
    //@kiran@09092025#ncassigntab_itc
    public function auditsNCassignList($arg)
    {
        $factory_mgr_form_id = $this->findFactoryManagerForm(['module_id'=>$arg->module_id])->fvf_main_form_id;

        $ncApprovalStatusQ = "
        CASE 
            #Match if factory manager form is rejected then NC approval status is 0
            WHEN EXISTS (
                SELECT 1 FROM form_via_form_main_audit_answers ans5
                    WHERE ans5.linked_mainaudit_id = a.fvf_main_audit_id
                    AND ans5.fvf_main_form_id = ".$factory_mgr_form_id." 
                    AND ans5.answer = 'Reject'
                    AND ans5.created_at = (
                        SELECT MAX(ans6.created_at)
                        FROM form_via_form_main_audit_answers ans6
                        WHERE ans6.linked_mainaudit_id = a.fvf_main_audit_id
                        AND ans6.fvf_main_form_id = ".$factory_mgr_form_id."
                )
            ) THEN 0
            #If any NC is marked then check all NC are closed and approved at stage 3
            WHEN EXISTS (
                SELECT 1 
                FROM form_via_form_main_audit_answers ans2 
                WHERE ans2.fvf_main_audit_id = a.fvf_main_audit_id 
                AND ans2.is_nc_marked = 1
            ) THEN 
                CASE 
                    WHEN NOT EXISTS (
                        SELECT 1 
                        FROM form_via_form_main_audit_answers ans3 
                        WHERE ans3.fvf_main_audit_id = a.fvf_main_audit_id 
                        AND ans3.is_nc_marked = 1 
                        AND (
                            ans3.task_status != 2 
                            OR NOT EXISTS (
                                SELECT 1 
                                FROM form_via_form_nc_approvers nca 
                                WHERE nca.fvf_main_ans_id = ans3.fvf_main_ans_id 
                                AND nca.nc_approve_status = 1 
                                AND nca.nc_approval_stage = 3
                            )
                        )
                    ) THEN 1
                    ELSE 0
                END
            ELSE 0
        END as nc_approval_status";
        
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.linked_mainaudit_id,
            a.fvf_main_form_id,
            a.created_at as audit_date,
            f.is_display_resource,
            a.resource_id,
            a.area_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            a.approval_type,
            a.approve_status,
            f.fvf_main_form_name,
            a.proxy_date,
            f.is_fvf_main_proxydate,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            '.$ncApprovalStatusQ.',
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('form_via_form_main_audit_answers ans', 'ans.fvf_main_audit_id = a.fvf_main_audit_id');
        $this->db->join('users ur', 'ur.user_id = a.user_id', 'LEFT');
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save", 0);
        //Check if approval flow then audit should be approved 1 : Approved
        $this->db->where("(a.approve_status = 1 OR a.approval_type = 0)");
        //Check is area is assigned to login user
        $this->db->group_start();
        $this->db->where('a.area_id >', 0);
        $this->db->where("EXISTS (SELECT 1 FROM user_areas ua WHERE ua.area_id = a.area_id AND ua.user_id = {$arg->user_id})", null, false);
        $this->db->group_end();
        //end
        
        $arg->filter_status = $arg->filter_status ? $arg->filter_status : 0; #newapichanges@mitesh
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
            unset($arg->filter_json->resource_name);
        }

        //@mitesh@02052024#audit_approval_filter
        $this->Form_task_model->mainFormCIQuery($arg); #newapichanges@mitesh
        //End@mitesh@02052024#audit_approval_filter

        if($arg->filter_status == 1)://Pending//3 as Returned
            $this->db->having('nc_approval_status',0);
        endif;
        if($arg->filter_status == 2)://1:Completed : All NC closed and approved
            $this->db->having('nc_approval_status', 1);
        endif;
        
        $this->db->group_by("a.fvf_main_audit_id");
        $this->db->order_by("a.created_at", "desc");

        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();

        log_message("debug",$this->db->last_query());

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }
    public function auditDetailNCassign($arg){

        //@kiran@19092025 - Show last repeat question in each question
        $subquery = $this->db->select('MAX(fvf_main_ans_id) as max_ans_id, fvf_main_field_id')
        ->from('form_via_form_main_audit_answers')
        ->where('deleted_at', '0000-00-00 00:00:00')
        ->where('fvf_main_audit_id', $arg->fvf_main_audit_id)
        ->group_by('fvf_main_field_id')
        ->get_compiled_select();
        //end@kiran

        $this->db->select('a.fvf_main_audit_id , adt.area_id ,a.fvf_main_ans_id,a.fvf_main_field_name, adt.fvf_main_form_id ,a.fvf_section_name, a.answer, a.user_id , a.created_at , a.task_status , a.task_responsibility_id , a.task_target_date , a.task_assigned_at , a.task_completion_at , CONCAT(u.firstname," ",u.lastname) as task_responsibility_name, 
        a.answer_remark,
        a.closureform_audit_id,
        a.task_remark,
        fs.fvf_max_question_number,
        (
            CASE 
                WHEN 
                    a.task_status = 1 AND a.bot_engine = "nc-reopen"  THEN "Re-assigned" 
                WHEN 
                    a.task_status = 1 THEN "Assigned" WHEN a.task_status = 2 THEN "Closed" 
                WHEN 
                    a.task_status = 0 THEN "NA" END) 
            as nc_status_name
        ')
        ->from('form_via_form_main_audit_answers a')
        ->join('form_via_form_main_audits adt','a.fvf_main_audit_id = adt.fvf_main_audit_id','inner')
        ->join('form_via_form_main_fields fs','a.fvf_main_field_id = fs.fvf_main_field_id','inner')
        ->join('users u', 'a.task_responsibility_id = u.user_id', 'LEFT')
        ->join("($subquery) as latest", 'a.fvf_main_ans_id = latest.max_ans_id', 'inner') //@kiran@19092025 - Show last repeat question in each question
        ->where('a.deleted_at', '0000-00-00 00:00:00')
        ->where('a.fvf_main_audit_id', $arg->fvf_main_audit_id)
        ->where('adt.module_id', $arg->module_id)
        ->order_by('adt.created_at','desc');
        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }
        $query = $this->db->get();
        $answers = $query->result();
        if(empty($answers)){
            return [];
        }
        return $answers;
    }
    
    function findFactoryManagerForm($arg){
        $factory_mgr_tagname = 'itc_factory_manager_form'; //This tag need to assigned to factory manager form
        if($arg['module_id'] && !$arg['main_form_id']){
            $factFormData = $this->db->select('f.fvf_main_form_id')
                ->from('form_via_form_main_forms f')
                ->join('global_tags gt','f.global_tag_id = gt.global_tag_id')
                ->where('f.module_id',$arg['module_id'])
                ->where('f.deleted_at','0000-00-00 00:00:00')
                ->where('gt.global_tag_name',$factory_mgr_tagname)
                ->order_by('f.fvf_main_form_id','DESC')
                ->get()
                ->row();
            return $factFormData;
        }
        $factFormData = $this->db->select('f.fvf_main_form_id')
            ->from('form_via_form_main_forms f')
            ->join('global_tags gt','f.global_tag_id = gt.global_tag_id')
            ->where('f.linked_main_form',$arg['main_form_id'])
            ->where('f.deleted_at','0000-00-00 00:00:00')
            ->where('gt.global_tag_name',$factory_mgr_tagname)
            ->get()
            ->row();
        return $factFormData;
    }

    function findAdminManagerForm($arg){
        $admin_mgr_tagname = 'itc_admin_manager_form'; //This tag need to assigned to admin approval form
        $adminFormData = $this->db->select('f.fvf_main_form_id')
            ->from('form_via_form_main_forms f')
            ->join('global_tags gt','f.global_tag_id = gt.global_tag_id')
            ->where('f.linked_main_form',$arg['main_form_id'])
            ->where('f.deleted_at','0000-00-00 00:00:00')
            ->where('gt.global_tag_name',$admin_mgr_tagname)
            ->get()
            ->row();
        return $adminFormData;
    }

    function findAdminEditApprovalForm($arg){
        $admin_mgr_tagname = 'itc_admin_editapr_form'; //This tag need to assigned to admin approval form
        $adminFormData = $this->db->select('f.fvf_main_form_id, f.linked_main_form')
            ->from('form_via_form_main_forms f')
            ->join('global_tags gt','f.global_tag_id = gt.global_tag_id')
            ->where('f.linked_main_form',$arg['main_form_id'])
            ->where('f.deleted_at','0000-00-00 00:00:00')
            ->where('gt.global_tag_name',$admin_mgr_tagname)
            ->get()
            ->row();
        return $adminFormData;
    }

    //end@kiran@09092025

    //@kiran@29092025#ncassigntab_itc
    function calculateObtainedScorePercentage($obtained_score, $max_score){
        if($max_score > 0){
            return round(($obtained_score / $max_score) * 100, 2);
        }
        return null;
    }
    //end@kiran@29092025#ncassigntab_itc
    
    //@kiran@03102025#ncassigntab_itc - Validate Admin Edit & approval form is submitted or not
    public function validateAdminEditApprovalForm($audit_id,$form_id){
        $isAdminEditAprForm = $this->findAdminEditApprovalForm(['main_form_id'=>$form_id]);
        if(!$isAdminEditAprForm){
            return false; //If no admin edit & approval form is assigned then return false , allow repeat question without condition related to ITC adminform
        }
        //Check Admin Edit & approval form is submitted or not
        $this->db->select('fvf_main_audit_id');
        $this->db->from('form_via_form_main_audits');
        $this->db->where('linked_mainaudit_id', $audit_id);
        $this->db->where('fvf_main_form_id', $isAdminEditAprForm->fvf_main_form_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->limit(1);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return true;
        }
        return false;
    }
    //end@kiran
    
}
?>