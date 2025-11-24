<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ManageFvfCombined extends REST_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    /*--------------------------------------------------------------
     * ENTRY POINT
     *--------------------------------------------------------------*/
    public function run_get($audit_id)
    {
        try {
            $this->process_audits([$audit_id]);
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }

    /*--------------------------------------------------------------
     * MAIN PROCESS LOGIC
     *--------------------------------------------------------------*/
    protected function process_audits(array $audit_ids)
    {
        $index = 0;

        while ($index < count($audit_ids)) {

            $audit_id = (int)$audit_ids[$index];

            $this->delete_existing_data($audit_id);

            $module_id = $this->get_module_id($audit_id);
            log_message('info', "Processing Audit: {$audit_id}, Module: {$module_id}");

            $audit_data = $this->get_audit_data($audit_id);

            if (empty($audit_data)) {
                log_message('info', "No audit data for {$audit_id}");
                $index++;
                continue;
            }

            // Add NC audit if exists
            $nc_audit_id = $audit_data[0]['nc_audit_id'] ?? null;
            if (!empty($nc_audit_id)) {
                $audit_ids[] = (int)$nc_audit_id;
            }

            /*----------------------------------------------
             * MERGE OPTIONS
             *----------------------------------------------*/
            $rows_to_insert = [];

            foreach ($audit_data as $row) {

                $q_option_id = $row['question_option_id'] ?? '';

                if ($q_option_id === '') {
                    // No option — use default
                    $rows_to_insert[] = array_merge($row, $this->default_option());
                    continue;
                }

                if (strpos($q_option_id, ',') !== false) {
                    // Multiple
                    foreach ($this->get_options_data_multiple($q_option_id) as $opt) {
                        $rows_to_insert[] = array_merge($row, $opt);
                    }
                } else {
                    // Single
                    $opt = $this->get_options_data($q_option_id);
                    $rows_to_insert[] = array_merge($row, $opt);
                }
            }

            /*----------------------------------------------
             * MERGE SHIFT DATA
             *----------------------------------------------*/
            foreach ($rows_to_insert as &$r) {
                $r = $this->apply_shift($r);
            }
            unset($r);

            /*----------------------------------------------
             * INSERT BATCH
             *----------------------------------------------*/
            $this->insert_fvf_combined_data($rows_to_insert);

            $index++;
        }
    }

    /*--------------------------------------------------------------
     * DELETE EXISTING DATA
     *--------------------------------------------------------------*/
    protected function delete_existing_data($audit_id)
    {
        $this->db->where('audit_id', $audit_id);
        $this->db->delete('fvf_combined');

        log_message('info', "Deleted for audit_id {$audit_id}, Affected: " . $this->db->affected_rows());
    }

    /*--------------------------------------------------------------
     * GET MODULE ID
     *--------------------------------------------------------------*/
    protected function get_module_id($audit_id)
    {
        return $this->db
            ->select('module_id')
            ->from('form_via_form_main_audits')
            ->where('fvf_main_audit_id', $audit_id)
            ->get()
            ->row('module_id');
    }

    /*--------------------------------------------------------------
     * MAIN AUDIT DATA QUERY
     *--------------------------------------------------------------*/
    protected function get_audit_data($audit_id)
    {
        $query = $this->db->query($this->audit_query(), [$audit_id, $audit_id]);
        return $query->result_array();
    }

    /* HUGEEEE QUERY KEPT SEPARATE FOR CLEAN LOOK */
    protected function audit_query()
    {
        return <<<SQL
        SELECT ...
        SQL;
    }

    /*--------------------------------------------------------------
     * OPTION HELPERS
     *--------------------------------------------------------------*/
    protected function default_option()
    {
        return [
            'question_option_id'    => '',
            'opt_questionname'       => '',
            'question_option_value'  => '',
            'question_option_name'   => ''
        ];
    }

    protected function get_options_data($id)
    {
        return $this->db->select("
                fvf_main_field_option_id AS question_option_id,
                fvf_main_field_option_name AS opt_questionname,
                fvf_main_field_option_value AS question_option_value,
                fvf_main_field_option_name AS question_option_name
            ")
            ->where('fvf_main_field_option_id', $id)
            ->get('form_via_form_main_field_options')
            ->row_array() ?: $this->default_option();
    }

    protected function get_options_data_multiple($csv)
    {
        $ids = array_filter(explode(',', $csv));

        if (empty($ids)) {
            return [$this->default_option()];
        }

        return $this->db->select("
                    fvf_main_field_option_id AS question_option_id,
                    fvf_main_field_option_name AS opt_questionname,
                    fvf_main_field_option_value AS question_option_value,
                    fvf_main_field_option_name AS question_option_name
                ")
                ->where_in('fvf_main_field_option_id', $ids)
                ->get('form_via_form_main_field_options')
                ->result_array();
    }

    /*--------------------------------------------------------------
     * SHIFT MAPPING
     *--------------------------------------------------------------*/
    protected function apply_shift($row)
    {
        $company_id = $row['company_id'] ?? null;
        if (!$company_id) return $row;

        $shifts = $this->get_shift_data($company_id);
        if (!$shifts) return $row;

        $seconds = $this->to_seconds($row['created_at'] ?? '');

        foreach ($shifts as $shift) {
            $start = $this->to_seconds($shift['hour_start_time']);
            $end   = $this->to_seconds($shift['hour_end_time']);

            // midnight cross
            if ($start > $end) {
                if ($seconds >= $start || $seconds <= $end) {
                    return $this->assign_shift($row, $shift);
                }
            }
            // normal shift
            else {
                if ($seconds >= $start && $seconds <= $end) {
                    return $this->assign_shift($row, $shift);
                }
            }
        }

        return $row;
    }

    protected function assign_shift($row, $shift)
    {
        $row['shift_id'] = $shift['shift_id'];
        $row['shift_name'] = $shift['shift_name'];
        return $row;
    }

    protected function get_shift_data($company_id)
    {
        return $this->db->query("
            SELECT t2.shift_id, t2.shift_name, t1.hour_start_time, t1.hour_end_time
            FROM tbl_shift_hours t1
            LEFT JOIN tbl_shift t2 ON t2.shift_id = t1.shift_id
            WHERE t2.company_id = ?
              AND t2.deleted_at = '0000-00-00 00:00:00'
            ORDER BY t2.shift_id ASC
        ", [$company_id])->result_array();
    }

    /*--------------------------------------------------------------
     * FINAL INSERT
     *--------------------------------------------------------------*/
    protected function insert_fvf_combined_data(array $rows)
    {
        if (!$rows) return;

        // Normalize keys for insert_batch
        $keys = array_keys(call_user_func_array('array_merge', $rows));

        $normalized = [];
        foreach ($rows as $r) {
            $normalized[] = array_replace(array_fill_keys($keys, null), $r);
        }

        foreach (array_chunk($normalized, 500) as $chunk) {

            $this->db->trans_start(TRUE);
            $this->db->insert_batch('fvf_combined', $chunk);
            $this->db->trans_complete();

            log_message('info', "Inserted: " . count($chunk));
        }
    }

    /*--------------------------------------------------------------
     * UTIL: TIME TO SECONDS
     *--------------------------------------------------------------*/
    protected function to_seconds($val)
    {
        if (!$val) return 0;
        $t = strtotime($val);
        if (!$t) return 0;
        return (int)date('H', $t)*3600 + (int)date('i', $t)*60 + (int)date('s', $t);
    }
}
