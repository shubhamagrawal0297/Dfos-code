<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * Reusable workflow/form clone service.
 * Preserves answer-type configuration (Api, ExternalApi, DrillDown, User, Resource, Linked, etc.)
 * and remaps internal question/form references after cloning.
 */
class FormViaFormCloneServiceModel extends CI_Model
{
    /** @var array<int,int> old_question_id => new_question_id */
    private $questionIdMap = [];

    /** @var array<int,int> old_form_id => new_form_id */
    private $formIdMap = [];

    /** @var array<int,int> old_option_id => new_option_id */
    private $optionIdMap = [];

    /** @var array<int,int> old_opt_question_id => new_opt_question_id */
    private $optQuestionIdMap = [];

    /** @var array<int,array<int>> Cached valid NC form IDs per module */
    private $validNcFormIdsCache = [];

    /** @var array<int,array<int,string>> Cached destination module user IDs */
    private $moduleUserIdsCache = [];

    /** @var object */
    private $context;

    /**
     * Clone a complete workflow (main + secondary + information forms).
     *
     * @param array $options Keys: fvf_main_form_id, moduleID, cloneType, selectType, remark,
     *                       clone_assigned_users, user_id, company_id, user_role, session_module_id,
     *                       form_overrides (optional column => value map applied to the cloned main form)
     * @return array{success:bool, new_form_id?:int, message:string}
     */
    public function cloneWorkflow(array $options)
    {
        $this->questionIdMap = [];
        $this->formIdMap = [];
        $this->optionIdMap = [];
        $this->optQuestionIdMap = [];
        $this->moduleUserIdsCache = [];
        $this->validNcFormIdsCache = [];
        $this->context = (object) $options;

        $fvf_main_form_id = (int) $options['fvf_main_form_id'];
        $moduleID = (int) $options['moduleID'];

        $formData = $this->db->select('f.fvf_main_form_id,f.fvf_main_form_name,f.module_id,f.linked_main_form,f.is_secondary,f.is_informationform,f.workflow_approve_status,f.openurl_qr_code,f.nc_form_open_url,f.enable_conditional_sections')
            ->from('form_via_form_main_forms f')
            ->where('f.fvf_main_form_id', $fvf_main_form_id)
            ->where('f.deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if (!$formData) {
            return ['success' => false, 'message' => 'Record not found.'];
        }

        $formData->moduleID = $moduleID;
        $formData->clone_remark = $options['remark'] ?? '';
        $formData->cloneType = $options['cloneType'];
        $formData->selectType = $options['selectType'] ?? 'without_question';
        $formData->clone_assigned_users = $options['clone_assigned_users'] ?? null;

        $mainFormID = $this->cloneFormData($formData, null);
        if (!$mainFormID) {
            return ['success' => false, 'message' => 'Failed to clone main form data.'];
        }

        $this->cloneConnectorData($formData, $mainFormID);

        if (!$this->cloneSecondaryForms($formData, $mainFormID)) {
            return ['success' => false, 'message' => 'Failed to clone secondary form data.'];
        }

        if (!$this->cloneInformationForms($formData, $mainFormID)) {
            return ['success' => false, 'message' => 'Failed to clone information form data.'];
        }

        $this->cloneExternalFormQuestions($formData->fvf_main_form_id, $mainFormID);
        $this->updateMainFormQuestionReferences($formData->fvf_main_form_id, $mainFormID);
        $this->remapQuestionReferences();
        $this->remapOptionReferences($moduleID);

        $this->generateFormQRcode($mainFormID, $moduleID);

        if ($formData->openurl_qr_code && $formData->nc_form_open_url) {
            $this->generateOpenURLQRCode($mainFormID, $moduleID);
        }

        return [
            'success' => true,
            'new_form_id' => $mainFormID,
            'message' => 'Cloned successfully.',
        ];
    }

    /**
     * @return array<int,object>|false
     */
    public function getModuleUsers($module_id)
    {
        $users = $this->db->from('users')
            ->select('user_id, CONCAT(firstname, " ", lastname) as name')
            ->where('user_status', 0)
            ->where('user_role !=', 2)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where("FIND_IN_SET('" . (int) $module_id . "', user_modules) !=", 0)
            ->get()
            ->result();

        return empty($users) ? false : $users;
    }

    // -------------------------------------------------------------------------
    // Form cloning
    // -------------------------------------------------------------------------

