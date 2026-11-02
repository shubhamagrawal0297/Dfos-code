<?php
defined('BASEPATH') or exit('No direct script access allowed');

//@mitesh@22092026#ManageFvfCombinedJobs
class ManageFvfCombinedJobsModel extends CI_Model
{
    protected $table = 'jobs';

    const JOB_TYPES = array('manage_fvf_combined', 'manage_fvf_schedule_combined');
    const RERUN_STATUSES = array('failed', 'done');
    const STATUSES = array('pending', 'processing', 'queued', 'done', 'failed', 'unknown');

    public function getById($jobId)
    {
        return $this->db
            ->where('id', (int) $jobId)
            ->where_in('job_type', self::JOB_TYPES)
            ->get($this->table)
            ->row();
    }

    public function isRerunnable($status)
    {
        return in_array($status, self::RERUN_STATUSES, true);
    }

    public function isDone($status)
    {
        return $status === 'done';
    }

    public function getCombinedDetails($job)
    {
        $source = $this->combinedSource($job);
        $columns = array();
        if ($this->db->table_exists($source['table'])) {
            $columns = $this->db->list_fields($source['table']);
        }

        $rows = array();
        if ($source['id'] > 0 && !empty($columns)) {
            $rows = $this->db
                ->where($source['column'], $source['id'])
                ->order_by('id', 'ASC')
                ->get($source['table'])
                ->result_array();
        }

        return array(
            'table' => $source['table'],
            'column' => $source['column'],
            'id' => $source['id'],
            'label' => $source['label'],
            'columns' => $columns,
            'rows' => $rows,
        );
    }

    public function getCombinedRowsByAuditIds(array $auditIds)
    {
        $table = 'fvf_combined';
        $columns = array();
        if ($this->db->table_exists($table)) {
            $columns = $this->db->list_fields($table);
        }

        $rows = array();
        if (!empty($auditIds) && !empty($columns)) {
            $rows = $this->db
                ->where_in('audit_id', $auditIds)
                ->order_by('audit_id', 'ASC')
                ->order_by('id', 'ASC')
                ->get($table)
                ->result_array();
        }

        $found = array();
        foreach ($rows as $row) {
            if (isset($row['audit_id'])) {
                $found[(int) $row['audit_id']] = true;
            }
        }

        $missing = array();
        foreach ($auditIds as $auditId) {
            if (empty($found[(int) $auditId])) {
                $missing[] = (int) $auditId;
            }
        }

        return array(
            'table' => $table,
            'column' => 'audit_id',
            'id' => count($auditIds) === 1 ? (int) $auditIds[0] : 0,
            'label' => 'Audit',
            'columns' => $columns,
            'rows' => $rows,
            'audit_ids' => $auditIds,
            'missing_audit_ids' => $missing,
        );
    }

    private function combinedSource($job)
    {
        $payload = json_decode($job->payload, true);
        if (!is_array($payload)) {
            $payload = array();
        }

        if ($job->job_type === 'manage_fvf_schedule_combined') {
            return array(
                'table' => 'fvf_schedule_combined',
                'column' => 'fvf_schedule_id',
                'id' => $this->payloadInt($payload, array('fvf_schedule_id', 'schedule_id')),
                'label' => 'Schedule',
            );
        }

        return array(
            'table' => 'fvf_combined',
            'column' => 'audit_id',
            'id' => $this->payloadInt($payload, array('audit_id')),
            'label' => 'Audit',
        );
    }

    private function payloadInt($payload, $keys)
    {
        foreach ($keys as $key) {
            if (!empty($payload[$key]) && (int) $payload[$key] > 0) {
                return (int) $payload[$key];
            }
        }

        return 0;
    }

    public function resetForRerun($jobId)
    {
        $this->db->where('id', (int) $jobId);
        $this->db->where_in('job_type', self::JOB_TYPES);
        $this->db->where_in('status', self::RERUN_STATUSES);
        $this->db->update($this->table, array(
            'status' => 'pending',
            'attempts' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ));

        return $this->db->affected_rows() > 0;
    }

    public function countAll($filters)
    {
        $this->applyBaseFilters($filters);
        return (int) $this->db->count_all_results();
    }

    public function countFiltered($filters)
    {
        $this->applyFilters($filters);
        return (int) $this->db->count_all_results();
    }

    public function getDatatableRows($filters, $start, $length)
    {
        $this->db->select('id, job_type, payload, status, attempts, created_at, updated_at');
        $this->applyFilters($filters);
        $this->db->order_by('id', 'DESC');
        if ($length > 0) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result_array();
    }

