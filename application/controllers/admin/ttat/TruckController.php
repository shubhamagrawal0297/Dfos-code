<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set('display_errors',1);

class TruckController extends CI_Controller {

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
        $list = $this->TTAT_model->truckList($this->module_id);
        $this->load->view('ttat/trucks/list',["list"=>$list]);
    }
    
    public function add()
    {
        $id = $this->input->get("id");
        if($id){
            $editdata = $this->Sitefunction->fetchData("ttat_trucks",array("id"=>$id))[0] ?? "";
        }
        
        $this->load->view('ttat/trucks/add',["editdata"=>$editdata ?? '',"notifyuserslist"=>$notifyuserslist]);
    }

    public function store()
    {
        $name = trim($this->input->post("name"));
        $color_code = trim($this->input->post("color_code"));
        $id = trim($this->input->post("id"));

        if(!$name){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $already_check = array("name"=>$name,"module_id"=>$this->module_id,"deleted_at"=>NULL);
        if($id){ 
            $already_check['id !='] = $id; 
        }
        $is_already = $this->Sitefunction->fetchData("ttat_trucks",$already_check,"id");

        if($is_already){
            $this->session->set_flashdata('error', 'Truck No already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "name"=>$name,
            "color_code"=>$color_code ?? null,
            "module_id"=>$this->module_id
        );

        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("ttat_trucks","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("ttat_trucks",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Truck created.');
        redirect('admin/ttat/trucks');
    }   

    public function truck_device_view()
    {
        $truck_id = $this->input->get("truck_id");
        $device_id = $this->input->get("device_id");

        $devices = $this->TTAT_model->listTruckDevices(array("truck_id"=>$truck_id,"device_id"=>$device_id,"module_id"=>$this->module_id));

        $this->load->view("ttat/trucks/map-device",["devices"=>$devices,"truck_id"=>$truck_id,"device_idkey"=>$device_id]);
    }

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("ttat_trucks","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function device_map_store()
    {
        $device_id = $this->input->post("device_id");
        $truck_id = $this->input->post("truck_id");

        if(!$device_id || !$truck_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update = array("device_id"=>$device_id,"updated_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("ttat_trucks","id",$truck_id,$update);

        $this->session->set_flashdata('success', 'Device mapped Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function device_map_delete()
    {
        $truck_id = $this->input->post("truck_id");

        if(!$truck_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->db->query("UPDATE `ttat_trucks` SET `device_id` = NULL WHERE `ttat_trucks`.`id` = ".$truck_id." ");

        $this->session->set_flashdata('success', 'Device removed Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

}