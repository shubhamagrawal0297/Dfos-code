<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ThingsConnectReportController extends CI_Controller {

    public function __construct()
    {
       // ini_set('display_errors', '1');
       // error_reporting(E_ALL);
        // error_reporting(E_ERROR | E_PARSE);

        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->library('Curl');
        $this->load->model('ImageUpload');
        $this->load->model("AuditDashModel");
        $this->load->model("ModuleModel");
        $this->load->model('ComputerVisionModel');
        $this->load->model('ThingsConnectModel');
        $this->load->model('IOTModel');
        $this->load->model('DigitalTwinModel');
        $this->load->model("IOTReportModel");
        $this->load->model("ReportColumnDynamicModel");
        $this->load->model("ThingsConnectReportModel");
        $this->load->model("IOTDataTransferModel");

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        // echo $this->Authorization;exit;
    }

    // @Nilesh@22102024##-new hourly production mis report 
    public function productionMISReport(){
        $static_module_id = $this->input->get("module_id");
        if(!empty($static_module_id)){
            $this->module_id = $static_module_id;
        }

        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end

        $location_id = $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);

        // echo $this->db->last_query();exit;

        $location_id = !empty($location_id) ? $location_id : $data['machine_list'][0]->location_id;
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['location_id'] = $location_id;
        $data['fromdate'] = $fromdate;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->load->view("things_connect/report/plan_reports/hourly_production_report",$data);
        // $this->load->view("things_connect/report/plan_reports/hourly_plan_production_report",$this->data);
    }
    // end
    // @NIlesh@23102024##-Hourly-porduction-report-filter
    public function productionMISReportFilter(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $postData = $this->input->post();
      
        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $machine_id = $postData['machine_id'];
        $filterfromdate = $postData['fromdate'];
        $shift = $postData['shift'];
        $rowperpage = $postData['length']; // Rows display per page
        $columnIndex = $postData['order'][0]['column']; // Column index
        $columnName = $postData['columns'][$columnIndex]['data']; // Column name
        $searchValue = $postData['search']['value']; // Search value

        if(!empty($filterfromdate)){
            $fromdate = date('Y-m-d',strtotime($filterfromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        $year = date('Y',strtotime($fromdate));
        $month = date('m',strtotime($fromdate));
        $tablename = "tbl_combined_oee_".$this->module_id."_".$month."_".$year;
        // $tablename = "tbl_combined_oee_hourly_".$this->module_id."_".$year;
        if(!$this->db->table_exists($tablename)){

            // echo $tablename;exit;
            $response = array(
                "draw" => 0,
                "iTotalRecords" => 0,
                "iTotalDisplayRecords" => 0,
                "aaData" => [] // must be an array
            );
            echo json_encode($response);
            exit;
        }

        $arg_total = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"tablename"=>$tablename,"company_id"=>$this->company_id,"is_total"=>1);
        $totalRecords = $this->IOTDataTransferModel->misProductionReportFilter($arg_total);
       
        $arg = array("machine_id"=>$machine_id,"fromdate"=>$fromdate,"shift"=>$shift,"tablename"=>$tablename,"company_id"=>$this->company_id,"searchValue"=>$searchValue,"is_limit"=>1,"rowperpage"=>$rowperpage,"start"=>$start);  
        $records = $this->IOTDataTransferModel->misProductionReportFilter($arg);
        // echo $this->db->last_query();exit;
        $arg['is_limit'] = 0;
        $arg['is_total'] = 1;
        $totalRecordsWithFilter = $this->IOTDataTransferModel->misProductionReportFilter($arg);
        
        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "aaData" => $records
        );
        echo json_encode($response);
    }
    // end

    public function productionMISReport_22102024(){
        $static_module_id = $this->input->get("module_id");
        if(!empty($static_module_id)){
            $this->module_id = $static_module_id;
        }
        $location_id = $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);

       /* if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
            }
        }*/
        $location_id = !empty($location_id) ? $location_id : $data['machine_list'][0]->location_id;
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['location_id'] = $location_id;
        $data['fromdate'] = $fromdate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->load->view('things_connect/report/production_report',$data);
    }
    public function productionMISReportFilter_22102024(){
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        // $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }else{
            if($quarter_table != '' && $this->db->table_exists($quarter_table)){
                $tablename = $quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['company_id'] = $this->company_id;
        // $domain_name = parse_url(base_url(), PHP_URL_HOST);
        // if ($this->company_id == 184 && $domain_name == 'devn.dfos.co') {
        //     $arg = array("resource_id"=>$resource_id,"report_date"=>$fromdate,"shift_id"=>$shift_id);
        //     $this->data['dataList'] = $this->ThingsConnectModel->amberHPReport($arg);
        //     $this->data['production'] = $this->ThingsConnectModel->get_production_data($arg);
        //     // echo "<pre>";print_r($this->data['production']);exit();
        //     $this->load->view('things_connect/report/HPR_report/amber_hpr_report_filter',$this->data);
        // }else{
            $arg_array = array("resource_id"=>$resource_id,"tablename"=>$tablename);
            $this->data['dataList'] =  $this->ThingsConnectModel->getdata_resource_wise($arg_array,$fromdate,$shift_id);
            $this->load->view('things_connect/report/production_report_filter_new',$this->data);
        // }
    }

    // MIS TexTile HOURLY BASE Report  
    // Nilesh 
    public function textileMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $location_id = !empty($data['machine_list']) ? $data['machine_list'][0]->location_id : 0;
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->load->view('things_connect/report/tex/hourly_mis_tex_report',$data);
    }
    // MIS TexTile HOURLY BASE Report Fitler
    // Nilesh
    public function textileMISReportFilter(){
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        // $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }else{
            if($quarter_table != '' && $this->db->table_exists($quarter_table)){
                $tablename = $quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
        }
        $arg_array = array("resource_id"=>$resource_id,"tablename"=>$tablename);
        $this->data['dataList'] =  $this->ThingsConnectModel->getdata_resource_wise($arg_array,$fromdate,$shift_id,'textile');
        $this->load->view('things_connect/report/tex/hourly_mis_tex_report_filter',$this->data);
    }
    /*end MIS Hourl Base Report*/

    public function dailyMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            // $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $data['report_data'] = $this->SitefunctionIot->getIOTReportIdWise(17);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
                $resource_id = $data['machine_list'][0]->location_id ?? 0;
            }
        }
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        // echo $this->db->last_query();
        // echo "<pre>";print_r($data['quarter_data']);exit();
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->load->view('things_connect/report/mis_daily_report',$data);
    }
    public function dailyMISReportFilter(){
        $resource_id = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift_id = $this->input->get('shift_id');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        $locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $minutes_diff = $this->ThingsConnectModel->getTotalShiftMinutes($this->company_id);
        $tablename = "plc_floattable_".$resource_id."_countbool";
        if(empty($tag_id)){
            $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 
        }
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $production_tag = "tag".$productionTagList->tag_id;
            }
        }
        $npa_count = $this->ThingsConnectModel->get_npa($this->company_id);
        $total_npa = $npa_count ?? 0;
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';
        $j = 0;
        $data_array = array();
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
            $row_data = new stdClass();
            $shift_date = date('Y-m-d', $i);
            $selected_day = date('l', strtotime($shift_date));
            $start_date = $shift_date.' '.$start_Time;
            $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
            $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$shift_date);
            $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
            $mould_name = '';
            $active_cavities = 1;
            $hourly_prod = 0;
            if(!empty($plannedProd_data)){
                $model_id = !empty($plannedProd_data->mould_id) ? $plannedProd_data->mould_id : 0;
                $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                $pln_p = !empty($plannedProd_data->total_plan_production) ? $plannedProd_data->total_plan_production : 0;

                $p_start_time = !empty($plannedProd_data->start_time) ? $plannedProd_data->start_time : '00:00:00';
                $p_start_date = !empty($plannedProd_data->start_date) ? $plannedProd_data->start_date : date("Y-m-d");
                $p_end_time = !empty($plannedProd_data->end_time) ? $plannedProd_data->end_time : '00:00:00';
                $p_end_date = !empty($plannedProd_data->end_date) ? $plannedProd_data->end_date : date("Y-m-d");
                $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$this->company_id);
                if($total_minutes_active > 0){
                    $tt_prod = round($pln_p / $total_minutes_active,2);
                    // $hourly_prod = $tt_prod * $minutes_diff;
                }
            }
            $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$start_date,"todate"=>$end_date,);
            $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
            // echo $this->db->last_query().'<br>';
            $actual_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;

            $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
            $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;

            $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
            // echo $this->db->last_query().'<br>';
            $hourly_prod = !empty($result_plant) ? round($result_plant->total_plan_production) : 0;

            $plant_list = $this->ThingsConnectModel->get_plan_list($resource_id,$shift_date);
            // echo $this->db->last_query();
            // echo "<pre>"; print_r($plant_list);exit();
            $avaliable_minutes_all = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
            $daily_minutes = !empty($avaliable_minutes_all) ? $avaliable_minutes_all->available_minutes : 0;
            $total_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$start_date,$end_date);
            $achivement = 0;
            if(!empty($hourly_prod) && !empty($actual_production)){
                $achivement = round((round($actual_production) / round($hourly_prod)) * 100);
            }
            $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
            $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
            $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
            $rejection_parcentage = 0;
            if($total_rejection > 0){
                $actualProd = $actual_production > 0 ? $actual_production : 1;
                $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
            }
            $downtime_reason = "";$downtime_array = array();
            $total_downtime = 0;$downtime_count = 0;
            if($hourly_prod > 0){
                $prod_data = $this->ThingsConnectModel->get_active_model($resource_id,$shift_date);
                $tt_downtime = 0;
                if(!empty($prod_data)){
                    foreach ($prod_data as $ddkey => $ddrow) {
                        $pr_st_date = $ddrow->starttime ?? ''; 
                        $pr_se_date = $ddrow->endtime ?? ''; 
                        $array_downtime= array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $downtime = $this->IOTModel->getUptime($array_downtime);
                        // echo $this->db->last_query();
                        $tt_downtime = $tt_downtime + $downtime;
                    }
                }
                // $array_downtime= array("table_name"=>$tablename,"fromdate"=>$start_date,"todate"=>$end_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                // $downtime = $this->IOTModel->getUptime($array_downtime);
                $tt_npa = 0;
                if(strtotime(date('Y-m-d')) == strtotime($shift_date)){
                    $paln_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_hourly_npa) AS working_npa,SUM(available_minutes) AS working_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","starttime_working <= " => CURRENT_DATETIME),"","","","row");
                    $tt_npa = !empty($paln_data) ? $paln_data->working_npa : 0;
                    // $working_minutes = !empty($paln_data) ? $paln_data->working_minutes : 0;
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $tt_npa : 0;
                }else{
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                }
                // $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);
                $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
                $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
            }
            $array_uptime = array("table_name"=>$tablename,"fromdate"=>$start_date,"todate"=>$end_date,"tag_id"=>$tag_id,"tag_status"=>"1");
            $total_timeup = $this->IOTModel->getUptime($array_uptime);
            // echo $this->db->last_query().'<br>';
            $total_planned_production = !empty($total_timeup) ? $total_timeup : 0;
            // echo $this->db->last_query();
            
            
            // echo $this->db->last_query().'<br><br>';
            $downtime_total = 0;
            $downtime_parcentage = 0;
            if($total_downtime > 0){
                $downtime_total = $total_downtime + $downtime_count;
                $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 1;
                $downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
            }
            $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
            $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);

            $shift_running_time = 0;
            if(strtotime($end_date) <= strtotime(CURRENT_DATETIME)){
                $shift_running_time = $minutes_diff;
            }else{
                $to_time = strtotime(CURRENT_DATETIME);
                $from_time = strtotime($start_date);
                $shift_running_time = round(abs($to_time - $from_time) / 60,2);
            }
            $availability_total = 0;
            if(!empty($hourly_prod)){
                $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                // echo "shift runing time ".$shiftruninng.' END DATE '.$end_date.'<br>';
                $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
            }
            $parformance_today = 0;
            $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
            if(!empty($ideal_cycle_time)){
                $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
            }
            $total_quality = 0;
            if(!empty($total_today_production)){
                $total_quality = round(((($total_today_production - $total_rejection) / $total_today_production) * 100),2);
            }
            $total_oee = (($availability_total * $parformance_today * $total_quality) / 10000); //

            $module_data = "";
            if(!empty($plant_list) && count($plant_list) > 1) {
                // $module_data .= '<table class="table table-bordered" style="width: 50%; margin-bottom: 0;">'; 
                foreach ($plant_list as $pkey => $prow) {
                    $module_data .= '<p>'.$prow->mould_name.' - '.round($prow->total_plan_production).',</p>';
                    // $module_data .= "<tr><td>".$prow->mould_name."</td><td>".round($prow->total_plan_production)."</td></tr>";
                }
                // $module_data .= "</table>";
            }else{
                $module_data = $mould_name ?? '';
            }
            $reason_data = "";
            if(!empty($downtime_array)){
                foreach ($downtime_array as $dkey => $d_value) {
                    $reason_data .= '<p>'.$d_value->downtime_minutes.' - '.$d_value->reason.',</p>';
                }
            }
            // columns data
            $row_data->shift_date = $shift_date;
            $row_data->machine_name = $locaiton->location_name ?? '';
            $row_data->mould_name = $module_data;
            $row_data->total_planned_production = $hourly_prod ?? 0;
            $row_data->total_actual_production = $actual_production ?? 0;
            $row_data->total_difference = $hourly_prod - $actual_production;
            $row_data->total_achivement = $achivement;
            $row_data->total_shot = $total_shot;
            $row_data->total_rejection = $total_rejection;
            $row_data->rejection_parcentage = $rejection_parcentage;
            $row_data->rejection_reason = $rejection_reason;
            $row_data->rejection_array = $rejection_array;
            // $row_data->total_downtime = $total_downtime;
            $row_data->total_downtime = $downtime_total;
            $row_data->downtime_parcentage = $downtime_parcentage;
            // $row_data->downtime_array = $downtime_array;
            $row_data->downtime_array = $reason_data;
            $row_data->downtime_reason = $downtime_reason;
            $row_data->availability_total = $availability_total;
            $row_data->parformance_today = $parformance_today;
            $row_data->total_quality = $total_quality;
            $row_data->total_oee = $total_oee;
            $row_data->avaliable_minutes = $daily_minutes;
            $data_array[$j] = $row_data;
            $j++;
        }
        // exit();
        $this->data['data_array'] = $data_array;
        $this->load->view('things_connect/report/mis_daily_report_filter',$this->data);
    }
    public function daily_mis_filter(){
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        // $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        // $shift_id = $this->input->get('shift_id');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }else{
            if($quarter_table != '' && $this->db->table_exists($quarter_table)){
                $tablename = $quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
        }
        $arg_array = array("resource_id"=>$resource_id,"tablename"=>$tablename);
        $this->data['data_array'] = $this->ThingsConnectModel->dayWiseProductionData($arg_array,$fromdate,$todate);
            // echo "<pre>";print_r($this->data['data_array']);exit();
        // echo $this->db->last_query();
        // echo "<pre>"; print_r($this->data);exit();
        $this->load->view('things_connect/report/mis_daily_report_filter',$this->data);
    }
    public function multiMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        
        if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
            }
        }
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $this->load->view('things_connect/report/multi_daily_report',$data);
    }
    public function multiMISReportFilter(){
        $resource_list = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        if(empty($resource_list) && count($resource_list) <= 0){
            return false;
        }
        $data_array = array();
        $j = 0;

        $npa_count = $this->ThingsConnectModel->get_npa($this->company_id);
        $total_npa = $npa_count ?? 0;

        // echo "<pre>";
        $model_ids_arr = array();
        foreach ($resource_list as $key => $resource_id) {
            $locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            $minutes_diff = $this->ThingsConnectModel->getTotalShiftMinutes($this->company_id);
            // echo $minutes_diff;exit();
            if(!empty($quarter_table) && $quarter_table != 'current_q'){
                if($this->db->table_exists("plc_floattable_".$resource_id."_".$quarter_table)){
                    $tablename = "plc_floattable_".$resource_id."_".$quarter_table;
                }else{
                    $tablename = "plc_floattable_".$resource_id."_countbool";
                }
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
            // echo $tablename;exit();
            $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 

            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            $production_tag = "";
            if(!empty($productionTagList)){
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    $production_tag = "tag".$productionTagList->tag_id;
                }
            }
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
            $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $row_data = new stdClass();
                $shift_date = date('Y-m-d', $i);
                $selected_day = date('l', strtotime($shift_date));

                $start_date = $shift_date.' '.$start_Time;
                $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
               
                $active_cavities = 1;
                $actual_production = 0;
                $total_today_production = 0;
                $reason_date = $shift_date;
                $total_shot = 0;
                $uptime_new = 0;
                $downtime_count = 0;$total_downtime = 0;$downtime_count = 0;
                $downtime_array = array();$downtime_reason = "";$tt_downtime = 0;
                $total_planned_production = 0;
                $production_weight = 0;
                $sap_code = "";
                $model_id = 0;
                $mould_name = '';
                $hourly_prod = 0;
                $prod_data = $this->ThingsConnectModel->get_active_model($resource_id,$shift_date);
                if(!empty($prod_data)){
                    foreach ($prod_data as $ddkey => $ddrow) {
                        $hourly_prod = $hourly_prod + $ddrow->total_plan_production;
                        $mould_name = $ddrow->mould_name ?? '';
                        $pr_st_date = $ddrow->starttime ?? ''; 
                        $pr_se_date = $ddrow->endtime ?? ''; 
                       // $minutes_diff = $prow->ddrow ?? 0;
                        $cavity_weight = $ddrow->cavity_weight ?? 0;
                        $prod_plan = $ddrow->total_plan_production ?? 0;
                        $active_cavities = $ddrow->active_cavities ?? 1; 
                        $sap_code = $ddrow->sap_code ?? 1; 
                        // $ict_frequency = $ddrow->ict_frequency ?? 1;
                        $ict_frequency = !empty($ddrow->ict_frequency) && $ddrow->ict_frequency > 0 ? $ddrow->ict_frequency : 1; 
                        $model_id = $ddrow->model_id ?? 0;
                        if(!empty($cavity_weight) && !empty($prod_plan)){
                            $rpod_weg = round($prod_plan * $cavity_weight,3);
                        }else{
                            $rpod_weg = $prod_plan;
                        }
                        $production_weight = $production_weight + $rpod_weg;
                        if(!in_array($model_id,$model_ids_arr)) :
                            $model_ids_arr[] = $model_id;
                        endif;
                        $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date);
                        $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                        // echo $this->db->last_query();exit();
                        $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                        $md_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                        $actual_production = $actual_production + $md_production;

                        $mdtotal_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
                        $total_today_production = $total_today_production + $mdtotal_production;

                        $pttotal_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$pr_st_date,$pr_se_date);
                        $total_shot = $total_shot + $pttotal_shot; 

                        $array_downtime= array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $downtime = $this->IOTModel->getUptime($array_downtime);
                        $tt_downtime = $tt_downtime + $downtime;

                        $array_uptime = array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"1");
                        $total_timeup = $this->IOTModel->getUptime($array_uptime);
                        $uptimetotal = !empty($total_timeup) ? round($total_timeup * $ict_frequency) : 0;
                        $total_planned_production = $total_planned_production + $uptimetotal;
                        $uptime_new = $uptime_new + $uptimetotal;
                    }
                }
                $tt_npa = 0;
                if(strtotime(date('Y-m-d')) == strtotime($shift_date)){
                    $paln_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_hourly_npa) AS working_npa,SUM(available_minutes) AS working_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","starttime_working <= " => CURRENT_DATETIME),"","","","row");
                    $tt_npa = !empty($paln_data) ? $paln_data->working_npa : 0;
                    // $working_minutes = !empty($paln_data) ? $paln_data->working_minutes : 0;
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $tt_npa : 0;
                }else{
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                }
                // $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa: 0;
                $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
                $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
                $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);
                $plant_list = $this->ThingsConnectModel->get_plan_list($resource_id,$shift_date);

                $avaliable_minutes_all = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
                $daily_minutes = !empty($avaliable_minutes_all) ? $avaliable_minutes_all->available_minutes : 0;

                $achivement = 0;
                if(!empty($hourly_prod) && !empty($actual_production)){
                    $achivement = round(($actual_production / $hourly_prod) * 100,2);
                }

                $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
                $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                $rejection_parcentage = 0;
                if($total_rejection > 0){
                    $actualProd = $actual_production > 0 ? $actual_production : 1;
                    $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
                }

                // echo $this->db->last_query();
                $downtime_new = round($daily_minutes - $total_planned_production);
                $downtime_total = 0;
                $downtime_parcentage = 0;
                if($downtime_new > 0){
                    $downtime_total = $total_downtime + $downtime_count;
                    $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 0;
                    $downtime_parcentage  = round((($downtime_new / $daily_minutes)  * 100),2);
                    //$downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
                }


                $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
                $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);

                $shift_running_time = 0;
                if(strtotime($end_date) <= strtotime(CURRENT_DATETIME)){
                    // $shift_running_time = $minutes_diff;
                    $shift_running_time = $daily_minutes;
                }else{
                    $to_time = strtotime(CURRENT_DATETIME);
                    $from_time = strtotime($start_date);
                    $shift_running_time = round(abs($to_time - $from_time) / 60,2);
                }
                $availability_total = 0;
                if(!empty($total_planned_production)){
                    $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                    $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
                }
                $parformance_today = 0;
                $ideal_cycle_time = $this->ThingsConnectModel->get_ideal_cycle_time_new($model_id,$resource_id);

                // $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
                if(!empty($ideal_cycle_time)){
                    $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                    $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                    $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
                }
                // echo "ideal_cycle_time ".$ideal_cycle_time." Actual Production => ".$total_today_production." uptime =>".$total_planned_production."<br>";
                $total_quality = 0;
                if(!empty($actual_production)){
                    $total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
                }
                $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //

                $module_data = "";
                if(!empty($plant_list) && count($plant_list) > 1) {
                    // $module_data .= '<table class="table table-bordered" style="width: 50%; margin-bottom: 0;">'; 
                    foreach ($plant_list as $pkey => $prow) {
                        $module_data .= '<p>'.$prow->mould_name.'-'.round($prow->total_plan_production).',</p>';
                        // $module_data .= "<tr><td>".$prow->mould_name."</td><td>".round($prow->total_plan_production)."</td></tr>";
                    }
                    // $module_data .= "</table>";
                }else{
                    $module_data = $mould_name ?? '';
                }
                // columns data
                if($this->company_id == 100 || $this->company_id == 150){
                    $row_data->shift_date = date('d/m/Y',strtotime($shift_date));
                }else{
                    $row_data->shift_date = $shift_date;
                }
                // $row_data->shift_date = $shift_date;
                $row_data->machine_name = $locaiton->location_name ?? '';
                $row_data->mould_name = $module_data;
                $row_data->sap_code = $sap_code;
                $row_data->uptime_new = $uptime_new;
                $row_data->total_planned_production = $hourly_prod ?? 0;
                $row_data->production_weight = $production_weight ?? 0;
                $row_data->total_actual_production = $actual_production ?? 0;
                $row_data->total_difference = $hourly_prod - $actual_production;
                $row_data->total_achivement = $achivement;
                $row_data->total_shot = $total_shot;
                $row_data->total_rejection = $total_rejection;
                $row_data->rejection_parcentage = $rejection_parcentage;
                $row_data->rejection_reason = $rejection_reason;
                $row_data->rejection_array = $rejection_array;
                // $row_data->total_downtime = $total_downtime;
                $row_data->total_downtime = $downtime_total;
                $row_data->downtime_new = $downtime_new;
                $row_data->downtime_parcentage = $downtime_parcentage;
                $row_data->downtime_array = $downtime_array;
                $row_data->downtime_reason = $downtime_reason;
                $row_data->availability_total = $availability_total;
                $row_data->parformance_today = $parformance_today;
                $row_data->total_quality = $total_quality;
                $row_data->total_oee = $total_oee;
                $row_data->avaliable_minutes = $daily_minutes;
                $data_array[$j] = $row_data;
                $j++;
                // print_r($data_array);
            }
        }
        // exit();
        $this->data["model_ids_arr"] = $model_ids_arr;
        // echo "<pre>";print_r($this->data["model_ids_arr"]);exit();
        $this->data['data_array'] = $data_array;
        $this->load->view('things_connect/report/multi_daily_report_filter',$this->data);
    }
    /*TexFastern Shift Wise MIS Report */
    /*Nilesh*/
    public function shiftMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $data['resource_id'] = $resource_id;
        // $data['fromdate'] = $fromdate;
        // $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $data['users'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$this->company_id,"*",array("user_role"=>"3","deleted_at"=>"0000-00-00 00:00:00"));
        // echo "<pre>";print_r($data['users']);exit();
        $this->load->view('things_connect/report/mis_shift_report',$data);
    }
    /*TexFastern Shift Wise MIS Report Filter */
    public function filterShiftMISReport(){
        $resource_list = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $shift_id = $this->input->get("shift_id");
        $quarter_table = $this->input->get("quarter_table");
        $operator_id = $this->input->get("operator_id");
        $shift_date = date('Y-m-d',strtotime($fromdate));
        $data_array = array();
        if(!empty($resource_list)){
            $shift_data = $this->SitefunctionIot->get_data_by_id("tbl_shift","shift_id",$shift_id)[0] ?? array();
            if(!empty($shift_data)){
                $start_date = $shift_date.' '.$shift_data->start_time;
                $end_date = $shift_date.' '.$shift_data->end_time;
                if(strtotime($start_date) > strtotime($end_date)){
                    $end_date = date('Y-m-d H:i:s', strtotime('+1 day', strtotime($end_date)));
                }
            }else{
                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
                $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $start_date = $shift_date.' '.$startTime;
                if(strtotime($shift_start) >= strtotime(CURRENT_DATETIME)){
                    $start_date = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($shift_start)));
                }
                $end_date = date('Y-m-d H:i:s', strtotime('+1 day', strtotime($start_date)));
            }
            $j = 0;
 
            foreach ($resource_list as $key => $resource_id) {
                $locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
                $operator_assigned = !empty($locaiton->operator_assigned) ? explode(",", $locaiton->operator_assigned) : array(); 
                if(!empty($operator_id) && !in_array($operator_id,$operator_assigned)){
                    continue;
                }
                $minutes_diff = $this->ThingsConnectModel->getTotalShiftMinutes($this->company_id);
                // echo $minutes_diff;exit();
                if(!empty($quarter_table) && $quarter_table != 'current_q'){
                    $tablename = "plc_floattable_".$resource_id."_".$quarter_table;
                }else{
                    $tablename = "plc_floattable_".$resource_id."_countbool";
                }
                $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
                $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 

                $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
                $production_tag = "";
                if(!empty($productionTagList)){
                    $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                    if($rCheck->num_rows() > 0) {
                        $production_tag = "tag".$productionTagList->tag_id;
                    }
                }
                $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
                $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
                $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
                $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';
                $row_data = new stdClass();
                $selected_day = date('l', strtotime($shift_date));
                $mould_name = '';
                $active_cavities = 1;
                $hourly_prod = 0;
                $actual_production = 0;
                $total_today_production = 0;
                $reason_date = $shift_date;
                $total_shot = 0;
                $downtime_count = 0;$total_downtime = 0;$downtime_count = 0;
                $downtime_array = array();$downtime_reason = "";$tt_downtime = 0;
                $total_planned_production = 0;
                $production_weight = 0;
                $sap_code = "";
                $arg_arr = array("resource_id"=>$resource_id,"starttime"=>$start_date,"endtime"=>$end_date);
                $total_npa = 0;
                $pp_prod = 0;
                $planned_data = $this->ThingsConnectModel->get_shift_planned_production($arg_arr);
                // echo "<pre>";print_r($planned_data);exit();
                if(!empty($planned_data)){
                    foreach ($planned_data as $key => $ddrow) {

                        $minutes_diff = $ddrow->available_minutes ?? 0;
                        $cavity_weight = !empty($ddrow->cavity_weight) ? round($ddrow->cavity_weight / 1000,7) : 0;
                        $prod_plan = round($cavity_weight * $minutes_diff,2);
                        $pp_prod = $pp_prod + $prod_plan;
                        $active_cavities = $ddrow->active_cavities ?? 1; 

                        $mould_name = $ddrow->mould_name ?? ''; 
                        $pr_st_date = $ddrow->starttime ?? ''; 
                        $pr_se_date = $ddrow->endtime ?? ''; 
                        $cavity_weight = $ddrow->cavity_weight ?? 0;
                        $prod_plan = $ddrow->total_plan_production ?? 0;
                        $active_cavities = $ddrow->active_cavities ?? 1; 
                        $sap_code = $ddrow->sap_code ?? 1; 
                        $total_npa = ($total_npa + ($ddrow->hourly_npa ?? 0));
                        $daily_minutes = $ddrow->available_minutes ?? 0;
                        if(!empty($cavity_weight) && !empty($prod_plan)){
                            $rpod_weg = round($prod_plan * $cavity_weight,3);
                        }else{
                            $rpod_weg = $prod_plan;
                        }
                        // $pp_prod = $pp_prod + $prod_plan;
                        $production_weight = $production_weight + $rpod_weg;

                        $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date);
                        $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                        $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                        $md_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight / 1000,2) : 0;
                        // $md_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                        $total_shot = $total_shot + ($tag_data->$production_tag ?? 0);
                        $actual_production = $actual_production + $md_production;

                        $mdtotal_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
                        $total_today_production = $total_today_production + $mdtotal_production;
                        $array_downtime= array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $downtime = $this->IOTModel->getUptime($array_downtime);
                        $tt_downtime = $tt_downtime + $downtime;
                            

                        $array_uptime = array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"1");
                        $total_timeup = $this->IOTModel->getUptime($array_uptime);
                        $uptimetotal = !empty($total_timeup) ? $total_timeup : 0;
                        $total_planned_production = $total_planned_production + $uptimetotal;
                        
                    }
                    $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
                    $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
                    $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);

                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                    $achivement = 0;
                    if(!empty($pp_prod) && !empty($actual_production)){
                        $achivement = round(($actual_production / $pp_prod) * 100,2);
                    }
                    $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
                    $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                    $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                    $rejection_parcentage = 0;
                    if($total_rejection > 0){
                        $actualProd = $actual_production > 0 ? $actual_production : 1;
                        $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
                    }
                    $minutes_diff_new = $daily_minutes ?? 0;
                    $downtime_new = round($minutes_diff_new - $total_planned_production);
                    $downtime_total = 0;
                    $downtime_parcentage = 0;
                    if($total_downtime > 0){
                        $downtime_total = $total_downtime + $downtime_count;
                        $downtime_parcentage  = round((($downtime_new / $minutes_diff_new)  * 100),2);
                    }
                    $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
                    $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);
                    $shift_running_time = $daily_minutes;
                    $availability_total = 0;
                    if(!empty($pp_prod)){
                        $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                        $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
                    }
                    $parformance_today = 0;
                    $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
                    if(!empty($ideal_cycle_time)){
                        $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                        $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                        if($this->company_id == 113){
                            $parformance_today = round(($actuprod / ($totaltimeup / $ideal_cycle_time)) * 100,2);
                        }else{
                            $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
                        }
                    }
                    $total_quality = 0;
                    if(!empty($actual_production)){
                        $total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
                    }
                    $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); 

                    // columns data
                    $row_data->shift_date = $shift_date;
                    $row_data->machine_name = $locaiton->location_name ?? '';
                    $row_data->mould_name = $mould_name;
                    $row_data->sap_code = $sap_code;
                    $row_data->total_planned_production = $pp_prod ?? 0;
                    $row_data->production_weight = round($production_weight / 1000,2);
                    $row_data->total_actual_production = $actual_production ?? 0;
                    // $row_data->total_actual_production = round($actual_production / 1000,2);
                    $row_data->total_difference = round($actual_production - $pp_prod,2);
                    $row_data->total_achivement = $achivement;
                    $row_data->total_shot = $total_shot;
                    $row_data->total_rejection = $total_rejection;
                    $row_data->rejection_parcentage = $rejection_parcentage;
                    $row_data->rejection_reason = $rejection_reason;
                    $row_data->rejection_array = $rejection_array;
                    // $row_data->total_downtime = $total_downtime;
                    $row_data->total_downtime = $downtime_total;
                    $row_data->downtime_new = $downtime_new;
                    $row_data->downtime_parcentage = $downtime_parcentage;
                    $row_data->downtime_array = $downtime_array;
                    $row_data->downtime_reason = $downtime_reason;
                    $row_data->availability_total = $availability_total;
                    $row_data->parformance_today = $parformance_today;
                    $row_data->total_quality = $total_quality;
                    $row_data->total_oee = $total_oee;
                    $row_data->avaliable_minutes = $daily_minutes;
                    $data_array[$j] = $row_data;
                    $j++;

                }else{
                    $pttotal_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$start_date,$end_date);
                    // echo $this->db->last_query(); echo "<br>";
                    $total_shot = $pttotal_shot ?? 0; 
                    // columns data
                    $row_data->shift_date = $shift_date;
                    $row_data->machine_name = $locaiton->location_name ?? '';
                    $row_data->mould_name = '';
                    $row_data->sap_code = '';
                    $row_data->total_planned_production = 0;
                    $row_data->production_weight = 0;
                    $row_data->total_actual_production = 0;
                    $row_data->total_difference = 0;
                    $row_data->total_achivement = 0;
                    $row_data->total_shot = $total_shot;
                    $row_data->total_rejection = 0;
                    $row_data->rejection_parcentage = 0;
                    $row_data->rejection_reason = 0;
                    $row_data->rejection_array = 0;
                    // $row_data->total_downtime = $total_downtime;
                    $row_data->total_downtime = 0;
                    $row_data->downtime_new = 0;
                    $row_data->downtime_parcentage = 0;
                    $row_data->downtime_array = 0;
                    $row_data->downtime_reason = 0;
                    $row_data->availability_total = 0;
                    $row_data->parformance_today = 0;
                    $row_data->total_quality = 0;
                    $row_data->total_oee = 0;
                    $row_data->avaliable_minutes = 0;
                    $data_array[$j] = $row_data;
                    $j++;

                }
            }
        }
        $this->data['data_array'] = $data_array;
        $this->load->view('things_connect/report/mis_shift_report_filter',$this->data);
        // $this->load->view('things_connect/report/multi_daily_report_filter',$this->data);
    }
    /*End Work Nilesh*/
    public function plan_production(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $matrix = $this->input->get("matrix");
        $fromdate = $this->input->get("fromdate");
        // $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }

        if(!$matrix){
            $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
            $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        }else{
            $data['machine_list'] = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id);
        }
        if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
            }
        }
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $this->load->view('things_connect/report/plan_production_report',$data);
    }
    public function plan_production_filter(){
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        $this->data['resource'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->data['result'] = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",array("report_date"=>$fromdate,"production_status"=>"0"),'id');
        // echo "<pre>";print_r($this->data['result']);exit();
        $this->load->view('things_connect/report/plan_production_report_filter_new',$this->data);

        // $this->data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        // $tablename = "plc_floattable_".$resource_id."_countbool"; 
        // $planned_typet = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type as planned_type",array(),"","","","row");
        // $this->data['planned_type'] = !empty($planned_typet) ? $planned_typet->planned_type : 'time'; 
        // $this->data['fromdate'] = $fromdate;
        // $this->data['resource_id'] = $resource_id;
        // $this->data['company_id'] = $this->company_id;
        // $this->load->view('things_connect/report/plan_production_report_filter',$this->data);
    }
    public function skuPlanProductionReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $this->data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $location_id = $this->data['machine_list'][0]->location_id ?? 0;
        $this->data['resource_id'] = $location_id;
        $this->data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $this->load->view('things_connect/report/sku_report/sku_production_report',$this->data);
    }
    public function skuPlanProductionReportFilter(){
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table != 'current_q'){
            $tablename = $quarter_table;
        }else{
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }
        $this->data['plann_data'] = $this->SitefunctionIot->get_production_data($resource_id,$fromdate,$todate);
        // echo "<pre>";print_r($this->data['plann_date']);exit();
        $this->data['startTime'] = strtotime($fromdate);
        $this->data['endTime'] = strtotime($todate);
        $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $this->data['tag_id'] = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $this->data['production_tag'] = "tag".$productionTagList->tag_id;
            }
        }
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $this->data['shift_hours'] = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $this->data['working_days'] = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $this->data['shift_starttime'] = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $this->data['locaiton'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->data['labelList'] = array("Total Ok","Machine","Avg Cycle Time","Planned","Actual","Difference");
        $this->data['resource_id'] = $resource_id;
        $this->data['tablename'] = $tablename;
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('things_connect/report/sku_report/sku_production_report_filter',$this->data);
    }
    /*Textile SKU Report */
    /* Nilesh */
    public function texSKUReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $this->data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $this->data['resource_id'] = $this->data['machine_list'][0]->location_id ?? 0;
        $this->data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$this->data['resource_id'],"*",array("table_type"=>"countbool"),"table_id","asc");
        // print_r($this->data['quarter_data']);exit();
        $this->load->view('things_connect/report/sku_report/tax_sku_report',$this->data);
    }
    /*End Work Nilesh*/
    public function getTableListBoolean(){
        $resource_id = $this->input->get("resource_id");
        $quarter_data = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$resource_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        echo json_encode($quarter_data);exit();
    }
    public function texSKUFilter(){
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $quarter_table = $this->input->get('quarter_table');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }else{
            $tablename = $quarter_table;
        }
        $this->data['plann_data'] = $this->SitefunctionIot->get_production_data($resource_id,$fromdate,$todate);
        // echo "<pre>";print_r($this->data['plann_date']);exit();
        $this->data['startTime'] = strtotime($fromdate);
        $this->data['endTime'] = strtotime($todate);
        $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $this->data['tag_id'] = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        if(!empty($productionTagList)){
            $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
            if($rCheck->num_rows() > 0) {
                $this->data['production_tag'] = "tag".$productionTagList->tag_id;
            }
        }
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $this->data['shift_hours'] = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $this->data['working_days'] = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
        $this->data['shift_starttime'] = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $this->data['locaiton'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->data['labelList'] = array("Total Ok","Machine","Avg Cycle Time","Planned","Actual","Difference");
        $this->data['resource_id'] = $resource_id;
        $this->data['tablename'] = $tablename;
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('things_connect/report/sku_report/tax_sku_report_filter',$this->data);
    }
    public function iotConsumptionReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        // echo "<pre>";print_r($data);exit();
        $this->load->view('things_connect/report/consumption/consumption_report',$data);
    }
    public function iotConsumptionReportFilter(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $location_id = $this->input->get("location_id");
        $quarter_table = $this->input->get("quarter_table");
        $data['report_data'] = $this->ThingsConnectModel->consuption_report_data($this->module_id,$location_id);
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $data['shift_hours'] = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $data['start_Time'] = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
        $data['resource_id'] = $data['report_data'][0]->location_id ?? 0;
        $data['fromdate'] = date('Y-m-d',strtotime($fromdate));
        $data['todate'] = date('Y-m-d',strtotime($todate));
        $data['quarter_table'] = $quarter_table;
        $data['module_id'] = $this->module_id;
        $this->load->view('things_connect/report/consumption/consumption_report_filter',$data);

    }
    /*Daily Production Textile Report */
    /* Niles */
    public function textileDailyMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $location_id = $data['machine_list'][0]->location_id ?? 0;
        $data['quarter_data'] = $this->SitefunctionIot->get_data_by_id("plc_floattable_table_list","resource_id",$location_id,"*",array("table_type"=>"countbool"),"table_id","asc");
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        // $this->load->view('things_connect/report/mis_daily_report',$data);
        $this->load->view('things_connect/report/tex/daily_mis_tex_report',$data);
    }
    /*Daily Production Textile Report Filter */
    public function textileDailyMISReportFilter(){
        $resource_id = $this->input->get('resource_id');
        $quarter_table = $this->input->get('quarter_table');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        if(!empty($quarter_table) && $quarter_table == 'current_q'){
            $tablename = "plc_floattable_".$resource_id."_countbool";
        }else{
            if($quarter_table != '' && $this->db->table_exists($quarter_table)){
                $tablename = $quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
        }
        $arg_array = array("resource_id"=>$resource_id,"tablename"=>$tablename);
        $this->data['data_array'] = $this->ThingsConnectModel->dayWiseProductionData($arg_array,$fromdate,$todate,"textile");
        $this->load->view('things_connect/report/tex/daily_mis_tex_report_filter',$this->data);
    }
    /*End Daily textile production report */
    /*End Work Nilesh*/

    public function iotConsumptionReportHourly(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $this->load->view('things_connect/report/consumption/hourly_consumption_report',$data);
    }
    public function iotConsumptionReportHourlyFilter(){
        $from_date = $this->input->get("fromdate");
        $quarter_table = $this->input->get("quarter_table");
        $location_id = $this->input->get("location_id");
        $shift_id = $this->input->get('shift_id');
        $data['from_date'] = date('Y-m-d',strtotime($from_date));
        $data['quarter_table'] = $quarter_table;
        $data['resource_id'] = $location_id;
        $data['resource'] = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        // $data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        $data['shift_hours'] = $this->ComputerVisionModel->shift_Hours_list($this->company_id,$shift_id);
        $data['report_data'] = $this->ThingsConnectModel->consuption_report_data($this->module_id,$location_id);
        $data['module_id'] = $this->module_id;
        // echo "<pre>";print_r($data['report_data']);exit();
        $this->load->view('things_connect/report/consumption/hourly_consumption_report_filter',$data);
    }
    /*Texttile Multi Resource Production Report*/
    /*Nilesh*/
    public function texMultiMISReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $tag_id = $this->input->get("tag_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        
        if(!empty($resource_id) && $resource_id > 0){
            $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
            }
        }
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['todate'] = $todate;
        $data['tag_id'] = $tag_id;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['quarter_data'] = $this->IOTReportModel->get_quarter("countbool");
        $this->load->view('things_connect/report/tex/tex_multi_daily_report',$data);
    }
    /*Textile Multi Resource Production Report Fitler */
    public function texMultiMISReportFilter(){
        $resource_list = $this->input->get('resource_id');
        $tag_id = $this->input->get('tag_id');
        $fromdate = $this->input->get('fromdate');
        $todate = $this->input->get('todate');
        $shift_id = $this->input->get('shift_id');
        $quarter_table = $this->input->get('quarter_table');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-7 days'));
            $todate = date('Y-m-d');
        }
        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        if(empty($resource_list) && count($resource_list) <= 0){
            return false;
        }
        $data_array = array();
        $j = 0;

        $npa_count = $this->ThingsConnectModel->get_npa($this->company_id);
        $total_npa = $npa_count ?? 0;

        // echo "<pre>";
        $model_ids_arr = array();
        foreach ($resource_list as $key => $resource_id) {
            $locaiton = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
            $minutes_diff = $this->ThingsConnectModel->getTotalShiftMinutes($this->company_id);
            // echo $minutes_diff;exit();
            if(!empty($quarter_table) && $quarter_table != 'current_q'){
                $tablename = "plc_floattable_".$resource_id."_".$quarter_table;
            }else{
                $tablename = "plc_floattable_".$resource_id."_countbool";
            }
            $tags_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            $tag_id = !empty($tags_list) ? 'tag'.$tags_list->tag_id : ''; 

            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            // echo "<pre>";print_r($productionTagList);exit;
            $production_tag = "";
            if(!empty($productionTagList)){
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    $production_tag = "tag".$productionTagList->tag_id;
                }
            }
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
            $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
            $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();
            $start_Time = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';
            $startEndTime = !empty($shiftStart->end_time) ? $shiftStart->end_time : '00:00:00';

            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $row_data = new stdClass();
                $shift_date = date('Y-m-d', $i);
                $selected_day = date('l', strtotime($shift_date));

                $start_date = $shift_date.' '.$start_Time;
                $end_date = date("Y-m-d H:i:s", strtotime('+'.$shift_hours.' hours', strtotime($start_date)));
                $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$shift_date);
                $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
                $mould_name = '';
                $active_cavities = 1;
                $hourly_prod = 0;
                if(!empty($plannedProd_data)){
                    $model_id = !empty($plannedProd_data->mould_id) ? $plannedProd_data->mould_id : 0;
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                    $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                    $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;
                    // $cavity_weight = $model_data->cavity_weight ?? 0;
                    $pln_p = !empty($plannedProd_data->total_plan_production) ? $plannedProd_data->total_plan_production : 0;
                    
                    $p_start_time = !empty($plannedProd_data->start_time) ? $plannedProd_data->start_time : '00:00:00';
                    $p_start_date = !empty($plannedProd_data->start_date) ? $plannedProd_data->start_date : date("Y-m-d");
                    $p_end_time = !empty($plannedProd_data->end_time) ? $plannedProd_data->end_time : '00:00:00';
                    $p_end_date = !empty($plannedProd_data->end_date) ? $plannedProd_data->end_date : date("Y-m-d");
                    $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$this->company_id);
                    if($total_minutes_active > 0){
                        $tt_prod = round($pln_p / $total_minutes_active,2);
                        // $hourly_prod = $tt_prod * $minutes_diff;
                    }
                }
                // $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$shift_date),"","","","row");

                // $hourly_prod = !empty($result_plant) ? $result_plant->total_plan_production : 0;
                $actual_production = 0;
                $total_today_production = 0;
                $reason_date = $shift_date;
                $total_shot = 0;
                $downtime_count = 0;$total_downtime = 0;$downtime_count = 0;
                $downtime_array = array();$downtime_reason = "";$tt_downtime = 0;
                $total_planned_production = 0;
                $production_weight = 0;
                $prod_data = $this->ThingsConnectModel->get_active_model($resource_id,$shift_date);
                // echo '<pre>';print_r($prod_data);exit();
                $hourly_prod = 0;
                if(!empty($prod_data)){
                    foreach ($prod_data as $ddkey => $ddrow) {
                        $pr_st_date = $ddrow->starttime ?? ''; 
                        $pr_se_date = $ddrow->endtime ?? ''; 
                        $minutes_diff = $ddrow->available_minutes ?? 0;
                        $cavity_weight = !empty($ddrow->cavity_weight) ? round($ddrow->cavity_weight / 1000,7) : 0;
                        // $prod_plan = $ddrow->total_plan_production ?? 0;
                        $prod_plan = round($cavity_weight * $minutes_diff,2);
                        $hourly_prod = $hourly_prod + $prod_plan;
                        $active_cavities = $ddrow->active_cavities ?? 1; 
                        $array_arg = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date);
                        $tag_data = $this->IOTModel->get_count_bool_data($array_arg);
                        $reason_date = !empty($tag_data) && !empty($tag_data->shift_time) ? date('Y-m-d',strtotime($tag_data->shift_time)) : $shift_date;
                        $md_production = !empty($tag_data->$production_tag) ? round($tag_data->$production_tag * $cavity_weight,2) : 0;

                        // $md_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                        $actual_production = $actual_production + $md_production;

                        $mdtotal_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
                        $total_today_production = $total_today_production + $mdtotal_production;

                        $pttotal_shot = $this->ThingsConnectModel->getActualShotFilter($resource_id,$production_tag,$pr_st_date,$pr_se_date);
                        $total_shot = $total_shot + $pttotal_shot;  

                        $array_downtime= array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"0");
                        $downtime = $this->IOTModel->getUptime($array_downtime);
                        $tt_downtime = $tt_downtime + $downtime;

                        $array_uptime = array("table_name"=>$tablename,"fromdate"=>$pr_st_date,"todate"=>$pr_se_date,"tag_id"=>$tag_id,"tag_status"=>"1");
                        $total_timeup = $this->IOTModel->getUptime($array_uptime);
                        $uptimetotal = !empty($total_timeup) ? $total_timeup : 0;
                        $total_planned_production = $total_planned_production + $uptimetotal;
                    }
                }
                $tt_npa = 0;
                if(strtotime(date('Y-m-d')) == strtotime($shift_date)){
                    $paln_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_hourly_npa) AS working_npa,SUM(available_minutes) AS working_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0","starttime_working <= " => CURRENT_DATETIME),"","","","row");
                    $tt_npa = !empty($paln_data) ? $paln_data->working_npa : 0;
                    // $working_minutes = !empty($paln_data) ? $paln_data->working_minutes : 0;
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $tt_npa : 0;
                }else{
                    $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa : 0;
                }
                // $total_downtime = !empty($tt_downtime) ? $tt_downtime - $total_npa: 0;
                $downtime_reason = $this->SitefunctionIot->get_downtime_reason($resource_id,$shift_date);
                $downtime_array = $this->SitefunctionIot->get_downtime_reason_list($resource_id,$shift_date);
                $downtime_count = $this->SitefunctionIot->get_downtime_count($resource_id,$shift_date);
                $plant_list = $this->ThingsConnectModel->get_plan_list($resource_id,$shift_date);

                $avaliable_minutes_all = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(available_minutes) AS available_minutes",array("DATE(report_date)"=>$shift_date,"production_status"=>"0"),"","","","row");
                $daily_minutes = !empty($avaliable_minutes_all) ? $avaliable_minutes_all->available_minutes : 0;

                $achivement = 0;
                if(!empty($hourly_prod) && !empty($actual_production)){
                    $achivement = round(($actual_production / $hourly_prod) * 100,2);
                }

                $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>substr($tag_id, 3),"reason_date"=>$reason_date);
                $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                $rejection_parcentage = 0;
                if($total_rejection > 0){
                    $actualProd = $actual_production > 0 ? $actual_production : 1;
                    $rejection_parcentage = round((($total_rejection / $actualProd) * 100),2);
                }

                // echo $this->db->last_query();
                $downtime_new = round($minutes_diff - $total_planned_production);
                $downtime_total = 0;
                $downtime_parcentage = 0;
                if($total_downtime > 0){
                    $downtime_total = $total_downtime + $downtime_count;
                    $minutes_diff_new = $minutes_diff > 0 ? $minutes_diff : 0;
                    $downtime_parcentage  = round((($downtime_new / $minutes_diff)  * 100),2);
                    //$downtime_parcentage  = round((($total_downtime / $minutes_diff_new)  * 100),2);
                }

                $rejection_reason = $this->SitefunctionIot->get_rejection_reason($resource_id,substr($tag_id, 3),$shift_date);
                $rejection_array = $this->SitefunctionIot->get_rejection_reason_new($resource_id,substr($tag_id, 3),$shift_date);

                $shift_running_time = 0;
                if(strtotime($end_date) <= strtotime(CURRENT_DATETIME)){
                    // $shift_running_time = $minutes_diff;
                    $shift_running_time = $daily_minutes;
                }else{
                    $to_time = strtotime(CURRENT_DATETIME);
                    $from_time = strtotime($start_date);
                    $shift_running_time = round(abs($to_time - $from_time) / 60,2);
                }
                $availability_total = 0;
                if(!empty($hourly_prod)){
                    // echo "plan prod ".$total_planned_production.' shiftruninng '.$shift_running_time;
                    // exit();
                    $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
                    $availability_total = round((($total_planned_production / $shiftruninng) * 100),2);
                }
                $parformance_today = 0;
                $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
                if(!empty($ideal_cycle_time)){
                    $totaltimeup = !empty($total_planned_production) ? $total_planned_production : 1;
                    $actuprod = !empty($total_today_production) ? $total_today_production : 1;
                    $parformance_today = round(((($ideal_cycle_time * $actuprod) / $totaltimeup) * 100),2);
                }
                $total_quality = 0;
                if(!empty($actual_production)){
                    $total_quality = round(((($actual_production - $total_rejection) / $actual_production) * 100),2);
                }
                $total_oee = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //

                $module_data = "";
                if(!empty($plant_list) && count($plant_list) > 1) {
                    // $module_data .= '<table class="table table-bordered" style="width: 50%; margin-bottom: 0;">'; 
                    foreach ($plant_list as $pkey => $prow) {
                        $module_data .= '<p>'.$prow->mould_name.'-'.round($prow->total_plan_production).',</p>';
                        // $module_data .= "<tr><td>".$prow->mould_name."</td><td>".round($prow->total_plan_production)."</td></tr>";
                    }
                    // $module_data .= "</table>";
                }else{
                    $module_data = $mould_name ?? '';
                }
                // columns data
                $row_data->shift_date = $shift_date;
                $row_data->machine_name = $locaiton->location_name ?? '';
                $row_data->mould_name = $module_data;
                $row_data->total_planned_production = $hourly_prod ?? 0;
                $row_data->production_weight = $production_weight ?? 0;
                $row_data->total_actual_production = $actual_production ?? 0;
                $row_data->total_difference = $actual_production - $hourly_prod;
                $row_data->total_achivement = $achivement;
                $row_data->total_shot = $total_shot;
                $row_data->total_rejection = $total_rejection;
                $row_data->rejection_parcentage = $rejection_parcentage;
                $row_data->rejection_reason = $rejection_reason;
                $row_data->rejection_array = $rejection_array;
                // $row_data->total_downtime = $total_downtime;
                $row_data->total_downtime = $downtime_total;
                $row_data->downtime_new = $downtime_new;
                $row_data->downtime_parcentage = $downtime_parcentage;
                $row_data->downtime_array = $downtime_array;
                $row_data->downtime_reason = $downtime_reason;
                $row_data->availability_total = $availability_total;
                $row_data->parformance_today = $parformance_today;
                $row_data->total_quality = $total_quality;
                $row_data->total_oee = $total_oee;
                $row_data->avaliable_minutes = $daily_minutes;
                $data_array[$j] = $row_data;
                $j++;
                // print_r($data_array);
            }
        }
        // exit();
        $this->data["model_ids_arr"] = $model_ids_arr;
        $this->data['data_array'] = $data_array;
        $this->load->view('things_connect/report/tex/tex_multi_daily_report_filter',$this->data);
    }
    /*End Work Nilesh*/
    // @Nilesh@09052024#downtime report new
    public function downtimeReport(){
        $static_module_id = $this->input->get("module_id");
        if(!empty($static_module_id)){
            $this->module_id = $static_module_id;
        }
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id") ?? $this->input->get("location_id");
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $shift_id = $this->input->get("shift_id");
        $rid = $this->input->get("rid");
        if(!empty($rid)){
            $data['report_data'] = $this->Sitefunction->getIdWiseData("tbl_iot_report_label","id",$rid);
        }
        $data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        if(!empty($resource_id) && $resource_id > 0){
            // $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
        }else{
            if(count($data['machine_list']) > 0) {
                // $data['tag_list'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$data['machine_list'][0]->location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"));
                $resource_id = $data['machine_list'][0]->location_id ?? 0;
            }
        }
        $data['resource_id'] = $resource_id;
        $data['fromdate'] = $fromdate;
        $data['shift_list'] = $this->Sitefunction->getIdWiseDataAllData("tbl_shift","company_id",$this->company_id);
        $data['shift_id'] = !empty($shift_id) ? $shift_id : $data['shift_list'][0]->shift_name;
        $this->load->view('computer_vision/iot_report/downtime_report/downtime_report',$data);
    }
    public function downtimeReportFilter(){
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get('fromdate');
        $shift_id = $this->input->get('shift_id');
        if($fromdate){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }
        $this->data['fromdate'] = $fromdate;
        $this->data['shift_id'] = $shift_id;
        $this->data['resource_id'] = $resource_id;
        $this->data['company_id'] = $this->company_id;
        $arg_array = array("resource_id"=>$resource_id,"fromdate"=>$fromdate,"shift_id"=>$shift_id);
        $this->data['data_array']= $this->ThingsConnectModel->getDowntimeData($arg_array);
        // echo "<pre>";print_r($this->data);exit;
        $this->load->view('computer_vision/iot_report/downtime_report/downtime_report_filter',$this->data);
    }
    // end

    //@Nilesh@09072024##date wise rejection report 
    public function rejectionReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
        // echo $this->db->last_query();
        // echo "<pre>";print_r($data);exit;
        $this->load->view("things_connect/report/rejection_report/rejection_report",$this->data);

    }
    // @NIlesh@09072024##Rejection report filter 
    public function rejectionReportFilter(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $today = date('Y-m-d');
        if(!empty($fromdate)){
            $today = date("Y-m-d",strtotime($fromdate));
        }
        $rejection_form_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$this->module_id,"linked_rejection_form_id")[0]->linked_rejection_form_id ?? 0;
        $this->data['form_open_url'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$rejection_form_id,"nc_form_open_url")[0]->nc_form_open_url ?? "";
        // echo $this->data['form_open_url'];exit;
        $this->data['production_tag'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";
        $this->data['table_name'] = $this->SitefunctionIot->get_table($resource_id,$today);
        // echo "<pre>";print_r($this->data);exit;
        $this->data['result'] = $this->ThingsConnectReportModel->getRejectionData($resource_id,$today);
        $this->load->view("things_connect/report/rejection_report/rejection_report_filter",$this->data);
    }
    // end

    //@Nilesh@09072024##date wise rejection report 
    public function dailyDowntimeReport(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $this->data['machine_list'] = $this->IOTModel->moduleWiseLoction($this->module_id);
        $this->load->view("things_connect/report/downtimeReport/downtime_report",$this->data);

    }
    // @NIlesh@09072024##Rejection report filter 
    public function dailyDowntimeReportFilter(){
        $resource_id = $this->input->get("resource_id");
        $fromdate = $this->input->get("fromdate");
        $today = date('Y-m-d');
        if(!empty($fromdate)){
            $today = date("Y-m-d",strtotime($fromdate));
        }
        // $rejection_form_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$this->module_id,"linked_rejection_form_id")[0]->linked_rejection_form_id ?? 0;
        // $this->data['form_open_url'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$rejection_form_id,"nc_form_open_url")[0]->nc_form_open_url ?? "";
        // echo $this->data['form_open_url'];exit;
        $this->data['production_tag'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"CONCAT('tag',tag_id) AS tag_id",array("parameter_datatype"=>"23","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"counter"),"","","","row")->tag_id ?? "";

        $this->data['status_tag'] = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$rid,"CONCAT('tag',tag_id) AS tag_id",array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row")->tag_id ?? "";

        $this->data['table_name'] = $this->SitefunctionIot->get_table($resource_id,$today);
        // echo "<pre>";print_r($this->data);exit;
        $this->data['result'] = $this->ThingsConnectReportModel->getDowntimeData($resource_id,$today);
        $this->load->view("things_connect/report/downtimeReport/downtime_report_filter",$this->data);
    }
    // end
    // @Nilesh@16072024##form wizard for downtime add
    public function downtimeAdd(){
        $this->load->view("things_connect/report/downtimeReport/downtime_add_form",$this->data);
    }
}