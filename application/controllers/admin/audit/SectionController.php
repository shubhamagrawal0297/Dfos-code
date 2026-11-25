<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SectionController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('SectionModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }

    public function sectionList()
    {   
        $section_id = $this->input->get("section_id");
        if($section_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("sections","section_id",$section_id);
            $data['section_id'] = $section_id;
        }
        $data['section_list'] = $this->SectionModel->SectionList($this->company_id);
        $this->load->view('audit/section/section_list',$data);
    }

    public function section_add()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $id = $this->input->post("section_id"); //update
        $section_name = $this->input->post("section_name"); //update
        if($section_name == '')
        {
            redirect($url);die();
        }

        $insertData = array(
            "section_name"=>$section_name,
            "plant_id"=>0,
            "company_id"=>$this->company_id,
            "user_id"=>$this->user_id
        );

        $id = $id !='' ? $id : null;
        $array_arg_check = array("table"=>"sections","fieldname"=>"section_name","id"=>$section_name,"fieldname2"=>"company_id","id2"=>$this->company_id,"fieldnotequal"=>"section_id","fieldnotid"=>$id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        
        if($already !='')
        {
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($url);die();
        }

        if(isset($id) && $id !='')
        {        
            $insertData['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("sections","section_id",$id,$insertData);
            $this->session->set_flashdata('success', 'Updated Successfully.');
        }
        else
        {
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("sections",$insertData);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }
        redirect($url); 
    }

    public function SectionDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("sections","section_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
}

?>