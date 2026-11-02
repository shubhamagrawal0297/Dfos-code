<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddRemoveRaisedTicketAction extends CI_Migration {

    public function up() {
        // Add your migration logic here
        if($this->db->table_exists('user_persona_screens')) {

            $table_name = 'user_persona_screens';
            $slug = 'raise_ticket';

            // 1. Check if the row exists
            $query = $this->db->get_where($table_name, array('name_slug' => $slug));
            if ($query->num_rows() > 0) {
                // 2. Row exists, proceed to delete
                $this->db->where('name_slug', $slug);
                $this->db->delete($table_name);
                // Optional: Log for debugging if running via CLI
                echo("Migration: Successfully deleted '$slug' from '$table_name'.");
            } else {
                // 3. Row does not exist, do nothing
                echo("Migration: '$slug' not found in '$table_name'. Skipping delete.");
            }

        }else{
            echo "Table 'user_persona_screens' does not exist.";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
