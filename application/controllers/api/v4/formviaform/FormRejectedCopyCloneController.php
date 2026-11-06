<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

/**
 * Clone one main form inside its own module.
 * Uses FormViaFormCloneServiceModel::cloneWorkflow. Does not change that service.
 *
 * POST api/v4/formviaform/clone-rejected-form
 * Header: Authorization: <token>
 * Body: form_id
 *
 * @mitesh@07102026#RejectedFormCopyApi
 */
class FormRejectedCopyCloneController extends REST_Controller
{
    /** Same values posted by the workflow screen clone modal. */
    private const CLONE_TYPE = 'create_new_type_version';
    private const SELECT_TYPE = 'without_question';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormCloneServiceModel');
    }

    public function cloneRejectedForm_post()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $user = $this->userFromAuthorization();
        if (!$user) {
            $this->respondError(defined('SESSION_EXPIRE_MSG') ? SESSION_EXPIRE_MSG : 'Invalid authorization token.', 403);
            return;
        }

        $formId = (int) ($this->post('form_id') ?: $this->input->post('form_id') ?: $this->input->get('form_id'));
        if ($formId < 1) {
            $this->respondError('form_id is required.', 400);
            return;
        }

        if (!$this->db->field_exists('clonned_from_rejected_form', 'form_via_form_main_forms')) {
            $this->respondError('Clone flag column is not available yet.', 500);
            return;
        }

        $form = $this->loadSourceForm($formId);
        if (!$form) {
            $this->respondError('Form not found.', 404);
            return;
        }

        if ((int) $form->company_id !== (int) $user->company_id) {
            $this->respondError('This form does not belong to your company.', 403);
            return;
        }

        if (!empty($form->linked_main_form)) {
            $this->respondError('Only a main form can be cloned.', 400);
            return;
        }

        $storedCloneId = $this->existingCloneId($form->clonned_from_rejected_form);
        if ($storedCloneId > 0 && $this->rejectedCloneIsActive($storedCloneId)) {
            $this->response([
                'status' => 'error',
                'message' => 'This form has already been cloned and cannot be cloned again.',
                'cloned_form_id' => $storedCloneId,
            ], 409);
            return;
        }

        $limitMessage = $this->workflowLimitMessage((int) $form->module_id, (int) $form->company_id);
        if ($limitMessage !== null) {
            $this->respondError($limitMessage, 400);
            return;
        }

        $cloneRemark = 'Clone of Rejected Form#' . (int) $form->fvf_main_form_id;

        $this->db->trans_start();
        try {
            $result = $this->FormViaFormCloneServiceModel->cloneWorkflow([
                'fvf_main_form_id' => (int) $form->fvf_main_form_id,
                'moduleID' => (int) $form->module_id,
                'cloneType' => self::CLONE_TYPE,
                'selectType' => self::SELECT_TYPE,
                'remark' => $cloneRemark,
                'clone_assigned_users' => null,
                'user_id' => (int) $user->user_id,
                'company_id' => (int) $form->company_id,
                'user_role' => (int) $user->user_role,
                'session_module_id' => (int) $form->module_id,
            ]);

            if ($this->db->trans_status() === false || empty($result['success'])) {
                $this->db->trans_rollback();
                $message = !empty($result['message']) ? $result['message'] : 'Transaction failed. Changes rolled back.';
                $this->respondError($message, 500);
                return;
            }

            $newFormId = (int) $result['new_form_id'];
            if (!$this->markSourceCloned((int) $form->fvf_main_form_id, $newFormId, $storedCloneId)) {
                $this->db->trans_rollback();
                $this->respondError('This form has already been cloned and cannot be cloned again.', 409);
                return;
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->respondError('Transaction failed. Changes rolled back.', 500);
                return;
            }

            $this->response([
                'status' => 'success',
                'message' => 'Cloned successfully.',
                'source_form_id' => (int) $form->fvf_main_form_id,
                'new_form_id' => $newFormId,
                'new_form_name' => $form->fvf_main_form_name . '-Copy',
                'clone_remark' => $cloneRemark,
                'module_id' => (int) $form->module_id,
            ], 200);
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            log_message('error', 'Rejected form copy clone failed: ' . $e->getMessage());
            $this->respondError('Cloning failed.', 500);
        }
    }

    private function userFromAuthorization()
    {
        $token = $this->readAuthorizationHeader();
        if ($token === '') {
            return null;
        }

        foreach ($this->tokenCandidates($token) as $candidate) {
            $user = $this->db->select('user_id, user_role, company_id')
                ->from('users')
                ->where('user_status', 0)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->where('Authorization', $candidate)
                ->limit(1)
                ->get()
                ->row();
            if ($user) {
                return $user;
            }
        }

        return null;
    }

    private function readAuthorizationHeader()
    {
        $headers = $this->input->request_headers();
        if (is_array($headers)) {
            foreach ($headers as $key => $value) {
                if (strtolower((string) $key) === 'authorization' && trim((string) $value) !== '') {
                    return trim((string) $value);
                }
            }
        }

        if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
            return trim((string) $_SERVER['HTTP_AUTHORIZATION']);
        }
        if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return trim((string) $_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
        }

        return '';
    }

    private function tokenCandidates($token)
    {
        $candidates = [$token];
        if (stripos($token, 'Bearer ') === 0) {
            $candidates[] = trim(substr($token, 7));
        }

        return array_values(array_unique($candidates));
    }

    private function loadSourceForm($formId)
    {
        return $this->db->select('fvf_main_form_id, fvf_main_form_name, module_id, company_id, clone_remark, assigned_users, fvf_nc_users, linked_main_form, clonned_from_rejected_form')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $formId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
    }

    private function existingCloneId($value)
    {
        if ($value === null || $value === '' || (int) $value === 0) {
            return 0;
        }

        return (int) $value;
    }

    private function rejectedCloneIsActive($formId)
    {
        $row = $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $formId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        return $row !== null;
    }

    private function markSourceCloned($sourceFormId, $newFormId, $replaceCloneId)
    {
        $sourceFormId = (int) $sourceFormId;
        $newFormId = (int) $newFormId;
        $replaceCloneId = (int) $replaceCloneId;
        $replaceClause = $replaceCloneId > 0 ? " OR clonned_from_rejected_form = {$replaceCloneId}" : '';
        $this->db->query(
            "UPDATE form_via_form_main_forms
             SET clonned_from_rejected_form = {$newFormId}
             WHERE fvf_main_form_id = {$sourceFormId}
             AND (clonned_from_rejected_form IS NULL OR clonned_from_rejected_form = 0{$replaceClause})"
        );

        return $this->db->affected_rows() > 0;
    }

    private function workflowLimitMessage($moduleId, $companyId)
    {
        $totalForms = $this->db->select('COUNT(f.fvf_main_form_id) as total_workflow, m.workflow_limit_flag', false)
            ->from('form_via_form_main_forms f')
            ->join('modules m', 'm.module_id = f.module_id')
            ->where('f.company_id', (int) $companyId)
            ->where('f.module_id', (int) $moduleId)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->where('f.deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if ($totalForms && (int) $totalForms->total_workflow > 0 && (int) $totalForms->total_workflow >= (int) $totalForms->workflow_limit_flag) {
            return 'Maximum workflow creation limit exceeded.';
        }

        return null;
    }

    private function respondError($message, $statusCode)
    {
        $this->response([
            'status' => 'error',
            'message' => $message,
        ], $statusCode);
    }
}
