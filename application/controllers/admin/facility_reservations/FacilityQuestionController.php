<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityQuestionController extends CI_Controller {
    
    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->load->model('FacilityModel');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }

    public function questions($facility_id){
        $id = $this->input->get('id');

        //Redirect back if facility not found : @kiran
        $facility_data = $this->Sitefunction->fetchData("facilities",array("id"=>$facility_id),"name,coordinators,approvers")[0] ?? "";
        if(!$facility_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        if($id){
            $data['id'] = $id;
            $edit_data = $this->Sitefunction->fetchData("facility_questions",array("id"=>$id))[0] ?? "";
            $edit_data->options = $this->Sitefunction->fetchData("facility_question_options",array("question_id"=>$id,"deleted_at"=>NULL)) ?? array();
            if(!empty($edit_data) && !empty($edit_data->option_users)){
                $data['optionUsers'] = explode(",", $edit_data->option_users);
            }
            $data['edit_data'] = $edit_data;
        }

        //Coordinators list show : @kiran
        $coordinators = array();
        if($facility_data->coordinators):
            $coordinators = $this->User->getUserdataFromIds($facility_data->coordinators);
        endif;

        //approvers list show : #vipin@19Apr2023
        $approvers = array();
        if($facility_data->approvers):
            $approvers = $this->User->getUserdataFromIds($facility_data->approvers);
        endif;

        $data['records'] = $this->FacilityModel->getFacilityQuestions(array("facility_id"=>$facility_id));
        $data['facility_id'] = $facility_id;
        $data['facility_data'] = $facility_data;
        $data['coordinators'] = $coordinators;//Pass coordinator @kiran
        $data['approvers'] = $approvers;//Pass coordinator @kiran
        // $data['users'] = $this->User->get_users_module_wise($this->module_id);
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($arg);
        // echo "<pre>";print_r($data['records']);exit();

        $this->load->view("facility_reservations/questions/add",$data);
    }

    public function questionStore(){
        $name = $this->input->post('name');
        $id = $this->input->post('id');
        $facility_id = $this->input->post('facility_id');
        $question_type = $this->input->post('question_type');
        $options = $this->input->post('options');
        $is_calendar = $this->input->post('is_calendar');
        $is_calendar = $this->input->post('is_calendar');
        $is_room_question = $this->input->post('is_room_question');
        $coordinator_id = $this->input->post('coordinator_id');//Post request coordinator_id array : @kiran
        $approver_id = $this->input->post('approver_id');//Post request approver_id array : #vipin@19Apr2023
        $option_users = $this->input->post("option_users"); // users question option

        if(!$name || !$question_type || !$facility_id){
            $this->session->set_flashdata('error', 'Please enter name.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $condt = array("name"=>$name,"facility_id"=>$facility_id);
        $condt = array("name"=>$name,"facility_id"=>$facility_id,"deleted_at"=>NULL);
        if($id):$condt['id !='] = $id;endif;
        $already = $this->Sitefunction->fetchData("facility_questions",$condt,"id")[0] ?? "";
        if($already):
            $this->session->set_flashdata('error', 'Already Exits.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;
        
        $insert_ar = array(
            "name"=>$name,
            "facility_id"=>$facility_id,
            "question_type"=>$question_type,
            "is_calendar"=>$is_calendar ?? 0,
            "is_room_question"=>$is_room_question ?? 0
        );
        if($question_type == 'User' && !empty($option_users)){
            $insert_ar['option_users'] = implode(",", $option_users);
        }
        if($id){
            $insert_ar['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("facility_questions","id",$id,$insert_ar);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = 'admin/facilities/questions/'.$facility_id;
        }else{
            $insert_ar['created_at'] = CURRENT_DATETIME;
            $id = $this->Sitefunction->insertData("facility_questions",$insert_ar);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            $url = $_SERVER['HTTP_REFERER'];
        }
        
        $options = array_filter(is_array($options)?$options:[]);
        // echo '<pre>';print_r($options); echo '</pre>';exit;
        foreach($options as $key => $value):
            $approver_ids = [];
            // #maulik-15Feb2024 multiple approvers id
            // Check if $approver_id[$key] is an array (multiple selections)
            if(is_array($approver_id[$key])) {
                // Implode the array values with comma separator
                $approver_ids = implode(",", $approver_id[$key]);
            } else {
                // $approver_ids[] = $approver_id ?? 0;
                // $approver_ids = implode(",", $approver_ids);
                $approver_ids = $approver_id[$key] ?? 0;
            }
            $insert_ar = array(
                "question_id"=>$id,
                "name"=>$value,
                "coordinator_id"=>$coordinator_id[$key] ?? 0, //Store coordinator in options table @kiran
                // "approver_id"=>$approver_id[$key] ?? 0 //Store approver in options table #vipin@19Apr2023
                "approver_id"=>$approver_ids //Store approver in options table #vipin@19Apr2023 // store multiple approvers id comma seperated #maulik-15Feb2024
            );
            if (strpos($key, 'id') !== false):
                $key = str_replace('id','',$key);
                $insert_ar['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData("facility_question_options","id",$key,$insert_ar);
                continue;
            endif;
            $insert_ar['created_at'] = CURRENT_DATETIME;
            $this->Sitefunction->insertData("facility_question_options",$insert_ar);
        endforeach;

        redirect($url);
    }
    // public function questionStore(){
    //     $name = $this->input->post('name');
    //     $id = $this->input->post('id');
    //     $facility_id = $this->input->post('facility_id');
    //     $question_type = $this->input->post('question_type');
    //     $options = $this->input->post('options');
    //     $is_calendar = $this->input->post('is_calendar');
    //     $is_calendar = $this->input->post('is_calendar');
    //     $is_room_question = $this->input->post('is_room_question');
    //     $coordinator_id = $this->input->post('coordinator_id');//Post request coordinator_id array : @kiran
    //     $approver_id = $this->input->post('approver_id');//Post request approver_id array : #vipin@19Apr2023
    //     $option_users = $this->input->post("option_users"); // users question option
        
    //     if(!$name || !$question_type || !$facility_id){
    //         $this->session->set_flashdata('error', 'Please enter name.');
    //         redirect($_SERVER['HTTP_REFERER']);
    //     }
        
    //     $condt = array("name"=>$name,"facility_id"=>$facility_id);
    //     $condt = array("name"=>$name,"facility_id"=>$facility_id,"deleted_at"=>NULL);
    //     if($id):$condt['id !='] = $id;endif;
    //     $already = $this->Sitefunction->fetchData("facility_questions",$condt,"id")[0] ?? "";
    //     if($already):
    //         $this->session->set_flashdata('error', 'Already Exits.');
    //         redirect($_SERVER['HTTP_REFERER']);
    //     endif;

    //     $insert_ar = array(
    //         "name"=>$name,
    //         "facility_id"=>$facility_id,
    //         "question_type"=>$question_type,
    //         "is_calendar"=>$is_calendar ?? 0,
    //         "is_room_question"=>$is_room_question ?? 0
    //     );
    //     if($question_type == 'User' && !empty($option_users)){
    //         $insert_ar['option_users'] = implode(",", $option_users);
    //     }
    //     if($id){
    //         $insert_ar['updated_at'] = CURRENT_DATETIME;
    //         $this->Sitefunction->updateData("facility_questions","id",$id,$insert_ar);
    //         $this->session->set_flashdata('success', 'Updated Successfully.');
    //         $url = 'admin/facilities/questions/'.$facility_id;
    //     }else{
    //         $insert_ar['created_at'] = CURRENT_DATETIME;
    //         $id = $this->Sitefunction->insertData("facility_questions",$insert_ar);
    //         $this->session->set_flashdata('success', 'Inserted Successfully.');
    //         $url = $_SERVER['HTTP_REFERER'];
    //     }
        
    //     $options = array_filter(is_array($options)?$options:[]);
    //     foreach($options as $key => $value):
    //         // #maulik-15Feb2024 multiple approvers id
    //         // Check if $approver_id[$key] is an array (multiple selections)
    //         if(is_array($approver_id[$key])) {
    //             // Implode the array values with comma separator
    //             $approver_ids = implode(",", $approver_id[$key]);
    //         } else {
    //             // Use single value directly
    //             $approver_ids = $approver_id[$key] ?? 0;
    //         }
    //         $insert_ar = array(
    //             "question_id"=>$id,
    //             "name"=>$value,
    //             "coordinator_id"=>$coordinator_id[$key] ?? 0, //Store coordinator in options table @kiran
    //             // "approver_id"=>$approver_id[$key] ?? 0 //Store approver in options table #vipin@19Apr2023
    //             "approver_id"=>$approver_ids //Store approver in options table #vipin@19Apr2023 // store multiple approvers id comma seperated #maulik-15Feb2024
    //         );
    //         // echo '<pre>';print_r($insert_ar); echo '</pre>';exit;
    //         if (strpos($key, 'id') !== false):
    //             $key = str_replace('id','',$key);
    //             $insert_ar['updated_at'] = CURRENT_DATETIME;
    //             $this->Sitefunction->updateData("facility_question_options","id",$key,$insert_ar);
    //             continue;
    //         endif;
    //         $insert_ar['created_at'] = CURRENT_DATETIME;
    //         $this->Sitefunction->insertData("facility_question_options",$insert_ar);
    //     endforeach;

    //     redirect($url);
    // }

    public function questionDelete($id){
        if($id){
            $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("facility_questions","id",$id,$deleteUp);
            $this->Sitefunction->updateData("facility_question_options","question_id",$id,$deleteUp);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function deleteDropdownOption(){
        $option_id = $this->input->post('option_id');
        if($option_id){
            $this->Sitefunction->deleteData("facility_question_options","id",$option_id);
        }
    }
        
}

?>