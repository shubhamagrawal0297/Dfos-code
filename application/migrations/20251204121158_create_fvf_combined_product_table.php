<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Create_fvf_combined_product_table extends CI_Migration {

    public function up()
    {
        // Create table only if it does not already exist
        $query = "CREATE TABLE IF NOT EXISTS fvf_combined_product LIKE fvf_combined;";
        $this->db->query($query);
    }

    public function down() {
        // Add your rollback logic here
    }
}
