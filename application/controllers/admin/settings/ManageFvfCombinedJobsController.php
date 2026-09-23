<?php
defined('BASEPATH') or exit('No direct script access allowed');

//@mitesh@22092026#ManageFvfCombinedJobs
class ManageFvfCombinedJobsController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            die();
        }

        $this->load->model('settings/ManageFvfCombinedJobsModel', 'fvfJobs');
    }

    public function index()
    {
        $this->ensureItAdminAccess();
        $data['from_date'] = $this->fvfJobs->defaultFromDate();
        $data['to_date'] = $this->fvfJobs->defaultToDate();
        $data['statuses'] = ManageFvfCombinedJobsModel::STATUSES;
        $this->load->view('settings/manage_fvf_combined/jobs_list', $data);
    }

    public function listFilter()
    {
        $this->ensureItAdminAccess();
        $post = $this->input->post();
        if (!is_array($post)) {
            $post = array();
        }
        $filters = $this->fvfJobs->normalizeFilters($post);
        $start = isset($post['start']) ? (int) $post['start'] : 0;
        $length = isset($post['length']) ? (int) $post['length'] : 10;
        $rows = $this->fvfJobs->getDatatableRows($filters, $start, $length);

        $data = array();
        foreach ($rows as $row) {
            $data[] = $this->buildRow($row);
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'draw' => isset($post['draw']) ? (int) $post['draw'] : 0,
                'recordsTotal' => $this->fvfJobs->countAll($filters),
                'recordsFiltered' => $this->fvfJobs->countFiltered($filters),
                'data' => $data,
            )));
    }

    public function rerun()
    {
        $this->ensureItAdminAccess();
        $jobId = (int) $this->input->post('job_id');
        if ($jobId < 1) {
            $this->jsonResponse(false, 'Invalid job ID.');
            return;
        }

        $job = $this->fvfJobs->getById($jobId);
        if (!$job) {
            $this->jsonResponse(false, 'Job not found.');
            return;
        }

        if (!$this->fvfJobs->isRerunnable($job->status)) {
            $this->jsonResponse(false, 'Only failed or completed jobs can be re-run.');
            return;
        }

        if (!$this->fvfJobs->resetForRerun($jobId)) {
            $this->jsonResponse(false, 'Unable to re-run this job. It may already be in progress.');
            return;
        }

        $this->jsonResponse(true, 'Job queued for re-run. The worker will pick it up shortly.');
    }

    public function runUtility()
    {
        $this->ensureItAdminAccess();
        $action = trim((string) $this->input->post('action'));
        $auditId = (int) $this->input->post('audit_id');
        $url = $this->utilityUrl($action, $auditId);
        if ($url === '') {
            $this->jsonResponse(false, 'Invalid action or audit ID.');
            return;
        }

        if ($action === 'missed_audits') {
            $this->runMissedAuditsUtility($url);
            return;
        }

        $response = $this->callUtilityUrl($url, $this->utilityTimeout($action));
        if ($response['error'] !== '') {
            $this->jsonResponse(false, $response['error']);
            return;
        }

        $output = $this->normalizeUtilityOutput($response['body']);
        if ($output === '') {
            $output = 'Request completed.';
        }

        $this->jsonResponse(true, $output);
    }

    public function missedAuditsStatus()
    {
        $this->ensureItAdminAccess();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'success' => true,
                'progress' => $this->fvfJobs->getMissedAuditsProgress(),
            )));
    }

    public function viewDetails($jobId = 0)
    {
        $this->ensureItAdminAccess();
        $jobId = (int) $jobId;
        $job = $this->fvfJobs->getById($jobId);
        if (!$job || !$this->fvfJobs->isDone($job->status)) {
            show_404();
            return;
        }

        $details = $this->fvfJobs->getCombinedDetails($job);
        $data = array(
            'job' => $job,
            'job_type_label' => $this->jobTypeLabel($job->job_type),
            'details' => $details,
        );
        $this->load->view('settings/manage_fvf_combined/job_details', $data);
    }

    private function runMissedAuditsUtility($url)
    {
        $response = $this->callUtilityUrl($url, 30);
        if ($response['error'] !== '') {
            $this->jsonResponse(false, $response['error']);
            return;
        }

        $output = $this->normalizeUtilityOutput($response['body']);
        if ($output === '') {
            $output = 'Request completed.';
        }

        $this->jsonResponse(true, $output);
    }

    private function ensureItAdminAccess()
    {
        $this->UrlAccessModel->canAcessSettings(array(UrlAccessModel::ROLE_IT_ADMIN));
    }

    private function buildRow($row)
    {
        $payload = $this->payloadFields($row['payload']);
        $status = (string) $row['status'];
        $canRerun = $this->fvfJobs->isRerunnable($status);
        $canViewDetails = $this->fvfJobs->isDone($status);

        return array(
            'id' => (int) $row['id'],
            'job_type' => $this->e($this->jobTypeLabel($row['job_type'])),
            'reference' => $this->e($payload['reference']),
            'call_from' => $this->e($payload['call_from']),
            'api_url' => $this->buildApiUrlCell($payload['api_url']),
            'status_html' => $this->buildStatusBadge($status),
            'attempts' => (int) $row['attempts'],
            'created_at' => $this->e($this->formatListingDateTime($row['created_at'])),
            'updated_at' => $this->e($this->formatListingDateTime($row['updated_at'])),
            'payload_raw' => $payload['raw'],
            'actions' => $this->buildActions((int) $row['id'], $canRerun, $canViewDetails),
        );
    }

    private function payloadFields($payloadJson)
    {
        $payload = json_decode($payloadJson, true);
        if (!is_array($payload)) {
            return array(
                'reference' => '-',
                'call_from' => '-',
                'api_url' => '-',
                'raw' => (string) $payloadJson,
            );
        }

        return array(
            'reference' => $this->payloadReference($payload),
            'call_from' => $this->payloadValue($payload, 'call_from'),
            'api_url' => $this->payloadValue($payload, 'api_url'),
            'raw' => json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT),
        );
    }

    private function payloadReference($payload)
    {
        if (!empty($payload['audit_id'])) {
            return 'Audit #' . $payload['audit_id'];
        }
        if (!empty($payload['fvf_schedule_id'])) {
            return 'Schedule #' . $payload['fvf_schedule_id'];
        }
        if (!empty($payload['schedule_id'])) {
            return 'Schedule #' . $payload['schedule_id'];
        }

        return '-';
    }

    private function payloadValue($payload, $key)
    {
        if (!isset($payload[$key]) || $payload[$key] === '' || $payload[$key] === null) {
            return '-';
        }

        return (string) $payload[$key];
    }

    private function jobTypeLabel($jobType)
    {
        if ($jobType === 'manage_fvf_schedule_combined') {
            return 'FVF Schedule Combined';
        }
        if ($jobType === 'manage_fvf_combined') {
            return 'FVF Combined';
        }

        return (string) $jobType;
    }

    private function buildStatusBadge($status)
    {
        $map = array(
            'done' => 'sf-status-badge--active',
            'failed' => 'sf-status-badge--inactive',
            'pending' => 'sf-status-badge--pending',
            'processing' => 'sf-status-badge--processing',
            'queued' => 'sf-status-badge--queued',
            'unknown' => 'sf-status-badge--unknown',
        );
        $class = isset($map[$status]) ? $map[$status] : 'sf-status-badge--unknown';
        $label = ucfirst($status);

        return '<span class="sf-status-badge ' . $class . '">' . $this->e($label) . '</span>';
    }

    private function buildApiUrlCell($apiUrl)
    {
        if ($apiUrl === '-' || $apiUrl === '') {
            return '-';
        }

        $display = $this->truncate($apiUrl, 60);
        return '<span title="' . $this->e($apiUrl) . '">' . $this->e($display) . '</span>';
    }

    private function buildActions($jobId, $canRerun, $canViewDetails)
    {
        $html = '<div class="d-flex sf-flow-actions">';
        $html .= '<button type="button" class="btn action_btn fvf-job-payload-btn" data-id="' . $jobId . '" title="View payload">'
            . '<i class="fa fa-eye"></i></button>';

        if ($canViewDetails) {
            $detailsUrl = site_url('admin/settings/manage-fvf-combined/view-details/' . $jobId);
            $html .= '<a class="btn action_btn" href="' . $this->e($detailsUrl) . '" title="View details">'
                . '<i class="fa fa-list-alt"></i></a>';
        }

        if ($canRerun) {
            $html .= '<button type="button" class="btn action_btn fvf-job-rerun-btn" data-id="' . $jobId . '" title="Re-run job">'
                . '<i class="fa fa-refresh"></i></button>';
        }

        $html .= '</div>';
        return $html;
    }

    private function truncate($value, $limit)
    {
        if (strlen($value) <= $limit) {
            return $value;
        }

        return substr($value, 0, $limit) . '...';
    }

    private function formatListingDateTime($dateTime)
    {
        if (empty($dateTime) || $dateTime === '0000-00-00 00:00:00') {
            return '-';
        }

        $timestamp = strtotime($dateTime);
        if ($timestamp === false) {
            return $dateTime;
        }

        return date('d-M-Y H:i:s', $timestamp);
    }

    private function e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    private function jsonResponse($success, $message)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'success' => (bool) $success,
                'message' => $message,
            )));
    }

    private function utilityUrl($action, $auditId)
    {
        $base = site_url();
        if ($action === 'process_audit') {
            if ($auditId < 1) {
                return '';
            }
            return $base . 'api/v3/queue-job-worker/' . $auditId;
        }
        if ($action === 'failed_jobs') {
            return $base . 'api/v3/cronjob/manage-failed-jobs-fvf-combined?is_manual=1';
        }
        if ($action === 'missed_audits') {
            return $base . 'api/v3/queue-job-worker/process-missed-audits';
        }

        return '';
    }

    private function utilityTimeout($action)
    {
        if ($action === 'failed_jobs') {
            return 180;
        }

        return 120;
    }

    private function callUtilityUrl($url, $timeout)
    {
        $curl = curl_init();
        $options = array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
        );
        if ($timeout > 0) {
            $options[CURLOPT_TIMEOUT] = $timeout;
        }
        curl_setopt_array($curl, $options);

        $body = curl_exec($curl);
        $error = (string) curl_error($curl);
        $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($body === false || $error !== '') {
            return array(
                'body' => '',
                'error' => $error !== '' ? $error : 'Unable to reach the job URL.',
            );
        }
        if ($httpCode >= 400) {
            return array(
                'body' => '',
                'error' => 'Job URL returned HTTP ' . $httpCode . '.',
            );
        }

        return array(
            'body' => (string) $body,
            'error' => '',
        );
    }

    private function normalizeUtilityOutput($body)
    {
        $text = str_replace(array('<br />', '<br/>', '<br>'), "\n", (string) $body);
        return trim(html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8'));
    }
}
