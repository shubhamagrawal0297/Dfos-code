<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class InfraController extends CI_Controller
{
	
	function __construct()
	{
		parent::__construct();
		$this->data = array();
		$this->load->model('Sitefunction');
		$this->load->model('PlantModel');
		$this->load->model('User');
        $this->load->model('DepartmentModel');
        //vipin@10july2023
        $this->load->model('LocationModel');
        $this->load->model('LineModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata("company_data")['company_id'];
	}
	public function infraView(){
        $this->data['company_name'] = $this->session->userdata("company_data")['company_name'];
        $this->data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        $this->data['plantadmins'] = $this->User->getPlantAdmins($this->company_id);
        // echo "<pre>";print_r($this->data['site_list']);exit();
        $this->load->view('settings/infra/infra_view',$this->data);
	}
}