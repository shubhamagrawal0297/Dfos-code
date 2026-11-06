<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';
class OpenURLController extends REST_Controller
{
	public function __construct(){  
        parent::__construct();
        $techfiles = array();
    }
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    public function addBLPData_post(){
        $asset = $this->input->post("asset");
        $assetcode = $this->input->post("assetcode");
        $assettype = $this->input->post("assettype");
        $customer = $this->input->post("customer");
        $department = $this->input->post("department");
        $messageid = $this->input->post("messageid");
        $business = $this->input->post("business");
        $site = $this->input->post("site");
        $timestamp = $this->input->post("timestamp");
        $timezone = $this->input->post("timezone");
        $status = $this->input->post("status");
        $comments = $this->input->post("comments");
        $description = $this->input->post("description");
        $read = $this->input->post("read");
        $type = $this->input->post("type");
        $tags = $this->input->post("tags");

        $component = $tags['component'] ?? '';
        $tag = $tags['tag'] ?? '';
        $timestamp = $tags['timestamp'] ?? '';
        $person_count = $tags['person_count'] ?? '';
        $breach_count = $tags['breach_count'] ?? '';
        $unit = $tags['unit'] ?? '';
        $value = $tags['value'] ?? '';

        // echo "<pre>";print_r($tags);exit();
        if(!$asset || !$assetcode || !$assettype || !$customer || !$department){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $insert_data = array(
            "created_at" => CURRENT_DATETIME,
            "tag4261" => $asset,
            "tag4262" => $assetcode,
            "tag4263" => $assettype,
            "tag4264" => $customer,
            "tag4265" => $department,
            "tag4266" => $messageid,
            "tag4267" => $business,
            "tag4268" => $site,
            "tag4269" => $timestamp,
            "tag4270" => $timezone,
            "tag4271" => $status,
            "tag4272" => $comments,
            // "tag4272" => $comments,
            "tag4273" => $read,
            "tag4274" => $type,
            "tag4275" => $component,
            "tag4276" => $tag,
            "tag4277" => $value,
            "tag4278" => $person_count,
            "tag4279" => $breach_count,
            "tag4280" => $unit,
            "tag4281" => $description,
        );
        $last_insert_id = $this->SitefunctionIot->insertData("plc_floattable_13784",$insert_data);
        if($last_insert_id){

        }
        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function addBLPNewData_post(){
        $asset = $this->input->post("asset");
        $assetcode = $this->input->post("assetcode");
        $assettype = $this->input->post("assettype");
        $customer = $this->input->post("customer");
        $department = $this->input->post("department");
        $messageid = $this->input->post("messageid");
        $business = $this->input->post("business");
        $site = $this->input->post("site");
        $timestamp = $this->input->post("timestamp");
        $timezone = $this->input->post("timezone");
        $status = $this->input->post("status");
        $comments = $this->input->post("comments");
        $description = $this->input->post("description");
        $read = $this->input->post("read");
        $type = $this->input->post("type");
        $tags = $this->input->post("tags");
        $image = $this->input->post("image");

        $component = $tags['component'] ?? '';
        $tag = $tags['tag'] ?? '';
        $timestamp = $tags['timestamp'] ?? '';
        $person_count = $tags['person_count'] ?? '';
        $breach_count = $tags['breach_count'] ?? '';
        $unit = $tags['unit'] ?? '';
        $value = $tags['value'] ?? '';

        // echo "<pre>";print_r($tags);exit();
        if(!$asset || !$assetcode || !$assettype || !$customer || !$department){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $insert_data = array(
            "created_at" => CURRENT_DATETIME,
            "tag14" => $asset,
            "tag15" => $assetcode,
            "tag16" => $assettype,
            "tag17" => $customer,
            "tag18" => $department,
            "tag19" => $messageid,
            "tag20" => $business,
            "tag21" => $site,
            "tag22" => $timestamp,
            "tag23" => $timezone,
            "tag24" => $status,
            "tag25" => $comments,
            // "tag4272" => $comments,
            "tag26" => $read,
            "tag27" => $type,
            "tag28" => $component,
            "tag29" => $tag,
            // "tag30" => $value,
            "tag30" => $person_count,
            "tag31" => $breach_count,
            "tag32" => $unit,
            "tag33" => $description,
            "tag1108" => !empty($image) ? $image : $value,
        );
        $last_insert_id = $this->SitefunctionIot->insertData("plc_floattable_2",$insert_data);
        if($last_insert_id){

        }
        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function getUserList_get(){
        //header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Methods: GET, OPTIONS");
        $company_id = $this->input->get("company_id");
        if(!$company_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $user_list = $this->SitefunctionIot->get_data_by_id("users","company_id",$company_id,"user_id,company_id,CONCAT(firstname,' ',lastname) AS username,email,user_modules,is_email_notification,is_push_notification,created_at");
        if(count($user_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $dataArray = array();
        $icount = 0;
        foreach ($user_list as $key => $value) {
            if($icount <= 0){
                $dataArray[] = array_keys((array)$value);
            }
            // echo "<pre>";print_r(array_keys((array)$value));exit();
            $dataArray[] = array_values((array)$value);
        }
        $status = "success";
        $message = "User Data listed.";
        $techfiles = $dataArray;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}