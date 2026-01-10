<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModelExpirLabelDynamic extends CI_Migration {

    public function up() {
         // Check if the record already exists
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'module_expiring_soon', 'label_type' => '1']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'label_name'   => 'Expiring Soon',
                'label_type'    => '1',
                'platform_type' => 1,
                'label_slug'=> 'module_expiring_soon',
                'label_description' => 'Module Expiring Soon label',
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
