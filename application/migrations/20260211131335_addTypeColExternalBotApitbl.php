<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddTypeColExternalBotApitbl extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if (!$this->db->table_exists('externalBotApi')) {
            echo "Table 'externalBotApi' does not exist.\n";
        } else {
            if (!$this->db->field_exists('bot_type', 'externalBotApi')) {
                // Define the new column
                $fields = array(
                    'bot_type' => array(
                        'type' => 'VARCHAR',       // Column type
                        'constraint' => 150,       // Column length
                        'null' => TRUE,
                        'default' => 'On Submission',       // Optional: Default value
                        'comment' => '', // Column comment
                        'after' => 'dag_run_id', // Column comment
                    ),
                );
                // Add the column to the table
                $this->dbforge->add_column('externalBotApi', $fields);
                echo "Column 'bot_type' added to 'externalBotApi' table successfully.\n";
            }
            else {
                echo "Column 'bot_type' already exists in 'externalBotApi'.\n";
            }
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
