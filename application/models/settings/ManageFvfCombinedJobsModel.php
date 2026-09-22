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
            'search' => $search,
        );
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
