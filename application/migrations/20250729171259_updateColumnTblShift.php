<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_UpdateColumnTblShift extends CI_Migration {

    public function up() {
        // Add your migration logic here

        // if ($this->db->table_exists('tbl_shift')) {
            // $this->db->query("ALTER TABLE tbl_shift MODIFY COLUMN total_hours DECIMAL(5,2)");
        // }
    }

    public function down() {
        // Add your rollback logic here
    }
}
