<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class LocationController extends REST_Controller {

	public function __construct()
	{  
		parent::__construct();
		$this->load->model('LocationModel');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('ModuleModel');
        $techfiles = array();
	}

	public function locationList_get()
	{
		$user_id = trim($this->input->get("user_id"));

        if($user_id)
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);

                if($decodedToken != false) 
                {   
                    $array_arg = array("company_id"=>$decodedToken->company_id);

                    $location_data = $this->LocationModel->getLocationListApi($array_arg);

                    if(isset($location_data) && $location_data !='false' && !empty($location_data))
                    {
                        $data = $location_data;
                        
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
    // location list module wise 
    public function locationListModuleWise_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $module_id = trim($this->input->get("module_id"));

        if($module_id && $user_id)
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {

                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                if($decodedToken != false) 
                { 
                    $location_data = $this->ModuleModel->getModuleResourceList($module_id,$decodedToken->company_id);
                    if(isset($location_data) && $location_data !='false' && !empty($location_data))
                    {
                        $data = $location_data;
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
                else{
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
    public function locationRowData_get()
    {
        $resource_id = trim($this->input->get("resource_id"));
        $limit = trim($this->input->get("limit"));
        if($resource_id)
        {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $where_array = array("resource_id"=>$resource_id,"limit"=>$limit);
                $rowDataList = $this->SitefunctionIot->getRowTableAllData($where_array);
                if(isset($rowDataList) && $rowDataList !='false' && !empty($rowDataList))
                {
                    $data = $rowDataList;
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

}

?>