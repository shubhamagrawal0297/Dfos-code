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
        if ($this->input->get('format') === 'json') {
            $this->runWithJsonResponse($audit_id);
            return;
        }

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

    //@mitesh@24092026#ManageSupervisorJobsJson
    private function runWithJsonResponse($audit_id)
    {
        $audit_id = (int) $audit_id;
        if (!$this->auditIdExists($audit_id)) {
            $this->sendJsonResponse(false, 'This audit ID is not valid.');
            return;
        }

        try {
            $ok = $this->process_audits([$audit_id]);
            if ($ok) {
                log_message('info', "FVF_Combined: Success - Job with {$audit_id} executed successfully");
                $this->sendJsonResponse(true, 'Audit ID ' . $audit_id . ' processed successfully.');
                return;
            }
            $this->sendJsonResponse(false, 'Unable to process audit ID ' . $audit_id . '.');
        } catch (Exception $e) {
            log_message('info', "FVF_Combined: Error: " . $e->getMessage());
            $this->sendJsonResponse(false, 'Unable to process audit ID ' . $audit_id . '.');
        }
    }

    private function auditIdExists($audit_id)
    {
        if ($audit_id < 1) {
            return false;
        }

        $row = $this->db->query(
            'SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_audit_id = ? LIMIT 1',
            array($audit_id)
        )->row();

        return $row !== null;
    }

    private function sendJsonResponse($success, $message)
    {
        header('Content-Type: application/json');
        echo json_encode(array(
            'success' => (bool) $success,
            'message' => $message,
        ));
        die;
    }

    //@mitesh@13022026
    public function processMissedAudits_get()
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '-1');

            if (!is_cli()) {
                $this->startMissedAuditsFromHttp();
                return;
            }

            $this->processAllMissedAudits();
        } catch (Throwable $e) {
            $this->missedAuditsProgress()->markMissedAuditsFailed($e->getMessage());
            log_message('error', 'FVF_Combined Error: ' . $e->getMessage());
            echo "Error: " . $e->getMessage();
            die;
        }
    }

    private function startMissedAuditsFromHttp()
    {
        if ($this->missedAuditsProgress()->isMissedAuditsRunActive()) {
            $existing = $this->missedAuditsProgress()->getMissedAuditsRun();
            $running = isset($existing['total']) ? (int) $existing['total'] : 0;
            if ($running > 0) {
                echo "Missed audits found: {$running}. Processing already running. Track progress on Manage Supervisor Jobs.";
                die;
            }
            echo "Missed audits processing is already running. Track progress on Manage Supervisor Jobs.";
            die;
        }

        if (!$this->missedAuditsProgress()->markMissedAuditsStarted(array())) {
            echo "Unable to save missed audits status.";
            die;
        }
        if (!$this->startMissedAuditsCli()) {
            $this->missedAuditsProgress()->markMissedAuditsFailed('Unable to start missed audits processing.');
            echo "Unable to start missed audits processing.";
            die;
        }

        log_message('info', 'FVF_Combined: Missed audits lookup started in the background.');
        echo "Missed audits run started. Status stays under the button and updates as each audit is written to FVF Combined.";
        die;
    }

    private function processAllMissedAudits()
    {
        $lock = $this->acquireMissedAuditsLock();
        if ($lock === null) {
            echo "Missed audits processing is already running.\n";
            die;
        }

        $progress = $this->missedAuditsProgress();
        $progress->markMissedAuditsStarted(array());
        $progress->setMissedAuditsPid(getmypid());

        $limit = $this->missedAuditsBatchLimit();
        if ($limit === null) {
            $this->processListedMissedAudits();
            return;
        }

        $this->processMissedAuditsInBatches($limit);
    }

    private function processMissedAuditsInBatches($limit)
    {
        $beforeId = 0;
        $found = 0;
        $written = 0;
        $limit = (int) $limit;
        while ($limit < 1 || $found < $limit) {
            $batch = $this->nextMissedAuditBatch($beforeId);
            if ($batch['scanned_until'] < 1) {
                break;
            }

            $beforeId = $batch['scanned_until'];
            $ids = $this->capMissedAuditIds($batch['ids'], $found, $limit);
            if (empty($ids)) {
                $this->missedAuditsProgress()->markMissedAuditsScan($beforeId, $found, $written, 0);
                continue;
            }

            foreach ($ids as $auditId) {
                $found++;
                $written = $this->writeOneMissedAudit($auditId, $beforeId, $found, $written);
            }
        }

        $this->finishMissedAuditsRun($found, $written);
    }

    private function capMissedAuditIds(array $ids, $found, $limit)
    {
        $limit = (int) $limit;
        if ($limit < 1) {
            return $ids;
        }

        $remaining = $limit - (int) $found;
        if ($remaining < 1) {
            return array();
        }
        if (count($ids) <= $remaining) {
            return $ids;
        }

        return array_slice($ids, 0, $remaining);
    }

    private function processListedMissedAudits()
    {
        $auditIds = $this->missedAuditIds();
        if (empty($auditIds)) {
            $this->missedAuditsProgress()->markMissedAuditsNone();
            echo "No missed audits found";
            return;
        }

        $found = count($auditIds);
        $written = 0;
        foreach ($auditIds as $auditId) {
            $written = $this->writeOneMissedAudit($auditId, $auditId, $found, $written);
        }
        $this->finishMissedAuditsRun($found, $written);
    }

    private function writeOneMissedAudit($auditId, $reachedAuditId, $found, $written)
    {
        $auditId = (int) $auditId;
        $progress = $this->missedAuditsProgress();
        $progress->markMissedAuditsScan($reachedAuditId, $found, $written, $auditId);
        if (!$this->process_audits(array($auditId))) {
            log_message('error', 'FVF_Combined: Failed audit_id=' . $auditId);
            echo "Failed audit {$auditId}\n";
            return $written;
        }

        $written++;
        $progress->markMissedAuditsScan($reachedAuditId, $found, $written, 0);
        log_message('info', 'FVF_Combined: Processed audit_id=' . $auditId . ' (' . $written . '/' . $found . ')');
        echo "Processed audit {$auditId} ({$written}/{$found})\n";
        return $written;
    }

    private function finishMissedAuditsRun($found, $written)
    {
        if ((int) $found < 1) {
            $this->missedAuditsProgress()->markMissedAuditsNone();
            log_message('info', 'No missed audits found');
            echo "No missed audits found";
            return;
        }

        $this->missedAuditsProgress()->markMissedAuditsDone();
        log_message('info', "FVF_Combined: Missed audits run finished ({$written}/{$found})");
        echo "All missed audits are processed ({$written}/{$found})";
    }

    private function acquireMissedAuditsLock()
    {
        $path = $this->missedAuditsProgress()->missedAuditsStateDir() . '/run.lock';
        $handle = fopen($path, 'c');
        if (!$handle) {
            return null;
        }
        if (!flock($handle, LOCK_EX | LOCK_NB)) {
            fclose($handle);
            return null;
        }

        return $handle;
    }

    private function missedAuditsProgress()
    {
        $this->load->model('settings/ManageFvfCombinedJobsModel', 'fvfJobs');
        return $this->fvfJobs;
    }

    private function missedAuditIds()
    {
        $missedAudits = $this->getMissedAudits();
        if (empty($missedAudits)) {
            return array();
        }

        return array_values(array_filter(array_map('intval', array_column($missedAudits, 'audit_id'))));
    }

    private function missedAuditsBatchLimit()
    {
        $sql = $this->compactSql($this->resolveMissedAuditsSql());
        $standard = $this->compactSql($this->optimizedMissedAuditsSql());
        if ($sql === $standard) {
            return 0;
        }
        if (strpos($sql, $standard . ' limit ') !== 0) {
            return null;
        }

        $limit = (int) trim(substr($sql, strlen($standard) + 7));
        return $limit > 0 ? $limit : null;
    }

    private function compactSql($sql)
    {
        $sql = strtolower((string) $sql);
        $sql = preg_replace('/\s+/', ' ', $sql);
        return trim((string) $sql);
    }

    private function nextMissedAuditBatch($beforeId)
    {
        $beforeId = (int) $beforeId;
        $this->db->select('fvf_main_audit_id AS audit_id');
        $this->db->from('form_via_form_main_audits');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if ($beforeId > 0) {
            $this->db->where('fvf_main_audit_id <', $beforeId);
        }
        $this->db->order_by('fvf_main_audit_id', 'DESC');
        $this->db->limit(200);
        $rows = $this->db->get()->result_array();
        if (empty($rows)) {
            return array('scanned_until' => 0, 'ids' => array());
        }

        $windowIds = array();
        foreach ($rows as $row) {
            $windowIds[] = (int) $row['audit_id'];
        }

        return array(
            'scanned_until' => min($windowIds),
            'ids' => $this->missedIdsInWindow($windowIds),
        );
    }

    private function missedIdsInWindow(array $windowIds)
    {
        $windowIds = array_values(array_filter(array_map('intval', $windowIds)));
        if (empty($windowIds)) {
            return array();
        }

        $sql = 'SELECT a.fvf_main_audit_id AS audit_id
            FROM form_via_form_main_audits a
            WHERE a.fvf_main_audit_id IN (' . implode(',', $windowIds) . ')
            AND a.deleted_at = ?
            AND EXISTS (
                SELECT 1
                FROM form_via_form_main_audit_answers ans
                WHERE ans.fvf_main_audit_id = a.fvf_main_audit_id
                  AND ans.deleted_at = ?
            )
            AND NOT EXISTS (
                SELECT 1
                FROM fvf_combined c
                WHERE c.audit_id = a.fvf_main_audit_id
                  AND c.deleted_at = ?
            )
            ORDER BY a.fvf_main_audit_id DESC';
        $rows = $this->db->query($sql, array(
            '0000-00-00 00:00:00',
            '0000-00-00 00:00:00',
            '0000-00-00 00:00:00',
        ))->result_array();

        return array_values(array_filter(array_map('intval', array_column($rows, 'audit_id'))));
    }

    private function startMissedAuditsCli()
    {
        if (!function_exists('exec')) {
            return false;
        }

        $php = is_executable('/usr/bin/php') ? '/usr/bin/php' : 'php';
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'on' : 'off';
        $dir = $this->missedAuditsProgress()->missedAuditsStateDir();
        $logFile = $dir . '/cli.log';
        $lockFile = $dir . '/run.lock';
        if (!$this->ensureWritableStateFile($logFile) || !$this->ensureWritableStateFile($lockFile)) {
            return false;
        }

        $command = 'cd ' . escapeshellarg(rtrim(FCPATH, '/'))
            . ' && HTTP_HOST=' . escapeshellarg($host)
            . ' HTTPS=' . escapeshellarg($https)
            . ' REQUEST_URI=' . escapeshellarg('/nesa/')
            . ' REQUEST_METHOD=GET '
            . escapeshellarg($php)
            . ' index.php api/v3/job-worker/ManageFvfCombined/processMissedAudits'
            . ' >> ' . escapeshellarg($logFile)
            . ' 2>&1 < /dev/null & echo $!';
        $output = array();
        $code = 1;
        exec($command, $output, $code);
        $pid = isset($output[0]) ? (int) $output[0] : 0;
        if ($code !== 0 || $pid < 2) {
            return false;
        }

        $this->missedAuditsProgress()->setMissedAuditsPid($pid);
        usleep(400000);
        return is_dir('/proc/' . $pid);
    }

    private function ensureWritableStateFile($path)
    {
        if (is_file($path) && !is_writable($path)) {
            @unlink($path);
        }
        if (!is_file($path)) {
            $handle = @fopen($path, 'c');
            if (!$handle) {
                return false;
            }
            fclose($handle);
        }
        @chmod($path, 0666);

        return is_writable($path);
    }

    protected function process_audits(array $audit_ids)
    {
        $this->db->trans_begin(); // ✅ Start ONE global transaction
        try {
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

                        //@mitesh@17032026#FvfCombinedCheckboxAnsType-Option id should be passed in comma seperated only, instead of creating seperate row in fvf_combined
                        /*
                        //@mitesh@25032026 - Commented below lines of code
                        if($row['question_type'] == 'Checkbox'){
                            $optionIds = implode(',', array_column($options_list, 'question_option_id'));
                            $row['question_option_id'] = $optionIds;
                            $row['answer_option_value'] = $optionIds;
                            $data_to_insert[] = $row;
                        }
                        else
                        {
                            foreach ($options_list as $opt) {
                                $merged = array_merge($row, $opt);
                                $data_to_insert[] = $merged;
                            }
                        }
                        */
                        foreach ($options_list as $opt) {
                            $merged = array_merge($row, $opt);
                            $merged['answer'] = $opt['opt_questionname'];//@mitesh@25032026#Answer should be same single and not in comma seperated and its value should be same as option id's value
                            $merged['answer_option_value'] = $opt['question_option_id'];//@mitesh@25032026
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
                    $d['called_from'] = 'product';//@mitesh@03042026
                    $d['entry_date'] = date('Y-m-d H:i:s');//@mitesh@03042026
                    
                    if($created_at && $company_id) //@mitesh@08052026#$company_id added is if condtion as if company id not found then it cause error 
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
            // ✅ Commit once everything is done
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                log_message('error', 'FVF_Combined: Transaction failed');
                return false;
            }

            $this->db->trans_commit();
            return true;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'FVF_Combined Exception: ' . $e->getMessage());
            return false;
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

            $this->db->where('audit_id', $audit_id);
            $this->db->delete($fvfCombinedTable);
            $affected = $this->db->affected_rows();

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
        ans.updated_at,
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
        sec.fvf_section_name as section_name,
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
        ans.is_na,
        ans.is_rnc,
        ans.question_repeat_id,
        CONCAT(u.firstname, ' ', u.lastname) AS user_name,
        CONCAT(u2.firstname, ' ', u2.lastname) AS task_responsibility_name,
        mf.global_tag_id as question_tag_id,
        mf.universal_tag_id as universal_tag_question,
        mf.fvf_main_question_specification_fifth,
        sec.assigned_tag_id as section_tag_id,
        sec.universal_tag_id as universal_tag_section,
        opt.fvf_main_op_quest_answer,
        opt.fvf_main_op_quest_answer_remark,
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
            $this->db->insert_batch($fvfCombinedTable, $chunk);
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
        $isManual = $this->input->get('is_manual')?1:0;
        $this->db->select("j.*");
        $this->db->from("jobs j");
        if(!$isManual)
        {
            $this->db->where("j.job_type", "manage_fvf_combined");
            // time filter: last 12 hours only
            $this->db->where("j.created_at >=", date('Y-m-d H:i:s', strtotime('-12 hours')));
            $this->db->where("j.created_at <", date('Y-m-d H:i:s'));
        }
        $this->db->where("j.status !=", "done");
        $this->db->order_by("j.id", "desc");
        if($isManual)
        {
            $this->db->limit(100);
        }
        $query = $this->db->get();
        $data =  $query->result_array();

        if(empty($data))
        {
            echo "No jobs to process.";
            die;
        }

        echo "Processing " . count($data) . " jobs.";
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
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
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

        echo "All jobs processed.";
        die;
    }

    //@mitesh@13022026
    function getMissedAudits()
    {
        /*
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
        */
        
        /*
        //@mitesh@17022026#QuerySharedByShivam - To process is_remark_checked issue audits
        $query = "SELECT t1.fvf_main_audit_id as auditid1
            FROM form_via_form_main_audit_answers t1
            LEFT JOIN fvf_combined t2 ON t1.fvf_main_ans_id = t2.answer_id
            WHERE t1.fvf_main_audit_id IN 
            (159058,166723,159019,163613,172824,182539,197517,158329,158335,169256,179914,181115,196125,156561,157456,162050,176819,181594,196366,200503,201610,158727,158792,135344,145409,146196,156277,166801,166836,174092,176370,181126,185399,201029,205717,165556,174390,193312,162454,163218,182972,121922,126095,179243,195491,191456,158204,180268,187541,188289,192415,192265,202284,184174,123084,166353,168599,184451,184737,193244,201054,148821,153696,166671,174028,188270,166349,107106,118184,135354,135375,158816,168622,175491,177146,183930,184447,189686,190850,191180,205376,184207,186568,188577,138409,158785,167307,170482,184268,145796,161307,162539,176677,184595,160559,191419,166719,177171,177175,177455,186438,188218,188958,158423,167419,192264,203583,149126,149111,149327,160681,159392,166776,167506,173549,181614,181791,184766,188770,192942,201238,203587,178018,179340,184618,187108,189990,191215,202617,155319,181106,189467,203443,205807,127264,137976,167428,167548,191571,203431,172836,181074,201051,184753,158193,158192,176574,178907,190024,191487,158794,168621,173224,195549,195952,115950,137233,147044,163720,186878,174901,203016,197747,158748,164323,178948,179643,146517,159380,159677,181759,188824,191431,197763,200535,157886,167851,168433,168259,180579,193979,200854,172975,156365,163492,168662,173223,177332,180090,204438,203727,164643,180830,187765,204083,157987,167449,189936,205375,182013,193724,193206,103654,157871,188455,192044,180103,204925,146632,147061,147725,147759,148204,149186,156641,157696,157645,157703,162868,165227,170513,173877,173855,173875,180925,188005,188814,190059,191441,199126,177110,185614,204004,159403,162618,176391,163563,163830,177589,177279,204651,162514,168767,162506,194796,119218,186484,186464,192802,193615,204741,204692,195239,174464,176474,185775,187580,188304,189179,201461,160991,168616,201501,166110,188512,200085,203634,177359,161163,172611,185393,188999,192996,200022,146200,166026,176128,176131,205736,137851,157896,178895,186463,188478,194524,206129,159932,162405,172847,180853,158168,162752,175605,181502,202467,149046,157739,179941,192345,201786,170876,206033,155538,161699,165142,177127,181061,187088,197914,199149,204284,178543,178552,147612,164751,175753,177503,178979,180834,185505,196382,156612,159116,159163,159428,174647,177335,181622,186317,195150,199647,206064,159085,159422,159614,175231,177097,178915,188609,190147,141837,162447,199602,199897,146512,148576,157286,169853,177345,161719,167440,180836,199616,205364,173267,156295,159767,161575,167578,167597,178010,181076,186412,187197,189318,196058,197019,148277,164132,176540,178387,181301,182580,189446,193826,201237,168260,190875,191605,159707,166451,171168,178461,179333,182761,190895,191727,197840,198157,203132,148334,163501,164133,177759,180891,184225,203074,204509,166706,181206,188676,194281,186261,204730,168280,191996,174953,188265,158177,174402,179926,200082,181520,158454,159099,159361,159390,161149,161200,163526,164780,165593,166354,166485,174489,188238,188614,188501,188286,194508,197907,202621,177769,170457,176098,158167,176348,176054,202772,168601,178380,147989,170454,174526,182173,195799,197095,205895,179931,181652,182857,185870,188062,188964,202947,203080,168322,171829,178055,182915,189628,197959,204984,190865,163591,174940,180288,186088,147743,161016,162211,169900,182151,182841,186698,186831,128225,157900,170429,190851,197567,159373,192648,160414,160718,190866,177342,199263,170281,181305,182256,165739,166356,178377,174918,165485,175457,177100,177109,177128,178417,179292,201977,195579,165082,192096,170467,195755,158712,148618,176084,136689,136704,182091,155735,166734,123077,146192,157295,157383,157454,182213,158526,159635,159389,180575,181607,185623,202780,204682,166717,189182,193663,181546,159670,163313,165530,200495,195490,181322,181119,194475,148575,165506,165694,183218,189947,193630,188073,182137,119419,188296,134579,186281,162582,174274,182758,184712,197261,165964,200070,185411,189256,190526,176675,178386,185627,185822,166691,186853,162775,169194,185636,190588,193714,195532,202874,181744,188761,189050,189194,187546,187773,201026,161890,162824,164743,184782,133557,178563,201643,187784,188076,188078,166280,166702,187056,196061,166335,165954,182054,173148,176787,166244,176053,176542,203656,203666,203681,177134,174026,188320,182585,186978,186861,188381,188474)
            AND t1.is_nc_marked = 1
            AND t1.is_remark_checked != t2.is_remark_checked
            LIMIT 500
        ";
        */

        //@mitesh@17022026#CustomQueryTable
        $sql = $this->resolveMissedAuditsSql();
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    private function resolveMissedAuditsSql()
    {
        $custom = $this->Sitefunction->fetchDataSingleRow('custom_query', array('id' => 1));
        $sql = '';
        if ($custom && !empty($custom->query_string)) {
            $sql = (string) $custom->query_string;
        }

        if ($sql === '' || $this->isSlowMissedAuditsCte($sql)) {
            return $this->optimizedMissedAuditsSql();
        }

        return $sql;
    }

    private function isSlowMissedAuditsCte($sql)
    {
        return stripos($sql, 'WITH cte1') !== false;
    }

    private function optimizedMissedAuditsSql()
    {
        return "SELECT a.fvf_main_audit_id AS audit_id
FROM form_via_form_main_audits a
WHERE a.deleted_at = '0000-00-00 00:00:00'
AND EXISTS (
    SELECT 1
    FROM form_via_form_main_audit_answers ans
    WHERE ans.fvf_main_audit_id = a.fvf_main_audit_id
      AND ans.deleted_at = '0000-00-00 00:00:00'
)
AND NOT EXISTS (
    SELECT 1
    FROM fvf_combined c
    WHERE c.audit_id = a.fvf_main_audit_id
      AND c.deleted_at = '0000-00-00 00:00:00'
)
ORDER BY a.fvf_main_audit_id DESC";
    }
    
}
