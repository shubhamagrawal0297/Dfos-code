<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CronJobReportController extends CI_Controller {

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
     public function multiMachineStatusUpdate1(){
        $server_id = $this->input->get("server_id");

        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/status-update1?server_id=".$server_id;
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
       //echo "<pre>";print_r($response);exit();
       $otherdb = $this->load->database('otherdb', TRUE);
      //$deleteData=$otherdb->query("TRUNCATE TABLE machine_status_data");
       $deleteData=$otherdb->query("DELETE FROM machine_status_data WHERE server_id=$server_id");
      //exit;
        foreach($response->Root as $res)
        {
          //echo "<pre>";print_r($res);
           $server_id = $res->server_id;
           $server_name = $res->server_name;
           $resource_id = $res->resource_id;
           $resource_name = $res->resource_name;
           $module_id = $res->module_id;     //@14-06-2024@prem module id and module name add
           $module_name = $res->module_name;
           $company_id = $res->company_id;
           $company_name = $res->company_name;
           $resource_status = $res->resource_status ?? 0;
           $resource_last_active = $res->resource_last_active ?? '0000-00-00 00:00:00';
           $resource_last_planning = $res->resource_last_planning ?? '0000-00-00 00:00:00';
           $created_at = $res->created_at;
           //echo "INSERT INTO machine_status_data (server_id, server_name, resource_id, resource_name, module_id, module_name, company_id, company_name, resource_status, resource_last_active, resource_last_planning, created_at) VALUES ('$server_id', '$server_name', '$resource_id', '$resource_name', '$module_id', '$module_name', '$company_id', '$company_name', '$resource_status', '$resource_last_active', '$resource_last_planning', '$created_at')";
           $serverData = $otherdb->query("INSERT INTO machine_status_data (server_id, server_name, resource_id, resource_name, module_id, module_name, company_id, company_name, resource_status, resource_last_active, resource_last_planning, created_at) VALUES ('$server_id', '$server_name', '$resource_id', '$resource_name', '$module_id', '$module_name', '$company_id', '$company_name', '$resource_status', '$resource_last_active', '$resource_last_planning', '$created_at')");
           
        }
        //echo $otherdb->last_query();exit();
        $otherdb->close();
        echo "Data updated successfully.";
    } 
     public function multiPoDetailUpdate(){
        $server_id = $this->input->get("server_id");
        //echo "<pre>";print_r($server_id);exit();
        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/po-detail-update?server_id=".$server_id;
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
       // echo "<pre>";print_r($response);exit();
       $otherdb = $this->load->database('otherdb', TRUE);
       //$deleteData=$otherdb->query("TRUNCATE TABLE po_details");
       $deleteData=$otherdb->query("DELETE FROM po_details WHERE server_id=$server_id");
       //exit;
        foreach($response->Root as $res)
        {
          // echo "<pre>";print_r($res);exit;
           $Srno = $res->Srno;
           $server_id = $res->server_id;
           $server_name = $res->server_name;
           $PoNo = $res->PoNo;
           $CreatedDate = $res->CreatedDate;
           $LotNo = $res->LotNo;
           $PartyName = $res->PartyName;
           $Station = $res->Station;
           $TruckNo = $res->TruckNo;
           $NoBags = $res->NoBags;
           $Rate = $res->Rate;
           $Qty = $res->Qty;
           $company_id = $res->company_id;
           $created_at = $res->created_at;
            
           $serverData = $otherdb->query("INSERT INTO po_details (server_id, server_name, PoNo, CreatedDate, LotNo, PartyName, Station, TruckNo, NoBags, Rate, Qty, company_id, created_at) VALUES ('$server_id', '$server_name', '$PoNo', '$CreatedDate', '$LotNo', '$PartyName', '$Station', '$TruckNo', '$NoBags', '$Rate', '$Qty', '$company_id', '$created_at')");
           //echo ("successfully update data");
        }
        $otherdb->close();
        echo "Data updated successfully.";
    } 
    public function formSubmissionUpdate(){
        $server_id = $this->input->get("server_id");
    //    echo "<pre>";print_r($server_id);exit();
        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/main-form-submission-data?server_id=".$server_id;
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
        $otherdb = $this->load->database('otherdb', TRUE);
        // echo "<pre>";print_r($otherdb);exit();
      //$deleteData=$otherdb->query("TRUNCATE TABLE main_form_submission_data");
      $deleteData=$otherdb->query("DELETE FROM main_form_submission_data WHERE server_id=$server_id");
      //exit;
       
        foreach($response->Root as $res)
        {
            //echo "<pre>";print_r($res);exit;
           $server_id = $res->server_id;
           $server_name = $res->server_name;
           $fvf_main_form_id = $res->fvf_main_form_id;
           $company_id = $res->company_id;
           $company_name = $res->company_name;
           $user_id = $res->user_id;
           $user_name = $res->user_name;
           $module_id = $res->module_id;
           $module_name =$res->module_name;
           $no_of_submission = $res->no_of_submission;
           $submission_time = $res->submission_time;
           $created_at = $res->created_at;


            $insert_array = array(
                'server_id' => $server_id, 
                'server_name' => $server_name, 
                'fvf_main_form_id' => $fvf_main_form_id, 
                'company_id' => $company_id, 
                'company_name' => $company_name, 
                'user_id' => $user_id, 
                'user_name' => $user_name, 
                'module_id' => $module_id, 
                'module_name' => $module_name, 
                'no_of_submission' => $no_of_submission, 
                'submission_time' => $submission_time, 
                'created_at' => $created_at,
                'updated_at' => CURRENT_DATETIME
            );

            // main_form_submission_data_temp testing table
            $otherdb->insert("main_form_submission_data", $insert_array);
            if ($otherdb->affected_rows() > 0) {
                echo "inserted successfully!<br>";
            }else{
                $error = $otherdb->error();
                echo 'Database insert error: ' . $error['message'].'<br>';
            }

            
        //    $serverData = $otherdb->query("INSERT INTO main_form_submission_data (server_id, server_name, fvf_main_form_id, company_id, company_name, user_id, user_name, module_id, module_name, no_of_submission, submission_time, created_at) VALUES ('$server_id', '$server_name', '$fvf_main_form_id', '$company_id', '$company_name', '$user_id', '$user_name', '$module_id', '$module_name', '$no_of_submission', '$submission_time', '$created_at')");

        }
        $otherdb->close();
        echo "Data updated successfully.";
    } 
    public function formDetailUpdate(){
        //$server_id =1;
        $server_id = $this->input->get("server_id");
       //echo "<pre>";print_r($server_id);exit();
        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/form-detail-data?server_id=".$server_id;
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
        //echo "<pre>";print_r($response);exit();
       $otherdb = $this->load->database('otherdb', TRUE);
    //    $conn= mysqli_connect("34.93.224.200","dev-dfos","Dfos@321","dfos_combined_db");
       //$deleteData=$otherdb->query("TRUNCATE TABLE form_detail");
       $deleteData=$otherdb->query("DELETE FROM form_detail WHERE server_id = $server_id"); // @05-07-2024 @prem delete via server_id
      //$deleteData=$otherdb->query("DELETE FROM main_form_submission_data WHERE server_id=$server_id");
      //exit;
    //    echo "<pre>";print_r($response->Root);exit();
        foreach($response->Root as $res)
        {
           //echo "<pre>";print_r($res);exit;
        //    $server_id = $res->server_id;    //@22-06-2024@prem add server_id
        //    $server_name = $res->server_name;  //@22-06-2024@prem add server_name
        //    $company_name = $res->company_name;
        //    $application_id = $res->application_id;
        //    $application_name = $res->application_name;
        //    $location = $res->location;
        //    $standard_freq = $res->standard_freq;

            $insert_array = array(
                "server_id" => $res->server_id,
                "server_name" => $res->server_name,
                "company_name" => $res->company_name,
                "application_id" => $res->application_id,
                "application_name" => $res->application_name,
                "location" => $res->location,
                "standard_freq" => $res->standard_freq,
                "audit_date" => $res->audit_date,
                "created_at" => CURRENT_DATETIME
            );

            // main_form_submission_data_temp testing table
            $otherdb->insert("form_detail", $insert_array);
            if ($otherdb->affected_rows() > 0) {
                echo "inserted successfully!<br>";
            }else{
                $error = $otherdb->error();
                echo 'Database insert error: ' . $error['message'].'<br>';
            }
            
           //$created_at = $res->created_at;
          
           //@22-06-2024@prem add server_id Nd server_name
        //    $serverData = $conn->query("INSERT INTO form_detail (server_id, server_name, company_name, application_id, application_name, location, standard_freq) VALUES ('$server_id', '$server_name', '$company_name', '$application_id', '$application_name', '$location', '$standard_freq')");
 
           //$serverData = $otherdb->query("INSERT INTO form_detail (company_name, application_id, application_name, location) VALUES ('$company_name', '$application_id', '$application_name', '$location')");

        }
        // $conn->close();
        $otherdb->close();
        echo "Data updated successfully.";
    }

    //@prem@14/06/2024 opd medicine stock update data
    public function opdMedicineStockUpdate(){
        $server_id = $this->input->get("server_id");
       //echo "<pre>";print_r($server_id);exit();
        $Authorization = "";
        $url  = site_url()."api/v3/multi/machine/opd-medicine-stock-data?server_id=".$server_id;
        //echo $url;
        $response = $this->Sitefunction->callAPI("GET",$url,"",$Authorization,"return_status");
        //echo "<pre>";print_r($response);exit();
       $otherdb = $this->load->database('otherdb', TRUE);
      
       //$deleteData=$otherdb->query("DELETE FROM opd_medicine_stock WHERE server_id=$server_id");
       //exit;
       
        foreach($response->Root as $res)
        {
            //echo "<pre>";print_r($res);exit;
           $medicine_stock_id = $res->medicine_stock_id;
           $server_id = $res->server_id;
           $server_name = $res->server_name;
           $company_id = $res->company_id;
           $company_name = $res->company_name;
           $user_id = $res->user_id;
           $user_name = $res->user_name;
           $module_id = $res->module_id;
           $module_name =$res->module_name;
           $medicine_id = $res->medicine_id;
           $medicine_name = $res->medicine_name;
           $patient_id = $res->patient_id;
           $patient_name = $res->patient_name;
           $employee_id = $res->employee_id;
           $employee_name = $res->employee_name;
           $qty = $res->qty;
           $stock_flag = $res->stock_flag;
           $created_at = $res->created_at;
           $updated_at = $res->updated_at;
           $deleted_at = $res->deleted_at;
          
            
           $serverData = $otherdb->query("INSERT INTO opd_medicine_stock (medicine_stock_id, server_id, server_name, company_id, company_name, user_id, user_name, module_id, module_name, medicine_id, medicine_name, patient_id, patient_name, employee_id, employee_name, qty, stock_flag, created_at, updated_at, deleted_at) VALUES ('$medicine_stock_id','$server_id', '$server_name', '$company_id', '$company_name', '$user_id', '$user_name', '$module_id', '$module_name', '$medicine_id', '$medicine_name', '$patient_id', '$patient_name', '$employee_id', '$employee_name', '$qty', '$stock_flag', '$created_at', '$updated_at', '$deleted_at')");

        }
        $otherdb->close();
        echo "Data updated successfully.";
    } 
}

?>