<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CronJobAmberReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ScheduleModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        $this->load->model('CronJobModel');
        $this->load->model('ChecksheetAuditModel');
        //$this->load->model('TagsFormAuditModel');
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('IOTModel');
        $this->load->model('FormViaFormDashboardModel');
    }

    
    function callAPI($method, $url, $data,$token)
    {
        $curl = curl_init();
        switch ($method){

            case "POST":
                curl_setopt($curl, CURLOPT_POST, 1);
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

                break;
            case "PUT":
                curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
                if ($data)
                    curl_setopt($curl, CURLOPT_POSTFIELDS, $data);                              
                break;
            default:
                if ($data)
                    $url = sprintf("%s?%s", $url, http_build_query($data));
        }
        // OPTIONS:
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);
        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if($result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }

    public function putCronjobLog($message)//techfasi//nrvdepnf
    {
        $logPath = "/home/nrvdepnf/cronlog/cron_job_log_techfiles.log";
        $myfile = @file_put_contents($logPath, $message.PHP_EOL , FILE_APPEND | LOCK_EX);
    }

    // end
     /* @24/05/2023 multiple database update*/
     public function amberPlanDataUpdate(){
        //$server_id = $this->input->get("server_id");

        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/amber-plan-production-data";
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
       //echo "<pre>";print_r($response);exit();
       $otherdb = $this->load->database('otherdb', TRUE);
    //$deleteData=$otherdb->query("TRUNCATE TABLE amber_plan_production_data");
       //$deleteData=$otherdb->query("DELETE FROM machine_status_data WHERE server_id=$server_id");
    //exit;
        foreach($response->Root as $res)
        {
          //echo "<pre>";print_r($res);
           //$id = $res->id;
           $company_id = $res->company_id;
           $module_id = $res->module_id;
           $countbool_id = $res->countbool_id;
           $report_date = $res->report_date;
           $report_time = $res->report_time;
           $shift_date = $res->shift_date;
           $starttime_working = $res->starttime_working;
           $endtime_working = $res->endtime_working;
           $shift = $res->shift;
           $machine_id = $res->machine_id;
           $machine_name = $res->machine_name;
           $model_id = $res->model_id;
           $model_name = $res->model_name;
           $serial_no = $res->serial_no;
           $ideal_cycle_time = $res->ideal_cycle_time;
           $per_min_ideal_cycle_time_min = $res->per_min_ideal_cycle_time_min;
           $available_minutes = $res->available_minutes;
           $npa = $res->npa;
           $uptime = $res->uptime;
           $downtime = $res->downtime;
           $plan_production = $res->plan_production;
           $active_multipler = $res->active_multipler;
           $ict_frequency = $res->ict_frequency;
           $machine_production = $res->machine_production;
           $actual_production = $res->actual_production;
           $performance = $res->performance;
           $availability = $res->availability;
           $quality = $res->quality;
           $oee = $res->oee;
           $created_at = $res->created_at;
          //echo "INSERT INTO amber_plan_production_data (id, company_id, module_id, countbool_id, report_date, report_time, shift_date, starttime_working, endtime_working, shift, machine_id, machine_name, model_id, model_name, serial_no, ideal_cycle_time, per_min_ideal_cycle_time_min, available_minutes, npa, uptime, downtime, plan_production, active_multipler, ict_frequency, machine_production, actual_production, performance, availability, quality, oee, created_at) VALUES ('$id', '$company_id', '$module_id', '$countbool_id', '$report_date', '$report_time', '$shift_date', '$starttime_working', '$endtime_working', '$shift', '$machine_id', '$machine_name', '$model_id', '$model_name', '$serial_no', '$ideal_cycle_time', '$per_min_ideal_cycle_time_min', '$available_minutes', '$npa', '$uptime', '$downtime', '$plan_production', '$active_multipler', '$ict_frequency', '$machine_production', '$actual_production', '$performance', '$availability', '$quality', '$oee', '$created_at')";
           $serverData = $otherdb->query("INSERT INTO amber_plan_production_data (company_id, module_id, countbool_id, report_date, report_time, shift_date, starttime_working, endtime_working, shift, machine_id, machine_name, model_id, model_name, serial_no, ideal_cycle_time, per_min_ideal_cycle_time_min, available_minutes, npa, uptime, downtime, plan_production, active_multipler, ict_frequency, machine_production, actual_production, performance, availability, quality, oee, created_at) VALUES ('$company_id', '$module_id', '$countbool_id', '$report_date', '$report_time', '$shift_date', '$starttime_working', '$endtime_working', '$shift', '$machine_id', '$machine_name', '$model_id', '$model_name', '$serial_no', '$ideal_cycle_time', '$per_min_ideal_cycle_time_min', '$available_minutes', '$npa', '$uptime', '$downtime', '$plan_production', '$active_multipler', '$ict_frequency', '$machine_production', '$actual_production', '$performance', '$availability', '$quality', '$oee', '$created_at')");
           
        }
        //echo $otherdb->last_query();exit();
        $otherdb->close();
        echo "Data updated successfully.";
    } 
    
}

?>