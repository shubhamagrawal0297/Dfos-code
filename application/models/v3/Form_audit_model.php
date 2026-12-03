<?php

class Form_audit_model extends CI_Model
{

    public function __destruct()
    {
        $this->db->close();
    }

    // #M0207@maulik@02072024 - add f.is_audit_clone_feature parameter in audit list api
    public function auditsListApi_17022026_kiran($arg)
    {
        //@kiran@06082024#tagserialid
        //@kiran@16082024#processcategoryaudit - added - process_cate_auditcolor
        // @gunjan@13082024 - add f.is_fvf_main_proxydate parameter
        //@kiran@22102024#answerreferenceaudit -  a.reference_answer_id parameter added
        //@kiran@22072025#areainActivityTTm - area_id added in list
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.reference_answer_id,
            a.fvf_main_form_id,
            IFNULL(a.tag_serial_id,"") as tag_serial_id,
            a.created_at,
            f.approver_users,
            a.approve_status,
            (
                CASE 
                WHEN a.approve_status = 0 THEN "Pending" 
                WHEN a.approve_status = 1 THEN "Approved" 
                ELSE "Rejected" 
                END
            ) as approve_status_name,
            a.approval_type,
            a.is_draft_save,
            a.resource_id,
            a.sku_id,
            a.area_id,
            a.sku_question,
            a.proxy_date,
            a.audit_duration,
            a.form_unique_number,
            a.linked_mainaudit_id,
            f.fvf_main_form_name,
            f.fvf_form_main_question,
            f.form_hidden_questions,
            f.is_display_resource,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            f.checksheet_masking_name,
            f.is_total_score,
            f.fvf_form_main_image_question,
            f.answer_prefix,
            f.is_audit_clone_feature,
            f.is_fvf_main_proxydate, 
            la.location_name as resource_name,
            a.process_cate_auditcolor,
            f.enable_edit_auditing,
            a.enable_audit_resubmission,
            f.is_checksheet_offline,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by', false);

        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur', 'ur.user_id = a.user_id', 'LEFT');
        $this->db->join('locations la', 'la.location_id = a.resource_id', 'LEFT'); //@kiran@28032024 - Resource from audit list function
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("f.deleted_at", '0000-00-00 00:00:00'); //@kiran@23052024#informationForm
        $this->db->where("a.nc_id", NULL);
        $this->db->where('f.is_informationform',0);

        //@kiran@01052024 - During section wise submission if different users are assigned in different sections. In activity tab - My submissions, the submissions are visible to the user who has filled the section and submitted the form first.
        //@kiran@02072024 - normal user able to see all the audits on search issue resolved - in array added
        if (in_array($arg->activity_type, [1, 3]) && $arg->user_role == 3):
            $this->db->where("
                CASE 
                    WHEN 
                        f.is_section_wise_audit = 1 THEN find_in_set({$arg->user_id},(SELECT GROUP_CONCAT(DISTINCT user_id) FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id))
                    ELSE
                        a.user_id = {$arg->user_id} 
                END
            ");
        endif;

        //@kiran@17062024#userAdminModule -  Module admin can view all audits submitted for assigned modules
        //@kiran@02072024 - normal user able to see all the audits on search issue resolved - in array added
        if (in_array($arg->activity_type, [1, 3]) && $arg->user_role == 5):
            $adminModules = $arg->user_admin_modules && is_string($arg->user_admin_modules) ? array_filter(explode(',', $arg->user_admin_modules)) : false;
            /*//Code commented by @kiran@08072025
            if ($adminModules):
                $this->db->where("
                    CASE 
                        WHEN 
                            f.is_section_wise_audit = 1 THEN find_in_set({$arg->user_id},(SELECT GROUP_CONCAT(DISTINCT user_id) FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id))
                        ELSE
                            ( a.module_id IN (" . implode(',', $adminModules) . ") OR a.user_id = {$arg->user_id} )
                    END
                ");
            else:
                //@kiran@24042025 - Normal admins should only see their own audits.
                if($_SERVER['HTTP_HOST'] == HERO_URL):
                    $this->db->where("a.user_id",$arg->user_id);
                endif;
                //end
            endif;*/

            //@kiran@08072025 - Improvement - Module Admin can view all audits submitted for assigned modules
            if ($adminModules):
                $this->db->where("( a.module_id IN (" . implode(',', $adminModules) . ") OR a.user_id = {$arg->user_id} )");
            else:
                $this->db->where("
                    CASE 
                        WHEN 
                            f.is_section_wise_audit = 1 THEN find_in_set({$arg->user_id},(SELECT GROUP_CONCAT(DISTINCT user_id) FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id))
                        ELSE
                            a.user_id = {$arg->user_id} 
                    END
                ");
            endif;
            //end@kiran@08072025

        // Else, show all module audits to the Normal Admin.
        endif;
        //End@kiran@17062024

        if ($arg->activity_type == 2):
            /*$this->db->where("
                CASE 
                    WHEN
                        f.is_section_wise_audit = 1 
                            THEN find_in_set({$arg->user_id}, IFNULL((SELECT GROUP_CONCAT(fvf_section_users) FROM form_via_form_main_sections WHERE fvf_main_form_id = a.fvf_main_form_id AND fvf_section_users !='' AND fvf_section_users IS NOT NULL), '{$arg->user_id}'))
                    ELSE
                        a.user_id = {$arg->user_id} 
                END
            ");*/
            //@kiran@23072024 - Bug :- One user can see the different user's draft :- If audit is section wise - Above code commented
            $this->db->where("
                CASE 
                    WHEN
                        f.is_section_wise_audit = 1 
                            THEN ( find_in_set({$arg->user_id}, COALESCE((SELECT GROUP_CONCAT(fvf_section_users) FROM form_via_form_main_sections WHERE fvf_main_form_id = a.fvf_main_form_id AND fvf_section_users !='' AND fvf_section_users IS NOT NULL), '')) OR a.user_id = {$arg->user_id})
                    ELSE
                        a.user_id = {$arg->user_id} 
                END
            ");

            //@kiran@05082024#saveasdraftapikiran - Hide draft audit if the draft audit was performed from an API version less than 7. and is_draft_answer = 1 in answers table
            if ($arg->api_version < 7):
                $this->db->where("NOT EXISTS (SELECT 1 FROM form_via_form_main_audit_answers WHERE is_draft_answer = 1 AND fvf_main_audit_id = a.fvf_main_audit_id)");
            endif;
        //End

        endif;

        //Activity screen check
        if ($arg->activity_type == 1) {
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);
        } elseif ($arg->activity_type == 2) {
            $this->db->where("a.is_draft_save", 1);
            $this->db->where("a.is_secondary_audit", 0); //@kiran@13112025 - Remove secondary form from mydraft list .. only show main form audit in my draft
            //$this->db->where("(a.user_id = {$arg->user_id} OR f.is_section_wise_audit = 1)");//code commented @kiran@01052024
            //@kiran@28032024#activityadvancedfilter

            #@mitesh@07102025#ActivityScreenTableView
            if (isset($arg->filter_json) && $arg->filter_json) :
                $filter_json_ex = json_decode($arg->filter_json);
                $this->db->group_start();
                if (isset($filter_json_ex->checksheet_name) && $filter_json_ex->checksheet_name) :
                    $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                    $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
                    $this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.is_checksheet_question) AND answer like '%{$filter_json_ex->checksheet_name}%'", false); //@kiran@26092024 - Checksheet masked question answer search not working resolved
                endif;
                if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                    $this->db->or_where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
                endif;
                if (isset($filter_json_ex->main_answer) && $filter_json_ex->main_answer) :
                    //@mitesh@12032025 - Query changed from whereIn to find_in_set
                    $this->db->or_where_in(
                        'a.fvf_main_audit_id',
                        "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers 
                         WHERE fvf_main_audit_id = a.fvf_main_audit_id 
                         AND FIND_IN_SET(fvf_main_field_id, f.fvf_form_main_question) 
                         AND answer LIKE '%{$filter_json_ex->main_answer}%'",
                        false
                ); //change query ---fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$filter_json_ex->main_answer}%'--- from ---answer = '{$filter_json_ex->main_answer}' #vipin@24Apr2024
                endif;
                if (isset($filter_json_ex->auditor_name) && $filter_json_ex->auditor_name) :
                    $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $filter_json_ex->auditor_name);
                endif;
                if (isset($filter_json_ex->resource_name) && $filter_json_ex->resource_name) :
                    $this->db->or_like('la.location_name', $filter_json_ex->resource_name);
                endif;
                if (isset($filter_json_ex->unique_no) && $filter_json_ex->unique_no) :
                    $this->db->or_like('a.form_unique_number', $filter_json_ex->unique_no);
                endif;
                $this->db->group_end();
            endif;
            //End@kiran@28032024#activityadvancedfilter
        } elseif ($arg->activity_type == 3) {
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);

            //@kiran@28032024#activityadvancedfilter
            if (isset($arg->filter_json) && $arg->filter_json && $arg->filter_json != '') :
                $filter_json_ex = json_decode($arg->filter_json);
                $this->db->group_start();
                if (isset($filter_json_ex->checksheet_name) && $filter_json_ex->checksheet_name) :
                    $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                    $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
                    $this->db->or_where_in('a.fvf_main_audit_id', "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id AND fvf_main_field_id IN (f.is_checksheet_question) AND answer like '%{$filter_json_ex->checksheet_name}%'", false); //@kiran@26092024 - Checksheet masked question answer search not working resolved
                endif;
                if (isset($filter_json_ex->ticket_no) && $filter_json_ex->ticket_no) :
                    $this->db->or_where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
                endif;
                if (isset($filter_json_ex->main_answer) && $filter_json_ex->main_answer) :
                    //@mitesh@12032025 - Query changed from whereIn to find_in_set
                    $this->db->or_where_in(
                        'a.fvf_main_audit_id',
                        "SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers 
                         WHERE fvf_main_audit_id = a.fvf_main_audit_id 
                         AND FIND_IN_SET(fvf_main_field_id, f.fvf_form_main_question) 
                         AND answer LIKE '%{$filter_json_ex->main_answer}%'",
                        false
                ); //change query ---fvf_main_field_id IN (f.fvf_form_main_question) AND answer like '%{$filter_json_ex->main_answer}%'--- from ---answer = '{$filter_json_ex->main_answer}' #vipin@24Apr2024
                endif;
                if (isset($filter_json_ex->auditor_name) && $filter_json_ex->auditor_name) :
                    $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $filter_json_ex->auditor_name);
                endif;
                if (isset($filter_json_ex->resource_name) && $filter_json_ex->resource_name) :
                    $this->db->or_like('la.location_name', $filter_json_ex->resource_name);
                endif;
                if (isset($filter_json_ex->unique_no) && $filter_json_ex->unique_no) :
                    $this->db->or_like('a.form_unique_number', $filter_json_ex->unique_no);
                endif;
                $this->db->group_end();
            endif;
            //End@kiran@28032024#activityadvancedfilter
        }

        $this->db->order_by("a.created_at", "desc");

        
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

    //@kiran@17022026#activityworkflowfilter
    public function auditsListApi($arg)
    {
        // Apply queued workflow-status updates before the list reads the stored column.
        $this->flushAuditWorkflowStatusQueue();

        //@mitesh@17062026#AuditEditLoadPreviousAnswers - Added f.is_section_wise_audit and f.is_section_show below so activity Edit URL can match formlist routing (comment must stay outside SQL select string)
        $this->db->select('
            a.user_id,
            a.fvf_main_audit_id,
            a.reference_answer_id,
            a.fvf_main_form_id,
            IFNULL(a.tag_serial_id,"") as tag_serial_id,
            a.created_at,
            f.approver_users,
            a.approve_status,
            CASE 
                WHEN a.approve_status = 0 THEN "Pending" 
                WHEN a.approve_status = 1 THEN "Approved" 
                ELSE "Rejected" 
            END as approve_status_name,
            a.approval_type,
            a.is_draft_save,
            a.resource_id,
            a.sku_id,
            a.area_id,
            a.sku_question,
            a.proxy_date,
            a.audit_duration,
            a.form_unique_number,
            a.linked_mainaudit_id,
            f.fvf_main_form_name,
            CASE
                WHEN IFNULL(TRIM(a.form_unique_number), "") <> "" THEN a.form_unique_number
                ELSE ""
            END as checksheet_ui_number,
            f.show_ui_number_in_activity,
            f.fvf_form_main_question,
            f.form_hidden_questions,
            f.is_display_resource,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            f.checksheet_masking_name,
            f.is_total_score,
            f.fvf_form_main_image_question,
            f.answer_prefix,
            f.is_audit_clone_feature,
            f.is_fvf_main_proxydate, 
            la.location_name as resource_name,
            a.process_cate_auditcolor,
            f.enable_edit_auditing,
            a.enable_audit_resubmission,
            f.is_section_wise_audit,
            f.is_section_show,
            f.is_checksheet_offline,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by,
            a.audit_workflow_status
        ', false);

        $this->db->from('form_via_form_main_audits a');

        $this->db->join('form_via_form_main_forms f', 
            'f.fvf_main_form_id = a.fvf_main_form_id 
            AND f.deleted_at = 0');

        $this->db->join('users ur', 'ur.user_id = a.user_id', 'LEFT');
        $this->db->join('locations la', 'la.location_id = a.resource_id', 'LEFT');

        /* Base Conditions */
        if (isset($arg->only_audit_id) && (int) $arg->only_audit_id > 0) {
            $this->db->where('a.fvf_main_audit_id', (int) $arg->only_audit_id);
        }
        $this->db->where("a.module_id", $arg->module_id);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where('f.is_informationform',0);

        // Optional single-audit filter (activity detail access check). Unset for normal listing.
        if (!empty($arg->fvf_main_audit_id)) {
            $this->db->where('a.fvf_main_audit_id', (int) $arg->fvf_main_audit_id);
        }
        
        //🔹 ACTIVITY TYPE 1 (Audits) & 3 (Filter-search) : Normal User
        if (in_array($arg->activity_type, [1, 3]) && $arg->user_role == 3):
            // Role 3 (Normal User)
            // If section-wise audit → user must be part of audit answers
            // Else → only own audits
            $this->db->where("
                CASE 
                    WHEN 
                        f.is_section_wise_audit = 1 THEN find_in_set({$arg->user_id},(SELECT GROUP_CONCAT(DISTINCT user_id) FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id))
                    ELSE
                        a.user_id = {$arg->user_id} 
                END
            ");
        endif;
        // 🔹 ROLE 5 & 7 (Normal Admin / IT Admin)
        if ( in_array($arg->activity_type, [1, 3]) && in_array($arg->user_role, [5, 7]) ):
            $assignedModules = (
                isset($arg->user_admin_modules) &&
                is_string($arg->user_admin_modules) &&
                trim($arg->user_admin_modules) !== ''
            ) ? array_filter(explode(',', $arg->user_admin_modules)) : [];

            // 🔹 ROLE 5 - Module Admin
            if ($arg->user_role == 5):
                if (!empty($assignedModules)):
                    // Show assigned module audits + own audits
                    $this->db->where("
                        (a.module_id IN (" . implode(',', $assignedModules) . ")
                        OR a.user_id = {$arg->user_id})
                    ");
                else:
                    // No module assigned → only own audits + section user based audits
                    $this->db->where("
                        CASE 
                            WHEN 
                                f.is_section_wise_audit = 1 THEN find_in_set({$arg->user_id},(SELECT GROUP_CONCAT(DISTINCT user_id) FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = a.fvf_main_audit_id))
                            ELSE
                                a.user_id = {$arg->user_id} 
                        END
                    ");
                endif;
                
            // 🔹 ROLE 7 - Normal Admin
            elseif ($arg->user_role == 7):

                if (!empty($assignedModules)):
                    // Show assigned module audits + own audits
                    $this->db->where("
                        (a.module_id IN (" . implode(',', $assignedModules) . ")
                        OR a.user_id = {$arg->user_id})
                    ");
                else:
                    // No module assigned → show all audits (no filter) : Show all audits
                endif;
            endif;
        endif;
        
        // 🔹 ACTIVITY TYPE 2 (Drafts)
        if ($arg->activity_type == 2):
            // If section-wise:
            //   - User must be section user
            //   - OR audit creator
            // Else:
            //   - Only own drafts
            /*$this->db->where("
                CASE 
                    WHEN
                        f.is_section_wise_audit = 1 
                            THEN ( find_in_set({$arg->user_id}, COALESCE((SELECT GROUP_CONCAT(fvf_section_users) FROM form_via_form_main_sections WHERE fvf_main_form_id = a.fvf_main_form_id AND fvf_section_users !='' AND fvf_section_users IS NOT NULL), '')) OR a.user_id = {$arg->user_id})
                    ELSE
                        a.user_id = {$arg->user_id} 
                END
            ");*/

            //@kiran@20022026#draftschedulefilter - When audit has been done through schedule then selected user id should have an access to draft listing instead of all mapped users of section
            $this->db->where("
            (
                CASE
                    WHEN 
                        f.is_section_wise_audit = 1
                        AND COALESCE(a.fvf_schedule_id, '') != ''
                        AND a.fvf_schedule_id != 0
                        AND (a.is_schedule_audit IS NULL OR a.is_schedule_audit = 1)
                    THEN
                        FIND_IN_SET(
                            {$arg->user_id},
                            COALESCE(
                                (
                                    SELECT fs.fvf_schedule_users
                                    FROM form_via_form_schedules fs
                                    WHERE fs.fvf_schedule_id = a.fvf_schedule_id
                                    LIMIT 1
                                ),
                                ''
                            )
                        )
                        OR a.user_id = {$arg->user_id}
                    WHEN
                        f.is_section_wise_audit = 1
                    THEN
                        (
                            FIND_IN_SET(
                                {$arg->user_id},
                                COALESCE(
                                    (
                                        SELECT GROUP_CONCAT(fms.fvf_section_users)
                                        FROM form_via_form_main_sections fms
                                        WHERE fms.fvf_main_form_id = a.fvf_main_form_id
                                        AND fms.fvf_section_users IS NOT NULL
                                        AND fms.fvf_section_users != ''
                                    ),
                                    ''
                                )
                            )
                            OR a.user_id = {$arg->user_id}
                        )

                    ELSE
                        a.user_id = {$arg->user_id}
                END
            )
            ", null, false);
            //end@kiran@20022026#draftschedulefilter

            //@kiran@05082024#saveasdraftapikiran - Hide draft audit if the draft audit was performed from an API version less than 7. and is_draft_answer = 1 in answers table
            // Hide draft audits created from API version < 7
            if ($this->shouldHideLegacyQuestionLevelDrafts($arg)):
                $this->db->where("NOT EXISTS (SELECT 1 FROM form_via_form_main_audit_answers WHERE is_draft_answer = 1 AND fvf_main_audit_id = a.fvf_main_audit_id)");
            endif;
        endif;

        /* Activity Conditions */
        if ($arg->activity_type == 1) {
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);
        } elseif ($arg->activity_type == 2) {
            $this->db->where("a.is_draft_save", 1);
            $this->db->where("a.is_secondary_audit", 0);
        } elseif ($arg->activity_type == 3) {
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);
        }

        /* Apply modal filter + optional listing general_search (independent params) */
        $general_search = isset($arg->general_search) ? trim((string) $arg->general_search) : '';
        $this->applyActivityAdvancedFilter($arg->filter_json, $arg->activity_type, $general_search, $arg->module_id);

        $this->db->order_by("a.created_at", "desc");

        if ($arg->offset !== '') {
            $this->db->limit($arg->pagelimit, $arg->offset);
        }

        $res = $this->db->get();

        if (!$res->num_rows()) {
            return false;
        }

        return $res->result();
    }

    /**
     * Check whether the given audit would be visible on Activity list for this user.
     * Reuses auditsListApi filters so list and detail access stay aligned.
     * Does not change listing behavior when fvf_main_audit_id is not passed to auditsListApi.
     */
    public function canUserViewActivityAudit($arg)
    {
        $auditId = isset($arg->fvf_main_audit_id) ? (int) $arg->fvf_main_audit_id : 0;
        if ($auditId <= 0) {
            return false;
        }

        $auditRow = $this->db
            ->select('is_draft_save')
            ->from('form_via_form_main_audits')
            ->where('fvf_main_audit_id', $auditId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        if (!$auditRow) {
            return false;
        }

        $listArg = (object) array(
            'user_id' => $arg->user_id,
            'module_id' => $arg->module_id,
            'company_id' => isset($arg->company_id) ? $arg->company_id : null,
            'user_role' => $arg->user_role,
            'user_admin_modules' => isset($arg->user_admin_modules) ? $arg->user_admin_modules : '',
            'api_version' => isset($arg->api_version) ? $arg->api_version : 99,
            'activity_type' => ((int) $auditRow->is_draft_save === 1) ? 2 : 3,
            'fvf_main_audit_id' => $auditId,
            'filter_json' => '',
            'general_search' => '',
            'filter_search' => '',
            'offset' => 0,
            'pagelimit' => 1,
        );

        $result = $this->auditsListApi($listArg);
        return !empty($result);
    }

    //@mitesh@28092026#webDraftListApiVersion - Same hide rule as api_version < 7; web (platform 1) always supports question-level drafts
    private function shouldHideLegacyQuestionLevelDrafts($arg)
    {
        $platformType = isset($arg->platform_type) ? (int) $arg->platform_type : 0;
        if ($platformType === 1) {
            return false;
        }
        $apiVersion = (isset($arg->api_version) && is_numeric($arg->api_version))
            ? (int) $arg->api_version
            : 0;
        return $apiVersion < 7;
    }

    function applyActivityAdvancedFilter($filter_json, $activity_type = null, $general_search = '', $module_id = 0)
    {
        $filter_json_ex = ($filter_json && ($filter_json = json_decode($filter_json))) ? $filter_json : null;
        $general_search = trim((string) $general_search);
        $hasGeneralSearch = ($general_search !== '');

        if (!$filter_json_ex && !$hasGeneralSearch) {
            return;
        }

        /* Listing-page general search (independent from modal filter fields) */
        if ($hasGeneralSearch) {
            $this->applyActivityGeneralSearch($general_search, $module_id, $activity_type);
        }

        if (!$filter_json_ex) {
            return;
        }

        /* ✅ Workflow Status Filter — not applied on draft list (activity_type 2) */
        if ((int)$activity_type !== 2
            && !empty($filter_json_ex->filter_status)
            && $filter_json_ex->filter_status != 4) {

            $this->db->where(
                'a.audit_workflow_status',
                (int)$filter_json_ex->filter_status
            );
        }

        /* Audit date filter — form_via_form_main_audits.created_at */
        if (!empty($filter_json_ex->audit_from_date) && !empty($filter_json_ex->audit_to_date)) {
            $fromDate = date('Y-m-d', strtotime($filter_json_ex->audit_from_date));
            $toDate = date('Y-m-d', strtotime($filter_json_ex->audit_to_date));
            if ($fromDate > $toDate) {
                $tmp = $fromDate;
                $fromDate = $toDate;
                $toDate = $tmp;
            }
            $this->db->where("DATE(a.created_at) BETWEEN '{$fromDate}' AND '{$toDate}'", null, false);
        } elseif (!empty($filter_json_ex->audit_from_date)) {
            $fromDate = date('Y-m-d', strtotime($filter_json_ex->audit_from_date));
            $this->db->where("DATE(a.created_at) >= '{$fromDate}'", null, false);
        } elseif (!empty($filter_json_ex->audit_to_date)) {
            $toDate = date('Y-m-d', strtotime($filter_json_ex->audit_to_date));
            $this->db->where("DATE(a.created_at) <= '{$toDate}'", null, false);
        }

        /* Other Filters */
        $hasFilter = false;

        foreach ([
            'checksheet_name',
            'ticket_no',
            'main_answer',
            'auditor_name',
            'resource_name',
            'unique_no'
        ] as $field) {
            if (!empty($filter_json_ex->$field)) {
                $hasFilter = true;
                break;
            }
        }

        if (!$hasFilter) return;

        $this->db->group_start();
        $filterOrStarted = false;

        if (!empty($filter_json_ex->checksheet_name)) {
            if (!$filterOrStarted) {
                $this->db->group_start();
                $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
                $this->db->group_end();
                $filterOrStarted = true;
            } else {
                $this->db->or_group_start();
                $this->db->like('f.fvf_main_form_name', $filter_json_ex->checksheet_name);
                $this->db->or_like('f.checksheet_masking_name', $filter_json_ex->checksheet_name);
                $this->db->group_end();
            }
        }

        if (!empty($filter_json_ex->ticket_no)) {
            if (!$filterOrStarted) {
                $this->db->where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
                $filterOrStarted = true;
            } else {
                $this->db->or_where('a.fvf_main_audit_id', $filter_json_ex->ticket_no);
            }
        }

        if (!empty($filter_json_ex->auditor_name)) {
            if (!$filterOrStarted) {
                $this->db->like("CONCAT(ur.firstname,' ',ur.lastname)", $filter_json_ex->auditor_name, 'both', false);
                $filterOrStarted = true;
            } else {
                $this->db->or_like("CONCAT(ur.firstname,' ',ur.lastname)", $filter_json_ex->auditor_name);
            }
        }

        if (!empty($filter_json_ex->resource_name)) {
            if (!$filterOrStarted) {
                $this->db->like('la.location_name', $filter_json_ex->resource_name);
                $filterOrStarted = true;
            } else {
                $this->db->or_like('la.location_name', $filter_json_ex->resource_name);
            }
        }

        if (!empty($filter_json_ex->unique_no)) {
            if (!$filterOrStarted) {
                $this->db->like('a.form_unique_number', $filter_json_ex->unique_no);
                $filterOrStarted = true;
            } else {
                $this->db->or_like('a.form_unique_number', $filter_json_ex->unique_no);
            }
        }

        if (!empty($filter_json_ex->main_answer)) :
            $search = $this->db->escape_like_str($filter_json_ex->main_answer);
            $questionMatch = $this->activityFilterCsvIdMatchSql('f.fvf_form_main_question', 'ans.fvf_main_field_id');
            $mainAnswerExists = "EXISTS (
                SELECT 1
                FROM form_via_form_main_audit_answers ans
                WHERE (ans.deleted_at = 0 OR ans.deleted_at = '0000-00-00 00:00:00')
                AND ans.answer LIKE '%{$search}%'
                AND {$questionMatch}
                AND (
                    ans.fvf_main_audit_id = a.fvf_main_audit_id
                    OR ans.linked_mainaudit_id = a.fvf_main_audit_id
                )
            )";
            if (!$filterOrStarted) {
                $this->db->where($mainAnswerExists, NULL, FALSE);
                $filterOrStarted = true;
            } else {
                $this->db->or_where($mainAnswerExists, NULL, FALSE);
            }
        endif;

        $this->db->group_end();
    }

    /**
     * CSV field-id match helper (spaces in f.fvf_form_main_question break FIND_IN_SET).
     */
    private function activityFilterCsvIdMatchSql($csvColumn, $idColumn)
    {
        return "(
            TRIM(IFNULL({$csvColumn}, '')) <> ''
            AND CONCAT(',', REPLACE(REPLACE(IFNULL({$csvColumn}, ''), ' ', ''), ',,', ','), ',')
                LIKE CONCAT('%,', {$idColumn}, ',%')
        )";
    }

    /**
     * Same answer filter as modal "Main Form Answer" — used in general search subqueries.
     */
    private function activityMainAnswerMatchSql($likeLiteral)
    {
        $questionMatch = $this->activityFilterCsvIdMatchSql('f_sub.fvf_form_main_question', 'ans.fvf_main_field_id');

        return "(ans.deleted_at = 0 OR ans.deleted_at = '0000-00-00 00:00:00')
            AND ans.answer LIKE {$likeLiteral}
            AND {$questionMatch}";
    }

    /**
     * SQL scope for general-search subqueries — mirrors auditsListApi base audit filters.
     */
    private function activityGeneralSearchAuditScopeSql($alias, $moduleId, $activityType)
    {
        $moduleId = (int) $moduleId;
        $activityType = (int) $activityType;
        $parts = [
            "{$alias}.module_id = {$moduleId}",
            "({$alias}.deleted_at = 0 OR {$alias}.deleted_at = '0000-00-00 00:00:00')",
            "{$alias}.nc_id IS NULL",
            "{$alias}.is_secondary_audit = 0",
        ];

        if ($activityType === 2) {
            $parts[] = "{$alias}.is_draft_save = 1";
        } else {
            $parts[] = "{$alias}.is_draft_save != 1";
        }

        return implode(' AND ', $parts);
    }

    /**
     * SQL scope for general-search form joins — mirrors auditsListApi form filters.
     */
    private function activityGeneralSearchFormScopeSql($alias = 'f_sub')
    {
        return "{$alias}.deleted_at = 0 AND {$alias}.is_informationform = 0";
    }

    /**
     * Resolve matching audit IDs for listing general search (module-scoped, separate branches).
     */
    private function resolveActivityGeneralSearchAuditIds($search, $moduleId, $activityType)
    {
        $search = trim((string) $search);
        $moduleId = (int) $moduleId;
        if ($search === '' || $moduleId <= 0) {
            return [];
        }

        $escaped = $this->db->escape_like_str($search);
        $likeLiteral = $this->db->escape('%' . $escaped . '%');
        $auditScope = $this->activityGeneralSearchAuditScopeSql('a_sub', $moduleId, $activityType);
        $formScope = $this->activityGeneralSearchFormScopeSql('f_sub');
        $ids = [];

        if (ctype_digit($search)) {
            $ids[] = (int) $search;
        }

        $titleRows = $this->db->query("
            SELECT a_sub.fvf_main_audit_id AS aid
            FROM form_via_form_main_audits a_sub
            INNER JOIN form_via_form_main_forms f_sub
                ON f_sub.fvf_main_form_id = a_sub.fvf_main_form_id
                AND {$formScope}
            WHERE {$auditScope}
            AND (
                f_sub.fvf_main_form_name LIKE {$likeLiteral}
                OR f_sub.checksheet_masking_name LIKE {$likeLiteral}
            )
        ")->result();
        foreach ($titleRows as $row) {
            if (!empty($row->aid)) {
                $ids[] = (int) $row->aid;
            }
        }

        //@mitesh@21092026#ShowUiNumberInActivity - Include audits whose checksheet UI No matches when flag is ON
        $ids = array_merge($ids, $this->collectActivityGeneralSearchUiNumberIds($likeLiteral, $auditScope, $formScope));

        $userRows = $this->db->query("
            SELECT user_id
            FROM users
            WHERE CONCAT(firstname, ' ', lastname) LIKE {$likeLiteral}
            LIMIT 500
        ")->result();
        if ($userRows) {
            $userIds = array_values(array_unique(array_filter(array_map(function ($user) {
                return (int) $user->user_id;
            }, $userRows))));
            if ($userIds) {
                $auditorRows = $this->db->query("
                    SELECT a_sub.fvf_main_audit_id AS aid
                    FROM form_via_form_main_audits a_sub
                    WHERE {$auditScope}
                    AND a_sub.user_id IN (" . implode(',', $userIds) . ")
                ")->result();
                foreach ($auditorRows as $row) {
                    if (!empty($row->aid)) {
                        $ids[] = (int) $row->aid;
                    }
                }
            }
        }

        $ids = array_merge(
            $ids,
            $this->collectActivityGeneralSearchAnswerIds($likeLiteral, $auditScope, $formScope, false),
            $this->collectActivityGeneralSearchAnswerIds($likeLiteral, $auditScope, $formScope, true)
        );

        $ids = array_values(array_unique(array_filter($ids, function ($id) {
            return (int) $id > 0;
        })));

        return $ids;
    }

    /**
     * Checksheet UI Number matches for general search (only when Show UI Number in Activity is enabled).
     * //@mitesh@21092026#ShowUiNumberInActivity
     */
    private function collectActivityGeneralSearchUiNumberIds($likeLiteral, $auditScope, $formScope)
    {
        $rows = $this->db->query("
            SELECT a_sub.fvf_main_audit_id AS aid
            FROM form_via_form_main_audits a_sub
            INNER JOIN form_via_form_main_forms f_sub
                ON f_sub.fvf_main_form_id = a_sub.fvf_main_form_id
                AND {$formScope}
            WHERE {$auditScope}
            AND f_sub.show_ui_number_in_activity = 1
            AND IFNULL(TRIM(a_sub.form_unique_number), '') <> ''
            AND a_sub.form_unique_number LIKE {$likeLiteral}
        ")->result();

        $ids = [];
        foreach ($rows as $row) {
            if (!empty($row->aid)) {
                $ids[] = (int) $row->aid;
            }
        }

        return $ids;
    }

    /**
     * Card-answer matches for general search (main audit or linked secondary audit).
     */
    private function collectActivityGeneralSearchAnswerIds($likeLiteral, $auditScope, $formScope, $linkedOnly = false)
    {
        $questionMatch = $this->activityFilterCsvIdMatchSql('f_sub.fvf_form_main_question', 'ans.fvf_main_field_id');
        if ($linkedOnly) {
            $answerJoin = "ans.linked_mainaudit_id = a_sub.fvf_main_audit_id
                AND ans.linked_mainaudit_id > 0";
        } else {
            $answerJoin = 'ans.fvf_main_audit_id = a_sub.fvf_main_audit_id';
        }

        $rows = $this->db->query("
            SELECT DISTINCT a_sub.fvf_main_audit_id AS aid
            FROM form_via_form_main_audits a_sub USE INDEX (idx_main_audit_module)
            INNER JOIN form_via_form_main_forms f_sub
                ON f_sub.fvf_main_form_id = a_sub.fvf_main_form_id
                AND {$formScope}
            INNER JOIN form_via_form_main_audit_answers ans
                ON {$answerJoin}
                AND (ans.deleted_at = 0 OR ans.deleted_at = '0000-00-00 00:00:00')
                AND ans.answer LIKE {$likeLiteral}
            WHERE {$auditScope}
            AND {$questionMatch}
        ")->result();

        $ids = [];
        foreach ($rows as $row) {
            if (!empty($row->aid)) {
                $ids[] = (int) $row->aid;
            }
        }

        return $ids;
    }

    /**
     * Listing-page general search — pre-resolve audit IDs within the current module/list scope.
     */
    private function applyActivityGeneralSearch($search, $moduleId = 0, $activityType = 1)
    {
        $ids = $this->resolveActivityGeneralSearchAuditIds($search, $moduleId, $activityType);
        if (empty($ids)) {
            $this->db->where('a.fvf_main_audit_id', 0);
            return;
        }

        if (count($ids) > 2000) {
            $idList = implode(',', $ids);
            $this->db->where("a.fvf_main_audit_id IN ({$idList})", null, false);
            return;
        }

        $this->db->where_in('a.fvf_main_audit_id', $ids);
    }
    //@kiran@17022026#activityworkflowfilter

    function getAuditQRcode($audit_id)
    {
        $auditQRcodePath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodeaudit_{$audit_id}.png";
        return file_exists($auditQRcodePath) ? site_url($auditQRcodePath) : '';
    }
    function getSubAuditQRcode($audit_id)
    {
        $auditQRcodePath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodesubaudit_{$audit_id}.png";
        return file_exists($auditQRcodePath) ? site_url($auditQRcodePath) : '';
    }

    public function getAuditDetailApi($arg)
    {
        $this->db->select('a.*, f.fvf_main_form_name,f.edit_option_disable, f.nc_form_id, u.user_id, CONCAT(u.firstname," ",u.lastname) as audited_by_name, u.company_id,a.user_id as auditor_id,f.approver_users,f.is_fvf_main_site,f.is_fvf_main_plant,f.is_fvf_main_area,f.is_fvf_main_line,f.is_fvf_main_resource,f.is_fvf_main_subresource,f.is_fvf_main_proxydate,f.is_allow_share_report,f.enable_edit_auditing,f.is_secondary, a.is_draft_save , f.assigned_users,f.allow_main_auditor_secondary_edit, a.linked_mainaudit_id,f.is_audit_question_flag_count,f.is_sectionwise_score_detail'); // @maulik@27012025 ## is_allow_share_report // @maulik@11072024 - add f.is_fvf_main_proxydate parameter
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id', 'left');
        $this->db->join('users u', 'a.user_id = u.user_id', 'left');
        $this->db->where('a.fvf_main_audit_id', $arg->fvf_main_audit_id);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        $auditData = $query->row();

        //@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user.
        $allow_mainauditor_secondary_edit = false;
        if($auditData->allow_main_auditor_secondary_edit == 1 && $auditData->linked_mainaudit_id){
            $mainAuditData = $this->db->select('user_id')->from('form_via_form_main_audits')->where('fvf_main_audit_id', $auditData->linked_mainaudit_id)->limit(1)->get()->row();
            if($mainAuditData->user_id == $arg->user_id){
                $allow_mainauditor_secondary_edit = true;
            }
        }
        //end@kiran@18022026#allowmainauditorsecondaryedit

        $sections = $this->getAuditedSections($auditData->fvf_main_audit_id, $auditData->fvf_main_form_id, $arg->fvf_section_id , $arg->fvf_main_ans_id);
        if (!$sections) :
            return false;
        endif;

        $detailData = array();

        $is_edit_icon_new = "1";
        // if ($auditData->is_secondary_audit != 1) :  // commented because secondary form also need to remove edit same as main form by vipin #18Apr2024
        $argedt = (object)array("audit_id" => $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $auditData->fvf_main_audit_id, "form_id" => $auditData->fvf_main_form_id, "auditor_id" => $auditData->user_id, "user_id" => $arg->user_id, "approve_status" => $auditData->approve_status, "nc_form_id" => $auditData->nc_form_id);
        //@kiran@13032024#supplierapproveredit-allow audit edit for apprver heromoto
        $argedt->is_approver =  $arg->is_supplier_report ? 1 : 0;
        //End
        $is_edit_icon_new = $this->FormViaFormMainModel->isEditBtnApi($argedt);
        // endif;

        //add for edit option disable for checksheet #vipin@19Dec2023
        if ($auditData->edit_option_disable == 1) :
            $is_edit_icon_new = "0";
        endif;

        //@kiran@23052025 - Edit option in Draft for submitted value (green marked)
        if($auditData->is_draft_save == 1){
            $is_edit_icon_new = "1";
        }

        //@kiran@27062025-389282 -Improvement - Audit QR Details with Display Conditional Question Visibility.
        if($arg->is_QRscan == 1){
            //Check any Question in form that have Display in QR scan flag enabled
            $checkDisplayInQRScan = $this->db
                ->select('fvf_main_field_id')
                ->from('form_via_form_main_fields')
                ->where('fvf_main_form_id', $auditData->fvf_main_form_id)
                ->where('is_displayIn_QR', 1)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->limit(1)
                ->get()
                ->row();
            if ($checkDisplayInQRScan) {
                $arg->is_form_displayQR_enabled = 1; // If any question is enabled for display in QR scan then set is_form_displayQR_enabled to 1
            }else{
                $arg->is_form_displayQR_enabled = 0;//Else set is_QRscan_display to 0
            }
        }
        //end@kiran

        //@kiran@03102025#ncassigntab_itc - Check Admin Edit & Approval form is submitted or not
        $this->load->model('v3/Form_ncassign_model');
        $isAdminEditAprFormAudited = $this->Form_ncassign_model->validateAdminEditApprovalForm($auditData->fvf_main_audit_id,$auditData->fvf_main_form_id);
        //end@kiran

        //@kiran@03062026#sectionwisescoredetail - Section-wise score using same logic as obtained score (Scoring + fvf_max_question_number)
        $showSectionwiseScoreDetail = !empty($auditData->is_sectionwise_score_detail);
        //end@kiran
        
        foreach ($sections as $section) {

            $return_array = $section;
            $question_answers = $this->getAuditedQuestions($section->fvf_main_audit_id, $section->fvf_section_id, $section->section_repeat_id, $arg);

            //@kiran@15072024 - Feature - Section Wise Highlight to be shown for NC Marked in Section - API 
            $ncCountPending = [];
            $ncCountClosed = [];
            //End

            //@kiran@03062026#sectionwisescoredetail
            $sectionScoreObtain = 0;
            $sectionScoreMax = 0;
            if (!$showSectionwiseScoreDetail) {
                $section->section_score_obtain = 0;
                $section->section_score_max = 0;
                $section->section_score_display = '';
            }
            //end@kiran

            foreach ($question_answers as $value) {

                //@kiran@03062026#sectionwisescoredetail - Capture raw numeric answer before display formatting (all answer types)
                $scoringAnswerRaw = null;
                if ($this->shouldIncludeInScoreTotal($value)) {
                    $scoringAnswerRaw = (float) $value->answer;
                }
                //end@kiran

                //@mitesh@23092025#ShowTaskDetailsInAuditDetail
                if($value->is_nc_marked){
                    $value->task_assigned_by = $this->User->getUserdataFromId($value->user_id);
                    $value->task_responsibility_name = $this->User->getUserdataFromId($value->task_responsibility_id);
                    //@kiran@19032026 - BUG - On activity screen in NC view details Responsibility column is not coming if multiple users are assigned
                    if(empty($value->task_responsibility_name)){
                        $workflow_user_names = $this->User->getUsernamesFromIds($value->workflow_userids);
                        $value->task_responsibility_name = $workflow_user_names ? (object)array("name"=>$workflow_user_names) : "";
                    }
                    //end@kiran
                }

                //@kiran@25092025#ShowTaskDetailsInAuditDetail - Show approval and NC closure data
                if($value->closureform_audit_id && $value->closureform_audit_id > 0){
                    //Closure form data
                    $closureAuditAns = $this->db->select('fvf_main_field_name,answer,answer_image,created_at')
                        ->from('form_via_form_main_audit_answers')
                        ->where('fvf_main_audit_id',$value->closureform_audit_id)
                        ->where('deleted_at','0000-00-00 00:00:00')
                        ->order_by('created_at','desc')
                        ->get()
                        ->result();
                    $data_closureaudit = [];
                    //@kiran@08102025#ncassigntab_itc - Show closure image in nc detail activity
                    if(!empty($closureAuditAns)){
                        foreach($closureAuditAns as $closureAns){
                            if ($closureAns->answer_image) :
                                $answer_image_ex = explode(',', $closureAns->answer_image);
                                $answer_multi = array();
                                foreach ($answer_image_ex as $multi_img) :
                                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $closureAns->created_at);
                                    if ($image_url_multi) :
                                        $answer_multi[] = $image_url_multi;
                                    endif;
                                endforeach;
                                $closureAns->answer_image = implode(',', $answer_multi);
                            endif;
                            $data_closureaudit[] = $closureAns;
                        }
                    }
                    //end@kiran#ncassigntab_itc
                    $value->nc_closuredata = !empty($data_closureaudit) ? $data_closureaudit : [];
                    //Approval Data
                    $ncApprovalData = $this->db->select('napr.id,napr.nc_approve_status,napr.nc_approver_id,napr.nc_approver_remark,napr.nc_approval_stage,napr.created_at as nc_approval_date,CONCAT(ur.firstname," ",ur.lastname) as nc_approvedby_name')
                        ->from('form_via_form_nc_approvers napr')
                        ->join('users ur','ur.user_id = nc_approver_id','LEFT')
                        ->where('fvf_main_ans_id', $value->fvf_main_ans_id)
                        ->order_by('id','desc')
                        ->get()
                        ->row();
                    $value->nc_approvaldata = $ncApprovalData ? $ncApprovalData : "";
                } else {
                    //@kiran@31102025#ncassigntab_itc - Managers and users should be aware of the remark for rejection of approved NCs
                    if($value->bot_engine == 'nc-reopen'){
                        //Approval Data
                        $ncApprovalData = $this->db->select('napr.id,napr.nc_approve_status,napr.nc_approver_id,napr.nc_approver_remark,napr.nc_approval_stage,napr.created_at as nc_approval_date,CONCAT(ur.firstname," ",ur.lastname) as nc_approvedby_name')
                            ->from('form_via_form_nc_approvers napr')
                            ->join('users ur','ur.user_id = nc_approver_id','LEFT')
                            ->where('fvf_main_ans_id', $value->fvf_main_ans_id)
                            ->order_by('id','desc')
                            ->get()
                            ->row();
                        $value->nc_approvaldata = $ncApprovalData ? $ncApprovalData : "";
                    }
                    //end
                }
                //end@kiran

                if ($value->answer_image) :
                    $answer_image_ex = explode(',', $value->answer_image);
                    $answer_multi = array();
                    foreach ($answer_image_ex as $multi_img) :
                        $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $auditData->created_at);
                        if ($image_url_multi) :
                            $answer_multi[] = $image_url_multi;
                        endif;
                    endforeach;
                    $value->answer_image = implode(',', $answer_multi);
                endif;
                //@mitesh@22102026 - Completion image is stored as a filename; activity detail expects a public URL
                $value->task_completion_image = $this->resolveTaskCompletionImageUrl($value->task_completion_image ?? '');
                if ($value->fvf_main_field_type == "MultipleImage" && $value->answer) :
                    $answer_ex = explode(',', $value->answer);
                    $answer_multi = array();
                    foreach ($answer_ex as $multi_img) :
                        $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $auditData->created_at);
                        if ($image_url_multi) :
                            $answer_multi[] = $image_url_multi;
                        endif;
                    endforeach;
                    $value->answer = implode(',', $answer_multi);
                endif;

                // @Nilesh@29062026##VoiceRecordingFileStoreToanswer
                $value->voice_recording_file_url = "";
                if ($value->voice_recording_file) {
                    $value->voice_recording_file_url = $this->ImageUpload->getAnswerImageUrl($value->voice_recording_file,$auditData->created_at);
                }   
                //end@Nilesh

                //@kiran@19022025#attachmentmultiselect - Attachment Type Multiselection
                if ($value->fvf_main_field_type == "Attachment" && $value->answer) :
                    $attach_ex = explode(',', $value->answer);
                    $attach_multi = array();
                    foreach ($attach_ex as $attach_img) :
                        $attach_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/".$attach_img;
                        $attach_url = file_exists($attach_path) ? site_url() . $attach_path : '';
                        if ($attach_url) :
                            $attach_multi[] = $attach_url;
                        endif;
                    endforeach;
                    $value->answer = implode(',', $attach_multi);
                endif;
                //end

                $value->is_edit_icon = $is_edit_icon_new?"1":"0";

                //@mitesh@15042026#QuestionLevelEdit
                if($value->question_level_edit == 1)
                {
                    $value->is_edit_icon = "1";
                }

                // add Bluetooth @kiran@29012024 //@kiran@16052025 - Improvement - Linked answer type answer edit enable
                //@kiran@03052024 - Edit icon auditor condition based on answers table user_id
                $edit_arr = array("Textbox", "Number", "Dropdown", "Checkbox", "Radio", "User", "Resource", "Date", "DateTime", "Scoring", "no_answer_type", "Time", "Bluetooth","MultipleImage", "Attachment","Linked");//@mitesh@17022025 - MultipleImage added in edit list //@kiran@19022025 - Edit enabled for Attachment //@kiran@18022026#allowmainauditorsecondaryedit
                if ($arg->user_id != $value->user_id && !$arg->is_supplier_report && !$allow_mainauditor_secondary_edit) :
                    $value->is_edit_icon = "0";
                endif;
                if (!in_array($value->fvf_main_field_type, $edit_arr)) :
                    $value->is_edit_icon = "0";
                endif;


                // if nc marked for number and radio type answer then disable edit #vipin@08feb2024
                // if ($value->is_nc_marked == '1' && in_array($value->fvf_main_field_type, array("Number", "Radio", "Dropdown"))) {
                //     $value->is_edit_icon = "0";
                // }

                //@kiran@07052025 - Remove edit icon on NC close //@kiran@28052025 - Improvement - Remove edit icon on NC raised questions
                if($value->is_nc_marked == '1'){
                    $value->is_edit_icon = "0";
                }
                //end

                /*Option-audit-data*/
                $edit_arr = ["Textbox", "Number", "Dropdown", "Checkbox", "Radio", "Date", "DateTime", "Image"];
                $option_audit_data = [];
                if ($value->fvf_main_field_type === 'Dropdown') {
                    $option_audit = $this->getOptionAuditApi($value->fvf_main_ans_id, $value->fvf_main_field_option_id);
                    foreach ($option_audit as $op_audit) {
                        $op_audit->is_edit_icon_hideqn = "0";
                        if ($op_audit->answer_type === 'Image' && $op_audit->fvf_main_op_quest_answer) {
                            $op_audit->fvf_main_op_quest_answer = $this->ImageUpload->getAnswerImageUrl($op_audit->fvf_main_op_quest_answer, $auditData->created_at);
                        }
                        if (in_array($op_audit->answer_type, $edit_arr, true) && $arg->user_id === $auditData->user_id) {
                            $op_audit->is_edit_icon_hideqn = $is_edit_icon_new ? "1" : "0";
                        }
                        //@mitesh@02072025#HiddenQuestionDrillDown - Get hidden drilldown answers
                        $nextLevelAnswers = $this->getNextLevelHiddenQuestionAnswers($op_audit->fvf_main_op_quest_audit_id);
                        
                        if($nextLevelAnswers)
                        {
                            $nextLevelAnsArray = [];
                            foreach ($nextLevelAnswers as $n_ans) {
                                if($n_ans->answer_type == "Image" && $n_ans->fvf_main_op_quest_answer)
                                {
                                    $n_ans->fvf_main_op_quest_answer = $this->ImageUpload->getAnswerImageUrl($n_ans->fvf_main_op_quest_answer, $n_ans->created_at);
                                }
                                $nextLevelAnsArray[] = $n_ans;
                            }

                            if($nextLevelAnsArray)
                            {
                                $op_audit->is_edit_icon_hideqn = "0";//@mitesh@02072025#HiddenQuestionDrillDown - Hide edit icon for next level question
                                $op_audit->next_level_question_data = $nextLevelAnsArray;
                            }
                        }
                        else
                        {
                            $haveOtherQuestionHasMoreOption = $this->db->query("SELECT count(*) as total_count FROM form_via_form_main_fields_opt_questions a WHERE a.rel_opt_question_id=".$op_audit->opt_question_id." AND a.deleted_at = '0000-00-00 00:00:00'")->row();
                            $otherOptionNextQuestionCount = $haveOtherQuestionHasMoreOption->total_count;
                            if($otherOptionNextQuestionCount > 0)
                            {
                                $op_audit->is_edit_icon_hideqn = "0";//@mitesh@02072025#HiddenQuestionDrillDown - Hide edit icon for next level question
                            }
                        }
                        $option_audit_data[] = $op_audit;
                    }
                }
                $value->option_audit = $option_audit_data;
                /*end*/

                if ($value->fvf_main_field_type == 'Scoring' && $value->scoring_max_range) :
                    $value->answer = $value->answer !== '' ? $value->answer . " / " . $value->scoring_max_range : ($value->is_na ? $value->is_na : '');
                endif;

                //Answer font highlight color
                $value->is_answer_color = '';
                if (is_numeric($value->answer)) :
                    $month_year = date('Y-m', strtotime('-1 month'));
                    $planned_value = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues", array("question_id" => $value->fvf_main_field_id, "monthyear" => $month_year), 'planned_value')[0]->planned_value ?? "";
                    if ($planned_value && $value->answer > $planned_value) :
                        $value->is_answer_color = "#F54819";
                    endif;
                endif;
                if ($value->fvf_main_field_type == 'Number' && $value->number_min_range !== '' && $value->number_max_range) :
                    $value->is_answer_color = ($value->answer < $value->number_min_range || $value->answer > $value->number_max_range) ? "#F54819" : $value->is_answer_color;
                endif;
                //EndAnswer font

                //@kiran@25012024-QrCode answer pass actual name based on id
                if ($value->fvf_main_field_type == 'QrCode' && $value->answer) :
                    if ($value->qrcode_type == 'resource') :
                        $locationName = $this->Sitefunction->fetchData("locations", array("location_id" => $value->answer), "location_name")[0]->location_name ?? "";
                        $value->answer = $locationName;
                    endif;
                    if ($value->qrcode_type == 'model') :
                        //@kiran@17082026 - 414189 - Requirement: For the Mould Scan QR question, the system should display the SAP Code along with the Mould Name in the Activity Tab
                        $modelNameData = $this->Sitefunction->fetchData("tbl_mould_planning", array("mould_id" => $value->answer), "mould_name,sap_code");
                        $modelName = $modelNameData[0]->mould_name ?? "";
                        $sapCode = $modelNameData[0]->sap_code ?? "";
                        $value->answer = $modelName;
                        if($sapCode){
                            $value->answer .= " (SAP Code : " . $sapCode . ")";
                        }
                        //end@kiran@17082026
                    endif;
                endif;
                //End

                $value->is_na = $value->is_na ?? '0';
                $value->answer = $value->is_na ? $value->is_na : $value->answer;

                //@mitesh@24022026#NotAuditedButton
                $value->is_not_audited = $value->is_not_audited ?? '';
                $value->answer = $value->is_not_audited ? $value->is_not_audited : $value->answer;

                // @Maulik @17Apr2024 add is_task_release_btn in audit detail api
                $value->is_task_release_btn = 0;
                if ($value->is_nc_hold) :
                    $value->is_task_release_btn = ($arg->user_id == $auditData->user_id) ? 1 : 0;
                endif;
                //@Maulik@24-06-2024 - add enable_attachment url
                $value->answer_attachment_fileurl = "";
                if ($value->answer_attachment) :
                    $value->answer_attachment_fileurl = $this->ImageUpload->getAnswerImageUrl($value->answer_attachment, $auditData->created_at);
                endif;
                // end@maulik
                // @Nilesh@30062026# voice recording url
                $value->voice_recording_file_url = "";
                if (!empty($value->voice_recording_file)) :
                    $value->voice_recording_file_url = $this->ImageUpload->getAnswerImageUrl($value->voice_recording_file, $auditData->created_at);
                endif;

                //@kiran@15072024 - Feature - Section Wise Highlight to be shown for NC Marked in Section - API
                if ($value->is_nc_marked):
                    $ncCountPending[] = 1;
                endif;
                if ($value->is_nc_marked && $value->task_status == 2):
                    $ncCountClosed[] = 1;
                endif;
                //End

                //@kiran@17102024#answerreferenceaudit - Feature - Hero Answer Audit Refrence for drill down answer type - API
                $value->reference_auditdata = null;
                if ($value->is_answer_reference_audit == 1 && $value->fvf_main_field_option_id) {
                    $checksheetData = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_forms', ['fvf_main_form_id' => $value->fvf_main_field_option_id, 'deleted_at' => '0000-00-00 00:00:00'], 'fvf_main_form_id,fvf_main_form_name,module_id,assigned_users,is_section_wise_audit,is_section_show');
                    if ($checksheetData) {
                        $assignedUsersEx = $checksheetData->assigned_users ? explode(',', $checksheetData->assigned_users) : [];
                        //Check form is assigned to login user
                        if ($assignedUsersEx && in_array($arg->user_id, $assignedUsersEx)) {
                            //Return section id in case of section wise audit enabled and is section show is disabled
                            $nextSectionId = null;
                            if ($checksheetData->is_section_wise_audit == 1 && !$checksheetData->is_section_show) {
                                $argSec = ['fvf_main_form_id' => $checksheetData->fvf_main_form_id, 'user_id' => $arg->user_id, 'fvf_main_audit_id' => $value->reference_audit_id];
                                $this->load->model('FormViaFormMainModel');
                                $nextSectionId = $this->FormViaFormMainModel->nextSectionIdApi($argSec)->fvf_section_id ?? '';
                            }
                            //End
                            $reference_audit_status = 0; //Pending
                            if ($value->reference_audit_id) {
                                //Check is audit completed
                                $refAuditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits", ['fvf_main_audit_id' => $value->reference_audit_id, "deleted_at" => "0000-00-00 00:00:00"], 'is_draft_save');
                                if($refAuditData){
                                    $reference_audit_status = $refAuditData && $refAuditData->is_draft_save == 0 ? 2 : 1;
                                    //In case of audit is saved in draft then consider audit as section-wise audit
                                    if ($reference_audit_status == 1) {
                                        $checksheetData->is_section_wise_audit = '1';
                                        $checksheetData->is_section_show = '1';
                                    }
                                }else{
                                    //@kiran@03022026 - If reference audit is not found then set reference audit status to pending and remove reference audit id
                                    $reference_audit_status = 0;
                                    $value->reference_audit_id = '';
                                }
                            }
                            $reference_auditdata = (object)[
                                'fvf_main_form_id' => $checksheetData->fvf_main_form_id,
                                'is_section_wise_audit' => $checksheetData->is_section_wise_audit,
                                'is_section_show' => $checksheetData->is_section_show,
                                'fvf_main_audit_id' => $value->reference_audit_id ?? '',
                                'reference_answer_id' => $value->fvf_main_ans_id,
                                'module_id' => $checksheetData->module_id,
                                'reference_audit_status' => $reference_audit_status,
                                'fvf_section_id' => $nextSectionId ?? '',
                                'answer_button_name' => 'Click here'
                            ];
                            $value->reference_auditdata = $reference_auditdata;
                        } else {
                            $value->is_answer_reference_audit = '0'; // Not allowed to perform submission
                        }
                    }
                }
                //end

                //@kiran@06022025 - Formula-based questions are showing too many extra values after the decimal. Please refer to screenshots.
                // Format formula-based answers: show as integer if no decimals, else show up to 2 decimals.
                // User-entered Number answers stay exactly as stored.
                if ($this->isUserEnteredNumberAnswer($value)) {
                    $value->answer = $this->trimTrailingDecimalZeros($value->answer);
                } elseif ($this->isFormulaNumberAnswer($value) && is_numeric($value->answer)) {
                    $value->answer = $this->cleanFormulaDecimal($value->answer);
                } elseif (is_numeric($value->answer)) { //@mitesh@16072025 - To show number as decimal if 10.00 then 10, if 10.223 then 10.22
                    $floatVal = (float)$value->answer;
                    $intVal = (int)$floatVal;
                    $value->answer = ($floatVal == $intVal) ? (string)$intVal : number_format($floatVal, 2, '.', '');
                }

                //@kiran@16092025#isrepeatquestion - Feature - Repeat question feature to added - Admin & API //IF audit is in Draft audit and login user assigned to form then show repeat qn button //@kiran@19092025 - IF login user deparment is admin then allow add repeat qn button in detail screen
                $value->is_repeat_question_btn = 0;
                $value->last_question_repeat_id = "0";
                $formAssignedUsersEx = $auditData->assigned_users ? explode(',', $auditData->assigned_users) : [];
                if($value->is_repeat_question == 1 && in_array($arg->user_id,$formAssignedUsersEx) && ($auditData->is_draft_save == 1 || $arg->department == 'Admin')){
                    $value->is_repeat_question_btn = 1;
                    $value->repeat_question_label = $value->repeat_question_label ? $value->repeat_question_label : 'Repeat Question'; 
                    $latestQnRepeatData = $this->db->select_max('question_repeat_id')
                        ->from('form_via_form_main_audit_answers')
                        ->where('fvf_main_audit_id', $arg->fvf_main_audit_id)
                        ->where('fvf_main_field_id', $value->fvf_main_field_id)
                        ->where('deleted_at', '0000-00-00 00:00:00')
                        ->get()
                        ->row();
                    if ($latestQnRepeatData && $latestQnRepeatData->question_repeat_id !== '') {
                        $value->last_question_repeat_id = (string)($latestQnRepeatData->question_repeat_id + 1);
                        $value->is_repeat_question_btn = $value->question_repeat_id == $latestQnRepeatData->question_repeat_id ? 1 : 0; //@kiran@19092025 - Show repeat question button in detail only for last repeated question
                    }
                    
                    //@kiran@03102025#ncassigntab_itc- If Admin edit & approval form is audited then not allow to add repeat question //isAdminEditAprFormAudited = ITC based form identified based on global tag
                    $value->is_repeat_question_btn = $value->is_repeat_question_btn == 1 && $isAdminEditAprFormAudited == false ? 1 : 0;
                    //end@kiran
                }
                //@mitesh@15062026#MultiUserSecondaryForm - Show who submitted each answer in secondary form audit detail when another user answered
                $value->answer_submitted_by_name = "";
                if ($value->is_repeat_question == 1) {
                    $answerAuditor = $this->User->getUserdataFromId($value->user_id);
                    $value->answer_submitted_by_name = $answerAuditor->name ? $answerAuditor->name : "";
                } elseif (
                    (
                        !empty($value->linked_mainaudit_id)
                        || !empty($auditData->linked_mainaudit_id)
                    )
                    && !empty($value->user_id)
                    && (int) $value->user_id !== (int) $arg->user_id
                ) {
                    $answerAuditor = $this->User->getUserdataFromId($value->user_id);
                    $value->answer_submitted_by_name = $answerAuditor->name ? $answerAuditor->name : "";
                }
                //end@mitesh@15062026
                
                //@kiran@03062026#sectionwisescoredetail - Sum section score using same logic as obtained score
                if ($showSectionwiseScoreDetail && $scoringAnswerRaw !== null) {
                    $sectionScoreObtain += $scoringAnswerRaw;
                    $sectionScoreMax += $this->getScoreMaxValueForAnswer($value);
                }
                //end@kiran

                $return_array->question_answers[] = $value;
            }

            //@kiran@03062026#sectionwisescoredetail
            if ($showSectionwiseScoreDetail) {
                $section->section_score_obtain = $sectionScoreObtain;
                $section->section_score_max = $sectionScoreMax;
                $section->section_score_display = $this->formatSectionScoreDisplay($sectionScoreObtain, $sectionScoreMax);
            }
            //end@kiran

            //@kiran@15072024 - Feature - Section Wise Highlight to be shown for NC Marked in Section - API //2 : Closed , 1 : Pending , 0 : NO NC
            $section->section_nc_status = (!empty($ncCountClosed) && count($ncCountClosed) == count($ncCountPending)) ? 2 : (!empty($ncCountPending) ? 1 : 0);
            //End

            //@kiran@26052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API
            $section->allow_add_repeat_section = "0";
            $section->last_section_repeat_id = "0";

            // log_message('error','arg->screen_name = '.$arg->screen_name);
            // log_message('error','auditData->is_secondary = '.$auditData->is_secondary);
            // log_message('error','section->section_auditor_id = '.$section->section_auditor_id);
            // log_message('error','auditData->enable_edit_auditing = '.$auditData->enable_edit_auditing);
            
            //@mitesh@24042026#SecondaryFormRepeatSection-ForAuditedSection - Added $arg->screen_name == 'audit_detail' in OR condition
            if((($arg->screen_name == 'task_to_me_secondary' && $auditData->is_secondary == 1) || $arg->screen_name == 'audit_detail') && $section->section_auditor_id == $arg->user_id && $auditData->enable_edit_auditing == 1){
                $section->allow_add_repeat_section = "1";
                //Find Latest Section repeat ID
                $latestRepeatData = $this->db->select_max('section_repeat_id')
                    ->from('form_via_form_main_audit_answers')
                    ->where('fvf_main_audit_id', $arg->fvf_main_audit_id)
                    ->where('fvf_section_id', $section->fvf_section_id)
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->get()
                    ->row();
                if ($latestRepeatData && $latestRepeatData->section_repeat_id !== '') {
                    $section->last_section_repeat_id = (string)($latestRepeatData->section_repeat_id + 1);
                }
                //end
            }
            //end

            //@mitesh@06072026#sub_section - Default nested keys on every section row (mobile-safe additive fields)
            $return_array->parent_section_id = !empty($section->parent_section_id) ? (string) $section->parent_section_id : '';
            $return_array->is_sub_section = !empty($section->is_sub_section) ? (int) $section->is_sub_section : 0;
            $return_array->has_sub_section = 0;
            $return_array->sub_sections = [];

            $detailData[] = $return_array;
        }

        //@mitesh@06072026#sub_section - Web activity detail: nest sub-section rows under main section when group_sub_sections=1 (mobile omits param → flat audit_detail unchanged)
        $isSubSectionGrouped = 0;
        if (!empty($arg->group_sub_sections)) {
            $detailData = $this->groupAuditDetailSubSections($detailData, $auditData->fvf_main_form_id);
            $isSubSectionGrouped = 1;
        }

        //@kiran@07102025#ncassigntab_itc - Show Total score in audit detail screen //@kiran@11062026#activitylistingscore - Same source as activity listing
        $scoreSummary = $this->getAuditTotalScoreSummary($auditData->fvf_main_audit_id, $auditData->fvf_main_form_id);
        $auditData->total_score_obtain = $scoreSummary['total_score_obtain'];
        $auditData->total_score_max = $scoreSummary['total_score_max'];
        //end@kiran

        $infra_object = $this->auditDetailJson($auditData);
        // echo '<pre>';print_r($infra_object); echo '</pre>';exit;
        if ($auditData->auditor_signature) {
            $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/auditor_signature/" . $auditData->auditor_signature;
            $auditor_signature = file_exists($image_url) ?  site_url() . $image_url : "";
        }

        $auditQRcode = $this->Form_audit_model->getAuditQRcode($auditData->fvf_main_audit_id);

        //Approval-Detail
        $approve_status_name = $this->getApproveStatusName($auditData->approve_status);
        if (!$auditData->area_id && !$auditData->approver_users && $auditData->approval_type != 3) :
            $approve_status_name = ""; //@kiran@090124-No approval flow
        endif;

        //@kiran@02092026 - 416258 - Approval status showing as pending even there is not any approval type
        if(!$auditData->approve_status && !$auditData->approval_type){
            $approve_status_name = "";
        }
        //end@kiran@02092026

        if ($auditData->approver_id) :
            $approved_by_name = $this->Sitefunction->fetchData('users', array('user_id' => $auditData->approver_id), 'CONCAT(firstname," ",lastname) as name')[0]->name ?? "";
        endif;
        $approval_data = (object)array('approved_by_name' => $approved_by_name ?? '', 'approve_status' => $auditData->approve_status, 'approve_status_name' => $approve_status_name, 'approver_remark' => $auditData->approver_remark);
        //@kiran@06032024#sequenceapproval- Icon to show approval history
        $approval_data->is_approval_history = 0;
        if ($auditData->approval_type == 3) : //Hide this bcz already displayed in icon of history
            $approval_data->approved_by_name = "";
            $approval_data->approver_remark = "";
            $checkHistory = $this->Sitefunction->fetchData("form_via_form_main_audit_approvers", ["audit_id" => $auditData->fvf_main_audit_id])[0] ?? false;
            $approval_data->is_approval_history = $checkHistory ? 1 : 0;
        endif;
        //End

        //@kiran@10102024 - Change infra_object response for IOS only from object to array-object
        $headers = $this->input->request_headers();
        $platform_type = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm
        $api_version = getHeaderDataByName("api_version");//@kiran@29012026#headernamechangephpfpm
        if (isset($platform_type) && $platform_type == 3 && $api_version >= 8) {
            $infraobjectNew = [];
            foreach ($infra_object as $keyob => $infraob) {
                $infraobjectNew[] = (object)array("{$keyob}" => $infraob);
            }
            $infra_object = $infraobjectNew;
        }
        //end

        //@mitesh@09062026#RepeatSectionIssue - Added linked_mainaudit_id and is_secondary in other_data for correct repeat-section redirect URL on audit detail screen
        $other_data = array("infra_object" => $infra_object, "auditor_signature" => $auditor_signature ?? '', "auditQRcode" => $auditQRcode, "approval_data" => $approval_data, "fvf_main_form_id" => $auditData->fvf_main_form_id, "fvf_main_form_name" => $auditData->fvf_main_form_name,"is_audit_question_flag_count" => $auditData->is_audit_question_flag_count, "module_id" => $auditData->module_id, "fvf_main_audit_id" => $auditData->fvf_main_audit_id, "linked_mainaudit_id" => $auditData->linked_mainaudit_id, "is_secondary" => $auditData->is_secondary, "is_allow_share_report" => $auditData->is_allow_share_report, "audit_created_at" => $auditData->created_at, "is_sectionwise_score_detail" => $auditData->is_sectionwise_score_detail ?? 0, "is_sub_section_grouped" => $isSubSectionGrouped); // @maulik@27012025 ## is_allow_share_report //@kiran@03062026#sectionwisescoredetail //@mitesh@06072026#sub_section

        return ['audit_detail' => $detailData, 'other_data' => $other_data];
    }

    //@mitesh@06072026#sub_section - Nest audited sub-section rows under their main section for activity detail (used when group_sub_sections=1)
    public function groupAuditDetailSubSections(array $detailData, $form_id)
    {
        if (empty($detailData)) {
            return $detailData;
        }

        $sectionIndexByKey = [];
        foreach ($detailData as $idx => $section) {
            $section->sub_sections = $section->sub_sections ?? [];
            $section->has_sub_section = (int) ($section->has_sub_section ?? 0);
            $section->is_sub_section = (int) ($section->is_sub_section ?? 0);
            $section->parent_section_id = !empty($section->parent_section_id) ? (string) $section->parent_section_id : '';
            $sectionIndexByKey[$this->auditDetailSectionKey($section)] = $idx;
        }

        $childrenByParentRepeat = [];
        $nestedChildKeys = [];

        foreach ($detailData as $section) {
            $parentId = (int) ($section->parent_section_id ?? 0);
            if ($parentId <= 0) {
                continue;
            }
            $parentRepeatKey = $parentId . '_' . (string) ($section->section_repeat_id ?? '');
            $childrenByParentRepeat[$parentRepeatKey][] = $section;
            $nestedChildKeys[$this->auditDetailSectionKey($section)] = true;
        }

        if (empty($childrenByParentRepeat)) {
            return $detailData;
        }

        foreach ($childrenByParentRepeat as $parentRepeatKey => $children) {
            $parentParts = explode('_', $parentRepeatKey, 2);
            $parentId = (int) ($parentParts[0] ?? 0);
            if ($parentId <= 0) {
                continue;
            }

            $parentSection = null;
            if (isset($sectionIndexByKey[$parentRepeatKey])) {
                $parentSection = $detailData[$sectionIndexByKey[$parentRepeatKey]];
            } else {
                $parentRow = $this->db
                    ->select('fvf_section_id, fvf_section_name, is_repeat_section, is_repeat_label, order_sequence')
                    ->from('form_via_form_main_sections')
                    ->where([
                        'fvf_section_id' => $parentId,
                        'fvf_main_form_id' => (int) $form_id,
                        'deleted_at' => '0000-00-00 00:00:00',
                    ])
                    ->limit(1)
                    ->get()
                    ->row();
                if (!$parentRow) {
                    continue;
                }
                $firstChild = $children[0];
                $parentSection = (object) [
                    'fvf_section_id' => $parentRow->fvf_section_id,
                    'fvf_section_name' => $parentRow->fvf_section_name,
                    'fvf_main_audit_id' => $firstChild->fvf_main_audit_id,
                    'section_repeat_id' => $firstChild->section_repeat_id,
                    'is_repeat_section' => $parentRow->is_repeat_section,
                    'is_repeat_label' => $parentRow->is_repeat_label,
                    'section_auditor_id' => $firstChild->section_auditor_id ?? null,
                    'linked_mainaudit_id' => $firstChild->linked_mainaudit_id ?? null,
                    'order_sequence' => $parentRow->order_sequence,
                    'parent_section_id' => '',
                    'is_sub_section' => 0,
                    'has_sub_section' => 1,
                    'sub_sections' => [],
                    'question_answers' => [],
                    'section_nc_status' => 0,
                    'allow_add_repeat_section' => '0',
                    'last_section_repeat_id' => '0',
                ];
                $detailData[] = $parentSection;
                $sectionIndexByKey[$parentRepeatKey] = count($detailData) - 1;
                $parentSection = $detailData[$sectionIndexByKey[$parentRepeatKey]];
            }

            $parentSection->has_sub_section = 1;
            $parentSection->sub_sections = $children;

            $ncPending = 0;
            $ncClosed = 0;
            $scoreObtain = 0;
            $scoreMax = 0;
            $hasScore = false;
            foreach ($children as $child) {
                if (!empty($child->section_nc_status)) {
                    if ((int) $child->section_nc_status === 2) {
                        $ncClosed++;
                    } else {
                        $ncPending++;
                    }
                }
                if (isset($child->section_score_obtain, $child->section_score_max)) {
                    $hasScore = true;
                    $scoreObtain += (float) $child->section_score_obtain;
                    $scoreMax += (float) $child->section_score_max;
                }
            }
            if ($ncPending > 0) {
                $parentSection->section_nc_status = 1;
            } elseif ($ncClosed > 0 && $ncClosed === count($children)) {
                $parentSection->section_nc_status = 2;
            }
            if ($hasScore) {
                $parentSection->section_score_obtain = $scoreObtain;
                $parentSection->section_score_max = $scoreMax;
                $parentSection->section_score_display = $this->formatSectionScoreDisplay($scoreObtain, $scoreMax);
            }
        }

        $grouped = [];
        foreach ($detailData as $section) {
            if (!empty($nestedChildKeys[$this->auditDetailSectionKey($section)])) {
                continue;
            }
            $grouped[] = $section;
        }

        usort($grouped, function ($a, $b) {
            $orderA = isset($a->order_sequence) && (int) $a->order_sequence > 0 ? (int) $a->order_sequence : (int) $a->fvf_section_id;
            $orderB = isset($b->order_sequence) && (int) $b->order_sequence > 0 ? (int) $b->order_sequence : (int) $b->fvf_section_id;
            return $orderA <=> $orderB;
        });

        return array_values($grouped);
    }

    //@mitesh@06072026#sub_sectionActivityDetail - Unique key per section row including section_repeat_id for grouping nested sub-sections
    private function auditDetailSectionKey($section)
    {
        return (int) $section->fvf_section_id . '_' . (string) ($section->section_repeat_id ?? '');
    }

    //@kiran@11062026#activitylistingscore - Same iteration path as activity detail (sections + questions per repeat)
    /**
     * Card scores for one activity page. Same inclusion rules as getAuditTotalScoreSummary.
     */
    public function getAuditListScoreSummaries($audits)
    {
        $ids = array();
        if (!is_array($audits)) {
            return array();
        }
        foreach ($audits as $audit) {
            if (!is_object($audit) || (int) $audit->is_total_score !== 1) {
                continue;
            }
            $ids[] = (int) $audit->fvf_main_audit_id;
        }
        return $this->getAuditTotalScoreSummaryForAudits($ids);
    }

    public function getAuditTotalScoreSummaryForAudits(array $auditIds)
    {
        $idList = $this->auditWorkflowIdList($auditIds);
        if ($idList === '') {
            return array();
        }
        $summaries = array();
        foreach (explode(',', $idList) as $auditId) {
            $summaries[(int) $auditId] = array('total_score_obtain' => 0, 'total_score_max' => 0);
        }

        $rows = $this->db->query(
            "SELECT a.fvf_main_audit_id, a.answer, a.is_na, a.is_not_audited, a.fvf_main_field_type,
                qn.scoring_max_range, qn.fvf_max_question_number
            FROM form_via_form_main_audit_answers a
            INNER JOIN form_via_form_main_audits au ON au.fvf_main_audit_id = a.fvf_main_audit_id
            INNER JOIN form_via_form_main_sections fs
                ON fs.fvf_section_id = a.fvf_section_id
                AND fs.fvf_main_form_id = au.fvf_main_form_id
            INNER JOIN form_via_form_main_fields qn
                ON qn.fvf_main_field_id = a.fvf_main_field_id
                AND qn.fvf_section_id = fs.fvf_section_id
            WHERE a.fvf_main_audit_id IN ({$idList})
            AND a.deleted_at = '0000-00-00 00:00:00'
            AND fs.is_hide_section = 0
            AND (qn.is_hide_question = 0 OR qn.is_hide_question IS NULL)"
        )->result();

        foreach ($rows as $row) {
            if (!$this->shouldIncludeInScoreTotal($row)) {
                continue;
            }
            $auditId = (int) $row->fvf_main_audit_id;
            $summaries[$auditId]['total_score_obtain'] += $row->answer;
            $summaries[$auditId]['total_score_max'] += $this->getScoreMaxValueForAnswer($row);
        }
        return $summaries;
    }

    public function getAuditTotalScoreSummary($fvf_main_audit_id, $fvf_main_form_id = null)
    {
        $totalScoreObtain = [];
        $totalScoreMax = [];

        if (!$fvf_main_form_id) {
            $auditRow = $this->db->select('fvf_main_form_id')
                ->from('form_via_form_main_audits')
                ->where('fvf_main_audit_id', $fvf_main_audit_id)
                ->limit(1)
                ->get()
                ->row();
            $fvf_main_form_id = $auditRow->fvf_main_form_id ?? null;
        }

        if (!$fvf_main_form_id) {
            return ['total_score_obtain' => 0, 'total_score_max' => 0];
        }

        $sections = $this->getAuditedSections($fvf_main_audit_id, $fvf_main_form_id);
        if (!$sections) {
            return ['total_score_obtain' => 0, 'total_score_max' => 0];
        }

        $arg = (object) ['fvf_main_ans_id' => null];
        foreach ($sections as $section) {
            $question_answers = $this->getAuditedQuestions(
                $section->fvf_main_audit_id,
                $section->fvf_section_id,
                $section->section_repeat_id,
                $arg
            );
            if (!$question_answers) {
                continue;
            }
            foreach ($question_answers as $value) {
                if ($this->shouldIncludeInScoreTotal($value)) {
                    $totalScoreMax[] = $this->getScoreMaxValueForAnswer($value);
                    $totalScoreObtain[] = $value->answer;
                }
            }
        }

        return [
            'total_score_obtain' => is_array($totalScoreObtain) && count($totalScoreObtain) > 0 ? array_sum($totalScoreObtain) : 0,
            'total_score_max' => is_array($totalScoreMax) && count($totalScoreMax) > 0 ? array_sum($totalScoreMax) : 0,
        ];
    }
    //end@kiran

    //@kiran@03062026#sectionwisescoredetail
    public function getSectionScoringSummary($fvf_main_audit_id, $fvf_section_id, $is_sectionwise_score_detail = 1)
    {
        if (empty($is_sectionwise_score_detail)) {
            return [
                'section_score_obtain' => 0,
                'section_score_max' => 0,
                'section_score_display' => '',
            ];
        }

        $sectionScoreObtain = 0;
        $sectionScoreMax = 0;
        $this->db->select('a.answer, a.is_na, a.is_not_audited, a.fvf_main_field_type, qn.scoring_max_range, qn.fvf_max_question_number')
            ->from('form_via_form_main_audit_answers a')
            ->join('form_via_form_main_fields qn', 'qn.fvf_main_field_id = a.fvf_main_field_id')
            ->where('a.fvf_main_audit_id', $fvf_main_audit_id)
            ->where('a.fvf_section_id', $fvf_section_id)
            ->where('a.deleted_at', '0000-00-00 00:00:00');
        $answers = $this->db->get()->result();
        foreach ($answers as $row) {
            if ($this->shouldIncludeInScoreTotal($row)) {
                $sectionScoreObtain += (float) $row->answer;
                $sectionScoreMax += $this->getScoreMaxValueForAnswer($row);
            }
        }
        return [
            'section_score_obtain' => $sectionScoreObtain,
            'section_score_max' => $sectionScoreMax,
            'section_score_display' => $this->formatSectionScoreDisplay($sectionScoreObtain, $sectionScoreMax),
        ];
    }

    private function trimTrailingDecimalZeros($answer)
    {
        $answer = trim((string) $answer);
        if (!preg_match('/^[+-]?\d+\.\d+$/', $answer)) {
            return $answer;
        }
        $trimmed = preg_replace('/(\.\d*?)0+$/', '$1', $answer);
        if ($trimmed === null) {
            return $answer;
        }
        return rtrim($trimmed, '.');
    }

    private function cleanFormulaDecimal($answer)
    {
        $answer = trim((string) $answer);
        if (!is_numeric($answer)) {
            return $answer;
        }
        $text = number_format(round((float) $answer, 12), 12, '.', '');
        return $this->trimTrailingDecimalZeros($text);
    }

    private function isFormulaNumberAnswer($value)
    {
        if (!isset($value->fvf_main_field_type) || $value->fvf_main_field_type !== 'Number') {
            return false;
        }
        $formula = isset($value->esg_answer_formula) ? trim((string) $value->esg_answer_formula) : '';
        return $formula !== '';
    }

    private function isUserEnteredNumberAnswer($value)
    {
        if (!isset($value->fvf_main_field_type) || $value->fvf_main_field_type !== 'Number') {
            return false;
        }
        $formula = isset($value->esg_answer_formula) ? trim((string) $value->esg_answer_formula) : '';
        return $formula === '';
    }

    private function shouldIncludeInScoreTotal($value)
    {
        if (!empty($value->is_na) || !empty($value->is_not_audited)) {
            return false;
        }
        if ($value->answer === '' || $value->answer === null || !is_numeric($value->answer)) {
            return false;
        }
        if ($value->fvf_main_field_type == 'Scoring') {
            return true;
        }
        return $value->fvf_max_question_number !== '' && $value->fvf_max_question_number !== null
            && is_numeric($value->fvf_max_question_number) && (float) $value->fvf_max_question_number > 0;
    }

    private function getScoreMaxValueForAnswer($value)
    {
        if ($value->fvf_main_field_type == 'Scoring') {
            return is_numeric($value->scoring_max_range) ? (float) $value->scoring_max_range : 0;
        }
        return is_numeric($value->fvf_max_question_number) ? (float) $value->fvf_max_question_number : 0;
    }

    private function formatSectionScoreDisplay($obtained, $max)
    {
        if ($max <= 0) {
            return '';
        }
        $obtainedDisplay = strpos((string) $obtained, '.') !== false ? rtrim(rtrim(number_format($obtained, 2, '.', ''), '0'), '.') : $obtained;
        $maxDisplay = strpos((string) $max, '.') !== false ? rtrim(rtrim(number_format($max, 2, '.', ''), '0'), '.') : $max;
        return $obtainedDisplay . ' out of ' . $maxDisplay;
    }
    //end@kiran

    private function resolveTaskCompletionImageUrl($fileName)
    {
        $fileName = trim((string) $fileName);
        if ($fileName === '' || strpos($fileName, '://') !== false) {
            return $fileName;
        }
        $imagePath = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/task_images/' . $fileName;
        return file_exists($imagePath) ? site_url() . $imagePath : '';
    }

    public function getOptionAuditApi($fvf_main_ans_id, $option_id = null)
    {
        $this->db->select("fvf_main_op_quest_audit_id, answer_type, fvf_main_op_quest_answer, opt_question_name, fvf_main_op_quest_answer_remark as answer_remark, is_value, created_at,opt_question_id"); //@mitesh@02072025#HiddenQuestionDrillDown - opt_question_id column added for select,@mitesh@24072025#NextLevelHiddenQuestionRemark - Added answer_remark column for option audit
        $this->db->where("fvf_main_ans_id", $fvf_main_ans_id);
        // Conditional WHERE clause based on $option_id
        if ($option_id) {
            $this->db->where("opt_question_id IN (SELECT opt_question_id FROM form_via_form_main_fields_opt_questions WHERE option_id = " . $option_id . ")");
        }
        $res = $this->db->get("form_via_form_main_opt_quest_audits");
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }
    function getAuditedSections($audit_id, $form_id, $fvf_section_id = null , $fvf_main_ans_id = null)
    {
        //@mitesh@27042026#linked_mainaudit_id_repeat_section_bug - added linked_mainaudit_id column
        //@mitesh@06072026#sub_section - parent_section_id / is_sub_section for activity audit-detail grouping (additive; flat list unchanged unless group_sub_sections=1)
        $this->db->select('fs.fvf_section_id, fs.fvf_section_name,a.fvf_main_audit_id,a.section_repeat_id,fs.is_repeat_section,a.user_id as section_auditor_id,fs.is_repeat_label,a.section_repeat_id,a.linked_mainaudit_id,fs.parent_section_id,fs.is_sub_section,fs.order_sequence');
        $this->db->from('form_via_form_main_audit_answers a');
        $this->db->join('form_via_form_main_sections fs', 'fs.fvf_section_id = a.fvf_section_id');
        $this->db->where([
            'a.fvf_main_audit_id' => $audit_id,
            'fs.fvf_main_form_id' => $form_id,
            'a.deleted_at' => '0000-00-00 00:00:00',
            'fs.is_hide_section' => 0,
        ]);
        if ($fvf_section_id) :
            //@mitesh@07072026#sub_sectionActivityDetail - Main section filter must include child sub-section answer rows (answers live on sub-section ids)
            $this->db->group_start();
            $this->db->where('fs.fvf_section_id', (int) $fvf_section_id);
            $this->db->or_where('fs.parent_section_id', (int) $fvf_section_id);
            $this->db->group_end();
        endif;
        //@kiran@29092025#specificanswerdetail
        if($fvf_main_ans_id){
            $this->db->where("a.fvf_main_ans_id", $fvf_main_ans_id);
        }
        //end
        $this->db->group_by('fs.fvf_section_id');

        //@kiran@04062024#repeatsectiondetail - Bug - Repeat section showing data in single section
        //$this->db->group_by('a.section_repeat_id');
        //@kiran@07102025 - Bug - While Submission, showing double/repeated sections Dabur dfos.co
        $this->db->group_by('IFNULL(a.section_repeat_id, 0)');
        //end@kiran

        $this->db->order_by('fs.order_sequence', 'asc');
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    function getAuditedQuestions($audit_id, $section_id, $section_repeat_id = null, $arg = null)
    {
        //@kiran@17102024#answerreferenceaudit - Two column added in select is_answer_reference_audit,reference_audit_id
        //@mitesh@24022026#NotAuditedButton- a.is_not_audited added in select
        //@mitesh@15042026#QuestionLevelEdit- qn.question_level_edit" added in select
        // @Nilesh@29052026##-a.is_rnc,qn.is_na as question_is_na,qn.is_rnc as question_is_rnc,qn.fvf_main_field_na_name,qn.fvf_main_field_rnc_name, added to get question level NA and RNC details in audit detail API
        $this->db->select("a.fvf_main_ans_id,a.fvf_main_field_id,a.fvf_main_field_name,a.fvf_main_field_type,a.answer,a.answer_image,a.answer_remark,a.answer_number_value,a.is_value,a.is_nc_marked,a.is_na,a.is_rnc,qn.is_na as question_is_na,qn.is_rnc as question_is_rnc,qn.fvf_main_field_na_name,qn.fvf_main_field_rnc_name,qn.scoring_max_range,qn.number_min_range,qn.number_max_range,a.fvf_main_field_option_id,qn.qrcode_type,a.is_nc_hold,a.user_id,a.linked_mainaudit_id,a.task_status,a.answer_attachment,qn.is_displayIn_QR,qn.is_answer_reference_audit,a.reference_audit_id,qn.number_value_label,qn.answer_remark_label,qn.repeat_question_label,qn.is_repeat_question,a.question_repeat_id,a.task_remark,CASE WHEN a.is_remark_checked = 3 THEN 'Rejected' WHEN a.task_status = 2 THEN 'Completed' ELSE 'Pending' END task_status_name,a.task_responsibility_id,a.task_target_date,a.task_completion_date,a.task_completion_image,a.closureform_audit_id,qn.fvf_max_question_number,a.bot_engine,a.is_not_audited,a.workflow_userids,qn.question_level_edit,a.voice_recording_file,qn.attachment_label,qn.enable_attachment,qn.esg_answer_formula"); //@Mitesh02052025#feature_question_remark - qn.number_value_label Two param added to get dynamic label value //@kiran@03072025#feature_answer_remark_label //@mitesh@15062026#MultiUserSecondaryForm - a.linked_mainaudit_id added to identify secondary form answers for answered-by display //@Nilesh@31072026#DynamicRenamingAttachmentLabel - qn.attachment_label,qn.enable_attachment
        //@mitesh@23092025#ShowTaskDetailsInAuditDetail - added task related fields to the above string //@kiran@25092025#ShowTaskDetailsInAuditDetail
        $this->db->from('form_via_form_main_audit_answers a');
        $this->db->join('form_via_form_main_fields qn', 'qn.fvf_main_field_id = a.fvf_main_field_id');
        $this->db->where([
            'a.fvf_main_audit_id' => $audit_id,
            'qn.fvf_section_id' => $section_id,
            'a.deleted_at' => '0000-00-00 00:00:00'
            //'qn.is_hide_question' => 0,
        ]);

        //@kiran@29092025#specificanswerdetail
        if($arg->fvf_main_ans_id){
            $this->db->where("a.fvf_main_ans_id", $arg->fvf_main_ans_id);
        }
        //end

        //@kiran@23032024 - Activity detail answer object blank //@kiran@27062025-389282 - Improvement - Audit QR Details with Display Conditional Question Visibility.
        $this->db->where("(qn.is_hide_question = 0 OR qn.is_hide_question IS NULL)");
        if ($arg && isset($arg->is_QRscan) && $arg->is_QRscan == 1 && $arg->is_form_displayQR_enabled == 1) {
            $this->db->where("(qn.is_displayIn_QR = 1)");
        }
        //@kiran@04062024#repeatsectiondetail - Bug - Repeat section showing data in single section
        $this->db->where('a.section_repeat_id', $section_repeat_id);

        $this->db->order_by('qn.order_sequence', 'asc');
        $this->db->order_by('a.fvf_main_field_id', 'asc'); //@kiran@24092025 - 385905 - added to resolve sequence issue for repeated question
        
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    function getApproveStatusName($approve_status)
    {
        return $approve_status == 1 ? 'Approved' : ($approve_status == 2 ? 'Rejected' : 'Pending');
    }
    function getInfraDataNew($arg)
    {

        $result = (object) [
            "sku_name" => "",
            "site_name" => "",
            "plant_name" => "",
            "area_name" => "",
            "line_name" => "",
            "resource_name" => "",
            "subresource_name" => ""
        ];

        if ($arg['sku_id']) {
            $res_sku = $this->db->query("SELECT material_type as sku_name FROM material_types WHERE materialtype_id = {$arg['sku_id']} LIMIT 1");
            if ($res_sku->num_rows() > 0) {
                $result->sku_name = $res_sku->row()->sku_name;
            }
        }

        if ($arg['site_id']) {
            $res_site = $this->db->query("SELECT site_name as site_name FROM sites WHERE site_id = {$arg['site_id']} LIMIT 1");
            if ($res_site->num_rows() > 0) {
                $result->site_name = $res_site->row()->site_name;
            }
        }

        if ($arg['plant_id']) {
            $res_plant = $this->db->query("SELECT plant_name FROM plants WHERE plant_id = {$arg['plant_id']} LIMIT 1");
            if ($res_plant->num_rows() > 0) {
                $result->plant_name = $res_plant->row()->plant_name;
            }
        }

        if ($arg['area_id']) {
            $res_area = $this->db->query("SELECT department_name FROM departments WHERE department_id = {$arg['area_id']} LIMIT 1");
            if ($res_area->num_rows() > 0) {
                $result->area_name = $res_area->row()->department_name;
            }
        }

        if ($arg['resource_id']) {
            $res_resource = $this->db->query("SELECT location_name FROM locations WHERE location_id = {$arg['resource_id']} LIMIT 1");
            if ($res_resource->num_rows() > 0) {
                $result->resource_name = $res_resource->row()->location_name;
            }
        }

        if ($arg['subresource_id']) {
            $res_subresource = $this->db->query("SELECT subresource_name FROM subresources WHERE subresource_id = {$arg['subresource_id']} LIMIT 1");
            if ($res_subresource->num_rows() > 0) {
                $result->subresource_name = $res_subresource->row()->subresource_name;
            }
        }

        if ($arg['line_id']) {
            $res_line = $this->db->query("SELECT line_name FROM `lines` WHERE line_id = {$arg['line_id']} LIMIT 1");
            if ($res_line->num_rows() > 0) {
                $result->line_name = $res_line->row()->line_name;
            }
        }

        return $result;
    }
    function auditDetailJson($auditData)
    {
        $array_infra = array("sku_id" => $auditData->sku_id, "site_id" => $auditData->site_id, "plant_id" => $auditData->plant_id, "area_id" => $auditData->area_id, "line_id" => $auditData->line_id, "resource_id" => $auditData->resource_id, "subresource_id" => $auditData->subresource_id, "is_fvf_main_site" => $auditData->is_fvf_main_site, "is_fvf_main_plant" => $auditData->is_fvf_main_plant, "is_fvf_main_area" => $auditData->is_fvf_main_area, "is_fvf_main_line" => $auditData->is_fvf_main_line, "is_fvf_main_resource" => $auditData->is_fvf_main_resource,  "is_fvf_main_subresource" => $auditData->is_fvf_main_subresource, "is_fvf_main_proxydate" => $auditData->is_fvf_main_proxydate);
        $infra_data = $this->getInfraDataNew($array_infra);
        $infra_label = $this->Form_audit_model->getInfraLabels($auditData->company_id);

        $audit_duration = $auditData->audit_duration;
        // @maulik@11072024 - proxy date based on is_fvf_main_proxydate
        $proxyDate = '';
        if ($auditData->proxy_date) {
            if ($auditData->is_fvf_main_proxydate == 1) {
                $proxyDate = date('M-Y', strtotime($auditData->proxy_date)); //@gunjan@13082024 - Change month year format form m/Y to M-Y
            } elseif ($auditData->is_fvf_main_proxydate == 2 || $auditData->is_fvf_main_proxydate == 0) {
                $proxyDate = date('d/m/Y', strtotime($auditData->proxy_date));
            }
        }
        // end@maulik
        $objectpass = array(
            "Ticket No" => $auditData->fvf_main_audit_id,
            "Audited By" => $auditData->audited_by_name,
            "Audit Date" => date('d/m/Y h:i A', strtotime($auditData->created_at)), //@kiran@12092025 - Changed auditdate display parameter from updated to created to resolve minda issue
            "Site" => $infra_data->site_name,
            "Plant" => $infra_data->plant_name,
            "Area" => $infra_data->area_name,
            "Resource" => $infra_data->resource_name,
            "Subresource" => $infra_data->subresource_name,
            "Sku" => $infra_data->sku_name,
            // "ProxyDate" => $auditData->proxy_date ? date('d/m/Y', strtotime($auditData->proxy_date)) : '',
            "ProxyDate" => $proxyDate,
            "Line" => $infra_data->line_name,
            "Audit Duration" => $audit_duration,
            "Tag Serial ID" => $auditData->tag_serial_id //@kiran@06082024#tagserialid
        );
        // @Maulik 22-05-2024 show infra data if checked
        $objectpass['Site'] = $array_infra['is_fvf_main_site'] ? $infra_data->site_name : '';
        $objectpass['Plant'] = $array_infra['is_fvf_main_plant'] ? $infra_data->plant_name : '';
        $objectpass['Area'] = $array_infra['is_fvf_main_area'] ? $infra_data->area_name : '';
        $objectpass['Line'] = $array_infra['is_fvf_main_line'] ? $infra_data->line_name : '';
        $objectpass['Resource'] = $array_infra['is_fvf_main_resource'] ? $infra_data->resource_name : '';
        $objectpass['Subresource'] = $array_infra['is_fvf_main_subresource'] ? $infra_data->subresource_name : '';
        // end

        // Maulik@03062024 @unset infra data if not marked from admin side 'setup infra'
        if (!$array_infra['is_fvf_main_site'] && $infra_label->site) :
            $objectpass[$infra_label->site] = $objectpass['Site'];
            unset($objectpass['Site']); //@kiran@24052024
        endif;

        if (!$array_infra['is_fvf_main_plant'] && $infra_label->plant) :
            $objectpass[$infra_label->plant] = $objectpass['Plant'];
            unset($objectpass['Plant']); //@kiran@24052024
        endif;

        if (!$array_infra['is_fvf_main_area'] && $infra_label->area) :
            $objectpass[$infra_label->area] = $objectpass['Area'];
            unset($objectpass['Area']); //@kiran@24052024
        endif;

        if (!$array_infra['is_fvf_main_resource'] && $infra_label->resource) :
            $objectpass[$infra_label->resource] = $objectpass['Resource'];
            unset($objectpass['Resource']); //@kiran@24052024
        endif;

        if (!$array_infra['is_fvf_main_subresource'] && $infra_label->subresource) :
            $objectpass[$infra_label->subresource] = $objectpass['Subresource'];
            unset($objectpass['Subresource']); //@kiran@24052024
        endif;

        /* commented by @maulik@03-06-2024
        if ($infra_label->site) :
            $objectpass[$infra_label->site] = $objectpass['Site'];
            unset($objectpass['Site']);//@kiran@24052024
        endif;

        if ($infra_label->plant) :
            $objectpass[$infra_label->plant] = $objectpass['Plant'];
            unset($objectpass['Plant']);//@kiran@24052024
        endif;
        
        if ($infra_label->area) :
            $objectpass[$infra_label->area] = $objectpass['Area'];
            unset($objectpass['Area']);//@kiran@24052024
        endif;
        
        if ($infra_label->resource) :
            $objectpass[$infra_label->resource] = $objectpass['Resource'];
            unset($objectpass['Resource']);//@kiran@24052024
        endif;
        
        if ($infra_label->subresource) :
            $objectpass[$infra_label->subresource] = $objectpass['Subresource'];
            unset($objectpass['Subresource']);//@kiran@24052024
        endif;
        */

        //@kiran@14032024- Dynamic audit detail labels
        $labelApi = site_url() . "api/v3/common/dynamiclabel/label-list?user_id=" . $auditData->user_id . "&module_id=" . $auditData->module_id . "&is_flag=1";
        $labelData = $this->Sitefunction->callAPI("GET", $labelApi, "", "");
        if (!$labelData->ticket_no_details) {
            unset($objectpass['Ticket No']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "Ticket No", $labelData->ticket_no_details);
        }
        if (!$labelData->submitted_by_details) {
            unset($objectpass['Audited By']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "Audited By", $labelData->submitted_by_details);
        }
        if (!$labelData->audit_date_details) {
            unset($objectpass['Audit Date']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "Audit Date", $labelData->audit_date_details);
        }
        if (!$labelData->submission_duration_details) {
            unset($objectpass['Audit Duration']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "Audit Duration", $labelData->submission_duration_details);
        }
        if (!$labelData->proxy_date_details) {
            unset($objectpass['ProxyDate']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "ProxyDate", $labelData->proxy_date_details);
        }

        //@kiran@06082024#tagserialid
        if (!$labelData->tag_serial_id_detail) {
            unset($objectpass['Tag Serial ID']);
        } else {
            $objectpass = $this->replaceArrayKey($objectpass, "Tag Serial ID", $labelData->tag_serial_id_detail);
        }

        //End@kiran@14032024

        //@kiran@07102025#ncassigntab_itc - Show Total score in audit detail screen
        if($auditData->total_score_max > 0){
            $objectpass['Obtained Score : '] = $auditData->total_score_obtain . ' out of ' . $auditData->total_score_max;
        }
        //end@kiran

        $data = $objectpass && is_array($objectpass) ? array_filter($objectpass) : [];
        return !empty($data) ? $data : "";
    }

    //@kiran@14032024-Dynamic audit detail labels
    function replaceArrayKey($array, $oldKey, $newKey)
    {
        $index = array_search($oldKey, array_keys($array));
        if ($index !== false) {
            $value = $array[$oldKey];
            unset($array[$oldKey]);
            $array[$newKey] = $value;
        }
        return $array;
    }

    public function getAuditNcDetailApi($arg)
    {
        //@kiran@12042024 - workflow_ncform_id added Action workflow answer level NC form
        // @gunjan@07102024 - added WHEN a.is_remark_checked = 3 THEN 'Rejected' condition to manage audit reject status
        $this->db->select("a.fvf_main_form_id,a.fvf_section_id,a.user_id,a.user_id as auditor_id,a.fvf_main_ans_id,a.fvf_main_field_name,a.fvf_main_field_id,a.answer,a.answer_image,a.answer_remark,a.task_target_date,a.created_at,a.task_completion_date,a.nc_remark,a.workflow_userids,a.workflow_type,a.task_responsibility_id,a.is_nc_hold,a.is_rnc,a.is_rnc as is_repeated_nc,a.task_status,a.task_completion_image,f.nc_form_id,a.fvf_section_name,a.task_remark,CASE WHEN a.is_remark_checked = 3 THEN 'Rejected' WHEN a.task_status = 2 THEN 'Completed' ELSE 'Pending' END task_status_name,f.fvf_nc_approvers,a.workflow_ncform_id,a.linked_mainaudit_id,f.fvf_main_form_name,f.is_self_nc_approve,f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question,a.fvf_main_audit_id,a.task_assignedby_id,a.option_nc_form_id"); //@gunjan@30082024 - Added is_self_nc_approve to check self nc approve check  // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking //@kiran@07012025 - column added fvf_main_audit_id ncdetail erro resolved //@kiran@13042026#ncformoptionwise
        $this->db->from('form_via_form_main_audit_answers a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        if ($arg->fvf_main_ans_id) :
            $this->db->where('a.fvf_main_ans_id', $arg->fvf_main_ans_id);
        endif;

        $this->db->where('a.fvf_main_audit_id', $arg->fvf_main_audit_id);
        $this->db->where('a.is_nc_marked', 1);

        $this->db->order_by("a.created_at", "desc");
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return false;
        }
        return $res->result();
    }

    public function getAuditedSecondaryForms($arg)
    {
        $this->db->select('f.fvf_main_form_id,f.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,a.user_id as auditor_id,MAX(a.created_at) as audit_date,COUNT(a.fvf_main_audit_id) as total_audit,f.is_allow_multiple_audit'); //@gunjan@29082024-Add is_allow_multiple_audit for NC Details Submitted closure & secondary form list
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_form_id = f.fvf_main_form_id');
        $this->db->where('f.linked_main_form', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.linked_mainaudit_id', $arg->fvf_main_audit_id);
        $this->db->group_by('f.fvf_main_form_id');
        $this->db->order_by('a.created_at', 'asc');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function getAuditedSubForms($arg)
    {
        $this->db->select('f.fvf_sub_form_id,f.fvf_sub_form_name,a.fvf_sub_audit_id,a.fvf_main_audit_id,a.user_id as auditor_id,a.created_at as audit_date,COUNT(a.fvf_sub_audit_id) as total_audit');
        $this->db->from('form_via_form_sub_forms f');
        $this->db->join('form_via_form_sub_audits a', 'a.fvf_sub_form_id = f.fvf_sub_form_id', 'LEFT');
        $this->db->where('f.fvf_main_form_id', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.fvf_main_audit_id', $arg->fvf_main_audit_id);
        $this->db->group_by('f.fvf_sub_form_id');
        $this->db->order_by('a.created_at', 'asc');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return false;
        }
        return $res->result();
    }

    public function auditsApprovalList($arg)
    {
        // @gunjan@02092024 - added a.proxy_date and f.is_fvf_main_proxydate to list proxy date in Nc audit listing on based on is_fvf_main_proxydate
        // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking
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
            (
                CASE 
                WHEN a.approve_status = 0 THEN "Pending" 
                WHEN a.approve_status = 1 THEN "Approved" 
                ELSE "Rejected" 
                END
            ) as approve_status_name,
            (CASE WHEN a.approved_at !="0000-00-00" THEN DATE(a.approved_at) ELSE "" END) as approve_date,
            f.fvf_main_form_name,
            a.proxy_date,
            f.is_fvf_main_proxydate,
            f.checksheet_masking_name,
            f.is_checksheet_display_type,
            f.is_checksheet_question,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by,CASE WHEN a.approver_id !=0 THEN CONCAT(ar.firstname," ",ar.lastname) ELSE "" END as approved_by,a.approver_remark', false);
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->join('users ur', 'ur.user_id = a.user_id', 'LEFT');
        $this->db->join('users ar', 'ar.user_id = a.approver_id', 'LEFT');
        $this->db->join('form_via_form_main_audits a2', 'a.linked_mainaudit_id = a2.fvf_main_audit_id', 'LEFT'); //@bhavesh@11022026 - area filter for secondary form audit
        $this->db->where("a.module_id", $arg->module_id);
        //$this->db->where("a.is_secondary_audit", 0);//@kiran@07062024#sequenceapproval Enabled for secondary form
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);
        $this->db->where("a.is_draft_save", 0);

        $arg->filter_status = $arg->filter_status ? $arg->filter_status : 0; #newapichanges@mitesh
        if (isset($arg->filter_json) && $arg->filter_json && array_filter((array)$arg->filter_json)) {
            $arg->filter_status = $arg->filter_json->filter_status;
            unset($arg->filter_json->filter_status);
            unset($arg->filter_json->resource_name);
        }

        //@mitesh@02052024#audit_approval_filter
        $this->mainFormCIQuery($arg); #newapichanges@mitesh
        //End@mitesh@02052024#audit_approval_filter

        $this->db->order_by("a.created_at", "desc");

        //$this->db->where("(a.area_id > 0 AND a.area_id IN (SELECT area_id FROM user_areas WHERE user_id = {$arg->user_id}) OR FIND_IN_SET({$arg->user_id}, f.approver_users))");//@kiran@26122023
        // if(!$arg->filter_status || $arg->filter_status == 1):
        //     $this->db->where("a.approve_status",0);//Pending
        // endif;
        // if($arg->filter_status == 2):
        //     $this->db->where("a.approve_status",1);//Approved
        // endif;
        // if($arg->filter_status == 3):
        //     $this->db->where("a.approve_status",2);//Rejected
        // endif;
        //Code commented @kiran@05042024#sequenceapproval- for sequence approval feature

        //@kiran@05042024#sequenceapproval-Sequence approval list based on seq_no order
        if (!$arg->filter_status || $arg->filter_status == 1) { //Pending
            $this->db->where("a.approve_status", 0);
            $this->db->where("a.approval_type !=", 0); //@kiran@24052024 - Remove non-approval based audits from approval list

            //@kiran@12062025 - Code commented 387261 - Audit approval in TTM to be implemented at audit id level.
            // $this->db->where("
            //     (a.area_id > 0 AND a.area_id IN (SELECT area_id FROM user_areas WHERE user_id = {$arg->user_id}) 
            //     OR FIND_IN_SET({$arg->user_id}, f.approver_users) 
            //     OR FIND_IN_SET({$arg->user_id}, (
            //         SELECT approver_id 
            //         FROM form_via_form_main_approvers 
            //         WHERE form_id = a.fvf_main_form_id AND deleted_at = '0000-00-00 00:00:00' AND approver_id NOT IN (
            //             SELECT approver_id 
            //             FROM form_via_form_main_audit_approvers 
            //             WHERE audit_id = a.fvf_main_audit_id
            //         )
            //         ORDER BY seq_no ASC LIMIT 1
            //     ))
            // )");
            //@kiran@12062025 - 387261 - Audit approval in TTM to be implemented at audit id level.
            $this->db->where("
            (
                (
                    a.audit_approvers IS NOT NULL AND a.audit_approvers != '' AND FIND_IN_SET({$arg->user_id}, a.audit_approvers)
                )
                OR
                ( 
                    (a.audit_approvers IS NULL OR a.audit_approvers = '') 
                    AND 
                    ( 
                        (a.area_id > 0 AND a.area_id IN (SELECT area_id FROM user_areas WHERE user_id = {$arg->user_id}) )
                        OR FIND_IN_SET({$arg->user_id}, f.approver_users)
                        OR FIND_IN_SET({$arg->user_id}, (
                            SELECT approver_id 
                            FROM form_via_form_main_approvers 
                            WHERE form_id = a.fvf_main_form_id AND deleted_at = '0000-00-00 00:00:00' AND approver_id NOT IN (
                            SELECT approver_id 
                            FROM form_via_form_main_audit_approvers 
                            WHERE audit_id = a.fvf_main_audit_id
                            )
                            ORDER BY seq_no ASC LIMIT 1
                        ) )
                    )
                )
            )
            ");
            //end@kiran@12062025
        } else {
            if ($arg->filter_status == 2) : //Approved
                $this->db->where("( (a.approve_status = 1 AND a.approver_id = {$arg->user_id}) OR a.fvf_main_audit_id IN (SELECT audit_id FROM form_via_form_main_audit_approvers WHERE audit_id = a.fvf_main_audit_id AND approve_status = 1 AND approver_id = {$arg->user_id} ) )"); //Approved
            endif;
            if ($arg->filter_status == 3) : //Rejected
                $this->db->where("( (a.approve_status = 2 AND a.approver_id = {$arg->user_id}) OR a.fvf_main_audit_id IN (SELECT audit_id FROM form_via_form_main_audit_approvers WHERE audit_id = a.fvf_main_audit_id AND approve_status = 2 AND approver_id = {$arg->user_id} ) )"); //Rejected
            endif;
        }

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
            if ((isset($filter_json_ex->line) && $filter_json_ex->line) || 
                (isset($filter_json_ex->area) && $filter_json_ex->area)) :
                
                $this->db->group_start(); // Start group
                
                if (isset($filter_json_ex->line) && $filter_json_ex->line) :
                    $this->db->group_start();
                    $this->db->or_where('a.line_id', $filter_json_ex->line);
                    $this->db->or_where('a2.line_id', $filter_json_ex->line);
                    $this->db->group_end();
                endif;
                
                if (isset($filter_json_ex->area) && $filter_json_ex->area) :
                    $this->db->group_start();
                    $this->db->or_where('a.area_id', $filter_json_ex->area);
                    $this->db->or_where('a2.area_id', $filter_json_ex->area);
                    $this->db->group_end();
                endif;
                
                $this->db->group_end(); // End group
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

        if (!isset($this->Form_task_model)) {
            $this->load->model('v3/Form_task_model');
        }
        //@mitesh@20072026#TTM_Search - Audit Approval quick search; mode=audit skips ans.fvf_main_field_name because auditsApprovalList has no `ans` join
        $this->Form_task_model->applyTtmGeneralSearchCI($arg, 'audit');
    }

    public function materialQtyApprovalList($arg)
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
            f.fvf_main_form_name,
            ans.is_value,
            ans.is_value_approved,
            CONCAT(ur.firstname," ",ur.lastname) as audited_by');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = ans.fvf_main_form_id');
        $this->db->join('form_via_form_main_fields qn', 'qn.fvf_main_field_id = ans.fvf_main_field_id');
        $this->db->join('users ur', 'ur.user_id = ans.user_id', 'LEFT');
        $this->db->where('f.module_id', $arg->module_id);

        if (!$arg->filter_status || $arg->filter_status == 1) : //Pending
            $this->db->where('ans.is_value_approved', 0);
        endif;
        if ($arg->filter_status == 2) : //1:Approved
            $this->db->where('ans.is_value_approved', 1);
        endif;
        if ($arg->filter_status == 3) : //Rejected
            $this->db->where('ans.is_value_approved', 2);
        endif;

        $this->db->where("ans.fvf_main_field_type", "Material");
        $this->db->where("qn.is_value_approval", 1);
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

    //@kiran@29-11-2023
    public function getAuditData($fvf_main_audit_id)
    {
        $this->db->select('a.*, f.fvf_main_form_name,f.fvf_main_form_id, f.nc_form_id, u.user_id, CONCAT(u.firstname," ",u.lastname) as audited_by_name, u.company_id,a.user_id as auditor_id,a.module_id');
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id', 'left');
        $this->db->join('users u', 'a.user_id = u.user_id', 'left');
        $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        return $query->row();
    }
    //@kiran@29-11-2023
    public function getsubAuditDetailApi($arg)
    {

        $this->db->select('a.*, f.fvf_sub_form_name, u.user_id, CONCAT(u.firstname," ",u.lastname) as audited_by_name, u.company_id,a.user_id as auditor_id');
        $this->db->from('form_via_form_sub_audits a');
        $this->db->join('form_via_form_sub_forms f', 'a.fvf_sub_form_id = f.fvf_sub_form_id', 'left');
        $this->db->join('users u', 'a.user_id = u.user_id', 'left');
        $this->db->where('a.fvf_sub_audit_id', $arg->fvf_sub_audit_id);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        $auditData = $query->row();

        $detailData = array();

        $this->load->model('FormViaFormSubModel');

        $answer_data = [];
        $question_answers = $this->Sitefunction->fetchData("form_via_form_sub_audit_answers", array("fvf_sub_audit_id" => $arg->fvf_sub_audit_id, "deleted_at" => "0000-00-00 00:00:00")) ?? "";
        foreach ($question_answers as $value) {
            if ($value->fvf_sub_field_type == "Attachment") :
                $value->answer = $value->answer ?  site_url() . MAIN_UPLOAD_PATH . "uploads/form_via_form/answertype_attachment/" . $value->answer : "";
            endif;
            if ($value->answer_image) :
                $answer_image_ex = explode(',', $value->answer_image);
                $answer_multi = array();
                foreach ($answer_image_ex as $multi_img) :
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img, $auditData->created_at);
                    if ($image_url_multi) :
                        $answer_multi[] = $image_url_multi;
                    endif;
                endforeach;
                $value->answer_image = implode(',', $answer_multi);
            endif;
            $option_audit = $this->FormViaFormSubModel->getFvFOptionAuditListApi($value->fvf_sub_ans_id);
            $value->option_audit = $option_audit;

            $answer_data[] = $value;
        }

        $auditQRcode = $this->Form_audit_model->getSubAuditQRcode($auditData->fvf_sub_audit_id);

        //Approval-Detail
        $approve_status_name = $this->getApproveStatusName($auditData->approve_status);
        if ($auditData->approver_id) :
            $approved_by_name = $this->Sitefunction->fetchData('users', array('user_id' => $auditData->approver_id), 'CONCAT(firstname," ",lastname) as name')[0]->name ?? "";
        endif;
        $approval_data = (object)array('approved_by_name' => $approved_by_name ?? '', 'approve_status' => $auditData->approve_status, 'approve_status_name' => $approve_status_name, 'approver_remark' => $auditData->approver_remark);
        //End

        $infra_object = array(
            "Ticket No" => $auditData->fvf_sub_audit_id,
            "Audited By" => $auditData->audited_by_name,
            "Audit Date" => date('d/m/Y h:i A', strtotime($auditData->created_at)), //@kiran@12092025 - Changed auditdate display parameter from updated to created to resolve minda issue
        );

        $other_data = array("infra_object" => $infra_object, "auditor_signature" => '', "auditQRcode" => $auditQRcode, "approval_data" => $approval_data, "fvf_sub_form_id" => $auditData->fvf_sub_form_id, "fvf_sub_form_name" => $auditData->fvf_sub_form_name, "module_id" => $auditData->module_id);

        return ['audit_detail' => $answer_data, 'other_data' => $other_data];
    }

    public function processCategorizationApi($arg)
    {
        //@kiran@21112025 - Task: Process categorization issue. Added condition to check if there's already a value in the database's process_cate_auditcolor column; otherwise, perform manual process categorization checking
        if(isset($arg['process_cate_auditcolor']) && $arg['process_cate_auditcolor']){
            return $arg['process_cate_auditcolor'];
        }
        //end@kiran

        $fvfMainFormId = $arg['fvf_main_form_id'];
        $fvfMainAuditId = $arg['fvf_main_audit_id'];
        // Check if any categorization icon is assigned for this question
        $checkProcess = $this->db->query(
            "SELECT fvf_node_connector_id form_ids 
            FROM form_via_form_node_connector 
            WHERE fvf_main_form_id = {$fvfMainFormId} AND nodeName = 'withdraw'"
        )->row();
        if (!$checkProcess) {
            return "";
            //@kiran@27122023-Form-level categorization disabled
            /*$checkProcessForm = $this->db->query(
                "SELECT fvf_main_form_id 
                FROM form_via_form_main_forms 
                WHERE process_cate_color != '' 
                    AND (linked_main_form = {$fvfMainFormId} OR fvf_main_form_id = {$fvfMainFormId}) 
                    AND deleted_at = '0000-00-00 00:00:00'"
            )->row();
            if (!$checkProcessForm) {
                return "";
            }*/
        }
        // Get the last audit of this main form and its secondary forms
        $lastAudit = $this->db->query(
            "SELECT fvf_main_audit_id, fvf_main_form_id 
            FROM form_via_form_main_audits 
            WHERE deleted_at = '0000-00-00 00:00:00' 
                AND (fvf_main_audit_id = {$fvfMainAuditId} OR linked_mainaudit_id = {$fvfMainAuditId}) 
            ORDER BY created_at DESC LIMIT 1"
        )->row();
        if (!$lastAudit) {
            return "";
        }

        // Check form-level categorization flow for the last audited checksheet
        /*$formLevelCate = $this->Sitefunction->fetchData(
            "form_via_form_main_forms",
            ["fvf_main_form_id" => $lastAudit->fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"],
            "process_cate_color"
        )[0] ?? "";
        if ($formLevelCate->process_cate_color) {
            return $formLevelCate->process_cate_color;
        }*/

        // If there is no form-level flow for the last audited form, then check question level categorization for this form
        $questionLevel = $this->db->query(
            "SELECT fvf.color_code 
            FROM form_via_form_processcate_conditions AS fvf 
            JOIN form_via_form_main_audit_answers AS fmaa ON fvf.question_id = fmaa.fvf_main_field_id 
            WHERE (fmaa.fvf_main_audit_id = {$fvfMainAuditId} OR fmaa.linked_mainaudit_id = {$fvfMainAuditId}) 
                AND fmaa.deleted_at = '0000-00-00 00:00:00' 
                AND fvf.form_id = {$fvfMainFormId} 
                AND fvf.process_type = 1 
                AND fmaa.answer = fvf.answer_value 
            ORDER BY fmaa.created_at DESC LIMIT 1"
        )->row();
        if (isset($questionLevel->color_code) && $questionLevel->color_code) {
            return $questionLevel->color_code;
        }
        return "";
    }

    //@kiran@03012024 - resource-name,sku-name,answer
    public function getAuditResourceAnswerApi($audit)
    {
        $resource_name = "";
        $sku_name = "";
        $question_answer = "";
        $sku_label = $audit->sku_label;
        $resource_label = $audit->resource_label;
        $answer_json = [];

        if ($audit->is_display_resource && $audit->resource_id) :
            //@kiran@28032024 - Resource from audit list function
            if ($audit->resource_name) {
                $resource_name = $audit->resource_name;
            } else {
                $resource_data = $this->Sitefunction->fetchData("locations", array("location_id" => $audit->resource_id), "location_name")[0] ?? "";
                $resource_name = $resource_data->location_name ?? "";
            }
        endif;

        if ($audit->sku_id) :
            $sku_data = $this->Sitefunction->fetchData("material_types", array("materialtype_id" => $audit->sku_id), "material_type")[0] ?? "";
            $sku_name = $sku_data->material_type ?? "";
        endif;

        // if ($audit->fvf_form_main_question) :
        //     //@kiran@19032024#questionmultianswer-Multiple answers separeted with \n for new line
        //     //@Maulik@01042024#Answer prefix add to answers
        //     $mainansData = $this->db->query("SELECT fvf_main_field_id,GROUP_CONCAT(CONCAT('{$audit->answer_prefix}', ' ', answer) SEPARATOR '\n') AS answer, answer_image 
        //         FROM form_via_form_main_audit_answers aa
        //         WHERE fvf_main_audit_id = {$audit->fvf_main_audit_id}
        //         AND fvf_main_field_id
        //         IN ({$audit->fvf_form_main_question})")->row();
        //     $question_answer = $mainansData->answer ?? $audit->answer;
        // endif;
        // @maulik@12-11-2024 ##-question-prefix
        if ($audit->fvf_form_main_question) :
            //@kiran@19032024#questionmultianswer-Multiple answers separated with \n for new line
            //@Maulik@01042024#Answer prefix add to answers

            // Fetch question prefixes and answers, grouped by audit ID
            /*$mainansData = $this->db->query("
                SELECT GROUP_CONCAT(CONCAT(q.question_prefix, ' ', aa.answer) SEPARATOR '\n') AS prefixed_answer, 
                       GROUP_CONCAT(aa.answer_image) AS answer_images
                FROM form_via_form_main_audit_answers aa
                JOIN form_via_form_main_fields q ON q.fvf_main_field_id = aa.fvf_main_field_id
                WHERE aa.fvf_main_audit_id = {$audit->fvf_main_audit_id}
                  AND aa.fvf_main_field_id IN ({$audit->fvf_form_main_question})
            ")->row();*///Query commented by @kiran@19032025
            
            //@kiran@19032025 - Feature - Display Serial no. in NC Card

            //@mitesh@31032025#378599 - DisplayPrefixInBold - <br> added instead of \n and prefix wrapped with <b> tab 
            $this->db->select("
                GROUP_CONCAT(
                    CONCAT(
                        IF(q.question_prefix != '', CONCAT('<b>', q.question_prefix, '</b> '), ''),
                        aa.answer
                    )    
                    SEPARATOR '\n'
                ) AS prefixed_answer,
                GROUP_CONCAT(aa.answer_image) AS answer_images", false)
                ->from('form_via_form_main_audit_answers aa')
                ->join('form_via_form_main_fields q', 'q.fvf_main_field_id = aa.fvf_main_field_id', 'inner')
                ->where('aa.deleted_at', '0000-00-00 00:00:00')
                ->where_in('aa.fvf_main_field_id', explode(',', $audit->fvf_form_main_question)); // Ensure it’s an array
                if($audit->screen_name && $audit->screen_name == 'nclist'):
                $this->db->group_start()
                    ->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id)
                    ->or_where('aa.linked_mainaudit_id', $audit->fvf_main_audit_id)
                ->group_end();
                else:
                    $this->db->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id);
                endif;
                //@kiran@27032025 - Feature - Display Serial no. in NC Card
                if($audit->answer_id){
                    $this->db->where('aa.fvf_main_ans_id', $audit->answer_id);
                }
                //end
            $mainansData = $this->db->get()->row();
            // Set the combined answer text
            $question_answer = $mainansData->prefixed_answer ?? $audit->answer;
        endif;


        //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard
        $answer_json_data = [];

        $answersData = $this->getAuditAnswerApi($audit);
        $addedHiddenAnswers = [];
        if($answersData)
        {
            foreach($answersData as $keyAns => $ansValue) {
                //$ansValue['data_from'] = 1;
                $answer_json_data[] = $ansValue;//Level 1
                if($audit->form_hidden_questions)
                {
                    $auditHiddenAnswer = $this->getHiddenQuestionAnswer($audit,$ansValue);
                    //@mitesh@30092025
                    foreach($auditHiddenAnswer as $key => $value) {
                        //$value['data_from'] = 2;
                        $answer_json_data[]= $value;//Level 2
                        $addedHiddenAnswers[] = $value['fvf_main_op_quest_audit_id'];
                        $auditNextLevelHiddenAnswer = $this->getNextLevelHiddenQuestionAnswer($audit,$value);
                        foreach($auditNextLevelHiddenAnswer as $key => $value) {
                            //$value['data_from'] = 3;
                            $answer_json_data[]= $value;//Level 3
                            $addedHiddenAnswers[] = $value['fvf_main_op_quest_audit_id'];
                        }
                    }

                    $auditNextLevelHiddenAnswer = $this->getNextLevelHiddenQuestionAnswer($audit,null,$ansValue);
                    foreach($auditNextLevelHiddenAnswer as $key => $value) {
                        if(!in_array($value['fvf_main_op_quest_audit_id'],$addedHiddenAnswers))
                        {
                            //$value['data_from'] = 4;
                            $answer_json_data[]= $value;//Level 3
                            $addedHiddenAnswers[] = $value['fvf_main_op_quest_audit_id'];
                        }
                    }
                }
            }
        }

        if($audit->form_hidden_questions)
        {
            $auditHiddenAnswer = $this->getHiddenQuestionAnswer($audit);
            //@mitesh@30092025
            foreach($auditHiddenAnswer as $key => $value) {
                if(!in_array($value['fvf_main_op_quest_audit_id'],$addedHiddenAnswers))
                {
                    //$value['data_from'] = 5;
                    $answer_json_data[]= $value;//Level 2
                }

                $auditNextLevelHiddenAnswer = $this->getNextLevelHiddenQuestionAnswer($audit,$value);
                
                foreach($auditNextLevelHiddenAnswer as $key => $value) {
                    if(!in_array($value['fvf_main_op_quest_audit_id'],$addedHiddenAnswers))
                    {
                        //$value['data_from'] = 6;
                        $answer_json_data[]= $value;//Level 3
                        $addedHiddenAnswers[] = $value['fvf_main_op_quest_audit_id'];
                    }
                }
            }

            $auditNextLevelHiddenAnswer = $this->getNextLevelHiddenQuestionAnswer($audit);
            foreach($auditNextLevelHiddenAnswer as $key => $value) {
                if(!in_array($value['fvf_main_op_quest_audit_id'],$addedHiddenAnswers))
                {
                    //$value['data_from'] = 7;
                    $answer_json_data[]= $value;//Level 3
                    $addedHiddenAnswers[] = $value['fvf_main_op_quest_audit_id'];
                }
            }
        }
        //end@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard

        //@kiran@22072025#areainActivityTTm - 391542 - Area to be shown in Activity & TTM listing screen.
        if($audit->area_id && $audit->module_id) {
            $areaData = $this->Sitefunction->fetchDataSingleRow("departments", array("department_id" => $audit->area_id), "department_name as area_name");
            if($areaData && $areaData->area_name) {
                $this->load->model('v3/Dynamic_label_model');
                $findLabelData = $this->Dynamic_label_model->getDynamicSingleLabel((object)[
                    'module_id' => $audit->module_id,
                    'label_slug' => "area_activity_ttm_list"
                ]);
                if($findLabelData && $findLabelData->label_name){
                    $areaLabel = $findLabelData->label_name;
                    $areaLabelData = array(
                        "question_prefix" => $areaLabel,
                        "answer" => $areaData->area_name,
                        "fvf_main_field_type" => "",
                    );
                    if (is_array($answer_json_data)) {
                        $answer_json_data[] = $areaLabelData;
                    } else {
                        $answer_json_data = array($areaLabelData);
                    }
                }
            }
        }
        //End@kiran

        return (object)array(
            "resource_label" => $resource_label ? $resource_label : "Resource",
            "resource_name" => $resource_name,
            "sku_name" => $sku_name,
            "sku_label" => $sku_label ? $sku_label : "SKU",
            "answer" => $question_answer,
            "answer_json" =>  $answer_json_data//@mitesh@31032025#378599 - DisplayPrefixInBold
        );
    }

    //@mitesh@31032025#378599 - DisplayPrefixInBold
    public function getAuditAnswerApi($audit)
    {
        $mainansData = null;
        if ($audit->fvf_form_main_question) :
            //@kiran@19032025 - Feature - Display Serial no. in NC Card //@kiran@16022026 - Sec form answers should also be visible on activity card after selecting them from check sheet control screen. - Web & API (activity condition added)
            $this->db->select("q.question_prefix,aa.fvf_main_field_name as opt_question_name,aa.answer,q.fvf_main_field_type,aa.fvf_main_ans_id", false)
                ->from('form_via_form_main_audit_answers aa')
                ->join('form_via_form_main_fields q', 'q.fvf_main_field_id = aa.fvf_main_field_id', 'inner')
                ->where('aa.deleted_at', '0000-00-00 00:00:00')
                ->where_in('aa.fvf_main_field_id', explode(',', $audit->fvf_form_main_question)); // Ensure it’s an array
                if($audit->screen_name && ($audit->screen_name == 'nclist' || $audit->screen_name == 'activity' || $audit->screen_name == 'secondary')): //@mitesh@26052026#ShowSelectedQuestionAnsersOnTTMSecondaryFormList -- Added secondary condition
                $this->db->group_start()
                    ->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id)
                    ->or_where('aa.linked_mainaudit_id', $audit->fvf_main_audit_id)
                ->group_end();
                else:
                    $this->db->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id);
                endif;
                //@kiran@27032025 - Feature - Display Serial no. in NC Card
                if($audit->answer_id){
                    $this->db->where('aa.fvf_main_ans_id', $audit->answer_id);
                }
                //end
            $mainansData = $this->db->get()->result_array();
            
            //@kiran@09062025#imageinactivity - Feature - Multimage answer to be shown in Activity & TTM Screens - API
            if(!empty($mainansData)) :
                foreach ($mainansData as &$row) :
                    if ($row['fvf_main_field_type'] == 'MultipleImage' && !empty($row['answer'])) :
                        $images = explode(',', $row['answer']);
                        if(!empty($images)):
                            $images = array_map(function($img) use ($audit) {
                                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($img, $audit->created_at);
                                if($image_url_multi) {
                                    return $image_url_multi;
                                }
                            }, $images);
                            $row['answer'] = implode(',', $images);
                        endif;
                    endif;
                endforeach;
                unset($row); // Unset reference to avoid issues
            endif;
            //end@kiran@09062025#imageinactivity
        endif;
        
        return $mainansData;
    }

    //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard
    public function getHiddenQuestionAnswer($audit,$ansValue = null)
    {
        $mainansData = null;
        if ($audit->form_hidden_questions) :

            $joinCondition = 'oq.fvf_main_ans_id = aa.fvf_main_ans_id';

            if ($ansValue && !empty($ansValue['fvf_main_ans_id'])) {
                $joinCondition .= ' AND oq.fvf_main_ans_id = ' . (int)$ansValue['fvf_main_ans_id'];
            }

            //@kiran@19032025 - Feature - Display Serial no. in NC Card
            $this->db->select("oq.fvf_main_op_quest_audit_id,oq.opt_question_id,q.question_prefix,oq.opt_question_name,oq.fvf_main_op_quest_answer as answer,oq.answer_type as fvf_main_field_type", false)
                ->from('form_via_form_main_audit_answers aa')
                ->join('form_via_form_main_fields q', 'q.fvf_main_field_id = aa.fvf_main_field_id', 'inner')
                ->join('form_via_form_main_opt_quest_audits oq', $joinCondition, 'inner')
                ->where_in('oq.opt_question_id', explode(',', $audit->form_hidden_questions)) // Ensure it’s an array
                ->where('oq.ref_fvf_main_op_quest_audit_id IS NULL')
                ->where('oq.deleted_at', '0000-00-00 00:00:00')
                ->where('aa.deleted_at', '0000-00-00 00:00:00'); // Ensure it’s an array
                if($audit->screen_name && $audit->screen_name == 'nclist'):

                $this->db->group_start()
                    ->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id)
                    ->or_where('aa.linked_mainaudit_id', $audit->fvf_main_audit_id)
                ->group_end();
                else:
                    $this->db->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id);
                endif;
                //@kiran@27032025 - Feature - Display Serial no. in NC Card
                if($audit->answer_id){
                    $this->db->where('aa.fvf_main_ans_id', $audit->answer_id);
                }
                //end
            $mainansData = $this->db->get()->result_array();
            //@kiran@09062025#imageinactivity - Feature - Multimage answer to be shown in Activity & TTM Screens - API
            if(!empty($mainansData)) :
                foreach ($mainansData as &$row) :
                    if ($row['fvf_main_field_type'] == 'MultipleImage' && !empty($row['answer'])) :
                        $images = explode(',', $row['answer']);
                        if(!empty($images)):
                            $images = array_map(function($img) use ($audit) {
                                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($img, $audit->created_at);
                                if($image_url_multi) {
                                    return $image_url_multi;
                                }
                            }, $images);
                            $row['answer'] = implode(',', $images);
                        endif;
                    endif;
                endforeach;
                unset($row); // Unset reference to avoid issues
            endif;
            //end@kiran@09062025#imageinactivity
        endif;

        return $mainansData;
    }

    //@mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard
    public function getNextLevelHiddenQuestionAnswer($audit,$value=null,$ansValue=null)
    {
        $mainansData = null;
        if ($audit->form_hidden_questions) :
            $this->db->select("oq.fvf_main_op_quest_audit_id,oq.fvf_main_ans_id,q.question_prefix,oq2.opt_question_name,oq2.fvf_main_op_quest_answer as answer,oq.answer_type as fvf_main_field_type", false)
                ->from('form_via_form_main_audit_answers aa')
                ->join('form_via_form_main_fields q', 'q.fvf_main_field_id = aa.fvf_main_field_id', 'inner')
                ->join('form_via_form_main_opt_quest_audits oq', 'oq.fvf_main_ans_id = aa.fvf_main_ans_id', 'inner')
                ->join('form_via_form_main_opt_quest_audits oq2', 'oq2.ref_fvf_main_op_quest_audit_id = oq.fvf_main_op_quest_audit_id', 'inner')
                ->where_in('oq2.opt_question_id', explode(',', $audit->form_hidden_questions)) // Ensure it’s an array
                ->where('oq2.ref_fvf_main_op_quest_audit_id IS NOT NULL')
                ->where('oq2.deleted_at', '0000-00-00 00:00:00')
                ->where('aa.deleted_at', '0000-00-00 00:00:00'); // Ensure it’s an array

                if($value && !empty($value['fvf_main_op_quest_audit_id']))
                {
                    $this->db->where('oq2.ref_fvf_main_op_quest_audit_id', $value['fvf_main_op_quest_audit_id']);
                }

                if($ansValue && !empty($ansValue['fvf_main_ans_id']))
                {
                    $this->db->where('oq.fvf_main_ans_id', $ansValue['fvf_main_ans_id']);
                }
                if($audit->screen_name && $audit->screen_name == 'nclist'):
                $this->db->group_start()
                    ->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id)
                    ->or_where('aa.linked_mainaudit_id', $audit->fvf_main_audit_id)
                ->group_end();
                else:
                    $this->db->where('aa.fvf_main_audit_id', $audit->fvf_main_audit_id);
                endif;
                //@kiran@27032025 - Feature - Display Serial no. in NC Card
                if($audit->answer_id){
                    $this->db->where('aa.fvf_main_ans_id', $audit->answer_id);
                }
                //end
            $mainansData = $this->db->get()->result_array();
            //@kiran@09062025#imageinactivity - Feature - Multimage answer to be shown in Activity & TTM Screens - API
            if(!empty($mainansData)) :
                foreach ($mainansData as &$row) :
                    if ($row['fvf_main_field_type'] == 'MultipleImage' && !empty($row['answer'])) :
                        $images = explode(',', $row['answer']);
                        if(!empty($images)):
                            $images = array_map(function($img) use ($audit) {
                                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($img, $audit->created_at);
                                if($image_url_multi) {
                                    return $image_url_multi;
                                }
                            }, $images);
                            $row['answer'] = implode(',', $images);
                        endif;
                    endif;
                endforeach;
                unset($row); // Unset reference to avoid issues
            endif;
            //end@kiran@09062025#imageinactivity
        endif;

        return $mainansData;
    }

    public function getInfraLabels($company_id, $type = null)
    {
        $type_q = "";
        if ($type) :
            $type_q = " AND default_label = '{$type}'";
        endif;
        $labelData = $this->db->query("SELECT default_label,dynamic_label FROM dynamic_labels_new WHERE company_id = {$company_id} AND label_type = 'infra' {$type_q}")->result();
        if (empty($labelData)) {
            $this->load->model('DynamicLabelingModel');
            $labelData = $this->DynamicLabelingModel->getDefaultLabels();
        }
        $infra_object = [];
        foreach ($labelData as $value) {
            $infra_object[$value->default_label] = $value->dynamic_label;
        }
        return (object)$infra_object;
    }

    /*@kiran@090124-List pending secondary forms based on status table*/
    public function getPendingSecondaryForms($arg)
    {
        $this->db->select("f.fvf_main_form_id,f.fvf_main_form_name,a.user_id as auditor_id,0 as is_detail_view,f.is_approval_required");
        $this->db->from("form_via_form_ifblock_status fs");
        $this->db->join("form_via_form_main_forms f", "f.fvf_main_form_id = fs.form_id");
        $this->db->join("form_via_form_main_audits a", "a.fvf_main_form_id = f.fvf_main_form_id AND a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND a.deleted_at = '0000-00-00 00:00:00'", "LEFT");
        $this->db->where('f.linked_main_form', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.fvf_main_audit_id', null);
        $this->db->where("fs.is_auditable", 1);
        $this->db->where("fs.is_terminate", 0);
        $this->db->where("fs.audit_id", $arg->fvf_main_audit_id);
        $this->db->where('f.fvf_main_form_status', 0);
        $this->db->group_by('fs.form_id');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    /*
    @kiran@090124 - audit workflow status in activity-list screen 
    Pending : IF not submitted secondary form or NC of audit
    Completed : All secondary form-submitted and Nc submitted
    */
    public function backfillAuditWorkflowStatus($releaseEachBatch = false)
    {
        $range = $this->db->query(
            'SELECT MIN(fvf_main_audit_id) AS min_id, MAX(fvf_main_audit_id) AS max_id FROM form_via_form_main_audits'
        )->row();
        if (!$range || $range->min_id === null) {
            return;
        }

        $batchSize = 400;
        $batchNumber = 0;
        $start = (int) $range->min_id;
        $maxId = (int) $range->max_id;
        while ($start <= $maxId) {
            $end = $start + $batchSize - 1;
            $batchNumber++;
            $rows = $this->db->query(
                "SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_audit_id BETWEEN {$start} AND {$end}"
            )->result();
            $start = $end + 1;
            if (!$rows) {
                continue;
            }
            $ids = array();
            foreach ($rows as $row) {
                $ids[] = (int) $row->fvf_main_audit_id;
            }
            $this->applyStoredAuditWorkflowStatus($ids);
            if ($releaseEachBatch === true) {
                $this->releaseWorkflowBackfillBatch();
            }
            if (php_sapi_name() === 'cli' && ($batchNumber % 25) === 0) {
                echo "Workflow status updated through audit id {$end}\n";
            }
        }
        $this->flushAuditWorkflowStatusQueue();
    }

    private function releaseWorkflowBackfillBatch()
    {
        if (!$this->db->trans_active()) {
            return;
        }
        $this->db->query('COMMIT');
        $this->db->query('START TRANSACTION');
    }

    public function flushAuditWorkflowStatusQueue()
    {
        if (!$this->db->table_exists('fvf_audit_workflow_refresh')) {
            $this->db->reset_query();
            return;
        }

        $loops = 0;
        while ($loops < 50) {
            $loops++;
            $rows = $this->db->select('fvf_main_audit_id')
                ->from('fvf_audit_workflow_refresh')
                ->limit(400)
                ->get()
                ->result();
            if (!$rows) {
                $this->db->reset_query();
                return;
            }
            $ids = array();
            foreach ($rows as $row) {
                $ids[] = (int) $row->fvf_main_audit_id;
            }
            $this->applyStoredAuditWorkflowStatus($ids);
            $this->db->where_in('fvf_main_audit_id', $ids)->delete('fvf_audit_workflow_refresh');
        }
        $this->db->reset_query();
    }

    public function applyStoredAuditWorkflowStatus(array $auditIds)
    {
        $idList = $this->auditWorkflowIdList($auditIds);
        if ($idList === '') {
            return;
        }

        $sql = "UPDATE form_via_form_main_audits a
            INNER JOIN (
                SELECT src.fvf_main_audit_id,
                    CASE
                        WHEN nc.fvf_main_audit_id IS NOT NULL
                        OR ap.parent_id IS NOT NULL
                        OR sec.audit_id IS NOT NULL
                        THEN 1
                        ELSE 2
                    END AS new_status
                FROM form_via_form_main_audits src
                LEFT JOIN (
                    SELECT DISTINCT fvf_main_audit_id
                    FROM form_via_form_main_audit_answers
                    WHERE is_nc_marked = 1
                    AND task_status != 2
                    AND deleted_at = 0
                    AND fvf_main_audit_id IN ({$idList})
                ) nc ON nc.fvf_main_audit_id = src.fvf_main_audit_id
                LEFT JOIN (
                    SELECT DISTINCT
                        CASE
                            WHEN linked_mainaudit_id IS NULL OR linked_mainaudit_id = 0 THEN fvf_main_audit_id
                            ELSE linked_mainaudit_id
                        END AS parent_id
                    FROM form_via_form_main_audits
                    WHERE deleted_at = 0
                    AND approval_type > 0
                    AND approve_status = 0
                    AND (
                        fvf_main_audit_id IN ({$idList})
                        OR linked_mainaudit_id IN ({$idList})
                    )
                ) ap ON ap.parent_id = src.fvf_main_audit_id
                LEFT JOIN (
                    SELECT DISTINCT s.audit_id
                    FROM form_via_form_ifblock_status s
                    INNER JOIN form_via_form_main_forms sf
                        ON sf.fvf_main_form_id = s.form_id
                        AND sf.is_secondary = 1
                        AND sf.deleted_at = '0000-00-00 00:00:00'
                    INNER JOIN form_via_form_main_audits src_sec
                        ON src_sec.fvf_main_audit_id = s.audit_id
                    WHERE s.is_auditable = 1
                    AND s.is_terminate = 0
                    AND s.audit_id IN ({$idList})
                    AND NOT (src_sec.approve_status = 2 AND sf.is_approval_required = 1)
                    AND NOT EXISTS (
                        SELECT 1
                        FROM form_via_form_main_audits sa
                        WHERE sa.linked_mainaudit_id = s.audit_id
                        AND sa.fvf_main_form_id = s.form_id
                        AND sa.deleted_at = '0000-00-00 00:00:00'
                        AND sa.is_draft_save = 0
                    )
                ) sec ON sec.audit_id = src.fvf_main_audit_id
                WHERE src.fvf_main_audit_id IN ({$idList})
            ) calc ON calc.fvf_main_audit_id = a.fvf_main_audit_id
            SET a.audit_workflow_status = calc.new_status";

        $this->db->query($sql);
    }

    private function auditWorkflowIdList(array $auditIds)
    {
        $ids = array();
        foreach ($auditIds as $auditId) {
            $auditId = (int) $auditId;
            if ($auditId > 0) {
                $ids[$auditId] = $auditId;
            }
        }
        return implode(',', $ids);
    }

    public function getAuditWorkflowStatusApi($arg)
    {

        $audit_id = $arg['fvf_main_audit_id'];
        $form_id = $arg['fvf_main_form_id'];
        $approve_status = $arg['approve_status'];
        $area_id = $arg['area_id'];
        $approver_users = $arg['approver_users'];
        $approval_type = $arg['approval_type'];
        $audit_workflow_status = 1; //Pending

        //Check all NC submitted
        $nc_status = 1; //Completed
        $ncdata = $this->db->query("SELECT SUM(CASE WHEN task_status !=2 THEN  1 ELSE 0 END ) as pending_task,SUM(CASE WHEN task_status =2 THEN 1 ELSE 0 END ) as completed_task FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit_id} AND is_nc_marked = 1")->row();
        if ($ncdata->pending_task) :
            //$nc_status = $ncdata->pending_task == $ncdata->completed_task ? 1 : 0;
            //@kiran@24022025 - Bug : QA server : If all NC are not completed in the form, In activity section form becomes green color.
            $nc_status = $ncdata->pending_task > 0 ? 0 : 1;
            if ($nc_status === 0) :
                return 1; //Pending
            endif;
        endif;

        //Check all secondary form submitted
        $secondary_status = 1; //Completed
        $is_secondaryform = $this->db->query("SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = {$form_id} AND is_secondary = 1 AND deleted_at = '0000-00-00 00:00:00' LIMIT 1")->row();
        if ($is_secondaryform) :
            $secondarydata = $this->db->query("SELECT s.form_id FROM form_via_form_ifblock_status s WHERE s.audit_id = {$audit_id} AND s.is_auditable = 1 AND s.is_terminate = 0 AND s.form_id NOT IN (SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE linked_mainaudit_id = {$audit_id} AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0)")->row(); //@kiran@20012026#sectionwiseusersecondaryform - Draft save condition added
            $secondary_status = !$secondarydata ? 1 : 0;
            if ($secondary_status === 0) :
                //return 1;//commented by @kiran@18032024#ifblockapproval
                //@kiran@18032024#ifblockapproval - Check is main-audit rejected in case of secondry form approval required flag enabled
                $is_pending_fm = 1;
                if ($approve_status == 2) : //Main-audit rejected
                    $sformData = $this->Sitefunction->fetchData("form_via_form_main_forms", ["fvf_main_form_id" => $secondarydata->form_id], "is_approval_required")[0] ?? false;
                    if ($sformData && $sformData->is_approval_required == 1) :
                        $is_pending_fm = 0;
                        $secondary_status = 1;
                    endif;
                endif;
                if ($is_pending_fm) :
                    return 1; //Pending
                endif;
            //end@kiran@18032024#ifblockapproval
            endif;
        endif;

        //Check for approval: if an area_id is selected in the audit or approvers are selected in form setup, it means an approval flow exists.
        //@kiran@08032024-code commented
        /*$approve_status_check = 1;
        if($approve_status == 0):
            if($area_id > 0):
                $approve_status_check = 0;
            endif;
            if($approver_users !=''):
                $approve_status_check = 0;
            endif;
        endif;*/
        //@kiran@08032024#sequenceapproval-Check all approval done main&secondary
        $approve_status_check = 1;
        $aprq = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE (fvf_main_audit_id = {$audit_id} OR linked_mainaudit_id = {$audit_id}) AND deleted_at = '0000-00-00 00:00:00' AND approval_type > 0 AND approve_status = 0");
        if ($aprq->num_rows() > 0) :
            $approve_status_check = 0;
        endif;
        //End@kiran@08032024

        $audit_workflow_status = $nc_status == 1 && $approve_status_check == 1 && $secondary_status == 1 ? 2 : 1;

        return $audit_workflow_status;
    }

    //@kiran@05032024#sequenceapproval-Sequencial approval list
    public function getApprovalsHistory($arg)
    {
        $this->db->select("ar.audit_id, ar.approver_id , ar.approver_remark, CONCAT(ur.firstname,' ',ur.lastname) as approved_by, CASE WHEN ar.approve_status = 1 THEN 'Approved' ELSE 'Rejected' END as approve_status_name, DATE_FORMAT(ar.created_at, '%d/%m/%Y %h:%i %p') as approval_date");
        $this->db->from("form_via_form_main_audit_approvers ar");
        $this->db->join("users ur", "ar.approver_id = ur.user_id");
        $this->db->where("ar.audit_id", $arg->audit_id);
        $this->db->order_by("ar.created_at", "asc");
        $res = $this->db->get();
        if ($res->num_rows() == 0) {
            return false;
        }
        return $res->result();
    }
    //End@kiran@05032024

    //vipin#19Mar2024 @checkAlreadyAudit
    public function checkAlreadyAudit($arg)
    {
        if ($arg->type == 'secondary_form') {
            $is_allow_multiple_audit = $this->db->get_where('form_via_form_main_forms', array('is_allow_multiple_audit' => '1', 'fvf_main_form_id' => $arg->form_id, 'deleted_at' => '0000-00-00 00:00:00'))->row();
            if (!empty($is_allow_multiple_audit)) {
                return true;
            } else {
                $is_already_audit = $this->db->get_where('form_via_form_main_audits', array('linked_mainaudit_id' => $arg->linked_mainaudit_id, 'fvf_main_form_id' => $arg->form_id, 'deleted_at' => '0000-00-00 00:00:00'))->row();
                if (empty($is_already_audit)) {
                    return false;
                } else {
                    return true;
                }
            }
        }

        if ($arg->type == 'nc_closure') {
            $is_already_audit = $this->db->get_where('form_via_form_main_audits', array('nc_id' => $arg->nc_id, 'fvf_main_form_id' => $arg->form_id, 'deleted_at' => '0000-00-00 00:00:00'))->row();
            if ($is_already_audit) {
                return true;
            } else {
                return false;
            }
        }
    }

    //@kiran@26042024#ifblockapicall - Call IF block api in background , This api is responsible for enable/disable secondary form based on ifblock conditions , Call immediatly after audit submit
    public function fnIfblockApiCall($user_id, $audit_id, $isAjaxCall = false)
    {
        $post_data = array("user_id" => $user_id, "fvf_main_audit_id" => $audit_id);
        $this->session->set_userdata('last_auditid', NULL);
        $url = site_url() . "api/v2/formviaform/secondary/ifblock-status-new";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->ifblockRequestToken());
        $data = $api_response ? $api_response : false;
        if ($data) {
            http_response_code(200);
            //@kiran@12062024#ncClosureworkflow - NC closure form workflow trigger
            return json_encode([
                "status" => "success",
                "message" => "Secondary Status Updated",
                "data" => $data
            ]);
        } else {
            if (!$isAjaxCall) { //@mitesh@08012025 - Ajax based audit submission related changes
                http_response_code(400);
            }
            //@kiran@12062024#ncClosureworkflow - NC closure form workflow trigger
            return json_encode([
                "status" => "error",
                "message" => "Conditions not found",
                "data" => null
            ]);
        }
    }

    private function ifblockRequestToken()
    {
        $token = $this->Authorization ?? '';
        if ($token !== '') {
            return $token;
        }

        $headers = $this->input->request_headers();
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization' && $value !== '') {
                return $value;
            }
        }

        return '';
    }

    //@gunjan@09102024 - function to get question color as per answer for FEATURE - Activity tab to be color based on Checksheet Control Condition
    public function getQuestionColor($fvf_main_audit_id)
    {
        $this->db->select('p.color_code');
        $this->db->from('form_via_form_main_audit_answers a');
        $this->db->join('form_via_form_processcate_conditions p', 'a.fvf_main_field_id = p.question_id', 'left');
        $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
        $this->db->where('p.process_type', 5);
        $this->db->where('a.answer = p.answer_value');
        $this->db->order_by('p.id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        return $query->row();
    }
    //@end

    //@kiran@21052025 - 382872 - In the form via form tables, I need a column: previous_form_audit_id so there is a link between audit ids between adjacent forms instead of just the linked_mainaudit_id.
    public function findPreviousFormAuditID($arg){
        $fvf_main_form_id = $arg['fvf_main_form_id'];
        $linked_main_form = $arg['linked_main_form'];
        $linked_mainaudit_id = $arg['linked_mainaudit_id'];
        // First get the previous form ID
        $previousFormData = $this->db->select('pr.left_node_id AS previous_form_id', false)
            ->from('form_via_form_node_connector cr')
            ->join(
                'form_via_form_node_connector pr',
                'pr.fvf_main_form_id = '.$linked_main_form.' AND pr.node2 = cr.node1 AND pr.nodeName = "secondary_form"',
                'inner'
            )
            ->where('cr.fvf_main_form_id', $linked_main_form)
            ->where('cr.left_node_id', $fvf_main_form_id)
            ->limit(1)
            ->get()
            ->row();
        if ($previousFormData && isset($previousFormData->previous_form_id)) {
            // Now find the audit ID from form_via_form_main_audits
            $auditData = $this->db->select('*')
                ->from('form_via_form_main_audits')
                ->where('fvf_main_form_id', $previousFormData->previous_form_id)
                ->group_start() // Open bracket for OR condition
                    ->where('linked_mainaudit_id', $linked_mainaudit_id)
                    ->or_where('fvf_main_audit_id', $linked_mainaudit_id)
                ->group_end() // Close bracket for OR condition
                ->limit(1)
                ->get()
                ->row();
            if ($auditData) {
                return [
                    "previous_audit_id"=>$auditData->fvf_main_audit_id,"previous_form_id"=>$auditData->fvf_main_form_id
                ];
            } else {
                return null;
            }
        } else {
            // No previous form found
            return null;
        }
    }
    //end@kiran

    // @mitesh@02072025#HiddenQuestionDrillDown - To get hidden drilldown answers
    public function getNextLevelHiddenQuestionAnswers($fvf_main_op_quest_audit_id)
    {
        $this->db->select('a.fvf_main_op_quest_audit_id, a.answer_type, a.fvf_main_op_quest_answer, a.opt_question_name, a.fvf_main_op_quest_answer_remark as answer_remark, a.is_value, a.created_at, a.opt_question_id');//@mitesh@24072025#NextLevelHiddenQuestionRemark - added answer_remark
        $this->db->from('form_via_form_main_opt_quest_audits a');
        $this->db->where('a.ref_fvf_main_op_quest_audit_id', $fvf_main_op_quest_audit_id);
        $this->db->where('a.deleted_at', "0000-00-00 00:00:00"); //@mitesh@02072025#HiddenQuestionDrillDown
        $query = $this->db->get();
        $result = $query->result(); // or ->result_array() if you want array

        return $result;
    }

    //@kiran@28072026 - Upsert ifblock/bot call status per audit
    public function upsertAuditTriggerLog($audit_id, $data = [])
    {
        if (!$audit_id || empty($data)) {
            return false;
        }
        if (!$this->db->table_exists('form_via_form_audit_trigger_log')) {
            return false;
        }

        $now = defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s');
        $allowed = [
            'ifblock_called_at', 'ifblock_status', 'ifblock_skip_reason',
            'static_bot_called_at', 'static_bot_status', 'static_bot_skip_reason', 'static_bot_dag_run_id',
            'form_bot_called_at', 'form_bot_status', 'form_bot_skip_reason', 'form_bot_dag_run_id'
        ];
        $update = [];
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $update[$key] = $data[$key];
            }
        }
        if (empty($update)) {
            return false;
        }

        $update['updated_at'] = $now;
        $existing = $this->db->select('id')
            ->from('form_via_form_audit_trigger_log')
            ->where('fvf_main_audit_id', $audit_id)
            ->limit(1)
            ->get()
            ->row();

        if ($existing) {
            $this->db->where('id', $existing->id)->update('form_via_form_audit_trigger_log', $update);
        } else {
            $update['fvf_main_audit_id'] = $audit_id;
            $update['created_at'] = $now;
            $this->db->insert('form_via_form_audit_trigger_log', $update);
        }
        return true;
    }

}
