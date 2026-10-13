<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddInsightCheckToComapniesTable extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('dashboard_insight_status', 'companies')) {
            $fields = array(
                'dashboard_insight_status' => array(
                    'type' => 'TINYINT',
                    'constraint' => 1,
                    'null' => FALSE,
                    'default' => 1,
                    'comment' => '1 : Active Insight, 0 : Inactive Insight',
                ),
            );
            $this->dbforge->add_column('companies', $fields);
            echo "Column 'dashboard_insight_status' added to 'companies' table successfully.\n";
        } else {
            echo "Column 'dashboard_insight_status' already exists in 'companies' table.\n";
        }
    }

    public function down() {
        
    }
}
