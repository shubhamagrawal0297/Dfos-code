<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormEsgMonitoringReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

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
        
        $this->load->model('FormViaFormEsgMonitoringReportModel');
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
    }
    
    /* ESG Custom report start */

    public function esgCustomReport(){
        
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"esg_monitoring_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        
        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$this->module_id,"deleted_at"=>"0000-00-00 00:00:00","is_esg_form"=>1),"fvf_main_form_id,fvf_main_form_name");
        
        $fvf_main_form_id = $forms[0]->fvf_main_form_id;

        $rpt_clms = $this->FormViaFormEsgMonitoringReportModel->getEsgCustomReportColumns($fvf_main_form_id);

        $arg = array("form_id"=>$fvf_main_form_id,"rpt_clms"=>$rpt_clms,"fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCustomReportAudits($arg);

        $this->load->view("form_via_form/report/esg_custom/list",["rpt_clms"=>$rpt_clms,"audits"=>$audits,"forms"=>$forms,"fromdate"=>$fromdate,"todate"=>$todate]);
    }

    public function esgCustomReportFilter(){
        
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");

        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));

        $rpt_clms = $this->FormViaFormEsgMonitoringReportModel->getEsgCustomReportColumns($form_id);

        $arg = array("form_id"=>$form_id,"rpt_clms"=>$rpt_clms,"fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCustomReportAudits($arg);

        $this->load->view("form_via_form/report/esg_custom/list_filter",["audits"=>$audits,"rpt_clms"=>$rpt_clms]);
    }
    /* end */
    
    public function esgCompliedReport(){
        
        $type = $this->input->get("type") ?? 'ytd';
        if(date('m') > 3){
            $year = date('Y')."-".date('Y',strtotime('+1 year'));
        }
        else
        {
            $year = date('Y',strtotime('-1 year'))."-".date('Y');   
        }
        $months = $this->monthsAry($year);
        
        $year_list = $this->yearAry();
        
        if($type == 'yoy'){
            $months = $year_list;
        }

        $forms = $this->FormViaFormEsgMonitoringReportModel->mainForms(array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id));
        
        $fvf_main_form_id = $forms[0]->fvf_main_form_id;

        $rpt_clms = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportColumns($fvf_main_form_id);

        $arg_area = array("areas"=>$forms[0]->fvf_main_areas,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id);
        $areas = $this->FormViaFormEsgMonitoringReportModel->fetchFormAreas($arg_area);
        $selected_area_id = $areas[0]->area_id ?? 0;
        $arg = array("form_id"=>$fvf_main_form_id,"rpt_clms"=>$rpt_clms,"months"=>$months,"year"=>$year,"type"=>$type,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id);
        if($type == 'yoy'):
            $selected_area_id = '';
            $arg['form_areas'] = $areas;
            $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportYearly_New($arg);
        else:
            // $arg['area_id'] = $selected_area_id;
            $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportAudits_New($arg);
        endif;

        $this->load->view("form_via_form/report/esg_complied/list",["rpt_clms"=>$rpt_clms,"audits"=>$audits,"forms"=>$forms,"months"=>$months,"fvf_main_form_id"=>$fvf_main_form_id,"filterYear"=>$year,"type"=>$type,"year_list"=>$year_list,"areas"=>$areas,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id,"area_id"=>$selected_area_id]);
    }
    
    function monthsAry($year){
        $year_ex = explode("-",$year);
        $months = array();
        
        $less_than = 12;
        if($year_ex[0] == date('Y')){
            $less_than = date('m') == 4 ? date('m') : date('m')-1;
        }
        $year_ex[0] = substr( $year_ex[0], -2);
        for ($m=4; $m<=$less_than; $m++) {
            $key = ($m<10 ? "0".$m : $m)."-".$year_ex[0]; 
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[0];
        }
        
        $less_than2 = 3;
        if($year_ex[1] > date('Y')){
            $less_than2 = 0;
        }
        $year_ex[1] = substr( $year_ex[1], -2);
        for ($m=1; $m<=$less_than2; $m++) {
            $key = "0".$m."-".$year_ex[1];
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[1];
        }
        return $months;
    }
    function yearAry(){
        $year_new = array();
        for($i = date("Y")-10; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }

    public function esgCompliedReportFilter(){

        $area_id = $this->input->get("area_id");
        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");
        $year = $this->input->get("year");
        $type = $this->input->get("type");

        $months = $this->monthsAry($year);
        if($type == 'yoy'){
            $months = $this->yearAry();
        }

        $rpt_clms = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportColumns($form_id);

        $arg = array("form_id"=>$form_id,"rpt_clms"=>$rpt_clms,"months"=>$months,"year"=>$year,"type"=>$type,"area_id"=>$area_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id);
        if($type == 'yoy'):
            
            $forms = $this->FormViaFormEsgMonitoringReportModel->mainForms(array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id));
            $arg_area = array("areas"=>$forms[0]->fvf_main_areas,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id);
            $areas = $this->FormViaFormEsgMonitoringReportModel->fetchFormAreas($arg_area);
            $arg['form_areas'] = $areas;
            $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportYearly_New($arg);
        else:
            $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgCompliedReportAudits_New($arg);
        endif;

        $this->load->view("form_via_form/report/esg_complied/list_filter",["audits"=>$audits,"forms"=>$forms,"months"=>$months,"fvf_main_form_id"=>$form_id,"filterYear"=>$year,"area_id"=>$area_id,"type"=>$type,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_id"=>$this->module_id]);
    }

    public function esgAggregateReport(){
        
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"esg_aggregate_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end    

        $year_list = $this->yearAry();
        
        $rpt_clms = $this->FormViaFormEsgMonitoringReportModel->getEsgAggregateReportColumns($this->module_id);
        
        $arg = array("rpt_clms"=>$rpt_clms,"year_list"=>$year_list,"module_id"=>$this->module_id);
        $audits = $this->FormViaFormEsgMonitoringReportModel->getEsgAggregateReportAudits($arg);

        $this->load->view("form_via_form/report/esg_aggregate/list",["rpt_clms"=>$rpt_clms,"audits"=>$audits,"months"=>$year_list]);
    }

    public function freshSyncEsg()
    {
        $forms = $this->FormViaFormEsgMonitoringReportModel->mainForms(array("module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id));
        $form_id = $forms[0]->fvf_main_form_id;
        
        if(!$form_id){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->db->query("UPDATE form_via_form_main_audits SET is_hide_inserted = 0 WHERE is_hide_inserted = 1 AND fvf_main_form_id = ".$form_id." AND deleted_at = '0000-00-00 00:00:00'");

        $this->db->query("DELETE FROM form_via_form_main_audit_answers WHERE is_hide_question = 1 AND fvf_main_form_id = ".$form_id." AND deleted_at = '0000-00-00 00:00:00'");

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForDeleteCompany($form_id,'main_form_id');
        //end@mitesh@16122025#ProcessQueueForFvfCombined

        redirect($_SERVER['HTTP_REFERER']);
    }


    /*
    //@kiran@18082023 - Esg monitoring report sync options
    */
    public function esgSyncFresh(){
        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$this->module_id,"is_esg_form"=>1,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id")[0] ?? "";
        if(!$formData)redirect($_SERVER['HTTP_REFERER']);
        $this->db->query("UPDATE form_via_form_main_audits SET is_hide_inserted = 0 WHERE is_hide_inserted = 1 AND fvf_main_form_id = '".$formData->fvf_main_form_id."' AND deleted_at = '0000-00-00 00:00:00'");
        $this->db->query("DELETE FROM form_via_form_main_audit_answers WHERE is_hide_question = 1 AND fvf_main_form_id = '".$formData->fvf_main_form_id."' AND deleted_at = '0000-00-00 00:00:00'");
        $this->session->set_flashdata('success', 'All data fresh synced.');

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForDeleteCompany($formData->fvf_main_form_id,'main_form_id');
        //end@mitesh@16122025#ProcessQueueForFvfCombined
        
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function esgSyncMonthly(){
        
    }
    public function esgSyncYearly(){
        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$this->module_id,"is_esg_form"=>1,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id")[0] ?? false;
        if(!$formData)redirect($_SERVER['HTTP_REFERER']);

        $qnQuery = $this->db->query("SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$formData->fvf_main_form_id." AND is_hide_question != 1 AND deleted_at = '0000-00-00 00:00:00' ORDER BY order_sequence ASC");
        $questions = $qnQuery->num_rows() > 0 ? $qnQuery->result() : false;
        if(!$questions)redirect($_SERVER['HTTP_REFERER']);

        $areaQ = $this->db->query("SELECT department_id as area_id,department_name as area_name FROM departments WHERE deleted_at = '0000-00-00 00:00:00' AND status = 0 AND FIND_IN_SET('".$formData->module_id."',area_modules)");
        $areas = $areaQ->num_rows() > 0 ? $areaQ->result() : false;
        if(!$areas)redirect($_SERVER['HTTP_REFERER']);

        $this->load->model('FormViaFormAggregatorModel');
        $years = $this->FormViaFormAggregatorModel->yearAry();

        $delete_fl_year = "2018-2019";
        if($delete_fl_year):
            $this->db->where('fy_year', $delete_fl_year);
            $this->db->where('company_id', $this->company_id);
            $this->db->delete('form_via_form_report_esg_yearly');
        endif;

        foreach ($questions as $question) {
            foreach ($areas as $area) {
                foreach ($years as $year) {
                    $answer_res = $this->getAnswerForQuestion($question->fvf_main_field_id, $area->area_id, $year);
                    if (!$answer_res || $answer_res->answer == 0) {
                        continue;
                    }
                    $insert_ar = [
                        "area_id" => $area->area_id,
                        "question_id" => $question->fvf_main_field_id,
                        "company_id" => $company_id,
                        "fy_year" => $year,
                        "answer_year" => $answer_res->answer,
                        "created_at" => CURRENT_DATETIME
                    ];
                    $check_exits = $this->Sitefunction->fetchData(
                    "form_via_form_report_esg_yearly",["question_id" => $question->fvf_main_field_id,"fy_year" => $year,"area_id" => $area->area_id],"id")[0] ?? null;
                    if ($check_exits) {
                        $update_ar = ["answer_year" => $answer_res->answer];
                        $this->Sitefunction->updateData("form_via_form_report_esg_yearly","id",$check_exits->id,$update_ar);
                    } else {
                        $this->Sitefunction->insertData("form_via_form_report_esg_yearly",
                            $insert_ar);
                    }
                }
            }
        }
    }
    private function getAnswerForQuestion($question_id, $area_id, $year)
    {
        $year_ex = explode('-', $year);
        $year_start = $year_ex[0] . "-04-01";
        $year_end = $year_ex[1] . "-03-31";

        $year_filter = " AND (DATE(proxy_date) >= '$year_start' AND DATE(proxy_date) <= '$year_end')";
        
        $answer_q = $this->db->query("
            SELECT SUM(answer) as answer
            FROM form_via_form_main_audit_answers
            WHERE deleted_at = '0000-00-00 00:00:00'
                AND fvf_main_field_id = '$question_id'
                AND fvf_main_audit_id IN (
                    SELECT fvf_main_audit_id
                    FROM form_via_form_main_audits
                    WHERE deleted_at = '0000-00-00 00:00:00'
                        AND area_id = '$area_id'
                        $year_filter
                )
        ");

        return $answer_q->num_rows() > 0 ? $answer_q->row() : null;
    }

    /*-End Esg-sync */

}

?>