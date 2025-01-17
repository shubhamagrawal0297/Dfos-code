<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@10122024 - #databasemigrationfile
class Migrate extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();

        // Ensure CLI access or limit to authorized users
        if (php_sapi_name() !== 'cli') {
            show_error('This script can only be accessed via the command line or by authorized users.');
        }

        $this->load->library('migration');
    }

    public function index()
    {
        //@kiran@21122024 - Added to resolve migration version mismatch issue
        if ($this->db->table_exists('migrations')) {
            $this->db->query("UPDATE migrations SET version = 0");
        }

        // Run the latest migration
        if ($this->migration->latest() === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "Migration successful!";
        }
    }

    public function version($version)
    {
        // Migrate to a specific version
        if ($this->migration->version($version) === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "Migrated to version: $version";
        }
    }
}

?>