<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * @author: mitesh
 * @date: 07-09-2026
 * @description: One-time bulk update for "General Highlights" Dropdown options.
 *
 * Same runner as QavChecklistOptionBulkUpdateController, targeting the
 * General Highlights section. Mapping differs from QAV Checklist:
 *
 *   Not Needed / No  -> OK
 *   Yes              -> NG (is_notok_flag = 1)
 *   NG               -> already NG (left as-is)
 *   +                -> OK - OPFI if that option is missing
 *
 * Display order (by fvf_main_field_option_id ASC) is corrected to:
 *   OK, NG, OK - OPFI
 * Flags, color, and relational questions (e.g. IPPT Conditions) stay on the
 * same logical option. Historic answers are remapped to that option.
 *
 * Target names match processExcel() -> getGeneralHighlightQuestion().
 *
 * Runs in DRY RUN mode by default. Nothing is written until execute + confirm.
 *
 * Route: admin/formviaform/general-highlights/bulk-update-options
 */
//@mitesh@07092026#GeneralHighlightsOptionBulkUpdate
class GeneralHighlightsOptionBulkUpdateController extends CI_Controller
{
    /** Soft-delete marker used across form_via_form_* tables (deleted_at is NOT NULL) */
    const NOT_DELETED = '0000-00-00 00:00:00';

    const SECTION_NAME = 'General Highlights';
    const FIELD_TYPE = 'Dropdown';

    const OPT_NEW_OK = 'OK';
    const OPT_NEW_NG = 'NG';
    const OPT_NEW_OPFI = 'OK - OPFI';

    /** Legacy names that become OK (case-insensitive) */
    const OPT_OLD_OK_NAMES = ['not needed', 'no'];

    /** Legacy names that become NG (case-insensitive). Existing "NG" is already the target. */
    const OPT_OLD_NG_NAMES = ['yes'];

