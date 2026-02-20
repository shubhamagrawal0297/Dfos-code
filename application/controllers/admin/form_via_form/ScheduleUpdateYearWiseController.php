<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/*
Created by: @kiran@31122024
Description: Create bulk schedules for the year 2025 by copying them from the year 2024 (Dabur India)
*/
class ScheduleUpdateYearWiseController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
        $this->load->model('FormViaFormScheduleModel');
    }

    public function scheduleReinsert($year = null)
    {
        echo "This functionality has been disabled";
        die();
        
        $year = 2024;
        $module_id = 1009; // Supported module IDs: 754,768,997,998,1034,1050,1365,1367,1009
        $form_id = null;
        $excluded_plants = [331, 332];

        if (!$module_id) {
            echo "Module ID not provided.";
            exit;
        }

        // Step 1: Fetch schedules for the specified year
        $args = [
            "module_id" => $module_id,
            "form_id" => $form_id,
            "excluded_plants" => $excluded_plants
        ];

        $schedules = $this->getSchedulesForYear($args, $year);

        if (empty($schedules)) {
            echo "No schedules found for the year $year.";
            exit;
        }

        // Step 2: Begin database transaction
        $this->db->trans_start();

        $chunkSize = 50; // Process schedules in chunks
        $schedule_chunks = array_chunk($schedules, $chunkSize);
        
        foreach ($schedule_chunks as $chunk) {
            foreach ($chunk as $schedule) {
                $new_schedule = $this->insertSchedulesForYear($schedule);

                if ($new_schedule) {
                    $interval_created = $this->FormViaFormScheduleModel->createScheduleIntervals($new_schedule);
                    if (!$interval_created) {
                        $this->db->trans_rollback();
                        exit("Error inserting intervals for schedule ID: " . $new_schedule->fvf_schedule_id);
                    }
                } else {
                    $this->db->trans_rollback();
                    exit("Error inserting schedule.");
                }
            }
        }

        // Step 3: Commit the transaction
        $this->db->trans_commit();

        echo "Schedules and intervals successfully updated to 2025 for module ID $module_id.";
    }

    private function getSchedulesForYear($args, $year)
    {
        $module_id = $args['module_id'];
        $form_id = $args['form_id'];
        $excluded_plants = $args['excluded_plants'];

        $this->db->select('s.*');
        $this->db->from('form_via_form_schedules s');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = s.fvf_main_form_id');
        $this->db->where('s.module_id', $module_id);

        if ($form_id) {
            $this->db->where('s.fvf_main_form_id', $form_id);
        }

        if (!empty($excluded_plants)) {
            $this->db->where_not_in('s.plant_id', $excluded_plants);
        }

        $this->db->where('s.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('YEAR(s.fvf_schedule_startdate)', $year);
        $this->db->group_by("s.fvf_schedule_id");
        
        //$this->db->limit(1);

        return $this->db->get()->result_array();
    }

    private function insertSchedulesForYear($schedule)
    {
        $new_startdate = '2025-01-01';
        $new_enddate = '2025-12-31';

        $insertData = $schedule;
        $insertData['fvf_schedule_startdate'] = $new_startdate;
        $insertData['fvf_schedule_enddate'] = $new_enddate;
        $insertData['created_at'] = CURRENT_DATETIME;

        unset($insertData['fvf_schedule_id']); // Remove primary key for new insertion

        $this->db->insert('form_via_form_schedules', $insertData);
        $new_schedule_id = $this->db->insert_id();

        if ($new_schedule_id) {
            $insertData['fvf_schedule_id'] = $new_schedule_id;

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfScheduleCombined($new_schedule_id,'application/controllers/admin/form_via_form/ScheduleUpdateYearWiseController.php > insertSchedulesForYear');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            return (object) $insertData;
        }

        return false;
    }
}
