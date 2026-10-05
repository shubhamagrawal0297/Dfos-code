<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@05102026#ScheduleVsNormalAudit - Store whether an audit was started from the schedule screen or from My Forms.
class Migration_Add_is_schedule_audit_to_fvf_main_audits extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_schedule_audit', 'form_via_form_main_audits')) {
            $fields = array(
                'is_schedule_audit' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => TRUE,
                    'default' => null,
                    'comment' => '1 = started from schedule screen and counted on that schedule. 0 = My Forms audit, excluded from schedule counts and schedule drafts. NULL = legacy row, still counted when fvf_schedule_id is set.',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audits', $fields);
        }
    }

    public function down() {
        if ($this->db->field_exists('is_schedule_audit', 'form_via_form_main_audits')) {
            $this->dbforge->drop_column('form_via_form_main_audits', 'is_schedule_audit');
        }
    }
}
