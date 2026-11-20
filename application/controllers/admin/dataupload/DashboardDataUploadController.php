<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//session_start();
ini_set('max_execution_time', 300); //300 seconds = 5 minutes
class DashboardDataUploadController extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('CompanyModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id']; 
    }
 
    public function datauploadDashboard()
    {    
        $module_data = $this->CompanyModel->getIdWiseData("modules","module_id",$this->module_id);
        if($module_data) {
           $modules_type = $module_data->module_type;
           $module_name = $this->CompanyModel->getIdWiseDataAllData("module_linking","module_type",$modules_type);
        }
         
        $data['module_data'] = $module_name;
        $data['module_id'] = $this->module_id;

        $this->load->view("data_upload/dashboard_data_upload/data_upload_dashboard", $data);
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
        $url = str_replace(" ", '%20', $url);
        
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
          'Authorization:'.$token,
          'Content-Type: multipart/form-data',
        ));
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);

        // EXECUTE:
        $result = curl_exec($curl);

        //print_r($result);die();

        if(!$result){die("Connection Failure");}
        curl_close($curl);

        if($result !=''){
            $result_data = json_decode($result);
            if(isset($result_data->status) && $result_data->status == 'success'){
                return $result_data->Root;
            }else{
                return array();
            }
        }else{
            return array();
        }
    }

}