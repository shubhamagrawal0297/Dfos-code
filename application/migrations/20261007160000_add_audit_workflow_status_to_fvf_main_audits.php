<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Store activity Pending/Completed on the audit so the list can filter before LIMIT
 * without scanning every NC, approval, and secondary form.
 * Writes are queued by MY_DB_mysqli_driver because this database user cannot create triggers.
 */
class Migration_Add_audit_workflow_status_to_fvf_main_audits extends CI_Migration {

    private $auditsTable = 'form_via_form_main_audits';
    private $queueTable = 'fvf_audit_workflow_refresh';
    private $indexName = 'idx_activity_workflow_list';

    public function up()
    {
        $this->addStatusColumn();
        $this->createQueueTable();
        $this->backfillStatus();
        $this->addListIndex();
    }

    public function down()
    {
        $this->dropIndexIfExists();
        if ($this->db->field_exists('audit_workflow_status', $this->auditsTable)) {
            $this->dbforge->drop_column($this->auditsTable, 'audit_workflow_status');
        }
        if ($this->db->table_exists($this->queueTable)) {
            $this->dbforge->drop_table($this->queueTable, TRUE);
        }
    }

    private function addStatusColumn()
    {
        if ($this->db->field_exists('audit_workflow_status', $this->auditsTable)) {
            return;
        }
        $this->dbforge->add_column($this->auditsTable, array(
            'audit_workflow_status' => array(
                'type' => 'TINYINT',
                'constraint' => 1,
                'null' => FALSE,
                'default' => 2,
                'comment' => '1 = activity pending (open NC, approval, or secondary). 2 = activity completed.',
            ),
        ));
    }

    private function createQueueTable()
    {
        if ($this->db->table_exists($this->queueTable)) {
            return;
        }
        $this->db->query(
            "CREATE TABLE `{$this->queueTable}` (
                `fvf_main_audit_id` INT NOT NULL,
                PRIMARY KEY (`fvf_main_audit_id`)
            ) ENGINE=InnoDB"
        );
    }

    private function backfillStatus()
    {
        $this->load->model('v3/Form_audit_model', 'form_audit_model');
        echo "Backfilling audit_workflow_status\n";
        $this->form_audit_model->backfillAuditWorkflowStatus();
        echo "Backfill finished\n";
    }

    private function addListIndex()
    {
        if ($this->indexExists()) {
            return;
        }
        $this->db->query(
            "CREATE INDEX {$this->indexName}
            ON {$this->auditsTable} (module_id, is_secondary_audit, deleted_at, audit_workflow_status, created_at)"
        );
    }

    private function dropIndexIfExists()
    {
        if ($this->indexExists()) {
            $this->db->query("DROP INDEX {$this->indexName} ON {$this->auditsTable}");
        }
    }

    private function indexExists()
    {
        $database = $this->db->escape($this->db->database);
        $table = $this->db->escape($this->auditsTable);
        $index = $this->db->escape($this->indexName);
        $query = $this->db->query(
            "SELECT COUNT(1) AS count
            FROM information_schema.statistics
            WHERE table_schema = {$database}
            AND table_name = {$table}
            AND index_name = {$index}"
        );
        return (int) $query->row()->count > 0;
    }
}
