<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityLockedDateController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('FacilityModel');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function list(){
        $id = $this->input->get('id');
        $data['records'] = $this->FacilityModel->getLockedDates(array("module_id"=>$this->module_id));
        $this->load->view('facility_reservations/locked_dates/list',$data);
    }
    
    public function store(){
        
        $locked_date = $this->input->post('locked_date');
        $id = $this->input->post('id');
        $remark = $this->input->post('remark');

        if(!$locked_date){
            $this->session->set_flashdata('error', 'Please enter name.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $condt = array("locked_date"=>$locked_date,"module_id"=>$this->module_id);
        if($id):$condt['id !='] = $id;endif;
        $already = $this->Sitefunction->fetchData("facility_locked_dates",$condt,"id")[0] ?? "";
        if($already):
            $this->session->set_flashdata('error', 'Already Exits.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        $insert_ar = array(
            "locked_date"=>$locked_date,
            "module_id"=>$this->module_id,
            "remark"=>$remark ?? NULL,
        );

        $insert_ar['created_at'] = CURRENT_DATETIME;
        $this->Sitefunction->insertData("facility_locked_dates",$insert_ar);
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function delete($id){
        if($id){
            $this->Sitefunction->deleteData("facility_locked_dates","id",$id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}

?>