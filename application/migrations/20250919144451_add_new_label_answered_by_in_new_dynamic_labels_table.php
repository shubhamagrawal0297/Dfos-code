<?php
defined('BASEPATH') OR exit('No direct script access allowed');
#isrepeatquestion - Feature - Repeat question feature to added //@kiran@19092025 - Show answer submitted by in audit detail screen
class Migration_Add_new_label_answered_by_in_new_dynamic_labels_table extends CI_Migration {
    
    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'answer_submitted_by']);
        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'label_name'   => 'Answered By',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'answer_submitted_by',
                'label_description' => 'Audit Detail Activity & TTM',
                'is_flag' => 1,
                'is_on_off' => 0,
                'created_at'    => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
