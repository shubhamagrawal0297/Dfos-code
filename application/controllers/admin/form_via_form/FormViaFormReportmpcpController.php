<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormReportmpcpController extends CI_Controller {

    public function __construct()
    {

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("IOTModel");
        $this->load->model('FormViaFormDashboardModel');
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
        $fromdate = date("Y-m-d", strtotime("-7 days"));
        $todate = date("Y-m-d");
        $data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $this->load->view('form_via_form/report/report_audit_list',$data);
    }
    
   



    public function reportAuditView(){ 

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"mpcp_audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        //code_added
        $filteryear = $this->input->get("filteryear");  
        if(!empty($filteryear) && $filteryear == '2022-2023'){


        //fetch all form lists according to module id  
        $data['form_list'] = $this->FormViaFormReportModel->getFormListCondition(array("company_id"=>$this->company_id,"module_id"=>$this->module_id));
        //print_r($this->db->last_query()); die; 
        }
        
        if(!empty($filteryear) && $filteryear == '2023-2024'){
           $data['form_list'] = array();
        }
        //print_r($data['form_list']); die;
        
        //fetch all departments lists 
        $this->db->select('department_id, department_name');
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $query = $this->db->get('departments');
        $data['area_data'] = $query->result(); 

        //print_r($data['area_data']); die;
        
       
        //fetch financialYears
        $years = $this->FormViaFormMainModel->financialYears();
        $current_year = $filteryear ? $filteryear : $years[end($years)];
        $data['years'] = $years;
        $data['current_year'] = $current_year;

        $arrMonth = array('01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'May','06'=>'Jun','07'=>'Jul','08'=>'Aug','09'=>'Sep','10'=>'Oct','11'=>'Nov', '12' => 'Dec');
        $requireMonth = date('m',strtotime('-1 month'));
        $requireYear = date('Y',strtotime('-1 month'));

        $requireYearMonth = $requireYear.'-'.$requireMonth;
        $data['requireYearMonth'] = $requireYearMonth ;  
        $this->load->view('form_via_form/report/report_mpcpe_view',$data); 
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
        $type = $this->input->get('type');
        $this->data['type'] = $type;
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

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);


        $array_arg = array("fvf_main_form_id"=>$form_id,"start_date"=>$fromdate, "end_date"=>$todate,"fvf_main_audit_id"=>$fvf_main_audit_id);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y",strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y",strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;

        // echo "<pre>";print_r($this->data);exit();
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

     public function sendMainAuditReport(){
        $message = "No Data Found!";
        $this->load->model('EmailModel');
        $userids = $this->input->get("userids");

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

        if(!empty($userids)){
            $data['module_id'] = $this->module_id;
            $htmlFilter = $this->load->view('form_via_form/report/detailedreport/mail_report_data',$data,TRUE);
            $message.= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Process Report Below</p>";
            $message.= $htmlFilter;
            $message.= "</div></body></html>";
            $message.= "<br>Thanks";
            $subject = "Process Report";
            foreach ($userids as $u_k => $u_val) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$u_val);
                if($user_data && $user_data->is_email_notification == 1){
                    $email =  $user_data->email;
                    // $email = "nilesh.pandit@designx.in";
                    $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
                    // echo "<pre>";print_r($res);exit();
                    if($res)
                    {

                        $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$this->module_id,"email_id"=>$user_data->email,"type"=>"fvf_process_report","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);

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

    /* CLD report */
    public function cldDetailedReport(){
        $form_id = 787;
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
        // echo "<pre>";print_r($this->data['formquestions']);exit();
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y",strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y",strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/clddetailedreport/cld_report',$this->data);
    }
    public function cldDetailedReportFilter(){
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
        $this->load->view('form_via_form/report/clddetailedreport/cld_report_filter',$this->data);

    }
    /* end*/
    /*MIS report*/
    public function MISDetailedReport(){
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $this->data['formlist'] = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        if(!empty($this->data['formlist'])){
            foreach ($this->data['formlist'] as $key => $value) {
                $form_id = $value->fvf_main_form_id;
                $array_arg = array("fvf_main_form_id"=>$form_id,"start_date"=>$fromdate, "end_date"=>$todate);
                $this->data['formlist'][$key]->formaudits = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
                $this->data['formlist'][$key]->formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
                $this->data['formlist'][$key]->subformquestions = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
                $this->data['formlist'][$key]->formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);

            }
        }        
        $this->data['mainfieldids'] = array(34682,34619,34657,34670,34618,34620,34621,34656,34617,34758,34759,34760,34761,34762,34763,34766,34767,34768,34769,34770,34771,34772,34773,34774,34777,34778,34779,34780,34781,34782,34783,34784,34785,34788,34789,34790,34791,34792,34793,34794,34795,34796,34799,34800,34801,34802,34803,34804,34805,34806,34807,34810,34811,34812,34813,34814,34815,34816,34817,34818,34821,34822,34823,34824,34825,34826,34827,34828,34829,34832,34833,34834,34835,34836,34837,34838,34839,34840,34843,34844,34845,34846,34847,34848,34849,34850,34851,34854,34855,34856,34857,34858,34859,34860,34861,34862,34865,34866,34867,34868,34869,34870,34871,34872,34873,34876,34877,34878,34879,34880,34881,34882,34883,34884,34887,34888,34889,34890,34891,34892,34893,34894,34895,34898,34899,34900,34901,34902,34903,34904,34905,34906,34909,34910,34911,34912,34913,34914,34915,34916,34917,34920,34921,34922,34923,34924,34925,34926,34927,34928,34931,34932,34933,34934,34935,34936,34937,34938,34939,34942,34943,34944,34945,34946,34947,34948,34949,34950,34953,34954,34955,34956,34957,34958,34959,34960,34961,34964,34965,34966,34967,34968,34969,34970,34971,34972,34975,34976,34977,34978,34979,34980,34981,34982,34983,34986,34987,34988,34989,34990,34991,34992,34993,34994,34997,34998,34999,35000,35001,35002,35003,35004,35005,35008,35009,35010);
        $this->data['component_ids'] = array(34670,34766,34777,34788,34799,34810,34821,34832,34843,34854,34865,34876,34887,34898,34909,34920,34931,34942,34953,34964,34975,34986,34997,35008);
        $this->data['planttime_ids'] = array(34620,34761,34772,34783,34794,34805,34816,34827,34838,34849,34860,34871,34882,34893,34904,34915,34926,34937,34948,34959,34970,34981,34992,35003);
        $this->data['total_dt'] = array(34656,34767,34778,34789,34800,34811,34822,34833,34844,34855,34866,34877,34888,34899,34910,34921,34932,34943,34954,34965,34976,34987,34998,35009);
        $this->data['rejected_dt'] = array(34657,34768,34779,34790,34801,34812,34823,34834,34845,34856,34867,34878,34889,34900,34911,34922,34933,34944,34955,34966,34977,34988,34999,35010);
        $this->data['movement_dt'] = array(34621,34762,34773,34784,34795,34806,34817,34828,34839,34850,34861,34872,34883,34894,34905,34916,34927,34938,34949,34960,34971,34982,34993,35004);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$this->data['formlist'][0]->fvf_main_form_id);
        $this->data['fromdate'] = $fromdate ? date("m/d/Y",strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y",strtotime($todate)) : "";
        $this->load->view('form_via_form/report/misdetailedreport/mis_report',$this->data);
    }
    public function MISDetailedReportFilter(){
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
        $this->data['mainfieldids'] = array(34682,34619,34657,34670,34618,34620,34621,34656,34617,34758,34759,34760,34761,34762,34763,34766,34767,34768,34769,34770,34771,34772,34773,34774,34777,34778,34779,34780,34781,34782,34783,34784,34785,34788,34789,34790,34791,34792,34793,34794,34795,34796,34799,34800,34801,34802,34803,34804,34805,34806,34807,34810,34811,34812,34813,34814,34815,34816,34817,34818,34821,34822,34823,34824,34825,34826,34827,34828,34829,34832,34833,34834,34835,34836,34837,34838,34839,34840,34843,34844,34845,34846,34847,34848,34849,34850,34851,34854,34855,34856,34857,34858,34859,34860,34861,34862,34865,34866,34867,34868,34869,34870,34871,34872,34873,34876,34877,34878,34879,34880,34881,34882,34883,34884,34887,34888,34889,34890,34891,34892,34893,34894,34895,34898,34899,34900,34901,34902,34903,34904,34905,34906,34909,34910,34911,34912,34913,34914,34915,34916,34917,34920,34921,34922,34923,34924,34925,34926,34927,34928,34931,34932,34933,34934,34935,34936,34937,34938,34939,34942,34943,34944,34945,34946,34947,34948,34949,34950,34953,34954,34955,34956,34957,34958,34959,34960,34961,34964,34965,34966,34967,34968,34969,34970,34971,34972,34975,34976,34977,34978,34979,34980,34981,34982,34983,34986,34987,34988,34989,34990,34991,34992,34993,34994,34997,34998,34999,35000,35001,35002,35003,35004,35005,35008,35009,35010);
        $this->data['component_ids'] = array(34670,34766,34777,34788,34799,34810,34821,34832,34843,34854,34865,34876,34887,34898,34909,34920,34931,34942,34953,34964,34975,34986,34997,35008);
        $this->data['planttime_ids'] = array(34620,34761,34772,34783,34794,34805,34816,34827,34838,34849,34860,34871,34882,34893,34904,34915,34926,34937,34948,34959,34970,34981,34992,35003);
        $this->data['total_dt'] = array(34656,34767,34778,34789,34800,34811,34822,34833,34844,34855,34866,34877,34888,34899,34910,34921,34932,34943,34954,34965,34976,34987,34998,35009);
        $this->data['rejected_dt'] = array(34657,34768,34779,34790,34801,34812,34823,34834,34845,34856,34867,34878,34889,34900,34911,34922,34933,34944,34955,34966,34977,34988,34999,35010);
        $this->data['movement_dt'] = array(34621,34762,34773,34784,34795,34806,34817,34828,34839,34850,34861,34872,34883,34894,34905,34916,34927,34938,34949,34960,34971,34982,34993,35004);
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_filter',$this->data);
    }
    public function MISDetailedReportNew(){
        $form_id = 1145;
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        $array_arg = array("fvf_main_form_id"=>$form_id,"start_date"=>$fromdate, "end_date"=>$todate);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$form_id);
        // echo "<pre>";print_r($this->data['formquestions']);exit();
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y",strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y",strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_new',$this->data);
    }
    public function MISDetailedReportNewFilter(){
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
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_new_filter',$this->data);
    }
    /*end*/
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
        $this->load->view('production_report/production_checksheet_report',$this->data);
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
        if(!empty($shift_id)){
            $target_run_time = 720;
        }
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"location_id"=>$location_id,"product_type"=>$product_type);
        $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift","shift_id",$shift_id);
        $shift_arg = "";
        if(!empty($shift_data)){
            $start_time = $shift_data->start_time != '' ? $shift_data->start_time : '';
            $end_time = $shift_data->end_time != '' ? $shift_data->end_time : '';
            if($start_time != '' && $end_time != ''){
                if($shift_id == 11){
                    $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                    $date_arg = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$end_date.' '.$end_time."') ";
                }else{
                    $date_arg = " where(timestamp(created_at) between '".$todate.' '.$start_time."' and '".$todate.' '.$end_time."') ";
                }
                // $shift_arg = " and (time(created_at) between  '".$start_time."' and '".$end_time."') ";
            }
        }else{
            $date_arg = " where(date(created_at) between '".$todate."' and '".$todate."') ";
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
                    if(!empty($shift_id)){
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? round($product_kg->row()->answer / 2,2) : '';
                    }else{
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? $product_kg->row()->answer : '';
                    }
                }
            }
            $actual_production = (($product_kg_daywise / $target_run_time) * (float) $actul_run_time);
            $rowArray['product_wise_output'] = $product_kg_daywise;
            $rowArray['target_runtime'] = $target_run_time;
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
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['datalist'] = $dataArray;
        $this->load->view('production_report/production_checksheet_report_filter',$this->data);
    }

    public function shiftProductionReport(){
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
        $this->load->view('production_report/shift/shift_report',$this->data);
    }
    public function shiftProductionReportFilter(){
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
        $this->load->view('production_report/shift/shift_report_filter',$this->data);
    }
    public function dailyProductionReport(){
        $today = date('Y-m-d');
        $form_id = 1021;
        $array_arg = array("fvf_main_form_id"=>$form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->load->view('form_via_form/report/daily_production/daily_production_report',$this->data);
    }
    public function dailyProductionReportFilter(){
        $month = $this->input->get("monthSelected");
        $year = date('Y');
        $this->data['start_date'] = date('Y-m-d',strtotime($year.'-'.$month.'-01')); // hard-coded '01' for first day
        $this->data['end_date']  = date('Y-m-t',strtotime($year.'-'.$month.'-01'));
        $this->data['last_day'] = date('t',strtotime($this->data['end_date']));
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('form_via_form/report/daily_production/daily_production_report_filter',$this->data);
    }
    /* Checksheet audit list*/
    public function checksheetAuditList(){
        $report_type = $this->input->get('type');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $data['todate'] = date("m/d/Y",strtotime($todate));
        $data['report_type'] = $report_type;
        // echo $data['report_type'];exit();
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list',$data);
    }
    public function checksheetAuditFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $report_type = $this->input->get("report_type");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));  
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $data['report_type'] = $report_type;
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list_filter',$data);
    }
    public function reportSupplierAuditList(){
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        $data['fromdate'] = date("m/d/Y",strtotime($fromdate));
        $data['todate'] = date("m/d/Y",strtotime($todate));

        // $data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));
        $this->load->view('form_via_form/report/supplier_report/report_audit_list',$data);
    }
    public function reportSupplierAuditFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));  
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate));
        // echo "<pre>";print_r();exit($data['audit_list']);
        $this->load->view('form_via_form/report/supplier_report/checksheet_audit_list_filter',$data);
    }
    public function reportSupplierAuditView($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id,147);
        // echo "<pre>";print_r($data);exit();
        $data['product_control_data'] = $this->FormViaFormReportModel->product_control_data($fvf_main_audit_id,148);
        $data['process_control_data'] = $this->FormViaFormReportModel->process_control_data($fvf_main_audit_id,163);
        $data['system_control_data'] = $this->FormViaFormReportModel->system_control_data($fvf_main_audit_id,164);
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data($fvf_main_audit_id);

        $this->load->view('form_via_form/report/supplier_report/report_audit_view',$data);
    }
    public function report_savepdf($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id,147);
        $data['product_control_data'] = $this->FormViaFormReportModel->product_control_data($fvf_main_audit_id,148);
        $data['process_control_data'] = $this->FormViaFormReportModel->process_control_data($fvf_main_audit_id,163);
        $data['system_control_data'] = $this->FormViaFormReportModel->system_control_data($fvf_main_audit_id,164);
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data($fvf_main_audit_id);
        $this->load->view('form_via_form/report/supplier_report/supplier_report_pdf',$data);
    }

    public function checksheetAuditPDFreport($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_formdata'] = $this->FormViaFormReportModel->getMainFormDataReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_pdfreport',$data);
    }
    public function checksheetAuditView($fvf_main_audit_id){
        $rp_type = $this->input->get("rp_type");
        $main_audit = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_audit'] = $main_audit;
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$main_audit->area_id,"resource_id"=>$main_audit->resource_id,"subresource_id"=>$main_audit->subresource_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['resource_name'] = $infra_data->resource_name;
        $data['subresource_name'] = $infra_data->subresource_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['rp_type'] = $rp_type;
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


    public function ncReportListCron(){

        $report_type = $this->input->get('type');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-7 day"));
        
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"report_type"=>$report_type); 

        print_r($arg); die;
        $nc_list = $this->FormViaFormReportModel->getNCReportNClistNew($arg);
       

        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);
        $table_columns = array("ID",
                               "Audit Date",
                               "Checksheet",
                               "Site",
                               "Plant",
                               "Area",
                               "Audited By",
                               "Section",
                               "Question",
                               "Answer",
                               "Answer Remark",
                               "Answer Image",
                               "Responsiblity",
                               "Target Date",
                               "NC Status",
                               "Completion Date",
                               "Completion Remark",
                               "Completion Image"
                             );
        $column = 0;
        foreach($table_columns as $field){
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }
        

        $excel_row = 2;
        
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn(); 
        foreach ($nc_list as $key_a => $value_a) {
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $value_a->fvf_main_ans_id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value_a->audit_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value_a->fvf_main_form_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value_a->site_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value_a->plant_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value_a->area_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value_a->audited_by);
            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value_a->fvf_section_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value_a->fvf_main_field_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value_a->answer);
            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value_a->answer_remark);
            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value_a->answer_image);
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $value_a->task_responsibility_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $value_a->task_target_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $value_a->task_status_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $value_a->task_completion_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(16 , $excel_row, $value_a->task_remark);
            $object->getActiveSheet()->setCellValueByColumnAndRow(17 , $excel_row, $value_a->task_completion_image);
            $object->getActiveSheet()->getStyle('A1:'.$highestColumn."1")->getFont()->setBold(true);
            $excel_row++;
        
        }

        
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        ob_start();
        $object_writer->save('php://output');
        $excelOutput = ob_get_contents();
        ob_end_clean();
        $attach = $excelOutput; 

        $subject = "NC Schedule Report";
        /*$message = "<p>Dear Jhon Doe ,</p>";
        $message .="<p>Please find attachment for nc schedule report.</p>";*/
        
        //$res = $this->EmailModel->sendEmail("testsubhanshu@gmail.com",null,$subject,$message,null,$attach,"excel_report");

        //echo "<pre>"; print_r($res); die;                               
        $users = $this->User->getNcuserLists();
        
        /*foreach($users as $user){ 
            $message = "<p>Dear ".$user->name." ,</p>";
            $message .="<p>Please find attachment for nc schedule report.</p>";
            
            $user_email = $user->email;
            $res = $this->EmailModel->sendEmail($user_email,null,$subject,$message,null,$attach,"excel_report");    
        }*/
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

                        $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$this->module_id,"email_id"=>$user_data->email,"type"=>"fvf_nc_report","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);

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
            
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/admin/form_via_form/FormViaFormReportmpcpController.php > deleteFormAudit');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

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
        if($answer || $answer == 0){ $update['answer'] = $answer; }
        $is_updated = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$fvf_main_ans_id,$update);
        if(!$is_updated){
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$fvf_main_ans_id),"fvf_main_audit_id")[0] ?? "";
        if($audit_data->fvf_main_audit_id){
            $update_adt = array("is_hide_inserted"=>0);
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$audit_data->fvf_main_audit_id,$update_adt);

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($audit_data->fvf_main_audit_id, 'application/controllers/admin/form_via_form/FormViaFormReportmpcpController.php > auditMainEditAction');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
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
        if($answer || $answer == 0){ $update['answer'] = $answer; }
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
        // echo "<pre>";print_r($previous_weekdates);exit();

        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"weekdates"=>$weekdates,"previous_weekdates"=>$previous_weekdates,"current_week" => $current_week);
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

        $array_arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"weekdates"=>$weekdates,"previous_weekdates"=>$previous_weekdates,"current_week" => $current_week);
        $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);

        $this->data['current_week'] = $current_week;
        $this->data['weekdates'] = $weekdates;
        $this->data['schedulelist'] = $schedulelist;

        $this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport_filter',$this->data);
    }

    /* end */

    public function formReportAuditEditView(){
        $answer_data = $this->input->get("answer_data");
        $this->load->view("form_via_form/report/detailedreport/report_formaudits_edit_answer",["answer_data"=>(object)$answer_data]);
    }

    /* PM schedule report */
    public function pmScheduleReport(){
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        $this->data['plants'] = $this->FormViaFormReportModel->pmSchedulePlantList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_role"=>$this->user_role,"user_id"=>$this->user_id));
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        $plant_ids = array_column($this->data['plants'], "plant_id");
        $plant_ids = implode(',',$plant_ids);
        $this->data['plant_users'] = $this->FormViaFormReportModel->getPlantUsers($plant_ids);
        $this->load->view('form_via_form/report/pm_schedule/pm_schedule',$this->data);
    }
    public function pmScheduleReportAjax(){

        $postData = $this->input->post();

        $fromdate = date("Y-m-d",strtotime($postData['fromdate']));
        $todate = date("Y-m-d",strtotime($postData['todate']));

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"is_total"=>1);
        $totalRecords = $this->FormViaFormReportModel->pmScheduleReportList($arg_total);
        
        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"area_id"=>$postData['area_id'],"plant_id"=>$postData['plant_id'],"resource_id"=>$postData['resource_id'],"subresource_id"=>$postData['subresource_id'],"is_limit"=>1,"audit_type"=>$postData["audit_type"],"frequency_type"=>$postData["frequency_type"],"rowperpage"=>$rowperpage,"start"=>$start,"user_id"=>$this->user_id,"user_role"=>$this->user_role);
        // echo "<pre>";
        // print_r($arg);exit();
        $records = $this->FormViaFormReportModel->pmScheduleReportList($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->pmScheduleReportList($arg);


        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    
    public function pmScheduleReportMail(){
        $email_ids = $this->input->post('email_ids');
        $fromdate = $this->input->post('fromdate');
        $todate = $this->input->post('todate');
        $plant_id = $this->input->post('plant_id');
        $pm_done_status = $this->input->post('pm_done_status');
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        if(!$email_ids){
            $this->session->set_flashdata('error', 'error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"plant_id"=>$plant_id,"pm_done_status"=>$pm_done_status);
        $records = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        
        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);
        $table_columns = array("FORM NAME",strtoupper($infra_label->plant),strtoupper($infra_label->area)." ID",strtoupper($infra_label->area),strtoupper($infra_label->resource)." ID",strtoupper($infra_label->resource),strtoupper($infra_label->subresource)." ID",strtoupper($infra_label->subresource),"FREQUENCY","PLAN FROM","PLAN TO","USERS","PM DONE-DATE","PM DONE-BY","APPROVERS","APPROVAL STATUS");
        $column = 0;
        foreach($table_columns as $field){
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }

        $excel_row = 2;
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn();

        foreach ($records as $key_a => $value_a) {
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $value_a->fvf_main_form_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value_a->plant_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value_a->area_id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value_a->area_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $value_a->resource_id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $value_a->resource_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value_a->subresource_id);
            $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value_a->subresource_name);
            $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value_a->fvf_schedule_frequency);
            $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value_a->fvf_schedule_startdate);
            $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value_a->fvf_schedule_enddate);
            $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value_a->fvf_schedule_users);
            $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $value_a->last_audit_date);
            $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $value_a->last_audited_by);
            $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $value_a->approver_users);
            $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $value_a->approval_status);
            $object->getActiveSheet()->getStyle('A1:'.$highestColumn."1")->getFont()->setBold(true);
            $excel_row++;
        }
        
        //email code
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        ob_start();
        $object_writer->save('php://output');
        $excelOutput = ob_get_contents();
        ob_end_clean();
        $attach = $excelOutput;
        
        $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$this->module_id),"module_name")[0] ?? "";
        $subject = "PM Schedule Report - ".$module_data->module_name;
        
        foreach($email_ids as $email){
            $user_data = $this->Sitefunction->fetchData("users",array("email"=>$email,"deleted_at"=>"0000-00-00 00:00:00"),"firstname,lastname,email,user_id,company_id")[0] ?? "";
            $message = "<p>Dear ".$user_data->firstname." ".$user_data->lastname.",</p>";
            $message .="<p>Please find attachment for pm schedule report.</p>";
            $res = $this->EmailModel->sendEmail($user_data->email,null,$subject,$message,null,$attach,"excel_report");

            if($res):
                $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$this->module_id,"email_id"=>$user_data->email,"type"=>"fvf_pmschedule_report","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
        }
        
        redirect($_SERVER['HTTP_REFERER']);
        $this->session->set_flashdata('success', 'Mail sent successfully.');
    }

    public function pmScheduleReportFilter(){
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $plant_id = $this->input->get("plant_id");
        $area_id = $this->input->get("area_id");
        $resource_id = $this->input->get("resource_id");
        $subresource_id = $this->input->get("subresource_id");
        $fromdate = date("Y-m-d",strtotime($fromdate));
        $todate = date("Y-m-d",strtotime($todate));
        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"area_id"=>$area_id,"plant_id"=>$plant_id,"resource_id"=>$resource_id,"subresource_id"=>$subresource_id);
        $this->data['list'] = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        $this->load->view('form_via_form/report/pm_schedule/pm_schedule_filter',$this->data);
    }
    /* end */

    /* audit date change*/
    public function auditDateChangeStore(){
        
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $audit_date = $this->input->post("audit_date");

        if(!$fvf_main_audit_id || !$audit_date){
            redirect($_SERVER['HTTP_REFERER']);
        }

        $audit_date = date('Y-m-d',strtotime($audit_date));

        $this->db->query("UPDATE form_via_form_main_audits SET created_at = CONCAT('".$audit_date." ', TIME(created_at)) , updated_at = CONCAT('".$audit_date." ', TIME(updated_at)) WHERE fvf_main_audit_id = ".$fvf_main_audit_id."");
        
        $this->db->query("UPDATE form_via_form_main_audit_answers SET created_at = CONCAT('".$audit_date." ', TIME(created_at)) , updated_at = CONCAT('".$audit_date." ', TIME(updated_at)) WHERE fvf_main_audit_id = ".$fvf_main_audit_id."");

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/admin/form_via_form/FormViaFormReportmpcpController.php > auditDateChangeStore');
        //end@mitesh@16122025#ProcessQueueForFvfCombined

        $this->session->set_flashdata('success', 'Audit date changed for audit_id.'.$fvf_main_audit_id);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    /* Checksheet Audit Report New*/
    public function checksheetAuditListNew($fvf_main_form_id){
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fromdate'] = date("m/d/Y", strtotime("-30 day"));
        $data['todate'] = date("m/d/Y");
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list_new',$data);
    }
    public function checksheetAuditListNewFilter(){

        $postData = $this->input->post();

        $fromdate = date("Y-m-d",strtotime($postData['fromdate']));
        $todate = date("Y-m-d",strtotime($postData['todate']));
        $fvf_main_form_id = $postData['fvf_main_form_id'];

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_name,fvf_main_form_id")[0] ?? "";

        if(!$formdata){
            echo json_encode(array());
        }

        $arg_total = array("fromdate"=>$fromdate,"todate"=>$todate,"fvf_main_form_id"=>$fvf_main_form_id,"is_total"=>1);
        $totalRecords = $this->FormViaFormReportModel->getReportChecksheetAuditList($arg_total);
                
        $arg = array("fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"fvf_main_form_id"=>$fvf_main_form_id,"formdata"=>$formdata);
        $records = $this->FormViaFormReportModel->getReportChecksheetAuditList($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->getReportChecksheetAuditList($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    /* End */

    /* Process Stock Report */
    public function processStockReport(){
        $array_arg = array("module_id"=>$this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['form_id'] = 2237;
        $arg = array("form_id"=>$this->data['form_id'],"user_id"=>$this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->getProcessStockReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/process_stock_report',$this->data);
    }
    /* end */

    /* Process Report */
    public function processReport(){
        $arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"user_id"=>$this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->processReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/process_report',$this->data);
    }
    public function processReportFilter(){
        $filterYear = $this->input->get('filterYear');
        $filterMonth = $this->input->get('filterMonth');
        $arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"user_id"=>$this->user_id,"year"=>$filterYear,"month"=>$filterMonth);
        $records = $this->FormViaFormReportModel->processReport($arg);
        print_r(json_encode($records));
    }
    public function materialReworkReport(){
        $arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"user_id"=>$this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->materialReworkReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/material_rework_report',$this->data);
    }
    public function materialReworkReportFilter(){
        $filterYear = $this->input->get('filterYear');
        $filterMonth = $this->input->get('filterMonth');
        $arg = array("module_id"=>$this->module_id,"company_id"=>$this->company_id,"user_id"=>$this->user_id,"year"=>$filterYear,"month"=>$filterMonth);
        $records = $this->FormViaFormReportModel->materialReworkReport($arg);
        print_r(json_encode($records));
    }
    /* end */

    /* Energy consumption report */
    public function energyConsumption(){
        $array_arg = array("module_id"=>$this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['fvf_main_form_id'] = $this->data['forms'][0]->fvf_main_form_id ?? 0;
        $this->load->view('form_via_form/report/energy_consumption/energy_consumption',$this->data);
    }
    public function energyConsumptionFilter(){

        $postData = $this->input->post();

        $form_id = $postData['form_id'];

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"is_total"=>1,"form_id"=>$form_id);
        $totalRecords = $this->FormViaFormReportModel->energyConsumptionReport($arg_total);
        
        $arg = array("module_id"=>$this->module_id,"fromdate"=>$fromdate,"todate"=>$todate,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"form_id"=>$form_id);
        $records = $this->FormViaFormReportModel->energyConsumptionReport($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->energyConsumptionReport($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    /* end */
}

?>