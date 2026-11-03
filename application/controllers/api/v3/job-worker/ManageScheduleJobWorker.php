<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';
//mitesh@22012026#ScheduleJobWorker
class ManageScheduleJobWorker extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        /*error_reporting(E_ALL);
        ini_set('display_errors', '1');*/
    }

    // Entrypoint. Accepts CLI args or GET/POST params
    public function run_get($fvfScheduleId)
    {
        try {
            $this->process_schedules([$fvfScheduleId]);
            log_message('info', "FVF_Schedule_Combined: Success - Job with {$fvfScheduleId} executed successfully");
            echo true;
            die;
        } catch (Exception $e) {
            //echo "Error: " . $e->getMessage() . "\n";
            log_message('info', "FVF_Schedule_Combined: Error: " . $e->getMessage());
            echo false;
            die;
        }
    }

    protected function process_schedules(array $fvfScheduleIds)
    {
        $this->db->trans_begin(); // ✅ Start ONE global transaction
        try {
            $i = 0;
            while ($i < count($fvfScheduleIds)) {
                $fvfScheduleId = (int)$fvfScheduleIds[$i];

                $this->delete_existing_data($fvfScheduleId);

                $schedule_data = $this->get_schedule_data($fvfScheduleId);

                if (empty($schedule_data)) {
                    // echo "No audit data for audit_id {$audit_id}\n";
                    log_message('info', "FVF_Schedule_Combined: No schedule data for schedule_id {$fvfScheduleId}");
                    $i++;
                    continue;
                }

                $this->insert_fvf_schedule_combined_data($schedule_data);

                $i++;
            }
            // ✅ Commit once everything is done
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                log_message('error', 'FVF_Schedule_Combined: Transaction failed');
            } else {
                $this->db->trans_commit();
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'FVF_Schedule_Combined Exception: ' . $e->getMessage());
        }
    }

    protected function delete_existing_data(int $fvfScheduleId)
    {
        log_message('info', "FVF_Schedule_Combined: Deleting data for schedule_id: {$fvfScheduleId} if exists");
        try {
            $fvfCombinedTable = "fvf_schedule_combined";

            $this->db->where('fvf_schedule_id', $fvfScheduleId);
            $this->db->delete($fvfCombinedTable);
            $affected = $this->db->affected_rows();

            if ($affected === 0) {
                log_message('info', "FVF_Schedule_Combined: No data found for schedule_id: {$fvfScheduleId}");
            } else {
                log_message('info', "FVF_Schedule_Combined: $affected rows deleted successfully for schedule_id: {$fvfScheduleId}");
            }
        } catch (Exception $e) {
            log_message('info', "FVF_Schedule_Combined: Error deleting data for schedule_id {$fvfScheduleId}: {$e->getMessage()}");
            throw $e;
        }
    }

    protected function get_schedule_data(int $fvfScheduleId)
    {
        $sql = "SELECT
                -- /* ---------- Schedule table ---------- */
                s.fvf_schedule_id,
                s.module_id,
                s.company_id,
                s.fvf_main_form_id,
                mf.fvf_main_form_name,

                s.site_id,
                st.site_name,

                s.plant_id,
                p.plant_name,

                s.area_id,
                a.department_name as area_name,

                s.shift_id,
                sh.shift_name,

                s.resource_id,
                r.location_name as resource_name,

                s.subresource_id,
                sr.subresource_name,

                s.fvf_schedule_type,
                s.fvf_schedule_users,
                s.fvf_schedule_frequency,
                s.fvf_schedule_startdate,
                s.fvf_schedule_enddate,
                s.fvf_schedule_frequency_days,
                s.fvf_schedule_frequency_daily,
                s.fvf_schedule_scheduled_by,

                s.created_at   AS schedule_created_at,
                s.updated_at   AS schedule_updated_at,
                s.deleted_at   AS schedule_deleted_at,

                s.fvf_schedule_status,
                s.schedule_json_data,
                s.reference_audit_id,
                s.bot_engine,
                s.active_days,

                -- /* ---------- Interval table ---------- */
                i.id           AS interval_id,
                i.user_id,
                CONCAT(u.firstname, ' ', u.lastname) AS user_name,
                i.startdate,
                i.enddate,
                i.audit_id,
                i.is_allow_once,
                i.is_skip,
                i.is_notplanned_marked,
                i.created_at   AS interval_created_at,
                i.updated_at   AS interval_updated_at

            FROM form_via_form_schedules s
            INNER JOIN form_via_form_schedule_intervals i
                ON i.fvf_schedule_id = s.fvf_schedule_id

            /* ---------- Optional master joins (LEFT JOIN = safe) ---------- */
            LEFT JOIN form_via_form_main_forms mf
                ON mf.fvf_main_form_id = s.fvf_main_form_id

            LEFT JOIN sites st
                ON st.site_id = s.site_id

            LEFT JOIN plants p
                ON p.plant_id = s.plant_id

            LEFT JOIN departments a
                ON a.department_id = s.area_id

            LEFT JOIN tbl_shift sh
                ON sh.shift_id = s.shift_id

            LEFT JOIN locations r
                ON r.location_id = s.resource_id

            LEFT JOIN subresources sr
                ON sr.subresource_id = s.subresource_id

            LEFT JOIN users u
                ON u.user_id = i.user_id

            where s.fvf_schedule_id = ?";

        return $this->db->query($sql, [$fvfScheduleId])->result_array();
    }

    protected function insert_fvf_schedule_combined_data(array $data_to_insert)
    {
        $fvfCombinedTable = "fvf_schedule_combined";

        if (empty($data_to_insert)) {
            //echo "No data to insert." . PHP_EOL;
            log_message('info', "FVF_Schedule_Combined: No data to insert.");
            return;
        }
        else
        {
            $this->db->insert_batch(
                $fvfCombinedTable,
                $data_to_insert
            );
        }
    }

    function getCronJobData_get()
    {
        $this->db->select("j.*");
        $this->db->from("jobs j");
        $this->db->where("j.job_type", "manage_fvf_schedule_combined");
        $this->db->where("j.status !=", "done");

        // time filter: last 12 hours only
        $this->db->where("j.created_at >=", date('Y-m-d H:i:s', strtotime('-12 hours')));
        $this->db->where("j.created_at <", date('Y-m-d H:i:s'));

        $this->db->order_by("j.id", "desc");
        $query = $this->db->get();

        $data =  $query->result_array();
      
        foreach($data as $record)
        {
            $payload = json_decode($record['payload'], true);   
            $jobId = $record['id'];
            $auditId = $payload['audit_id'];
            $apiUrl = $payload['api_url'];
            $url = $apiUrl;
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
            // EXECUTE:
            $result = curl_exec($curl);

            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                echo "Curl error = ".$error_msg."\n";
                //die;
            }
            
            if($result)
            {
                $this->db->where('id', $jobId)->update('jobs', [
                    'status' => 'done',
                    'updated_at' => date("Y-m-d H:i:s"),
                ]);
            }
        }
    }

    public function manual_get()
    {
        $query = "SELECT * from form_via_form_schedules where is_queue_processed = 0 AND deleted_at = '0000-00-00 00:00:00'";
        $result = $this->db->query($query)->result_array();
        foreach($result as $record)
        {
            $fvfScheduleId = $record['fvf_schedule_id'];
            echo "Processing $fvfScheduleId<br>";
            $this->process_schedules([$fvfScheduleId]);
            $this->db->where('fvf_schedule_id', $fvfScheduleId)->update('form_via_form_schedules', [
                'is_queue_processed' => 1
            ]);
        }

        echo "<br>Done";
    }

    function getMissedSchedules()
    {
        //@mitesh@17022026#CustomQueryTable
        $query = $this->Sitefunction->fetchDataSingleRow('custom_query',['id'=>2])->query_string;
        $query = $this->db->query($query);
        return $query->result_array();
    }

    public function processMissedSchedules_get()
    {
        try {
            set_time_limit(0);
            ini_set('memory_limit', '-1');

            $missedSchedules = $this->getMissedSchedules();

            if (empty($missedSchedules)) {
                log_message('info', 'No missed schedules found');
                echo "No missed schedules found";
                die;
            }

            $batchSize = 50;
            $chunks = array_chunk($missedSchedules, $batchSize);

            foreach ($chunks as $chunk) {
                $scheduleId = array_column($chunk, 'schedule_id');
                $this->process_schedules($scheduleId);
            }

            log_message('info', 'All missed schedules processed successfully');
            echo "All missed schedules are processed";
            die;
        } catch (Throwable $e) {
            log_message('error', 'FVF_Schedule_Combined Error: ' . $e->getMessage());
            echo "Error: " . $e->getMessage();
            die;
        }
    }
}
