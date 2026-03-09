<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@06032026 - Add clm dag_run_id to fvf_answers_table as per requested by BOT team
class Migration_Add_clm_dag_run_id_to_fvf_answers_table extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('dag_run_id', 'form_via_form_main_audit_answers')) {
            $fields = array(
                'dag_run_id' => array(
                    'type' => 'VARCHAR',       // Column type
                    'constraint' => 255,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'comment' => 'This field contains the dag_run_id, used to identify which bot executed this audit.', // Column comment
                ),
            );
            $this->dbforge->add_column('form_via_form_main_audit_answers', $fields);
            echo "Column 'dag_run_id' added to 'form_via_form_main_audit_answers' table.\n";
        }else{
            echo "Column 'dag_run_id' already exists in 'form_via_form_main_audit_answers'.\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
