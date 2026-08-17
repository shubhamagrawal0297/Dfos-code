<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormDateWiseReportController extends CI_Controller {

    public function __construct()
    {

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('FormViaFormDateWiseReportModel');
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");
        
        /* Web view Report */
        $url_module_id = $this->input->get("module_id");
        $Authorization = $this->input->get("Authorization");
        $arg = array("module_id"=>$url_module_id,"Authorization"=>$Authorization);
        $is_web_view = $this->User->validateIsWebViewCall($arg);
        if(!$is_web_view){
            if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
                redirect("login",'refresh');
                die();
            }
        }
        /* end */

        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        $this->breakdown_module_id = 353;
        $this->maintance_module_id = 355;
        $this->mainform_field_problem_desc_id = 1059;
        $this->subform_closure_id = 340;
        $this->subform_closure_field_id = 1732;
        $this->subform_capa_id = 341;
        $this->subform_capa_field_id = 1737;
        $this->subform_closure_sparepart_field_id = 1734;
        $this->maintenance_option_name_label = "NOT OK";
    }

    public function reportAuditList(){
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"daily_audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $data['audit_list'] = $this->FormViaFormDateWiseReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));
        $this->load->view('form_via_form/report/report_datewise_audit_list',$data);
    }
    public function reportAuditView($fvf_main_form_id){
        $filter = $this->input->get('fromdate');
        if(!empty($filter)){
            $filter_date = $filter;
        }
        else
        {
            $filter_date = date('m-Y');
        }
        $data = $this->FormViaFormDateWiseReportModel->getReportAuditData(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id,"fvf_main_form_id" => $fvf_main_form_id,"filter_date" => $filter_date));
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        if(!empty($filter)){
            $this->load->view('form_via_form/report/report_datewise_audit_view_filter',$data);   
        }
        else
        {
            $this->load->view('form_via_form/report/report_datewise_audit_view',$data);
        }

    }
}