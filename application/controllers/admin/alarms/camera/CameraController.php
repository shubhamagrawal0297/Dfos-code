<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CameraController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('DepartmentModel');
        $this->load->model('Sitefunction');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
    }
    
    public function CameraList()
    {
        $material_id = $this->input->get("material_id");
        if($material_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("materials","material_id",$material_id);
            $data['material_id'] = $material_id;
        }
        $data['department_list'] = $this->DepartmentModel->departmentListPlantWise($this->plant_id);
        $data['camera_list'] = $this->Sitefunction->getIdWiseDataAllData("cameras","user_id",$this->user_id);
        
        $this->load->view('alarm/camera/camera_list',$data);
    } 

    public function CameraStore()
    {
        $camera_name = $this->input->post("camera_name");
        $department_id = $this->input->post("department_id"); 
        $location_id = $this->input->post("location_id");       
        $camera_port = $this->input->post("camera_port");
        $camera_id = $this->input->post("camera_id");
        $camera_ip = $this->input->post("camera_ip");
        $id = $this->input->post("id");

        $url = $_SERVER['HTTP_REFERER'];
        
        if($camera_name =='' || $location_id =='') {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($url);die();
        }

        $insert_data = array(
            "camera_name"=>$camera_name,
            "department_id"=>$department_id,
            "location_id"=>$location_id,
            "camera_port"=>$camera_port,
            "camera_id"=>$camera_id,
            "camera_ip"=>$camera_ip,
            "user_id"=>$this->user_id,
        );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"cameras","fieldname"=>"camera_name","id"=>$camera_name,"fieldname2"=>"user_id","id2"=>$this->user_id,"fieldnotequal"=>"id","fieldnotid"=>$id);
        $already_name = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

        if($already_name !='') {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg.' is already exits.');
            redirect($url);die();
        }
        
        if(!$id) {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("cameras",$insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url);
    }  
}

?>