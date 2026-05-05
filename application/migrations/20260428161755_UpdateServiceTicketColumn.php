<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_UpdateServiceTicketColumn extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('service_tickets')) {
           $fields_to_fix = ['service_remark', 'closed_remark', 'issue_related_to', 'issue_attachment'];
            $fields_config = [];

            foreach ($fields_to_fix as $field) {
                if ($this->db->field_exists($field, 'service_tickets')) {
                    // Double check it's not already TEXT to avoid redundant ALTERS
                    $query = $this->db->query("SELECT DATA_TYPE FROM information_schema.COLUMNS 
                                            WHERE TABLE_NAME = 'service_tickets' 
                                            AND COLUMN_NAME = '$field' 
                                            AND TABLE_SCHEMA = DATABASE()")->row();

                    if ($query && strtolower($query->DATA_TYPE) === 'varchar') {
                        $fields_config[$field] = array('type' => 'TEXT', 'null' => TRUE);
                    }
                }
            }

            if (!empty($fields_config)) {
                $this->dbforge->modify_column('service_tickets', $fields_config);
                echo "Successfully updated " . implode(', ', array_keys($fields_config)) . " to TEXT.\n";
            } else {
                echo "No fields needed updating or fields do not exist.\n";
            }
        }else {
            echo "service_tickets Table does not exist";
        }
    }

    public function down() {
        // Add your rollback logic here

    }
}