    public function normalizeFilters($post)
    {
        $fromDate = $this->normalizeDate(isset($post['from_date']) ? $post['from_date'] : '', $this->defaultFromDate());
        $toDate = $this->normalizeDate(isset($post['to_date']) ? $post['to_date'] : '', $this->defaultToDate());
        if (strtotime($fromDate) > strtotime($toDate)) {
            $swap = $fromDate;
            $fromDate = $toDate;
            $toDate = $swap;
        }

        $status = isset($post['status']) ? trim((string) $post['status']) : '';
        if ($status !== '' && !in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        $jobType = isset($post['job_type']) ? trim((string) $post['job_type']) : '';
        if ($jobType !== '' && !in_array($jobType, self::JOB_TYPES, true)) {
            $jobType = '';
        }

        $search = '';
        if (isset($post['search']['value'])) {
            $search = trim((string) $post['search']['value']);
        } elseif (isset($post['search']) && !is_array($post['search'])) {
            $search = trim((string) $post['search']);
        }

        return array(
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'from_datetime' => $fromDate . ' 00:00:00',
            'to_datetime' => $toDate . ' 23:59:59',
            'status' => $status,
            'job_type' => $jobType,
            'search' => $search,
        );
    }

    public function getJobTypes()
    {
        $rows = $this->db
            ->distinct()
            ->select('job_type')
            ->from($this->table)
            ->where_in('job_type', self::JOB_TYPES)
            ->order_by('job_type', 'ASC')
            ->get()
            ->result_array();

        $types = array();
        foreach ($rows as $row) {
            if (!empty($row['job_type'])) {
                $types[] = $row['job_type'];
            }
        }

        return !empty($types) ? $types : self::JOB_TYPES;
    }

    public function defaultFromDate()
    {
        return date('Y-m-d', strtotime('-1 month'));
    }

    public function defaultToDate()
    {
        return date('Y-m-d');
    }

    public function hasMissedAudits()
    {
        $sql = $this->missedAuditsExistsSql();
        return $this->db->query($sql)->row() !== null;
    }

    public function markMissedAuditsStarted(array $auditIds)
    {
        $auditIds = $this->normalizeAuditIds($auditIds);
        $now = date('Y-m-d H:i:s');
        $this->writeMissedAuditsProgress(array(
            'status' => 'processing',
            'total' => count($auditIds),
            'processed' => 0,
            'audit_ids' => $auditIds,
            'processed_ids' => array(),
            'current_audit_id' => 0,
            'pid' => 0,
            'started_at' => $now,
            'updated_at' => $now,
            'finished_at' => '',
            'message' => 'Processing started in the background.',
        ));
    }

    public function markMissedAuditsCurrent($auditId)
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            return;
        }

