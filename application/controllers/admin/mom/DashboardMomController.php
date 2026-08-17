<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class DashboardMomController extends CI_Controller {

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
    public function dashboard()
    {
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        if(!empty($start_date) && !empty($end_date)){
            $formdate = date('Y-m-d',strtotime($start_date));
            $todate = date('Y-m-d',strtotime($end_date));
        }else{
            $formdate = date('Y-m-d');
            $todate = date('Y-m-d',strtotime('-15 day'));
        }
        $this->data['module_id'] = $this->module_id;
        $this->data['module_data'] = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id);
        if(!empty($this->data['module_data']) && $this->data['module_data']->module_dashboard_status == 0){
            
            $this->data['kpiData'] = $this->calculateMeetings($formdate,$todate);
            $this->data['kpiList'] = $this->SitefunctionIot->get_data_by_id("tbl_mom_label_list","module_id",$this->module_id,"",array("label_status"=>"1","label_type"=>"kpi"),"label_order","asc");
            $this->data['graphList'] = $this->SitefunctionIot->get_data_by_id("tbl_mom_label_list","module_id",$this->module_id,"",array("label_status"=>"1","label_type"=>"graph"),"label_order","asc");
            $this->data['monthGraph'] = $this->MomMeetingReportModel->getMonthWiseMeetingDone($this->module_id);
            $this->data['monthCompilation'] = $this->MomMeetingReportModel->getMonthWiseCompilation($this->module_id);
            // echo "<pre>";print_r($this->data['monthGraph']);exit();
        }
        $this->load->view('mom/dashboard/dashboard',$this->data);
    }
    public function calculateMeetings($formdate,$todate){
        $dataArray = array();
        $sqlQuery = "SELECT count(id) as total_meeting_scheduled from mom_meetings WHERE module_id = ".$this->module_id." AND deleted_at IS NULL and (date(start_date) >= '".$formdate."' and date(end_date) <= '".$todate."')";
        $dataArray['total_meeting_schedule'] = $this->db->query($sqlQuery)->row()->total_meeting_scheduled;
        // echo $sqlQuery;exit();
        $sqlQuery2 = "SELECT COUNT(mmc.id) as total_meeting_done from mom_meeting_closures as mmc JOIN mom_meetings as mm ON mm.id = mmc.meeting_id WHERE mm.module_id = ".$this->module_id." AND (mm.deleted_at IS NULL OR mm.deleted_at='0000-00-00 00:00:00') and mmc.status = 1 and (date(mm.start_date) >= '".$formdate."' and date(mm.end_date) <= '".$todate."')";
        $dataArray['total_meeting_done'] = $this->db->query($sqlQuery2)->row()->total_meeting_done;

        $sqlQuery = "SELECT count(distinct(user_group_id)) as total_group_involved from mom_meetings WHERE module_id = ".$this->module_id." AND deleted_at IS NULL and (date(start_date) >= '".$formdate."' and date(end_date) <= '".$todate."') ";
        $dataArray['total_group_involved'] = $this->db->query($sqlQuery)->row()->total_group_involved;

        $userQuery = "select ug.group_users from mom_meetings as mm join mom_user_groups as ug on ug.id = mm.user_group_id where mm.module_id = ".$this->module_id." and mm.deleted_at is null and (date(mm.start_date) >= '".$formdate."' and date(mm.end_date) <= '".$todate."') group by mm.user_group_id";
        $userList = $this->db->query($userQuery)->result();
        if(!empty($userList)){
            $userids = array();
            foreach ($userList as $key => $urow) {
                $useridslist = explode(",",$urow->group_users);
                foreach ($useridslist as $kid => $iduser) {
                    if(!in_array($iduser,$userids)){
                        $userids[] = $iduser;
                    }
                }
            }
            $dataArray['total_users_involved'] = !empty($userids) ? count($userids) : 0;
        }else{
            $dataArray['total_users_involved'] = 0;
        }
        $compilation = 0;
        $count = 0;
        $year = date('Y');
        $month = date('m');
        $meetings = $this->MomMeetingReportModel->getMeetingsWeeklyData(["year"=>$year,"month"=>$month,"module_id"=>$this->module_id]);
        if(!empty($meetings)){
            foreach ($meetings as $mkey => $row) {
                if(!empty($mtng->compliance) && $mtng->compliance > 0){
                    $compilation = $compilation + $mtng->compliance;
                    $count++;
                }
            }
        }
        if($compilation > 0 && $count > 0){
            $dataArray['compilation'] = round($compilation / $count,2);   
        }else{
            $dataArray['compilation'] = 0;
        }

        return $dataArray;
    }
}