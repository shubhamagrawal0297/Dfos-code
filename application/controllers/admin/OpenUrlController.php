<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class OpenUrlController extends CI_Controller {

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
        $this->load->model('IOTModel');
        $this->load->model('ThingsConnectModel');
        $this->load->model('ComputerVisionModel');
        $this->load->model('DigitalTwinModel');
    }

    public function plcLatlongView(){
        $query = $this->db->query("SELECT tag2800 as latitude,tag2801 as longitude FROM plc_floattable_6533 ORDER BY id DESC LIMIT 1");
        $latlong_data = $query->row();
        $this->load->view("openurls/latlongview",["latlong_data"=>$latlong_data]);
    }
    public function pm_dashboard(){
        $module_id = 754;
        $company_id = 106;
        $this->data['selectedModule'] = $this->Sitefunction->getIdWiseData("modules","module_id",$module_id);
        $this->data['module_id'] = $module_id;
        $this->data['site_list'] = $this->FormViaFormDashboardModel->getAuditSiteList($module_id,$company_id);
        $this->data['month_audit'] = $this->FormViaFormDashboardModel->getMonthWiseSchedVsActual($module_id,$company_id);
        $this->data['plant_list'] = $this->FormViaFormDashboardModel->getAuditPlantList((!empty($this->data['site_list'][0]) ? $this->data['site_list'][0]->site_id : 0),$module_id);

        $this->load->view('openurls/pm_dashboard',$this->data);
    }
    public function getPlantList(){
        $site_id = $this->input->get('site_id');
        $module_id = 754;
        $plant_list =  $this->FormViaFormDashboardModel->getAuditPlantList($site_id,$module_id);
        echo json_encode($plant_list);
        exit();
    }public function getAreaList(){
        $module_id = 754;
        $plant_id = $this->input->get('plant_id');
        $area_list =  $this->FormViaFormDashboardModel->getAuditAreaList($plant_id,$module_id);
        echo json_encode($area_list);
        exit();
    }public function getResourceList(){
        $module_id = 754;
        $area_id = $this->input->get('area_id');
        $resources_list =  $this->FormViaFormDashboardModel->getAuditLocationList($area_id,$module_id);
        echo json_encode($resources_list);
        exit();
    }public function getSubResourceList(){
        $module_id = 754;
        $resource_id = $this->input->get('resource_id');
        $resources_list =  $this->Sitefunction->getIdWiseDataAllData("subresources","resource_id",$resource_id);
        echo json_encode($resources_list);
        exit();
    }
    public function plannedVsActualFilter(){
        $module_id = 754;
        $company_id = 106;
        $site_id = $this->input->get("site_id");
        $plant_id = $this->input->get("plant_id");
        $area_id = $this->input->get("area_id");
        $resource_id = $this->input->get("resource_id");
        $sub_resource_id = $this->input->get("sub_resource_id");
        $todate = $this->input->get("todate");
        $fromdate = $this->input->get("fromdate");
        $array_arg_new = array("site_id"=>$site_id,"plant_id"=>$plant_id,"area_id"=>$area_id,"resource_id"=>$resource_id,"sub_resource_id"=>$sub_resource_id,"fromdate"=>$fromdate,"todate"=>$todate,"module_id"=>$module_id,"company_id"=>$company_id);

        $data['user_audit'] = $this->FormViaFormDashboardModel->getUserWiseScheduleVsActual($array_arg_new);
        $data['plant_audit'] = $this->FormViaFormDashboardModel->getPlantWiseScheduleVsActual($array_arg_new);
        // $data['month_audit'] = $this->FormViaFormDashboardModel->getMonthWiseSchedVsActual($array_arg_new);

        $total_submission = $this->FormViaFormDashboardModel->gettotalAuditSumitted($array_arg_new);
        $planned_audit = $this->FormViaFormDashboardModel->schedulePlannedAudit($array_arg_new);
        $planned_audit = !empty($planned_audit) ? $planned_audit : 0;
        // echo $planned_audit;exit();
        $total_submission = !empty($total_submission) ? $total_submission : 0;

        $pending_audits = round(($planned_audit - $total_submission),2);
        $data['pending_audits'] = $pending_audits; 
        $data['total_submission'] = $total_submission; 

        echo json_encode($data);
        exit();
    }

    // Thing connect module
    /*public function shopViewNew($resource_id){
        $type = $this->input->get('type');
        $this->data['machine_data'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $company_id = $this->data['machine_data']->company_id ?? 0;
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
            // strtotime('2022-10-03')
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $vartual_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $vartual_tag = !empty($vartual_data) ? 'tag'.$vartual_data->tag_id : ''; 
        $machine_status = $this->IOTModel->lastActiveStatusCountbool($resource_id,$vartual_tag);
        $countStatus = $this->IOTModel->count_bool_status($resource_id,$vartual_tag);
        // echo $this->db->last_query();exit();
        $machine_planned = $this->IOTModel->checkMachinePlan($resource_id);
        $last_active_status = $this->IOTModel->lastActiveStatus($resource_id);
        $this->data['mstatus'] = !empty($countStatus) && $countStatus != false ? 'Running' : 'Breakdown';
        if(!empty($type) && $type == 'textile'){
            $this->data['plan_data'] = $this->ThingsConnectModel->get_machine_data($resource_id,$fromdate,$company_id,'textile');
        }else{
            $this->data['plan_data'] = $this->ThingsConnectModel->get_machine_data($resource_id,$fromdate,$company_id);
        }
        $this->data['current_hour_production'] =  $this->data['plan_data']['current_hour_production'] ?? 0;
        //echo "<pre>";print_r($this->data['plan_data']);exit();
        //$this->data['machine_data']->active_model = $this->ThingsConnectModel->getActiveModelResourceWise($resource_id);
        $this->data['machine_data']->active_model = $this->ThingsConnectModel->get_active_sku($resource_id,$fromdate);
        $this->data['machine_data']->modeldata = $this->ThingsConnectModel->get_active_model_data($resource_id,$fromdate);
        // echo "<pre>";print_r($this->data['machine_data']);exit();
        $this->data['machine_data']->last_active_status = $last_active_status;
        $this->data['machine_data']->actual_shot = $this->ThingsConnectModel->getAcutalShot($resource_id);
        $this->data['machine_data']->active_production = $this->getplannedProductionData($resource_id);
        if($machine_status != false && !empty($machine_status) && $machine_status->$vartual_tag == '1'){
            $this->data['machine_data']->bg_color = "#385723";
            $this->data['machine_data']->running_status = 'active';
            
        }else{
            $this->data['machine_data']->bg_color = "#C00000";
            $this->data['machine_data']->running_status = 'inactive';
            $this->data['machine_data']->downtime = $this->get_downtime_new($resource_id);
        }
        if($machine_planned == false && empty($machine_planned)){
            $this->data['machine_data']->planned_status = 'inactive';
        }else{
            $this->data['machine_data']->planned_status = 'active';
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['company_id'] = $company_id;
        // echo "<pre>";print_r($this->data);exit();
        if(!empty($type) && $type == 'textile'){
            $this->load->view('things_connect/dashboard/textile_shop_view',$this->data);
        }else{
            $this->load->view('things_connect/dashboard/machine_shop_view',$this->data);
        }
    }*/
    public function shopViewNew($location_id){
        $today = date('Y-m-d');
        $this->data['location_data'] = $this->SitefunctionIot->get_data_by_id("locations","location_id",$location_id,"location_id,company_id,location_name",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        if(!$this->data['location_data'] || !$location_id){
            return false;
        }
        $company_id = $this->data['location_data']->company_id ?? 0;
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today.' '.$startTimett;
        $checkToday = CURRENT_DATETIME;
        if(strtotime($shiftstarttime) <= strtotime($checkToday)){
            $today = date('Y-m-d');
        }else{
            $today = date('Y-m-d',strtotime('-1 day'));
        }
        $tagdata1 = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row") ?? "";
        $tag_id = !empty($tagdata1) ? 'tag'.$tagdata1->tag_id : '';
        $tagid = !empty($tagdata1) ? $tagdata1->tag_id : '';
        if(!$tag_id){
            echo "Virtual Production Status tag Not Found!";
            return false;
        }
        $machine_status = $this->IOTModel->lastActiveStatusCountbool($location_id,$tag_id);
        $countStatus = $this->IOTModel->count_bool_status($location_id,$tag_id);
        $machine_planned = $this->IOTModel->checkMachinePlan($location_id);
        if($machine_status != false && !empty($machine_status) && $machine_status->$tag_id == '1'){
            $this->data['machine_data']->bg_color = "#385723";
            $this->data['machine_data']->running_status = 'active';
            
        }else{
            $this->data['machine_data']->bg_color = "#C00000";
            $this->data['machine_data']->running_status = 'inactive';
            // $this->data['machine_data']->downtime = $this->get_downtime_new($resource_id);
        }
        if($machine_planned == false && empty($machine_planned)){
            $this->data['machine_data']->planned_status = 'inactive';
        }else{
            $this->data['machine_data']->planned_status = 'active';
        }
        $this->data['mstatus'] = !empty($countStatus) && $countStatus != false ? 'Running' : 'Breakdown';
        $array_arg = array("location_id"=>$location_id,"company_id"=>$company_id,"today"=>$today,"tag_id"=>$tag_id,"tagid"=>$tagid);
        $this->data['performance_data'] = $this->ThingsConnectModel->get_performance_data($array_arg);
        $this->data['location_id'] = $location_id;
        $this->data['company_id'] = $company_id;
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('things_connect/dashboard/performance_shop_data_view',$this->data);
    }
    public function getplannedProductionData($resource_id){
        $today_date = date('Y-m-d');
        $locaiton_data = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $company_id = $locaiton_data->company_id ?? 0;
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $shiftstartt = $fromdate.' '.$startTimett;
        
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        $minutes_diff_new = $this->ThingsConnectModel->getTotalShiftMinutes($company_id);
        // echo $minutes_diff_new;exit();
        $tablename = "plc_floattable_".$resource_id."_countbool"; 
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$productionTagList->tag_id;
        }
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        $tagid = !empty($tag_data) ? $tag_data->tag_id : ''; 
        $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$fromdate);
        

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($company_id,"desc");
        $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';
        $shiftendt = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($shiftstartt)));
        $shiftendit = date('Y-m-d',strtotime($shiftendt)).' '.$end_time_shift;

        $to_time = strtotime(CURRENT_DATETIME);
        $from_time = strtotime($shiftstartt);
        $working_minutesa = round(abs($to_time - $from_time) / 60);

        $array_arg2 = array(
            "tablename"=>$tablename,
            "tag_id"=>$tag_id,
            "production_tag"=>$production_tag,
            "fromdate"=>$shiftstartt,
            "todate"=>$shiftendt
        );

        $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);

        $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$fromdate);
        $plannedProdNdata = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
        // echo $this->db->last_query();exit;
        $model_idn = !empty($plannedProdNdata->mould_id) ? $plannedProdNdata->mould_id : 0;
        $modelNdata = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_idn,"*",array(),"","","","row");
        // print_r($modelNdata);exit();

        $active_cavities = !empty($modelNdata) ? $modelNdata->active_cavities : 1;
        $ictime = !empty($modelNdata) ? ceil($modelNdata->ideal_cycle_time / 1000) : 0;
        $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
        // * $active_cavities

        $uptimearg = array("table_name"=>$tablename,"fromdate"=>$shiftstartt,"todate"=>$shiftendt,"tag_id"=>$tag_id,"tag_status"=>"1");
        $total_upminutes = $this->IOTModel->getUptime($uptimearg);
        $total_today_uptime = !empty($total_upminutes) ? $total_upminutes : 0; 
        $actual_production_count = 0;
        $plnned_production_count = 0;
        $difference_production_count = 0;
        $plnned_rejected_qty = 0;
        $net_production_count = 0;
        $oee_total = 0;
        $i_count = 0;
        $planned_prod_new = 0;
        $production_type = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"production_planning_type as planning_type",array(),"","","","row");
        $planning_type = !empty($production_type) ? $production_type->planning_type : 'time'; 
        $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$fromdate,"planning_type"=>$planning_type);
        $get_minutes_production = $this->ThingsConnectModel->getMinutesProduction($arr_arg);
        // echo $get_minutes_production;exit();

        $working_plan_minutes = 0;
        $minutes_plan_production = 0;
        $firsttimeshift = CURRENT_DATETIME;
        $total_running_time = 0;
        if(!empty($shift_hours) && $resource_id > 0){
            $d_count = 0;
            $non_working_time = 0;
            $plan_product_day_wise = 0;
            foreach ($shift_hours as $key => $srow) {  
                $npa_time = $srow->npa_time ?? 0;
                $i_count++;
                $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                $hourly_prod = 0;
                $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) AS total_plan_production",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time,"starttime_working <= " => CURRENT_DATETIME),"","","","row");

                $todayprod = !empty($result_plant) ? $result_plant->total_plan_production : 0;
                $plan_product_day_wise = $plan_product_day_wise + $todayprod;

                $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg,$planning_type);
                
                $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg,$planning_type);
                $active_cavities = 1;
                $mould_name = '';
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
                    $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$company_id);

                    if($total_minutes_active > 0){
                        $tt_prod = round($pln_p / $total_minutes_active);
                        $hourly_prod = $tt_prod * $minutes_diff;
                    }
                }
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59' ){
                        if($srow->hour_end_time == '23:59:59'){
                            $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        }
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }
                if($i_count == 1){
                    $firsttimeshift = $formdate;
                }
                $shift_running_time = 0;
                if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                    $working_plan_minutes = $working_plan_minutes + $minutes_diff;
                    $ppm_total = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(plan_production_minutes) AS total_plan_minutes",array("DATE(report_date)"=>$fromdate,"production_status"=>"0","shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");
                    $working_minutesnew = !empty($ppm_total) ? $ppm_total->total_plan_minutes : 0;
                    $minutes_plan_production = $minutes_plan_production + $working_minutesnew;

                    $shift_running_time = $minutes_diff;
                    $non_working_time = $non_working_time + $npa_time;
                    $shift_hour_prod = ($get_minutes_production * $minutes_diff);
                    $planned_prod_new = $planned_prod_new + $shift_hour_prod;
                }
                $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);

                $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
                $total_timeup = $this->IOTModel->getUptime($array_arg);
                $uptime_minutes = !empty($total_timeup) ? $total_timeup : 0;

                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
                $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
                $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;

                $tt_actual_prodcution = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;

                $net_prod_count = $tt_actual_prodcution - $total_rejection;

                $difference_count = $hourly_prod - $tt_actual_prodcution;
                $actual_production_count =  $actual_production_count + $tt_actual_prodcution;
                $plnned_production_count = $plnned_production_count + $hourly_prod;
                $difference_production_count = ($difference_production_count + $difference_count);
                $plnned_rejected_qty = $plnned_rejected_qty + $total_rejection;
                $net_production_count = $net_production_count + $net_prod_count;
            }
            $total_running_time = round($working_minutesa - $non_working_time);
            $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$firsttimeshift."', NOW()) * AVG(plan_production_minutes) AS planned_production FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND  starttime_working > '".$firsttimeshift."'";
            $resplant = $this->db->query($sql);
            $plannedPordnew = $resplant->num_rows() > 0 ? round($resplant->row()->planned_production) : 0;
        }
        $shift_running_time = 0;
        if(strtotime($shiftendt) <= strtotime(CURRENT_DATETIME)){
            $shift_running_time = $minutes_diff_new;
        }else{
            $to_time = strtotime(CURRENT_DATETIME);
            $from_time = strtotime($shiftstartt);
            $shift_running_time = round(abs($to_time - $from_time) / 60,2);
        }
        $parformance_today = 0;
        if(!empty($ideal_cycle_time)){
            $parformance_today = round(((($ideal_cycle_time * $total_today_production) / $total_today_uptime) * 100),2);
        }
        $total_quality = 0;
        if(!empty($total_today_production)){
            $total_quality = round(((($total_today_production - $plnned_rejected_qty) / $total_today_production) * 100),2);
        }
        $availability_total = 0;
        if(!empty($total_today_uptime)){
            $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
            $availability_total = round((($total_today_uptime / $shiftruninng) * 100),2);
        }
        $oee_total = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //
         //"plnned_production_count"=>$plannedPordnew
        $data_return = array("actual_production_count"=>$actual_production_count,"plnned_production_count"=>$plan_product_day_wise,"difference_production_count"=>$difference_production_count,"plnned_rejected_qty"=>$plnned_rejected_qty,"net_production_count"=>$net_production_count,"oee_total"=>$oee_total,"availability_total"=>$availability_total,"parformance_today"=>$parformance_today,"total_quality"=>$total_quality,"total_today_uptime"=>$total_today_uptime,"total_running_time"=>$total_running_time,'ictime'=>$ictime);
        return $data_return;
    }
    public function get_downtime_new($location_id){
        
        $locaiton_data = $this->Sitefunction->getIdWiseData("locations","location_id",$location_id);
        $company_id = $locaiton_data->company_id ?? 0;
        
        $today = date('Y-m-d');
        
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';

        $shift_start = $today.' '.$startTime;
        if(strtotime($shift_start) >= strtotime(CURRENT_DATETIME)){
            $shift_start = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($shift_start)));
        }

        $sq_npa = "SELECT SUM(mt.npa_time) AS total_npa FROM(SELECT id,shift_id,hour_start_time,hour_end_time,npa_time,concat(CURDATE(),' ',hour_start_time) AS startdatetime,(CASE WHEN concat(CURDATE(),' ',hour_start_time) > concat(CURDATE(),' ',hour_end_time) THEN concat(CURDATE() + interval 1 day,' ',hour_end_time) ELSE concat(CURDATE(),' ',hour_end_time)END) as enddatetime FROM tbl_shift_hours WHERE shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' having enddatetime <= now() AND startdatetime >= '".$shift_start."') AS mt";
        $npa_res = $this->db->query($sq_npa);
        $total_npa = $npa_res->num_rows() > 0 ? $npa_res->row()->total_npa : 0;

        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        if($tag_id != ''){
            $sql = $this->db->query("SELECT COUNT(t1.".$tag_id.") AS total_downtime FROM plc_floattable_".$location_id."_countbool t1 WHERE t1.".$tag_id." = 0 AND (created_at BETWEEN '".$shift_start."' AND NOW())");
            $total_downtime = $sql->num_rows() > 0 ? $sql->row()->total_downtime : 0;
        }else{
            $total_downtime = 0;
        }
        $downtime_count = $this->SitefunctionIot->get_downtime_count($location_id,$today);
        $all_downtime = ($total_downtime + $downtime_count - $total_npa);
        return $all_downtime;
    }
    public function auditReportView($fvf_main_audit_id){
        $data['main_audit'] = $this->FormViaFormReportModel->getMainAuditDataReport($fvf_main_audit_id);
        $module_id = $data['main_audit']->module_id ?? 0;
        // @Nilesh@21032024-open url pdf changes 
        $general_section1 = 1652;
        $general_section2 = 1653;
        $product_data_sections = "1695,1696,1697,1698,1699,1700,1701";
        $process_data_sections = "1702,1703,1704,1705,1706,1707,1708";
        $system_data_sections = "1709,1710,1711,1712,1713,1714,1715,1716";
        $summaray_section = "1695,1696,1697,1698,1699,1700,1701,1702,1703,1704,1705,1706,1707,1708,1709,1710,1711,1712,1713,1714,1715,1716";
        $data['obervation_section_id'] = 1654;
 
        if($module_id == 12){
            $general_section1 = 4950;
            $general_section2 = 4951;
            $product_data_sections = "4953,4954,4955,4956,4957,4958,4959";
            $process_data_sections = "4960,4961,4962,4963,4964,4965,4966";
            $system_data_sections = "4967,4968,4969,4970,4971,4972,4973,4974";
            $summaray_section = "4953,4954,4955,4956,4957,4958,4959,4960,4961,4962,4963,4964,4965,4966,4967,4968,4969,4970,4971,4972,4973,4974";
            $data['obervation_section_id'] = 4952;
        }

        // 24/02/2023
       
        $data['module_id'] = $module_id;
        $data['product_data_sections'] = $product_data_sections;
        $data['process_data_sections'] = $process_data_sections;
        $data['system_data_sections'] = $system_data_sections;
        $data['sectiondata'] = $this->FormViaFormReportModel->getMainAuditSectionsNames($fvf_main_audit_id);
        $data['sub_audits'] = $this->FormViaFormReportModel->getSubFormAuditsReport(array("fvf_main_audit_id"=>$fvf_main_audit_id));
        $array_arg = array("area_id"=>$data['main_audit']->area_id);
        $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
        $data['area_name'] = $infra_data->area_name;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;

        $data['general_section'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section1);
        $data['general_section1'] = $this->FormViaFormReportModel->general_section_data($fvf_main_audit_id, $general_section2);
        $data['product_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $product_data_sections);
        $data['process_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $process_data_sections);
        $data['system_control_data'] = $this->FormViaFormReportModel->audit_summary_section_data($fvf_main_audit_id, $system_data_sections);
        // $data['summary_data'] = $this->FormViaFormReportModel->summary_data($fvf_main_audit_id);
        if($module_id == 12){
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data_newModule($fvf_main_audit_id);
        }else{
            $data['summary_data'] = $this->FormViaFormReportModel->summary_data($fvf_main_audit_id);
        }
        $data['audit_summary_data'] = $this->FormViaFormReportModel->audit_summary_data_new($fvf_main_audit_id);
        // echo "<pre>";print_r($data);exit;
        $this->load->view('hero/supplier_report/show_reportpdf',$data);
    }
    public function machineShow(){
        $resource_id = $this->input->get('resource_id');
        $locaiton_data = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $company_id = $locaiton_data->company_id ?? 0;
        $this->data['company_id'] = $company_id;
        $this->data['locaiton_data'] = $locaiton_data;
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $last_shift = $this->SitefunctionIot->get_id_wise_shift($company_id,"desc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $endTimett = !empty($last_shift->end_time) ? $last_shift->end_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['today'] = $fromdate;
        $this->data['formdate'] = $fromdate.' '.$startTimett;

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $end_date = date("Y-m-d", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        $this->data['todate'] = $end_date.' '.$endTimett;
        $this->data['resource_id'] = $resource_id;

        $this->load->view('things_connect/dashboard/machine_open_show',$this->data);
        // echo "<pre>";print_r($this->data);exit();
    }
    //checksheet qrcode scanner 
    public function showAuditQrCode($fvf_main_audit_id){
        echo $fvf_main_audit_id;
    }
    public function machineDataShow(){
        header('Access-Control-Allow-Origin: *');
        $resource_id = $this->input->get('resource_id');
        $is_counter = $this->input->get('is_counter');
        $locaiton_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_id,location_name,company_id",array("deleted_at"=>"0000-00-00 00:00:00"))[0] ?? "";
        $company_id = $locaiton_data->company_id ?? 0;
        $data['company_id'] = $company_id;
        $location_id = $locaiton_data->location_id ?? 0;
        $data['location_id'] = $location_id;
        $data['location_name'] = $locaiton_data->location_name ?? '';
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $last_shift = $this->SitefunctionIot->get_id_wise_shift($company_id,"desc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $endTimett = !empty($last_shift->end_time) ? $last_shift->end_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        // $data['today'] = $fromdate;
        // $data['formdate'] = $fromdate.' '.$startTimett;

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $end_date = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        $starttimedate  = $fromdate.' '.$startTimett;
        // echo $starttimedate;echo "<br>";echo $end_date;exit();

        $alarm_data = $this->db->query("SELECT nt.* FROM ank_trigger_push_notification AS nt JOIN alarms AS am ON am.alarm_id = nt.alarm_id WHERE am.resource_id = ".$location_id." AND am.parameter_id IN(SELECT tag_id FROM ank_tags WHERE resource_id = ".$location_id." AND deleted_at = '0000-00-00 00:00:00' AND virtual_production_status = '1' AND parameter_name = 'boolean') ORDER BY nt.id DESC")->result() ?? array();
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,"*",array("parameter_name"=>"boolean","virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        $machine_status = $this->IOTModel->shopDashboardSatsu($location_id,$tag_id);
        $machine_data = $this->ThingsConnectModel->get_machine_data($location_id,$fromdate,$company_id);

        // echo "<pre>";print_r($machine_data);exit();

        $data['machine_shot'] = $machine_data['today_shot'] ?? 0;
        $data['machine_uptime'] = $machine_data['today_uptime'] ?? 0;
        $data['machine_plan_production'] = $machine_data['plan_production_total'] ?? 0;
        $data['machine_actual_production'] = $machine_data['today_actual_prod'] ?? 0;
        $data['machine_availability'] = $machine_data['today_availability'] ?? 0;
        $data['machine_parformance'] = $machine_data['today_parformance'] ?? 0;
        $data['machine_quality'] = $machine_data['today_quality'] ?? 0;
        $data['machine_oee'] = $machine_data['today_oee'] ?? 0;
        $data['trigger_count'] = !empty($alarm_data) ? count($alarm_data) : 0;
        $data['trigger_list'] = $alarm_data;
        // add running and not running dot #vipin@22Aug2023
        $running_symbol = '<span class="button button5" style="background-color:#04AA6D ;">&nbsp;&nbsp;&nbsp;&nbsp;</span>';
        $not_running_symbol = '<span class="button button5" style="background-color:#EF0107 ;">&nbsp;&nbsp;&nbsp;&nbsp;</span>';
        echo "<style>
            .button {
              border: none;
              color: white;
              padding: 2px;
              text-align: center;
              text-decoration: none;
              display: inline-block;
              font-size: 10px;
              margin: 4px 2px;
            }

            .button5 {border-radius: 50%;} </style>";

        $prod_tg = $detec_tag = $rejec_tag = "";
        if($resource_id == 137){
            $prod_tg = "tag1006";
            $detec_tag = "tag1323";
            $rejec_tag = "tag1007";
        }
        if($resource_id == 136){
            $prod_tg = "tag1001";
            $detec_tag = "tag1316";
            $rejec_tag = "tag1002";
        }
        if($resource_id == 135){
            $prod_tg = "tag996";
            $detec_tag = "tag1309";
            $rejec_tag = "tag997";
        }
        if($resource_id == 134){
            $prod_tg = "tag991";
            $detec_tag = "tag1302";
            $rejec_tag = "tag992";
        }
        if($resource_id == 133){
            $prod_tg = "tag986";
            $detec_tag = "tag1295";
            $rejec_tag = "tag987";
        }
        if($resource_id == 127){
            $prod_tg = "tag950";
            $detec_tag = "tag1288";
            $rejec_tag = "tag1031";
        }

        echo "<p>".(!empty($machine_status) ? $running_symbol : $not_running_symbol)."Resource Name : ".($locaiton_data->location_name ?? '') ."</p>";
        echo "<p>OEE% : ".($machine_data['today_oee'] ?? 0) ."</p>";

        if($prod_tg != '' && $rejec_tag != ''){
            $res = $this->db->query("SELECT SUM(".$prod_tg.") AS production,SUM(".$rejec_tag.") AS rejection FROM plc_floattable_".$resource_id." WHERE created_at BETWEEN '".$starttimedate."' AND '".$end_date."'");
            $machindata = $res->num_rows() > 0 ? $res->row() : array();
            echo "<p>Production Count : ".(!empty($machindata->production) ? $machindata->production : 0) ."</p>";
            echo "<p>Rejection Count : ".(!empty($machindata->rejection) ? $machindata->rejection : 0) ."</p>";

        }
        if($detec_tag != ""){
            $res = $this->db->query("SELECT ".$detec_tag." AS detection FROM plc_floattable_".$resource_id." WHERE DATE(created_at) = '".$fromdate."' ORDER BY id DESC LIMIT 1");
            $machindata = $res->num_rows() > 0 ? $res->row() : array();
            echo "<p>Detection : ".(!empty($machindata->detection) ? $machindata->detection : '') ."</p>";
        }

        $sku_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"mould_name",array("production_status"=>"0","starttime_working <="=>CURRENT_DATETIME,"endtime_working >="=>CURRENT_DATETIME))[0] ?? "";
        if(!empty($sku_data)){
            echo "<p>SKU : ".(!empty($sku_data->mould_name) ? $sku_data->mould_name : '') ."</p>";
        }

        //for counter code #vipin@03022024
        if($is_counter){
            $counter_tg = 0;
            if($resource_id == 256){
                $counter_tg = "tag1665";
            }
            if($resource_id == 274){
                $counter_tg = "tag1750";
            }
            if($resource_id == 271){
                $counter_tg = "tag1738";
            }
            if($resource_id == 272){
                $counter_tg = "tag1742";
            }
            if($resource_id == 277){
                $counter_tg = "tag1762";
            }

            if($counter_tg){
                $current_hour = date('G');
                if($current_hour < 6){
                    $counter_start_time = date('Y-m-d',strtotime('-1 day')).' 06:00:00';
                    $counter_end_time = date('Y-m-d').' 05:59:59';
                }
                else
                {
                    $counter_start_time = date('Y-m-d').' 06:00:00';
                    $counter_end_time = date('Y-m-d',strtotime('+1 day')).' 05:59:59';
                }

                $resCounter = $this->db->query("SELECT ".$counter_tg." AS counter FROM plc_floattable_".$resource_id." WHERE created_at >= '".$counter_start_time."' AND created_at <= '".$counter_end_time."'  ORDER BY id DESC LIMIT 1");
                $counterData = $resCounter->num_rows() > 0 ? $resCounter->row_array() : array('counter' => 0);
                echo "<p>Counter : ".(!empty($counterData['counter']) ? $counterData['counter'] : '0') ."</p>";
            }
        }
        //end for counter code
        // echo $this->db->last_query();
        // echo "<pre>";print_r($sku_data);exit();

        //echo "<p>Machine Status : ".(!empty($machine_status) ? 'Running'.$running_symbol : 'Not Running'.$not_running_symbol) ."</p>";
        // echo "<p>Trigger Count : ".(!empty($alarm_data) ? count($alarm_data) : 0)."</p>";
        // $data['todate'] = $end_date.' '.$endTimett;
        // echo json_encode($data);
        exit(); 
        // $this->load->view('things_connect/dashboard/machine_open_show',$this->data);
        // echo "<pre>";print_r($this->data);exit();
    }
    /*@nilesh 26/10/2023 get row table data machine wise */
    // public function getMachineData(){
    //     header('Access-Control-Allow-Origin: *');
    //     $resource_id = $this->input->get("location_id");
    //     $location_id = $resource_id ?? 1;

    //     $tablename = "plc_floattable_".$location_id;
    //     $location_array = array('','Sachet Loop 1& 2','Packing Hall( Eol area )','Shop Floor','Packing Hall( FGI, false ceiling  )','Manufacturing Unit-1','Mfg-4.5M( First floor area and RM area )','Packing Hall( Entrance , nederman area )','Shop Floor( Utility Area )','Utility U-4( ETP area, sludge bed area and utility area and project back side area )','Amenity Block( Unit-4 Packing hall Entrance Hygiene station )','Central Utility WTP( near safety office  )','Packing Hall( Unit-4 Packing hall back side EOL conveyor area. )','Admin block','Periphery of Unit- 1, 2, & 3','Packing Hall( mespack Lines )','OHC( Unit-2 OHC and Packing Hall out side of entrance roof area. )','Packing Hall( Unit-4  BL-2 between Ronchi and case packer alpine conveyor  and FGI area.  )','Amenity Block( Unit-4 Amenity block changing room. )','ETP-2( ETP2 Aerator area )','Utility area','Unit-2 shop floor( Pacmac )','Shop Floor( shopfloor area to false ceiling area )','Shop Floor( Shop floor area )','Utility U-4','MFG-Unit 3','Scrap Yard','Unit-2 shop floor( Sorbitol area )','WTP area','Central Utility VAM 250( central utility  )','Periphery of Unit- 1, 2, & 3( Factory inside roads from U-3 to U-4 )','PROJECT AREA BACK SIDE','mAnufacturing 12m( Unit-4 12mtr Manufacturing and weighment room. )','RM/PM area','Periphery of Unit- 1, 2, & 3( utility area  )','Packing Hall( Unit-4 MCC Room to Packing Hall Behind BL-1 area outside packing hall. )','mAnufacturing 12m( Packing hall )','Unit-2 shop floor( DM Plant area )','Periphery of Unit- 1, 2, & 3( admin block  )','Unit-2 shop floor( New pacmac area )','Unit-2 shop floor','GATE 1,2,3 & 4( Gate 1 bike stand )','Unit-2 shop floor( Norden )','Unit-2 shop floor( Pacmac area )','Packing Hall( Entrance , BT2 )','mAnufacturing 12m( Unit-4 Manufacturing and weighment room. )','Packing Hall( FGI line )','Periphery of Unit-4( Entrance of Unit -4 )','Packing Hall','Packing Hall( Unit-4 BL-2, MCC room  and Cobot area. )','Packing Hall( Entrance , periphery unit 4 )','AHU area','Mespack Lines','Packing Hall( Unit-4 packing hall  back side warehouse area. )','Bottle line 2 (Including s.wrap & ITW)( BT 1 )','Norden','Packing Hall( Unit-4 FGI area, main gate entrance , and shop floor. .. )','Manufacturing 6.5m','ETP /MCC/ETP Lab','Shop Floor( Sachet loop )','MFG-Unit 3( 9m mfg floor )','Packing Hall( Gate 1 )','Unit-2 shop floor( TGM6 )','Packing Hall( Unit-4 Packing hall RM Loading area to  back side EOL conveyor area. )','Periphery of Unit- 1, 2, & 3( Periphery  )','Utility area( Above new office )','Shop Floor( Near PM Unloading Bay )','Packing Hall( Norden 1 )','Shop Floor( Unit 3 Entrance )','Unit-2 shop floor( TGM-2 )','Shop Floor( Saral EOL )','GATE 1,2,3 & 4( Main gate )','Amenity Block( Unit-4 Amenity block outside both pathway area. )','Shop Floor( MCC room to shopfloor area )','HOT DM WATER U-3( Utility area and 4.5 mtr MFG area )','Boiler Unit 4','Periphery of Unit-4','mAnufacturing 12m( Unit-4 Manufacturing 12m Control room . )','Washing area-Unit 1','Periphery of Unit- 1, 2, & 3( Periphery & utility areas )','Packing Hall( Unit-4 BL-2 Puck return over head Conveyor  . )','EOL SARAL area','Packing Hall( False ceiling )','Manufacturing 6.5m( Unit-4 Manufacturing 6.5m/12 mtr Control room area. )','Periphery of Unit- 1, 2, & 3( Admin area & utility areas )','Packing Hall( Unit-4 Packing Hall Mespack area near washing area. )','Utility U-4( ETP area )','Packing Hall( DTC )','Packing Hall( Unit-4  Packing Hall False ceiling BL-2 area . )','mAnufacturing 12m','Unit-3 Sachet machines( S3&4 )','HOT DM WATER U-3','Periphery of Unit- 1, 2, & 3( central Lab )','Shop Floor( S )','Central Utility Air Compressors','Packing Hall( Unit-4 FGI area.. )','HOT DM WATER U-3( Utility area  )','Shop Floor( MCC Room )','GATE 1,2,3 & 4( Near Unit 3 Gate  )','Unit-2 shop floor( TGM 6 )','Packing Hall( mespack-1 )','Unit-2 shop floor( Unit 2 PM store )','Shop Floor( HT Area and Sachet Area )','Utility area( Outside plant area near shed )','Unit-2 shop floor( Packing floor  )','Packing Hall( Unit-4 MCC Room to Packing Hall FGI False ceiling area. )','Packing Hall( Unit-4 Packing hall shop floor )','Shop Floor( Sachet area )','Packing Hall( Unit-4  BL-2 between Ronchi and case packer alpine conveyor area.  )','Sachet Loop 1& 2( Sachet 8 )','Unit-2 shop floor( TGM-6 )','Unit-3 Sachet machines','Shop Floor( EOL Area )','Norden-1, shrink wrap, Case packer & ITW( Norden 1 filling assembly )','Packing Hall( Unit-4 Packing hall Unloading area(Near Washing machine)  to Shop floor near bl-2 and Mespack area. )','Central Utility Chiller Room','GATE 1,2,3 & 4( Near Unit 2 Gate  )','Unit-3 plant entrance','Bottle line 1 (Including s.wrap & ITW)( BOttle line-1 Ronchi )','Utility area( EOL Greenfield Area )','Periphery of Unit- 1, 2, & 3( etp-2 )','Bottle line 2 (Including s.wrap & ITW)','Packing Hall( Unit-4  Packing Hall False ceiling BL-2 Posimat area  to FGI Machine area. )','Packing Hall( Unit-4 BL-2 Alpine conveyor between Ronchi to Case packer area. )','Periphery of Unit- 1, 2, & 3( Gate house-1 and gate house-2 )','Packing Hall( Entrance  )','Unit-2 shop floor( Mixer Floor )','GATE 1,2,3 & 4( Gate 3 towards Unit 3 )','Periphery of Unit- 1, 2, & 3( From canteen to central utility area )','Shop Floor( Greenfield area )','Packing Hall( Unit-4 RM Loading area to Packing hall shop floor Near FGI Area.. )','Unit-2 shop floor( Mixer panel )','Unit-2 shop floor( Shopfloor area )','mAnufacturing 12m( Control room )','Shop Floor( Under Project shed )','Shop Floor( Sachet area  )','Packing Hall( Sump  )','Unit-2 shop floor( TGM 3 )','Periphery of Unit- 1, 2, & 3( Safety office area )','Unit-2 shop floor( Vacuum pump area )','Admin block( Admin entrance area )','Periphery of Unit- 1, 2, & 3( Near boundary wall )','Shop Floor( Sachet loop area )','Unit-4 gate security room( Unit 4 pathway from unit 2 to 4 near security gate side near pathway area pacer block removing )','Packing Hall( Unit-4 Packing hall Unloading area(Near Washing machine)  to Shop floor near  Mespack area. )','RO plant( Near RO plant )','Utility area( Utility area )','Packing Hall( Unit-4  Packing Hall False ceiling  to MFG 12 mtr area. )','Periphery of Unit- 1, 2, & 3( Admin area and Abdos toilet area )','Unit-2 shop floor( TGM3 )','Packing Hall( Unit-4 Packing Hall and shop floor area. )','Unit-2 shop floor( AHU chiller area )','Utility area( MCC room,4.5 mtr and Utility area )','Tank Farm area','Sachet Loop 1& 2( Sachet area loop 1 )','Norden-3, shrink wrap, Case packer & ITW','Periphery of Unit- 1, 2, & 3( Admin building, abdos toilet area )','Utility U-4( D.G & Boiler stack )','Norden-1, shrink wrap, Case packer & ITW','RO plant','Periphery of Unit- 1, 2, & 3( Gate-1 & Admin office )','Unit-4 gate security room( Unit-4 Pathway from unit-2 to unit-4 near security gate. )','Unit-2 shop floor( Maintenance office room )','Unit-1 Shop floor','Shop Floor( RIO to utility area )','Packing Hall( Unit-4 Packing Hall Mespack area. )','Alpla Blow Moulding( Roof area )','Periphery of Unit- 1, 2, & 3( Factory inside roads from U-3 to U-2 )','Fire hydrant system Central','Unit-2 shop floor( Norden  )','DG and Boiler stack( Central Utility DG only )','Sorbitol Storage area( Periphery of U2, Unit-2 machine loading and unloading bay  )','Periphery of Unit- 1, 2, & 3( Admin building and inside road kerb walls )','GATE 1,2,3 & 4( Gate -1 )','SHE Office( central utility area  )','Scrap Yard( Near RO Plant area )','mAnufacturing 12m( Unit-4 MFG 12mtr area control room. )','MFG-Unit 3( RIO to utility area )','Packing Hall( Unit-4 Packing Hall Entrance area and shop floor area. )','Shop Floor( Norden area )','Periphery of Unit- 1, 2, & 3( Factory inside road kerb walls )','Admin block( Main gate area )','Central Utility Chiller Room( Back side of Chiller room pipe rack area from central utility to U-2 CT area )','Unit-4 gate security room( Boundary area  )','Central Utility Chiller Room( Back side area of chiller room )','Periphery of Unit- 1, 2, & 3( U-3 Back side area )','Unit-2 shop floor( Unloading area )','Scrap Yard( Scrap yard to ETP eq. tank )','Central Utility Transformers( Transformer-2 )','Packing Hall( Unit-4 RM Loading area to Packing hall shop floor. )','Central Utility VAM 130( compressor area  )','Unit-2 shop floor( Mixer 4 panel area )','Unit-2 shop floor( Sidepod 3 )','Unit-2 shop floor( TGM5 )','Periphery of Unit- 1, 2, & 3( central utility area and Central lab )','ETP-1( ETP area )','Central Utility Chiller Room( Back side of Chiller room pipe rack area )','Unit-2 shop floor( TGM-5 )','Periphery of Unit- 1, 2, & 3( Inside Road area )','Unit-2 shop floor( Mixer 4 area )','Packing Hall( Unit-4 Out side packing hall Opp. utility area. )','Packing Hall( Unit-4 Packing hall  and FGI Area. )','Paesteurisation plant','EOL-Cobots( EOL area unit-4  )','Fire Pump House','Unit-2 shop floor( Panel area )','Packing Hall( Unit-4 MCC Room to Packing Hall False ceiling area. )','Sachet Loop 1& 2( MC 09 )','Unit-1 Shop floor ( Sachet 9 )','Toothpaste( MFG)','Utility area( Rework shed )','Unit -2 entrance ( Out side area  )','Mespack area( Unit-4 shopfloor )','Utility area( 4.5 mtr MFG and Utility area,MCC room areaq )','ETP-1( ETP-1 area )','HOT DM AREA U-2','Shop Floor( RM/PM Store )','Central Utility WTP','Packing Hall( Unit-4 Packing hall area. )','Periphery of Unit- 1, 2, & 3( Street lights, admin area and other periphery areas )','Packing Hall( Unit-4 BL-2 Packing hall shop floor. )','FGI Lines ( Unit-4 FGI Lines to CLD Tapping machine area.. )','Periphery of Unit-4( Unit-4 Scrap yard to packing hall. )','Utility area( 4.5 mtr MFG and Utility area )','Unit-2 shop floor( Manufacturing area )','Packing Hall( Unit-4 Out side packing Hall Opp Utility area. )','Utility U-4( ETP, utility and pump house area )','Shop Floor( Utility Area, Perfume Room Area )','Periphery of Unit- 1, 2, & 3( Two wheeler parking shed and AISF barrack )','Packing Hall( Unit-4 Near Bottle line-2 )','Sorbitol Storage area','Electricals panels U-3( MCC room )','Unit-2 shop floor( Shopfloor entry area )','MCC Room( Northside MCC room )','Unit-2 shop floor( Unit 2 New Mixer panel 4 )','Tank Farm area( Unit-4 Tank farm area CAPB Tank. )','Norden( Notden-1 )','Utility area( Holding tank area and utility area )','RM/PM area( From MCC room to DM plant side tray )','Packing Hall( Unit-4 Out side of packing hall Opp Utility area.. )','Boiler- Central','Unit-2 shop floor( Manufacturing and shopfloor )','WTP area( Chiller area )','Packing Hall( Unit-4 Packing hall  to warehouse. )','MFG-Unit 3( MFG and Holding tank area )','Central Utility Chiller Room( central utility area  )','Packing Hall( Unit-4 Packing hall near washing area outside loading bay. )','Shop Floor( RM/PM area )','Packing Hall( Unit-4 Packing Hall office and EOl . )','Central Utility PCC 2','OHC','Packing Hall( Unit-4 packing hall EOL. )','mAnufacturing 12m( Unit-4 Manufacturing 12m control room. )','Central Utility Transformers','mAnufacturing 12m( Unit-4 Packing hall  to mfg 12 mtr area )','Manufacturing 6.5m( Mfg 12m )','Central Utility WTP( DM storage tank  )','MCC panel( UTILITTY)( ppc area  )','mAnufacturing 12m( production office  )','Central Utility Air Compressors( Boiler 1 )','Utility area( Shopfloor )','Unit-2 shop floor( TGM 6 area )','Shop Floor( Perfume Room, Toilet Area )');
    //     $locationName = $location_array[$location_id] ?? '';

    //     $res = $this->db->query("SELECT id,tag1890,tag1888,COUNT(tag1879) AS work_permint_count,tag1879 AS WorkpermitTypeName FROM plc_floattable_249 WHERE tag1890 = '".$locationName."' AND tag1888 = 'Active' GROUP BY tag1879");
    //     $result = $res->num_rows() > 0 ? $res->result() : array();
    //     $response_array = array();
    //     $response_array['LocationName'] = $result[0]->tag1890 ?? '';
    //     // $response_array['Is Active'] = $result[0]->tag1888 ?? '';
    //     // echo "LocationName : ".($result[0]->tag1890 ?? '')."<br>";
    //     // echo "Is Active : ".($result[0]->tag1888 ?? '')."<br>";
    //     foreach ($result as $key => $value) {
    //         // echo ($value->WorkpermitTypeName ?? '')." : ".($value->work_permint_count ?? 0)."<br>";
    //         $response_array[$value->WorkpermitTypeName ?? ''] = $value->work_permint_count ?? 0;
    //     }
    //     echo json_encode($response_array);exit();
    //     echo "<pre>";print_r($response_array);exit();
    //     exit();

    // }
    /* end */

    public function getMachineData(){
        header('Access-Control-Allow-Origin: *');
        $unit_id = $this->input->get("unit_id");
        $unit_id = $unit_id;
        $unit_array = array('','UNIT 1','UNIT 2','UNIT 3','UNIT 4');
        if(!empty($unit_id)){
            $unitNames = array($unit_array[$unit_id] ?? '');
        }
        else
        {
            $unitNames = array('UNIT 1','UNIT 2','UNIT 3','UNIT 4');
        }
        $today_date = date('Y-m-d');
        // $today_date = '2023-10-29';

        foreach ($unitNames as $key1 => $unitName) {

            $res = $this->db->query("SELECT id,tag1890,tag1878,tag1888,COUNT(tag1879) AS work_permint_count,tag1879 AS WorkpermitTypeName FROM plc_floattable_249 WHERE tag1878 = '".$unitName."' AND tag1888 = 'Active' AND created_at like '$today_date%' GROUP BY tag1879");
            $result = $res->num_rows() > 0 ? $res->result() : array();
            $response_array[$key1] = array();
            $response_array[$key1]['unitName'] = $result[0]->tag1878 ?? '';
            foreach ($result as $key => $value) {
                $response_array[$key1][$value->WorkpermitTypeName ?? ''] = $value->work_permint_count ?? 0;
            }
            
        }
        // $response_array['Is Active'] = $result[0]->tag1888 ?? '';
        // echo "LocationName : ".($result[0]->tag1890 ?? '')."<br>";
        // echo "Is Active : ".($result[0]->tag1888 ?? '')."<br>";
            // echo ($value->WorkpermitTypeName ?? '')." : ".($value->work_permint_count ?? 0)."<br>";
        echo json_encode($response_array);exit();
        echo "<pre>";print_r($response_array);exit();
        exit();

    }

    public function machineOeedata(){
        // echo "testinnn....";
        $machine_id = $this->input->get("machine_id");
        $module_id = $this->input->get("module_id");
        if(!empty($machine_id) && !empty($module_id)){
            $year = date('Y');
            $month = date('m');
            $tablename = "tbl_combined_oee_".$module_id."_".$month."_".$year;
            if(!$this->db->table_exists($tablename)){
                $response = (object) array("message"=>"Table ".$tablename." does not exists!","status"=>"errpr","data"=>array());
                echo json_encode($response);
            }
            $res = $this->db->query("SELECT * FROM ".$tablename." WHERE machine_id = ".$machine_id." ORDER BY id DESC LIMIT 10")->result() ?? "";
            if(empty($res)){
                $response = (object) array("message"=>"data not found!","status"=>"errpr","data"=>array());
                echo json_encode($response);
            }
            $response = (object) array("message"=>"record list","status"=>"success","data"=>$res);
            echo json_encode($response);
            exit;
        }else{
            $response = (object) array("message"=>"machine id and module id fields required!","status"=>"errpr","data"=>array());
            echo json_encode($response);
        }

    }

    // @nilesh@10022025##machine oee data api
    public function machine_oee_data(){
        $this->load->model("ThingsConnectReportModel");
        // header('Access-Control-Allow-Origin: *');
        $resource_id = $this->input->get('resource_id');

        $is_counter = $this->input->get('is_counter');
        $locaiton_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_id,location_name,company_id",array("deleted_at"=>"0000-00-00 00:00:00"))[0] ?? "";
        $company_id = $locaiton_data->company_id ?? 0;
        $location_id = $locaiton_data->location_id ?? 0;
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $end_date = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));
        
        $starttimedate  = $fromdate.' '.$startTimett;
        
        // echo $starttimedate;exit;

        $machine_data = $this->ThingsConnectReportModel->machineoee_data($location_id,$fromdate,1357);

        echo "<pre>";print_r($machine_data);exit;

       
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        $machine_status = $this->IOTModel->shopDashboardSatsu($location_id,$tag_id);

        // add running and not running dot #vipin@22Aug2023
        $running_symbol = '<span class="button button5" style="background-color:#04AA6D ;">&nbsp;&nbsp;&nbsp;&nbsp;</span>';
        $not_running_symbol = '<span class="button button5" style="background-color:#EF0107 ;">&nbsp;&nbsp;&nbsp;&nbsp;</span>';
        echo "<style>
            .button {
              border: none;
              color: white;
              padding: 2px;
              text-align: center;
              text-decoration: none;
              display: inline-block;
              font-size: 10px;
              margin: 4px 2px;
            }

            .button5 {border-radius: 50%;} </style>";

        $prod_tg = $detec_tag = $rejec_tag = "";
        if($resource_id == 137){
            $prod_tg = "tag1006";
            $detec_tag = "tag1323";
            $rejec_tag = "tag1007";
        }
        if($resource_id == 136){
            $prod_tg = "tag1001";
            $detec_tag = "tag1316";
            $rejec_tag = "tag1002";
        }
        if($resource_id == 135){
            $prod_tg = "tag996";
            $detec_tag = "tag1309";
            $rejec_tag = "tag997";
        }
        if($resource_id == 134){
            $prod_tg = "tag991";
            $detec_tag = "tag1302";
            $rejec_tag = "tag992";
        }
        if($resource_id == 133){
            $prod_tg = "tag986";
            $detec_tag = "tag1295";
            $rejec_tag = "tag987";
        }
        if($resource_id == 127){
            $prod_tg = "tag950";
            $detec_tag = "tag1288";
            $rejec_tag = "tag1031";
        }

        echo "<p>".(!empty($machine_status) ? $running_symbol : $not_running_symbol)."Resource Name : ".($locaiton_data->location_name ?? '') ."</p>";
        echo "<p>OEE% : ".($machine_data['today_oee'] ?? 0) ."</p>";

        if($prod_tg != '' && $rejec_tag != ''){
            $res = $this->db->query("SELECT SUM(".$prod_tg.") AS production,SUM(".$rejec_tag.") AS rejection FROM plc_floattable_".$resource_id." WHERE created_at BETWEEN '".$starttimedate."' AND '".$end_date."'");
            $machindata = $res->num_rows() > 0 ? $res->row() : array();
            echo "<p>Production Count : ".(!empty($machindata->production) ? $machindata->production : 0) ."</p>";
            echo "<p>Rejection Count : ".(!empty($machindata->rejection) ? $machindata->rejection : 0) ."</p>";

        }
        if($detec_tag != ""){
            $res = $this->db->query("SELECT ".$detec_tag." AS detection FROM plc_floattable_".$resource_id." WHERE DATE(created_at) = '".$fromdate."' ORDER BY id DESC LIMIT 1");
            $machindata = $res->num_rows() > 0 ? $res->row() : array();
            echo "<p>Detection : ".(!empty($machindata->detection) ? $machindata->detection : '') ."</p>";
        }

        $sku_data = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"mould_name",array("production_status"=>"0","starttime_working <="=>CURRENT_DATETIME,"endtime_working >="=>CURRENT_DATETIME))[0] ?? "";
        if(!empty($sku_data)){
            echo "<p>SKU : ".(!empty($sku_data->mould_name) ? $sku_data->mould_name : '') ."</p>";
        }

        //for counter code #vipin@03022024
        if($is_counter){
            $counter_tg = 0;
            if($resource_id == 256){
                $counter_tg = "tag1665";
            }
            if($resource_id == 274){
                $counter_tg = "tag1750";
            }
            if($resource_id == 271){
                $counter_tg = "tag1738";
            }
            if($resource_id == 272){
                $counter_tg = "tag1742";
            }
            if($resource_id == 277){
                $counter_tg = "tag1762";
            }

            if($counter_tg){
                $current_hour = date('G');
                if($current_hour < 6){
                    $counter_start_time = date('Y-m-d',strtotime('-1 day')).' 06:00:00';
                    $counter_end_time = date('Y-m-d').' 05:59:59';
                }
                else
                {
                    $counter_start_time = date('Y-m-d').' 06:00:00';
                    $counter_end_time = date('Y-m-d',strtotime('+1 day')).' 05:59:59';
                }

                $resCounter = $this->db->query("SELECT ".$counter_tg." AS counter FROM plc_floattable_".$resource_id." WHERE created_at >= '".$counter_start_time."' AND created_at <= '".$counter_end_time."'  ORDER BY id DESC LIMIT 1");
                $counterData = $resCounter->num_rows() > 0 ? $resCounter->row_array() : array('counter' => 0);
                echo "<p>Counter : ".(!empty($counterData['counter']) ? $counterData['counter'] : '0') ."</p>";
            }
        }
        //end for counter code
        // echo $this->db->last_query();
        // echo "<pre>";print_r($sku_data);exit();

        //echo "<p>Machine Status : ".(!empty($machine_status) ? 'Running'.$running_symbol : 'Not Running'.$not_running_symbol) ."</p>";
        // echo "<p>Trigger Count : ".(!empty($alarm_data) ? count($alarm_data) : 0)."</p>";
        // $data['todate'] = $end_date.' '.$endTimett;
        // echo json_encode($data);
        exit(); 
        // $this->load->view('things_connect/dashboard/machine_open_show',$this->data);
        // echo "<pre>";print_r($this->data);exit();
    }
    // end
}
?>
