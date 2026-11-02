<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddQrStringColDataModel extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('qr_string', 'data_model_tags')) {
            // Define the new column
            $fields = array(
                'qr_string' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => '1=use this field to generate QR code', // Column comment
                    'after' => 'is_unique', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('data_model_tags', $fields);
            echo "Column 'qr_string' added to 'data_model_tags' table successfully.\n";
        }
        else {
            echo "Column 'qr_string' already exists in 'data_model_tags'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
