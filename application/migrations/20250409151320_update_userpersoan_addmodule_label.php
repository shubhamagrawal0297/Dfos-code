<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Update_userpersoan_addmodule_label extends CI_Migration {

    public function up() {
        $dbquery = $this->db->query("SELECT * FROM user_persona_access_levels WHERE name_slug_access = 'admin_controls_add_module' AND name = 'Add Module (Only IT admin)'");
        if($dbquery->num_rows() == 0){
            $this->db->query("UPDATE `user_persona_access_levels` SET `name`='Add Module (Only IT admin)' WHERE name_slug_access = 'admin_controls_add_module'");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
