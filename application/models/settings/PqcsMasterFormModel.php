<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@mitesh@25082026#PqcsVendorMaterialBot

/**
 * Generates PQCS master forms for pqcs_vendor_material_validation rows and reports
 * the form ids that were created, so the caller can trigger the clone mail bot.
 */
class PqcsMasterFormModel extends CI_Model {

    const TABLE = 'pqcs_vendor_material_validation';
    const MASTER_WORKFLOW_STATUS = 7;
    const MODULE_DEPARTMENT = 2;
    const CLONE_REMARK = 'Auto Generated PQCS Form';
    const JOB_TYPE = 'pqcs_generate_master_forms';
    const JOB_CHUNK_SIZE = 500;
    const GENERATION_LOCK_WAIT_SECONDS = 120;

    public function __construct() {
        parent::__construct();
        $this->load->model('FormViaFormCloneServiceModel');
        $this->load->model('v3/BotModel');
    }

    /**
     * Rows targeted by id, regardless of is_workflow_created. Re-running is safe because
     * generateForRows() skips a row when a form whose name starts with P_{vendor}_{material} already exists in the module.
     *
     * @param array<int> $ids
     * @return array<int,object>
     */
    public function getRowsByIds($ids) {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $ids))));
        if (!$ids) {
            return array();
        }

        return $this->db->from(self::TABLE)
            ->where_in('id', $ids)
            ->where('deleted_at IS NULL', null, false)
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Pending rows within an id range, as used by the admin/pqcs/generate-master-forms URL.
     *
     * @return array<int,object>
     */
    public function getPendingRowsByIdRange($from, $to) {
        $this->db->from(self::TABLE)
            ->where('deleted_at IS NULL', null, false)
            ->where('id >=', (int) $from)
            ->where('id <=', (int) $to);

        // Only rows that generate-master-forms has not attempted yet.
        // is_workflow_created is not used here: older created rows still have run_status = 0.
        // if ($this->hasRunStatusColumn()) {
        //     $this->db->group_start()
        //         ->where('run_status', 0)
        //         ->or_where('run_status IS NULL', null, false)
        //         ->group_end();
        // } else {
        //     $this->db->where('is_workflow_created', 0);
        // }

        $this->db->where('is_workflow_created', 0);

        return $this->db->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    /**
     * Clone the module master form once per row.
     *
     * @param array<int,object> $rows
     * @return array{messages:array<int,string>, form_ids:array<int,int>, forms_by_module:array<int,array<int,int>>, created_forms:array<int,array{form_id:int, module_id:int, module_name:string}>, created:int, skipped:int, failed:int}
     */
    public function generateForRows($rows, $matchExactName = false) {
        set_time_limit(0);

        $result = array(
            'messages' => array(),
            'form_ids' => array(),
            'forms_by_module' => array(),
            'created_forms' => array(),
            'created' => 0,
            'skipped' => 0,
            'failed' => 0,
        );

        foreach ((array) $rows as $row) {
            $rowResult = $this->generateForRow($row, $matchExactName);
            $this->markRowRun((int) $row->id, $rowResult['message']);
            $result['messages'][] = $rowResult['message'];

            if ($rowResult['status'] === 'created') {
                $moduleId = (int) $rowResult['module_id'];
                $formId = (int) $rowResult['form_id'];
                $result['form_ids'][] = $formId;
                $result['forms_by_module'][$moduleId][] = $formId;
                $result['created_forms'][] = array(
                    'form_id' => $formId,
                    'module_id' => $moduleId,
                    'module_name' => $rowResult['module_name'],
                );
                $result['created']++;
            } elseif ($rowResult['status'] === 'skipped') {
                $result['skipped']++;
            } else {
                $result['failed']++;
            }
        }

        return $result;
    }

    /**
     * One bot call per module carrying the comma separated form ids created for that module.
     *
     * @param array<int,array<int,int>> $formsByModule
     * @return int Number of bot calls that were accepted
     */
    public function triggerCloneBot($formsByModule) {
        $triggered = 0;

        foreach ((array) $formsByModule as $moduleId => $formIds) {
            $formIds = array_values(array_unique(array_filter(array_map('intval', (array) $formIds))));
            if (!$formIds) {
                continue;
            }

            $isTriggered = $this->BotModel->pqcsVendorMaterialFormBot(array(
                'module_id' => (int) $moduleId,
                'form_id_list' => implode(',', $formIds),
            ));

            if ($isTriggered) {
                $triggered++;
            }
        }

        return $triggered;
    }

    /**
     * Generate the master forms for the given rows and trigger the bot for whatever was created.
     *
     * @param array<int> $ids
     */
    public function generateAndNotifyForIds($ids) {
        $rows = $this->getRowsByIds($ids);
        if (!$rows) {
            return array(
                'messages' => array(),
                'form_ids' => array(),
                'forms_by_module' => array(),
                'created_forms' => array(),
                'created' => 0,
                'skipped' => 0,
                'failed' => 0,
                'bot_calls' => 0,
            );
        }

        $result = $this->generateForRows($rows);
        $result['bot_calls'] = $this->triggerCloneBot($result['forms_by_module']);

        return $result;
    }

    /**
     * Same clone and bot call as generateAndNotifyForIds, but only an exact form name counts as existing.
     * Used by the row Check action. The prefix rule on the normal create path is unchanged.
     *
     * @param array<int> $ids
     */
    public function generateExactAndNotifyForIds($ids) {
        $rows = $this->getRowsByIds($ids);
        if (!$rows) {
            return array(
                'messages' => array(),
                'form_ids' => array(),
                'forms_by_module' => array(),
                'created_forms' => array(),
                'created' => 0,
                'skipped' => 0,
                'failed' => 0,
                'bot_calls' => 0,
            );
        }

        $result = $this->generateForRows($rows, true);
        $result['bot_calls'] = $this->triggerCloneBot($result['forms_by_module']);

        return $result;
    }

    /**
     * Same generation and bot call as generateAndNotifyForIds, without re-sorting ids to ascending.
     *
     * @param array<int> $ids
     */
    public function generateAndNotifyPreservingOrder($ids) {
        $ids = array_values(array_filter(array_map('intval', (array) $ids)));
        $rows = $this->sortRowsByGivenIds($this->getRowsByIds($ids), $ids);
        if (!$rows) {
            return array(
                'messages' => array(),
                'form_ids' => array(),
                'forms_by_module' => array(),
                'created_forms' => array(),
                'created' => 0,
                'skipped' => 0,
                'failed' => 0,
                'bot_calls' => 0,
            );
        }

        $result = $this->generateForRows($rows);
        $result['bot_calls'] = $this->triggerCloneBot($result['forms_by_module']);

        return $result;
    }

    /**
     * @param array<int,object> $rows
     * @param array<int> $ids
     * @return array<int,object>
     */
    private function sortRowsByGivenIds($rows, $ids) {
        $byId = array();
        foreach ($rows as $row) {
            $byId[(int) $row->id] = $row;
        }

        $ordered = array();
        foreach ($ids as $id) {
            $id = (int) $id;
            if (!isset($byId[$id])) {
                continue;
            }
            $ordered[] = $byId[$id];
        }

        return $ordered;
    }

    /**
     * Queues workflow creation in the caller's id order. The listing passes active records newest first.
     *
     * @param array<int> $ids
     * @return int Number of jobs queued
     */
    public function queueOrderedWorkflowCreation($ids) {
        return $this->queueGenerationForIds($ids, self::JOB_CHUNK_SIZE, true);
    }

    /**
     * Hand the rows to the background worker instead of generating inline, so a bulk import
     * returns immediately. Split into chunks so one oversized job cannot stall or retry forever.
     * $preserveOrder is only set by the listing bulk action. Existing callers leave it false,
     * so those jobs still run in ascending id order.
     *
     * @param array<int> $ids
     * @return int Number of jobs queued
     */
    public function queueGenerationForIds($ids, $chunkSize = self::JOB_CHUNK_SIZE, $preserveOrder = false) {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $ids))));
        if (!$ids) {
            return 0;
        }

        $queued = 0;

        foreach (array_chunk($ids, (int) $chunkSize) as $chunk) {
            $this->db->insert('jobs', array(
                'job_type' => self::JOB_TYPE,
                'status' => 'pending',
                'created_at' => date('Y-m-d H:i:s'),
                'payload' => json_encode(array('ids' => $chunk)),
            ));

            $jobId = (int) $this->db->insert_id();
            if (!$jobId) {
                continue;
            }

            //The worker runs in CLI where site_url() cannot be built, so the callable url is stored now
            $token = bin2hex(random_bytes(16));
            $payload = array(
                'ids' => $chunk,
                'token' => $token,
                'api_url' => site_url() . 'api/v3/pqcs/generate-master-forms/' . $jobId . '?token=' . $token,
            );
            if ($preserveOrder) {
                $payload['preserve_order'] = true;
            }
            $this->db->where('id', $jobId)->update('jobs', array(
                'payload' => json_encode($payload),
            ));

            $this->Sitefunction->processJob($jobId);
            $queued++;
        }

        return $queued;
    }

    /**
     * Runs one queued job. Called by the api endpoint the worker hits.
     *
     * @return array{success:bool, message:string, created?:int, skipped?:int, failed?:int, form_ids?:array<int,int>, bot_calls?:int}
     */
    public function runQueuedJob($jobId, $token) {
        $job = $this->db->from('jobs')
            ->where('id', (int) $jobId)
            ->where('job_type', self::JOB_TYPE)
            ->get()
            ->row();

        if (!$job) {
            return array('success' => false, 'message' => 'Job not found.');
        }

        $payload = json_decode($job->payload, true);
        $expectedToken = $payload['token'] ?? '';

        if (!$expectedToken || !is_string($token) || !hash_equals($expectedToken, $token)) {
            return array('success' => false, 'message' => 'Invalid token.');
        }

        $ids = $payload['ids'] ?? array();
        if (!$ids) {
            return array('success' => false, 'message' => 'Job carries no ids.');
        }

        // Existing jobs have no preserve_order flag and keep the original ascending run.
        $result = !empty($payload['preserve_order'])
            ? $this->generateAndNotifyPreservingOrder($ids)
            : $this->generateAndNotifyForIds($ids);
        $result['success'] = true;
        $result['message'] = 'Processed ' . count($ids) . ' row(s).';

        return $result;
    }

    /**
     * Checksheet name the row's workflow is stored under.
     */
    public function buildCheckSheetName($row) {
        $row = (object) $row;
        return 'P_' . $row->scp_vendor . '_' . $row->material . '_' . $row->part_name;
    }

    /**
     * Existence prefix: P_{vendor}_{material}. A form already exists when its name matches P_{vendor}_{material}%.
     */
    public function buildCheckSheetNamePrefix($row) {
        $row = (object) $row;
        return 'P_' . $row->scp_vendor . '_' . $row->material;
    }

    /**
     * Whether this row's own form is already in its module.
     * A match is the exact checksheet name, or that name plus a revision suffix.
     * A different part that only shares the vendor and material does not count.
     *
     * @param object|array $row
     * @return array{exists:bool, form_id:int, form_name:string, module_id:int, module_name:string}
     */
    public function findExactWorkflow($row) {
        $row = (object) $row;
        $formName = $this->buildCheckSheetName($row);
        $module = $this->resolveModule($row->scp_vendor);
        if (!$module) {
            return array(
                'exists' => false,
                'form_id' => 0,
                'form_name' => $formName,
                'module_id' => 0,
                'module_name' => '',
            );
        }

        $form = $this->findFormByExactName((int) $module->module_id, $formName);

        return array(
            'exists' => (bool) $form,
            'form_id' => $form ? (int) $form->fvf_main_form_id : 0,
            'form_name' => $formName,
            'module_id' => (int) $module->module_id,
            'module_name' => (string) $module->module_name,
        );
    }

    /**
     * A vendor code can match both a live and a soft deleted module, so deleted ones are excluded
     * to keep the generated forms and the module_id sent to the bot on the live module.
     * Match on vendor code prefix only (not "vendor - ") so NBSP/odd spacing in module_name still resolve.
     *
     * @return object|null
     */
    public function resolveModule($vendorCode) {
        $vendorCode = trim((string) $vendorCode);
        if ($vendorCode === '') {
            return null;
        }

        //@mitesh@21092026#PqcsVendorModuleMatch - match module_name by vendor code only
        $modules = $this->db->select('module_id, module_name')
            ->from('modules')
            ->like('module_name', $vendorCode, 'after')
            ->where('module_department', self::MODULE_DEPARTMENT)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('module_id', 'ASC')
            ->get()
            ->result();

        foreach ($modules as $module) {
            if ($this->moduleNameMatchesVendor($module->module_name, $vendorCode)) {
                return $module;
            }
        }

        return null;
    }

    /**
     * True when module_name starts with the vendor code and the next character is not a digit
     * (so 100844 does not match a module named 1008441...).
     */
    private function moduleNameMatchesVendor($moduleName, $vendorCode) {
        $vendorCode = trim((string) $vendorCode);
        if ($vendorCode === '') {
            return false;
        }

        $name = str_replace(array("\xC2\xA0", "\xA0"), ' ', (string) $moduleName);
        if (strpos($name, $vendorCode) !== 0) {
            return false;
        }

        $next = substr($name, strlen($vendorCode), 1);
        return $next === '' || $next === false || !ctype_digit($next);
    }

    /**
     * Whether each row already has its workflow, resolved from the actual form rather than from
     * is_workflow_created, because that flag can be set while the form is missing.
     * Kept to two queries per page so a large page length stays cheap.
     *
     * @param array<int,object> $rows
     * @return array<int,array{created:bool, form_id:int, module_id:int}>
     */
    public function getWorkflowStatusMap($rows) {
        $rows = array_map(function ($row) {
            return (object) $row;
        }, (array) $rows);

        if (!$rows) {
            return array();
        }

        $vendorCodes = array();
        foreach ($rows as $row) {
            $vendorCode = trim((string) $row->scp_vendor);
            if ($vendorCode !== '') {
                $vendorCodes[$vendorCode] = true;
            }
        }

        $moduleIdByVendor = $this->resolveModuleIdsForVendors(array_keys($vendorCodes));

        $names = array();
        $moduleIds = array();
        foreach ($rows as $row) {
            $moduleId = $moduleIdByVendor[trim((string) $row->scp_vendor)] ?? 0;
            if (!$moduleId) {
                continue;
            }
            $moduleIds[$moduleId] = true;
            $names[$this->buildCheckSheetNamePrefix($row)] = true;
        }

        $formIdByModuleAndName = $this->findFormsByNamePrefixes(array_keys($moduleIds), array_keys($names));

        $statusMap = array();
        foreach ($rows as $row) {
            $moduleId = $moduleIdByVendor[trim((string) $row->scp_vendor)] ?? 0;
            $key = $moduleId . '|' . $this->buildCheckSheetNamePrefix($row);
            $formId = $formIdByModuleAndName[$key] ?? 0;

            $statusMap[(int) $row->id] = array(
                'created' => (bool) $formId,
                'form_id' => (int) $formId,
                'module_id' => (int) $moduleId,
            );
        }

        return $statusMap;
    }

    /**
     * @param array<int,string> $vendorCodes
     * @return array<string,int> vendor code => lowest live module id
     */
    private function resolveModuleIdsForVendors($vendorCodes) {
        if (!$vendorCodes) {
            return array();
        }

        //@mitesh@21092026#PqcsVendorModuleMatch - match module_name by vendor code only
        $this->db->select('module_id, module_name')
            ->from('modules')
            ->where('module_department', self::MODULE_DEPARTMENT)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_start();

        foreach (array_values($vendorCodes) as $index => $vendorCode) {
            if ($index === 0) {
                $this->db->like('module_name', $vendorCode, 'after');
            } else {
                $this->db->or_like('module_name', $vendorCode, 'after');
            }
        }

        $modules = $this->db->group_end()
            ->order_by('module_id', 'ASC')
            ->get()
            ->result();

        $moduleIdByVendor = array();
        foreach ($modules as $module) {
            foreach ($vendorCodes as $vendorCode) {
                // First hit wins so this matches the single row lookup ordered by module_id
                if (isset($moduleIdByVendor[$vendorCode])) {
                    continue;
                }
                if ($this->moduleNameMatchesVendor($module->module_name, $vendorCode)) {
                    $moduleIdByVendor[$vendorCode] = (int) $module->module_id;
                }
            }
        }

        return $moduleIdByVendor;
    }

    /**
     * @param array<int,int> $moduleIds
     * @param array<int,string> $prefixes
     * @return array<string,int> "moduleId|prefix" => form id
     */
    private function findFormsByNamePrefixes($moduleIds, $prefixes) {
        $prefixes = array_values(array_filter((array) $prefixes, function ($prefix) {
            return $prefix !== '';
        }));
        if (!$moduleIds || !$prefixes) {
            return array();
        }

        $forms = $this->queryFormsByNamePrefixes($moduleIds, $prefixes);

        $map = array();
        foreach ($forms as $form) {
            $this->assignFormToMatchingPrefixes($map, $form, $prefixes);
        }

        return $map;
    }

    /**
     * @param array<int,int> $moduleIds
     * @param array<int,string> $prefixes
     * @return array<int,object>
     */
    private function queryFormsByNamePrefixes($moduleIds, $prefixes) {
        $this->db->select('fvf_main_form_id, module_id, fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where_in('module_id', $moduleIds)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_start();

        foreach ($prefixes as $index => $prefix) {
            if ($index === 0) {
                $this->db->like('fvf_main_form_name', $prefix, 'after');
                continue;
            }
            $this->db->or_like('fvf_main_form_name', $prefix, 'after');
        }

        return $this->db->group_end()
            ->order_by('fvf_main_form_id', 'ASC')
            ->get()
            ->result();
    }

    /**
     * @param array<string,int> $map
     * @param array<int,string> $prefixes
     */
    private function assignFormToMatchingPrefixes(&$map, $form, $prefixes) {
        $moduleId = (int) $form->module_id;
        $formName = (string) $form->fvf_main_form_name;

        foreach ($prefixes as $prefix) {
            $key = $moduleId . '|' . $prefix;
            if (isset($map[$key]) || strpos($formName, $prefix) !== 0) {
                continue;
            }
            $map[$key] = (int) $form->fvf_main_form_id;
        }
    }

    /**
     * Live form whose name is the checksheet name, or that name followed by a revision suffix.
     *
     * @return object|null
     */
    private function findFormByExactName($moduleId, $checkSheetName) {
        if (!$moduleId || $checkSheetName === '') {
            return null;
        }

        return $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('module_id', (int) $moduleId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_start()
                ->where('fvf_main_form_name', $checkSheetName)
                ->or_like('fvf_main_form_name', $checkSheetName . '_', 'after')
            ->group_end()
            ->order_by('fvf_main_form_id', 'ASC')
            ->limit(1)
            ->get()
            ->row();
    }

    /**
     * First live form in the module whose name starts with P_{vendor}_{material}.
     *
     * @return object|null
     */
    private function findFormByNamePrefix($moduleId, $namePrefix) {
        if (!$moduleId || $namePrefix === '') {
            return null;
        }

        return $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('module_id', (int) $moduleId)
            ->like('fvf_main_form_name', $namePrefix, 'after')
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('fvf_main_form_id', 'ASC')
            ->limit(1)
            ->get()
            ->row();
    }

    /**
     * Prefer workflow status 7. If that master is missing, use status 8 with global_tag_id 330.
     */
    private function findMasterForm($moduleId) {
        $masterForm = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_forms', array(
            'module_id' => $moduleId,
            'workflow_approve_status' => self::MASTER_WORKFLOW_STATUS,
            'deleted_at' => '0000-00-00 00:00:00',
        ));

        if ($masterForm) {
            return $masterForm;
        }

        return $this->db->from('form_via_form_main_forms')
            ->where('module_id', (int) $moduleId)
            ->where('workflow_approve_status', 8)
            ->where('global_tag_id', 330)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
    }

    private function generateForRow($row, $matchExactName = false) {
        $rowId = (int) $row->id;
        $vendorCode = $row->scp_vendor;

        $moduleData = $this->resolveModule($vendorCode);

        if (!$moduleData) {
            return $this->rowFailure($rowId, 'Module not found for vendor code = ' . $vendorCode);
        }

        $moduleId = (int) $moduleData->module_id;

        if (!$vendorCode) {
            return $this->rowFailure($rowId, 'Vendor code not exists for module id = ' . $moduleId);
        }

        $masterForm = $this->findMasterForm($moduleId);
        if (!$masterForm) {
            return $this->rowFailure($rowId, 'Master file not found for module id = ' . $moduleId);
        }

        //@mitesh@16112026#PqcsGenerationLock - same module from two servers must share one lock
        if (!$this->acquireGenerationLock($moduleId)) {
            return $this->rowFailure($rowId, 'Could not lock form generation for module id = ' . $moduleId);
        }

        try {
            return $this->generateLockedRow($row, $matchExactName, $moduleData, $masterForm);
        } finally {
            $this->releaseGenerationLock($moduleId);
        }
    }

    /**
     * Runs only while this module's generation lock is held.
     * Skip rules are unchanged: prefix on the normal path, exact name on the Check path.
     *
     * @param object $moduleData
     * @param object $masterForm
     * @return array{status:string, message:string, module_id?:int, module_name?:string, form_id?:int}
     */
    private function generateLockedRow($row, $matchExactName, $moduleData, $masterForm) {
        $rowId = (int) $row->id;
        $moduleId = (int) $moduleData->module_id;
        $checkSheetName = $this->buildCheckSheetName($row);

        //@mitesh@15102026#PqcsFormPrefixExists - skip when any form matches P_{vendor}_{material}%
        // The Check action passes exact name matching and does not use this prefix rule.
        $isExist = $matchExactName
            ? $this->findFormByExactName($moduleId, $checkSheetName)
            : $this->findFormByNamePrefix($moduleId, $this->buildCheckSheetNamePrefix($row));

        if ($isExist) {
            return array(
                'status' => 'skipped',
                'message' => 'Already Exists ID#' . $rowId . ' #Form name ' . $checkSheetName . ' is already exist for module id = ' . $moduleId,
            );
        }

        $newFormId = $this->cloneMasterForm($masterForm->fvf_main_form_id, $moduleId, $checkSheetName, $rowId);
        if (!$newFormId) {
            return array(
                'status' => 'failed',
                'message' => 'Clone Failed for ID = ' . $rowId,
            );
        }

        //@mitesh@21092026#PqcsUpdatedAtIst - set PHP IST time; MySQL ON UPDATE CURRENT_TIMESTAMP is UTC
        $this->db->where('id', $rowId)->update(self::TABLE, array(
            'is_workflow_created' => 1,
            'updated_at' => CURRENT_DATETIME,
        ));

        return array(
            'status' => 'created',
            'module_id' => $moduleId,
            'module_name' => $moduleData->module_name,
            'form_id' => $newFormId,
            'message' => 'Clone Success for ID = ' . $rowId . ' #Form ID = ' . $newFormId,
        );
    }

    /**
     * Database lock shared by every app server. A second run waits, then repeats the same existence check.
     */
    private function generationLockName($moduleId) {
        return 'pqcs_gen_m' . (int) $moduleId;
    }

    private function acquireGenerationLock($moduleId) {
        $query = $this->db->query(
            'SELECT GET_LOCK(?, ?) AS pqcs_generation_lock',
            array($this->generationLockName($moduleId), self::GENERATION_LOCK_WAIT_SECONDS)
        );
        $row = $query ? $query->row() : null;

        return $row && (int) $row->pqcs_generation_lock === 1;
    }

    private function releaseGenerationLock($moduleId) {
        $this->db->query(
            'SELECT RELEASE_LOCK(?) AS pqcs_generation_lock',
            array($this->generationLockName($moduleId))
        );
    }

    private function cloneMasterForm($masterFormId, $moduleId, $checkSheetName, $rowId) {
        $session = $this->session->userdata('is_user_logged_in');
        $companyData = $this->session->userdata('company_data');
        $prevDebug = $this->db->db_debug;
        // Deadlock on pqcs_linked_with remap must fail this row only, not abort the whole HTTP run
        $this->db->db_debug = false;

        $this->db->trans_start();

        try {
            $cloned = $this->FormViaFormCloneServiceModel->cloneWorkflow(array(
                'fvf_main_form_id' => $masterFormId,
                'moduleID' => $moduleId,
                'cloneType' => 'create_a_copy',
                'selectType' => 'without_question',
                'remark' => self::CLONE_REMARK,
                'clone_assigned_users' => '',
                'user_id' => $session['USER_ID'] ?? 0,
                'company_id' => $companyData['company_id'] ?? 0,
                'user_role' => $session['USER_ROLE'] ?? 0,
                'session_module_id' => $moduleId,
                'form_overrides' => array(
                    'fvf_main_form_name' => $checkSheetName,
                    'is_internally_created' => 1,
                    'pqcs_confirmation' => 0,
                ),
            ));

            $this->db->trans_complete();

            if ($this->db->trans_status() === false || empty($cloned['success']) || empty($cloned['new_form_id'])) {
                throw new Exception($cloned['message'] ?? 'Transaction failed. Changes rolled back.');
            }

            $this->db->db_debug = $prevDebug;
            return (int) $cloned['new_form_id'];
        } catch (Exception $e) {
            $this->db->trans_rollback();
            $this->db->db_debug = $prevDebug;
            log_message('error', 'PQCS master form clone failed for ID#' . $rowId . ' - ' . $e->getMessage());
            return 0;
        }
    }

    private function rowFailure($rowId, $reason) {
        log_message('error', 'ID#' . $rowId . ' #' . $reason);

        return array(
            'status' => 'failed',
            'message' => 'ID#' . $rowId . ' #' . $reason,
        );
    }

    /**
     * Records that generate-master-forms attempted this row. Does not change clone/skip/fail rules.
     */
    private function markRowRun($rowId, $message) {
        if (!$rowId || !$this->hasRunStatusColumn()) {
            return;
        }

        //@mitesh@21092026#PqcsUpdatedAtIst - set PHP IST time; MySQL ON UPDATE CURRENT_TIMESTAMP is UTC
        $this->db->where('id', (int) $rowId)->update(self::TABLE, array(
            'run_status' => 1,
            'run_log' => (string) $message,
            'updated_at' => CURRENT_DATETIME,
        ));
    }

    private function hasRunStatusColumn() {
        static $exists = null;
        if ($exists === null) {
            $exists = $this->db->field_exists('run_status', self::TABLE);
        }

        return $exists;
    }
}
