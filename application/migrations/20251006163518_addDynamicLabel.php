<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDynamicLabel extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'data_model']);
        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'label_name'   => 'Data Model',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'data_model',
                'label_description' => 'module base data model label',
                'is_flag' => 0,
                'is_on_off' => 1,
                'created_at'    => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
