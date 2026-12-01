<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DashboardMpmController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('DashboardMpmModel');
        $this->load->model('MpmModel');
        $this->load->model("PlantModel");
        $this->load->model("DepartmentModel");
        $this->load->model("LocationModel");
        $this->load->model('CompanyModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ShiftModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in") ['USER_ROLE'];
    }
    
    public function dashboardMpm()
    {       
        $module_data = $this->CompanyModel->getIdWiseData("modules","module_id",$this->module_id);
        if($module_data) {
            $modules_type = $module_data->module_type;
            $array_arg = array("module_type"=>$modules_type);
            $module_linking_data = $this->CommonConnectionModel->getModuleLinkingData($array_arg);
        }
        $data['module_data'] = $module_linking_data;
        $data['module_id'] = $this->module_id;

        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->fromdate = "";
        $user_data->todate = "";
        $user_data->module_id = $this->module_id;
        $user_data->shift = "shift1";
        $user_data->date = date("Y-m-d", strtotime("-1 day"));

        $data['date'] = date("m/d/Y",strtotime($user_data->date));
        $data['shift_list'] = $this->ShiftModel->getShiftCompanyWise($this->company_id);
        $data['consolidateattendance_data'] = $this->DashboardMpmModel->getConsolidateAttendanceChart($user_data);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->MpmModel->getLocationListModuleWise($this->company_id,$this->module_id);
        $data['resource_list'] = $resource_list;
        $this->load->view('manpowermangement/dashboard_mpm/dashboard_mpm',$data);
    }

    public function dashboard_mpm_filter()
    {
        $date = $this->input->get("date");
        $shift = $this->input->get("shift");
        $plant_id = $this->input->get("plant_id");
        $department_id = $this->input->get("department_id");
        $location_id = $this->input->get("location_id");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
        $user_data->fromdate = "";
        $user_data->todate = "";
        $user_data->module_id = $this->module_id;
        $user_data->shift = $shift;
        $user_data->date = date("Y-m-d", strtotime($date));
        $user_data->location_id = $location_id;
        $user_data->department_id = $department_id;
        $user_data->plant_id = $plant_id;
        $data['consolidateattendance_data'] = $this->DashboardMpmModel->getConsolidateAttendanceChart($user_data);
        print_r(json_encode($data));
    }
}

?>