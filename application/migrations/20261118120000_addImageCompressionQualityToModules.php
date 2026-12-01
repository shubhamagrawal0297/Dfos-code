<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddImageCompressionQualityToModules extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('image_compression_quality', 'modules')) {
            $fields = array(
                'image_compression_quality' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 20,
                    'default' => 'original',
                    'null' => FALSE,
                    'comment' => 'original keeps uploaded photos unchanged; compressed reduces size for that module',
                ),
            );
            $this->dbforge->add_column('modules', $fields);
            echo "Column 'image_compression_quality' added to 'modules' table successfully.\n";
        } else {
            echo "Column 'image_compression_quality' already exists in 'modules' table.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('image_compression_quality', 'modules')) {
            $this->dbforge->drop_column('modules', 'image_compression_quality');
        }
    }
}