    /** Reference values for the new option (see processExcel General Highlights) */
    const OPFI_COLOR = '#fce49c';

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
     *   form_id=<id>           restrict to a single main form (best for first test)
     *   module_id=<id>         restrict to a single module
     *   include_zero_linked=1  also treat linked_main_form = 0 as a main form
     *   last_form_id=<id>      resume point (process forms with id greater than this)
     *   limit=<n>              max forms to scan in this run (0 = all)
     *   form_batch=<n>         forms per scan query (default 100)
     *   write_batch=<n>        option rows per write statement (default 500)
     */
    public function bulkUpdateOptions()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);
        ini_set('memory_limit', '512M');

        $execute = (int) $this->input->get('execute') === 1;
        $confirmed = $execute && $this->input->get('confirm') === 'YES';

        $options = [
            'form_id' => (int) $this->input->get('form_id'),
            'module_id' => (int) $this->input->get('module_id'),
            'include_zero_linked' => (int) $this->input->get('include_zero_linked') === 1,
            'last_form_id' => (int) $this->input->get('last_form_id'),
            'limit' => (int) $this->input->get('limit'),
            'form_batch' => (int) ($this->input->get('form_batch') ?: 100),
            'write_batch' => (int) ($this->input->get('write_batch') ?: 500),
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
     * Scans forms in batches and applies the 3 changes per eligible field.
     */
    private function runBulkUpdate(array $options)
    {
        $report = [
            'mode' => $options['dry_run'] ? 'DRY RUN' : 'EXECUTE',
            'forms_scanned' => 0,
            'forms_with_section' => 0,
            'fields_scanned' => 0,
            'fields_to_update' => 0,
            'fields_skipped_already_done' => 0,
            'fields_skipped_no_legacy' => 0,
            'renamed_to_ok' => 0,
            'renamed_to_ng' => 0,
            'inserted_opfi' => 0,
            'reordered_fields' => 0,
            'last_form_id' => $options['last_form_id'],
            'has_more' => false,
            'samples' => [],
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

        // Pending writes, flushed once they reach write_batch size.
        $pending = ['ok_ids' => [], 'ng_ids' => [], 'inserts' => [], 'reorders' => []];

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

            $optionRows = $this->fetchSectionOptionRows($formIds);
            $fields = $this->groupOptionsByField($optionRows);
            $report['fields_scanned'] += count($fields);
            $report['forms_with_section'] += count(array_unique(array_column($fields, 'form_id')));

            foreach ($fields as $field) {
                $plan = $this->buildFieldPlan($field);

                if ($plan['skip_reason'] === 'already_done') {
                    $report['fields_skipped_already_done']++;
                    continue;
                }
                if ($plan['skip_reason'] === 'no_legacy') {
                    $report['fields_skipped_no_legacy']++;
                    continue;
                }

                $report['fields_to_update']++;
                $report['renamed_to_ok'] += count($plan['ok_ids']);
                $report['renamed_to_ng'] += count($plan['ng_ids']);
                if ($plan['insert_opfi']) {
                    $report['inserted_opfi']++;
                }
                if (!empty($plan['reorder'])) {
                    $report['reordered_fields']++;
                }

                if (count($report['samples']) < 50) {
                    $report['samples'][] = [
                        'form_id' => $field['form_id'],
                        'section_id' => $field['section_id'],
                        'field_id' => $field['field_id'],
                        'current_options' => implode(' | ', $field['names']),
                        'action' => $this->describePlan($plan),
                    ];
                }

                $pending['ok_ids'] = array_merge($pending['ok_ids'], $plan['ok_ids']);
                $pending['ng_ids'] = array_merge($pending['ng_ids'], $plan['ng_ids']);
                if ($plan['insert_opfi']) {
                    $pending['inserts'][] = [
                        'field_id' => $field['field_id'],
                        'field_type' => $field['field_type'],
                    ];
                }
                if (!empty($plan['reorder'])) {
                    $pending['reorders'][] = $plan['reorder'];
                }

                $pendingSize = count($pending['ok_ids']) + count($pending['ng_ids'])
                    + count($pending['inserts']) + count($pending['reorders']);
                if ($pendingSize >= max(1, $options['write_batch'])) {
                    $error = $this->flushPending($pending, $options['dry_run']);
                    if ($error) {
                        $report['errors'][] = $error;
                        return $report;
                    }
                    $pending = ['ok_ids' => [], 'ng_ids' => [], 'inserts' => [], 'reorders' => []];
                    usleep(20000); // brief pause so the table is not held under constant write load
                }
            }

            if (count($formIds) < $take) {
                break;
            }
        }

        if (!empty($pending['inserts']) || !empty($pending['ok_ids']) || !empty($pending['ng_ids']) || !empty($pending['reorders'])) {
            $error = $this->flushPending($pending, $options['dry_run']);
            if ($error) {
                $report['errors'][] = $error;
            }
        }

        return $report;
    }

    /**
     * Phase 1 - main forms of module_department = 2.
     */
    private function fetchTargetFormIds(array $options, $lastFormId, $take)
    {
        if ($options['form_id']) {
            if ($lastFormId >= $options['form_id']) {
                return [];
            }
            $row = $this->db->select('fvf_main_form_id')
                ->from('form_via_form_main_forms')
                ->where('fvf_main_form_id', $options['form_id'])
                ->where('deleted_at', self::NOT_DELETED)
                ->get()
                ->row();

            return $row ? [(int) $row->fvf_main_form_id] : [];
        }

        $this->db->select('f.fvf_main_form_id');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('modules m', 'm.module_id = f.module_id');
        $this->db->where('m.module_department', 2);
        $this->db->where('f.deleted_at', self::NOT_DELETED);
        $this->db->where('f.fvf_main_form_id >', (int) $lastFormId);
        if ($options['include_zero_linked']) {
            $this->db->group_start();
            $this->db->where('f.linked_main_form IS NULL', null, false);
            $this->db->or_where('f.linked_main_form', 0);
            $this->db->group_end();
        } else {
            $this->db->where('f.linked_main_form IS NULL', null, false);
        }
        if ($options['module_id']) {
            $this->db->where('f.module_id', $options['module_id']);
        }
        $this->db->order_by('f.fvf_main_form_id', 'ASC');
        $this->db->limit((int) $take);

        $rows = $this->db->get()->result();

        $ids = [];
        foreach ($rows as $row) {
            $ids[] = (int) $row->fvf_main_form_id;
        }

        return $ids;
    }

    /**
     * Phase 2 + 3 + 4 in one pass: General Highlights sections -> Dropdown fields -> their options.
     */
    private function fetchSectionOptionRows(array $formIds)
    {
        if (empty($formIds)) {
            return [];
        }

        $this->db->select('s.fvf_main_form_id, s.fvf_section_id, o.fvf_main_field_id, o.fvf_main_field_option_id, o.fvf_main_field_type, o.fvf_main_field_option_name, o.is_notok_flag, o.is_option_remark_required, o.enable_color_code_flag, o.is_color_flag');
        $this->db->from('form_via_form_main_sections s');
        $this->db->join(
            'form_via_form_main_fields fl',
            'fl.fvf_section_id = s.fvf_section_id AND fl.fvf_main_form_id = s.fvf_main_form_id'
        );
        $this->db->join('form_via_form_main_field_options o', 'o.fvf_main_field_id = fl.fvf_main_field_id');
        $this->db->where_in('s.fvf_main_form_id', $formIds);
        $this->db->where('s.fvf_section_name', self::SECTION_NAME);
        $this->db->where('s.deleted_at', self::NOT_DELETED);
        $this->db->where('fl.deleted_at', self::NOT_DELETED);
        $this->db->where('fl.fvf_main_field_type', self::FIELD_TYPE);
        $this->db->where('o.deleted_at', self::NOT_DELETED);
        $this->db->order_by('o.fvf_main_field_id', 'ASC');
        $this->db->order_by('o.fvf_main_field_option_id', 'ASC');

        return $this->db->get()->result();
    }

    private function groupOptionsByField(array $optionRows)
    {
        $fields = [];
        foreach ($optionRows as $row) {
            $fieldId = (int) $row->fvf_main_field_id;
            if (!isset($fields[$fieldId])) {
                $fields[$fieldId] = [
                    'field_id' => $fieldId,
                    'form_id' => (int) $row->fvf_main_form_id,
                    'section_id' => (int) $row->fvf_section_id,
                    'field_type' => $row->fvf_main_field_type,
                    'names' => [],
                    'options' => [],
                ];
            }
            $fields[$fieldId]['names'][] = $row->fvf_main_field_option_name;
            $fields[$fieldId]['options'][] = $row;
        }

        return $fields;
    }

    /**
     * Skip a field when it is already converted and already in OK / NG / OK-OPFI
     * order. Otherwise collect renames, OPFI insert, and any sequence remap.
     */
    private function buildFieldPlan(array $field)
    {
        $plan = [
            'ok_ids' => [],
            'ng_ids' => [],
            'insert_opfi' => false,
            'reorder' => [],
            'skip_reason' => null,
        ];

        $hasOk = false;
        $hasNg = false;
        $hasOpfi = false;

        foreach ($field['options'] as $option) {
            $name = strtolower(trim((string) $option->fvf_main_field_option_name));
            $optionId = (int) $option->fvf_main_field_option_id;

            if (in_array($name, self::OPT_OLD_OK_NAMES, true)) {
                $plan['ok_ids'][] = $optionId;
                continue;
            }
            if (in_array($name, self::OPT_OLD_NG_NAMES, true)) {
                $plan['ng_ids'][] = $optionId;
                continue;
            }
            if ($name === strtolower(self::OPT_NEW_OK)) {
                $hasOk = true;
                continue;
            }
            if ($name === strtolower(self::OPT_NEW_NG)) {
                $hasNg = true;
                continue;
            }
            if ($name === strtolower(self::OPT_NEW_OPFI)) {
                $hasOpfi = true;
            }
        }

        $plan['reorder'] = $this->buildSequenceRemap($field);

        if (empty($plan['ok_ids']) && empty($plan['ng_ids'])) {
            if (empty($plan['reorder'])) {
                $plan['skip_reason'] = ($hasOk && $hasNg && $hasOpfi) ? 'already_done' : 'no_legacy';
            }
            return $plan;
        }

        $plan['insert_opfi'] = !$hasOpfi;

        return $plan;
    }

    /**
     * Maps a live option label to the name it will have after this script runs.
     */
    private function targetOptionName($name)
    {
        $name = strtolower(trim((string) $name));
        if (in_array($name, self::OPT_OLD_OK_NAMES, true) || $name === strtolower(self::OPT_NEW_OK)) {
            return self::OPT_NEW_OK;
        }
        if (in_array($name, self::OPT_OLD_NG_NAMES, true) || $name === strtolower(self::OPT_NEW_NG)) {
            return self::OPT_NEW_NG;
        }
        if ($name === strtolower(self::OPT_NEW_OPFI)) {
            return self::OPT_NEW_OPFI;
        }

        return null;
    }

    /**
     * Returns slot_id => source_id copies needed so IDs ascending are
     * OK, then NG, then OK - OPFI. Empty when already in that order.
     */
    private function buildSequenceRemap(array $field)
    {
        $byTarget = [];
        foreach ($field['options'] as $option) {
            $target = $this->targetOptionName($option->fvf_main_field_option_name);
            if ($target === null || isset($byTarget[$target])) {
                continue;
            }
            $byTarget[$target] = (int) $option->fvf_main_field_option_id;
        }

        $desired = [];
        foreach ([self::OPT_NEW_OK, self::OPT_NEW_NG, self::OPT_NEW_OPFI] as $name) {
            if (isset($byTarget[$name])) {
                $desired[] = $name;
            }
        }
        if (count($desired) < 2) {
            return [];
        }

        $slotIds = array_values($byTarget);
        sort($slotIds, SORT_NUMERIC);
        if (count($slotIds) !== count($desired)) {
            return [];
        }

        $remap = [];
        foreach ($desired as $index => $name) {
            $slotId = $slotIds[$index];
            $sourceId = $byTarget[$name];
            if ($slotId !== $sourceId) {
                $remap[$slotId] = $sourceId;
            }
        }

        return $remap;
    }

    private function describePlan(array $plan)
    {
        $parts = [];
        if (!empty($plan['ok_ids'])) {
            $parts[] = 'Not Needed/No -> ' . self::OPT_NEW_OK;
        }
        if (!empty($plan['ng_ids'])) {
            $parts[] = 'Yes -> ' . self::OPT_NEW_NG . ' (is_notok_flag = 1)';
        }
        if (!empty($plan['insert_opfi'])) {
            $parts[] = 'INSERT ' . self::OPT_NEW_OPFI;
        }
        if (!empty($plan['reorder'])) {
            $parts[] = 'Reorder to OK, NG, OK - OPFI';
        }

        return implode(', ', $parts);
    }

    /**
     * Applies one batch inside a transaction. Returns an error string on failure, null on success.
     */
    private function flushPending(array $pending, $dryRun)
    {
        if ($dryRun) {
            return null;
        }

        $now = defined('CURRENT_DATETIME') ? CURRENT_DATETIME : date('Y-m-d H:i:s');

        $this->db->trans_begin();
        try {
            // UPDATE 1 - Not Needed / No -> OK
            foreach (array_chunk($pending['ok_ids'], 500) as $chunk) {
                $this->db->where_in('fvf_main_field_option_id', $chunk);
                $this->db->where_in('fvf_main_field_option_name', ['Not Needed', 'No', 'NO']);
                $this->db->where('deleted_at', self::NOT_DELETED);
                $this->db->update('form_via_form_main_field_options', [
                    'fvf_main_field_option_name' => self::OPT_NEW_OK,
                    'updated_at' => $now,
                ]);
            }

            // UPDATE 2 - Yes -> NG + is_notok_flag
            foreach (array_chunk($pending['ng_ids'], 500) as $chunk) {
                $this->db->where_in('fvf_main_field_option_id', $chunk);
                $this->db->where_in('fvf_main_field_option_name', ['Yes', 'YES']);
                $this->db->where('deleted_at', self::NOT_DELETED);
                $this->db->update('form_via_form_main_field_options', [
                    'fvf_main_field_option_name' => self::OPT_NEW_NG,
                    'is_notok_flag' => 1,
                    'updated_at' => $now,
                ]);
            }

            // INSERT - OK - OPFI
            foreach (array_chunk($pending['inserts'], 200) as $chunk) {
                $rows = [];
                foreach ($chunk as $insert) {
                    $rows[] = [
                        'fvf_main_field_id' => (int) $insert['field_id'],
                        'fvf_main_field_type' => $insert['field_type'],
                        'fvf_main_field_option_name' => self::OPT_NEW_OPFI,
                        'fvf_main_field_option_value' => null,
                        'report_usersids' => '',
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1,
                        'is_color_flag' => self::OPFI_COLOR,
                        'next_section_id' => 0,
                        'created_at' => $now,
                        'updated_at' => self::NOT_DELETED,
                        'deleted_at' => self::NOT_DELETED,
                    ];
                }
                if (!empty($rows)) {
                    $this->db->insert_batch('form_via_form_main_field_options', $rows);
                }
            }

            $this->applySequenceReorders(isset($pending['reorders']) ? $pending['reorders'] : [], $now);

            if ($this->db->trans_status() === false) {
                $this->db->trans_rollback();
                return 'Transaction failed while updating General Highlights options.';
            }

            $this->db->trans_commit();
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'General Highlights option bulk update failed: ' . $e->getMessage());
            return $e->getMessage();
        }

        return null;
    }

    /**
     * Copies option payloads so IDs ascending read OK, NG, OK - OPFI.
     * Relational questions and historic answers follow the logical option.
     */
    private function applySequenceReorders(array $reorders, $now)
    {
        if (empty($reorders)) {
            return;
        }

        $ids = [];
        $oldToNew = [];
        foreach ($reorders as $remap) {
            foreach ($remap as $slotId => $sourceId) {
                $slotId = (int) $slotId;
                $sourceId = (int) $sourceId;
                $ids[$slotId] = true;
                $ids[$sourceId] = true;
                $oldToNew[$sourceId] = $slotId;
            }
        }

        $idList = array_keys($ids);
        $rowsById = [];
        foreach (array_chunk($idList, 500) as $chunk) {
            $query = $this->db->from('form_via_form_main_field_options')
                ->where_in('fvf_main_field_option_id', $chunk)
                ->get();
            foreach ($query->result() as $row) {
                $rowsById[(int) $row->fvf_main_field_option_id] = $row;
            }
        }

        foreach ($reorders as $remap) {
            foreach ($remap as $slotId => $sourceId) {
                $slotId = (int) $slotId;
                $sourceId = (int) $sourceId;
                if (!isset($rowsById[$sourceId])) {
                    continue;
                }
                $payload = $this->optionRowPayload($rowsById[$sourceId]);
                $payload['updated_at'] = $now;
                $this->db->where('fvf_main_field_option_id', $slotId);
                $this->db->update('form_via_form_main_field_options', $payload);
            }
        }

        $this->remapOptionForeignKeys($oldToNew);
    }

    private function optionRowPayload($row)
    {
        $data = (array) $row;
        unset(
            $data['fvf_main_field_option_id'],
            $data['fvf_main_field_id'],
            $data['created_at'],
            $data['updated_at'],
            $data['deleted_at']
        );

        return $data;
    }

    private function remapOptionForeignKeys(array $oldToNew)
    {
        if (empty($oldToNew)) {
            return;
        }

        $cases = [];
        $ids = [];
        foreach ($oldToNew as $oldId => $newId) {
            $oldId = (int) $oldId;
            $newId = (int) $newId;
            $cases[] = 'WHEN ' . $oldId . ' THEN ' . $newId;
            $ids[] = $oldId;
        }

        $caseSql = 'CASE ' . implode(' ', $cases) . ' END';
        $inList = implode(',', $ids);

        $this->db->query(
            'UPDATE form_via_form_main_fields_opt_questions SET option_id = ' . $caseSql
            . ' WHERE option_id IN (' . $inList . ')'
        );
        $this->db->query(
            'UPDATE form_via_form_main_audit_answers SET fvf_main_field_option_id = ' . $caseSql
            . ' WHERE fvf_main_field_option_id IN (' . $inList . ')'
        );
    }

    /**
     * Informational count of main forms that use linked_main_form = 0 instead of NULL.
     */
    private function countZeroLinkedForms(array $options)
    {
        $this->db->select('COUNT(f.fvf_main_form_id) as total');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('modules m', 'm.module_id = f.module_id');
        $this->db->where('m.module_department', 2);
        $this->db->where('f.deleted_at', self::NOT_DELETED);
        $this->db->where('f.linked_main_form', 0);
        if ($options['module_id']) {
            $this->db->where('f.module_id', $options['module_id']);
        }
        $row = $this->db->get()->row();

        return $row ? (int) $row->total : 0;
    }

    // -------------------------------------------------------------------------
    // Output
    // -------------------------------------------------------------------------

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
            'include_zero_linked' => $options['include_zero_linked'] ? 1 : null,
            'last_form_id' => $options['last_form_id'],
            'limit' => $options['limit'],
            'form_batch' => $options['form_batch'],
            'write_batch' => $options['write_batch'],
        ]));

        header('Content-Type: text/html; charset=utf-8');
        echo '<h2>General Highlights option bulk update - CONFIRMATION REQUIRED</h2>';
        echo '<p>The run below will <b>modify the database</b>:</p>';
        echo '<ul>';
        echo '<li>Fields to update: <b>' . (int) $report['fields_to_update'] . '</b></li>';
        echo '<li>Not Needed/No &rarr; OK renames: <b>' . (int) $report['renamed_to_ok'] . '</b></li>';
        echo '<li>Yes &rarr; NG renames: <b>' . (int) $report['renamed_to_ng'] . '</b></li>';
        echo '<li>OK - OPFI inserts: <b>' . (int) $report['inserted_opfi'] . '</b></li>';
        echo '<li>Fields reordered to OK, NG, OK - OPFI: <b>' . (int) $report['reordered_fields'] . '</b></li>';
        echo '</ul>';
        echo '<p><a href="' . htmlspecialchars($confirmUrl, ENT_QUOTES, 'UTF-8') . '" '
            . 'style="display:inline-block;padding:10px 18px;background:#c0392b;color:#fff;text-decoration:none;border-radius:4px;">'
            . 'Yes, apply these changes</a></p>';
        echo '<p style="color:#555">Nothing has been written yet. Remove <code>execute=1</code> to go back to dry run.</p>';
    }

    private function renderReport(array $report, array $options)
    {
        header('Content-Type: text/html; charset=utf-8');

        echo '<h2>General Highlights option bulk update - ' . htmlspecialchars($report['mode'], ENT_QUOTES, 'UTF-8') . '</h2>';

        if ($report['mode'] === 'DRY RUN') {
            echo '<p style="padding:8px;background:#eef;border-left:4px solid #33c;">'
                . '<b>DRY RUN</b> - no rows were changed. Add <code>&execute=1</code> to continue to the confirmation step.</p>';
        } else {
            echo '<p style="padding:8px;background:#efe;border-left:4px solid #3a3;"><b>EXECUTED</b> - changes were committed in batches.</p>';
        }

        echo '<h3>Summary</h3><table border="1" cellpadding="6" cellspacing="0">';
        foreach ([
            'Forms scanned' => $report['forms_scanned'],
            'Forms having General Highlights section' => $report['forms_with_section'],
            'Dropdown fields scanned' => $report['fields_scanned'],
            'Fields to update' => $report['fields_to_update'],
            'Fields skipped (already OK/NG/OK - OPFI)' => $report['fields_skipped_already_done'],
            'Fields skipped (no Not Needed/No/Yes option)' => $report['fields_skipped_no_legacy'],
            'Not Needed/No -> OK renames' => $report['renamed_to_ok'],
            'Yes -> NG renames' => $report['renamed_to_ng'],
            'OK - OPFI inserts' => $report['inserted_opfi'],
            'Fields reordered to OK, NG, OK - OPFI' => $report['reordered_fields'],
            'Last form id processed' => $report['last_form_id'],
        ] as $label => $value) {
            echo '<tr><td>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</td><td><b>' . (int) $value . '</b></td></tr>';
        }
        echo '</table>';

        if (!empty($report['errors'])) {
            echo '<h3 style="color:#c00">Errors</h3><pre>' . htmlspecialchars(implode("\n", $report['errors']), ENT_QUOTES, 'UTF-8') . '</pre>';
        }

        if (!$options['include_zero_linked'] && $report['zero_linked_candidates'] > 0) {
            echo '<p style="padding:8px;background:#ffd;border-left:4px solid #cc0;">'
                . 'Note: <b>' . (int) $report['zero_linked_candidates'] . '</b> department-2 forms store '
                . '<code>linked_main_form = 0</code> instead of NULL and are <b>not</b> included. '
                . 'Add <code>&include_zero_linked=1</code> if those should also be converted.</p>';
        }

        if (!empty($report['samples'])) {
            echo '<h3>Sample of affected fields (first ' . count($report['samples']) . ')</h3>';
            echo '<table border="1" cellpadding="6" cellspacing="0">';
            echo '<tr><th>Form ID</th><th>Section ID</th><th>Field ID</th><th>Current options</th><th>Planned change</th></tr>';
            foreach ($report['samples'] as $sample) {
                echo '<tr>'
                    . '<td>' . (int) $sample['form_id'] . '</td>'
                    . '<td>' . (int) $sample['section_id'] . '</td>'
                    . '<td>' . (int) $sample['field_id'] . '</td>'
                    . '<td>' . htmlspecialchars($sample['current_options'], ENT_QUOTES, 'UTF-8') . '</td>'
                    . '<td>' . htmlspecialchars($sample['action'], ENT_QUOTES, 'UTF-8') . '</td>'
                    . '</tr>';
            }
            echo '</table>';
        }

        if (!empty($report['has_more'])) {
            $nextUrl = current_url() . '?' . http_build_query(array_filter([
                'execute' => $report['mode'] === 'EXECUTE' ? 1 : null,
                'confirm' => $report['mode'] === 'EXECUTE' ? 'YES' : null,
                'module_id' => $options['module_id'],
                'include_zero_linked' => $options['include_zero_linked'] ? 1 : null,
                'last_form_id' => $report['last_form_id'],
                'limit' => $options['limit'],
                'form_batch' => $options['form_batch'],
                'write_batch' => $options['write_batch'],
            ]));
            echo '<h3>More forms remain</h3>';
            echo '<p>Continue from form id ' . (int) $report['last_form_id'] . ': '
                . '<a href="' . htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') . '">run next batch</a></p>';
        }
    }
}
