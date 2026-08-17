<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class LabelSettingController extends CI_Controller {
    public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ModuleModel');
        $this->load->model('LabelSettingModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }
    public function addModuleLabel($module_id){

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));
        
        $array_mcheck = array("module_id"=>$module_id,"company_id"=>$this->company_id);
        $module_data = $this->Sitefunction->fetchData("modules",$array_mcheck);
        if(!$module_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        // echo "<pre>";print_r($module_data);exit();
        $this->data['module_id'] = $module_id;
        $this->data['module_data'] = $module_data;
        $this->data['datalist'] = $this->LabelSettingModel->getDefaultLabels($module_id);
        $this->load->view("settings/label_setting/add_dynamic_label",$this->data);
    }
    public function storeLabel(){
        // echo "<pre>";print_r($this->input->post());exit();
        $module_id = $this->input->post("module_id");
        $app_id = $this->input->post("app_id");
        $labelName = $this->input->post("labelName");
        $is_display = $this->input->post("is_display");
        $defualt_name = $this->input->post("defualt_name");
        $edit_id = $this->input->post("edit_id");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));

        if(!empty($app_id) && !empty($module_id)){
            foreach ($app_id as $key => $applabel_id) {
                $dataArray = array(
                    "applabel_id" => $applabel_id,
                    "module_id" => $module_id,
                    "label" => !empty($labelName[$key]) ? $labelName[$key] :  $defualt_name[$key],
                    "is_display" => !empty($is_display[$key]) ? 1 :  0,
                );
                if(!empty($edit_id[$key]) && $edit_id[$key] > 0){
                    $this->Sitefunction->updateData("app_label_modulewise","id",$edit_id[$key],$dataArray);
                    $this->session->set_flashdata('success', 'Updated Successfully.');
                }else{
                    $dataArray['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("app_label_modulewise",$dataArray);
                    $this->session->set_flashdata('success', 'Inserted Successfully.');
                }
            }
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
    public function addDefaultLabel(){
        $defaultName = $this->input->post("defaultName");
        $screen_name = $this->input->post("screen_name");
        $label_type = $this->input->post("label_type");
        $module_type = $this->input->post("module_type");
        $is_display = $this->input->post("is_display");
        $module_id = $this->input->post("module_id");
        
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id"=>$module_id,"is_page"=>"module"));
        
        if(!empty($defaultName) && $defaultName != ""){
         
            $dataArray = array(
                "label_key" => $label_type ?? '',
                "label" => $defaultName ?? '',
                "screen_name" => $screen_name ?? '',
                "module_type" => $module_type ?? '',
                "is_display" => $is_display ?? '',
                "created_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("app_labels",$dataArray);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            
        }else{
            $this->session->set_flashdata('error', 'please complete all fields.');
        }
        redirect($_SERVER['HTTP_REFERER'],'refresh');
    }
}