    private function cloneFormData($formData, $linkedMainForm = null)
    {
        $query = $this->db->get_where('form_via_form_main_forms', [
            'fvf_main_form_id' => $formData->fvf_main_form_id,
        ]);
        $formInsert = $query->row_array();
        if (!$formInsert) {
            return false;
        }

        unset($formInsert['fvf_main_form_id']);

        if ($formData->linked_main_form) {
            $formInsert['linked_main_form'] = $linkedMainForm ?: 0;
        } else {
            $formInsert['workflow_approve_status'] = 3;
        }

        $formInsert['fvf_main_form_name'] = $formData->linked_main_form
            ? $formInsert['fvf_main_form_name']
            : $formInsert['fvf_main_form_name'] . '-Copy';
        $formInsert['module_id'] = $formData->moduleID;
        $formInsert['created_at'] = CURRENT_DATETIME;
        $formInsert['updated_at'] = CURRENT_DATETIME;
        $formInsert['openurl_qr_code'] = '';
        $formInsert['nc_form_open_url'] = '';
        $formInsert = $this->applyPqcsFreshCloneFlags($formInsert, empty($formData->linked_main_form));

        if ($formInsert['nc_form_id']) {
            $checkNCForm = $this->db->select('fvf_main_form_id')
                ->from('form_via_form_main_forms')
                ->where('module_id', $formInsert['module_id'])
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->where('is_closure_form', 1)
                ->limit(1)
                ->get()
                ->row();
            if (empty($checkNCForm)) {
                $formInsert['nc_form_id'] = null;
            }
        }

        $formInsert['clone_remark'] = $formData->clone_remark ?: '';
        $formInsert['workflow_version'] = 0;
        $formInsert['clone_reference_id'] = 0;
        $formInsert['fvf_form_main_question'] = '';
        if ($this->db->field_exists('form_hidden_questions', 'form_via_form_main_forms')) {
            $formInsert['form_hidden_questions'] = null;
        }
        $formInsert['is_sendtomaster'] = 0;

        $isCrossModule = ((int) $formData->moduleID !== (int) $formData->module_id);

        if ($isCrossModule) {
            $formInsert = $this->clearSetupInfraForCrossModule($formInsert);
            $formInsert['nc_form_id'] = null;
        }

        $formInsert['cronjob_ncremainder_time'] = $formInsert['cronjob_ncremainder_time'] ?: 0;

        if (!$formData->linked_main_form && $isCrossModule) {
            $formInsert['assigned_users'] = $this->resolveCrossModuleUserCsv(
                $formInsert['assigned_users'] ?? '',
                $formData->clone_assigned_users ?? null,
                (int) $formData->moduleID,
                true
            );
            $formInsert['fvfmain_workflow_users'] = '';
            $formInsert['approver_users'] = '';
            $formInsert['fvf_nc_users'] = '';
            $formInsert['fvf_nc_approvers'] = '';
            $formInsert['email_notification_users'] = '';
        }

        $versionData = null;
        if (!$formData->linked_main_form && $formData->cloneType === 'create_new_type_version') {
            //@mitesh@09022026#WorflowVersioning - integer versions (2,3,4...) instead of 1.1/2.1
            // Last cloned version count (exclude rejected)
            $versionData = $this->db->select('count(workflow_version) as workflow_version')
                ->from('form_via_form_main_forms')
                ->where('clone_reference_id', $formData->fvf_main_form_id)
                ->where('workflow_approve_status !=', '2') // 2 = Rejected
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('fvf_main_form_id', 'DESC')
                ->get()
                ->row();

            $rejectedVersionData = $this->db->select('workflow_version as rejected_workflow_version')
                ->from('form_via_form_main_forms')
                ->where('fvf_main_form_id', $formData->fvf_main_form_id)
                ->where('workflow_approve_status', '2') // 2 = Rejected
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('fvf_main_form_id', 'ASC')
                ->get()
                ->row();

            $newVersion = ($versionData && $versionData->workflow_version != 0)
                ? $versionData->workflow_version + 2
                : 2;
            if ($rejectedVersionData) {
                $newVersion = $rejectedVersionData->rejected_workflow_version == 0
                    ? 1
                    : $rejectedVersionData->rejected_workflow_version;
            }

            $formInsert['workflow_version'] = $newVersion; //@mitesh@13042026#WorflowVersioning
            $formInsert['clone_reference_id'] = 0;
        }

        if (!$formData->linked_main_form && defined('HERO_URL') && $_SERVER['HTTP_HOST'] == HERO_URL) {
            $currentModuleData = $this->db->select('module_id,module_department')
                ->from('modules')
                ->where('module_id', $this->context->session_module_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->limit(1)
                ->get()
                ->row();

            if ($currentModuleData && $currentModuleData->module_department == 13) {
                if ($formData->cloneType === 'create_new_type_version' || $formData->workflow_approve_status == 9) {
                    $formInsert['workflow_approve_status'] = 10;
                }
            }
        }

        //@mitesh@25082026#PqcsVendorMaterialBot - caller supplied column values for the cloned main form
        if (!$formData->linked_main_form && !empty($this->context->form_overrides) && is_array($this->context->form_overrides)) {
            foreach ($this->context->form_overrides as $column => $value) {
                if (array_key_exists($column, $formInsert)) {
                    $formInsert[$column] = $value;
                }
            }
        }

        $this->db->insert('form_via_form_main_forms', $formInsert);
        $new_form_id = (int) $this->db->insert_id();
        if (!$new_form_id) {
            return false;
        }

        $this->formIdMap[(int) $formData->fvf_main_form_id] = $new_form_id;

        //@mitesh@18032026#PQCSLinkage - same remap as FormCloneNewController
        if (array_key_exists('pqcs_linked_with', $formInsert)) {
            $existingFormId = (int) $formData->fvf_main_form_id;
            $this->db->query(
                "UPDATE form_via_form_main_forms SET pqcs_linked_with = {$new_form_id} WHERE pqcs_linked_with = {$existingFormId}"
            );
        }

        //@mitesh@09022026#WorflowVersioning - renumber prior versions as 1,2,3...
        if (!$formData->linked_main_form && $formData->cloneType === 'create_new_type_version') {
            $this->updateWorkflowVersion($formData->fvf_main_form_id);
        }

        if (!$linkedMainForm && $formData->selectType === 'with_question') {
            $this->cloneIFblockconditions($formData, $new_form_id);
            $this->cloneProcessConditions($formData, $new_form_id);
        }

        $this->cloneSequenceApprovers($formData, $new_form_id);

        if (!$formData->linked_main_form && $formData->cloneType === 'create_new_type_version') {
            $versionNew = ($versionData && $versionData->workflow_version != 0)
                ? $versionData->workflow_version + 1
                : 1; //@mitesh@09022026#WorflowVersioning
            $this->Sitefunction->updateData(
                'form_via_form_main_forms',
                'fvf_main_form_id',
                $formData->fvf_main_form_id,
                ['workflow_version' => $versionNew, 'clone_reference_id' => $formData->fvf_main_form_id]
            );
            $this->db->where('clone_reference_id', $formData->fvf_main_form_id);
            $this->db->where('fvf_main_form_id !=', $new_form_id);
            $this->db->update('form_via_form_main_forms', ['clone_reference_id' => $new_form_id]);
        }

        if ($linkedMainForm && $formData->is_secondary == 1) {
            $this->updateIFblockProcessConditions($formData, $linkedMainForm, $new_form_id);
        }

        if ($linkedMainForm && $formData->is_informationform == 1) {
            $this->db->query(
                "UPDATE form_via_form_node_connector SET typeID = {$new_form_id} WHERE fvf_main_form_id = {$linkedMainForm} AND typeID = {$formData->fvf_main_form_id}"
            );
        }

        if (!$formData->is_informationform) {
            $this->cloneBotData($formData, $new_form_id);
        }

        if ($formData->selectType === 'with_question' || $formData->is_informationform != 0) {
            $this->cloneSectionQuestions($formData, $new_form_id, $isCrossModule);
        }

        return $new_form_id;
    }

    /**
     * Clone must start PQCS upload at step 1. Do not copy source progress flags.
     * Same confirmation reset as FormCloneNewController.
     */
    //@mitesh@27082026#PqcsCloneResetConfirmation
    private function applyPqcsFreshCloneFlags(array $formInsert, $isMainForm)
    {
        if (array_key_exists('pqcs_confirmation', $formInsert)) {
            $formInsert['pqcs_confirmation'] = 0;
        }
        if (!$isMainForm) {
            return $formInsert;
        }
        if (array_key_exists('pqcs_linked_with', $formInsert)) {
            $formInsert['pqcs_linked_with'] = null;
        }
        if (array_key_exists('previous_workflow_status', $formInsert)) {
            $formInsert['previous_workflow_status'] = 0;
        }

        return $formInsert;
    }

    //@mitesh@09022026#WorflowVersioning
    private function updateWorkflowVersion($fvf_main_form_id)
    {
        $fvf_main_form_id = (int) $fvf_main_form_id;
        $query = "SELECT f.fvf_main_form_id,f.clone_reference_id,f.workflow_version 
            FROM form_via_form_main_forms f 
            WHERE f.clone_reference_id={$fvf_main_form_id} 
            AND f.workflow_approve_status!='2'
            AND f.deleted_at='0000-00-00 00:00:00' 
            ORDER BY f.fvf_main_form_id ASC";

        $result = $this->db->query($query)->result();
        $version = 1;
        foreach ($result as $row) {
            $this->db->where('fvf_main_form_id', $row->fvf_main_form_id);
            $this->db->update('form_via_form_main_forms', ['workflow_version' => $version]);
            $version++;
        }
    }

    /**
     * One-time bulk convert of decimal workflow versions (1, 1.1, 1.2...) to integers (1, 2, 3...).
     * Families are grouped by clone chain only (clone_reference_id), so versions never mix across forms.
     * Rejected (workflow_approve_status=2) keeps the same number as the next live version, matching cloneChecksheet.
     *
     * @param array $options Keys: dry_run (bool), chunk_size (int), last_id (int), limit (int), form_id (int), company_id (int)
     * @return array
     */
    //@mitesh@21082026#WorkflowIntegerVersionBulk
    public function bulkConvertWorkflowVersions(array $options = [])
    {
        $dryRun = !empty($options['dry_run']);
        $chunkSize = max(1, (int) ($options['chunk_size'] ?? 50));
        $lastId = (int) ($options['last_id'] ?? 0);
        $limit = (int) ($options['limit'] ?? 0);
        $formId = (int) ($options['form_id'] ?? 0);
        $companyId = (int) ($options['company_id'] ?? 0);

        $forms = $this->fetchVersionedMainForms($formId, $companyId);
        $families = $this->groupFormsIntoVersionFamilies($forms);

        ksort($families, SORT_NUMERIC);

        $summary = [
            'success' => true,
            'dry_run' => $dryRun,
            'families_found' => count($families),
            'families_total' => 0,
            'families_processed' => 0,
            'families_skipped' => 0,
            'rows_updated' => 0,
            'last_family_id' => $lastId,
            'has_more' => false,
            'changes' => [],
            'errors' => [],
        ];

        $processed = 0;
        $chunkCount = 0;
        $pendingUpdates = [];
        $pendingRowCount = 0;
        $pendingFamilyCount = 0;
        $lastCommittedFamilyId = $lastId;

        foreach ($families as $familyKey => $familyForms) {
            $familyKey = (int) $familyKey;
            if ($familyKey <= $lastId) {
                continue;
            }
            if ($limit > 0 && $processed >= $limit) {
                $summary['has_more'] = true;
                break;
            }

            $summary['families_total']++;
            usort($familyForms, function ($a, $b) {
                return (int) $a->fvf_main_form_id <=> (int) $b->fvf_main_form_id;
            });

            $assignments = $this->assignIntegerVersionsForFamily($familyForms);
            $familyUpdates = [];
            foreach ($familyForms as $form) {
                $formIdRow = (int) $form->fvf_main_form_id;
                if (!isset($assignments[$formIdRow])) {
                    continue;
                }
                $newVersion = (int) $assignments[$formIdRow];
                $oldVersion = $form->workflow_version;
                if ((float) $oldVersion == (float) $newVersion) {
                    continue;
                }
                $familyUpdates[$formIdRow] = $newVersion;
                if (count($summary['changes']) < 200) {
                    $summary['changes'][] = [
                        'family_id' => $familyKey,
                        'fvf_main_form_id' => $formIdRow,
                        'workflow_approve_status' => (int) $form->workflow_approve_status,
                        'old_version' => $oldVersion,
                        'new_version' => $newVersion,
                    ];
                }
            }

            if (empty($familyUpdates)) {
                $summary['families_skipped']++;
                $summary['last_family_id'] = $familyKey;
                $lastCommittedFamilyId = $familyKey;
                $processed++;
                continue;
            }

            $pendingUpdates[] = $familyUpdates;
            $pendingRowCount += count($familyUpdates);
            $pendingFamilyCount++;
            $chunkCount++;
            $summary['last_family_id'] = $familyKey;
            $processed++;

            if ($chunkCount >= $chunkSize) {
                if (!$dryRun) {
                    $error = $this->flushWorkflowVersionUpdates($pendingUpdates);
                    if ($error) {
                        $summary['success'] = false;
                        $summary['errors'][] = $error;
                        $summary['last_family_id'] = $lastCommittedFamilyId;
                        return $summary;
                    }
                }
                $summary['families_processed'] += $pendingFamilyCount;
                $summary['rows_updated'] += $pendingRowCount;
                $lastCommittedFamilyId = $familyKey;
                $pendingUpdates = [];
                $pendingRowCount = 0;
                $pendingFamilyCount = 0;
                $chunkCount = 0;
                usleep(20000);
            }
        }

        if (!empty($pendingUpdates)) {
            if (!$dryRun) {
                $error = $this->flushWorkflowVersionUpdates($pendingUpdates);
                if ($error) {
                    $summary['success'] = false;
                    $summary['errors'][] = $error;
                    $summary['last_family_id'] = $lastCommittedFamilyId;
                    return $summary;
                }
            }
            $summary['families_processed'] += $pendingFamilyCount;
            $summary['rows_updated'] += $pendingRowCount;
        }

        return $summary;
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function fetchVersionedMainForms($formId = 0, $companyId = 0)
    {
        $formId = (int) $formId;
        if ($formId > 0) {
            $formId = $this->resolveLiveVersionHeadId($formId);
        }

        $this->db->select('fvf_main_form_id, clone_reference_id, workflow_version, workflow_approve_status, linked_main_form, company_id, module_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->group_start();
        $this->db->where('linked_main_form IS NULL', null, false);
        $this->db->or_where('linked_main_form', 0);
        $this->db->group_end();
        if ($companyId > 0) {
            $this->db->where('company_id', $companyId);
        }
        if ($formId > 0) {
            $this->db->group_start();
            $this->db->where('fvf_main_form_id', $formId);
            $this->db->or_where('clone_reference_id', $formId);
            $this->db->group_end();
        } else {
            $this->db->group_start();
            $this->db->where('workflow_version !=', 0);
            $this->db->or_where('clone_reference_id !=', 0);
            $this->db->group_end();
        }

        $forms = $this->db->get()->result();
        return $this->appendMissingFamilyHeads($forms);
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function resolveLiveVersionHeadId($formId)
    {
        $guard = 0;
        $currentId = (int) $formId;
        while ($currentId > 0 && $guard < 100) {
            $row = $this->db->select('fvf_main_form_id, clone_reference_id')
                ->from('form_via_form_main_forms')
                ->where('fvf_main_form_id', $currentId)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()
                ->row();
            if (!$row) {
                return $currentId;
            }
            $cloneRef = (int) $row->clone_reference_id;
            if ($cloneRef <= 0 || $cloneRef === (int) $row->fvf_main_form_id) {
                return (int) $row->fvf_main_form_id;
            }
            $currentId = $cloneRef;
            $guard++;
        }

        return (int) $formId;
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function appendMissingFamilyHeads(array $forms)
    {
        $byId = [];
        $missingHeadIds = [];
        foreach ($forms as $form) {
            $byId[(int) $form->fvf_main_form_id] = true;
        }
        foreach ($forms as $form) {
            $headId = (int) $form->clone_reference_id;
            if ($headId > 0 && empty($byId[$headId])) {
                $missingHeadIds[$headId] = $headId;
            }
        }
        if (empty($missingHeadIds)) {
            return $forms;
        }

        $heads = $this->db->select('fvf_main_form_id, clone_reference_id, workflow_version, workflow_approve_status, linked_main_form, company_id, module_id')
            ->from('form_via_form_main_forms')
            ->where_in('fvf_main_form_id', array_values($missingHeadIds))
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->group_start()
            ->where('linked_main_form IS NULL', null, false)
            ->or_where('linked_main_form', 0)
            ->group_end()
            ->get()
            ->result();

        return array_merge($forms, $heads);
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function groupFormsIntoVersionFamilies(array $forms)
    {
        $byId = [];
        foreach ($forms as $form) {
            $byId[(int) $form->fvf_main_form_id] = $form;
        }

        $families = [];
        foreach ($forms as $form) {
            $headId = $this->resolveVersionFamilyHead($form, $byId);
            $families[$headId][] = $form;
        }

        return $families;
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function resolveVersionFamilyHead($form, array $byId)
    {
        $seen = [];
        $current = $form;
        while ($current && (int) $current->clone_reference_id > 0 && (int) $current->clone_reference_id !== (int) $current->fvf_main_form_id) {
            $currentId = (int) $current->fvf_main_form_id;
            if (isset($seen[$currentId])) {
                break;
            }
            $seen[$currentId] = true;
            $nextId = (int) $current->clone_reference_id;
            if (!isset($byId[$nextId])) {
                return $nextId;
            }
            $current = $byId[$nextId];
        }

        return (int) $current->fvf_main_form_id;
    }

    /**
     * Same numbering as create_new_type_version:
     * non-rejected forms become 1,2,3... by fvf_main_form_id ASC.
     * Rejected forms reuse the next live version number (rejected 3 => next is also 3).
     */
    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function assignIntegerVersionsForFamily(array $familyForms)
    {
        $assignments = [];
        $nonRejectedCount = 0;

        foreach ($familyForms as $form) {
            if ((int) $form->workflow_approve_status === 2) {
                continue;
            }
            $nonRejectedCount++;
            $assignments[(int) $form->fvf_main_form_id] = $nonRejectedCount;
        }

        $total = count($familyForms);
        for ($i = 0; $i < $total; $i++) {
            $form = $familyForms[$i];
            if ((int) $form->workflow_approve_status !== 2) {
                continue;
            }

            $sharedVersion = null;
            for ($j = $i + 1; $j < $total; $j++) {
                if ((int) $familyForms[$j]->workflow_approve_status !== 2) {
                    $sharedVersion = $assignments[(int) $familyForms[$j]->fvf_main_form_id];
                    break;
                }
            }
            if ($sharedVersion === null) {
                $sharedVersion = $nonRejectedCount + 1;
            }
            $assignments[(int) $form->fvf_main_form_id] = $sharedVersion;
        }

        return $assignments;
    }

    //@mitesh@21082026#WorkflowIntegerVersionBulk
    private function flushWorkflowVersionUpdates(array $pendingUpdates)
    {
        if (empty($pendingUpdates)) {
            return null;
        }

        $this->db->trans_begin();
        try {
            foreach ($pendingUpdates as $familyUpdates) {
                $ids = array_map('intval', array_keys($familyUpdates));
                if (empty($ids)) {
                    continue;
                }
                $cases = '';
                foreach ($familyUpdates as $id => $version) {
                    $cases .= ' WHEN ' . (int) $id . ' THEN ' . (int) $version;
                }
                $sql = 'UPDATE form_via_form_main_forms
                    SET workflow_version = CASE fvf_main_form_id ' . $cases . ' END
                    WHERE fvf_main_form_id IN (' . implode(',', $ids) . ')';
                $this->db->query($sql);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return 'Transaction failed while updating workflow versions.';
            }
            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Workflow version bulk convert failed: ' . $e->getMessage());
            return $e->getMessage();
        }

        return null;
    }

    private function cloneSecondaryForms($formData, $new_form_id)
    {
        $sndforms = $this->db->from('form_via_form_main_forms')
            ->select('fvf_main_form_id,linked_main_form,is_secondary,is_informationform,company_id,module_id,workflow_approve_status,openurl_qr_code,nc_form_open_url,enable_conditional_sections')
            ->where('linked_main_form', $formData->fvf_main_form_id)
            ->where('is_secondary', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();

        if (!$sndforms) {
            return true;
        }

        foreach ($sndforms as $form) {
            $form->moduleID = $formData->moduleID;
            $form->clone_remark = '';
            $form->cloneType = $formData->cloneType;
            $form->selectType = $formData->selectType;
            $form->clone_assigned_users = $formData->clone_assigned_users;
            if (!$this->cloneFormData($form, $new_form_id)) {
                return false;
            }
        }

        return true;
    }

    private function cloneInformationForms($formData, $new_form_id)
    {
        $infoforms = $this->db->from('form_via_form_main_forms')
            ->select('fvf_main_form_id,linked_main_form,is_secondary,is_informationform,company_id,module_id,workflow_approve_status,openurl_qr_code,nc_form_open_url,enable_conditional_sections')
            ->where('linked_main_form', $formData->fvf_main_form_id)
            ->where('is_informationform', 1)
            ->get()
            ->result();

        if (!$infoforms) {
            return true;
        }

        foreach ($infoforms as $form) {
            $form->moduleID = $formData->moduleID;
            $form->clone_remark = '';
            $form->cloneType = $formData->cloneType;
            $form->selectType = $formData->selectType;
            $form->clone_assigned_users = $formData->clone_assigned_users;
            if (!$this->cloneFormData($form, $new_form_id)) {
                return false;
            }
        }

        return true;
    }

    // -------------------------------------------------------------------------
    // Sections & questions
    // -------------------------------------------------------------------------

    private function cloneSectionQuestions($formData, $new_form_id, $isCrossModule)
    {
        $sections = $this->db->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $formData->fvf_main_form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END', 'ASC', false)
            ->get()
            ->result();

        if (empty($sections)) {
            return true;
        }

        //@mitesh@24072026#sub_sectionWorkflowClone - Map old→new section ids so nested parent_section_id can be remapped after insert
        $sectionIdMap = [];
        $parentRemap = [];

        foreach ($sections as $section) {
            $oldParentSectionId = !empty($section->parent_section_id) ? (int) $section->parent_section_id : 0;
            $isSubSection = !empty($section->is_sub_section) ? 1 : 0;

            //@mitesh@24072026#sub_sectionWorkflowClone - Do not copy source parent ids (belong to old form); keep is_sub_section and remap parent after all sections exist
            $dataSection = $this->prepareInsertData((array) $section, [
                'fvf_section_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'order_sequence' => 0,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'parent_section_id' => null,
                'is_sub_section' => $isSubSection,
            ]);
            $this->db->insert('form_via_form_main_sections', $dataSection);
            $new_section_id = (int) $this->db->insert_id();

            if ($new_section_id) {
                $sectionIdMap[(int) $section->fvf_section_id] = $new_section_id;
                if ($isSubSection && $oldParentSectionId > 0) {
                    $parentRemap[$new_section_id] = $oldParentSectionId;
                }

                $questions = $this->db->from('form_via_form_main_fields')
                    ->where('fvf_main_form_id', $formData->fvf_main_form_id)
                    ->where('fvf_section_id', $section->fvf_section_id)
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->order_by('CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END', 'ASC', false)
                    ->get()
                    ->result();

                $this->cloneQuestions($questions, $new_form_id, $new_section_id, $isCrossModule);
                $this->updateNextSectionIdOptions($formData, $new_form_id, $section->fvf_section_id, $new_section_id);
            }
        }

        //@mitesh@24072026#sub_sectionWorkflowClone - Link each cloned sub-section to its cloned main parent (no-op when form has no sub-sections)
        foreach ($parentRemap as $newSectionId => $oldParentId) {
            if (empty($sectionIdMap[$oldParentId])) {
                continue;
            }
            $this->db->where('fvf_section_id', (int) $newSectionId)
                ->update('form_via_form_main_sections', [
                    'parent_section_id' => (int) $sectionIdMap[$oldParentId],
                    'is_sub_section' => 1,
                ]);
        }

        return true;
    }

    /**
     * Remap main-form checksheet references after all forms (main + secondary + information) are cloned.
     * fvf_form_main_question may contain fvf_main_field_id from main and secondary forms.
     */
    private function updateMainFormQuestionReferences($oldMainFormId, $newMainFormId)
    {
        if (empty($this->questionIdMap) && empty($this->optQuestionIdMap)) {
            return;
        }

        $selectFields = 'fvf_form_main_question, fvf_form_main_image_question';
        if ($this->db->field_exists('form_hidden_questions', 'form_via_form_main_forms')) {
            $selectFields .= ', form_hidden_questions';
        }

        $sourceForm = $this->db->select($selectFields)
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $oldMainFormId)
            ->get()
            ->row();

        if (!$sourceForm) {
            return;
        }

        $updates = [];
        $mainQuestionIds = $this->parseUserCsv($sourceForm->fvf_form_main_question);

        if (!empty($mainQuestionIds)) {
            $mappedIds = [];
            foreach ($mainQuestionIds as $oldId) {
                $mapped = $this->mapQuestionId((int) $oldId);
                if ($mapped) {
                    $mappedIds[] = $mapped;
                }
            }
            if (!empty($mappedIds)) {
                $updates['fvf_form_main_question'] = implode(',', $mappedIds);
            }
        }

        if (!empty($sourceForm->fvf_form_main_image_question)) {
            $mappedImageQuestion = $this->mapQuestionId((int) $sourceForm->fvf_form_main_image_question);
            if ($mappedImageQuestion) {
                $updates['fvf_form_main_image_question'] = $mappedImageQuestion;
            }
        }

        if (isset($sourceForm->form_hidden_questions) && $sourceForm->form_hidden_questions) {
            $hiddenQuestionIds = $this->parseUserCsv($sourceForm->form_hidden_questions);
            if (!empty($hiddenQuestionIds)) {
                $mappedHiddenIds = [];
                foreach ($hiddenQuestionIds as $oldId) {
                    $mapped = $this->mapOptQuestionId((int) $oldId);
                    if ($mapped) {
                        $mappedHiddenIds[] = $mapped;
                    }
                }
                $updates['form_hidden_questions'] = !empty($mappedHiddenIds)
                    ? implode(',', $mappedHiddenIds)
                    : null;
            }
        }

        if (!empty($updates)) {
            $this->db->where('fvf_main_form_id', (int) $newMainFormId)->update('form_via_form_main_forms', $updates);
        }
    }

    private function cloneQuestions($questions, $new_form_id, $new_section_id, $isCrossModule)
    {
        foreach (array_chunk($questions, 10) as $chunk) {
            foreach ($chunk as $question) {
                $overrides = array_merge(
                    $this->getBaseQuestionCloneOverrides($new_form_id, $new_section_id),
                    $this->getCrossModuleAnswerTypeClears($isCrossModule)
                );

                $data = $this->prepareInsertData((array) $question, $overrides);
                unset($data['parent_question_id'], $data['parent_question_opn_id'], $data['column_width']);

                if (in_array($question->fvf_main_field_type, ['Api', 'scan_to_api'], true) && !empty($question->api_url)) {
                    $data['api_url'] = $this->updateApiUrlModuleId($question->api_url, $new_form_id);
                }

                $this->db->insert('form_via_form_main_fields', $data);
                $new_question_id = (int) $this->db->insert_id();

                if (!$new_question_id) {
                    continue;
                }

                $this->questionIdMap[(int) $question->fvf_main_field_id] = $new_question_id;

                $this->updateConditionQuestionIds($new_form_id, $question->fvf_main_field_id, $new_question_id);
                $this->cloneFieldConfigurations((int) $question->fvf_main_field_id, $new_question_id);

                $options = $this->db->get_where('form_via_form_main_field_options', [
                    'fvf_main_field_id' => $question->fvf_main_field_id,
                    'deleted_at' => '0000-00-00 00:00:00',
                ])->result();

                $this->cloneOptions($options, $new_question_id, $isCrossModule);
            }
        }
    }

    private function cloneOptions($options, $new_question_id, $isCrossModule)
    {
        foreach ($options as $option) {
            $optionOverrides = array_merge(
                [
                    'fvf_main_field_option_id' => null,
                    'fvf_main_field_id' => $new_question_id,
                    'created_at' => CURRENT_DATETIME,
                    'updated_at' => CURRENT_DATETIME,
                ],
                $this->getCrossModuleOptionClears($isCrossModule)
            );

            $data = $this->prepareInsertData((array) $option, $optionOverrides);
            $data['fvf_main_field_option_image'] = $this->cloneOptionImageFile(
                $this->normalizeOptionImageFilename($option->fvf_main_field_option_image ?? '')
            );

            if (!empty($option->option_nc_form_id)) {
                $data['option_nc_form_id'] = (int) $option->option_nc_form_id;
            }

            $this->db->insert('form_via_form_main_field_options', $data);
            $new_option_id = (int) $this->db->insert_id();

            if (!$new_option_id) {
                continue;
            }

            $this->optionIdMap[(int) $option->fvf_main_field_option_id] = $new_option_id;

            $opt_questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                'option_id' => $option->fvf_main_field_option_id,
                'question_id' => $option->fvf_main_field_id,
                'deleted_at' => '0000-00-00 00:00:00',
            ])->result();

            $this->cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id, $isCrossModule);
        }
    }

    private function cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id, $isCrossModule = false)
    {
        foreach ($opt_questions as $opt_question) {
            $data = $this->prepareInsertData((array) $opt_question, array_merge(
                [
                    'opt_question_id' => null,
                    'question_id' => $new_question_id,
                    'option_id' => $new_option_id,
                    'created_at' => CURRENT_DATETIME,
                    'updated_at' => CURRENT_DATETIME,
                ],
                $this->getCrossModuleOptQuestionClears($isCrossModule)
            ));
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
            $new_opt_question_id = (int) $this->db->insert_id();

            if ($new_opt_question_id) {
                $this->optQuestionIdMap[(int) $opt_question->opt_question_id] = $new_opt_question_id;

                $opt_question_options = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                    'opt_question_id' => $opt_question->opt_question_id,
                    'deleted_at' => '0000-00-00 00:00:00',
                ])->result();
                $this->cloneOptionQuestionOptions($opt_question_options, $new_opt_question_id, $new_question_id);
            }

            $level2Questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                'option_id' => null,
                'question_id' => $opt_question->question_id,
                'rel_opt_question_id' => $opt_question->opt_question_id,
                'deleted_at' => '0000-00-00 00:00:00',
            ])->result();

            foreach ($level2Questions as $level2Question) {
                $newRelOptionId = 0;
                if ($level2Question->rel_option_id) {
                    $level2OptionData = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                        'ans_opt_question_id' => $level2Question->rel_option_id,
                        'opt_question_id' => $level2Question->rel_opt_question_id,
                        'deleted_at' => '0000-00-00 00:00:00',
                    ])->row();

                    if ($level2OptionData) {
                        $relData = $this->prepareInsertData((array) $level2OptionData, [
                            'ans_opt_question_id' => null,
                            'opt_question_id' => $new_opt_question_id,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME,
                        ]);
                        $this->db->insert('form_via_form_main_fields_opt_question_options', $relData);
                        $newRelOptionId = (int) $this->db->insert_id();
                    }
                }

