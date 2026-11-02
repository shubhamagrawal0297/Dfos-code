<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddWaterMarkDetailToChecksheetControl extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('is_watermark_datetime', 'form_via_form_main_forms')) {
            $fields = array(
                'is_watermark_datetime' => array(
                    'type'       => 'TINYINT',
                    'constraint' => '1',
                    'default'    => '0',
                    'comment'    => 'Show date/time as watermark on camera captured answer images',
                ),
            );

            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'is_watermark_datetime' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'is_watermark_datetime' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('is_watermark_location', 'form_via_form_main_forms')) {
            $fields = array(
                'is_watermark_location' => array(
                    'type'       => 'TINYINT',
                    'constraint' => '1',
                    'default'    => '0',
                    'comment'    => 'Show location as watermark on camera captured answer images',
                ),
            );

            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'is_watermark_location' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'is_watermark_location' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }
    }

    public function down() {
       
    }
}
