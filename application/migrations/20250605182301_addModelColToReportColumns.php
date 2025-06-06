<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddModelColToReportColumns extends CI_Migration {

   public function up() {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('report_columns', ['report_name' => 'downtime_add_popup', 'report_column_type' => 'model_plan']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'report_column_name'   => 'Model/SKU',
                'report_column_type'    => 'model_plan',
                'report_name'=> 'downtime_add_popup',
                'created_at'    => CURRENT_DATETIME,
            ];
 
            $this->db->insert('report_columns', $data);
         }
    }

    public function down() {
        // Add your rollback logic here
    }
}
