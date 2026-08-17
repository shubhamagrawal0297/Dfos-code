<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// ini_set("display_errors",1);

class MeetingClosureWebController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }
    
    public function add($project_id,$meeting_id)
    {
        $date = $this->input->get("date");
        $url  = site_url()."api/v2/mom/meeting/closure-data?user_id=".$this->user_id."&id=".$meeting_id."&date=".$date;
        
        $meeting_data = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        if($meeting_data->closure_id){
            $this->load->view('mom/webaudit/closure/detail',["meeting_data"=>$meeting_data ?? array()]);
        }else{
            $this->load->view('mom/webaudit/closure/add',["meeting_data"=>$meeting_data ?? array(),"project_id"=>$project_id,"meeting_id"=>$meeting_id,"date"=>$date]);
        }
    }

    public function store()
    {
        $meeting_id = $this->input->post('meeting_id');
        $project_id = $this->input->post('project_id');
        $meeting_users = $this->input->post('meeting_users');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');

        if(!$meeting_id || !$project_id || !$meeting_users){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $closure_document = '';
        if($_FILES['closure_document'] && $_FILES['closure_document']['name']){
            $tmpfile = $_FILES['closure_document']['tmp_name'];
            $filename = basename($_FILES['closure_document']['name']);
            $closure_document = curl_file_create($tmpfile, $_FILES['closure_document']['type'], $filename);
        }

        $attendance_data = array();
        foreach ($meeting_users as $key => $value) {
            $obj = (object) array("user_id"=>$key,"is_present"=>$value);
            $attendance_data[] = $obj;
        }

        $post_data = array("user_id"=>$this->user_id,"meeting_id"=>$meeting_id,"project_id"=>$project_id,"attendance_data_json"=>json_encode($attendance_data),"remark"=>$remark,"closure_document"=>$closure_document,"date"=>$date);

        $url = site_url()."api/v2/mom/meeting/closure/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;

        $this->session->set_flashdata('success', 'Meeting created Successfully');
        redirect("admin/mom/web/meetings/calendar");


    }

    public function cancelStore()
    {
        $meeting_id = $this->input->post('meeting_id');
        $project_id = $this->input->post('project_id');
        $remark = $this->input->post('remark');
        $date = $this->input->post('date');

        if(!$meeting_id || !$project_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $post_data = array("user_id"=>$this->user_id,"meeting_id"=>$meeting_id,"project_id"=>$project_id,"remark"=>$remark,"date"=>$date);

        $url = site_url()."api/v2/mom/meeting/cancel/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;

        $this->session->set_flashdata('success', 'Meeting canceled Successfully');
        redirect("admin/mom/web/meetings/calendar");
    }
}