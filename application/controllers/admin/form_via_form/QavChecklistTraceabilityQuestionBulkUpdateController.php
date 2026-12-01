<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require_once APPPATH . 'controllers/admin/form_via_form/FormViaFormMainQuestionController.php';

/**
 * @author: mitesh
 * @date: 26-08-2026
 * @description: One-time bulk insert of the 3 new QAV Checklist traceability Dropdown
 *               questions onto existing PQCS forms (module_department = 2).
 *
 * Source of truth is FormViaFormMainQuestionController::processExcel()
 * -> getQAVChecklistQuestion() last 3 items, with the same flags and
 * OK / NG / OK - OPFI options used when a new Excel is uploaded.
 *
 *   1. Is the final product traceable upto raw material/BOP?
 *   2. Is the BOP traceable to the supplier's date of manufacturing and dispatch?
 *   3. Are traceability records maintained?
 *
 * A form is skipped when the QAV Checklist section already has that question
 * name. Missing questions are appended; existing ones are left untouched.
 * Forms without a QAV Checklist section are skipped (the section is not created).
 *
 * Question and option rows are written through insertQuestion() and
 * insertQuestionAnswer(), so the payload stays identical to processExcel().
 *
 * Runs in DRY RUN mode by default. Nothing is written until execute=1 + confirm=YES.
 *
 * Route: admin/formviaform/qav-checklist/bulk-add-traceability-questions
 */
//@mitesh@26082026#QavChecklistTraceabilityQuestionBulkUpdate
class QavChecklistTraceabilityQuestionBulkUpdateController extends FormViaFormMainQuestionController
{
    const NOT_DELETED = '0000-00-00 00:00:00';
    const SECTION_NAME = 'QAV Checklist';
    const FIELD_TYPE = 'Dropdown';
    const MODULE_DEPARTMENT = 2;

    const QUESTION_NAMES = [
        'Is the final product traceable upto raw material/BOP?',
        "Is the BOP traceable to the supplier's date of manufacturing and dispatch?",
        'Are traceability records maintained?',
    ];

    public function __construct()
    {
        if (is_cli()) {
            CI_Controller::__construct();
            $this->load->model('FormViaFormMainModel');
            $this->load->model('LocationModel');
            $this->load->model('MaterialModel');
            $this->load->model('ImageUpload');
            $this->user_id = 0;
            $this->company_id = 0;
            $this->module_id = 0;
            $this->plant_id = 0;
            $this->module_name = '';
            $this->selected_theme = 1;
            $this->department = '';
            $this->group_id = 0;
            return;
        }

        parent::__construct();
    }

    /**
     * Entry point.
     *
     * Query params:
     *   execute=1              switch from DRY RUN to EXECUTE (shows confirmation prompt)
     *   confirm=YES            required with execute=1 to actually write
     *   form_id=<id>           restrict to a single form (best for the first test)
     *   module_id=<id>         restrict to a single module
     *   last_form_id=<id>      resume point (process forms with id greater than this)
     *   limit=<n>              max forms to scan in this run (0 = all)
     *   form_batch=<n>         forms per scan query (default 100)
     *   samples=<n>            forms shown in the report (default 25)
     */
    public function bulkAddQuestions()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        if (is_cli()) {
            foreach ((array) ($_SERVER['argv'] ?? []) as $arg) {
                if (strpos($arg, '=') === false) {
                    continue;
                }
                list($key, $value) = explode('=', $arg, 2);
                if ($key !== '' && $this->input->get($key) === null) {
                    $_GET[$key] = $value;
                }
            }
        }

        $execute = (int) $this->input->get('execute') === 1;
        $confirmed = $execute && $this->input->get('confirm') === 'YES';

