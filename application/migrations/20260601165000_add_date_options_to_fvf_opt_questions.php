<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_date_options_to_fvf_opt_questions extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('past_days', 'form_via_form_main_fields_opt_questions')) {
            $fields = array(
                'past_days' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'null'       => FALSE,
                    'comment'    => 'Allowed past days for date type option question',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields_opt_questions', $fields);
            echo "Added 'past_days' column to 'form_via_form_main_fields_opt_questions' table.\n";
        } else {
            echo "'past_days' column already exists in 'form_via_form_main_fields_opt_questions' table. Skipping addition.\n";
        }

        if (!$this->db->field_exists('future_days', 'form_via_form_main_fields_opt_questions')) {
            $fields = array(
                'future_days' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'null'       => FALSE,
                    'comment'    => 'Allowed future days for date type option question',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_fields_opt_questions', $fields);
            echo "Added 'future_days' column to 'form_via_form_main_fields_opt_questions' table.\n";
        } else {
            echo "'future_days' column already exists in 'form_via_form_main_fields_opt_questions' table. Skipping addition.\n";
        }
    }

    public function down() {
    }
}
