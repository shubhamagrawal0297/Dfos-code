<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_AddUpdateServiceTicketSeverityCategory extends CI_Migration {

    public function up() {
        if ($this->db->table_exists('service_ticket_severity_category')) {
            $this->db->empty_table('service_ticket_severity_category');
        } else {
            echo "Table 'service_ticket_severity_category' does not exist. Skipping.\n";
            return;
        }

        $severity_ids = array(
            'Low'      => 1,
            'Medium'   => 2,
            'High'     => 3,
            'Critical' => 4,
        );

        $categories = array(
            // Critical
            array('Login Failure', 'Critical'),
            array('Authentication issues', 'Critical'),
            array('Password issues', 'Critical'),
            array('Data insertion', 'Critical'),

            // High
            array('User creation', 'High'),
            array('Access provisioning', 'High'),
            array('Mappings', 'High'),
            array('Permissions', 'High'),
            array('Dashboard Access', 'High'),
            array('Report Access', 'High'),
            array('Credential sharing', 'High'),
            array('Password reset', 'High'),
            array('Workflow Assignment', 'High'),
            array('Area Assignment', 'High'),
            array('Part addition', 'High'),
            array('Part deletion', 'High'),
            array('Data correction', 'High'),
            array('Missing data restoration', 'High'),
            array('QAV rescheduling', 'High'),
            array('QAV re-opening', 'High'),
            array('Duplicate PQCS removal', 'High'),
            array('PQCS correction', 'High'),
            array('Self-QAV updates', 'High'),
            array('Data visibility', 'High'),
            array('Report filters', 'High'),
            array('Export issues', 'High'),
            array('Scheduler issues', 'High'),
            array('Machine offline', 'High'),
            array('Machine status issue', 'High'),
            array('Raw data not updating', 'High'),
            array('Raw data discrepancy', 'High'),
            array('Gateway connectivity', 'High'),
            array('IoT communication issue', 'High'),
            array('Data acquisition issue', 'High'),

            // Medium
            array('Specification update', 'Medium'),
            array('Model addition', 'Medium'),
            array('Model update', 'Medium'),
            array('Downtime reason master update', 'Medium'),
            array('Rejection reason master update', 'Medium'),
            array('Product master update', 'Medium'),
            array('Vendor master update', 'Medium'),
            array('Machine master update', 'Medium'),
            array('Line Update', 'Medium'),
            array('Area Update', 'Medium'),
            array('Workflow Update', 'Medium'),
            array('Schedule Update', 'Medium'),
            array('Machine configuration update', 'Medium'),
            array('Shift timing Update', 'Medium'),
            array('Approval Workflow Update', 'Medium'),
            array('Checklist configuration', 'Medium'),
            array('Data synchronization', 'Medium'),
            array('Duplicate data removal', 'Medium'),
            array('Data validation', 'Medium'),
            array('Draft deletion', 'Medium'),
            array('Vendor updates', 'Medium'),
            array('PQCS approvals', 'Medium'),
            array('Audit record management', 'Medium'),
            array('Report updates', 'Medium'),
            array('Dashboard fixes', 'Medium'),
            array('Dashboard validation', 'Medium'),
            array('KPI updates', 'Medium'),
            array('Report generation', 'Medium'),
            array('Dashboard refresh', 'Medium'),
            array('Report logic correction', 'Medium'),
            array('Feature explanation', 'Medium'),
            array('Best practice guidance', 'Medium'),
            array('User onboarding support', 'Medium'),
            array('Performance optimization', 'Medium'),
            array('PLC connectivity', 'Medium'),
            array('Sensor data issue', 'Medium'),
            array('App notification issue', 'Medium'),
            array('Email notifications', 'Medium'),
            array('Email not received', 'Medium'),
            array('Incorrect notifications', 'Medium'),
            array('Auto-email issues', 'Medium'),
            array('Alert configuration', 'Medium'),
            array('Scheduled notification issue', 'Medium'),
            array('Notification delivery failure', 'Medium'),

            // Low
            array('Supplier addition', 'Low'),
            array('Supplier deletion', 'Low'),
            array('Data cleanup', 'Low'),
            array('Record deletion', 'Low'),
            array('Legacy data update', 'Low'),
            array('Historical data update', 'Low'),
            array('Process explanation', 'Low'),
            array('Approval guidance', 'Low'),
            array('User education', 'Low'),
            array('Functional training', 'Low'),
            array('Application guidance', 'Low'),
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
        echo "Table 'service_ticket_severity_category' emptied and seeded with " . count($insert_data) . " categories.\n";
    }

    public function down() {
        // Add your rollback logic here
    }
}