        $options = [
            'form_id' => (int) $this->input->get('form_id'),
            'module_id' => (int) $this->input->get('module_id'),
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

    /**
     * Scans PQCS forms that have a QAV Checklist section and inserts any of the
     * 3 traceability questions that are not already present.
     */
    private function runBulkUpdate(array $options)
    {
        $report = [
            'mode' => $options['dry_run'] ? 'DRY RUN' : 'EXECUTE',
            'forms_scanned' => 0,
            'forms_with_section' => 0,
            'forms_already_complete' => 0,
            'forms_to_update' => 0,
            'forms_skipped_no_section' => 0,
            'questions_to_insert' => 0,
            'questions_inserted' => 0,
            'options_inserted' => 0,
            'questions_skipped_exists' => 0,
            'last_form_id' => $options['last_form_id'],
            'has_more' => false,
            'samples' => [],
            'errors' => [],
        ];

        $lastFormId = $options['last_form_id'];
        $formBatch = max(1, $options['form_batch']);
        $scanLimit = max(0, $options['limit']);

        while (true) {
            if ($scanLimit > 0 && $report['forms_scanned'] >= $scanLimit) {
                $report['has_more'] = true;
                break;
            }

            $take = $formBatch;
            if ($scanLimit > 0) {
                $take = min($take, $scanLimit - $report['forms_scanned']);
            }

            $forms = $this->fetchTargetForms($options, $lastFormId, $take);
            if (empty($forms)) {
                break;
            }

            $report['forms_scanned'] += count($forms);
            $lastFormId = (int) end($forms)['form_id'];
            $report['last_form_id'] = $lastFormId;

            $existingBySection = $this->fetchExistingQuestionNames(array_column($forms, 'section_id'));

            foreach ($forms as $form) {
                $report['forms_with_section']++;
                $plan = $this->buildFormPlan($form, $existingBySection[(int) $form['section_id']] ?? []);

                $report['questions_skipped_exists'] += count($plan['existing']);
                $report['questions_to_insert'] += count($plan['missing']);

                if (empty($plan['missing'])) {
                    $report['forms_already_complete']++;
                    continue;
                }

                $report['forms_to_update']++;

                if (count($report['samples']) < max(1, $options['samples'])) {
                    $report['samples'][] = [
                        'form_id' => $form['form_id'],
                        'section_id' => $form['section_id'],
                        'already_present' => $plan['existing'],
                        'will_insert' => $plan['missing'],
                    ];
                }

                if ($options['dry_run']) {
                    continue;
                }

                $error = $this->applyFormPlan($form, $plan['missing']);
                if ($error) {
                    $report['errors'][] = $error;
                    return $report;
                }

                $report['questions_inserted'] += count($plan['missing']);
                $report['options_inserted'] += count($plan['missing']) * count($this->dropdownOptions());
            }

            if (count($forms) < $take) {
                break;
            }
        }

        return $report;
    }

    /**
     * PQCS forms (module_department = 2, deleted_at = 0) that already have a
     * QAV Checklist section. Forms without that section are not created here.
     */
    private function fetchTargetForms(array $options, $lastFormId, $take)
    {
        if ($options['form_id']) {
            if ($lastFormId >= $options['form_id']) {
                return [];
            }

            $this->db->select('f.fvf_main_form_id, s.fvf_section_id');
            $this->db->from('form_via_form_main_forms f');
            $this->db->join('modules m', 'm.module_id = f.module_id');
            $this->db->join(
                'form_via_form_main_sections s',
                "s.fvf_main_form_id = f.fvf_main_form_id AND s.fvf_section_name = '" . self::SECTION_NAME . "' AND s.deleted_at = '" . self::NOT_DELETED . "'"
            );
            $this->db->where('f.fvf_main_form_id', $options['form_id']);
            $this->db->where('m.module_department', self::MODULE_DEPARTMENT);
            $this->db->where('f.deleted_at', self::NOT_DELETED);
            $row = $this->db->get()->row();

            if (!$row) {
                return [];
            }

            return [[
                'form_id' => (int) $row->fvf_main_form_id,
                'section_id' => (int) $row->fvf_section_id,
            ]];
        }

        $this->db->select('f.fvf_main_form_id, s.fvf_section_id');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('modules m', 'm.module_id = f.module_id');
        $this->db->join(
            'form_via_form_main_sections s',
            "s.fvf_main_form_id = f.fvf_main_form_id AND s.fvf_section_name = '" . self::SECTION_NAME . "' AND s.deleted_at = '" . self::NOT_DELETED . "'"
        );
        $this->db->where('m.module_department', self::MODULE_DEPARTMENT);
        $this->db->where('f.deleted_at', self::NOT_DELETED);
        $this->db->where('f.fvf_main_form_id >', (int) $lastFormId);
        if ($options['module_id']) {
            $this->db->where('f.module_id', $options['module_id']);
        }
        $this->db->order_by('f.fvf_main_form_id', 'ASC');
        $this->db->limit((int) $take);

        $rows = $this->db->get()->result();
        $forms = [];
        foreach ($rows as $row) {
            $forms[] = [
                'form_id' => (int) $row->fvf_main_form_id,
                'section_id' => (int) $row->fvf_section_id,
            ];
        }

        return $forms;
    }

    /**
     * @param array<int> $sectionIds
     * @return array<int,array<int,string>> section_id => list of matching question names
     */
    private function fetchExistingQuestionNames(array $sectionIds)
    {
        $sectionIds = array_values(array_unique(array_filter(array_map('intval', $sectionIds))));
        if (!$sectionIds) {
            return [];
        }

        $this->db->select('fvf_section_id, fvf_main_field_name');
        $this->db->from('form_via_form_main_fields');
        $this->db->where_in('fvf_section_id', $sectionIds);
        $this->db->where_in('fvf_main_field_name', self::QUESTION_NAMES);
        $this->db->where('deleted_at', self::NOT_DELETED);

        $map = [];
        foreach ($this->db->get()->result() as $row) {
            $map[(int) $row->fvf_section_id][] = $row->fvf_main_field_name;
        }

        return $map;
    }

    private function buildFormPlan(array $form, array $existingNames)
    {
        $existingLookup = [];
        foreach ($existingNames as $name) {
            $existingLookup[$name] = true;
        }

        $existing = [];
        $missing = [];
        foreach (self::QUESTION_NAMES as $name) {
            if (isset($existingLookup[$name])) {
                $existing[] = $name;
            } else {
                $missing[] = $name;
            }
        }

        return [
            'form_id' => $form['form_id'],
            'section_id' => $form['section_id'],
            'existing' => $existing,
            'missing' => $missing,
        ];
    }

    /**
     * Inserts the missing questions for one form using the same methods as processExcel().
     */
    private function applyFormPlan(array $form, array $missingNames)
    {
        $this->db->trans_begin();

        try {
            foreach ($missingNames as $questionName) {
                $data = new stdClass();
                $data->fvf_main_form_id = $form['form_id'];
                $data->section_id = $form['section_id'];
                $data->fieldType = self::FIELD_TYPE;
                $data->qvalue = $questionName;
                $data->queSpec1 = '';
                $data->queSpec2 = '';
                $data->queSpec3 = '';
                $data->queSpec4 = '';
                $data->mainFieldInfo1 = '';
                $data->mainFieldInfo2 = '';
                $data->mainFieldInfo3 = '';
                $data->mainFieldInfo4 = '';
                $data->mainFieldInfo5 = '';
                $data->criticalPointMapping = 0;
                $data->is_na = 1;
                $data->fvf_main_field_na_name = 'Not Applicable';
                $data->is_not_audited = 1;
                $data->fvf_main_field_not_audited_name = 'Not Audited';
                $data->is_answer_remark = 1;
                $data->image_attachment = 1;
                $data->show_external_view_flag = 1;
                $data->is_improvement = 0;
                $data->is_number_value = 0;
                $data->is_rnc = 1;
                $data->fvf_main_field_rnc_name = 'Repeated NC';
                $data->is_info_display_view = '';
                $data->is_question_json = $this->getQuestionJson($data);

                $questionId = $this->insertQuestion($data);
                if (!$questionId) {
                    throw new Exception('insertQuestion failed for form ' . $form['form_id'] . ' / ' . $questionName);
                }

                $queAnswer = new stdClass();
                $queAnswer->questionId = $questionId;
                $queAnswer->fieldType = self::FIELD_TYPE;
                $queAnswer->answerOption = $this->dropdownOptions();
                $this->insertQuestionAnswer($queAnswer);
            }

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return 'Transaction failed while inserting QAV Checklist questions for form ' . $form['form_id'] . '.';
            }

            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'QAV Checklist traceability bulk insert failed: ' . $e->getMessage());
            return $e->getMessage();
        }

