<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@kiran@28072026 - Track ifblock, static bot (every audit) & form-node bot status per audit
class Migration_AddFormViaFormAuditTriggerLogTable extends CI_Migration {

    public function up() {

        if (!$this->db->table_exists('form_via_form_audit_trigger_log')) {
            $this->dbforge->add_field(array(
                'id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE,
                ),
                'fvf_main_audit_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                    'null'       => FALSE,
                ),
                'ifblock_called_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'ifblock_status' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'success / skipped / failed',
                ),
                'ifblock_skip_reason' => array(
                    'type'       => 'TEXT',
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'Reason for skipping/failure of ifblock',
                ),
                // Fixed bot - auditSubmitStaticBot (called on every audit submit)
                'static_bot_called_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'static_bot_status' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'success / skipped / failed - auditSubmitStaticBot',
                ),
                'static_bot_skip_reason' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                    'default'    => NULL,
                ),
                // Form-node bot - auditSubmitBotApi (bot node attached to form)
                'form_bot_called_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'form_bot_status' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => TRUE,
                    'default'    => NULL,
                    'comment'    => 'success / skipped / failed - form bot node',
                ),
                'form_bot_skip_reason' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => TRUE,
                    'default'    => NULL,
                ),
                'created_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'updated_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
            ));

            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->add_key('fvf_main_audit_id');
            $this->dbforge->create_table('form_via_form_audit_trigger_log', TRUE);
            $this->db->query('ALTER TABLE `form_via_form_audit_trigger_log` ADD UNIQUE KEY `uk_fvf_main_audit_id` (`fvf_main_audit_id`)');

            echo "Table 'form_via_form_audit_trigger_log' created successfully.\n";
        } else {
            echo "Table 'form_via_form_audit_trigger_log' already exists. No changes made.\n";
        }
    }

    public function down() {
        if ($this->db->table_exists('form_via_form_audit_trigger_log')) {
            $this->dbforge->drop_table('form_via_form_audit_trigger_log', TRUE);
            echo "Table 'form_via_form_audit_trigger_log' dropped successfully.\n";
        }
    }
}
