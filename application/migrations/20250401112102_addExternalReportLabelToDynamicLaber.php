<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddExternalReportLabelToDynamicLaber extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'tab_external_report', 'label_type' => '1']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'label_name'   => 'External Reports (No Module)',
                'label_type'    => '1',
                'platform_type' => 1,
                'label_slug'=> 'tab_external_report',
                'label_description' => 'External Reports (No Module) Tab',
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
