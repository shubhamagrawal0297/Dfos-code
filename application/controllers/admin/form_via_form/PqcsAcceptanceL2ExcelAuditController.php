<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * @author: mitesh
 * @date: 26-08-2026
 * @description: Submit HMCL PQCS Acceptance L2 secondary audits by posting to the
 *               same API the web audit screen uses after login
 *               (api/v3/formviaform/mainform/audit/insert/repeatsection).
 *
 * Existing submit / form / if-block business logic is not changed. This
 * controller only resolves IDs, builds the same payload the web store-audit
 * action builds, and forwards it to that API with the target user's token.
 *
 * DRY RUN by default. Nothing is submitted until execute=1 + confirm=YES.
 *
 * Route: admin/formviaform/pqcs-acceptance-l2/submit-from-excel
 *
 * Query params for the first single-row test:
 *   email, module_id, form_id, linked_mainaudit_id,
 *   section_name, question_name, answer
 *   execute=1              switch from DRY RUN to EXECUTE (shows confirmation)
 *   confirm=YES            required with execute=1 to actually submit
 */
//@mitesh@26082026#PqcsAcceptanceL2ExcelAudit
class PqcsAcceptanceL2ExcelAuditController extends CI_Controller
{
    const NOT_DELETED = '0000-00-00 00:00:00';
    const SUBMIT_API_PATH = 'api/v3/formviaform/mainform/audit/insert/repeatsection';

    public function __construct()
    {
        if (is_cli()) {
            CI_Controller::__construct();
            return;
        }

        parent::__construct();

        if (!isset($this->session->userdata('is_user_logged_in')['USER_ID'])) {
            redirect('login', 'refresh');
            die();
        }
    }

    /**
     * Entry point for the single-row proof, and later for Excel rows.
     */
    public function submitFromExcel()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $this->applyCliQueryParams();

        $execute = (int) $this->input->get('execute') === 1;
        $confirmed = $execute && $this->input->get('confirm') === 'YES';

        $row = [
            'email' => trim((string) $this->input->get('email')),
            'module_id' => (int) $this->input->get('module_id'),
            'form_id' => (int) $this->input->get('form_id'),
            'linked_mainaudit_id' => (int) $this->input->get('linked_mainaudit_id'),
            'section_name' => trim((string) $this->input->get('section_name')),
            'question_name' => trim((string) $this->input->get('question_name')),
            'answer' => trim((string) $this->input->get('answer')),
        ];

        $plan = $this->buildSubmissionPlan($row);

        if ($execute && !$confirmed) {
            $this->renderOutput('CONFIRMATION REQUIRED', $plan, true);
            return;
        }

        if (!$plan['ok']) {
            $this->renderOutput($confirmed ? 'EXECUTE' : 'DRY RUN', $plan, false);
            return;
        }

        if (!$confirmed) {
            $this->renderOutput('DRY RUN', $plan, false);
            return;
        }

