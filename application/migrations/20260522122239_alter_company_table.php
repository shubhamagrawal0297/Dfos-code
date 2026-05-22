<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Alter_company_table extends CI_Migration {

    public function up() {
        // Add your migration logic here
        $this->db->query("ALTER TABLE `companies`
	CHANGE COLUMN `company_address` `company_address` TEXT NULL COLLATE 'latin1_swedish_ci' AFTER `industry_id`,
	CHANGE COLUMN `company_postal_code` `company_postal_code` INT NULL AFTER `company_address`,
	CHANGE COLUMN `company_logo` `company_logo` VARCHAR(255) NULL COLLATE 'latin1_swedish_ci' AFTER `company_postal_code`;");
    }

    public function down() {
        // Add your rollback logic here
    }
}
