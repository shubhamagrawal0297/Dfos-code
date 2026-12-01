<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormWorkFlowController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormWorkFlowModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
    }
    
    public function fvmWorkFlowAssign($fvf_main_form_id)
    {
        $id = $this->input->get("id");
        $selected_tab = $this->input->get("selected_tab");
        $iconclick = $this->input->get("iconclick");

        if($id){
            $editdata = $this->Sitefunction->getIdWiseData("form_via_form_workflows","fvf_workflow_id",$id);
            $data['edit_data'] = $editdata;
            $data['id'] = $id;
        }
        
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $mainformdata->fvfmain_workflow_users = $mainformdata->fvfmain_workflow_users ? explode(',', $mainformdata->fvfmain_workflow_users) : array();
        $questionlist = $this->FormViaFormWorkFlowModel->getMainFormSubFormWorkflowQuestions($array_arg);
        $ncquestionlist = $this->FormViaFormWorkFlowModel->getMainFormSubFormWorkflowNCQuestions($array_arg);
    

        $array_arg_ur = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $userlist = $this->User->getUserlistResponsiblity($array_arg_ur);
        
        if($iconclick == "action"){
            $optlevelworkflow_list = $this->FormViaFormWorkFlowModel->getOptionLevelWorkFlowList($array_arg);
            $optlevelworkflow_ncuser_list = $this->FormViaFormWorkFlowModel->getOptionLevelWorkFlowListNCUser($array_arg);
            // echo '<pre>';
            // echo $this->db->last_query();
            // print_r($optlevelworkflow_ncuser_list);
            // exit;
            $data['optlevelworkflow_list'] = $optlevelworkflow_list;
            $data['optlevelworkflow_ncuser_list'] = $optlevelworkflow_ncuser_list;
        }

        if($iconclick == "processterminate"){
            $terflow_list = $this->FormViaFormWorkFlowModel->getProcessTermiFlowList($array_arg);
            // to get all process termination option values #vipin@22mar2023
            $terMainflow_list = $this->FormViaFormWorkFlowModel->getProcessMainTermiFlowList($array_arg);
            $data['terflow_list'] = array_merge($terflow_list,$terMainflow_list);
            //end
        }

        if($iconclick == "processcategori"){
            $optcolorflow_list = $this->FormViaFormWorkFlowModel->getOptionColorFlowList($array_arg);
            $data['optcolorflow_list'] = $optcolorflow_list;

            $this->load->model('FormViaFormSubModel');
            $subforms = $this->FormViaFormSubModel->getSubFormMainFormWise($fvf_main_form_id);
            $data['subforms'] = $subforms;
        }
        
        if($iconclick == "ifblock"){
            $listdata = $this->FormViaFormWorkFlowModel->getWorkFlowList($array_arg);
            $data['listdata'] = $listdata;
            
        }
        
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['questionlist'] = $questionlist;
        $data['ncquestionlist'] = $ncquestionlist;
        $data['userlist'] = $userlist;
        $data['mainformdata'] = $mainformdata;
        $data['selected_tab'] = $selected_tab ? $selected_tab : "normal_worflow_li";
        $data['iconclick'] = $iconclick;

        $this->load->view("form_via_form/work_flow/work_flow_assign",$data);
    }

    public function QuestionOptionListAjax(){
        $question_id = $this->input->get("question_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if($question_id && $fvf_main_form_id){
            $question_id_ex = explode('####', $question_id);
            $form_type = $question_id_ex[1];
            $question_id = $question_id_ex[0];
            $data = array();
            $data['questions'] = $this->FormViaFormWorkFlowModel->getQuestionAnsOptions($question_id,$form_type);
            
            $array_arg = array("question_id"=>$question_id,"fvf_main_form_id"=>$fvf_main_form_id,"form_type"=>$form_type);
            $data['sub_forms'] = $this->FormViaFormWorkFlowModel->getSubFormsOfMainForm($array_arg);

            print_r(json_encode($data));
        }
    }
