<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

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
    }

    public function formViaFormFieldMainOrderChange($fvf_main_form_id)
    {
        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if(!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['main_form_data'] = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id" => $fvf_main_form_id),"fvf_main_form_name")[0] ?? "";
        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_main_form_id" => $fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_section_id,fvf_section_name,order_sequence,fvf_main_form_id","order_sequence","asc");

        // echo '<pre>';print_r($data);exit;
        $this->load->view('form_via_form/change_preview/change_preview',$data);
    }

    public function getQuestionsBySection($section_id, $mainForm_id) {

        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if(!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End
        
        $redirect = $this->input->get('redirect'); //Back button url;
        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$section_id),"fvf_section_name")[0] ?? "";
        $data['questions'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_section_id"=>$section_id, "deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_section_id,fvf_main_form_id,fvf_main_field_type,fvf_main_field_name,order_sequence","order_sequence","asc"); // Fetch questions based on section ID
        $data['fvf_main_form_id'] = $mainForm_id;
        //@kiran@10092024 - Bug :- change preview button in question list screen not working 
        $data['redirect'] = $redirect ? urldecode($redirect) : site_url().'admin/formviaform/main/field/orderchange/new/'.$mainForm_id;
        // Load the view that displays the questions
        // echo '<pre>';print_r($data);exit;
        $this->load->view('form_via_form/change_preview/section_questions', $data);
    }
}

?>