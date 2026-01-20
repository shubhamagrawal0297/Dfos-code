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
        
        $this->db->trans_start();
        //@kiran@16052025#migrationskipexcuted
        // Store all migration files in database
        $this->storeMigrationFiles();

        // Run the latest migration
        if ($this->migration->latest() === FALSE) {
            $this->db->trans_rollback();
            show_error($this->migration->error_string());
        } else {
            // Update execution status for successful migrations
            $this->_update_executed_migrations();
            $this->db->trans_commit();
            echo "\nMigration successful!\n";
        }
    }

    public function version($version)
    {
        // Migrate to a specific version
        if ($this->migration->version($version) === FALSE) {
            show_error($this->migration->error_string());
        } else {
            echo "  \nMigrated to version: $version\n";
        }
    }
    
    //@kiran@16052025#migrationskipexcuted
    protected function storeMigrationFiles()
    {
        // Ensure migration_files table exists
        $this->_verify_migration_tracking_table();

        $migration_files = $this->migration->find_migrations();
        foreach ($migration_files as $version => $file_path) {
            $file_name = basename($file_path, '.php');
            $exists = $this->db->where('file_name', $file_name)
                    ->get('migration_files')
                    ->row();
            if (!$exists) {
                $this->db->insert('migration_files', [
                    'file_name' => $file_name,
                    'status' => FALSE,
                    'executed_at' => NULL
                ]);
            }
        }
    }
    //@kiran@16052025#migrationskipexcuted
    protected function _verify_migration_tracking_table()
    {
        if (!$this->db->table_exists('migration_files')) {
            $this->load->dbforge();
            $this->dbforge->add_field([
                'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE],
                'file_name' => ['type' => 'TEXT','comment' => 'Migration file name'],
                'status' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0,'comment' => 'Migration status 0 as migration pending , 1 : migration done'],
                'executed_at' => ['type' => 'DATETIME', 'null' => TRUE,'comment' => 'Migration executed at'],
            ]);
            $this->dbforge->add_key('id', TRUE);
            // Add index with key length (e.g., first 100 characters)
            $this->dbforge->add_key('file_name(400)'); // Specify length for TEXT index
            $this->dbforge->create_table('migration_files');
        }
    }
    //@kiran@16052025#migrationskipexcuted
    protected function _update_executed_migrations()
    {
        $this->db->where('status', FALSE)
            ->update('migration_files', [
                'status' => TRUE,
                'executed_at' => date('Y-m-d H:i:s')
            ]);
    }
}

?>