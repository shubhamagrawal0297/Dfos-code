<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Change_ttm_secondary_form_line_month_filter_display_values extends CI_Migration {

    public function up() {
        $this->db->where('label_slug', 'show_ttm_line_filter');
        $this->db->update('new_dynamic_label', array('label_name' => 'Select Line'));

        $this->db->where('label_slug', 'show_ttm_audit_date_filter');
        $this->db->update('new_dynamic_label', array('label_name' => 'Select Date'));
    }

    public function down() {
        
    }
}
