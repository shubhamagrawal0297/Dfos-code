<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class ProjectMomController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('ImageUpload');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    public function list()
    {
        $projects = $this->Sitefunction->fetchData("mom_projects",array("module_id"=>$this->module_id,"deleted_at"=>null)) ?? array();
        $this->load->view('mom/projects/list',["projects"=>$projects]);
    }

    public function add()
    {
        $id = $this->input->get("id");
        
        if($id){
            $editdata = $this->Sitefunction->fetchData("mom_projects",array("id"=>$id))[0] ?? "";
            $editdata->group_users = $editdata->group_users ? explode(',',$editdata->group_users) : array();
        }

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $users = $this->User->getUserlistResponsiblity($userArg);

        $this->load->view('mom/projects/add',["users"=>$users,"editdata"=>$editdata ?? '']);
    }

    public function store()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');
        $project_owner_id = $this->input->post('project_owner_id');
        $project_document = $this->input->post('project_document');
        $id = $this->input->post('id');

        if(!$name || !$project_owner_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $already_check = array("module_id"=>$module_id,"name"=>$name,"deleted_at"=>NULL);
        if($id){ $already_check['id !='] = $id; }
        $is_already = $this->Sitefunction->fetchData("mom_projects",$already_check,"id");
        if($is_already){
            $this->session->set_flashdata('error', 'Project already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $insert = array(
            "module_id"=>$this->module_id,
            "name"=>$name,
            "project_owner_id"=>$project_owner_id,
            "description"=>$description,
        );

        if(isset($_FILES['project_document']) && $_FILES['project_document']['name']){
            //vipin@19june2023
            $ext = pathinfo($_FILES['project_document']['name'], PATHINFO_EXTENSION);
            if($ext == 'pdf'){
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."mom/project_documents/";
                $insert['project_document'] = $this->ImageUpload->file_upload($upload_path,'project_document');
            } 
        }
        
        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("mom_projects","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("mom_projects",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Alarm created.');
        redirect('admin/mom/projects');
    }

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("mom_projects","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
}