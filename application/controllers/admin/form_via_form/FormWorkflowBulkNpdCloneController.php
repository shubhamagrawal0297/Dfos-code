<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * One-time bulk clone of NPD parent workflows into every other NPD module.
 * Calls FormViaFormCloneServiceModel::cloneWorkflow (same path as the workflow Clone modal).
 * Does not change that clone service.
 *
 * URL: admin/formviaform/form/bulk-clone-npd
 * Dry run (default): ?dry_run=1
 * Dry run one destination: ?dry_run=1&module_id=123
 * Apply one destination: ?confirm=1&module_id=123
 * Apply one module: ?confirm=1&module_limit=1
 * Continue: ?confirm=1&module_limit=1&after_module_id={last module id}
 * One click, all modules: ?confirm=1&auto=1
 * Start again from the first module: ?confirm=1&auto=1&reset=1
 *
 * @mitesh@05102026#NpdBulkClone
 */
class FormWorkflowBulkNpdCloneController extends CI_Controller
{
    private const SOURCE_MODULE_ID = 619;
    private const TARGET_DEPARTMENT_ID = 13;
    private const CLONE_TYPE = 'create_a_copy';
    private const SELECT_TYPE = 'with_question';
    /** Hidden, same code as the workflow list. */
    private const HIDDEN_WORKFLOW_STATUS = 8;
    private const MAX_MODULE_LIMIT = 5;
    private const LOG_FILE = 'npd_bulk_clone_619.log';
    private const DRY_RUN_LOG_FILE = 'npd_bulk_clone_619_dry_run.log';
    private const CHECKPOINT_FILE = 'npd_bulk_clone_619.checkpoint';

    /** @var int[] */
    private $sourceFormIds = [220394, 220397, 220398, 220404, 220406, 220415];

    public function run()
    {
        $this->guardLogin();
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');
        $this->db->save_queries = false;
        $this->load->model('FormViaFormCloneServiceModel');

        $dryRun = $this->isDryRun();
        $request = $this->readRequest($dryRun);
        $source = $this->loadSource();
        if (!$source['ok']) {
            $this->finishWithMessage($request, $source['message'], false);
            return;
        }

        if (!$dryRun && $request['auto'] && $request['format'] !== 'json') {
            $this->renderAutoRunner($request);
            return;
        }

        ignore_user_abort(true);

        $lock = null;
        if (!$dryRun && !$this->acquireApplyLock($lock)) {
            $this->finishWithMessage($request, 'Another bulk clone batch is still running. This page will retry that batch.', true);
            return;
        }

        $request = $this->resumeFromCheckpoint($request);
        $targets = $this->loadTargetModules((int) $source['company_id'], $request['only_module_id']);
        if ($request['only_module_id'] > 0 && empty($targets['modules'])) {
            $this->releaseApplyLock($lock);
            $this->finishWithMessage($request, $this->onlyModuleRejectReason($request['only_module_id'], (int) $source['company_id']), false);
            return;
        }

        $batch = $dryRun
            ? $targets['modules']
            : $this->sliceModules($targets['modules'], $request['after_module_id'], $request['module_limit']);

        $rows = $dryRun
            ? $this->buildPlanRows($source['forms'], $batch)
            : $this->applyClones($source['forms'], $batch, $request['only_module_id'] === 0);

        $this->appendLog($dryRun, $rows);
        $this->releaseApplyLock($lock);
        $this->finishReport($dryRun, $request, $source, $targets, $batch, $rows);
    }

    private function guardLogin()
    {
        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            exit;
        }

        $this->UrlAccessModel->validateModuleAccess();

