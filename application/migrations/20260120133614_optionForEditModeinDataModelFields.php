<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_OptionForEditModeinDataModelFields extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('editable', 'data_model_tags')) {
            // Define the new column
            $fields = array(
                'editable' => array(
                    'type' => 'INT',       // Column type
                    'null' => TRUE,
                    'default' => 0,       // Optional: Default value
                    'comment' => '1=allow to edit, 0=disallow', // Column comment
                    'after' => 'qr_string', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('data_model_tags', $fields);
            echo "Column 'editable' added to 'data_model_tags' table successfully.\n";
        }
        else {
            echo "Column 'editable' already exists in 'data_model_tags'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