        $run['current_audit_id'] = (int) $auditId;
        $run['updated_at'] = date('Y-m-d H:i:s');
        $run['message'] = 'Processing audit ' . (int) $auditId . '.';
        $this->writeMissedAuditsProgress($run);
    }

    public function setMissedAuditsPid($pid)
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            return;
        }

        $run['pid'] = (int) $pid;
        $run['updated_at'] = date('Y-m-d H:i:s');
        $this->writeMissedAuditsProgress($run);
    }

    public function isMissedAuditsCliRunning()
    {
        $run = $this->readMissedAuditsProgress();
        $pid = ($run && isset($run['pid'])) ? (int) $run['pid'] : 0;
        return $pid > 1 && $this->isProcessRunning($pid);
    }

    private function isProcessRunning($pid)
    {
        return is_dir('/proc/' . (int) $pid);
    }

    public function markMissedAuditsBatch(array $batchIds)
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            return;
        }

        $processedIds = isset($run['processed_ids']) && is_array($run['processed_ids'])
            ? $this->normalizeAuditIds($run['processed_ids'])
            : array();
        foreach ($this->normalizeAuditIds($batchIds) as $auditId) {
            if (!in_array($auditId, $processedIds, true)) {
                $processedIds[] = $auditId;
            }
        }

        $run['processed_ids'] = $processedIds;
        $run['processed'] = count($processedIds);
        $run['updated_at'] = date('Y-m-d H:i:s');
        $total = isset($run['total']) ? (int) $run['total'] : 0;
        if ($total > 0 && $run['processed'] >= $total) {
            $run['status'] = 'done';
            $run['current_audit_id'] = 0;
            $run['finished_at'] = $run['updated_at'];
            $run['message'] = 'All missed audits are processed (' . $run['processed'] . '/' . $total . ').';
        }

        $this->writeMissedAuditsProgress($run);
    }

    public function markMissedAuditsDone()
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            return;
        }

        $run['status'] = 'done';
        $run['current_audit_id'] = 0;
        $run['updated_at'] = date('Y-m-d H:i:s');
        $run['finished_at'] = $run['updated_at'];
        $run['processed'] = isset($run['processed_ids']) && is_array($run['processed_ids'])
            ? count($run['processed_ids'])
            : (int) $run['processed'];
        $run['message'] = 'All missed audits are processed (' . $run['processed'] . '/' . (int) $run['total'] . ').';
        $this->writeMissedAuditsProgress($run);
    }

    public function markMissedAuditsFailed($message)
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            $run = $this->emptyMissedAuditsProgress();
        }

        $run['status'] = 'failed';
        $run['updated_at'] = date('Y-m-d H:i:s');
        $run['finished_at'] = $run['updated_at'];
        $run['message'] = (string) $message;
        $this->writeMissedAuditsProgress($run);
    }

    public function getMissedAuditsProgress()
    {
        $run = $this->readMissedAuditsProgress();
        if (!$run) {
            $run = $this->emptyMissedAuditsProgress();
        }

        $auditIds = isset($run['audit_ids']) && is_array($run['audit_ids'])
            ? $this->normalizeAuditIds($run['audit_ids'])
            : array();
        $inCombined = $this->countAuditsInCombined($auditIds);

        $run['audit_ids'] = $auditIds;
        $run['in_combined'] = $inCombined;
        $run['remaining'] = max(0, (int) $run['total'] - $inCombined);
        return $run;
    }

    private function emptyMissedAuditsProgress()
    {
        return array(
            'status' => 'idle',
            'total' => 0,
            'processed' => 0,
            'audit_ids' => array(),
            'processed_ids' => array(),
            'current_audit_id' => 0,
            'pid' => 0,
            'started_at' => '',
            'updated_at' => '',
            'finished_at' => '',
            'message' => '',
            'in_combined' => 0,
            'remaining' => 0,
        );
    }

    private function countAuditsInCombined(array $auditIds)
    {
        if (empty($auditIds)) {
            return 0;
        }

        $sql = 'SELECT COUNT(DISTINCT audit_id) AS cnt
            FROM fvf_combined
            WHERE deleted_at = ?
            AND audit_id IN (' . implode(',', $auditIds) . ')';
        $row = $this->db->query($sql, array('0000-00-00 00:00:00'))->row();
        return $row ? (int) $row->cnt : 0;
    }

    private function normalizeAuditIds($auditIds)
    {
        $ids = array();
        foreach ((array) $auditIds as $auditId) {
            $auditId = (int) $auditId;
            if ($auditId > 0 && !in_array($auditId, $ids, true)) {
                $ids[] = $auditId;
            }
        }
        return $ids;
    }

    private function missedAuditsProgressPath()
    {
        return APPPATH . 'logs/fvf_missed_audits_progress.json';
    }

    private function readMissedAuditsProgress()
    {
        $path = $this->missedAuditsProgressPath();
        if (!is_file($path)) {
            return null;
        }

        $json = file_get_contents($path);
        $data = json_decode((string) $json, true);
        return is_array($data) ? $data : null;
    }

    private function writeMissedAuditsProgress(array $data)
    {
        file_put_contents($this->missedAuditsProgressPath(), json_encode($data), LOCK_EX);
    }

    private function missedAuditsExistsSql()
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
LIMIT 1";
    }

    private function applyBaseFilters($filters)
    {
        $this->db->from($this->table);
        $this->db->where_in('job_type', self::JOB_TYPES);
        $this->db->where('created_at >=', $filters['from_datetime']);
        $this->db->where('created_at <=', $filters['to_datetime']);
    }

    private function applyFilters($filters)
    {
        $this->applyBaseFilters($filters);

        if ($filters['status'] !== '') {
            $this->db->where('status', $filters['status']);
        }

        if (!empty($filters['job_type'])) {
            $this->db->where('job_type', $filters['job_type']);
        }

        if ($filters['search'] !== '') {
            $this->applySearch($filters['search']);
        }
    }

    private function applySearch($search)
    {
        $this->db->group_start();
        if (ctype_digit($search)) {
            $this->db->where('id', (int) $search);
            $this->db->or_like('job_type', $search);
        } else {
            $this->db->like('job_type', $search);
        }
        $this->db->or_like('status', $search);
        $this->db->or_like('payload', $search);
        $this->db->group_end();
    }

    private function normalizeDate($value, $fallback)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return $fallback;
        }

        $date = DateTime::createFromFormat('Y-m-d', $value);
        if (!$date || $date->format('Y-m-d') !== $value) {
            return $fallback;
        }

        return $value;
    }
}
