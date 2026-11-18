<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DashboardMomController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('DashboardMomModel');
        $this->load->model("PlantModel");
        $this->load->model("ChecksheetAuditModel");
        $this->load->model('CompanyModel');
        $this->load->model('CommonConnectionModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
    }
    
    public function dashboardMom()
    {   
        $module_data = $this->CompanyModel->getIdWiseData("modules","module_id",$this->module_id);
        if($module_data) {
            $modules_type = $module_data->module_type;
            $array_arg = array("module_type"=>$modules_type);
            $module_linking_data = $this->CommonConnectionModel->getModuleLinkingData($array_arg);
        }
        $data['module_data'] = $module_linking_data;

        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->interval_month = 1;
        $user_data->fromdate = "";
        $user_data->todate = "";
        $user_data->module_id = $this->module_id;
        $count_data = $this->DashboardMomModel->getMomDashboardBoxCount($user_data);
        $data['count_data'] = $count_data;
        $data['todate'] = date("m/d/Y");
        $data['fromdate'] = date("m/d/Y", strtotime("-1 months"));
        $data['module_id'] = $this->module_id;
        $this->load->view('dashboard_mom/dashboard_mom',$data);   
    }

    public function dashboardMomFilter()
    {   
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $plant_id = $this->input->get("plant_id");
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id"); 
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->fromdate = $fromdate;
        $user_data->todate = $todate;
        if($this->user_role > 5){
            $user_data->plant_id = $plant_id;
        }
        $user_data->department_id = $department_id;
        $user_data->location_id = $location_id;
        $user_data->module_id = $this->module_id;
        $count_data = $this->DashboardMomModel->getMomDashboardBoxCount($user_data);
        $data['count_data'] = $count_data;
        print_r(json_encode($data));
    }
}
