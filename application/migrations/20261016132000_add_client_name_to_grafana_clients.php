<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@bhavesh@16102026#grafanaclient - Name for the single Grafana client
class Migration_Add_client_name_to_grafana_clients extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('grafana_clients')) {
            echo "Table 'grafana_clients' does not exist.\n";
            return;
        }
        if (!$this->db->field_exists('client_name', 'grafana_clients')) {
            $this->dbforge->add_column('grafana_clients', array(
                'client_name' => array(
                    'type' => 'VARCHAR',
                    'constraint' => 150,
                    'null' => TRUE,
                    'after' => 'id',
                ),
            ));
            echo "Column 'client_name' added to 'grafana_clients'.\n";
        } else {
            echo "Column 'client_name' already exists in 'grafana_clients'.\n";
        }
    }

    public function down() {
        if ($this->db->table_exists('grafana_clients') && $this->db->field_exists('client_name', 'grafana_clients')) {
            $this->dbforge->drop_column('grafana_clients', 'client_name');
        }
    }
}
