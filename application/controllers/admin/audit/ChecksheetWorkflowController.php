<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ChecksheetWorkflowController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ChecksheetWorkflowModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
    }
    
    public function checksheetworkflowadd()
    {
        $checksheet_id = $this->input->get('checksheet_id');
        $data = array();

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"is_question"=>1);
        $checksheet_list = $this->ChecksheetWorkflowModel->checksheetListWorkflowDropdown($array_arg);
        if(empty($checksheet_id)){
            $checksheet_id = $checksheet_list ? $checksheet_list[0]->checksheet_id : 0;
        }
        $data['questionlist'] = $this->ChecksheetWorkflowModel->questionlist($checksheet_id);
        $data['checksheet_id'] = $checksheet_id;
        $data['checksheet_list'] = $checksheet_list;
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['userlist'] = $this->User->getUserlistResponsiblity($array_arg);

        $this->load->view('audit/checksheet_workflow/workflow_add',$data);
    }

    public function getWorkflowQuestionsFilter()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        if($checksheet_id)
        {
            $data['questionlist'] = $this->ChecksheetWorkflowModel->questionlist($checksheet_id);
            $data['userlist'] = $this->ChecksheetWorkflowModel->userlist();
            $this->load->view('audit/checksheet_workflow/workflow_add_filter',$data);
        }
    }

    public function checksheetworkflowInsert()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $cw_targetdate = $this->input->post("cw_targetdate");
        $user_id = $this->input->post("user_id");
        $question_id = $this->input->post("question_id");
        $cw_is_volunteer = $this->input->post("cw_is_volunteer");
        
        if(!$user_id || !$checksheet_id || !$cw_targetdate){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($question_id as $key_question => $value_q) {
            $question_id = $value_q;
            $this->Sitefunction->deleteData("checksheet_workflows","question_id",$question_id);
            if(isset($user_id[$value_q]) && $user_id[$value_q])
            {
                $value_question = $user_id[$value_q];
                $array_arg = array("question_id"=>$question_id);
                $already_assigned = $this->ChecksheetWorkflowModel->checkAlreadyAssigned($array_arg);
                $cw_unique_id = strtotime(CURRENT_DATETIME).$question_id;
                if($already_assigned){
                    $cw_unique_id = $already_assigned->cw_unique_id;
                }
                
                $this->Sitefunction->deleteData("checksheet_workflows","question_id",$question_id);
                foreach ($value_question as $keyU => $value_u) {
                    $cw_targetdate_date = $cw_targetdate[$value_q][0];
                    $is_volunteer = $cw_is_volunteer[$value_q][0];
                    $array_insert = array(
                        "cw_unique_id"=>$cw_unique_id,
                        "checksheet_id"=>$checksheet_id,
                        "user_id"=>$value_u,
                        "question_id"=>$question_id,
                        "cw_targetdate"=>$cw_targetdate_date,
                        "cw_is_volunteer"=>$is_volunteer ? 1 : 0,
                        "cw_status"=>1
                    );
                    $array_insert['created_at'] = CURRENT_DATETIME;
                    $data_insert_id = $this->Sitefunction->insertData("checksheet_workflows",$array_insert);
                }
            }
        }
        $this->session->set_flashdata('success', 'Workflow created successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function workflow_checksheet_add()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        $data = array();

        if($checksheet_id){
            $edit_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $edit_data->checksheet_workflow_users = $edit_data->checksheet_workflow_users ? explode(',', $edit_data->checksheet_workflow_users) : array();
            $data['edit_data'] = $edit_data;
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $checksheet_list = $this->ChecksheetWorkflowModel->checksheetListWorkflowDropdown($array_arg);
        $data['checksheet_list'] = $checksheet_list;
        $data['userlist'] = $this->ChecksheetWorkflowModel->userlist();
        $data['checksheet_workflows'] = $this->ChecksheetWorkflowModel->checksheetLevelWorkflowList($this->company_id);

        $this->load->view('audit/checksheet_workflow/workflow_checksheet_add',$data);
    }

    public function workflow_checksheet_store()
    {
        $checksheet_id = $this->input->post("checksheet_id");
        $user_id = $this->input->post("user_id");

        if(!$user_id || !$checksheet_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $user_id = implode(',', $user_id);
        $update_check = array(
            "is_checksheet_flow"=>1,
            "checksheet_workflow_users"=>$user_id
        );

        $check_update = $this->Sitefunction->updateData("checksheets","checksheet_id",$checksheet_id,$update_check);
        if(!$check_update){
            $this->session->set_flashdata('error', 'Something went wrong');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        $this->session->set_flashdata('success', 'Workflow created successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function checksheetWorkflowStatus()
    {
        $status = $this->input->post("status");
        $id = $this->input->post("id");
        $status = $status == 'true' ? 1 : 0;
        if($id){
            $statusData = array("is_checksheet_flow"=>$status);
            $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$statusData);
        }
    }

    public function workflowChecksheetDelete($id){
        $array_update = array("checksheet_workflow_users"=>"");
        $updated = $this->Sitefunction->updateData("checksheets","checksheet_id",$id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function workflowTab(){
        $checksheet_id = $this->input->get("checksheet_id");
        $selected_tab = $this->input->get("selected_tab");
        
        $data = array();
        if($checksheet_id){
            $edit_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
            $edit_data->checksheet_workflow_users = $edit_data->checksheet_workflow_users ? explode(',', $edit_data->checksheet_workflow_users) : array();
            $data['edit_data'] = $edit_data;
        }
        $data['checksheet_workflows'] = $this->ChecksheetWorkflowModel->checksheetLevelWorkflowList($this->company_id);
        $data['questionlist'] = $this->ChecksheetWorkflowModel->questionlist($checksheet_id);
        $data['checksheet_id'] = $checksheet_id;
        $data['userlist'] = $this->ChecksheetWorkflowModel->userlist();

        $reportflowlist = $this->ChecksheetWorkflowModel->getReportFlowList($checksheet_id);
        $data['reportflowlist'] = $reportflowlist;
        $optioworkflowlist = $this->ChecksheetWorkflowModel->getOptionWorkFlowList($checksheet_id);
        $data['optioworkflowlist'] = $optioworkflowlist;
        $optioncolorlist = $this->ChecksheetWorkflowModel->getOptionColorsList($checksheet_id);
        $data['optioncolorlist'] = $optioncolorlist;
        $data['selected_tab'] = $selected_tab ? $selected_tab : "checksheet_workflow_li";

        $this->load->view('audit/checksheet_workflow/workflow_tab',$data);
    }

    public function QuestionOptionListAjax(){
        $question_id = $this->input->get("question_id");
        if($question_id){
            $questionlist = $this->ChecksheetWorkflowModel->getQuestionAnsOptions($question_id);
            print_r(json_encode($questionlist));
        }
    }

    public function reportFlowStore(){
        $report_usersids = $this->input->post("report_usersids");
        $question_id = $this->input->post("question_id");
        $ans_option_id = $this->input->post("ans_option_id");
        $id = $this->input->post("id");
        $checksheet_id = $this->input->post("checksheet_id");

        if(!$report_usersids || !$question_id || !$ans_option_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=report_workflow_li");
        }

        $array_arg = array("checksheet_id"=>$checksheet_id,"question_id"=>$question_id,"id"=>$id);
        $alreadycheck = $this->ChecksheetWorkflowModel->checkAlreadyReportFlow($array_arg);
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned report flow for this checksheet.Please delete existing flow if you want to assign new flow');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=report_workflow_li");
        }

        $report_usersids = implode(',', $report_usersids);
        $array_update = array("report_usersids"=>$report_usersids);
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$ans_option_id,$array_update);
        if(!$updated){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=report_workflow_li");
        }

        redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=report_workflow_li");
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }
    
    public function reportFlowDelete($id){
        $array_update = array("report_usersids"=>"");
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function optionworkFlowStore(){
        $workflow_usersids = $this->input->post("workflow_usersids");
        $question_id = $this->input->post("question_id");
        $ans_option_id = $this->input->post("ans_option_id");
        $id = $this->input->post("id");
        $checksheet_id = $this->input->post("checksheet_id");

        if(!$workflow_usersids || !$question_id || !$ans_option_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_workflow_li");
        }

        $array_arg = array("checksheet_id"=>$checksheet_id,"question_id"=>$question_id,"id"=>$id);
        $alreadycheck = $this->ChecksheetWorkflowModel->checkAlreadyOptionWorkFlow($array_arg);
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned Option workflow for this checksheet.Please delete existing flow if you want to assign new flow');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_workflow_li");
        }

        $workflow_usersids = implode(',', $workflow_usersids);
        $array_update = array("workflow_usersids"=>$workflow_usersids);
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$ans_option_id,$array_update);
        if(!$updated){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_workflow_li");
        }

        redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_workflow_li");
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }
    
    public function optionworkFlowDelete($id){
        $array_update = array("workflow_usersids"=>"");
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function optionColorInsert()
    {
        $ans_option_color = $this->input->post("ans_option_color");
        $question_id = $this->input->post("question_id");
        $ans_option_id = $this->input->post("ans_option_id");
        $id = $this->input->post("id");
        $checksheet_id = $this->input->post("checksheet_id");

        if(!$ans_option_color || !$question_id || !$ans_option_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_color_li");
        }

        $array_arg = array("checksheet_id"=>$checksheet_id,"question_id"=>$question_id,"id"=>$id);
        $alreadycheck = $this->ChecksheetWorkflowModel->checkAlreadyOptionColor($array_arg);
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned Option workflow for this checksheet.Please delete existing flow if you want to assign new flow');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_color_li");
        }

        $array_update = array("ans_option_color"=>$ans_option_color);
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$ans_option_id,$array_update);
        if(!$updated){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_color_li");
        }

        redirect("admin/checksheet/workflow/tab?checksheet_id=".$checksheet_id."&selected_tab=option_color_li");
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }

    public function optionColorDelete($id){
        $array_update = array("ans_option_color"=>"");
        $updated = $this->Sitefunction->updateData("question_answer_options","ans_option_id",$id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>