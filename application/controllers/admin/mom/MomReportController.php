<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class MomReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('MomMeetingReportModel');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    public function meetingsWeekly()
    {
        $filterYear = date('Y');
        $filterMonth = date('m',strtotime('-1 months'));
        $meetings = $this->MomMeetingReportModel->getMeetingsWeekly(["year"=>$filterYear,"month"=>$filterMonth,"module_id"=>$this->module_id]);
        $this->load->view('mom/reports/meetings-weekly',["filterYear"=>$filterYear,"filterMonth"=>$filterMonth,"meetings"=>$meetings]);
    }

    public function meetingsWeeklyFilter()
    {
        $filterYear = $this->input->get('filterYear');
        $filterMonth = $this->input->get('filterMonth');
        $filterMonth = $filterMonth < 10 ? "0".$filterMonth : $filterMonth;
        $meetings = $this->MomMeetingReportModel->getMeetingsWeekly(["year"=>$filterYear,"month"=>$filterMonth,"module_id"=>$this->module_id]);
        $this->load->view('mom/reports/meetings-weekly-filter',["filterYear"=>$filterYear,"filterMonth"=>$filterMonth,"meetings"=>$meetings]);
    }

}