<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ChangePreviewController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
    }

    public function formViaFormFieldMainOrderChange($fvf_main_form_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['main_form_data'] = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id" => $fvf_main_form_id),"fvf_main_form_name")[0] ?? "";

        //$data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_main_form_id" => $fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_section_id,fvf_section_name,order_sequence,fvf_main_form_id","order_sequence","asc");//@kiran@12052025
        //@kiran@12052025 - Bug - Hero - While cloning check sheet, sequence of sections is getting changed
        $section_data = $this->db->select('fvf_section_id,fvf_section_name,order_sequence,fvf_main_form_id')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id',$fvf_main_form_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        $data['section_data'] = $section_data;
        //end@kiran

        // echo '<pre>';print_r($data);exit;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){ 
            $this->load->view('form_via_form/change_preview/change_preview_new', $data);
        } else {
            $this->load->view('form_via_form/change_preview/change_preview',$data);
        }
        
    }

    public function getQuestionsBySection($section_id, $mainForm_id) {
        
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($mainForm_id);

        $redirect = $this->input->get('redirect'); //Back button url;
        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$section_id),"fvf_section_name")[0] ?? "";
        //$data['questions'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_section_id"=>$section_id, "deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_section_id,fvf_main_form_id,fvf_main_field_type,fvf_main_field_name,order_sequence","order_sequence","asc"); // Fetch questions based on section ID//@kiran@13052025-line commmented
        //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
        $questions = $this->db->select('fvf_main_field_id,fvf_section_id,fvf_main_form_id,fvf_main_field_type,fvf_main_field_name,order_sequence')
            ->from('form_via_form_main_fields')
            ->where('fvf_section_id',$section_id)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        $data['questions'] = $questions;
        //end@kiran
        
        $data['fvf_main_form_id'] = $mainForm_id;
        //@kiran@10092024 - Bug :- change preview button in question list screen not working 
        $data['redirect'] = $redirect ? urldecode($redirect) : site_url().'admin/formviaform/main/field/orderchange/new/'.$mainForm_id;
        // Load the view that displays the questions
        // echo '<pre>';print_r($data);exit;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){ 
            $this->load->view('form_via_form/change_preview/section_questions_new', $data);
        } else {
            $this->load->view('form_via_form/change_preview/section_questions', $data);
        }
    }

    //@mitesh@28112025#QuestionScreenCustomizedUI
    public function customizedQuestionUi($section_id, $mainForm_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($mainForm_id);

        $redirect = $this->input->get('redirect'); //Back button url;
        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$section_id),"fvf_section_name,fvf_section_id")[0] ?? "";
        
        //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
        $questions = $this->db->select('fvf_main_field_id,fvf_section_id,fvf_main_form_id,fvf_main_field_type,fvf_main_field_name,order_sequence,customized_question_view,customized_question_ui_value')
            ->from('form_via_form_main_fields')
            ->where('fvf_section_id',$section_id)
            ->where('is_repeat_question',"!=",1)
            ->where('deleted_at','0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();
        $data['questions'] = $questions;
        //end@kiran
        
        $data['fvf_main_form_id'] = $mainForm_id;
        //@kiran@10092024 - Bug :- change preview button in question list screen not working 
        $data['redirect'] = $redirect ? urldecode($redirect) : site_url().'admin/formviaform/main/field/orderchange/new/'.$mainForm_id;
        // Load the view that displays the questions
        // echo '<pre>';print_r($data);exit;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){ 
            $this->load->view('form_via_form/change_preview/customized_question_ui', $data);
        } else {
            $this->load->view('form_via_form/change_preview/customized_question_ui', $data);
        }
    }

    function saveData()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        if(isset($_POST['customized_question_ui_value']) && is_array($_POST['customized_question_ui_value']))
        {
            $postData = $_POST['customized_question_ui_value'];
            foreach($postData as $questionId => $questionValue)
            {
                $updateData['updated_at'] = CURRENT_DATETIME;
                $updateData['customized_question_view'] = 1;
                $updateData['customized_question_ui_value'] = $questionValue;
                $this->Sitefunction->updateForMainFieldsData("form_via_form_main_fields", "fvf_main_field_id", $questionId, $updateData);
            }

            $this->session->set_flashdata('success', 'Custom Questoin UI Changed Successfully.');
        }
        else
        {
            $this->session->set_flashdata('success', 'Something went wrong! Please try again');
        }
        $formId = (int) $this->input->post('fvf_main_form_id');
        $sectionId = (int) $this->input->post('fvf_section_id');
        $fallback = ($formId > 0 && $sectionId > 0)
            ? 'admin/formviaform/main/field/customized-ui/' . $sectionId . '/' . $formId
            : 'admin/formviaform/gui/flow';
        redirect_back($fallback);
    }

    function clearAllUiOptions($sectionId)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $updateData['updated_at'] = CURRENT_DATETIME;
        $updateData['customized_question_view'] = 0;
        $updateData['customized_question_ui_value'] = "";
        $this->Sitefunction->updateForMainFieldsData("form_via_form_main_fields", "fvf_section_id", $sectionId, $updateData);
        $this->session->set_flashdata('success', 'Custom Questoin UI Changed Cleared Successfully.');
        $formId = (int) $this->input->get('fvf_main_form_id');
        $fallback = ($formId > 0)
            ? 'admin/formviaform/main/field/customized-ui/' . (int) $sectionId . '/' . $formId
            : 'admin/formviaform/gui/flow';
        redirect_back($fallback);
    }
}

?>