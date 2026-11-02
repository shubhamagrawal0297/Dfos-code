<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@22072025#areainActivityTTm - 391542 - Area to be shown in Activity & TTM listing screen.
class Migration_Add_new_area_label_for_module_flags_in_new_dynamic_labels_table extends CI_Migration {

    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'area_activity_ttm_list']);
        if ($query->num_rows() == 0) {

            //OLD label slug to be deleted
            $this->db->query("DELETE FROM new_dynamic_label WHERE label_slug = 'area_audit_list'");

            // Insert only if it does not exist
            $data = [
                'label_name'   => 'Area',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'area_activity_ttm_list',
                'label_description' => 'Activity & TTM',
                'is_flag' => 1,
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