        $plan['api_response'] = $this->postToExistingSubmitApi($plan);
        $this->renderOutput('EXECUTE', $plan, false);
    }

    /**
     * Resolves user / form / section / question / option the same way the
     * logged-in audit screen would, without writing anything.
     */
    private function buildSubmissionPlan(array $row)
    {
        $plan = [
            'ok' => false,
            'errors' => [],
            'row' => $row,
            'user' => null,
            'form' => null,
            'main_audit' => null,
            'ifblock' => null,
            'section' => null,
            'question' => null,
            'option' => null,
            'already_audited' => null,
            'post_data' => null,
            'api_url' => $this->submitApiUrl(),
            'api_response' => null,
        ];

        foreach (['email', 'module_id', 'form_id', 'linked_mainaudit_id', 'section_name', 'question_name', 'answer'] as $required) {
            if ($row[$required] === '' || $row[$required] === 0) {
                $plan['errors'][] = 'Missing required value: ' . $required;
            }
        }
        if ($plan['errors']) {
            return $plan;
        }

        $user = $this->db->query(
            "SELECT user_id, email, company_id, user_status, user_modules, Authorization
             FROM users
             WHERE LOWER(email) = ? AND deleted_at = ?
             LIMIT 1",
            [strtolower($row['email']), self::NOT_DELETED]
        )->row();

        if (!$user) {
            $plan['errors'][] = 'User not found for email ' . $row['email'];
            return $plan;
        }
        if ((int) $user->user_status !== 0) {
            $plan['errors'][] = 'User is not active.';
        }
        $userModules = array_filter(array_map('intval', explode(',', (string) $user->user_modules)));
        if (!in_array($row['module_id'], $userModules, true)) {
            $plan['errors'][] = 'User does not have module ' . $row['module_id'];
        }
        $plan['user'] = [
            'user_id' => (int) $user->user_id,
            'email' => $user->email,
            'company_id' => (int) $user->company_id,
            'has_token' => !empty($user->Authorization),
        ];

        $form = $this->db->query(
            "SELECT fvf_main_form_id, fvf_main_form_name, module_id, company_id,
                    is_secondary, is_allow_multiple_audit, is_section_wise_audit, is_section_show
             FROM form_via_form_main_forms
             WHERE fvf_main_form_id = ? AND deleted_at = ?
             LIMIT 1",
            [$row['form_id'], self::NOT_DELETED]
        )->row();

        if (!$form) {
            $plan['errors'][] = 'Form ' . $row['form_id'] . ' not found.';
            return $plan;
        }
        if ((int) $form->module_id !== $row['module_id']) {
            $plan['errors'][] = 'Form module_id ' . $form->module_id . ' does not match requested module ' . $row['module_id'];
        }
        $plan['form'] = [
            'fvf_main_form_id' => (int) $form->fvf_main_form_id,
            'fvf_main_form_name' => $form->fvf_main_form_name,
            'module_id' => (int) $form->module_id,
            'is_secondary' => (int) $form->is_secondary,
            'is_allow_multiple_audit' => (int) $form->is_allow_multiple_audit,
            'is_section_wise_audit' => (int) $form->is_section_wise_audit,
        ];

        $mainAudit = $this->db->query(
            "SELECT fvf_main_audit_id, user_id, fvf_main_form_id, module_id,
                    site_id, plant_id, area_id, line_id, sku_id, resource_id, subresource_id,
                    fvf_schedule_id, form_unique_number, deleted_at
             FROM form_via_form_main_audits
             WHERE fvf_main_audit_id = ?
             LIMIT 1",
            [$row['linked_mainaudit_id']]
        )->row();

        if (!$mainAudit || $mainAudit->deleted_at !== self::NOT_DELETED) {
            $plan['errors'][] = 'Main audit ' . $row['linked_mainaudit_id'] . ' not found.';
            return $plan;
        }
        if ((int) $mainAudit->module_id !== $row['module_id']) {
            $plan['errors'][] = 'Main audit module_id ' . $mainAudit->module_id . ' does not match requested module ' . $row['module_id'];
        }
        $plan['main_audit'] = [
            'fvf_main_audit_id' => (int) $mainAudit->fvf_main_audit_id,
            'fvf_main_form_id' => (int) $mainAudit->fvf_main_form_id,
            'module_id' => (int) $mainAudit->module_id,
            'site_id' => (int) $mainAudit->site_id,
            'plant_id' => (int) $mainAudit->plant_id,
            'area_id' => (int) $mainAudit->area_id,
            'line_id' => (int) $mainAudit->line_id,
            'sku_id' => (int) $mainAudit->sku_id,
            'resource_id' => (int) $mainAudit->resource_id,
            'subresource_id' => (int) $mainAudit->subresource_id,
            'fvf_schedule_id' => (int) $mainAudit->fvf_schedule_id,
            'form_unique_number' => (string) $mainAudit->form_unique_number,
        ];

        // Same authorization the web screen uses in checkIfBlockStatusAuthorization()
        $ifblock = $this->db->query(
            "SELECT id, form_id, audit_id, ifblock_users, is_auditable, is_terminate
             FROM form_via_form_ifblock_status
             WHERE form_id = ? AND audit_id = ? AND is_auditable = 1
             LIMIT 1",
            [$row['form_id'], $row['linked_mainaudit_id']]
        )->row();

        if (!$ifblock) {
            $plan['errors'][] = 'Unauthorized: no auditable if-block for form ' . $row['form_id'] . ' / main audit ' . $row['linked_mainaudit_id'];
        } else {
            $ifblockUsers = array_filter(array_map('trim', explode(',', (string) $ifblock->ifblock_users)));
            if ($ifblockUsers && !in_array((string) $user->user_id, $ifblockUsers, true)) {
                $plan['errors'][] = 'Unauthorized: user ' . $user->user_id . ' is not in ifblock_users.';
            }
            $plan['ifblock'] = [
                'id' => (int) $ifblock->id,
                'ifblock_users' => $ifblock->ifblock_users,
                'is_auditable' => (int) $ifblock->is_auditable,
            ];
        }

        $already = $this->db->query(
            "SELECT fvf_main_audit_id
             FROM form_via_form_main_audits
             WHERE fvf_main_form_id = ?
               AND linked_mainaudit_id = ?
               AND deleted_at = ?
               AND is_draft_save != 1
             LIMIT 1",
            [$row['form_id'], $row['linked_mainaudit_id'], self::NOT_DELETED]
        )->row();
        if ($already && !(int) $form->is_allow_multiple_audit) {
            $plan['already_audited'] = (int) $already->fvf_main_audit_id;
            $plan['errors'][] = 'This form has already been audited. Existing audit id: ' . $already->fvf_main_audit_id;
        }

        $section = $this->db->query(
            "SELECT fvf_section_id, fvf_section_name, is_repeat_section
             FROM form_via_form_main_sections
             WHERE fvf_main_form_id = ? AND fvf_section_name = ? AND deleted_at = ?
             LIMIT 1",
            [$row['form_id'], $row['section_name'], self::NOT_DELETED]
        )->row();
        if (!$section) {
            $plan['errors'][] = 'Section "' . $row['section_name'] . '" not found on form ' . $row['form_id'];
            return $plan;
        }
        $plan['section'] = [
            'fvf_section_id' => (int) $section->fvf_section_id,
            'fvf_section_name' => $section->fvf_section_name,
            'is_repeat_section' => (int) $section->is_repeat_section,
        ];

        $question = $this->db->query(
            "SELECT fvf_main_field_id, fvf_main_field_name, fvf_main_field_type, fvf_section_id
             FROM form_via_form_main_fields
             WHERE fvf_main_form_id = ?
               AND fvf_section_id = ?
               AND fvf_main_field_name = ?
               AND deleted_at = ?
             LIMIT 1",
            [$row['form_id'], $section->fvf_section_id, $row['question_name'], self::NOT_DELETED]
        )->row();
        if (!$question) {
            $plan['errors'][] = 'Question "' . $row['question_name'] . '" not found in section "' . $row['section_name'] . '"';
            return $plan;
        }
        $plan['question'] = [
            'fvf_main_field_id' => (int) $question->fvf_main_field_id,
            'fvf_main_field_name' => $question->fvf_main_field_name,
            'fvf_main_field_type' => $question->fvf_main_field_type,
        ];

        $option = $this->db->query(
            "SELECT fvf_main_field_option_id, fvf_main_field_option_name, fvf_main_field_option_value
             FROM form_via_form_main_field_options
             WHERE fvf_main_field_id = ? AND fvf_main_field_option_name = ? AND deleted_at = ?
             LIMIT 1",
            [$question->fvf_main_field_id, $row['answer'], self::NOT_DELETED]
        )->row();
        if (!$option) {
            $plan['errors'][] = 'Answer "' . $row['answer'] . '" is not a valid option for question "' . $row['question_name'] . '"';
            return $plan;
        }
        $plan['option'] = [
            'fvf_main_field_option_id' => (int) $option->fvf_main_field_option_id,
            'fvf_main_field_option_name' => $option->fvf_main_field_option_name,
            'fvf_main_field_option_value' => (string) $option->fvf_main_field_option_value,
        ];

        if ($plan['errors']) {
            return $plan;
        }

        $token = $this->AuditDashModel->getUserAuthToken($user->user_id);
        if (!$token) {
            $plan['errors'][] = 'Could not resolve Authorization token for user ' . $user->user_id;
            return $plan;
        }

        $plan['post_data'] = $this->buildWebSubmitPayload($user, $form, $mainAudit, $section, $question, $option);
        $plan['token'] = $token;
        $plan['ok'] = true;

        return $plan;
    }

    /**
     * Payload shape matches FormViaFormWebAuditNewController::mainFormAuditStore()
     * for a first-time secondary form submit of this one Radio question.
     */
    private function buildWebSubmitPayload($user, $form, $mainAudit, $section, $question, $option)
    {
        $formAnswerJson = [[
            'fvf_section_id' => (string) $section->fvf_section_id,
            'fvf_section_name' => $section->fvf_section_name,
            'is_repeat_section' => (int) $section->is_repeat_section,
            'question_array' => [[
                [
                    'user_id' => (string) $user->user_id,
                    'fvf_main_field_id' => (string) $question->fvf_main_field_id,
                    'fvf_main_field_name' => $question->fvf_main_field_name,
                    'fvf_main_field_type' => $question->fvf_main_field_type,
                    'question_repeat_id' => '0',
                    'is_question_disabled' => '0',
                    'answer' => $option->fvf_main_field_option_name,
                    'fvf_main_field_option_value' => (string) $option->fvf_main_field_option_value,
                    'fvf_main_ans_id' => '',
                    'voice_recording_file' => '',
                    'is_nc_marked' => 0,
                    'answer_number_value' => '',
                    'answer_attachment' => '',
                    'answer_remark' => '',
                    'is_rnc' => 0,
                    'is_na' => 0,
                    'is_not_audited' => 0,
                    'is_improvement' => 0,
                    'is_nc_hold' => 0,
                    'is_value' => 0,
                    'fvf_main_field_option_id' => (string) $option->fvf_main_field_option_id,
                ],
            ]],
        ]];

        return [
            'user_id' => $user->user_id,
            'module_id' => $form->module_id,
            'fvf_main_form_id' => $form->fvf_main_form_id,
            'auditor_signature_base64' => '',
            'fvf_section_id' => '',
            'fvf_main_audit_id' => '',
            'fvf_schedule_id' => $mainAudit->fvf_schedule_id ?: '',
            'sku_id' => $mainAudit->sku_id ?: 0,
            'site_id' => $mainAudit->site_id ?: 0,
            'plant_id' => $mainAudit->plant_id ?: 0,
            'area_id' => $mainAudit->area_id ?: 0,
            'line_id' => $mainAudit->line_id ?: 0,
            'resource_id' => $mainAudit->resource_id ?: 0,
            'resource_question' => '',
            'form_unique_number' => $mainAudit->form_unique_number ?: '',
            'proxy_date' => '',
            'proxydate_question' => '',
            'sku_question' => '',
            'form_answer_json' => json_encode($formAnswerJson),
            'subresource_id' => $mainAudit->subresource_id ?: '',
            'subresource_question' => '',
            'is_process_termination' => '',
            'alarm_notification_id' => '',
            'alarm_type' => '',
            'nc_id' => '',
            'is_secondary_audit' => '1',
            'linked_mainaudit_id' => $mainAudit->fvf_main_audit_id,
            'is_open_url' => '',
            'is_draft' => '',
            'isAuditEditMode' => '',
            'is_resubmit_icon' => '',
            'botref_schedule_id' => '',
        ];
    }

    /**
     * Forwards the payload to the existing insert/repeatsection API.
     */
    private function postToExistingSubmitApi(array $plan)
    {
        $apiResponse = $this->Sitefunction->callAPI(
            'POST',
            $plan['api_url'],
            $plan['post_data'],
            $plan['token'],
            'return_status'
        );

        if (is_array($apiResponse)) {
            $apiResponse = (object) $apiResponse;
        }

        return $apiResponse;
    }

    private function submitApiUrl()
    {
        return 'https://' . HERO_URL . '/hero_qa/' . self::SUBMIT_API_PATH;
    }

    private function applyCliQueryParams()
    {
        if (!is_cli()) {
            return;
        }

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

    private function renderOutput($mode, array $plan, $showConfirm)
    {
        $isCli = is_cli();
        $lines = [];
        $lines[] = 'PQCS Acceptance L2 excel audit - ' . $mode;
        $lines[] = '';

        if ($mode === 'DRY RUN') {
            $lines[] = 'DRY RUN - nothing was submitted. Add execute=1 to continue to confirmation.';
        } elseif ($mode === 'CONFIRMATION REQUIRED') {
            $lines[] = 'CONFIRMATION REQUIRED - the next step will POST to the existing audit submit API.';
        } elseif ($mode === 'EXECUTE') {
            $lines[] = 'EXECUTE - payload was posted to the existing audit submit API.';
        }

        $lines[] = '';
        $lines[] = 'API: ' . $plan['api_url'];
        $lines[] = 'Ready: ' . ($plan['ok'] ? 'YES' : 'NO');

        if (!empty($plan['errors'])) {
            $lines[] = '';
            $lines[] = 'Errors:';
            foreach ($plan['errors'] as $error) {
                $lines[] = '  - ' . $error;
            }
        }

        foreach ([
            'row' => 'Input row',
            'user' => 'User',
            'form' => 'Form',
            'main_audit' => 'Main audit',
            'ifblock' => 'If-block authorization',
            'section' => 'Section',
            'question' => 'Question',
            'option' => 'Selected option',
        ] as $key => $label) {
            if (empty($plan[$key])) {
                continue;
            }
            $lines[] = '';
            $lines[] = $label . ':';
            $lines[] = json_encode($plan[$key], JSON_UNESCAPED_SLASHES);
        }

        if (!empty($plan['already_audited'])) {
            $lines[] = '';
            $lines[] = 'Already audited id: ' . $plan['already_audited'];
        }

        if (!empty($plan['post_data'])) {
            $preview = $plan['post_data'];
            unset($preview['auditor_signature_base64']);
            $lines[] = '';
            $lines[] = 'Submit payload (same keys as web store-audit):';
            $lines[] = json_encode($preview, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        }

        if (!empty($plan['api_response'])) {
            $lines[] = '';
            $lines[] = 'API response:';
            $lines[] = json_encode($plan['api_response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            if (is_object($plan['api_response']) && isset($plan['api_response']->status) && $plan['api_response']->status === 'success') {
                $auditId = isset($plan['api_response']->Root->fvf_main_audit_id)
                    ? $plan['api_response']->Root->fvf_main_audit_id
                    : '';
                $lines[] = '';
                $lines[] = 'CREATED AUDIT ID: ' . $auditId;
            }
        }

        if ($showConfirm && $plan['ok']) {
            $confirmQuery = http_build_query(array_filter([
                'execute' => 1,
                'confirm' => 'YES',
                'email' => $plan['row']['email'],
                'module_id' => $plan['row']['module_id'],
                'form_id' => $plan['row']['form_id'],
                'linked_mainaudit_id' => $plan['row']['linked_mainaudit_id'],
                'section_name' => $plan['row']['section_name'],
                'question_name' => $plan['row']['question_name'],
                'answer' => $plan['row']['answer'],
            ], function ($value) {
                return $value !== '' && $value !== null;
            }));
            $lines[] = '';
            $lines[] = 'To submit, re-run with execute=1 confirm=YES';
            $lines[] = $confirmQuery;
        }

        if ($isCli) {
            echo implode("\n", $lines) . "\n";
            return;
        }

        header('Content-Type: text/html; charset=utf-8');
        echo '<pre>' . htmlspecialchars(implode("\n", $lines), ENT_QUOTES, 'UTF-8') . '</pre>';
    }
}
