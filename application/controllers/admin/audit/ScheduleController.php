<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ScheduleController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('ScheduleModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->module_type = $this->session->userdata("is_user_logged_in")['module_type'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->login_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata('is_user_logged_in')['USER_ROLE'];
    }

    public function schedule_list_old()
    {
        $schedule_unique_id = $this->input->get("schedule_unique_id");
        if($schedule_unique_id !=''){
            $data['schedule_unique_id'] = $schedule_unique_id;
            $data['edit_data'] = $this->ScheduleModel->getScheduleUniqueIdWiseRow($schedule_unique_id);
            $data['edit_data']->user_id = $this->ScheduleModel->getScheduleSelectedUser($data['edit_data']->schedule_unique_id);
        }
        $data['checksheet_list'] = $this->ChecksheetModel->checksheetListDropdown();
        $data['schedule_list'] = $this->ScheduleModel->ScheduleList($this->company_id);

        if($this->user_role == 5) {
            $department_data = $this->Sitefunction->getIdWiseDataAllData("departments","plant_id",$this->plant_id);
            $data['department_list'] = $department_data !='' ? $department_data : array();
        }
        $this->load->view('audit/schedule/schedule_list',$data);
    }

    public function schedule_add_old()
    {
        $url = $_SERVER['HTTP_REFERER'];
        $id= $this->input->post("schedule_unique_id"); //update

        if(isset($_POST['checksheet_id']) && $_POST['schedule_date'] !='' && !empty($_POST['user_id']) && isset($_POST['location_id']) && $_POST['location_id'] !='')
        {
            if($id == ''){

                $schedule_already = $this->ScheduleModel->checkAlreadyScheduledChecksheet($_POST['checksheet_id'],$_POST['schedule_date'],$_POST['user_id'],$_POST['location_id']);
                if($schedule_already !=''){
                    $this->session->set_flashdata('error', 'This checksheet already scheduled for this users.');
                    redirect($_SERVER['HTTP_REFERER']);die();
                }
            }

            $unselected_user = (isset($_POST['unselected_user']) && $_POST['unselected_user'] !='' && is_string($_POST['unselected_user'])) ? array_values(array_filter(explode(',', $_POST['unselected_user']))) : [];
            if($unselected_user !=''){
                $delete_user_entry = array_diff($unselected_user,$_POST['user_id']);
                if($delete_user_entry !=''){
                    $this->ScheduleModel->deleteUserFromSchedule($id,$unselected_user);
                }
            }

            foreach ($_POST['user_id'] as $key => $value) {
                $date = date("Y-m-d",strtotime($_POST['schedule_date']));
                $schedule_unique_id = strtotime(CURRENT_DATETIME);
                if($id !=''){
                    $schedule_unique_id = $id;
                }

                $insert_dl = array("scheduled_by_id"=>$this->login_id,"user_id"=>$value,"module_id"=>$this->module_id,"module_type"=>$this->module_type,"frequency"=>$_POST['frequency'],"schedule_date"=>$date,"schedule_unique_id"=>$schedule_unique_id,"checksheet_id"=>$_POST['checksheet_id'],'schedule_type'=>$_POST['schedule_type'],"location_id"=>$_POST['location_id']);

                $insert_dl['schedule_repeat'] = $_POST['schedule_repeat'];
                if($_POST['schedule_repeat'] == 1){
                    $insert_dl['schedule_end_date'] = ($_POST['schedule_end_date']) ? date('Y-m-d', strtotime($_POST['schedule_end_date'])) : '';

                    if($_POST['frequency'] == 'Custom'){
                        $insert_dl['frequency_days'] = $_POST['frequency_days'];
                    }
                }

                if($_POST['schedule_repeat'] == 0){
                    $insert_dl['frequency'] = 'Daily';
                }

                $already_data = $this->ScheduleModel->checkAlreadyEntryScheduleUser($schedule_unique_id,$value);

                if($already_data !=''){
                    $insert_dl['updated_at'] = CURRENT_DATETIME;
                    $insert_dl['deleted_at'] = '0000-00-00 00:00:00';
                    $la_inserted = $this->Sitefunction->updateData("schedules","schedule_id",$already_data->schedule_id,$insert_dl);
                }else{
                    $insert_dl['updated_at'] = CURRENT_DATETIME;
                    $insert_dl['created_at'] = CURRENT_DATETIME;
                    $insert_dl['deleted_at'] = '0000-00-00 00:00:00';
                    $la_inserted = $this->Sitefunction->insertData("schedules",$insert_dl);

                    /* Send Notification*/
                    $pass_arg = array("user_id"=>$value,"schedule_date"=>$date,"schedule_type"=>$_POST['schedule_type'],"checksheet_id"=>$_POST['checksheet_id']);
                    $this->NotificationModel->sendAuditScheduleNotification($pass_arg);
                    $this->EmailModel->sendAuditScheduleEmail($pass_arg);
                    /* end */
                }
            }

            $this->session->set_flashdata('success', 'Inserted Successfully.');
            if($id !=''){
                $this->session->set_flashdata('success', 'Updated Successfully.');
                redirect("admin/schedule/list");die();
            }
            redirect($url);die();
        }
        redirect($url);
    }

    public function scheduleDelete($id)
    {
        if($id !=''){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("schedules","schedule_unique_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function checksheetListFromLocation()
    {   
        $location_id = $this->input->get("location_id");// ex . 1
        
        if($location_id !=''){
            $res = $this->db->query("SELECT * FROM checksheets WHERE checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE location_id = '".$location_id."') AND deleted_at = '0000-00-00 00:00:00' AND module_id = '".$this->module_id."'");
            if($res->num_rows() == 0){
                $checksheet_list = $res->result();
                echo json_encode($checksheet_list);
            }else{
                echo json_encode(array());
            }
        }else{
            echo "";
        }
    }

    /* New changes kiran - 08122020*/
    public function schedule_list()
    {
        $schedule_unique_id = $this->input->get("schedule_unique_id");
        $checksheet_id_flow = $this->input->get("checksheet_id_flow");
        if($schedule_unique_id !=''){
            $data['schedule_unique_id'] = $schedule_unique_id;
            $data['edit_data'] = $this->ScheduleModel->getScheduleUniqueIdWiseRow($schedule_unique_id);
            $data['edit_data']->user_id = $this->ScheduleModel->getScheduleSelectedUser($data['edit_data']->schedule_unique_id);
        }
        $data['checksheet_list'] = $this->ChecksheetModel->checksheetListDropdown();
        $array_arg = array("company_id"=>$this->company_id,"checksheet_id"=>$checksheet_id_flow,"module_id"=>$this->module_id);
        $data['schedule_list'] = $this->ScheduleModel->ScheduleList($array_arg);
        $data['checksheet_id_flow'] = $checksheet_id_flow;
        $this->load->view('audit/schedule/schedule_list',$data);
    }
    
    public function schedule_add()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $user_id = $this->input->post("user_id");
        $schedule_type = $this->input->post("schedule_type");
        $frequency = $this->input->post("frequency");
        $schedule_date = $this->input->post("schedule_date");
        $schedule_end_date = $this->input->post("schedule_end_date");
        $frequency_days = $this->input->post("frequency_days");
        $schedule_repeat = $this->input->post("schedule_repeat");
        $is_filled = $this->input->post("is_filled");
        $unselected_user = $this->input->post("unselected_user");
        $id= $this->input->post("schedule_unique_id");
        $user_id = array_filter(is_array($user_id)?$user_id:[]);
        if(!$checksheet_id || !$schedule_date || !$user_id || !$schedule_type){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $id = $id !='' ? $id : null;
        $array_already = array("users"=>$user_id,"checksheet_id"=>$checksheet_id,"id"=>$id);
        $schedule_already = $this->ScheduleModel->checkAlreadyScheduledChecksheet($array_already);
        if($schedule_already){
            $this->session->set_flashdata('error', 'This checksheet already scheduled for this users.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $unselected_user = $unselected_user && is_string($unselected_user) ? array_values(array_filter(explode(',', $unselected_user))) : [];
        if($unselected_user){
            $delete_user_entry = array_diff($unselected_user,$user_id);
            if($delete_user_entry){
                $this->ScheduleModel->deleteUserFromSchedule($id,$unselected_user);
            }
        }

        foreach ($user_id as $key => $value) {
            $date = date("Y-m-d",strtotime($schedule_date));
            $schedule_unique_id = strtotime(CURRENT_DATETIME);
            if($id){
                $schedule_unique_id = $id;
            }

            $insert_dl = array(
                "scheduled_by_id"=>$this->login_id,
                "user_id"=>$value,
                "module_id"=>$this->module_id,
                "module_type"=>$this->module_type,
                "frequency"=>$frequency,
                "schedule_date"=>$date,
                "schedule_unique_id"=>$schedule_unique_id,
                "checksheet_id"=>$checksheet_id,
                "schedule_type"=>$schedule_type,
                "location_id"=>0,
                "schedule_repeat"=>$schedule_repeat,
            );

            if($schedule_repeat == 1){
                $insert_dl['schedule_end_date'] = ($schedule_end_date) ? date('Y-m-d', strtotime($schedule_end_date)) : '';
                if($frequency == 'Custom'){
                    $insert_dl['frequency_days'] = $frequency_days;
                }
            }
            if($schedule_repeat == 0){
                $insert_dl['frequency'] = 'Daily';
            }

            $already_data = $this->ScheduleModel->checkAlreadyEntryScheduleUser($schedule_unique_id,$value);

            if($already_data !=''){
                $insert_dl['updated_at'] = CURRENT_DATETIME;
                $insert_dl['deleted_at'] = '0000-00-00 00:00:00';
                $la_inserted = $this->Sitefunction->updateData("schedules","schedule_id",$already_data->schedule_id,$insert_dl);
            }else{
                $insert_dl['updated_at'] = CURRENT_DATETIME;
                $insert_dl['created_at'] = CURRENT_DATETIME;
                $insert_dl['deleted_at'] = '0000-00-00 00:00:00';
                $la_inserted = $this->Sitefunction->insertData("schedules",$insert_dl);
                /* Send Notification*/
                $pass_arg = array("user_id"=>$value,"schedule_date"=>$date,"schedule_type"=>$schedule_type,"checksheet_id"=>$checksheet_id,"module_id"=>$this->module_id);
                $this->NotificationModel->sendAuditScheduleNotification($pass_arg);
                $this->EmailModel->sendAuditScheduleEmail($pass_arg);
                /* end */
            }
        }

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        if($id){
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect("admin/schedule/list?checksheet_id_flow=".$checksheet_id);die();
        }
        redirect($_SERVER['HTTP_REFERER']); 
    }

    public function getUserListChecksheetWise(){
        $checksheet_id = $this->input->get("checksheet_id");
        $data = array();
        if($checksheet_id && $this->company_id){
            $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $data = $this->ScheduleModel->getUserListChecksheetWiseModel($checksheet_data); 
        }
        echo json_encode($data);
    }
}

?>