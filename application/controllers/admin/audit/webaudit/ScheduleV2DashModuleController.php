<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ScheduleV2DashModuleController extends CI_Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('AuditDashModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function ScheduleList()
    {   
        $url  = site_url()."api/v2/schedule/list?user_id=".$this->user_id."&date=".date("Y-m-d")."&module_id=".$this->module_id;
        $data['schedule_list'] = $this->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('audit/webaudit/schedule/v2/schedule_calendar_view',$data);
    }
    
    public function getCalendarDataDateFilter()
    {
        $date = $this->input->post("date");
        $date = date("Y-m-d",strtotime($date));
        $url  = site_url()."api/v2/schedule/list?user_id=".$this->user_id."&date=".date("Y-m-d");
        $data = $this->callAPI("GET",$url,"",$this->Authorization);
        print_r($data);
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
        $result = curl_exec($curl);//print_r($result);die();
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
}

?>