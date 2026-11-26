<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Add_multi_print_to_data_model extends CI_Migration {

    public function up()
    {
        if (!$this->db->table_exists('data_model')) {
            echo "Table 'data_model' does not exist.\n";
            return;
        }
        if ($this->db->field_exists('multi_print', 'data_model')) {
            echo "Column 'multi_print' already exists in 'data_model'.\n";
            return;
        }

        // Appended at the end so MySQL can use a metadata-only change.
        // ALGORITHM=INSTANT refuses the statement instead of copying the table.
        $this->runOnlineAlter(
            "ALTER TABLE `data_model` ADD COLUMN `multi_print` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1=allow multi sticker print, 0=single print only', ALGORITHM=INSTANT"
        );
        echo "Column 'multi_print' added to 'data_model' without a table rebuild.\n";
    }

    public function down()
    {
        if (!$this->db->table_exists('data_model') || !$this->db->field_exists('multi_print', 'data_model')) {
            return;
        }
        $this->runOnlineAlter(
            "ALTER TABLE `data_model` DROP COLUMN `multi_print`, ALGORITHM=INSTANT"
        );
    }

    private function runOnlineAlter($sql)
    {
        $dbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $changed = $this->db->query($sql);
        $error = $this->db->error();
        $this->db->db_debug = $dbDebug;
        if ($changed !== false) {
            return;
        }
        $message = isset($error['message']) ? $error['message'] : 'unknown database error';
        show_error('The data_model change was not applied. A locking table rebuild was not attempted. ' . $message);
    }
}
