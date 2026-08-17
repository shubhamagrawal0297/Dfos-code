<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors',1);

class TTAT_AlarmWebController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('TTAT_alarm_model');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    public function myAlarms(){
        $url  = site_url()."api/v2/ttat/alarms?user_id=".$this->user_id."&module_id=".$this->module_id;
        $my_alarms = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('ttat/webaudit/alarms-list',["my_alarms"=>$my_alarms]);
    }
    
    public function myNotifications($alarm_id){
        $url  = site_url()."api/v2/ttat/alarm/notifications?user_id=".$this->user_id."&alarm_id=".$alarm_id;
        $my_notifications = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('ttat/webaudit/alarm-notifications-list',["my_notifications"=>$my_notifications]);
    }

    public function alarmClosureView()
    {
        $id = $this->input->get("id");
        $url  = site_url()."api/v2/ttat/alarm/notifications/closure-detail?user_id=".$this->user_id."&id=".$id;
        $alarm_noti_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        $this->load->view('ttat/webaudit/alarms-notifications-closure',["id"=>$id,"alarm_noti_data"=>$alarm_noti_data]);
    }

    public function alarmClosureStore()
    {
        $id = $this->input->post("id");
        $action_remark = $this->input->post("action_remark");
        $action_date = $this->input->post("action_date");
        $action_image = $this->input->post("action_image");

        if(!$id || !$action_remark || !$action_date){
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $action_image = '';
        //vipin@19062023
        $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['action_image']['name'],'image');
        if($_FILES['action_image'] && $_FILES['action_image']['name'] && $valid_img){
            $tmpfile = $_FILES['action_image']['tmp_name'];
            $filename = basename($_FILES['action_image']['name']);
            $action_image = curl_file_create($tmpfile, $_FILES['action_image']['type'], $filename);
        }

        $post_data = array(
            "action_remark"=>$action_remark,
            "action_date"=>$action_date,
            "action_image"=>$action_image,
            "user_id"=>$this->user_id,
            "id"=>$id
        );

        $url = site_url()."api/v2/ttat/alarm/notifications/closure-store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization);

        if(!$api_response){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $this->session->set_flashdata('success', 'Submitted Successfully');
        redirect($_SERVER['HTTP_REFERER']);

    }
    
}