                if ($newRelOptionId) {
                    $l2Data = $this->prepareInsertData((array) $level2Question, array_merge(
                        [
                            'opt_question_id' => null,
                            'question_id' => $new_question_id,
                            'rel_opt_question_id' => $new_opt_question_id,
                            'rel_option_id' => $newRelOptionId,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME,
                        ],
                        $this->getCrossModuleOptQuestionClears($isCrossModule)
                    ));
                    $this->db->insert('form_via_form_main_fields_opt_questions', $l2Data);
                    $level2OptQuestionId = (int) $this->db->insert_id();

                    if ($level2OptQuestionId) {
                        $this->optQuestionIdMap[(int) $level2Question->opt_question_id] = $level2OptQuestionId;
                    }

                    $level2QuestionOptions = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                        'opt_question_id' => $level2Question->opt_question_id,
                        'deleted_at' => '0000-00-00 00:00:00',
                    ])->result();

                    foreach ($level2QuestionOptions as $level2QuestionOption) {
                        $l2OptData = $this->prepareInsertData((array) $level2QuestionOption, [
                            'ans_opt_question_id' => null,
                            'opt_question_id' => $level2OptQuestionId,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME,
                        ]);
                        $this->db->insert('form_via_form_main_fields_opt_question_options', $l2OptData);
                    }
                }
            }
        }
    }

    private function cloneOptionQuestionOptions($opt_question_options, $new_opt_question_id, $new_question_id = null)
    {
        foreach ($opt_question_options as $opt_question_option) {
            $data = $this->prepareInsertData((array) $opt_question_option, [
                'ans_opt_question_id' => null,
                'opt_question_id' => $new_opt_question_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('form_via_form_main_fields_opt_question_options', $data);
            $new_qn_opt_id = (int) $this->db->insert_id();

            if ($new_qn_opt_id) {
                $opt_relation_questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                    'rel_opt_question_id' => $opt_question_option->opt_question_id,
                    'rel_option_id' => $opt_question_option->ans_opt_question_id,
                    'deleted_at' => '0000-00-00 00:00:00',
                ])->result();
                $this->cloneSecondLevelRelationQuestion($opt_relation_questions, [
                    'rel_opt_question_id' => $new_opt_question_id,
                    'rel_option_id' => $new_qn_opt_id,
                    'new_question_id' => $new_question_id,
                ]);
            }
        }
    }

    private function cloneSecondLevelRelationQuestion($relation_questions, $newData)
    {
        foreach ($relation_questions as $rel_question) {
            $data = $this->prepareInsertData((array) $rel_question, [
                'opt_question_id' => null,
                'question_id' => $newData['new_question_id'],
                'rel_opt_question_id' => $newData['rel_opt_question_id'],
                'rel_option_id' => $newData['rel_option_id'],
                'option_id' => null,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
            $new_opt_question_id = (int) $this->db->insert_id();

            if ($new_opt_question_id) {
                $this->optQuestionIdMap[(int) $rel_question->opt_question_id] = $new_opt_question_id;

                $relational_question_options = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                    'opt_question_id' => $rel_question->opt_question_id,
                ])->result();

                foreach ($relational_question_options as $opt_question_option) {
                    $optData = $this->prepareInsertData((array) $opt_question_option, [
                        'ans_opt_question_id' => null,
                        'opt_question_id' => $new_opt_question_id,
                        'created_at' => CURRENT_DATETIME,
                        'updated_at' => CURRENT_DATETIME,
                    ]);
                    $this->db->insert('form_via_form_main_fields_opt_question_options', $optData);
                }
            }
        }
    }

    // -------------------------------------------------------------------------
    // Answer-type helpers
    // -------------------------------------------------------------------------

    private function cloneFieldConfigurations($old_question_id, $new_question_id)
    {
        if (!$this->db->table_exists('form_via_form_main_field_configurations')) {
            return;
        }

        $configs = $this->db->get_where('form_via_form_main_field_configurations', [
            'question_id' => $old_question_id,
        ])->result();

        foreach ($configs as $config) {
            $insertData = (array) $config;
            unset($insertData['id']);
            $insertData['question_id'] = $new_question_id;
            $insertData['created_at'] = CURRENT_DATETIME;
            $insertData['updated_at'] = CURRENT_DATETIME;
            $this->db->insert('form_via_form_main_field_configurations', $insertData);
        }
    }

    private function cloneExternalFormQuestions($old_form_id, $new_form_id)
    {
        if (!$this->db->table_exists('form_via_form_external_questions')) {
            return;
        }

        $externalForms = $this->db->get_where('form_via_form_external_questions', [
            'form_id' => $old_form_id,
            'deleted_at' => null,
        ])->result();

        foreach ($externalForms as $externalFormQn) {
            $data = $this->prepareInsertData((array) $externalFormQn, [
                'id' => null,
                'form_id' => $new_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('form_via_form_external_questions', $data);
        }
    }

    private function remapQuestionReferences()
    {
        if (empty($this->questionIdMap)) {
            return;
        }

        foreach ($this->questionIdMap as $newId) {
            $question = $this->db->get_where('form_via_form_main_fields', [
                'fvf_main_field_id' => $newId,
            ])->row();

            if (!$question) {
                continue;
            }

            $updates = [];

            if ($question->drilldown_relational_qn_id) {
                $mapped = $this->mapQuestionId((int) $question->drilldown_relational_qn_id);
                if ($mapped) {
                    $updates['drilldown_relational_qn_id'] = $mapped;
                }
            }

            if ($question->linked_question_id) {
                $updates['linked_question_id'] = $this->mapCommaSeparatedQuestionIds($question->linked_question_id);
            }

            if ($question->linked_checksheet_id) {
                $mappedFormId = $this->mapFormId((int) $question->linked_checksheet_id);
                if ($mappedFormId) {
                    $updates['linked_checksheet_id'] = $mappedFormId;
                }
            }

            if ($question->special_barcode_checksheet_id) {
                $mappedFormId = $this->mapFormId((int) $question->special_barcode_checksheet_id);
                if ($mappedFormId) {
                    $updates['special_barcode_checksheet_id'] = $mappedFormId;
                }
            }

            if ($question->special_barcode_question_id) {
                $mapped = $this->mapQuestionId((int) $question->special_barcode_question_id);
                if ($mapped) {
                    $updates['special_barcode_question_id'] = $mapped;
                }
            }

            if ($question->special_barcode_parameters) {
                $updates['special_barcode_parameters'] = $this->mapCommaSeparatedQuestionIds($question->special_barcode_parameters);
            }

            if ($question->qr_linked_question_id) {
                $mapped = $this->mapQuestionId((int) $question->qr_linked_question_id);
                if ($mapped) {
                    $updates['qr_linked_question_id'] = $mapped;
                }
            }

            if ($question->qr_linked_checksheet_id) {
                $oldFormId = (int) $question->qr_linked_checksheet_id;
                if (isset($this->formIdMap[$oldFormId])) {
                    $updates['qr_linked_checksheet_id'] = $this->formIdMap[$oldFormId];
                }
            }

            if (!empty($question->esg_answer_formula)) {
                $remappedFormula = $this->remapFormulaQuestionIds($question->esg_answer_formula);
                if ($remappedFormula !== $question->esg_answer_formula) {
                    $updates['esg_answer_formula'] = $remappedFormula;
                }
            }

            if (!empty($updates)) {
                $this->db->where('fvf_main_field_id', $newId)->update('form_via_form_main_fields', $updates);
            }
        }
    }

    /**
     * Preserve dropdown/radio option NC Form mapping and validate against target module.
     */
    private function remapOptionReferences($targetModuleId)
    {
        if (empty($this->optionIdMap)) {
            return;
        }

        $targetModuleId = (int) $targetModuleId;

        foreach ($this->optionIdMap as $newOptionId) {
            $option = $this->db->get_where('form_via_form_main_field_options', [
                'fvf_main_field_option_id' => $newOptionId,
            ])->row();

            if (!$option || empty($option->option_nc_form_id)) {
                continue;
            }

            $resolvedNcFormId = $this->resolveOptionNcFormId((int) $option->option_nc_form_id, $targetModuleId);

            if ((int) $option->option_nc_form_id !== (int) $resolvedNcFormId) {
                $this->db->where('fvf_main_field_option_id', $newOptionId)
                    ->update('form_via_form_main_field_options', [
                        'option_nc_form_id' => $resolvedNcFormId,
                    ]);
            }
        }
    }

    private function resolveOptionNcFormId($oldNcFormId, $targetModuleId)
    {
        if (!$oldNcFormId) {
            return null;
        }

        $validIds = $this->getValidNcFormIds($targetModuleId);
        if (in_array($oldNcFormId, $validIds, true)) {
            return $oldNcFormId;
        }

        $sourceForm = $this->db->select('fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $oldNcFormId)
            ->where('is_closure_form', 1)
            ->get()
            ->row();

        if (!$sourceForm || empty($sourceForm->fvf_main_form_name)) {
            return null;
        }

        $targetForm = $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('module_id', $targetModuleId)
            ->where('company_id', (int) ($this->context->company_id ?? 0))
            ->where('is_closure_form', 1)
            ->where('fvf_main_form_name', $sourceForm->fvf_main_form_name)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('fvf_main_form_status', 0)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)', null, false)
            ->limit(1)
            ->get()
            ->row();

        return $targetForm ? (int) $targetForm->fvf_main_form_id : null;
    }

    /** @return array<int,int> */
    private function getValidNcFormIds($moduleId)
    {
        $moduleId = (int) $moduleId;

        if (isset($this->validNcFormIdsCache[$moduleId])) {
            return $this->validNcFormIdsCache[$moduleId];
        }

        $this->load->model('FormViaFormMainModel');
        $ncForms = $this->FormViaFormMainModel->get_nc_forms([
            'company_id' => (int) ($this->context->company_id ?? 0),
            'module_id' => $moduleId,
        ]);

        $ids = [];
        if ($ncForms) {
            foreach ($ncForms as $ncForm) {
                $ids[] = (int) $ncForm->fvf_main_form_id;
            }
        }

        $this->validNcFormIdsCache[$moduleId] = $ids;
        return $ids;
    }

    private function normalizeOptionImageFilename($imageValue)
    {
        if ($imageValue === null || $imageValue === '') {
            return '';
        }

        $imageValue = trim((string) $imageValue);

        if (preg_match('#option_image/([^/?#]+)$#i', $imageValue, $matches)) {
            return $matches[1];
        }

        return basename($imageValue);
    }

    private function cloneOptionImageFile($imageFilename)
    {
        if ($imageFilename === '') {
            return null;
        }

        $uploadDir = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/';
        $sourcePath = $uploadDir . $imageFilename;

        if (!file_exists($sourcePath)) {
            return null;
        }

        $extension = pathinfo($imageFilename, PATHINFO_EXTENSION);
        $newFilename = 'clone_' . uniqid('', true) . ($extension ? '.' . $extension : '');

        if (@copy($sourcePath, $uploadDir . $newFilename)) {
            return $newFilename;
        }

        return $imageFilename;
    }

    private function mapQuestionId($oldId)
    {
        return isset($this->questionIdMap[$oldId]) ? $this->questionIdMap[$oldId] : null;
    }

    private function mapOptQuestionId($oldId)
    {
        return isset($this->optQuestionIdMap[$oldId]) ? $this->optQuestionIdMap[$oldId] : null;
    }

    private function mapFormId($oldId)
    {
        return isset($this->formIdMap[$oldId]) ? $this->formIdMap[$oldId] : null;
    }

    /**
     * Remap question IDs inside formula strings like "{1243} + {3353}".
     */
    private function remapFormulaQuestionIds($formula)
    {
        if ($formula === null || $formula === '') {
            return $formula;
        }

        return preg_replace_callback('/\{(\d+)\}/', function (array $matches) {
            $mapped = $this->mapQuestionId((int) $matches[1]);

            return $mapped ? '{' . $mapped . '}' : $matches[0];
        }, (string) $formula);
    }

    /**
     * Base overrides applied to every cloned question.
     * fvf_main_field_type and answer-type selections are copied from source by default.
     */
    private function getBaseQuestionCloneOverrides($new_form_id, $new_section_id)
    {
        return [
            'fvf_main_field_id' => null,
            'fvf_main_form_id' => $new_form_id,
            'fvf_section_id' => $new_section_id,
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME,
            'fvf_main_field_workflow_targetdate' => 0,
            'fvf_main_field_workflow_is_volunteer' => 0,
            'order_sequence' => 0,
        ];
    }

    /**
     * Clear module-specific answer-type configuration only when cloning to another module.
     * Same-module clone retains User, Resource, Material, sku and related workflow users.
     */
    private function getCrossModuleAnswerTypeClears($isCrossModule)
    {
        if (!$isCrossModule) {
            return [];
        }

        return [
            'question_resources' => null,
            'question_material' => null,
            'question_sku' => null,
            'question_user' => null,
            'fvf_main_field_workflow_users' => '',
            'fvfmain_optionworkflow_ncusers' => '',
            'linked_module_id' => null,
            'linked_checksheet_id' => null,
            'linked_question_id' => null,
            'special_barcode_module_id' => null,
            'special_barcode_checksheet_id' => null,
            'special_barcode_question_id' => null,
            'special_barcode_parameters' => null,
            'qr_linked_checksheet_id' => null,
            'qr_linked_question_id' => null,
        ];
    }

    private function getCrossModuleOptionClears($isCrossModule)
    {
        if (!$isCrossModule) {
            return [];
        }

        return [
            'fvfmain_optionworkflow_users' => null,
        ];
    }

    private function getCrossModuleOptQuestionClears($isCrossModule)
    {
        if (!$isCrossModule) {
            return [];
        }

        return [
            'question_material' => null,
        ];
    }

    private function mapCommaSeparatedQuestionIds($csv)
    {
        $ids = array_filter(array_map('trim', explode(',', $csv)));
        $mapped = [];
        foreach ($ids as $id) {
            $mapped[] = $this->mapQuestionId((int) $id) ?: $id;
        }
        return implode(',', $mapped);
    }

    private function updateApiUrlModuleId($api_url, $new_form_id)
    {
        $parsed_url = parse_url($api_url);
        $row = $this->db->get_where('form_via_form_main_forms', [
            'fvf_main_form_id' => $new_form_id,
            'deleted_at' => '0000-00-00 00:00:00',
        ])->row();
        $new_module_id = $row->module_id ?? null;

        if (!$new_module_id) {
            return $api_url;
        }

        if (isset($parsed_url['path']) && preg_match('#/(\d+)$#', $parsed_url['path'], $matches)) {
            $new_path = preg_replace('#/\d+$#', '/' . $new_module_id, $parsed_url['path']);
            return (isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '')
                . (isset($parsed_url['host']) ? $parsed_url['host'] : '')
                . $new_path
                . (isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '')
                . (isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '');
        }

        if (isset($parsed_url['query'])) {
            parse_str($parsed_url['query'], $query_params);
            if (isset($query_params['moduleId'])) {
                $query_params['moduleId'] = $new_module_id;
                $new_query_string = http_build_query($query_params);
                return (isset($parsed_url['scheme']) ? $parsed_url['scheme'] . '://' : '')
                    . (isset($parsed_url['host']) ? $parsed_url['host'] : '')
                    . (isset($parsed_url['path']) ? $parsed_url['path'] : '')
                    . '?' . $new_query_string;
            }
        }

        return $api_url;
    }

    private function updateNextSectionIdOptions($formData, $new_form_id, $old_section_id, $new_section_id)
    {
        if ($formData->enable_conditional_sections != 1) {
            return;
        }

        $this->db->select('GROUP_CONCAT(o.fvf_main_field_option_id) as field_option_ids');
        $this->db->from('form_via_form_main_field_options AS o');
        $this->db->join('form_via_form_main_fields AS f', 'f.fvf_main_field_id = o.fvf_main_field_id', 'inner');
        $this->db->where('f.fvf_main_form_id', $new_form_id);
        $this->db->where('f.is_conditional_section_qn', 1);
        $this->db->where('o.next_section_id', $old_section_id);
        $this->db->where('o.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $data = $this->db->get()->row();

        if ($data && $data->field_option_ids) {
            $field_option_ids = array_filter(explode(',', $data->field_option_ids));
            if ($field_option_ids) {
                $this->db->where_in('fvf_main_field_option_id', $field_option_ids);
                $this->db->update('form_via_form_main_field_options', ['next_section_id' => $new_section_id]);
            }
        }
    }

    private function updateConditionQuestionIds($new_form_id, $old_question_id, $new_question_id)
    {
        $ifblockExists = $this->db->where('left_form_id', $new_form_id)
            ->where('question_id', $old_question_id)
            ->where('deleted_at', null)
            ->count_all_results('form_via_form_if_blocks');
        if ($ifblockExists > 0) {
            $this->db->where('left_form_id', $new_form_id)
                ->where('question_id', $old_question_id)
                ->update('form_via_form_if_blocks', ['question_id' => $new_question_id]);
        }

        $processExists = $this->db->where('left_form_id', $new_form_id)
            ->where('question_id', $old_question_id)
            ->count_all_results('form_via_form_processcate_conditions');
        if ($processExists > 0) {
            $this->db->where('left_form_id', $new_form_id)
                ->where('question_id', $old_question_id)
                ->update('form_via_form_processcate_conditions', ['question_id' => $new_question_id]);
        }
    }

    // -------------------------------------------------------------------------
    // Connectors, conditions, bot, approvers
    // -------------------------------------------------------------------------

    private function cloneConnectorData($formData, $new_form_id)
    {
        $connectors = $this->db->get_where('form_via_form_node_connector', [
            'deleted_at' => '0000-00-00 00:00:00',
            'fvf_main_form_id' => $formData->fvf_main_form_id,
        ])->result_array();

        if (empty($connectors)) {
            return true;
        }

        $old_to_new_connector_ids = [];

        foreach ($connectors as $index => $connector) {
            $oldConnectorID = $connector['fvf_node_connector_id'];
            unset($connector['fvf_node_connector_id']);

            $connector['fvf_main_form_id'] = $new_form_id;
            $connector['left_node_id'] = ($connector['left_node_id'] == $formData->fvf_main_form_id)
                ? $new_form_id
                : $connector['left_node_id'];
            $connector['created_at'] = CURRENT_DATETIME;
            $connector['updated_at'] = CURRENT_DATETIME;

            $this->db->insert('form_via_form_node_connector', $connector);
            $old_to_new_connector_ids[$oldConnectorID] = (int) $this->db->insert_id();
        }

        foreach ($old_to_new_connector_ids as $old_id => $new_id) {
            $this->db->where('connector_id', $old_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->where('deleted_at', null);
            $this->db->update('form_via_form_if_blocks', ['connector_id' => $new_id]);
        }

        return true;
    }

    private function cloneIFblockconditions($formData, $new_form_id)
    {
        $ifconditions = $this->db->get_where('form_via_form_if_blocks', [
            'form_id' => $formData->fvf_main_form_id,
            'deleted_at' => null,
        ])->result_array();

        if (empty($ifconditions)) {
            return true;
        }

        $isCrossModule = ((int) $formData->moduleID !== (int) $formData->module_id);
        $old_to_new_unique_ids = [];

        foreach ($ifconditions as $ifblock) {
            $oldUniqueID = $ifblock['unique_id'];
            unset($ifblock['id']);

            $ifblock['form_id'] = $new_form_id;
            $ifblock['left_form_id'] = ($ifblock['left_form_id'] == $formData->fvf_main_form_id)
                ? $new_form_id
                : $ifblock['left_form_id'];
            $ifblock['if_block_users'] = $isCrossModule
                ? $this->resolveCrossModuleUserCsv(
                    $ifblock['if_block_users'] ?? '',
                    $formData->clone_assigned_users ?? null,
                    (int) $formData->moduleID,
                    false
                )
                : $ifblock['if_block_users'];
            $ifblock['created_at'] = CURRENT_DATETIME;
            $ifblock['updated_at'] = CURRENT_DATETIME;

            $this->db->insert('form_via_form_if_blocks', $ifblock);
            $old_to_new_unique_ids[$oldUniqueID] = (int) $this->db->insert_id();
        }

        foreach ($old_to_new_unique_ids as $old_id => $new_id) {
            $this->db->where('unique_id', $old_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->where('deleted_at', null);
            $this->db->update('form_via_form_if_blocks', ['unique_id' => $new_id]);
        }

        return true;
    }

    private function cloneProcessConditions($formData, $new_form_id)
    {
        $processconditions = $this->db->get_where('form_via_form_processcate_conditions', [
            'form_id' => $formData->fvf_main_form_id,
        ])->result();

        if (!$processconditions) {
            return true;
        }

        foreach ($processconditions as $processdata) {
            unset($processdata->id);
            $data = $this->prepareInsertData((array) $processdata, [
                'form_id' => $new_form_id,
                'left_form_id' => $processdata->left_form_id == $formData->fvf_main_form_id
                    ? $new_form_id
                    : $processdata->left_form_id,
                'edit_disable_form_id' => $processdata->edit_disable_form_id == $formData->fvf_main_form_id
                    ? $new_form_id
                    : $processdata->edit_disable_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            unset($data['retrigger_form_id']);
            $this->db->insert('form_via_form_processcate_conditions', $data);
        }

        return true;
    }

    private function cloneBotData($formData, $new_form_id)
    {
        $botlist = $this->db->get_where('bot_configurations', [
            'form_id' => $formData->fvf_main_form_id,
            'modules_url_id' => null,
            'deleted_at' => null,
        ])->result();

        if (!$botlist) {
            return true;
        }

        foreach ($botlist as $botdata) {
            unset($botdata->id);
            $data = $this->prepareInsertData((array) $botdata, [
                'form_id' => $new_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('bot_configurations', $data);
        }

        return true;
    }

    private function cloneSequenceApprovers($formData, $new_form_id)
    {
        $seqaprs = $this->db->get_where('form_via_form_main_approvers', [
            'form_id' => $formData->fvf_main_form_id,
            'deleted_at' => '0000-00-00 00:00:00',
        ])->result();

        if (!$seqaprs) {
            return true;
        }

        $isCrossModule = ((int) $formData->moduleID !== (int) $formData->module_id);

        foreach ($seqaprs as $seqapr) {
            unset($seqapr->id);
            $data = $this->prepareInsertData((array) $seqapr, [
                'form_id' => $new_form_id,
                'approver_id' => $isCrossModule ? 0 : $seqapr->approver_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'deleted_at' => '0000-00-00 00:00:00',
            ]);
            $this->db->insert('form_via_form_main_approvers', $data);
        }

        return true;
    }

    private function updateIFblockProcessConditions($formData, $linkedMainForm, $new_form_id)
    {
        $linked = (int) $linkedMainForm;
        $old = (int) $formData->fvf_main_form_id;
        $new = (int) $new_form_id;

        $exists = $this->db->where('fvf_main_form_id', $linked)->where('left_node_id', $old)->count_all_results('form_via_form_node_connector');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_node_connector SET left_node_id = {$new} WHERE fvf_main_form_id = {$linked} AND left_node_id = {$old}");
        }

        $exists = $this->db->where('fvf_main_form_id', $linked)->where('typeID', $old)->count_all_results('form_via_form_node_connector');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_node_connector SET typeID = {$new} WHERE fvf_main_form_id = {$linked} AND typeID = {$old}");
        }

        $exists = $this->db->where('form_id', $linked)->where('left_form_id', $old)->where('deleted_at', null)->count_all_results('form_via_form_if_blocks');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_if_blocks SET left_form_id = {$new} WHERE form_id = {$linked} AND left_form_id = {$old}");
        }

        $exists = $this->db->where('form_id', $linked)->where('right_form_id', $old)->where('deleted_at', null)->count_all_results('form_via_form_if_blocks');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_if_blocks SET right_form_id = {$new} WHERE form_id = {$linked} AND right_form_id = {$old}");
        }

        $exists = $this->db->where('form_id', $linked)->where('left_form_id', $old)->count_all_results('form_via_form_processcate_conditions');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_processcate_conditions SET left_form_id = {$new} WHERE form_id = {$linked} AND left_form_id = {$old}");
        }

        $exists = $this->db->where('form_id', $linked)->where('edit_disable_form_id', $old)->count_all_results('form_via_form_processcate_conditions');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_processcate_conditions SET edit_disable_form_id = {$new} WHERE form_id = {$linked} AND edit_disable_form_id = {$old}");
        }
    }

    // -------------------------------------------------------------------------
    // QR codes & utilities
    // -------------------------------------------------------------------------

    private function generateFormQRcode($new_form_id, $module_id)
    {
        $this->load->model('FormViaFormMainModel');
        $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm([
            'fvf_main_form_id' => $new_form_id,
            'module_id' => $module_id,
            'type' => 'main_form',
        ]);

        if ($fvf_main_qrcode) {
            $this->db->where('fvf_main_form_id', $new_form_id);
            $this->db->update('form_via_form_main_forms', ['fvf_main_qrcode' => $fvf_main_qrcode]);
        }
    }

    private function generateOpenURLQRCode($new_form_id, $module_id)
    {
        $this->load->model('ChecksheetModel');

        $url_str = $new_form_id
            . '?user_id=' . $this->context->user_id
            . '&module_id=' . $module_id
            . '&company_id=' . $this->context->company_id
            . '&user_role=' . $this->context->user_role;

        $encode_url = str_replace('/', '_', base64_encode($url_str));
        $nc_form_open_url = base_url() . '/admin/web/formviaform/openurl/' . $encode_url . '?is_open_url=1';

        $openurl_qr_code = $this->ChecksheetModel->generateFormQRCode([
            'fvf_main_form_id' => $new_form_id,
            'userid' => $this->context->user_id,
            'nc_form_open_url' => $nc_form_open_url,
        ]);

        $this->Sitefunction->updateData('form_via_form_main_forms', 'fvf_main_form_id', $new_form_id, [
            'openurl_qr_code' => $openurl_qr_code,
            'nc_form_open_url' => $nc_form_open_url,
        ]);
    }

    // -------------------------------------------------------------------------
    // Cross-module setup infra
    // -------------------------------------------------------------------------

    /**
     * Clear all setup infra when cloning to a different module.
     * Destination module setup must be configured again after clone.
     */
    private function clearSetupInfraForCrossModule(array $formInsert)
    {
        $formInsert['is_fvf_main_site'] = 0;
        $formInsert['is_fvf_main_plant'] = 0;
        $formInsert['is_fvf_main_area'] = 0;
        $formInsert['is_fvf_main_line'] = 0;
        $formInsert['is_fvf_main_sku'] = 0;
        $formInsert['is_fvf_main_resource'] = 0;
        $formInsert['is_fvf_main_subresource'] = 0;
        $formInsert['fvf_main_sites'] = null;
        $formInsert['fvf_main_plants'] = null;
        $formInsert['fvf_main_areas'] = null;
        $formInsert['fvf_main_lines'] = null;
        $formInsert['fvf_main_skus'] = null;
        $formInsert['fvf_main_resources'] = null;
        $formInsert['fvf_main_subresources'] = null;
        $formInsert['fvf_main_resource_question'] = null;
        $formInsert['fvf_main_subresource_question'] = null;
        $formInsert['fvf_main_sku_question'] = null;

        return $formInsert;
    }

    /**
     * Cross-module user resolution:
     * - Keep existing users when all of them belong to the destination module
     * - Otherwise use users selected in the clone modal
     *
     * @param bool $useSelectedWhenEmpty When true, apply modal selection if source had no users (assigned_users)
     */
    private function resolveCrossModuleUserCsv($existingCsv, $selectedUsers, $targetModuleId, $useSelectedWhenEmpty = false)
    {
        $existing = $this->parseUserCsv($existingCsv);
        $selected = is_array($selectedUsers) ? array_values(array_filter($selectedUsers)) : [];
        $moduleUserIds = $this->getModuleUserIds($targetModuleId);

        if (!empty($existing) && $this->allUsersValidForModule($existing, $moduleUserIds)) {
            return implode(',', $existing);
        }

        if (!empty($existing)) {
            return !empty($selected) ? implode(',', $selected) : '';
        }

        return ($useSelectedWhenEmpty && !empty($selected)) ? implode(',', $selected) : '';
    }

    private function parseUserCsv($csv)
    {
        if ($csv === null || $csv === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', (string) $csv))));
    }

    private function allUsersValidForModule(array $userIds, array $moduleUserIds)
    {
        if (empty($userIds)) {
            return false;
        }

        $moduleMap = array_flip(array_map('strval', $moduleUserIds));
        foreach ($userIds as $userId) {
            if (!isset($moduleMap[(string) $userId])) {
                return false;
            }
        }

        return true;
    }

    /** @return array<int,string> */
    private function getModuleUserIds($moduleId)
    {
        $moduleId = (int) $moduleId;

        if (isset($this->moduleUserIdsCache[$moduleId])) {
            return $this->moduleUserIdsCache[$moduleId];
        }

        $users = $this->getModuleUsers($moduleId);
        $ids = [];

        if ($users !== false) {
            foreach ($users as $user) {
                $ids[] = (string) $user->user_id;
            }
        }

        $this->moduleUserIdsCache[$moduleId] = $ids;
        return $ids;
    }

    private function prepareInsertData($data, $overrides)
    {
        foreach ($overrides as $key => $value) {
            $data[$key] = $value;
        }
        return $data;
    }
}
