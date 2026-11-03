<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class DashboardFormViaFormController extends CI_Controller
{

    public function __construct()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');

        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('CompanyModel');
        $this->load->model('AuditDashModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('FormViaFormReportModel');
        $this->load->model('FormViaFormDashboardModel');
        $this->load->model('FormViaFormEsgMonitoringReportModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        // echo $this->Authorization;exit();
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    private function dashboardAuthToken()
    {
        $token = $this->AuditDashModel->getUserAuthToken($this->user_id);
        if (is_string($token) && trim($token) !== '') {
            return trim($token);
        }

        $userRow = $this->Sitefunction->fetchDataSingleRow(
            'users',
            array('user_id' => $this->user_id, 'deleted_at' => '0000-00-00 00:00:00'),
            'user_id,email,Authorization'
        );
        if (!$userRow) {
            return '';
        }
        if (!empty($userRow->Authorization)) {
            return trim((string) $userRow->Authorization);
        }

        return trim((string) $this->User->saveGenerateJwtToken(array(
            'user_id' => $userRow->user_id,
            'email' => $userRow->email,
            'timestamp' => now()
        )));
    }

    public function dashboardFormviaform()
    {
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $year = $this->input->get("year");
        $month = $this->input->get("month");
        $daterange = $this->input->get("daterange");
        $view_type = $this->input->get("view_type");
        $module_data = $this->Sitefunction->fetchData("modules_url", array("module_id" => $this->module_id, "is_button_location" => null, "url_status!=" => 1));
        $active_module = $this->Sitefunction->getIdWiseData("modules", "module_id", $this->module_id);

        //@kiran@05122024#brokenaccesscontrol
        $this->UrlAccessModel->canAccessDashboardPage($active_module);
        
        $data['module_data'] = $module_data;
        $data['module_id'] = $this->module_id;
        $data['mainFormList'] = $this->Sitefunction->getIdWiseDataAllData("form_via_form_main_forms", "module_id", $this->module_id);
        if (!empty($active_module) && $active_module->module_dashboard_status == '0') {

            $data['labelList'] = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id" => $this->module_id));

            $data['labelListGraph'] = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id" => $this->module_id), 'Graph');
            $data['labelListTabular'] = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id" => $this->module_id), 'Tabular');
            $data['labelListmeter'] = $this->FormViaFormDashboardModel->dashboardLableList(array("module_id" => $this->module_id), 'Graph', 'meter');
            $url  = site_url() . "api/v2/formviaform/mainform/audit/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
            $audit_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $data['total_submision'] = !empty($audit_list) ? count($audit_list) : 0;
            $url_list  = site_url() . "api/v2/formviaform/dashboard/count/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&start_date=" . $start_date . "&end_date=" . $end_date . "&month=" . $month . "&year=" . $year;
            $data['data_list'] = $this->Sitefunction->callAPI("GET", $url_list, "", $this->Authorization);
            // echo "<pre>";print_r($data['data_list']->mainFormKPI);exit();
            $url_graph = site_url() . "api/v2/formviaform/dashboard/graph/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&start_date=" . $start_date . "&end_date=" . $end_date . "&month=" . $month . "&year=" . $year;
            $data['graph_data'] = $this->Sitefunction->callAPI("GET", $url_graph, "", $this->Authorization);

            // echo "<pre>";print_r($data['graph_data']);exit();
            $data['tagList'] = $this->FormViaFormDashboardModel->globalTagList(array("module_id" => $this->module_id));
            $data['tagListSubForm'] = $this->FormViaFormDashboardModel->subFormglobalTagList(array("module_id" => $this->module_id));

            // tabular list api
            $url_tabular  = site_url() . "api/v2/formviaform/dashboard/tabular/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&start_date=" . $start_date . "&end_date=" . $end_date . "&month=" . $month . "&year=" . $year;
            $data['tabular_list'] = $this->Sitefunction->callAPI("GET", $url_tabular, "", $this->Authorization);

            $hiraChecksheet = $this->FormViaFormDashboardModel->getHiraChecksheet($this->module_id);
            if (!empty($hiraChecksheet) && $hiraChecksheet != false && $active_module->hira_module_status == '1') {
                if (!empty($start_date) && !empty($end_date)) {
                    $fromdate = date("Y-m-d", strtotime($start_date));
                    $todate = date("Y-m-d", strtotime($end_date));
                } else if (!empty($month) && !empty($year)) {
                    $startmonth = $year . '-' . $month . "-01";
                    $fromdate = date("Y-m-d", strtotime($startmonth));
                    $todate = date("Y-m-t", strtotime($startmonth));
                } else {
                    $current_date = date('Y-m-d');
                    $fromdate = date("Y-m-01", strtotime($current_date));
                    $todate = date("Y-m-t", strtotime($current_date));
                }
                $insignificant_risk = 0;
                $intolerable_risk = 0;
                $tolerable_risk = 0;
                $significant_risk = 0;
                $array_arg = array("fvf_main_form_id" => $hiraChecksheet->fvf_main_form_id, "start_date" => $fromdate, "end_date" => $todate);
                // echo "<pre>";print_r($array_arg);exit();

                $formaudits = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
                $formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
                $dataArray = array();
                $tempArray = array();

                foreach ($formaudits as $key => $value) {
                    $rpn_array = array();
                    foreach ($formquestions as $keyQ => $value_q) {
                        $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id);
                        $multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
                        foreach ($multiAnswers as $keyAns => $answer_data) {
                            if ($value_q->is_rpn_question && $answer_data->answer) {
                                $rpn_array[] = $answer_data->answer;
                            }
                        }
                    }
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
                    } else if ($rpn_value >= 12 || (isset($concern_array) && is_array($concern_array) && in_array("yes", $concern_array))) {
                        $risk_type = "Significant Risk";
                    }
                    if ($risk_type == 'Insignificant Risk') {
                        $insignificant_risk = $insignificant_risk + 1;
                    }
                    if ($risk_type == 'Intolerable Risk') {
                        $intolerable_risk = $intolerable_risk + 1;
                    }
                    if ($risk_type == 'Tolerable Risk') {
                        $tolerable_risk = $tolerable_risk + 1;
                    }
                    if ($risk_type == 'Significant Risk') {
                        $significant_risk = $significant_risk + 1;
                    }
                }
                $kpiLabel1 = array("disp_label" => "Insignificant Risk", "disp_value" => $insignificant_risk);
                $dataArray[] = $kpiLabel1;
                $kpiLabel2 = array("disp_label" => "Intolerable Risk", "disp_value" => $intolerable_risk);
                $dataArray[] = $kpiLabel2;
                $kpiLabel3 = array("disp_label" => "Tolerable Risk", "disp_value" => $tolerable_risk);
                $dataArray[] = $kpiLabel3;
                $kpiLabel4 = array("disp_label" => "Significant Risk", "disp_value" => $significant_risk);
                $dataArray[] = $kpiLabel4;
                $data['hiraKpi'] = $dataArray;
            }
            if (!empty($hiraChecksheet) && $hiraChecksheet != false && $active_module->hira_graph_status == '1') {
                $hira_array = array();
                if (!empty($start_date) && !empty($end_date)) {
                    $fromdate = date("Y-m-d", strtotime($start_date));
                    $todate = date("Y-m-d", strtotime($end_date));
                } else if (!empty($month) && !empty($year)) {
                    $startmonth = $year . '-' . $month . "-01";
                    $fromdate = date("Y-m-d", strtotime($startmonth));
                    $todate = date("Y-m-t", strtotime($startmonth));
                } else {
                    $current_date = date('Y-m-d');
                    $fromdate = date("Y-m-01", strtotime($current_date));
                    $todate = date("Y-m-t", strtotime($current_date));
                }

                $areaList = $this->FormViaFormDashboardModel->getAreaListModuleWise($this->module_id);
                if (!empty($areaList)) {
                    foreach ($areaList as $akey => $areavalue) {
                        $insignificant_risk = 0;
                        $intolerable_risk = 0;
                        $tolerable_risk = 0;
                        $significant_risk = 0;
                        $array_arg = array("fvf_main_form_id" => $hiraChecksheet->fvf_main_form_id, "area_id" => $areavalue->department_id, "start_date" => $fromdate, "end_date" => $todate);
                        $formaudits = $this->FormViaFormReportModel->detailedReportFormAudits($array_arg);
                        $formquestions = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
                        $dataArray = array();
                        $tempArray = array();
                        foreach ($formaudits as $key => $value) {
                            $rpn_array = array();
                            foreach ($formquestions as $keyQ => $value_q) {
                                $array_answer = array("fvf_main_audit_id" => $value->fvf_main_audit_id, "question_id" => $value_q->fvf_main_field_id);
                                $multiAnswers = $this->FormViaFormReportModel->detailedReportFormAuditAnswersNew($array_answer);
                                foreach ($multiAnswers as $keyAns => $answer_data) {
                                    if ($value_q->is_rpn_question && $answer_data->answer) {
                                        $rpn_array[] = $answer_data->answer;
                                    }
                                }
                            }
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
                            } else if ($rpn_value >= 12 || (isset($concern_array) && is_array($concern_array) && in_array("yes", $concern_array))) {
                                $risk_type = "Significant Risk";
                            }
                            if ($risk_type == 'Insignificant Risk') {
                                $insignificant_risk = $insignificant_risk + 1;
                            }
                            if ($risk_type == 'Intolerable Risk') {
                                $intolerable_risk = $intolerable_risk + 1;
                            }
                            if ($risk_type == 'Tolerable Risk') {
                                $tolerable_risk = $tolerable_risk + 1;
                            }
                            if ($risk_type == 'Significant Risk') {
                                $significant_risk = $significant_risk + 1;
                            }
                        }
                        if (!empty($insignificant_risk) || !empty($intolerable_risk) || !empty($intolerable_risk) || !empty($significant_risk)) {
                            $hira_array[$akey]['category'] = $areavalue->department_name;
                            $hira_array[$akey]['insignificant_risk'] = $insignificant_risk;
                            $hira_array[$akey]['intolerable_risk'] = $intolerable_risk;
                            $hira_array[$akey]['tolerable_risk'] = $tolerable_risk;
                            $hira_array[$akey]['significant_risk'] = $significant_risk;
                        }
                    }
                }
                $data['hira_graph'] = true;
                $data['hira_graph_data'] = $hira_array;
            }
            if (!empty($start_date) && !empty($end_date)) {
                $fromdate = date("Y-m-d", strtotime($start_date));
                $todate = date("Y-m-d", strtotime($end_date));
            } else if (!empty($month) && !empty($year)) {
                $startmonth = $year . '-' . $month . "-01";
                $fromdate = date("Y-m-d", strtotime($startmonth));
                $todate = date("Y-m-t", strtotime($startmonth));
            } else {
                $current_date = date('Y-m-d');
                $fromdate = date("Y-m-01", strtotime($current_date));
                $todate = date("Y-m-t", strtotime($current_date));
            }
            $array_arg_new = array("module_id" => $this->module_id, "company_id" => $this->company_id, "fromdate" => $fromdate, "todate" => $todate);
            $data['area_list_new'] = $this->FormViaFormDashboardModel->getAreaListFromSchedule($array_arg_new);

            $data['module_id'] = $this->module_id;
            $data['daterange'] = !empty($daterange) ? $daterange : '';
            $data['start_date'] = !empty($start_date) ? $start_date : '';
            $data['end_date'] = !empty($end_date) ? $end_date : '';
            $data['month'] = !empty($month) ? $month : '';
            $data['year'] = !empty($year) ? $year : '';

            $type_ytd = "yoy";
            $data['filterYear'] = date('Y') . "-" . date('Y', strtotime('+1 year'));
            $tag_url  = site_url() . "api/v2/formviaform/dashboard/tag/graph?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&type=" . $type_ytd . "&year=" . $data['filterYear'];
            $data['tag_graph'] = $this->Sitefunction->callAPI("GET", $tag_url, "", $this->Authorization);
            $data['forms'] = $this->FormViaFormEsgMonitoringReportModel->mainForms(array("module_id" => $this->module_id, "user_role" => $this->user_role, "user_id" => $this->user_id));
            $data['main_formid'] = !empty($data['forms']) ? $data['forms'][0]->fvf_main_form_id : '';
            $data['selectedModule'] = $active_module;
            $data['dashboard_auth_token'] = $this->dashboardAuthToken();

            //@mitesh@19112024#DashboardViewFileOptimization
            if (isset($view_type) && $view_type == 'iframeview') {
                $this->load->view('form_via_form/dashboard/dashboard_formviaform_iframe', $data);
            } else {
                $this->load->view('form_via_form/dashboard/dashboard_formviaform', $data);
            }
        } else {
            $data['selectedModule'] = $active_module;
            if (!empty($module_data) && count($module_data) > 0) {
                // $this->load->view('form_via_form/dashboard/dashboard_formviaform',$data);
                // echo "<pre>";print_r($module_data);exit();
                // exit();
            } else {
                if (!empty($active_module) && $active_module->pm_dashboard_status == '1') {
                    redirect(site_url('admin/form_via_form/pm/dashboard'), 'refresh');
                    exit();
                }
                if (!empty($active_module) && $active_module->pm_machine_dashboard_status == '1') {
                    redirect(site_url('admin/form_via_form/pm/machine/dashboard'), 'refresh');
                    exit();
                }
            }
            $data['dashboard_auth_token'] = $this->dashboardAuthToken();
            $this->load->view('form_via_form/dashboard/dashboard_formviaform_url', $data); //@mitesh@19112024#DashboardViewFileOptimization
        }
    }

    public function filterTagGraph()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $labels_id = $this->input->get("labels_id");
        $type_ytd = "yoy";
        $filterYear = date('Y') . "-" . date('Y', strtotime('+1 year'));
        $tag_url  = site_url() . "api/v2/formviaform/dashboard/tag/graph?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&type=" . $type_ytd . "&year=" . $filterYear . "&fvf_main_form_id=" . $fvf_main_form_id . "&labels_id=" . $labels_id;
        $tag_graph = $this->Sitefunction->callAPI("GET", $tag_url, "", $this->Authorization);
        if (!empty($tag_graph)) {
            echo json_encode($tag_graph[0]);
        }
        exit();
    }
    public function resourceWisePlannedVsActual()
    {
        $area_id = $this->input->get("area_id");
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        if (!empty($start_date) && !empty($end_date)) {
            $fromdate = date("Y-m-d", strtotime($start_date));
            $todate = date("Y-m-d", strtotime($end_date));
        } else if (!empty($month) && !empty($year)) {
            $startmonth = $year . '-' . $month . "-01";
            $fromdate = date("Y-m-d", strtotime($startmonth));
            $todate = date("Y-m-t", strtotime($startmonth));
        } else {
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01", strtotime($current_date));
            $todate = date("Y-m-t", strtotime($current_date));
        }
        $array_arg_new = array("area_id" => $area_id, "module_id" => $this->module_id, "company_id" => $this->company_id, "fromdate" => $fromdate, "todate" => $todate);
        $resource_data = $this->FormViaFormDashboardModel->getResourceListfromSchedule($array_arg_new);
        echo json_encode($resource_data);
        exit();
    }
    public function areaWisePlannedVsActual()
    {
        $area_id = $this->input->get("area_id");
        $start_date = $this->input->get("start_date");
        $end_date = $this->input->get("end_date");
        $month = $this->input->get("month");
        $year = $this->input->get("year");
        if (!empty($start_date) && !empty($end_date)) {
            $fromdate = date("Y-m-d", strtotime($start_date));
            $todate = date("Y-m-d", strtotime($end_date));
        } else if (!empty($month) && !empty($year)) {
            $startmonth = $year . '-' . $month . "-01";
            $fromdate = date("Y-m-d", strtotime($startmonth));
            $todate = date("Y-m-t", strtotime($startmonth));
        } else {
            $current_date = date('Y-m-d');
            $fromdate = date("Y-m-01", strtotime($current_date));
            $todate = date("Y-m-t", strtotime($current_date));
        }
        $array_arg_new = array("area_id" => $area_id, "module_id" => $this->module_id, "company_id" => $this->company_id, "fromdate" => $fromdate, "todate" => $todate);
        $resource_data = $this->FormViaFormDashboardModel->getAreaListFromScheduleData($array_arg_new);
        echo json_encode($resource_data);
        exit();
    }
    public function dashboardFormviaformList()
    {
       
        $form_type = $this->input->get('type');

        // @Nilesh@05032026##-report access base on user id Or user role
        $arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"user_role"=>$this->user_role,"module_type"=>"form_via_form","report_type"=>"task_closed_report");
        if(isset($form_type) && $form_type == 'open_nc'){
            $arg['report_type'] = 'task_open_report';
        }
        if(isset($form_type) && $form_type == 'mtbf'){
            $arg['report_type'] = 'mtbf_report';
        }
        $report_data = $this->SitefunctionIot->get_system_report($arg);
        if(!$report_data){
            $this->session->set_flashdata('error', 'You do not have permission to access this Form report.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
            exit;
        }
        // end

        $audit_user_id = $this->input->get('user_id');
        $monthYear = $this->input->get('monthYear');
        $department_id = $this->input->get('department_id');
        $task_responsibility_id = $this->input->get('task_responsibility_id');
        $resource_id = $this->input->get('resource_id');
        $filter_date = $this->input->get('filter_date');
        $global_tag_id = $this->input->get('global_tag_id');
        // $formlistnotsubmitted = $this->input->get('formlist');
        $answer = $this->input->get('answer');
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id, 'formlistnotsubmitted' => $formlistnotsubmitted);
        $this->data['form_type'] = !empty($form_type) ? $form_type : '';
        $this->data['monthYear'] = !empty($monthYear) ? $monthYear : '';
        $this->data['formlist'] = $this->FormViaFormReportModel->detailedReportFormlist($array_arg);
        // 20/09/2021
        // $this->data['formlist'] = $this->FormViaFormDashboardModel->reportFormlist($array_arg);
        $this->data['audit_user_id'] = $audit_user_id;
        $this->data['department_id'] = $department_id;
        $this->data['filter_date'] = $filter_date;
        $this->data['task_responsibility_id'] = $task_responsibility_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['global_tag_id'] = $global_tag_id;
        $this->data['answer'] = $answer;
        $this->data['formlistnotsubmitted'] = $formlistnotsubmitted;
        $this->load->view('form_via_form/dashboard/dashboard_report_formlist', $this->data);
    }
    public function reportformaudits($form_id = 0)
    {
        $form_type = $this->input->get('type');
        $audit_user_id = $this->input->get('user_id');
        $monthYear = $this->input->get('monthYear');
        $department_id = $this->input->get('department_id');
        $filter_date = $this->input->get('filter_date');
        $task_responsibility_id = $this->input->get('task_responsibility_id');
        $resource_id = $this->input->get('resource_id');
        $fvf_schedule_id = $this->input->get('fvf_schedule_id');
        $global_tag_id = $this->input->get('global_tag_id');
        $answer = $this->input->get('answer');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array(
            "fvf_main_form_id" => $form_id,
            "start_date" => $fromdate,
            "end_date" => $todate,
            "form_type" => $form_type,
            "audit_user_id" => $audit_user_id,
            'monthYear' => $monthYear,
            'department_id' => $department_id,
            "filter_date" => $filter_date,
            "task_responsibility_id" => $task_responsibility_id,
            "resource_id" => $resource_id,
            "fvf_schedule_id" => $fvf_schedule_id,
            "global_tag_id" => $global_tag_id,
            "answer" => $answer
        );
        $this->data['formaudits'] = $this->FormViaFormDashboardModel->dashboardDetailedReportFormAuditAnswers($array_arg);
        // echo "<pre>";print_r($this->data['formaudits']);exit();

        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        if (isset($form_type) && $form_type == 'subform') {
            $this->data['subformquestions'] = array();
        } else {

            $this->data['subformquestions'] = $this->FormViaFormReportModel->detailedReportSubFormQuestions($array_arg);
        }
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $this->data['todate'] = date("m/d/Y", strtotime($todate));
        $this->data['form_id'] = $form_id;
        $this->data['form_type'] = $form_type;
        $this->data['audit_user_id'] = $audit_user_id;
        $this->data['department_id'] = $department_id;
        $this->data['task_responsibility_id'] = $task_responsibility_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['fvf_schedule_id'] = $fvf_schedule_id;
        $this->data['global_tag_id'] = $global_tag_id;
        $this->data['answer'] = $answer;
        $this->data['module_id'] = $this->module_id;
        $this->load->view('form_via_form/dashboard/dashboard_report_formaudits', $this->data);
    }
    public function dashboardGraphData()
    {
        $global_tag_id = $this->input->post('global_tag_id');
        $end_date = $this->input->post("end_date");
        $start_date = $this->input->post("start_date");
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        if (isset($start_date) && $start_date != '' && isset($end_date) && $end_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
            $end_date = date('Y-m-d', strtotime($end_date));
        } else {
            $start_date = "";
            $end_date = "";
        }
        $where_array = array("global_tag_id" => $global_tag_id, "module_id" => $this->module_id, "start_date" => $start_date, "end_date" => $end_date, "month" => $month, "year" => $year);
        $dataArray = $this->FormViaFormDashboardModel->getTagWiseAudit($where_array);
        echo json_encode($dataArray);
        exit();
    }
    public function dashboardReportformauditsFilter()
    {
        $fvf_sub_form_id = $this->input->get('fvf_sub_form_id');
        $audit_user_id = $this->input->get('audit_user_id');
        $form_type = $this->input->get('form_type');
        $form_id = $this->input->get("fvf_main_form_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $department_id = $this->input->get('department_id');
        $task_responsibility_id = $this->input->get('task_responsibility_id');
        $resource_id = $this->input->get('resource_id');
        $fvf_schedule_id = $this->input->get('fvf_schedule_id');
        $global_tag_id = $this->input->get('global_tag_id');
        $answer = $this->input->get('answer');
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $array_arg = array(
            "fvf_main_form_id" => $form_id,
            "start_date" => $fromdate,
            "end_date" => $todate,
            "form_type" => $form_type,
            "fvf_sub_form_id" => $fvf_sub_form_id,
            "audit_user_id" => $audit_user_id,
            "department_id" => $department_id,
            "task_responsibility_id" => $task_responsibility_id,
            "resource_id" => $resource_id,
            "fvf_schedule_id" => $fvf_schedule_id,
            "global_tag_id" => $global_tag_id,
            "answer" => $answer
        );
        if (isset($fvf_sub_form_id) && $fvf_sub_form_id > 0) {
            $this->data['formaudits'] = $this->FormViaFormDashboardModel->subAuditList($array_arg);
        } else {
            $this->data['formaudits'] = $this->FormViaFormDashboardModel->dashboardDetailedReportFormAuditAnswers($array_arg);
        }
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        if (isset($form_type) && $form_type == 'subform') {
            $this->data['subformquestions'] = array();
        } else {
            $this->data['subformquestions'] = $this->FormViaFormDashboardModel->dashboardReportSubFormQuestions($array_arg);
        }
        $this->data['form_type'] = $form_type;
        $this->data['audit_user_id'] = $audit_user_id;
        $this->data['module_id'] = $this->module_id;
        $this->load->view('form_via_form/dashboard/dashboard_report_formaudits_filter', $this->data);
    }
    public function dashboardSubFormGraphData()
    {

        $global_tag_id = $this->input->post('global_tag_id');
        $end_date = $this->input->post("end_date");
        $start_date = $this->input->post("start_date");
        $month = $this->input->post("month");
        $year = $this->input->post("year");
        if (isset($start_date) && $start_date != '' && isset($end_date) && $end_date != '') {
            $start_date = date('Y-m-d', strtotime($start_date));
            $end_date = date('Y-m-d', strtotime($end_date));
        } else {
            $start_date = "";
            $end_date = "";
        }
        $where_array = array("global_tag_id" => $global_tag_id, "module_id" => $this->module_id, "start_date" => $start_date, "end_date" => $end_date, "month" => $month, "year" => $year);
        $dataArray = $this->FormViaFormDashboardModel->subFormTagWiseAudit($where_array);
        echo json_encode($dataArray);
        exit();
    }
    public function dashboardreportsubformwise($form_id = 0)
    {
        $fvf_sub_form_id = $this->input->get('fvf_sub_form_id');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $array_arg = array("fvf_main_form_id" => $form_id, "start_date" => $fromdate, "end_date" => $todate, 'fvf_sub_form_id' => $fvf_sub_form_id);
        // $this->data['formaudits'] = $this->FormViaFormDashboardModel->dashboardDetailedReportFormAuditAnswers($array_arg);
        if (isset($fvf_sub_form_id) && $fvf_sub_form_id > 0) {
            $this->data['formaudits'] = $this->FormViaFormDashboardModel->subAuditList($array_arg);
        } else {
            $this->data['formaudits'] = $this->FormViaFormDashboardModel->dashboardDetailedReportFormAuditAnswers($array_arg);
        }

        $this->data['formquestions'] = $this->FormViaFormReportModel->detailedReportFormQuestions($array_arg);
        $this->data['subformquestions'] = $this->FormViaFormDashboardModel->dashboardReportSubFormQuestions($array_arg);
        $this->data['formdata'] = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $form_id);
        $this->data['fvf_main_form_id'] = $form_id;
        $this->data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $this->data['todate'] = date("m/d/Y", strtotime($todate));
        $this->data['form_id'] = $form_id;
        $this->data['fvf_sub_form_id'] = $fvf_sub_form_id;
        $this->load->view('form_via_form/dashboard/dashboard_report_formaudits', $this->data);
        // $this->load->view('form_via_form/report/detailedreport/report_formaudits',$this->data);
    }

    /* Checksheet audit list*/
    public function DashboardchecksheetAuditList()
    {
        $filter_date = $this->input->get('filter_date');
        $audit_user_id = $this->input->get('user_id');
        $monthYear = $this->input->get('monthYear');
        $department_id = $this->input->get('department_id');
        $task_responsibility_id = $this->input->get('task_responsibility_id');
        $resource_id = $this->input->get('resource_id');
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $fvf_schedule_id = $this->input->get('fvf_schedule_id');
        $global_tag_id = $this->input->get('global_tag_id');
        $answer = $this->input->get('answer');
        $todate = date("Y-m-d");
        $fromdate = date("Y-m-d", strtotime("-15 day"));
        $whereArray = array(
            "company_id" => $this->company_id,
            "module_id" => $this->module_id,
            "fromdate" => $fromdate,
            "todate" => $todate,
            'audit_user_id' => $audit_user_id,
            'monthYear' => $monthYear,
            'filter_date' => $filter_date,
            'department_id' => $department_id,
            'task_responsibility_id' => $task_responsibility_id,
            'resource_id' => $resource_id,
            'fvf_main_form_id' => $fvf_main_form_id,
            'fvf_schedule_id' => $fvf_schedule_id,
            'global_tag_id' => $global_tag_id,
            'answer' => $answer
        );
        // echo "<pre>";print_r($whereArray);exit();
        $data['audit_list'] = $this->FormViaFormDashboardModel->dashboardChecksheetAuditList($whereArray);
        $data['fromdate'] = date("m/d/Y", strtotime($fromdate));
        $data['todate'] = date("m/d/Y", strtotime($todate));
        $data['audit_user_id'] = $audit_user_id;
        $data['department_id'] = $department_id;
        $data['resource_id'] = $resource_id;
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['global_tag_id'] = $global_tag_id;
        $data['answer'] = $answer;
        $this->load->view('form_via_form/dashboard/checksheet/checksheet_audit_list', $data);
    }
    public function dashboardChecksheetAuditFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $audit_user_id = $this->input->get('audit_user_id');
        $department_id = $this->input->get('department_id');
        $resource_id = $this->input->get('resource_id');
        $fvf_main_form_id = $this->input->get('fvf_main_form_id');
        $fvf_schedule_id = $this->input->get('fvf_schedule_id');
        $global_tag_id = $this->input->get('global_tag_id');
        $answer = $this->input->get('answer');
        $fromdate = date("Y-m-d", strtotime($fromdate));
        $todate = date("Y-m-d", strtotime($todate));
        $whereArray = array(
            "company_id" => $this->company_id,
            "module_id" => $this->module_id,
            "fromdate" => $fromdate,
            "todate" => $todate,
            "audit_user_id" => $audit_user_id,
            "department_id" => $department_id,
            "resource_id" => $resource_id,
            "fvf_main_form_id" => $fvf_main_form_id,
            "fvf_schedule_id" => $fvf_schedule_id,
            "global_tag_id" => $global_tag_id,
            "answer" => $answer
        );
        // echo "<pre>";print_r($whereArray);exit;
        $data['audit_list'] = $this->FormViaFormDashboardModel->dashboardChecksheetAuditList($whereArray);
        $this->load->view('form_via_form/dashboard/checksheet/checksheet_audit_list_filter', $data);
    }
    public function pmDashobardFormviaform()
    {

        $this->data['selectedModule'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $this->module_id);

        // $this->data['module_data'] = $module_data;

        $this->data['module_id'] = $this->module_id;
        $this->data['site_list'] = $this->FormViaFormDashboardModel->getAuditSiteList($this->module_id, $this->company_id);
        $this->data['month_audit'] = $this->FormViaFormDashboardModel->getMonthWiseSchedVsActual($this->module_id, $this->company_id);
        // $this->data['plant_list'] = $this->FormViaFormDashboardModel->getAuditPlantList((!empty($this->data['site_list'][0]) ? $this->data['site_list'][0]->site_id : 0),$this->module_id);
        // $this->data['area_list'] = $this->FormViaFormDashboardModel->getAuditAreaList((!empty($this->data['plant_list'][0]) ? $this->data['plant_list'][0]->plant_id : 0),$this->module_id);
        // $this->data['resource_list'] = $this->FormViaFormDashboardModel->getAuditLocationList((!empty($this->data['area_list'][0]) ? $this->data['area_list'][0]->department_id : 0),$this->module_id);
        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['resource_list']);exit();
        $this->load->view('form_via_form/dashboard/pm_dashboard', $this->data);
    }
    public function getPlantList()
    {
        $site_id = $this->input->get('site_id');
        $plant_list =  $this->FormViaFormDashboardModel->getAuditPlantList($site_id, $this->module_id);
        echo json_encode($plant_list);
        exit();
    }
    public function getAreaList()
    {
        $plant_id = $this->input->get('plant_id');
        $area_list =  $this->FormViaFormDashboardModel->getAuditAreaList($plant_id, $this->module_id);
        echo json_encode($area_list);
        exit();
    }
    public function getResourceList()
    {
        $area_id = $this->input->get('area_id');
        $resources_list =  $this->FormViaFormDashboardModel->getAuditLocationList($area_id, $this->module_id);
        echo json_encode($resources_list);
        exit();
    }
    public function getSubResourceList()
    {
        $resource_id = $this->input->get('resource_id');
        $resources_list =  $this->Sitefunction->getIdWiseDataAllData("subresources", "resource_id", $resource_id);
        echo json_encode($resources_list);
        exit();
    }
    public function plannedVsActualFilter()
    {
        $site_id = $this->input->get("site_id");
        $plant_id = $this->input->get("plant_id");
        $area_id = $this->input->get("area_id");
        $resource_id = $this->input->get("resource_id");
        $sub_resource_id = $this->input->get("sub_resource_id");
        $todate = $this->input->get("todate");
        $fromdate = $this->input->get("fromdate");
        $array_arg_new = array("site_id" => $site_id, "plant_id" => $plant_id, "area_id" => $area_id, "resource_id" => $resource_id, "sub_resource_id" => $sub_resource_id, "fromdate" => $fromdate, "todate" => $todate, "module_id" => $this->module_id, "company_id" => $this->company_id);

        $data['user_audit'] = $this->FormViaFormDashboardModel->getUserWiseScheduleVsActual($array_arg_new);
        $data['plant_audit'] = $this->FormViaFormDashboardModel->getPlantWiseScheduleVsActual($array_arg_new);
        // $data['month_audit'] = $this->FormViaFormDashboardModel->getMonthWiseSchedVsActual($array_arg_new);

        $total_submission = $this->FormViaFormDashboardModel->gettotalAuditSumitted($array_arg_new);
        $planned_audit = $this->FormViaFormDashboardModel->schedulePlannedAudit($array_arg_new);
        $planned_audit = !empty($planned_audit) ? $planned_audit : 0;
        // echo $planned_audit;exit();
        $total_submission = !empty($total_submission) ? $total_submission : 0;

        $pending_audits = round(($planned_audit - $total_submission), 2);
        $data['pending_audits'] = $pending_audits;
        $data['total_submission'] = $total_submission;

        echo json_encode($data);
        exit();
    }
    public function machineDashobardFormviaform()
    {

        $this->data['selectedModule'] = $this->Sitefunction->getIdWiseData("modules", "module_id", $this->module_id);

        // $this->data['module_data'] = $module_data;

        $this->data['module_id'] = $this->module_id;
        $this->data['site_list'] = $this->FormViaFormDashboardModel->getAuditSiteList($this->module_id, $this->company_id);
        $this->data['month_audit'] = $this->FormViaFormDashboardModel->schedule_vs_planned_monthwise($this->module_id, $this->company_id);
        // $this->data['plant_list'] = $this->FormViaFormDashboardModel->getAuditPlantList((!empty($this->data['site_list'][0]) ? $this->data['site_list'][0]->site_id : 0),$this->module_id);
        // $this->data['area_list'] = $this->FormViaFormDashboardModel->getAuditAreaList((!empty($this->data['plant_list'][0]) ? $this->data['plant_list'][0]->plant_id : 0),$this->module_id);
        // $this->data['resource_list'] = $this->FormViaFormDashboardModel->getAuditLocationList((!empty($this->data['area_list'][0]) ? $this->data['area_list'][0]->department_id : 0),$this->module_id);
        // echo $this->db->last_query();
        // echo "<pre>";print_r($this->data['resource_list']);exit();
        $this->load->view('form_via_form/dashboard/machine_dashboard', $this->data);
    }
    public function machineFilter()
    {
        $site_id = $this->input->get("site_id");
        $plant_id = $this->input->get("plant_id");
        $area_id = $this->input->get("area_id");
        // $resource_id = $this->input->get("resource_id");
        // $sub_resource_id = $this->input->get("sub_resource_id");
        $todate = $this->input->get("todate");
        $fromdate = $this->input->get("fromdate");
        $array_arg_new = array("site_id" => $site_id, "plant_id" => $plant_id, "area_id" => $area_id, "fromdate" => $fromdate, "todate" => $todate, "module_id" => $this->module_id, "company_id" => $this->company_id);

        $data['user_audit'] = $this->FormViaFormDashboardModel->planned_vs_acutal_userwise($array_arg_new);
        $data['plant_audit'] = $this->FormViaFormDashboardModel->schedule_vs_acual_using_plant($array_arg_new);
        // $data['month_audit'] = $this->FormViaFormDashboardModel->getMonthWiseSchedVsActual($array_arg_new);

        $total_submission = $this->FormViaFormDashboardModel->total_sumission_machinewise($array_arg_new);
        // echo $this->db->last_query();exit();
        $planned_audit = $this->FormViaFormDashboardModel->total_planned_machinewise($array_arg_new);
        $planned_audit = !empty($planned_audit) ? $planned_audit : 0;
        // echo $planned_audit;exit();
        $total_submission = !empty($total_submission) ? $total_submission : 0;

        $pending_audits = round(($planned_audit - $total_submission), 2);
        $data['pending_audits'] = $pending_audits;
        $data['total_submission'] = $total_submission;

        echo json_encode($data);
        exit();
    }
}
