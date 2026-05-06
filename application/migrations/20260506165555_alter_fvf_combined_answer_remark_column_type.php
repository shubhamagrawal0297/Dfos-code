<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@06052026
class Migration_Alter_fvf_combined_answer_remark_column_type extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("ALTER TABLE fvf_combined MODIFY COLUMN answer_remark TEXT NULL, ALGORITHM=INPLACE, LOCK=NONE;");
    }

    public function down() {
        // Add your rollback logic here
    }
}
