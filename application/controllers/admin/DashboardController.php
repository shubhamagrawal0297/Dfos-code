<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
//session_start();
ini_set('max_execution_time', 300); //300 seconds = 5 minutes
class DashboardController extends CI_Controller
{
    public function __construct()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        // $this->load->model("ChartModel");
        $this->load->model('Chart');
        $this->load->model('ChecksheetAuditModel');
        $this->load->model('ImageUpload');
        $this->load->model('PlantModel');
        $this->load->model('DepartmentModel');
        $this->load->model('LocationModel');

        $this->load->model('AuditDashModel');
        $this->load->model('ChecksheetAuditTaskModel');

        $this->load->model('MaterialModel');

        $this->load->helper('directory');
        $this->load->model('FormViaFormTaskModel');

        $this->load->model('IOTModel');
        $this->load->model("ModuleModel");
        $this->load->model("ComputerVisionModel");

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        // echo $this->Authorization;exit();
        // For Theme Selection
        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
    }
    // Nilesh 06/04/2023
    public function dashboardOption()
    {
        $module_id = $this->input->get("module_id") ?? $this->module_id;
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($module_id) || empty($module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $type = $this->input->get("type");
        $data['module_id'] = $module_id;
        $data['module_url'] = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $module_id, "modules_url_id,url,height,title,url_status", array("url_status" => '1'));
        $dashboard_list = $this->ModuleModel->audit_dashboard_list($module_id);
        if (!$type && !empty($dashboard_list) && $dashboard_list[0]->dashboard_id != 9) {
            $url = site_url() . $dashboard_list[0]->dashboard_url . "?module_id=" . $module_id;
            redirect($url);
        } else {
            if (!empty($dashboard_list)) {
                $data['dashboard_list'] = $dashboard_list;
                $data['auto_mode'] = $this->input->get("auto_mode");
                $dashboard_type = $this->input->get("dashboard_type");
                // get dashboard confirgration data module wise 
                $data['selectedModule'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $this->module_id, "module_id,module_dashboard_status,spc_dashboard_status,dashboard_name,dashboard_style,resource_list,row_table_reporting,dashboard_color", array(), "", "", "", "row");
                // echo "<pre>";print_r($data['selectedModule']);exit();
                $dashboard_style = !empty($data['selectedModule']) ? $data['selectedModule']->dashboard_style : '';
                // get module data
                $module_data = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $this->module_id, "modules_url_id,url,height,title,url_status");
                $data['module_data'] = $module_data;

                $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
                $user_resources = !empty($user_data) && $user_data->user_resources != '' ? explode(",", $user_data->user_resources) : [];
                // get user wise resources 
                $module_resources = $this->ModuleModel->getResourceListModuleWise($this->module_id);
                $selectedIds = array();
                if (!empty($user_resources)) {
                    foreach ($module_resources as $key => $value) {
                        if (in_array($value->location_id, $user_resources)) {
                            $selectedIds[] = $value->location_id;
                        }
                    }
                }
                // get module wise location list 
                $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id, $selectedIds, true);
                $data['module_id'] = $this->module_id;
                // echo $dashboard_style;exit;
                // show dashboard according configration
                if ($dashboard_type && $dashboard_type == 'spc') {
                    $this->load->view('dashboard/dashboard_new_spc_design', $data);
                } else {

                    if ($dashboard_style != '' && $dashboard_style == '2') {
                        $this->load->view('dashboard/new/iot_dashboard_style2', $data);
                    } else if ($dashboard_style != '' && $dashboard_style == '3') {

                        // echo "<pre>";print_r($data);exit();
                        $this->load->view('dashboard/new/iot_dashboard_style3', $data);
                    } else if ($dashboard_style != '' && $dashboard_style == '1') {
                        $this->load->view('dashboard/new/iot_dashboard_style1', $data);
                    } else {
                        $this->load->view('dashboard/new/iot_dashboard_disabled');
                    }
                }
            }else{
                $this->load->view('dashboard/new/iot_dashboard_disabled');
            }
        }
    }
    ///on click on section adherence
    public function dashboard_popup_graph1()
    {
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "sum(planned) planned,sum(actual) actual", $f1 = "", $v1 = "", $f2 = "", $v2 = "", $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "", $orderby = "", $orderbytype = "");
        if ($chart_data->num_rows() > 0) {
            foreach ($chart_data->result_array() as $row) {
                $output[] = array('name' => "Planned Vs. Actual", 'actual' => $row["actual"], 'planned' => $row["planned"]);
            }
            echo $output;
        }
    }

    ////graph0
    function fetch_graph0_data()
    {
        $monthyear = date("Y");
        if ($this->input->post('monthyear0')) {
            $monthyear = $this->input->post('monthyear0');
        }

        $location = 0;
        if ($this->input->post('loc0')) {
            $location = $this->input->post('loc0');
        }

        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_ncclosedvsobservation", $fields = "sum(ncobservation) ncobservation,sum(ncclosed) ncclosed, name", $f1 = "monthyear", $v1 = $monthyear, $f2 = "location_id", $v2 = $location, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "name", $orderby = "", $orderbytype = "");
        if ($location == 0) {
            $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_ncclosedvsobservation", $fields = "sum(ncobservation) ncobservation,sum(ncclosed) ncclosed, name", $f1 = "", $v1 = "", $f2 = "yearvalue", $v2 = $monthyear, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "name", $orderby = "", $orderbytype = "");
        }

        if ($chart_data->num_rows() > 0) {
            foreach ($chart_data->result_array() as $row) {
                $output[] = array('name' => $row["name"], 'ncobservation' => $row["ncobservation"], 'ncclosed' => $row["ncclosed"]);
            }
            echo json_encode($output);
        } else
            echo "No Data Found for the Selection Choosed!";
    }

    ///graph 1 on load and for ALL location selection..
    function fetch_graph1_data()
    {
        $monthyear = date("m-Y");
        if ($this->input->get('monthyear1')) {
            $monthyear = $this->input->get('monthyear1');
        }

        $location = 0;
        if ($this->input->get('loc1')) {
            $location = $this->input->get('loc1');
        }

        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "planned,actual,monthyear,location_name,fullname,checksheet_name", $f1 = "monthyear", $v1 = $monthyear, $f2 = "location_id", $v2 = $location, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "checksheet_Id", $orderby = "checksheet_name", $orderbytype = "asc");
        if ($location == 0) {
            $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "sum(planned) planned,sum(actual) actual,location_name", $f1 = "", $v1 = "", $f2 = "monthyear", $v2 = $monthyear, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "location_id", $orderby = "location_name", $orderbytype = "asc");
        }

        if ($chart_data->num_rows() > 0) {
            foreach ($chart_data->result_array() as $row) {
                $output[] = array('name' => (isset($row["checksheet_name"])) ? $row["checksheet_name"] : $row["location_name"], 'actual' => $row["actual"], 'planned' => $row["planned"]);
            }
            echo json_encode($output);
        } else
            echo "No Data Found for the Selection Choosed!";
    }
    ////on load default graph 2 user wise planned vs. actual
    public function fetch_graph2_data()
    {
        $monthyear = date("m-Y");
        if ($this->input->get('monthyear2')) {
            $monthyear = $this->input->get('monthyear2');
        }

        $user1 = 0;
        if ($this->input->get('user1')) {
            $user1 = $this->input->get('user1');
        }

        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "planned,actual,monthyear,location_name,fullname,checksheet_name", $f1 = "monthyear", $v1 = $monthyear, $f2 = "user_id", $v2 = $user1, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "checksheet_Id", $orderby = "checksheet_name", $orderbytype = "asc");
        if ($user1 == 0) {
            $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "sum(planned) planned,sum(actual) actual,fullname", $f1 = "", $v1 = "", $f2 = "monthyear", $v2 = $monthyear, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "user_id", $orderby = "fullname", $orderbytype = "asc");
        }

        if ($chart_data->num_rows() > 0) {
            foreach ($chart_data->result_array() as $row) {
                $output[] = array('name' => (isset($row["checksheet_name"])) ? $row["checksheet_name"] : $row["fullname"], 'actual' => $row["actual"], 'planned' => $row["planned"]);
            }
            echo json_encode($output);
        } else echo "No Data Found for the Selection Choosed!";
    }
    ///end of graph 2//////
    ////graph3 pie chart
    function fetch_graph3_data()
    {
        $monthyear = date("m-Y");
        if ($this->input->get('monthyear3')) {
            $monthyear = $this->input->get('monthyear3');
        }

        $location_id = "";
        if ($this->input->get('loc3') != 0) {
            $location_id = $this->input->get('loc3');
        }

        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "sum(planned) planned,sum(actual) actual", $f1 = "location_id", $v1 = $location_id, $f2 = "monthyear", $v2 = $monthyear, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "", $orderby = "", $orderbytype = "");
        if ($chart_data->num_rows() > 0) {
            $arrData = array();
            foreach ($chart_data->result_array() as $row) :
                $actual = $row["actual"];
                $planned = $row["planned"];
                array_push($arrData, array("labels" => "Planned", "values" => $planned));
                array_push($arrData, array("labels" => "Actual", "values" => $actual));
            endforeach;
            echo json_encode($arrData);
        }
    }
    ////graph4
    function fetch_graph4_data()
    {
        $monthyear = date("m-Y");
        if ($this->input->post('monthyear4')) {
            $monthyear = $this->input->post('monthyear4');
        }

        $user4 = "";
        if ($this->input->post('user4') != 0) {
            $user4 = $this->input->post('user4');
        }

        $chart_data = $this->Chart->getPlannedvsActual($tablename = "view_planned_vs_actual", $fields = "sum(planned) planned,sum(actual) actual", $f1 = "user_id", $v1 = $user4, $f2 = "monthyear", $v2 = $monthyear, $f3 = "company_id", $v3 = $this->company_id, $f4 = "", $v4 = "", $gpby = "", $orderby = "", $orderbytype = "");
        if ($chart_data->num_rows() > 0) {
            $arrData = array();
            foreach ($chart_data->result_array() as $row) :
                $actual = $row["actual"];
                $planned = $row["planned"];
                array_push($arrData, array("labels" => "Planned", "values" => $planned));
                array_push($arrData, array("labels" => "Actual", "values" => $actual));
            endforeach;
            echo json_encode($arrData);
        }
    }
    //////end of graph4
    //////bottom Table display
    public function dashboardDeviationFilter()
    {
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");

        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $user_data->fromdate = $fromdate;
        $user_data->todate = $todate;
        $user_data->company_id = $this->company_id;
        $data['audit_notok_list'] = $this->ChecksheetAuditModel->getAuditNotOkQuestionListDashboard($user_data);
        if ($fromdate != '' && $todate != '') {
            $this->load->view("dashboard/dashboard_deviation_filter", $data);
        }
    }
    public function CheksheetWiseAuditCount()
    {
        $data = $this->ChartModel->getChecksheetWiseAuditCount();
        echo json_encode($data);
    }

    public function CheksheetWiseAuditCount_Google()
    {
        $data = $this->ChartModel->getChecksheetWiseAuditCount();
        $data = $this->ChartModel->convertDataToGoogleChartData($data); // Google
        echo json_encode($data);
    }

    public function CheksheetWiseNotOkPoints()
    {
        $data = $this->ChartModel->getChecksheetWiseNotOkPoints();
        $data = $this->ChartModel->convertDataToGoogleChartData($data); // Google
        echo json_encode($data);
    }

    public function UserWiseAuditsCount()
    {
        $data = $this->ChartModel->getUserWiseAuditsCount();
        $data = $this->ChartModel->convertDataToGoogleChartData($data); // Google
        echo json_encode($data);
    }

    public function UserWiseTaskAssignedTaskClosedCount()
    {
        $data = $this->ChartModel->getUserWiseTaskAssignedTaskClosedCount();
        $data = $this->ChartModel->convertDataToGoogleChartData($data); // Google
        echo json_encode($data);
    }

    public function UserWiseTaskAssignedByMeCount()
    {
        $data = $this->ChartModel->getUserWiseTaskAssignedByMeCount();
        $data = $this->ChartModel->convertDataToGoogleChartData($data); // Google
        echo json_encode($data);
    }

    // public function dashboardModule08102023()
    // {
    //     if($this->user_role == 7){
    //         redirect("admin/digital/twin");
    //     }

    //     $clear = $this->input->get("clear");

    //     if($clear){
    //         $module_session = $this->session->userdata("is_user_logged_in");
    //         $module_session['selected_module'] = "";
    //         $this->session->set_userdata('is_user_logged_in' ,$module_session);
    //     }

    //     $this->load->model("ModuleModel");
    //     $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$this->user_id);
    //     $array_arg = array("company_id"=>$this->company_id,"user_type"=>$user_data->user_type,"user_modules"=>$user_data->user_modules);
    //     $module_list = $this->ModuleModel->getAssignedModule($array_arg);

    //     // echo "<pre>";print_r($module_list);exit;
    //     //$url  = site_url()."api/v2/schedule/list?user_id=".$this->user_id."&date=".date("Y-m-d")."&company_id=".$this->company_id;
    //     //$url  = site_url()."api/v2/formviaform/schedule/list?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".date('Y-m-d');
    //     // $data['schedule_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

    //     //$data['task_list'] = $this->FormViaFormTaskModel->getFvmTaskListDashboard(array("user_id"=>$this->user_id,"module_id"=>""));
    //     //$data['task_list'] = $this->ChecksheetAuditTaskModel->getChecksheetTaskToMeList($user_data);


    //     $data['module_list'] = $module_list;
    //     $data['user_data'] = $user_data;
    //     $data['search_option'] = true;


    //     $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
    //     // echo "<pre>";print_r($data['user_data']);exit;
    //     $this->load->view("dashboard/dashboard_moduleselection", $data);
    // }
    /*  Show modules on dashboard
        Created At: 09Oct2023
        Created By: Vipin
    */

    public function dashboardModule_OLD() //@mitesh@01082024 - added prefix _OLD and same function cloneed below with new changes
    {
        // @maulik@1807224 - commented due to redirect IT admin to module list screen
        // if ($this->user_role == 7) {
        //     redirect("admin/digital/twin");
        // }

        $clear = $this->input->get("clear");

        if ($clear) {
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['selected_module'] = "";
            $module_session['module_id'] = "";
            $this->User->setSessionModuleId($this->user_id, null);
            $this->session->set_userdata('is_user_logged_in', $module_session);
        }

        $this->load->model("ModuleModel");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules);
        $module_list = $this->ModuleModel->getAssignedModule($array_arg);
        // echo "<pre>";print_r($module_list);exit;

        //$url  = site_url()."api/v2/schedule/list?user_id=".$this->user_id."&date=".date("Y-m-d")."&company_id=".$this->company_id;
        //$url  = site_url()."api/v2/formviaform/schedule/list?user_id=".$this->user_id."&module_id=".$this->module_id."&date=".date('Y-m-d');
        // $data['schedule_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

        //$data['task_list'] = $this->FormViaFormTaskModel->getFvmTaskListDashboard(array("user_id"=>$this->user_id,"module_id"=>""));
        //$data['task_list'] = $this->ChecksheetAuditTaskModel->getChecksheetTaskToMeList($user_data);


        $data['module_list'] = $module_list;
        $data['user_data'] = $user_data;
        $data['search_option'] = true;


        $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
        $moduledepartment_list = $this->SitefunctionIot->get_data_by_id("tbl_department_master", "company_id", $this->company_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        if ($moduledepartment_list) {

            $moduledepartment_list[] = (object) array('id' => 0, 'master_name' => 'Others');
            $data['moduledepartment_list'] = $moduledepartment_list;

            // echo "<pre>";print_r($data['user_data']);exit;
            $this->load->view("dashboard/dashboard_moduleselection_new_backup_31072024", $data);
        } else {
            $this->load->view("dashboard/dashboard_moduleselection_backup_31072024", $data);
        }
    }

    public function dashboardModule() //@mitesh@01082024 - New function for dashboard module listing for all user - This is called on load time 
    { 
        $clear = $this->input->get("clear");
        $search_data = trim(urlencode($this->input->post('search_data')));
        $isFilterCall = $this->input->post('filter');

        $clear = 1; //@kiran@24042025 - Remove Module session in module listing screen

        if ($clear) {
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['selected_module'] = "";
             // Check if 'module_id' exists //@mitesh@26112024 #brokenaccesscontrol
             if (isset($module_session['module_id'])) {
                unset($module_session['module_id']); // Remove the 'module_id' key
            }
            $this->User->setSessionModuleId($this->user_id, null);
            $this->session->set_userdata('is_user_logged_in', $module_session);
        }
        else
        {
            //$this->UrlAccessModel->canAcessDashboard();//@mitesh@26112024#brokenaccesscontrol
        }

        // Check if module list is already came in post request or not @mitesh@23092024 #localsearch
        $module_list = json_decode($this->input->post('module_list_api_result'));

        if (!$module_list || $clear) { // Call API only if data is not in session or if clear is set @mitesh@23092024 #localsearch
            $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id . "&search_data=" . $search_data;
            $module_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $data['module_list_api_result'] = $module_list;
            // echo "<pre>";print_r($module_list);die;
        } else if ($isFilterCall && $search_data != '') { //When search ajax call execute @mitesh@23092024 #localsearch
            // Use array_filter to filter the array
            $filteredModules = array_filter(is_array($module_list)?$module_list:[], function ($module) use ($search_data) {
                return stripos($module->module_name, $search_data) !== false; // Case-insensitive match
            });

            $module_list = array_values($filteredModules);
        }

        // Sort the array by module_category_id in descending order
        usort($module_list, function ($a, $b) {
            return strcmp($b->module_category_id, $a->module_category_id);
        });

        // Group the sorted array by module_category_id
        $grouped = [];

        // List of module came from query
        $moduleTypes = [];

        foreach ($module_list as $item) {
            $grouped[$item->module_category_id][] = $item;
            if (isset($item->module_type) && !in_array($item->module_type, $moduleTypes)) {
                $moduleTypes[] = $item->module_type;
            }
        }

        $this->load->model("ModuleModel");
        $data['moduletype_list'] = $this->ModuleModel->getmoduleStatic();
        if ($this->user_role == 2 && !$search_data) //Bind module which are not came through API response / not have any module added in it
        {
            //get module_name and display_module_name in comma seperated list
            $staticModules = $this->ModuleModel->getModuleListCommaSeperated();

            //extract module name
            $allModules = explode(",", $staticModules->modules);

            //extract display module name
            $allModulesName = explode(",", $staticModules->display_module_name);

            //Combine both of above array in key values 
            $combinedArray = array_combine($allModules, $allModulesName);

            //find the key which is in queried module but not in static module
            $difference1 = array_diff($moduleTypes, $allModules);

            //find the key which is in static module but not in queried module 
            $difference2 = array_diff($allModules, $moduleTypes);

            // Combine differences
            $difference = array_merge($difference1, $difference2);

            //loop of differece to add them in grouped module list
            $loopIndex = 0;
            foreach ($difference as $diff) {
                if ($diff) {
                    $grouped[$diff . $loopIndex][] = (object) [
                        'module_id' => -$loopIndex, //Unique module id in minus values so prevent duplication
                        'module_type' => $diff,
                        'module_category' => $combinedArray[$diff]
                    ];
                }
                $loopIndex++;
            }
        }

        $data['module_list'] = $grouped;
        $data['search_option'] = true;
        $data['company_id'] = $this->company_id; // @maulik@07012025 - pass company_id

        if ($isFilterCall) {
            if($this->selected_theme == 2) {
                $data['design_option'] = true;
                $this->load->view("dashboard/new/dashboard_moduleselection_filter", $data);
            } else {
                $data['design_option'] = false;
                $this->load->view("dashboard/dashboard_moduleselection_filter", $data);
            }
        } else {
            if($this->selected_theme == 2) {
                $data['design_option'] = true;
                $this->load->view("dashboard/new/dashboard_moduleselection", $data);
            } else {
                $data['design_option'] = false;
                $this->load->view("dashboard/dashboard_moduleselection", $data);
            }
        }
    }

    public function dashboardModuleFilter_OLD() //@mitesh@01082024 - renamed and clone the function below for new changes
    {
        $clear = $this->input->get("clear");
        $search_data = $this->input->get('search_data');

        if ($clear) {
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['selected_module'] = "";
            $this->User->setSessionModuleId($this->user_id, null);
            $this->session->set_userdata('is_user_logged_in', $module_session);
        }
        $this->load->model("ModuleModel");

        $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        $array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules, 'search_data' => $search_data, "module_type" => "audit");
        $module_list_audit = $this->ModuleModel->getAssignedModule($array_arg);

        $array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules, 'search_data' => $search_data, "module_type" => "form_via_form");
        $module_list_form_via_form = $this->ModuleModel->getAssignedModule($array_arg);

        $array_arg = array("company_id" => $this->company_id, "user_type" => $user_data->user_type, "user_modules" => $user_data->user_modules, 'search_data' => $search_data);
        $module_list = $this->ModuleModel->getAssignedModule($array_arg);

        $url  = site_url() . "api/v2/schedule/list?user_id=" . $this->user_id . "&date=" . date("Y-m-d");
        $data['schedule_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $data['task_list'] = $this->ChecksheetAuditTaskModel->getChecksheetTaskToMeList($user_data);

        $data['module_list_audit'] = $module_list_audit;
        $data['module_list'] = $module_list;
        $data['module_list_form_via_form'] = $module_list_form_via_form;
        $data['user_data'] = $user_data;
        $data['search_option'] = true;
        $data['search_data'] = $search_data;
        // $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");
        $data['moduletype_list'] = $this->ModuleModel->getmoduleStatic($search_data);
        $moduledepartment_list = $this->SitefunctionIot->get_data_by_id("tbl_department_master", "company_id", $this->company_id, "*", array("deleted_at" => "0000-00-00 00:00:00"));
        if ($moduledepartment_list) {
            $moduledepartment_list[] = (object) array('id' => 0, 'master_name' => 'Others');
            $data['moduledepartment_list'] = $moduledepartment_list;
            // echo "<pre>";print_r($data['moduletype_list']);exit(
            $this->load->view("dashboard/dashboard_moduleselection_filter_new", $data);
        } else {
            $this->load->view("dashboard/dashboard_moduleselection_filter_backup_31072024", $data);
        }
    }

    public function setModuleGroupSession($user_data)
    {
        $this->load->model("ModuleGroupModel");

        $module_group_id = $this->input->get("module_group_id");
        $clear = $this->input->get("clear");

        $decodedToken = $user_data;

        $modulegroups_data = $this->ModuleGroupModel->getModuleGroupPlantWiseApi($decodedToken);
        if ($decodedToken->user_role == 2 || $decodedToken->user_role == 4) {
            $modulegroups_data = $this->ModuleGroupModel->getModuleGroupCompanyWiseApi($decodedToken);
        }

        if (!$modulegroups_data) {
            echo $htmlpage = $this->load->view("login/module_notassigned", null, true);
            die();
        }

        $module_session = $this->session->userdata("is_user_logged_in");
        $module_session['module_group_id'] = $module_group_id;
        if (!$module_group_id) {
            $module_session['module_group_id'] = $modulegroups_data ? $modulegroups_data[0]->module_group_id : "";
        }

        if ($clear) {
            $module_session['selected_module'] = "";
            $module_session['module_id'] = "";
            $this->User->setSessionModuleId($this->user_id, null);
        }

        $this->session->set_userdata('is_user_logged_in', $module_session);
        return $modulegroups_data;
    }

    public function dashboardModuleAdd_old()
    {
        // error_reporting(-1);
        // ini_set('display_errors', 1);
        $this->UrlAccessModel->canAcessDashboard([2,5,7]);////@mitesh@26112024#brokenaccesscontrol
        //@gunjan@10092024 - #vaptreport - Absence of Rate Limit on Module Creation
        //$this->load->helper('ratelimit_helper');

        // Get the user's IP address
        $ip_address = getIpAddress(); // Use your existing function or $_SERVER['REMOTE_ADDR']

        // Enforce rate limiting: max 3 requests every 5 minutes (300 seconds)
        //limitRequests($ip_address, 3, 300);
        //@end

        $url = $_SERVER['HTTP_REFERER'];

        $module_name = trim($this->input->post("module_name"));

        if (empty($module_name)) {
            $this->session->set_flashdata('error', 'Module name is invalid');
            redirect($url);
            die();
        }

        $insertData = $_POST;

        $array_arg_check = array("table" => "modules", "fieldname" => "module_name", "id" => $module_name, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotequal" => null, "fieldnotid" => null);
        $already = $this->CommonConnectionModel->checkAlreadyExitsName($array_arg_check);

        if ($already) {
            $this->session->set_flashdata('error', 'Name already exits.');
            redirect($url);
            die();
        }

        try{

            $this->db->trans_start(); //@kiran@04082025
    
            $insertData['created_at'] = CURRENT_DATETIME;
            
            // @maulik@01012025 ## copy uploaded image to new directory
            $uploaded_module_image = $insertData['module_image'];
            $oldImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id .  '/module_logos/';
            $newImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/';
    
            // Construct the full paths for the source and destination
            $oldImagePath = $oldImageDir . $uploaded_module_image;
            $newImagePath = $newImageDir . $uploaded_module_image;
    
            //@kiran@15072025 - 391176 - Improvement - Default module image to be shown in select image while module creation
            // $default_images = array(
            //     "assets/image_used/module_icons/static_icon_checklist.png",
            //     "assets/image_used/module_icons/static_icon_file.png"
            // );
            //@kiran@08122025 - Import new icons in static icons directory
            $static_icons = $this->ModuleModel->getModuleStaticIcons();
            if (in_array($uploaded_module_image, $static_icons)) {
                $oldImagePath = FCPATH . $uploaded_module_image;
            }
            //end
    
            // Check if the source file exists before copying
            if (file_exists($oldImagePath)) 
            {
                if($uploaded_module_image)
                {
                    // Ensure the destination directory exists, or create it
                    if (!is_dir($newImageDir)) {
                        if (!mkdir($newImageDir, 0777, true)) {
                            error_log("Failed to create directory: $newImageDir");
                            die("Error: Unable to create destination directory.");
                        }
                        $this->createIndexHtml($newImageDir);
                    }
                    copy($oldImagePath, $newImagePath);
                }
            }
            // end @maulik@01012025
    
            //@gunjan@11062024-Module image uploading code
            // if (isset($_FILES['module_image']) && $_FILES['module_image'] != '' && $_FILES['module_image']['name'] != '') {
            //     $date = date('Y-m-d', strtotime(CURRENT_DATETIME));
            //     $year = date('Y', strtotime($date));
            //     $month = date('m', strtotime($date));
            //     $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/';
            //     $argFile = (object)array("fileName" => 'module_image', "upload_path" => $upload_path, "is_date" => 0); //is_date=>1
            //     $audit_temp_image = $this->ImageUpload->imageUploadNew($argFile);
            //     if ($audit_temp_image) {
            //         $insertData['module_image'] = $audit_temp_image;
            //     }
            // }
            //@end
    
            $data_insert_id = $this->CommonConnectionModel->insertData("modules", $insertData);
    
            //@kiran@04082025
            if(!$data_insert_id) {
                $error = $this->db->error();
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', "Something went wrong while creating module. Please try again later.");
                redirect($url);
            }
            //end@kiran
    
            // @maulik@21012025 ## map module_id in admin purpose when it admin creates  
            /*
            //code commented by //@kiran@04082025 - Improvement - IT admin creating new Modules are adding in Admin Purpose this needs to be deprecated
            if ($this->user_role == 7) {
                // Fetch the existing user_admin_modules value
                $userAdminModules = $this->Sitefunction->fetchData(
                    "users",
                    array('user_id' => $this->user_id),
                    "user_admin_modules"
                )[0] ?? null; // Fetch the first result or default to null
    
                // Check and append the new module ID
                if (!empty($userAdminModules->user_admin_modules)) {
                    // Convert to array and ensure no duplicates
                    $modulesArray = explode(',', $userAdminModules->user_admin_modules);
    
                    if (!in_array($data_insert_id, $modulesArray)) {
                        $modulesArray[] = $data_insert_id;
                    }
                    $updatedModules = implode(',', $modulesArray);
                } else {
                    // If empty, set the new module ID as the only value
                    $updatedModules = (string)$data_insert_id;
                }
    
                // Update the database
                $this->Sitefunction->updateData(
                    "users",
                    "user_id",
                    $this->user_id,
                    array("user_admin_modules" => $updatedModules)
                );
            }
            // end@maulik
            */
    
            //@kiran@04082025 - Improvement - IT admin creating new Modules are adding in Admin Purpose this needs to be deprecated
            if($this->user_role == 7) {
                // Fetch the existing user_admin_modules value
                $userModuleData = $this->Sitefunction->fetchData(
                    "users",
                    array('user_id' => $this->user_id),
                    "user_modules"
                )[0] ?? null;
                if(!empty($userModuleData->user_modules)) {
                    $existingModules = explode(',', $userModuleData->user_modules);
                    if (!in_array($data_insert_id, $existingModules)) {
                        $existingModules[] = $data_insert_id;
                    }
                    $this->Sitefunction->updateData(
                        "users",
                        "user_id",
                        $this->user_id,
                        array("user_modules" => implode(',', array_filter($existingModules)))
                    );
                }
            }
            //end@kiran@04082025
    
            //@maulik@mixpanel-11/11/2024
            $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $data_insert_id), "module_name")[0] ?? "";
    
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Module Created',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" =>  $this->company_id,
                    'Module Id' => $data_insert_id,
                    'Module Name' => $moduleData->module_name
                )
            );
    
            if (!empty($data_insert_id) && $data_insert_id > 0 && $insertData['module_type'] == 'audit') {
                $iot_url = site_url('admin/iot/dashboard/view') . '?module_id=' . $data_insert_id;
                $dataArray = array(
                    "module_id" => $data_insert_id,
                    "title" => "iOT",
                    "url" => $iot_url,
                    "height" => 1200,
                    "url_status" => "0",
                    "created_at" => CURRENT_DATETIME
                );
                $this->Sitefunction->insertData("modules_url", $dataArray);
            }
            // @Maulik@11-04-2024 inserting create date and expiry date to module_subscription table when module is created
            else if (!empty($data_insert_id) && $data_insert_id > 0) {
                $current_date = date('Y-m-d'); // Get the current date
                $expiry_date = date('Y-m-d', strtotime($current_date . ' +1 year'));
                // @Maulik@11-04-2024 updating expiry_date in modules table when new module is created
                if ($data_insert_id) {
                    $update_module_data = array(
                        "expiry_date" => date('Y-m-d', strtotime($expiry_date)),
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->Sitefunction->updateData("modules", "module_id", $data_insert_id, $update_module_data);
                    //@maulik@mixpanel-11/11/2024
    
                    $this->MixPanelModal->trackActivity(
                        $this->user_id,
                        'Admin - Module Updated',
                        array(
                            // "Module ID" => $this->module_id,
                            "Company ID" =>  $this->company_id,
                            'Module Id' => $data_insert_id,
                            'Module Name' => $moduleData->module_name
                        )
                    );
                }
                $module_subs_Array = array(
                    "module_id" => $data_insert_id,
                    "subscription_date" => $current_date,
                    "expiry_date" => $expiry_date,
                    "created_at" => CURRENT_DATETIME,
                    "updated_at" => CURRENT_DATETIME
    
                );
                $this->Sitefunction->insertData("module_subscriptions", $module_subs_Array);
            }
            
            $this->db->trans_commit(); //@kiran@04082025

            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);

        } catch (Exception $e) {
            $error = $this->db->error();
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', "Something went wrong while creating module. Please try again later.");
            redirect($url);
        }
    }
    
    public function dashboardModuleAdd()
    {
        if (!$this->input->is_ajax_request()) {
            show_error("No direct script access allowed");
            return;
        }

        $response = ['status' => false, 'message' => 'Something went wrong'];

        $module_name = trim($this->input->post("module_name"));
        $module_image = trim($this->input->post("module_image"));
        $module_type  = trim($this->input->post("module_type"));
        $module_department = trim($this->input->post("module_department"));

        /** ========== SERVER SIDE VALIDATION ========== **/
        if ($module_name == "") {
            echo json_encode(['status' => false, 'message' => 'Module Name is required']); exit;
        }
        if ($module_type == "") {
            echo json_encode(['status' => false, 'message' => 'Please select Module Type']); exit;
        }
        if ($module_department == "") {
            $module_department = 0;
            //echo json_encode(['status' => false, 'message' => 'Please select Module Department']); exit;
        }
        if ($module_image == "") {
            echo json_encode(['status' => false, 'message' => 'Module Image is required']); exit;
        }

        /** ==== CHECK NAME ALREADY EXISTS ==== **/
        // @Nilesh@13102026 - reject the same name regardless of letter case
        if ($this->moduleNameAlreadyExists($module_name)) {
            echo json_encode(['status' => false, 'message' => 'A module with this name already exists.']); exit;
        }

        try {

            $this->db->trans_start();

            $insertData = $this->input->post();
            $insertData['module_name'] = $module_name;
            $insertData['created_at'] = CURRENT_DATETIME;
            
            // @maulik@01012025 ## copy uploaded image to new directory
            $uploaded_module_image = $insertData['module_image'];
            $oldImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id .  '/module_logos/';
            $newImageDir = IMAGES_UPLOAD_DISPLAY_PATH . $this->company_id . '/module-images/';
    
            // Construct the full paths for the source and destination
            $oldImagePath = $oldImageDir . $uploaded_module_image;
            $newImagePath = $newImageDir . $uploaded_module_image;
    
            //@kiran@15072025 - 391176 - Improvement - Default module image to be shown in select image while module creation
            $default_images = array(
                "assets/image_used/module_icons/static_icon_checklist.png",
                "assets/image_used/module_icons/static_icon_file.png"
            );
            if (in_array($uploaded_module_image, $default_images)) {
                $oldImagePath = FCPATH . $uploaded_module_image;
            }
            //end
    
            // Check if the source file exists before copying
            if (file_exists($oldImagePath)) 
            {
                if($uploaded_module_image)
                {
                    // Ensure the destination directory exists, or create it
                    if (!is_dir($newImageDir)) {
                        if (!mkdir($newImageDir, 0777, true)) {
                            error_log("Failed to create directory: $newImageDir");
                            die("Error: Unable to create destination directory.");
                        }
                        $this->createIndexHtml($newImageDir);
                    }
                    copy($oldImagePath, $newImagePath);
                }
            }
            // end @maulik@01012025
            $data_insert_id = $this->CommonConnectionModel->insertData("modules", $insertData);

            if (!$data_insert_id) {
                $this->db->trans_rollback();
                echo json_encode(['status' => false,'message' => 'Failed to insert, Try again']); exit;
            }

            // @Nilesh@24092026#license-key-generation module based license key generation
            $licenseKey = $this->Sitefunction->getLicenseKey($data_insert_id);
            if($licenseKey != ''){
                $updateData['license_key'] = $licenseKey;
                $this->CommonConnectionModel->updateData("modules", "module_id", $data_insert_id, $updateData);
            }
            // end @Nilesh@24092026#license-key-generation module based license key generation

            if($this->user_role == 7) {
                // Fetch the existing user_admin_modules value
                $userModuleData = $this->Sitefunction->fetchData(
                    "users",
                    array('user_id' => $this->user_id),
                    "user_modules"
                )[0] ?? null;
                if(!empty($userModuleData->user_modules)) {
                    $existingModules = explode(',', $userModuleData->user_modules);
                    if (!in_array($data_insert_id, $existingModules)) {
                        $existingModules[] = $data_insert_id;
                    }
                    $this->Sitefunction->updateData(
                        "users",
                        "user_id",
                        $this->user_id,
                        array("user_modules" => implode(',', array_filter($existingModules)))
                    );
                }
            }
            //end@kiran@04082025
    
            //@maulik@mixpanel-11/11/2024
            $moduleData = $this->Sitefunction->fetchData("modules", array("module_id" => $data_insert_id), "module_name")[0] ?? "";
    
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Admin - Module Created',
                array(
                    // "Module ID" => $this->module_id,
                    "Company ID" =>  $this->company_id,
                    'Module Id' => $data_insert_id,
                    'Module Name' => $moduleData->module_name
                )
            );
    
            if (!empty($data_insert_id) && $data_insert_id > 0 && $insertData['module_type'] == 'audit') {
                $iot_url = site_url('admin/iot/dashboard/view') . '?module_id=' . $data_insert_id;
                $dataArray = array(
                    "module_id" => $data_insert_id,
                    "title" => "iOT",
                    "url" => $iot_url,
                    "height" => 1200,
                    "url_status" => "0",
                    "created_at" => CURRENT_DATETIME
                );
                $this->Sitefunction->insertData("modules_url", $dataArray);
            }
            // @Maulik@11-04-2024 inserting create date and expiry date to module_subscription table when module is created
            else if (!empty($data_insert_id) && $data_insert_id > 0) {
                $current_date = date('Y-m-d'); // Get the current date
                $expiry_date = date('Y-m-d', strtotime($current_date . ' +1 year'));
                // @Maulik@11-04-2024 updating expiry_date in modules table when new module is created
                if ($data_insert_id) {
                    $update_module_data = array(
                        "expiry_date" => date('Y-m-d', strtotime($expiry_date)),
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->Sitefunction->updateData("modules", "module_id", $data_insert_id, $update_module_data);
                    //@maulik@mixpanel-11/11/2024
    
                    $this->MixPanelModal->trackActivity(
                        $this->user_id,
                        'Admin - Module Updated',
                        array(
                            // "Module ID" => $this->module_id,
                            "Company ID" =>  $this->company_id,
                            'Module Id' => $data_insert_id,
                            'Module Name' => $moduleData->module_name
                        )
                    );
                }
                $module_subs_Array = array(
                    "module_id" => $data_insert_id,
                    "subscription_date" => $current_date,
                    "expiry_date" => $expiry_date,
                    "created_at" => CURRENT_DATETIME,
                    "updated_at" => CURRENT_DATETIME
    
                );
                $this->Sitefunction->insertData("module_subscriptions", $module_subs_Array);
            }

            // @Nilesh@30012026#defualt label disable inserted for process module only
            if (!empty($data_insert_id) && $data_insert_id > 0 && $insertData['module_type'] == 'form_via_form') {

                // Define the slugs you want to fetch
                $slugs = [
                    "tab_nc", 
                    "tab_subform", 
                    "tab_nc_approval", 
                    "tab_audit_approval", 
                    "tab_nc_audit_approval", 
                    "tab_nc_assign",
                    "show_nextsecondary_ttmcard",
                    "audit_qr_list",
                    "audit_qr_details",
                    "proxy_date_list"
                ];

                $insert_label_default_array = [];

                foreach ($slugs as $slug) {
                    $label_data = $this->SitefunctionIot->get_data_by_id("new_dynamic_label", "label_slug", $slug, "id,label_name")[0] ?? null;

                    $label_name = $slug != 'show_nextsecondary_ttmcard' ? $label_data->label_name : 'Next Form';

                    if (!empty($label_data)) {
                        $insert_label_default_array[] = [
                            'dynamic_label_id'  => $label_data->id,
                            'module_id'         => $data_insert_id,
                            'company_id'        => $this->company_id,
                            'web_name'          => $label_name,
                            'app_name'          => $label_name,
                            'is_column_display' => 0,
                            'created_at'        => CURRENT_DATETIME,
                            'updated_at'        => CURRENT_DATETIME
                        ];
                    }
                }

                // Perform a single batch insert if data exists
                if (!empty($insert_label_default_array)) {
                    // Use insertBatch if your framework supports it, otherwise loop the array here
                    $this->db->insert_batch('new_dynamic_label_modulwise', $insert_label_default_array);
                }

            }
            // end

            $this->db->trans_commit();

            echo json_encode([
                'status' => true,
                'message' => 'Module Created Successfully'
            ]);
            exit;

        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Something went wrong!']); exit;
        }
    }


    /* New code*/
    // Nilesh Work Start
    // iot machine performance dashboard 
    public function dashboard_new_design()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        // @maulik@05092024 ##iotusedashboard
        $selected_module =  $this->SitefunctionIot->get_data_by_id("modules", "module_id", $this->module_id, "module_id,module_dashboard_status,spc_dashboard_status,dashboard_name,dashboard_style,resource_list,row_table_reporting,dashboard_color", array(), "", "", "", "row");
        if ($selected_module->module_dashboard_status == 1) {
            $this->load->model("ThingsConnectDashboardModel");
            $this->data['module_id'] = $this->module_id;
            $this->data['machine_list'] = $this->ThingsConnectDashboardModel->get_machine_list($this->module_id);

            $this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($this->module_id);
            $this->data['module_url'] = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $this->module_id, "modules_url_id,url,height,title,url_status", array("url_status" => "1"));

            $dashboard_id = ($this->data['module_url'] ? $this->data['module_url'][0]->modules_url_id : 0);
            $this->data['active_url_id'] = $dashboard_id;
            $this->data['active_dashboard'] = $this->SitefunctionIot->get_data_by_id("modules_url", "modules_url_id", $dashboard_id)[0] ?? "";
            $this->data['encryptedUser'] = $this->Authorization;
            $this->load->view('things_connect/dashboard/new_design/external_dashboard_show', $this->data);
        } // @end@maulik 
        else {

            $data['auto_mode'] = $this->input->get("auto_mode");
            $dashboard_type = $this->input->get("dashboard_type");
            // get dashboard confirgration data module wise 
            $data['selectedModule'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $this->module_id, "module_id,module_dashboard_status,spc_dashboard_status,dashboard_name,dashboard_style,resource_list,row_table_reporting,dashboard_color", array(), "", "", "", "row");
            $dashboard_style = !empty($data['selectedModule']) ? $data['selectedModule']->dashboard_style : '';
            // add disp_new_tab #vipin@11sep2023
            $module_data = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $this->module_id, "modules_url_id,url,height,title,url_status,disp_new_tab");
            $data['module_url'] = $module_data;
            $data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($this->module_id);
            $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
            $user_resources = !empty($user_data) && $user_data->user_resources != '' ? explode(",", $user_data->user_resources) : [];
            // get user wise resources 
            $module_resources = $this->ModuleModel->getResourceListModuleWise($this->module_id);
            $selectedIds = array();
            if (!empty($user_resources)) {
                foreach ($module_resources as $key => $value) {
                    if (in_array($value->location_id, $user_resources)) {
                        $selectedIds[] = $value->location_id;
                    }
                }
            }
            // echo $dashboard_style;exit;
            // get module wise location list 
            $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id, $selectedIds, true);
            $data['module_id'] = $this->module_id;
            // show dashboard according configration

            // echo $dashboard_style;exit;
            if ($dashboard_type && $dashboard_type == 'spc') {
                $this->load->view('dashboard/dashboard_new_spc_design', $data);
            } else {
                // @Nilesh@07082024##- things connect dashboard style view 
                if ($dashboard_style != '' && $dashboard_style == '2') {
                    $this->load->view('dashboard/new/iot_dashboard_style2', $data);
                } else if ($dashboard_style != '' && $dashboard_style == '3') {
                    $this->load->view('dashboard/new/iot_dashboard_style3', $data);
                } else if ($dashboard_style != '' && $dashboard_style == '1') {
                    $this->load->view('dashboard/new/iot_dashboard_style1', $data);
                } else {
                    $this->load->view('dashboard/new/iot_dashboard_disabled');
                }
            }
        }
    }

    public function dashboard_new_design_05092024_maulik()
    {
        $data['auto_mode'] = $this->input->get("auto_mode");
        $dashboard_type = $this->input->get("dashboard_type");
        // get dashboard confirgration data module wise 
        $data['selectedModule'] = $this->SitefunctionIot->get_data_by_id("modules", "module_id", $this->module_id, "module_id,module_dashboard_status,spc_dashboard_status,dashboard_name,dashboard_style,resource_list,row_table_reporting,dashboard_color", array(), "", "", "", "row");
        // echo "<pre>";print_r($data['selectedModule']);exit();
        $dashboard_style = !empty($data['selectedModule']) ? $data['selectedModule']->dashboard_style : '';
        // add disp_new_tab #vipin@11sep2023
        $module_data = $this->SitefunctionIot->get_data_by_id("modules_url", "module_id", $this->module_id, "modules_url_id,url,height,title,url_status,disp_new_tab");
        $data['module_url'] = $module_data;
        $data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($this->module_id);
        $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
        $user_resources = !empty($user_data) && $user_data->user_resources != '' ? explode(",", $user_data->user_resources) : [];
        // get user wise resources 
        $module_resources = $this->ModuleModel->getResourceListModuleWise($this->module_id);
        $selectedIds = array();
        if (!empty($user_resources)) {
            foreach ($module_resources as $key => $value) {
                if (in_array($value->location_id, $user_resources)) {
                    $selectedIds[] = $value->location_id;
                }
            }
        }
        // echo $dashboard_style;exit;
        // get module wise location list 
        $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id, $selectedIds, true);
        $data['module_id'] = $this->module_id;
        // show dashboard according configration

        // echo $dashboard_style;exit;
        if ($dashboard_type && $dashboard_type == 'spc') {
            $this->load->view('dashboard/dashboard_new_spc_design', $data);
        } else {
            // if ($dashboard_style != '' && $dashboard_style == '2') {
            //     $this->load->view('dashboard/iot/dashboard_new_design_style', $data);
            // } else if ($dashboard_style != '' && $dashboard_style == '1') {
            //     // $this->load->view('dashboard/iot/dashboard_design_style_list', $data); // @Nilesh@27052024 defualt view style change
            //     $this->load->view('dashboard/dashboard_new_design', $data);
            // } else {
            //     $this->load->view('dashboard/iot/dashboard_design_style_list', $data);
            // }

            // @Nilesh@07082024##- things connect dashboard style view 
            if ($dashboard_style != '' && $dashboard_style == '2') {
                $this->load->view('dashboard/new/iot_dashboard_style2', $data);
            } else if ($dashboard_style != '' && $dashboard_style == '3') {
                // echo $dashboard_style;exit;
                $this->load->view('dashboard/new/iot_dashboard_style3', $data);
            } else if ($dashboard_style != '' && $dashboard_style == '1') {
                $this->load->view('dashboard/new/iot_dashboard_style1', $data);
            } else {
                $this->load->view('dashboard/new/iot_dashboard_disabled');
            }
        }
    }

    public function dashboard_iot_new_design()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $data['auto_mode'] = $this->input->get("auto_mode");
        $module_data = $this->Sitefunction->fetchData("modules_url", array("module_id" => $this->module_id));
        $data['module_data'] = $module_data;
        $data['module_id'] = $this->module_id;
        $url  = site_url() . "api/v2/formviaform/mainform/audit/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        // echo $this->module_id;exit;

        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);

        //$data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
        $data['location_list'] = $this->ModuleModel->getModuleResourceList($this->module_id,$this->company_id);
        $this->load->view('dashboard/dashboard_iot_design', $data);
    }

    public function iotDashboard()
    {
        $resource_id = $this->input->get('resource_id');
        $data['resource_id'] = $resource_id;
        $this->load->view('dashboard/dashboard_frame', $data);
    }

    // IOT Dashboard resource wise  wise 
    // Devloper : Nilesh Pandit 
    public function iotDashboardKpi()
    {
        $resource_id = $this->input->get('resource_id');
        $type_view = $this->input->get('type');
        $module_id = $this->input->get('module_id');
        $fromdate = $this->input->get('fromdate');
        if (isset($module_id) && $module_id != '') {
            $this->module_id = $module_id;
        }
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $headerList = array();
        $dataList = array();
        $chartList = array();
        $chartList2 = array();
        $headerArray = array();
        // get module data
        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        $data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
        // get resource datatable 
        if (isset($resource_id) && $resource_id > 0) {
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            if (!empty($data['selectedModule']) && $data['selectedModule']->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
        } else {
            $location_id = !empty($data['location_list']) ? $data['location_list'][0]->location_id : 0;
            if ($location_id > 0) {
                $table_name = "plc_floattable_" . $location_id . "_dashboard";
                if (!empty($data['selectedModule']) && $data['selectedModule']->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $location_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $location_id . "_countbool";
                }
                $resource_id = $location_id;
            }
        }

        if (!empty($fromdate)) {
            $todate = date('Y-m-d', strtotime($fromdate));
        } else {
            $todate = date('Y-m-d');
        }
        $kpiLabelArray = array();
        $graphLabelArray = array();
        $gaugeChartLabel = array();
        $piearray = array();
        $chartGroupArray = array();
        $complexKpi = array();
        $dataArray = array();
        $spcArray = array();
        $calculationKPI = array();

        // get resource wise kpi/graph data
        if (!empty($resource_id) && $resource_id > 0) {

            $kpi_label = $this->IOTModel->iotKPIDashboardLabel($resource_id, 'asc');
            $boolean_label = $this->IOTModel->getBooleanKpiLabelNew($resource_id);
            $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id, 'asc', 0, $this->module_id);
            $gauge_label = $this->IOTModel->gaugeChartLabel_temp($resource_id, 'asc', $this->module_id);
            $pie_chart = $this->IOTModel->getTagListDatatypewise($resource_id);
            $chart_group = $this->IOTModel->getAnkTagChartList($resource_id, $this->module_id);
            $complex_kpi = $this->IOTModel->getComplexKpi($resource_id, $this->module_id);
            $booleankpi = $this->IOTModel->getBooleanKpi($resource_id);
            $groupLabel = $this->IOTModel->getGroupList($resource_id, $this->module_id);
            $spcKpiLabel = $this->IOTModel->getSPCKpiList($resource_id);
            if (!empty($groupLabel)) {
                foreach ($groupLabel as $gkey => $grow) {
                    $unit_graphList = $this->functionGetUnitGraph($resource_id, $grow->group_id, $todate);
                    $unit_kpiList = $this->functionGetUnitKPI($resource_id, $grow->group_id, $todate);
                    // $list_boolean = $this->functionBooleanKPI($resource_id,$grow->group_id);
                    $group_label = $this->kpiLabelList($resource_id, $grow->group_id, $todate);
                    $booleanKPINew = $this->booleanKPILabelNew($resource_id, $grow->group_id, $todate);
                    // echo "<pre>";print_r($booleanKPINew);exit();
                    $boolean_kpi = $this->booleankpiLabelList($resource_id, $grow->group_id, $todate);
                    // echo "<pre>";print_r($unit_kpiList);exit();
                    $spcKpi = $this->spcKpiList($resource_id, $grow->group_id, $todate);
                    $gauge_list = $this->gaugeLabelList($resource_id, $grow->group_id, $todate);
                    $chart_list = $this->chartLabelList($resource_id, $grow->group_id, $todate);
                    $group_chart = $this->groupCharList($resource_id, $grow->group_id, $todate);
                    $complexList = $this->complexKpiList($resource_id, $grow->group_id, $todate);
                    $limit_graph = $this->limitGraphList($resource_id, $grow->group_id, $todate);
                    $formulakpi = $this->formulaBaseKPI($resource_id, $grow->group_id, $todate);

                    // echo "<pre>"; print_r($formulakpi);exit();
                    $groupLabel[$gkey]->labelList = $group_label;
                    // $groupLabel[$gkey]->list_boolean = $list_boolean;
                    $groupLabel[$gkey]->boolean_kpi = $boolean_kpi;
                    $groupLabel[$gkey]->booleanKPINew = $booleanKPINew;
                    $groupLabel[$gkey]->gaugeList = $gauge_list;
                    $groupLabel[$gkey]->chartList = $chart_list;
                    $groupLabel[$gkey]->group_chart = $group_chart;
                    $groupLabel[$gkey]->complexList = $complexList;
                    $groupLabel[$gkey]->limit_graph = $limit_graph;
                    $groupLabel[$gkey]->spcKpi = $spcKpi;
                    $groupLabel[$gkey]->unitgraph = $unit_graphList;
                    $groupLabel[$gkey]->unitkpiList = $unit_kpiList;
                    $groupLabel[$gkey]->formulakpi = $formulakpi;
                }
                // echo "<pre>";print_r($groupLabel);exit();
            }
            //get dashboard graph data  
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {

                    $tag_link = !empty($g_row->tag_link) ? $g_row->tag_link : '';
                    $is_live = !empty($g_row->is_live) ? $g_row->is_live : '';
                    if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor') {
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            // echo "<pre>";print_r($alalog_control_limit);exit();
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                                // echo "<pre>";print_r($graphLabelArray[$i_counter]['analoglimit']);exit();
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $i_counter++;
                            $columns_avg = "tag" . $g_row->tag_id . "_avg";
                            $columns_max = "tag" . $g_row->tag_id . "_max";
                            $columns_min = "tag" . $g_row->tag_id . "_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                            $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                            // echo $this->db->last_query();exit();
                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Max' : $columns_max;
                            $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_max, "multiple", "24", $todate, "dashboard");

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Min' : $columns_min;
                            $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_min, "multiple", "24", $todate, "dashboard");

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                            // echo "<pre>";print_r($graphLabelArray[$i_counter]);exit();
                        }
                    } else if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual') {
                        // echo "<pre>";print_r($alalog_control_limit);exit();
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id . "_avg";

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    // $lower_limit = $controlLimit->limit1;
                                    // $upper_limit = $controlLimit->limit2;
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    // if(!empty($limitArray)){
                                    //     $dataArray_min = array();
                                    //     $dataArray_max = array();
                                    //     foreach ($limitArray as $limit_key => $limit_row) {
                                    //         $var_data = (float)$limit_row->tdata;
                                    //         $per_val_min = ($var_data * $lower_limit / 100);
                                    //         $per_val_max = ($var_data * $upper_limit / 100);
                                    //         $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                    //         $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                    //     }
                                    //     $control_limit_temp[0]['label'] = 'Limit Min';
                                    //     $control_limit_temp[0]['value'] = $dataArray_min;
                                    //     $control_limit_temp[1]['label'] = 'Limit Max';
                                    //     $control_limit_temp[1]['value'] = $dataArray_max;
                                    // }
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
            // get dashboard kpi data
            if (!empty($kpi_label)) {
                $j_counter = 0;
                foreach ($kpi_label as $key => $value) {
                    $tags = !empty($value->tags) ? 'tag' . $value->tags : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $kpi_resize = !empty($value->kpi_resize) ? $value->kpi_resize : '';
                    $label_limit = !empty($value->label_limit) ? (int)$value->label_limit : 0;
                    $label_limit_max = !empty($value->label_limit_max) ? (int)$value->label_limit_max : 0;
                    $lowar_limit = !empty($value->lowar_limit) ? (float)$value->lowar_limit : 0;
                    $uppar_limit = !empty($value->uppar_limit) ? (float)$value->uppar_limit : 0;
                    $dataType = false;
                    if (!empty($value->parameter_datatype)) {
                        // $dataType = $this->IOTModel->checkAnkDatatype($value->parameter_datatype);
                        // echo "<pre>";print_r($dataType);exit();

                    }
                    if ($dataType == false) {

                        // }else{
                        if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                            if ($value->tag_dashboard_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_avg_status == '1') {
                                $columns = "tag" . $value->tag_id . "_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_max_status == '1') {
                                $columns = "tag" . $value->tag_id . "_max";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_max;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_min_status == '1') {
                                $columns = "tag" . $value->tag_id . "_min";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_min;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                            if ($value->tag_avg_status == '1') {
                                $columns = "tag" . $value->tag_id . "_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                            if ($value->tag_dashboard_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                // echo $columns;exit;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_label_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                            if ($value->tag_label_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        }
                    }
                }
            }
            // get dashboard gauge data
            if (!empty($gauge_label)) {
                $g_counter = 0;
                foreach ($gauge_label as $key => $value) {
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $is_live = !empty($value->is_live) ? $value->is_live : '';
                    if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_max_status == '1') {
                            $columns = "tag" . $value->tag_id . "_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_max;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_min_status == '1') {
                            $columns = "tag" . $value->tag_id . "_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_min;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            // get dashboard pie data
            if (!empty($pie_chart)) {
                foreach ($pie_chart as $p_key => $p_row) {
                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $p_row->tag_id);
                    $columns = "tag" . $p_row->tag_id;

                    $total_count = $this->IOTModel->getTotalSumTagWise($table_name, $columns, $todate);
                    if (!empty($total_count) && $total_count > 0) {
                        $piearray[$p_key]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                        // $todate
                        $piearray[$p_key]['data_total'] = $total_count;
                        $piearray[$p_key]['tag_id'] = $p_row->tag_id;
                        $piearray[$p_key]['label_id'] = $p_row->label_id;
                        $piearray[$p_key]['parameter_name'] = $p_row->parameter_name;
                        $piearray[$p_key]['tag_classification'] = $p_row->tag_classification;
                    }
                }
            }
            // get dashboard graph group data
            if (!empty($chart_group)) {
                $i_counter = 0;
                foreach ($chart_group as $g_key => $c_row) {
                    if ($c_row->tags_ids != "") {
                        $tag_ids = explode(",", $c_row->tags_ids);
                        if (!empty($tag_ids)) {
                            if (!empty($c_row->graph_type) && $c_row->graph_type == 'row') {
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag" . $ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table" => $table_name_temp, "select" => $column_name, "graph_type" => "multiple", "limit" => "", "fromdate" => $todate, "todate" => $todate);
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['second_scale'] = $c_row->second_scale;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            } else {
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                // $todate = date('Y-m-d');
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag" . $ids . "_avg";
                                    $columns_max = "tag" . $ids . "_max";
                                    $columns_min = "tag" . $ids . "_min";
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);

                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['second_scale'] = $c_row->second_scale;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            }
                        }
                    }
                }
            }
            // get dashboard complex kpi data
            if (!empty($complex_kpi)) {
                $sql = "SELECT * FROM " . $table_name_temp;
                // $k_count = count($complex_kpi);
                $jk_count = 0;
                $kpi_lbl = "";
                $kpi_val = "";
                $kpi_else_val = "";
                foreach ($complex_kpi as $kkey => $krow) {
                    $kpi_lbl = $krow->tag_disp_label;
                    $kpi_val = $krow->tag_disp_val;
                    $kpi_else_val = $krow->tag_disp_else_val;
                    // $k_count--;
                    $columnName = 'tag' . $krow->tag_id;
                    if ($jk_count == 0) {
                        $sql .= " WHERE " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    } else {
                        $sql .= " AND " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    }
                    $jk_count++;
                }
                $result = $this->db->query($sql);
                if ($result->num_rows() > 0) {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_val;
                } else {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_else_val;
                }
                // echo $sql;exit();
            }
            // get dashboard boolean kpi data
            if (!empty($booleankpi) && $booleankpi != false) {
                foreach ($booleankpi as $key => $value) {
                    $columns = "tag" . $value->tag_id;
                    $tag_operator = $value->operator_type;
                    $boolean_val = $value->kpi_value;
                    $background_color = "#FFFFFF";
                    $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                    if ($lastValue != '' && $boolean_val != '' && !empty($tag_operator)) {
                        if ($tag_operator == '=') {
                            if ($lastValue == $boolean_val) {
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            } else {
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if ($tag_operator == '!=') {
                            if ($lastValue != $boolean_val) {
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            } else {
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if ($tag_operator == '<=') {
                            if ($lastValue <= $boolean_val) {
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            } else {
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        if ($tag_operator == '>=') {
                            if ($lastValue >= $boolean_val) {
                                $dataArray[$key]['kpi_value'] = $value->if_value;
                                $background_color = $value->if_color;
                            } else {
                                $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                                $background_color = $value->else_color;
                            }
                        }
                        $dataArray[$key]['kpi_label'] = $value->kpi_label;
                        $dataArray[$key]['tag_color'] = $background_color;
                    }
                }
            }
            // get dashboard spc kpi data
            if (!empty($spcKpiLabel) && $spcKpiLabel != false) {
                foreach ($spcKpiLabel as $key => $value) {
                    $spcArray[$key]['label'] = !empty($value->spc_label) ? $value->spc_label : '';
                    $columns = "tag" . $value->tag_id . "_dev"; //tag202_dev
                    $columns_mean = "tag" . $value->tag_id . "_avg"; //tag202_avg
                    $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $value->tag_id);
                    $sd = $this->IOTModel->getSDRoute($table_name, $columns, $todate, $todate);
                    $mean = $this->IOTModel->getMEAN($table_name, $columns_mean, $todate, $todate);

                    $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0);
                    $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
                    $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
                    $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

                    $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
                    $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
                    $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
                    $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

                    if ($value->report_form_type == 'cp') {
                        $spcArray[$key]['kpi_value'] = $cp_value;
                    } else if ($value->report_form_type == 'cpk_u') {
                        $spcArray[$key]['kpi_value'] = $cpk_u_value;
                    } else if ($value->report_form_type == 'cpk_l') {
                        $spcArray[$key]['kpi_value'] = $cpk_l_value;
                    } else if ($value->report_form_type == 'cpk_a') {
                        $spcArray[$key]['kpi_value'] = $cpk_a_value;
                    }
                }
            }
            // get dashboard boolean kpi data
            if (!empty($boolean_label) && $boolean_label != false) {
                foreach ($boolean_label as $key => $row) {
                    $kpi_type = $row->kpi_type;
                    $kpi_tag = 'tag' . $row->tag_id;
                    $operator_type = !empty($row->tag_formula) ? $row->tag_formula : 'sum';
                    $select_list = '';
                    if ($operator_type == 'avg') {
                        $select_list  = "ROUND(AVG(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'min') {
                        $select_list  = "ROUND(MIN(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'max') {
                        $select_list  = "ROUND(MAX(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'count') {
                        $select_list  = "ROUND(COUNT(" . $kpi_tag . "),2) as total";
                    } else {
                        $select_list  = "ROUND(SUM(" . $kpi_tag . "),2) as total";
                    }
                    $where_array = '';
                    if ($kpi_type == 'current_day') {
                        $where_array = " where date(created_at) = '" . $todate . "'";
                    } else if ($kpi_type == 'current_hour') {
                        $hour = date('H');
                        $where_array = " where hour(created_at) = '" . $hour . "' and date(created_at) = '" . $todate . "'";
                    } else {
                        $currenttime = date('H') . ':00:00';
                        $orwhere = "select * from tbl_shift where company_id = " . $this->company_id . " and start_time < '" . $currenttime . "' and  end_time > '" . $currenttime . "'";
                        $rowResult = $this->db->query($orwhere)->row();
                        if (!empty($rowResult)) {
                            $starttime = $rowResult->start_time;
                            $endtime = $rowResult->end_time;
                            $where_array = " where time(created_at) between  '" . $starttime . "' and '" . $endtime . "' and date(created_at) = '" . $todate . "'";
                        }
                    }
                    $sql_query_list = "select " . $select_list . " from " . $table_name_temp . $where_array;
                    $sumResult = $this->db->query($sql_query_list);
                    $calculationKPI[$key]['kpi_label'] = $row->display_label;
                    $calculationKPI[$key]['kpi_val'] = !empty($sumResult) ? $sumResult->row()->total : 0;
                }
            }
            $locationList = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        }
        // get dashboard combined graph data
        $compbined_graph = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_graph_list", "module_id", $this->module_id, "*", array("graph_status" => "1"), "graph_order", "ASC");
        if (!empty($compbined_graph)) {
            // $today = date('Y-m-d');
            // $today = date('Y-m-d',strtotime('2022-06-28'));
            foreach ($compbined_graph as $cg_key => $cob_val) {

                $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $cob_val->id, "*", array("module_id" => $this->module_id, "resource_id" => $resource_id), "id", "ASC", "", "row");
                if (empty($resource_data)) {
                    $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $cob_val->id, "*", array("module_id" => $this->module_id), "id", "ASC", "", "row");
                }
                $data_get = array();
                if (!empty($resource_data)) {
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $resource_data->tag_id);
                    $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_" . $resource_data->resource_id . "_dashboard LIKE 'tag" . $resource_data->tag_id . "' ");
                    $data_get['tag_label'] = !empty($tag_data) ? $tag_data->tag_type : '';
                    if ($rCheck->num_rows() > 0) {
                        $res = $this->db->query("SELECT id,shift_hour,shift_date,tag" . $resource_data->tag_id . " as tag_data,created_at FROM plc_floattable_" . $resource_data->resource_id . "_dashboard WHERE shift_date = '" . $todate . "' GROUP BY shift_hour,shift_date");
                        $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                    } else {
                        $data_get['tag_data'] = array();
                    }
                }
                $compbined_graph[$cg_key]->data_list = $data_get;
            }
            // echo "<pre>";print_r($compbined_graph);exit();
        }
        $data['gaugeList'] = $gaugeChartLabel;
        $data['calculationKPI'] = $calculationKPI;
        $data['headerList'] = $kpiLabelArray;
        $data['resource_id'] = $resource_id;
        $data['module_id'] = $this->module_id;
        $data['fromdate'] = $todate;
        $data['graphLabelArray'] = $graphLabelArray;
        $data['piearray'] = $piearray;
        $data['groupLabel'] = $groupLabel;
        $data['locationList'] = $locationList;
        $data['group_chart_list'] = $chartGroupArray;
        $data['complex_kpi'] = $complexKpi;
        $data['booleankpi'] = $dataArray;
        $data['spc_list'] = $spcArray;
        $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id, "");
        $data['combined_graph'] = $compbined_graph;
        /* echo "<pre>";
        print_r($data['graphLabelArray']);
        die();*/
        if (isset($type_view) && $type_view == 'mobile') {
            $this->load->view('dashboard/iot/dashboard_iot_mobile', $data);
        } else {

            $this->load->view('dashboard/iot/dashboard_iot', $data);
        }
    }
    public function zoom_combined_graph()
    {
        $id = $this->input->get('id');
        $compbined_graph = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_graph_list", "module_id", $this->module_id, "*", array("graph_status" => "1", "id" => $id), "graph_order", "ASC", "", "row");

        if (!empty($compbined_graph)) {
            $today = date('Y-m-d');
            $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $compbined_graph->id, "*", array("module_id" => $this->module_id), "id", "ASC", "", "row");
            $data_get = array();
            if (!empty($resource_data)) {
                $machine_data = $this->SitefunctionIot->get_data_by_id("locations", "location_id", $resource_data->resource_id, "location_name", array(), "", "", "", "row");
                $machine_name = $machine_data->location_name ?? '';
                $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $resource_data->tag_id);
                $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_" . $resource_data->resource_id . "_dashboard LIKE 'tag" . $resource_data->tag_id . "' ");
                $data_get['tag_label'] = !empty($tag_data) ? $machine_name . '-' . $tag_data->tag_type : '';
                if ($rCheck->num_rows() > 0) {
                    $res = $this->db->query("SELECT id,shift_hour,shift_date,tag" . $resource_data->tag_id . " as tag_data,created_at FROM plc_floattable_" . $resource_data->resource_id . "_dashboard WHERE shift_date = '" . $today . "' GROUP BY shift_hour,shift_date");
                    $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                } else {
                    $data_get['tag_data'] = array();
                }
            }
            $compbined_graph->data_list = $data_get;
            // echo "<pre>";print_r($compbined_graph);exit();
        }
        $this->data['graphid'] = $id;
        $this->data['combined_graph'] = $compbined_graph;
        $this->data['resource_list'] = $this->IOTModel->getActiveResourceList($id);
        $this->load->view("dashboard/iot/combined_graph", $this->data);
    }
    public function combinedGraphFilter()
    {
        $resource_id = $this->input->get('resource_id');
        $filter_type = $this->input->get('filter_type');
        $daywisefilter = $this->input->get('daywisefilter');
        $graphid = $this->input->get('graphid');
        $date_range_type = true;
        if ($filter_type == 'hour_wise') {
            $group_by = " GROUP BY mt.shift_hour";
            if ($daywisefilter == '1d') {
                $filterTimeWise = '1d';
                $fromdate = date('Y-m-d H:i:s', strtotime(date('Y-m-d') . ' 00:00:00'));
                $todate = date('Y-m-d H:i:s');
                $date_range_type = false;
                // echo $fromdate;exit();
            } else if ($daywisefilter == '3d') {
                $fromdate = date('Y-m-d', strtotime("-3 days"));
                $todate = date('Y-m-d');
            } else if ($daywisefilter == '7d') {
                $fromdate = date('Y-m-d', strtotime("-7 days"));
                $todate = date('Y-m-d');
            } else if ($daywisefilter == '1') {
                $filterTimeWise = '1';
                $fromdate = date("Y-m-d H:i:s", strtotime('-1 hours'));
                $todate = date('Y-m-d H:i:s');
                $date_range_type = false;
            } else if ($daywisefilter == '3') {
                $filterTimeWise = '3';
                $fromdate = date("Y-m-d H:i:s", strtotime('-3 hours'));
                $todate = date('Y-m-d H:i:s');
                $date_range_type = false;
            } else if ($daywisefilter == '12') {
                $filterTimeWise = '12';
                $fromdate = date("Y-m-d H:i:s", strtotime('-12 hours'));
                $todate = date('Y-m-d H:i:s');
                $date_range_type = false;
            } else {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            }
        } else {
            $fromdate = $this->input->get('fromdate');
            $todate = $this->input->get('todate');

            $todate = date('Y-m-d', strtotime($todate));
            $fromdate = date('Y-m-d', strtotime($fromdate));
            $group_by = " GROUP BY mt.shift_date";
        }
        $date_range_sql = "";
        if ($date_range_type == true) {
            $date_range_sql = " WHERE DATE(mt.created_at) between '" . $fromdate . "' AND '" . $todate . "' " . $group_by;
        } else {
            $date_range_sql = " WHERE mt.created_at between '" . $fromdate . "' AND '" . $todate . "' " . $group_by;
        }
        // echo $date_range_sql;exit();
        if (!empty($resource_id)) {
            $compbined_graph = array();
            if (count($resource_id) > 1) {
                $compbined_graph = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_graph_list", "module_id", $this->module_id, "*", array("graph_status" => "1", "id" => $graphid), "graph_order", "ASC", "", "row");
                $resource_data_list = array();
                foreach ($resource_id as $rkey => $rvalue) {
                    $machine_data = $this->SitefunctionIot->get_data_by_id("locations", "location_id", $rvalue, "location_name", array(), "", "", "", "row");
                    $machine_name = $machine_data->location_name ?? '';
                    $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $graphid, "*", array("resource_id" => $rvalue), "", "", "", "row");
                    $data_get = array();
                    if (!empty($resource_data)) {
                        $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $resource_data->tag_id);
                        $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_" . $resource_data->resource_id . "_dashboard LIKE 'tag" . $resource_data->tag_id . "' ");
                        $data_get['tag_label'] = !empty($tag_data) ? $machine_name . '-' . $tag_data->tag_type : '';
                        if ($rCheck->num_rows() > 0) {
                            if ($filter_type != 'hour_wise') {
                                if ($tag_data->parameter_name == 'analog') {
                                    $tag_selected = ",AVG(mt.tag" . $resource_data->tag_id . ") as tag_data ";
                                } else {
                                    $tag_selected = ",SUM(mt.tag" . $resource_data->tag_id . ") as tag_data ";
                                }
                            } else {
                                $tag_selected = ",mt.tag" . $resource_data->tag_id . " as tag_data ";
                            }
                            $res = $this->db->query("SELECT mt.id,mt.shift_hour,mt.shift_date,mt.created_at" . $tag_selected . " FROM plc_floattable_" . $resource_data->resource_id . "_dashboard AS mt " . $date_range_sql);
                            // echo $this->db->last_query();
                            $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                        } else {
                            $data_get['tag_data'] = array();
                        }
                    }
                    $resource_data_list[$rvalue] = $data_get;


                    /*  if(!empty($resource_data)){
                        foreach ($resource_data as $rrkey => $rr_value) {
                            $tag_data = $this->Sitefunction->getIdWiseData("ank_tags","tag_id",$rr_value->tag_id);
                            $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_".$rr_value->resource_id."_dashboard LIKE 'tag".$rr_value->tag_id."' ");
                            $data_get['tag_label'] = !empty($tag_data) ? $tag_data->tag_type : '';

                            
                            if($rCheck->num_rows() > 0) {
                                if($filter_type != 'hour_wise'){
                                    if($tag_data->parameter_name == 'analog'){
                                        $tag_selected = ",AVG(mt.tag".$rr_value->tag_id.") as tag_data ";
                                    }else{
                                        $tag_selected = ",SUM(mt.tag".$rr_value->tag_id.") as tag_data ";
                                    }
                                }else{
                                    $tag_selected = ",mt.tag".$rr_value->tag_id." as tag_data ";
                                }
                                $res = $this->db->query("SELECT mt.id,mt.shift_hour,mt.shift_date,mt.created_at".$tag_selected." FROM plc_floattable_".$rr_value->resource_id."_dashboard AS mt ".$date_range_sql);
                                $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                            }else{
                                $data_get['tag_data'] = array();
                            }
                            $resource_data[$rrkey]->row_data = $data_get;
                        }
                        $resource_data_list[$rvalue] = $resource_data;
                    }*/
                }
                $compbined_graph->resource_list = $resource_data_list;
            } else {
                $compbined_graph = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_graph_list", "module_id", $this->module_id, "*", array("graph_status" => "1", "id" => $graphid), "graph_order", "ASC", "", "row");

                if (!empty($compbined_graph)) {
                    // $today = date('Y-m-d',strtotime('2022-06-28'));
                    $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $graphid, "*", array("resource_id" => $resource_id[0]), "id", "ASC", "", "row");
                    $data_get = array();

                    if (!empty($resource_data)) {
                        $machine_data = $this->SitefunctionIot->get_data_by_id("locations", "location_id", $resource_data->resource_id, "location_name", array(), "", "", "", "row");
                        $machine_name = $machine_data->location_name ?? '';
                        $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $resource_data->tag_id);
                        $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_" . $resource_data->resource_id . "_dashboard LIKE 'tag" . $resource_data->tag_id . "' ");
                        // echo $this->db->last_query();
                        // echo "<pre>";print_r($rCheck);exit();
                        $data_get['tag_label'] = !empty($tag_data) ? $machine_name . '-' . $tag_data->tag_type : '';
                        if ($rCheck->num_rows() > 0) {
                            if ($filter_type != 'hour_wise') {
                                if ($tag_data->parameter_name == 'analog') {
                                    $tag_selected = ",AVG(mt.tag" . $resource_data->tag_id . ") as tag_data ";
                                } else {
                                    $tag_selected = ",SUM(mt.tag" . $resource_data->tag_id . ") as tag_data ";
                                }
                            } else {
                                $tag_selected = ",mt.tag" . $resource_data->tag_id . " as tag_data ";
                            }
                            $res = $this->db->query("SELECT mt.id,mt.shift_hour,mt.shift_date,mt.created_at" . $tag_selected . " FROM plc_floattable_" . $resource_data->resource_id . "_dashboard AS mt " . $date_range_sql);
                            // echo $this->db->last_query();
                            $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                        } else {
                            $data_get['tag_data'] = array();
                        }
                    }
                    $compbined_graph->data_list = $data_get;
                }
            }
            // echo "<pre>";print_r($compbined_graph);exit();
            echo json_encode($compbined_graph);
            exit();
        }
    }
    // Filter Zoom Graph in IOT Dashboard 
    // Developer : Nilesh Pandit
    public function filterDashboarGraph()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        // get filter all parameter 
        $resource_id = $this->input->get('resource_id');
        $label_id = $this->input->get('label_id');
        $dataType = $this->input->get('dataType');
        $graph_default = $this->input->get('graph_default');
        $graph_type = $this->input->get('graph_type');
        $filter_date = $this->input->get('filter_date'); //today,yesterday
        $limit = $this->input->get('limit');
        $daywisefilter = $this->input->get('daywisefilter');
        $filter_tag = $this->input->get('filter_tag');
        $view_type = $this->input->get('view_type');
        $quarter_table = $this->input->get('quarter_table');
        $todate = "";
        $filterTimeWise = "";
        $group_date = false;
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        // get filter date range formate
        if (isset($filter_date) && $filter_date != '') {
            if ($filter_date == 'today') {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            } else if ($filter_date == 'yesterday') {
                $fromdate = date('Y-m-d', strtotime("-1 days"));
                $todate = date('Y-m-d', strtotime("-1 days"));
            } else {
                if (!empty($view_type) && $view_type == 'future') {
                    $todate = date('Y-m-d', strtotime($filter_date));
                    $fromdate = date('Y-m-d', strtotime($filter_date));

                    $todate = date($todate, strtotime("-30 days"));
                    $fromdate = date($fromdate, strtotime("-30 days"));
                } else {
                    $fromdate = date('Y-m-d', strtotime($filter_date));
                    $todate = date('Y-m-d', strtotime($filter_date));
                }
            }
        } else {
            if (!empty($daywisefilter) && $daywisefilter != '') {
                if ($daywisefilter == '1d') {
                    $fromdate = date('Y-m-d');
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '3d') {
                    $fromdate = date('Y-m-d', strtotime("-3 days"));
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '7d') {
                    $fromdate = date('Y-m-d', strtotime("-7 days"));
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '1') {
                    $filterTimeWise = '1';
                } else if ($daywisefilter == '3') {
                    $filterTimeWise = '3';
                } else if ($daywisefilter == '12') {
                    $filterTimeWise = '12';
                }
            } else {
                $fromdate = $this->input->get('fromdate');
                $todate = $this->input->get('todate');
                if (!empty($fromdate) && !empty($todate)) {
                    if (!empty($view_type) && $view_type == 'future') {
                        $todate =  date('Y-m-d', strtotime($todate . ' - 30 days'));
                        $fromdate =  date('Y-m-d', strtotime($fromdate . ' - 30 days'));
                    } else {
                        $group_date = true;
                        $fromdate = date('Y-m-d', strtotime($fromdate));
                        $todate = date('Y-m-d', strtotime($todate));
                    }
                } else {
                    $fromdate = date('Y-m-d');
                    $todate = date('Y-m-d');
                }
            }
        }
        // check resource id not null and chart label id not null
        if (isset($resource_id) && $resource_id > 0 && isset($label_id) && $label_id > 0 && $dataType != '' && $graph_type != '' && $graph_default != '') {
            // get resource data table
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            if (!empty($quarter_table) && $quarter_table != 'current_q') {
                $table_name_temp = $quarter_table;
            } else {
                if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $resource_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
                }
                // $table_name_temp = "plc_floattable_".$resource_id;
                // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            }
            $graphLabelArray = array();
            // get graph setting 
            $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id, 'asc', $label_id);
            // check graph label and setting not null 
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    $filterselectedTag = array();
                    $data_array_ar = array();
                    if (!empty($filter_tag)) {
                        $ii_counter = 0;
                        foreach ($filter_tag as $fkey => $f_row) {

                            if ($g_row->tag_id != $f_row) {
                                $tagcolumns = "tag" . $f_row;
                                $tagsank = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $f_row);
                                // echo "<pre>";print_r($tagsank);exit();

                                $post = array("table" => $table_name_temp, "select" => $tagcolumns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "200";
                                }
                                // add graph label
                                $filterselectedTag[$fkey]['label'] = !empty($tagsank) && $tagsank->tag_type != '' ? $tagsank->tag_type : $tagcolumns;
                                // add graph data
                                $filterselectedTag[$fkey]['data'] = $this->IOTModel->rowTableData($post);

                                if ($tagsank->parameter_name == 'analog' && $tagsank->tag_classification == 'Sensor') {
                                    $ii_counter++;
                                    $columns_avg_tag = "tag" . $f_row . "_avg";

                                    $post = array("table" => $table_name, "select" => $columns_avg_tag, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                                    if (isset($limit) && $limit == 'all') {
                                        $post['limit'] = "";
                                        $post['x_axis'] = "datetime";
                                    } else {
                                        $post['limit'] = "24";
                                    }
                                    // add graph label
                                    $data_array_ar[$ii_counter]['label'] = !empty($tagsank) && $tagsank->tag_type != '' ? $tagsank->tag_type . ' Avg' : $columns_avg_tag;
                                    // add graph data
                                    $data_array_ar[$ii_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                                } else {
                                    $ii_counter++;
                                    $columns__tag = "tag" . $f_row;
                                    $post = array("table" => $table_name, "select" => $columns__tag, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                                    if (isset($limit) && $limit == 'all') {
                                        $post['limit'] = "";
                                        $post['x_axis'] = "datetime";
                                    } else {
                                        $post['limit'] = "24";
                                    }
                                    $data_array_ar[$ii_counter]['label'] = !empty($tagsank) && $tagsank->tag_type != '' ? $tagsank->tag_type : $columns__tag;
                                    $data_array_ar[$ii_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                                }
                            }
                        }
                    }
                    // echo "<pre>";print_r($data_array_ar);exit();
                    if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor') {
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'tag_id' && $key != 'is_deviation' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }

                        if ($g_row->graph_trend_label_status == '1' && $dataType == 'single') {
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            $postLimit = array("table" => $table_name_temp, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise, "group_date" => $group_date);
                            // select"=>$columns
                            if (isset($limit) && $limit == 'all') {
                                $postLimit['limit'] = "";
                                $postLimit['x_axis'] = "datetime";
                            } else {
                                $postLimit['limit'] = "200";
                            }
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $postLimit['select'] = $tags_data;
                                    $limitArray = $this->IOTModel->rowTableData($postLimit);
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $postLimit['select'] = $columns;
                                    $limitArray = $this->IOTModel->rowTableData($postLimit);
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {

                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;

                            // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");

                            $post = array("table" => $table_name_temp, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "200";
                            }
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->rowTableData($post);
                            // echo $this->db->last_query();exit();
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['tagList'] = $filterselectedTag;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'multiple') {
                            $i_counter++;
                            $columns_avg = "tag" . $g_row->tag_id . "_avg";
                            $columns_max = "tag" . $g_row->tag_id . "_max";
                            $columns_min = "tag" . $g_row->tag_id . "_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;

                            $post = array("table" => $table_name, "select" => $columns_avg, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }
                            $data_array[1]['data'] = $this->IOTModel->dashboardTableData($post);
                            // $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_avg,"multiple","24",$todate,"dashboard");
                            // echo $this->db->last_query();exit();
                            // echo "<pre>";print_r($graphLabelArray[$i_counter]['data']);exit();
                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Max' : $columns_max;
                            // $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");

                            $post = array("table" => $table_name, "select" => $columns_max, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }
                            $data_array[2]['data'] = $this->IOTModel->dashboardTableData($post);

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Min' : $columns_min;
                            // $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");

                            $post = array("table" => $table_name, "select" => $columns_min, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }
                            $data_array[3]['data'] = $this->IOTModel->dashboardTableData($post);

                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tagList'] = $data_array_ar;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual') {
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'tag_id' && $key != 'is_deviation' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags'  && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'single') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id . "_avg";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");

                            $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tagList'] = $data_array_ar;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {
                        if ($g_row->graph_trend_label_status == '1' && $dataType == 'single' && $graph_default == 'graph1') {

                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            $postLimit = array("table" => $table_name_temp, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            // select"=>$columns
                            if (isset($limit) && $limit == 'all') {
                                $postLimit['limit'] = "";
                                $postLimit['x_axis'] = "datetime";
                            } else {
                                $postLimit['limit'] = "200";
                            }
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $postLimit['select'] = $tags_data;
                                    $limitArray = $this->IOTModel->rowTableData($postLimit);
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $postLimit['select'] = $columns;
                                    $limitArray = $this->IOTModel->rowTableData($postLimit);
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                            // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");

                            $post = array("table" => $table_name_temp, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "200";
                            }
                            // echo "<pre>";print_r($post);exit();
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->rowTableData($post);

                            // echo $this->db->last_query();exit();
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tagList'] = $filterselectedTag;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'single' && $graph_default == 'graph2') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }

                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                            // echo $this->db->last_query();
                            // echo "<pre>";print_r($graphLabelArray[$i_counter]['data']);exit();
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tagList'] = $data_array_ar;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'single') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");

                            $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);
                            if (isset($limit) && $limit == 'all') {
                                $post['limit'] = "";
                                $post['x_axis'] = "datetime";
                            } else {
                                $post['limit'] = "24";
                            }
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tagList'] = $data_array_ar;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
            $data_array = array();
            if ($graph_default == 'graph2') {
                $data_array['graph_trend_second_type'] = $graph_type;
            } else {
                $data_array['graph_trend_type'] = $graph_type;
            }
            $this->Sitefunction->updateData("ank_tags_graph_label", "label_id", $label_id, $data_array);
            // return graph data resource wise as json formate
            echo json_encode($graphLabelArray);
            exit();
        }
    }
    public function functionBooleanKPI($resource_id = 0, $group_id = 0)
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $kpiLabelArray = array();
        if ($resource_id > 0) {
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $boolean_label = $this->IOTModel->getBooleanKpiGroupWise($resource_id, $group_id);
            if (!empty($boolean_label) && $boolean_label != false) {
                foreach ($boolean_label as $bkey => $brow) {
                    $kpi_resize = !empty($brow->kpi_resize) ? $brow->kpi_resize : '';
                    $tag_link = !empty($brow->tag_link) ? $brow->tag_link : '';
                    $tags = 'tag' . $brow->tag_id;
                    $alias_val = $this->Sitefunction->getIdWiseDataAllData("tbl_boolean_tag_alias", "tag_id", $brow->tag_id);
                    $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags);
                    $lastAliasVal = $this->IOTModel->getLastAliashVal($brow->tag_id, $last_row_val);
                    $kpiLabelArray[$bkey]['col'] = !empty($brow->tag_dashboard) ? $brow->tag_dashboard : $brow->tag_type;
                    if (!empty($lastAliasVal) && $lastAliasVal != false) {
                        $kpiLabelArray[$bkey]['val'] = $lastAliasVal->alias_value;
                    } else {
                        $kpiLabelArray[$bkey]['val'] = 'N/A';
                    }
                    $kpiLabelArray[$bkey]['kpi_resize'] = $kpi_resize;
                    $kpiLabelArray[$bkey]['tag_link'] = $tag_link;
                }
            }
        }
        return $kpiLabelArray;
    }

    public function kpiLabelList($resource_id = 0, $group_id = 0, $todate = '')
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        if ($todate == '') {
            $todate = date('Y-m-d');
        }
        $kpiLabelArray = array();
        if ($resource_id > 0) {
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";

            $kpi_label = $this->IOTModel->getgroupWiseKpi($resource_id, $group_id);
            // echo $this->db->last_query();exit();
            // echo "<pre>";print_r($kpi_label);exit();
            if (!empty($kpi_label)) {
                $j_counter = 0;
                foreach ($kpi_label as $key => $value) {
                    $tags = !empty($value->tags) ? 'tag' . $value->tags : '';
                    $kpi_resize = !empty($value->kpi_resize) ? $value->kpi_resize : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $label_limit = !empty($value->label_limit) ? (int)$value->label_limit : 0;
                    $label_limit_max = !empty($value->label_limit_max) ? (int)$value->label_limit_max : 0;
                    $lowar_limit = !empty($value->lowar_limit) ? (float)$value->lowar_limit : 0;
                    $uppar_limit = !empty($value->uppar_limit) ? (float)$value->uppar_limit : 0;
                    if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if ($value->tag_max_status == '1') {
                            $columns = "tag" . $value->tag_id . "_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_max;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if ($value->tag_min_status == '1') {
                            $columns = "tag" . $value->tag_id . "_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_min;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $j_counter++;
                            $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                            $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                            $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                            if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                $last_row_val = 0;
                                if (!empty($tags) && $tags != '') {
                                    $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags, $todate);
                                } else {
                                    $last_row_val = $lastValue;
                                }
                                $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                            } else {
                                $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                            }
                        }
                    }
                }
                // if($group_id == 31){
                //     exit();
                // }
            }
        }
        return $kpiLabelArray;
    }
    public function booleankpiLabelList($resource_id = 0, $group_id = 0, $todate = "")
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $dataArray = array();
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        if (!$resource_id && !$group_id) {
            return false;
        }
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
            $table_name_temp = "plc_floattable_" . $resource_id;
        } else {
            $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
        }
        // $table_name_temp = "plc_floattable_".$resource_id;
        // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
        $data_list = $this->IOTModel->getBooleanKpi($resource_id, $group_id);
        if (!$data_list) {
            return false;
        }
        foreach ($data_list as $key => $value) {
            $columns = "tag" . $value->tag_id;
            $tag_operator = $value->operator_type;
            $boolean_val = $value->kpi_value;
            $background_color = "#FFFFFF";
            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
            if ($lastValue >= 0 && !empty($boolean_val) && !empty($tag_operator)) {
                if ($tag_operator == '=') {
                    if ($lastValue == $boolean_val) {
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                        $background_color = $value->if_color;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '!=') {
                    if ($lastValue != $boolean_val) {
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '<=') {
                    if ($lastValue <= $boolean_val) {
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                if ($tag_operator == '>=') {
                    if ($lastValue >= $boolean_val) {
                        $background_color = $value->if_color;
                        $dataArray[$key]['kpi_value'] = $value->if_value;
                    } else {
                        $dataArray[$key]['kpi_value'] = $value->else_kpi_value;
                        $background_color = $value->else_color;
                    }
                }
                $dataArray[$key]['kpi_label'] = $value->kpi_label;
                $dataArray[$key]['tag_color'] = $background_color;
            }
        }
        return $dataArray;
    }
    public function booleanKPILabelNew($resource_id = 0, $group_id = 0, $todate = '')
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $dataArray = array();
        if ($todate == '') {
            $todate = date('Y-m-d');
        }
        if (!empty($resource_id) && !empty($group_id)) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_row = "plc_floattable_" . $resource_id;
            } else {
                $table_row = "plc_floattable_" . $resource_id . "_countbool";
            }
            $data_list = $this->IOTModel->getBooleanKpiLabelNew($resource_id, $group_id);
            // echo "<pre>";print_r($data_list);exit();
            if (!empty($data_list)) {
                foreach ($data_list as $key => $row) {
                    $kpi_type = $row->kpi_type;
                    $kpi_tag = 'tag' . $row->tag_id;
                    $operator_type = !empty($row->tag_formula) ? $row->tag_formula : 'sum';
                    $select_list = '';
                    if ($operator_type == 'avg') {
                        $select_list  = "ROUND(AVG(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'min') {
                        $select_list  = "ROUND(MIN(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'max') {
                        $select_list  = "ROUND(MAX(" . $kpi_tag . "),2) as total";
                    } else if ($operator_type == 'count') {
                        $select_list  = "ROUND(COUNT(" . $kpi_tag . "),2) as total";
                    } else {
                        $select_list  = "ROUND(SUM(" . $kpi_tag . "),2) as total";
                    }
                    // echo $select_list;exit();
                    $where_array = '';
                    if ($kpi_type == 'current_day') {
                        $where_array = " where date(created_at) = '" . $todate . "'";
                    } else if ($kpi_type == 'current_hour') {
                        $hour = date('H');
                        $where_array = " where hour(created_at) = '" . $hour . "' and date(created_at) = '" . $todate . "'";
                    } else {
                        $currenttime = date('H') . ':00:00';
                        $orwhere = "select * from tbl_shift where company_id = " . $this->company_id . " and start_time < '" . $currenttime . "' and  end_time > '" . $currenttime . "'";
                        $rowResult = $this->db->query($orwhere)->row();
                        if (!empty($rowResult)) {
                            $starttime = $rowResult->start_time;
                            $endtime = $rowResult->end_time;
                            $where_array = " where time(created_at) between  '" . $starttime . "' and '" . $endtime . "' and date(created_at) = '" . $todate . "'";
                        }
                    }
                    $sql_query_list = "select " . $select_list . " from " . $table_row . $where_array;
                    // echo $sql_query_list;exit();
                    $sumResult = $this->db->query($sql_query_list);
                    // echo $this->db->last_query();exit();
                    $dataArray[$key]['kpi_label'] = $row->display_label;
                    $dataArray[$key]['kpi_val'] = !empty($sumResult) ? $sumResult->row()->total : 0;
                }
            }
            // echo "<pre>";print_r($dataArray);exit();
        }
        return $dataArray;
    }
    public function spcKpiList($resource_id = 0, $group_id = 0, $todate = "")
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $dataArray = array();
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        if (!empty($resource_id) && !empty($group_id)) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            $data_list = $this->IOTModel->getSPCKpiList($resource_id, $group_id);
            if (!empty($data_list) && $data_list != false) {
                foreach ($data_list as $key => $value) {
                    $dataArray[$key]['label'] = !empty($value->spc_label) ? $value->spc_label : '';
                    $columns = "tag" . $value->tag_id . "_dev"; //tag202_dev
                    $columns_mean = "tag" . $value->tag_id . "_avg"; //tag202_avg
                    $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $value->tag_id);
                    $sd = $this->IOTModel->getSDRoute($table_name, $columns, $todate, $todate);
                    $mean = $this->IOTModel->getMEAN($table_name, $columns_mean, $todate, $todate);

                    $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0);
                    $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
                    $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
                    $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

                    $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
                    $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
                    $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
                    $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

                    if ($value->report_form_type == 'cp') {
                        $dataArray[$key]['kpi_value'] = $cp_value;
                    } else if ($value->report_form_type == 'cpk_u') {
                        $dataArray[$key]['kpi_value'] = $cpk_u_value;
                    } else if ($value->report_form_type == 'cpk_l') {
                        $dataArray[$key]['kpi_value'] = $cpk_l_value;
                    } else if ($value->report_form_type == 'cpk_a') {
                        $dataArray[$key]['kpi_value'] = $cpk_a_value;
                    }
                }
            }
            // echo "<pre>";print_r($dataArray);exit();
        }
        return $dataArray;
    }
    public function gaugeLabelList($resource_id = 0, $group_id = 0, $todate = "")
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        $gaugeChartLabel = array();
        if ($resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $gauge_label = $this->IOTModel->gaugeChartLabel($resource_id, $group_id);
            if ($group_id == 29) {
                // echo "<pre>";print_r($gauge_label);exit();
            }
            if (!empty($gauge_label)) {
                $g_counter = 0;
                foreach ($gauge_label as $key => $value) {
                    $is_live = !empty($value->is_live) ? $value->is_live : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_max_status == '1') {
                            $columns = "tag" . $value->tag_id . "_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_max;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_min_status == '1') {
                            $columns = "tag" . $value->tag_id . "_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_min;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns, $todate);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = !empty($lastValue) ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {

                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return $gaugeChartLabel;
    }
    public function chartLabelList($resource_id = 0, $group_id = 0, $todate)
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $graphLabelArray = array();
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        // $todate = date('Y-m-d',strtotime('-1 days'));
        if ($resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graph_label = $this->IOTModel->iotChartLabel($resource_id, $group_id);
            // echo "<pre>";print_r($graph_label);exit();
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    $is_live = !empty($g_row->is_live) ? $g_row->is_live : '';
                    $tag_link = !empty($g_row->tag_link) ? $g_row->tag_link : '';
                    if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor') {
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'tags' && $key != 'linespeed_limit' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);

                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            // echo "<pre>";print_r($controlLimit);exit();
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                // else{
                                //     $lower_limit = $controlLimit->limit1;
                                //     $upper_limit = $controlLimit->limit2;
                                //     $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                //     if(!empty($limitArray)){
                                //         $dataArray_min = array();
                                //         $dataArray_max = array();
                                //         foreach ($limitArray as $limit_key => $limit_row) {
                                //             $var_data = (float)$limit_row->tdata;
                                //             $per_val_min = ($var_data * $lower_limit / 100);
                                //             $per_val_max = ($var_data * $upper_limit / 100);
                                //             $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                //             $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                //         }
                                //         $control_limit_temp[0]['label'] = 'Limit Min';
                                //         $control_limit_temp[0]['value'] = $dataArray_min;
                                //         $control_limit_temp[1]['label'] = 'Limit Max';
                                //         $control_limit_temp[1]['value'] = $dataArray_max;
                                //     }
                                // }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }

                            // echo "<pre>";print_r($controlLimit);exit();

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                            // echo "<pre>";print_r($graphLabelArray);exit();

                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $i_counter++;
                            $columns_avg = "tag" . $g_row->tag_id . "_avg";
                            $columns_max = "tag" . $g_row->tag_id . "_max";
                            $columns_min = "tag" . $g_row->tag_id . "_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                            $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");

                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Max' : $columns_max;
                            $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_max, "multiple", "24", $todate, "dashboard");

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Min' : $columns_min;
                            $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_min, "multiple", "24", $todate, "dashboard");

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual') {
                        // echo "<pre>";print_r($alalog_control_limit);exit();
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'tags' && $key != 'islinespeed' && $key != 'linespeed_limit' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id . "_avg";

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    // $lower_limit = $controlLimit->limit1;
                                    // $upper_limit = $controlLimit->limit2;
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    // if(!empty($limitArray)){
                                    //     $dataArray_min = array();
                                    //     $dataArray_max = array();
                                    //     foreach ($limitArray as $limit_key => $limit_row) {
                                    //         $var_data = (float)$limit_row->tdata;
                                    //         $per_val_min = ($var_data * $lower_limit / 100);
                                    //         $per_val_max = ($var_data * $upper_limit / 100);
                                    //         $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                    //         $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                    //     }
                                    //     $control_limit_temp[0]['label'] = 'Limit Min';
                                    //     $control_limit_temp[0]['value'] = $dataArray_min;
                                    //     $control_limit_temp[1]['label'] = 'Limit Max';
                                    //     $control_limit_temp[1]['value'] = $dataArray_max;
                                    // }
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }

                            // echo "<pre>";print_r($controlLimit);exit();
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
        }
        return $graphLabelArray;
    }
    public function functionGetUnitGraph($resource_id = 0, $group_id = 0, $todate = "")
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        if ($todate == '') {
            $todate = date('Y-m-d');
        }
        $dataArray = array();
        if ($resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graphList = $this->IOTModel->getUnitGraphList($group_id, $resource_id);
            if (!empty($graphList) && $graphList != false) {
                foreach ($graphList as $gkey => $grow) {
                    $tag1 = !empty($grow->tag1) ? 'tag' . $grow->tag1 : '';
                    $tag2 = !empty($grow->tag2) ? 'tag' . $grow->tag2 : '';
                    $operator_type = !empty($grow->operator_type) ? $grow->operator_type : 'division';
                    $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $grow->tag1);
                    $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $grow->tag2);
                    $dataArray[$gkey]['id'] = $grow->id;
                    $dataArray[$gkey]['graph_title'] = !empty($grow->graph_label) ? $grow->graph_label : '';
                    $dataArray[$gkey]['columns_label'] = !empty($grow->legend_label) ? $grow->legend_label : '';
                    $dataArray[$gkey]['dataList'] =  $this->IOTModel->getUnitGraphDataList($table_name, $tag1, $tag2, $todate, $todate, $operator_type);
                }
            }
        }
        return $dataArray;
    }
    public function functionGetUnitKPI($resource_id = 0, $group_id = 0, $todate = "")
    {
        if ($todate == '') {
            $todate = date('Y-m-d');
        }
        $dataArray = array();
        if ($resource_id > 0) {
            $table_name = "plc_floattable_" . $resource_id;
            $graphList = $this->IOTModel->getUnitGraphList($group_id, $resource_id, "kpi");
            if (!empty($graphList) && $graphList != false) {
                foreach ($graphList as $gkey => $grow) {
                    $tag1 = !empty($grow->tag1) ? 'tag' . $grow->tag1 : '';
                    $tag2 = !empty($grow->tag2) ? 'tag' . $grow->tag2 : '';
                    $operator_type = !empty($grow->operator_type) ? $grow->operator_type : 'division';
                    $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $grow->tag1);
                    $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $grow->tag2);
                    $dataArray[$gkey]['id'] = $grow->id;
                    $dataArray[$gkey]['kpi_label'] = !empty($grow->graph_label) ? $grow->graph_label : '';
                    $dataArray[$gkey]['kpi_data'] =  $this->IOTModel->getUnitKPIDataList($table_name, $tag1, $tag2, $todate, $todate, $operator_type);
                }
            }
        }
        // echo "<pre>";print_r($dataArray);exit();
        return $dataArray;
    }
    public function unitGraphZoom()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $dataArray = array();
        $id = $this->input->get('id');
        $resource_id = $this->input->get('resource_id');
        if (!empty($id) && !empty($resource_id)) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $todate = date("Y-m-d");
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $dataArray['locationList'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
            $graphdata = $this->Sitefunction->getIdWiseData("tbl_unit_economics_graphs", "id", $id);
            if (!empty($graphdata) && $graphdata != false) {
                $tag1 = !empty($graphdata->tag1) ? 'tag' . $graphdata->tag1 : '';
                $tag2 = !empty($graphdata->tag2) ? 'tag' . $graphdata->tag2 : '';
                $operator_type = !empty($graphdata->operator_type) ? $graphdata->operator_type : 'division';
                $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $graphdata->tag1);
                $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $graphdata->tag2);
                $dataArray['id'] = $graphdata->id;
                $dataArray['resource_id'] = $resource_id;
                $dataArray['graph_title'] = !empty($graphdata->graph_label) ? $graphdata->graph_label : '';
                $dataArray['columns_label'] = !empty($graphdata->legend_label) ? $graphdata->legend_label : '';
                $dataArray['dataList'] =  $this->IOTModel->getUnitGraphDataList($table_name, $tag1, $tag2, $todate, $todate, $operator_type);
            }
        }
        $this->load->view('dashboard/iot/unit_graph_zoom', $dataArray);
    }
    public function filterUnitGraph()
    {
        $dataArray = array();
        $graph_id = $this->input->get('graph_id');
        $resource_id = $this->input->get('resource_id');

        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        if (!empty($fromdate) && !empty($todate)) {
            $todate = date("Y-m-d", strtotime($todate));
            $fromdate = date("Y-m-d", strtotime($fromdate));
        } else if (!empty($fromdate) && empty($todate)) {
            $todate = date("Y-m-d", strtotime($fromdate));
            $fromdate = date("Y-m-d", strtotime($fromdate));
        } else {
            $todate = date("Y-m-d");
            $fromdate = date("Y-m-d");
        }

        if (!empty($graph_id) && !empty($resource_id)) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graphdata = $this->Sitefunction->getIdWiseData("tbl_unit_economics_graphs", "id", $graph_id);
            if (!empty($graphdata) && $graphdata != false) {
                $tag1 = !empty($graphdata->tag1) ? 'tag' . $graphdata->tag1 : '';
                $tag2 = !empty($graphdata->tag2) ? 'tag' . $graphdata->tag2 : '';
                $operator_type = !empty($graphdata->operator_type) ? $graphdata->operator_type : 'division';
                $tag1Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $graphdata->tag1);
                $tag2Title = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $graphdata->tag2);
                $dataArray['id'] = $graphdata->id;
                $dataArray['graph_title'] = !empty($graphdata->graph_label) ? $graphdata->graph_label : '';
                $dataArray['columns_label'] = !empty($graphdata->legend_label) ? $graphdata->legend_label : '';
                $dataArray['dataList'] =  $this->IOTModel->getUnitGraphDataList($table_name, $tag1, $tag2, $fromdate, $todate, $operator_type);
                // echo $this->db->last_query();exit;
            }
        }
        echo json_encode($dataArray);
        exit();
    }
    public function groupCharList($resource_id = 0, $group_id = 0, $todate = "")
    {
        $graphLabelArray = array();
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        if ($resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graph_label = $this->IOTModel->groupChartList($resource_id, $group_id);
            // echo "<pre>";print_r($graph_label);exit();
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    if ($g_row->tags_ids != "") {
                        $tag_ids = explode(",", $g_row->tags_ids);
                        if (!empty($tag_ids)) {
                            if (!empty($g_row->graph_type) && $g_row->graph_type == 'row') {
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag" . $ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table" => $table_name_temp, "select" => $column_name, "graph_type" => "multiple", "limit" => "", "fromdate" => $todate, "todate" => $todate);
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                if (!empty($g_row->limit_min) && !empty($g_row->limit_max)) {
                                    $analog_array[0]['label'] = 'Limit Min';
                                    $analog_array[0]['value'] = $g_row->limit_min;
                                    $analog_array[1]['label'] = 'Limit Max';
                                    $analog_array[1]['value'] = $g_row->limit_max;
                                }
                                $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphLabelArray[$g_key]['limit'] = $analog_array;
                            } else {
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                // $todate = date('Y-m-d',strtotime('2021-09-14'));
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag" . $ids . "_avg";
                                    $columns_max = "tag" . $ids . "_max";
                                    $columns_min = "tag" . $ids . "_min";



                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                                }
                                if (isset($g_row->target_status) && $g_row->target_status == 1) {
                                    $columns_Target = "Target";
                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = "Target";
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_Target, "multiple", "24", $todate, "dashboard");
                                }
                                if (!empty($g_row->limit_min) && !empty($g_row->limit_max)) {
                                    $analog_array[0]['label'] = 'Limit Min';
                                    $analog_array[0]['value'] = $g_row->limit_min;
                                    $analog_array[1]['label'] = 'Limit Max';
                                    $analog_array[1]['value'] = $g_row->limit_max;
                                }
                                $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphLabelArray[$g_key]['limit'] = $analog_array;
                            }
                        }
                    }
                }
            }
        }
        return $graphLabelArray;
    }
    public function complexKpiList($resource_id = 0, $group_id = 0, $todate = "")
    {
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        $complexKpi = array();
        if ($resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            $complex_kpi = $this->IOTModel->getComplexKpi($resource_id, $this->module_id, $group_id);
            if (!empty($complex_kpi)) {
                $sql = "SELECT * FROM " . $table_name_temp;
                // $k_count = count($complex_kpi);
                $jk_count = 0;
                $kpi_lbl = "";
                $kpi_val = "";
                $kpi_else_val = "";
                foreach ($complex_kpi as $kkey => $krow) {
                    $kpi_lbl = $krow->tag_disp_label;
                    $kpi_val = $krow->tag_disp_val;
                    $kpi_else_val = $krow->tag_disp_else_val;
                    // $k_count--;
                    $columnName = 'tag' . $krow->tag_id;
                    if ($jk_count == 0) {
                        $sql .= " WHERE " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    } else {
                        $sql .= " AND " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    }
                    $jk_count++;
                }
                $result = $this->db->query($sql);
                if ($result->num_rows() > 0) {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_val;
                } else {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_else_val;
                }
            }
        }
        return $complexKpi;
    }
    public function formulaBaseKPI($resource_id, $group_id, $todate = "")
    {
        if ($todate == "") {
            $todate = date('Y-m-d');
        }
        $labelList = $this->IOTModel->getFormulaBaseKPILabel($resource_id, $group_id);
        $dataArray = array();
        if (!empty($labelList)) {
            $table_name = "plc_floattable_" . $resource_id . "_countbool";
            // echo "<pre>";print_r($labelList);exit();
            foreach ($labelList as $key => $lb_row) {
                $formula_total = 0;
                $actual_production_tag = $lb_row->actual_production_tag;
                $ideal_production_tag = $lb_row->ideal_production_tag;
                $kpi_type = $lb_row->kpi_type;
                $dataArray[$key]['kpi_label'] = $lb_row->kpi_label;
                if ($kpi_type == 'performance') {
                    $formula_total = $this->IOTModel->performanceFormula($table_name, $actual_production_tag, $ideal_production_tag);
                }
                if ($kpi_type == 'availablity') {
                    $formula_total = $this->IOTModel->availablityFormula($table_name, $actual_production_tag, $resource_id);
                }
                if ($kpi_type == 'quality') {
                    $formula_total = $this->IOTModel->qualityFormula($table_name, $actual_production_tag, $resource_id);
                }
                if ($kpi_type == 'oee') {
                    $formula_total = $this->IOTModel->oeeFormula($table_name, $resource_id, $group_id);
                }
                if ($kpi_type == 'downtime') {
                    $formula_total = $this->IOTModel->downtimeFormula($table_name, $resource_id);
                }
                $dataArray[$key]['kpi_value'] = $formula_total;
            }
        }
        return $dataArray;
        // echo "<pre>";print_r($dataArray);exit();

    }
    public function limitGraphList($resource_id = 0, $group_id = 0, $todate = "")
    {
        $limitgraph = array();
        if ($resource_id > 0) {
            if ($todate == "") {
                $todate = date('Y-m-d');
            }
            // $todate = date('Y-m-d',strtotime('2021-09-14'));
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";

            $limit_graph = $this->IOTModel->getLimitGraphLabel($resource_id, $group_id);
            if (!empty($limit_graph) && $limit_graph != false) {
                $post = array('table' => $table_name, 'graph_type' => '', 'select' => 'limit_count', 'fromdate' => $todate, 'todate' => $todate);
                $limitgraph['label_id'] = $limit_graph->id;
                $limitgraph['label'] = $limit_graph->graph_label;
                $limitgraph['data'] = $this->IOTModel->getLimitGraphData($post);
            }
            // echo "<pre>";print_r($limitgraph);exit();
        }
        return $limitgraph;
    }
    public function limitGraphFilter()
    {
        $limitgraph = array();
        $resource_id = $this->input->get('resource_id');
        $group_id = $this->input->get('group_id');
        $fromdate = $this->input->get('fromdate');
        $label_id = $this->input->get('label_id');
        if ($resource_id > 0) {
            // $todate = date('Y-m-d');
            $todate = date('Y-m-d', strtotime($fromdate));
            // $todate = date('Y-m-d',strtotime('2021-09-14'));
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            $limit_graph = $this->IOTModel->getLimitGraphLabel($resource_id, $group_id, $label_id);
            if (!empty($limit_graph) && $limit_graph != false) {
                $post = array('table' => $table_name, 'graph_type' => '', 'select' => 'limit_count', 'fromdate' => $todate, 'todate' => $todate);
                $limitgraph['label_id'] = $limit_graph->id;
                $limitgraph['label'] = $limit_graph->graph_label;
                $limitgraph['data'] = $this->IOTModel->getLimitGraphData($post);
            }
        }
        echo json_encode($limitgraph);
        exit();
    }
    public function filterCombinedGraph()
    {
        $graphLabelArray = array();
        $resource_id = $this->input->get('resource_id');
        $chart_id = $this->input->get('chart_id');
        $group_id = $this->input->get('group_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $limit = $this->input->get('limit');
        if (!empty($fromdate) && !empty($todate)) {
            $fromdate = date('Y-m-d', strtotime($fromdate));
            $todate = date('Y-m-d', strtotime($todate));
        } else {
            if (!empty($fromdate)) {
                $fromdate = date('Y-m-d', strtotime($fromdate));
                $todate = date('Y-m-d', strtotime($fromdate));
            } else {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            }
        }
        // $fromdate = date('Y-m-d',strtotime('2021-11-10'));
        // $todate = date('Y-m-d',strtotime('2021-11-10'));
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if ($chart_id && $resource_id) {
            if ($resource_id > 0) {
                if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $resource_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
                }
                // $table_name_temp = "plc_floattable_".$resource_id;
                // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
                $table_name = "plc_floattable_" . $resource_id . "_dashboard";
                $graph_label = $this->IOTModel->groupChartList($resource_id, $group_id, $chart_id);
                // echo "<pre>";print_r($graph_label);exit();
                if (!empty($graph_label)) {
                    $i_counter = 0;
                    foreach ($graph_label as $g_key => $g_row) {
                        if ($g_row->tags_ids != "") {
                            $tag_ids = explode(",", $g_row->tags_ids);

                            if (!empty($tag_ids)) {
                                if (!empty($g_row->graph_type) && $g_row->graph_type == 'row') {
                                    $array_data = array();
                                    $analog_array = array();
                                    foreach ($tag_ids as $key_id => $ids) {
                                        $i_counter++;
                                        $column_name = "tag" . $ids;
                                        $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                        $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                        $post = array(
                                            "table" => $table_name_temp,
                                            "select" => $column_name,
                                            "graph_type" => "multiple",
                                            "limit" => "",
                                            "x_axis" => "datetime",
                                            "fromdate" => $fromdate,
                                            "todate" => $todate
                                        );
                                        // ,"x_axis"=>"datetime"
                                        $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                    }
                                    // echo "<pre>";print_r($array_data);exit();
                                    $analog_array[0]['label'] = 'Limit Min';
                                    $analog_array[0]['value'] = $g_row->limit_min;
                                    $analog_array[1]['label'] = 'Limit Max';
                                    $analog_array[1]['value'] = $g_row->limit_max;
                                    $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                    $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                    $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                    $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                    $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                    $graphLabelArray[$g_key]['limit'] = $analog_array;
                                } else {
                                    $array_data = array();
                                    $analog_array = array();
                                    $iik_counter = 0;
                                    // $todate = date('Y-m-d',strtotime('2021-09-14'));
                                    foreach ($tag_ids as $key_id => $ids) {
                                        $columns_avg = "tag" . $ids . "_avg";
                                        $columns_max = "tag" . $ids . "_max";
                                        $columns_min = "tag" . $ids . "_min";
                                        $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                        $iik_counter++;
                                        $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                        $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                                        // $iik_counter++;
                                        // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                                        // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");
                                        // $iik_counter++;
                                        // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                                        // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                                    }
                                    if (isset($g_row->target_status) && $g_row->target_status == 1) {
                                        $columns_Target = "Target";
                                        $iik_counter++;
                                        $array_data[$iik_counter]['label'] = "Target";
                                        $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_Target, "multiple", "24", $todate, "dashboard");
                                    }
                                    $analog_array[0]['label'] = 'Limit Min';
                                    $analog_array[0]['value'] = $g_row->limit_min;
                                    $analog_array[1]['label'] = 'Limit Max';
                                    $analog_array[1]['value'] = $g_row->limit_max;
                                    $graphLabelArray[$g_key]['graph_label'] = $g_row->chart_title;
                                    $graphLabelArray[$g_key]['second_scale'] = $g_row->second_scale;
                                    $graphLabelArray[$g_key]['dataArray'] = $array_data;
                                    $graphLabelArray[$g_key]['chart_id'] = $g_row->chart_id;
                                    $graphLabelArray[$g_key]['group_id'] = $g_row->group_id;
                                    $graphLabelArray[$g_key]['limit'] = $analog_array;
                                }
                            }
                        }
                    }
                }
            }
        }
        echo json_encode($graphLabelArray);
        exit();
    }
    // graph zoom view
    // devloper : Nilesh Pandit
    public function allTypeGraphFilter()
    {
        $graphArray = array();
        $graphLabelArray = array();
        $resource_id = $this->input->get("resource_id");
        $chart_id = $this->input->get("chart_id");
        $label_id = $this->input->get('label_id');
        $group_id = $this->input->get("group_id");
        $type = $this->input->get("type");
        $graph_default = $this->input->get("graph_default");
        $graph_name = $this->input->get("graph_name");
        $dataType = $this->input->get("dataType");
        $graph_type = $this->input->get("graph_type");
        $view_type = $this->input->get("view_type");
        if (isset($view_type) && $view_type == 'futureview') {
            // $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
            $fromdate = date('Y-m-d', strtotime("-30 days"));
        } else {
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }

        $limit = 'all';
        $dashboard_shift_view = false;
        $view_filter_option = false;
        $futur_view = false;
        // get locaiton data
        $locationList = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        // get locaiton wise tag list
        $tag_list = $this->Sitefunction->getIdWiseDataAllData("ank_tags", "resource_id", $resource_id);
        // get counter tag list 
        $counter_tag = $this->IOTModel->getTagList($resource_id);
        // check graph type to get multiple axis graph or single axis graph data
        if ($type == "groupGraph" && $resource_id > 0 && $chart_id > 0) {
            $graph_default = "group_chart";
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            // get location table name
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // get graph configration 
            $graph_label = $this->IOTModel->groupChartList($resource_id, $group_id, $chart_id);
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {
                    if ($g_row->tags_ids != "") {
                        $tag_ids = explode(",", $g_row->tags_ids);

                        if (!empty($tag_ids)) {
                            if (!empty($g_row->graph_type) && $g_row->graph_type == 'row') {
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag" . $ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table" => $table_name_temp, "select" => $column_name, "graph_type" => "multiple", "limit" => "", "fromdate" => $todate, "todate" => $todate, "x_axis" => "datetime");
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $g_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $g_row->limit_max;
                                $graphArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphArray[$g_key]['dataArray'] = $array_data;
                                $graphArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphArray[$g_key]['limit'] = $analog_array;
                            } else {
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                // $todate = date('Y-m-d',strtotime('2021-09-14'));
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag" . $ids . "_avg";
                                    $columns_max = "tag" . $ids . "_max";
                                    $columns_min = "tag" . $ids . "_min";
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);

                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $g_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $g_row->limit_max;
                                $graphArray[$g_key]['graph_label'] = $g_row->chart_title;
                                $graphArray[$g_key]['second_scale'] = $g_row->second_scale;
                                $graphArray[$g_key]['dataArray'] = $array_data;
                                $graphArray[$g_key]['chart_id'] = $g_row->chart_id;
                                $graphArray[$g_key]['group_id'] = $g_row->group_id;
                                $graphArray[$g_key]['limit'] = $analog_array;
                            }
                        }
                    }
                }
            }
            // echo "<pre>";print_r($graphArray);exit();
        } else {
            if (isset($resource_id) && $resource_id > 0 && isset($label_id) && $label_id > 0 && $dataType != '' && $graph_type != '' && $graph_default != '' && $graph_name != '') {
                $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
                // get location table 
                if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $resource_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
                }
                $table_name = "plc_floattable_" . $resource_id . "_dashboard";
                // $table_name_temp = "plc_floattable_".$resource_id;
                // get graph configration
                $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id, 'asc', $label_id);
                if (!empty($graph_label)) {
                    $i_counter = 0;
                    foreach ($graph_label as $g_key => $g_row) {
                        $remark_col = "remark";
                        $post = array("table" => $table_name, "select" => $remark_col, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);
                        if (isset($limit) && $limit == 'all') {
                            $post['limit'] = "";
                            $post['x_axis'] = "datetime";
                        } else {
                            $post['limit'] = "24";
                        }
                        // get data from the location table
                        $remark_data['data'] = $this->IOTModel->dashboardTableData($post);
                        $remark_data['label'] = 'Remark';
                        if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor') {
                            $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit = array();
                            // check analog control limit 
                            if (!empty($alalog_control_limit)) {
                                $j_counter = 0;
                                foreach ($alalog_control_limit as $key => $value) {
                                    if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'tags' && $key != 'linespeed_limit' && !is_null($value)) {
                                        if (!empty($value) && $value != '') {
                                            $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                            $control_limit[$j_counter]['value'] = $value;
                                            $j_counter++;
                                        }
                                    }
                                }
                            }
                            if ($g_row->graph_trend_label_status == '1' && $graph_name == 'analog_sensor_graph_trend') {
                                $i_counter++;
                                $columns = "tag" . $g_row->tag_id;
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                                $control_limit_temp = array();
                                $postLimit = array("table" => $table_name_temp, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);
                                // select"=>$columns
                                if (isset($limit) && $limit == 'all') {
                                    $postLimit['limit'] = "";
                                    $postLimit['x_axis'] = "datetime";
                                } else {
                                    $postLimit['limit'] = "200";
                                }
                                // add control limit data
                                if (!empty($controlLimit)) {
                                    if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                        $lower_limit = $controlLimit->lower_limit;
                                        $upper_limit = $controlLimit->upper_limit;
                                        $tags_data = $controlLimit->tags;
                                        $postLimit['select'] = $tags_data;
                                        $limitArray = $this->IOTModel->rowTableData($postLimit);
                                        if (!empty($limitArray)) {
                                            $dataArray_min = array();
                                            $dataArray_max = array();
                                            foreach ($limitArray as $limit_key => $limit_row) {
                                                $var_data = (float)$limit_row->tdata;
                                                $per_val_min = ($var_data * $lower_limit / 100);
                                                $per_val_max = ($var_data * $upper_limit / 100);
                                                $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                                $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                            }
                                            $control_limit_temp[0]['label'] = 'Limit Min';
                                            $control_limit_temp[0]['value'] = $dataArray_min;
                                            $control_limit_temp[1]['label'] = 'Limit Max';
                                            $control_limit_temp[1]['value'] = $dataArray_max;
                                        }
                                    } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                        $lower_limit = $controlLimit->lower_limit;
                                        $upper_limit = $controlLimit->upper_limit;
                                        $postLimit['select'] = $columns;
                                        $limitArray = $this->IOTModel->rowTableData($postLimit);
                                        // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                        if (!empty($limitArray)) {
                                            $dataArray_min = array();
                                            $dataArray_max = array();
                                            foreach ($limitArray as $limit_key => $limit_row) {
                                                $var_data = (float)$limit_row->tdata;
                                                $per_val_min = ($var_data * $lower_limit / 100);
                                                $per_val_max = ($var_data * $upper_limit / 100);
                                                $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                                $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                            }
                                            $control_limit_temp[0]['label'] = 'Limit Min';
                                            $control_limit_temp[0]['value'] = $dataArray_min;
                                            $control_limit_temp[1]['label'] = 'Limit Max';
                                            $control_limit_temp[1]['value'] = $dataArray_max;
                                        }
                                    } else {

                                        $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                    }
                                    $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                                } else {
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['type'] = 'single';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;

                                // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");


                                $post = array("table" => $table_name_temp, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);
                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "200";
                                }
                                // get row table data
                                $graphLabelArray[$i_counter]['data'] = $this->IOTModel->rowTableData($post);

                                $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                                $graphLabelArray[$i_counter]['change_option'] = false;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $view_filter_option = true;
                            }
                            // get graph type wise data
                            if ($g_row->graph_trend_label_second_status == '1' && $graph_name == 'analog_sensor_graph_trend_second') {
                                $i_counter++;
                                $columns_avg = "tag" . $g_row->tag_id . "_avg";
                                $columns_max = "tag" . $g_row->tag_id . "_max";
                                $columns_min = "tag" . $g_row->tag_id . "_min";
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $data_array = array();
                                $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                $post = array("table" => $table_name, "select" => $columns_avg, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $data_array[1]['data'] = $this->IOTModel->dashboardTableData($post);

                                $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Max' : $columns_max;

                                $post = array("table" => $table_name, "select" => $columns_max, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $data_array[2]['data'] = $this->IOTModel->dashboardTableData($post);
                                $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Min' : $columns_min;
                                // $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");

                                $post = array("table" => $table_name, "select" => $columns_min, "graph_type" => "multiple", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $data_array[3]['data'] = $this->IOTModel->dashboardTableData($post);

                                $graphLabelArray[$i_counter]['type'] = 'multiple';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                                $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                $graphLabelArray[$i_counter]['change_option'] = false;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $graphLabelArray[$i_counter]['remark'] = $remark_data;
                                $futur_view = true;
                            }
                        } else if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual') {
                            $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit = array();
                            if (!empty($alalog_control_limit)) {
                                $j_counter = 0;
                                foreach ($alalog_control_limit as $key => $value) {
                                    if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags'  && !is_null($value)) {
                                        if (!empty($value) && $value != '') {
                                            $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                            $control_limit[$j_counter]['value'] = $value;
                                            $j_counter++;
                                        }
                                    }
                                }
                            }
                            if ($g_row->graph_trend_label_second_status == '1' && $graph_name == 'analog_manual_graph_trend_second') {
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $i_counter++;
                                $columns = "tag" . $g_row->tag_id . "_avg";
                                $graphLabelArray[$i_counter]['type'] = 'single';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                                $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                                // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns,"","24",$todate,"dashboard");

                                $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);

                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                $graphLabelArray[$i_counter]['change_option'] = false;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $graphLabelArray[$i_counter]['remark'] = $remark_data;
                                $futur_view = true;
                            }
                        } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {
                            if ($g_row->graph_trend_label_status == '1' && $graph_name == 'counter_sensor_graph_trend') {
                                $i_counter++;
                                $columns = "tag" . $g_row->tag_id;
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                                $control_limit_temp = array();
                                $postLimit = array("table" => $table_name_temp, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);
                                // select"=>$columns
                                if (isset($limit) && $limit == 'all') {
                                    $postLimit['limit'] = "";
                                    $postLimit['x_axis'] = "datetime";
                                } else {
                                    $postLimit['limit'] = "200";
                                }
                                if (!empty($controlLimit)) {
                                    if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                        $lower_limit = $controlLimit->lower_limit;
                                        $upper_limit = $controlLimit->upper_limit;
                                        $tags_data = $controlLimit->tags;
                                        $postLimit['select'] = $tags_data;
                                        $limitArray = $this->IOTModel->rowTableData($postLimit);
                                        if (!empty($limitArray)) {
                                            $dataArray_min = array();
                                            $dataArray_max = array();
                                            foreach ($limitArray as $limit_key => $limit_row) {
                                                $var_data = (float)$limit_row->tdata;
                                                $per_val_min = ($var_data * $lower_limit / 100);
                                                $per_val_max = ($var_data * $upper_limit / 100);
                                                $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                                $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                            }
                                            $control_limit_temp[0]['label'] = 'Limit Min';
                                            $control_limit_temp[0]['value'] = $dataArray_min;
                                            $control_limit_temp[1]['label'] = 'Limit Max';
                                            $control_limit_temp[1]['value'] = $dataArray_max;
                                        }
                                    } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                        $lower_limit = $controlLimit->lower_limit;
                                        $upper_limit = $controlLimit->upper_limit;
                                        $postLimit['select'] = $columns;
                                        $limitArray = $this->IOTModel->rowTableData($postLimit);
                                        // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                        if (!empty($limitArray)) {
                                            $dataArray_min = array();
                                            $dataArray_max = array();
                                            foreach ($limitArray as $limit_key => $limit_row) {
                                                $var_data = (float)$limit_row->tdata;
                                                $per_val_min = ($var_data * $lower_limit / 100);
                                                $per_val_max = ($var_data * $upper_limit / 100);
                                                $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                                $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                            }
                                            $control_limit_temp[0]['label'] = 'Limit Min';
                                            $control_limit_temp[0]['value'] = $dataArray_min;
                                            $control_limit_temp[1]['label'] = 'Limit Max';
                                            $control_limit_temp[1]['value'] = $dataArray_max;
                                        }
                                    } else {
                                    }
                                    $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                                } else {
                                    // $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }

                                $graphLabelArray[$i_counter]['type'] = 'single';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                                $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                                // $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row");

                                $post = array("table" => $table_name_temp, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);
                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "200";
                                }
                                $graphLabelArray[$i_counter]['data'] = $this->IOTModel->rowTableData($post);

                                // echo $this->db->last_query();exit();
                                $graphLabelArray[$i_counter]['change_option'] = true;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $view_filter_option = true;
                            }
                            if ($g_row->graph_trend_label_second_status == '1' && $graph_name == 'counter_sensor_graph_trend_second') {
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $i_counter++;
                                $columns = "tag" . $g_row->tag_id;
                                $graphLabelArray[$i_counter]['type'] = 'single';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                                $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;


                                $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                                $graphLabelArray[$i_counter]['change_option'] = true;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $graphLabelArray[$i_counter]['remark'] = $remark_data;
                                $dashboard_shift_view = true;
                                $futur_view = true;

                                // echo "<pre>";print_r($graphLabelArray);exit();
                            }
                        } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                            if ($g_row->graph_trend_label_second_status == '1' && $graph_name == 'counter_manual_graph_trend_second') {
                                $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                                $i_counter++;
                                $columns = "tag" . $g_row->tag_id;
                                $graphLabelArray[$i_counter]['type'] = 'single';
                                $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                                $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                                $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                                $post = array("table" => $table_name, "select" => $columns, "graph_type" => "", "fromdate" => $fromdate, "todate" => $todate);

                                if (isset($limit) && $limit == 'all') {
                                    $post['limit'] = "";
                                    $post['x_axis'] = "datetime";
                                } else {
                                    $post['limit'] = "24";
                                }
                                $graphLabelArray[$i_counter]['data'] = $this->IOTModel->dashboardTableData($post);
                                $graphLabelArray[$i_counter]['change_option'] = true;
                                $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                                $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                                $graphLabelArray[$i_counter]['remark'] = $remark_data;
                                $dashboard_shift_view = true;
                                $futur_view = true;
                            }
                        }
                    }
                }
            }
        }
        $this->data['tag_list'] = $tag_list;
        $this->data['counter_tag'] = $counter_tag;
        $this->data['graph'] = $graphArray;
        $this->data['graphArray'] = $graphLabelArray;
        $this->data['resource_id'] = $resource_id;
        $this->data['chart_id'] = $chart_id;
        $this->data['group_id'] = $group_id;
        $this->data['label_id'] = $label_id;
        $this->data['dataType'] = $dataType;
        $this->data['graph_type'] = $graph_type;
        $this->data['graph_default'] = $graph_default;
        $this->data['dashboard_shift_view'] = $dashboard_shift_view;
        $this->data['view_filter_option'] = $view_filter_option;
        $this->data['futur_view'] = $futur_view;
        $this->data['locationList'] = $locationList;
        $this->data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        $this->data['quarter_data'] = $this->Sitefunction->getIdWiseDataAllData("plc_floattable_table_list", "resource_id", $resource_id);
        if (isset($view_type) && $view_type != '' && $view_type == 'futureview') {
            $this->load->view('dashboard/iot/dashboard_iot_future_view', $this->data);
        } else if (isset($view_type) && $view_type != '' && $view_type == 'mobile') {
            $this->load->view('dashboard/iot/dashboard_iot_mobile_view', $this->data);
        } else {
            $this->load->view('dashboard/iot/dashboard_iot_filter', $this->data);
        }
    }
    /*end*/
    public function getTagWiseCount()
    {
        $resource_id = $this->input->get('resource_id');
        $label_id = $this->input->get('label_id');
        $dataType = $this->input->get('dataType');
        $graph_default = $this->input->get('graph_default');
        $graph_type = $this->input->get('graph_type');
        $filter_date = $this->input->get('filter_date'); //today,yesterday
        $limit = $this->input->get('limit');
        $daywisefilter = $this->input->get('daywisefilter');
        $view_type = $this->input->get('view_type');
        $todate = "";
        if (isset($filter_date) && $filter_date != '') {
            if ($filter_date == 'today') {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            } else if ($filter_date == 'yesterday') {
                $fromdate = date('Y-m-d', strtotime("-1 days"));
                $todate = date('Y-m-d', strtotime("-1 days"));
            } else {
                // $fromdate = date('Y-m-d',strtotime($filter_date));
                // $todate = date('Y-m-d',strtotime($filter_date));
                if (!empty($view_type) && $view_type == 'future') {
                    $todate = date('Y-m-d', strtotime($filter_date));
                    $fromdate = date('Y-m-d', strtotime($filter_date));

                    $todate = date($todate, strtotime("-30 days"));
                    $fromdate = date($fromdate, strtotime("-30 days"));
                } else {
                    $fromdate = date('Y-m-d', strtotime($filter_date));
                    $todate = date('Y-m-d', strtotime($filter_date));
                }
            }
        } else {
            if (!empty($daywisefilter) && $daywisefilter != '') {
                if ($daywisefilter == '1d') {
                    $fromdate = date('Y-m-d');
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '3d') {
                    $fromdate = date('Y-m-d', strtotime("-3 days"));
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '7d') {
                    $fromdate = date('Y-m-d', strtotime("-7 days"));
                    $todate = date('Y-m-d');
                } else if ($daywisefilter == '1') {
                    $filterTimeWise = '1';
                } else if ($daywisefilter == '3') {
                    $filterTimeWise = '3';
                } else if ($daywisefilter == '12') {
                    $filterTimeWise = '12';
                }
            } else {
                $fromdate = $this->input->get('fromdate');
                $todate = $this->input->get('todate');
                if (!empty($fromdate) && !empty($todate)) {
                    if (!empty($view_type) && $view_type == 'future') {
                        $todate =  date('Y-m-d', strtotime($todate . ' - 30 days'));
                        $fromdate =  date('Y-m-d', strtotime($fromdate . ' - 30 days'));
                    } else {
                        $fromdate = date('Y-m-d', strtotime($fromdate));
                        $todate = date('Y-m-d', strtotime($todate));
                    }
                    // $fromdate = date('Y-m-d',strtotime($fromdate));
                    // $todate = date('Y-m-d',strtotime($todate));
                }
            }
        }
        if (isset($resource_id) && $resource_id > 0 && isset($label_id) && $label_id > 0 && $dataType != '' && $graph_type != '' && $graph_default != '') {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
            $graphLabelArray = array();
            $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id, 'asc', $label_id);

            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {

                    if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {

                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'single' && $graph_default == 'graph2') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);

                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                            $post = array("table" => $table_name, "select" => $columns, "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);

                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getDateWiseTagSum($post);
                            // echo "<pre>";print_r($graphLabelArray);exit();
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                        if ($g_row->graph_trend_label_second_status == '1' && $dataType == 'single') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);

                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                            $post = array("table" => $table_name, "select" => $columns, "fromdate" => $fromdate, "todate" => $todate, "timewise" => $filterTimeWise);

                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getDateWiseTagSum($post);
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
            $data_array = array();
            echo json_encode($graphLabelArray);
            exit();
        }
    }
    public function DashboardIotFilter()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get('resource_id');
        $headerList = array();
        $dataList = array();
        $chartList = array();
        $chartList2 = array();
        $headerArray = array();
        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        $data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (isset($resource_id) && $resource_id > 0) {
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
        } else {
            $location_id = !empty($data['location_list']) ? $data['location_list'][0]->location_id : 0;
            if ($location_id > 0) {
                if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $location_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $location_id . "_countbool";
                }
                $table_name = "plc_floattable_" . $location_id . "_dashboard";
                // $table_name_temp = "plc_floattable_".$location_id;
                // $table_name_temp = "plc_floattable_".$location_id."_countbool";
                $resource_id = $location_id;
            }
        }

        $kpiLabelArray = array();
        $graphLabelArray = array();
        $gaugeChartLabel = array();
        $piearray = array();
        $chartGroupArray = array();
        $complexKpi = array();

        if (!empty($resource_id) && $resource_id > 0) {
            $todate = date('Y-m-d');
            $kpi_label = $this->IOTModel->iotKPIDashboardLabel($resource_id, 'asc');
            $graph_label = $this->IOTModel->iotGraphDashboardLabel($resource_id, 'asc', 0, $this->module_id);
            $gauge_label = $this->IOTModel->gaugeChartLabel_temp($resource_id, 'asc', $this->module_id);
            $pie_chart = $this->IOTModel->getTagListDatatypewise($resource_id);
            $chart_group = $this->IOTModel->getAnkTagChartList($resource_id, $this->module_id);
            $complex_kpi = $this->IOTModel->getComplexKpi($resource_id, $this->module_id);
            $groupLabel = $this->IOTModel->getGroupList($resource_id, $this->module_id);

            if (!empty($groupLabel)) {
                foreach ($groupLabel as $gkey => $grow) {
                    $group_label = $this->kpiLabelList($resource_id, $grow->group_id);
                    $gauge_list = $this->gaugeLabelList($resource_id, $grow->group_id);
                    $chart_list = $this->chartLabelList($resource_id, $grow->group_id);
                    $group_chart = $this->groupCharList($resource_id, $grow->group_id);
                    $complexList = $this->complexKpiList($resource_id, $grow->group_id);
                    $booleanKPINew = $this->booleanKPILabelNew($resource_id, $grow->group_id);
                    $groupLabel[$gkey]->labelList = $group_label;
                    $groupLabel[$gkey]->gaugeList = $gauge_list;
                    $groupLabel[$gkey]->chartList = $chart_list;
                    $groupLabel[$gkey]->group_chart = $group_chart;
                    $groupLabel[$gkey]->complexList = $complexList;
                    $groupLabel[$gkey]->booleanKPINew = $booleanKPINew;
                }
            }
            // echo "<pre>";print_r($graph_label);exit();
            if (!empty($graph_label)) {
                $i_counter = 0;
                foreach ($graph_label as $g_key => $g_row) {

                    $tag_link = !empty($g_row->tag_link) ? $g_row->tag_link : '';
                    $is_live = !empty($g_row->is_live) ? $g_row->is_live : '';
                    if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Sensor') {
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            // echo "<pre>";print_r($alalog_control_limit);exit();
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    // $lower_limit = $controlLimit->limit1;
                                    // $upper_limit = $controlLimit->limit2;
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    // if(!empty($limitArray)){
                                    //     $dataArray_min = array();
                                    //     $dataArray_max = array();
                                    //     foreach ($limitArray as $limit_key => $limit_row) {
                                    //         $var_data = (float)$limit_row->tdata;
                                    //         $per_val_min = ($var_data * $lower_limit / 100);
                                    //         $per_val_max = ($var_data * $upper_limit / 100);
                                    //         $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                    //         $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                    //     }
                                    //     $control_limit_temp[0]['label'] = 'Limit Min';
                                    //     $control_limit_temp[0]['value'] = $dataArray_min;
                                    //     $control_limit_temp[1]['label'] = 'Limit Max';
                                    //     $control_limit_temp[1]['value'] = $dataArray_max;
                                    // }
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                                // echo "<pre>";print_r($graphLabelArray[$i_counter]['analoglimit']);exit();
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;

                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $i_counter++;
                            $columns_avg = "tag" . $g_row->tag_id . "_avg";
                            $columns_max = "tag" . $g_row->tag_id . "_max";
                            $columns_min = "tag" . $g_row->tag_id . "_min";
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $data_array = array();
                            $data_array[1]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                            $data_array[1]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                            // echo $this->db->last_query();exit();
                            $data_array[2]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Max' : $columns_max;
                            $data_array[2]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_max, "multiple", "24", $todate, "dashboard");

                            $data_array[3]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Min' : $columns_min;
                            $data_array[3]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_min, "multiple", "24", $todate, "dashboard");

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['dataArray'] = $data_array;
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'multiple';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                            // echo "<pre>";print_r($graphLabelArray[$i_counter]);exit();
                        }
                    } else if ($g_row->parameter_name == 'analog' && $g_row->tag_classification == 'Manual') {
                        // echo "<pre>";print_r($alalog_control_limit);exit();
                        $alalog_control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                        $control_limit = array();
                        if (!empty($alalog_control_limit)) {
                            $j_counter = 0;
                            foreach ($alalog_control_limit as $key => $value) {
                                if ($key != 'id' && $key != 'is_deviation' && $key != 'tag_id' && $key != 'created_at' && $key != 'lower_limit' && $key != 'upper_limit' && $key != 'islinespeed' && $key != 'linespeed_limit' && $key != 'tags' && !is_null($value)) {
                                    if (!empty($value) && $value != '') {
                                        $control_limit[$j_counter]['label'] = $key . '(' . $value . ')';
                                        $control_limit[$j_counter]['value'] = $value;
                                        $j_counter++;
                                    }
                                }
                            }
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id . "_avg";

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            $graphLabelArray[$i_counter]['change_option'] = false;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "analog_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Sensor') {
                        if ($g_row->graph_trend_label_status == '1') {
                            $i_counter++;
                            $controlLimit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $g_row->tag_id);
                            $control_limit_temp = array();
                            if (!empty($controlLimit)) {
                                if (!empty($controlLimit->tags) && $controlLimit->tags != '' && !empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $tags_data = $controlLimit->tags;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $tags_data, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else if (!empty($controlLimit->lower_limit) && !empty($controlLimit->upper_limit)) {
                                    $lower_limit = $controlLimit->lower_limit;
                                    $upper_limit = $controlLimit->upper_limit;
                                    $limitArray = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row", "dashboard");
                                    if (!empty($limitArray)) {
                                        $dataArray_min = array();
                                        $dataArray_max = array();
                                        foreach ($limitArray as $limit_key => $limit_row) {
                                            $var_data = (float)$limit_row->tdata;
                                            $per_val_min = ($var_data * $lower_limit / 100);
                                            $per_val_max = ($var_data * $upper_limit / 100);
                                            $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                            $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                        }
                                        $control_limit_temp[0]['label'] = 'Limit Min';
                                        $control_limit_temp[0]['value'] = $dataArray_min;
                                        $control_limit_temp[1]['label'] = 'Limit Max';
                                        $control_limit_temp[1]['value'] = $dataArray_max;
                                    }
                                } else {
                                    // $lower_limit = $controlLimit->limit1;
                                    // $upper_limit = $controlLimit->limit2;
                                    // $limitArray = $this->IOTModel->getLastHourData($table_name_temp,$columns,"","200",$todate,"row","dashboard");
                                    // if(!empty($limitArray)){
                                    //     $dataArray_min = array();
                                    //     $dataArray_max = array();
                                    //     foreach ($limitArray as $limit_key => $limit_row) {
                                    //         $var_data = (float)$limit_row->tdata;
                                    //         $per_val_min = ($var_data * $lower_limit / 100);
                                    //         $per_val_max = ($var_data * $upper_limit / 100);
                                    //         $dataArray_min[$limit_key] = $var_data - $per_val_min;
                                    //         $dataArray_max[$limit_key] = $var_data + $per_val_max;
                                    //     }
                                    //     $control_limit_temp[0]['label'] = 'Limit Min';
                                    //     $control_limit_temp[0]['value'] = $dataArray_min;
                                    //     $control_limit_temp[1]['label'] = 'Limit Max';
                                    //     $control_limit_temp[1]['value'] = $dataArray_max;
                                    // }
                                    $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                                }
                                $graphLabelArray[$i_counter]['analoglimit'] = $control_limit_temp;
                            } else {
                                $graphLabelArray[$i_counter]['analog_limit'] = $control_limit;
                            }
                            $columns = "tag" . $g_row->tag_id;
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name_temp, $columns, "", "200", $todate, "row");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph1';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;

                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_sensor_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    } else if ($g_row->parameter_name == 'counter' && $g_row->tag_classification == 'Manual') {
                        if ($g_row->graph_trend_label_second_status == '1') {
                            $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $g_row->tag_id);
                            $i_counter++;
                            $columns = "tag" . $g_row->tag_id;
                            $graphLabelArray[$i_counter]['graph_label'] = $g_row->graph_trend_label_second;
                            $graphLabelArray[$i_counter]['tag_link'] = $tag_link;
                            // $graphLabelArray[$i_counter]['is_live'] = $is_live;
                            $graphLabelArray[$i_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                            $graphLabelArray[$i_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns, "", "24", $todate, "dashboard");
                            $graphLabelArray[$i_counter]['change_option'] = true;
                            $graphLabelArray[$i_counter]['tag_id'] = $g_row->tag_id;
                            $graphLabelArray[$i_counter]['label_id'] = $g_row->label_id;
                            $graphLabelArray[$i_counter]['parameter_name'] = $g_row->parameter_name;
                            $graphLabelArray[$i_counter]['tag_classification'] = $g_row->tag_classification;
                            $graphLabelArray[$i_counter]['graph_name'] = "counter_manual_graph_trend_second";
                            $graphLabelArray[$i_counter]['type'] = 'single';
                            $graphLabelArray[$i_counter]['graph_type'] = 'graph2';
                            $graphLabelArray[$i_counter]['graph_trend_type'] = $g_row->graph_trend_type;
                            $graphLabelArray[$i_counter]['graph_trend_second_type'] = $g_row->graph_trend_second_type;
                        }
                    }
                }
            }
            if (!empty($kpi_label)) {
                $j_counter = 0;
                foreach ($kpi_label as $key => $value) {
                    $tags = !empty($value->tags) ? 'tag' . $value->tags : '';
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $kpi_resize = !empty($value->kpi_resize) ? $value->kpi_resize : '';
                    $label_limit = !empty($value->label_limit) ? (int)$value->label_limit : 0;
                    $label_limit_max = !empty($value->label_limit_max) ? (int)$value->label_limit_max : 0;
                    $lowar_limit = !empty($value->lowar_limit) ? (float)$value->lowar_limit : 0;
                    $uppar_limit = !empty($value->uppar_limit) ? (float)$value->uppar_limit : 0;
                    $dataType = false;
                    if (!empty($value->parameter_datatype)) {
                        // $dataType = $this->IOTModel->checkAnkDatatype($value->parameter_datatype);
                        // echo "<pre>";print_r($dataType);exit();

                    }
                    if ($dataType == false) {

                        // }else{
                        if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                            if ($value->tag_dashboard_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_avg_status == '1') {
                                $columns = "tag" . $value->tag_id . "_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_max_status == '1') {
                                $columns = "tag" . $value->tag_id . "_max";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_max;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_min_status == '1') {
                                $columns = "tag" . $value->tag_id . "_min";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_min;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                            if ($value->tag_avg_status == '1') {
                                $columns = "tag" . $value->tag_id . "_avg";
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_avg;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                            if ($value->tag_dashboard_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                // echo $columns;exit;
                                $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_dashboard;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name_temp, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                            if ($value->tag_label_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                            if ($value->tag_label_status == '1') {
                                $columns = "tag" . $value->tag_id;
                                $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                                $j_counter++;
                                $kpiLabelArray[$j_counter]['col'] = $value->tag_label;
                                $kpiLabelArray[$j_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                                $kpiLabelArray[$j_counter]['kpi_resize'] = $kpi_resize;
                                $kpiLabelArray[$j_counter]['tag_link'] = $tag_link;
                                if (!empty($lowar_limit) && !empty($uppar_limit) && !empty($lastValue)) {
                                    $last_row_val = 0;
                                    if (!empty($tags) && $tags != '') {
                                        $last_row_val = $this->IOTModel->lastDataRow($table_name, $tags);
                                    } else {
                                        $last_row_val = $lastValue;
                                    }
                                    $valUpperPer = ($last_row_val * $uppar_limit / 100);
                                    $valLowarPer = ($last_row_val * $lowar_limit / 100);
                                    $kpiLabelArray[$j_counter]['label_limit'] = ($last_row_val - $valLowarPer);
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $valUpperPer + $last_row_val;
                                } else {
                                    $kpiLabelArray[$j_counter]['label_limit'] = $label_limit;
                                    $kpiLabelArray[$j_counter]['label_limit_max'] = $label_limit_max;
                                }
                            }
                        }
                    }
                }
            }
            if (!empty($gauge_label)) {
                $g_counter = 0;
                foreach ($gauge_label as $key => $value) {
                    $tag_link = !empty($value->tag_link) ? $value->tag_link : '';
                    $is_live = !empty($value->is_live) ? $value->is_live : '';
                    if ($value->parameter_name == 'analog' && $value->tag_classification == 'Sensor' || $value->parameter_name == 'boolean') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_max_status == '1') {
                            $columns = "tag" . $value->tag_id . "_max";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_max;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_min_status == '1') {
                            $columns = "tag" . $value->tag_id . "_min";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_min;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'analog' && $value->tag_classification == 'Manual') {
                        if ($value->tag_avg_status == '1') {
                            $columns = "tag" . $value->tag_id . "_avg";
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_avg;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Sensor') {
                        if ($value->tag_dashboard_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            // echo $columns;exit;
                            $lastValue = $this->IOTModel->lastDataRow($table_name_temp, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_dashboard;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    } else if ($value->parameter_name == 'counter' && $value->tag_classification == 'Manual') {
                        if ($value->tag_label_status == '1') {
                            $columns = "tag" . $value->tag_id;
                            $lastValue = $this->IOTModel->lastDataRow($table_name, $columns);
                            $g_counter++;
                            $gaugeChartLabel[$g_counter]['col'] = $value->tag_label;
                            $gaugeChartLabel[$g_counter]['val'] = $lastValue != '' ? $lastValue : 'N/A';
                            $gaugeChartLabel[$g_counter]['tag_link'] = $tag_link;
                            // $gaugeChartLabel[$g_counter]['is_live'] = $is_live;
                            if (!empty($value->lower_limit) && !empty($value->upper_limit)) {
                                // $gaugeChartLabel[$g_counter]['min_val'] = $value->lower_limit;
                                // $gaugeChartLabel[$g_counter]['max_val'] = $value->upper_limit;
                                $gaugeChartLabel[$g_counter]['min_val'] = ((float)$lastValue - (float)$value->lower_limit);
                                $gaugeChartLabel[$g_counter]['max_val'] = ((float)$lastValue + (float)$value->upper_limit);
                            } else {
                                $gaugeChartLabel[$g_counter]['min_val'] = !empty($value->min_val) ? $value->min_val : 0;
                                if (!empty($value->max_val) && $value->max_val != '') {
                                    $gaugeChartLabel[$g_counter]['max_val'] = $value->max_val;
                                } else {
                                    $last_val = !empty($lastValue) && $lastValue > 0 ? (float)$lastValue : 0;
                                    if ($last_val > 0) {
                                        $gaugeChartLabel[$g_counter]['max_val'] = ($last_val + (($last_val * 20) / 100));
                                    } else {
                                        $gaugeChartLabel[$g_counter]['max_val'] = 0;
                                    }
                                }
                            }
                        }
                    }
                }
            }
            if (!empty($pie_chart)) {
                foreach ($pie_chart as $p_key => $p_row) {
                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $p_row->tag_id);
                    $columns = "tag" . $p_row->tag_id;

                    $total_count = $this->IOTModel->getTotalSumTagWise($table_name, $columns, $todate);
                    if (!empty($total_count) && $total_count > 0) {
                        $piearray[$p_key]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns;
                        // $todate
                        $piearray[$p_key]['data_total'] = $total_count;
                        $piearray[$p_key]['tag_id'] = $p_row->tag_id;
                        $piearray[$p_key]['label_id'] = $p_row->label_id;
                        $piearray[$p_key]['parameter_name'] = $p_row->parameter_name;
                        $piearray[$p_key]['tag_classification'] = $p_row->tag_classification;
                    }
                }
            }
            if (!empty($chart_group)) {
                $i_counter = 0;
                foreach ($chart_group as $g_key => $c_row) {
                    if ($c_row->tags_ids != "") {
                        $tag_ids = explode(",", $c_row->tags_ids);
                        if (!empty($tag_ids)) {
                            if (!empty($c_row->graph_type) && $c_row->graph_type == 'row') {
                                $array_data = array();
                                $analog_array = array();
                                foreach ($tag_ids as $key_id => $ids) {
                                    $i_counter++;
                                    $column_name = "tag" . $ids;
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);
                                    $array_data[$key_id]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type : $columns_avg;
                                    $post = array("table" => $table_name_temp, "select" => $column_name, "graph_type" => "multiple", "limit" => "", "fromdate" => $todate, "todate" => $todate);
                                    // ,"x_axis"=>"datetime"
                                    $array_data[$key_id]['data'] = $this->IOTModel->rowTableData($post);
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            } else {
                                $array_data = array();
                                $analog_array = array();
                                $iik_counter = 0;
                                // $todate = date('Y-m-d',strtotime('2021-09-14'));
                                foreach ($tag_ids as $key_id => $ids) {
                                    $columns_avg = "tag" . $ids . "_avg";
                                    $columns_max = "tag" . $ids . "_max";
                                    $columns_min = "tag" . $ids . "_min";
                                    $ank_tagsData = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $ids);

                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type . ' Avg' : $columns_avg;
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_avg, "multiple", "24", $todate, "dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Max' : $columns_max;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_max,"multiple","24",$todate,"dashboard");
                                    // $iik_counter++;
                                    // $array_data[$iik_counter]['label'] = !empty($ank_tagsData) && $ank_tagsData->tag_type != '' ? $ank_tagsData->tag_type.' Min' : $columns_min;
                                    // $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name,$columns_min,"multiple","24",$todate,"dashboard");
                                }
                                if (isset($g_row->target_status) && $g_row->target_status == 1) {
                                    $columns_Target = "Target";
                                    $iik_counter++;
                                    $array_data[$iik_counter]['label'] = "Target";
                                    $array_data[$iik_counter]['data'] = $this->IOTModel->getLastHourData($table_name, $columns_Target, "multiple", "24", $todate, "dashboard");
                                }
                                $analog_array[0]['label'] = 'Limit Min';
                                $analog_array[0]['value'] = $c_row->limit_min;
                                $analog_array[1]['label'] = 'Limit Max';
                                $analog_array[1]['value'] = $c_row->limit_max;
                                $chartGroupArray[$g_key]['graph_label'] = $c_row->chart_title;
                                $chartGroupArray[$g_key]['dataArray'] = $array_data;
                                $chartGroupArray[$g_key]['chart_id'] = $c_row->chart_id;
                                $chartGroupArray[$g_key]['group_id'] = $c_row->group_id;
                                $chartGroupArray[$g_key]['limit'] = $analog_array;
                            }
                        }
                    }
                }
            }
            if (!empty($complex_kpi)) {
                $sql = "SELECT * FROM " . $table_name_temp;
                // $k_count = count($complex_kpi);
                $jk_count = 0;
                $kpi_lbl = "";
                $kpi_val = "";
                $kpi_else_val = "";
                foreach ($complex_kpi as $kkey => $krow) {
                    $kpi_lbl = $krow->tag_disp_label;
                    $kpi_val = $krow->tag_disp_val;
                    $kpi_else_val = $krow->tag_disp_else_val;
                    // $k_count--;
                    $columnName = 'tag' . $krow->tag_id;
                    if ($jk_count == 0) {
                        $sql .= " WHERE " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    } else {
                        $sql .= " AND " . $columnName . " " . $krow->operator . " " . $krow->tag_val;
                    }
                    $jk_count++;
                }
                $result = $this->db->query($sql);
                if ($result->num_rows() > 0) {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_val;
                } else {
                    $complexKpi[0]['kpi_lbl'] = $kpi_lbl;
                    $complexKpi[0]['kpi_val'] = $kpi_else_val;
                }
                // echo $sql;exit();
            }
            $locationList = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        }
        $compbined_graph = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_graph_list", "module_id", $this->module_id, "*", array("graph_status" => "1"), "graph_order", "ASC");
        if (!empty($compbined_graph)) {
            $today = date('Y-m-d');
            // $today = date('Y-m-d',strtotime('2022-06-28'));
            foreach ($compbined_graph as $cg_key => $cob_val) {

                $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $cob_val->id, "*", array("module_id" => $this->module_id, "resource_id" => $resource_id), "id", "ASC", "", "row");
                if (empty($resource_data)) {
                    $resource_data = $this->SitefunctionIot->get_data_by_id("tbl_weld_insight_resource_data", "graph_id", $cob_val->id, "*", array("module_id" => $this->module_id), "id", "ASC", "", "row");
                }
                $data_get = array();
                if (!empty($resource_data)) {
                    $tag_data = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $resource_data->tag_id);
                    $rCheck = $this->db->query("SHOW COLUMNS FROM plc_floattable_" . $resource_data->resource_id . "_dashboard LIKE 'tag" . $resource_data->tag_id . "' ");
                    $data_get['tag_label'] = !empty($tag_data) ? $tag_data->tag_type : '';
                    if ($rCheck->num_rows() > 0) {
                        $res = $this->db->query("SELECT id,shift_hour,shift_date,tag" . $resource_data->tag_id . " as tag_data,created_at FROM plc_floattable_" . $resource_data->resource_id . "_dashboard WHERE shift_date = '" . $today . "' GROUP BY shift_hour,shift_date");
                        $data_get['tag_data'] = $res->num_rows() > 0 ? $res->result() : array();
                    } else {
                        $data_get['tag_data'] = array();
                    }
                }
                $compbined_graph[$cg_key]->data_list = $data_get;
            }
            // echo "<pre>";print_r($compbined_graph);exit();
        }
        $data['combined_graph'] = $compbined_graph;
        $data['gaugeList'] = $gaugeChartLabel;
        $data['headerList'] = $kpiLabelArray;
        $data['resource_id'] = $resource_id;
        $data['graphLabelArray'] = $graphLabelArray;
        $data['piearray'] = $piearray;
        $data['groupLabel'] = $groupLabel;
        $data['locationList'] = $locationList;
        $data['group_chart_list'] = $chartGroupArray;
        $data['complex_kpi'] = $complexKpi;
        $this->load->view('dashboard/iot/dashboard_iot_report_filter', $data);
    }
    public function resourceListDashboardFilter()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $module_data = $this->Sitefunction->fetchData("modules_url", array("module_id" => $this->module_id));
        $data['module_data'] = $module_data;
        $data['module_id'] = $this->module_id;
        $url  = site_url() . "api/v2/formviaform/mainform/audit/list?user_id=" . $this->user_id . "&module_id=" . $this->module_id;
        $data['audit_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        $data['location_list'] = $this->ModuleModel->getModuleResourceList($this->module_id,$this->company_id);
        $this->load->view('dashboard/dashboard_design_filter', $data, false);
    }
    public function spcDashboard()
    {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $data['location_list'] = $this->IOTModel->getLocationList($this->company_id);
        $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (isset($resource_id) && $resource_id > 0) {
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";
        } else {
            $location_id = !empty($data['location_list']) ? $data['location_list'][0]->location_id : 0;
            if ($location_id > 0) {
                if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                    $table_name_temp = "plc_floattable_" . $location_id;
                } else {
                    $table_name_temp = "plc_floattable_" . $location_id . "_countbool";
                }
                $table_name = "plc_floattable_" . $location_id . "_dashboard";
                // $table_name_temp = "plc_floattable_".$location_id;
                // $table_name_temp = "plc_floattable_".$location_id."_countbool";
                $resource_id = $location_id;
            }
        }
        $todate = date('Y-m-d');
        $spcArray = array();
        $x_bar = array();
        $this->data['analogtagList'] = $this->IOTModel->getSDTagList($resource_id);
        // echo "<pre>";print_r($this->data['analogtagList']);exit();
        if (!isset($tag_id) || $tag_id <= 0) {
            $tag_id = !empty($this->data['analogtagList']) ? $this->data['analogtagList'][0]->tag_id : 0;
        }
        $this->data['tag_selected'] = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tag_id);
        $this->data['locationList'] = $this->Sitefunction->getIdWiseData("locations", "location_id", $resource_id);
        $this->data['selectedModule'] = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
        if (!empty($tag_id) && $tag_id > 0) {
            $columns = "tag" . $tag_id . "_dev"; //tag202_dev
            $columns_mean = "tag" . $tag_id . "_avg"; //tag202_avg
            $columns_sample = "total_count";
            $tag_min = "tag" . $tag_id . "_min";
            $tag_max = "tag" . $tag_id . "_max";
            $tag_avg = "tag" . $tag_id . "_avg";
            $tag_dev = "tag" . $tag_id . "_dev";

            $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $tag_id);
            $sd = $this->IOTModel->getSDRoute($table_name, $columns, $todate, $todate);
            $mean = $this->IOTModel->getMEAN($table_name, $columns_mean, $todate, $todate);
            $sample_count = $this->IOTModel->getSampleCount($table_name, $columns_sample, $tag_dev, $todate, $todate);
            $tag_min_val = $this->IOTModel->getTagCount($table_name, $tag_min, $todate, $todate);
            $tag_max_val = $this->IOTModel->getTagCount($table_name, $tag_max, $todate, $todate);
            $tag_avg_val = $this->IOTModel->getTagCount($table_name, $tag_avg, $todate, $todate);
            $x_bar_avg = $this->IOTModel->getAvgCount($table_name, $tag_avg, $todate, $todate);
            $graph_data = $this->IOTModel->xAxisValue($table_name, $tag_avg, $todate, $todate);

            // echo "<pre>";print_r($graph_data);exit();
            // echo $x_bar_avg;exit();


            $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0);
            $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
            $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
            $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

            $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
            $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
            $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
            $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

            $spcArray['cp_value'] = round($cp_value, 4);
            $spcArray['cpk_u_value'] = round($cpk_u_value, 4);
            $spcArray['cpk_l_value'] = round($cpk_l_value, 4);
            $spcArray['cpk_a_value'] = round($cpk_a_value, 4);
            $spcArray['squer_root'] = $squer_root;
            $spcArray['upper_limit'] = $upper_limit;
            $spcArray['lower_limit'] = $lower_limit;
            $spcArray['sample_count'] = $sample_count;
            $spcArray['tag_min_val'] = !empty($tag_min_val) ? $tag_min_val : 0;
            $spcArray['tag_max_val'] = !empty($tag_max_val) ? $tag_max_val : 0;
            $spcArray['tag_avg_val'] = !empty($tag_avg_val) ? $tag_avg_val : 0;
            $x_bar['lower_limit'] = !empty($lower_limit) ? $lower_limit : 0;
            $x_bar['upper_limit'] = !empty($upper_limit) ? $upper_limit : 0;
            $x_bar['x_bar_avg'] = !empty($x_bar_avg) ? $x_bar_avg : 0;
            $x_bar['tag_avg'] = !empty($tag_avg_val) ? $tag_avg_val : 0;
            $x_bar['bar_data'] = !empty($graph_data) ? $graph_data : array();
        }
        $this->data['tag_id'] = $tag_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['spcKpiLabel'] = $spcArray;
        $this->data['x_bar'] = $x_bar;
        // echo "<pre>";print_r($x_bar);exit();
        $this->load->view("dashboard/spc/spc_dashboard", $this->data);
    }
    public function spcReportFilter()
    {
        $tag_id = $this->input->get('tag_id');
        $resource_id = $this->input->get('resource_id');
        $daywisefilter = $this->input->get('daywisefilter');
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        if (isset($daywisefilter) && $daywisefilter == 'today') {
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        } else if (isset($daywisefilter) && $daywisefilter == 'yesterday') {
            $fromdate = date('Y-m-d', strtotime("-1 days"));
            $todate = date('Y-m-d', strtotime("-1 days"));
        } else if (isset($daywisefilter) && $daywisefilter == '3d') {
            $fromdate = date('Y-m-d', strtotime("-3 days"));
            $todate = date('Y-m-d');
        } else if (isset($daywisefilter) && $daywisefilter == '1w') {
            $fromdate = date('Y-m-d', strtotime("-7 days"));
            $todate = date('Y-m-d');
        } else if (isset($daywisefilter) && $daywisefilter == '1m') {
            $fromdate = date('Y-m-d', strtotime("-30 days"));
            $todate = date('Y-m-d');
        } else if (isset($daywisefilter) && $daywisefilter == 'custom') {
            $fromdate = date('Y-m-d', strtotime('2021-08-05'));
            $todate = date('Y-m-d', strtotime('2021-10-18'));
        } else {
            if (!empty($start_date) && $start_date != '' && !empty($end_date) && $end_date != '') {
                $fromdate = date('Y-m-d', strtotime($start_date));
                $todate = date('Y-m-d', strtotime($end_date));
            } else {
                $fromdate = date('Y-m-d');
                $todate = date('Y-m-d');
            }
        }
        $spcArray = array();
        $x_bar = array();

        if (!empty($tag_id) && $tag_id > 0 && !empty($resource_id) && $resource_id > 0) {
            $moduledata = $this->Sitefunction->getIdWiseData('modules', 'module_id', $this->module_id);
            if (!empty($moduledata) && $moduledata->row_table_reporting == '0') {
                $table_name_temp = "plc_floattable_" . $resource_id;
            } else {
                $table_name_temp = "plc_floattable_" . $resource_id . "_countbool";
            }
            $table_name = "plc_floattable_" . $resource_id . "_dashboard";
            // $table_name_temp = "plc_floattable_".$resource_id;
            // $table_name_temp = "plc_floattable_".$resource_id."_countbool";

            $this->data['tag_selected'] = $this->Sitefunction->getIdWiseData("ank_tags", "tag_id", $tag_id);
            if (!empty($tag_id) && $tag_id > 0) {
                $columns = "tag" . $tag_id . "_dev"; //tag202_dev
                $columns_mean = "tag" . $tag_id . "_avg"; //tag202_avg
                $columns_sample = "total_count";
                $tag_min = "tag" . $tag_id . "_min";
                $tag_max = "tag" . $tag_id . "_max";
                $tag_avg = "tag" . $tag_id . "_avg";
                $tag_dev = "tag" . $tag_id . "_dev";

                $control_limit = $this->Sitefunction->getIdWiseData("analog_control_limits", "tag_id", $tag_id);
                $sd = $this->IOTModel->getSDRoute($table_name, $columns, $fromdate, $todate);
                $mean = $this->IOTModel->getMEAN($table_name, $columns_mean, $fromdate, $todate);
                $sample_count = $this->IOTModel->getSampleCount($table_name, $columns_sample, $tag_dev, $fromdate, $todate);
                // echo "<pre>";print_r($sample_count);exit();

                $tag_min_val = $this->IOTModel->getTagCount($table_name, $tag_min, $fromdate, $todate);
                $tag_max_val = $this->IOTModel->getTagCount($table_name, $tag_max, $fromdate, $todate);
                $tag_avg_val = $this->IOTModel->getTagCount($table_name, $tag_avg, $fromdate, $todate);
                $x_bar_avg = $this->IOTModel->getAvgCount($table_name, $tag_avg, $fromdate, $todate);
                $graph_data = $this->IOTModel->xAxisValue($table_name, $tag_avg, $fromdate, $todate);

                // echo $sample_count;exit();


                $upper_limit = (!empty($control_limit->limit2) ? $control_limit->limit2 : 0);
                $lower_limit = (!empty($control_limit->limit1) ? $control_limit->limit1 : 0);
                $squer_root = (!empty($sd) && $sd != false ? $sd : 0);
                $mean_sd = (!empty($mean) && $mean != false ? $mean : 0);

                $cp_value = (($upper_limit - $lower_limit) / 6 * $sd);
                $cpk_u_value = (($upper_limit - $mean_sd) / 3 * $sd);
                $cpk_l_value = (($mean_sd - $lower_limit) / 3 * $sd);
                $cpk_a_value = ($cpk_u_value > $cpk_l_value ? $cpk_l_value : $cpk_u_value);

                $spcArray['cp_value'] = round($cp_value, 4);
                $spcArray['cpk_u_value'] = !empty($cpk_u_value) ? round($cpk_u_value, 4) : 0;
                $spcArray['cpk_l_value'] = !empty($cpk_l_value) ? round($cpk_l_value, 4) : 0;
                $spcArray['cpk_a_value'] = !empty($cpk_a_value) ? round($cpk_a_value, 4) : 0;
                $spcArray['squer_root'] = !empty($squer_root) ? $squer_root : 0;
                $spcArray['upper_limit'] = !empty($upper_limit) ? $upper_limit : 0;
                $spcArray['lower_limit'] = !empty($lower_limit) ? $lower_limit : 0;
                $spcArray['sample_count'] = !empty($sample_count) ? $sample_count : 0;
                $spcArray['tag_min_val'] = !empty($tag_min_val) ? $tag_min_val : 0;
                $spcArray['tag_max_val'] = !empty($tag_max_val) ? $tag_max_val : 0;
                $spcArray['tag_avg_val'] = !empty($tag_avg_val) ? $tag_avg_val : 0;
                $spcArray['selected_tag'] = !empty($this->data['tag_selected']) ? $this->data['tag_selected']->tag_type : '';
                $x_bar['lower_limit'] = !empty($lower_limit) ? $lower_limit : 0;
                $x_bar['upper_limit'] = !empty($upper_limit) ? $upper_limit : 0;
                $x_bar['x_bar_avg'] = !empty($x_bar_avg) ? $x_bar_avg : 0;
                $x_bar['tag_avg'] = !empty($tag_avg_val) ? $tag_avg_val : 0;
                $x_bar['bar_data'] = !empty($graph_data) ? $graph_data : array();
            }
            $this->data['spcKpiLabel'] = $spcArray;
            $this->data['x_bar'] = $x_bar;
        }
        echo json_encode($this->data);
        exit();
    }



    public function cron()
    {
        //count rows in table 
        $count = $this->db->query('SELECT * FROM `plc_calculation`');
        if ($count->num_rows() > 0) {

            $last_record = $this->db->select('end_time')->order_by('seq_id', "desc")->limit(1)->get('plc_calculation')->row();

            //get end_time
            if (isset($last_record->end_time)) {

                $last_end_time = $last_record->end_time;

                //check the condition
                $this->db->select('*');
                $this->db->where('end_time >', $last_end_time);
                $query = $this->db->get('plc_calculation_temp');
                //$res = $query->result();
                foreach ($query->result() as $row) {

                    $dataArr = array(
                        'resource_id' => $row->resource_id,
                        'tag_id' => $row->tag_id,
                        'id' => $row->id,
                        'start_time' => $row->start_time,
                        'end_time' => $row->end_time,
                        'prev_created_at' => $row->prev_created_at,
                        'tag_value' => $row->tag_value,
                        'job_number' => $row->job_number,
                        'material_code' => $row->material_code,
                        'batch_id' => $row->batch_id,
                        'max_dia_limit' => $row->max_dia_limit,
                        'min_dia_limit' => $row->min_dia_limit,
                        'die_set_point' => $row->die_set_point,
                        'operator_name' => $row->operator_name,
                        'remark' => $row->remark,
                        'created_at' => $row->created_at

                    );
                    $this->db->insert('plc_calculation', $dataArr);
                    //print_r($this->db->last_query()); die;
                }
            }
        } else {
            $query = $this->db->get('plc_calculation_temp');
            foreach ($query->result() as $row) {

                $dataArr = array(
                    'resource_id' => $row->resource_id,
                    'tag_id' => $row->tag_id,
                    'id' => $row->id,
                    'start_time' => $row->start_time,
                    'end_time' => $row->end_time,
                    'prev_created_at' => $row->prev_created_at,
                    'tag_value' => $row->tag_value,
                    'job_number' => $row->job_number,
                    'material_code' => $row->material_code,
                    'batch_id' => $row->batch_id,
                    'max_dia_limit' => $row->max_dia_limit,
                    'min_dia_limit' => $row->min_dia_limit,
                    'die_set_point' => $row->die_set_point,
                    'operator_name' => $row->operator_name,
                    'remark' => $row->remark,
                    'created_at' => $row->created_at

                );
                $this->db->insert('plc_calculation', $dataArr);
            }
        }
    }

    //@mitesh@15112024#notificationCountViaAjax
    public function getNotificationCount()
    {
        $count = 0;
        if (!empty($this->module_id)) {
            $this->load->model('v3/Form_task_model');
            $pending_task = $this->Form_task_model->resolveSidebarPendingTaskCount($this->user_id, $this->module_id);
            if ($pending_task > 99) {
                $count = "99+";
            } elseif ($pending_task > 0) {
                $count = $pending_task;
            }
        }
        echo $count;
    }

    // @Nilesh@13102026 - case-insensitive module name check for add module
    private function moduleNameAlreadyExists($moduleName)
    {
        $normalizedName = strtolower(trim(preg_replace('/\s+/', ' ', (string) $moduleName)));
        if ($normalizedName === '') {
            return false;
        }
        $this->db->from('modules');
        $this->db->where('company_id', $this->company_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where(
            "LOWER(TRIM(REGEXP_REPLACE(module_name, '[[:space:]]+', ' '))) = " . $this->db->escape($normalizedName),
            null,
            false
        );
        return $this->db->get()->row() ? true : false;
    }

    function createIndexHtml($path)
    {
        $directories = explode('/', $path);
        $fixpath = IMAGES_UPLOAD_DISPLAY_PATH; // Adjust the base path as per your requirement
        foreach ($directories as $directory) {
            $fixpath .= $directory . '/';
            $indexPath = $fixpath . 'index.html';
            if (!file_exists($indexPath)) {
                $indexContent = '<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>';
                write_file($indexPath, $indexContent);
            }
        }
    }

    //@mitesh@19062025#MixPanelForImageClick
    public function triggerMixPanelForImagePreview()
    {
        $eventFrom = $this->input->post('eventFrom');
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Image Preview',
            array(
                "Module ID" => $this->module_id,
                "Company ID" =>  $this->company_id,
                "Screen" =>  $eventFrom
            )
        );

        echo 'Image Preview From '.$eventFrom;
    }

    //@bhavesh@08072025 - New Module Listing Design for Dashboard Module
    public function dashboardModuleNewDesign_bhavesh() //@mitesh@01082024 - New function for dashboard module listing for all user - This is called on load time 
    { 
        $clear = $this->input->get("clear");
        $search_data = trim(urlencode($this->input->post('search_data')));
        $isFilterCall = $this->input->post('filter');

        $clear = 1; //@kiran@24042025 - Remove Module session in module listing screen

        if ($clear) {
            $module_session = $this->session->userdata("is_user_logged_in");
            $module_session['selected_module'] = "";
             // Check if 'module_id' exists //@mitesh@26112024 #brokenaccesscontrol
             if (isset($module_session['module_id'])) {
                unset($module_session['module_id']); // Remove the 'module_id' key
            }
            $this->User->setSessionModuleId($this->user_id, null);
            $this->session->set_userdata('is_user_logged_in', $module_session);
        }
        else
        {
            //$this->UrlAccessModel->canAcessDashboard();//@mitesh@26112024#brokenaccesscontrol
        }

        // Check if module list is already came in post request or not @mitesh@23092024 #localsearch
        $module_list = json_decode($this->input->post('module_list_api_result'));

        if (!$module_list || $clear) { // Call API only if data is not in session or if clear is set @mitesh@23092024 #localsearch
            $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id . "&search_data=" . $search_data;
            $module_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $data['module_list_api_result'] = $module_list;
            //echo "<pre>";print_r($module_list);die;
        } else if ($isFilterCall && $search_data != '') { //When search ajax call execute @mitesh@23092024 #localsearch
            // Use array_filter to filter the array
            $filteredModules = array_filter(is_array($module_list)?$module_list:[], function ($module) use ($search_data) {
                return stripos($module->module_name, $search_data) !== false; // Case-insensitive match
            });

            $module_list = array_values($filteredModules);
        }
        
        // Sort the array by module_category_id in descending order
        usort($module_list, function ($a, $b) {
            return strcmp($b->module_category_id, $a->module_category_id);
        });

        // Group the sorted array by module_category_id
        $grouped = [];

        // List of module came from query
        $moduleTypes = [];
        
        foreach ($module_list as $item) {
            $grouped[$item->module_category_id][] = $item;
            if (isset($item->module_type) && !in_array($item->module_type, $moduleTypes)) {
                $moduleTypes[] = $item->module_type;
            }
        }

        $this->load->model("ModuleModel");
        $data['moduletype_list'] = $this->ModuleModel->getmoduleStatic();
        if ($this->user_role == 2 && !$search_data) //Bind module which are not came through API response / not have any module added in it
        {
            //get module_name and display_module_name in comma seperated list
            $staticModules = $this->ModuleModel->getModuleListCommaSeperated();

            //extract module name
            $allModules = explode(",", $staticModules->modules);

            //extract display module name
            $allModulesName = explode(",", $staticModules->display_module_name);

            //Combine both of above array in key values 
            $combinedArray = array_combine($allModules, $allModulesName);

            //find the key which is in queried module but not in static module
            $difference1 = array_diff($moduleTypes, $allModules);

            //find the key which is in static module but not in queried module 
            $difference2 = array_diff($allModules, $moduleTypes);

            // Combine differences
            $difference = array_merge($difference1, $difference2);

            //loop of differece to add them in grouped module list
            $loopIndex = 0;
            foreach ($difference as $diff) {
                if ($diff) {
                    $grouped[$diff . $loopIndex][] = (object) [
                        'module_id' => -$loopIndex, //Unique module id in minus values so prevent duplication
                        'module_type' => $diff,
                        'module_category' => $combinedArray[$diff]
                    ];
                }
                $loopIndex++;
            }
        }

        $url  = site_url()."api/v3/dashboard/data/api?company_id=".$this->company_id;
        $data['dashboard_data'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        // echo "<pre>";print_r($data['dashboard_data']);exit;

        $data['module_list'] = $grouped;
        $data['search_option'] = false;
        $data['company_id'] = $this->company_id; // @maulik@07012025 - pass company_id
        $data['moduleList'] = $module_list; // @bhavesh@11072025 - pass module list to view 

        if ($isFilterCall) {
            if($this->selected_theme == 2) {
                $data['design_option'] = true;
                $this->load->view("dashboard/new/dashboard_moduleselection_filter", $data);
            } else {
                $data['design_option'] = false;
                $data['search_option'] = true;
                $this->load->view("dashboard/dashboard_moduleselection_filter", $data);
            }
        } else {
            if($this->selected_theme == 2) {
                $data['design_option'] = true;
                $this->load->view("dashboard/new/dashboard_moduleselection", $data);
            } else {
                $data['design_option'] = false;
                $data['search_option'] = true;
                $this->load->view("dashboard/dashboard_moduleselection", $data);
            }
        }
    }

    // @mitesh@01122025#DepartmentSorting
    public function dashboardModuleNewDesign() //@mitesh@01082024 - New function for dashboard module listing for all user - This is called on load time 
    {
        // @Nilesh@22062026 - If user is super admin then redirect to company list
        if($this->user_role &&  $this->user_role == 1){
            // @Nilesh@13102026 - same company-list destination; show loader instead of a blank refresh page
            $this->renderSuperAdminHomeLoader();
            return;
        }
        //end@Nilesh@22062026

        //@kiran@23022026 - IF logged in user have theme type 1(OLD) then change it to 2(NEW) for dashboard module listing screen
        //@mitesh@19092026#ForceThemeType2 - include Hero; persist theme_type=2 on users
        if ($this->selected_theme != 2) {
            $this->Sitefunction->updateData("users", "user_id", $this->user_id, array("theme_type" => 2));
            $sessionData = $this->session->userdata("is_user_logged_in");
            if (is_array($sessionData)) {
                $sessionData['selected_theme'] = 2;
                $this->session->set_userdata('is_user_logged_in', $sessionData);
            }
            $this->selected_theme = 2;
        }
        //end@kiran@23022026
        
        if($this->selected_theme == 2)
        {
            #@mitesh@11122025#DashboardHighlights
            $data['highlights'] = $this->Sitefunction->fetchData("dashboard_highlights", array("company_id"=> $this->company_id ,"deleted_at" => '0000-00-00 00:00:00',"status"=>1)) ?? "";
            
            $clear = $this->input->get("clear");
            $search_data = trim(urlencode($this->input->post('search_data')));
            $isFilterCall = $this->input->post('filter');

            $clear = 1; //@kiran@24042025 - Remove Module session in module listing screen

            if ($clear) {
                $module_session = $this->session->userdata("is_user_logged_in");
                $module_session['selected_module'] = "";
                // Check if 'module_id' exists //@mitesh@26112024 #brokenaccesscontrol
                if (isset($module_session['module_id'])) {
                    unset($module_session['module_id']); // Remove the 'module_id' key
                }
                $this->User->setSessionModuleId($this->user_id, null);
                $this->session->set_userdata('is_user_logged_in', $module_session);
            }

            $url  = site_url() . "api/v4/module-list?user_id=" . $this->user_id . "&module_id=" . $search_data;
            $module_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
            $data['module_list_api_result'] = $module_list;

            //@mitesh@01122025#DepartmentSorting
            $data['all_data'] = $module_list; // @bhavesh@11072025 - pass module list to view
            //@Nilesh@20082026 - Get dashboard insight status
            $data['dashboard_insight_status'] = $this->SitefunctionIot->get_data_by_id("companies", "company_id", $this->company_id, "dashboard_insight_status")[0]->dashboard_insight_status ?? 0;

            if($data['dashboard_insight_status'] == 1){
                $url  = site_url()."api/v3/dashboard/data/api?company_id=".$this->company_id;
                $data['dashboard_data'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
            }
            //end@Nilesh@20082026

            $data['search_option'] = false;
            $data['company_id'] = $this->company_id; // @maulik@07012025 - pass company_id
            $data['moduletype_list'] = $this->CommonConnectionModel->getTableData("module_static");

            //@kiran@08122025 - Import new icons in static icons directory
            $data['static_icons'] = $this->ModuleModel->getModuleStaticIcons();
           
            //@mitesh@08122025#AddModule-ShowModuleDepartmentInPopup
            $data['departments'] = $this->SitefunctionIot->get_data_by_id("tbl_department_master","company_id",$this->company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00"),'order_sequence','asc');
            
            if ($isFilterCall) {
                $data['design_option'] = true;
                $this->load->view("dashboard/2025/dashboard_moduleselection_filter", $data);
            } else {
                $data['design_option'] = true;
                $this->load->view("dashboard/2025/dashboard_moduleselection", $data);
            }
        }
        else
        {
            $clear = $this->input->get("clear");
            $search_data = trim(urlencode($this->input->post('search_data')));
            $isFilterCall = $this->input->post('filter');

            

            $clear = 1; //@kiran@24042025 - Remove Module session in module listing screen

            if ($clear) {
                $module_session = $this->session->userdata("is_user_logged_in");
                $module_session['selected_module'] = "";
                // Check if 'module_id' exists //@mitesh@26112024 #brokenaccesscontrol
                if (isset($module_session['module_id'])) {
                    unset($module_session['module_id']); // Remove the 'module_id' key
                }
                $this->User->setSessionModuleId($this->user_id, null);
                $this->session->set_userdata('is_user_logged_in', $module_session);
            }
            else
            {
                //$this->UrlAccessModel->canAcessDashboard();//@mitesh@26112024#brokenaccesscontrol
            }

            // Check if module list is already came in post request or not @mitesh@23092024 #localsearch
            $module_list = json_decode($this->input->post('module_list_api_result'));

           

            if (!$module_list || $clear) { // Call API only if data is not in session or if clear is set @mitesh@23092024 #localsearch
                $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id . "&search_data=" . $search_data;
                $module_list = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
                // echo $this->db->last_query();
                //  echo "<pre>";print_r($module_list);die;
                $data['module_list_api_result'] = $module_list;
                //echo "<pre>";print_r($module_list);die;
            } else if ($isFilterCall && $search_data != '') { //When search ajax call execute @mitesh@23092024 #localsearch
                // Use array_filter to filter the array
                $filteredModules = array_filter(is_array($module_list)?$module_list:[], function ($module) use ($search_data) {
                    return stripos($module->module_name, $search_data) !== false; // Case-insensitive match
                });

                $module_list = array_values($filteredModules);
            }
   
            // Sort the array by module_category_id in descending order
            usort($module_list, function ($a, $b) {
                return strcmp($b->module_category_id, $a->module_category_id);
            });

            // Group the sorted array by module_category_id
            $grouped = [];

            // List of module came from query
            $moduleTypes = [];
            
            foreach ($module_list as $item) {
                $grouped[$item->module_category_id][] = $item;
                if (isset($item->module_type) && !in_array($item->module_type, $moduleTypes)) {
                    $moduleTypes[] = $item->module_type;
                }
            }

            $this->load->model("ModuleModel");
            $data['moduletype_list'] = $this->ModuleModel->getmoduleStatic();
            if ($this->user_role == 2 && !$search_data) //Bind module which are not came through API response / not have any module added in it
            {
                //get module_name and display_module_name in comma seperated list
                $staticModules = $this->ModuleModel->getModuleListCommaSeperated();

                //extract module name
                $allModules = explode(",", $staticModules->modules);

                //extract display module name
                $allModulesName = explode(",", $staticModules->display_module_name);

                //Combine both of above array in key values 
                $combinedArray = array_combine($allModules, $allModulesName);

                //find the key which is in queried module but not in static module
                $difference1 = array_diff($moduleTypes, $allModules);

                //find the key which is in static module but not in queried module 
                $difference2 = array_diff($allModules, $moduleTypes);

                // Combine differences
                $difference = array_merge($difference1, $difference2);

                //loop of differece to add them in grouped module list
                $loopIndex = 0;
                foreach ($difference as $diff) {
                    if ($diff) {
                        $grouped[$diff . $loopIndex][] = (object) [
                            'module_id' => -$loopIndex, //Unique module id in minus values so prevent duplication
                            'module_type' => $diff,
                            'module_category' => $combinedArray[$diff]
                        ];
                    }
                    $loopIndex++;
                }
            }

            $url  = site_url()."api/v3/dashboard/data/api?company_id=".$this->company_id;
            $data['dashboard_data'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);

            $data['module_list'] = $grouped;
            $data['search_option'] = false;
            $data['company_id'] = $this->company_id; // @maulik@07012025 - pass company_id
            $data['moduleList'] = $module_list; // @bhavesh@11072025 - pass module list to view 
            // 
            if ($isFilterCall) {
                $data['design_option'] = false;
                $data['search_option'] = true;
                $this->load->view("dashboard/dashboard_moduleselection_filter", $data);
            } else {
                $data['design_option'] = false;
                $data['search_option'] = true;
                $this->load->view("dashboard/dashboard_moduleselection", $data);
            }
        }
    }

    //@bhavesh@15072025 - New function to set theme for user
    public function setTheme()
    {
        //@mitesh@19092026#ForceThemeType2 - theme_type must always be 2 (new UI); ignore posted old-UI value
        $theme = 2;
        if ($theme) {
            //echo $this->user_id;die;
            $this->Sitefunction->updateData("users","user_id",$this->user_id,array("theme_type" => $theme, 'created_at' => CURRENT_DATETIME));
            
            // @bhavesh@015072025 - Update session data with selected theme
            $sessionData = $this->session->userdata("is_user_logged_in");
            $sessionData['selected_theme'] = $theme;

            //mixpanel track activity for theme change
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                $theme == 1 ? 'Old UI' : ($theme == 2 ? 'New UI' : ''),
                array(
                    "User Name" => $this->session->userdata("is_user_logged_in")['USER_NAME'],
                    "User Email" => $this->session->userdata("is_user_logged_in")['USER_EMAIL'],
                    "Company ID" =>  $this->company_id
                )
            );
            
            $this->session->set_userdata('is_user_logged_in', $sessionData);
        }
    }

    // @Nilesh@11082025##-machine status dashboard style 3 auto refresh 
    public function machineStatusDashboardFilter(){
        $module_id = $this->input->get('module_id');

        $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $this->user_id);
        $user_resources = !empty($user_data) && $user_data->user_resources != '' ? explode(",", $user_data->user_resources) : [];
        // get user wise resources 
        $module_resources = $this->ModuleModel->getResourceListModuleWise($module_id);
        $selectedIds = array();
        if (!empty($user_resources)) {
            foreach ($module_resources as $key => $value) {
                if (in_array($value->location_id, $user_resources)) {
                    $selectedIds[] = $value->location_id;
                }
            }
        }
        // get module wise location list 
        $data['location_list'] = $this->SitefunctionIot->getModuleResourceList($this->module_id, $selectedIds, true);
        $data['module_id'] = $this->module_id;

        $this->load->view('dashboard/new/iot_dashboard_style3_filter', $data);
    }
    // end

    // @Nilesh@13102026 - loading screen while super admin home icon continues to company list
    private function renderSuperAdminHomeLoader()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $this->output->set_header('Pragma: no-cache');
        $data = array(
            'redirect_url' => site_url('admin/company/list'),
            'loader_image' => site_url('assets/css/loading.svg'),
        );
        $this->load->view('layout/home_redirect_loader', $data);
    }
}
