<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_datetime_in_form_via_form_field_types extends CI_Migration
{

    public function up()
    {
        // Add your migration logic here
        // Check if the record already exists
        $query = $this->db->get_where('form_via_form_field_types', ['fvf_field_type_name' => 'DateTime']);

        if ($query->num_rows() == 0) {
            // Insert only if it does not exist
            $data = [
                'fvf_field_type_name'   => 'DateTime',
                'fvf_field_type_label'    => 'DateTime',
                'fvf_field_type_status' => 0,
            ];

            $this->db->insert('form_via_form_field_types', $data);
        }
    }

    public function down()
    {
        // Add your rollback logic here
    }
}
