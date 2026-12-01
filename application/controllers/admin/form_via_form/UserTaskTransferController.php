<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//@mitesh@02092026#UserTaskActivityTransfer
class UserTaskTransferController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            return;
        }

        $this->load->model('UserTaskTransferModel');
        $this->load->model('UserTaskTransferPreviewModel');

        $userData = $this->session->userdata('is_user_logged_in');
        $companyData = $this->session->userdata('company_data');

        $this->user_id = isset($userData['USER_ID']) ? (int) $userData['USER_ID'] : 0;
        $this->company_id = isset($companyData['company_id']) ? (int) $companyData['company_id'] : 0;
    }

    public function index()
    {
        $this->guardAccess();

        $data = array(
            'from_users' => array(),
            'to_users' => array(),
            'modules' => $this->UserTaskTransferModel->getFormViaFormModules($this->company_id),
            'logs' => $this->UserTaskTransferModel->getLogs($this->company_id),
            'preview_url' => site_url('admin/formviaform/task-transfer/preview'),
            'store_url' => site_url('admin/formviaform/task-transfer/store'),
            'users_url' => site_url('admin/formviaform/task-transfer/users'),
            'details_url' => site_url('admin/formviaform/task-transfer/details'),
        );

        $this->load->view('form_via_form/task_transfer/task_transfer_index', $data);
    }

    public function preview()
    {
        $this->guardAccess();

        $targetModules = $this->resolveTargetModules();
        if ($targetModules['error'] !== '') {
            $this->jsonError($targetModules['error']);
            return;
        }

        $targetForms = $this->resolveTargetForms($targetModules['module_ids']);
        if ($targetForms['error'] !== '') {
            $this->jsonError($targetForms['error']);
            return;
        }

        $fromUserId = (int) $this->input->post('from_user_id');
        $toUserId = (int) $this->input->post('to_user_id');
        $transferType = UserTaskTransferModel::TYPE_TTM_ONLY;
        $result = $this->previewAcrossModules(
            $fromUserId,
            $toUserId,
            $transferType,
            $targetModules['modules'],
            $targetForms['form_ids']
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    public function users()
    {
        $this->guardAccess();

        $targetModules = $this->resolveTargetModules();
        if ($targetModules['error'] !== '') {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'ok' => false,
                    'message' => $targetModules['error'],
                    'from_users' => array(),
                    'to_users' => array(),
                    'forms' => array(),
                )));
            return;
        }

        $moduleIds = $targetModules['module_ids'];
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'ok' => true,
                'module_ids' => $moduleIds,
                'module_names' => $this->moduleNames($targetModules['modules']),
                'from_users' => $this->UserTaskTransferModel->getFromUsersForModules($this->company_id, $moduleIds),
                'to_users' => $this->UserTaskTransferModel->getToUsersForModules($this->company_id, $moduleIds),
                'forms' => $this->UserTaskTransferModel->getMainFormsForModules($moduleIds),
            )));
    }

    public function details()
    {
        $this->guardAccess();

        $targetModules = $this->resolveTargetModules();
        if ($targetModules['error'] !== '') {
            $this->jsonError($targetModules['error']);
            return;
        }

        $targetForms = $this->resolveTargetForms($targetModules['module_ids']);
        if ($targetForms['error'] !== '') {
            $this->jsonError($targetForms['error']);
            return;
        }

        $fromUserId = (int) $this->input->post('from_user_id');
        $groupKey = (string) $this->input->post('record_group');

        $result = $this->UserTaskTransferPreviewModel->listGroupRecords(
            $fromUserId,
            $targetModules['module_ids'],
            $groupKey,
            false,
            $targetForms['form_ids']
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($result));
    }

    public function store()
    {
        $this->guardAccess();

        $targetModules = $this->resolveTargetModules();
        if ($targetModules['error'] !== '') {
            $this->session->set_flashdata('error', $targetModules['error']);
            redirect('admin/formviaform/task-transfer');
            return;
        }

        $targetForms = $this->resolveTargetForms($targetModules['module_ids']);
        if ($targetForms['error'] !== '') {
            $this->session->set_flashdata('error', $targetForms['error']);
            redirect('admin/formviaform/task-transfer');
            return;
        }

        $fromUserId = (int) $this->input->post('from_user_id');
        $toUserId = (int) $this->input->post('to_user_id');
        $transferType = UserTaskTransferModel::TYPE_TTM_ONLY;
        $summary = $this->executeAcrossModules(
            $fromUserId,
            $toUserId,
            $transferType,
            $targetModules['modules'],
            $targetForms['form_ids']
        );

        if ($summary['ok']) {
            $this->session->set_flashdata('success', $summary['message']);
        } else {
            $this->session->set_flashdata('error', $summary['message']);
        }

        redirect('admin/formviaform/task-transfer');
    }

    //@mitesh@25112026#TaskTransferItAdminAccess - Shared by index/preview/users/details/store
    private function guardAccess()
    {
        $this->UrlAccessModel->canAccessTaskTransfer();
    }

    private function resolveTargetModules()
    {
        $postedIds = $this->postedModuleIds();
        if (empty($postedIds)) {
            return array(
                'module_ids' => array(),
                'modules' => array(),
                'error' => 'Please select at least one module.',
            );
        }

        $modules = $this->UserTaskTransferModel->getValidTransferModules($this->company_id, $postedIds);
        if (count($modules) !== count($postedIds)) {
            return array(
                'module_ids' => array(),
                'modules' => array(),
                'error' => 'Selected module is not valid for transfer.',
            );
        }

        $moduleIds = array();
        foreach ($modules as $module) {
            $moduleIds[] = (int) $module->module_id;
        }

        return array(
            'module_ids' => $moduleIds,
            'modules' => $modules,
            'error' => '',
        );
    }

    private function postedModuleIds()
    {
        $posted = $this->input->post('filter_module_id');
        if (!is_array($posted)) {
            $posted = ($posted === null || $posted === '' || $posted === false) ? array() : array($posted);
        }

        $ids = array();
        foreach ($posted as $moduleId) {
            $moduleId = (int) $moduleId;
            if ($moduleId > 0) {
                $ids[$moduleId] = $moduleId;
            }
        }

        return array_values($ids);
    }

    private function resolveTargetForms($moduleIds)
    {
        $postedIds = $this->postedFormIds();
        if (empty($postedIds)) {
            return array(
                'form_ids' => array(),
                'forms' => array(),
                'error' => '',
            );
        }

        $forms = $this->UserTaskTransferModel->getValidTransferForms($moduleIds, $postedIds);
        if (count($forms) !== count($postedIds)) {
            return array(
                'form_ids' => array(),
                'forms' => array(),
                'error' => 'Selected form is not valid for transfer.',
            );
        }

        $formIds = array();
        foreach ($forms as $form) {
            $formIds[] = (int) $form->fvf_main_form_id;
        }

        return array(
            'form_ids' => $formIds,
            'forms' => $forms,
            'error' => '',
        );
    }

    private function postedFormIds()
    {
        $posted = $this->input->post('filter_form_id');
        if (!is_array($posted)) {
            $posted = ($posted === null || $posted === '' || $posted === false) ? array() : array($posted);
        }

        $ids = array();
        foreach ($posted as $formId) {
            $formId = (int) $formId;
            if ($formId > 0) {
                $ids[$formId] = $formId;
            }
        }

        return array_values($ids);
    }

    private function previewAcrossModules($fromUserId, $toUserId, $transferType, $modules, $formIds = array())
    {
        $combined = null;
        $perModule = array();

        foreach ($modules as $module) {
            $moduleId = (int) $module->module_id;
            $result = $this->UserTaskTransferModel->previewTransfer($fromUserId, $toUserId, $transferType, $moduleId, $formIds);
            if (empty($result['ok'])) {
                $result['module_name'] = $module->module_name;
                $result['module_id'] = $moduleId;
                return $result;
            }

            $perModule[] = array(
                'module_id' => $moduleId,
                'module_name' => $module->module_name,
                'total_count' => (int) $result['total_count'],
                'ttm_count' => (int) $result['ttm_count'],
                'activity_count' => (int) $result['activity_count'],
            );
            $combined = $this->mergePreviewResult($combined, $result);
        }

        $combined['from_user_name'] = $this->UserTaskTransferModel->getUserName($fromUserId);
        $combined['to_user_name'] = $this->UserTaskTransferModel->getUserName($toUserId);
        $combined['transfer_type_label'] = $this->transferTypeLabel($transferType);
        $combined['module_name'] = implode(', ', $this->moduleNames($modules));
        $combined['module_ids'] = $this->moduleIdList($modules);
        $combined['form_ids'] = $formIds;
        $combined['form_name'] = $this->selectedFormLabel($this->moduleIdList($modules), $formIds);
        $combined['modules'] = $perModule;

        return $combined;
    }

    private function mergePreviewResult($combined, $result)
    {
        if ($combined === null) {
            return $result;
        }

        $combined['ttm_count'] = (int) $combined['ttm_count'] + (int) $result['ttm_count'];
        $combined['activity_count'] = (int) $combined['activity_count'] + (int) $result['activity_count'];
        $combined['total_count'] = (int) $combined['total_count'] + (int) $result['total_count'];
        $combined['include_activities'] = !empty($combined['include_activities']) || !empty($result['include_activities']);
        $combined['breakdown'] = $this->addBreakdown(
            isset($combined['breakdown']) ? $combined['breakdown'] : array(),
            isset($result['breakdown']) ? $result['breakdown'] : array()
        );

        return $combined;
    }

    private function addBreakdown($left, $right)
    {
        foreach ($right as $key => $value) {
            $left[$key] = (int) (isset($left[$key]) ? $left[$key] : 0) + (int) $value;
        }

        return $left;
    }

    private function executeAcrossModules($fromUserId, $toUserId, $transferType, $modules, $formIds = array())
    {
        $successNames = array();
        $errorParts = array();
        $ttmCount = 0;

        foreach ($modules as $module) {
            $result = $this->UserTaskTransferModel->executeTransfer(
                $fromUserId,
                $toUserId,
                $transferType,
                (int) $module->module_id,
                $this->company_id,
                $this->user_id,
                $formIds
            );

            if (!empty($result['ok'])) {
                $successNames[] = $module->module_name;
                $ttmCount += (int) $result['ttm_count'];
                continue;
            }

            $errorMessage = !empty($result['message']) ? $result['message'] : 'Transfer could not be completed.';
            $errorParts[] = $module->module_name . ': ' . $errorMessage;
        }

        if (empty($successNames)) {
            return array(
                'ok' => false,
                'message' => empty($errorParts) ? 'Transfer could not be completed.' : implode(' ', $errorParts),
            );
        }

        $message = 'Transfer completed in ' . implode(', ', $successNames) . '. '
            . $ttmCount . ' TTM record(s) were transferred.';
        if (!empty($errorParts)) {
            $message .= ' Failed in ' . implode(' ', $errorParts);
        }

        return array(
            'ok' => true,
            'message' => $message,
        );
    }

    private function moduleNames($modules)
    {
        $names = array();
        foreach ($modules as $module) {
            $names[] = $module->module_name;
        }

        return $names;
    }

    private function moduleIdList($modules)
    {
        $ids = array();
        foreach ($modules as $module) {
            $ids[] = (int) $module->module_id;
        }

        return $ids;
    }

    private function selectedFormLabel($moduleIds, $formIds)
    {
        if (empty($formIds)) {
            return '';
        }

        $names = array();
        foreach ($this->UserTaskTransferModel->getValidTransferForms($moduleIds, $formIds) as $form) {
            $names[] = $form->fvf_main_form_name . ' (ID: ' . (int) $form->fvf_main_form_id . ')';
        }

        return implode(', ', $names);
    }

    private function jsonError($message)
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'ok' => false,
                'message' => $message,
            )));
    }

    private function transferTypeLabel($transferType)
    {
        $types = $this->UserTaskTransferModel->getTransferTypes();
        return isset($types[$transferType]) ? $types[$transferType] : 'Transfer TTM Tasks Only';
    }
}