        $role = (int) $this->session->userdata('is_user_logged_in')['USER_ROLE'];
        if ($role !== 2 && $role !== 7) {
            $this->renderLayout('APPLY', '<p>Only a company admin or IT admin can run this bulk clone. The one-to-one clone sends a workflow to another module for those roles only.</p>');
            exit;
        }
    }

    private function isDryRun()
    {
        return ((int) $this->input->get('dry_run') === 1) || ((int) $this->input->get('confirm') !== 1);
    }

    private function readRequest($dryRun)
    {
        $auto = (int) $this->input->get('auto') === 1;
        $moduleLimit = (int) $this->input->get('module_limit');
        if ($moduleLimit < 1) {
            $moduleLimit = $auto ? self::MAX_MODULE_LIMIT : 1;
        }
        if ($moduleLimit > self::MAX_MODULE_LIMIT) {
            $moduleLimit = self::MAX_MODULE_LIMIT;
        }

        $onlyModuleId = (int) $this->input->get('module_id');
        if ($onlyModuleId < 1) {
            $onlyModuleId = (int) $this->input->get('only_module_id');
        }

        $afterProvided = $this->input->get('after_module_id') !== null && $this->input->get('after_module_id') !== '';

        return [
            'dry_run' => $dryRun,
            'auto' => $auto,
            'format' => (string) $this->input->get('format'),
            'module_limit' => $moduleLimit,
            'after_module_id' => $afterProvided ? max(0, (int) $this->input->get('after_module_id')) : 0,
            'after_provided' => $afterProvided,
            'only_module_id' => max(0, $onlyModuleId),
            'reset' => (int) $this->input->get('reset') === 1,
        ];
    }

    private function resumeFromCheckpoint(array $request)
    {
        if ($request['dry_run'] || !$request['auto'] || $request['only_module_id'] > 0) {
            return $request;
        }

        $checkpoint = $this->readResumeModuleId();
        if ($checkpoint > $request['after_module_id']) {
            $request['after_module_id'] = $checkpoint;
        }

        return $request;
    }

    private function readResumeModuleId()
    {
        $path = APPPATH . 'logs/' . self::CHECKPOINT_FILE;
        if (!is_file($path)) {
            return 0;
        }

        return max(0, (int) trim((string) @file_get_contents($path)));
    }

    private function writeResumeModuleId($moduleId)
    {
        @file_put_contents(APPPATH . 'logs/' . self::CHECKPOINT_FILE, (string) (int) $moduleId, LOCK_EX);
    }

    /**
     * @return array{ok:bool,message?:string,company_id?:int,module_name?:string,forms?:array,secondaries?:array}
     */
    private function loadSource()
    {
        $module = $this->db->select('module_id, module_name, company_id, module_department')
            ->from('modules')
            ->where('module_id', self::SOURCE_MODULE_ID)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if (!$module) {
            return ['ok' => false, 'message' => 'Source module ' . self::SOURCE_MODULE_ID . ' was not found.'];
        }

        $sessionCompanyId = (int) $this->session->userdata('company_data')['company_id'];
        if ($sessionCompanyId !== (int) $module->company_id) {
            return ['ok' => false, 'message' => 'Your login company does not match module ' . self::SOURCE_MODULE_ID . '. Bulk clone was not started.'];
        }

        if ((int) $module->module_department !== self::TARGET_DEPARTMENT_ID) {
            return ['ok' => false, 'message' => 'Module ' . self::SOURCE_MODULE_ID . ' is not department ' . self::TARGET_DEPARTMENT_ID . '. Bulk clone was not started.'];
        }

        $forms = $this->loadSourceForms();
        if (count($forms) !== count($this->sourceFormIds)) {
            $found = array_column($forms, 'form_id');
            $missing = array_diff($this->sourceFormIds, $found);
            return [
                'ok' => false,
                'message' => 'These source form ids are missing, deleted, or not on module ' . self::SOURCE_MODULE_ID . ': ' . implode(', ', $missing) . '. Nothing was cloned.',
            ];
        }

        return [
            'ok' => true,
            'company_id' => (int) $module->company_id,
            'module_name' => $module->module_name,
            'forms' => $forms,
            'secondaries' => $this->loadSecondaryForms(),
        ];
    }

    private function loadSourceForms()
    {
        $rows = $this->db->select('fvf_main_form_id, fvf_main_form_name, module_id, company_id, clone_remark, workflow_approve_status, assigned_users, fvf_nc_users')
            ->from('form_via_form_main_forms')
            ->where_in('fvf_main_form_id', $this->sourceFormIds)
            ->where('module_id', self::SOURCE_MODULE_ID)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->get()
            ->result_array();

        $byId = [];
        foreach ($rows as $row) {
            $byId[(int) $row['fvf_main_form_id']] = [
                'form_id' => (int) $row['fvf_main_form_id'],
                'name' => (string) $row['fvf_main_form_name'],
                'company_id' => (int) $row['company_id'],
                'clone_remark' => (string) $row['clone_remark'],
                'workflow_approve_status' => (string) $row['workflow_approve_status'],
                'assigned_users' => $row['assigned_users'],
                'fvf_nc_users' => $row['fvf_nc_users'],
            ];
        }

        $ordered = [];
        foreach ($this->sourceFormIds as $formId) {
            if (isset($byId[$formId])) {
                $ordered[] = $byId[$formId];
            }
        }

        return $ordered;
    }

    private function loadSecondaryForms()
    {
        return $this->db->select('fvf_main_form_id, linked_main_form, fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where_in('linked_main_form', $this->sourceFormIds)
            ->where('is_secondary', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('linked_main_form', 'ASC')
            ->order_by('fvf_main_form_id', 'ASC')
            ->get()
            ->result_array();
    }

    private function loadTargetModules($companyId, $onlyModuleId)
    {
        $eligible = $this->targetModuleQuery($companyId, 0);
        if ($onlyModuleId > 0) {
            $eligible->where('module_id', $onlyModuleId);
        }

        $modules = [];
        foreach ($eligible->get()->result_array() as $row) {
            $modules[] = [
                'module_id' => (int) $row['module_id'],
                'module_name' => (string) $row['module_name'],
                'workflow_limit_flag' => (int) $row['workflow_limit_flag'],
            ];
        }

        return [
            'modules' => $modules,
            'excluded' => $onlyModuleId > 0 ? [] : $this->loadExcludedModules($companyId),
        ];
    }

    private function targetModuleQuery($companyId, $moduleStatus)
    {
        return $this->db->select('module_id, module_name, workflow_limit_flag, module_status')
            ->from('modules')
            ->where('company_id', (int) $companyId)
            ->where('module_department', self::TARGET_DEPARTMENT_ID)
            ->where('module_type', 'form_via_form')
            ->where('module_status', (int) $moduleStatus)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('module_id !=', self::SOURCE_MODULE_ID)
            ->order_by('module_id', 'ASC');
    }

    private function loadExcludedModules($companyId)
    {
        $excluded = [[
            'module_id' => self::SOURCE_MODULE_ID,
            'module_name' => 'Parent module',
            'reason' => 'Module ' . self::SOURCE_MODULE_ID . ' is the parent. It is not a clone destination.',
        ]];

        $inactive = $this->targetModuleQuery($companyId, 1)->get()->result_array();
        foreach ($inactive as $row) {
            $excluded[] = [
                'module_id' => (int) $row['module_id'],
                'module_name' => (string) $row['module_name'],
                'reason' => 'Module is inactive (module_status=1). The clone destination list only includes active modules.',
            ];
        }

        $deleted = $this->db->select('module_id, module_name')
            ->from('modules')
            ->where('company_id', (int) $companyId)
            ->where('module_department', self::TARGET_DEPARTMENT_ID)
            ->where('module_id !=', self::SOURCE_MODULE_ID)
            ->where('deleted_at !=', '0000-00-00 00:00:00')
            ->get()
            ->result_array();

        foreach ($deleted as $row) {
            $excluded[] = [
                'module_id' => (int) $row['module_id'],
                'module_name' => (string) $row['module_name'],
                'reason' => 'Module is deleted. It is not a clone destination.',
            ];
        }

        return $excluded;
    }

    private function onlyModuleRejectReason($moduleId, $companyId)
    {
        if ($moduleId === self::SOURCE_MODULE_ID) {
            return 'Module ' . self::SOURCE_MODULE_ID . ' is the parent and is not a clone destination.';
        }

        $module = $this->db->select('module_id, module_name, company_id, module_department, module_type, module_status, deleted_at')
            ->from('modules')
            ->where('module_id', $moduleId)
            ->get()
            ->row();

        if (!$module) {
            return 'Module ' . $moduleId . ' was not found.';
        }
        if ((int) $module->company_id !== $companyId) {
            return 'Module ' . $moduleId . ' is not in the same company as module ' . self::SOURCE_MODULE_ID . '.';
        }
        if ((int) $module->module_department !== self::TARGET_DEPARTMENT_ID) {
            return 'Module ' . $moduleId . ' is not department 13.';
        }
        if ($module->deleted_at !== '0000-00-00 00:00:00') {
            return 'Module ' . $moduleId . ' is deleted.';
        }
        if ((string) $module->module_type !== 'form_via_form') {
            return 'Module ' . $moduleId . ' is not a form_via_form module.';
        }
        if ((int) $module->module_status !== 0) {
            return 'Module ' . $moduleId . ' is inactive. The clone destination list only includes active modules.';
        }

        return 'Module ' . $moduleId . ' is not an eligible destination.';
    }

    private function sliceModules(array $modules, $afterModuleId, $moduleLimit)
    {
        $batch = [];
        foreach ($modules as $module) {
            if ($module['module_id'] <= $afterModuleId) {
                continue;
            }
            $batch[] = $module;
            if (count($batch) >= $moduleLimit) {
                break;
            }
        }

        return $batch;
    }

    private function buildPlanRows(array $forms, array $modules)
    {
        $existing = $this->existingNameMap($forms, $modules);
        $counts = $this->workflowCounts($modules, (int) $forms[0]['company_id']);
        $rows = [];

        foreach ($modules as $module) {
            $running = $counts[$module['module_id']] ?? 0;
            foreach ($forms as $form) {
                $key = $module['module_id'] . '|' . $form['name'];
                $rows[] = $this->classifyPlanRow($form, $module, $existing[$key] ?? 0, $running);
            }
        }

        return $rows;
    }

    private function classifyPlanRow(array $form, array $module, $existingFormId, &$runningCount)
    {
        if ($existingFormId > 0) {
            return $this->makeRow($module, $form, 'skip', 'Form name already exists in this module. Existing form id ' . $existingFormId . '.', null);
        }

        $limit = (int) $module['workflow_limit_flag'];
        if ($runningCount > 0 && $runningCount >= $limit) {
            return $this->makeRow(
                $module,
                $form,
                'fail',
                'Maximum workflow creation limit exceeded. Current ' . $runningCount . ', limit ' . $limit . '.',
                null
            );
        }

        $runningCount++;
        return $this->makeRow($module, $form, 'planned', 'Ready to clone. This form name is not in the destination module.', null);
    }

    private function applyClones(array $forms, array $modules, $trackResume)
    {
        $rows = [];
        foreach ($modules as $module) {
            foreach ($forms as $form) {
                $rows[] = $this->cloneOne($form, $module);
            }
            if ($trackResume) {
                $this->writeResumeModuleId((int) $module['module_id']);
            }
        }

        return $rows;
    }

    private function cloneOne(array $form, array $module)
    {
        $existingFormId = $this->findExistingFormId((int) $module['module_id'], $form['name']);
        if ($existingFormId > 0) {
            return $this->makeRow($module, $form, 'skip', 'Form name already exists in this module. Existing form id ' . $existingFormId . '.', null);
        }

        $limitMessage = $this->workflowLimitMessage((int) $module['module_id'], (int) $form['company_id']);
        if ($limitMessage !== null) {
            return $this->makeRow($module, $form, 'fail', $limitMessage, null);
        }

        $this->db->trans_start();
        try {
            $result = $this->FormViaFormCloneServiceModel->cloneWorkflow([
                'fvf_main_form_id' => $form['form_id'],
                'moduleID' => (int) $module['module_id'],
                'cloneType' => self::CLONE_TYPE,
                'selectType' => self::SELECT_TYPE,
                'remark' => $form['clone_remark'] !== '' ? $form['clone_remark'] : $form['name'],
                'clone_assigned_users' => null,
                'user_id' => (int) $this->session->userdata('is_user_logged_in')['USER_ID'],
                'company_id' => (int) $form['company_id'],
                'user_role' => (int) $this->session->userdata('is_user_logged_in')['USER_ROLE'],
                'session_module_id' => self::SOURCE_MODULE_ID,
                'form_overrides' => $this->mainFormOverrides($form),
            ]);

            if ($this->db->trans_status() === false || empty($result['success'])) {
                $this->db->trans_rollback();
                $message = !empty($result['message']) ? $result['message'] : 'Transaction failed. Changes rolled back.';
                return $this->makeRow($module, $form, 'fail', $message, null);
            }

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                return $this->makeRow($module, $form, 'fail', 'Transaction failed. Changes rolled back.', null);
            }

            return $this->makeRow($module, $form, 'success', 'Cloned successfully.', (int) $result['new_form_id']);
        } catch (Throwable $e) {
            $this->db->trans_rollback();
            log_message('error', 'NPD bulk clone failed: ' . $e->getMessage());
            return $this->makeRow($module, $form, 'fail', 'Cloning failed. ' . $this->shortMessage($e->getMessage()), null);
        }
    }

    /**
     * Applied only to the cloned main form, after cloneWorkflow's own cross-module clears.
     * User-node users and NC users are put back from the source form. Status is Hidden (8).
     * Secondary forms already keep their own assigned users inside cloneWorkflow.
     */
    private function mainFormOverrides(array $form)
    {
        return [
            'fvf_main_form_name' => $form['name'],
            'workflow_approve_status' => self::HIDDEN_WORKFLOW_STATUS,
            'assigned_users' => $form['assigned_users'],
            'fvf_nc_users' => $form['fvf_nc_users'],
        ];
    }

    private function findExistingFormId($moduleId, $formName)
    {
        $row = $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('module_id', (int) $moduleId)
            ->where('fvf_main_form_name', $formName)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->limit(1)
            ->get()
            ->row();

        return $row ? (int) $row->fvf_main_form_id : 0;
    }

    private function existingNameMap(array $forms, array $modules)
    {
        $moduleIds = array_column($modules, 'module_id');
        $names = array_column($forms, 'name');
        if (empty($moduleIds) || empty($names)) {
            return [];
        }

        $rows = $this->db->select('module_id, fvf_main_form_id, fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where_in('module_id', $moduleIds)
            ->where_in('fvf_main_form_name', $names)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->get()
            ->result_array();

        $map = [];
        foreach ($rows as $row) {
            $key = (int) $row['module_id'] . '|' . $row['fvf_main_form_name'];
            if (!isset($map[$key])) {
                $map[$key] = (int) $row['fvf_main_form_id'];
            }
        }

        return $map;
    }

    private function workflowCounts(array $modules, $companyId)
    {
        $moduleIds = array_column($modules, 'module_id');
        if (empty($moduleIds)) {
            return [];
        }

        $rows = $this->db->select('module_id, COUNT(fvf_main_form_id) AS total_workflow', false)
            ->from('form_via_form_main_forms')
            ->where('company_id', (int) $companyId)
            ->where_in('module_id', $moduleIds)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_by('module_id')
            ->get()
            ->result_array();

        $counts = [];
        foreach ($rows as $row) {
            $counts[(int) $row['module_id']] = (int) $row['total_workflow'];
        }

        return $counts;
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
            return 'Maximum workflow creation limit exceeded. Current ' . (int) $totalForms->total_workflow . ', limit ' . (int) $totalForms->workflow_limit_flag . '.';
        }

        return null;
    }

    private function makeRow(array $module, array $form, $status, $reason, $newFormId)
    {
        return [
            'module_id' => (int) $module['module_id'],
            'module_name' => (string) $module['module_name'],
            'form_id' => (int) $form['form_id'],
            'form_name' => (string) $form['name'],
            'status' => $status,
            'reason' => $reason,
            'new_form_id' => $newFormId,
        ];
    }

    private function shortMessage($message)
    {
        $message = trim((string) $message);
        if (strlen($message) <= 400) {
            return $message;
        }

        return substr($message, 0, 400) . '...';
    }

    private function acquireApplyLock(&$lock)
    {
        $path = APPPATH . 'logs/' . self::LOG_FILE . '.lock';
        $lock = @fopen($path, 'c');
        if (!$lock) {
            return true;
        }

        return flock($lock, LOCK_EX | LOCK_NB);
    }

    private function releaseApplyLock($lock)
    {
        if (!$lock) {
            return;
        }

        flock($lock, LOCK_UN);
        fclose($lock);
    }

    private function appendLog($dryRun, array $rows)
    {
        $path = APPPATH . 'logs/' . ($dryRun ? self::DRY_RUN_LOG_FILE : self::LOG_FILE);
        $mode = $dryRun ? 'DRY_RUN' : 'APPLY';
        $lines = [date('Y-m-d H:i:s') . ' ' . $mode . ' rows=' . count($rows)];
        foreach ($rows as $row) {
            $lines[] = implode(' | ', [
                $mode,
                'module=' . $row['module_id'],
                $row['module_name'],
                'source_form=' . $row['form_id'],
                $row['form_name'],
                'status=' . $row['status'],
                'new_form=' . ($row['new_form_id'] ?: '-'),
                $row['reason'],
            ]);
        }
        $lines[] = '';
        $flags = $dryRun ? LOCK_EX : (FILE_APPEND | LOCK_EX);
        @file_put_contents($path, implode(PHP_EOL, $lines) . PHP_EOL, $flags);
    }

    private function pageUrl(array $query)
    {
        return site_url('admin/formviaform/form/bulk-clone-npd') . '?' . http_build_query($query);
    }

    private function finishWithMessage(array $request, $message, $retry)
    {
        if ($request['format'] === 'json') {
            $this->emitJson([
                'ok' => false,
                'retry' => $retry,
                'done' => false,
                'message' => $message,
            ]);
            return;
        }

        $this->renderLayout($request['dry_run'] ? 'DRY RUN' : 'APPLY', '<p>' . $this->h($message) . '</p>');
    }

    private function finishReport($dryRun, array $request, array $source, array $targets, array $batch, array $rows)
    {
        $counts = $this->countRows($rows);
        $lastModuleId = empty($batch) ? $request['after_module_id'] : (int) $batch[count($batch) - 1]['module_id'];
        $remaining = $this->countRemaining($targets['modules'], $lastModuleId);
        $done = $remaining === 0 || empty($batch);

        if ($request['format'] === 'json') {
            $this->emitJson([
                'ok' => true,
                'retry' => false,
                'done' => $done,
                'message' => $done ? 'All destination modules have been processed.' : 'Batch completed.',
                'last_module_id' => $lastModuleId,
                'remaining' => $remaining,
                'total_modules' => count($targets['modules']),
                'counts' => $counts,
                'rows' => $rows,
            ]);
            return;
        }

        $body = $this->reportBody($dryRun, $request, $source, $targets, $rows, $counts, $lastModuleId, $remaining);
        $this->renderLayout($dryRun ? 'DRY RUN' : 'APPLY', $body);
    }

    private function emitJson(array $payload)
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload);
    }

    private function renderAutoRunner(array $request)
    {
        if ($request['reset']) {
            $this->writeResumeModuleId(0);
        }

        $config = json_encode([
            'batchUrl' => site_url('admin/formviaform/form/bulk-clone-npd'),
            'moduleLimit' => (int) $request['module_limit'],
            'moduleId' => (int) $request['only_module_id'],
            'reset' => $request['reset'],
        ]);

        $body = '<p><b>Automatic run.</b> This tab clones 5 modules at a time until every destination is done. Keep the tab open.</p>';
        $body .= '<p>If a batch fails, it retries the same modules. Forms already cloned are skipped. If you close the tab, open this same URL again and it continues from the last finished module.</p>';
        $body .= '<p id="status">Starting...</p>';
        $body .= '<p>Success: <b id="count-success">0</b> | Skipped: <b id="count-skip">0</b> | Failed: <b id="count-fail">0</b> | Remaining modules: <b id="count-remaining">...</b></p>';
        $body .= '<p><button type="button" id="stopBtn">Stop</button></p>';
        $body .= '<table id="log"><tr><th>#</th><th>Module ID</th><th>Module name</th><th>Source form ID</th><th>Form name</th><th>Result</th><th>New form ID</th><th>Reason</th></tr></table>';
        $body .= '<script>var npdAutoConfig = ' . $config . ';</script>';
        $body .= $this->autoRunnerScript();
        $this->renderLayout('AUTO', $body);
    }

    private function autoRunnerScript()
    {
        return <<<'HTML'
<script>
(function () {
    var cursor = npdAutoConfig.reset ? 0 : null;
    var stop = false;
    var totals = {success: 0, skip: 0, fail: 0};
    var rowNumber = 0;
    var statusNode = document.getElementById('status');
    var logNode = document.getElementById('log');

    document.getElementById('stopBtn').onclick = function () {
        stop = true;
        statusNode.textContent = 'Stopped. Open this same URL again to continue from the last finished module.';
    };

    function addCount(counts) {
        if (!counts) return;
        totals.success += counts.success || 0;
        totals.skip += counts.skip || 0;
        totals.fail += counts.fail || 0;
        document.getElementById('count-success').textContent = String(totals.success);
        document.getElementById('count-skip').textContent = String(totals.skip);
        document.getElementById('count-fail').textContent = String(totals.fail);
    }

    function addRows(rows) {
        (rows || []).forEach(function (row) {
            rowNumber += 1;
            var tr = document.createElement('tr');
            tr.className = row.status || '';
            [rowNumber, row.module_id, row.module_name, row.form_id, row.form_name, row.status, row.new_form_id || '-', row.reason].forEach(function (value) {
                var td = document.createElement('td');
                td.textContent = value === null || value === undefined ? '' : String(value);
                tr.appendChild(td);
            });
            logNode.appendChild(tr);
        });
    }

    function nextUrl() {
        var params = new URLSearchParams();
        params.set('confirm', '1');
        params.set('auto', '1');
        params.set('format', 'json');
        params.set('module_limit', String(npdAutoConfig.moduleLimit));
        if (npdAutoConfig.moduleId) {
            params.set('module_id', String(npdAutoConfig.moduleId));
        }
        if (cursor !== null) {
            params.set('after_module_id', String(cursor));
        }
        return npdAutoConfig.batchUrl + '?' + params.toString();
    }

    function retryLater(message) {
        if (stop) return;
        statusNode.textContent = message;
        setTimeout(runBatch, 10000);
    }

    function runBatch() {
        if (stop) return;
        statusNode.textContent = 'Cloning the next ' + npdAutoConfig.moduleLimit + ' modules...';
        fetch(nextUrl(), {credentials: 'same-origin', cache: 'no-store'})
            .then(function (response) { return response.text(); })
            .then(function (text) {
                var data;
                try {
                    data = JSON.parse(text);
                } catch (error) {
                    retryLater('The server did not return a result. Retrying in 10 seconds. If this keeps happening, log in again and open this same URL.');
                    return;
                }
                if (!data.ok && data.retry) {
                    retryLater((data.message || 'Batch is still running.') + ' Retrying in 10 seconds.');
                    return;
                }
                if (!data.ok) {
                    statusNode.textContent = data.message || 'Stopped.';
                    return;
                }
                addRows(data.rows);
                addCount(data.counts);
                document.getElementById('count-remaining').textContent = String(data.remaining);
                cursor = data.last_module_id;
                if (data.done) {
                    statusNode.textContent = 'Finished. Every destination module in this run has been processed.';
                    return;
                }
                statusNode.textContent = 'Remaining modules: ' + data.remaining + '. Continuing...';
                runBatch();
            })
            .catch(function () {
                retryLater('The request failed. Retrying the same modules in 10 seconds. Forms already cloned are skipped.');
            });
    }

    runBatch();
})();
</script>
HTML;
    }

    private function countRows(array $rows)
    {
        $counts = ['planned' => 0, 'success' => 0, 'skip' => 0, 'fail' => 0];
        foreach ($rows as $row) {
            if (isset($counts[$row['status']])) {
                $counts[$row['status']]++;
            }
        }

        return $counts;
    }

    private function countRemaining(array $modules, $lastModuleId)
    {
        $remaining = 0;
        foreach ($modules as $module) {
            if ($module['module_id'] > $lastModuleId) {
                $remaining++;
            }
        }

        return $remaining;
    }

    private function reportBody($dryRun, array $request, array $source, array $targets, array $rows, array $counts, $lastModuleId, $remaining)
    {
        $html = $this->summaryHtml($dryRun, $request, $source, $targets, $counts, $lastModuleId, $remaining);
        $html .= $this->sourceFormsHtml($source);
        $html .= $this->excludedHtml($targets['excluded']);
        $html .= $this->rowsHtml($rows);
        return $html;
    }

    private function summaryHtml($dryRun, array $request, array $source, array $targets, array $counts, $lastModuleId, $remaining)
    {
        $mode = $dryRun
            ? 'DRY RUN. No forms were cloned. Add confirm=1 to apply.'
            : 'APPLY. This batch was written. Open the next URL for the following modules.';

        $nextQuery = [
            'confirm' => 1,
            'module_limit' => $request['module_limit'],
            'after_module_id' => $lastModuleId,
        ];
        if ($request['only_module_id'] > 0) {
            $nextQuery['module_id'] = $request['only_module_id'];
        }

        $destinationScope = $request['only_module_id'] > 0
            ? 'module ' . (int) $request['only_module_id'] . ' only'
            : 'all eligible department ' . self::TARGET_DEPARTMENT_ID . ' modules';

        $html = '<p><b>' . $this->h($mode) . '</b></p>';
        $html .= '<ul>';
        $html .= '<li>Source module: ' . self::SOURCE_MODULE_ID . ' - ' . $this->h($source['module_name']) . '</li>';
        $html .= '<li>Destination scope: ' . $this->h($destinationScope) . '</li>';
        $html .= '<li>Clone type: Create a copy (' . self::CLONE_TYPE . '), With Questions (' . self::SELECT_TYPE . ')</li>';
        $html .= '<li>Cloned form name: same as module ' . self::SOURCE_MODULE_ID . '. The -Copy suffix from the modal is not used.</li>';
        $html .= '<li>Workflow status on the cloned main form: Hidden (' . self::HIDDEN_WORKFLOW_STATUS . ').</li>';
        $html .= '<li>User node and NC users: copied from the source form.</li>';
        $html .= '<li>Assign Part Code: copied from the source form on module ' . self::SOURCE_MODULE_ID . '.</li>';
        $html .= '<li>Eligible destination modules (department ' . self::TARGET_DEPARTMENT_ID . ', active, excluding ' . self::SOURCE_MODULE_ID . '): ' . count($targets['modules']) . '</li>';
        $html .= '<li>Planned: ' . (int) $counts['planned'] . ' | Success: ' . (int) $counts['success'] . ' | Skipped: ' . (int) $counts['skip'] . ' | Failed: ' . (int) $counts['fail'] . '</li>';
        $html .= '<li>Server log: application/logs/' . ($dryRun ? self::DRY_RUN_LOG_FILE : self::LOG_FILE) . '</li>';
        $html .= '</ul>';

        if ($dryRun) {
            $autoQuery = ['confirm' => 1, 'auto' => 1, 'module_limit' => self::MAX_MODULE_LIMIT];
            if ($request['only_module_id'] > 0) {
                $autoQuery['module_id'] = $request['only_module_id'];
            }
            $html .= '<p>One click for every remaining module:<br><a href="' . $this->h($this->pageUrl($autoQuery)) . '">' . $this->h($this->pageUrl($autoQuery)) . '</a></p>';
            $html .= '<p>Keep that tab open. It clones 5 modules at a time and continues by itself. If a batch fails, it retries. Forms already cloned are skipped. If the tab is closed, open the same URL again.</p>';
            return $html;
        }

        if ($remaining > 0 && $request['only_module_id'] === 0) {
            $html .= '<p>Modules still remaining after this batch: ' . (int) $remaining . '</p>';
            $html .= '<p>Next batch:<br><a href="' . $this->h($this->pageUrl($nextQuery)) . '">' . $this->h($this->pageUrl($nextQuery)) . '</a></p>';
            return $html;
        }

        $html .= '<p>No destination modules remain after this batch.</p>';
        return $html;
    }

    private function sourceFormsHtml(array $source)
    {
        $html = '<h3>Source forms on module ' . self::SOURCE_MODULE_ID . '</h3><table><tr><th>Form ID</th><th>Form name</th><th>Assign Part Code</th><th>Workflow status</th></tr>';
        foreach ($source['forms'] as $form) {
            $html .= '<tr><td>' . (int) $form['form_id'] . '</td><td>' . $this->h($form['name']) . '</td><td>' . $this->h($form['clone_remark']) . '</td><td>' . $this->h($form['workflow_approve_status']) . '</td></tr>';
        }
        $html .= '</table>';

        $html .= '<h3>Secondary forms cloned with each main form</h3>';
        if (empty($source['secondaries'])) {
            return $html . '<p>None.</p>';
        }

        $html .= '<table><tr><th>Secondary form ID</th><th>Parent form ID</th><th>Name</th></tr>';
        foreach ($source['secondaries'] as $row) {
            $html .= '<tr><td>' . (int) $row['fvf_main_form_id'] . '</td><td>' . (int) $row['linked_main_form'] . '</td><td>' . $this->h($row['fvf_main_form_name']) . '</td></tr>';
        }

        return $html . '</table>';
    }

    private function excludedHtml(array $excluded)
    {
        if (empty($excluded)) {
            return '';
        }

        $html = '<h3>Modules not used as destinations</h3><table><tr><th>Module ID</th><th>Module name</th><th>Reason</th></tr>';
        foreach ($excluded as $row) {
            $html .= '<tr><td>' . (int) $row['module_id'] . '</td><td>' . $this->h($row['module_name']) . '</td><td>' . $this->h($row['reason']) . '</td></tr>';
        }

        return $html . '</table>';
    }

    private function rowsHtml(array $rows)
    {
        $html = '<h3>Clone log</h3>';
        if (empty($rows)) {
            return $html . '<p>No module/form rows in this batch.</p>';
        }

        $html .= '<table><tr><th>#</th><th>Module ID</th><th>Module name</th><th>Source form ID</th><th>Form name</th><th>Result</th><th>New form ID</th><th>Reason</th></tr>';
        $index = 1;
        foreach ($rows as $row) {
            $html .= '<tr class="' . $this->h($row['status']) . '">';
            $html .= '<td>' . $index . '</td>';
            $html .= '<td>' . (int) $row['module_id'] . '</td>';
            $html .= '<td>' . $this->h($row['module_name']) . '</td>';
            $html .= '<td>' . (int) $row['form_id'] . '</td>';
            $html .= '<td>' . $this->h($row['form_name']) . '</td>';
            $html .= '<td>' . $this->h($row['status']) . '</td>';
            $html .= '<td>' . ($row['new_form_id'] ? (int) $row['new_form_id'] : '-') . '</td>';
            $html .= '<td>' . $this->h($row['reason']) . '</td>';
            $html .= '</tr>';
            $index++;
        }

        return $html . '</table>';
    }

    private function renderLayout($title, $body)
    {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>NPD bulk clone</title>';
        echo '<style>body{font-family:Arial,sans-serif;margin:24px;color:#1f2933}table{border-collapse:collapse;width:100%;margin:12px 0 28px}th,td{border:1px solid #d5dde5;padding:6px 8px;text-align:left;vertical-align:top}th{background:#f4f7fb}tr.success td{background:#e8f7ee}tr.skip td{background:#fff8e6}tr.fail td{background:#fdecec}tr.planned td{background:#f7fbff}a{word-break:break-all}</style>';
        echo '</head><body>';
        echo '<h2>NPD bulk clone - ' . $this->h($title) . '</h2>';
        echo $body;
        echo '</body></html>';
    }

    private function h($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
