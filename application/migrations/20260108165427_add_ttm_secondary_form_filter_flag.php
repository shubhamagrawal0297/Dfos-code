<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_ttm_secondary_form_filter_flag extends CI_Migration {

    public function up() {
        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'show_ttm_line_filter']);
        if ($query->num_rows() == 0) {
            $data = [
                'label_name'   => 'Show line filter to TTM Secondary Form Filter',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'show_ttm_line_filter',
                'label_description' => 'Show line filter to TTM Secondary Form Filter',
                'is_flag' => 0,
                'is_on_off' => 1,
                'created_at'    => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
            echo "Dynamic label 'Show line filter to TTM Secondary Form Filter' added successfully.";
        }else{
            echo "Dynamic label 'Show line filter to TTM Secondary Form Filter' already exists.";
        }

        $query = $this->db->get_where('new_dynamic_label', ['label_slug' => 'show_ttm_audit_date_filter']);
        if ($query->num_rows() == 0) {
            $data = [
                'label_name'   => 'Show audit date filter to TTM Secondary Form Filter',
                'label_type'    => '2',
                'platform_type' => 2,
                'label_slug'=> 'show_ttm_audit_date_filter',
                'label_description' => 'Show audit date filter to TTM Secondary Form Filter',
                'is_flag' => 0,
                'is_on_off' => 1,
                'created_at'    => CURRENT_DATETIME,
            ];
            $this->db->insert('new_dynamic_label', $data);
            echo "Dynamic label 'Show audit date filter to TTM Secondary Form Filter' added successfully.";
        }else{
            echo "Dynamic label 'Show audit date filter to TTM Secondary Form Filter' already exists.";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
