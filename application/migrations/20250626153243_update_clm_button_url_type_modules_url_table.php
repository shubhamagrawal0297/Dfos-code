<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@26062025#qrlabelredirection - 386950 - Client requires a QR code printed on each route card to show the current state. - (Audit QR)
class Migration_Update_clm_button_url_type_modules_url_table extends CI_Migration {

    public function up() {
        // Check if enum value '4' already exists
        $check_query = $this->db->query("
            SELECT COLUMN_TYPE 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'modules_url' 
            AND COLUMN_NAME = 'button_url_type'
        ");

        if ($check_query->num_rows() > 0) {
            $row = $check_query->row();
            if (strpos($row->COLUMN_TYPE, "'4'") === false) {
                // Only execute if '4' doesn't exist in enum values
                $this->db->query("
                    ALTER TABLE `modules_url`
                    CHANGE COLUMN `button_url_type` `button_url_type` 
                    ENUM('0','1','2','3','4') NOT NULL DEFAULT '1' 
                    COMMENT '1 as Button Report URL, 2 as BOT button, 3 as BOT api call in submit of approval, 4 as Audit-QRcode Report' 
                    COLLATE 'latin1_swedish_ci' AFTER `url_status`
                ");
            }
        }
    }

    public function down() {
        //
    }
}