<?php

Class Form_task_model extends CI_Model {
    
    public function __destruct() {
        $this->db->close();
    }

    // mainauditnclistapi
    public function mainAuditNCListApiOldFn($arg)
    {
        //@kiran@24062024 - Add a check for whether the closure form is available
        // Added nc_form_id & workflow_ncform_id
        //End

        $status_check = "";
        if(!$arg->filter_json) #Default - When there is no filter applied
        {
            $status_check = " AND ans.task_status != 2";
        }

        //@mitesh-30052024-Filter by audit id
        $audit_id_query = "";
        if($arg->audit_id)
        {
            $audit_id_query = " AND (ans.linked_mainaudit_id = {$arg->audit_id} OR ans.fvf_main_audit_id = {$arg->audit_id})";
        }
        //@End--mitesh-30052024-Filter by audit id

        $arg->offset = $arg->offset !== '' ? $arg->offset : 0;

        $sql = "(SELECT 
            ans.user_id,
            ans.fvf_main_audit_id as audit_id,
            ans.fvf_main_ans_id as answer_id, 
            ans.fvf_main_field_name as question_name, 
            ans.is_secondary_audit, 
            ans.created_at as audit_date, 
            ans.task_status, 
            f.fvf_main_form_name as form_name, 
            f.fvf_main_form_id,
            a.linked_mainaudit_id,
            f.linked_main_form,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            CONCAT(ur.firstname, ' ', ur.lastname) as audited_by,
            '1' AS type_flag
        FROM
            form_via_form_main_audit_answers ans
        JOIN 
            form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
        JOIN 
            form_via_form_main_forms f ON f.fvf_main_form_id = ans.fvf_main_form_id
        LEFT JOIN 
            users ur ON ur.user_id = ans.user_id
        WHERE 
        f.module_id = {$arg->module_id}
        {$audit_id_query}
        AND ans.is_nc_marked = 1
        AND (ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET({$arg->user_id}, ans.workflow_userids))
        {$status_check}
        AND ans.deleted_at = '0000-00-00 00:00:00'
        AND f.deleted_at = '0000-00-00 00:00:00'
        AND a.deleted_at = '0000-00-00 00:00:00'
        ";

        //@mitesh@02052024#auditncadvancedfilter
        unset($arg->filter_json->resource_name);#Remove resource name filter for Tasktome-NC list
        $sql .= $this->mainFormQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#auditncadvancedfilter
        
        $sql .=") ORDER BY audit_date DESC
        LIMIT {$arg->offset}, {$arg->pagelimit}";

        $res = $this->db->query($sql);
        if (!$res->num_rows() > 0) {
            return false;
        }

        return $res->result();
    }

    public function mainAuditNCListApi($arg){

        //@kiran@24062024 - Add a check for whether the closure form is available
        // Added nc_form_id & workflow_ncform_id
        //End

        //@kiran@09012025#questionncapprovers - new column added in selct answer_nc_approvers

        //@kiran@30072024#ncsecondaryclosure
        //OR FIND_IN_SET({$arg->user_id}, ans.nc_secondary_users)
        //end@kiran@30072024#ncsecondaryclosure
        
        $status_check = "";
        /*
        * @mitesh06062024
        * Status filter will not applied if audit_id is passed to get NC Audits details api
        if(!$arg->filter_json) #Default - When there is no filter applied
        {
            $status_check = " AND ans.task_status != 2";
        }*/
        //@gunjan@15072024 - Added is_remark_checked and nc_approve_status column for getting sent for approval sataus and approval status in NC audit list
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        $arg->offset = $arg->offset !== '' ? $arg->offset : 0;
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
        $sql = "(SELECT
                ans.user_id,
                ans.fvf_main_audit_id AS audit_id,
                ans.fvf_main_ans_id AS answer_id,
                ans.fvf_main_field_name AS question_name,
                ans.is_secondary_audit,
                a.nc_id,
                a.nc_audit_id,
                ans.created_at AS audit_date,
                ans.deleted_at,
                ans.task_status,
                ans.is_remark_checked,
                app.nc_approve_status,
                f.fvf_main_form_name AS form_name,
                COALESCE(f.fvf_nc_approvers, 0) AS fvf_nc_approvers,
                f.fvf_main_form_id,
                a.linked_mainaudit_id,
                f.linked_main_form,
                f.is_display_resource,
                a.resource_id,
                a.area_id,
                a.sku_id,
                f.fvf_form_main_question,
                a.sku_question,
                CONCAT(ur.firstname, ' ', ur.lastname) AS audited_by,
                '1' AS type_flag,
                f.nc_form_id,
                f.is_self_nc_approve,
                f.checksheet_masking_name,
                f.is_checksheet_display_type,
                f.is_checksheet_question,
                a.user_id as auditor_id,
                ans.workflow_ncform_id,
                ans.option_nc_form_id,
                ans.answer,
                ans.answer_remark,
                ans.nc_secondary_users,
                a.proxy_date,
                f.is_fvf_main_proxydate,
                ans.task_responsibility_id,
                ans.workflow_userids,
                ans.answer_nc_approvers,
                ans.closureform_audit_id,
                ans.fvf_main_field_id as question_id,
                ans.fvf_section_name,
                a.process_cate_auditcolor,
                ans.rejection_remark
            FROM
                form_via_form_main_audit_answers ans
           
            JOIN
                form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
            JOIN
                form_via_form_main_forms f ON f.fvf_main_form_id = ans.fvf_main_form_id
            LEFT JOIN
                (SELECT DISTINCT fvf_main_ans_id, nc_approve_status
                 FROM form_via_form_nc_approvers) app ON app.fvf_main_ans_id = ans.fvf_main_ans_id

            LEFT JOIN
                users ur ON ur.user_id = ans.user_id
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
                AND ( ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET({$arg->user_id}, ans.workflow_userids) OR FIND_IN_SET({$arg->user_id}, ans.nc_secondary_users) )
                AND ans.deleted_at = '0000-00-00 00:00:00'
                AND f.deleted_at = '0000-00-00 00:00:00'
                AND a.deleted_at = '0000-00-00 00:00:00'
                AND (app.fvf_main_ans_id IS NOT NULL OR app.fvf_main_ans_id IS NULL)
        ";

        //@mitesh@02052024#auditncadvancedfilter
        unset($arg->filter_json->resource_name);#Remove resource name filter for Tasktome-NC list
        $sql .= $this->mainFormQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#auditncadvancedfilter

        //@kiran@24062024 - Feature - Only Approved audit to be listed in Audit NC Screen
        //Code commented @kiran@26062024 - Confirmed with Rajat sir
        //$sql .= " AND (a.approve_status = 1 OR approval_type = 0)"; // approval_type 0 means no approval flow
        //End
        
        //@kiran@12092025#ncassigntab_itc - The code has been added to resolve the issue related to multiple NC approval status entries against a single answer showing multiple records in the NC list. A GROUP BY clause has been added using ans.fvf_main_ans_id.
        
        $sql .=" GROUP BY ans.fvf_main_ans_id ) ORDER BY answer_id DESC
        LIMIT {$arg->offset}, {$arg->pagelimit}";
        
        //@kiran@21082024 - BUG - NC Listing View Showing Duplicate : changed order by audit_date to order by answer_id

        $res = $this->db->query($sql);
        if (!$res->num_rows() > 0) {
            return false;
        }

        return $res->result();
    }
    
    public function auditsNCListApi($arg){

        //@kiran@24062024 - Add a check for whether the closure form is available
        // Added nc_form_id & workflow_ncform_id
        //End

        //@kiran@03072025#feature_answer_remark_label - answer_remark added

        $status_check = "";
        $status_check_user = '';
        /*
        #newapichanges@mitesh
        if(!$arg->filter_status || $arg->filter_status == 1)://Pending
            $status_check = " AND ans.task_status != 2";
        endif;
        if($arg->filter_status == 2)://Completed
            $status_check = " AND ans.task_status = 2";
        endif;
        */
        if(!$arg->filter_json) #Default - When there is no filter applied
        {
            $status_check = " AND ans.task_status != 2";
            $status_check_user = " AND (ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET({$arg->user_id}, ans.workflow_userids))";
        }

        $arg->offset = $arg->offset !== '' ? $arg->offset : 0;
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
        $sql = "(SELECT 
            ans.user_id,
            ans.fvf_main_audit_id as audit_id,
            ans.fvf_main_ans_id as answer_id, 
            ans.fvf_main_field_name as question_name, 
            ans.is_secondary_audit, 
            ans.created_at as audit_date, 
            ans.task_status, 
            f.fvf_main_form_name as form_name, 
            f.fvf_main_form_id,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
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
            CONCAT(ur.firstname, ' ', ur.lastname) as audited_by,
            '1' AS type_flag,
            f.nc_form_id,
            ans.workflow_ncform_id,
            ans.option_nc_form_id,
            ans.answer_remark,
            ans.fvf_main_field_id as question_id,
            a.process_cate_auditcolor
        FROM
            form_via_form_main_audit_answers ans
        JOIN 
            form_via_form_main_audits a ON a.fvf_main_audit_id = ans.fvf_main_audit_id
        JOIN 
            form_via_form_main_forms f ON f.fvf_main_form_id = ans.fvf_main_form_id
        LEFT JOIN 
            users ur ON ur.user_id = ans.user_id
        WHERE 
        f.module_id = {$arg->module_id}
        AND ans.is_nc_marked = 1
        AND a.is_draft_save = 0
        
        {$status_check} {$status_check_user}
        AND ans.deleted_at = '0000-00-00 00:00:00'
        AND f.deleted_at = '0000-00-00 00:00:00'
        AND a.deleted_at = '0000-00-00 00:00:00'
        ";

        // @bhavesh@24032026#tasktome-nc-list-all-nc-list
        // remove this condition for show all NC list as per requirement 
        // In case of pending state - NC should be visible to every assigned user 
        // in case of closed state - NC should be visible to that user only  which has closed it also it should not be visible in other's completed filter.
        // removed this line and added condition in mainFormQuery function
        // AND (ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET({$arg->user_id}, ans.workflow_userids))
        
        //@mitesh@02052024#auditncadvancedfilter
        unset($arg->filter_json->resource_name);#Remove resource name filter for Tasktome-NC list
        $sql .= $this->mainFormQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#auditncadvancedfilter
       
        $sql .=") UNION ALL

        (SELECT 
            ans.user_id, 
            ans.fvf_sub_audit_id as audit_id, 
            ans.fvf_sub_ans_id as answer_id, 
            ans.fvf_sub_field_name as question_name, 
            0 as is_secondary_audit,
            ans.created_at as audit_date,
            ans.task_status, 
            f.fvf_sub_form_name as form_name,
            f.fvf_main_form_id,
            0 as checksheet_masking_name,
            0 as is_checksheet_display_type,
            0 as is_checksheet_question,
            a.fvf_main_audit_id as linked_mainaudit_id,
            f.fvf_main_form_id as linked_main_form,
            0 as is_display_resource,
            0 as resource_id,
            0 as area_id,
            0 as sku_id,
            0 as fvf_form_main_question,
            '' as sku_question,
            '0' as proxy_date,
            '0' as is_fvf_main_proxydate, 
            CONCAT(ur.firstname, ' ', ur.lastname) as audited_by,
            '2' AS type_flag,
            '0' AS nc_form_id,
            '0' as workflow_ncform_id,
            '0' as option_nc_form_id,
            ans.answer_remark,
            ans.fvf_sub_field_id as question_id,
            '' as process_cate_auditcolor
        FROM 
            form_via_form_sub_audit_answers ans
        JOIN 
            form_via_form_sub_audits a ON a.fvf_sub_audit_id = ans.fvf_sub_audit_id
        JOIN 
            form_via_form_sub_forms f ON f.fvf_sub_form_id = ans.fvf_sub_form_id
        LEFT JOIN 
            users ur ON ur.user_id = ans.user_id
        WHERE 
        f.module_id = {$arg->module_id}
        AND ans.is_nc_marked = 1
        AND ans.task_responsibility_id = {$arg->user_id}
        {$status_check}
        AND ans.deleted_at = '0000-00-00 00:00:00'
        AND f.deleted_at = '0000-00-00 00:00:00'
        AND a.deleted_at = '0000-00-00 00:00:00' ";
        
        //@mitesh@02052024#auditncadvancedfilter
        $sql .= $this->subFormQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#auditncadvancedfilter
        
        $sql .=") ORDER BY answer_id DESC
        LIMIT {$arg->offset}, {$arg->pagelimit}";

        //@kiran@21082024 - BUG - NC Listing View Showing Duplicate : changed order by audit_date to order by answer_id

        $res = $this->db->query($sql);
        if (!$res->num_rows() > 0) {
            return false;
        }

        return $res->result();

        /*$this->db->select('
            ans.user_id,
            ans.fvf_main_ans_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_form_id,
            ans.is_secondary_audit,
            ans.task_responsibility_id,
            ans.workflow_userids,
            ans.workflow_type,
            ans.fvf_main_field_name,
            ans.answer,
            ans.created_at,
            ans.task_status,
            f.fvf_main_form_name,
            f.linked_main_form,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        if(!$arg->filter_status || $arg->filter_status == 1)://Pending
            $this->db->where('ans.task_status !=',2);
        endif;
        if($arg->filter_status == 2)://Completed
            $this->db->where('ans.task_status',2);
        endif;
        $this->db->where('ans.is_nc_marked',1);
        $this->db->where("(ans.task_responsibility_id = {$arg->user_id} OR find_in_set({$arg->user_id},ans.workflow_userids))");
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->order_by("ans.created_at", "desc");
        
        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;*/
    }

    public function mainFormCIQuery($arg, $searchMode = 'main')
    {
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) :
            $filter_json_ex = $arg->filter_json;

            $this->db->group_start();
            
            if (isset($filter_json_ex->checksheet_name) && $filter_json_ex->checksheet_name) :
                $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
                $this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.is_checksheet_question) AND answer like '%{$filter_json_ex->checksheet_name}%'", false);//@kiran@05042025 - Bug - Check Sheet Name not searching in Task to me
            endif;
            if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                $this->db->or_where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
            endif;
            if (isset($filter_json_ex->main_answer) && $filter_json_ex->main_answer) :
                //$this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$filter_json_ex->main_answer}%'", false); //@mitesh@21052026#SecondaryFormFilterIssue
                $this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND (FIND_IN_SET(fvf_main_field_id, f.fvf_form_main_question) > 0) AND answer like '%{$filter_json_ex->main_answer}%'", false); //@mitesh@21052026#SecondaryFormFilterIssue - Added FIND_IN_SET condition to handle multiple fields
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
            if (isset($filter_json_ex->line) && $filter_json_ex->line) :
                $this->db->or_where('a.line_id', $filter_json_ex->line);
            endif;
            
            if (!empty($filter_json_ex->audit_from_date) && !empty($filter_json_ex->audit_to_date)) {
                $fromDate = date(
                    'Y-m-d',
                    strtotime($filter_json_ex->audit_from_date)
                );

                $toDate = date(
                    'Y-m-d',
                    strtotime($filter_json_ex->audit_to_date)
                );

                $this->db->where("DATE(a.created_at) BETWEEN '{$fromDate}' AND '{$toDate}'");
            }
            else if (!empty($filter_json_ex->audit_from_date)) {
                $fromDate = date(
                    'Y-m-d',
                    strtotime($filter_json_ex->audit_from_date)
                );
                $this->db->where("DATE(a.created_at) >= '{$fromDate}'");
            }
            else if (!empty($filter_json_ex->audit_to_date)) {
                $toDate = date(
                    'Y-m-d',
                    strtotime($filter_json_ex->audit_to_date)
                );
                $this->db->where("DATE(a.created_at) <= '{$toDate}'");
            }
            $this->db->group_end();

        endif;

        //@mitesh@20072026#TTM_Search - Apply listing quick search (AND with existing modal filters). $searchMode=audit skips ans.fvf_main_field_name when list has no answers join.
        $this->applyTtmGeneralSearchCI($arg, $searchMode);
    }

    /**
     * Listing quick search — same fields as modal filter, OR'd on one term; AND'd with filter.
     * //@mitesh@20072026#TTM_Search - Shared CI-builder for TTM general_search across list types.
     * Modes: main (lists with ans join + question name), audit (no ans join), sub (sub-form).
     */
    public function applyTtmGeneralSearchCI($arg, $mode = 'main')
    {
        $search = isset($arg->general_search) ? trim((string) $arg->general_search) : '';
        if ($search === '') {
            return;
        }

        $escaped = $this->db->escape_like_str($search);
        $this->db->group_start();

        if ($mode === 'sub') {
            $this->db->like('f.fvf_sub_form_name', $search);
            $this->db->or_like('ans.fvf_sub_audit_id', $search);
            //@mitesh@20072026#TTM_Search - Include sub-form question name in quick search
            $this->db->or_like('ans.fvf_sub_field_name', $search);
            $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $search);
        } else {
            $this->db->group_start();
            $this->db->like('f.fvf_main_form_name', $search);
            $this->db->or_like('f.checksheet_masking_name', $search);
            $this->db->or_where_in(
                'a.fvf_main_audit_id',
                "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.is_checksheet_question) AND answer like '%{$escaped}%'",
                false
            );
            $this->db->group_end();

            $this->db->or_where('a.fvf_main_audit_id', $search);

            $this->db->or_where_in(
                'a.fvf_main_audit_id',
                "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND (FIND_IN_SET(fvf_main_field_id, f.fvf_form_main_question) > 0) AND answer like '%{$escaped}%'",
                false
            );

            $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $search);
            $this->db->or_like('a.form_unique_number', $search);
            //@mitesh@20072026#TTM_Search - Search by NC question name (ans.fvf_main_field_name); only when `ans` join exists (mode=main). Audit mode skips this to avoid SQL error.
            if ($mode === 'main') {
                $this->db->or_like('ans.fvf_main_field_name', $search);
            }
            $this->db->or_where(
                "EXISTS (SELECT 1 FROM locations la_gs WHERE la_gs.location_id = a.resource_id AND la_gs.location_name LIKE '%{$escaped}%')",
                null,
                false
            );
        }

        $this->db->group_end();
    }

    /**
     * Raw-SQL quick search fragment for main-form TTM lists (AND with existing filters).
     * //@mitesh@20072026#TTM_Search - Raw-SQL counterpart of applyTtmGeneralSearchCI for UNION/raw queries.
     * @param bool $includeQuestionName Include ans.fvf_main_field_name (requires `ans` join).
     */
    public function buildTtmGeneralSearchSql($arg, $ticketColumn = 'ans.fvf_main_audit_id', $includeQuestionName = true)
    {
        $search = isset($arg->general_search) ? trim((string) $arg->general_search) : '';
        if ($search === '') {
            return '';
        }

        $escaped = $this->db->escape_like_str($search);
        $parts = [];
        $parts[] = "(f.fvf_main_form_name LIKE '%{$escaped}%' OR f.checksheet_masking_name LIKE '%{$escaped}%')";
        $parts[] = "{$ticketColumn} LIKE '%{$escaped}%'";
        $parts[] = "a.fvf_main_audit_id = " . $this->db->escape($search);
        $parts[] = "{$ticketColumn} IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$ticketColumn} AND fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$escaped}%')";
        $parts[] = "CONCAT(ur.firstname,' ',ur.lastname) LIKE '%{$escaped}%'";
        $parts[] = "a.form_unique_number LIKE '%{$escaped}%'";
        //@mitesh@20072026#TTM_Search - Optional question-name match for lists that join `ans`
        if ($includeQuestionName) {
            $parts[] = "ans.fvf_main_field_name LIKE '%{$escaped}%'";
        }

        return ' AND (' . implode(' OR ', $parts) . ') ';
    }

    /**
     * Raw-SQL quick search for sub-form TTM lists.
     * //@mitesh@20072026#TTM_Search - Sub-form listing quick search SQL fragment.
     */
    public function buildTtmSubGeneralSearchSql($arg)
    {
        $search = isset($arg->general_search) ? trim((string) $arg->general_search) : '';
        if ($search === '') {
            return '';
        }

        $escaped = $this->db->escape_like_str($search);
        $parts = [];
        $parts[] = "f.fvf_sub_form_name LIKE '%{$escaped}%'";
        $parts[] = "ans.fvf_sub_audit_id LIKE '%{$escaped}%'";
        //@mitesh@20072026#TTM_Search - Include sub question name in raw SQL search
        $parts[] = "ans.fvf_sub_field_name LIKE '%{$escaped}%'";
        $parts[] = "CONCAT(ur.firstname,' ',ur.lastname) LIKE '%{$escaped}%'";

        return ' AND (' . implode(' OR ', $parts) . ') ';
    }

    public function mainFormQuery($arg)
    {
        $sql = "";

        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) {
            $filter_json_ex = $arg->filter_json;

            $status_check = "";
            if(!$filter_json_ex->filter_status || $filter_json_ex->filter_status == 1)://Pending
                $status_check = " AND ans.task_status != 2";
                // @bhavesh@24032026#tasktome-nc-list-all-nc-list
                $status_check .= " AND (ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET({$arg->user_id}, ans.workflow_userids))";
            endif;
            if($filter_json_ex->filter_status == 2)://Completed
                $status_check = " AND ans.task_status = 2";
                // @bhavesh@24032026#tasktome-nc-list-all-nc-list
                $status_check .= " AND (ans.task_responsibility_id = {$arg->user_id})";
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

        //@mitesh@20072026#TTM_Search - Append independent general_search to main-form raw SQL lists
        $sql .= $this->buildTtmGeneralSearchSql($arg);

        return $sql;
    }

    public function subFormQuery($arg)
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
                    $sql.= " (f.fvf_sub_form_name LIKE '%{$filter_json_ex->checksheet_name}%') ";
                    $applyOr = true;
                endif;

                if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                    if($applyOr)
                    {
                        $sql.= " OR ";
                    }
                    $sql.= " ans.fvf_sub_audit_id LIKE '%{$filter_json_ex->ticket_no}%' ";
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
                
                $sql.=" ) ";
            }

            $filter_json_ex->filter_status = $filterStatus;
        }

        //@mitesh@20072026#TTM_Search - Append independent general_search to sub-form raw SQL lists
        $sql .= $this->buildTtmSubGeneralSearchSql($arg);

        return $sql;
    }

    public function ncAuditApprovalList($arg)
    {
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@07102024 - addded ans.is_remark_checked to manage audit reject status
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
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
            a.area_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            IFNULL(nca.nc_approve_status,0) as nc_approve_status,
            f.fvf_main_form_name,
            f.is_self_nc_approve,
            a.user_id,
            a.proxy_date,
            f.is_fvf_main_proxydate,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            ans.is_remark_checked,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->join('form_via_form_nc_approvers nca', 'nca.fvf_main_ans_id = ans.fvf_main_ans_id', 'LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        $this->db->where('IFNULL(ans.is_nc_hold, 0) !=',1);
        //$this->db->where('ans.task_status',2); //@gunjan@24092024 - code commented by gunjan
        
        $arg->filter_status = 0;
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
        }

        if($arg->filter_status == 1)://Pending//3 as Returned
            $this->db->where('(nca.fvf_main_ans_id IS NULL)', null, false);
            //@kiran@23012024-removed: OR nca.nc_approve_status = 3

            //@kiran@07082024 - Send for approval required
            $this->db->where('ans.is_remark_checked',1);
            $this->db->where('ans.task_status',2); //@gunjan@24092024 - add task status 2 in if condition while filter status is 1
            //End

        endif;
        if($arg->filter_status == 2)://1:Approved
            $this->db->where('nca.nc_approve_status', 1);
            $this->db->where('ans.task_status',2); //@gunjan@24092024 - add task status 2 in if condition while filter status is 2
        endif;
        if($arg->filter_status == 3)://Rejected
           // $this->db->where('nca.nc_approve_status', 2); //@gunjan@24092024 - code commented by gunjan
           //@gunjan@24092024 - NC Rejection listing in the NC approval Rejected filter
           $this->db->where('(nca.fvf_main_ans_id IS NULL)', null, false);
           $this->db->where('ans.is_remark_checked', 3);
           $this->db->where('ans.task_status',1); //add task status 1 in if condition while filter status is 3 in case of rejection
           //@end
        endif;

        $this->db->where('ans.is_nc_marked',1);
        //$this->db->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');

        //@gunjan@29082024 - Conditional logic based on f.is_self_nc_approve
        $this->db->group_start(); // Start of grouped condition
        $this->db->where('f.is_self_nc_approve', 0)
            ->like('f.fvf_nc_approvers', $arg->user_id, 'both');
        $this->db->or_group_start(); // Nested or condition
        $this->db->where('f.is_self_nc_approve !=', 0)
            ->where('a.user_id', $arg->user_id);
        $this->db->group_end(); // End of grouped condition
        $this->db->group_end(); // End of entire condition group
        //@end

        //@mitesh@02052024#nc_audit_filter
        $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#nc_audit_filter
        
        //@kiran@22082024 - BUG - NC Listing View Showing Duplicate : changed order by audit_date to order by answer_id
        //$this->db->order_by("ans.created_at", "desc");//Commented kiran
        $this->db->order_by("ans.fvf_main_ans_id", "desc");
        //End
        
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

    public function subauditsNCListApi($arg){

        $this->db->select('
            ans.user_id,
            ans.fvf_sub_ans_id,
            ans.fvf_sub_audit_id,
            ans.fvf_sub_form_id,
            f.fvf_main_form_id,
            ans.task_responsibility_id,
            ans.fvf_sub_field_name,
            ans.answer,
            ans.created_at,
            ans.task_status,
            f.fvf_sub_form_name,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_sub_audit_answers ans');
        $this->db->join('form_via_form_sub_forms f', 'f.fvf_sub_form_id = ans.fvf_sub_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');
        $this->db->where('f.module_id',$arg->module_id);
        if(!$arg->filter_status || $arg->filter_status == 1)://Pending
            $this->db->where('ans.task_status !=',2);
        endif;
        if($arg->filter_status == 2)://Completed
            $this->db->where('ans.task_status',2);
        endif;
        $this->db->where('ans.is_nc_marked',1);
        $this->db->where("(ans.task_responsibility_id = {$arg->user_id})");
        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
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

    public function getSubNCDetailApi($arg){
        $this->db->select("a.user_id,a.user_id as auditor_id,a.fvf_sub_ans_id,a.fvf_sub_field_name,a.fvf_sub_field_id,a.answer,a.answer_image,a.answer_remark,a.task_target_date,a.created_at,a.task_completion_date,a.nc_remark,a.task_responsibility_id,a.task_status,a.task_completion_image,a.task_remark,CASE WHEN a.task_status = 2 THEN 'Completed' ELSE 'Pending' END task_status_name,CONCAT(ur.firstname,' ',ur.lastname) as task_assigned_by,ur.mobile_number,sf.is_task_completion_image_required,sf.is_dynamic_completion_date,f.nc_form_id");
        $this->db->from('form_via_form_sub_audit_answers a');
        $this->db->join('form_via_form_sub_forms f','f.fvf_sub_form_id = a.fvf_sub_form_id');
        $this->db->join('form_via_form_sub_fields sf','sf.fvf_sub_field_id = a.fvf_sub_field_id','left');
        $this->db->join('users ur','ur.user_id = a.user_id');
        $this->db->where('a.is_nc_marked',1);
        $this->db->where('a.fvf_sub_ans_id',$arg->fvf_sub_ans_id);
        $res = $this->db->get();
        if(!$res->num_rows() > 0){
            return false;
        }
        return $res->row();
    }

    public function subFormclosureMainAuditsApi($arg)
    {
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.fvf_main_form_id,
            a.created_at,
            f.is_display_resource,
            a.resource_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            f.fvf_main_form_name,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            a.proxy_date,
            f.is_fvf_main_proxydate,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = a.user_id','LEFT');
        $this->db->join('form_via_form_sub_forms sf', 'sf.fvf_main_form_id = f.fvf_main_form_id');
        $this->db->join('form_via_form_sub_audits sa', 'sa.fvf_main_audit_id = a.fvf_main_audit_id AND sa.fvf_sub_form_id = sf.fvf_sub_form_id','LEFT');
        $this->db->join('locations la', 'la.location_id = a.resource_id', 'LEFT'); //@kiran@28032024 - Resource from audit list function
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save",0);
        $this->db->like('sf.assigned_users', $arg->user_id, 'both');

        $arg->filter_status = 0;
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
        }

        if(!$arg->filter_status || $arg->filter_status == 1):
            $this->db->where("sa.fvf_sub_audit_id",null);
        endif;
        if($arg->filter_status == 2):
            $this->db->where("sa.fvf_sub_audit_id !=",null);
        endif;

        //@mitesh@02052024#subform_closure_audit_filter
        $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#subform_closure_audit_filter

        $this->db->order_by("a.created_at", "desc");

        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $this->db->group_by('a.fvf_main_audit_id');

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }

    public function secondaryFormclosureMainAuditsApi($arg)
    {
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.fvf_main_form_id,
            a.created_at,
            f.is_display_resource,
            a.resource_id,
            a.area_id,
            a.sku_id,
            f.fvf_form_main_question,
            a.sku_question,
            f.fvf_main_form_name,
            f.is_fvf_main_proxydate, 
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            a.process_cate_auditcolor,
            a.proxy_date,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = a.user_id','LEFT');
        $this->db->join('form_via_form_main_forms sf', 'sf.linked_main_form = f.fvf_main_form_id');
        // $this->db->join('form_via_form_main_audits sa', 'sa.linked_mainaudit_id = a.fvf_main_audit_id AND sa.fvf_main_form_id = sf.fvf_main_form_id','LEFT');//@kiran@20052025 line commented - deleted secondary audits issue in secondary tab
        /*$this->db->join(
            'form_via_form_main_audits sa', 
            "sa.linked_mainaudit_id = a.fvf_main_audit_id AND sa.fvf_main_form_id = sf.fvf_main_form_id AND (sa.deleted_at = '0000-00-00 00:00:00' AND (sa.enable_audit_resubmission = 0 OR sa.enable_audit_resubmission IS NULL))",
            'LEFT'
        );*///@kiran@20052025 - deleted secondary audits issue in secondary tab
        //@kiran@15102025 - Retrigger secondary based on resubmission flag
        /*$this->db->join(
            'form_via_form_main_audits sa', 
            "sa.linked_mainaudit_id = a.fvf_main_audit_id AND sa.fvf_main_form_id = sf.fvf_main_form_id AND sa.deleted_at = '0000-00-00 00:00:00' AND (sa.enable_audit_resubmission = 0 OR sa.enable_audit_resubmission IS NULL) ",
            'LEFT'
        );*/ //@kiran@20012026#sectionwiseusersecondaryform - line commented
        $this->db->join('form_via_form_main_audits sa', 'sa.linked_mainaudit_id = a.fvf_main_audit_id AND sa.fvf_main_form_id = sf.fvf_main_form_id AND sa.deleted_at = 0 AND (sa.enable_audit_resubmission = 0 OR sa.enable_audit_resubmission IS NULL) AND sa.fvf_main_audit_id = (SELECT MAX(fvf_main_audit_id) FROM form_via_form_main_audits WHERE linked_mainaudit_id = a.fvf_main_audit_id AND fvf_main_form_id = sf.fvf_main_form_id AND deleted_at = 0 AND (enable_audit_resubmission = 0 OR enable_audit_resubmission IS NULL) ORDER BY fvf_main_audit_id DESC LIMIT 1)', 'LEFT'); //@kiran@20012026#sectionwiseusersecondaryform - added condition for adt.fvf_main_audit_id //@kiran@16022026 - Replaced MAX(created_at) with MAX(fvf_main_audit_id)
        //end@kiran@15102025
        $this->db->join('form_via_form_ifblock_status sts', 'sts.audit_id = a.fvf_main_audit_id AND sts.form_id = sf.fvf_main_form_id','LEFT');
        $this->db->join('locations la', 'la.location_id = a.resource_id', 'LEFT'); //@kiran@28032024 - Resource from audit list function
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("sf.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);//@kiran@12062024#ncClosureworkflow - NC closure form workflow trigger commented line//@kiran@05092024#showsecondarycount - This line uncommented because NC closure form workflow secondary closure option added in NC detail
        $this->db->where("a.is_draft_save",0);
        $this->db->where('sf.fvf_main_form_status',0);
        $this->db->where('sf.open_url_status',0); //@kiran@14082026 - Do not consider open-URL secondary forms in Task To Me listing (same as detail API)

        // Optional single-audit filter (TTM secondary detail access check). Unset for normal listing.
        if (!empty($arg->fvf_main_audit_id)) {
            $this->db->where('a.fvf_main_audit_id', (int) $arg->fvf_main_audit_id);
        }
        
        //$this->db->like('sf.assigned_users', $arg->user_id, 'both');//@kiran@22042025-line commmented
        //@kiran@22042025 - Bug :- Unauthorized approval is being triggered to the end user. Checked the platform configuration, seems to be okay but the approval flow is not working as expected. Refer details: Ticket Number- 98953 //fixes the issue with LIKE matching for user IDs (e.g., matching both 330 and 2330):
        $this->db->where("FIND_IN_SET('".$arg->user_id."',sf.assigned_users) !=", 0);
        //end

        $arg->filter_status = 0;
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
        }

        //@mitesh@02052024#secondary_closure_audit_filter
        //@mitesh@20072026#TTM_Search - Secondary list has no `ans` join; use searchMode=audit so general_search does not reference ans.fvf_main_field_name (SQL was failing → empty results)
        $this->mainFormCIQuery($arg, 'audit');#newapichanges@mitesh
        //End@mitesh@02052024#secondary_closure_audit_filter

        $this->db->order_by("a.created_at", "desc");
        $this->db->group_by("a.fvf_main_audit_id");
        
        if(!$arg->filter_status || $arg->filter_status == 1):
            
            //@kiran@16012026#sectionwiseusersecondaryform - show in pending list if the audit is in draft save
            //$this->db->where("sa.fvf_main_audit_id",null); // line commented
            $this->db->where("(sa.fvf_main_audit_id IS NULL OR sa.is_draft_save = 1)"); //line added
            //end@kiran

            $this->db->where("sts.is_terminate",0);
            $this->db->where("sts.is_auditable",1);

            //Match user in ifblock users
            //@kiran@14082026 - Use FIND_IN_SET instead of LIKE so user 8 does not match ifblock_users 81/18/80 (same fix as assigned_users ticket 98953) - The **"Task to Me"** section in the **Visitor** module is displaying tasks that were not assigned to the selected person
            //@kiran@17082026 - REPLACE spaces so FIND_IN_SET matches IDs like " 340" / " 446" in ifblock_users (e.g. 62,484,...,42, 340, 446)
            $this->db->group_start();
            $this->db->where('sts.ifblock_users IS NULL');
            $this->db->or_where("FIND_IN_SET('".$arg->user_id."', REPLACE(sts.ifblock_users, ' ', '')) !=", 0);
            $this->db->group_end();
            //Code commented @kiran@29012024
            /*$this->db->group_start();
            $this->db->or_group_start();
            $this->db->where('sts.ifblock_users IS NOT NULL');
            $this->db->like('sts.ifblock_users', $arg->user_id, 'both');
            $this->db->group_end();
            $this->db->or_where('1=1');
            $this->db->group_end();*/

            //@kiran@18032024#ifblockapproval - Approval required main-form - Added condition for sf.is_approval_required and approval_status
            $this->db->group_start();
            $this->db->where('sf.is_approval_required', 0);
            $this->db->or_group_start();
            $this->db->where('sf.is_approval_required', 1);
            $this->db->where('a.approve_status', 1);
            $this->db->group_end();
            $this->db->group_end();
            //End@kiran@#ifblockapproval

        endif;

        if($arg->filter_status == 2):
            $this->db->where("sa.fvf_main_audit_id !=",null);
            $this->db->where("sa.is_draft_save",0); //@kiran@16012026#sectionwiseusersecondaryform - line added to show completed audits in completed filter
            $this->db->where("sts.is_auditable",1); //@kiran@14042025-Wrong NC card visible to all secondary form users in task to me completed filter

            //@kiran@10032025 - Improvement - In the 'Task to Me' section of the secondary audit list, only assigned audits should be shown to the user in the completed filter.
            //@kiran@14082026 - FIND_IN_SET instead of LIKE (substring false positives e.g. 8 vs 81)
            //@kiran@17082026 - REPLACE spaces so FIND_IN_SET matches IDs like " 340" / " 446"
            $this->db->group_start();
            $this->db->where('sts.ifblock_users IS NULL');
            $this->db->or_where("FIND_IN_SET('".$arg->user_id."', REPLACE(sts.ifblock_users, ' ', '')) !=", 0);
            $this->db->group_end();
            //End
            
        endif;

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

    /**
     * Check whether the given main audit would appear on TTM Secondary Form list
     * (Pending or Completed) for this user. Reuses secondaryFormclosureMainAuditsApi filters.
     */
    public function canUserViewTtmSecondaryMainAudit($arg)
    {
        $auditId = isset($arg->fvf_main_audit_id) ? (int) $arg->fvf_main_audit_id : 0;
        $formId = isset($arg->fvf_main_form_id) ? (int) $arg->fvf_main_form_id : 0;
        if ($auditId <= 0 || $formId <= 0) {
            return false;
        }

        $auditRow = $this->db
            ->select('fvf_main_form_id, module_id')
            ->from('form_via_form_main_audits')
            ->where('fvf_main_audit_id', $auditId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        if (!$auditRow) {
            return false;
        }

        if ((int) $auditRow->fvf_main_form_id !== $formId) {
            return false;
        }

        if ((int) $auditRow->module_id !== (int) $arg->module_id) {
            return false;
        }

        foreach (array(1, 2) as $filterStatus) {
            $listArg = (object) array(
                'user_id' => $arg->user_id,
                'module_id' => $arg->module_id,
                'offset' => 0,
                'pagelimit' => 1,
                'fvf_main_audit_id' => $auditId,
                'filter_json' => (object) array('filter_status' => $filterStatus),
                'general_search' => '',
            );

            $result = $this->secondaryFormclosureMainAuditsApi($listArg);
            if (!empty($result)) {
                return true;
            }
        }

        return false;
    }

    public function allNcListApi($arg)
    {
        //@kiran@30072024#ncsecondaryclosure
        $arg->filter_status = $arg->filter_status !=='' ? $arg->filter_status : 1; #Default Pending Status data will be retrived
        //End
        
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json))
        {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
            unset($arg->filter_json->resource_name);
        }
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking

        //@kiran@05062025#ncauditsclosurestatus- 386659 - The NC Audits tab displays the status based on the NC closure form workflow status.
        $checkClosureSecondaryStatus = "
            ans.closureform_audit_id IS NOT NULL 
            AND ans.closureform_audit_id != ''
            AND EXISTS (
                SELECT 1
                FROM form_via_form_ifblock_status st
                LEFT JOIN form_via_form_main_audits adt ON 
                    adt.linked_mainaudit_id = st.audit_id 
                    AND adt.fvf_main_form_id = st.form_id 
                    AND adt.deleted_at = '0000-00-00 00:00:00'
                LEFT JOIN form_via_form_main_forms fvf ON 
                    fvf.fvf_main_form_id = st.form_id
                WHERE 
                #st.audit_id IN (GROUP_CONCAT(ans.closureform_audit_id))
                EXISTS (
                    SELECT 1
                    FROM form_via_form_main_audit_answers cfa
                    WHERE cfa.fvf_main_audit_id = ans.fvf_main_audit_id
                    AND cfa.closureform_audit_id = st.audit_id
                )
                AND st.is_auditable = 1
                AND st.is_terminate = 0
                AND adt.fvf_main_audit_id IS NULL
                AND (
                    FIND_IN_SET('{$arg->user_id}', fvf.assigned_users) != 0 
                    AND (st.ifblock_users IS NULL OR FIND_IN_SET('{$arg->user_id}', REPLACE(st.ifblock_users, ' ', '')) != 0)
                )
                LIMIT 1
            )
        ";
        //end@kiran@05062025

        //@kiran@25092025 - The NC audit is showing green, even though there are pending NCs in the details.
        $checkAnsPendingNCquery = $this->db->select('1')
            ->from('form_via_form_main_audit_answers ans2')
            ->where('ans2.fvf_main_audit_id = a.fvf_main_audit_id')
            ->where('ans2.deleted_at', '0000-00-00 00:00:00')
            ->where('ans2.task_status', 1)
            ->where("(ans2.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET('{$arg->user_id}', ans2.workflow_userids))")
            ->get_compiled_select();
        //end@kiran
        
        $this->db->select("
            ans.user_id,
            ans.fvf_main_audit_id as audit_id,
            ans.fvf_main_audit_id,
            ans.fvf_main_ans_id AS answer_id,
            ans.fvf_main_field_name AS question_name,
            ans.is_secondary_audit,
            ans.created_at AS audit_date,
            CASE 
                WHEN EXISTS ({$checkAnsPendingNCquery}) THEN 1
                WHEN ( {$checkClosureSecondaryStatus} )  THEN  1
                WHEN 
                    (ans.task_status = 1 OR alink.task_status = 1) THEN 1 
                ELSE
                    2
            END AS task_status,
            ans.task_status as ans_task_status,
            alink.task_status as alink_task_status,
            f.fvf_main_form_name AS form_name,
            f.fvf_main_form_id,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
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
            CONCAT(ur.firstname, ' ', ur.lastname) AS audited_by,
            '1' AS type_flag,
            a.nc_card_color,
            ans.closureform_audit_id,
            a.process_cate_auditcolor
        ");
        
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_audit_answers alink',"alink.linked_mainaudit_id = ans.fvf_main_audit_id AND alink.deleted_at = '0000-00-00 00:00:00'",'LEFT');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_audit_id = ans.fvf_main_audit_id');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('users ur','ur.user_id = ans.user_id','LEFT');

        $this->db->where("f.module_id", $arg->module_id);
        $this->db->where("a.linked_mainaudit_id", 0);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where(("(a.nc_id = 0 OR a.nc_id IS NULL) AND a.is_secondary_audit = 0"));

        $this->db->where("ans.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00');
        
        $this->db->where("a.is_draft_save",0);  

        $this->db->group_start();
        $this->db->where("ans.is_nc_marked", 1);
        $this->db->or_where("alink.is_nc_marked", 1);
        $this->db->group_end();

        //@kiran@30072024#ncsecondaryclosure
        //$this->db->where("(ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET('".$arg->user_id."',ans.workflow_userids))");//code Commented kiran
        //$this->db->where("(ans.task_responsibility_id = {$arg->user_id} OR FIND_IN_SET('".$arg->user_id."',ans.workflow_userids) OR FIND_IN_SET('".$arg->user_id."',ans.nc_secondary_users))");//@kiran@10072025 - line commented
        //End@kiran@30072024#ncsecondaryclosure
        //@kiran@10072025 - 389908 - After giving closures on the nc raised on a secondary form, the card is not visible in task to me (nc audit approval) for approval.
       /* $this->db->where("(
            ans.task_responsibility_id = {$arg->user_id} 
            OR FIND_IN_SET('{$arg->user_id}', ans.workflow_userids) 
            OR FIND_IN_SET('{$arg->user_id}', ans.nc_secondary_users)
            OR alink.task_responsibility_id = {$arg->user_id}
            OR FIND_IN_SET('{$arg->user_id}', alink.workflow_userids)
            OR FIND_IN_SET('{$arg->user_id}', alink.nc_secondary_users)
        )");*/
        //end@kiran@10072025

        //@bhavesh@24032026#taskfilter - previous line commented and replace with below code
        // condition for show all NC list as per requirement 
        // In case of pending state - NC should be visible to every assigned user 
        // in case of closed state - NC should be visible to that user only  which has closed it also it should not be visible in other's completed filter.

        if($arg->filter_status == 2) {
            $this->db->where("(
                ans.task_responsibility_id = {$arg->user_id} 
                OR FIND_IN_SET('{$arg->user_id}', ans.nc_secondary_users)
                OR alink.task_responsibility_id = {$arg->user_id}
                OR FIND_IN_SET('{$arg->user_id}', alink.nc_secondary_users)
            )");
        } else {
            $this->db->where("(
            ans.task_responsibility_id = {$arg->user_id} 
            OR FIND_IN_SET('{$arg->user_id}', ans.workflow_userids) 
            OR FIND_IN_SET('{$arg->user_id}', ans.nc_secondary_users)
            OR alink.task_responsibility_id = {$arg->user_id}
            OR FIND_IN_SET('{$arg->user_id}', alink.workflow_userids)
            OR FIND_IN_SET('{$arg->user_id}', alink.nc_secondary_users)
        )");
        }

        //@kiran@30072024#ncsecondaryclosure !=4 condition added for no need to check filter in case of all filter (4)
        if($arg->filter_status && $arg->filter_status != 4) {
            //$this->db->where("(ans.task_status = {$arg->filter_status} OR alink.task_status = {$arg->filter_status})");//@kiran@30072024#ncsecondaryclosure - code commented
            $this->db->having("(task_status = {$arg->filter_status} OR alink.task_status = {$arg->filter_status})"); //@kiran@30072024#ncsecondaryclosure - changed where to having for task status filter
        }

        //@mitesh@02052024#filter
        $this->mainFormCIQuery($arg);#newapichanges@mitesh
        //End@mitesh@02052024#filter
        
        //@kiran@03072024 - Feature - Only approve audits to come in NC audit list
        $this->db->where("(a.approve_status = 1 OR a.approval_type = 0)");
        //End

        $this->db->order_by("ans.created_at", "desc");
        $this->db->group_by("a.fvf_main_audit_id");
      
        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }
        
        $res = $this->db->get();
        
        //log_message('debug', 'SQL Query: ' . $this->db->last_query());

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }

    public function getSubFormsListApi($arg){

        $this->db->select("sf.fvf_sub_form_id,sf.fvf_sub_form_name,sf.fvf_main_form_id,sf.order_sequence,a.fvf_sub_audit_id,a.fvf_main_audit_id,MAX(a.created_at) as audit_date,a.user_id as auditor_id,sf.is_allow_multiple_audit,COUNT(a.fvf_sub_audit_id) as total_audit,sf.module_id");
        $this->db->from("form_via_form_sub_forms sf");
        $this->db->join("form_via_form_sub_audits a","a.fvf_sub_form_id = sf.fvf_sub_form_id AND a.fvf_main_audit_id = {$arg->fvf_main_audit_id} AND a.deleted_at = '0000-00-00 00:00:00'",'LEFT');
        $this->db->where("sf.fvf_main_form_id",$arg->fvf_main_form_id);
        $this->db->like('sf.assigned_users', $arg->user_id, 'both');
        $this->db->where('sf.deleted_at','0000-00-00 00:00:00');
        
        if(!$arg->filter_status || $arg->filter_status == 1):
            $this->db->where("a.fvf_sub_audit_id",null);
        endif;
        if($arg->filter_status == 2):
            $this->db->where("a.fvf_sub_audit_id !=",null);
        endif;
        $this->db->group_by('sf.fvf_sub_form_id');
        $this->db->order_by('sf.order_sequence','asc');
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }

    public function getSecondaryFormsListApi($arg){

        $this->db->select("sf.fvf_main_form_id,sf.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,MAX(a.created_at) as audit_date,a.user_id as auditor_id,sf.is_allow_multiple_audit,sf.is_section_show,sf.is_section_wise_audit,COUNT(a.fvf_main_audit_id) as total_audit,sf.module_id,sf.is_hide_disabled_subform,sf.is_approval_required, sf.linked_main_form, sf.is_ncclose_mandatory,1 as is_detail_view,sf.assigned_users,a.is_draft_save");
        $this->db->from("form_via_form_main_forms sf");
        //$this->db->join("form_via_form_main_audits a","a.fvf_main_form_id = sf.fvf_main_form_id AND a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND a.deleted_at = '0000-00-00 00:00:00'","LEFT");//code commmented by @kiran@15102025
        //@kiran@15102025 - Retrigger secondary based on resubmission flag
        /*$this->db->join(
			"form_via_form_main_audits a",
			"a.fvf_main_form_id = sf.fvf_main_form_id AND a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND (a.deleted_at = '0000-00-00 00:00:00' AND (a.enable_audit_resubmission = 0 OR a.enable_audit_resubmission IS NULL))
			","LEFT");*/ //@kiran@20012026#sectionwiseusersecondaryform - line commented
        $this->db->join("form_via_form_main_audits a", "a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND a.fvf_main_form_id = sf.fvf_main_form_id AND a.deleted_at = 0 AND (a.enable_audit_resubmission = 0 OR a.enable_audit_resubmission IS NULL) AND a.fvf_main_audit_id = (SELECT MAX(fvf_main_audit_id) FROM form_via_form_main_audits WHERE linked_mainaudit_id = {$arg->fvf_main_audit_id} AND fvf_main_form_id = sf.fvf_main_form_id AND deleted_at = 0 AND (enable_audit_resubmission = 0 OR enable_audit_resubmission IS NULL) ORDER BY fvf_main_audit_id DESC LIMIT 1)", 'LEFT'); //@kiran@20012026#sectionwiseusersecondaryform - added condition for adt.fvf_main_audit_id
        //end@kiran@15102025
        $this->db->where("sf.linked_main_form",$arg->fvf_main_form_id);
        $this->db->where("sf.open_url_status",0); //@mitesh@08062026 - Hide secondary form if open url status is 1

        //code commented //@kiran@30072024#ncsecondaryclosure
        //$this->db->like('sf.assigned_users', $arg->user_id, 'both');

        $this->db->where('sf.deleted_at','0000-00-00 00:00:00');
        $this->db->where('sf.fvf_main_form_status',0);

        if(!$arg->filter_status || $arg->filter_status == 1):
            //@kiran@16012026#sectionwiseusersecondaryform
            //$this->db->where("a.fvf_main_audit_id",null); //line commented
            $this->db->where("(a.fvf_main_audit_id IS NULL OR a.is_draft_save = 1)"); //line-added
            //end@kiran@16012026#sectionwiseusersecondaryform

            //@kiran@30072024#ncsecondaryclosure
            //$this->db->like('sf.assigned_users', $arg->user_id, 'both');//@kiran@22042025-line commented
            //@kiran@22042025 - Bug :- Unauthorized approval is being triggered to the end user. Checked the platform configuration, seems to be okay but the approval flow is not working as expected. Refer details: Ticket Number- 98953
            $this->db->where("FIND_IN_SET('".$arg->user_id."',sf.assigned_users) !=", 0);
            //end
        endif;
        if($arg->filter_status == 2):
            $this->db->where("a.fvf_main_audit_id !=",null);
            //@kiran@16012026#sectionwiseusersecondaryform
            $this->db->where("a.is_draft_save !=",1);
            //end@kiran@16012026#sectionwiseusersecondaryform
        endif;
        
        $this->db->group_by('sf.fvf_main_form_id');
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }

    //@kiran@15102025 - Retrigger secondary based on resubmission flag //This function only works for secondary form completed filter list
    public function getSecondaryFormsListCompletedApi($arg){
        //@kiran@20012026#sectionwiseusersecondaryform - added parameter a.is_draft_save
        $this->db->select("sf.fvf_main_form_id,sf.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,MAX(a.created_at) as audit_date,a.user_id as auditor_id,sf.is_allow_multiple_audit,sf.is_section_show,sf.is_section_wise_audit,COUNT(a.fvf_main_audit_id) as total_audit,sf.module_id,sf.is_hide_disabled_subform,sf.is_approval_required, sf.linked_main_form, sf.is_ncclose_mandatory,1 as is_detail_view,sf.assigned_users,sf.is_section_wise_audit,a.is_draft_save");
        $this->db->from("form_via_form_main_audits a");
        $this->db->join("form_via_form_main_forms sf","a.fvf_main_form_id = sf.fvf_main_form_id");
        $this->db->where('sf.fvf_main_form_status',0);
        $this->db->where("sf.linked_main_form",$arg->fvf_main_form_id);
        $this->db->where("a.deleted_at","0000-00-00 00:00:00");
        $this->db->where("a.linked_mainaudit_id",$arg->fvf_main_audit_id);
        $this->db->group_by("a.fvf_main_audit_id");
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }
    //end@kiran@15102025

    /**
     * Sidebar / task-count API pending total (NC + secondary form).
     * Same rules as taskCountApi_get — query path only optimized.
     */
    public function resolveSidebarPendingTaskCount($user_id, $module_id)
    {
        $user_id = (int) $user_id;
        $module_id = (int) $module_id;

        $arg = (object) array(
            'user_id' => $user_id,
            'module_id' => $module_id,
            'is_ncaudit_tab' => $this->isNcAuditTabEnabled($module_id) ? 1 : 0,
        );

        $taskCount = $this->getCountsApi($arg);
        $secondaryMainAuditCount = $this->getSecondaryCountsApi((object) array(
            'user_id' => $user_id,
            'module_id' => $module_id,
        ));

        return (int) $taskCount + (int) $secondaryMainAuditCount;
    }

    private function isNcAuditTabEnabled($module_id)
    {
        $module_id = (int) $module_id;
        $sql = "
            SELECT 1
            FROM new_dynamic_label nd
            LEFT JOIN new_dynamic_label_modulwise ndm
                ON ndm.dynamic_label_id = nd.id
                AND ndm.module_id = {$module_id}
            WHERE (ndm.module_id = {$module_id} OR ndm.module_id IS NULL)
                AND nd.label_type = 2
                AND (ndm.is_column_display = 1 OR ndm.is_column_display IS NULL OR nd.is_on_off = 0)
                AND nd.label_slug = 'tab_nc_audit'
            LIMIT 1
        ";

        return (bool) $this->db->query($sql)->row();
    }

    //@kiran@27122023 - NC count for app only
    public function getCountsApi($arg){
        $user_id = (int) $arg->user_id;
        $module_id = (int) $arg->module_id;

        //@kiran@05092024#showsecondarycount
        $check_auditapproval = "";
        if (!empty($arg->is_ncaudit_tab)) {
            $check_auditapproval = " AND (a.approve_status = 1 OR a.approval_type = 0)";
        }
        //End

        $main_sql = "
            SELECT COUNT(ans.fvf_main_ans_id) AS pending_task
            FROM form_via_form_main_audit_answers ans
            INNER JOIN form_via_form_main_forms f
                ON f.fvf_main_form_id = ans.fvf_main_form_id
                AND f.module_id = {$module_id}
                AND f.deleted_at = '0000-00-00 00:00:00'
            INNER JOIN form_via_form_main_audits a
                ON a.fvf_main_audit_id = ans.fvf_main_audit_id
                AND a.deleted_at = '0000-00-00 00:00:00'
                AND a.is_draft_save = 0
                AND (a.nc_id = 0 OR a.nc_id IS NULL)
                {$check_auditapproval}
            WHERE ans.is_nc_marked = 1
                AND ans.task_status != 2
                AND ans.deleted_at = '0000-00-00 00:00:00'
                AND (ans.task_responsibility_id = {$user_id} OR FIND_IN_SET({$user_id}, ans.workflow_userids))
        ";

        $sub_sql = "
            SELECT COUNT(ans.fvf_sub_ans_id) AS pending_task
            FROM form_via_form_sub_audit_answers ans
            INNER JOIN form_via_form_sub_forms f
                ON f.fvf_sub_form_id = ans.fvf_sub_form_id
                AND f.module_id = {$module_id}
                AND f.deleted_at = '0000-00-00 00:00:00'
            WHERE ans.is_nc_marked = 1
                AND ans.task_status != 2
                AND ans.deleted_at = '0000-00-00 00:00:00'
                AND ans.task_responsibility_id = {$user_id}
        ";

        $main_form_nc = (int) ($this->db->query($main_sql)->row()->pending_task ?? 0);
        $sub_form_nc = (int) ($this->db->query($sub_sql)->row()->pending_task ?? 0);

        return strval($main_form_nc + $sub_form_nc);
    }
    
    //@kiran@30072024#ncsecondaryclosure - Get Next Pending Secondary form name for submitted closure form
    public function getNextClosureSecondaryFormName($arg){
        
        $answer_id = $arg['answer_id'];
        $user_id = $arg['user_id'];

        //@kiran@05062025#ncauditsclosurestatus- 386659 - The NC Audits tab displays the status based on the NC closure form workflow status.
        $closureform_audit_id = $arg['closureform_audit_id'];
        
        //Query to retrive audit performed to closure this NC
        $nc_audit_id = $closureform_audit_id;
        if(!$closureform_audit_id){
            $this->db->select('fvf_main_audit_id')
                 ->from('form_via_form_main_audits')
                 ->where('nc_id', $answer_id)
                 ->where('deleted_at', '0000-00-00 00:00:00')
                 ->order_by('fvf_main_audit_id', 'DESC')
                 ->limit(1);
            $ncAuditResult = $this->db->get();
            if($ncAuditResult->num_rows() == 0):
                return '';
            endif;
            $nc_audit_id = $ncAuditResult->row()->fvf_main_audit_id;
        }
        
        // Query to retrieve the pending secondary form data
        $this->db->select('st.form_id, st.ifblock_id, st.ifblock_users, fvf_main_form_name, assigned_users')
             ->from('form_via_form_ifblock_status st')
             ->join('form_via_form_main_audits adt', 'adt.linked_mainaudit_id = st.audit_id AND adt.fvf_main_form_id = st.form_id', 'LEFT')
             ->join('form_via_form_main_forms fvf', 'fvf.fvf_main_form_id = st.form_id', 'LEFT')
             ->where('st.audit_id', $nc_audit_id)
             ->where('st.is_auditable', 1)
             ->where('st.is_terminate', 0)
             ->where('adt.fvf_main_audit_id IS NULL')
             //@kiran@05062025#ncauditsclosurestatus - 386659 - The NC Audits tab displays the status based on the NC closure form workflow status.
             ->group_start()
                 ->where("FIND_IN_SET('{$user_id}', fvf.assigned_users) !=", 0)
                 ->group_start()
                 ->where('st.ifblock_users IS NULL')
                 ->or_where("FIND_IN_SET('{$user_id}', REPLACE(st.ifblock_users, ' ', '')) !=", 0)
                 ->group_end()
             ->group_end()
             //end@kiran
             ->order_by('st.id', 'DESC')
             ->limit(1);
        $pendingSecondaryResult = $this->db->get();
        //log_message('debug', 'SQL Query - 1: ' . $this->db->last_query());
        if ($pendingSecondaryResult->num_rows() == 0) {
            return '';
        }

        $nextSecondaryformID = $pendingSecondaryResult->row()->form_id;
        $nextSecondaryData = $pendingSecondaryResult->row();
        $nextSecondaryUsers = $nextSecondaryData->ifblock_users ? $nextSecondaryData->ifblock_users : $nextSecondaryData->assigned_users;

        // Check whether login user is exists in secondary form users
        $next_ncsecondary_name = $nextSecondaryUsers && in_array($user_id, array_map('trim', explode(',', $nextSecondaryUsers))) ? $nextSecondaryData->fvf_main_form_name : '';

        return $next_ncsecondary_name;
    }

    //@kiran@05092024#showsecondarycount - Feature - Task to me count be shown of secondary form in Side Bar 
    public function getSecondaryCountsApi($arg){
        $user_id = (int) $arg->user_id;
        $module_id = (int) $arg->module_id;

        $sql = "
            SELECT COUNT(DISTINCT a.fvf_main_audit_id) AS total
            FROM form_via_form_main_audits a
            INNER JOIN form_via_form_main_forms f
                ON f.fvf_main_form_id = a.fvf_main_form_id
                AND f.deleted_at = '0000-00-00 00:00:00'
            INNER JOIN form_via_form_main_forms sf
                ON sf.linked_main_form = f.fvf_main_form_id
                AND sf.deleted_at = '0000-00-00 00:00:00'
                AND sf.fvf_main_form_status = 0
                AND sf.open_url_status = 0
                AND FIND_IN_SET({$user_id}, sf.assigned_users) != 0
            INNER JOIN form_via_form_ifblock_status sts
                ON sts.audit_id = a.fvf_main_audit_id
                AND sts.form_id = sf.fvf_main_form_id
                AND sts.is_terminate = 0
                AND sts.is_auditable = 1
            WHERE a.module_id = {$module_id}
                AND a.is_secondary_audit = 0
                AND a.deleted_at = '0000-00-00 00:00:00'
                AND a.nc_id IS NULL
                AND a.is_draft_save = 0
                AND (
                    sf.is_approval_required = 0
                    OR (sf.is_approval_required = 1 AND a.approve_status = 1)
                )
                AND (
                    sts.ifblock_users IS NULL
                    OR FIND_IN_SET({$user_id}, REPLACE(sts.ifblock_users, ' ', '')) != 0
                )
                -- Pending when the latest secondary audit is missing or still a draft. Same rule as the secondary Task To Me list.
                AND NOT EXISTS (
                    SELECT 1
                    FROM form_via_form_main_audits sa
                    WHERE sa.linked_mainaudit_id = a.fvf_main_audit_id
                        AND sa.fvf_main_form_id = sf.fvf_main_form_id
                        AND sa.deleted_at = '0000-00-00 00:00:00'
                        AND (sa.enable_audit_resubmission = 0 OR sa.enable_audit_resubmission IS NULL)
                        AND sa.is_draft_save = 0
                        AND sa.fvf_main_audit_id = (
                            SELECT MAX(latest.fvf_main_audit_id)
                            FROM form_via_form_main_audits latest
                            WHERE latest.linked_mainaudit_id = a.fvf_main_audit_id
                                AND latest.fvf_main_form_id = sf.fvf_main_form_id
                                AND latest.deleted_at = '0000-00-00 00:00:00'
                                AND (latest.enable_audit_resubmission = 0 OR latest.enable_audit_resubmission IS NULL)
                        )
                )
        ";

        $row = $this->db->query($sql)->row();
        return $row ? (int) $row->total : 0;
    }
    //End@kiran

    //@kiran@07012026#ttmsecondarytabformbutton
    function getNextSecondaryFormName($arg){
        $user_id = $arg['user_id'];
        $fvf_main_form_id = $arg['fvf_main_form_id'];
        $fvf_main_audit_id = $arg['fvf_main_audit_id'];
        
        $this->db->select('st.form_id,fvf.fvf_main_form_name as form_name,fvf.is_section_show,fvf.is_section_wise_audit,fvf.open_url_status, adt.is_draft_save, adt.fvf_main_audit_id')
             ->from('form_via_form_ifblock_status st')
             //->join('form_via_form_main_audits adt', 'adt.linked_mainaudit_id = st.audit_id AND adt.fvf_main_form_id = st.form_id', 'LEFT') //@kiran@20012026#sectionwiseusersecondaryform - line commented 
             ->join('form_via_form_main_audits adt', 'adt.linked_mainaudit_id = st.audit_id AND adt.fvf_main_form_id = st.form_id AND adt.deleted_at = 0 AND (adt.enable_audit_resubmission = 0 OR adt.enable_audit_resubmission IS NULL) AND adt.fvf_main_audit_id = (SELECT MAX(fvf_main_audit_id) FROM form_via_form_main_audits WHERE linked_mainaudit_id = st.audit_id AND fvf_main_form_id = st.form_id AND deleted_at = 0 AND (enable_audit_resubmission = 0 OR enable_audit_resubmission IS NULL) ORDER BY fvf_main_audit_id DESC LIMIT 1)', 'LEFT') //@kiran@20012026#sectionwiseusersecondaryform - added condition for adt.fvf_main_audit_id
             ->join('form_via_form_main_forms fvf', 'fvf.fvf_main_form_id = st.form_id', 'LEFT')
             ->where('st.audit_id', $fvf_main_audit_id)
             ->where('st.is_auditable', 1)
             ->where('st.is_terminate', 0)
             ->where('(adt.fvf_main_audit_id IS NULL OR adt.is_draft_save = 1)') //@kiran@16012026#sectionwiseusersecondaryform - show in pending list if the audit is in draft save
             //@kiran@05062025#ncauditsclosurestatus - 386659 - The NC Audits tab displays the status based on the NC closure form workflow status.
             ->group_start()
                 ->where("FIND_IN_SET('{$user_id}', fvf.assigned_users) !=" , 0)
                 ->group_start()
                 ->where('st.ifblock_users IS NULL')
                 ->or_where("FIND_IN_SET('{$user_id}', REPLACE(st.ifblock_users, ' ', '')) !=" , 0)
                 ->group_end()
             ->group_end()
             //end@kiran
             ->order_by('st.id', 'ASC')
             ->limit(1);
        $pendingSecondaryResult = $this->db->get();
        //log_message('debug', 'SQL Query - 1: ' . $this->db->last_query());
        if ($pendingSecondaryResult->num_rows() == 0) {
            return '';
        }
        
        $nextSecondaryData = $pendingSecondaryResult->row();

        return $nextSecondaryData;
    }
    //end@kiran
}
?>