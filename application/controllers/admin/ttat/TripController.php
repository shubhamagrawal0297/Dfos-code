<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// ini_set('display_errors',1);

class TripController extends CI_Controller {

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
    }
    
    public function list()
    {
        $list = $this->Sitefunction->fetchData("ttat_trips",array("module_id"=>$this->module_id,"deleted_at"=>NULL));
        $this->load->view('ttat/trips/list',["list"=>$list]);
    }

    public function add()
    {
        $id = $this->input->get("id");
        if($id){
            $editdata = $this->Sitefunction->fetchData("ttat_trips",array("id"=>$id))[0];
        }
        $this->load->view('ttat/trips/add',["editdata"=>$editdata ?? '']);
    }

    public function store()
    {
        $name = trim($this->input->post("name"));
        $latitude = trim($this->input->post("latitude"));
        $longitude = trim($this->input->post("longitude"));
        $radius = trim($this->input->post("radius"));
        $triptype = trim($this->input->post("triptype"));
        $id = trim($this->input->post("id"));

        if(!$name){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $already_check = array("name"=>$name,"module_id"=>$this->module_id,"deleted_at"=>NULL);
        if($id){ 
            $already_check['id !='] = $id; 
        }
        $is_already = $this->Sitefunction->fetchData("ttat_trips",$already_check,"id");

        if($is_already){
            $this->session->set_flashdata('error', 'Device already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "name"=>$name,
            "latitude"=>$latitude,
            "longitude"=>$longitude,
            "radius"=>$radius,
            "triptype"=>$triptype,
            "module_id"=>$this->module_id
        ); 

        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("ttat_trips","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("ttat_trips",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Device created.');
        redirect('admin/ttat/trips');
    }   

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("ttat_trips","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function trip_status_change()
    {
        $id = $this->input->post('id');
        $status = $this->input->post('status');
        $this->Sitefunction->updateData("ttat_trips","id",$id,array("status"=>$status));
        return true;
    }

}