<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//ini_set("display_errors",1);

class UsergroupMomController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    public function list()
    {
        $user_groups = $this->Sitefunction->fetchData("mom_user_groups",array("module_id"=>$this->module_id,"deleted_at"=>null)) ?? array();
        $this->load->view('mom/usergroup/list',["user_groups"=>$user_groups]);
    }

    public function add()
    {
        $id = $this->input->get("id");
        
        if($id){
            $editdata = $this->Sitefunction->fetchData("mom_user_groups",array("id"=>$id))[0] ?? "";
            $editdata->group_users = $editdata->group_users ? explode(',',$editdata->group_users) : array();
        }

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $users = $this->User->getUserlistResponsiblity($userArg);
        $this->load->view('mom/usergroup/add',["users"=>$users,"editdata"=>$editdata ?? '']);
    }

    public function store()
    {
        $name = $this->input->post('name');
        $group_users = $this->input->post('group_users');
        $group_guide = $this->input->post('group_guide');
        $group_leader = $this->input->post('group_leader');
        $id = $this->input->post('id');

        if(!$name || !$group_users){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $already_check = array("module_id"=>$this->module_id,"name"=>$name,"deleted_at"=>NULL);
        if($id){ $already_check['id !='] = $id; }
        $is_already = $this->Sitefunction->fetchData("mom_user_groups",$already_check,"id");
        if($is_already){
            $this->session->set_flashdata('error', 'Group already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "module_id"=>$this->module_id,
            "name"=>$name,
            "group_users"=>$group_users ? implode(',',$group_users) : null,
            "group_leader"=>$group_leader,
            "group_guide"=>$group_guide,
        );

        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("mom_user_groups","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("mom_user_groups",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'User group created.');
        redirect('admin/mom/user-groups');
    }

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("mom_user_groups","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
}