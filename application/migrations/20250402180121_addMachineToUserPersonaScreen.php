<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddMachineToUserPersonaScreen extends CI_Migration {

    public function up() {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('user_persona_screens', ['name_slug' => 'machine_digital_twin']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'name'   => 'Machine (Digital Twin)',
                'name_slug'    => 'machine_digital_twin',
                'created_at'    => CURRENT_DATETIME,
            ];
 
            $this->db->insert('user_persona_screens', $data);

            $screen_id = $this->db->insert_id();

        }


        $query_ck = $this->db->get_where('user_persona_access_levels', ['name_slug_access' => 'machine_digital_twin_bulkupload']);
        // ,'screen_id' => $screen_id

        if ($query_ck->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'screen_id'    => $screen_id,
                'name'   => 'Bulk Upload Raw Data',
                'name_slug_access' => 'machine_digital_twin_bulkupload',
                'created_at'    => CURRENT_DATETIME,
            ];
 
            $this->db->insert('user_persona_access_levels', $data);
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
