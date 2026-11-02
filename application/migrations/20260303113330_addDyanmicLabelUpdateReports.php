<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddDyanmicLabelUpdateReports extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('new_dynamic_label')) {
            echo "Table 'new_dynamic_label' does not exist.\n";
        } else {
            // Define the data to be updated
              // Define the data to be updated
            $data2 = array(
                'label_name' => 'Reports'
            );

            // Define the WHERE conditions
            $this->db->where('label_slug', 'diy_report_menu');
            $this->db->where('label_type', '2');
            $this->db->where('is_flag', 0);

            // Execute the update on the table
            $this->db->update('new_dynamic_label', $data2);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
