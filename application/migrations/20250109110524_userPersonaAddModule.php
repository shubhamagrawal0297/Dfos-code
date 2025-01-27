<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_UserPersonaAddModule extends CI_Migration {
    // @maulik@09012025 - ## Add new screen "Admin controls" and new control "Add Module"
    // Database queries to add screen and control in user persona
    public function up() {
        $dbquery = $this->db->query("SELECT * FROM user_persona_screens WHERE name_slug = 'admin_controls'");
        if($dbquery->num_rows() == 0){
            $this->db->query("INSERT INTO `user_persona_screens` (`name`, `name_slug`, `created_at`) VALUES ('Admin controls', 'admin_controls', '2025-01-09 11:06:13');");
            $this->db->query("INSERT INTO `user_persona_access_levels` (`screen_id`, `name`, `name_slug_access`, `created_at`) VALUES ('7', 'Add Module', 'admin_controls_add_module', '2025-01-09 11:06:13');");
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
