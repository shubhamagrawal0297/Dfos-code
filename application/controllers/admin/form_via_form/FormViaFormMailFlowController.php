<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormMailFlowController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMailFlowModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormReportModel');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
    }
    
    public function fvmFlowAssign($fvf_main_form_id)
    {
        $id = $this->input->get("id");
        if($id){
            $editdata = $this->Sitefunction->getIdWiseData("form_via_form_main_field_options","fvf_main_field_option_id",$id);
            $data['edit_data'] = $editdata;
            $data['id'] = $id;
        }

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $questionlist = $this->FormViaFormMailFlowModel->getQuestionListAssignReportFlow($array_arg);
        $data['questionlist'] = $questionlist;
        $userlist = $this->FormViaFormMailFlowModel->getAssignReportUsersList($array_arg);
        $data['userlist'] = $userlist;
        $listdata = $this->FormViaFormMailFlowModel->getReportFlowList($fvf_main_form_id);
        $data['listdata'] = $listdata;
        $data['fvf_main_form_id'] = $fvf_main_form_id;

        /* -------- Area report flow ----------- */
        $area_reports = $this->FormViaFormMailFlowModel->getReportFlowAreaList($fvf_main_form_id,"main");
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        $form_areas = $this->FormViaFormMailFlowModel->getFormAreaList($formdata->fvf_main_areas);
        $data['area_reports'] = $area_reports;
        $data['formdata'] = $formdata;
        $data['form_areas'] = $form_areas;
        $data['form_type'] = "main";
        $data['form_id'] = $fvf_main_form_id;

        $this->load->view("form_via_form/report_flow/report_flow_assign",$data);
    }

    public function QuestionOptionListAjax(){
        $fvf_main_field_id = $this->input->get("fvf_main_field_id");
        if($fvf_main_field_id){
            $questionlist = $this->FormViaFormMailFlowModel->getQuestionAnsOptions($fvf_main_field_id);
            print_r(json_encode($questionlist));
        }
    }

    public function fvmFlowAssignStore()
    {
        $report_usersids = $this->input->post("report_usersids");
        $fvf_main_field_id = $this->input->post("fvf_main_field_id");
        $fvf_main_field_option_id = $this->input->post("fvf_main_field_option_id");
        
        $id = $this->input->post("id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if(!$report_usersids || !$fvf_main_field_id || !$fvf_main_field_option_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_field_id"=>$fvf_main_field_id,"id"=>$id);
        $alreadycheck = $this->FormViaFormMailFlowModel->checkAlreadyReportFlow($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
            redirect("admin/formviaform/question/reportflow/".$fvf_main_form_id);
        }

        $report_usersids = implode(',', $report_usersids);
        $array_update = array("report_usersids"=>$report_usersids);
        $updated = $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$fvf_main_field_option_id,$array_update);

        if(!$updated){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect("admin/formviaform/question/reportflow/".$fvf_main_form_id);
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }

    public function fvmFlowDelete($option_id)
    {
        $array_update = array("report_usersids"=>"");
        $updated = $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$option_id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function sendExcelReport()
    {
        $array_arg = array("report_usersids"=>"29","fvf_main_form_id"=>4,"fvf_main_audit_id"=>40);
        $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($array_arg);
    }

    // Sub form
    public function fvmFlowAssignSubform($fvf_sub_form_id)
    {   
        $id = $this->input->get("id");
        if($id){
            $editdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_field_options","fvf_sub_field_option_id",$id);
            $data['edit_data'] = $editdata;
            $data['id'] = $id;
        }

        $array_arg = array("fvf_sub_form_id"=>$fvf_sub_form_id);
        $questionlist = $this->FormViaFormMailFlowModel->getQuestionListSubFormAssignReportFlow($array_arg);
        $data['questionlist'] = $questionlist;
        $userlist = $this->FormViaFormMailFlowModel->getAssignReportUsersListSubform($array_arg);
        $data['userlist'] = $userlist;
        $listdata = $this->FormViaFormMailFlowModel->getReportFlowListSubForm($fvf_sub_form_id);
        $data['listdata'] = $listdata;
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id);
        $data['main_formdata'] = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_fields","fvf_main_form_id",$mainformdata->fvf_main_form_id);
        $data['fvf_sub_form_id'] = $fvf_sub_form_id;

        /* -------- Area report flow ----------- */
        $area_reports = $this->FormViaFormMailFlowModel->getReportFlowAreaList($fvf_main_form_id,"sub");
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id);
        $form_areas = $this->FormViaFormMailFlowModel->getFormAreaList($formdata->fvf_sub_areas);
        $data['area_reports'] = $area_reports;
        $data['formdata'] = $formdata;
        $data['form_areas'] = $form_areas;
        $data['form_type'] = "sub";
        $data['form_id'] = $fvf_sub_form_id;
        
        $this->load->view("form_via_form/report_flow/report_flow_assign_subform",$data);
    }

    public function QuestionOptionListAjaxSubform(){
        $fvf_sub_field_id = $this->input->get("fvf_sub_field_id");
        if($fvf_sub_field_id){
            $questionlist = $this->FormViaFormMailFlowModel->getQuestionAnsOptionsSubform($fvf_sub_field_id);
            print_r(json_encode($questionlist));
        }
    }

    public function fvmFlowAssignStoreSubform()
    {
        $report_usersids = $this->input->post("report_usersids");
        $fvf_sub_field_id = $this->input->post("fvf_sub_field_id");
        $fvf_sub_field_option_id = $this->input->post("fvf_sub_field_option_id");

        $main_form_question = implode(',', $this->input->post("main_form_question"));
        
        $id = $this->input->post("id");
        $fvf_sub_form_id = $this->input->post("fvf_sub_form_id");

        if(!$report_usersids || !$fvf_sub_field_id || !$fvf_sub_field_option_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_arg = array("fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_field_id"=>$fvf_sub_field_id,"id"=>$id);
        $alreadycheck = $this->FormViaFormMailFlowModel->checkAlreadyReportFlowSubform($array_arg);
        
        if($alreadycheck){
            $this->session->set_flashdata('error', 'You have already assigned report flow for this form.Please delete existing flow if you want to assign new flow');
            redirect("admin/formviaform/question/reportflow/subform/".$fvf_sub_form_id);
        }

        $report_usersids = implode(',', $report_usersids);
        $array_update = array("report_usersids"=>$report_usersids,"report_mainformquestions"=>$main_form_question);
        $updated = $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$fvf_sub_field_option_id,$array_update);

        if(!$updated){
            $this->session->set_flashdata('error', 'Assign error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        redirect("admin/formviaform/question/reportflow/subform/".$fvf_sub_form_id);
        $this->session->set_flashdata('success', 'Successfully assigned.');
    }

    public function fvmFlowDeleteSubform($option_id)
    {
        $array_update = array("report_usersids"=>"");
        $updated = $this->Sitefunction->updateData("form_via_form_sub_field_options","fvf_sub_field_option_id",$option_id,$array_update);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function sendExcelReportSubform()
    {
        $array_arg = array("report_usersids"=>"27","fvf_sub_form_id"=>289,"fvf_sub_audit_id"=>149,"fvf_main_audit_id"=>183);
        $this->FormViaFormMailFlowModel->sendReportToMailFlowUserSubform($array_arg);
    }

    /* Area level report flow */
    public function fvfmAreaFlowStore(){
        $form_id = $this->input->post("form_id");
        $form_type = $this->input->post("form_type");
        $area_id = $this->input->post("area_id");
        $user_ids = $this->input->post("user_ids");

        if(!$user_ids || !$area_id || !$form_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $array_check = array("form_id"=>$form_id,"area_id"=>$area_id,"form_type"=>$form_type);
        $is_already = $this->Sitefunction->fetchData("form_via_form_reportflow_area",$array_check);

        $url_call = $form_type == "main" ? "admin/formviaform/question/reportflow/".$form_id."?tab=2" : "admin/formviaform/question/reportflow/subform/".$form_id."?tab=2";

        if($is_already){
            $this->session->set_flashdata('error', 'Area flow already exists.');
            redirect($url_call);
        }

        $user_ids_imp = implode(',', $user_ids);

        $insert_flow = array(
            "form_id"=>$form_id,
            "form_type"=>$form_type,
            "area_id"=>$area_id,
            "user_ids"=>$user_ids_imp,
            "created_at"=>CURRENT_DATETIME
        );

        $inserted = $this->Sitefunction->insertData("form_via_form_reportflow_area",$insert_flow);

        $this->session->set_flashdata('success', 'Area flow assigned.');
        redirect($url_call);
    }
    public function fvfmAreaFlowDelete($id){
        $this->Sitefunction->deleteData("form_via_form_reportflow_area","id",$id);
        $this->session->set_flashdata('success', 'Deleted success');
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>