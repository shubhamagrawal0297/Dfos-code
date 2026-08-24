<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@22082026#passwordHashMigration
class Migration_Widen_password_columns extends CI_Migration {

    public function up() {
        // NULL allowed (rather than NOT NULL) so this ALTER can never fail against
        // existing rows regardless of the column's current nullability/content.
        if ($this->db->field_exists('password', 'users')) {
            $this->db->query("ALTER TABLE `users` MODIFY `password` VARCHAR(255) NULL");
            echo "Column 'users.password' widened to VARCHAR(255).\n";
        }

        if ($this->db->field_exists('password', 'signup_temp')) {
            $this->db->query("ALTER TABLE `signup_temp` MODIFY `password` VARCHAR(255) NULL");
            echo "Column 'signup_temp.password' widened to VARCHAR(255).\n";
        }
    }

    public function down() {
        // Add your rollback logic here
    }
}
