<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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

    /** @var array<int,array> Cached module infra IDs for cross-module clone */
    private $moduleInfraCache = [];

    /** @var object */
    private $context;

    /**
     * Clone a complete workflow (main + secondary + information forms).
     *
     * @param array $options Keys: fvf_main_form_id, moduleID, cloneType, selectType, remark,
     *                       clone_assigned_users, user_id, company_id, user_role, session_module_id
     * @return array{success:bool, new_form_id?:int, message:string}
     */
    public function cloneWorkflow(array $options)
    {
        $this->questionIdMap = [];
        $this->formIdMap = [];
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
        $this->remapQuestionReferences();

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
        $formInsert['is_sendtomaster'] = 0;

        $isCrossModule = ((int) $formData->moduleID !== (int) $formData->module_id);

        if ($isCrossModule) {
            $formInsert = $this->filterFormInfraForTargetModule($formInsert, (int) $formData->moduleID);
            $formInsert['nc_form_id'] = null;
        }

        $formInsert['cronjob_ncremainder_time'] = $formInsert['cronjob_ncremainder_time'] ?: 0;

        if (!$formData->linked_main_form && $isCrossModule) {
            if (is_array($formData->clone_assigned_users) && !empty($formData->clone_assigned_users)) {
                $formInsert['assigned_users'] = implode(',', $formData->clone_assigned_users);
            }
            $formInsert['fvfmain_workflow_users'] = '';
            $formInsert['approver_users'] = '';
            $formInsert['fvf_nc_users'] = '';
            $formInsert['fvf_nc_approvers'] = '';
            $formInsert['email_notification_users'] = '';
        }

        $versionData = null;
        if (!$formData->linked_main_form && $formData->cloneType === 'create_new_type_version') {
            $versionData = $this->db->select('workflow_version')
                ->from('form_via_form_main_forms')
                ->where('clone_reference_id', $formData->fvf_main_form_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->order_by('fvf_main_form_id', 'DESC')
                ->limit(1)
                ->get()
                ->row();
            $formInsert['workflow_version'] = ($versionData && $versionData->workflow_version != 0)
                ? $versionData->workflow_version + 0.2
                : 1.1;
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

        $this->db->insert('form_via_form_main_forms', $formInsert);
        $new_form_id = (int) $this->db->insert_id();
        if (!$new_form_id) {
            return false;
        }

        $this->formIdMap[(int) $formData->fvf_main_form_id] = $new_form_id;

        if (!$linkedMainForm && $formData->selectType === 'with_question') {
            $this->cloneIFblockconditions($formData, $new_form_id);
            $this->cloneProcessConditions($formData, $new_form_id);
        }

        $this->cloneSequenceApprovers($formData, $new_form_id);

        if (!$formData->linked_main_form && $formData->cloneType === 'create_new_type_version') {
            $versionNew = ($versionData && $versionData->workflow_version != 0)
                ? $versionData->workflow_version + 0.1
                : 1.0;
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

        foreach ($sections as $section) {
            $dataSection = $this->prepareInsertData((array) $section, [
                'fvf_section_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'order_sequence' => 0,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('form_via_form_main_sections', $dataSection);
            $new_section_id = (int) $this->db->insert_id();

            if ($new_section_id) {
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

        return true;
    }

    private function cloneQuestions($questions, $new_form_id, $new_section_id, $isCrossModule)
    {
        foreach (array_chunk($questions, 10) as $chunk) {
            foreach ($chunk as $question) {
                $overrides = [
                    'fvf_main_field_id' => null,
                    'fvf_main_form_id' => $new_form_id,
                    'fvf_section_id' => $new_section_id,
                    'created_at' => CURRENT_DATETIME,
                    'updated_at' => CURRENT_DATETIME,
                    'fvf_main_field_workflow_targetdate' => 0,
                    'fvf_main_field_workflow_is_volunteer' => 0,
                    'order_sequence' => 0,
                ];

                if ($isCrossModule) {
                    $overrides['question_resources'] = null;
                    $overrides['question_material'] = null;
                    $overrides['question_sku'] = null;
                    $overrides['question_user'] = null;
                    $overrides['fvf_main_field_workflow_users'] = '';
                    $overrides['fvfmain_optionworkflow_ncusers'] = '';
                }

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
            $optionOverrides = [
                'fvf_main_field_option_id' => null,
                'fvf_main_field_id' => $new_question_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ];

            if ($isCrossModule) {
                $optionOverrides['fvfmain_optionworkflow_users'] = null;
            }

            $data = $this->prepareInsertData((array) $option, $optionOverrides);
            $this->db->insert('form_via_form_main_field_options', $data);
            $new_option_id = (int) $this->db->insert_id();

            if (!$new_option_id) {
                continue;
            }

            $opt_questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                'option_id' => $option->fvf_main_field_option_id,
                'question_id' => $option->fvf_main_field_id,
                'deleted_at' => '0000-00-00 00:00:00',
            ])->result();

            $this->cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id);
        }
    }

    private function cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id)
    {
        foreach ($opt_questions as $opt_question) {
            $data = $this->prepareInsertData((array) $opt_question, [
                'opt_question_id' => null,
                'question_id' => $new_question_id,
                'option_id' => $new_option_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
            ]);
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
            $new_opt_question_id = (int) $this->db->insert_id();

            if ($new_opt_question_id) {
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
                        'ans_opt_question_id' => $level2Question->rel_question_id,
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
                    $l2Data = $this->prepareInsertData((array) $level2Question, [
                        'opt_question_id' => null,
                        'question_id' => $new_question_id,
                        'rel_opt_question_id' => $new_opt_question_id,
                        'rel_option_id' => $newRelOptionId,
                        'created_at' => CURRENT_DATETIME,
                        'updated_at' => CURRENT_DATETIME,
                    ]);
                    $this->db->insert('form_via_form_main_fields_opt_questions', $l2Data);
                    $level2OptQuestionId = (int) $this->db->insert_id();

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

            if (!empty($updates)) {
                $this->db->where('fvf_main_field_id', $newId)->update('form_via_form_main_fields', $updates);
            }
        }
    }

    private function mapQuestionId($oldId)
    {
        return isset($this->questionIdMap[$oldId]) ? $this->questionIdMap[$oldId] : null;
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
            $ifblock['if_block_users'] = $isCrossModule ? '' : $ifblock['if_block_users'];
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
    // Cross-module infra filtering
    // -------------------------------------------------------------------------

    /**
     * Keep site/plant/area/line/resource/subresource/sku setup only for IDs
     * that exist in the target module. Same-module clone keeps all data as-is.
     */
    private function filterFormInfraForTargetModule(array $formInsert, $targetModuleId)
    {
        $infra = $this->getModuleInfraIds($targetModuleId);

        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_site', 'fvf_main_sites', $infra['sites']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_plant', 'fvf_main_plants', $infra['plants']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_area', 'fvf_main_areas', $infra['areas']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_line', 'fvf_main_lines', $infra['lines']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_resource', 'fvf_main_resources', $infra['resources']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_subresource', 'fvf_main_subresources', $infra['subresources']);
        $formInsert = $this->filterInfraField($formInsert, 'is_fvf_main_sku', 'fvf_main_skus', $infra['skus']);

        if (empty($formInsert['fvf_main_resources'])) {
            $formInsert['fvf_main_resource_question'] = null;
        }
        if (empty($formInsert['fvf_main_subresources'])) {
            $formInsert['fvf_main_subresource_question'] = null;
        }
        if (empty($formInsert['fvf_main_skus'])) {
            $formInsert['fvf_main_sku_question'] = null;
        }

        return $formInsert;
    }

    private function filterInfraField(array $formInsert, $flagKey, $csvKey, array $validIds)
    {
        if (empty($formInsert[$flagKey])) {
            return $formInsert;
        }

        $filtered = $this->filterCsvIds($formInsert[$csvKey], $validIds);
        $formInsert[$csvKey] = $filtered ?: null;

        if (empty($filtered)) {
            $formInsert[$flagKey] = 0;
        }

        return $formInsert;
    }

    private function filterCsvIds($csv, array $validIds)
    {
        if ($csv === null || $csv === '') {
            return '';
        }

        if (empty($validIds)) {
            return '';
        }

        $validMap = array_flip(array_map('strval', $validIds));
        $filtered = [];

        foreach (array_filter(array_map('trim', explode(',', $csv))) as $id) {
            if (isset($validMap[(string) $id])) {
                $filtered[] = $id;
            }
        }

        return implode(',', $filtered);
    }

    private function getModuleInfraIds($moduleId)
    {
        $moduleId = (int) $moduleId;

        if (isset($this->moduleInfraCache[$moduleId])) {
            return $this->moduleInfraCache[$moduleId];
        }

        $plants = $this->getModulePlantIds($moduleId);
        $areas = $this->getModuleAreaIds($moduleId);
        $resources = $this->getModuleResourceIds($moduleId);

        $infra = [
            'plants' => $plants,
            'sites' => $this->getModuleSiteIds($moduleId, $plants),
            'areas' => $areas,
            'lines' => $this->getModuleLineIds($moduleId, $areas),
            'resources' => $resources,
            'subresources' => $this->getModuleSubresourceIds($resources),
            'skus' => $this->getModuleSkuIds($moduleId),
        ];

        $this->moduleInfraCache[$moduleId] = $infra;
        return $infra;
    }

    private function getModulePlantIds($moduleId)
    {
        $ids = [];

        $rows = $this->db->select('plant_id')
            ->from('module_plantwise')
            ->where('module_id', $moduleId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();
        foreach ($rows as $row) {
            $ids[] = (int) $row->plant_id;
        }

        // Fallback when module_plantwise is empty: plants linked via area_modules on departments
        $fallback = $this->db->query(
            "SELECT DISTINCT p.plant_id
             FROM plants p
             INNER JOIN departments d ON d.plant_id = p.plant_id AND d.deleted_at = '0000-00-00 00:00:00'
             WHERE p.deleted_at = '0000-00-00 00:00:00'
             AND FIND_IN_SET(?, d.area_modules) > 0",
            [$moduleId]
        )->result();

        foreach ($fallback as $row) {
            $ids[] = (int) $row->plant_id;
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleSiteIds($moduleId, array $plantIds)
    {
        $ids = [];

        if (!empty($plantIds)) {
            $rows = $this->db->query(
                "SELECT DISTINCT site_id FROM plants
                 WHERE plant_id IN (" . implode(',', array_map('intval', $plantIds)) . ")
                 AND deleted_at = '0000-00-00 00:00:00'"
            )->result();
            foreach ($rows as $row) {
                if ($row->site_id) {
                    $ids[] = (int) $row->site_id;
                }
            }
        }

        // module_plantwise may also expose site via plant join
        $rows = $this->db->query(
            "SELECT DISTINCT p.site_id
             FROM module_plantwise mp
             INNER JOIN plants p ON p.plant_id = mp.plant_id AND p.deleted_at = '0000-00-00 00:00:00'
             WHERE mp.module_id = ? AND mp.deleted_at = '0000-00-00 00:00:00'",
            [$moduleId]
        )->result();
        foreach ($rows as $row) {
            if ($row->site_id) {
                $ids[] = (int) $row->site_id;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleAreaIds($moduleId)
    {
        $rows = $this->db->query(
            "SELECT department_id FROM departments
             WHERE deleted_at = '0000-00-00 00:00:00'
             AND FIND_IN_SET(?, area_modules) > 0",
            [$moduleId]
        )->result();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->department_id;
        }

        // Areas mapped through machine_maps for this module
        $mapRows = $this->db->query(
            "SELECT DISTINCT area_id FROM machine_maps
             WHERE module_id = ? AND area_id > 0 AND deleted_at = '0000-00-00 00:00:00'",
            [$moduleId]
        )->result();
        foreach ($mapRows as $row) {
            $ids[] = (int) $row->area_id;
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleLineIds($moduleId, array $areaIds)
    {
        $ids = [];

        $rows = $this->db->query(
            "SELECT DISTINCT line_id FROM machine_maps
             WHERE module_id = ? AND line_id > 0 AND deleted_at = '0000-00-00 00:00:00'",
            [$moduleId]
        )->result();
        foreach ($rows as $row) {
            $ids[] = (int) $row->line_id;
        }

        if (!empty($areaIds)) {
            $lineRows = $this->db->select('line_id')
                ->from('lines')
                ->where_in('department_id', $areaIds)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->where('status', 0)
                ->get()
                ->result();
            foreach ($lineRows as $row) {
                $ids[] = (int) $row->line_id;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleResourceIds($moduleId)
    {
        $rows = $this->db->select('location_id')
            ->from('machine_maps')
            ->where('module_id', $moduleId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->location_id;
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleSubresourceIds(array $resourceIds)
    {
        if (empty($resourceIds)) {
            return [];
        }

        $rows = $this->db->select('subresource_id')
            ->from('subresources')
            ->where_in('resource_id', $resourceIds)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->subresource_id;
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function getModuleSkuIds($moduleId)
    {
        $rows = $this->db->query(
            "SELECT materialtype_id FROM material_types
             WHERE deleted_at = '0000-00-00 00:00:00'
             AND FIND_IN_SET(?, module_id) > 0",
            [$moduleId]
        )->result();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->materialtype_id;
        }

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
