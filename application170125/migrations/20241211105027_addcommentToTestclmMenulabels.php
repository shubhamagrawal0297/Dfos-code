<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddcommentToTestclmMenulabels extends CI_Migration {
    
    public function up() {
        $this->db->query("ALTER TABLE `menu_labels` MODIFY `textclm` VARCHAR(255) COMMENT 'This is the new comment for the column-test new 21122024';");
    }

    public function down() {
        // Add your rollback logic here
    }
}
