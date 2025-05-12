<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@04042025#RemarkDynamicLabel
class Migration_AddCloneRemarkColumn extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'label_clone_remark']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'label_name'   => 'Clone Remark',
                'label_type'    => '2',
                'platform_type' => 1,
                'label_slug'=> 'label_clone_remark',
                'label_description' => 'Label for Remark while clonning checksheet',
                'is_flag' => 0,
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
