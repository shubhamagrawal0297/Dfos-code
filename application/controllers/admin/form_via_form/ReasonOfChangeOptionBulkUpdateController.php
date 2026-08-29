<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @author: mitesh
 * @date: 24-08-2026
 * @description: One-time bulk update for the "Reason of Change" Dropdown of the
 *               "Initiation Form" section, for every main form of module 366.
 *
 * Target end state per field (order matters - the dropdown has no sort column, so
 * options are shown in fvf_main_field_option_id order):
 *
 *   1 New Model Introduction                                              -> Remark (Textbox)
 *   2 Correction based on Internal Audit Observations                     -> Remark (Textbox)
 *   3 Correction based on External Audit Observations                     -> Remark (Textbox)
 *   4 Countermeasure implementation based on Warranty/Field Failure ...   -> Remark (Textbox)
 *   5 Process modification due to high Internal Rejection/Yield Loss      -> Remark (Textbox)
 *   6 Corrective Action implementation following Customer Rejection/...   -> Remark (Textbox)
 *   7 Poka-Yoke / Error Proofing Enhancement                              -> Remark (Textbox)
 *   8 Implementation of 4M Change per IPPT Requirements                   -> Remark (Textbox)
 *                                                                         +  Select type of IPPT (Checkbox, 12 options)
 *
 * The existing option rows are renamed in place (position 1..n) so that historic
 * answers keep pointing at a live option row, and the missing options are appended.
 * The legacy "Select Change Conditions:" Checkbox already carries the 12 IPPT values,
 * so it is re-pointed to option 8 and renamed instead of being dropped and rebuilt -
 * that keeps every previously captured checkbox answer readable.
 *
 * Writes only ever go through the same columns that
 * FormViaFormMainQuestionOptionController::optionQuestionStore() writes, so no
 * business logic changes.
 *
 * Runs in DRY RUN mode by default. Nothing is written until execute=1 + confirm=YES.
 *
 * Route: admin/formviaform/reason-of-change/bulk-update-options
 */
//@mitesh@24082026#ReasonOfChangeOptionBulkUpdate
class ReasonOfChangeOptionBulkUpdateController extends CI_Controller
{
    /** Soft-delete marker used across form_via_form_* tables (deleted_at is NOT NULL) */
    const NOT_DELETED = '0000-00-00 00:00:00';

    const DEFAULT_MODULE_ID = 366;
    const SECTION_NAME = 'Initiation Form';
    const FIELD_NAME = 'Reason of Change';
    const FIELD_TYPE = 'Dropdown';

    const REMARK_QUESTION_NAME = 'Remark';
    const REMARK_ANSWER_TYPE = 'Textbox';

    const IPPT_QUESTION_NAME = 'Select type of IPPT';
    const IPPT_ANSWER_TYPE = 'Checkbox';

    /** Slot (0 based) that owns the IPPT checkbox - the last of TARGET_OPTIONS */
    const IPPT_SLOT = 7;

    /** Final 8 dropdown options, in display order */
    const TARGET_OPTIONS = [
        'New Model Introduction',
        'Correction based on Internal Audit Observations',
        'Correction based on External Audit Observations',
        'Countermeasure implementation based on Warranty/Field Failure Analysis',
        'Process modification due to high Internal Rejection/Yield Loss',
        'Corrective Action implementation following Customer Rejection/Complaint',
        'Poka-Yoke / Error Proofing Enhancement',
        'Implementation of 4M Change per IPPT Requirements',
    ];

    /** Final 12 checkbox options of "Select type of IPPT", in display order */
    const IPPT_OPTIONS = [
        'Drawing / Specification Change',
        'Quality Improvement',
        'New SCP / New Location / New Line / Offloading by HMCL',
        'Material Change / Alternate Material',
        'Sub-SCP Change / Location Change',
        'Manufacturing Method Change',
        'Die / Mould Change',
        'Restart of SCP & Parts after discontinuation for 12 Months',
        'Manufacturing Process Sequence Change',
        'Packing Change (With or without Transportation Method Change)',
        'Offloading By Tier 1 and Tier 2 SCPs',
        'Same Line / Jigs / Fixtures / Dies shifting to New Location',
    ];

