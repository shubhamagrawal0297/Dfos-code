<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@07102026#RejectedFormCopyApi
class Migration_Add_clonned_from_rejected_form_to_form_via_form_main_forms extends CI_Migration {

    public function up() {
        if (!$this->db->field_exists('clonned_from_rejected_form', 'form_via_form_main_forms')) {
            $fields = array(
                'clonned_from_rejected_form' => array(
                    'type' => 'INT',
                    'null' => TRUE,
                    'default' => NULL,
                    'comment' => 'New form id created when this form was cloned. Empty means it has not been cloned.',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'clonned_from_rejected_form' added to 'form_via_form_main_forms'.\n";
        } else {
            echo "Column 'clonned_from_rejected_form' already exists on 'form_via_form_main_forms'.\n";
        }
    }

    public function down() {
        if ($this->db->field_exists('clonned_from_rejected_form', 'form_via_form_main_forms')) {
            $this->dbforge->drop_column('form_via_form_main_forms', 'clonned_from_rejected_form');
        }
    }
}