        return null;
    }

    /**
     * Same option map processExcel() writes for every QAV Checklist Dropdown.
     */
    private function dropdownOptions()
    {
        return [
            'OK' => [
                'question' => [],
                'is_notok_flag' => null,
                'is_option_remark_required' => 0,
                'enable_color_code_flag' => 1,
                'is_color_flag' => '#86B953',
            ],
            'NG' => [
                'question' => [],
                'is_notok_flag' => 1,
                'is_option_remark_required' => 1,
                'enable_color_code_flag' => 1,
                'is_color_flag' => '#ff7d7d',
            ],
            'OK - OPFI' => [
                'question' => [],
                'is_notok_flag' => 1,
                'is_option_remark_required' => 1,
                'enable_color_code_flag' => 1,
                'is_color_flag' => '#fce49c',
            ],
        ];
    }

    private function renderConfirmationPrompt(array $options)
    {
        $preview = $options;
        $preview['dry_run'] = true;
        $report = $this->runBulkUpdate($preview);

        $confirmUrl = current_url() . '?' . http_build_query(array_filter([
            'execute' => 1,
            'confirm' => 'YES',
            'form_id' => $options['form_id'],
            'module_id' => $options['module_id'],
            'last_form_id' => $options['last_form_id'],
            'limit' => $options['limit'],
            'form_batch' => $options['form_batch'],
            'samples' => $options['samples'],
        ]));

        header('Content-Type: text/html; charset=utf-8');
        echo '<h2>QAV Checklist traceability questions - CONFIRMATION REQUIRED</h2>';
        echo '<p>The run below will <b>insert new questions and dropdown options</b>:</p>';
        echo '<ul>';
        echo '<li>Forms to update: <b>' . (int) $report['forms_to_update'] . '</b></li>';
        echo '<li>Questions to insert: <b>' . (int) $report['questions_to_insert'] . '</b></li>';
        echo '<li>Forms already complete: <b>' . (int) $report['forms_already_complete'] . '</b></li>';
        echo '</ul>';
        echo '<p><a href="' . htmlspecialchars($confirmUrl, ENT_QUOTES, 'UTF-8') . '" '
            . 'style="display:inline-block;padding:10px 18px;background:#c0392b;color:#fff;text-decoration:none;border-radius:4px;">'
            . 'Yes, apply these changes</a></p>';
        echo '<p style="color:#555">Nothing has been written yet. Remove <code>execute=1</code> to go back to dry run.</p>';
    }

    private function renderReport(array $report, array $options)
    {
        header('Content-Type: text/html; charset=utf-8');

        echo '<h2>QAV Checklist traceability questions - ' . htmlspecialchars($report['mode'], ENT_QUOTES, 'UTF-8') . '</h2>';

        if ($report['mode'] === 'DRY RUN') {
            echo '<p style="padding:8px;background:#eef;border-left:4px solid #33c;">'
                . '<b>DRY RUN</b> - no rows were changed. Add <code>&execute=1</code> to continue to the confirmation step.</p>';
        } else {
            echo '<p style="padding:8px;background:#efe;border-left:4px solid #3a3;"><b>EXECUTED</b> - questions were inserted per form inside a transaction.</p>';
        }

        echo '<h3>Summary</h3><table border="1" cellpadding="6" cellspacing="0">';
        foreach ([
            'Forms scanned' => $report['forms_scanned'],
            'Forms having QAV Checklist section' => $report['forms_with_section'],
            'Forms already having all 3 questions' => $report['forms_already_complete'],
            'Forms that need questions' => $report['forms_to_update'],
            'Questions already present (skipped)' => $report['questions_skipped_exists'],
            'Questions to insert' => $report['questions_to_insert'],
            'Questions inserted' => $report['questions_inserted'],
            'Dropdown options inserted' => $report['options_inserted'],
            'Last form id processed' => $report['last_form_id'],
        ] as $label => $value) {
            echo '<tr><td>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td><td><b>' . (int) $value . '</b></td></tr>';
        }
        echo '</table>';

        echo '<h3>Questions being added</h3><ol>';
        foreach (self::QUESTION_NAMES as $name) {
            echo '<li>' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ' (Dropdown: OK, NG, OK - OPFI)</li>';
        }
        echo '</ol>';

        if (!empty($report['errors'])) {
            echo '<h3 style="color:#c00">Errors</h3><pre>' . htmlspecialchars(implode("\n", $report['errors']), ENT_QUOTES, 'UTF-8') . '</pre>';
        }

        if (!empty($report['samples'])) {
            echo '<h3>Sample forms</h3><table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th>Form ID</th><th>Section ID</th><th>Already present</th><th>Will insert</th></tr>';
            foreach ($report['samples'] as $sample) {
                echo '<tr>';
                echo '<td>' . (int) $sample['form_id'] . '</td>';
                echo '<td>' . (int) $sample['section_id'] . '</td>';
                echo '<td>' . htmlspecialchars(implode(' | ', $sample['already_present']) ?: '-', ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars(implode(' | ', $sample['will_insert']) ?: '-', ENT_QUOTES, 'UTF-8') . '</td>';
                echo '</tr>';
            }
            echo '</table>';
        }

        if (!empty($report['has_more'])) {
            $nextUrl = current_url() . '?' . http_build_query(array_filter([
                'execute' => $options['dry_run'] ? null : 1,
                'confirm' => $options['dry_run'] ? null : 'YES',
                'form_id' => $options['form_id'],
                'module_id' => $options['module_id'],
                'last_form_id' => $report['last_form_id'],
                'limit' => $options['limit'],
                'form_batch' => $options['form_batch'],
                'samples' => $options['samples'],
            ]));
            echo '<p>More forms remain. Continue from <code>last_form_id=' . (int) $report['last_form_id'] . '</code>: '
                . '<a href="' . htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') . '">next batch</a></p>';
        }
    }
}
