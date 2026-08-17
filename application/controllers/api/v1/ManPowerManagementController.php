<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ManPowerManagementController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('MpmModel');
        $techfiles = array();
	}

    public function mpmAssetsList_get()
    {
        $user_id = trim($this->input->get("user_id"));

        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $mpm_data = $this->MpmModel->getMpmAssetsListApi($decodedToken->company_id);
                    
                    if(isset($mpm_data) && $mpm_data !='false' && !empty($mpm_data))
                    {
                        $data = array();

                        foreach ($mpm_data as $key => $value) {
                            $current_hour = date("H",strtotime(CURRENT_DATETIME));
                            $current_date = date("Y-m-d",strtotime(CURRENT_DATETIME));
                            $array_arg = array("mpm_asset_id"=>$value->mpm_asset_id,"hour"=>$current_hour,"date"=>$current_date);
                            $temp_data = $this->MpmModel->getCurrentTemperature($array_arg);
                            $value->last_scanned_date = "";
                            $value->last_temperature = "";
                            $value->temperature_status = "Pending";
                            if($temp_data){
                                $value->last_scanned_date = $temp_data->created_at;
                                $value->last_temperature = $temp_data->temperature;
                                $value->temperature_status = "Completed";
                            }
                            $data[] = $value;
                        }

                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mpmAssetsDetail_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $mpm_asset_id = trim($this->input->get("mpm_asset_id"));

        if(isset($user_id) && $user_id !='' && $mpm_asset_id && $mpm_asset_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {
                    $mpm_data = $this->MpmModel->getMpmAssetsDetailApi($mpm_asset_id);

                    if(isset($mpm_data) && $mpm_data !='')
                    {
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $mpm_data;
                    }
                    else
                    {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = new stdClass();
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = new stdClass();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mpmAssetsTemperatureStore_post()
    {
    	$user_id = trim($this->input->post("user_id"));
        $mpm_asset_id = trim($this->input->post("mpm_asset_id"));
        $temperature = trim($this->input->post("temperature"));
        
        if(isset($user_id) && $user_id !='' && $mpm_asset_id !='' && $temperature !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $data_insert = array(
                        'temperature'   => $temperature,
                        'mpm_asset_id'    => $mpm_asset_id,
                        'user_id'=>$user_id,
                        'created_at'=>CURRENT_DATETIME
                    );
                    $inserted_id = $this->Sitefunction->insertData("mpm_assets_temperature",$data_insert);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Temperature inserted Successfully.";
                        $techfiles = array("mpm_asset_id"=>$mpm_asset_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mpmUserAttendanceStore_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $attendance_date = date('Y-m-d');
        
        if(isset($user_id) && $user_id !='')
        {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $data_insert = array(
                        'user_id'   => $user_id,
                        'attendance_date'    => $attendance_date,
                        'created_at'=>CURRENT_DATETIME
                    );
                    $inserted_id = $this->Sitefunction->insertData("user_attendance",$data_insert);
                    
                    if($inserted_id)
                    {
                        $status = "success";
                        $message = "Attendance inserted Successfully.";
                        $techfiles = array("attendance_id"=>$inserted_id);
                    }
                    else
                    {
                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = array(); 
                    }
                }
                else
                {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            }
            else
            {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        }
        else
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }
        
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
}

?>