<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@25052026#FlowyChanges
/**
 * Add form_sequence to form_via_form_main_forms for secondary form chain ordering.
 * SF1 = 1, SF2 = 2, SF3 = 3, etc. (per linked_main_form workflow).
 */
class Migration_Add_form_sequence_to_form_via_form_main_forms_table extends CI_Migration {

    public function up()
    {
        if (!$this->db->field_exists('form_sequence', 'form_via_form_main_forms')) {
            $fields = array(
                'form_sequence' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                    'null'       => FALSE,
                    'default'    => 0,
                    'comment'    => 'Sequence order of secondary forms in workflow chain (SF1=1, SF2=2, ...)',
                    'after'      => 'linked_main_form',
                ),
            );
            $this->dbforge->add_column('form_via_form_main_forms', $fields);
            echo "Column 'form_sequence' added to 'form_via_form_main_forms' table successfully.\n";
        } else {
            echo "Column 'form_sequence' already exists in 'form_via_form_main_forms' table. Skipping addition.\n";
        }

        $this->_backfillExistingSecondaryFormSequence();
    }

    public function down()
    {
        if ($this->db->field_exists('form_sequence', 'form_via_form_main_forms')) {
            $this->dbforge->drop_column('form_via_form_main_forms', 'form_sequence');
            echo "Column 'form_sequence' dropped from 'form_via_form_main_forms' table.\n";
        }
    }

    /**
     * Assign initial sequence to existing secondary forms by created_at per workflow.
     */
    private function _backfillExistingSecondaryFormSequence()
    {
        $rows = $this->db->query("
            SELECT fvf_main_form_id, linked_main_form
            FROM form_via_form_main_forms
            WHERE is_secondary = 1
              AND linked_main_form IS NOT NULL
              AND linked_main_form > 0
              AND deleted_at = '0000-00-00 00:00:00'
            ORDER BY linked_main_form ASC, created_at ASC
        ")->result();

        if (!$rows) {
            echo "No secondary forms found for form_sequence backfill.\n";
            return;
        }

        $currentMainFormId = null;
        $sequence = 0;
        foreach ($rows as $row) {
            if ($row->linked_main_form != $currentMainFormId) {
                $currentMainFormId = $row->linked_main_form;
                $sequence = 0;
            }
            $sequence++;
            $this->db->where('fvf_main_form_id', $row->fvf_main_form_id);
            $this->db->update('form_via_form_main_forms', array('form_sequence' => $sequence));
        }

        echo "Backfilled form_sequence for " . count($rows) . " secondary form(s).\n";
    }
}
//end@mitesh@25052026#FlowyChanges
