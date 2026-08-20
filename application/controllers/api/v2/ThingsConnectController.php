<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ThingsConnectController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        error_reporting(E_ALL);
        ini_set('display_errors', '1');

        $this->load->model("AlarmModel");
        $this->load->model('ImageUpload');
        $this->load->model('IOTModel');
        $this->load->model('ThingsConnectModel');
        $this->load->library('authorizationcheck');
        $techfiles = array();
    }
    
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function skuStore_post()
    {
        $user_id = $this->input->post("user_id");
        $part_name = $this->input->post('part_name');
        $sku_no = $this->input->post('sku_no');
        $die_type = $this->input->post('die_type');
        $die_name = $this->input->post('die_name');
        $module_id = $this->input->post('module_id');
        $sku_id = $this->input->post('sku_id');

        if(!$part_name && !$sku_no && !$user_id){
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

        $image_name = NULL;
        if(isset($_FILES['attach_program']) && $_FILES['attach_program']) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."thingsConnect/";
            $image_name = $this->ImageUpload->file_upload($upload_path,'attach_program');
        }

        if(isset($sku_id) && $sku_id != '') {
            $chkArr = array("part_name"=>$part_name, "sku_no"=>$sku_no, "module_id"=>$module_id, "sku_id !="=>$sku_id);
        } else {
            $chkArr = array("part_name"=>$part_name, "sku_no"=>$sku_no, "module_id"=>$module_id);
        }
        
        $chkSku = $this->Sitefunction->fetchData("sku",$chkArr);
        if(count($chkSku) > 0){
            $status = "exists";
            $message = "Part name or SKU already exists";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $sku_data = array(
            'part_name'=>$part_name, 
            'sku_no'=>$sku_no, 
            'die_type'=>$die_type, 
            'die_name'=>$die_name, 
            //'attach_program'=>$image_name,
            'module_id'=>$module_id,
        );

        if($image_name) {
            $sku_data['attach_program'] = $image_name;
        }

        if(isset($sku_id) && $sku_id != '') {
            $msg = "Updated Succesfully.";
            $this->Sitefunction->updateData("sku","sku_id",$sku_id,$sku_data);
        } else {
            $msg = "Inserted Succesfully.";
            $this->Sitefunction->insertData("sku",$sku_data);
        }

        $status = "success";
        $message = $msg;
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function scheduleStore_post()
    {
        $user_id = $this->input->post("user_id");
        $part_name = $this->input->post('part_name');
        $resource_id = $this->input->post('resource_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $module_id = $this->input->post('module_id');
        $schedule_id = $this->input->post('schedule_id');

        if(!$resource_id && !$part_name && !$user_id && !$start_date && !$end_date){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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

        if (strtotime($start_date) > strtotime($end_date)) {
            $status = "invalid";
            $message = "End date cannot be greater than Start date";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $condQry = '';
        if($schedule_id) {
            $condQry = ' and schedule_id != "'.$schedule_id.'" ';
        }
        $chkSchedule = $this->db->query("SELECT COUNT(*) as count FROM performance_schedule where module_id = ".$module_id." and resource_id = ".$resource_id." ".$condQry." and ((start_date <= '".$start_date."' and end_date >= '".$start_date."') OR (start_date <= '".$end_date."' and end_date >= '".$end_date."')) ");
        if($chkSchedule->row()->count > 0){
            $status = "exists";
            $message = "Schedule already exists";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $sku_data = array(
            'part_name'=>$part_name,
            'resource_id'=>$resource_id,
            'start_date'=>$start_date,
            'end_date'=>$end_date,
            'module_id'=>$module_id,
        );

        if(isset($schedule_id) && $schedule_id != '') {
            $msg = "Updated Succesfully.";
            $this->Sitefunction->updateData("performance_schedule","schedule_id",$schedule_id,$sku_data);
        } else {
            $msg = "Inserted Succesfully.";
            $this->Sitefunction->insertData("performance_schedule",$sku_data);
        }

        $status = "success";
        $message = $msg;
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    // @Nilesh planning list 12/06/2023
    public function iotPlanningList_get(){
       
        $user_id = $this->input->get("user_id");
        $location_id = trim($this->input->get("location_id") ?? 0);
        $model_id = trim($this->input->get("model_id") ?? 0);
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $offset = $this->input->get("offset");

        if(empty($location_id) || empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        // $headers = $this->input->request_headers();
        // $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        // if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
        //     $status = "header request failed";
        //     $message = '';
        //     $techfiles =  array();
        //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        // }
        // $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        // if (!$decodedToken) {
        //     $status = "invalid";
        //     $message = SESSION_EXPIRE_MSG;
        //     $techfiles = array();
        //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        // }   

        $fromdate = $fromdate ? date('Y-m-d',strtotime($fromdate)) : date('Y-m-d');
        $todate = $todate ? date('Y-m-d',strtotime($todate)) : date('Y-m-d');
        $tag_id = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? ""; // production tag

        if (!$tag_id) :
            $status = 'error';
            $message = 'production tag not found!';
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        endif;
        
        $pagelimit = 10;
        $offset = $offset ?? 0;
        $data_array = $this->ThingsConnectModel->get_planning_date($location_id,$model_id,$tag_id,$fromdate,$todate,$pagelimit,$offset);
        if (!$data_array) :
            $status = 'error';
            $message = 'No record found';
            $techfiles = array(); 
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        endif;

        $is_more_data = count($data_array) === $pagelimit;
        $offset = $is_more_data ? count($data_array) + (int) $offset : $offset;

        $status = "success";
        $message = "Record found Successfully.";
        $this->response(array('status'=>$status,'message'=>$message,'is_more_data'=>$is_more_data,'offset'=>$offset,'Root'=>$data_array), 200);
        
    } 
    // @nilesh model list 12/06/2023
    public function iotModelList_get(){
        $location_id = trim($this->input->get("location_id"));
        $model_id = trim($this->input->get("model_id"));
        if(!empty($location_id))
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $data_array = $this->ThingsConnectModel->model_active_list($location_id);
                if(!empty($data_array))
                {
                    $data = $data_array;
                    $status = "success";
                    $message = "Record found Successfully.";
                    $techfiles = $data;
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
                else
                {
                    $status = EMPTY_STATUS;
                    $message = "Record not found.";
                    $techfiles = array(); 
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
    }
    // @nilesh update planning status 12/06/2023
    public function iotPlanningUpdate_post(){
        $planning_id = trim($this->input->post("planning_id"));
        $plan_end_date = trim($this->input->post("plan_end_date"));
        $plan_end_time = trim($this->input->post("plan_end_time"));
        if(!empty($planning_id) && !empty($plan_end_date) && !empty($plan_end_time))
        {
            $headers = $this->input->request_headers();
                      //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {

                $old_planned_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning","id",$planning_id,"",array(),"","","","row");
                if(!empty($old_planned_data)){
                    $log_data = array(
                        "planning_id" => $planning_id,
                        "old_end_date" => $old_planned_data->end_date,
                        "old_end_time" => $old_planned_data->end_time,
                        "new_end_date" => date("Y-m-d",strtotime($plan_end_date)),
                        "new_end_time" => date("H:i:s",strtotime($plan_end_time)),
                        "created_at" => CURRENT_DATETIME
                    );
                    $this->SitefunctionIot->insertData("tbl_production_planning_log",$log_data);
                    $update_array = array(
                        "end_date" => date("Y-m-d",strtotime($plan_end_date)),
                        "end_time" => date("H:i:s",strtotime($plan_end_time)),
                        "updated_at"=>CURRENT_DATETIME
                    );
                    $result = $this->SitefunctionIot->updateData("tbl_production_planning","id",$planning_id,$update_array);
                    if(!empty($result))
                    {
                        $status = "success";
                        $message = "Record updated Successfully.";
                        $techfiles = array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                }else{
                    $status = EMPTY_STATUS;
                    $message = "Record not found.";
                    $techfiles = array(); 
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
    }
    /*End*/

    /*@Nilesh 11/08/2023*/
    public function dprMISReport_get(){
        $user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        if(empty($location_id) && empty($user_id)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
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

        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        $tablename = "plc_floattable_".$location_id."_countbool";
        $arg_array = array("resource_id"=>$location_id,"tablename"=>$tablename);

        // echo "<pre>";print_r($arg_array);exit;
        $data_array = $this->ThingsConnectModel->dayWiseProductionData($arg_array,$fromdate,$todate);
        // echo "<pre>";print_r($data_array);exit;
        if(!empty($data_array) && count($data_array) > 0){
            $status = "success";
            $message = '';
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$data_array), 200);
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
    public function locationTagData_get(){
        $user_id = $this->input->get("user_id");
        $location_id = $this->input->get('location_id');
        $tag_ids = $this->input->get('tag_ids');
        $fromdate = $this->input->get('fromdate');
       /* if(empty($location_id) && empty($tag_ids)){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);*/
       /* $company_id = $decodedToken->company_id ?? 0;
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }*/
        if(!empty($fromdate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 days'));
        }
        $curMonth = date("m", strtotime($fromdate));
        $curYear = date("Y", strtotime($fromdate));
        $curQuarter = ceil($curMonth / 3);
        // plc_floattable_1050_q3_2021
        $quarter_table = "plc_floattable_".$location_id."_q".$curQuarter."_".$curYear;
        if($this->db->table_exists($quarter_table)){
            $tablename = $quarter_table;
        }
        else{
            $tablename = "plc_floattable_".$location_id;
        }
        $row_data = array();
        $tag_ids = !empty($tag_ids) ? $tag_ids : array();
        foreach ($tag_ids as $key => $tag) {
            $tag_id = 'tag'.$tag;
            $tag_name = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tag,"tag_type")[0]->tag_type ?? '';
            $tag_data = $this->SitefunctionIot->get_data_by_id($tablename,"DATE(created_at)",$fromdate,$tag_id,array(),"id","DESC","1")[0]->$tag_id ?? 0;
            $row_data[] = (object) array("tag_id"=>$tag,"tag_name"=>$tag_name,"tag_data"=>$tag_data);
        }
        $this->response($row_data, 200);
    }
    public function modelDataList_get(){
        $user_id = $this->input->get("user_id");
        $model_id = $this->input->get("model_id");

        if(!$model_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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
        
        $result =  $this->ThingsConnectModel->get_model_data_id_wise($model_id);
        if(!$result){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Facilities listed.";
        $techfiles = $result;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>