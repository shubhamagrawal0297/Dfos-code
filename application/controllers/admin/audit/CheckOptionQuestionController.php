<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class CheckOptionQuestionController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model('CheckOptionQuesModel');
        $this->load->model('QuestionModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
    }

    public function optionQuestionAdd($question_id)
    {
        $opt_question_id = $this->input->get("opt_question_id");
        if($opt_question_id){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("quest_opt_questions","opt_question_id",$opt_question_id);
            $data['opt_question_id'] = $opt_question_id;
        }
        $ques_data = $this->Sitefunction->getIdWiseData("questions","question_id",$question_id);
        $options = $this->QuestionModel->getQuestionAnswerOptionApi($question_id,$ques_data->answer_type);
        $questionlist = $this->CheckOptionQuesModel->getOptionQuestionList($question_id);

        $data['question_id'] = $question_id;
        $data['options'] = $options;
        $data['question_name'] = $ques_data->question_name;
        $data['question_list'] = $questionlist;
        $data['checksheet_id'] = $ques_data->checksheet_id;
        $this->load->view('audit/question/option_questions/opt_question_list',$data);
    }

    public function optionQuestionStore()
    {
        $option_id = $this->input->post("option_id");
        $question_id = $this->input->post("question_id");
        $answer_type = $this->input->post("answer_type");
        $opt_question_name = $this->input->post("opt_question_name");
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");
        $ans_option_value = $this->input->post("ans_option_value");
        $ans_option_id = $this->input->post("ans_option_id");
        $answer_option = $this->input->post("answer_option");
        $id = $this->input->post("opt_question_id");

        if(!$option_id || !$answer_type || !$opt_question_name){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $answer_option = array_values(array_unique(array_filter(is_array($answer_option)?$answer_option:[],'strlen')));
        if(count($answer_option) == 0){
            $this->session->set_flashdata('error', 'Please provide all option name.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg_check = array("table"=>"quest_opt_questions","fieldname"=>"opt_question_name","id"=>$opt_question_name,"fieldname2"=>"option_id","id2"=>$option_id,"fieldnotequal"=>"opt_question_id","fieldnotid"=>$id ? $id : null);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if($already){
            $this->session->set_flashdata('error', 'Name is already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $insert_question = array(
            "question_id"=>$question_id,
            "option_id"=>$option_id,
            "opt_question_name"=>$opt_question_name,
            "answer_type"=>$answer_type,
            "scoring_min_range"=>$scoring_min_range,
            "scoring_max_range"=>$scoring_max_range,
            "scoring_step_range"=>$scoring_step_range,
            "opt_question_status"=>0,
        );

        if($id){        
            $insertData['updated_at'] = CURRENT_DATETIME; 
            $data_insert_id = $this->Sitefunction->updateData("quest_opt_questions","opt_question_id",$id,$insert_question);
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $data_insert_id = $id;
        }else{
            $insertData['created_at'] = CURRENT_DATETIME;
            $data_insert_id = $this->Sitefunction->insertData("quest_opt_questions",$insert_question);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        if($answer_option){
            $deleteoption = $this->Sitefunction->deleteData("quest_opt_question_answer_options","opt_question_id",$data_insert_id);
            $ans_option_value = array_values(array_unique(array_filter(is_array($ans_option_value)?$ans_option_value:[],'strlen')));
            foreach ($answer_option as $key => $value) {
                $ans_option_value_name = isset($ans_option_value[$key]) ? $ans_option_value[$key] : "";
                $insert_option = array(
                    "ans_opt_question_name"=>$value,
                    "ans_opt_question_value"=>$ans_option_value_name,
                    "answer_type"=>$answer_type,
                    "opt_question_id"=>$data_insert_id
                );
                $inserted_option = $this->Sitefunction->insertData("quest_opt_question_answer_options",$insert_option);
            }
        }

        if($id){
            redirect("admin/checksheet/option/question/add/".$question_id);die();
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function optionQuestionDelete($opt_question_id){
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("quest_opt_questions","opt_question_id",$opt_question_id,$deleteUp);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
}

?>