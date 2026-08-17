<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//session_start();

class SubLocationController extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model('LocationModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

	public function subLocationList($location_id)
    {        
    	$sublocation_id = $this->input->get("sublocation_id");
        if($sublocation_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("sublocations","sublocation_id",$sublocation_id);
            $data['sublocation_id'] = $sublocation_id;
        }

        $data['location_id'] = $location_id;
        $data['sublocation_list'] = $this->Sitefunction->getIdWiseDataAllData("sublocations","location_id",$location_id);            
        $this->load->view('settings/infra/infraSettings/location/sublocation/sublocation_list',$data);
    }

    public function subLocationInsert()
    {
        $insertData = $_POST;
        $insertData['company_id'] = $this->company_id;
        $insertData['user_id'] = $this->user_id;

        if(isset($_POST['sublocation_id'])){
            $sublocation_id = $_POST['sublocation_id'];
            $insertData['updated_at'] = CURRENT_DATETIME;                
            $id = $this->Sitefunction->updateData("sublocations","sublocation_id",$sublocation_id,$insertData);
            $msg = "Updated";
        }else{
            $insertData['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("sublocations",$insertData);
            $msg = "Inserted";
        }

        $this->session->set_flashdata('success', $msg.' Successfully.');
        if(!$id){
            $this->session->set_flashdata('error', 'Insert Error.');    
        }

        redirect("admin/sublocation/list/".$_POST['location_id']);
    }

    public function subLocationDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("sublocations","sublocation_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function sublocationListAjax()
    {
        $location_id = $this->input->get("location_id");
        $sublocation_list = $this->Sitefunction->getIdWiseDataAllData("sublocations","location_id",$location_id);
        echo json_encode($sublocation_list);
    }
}
