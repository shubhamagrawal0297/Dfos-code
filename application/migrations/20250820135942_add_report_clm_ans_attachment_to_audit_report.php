<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@20082025 - Improvement - Show answer attachment in audit detail report
class Migration_Add_report_clm_ans_attachment_to_audit_report extends CI_Migration {

    public function up() {
        $query = $this->db->get_where('report_columns', ['report_name' => 'audit_report', 'report_column_type' => 'answer_attachment']);
        if ($query->num_rows() == 0) {
            $data = [
                'report_column_name' => 'Answer Attachment',
                'report_column_type' => 'answer_attachment',
                'report_name' => 'audit_report',
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->db->insert('report_columns', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
