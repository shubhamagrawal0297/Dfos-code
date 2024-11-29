<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormReportController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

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
        $data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));
        $this->load->view('form_via_form/report/report_audit_list',$data);
    }

    public function reportAuditView($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $this->load->view('form_via_form/report/report_audit_view',$data);
    }

    /*Nilesh Work Start*/
    public function consolidatedAuditList(){
        $this->data['form_list'] = $this->FormViaFormReportModel->getFormList(array("company_id"=>$this->company_id,"plant_id"=>$this->plant_id));
        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));
        $this->load->view('form_via_form/report/report_consolidated_audit_list',$this->data);
    }
   
    public function consolidatedReportView(){
        $form_id = $this->input->get('form_id');
        $this->data['mainQue'] = $this->FormViaFormReportModel->getMainformQueData(array('form_id'=>$form_id,"company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id",$this->plant_id));
        $this->data['audits'] =  $this->FormViaFormReportModel->getConsolidatedReportAuditlist(array('form_id'=>$form_id));
        $audit_array = array();

        foreach ($this->data['audits'] as $key_a => $value_a) {
            $audit_array[$key_a]['username'] =  $value_a->firstname.' '.$value_a->lastname;
            $audit_array[$key_a]['audit_date'] = $value_a->created_at;
            $ans_arrya = array();
            foreach ($this->data['mainQue'] as $keyQ => $value_q)
            {
                $array_arg_new = array("fvf_main_audit_id"=>$value_a->fvf_main_audit_id,"fvf_main_field_id"=>$value_q['fvf_main_field_id']);
                $answer = $this->FormViaFormReportModel->getQuestionAnswer($array_arg_new);
               
                $ans_arrya[$keyQ] = (!empty($answer->answer) ? $answer->answer : '');
            }
            $audit_array[$key_a]['answer'] = $ans_arrya;
        }

        $this->data['audit_data'] = $audit_array;
        $this->data['form_list'] = $this->FormViaFormReportModel->getFormList(array("company_id"=>$this->company_id,"plant_id"=>$this->plant_id));
        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));

        $this->load->view('form_via_form/report/report_consolidated_audit_details',$this->data);
    }
   
    public function consolidatedReportGenerate(){
        $form_id = $this->input->get('form_id');
        $mainQue = $this->FormViaFormReportModel->getMainformQueData(array('form_id'=>$form_id,"company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id",$this->plant_id));
        if(empty($mainQue)){
            return;
        }

        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);

        $audits = $this->FormViaFormReportModel->getConsolidatedReportAuditlist(array('form_id'=>$form_id));
        /* development / production */

        $table_columns = array("Username","Date");
        foreach ($mainQue as $key => $row) {
            $table_columns[] = $row['fvf_main_field_name'];
        }

        $column = 0;
        foreach($table_columns as $field){
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }

        $excel_row = 2;
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn();

        foreach ($audits as $key_a => $value_a) {
            $username =  $value_a->firstname.' '.$value_a->lastname;
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $username);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value_a->created_at);

            foreach ($mainQue as $keyQ => $value_q)
            {
                $keycolumn = $keyQ + 2;
                $array_arg_new = array("fvf_main_audit_id"=>$value_a->fvf_main_audit_id,"fvf_main_field_id"=>$value_q['fvf_main_field_id']);

                $answer = $this->FormViaFormReportModel->getQuestionAnswer($array_arg_new);

                $object->getActiveSheet()->setCellValueByColumnAndRow($keycolumn, $excel_row, $answer ? $answer->answer : "");
            }

            $object->getActiveSheet()->getStyle('A1:'.$highestColumn."1")->getFont()->setBold(true);
            $excel_row++;
        }
        //download code
        $name = "Consolidated_Report_".substr(md5(uniqid(rand(1,6))), 0, 10);
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$name.'.xls"');
        $object_writer->save('php://output');
    }

    /* Detailed report */

    public function reportformlist(){
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $this->data['formlist'] = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        $this->load->view('form_via_form/report/detailedreport/report_formlist',$this->data);
    }
    public function reportformaudits($form_id){
        
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        if($fvf_main_audit_id){
            $todate = NULL;
            $fromdate = NULL;
        }

        $array_arg = array("fvf_main_form_id"=>$form_id,"start_date"=>$fromdate, "end_date"=>$todate,"fvf_main_audit_id"=>$fvf_main_audit_id);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y",strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y",strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits',$this->data);
    }

    public function strreportformaudits($form_id){
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array("fvf_main_form_id"=>$form_id,"start_date"=>$fromdate, "end_date"=>$todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $this->data['todate'] = date("m/d/Y",strtotime($todate));
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/str_report_formaudits',$this->data);
    }
    public function reportformauditsFilter(){
        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        $array_arg = array("fvf_main_form_id"=>$form_id, "start_date"=>$fromdate, "end_date"=>$todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_filter',$this->data);
    }

    public function mtbfReport($form_id){
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("fvf_main_form_id"=>$form_id,"filterYear"=>$filterYear,"filterMonth"=>$filterMonth);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->data['form_id'] = $form_id;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_mtbf',$this->data);
    }
    public function mtbfReportFilter(){
        $form_id = $this->input->get("form_id");
        $filterYear = $this->input->get("filterYear");
        $filterMonth = $this->input->get("filterMonth");
        $array_arg = array("fvf_main_form_id"=>$form_id,"filterYear"=>$filterYear,"filterMonth"=>$filterMonth);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_mtbf_filter',$this->data);
    }


    /* end*/

    /* Machine report*/
    
    public function machineReportAuditList(){
        $data['audit_list'] = $this->FormViaFormReportModel->getMachineReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id));
        $this->load->view('form_via_form/report/machineaudit/machinereport_audit_list',$data);
    }
    public function machineReportAuditView($fvf_main_audit_id){
        
        $machinedata = $this->FormViaFormReportModel->getMachineReportMachineData($fvf_main_audit_id);
        $sectiondata = $this->FormViaFormReportModel->getMachineReportSectionNames($fvf_main_audit_id);

        $data['machinedata'] = $machinedata;
        $data['sectiondata'] = $sectiondata;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        $this->load->view('form_via_form/report/machineaudit/machinereport_audit_view',$data);
    }
    /* end*/
    /*production report*/
    public function productionReportNew(){
        // $fvf_main_form_id = 1020;
        $today = date('Y-m-d');
        // $data['today'] = $today;
        // $data['questionList'] = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_fields","fvf_main_form_id",$fvf_main_form_id);
        // $data['audit_list'] = $this->FormViaFormReportModel->getListofAuditFormWise($fvf_main_form_id);
        // $this->load->view('production_report/production_checksheet_report',$data);

        $form_id = 1021;

        $array_arg = array("fvf_main_form_id"=>$form_id);
        // $this->data['formaudits'] = $this->FormViaFormReportModel->mainFormAuditListSectionWise($array_arg);
        // echo "<pre>";print_r($this->data['formaudits']);exit();
        // $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        // echo "<pre>";print_r($this->data['formquestions']);exit();
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->load->view('production_report/production_checksheet_report',$this->data);
    }
    public function productionReportfilterNew(){
        $fvf_main_form_id = 1021;
        $fromdate = $this->input->get("fromdate");
        $todate = date("Y-m-d",strtotime($fromdate));  
        $data['today'] = $todate;
        $dataArray = array();
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->mainFormAuditListSectionWise($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['form_id'] = $fvf_main_form_id;
        $this->data['today'] = $today;

        foreach ($this->data['formaudits'] as $key => $value) { 
            $rowArray = array();
            $resource_name = "";
            $product_type = "";
            $actul_run_time = 0;
            $start_datetime = "";
            $end_datetime = "";
            foreach ($this->data['formquestions'] as $keyQ => $value_q){
                $array_answer = array("fvf_main_audit_id"=>$value->fvf_main_audit_id,"question_id"=>$value_q->fvf_main_field_id,"section_repeat_id"=>$value->section_repeat_id);
                $multiAnswers = $this->FormViaFormReportModel->mainFormAnswerListSectionWise($array_answer);
                if($value_q->fvf_main_field_id == '28525'){
                    $start_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if($value_q->fvf_main_field_id == '28526'){
                    $end_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if($value_q->fvf_main_field_id == '28523')
                {
                    $resource_name = $multiAnswers->answer;
                    $location_id = 0;
                    $location_data = $this->db->query("select location_id from locations where location_name = '".$resource_name."' and deleted_at = '0000-00-00 00:00:00' ;");
                    if($location_data->num_rows() > 0){
                        $location_id = $location_data->row()->location_id;
                    }
                    if($location_id > 0){
                        $tag_id = '';
                        $tag_data = $this->db->query(" SELECT tag_id FROM ank_tags where resource_id = ".$location_id." AND tag_type = 'Machine ON' and deleted_at = '0000-00-00 00:00:00' ;");
                        if($tag_data->num_rows() > 0){
                            $tag_id = $tag_data->row()->tag_id;
                        }
                        $table_name = "plc_floattable_".$location_id."_countbool"; 
                        $columns_name = !empty($tag_id) ? 'tag'.$tag_id : '';
                        if($this->db->table_exists($table_name) && $this->db->field_exists($columns_name,$table_name)){
                            $total_tagdata = $this->db->query("select sum(".$columns_name.") as total_tag_sum from ".$table_name." where date(created_at) = '".$todate."'");
                            if($total_tagdata->num_rows() > 0){
                                $actul_run_time = $total_tagdata->row()->total_tag_sum;
                            }
                        }
                    }
                }
                if($value_q->fvf_main_field_id == '28524')
                {
                    $product_type = $multiAnswers->answer;
                }
                $rowArray[$value_q->fvf_main_field_id] = !empty($multiAnswers) ? $multiAnswers->answer : "";
            }
            $product_kg_daywise =  0;
            if(!empty($product_type) && !empty($resource_name)){
                $fvf_main_form_id_new = 1020;
                $sql_query = "select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_audit_id in(select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_form_id = 1020 and answer = '".$product_type."' and fvf_main_field_type = 'Material') and fvf_main_form_id = 1020  and answer = '".$resource_name."' and fvf_main_field_type = 'Resource';";
                $last_result = $this->db->query($sql_query);
                $fvf_main_audit_id = $last_result->num_rows() > 0 ? $last_result->row()->fvf_main_audit_id : "";
                if(!empty($fvf_main_audit_id)){
                    $product_kg = $this->db->query("SELECT answer FROM form_via_form_main_audit_answers where fvf_main_form_id = 1020 and fvf_main_audit_id = ".$fvf_main_audit_id." and fvf_main_field_id = 28522 ;");
                    $product_kg_daywise = $product_kg->num_rows() > 0 ? $product_kg->row()->answer : '';
                }
            }
            $actual_production = (($product_kg_daywise / 1440) * (float) $actul_run_time);
            $rowArray['product_wise_output'] = $product_kg_daywise;
            $rowArray['target_runtime'] = 1440;
            $rowArray['actual_runtime'] = $actul_run_time;
            $rowArray['actual_production'] = round($actual_production,2);
            if($end_datetime != "" && $start_datetime != ""){
                $selectedDate = strtotime($todate);
                $startdate = strtotime($start_datetime);
                $enddate = strtotime($end_datetime);
                if (($selectedDate >= $startdate) && ($selectedDate <= $enddate)){
                    $dataArray[$key] = $rowArray;
                }
            }
        }
        $this->data['datalist'] = $dataArray;
        $this->load->view('production_report/production_checksheet_report_filter',$this->data);
    }

    /* Checksheet audit list*/
    public function checksheetAuditList(){
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $data['todate'] = date("m/d/Y",strtotime($todate));
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list',$data);
    }
    public function checksheetAuditFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));  
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list_filter',$data);
    }
    public function checksheetAuditPDFreport($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_formdata'] = $this->FormViaFormReportModel->getMainFormDataReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_pdfreport',$data);
    }
    public function checksheetAuditView($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_view',$data);
    }
    /* end*/

    /* NC Report */
    public function ncReportList(){
        $report_type = $this->input->get('type');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-7 day"));
        
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"report_type"=>$report_type);
        $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClistNew($arg);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);

        $data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $data['todate'] = date("m/d/Y",strtotime($todate));
        $data['form_type'] = $report_type ? $report_type : '';
        $this->load->view('form_via_form/report/ncreport/ncreport_list',$data);
    }
    public function ncReportListFilter(){
        $report_type = $this->input->get('type');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"report_type"=>$report_type);
        $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClistNew($arg);
        $this->load->view('form_via_form/report/ncreport/ncreport_list_filter',$data);
    }
    public function sendMainReport(){
        $message = "No Data Found!";
        $this->load->model('EmailModel');
        $report_type = $this->input->get('type');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $userids = $this->input->get("userids");
        $todate = date("Y-m-d",strtotime($todate));
        $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClist(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"report_type"=>$report_type));
        if(!empty($userids)){
            $data['module_id'] = $this->module_id;
            $htmlFilter = $this->load->view('form_via_form/report/ncreport/ncreport_list_mail',$data,TRUE);
            $message.= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find NC Report Below</p>";
            $message.= $htmlFilter;
            $message.= "</table></div></body></html>";
            $message.= "<br>Thanks";
            $subject = "NC Report";
            foreach ($userids as $u_k => $u_val) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$u_val);
                if($user_data && $user_data->is_email_notification == 1){
                    $email =  $user_data->email;
                    // $email = "nilesh.pandit@designx.in";
                    $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
                    // echo "<pre>";print_r($res);exit();
                    if($res)
                    {
                        $message = "Email send successfully.";
                        // echo "Email send successfully<br>";
                        $this->session->set_flashdata('success', 'Email send successfully.');

                    }
                    else
                    {
                        // echo "error";
                        $this->session->set_flashdata('error', 'Email send error!');
                        $message = "Email send error!";
                    }
                }else{
                    $message = "user email notification disable!";
                    $this->session->set_flashdata('error', 'user email notification disable!');
                }
            }
        }
        echo json_encode($message);
        // redirect($_SERVER['HTTP_REFERER']);
    }

    /* Machine history card report*/
    
    public function machineHistoryReportList(){
        
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-5 day"));
        
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>array($this->breakdown_module_id,$this->maintance_module_id),"fromdate"=>$fromdate,"todate"=>$todate);
        $data['audit_list'] = $this->FormViaFormReportModel->getMachineHistoryStaticReportAudits($array_arg);
        
        $data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $data['todate'] = date("m/d/Y",strtotime($todate));
        
        $data['breakdown_module_id'] = $this->breakdown_module_id;
        $data['maintance_module_id'] = $this->maintance_module_id;
        $data['subform_closure_id'] = $this->subform_closure_id;
        $data['subform_closure_field_id'] = $this->subform_closure_field_id;
        $data['subform_capa_id'] = $this->subform_capa_id;
        $data['subform_capa_field_id'] = $this->subform_capa_field_id;
        $data['subform_closure_sparepart_field_id'] = $this->subform_closure_sparepart_field_id;

        $data['mainform_field_problem_desc_id'] = $this->mainform_field_problem_desc_id;

        $data['maintenance_option_name_label'] = $this->maintenance_option_name_label;

        $this->load->view('form_via_form/report/machinehistory/machinehistory_list',$data);
    }

    public function machineHistoryReportListFilter(){
        
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>array($this->breakdown_module_id,$this->maintance_module_id),"fromdate"=>$fromdate,"todate"=>$todate);
        $data['audit_list'] = $this->FormViaFormReportModel->getMachineHistoryStaticReportAudits($array_arg);
        
        $data['breakdown_module_id'] = $this->breakdown_module_id;
        $data['maintance_module_id'] = $this->maintance_module_id;
        $data['subform_closure_id'] = $this->subform_closure_id;
        $data['subform_closure_field_id'] = $this->subform_closure_field_id;
        $data['subform_capa_id'] = $this->subform_capa_id;
        $data['subform_capa_field_id'] = $this->subform_capa_field_id;
        $data['subform_closure_sparepart_field_id'] = $this->subform_closure_sparepart_field_id;

        $data['mainform_field_problem_desc_id'] = $this->mainform_field_problem_desc_id;

        $data['maintenance_option_name_label'] = $this->maintenance_option_name_label;

        $this->load->view('form_via_form/report/machinehistory/machinehistory_list_filter',$data);
    }

    /* end */

    /* Start abhishek */
    public function tabularreportforaudits($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $str_date = '';
        $end_date = '';
       if($_POST)
       {  

          $date_formula = $_POST['date_formula'];
           
           if($date_formula == 'today')
           {
             $date = date('Y-m-d');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) = '".$date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_week') {
               $monday = strtotime("last monday");
                    $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                    $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                    $from_date = date("Y-m-d",$monday);
                    $to_date = date("Y-m-d",$sunday);
               $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '".$from_date."' AND '".$to_date."'  ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_month') {
                    $month = date('m');
                    $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND MONTH(created_at) = '".$month."' ORDER BY `created_at` DESC")->result();
                    //$query.= " AND MONTH(".$filter_date_col.") =  (".$month.") ";
               # code...
           }
           else if($date_formula == 'current_year') {
               $year = date('Y');
              $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND YEAR(created_at) = '".$year."' ORDER BY `created_at` DESC")->result();
           }
          else
          {
             $str_date = $_POST['start_date'];
             $e_date = $_POST['end_date'];
             $date1 = explode('/', $str_date);
              $d = $date1[0];
              $m = $date1[1];
              $y = $date1[2];
              $start_date = $y.'-'.$m.'-'.$d;
               // date("Y-m-d", strtotime($_POST['start_date']));
              $date2 = explode('/', $e_date);
              $d2 = $date2[0];
              $m2 = $date2[1];
              $y2 = $date2[2];
              $end_date = $y2.'-'.$m2.'-'.$d2;

             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND created_at between '".$start_date."' AND '".$end_date."' ORDER BY `created_at` DESC")->result();
              $this->data['str_date'] = $start_date;
              $this->data['end_date'] = $end_date; 
          }
          $this->data['date_formula'] = $date_formula;
      }
      else
       {
        $monday = strtotime("last monday");
                    $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                    $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                    $from_date = date("Y-m-d",$monday);
                    $to_date = date("Y-m-d",$sunday);
               $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '".$from_date."' AND '".$to_date."'  ORDER BY `created_at` DESC")->result();
        
       }
       $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

       $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        //echo $this->db->last_query(); die;
        $this->data['form_id'] = $form_id; 
        $this->load->view('form_via_form/report/detailedreport/tabular_report_iframe',$this->data);
    }

    public function tabularreportbreakdownopen($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $str_date = '';
        $end_date = '';
       if($_POST)
       { 

          $date_formula = $_POST['date_formula'];
           
           if($date_formula == 'today')
           {
            $date = date('Y-m-d');
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND date(created_at) = '".$date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_week') {
             $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_month') {
            $month = date('m');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND month(created_at) = '".$month."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_year') {
            $year = date('Y');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND year(created_at) = '".$year."' ORDER BY `created_at` DESC")->result();

           }
           else
           { 
            $str_date = $_POST['start_date'];
             $e_date = $_POST['end_date'];
             $date1 = explode('/', $str_date);
              $d = $date1[0];
              $m = $date1[1];
              $y = $date1[2];
              $start_date = $y.'-'.$m.'-'.$d;
               // date("Y-m-d", strtotime($_POST['start_date']));
              $date2 = explode('/', $e_date);
              $d2 = $date2[0];
              $m2 = $date2[1];
              $y2 = $date2[2];
              $end_date = $y2.'-'.$m2.'-'.$d2;
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND  date(created_at) between '".$start_date."' AND '".$end_date."' ORDER BY `created_at` DESC")->result();
            $this->data['str_date'] = $start_date;
           $this->data['end_date'] = $end_date; 
         }
        }
      else
       {
        //$this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = '149' AND task_status = '1' ORDER BY `created_at` DESC")->result();
         $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '1' AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
        
      }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id; 
        
        $this->load->view('form_via_form/report/detailedreport/tabular_break_open',$this->data);
    }

    public function tabularreportbreakdownclosed($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $str_date = '';
        $end_date = '';
      if($_POST)
       { 

          $date_formula = $_POST['date_formula'];
           
           if($date_formula == 'today')
           {
            $date = date('Y-m-d');
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND date(created_at) = '".$date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_week') {
             $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_month') {
            $month = date('m');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND month(created_at) = '".$month."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_year') {
            $year = date('Y');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND year(created_at) = '".$year."' ORDER BY `created_at` DESC")->result();

           }
           else
           { 
            $str_date = $_POST['start_date'];
             $e_date = $_POST['end_date'];
             $date1 = explode('/', $str_date);
              $d = $date1[0];
              $m = $date1[1];
              $y = $date1[2];
              $start_date = $y.'-'.$m.'-'.$d;
               // date("Y-m-d", strtotime($_POST['start_date']));
              $date2 = explode('/', $e_date);
              $d2 = $date2[0];
              $m2 = $date2[1];
              $y2 = $date2[2];
              $end_date = $y2.'-'.$m2.'-'.$d2;
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND  date(created_at) between '".$start_date."' AND '".$end_date."' ORDER BY `created_at` DESC")->result();
            $this->data['str_date'] = $start_date;
           $this->data['end_date'] = $end_date; 
         }
        }
      else
       {
        //$this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = '149' AND task_status = '2' ORDER BY `created_at` DESC")->result();
        $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = ".$form_id." AND task_status = '2' AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
        
      }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id; 

        $this->load->view('form_via_form/report/detailedreport/tabular_break_closed',$this->data);
    }

    public function tabularbreakdownabove($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $str_date = '';
        $end_date = '';
       if($_POST)
       { 

          $date_formula = $_POST['date_formula'];
           
           if($date_formula == 'today')
           {
            $date = date('Y-m-d');
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND  time_duration > 120 AND date(created_at) = '".$date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_week') {
             $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND  time_duration > 120 AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_month') {
            $month = date('m');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND  time_duration > 120 AND month(created_at) = '".$month."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_year') {
            $year = date('Y');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND  time_duration > 120 AND year(created_at) = '".$year."' ORDER BY `created_at` DESC")->result();

           }
           else
           { 
            $str_date = $_POST['start_date'];
             $e_date = $_POST['end_date'];
             $date1 = explode('/', $str_date);
              $d = $date1[0];
              $m = $date1[1];
              $y = $date1[2];
              $start_date = $y.'-'.$m.'-'.$d;
               // date("Y-m-d", strtotime($_POST['start_date']));
              $date2 = explode('/', $e_date);
              $d2 = $date2[0];
              $m2 = $date2[1];
              $y2 = $date2[2];
              $end_date = $y2.'-'.$m2.'-'.$d2;
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND time_duration > 120 AND  date(created_at) between '".$start_date."' AND '".$end_date."' ORDER BY `created_at` DESC")->result();
            $this->data['str_date'] = $start_date;
           $this->data['end_date'] = $end_date; 
         }
        }
      else
       {
        //$this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = '149' AND time_duration > 120 ORDER BY `created_at` DESC")->result();
        $monday = strtotime("last monday");
             $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
             $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
             $from_date = date("Y-m-d",$monday);
             $to_date = date("Y-m-d",$sunday);
                 $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = ".$form_id." AND  time_duration > 120 AND date(created_at) between '".$from_date."' AND '".$to_date."' ORDER BY `created_at` DESC")->result();
        
      }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id; 
        
        $this->load->view('form_via_form/report/detailedreport/tabular_break_above',$this->data);
    }

     public function reportformauditsiframe($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->load->view('form_via_form/report/detailedreport/report_for_iframe',$this->data);
    }

     public function reportformauditsmttr($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        
        $this->load->view('form_via_form/report/detailedreport/report_mttr_iframe',$this->data);
    }

    public function reportformmttr($form_id){
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $str_date = '';
        $end_date = '';
       if($_POST)
       {  

          $date_formula = $_POST['date_formula'];
           
           if($date_formula == 'today')
           {
             $date = date('Y-m-d');
             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) = '".$date."' ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_week') {
               $monday = strtotime("last monday");
                    $monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
                    $sunday = strtotime(date("Y-m-d",$monday)." +6 days");
                    $from_date = date("Y-m-d",$monday);
                    $to_date = date("Y-m-d",$sunday);
               $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '".$from_date."' AND '".$to_date."'  ORDER BY `created_at` DESC")->result();
           }
           else if ($date_formula == 'current_month') {
                    $month = date('m');
                    $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND MONTH(created_at) = '".$month."' ORDER BY `created_at` DESC")->result();
                    //$query.= " AND MONTH(".$filter_date_col.") =  (".$month.") ";
               # code...
           }
           else if($date_formula == 'current_year') {
               $year = date('Y');
              $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND YEAR(created_at) = '".$year."' ORDER BY `created_at` DESC")->result();
           }
          else
          {
             $str_date = $_POST['start_date'];
             $e_date = $_POST['end_date'];
             $date1 = explode('/', $str_date);
              $d = $date1[0];
              $m = $date1[1];
              $y = $date1[2];
              $start_date = $y.'-'.$m.'-'.$d;
               // date("Y-m-d", strtotime($_POST['start_date']));
              $date2 = explode('/', $e_date);
              $d2 = $date2[0];
              $m2 = $date2[1];
              $y2 = $date2[2];
              $end_date = $y2.'-'.$m2.'-'.$d2;

             $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = ".$form_id." AND `deleted_at` = '0000-00-00 00:00:00' AND created_at between '".$start_date."' AND '".$end_date."' ORDER BY `created_at` DESC")->result();
              $this->data['str_date'] = $start_date;
              $this->data['end_date'] = $end_date; 
          }
          $this->data['date_formula'] = $date_formula;
      }
      else
       {
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        
       }
       $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        //die;
        
        $this->load->view('form_via_form/report/detailedreport/report_mttr',$this->data);
    }

    /* end*/

    /* Delete audit */
    public function deleteFormAudit($fvf_main_audit_id){
        if(in_array($this->user_role, array(2,7)) && $fvf_main_audit_id){

            $delete_audit = array("deleted_at"=>CURRENT_DATETIME);
            
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$delete_audit);
            $this->Sitefunction->updateData("form_via_form_sub_audits","fvf_main_audit_id",$fvf_main_audit_id,$delete_audit);
            
            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_audit_id",$fvf_main_audit_id,$delete_audit);
            $this->db->query("UPDATE form_via_form_sub_audit_answers SET deleted_at = '".CURRENT_DATETIME."' WHERE fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '".$fvf_main_audit_id."')");
            
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /* end*/

    /* Scheduling Report */
    public function schedulingReport(){
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id);
        $schedulinglist = $this->FormViaFormReportModel->schedulingReportList($array_arg);
        $this->data['schedulinglist'] = $schedulinglist;
        $this->load->view('form_via_form/report/schedulingreport/schedulingreport',$this->data);
    }
    /* End*/

    /* MTTR Report */
    public function mttrReport(){
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"filterYear"=>$filterYear,"filterMonth"=>$filterMonth);
        $this->data['machines'] = $this->FormViaFormReportModel->mttrReportMachineList($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/mttrreport/mttrreport',$this->data);
    }
    public function mttrReportFilter(){
        $filterMonth = $this->input->get("filterMonth");
        $filterYear = $this->input->get("filterYear");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"filterMonth"=>$filterMonth,"filterYear"=>$filterYear);
        $this->data['machines'] = $this->FormViaFormReportModel->mttrReportMachineList($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['filterMonth'] = $filterMonth;
        $this->data['filterYear'] = $filterYear;
        $this->load->view('form_via_form/report/mttrreport/mttrreport_filter',$this->data);
    }
    /* End */

    /* Section Performance */
    public function sectionPerformanceReport(){
            
        $array_arg = array("module_id"=>$this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);

        $array_arg['fvf_main_form_id'] = $this->data['forms'] ? $this->data['forms'][0]->fvf_main_form_id : 0;
        $this->data['audits'] = $this->FormViaFormReportModel->getFormAudits($array_arg);

        $this->data['form_sections'] = $this->FormViaFormReportModel->getFormSections($array_arg);
        $this->data['form_name'] = $this->data['forms'] ? $this->data['forms'][0]->fvf_main_form_name : "";

        $this->load->view('form_via_form/report/sectionperformance_report/sectionperformance_report',$this->data);
    }
    public function sectionPerformanceReportFilter(){

        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        if($fromdate && $todate){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }

        $array_arg = array("module_id"=>$this->module_id,"fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $this->data['audits'] = $this->FormViaFormReportModel->getFormAudits($array_arg);
        $this->data['form_sections'] = $this->FormViaFormReportModel->getFormSections($array_arg);
        $this->data['form_name'] = $form_name;

        $this->load->view('form_via_form/report/sectionperformance_report/sectionperformance_report_filter',$this->data);
        
    }
    /* end*/

    /* Summary Report */
    public function summaryreportReport(){
        $fromdate = "";
        $todate = "";
        $array_arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->load->view('form_via_form/report/summaryreport/summaryreport',$this->data);
    }
    
    public function summaryreportReportFilter(){
        
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));

        $array_arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/summaryreport/summaryreport_filter',$this->data);
    }
    /* end*/

    /* Scoring report */
    public function scoringReport(){
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        $array_arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $this->data['areas'] = $this->FormViaFormReportModel->getAuditedAreas($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/scoringreport/scoringreport',$this->data);
    }
    public function scoringReportFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        $array_arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $this->data['areas'] = $this->FormViaFormReportModel->getAuditedAreas($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/scoringreport/scoringreport_filter',$this->data);
    }
    /* end */

    /* Scheduling Status report*/
    public function schedulingStatusReport(){
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"filterYear"=>$filterYear,"filterMonth"=>$filterMonth);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportList($array_arg);
        $schedulinglist_new = $this->convertArrayByGroup($schedulinglist,"fvf_main_form_id");
        $this->data['schedulinglist'] = $schedulinglist_new;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport',$this->data);
    }
    function convertArrayByGroup($schedarray,$groupfield){
        $level_arr = array();
        foreach ($schedarray as $key => &$entry) {
            $level_arr[$entry->$groupfield][$key] = $entry;
        }
        return $level_arr;
    }
    public function schedulingStatusReportFilter(){
        $filterMonth = $this->input->get("filterMonth");
        $filterYear = $this->input->get("filterYear");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"filterMonth"=>$filterMonth,"filterYear"=>$filterYear);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportList($array_arg);
        $schedulinglist_new = $this->convertArrayByGroup($schedulinglist,"fvf_main_form_id");
        $this->data['schedulinglist'] = $schedulinglist_new;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport_filter',$this->data);
    }
    public function schedulingStatusReportView($form_id){
        $array_arg = array("form_id"=>$form_id);
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportFormWiseList($array_arg);
        $this->data['schedulinglist'] = $schedulinglist;
        $this->data['form_name'] = $formdata->fvf_main_form_name;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport_view',$this->data);
    }
    /* end*/

    /* Closure Report */
    public function closureTimeFormReport(){
        
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        
        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->closureReportFormAudits($array_arg);

        $array_arg = array("fvf_main_form_id"=>$form_id,"deleted_at"=>"0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",$array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_formreport',$this->data);
    }
    public function closureTimeFormReportFilter(){
        
        $form_id = $this->input->get("form_id");  
        $form_name = $this->input->get("form_name"); 
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        
        if(!$form_id){ return;}
        if($fromdate && $todate){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }

        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->closureReportFormAudits($array_arg);

        $array_arg = array("fvf_main_form_id"=>$form_id,"deleted_at"=>"0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",$array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_formreport_filter',$this->data);
    }
    public function closureTimeTaskReport(){
        
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"todate"=>$todate,"fromdate"=>$fromdate);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        
        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->closureReportAuditsTask($array_arg);

        $array_arg = array("fvf_main_form_id"=>$form_id,"deleted_at"=>"0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",$array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        
        $this->load->view('form_via_form/report/closuretimereport/closuretimer_taskreport',$this->data);
    }
    public function closureTimeTaskReportFilter(){
        
        $form_id = $this->input->get("form_id");  
        $form_name = $this->input->get("form_name");  
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        
        if(!$form_id){ return;}
        if($fromdate && $todate){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }

        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->closureReportAuditsTask($array_arg);
        
        $array_arg = array("fvf_main_form_id"=>$form_id,"deleted_at"=>"0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms",$array_arg);
        
        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_taskreport_filter',$this->data);
    }
    /* end */

    /* MTBF advanced */
    public function mtbfAdvanced(){

        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"todate"=>$todate,"fromdate"=>$fromdate);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        
        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->mtbfAdvancedAudits($array_arg);
        $array_arg['company_id'] = $this->company_id;
        $machines = $this->FormViaFormReportModel->mtbfAdvancedMachines($array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['machines'] = $machines;
        
        $this->load->view('form_via_form/report/mtbfadvanced/mtbfadvanced',$this->data);
    }
    public function mtbfAdvancedFilter(){

        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");

        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        
        $array_arg = array("fvf_main_form_id"=>$form_id,"fromdate"=>$fromdate,"todate"=>$todate);
        $formaudits = $this->FormViaFormReportModel->mtbfAdvancedAudits($array_arg);
        $array_arg['company_id'] = $this->company_id;
        $machines = $this->FormViaFormReportModel->mtbfAdvancedMachines($array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['machines'] = $machines;
        
        $this->load->view('form_via_form/report/mtbfadvanced/mtbfadvanced_filter',$this->data);
    }
    /* End*/

    /* Schedule maintenance report */
    public function scheduleMaintenanceReport(){
        $year = date("Y");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"year"=>$year);
        $schedulelist = $this->FormViaFormReportModel->scheduleMaintenanceReportList($array_arg);
        $this->data['schedulelist'] = $schedulelist;
        $this->data['year'] = $year;
        $this->load->view('form_via_form/report/schedule_maintenance/schedule_maintenance',$this->data);
    }
    public function scheduleMaintenanceReportFilter(){
        $year = $this->input->get("filterYear");
        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"year"=>$year);
        $schedulelist = $this->FormViaFormReportModel->scheduleMaintenanceReportList($array_arg);
        $this->data['schedulelist'] = $schedulelist;
        $this->data['year'] = $year;
        $this->load->view('form_via_form/report/schedule_maintenance/schedule_maintenance_filter',$this->data);
    }
    /* End Schedule maintenance report */

    /* Audit edit*/
    public function auditMainEditAction(){
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $answer = $this->input->post("answer");
        $answer_remark = $this->input->post("answer_remark");
        if(!$fvf_main_ans_id){
            $this->session->set_flashdata('error', 'Please fill answer.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $update = array("answer_remark"=>$answer_remark,"updated_at"=>CURRENT_DATETIME);
        if($answer){ $update['answer'] = $answer; }
        $is_updated = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update);
        if(!$is_updated){
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $this->session->set_flashdata('success', 'Answer updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function auditSubEditAction(){
        $fvf_sub_ans_id = $this->input->post("fvf_sub_ans_id");
        $answer = $this->input->post("answer");
        $answer_remark = $this->input->post("answer_remark");
        if(!$fvf_sub_ans_id){
            $this->session->set_flashdata('error', 'Please fill answer.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $update = array("answer_remark"=>$answer_remark,"updated_at"=>CURRENT_DATETIME);
        if($answer){ $update['answer'] = $answer; }
        $is_updated = $this->Sitefunction->updateData("form_via_form_sub_audit_answers","fvf_sub_ans_id",$fvf_sub_ans_id,$update);
        if(!$is_updated){
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $this->session->set_flashdata('success', 'Answer updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end*/

    /* Schedule weekly Cleaning & Disinjection report */
    public function scheduleWeeklyCleaningReport(){
        
        $year = date("Y");
        $current_week = $this->weekNumber(date("Y-m-d"));
        $weekdates = $this->getStartAndEndDate($current_week,$year);
        $previous_weekdates = $this->getStartAndEndDate($current_week-1,$year);

        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"weekdates"=>$weekdates,"previous_weekdates"=>$previous_weekdates);
        $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);

        $this->data['current_week'] = $current_week;
        $this->data['weekdates'] = $weekdates;
        $this->data['schedulelist'] = $schedulelist;

        $this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport',$this->data);
    }
    
    function weekNumber($date){
        $date = new DateTime($date);
        return $week = $date->format("W");
    }
    function getStartAndEndDate($week, $year) {
      $dto = new DateTime();
      $dto->setISODate($year, $week);
      $ret['week_start'] = $dto->format('Y-m-d');
      $dto->modify('+6 days');
      $ret['week_end'] = $dto->format('Y-m-d');
      return $ret;
    }

    public function scheduleWeeklyCleaningReportFilter(){
        
        $current_week = $this->input->get("filterWeek");
        
        $year = date("Y");
        $weekdates = $this->getStartAndEndDate($current_week,$year);
        $previous_weekdates = $this->getStartAndEndDate($current_week-1,$year);

        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"weekdates"=>$weekdates,"previous_weekdates"=>$previous_weekdates);
        $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);

        $this->data['current_week'] = $current_week;
        $this->data['weekdates'] = $weekdates;
        $this->data['schedulelist'] = $schedulelist;

        $this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport_filter',$this->data);
    }

    /* end */

}

?>