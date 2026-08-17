<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class TabularController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        $this->load->model("FormViaFormMainModel");
        $this->load->model('FormViaFormReportModel');
        $this->load->model('FormViaFormDashboardModel');
    }

    public function tabularReport(){
    	$company_id = !empty($this->input->get('company_id')) ? $this->input->get('company_id') : 36;
        $fvf_main_form_id = !empty($this->input->get('fvf_main_form_id')) ? $this->input->get('fvf_main_form_id') : 76;
        $this->data['postdata'] = $this->FormViaFormDashboardModel->getPoNumberList($fvf_main_form_id);
        if(!empty($this->data['postdata']) && $this->data['postdata'] != false){
            foreach ($this->data['postdata'] as $key => $row) {
                $this->data['postdata'][$key]->PartyName = $this->FormViaFormDashboardModel->getPartyName($company_id,$row->answer);
            }
        }
        $this->data['company_id'] = $company_id;
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
    	$this->load->view('form_via_form/tabular_report/report_list',$this->data);
    }
    public function tabularReportView($fvf_main_audit_id){

        $this->data['main_audit'] = $this->FormViaFormDashboardModel->getMainAuditDataReport($fvf_main_audit_id);

        $this->data['main_formdata'] = $this->FormViaFormDashboardModel->getMainFormDataReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));

        $this->data['sub_audits'] = $this->FormViaFormDashboardModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $this->load->view('form_via_form/tabular_report/report_list_view',$this->data);
    }
}