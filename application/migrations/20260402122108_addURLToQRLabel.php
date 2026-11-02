<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddURLToQRLabel extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('qr_label_upload')) {
            if (!$this->db->field_exists('qr_label_url', 'qr_label_upload')) {
                $fields = array(
                    'qr_label_url' => array(
                        'type'       => 'TEXT',
                        'null'       => TRUE,
                        // 'default' => '', // Note: TEXT columns often can't have defaults in some SQL dialects
                    ),
                    'qr_label_type' => array(
                        'type'       => 'Varchar',
                        'constraint' => 255,
                        'null'       => TRUE,
                        'default' => 'file',
                        'comment' => 'qr label type for file & url', // Column comment
                    ),
                );
                
                // Add the column to the table
                $this->dbforge->add_column('qr_label_upload', $fields);
            

                echo "Column 'qr_label_url' added to 'qr_label_upload' table successfully.\n";
            } else {
                echo "Column 'qr_label_url' already exists in table 'qr_label_upload'.";
            }
        } else {
            echo "Table 'qr_label_upload' does not exist.";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
