<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// @mitesh@22042024#scoring_in_hidden_question
class Migration_Alter_form_via_form_field_type_add_scoring_type extends CI_Migration {

    public function up() {
        $query = $this->db->get_where('form_via_form_field_types', ['fvf_field_type_name' => 'scoring']);
        if ($query->num_rows() == 0) {
            // Insert the record if it does not exist
            $data = [
                'fvf_field_type_name' => 'Scoring',
                'fvf_field_type_label' => 'Scoring',
                'fvf_field_type_status' => '0'
            ];
            $this->db->insert('form_via_form_field_types', $data);

            echo "scoring answer type added in form_via_form_field_types table\n";


        }
        else
        {
            echo "scoring answer type already exist in form_via_form_field_types table -- Skipping migration\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
