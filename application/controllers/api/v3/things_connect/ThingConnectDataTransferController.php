<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';



class ThingConnectDataTransferController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors',1);
        $this->load->library('authorizationcheck');
        $this->load->model('v3/ThingsConnectReportModel');
        $this->load->model("IOTModel");

        $this->load->model("v3/IotDataTransferModel");
    }

    // @Nilesh@15112024-Minute wise plan production transfer cron for all modules and company
    public function iotPlanDataTransfer_get(){
        try {
            // requried parameter from get 
            $module_id = $this->input->get("module_id");
            $location_id = $this->input->get("location_id");
            $today = $this->input->get("today");

            // check module id requried validate
            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // module map machine list 
            $machine_list = $this->IotDataTransferModel->moduleWiseLoction($module_id,$location_id);

            // check machine list not equal empty or null
            if(empty($machine_list)){
                $response = [
                    'status' => 'error',
                    'message' => 'Machine List not found!'
                ];
                $this->response($response, 404);
            }

            $company_id = $machine_list[0]->company_id ?? 0; //get company id from machine list array
            $today = !empty($today) ? $today : date('Y-m-d'); // get date 
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc"); // get first shift data 
            $shiftstarttime = !empty($shiftStart->start_time) ? $today.' '.$shiftStart->start_time : ''; //company start date time 
            $shift_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row")->total_hours ?? 0; // company total hours working count 
            $checkToday = strtotime(CURRENT_DATETIME) - (10 * 60); // subtract 10 minutes from the current date and time

            // check todate 
            if(strtotime($shiftstarttime) <= $checkToday){
                $fromdate = date('Y-m-d',strtotime($today));
            }else{
                $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($today)));
            }
            $shift_fromdate = $fromdate.' '.$shiftStart->start_time; // company shift start time 
            $shift_enddate = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($shift_fromdate))); // company shift end datetime
    
            // check filter date greater then current datetime....
            if(strtotime($shift_fromdate) > $checkToday ){
                $response = [
                    'status' => 'error',
                    'message' => 'filter date cannot be greater than the current date.'
                ];
                $this->response($response, 404);
            }

            // check current datetime 
            if(strtotime($shift_enddate) > $checkToday){
                $shift_enddate = CURRENT_DATETIME;
            }  
            $data_insert_table = $this->IotDataTransferModel->autoCombinedTableGanarate($module_id,$fromdate); //combined_oee table ganarate dyanmic

            // machine list foreach 
            foreach ($machine_list as $key => $value) {
                $location_id = $value->location_id ?? 0; //machine id 
                $location_name = $value->location_name ?? ''; // machine name 
                $tablename = "plc_floattable_".$value->location_id; // machine raw table 

                // fetch machine production tag
                $production_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? ""; 

                // fetch machine status tag 
                $machine_status_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";
                
                // check production tag & machine status tag exists 
                if($production_tag && $machine_status_tag):
                    if($this->db->table_exists($tablename)) :  
                        $arg_array = array(
                            "company_id" => $company_id,
                            "location_id" => $location_id,
                            "module_id" => $module_id,
                            "fromdate" => $fromdate,
                            "location_name" => $location_name,
                            "machine_status_tag" => $machine_status_tag,
                            "production_tag" => $production_tag,
                            "tablename" => $tablename,
                            "data_insert_table" => $data_insert_table,
                            "shift_fromdate" => $shift_fromdate,
                            "shift_enddate" => $shift_enddate
                        );        
                        // get result array
                        $result_data = $this->IotDataTransferModel->get_machine_data_transfer_result($arg_array); 

                        // echo $this->db->last_query();exit;

                        if($result_data):
                            $this->db->insert_batch($data_insert_table,$result_data); // insert result to dyanmic table 
                        endif;
                    endif;
                endif;
            }
           
            $response = [
                'status' => 'success',
                'message' => 'Minute wise Plan Production data inserted successfully',
                'Root'=> array()
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function combinedOEEData_get(){
        try {

            $module_id = $this->input->get("module_id");
            $machine_id = $this->input->get("machine_id");
            $fromdate = $this->input->get("fromdate");
            $todate = $this->input->get("todate");
            $month = $this->input->get("month");
            $year = $this->input->get("year");

            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;

            if(!empty($fromdate) && !empty($todate)){
                $fromdate = date('Y-m-d',strtotime($fromdate));
                $todate = date('Y-m-d',strtotime($todate));
            }else{
                if(!empty($month) && !empty($year)){
                    $fromdate = date('Y-m-d', strtotime($year."-".$month."-01"));
                    $todate = date('Y-m-t', strtotime($year."-".$month."-01"));
                }else{
                    $fromdate = date('Y-m-d');
                    $todate = date('Y-m-d');
                    $month = date('Y-m-d',strtotime($fromdate));
                }
            }

            $month = date('m',strtotime($fromdate));
            $year = date('Y',strtotime($fromdate));
            $combined_table = "tbl_combined_oee_".$module_id."_".$month."_".$year;


            if(!$this->db->table_exists($combined_table)):
                $response = [
                    'status' => 'error',
                    'message' => 'Combined Data Table '.$combined_table.' does not exists!'
                ];
                $this->response($response, 404);
            endif;

            $whrr = "";
            if(!empty($machine_id) && $machine_id > 0){
                $whrr = " AND cm.machine_id = ".$machine_id;
            }

            $result = $this->db->query("SELECT cm.id,cm.company_id,cm.module_id,cm.created_at AS report_datetime,cm.shift_date,cm.starttime_working,cm.endtime_working,cm.shift,cm.machine_id,cm.machine_name,cm.model_id,cm.model_name,cm.ideal_cycle_time,cm.per_min_ideal_cycle_time_min,cm.available_minutes,cm.npa,cm.uptime,cm.downtime,cm.plan_production,cm.active_multipler,cm.ict_frequency,cm.cavity_weight,cm.machine_production,cm.actual_production FROM ".$combined_table." AS cm WHERE cm.module_id = ".$module_id." AND cm.shift_date BETWEEN '".$fromdate."' AND '".$todate."'".$whrr)->result() ?? array();

            $data = $result;

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>