<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// @mitesh@02072025#HiddenQuestionDrillDown 
class Migration_Add_drilldown_columns_to_form_via_form_main_fields_opt_questions extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('rel_option_id', 'form_via_form_main_fields_opt_questions')) {
            // Define the new column
            $fields = array(
                'rel_opt_question_id' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => 11,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'after' => 'option_id',
                    'comment' => 'PK of form_via_form_main_fields_opt_questions',
                ),
                'rel_option_id' => array(
                    'type' => 'INT',       // Column type
                    'constraint' => 11,       // Column length
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'after' => 'rel_opt_question_id',
                    'comment' => 'PK of form_via_form_main_fields_opt_question_options',
                ),
                'drilldown_url' => array(
                    'type' => 'TEXT',       // Column type
                    'null' => TRUE,            // Allow NULL
                    'default' => NULL,         // Optional: Default value
                    'after' => 'rel_option_id',
                    'comment' => 'Drilldown URL in case of hidden question drilldown question',
                ),
            );
            // Add the column to the table
            $this->dbforge->add_column('form_via_form_main_fields_opt_questions', $fields);

            $this->db->query("ALTER TABLE `form_via_form_main_fields_opt_questions` CHANGE COLUMN `option_id` `option_id` INT NULL AFTER `opt_question_id`");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
