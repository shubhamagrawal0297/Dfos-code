<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Update_fvf_fields_pastdays_field_typechange extends CI_Migration {

    public function up()
    {
        // Check if past_days is not already INT type
        if (!$this->is_column_int('form_via_form_main_fields', 'past_days')) {
            $this->db->query("
                ALTER TABLE `form_via_form_main_fields` 
                CHANGE COLUMN `past_days` `past_days` INT NOT NULL DEFAULT 0 AFTER `radio_viewtype`
            ");
            echo "Fields past_days Datatype changed";
        }

        // Check if future_days is not already INT type
        if (!$this->is_column_int('form_via_form_main_fields', 'future_days')) {
            $this->db->query("
                ALTER TABLE `form_via_form_main_fields` 
                CHANGE COLUMN `future_days` `future_days` INT NOT NULL DEFAULT 0 AFTER `past_days`
            ");
            echo "Fields future_days Datatype changed";
        }
    }

    public function down() {
        // Add your rollback logic here
    }

    private function is_column_int($table, $column)
    {
        $query = $this->db->query("SHOW COLUMNS FROM `$table` WHERE Field = '$column'");
        if (!$query || $query->num_rows() === 0) {
            return false; // Column doesn't exist
        }
        $result = $query->row();
        $type = strtolower(trim($result->Type));
        // Strict check for only 'int' type (not tinyint, smallint, etc)
        return $type === 'int';
    }
}