    protected $user_id;
    protected $module_id;
    protected $company_id;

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
    }

    /**
     * Entry point.
     *
     * Query params:
     *   execute=1              switch from DRY RUN to EXECUTE (shows confirmation prompt)
     *   confirm=YES            required with execute=1 to actually write
     *   module_id=<id>         module to scan (default 366)
     *   form_id=<id>           restrict to a single main form (best for the first test)
     *   include_zero_linked=1  also treat linked_main_form = 0 as a main form
     *   last_form_id=<id>      resume point (process forms with id greater than this)
     *   limit=<n>              max forms to scan in this run (0 = all)
     *   form_batch=<n>         forms per scan query (default 100)
     *   samples=<n>            forms shown in the report (default 25)
     */
    public function bulkUpdateOptions()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $execute = (int) $this->input->get('execute') === 1;
        $confirmed = $execute && $this->input->get('confirm') === 'YES';

        $options = [
            'module_id' => (int) ($this->input->get('module_id') ?: self::DEFAULT_MODULE_ID),
            'form_id' => (int) $this->input->get('form_id'),
            'include_zero_linked' => (int) $this->input->get('include_zero_linked') === 1,
            'last_form_id' => (int) $this->input->get('last_form_id'),
            'limit' => (int) $this->input->get('limit'),
            'form_batch' => (int) ($this->input->get('form_batch') ?: 100),
            'samples' => (int) ($this->input->get('samples') ?: 25),
            'dry_run' => !$confirmed,
        ];

        if ($execute && !$confirmed) {
            $this->renderConfirmationPrompt($options);
            return;
        }

        $report = $this->runBulkUpdate($options);
        $this->renderReport($report, $options);
    }

    // -------------------------------------------------------------------------
    // Driver
    // -------------------------------------------------------------------------

    /**
     * Scans main forms in batches. Each field is planned first, then applied inside
     * its own transaction so no lock is held across the whole run.
     */
    private function runBulkUpdate(array $options)
    {
        $report = [
            'mode' => $options['dry_run'] ? 'DRY RUN' : 'EXECUTE',
            'forms_scanned' => 0,
            'fields_scanned' => 0,
            'fields_to_change' => 0,
            'fields_already_compliant' => 0,
            'fields_skipped' => 0,
            'counts' => array_fill_keys(array_keys($this->actionLabels()), 0),
            'last_form_id' => $options['last_form_id'],
            'has_more' => false,
            'samples' => [],
            'skipped' => [],
            'warnings' => [],
            'errors' => [],
            'zero_linked_candidates' => 0,
        ];

        // Informational only: how many extra forms the include_zero_linked flag would add.
        if (!$options['include_zero_linked'] && !$options['form_id']) {
            $report['zero_linked_candidates'] = $this->countZeroLinkedForms($options);
        }

        $lastFormId = $options['last_form_id'];
        $formBatch = max(1, $options['form_batch']);
        $scanLimit = max(0, $options['limit']);
        $appliedFields = 0;

        while (true) {
            if ($scanLimit > 0 && $report['forms_scanned'] >= $scanLimit) {
                $report['has_more'] = true;
                break;
            }

            $take = $formBatch;
            if ($scanLimit > 0) {
                $take = min($take, $scanLimit - $report['forms_scanned']);
            }

            $formIds = $this->fetchTargetFormIds($options, $lastFormId, $take);
            if (empty($formIds)) {
                break;
            }

            $report['forms_scanned'] += count($formIds);
            $lastFormId = (int) end($formIds);
            $report['last_form_id'] = $lastFormId;

            $fields = $this->fetchReasonOfChangeFields($formIds);
            $report['fields_scanned'] += count($fields);
            if (empty($fields)) {
                if (count($formIds) < $take) {
                    break;
                }
                continue;
            }

            $optionsByField = $this->fetchFieldOptions(array_keys($fields));
            $optionIds = [];
            foreach ($optionsByField as $rows) {
                foreach ($rows as $row) {
                    $optionIds[] = (int) $row->fvf_main_field_option_id;
                }
            }
            $relQuestionsByOption = $this->fetchRelationalQuestions($optionIds);
            $checkboxOptionsByQuestion = $this->fetchCheckboxAnswerOptions($relQuestionsByOption);

            foreach ($fields as $fieldId => $field) {
                $plan = $this->buildFieldPlan(
                    $field,
                    isset($optionsByField[$fieldId]) ? $optionsByField[$fieldId] : [],
                    $relQuestionsByOption,
                    $checkboxOptionsByQuestion
                );

                foreach ($plan['warnings'] as $warning) {
                    $report['warnings'][] = 'Form ' . $field['form_id'] . ' / field ' . $fieldId . ': ' . $warning;
                }

                if ($plan['skip_reason'] !== null) {
                    $report['fields_skipped']++;
                    if (count($report['skipped']) < 100) {
                        $report['skipped'][] = [
                            'form_id' => $field['form_id'],
                            'field_id' => $fieldId,
                            'reason' => $plan['skip_reason'],
                        ];
                    }
                    continue;
                }

                if (empty($plan['actions'])) {
                    $report['fields_already_compliant']++;
                    continue;
                }

                $report['fields_to_change']++;
                foreach ($plan['actions'] as $action) {
                    if (isset($report['counts'][$action['type']])) {
                        $report['counts'][$action['type']]++;
                    }
                }

                if (count($report['samples']) < max(0, $options['samples'])) {
                    $report['samples'][] = [
                        'form_id' => $field['form_id'],
                        'section_id' => $field['section_id'],
                        'field_id' => $fieldId,
                        'current_options' => $plan['current_options'],
                        'actions' => $this->describeActions($plan['actions']),
                    ];
                }

                if (!$options['dry_run']) {
                    $error = $this->applyPlan($plan);
                    if ($error !== null) {
                        $report['errors'][] = 'Form ' . $field['form_id'] . ' / field ' . $fieldId . ': ' . $error;
                        return $report;
                    }

                    $appliedFields++;
                    if ($appliedFields % 25 === 0) {
                        usleep(20000); // brief pause so the tables are not held under constant write load
                    }
                }
            }

            if (count($formIds) < $take) {
                break;
            }
        }

        return $report;
    }

    // -------------------------------------------------------------------------
    // Reads
    // -------------------------------------------------------------------------

    /**
     * Step 1 - main forms of the module (Linked Form ID is NULL).
     */
    private function fetchTargetFormIds(array $options, $lastFormId, $take)
    {
        $this->db->select('f.fvf_main_form_id');
        $this->db->from('form_via_form_main_forms f');
        $this->db->where('f.deleted_at', self::NOT_DELETED);
        $this->db->where('f.fvf_main_form_id >', (int) $lastFormId);

        if ($options['form_id']) {
            $this->db->where('f.fvf_main_form_id', $options['form_id']);
        } else {
            $this->db->where('f.module_id', $options['module_id']);
            if ($options['include_zero_linked']) {
                $this->db->group_start();
                $this->db->where('f.linked_main_form IS NULL', null, false);
                $this->db->or_where('f.linked_main_form', 0);
                $this->db->group_end();
            } else {
                $this->db->where('f.linked_main_form IS NULL', null, false);
            }
        }

        $this->db->order_by('f.fvf_main_form_id', 'ASC');
        $this->db->limit((int) $take);

        $ids = [];
        foreach ($this->db->get()->result() as $row) {
            $ids[] = (int) $row->fvf_main_form_id;
        }

        return $ids;
    }

    /**
     * Step 2 - the "Reason of Change" Dropdown inside the "Initiation Form" section.
     */
    private function fetchReasonOfChangeFields(array $formIds)
    {
        if (empty($formIds)) {
            return [];
        }

        $this->db->select('fl.fvf_main_field_id, fl.fvf_main_form_id, fl.fvf_section_id, fl.fvf_main_field_type');
        $this->db->from('form_via_form_main_fields fl');
        $this->db->join(
            'form_via_form_main_sections s',
            's.fvf_section_id = fl.fvf_section_id AND s.fvf_main_form_id = fl.fvf_main_form_id'
        );
        $this->db->where_in('fl.fvf_main_form_id', $formIds);
        $this->db->where('s.fvf_section_name', self::SECTION_NAME);
        $this->db->where('s.deleted_at', self::NOT_DELETED);
        $this->db->where('fl.fvf_main_field_name', self::FIELD_NAME);
        $this->db->where('fl.fvf_main_field_type', self::FIELD_TYPE);
        $this->db->where('fl.deleted_at', self::NOT_DELETED);
        $this->db->order_by('fl.fvf_main_field_id', 'ASC');

        $fields = [];
        foreach ($this->db->get()->result() as $row) {
            $fields[(int) $row->fvf_main_field_id] = [
                'field_id' => (int) $row->fvf_main_field_id,
                'form_id' => (int) $row->fvf_main_form_id,
                'section_id' => (int) $row->fvf_section_id,
                'field_type' => $row->fvf_main_field_type,
            ];
        }

        return $fields;
    }

    /**
     * Live dropdown options per field, in display (id) order.
     */
    private function fetchFieldOptions(array $fieldIds)
    {
        if (empty($fieldIds)) {
            return [];
        }

        $this->db->select('fvf_main_field_option_id, fvf_main_field_id, fvf_main_field_type, fvf_main_field_option_name');
        $this->db->from('form_via_form_main_field_options');
        $this->db->where_in('fvf_main_field_id', $fieldIds);
        $this->db->where('deleted_at', self::NOT_DELETED);
        $this->db->order_by('fvf_main_field_id', 'ASC');
        $this->db->order_by('fvf_main_field_option_id', 'ASC');

        $grouped = [];
        foreach ($this->db->get()->result() as $row) {
            $grouped[(int) $row->fvf_main_field_id][] = $row;
        }

        return $grouped;
    }

    /**
     * First level relational questions (option_id set, no drill-down parents),
     * keyed by option id and ordered by opt_question_id.
     */
    private function fetchRelationalQuestions(array $optionIds)
    {
        if (empty($optionIds)) {
            return [];
        }

        $grouped = [];
        foreach (array_chunk($optionIds, 1000) as $chunk) {
            $this->db->select('opt_question_id, option_id, question_id, opt_question_name, answer_type');
            $this->db->from('form_via_form_main_fields_opt_questions');
            $this->db->where_in('option_id', $chunk);
            $this->db->where('rel_option_id IS NULL', null, false);
            $this->db->where('rel_opt_question_id IS NULL', null, false);
            $this->db->where('deleted_at', self::NOT_DELETED);
            $this->db->order_by('opt_question_id', 'ASC');

            foreach ($this->db->get()->result() as $row) {
                $grouped[(int) $row->option_id][] = $row;
            }
        }

        return $grouped;
    }

    /**
     * Answer options of every Checkbox relational question found, in display (id) order.
     */
    private function fetchCheckboxAnswerOptions(array $relQuestionsByOption)
    {
        $questionIds = [];
        foreach ($relQuestionsByOption as $questions) {
            foreach ($questions as $question) {
                if ($question->answer_type === self::IPPT_ANSWER_TYPE) {
                    $questionIds[] = (int) $question->opt_question_id;
                }
            }
        }

        if (empty($questionIds)) {
            return [];
        }

        $grouped = [];
        foreach (array_chunk($questionIds, 1000) as $chunk) {
            $this->db->select('ans_opt_question_id, opt_question_id, ans_opt_question_name');
            $this->db->from('form_via_form_main_fields_opt_question_options');
            $this->db->where_in('opt_question_id', $chunk);
            $this->db->where('answer_type', self::IPPT_ANSWER_TYPE);
            $this->db->where('deleted_at', self::NOT_DELETED);
            $this->db->order_by('ans_opt_question_id', 'ASC');

            foreach ($this->db->get()->result() as $row) {
                $grouped[(int) $row->opt_question_id][] = $row;
            }
        }

        return $grouped;
    }

    // -------------------------------------------------------------------------
    // Planning
    // -------------------------------------------------------------------------

    /**
     * Builds the ordered action list that brings one field to the target state.
     *
     * Option rows are addressed by "slot" (0..7 of TARGET_OPTIONS). A slot either
     * maps to an existing option row or to a row created by this plan, which is why
     * every action carries a symbolic option reference resolved at apply time.
     */
    private function buildFieldPlan(array $field, array $existingOptions, array $relQuestionsByOption, array $checkboxOptionsByQuestion)
    {
        $plan = [
            'field_id' => $field['field_id'],
            'form_id' => $field['form_id'],
            'field_type' => $field['field_type'],
            'actions' => [],
            'warnings' => [],
            'skip_reason' => null,
            'current_options' => [],
        ];

        foreach ($existingOptions as $option) {
            $plan['current_options'][] = (string) $option->fvf_main_field_option_name;
        }

        $targets = self::TARGET_OPTIONS;

        if (count($existingOptions) > count($targets)) {
            $plan['skip_reason'] = 'has ' . count($existingOptions) . ' live options, more than the ' . count($targets) . ' target options - needs a manual review';
            return $plan;
        }

        // Step 2 - rename the option rows that exist, append the rest.
        $slotRef = [];
        foreach ($targets as $slot => $targetName) {
            if (isset($existingOptions[$slot])) {
                $option = $existingOptions[$slot];
                $slotRef[$slot] = ['existing', (int) $option->fvf_main_field_option_id];

                if (trim((string) $option->fvf_main_field_option_name) !== $targetName) {
                    $plan['actions'][] = [
                        'type' => 'rename_option',
                        'option_id' => (int) $option->fvf_main_field_option_id,
                        'from' => (string) $option->fvf_main_field_option_name,
                        'to' => $targetName,
                    ];
                }
            } else {
                $slotRef[$slot] = ['slot', $slot];
                $plan['actions'][] = [
                    'type' => 'insert_option',
                    'slot' => $slot,
                    'field_id' => $field['field_id'],
                    'field_type' => $field['field_type'],
                    'to' => $targetName,
                ];
            }
        }

        // The one Checkbox relational question on this field is the legacy IPPT list.
        $checkboxQuestion = null;
        foreach ($existingOptions as $option) {
            $optionId = (int) $option->fvf_main_field_option_id;
            if (empty($relQuestionsByOption[$optionId])) {
                continue;
            }
            foreach ($relQuestionsByOption[$optionId] as $question) {
                if ($question->answer_type !== self::IPPT_ANSWER_TYPE) {
                    continue;
                }
                if ($checkboxQuestion === null) {
                    $checkboxQuestion = $question;
                } else {
                    $plan['warnings'][] = 'extra Checkbox relational question "' . $question->opt_question_name
                        . '" (id ' . $question->opt_question_id . ') left untouched';
                }
            }
        }

        // Step 4 - "Select type of IPPT" must hang off the last option.
        $this->planIpptQuestion($plan, $slotRef, $checkboxQuestion, $checkboxOptionsByQuestion, $field);

        // Step 3 - every option needs exactly one "Remark" Textbox.
        $this->planRemarkQuestions($plan, $slotRef, $relQuestionsByOption, $checkboxQuestion, $field);

        return $plan;
    }

    /**
     * Re-points / renames the legacy checkbox, or creates it, and syncs its 12 options.
     */
    private function planIpptQuestion(array &$plan, array $slotRef, $checkboxQuestion, array $checkboxOptionsByQuestion, array $field)
    {
        $ipptSlotRef = $slotRef[self::IPPT_SLOT];

        if ($checkboxQuestion === null) {
            $plan['actions'][] = [
                'type' => 'insert_rel_question',
                'option_ref' => $ipptSlotRef,
                'field_id' => $field['field_id'],
                'name' => self::IPPT_QUESTION_NAME,
                'answer_type' => self::IPPT_ANSWER_TYPE,
                'ref_key' => 'ippt',
            ];
            foreach (self::IPPT_OPTIONS as $name) {
                $plan['actions'][] = [
                    'type' => 'insert_rel_option',
                    'question_ref' => ['ref', 'ippt'],
                    'answer_type' => self::IPPT_ANSWER_TYPE,
                    'to' => $name,
                ];
            }

            return;
        }

        $questionId = (int) $checkboxQuestion->opt_question_id;
        $questionRef = ['existing', $questionId];

        // The 4M option moved to another row, so the checkbox has to follow it.
        if ($ipptSlotRef[0] !== 'existing' || $ipptSlotRef[1] !== (int) $checkboxQuestion->option_id) {
            $plan['actions'][] = [
                'type' => 'move_rel_question',
                'opt_question_id' => $questionId,
                'from_option_id' => (int) $checkboxQuestion->option_id,
                'option_ref' => $ipptSlotRef,
                'name' => $checkboxQuestion->opt_question_name,
            ];
        }

        if (trim((string) $checkboxQuestion->opt_question_name) !== self::IPPT_QUESTION_NAME) {
            $plan['actions'][] = [
                'type' => 'rename_rel_question',
                'opt_question_id' => $questionId,
                'from' => (string) $checkboxQuestion->opt_question_name,
                'to' => self::IPPT_QUESTION_NAME,
                'from_type' => (string) $checkboxQuestion->answer_type,
                'to_type' => self::IPPT_ANSWER_TYPE,
            ];
        }

        $existingAnswers = isset($checkboxOptionsByQuestion[$questionId]) ? $checkboxOptionsByQuestion[$questionId] : [];
        foreach (self::IPPT_OPTIONS as $index => $name) {
            if (isset($existingAnswers[$index])) {
                if (trim((string) $existingAnswers[$index]->ans_opt_question_name) !== $name) {
                    $plan['actions'][] = [
                        'type' => 'rename_rel_option',
                        'ans_opt_question_id' => (int) $existingAnswers[$index]->ans_opt_question_id,
                        'from' => (string) $existingAnswers[$index]->ans_opt_question_name,
                        'to' => $name,
                    ];
                }
            } else {
                $plan['actions'][] = [
                    'type' => 'insert_rel_option',
                    'question_ref' => $questionRef,
                    'answer_type' => self::IPPT_ANSWER_TYPE,
                    'to' => $name,
                ];
            }
        }

        for ($index = count(self::IPPT_OPTIONS); $index < count($existingAnswers); $index++) {
            $plan['actions'][] = [
                'type' => 'delete_rel_option',
                'ans_opt_question_id' => (int) $existingAnswers[$index]->ans_opt_question_id,
                'from' => (string) $existingAnswers[$index]->ans_opt_question_name,
            ];
        }
    }

    /**
     * Renames the first non-Checkbox relational question of every option to
     * "Remark" / Textbox, and creates one where the option has none.
     */
    private function planRemarkQuestions(array &$plan, array $slotRef, array $relQuestionsByOption, $checkboxQuestion, array $field)
    {
        $checkboxQuestionId = $checkboxQuestion ? (int) $checkboxQuestion->opt_question_id : 0;

        foreach ($slotRef as $slot => $ref) {
            $candidates = [];
            if ($ref[0] === 'existing' && !empty($relQuestionsByOption[$ref[1]])) {
                foreach ($relQuestionsByOption[$ref[1]] as $question) {
                    if ((int) $question->opt_question_id === $checkboxQuestionId) {
                        continue;
                    }
                    if ($question->answer_type === self::IPPT_ANSWER_TYPE) {
                        continue; // an unrelated checkbox, already reported as a warning
                    }
                    $candidates[] = $question;
                }
            }

            if (empty($candidates)) {
                $plan['actions'][] = [
                    'type' => 'insert_rel_question',
                    'option_ref' => $ref,
                    'field_id' => $field['field_id'],
                    'name' => self::REMARK_QUESTION_NAME,
                    'answer_type' => self::REMARK_ANSWER_TYPE,
                    'ref_key' => 'remark_' . $slot,
                ];
                continue;
            }

            $question = array_shift($candidates);
            $currentName = trim((string) $question->opt_question_name);
            $currentType = (string) $question->answer_type;

            if ($currentName !== self::REMARK_QUESTION_NAME || $currentType !== self::REMARK_ANSWER_TYPE) {
                $plan['actions'][] = [
                    'type' => 'rename_rel_question',
                    'opt_question_id' => (int) $question->opt_question_id,
                    'from' => $currentName,
                    'to' => self::REMARK_QUESTION_NAME,
                    'from_type' => $currentType,
                    'to_type' => self::REMARK_ANSWER_TYPE,
                ];
            }

            // A Textbox must not keep the answer options of its previous type.
            if ($currentType !== self::REMARK_ANSWER_TYPE) {
                $plan['actions'][] = [
                    'type' => 'purge_rel_options',
                    'opt_question_id' => (int) $question->opt_question_id,
                    'from_type' => $currentType,
                ];
            }

            foreach ($candidates as $extra) {
                $plan['warnings'][] = 'option "' . self::TARGET_OPTIONS[$slot] . '" also has relational question "'
                    . $extra->opt_question_name . '" (id ' . $extra->opt_question_id . ') - left untouched';
            }
        }
    }

    // -------------------------------------------------------------------------
    // Writes
    // -------------------------------------------------------------------------

    /**
     * Applies one field's actions in a single transaction.
     * Returns an error string on failure, null on success.
     */
    private function applyPlan(array $plan)
    {
        $now = defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s');

        $slotOptionIds = [];   // slot => newly created option id
        $refQuestionIds = [];  // ref_key => newly created opt_question_id

        $this->db->trans_begin();
        try {
            foreach ($plan['actions'] as $action) {
                switch ($action['type']) {
                    case 'rename_option':
                        $this->db->where('fvf_main_field_option_id', $action['option_id']);
                        $this->db->where('deleted_at', self::NOT_DELETED);
                        $this->db->update('form_via_form_main_field_options', [
                            'fvf_main_field_option_name' => $action['to'],
                            'updated_at' => $now,
                        ]);
                        break;

                    case 'insert_option':
                        $this->db->insert('form_via_form_main_field_options', [
                            'fvf_main_field_id' => (int) $action['field_id'],
                            'fvf_main_field_type' => $action['field_type'],
                            'fvf_main_field_option_name' => $action['to'],
                            'fvf_main_field_option_value' => null,
                            'report_usersids' => '',
                            'is_notok_flag' => 0,
                            'is_option_remark_required' => 0,
                            'is_option_attachment_required' => 0,
                            'enable_color_code_flag' => 0,
                            'is_color_flag' => '#ffffff',
                            'next_section_id' => 0,
                            'created_at' => $now,
                            'updated_at' => self::NOT_DELETED,
                            'deleted_at' => self::NOT_DELETED,
                        ]);
                        $slotOptionIds[$action['slot']] = (int) $this->db->insert_id();
                        break;

                    case 'insert_rel_question':
                        $optionId = $this->resolveOptionId($action['option_ref'], $slotOptionIds);
                        if (!$optionId) {
                            throw new Exception('Could not resolve the option row for relational question "' . $action['name'] . '"');
                        }
                        $this->db->insert('form_via_form_main_fields_opt_questions', [
                            'option_id' => $optionId,
                            'rel_opt_question_id' => null,
                            'rel_option_id' => null,
                            'question_id' => (int) $action['field_id'],
                            'opt_question_name' => $action['name'],
                            'opt_question_status' => 0,
                            'answer_type' => $action['answer_type'],
                            'scoring_min_range' => 0,
                            'scoring_max_range' => 0,
                            'scoring_step_range' => 0,
                            'image_attachment_mandatory' => 0,
                            'remark_label' => '',
                            'past_days' => 0,
                            'future_days' => 0,
                            'created_at' => $now,
                            'updated_at' => self::NOT_DELETED,
                            'deleted_at' => self::NOT_DELETED,
                        ]);
                        $refQuestionIds[$action['ref_key']] = (int) $this->db->insert_id();
                        break;

                    case 'move_rel_question':
                        $optionId = $this->resolveOptionId($action['option_ref'], $slotOptionIds);
                        if (!$optionId) {
                            throw new Exception('Could not resolve the option row for relational question id ' . $action['opt_question_id']);
                        }
                        $this->db->where('opt_question_id', $action['opt_question_id']);
                        $this->db->update('form_via_form_main_fields_opt_questions', [
                            'option_id' => $optionId,
                            'updated_at' => $now,
                        ]);
                        break;

                    case 'rename_rel_question':
                        $this->db->where('opt_question_id', $action['opt_question_id']);
                        $this->db->update('form_via_form_main_fields_opt_questions', [
                            'opt_question_name' => $action['to'],
                            'answer_type' => $action['to_type'],
                            'updated_at' => $now,
                        ]);
                        break;

                    case 'purge_rel_options':
                        $this->db->where('opt_question_id', $action['opt_question_id']);
                        $this->db->where('deleted_at', self::NOT_DELETED);
                        $this->db->update('form_via_form_main_fields_opt_question_options', [
                            'deleted_at' => $now,
                        ]);
                        break;

                    case 'insert_rel_option':
                        $questionId = $this->resolveQuestionId($action['question_ref'], $refQuestionIds);
                        if (!$questionId) {
                            throw new Exception('Could not resolve the relational question for option "' . $action['to'] . '"');
                        }
                        $this->db->insert('form_via_form_main_fields_opt_question_options', [
                            'opt_question_id' => $questionId,
                            'ans_opt_question_name' => $action['to'],
                            'ans_opt_question_value' => 0,
                            'answer_type' => $action['answer_type'],
                            'is_option_remark_required' => 0,
                            'is_option_remark_mandatory' => 0,
                            'created_at' => $now,
                            'updated_at' => self::NOT_DELETED,
                            'deleted_at' => self::NOT_DELETED,
                        ]);
                        break;

                    case 'rename_rel_option':
                        $this->db->where('ans_opt_question_id', $action['ans_opt_question_id']);
                        $this->db->where('deleted_at', self::NOT_DELETED);
                        $this->db->update('form_via_form_main_fields_opt_question_options', [
                            'ans_opt_question_name' => $action['to'],
                            'updated_at' => $now,
                        ]);
                        break;

                    case 'delete_rel_option':
                        // Same cascade as FormViaFormMainQuestionOptionController::deleteDropdownOption()
                        $this->db->where('rel_option_id', $action['ans_opt_question_id']);
                        $this->db->where('deleted_at', self::NOT_DELETED);
                        $this->db->update('form_via_form_main_fields_opt_questions', ['deleted_at' => $now]);

                        $this->db->where('ans_opt_question_id', $action['ans_opt_question_id']);
                        $this->db->update('form_via_form_main_fields_opt_question_options', ['deleted_at' => $now]);
                        break;
                }
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return 'Transaction failed while updating the Reason of Change configuration.';
            }

            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Reason of Change option bulk update failed: ' . $e->getMessage());
            return $e->getMessage();
        }

        return null;
    }

    private function resolveOptionId(array $ref, array $slotOptionIds)
    {
        if ($ref[0] === 'existing') {
            return (int) $ref[1];
        }

        return isset($slotOptionIds[$ref[1]]) ? (int) $slotOptionIds[$ref[1]] : 0;
    }

    private function resolveQuestionId(array $ref, array $refQuestionIds)
    {
        if ($ref[0] === 'existing') {
            return (int) $ref[1];
        }

        return isset($refQuestionIds[$ref[1]]) ? (int) $refQuestionIds[$ref[1]] : 0;
    }

    /**
     * Informational count of main forms that use linked_main_form = 0 instead of NULL.
     */
    private function countZeroLinkedForms(array $options)
    {
        $this->db->select('COUNT(fvf_main_form_id) as total');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('module_id', $options['module_id']);
        $this->db->where('deleted_at', self::NOT_DELETED);
        $this->db->where('linked_main_form', 0);
        $row = $this->db->get()->row();

        return $row ? (int) $row->total : 0;
    }

    // -------------------------------------------------------------------------
    // Output
    // -------------------------------------------------------------------------

    private function actionLabels()
    {
        return [
            'rename_option' => 'Dropdown options renamed',
            'insert_option' => 'Dropdown options added',
            'rename_rel_question' => 'Relational questions renamed / retyped',
            'insert_rel_question' => 'Relational questions created',
            'move_rel_question' => 'Relational questions re-pointed to another option',
            'purge_rel_options' => 'Stale answer option sets cleared',
            'rename_rel_option' => 'Checkbox options renamed',
            'insert_rel_option' => 'Checkbox options added',
            'delete_rel_option' => 'Checkbox options removed',
        ];
    }

    private function describeActions(array $actions)
    {
        $lines = [];
        foreach ($actions as $action) {
            switch ($action['type']) {
                case 'rename_option':
                    $lines[] = 'Option: "' . $action['from'] . '" -> "' . $action['to'] . '"';
                    break;
                case 'insert_option':
                    $lines[] = 'Option: + "' . $action['to'] . '"';
                    break;
                case 'insert_rel_question':
                    $lines[] = 'Relational question: + "' . $action['name'] . '" (' . $action['answer_type'] . ')';
                    break;
                case 'move_rel_question':
                    $lines[] = 'Relational question "' . $action['name'] . '" moved off option '
                        . $action['from_option_id'] . ' onto "' . self::TARGET_OPTIONS[self::IPPT_SLOT] . '"';
                    break;
                case 'rename_rel_question':
                    $label = 'Relational question: "' . $action['from'] . '" -> "' . $action['to'] . '"';
                    if ($action['from_type'] !== $action['to_type']) {
                        $label .= ' (' . $action['from_type'] . ' -> ' . $action['to_type'] . ')';
                    }
                    $lines[] = $label;
                    break;
                case 'purge_rel_options':
                    $lines[] = 'Cleared leftover ' . $action['from_type'] . ' answer options of question ' . $action['opt_question_id'];
                    break;
                case 'rename_rel_option':
                    $lines[] = 'Checkbox option: "' . $action['from'] . '" -> "' . $action['to'] . '"';
                    break;
                case 'insert_rel_option':
                    $lines[] = 'Checkbox option: + "' . $action['to'] . '"';
                    break;
                case 'delete_rel_option':
                    $lines[] = 'Checkbox option removed: "' . $action['from'] . '"';
                    break;
            }
        }

        return $lines;
    }

    private function buildUrl(array $options, array $overrides = [])
    {
        return current_url() . '?' . http_build_query(array_filter(array_merge([
            'module_id' => $options['module_id'],
            'form_id' => $options['form_id'],
            'include_zero_linked' => $options['include_zero_linked'] ? 1 : null,
            'last_form_id' => $options['last_form_id'],
            'limit' => $options['limit'],
            'form_batch' => $options['form_batch'],
            'samples' => $options['samples'],
        ], $overrides)));
    }

    private function renderConfirmationPrompt(array $options)
    {
        $preview = $options;
        $preview['dry_run'] = true;
        $report = $this->runBulkUpdate($preview);

        $confirmUrl = $this->buildUrl($options, ['execute' => 1, 'confirm' => 'YES']);

        header('Content-Type: text/html; charset=utf-8');
        echo '<h2>Reason of Change bulk update - CONFIRMATION REQUIRED</h2>';
        echo '<p>The run below will <b>modify the database</b> for <b>' . (int) $report['fields_to_change'] . '</b> field(s):</p>';
        echo '<ul>';
        foreach ($this->actionLabels() as $key => $label) {
            if (!empty($report['counts'][$key])) {
                echo '<li>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . ': <b>' . (int) $report['counts'][$key] . '</b></li>';
            }
        }
        echo '</ul>';

        if (!empty($report['skipped'])) {
            echo '<p style="color:#a60">' . count($report['skipped']) . ' field(s) will be skipped and need a manual review.</p>';
        }

        echo '<p><a href="' . htmlspecialchars($confirmUrl, ENT_QUOTES, 'UTF-8') . '" '
            . 'style="display:inline-block;padding:10px 18px;background:#c0392b;color:#fff;text-decoration:none;border-radius:4px;">'
            . 'Yes, apply these changes</a></p>';
        echo '<p style="color:#555">Nothing has been written yet. Remove <code>execute=1</code> to go back to dry run.</p>';
    }

    private function renderReport(array $report, array $options)
    {
        header('Content-Type: text/html; charset=utf-8');

        echo '<h2>Reason of Change bulk update - ' . htmlspecialchars($report['mode'], ENT_QUOTES, 'UTF-8') . '</h2>';

        if ($report['mode'] === 'DRY RUN') {
            echo '<p style="padding:8px;background:#eef;border-left:4px solid #33c;">'
                . '<b>DRY RUN</b> - no rows were changed. Add <code>&execute=1</code> to continue to the confirmation step.</p>';
        } else {
            echo '<p style="padding:8px;background:#efe;border-left:4px solid #3a3;">'
                . '<b>EXECUTED</b> - each field was committed in its own transaction.</p>';
        }

        echo '<h3>Summary</h3><table border="1" cellpadding="6" cellspacing="0">';
        $summary = [
            'Main forms scanned' => $report['forms_scanned'],
            '"' . self::FIELD_NAME . '" fields found' => $report['fields_scanned'],
            'Fields changed' => $report['fields_to_change'],
            'Fields already matching the target' => $report['fields_already_compliant'],
            'Fields skipped (manual review)' => $report['fields_skipped'],
        ];
        foreach ($this->actionLabels() as $key => $label) {
            $summary[$label] = isset($report['counts'][$key]) ? $report['counts'][$key] : 0;
        }
        $summary['Last form id processed'] = $report['last_form_id'];

        foreach ($summary as $label => $value) {
            echo '<tr><td>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td><td><b>' . (int) $value . '</b></td></tr>';
        }
        echo '</table>';

        echo '<h3>Target structure</h3><table border="1" cellpadding="6" cellspacing="0">';
        echo '<tr><th>#</th><th>Reason of Change option</th><th>Relational question(s)</th></tr>';
        foreach (self::TARGET_OPTIONS as $slot => $name) {
            $relational = self::REMARK_QUESTION_NAME . ' (' . self::REMARK_ANSWER_TYPE . ')';
            if ($slot === self::IPPT_SLOT) {
                $relational .= '<br>' . self::IPPT_QUESTION_NAME . ' (' . self::IPPT_ANSWER_TYPE
                    . ', ' . count(self::IPPT_OPTIONS) . ' options)';
            }
            echo '<tr><td>' . ($slot + 1) . '</td><td>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</td><td>' . $relational . '</td></tr>';
        }
        echo '</table>';

        if (!empty($report['errors'])) {
            echo '<h3 style="color:#c00">Errors (run stopped)</h3><pre>'
                . htmlspecialchars(implode("\n", $report['errors']), ENT_QUOTES, 'UTF-8') . '</pre>';
        }

        if (!empty($report['skipped'])) {
            echo '<h3 style="color:#a60">Skipped fields</h3><table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th>Form ID</th><th>Field ID</th><th>Reason</th></tr>';
            foreach ($report['skipped'] as $skipped) {
                echo '<tr><td>' . (int) $skipped['form_id'] . '</td><td>' . (int) $skipped['field_id'] . '</td><td>'
                    . htmlspecialchars($skipped['reason'], ENT_QUOTES, 'UTF-8') . '</td></tr>';
            }
            echo '</table>';
        }

        if (!empty($report['warnings'])) {
            echo '<h3 style="color:#a60">Warnings</h3><pre>'
                . htmlspecialchars(implode("\n", array_slice($report['warnings'], 0, 200)), ENT_QUOTES, 'UTF-8') . '</pre>';
        }

        if (!$options['include_zero_linked'] && $report['zero_linked_candidates'] > 0) {
            echo '<p style="padding:8px;background:#ffd;border-left:4px solid #cc0;">'
                . 'Note: <b>' . (int) $report['zero_linked_candidates'] . '</b> form(s) in this module store '
                . '<code>linked_main_form = 0</code> instead of NULL and are <b>not</b> included. '
                . 'Add <code>&include_zero_linked=1</code> if those should also be updated.</p>';
        }

        if (!empty($report['samples'])) {
            echo '<h3>Sample of affected fields (first ' . count($report['samples']) . ')</h3>';
            echo '<table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th>Form ID</th><th>Section ID</th><th>Field ID</th><th>Options before</th><th>Planned changes</th></tr>';
            foreach ($report['samples'] as $sample) {
                echo '<tr>'
                    . '<td>' . (int) $sample['form_id'] . '</td>'
                    . '<td>' . (int) $sample['section_id'] . '</td>'
                    . '<td>' . (int) $sample['field_id'] . '</td>'
                    . '<td>' . htmlspecialchars(implode(' | ', $sample['current_options']), ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td>' . htmlspecialchars(implode("\n", $sample['actions']), ENT_QUOTES, 'UTF-8') . '</td>'
                    . '</tr>';
            }
            echo '</table>';
        }

        if (!empty($report['has_more'])) {
            $nextUrl = $this->buildUrl($options, [
                'execute' => $report['mode'] === 'EXECUTE' ? 1 : null,
                'confirm' => $report['mode'] === 'EXECUTE' ? 'YES' : null,
                'form_id' => null,
                'last_form_id' => $report['last_form_id'],
            ]);
            echo '<h3>More forms remain</h3>';
            echo '<p>Continue from form id ' . (int) $report['last_form_id'] . ': '
                . '<a href="' . htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') . '">run next batch</a></p>';
        }
    }
}
