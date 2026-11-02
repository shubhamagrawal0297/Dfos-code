<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@09092025#ncassigntab_itc
class Migration_Add_tasktome_tab_nc_assign_to_new_dynamic_label_table extends CI_Migration {
    
    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'tab_nc_assign']);
        if ($query->num_rows() == 0) {
            $data = [
                'label_name'   => 'NC Assign',
                'label_type'    => '2',
                'platform_type' => 3,
                'label_slug'=> 'tab_nc_assign',
                'label_description' => 'TTM - NC Assign Tab',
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
