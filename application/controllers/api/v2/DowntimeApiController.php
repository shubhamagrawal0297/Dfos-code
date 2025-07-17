<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
class DowntimeApiController extends REST_Controller
{
	public function __construct()
    {  
        parent::__construct();
        $this->load->model("IOTModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('ThingsConnectModel');
        $this->load->model('ThingsConnectReportModel');
        $techfiles = array();
        // error_reporting(E_ALL);
		// ini_set('display_errors', '1');
    }
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    function shiftList_get(){
    	$user_id = $this->input->get("user_id");
        $company_id = $this->input->get('company_id');
        if(empty($company_id) && empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $shift_list = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"shift_id,company_id,CONCAT(shift_name,'(',start_time,'-',end_time,')') AS shift_name,total_hours,working_days",array("deleted_at"=>"0000-00-00 00:00:00"),"shift_id","ASC");

        if(!empty($shift_list) && count($shift_list) > 0){
        	$status = "success";
	        $message = '';
	        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$shift_list), 200);
        }else{
        	$status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function machineQuarterList_get(){
    	$user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        if(empty($location_id) || empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $quarter_list = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"table_id,resource_id,qtr_q,qtr_year,table_name_row,table_name_countbool,table_name_quarter_name,created_at",array("table_type"=>"countbool","deleted_at"=>"0000-00-00 00:00:00"),"table_id","ASC");

        if(!empty($quarter_list) && count($quarter_list) > 0){
        	foreach ($quarter_list as $key => $value) {
        		$quarter = $value->qtr_q;
        		$qtr_year = $value->qtr_year;
        		if($quarter == 4){
			        $start_data = '01-10-'.$qtr_year;
			        $end_data = '31-12-'.$qtr_year;
			        $months = "Q4-October,November,December-".$qtr_year;
			    }else if($quarter == 3){
			    	$start_data = '01-07-'.$qtr_year;
			        $end_data = '30-09-'.$qtr_year;
			        $months = "Q3-July,August,September-".$qtr_year;
			    }else if($quarter == 2){
			    	$start_data = '01-04-'.$qtr_year;
			        $end_data = '30-06-'.$qtr_year;
			        $months = "Q2-April,May,June-".$qtr_year;
			    }else{
			    	$start_data = '01-01-'.$qtr_year;
			        $end_data = '31-03-'.$qtr_year;
			        $months = "Q1-January,February,March-".$qtr_year;
			    }
			    $quarter_list[$key]->fromdate = $start_data;
			    $quarter_list[$key]->todate = $end_data;
			    $quarter_list[$key]->month_name = $months;
        	}
        	$status = "success";
	        $message = '';
	        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$quarter_list), 200);
        }else{
        	$status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function reasonList_get(){
    	$user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        $reason_type = $this->input->get('reason_type');
        if(empty($location_id) || empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $rejection_reason_list = $this->ThingsConnectModel->get_reason_data($location_id,$reason_type);

        if(!empty($rejection_reason_list) && count($rejection_reason_list) > 0){
        	$status = "success";
	        $message = '';
	        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$rejection_reason_list), 200);
        }else{
        	$status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function stationMasterList_get(){
    	$user_id = $this->input->get("user_id");
        $company_id = $this->input->get('company_id');
        if(empty($company_id) || empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $station_master_list = $this->SitefunctionIot->get_data_by_id("tbl_station_master","company_id",$company_id);

        if(!empty($station_master_list) && count($station_master_list) > 0){
        	$status = "success";
	        $message = '';
	        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$station_master_list), 200);
        }else{
        	$status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function downtimeList_get(){
        $user_id = $this->input->get("user_id");
        $company_id = $this->input->get('company_id');
        $location_id = $this->input->get('location_id');
        $shift_id = $this->input->get('shift_id');
        $module_id = $this->input->get('module_id');
        $fromdate = $this->input->get('fromdate');

        if(empty($location_id) || empty($user_id) || !$module_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }

        $tablename = "tbl_oee_partitioned_".$module_id; 
        if(empty($location_id) || !$this->db->table_exists($tablename)){
            $status = EMPTY_STATUS;
            $message = "Table (".$tablename.") does not exist!";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id)[0] ?? '';
        $company_id = $location_data->company_id ?? 0;

        $resource_id = explode(",",$location_id);
        $arg = array("company_id"=>$company_id, "fromdate"=>$fromdate,"todate"=>$fromdate,"is_limit"=>1,"resource_id"=>$resource_id,"tablename"=>$tablename,"is_app"=>true); 
        //    print_r($arg);exit;
        // "shift"=>$shift_id,"rowperpage"=>$rowperpage,"start"=>$start,
		$records = $this->ThingsConnectReportModel->downtimeReportData($arg);

        if(!empty($records) && count($records) > 0){
            $status = "success";
            $message = '';
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$records), 200);
        }else{
            $status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // print_r($records);exit;


        // $curMonth = date("m", strtotime($fromdate));
        // $curYear = date("Y", strtotime($fromdate));
        // $curQuarter = ceil($curMonth / 3);
        // $quarter_table = "plc_floattable_".$location_id."_processed_q".$curQuarter."_".$curYear;
       
        // $shift_hour = $this->ComputerVisionModel->shift_Hours_list($company_id,$shift_id ?? 0);
        // if($this->db->table_exists($quarter_table)){
        //     $tablename = $quarter_table;
        // }
        // else{
        //     $tablename = "plc_floattable_".$location_id."_countbool";
        // }
        // $response_array = array();
        // $d_count = 0;
        // foreach ($shift_hour as $key => $srow) {
        //     $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
        //     $npa_time = $srow->npa_time ?? 0;
        //     $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
        //     $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
        //     if($d_count > 0){
        //         $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
        //         $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
        //     }else{
        //         if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59'){
        //             if($srow->hour_end_time == '23:59:59'){
        //                 $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
        //             }else{
        //                 $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
        //             }
        //             $d_count++;
        //         }else{
        //             $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
        //         }
        //         $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
        //     }
        //     $plan_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"model_id",array("DATE(report_date)"=>$fromdate,"starttime_working >= "=>$formdate,"endtime_working <= "=>$todate))[0] ?? "";
        //     $model_id = $plan_data->model_id ?? 0;
        //     $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"ict_frequency")[0] ?? "";
        //     $ict_frequency = $model_data->ict_frequency ?? 1;
            
        //     $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        //     $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : '';
        //     $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        //     $production_tag = "";
        //     $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        //     $tagid = "";
        //     if($rCheck->num_rows() > 0) {
        //         $production_tag = "tag".$productionTagList->tag_id;
        //         $tagid = $productionTagList->tag_id;
        //     }
        //     $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
        //     $total_timeup = $this->IOTModel->getUptime($array_arg);
        //     $downtime = $total_timeup - $npa_time; 
        //     $array_arg_nw = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
        //     $uptimedata = $this->IOTModel->getUptime($array_arg_nw);
        //     $uptimeup = !empty($uptimedata) ? round($uptimedata * $ict_frequency) : 0; 
                    
        //     $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate);
        //     $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
        //     $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
        //     $array_arg_new = array("resource_id"=>$location_id,"tag_id"=>$tagid,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
        //     $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);

        //     $downtime_reason = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"GROUP_CONCAT(rejection_id) as rejection_assigned",array("resource_id"=>$location_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
        //     $station_master = $this->SitefunctionIot->get_station_master($location_id,$srow->id,date('Y-m-d',strtotime($fromdate)));
        //     $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"SUM(downtime_minutes) as downtime_minutes",array("resource_id"=>$location_id,"DATE(rejection_date)"=>date('Y-m-d',strtotime($fromdate))),"","","","row");
        //     $downtime_minutes = $downtime_data->downtime_minutes ?? 0;

        //     $reasons_ids = explode(",",$downtime_reason->rejection_assigned) ?? array();
        //     $static_reason = "";
        //     if(!empty($reasons_ids) && in_array(123456,$reasons_ids)){
        //         $static_reason .= "Planned Downtime,";
        //     }
        //     if(!empty($reasons_ids) && in_array(123457,$reasons_ids)){
        //         $static_reason .= "Preventive Maintenance,";
        //     }
        //     if(!empty($reasons_ids) && in_array(123458,$reasons_ids)){
        //         $static_reason .= "Tool Preventive Maintenance,";
        //     }
        //     if(!empty($reasons_ids) && in_array(123459,$reasons_ids)){
        //         $static_reason .= "Other Downtime No Plan,";
        //     }
        //     $reasons_list = $this->SitefunctionIot->get_reason_list($reasons_ids);
        //     $downtime_count = round($minutes_diff - $uptimeup);

        //     $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","hour_id",$srow->id,"id,resource_id,rejection_id,hour_id,station_master_id,rejection_date,downtime_minutes,created_at",array("resource_id"=>$location_id,"DATE(rejection_date)"=>$fromdate));

        //     $response_array[] = (object) array(
        //         "id" => $srow->id,
        //         "fromdate" => $fromdate,
        //         "shift_name" => $srow->shift_name,
        //         "shift_time" => $srow->hour_start_time.'-'.$srow->hour_end_time,
        //         "location_name" => $location_data->location_name,
        //         "uptime" => $uptimeup,
        //         "available_minutes" => $minutes_diff,
        //         "npa_time" => $npa_time,
        //         "stop_time" => $downtime,
        //         "downtime_minutes" => $downtime_count,
        //         "plan_downtime_minutes" => $downtime_minutes,
        //         "station_master" => $station_master ?? '',
        //         "downtime_reason" => $static_reason.$reasons_list,
        //         "downtime_data_list" => !empty($downtime_data) ? $downtime_data : array(),
        //     );
        // }
       
        // $status = "success";
        // $message = '';
        // $techfiles = (object) array();
        // $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function downtimeInsert_post(){
        $user_id = $this->input->post("user_id");
        $location_id = $this->input->post('location_id');
        $model_id = $this->input->post('model_id');
        $rejection_date = $this->input->post('rejection_date');
        $hours = $this->input->post('hours');
        $approve_json_array = $this->input->post('downtime_ajax_data');
        if(empty($location_id) || empty($user_id) || empty($rejection_date) || !$model_id || !$hours){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $company_id = $decodedToken->company_id ?? 0;
        if(!$this->is_json($approve_json_array))  {
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $approve_array = json_decode($approve_json_array);
        if(count($approve_array) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $hours_arr = explode("-",$hours);
        $hours_start = $hours_arr[0] ?? "00:00:00";
        $hours_end = $hours_arr[1] ?? "00:00:00";
        // echo "<pre>";print_r($approve_array);exit();
        $where_arr = array("DATE(report_date)"=>date('Y-m-d',strtotime($rejection_date)),"shift_hour_start"=>$hours_start,"shift_hour_end"=>$hours_end);
        $rejectiontotal = 0;
        foreach ($approve_array as $key => $value) {
            $dataArray = array(
                "company_id" => $company_id,
                "user_id" => $user_id,
                "resource_id" => $location_id,
                "hour_id" => 0,
                "rejection_id" => $value->reason_id ?? 0,
                "model_id" => !empty($model_id) ? $model_id : 0, //new
                "station_master_id" => $value->station_master_id ?? 0,
                "rejection_date" => date('Y-m-d',strtotime($rejection_date)),
                "shift_hours_start" => $hours_start,
                "shift_hours_end" => $hours_end,
                "downtime_minutes" => $value->downtime_minutes ?? 0,
                "remark" => !empty($value->remark) ? $value->remark : "", //new
                "updated_at" => CURRENT_DATETIME,
            );
            if($value->reason_id == 123456 || $value->reason_id == 123457 || $value->reason_id == 123458 || $value->reason_id == 123459){
                $rejectiontotal = $rejectiontotal + $value->downtime_minutes;
            }
            if(!empty($value->id) && $value->id > 0){
                $this->SitefunctionIot->updateData("tbl_hourly_downtime_reason","id",$value->id,$dataArray);      
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->SitefunctionIot->insertData("tbl_hourly_downtime_reason",$dataArray);
            }
        }
        $planned_production = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",$where_arr,"","","","row");
        if(!empty($planned_production) && $rejectiontotal > 0){
            $total_npa = $rejectiontotal + $planned_production->total_hourly_npa ?? 0;
            $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$planned_production->model_id,"*",array(),"","","","row");
            $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
            $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;

            $to_time = strtotime($planned_production->endtime_working);
            $from_time = strtotime($planned_production->starttime_working);
            $working_minutes = round((abs($to_time - $from_time) / 60) - $total_npa);
            $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
            $tt_prod = round($hourl_production / $working_minutes,2);
            $dtaarry=  array(
                "total_plan_production" => $hourl_production,
                "plan_production_minutes" => $tt_prod,
                "available_minutes" => $working_minutes,
                "downtime_rejection" => $rejectiontotal
            );
            $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$planned_production->id,$dtaarry);
        }
        $status = "success";
        $message = 'Submitted Succesfully';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function downtimeDelete_get(){
        $user_id = $this->input->get("user_id");
        $id = $this->input->get('id');
        if(empty($user_id) || empty($id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $downtime_data = $this->SitefunctionIot->get_data_by_id("tbl_hourly_downtime_reason","id",$id,"*",array(),"","","","row");
        if(!empty($downtime_data) && !empty($id) && $id > 0){
            $resource_id = $downtime_data->resource_id ?? '';
            $fromdate = $downtime_data->rejection_date ?? '';
            $hour_id = $downtime_data->hour_id ?? '';
            $rejectiontotal = $downtime_data->downtime_minutes ?? '';
            $shift_hour_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
            $starthour = !empty($shift_hour_data) ? $shift_hour_data->hour_start_time : '00:00:00';
            $endhour = !empty($shift_hour_data) ? $shift_hour_data->hour_end_time : '00:00:00';
            $where_arr = array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$starthour,"shift_hour_end"=>$endhour);
            $planned_production = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",$where_arr,"","","","row");
            if(!empty($planned_production) && $rejectiontotal > 0){
                $total_npa = !empty($planned_production->total_hourly_npa) ? round($planned_production->total_hourly_npa - $rejectiontotal) : 0;
                $downtime_rejection = round($planned_production->downtime_rejection - $rejectiontotal);
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$planned_production->model_id,"*",array(),"","","","row");
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $ideal_cycle_time = !empty($model_data) ? round($model_data->ideal_cycle_time / 60000 ,2) : 1;

                $to_time = strtotime($planned_production->endtime_working);
                $from_time = strtotime($planned_production->starttime_working);
                $working_minutes = round((abs($to_time - $from_time) / 60) - $total_npa);
                $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);

                $tt_prod = round($hourl_production / $working_minutes,2);
                $pp_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","id",$planned_production->id,"total_plan_production,plan_production_minutes,available_minutes,downtime_rejection,starttime_working,endtime_working,total_hourly_npa")[0] ?? array();
                $dtaarry =  array(
                    "total_plan_production" => $hourl_production,
                    "plan_production_minutes" => $tt_prod,
                    "available_minutes" => $working_minutes,
                    "downtime_rejection" => $downtime_rejection
                );
                $this->SitefunctionIot->updateData("tbl_production_planning_data","id",$planned_production->id,$dtaarry);
            }
            $this->SitefunctionIot->deleteData("tbl_hourly_downtime_reason","id",$id);
            $status = "success";
            $message = 'Deleted Successfully!';
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }else{
            $status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function rejectionSkuList_get(){
        $user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        $hour_id = $this->input->get('hour_id');
        $filter_date = $this->input->get('fromdate');
        if(empty($location_id) || empty($user_id) || empty($hour_id) || empty($filter_date)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        if($filter_date){
            $fromdate = date('Y-m-d',strtotime($filter_date));
        }else{
            $fromdate = date('Y-m-d');
        }
        $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
        $sku_list = $this->ThingsConnectModel->get_active_model_list($location_id,$fromdate,$shift_data->hour_start_time,$shift_data->hour_end_time);
        // echo $this->db->last_query();exit();
        if(!empty($sku_list) && count($sku_list) > 0){
            $status = "success";
            $message = '';
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$sku_list), 200);
        }else{
            $status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function rejectionList_get(){
        $user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        $shift_id = $this->input->get('shift_id');
        $module_id = $this->input->get('module_id');
        $fromdate = $this->input->get('fromdate');
        if(empty($location_id) || empty($user_id) || !$module_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }

        $tablename = "tbl_oee_partitioned_".$module_id; 
        if(empty($location_id) || !$this->db->table_exists($tablename)){
            $status = EMPTY_STATUS;
            $message = "Table (".$tablename.") does not exist!";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id)[0] ?? '';
        $company_id = $location_data->company_id ?? 0;

        $resource_id = explode(",", $location_id);

        $arg = array("company_id"=>$company_id, "user_id"=>$user_id,"fromdate"=>$fromdate,"todate"=>$fromdate,"resource_id"=>$resource_id,"shift"=>$shift_id,"tablename"=>$tablename,"is_api"=>true);  
        //"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_role"=>$this->user_role,

		$records = $this->ThingsConnectReportModel->rejectionReportData($arg);

        // echo "<pre>";print_r($records);exit;

        if(!empty($records) && count($records) > 0){
            $status = "success";
            $message = '';
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$records), 200);
        }else{
            $status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // $curMonth = date("m", strtotime($fromdate));
        // $curYear = date("Y", strtotime($fromdate));
        // $curQuarter = ceil($curMonth / 3);
        // $quarter_table = "plc_floattable_".$location_id."_processed_q".$curQuarter."_".$curYear;

        // $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id)[0] ?? '';
        // $company_id = $location_data->company_id ?? 0;
        // if($this->db->table_exists($quarter_table)){
        //     $tablename = $quarter_table;
        // }
        // else{
        //     $tablename = "plc_floattable_".$location_id."_countbool";
        // }
        // $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        // $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : '';
        // $tagid = !empty($tag_data) ? $tag_data->tag_id : '';
        // $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$location_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        // $production_tag = "";
        // $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        // if($rCheck->num_rows() > 0) {
        //     $production_tag = "tag".$productionTagList->tag_id;
    
        // }

        // $shift_hour = $this->ComputerVisionModel->shift_Hours_list($company_id,$shift_id ?? 0);
        
        // $response_array = array();
        // $d_count = 0;
        // foreach ($shift_hour as $key => $srow) {
        //     $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
        //     $npa_time = $srow->npa_time ?? 0;
        //     $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
        //     $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
        //     if($d_count > 0){
        //         $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
        //         $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
        //     }else{
        //         if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59'){
                   
        //             if($srow->hour_end_time == '23:59:59'){
        //                 $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
        //             }else{
        //                 $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
        //             }
        //             $d_count++;
        //         }else{
        //             $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
        //         }
        //         $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
        //     }
        //     $plant_list = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"model_id,mould_name,total_plan_production,starttime_working,endtime_working",array("DATE(report_date)"=>$fromdate,"shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");

        //     $model_id = $plant_list->model_id ?? 0;
        //     $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
        //     $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;

        //     $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
        //     $total_timeup = $this->IOTModel->getUptime($array_arg);

        //     $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
        //     $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
        //     $actual_production = !empty($tag_data) ? round($tag_data->$production_tag * $active_cavities) : 0;
        //     $actual_shots = !empty($tag_data) && !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
        //     $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
        //     $array_arg_new = array("resource_id"=>$location_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
        //     $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
        //     $rejection_weight = $this->SitefunctionIot->rejected_weight($array_arg_new);
        //     $rejection_reason = $this->SitefunctionIot->rejected_data($array_arg_new);
        //     $station_master_list = $this->SitefunctionIot->master_data($array_arg_new);
        //     $rework_trail = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","reason_id",123456,"SUM(rejection_quantity) AS rejection_quantity",array("resource_id"=>$location_id,"tag_id"=>$tagid,"reason_date"=>$fromdate,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id),"","","","row");
        //     $rejection_data = $this->SitefunctionIot->get_data_by_id("tbl_up_down_time_reason","resource_id",$location_id,"id,model_id,rejection_quantity,rejection_weight,reason_id,station_master_id",array("tag_id"=>$tagid,"reason_date"=>$fromdate,"hour_id"=>$srow->id));

        //     $response_array[] = (object) array(
        //         "id" => $srow->id,
        //         "fromdate" => $fromdate,
        //         "shift_name" => $srow->shift_name,
        //         "shift_time" => $srow->hour_start_time.'-'.$srow->hour_end_time,
        //         "location_name" => $location_data->location_name,
        //         "actual_production" => $actual_production,
        //         "actual_shots" => $actual_shots,
        //         "rejection_quantity" => $rejection_qty ?? 0,
        //         "rejection_weight" => $rejection_weight ?? 0,
        //         "rejection_reason" => !empty($rejection_reason) ? $rejection_reason : '',
        //         "station_master" => $station_master_list ?? '',
        //         "rework_trail" => !empty($rework_trail) && !empty($rework_trail->rejection_quantity) ? $rework_trail->rejection_quantity : 0,
        //         "rejection_list" => $rejection_data
        //     );
        // }
       
    }
    public function rejectionInsert_post(){
        $user_id = $this->input->post("user_id");
        $location_id = $this->input->post('location_id');
        $hour_id = $this->input->post('hour_id');
        $rejection_date = $this->input->post('rejection_date');
        $approve_json_array = $this->input->post('downtime_ajax_data');
        if(empty($location_id) || empty($user_id) || empty($hour_id) || empty($rejection_date)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $company_id = $decodedToken->company_id ?? 0;
        if(!$this->is_json($approve_json_array))  {
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $approve_array = json_decode($approve_json_array);
        if(count($approve_array) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : '';
        $tagid = !empty($tag_data) ? $tag_data->tag_id : '';

        // echo "<pre>";print_r($approve_array);exit();
        $shift_hour_data = $this->Sitefunction->getIdWiseData("tbl_shift_hours","id",$hour_id);
        // $shift_hours = !empty($shift_hour_data) ? $shift_hour_data->shift_hours : 0;
        $starthour = !empty($shift_hour_data) ? $shift_hour_data->hour_start_time : '00:00:00';
        $endhour = !empty($shift_hour_data) ? $shift_hour_data->hour_end_time : '00:00:00';
        $shift_hours = date('H',strtotime($starthour));
        $where_arr = array("DATE(report_date)"=>date('Y-m-d',strtotime($rejection_date)),"shift_hour_start"=>$starthour,"shift_hour_end"=>$endhour);
        $rejectiontotal = 0;
        foreach ($approve_array as $key => $value) {
            $dataArray = array(
                "company_id" => $company_id,
                "user_id" => $user_id,
                "resource_id" => $location_id,
                "hour_id" => $hour_id,
                "tag_id" => $tagid,
                "model_id" => $value->sku_id ?? 0,
                "rejection_quantity" => $value->rejection_quantity ?? 0,
                "rejection_weight" => $value->rejection_weight ?? 0,
                "reason_id" => $value->reason_id ?? 0,
                "station_master_id" => $value->station_master_id ?? 0,
                "reason_date" => !empty($rejection_date) ? date('Y-m-d',strtotime($rejection_date)) : date('Y-m-d'),
                "reason_hour" => $shift_hours,
                "updated_at" => CURRENT_DATETIME
            );
            if(!empty($value->id) && $value->id > 0){
                $this->Sitefunction->updateData("tbl_up_down_time_reason","id",$value->id,$dataArray);
                $this->session->set_flashdata('success', 'Updated succesfully.');                    
            }else{
                $dataArray['created_at'] = CURRENT_DATETIME;
                $this->Sitefunction->insertData("tbl_up_down_time_reason",$dataArray);
            }
            // echo "<pre>";print_r($dataArray);
        }

        $status = "success";
        $message = 'Submitted Succesfully';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function rejectionDelete_get(){
        $user_id = $this->input->get("user_id");
        $id = $this->input->get('id');
        if(empty($user_id) || empty($id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
             
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $rejection_data = $this->Sitefunction->getIdWiseData("tbl_up_down_time_reason","id",$id);
        if(!empty($rejection_data) && !empty($id) && $id > 0){
            $this->Sitefunction->deleteData("tbl_up_down_time_reason","id",$id);
            $status = "success";
            $message = 'Deleted Successfully!';
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }else{
            $status = EMPTY_STATUS;
            $message = "Record not found.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $status = "success";
        $message = '';
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}