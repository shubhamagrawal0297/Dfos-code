<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/Audit_workflow_sql.php';

/**
 * Queues audits whose Pending/Completed status must be recalculated.
 * The activity list applies that queue before it reads audit_workflow_status.
 */
class MY_DB_mysqli_driver extends CI_DB_mysqli_driver {

    protected $workflowCaptureOff = false;
    protected $workflowQueueReady = null;
    protected $workflowSavedInsertId = null;
    protected $workflowSavedAffected = null;
    protected $workflowSavedError = null;

    public function query($sql, $binds = FALSE, $return_object = NULL)
    {
        if (!$this->workflowCaptureOff) {
            $this->clearSavedWriteState();
        }
        $result = parent::query($sql, $binds, $return_object);
        if ($result && !$this->workflowCaptureOff) {
            $this->rememberWriteState();
            $parsedSql = $binds ? $this->compile_binds($sql, $binds) : $sql;
            $this->queueWorkflowRefresh($parsedSql);
        }
        return $result;
    }

    public function insert_id()
    {
        if ($this->workflowSavedInsertId !== null) {
            return $this->workflowSavedInsertId;
        }
        return parent::insert_id();
    }

    public function affected_rows()
    {
        if ($this->workflowSavedAffected !== null) {
            return $this->workflowSavedAffected;
        }
        return parent::affected_rows();
    }

    public function error()
    {
        if ($this->workflowSavedError !== null) {
            return $this->workflowSavedError;
        }
        return parent::error();
    }

    private function rememberWriteState()
    {
        $this->workflowSavedInsertId = (int) $this->conn_id->insert_id;
        $this->workflowSavedAffected = (int) $this->conn_id->affected_rows;
        $this->workflowSavedError = array(
            'code' => (int) $this->conn_id->errno,
            'message' => (string) $this->conn_id->error,
        );
    }

    private function clearSavedWriteState()
    {
        $this->workflowSavedInsertId = null;
        $this->workflowSavedAffected = null;
        $this->workflowSavedError = null;
    }

    private function queueWorkflowRefresh($sql)
    {
        $capture = Audit_workflow_sql::capture($sql);
        if (preg_match('/^\s*insert\s+into\s+`?form_via_form_main_audits`?\b/i', ltrim($sql))) {
            $newId = (int) $this->insert_id();
            if ($newId > 0) {
                $capture['ids'][] = $newId;
            }
        }
        if (!$capture['ids'] && !$capture['form_ids']) {
            return;
        }
        if (!$this->workflowQueueExists()) {
            return;
        }

        $this->workflowCaptureOff = true;
        $debug = $this->db_debug;
        $this->db_debug = false;
        if ($capture['ids']) {
            $this->insertWorkflowIds($capture['ids']);
        }
        foreach ($capture['form_ids'] as $formId) {
            $this->insertWorkflowIdsForForm((int) $formId);
        }
        $this->db_debug = $debug;
        $this->workflowCaptureOff = false;
    }

    private function workflowQueueExists()
    {
        if ($this->workflowQueueReady !== null) {
            return $this->workflowQueueReady;
        }
        $this->workflowCaptureOff = true;
        $debug = $this->db_debug;
        $this->db_debug = false;
        $query = parent::query("SHOW TABLES LIKE 'fvf_audit_workflow_refresh'");
        $this->db_debug = $debug;
        $this->workflowCaptureOff = false;
        $this->workflowQueueReady = ($query && $query->num_rows() > 0);
        return $this->workflowQueueReady;
    }

    private function insertWorkflowIds(array $ids)
    {
        $values = array();
        foreach ($ids as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $values[] = '(' . $id . ')';
            }
        }
        if (!$values) {
            return;
        }
        parent::query(
            'INSERT IGNORE INTO fvf_audit_workflow_refresh (fvf_main_audit_id) VALUES ' . implode(',', $values)
        );
    }

    private function insertWorkflowIdsForForm($formId)
    {
        if ($formId <= 0) {
            return;
        }
        parent::query(
            "INSERT IGNORE INTO fvf_audit_workflow_refresh (fvf_main_audit_id)
            SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = {$formId}
            UNION
            SELECT linked_mainaudit_id FROM form_via_form_main_audits
            WHERE fvf_main_form_id = {$formId} AND IFNULL(linked_mainaudit_id, 0) <> 0
            UNION
            SELECT audit_id FROM form_via_form_ifblock_status WHERE form_id = {$formId} AND IFNULL(audit_id, 0) <> 0"
        );
    }
}
