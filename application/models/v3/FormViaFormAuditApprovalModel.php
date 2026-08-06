<?php

Class FormViaFormAuditApprovalModel extends CI_Model {
    
    public function __destruct() {
        $this->db->close();
    }

    

    public function mainAuditNCListApi($arg){

        //@gunjan@03072024 - get all audits with sent for approval status with colum is_remark_checked on behalf of audit id
        //End
        
        //@kiran@09012025#questionncapprovers - answer_nc_approvers clm users condition added

        $status_check = "";
        /*
        * @mitesh06062024
        * Status filter will not applied if audit_id is passed to get NC Audits details api
        if(!$arg->filter_json) #Default - When there is no filter applied
        {
            $status_check = " AND ans.task_status != 2";
        }*/

        $arg->offset = $arg->offset !== '' ? $arg->offset : 0;

        //@mitesh@11022026#AnswerRemarkColumn - Added section join to get section name to get process name infront of section name. ex. 10.1 - Incoming Material
        $sql = "(SELECT
                ans.user_id,
                ans.fvf_main_audit_id AS audit_id,
                ans.is_remark_checked,
                ans.fvf_main_ans_id AS answer_id,
                ans.fvf_section_id,
                ans.fvf_main_field_name AS question_name,
                ans.is_secondary_audit,
                COALESCE(app.nc_approve_status, 0) AS nc_approve_status,
                a.nc_id,
                a.nc_audit_id,
                ans.created_at AS audit_date,
                ans.deleted_at,
                ans.task_status,
                f.fvf_main_form_name AS form_name,
                f.fvf_main_form_id,
                CASE WHEN FIND_IN_SET($arg->user_id, f.fvf_nc_approvers) > 0 THEN 1 ELSE 0 END AS fvf_nc_approvers,
                a.linked_mainaudit_id,
                f.linked_main_form,
                f.is_display_resource,
                a.resource_id,
                a.sku_id,
                f.fvf_form_main_question,
                a.sku_question,
                CONCAT(ur.firstname, ' ', ur.lastname) AS audited_by,
                '1' AS type_flag,
                f.nc_form_id,
                f.is_self_nc_approve,
                a.user_id as auditor_id,
                ans.workflow_ncform_id,
                ans.answer,
                ans.answer_remark,
                s.fvf_section_name,
                ans.option_nc_form_id
            FROM
                form_via_form_main_audit_answers ans
            JOIN
                form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            JOIN
                form_via_form_main_sections s ON s.fvf_section_id = ans.fvf_section_id
            JOIN
                form_via_form_main_forms f ON f.fvf_main_form_id = ans.fvf_main_form_id
            LEFT JOIN
                users ur ON ur.user_id = ans.user_id
            LEFT JOIN
                form_via_form_nc_approvers app ON app.fvf_main_ans_id = ans.fvf_main_ans_id
            JOIN (
                SELECT fvf_main_audit_id
                FROM form_via_form_main_audits
                WHERE (fvf_main_audit_id = {$arg->audit_id} OR linked_mainaudit_id = {$arg->audit_id})
                AND deleted_at = '0000-00-00 00:00:00'
            ) AS relevant_audits ON ans.fvf_main_audit_id = relevant_audits.fvf_main_audit_id
            OR a.nc_audit_id = relevant_audits.fvf_main_audit_id
            WHERE
                f.module_id = {$arg->module_id}
                AND ans.is_nc_marked = 1
                {$status_check}
                AND 
                (
                    ( 
                        f.is_self_nc_approve = 0
                        AND 
                        ( 
                            FIND_IN_SET($arg->user_id, f.fvf_nc_approvers) > 0
                            OR
                            FIND_IN_SET($arg->user_id, ans.answer_nc_approvers) > 0
                        )
                    )
                    OR (f.is_self_nc_approve != 0 AND a.user_id = {$arg->user_id})
                )
                AND ans.deleted_at = '0000-00-00 00:00:00'
                AND f.deleted_at = '0000-00-00 00:00:00'
                AND a.deleted_at = '0000-00-00 00:00:00'
                AND ans.task_status=2
                AND ans.is_remark_checked > 0
                
        ";
        
        //AND ((ans.task_responsibility_id = {$arg->user_id})  OR FIND_IN_SET($arg->user_id, f.fvf_nc_approvers))
        //@gunjan@13092024 - Above code commented by gunjan and added Conditional logic based on f.is_self_nc_approve
        
        //@gunjan@13092024 - Added is_remark_checked > 0 condition in query to view only those audits which are sent for approval

        //@mitesh@02052024#auditncadvancedfilter
        //unset($arg->filter_json->resource_name);#Remove resource name filter for Tasktome-NC list
        $sql .= $this->mainFormQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#auditncadvancedfilter

        //@kiran@24062024 - Feature - Only Approved audit to be listed in Audit NC Screen
        //Code commented @kiran@26062024 - Confirmed with Rajat sir
        //$sql .= " AND (a.approve_status = 1 OR approval_type = 0)"; // approval_type 0 means no approval flow
        //End
        
        $sql .=" GROUP BY ans.fvf_main_ans_id ) ORDER BY audit_date DESC
        LIMIT {$arg->offset}, {$arg->pagelimit}";

        $res = $this->db->query($sql);

        log_message("debug",$this->db->last_query());
        
        if (!$res->num_rows() > 0) {
            return false;
        }

        return $res->result();
    }
    
    
    public function mainFormCIQuery($arg)
    {
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) :
            $filter_json_ex = $arg->filter_json;

            $this->db->group_start();
            
            if (isset($filter_json_ex->checksheet_name) && $filter_json_ex->checksheet_name) :
                $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
            endif;
            if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                $this->db->or_where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
            endif;
            if (isset($filter_json_ex->main_answer) && $filter_json_ex->main_answer) :
                $this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$filter_json_ex->main_answer}%'", false); 
            endif;
            if (isset($filter_json_ex->auditor_name) && $filter_json_ex->auditor_name) :
                $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $filter_json_ex->auditor_name);
            endif;
            if (isset($filter_json_ex->unique_no) && $filter_json_ex->unique_no) :
                $this->db->or_like('a.form_unique_number', $filter_json_ex->unique_no);
            endif;
            if (isset($filter_json_ex->resource_name) && $filter_json_ex->resource_name) :
                $this->db->or_like('la.location_name', $filter_json_ex->resource_name);
            endif;
            $this->db->group_end();
        endif;

        if (!isset($this->Form_task_model)) {
            $this->load->model('v3/Form_task_model');
        }
        //@mitesh@20072026#TTM_Search - NC audit approval CI lists: apply general_search AND with existing filters
        $this->Form_task_model->applyTtmGeneralSearchCI($arg, 'main');
    }

    public function mainFormQuery($arg)
    {
        $sql = "";

        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) {
            $filter_json_ex = $arg->filter_json;

            $status_check = "";
            if(!$filter_json_ex->filter_status || $filter_json_ex->filter_status == 1)://Pending
                $status_check = " AND ans.task_status != 2";
            endif;
            if($filter_json_ex->filter_status == 2)://Completed
                $status_check = " AND ans.task_status = 2";
            endif;
            
            $applyOr = false;
            $sql.=" {$status_check} ";

            $filterStatus = $filter_json_ex->filter_status;
            unset($filter_json_ex->filter_status);

            if (array_filter((array)$arg->filter_json)) {
                $sql.= " AND (";
        
                if (isset($filter_json_ex->checksheet_name) && $filter_json_ex->checksheet_name) :
                    $sql.= " (f.fvf_main_form_name LIKE '%{$filter_json_ex->checksheet_name}%' OR f.checksheet_masking_name LIKE '%{$filter_json_ex->checksheet_name}%') ";
                    $applyOr = true;
                endif;

                if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                    if($applyOr)
                    {
                        $sql.= " OR ";
                    }
                    $sql.= " ans.fvf_main_audit_id LIKE '%{$filter_json_ex->ticket_no}%' ";
                    $applyOr = true;
                endif;

                if (isset($filter_json_ex->main_answer) && $filter_json_ex->main_answer) :
                    if($applyOr)
                    {
                        $sql.= " OR ";
                    }
                    $sql.= " ans.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ans.fvf_main_audit_id AND fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$filter_json_ex->main_answer}%'  )";
                    $applyOr = true;
                endif;

                if (isset($filter_json_ex->auditor_name) && $filter_json_ex->auditor_name) :
                    if($applyOr)
                    {
                        $sql.= " OR ";
                    }
                    $sql.= " CONCAT(ur.firstname,' ',ur.lastname) LIKE '%{$filter_json_ex->auditor_name}%' ";
                    $applyOr = true;
                endif;
                
                if (isset($filter_json_ex->unique_no) && $filter_json_ex->unique_no) :
                    if($applyOr)
                    {
                        $sql.= " OR ";
                    }
                    $sql.= " a.form_unique_number LIKE '%{$filter_json_ex->unique_no}%' ";
                endif;
                
                $sql.=" ) ";
            }

            $filter_json_ex->filter_status = $filterStatus;
        }

        if (!isset($this->Form_task_model)) {
            $this->load->model('v3/Form_task_model');
        }
        //@mitesh@20072026#TTM_Search - Append general_search to NC audit approval raw SQL filters
        $sql .= $this->Form_task_model->buildTtmGeneralSearchSql($arg);

        return $sql;
    }
    
    public function ncAuditApprovalList($arg)
    {
        $this->db->select('
            ans.user_id,
            ans.fvf_main_ans_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_form_id,
            ans.task_responsibility_id,
            ans.fvf_main_field_name,
            ans.answer,
            ans.created_at,
            ans.task_status,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            IFNULL(nca.nc_approve_status,0) as nc_approve_status,
            f.fvf_main_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->join('form_via_form_nc_approvers nca', 'nca.fvf_main_ans_id = ans.fvf_main_ans_id', 'LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        $this->db->where('IFNULL(ans.is_nc_hold, 0) !=',1);
        $this->db->where('ans.task_status',2);
        
        $arg->filter_status = 0;
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
        }

        if($arg->filter_status == 1)://Pending//3 as Returned
            $this->db->where('(nca.fvf_main_ans_id IS NULL)', null, false);
            //@kiran@23012024-removed: OR nca.nc_approve_status = 3
        endif;
        if($arg->filter_status == 2)://1:Approved
            $this->db->where('nca.nc_approve_status', 1);
        endif;
        if($arg->filter_status == 3)://Rejected
            $this->db->where('nca.nc_approve_status', 2);
        endif;

        $this->db->where('ans.is_nc_marked',1);
        $this->db->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');

        //@mitesh@02052024#nc_audit_filter
        $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#nc_audit_filter
        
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

    

    public function allNcListApiBackup($arg)
    {
        $arg->filter_status = 1; #Default Pending Status data will be retrived
        
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
            unset($arg->filter_json->resource_name);
        }
        
        $this->db->select("
            ans.user_id,
            ans.fvf_main_audit_id as audit_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_ans_id AS answer_id,
            ans.fvf_main_field_name AS question_name,
            ans.is_secondary_audit,
            ans.created_at AS audit_date,
            CASE 
                WHEN (ans.task_status = 1) THEN 1 
                ELSE ({$arg->filter_status}) 
            END AS task_status, 
            ans.task_status as ans_task_status,
            
            f.fvf_main_form_name AS form_name,
            f.fvf_main_form_id,
            a.linked_mainaudit_id,
            f.linked_main_form,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            CONCAT(ur.firstname, ' ', ur.lastname) AS audited_by,
            '1' AS type_flag
        ");
        
        $this->db->from('form_via_form_main_audit_answers ans');
        //$this->db->join('form_via_form_main_audit_answers alink',"alink.linked_mainaudit_id = ans.fvf_main_audit_id AND alink.deleted_at = '0000-00-00 00:00:00'",'LEFT');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');

        $this->db->where("f.is_informationform", 0);
        $this->db->where("f.module_id", $arg->module_id);
        //$this->db->where("a.linked_mainaudit_id", 0);
        $this->db->where("a.is_secondary_audit", 0);
        //$this->db->where("ans.is_remark_checked", 1);
        $this->db->where(("(a.nc_id = 0 OR a.nc_id IS NULL) AND a.is_secondary_audit = 0"));

        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        
        $this->db->where("a.is_draft_save",0);

        // $this->db->group_start();
        // $this->db->where("ans.is_nc_marked", 1);
        // $this->db->or_where("alink.is_nc_marked", 1);
        // $this->db->group_end();
        $this->db->where("a.user_id", $arg->user_id);
        //$this->db->where("(ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET('".$arg->user_id."',ans.workflow_userids))");

        if($arg->filter_status)
        {
            $this->db->where("(ans.task_status = {$arg->filter_status})");
            //$this->db->where("(ans.task_status = {$arg->filter_status} OR alink.task_status = {$arg->filter_status})");
        }

        //@mitesh@02052024#filter
        $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#filter

        $this->db->order_by("ans.created_at", "desc");
        $this->db->group_by("a.fvf_main_audit_id");
      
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

    public function allNcListApi($arg)
    {
        $arg->filter_status = 1; #Default sent for approval data will be retrived
        
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
            unset($arg->filter_json->resource_name);
        }
        
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
        $this->db->select("ans.user_id,
            ans.fvf_main_audit_id as audit_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_ans_id AS answer_id,
            ans.fvf_main_field_name AS question_name,
            ans.is_secondary_audit,
            f.fvf_nc_approvers,
            a.user_id as auditor_id,
            ans.created_at AS audit_date,
            CASE 
                WHEN (ans.task_status = 1) THEN 1 
                ELSE ({$arg->filter_status}) 
            END AS task_status, 
            ans.task_status as ans_task_status,
            
            f.fvf_main_form_name AS form_name,
            f.fvf_main_form_id,
            a.linked_mainaudit_id,
            f.linked_main_form,
            f.is_display_resource,
            a.resource_id,
            a.area_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            a.proxy_date,
            f.is_fvf_main_proxydate,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            //@mitesh@20072026#TTM_Search - Alias users as `ur` so shared applyTtmGeneralSearchCI auditor-name match works
            CONCAT(ur.firstname, ' ', ur.lastname) AS audited_by,
            '1' AS type_flag ");
            
        $this->db->from('form_via_form_main_audits AS a');
        
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = a.user_id','LEFT'); //@mitesh@20072026#TTM_Search - ur alias for TTM quick search
        $this->db->join('form_via_form_main_audit_answers ans', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');

        //@gunjan@29082024 - Conditional logic based on f.is_self_nc_approve
        // $this->db->group_start(); // Start of grouped condition
        // $this->db->where('f.is_self_nc_approve', 0)
        //     ->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        //    //->where("FIND_IN_SET($arg->user_id, f.fvf_nc_approvers)");
        // $this->db->or_group_start(); // Nested or condition
        // $this->db->where('f.is_self_nc_approve !=', 0)
        //     ->where('a.user_id', $arg->user_id);
        // $this->db->group_end(); // End of grouped condition
        // $this->db->group_end(); // End of entire condition group
        //@end

        //@kiran@09012025#questionncapprovers
        $this->db->group_start();   
            $this->db->group_start(); // First grouping for is_self_nc_approve = 0
                $this->db->where('f.is_self_nc_approve', 0);
                $this->db->group_start(); // Nested group for LIKE conditions
                    $this->db->like('f.fvf_nc_approvers', $arg->user_id, 'both');
                    $this->db->or_like('ans.answer_nc_approvers', $arg->user_id, 'both');
                $this->db->group_end();
            $this->db->group_end();
            $this->db->or_group_start(); // OR condition for is_self_nc_approve != 0
                $this->db->where('f.is_self_nc_approve !=', 0);
                $this->db->where('a.user_id', $arg->user_id);
            $this->db->group_end();
        $this->db->group_end();
        //End@kiran
        
        $this->db->where("f.is_informationform", 0);
        //$this->db->or_where("FIND_IN_SET($arg->user_id, f.fvf_nc_approvers)");
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.is_secondary_audit", 0);

        // Adding OR condition with FIND_IN_SET
        // $this->db->group_start();
        // $this->db->or_where("FIND_IN_SET($arg->user_id, f.fvf_nc_approvers)");
        // $this->db->group_end();

        

        //$this->db->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        $this->db->where(("(a.nc_id = '' OR a.nc_id IS NULL) AND a.is_secondary_audit = 0"));
        
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        
        $this->db->where("a.is_draft_save",0);
        if($arg->filter_status==1)
        {
            $this->db->where("(ans.is_remark_checked = 1)");
        }
        // AND ((ans.task_responsibility_id = {$arg->user_id})  OR FIND_IN_SET($arg->user_id, f.fvf_nc_approvers))
       //$this->db->or_where("a.user_id", $arg->user_id); @gunjan@02092024 - code commented by gunjan to display NC audits as per approver id 
       
        if($arg->filter_status)
        {
            $this->db->where("(ans.is_remark_checked = {$arg->filter_status})");
            //$this->db->where("(ans.task_status = {$arg->filter_status} OR alink.task_status = {$arg->filter_status})");
        }
        
        //@mitesh@02052024#filter
       // $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#filter

        //@mitesh@20072026#TTM_Search - Wire general_search into NC Approval Audits list (allNcListApi); modal filter CI stays commented to preserve existing filter behavior
        if (!isset($this->Form_task_model)) {
            $this->load->model('v3/Form_task_model');
        }
        $this->Form_task_model->applyTtmGeneralSearchCI($arg, 'main');
        
        
        $this->db->order_by("a.fvf_main_audit_id", "desc");
        $this->db->group_by("a.fvf_main_audit_id");
       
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
}
?>