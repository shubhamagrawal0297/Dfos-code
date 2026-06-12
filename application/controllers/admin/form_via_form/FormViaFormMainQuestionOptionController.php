<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class FormViaFormMainQuestionOptionController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('MaterialModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
    }
    
    public function optionQuestionAdd($fvf_main_field_id)
    {
        //@kiran@12082025#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $opt_question_id = $this->input->get("opt_question_id");
        $rel_option_id = $this->input->get("rel_option_id");#@mitesh@02072025#HiddenQuestionDrillDown-To Add Drilldown Question
        if($opt_question_id && $rel_option_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_fields_opt_questions","opt_question_id",$opt_question_id);
            $data['opt_question_id'] = $opt_question_id;
        }
        else if($opt_question_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_fields_opt_questions","opt_question_id",$opt_question_id);
            $data['opt_question_id'] = $opt_question_id;
        }

        if($rel_option_id) //@mitesh@02072025#HiddenQuestionDrillDown
        {
            $ques_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields_opt_questions","opt_question_id",$rel_option_id);
            $options = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_fields_opt_question_options","opt_question_id",$rel_option_id);
            $data['question_name'] = $ques_data->opt_question_name;
        }
        else //@mitesh@02072025#HiddenQuestionDrillDown
        {
            $ques_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$fvf_main_field_id);
            $options = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_field_options","fvf_main_field_id",$fvf_main_field_id);
            $data['question_name'] = $ques_data->fvf_main_field_name;
        }
       
        if($rel_option_id)
        {
            $questionlist = $this->FormViaFormMainModel->getOptionDrilldownQuestionList($rel_option_id);
        }
        else
        {
           $questionlist = $this->FormViaFormMainModel->getOptionQuestionList($fvf_main_field_id);
        }
        $data['fvf_main_field_id'] = $fvf_main_field_id;
        $data['options'] = $options;
        $data['question_list'] = $questionlist;
        $data['fvf_main_form_id'] = $ques_data->fvf_main_form_id;
        $data['fvf_section_id'] = $ques_data->fvf_section_id;
        $data['rel_option_id'] = $rel_option_id;//@mitesh@02072025#HiddenQuestionDrillDown

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){ 
            $this->load->view('form_via_form/question/option/opt_question_list_new',$data);
        } else {
            $this->load->view('form_via_form/question/option/opt_question_list',$data);
        }
    }

    public function optionQuestionStore()
    {
        $this->db->trans_start(); #StartTransaction  @mitesh@11082025#HiddenQuestionDrillDown

        $rel_option_id =  $this->input->post('rel_option_id');// @mitesh@02072025#HiddenQuestionDrillDown
        $rel_opt_question_id =  $this->input->post('rel_opt_question_id');// @mitesh@02072025#HiddenQuestionDrillDown
        $option_id = $this->input->post("option_id");
        $question_id = $this->input->post("fvf_main_field_id");
        $answer_type = $this->input->post("answer_type");
        $opt_question_name = $this->input->post("opt_question_name");
        $remark_label = $this->input->post("remark_label"); //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");
        $past_days = $this->input->post("past_days");
        $future_days = $this->input->post("future_days");
        $ans_option_value = $this->input->post("ans_option_value");
        $ans_option_id = $this->input->post("ans_option_id");
        $answer_option = $this->input->post("answer_option");
        $id = $this->input->post("opt_question_id");
        $url = $_SERVER['HTTP_REFERER'];

        $question_material = $this->input->post("question_material");
        $is_value = $this->input->post("is_value");
        $image_attachment_mandatory = $this->input->post("image_attachment_mandatory");
        $is_value_operation = $this->input->post("is_value_operation");

        $is_option_remark_required = $this->input->post("is_option_remark_required");//@mitesh@24072025#NextLevelHiddenQuestionRemark
        $is_option_remark_mandatory = $this->input->post("is_option_remark_mandatory");//@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory

        if(!$rel_option_id && (!$option_id || !$answer_type || !$opt_question_name)){ // @mitesh@02072025#HiddenQuestionDrillDown -- added !$rel_option_id in if condition
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $answer_option = is_array($answer_option) ? array_values(array_unique(array_filter($answer_option, 'strlen'))) : []; 
        $ans_option_value = is_array($ans_option_value) ? array_values(array_filter($ans_option_value, 'strlen')) : []; //@mitesh@16042025#BugFixing
        
        if($answer_option){
            if(count($answer_option) == 0){
                $this->session->set_flashdata('error', 'Please provide all option name.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        $insert_question = array(
            "question_id"=>$question_id,
            "option_id"=>$option_id?$option_id:null,// @mitesh@02072025#HiddenQuestionDrillDown 
            "rel_opt_question_id"=>$rel_opt_question_id?$rel_opt_question_id:null,// @mitesh@02072025#HiddenQuestionDrillDown 
            "rel_option_id"=>$rel_option_id?$rel_option_id:null,// @mitesh@02072025#HiddenQuestionDrillDown 
            "opt_question_name"=>$opt_question_name,
            "answer_type"=>$answer_type,
            "scoring_min_range"=>!empty($scoring_min_range) ? $scoring_min_range : "",
            "scoring_max_range"=>!empty($scoring_max_range) ? $scoring_max_range : "",
            "scoring_step_range"=>!empty($scoring_step_range) ? $scoring_step_range : "",
            "past_days"=>!empty($past_days) ? (int)$past_days : 0,
            "future_days"=>!empty($future_days) ? (int)$future_days : 0,
            "opt_question_status"=>0,
            "image_attachment_mandatory"=>$image_attachment_mandatory ? 1 : 0,
            "remark_label"=>$remark_label ? $remark_label : "" //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
        );

        if($question_material){
            $question_material_imp = implode(',', $question_material);
            $insert_question['question_material'] = $question_material_imp;
            $insert_question['is_value'] = $is_value ? 1 : NULL;
            $insert_question['is_value_operation'] = $is_value_operation ?? NULL;
        }
        
        if($id){        
            $insert_question['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("form_via_form_main_fields_opt_questions","opt_question_id",$id,$insert_question);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $data_insert_id = $id;
            $url = "admin/formviaform/option/question/add/".$question_id;
            if($rel_opt_question_id) // @mitesh@02072025#HiddenQuestionDrillDown
            {
                $url.="?rel_option_id=$rel_opt_question_id"; // @mitesh@02072025#HiddenQuestionDrillDown
            }

            #ActivityLog-start
            $logData = [
                "action"=>"Dropdown Question Update",
                "table_name"=>"form_via_form_main_fields_opt_questions",
                "table_id"=>$data_insert_id,
                "log_type"=>'dropdown_question_update',
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);

        }else{
            $insert_question['created_at'] = CURRENT_DATETIME;
            //$insert_question['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions",$insert_question);
            $this->session->set_flashdata('success', 'Inserted Successfully.');

            #ActivityLog-start
            $logData = [
                "action"=>"Dropdown Question Insert",
                "table_name"=>"form_via_form_main_fields_opt_questions",
                "table_id"=>$data_insert_id,
                "log_type"=>'dropdown_question_insert',
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
        }

        if($answer_option){
            $ans_opt_question_ids = $this->input->post('ans_opt_question_id'); 
            $ans_opt_question_ids = is_array($ans_opt_question_ids) ? array_values(array_unique(array_filter($ans_opt_question_ids, 'strlen'))) : []; //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
            $affectedRows = $this->Sitefunction->softDeleteData("form_via_form_main_fields_opt_question_options","opt_question_id",$data_insert_id); #@mitesh@14072025#BugDeleteHiddenOptions - Soft deleted the exising options
            
            #ActivityLog-start
            $logData = [
                "action"=>"Dropdown Soft Delete 1",
                "table_name"=>"form_via_form_main_fields_opt_question_options",
                "table_id"=>$data_insert_id,
                "log_type"=>'dropdown_question_option_delete',
                "additional_data"=>'Affected Rows: '.$affectedRows,
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            foreach ($answer_option as $key => $value) {
                $ans_option_value_name = isset($ans_option_value[$key]) ? $ans_option_value[$key] : "";
                
                //@mitesh@13092025#HiddenQuestion-IsOptionRemarkMandatory
                $isOptionRemarkRequired = isset($is_option_remark_required[$key]) ? $is_option_remark_required[$key] : 0;
                $isOptionRemarkMandatory = 0;

                if($isOptionRemarkRequired == 1 && isset($is_option_remark_mandatory[$key]) && $is_option_remark_mandatory[$key] == 1) {
                    $isOptionRemarkMandatory = 1;
                }
                $insert_option = array(
                    "ans_opt_question_name"=>$value,
                    "ans_opt_question_value"=>$ans_option_value_name,
                    "answer_type"=>$answer_type,
                    "opt_question_id"=>$data_insert_id,
                    "is_option_remark_required" => $isOptionRemarkRequired, //@mitesh@24072025#NextLevelHiddenQuestionRemark
                    "is_option_remark_mandatory" => $isOptionRemarkMandatory //@mitesh@13092025#IsOptionRemarkMandatory
                );

                $ans_opt_question_id = $ans_opt_question_ids[$key];
                 
                if($ans_opt_question_id) #@mitesh@14072025#BugDeleteHiddenOptions - id exist then update the record 
                {
                    $insert_option['updated_at'] = CURRENT_DATETIME; //@mitesh@24072025#NextLevelHiddenQuestionRemark
                    $insert_option['deleted_at'] = "0000-00-00 00:00:00";#@mitesh@14072025#BugDeleteHiddenOptions - Revove soft deleted flag if same id record found
                    $this->Sitefunction->updateData("form_via_form_main_fields_opt_question_options","ans_opt_question_id",$ans_opt_question_id,$insert_option);
                }
                else
                {
                    $insert_option['created_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->insertData("form_via_form_main_fields_opt_question_options",$insert_option);
                }                
            }
        }

        //@mitesh@11082025#HiddenQuestionDrillDown
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback(); #Rollback
            $this->session->set_flashdata('error', 'Something went wrong! Please try again');
        } else {
            $this->db->trans_complete(); #Commit
            //$this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        redirect($url);
    }

    // @Nilesh@01062026## - option question date type config update
    public function updateDateOption()
    {
        $opt_question_id = $this->input->post("opt_question_id");
        $past_days = (int)$this->input->post("past_days");
        $future_days = (int)$this->input->post("future_days");

        if (!$opt_question_id || $past_days < 0 || $future_days < 0) {
            echo json_encode(array(
                "status" => false,
                "message" => "Invalid date option data.",
                "csrf_token" => $this->security->get_csrf_hash(),
            ));
            return;
        }

        $question_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields_opt_questions", "opt_question_id", $opt_question_id);
        if (!$question_data || $question_data->answer_type != "Date") {
            echo json_encode(array(
                "status" => false,
                "message" => "Date option is available only for date questions.",
                "csrf_token" => $this->security->get_csrf_hash(),
            ));
            return;
        }

        $update_data = array(
            "past_days" => $past_days,
            "future_days" => $future_days,
            "updated_at" => CURRENT_DATETIME,
        );
        $this->Sitefunction->updateData("form_via_form_main_fields_opt_questions", "opt_question_id", $opt_question_id, $update_data);

        echo json_encode(array(
            "status" => true,
            "message" => "Date option updated successfully.",
            "past_days" => $past_days,
            "future_days" => $future_days,
            "csrf_token" => $this->security->get_csrf_hash(),
        ));
    }
    // end@Nilesh
    public function optionQuestionDelete($opt_question_id){
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("form_via_form_main_fields_opt_questions","opt_question_id",$opt_question_id,$deleteUp);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function deleteDropdownOption()
    {
        $id = $this->input->get("ans_option_id");
        if($id){
            /*
            * Old code to delete option
            $this->Sitefunction->deleteData("form_via_form_main_fields_opt_question_options","ans_opt_question_id",$id);
            */

            // Step 1 - Get the question option id @mitesh@06082025@mitesh@14072025#BugDeleteHiddenOptions
            $nextLevelQuestionQuery = $this->db->query("SELECT q.rel_option_id,q.opt_question_id from form_via_form_main_fields_opt_questions q WHERE q.rel_option_id = $id");
            $nextLevelQuestions = $nextLevelQuestionQuery->result();
            foreach($nextLevelQuestions as $nextLevelQuestion) {
                // Step 2 - Soft delete next level question options
                $affectedRows = $this->Sitefunction->softDeleteData("form_via_form_main_fields_opt_question_options", "opt_question_id", $nextLevelQuestion->opt_question_id);
                #ActivityLog-start
                $logData = [
                    "action"=>"Dropdown Soft Delete 2",
                    "table_name"=>"form_via_form_main_fields_opt_question_options",
                    "table_id"=>$nextLevelQuestion->opt_question_id,
                    "log_type"=>'dropdown_question_option_delete',
                    "additional_data"=>'Affected Rows: '.$affectedRows,
                    "existing_entry"=>null
                ];
                $this->ActivityLogModel->log_activity($logData);
                
                // Step 3 - Soft delete next level questions
                $affectedRows = $this->Sitefunction->softDeleteData("form_via_form_main_fields_opt_questions", "rel_option_id", $nextLevelQuestion->rel_option_id);

                #ActivityLog-start
                $logData = [
                    "action"=>"Soft Delete 3",
                    "table_name"=>"form_via_form_main_fields_opt_questions",
                    "table_id"=>$nextLevelQuestion->rel_option_id,
                    "log_type"=>'dropdown_question_delete',
                    "additional_data"=>'Affected Rows: '.$affectedRows,
                    "existing_entry"=>null
                ];
                $this->ActivityLogModel->log_activity($logData);
            }

            // Step 4 - Soft delete the main question option
            $affectedRows = $this->Sitefunction->softDeleteData("form_via_form_main_fields_opt_question_options","ans_opt_question_id",$id);
            #ActivityLog-start
            $logData = [
                "action"=>"Dropdown Soft Delete 4",
                "table_name"=>"form_via_form_main_fields_opt_question_options",
                "table_id"=>$id,
                "log_type"=>'dropdown_question_option_delete',
                "additional_data"=>'Affected Rows: '.$affectedRows,
                "existing_entry"=>null
            ];
            $this->ActivityLogModel->log_activity($logData);
        }
    }

}
