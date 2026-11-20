<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * @author: Kiran Designx
 * @date: 25-06-2026
 * @description: Workflow listing clone controller.
 * Delegates all clone logic to FormViaFormCloneServiceModel for reuse.
 */
class FormWorkflowCloneController extends CI_Controller
{
    protected $user_id;
    protected $module_id;
    protected $company_id;
    protected $user_role;

    public function __construct()
    {
        parent::__construct();

        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata('is_user_logged_in')['USER_ID'];
        $this->module_id = $this->session->userdata('is_user_logged_in')['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata('is_user_logged_in')['USER_ROLE'];

        $this->load->model('FormViaFormCloneServiceModel');
    }

    public function cloneChecksheet()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post('form_id');
        $selectType = $this->input->post('select_option');
        $clone_destination = $this->input->post('clone_destination');
        $moduleID = (($this->user_role == 2 || $this->user_role == 7) && $clone_destination)
            ? $clone_destination
            : $this->module_id;
        $cloneType = $this->input->post('clone_type');
        $remark = $this->input->post('remark');
        $selectType = $selectType ? $selectType : 'without_question';
        $clone_assigned_users = $this->input->post('clone_assigned_users');

        if (!$fvf_main_form_id || !$moduleID || !$cloneType) {
            $this->session->set_flashdata('error', 'Invalid request');
            redirect_back('admin/formviaform/gui/flow', 'refresh');
        }

        $totalForms = $this->db->select('COUNT(f.fvf_main_form_id) as total_workflow,m.workflow_limit_flag')
            ->from('form_via_form_main_forms f')
            ->join('modules m', 'm.module_id = f.module_id')
            ->where('f.company_id', $this->company_id)
            ->where('f.module_id', $moduleID)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)')
            ->where('f.deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if ($totalForms->total_workflow > 0 && ($totalForms->total_workflow >= $totalForms->workflow_limit_flag)) {
            $this->session->set_flashdata('error', 'Maximum workflow creation limit exceeded.');
            redirect_back('admin/formviaform/gui/flow', 'refresh');
        }

        $this->db->trans_start();

        try {
            $result = $this->FormViaFormCloneServiceModel->cloneWorkflow([
                'fvf_main_form_id' => $fvf_main_form_id,
                'moduleID' => $moduleID,
                'cloneType' => $cloneType,
                'selectType' => $selectType,
                'remark' => $remark,
                'clone_assigned_users' => $clone_assigned_users,
                'user_id' => $this->user_id,
                'company_id' => $this->company_id,
                'user_role' => $this->user_role,
                'session_module_id' => $this->module_id,
            ]);

            $this->db->trans_complete();

            if ($this->db->trans_status() === false || !$result['success']) {
                throw new Exception($result['message'] ?? 'Transaction failed. Changes rolled back.');
            }

            $this->session->set_flashdata('success', $result['message']);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Clone Transaction Failed: ' . $e->getMessage());
            $this->session->set_flashdata('error', 'Cloning failed. Error - ' . $e->getMessage());
        }

        redirect_back('admin/formviaform/gui/flow', 'refresh');
    }

    /**
     * One-time: convert decimal workflow versions (1, 1.1, 1.2) to integers (1, 2, 3)
     * per form family, keeping rejected-version reuse from cloneChecksheet.
     *
     * URL: admin/formviaform/form/bulk-convert-workflow-versions
     * Query: dry_run=1, confirm=1, form_id, company_id, last_id, limit, chunk_size
     */
    //@mitesh@21082026#WorkflowIntegerVersionBulk
    public function bulkConvertWorkflowVersions()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $dryRun = ((int) $this->input->get('dry_run') === 1) || ((int) $this->input->get('confirm') !== 1);
        $result = $this->FormViaFormCloneServiceModel->bulkConvertWorkflowVersions([
            'dry_run' => $dryRun,
            'chunk_size' => (int) ($this->input->get('chunk_size') ?: 50),
            'last_id' => (int) $this->input->get('last_id'),
            'limit' => (int) $this->input->get('limit'),
            'form_id' => (int) $this->input->get('form_id'),
            'company_id' => (int) $this->input->get('company_id'),
        ]);

        header('Content-Type: text/html; charset=utf-8');
        echo '<h3>Workflow version bulk convert</h3>';
        echo $dryRun
            ? '<p><b>DRY RUN</b> - no rows were updated. Add <code>&confirm=1</code> to apply.</p>'
            : '<p><b>APPLIED</b> - versions were updated in chunks.</p>';
        echo '<pre>' . htmlspecialchars(json_encode($result, JSON_PRETTY_PRINT)) . '</pre>';
        if (!empty($result['has_more'])) {
            $nextLastId = (int) $result['last_family_id'];
            echo '<p>More families remain. Re-run with <code>&last_id=' . $nextLastId . '&confirm=1</code></p>';
        }
    }

    public function getUsersList()
    {
        $module_id = $this->input->get('module_id');

        if (!$module_id) {
            echo json_encode(['success' => false, 'message' => 'Module ID is required.']);
            http_response_code(400);
            return;
        }

        $users = $this->FormViaFormCloneServiceModel->getModuleUsers($module_id);

        if ($users === false) {
            echo json_encode(['success' => false, 'message' => 'No users found.']);
            http_response_code(404);
            return;
        }

        echo json_encode(['success' => true, 'data' => $users]);
        http_response_code(200);
    }
}
