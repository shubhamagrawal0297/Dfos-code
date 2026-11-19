<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ShiftController extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('ShiftModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }

	public function ShiftListPlantWise($plant_id)
    {        
    	$department_id = $this->input->get("department_id");
        if($department_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("departments","department_id",$department_id);
            $data['department_id'] = $department_id;
        }

        $data['plant_id'] = $plant_id;
        $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$plant_id);
        $data['site_id'] = $plant_data->site_id;

        $data['department_list'] = $this->Sitefunction->getIdWiseDataAllData("departments","plant_id",$plant_id);            
        $this->load->view('settings/infra/infraSettings/department/department_list',$data);
    }

    public function shiftList()
    {
        $shift_id = $this->input->get("shift_id");
        if($shift_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("shifts","shift_id",$shift_id);
            $plant_data = $this->Sitefunction->getIdWiseData("plants","plant_id",$data['edit_data']->plant_id);
            $data['shift_id'] = $shift_id;
            $data['edit_data']->site_id = $plant_data->site_id;
        }
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites","company_id",$this->company_id);
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("shifts","company_id",$this->company_id);

        $this->load->view('settings/shift/shift_list',$data);
    }

    public function shiftInsert()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $insertData = $_POST;
        unset($insertData['site_id']);
        $insertData['user_id'] = $this->user_id;

        $array_arg_check = array("table"=>"shifts","fieldname"=>"shift_name","id"=>$_POST['shift_name'],"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"shift_id","fieldnotid"=>isset($_POST['shift_id']) ? $_POST['shift_id'] : null);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='') {
            $this->session->set_flashdata('error', 'Shift is already created.');
            redirect($url); die();
        }

        $insertData['company_id'] = $this->company_id;
        if(isset($_POST['shift_id'])){
            $shift_id = $_POST['shift_id'];
            $insertData['updated_at'] = CURRENT_DATETIME;                
            $id = $this->Sitefunction->updateData("shifts","shift_id",$shift_id,$insertData);
            $msg = "Updated";
        }else{
            $insertData['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("shifts",$insertData);
            $msg = "Inserted";
        }

        $this->session->set_flashdata('error', 'Insert Error.');
        if($id){
            $this->session->set_flashdata('success', $msg.' Successfully.');
        }

        $url = "admin/shift/list";
        redirect($url); 
    }

    public function shiftDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("shifts","shift_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.'); 
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

}
