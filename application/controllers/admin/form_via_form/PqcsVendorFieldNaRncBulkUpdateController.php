<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * @author: mitesh
 * @date: 27-08-2026
 * @description: Batched UPDATE of PQCS Vendor (module_department=2) question flags.
 *               Same SET/WHERE as the one-shot query; written in PK chunks so Azure
 *               MySQL is not locked by a single 3.7M-row statement.
 *
 * DRY RUN by default. Nothing is written until execute=1 + confirm=YES.
 *
 * Route: admin/formviaform/pqcs-vendor/bulk-update-na-rnc-not-audited
 *
 * Query:
 *   execute=1 confirm=YES   write batches
 *   batch=5000              field ids per UPDATE (default 5000)
 *   max_batches=0           0 = until done; use a number on HTTP to avoid gateway timeout
 *   last_id=0               resume after this fvf_main_field_id
 *   sleep_ms=50             pause between batches
 *   count=1                 include full COUNT(*) on dry run (slow)
 *   module_id=              optional extra module filter for a small test
 */
//@mitesh@27082026#PqcsVendorFieldNaRncBulkUpdate
class PqcsVendorFieldNaRncBulkUpdateController extends CI_Controller
{
    const EXCLUDED_MODULE_IDS = '145,906,907,1120,1121,1124,1125,1126,1127,1128';
    const NA_NAME = 'Not Applicable';
    const NOT_AUDITED_NAME = 'Not Audited';
    const DEFAULT_BATCH = 5000;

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

    public function bulkUpdate()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $this->applyCliQueryParams();

        $execute = (int) $this->input->get('execute') === 1;
        $confirmed = $execute && $this->input->get('confirm') === 'YES';
        $options = $this->readOptions();

        $plan = [
            'ok' => true,
            'options' => $options,
            'sample' => [],
            'counts' => null,
            'updated' => 0,
            'batches' => 0,
            'last_id' => $options['last_id'],
            'done' => false,
            'errors' => [],
        ];

        $plan['sample'] = $this->fetchPendingIds($options['last_id'], 10, $options['module_id']);

        if ((int) $this->input->get('count') === 1) {
            $plan['counts'] = $this->countRows($options['module_id']);
        }

        if ($execute && !$confirmed) {
            $this->renderOutput('CONFIRMATION REQUIRED', $plan, true);
            return;
        }

        if (!$confirmed) {
            $this->renderOutput('DRY RUN', $plan, false);
            return;
        }

