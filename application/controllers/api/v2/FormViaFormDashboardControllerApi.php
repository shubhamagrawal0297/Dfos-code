<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormDashboardControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('FormViaFormDashboardModel');
        $this->load->model('FormViaFormReportModel');
        $this->load->model('FormViaFormEsgMonitoringReportModel');
        $techfiles = array();
        // $this->company_id = $this->session->userdata('company_data')['company_id'];
    }
    public function dashboardCountList_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        if(empty($start_date) && empty($end_date)){
            if(empty($month) && empty($year)){
                $month = date('m');
                $year = date('Y');
            }
        }
        $location_id = $this->input->get("location_id");

        if(isset($start_date) && $start_date != '' && isset($end_date) && $end_date != ''){
            $start_date = date('Y-m-d',strtotime($start_date));
            $end_date = date('Y-m-d',strtotime($end_date));
        }else{
            $start_date = "";
            $end_date = "";
        }
        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
 //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"start_date"=>$start_date,"end_date"=>$end_date,"month"=>$month,"year"=>$year,"company_id"=>$decodedToken->company_id);

        // echo "<pre>";print_r($array_arg);exit();
        $total_submission = $this->FormViaFormDashboardModel->totalSubmission($array_arg);
        // if(!empty($total_submission) && $total_submission != false){
            if(isset($start_date) && $start_date != '' && isset($end_date) && $end_date != ''){
                $fromdate = date("Y-m-d", strtotime($start_date));
                $todate = date("Y-m-d", strtotime($end_date));
            }else if(isset($month) && $month != '' && isset($year) && $year != ''){
                $d=cal_days_in_month(CAL_GREGORIAN,$month,$year);
                $fromdate = date($year."-".$month."-01");
                $todate = date($year."-".$month."-".$d);
            }else{
                $fromdate = date("Y-m-d", strtotime("-1 month"));
                $todate = date("Y-m-d");
            }
            // if($_SERVER['REMOTE_ADDR'] == '124.123.16.138'){
            //     print_r($todate);
            //     echo $d;
            //         exit;
            // }

            $array_argform = array("company_id"=>$decodedToken->company_id,"module_id"=>$module_id);
            $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_argform);
            
            $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
            $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

            $array_argform = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
            $formaudits = $this->FormViaFormReportModel->closureReportFormAudits($array_argform);
            $formauditsAuditsTask = $this->FormViaFormReportModel->closureReportAuditsTask($array_argform);
            $array_argform = array("fvf_main_form_id"=>$form_id,"deleted_at"=>"0000-00-00 00:00:00");
            $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",$array_argform);
            $mtta_minit_subform = array();
            foreach ($formaudits as $key => $value) { 
                foreach ($subforms as $keyF => $value_form){
                    $array_argform = array("fvf_sub_form_id"=>$value_form->fvf_sub_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00","DATE(created_at) >="=>$fromdate,"DATE(created_at) <="=>$todate);
                    $subform_audit = $this->Sitefunction->fetchData("form_via_form_sub_audits",$array_argform);
                    $mtta = "";
                    if($subform_audit){
                        $seconds  = strtotime($subform_audit[0]->created_at) - strtotime($value->created_at);
                        $mtta = $this->Sitefunction->findDateDiffInMinutes($seconds);
                        $mtta_minit_subform[$value_form->fvf_sub_form_id][] = explode(' ', $mtta)[0];
                    }
                }
            }
            $mtta_minit = array();
            foreach ($formauditsAuditsTask as $key => $value) { 
                $lastclosedNc = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
                foreach ($subforms as $keyF => $value_form){
                    $array_arg_temp = array("fvf_sub_form_id"=>$value_form->fvf_sub_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00");
                    $subform_audit = $this->Sitefunction->fetchData("form_via_form_sub_audits",$array_arg_temp);

                    $mtta = "";
                    if($subform_audit){
                        $seconds  = strtotime($subform_audit[0]->created_at) - strtotime($lastclosedNc->task_completion_at);
                        $mtta = $this->Sitefunction->findDateDiffInMinutes($seconds);
                        $mtta_minit[$value_form->fvf_sub_form_id][] = explode(' ', $mtta)[0];
                    }
                }
            }
            // $subAuditList = $this->FormViaFormDashboardModel->subFormAudit($array_arg);
            $subformAuditList = $this->FormViaFormDashboardModel->subAuditCountList($array_arg);
            $subNotAuditList = $this->FormViaFormDashboardModel->subFormNotAudit($array_arg);
            // echo "<pre>";print_r($subNotAuditList);exit();
            $subformClosureAuditList = $this->FormViaFormDashboardModel->subFormclosureAudit($array_arg);
            $subTaskClosureAuditList = $this->FormViaFormDashboardModel->subFormclosureAudit($array_arg,"task_closure");
            if(!empty($subTaskClosureAuditList) && $subTaskClosureAuditList != false){
                foreach ($subTaskClosureAuditList as $tckey => $row) {
                    $array_arg['fvf_sub_form_id'] = $row->fvf_sub_form_id;
                    $mtta_minitform = $mtta_minit ? $mtta_minit[$row->fvf_sub_form_id] : array();
                    $avg = $mtta_minitform ? array_sum($mtta_minitform) / count($mtta_minitform) : "";
                    $subTaskClosureAuditList[$tckey]->total_audit = ($avg ? round($avg)." minutes" : "");
                }
            }
            if(!empty($subformClosureAuditList) && $subformClosureAuditList != false){
                $mtta_minit = array();
                // echo "<pre>";print_r($subformClosureAuditList);exit();
                foreach ($subformClosureAuditList as $mckey => $row) {
                    if(!empty($mtta_minit_subform) && !empty($mtta_minit_subform[$row->fvf_sub_form_id])){
                        $mtta_minitform = $mtta_minit_subform ? $mtta_minit_subform[$row->fvf_sub_form_id] : array();
                        $avg = $mtta_minitform ? array_sum($mtta_minitform) / count($mtta_minitform) : "";
                        $subformClosureAuditList[$mckey]->total_audit = ($avg ? round($avg)." minutes" : "");
                    }
                }
            }
            if(!empty($subNotAuditList)){
                foreach ($subNotAuditList as $key => $notaudit) {
                    $subNotAuditList[$key]->total_audit = $notaudit->total_main_audit - $notaudit->total_sub_audit;
                }
            }
            $data_optionList = $this->FormViaFormDashboardModel->getOptionAuditCount($array_arg);
            $data_optionsubList = $this->FormViaFormDashboardModel->getOptionAuditSubCount($array_arg);
            // echo "<pre>";print_r($subformClosureAuditList);exit();
            $subAuditList = array_merge($subformAuditList,$subNotAuditList,$subformClosureAuditList,$subTaskClosureAuditList,$data_optionList,$data_optionsubList);
        // }else{
        //     $subAuditList = array();
        // }
        // echo "<pre>";print_r($subAuditList);exit();
        $total_checksheet = $this->FormViaFormDashboardModel->getChecksheetCount($array_arg);

        $total_all_submition = $this->FormViaFormDashboardModel->totalSubmission($array_arg,false);
        $total_checkSheet_submission = !empty($total_submission) ? count($total_submission) : 0;
        if(!empty($total_checkSheet_submission) && $total_checkSheet_submission > 0  && !empty($total_checksheet) && $total_checksheet > 0){
            $group_count = ( $total_checkSheet_submission / $total_checksheet);
        }else{
            $group_count = 0;
        }

        $mainformsKpi = $this->FormViaFormDashboardModel->mainFormFieldKpi($array_arg);
        $subformsKpi = $this->FormViaFormDashboardModel->mainFormFieldKpi($array_arg,"subform");

        $area_schedule = $this->FormViaFormDashboardModel->getAreaSceduleCount($array_arg);
        $area_actual = $this->FormViaFormDashboardModel->areaAcutalAudit($array_arg);
        $resource_schedule = $this->FormViaFormDashboardModel->getResourceSceduleCount($array_arg);
        $resource_actual = $this->FormViaFormDashboardModel->resourceActualAudit($array_arg);


        // echo "<pre>";print_r($resource_actual);exit;

        $approvers_count = $this->FormViaFormDashboardModel->formViaFormApproverCount($array_arg);
        $notsubmitedsubform = $this->FormViaFormDashboardModel->subFormNotSubmited($array_arg);
        $not_assigne_task = $this->FormViaFormDashboardModel->formViaFormTaskStatusCount($array_arg);
        $padding_task = $this->FormViaFormDashboardModel->formViaFormTaskStatusCount($array_arg,"1");
        $completed_task = $this->FormViaFormDashboardModel->formViaFormTaskStatusCount($array_arg,"2");

        $nc_marked = $this->FormViaFormDashboardModel->formViaFormNCMarkedCount($array_arg,"1");

        $nc_rnc = $this->FormViaFormDashboardModel->formViaFormRNCCount($array_arg);
        $critical_nc = $this->FormViaFormDashboardModel->formViaFormCriticalNCCount($array_arg);
        $open_nc = $this->FormViaFormDashboardModel->formViaFormOpenNCCount($array_arg);
        $closed_nc = $this->FormViaFormDashboardModel->formViaFormClosedNCCount($array_arg);
        $nc_open_lastdays = $this->FormViaFormDashboardModel->formViaFormNCOpencount($array_arg);
        $submission_pending_approval = $this->FormViaFormDashboardModel->approvedStatusCount($array_arg,"0");
        $submission_approved = $this->FormViaFormDashboardModel->approvedStatusCount($array_arg,"1");
        $active_users = $this->FormViaFormDashboardModel->activeUserCount($array_arg);
        $approver_user = $this->FormViaFormDashboardModel->approverCount($array_arg);
        $mttaCount = $this->FormViaFormDashboardModel->DashboardMtta($array_arg);
        $mttrCount = $this->FormViaFormDashboardModel->DashboardMttr($array_arg);
        $mtbfCount = $this->FormViaFormDashboardModel->dashboardDetailedReportFormMachines($array_arg);
        $mainformSKU = $this->FormViaFormDashboardModel->mainFormSKU($array_arg);

        $subformSKU = $this->FormViaFormDashboardModel->subFormSKUCount($array_arg);
        $schedules_data = $this->FormViaFormDashboardModel->schedulingReportList($array_arg);
        // echo "<pre>";
        // echo $this->db->last_query();
        // echo "<br>";
        // print_r($schedules_data);exit();
        $openSubForm = $this->FormViaFormDashboardModel->subFormNotAuditCount($array_arg);
        $openSubFormList = $this->FormViaFormDashboardModel->getSubFormListNotAudit($array_arg);
        if(!empty($openSubFormList)){
            foreach ($openSubFormList as $key => $row) {
                $post = array("fvf_main_form_id"=>$row->fvf_main_form_id,"fvf_sub_form_id"=>$row->fvf_sub_form_id,"module_id"=>$module_id);
                $openSubFormList[$key]->formaudits = $this->FormViaFormDashboardModel->getMainFormAuditList($post);
                $openSubFormList[$key]->formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($post);
            }
        }
        $mtbf_avg = 0;
        $i_counter_val = 0;
        if(!empty($start_date) && !empty($end_date)){
            $startdate = date('d-m-Y',strtotime($start_date));
            $enddate = date('d-m-Y',strtotime($end_date));
        }else{
            if($month == date('m')){
                $startdate = date('d-m-Y',strtotime('01-'.$month.'-'.$year));
                $enddate = date('Y-m-d');
            }else{
                $startdate = date('d-m-Y',strtotime('01-'.$month.'-'.$year));
                $enddate = date('t-m-Y',strtotime($startdate));
            }
        }
        $total_days = $this->dateDifference($startdate,$enddate);
        $total_holidays = $this->listOfHoliday($startdate,$enddate);
        $no_of_days = ($total_days - $total_holidays);

        $machineHr = $this->FormViaFormDashboardModel->getMachineLastRow($module_id);
        $machine_hours = !empty($machineHr) && $machineHr->total_hours > 0 ? $machineHr->total_hours : 0;  

        $mtbf3 = $this->FormViaFormDashboardModel->mtbfAdvancedMachines($array_arg);
        $no_of_machine = !empty($mtbf3) ? count($mtbf3) : 0;

        $total_mttr = !empty($mttrCount) && $mttrCount != false ? $mttrCount : 0;
        $no_of_breackdown = !empty($total_submission) && $total_submission != false ? count($total_submission) : 0;

        $totalmtbf = (($machine_hours * $no_of_days) - $total_mttr);
        // echo $no_of_days;exit();

        // $totalmtbf = (($machine_hours * $no_of_machine * $no_of_days) - $total_mttr);
        $no_of_mtbf = 0;
        if($no_of_breackdown > 0 && $totalmtbf > 0){
            $no_of_mtbf = round($totalmtbf / $no_of_breackdown,2);
        }


        // echo "<pre>";print_r($machineHr);exit();
        if(!empty($mtbf3)){
            $total_mtbf = 0;
            foreach ($mtbf3 as $m_key => $m_row) {
                $array_arg = array("module_id"=>$module_id,"start_date"=>$start_date,"end_date"=>$end_date,"month"=>$month,"year"=>$year,"resource_id"=>$m_row->machine_id);
                $formaudits_mtbf = $this->FormViaFormDashboardModel->mtbfAdvancedAuditsMtbf($array_arg);
                $mtbf_avg = isset($formaudits_mtbf['avg']) ? $formaudits_mtbf['avg']['avg_value'] : 0;
                if($mtbf_avg > 0){
                    $total_mtbf = $total_mtbf + $mtbf_avg;
                    $i_counter_val++;
                }
                // echo '<pre>';print_r($formaudits_mtbf);exit();
            }
            $mtbf_avg = number_format($total_mtbf / $i_counter_val,2);
        }
        $mainFormKPI = array();
        if(!empty($mainformsKpi) && $mainformsKpi != false){
            foreach ($mainformsKpi as $mf_k => $mf_r) {
                $kpi_val = $this->FormViaFormDashboardModel->getMainFormFieldValue($array_arg,$mf_r->fvf_main_field_id);
                $mainFormKPI[$mf_k]['kpi_label'] = $mf_r->kpi_label;
                $mainFormKPI[$mf_k]['kpi_value'] = !empty($kpi_val) && $kpi_val != false ? $kpi_val : 'N/A';
            }
        }
        $subFormKPIArray = array();
        if(!empty($subformsKpi) && $subformsKpi != false){
            foreach ($subformsKpi as $sf_k => $sf_r) {
                $kpi_val = $this->FormViaFormDashboardModel->getsubFormFieldValue($array_arg,$sf_r->fvf_sub_field_id);
                $subFormKPIArray[$sf_k]['kpi_label'] = $sf_r->kpi_label;
                $subFormKPIArray[$sf_k]['kpi_value'] = !empty($kpi_val) && $kpi_val != false ? $kpi_val : 'N/A';
            }
        }
        // echo "<pre>";print_r($subFormKPIArray);exit();
        $data = array();
        $data['total_submission'] = !empty($total_submission) && $total_submission != false ? count($total_submission) : 0;
        $data['area_schedule'] = !empty($area_schedule) && $area_schedule != false ? $area_schedule : 0;
        $data['area_actual'] = !empty($area_actual) && $area_actual != false ? $area_actual : 0;
        $data['area_actual_panding'] = !empty($area_schedule) && !empty($area_actual) ? round($area_schedule -$area_actual) : 0;
        $data['resource_schedule'] = !empty($resource_schedule) && $resource_schedule != false ? $resource_schedule : 0;
        $data['resource_actual'] = !empty($resource_actual) && $resource_actual != false ? $resource_actual : 0;
        $data['resource_actual_panding'] = !empty($resource_schedule) && !empty($resource_actual) ? round($resource_schedule - $resource_actual) : 0;
        $data['all_submition'] = !empty($total_all_submition) && $total_all_submition != false ? count($total_all_submition) : 0;
        $data['group_count'] = !empty($group_count) ? floor($group_count) : 0;
        $data['subAuditList'] = !empty($subAuditList) ? $subAuditList : array();
        $data['approvers_count'] = !empty($approvers_count) && $approvers_count != false ? $approvers_count->approvers_count : 0;
        $data['subnotsubmited'] = !empty($notsubmitedsubform) && $notsubmitedsubform != false ? $notsubmitedsubform->notsubmited : 0;
        $data['padding_task'] = !empty($padding_task) && $padding_task != false ? $padding_task->task_status_count : 0;
        $data['completed_task_count'] = !empty($completed_task) && $completed_task != false ? $completed_task->task_status_count : 0;
        $data['not_assigne_task'] = !empty($not_assigne_task) && $not_assigne_task != false ? $not_assigne_task->task_status_count : 0;
        $data['total_task'] = ($data['padding_task'] + $data['completed_task_count'] + $data['not_assigne_task']);

        $data['nc_marked'] = !empty($nc_marked) && $nc_marked != false ? $nc_marked->nc_marked : 0;
        $data['repeated_nc'] = !empty($nc_rnc) && $nc_rnc != false ? $nc_rnc->total_rnc : 0;
        $data['critical_nc'] = !empty($critical_nc) && $critical_nc != false ? $critical_nc->critical_nc : 0;
        $data['open_nc'] = !empty($open_nc) && $open_nc != false ? $open_nc->open_nc : 0;
        $data['closed_nc'] = !empty($closed_nc) && $closed_nc != false ? $closed_nc->closed_nc : 0;
        $data['nc_open_lastdays'] = !empty($nc_open_lastdays) && $nc_open_lastdays != false ? $nc_open_lastdays->nc_opend : 0;
        $data['submission_pending_approval'] = !empty($submission_pending_approval) && $submission_pending_approval != false ? $submission_pending_approval->approve_count : 0;
        $data['submission_approved'] = !empty($submission_approved) && $submission_approved != false ? $submission_approved->approve_count : 0;
        $data['active_users'] = !empty($active_users) && $active_users != false ? $active_users->total_user : 0;
        $data['approver_user'] = !empty($approver_user) && $approver_user != false ? $approver_user->total_approver : 0;
        $data['mttaCount'] = !empty($mttaCount) && $mttaCount != false ? $mttaCount : 0;
        $data['mttrCount'] = !empty($mttrCount) && $mttrCount != false ? $mttrCount : 0;
        $data['mtbfCount'] = !empty($mtbfCount) && $mtbfCount != false ? $mtbfCount : 0;
        $data['mainformSKU'] = !empty($mainformSKU) && $mainformSKU != false ? $mainformSKU : 0;
        $data['subformSKU'] = !empty($subformSKU) && $subformSKU != false ? $subformSKU : 0;
        $data['scheduleCount'] = !empty($schedules_data) && $schedules_data != false ? $schedules_data['total_schedule_count'] : 0;
        $data['openSubForm'] = !empty($openSubForm) && $openSubForm != false ? $openSubForm : 0;
        $data['openSubFormList'] = !empty($openSubFormList) && $openSubFormList != false ? $openSubFormList : 0;
        $data['mtbf_avg'] = !empty($no_of_mtbf) && $no_of_mtbf != false ? $no_of_mtbf : 0;
        $data['mainFormKPI'] =  array_merge($mainFormKPI,$subFormKPIArray);

        $status = "success";
        $message = "Dashboard Count listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function dashboardGraphList_get(){
         // echo "<pre>";print_r($this->input->get());exit();
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        $location_id = $this->input->get("location_id");

        if(isset($start_date) && $start_date != '' && isset($end_date) && $end_date != ''){
            $start_date = date('Y-m-d',strtotime($start_date));
            $end_date = date('Y-m-d',strtotime($end_date));
        }else{
            $start_date = "";
            $end_date = "";
        }
        if(empty($month) && empty($year)){
            $month = date('m');
            $year = date('Y');
        }
        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"start_date"=>$start_date,"end_date"=>$end_date,"month"=>$month,"year"=>$year);


        $checksheet_wise_nc = $this->FormViaFormDashboardModel->checksheetWiseNCTrend($array_arg);
        if(!empty($checksheet_wise_nc)){
            foreach ($checksheet_wise_nc as $ckey => $crow) {
                $open_nc = $this->FormViaFormDashboardModel->graphNCCount($array_arg,$crow['fvf_main_form_id']);
                $closd_nc = $this->FormViaFormDashboardModel->formViaFormClosedNCCount($array_arg,$crow['fvf_main_form_id']);
                $pending_nc = $this->FormViaFormDashboardModel->formViaFormPendingNCCount($array_arg,$crow['fvf_main_form_id']);
                $checksheet_wise_nc[$ckey]['nc_open'] = !empty($open_nc) ? $open_nc->open_nc : 0; 
                $checksheet_wise_nc[$ckey]['nc_closed'] = !empty($closd_nc) ? $closd_nc->closed_nc : 0; 
                $checksheet_wise_nc[$ckey]['nc_pending'] = !empty($pending_nc) ? $pending_nc->pending_nc : 0; 
            }
        }

        $getuserauditLabel = $this->FormViaFormDashboardModel->getDashboardGraphLabel($module_id,13);
        $queansMainform = $this->FormViaFormDashboardModel->getDashboardGraphLabel($module_id,17);
        $queansSubform = $this->FormViaFormDashboardModel->getDashboardGraphLabel($module_id,20);
        $useraudit_type = !empty($getuserauditLabel) ? $getuserauditLabel->graph_type : 'bar';
        $que_mainform_type = !empty($queansMainform) ? $queansMainform->graph_type : 'bar';
        $que_subform_type = !empty($queansSubform) ? $queansSubform->graph_type : 'bar';

        $checksheetSubmition = $this->FormViaFormDashboardModel->getChecksheetSubmissionList($array_arg);
        $schedules_data = $this->FormViaFormDashboardModel->schedulingReportList($array_arg);
        $userScedule = array();
        $idsuser = array();
        $userarray = array();
        $schedules_data_user = $this->FormViaFormDashboardModel->schedulingReportList($array_arg);
        if(!empty($schedules_data_user['scheduleList'])){
            $condition_array = $array_arg;
            foreach ($schedules_data_user['scheduleList'] as $uskey => $us_row) {
                $condition_array['fvf_main_form_id'] = $us_row['fvf_main_form_id'];
                $userScedule[$uskey]['fvf_main_form_id'] = $us_row['fvf_main_form_id'];
                $userScedule[$uskey]['fvf_main_form_name'] = $us_row['fvf_main_form_name'];
                $userScedule[$uskey]['total_schedule'] = $us_row['total_schedule'];
                $userScedule[$uskey]['total_submition'] = $us_row['total_submition'];

                $userlist = $this->FormViaFormDashboardModel->getMainFormWiseAuditsData($condition_array);
                // echo $this->db->last_query();exit();
                // echo "<pre>";print_r($userlist);exit;
                // $userScedule[$uskey]['userlist'] = $userlist;
                if(!empty($userlist)){
                    foreach ($userlist as $kuy => $vu) {
                        $userarray[$us_row['fvf_main_form_id']][$vu->user_id] = array(
                            "user_id" => $vu->user_id,
                            "username" => !empty($vu->username) ? $vu->username : '',
                            "user_audit" => !empty($vu->total_user_audit) ? $vu->total_user_audit : 0,
                        );
                        if(!in_array($vu->user_id,$idsuser)){
                            $idsuser[] = $vu->user_id;
                        }
                    }
                }
            }
            foreach ($userScedule as $usey => $usv) {
                if(!empty($idsuser)){
                    $userDataArray = array();
                    $condition_array['fvf_main_form_id'] = $usv['fvf_main_form_id'];
                    foreach ($idsuser as $id_k => $id_v) {
                        $condition_array['audit_user_id'] = $id_v;
                        $userlist = $this->FormViaFormDashboardModel->getMainFormWiseAuditsData($condition_array);
                        if(!empty($userlist)){
                            $userDataArray[] = array(
                              "user_id" => $id_v,
                              "username" => $userlist[0]->username,
                              "user_audit" => $userlist[0]->total_user_audit,
                            );
                        }else{
                            $userdata = $this->Sitefunction->getIdWiseData("users","user_id",$id_v);
                            $userDataArray[] = array(
                              "user_id" => $id_v,
                              "username" => $userdata->firstname.' '.$userdata->lastname,
                              "user_audit" => "0",
                            );
                        }
                    }
                    $userScedule[$usey]['userauditdata'] = $userDataArray;
                }
                // $usv[$usey]->
            }
        }
        // echo "<pre>";print_r($userScedule);exit();
        $userWiseAudit = $this->FormViaFormDashboardModel->getUserAuditList($array_arg);
        $userbreakdownAudit = $this->FormViaFormDashboardModel->userbreakdownAudit($array_arg);
        $machineAudit = $this->FormViaFormDashboardModel->machineWiseAuditList($array_arg);
        $areaAudit = $this->FormViaFormDashboardModel->areaWiseAuditList($array_arg);
        $where_arr_arg = array("module_id"=>$module_id,"month_name"=>$month,"year_name"=>$year,"start_date"=>$start_date,"end_date"=>$end_date);

        $dateWiseAudit = $this->FormViaFormDashboardModel->dateWiseAuditList($where_arr_arg);
        $scoringList = $this->FormViaFormDashboardModel->scoringDateWise($where_arr_arg);
        $mainform_graph = $this->FormViaFormDashboardModel->mainFormFieldGraph($where_arr_arg);
        $mainFormGraphArray = array();
        if(!empty($mainform_graph) && $mainform_graph != false){
            foreach ($mainform_graph as $gk => $gv) {
                if(!empty($gv->fvf_main_form_fields_id) && $gv->fvf_main_form_fields_id != ''){

                    $mainFormGraphArray[$gk]['title'] = $gv->graph_label;

                    $fieldsIds = explode(",",$gv->fvf_main_form_fields_id);
                    $graphData = array();
                    foreach ($fieldsIds as $idk => $idv) {
                        $question = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$idv);
                        $graphData[$idk]['form_label'] = !empty($question) && $question->fvf_main_field_name != '' ? $question->fvf_main_field_name : '';
                        $graphData[$idk]['formData'] = $this->FormViaFormDashboardModel->getMainFormQuestionList($array_arg,$idv);
                    }
                    $mainFormGraphArray[$gk]['dataArray'] = $graphData;
                }
            }
        }
        $yms_array = array();
        $nc_yearmonth = array();
        $now = date('Y-m');
        for($x = 11; $x >= 1; $x--) {
            $ym = date('F Y', strtotime($now . " -$x month"));
            $year = date('Y', strtotime($now . " -$x month"));
            $month = date('m', strtotime($now . " -$x month"));
            $timeto = array('year_month'=>$ym,'year_name'=>$year,'month_name'=>$month);
            $yms_array[] = $timeto;
            $nc_yearmonth[] = $timeto;
        }
        $current_data = array('year_month'=>date('F Y'),'year_name'=>date('Y'),'month_name'=>date('m'));
        $yms_array[] = $current_data;
        $nc_yearmonth[] = $current_data;
        foreach ($yms_array as $key => $row) {
            $where_array = array("user_id"=>$user_id,"module_id"=>$module_id,"month_name"=>$row['month_name'],"year_name"=>$row['year_name']);
            $yms_array[$key]['total_audit'] = $this->FormViaFormDashboardModel->monthYearWiseAuditList($where_array);
        }
        foreach ($nc_yearmonth as $key => $value) {
            $where_array = array("user_id"=>$user_id,"module_id"=>$module_id,"month"=>$value['month_name'],"year"=>$value['year_name']);
            $open_nc = $this->FormViaFormDashboardModel->graphNCCount($where_array);
            $closd_nc = $this->FormViaFormDashboardModel->formViaFormClosedNCCount($where_array);
            $pending_nc = $this->FormViaFormDashboardModel->formViaFormPendingNCCount($where_array);
            $nc_yearmonth[$key]['nc_open'] = !empty($open_nc) ? $open_nc->open_nc : 0; 
            $nc_yearmonth[$key]['nc_closed'] = !empty($closd_nc) ? $closd_nc->closed_nc : 0; 
            $nc_yearmonth[$key]['nc_pending'] = !empty($pending_nc) ? $pending_nc->pending_nc : 0; 
        }
        $data = array();
        $data['schedules_data_user'] = !empty($userScedule) ? $userScedule : array();
        $data['useraudit_type'] = $useraudit_type;
        $data['que_mainform_type'] = $que_mainform_type;
        $data['que_subform_type'] = $que_subform_type;
        $data['checksheet_wise_nc'] = !empty($checksheet_wise_nc) ? $checksheet_wise_nc : array();
        $data['checksheetSubmition'] = !empty($checksheetSubmition) ? $checksheetSubmition : array();
        $data['userAuditList'] = !empty($userWiseAudit) ? $userWiseAudit : array();
        $data['userbreakdownAudit'] = !empty($userbreakdownAudit) ? $userbreakdownAudit : array();
        $data['machineAudit'] = !empty($machineAudit) ? $machineAudit : array();
        $data['areaAudit'] = !empty($areaAudit) ? $areaAudit : array();
        $data['monthAuditList'] = !empty($yms_array) ? $yms_array : array();
        $data['dateWiseAudit'] = !empty($dateWiseAudit) ? $dateWiseAudit : array();
        $data['scheduleList'] = !empty($schedules_data['scheduleList']) ? $schedules_data['scheduleList'] : array();
        $data['scoringList'] = !empty($scoringList) ? $scoringList : array();
        $data['mainform_graph'] = !empty($mainFormGraphArray) ? $mainFormGraphArray : array();
        $data['nc_trends'] = !empty($nc_yearmonth) ? $nc_yearmonth : array();
        // $data['testing_data'] = !empty($userWiseAudit) ? $userWiseAudit : array();
        $status = "success";
        $message = "Dashboard graph listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    public function dashboardTabularList_get(){
         // echo "<pre>";print_r($this->input->get());exit();
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        $location_id = $this->input->get("location_id");

        if(empty($start_date) && empty($end_date)){
            if(empty($month) && empty($year)){
                $month = date('m');
                $year = date('Y');
            }
        }
        if(isset($start_date) && $start_date != '' && isset($end_date) && $end_date != ''){
            $start_date = date('Y-m-d',strtotime($start_date));
            $end_date = date('Y-m-d',strtotime($end_date));
        }else{
            $start_date = "";
            $end_date = "";
        }


        if(!$module_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $array_arg = array("user_id"=>$user_id,"module_id"=>$module_id,"start_date"=>$start_date,"end_date"=>$end_date,"month"=>$month,"year"=>$year);
        $tatScoreList = $this->FormViaFormDashboardModel->tatScoreList($array_arg);
        // echo "<pre>";print_r($tatScoreList);exit();

      
        $data = array();
        $data['tatScoreList'] = !empty($tatScoreList) ? $tatScoreList : array();

        $status = "success";
        $message = "Dashboard Tabular listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    function dateDifference($start_date, $end_date)
    {
        $diff = strtotime($start_date) - strtotime($end_date);
        return floor(abs($diff / 86400));
    }

    public function listOfHoliday($startDate,$endDate){
        $resultDays = array(
            'Monday' => 0,
            'Tuesday' => 0,
            'Wednesday' => 0,
            'Thursday' => 0,
            'Friday' => 0,
            'Saturday' => 0,
            'Sunday' => 0
        ); 
        $startDate = new DateTime($startDate); 
        $endDate = new DateTime($endDate); 
 
        while($startDate <= $endDate ){ 
            $timestamp = strtotime($startDate->format('d-m-Y')); 
            $weekDay = date('l', $timestamp); 
            $resultDays[$weekDay] = $resultDays[$weekDay] + 1;
            $startDate->modify('+1 day'); 
        } 
        $totaldays = 0;
        foreach ($resultDays as $key => $value)
        {
            if($key == "Saturday")
            {
                $totaldays += $value;
            }
        }
        return $totaldays;
    }

    public function tagWiseGraph_get(){
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $year = $this->input->get("year");
        $type = $this->input->get("type");
        $form_id = $this->input->get("fvf_main_form_id");
        $labels_id = $this->input->get("labels_id");

        if(!$module_id || !$user_id || !$type || !$year){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $months = $this->monthsAry($year);
        if($type == 'yoy'){
            $months = $this->yearAry();
        }
        $where_arg = array("graph_status"=>"1","deleted_at"=>"0000-00-00 00:00:00");
        // "id"=>16
        if(!empty($labels_id) && $labels_id > 0){
            $where_arg['id'] = $labels_id;
        }
        $graph_label_list = $this->SitefunctionIot->get_data_by_id("tbl_tag_base_graph_label","module_id",$module_id,"*",$where_arg,"graph_order","asc");

        $forms = $this->FormViaFormEsgMonitoringReportModel->mainForms(array("module_id"=>$module_id,"user_role"=>$decodedToken->user_role,"user_id"=>$user_id));
        if(!empty($form_id)){
            $fvf_main_form_id = $form_id;
        }else{
            $fvf_main_form_id = $forms[0]->fvf_main_form_id;
        }
        
        if(!empty($graph_label_list)){
            foreach ($graph_label_list as $gkey => $gvalue) {

                $global_tag_id = !empty($gvalue->global_tag_id) ? $gvalue->global_tag_id : '';
                $question_list = $this->SitefunctionIot->get_data_by_id("form_via_form_main_fields","fvf_main_form_id",$fvf_main_form_id,"fvf_main_field_id,fvf_main_field_id as question_id,fvf_main_form_id,fvf_main_field_name,global_tag_id,esg_answer_formula,is_hide_question",array("global_tag_id"=>$global_tag_id),"","","","row");
                // echo "<pre>";print_r($question_list);exit();
                if(!empty($question_list)){
                    $arg = array("form_id"=>$fvf_main_form_id,"question_list"=>$question_list,"months"=>$months,"year"=>$year,"type"=>$type);
                    $graph_label_list[$gkey]->question_list = $this->FormViaFormDashboardModel->getEsgCompliedAudits($arg);
                }
            }
        }
        $data = $graph_label_list;
        $status = "success";
        $message = "Dashboard graph listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    function monthsAry($year){
        $year_ex = explode("-",$year);
        $months = array();
        $year_ex[0] = substr( $year_ex[0], -2);
        for ($m=4; $m<=12; $m++) {
            $key = ($m<10 ? "0".$m : $m)."-".$year_ex[0]; 
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[0];
        }
        $year_ex[1] = substr( $year_ex[1], -2);
        for ($m=1; $m<=3; $m++) {
            $key = "0".$m."-".$year_ex[0];
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[1];
        }
        return $months;
    }
    function yearAry(){
        $year_new = array();
        for($i = date("Y")-3; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }

}