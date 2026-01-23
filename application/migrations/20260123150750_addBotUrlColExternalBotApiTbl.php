<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddBotUrlColExternalBotApiTbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->field_exists('bot_url', 'dataAPi')) {
            // Define the new column
            $fields = array(
                'bot_url' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,
                    'default' => NULL,       // Optional: Default value
                    'comment' => '', // Column comment
                    'after' => 'parameters', // Column comment
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('dataAPi', $fields);
            echo "Column 'bot_url' added to 'dataAPi' table successfully.\n";
        }
        else {
            echo "Column 'bot_url' already exists in 'dataAPi'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
