<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DashboardMaterialController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('MaterialModel');
        $this->load->model("PlantModel");
        $this->load->model('CompanyModel');
        $this->load->model('CommonConnectionModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function dashboardMaterial()
    {        
        $module_data = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$this->module_id));
        $data['module_data'] = $module_data;
        $data['active_module'] = $this->Sitefunction->getIdWiseData("modules","module_id",$this->module_id);

        
        // $data['todate'] = date("m/d/Y");
        // $data['fromdate'] = date("m/d/Y", strtotime("-1 months"));
        $data['module_id'] = $this->module_id;

        // $material_data = $this->Sitefunction->fetchData("materials_new",array("company_id"=>$this->company_id, "deleted_at"=>"0000-00-00 00:00:00"));
        // $data['material_list'] = $material_data;
        // $array_arg = array("material_id"=>$material_data[0]->material_id); //"year"=>date('Y'), "month"=>date('m')
        // $data['dataConsumed'] = $this->MaterialModel->totalConsumeQuantityMonthWise($array_arg);
        // $data['dataSpare'] = $this->MaterialModel->totalSpareCostMonthWise($array_arg);
        // $data['dataMaterialTypes'] = $this->MaterialModel->materialTypeCount(array("company_id"=>$this->company_id));
        
        $this->load->view('material/dashboard/dashboard_material',$data);   
    }

    public function dashboardMaterialFilterNew(){
        $material_id = $this->input->get("material_id");
        $array_arg = array("material_id"=>$material_id); //"year"=>date('Y'), "month"=>date('m')
        $data = $this->MaterialModel->totalConsumeQuantityMonthWise($array_arg);
        print_r(json_encode($data));
    }
    public function dashboardMaterialFilterSpare(){
        $material_id = $this->input->get("material_id");
        $array_arg = array("material_id"=>$material_id); //"year"=>date('Y'), "month"=>date('m')
        $data = $this->MaterialModel->totalSpareCostMonthWise($array_arg);
        print_r(json_encode($data));
    }
    public function dashboardMaterialReport(){
        $array_arg['company_id'] = $this->company_id;
        $material_type = $this->input->get("material_type");
        if($material_type){
            $array_arg['materialtype_id'] = $material_type;
        }
        //print_r($array_arg);die();
        $material_data = $this->MaterialModel->getMaterialFromMaterialType($array_arg);
        $data['material_list'] = $material_data;
        
        $this->load->view("material/report/material_report", $data);   
    }
}

?>