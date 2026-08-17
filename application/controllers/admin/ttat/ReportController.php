<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors',1);

class ReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('TTAT_model');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];

        $this->source_label = $this->company_id != 84 ? 'HUL' : 'SOURCE';
        $this->destination_label = $this->company_id != 84 ? 'SHREEJI' : 'DESTINATION';
    }
    
    public function tripReport(){
        $date = date('Y-m-d');
        $trucktrips = $this->TTAT_model->getTruckTripDataDashboard(array("fromdate"=>$date,"todate"=>$date,"module_id"=>$this->module_id,"page"=>"report"));
        $this->load->view('ttat/reports/trip-report',["trucktrips"=>$trucktrips,"source_label"=>$this->source_label,"destination_label"=>$this->destination_label]);
    }
    public function tripReportFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $quick_filter = $this->input->get("quick_filter");
        if($quick_filter){
            if($quick_filter == 'month'){
                $fromdate = date('Y-m-01');
                $todate = date('Y-m-t');
            }
            if($quick_filter == 'week'){
                $monday = strtotime("last monday");
                $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                $fromdate = date('Y-m-d',$monday);
                $todate = date('Y-m-d',$sunday);
            }
        }
        
        $fromdate = date('Y-m-d',strtotime($fromdate));
        $todate = date('Y-m-d',strtotime($todate));
        $dateFilter = array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$this->module_id,"page"=>"report");
        $tripsdata = $this->TTAT_model->getTruckTripDataDashboard($dateFilter);
        $this->load->view('ttat/reports/trip-report-filter', ['trucktrips'=>$tripsdata]);
    }

    public function truckMonitoringReport()
    {
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-7 days'));
        $trucks = $this->Sitefunction->fetchData("ttat_trucks",array("deleted_at"=>NULL,"module_id"=>$this->module_id),"id,name");
        $truckmonitoring = $this->TTAT_model->truckMonitoringReportAvgHrs(array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$this->module_id,"trucks"=>$trucks));
        $this->load->view('ttat/reports/truck-monitoring-report',["truckmonitoring"=>$truckmonitoring,"trucks"=>$trucks,"todate"=>$todate,"fromdate"=>$fromdate]);
    }
    
    public function truckMonitoringReportFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $quick_filter = $this->input->get("quick_filter");
        if($quick_filter){
            if($quick_filter == 'month'){
                $fromdate = date('Y-m-01');
                $todate = date('Y-m-t');
            }
            if($quick_filter == 'week'){
                $monday = strtotime("last monday");
                $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                $fromdate = date('Y-m-d',$monday);
                $todate = date('Y-m-d',$sunday);
            }
        }

        $fromdate = date('Y-m-d',strtotime($fromdate));
        $todate = date('Y-m-d',strtotime($todate));
        $trucks = $this->Sitefunction->fetchData("ttat_trucks",array("deleted_at"=>NULL,"module_id"=>$this->module_id),"id,name");
        $truckmonitoring = $this->TTAT_model->truckMonitoringReportAvgHrs(array("fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$this->module_id,"trucks"=>$trucks));        
        $this->load->view('ttat/reports/truck-monitoring-report-filter',["truckmonitoring"=>$truckmonitoring,"trucks"=>$trucks]);
    }

    public function alarmClosureReport()
    {
        $this->load->model('TTAT_alarm_model');
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-30 days'));
        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $data['alarm_notifications'] = $this->TTAT_alarm_model->getAlarmClosureReportList($arg);
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $this->load->view('ttat/reports/alarm-closure-report',$data);
    }

    public function alarmClosureReportFilter()
    {
        $this->load->model('TTAT_alarm_model');

        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $quick_filter = $this->input->get("quick_filter");
        if($quick_filter){
            if($quick_filter == 'month'){
                $fromdate = date('Y-m-01');
                $todate = date('Y-m-t');
            }
            if($quick_filter == 'week'){
                $monday = strtotime("last monday");
                $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                $fromdate = date('Y-m-d',$monday);
                $todate = date('Y-m-d',$sunday);
            }
        }

        $fromdate = date('Y-m-d',strtotime($fromdate));
        $todate = date('Y-m-d',strtotime($todate));

        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $data['alarm_notifications'] = $this->TTAT_alarm_model->getAlarmClosureReportList($arg);

        $this->load->view('ttat/reports/alarm-closure-report-filter',$data);
    }

}