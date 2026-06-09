<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddupdateRaisedTicketReason extends CI_Migration {

    public function up() {
        if (!$this->db->table_exists('service_ticket_severity_category')) {
            $this->dbforge->add_field(array(
                'category_id' => array(
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => TRUE,
                    'auto_increment' => TRUE
                ),
                'severity_id' => array(
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => TRUE,
                ),
                'category_name' => array(
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => FALSE,
                ),
                'created_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'updated_at' => array(
                    'type'    => 'DATETIME',
                    'null'    => TRUE,
                    'default' => NULL,
                ),
                'deleted_at' => array(
                    'type'    => 'DATETIME',
                    'default' => '0000-00-00 00:00:00'
                ),
            ));

            $this->dbforge->add_key('category_id', TRUE);
            $this->dbforge->add_key('severity_id');
            $this->dbforge->create_table('service_ticket_severity_category');
        } else {
            $this->db->empty_table('service_ticket_severity_category');
        }

        $severity_ids = array(
            'Low'      => 1,
            'Medium'   => 2,
            'High'     => 3,
            'Critical' => 4,
        );

        $categories = array(
            array('Unable to Login', 'Critical'),
            array('Password Reset Required', 'Critical'),
            array('User Access Required', 'Critical'),
            array('Access Removal Required', 'High'),
            array('Role Change Required', 'High'),
            array('Dashboard Access Required', 'High'),
            array('Report Access Required', 'High'),
            array('Module Access Required', 'High'),
            array('User Mapping Issue', 'High'),
            array('Approval Access Issue', 'High'),
            array('New User Creation', 'Critical'),
            array('Existing User Modification', 'Critical'),
            array('Login Page Error', 'Critical'),
            array('SKU Creation', 'High'),
            array('SKU Modification', 'High'),
            array('Machine Addition', 'Medium'),
            array('Machine Modification', 'Medium'),
            array('Master Update', 'Medium'),
            array('Mould Master Update', 'Medium'),
            array('Department Master Update', 'Medium'),
            array('Resource Mapping Update', 'Medium'),
            array('Shift Mapping Update', 'Medium'),
            array('Specification Update', 'Medium'),
            array('Parameter Update', 'Medium'),
            array('Workflow Mapping Update', 'Medium'),
            array('Static Value Addition', 'Low'),
            array('PM Schedule Update', 'Medium'),
            array('Historical Data Upload Request', 'Low'),
            array('Dashboard Not Loading', 'High'),
            array('Dashboard Data Incorrect', 'Medium'),
            array('Dashboard Data Missing', 'Medium'),
            array('Dashboard Refresh Issue', 'High'),
            array('Dashboard Calculation Issue', 'Medium'),
            array('Report Not Generating', 'Medium'),
            array('Report Data Incorrect', 'Medium'),
            array('Report Download Issue', 'Medium'),
            array('Filter Not Working', 'Medium'),
            array('Date Filter Issue', 'Medium'),
            array('Data Visibility Issue', 'Medium'),
            array('Dashboard Access Issue', 'Medium'),
            array('Report Label Issue', 'Low'),
            array('Count Mismatch in Dashboard', 'Medium'),
            array('OEE Report Issue', 'Medium'),
            array('Form Submission Issue', 'High'),
            array('Workflow Not Working', 'High'),
            array('Approval Flow Issue', 'High'),
            array('Notification Not Received', 'Medium'),
            array('Validation Error', 'Medium'),
            array('Button Not Working', 'High'),
            array('Dropdown Not Working', 'High'),
            array('Search Option Not Working', 'High'),
            array('Data Save Issue', 'Critical'),
            array('Application Slow Performance', 'High'),
            array('Application Crash', 'Critical'),
            array('UI Alignment Issue', 'Low'),
            array('Text Visibility Issue', 'High'),
            array('Auto Logout Issue', 'Low'),
            array('Mobile View Issue', 'Medium'),
            array('Workflow Configuration Request', 'Medium'),
            array('New Field Addition Request', 'Medium'),
            array('Question Addition Request', 'Medium'),
            array('Data Not Reflecting', 'High'),
            array('Data Delay Issue', 'Medium'),
            array('Incorrect Data Showing', 'Medium'),
            array('Missing Data', 'High'),
            array('Duplicate Data', 'Low'),
            array('Live Data Not Updating', 'High'),
            array('Shift Data Incorrect', 'Medium'),
            array('Data Upload Failure', 'Critical'),
            array('Machine Connectivity Issue', 'High'),
            array('IoT Device Offline', 'High'),
            array('Machine Status Incorrect', 'High'),
            array('Gateway Issue', 'Medium'),
            array('Server Down', 'Critical'),
            array('Application Not Accessible', 'Critical'),
            array('Slow System Performance', 'High'),
            array('Configuration Issue', 'High'),
            array('New Feature Request', 'Low'),
            array('Dashboard Enhancement Request', 'Low'),
            array('Report Enhancement Request', 'Low'),
            array('Workflow Enhancement Request', 'Low'),
            array('UI Enhancement Request', 'Low'),
            array('New Dashboard Requirement', 'Low'),
            array('New Report Requirement', 'Low'),
            array('Additional Validation Requirement', 'Low'),
            array('Logic Change Request', 'Low'),
            array('Training Support Required', 'Low'),
            array('Configuration Support Required', 'Low'),
            array('Data Verification Required', 'Low'),
            array('Site Visit Support Required', 'Low'),
            array('General Technical Support', 'Low'),
            array('Unable to submit the data', 'Critical'),
            array('Unable to select machine/area', 'Critical'),
            array('Schedule Update', 'Medium'),
            array('Email notification not working', 'Medium'),
            array('App notification not working', 'Medium'),
            array('High Loading Time', 'Medium'),
            array('Hardware not working', 'Medium'),
            array('Others', 'Medium'),
        );

        $insert_data = array();
        foreach ($categories as $category) {
            $insert_data[] = array(
                'severity_id'   => $severity_ids[$category[1]],
                'category_name' => $category[0],
                'created_at'    => CURRENT_DATETIME,
                'updated_at'    => CURRENT_DATETIME,
            );
        }

        if (!empty($insert_data)) {
            $this->db->insert_batch('service_ticket_severity_category', $insert_data);
        }
        echo "Table 'service_ticket_severity_category' reset and seeded successfully.\n";
    }

    public function down() {
        // Add your rollback logic here
    }
}
