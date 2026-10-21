<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@10122024 - #databasemigrationfile
class Migration extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Ensure this controller is only accessible via CLI
        if (!$this->input->is_cli_request()) {
            exit('This command can only be run from the command line.');
        }
    }

    public function create($name) {
        // Ensure a migration name is provided
        if (empty($name)) {
            echo "Error: Migration name is required.\n";
            return;
        }

        // Generate a timestamp
        $timestamp = date('YmdHis');
        $filename = "{$timestamp}_{$name}.php";
        $filepath = APPPATH . "migrations/" . $filename;

        // Check if the migrations folder exists
        if (!is_dir(APPPATH . "migrations")) {
            mkdir(APPPATH . "migrations", DIR_WRITE_MODE, true);
        }

        // Generate the migration class template
        $class_name = ucfirst($name);
$template =
"<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_{$class_name} extends CI_Migration {

    public function up() {
        // Add your migration logic here
    }

    public function down() {
        // Add your rollback logic here
    }
}
";
        // Write the file
        if (file_put_contents($filepath, $template)) {
            echo "Migration file created: {$filepath}\n";
        } else {
            echo "Error: Could not create migration file.\n";
        }
    }
}
?>