//vipin
    public function QuestionOptionListNewAjax(){
        $question_id = $this->input->get("question_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if($question_id && $fvf_main_form_id){
            $form_type = 'main';
            $data = array();
            $data['questions'] = $this->FormViaFormWorkFlowModel->getQuestionAnsOptions($question_id,$form_type);

            print_r(json_encode($data));
        }
    }

    public function QuestionOptionListNewAjaxAns(){
        $question_id = $this->input->get("question_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if($question_id && $fvf_main_form_id){
            $form_type = 'main';
            $data = array();
            $data['questions'] = $this->FormViaFormWorkFlowModel->getQuestionAnsOptions($question_id,$form_type);

            print_r(json_encode($data));
        }
    }

    public function fvmWorkFlowAssignStore()
    {
        $question_id = $this->input->post("question_id");
        $option_id = $this->input->post("option_id");
        $subform_id = $this->input->post("subform_id");
        $iconclick = $this->input->post("iconclick");
        
        $id = $this->input->post("id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if(!$question_id || !$option_id || !$subform_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $question_id_ex = explode('####', $question_id);

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"question_id"=>$question_id_ex[0],"option_id"=>$option_id,"id"=>$id);
        $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyWorkFlow($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?iconclick=".$iconclick);
        }

        $array_insert = array(
            "form_type"=>$question_id_ex[1],
            "question_id"=>$question_id_ex[0],
            "form_id"=>$question_id_ex[2],
            "subform_id"=>$subform_id,
            "option_id"=>$option_id,
            "fvf_main_form_id"=>$fvf_main_form_id,
        );

        if($id){
            $array_insert['updated_at'] = CURRENT_DATETIME;
            $inserted = $this->Sitefunction->updateData("form_via_form_workflows","fvf_workflow_id",$id,$array_insert);
        }else{
            $array_insert['created_at'] = CURRENT_DATETIME;
            $inserted = $this->Sitefunction->insertData("form_via_form_workflows",$array_insert);
        }

        if(!$inserted){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?iconclick=".$iconclick);
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }

    public function fvmWorkFlowDelete($fvf_workflow_id)
    {
        $this->Sitefunction->deleteData("form_via_form_workflows","fvf_workflow_id",$fvf_workflow_id);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function terminationFlowStore(){

        $question_id = $this->input->post("question_id");
        $option_id = $this->input->post("option_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $iconclick = $this->input->post("iconclick");

        if(!$question_id || !$option_id){
            $this->session->set_flashdata('error', 'Please complete all fields');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=processterm_flow&iconclick=".$iconclick);
        }

        $question_id_ex = explode('####', $question_id);

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"question_id"=>$question_id_ex[0],"mainform_id"=>$question_id_ex[2]);
        //condition for main form #vipin@22mar2023
        if($question_id_ex[1] =='main'){
            //get if data is stored already
            $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyProcessMainTerminationFlow($array_arg);
            if($alreadycheck){
                $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
                redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=processterm_flow&iconclick=".$iconclick);
            }
            //update data
            $update_array = array("is_process_termination"=>1);
            $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$option_id,$update_array);
        }
        //end vipin@22mar2023
        //condition for sub condition
        if($question_id_ex[1] =='sub'){
            $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyProcessTerminationFlow($array_arg);
            if($alreadycheck){
                $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
                redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=processterm_flow&iconclick=".$iconclick);
            }
            $update_array = array("is_process_termination"=>1);
            $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$option_id,$update_array);
        }
        $this->session->set_flashdata('success', 'Inserted Successfully');
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=processterm_flow&iconclick=".$iconclick);
    }
    // delete termination process option
    public function terminationFlowDelete($form_type,$fvf_sub_field_option_id){
        //for sub form
        if($form_type == 'sub'){
            $update_array = array("is_process_termination"=>null);
            $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$fvf_sub_field_option_id,$update_array);
        }
        // for main form #vipin@22mar2023
        if($form_type == 'main'){
            $update_array = array("is_process_termination"=>null);
            $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$fvf_sub_field_option_id,$update_array);
        }
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function optioncolorFlowStore(){

        $question_id = $this->input->post("question_id");
        $option_id = $this->input->post("option_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_main_field_option_color = $this->input->post("fvf_main_field_option_color");
        $iconclick = $this->input->post("iconclick");

        if(!$question_id || !$option_id || !$fvf_main_field_option_color){
            $this->session->set_flashdata('error', 'Please complete all fields');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optioncolor_flow_li&iconclick=".$iconclick);
        }

        $question_id_ex = explode('####', $question_id);

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"question_id"=>$question_id_ex[0]);
        $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyOptionColorFlow($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned color flow for this form.Please delete existing flow if you want to assign new flow');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optioncolor_flow_li&iconclick=".$iconclick);
        }
        
        $update_array = array("fvf_main_field_option_color"=>$fvf_main_field_option_color);
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$option_id,$update_array);
        $this->session->set_flashdata('success', 'Inserted Successfully');
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optioncolor_flow_li&iconclick=".$iconclick);
    }
    
    public function optioncolorFlowDelete($fvf_main_field_option_id){
        $update_array = array("fvf_main_field_option_color"=>null);
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$fvf_main_field_option_id,$update_array);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function formlevelWorkflowStore(){
        
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvfmain_workflow_users = $this->input->post("fvfmain_workflow_users");
        $iconclick = $this->input->post("iconclick");

        if(!$fvf_main_form_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=formlevel_flow_li&iconclick=".$iconclick);
        }

        $fvfmain_workflow_users = implode(',', $fvfmain_workflow_users);

        $update_check = array(
            "is_fvfmain_workflow"=>$fvfmain_workflow_users ? 1 : 0,
            "fvfmain_workflow_users"=>$fvfmain_workflow_users
        );

        $check_update = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);

        if($check_update){
            $this->session->set_flashdata('success', 'Workflow created successfully');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong');
        }
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=formlevel_flow_li&iconclick=".$iconclick);
    }

    public function questionlevelWorkflowStore(){

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $question_id = $this->input->post("question_id");
        $fvf_main_field_workflow_users = $this->input->post("fvf_main_field_workflow_users");
        $fvf_main_field_workflow_is_volunteer = $this->input->post("fvf_main_field_workflow_is_volunteer");
        $fvf_main_field_workflow_targetdate = $this->input->post("fvf_main_field_workflow_targetdate");
        $iconclick = $this->input->post("iconclick");

        $fvf_main_field_workflow_users = is_array($fvf_main_field_workflow_users) ? array_filter($fvf_main_field_workflow_users) : [];
        $question_id = is_array($question_id) ? array_filter($question_id) : [];

        if(!$question_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=questionlevel_flow_li&iconclick=".$iconclick);
        }

        foreach ($question_id as $key => $value) {
            
            $fvf_main_field_workflow_users_imp = isset($fvf_main_field_workflow_users[$value]) && $fvf_main_field_workflow_users[$value] ?  implode(',', $fvf_main_field_workflow_users[$value]) : "";

            $update_check = array(
                "fvf_main_field_workflow_targetdate"=>$fvf_main_field_workflow_targetdate[$value] ? $fvf_main_field_workflow_targetdate[$value] : 0,
                "fvf_main_field_workflow_is_volunteer"=>$fvf_main_field_workflow_is_volunteer[$value] ? 1 : 0,
                "fvf_main_field_workflow_users"=>$fvf_main_field_workflow_users_imp
            );

            $check_update = $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$value,$update_check);
        }

        if($check_update){
            $this->session->set_flashdata('success', 'Workflow created successfully');
        }else{
            $this->session->set_flashdata('error', 'Something went wrong');
        }
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=questionlevel_flow_li&iconclick=".$iconclick);
    }

    public function optionlevelWorkflowStore()
    {
        $question_id = $this->input->post("question_id");
        $option_id = $this->input->post("option_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvfmain_optionworkflow_users = $this->input->post("fvfmain_optionworkflow_users");
        $iconclick = $this->input->post("iconclick");

        if(!$question_id || !$option_id || !$fvfmain_optionworkflow_users){
            $this->session->set_flashdata('error', 'Please complete all fields');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optionlevel_flow_li&iconclick=".$iconclick);
        }

        $question_id_ex = explode('####', $question_id);

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"question_id"=>$question_id_ex[0]);
        $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyOptionLevelFlow($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned option level flow for this form.Please delete existing flow if you want to assign new flow');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optionlevel_flow_li&iconclick=".$iconclick);
        }
        
        $fvfmain_optionworkflow_users = implode(',', $fvfmain_optionworkflow_users);
        $update_array = array("fvfmain_optionworkflow_users"=>$fvfmain_optionworkflow_users);
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$option_id,$update_array);
        $this->session->set_flashdata('success', 'Inserted Successfully');
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optionlevel_flow_li&iconclick=".$iconclick);
    }
    // store nc level user for option workflow #vipin@04Apr2023
    public function optionlevelNCUserWorkflowStore()
    {
        $question_id = $this->input->post("question_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvfmain_optionworkflow_nc_users = $this->input->post("fvfmain_optionworkflow_nc_users");
        $iconclick = $this->input->post("iconclick");

        if(!$question_id || !$fvfmain_optionworkflow_nc_users){
            $this->session->set_flashdata('error', 'Please complete all fields');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optionlevel_flow_li&iconclick=".$iconclick);
        }

        $question_id_ex = explode('####', $question_id);
        $fvfmain_optionworkflow_nc_users = implode(',', $fvfmain_optionworkflow_nc_users);
        $update_array = array("fvfmain_optionworkflow_ncusers"=>$fvfmain_optionworkflow_nc_users);
        //update data
        $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$question_id_ex[0],$update_array);
        $this->session->set_flashdata('success', 'Inserted Successfully');
        //redirect to previous page
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=optionlevel_nc_flow_li&iconclick=".$iconclick);
    }

    public function optionlevelWorkflowDelete($fvf_main_field_option_id){
        $update_array = array("fvfmain_optionworkflow_users"=>null);
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$fvf_main_field_option_id,$update_array);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function optionlevelNCUserWorkflowDelete($fvf_main_field_id){
        $update_array = array("fvfmain_optionworkflow_ncusers"=>null);
        $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$fvf_main_field_id,$update_array);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    /* Sub form workflow new */
    public function subFormLevelWorkflowNew($fvf_main_form_id){

        $connector_id = $this->input->get("connector_id");
        $iconclick = $this->input->get("iconclick");
        $next_connector_id = $this->input->get("next_connector_id");
        $subform_id = "";
        
        if(!$connector_id){ 
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']); 
        }
        
        $connector_data = $this->Sitefunction->getIdWiseData("form_via_form_node_connector","fvf_node_connector_id",$connector_id);
        
        //print_r($this->db->last_query()); die;
        $questions = $this->FormViaFormWorkFlowModel->getSubFormWorkflowQuestions($connector_data);
        
        $workflowdata = $this->FormViaFormWorkFlowModel->getSubformWorkflowListNew($connector_data);

        $res_subform = $this->db->query("SELECT fvf_sub_form_name as subform_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$connector_data->right_node_id."'");
        $subform_name = $res_subform->row() ? $res_subform->row()->subform_name : "";

        $data['connector_id'] = $connector_id;
        $data['subform_id'] = $connector_data->right_node_id;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['iconclick'] = $iconclick;
        $data['questions'] = $questions;
        $data['workflowdata'] = $workflowdata;
        $data['subform_name'] = $subform_name;
        $data['next_connector_id'] = ($next_connector_id) ? $next_connector_id : '';

        $this->load->view("form_via_form/work_flow/work_flow_assign_subform",$data);
    }

    /*  Show If block condition list and question attach to previous form
    *   Created By: Vipin
    *   Created At: 24 May 2023
    */
    public function ifBlockWorkflow($fvf_main_form_id){

        $connector_id = $this->input->get("connector_id");
        $iconclick = $this->input->get("iconclick");
        $next_connector_id = $this->input->get("next_connector_id");
        $subform_id = "";
        $form_name = "";
        $assigned_users = "";

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        //@mitesh@19092026#IfBlockModuleId - IT Admin/workflow may have empty session module_id; use form module for user filter
        $moduleId = (int) $this->module_id;
        if ($moduleId <= 0) {
            $formMeta = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
            $moduleId = ($formMeta && !empty($formMeta->module_id)) ? (int) $formMeta->module_id : 0;
        }

        #@mitesh@06112025#FilterUserWithModuleAssignedUsers - Get all user which has this module assigned
        $moduleUserIds = '';
        if ($moduleId > 0) {
            $this->db->select("GROUP_CONCAT(user_id) AS user_ids");
            $this->db->from('users');
            $this->db->where("FIND_IN_SET(" . $moduleId . ", user_modules) !=", 0);
            $moduleUser = $this->db->get()->row();
            $moduleUserIds = (!empty($moduleUser) && !empty($moduleUser->user_ids)) ? $moduleUser->user_ids : '';
        }
        #end@mitesh@06112025#FilterUserWithModuleAssignedUsers

        if(!$connector_id){ 
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']); 
        }
        // get connector data attach to this node
        $connector_data = $this->Sitefunction->getIdWiseData("form_via_form_node_connector","fvf_node_connector_id",$connector_id);
        // print_r($connector_data);
        // exit;
        //question list of form attach left of if block
        $questions = $this->FormViaFormWorkFlowModel->getIfBlockWorkflowQuestions($connector_data);
        // get list of if block condition      
        $workflowdata = $this->FormViaFormWorkFlowModel->getIfBlockWorkflowListNew($connector_data);

       if($connector_data->right_node_type == 'sub_form'){
            $res_form = $this->db->query("SELECT fvf_sub_form_name as form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '".$connector_data->right_node_id."'");
            $form_name = $res_form->row() ? $res_form->row()->form_name : "";
        }
        $assigned_users_data = array();
        if($connector_data->right_node_type == 'secondary_form'){
            $connector_if_data = $this->db->get_where('form_via_form_node_connector',array('node1'=>$connector_data->node2,'nodeName'=>'secondary_form','fvf_main_form_id'=>$connector_data->fvf_main_form_id))->row();
            //get assign user from form for if block #12june2023
            if ($connector_if_data && !empty($connector_if_data->typeID)) {
                $res_form = $this->db->query("SELECT fvf_main_form_name as form_name,assigned_users FROM form_via_form_main_forms WHERE fvf_main_form_id = '".$connector_if_data->typeID."'");
                $formRow = $res_form->row();
                $form_name = $formRow ? $formRow->form_name : "";
                $assigned_users = ($formRow && isset($formRow->assigned_users) && $formRow->assigned_users !== null) ? $formRow->assigned_users : "";
            }
            /*
            #FilterUserWithModuleAssignedUsers
            ** Commmented by @mitesh@06112025 as we can make it common and make code reusable
            
            if(!empty($assigned_users)){
                $q1= 'select * from users where user_id IN ('.$assigned_users.')';
                $assigned_users_data = $this->db->query($q1)->result();
            }
            */
            //end of get assign user from form for if block
        }

        if($connector_data->right_node_type == 'notify'){
            $connector_if_data = $this->db->get_where('form_via_form_node_connector',array('node1'=>$connector_data->node2,'nodeName'=>'notify','fvf_main_form_id'=>$connector_data->fvf_main_form_id))->row();
            //get assign user from form for if block for notify #21june2023
            $assigned_users = ($connector_if_data && isset($connector_if_data->notification_user) && $connector_if_data->notification_user !== null)
                ? $connector_if_data->notification_user
                : "";
            /*
            #FilterUserWithModuleAssignedUsers
            ** Commmented by @mitesh@06112025 as we can make it common and make code reusable
            if(!empty($assigned_users)){
                $q1= 'select * from users where user_id IN ('.$assigned_users.')';
                $assigned_users_data = $this->db->query($q1)->result();
            }
            */
            //end of get assign user from form for if block
        }

        #@mitesh@06112025#FilterUserWithModuleAssignedUsers
        // Convert strings to arrays
        $array1 = ($moduleUserIds !== '') ? explode(',', $moduleUserIds) : array();
        $array2 = ($assigned_users !== '') ? explode(',', $assigned_users) : array();

        // Get common values
        $common = array_intersect($array2, $array1);

        // Convert back to comma-separated string
        $result = implode(',', $common);
        $assigned_users = $result;

        if(!empty($assigned_users)){
            //@mitesh@19092026#IfBlockListMemory - only columns needed for user dropdown (avoid select *)
            $q1= 'select user_id, firstname, lastname, email from users where user_id IN ('.$assigned_users.') AND deleted_at="0000-00-00 00:00:00"';
            $assigned_users_data = $this->db->query($q1)->result();
        }

        #@mitesh@06112025#FilterUserWithModuleAssignedUsers

        $data['connector_id'] = $connector_id;
        $data['subform_id'] = $connector_data->right_node_id;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['iconclick'] = $iconclick;
        $data['questions'] = $questions;
        $data['workflowdata'] = $workflowdata;
        $data['subform_name'] = $form_name;
        $data['assigned_users'] = $assigned_users_data;
        $data['subform_type'] = $connector_data->right_node_type;
        $data['next_connector_id'] = ($next_connector_id) ? $next_connector_id : '';
        // ##Nilesh@27112026##- - Show the activity log button on the condition list only when logs exist
        $data['if_block_activity_log_url'] = '';
        $activityLogs = $this->ifBlockConditionActivityLogRows((int) $fvf_main_form_id, (int) $connector_id, 1);
        if (!empty($activityLogs)) {
            $data['if_block_activity_log_url'] = site_url('admin/formviaform/workflow/ifblock/activity-log/' . (int) $fvf_main_form_id . '/' . (int) $connector_id);
        }
        // echo "<pre>";
        // print_r($data);die;
        $this->load->view("form_via_form/work_flow/work_flow_if_block",$data);
    }

    public function ifBlockWorkflowSaveUser()
    {
        $id = $_POST['ifb_id'];
        $ifBlockUsers = $_POST['if_block_users'];
        if($id)
        {
            // ##Nilesh@27112026##- - Read the current IF block row so the activity log can store who updated the condition users
            $existingRow = $this->db->select('id, form_id, unique_id, question_id, answer_value, operator, connector_id, if_block_users')
                ->from('form_via_form_if_blocks')
                ->where('id', $id)
                ->limit(1)
                ->get()
                ->row();
            if($ifBlockUsers) {
                $ifBlockUsers = implode(',',$ifBlockUsers);
            }
            else {
                $ifBlockUsers = "";
            }
            $this->db->update('form_via_form_if_blocks',array('if_block_users' => $ifBlockUsers),array('id' => $id));
            // ##Nilesh@27112026##- - Store activity log for IF block condition user update, keyed by workflow id
            $this->logIfBlockUserUpdate($existingRow, $ifBlockUsers);
            $this->session->set_flashdata('success', 'If block users updated successfully');
            $this->redirectToIfBlockList();
        }
        $this->session->set_flashdata('error', 'Please select user(s).');
        $this->redirectToIfBlockList();
    }
    
    public function fvmWorkFlowAssignStoreNew(){
        
        $question_id = $this->input->post("question_id");
        $option_id = $this->input->post("option_id");
        $option_id_number = $this->input->post("option_id_number");
        $subform_id = $this->input->post("subform_id");
        $iconclick = $this->input->post("iconclick");
        $connector_id = $this->input->post("connector_id");
        $next_connector_id = $this->input->post("next_connector_id");
                
        $id = $this->input->post("id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        $option_id = $option_id_number ? $option_id_number : $option_id;

        if(!$question_id || !$option_id || !$subform_id || !$connector_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $question_id_ex = explode('####', $question_id);

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"question_id"=>$question_id_ex[0],"option_id"=>$option_id,"id"=>$id);
        $alreadycheck = $this->FormViaFormWorkFlowModel->checkAlreadyWorkFlow($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_insert = array(
            "form_type"=>$question_id_ex[1],
            "question_id"=>$question_id_ex[0],
            "form_id"=>$question_id_ex[2],
            "subform_id"=>$subform_id,
            "option_id"=>$option_id,
            "connector_id"=>$connector_id,
            "fvf_main_form_id"=>$fvf_main_form_id,
            "next_connector_id"=>($next_connector_id) ? $next_connector_id : null,
        );

        if($id){
            $array_insert['updated_at'] = CURRENT_DATETIME;
            $inserted = $this->Sitefunction->updateData("form_via_form_workflows","fvf_workflow_id",$id,$array_insert);
        }else{
            $array_insert['created_at'] = CURRENT_DATETIME;
            $inserted = $this->Sitefunction->insertData("form_via_form_workflows",$array_insert);
        }

        if(!$inserted){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        redirect($_SERVER['HTTP_REFERER']);
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }
    
    /*  Store if block condition
    *   Created By: Vipin
    *   Created At: 24 May 2023
    */
    public function ifBlockWorkflowStoreNew(){

        $question_id = $this->input->post("question_id");
        $operator = $this->input->post("operator");
        $answer_value = $this->input->post("answer_value");
        $subform_id = $this->input->post("subform_id");
        $iconclick = $this->input->post("iconclick");
        $connector_id = $this->input->post("connector_id");
        $if_block_users = $this->input->post("if_block_users");
        $next_connector_id = $this->input->post("next_connector_id");
        $right_form_id = 0;
                
        $id = $this->input->post("id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        
        $if_block_users = !empty($if_block_users)?implode(',', $if_block_users):null;
        if(!$connector_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            $this->redirectToIfBlockList();
        }

        $connector_data = $this->Sitefunction->getIdWiseData("form_via_form_node_connector","fvf_node_connector_id",$connector_id);
        if($connector_data->right_node_type == 'sub_form'){
            $right_form_type = 2;
            $right_form_id = $connector_data->right_node_id;
        }
        if($connector_data->right_node_type == 'secondary_form'){
             $right_form_type = 3;
            $connector_if_data = $this->db->get_where('form_via_form_node_connector',array('node1'=>$connector_data->node2,'nodeName'=>'secondary_form','fvf_main_form_id'=>$connector_data->fvf_main_form_id))->row();
            $right_form_id = $connector_if_data->typeID;
        }
        // add notification node after if block #vipin@06June2023
        if($connector_data->right_node_type == 'notify'){
             $right_form_type = 4;
        }
        $is_first_time = 0;
        $unique_id = 0;
        // ##Nilesh@27112026##- - Collect saved IF block conditions for the activity log
        $loggedConditions = array();
        foreach($question_id as $key => $value){
            $question_id_ex1 = explode('####', $value);
            $array_insert = array(
                "form_id" => $connector_data->fvf_main_form_id,
                "left_form_type"=>($question_id_ex1[1]=='main'?1:($question_id_ex1[1]=='sub'?2:3)),
                "left_form_id"=>$question_id_ex1[2],
                "right_form_type"=>$right_form_type,
                "right_form_id"=>$right_form_id,
                "question_id"=>$question_id_ex1[0],
                "answer_value"=>$answer_value[$key],
                "connector_id"=>$connector_id,
                "if_block_users"=>$if_block_users 
            );
            if($is_first_time == 1){
                if(!$value || !$answer_value[$key] || !$operator){
                    continue;
                }
                $array_insert['unique_id'] = $unique_id;
                $array_insert['operator'] = $operator;

            }
            $array_insert['created_at'] = CURRENT_DATETIME;

            $inserted = $this->Sitefunction->insertData("form_via_form_if_blocks",$array_insert);
            if($is_first_time == 0){
                $this->db->update('form_via_form_if_blocks',array('unique_id' => $inserted),array('id' => $inserted));
                $is_first_time = 1;
                $unique_id = $inserted;

            }
            // ##Nilesh@27112026##- - Keep the inserted condition snapshot for the activity log
            if ($inserted) {
                $loggedConditions[] = array(
                    'id' => (int) $inserted,
                    'question_id' => $array_insert['question_id'],
                    'answer_value' => $array_insert['answer_value'],
                    'operator' => isset($array_insert['operator']) ? $array_insert['operator'] : '',
                    'left_form_id' => $array_insert['left_form_id'],
                    'left_form_type' => $array_insert['left_form_type'],
                );
            }
        }
        // ##Nilesh@27112026##- - Store activity log for added IF block conditions, keyed by workflow id
        $this->logIfBlockConditionInsert(
            $connector_data->fvf_main_form_id,
            $unique_id,
            $connector_id,
            $operator,
            $if_block_users,
            $loggedConditions
        );
        $this->session->set_flashdata('success', 'Successfully assigned.');
        $this->redirectToIfBlockList();
    }
     /*  Delete If block condition by their unique id
    *   Created By: Vipin
    *   Created At: 24 May 2023
    */
    public function ifBlockFlowDelete($id)
    {
        //$this->Sitefunction->deleteData("form_via_form_if_blocks","unique_id",$id); //code commented @kiran@12112025#ifblocksoftdelete
        //@kiran@12112025#ifblocksoftdelete - soft delete
        // ##Nilesh@27112026##- - Resolve workflow id so the delete activity log can be found by workflow
        $workflowId = $this->ifBlockWorkflowIdByUniqueId($id);
        $deleted_at = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("form_via_form_if_blocks","unique_id",$id,$deleted_at);
        #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "form_via_form_if_blocks",
            "table_id" => $id,
            "log_type" => 'if_block_condition_delete',
            // ##Nilesh@27112026##- - Include workflow id in the IF block condition delete log
            "additional_data" => "unique_id = $id, workflow_id = ".$workflowId,
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end
        //end@kiran@12112025#ifblocksoftdelete
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    public function QuestionOptionListAjaxNew(){
        $question_id = $this->input->get("question_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if($question_id && $fvf_main_form_id){
            $question_id_ex = explode('####', $question_id);
            $question_id = $question_id_ex[0];
            $form_type = $question_id_ex[1];
            $form_id = $question_id_ex[2];
            $answer_type = $question_id_ex[3];
            $data = array();
            
            if($form_type == "main"){
                $question_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$question_id);
            }
            if($form_type == "sub"){
                $question_data = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$question_id);
            }

            if($answer_type == "Resource" || $answer_type == "Material" || $answer_type == "User"){
                
                $optionids = ($answer_type == "Resource") ? $question_data->question_resources : ( ($answer_type=="Material") ? $question_data->question_material : ($answer_type == "User" ? $question_data->question_user : "" ) );

                $data['questions'] = $this->FormViaFormWorkFlowModel->getWorkflowMaterialResourceUserAnsOptions($optionids,$answer_type);

            }else if($answer_type == "Scoring"){
                $scoring_min_range = $question_data->scoring_min_range;
                $scoring_max_range = $question_data->scoring_max_range;
                $scoring_step_range = $question_data->scoring_step_range;
                $data_return = array();
                for($i=$scoring_min_range;$i<=$scoring_max_range;$i++){
                    $data_return[] = (object) array("option_id"=>$i,"option_name"=>$i);
                    $i = $scoring_step_range ? ($i + ($scoring_step_range - 1)) : $i;
                }
                $data['questions'] = $data_return;
            }else{
                $data['questions'] = $this->FormViaFormWorkFlowModel->getQuestionAnsOptions($question_id,$form_type);
            }
            print_r(json_encode($data));
        }
    }
    /* end */

    public function subformcolorFlowStore(){

        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_sub_auditcolor = $this->input->post("fvf_sub_auditcolor");
        $iconclick = $this->input->post("iconclick");

        if(!$fvf_sub_form_id || !$fvf_sub_auditcolor){
            $this->session->set_flashdata('error', 'Please complete all fields');
            redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=subformcolor_flow_li&iconclick=".$iconclick);
        }

        $update_array = array("fvf_sub_auditcolor"=>$fvf_sub_auditcolor);
        $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id,$update_array);
        $this->session->set_flashdata('success', 'Inserted Successfully');
        redirect("admin/formviaform/workflow/list/".$fvf_main_form_id."?selected_tab=subformcolor_flow_li&iconclick=".$iconclick);
    }
    
    public function subformcolorFlowDelete($fvf_sub_form_id){
        $update_array = array("fvf_sub_auditcolor"=>null);
        $this->Sitefunction->updateData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id,$update_array);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    /*@kiran@11072023 - Process categorization Question-level */
    public function processCateQuestionLevel($form_id){
        $left_form_id = $this->input->get("left_form_id");
        $process_type = $this->input->get("process_type");
        if(!$left_form_id){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name,is_secondary")[0] ?? "";
        if(!$left_form_data){
            redirect($_SERVER['HTTP_REFERER']);
        }

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($form_id);

        $process_type = $process_type ? $process_type : 1;//1 Categorization , 2 termination

        $left_form_type = 1;//Main
        if($left_form_id && $left_form_id != $form_id):
            $left_form_type = 2;//Secondary
        endif;
        // add process_type = 4 #vipin@07Dec2023
        if($process_type == 4){
            $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_field_type"=>"Dropdown"),"fvf_main_field_id,fvf_main_field_name");
            $array_arg = array("fvf_main_form_id"=>$left_form_id);
            $list = $this->FormViaFormWorkFlowModel->getProcessMainTermiFlowListNew($array_arg);
        }
        else
        {
            $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_main_field_name");
            $list = $this->Sitefunction->fetchData("form_via_form_processcate_conditions",array("left_form_id"=>$left_form_id,"process_type"=>$process_type));
        }
        // @pravesh @22052024 - edit disable form list 
        if($process_type == 3){ $form_via_form_data = $this->db->query("SELECT fvf_main_form_id,fvf_main_form_name FROM form_via_form_main_forms WHERE module_id = $this->module_id AND deleted_at = '0000-00-00 00:00:00' AND ( linked_main_form = $form_id OR fvf_main_form_id = $form_id)")->result();}else{$form_via_form_data = [];}
      
        $data = array("left_form_id"=>$left_form_id,"form_id"=>$form_id,"questions"=>$questions,"left_form_data"=>$left_form_data,"list"=>$list,"process_type"=>$process_type,'form_data'=>$form_via_form_data);
        $this->load->view("form_via_form/work_flow/work_flow_process_cate_question_level",$data);
    }
    public function processCateQuestionLevelStore(){
        $left_form_id = $this->input->post('left_form_id');
        $left_form_type = $this->input->post('left_form_type');
        $form_id = $this->input->post('form_id');
        $question_id = $this->input->post('question_id');
        $answer_value = $this->input->post('answer_value');
        $color_code = $this->input->post('color_code');
        $process_type = $this->input->post('process_type');
        $edit_disable_form = $this->input->post('edit_disable_form'); 
         // add process_type = 4 #vipin@07Dec2023

        if($process_type == 4){
            $option_id = $this->input->post('option_id');
            $update_array = array("is_process_termination"=>1);
            $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$option_id,$update_array);
        }
        else
        {
            //@kiran@05032025 - Improvement : QA Server : In process terminate user is not able to enter 0 in answer text field for adding condition. changed from !$answer_value to !$answer_value === ''

            if(!$left_form_id || !$form_id || !$question_id || !$answer_value ===''){
                $this->session->set_flashdata('error', 'Please complete all fields.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $insert_ar = array(
                "form_id"=>$form_id,
                "left_form_id"=>$left_form_id,
                "left_form_type"=>$left_form_type,
                "question_id"=>$question_id,
                "answer_value"=>$answer_value,
                "color_code"=>$color_code,
                "process_type"=>$process_type ? $process_type : 1,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            //@pravesh @21052024 @for edit disable form id
            if($edit_disable_form>0){
                $insert_ar['edit_disable_form_id'] = $edit_disable_form;
            } 
            // echo $this->module_id;
            // exit;
            $this->Sitefunction->insertData("form_via_form_processcate_conditions",$insert_ar);
        }

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function processCateQuestionLevelDelete($id){
        if(!$id){redirect($_SERVER['HTTP_REFERER']);}
        // add process_type = 4 #vipin@07Dec2023
        $process_type = $this->input->get('process_type');
        if($process_type == 4){
            $update_array = array("is_process_termination"=>null);
            $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$id,$update_array);
        }
        else
        {
            $this->Sitefunction->deleteData("form_via_form_processcate_conditions","id",$id);
        }
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*end@kiran@11072023*/

    /*@kiran@09082023 - Action-node new flow*/
    public function actionNodeForm($form_id){
        $left_form_id = $this->input->get('left_form_id');
        if(!$left_form_id || $left_form_id === 'undefined'){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id),"fvf_main_form_name,fvfmain_workflow_users,fvf_main_form_id")[0] ?? false;
        $left_form_data->fvfmain_workflow_users_ex = $left_form_data->fvfmain_workflow_users ? explode(',',$left_form_data->fvfmain_workflow_users) : [];
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        $data['user_list'] = $user_list;
        $data['left_form_data'] = $left_form_data;
        $data['form_id'] = $form_id;
        $data['left_form_id'] = $left_form_id;
        $this->load->view("form_via_form/work_flow/action-node/work_flow_action_node_form",$data);
    }
    public function actionNodeFormStore(){
        $left_form_id = $this->input->post('left_form_id');
        $user_ids = $this->input->post('user_ids');
        if(!$left_form_id || $left_form_id === 'undefined'){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $user_ids = is_array($user_ids) ? array_filter($user_ids) : [];
        $update_check = array(
            "is_fvfmain_workflow"=>$user_ids ? 1 : 0,
            "fvfmain_workflow_users"=>$user_ids ? implode(',',$user_ids) : '',
        );
        $check_update = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$left_form_id,$update_check);
        $this->session->set_flashdata('success', 'Form workflow assigned successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function actionNodeQuestion($form_id){
        $left_form_id = $this->input->get('left_form_id');
        if(!$left_form_id || $left_form_id === 'undefined'){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id),"fvf_main_form_name,fvfmain_workflow_users,fvf_main_form_id")[0] ?? false;
        $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00","is_nc_flag"=>1,"fvf_main_field_type"=>"Dropdown"),"fvf_main_field_id,fvf_main_field_name,fvf_main_field_workflow_is_volunteer,fvf_main_field_workflow_users,fvf_main_field_workflow_targetdate");
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        $data['user_list'] = $user_list;
        $data['left_form_data'] = $left_form_data;
        $data['form_id'] = $form_id;
        $data['left_form_id'] = $left_form_id;
        $data['questions'] = $questions;
        $this->load->view("form_via_form/work_flow/action-node/work_flow_action_node_question",$data);
    }
    public function actionNodeQuestionStore(){
        $form_id = $this->input->post('form_id');
        $left_form_id = $this->input->post('left_form_id');
        $question_id = $this->input->post('question_id');
        $target_date_days = $this->input->post('target_date_days');
        $user_ids = $this->input->post('user_ids');
        $is_volunteer = $this->input->post('is_volunteer');

        if(!$left_form_id || !$form_id || !$question_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $question_id_ex = $this->input->post('question_id');

        foreach($question_id_ex as $qid):
            $update_ar = array(
                "fvf_main_field_workflow_targetdate"=>$target_date_days[$qid] !=='' ? $target_date_days[$qid] : NULL,
                "fvf_main_field_workflow_is_volunteer"=>$is_volunteer[$qid],
                "fvf_main_field_workflow_users"=>$user_ids[$qid] ? implode(',',$user_ids[$qid]) : '',
            );
            $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$qid,$update_ar);
        endforeach;

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function actionNodeOption($form_id){
        $left_form_id = $this->input->get('left_form_id');
        if(!$left_form_id || $left_form_id === 'undefined'){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id),"fvf_main_form_name")[0] ?? false;
        $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00","is_nc_flag"=>1,"fvf_main_field_type"=>"Dropdown"),"fvf_main_field_id,fvf_main_field_name");
        $list = $this->db->query("SELECT op.*,qa.fvf_main_field_name FROM form_via_form_main_field_options op JOIN form_via_form_main_fields qa ON op.fvf_main_field_id = qa.fvf_main_field_id WHERE qa.fvf_main_form_id = '".$left_form_id."' AND op.fvfmain_optionworkflow_users !=''")->result();
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        $data['user_list'] = $user_list;
        $data['left_form_data'] = $left_form_data;
        $data['form_id'] = $form_id;
        $data['left_form_id'] = $left_form_id;
        $data['questions'] = $questions;
        $data['list'] = $list;
        $this->load->view("form_via_form/work_flow/action-node/work_flow_action_node_option",$data);
    }
    function ajaxQuestionOptions(){
        $question_id = $this->input->get('question_id');
        if(!$question_id)echo false;
        $options = $this->Sitefunction->fetchData("form_via_form_main_field_options",array("fvf_main_field_id"=>$question_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_option_id,fvf_main_field_option_name");
        echo json_encode($options);
    }
    public function actionNodeOptionStore(){
        $form_id = $this->input->post('form_id');
        $left_form_id = $this->input->post('left_form_id');
        $question_id = $this->input->post('question_id');
        $answer_option_id = $this->input->post('answer_option_id');
        $user_ids = $this->input->post('user_ids');

        if(!$form_id || !$left_form_id || !$answer_option_id || !$user_ids){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $update_data = array(
            "fvfmain_optionworkflow_users"=>$user_ids ? implode(',',$user_ids) : ""
        );
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$answer_option_id,$update_data);

        $this->session->set_flashdata('success', 'Option workflow created successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function actionNodeOptionDelete($id){
        $update_data = array("fvfmain_optionworkflow_users"=>"");
        $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$id,$update_data);
        $this->session->set_flashdata('error', 'Option workflow deleted successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function actionNodeAnswer($form_id){
        $left_form_id = $this->input->get('left_form_id');
        if(!$left_form_id || $left_form_id === 'undefined'){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id),"fvf_main_form_name")[0] ?? false;
        $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00","is_nc_flag"=>1),"fvf_main_field_id,fvf_main_field_name");
        $list = $this->Sitefunction->fetchData("form_via_form_action_node_conditions",array("left_form_id"=>$left_form_id));
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        // #CLOSURE FORMS - @maulik@18072024 add condition to get only closure forms 
        $ncforms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$this->module_id,"is_closure_form"=>1, "deleted_at"=>"0000-00-00 00:00:00","flowdata !="=>""),"fvf_main_form_id,fvf_main_form_name") ?? array();
        $data['user_list'] = $user_list;
        $data['left_form_data'] = $left_form_data;
        $data['form_id'] = $form_id;
        $data['left_form_id'] = $left_form_id;
        $data['questions'] = $questions;
        $data['ncforms'] = $ncforms;
        $data['list'] = $list;
        $this->load->view("form_via_form/work_flow/action-node/work_flow_action_node_answer",$data);
    }
    public function actionNodeStore(){
        $form_id = $this->input->post('form_id');
        $left_form_id = $this->input->post('left_form_id');
        $answer_value = $this->input->post('answer_value');
        $question_id = $this->input->post('question_id');
        $target_date_days = $this->input->post('target_date_days');
        $user_ids = $this->input->post('user_ids');
        $is_user_dropdown = $this->input->post('is_user_dropdown');
        $nc_form_id = $this->input->post('nc_form_id');

        if(!$left_form_id || !$form_id || !$question_id || $answer_value ==='' || !$user_ids){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $insert_ar = array(
            "form_id"=>$form_id,
            "left_form_id"=>$left_form_id,
            "question_id"=>$question_id,
            "answer_value"=>$answer_value,
            "target_date_days"=>$target_date_days !=='' ? $target_date_days : NULL,
            "nc_form_id"=>$nc_form_id !=='' ? $nc_form_id : NULL,
            "user_ids"=>is_array($user_ids) ? implode(',',array_filter($user_ids)) : NULL,
            "is_user_dropdown"=>$is_user_dropdown ? 1 : 0,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("form_via_form_action_node_conditions",$insert_ar);

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function actionNodeDelete($id){
        if(!$id){redirect($_SERVER['HTTP_REFERER']);}
        $this->Sitefunction->deleteData("form_via_form_action_node_conditions","id",$id);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /*end@action-node*/

    //@gunjan@08102024 - FEATURE - Activity tab to be color based on Checksheet Control Condition - Admin
    public function processCateQuestionColor($form_id){
        $left_form_id = $this->input->get("left_form_id");
        $process_type = $this->input->get("process_type");
        if(!$left_form_id){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $left_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name,is_secondary")[0] ?? "";
        if(!$left_form_data){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $process_type = $process_type ? $process_type : 1;//1 Categorization , 2 termination

        $left_form_type = 1;//Main
        if($left_form_id && $left_form_id != $form_id):
            $left_form_type = 2;//Secondary
        endif;
        // add process_type = 4 #vipin@07Dec2023
        if($process_type == 4){
            $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_field_type"=>"Dropdown"),"fvf_main_field_id,fvf_main_field_name");
            $array_arg = array("fvf_main_form_id"=>$left_form_id);
            $list = $this->FormViaFormWorkFlowModel->getProcessMainTermiFlowListNew($array_arg);
        }
        else
        {
            $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$left_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_main_field_name");
            $list = $this->Sitefunction->fetchData("form_via_form_processcate_conditions",array("left_form_id"=>$left_form_id,"process_type"=>$process_type));
        }
        // @pravesh @22052024 - edit disable form list 
        if($process_type == 3){ $form_via_form_data = $this->db->query("SELECT fvf_main_form_id,fvf_main_form_name FROM form_via_form_main_forms WHERE module_id = $this->module_id AND deleted_at = '0000-00-00 00:00:00' AND ( linked_main_form = $form_id OR fvf_main_form_id = $form_id)")->result();}else{$form_via_form_data = [];}
      
        $data = array("left_form_id"=>$left_form_id,"form_id"=>$form_id,"questions"=>$questions,"left_form_data"=>$left_form_data,"list"=>$list,"process_type"=>$process_type,'form_data'=>$form_via_form_data);
        $this->load->view("form_via_form/work_flow/work_flow_process_cate_question_color",$data);
    }
    //@end

    // @maulik@22102024 - ## multi delete ifblock conditions
    public function multipleIfBlockConditionsDelete()
    {
        $unique_ids = $this->input->post('unique_ids');
        foreach ($unique_ids as $key => $id) {
            
            //$this->Sitefunction->deleteData("form_via_form_if_blocks","unique_id",$id); // code commented by @kiran@12112025#ifblocksoftdelete
            
            //@kiran@12112025#ifblocksoftdelete - soft delete
            // ##Nilesh@27112026##- - Resolve workflow id so the bulk delete activity log can be found by workflow
            $workflowId = $this->ifBlockWorkflowIdByUniqueId($id);
            $deleted_at = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_if_blocks","unique_id",$id,$deleted_at);
            #ActivityLog-start
            $logData = [
                "action" => "delete",
                "table_name" => "form_via_form_if_blocks",
                "table_id" => $id,
                "log_type" => 'if_block_condition_delete',
                // ##Nilesh@27112026##- - Include workflow id in the IF block condition delete log
                "additional_data" => "unique_id = $id, workflow_id = ".$workflowId,
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            //end@kiran@12112025#ifblocksoftdelete
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    // ##Nilesh@27112026##- - JSON check used to show the Activity Log button only when logs exist
    public function ifBlockConditionActivityLogExists($workflowId, $connectorId)
    {
        $workflowId = (int) $workflowId;
        $connectorId = (int) $connectorId;
        $exists = 0;
        if ($workflowId > 0 && $connectorId > 0) {
            $this->UrlAccessModel->validateFormAccess($workflowId);
            $logs = $this->ifBlockConditionActivityLogRows($workflowId, $connectorId, 1);
            $exists = empty($logs) ? 0 : 1;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array('exists' => $exists)));
    }

    // ##Nilesh@27112026##- - Read-only page of IF block condition activity logs for one workflow connector
    public function ifBlockConditionActivityLog($workflowId, $connectorId)
    {
        $workflowId = (int) $workflowId;
        $connectorId = (int) $connectorId;
        if ($workflowId <= 0 || $connectorId <= 0) {
            show_404();
            return;
        }

        $this->UrlAccessModel->validateFormAccess($workflowId);
        $logs = $this->ifBlockConditionActivityLogRows($workflowId, $connectorId, 200);
        $parsedLogs = array();
        foreach ($logs as $log) {
            $parsedLogs[] = array(
                'created_at' => (string) $log->created_at,
                'user_name' => $this->ifBlockActivityUserName($log),
                'action' => $this->ifBlockActivityActionLabel($log->log_type),
                'parsed' => $this->parseIfBlockActivityDetail((string) $log->additional_data),
                'raw' => (string) $log->additional_data,
            );
        }
        $questionNames = $this->ifBlockLogQuestionNames($parsedLogs);
        $userNames = $this->ifBlockLogUserNames($parsedLogs);
        $rows = array();
        foreach ($parsedLogs as $item) {
            $rows[] = array(
                'created_at' => $item['created_at'],
                'user_name' => $item['user_name'],
                'action' => $item['action'],
                'detail' => $this->ifBlockActivityDetailView($item['parsed'], $item['raw'], $questionNames, $userNames),
            );
        }

        $this->load->view('form_via_form/work_flow/work_flow_if_block_activity_log', array(
            'fvf_main_form_id' => $workflowId,
            'connector_id' => $connectorId,
            'rows' => $rows,
        ));
    }

    // ##Nilesh@27112026##- - Read the workflow id stored on an IF block condition
    private function ifBlockWorkflowIdByUniqueId($uniqueId)
    {
        $uniqueId = (int) $uniqueId;
        if ($uniqueId <= 0) {
            return 0;
        }

        $row = $this->db->select('form_id')
            ->from('form_via_form_if_blocks')
            ->where('unique_id', $uniqueId)
            ->limit(1)
            ->get()
            ->row();
        if (!$row || $row->form_id === null || $row->form_id === '') {
            return 0;
        }

        return (int) $row->form_id;
    }

    // ##Nilesh@27112026##- - Write an IF block condition activity log using the workflow id as table_id
    private function logIfBlockConditionActivity($action, $workflowId, $logType, $additionalData, $existingEntry)
    {
        $workflowId = (int) $workflowId;
        if ($workflowId <= 0) {
            return;
        }

        $logData = array(
            'action' => $action,
            'table_name' => 'form_via_form_if_blocks',
            'table_id' => $workflowId,
            'log_type' => $logType,
            'additional_data' => $additionalData,
            'existing_entry' => $existingEntry,
        );
        $this->ActivityLogModel->log_activity($logData);
    }

    // ##Nilesh@27112026##- - Store activity log when IF block conditions are added
    private function logIfBlockConditionInsert($workflowId, $uniqueId, $connectorId, $operator, $ifBlockUsers, $conditions)
    {
        $workflowId = (int) $workflowId;
        $uniqueId = (int) $uniqueId;
        if ($workflowId <= 0 || $uniqueId <= 0 || empty($conditions)) {
            return;
        }

        $operatorText = is_string($operator) ? $operator : '';
        $snapshot = json_encode(array(
            'workflow_id' => $workflowId,
            'unique_id' => $uniqueId,
            'connector_id' => (int) $connectorId,
            'operator' => $operatorText,
            'if_block_users' => $ifBlockUsers,
            'conditions' => $conditions,
        ));
        $additional = 'workflow_id = ' . $workflowId
            . ', unique_id = ' . $uniqueId
            . ', connector_id = ' . (int) $connectorId
            . ', operator = ' . $operatorText;
        if ($snapshot !== false) {
            $additional .= ', conditions = ' . $snapshot;
        }

        $this->logIfBlockConditionActivity(
            'insert',
            $workflowId,
            'if_block_condition_insert',
            $additional,
            null
        );
    }

    // ##Nilesh@27112026##- - Store activity log when IF block condition users are updated
    private function logIfBlockUserUpdate($existingRow, $newUsers)
    {
        if (!$existingRow) {
            return;
        }

        $workflowId = (int) $existingRow->form_id;
        $previousUsers = (string) $existingRow->if_block_users;
        $newUsers = (string) $newUsers;
        if ($previousUsers === $newUsers) {
            return;
        }

        $existingEntry = json_encode(array(
            'id' => (int) $existingRow->id,
            'unique_id' => (int) $existingRow->unique_id,
            'workflow_id' => $workflowId,
            'question_id' => (int) $existingRow->question_id,
            'answer_value' => (string) $existingRow->answer_value,
            'operator' => (string) $existingRow->operator,
            'connector_id' => (int) $existingRow->connector_id,
            'if_block_users' => $previousUsers,
        ));
        if ($existingEntry === false) {
            $existingEntry = null;
        }

        $additional = 'workflow_id = ' . $workflowId
            . ', unique_id = ' . (int) $existingRow->unique_id
            . ', id = ' . (int) $existingRow->id
            . ', question_id = ' . (int) $existingRow->question_id
            . ', answer_value = ' . (string) $existingRow->answer_value
            . ', if_block_users = ' . $newUsers;

        $this->logIfBlockConditionActivity(
            'update',
            $workflowId,
            'if_block_condition_update',
            $additional,
            $existingEntry
        );
    }

    // ##Nilesh@27112026##- - Load IF block condition activity logs for one workflow connector
    private function ifBlockConditionActivityLogRows($workflowId, $connectorId, $limit)
    {
        $workflowId = (int) $workflowId;
        $connectorId = (int) $connectorId;
        $limit = (int) $limit;
        if ($workflowId <= 0 || $connectorId <= 0 || $limit <= 0) {
            return array();
        }

        $uniqueIds = $this->ifBlockUniqueIdsForConnector($workflowId, $connectorId);
        $this->db->select('activity_log.user_id, activity_log.log_type, activity_log.additional_data, activity_log.created_at, users.firstname, users.lastname');
        $this->db->from('activity_log');
        $this->db->join('users', 'users.user_id = activity_log.user_id', 'left');
        $this->db->where('activity_log.table_name', 'form_via_form_if_blocks');
        $this->db->where_in('activity_log.log_type', array(
            'if_block_condition_insert',
            'if_block_condition_update',
            'if_block_condition_delete',
        ));
        $this->applyIfBlockActivityLogFilter($workflowId, $connectorId, $uniqueIds);
        $this->db->order_by('activity_log.id', 'DESC');
        $this->db->limit($limit);

        return $this->db->get()->result();
    }

    // ##Nilesh@27112026##- - Condition groups saved on this IF block connector, including soft-deleted rows
    private function ifBlockUniqueIdsForConnector($workflowId, $connectorId)
    {
        $rows = $this->db->select('unique_id')
            ->from('form_via_form_if_blocks')
            ->where('form_id', (int) $workflowId)
            ->where('connector_id', (int) $connectorId)
            ->get()
            ->result();

        $uniqueIds = array();
        foreach ($rows as $row) {
            $uniqueId = (int) $row->unique_id;
            if ($uniqueId > 0) {
                $uniqueIds[$uniqueId] = $uniqueId;
            }
        }

        return array_values($uniqueIds);
    }

    // ##Nilesh@27112026##- - Match activity logs to this workflow and IF block connector
    private function applyIfBlockActivityLogFilter($workflowId, $connectorId, $uniqueIds)
    {
        $connectorPattern = 'connector_id = ' . (int) $connectorId . '([^0-9]|$)';
        $this->db->group_start();
        $this->db->group_start();
        $this->db->where('activity_log.table_id', (int) $workflowId);
        $this->db->group_start();
        $this->db->where('activity_log.additional_data REGEXP ' . $this->db->escape($connectorPattern), null, false);
        if (!empty($uniqueIds)) {
            $uniquePattern = 'unique_id = (' . implode('|', $uniqueIds) . ')([^0-9]|$)';
            $this->db->or_where('activity_log.additional_data REGEXP ' . $this->db->escape($uniquePattern), null, false);
        }
        $this->db->group_end();
        $this->db->group_end();
        if (!empty($uniqueIds)) {
            $this->db->or_group_start();
            $this->db->where('activity_log.log_type', 'if_block_condition_delete');
            $this->db->where_in('activity_log.table_id', $uniqueIds);
            $this->db->group_end();
        }
        $this->db->group_end();
    }

    // ##Nilesh@27112026##- - Person name stored with the activity log
    private function ifBlockActivityUserName($log)
    {
        $name = trim((string) $log->firstname . ' ' . (string) $log->lastname);
        if ($name !== '') {
            return $name;
        }

        return (string) (int) $log->user_id;
    }

    // ##Nilesh@27112026##- - Turn a stored IF block log into readable fields
    private function parseIfBlockActivityDetail($detail)
    {
        $json = null;
        $prefix = $detail;
        $jsonStart = strpos($detail, '{');
        if ($jsonStart !== false) {
            $decoded = json_decode(substr($detail, $jsonStart), true);
            if (is_array($decoded)) {
                $json = $decoded;
                $prefix = substr($detail, 0, $jsonStart);
            }
        }
        $conditionsMarker = ', conditions =';
        $conditionsPos = strpos($prefix, $conditionsMarker);
        if ($conditionsPos !== false) {
            $prefix = substr($prefix, 0, $conditionsPos);
        }

        $fields = $this->ifBlockLogPrefixFields($prefix);
        $operator = $this->ifBlockLogOperator($json, $fields);
        $userIds = $this->ifBlockLogUserIds($json, $fields);

        return array(
            'operator' => $operator,
            'user_ids' => $userIds,
            'conditions' => $this->ifBlockLogConditions($json, $fields, $operator),
            'unique_id' => $this->ifBlockLogUniqueId($json, $fields),
        );
    }

    // ##Nilesh@27112026##- - Read key values from an IF block log without splitting inside the answer
    private function ifBlockLogPrefixFields($prefix)
    {
        $keys = array('workflow_id', 'unique_id', 'connector_id', 'operator', 'id', 'question_id', 'answer_value', 'if_block_users');
        $fields = array();
        foreach ($keys as $key) {
            $marker = $key . ' = ';
            $start = strpos($prefix, $marker);
            if ($start === false) {
                continue;
            }
            $valueStart = $start + strlen($marker);
            $next = strlen($prefix);
            foreach ($keys as $other) {
                if ($other === $key) {
                    continue;
                }
                $otherPos = strpos($prefix, ', ' . $other . ' = ', $valueStart);
                if ($otherPos !== false && $otherPos < $next) {
                    $next = $otherPos;
                }
            }
            $fields[$key] = trim(substr($prefix, $valueStart, $next - $valueStart));
        }

        return $fields;
    }

    private function ifBlockLogOperator($json, $fields)
    {
        if (is_array($json) && isset($json['operator']) && is_string($json['operator'])) {
            return $json['operator'];
        }
        if (isset($fields['operator'])) {
            return (string) $fields['operator'];
        }

        return '';
    }

    private function ifBlockLogUserIds($json, $fields)
    {
        $userSource = '';
        if (is_array($json) && isset($json['if_block_users'])) {
            $userSource = (string) $json['if_block_users'];
        } elseif (isset($fields['if_block_users'])) {
            $userSource = (string) $fields['if_block_users'];
        }

        $userIds = array();
        foreach (explode(',', $userSource) as $userId) {
            $userId = (int) trim($userId);
            if ($userId > 0) {
                $userIds[$userId] = $userId;
            }
        }

        return array_values($userIds);
    }

    private function ifBlockLogConditions($json, $fields, $operator)
    {
        if (is_array($json) && isset($json['conditions']) && is_array($json['conditions'])) {
            return $this->ifBlockLogConditionsFromJson($json['conditions']);
        }
        if (!isset($fields['question_id']) && !isset($fields['answer_value'])) {
            return array();
        }

        return array(array(
            'question_id' => isset($fields['question_id']) ? (int) $fields['question_id'] : 0,
            'form_type' => '',
            'answer' => isset($fields['answer_value']) ? (string) $fields['answer_value'] : '',
            'operator' => $operator,
        ));
    }

    private function ifBlockLogConditionsFromJson($conditions)
    {
        $rows = array();
        foreach ($conditions as $condition) {
            if (!is_array($condition)) {
                continue;
            }
            $rows[] = array(
                'question_id' => isset($condition['question_id']) ? (int) $condition['question_id'] : 0,
                'form_type' => isset($condition['left_form_type']) ? (string) $condition['left_form_type'] : '',
                'answer' => isset($condition['answer_value']) ? (string) $condition['answer_value'] : '',
                'operator' => isset($condition['operator']) ? (string) $condition['operator'] : '',
            );
        }

        return $rows;
    }

    private function ifBlockLogUniqueId($json, $fields)
    {
        if (isset($fields['unique_id'])) {
            return (int) $fields['unique_id'];
        }
        if (is_array($json) && isset($json['unique_id'])) {
            return (int) $json['unique_id'];
        }

        return 0;
    }

    // ##Nilesh@27112026##- - Question names for the activity log detail
    private function ifBlockLogQuestionNames($parsedLogs)
    {
        $mainIds = array();
        $subIds = array();
        foreach ($parsedLogs as $item) {
            foreach ($item['parsed']['conditions'] as $condition) {
                $questionId = (int) $condition['question_id'];
                if ($questionId <= 0) {
                    continue;
                }
                if ((string) $condition['form_type'] === '2') {
                    $subIds[$questionId] = $questionId;
                    continue;
                }
                $mainIds[$questionId] = $questionId;
            }
        }

        $names = array();
        $this->ifBlockLogFillQuestionNames($names, 'main', 'form_via_form_main_fields', 'fvf_main_field_id', 'fvf_main_field_name', $mainIds);
        $this->ifBlockLogFillQuestionNames($names, 'sub', 'form_via_form_sub_fields', 'fvf_sub_field_id', 'fvf_sub_field_name', $subIds);

        return $names;
    }

    private function ifBlockLogFillQuestionNames(&$names, $typeKey, $table, $idColumn, $nameColumn, $ids)
    {
        if ($ids === array()) {
            return;
        }

        $rows = $this->db->select($idColumn . ', ' . $nameColumn)
            ->from($table)
            ->where_in($idColumn, array_values($ids))
            ->get()
            ->result();
        foreach ($rows as $row) {
            $names[$typeKey . '_' . (int) $row->$idColumn] = (string) $row->$nameColumn;
        }
    }

    // ##Nilesh@27112026##- - User names assigned on the logged IF block condition
    private function ifBlockLogUserNames($parsedLogs)
    {
        $ids = array();
        foreach ($parsedLogs as $item) {
            foreach ($item['parsed']['user_ids'] as $userId) {
                $userId = (int) $userId;
                if ($userId > 0) {
                    $ids[$userId] = $userId;
                }
            }
        }
        if ($ids === array()) {
            return array();
        }

        $rows = $this->db->select('user_id, firstname, lastname')
            ->from('users')
            ->where_in('user_id', array_values($ids))
            ->get()
            ->result();
        $names = array();
        foreach ($rows as $row) {
            $names[(int) $row->user_id] = trim((string) $row->firstname . ' ' . (string) $row->lastname);
        }

        return $names;
    }

    private function ifBlockLogUserLabel($userIds, $userNames)
    {
        $labels = array();
        foreach ($userIds as $userId) {
            $userId = (int) $userId;
            if ($userId <= 0) {
                continue;
            }
            if (isset($userNames[$userId]) && $userNames[$userId] !== '') {
                $labels[] = $userNames[$userId];
                continue;
            }
            $labels[] = (string) $userId;
        }

        return implode(', ', $labels);
    }

    private function ifBlockLogQuestionLabel($condition, $questionNames)
    {
        $questionId = (int) $condition['question_id'];
        if ($questionId <= 0) {
            return '';
        }
        $subKey = 'sub_' . $questionId;
        $mainKey = 'main_' . $questionId;
        if ((string) $condition['form_type'] === '2' && isset($questionNames[$subKey]) && $questionNames[$subKey] !== '') {
            return $questionNames[$subKey];
        }
        if (isset($questionNames[$mainKey]) && $questionNames[$mainKey] !== '') {
            return $questionNames[$mainKey];
        }
        if (isset($questionNames[$subKey]) && $questionNames[$subKey] !== '') {
            return $questionNames[$subKey];
        }

        return 'Question #' . $questionId;
    }

    // ##Nilesh@27112026##- - Readable detail for one IF block activity log row
    private function ifBlockActivityDetailView($parsed, $raw, $questionNames, $userNames)
    {
        $conditions = array();
        foreach ($parsed['conditions'] as $condition) {
            $conditions[] = array(
                'question' => $this->ifBlockLogQuestionLabel($condition, $questionNames),
                'answer' => (string) $condition['answer'],
                'operator' => (string) $condition['operator'],
            );
        }

        $uniqueId = (int) $parsed['unique_id'];
        $operator = (string) $parsed['operator'];
        $users = $this->ifBlockLogUserLabel($parsed['user_ids'], $userNames);
        $showRaw = $conditions === array() && $uniqueId <= 0 && $operator === '' && $users === '';

        return array(
            'unique_id' => $uniqueId,
            'operator' => $operator,
            'users' => $users,
            'conditions' => $conditions,
            'raw' => $showRaw ? $raw : '',
        );
    }

    // ##Nilesh@27112026##- - Label for an IF block condition activity log row
    private function ifBlockActivityActionLabel($logType)
    {
        if ($logType === 'if_block_condition_insert') {
            return 'Added';
        }
        if ($logType === 'if_block_condition_update') {
            return 'Updated';
        }
        if ($logType === 'if_block_condition_delete') {
            return 'Deleted';
        }

        return '';
    }

    private function redirectToIfBlockList()
    {
        $formId = (int) $this->input->post('fvf_main_form_id');
        $connectorId = $this->input->post('connector_id');
        $iconclick = $this->input->post('iconclick');
        $nextConnectorId = $this->input->post('next_connector_id');

        if ($formId <= 0) {
            $referer = $this->input->server('HTTP_REFERER');
            if (!empty($referer)) {
                redirect($referer);
                return;
            }
            redirect('admin/dashboard');
            return;
        }

        if ($iconclick === null || $iconclick === '') {
            $iconclick = 'ifblock';
        }

        $query = array(
            'iconclick' => $iconclick,
            'connector_id' => $connectorId,
        );
        if ($nextConnectorId !== null && $nextConnectorId !== '') {
            $query['next_connector_id'] = $nextConnectorId;
        }

        redirect('admin/formviaform/workflow/ifblock/list/' . $formId . '?' . http_build_query($query));
    }

}

?>