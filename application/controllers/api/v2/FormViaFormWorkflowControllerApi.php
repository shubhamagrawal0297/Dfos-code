<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormWorkflowControllerApi extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $techfiles = array(); 
    }

    /*
    Created By : Kiran-Designx (09-08-2023)
    Description : Find NC(action-node) workflow conditions , Priority wise like form , question , option , answer
    */
    public function findActionWorkflowApi_post(){
        $user_id = $this->input->post('user_id');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        $fvf_main_field_id = $this->input->post('fvf_main_field_id');
        $fvf_main_field_option_id = $this->input->post('fvf_main_field_option_id');
        $answer = $this->input->post('answer');
        
        if(!$user_id || !$fvf_main_form_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $matchedWorkflow = false;

        //Form-Workflow (1)
        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvfmain_workflow_users")[0] ?? false;
        if($formData->fvfmain_workflow_users):
            $workflow_user_names = $this->User->getUsernamesFromIds($formData->fvfmain_workflow_users);
            $matchedWorkflow = (object)array(
                "workflow_userids"=>$formData->fvfmain_workflow_users,
                "workflow_type"=>1,
                "is_user_dropdown"=>0,
                "workflow_user_names"=>$workflow_user_names,
                "workflow_target_date"=>"",
                "workflow_user_array"=>[],
                "workflow_ncform_id"=>""
            );
        endif;

        //Question-Workflow (2)
        if(!$matchedWorkflow):
            $questionData = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fvf_main_field_id),"fvf_main_field_workflow_is_volunteer,fvf_main_field_workflow_users,fvf_main_field_workflow_targetdate")[0] ?? false;
            if($questionData->fvf_main_field_workflow_users):
                //if($questionData->fvf_main_field_workflow_targetdate !==''): //@mitesh@21082024 - Old code line commented as, if there was null value then it still execute this condition
                if($questionData->fvf_main_field_workflow_targetdate): //@mitesh@21082024 - To check if any valid values found then it goes inside condition
                    $workflow_target_date = date('Y-m-d',strtotime('+ '.$questionData->fvf_main_field_workflow_targetdate." days"));
                endif;
                $workflo_user_array = [];
                if($questionData->fvf_main_field_workflow_is_volunteer==1):
                    $workflo_user_array = $this->User->getUserdataFromIds($questionData->fvf_main_field_workflow_users) ?? [];
                else:
                    $workflow_user_names = $this->User->getUsernamesFromIds($questionData->fvf_main_field_workflow_users);
                endif;

                $matchedWorkflow = (object)array(
                    "workflow_userids"=>$questionData->fvf_main_field_workflow_users,
                    "workflow_type"=>$workflo_user_array ? 3 : 2,
                    "is_user_dropdown"=>$workflo_user_array ? 1 : 0,
                    "workflow_user_names"=>$workflow_user_names ?? "",
                    "workflow_target_date"=>$workflow_target_date ?? "",
                    "workflow_user_array"=>$workflo_user_array,
                    "workflow_ncform_id"=>""
                );
            endif;
        endif;

        //Option-Workflow - (3)
        if(!$matchedWorkflow && $fvf_main_field_option_id):
            $optionData = $this->Sitefunction->fetchData("form_via_form_main_field_options",array("fvf_main_field_option_id"=>$fvf_main_field_option_id),"fvfmain_optionworkflow_users")[0] ?? false;
            if($optionData->fvfmain_optionworkflow_users):
                $workflow_user_names = $this->User->getUsernamesFromIds($optionData->fvfmain_optionworkflow_users);
                $matchedWorkflow = (object)array(
                    "workflow_userids"=>$optionData->fvfmain_optionworkflow_users,
                    "workflow_type"=>4,
                    "is_user_dropdown"=>0,
                    "workflow_user_names"=>$workflow_user_names ?? "",
                    "workflow_target_date"=>"",
                    "workflow_user_array"=>[],
                    "workflow_ncform_id"=>""
                );
            endif;
        endif;

        //Answer-Workflow (4) - New
        if(!$matchedWorkflow && $answer !==''):
            $answerflowData = $this->Sitefunction->fetchData("form_via_form_action_node_conditions",array("question_id"=>$fvf_main_field_id,"left_form_id"=>$fvf_main_form_id,"answer_value"=>$answer),"id,user_ids,target_date_days,is_user_dropdown,nc_form_id")[0] ?? false;
            if($answerflowData->user_ids):
                if($answerflowData->target_date_days !=='' && $answerflowData->target_date_days !==null):
                    $workflow_target_date = date('Y-m-d',strtotime('+ '.$answerflowData->target_date_days." days"));
                endif;
                $workflo_user_array = [];
                if($answerflowData->is_user_dropdown==1):
                    $workflo_user_array = $this->User->getUserdataFromIds($answerflowData->user_ids) ?? [];
                else:
                    $workflow_user_names = $this->User->getUsernamesFromIds($answerflowData->user_ids);
                endif;
                
                $matchedWorkflow = (object)array(
                    "workflow_userids"=>$answerflowData->user_ids,
                    "workflow_type"=>5,
                    "is_user_dropdown"=>$workflo_user_array ? 1 : 0,
                    "workflow_user_names"=>$workflow_user_names ?? "",
                    "workflow_target_date"=>$workflow_target_date ?? "",
                    "workflow_user_array"=>$workflo_user_array,
                    "workflow_ncform_id"=>$answerflowData->nc_form_id
                );
            endif;
        endif;

        //No workflow found
        if(!$matchedWorkflow){
            $status = "error";
            $message = "There is not any workflow.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $matchedWorkflow;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    /*end*/
}
?>