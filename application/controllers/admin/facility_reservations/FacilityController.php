<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('FacilityModel');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])):
            redirect("login");
        endif;
    }
    
    public function list(){
        $id = $this->input->get('id');
        if($id){
            $data['id'] = $id;
            $edit_data = $this->Sitefunction->fetchData("facilities",array("id"=>$id))[0] ?? "";
            $edit_data->users_ar = $edit_data->users ? explode(',',$edit_data->users) : array();
            $edit_data->approvers_ar = $edit_data->approvers ? explode(',',$edit_data->approvers) : array();
            // #vipin@14Dec2023
            if($edit_data->is_continuous == 1){
                $edit_data->bookingType = 2;
            }
            else if($edit_data->is_recurring_weekly == 1){
                $edit_data->bookingType = 3;
            }
            else
            {
                $edit_data->bookingType = 1;
            }
            //end


            //Coordinator show on edit @kiran
            $edit_data->coordinators_ar = $edit_data->coordinators ? explode(',',$edit_data->coordinators) : array();
            $data['edit_data'] = $edit_data;
        }
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($arg);
        // echo $this->db->last_query();
        // echo '<pre>';print_r($company_user_list);exit;

        $data['users'] = $company_user_list;
        $data['records'] = $this->FacilityModel->getFacilities($arg);
        $this->load->view('facility_reservations/facilities/list',$data);
    }
    
    public function store(){
        
        $name = $this->input->post('name');
        $id = $this->input->post('id');
        $approvers = $this->input->post('approvers');
        $users = $this->input->post('users');
        $is_approver_question = $this->input->post('is_approver_question');
        // commented by #vipin@14Dec2023
        // $is_recurring = $this->input->post('is_recurring');
        // added #vipin@28july2023
        // commented by #vipin@14Dec2023
        // $is_recurring_weekly = $this->input->post('is_recurring_weekly');
        // $is_continuous = $this->input->post('is_continuous');
        $description = $this->input->post('description');
        $is_filter_show = $this->input->post('is_filter_show');
        $is_release_btn = $this->input->post('is_release_btn');
        $is_approval_flow = $this->input->post('is_approval_flow');
        // added #vipin@31july2023
        $is_time_show = $this->input->post('is_time_show');
        $coordinators = $this->input->post('coordinators');
        $is_filter_type = $this->input->post('is_filter_type');
        // #vipin@14Dec2023
        $bookingType = $this->input->post('bookingType');
        if($bookingType == 2){
            $is_continuous = 1;
        }
        else if($bookingType == 3){
            $is_recurring_weekly = 1;
        }
        else
        {
            $is_recurring = 1;
        }
        //end
        if(!$name){
            $this->session->set_flashdata('error', 'Please enter name.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $condt = array("name"=>$name,"module_id"=>$this->module_id);
        if($id):$condt['id !='] = $id;endif;
        $already = $this->Sitefunction->fetchData("facilities",$condt,"id")[0] ?? "";
        if($already):
            $this->session->set_flashdata('error', 'Already Exits.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        $insert_ar = array(
            "name"=>$name,
            "module_id"=>$this->module_id,
            "approvers"=>$approvers ? implode(',',$approvers) : NULL,
            "users"=>$users ? implode(',',$users) : NULL,
            "coordinators"=>$coordinators ? implode(',',$coordinators) : NULL,//Coordinator add @kiran
            "is_approver_question"=>$is_approver_question && $is_approval_flow ? 1 : NULL,
            "description"=>$description ?? NULL,
            "is_recurring"=>$is_recurring ? 1 : 0,
            // added #vipin@28july2023
            "is_recurring_weekly"=>$is_recurring_weekly ? 1 : 0,
            "is_continuous"=>$is_continuous ? 1 : 0,
            "is_filter_show"=>$is_filter_show ? 1 : 0,
            "is_release_btn"=>$is_release_btn ? 1 : 0,
            "is_approval_flow"=>$is_approval_flow ? 1 : 0,
            "is_time_show"=>$is_time_show ? 1 : 0,
            "is_filter_type"=>$is_filter_type ?? 0
        );
        
        if($id){
            $insert_ar['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("facilities","id",$id,$insert_ar);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            redirect('admin/facilities');
        }else{
            $insert_ar['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("facilities",$insert_ar);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    
    public function delete($id){
        if($id){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("facilities","id",$id,$deleteUp);
            $this->Sitefunction->updateData("facility_questions","facility_id",$id,$deleteUp);
            $this->Sitefunction->updateData("facility_reservations","facility_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function get_users(){
        $facility_id = $this->input->get("facility_id");
        $this->data['facilities'] = $this->Sitefunction->getIdWiseData("facilities","id",$facility_id);
        $this->data['facility_id'] = $facility_id;
        $this->data['active_users'] = !empty($this->data['facilities']->email_notification_users) ? explode(",",$this->data['facilities']->email_notification_users) : array();
        $this->data['approvers'] = !empty($this->data['facilities']->approvers) ? explode(",",$this->data['facilities']->approvers) : array();
        $this->data['coordinators'] = !empty($this->data['facilities']->coordinators) ? explode(",",$this->data['facilities']->coordinators) : array();
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $this->data['users'] = $this->User->getUserlistResponsiblity($arg);
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view("facility_reservations/facilities/email_users_modal",$this->data);
    }

    public function updateEmailUsers(){
        $facility_id = $this->input->post("facility_id");
        $email_notification_users = $this->input->post("email_notification_users");
        if(!empty($facility_id) && !empty($email_notification_users)){
            $data_array['email_notification_users'] = implode(",", $email_notification_users);
            $this->Sitefunction->updateData("facilities","id",$facility_id,$data_array);
            $this->session->set_flashdata('success', 'Updated Successfully.');

        }else{
            $this->session->set_flashdata('error', 'Users required.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>