        $plan = $this->runBatches($plan, $options);
        $this->renderOutput('EXECUTE', $plan, false);
    }

    private function readOptions()
    {
        $batch = (int) $this->input->get('batch');
        $maxBatches = (int) $this->input->get('max_batches');
        $lastId = (int) $this->input->get('last_id');
        $sleepMsRaw = $this->input->get('sleep_ms');
        $moduleId = (int) $this->input->get('module_id');

        return [
            'batch' => $batch > 0 ? $batch : self::DEFAULT_BATCH,
            'max_batches' => $maxBatches > 0 ? $maxBatches : 0,
            'last_id' => $lastId > 0 ? $lastId : 0,
            'sleep_ms' => ($sleepMsRaw === null || $sleepMsRaw === '') ? 50 : (int) $sleepMsRaw,
            'module_id' => $moduleId > 0 ? $moduleId : 0,
        ];
    }

    /**
     * Same joins/filters as the original UPDATE. Does not change which rows qualify.
     */
    private function matchFromSql($moduleId = 0)
    {
        $sql = "FROM form_via_form_main_fields ff
            INNER JOIN form_via_form_main_sections s ON s.fvf_section_id = ff.fvf_section_id
            INNER JOIN form_via_form_main_forms f ON f.fvf_main_form_id = s.fvf_main_form_id
            INNER JOIN modules m ON m.module_id = f.module_id
            WHERE m.module_department = 2
              AND m.module_id NOT IN (" . self::EXCLUDED_MODULE_IDS . ")
              AND m.deleted_at = 0
              AND m.module_status = 0
              AND f.deleted_at = 0
              AND f.global_tag_id = 330
              AND s.fvf_section_name != 'General Details'
              AND s.fvf_section_name != 'Tier-II Supplier Confirmation'
              AND s.fvf_section_name != 'General Highlights'";

        if ($moduleId > 0) {
            $sql .= ' AND m.module_id = ' . (int) $moduleId;
        }

        return $sql;
    }

    /**
     * Skip rows already at the target values so reruns stay cheap. End state is unchanged.
     */
    private function pendingSql()
    {
        return " AND (
                IFNULL(ff.fvf_main_field_na_name, '') <> '" . self::NA_NAME . "'
                OR IFNULL(ff.is_rnc, 0) <> 1
                OR IFNULL(ff.is_not_audited, 0) <> 1
                OR IFNULL(ff.fvf_main_field_not_audited_name, '') <> '" . self::NOT_AUDITED_NAME . "'
            )";
    }

    private function fetchPendingIds($lastId, $limit, $moduleId = 0)
    {
        $sql = "SELECT ff.fvf_main_field_id, ff.fvf_main_form_id, f.module_id, s.fvf_section_name
            " . $this->matchFromSql($moduleId) . "
            " . $this->pendingSql() . "
              AND ff.fvf_main_field_id > " . (int) $lastId . "
            ORDER BY ff.fvf_main_field_id ASC
            LIMIT " . (int) $limit;

        return $this->db->query($sql)->result_array();
    }

    private function countRows($moduleId = 0)
    {
        $match = $this->matchFromSql($moduleId);
        $matching = (int) $this->db->query("SELECT COUNT(*) AS c " . $match)->row()->c;
        $pending = (int) $this->db->query("SELECT COUNT(*) AS c " . $match . $this->pendingSql())->row()->c;

        return [
            'matching' => $matching,
            'pending' => $pending,
            'already_at_target' => $matching - $pending,
        ];
    }

    private function runBatches(array $plan, array $options)
    {
        $lastId = $options['last_id'];
        $updated = 0;
        $batches = 0;

        while (true) {
            if ($options['max_batches'] > 0 && $batches >= $options['max_batches']) {
                break;
            }

            $rows = $this->fetchPendingIds($lastId, $options['batch'], $options['module_id']);
            if (!$rows) {
                $plan['done'] = true;
                break;
            }

            $ids = array_map('intval', array_column($rows, 'fvf_main_field_id'));
            $idList = implode(',', $ids);
            $this->db->query(
                "UPDATE form_via_form_main_fields
                 SET fvf_main_field_na_name = '" . self::NA_NAME . "',
                     is_rnc = 1,
                     is_not_audited = 1,
                     fvf_main_field_not_audited_name = '" . self::NOT_AUDITED_NAME . "'
                 WHERE fvf_main_field_id IN ({$idList})"
            );

            $updated += $this->db->affected_rows();
            $lastId = (int) end($ids);
            $batches++;

            echo 'Batch ' . $batches . ': updated ' . count($ids) . ' fields, last_id=' . $lastId . "\n";
            if (ob_get_level() > 0) {
                ob_flush();
            }
            flush();

            if ($options['sleep_ms'] > 0) {
                usleep($options['sleep_ms'] * 1000);
            }
        }

        $plan['updated'] = $updated;
        $plan['batches'] = $batches;
        $plan['last_id'] = $lastId;

        return $plan;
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
        $lines = [];
        $lines[] = 'PQCS Vendor NA / RNC / Not Audited bulk update - ' . $mode;
        $lines[] = '';
        $lines[] = 'SET is the same as the original query. Rows are updated by fvf_main_field_id chunks.';
        $lines[] = 'Excluded module ids: ' . self::EXCLUDED_MODULE_IDS;
        $lines[] = 'Options: ' . json_encode($plan['options']);

        if ($plan['counts']) {
            $lines[] = '';
            $lines[] = 'Counts: ' . json_encode($plan['counts']);
        } else {
            $lines[] = '';
            $lines[] = 'Full COUNT skipped (add count=1 to include it; it can take several minutes).';
        }

        $lines[] = '';
        $lines[] = 'Sample pending field ids:';
        if (empty($plan['sample'])) {
            $lines[] = '  (none after last_id=' . $plan['options']['last_id'] . ')';
        } else {
            foreach ($plan['sample'] as $row) {
                $lines[] = '  field=' . $row['fvf_main_field_id']
                    . ' form=' . $row['fvf_main_form_id']
                    . ' module=' . $row['module_id']
                    . ' section=' . $row['fvf_section_name'];
            }
        }

        if ($mode === 'EXECUTE') {
            $lines[] = '';
            $lines[] = 'Batches: ' . $plan['batches'];
            $lines[] = 'Updated: ' . $plan['updated'];
            $lines[] = 'last_id: ' . $plan['last_id'];
            $lines[] = 'Done: ' . (!empty($plan['done']) ? 'YES' : 'NO - resume with last_id=' . $plan['last_id']);
        }

        if ($showConfirm) {
            $lines[] = '';
            $lines[] = 'To write, re-run with execute=1 confirm=YES';
        }

        $text = implode("\n", $lines) . "\n";
        if (is_cli()) {
            echo $text;
            return;
        }

        header('Content-Type: text/html; charset=utf-8');
        echo '<pre>' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '</pre>';
    }
}
