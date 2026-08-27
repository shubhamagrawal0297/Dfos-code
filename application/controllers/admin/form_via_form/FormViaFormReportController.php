<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');
//ini_set("display_errors", 1);
class FormViaFormReportController extends CI_Controller
{

    public function __construct()
    {

        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model("FormViaFormMainModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("FormViaFormSecondaryModel");
        $this->load->model("IOTModel");

        /* Web view Report */
        $url_module_id = $this->input->get("module_id");
        $Authorization = $this->input->get("Authorization");
        $arg = array("module_id" => $url_module_id, "Authorization" => $Authorization);
        $is_web_view = $this->User->validateIsWebViewCall($arg);
        if (!$is_web_view) {
            if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
                redirect("login", 'refresh');
                die();
            }
        }
        /* end */

        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);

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

    public function reportAuditList()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        // $fromdate = date("Y-m-d", strtotime("-60 days"));
        // $todate = date("Y-m-d");
        // $data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id,"fromdate"=>$fromdate,"todate"=>$todate));

        //@mitesh@30102024
        $token = generate_csrf_token("custom_csrf_token_fvf_audit_delete");
        $data['csrf'] = $token;

        $this->load->view('form_via_form/report/report_audit_list', $data);
    }
    // function to make filter and pagintion of audit report #vipin@14Apr2023
    public function reportAuditListFilter()
    {


        // $fromdate = date("Y-m-d", strtotime("-60 days"));
        // $todate = date("Y-m-d");
        $postData = $this->input->post();

        ## Read value
        $fromdate_post = explode('/', $postData['mindate']);
        $todate_post = explode('/', $postData['maxdate']);
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value 


        $fromdate = $fromdate_post[2] . '-' . $fromdate_post[0] . '-' . $fromdate_post[1];
        $todate = $todate_post[2] . '-' . $todate_post[0] . '-' . $todate_post[1];
        $arg_total = array("company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id" => $this->plant_id, "fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "is_total" => 1);

        $totalRecords = $this->FormViaFormReportModel->getReportAuditListFilter($arg_total);

        $arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id" => $this->plant_id, "fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_role" => $this->user_role);
        $records = $this->FormViaFormReportModel->getReportAuditListFilter($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->getReportAuditListFilter($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    public function showAuditQrCode($fvf_main_audit_id)
    {
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $url = site_url() . "api/v3/formviaform/audit-detail/$fvf_main_audit_id?user_id=" . $this->user_id . "&is_QRscan=1";
        $api_response = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization, true);
        $data['api_response'] = $api_response;
        // @kiran@31122025 - FR - Option to set dynamic information on audit QR code.
        if ($api_response->Root && $api_response->Root->other_data->fvf_main_form_id) {
            $formData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $api_response->Root->other_data->fvf_main_form_id), "fvf_main_form_name,show_auditqr_dynamicdata")[0] ?? "";
            $data['show_auditqr_dynamicdata'] = $formData->show_auditqr_dynamicdata;
            $data['audit_created_at'] = $api_response->Root->other_data->audit_created_at;
        }
        //end@kiran@31122025
        $this->load->view('form_via_form/report/report_audit_scanner', $data);
    }

    public function reportAuditView($fvf_main_audit_id)
    {
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        // get secondary form audit data #vipin@16May2023
        $data['secondary_audits'] = $this->FormViaFormReportModel->getSecondaryFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        //degbugger added and commented (subhanshu)
        $array_arg = array("fvf_main_audit_id" => $fvf_main_audit_id);
        // echo "<pre>"; print_r($data); die; 
        $this->load->view('form_via_form/report/report_audit_view', $data);
    }

    /*Nilesh Work Start*/
    public function remarkView()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_main_form_id'] = $data['main_audit']->fvf_main_form_id; //@maulik@20092024 - ##sendObservationsBOT pass fvf_main_form_id
        $this->load->view('form_via_form/report/supplier_report/remark_view', $data);
    }


    /*public function remarkViewStatus(){

        $idArr = $this->input->post("add_idArr");
        $remove_idArr = $this->input->post("remove_idArr");  
        $updateData =  array('is_remark_checked' => 1);
        $removeData = array('is_remark_checked' => 2);

        $arr = explode(",",$idArr);
        foreach($arr as $id){

            $this->FormViaFormReportModel->updatetable('form_via_form_main_audit_answers', $updateData, 'fvf_main_ans_id',$id); 
         }

         $removeArr = explode(",",$remove_idArr);
         foreach($removeArr as $id){

            $this->FormViaFormReportModel->updatetable('form_via_form_main_audit_answers', $removeData, 'fvf_main_ans_id',$id); 
         }
     }*/



    public function remarkViewStatus()
    {

        //echo "<pre>"; print_r($_POST); die;
        $idArr = $this->input->post("add_idArr");
        $remove_idArr = $this->input->post("remove_idArr");
        $updateData = array('is_remark_checked' => 1);
        $removeData = array('is_remark_checked' => 2);
        $defaultIds = $_POST['defaultCheckArr'];
        $defaultIdArr = explode(",", $defaultIds);
        $removeArr = explode(",", $remove_idArr);
        $results = array_intersect($removeArr, $defaultIdArr);
        //print_r($results); die; 

        foreach ($results as $key => $value) {

            $index = array_search($value, $defaultIdArr, true);
            if ($index !== false) {
                unset($defaultIdArr[$index]);
            }
        }


        $arr = explode(",", $idArr);
        foreach ($arr as $id) {

            $this->FormViaFormReportModel->updatetable('form_via_form_main_audit_answers', $updateData, 'fvf_main_ans_id', $id);
            $auditIdQueue = $this->Sitefunction->getAuditId($id);
            if ($auditIdQueue) {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > remarkViewStatus');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }

        //$removeArr = explode(",",$remove_idArr);
        foreach ($removeArr as $id) {

            $this->FormViaFormReportModel->updatetable('form_via_form_main_audit_answers', $removeData, 'fvf_main_ans_id', $id);
            $auditIdQueue = $this->Sitefunction->getAuditId($id);
            if ($auditIdQueue) {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > remarkViewStatus');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }


        foreach ($defaultIdArr as $key => $id) {
            $this->FormViaFormReportModel->updatetable('form_via_form_main_audit_answers', $updateData, 'fvf_main_ans_id', $id);
            $auditIdQueue = $this->Sitefunction->getAuditId($id);
            if ($auditIdQueue) {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > remarkViewStatus');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }
    }

    public function consolidatedAuditList()
    {
        $this->data['form_list'] = $this->FormViaFormReportModel->getFormList(array("company_id" => $this->company_id, "plant_id" => $this->plant_id));
        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id" => $this->plant_id));
        $this->load->view('form_via_form/report/report_consolidated_audit_list', $this->data);
    }

    public function consolidatedReportView()
    {
        $form_id = $this->input->get('form_id');
        $this->data['mainQue'] = $this->FormViaFormReportModel->getMainformQueData(array('form_id' => $form_id, "company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id", $this->plant_id));
        $this->data['audits'] = $this->FormViaFormReportModel->getConsolidatedReportAuditlist(array('form_id' => $form_id));
        $audit_array = array();

        foreach ($this->data['audits'] as $key_a => $value_a) {
            $audit_array[$key_a]['username'] = $value_a->firstname . ' ' . $value_a->lastname;
            $audit_array[$key_a]['audit_date'] = $value_a->created_at;
            $ans_arrya = array();
            foreach ($this->data['mainQue'] as $keyQ => $value_q) {
                $array_arg_new = array("fvf_main_audit_id" => $value_a->fvf_main_audit_id, "fvf_main_field_id" => $value_q['fvf_main_field_id']);
                $answer = $this->FormViaFormReportModel->getQuestionAnswer($array_arg_new);

                $ans_arrya[$keyQ] = (!empty($answer->answer) ? $answer->answer : '');
            }
            $audit_array[$key_a]['answer'] = $ans_arrya;
        }

        $this->data['audit_data'] = $audit_array;
        $this->data['form_list'] = $this->FormViaFormReportModel->getFormList(array("company_id" => $this->company_id, "plant_id" => $this->plant_id));
        $this->data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id" => $this->plant_id));

        $this->load->view('form_via_form/report/report_consolidated_audit_details', $this->data);
    }

    public function consolidatedReportGenerate()
    {
        $form_id = $this->input->get('form_id');
        $mainQue = $this->FormViaFormReportModel->getMainformQueData(array('form_id' => $form_id, "company_id" => $this->company_id, "module_id" => $this->module_id, "plant_id", $this->plant_id));
        if (empty($mainQue)) {
            return;
        }

        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);

        $audits = $this->FormViaFormReportModel->getConsolidatedReportAuditlist(array('form_id' => $form_id));
        /* development / production */

        $table_columns = array("Username", "Date");
        foreach ($mainQue as $key => $row) {
            $table_columns[] = $row['fvf_main_field_name'];
        }

        $column = 0;
        foreach ($table_columns as $field) {
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }

        $excel_row = 2;
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn();

        foreach ($audits as $key_a => $value_a) {
            $username = $value_a->firstname . ' ' . $value_a->lastname;
            $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $username);
            $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value_a->created_at);

            foreach ($mainQue as $keyQ => $value_q) {
                $keycolumn = $keyQ + 2;
                $array_arg_new = array("fvf_main_audit_id" => $value_a->fvf_main_audit_id, "fvf_main_field_id" => $value_q['fvf_main_field_id']);

                $answer = $this->FormViaFormReportModel->getQuestionAnswer($array_arg_new);

                $object->getActiveSheet()->setCellValueByColumnAndRow($keycolumn, $excel_row, $answer ? $answer->answer : "");
            }

            $object->getActiveSheet()->getStyle('A1:' . $highestColumn . "1")->getFont()->setBold(true);
            $excel_row++;
        }
        //download code
        $name = "Consolidated_Report_" . substr(md5(uniqid(rand(1, 6))), 0, 10);
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $name . '.xls"');
        $object_writer->save('php://output');
    }

    /* Detailed report */

    public function reportformlist()
    {
        $type = $this->input->get('type');

        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"form_report");
        if(isset($type) && $type == 'checksheetaudit'){
            $arg['report_type'] = 'checksheet_audit_report';
        }
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $this->data['type'] = $type;
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $this->data['formlist'] = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        $this->load->view('form_via_form/report/detailedreport/report_formlist', $this->data);
    }

    public function reportformaudits($form_id)
    {

        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        if ($fvf_main_audit_id) {
            $todate = NULL;
            $fromdate = NULL;
        }

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "user_role" => $this->user_role, "user_id" => $this->user_id);

        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);


        $array_arg = array("module_id" => $this->module_id, "fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "fvf_main_audit_id" => $fvf_main_audit_id, "user_role" => $this->user_role, "user_id" => $this->user_id);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['secondary_form_list'] = $this->FormViaFormSecondaryModel->getSecondaryFormListByMainForm($form_id);
        // echo $this->db->last_query();exit();

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);

        $this->data['secondaryFormQue'] = $this->FormViaFormReportModel->getSecondaryFormQues($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;

        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('form_via_form/report/detailedreport/report_formaudits', $this->data);
    }
    //vipin@08Mar2024
    public function newreportformaudits($form_id)
    {

        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "user_role" => $this->user_role, "user_id" => $this->user_id);

        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);
        $this->data['secondary_form_list'] = $this->FormViaFormSecondaryModel->getSecondaryFormListByMainForm($form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";

        $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id" => $this->module_id, "report_type" => "form_report"));
        $id = array_search('is_secondary_filter', array_column($report_columns, 'report_column_type'));
        if ($id !== false) {
            $is_secondary_filter = $report_columns[$id];
            $is_secondary_filter->is_display = $is_secondary_filter->is_column_dipslay;
        } else {
            $is_secondary_filter->is_display = false;
        }
        $this->data['is_secondary_filter'] = $is_secondary_filter;

        $this->load->view('form_via_form/report/detailedreport/report_formaudits_new', $this->data);
    }

    //vipinnew#04Mar2024
    public function formReportAuditFilterAjax()
    {
        //=============================================================
        ## Read value
        $postData = $this->input->post();
        $form_id = $postData["fvf_main_form_id"];
        $onlyHeaders = $postData["onlyHeaders"];
        $this->data['secondaryFormId'] = $postData["secondaryFormId"];
        $this->data['secondaryFormQueFilter'] = $postData["secondaryFormQue"];
        $fromdate = $postData["fromdate"];
        $todate = $postData["todate"];
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));


        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value


        $array_arg = array("searchValue" => $searchValue, "module_id" => $this->module_id, "fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "user_role" => $this->user_role, "user_id" => $this->user_id, "is_total" => 1);
        $totalRecords = $this->FormViaFormReportModel->detailedReportFormAuditsNew($array_arg);

        $array_arg = array("searchValue" => $searchValue, "module_id" => $this->module_id, "fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "user_role" => $this->user_role, "user_id" => $this->user_id, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start);
        $formaudits = $this->FormViaFormReportModel->detailedReportFormAuditsNew($array_arg);
        // print_r( $formaudits);
        // exit;
        // echo $this->db->last_query();
        $array_arg['is_limit'] = 0;
        $array_arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->detailedReportFormAuditsNew($array_arg);


        // $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAuditsNew($array_arg);
        // echo $this->db->last_query();exit();
        $formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $subformquestions = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $secondaryFormQue = $this->FormViaFormReportModel->getSecondaryFormQues($array_arg);
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);

        //=============================================================
        // report column code
        $report_columns = $this->ReportColumnDynamicModel->reportColumnsDisplay(array("module_id" => $this->module_id, "report_type" => "form_report"));
        $id = array_search('is_secondary_filter', array_column($report_columns, 'report_column_type'));
        if ($id !== false) {
            $is_secondary_filter = $report_columns[$id];
        } else {
            $is_secondary_filter->is_display = false;
        }
        $sr_no = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "sr_no");
        $area_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "area_column");
        $sku_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "sku_column");
        $breadkdown_raised = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "breadkdown_raised");
        $breadkdown_closed = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "breadkdown_closed");
        $breakdown_completionRemark = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "breakdown_completionRemark");
        $breakdown_completionImage = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "breakdown_completionImage");
        $start_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "start_date");
        $end_dateColumn = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "end_date");
        $mttr_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "mttr_column");
        $mttr2_column = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "mttr2_column");
        $prod_loss_bd = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "prod_loss_bd");
        $qrcode_clm = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "audit_qr_code");
        $qty = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "qty");
        $qty_approved_by = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "qty_approved_by");
        $mttr_secondary = $this->ReportColumnDynamicModel->findReportColumnName($report_columns, "mttr_secondary");
        if ($onlyHeaders) {
            $columnsToDisplay = [];
            if ($sr_no->is_display) {
                $columnsToDisplay[] = $sr_no->columnName;
            }

            if ($start_dateColumn->is_display) {
                $columnsToDisplay[] = $start_dateColumn->columnName;
            }

            if ($area_column->is_display) {
                $columnsToDisplay[] = $area_column->columnName;
            }

            if ($sku_column->is_display) {
                $columnsToDisplay[] = $sku_column->columnName;
            }

            if ($formdata->is_fvf_main_resource) {
                $columnsToDisplay[] = $formdata->fvf_main_resource_question ? $formdata->fvf_main_resource_question : "Resource";
            }

            if ($formdata->fvf_main_subresource_question) {
                $columnsToDisplay[] = $formdata->fvf_main_subresource_question;
            }

            foreach ($formquestions as $value) {
                $columnsToDisplay[] = $value->fvf_main_field_mask_name ? $value->fvf_main_field_mask_name : $value->fvf_main_field_name;
                if ($value->fvf_main_field_type == 'Material' && $value->is_value && $qty->is_display) {
                    $columnsToDisplay[] = "Qty";
                }
                if ($value->is_value_approval && $qty_approved_by->is_display) {
                    $columnsToDisplay[] = "Approved By";
                }
            }

            if ($formdata->is_hira_checksheet) {
                $columnsToDisplay[] = "RPN";
                $columnsToDisplay[] = "Risk Category";
            }

            $tmp_subform_id = 0;
            foreach ($subformquestions as $value) {
                if ($tmp_subform_id != $value->fvf_sub_form_id) {
                    $subform_data = $this->Sitefunction->fetchData("form_via_form_sub_forms", ["fvf_sub_form_id" => $value->fvf_sub_form_id], "fvf_sub_form_name");
                    $subform_name = $subform_data[0]->fvf_sub_form_name ?? "";
                    $columnsToDisplay[] = "$subform_name Submission Date";
                }
                $tmp_subform_id = $value->fvf_sub_form_id;
                $columnsToDisplay[] = $value->fvf_sub_field_mask_name ? $value->fvf_sub_field_mask_name : $value->fvf_sub_field_name;
            }

            $additionalColumns = [
                $breadkdown_raised,
                $breadkdown_closed,
                $breakdown_completionRemark,
                $breakdown_completionImage,
                $end_dateColumn,
                $mttr_column,
                $mttr2_column,
                $prod_loss_bd,
                $qrcode_clm,
            ];

            foreach ($additionalColumns as $column) {
                if ($column->is_display) {
                    $columnsToDisplay[] = $column->columnName;
                }
            }

            if (!$is_secondary_filter->is_display && !empty($secondaryFormQue)) {
                foreach ($secondaryFormQue as $v_value) {
                    $secondaryFormData = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms", "fvf_main_form_id", $v_value->fvf_main_form_id, "fvf_main_form_name", [], "", "", "", "row");
                    $secondaryFormQuestion = ($secondaryFormData->fvf_main_form_name ?? '') . ' - ' . ($v_value->fvf_main_field_name ?? "");
                    $columnsToDisplay[] = $secondaryFormQuestion;
                }
            }

            if (!empty($secondaryFormId) && !empty($secondaryFormQueFilter)) {
                $secondaryFormData = $this->Sitefunction->fetchDataWhereIn("form_via_form_main_fields", ["field" => "fvf_main_field_id", "value" => $secondaryFormQueFilter], "fvf_main_field_name,fvf_main_field_id");
                foreach ($secondaryFormData as $v_value) {
                    $columnsToDisplay[] = $v_value->fvf_main_field_name ?? "";
                }
            }

            if ($mttr_secondary->is_display) {
                $columnsToDisplay[] = $mttr_secondary->columnName;
                $columnsToDisplay[] = "Closure Details Submission Date";
            }


            $response = array(
                "aoColumns" => $columnsToDisplay
            );
            echo json_encode($response);
            exit;
        }

        // end report column code


        //==================================================================================================

        $main_ans_total = array();
        $sub_ans_total = array();
        $qty_sum = array();
        $records = array();
        foreach ($formaudits as $key => $value) {
            $temp_row_data = array();

            if ($sr_no->is_display) {
                $temp_row_data[] = $key + 1;
            }

            if ($start_dateColumn->is_display) {
                $temp_row_data[] = $value->created_at;
            }

            if ($area_column->is_display) {
                $temp_row_data[] = $value->department_name ?? "";
            }

            if ($sku_column->is_display) {
                $temp_row_data[] = $value->material_type ?? "";
            }

            if ($formdata->is_fvf_main_resource) {
                $resource_data = $this->Sitefunction->fetchData("locations", array("location_id" => $value->resource_id, "deleted_at" => "0000-00-00 00:00:00"), "location_name")[0] ?? "";
                $temp_row_data[] = $resource_data ? $resource_data->location_name : "";
            }
            if ($formdata->fvf_main_subresource_question) {
                $subresource_data = $this->Sitefunction->fetchData("subresources", array("subresource_id" => $value->subresource_id, "deleted_at" => "0000-00-00 00:00:00"), "subresource_name")[0] ?? "";
                $temp_row_data[] = $subresource_data ? $subresource_data->subresource_name : "";
                ;
            }


            //==========================================================================================================
            $rpn_array = array();
            $concern_array = array();

            foreach ($formquestions as $keyQ => $value_q) {
                $answer_html = '';
                $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id);
                $multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);

                foreach ($multiAnswers as $keyAns => $answer_data) {
                    if ($value_q->is_rpn_question && $answer_data->answer) {
                        $rpn_array[] = $answer_data->answer;
                    }
                    if ($value_q->is_concern_question && $answer_data->answer) {
                        $concern_array[] = strtolower($answer_data->answer);
                    }
                    $api_parameters_display = array();

                    if ($value_q->fvf_main_field_type == "Api" && $value_q->api_url && $value_q->api_param_name) {
                        $api_arg = array("api_url" => $value_q->api_url, "api_param_name" => $value_q->api_param_name, "api_parameters" => $value_q->api_parameters, "company_id" => $this->session->userdata('company_data')['company_id']);
                        $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($api_arg);
                        if ($apitype_data) {
                            $api_parameters_display = $apitype_data[0]->api_parameters_object;
                        }
                    }

                    $hidequestionaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_main_ans_id);

                    if (($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image) || $answer_data->fvf_main_field_type == "MultipleImage") {
                        if ($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer) {
                            $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer, $value->created_at);
                        } else {
                            $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image, $value->created_at);
                        }

                        if ($hideq_imgurl && ($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer || $answer_data->answer_image)) {
                            $answer_html .= '<img src="' . $hideq_imgurl . '" width="100" class="mb-3" alt="' . $answer_data->answer . '" >
                                <strong style="word-break: break-word;">
                                    <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                </strong>';
                        }
                    } else {
                        if (count($answer_data) == $keyAns) {
                            $answer_html .= '<hr style="border-color:black">';
                        }
                        if (in_array($value_q->fvf_main_field_type, ['Textbox', 'DateTime', 'Number'])) {
                            $json_ans = json_encode(array("answer_id" => $answer_data->fvf_main_ans_id, "answer" => $answer_data->answer, "question" => $answer_data->fvf_main_field_name, 'answer_type' => $value_q->fvf_main_field_type, "type" => 'main'));

                            $answer_html .= "<span class='editAnswer' rel='" . $json_ans . "'>" . ($answer_data ? $answer_data->answer : "") . "</span>";
                        } else {
                            $answer_html .= ($answer_data ? $answer_data->answer : "");
                        }

                        $answer_html .= $answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;" . $answer_data->answer_remark . ")" : "";

                        if (in_array($value_q->fvf_main_field_type, ['no_answer_type', 'Number']) && is_numeric($answer_data->answer)) {
                            $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer;
                        }
                    }

                    if ($api_parameters_display) {
                        $answer_html .= '<hr>';
                        foreach ($api_parameters_display as $apifields) {
                            $answer_html .= '<p style="margin-bottom: 3px;"><strong>' . $apifields->key . '</strong> : ' . $apifields->value;
                        }
                    }

                    if ($hidequestionaudit) {
                        $answer_html .= "<hr>";
                        foreach ($hidequestionaudit as $valuehide) {
                            $answer_html .= '<p style="margin-bottom: 3px;">
                            <strong>' . $valuehide->opt_question_name . '</strong> :';

                            if ($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer) {
                                $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer, $valuehide->created_at);
                                if ($hideq_imgurl) {
                                    $answer_html .= '<img src="' . $hideq_imgurl . '" width="50">
                                    <strong style="word-break: break-word;">
                                        <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                    </strong>';
                                }
                            } else {
                                $answer_html .= $valuehide->fvf_main_op_quest_answer;
                                if ($valuehide->is_value) {
                                    $answer_html .= '(Qty: ' . $valuehide->is_value . ')';
                                }
                            }
                            $answer_html .= '</p>';
                        }
                    }
                }

                if ($value_q->esg_answer_formula && $value_q->is_hide_question) {
                    $arg_esg = array("fvf_main_audit_id" => $answer_data->fvf_main_audit_id, "esg_answer_formula" => $value_q->esg_answer_formula, "answer" => $answer_data->answer);
                    $answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
                    $main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
                    $answer_html .= $answer_calculated;
                }
                $temp_row_data[] = $answer_html;

                if ($value_q->fvf_main_field_type == 'Material' && $value_q->is_value && $qty->is_display) {
                    $qty_sum[$value_q->fvf_main_field_id][] = $answer_data->is_value;
                    $temp_row_data[] = $answer_data->is_value;
                }

                if ($value_q->is_value_approval && $qty_approved_by->is_display) {
                    $qty_approved_by_name = $this->Sitefunction->fetchData("users", array("user_id" => $answer_data->is_value_approvedby, "deleted_at" => "0000-00-00 00:00:00"), "GROUP_CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";

                    $temp_row_data[] = $qty_approved_by_name;
                }
            }

            //==========================================================================================================

            if ($formdata->is_hira_checksheet) {
                $rpn_value = 1;
                foreach ($rpn_array as $rpn_ar) {
                    $rpn_value = $rpn_value * $rpn_ar;
                }
                $risk_type = "Insignificant Risk";
                if (in_array($rpn_value, [48, 64])) {
                    $risk_type = "Intolerable Risk";
                } else if (in_array($rpn_value, [8, 9])) {
                    $risk_type = "Tolerable Risk";
                } else if (in_array($rpn_value, [1, 2, 3, 4])) {
                    $risk_type = "Insignificant Risk";
                } else if ($rpn_value >= 12 || in_array("yes", $concern_array)) {
                    $risk_type = "Significant Risk";
                }
                $temp_row_data[] = $rpn_value;
                $temp_row_data[] = $risk_type;
            }

            //subformquestions
            $tmp_subform_id = 0;
            $subformdata = 0;
            foreach ($subformquestions as $keyQs => $value_qs) {
                $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_qs->fvf_sub_field_id);
                $multiAnswers = $this->FormViaFormReportModel->detailedReportSubFormAuditAnswersNew($array_answer);

                if ($tmp_subform_id != $value_qs->fvf_sub_form_id) {
                    $audited_subform = $multiAnswers[0] ? date('Y-m-d H:i:s ', strtotime($multiAnswers[0]->created_at)) : "";
                    $temp_row_data[] = $audited_subform;

                    if (!$subformdata) {
                        $subformdata = $multiAnswers[0];
                    }
                }
                $tmp_subform_id = $value_qs->fvf_sub_form_id;
                $subform_answer = '';
                foreach ($multiAnswers as $keyAns => $answer_data) {
                    $hidequestionsubaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_sub_ans_id);
                    if ($answer_data->fvf_sub_field_type == "no_answer_type" && $answer_data->answer_image) {

                        $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image, $value->created_at);
                        if ($hideq_imgurl) {
                            $subform_answer .= '<img src="' . $hideq_imgurl . '" width="100" class="mb-3">
                            <strong style="word-break: break-word;"><a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a></strong>';
                        }
                    } else {
                        if (in_array($answer_data->fvf_sub_field_type, ['Textbox', 'DateTime'])) {
                            $json_ans = json_encode(array("answer_id" => $answer_data->fvf_sub_ans_id, "answer" => $answer_data->answer, "question" => $answer_data->fvf_sub_field_name, 'answer_type' => $answer_data->fvf_sub_field_type, "type" => 'sub'));
                            $subform_answer .= "<span class='editAnswer' rel='" . $json_ans . "'>" . ($answer_data ? $answer_data->answer : "") . "</span>";
                        } else {
                            $subform_answer .= ($answer_data ? $answer_data->answer : "");
                        }

                        $subform_answer .= $answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;" . $answer_data->answer_remark . ")" : "";

                        if ($value_q->fvf_sub_field_type == 'Number') {
                            $sub_ans_total[$value_q->fvf_sub_field_id][] = $answer_data->answer;
                        }
                    }

                    if ($hidequestionsubaudit) {
                        $subform_answer .= "<hr>";
                        foreach ($hidequestionsubaudit as $valuesubhide) {
                            $subform_answer .= '<p style="margin-bottom: 3px;"><strong>' . $valuesubhide->opt_question_name . '</strong> : ' . $valuesubhide->fvf_sub_op_quest_answer . '</p>';
                        }
                    }
                }
                $temp_row_data[] = $subform_answer;
            }

            $lastncdata = $this->FormViaFormReportModel->getLastClosedNCDetail($value->fvf_main_audit_id);
            if ($breadkdown_raised->is_display) {
                $temp_row_data[] = $value->firstname ? $value->firstname . " " . $value->lastname : "";
            }

            if ($breadkdown_closed->is_display) {
                $temp_row_data[] = $lastncdata ? $lastncdata->closed_by : "";
            }

            if ($breakdown_completionRemark->is_display) {
                $temp_row_data[] = $lastncdata ? $lastncdata->task_remark : "";
            }

            if ($breakdown_completionImage->is_display) {
                $task_completion_image = '';
                if ($lastncdata->task_completion_image) {
                    $task_completion_image .= '<img src="' . site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/task_images/' . $lastncdata->task_completion_image . ' width="100" class="mb-3">';
                }
                $temp_row_data[] = $task_completion_image;
            }

            if ($end_dateColumn->is_display) {
                $temp_row_data[] = $lastncdata ? $lastncdata->task_completion_at : "";
            }

            if ($mttr_column->is_display) {
                $mttr_column_html = '';
                if ($lastncdata) {
                    $seconds = strtotime($lastncdata->task_completion_at) - strtotime($value->created_at);
                    $time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
                    $mttr_column_html .= trim($time_diff, ' minutes');
                } else {
                    $mttr_column_html .= "Not applicable";
                }
                $temp_row_data[] = $mttr_column_html;
            }

            if ($mttr2_column->is_display) {
                $mttr2_column_html = '';
                if ($subformdata) {
                    $seconds = strtotime($subformdata->created_at) - strtotime($value->created_at);
                    $time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
                    $mttr2_column_html .= trim($time_diff, ' minutes');
                } else {
                    $mttr2_column_html .= "Not applicable";
                }
                $temp_row_data[] = $mttr2_column_html;
            }

            if ($prod_loss_bd->is_display) {
                $prod_loss_bd_html = '';
                if ($lastncdata) {
                    $prod_loss_bd_html .= $time_diff;
                }
                $temp_row_data[] = $prod_loss_bd_html;
            }

            if ($qrcode_clm->is_display) {
                $qrcode_clm_html = '';
                $qrpath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodeaudit_" . $value->fvf_main_audit_id . ".png";
                $is_qrcode = file_exists($qrpath) ? "yes" : NULL;
                if ($is_qrcode) {
                    $qrcode_clm_html .= '<a href="' . site_url() . $qrpath . '" target="_blank"><img src="' . site_url() . $qrpath . '" width="50"></a>';
                }
                $temp_row_data[] = $qrcode_clm_html;
            }

            $secondryformdata = "";
            if (!$is_secondary_filter->is_display && !empty($secondaryFormQue)) {
                foreach ($secondaryFormQue as $v_value) {
                    $secondary_answer_html = '';
                    $array_answer = array("linked_mainaudit_id" => $value->fvf_main_audit_id, "question_id" => $v_value->fvf_main_field_id);
                    $multiAnswers = $this->FormViaFormReportModel->detailedReportSecondaryFormAuditAnswersNew($array_answer);
                    foreach ($multiAnswers as $keyAns => $answer_data) {
                        if (!$secondryformdata) {
                            $secondryformdata = $answer_data;
                        }

                        if ($value_q->is_rpn_question && $answer_data->answer) {
                            $rpn_array[] = $answer_data->answer;
                        }
                        if ($value_q->is_concern_question && $answer_data->answer) {
                            $concern_array[] = strtolower($answer_data->answer);
                        }

                        $api_parameters_display = array();

                        if ($value_q->fvf_main_field_type == "Api" && $value_q->api_url && $value_q->api_param_name) {
                            $api_arg = array("api_url" => $value_q->api_url, "api_param_name" => $value_q->api_param_name, "api_parameters" => $value_q->api_parameters, "company_id" => $this->session->userdata('company_data')['company_id']);
                            $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($api_arg);
                            if ($apitype_data) {
                                $api_parameters_display = $apitype_data[0]->api_parameters_object;
                            }
                        }

                        $hidequestionaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_main_ans_id);

                        if ($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image) {

                            $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image, $value->created_at);
                            if ($hideq_imgurl) {
                                $secondary_answer_html .= '<img src="' . $hideq_imgurl . '" width="100" class="mb-3">
                                <strong style="word-break: break-word;">
                                    <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                </strong>';
                            }
                        } else {
                            if (count($answer_data) == $keyAns) {
                                $secondary_answer_html .= '<hr style="border-color:black">';
                            }
                            $secondary_answer_html .= $answer_data ? $answer_data->answer : "";

                            $secondary_answer_html .= $answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;" . $answer_data->answer_remark . ")" : "";

                            if (in_array($value_q->fvf_main_field_type, ['no_answer_type', 'Number']) && is_numeric($answer_data->answer)) {
                                $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer;
                            }
                        }

                        if ($api_parameters_display) {
                            $secondary_answer_html .= '<hr>';
                            foreach ($api_parameters_display as $apifields) {
                                $secondary_answer_html .= '<p style="margin-bottom: 3px;"><strong>' . $apifields->key . '</strong> : ' . $apifields->value;
                            }
                        }

                        if ($hidequestionaudit) {
                            $secondary_answer_html .= "<hr>";
                            foreach ($hidequestionaudit as $valuehide) {
                                $secondary_answer_html .= '<p style="margin-bottom: 3px;">
                                <strong>' . $valuehide->opt_question_name . '</strong> :';
                                if ($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer) {
                                    $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer, $valuehide->created_at);
                                    if ($hideq_imgurl) {
                                        $secondary_answer_html .= '<img src="' . $hideq_imgurl . '" width="50">
                                            <strong style="word-break: break-word;">
                                            <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                            </strong>';
                                    }
                                } else {
                                    $secondary_answer_html .= $valuehide->fvf_main_op_quest_answer;
                                    if ($valuehide->is_value) {
                                        $secondary_answer_html .= '(Qty: ' . $valuehide->is_value . ')';
                                    }
                                }
                                $secondary_answer_html .= '</p>';
                            }
                        }
                    }

                    if ($value_q->esg_answer_formula && $value_q->is_hide_question) {
                        $arg_esg = array("fvf_main_audit_id" => $answer_data->fvf_main_audit_id, "esg_answer_formula" => $value_q->esg_answer_formula, "answer" => $answer_data->answer);
                        $answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
                        $main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
                        $secondary_answer_html .= $answer_calculated;
                    }
                    $temp_row_data[] = $secondary_answer_html;
                }
            }

            if (!empty($secondaryFormId) && !empty($secondaryFormQueFilter)) {
                foreach ($secondaryFormData as $v_value) {
                    $secondary_answer_html = '';
                    $array_answer = array("linked_mainaudit_id" => $value->fvf_main_audit_id, "question_id" => $v_value->fvf_main_field_id);
                    $multiAnswers = $this->FormViaFormReportModel->detailedReportSecondaryFormAuditAnswersNew($array_answer);
                    foreach ($multiAnswers as $keyAns => $answer_data) {
                        if (!$secondryformdata) {
                            $secondryformdata = $answer_data;
                        }

                        if ($value_q->is_rpn_question && $answer_data->answer) {
                            $rpn_array[] = $answer_data->answer;
                        }
                        if ($value_q->is_concern_question && $answer_data->answer) {
                            $concern_array[] = strtolower($answer_data->answer);
                        }

                        $api_parameters_display = array();

                        if ($value_q->fvf_main_field_type == "Api" && $value_q->api_url && $value_q->api_param_name) {
                            $api_arg = array("api_url" => $value_q->api_url, "api_param_name" => $value_q->api_param_name, "api_parameters" => $value_q->api_parameters, "company_id" => $this->session->userdata('company_data')['company_id']);
                            $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($api_arg);
                            if ($apitype_data) {
                                $api_parameters_display = $apitype_data[0]->api_parameters_object;
                            }
                        }

                        $hidequestionaudit = $this->FormViaFormReportModel->hideQuestionAuditData($answer_data->fvf_main_ans_id);

                        if ($answer_data->fvf_main_field_type == "no_answer_type" && $answer_data->answer_image) {

                            $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_image, $value->created_at);
                            if ($hideq_imgurl) {
                                $secondary_answer_html .= '<img src="' . $hideq_imgurl . '" width="100" class="mb-3">
                                <strong style="word-break: break-word;">
                                    <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                </strong>';
                            }
                        } else {
                            if (count($answer_data) == $keyAns) {
                                $secondary_answer_html .= '<hr style="border-color:black">';
                            }
                            $secondary_answer_html .= $answer_data ? $answer_data->answer : "";

                            $secondary_answer_html .= $answer_data && $answer_data->answer_remark ? "&nbsp;(<strong>Remark:</strong>&nbsp;&nbsp;" . $answer_data->answer_remark . ")" : "";

                            if (in_array($value_q->fvf_main_field_type, ['no_answer_type', 'Number']) && is_numeric($answer_data->answer)) {
                                $main_ans_total[$value_q->fvf_main_field_id][] = $answer_data->answer;
                            }
                        }

                        if ($api_parameters_display) {
                            $secondary_answer_html .= '<hr>';
                            foreach ($api_parameters_display as $apifields) {
                                $secondary_answer_html .= '<p style="margin-bottom: 3px;"><strong>' . $apifields->key . '</strong> : ' . $apifields->value;
                            }
                        }

                        if ($hidequestionaudit) {
                            $secondary_answer_html .= "<hr>";
                            foreach ($hidequestionaudit as $valuehide) {
                                $secondary_answer_html .= '<p style="margin-bottom: 3px;">
                                <strong>' . $valuehide->opt_question_name . '</strong> :';
                                if ($valuehide->answer_type == "Image" && $valuehide->fvf_main_op_quest_answer) {
                                    $hideq_imgurl = $this->ImageUpload->getAnswerImageUrl($valuehide->fvf_main_op_quest_answer, $valuehide->created_at);
                                    if ($hideq_imgurl) {
                                        $secondary_answer_html .= '<img src="' . $hideq_imgurl . '" width="50">
                                            <strong style="word-break: break-word;">
                                            <a href="' . $hideq_imgurl . '" target="_blank">' . $hideq_imgurl . '</a>
                                            </strong>';
                                    }
                                } else {
                                    $secondary_answer_html .= $valuehide->fvf_main_op_quest_answer;
                                    if ($valuehide->is_value) {
                                        $secondary_answer_html .= '(Qty: ' . $valuehide->is_value . ')';
                                    }
                                }
                                $secondary_answer_html .= '</p>';
                            }
                        }
                    }

                    if ($value_q->esg_answer_formula && $value_q->is_hide_question) {
                        $arg_esg = array("fvf_main_audit_id" => $answer_data->fvf_main_audit_id, "esg_answer_formula" => $value_q->esg_answer_formula, "answer" => $answer_data->answer);
                        $answer_calculated = $this->FormViaFormReportModel->calculateEsgFormula($arg_esg);
                        $main_ans_total[$value_q->fvf_main_field_id][] = $answer_calculated;
                        $secondary_answer_html .= $answer_calculated;
                    }
                    $temp_row_data[] = $secondary_answer_html;
                }
            }

            if ($mttr_secondary->is_display) {
                $mttr_secondary_html = '';
                if ($secondryformdata) {
                    $seconds = strtotime($secondryformdata->created_at) - strtotime($value->created_at);
                    $time_diff = $this->Sitefunction->findDateDiffInMinutes($seconds);
                    $mttr_secondary_html .= trim($time_diff, ' minutes');
                } else {
                    $mttr_secondary_html .= "Not applicable";
                }
                $temp_row_data[] = $mttr_secondary_html;
                $temp_row_data[] = $secondryformdata->created_at ?? '';
            }








            // Add more conditions for other columns as needed...

            $records[] = $temp_row_data;
        }

        if ($formaudits) {
            $footer_data = array();
            // < style="background-color: #69c369;">
            if ($sr_no->is_display) {
                $footer_data[] = 'Total';
            }
            if ($start_dateColumn->is_display) {
                $footer_data[] = '';
            }
            if ($sku_column->is_display) {
                $footer_data[] = '';
            }
            if ($area_column->is_display) {
                $footer_data[] = '';
            }
            if ($formdata->is_fvf_main_resource) {
                $footer_data[] = '';
            }
            if ($formdata->fvf_main_subresource_question) {
                $footer_data[] = '';
            }
            foreach ($formquestions as $key => $value) {
                $footer_data[] = $main_ans_total[$value->fvf_main_field_id] && is_array($main_ans_total[$value->fvf_main_field_id]) ? array_sum($main_ans_total[$value->fvf_main_field_id]) : '';
                if ($value->fvf_main_field_type == 'Material' && $value->is_value && $qty->is_display) {
                    $footer_data[] = $qty_sum[$value->fvf_main_field_id] && is_array($qty_sum[$value->fvf_main_field_id]) ? array_sum($qty_sum[$value->fvf_main_field_id]) : '';
                }
                if ($value->is_value_approval && $qty_approved_by->is_display) {
                    $footer_data[] = '';
                }
            }

            if ($formdata->is_hira_checksheet) {
                $footer_data[] = '';
                $footer_data[] = '';
            }
            $tmp_subform_id = 0;
            foreach ($subformquestions as $key => $value) {
                if ($tmp_subform_id != $value->fvf_sub_form_id) {
                    $footer_data[] = '';
                }
                $tmp_subform_id = $value->fvf_sub_form_id;

                $footer_data[] = $sub_ans_total[$value->fvf_main_field_id] && is_array($sub_ans_total[$value->fvf_main_field_id]) ? array_sum($sub_ans_total[$value->fvf_main_field_id]) : '';
            }
            if ($breadkdown_raised->is_display) {
                $footer_data[] = '';
            }
            if ($breadkdown_closed->is_display) {
                $footer_data[] = '';
            }
            if ($breakdown_completionRemark->is_display) {
                $footer_data[] = '';
            }
            if ($breakdown_completionImage->is_display) {
                $footer_data[] = '';
            }
            if ($end_dateColumn->is_display) {
                $footer_data[] = '';
            }
            if ($mttr_column->is_display) {
                $footer_data[] = '';
            }
            if ($mttr2_column->is_display) {
                $footer_data[] = '';
            }
            if ($prod_loss_bd->is_display) {
                $footer_data[] = '';
            }
            if ($qrcode_clm->is_display) {
                $footer_data[] = '';
            }
            if (!$is_secondary_filter->is_display && !empty($secondaryFormQue)) {
                foreach ($secondaryFormQue as $v_v) {
                    $footer_data[] = '';
                }
            }
            if (!empty($secondaryFormId) && !empty($secondaryFormQueFilter)) {
                foreach ($secondaryFormData as $v_v) {
                    $footer_data[] = '';
                }
            }
            if ($mttr_secondary->is_display) {
                $footer_data[] = '';
                $footer_data[] = '';
            }
            $records[] = $footer_data;
        }


        $combinedArray = [];
        foreach ($records as $entry) {
            $combinedArray[] = array_combine($columnsToDisplay, $entry);
        }

        // Display combined array
        // print_r($combinedArray);

        //===============================
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records,
            "aoColumns" => $columnsToDisplay,
            // "footers" => $footer_data

        );
        echo json_encode($response);
    }
    // to show data of selected nc id @vipin 13Mar2023
    public function reportncformaudits($form_id)
    {

        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $from_date = explode('/', $this->input->get("fromdate"));
        $to_date = explode('/', $this->input->get("todate"));
        $fromdate = $from_date[2] . '-' . $from_date[0] . '-' . $from_date[1];
        $todate = $to_date[2] . '-' . $to_date[0] . '-' . $to_date[1];
        // $todate = date("Y-m-d");
        // $fromdate = date("Y-m-d", strtotime("-15 day"));

        if ($fvf_main_audit_id) {
            $todate = NULL;
            $fromdate = NULL;
        }

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);


        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "fvf_main_audit_id" => $fvf_main_audit_id, "user_role" => $this->user_role, "user_id" => $this->user_id);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;

        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('form_via_form/report/detailedreport/report_ncformaudits', $this->data);
    }


    /* to show data of selected nc id of sub form 
    Created By: vipin 
    Created At: 03Oct2023
    */
    public function reportncsubformaudits($form_id)
    {
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");


        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);
        $array_arg = array("fvf_sub_form_id" => $form_id, "fvf_sub_audit_id" => $fvf_sub_audit_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportSubFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->subFormQuestions($array_arg);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/report_ncsubformaudits', $this->data);
    }

    public function strreportformaudits($form_id)
    {
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "user_role" => $this->user_role, "user_id" => $this->user_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $this->data['todate'] = date("m/d/Y", strtotime($todate));
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/str_report_formaudits', $this->data);
    }
    public function reportformauditsFilter()
    {
        $form_id = $this->input->get("fvf_main_form_id");
        //added by #Vipin@24072023
        $this->data['secondaryFormId'] = $this->input->get("secondaryFormId");
        $this->data['secondaryFormQueFilter'] = $this->input->get("secondaryFormQue");
        //end
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("module_id" => $this->module_id, "fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "user_role" => $this->user_role, "user_id" => $this->user_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        // echo $this->db->last_query();exit();
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['secondaryFormQue'] = $this->FormViaFormReportModel->getSecondaryFormQues($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['form_id'] = $form_id;
        // echo '<pre>';print_r($this->data); echo '</pre>';exit;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_filter', $this->data);
    }

    public function sendMainAuditReport()
    {
        $message = "No Data Found!";
        $this->load->model('EmailModel');
        $userids = $this->input->get("userids");

        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['form_id'] = $form_id;

        if (!empty($userids)) {
            $data['module_id'] = $this->module_id;
            $htmlFilter = $this->load->view('form_via_form/report/detailedreport/mail_report_data', $data, TRUE);
            $message .= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find Process Report Below</p>";
            $message .= $htmlFilter;
            $message .= "</div></body></html>";
            $message .= "<br>Thanks";
            $subject = "Process Report";
            foreach ($userids as $u_k => $u_val) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $u_val);
                if ($user_data && $user_data->is_email_notification == 1) {
                    $email = $user_data->email;
                    // $email = "nilesh.pandit@designx.in";
                    $res = $this->EmailModel->sendEmail($email, null, $subject, $message);
                    // echo "<pre>";print_r($res);exit();
                    if ($res) {

                        $arg_lg = array("company_id" => $user_data->company_id, "module_id" => $this->module_id, "email_id" => $user_data->email, "type" => "fvf_process_report", "success_flag" => 1);
                        $this->EmailModel->storeEmailLog($arg_lg);

                        $message = "Email send successfully.";
                        // echo "Email send successfully<br>";
                        $this->session->set_flashdata('success', 'Email send successfully.');
                    } else {
                        // echo "error";
                        $this->session->set_flashdata('error', 'Email send error!');
                        $message = "Email send error!";
                    }
                } else {
                    $message = "user email notification disable!";
                    $this->session->set_flashdata('error', 'user email notification disable!');
                }
            }
        }
        echo json_encode($message);
        // redirect($_SERVER['HTTP_REFERER']);
    }


    public function mtbfReport($form_id)
    {
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("fvf_main_form_id" => $form_id, "filterYear" => $filterYear, "filterMonth" => $filterMonth);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->data['form_id'] = $form_id;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_mtbf', $this->data);
    }
    public function mtbfReportFilter()
    {
        $form_id = $this->input->get("form_id");
        $filterYear = $this->input->get("filterYear");
        $filterMonth = $this->input->get("filterMonth");
        $array_arg = array("fvf_main_form_id" => $form_id, "filterYear" => $filterYear, "filterMonth" => $filterMonth);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/report_formaudits_mtbf_filter', $this->data);
    }
    /* end*/

    /* CLD report */
    public function cldDetailedReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"cld_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $form_id = 787;
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        if ($fvf_main_audit_id) {
            $todate = NULL;
            $fromdate = NULL;
        }

        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, "fvf_main_audit_id" => $fvf_main_audit_id);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        // echo "<pre>";print_r($this->data['formquestions']);exit();
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/clddetailedreport/cld_report', $this->data);
    }
    public function cldDetailedReportFilter()
    {
        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/clddetailedreport/cld_report_filter', $this->data);
    }
    /* end*/
    /*MIS report*/
    public function MISDetailedReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"mis_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $this->data['formlist'] = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        if (!empty($this->data['formlist'])) {
            foreach ($this->data['formlist'] as $key => $value) {
                $form_id = $value->fvf_main_form_id;
                $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);
                $this->data['formlist'][$key]->formaudits = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
                $this->data['formlist'][$key]->formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
                $this->data['formlist'][$key]->subformquestions = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
                $this->data['formlist'][$key]->formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
            }
        }
        $this->data['mainfieldids'] = array(34682, 34619, 34657, 34670, 34618, 34620, 34621, 34656, 34617, 34758, 34759, 34760, 34761, 34762, 34763, 34766, 34767, 34768, 34769, 34770, 34771, 34772, 34773, 34774, 34777, 34778, 34779, 34780, 34781, 34782, 34783, 34784, 34785, 34788, 34789, 34790, 34791, 34792, 34793, 34794, 34795, 34796, 34799, 34800, 34801, 34802, 34803, 34804, 34805, 34806, 34807, 34810, 34811, 34812, 34813, 34814, 34815, 34816, 34817, 34818, 34821, 34822, 34823, 34824, 34825, 34826, 34827, 34828, 34829, 34832, 34833, 34834, 34835, 34836, 34837, 34838, 34839, 34840, 34843, 34844, 34845, 34846, 34847, 34848, 34849, 34850, 34851, 34854, 34855, 34856, 34857, 34858, 34859, 34860, 34861, 34862, 34865, 34866, 34867, 34868, 34869, 34870, 34871, 34872, 34873, 34876, 34877, 34878, 34879, 34880, 34881, 34882, 34883, 34884, 34887, 34888, 34889, 34890, 34891, 34892, 34893, 34894, 34895, 34898, 34899, 34900, 34901, 34902, 34903, 34904, 34905, 34906, 34909, 34910, 34911, 34912, 34913, 34914, 34915, 34916, 34917, 34920, 34921, 34922, 34923, 34924, 34925, 34926, 34927, 34928, 34931, 34932, 34933, 34934, 34935, 34936, 34937, 34938, 34939, 34942, 34943, 34944, 34945, 34946, 34947, 34948, 34949, 34950, 34953, 34954, 34955, 34956, 34957, 34958, 34959, 34960, 34961, 34964, 34965, 34966, 34967, 34968, 34969, 34970, 34971, 34972, 34975, 34976, 34977, 34978, 34979, 34980, 34981, 34982, 34983, 34986, 34987, 34988, 34989, 34990, 34991, 34992, 34993, 34994, 34997, 34998, 34999, 35000, 35001, 35002, 35003, 35004, 35005, 35008, 35009, 35010);
        $this->data['component_ids'] = array(34670, 34766, 34777, 34788, 34799, 34810, 34821, 34832, 34843, 34854, 34865, 34876, 34887, 34898, 34909, 34920, 34931, 34942, 34953, 34964, 34975, 34986, 34997, 35008);
        $this->data['planttime_ids'] = array(34620, 34761, 34772, 34783, 34794, 34805, 34816, 34827, 34838, 34849, 34860, 34871, 34882, 34893, 34904, 34915, 34926, 34937, 34948, 34959, 34970, 34981, 34992, 35003);
        $this->data['total_dt'] = array(34656, 34767, 34778, 34789, 34800, 34811, 34822, 34833, 34844, 34855, 34866, 34877, 34888, 34899, 34910, 34921, 34932, 34943, 34954, 34965, 34976, 34987, 34998, 35009);
        $this->data['rejected_dt'] = array(34657, 34768, 34779, 34790, 34801, 34812, 34823, 34834, 34845, 34856, 34867, 34878, 34889, 34900, 34911, 34922, 34933, 34944, 34955, 34966, 34977, 34988, 34999, 35010);
        $this->data['movement_dt'] = array(34621, 34762, 34773, 34784, 34795, 34806, 34817, 34828, 34839, 34850, 34861, 34872, 34883, 34894, 34905, 34916, 34927, 34938, 34949, 34960, 34971, 34982, 34993, 35004);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $this->data['formlist'][0]->fvf_main_form_id);
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";
        $this->load->view('form_via_form/report/misdetailedreport/mis_report', $this->data);
    }
    public function MISDetailedReportFilter()
    {
        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['form_id'] = $form_id;
        $this->data['mainfieldids'] = array(34682, 34619, 34657, 34670, 34618, 34620, 34621, 34656, 34617, 34758, 34759, 34760, 34761, 34762, 34763, 34766, 34767, 34768, 34769, 34770, 34771, 34772, 34773, 34774, 34777, 34778, 34779, 34780, 34781, 34782, 34783, 34784, 34785, 34788, 34789, 34790, 34791, 34792, 34793, 34794, 34795, 34796, 34799, 34800, 34801, 34802, 34803, 34804, 34805, 34806, 34807, 34810, 34811, 34812, 34813, 34814, 34815, 34816, 34817, 34818, 34821, 34822, 34823, 34824, 34825, 34826, 34827, 34828, 34829, 34832, 34833, 34834, 34835, 34836, 34837, 34838, 34839, 34840, 34843, 34844, 34845, 34846, 34847, 34848, 34849, 34850, 34851, 34854, 34855, 34856, 34857, 34858, 34859, 34860, 34861, 34862, 34865, 34866, 34867, 34868, 34869, 34870, 34871, 34872, 34873, 34876, 34877, 34878, 34879, 34880, 34881, 34882, 34883, 34884, 34887, 34888, 34889, 34890, 34891, 34892, 34893, 34894, 34895, 34898, 34899, 34900, 34901, 34902, 34903, 34904, 34905, 34906, 34909, 34910, 34911, 34912, 34913, 34914, 34915, 34916, 34917, 34920, 34921, 34922, 34923, 34924, 34925, 34926, 34927, 34928, 34931, 34932, 34933, 34934, 34935, 34936, 34937, 34938, 34939, 34942, 34943, 34944, 34945, 34946, 34947, 34948, 34949, 34950, 34953, 34954, 34955, 34956, 34957, 34958, 34959, 34960, 34961, 34964, 34965, 34966, 34967, 34968, 34969, 34970, 34971, 34972, 34975, 34976, 34977, 34978, 34979, 34980, 34981, 34982, 34983, 34986, 34987, 34988, 34989, 34990, 34991, 34992, 34993, 34994, 34997, 34998, 34999, 35000, 35001, 35002, 35003, 35004, 35005, 35008, 35009, 35010);
        $this->data['component_ids'] = array(34670, 34766, 34777, 34788, 34799, 34810, 34821, 34832, 34843, 34854, 34865, 34876, 34887, 34898, 34909, 34920, 34931, 34942, 34953, 34964, 34975, 34986, 34997, 35008);
        $this->data['planttime_ids'] = array(34620, 34761, 34772, 34783, 34794, 34805, 34816, 34827, 34838, 34849, 34860, 34871, 34882, 34893, 34904, 34915, 34926, 34937, 34948, 34959, 34970, 34981, 34992, 35003);
        $this->data['total_dt'] = array(34656, 34767, 34778, 34789, 34800, 34811, 34822, 34833, 34844, 34855, 34866, 34877, 34888, 34899, 34910, 34921, 34932, 34943, 34954, 34965, 34976, 34987, 34998, 35009);
        $this->data['rejected_dt'] = array(34657, 34768, 34779, 34790, 34801, 34812, 34823, 34834, 34845, 34856, 34867, 34878, 34889, 34900, 34911, 34922, 34933, 34944, 34955, 34966, 34977, 34988, 34999, 35010);
        $this->data['movement_dt'] = array(34621, 34762, 34773, 34784, 34795, 34806, 34817, 34828, 34839, 34850, 34861, 34872, 34883, 34894, 34905, 34916, 34927, 34938, 34949, 34960, 34971, 34982, 34993, 35004);
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_filter', $this->data);
    }
    public function MISDetailedReportNew()
    {
        $form_id = 1145;
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));

        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);

        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        // echo "<pre>";print_r($this->data['formquestions']);exit();
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate ? date("m/d/Y", strtotime($fromdate)) : "";
        $this->data['todate'] = $todate ? date("m/d/Y", strtotime($todate)) : "";
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_new', $this->data);
    }
    public function MISDetailedReportNewFilter()
    {
        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['form_id'] = $form_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/misdetailedreport/mis_report_new_filter', $this->data);
    }
    /*end*/
    /* Machine report*/

    public function machineReportAuditList()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"machine_audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $data['audit_list'] = $this->FormViaFormReportModel->getMachineReportAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id));
        $this->load->view('form_via_form/report/machineaudit/machinereport_audit_list', $data);
    }
    public function machineReportAuditView($fvf_main_audit_id)
    {

        $machinedata = $this->FormViaFormReportModel->getMachineReportMachineData($fvf_main_audit_id);
        $sectiondata = $this->FormViaFormReportModel->getMachineReportSectionNames($fvf_main_audit_id);

        $data['machinedata'] = $machinedata;
        $data['sectiondata'] = $sectiondata;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        $this->load->view('form_via_form/report/machineaudit/machinereport_audit_view', $data);
    }
    /* end*/
    /*production report*/
    public function productionReportNew()
    {
        $shift_id = $this->input->get("shift");
        $today = date('Y-m-d');
        $form_id = 1021;
        $array_arg = array("fvf_main_form_id" => $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($form_id);
        $this->data['product_list'] = $this->FormViaFormReportModel->getSubmittedProductList($form_id);
        $this->load->view('production_report/production_checksheet_report', $this->data);
    }
    public function productionReportfilterNew()
    {
        $fvf_main_form_id = 1021;
        $fromdate = $this->input->get("fromdate");
        $todate = date("Y-m-d", strtotime($fromdate));
        $shift_id = $this->input->get("shift_id");
        $location_id = $this->input->get("location_id");
        $product_type = $this->input->get("product_type");
        $data['today'] = $todate;
        $dataArray = array();
        $target_run_time = 1440;
        if (!empty($shift_id)) {
            $target_run_time = 720;
        }
        $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "location_id" => $location_id, "product_type" => $product_type, "fromdate" => $todate);
        $shift_data = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", $shift_id);
        $shift_arg = "";
        if (!empty($shift_data)) {
            $start_time = $shift_data->start_time != '' ? $shift_data->start_time : '';
            $end_time = $shift_data->end_time != '' ? $shift_data->end_time : '';
            if ($start_time != '' && $end_time != '') {
                if ($shift_id == 11) {
                    $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                    $date_arg = " where(timestamp(created_at) between '" . $todate . ' ' . $start_time . "' and '" . $end_date . ' ' . $end_time . "') ";
                } else {
                    $date_arg = " where(timestamp(created_at) between '" . $todate . ' ' . $start_time . "' and '" . $todate . ' ' . $end_time . "') ";
                }
                // $shift_arg = " and (time(created_at) between  '".$start_time."' and '".$end_time."') ";
            }
        } else {
            $date_arg = " where(date(created_at) between '" . $todate . "' and '" . $todate . "') ";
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
            foreach ($this->data['formquestions'] as $keyQ => $value_q) {
                $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id, "section_repeat_id" => $value->section_repeat_id);
                $multiAnswers = $this->FormViaFormReportModel->mainFormAnswerListSectionWise($array_answer);
                if ($value_q->fvf_main_field_id == '28525') {
                    $start_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if ($value_q->fvf_main_field_id == '28526') {
                    $end_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if ($value_q->fvf_main_field_id == '28523') {
                    $resource_name = $multiAnswers->answer;
                    $location_id = 0;
                    $location_data = $this->db->query("select location_id from locations where location_name = '" . $resource_name . "' and deleted_at = '0000-00-00 00:00:00' ;");
                    if ($location_data->num_rows() > 0) {
                        $location_id = $location_data->row()->location_id;
                    }
                    if ($location_id > 0) {
                        $tag_id = '';
                        $tag_data = $this->db->query(" SELECT tag_id FROM ank_tags where resource_id = " . $location_id . " AND tag_type = 'Machine ON' and deleted_at = '0000-00-00 00:00:00' ;");
                        if ($tag_data->num_rows() > 0) {
                            $tag_id = $tag_data->row()->tag_id;
                        }
                        $table_name = "plc_floattable_" . $location_id . "_countbool";
                        $columns_name = !empty($tag_id) ? 'tag' . $tag_id : '';
                        if ($this->db->table_exists($table_name) && $this->db->field_exists($columns_name, $table_name)) {
                            $sql_qq = "select sum(" . $columns_name . ") as total_tag_sum from " . $table_name . " " . $date_arg;
                            // echo $sql_qq.'<br>';
                            $total_tagdata = $this->db->query($sql_qq);
                            if ($total_tagdata->num_rows() > 0) {
                                $actul_run_time = $total_tagdata->row()->total_tag_sum;
                            }
                        }
                    }
                }
                if ($value_q->fvf_main_field_id == '28524') {
                    $product_type = $multiAnswers->answer;
                }
                $rowArray[$value_q->fvf_main_field_id] = !empty($multiAnswers) ? $multiAnswers->answer : "";
            }
            $product_kg_daywise = 0;
            if (!empty($product_type) && !empty($resource_name)) {
                $fvf_main_form_id_new = 1020;
                $sql_query = "select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_audit_id in(select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_form_id = 1020 and answer = '" . $product_type . "' and fvf_main_field_type = 'Material') and fvf_main_form_id = 1020  and answer = '" . $resource_name . "' and fvf_main_field_type = 'Resource';";
                $last_result = $this->db->query($sql_query);
                $fvf_main_audit_id = $last_result->num_rows() > 0 ? $last_result->row()->fvf_main_audit_id : "";
                if (!empty($fvf_main_audit_id)) {
                    $product_kg = $this->db->query("SELECT answer FROM form_via_form_main_audit_answers where fvf_main_form_id = 1020 and fvf_main_audit_id = " . $fvf_main_audit_id . " and fvf_main_field_id = 28522 ;");
                    if (!empty($shift_id)) {
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? round($product_kg->row()->answer / 2, 2) : '';
                    } else {
                        $product_kg_daywise = $product_kg->num_rows() > 0 ? $product_kg->row()->answer : '';
                    }
                }
            }
            $actual_production = (($product_kg_daywise / $target_run_time) * (float) $actul_run_time);
            $rowArray['product_wise_output'] = $product_kg_daywise;
            $rowArray['target_runtime'] = $target_run_time;
            $rowArray['actual_runtime'] = $actul_run_time;
            $rowArray['actual_production'] = round($actual_production, 2);
            if ($end_datetime != "" && $start_datetime != "") {
                $selectedDate = strtotime($todate);
                $startdate = strtotime($start_datetime);
                $enddate = strtotime($end_datetime);
                if (($selectedDate >= $startdate) && ($selectedDate <= $enddate)) {
                    $dataArray[$key] = $rowArray;
                }
            }
        }
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['datalist'] = $dataArray;
        $this->load->view('production_report/production_checksheet_report_filter', $this->data);
    }

    public function shiftProductionReport()
    {
        $shift_id = $this->input->get("shift");
        $today = date('Y-m-d');
        $form_id = 1021;
        $array_arg = array("fvf_main_form_id" => $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['resource_list'] = $this->FormViaFormReportModel->getSubmittedResourceList($form_id);
        $this->data['product_list'] = $this->FormViaFormReportModel->getSubmittedProductList($form_id);
        $this->load->view('production_report/shift/shift_report', $this->data);
    }
    public function shiftProductionReportFilter()
    {
        $fvf_main_form_id = 1021;
        $fromdate = $this->input->get("fromdate");
        $todate = date("Y-m-d", strtotime($fromdate));
        $shift_id = $this->input->get("shift_id");
        $location_id = $this->input->get("location_id");
        $product_type = $this->input->get("product_type");
        $data['today'] = $todate;
        $dataArray = array();
        $target_run_time = 1440;
        $target_runtime = 720;
        $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "location_id" => $location_id, "product_type" => $product_type);
        $shiftA = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", 10);
        $shiftB = $this->Sitefunction->getIdWiseData("tbl_shift", "shift_id", 11);
        $date_argA = "";
        $date_argB = "";
        $date_arg = " where(date(created_at) between '" . $todate . "' and '" . $todate . "') ";
        if (!empty($shiftA)) {
            $start_time = $shiftA->start_time != '' ? $shiftA->start_time : '';
            $end_time = $shiftA->end_time != '' ? $shiftA->end_time : '';
            if ($start_time != '' && $end_time != '') {
                $date_argA = " where(timestamp(created_at) between '" . $todate . ' ' . $start_time . "' and '" . $todate . ' ' . $end_time . "') ";
            }
        }
        if (!empty($shiftB)) {
            $start_time = $shiftB->start_time != '' ? $shiftB->start_time : '';
            $end_time = $shiftB->end_time != '' ? $shiftB->end_time : '';
            if ($start_time != '' && $end_time != '') {
                $end_date = date('Y-m-d', strtotime($todate . ' +1 day'));
                $date_argB = " where(timestamp(created_at) between '" . $todate . ' ' . $start_time . "' and '" . $end_date . ' ' . $end_time . "') ";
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
            foreach ($this->data['formquestions'] as $keyQ => $value_q) {
                $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id, "section_repeat_id" => $value->section_repeat_id);
                $multiAnswers = $this->FormViaFormReportModel->mainFormAnswerListSectionWise($array_answer);
                if ($value_q->fvf_main_field_id == '28525') {
                    $start_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if ($value_q->fvf_main_field_id == '28526') {
                    $end_datetime = !empty($multiAnswers) ? $multiAnswers->answer : "";
                }
                if ($value_q->fvf_main_field_id == '28523') {
                    $resource_name = $multiAnswers->answer;
                    $location_id = 0;
                    $location_data = $this->db->query("select location_id from locations where location_name = '" . $resource_name . "' and deleted_at = '0000-00-00 00:00:00' ;");
                    if ($location_data->num_rows() > 0) {
                        $location_id = $location_data->row()->location_id;
                    }
                    if ($location_id > 0) {
                        $tag_id = '';
                        $tag_data = $this->db->query(" SELECT tag_id FROM ank_tags where resource_id = " . $location_id . " AND tag_type = 'Machine ON' and deleted_at = '0000-00-00 00:00:00' ;");
                        if ($tag_data->num_rows() > 0) {
                            $tag_id = $tag_data->row()->tag_id;
                        }
                        $table_name = "plc_floattable_" . $location_id . "_countbool";
                        $columns_name = !empty($tag_id) ? 'tag' . $tag_id : '';
                        if ($this->db->table_exists($table_name) && $this->db->field_exists($columns_name, $table_name)) {
                            $sql_qq = "select sum(" . $columns_name . ") as total_tag_sum from " . $table_name . " " . $date_arg;
                            // echo $sql_qq.'<br>';
                            $total_tagdata = $this->db->query($sql_qq);
                            if ($total_tagdata->num_rows() > 0) {
                                $actul_run_time = $total_tagdata->row()->total_tag_sum;
                            }
                            $sql_A = "select sum(" . $columns_name . ") as total_tag_sum from " . $table_name . " " . $date_argA;
                            // echo $sql_A.'<br>';
                            $total_tagdataA = $this->db->query($sql_A);
                            if ($total_tagdataA->num_rows() > 0) {
                                $actul_run_timeA = $total_tagdataA->row()->total_tag_sum;
                            }
                            $sql_B = "select sum(" . $columns_name . ") as total_tag_sum from " . $table_name . " " . $date_argB;
                            // echo $sql_B.'<br>';
                            $total_tagdataB = $this->db->query($sql_B);
                            if ($total_tagdataB->num_rows() > 0) {
                                $actul_run_timeB = $total_tagdataB->row()->total_tag_sum;
                            }
                        }
                    }
                }
                if ($value_q->fvf_main_field_id == '28524') {
                    $product_type = $multiAnswers->answer;
                }
                $rowArray[$value_q->fvf_main_field_id] = !empty($multiAnswers) ? $multiAnswers->answer : "";
            }
            $product_kg_daywise = 0;
            $product_kg_shift = 0;
            if (!empty($product_type) && !empty($resource_name)) {
                $fvf_main_form_id_new = 1020;
                $sql_query = "select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_audit_id in(select fvf_main_audit_id from form_via_form_main_audit_answers where fvf_main_form_id = 1020 and answer = '" . $product_type . "' and fvf_main_field_type = 'Material') and fvf_main_form_id = 1020  and answer = '" . $resource_name . "' and fvf_main_field_type = 'Resource';";
                $last_result = $this->db->query($sql_query);
                $fvf_main_audit_id = $last_result->num_rows() > 0 ? $last_result->row()->fvf_main_audit_id : "";
                if (!empty($fvf_main_audit_id)) {
                    $product_kg = $this->db->query("SELECT answer FROM form_via_form_main_audit_answers where fvf_main_form_id = 1020 and fvf_main_audit_id = " . $fvf_main_audit_id . " and fvf_main_field_id = 28522 ;");
                    $product_kg_shift = $product_kg->num_rows() > 0 ? round($product_kg->row()->answer / 2, 2) : '';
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
            $rowArray['actual_production'] = round($actual_production, 2);
            $rowArray['actual_productionA'] = round($actual_productionA, 2);
            $rowArray['actual_productionB'] = round($actual_productionB, 2);
            if ($end_datetime != "" && $start_datetime != "") {
                $selectedDate = strtotime($todate);
                $startdate = strtotime($start_datetime);
                $enddate = strtotime($end_datetime);
                if (($selectedDate >= $startdate) && ($selectedDate <= $enddate)) {
                    $dataArray[$key] = $rowArray;
                }
            }
        }
        $this->data['shift_id'] = !empty($shift_id) ? $shift_id : 0;
        $this->data['datalist'] = $dataArray;
        $this->load->view('production_report/shift/shift_report_filter', $this->data);
    }
    public function dailyProductionReport()
    {
        $today = date('Y-m-d');
        $form_id = 1021;
        $array_arg = array("fvf_main_form_id" => $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['form_id'] = $form_id;
        $this->data['today'] = $today;
        $this->load->view('form_via_form/report/daily_production/daily_production_report', $this->data);
    }
    public function dailyProductionReportFilter()
    {
        $month = $this->input->get("monthSelected");
        $year = date('Y');
        $this->data['start_date'] = date('Y-m-d', strtotime($year . '-' . $month . '-01')); // hard-coded '01' for first day
        $this->data['end_date'] = date('Y-m-t', strtotime($year . '-' . $month . '-01'));
        $this->data['last_day'] = date('t', strtotime($this->data['end_date']));
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('form_via_form/report/daily_production/daily_production_report_filter', $this->data);
    }
    /* Checksheet audit list*/
    public function checksheetAuditList()
    {
        $report_type = $this->input->get('type');

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"q_a_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));
        $data['report_type'] = $report_type;
        // echo $data['report_type'];exit();
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list', $data);
    }
    public function checksheetAuditFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $report_type = $this->input->get("report_type");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        $data['report_type'] = $report_type;
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list_filter', $data);
    }
    public function reportSupplierAuditList()
    {
        $report_type = $this->input->get("type");

        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"parameter_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        // echo "<pre>"; print_r($data['audit_list']);exit();
        $data['report_type'] = $report_type;
        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));

        // $data['audit_list'] = $this->FormViaFormReportModel->getReportAuditList(array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"plant_id"=>$this->plant_id));
        $this->load->view('form_via_form/report/supplier_report/report_audit_list', $data);
    }
    public function reportSupplierAuditFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $report_type = $this->input->get("report_type");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $data['report_type'] = $report_type;
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        // echo "<pre>";print_r();exit($data['audit_list']);
        $this->load->view('form_via_form/report/supplier_report/checksheet_audit_list_filter', $data);
    }
    public function reportSupplierAuditView($fvf_main_audit_id)
    {
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, 147);
        // echo "<pre>";print_r($data);exit();
        $data['product_control_data'] = $this->FormViaFormReportModel->product_control_data($fvf_main_audit_id, 148);
        $data['process_control_data'] = $this->FormViaFormReportModel->process_control_data($fvf_main_audit_id, 163);
        $data['system_control_data'] = $this->FormViaFormReportModel->system_control_data($fvf_main_audit_id, 164);
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data($fvf_main_audit_id);

        $this->load->view('hero/supplier_report/report_audit_view', $data);
        // $this->load->view('form_via_form/report/supplier_report/report_audit_view',$data);
    }
    public function report_savepdf($fvf_main_audit_id)
    {
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, 147);
        $data['product_control_data'] = $this->FormViaFormReportModel->product_control_data($fvf_main_audit_id, 148);
        $data['process_control_data'] = $this->FormViaFormReportModel->process_control_data($fvf_main_audit_id, 163);
        $data['system_control_data'] = $this->FormViaFormReportModel->system_control_data($fvf_main_audit_id, 164);
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data($fvf_main_audit_id);
        $this->load->view('hero/supplier_report/supplier_report_pdf', $data);
        // $this->load->view('form_via_form/report/supplier_report/supplier_report_pdf',$data);
    }
    // Nilesh Work Start 03/02/2023
    public function showSupplierAudit($fvf_main_audit_id)
    {
        $general_section1 = 1652;
        $general_section2 = 1653;
        $product_data_sections = "1695,1696,1697,1698,1699,1700,1701";
        $process_data_sections = "1702,1703,1704,1705,1706,1707,1708";
        $system_data_sections = "1709,1710,1711,1712,1713,1714,1715,1716";
        $summaray_section = "1695,1696,1697,1698,1699,1700,1701,1702,1703,1704,1705,1706,1707,1708,1709,1710,1711,1712,1713,1714,1715,1716";
        $data['obervation_section_id'] = 1654;

        if ($this->module_id == 12) {
            $general_section1 = 4950;
            $general_section2 = 4951;
            $product_data_sections = "4953,4954,4955,4956,4957,4958,4959";
            $process_data_sections = "4960,4961,4962,4963,4964,4965,4966";
            $system_data_sections = "4967,4968,4969,4970,4971,4972,4973,4974";
            $summaray_section = "4953,4954,4955,4956,4957,4958,4959,4960,4961,4962,4963,4964,4965,4966,4967,4968,4969,4970,4971,4972,4973,4974";
            $data['obervation_section_id'] = 4952;
        }
        $data['product_data_sections'] = $product_data_sections;
        $data['process_data_sections'] = $process_data_sections;
        $data['system_data_sections'] = $system_data_sections;
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);

        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section1);
        $data['general_section1'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section2);
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data_new($fvf_main_audit_id, $summaray_section); //4952
        // echo "<pre>";print_r($data['audit_summary_data']);exit;
        $data['product_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $product_data_sections);
        // echo $this->db->last_query();exit;
        $data['process_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $process_data_sections);
        $data['system_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $system_data_sections);
        if ($this->module_id == 12) {
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data_newModule($fvf_main_audit_id);
        } else {
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data($fvf_main_audit_id);
        }
        // echo "<pre>";print_r($data['sectiondata']);exit;

        $this->load->view('hero/supplier_report/show_supplier_audit', $data);
        // $this->load->view('form_via_form/report/supplier_report/show_supplier_audit',$data);
    }
    public function show_reportpdf($fvf_main_audit_id)
    {
        $general_section1 = 1652;
        $general_section2 = 1653;
        $product_data_sections = "1695,1696,1697,1698,1699,1700,1701";
        $process_data_sections = "1702,1703,1704,1705,1706,1707,1708";
        $system_data_sections = "1709,1710,1711,1712,1713,1714,1715,1716";
        $summaray_section = "1695,1696,1697,1698,1699,1700,1701,1702,1703,1704,1705,1706,1707,1708,1709,1710,1711,1712,1713,1714,1715,1716";
        $data['obervation_section_id'] = 1654;

        if ($this->module_id == 12) {
            $general_section1 = 4950;
            $general_section2 = 4951;
            $product_data_sections = "4953,4954,4955,4956,4957,4958,4959";
            $process_data_sections = "4960,4961,4962,4963,4964,4965,4966";
            $system_data_sections = "4967,4968,4969,4970,4971,4972,4973,4974";
            $summaray_section = "4953,4954,4955,4956,4957,4958,4959,4960,4961,4962,4963,4964,4965,4966,4967,4968,4969,4970,4971,4972,4973,4974";
            $data['obervation_section_id'] = 4952;
        }
        $action_type = $this->input->get("type");
        $data['product_data_sections'] = $product_data_sections;
        $data['process_data_sections'] = $process_data_sections;
        $data['system_data_sections'] = $system_data_sections;
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section1);
        $data['general_section1'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section2);
        $data['product_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $product_data_sections);
        $data['process_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $process_data_sections);
        $data['system_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $system_data_sections);
        // $data['summary_data'] = $this->FormViaFormReportModel->summary_data($fvf_main_audit_id);
        if ($this->module_id == 12) {
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data_newModule($fvf_main_audit_id);
        } else {
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data($fvf_main_audit_id);
        }
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data_new($fvf_main_audit_id);
        // $this->load->view('form_via_form/report/supplier_report/show_reportpdf',$data);
        if ($action_type != '' && $action_type == 'pdf-data') {
            $this->load->view('hero/supplier_report/show_report_pdf_save', $data);
        } else {
            $this->load->view('hero/supplier_report/show_reportpdf', $data);
        }
    }
    /* End */
    // Show parameter audit data
    // Nilesh work start
    public function parameterReport($fvf_main_audit_id)
    {
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $fvf_main_form_id = $data['main_audit']->fvf_main_form_id ?? 0;
        // echo $fvf_main_form_id;exit();
        // $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['section_data'] = $this->FormViaFormReportModel->get_section_data($fvf_main_form_id);
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        // echo "<pre>";print_r($data);exit();
        $this->load->view('hero/parameter/parameter_report', $data);
    }
    public function ncSummaryReport()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"nc_summary_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        // get filter parameter 
        $form_id = $this->input->get('fvf_main_form_id');
        $fromdate = $this->input->get('fromdate');

        $filter_date = $fromdate ? explode('-', $fromdate) : explode('-', date('m-Y'));
        $start_date = "01-" . $filter_date['0'] . "-" . $filter_date['1'];
        $end_date = date("Y-m-t", strtotime($start_date));

        $this->data['start_date'] = strtotime($start_date);
        $this->data['end_date'] = strtotime($end_date);
        $this->data['total_days'] = date('d', strtotime($end_date));
        $this->data['fromdate'] = $fromdate ?? date('m-Y');
        // get form list 
        $this->data['form_list'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms", "module_id", "$this->module_id", "fvf_main_form_id,fvf_main_form_name", array("company_id" => $this->company_id, "deleted_at" => "0000-00-00 00:00:00"));
        $fvf_main_form_id = $form_id ?? $this->data['form_list'][0]->fvf_main_form_id;
        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        // get form question list 
        $this->data['question_list'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_fields", "fvf_main_form_id", $fvf_main_form_id, "fvf_main_field_id,fvf_section_id,fvf_main_field_name,fvf_main_field_type", array("deleted_at" => "0000-00-00 00:00:00"), "", "", "");

        $arg = array("fvf_main_form_id" => $fvf_main_form_id, "year" => $filter_date['1'], "month" => $filter_date['0']);
        $this->data['result'] = $this->FormViaFormReportModel->get_nc_data($arg);

        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['result']);exit();
        $this->load->view('hero/parameter/summary_report', $this->data);
    }
    // end
    public function checksheetAuditPDFreport($fvf_main_audit_id)
    {
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_formdata'] = $this->FormViaFormReportModel->getMainFormDataReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        // echo "<pre>";print_r($data['main_formdata']);exit();
        // vipin#02May2023
        $data['company_id'] = $this->company_id;

        // echo '<pre>';print_r($data); echo '</pre>';exit;
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_pdfreport', $data);
    }
    public function checksheetAuditView($fvf_main_audit_id)
    {
        $rp_type = $this->input->get("rp_type");
        $main_audit = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_audit'] = $main_audit;
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $main_audit->area_id, "resource_id" => $main_audit->resource_id, "subresource_id" => $main_audit->subresource_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['resource_name'] = $infra_data->resource_name;
        $data['subresource_name'] = $infra_data->subresource_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['rp_type'] = $rp_type;

        $fvf_main_form_id = $main_audit->fvf_main_form_id;
        $data['question_information'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,is_total_score")[0] ?? "";
        // @Nilesh@260826##-added[is_total_score] to show score column base on question information

        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_view', $data);
    }
    /* end*/

    /* NC Report */
    public function ncReportList()
    {
        $report_type = $this->input->get('type');

        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"nc_report");
        if(isset($report_type) && $report_type == 'nc_open'){
            $arg['report_type'] = 'nc_open_report';
        }
        if(isset($report_type) && $report_type == 'nc_close'){
            $arg['report_type'] = 'nc_closed_report';
        }
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-7 day"));

        $arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "report_type" => $report_type);
        $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClistNew($arg);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $data['users'] = $this->User->getUserlistResponsiblity($array_arg);

        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));
        $data['form_type'] = $report_type ? $report_type : '';
        $data['checksheet_type'] = !empty($checksheet_type) ? $checksheet_type : 'main_form';
        $this->load->view('form_via_form/report/ncreport/ncreport_list', $data);
    }


    public function ncReportListCron()
    {

        $report_type = $this->input->get('type');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-7 day"));

        $arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "report_type" => $report_type);

        print_r($arg);
        die;
        $nc_list = $this->FormViaFormReportModel->getNCReportNClistNew($arg);


        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);
        $table_columns = array(
            "ID",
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
        foreach ($table_columns as $field) {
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
            $object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $value_a->task_remark);
            $object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $value_a->task_completion_image);
            $object->getActiveSheet()->getStyle('A1:' . $highestColumn . "1")->getFont()->setBold(true);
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




    public function ncReportListFilter()
    {
        $report_type = $this->input->get('type');
        $checksheet_type = $this->input->get('checksheet_type');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "report_type" => $report_type, "checksheet_type" => $checksheet_type);
        // add this for sub form nc raise  vipin@03102023
        if ($checksheet_type == 'sub_form') {
            $nc_list = $this->FormViaFormReportModel->getNCReportNClistSubForm($arg);
            $data['nc_list'] = $nc_list;
        } else {
            $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClistNew($arg);
        }
        $data['checksheet_type'] = !empty($checksheet_type) ? $checksheet_type : 'main_form';
        // print_r($data['nc_list']);
        // exit;
        $this->load->view('form_via_form/report/ncreport/ncreport_list_filter', $data);
    }
    public function sendMainReport()
    {
        //$message = "No Data Found!";
        $this->load->model('EmailModel');
        $report_type = $this->input->get('type');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $userids = $this->input->get("userids");
        $todate = date("Y-m-d", strtotime($todate));
        $data['nc_list'] = $this->FormViaFormReportModel->getNCReportNClist(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "report_type" => $report_type));
        if (!empty($userids)) {
            $data['module_id'] = $this->module_id;
            /*$htmlFilter = $this->load->view('form_via_form/report/ncreport/ncreport_list_mail',$data,TRUE);
            $message.= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find NC Report Below</p>";
            $message.= $htmlFilter;
            $message.= "</table></div></body></html>";*/
            if ((!empty($data['nc_list'])) && (!empty($data['module_id']))) {

                $htmlFilter = $this->load->view('form_via_form/report/ncreport/ncreport_list_mail', $data, TRUE);
                $message .= "<html><head></head><body><div><p>Dear Sir/Ma'am,</p><p>Kindly Find NC Report Below</p>";
                $message .= $htmlFilter;
                $message .= "</table></div></body></html>";
            } else {
                $message = "No Data Found!";
            }
            $message .= "<br>Thanks";
            $subject = "NC Report";
            foreach ($userids as $u_k => $u_val) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $u_val);
                if ($user_data && $user_data->is_email_notification == 1) {
                    $email = $user_data->email;
                    // $email = "nilesh.pandit@designx.in";
                    $res = $this->EmailModel->newSendEmail($email, $subject, $message);
                    //$res = $this->EmailModel->sendEmail($email, null, $subject, $message);
                    // echo "<pre>";print_r($res);exit();
                    if ($res) {

                        $arg_lg = array("company_id" => $user_data->company_id, "module_id" => $this->module_id, "email_id" => $user_data->email, "type" => "fvf_nc_report", "success_flag" => 1);
                        $this->EmailModel->storeEmailLog($arg_lg);

                        $message = "Email send successfully.";
                        // echo "Email send successfully<br>";
                        $this->session->set_flashdata('success', 'Email send successfully.');
                    } else {
                        // echo "error";
                        $this->session->set_flashdata('error', 'Email send error!');
                        $message = "Email send error!";
                    }
                } else {
                    $message = "user email notification disable!";
                    $this->session->set_flashdata('error', 'user email notification disable!');
                }
            }
        }
        echo json_encode($message);
        // redirect($_SERVER['HTTP_REFERER']);
    }

    /* Machine history card report*/

    public function machineHistoryReportList()
    {

        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-5 day"));

        $array_arg = array("company_id" => $this->company_id, "module_id" => array($this->breakdown_module_id, $this->maintance_module_id), "fromdate" => $fromdate, "todate" => $todate);
        $data['audit_list'] = $this->FormViaFormReportModel->getMachineHistoryStaticReportAudits($array_arg);
        /* echo "<pre>";
        print_r($data['audit_list']);
        echo "</pre>";
        exit; */

        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));

        $data['breakdown_module_id'] = $this->breakdown_module_id;
        $data['maintance_module_id'] = $this->maintance_module_id;
        $data['subform_closure_id'] = $this->subform_closure_id;
        $data['subform_closure_field_id'] = $this->subform_closure_field_id;
        $data['subform_capa_id'] = $this->subform_capa_id;
        $data['subform_capa_field_id'] = $this->subform_capa_field_id;
        $data['subform_closure_sparepart_field_id'] = $this->subform_closure_sparepart_field_id;

        $data['mainform_field_problem_desc_id'] = $this->mainform_field_problem_desc_id;

        $data['maintenance_option_name_label'] = $this->maintenance_option_name_label;

        $this->load->view('form_via_form/report/machinehistory/machinehistory_list', $data);
    }

    public function machineHistoryReportListFilter()
    {

        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));

        $array_arg = array("company_id" => $this->company_id, "user_id" => $this->user_id, "module_id" => array($this->breakdown_module_id, $this->maintance_module_id), "fromdate" => $fromdate, "todate" => $todate);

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


        $this->load->view('form_via_form/report/machinehistory/machinehistory_list_filter', $data);
    }

    /* end */

    /* Start abhishek */
    public function tabularreportforaudits($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $str_date = '';
        $end_date = '';
        if ($_POST) {

            $date_formula = $_POST['date_formula'];

            if ($date_formula == 'today') {
                $date = date('Y-m-d');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) = '" . $date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_week') {
                $monday = strtotime("last monday");
                $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
                $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
                $from_date = date("Y-m-d", $monday);
                $to_date = date("Y-m-d", $sunday);
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '" . $from_date . "' AND '" . $to_date . "'  ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_month') {
                $month = date('m');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND MONTH(created_at) = '" . $month . "' ORDER BY `created_at` DESC")->result();
                //$query.= " AND MONTH(".$filter_date_col.") =  (".$month.") ";
                # code...
            } else if ($date_formula == 'current_year') {
                $year = date('Y');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND YEAR(created_at) = '" . $year . "' ORDER BY `created_at` DESC")->result();
            } else {
                $str_date = $_POST['start_date'];
                $e_date = $_POST['end_date'];
                $date1 = explode('/', $str_date);
                $d = $date1[0];
                $m = $date1[1];
                $y = $date1[2];
                $start_date = $y . '-' . $m . '-' . $d;
                // date("Y-m-d", strtotime($_POST['start_date']));
                $date2 = explode('/', $e_date);
                $d2 = $date2[0];
                $m2 = $date2[1];
                $y2 = $date2[2];
                $end_date = $y2 . '-' . $m2 . '-' . $d2;

                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND created_at between '" . $start_date . "' AND '" . $end_date . "' ORDER BY `created_at` DESC")->result();
                $this->data['str_date'] = $start_date;
                $this->data['end_date'] = $end_date;
            }
            $this->data['date_formula'] = $date_formula;
        } else {
            $monday = strtotime("last monday");
            $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
            $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
            $from_date = date("Y-m-d", $monday);
            $to_date = date("Y-m-d", $sunday);
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '" . $from_date . "' AND '" . $to_date . "'  ORDER BY `created_at` DESC")->result();
        }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        //echo $this->db->last_query(); die;
        $this->data['form_id'] = $form_id;
        $this->load->view('form_via_form/report/detailedreport/tabular_report_iframe', $this->data);
    }

    public function tabularreportbreakdownopen($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $str_date = '';
        $end_date = '';
        if ($_POST) {

            $date_formula = $_POST['date_formula'];

            if ($date_formula == 'today') {
                $date = date('Y-m-d');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND date(created_at) = '" . $date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_week') {
                $monday = strtotime("last monday");
                $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
                $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
                $from_date = date("Y-m-d", $monday);
                $to_date = date("Y-m-d", $sunday);
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_month') {
                $month = date('m');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND month(created_at) = '" . $month . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_year') {
                $year = date('Y');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND year(created_at) = '" . $year . "' ORDER BY `created_at` DESC")->result();
            } else {
                $str_date = $_POST['start_date'];
                $e_date = $_POST['end_date'];
                $date1 = explode('/', $str_date);
                $d = $date1[0];
                $m = $date1[1];
                $y = $date1[2];
                $start_date = $y . '-' . $m . '-' . $d;
                // date("Y-m-d", strtotime($_POST['start_date']));
                $date2 = explode('/', $e_date);
                $d2 = $date2[0];
                $m2 = $date2[1];
                $y2 = $date2[2];
                $end_date = $y2 . '-' . $m2 . '-' . $d2;
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND  date(created_at) between '" . $start_date . "' AND '" . $end_date . "' ORDER BY `created_at` DESC")->result();
                $this->data['str_date'] = $start_date;
                $this->data['end_date'] = $end_date;
            }
        } else {
            //$this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = '149' AND task_status = '1' ORDER BY `created_at` DESC")->result();
            $monday = strtotime("last monday");
            $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
            $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
            $from_date = date("Y-m-d", $monday);
            $to_date = date("Y-m-d", $sunday);
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '1' AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
        }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id;

        $this->load->view('form_via_form/report/detailedreport/tabular_break_open', $this->data);
    }

    public function tabularreportbreakdownclosed($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $str_date = '';
        $end_date = '';
        if ($_POST) {

            $date_formula = $_POST['date_formula'];

            if ($date_formula == 'today') {
                $date = date('Y-m-d');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND date(created_at) = '" . $date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_week') {
                $monday = strtotime("last monday");
                $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
                $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
                $from_date = date("Y-m-d", $monday);
                $to_date = date("Y-m-d", $sunday);
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_month') {
                $month = date('m');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND month(created_at) = '" . $month . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_year') {
                $year = date('Y');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND year(created_at) = '" . $year . "' ORDER BY `created_at` DESC")->result();
            } else {
                $str_date = $_POST['start_date'];
                $e_date = $_POST['end_date'];
                $date1 = explode('/', $str_date);
                $d = $date1[0];
                $m = $date1[1];
                $y = $date1[2];
                $start_date = $y . '-' . $m . '-' . $d;
                // date("Y-m-d", strtotime($_POST['start_date']));
                $date2 = explode('/', $e_date);
                $d2 = $date2[0];
                $m2 = $date2[1];
                $y2 = $date2[2];
                $end_date = $y2 . '-' . $m2 . '-' . $d2;
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND  date(created_at) between '" . $start_date . "' AND '" . $end_date . "' ORDER BY `created_at` DESC")->result();
                $this->data['str_date'] = $start_date;
                $this->data['end_date'] = $end_date;
            }
        } else {
            //$this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = '149' AND task_status = '2' ORDER BY `created_at` DESC")->result();
            $monday = strtotime("last monday");
            $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
            $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
            $from_date = date("Y-m-d", $monday);
            $to_date = date("Y-m-d", $sunday);
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audit_answers` WHERE `fvf_main_form_id` = " . $form_id . " AND task_status = '2' AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
        }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id;

        $this->load->view('form_via_form/report/detailedreport/tabular_break_closed', $this->data);
    }

    public function tabularbreakdownabove($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $str_date = '';
        $end_date = '';
        if ($_POST) {

            $date_formula = $_POST['date_formula'];

            if ($date_formula == 'today') {
                $date = date('Y-m-d');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND  time_duration > 120 AND date(created_at) = '" . $date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_week') {
                $monday = strtotime("last monday");
                $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
                $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
                $from_date = date("Y-m-d", $monday);
                $to_date = date("Y-m-d", $sunday);
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND  time_duration > 120 AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_month') {
                $month = date('m');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND  time_duration > 120 AND month(created_at) = '" . $month . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_year') {
                $year = date('Y');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND  time_duration > 120 AND year(created_at) = '" . $year . "' ORDER BY `created_at` DESC")->result();
            } else {
                $str_date = $_POST['start_date'];
                $e_date = $_POST['end_date'];
                $date1 = explode('/', $str_date);
                $d = $date1[0];
                $m = $date1[1];
                $y = $date1[2];
                $start_date = $y . '-' . $m . '-' . $d;
                // date("Y-m-d", strtotime($_POST['start_date']));
                $date2 = explode('/', $e_date);
                $d2 = $date2[0];
                $m2 = $date2[1];
                $y2 = $date2[2];
                $end_date = $y2 . '-' . $m2 . '-' . $d2;
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND time_duration > 120 AND  date(created_at) between '" . $start_date . "' AND '" . $end_date . "' ORDER BY `created_at` DESC")->result();
                $this->data['str_date'] = $start_date;
                $this->data['end_date'] = $end_date;
            }
        } else {
            //$this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = '149' AND time_duration > 120 ORDER BY `created_at` DESC")->result();
            $monday = strtotime("last monday");
            $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
            $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
            $from_date = date("Y-m-d", $monday);
            $to_date = date("Y-m-d", $sunday);
            $this->data['formaudits'] = $this->db->query("SELECT * FROM `sview_form_subform_data` WHERE `fvf_main_form_id` = " . $form_id . " AND  time_duration > 120 AND date(created_at) between '" . $from_date . "' AND '" . $to_date . "' ORDER BY `created_at` DESC")->result();
        }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        $this->data['date_formula'] = $date_formula;
        $this->data['form_id'] = $form_id;

        $this->load->view('form_via_form/report/detailedreport/tabular_break_above', $this->data);
    }

    public function reportformauditsiframe($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $this->data['machinedata'] = $this->FormViaFormReportModel->detailedReportFormMachines($array_arg);
        $this->load->view('form_via_form/report/detailedreport/report_for_iframe', $this->data);
    }

    public function reportformauditsmttr($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->load->view('form_via_form/report/detailedreport/report_mttr_iframe', $this->data);
    }

    public function reportformmttr($form_id)
    {
        $array_arg = array("fvf_main_form_id" => $form_id);
        $str_date = '';
        $end_date = '';
        if ($_POST) {

            $date_formula = $_POST['date_formula'];

            if ($date_formula == 'today') {
                $date = date('Y-m-d');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) = '" . $date . "' ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_week') {
                $monday = strtotime("last monday");
                $monday = date('w', $monday) == date('w') ? $monday + 7 * 86400 : $monday;
                $sunday = strtotime(date("Y-m-d", $monday) . " +6 days");
                $from_date = date("Y-m-d", $monday);
                $to_date = date("Y-m-d", $sunday);
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND date(created_at) between  '" . $from_date . "' AND '" . $to_date . "'  ORDER BY `created_at` DESC")->result();
            } else if ($date_formula == 'current_month') {
                $month = date('m');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND MONTH(created_at) = '" . $month . "' ORDER BY `created_at` DESC")->result();
                //$query.= " AND MONTH(".$filter_date_col.") =  (".$month.") ";
                # code...
            } else if ($date_formula == 'current_year') {
                $year = date('Y');
                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND YEAR(created_at) = '" . $year . "' ORDER BY `created_at` DESC")->result();
            } else {
                $str_date = $_POST['start_date'];
                $e_date = $_POST['end_date'];
                $date1 = explode('/', $str_date);
                $d = $date1[0];
                $m = $date1[1];
                $y = $date1[2];
                $start_date = $y . '-' . $m . '-' . $d;
                // date("Y-m-d", strtotime($_POST['start_date']));
                $date2 = explode('/', $e_date);
                $d2 = $date2[0];
                $m2 = $date2[1];
                $y2 = $date2[2];
                $end_date = $y2 . '-' . $m2 . '-' . $d2;

                $this->data['formaudits'] = $this->db->query("SELECT * FROM `form_via_form_main_audits` WHERE `fvf_main_form_id` = " . $form_id . " AND `deleted_at` = '0000-00-00 00:00:00' AND created_at between '" . $start_date . "' AND '" . $end_date . "' ORDER BY `created_at` DESC")->result();
                $this->data['str_date'] = $start_date;
                $this->data['end_date'] = $end_date;
            }
            $this->data['date_formula'] = $date_formula;
        } else {
            $this->data['formaudits'] = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
        }
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);

        $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        //die;

        $this->load->view('form_via_form/report/detailedreport/report_mttr', $this->data);
    }

    /* end*/

    /* Created By: Shraddha Choyal
      Used For: Delete multiple audits
      Created Date: 27-05-2024 */
    public function deleteMultipleAuditData()
    {
        //Validate CSRF token //@mitesh@30102024
        //validateCsrf("custom_csrf_token_fvf_audit_delete"); - its creating issue if you dont reload the page after ajax delete - So validating csrf token is commented @mitesh@30102024

        $fvf_main_audit_id = $this->input->post('fvf_main_audit_ids');

        //@kiran@18032025 - Bug :- Normal adnin is unable to delete audit

        if (in_array($this->user_role, array(2, 7, 5)) && $fvf_main_audit_id) {
            $delete_audit = array("deleted_at" => CURRENT_DATETIME);

            for ($i = 0; $i < count($fvf_main_audit_id); $i++) {
                $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id[$i], $delete_audit);
                $this->Sitefunction->updateData("form_via_form_sub_audits", "fvf_main_audit_id", $fvf_main_audit_id[$i], $delete_audit);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_audit_id", $fvf_main_audit_id[$i], $delete_audit);
                $this->db->query("UPDATE form_via_form_sub_audit_answers SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '" . $fvf_main_audit_id[$i] . "')");
                $this->Sitefunction->updateData("material_store", "audit_id", $fvf_main_audit_id[$i], $delete_audit);

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id[$i], 'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteMultipleAuditData - For Audit ID');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

                // deleted data in addition tables as required #vipin@18May2023                
                $update = array('audit_id' => 0);
                $this->Sitefunction->updateData("form_via_form_schedule_intervals", "audit_id", $fvf_main_audit_id[$i], $update);
                $this->Sitefunction->updateData("form_via_form_main_audits", "linked_mainaudit_id", $fvf_main_audit_id[$i], $delete_audit);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers", "linked_mainaudit_id", $fvf_main_audit_id[$i], $delete_audit);
                //end deleted data in addition tables as required

                $scheduleIdData = $this->Sitefunction->getScheduleIdFromAuditId($fvf_main_audit_id[$i]);
                if($scheduleIdData)
                {
                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteMultipleAuditData');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                }

                $auditIdData = $this->Sitefunction->getAuditIdFromLinkedAuditId($fvf_main_audit_id[$i]);
                if ($auditIdData) {
                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfCombined($auditIdData, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteMultipleAuditData - For Linked Audit Id');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                }

                $this->Sitefunction->addQueueForDeleteCompany($fvf_main_audit_id[$i], 'audit_id');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

                #ActivityLog-start
                $logData = [
                    "action" => "delete",
                    "table_name" => "form_via_form_main_audits",
                    "table_id" => $fvf_main_audit_id[$i],
                    "log_type" => 'audit_delete',
                    "additional_data" => "Also updated following table : form_via_form_sub_audits,form_via_form_main_audit_answers,form_via_form_sub_audit_answers,material_store",
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);

                $logData = [
                    "action" => "delete",
                    "table_name" => "form_via_form_schedule_intervals",
                    "table_id" => $fvf_main_audit_id[$i],
                    "log_type" => 'audit_delete',
                    "additional_data" => "set audit_id = 0 in form_via_form_schedule_intervals table and updated following table with key linked_mainaudit_id = fvf_main_audit_id: form_via_form_main_audits,form_via_form_main_audit_answers",
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end

                //@maulik@mixpanel-14/11/2024
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Admin - Multiple Audits Deleted',
                    array(
                        // "Module ID" => $this->module_id,
                        "Company ID" => $this->company_id,
                        'Audit Id' => $fvf_main_audit_id[$i],
                    )
                );

                //@kiran@19062025#combinedtablebotcall - 387970 - Need to call this dag and pass audit id and url on any form audit, edit of an audit, or deletion in an audit
                $this->load->model('v3/BotModel');
                $botdataarg = array(
                    "audit_id" => $fvf_main_audit_id[$i],
                    "url" => site_url()
                );
                $this->BotModel->auditSubmitCombinedTableBotStatic($botdataarg);
                //end
            }
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            return true;
        }
        // redirect($_SERVER['HTTP_REFERER']);
    } //end

    /* Delete audit */
    public function deleteFormAudit()
    {
        //Validate CSRF token //@mitesh@30102024
        validateCsrf("custom_csrf_token_fvf_audit_delete");
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');

        //@kiran@18032025 - Bug :- Normal adnin is unable to delete audit

        if (in_array($this->user_role, array(2, 7, 5)) && $fvf_main_audit_id) {

            $delete_audit = array("deleted_at" => CURRENT_DATETIME);

            $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id, $delete_audit);
            $this->Sitefunction->updateData("form_via_form_sub_audits", "fvf_main_audit_id", $fvf_main_audit_id, $delete_audit);
            $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_audit_id", $fvf_main_audit_id, $delete_audit);
            $this->db->query("UPDATE form_via_form_sub_audit_answers SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = '" . $fvf_main_audit_id . "')");
            $this->Sitefunction->updateData("material_store", "audit_id", $fvf_main_audit_id, $delete_audit);

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteFormAudit - For Audit ID');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            // deleted data in addition tables as required #vipin@18May2023
            $update = array('audit_id' => 0);
            $this->Sitefunction->updateData("form_via_form_schedule_intervals", "audit_id", $fvf_main_audit_id, $update);
            $this->Sitefunction->updateData("form_via_form_main_audits", "linked_mainaudit_id", $fvf_main_audit_id, $delete_audit);
            $this->Sitefunction->updateData("form_via_form_main_audit_answers", "linked_mainaudit_id", $fvf_main_audit_id, $delete_audit);
            //end deleted data in addition tables as required

            $scheduleIdData = $this->Sitefunction->getScheduleIdFromAuditId($fvf_main_audit_id);
            if($scheduleIdData)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteFormAudit');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            $auditIdData = $this->Sitefunction->getAuditIdFromLinkedAuditId($fvf_main_audit_id);
            if ($auditIdData) {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdData, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > deleteFormAudit - For Linked Audit Id');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            #ActivityLog-start
            $logData = [
                "action" => "delete",
                "table_name" => "form_via_form_main_audits",
                "table_id" => $fvf_main_audit_id,
                "log_type" => 'audit_delete',
                "additional_data" => "Also updated following table : form_via_form_sub_audits,form_via_form_main_audit_answers,form_via_form_sub_audit_answers,material_store",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);

            $logData = [
                "action" => "delete",
                "table_name" => "form_via_form_schedule_intervals",
                "table_id" => $fvf_main_audit_id,
                "log_type" => 'audit_delete',
                "additional_data" => "set audit_id = 0 in form_via_form_schedule_intervals table and updated following table with key linked_mainaudit_id = fvf_main_audit_id: form_via_form_main_audits,form_via_form_main_audit_answers",
                "existing_entry" => null
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end

            //@maulik@mixpanel-14/11/2024
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Audit Deleted',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" => $this->company_id,
                    'Audit Id' => $fvf_main_audit_id,
                )
            );

            //@kiran@19062025#combinedtablebotcall - 387970 - Need to call this dag and pass audit id and url on any form audit, edit of an audit, or deletion in an audit
            $this->load->model('v3/BotModel');
            $botdataarg = array(
                "audit_id" => $fvf_main_audit_id,
                "url" => site_url()
            );
            $this->BotModel->auditSubmitCombinedTableBotStatic($botdataarg);
            //end

            $this->session->set_flashdata('success', "Audit#$fvf_main_audit_id Deleted Successfully.");//@mitesh@30102024 - Flash message changed
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /* end*/

    /* Scheduling Report */
    public function schedulingReport()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"scheduling_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id);
        $schedulinglist = $this->FormViaFormReportModel->schedulingReportList($array_arg);
        $this->data['schedulinglist'] = $schedulinglist;
        $this->load->view('form_via_form/report/schedulingreport/schedulingreport', $this->data);
    }
    /* End*/

    /* MTTR Report */
    public function mttrReport()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"mttr_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "filterYear" => $filterYear, "filterMonth" => $filterMonth);
        $this->data['machines'] = $this->FormViaFormReportModel->mttrReportMachineList($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/mttrreport/mttrreport', $this->data);
    }
    public function mttrReportFilter()
    {
        $filterMonth = $this->input->get("filterMonth");
        $filterYear = $this->input->get("filterYear");
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "filterMonth" => $filterMonth, "filterYear" => $filterYear);
        $this->data['machines'] = $this->FormViaFormReportModel->mttrReportMachineList($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['filterMonth'] = $filterMonth;
        $this->data['filterYear'] = $filterYear;
        $this->load->view('form_via_form/report/mttrreport/mttrreport_filter', $this->data);
    }
    /* End */

    /* Section Performance */
    public function sectionPerformanceReport()
    {

        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"section_performance_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $array_arg = array("module_id" => $this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);

        $array_arg['fvf_main_form_id'] = $this->data['forms'] ? $this->data['forms'][0]->fvf_main_form_id : 0;
        $this->data['audits'] = $this->FormViaFormReportModel->getFormAudits($array_arg);

        $this->data['form_sections'] = $this->FormViaFormReportModel->getFormSections($array_arg);
        $this->data['form_name'] = $this->data['forms'] ? $this->data['forms'][0]->fvf_main_form_name : "";

        $this->load->view('form_via_form/report/sectionperformance_report/sectionperformance_report', $this->data);
    }
    public function sectionPerformanceReportFilter()
    {

        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        if ($fromdate && $todate) {
            $fromdate = date("Y-m-d", strtotime($fromdate));
            $todate = date("Y-m-d", strtotime($todate));
        }

        $array_arg = array("module_id" => $this->module_id, "fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
        $this->data['audits'] = $this->FormViaFormReportModel->getFormAudits($array_arg);
        $this->data['form_sections'] = $this->FormViaFormReportModel->getFormSections($array_arg);
        $this->data['form_name'] = $form_name;

        $this->load->view('form_via_form/report/sectionperformance_report/sectionperformance_report_filter', $this->data);
    }
    /* end*/

    /* Summary Report */
    public function summaryreportReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"summary_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $fromdate = "";
        $todate = "";
        $array_arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->load->view('form_via_form/report/summaryreport/summaryreport', $this->data);
    }

    public function summaryreportReportFilter()
    {

        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));

        $array_arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/summaryreport/summaryreport_filter', $this->data);
    }
    /* end*/

    /* Scoring report */
    public function scoringReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"scoring_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        $array_arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate);
        $this->data['areas'] = $this->FormViaFormReportModel->getAuditedAreas($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/scoringreport/scoringreport', $this->data);
    }
    public function scoringReportFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate);
        $this->data['areas'] = $this->FormViaFormReportModel->getAuditedAreas($array_arg);
        $this->data['module_id'] = $this->module_id;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->load->view('form_via_form/report/scoringreport/scoringreport_filter', $this->data);
    }
    /* end */

    /* Scheduling Status report*/
    public function schedulingStatusReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"schedulingStatus_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $filterYear = date("Y");
        $filterMonth = date("m");
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "filterYear" => $filterYear, "filterMonth" => $filterMonth);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportList($array_arg);
        $schedulinglist_new = $this->convertArrayByGroup($schedulinglist, "fvf_main_form_id");
        $this->data['schedulinglist'] = $schedulinglist_new;
        $this->data['filterYear'] = $filterYear;
        $this->data['filterMonth'] = $filterMonth;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport', $this->data);
    }
    function convertArrayByGroup($schedarray, $groupfield)
    {
        $level_arr = array();
        foreach ($schedarray as $key => &$entry) {
            $level_arr[$entry->$groupfield][$key] = $entry;
        }
        return $level_arr;
    }
    public function schedulingStatusReportFilter()
    {
        $filterMonth = $this->input->get("filterMonth");
        $filterYear = $this->input->get("filterYear");
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "filterMonth" => $filterMonth, "filterYear" => $filterYear);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportList($array_arg);
        $schedulinglist_new = $this->convertArrayByGroup($schedulinglist, "fvf_main_form_id");
        $this->data['schedulinglist'] = $schedulinglist_new;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport_filter', $this->data);
    }
    public function schedulingStatusReportView($form_id)
    {
        $array_arg = array("form_id" => $form_id);
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $schedulinglist = $this->FormViaFormReportModel->schedulingStatusReportFormWiseList($array_arg);
        $this->data['schedulinglist'] = $schedulinglist;
        $this->data['form_name'] = $formdata->fvf_main_form_name;
        $this->load->view('form_via_form/report/schedulingStatusreport/schedulingStatusreport_view', $this->data);
    }
    /* end*/

    /* Closure Report */
    public function closureTimeFormReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"closuretimeform_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);

        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
        $formaudits = $this->FormViaFormReportModel->closureReportFormAudits($array_arg);

        $array_arg = array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms", $array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_formreport', $this->data);
    }
    public function closureTimeFormReportFilter()
    {

        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        if (!$form_id) {
            return;
        }
        if ($fromdate && $todate) {
            $fromdate = date("Y-m-d", strtotime($fromdate));
            $todate = date("Y-m-d", strtotime($todate));
        }

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
        $formaudits = $this->FormViaFormReportModel->closureReportFormAudits($array_arg);

        $array_arg = array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms", $array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_formreport_filter', $this->data);
    }
    public function closureTimeTaskReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"closuretimetask_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "todate" => $todate, "fromdate" => $fromdate);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);

        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
        $formaudits = $this->FormViaFormReportModel->closureReportAuditsTask($array_arg);

        $array_arg = array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms", $array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_taskreport', $this->data);
    }
    public function closureTimeTaskReportFilter()
    {

        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        if (!$form_id) {
            return;
        }
        if ($fromdate && $todate) {
            $fromdate = date("Y-m-d", strtotime($fromdate));
            $todate = date("Y-m-d", strtotime($todate));
        }

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
        $formaudits = $this->FormViaFormReportModel->closureReportAuditsTask($array_arg);

        $array_arg = array("fvf_main_form_id" => $form_id, "deleted_at" => "0000-00-00 00:00:00");
        $subforms = $this->Sitefunction->fetchData("form_via_form_sub_forms", $array_arg);

        $this->data['module_id'] = $this->module_id;
        $this->data['forms'] = $forms;
        $this->data['formaudits'] = $formaudits;
        $this->data['form_name'] = $form_name;
        $this->data['form_id'] = $form_id;
        $this->data['subforms'] = $subforms;
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;

        $this->load->view('form_via_form/report/closuretimereport/closuretimer_taskreport_filter', $this->data);
    }
    /* end */

    /* MTBF advanced */
    public function mtbfAdvanced()
    {

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"mtbf_advanced_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, "todate" => $todate, "fromdate" => $fromdate);
        $forms = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);

        $form_id = $forms ? $forms[0]->fvf_main_form_id : 0;
        $form_name = $forms ? $forms[0]->fvf_main_form_name : "";

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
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

        $this->load->view('form_via_form/report/mtbfadvanced/mtbfadvanced', $this->data);
    }
    public function mtbfAdvancedFilter()
    {

        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $form_id = $this->input->get("form_id");
        $form_name = $this->input->get("form_name");

        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));

        $array_arg = array("fvf_main_form_id" => $form_id, "fromdate" => $fromdate, "todate" => $todate);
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

        $this->load->view('form_via_form/report/mtbfadvanced/mtbfadvanced_filter', $this->data);
    }
    /* End*/

    /* Schedule maintenance report */
    public function scheduleMaintenanceReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"maintenance_schedule_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $year = date("Y");
        $month = date("m");

        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "year" => $year);
        $schedulelist = $this->FormViaFormReportModel->scheduleMaintenanceReportList($array_arg);
        $this->data['schedulelist'] = $schedulelist;
        $this->data['area_list'] = $this->FormViaFormReportModel->moduleWiseAreaList($this->module_id);
        // echo "<pre>";print_r($this->data['area_list']);exit();
        $this->data['year'] = $year;
        $this->data['month'] = $month;
        $this->load->view('form_via_form/report/schedule_maintenance/schedule_maintenance', $this->data);
    }
    public function scheduleMaintenanceReportFilter()
    {
        $year = $this->input->get("filterYear");
        $month = $this->input->get("filterMonth");
        $area_id = $this->input->get("area_id");
        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "year" => $year, "month" => $month, "area_id" => $area_id);
        $schedulelist = $this->FormViaFormReportModel->scheduleMaintenanceReportList($array_arg);
        $this->data['schedulelist'] = $schedulelist;
        $this->data['year'] = $year;
        $this->data['month'] = $month;
        $this->load->view('form_via_form/report/schedule_maintenance/schedule_maintenance_filter', $this->data);
    }
    /* End Schedule maintenance report */

    /* Audit edit*/
    public function auditMainEditAction()
    {
        $fvf_main_ans_id = $this->input->post("fvf_main_ans_id");
        $answer = $this->input->post("answer");
        $answer_remark = $this->input->post("answer_remark");
        if (!$fvf_main_ans_id) {
            $this->session->set_flashdata('error', 'Please fill answer.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $update = array("answer_remark" => $answer_remark, "updated_at" => CURRENT_DATETIME);
        if ($answer || $answer == 0) {
            $update['answer'] = $answer;
        }
        $is_updated = $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $fvf_main_ans_id, $update);
        if (!$is_updated) {
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $auditIdQueue = $this->Sitefunction->getAuditId($fvf_main_ans_id);
        if ($auditIdQueue) {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > auditMainEditAction');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $fvf_main_ans_id), "fvf_main_audit_id")[0] ?? "";
        if ($audit_data->fvf_main_audit_id) {
            $update_adt = array("is_hide_inserted" => 0);
            $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $audit_data->fvf_main_audit_id, $update_adt);
        }

        $this->session->set_flashdata('success', 'Answer updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function auditSubEditAction()
    {
        $fvf_sub_ans_id = $this->input->post("fvf_sub_ans_id");
        $answer = $this->input->post("answer");
        $answer_remark = $this->input->post("answer_remark");
        if (!$fvf_sub_ans_id) {
            $this->session->set_flashdata('error', 'Please fill answer.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $update = array("answer_remark" => $answer_remark, "updated_at" => CURRENT_DATETIME);
        if ($answer || $answer == 0) {
            $update['answer'] = $answer;
        }
        $is_updated = $this->Sitefunction->updateData("form_via_form_sub_audit_answers", "fvf_sub_ans_id", $fvf_sub_ans_id, $update);
        if (!$is_updated) {
            $this->session->set_flashdata('error', 'Update error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $this->session->set_flashdata('success', 'Answer updated.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end*/

    /* Schedule weekly Cleaning & Disinjection report */
    public function scheduleWeeklyCleaningReport()
    {

        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"schedule_weekly_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $year = date("Y");
        $current_week = $this->weekNumber(date("Y-m-d"));
        $weekdates = $this->getStartAndEndDate($current_week, $year);
        $previous_weekdates = $this->getStartAndEndDate($current_week - 1, $year);
        // echo "<pre>";print_r($previous_weekdates);exit();

        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "weekdates" => $weekdates, "previous_weekdates" => $previous_weekdates, "current_week" => $current_week);
        $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);

        $this->data['current_week'] = $current_week;
        $this->data['weekdates'] = $weekdates;
        $this->data['schedulelist'] = $schedulelist;

        $this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport', $this->data);
    }

    function weekNumber($date)
    {
        $date = new DateTime($date);
        return $week = $date->format("W");
    }
    function getStartAndEndDate($week, $year)
    {
        $dto = new DateTime();
        $dto->setISODate($year, $week);
        $ret['week_start'] = $dto->format('Y-m-d');
        $dto->modify('+6 days');
        $ret['week_end'] = $dto->format('Y-m-d');
        return $ret;
    }

    public function scheduleWeeklyCleaningReportFilter()
    {

        $current_week = $this->input->get("filterWeek");

        $year = date("Y");
        $weekdates = $this->getStartAndEndDate($current_week, $year);
        $previous_weekdates = $this->getStartAndEndDate($current_week - 1, $year);

        $array_arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "weekdates" => $weekdates, "previous_weekdates" => $previous_weekdates, "current_week" => $current_week);
        $schedulelist = $this->FormViaFormReportModel->scheduleWeeklyReport($array_arg);

        $this->data['current_week'] = $current_week;
        $this->data['weekdates'] = $weekdates;
        $this->data['schedulelist'] = $schedulelist;

        $this->load->view('form_via_form/report/schedule_weeklyreport/schedule_weeklyreport_filter', $this->data);
    }

    /* end */

    public function formReportAuditEditView()
    {
        $answer_data = $this->input->get("answer_data");
        $this->load->view("form_via_form/report/detailedreport/report_formaudits_edit_answer", ["answer_data" => (object) $answer_data]);
    }

    /* PM schedule report */
    public function pmScheduleReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"pm_schedule_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $fromdate = date("Y-m-d", strtotime("-1 month"));
        $todate = date("Y-m-d");
        $this->data['plants'] = $this->FormViaFormReportModel->pmSchedulePlantList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "user_role" => $this->user_role, "user_id" => $this->user_id));
        $this->data['fromdate'] = $fromdate;
        $this->data['todate'] = $todate;
        $this->data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        $plant_ids = array_column($this->data['plants'], "plant_id");
        $plant_ids = implode(',', $plant_ids);
        $this->data['plant_users'] = $this->FormViaFormReportModel->getPlantUsers($plant_ids);
        $this->load->view('form_via_form/report/pm_schedule/pm_schedule', $this->data);
    }
    public function pmScheduleReportAjax()
    {

        $postData = $this->input->post();

        $fromdate = date("Y-m-d", strtotime($postData['fromdate']));
        $todate = date("Y-m-d", strtotime($postData['todate']));

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "user_id" => $this->user_id, "user_role" => $this->user_role, "is_total" => 1);
        //$totalRecords = $this->FormViaFormReportModel->pmScheduleReportList($arg_total);
        //@kiran@21092023
        $totalRecords = $this->FormViaFormReportModel->pmScheduleReportListNew($arg_total);

        $arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "area_id" => $postData['area_id'], "plant_id" => $postData['plant_id'], "resource_id" => $postData['resource_id'], "subresource_id" => $postData['subresource_id'], "is_limit" => 1, "audit_type" => $postData["audit_type"], "frequency_type" => $postData["frequency_type"], "rowperpage" => $rowperpage, "start" => $start, "user_id" => $this->user_id, "user_role" => $this->user_role);
        //$records = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        //@kiran@21092023
        $records = $this->FormViaFormReportModel->pmScheduleReportListNew($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        //$totalRecordsWithFilter = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        //@kiran@21092023
        $totalRecordsWithFilter = $this->FormViaFormReportModel->pmScheduleReportListNew($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }

    public function reportAuditCeatCustomList()
    {
        $this->load->view('form_via_form/report/custom_report/custom_ceat_audit_report_list');
    }


    public function reportAuditCeatCustomAuditView()
    {

        $this->load->view('form_via_form/report/custom_report/report_view');
    }


    public function reportAuditCeatCustomListDetail()
    {
        $this->load->view('form_via_form/report/custom_report/custom_ceat_audit_report_list_new');
    }

    public function reportAuditCeatCustomAuditViewDetail()
    {

        $this->load->view('form_via_form/report/custom_report/report_view_new');
    }

    public function pmScheduleReportMail()
    {
        $email_ids = $this->input->post('email_ids');
        $fromdate = $this->input->post('fromdate');
        $todate = $this->input->post('todate');
        $plant_id = $this->input->post('plant_id');
        $pm_done_status = $this->input->post('pm_done_status');
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        if (!$email_ids) {
            $this->session->set_flashdata('error', 'error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "user_id" => $this->user_id, "user_role" => $this->user_role, "plant_id" => $plant_id, "pm_done_status" => $pm_done_status, "is_mail" => 1);
        //$records = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        $records = $this->FormViaFormReportModel->pmScheduleReportListNew($arg); //@kiran@21092023
        $infra_label = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));

        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);
        $table_columns = array("FORM NAME", strtoupper($infra_label->plant), strtoupper($infra_label->area) . " ID", strtoupper($infra_label->area), strtoupper($infra_label->resource) . " ID", strtoupper($infra_label->resource), strtoupper($infra_label->subresource) . " ID", strtoupper($infra_label->subresource), "FREQUENCY", "PLAN FROM", "PLAN TO", "USERS", "PM DONE-DATE", "PM DONE-BY", "APPROVERS", "APPROVAL STATUS");
        $column = 0;
        foreach ($table_columns as $field) {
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
            $object->getActiveSheet()->getStyle('A1:' . $highestColumn . "1")->getFont()->setBold(true);
            $excel_row++;
        }

        //email code
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        ob_start();
        $object_writer->save('php://output');
        $excelOutput = ob_get_contents();
        ob_end_clean();
        $attach = $excelOutput;

        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_name")[0] ?? "";
        $subject = "PM Schedule Report - " . $module_data->module_name;

        foreach ($email_ids as $email) {
            $user_data = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"), "firstname,lastname,email,user_id,company_id")[0] ?? "";
            $message = "<p>Dear " . $user_data->firstname . " " . $user_data->lastname . ",</p>";
            $message .= "<p>Please find attachment for pm schedule report.</p>";
            $res = $this->EmailModel->sendEmail($user_data->email, null, $subject, $message, null, $attach, "excel_report");

            if ($res):
                $arg_lg = array("company_id" => $user_data->company_id, "module_id" => $this->module_id, "email_id" => $user_data->email, "type" => "fvf_pmschedule_report", "success_flag" => 1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
        }

        redirect($_SERVER['HTTP_REFERER']);
        $this->session->set_flashdata('success', 'Mail sent successfully.');
    }

    public function pmScheduleReportFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $plant_id = $this->input->get("plant_id");
        $area_id = $this->input->get("area_id");
        $resource_id = $this->input->get("resource_id");
        $subresource_id = $this->input->get("subresource_id");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "area_id" => $area_id, "plant_id" => $plant_id, "resource_id" => $resource_id, "subresource_id" => $subresource_id);
        $this->data['list'] = $this->FormViaFormReportModel->pmScheduleReportList($arg);
        $this->load->view('form_via_form/report/pm_schedule/pm_schedule_filter', $this->data);
    }
    /* end */

    /* audit date change*/
    public function auditDateChangeStore()
    {

        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $audit_date = $this->input->post("audit_date");
        // get  proxy date #vipin14Apr2023
        $proxy_date = $this->input->post("proxy_date");

        if (!$fvf_main_audit_id || !$audit_date) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $audit_date = date('Y-m-d', strtotime($audit_date));
        $proxy_date = date('Y-m-d', strtotime($proxy_date));
        //update proxy date #vipin14Apr2023
        $this->db->query("UPDATE form_via_form_main_audits SET created_at = CONCAT('" . $audit_date . " ', TIME(created_at)) , updated_at = CONCAT('" . $audit_date . " ', TIME(updated_at)) , proxy_date = CONCAT('" . $proxy_date . " ', TIME(proxy_date)) WHERE fvf_main_audit_id = " . $fvf_main_audit_id . "");

        $this->db->query("UPDATE form_via_form_main_audit_answers SET created_at = CONCAT('" . $audit_date . " ', TIME(created_at)) , updated_at = CONCAT('" . $audit_date . " ', TIME(updated_at)) WHERE fvf_main_audit_id = " . $fvf_main_audit_id . "");

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id, 'application/controllers/admin/form_via_form/FormViaFormReportController.php > auditDateChangeStore');
        //end@mitesh@16122025#ProcessQueueForFvfCombined

        $this->session->set_flashdata('success', 'Audit date changed for audit_id.' . $fvf_main_audit_id);
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    /* Checksheet Audit Report New*/
    public function checksheetAuditListNew($fvf_main_form_id)
    {
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        // $data['fromdate'] = date("m/d/Y", strtotime("-30 day"));
        $data['fromdate'] = date("m/d/Y", strtotime("-1 year"));
        $data['todate'] = date("m/d/Y");
        $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_list_new', $data);
    }
    public function checksheetAuditListNewFilter()
    {

        $postData = $this->input->post();

        $fromdate = date("Y-m-d", strtotime($postData['fromdate']));
        $todate = date("Y-m-d", strtotime($postData['todate']));
        $fvf_main_form_id = $postData['fvf_main_form_id'];

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_name,fvf_main_form_id")[0] ?? "";

        if (!$formdata) {
            echo json_encode(array());
        }

        $arg_total = array("fromdate" => $fromdate, "todate" => $todate, "fvf_main_form_id" => $fvf_main_form_id, "is_total" => 1);
        $totalRecords = $this->FormViaFormReportModel->getReportChecksheetAuditList($arg_total);

        $arg = array("fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "fvf_main_form_id" => $fvf_main_form_id, "formdata" => $formdata);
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
    public function processStockReport()
    {
        $array_arg = array("module_id" => $this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['form_id'] = 2237;
        $arg = array("form_id" => $this->data['form_id'], "user_id" => $this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->getProcessStockReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/process_stock_report', $this->data);
    }
    /* end */

    /* Process Report */
    public function processReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"material_process_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "user_id" => $this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->processReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/process_report', $this->data);
    }
    public function processReportFilter()
    {
        $filterYear = $this->input->get('filterYear');
        $filterMonth = $this->input->get('filterMonth');
        $arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "user_id" => $this->user_id, "year" => $filterYear, "month" => $filterMonth);
        $records = $this->FormViaFormReportModel->processReport($arg);
        print_r(json_encode($records));
    }
    public function materialReworkReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"material_rework_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "user_id" => $this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->materialReworkReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/material_rework_report', $this->data);
    }
    public function materialReworkReportFilter()
    {
        $filterYear = $this->input->get('filterYear');
        $filterMonth = $this->input->get('filterMonth');
        $arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "user_id" => $this->user_id, "year" => $filterYear, "month" => $filterMonth);
        $records = $this->FormViaFormReportModel->materialReworkReport($arg);
        print_r(json_encode($records));
    }
    public function materialReworkTotalReport()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"material_rework_total_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $arg = array("module_id" => $this->module_id, "company_id" => $this->company_id, "user_id" => $this->user_id);
        $this->data['records'] = $this->FormViaFormReportModel->materialReworkTotalReport($arg);
        $this->load->view('form_via_form/report/process_stock_report/material_rework_total_report', $this->data);
    }
    /* end */

    /* Energy consumption report */
    public function energyConsumption()
    {
        // @Nilesh@06032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"energy_consumption_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $array_arg = array("module_id" => $this->module_id);
        $this->data['forms'] = $this->FormViaFormReportModel->getAuditedForms($array_arg);
        $this->data['fvf_main_form_id'] = $this->data['forms'][0]->fvf_main_form_id ?? 0;
        $this->load->view('form_via_form/report/energy_consumption/energy_consumption', $this->data);
    }
    public function energyConsumptionFilter()
    {

        $postData = $this->input->post();

        $form_id = $postData['form_id'];
        $filter_date = $postData['filter_date'];
        if (empty($filter_date)) {
            $filter_date = date('Y-m-d');
        }
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $arg_total = array("module_id" => $this->module_id, "user_id" => $this->user_id, "user_role" => $this->user_role, "is_total" => 1, "form_id" => $form_id, "filter_date" => $filter_date);
        $totalRecords = $this->FormViaFormReportModel->energyConsumptionReport($arg_total);

        $arg = array("module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "user_id" => $this->user_id, "user_role" => $this->user_role, "form_id" => $form_id, "filter_date" => $filter_date);
        $records = $this->FormViaFormReportModel->energyConsumptionReport($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        // $arg['filter_date'] = $filter_date;

        $totalRecordsWithFilter = $this->FormViaFormReportModel->energyConsumptionReport($arg);
        $fromdate = '';
        $todate = '';
        if ($filter_date == date('Y-m-d')) {
            $fromdate = 'Today';
        }
        if ($records['yesterday_date'] == date('Y-m-d', strtotime("-1 days"))) {
            $todate = 'Yesterday';
        }
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records['consumption'],
            "fromdate" => $fromdate . ' Reading : ' . date('d-M-Y', strtotime($filter_date)),
            "todate" => $todate . ' Reading : ' . date('d-M-Y', strtotime($records['yesterday_date']))
        );
        echo json_encode($response);
    }

    public function combineChecksheetAuditList()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"combine_checksheet_audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $data['fromdate'] = date("m/d/Y", strtotime("-30 day"));
        $data['todate'] = date("m/d/Y");
        $this->load->view('form_via_form/report/checksheetreport/combine_checksheet_audit_list', $data);
    }
    public function combineChecksheetAuditListFilter()
    {

        $postData = $this->input->post();

        $fromdate = date("Y-m-d", strtotime($postData['fromdate']));
        $todate = date("Y-m-d", strtotime($postData['todate']));
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $formlist = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        $fvf_main_form_id = implode(',', array_column($formlist, 'fvf_main_form_id'));
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_name,fvf_main_form_id")[0] ?? "";

        if (!$formdata) {
            echo json_encode(array());
        }

        $arg_total = array("fromdate" => $fromdate, "todate" => $todate, "fvf_main_form_id" => $fvf_main_form_id, "is_total" => 1);
        $totalRecords = $this->FormViaFormReportModel->getReportCombineChecksheetAuditList($arg_total);

        $arg = array("fromdate" => $fromdate, "todate" => $todate, "searchValue" => $searchValue, "is_limit" => 1, "rowperpage" => $rowperpage, "start" => $start, "fvf_main_form_id" => $fvf_main_form_id, "formdata" => $formdata, "module_id" => $this->module_id);
        $records = $this->FormViaFormReportModel->getReportCombineChecksheetAuditList($arg);

        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->FormViaFormReportModel->getReportCombineChecksheetAuditList($arg);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    /* end */

    //@kiran@19072023 - Download answer-images as zip-file audit-id wise
    public function checksheetCombinedImgZipDownload()
    {

        $audit_id = $this->input->get('audit_id');
        if (!$audit_id)
            redirect($_SERVER['HTTP_REFERER']);

        $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $audit_id), "fvf_main_audit_id,form_unique_number,created_at")[0] ?? "";
        if (!$auditData)
            redirect($_SERVER['HTTP_REFERER']);

        $filesQ = $this->db->query("SELECT GROUP_CONCAT(CASE WHEN `fvf_main_field_type` = 'MultipleImage' THEN `answer` ELSE `answer_image` END) as images FROM `form_via_form_main_audit_answers` WHERE (`answer_image` != '' OR (`fvf_main_field_type` = 'MultipleImage' AND answer !='')) AND fvf_main_audit_id = " . $audit_id . "");
        if (!$filesQ->num_rows() > 0) {
            $this->session->set_flashdata('error', 'No images found for this audit.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $filesToDownload = $filesQ->row()->images;
        if (!$filesToDownload) {
            $this->session->set_flashdata('error', 'No images found for this audit.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $filesToDownload = is_string($filesToDownload) ? array_filter(explode(',', $filesToDownload)) : [];

        $uploadsFolder = ANSWER_IMAGE_PATH . date('Y/m/', strtotime($auditData->created_at));

        $fileName = $auditData->form_unique_number ? $auditData->form_unique_number : $audit_id;
        $zipTmpDir = "uploads/form_via_form/tmp_zip/";
        if (!is_dir($zipTmpDir))
            mkdir($zipTmpDir, 0777, true);
        $zipName = $fileName . '.zip';
        $zipPath = $zipTmpDir . $zipName;

        ob_clean(); //Resolved zip-corrupt issue-@kiran@2107223
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($filesToDownload as $file) {
                $filePath = $uploadsFolder . $file;
                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $file);
                }
            }
            if ($zip && $zip->numFiles > 0) {
                $zip->close();

                // Set the appropriate headers for the download
                //@kiran@22072025 - Download zip file issue resolved
                header('Content-Type: application/zip');
                header('Content-Disposition: attachment; filename="' . $zipName . '"');
                header('Content-Length: ' . filesize($zipPath));
                header('Pragma: public');
                header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
                header('Expires: 0');
                header('Content-Transfer-Encoding: binary');

                // Clear output buffer to avoid corrupting the zip file
                if (ob_get_length()) {
                    ob_end_clean();
                }

                readfile($zipPath);
                // Clean up the zip file after download
                @chmod($zipPath, 0777);
                @unlink($zipPath);
                exit;
            } else {
                $zip->close();
                $this->session->set_flashdata('error', 'There are no images to download for this audit.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->session->set_flashdata('error', 'Unable to create zip file. Please try again later (Extension Not found).');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function getSecondaryFormQuestion()
    {
        $secondaryFormId['form_id'] = $this->input->get('secondaryFormId');
        $all_question = $this->FormViaFormReportModel->getMainformQueData($secondaryFormId);
        echo json_encode($all_question);
    }


    public function checksheetAuditPDFreportNew($fvf_main_audit_id)
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', 1);

        require_once 'vendor/autoload.php';
        $mpdf = new \Mpdf\Mpdf([
            'tempDir' => sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'mpdf',
            'default_font' => 'Noto Sans Devanagari',
            'format' => 'A4-P'
        ]);

        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['main_formdata'] = $this->FormViaFormReportModel->getMainFormDataReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        // echo "<pre>";print_r($data['main_formdata']);exit();
        // vipin#02May2023
        $data['company_id'] = $this->company_id;
        // $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_pdfreport_new', $data);
        $html = $this->load->view('form_via_form/report/checksheetreport/checksheet_audit_pdfreport_new', $data, TRUE);
        $html = preg_replace('/\s+/', ' ', $html);

        ob_start();

        $mpdf->WriteHTML($html);
        ob_end_clean();
        $mpdf->Output($data['main_audit']->fvf_main_form_name . ".pdf", 'D');
    }
    // @Nilesh @12/03/2024 
    // approve or reject audit status update
    public function auditStatusUpdate()
    {
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $approve_status = $this->input->post("status");

        $post_data = array("user_id" => $this->user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "approve_status" => $approve_status, "approver_remark" => "");

        $url = site_url() . "api/v2/formviaform/mainform/approval/submit";

        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, true);
        // echo "<pre>";print_r($api_response->message);exit();
        echo json_encode($api_response);
    }

    //@kiran@28082024#labauditreport - Feature - Supplier Audit report to be mde for Lab Audit
    public function reportLabAuditList()
    {
        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"lab_audit_report");
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $report_type = $this->input->get("type");
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        $data['report_type'] = $report_type;
        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));
        $this->load->view('form_via_form/report/labaudit_report/labaudit_report_list', $data);
    }
    public function reportLabAuditFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $report_type = $this->input->get("report_type");
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $data['report_type'] = $report_type;
        $data['audit_list'] = $this->FormViaFormReportModel->getReportChecksheetAuditList(array("company_id" => $this->company_id, "module_id" => $this->module_id, "fromdate" => $fromdate, "todate" => $todate));
        $this->load->view('form_via_form/report/labaudit_report/labaudit_report_list_filter', $data);
    }
    public function remarkViewLabAudit()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id" => $fvf_main_audit_id));
        $array_arg = array("area_id" => $data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_main_form_id'] = $data['main_audit']->fvf_main_form_id; //@maulik@20092024 - ##sendObservationsBOTLabAuditReport
        $this->load->view('form_via_form/report/labaudit_report/labaudit_remark_view', $data);
    }
    //end@kiran@28082024#labauditreport

    // @maulik@20092024 - ##sendObservationsBOT
    public function callBotToSendObservation()
    {
        $this->load->model("v3/BotModel");
        $fvf_main_audit_id = $this->input->post("audit_id");
        $fvf_main_form_id = $this->input->post("form_id");

        $btnlocationID = 13;
        $findBot = $this->Sitefunction->fetchData("modules_url", ["module_id" => $this->module_id, "button_url_type" => '3', "is_button_location" => $btnlocationID])[0] ?? false;
        if ($findBot):
            $argb = array("form_id" => $fvf_main_form_id, "audit_id" => $fvf_main_audit_id, "id" => $findBot->modules_url_id);
            $this->BotModel->dynamicButtonBotApi($argb);
        else:
            $this->remarkViewStatus(); //call old api function if not bot found
            $this->sendSapData(); // call old api function if not bot found
        endif;
    }
    // @end@maulik

    // @maulik@20092024 - ##sendObservationsBOTLabAuditReport
    public function callBotToSendObservationLabAudit()
    {
        $this->load->model("v3/BotModel");
        $fvf_main_audit_id = $this->input->post("audit_id");
        $fvf_main_form_id = $this->input->post("form_id");
        $btnlocationID = 13;
        $findBot = $this->Sitefunction->fetchData("modules_url", ["module_id" => $this->module_id, "button_url_type" => '3', "is_button_location" => $btnlocationID])[0] ?? false;
        if ($findBot):
            $argb = array("form_id" => $fvf_main_form_id, "audit_id" => $fvf_main_audit_id, "id" => $findBot->modules_url_id);
            $this->BotModel->dynamicButtonBotApi($argb);
        else:
            $this->remarkViewStatus(); //call old api function if not bot found
            $this->sendSapData(); // call old api function if not bot found
        endif;
    }

    // @maulik@23-09-2024 - ##sendObservationsBOT call old api code if not bot found
    public function sendSapData()
    {
        // fvf main audit id get parameter.
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        if (!$fvf_main_audit_id) {
            echo json_encode(array("status" => 0, "message" => "fvf_main_audit_id requried!"));
            return false;
        }
        // call audit data api 
        // $login_url = "https://dfos.azurewebsites.net/hero-gurgaon/getAPI.php?aid=" . $fvf_main_audit_id;
        $login_url = "https://" . HERO_URL . "/hero-gurgaon/getAPI.php?aid=" . $fvf_main_audit_id;
        $audit_data = $this->callCurlApi($login_url, "");

        // check audit data not null
        if (!$audit_data) {
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => 'Audit Data Not found!',
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log", $log_array);
            echo json_encode(array("status" => 0, "message" => "Audit Data Not found!"));
            return false;
        }

        try {
            // production url 
            $url = "https://webdip.heromotocorp.biz/sap/bc/zpp_sqa_audit?sap-client=300";
            // $url = "https://webdiq.heromotocorp.biz/sap/bc/zpp_sqa_audit?sap-client=300";

            // json convert
            $json_data = json_encode($audit_data);

            // Your credentials
            $username = "P014810";
            $password = "madhu@1234";

            // Initialize cURL session
            $ch = curl_init($url);

            // Set cURL options for Basic Authentication and POST request
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Authorization: Basic UDAxNDgxMDptYWRodUAxMjM0',
                'Content-Type: application/json',
            ));

            // Execute the cURL session
            $response = curl_exec($ch);

            // Check for errors
            if (curl_errno($ch)) {
                $log_array = array(
                    "fvf_main_audit_id" => $fvf_main_audit_id,
                    "status_message" => curl_error($ch),
                    "created_at" => CURRENT_DATETIME
                );
                $this->SitefunctionIot->insertData("form_via_form_sap_data_log", $log_array);
                echo json_encode(array("status" => 0, "message" => curl_error($ch)));
                exit();
            }
            // Close cURL session
            curl_close($ch);
            $jsonString = preg_replace('/([{,])(\s*)([A-Za-z0-9_\-]+?)\s*:/', '$1"$3":', $response);
            // send success response 

            $res_arr = json_decode($jsonString, true);

            // echo '<pre>';print_r($res_arr[0]);exit;
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => $res_arr[0]['msg'] ?? '',
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log", $log_array);
            echo json_encode(array("status" => 1, "message" => 'NCs send to SAP successfully', 'data' => $jsonString));
            exit();
        } catch (Exception $e) {
            // send error response
            $log_array = array(
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "status_message" => $e->getMessage(),
                "created_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->insertData("form_via_form_sap_data_log", $log_array);
            echo json_encode(array("status" => 0, "message" => $e->getMessage()));
        }
    }

    // @maulik@10102024 - ##sendObservationsBOTLabAuditReport and ##sendObservationsBOTSupplierAuditReport
    public function checkAllRemarksStatus()
    {
        // Get all the remarks with their status
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");
        $results = $this->getRemarksStatus($fvf_main_audit_id);

        // Check if all remarks are 1 (is_remark_checked = 1)
        $allChecked = true;
        foreach ($results as $result) {
            if ($result['is_remark_checked'] != 1) {
                $allChecked = false;
                break;
            }
        }

        echo json_encode(['allChecked' => $allChecked]);
    }

    public function getRemarksStatus($audit_id)
    {
        $this->db->select('is_remark_checked');
        $this->db->from('form_via_form_main_audit_answers');
        $this->db->where('fvf_main_audit_id', $audit_id);
        $query = $this->db->get();
        return $query->result_array();
    }

    #@mitesh@15102025#BotRetrigger
    public function getBot($auditId, $formId)
    {
        $auditId = $auditId;
        $formId = $formId;

        $allFormIds = $this->db->select('GROUP_CONCAT(fvf_main_form_id) as form_ids')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $formId)
            ->or_where('linked_main_form', $formId)
            ->get()
            ->row()->form_ids;

        $formIdArray = array_map('intval', explode(',', $allFormIds));

        $latestAirflowSubQuery = "
            SELECT
                MAX(al.id) AS last_log_id,
                CAST(JSON_UNQUOTE(JSON_EXTRACT(al.bot_data,'$.conf.audit_id')) AS UNSIGNED) AS audit_id
            FROM airflow_logs al
            GROUP BY audit_id
        ";

        $auditedForms = $this->db
            ->select('
                a.fvf_main_audit_id,
                a.created_at as audit_created_at,
                CONCAT(u.firstname, " ", u.lastname) as audited_by,
                f.fvf_main_form_id,
                f.fvf_main_form_name,
                f.is_secondary,
                b.id as bot_id,
                b.bot_name,
                al.response_status as bot_status,
                al.created_at as last_bot_triggered_time
            ')
            ->from('form_via_form_main_audits a')
            ->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id')
            ->join('bot_configurations b', 'b.form_id = f.fvf_main_form_id')
            ->join('users u', 'a.user_id = u.user_id')

            // 🔥 join latest airflow log per audit
            ->join(
                "($latestAirflowSubQuery) last_al",
                'last_al.audit_id = a.fvf_main_audit_id',
                'INNER',
                false
            )
            ->join(
                'airflow_logs al',
                'al.id = last_al.last_log_id',
                'INNER'
            )

            ->where_in('f.fvf_main_form_id', $formIdArray)
            ->where('a.fvf_main_audit_id', $auditId)
            ->or_where('a.linked_mainaudit_id', $auditId)
            ->order_by('a.fvf_main_audit_id', 'DESC')
            ->get()
            ->result();

        $data['auditedForms'] = $auditedForms;

        $this->load->view('form_via_form/report/bot_popup', $data);
    }

    #@mitesh@15102025#BotRetrigger
    public function botRetrigger($auditId, $formId, $botId)
    {
        if ($botId && $auditId && $formId) {
            $this->load->model("v3/BotModel");

            $formData = $this->db->query("SELECT * FROM form_via_form_main_audits f WHERE f.fvf_main_audit_id=$auditId")->row();
            if ($formData) {
                $nc_id = $formData->nc_id ?? null;

                if ($formData->linked_mainaudit_id && !$formData->nc_id) {
                    $this->db->select('nc_id')
                        ->from('form_via_form_main_audits')
                        ->where('(nc_id IS NOT NULL OR nc_id != 0)', null, false)
                        ->where('fvf_main_audit_id', $formData->linked_mainaudit_id)
                        ->where('deleted_at', '0000-00-00 00:00:00');
                    $ncData = $this->db->get()->row();
                    $nc_id = ($ncData && $ncData->nc_id) ? $ncData->nc_id : $data->nc_id;
                }

                $argb = array(
                    "form_id" => $formData->fvf_main_form_id,
                    "audit_id" => $formData->fvf_main_audit_id,
                    "audit_date" => $formData->created_at,
                    "nc_id" => $nc_id,
                    "next_form_json" => '',
                    "url" => site_url()
                );
                $botResponse = $this->BotModel->auditSubmitBotApi($argb);

                if ($botResponse) {
                    $this->session->set_flashdata('success', 'BOT Re-triggered successfully.');
                } else {
                    $this->session->set_flashdata('success', 'BOT Re-trigger failed.');
                }
            } else {
                $this->session->set_flashdata('error', 'Audit data not found.');
            }
        } else {
            $this->session->set_flashdata('error', 'Invalid parameters.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
    // end

    // @kiran@31122025 - FR - Option to set dynamic information on audit QR code.
    public function getAuditQRcodeModal()
    {
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_audit_id" => $fvf_main_audit_id), "fvf_main_audit_id,form_unique_number,created_at,updated_at,fvf_main_form_id")[0] ?? "";
        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $auditData->fvf_main_form_id), "fvf_main_form_name,show_auditqr_dynamicdata")[0] ?? "";

        // Audit QR code path
        $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodeaudit_" . $fvf_main_audit_id . ".png";
        $data['audit_qrcode'] = file_exists($auditqrpath) ? site_url() . $auditqrpath : '';
        $data['audit_created_at'] = $auditData->created_at;
        $data['show_auditqr_dynamicdata'] = $formData->show_auditqr_dynamicdata;

        $this->load->view('form_via_form/report/audit_qr_code_modal', $data);
    }
    // end@kiran

    //@mitesh@13052026#ChangeUserButtonForWorkspaceOnly
    public function getFormsForChangeUser($auditId)
    {
        if(!canShowWorkspaceReassignUsersAction($this->module_id)) {
            unauthorized_access();
        }
        $forms = $this->db->query("SELECT a.fvf_main_audit_id,a.user_id,a.module_id,a.fvf_main_form_id,a.linked_mainaudit_id, CONCAT(u.firstname, ' ', u.lastname) as audited_by,f.fvf_main_form_name,f.assigned_users FROM form_via_form_main_audits a 
JOIN users u ON a.user_id = u.user_id 
JOIN form_via_form_main_forms f ON f.fvf_main_form_id = a.fvf_main_form_id
WHERE (a.fvf_main_audit_id=$auditId OR a.linked_mainaudit_id=$auditId) AND a.deleted_at = '0000-00-00 00:00:00'")->result();
        $data['forms'] = $forms;

        $userIdsArray = [];
        foreach ($forms as $val) {
            if (!empty($val->assigned_users)) {
                $userIdsArray = array_merge($userIdsArray, explode(',', $val->assigned_users));
            }
        }
        $userIdsArray = array_unique(array_filter(array_map('trim', $userIdsArray)));

        $users = [];
        if (!empty($userIdsArray)) {
            $userIdsStr = implode(',', $userIdsArray);
            $users = $this->db->query("SELECT user_id, firstname, lastname FROM users WHERE user_id IN ($userIdsStr) AND deleted_at = '0000-00-00 00:00:00'")->result();
        }
        $data['users_lookup'] = array_map(function ($user) {
            return [
                'id' => (int) $user->user_id,
                'name' => trim($user->firstname . ' ' . $user->lastname),
            ];
        }, $users);

        $this->load->view('form_via_form/report/change_user_form', $data);
    }

    //@mitesh@13052026#ChangeUserButtonForWorkspaceOnly
    public function assignUser()
    {
        if(!canShowWorkspaceReassignUsersAction($this->module_id)) {
            unauthorized_access();
        }
        $selected_user = $this->input->post('selected_user');
        $selected_audit_id = $this->input->post('audit_id');

        if (!empty($selected_user) && !empty($selected_audit_id)) {
            // Fetch forms associated with the selected audits
            $this->db->select('a.fvf_main_audit_id, a.fvf_main_form_id, a.user_id, a.linked_mainaudit_id, f.fvf_main_form_name, f.assigned_users');
            $this->db->from('form_via_form_main_audits a');
            $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
            $this->db->where_in('a.fvf_main_audit_id', $selected_audit_id);
            $this->db->where('a.deleted_at', '0000-00-00 00:00:00');

            $audits_forms = $this->db->get()->result();

            $error_forms = [];
            foreach ($audits_forms as $row) {
                $assigned_users = $row->assigned_users ? explode(',', $row->assigned_users) : [];
                if (!in_array($selected_user, $assigned_users)) {
                    $error_forms[] = $row->fvf_main_form_name;
                }
            }

            $user_data = $this->db->select('firstname, lastname')->from('users')->where('user_id', $selected_user)->get()->row();
            $user_name = $user_data ? $user_data->firstname . ' ' . $user_data->lastname : 'Selected user';

            if (!empty($error_forms)) {
                $error_forms = array_unique($error_forms);
                
                $this->session->set_flashdata('error', $user_name . ' is not assigned to the form: ' . implode(', ', $error_forms));
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            foreach ($audits_forms as $row) {
                $audit_id = $row->fvf_main_audit_id;
                $main_form_id = $row->fvf_main_form_id;
                $previous_user = (string) $row->user_id; //@mitesh@12082026#ReassignIfblockUsers - current AUDITED BY before reassignment
                //@mitesh@12082026#ReassignIfblockUsers - secondary forms store ifblock against linked main audit_id
                $ifblock_audit_id = (!empty($row->linked_mainaudit_id) && (int) $row->linked_mainaudit_id > 0)
                    ? (int) $row->linked_mainaudit_id
                    : (int) $audit_id;

                // Update form_via_form_main_audits
                $this->db->where('fvf_main_audit_id', $audit_id);
                $this->db->update('form_via_form_main_audits', ['user_id' => $selected_user]);

                // Update form_via_form_main_audit_answers
                $this->db->where('fvf_main_audit_id', $audit_id);
                $this->db->update('form_via_form_main_audit_answers', ['user_id' => $selected_user]);

                // Update form_via_form_main_opt_quest_audits
                $answers = $this->db->select('fvf_main_ans_id')->where('fvf_main_audit_id', $audit_id)->get('form_via_form_main_audit_answers')->result_array();
                if (!empty($answers)) {
                    $ans_ids = array_column($answers, 'fvf_main_ans_id');
                    if (!empty($ans_ids)) {
                        $this->db->where_in('fvf_main_ans_id', $ans_ids);
                        $this->db->update('form_via_form_main_opt_quest_audits', ['user_id' => $selected_user]);
                    }
                }

                // Update fvf_combined
                $this->db->where('audit_id', $audit_id);
                $this->db->update('fvf_combined', ['user_id' => $selected_user,'user_name' => $user_name]);

                // Update form_via_form_ifblock_status (ifblock_users)
                //@mitesh@12082026#ReassignIfblockUsers - use main audit_id + this form_id; replace previous audited user only
                $ifblock_statuses = $this->db->where('audit_id', $ifblock_audit_id)
                                             ->where('form_id', $main_form_id)
                                             ->where('ifblock_users IS NOT NULL', null, false)
                                             ->get('form_via_form_ifblock_status')->result();
                foreach ($ifblock_statuses as $status) {
                    $users = explode(',', (string) $status->ifblock_users);
                    $users = array_map(function ($u) {
                        return (string) trim($u);
                    }, $users);
                    $users = array_values(array_filter($users, function ($u) {
                        return $u !== '';
                    }));

                    if ($previous_user === '' || !in_array($previous_user, $users, true)) {
                        continue;
                    }

                    $users = array_map(function ($u) use ($previous_user, $selected_user) {
                        return ($u === $previous_user) ? (string) $selected_user : $u;
                    }, $users);

                    $this->db->where('id', $status->id)->update('form_via_form_ifblock_status', [
                        'ifblock_users' => implode(',', array_unique(array_filter($users)))
                    ]);
                }

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($audit_id,'application/controllers/admin/form_via_form/FormViaFormReportController.php > assignUser');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }

            $this->session->set_flashdata('success', 'User changed successfully.');
        } else {
            $this->session->set_flashdata('error', 'Please select a user and at least one record.');
        }

        redirect($_SERVER['HTTP_REFERER']);
    }
}
