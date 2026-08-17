<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

// ini_set('display_errors',1);

class DeviceController extends CI_Controller {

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
        $list = $this->Sitefunction->fetchData("ttat_devices",array("module_id"=>$this->module_id,"deleted_at"=>NULL));
        $this->load->view('ttat/devices/list',["list"=>$list]);
    }

    public function add()
    {
        $id = $this->input->get("id");
        if($id){
            $editdata = $this->Sitefunction->fetchData("ttat_devices",array("id"=>$id))[0];
        }
        $this->load->view('ttat/devices/add',["editdata"=>$editdata ?? '']);
    }

    public function store()
    {
        $name = trim($this->input->post("name"));
        $device_unique_id = trim($this->input->post("device_unique_id"));
        $id = trim($this->input->post("id"));

        if(!$name){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $already_check = array("device_unique_id"=>$device_unique_id,"module_id"=>$this->module_id,"deleted_at"=>NULL);
        if($id){ 
            $already_check['id !='] = $id; 
        }
        $is_already = $this->Sitefunction->fetchData("ttat_devices",$already_check,"id");

        if($is_already){
            $this->session->set_flashdata('error', 'Device already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "name"=>$name,
            "device_unique_id"=>$device_unique_id ?? null,
            "module_id"=>$this->module_id
        );

        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("ttat_devices","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("ttat_devices",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Device created.');
        redirect('admin/ttat/devices');
    }   

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("ttat_devices","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

}