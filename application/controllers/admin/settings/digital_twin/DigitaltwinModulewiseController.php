<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class DigitaltwinModulewiseController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model("DigitalTwinModel");
        $this->data = array();
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function digitaltwinModulewise(){
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $material_list = $this->DigitalTwinModel->digitaltwinMaterials($array_arg);
        $user_list = $this->DigitalTwinModel->digitaltwinUsers($array_arg);
        $machine_list = $this->DigitalTwinModel->digitaltwinMachines($array_arg);
        $area_list = $this->DigitalTwinModel->digitaltwinAreas($array_arg);
        $this->data['material_list'] = $material_list;
        $this->data['user_list'] = $user_list;
        $this->data['machine_list'] = $machine_list;
        $this->data['area_list'] = $area_list;
        $this->load->view("settings/digital_twin/new_modulewise/digital_twin_module", $this->data);
    }
}

?>