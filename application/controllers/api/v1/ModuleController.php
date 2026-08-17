<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ModuleController extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('ModuleModel');
        $this->load->model('Sitefunction');
        $techfiles = array();
    }
    
    public function moduleList08102021_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $screen_name = trim($this->input->get("screen_name"));
        $module_type = trim($this->input->get("module_type"));
        $is_observation = trim($this->input->get("is_observation"));
        
        if($user_id)
        {
            $headers = $this->input->request_headers();
             //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (array_key_exists('Authorization', $headers) && !empty($headers['Authorization'])) 
            {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
                
                if($decodedToken != false) 
                {   
                    $array_arg = array("company_id"=>$decodedToken->company_id,"user_type"=>$decodedToken->user_type,"user_modules"=>$decodedToken->user_modules,"module_type"=>$module_type,"is_observation"=>$is_observation);
                    $module_data = $this->ModuleModel->getAssignedModule($array_arg);
                    
                    if($module_data)
                    {
                        $data = $module_data;
                        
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

    public function moduleList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $screen_name = trim($this->input->get("screen_name"));
        $module_type = trim($this->input->get("module_type"));
        $is_observation = trim($this->input->get("is_observation"));
        $module_department = trim($this->input->get("module_department"));
        $search_data = trim($this->input->get("search_data"));//@mitesh@01082024 - For uniformality in web and mobile - common use

        if(!$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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
        
        $is_admin = 0;
        if($decodedToken->user_role == 5):
            $is_admin = 1;
        endif;

        $this->load->model('FormViaFormDashboardModel');
        //$platform_type = $headers['platform_type']; // @maulik@17022025 - ##platform_type
        
        $platform_type = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm

        $array_arg = array(
            "company_id"=>$decodedToken->company_id,
            "user_type"=>$decodedToken->user_type,
            "user_modules"=>$decodedToken->user_modules,
            "module_type"=>$module_type,
            "is_observation"=>$is_observation,
            "is_api"=>"yes",
            "user_id"=>$decodedToken->user_id,
            "user_role"=>$decodedToken->user_role,
            "module_department"=>$module_department,
            "search_data"=>$search_data,
            "theme_type" => $decodedToken->theme_type, // @kiran@16072025
            "platform_type"=>$platform_type // @maulik@17022025 - ##platform_type
        );

        // @maulik@02092024 - IT admin get only modules which is assigned for admin purpose
        if($decodedToken->user_role == 7):
            $array_arg['user_admin_modules'] = $decodedToken->user_admin_modules;
        endif;
        // end@maulik
        $module_data = $this->ModuleModel->getAssignedModule($array_arg);

        if(!$module_data){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Module Dashboard URL listed.";
        $techfiles = $module_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function moduleDashboardList_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");
        //$company_id = $this->input->get("company_id");

        if(!$module_id && !$user_id){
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

        // @maulik@24072024 - add condition to not show BOT dynamic button in Apps
        //$moduleDashboard_list = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$module_id,"button_url_type"=>'0')); //@kiran@22012026 - line commented
        $moduleDashboard_list = $this->Sitefunction->fetchData("modules_url", array("module_id" => $module_id, "is_button_location" => null , "button_url_type" => '0', "url_status!=" => 1)); //@kiran@22012026 - line added BUG - QA - Android - Even if dashboard visibility is OFF, on applications they are visible in the scrolling.
        if(count($moduleDashboard_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Module Dashboard URL listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$moduleDashboard_list), 200);
    }
}

?>