<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_main_form_answer_to_dynamic_label extends CI_Migration {

    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'main_form_answer']);
        if ($query->num_rows() == 0) {
            $data = [
                'label_name'        => 'Main Form Answer',
                'label_type'        => '2',
                'platform_type'     => 2,
                'label_slug'        => 'main_form_answer',
                'label_description' => 'Main Form Answer filter label',
                'is_flag'           => 0,
                'is_on_off'         => 0,
                'created_at'        => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
        }
    }

    public function down() {
        $this->db->where('label_slug', 'main_form_answer');
        $this->db->delete('new_dynamic_label');
    }
}
