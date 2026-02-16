<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ManageFvfCombined extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        /*error_reporting(E_ALL);
        ini_set('display_errors', '1');*/
    }

    // Entrypoint. Accepts CLI args or GET/POST params
    public function run_get($audit_id)
    {
        try {
            $this->process_audits([$audit_id]);
            log_message('info', "FVF_Combined: Success - Job with {$audit_id} executed successfully");
            echo true;
            die;
        } catch (Exception $e) {
            //echo "Error: " . $e->getMessage() . "\n";
            log_message('info', "FVF_Combined: Error: " . $e->getMessage());
            echo false;
            die;
        }
    }

    //@mitesh@13022026
    public function processMissedAudits_get()
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '-1');

            $missedAudits = $this->getMissedAudits();

            if (empty($missedAudits)) {
                log_message('info', 'No missed audits found');
                echo "No missed audits found";
                die;
            }

            $batchSize = 50;
            $chunks = array_chunk($missedAudits, $batchSize);

            foreach ($chunks as $chunk) {
                $auditIds = array_column($chunk, 'auditid1');
                $this->process_audits($auditIds);
            }

            log_message('info', 'All missed audits processed successfully');
            echo "All missed audits are processed";
            die;
        } catch (Throwable $e) {
            log_message('error', 'FVF_Combined Error: ' . $e->getMessage());
            echo "Error: " . $e->getMessage();
            die;
        }
    }

    protected function process_audits(array $audit_ids)
    {
        $i = 0;
        while ($i < count($audit_ids)) {
            $audit_id = (int)$audit_ids[$i];

            $this->delete_existing_data($audit_id);

            $module_id = $this->get_module_id($audit_id);
            //echo ("Module ID for audit {$audit_id}: {$module_id}\n");
            log_message('info', "FVF_Combined: Module ID for audit {$audit_id}: {$module_id}");

            $audit_data = $this->get_audit_data($audit_id);

            if (empty($audit_data)) {
                // echo "No audit data for audit_id {$audit_id}\n";
                log_message('info', "FVF_Combined: No audit data for audit_id {$audit_id}");
                $i++;
                continue;
            }

            $nc_audit_id = isset($audit_data[0]['nc_audit_id']) ? $audit_data[0]['nc_audit_id'] : null;
            if (!empty($nc_audit_id)) {
                //echo "appending nc: {$nc_audit_id}\n";
                log_message('info',"FVF_Combined: appending nc: {$nc_audit_id}");
                $audit_ids[] = (int)$nc_audit_id;
            }

            $data_to_insert = [];

            foreach ($audit_data as $row) {
                // unset($row['ans_workflow_id']);
                // unset($row['answer_nc_approvers']);
                // unset($row['answer_number_value']);
                // unset($row['closureform_audit_id']);
                // unset($row['fvf_main_ans_id']);
                // unset($row['fvf_main_audit_id']);
                // unset($row['fvf_main_field_id']);
                // unset($row['fvf_main_field_name']);
                // unset($row['fvf_main_field_option_id']);
                // unset($row['fvf_main_field_type']);
                // unset($row['fvf_main_form_id']);
                // unset($row['fvf_section_id']);
                // unset($row['fvf_section_name']);
                // unset($row['imgup_flag']);
                // unset($row['is_improvement']);
                // unset($row['is_na']);
                // unset($row['is_nc_hold']);
                // unset($row['is_rnc']);
                // unset($row['is_value']);
                // unset($row['is_value_approved']);
                // unset($row['is_value_approvedby']);
                // unset($row['is_value_exit']);
                // unset($row['location_id']);
                // unset($row['location_latlong']);
                // unset($row['marked_nc_type']);
                // unset($row['monthyear']);
                // unset($row['nc_secondary_users']);
                // unset($row['open_url_status']);
                // unset($row['question_repeat_id']);
                // unset($row['reference_audit_id']);
                // unset($row['task_accepted_date']);
                // unset($row['task_assignedby_id']);
                // unset($row['task_submitted_date']);
                // unset($row['workflow_ncform_id']);
                // unset($row['task_completion_date']);
                // unset($row['workflow_type']);
                // unset($row['created_date']);
                $q_option_id = $row['question_option_id'] ?? null;

                if (empty($q_option_id)) {
                    // No option id -> fetch default
                    $options_data = $this->get_options_data("");
                    $merged = array_merge($row, $options_data);
                    $data_to_insert[] = $merged;
                    continue;
                }

                // Try single option fetch; if multiple IDs detected (comma separated), use multiple fetch
                if (strpos($q_option_id, ',') !== false) {
                    //echo "multiple options: {$q_option_id}\n";
                    log_message('info', "FVF_Combined: multiple options: {$q_option_id}");
                    $options_list = $this->get_options_data_multiple($q_option_id);
                    foreach ($options_list as $opt) {
                        $merged = array_merge($row, $opt);
                        $data_to_insert[] = $merged;
                    }
                } else {
                    try {
                        $options_data = $this->get_options_data($q_option_id);
                        $merged = array_merge($row, $options_data);
                        $data_to_insert[] = $merged;
                    } catch (Exception $e) {
                        // fallback to multiple
                        //echo "Exception fetching option {$q_option_id}: {$e->getMessage()}\n";
                        log_message('info', "FVF_Combined: Exception fetching option {$q_option_id}: {$e->getMessage()}");
                        $options_list = $this->get_options_data_multiple($q_option_id);
                        foreach ($options_list as $opt) {
                            $merged = array_merge($row, $opt);
                            $data_to_insert[] = $merged;
                        }
                    }
                }
            }

            // Merge shift data
            foreach ($data_to_insert as &$d) {
                $company_id = $d['company_id'] ?? null;
                $shift_data = $this->get_shift_data($company_id);
                $created_at = $d['created_at'] ?? null;
                
                if($created_at)
                {
                    $convertedDate = date("Y-m-d",strtotime($created_at));
                    $shift_list = $this->SitefunctionIot->get_shift_data($company_id,$convertedDate,CURRENT_DATETIME);
                    if($shift_list)
                    {
                        $d['shift_id'] = $shift_list->shift_id;
                        $d['shift_name'] = $shift_list->shift_name;
                    }
                }
                else
                {
                    $d['shift_id'] = null;
                    $d['shift_name'] = null;
                }
                
                /*
                $matched_shift = null;
                // created_at may be string; try to parse
                $created_at = $d['created_at'] ?? null;
                $report_seconds = null;
                if (!empty($created_at)) {
                    $t = strtotime($created_at);
                    if ($t !== false) {
                        $report_seconds = (int)date('H', $t) * 3600 + (int)date('i', $t) * 60 + (int)date('s', $t);
                    }
                }

                foreach ($shift_data as $shift) {

                    $start = $this->time_to_seconds($shift['hour_start_time']);
                    $end   = $this->time_to_seconds($shift['hour_end_time']);
                    $t     = $report_seconds;

                    // Shift crosses midnight
                    if ($start > $end) {
                        if ($t >= $start || $t <= $end) {
                            $matched_shift = $shift;
                            break;
                        }
                    }

                    // Normal shift
                    else {
                        if ($t >= $start && $t <= $end) {
                            $matched_shift = $shift;
                            break;
                        }
                    }
                }


                if ($matched_shift) {
                    $d['shift_id'] = $matched_shift['shift_id'];
                    $d['shift_name'] = $matched_shift['shift_name'];
                } else {
                    $d['shift_id'] = null;
                    $d['shift_name'] = null;
                }
                */
            }
            unset($d);

            // Debug print first few rows
            /*
            foreach (array_slice($data_to_insert, 0, 5) as $r) {
                print_r($r);
            }
            */

            $this->insert_fvf_combined_data($data_to_insert);

            $i++;
        }
    }

    protected function delete_existing_data(int $audit_id)
    {
        // echo "<pre>";
        //echo "Deleting data for audit_id: {$audit_id} if exists\n";
        log_message('info', "FVF_Combined: Deleting data for audit_id: {$audit_id} if exists");
        try {
            // $fvfCombinedTable = "fvf_combined_product";
            $fvfCombinedTable = "fvf_combined";

            $this->db->trans_start();
            $this->db->where('audit_id', $audit_id);
            $this->db->delete($fvfCombinedTable);
            $affected = $this->db->affected_rows();
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Failed to delete existing data');
            }

            if ($affected === 0) {
                //echo "No data found for audit_id: {$audit_id}\n";
                log_message('info', "FVF_Combined: No data found for audit_id: {$audit_id}");
            } else {
                //echo "$affected rows deleted successfully for audit_id: {$audit_id}\n";
                log_message('info', "FVF_Combined: $affected rows deleted successfully for audit_id: {$audit_id}");
            }
        } catch (Exception $e) {
            //echo "Error deleting data for audit_id {$audit_id}: {$e->getMessage()}\n";
            log_message('info', "FVF_Combined: Error deleting data for audit_id {$audit_id}: {$e->getMessage()}");
            throw $e;
        }
    }

    protected function get_module_id(int $audit_id)
    {
        $sql = "SELECT module_id FROM form_via_form_main_audits WHERE fvf_main_audit_id = ? LIMIT 1";
        $q = $this->db->query($sql, [$audit_id]);
        $row = $q->row_array();
        return $row['module_id'] ?? null;
    }

    /*
    protected function get_audit_data_Devn(int $latest_audit_id)
    {
        // The large query has been converted here; using heredoc for readability
        $sql = <<<SQL
        WITH au AS (
            SELECT
                ff.fvf_main_form_id,
                GROUP_CONCAT(DISTINCT u.email ORDER BY u.user_id) AS assigned_user_emails
            FROM form_via_form_main_forms ff
            LEFT JOIN users u
            ON FIND_IN_SET(u.user_id, REPLACE(ff.assigned_users, ' ', ''))
            WHERE ff.fvf_main_form_id IN (
                SELECT fvf_main_form_id
                FROM form_via_form_main_audits
                WHERE fvf_main_audit_id = ?
            )
            GROUP BY ff.fvf_main_form_id
        )

        select 
            a.fvf_main_audit_id as audit_id,
            a.module_id,
            a.fvf_main_form_id as main_form_id,
            a.nc_audit_id,
            a.approved_at,
            a.approve_status,
            a.approval_type,
            a.approver_id,
            a.approver_remark,
            a.is_secondary_audit,
            a.updated_at,
            a.deleted_at,
            a.site_id,
            a.plant_id,
            a.area_id as department_id,
            a.resource_id as machine_id,
            a.subresource_id,
            a.line_id,
            a.sku_id,
            a.fvf_schedule_id,
            a.fvf_schedule_interval_id,
            a.proxydate_question,
            a.proxy_date,
            a.alarm_notification_id,
            a.bot_engine,
            a.nc_id,
            a.is_draft_save,
            m.company_id,
            m.module_department,
            f.fvf_main_form_name as main_form_name,
            f.global_tag_id as form_tag_id,
            f.universal_tag_id as universal_tag_form,
            f.linked_main_form,
            f.assigned_users,
            s.site_name,
            p.plant_name,
            d.department_name,
            l.location_name as machine_name,
            su.subresource_name,
            li.line_name,
            mt.material_type as sku_name,
            at.time_difference,
            at.title,
            at.description,
            at.tag_value,
            CONCAT(u3.firstname, ' ', u3.lastname) AS approved_by,
            ans.fvf_main_ans_id as answer_id,
            ans.fvf_section_id as section_id,
            ans.fvf_section_name as section_name,
            ans.fvf_main_field_id as question_id,
            ans.fvf_main_field_name as question_name,
            ans.fvf_main_field_type as question_type,
            ans.user_id,
            ans.answer,
            ans.answer_remark,
            ans.answer_image,
            ans.fvf_main_field_option_id as question_option_id,
            ans.answer_option_value,
            ans.is_nc_marked,
            ans.nc_remark,
            ans.task_status,
            ans.task_responsibility_id,
            ans.task_target_date,
            ans.task_assigned_at,
            ans.task_completion_at,
            ans.task_completion_image,
            ans.section_repeat_id,
            ans.linked_mainaudit_id,
            ans.is_hide_question,
            ans.answer_attachment,
            ans.is_remark_checked,
            ans.workflow_userids,
            ans.task_remark,
            ans.is_draft_answer,
            ans.created_at,
            CONCAT(u.firstname, ' ', u.lastname) AS user_name,
            CONCAT(u2.firstname, ' ', u2.lastname) AS task_responsibility_name,
            mf.global_tag_id as question_tag_id,
            mf.universal_tag_id as universal_tag_question,
            mf.fvf_main_question_specification_fifth,
            sec.assigned_tag_id as section_tag_id,
            sec.universal_tag_id as universal_tag_section,
            opt.fvf_main_op_quest_answer,
            opt.ans_opt_question_id,
            opt.opt_question_id,
            opt.opt_question_name,
            opt.answer_type,
            au.assigned_user_emails,
            u.email,
            u.employee_id
        FROM form_via_form_main_audits a
        LEFT JOIN modules m ON a.module_id = m.module_id
        LEFT JOIN form_via_form_main_forms f ON a.fvf_main_form_id = f.fvf_main_form_id
        LEFT JOIN sites s ON a.site_id = s.site_id
        LEFT JOIN plants p ON a.plant_id = p.plant_id
        LEFT JOIN departments d ON a.area_id = d.department_id
        LEFT JOIN locations l ON l.location_id = a.resource_id
        LEFT JOIN subresources su ON a.subresource_id = su.subresource_id
        LEFT JOIN `lines` li ON a.line_id = li.line_id
        LEFT JOIN material_types mt ON a.sku_id = mt.materialtype_id
        LEFT JOIN ank_trigger_push_notification at ON a.alarm_notification_Id = at.id
        LEFT JOIN form_via_form_main_audit_answers ans ON a.fvf_main_audit_id = ans.fvf_main_audit_id
        LEFT JOIN users u ON u.user_id = ans.user_id
        LEFT JOIN users u2 ON u2.user_id = ans.task_responsibility_id
        LEFT JOIN form_via_form_main_fields mf ON mf.fvf_main_field_id = ans.fvf_main_field_id
        LEFT JOIN form_via_form_main_sections sec ON sec.fvf_section_id = ans.fvf_section_id
        LEFT JOIN form_via_form_main_opt_quest_audits opt ON opt.fvf_main_ans_id = ans.fvf_main_ans_id
        LEFT JOIN au ON au.fvf_main_form_id = a.fvf_main_form_id
        LEFT JOIN users u3 ON u3.user_id = a.approver_id
        WHERE a.fvf_main_audit_id = ?
        SQL;

        $q = $this->db->query($sql, [$latest_audit_id, $latest_audit_id]);
        return $q->result_array();
    }
    */

    protected function get_audit_data(int $latest_audit_id)
    {
        $sql = "
    WITH au AS (
        SELECT
            ff.fvf_main_form_id,
            GROUP_CONCAT(DISTINCT u.email ORDER BY u.user_id) AS assigned_user_emails
        FROM form_via_form_main_forms ff
        LEFT JOIN users u
            ON FIND_IN_SET(u.user_id, REPLACE(ff.assigned_users, ' ', ''))
        WHERE ff.fvf_main_form_id IN (
            SELECT fvf_main_form_id
            FROM form_via_form_main_audits
            WHERE fvf_main_audit_id = ?
        )
        GROUP BY ff.fvf_main_form_id
    )

    SELECT 
        a.fvf_main_audit_id AS audit_id,
        a.module_id,
        a.fvf_main_form_id AS main_form_id,
        a.nc_audit_id,
        a.approved_at,
        a.approve_status,
        a.approval_type,
        a.approver_id,
        a.approver_remark,
        a.is_secondary_audit,
        a.updated_at,
        ans.deleted_at,
        a.site_id,
        a.plant_id,
        a.area_id AS department_id,
        a.resource_id AS machine_id,
        a.subresource_id,
        a.line_id,
        a.sku_id,
        a.fvf_schedule_id,
        a.fvf_schedule_interval_id,
        a.proxydate_question,
        a.proxy_date,
        a.alarm_notification_id,
        a.bot_engine,
        a.nc_id,
        a.is_draft_save,
        m.company_id,
        m.module_department,
        f.fvf_main_form_name AS main_form_name,
        f.global_tag_id AS form_tag_id,
        f.universal_tag_id AS universal_tag_form,
        f.sap_id as sap_id,
        f.linked_main_form,
        f.assigned_users,
        s.site_name,
        p.plant_name,
        d.department_name,
        l.location_name AS machine_name,
        su.subresource_name,
        li.line_name,
        mt.material_type AS sku_name,
        at.time_difference,
        at.title,
        at.description,
        at.tag_value,
        CONCAT(u3.firstname, ' ', u3.lastname) AS approved_by,
        ans.fvf_main_ans_id as answer_id,
        ans.fvf_section_id as section_id,
        ans.fvf_section_name as section_name,
        ans.fvf_main_field_id as question_id,
        ans.fvf_main_field_name as question_name,
        ans.fvf_main_field_type as question_type,
        ans.user_id,
        ans.answer,
        ans.answer_remark,
        ans.answer_image,
        ans.fvf_main_field_option_id as question_option_id,
        ans.answer_option_value,
        ans.is_nc_marked,
        ans.nc_remark,
        ans.task_status,
        ans.task_responsibility_id,
        ans.task_target_date,
        ans.task_assigned_at,
        ans.task_completion_at,
        ans.task_completion_image,
        ans.section_repeat_id,
        ans.linked_mainaudit_id,
        ans.is_hide_question,
        ans.answer_attachment,
        ans.is_remark_checked,
        ans.workflow_userids,
        ans.task_remark,
        ans.is_draft_answer,
        ans.created_at,
        CONCAT(u.firstname, ' ', u.lastname) AS user_name,
        CONCAT(u2.firstname, ' ', u2.lastname) AS task_responsibility_name,
        mf.global_tag_id as question_tag_id,
        mf.universal_tag_id as universal_tag_question,
        mf.fvf_main_question_specification_fifth,
        sec.assigned_tag_id as section_tag_id,
        sec.universal_tag_id as universal_tag_section,
        opt.fvf_main_op_quest_answer,
        opt.ans_opt_question_id,
        opt.opt_question_id,
        opt.opt_question_name,
        opt.answer_type,
        au.assigned_user_emails,
        u.email,
        u.employee_id
    FROM form_via_form_main_audits a
    LEFT JOIN modules m ON a.module_id = m.module_id
    LEFT JOIN form_via_form_main_forms f ON a.fvf_main_form_id = f.fvf_main_form_id
    LEFT JOIN sites s ON a.site_id = s.site_id
    LEFT JOIN plants p ON a.plant_id = p.plant_id
    LEFT JOIN departments d ON a.area_id = d.department_id
    LEFT JOIN locations l ON l.location_id = a.resource_id
    LEFT JOIN subresources su ON a.subresource_id = su.subresource_id
    LEFT JOIN `lines` li ON a.line_id = li.line_id
    LEFT JOIN material_types mt ON a.sku_id = mt.materialtype_id
    LEFT JOIN ank_trigger_push_notification at ON a.alarm_notification_Id = at.id
    LEFT JOIN form_via_form_main_audit_answers ans ON a.fvf_main_audit_id = ans.fvf_main_audit_id
    LEFT JOIN users u ON u.user_id = ans.user_id
    LEFT JOIN users u2 ON u2.user_id = ans.task_responsibility_id
    LEFT JOIN form_via_form_main_fields mf ON mf.fvf_main_field_id = ans.fvf_main_field_id
    LEFT JOIN form_via_form_main_sections sec ON sec.fvf_section_id = ans.fvf_section_id
    LEFT JOIN form_via_form_main_opt_quest_audits opt ON opt.fvf_main_ans_id = ans.fvf_main_ans_id
    LEFT JOIN au ON au.fvf_main_form_id = a.fvf_main_form_id
    LEFT JOIN users u3 ON u3.user_id = a.approver_id
    WHERE a.fvf_main_audit_id = ? AND a.fvf_main_audit_id IS NOT NULL AND ans.created_at IS NOT NULL
    ";

        return $this->db->query($sql, [$latest_audit_id, $latest_audit_id])->result_array();
    }

    
    protected function get_options_data($question_option_id)
    {
        if (empty($question_option_id)) {
            return ['opt_questionname' => '', 'question_option_value' => '', 'question_option_name' => ''];
        }

        $sql = "SELECT fvf_main_field_option_id as question_option_id, fvf_main_field_option_name as opt_questionname, fvf_main_field_option_value as question_option_value, fvf_main_field_option_name as question_option_name FROM form_via_form_main_field_options WHERE fvf_main_field_option_id = ? LIMIT 1";
        $q = $this->db->query($sql, [$question_option_id]);
        $row = $q->row_array();

        if (empty($row)) {
            return ['opt_questionname' => '', 'question_option_value' => '', 'question_option_name' => ''];
        }
        return $row;
    }

    protected function get_options_data_multiple($question_option_id_csv)
    {
        // Expecting CSV like "1,2,3"
        $ids = array_filter(array_map('trim', explode(',', $question_option_id_csv)), function($v) { return $v !== ''; });
        if (empty($ids)) {
            return [['question_option_id' => -10000, 'opt_questionname' => '', 'question_option_value' => '', 'question_option_name' => '']];
        }

        // Use where_in
        $this->db->select("fvf_main_field_option_id as question_option_id, fvf_main_field_option_name as opt_questionname, fvf_main_field_option_value as question_option_value, fvf_main_field_option_name as question_option_name");
        $this->db->from('form_via_form_main_field_options');
        $this->db->where_in('fvf_main_field_option_id', $ids);
        $q = $this->db->get();
        $result = $q->result_array();

        if (empty($result)) {
            return [['question_option_id' => -10000, 'opt_questionname' => '', 'question_option_value' => '', 'question_option_name' => '']];
        }
        return $result;
    }

    protected function get_shift_data($company_id)
    {
        if (empty($company_id)) return [];

        $sql = "SELECT t2.shift_id, t2.shift_name, t1.hour_start_time, t1.hour_end_time, t1.npa_start_time, t1.npa_end_time, t1.shift_hours FROM tbl_shift_hours AS t1 LEFT JOIN tbl_shift AS t2 ON t1.shift_id = t2.shift_id WHERE t2.company_id = ? AND t2.deleted_at = '0000-00-00 00:00:00' ORDER BY t2.shift_id ASC, CAST(t1.shift_hours AS UNSIGNED) ASC";
        $q = $this->db->query($sql, [$company_id]);
        return $q->result_array();
    }

    protected function insert_fvf_combined_data(array $data_to_insert)
    {
        // $fvfCombinedTable = "fvf_combined_product";
        $fvfCombinedTable = "fvf_combined";

        if (empty($data_to_insert)) {
            //echo "No data to insert." . PHP_EOL;
            log_message('info', "FVF_Combined: No data to insert.");
            return;
        }

        // Normalize keys across all rows: CI insert_batch requires consistent keys
        $all_keys = [];
        foreach ($data_to_insert as $row) {
            $all_keys = array_unique(array_merge($all_keys, array_keys($row)));
        }

        $normalized = [];
        foreach ($data_to_insert as $row) {
            $r = [];
            foreach ($all_keys as $k) {
                $r[$k] = array_key_exists($k, $row) ? $row[$k] : null;
            }
            $normalized[] = $r;
        }

        // Insert in batches
        $batch_size = 500;
        $chunks = array_chunk($normalized, $batch_size);
        foreach ($chunks as $chunk) {
            $this->db->trans_start();
            $this->db->insert_batch($fvfCombinedTable, $chunk);
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Insert batch failed');
            }
            //echo "Inserted " . count($chunk) . " records successfully." . PHP_EOL;
            log_message('info', "FVF_Combined: Inserted " . count($chunk) . " records successfully.");
        }
    }

    // Utility: convert time (HH:MM:SS or H:M or seconds) to seconds
    protected function time_to_seconds($val)
    {
        if (is_numeric($val)) return (int)$val;
        if (empty($val)) return 0;

        // If it's already in H:i:s
        $parts = explode(':', $val);
        if (count($parts) === 3) {
            return ((int)$parts[0])*3600 + ((int)$parts[1])*60 + ((int)$parts[2]);
        } elseif (count($parts) === 2) {
            return ((int)$parts[0])*3600 + ((int)$parts[1])*60;
        }

        // Try to parse via strtotime (will return seconds since epoch) - use only time part
        $t = strtotime($val);
        if ($t !== false) {
            return (int)date('H', $t)*3600 + (int)date('i', $t)*60 + (int)date('s', $t);
        }

        return 0;
    }

    function getCronJobData_get()
    {
        $this->db->select("j.*");
        $this->db->from("jobs j");
        $this->db->where("j.job_type", "manage_fvf_combined");
        $this->db->where("j.status !=", "done");

        // time filter: last 12 hours only
        $this->db->where("j.created_at >=", date('Y-m-d H:i:s', strtotime('-12 hours')));
        $this->db->where("j.created_at <", date('Y-m-d H:i:s'));

        $this->db->order_by("j.id", "desc");
        $query = $this->db->get();

        $data =  $query->result_array();
      
        foreach($data as $record)
        {
            $payload = json_decode($record['payload'], true);   
            $jobId = $record['id'];
            $auditId = $payload['audit_id'];
            $apiUrl = $payload['api_url'];
            $url = $apiUrl;
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            // EXECUTE:
            $result = curl_exec($curl);

            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                echo "Curl error = ".$error_msg."\n";
                //die;
            }
            
            if($result)
            {
                $this->db->where('id', $jobId)->update('jobs', [
                    'status' => 'done',
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }
        }
    }

    //@mitesh@13022026
    function getMissedAudits()
    {
        $moduleDepartment = 2; //For PQCS on Hero
        // $moduleDepartment = 0; //For Testing only
        
        $query = "with cte1 AS  
                (
                SELECT fvf_main_audit_id AS  auditid1 FROM form_via_form_main_audits a
                WHERE a.module_id IN (SELECT module_id FROM modules WHERE module_department = {$moduleDepartment}
                    AND deleted_at = 0 AND module_id != 145 AND deleted_at = 0)
                AND a.deleted_at = 0
                ),
                
                cte2 AS 
                (
                SELECT distinct audit_id AS auditid2 FROM fvf_combined fc
                WHERE module_id IN (SELECT module_id FROM modules WHERE module_department = {$moduleDepartment}
                    AND deleted_at = 0 AND module_id != 145 AND deleted_at = 0)
                AND fc.deleted_at = 0 
                )
                
                SELECT * FROM cte1 
                LEFT JOIN cte2 ON cte1.auditid1 = cte2.auditid2
                WHERE cte2.auditid2 IS null ORDER BY cte1.auditid1 DESC";

        $query = $this->db->query($query);
        return $query->result_array();
    }
    
}
