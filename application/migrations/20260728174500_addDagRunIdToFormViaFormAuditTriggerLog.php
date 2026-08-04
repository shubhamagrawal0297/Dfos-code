<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@kiran@28072026 - Store Airflow dag_run_id for static bot and form-node bot on trigger log
class Migration_AddDagRunIdToFormViaFormAuditTriggerLog extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('form_via_form_audit_trigger_log')) {
            echo "Table 'form_via_form_audit_trigger_log' does not exist. Skipping.\n";
            return;
        }

        if (!$this->db->field_exists('static_bot_dag_run_id', 'form_via_form_audit_trigger_log')) {
            $this->dbforge->add_column('form_via_form_audit_trigger_log', array(
                'static_bot_dag_run_id' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'dag_run_id from auditSubmitStaticBot',
                    'after'      => 'static_bot_skip_reason',
                ),
            ));
        }

        if (!$this->db->field_exists('form_bot_dag_run_id', 'form_via_form_audit_trigger_log')) {
            $this->dbforge->add_column('form_via_form_audit_trigger_log', array(
                'form_bot_dag_run_id' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'dag_run_id from auditSubmitBotApi',
                    'after'      => 'form_bot_skip_reason',
                ),
            ));
        }

        echo "Columns static_bot_dag_run_id and form_bot_dag_run_id added to form_via_form_audit_trigger_log.\n";
    }

    public function down() {
        if (!$this->db->table_exists('form_via_form_audit_trigger_log')) {
            return;
        }
        if ($this->db->field_exists('static_bot_dag_run_id', 'form_via_form_audit_trigger_log')) {
            $this->dbforge->drop_column('form_via_form_audit_trigger_log', 'static_bot_dag_run_id');
        }
        if ($this->db->field_exists('form_bot_dag_run_id', 'form_via_form_audit_trigger_log')) {
            $this->dbforge->drop_column('form_via_form_audit_trigger_log', 'form_bot_dag_run_id');
        }
    }
}
