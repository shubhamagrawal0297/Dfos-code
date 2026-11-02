<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Change_theme_type_default_value_for_users_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("ALTER TABLE `users`
                CHANGE COLUMN `theme_type` `theme_type` TINYINT NULL DEFAULT '2' COMMENT 'Theme value default old theme is 1, 2 = new, 3 = dark' AFTER `enable_sso`;
        ");
    }

    public function down() {
        // Add your rollback logic here
    }
}
