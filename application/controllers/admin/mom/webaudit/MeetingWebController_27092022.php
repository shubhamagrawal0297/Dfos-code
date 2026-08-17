<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class MeetingWebController extends CI_Controller {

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
    
    public function list()
    {
        $url  = site_url()."api/v2/mom/meetings?user_id=".$this->user_id."&module_id=".$this->module_id;
        $meetings = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $this->load->view('mom/webaudit/meetings/list',["meetings"=>$meetings ?? array()]);
    }

    public function add()
    {
        $url  = site_url()."api/v2/mom/user-groups?user_id=".$this->user_id."&module_id=".$this->module_id;
        $user_groups = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        $url  = site_url()."api/v2/mom/projects?user_id=".$this->user_id."&module_id=".$this->module_id;
        $projects = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);


        $this->load->view('mom/webaudit/meetings/add',["user_groups"=>$user_groups,"projects"=>$projects]);
    }

    public function store()
    {
        $meeting_name = $this->input->post("name");
        $user_group_id = $this->input->post("user_group_id");
        $project_id = $this->input->post("project_id");
        $start_date = $this->input->post("start_date");
        $end_date = $this->input->post("end_date");
        $frequency = $this->input->post("frequency");
        $frequency_days = $this->input->post("frequency_days");

        if(!$meeting_name || !$user_group_id || !$project_id || !$start_date) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $start_date = date('Y-m-d',strtotime($start_date));
        $end_date = date('Y-m-d',strtotime($end_date));

        $post_data = array("user_id"=>$this->user_id,"module_id"=>$this->module_id,"meeting_name"=>$meeting_name,"user_group_id"=>$user_group_id,"project_id"=>$project_id,"start_date"=>$start_date,"end_date"=>$end_date,"frequency"=>$frequency,"frequency_days"=>$frequency_days);

        $url = site_url()."api/v2/mom/meetings/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");

        if($api_response && $api_response->status == "error"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;

        $this->session->set_flashdata('success', 'Meeting created Successfully');
        redirect("admin/mom/web/meetings");

    }

    public function calendarView()
    {
        $this->load->view('mom/webaudit/calendar/meeting-calendar');
    }
    
    public function calendarFilter()
    {
        $date = $this->input->get("date");
        $date = $date ? date("Y-m-d",strtotime($date)) : date("Y-m-d");
        
        $url  = site_url()."api/v2/mom/calendar/my-meetings?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".$date;

        $schedulelist = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        
        print_r(json_encode($schedulelist));
    }

    public function meetingDelete($id){

        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("mom_meetings","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
}