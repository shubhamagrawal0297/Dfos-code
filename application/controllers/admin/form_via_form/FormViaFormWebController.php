<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormWebController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");
    }
    public function superDashboard(){
        $shift_id = $this->input->get("shift");
        $today = date('Y-m-d');
        $form_id = 1021;
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($form_id);
        $this->data['product_list'] = $this->FormViaFormReportModel->getSubmittedProductList($form_id);
        $this->load->view('production_report/web/production_report',$this->data);
    }
    public function productionReportfilterNew(){
        $fvf_main_form_id = 1021;
        $fromdate = $this->input->get("fromdate");
        $todate = date("Y-m-d",strtotime($fromdate));  
        $shift_id = $this->input->get("shift_id");
        $location_id = $this->input->get("location_id");
        $product_type = $this->input->get("product_type");
        $data['today'] = $todate;
        $dataArray = array();
        $target_run_time = 1440;
        $target_runtime = 720;
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"location_id"=>$location_id,"product_type"=>$product_type);
        $shiftA = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",10);
        $shiftB = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",11);
        $date_argA = "";
        $date_argB = "";
        $date_arg = " where(date(created_at) between '".$todate."' and '".$todate."') ";
        if(!empty($shiftA)){
            $start_time = $shiftA->start_time != '' ? $shiftA->start_time : '';
            $end_time = $shiftA->end_time != '' ? $shiftA->end_time : '';
            if($start_time != '' && $end_time != ''){
                $date_argA = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$todate.' '.$end_time."') ";
            }
        }
        if(!empty($shiftB)){
            $start_time = $shiftB->start_time != '' ? $shiftB->start_time : '';
            $end_time = $shiftB->end_time != '' ? $shiftB->end_time : '';
            if($start_time != '' && $end_time != ''){
                $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                $date_argB = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$end_date.' '.$end_time."') ";
            }
        }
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
            $actul_run_timeA = 0;
            $actul_run_timeB = 0;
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
                            $sql_qq = "select sum(".$columns_name.") as total_tag_sum from ".$table_name." ".$date_arg;
                            // echo $sql_qq.'<br>';
                            $total_tagdata = $this->db->query($sql_qq);
                            if($total_tagdata->num_rows() > 0){
                                $actul_run_time = $total_tagdata->row()->total_tag_sum;
                            }
                            $sql_A = "select sum(".$columns_name.") as total_tag_sum from ".$table_name." ".$date_argA;
                            // echo $sql_A.'<br>';
                            $total_tagdataA = $this->db->query($sql_A);
                            if($total_tagdataA->num_rows() > 0){
                                $actul_run_timeA = $total_tagdataA->row()->total_tag_sum;
                            }
                            $sql_B = "select sum(".$columns_name.") as total_tag_sum from ".$table_name." ".$date_argB;
                            // echo $sql_B.'<br>';
                            $total_tagdataB = $this->db->query($sql_B);
                            if($total_tagdataB->num_rows() > 0){
                                $actul_run_timeB = $total_tagdataB->row()->total_tag_sum;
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
            $product_kg_shift =  0;
            if(!empty($product_type) && !empty($resource_name)){
                $fvf_main_form_id_new = 1020;
                $sql_query = "select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_audit_id in(select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_form_id = 1020 and answer = '".$product_type."' and fvf_main_field_type = 'Material') and fvf_main_form_id = 1020  and answer = '".$resource_name."' and fvf_main_field_type = 'Resource';";
                $last_result = $this->db->query($sql_query);
                $fvf_main_audit_id = $last_result->num_rows() > 0 ? $last_result->row()->fvf_main_audit_id : "";
                if(!empty($fvf_main_audit_id)){
                    $product_kg = $this->db->query("SELECT answer FROM form_via_form_main_audit_answers where fvf_main_form_id = 1020 and fvf_main_audit_id = ".$fvf_main_audit_id." and fvf_main_field_id = 28522 ;");
                        $product_kg_shift = $product_kg->num_rows() > 0 ? round($product_kg->row()->answer / 2,2) : '';
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? $product_kg->row()->answer : '';
                }
            }
            $actual_production = (($product_kg_daywise / $target_run_time) * (float) $actul_run_time);
            $actual_productionA = (($product_kg_shift / $target_runtime) * (float) $actul_run_timeA);
            $actual_productionB = (($product_kg_shift / $target_runtime) * (float) $actul_run_timeB);
            $rowArray['product_wise_output'] = $product_kg_daywise;
            $rowArray['product_kg_shifta'] = $product_kg_shift;
            $rowArray['product_kg_shiftb'] = $product_kg_shift;
            $rowArray['target_runtime'] = $target_run_time;
            $rowArray['actual_runtime'] = $actul_run_time;
            $rowArray['actual_production'] = round($actual_production,2);
            $rowArray['actual_productionA'] = round($actual_productionA,2);
            $rowArray['actual_productionB'] = round($actual_productionB,2);
            if($end_datetime != "" && $start_datetime != ""){
                $selectedDate = strtotime($todate);
                $startdate = strtotime($start_datetime);
                $enddate = strtotime($end_datetime);
                if (($selectedDate >= $startdate) && ($selectedDate <= $enddate)){
                    $dataArray[$key] = $rowArray;
                }
            }
        }
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['datalist'] = $dataArray;
        $this->load->view('production_report/web/production_report_filter',$this->data);
    }
}