<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class AlarmController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('TTAT_alarm_model');
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }
    
    public function add($truck_id)
    {
        $id = $this->input->get("id");
        
        if($id){
            $editdata = $this->Sitefunction->fetchData("ttat_alarms",array("id"=>$id))[0] ?? "";
            $editdata->notify_users = $editdata->notify_users ? explode(',',$editdata->notify_users) : array();
        }

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $alarm_types = $this->TTAT_alarm_model->alarmTypesList();
        $notifyuserslist = $this->User->getUserlistResponsiblity($userArg);
        $list = $this->Sitefunction->fetchData("ttat_alarms",array("truck_id"=>$truck_id,"deleted_at"=>NULL));

        $this->load->view('ttat/alarms/add',["alarm_types"=>$alarm_types,"truck_id"=>$truck_id,"notifyuserslist"=>$notifyuserslist,"list"=>$list,"editdata"=>$editdata ?? ""]);
    }

    public function store()
    {
        $id = $this->input->post("id");
        $truck_id = $this->input->post("truck_id");
        $name = $this->input->post("name");
        $hours = $this->input->post("hours");
        $alarm_type = $this->input->post("alarm_type");
        $notify_users = $this->input->post("notify_users");
        
        if(!$notify_users || !$name || !$alarm_type){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $already_check = array("truck_id"=>$truck_id,"alarm_type"=>$alarm_type,"hours"=>$hours,"deleted_at"=>NULL);
        if($id){ $already_check['id !='] = $id; }
        $is_already = $this->Sitefunction->fetchData("ttat_alarms",$already_check,"id");
        if($is_already){
            $this->session->set_flashdata('error', 'Alarm already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert = array(
            "name"=>$name,
            "truck_id"=>$truck_id,
            "hours"=>$hours,
            "alarm_type"=>$alarm_type,
            "notify_users"=>$notify_users ? implode(',',$notify_users) : NULL,
        );

        if($id){
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->updateData("ttat_alarms","id",$id,$insert);
        }else{
            $insert['created_at'] = CURRENT_DATETIME;
            $insert['updated_at'] = CURRENT_DATETIME;
            $is_inserted = $this->Sitefunction->insertData("ttat_alarms",$insert);
        }

        if(!$is_inserted){
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->session->set_flashdata('success', 'Alarm created.');
        redirect('admin/ttat/alarms/'.$truck_id);

    }

    public function delete($id)
    {
        if(!$id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->Sitefunction->updateData("ttat_alarms","id",$id,array("deleted_at"=>CURRENT_DATETIME));

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

}