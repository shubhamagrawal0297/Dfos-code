<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@07012026#ttmsecondarytabformbutton
class Migration_Add_dynamic_label_show_nextsecondary_ttmcard_new_dynamic_label_table extends CI_Migration {
    
    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'show_nextsecondary_ttmcard']);
        if ($query->num_rows() == 0) {
            $data = [
                'label_name'   => 'Show Next Secondary TTM Card',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'show_nextsecondary_ttmcard',
                'label_description' => 'module base show next secondary ttm card',
                'is_flag' => 0,
                'is_on_off' => 1,
                'created_at'    => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
            echo "Dynamic label 'Show Next Secondary TTM Card' added successfully.";
        }else{
            echo "Dynamic label 'Show Next Secondary TTM Card' already exists.";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
