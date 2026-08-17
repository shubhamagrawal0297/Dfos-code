<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class ThingsConnectController extends CI_Controller {

    public function __construct()
    {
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

        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        
        // echo $this->user_id;exit;
        // echo $this->module_id;exit;
        // echo $this->Authorization;exit;
    }
    public function defaultDashboard(){
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // $dashboard_id = $this->input->get("dashboard_id");
        // $data['module_data'] = $this->SitefunctionIot->get_data_by_id("modules_url","module_id",$this->module_id,"modules_url_id,url,height,title,url_status");
        // $data['dashboard_id'] = (!empty($dashboard_id) ? $dashboard_id : ($data['module_data'][0]->modules_url_id ?? 0));
        // $data['module_id'] = $this->module_id;
        // $this->load->view('things_connect/dashboard/default_dashboard_new',$data);

        // @Nilesh@12072024##defualt dashboard load chagnes  
        $external_url = $this->SitefunctionIot->get_data_by_id("modules_url","module_id",$this->module_id,"modules_url_id,url,height,title,url_status")[0] ?? "";
        if(!empty($external_url)){
            $url = site_url()."admin/things/connect/external/dashboard/".$external_url->modules_url_id;
        }else{
            $dashboard_data = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
            $active_dashboard = !empty($dashboard_data) ? $dashboard_data[0] : array();
            if(!empty($active_dashboard)){
                $dashboard_id = $active_dashboard->dashboard_id ?? 0;
                if($dashboard_id == 5 || $dashboard_id == 9){
                    $url = site_url()."admin/audit/dashboard?module_id=".$this->module_id."&type=audit";
                }
                if($dashboard_id == 4){
                    $url = site_url()."admin/dashboard/things_connect?module_id=".$this->module_id."&dashboard=performance";
                }
                if($dashboard_id == 1){
                    $url = site_url()."admin/dashboard/things_connect/shop/dashboard?module_id=".$this->module_id;
                }
                if($dashboard_id == 6){
                    $url = site_url()."admin/things_connect/textile/dashboard?module_id=".$this->module_id;
                }
            }else{
                $url = site_url()."admin/dashboard/things_connect?module_id=".$this->module_id;
            }
        }
        redirect($url);
    }

    public function dashboardThingsConnect() {
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        $resource_id = $this->input->get("resource_id");
        $dashboard_type = $this->input->get("dashboard");
        $this->data['module_id'] = $this->module_id;
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        // $topLevelDashboard = $this->ThingsConnectModel->checkTopLevelDashboard($this->module_id,$this->company_id);
        // if(!empty($topLevelDashboard) && $dashboard_type != 'performance'){
        //     redirect('admin/dashboard/things_connect/shop/dashboard?module_id='.$this->module_id,'refresh');
        //     exit();
        // }
        $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $dashboard_id = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->dashboard_id : 0;
        if($resource_id > 0){
            // $dashboard_id == 4 && 
            $url = site_url('api/v2/things/connect/dashboard/graph').'?user_id='.$this->user_id.'&module_id='.$this->module_id.'&resource_id='.$resource_id;
            $this->data['graph_list'] = $this->Sitefunction->callAPI("GET",$url,"",$this->Authorization);
        }
        $this->load->view('things_connect/things_connect_dashboard',$this->data);
    }
    public function shopDashboard(){
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        $resource_id = $this->input->get("resource_id");
        $this->data['auto_mode'] = $this->input->get("auto_mode");
        $this->data['module_id'] = $this->module_id;
        $this->data['machine_list'] = $this->IOTModel->machineListCompanyWise($this->company_id,0,0,0,$this->module_id);
        $machine_running = 0;
        $machine_not_running = 0;
        $machine_not_planned = 0;
        // echo "<pre>";
        if(!empty($this->data['machine_list'])){
            foreach ($this->data['machine_list'] as $key => $value) {
                $vartual_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$value->location_id,"*",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                $vartual_tag = !empty($vartual_data) ? 'tag'.$vartual_data->tag_id : ''; 
                $machine_status = $this->IOTModel->lastActiveStatusCountbool($value->location_id,$vartual_tag);
                // echo "<pre>";print_r($machine_status);exit;
                $machine_planned = $this->IOTModel->checkMachinePlan($value->location_id);
                $last_active_status = $this->IOTModel->lastActiveStatus($value->location_id);
                
                $this->data['machine_list'][$key]->active_model = $this->ThingsConnectModel->getActiveModelResourceWise($value->location_id);
                $this->data['machine_list'][$key]->last_active_status = $last_active_status;
                $this->data['machine_list'][$key]->actual_shot = $this->ThingsConnectModel->getAcutalShot($value->location_id);
                $this->data['machine_list'][$key]->active_production = $this->getplannedProductionData($value->location_id);
                if($machine_status != false && !empty($machine_status) && $machine_status->$vartual_tag == '1'){
                    $machine_running++;
                    $this->data['machine_list'][$key]->bg_color = "#385723";
                    $this->data['machine_list'][$key]->running_status = 'active';
                    
                }else{
                    $machine_not_running++;
                    $this->data['machine_list'][$key]->bg_color = "#C00000";
                    $this->data['machine_list'][$key]->running_status = 'inactive';
                    $this->data['machine_list'][$key]->downtime = $this->get_downtime_new($value->location_id);
                    $this->data['machine_list'][$key]->current_downtime = $this->get_current_downtime($value->location_id);
                }
                if($machine_planned == false && empty($machine_planned)){
                    $machine_not_planned++;
                    $this->data['machine_list'][$key]->planned_status = 'inactive';
                }else{
                    $this->data['machine_list'][$key]->planned_status = 'active';
                }
            }
        }
        // echo "<pre>";print_r($this->data['machine_list']);exit();
        $this->data['machine_running'] = $machine_running;
        $this->data['machine_not_running'] = $machine_not_running;
        $this->data['machine_not_planned'] = $machine_not_planned;
        // echo 'machine_running : '.$machine_running.'<br>';
        // echo 'machine_not_running : '.$machine_not_running.'<br>';

        // echo $this->db->last_query();
        // $this->data['machine_list'] = $this->IOTModel->machineList($this->module_id);
        $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $this->load->view('things_connect/dashboard/shop_dashboard',$this->data);
    }
    public function shopView($resource_id){
        // echo $resource_id;exit();
        // $this->data['module_id'] = $this->module_id;
        $this->data['machine_data'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $vartual_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"*",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
        $vartual_tag = !empty($vartual_data) ? 'tag'.$vartual_data->tag_id : ''; 
        $machine_status = $this->IOTModel->lastActiveStatusCountbool($resource_id);
        $machine_planned = $this->IOTModel->checkMachinePlan($resource_id);
        $last_active_status = $this->IOTModel->lastActiveStatus($resource_id);
        
        $this->data['machine_data']->active_model = $this->ThingsConnectModel->getActiveModelResourceWise($resource_id);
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
        // echo "<pre>";print_r($this->data['machine_data']);exit();
        $this->data['resource_id'] = $resource_id;
        // $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $this->load->view('things_connect/dashboard/shop_view',$this->data);
    }
    public function get_downtime_new($location_id){
        $today = date('Y-m-d');
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';

        $shift_start = $today.' '.$startTime;
        if(strtotime($shift_start) >= strtotime(CURRENT_DATETIME)){
            $shift_start = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($shift_start)));
        }
        $sq_npa = "SELECT SUM(mt.npa_time) AS total_npa FROM(SELECT id,shift_id,hour_start_time,hour_end_time,npa_time,concat(CURDATE(),' ',hour_start_time) AS startdatetime,(CASE WHEN concat(CURDATE(),' ',hour_start_time) > concat(CURDATE(),' ',hour_end_time) THEN concat(CURDATE() + interval 1 day,' ',hour_end_time) ELSE concat(CURDATE(),' ',hour_end_time)END) as enddatetime FROM tbl_shift_hours WHERE shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$this->company_id." AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' having enddatetime <= now() AND startdatetime >= '".$shift_start."') AS mt";
        $npa_res = $this->db->query($sq_npa);
        $total_npa = $npa_res->num_rows() > 0 ? $npa_res->row()->total_npa : 0;

        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        if($tag_id != ''){
            $sql = $this->db->query("SELECT COUNT(t1.".$tag_id.") AS total_downtime FROM plc_floattable_".$location_id."_countbool t1 WHERE t1.".$tag_id." = 0 AND (created_at BETWEEN '".$shift_start."' AND NOW())");
            // echo $this->db->last_query();exit();
            $total_downtime = $sql->num_rows() > 0 ? $sql->row()->total_downtime : 0;
        }else{
            $total_downtime = 0;
        }

        $downtime_count = $this->SitefunctionIot->get_downtime_count($location_id,$today);

        $all_downtime = ($total_downtime + $downtime_count - $total_npa);
        // echo $this->db->last_query().'<br>';
        // exit();
        return $all_downtime;
    }
    public function get_current_downtime($location_id){
        $today = date('Y-m-d');
        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $shift_hours = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;

        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTime = !empty($shiftStart->start_time) ? $shiftStart->start_time : '00:00:00';

        $shift_start = $today.' '.$startTime;
        if(strtotime($shift_start) >= strtotime(CURRENT_DATETIME)){
            $shift_start = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($shift_start)));
        }
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$location_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : '';
        $downtime_current = 0;
        if($tag_id != ''){
            $chckdowntim = $this->db->query("SELECT t1.* FROM plc_floattable_".$location_id."_countbool AS t1 ORDER BY t1.id DESC LIMIT 1");
            // WHERE  (t1.created_at BETWEEN '".$shift_start."' AND NOW())
            $res = $chckdowntim->num_rows() > 0 ? $chckdowntim->row() : "";
            if(!empty($res) && $res->$tag_id == 0){
                $result = $this->db->query("SELECT TIMESTAMPDIFF(MINUTE,t1.created_at , now()) + 1 AS current_downtime FROM plc_floattable_".$location_id."_countbool AS t1 WHERE t1.".$tag_id." = 1 AND (t1.created_at BETWEEN '".$shift_start."' AND NOW()) ORDER BY t1.id DESC LIMIT 1");
                $downtime_current = $result->num_rows() > 0 ? $result->row()->current_downtime : 0;
            }
        }
        return $downtime_current;
    }
    public function getdowntime($resource_id){
        $downtime_total = 0;
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        // $fromdate = date('Y-m-d',strtotime('2022/06/27'));
        $fromdate = date('Y-m-d');
        if(!empty($shift_hours) && $resource_id > 0){
            $tablename = "plc_floattable_".$resource_id."_countbool";
            $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
            // echo "<pre>";print_r($tag_data);exit();
            $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
            $production_tag = "";
            if(!empty($productionTagList)){
                $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
                if($rCheck->num_rows() > 0) {
                    $production_tag = "tag".$productionTagList->tag_id;
                }
            }
            $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
            $tagid = !empty($tag_data) ? $tag_data->tag_id : ''; 
            $d_count = 0;
            foreach ($shift_hours as $key => $srow) {    
                $npa_time = $srow->npa_time ?? 0;
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if(strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59'){
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }
                $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"0");
                $total_timeup = $this->IOTModel->getUptime($array_arg);
                // echo $this->db->last_query().'<br><br>';
                $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                // echo $this->db->last_query().'<br><br>';
                if(!empty($tag_data->tag_data)) {
                    $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
                    $downtime_total = ($downtime_total + $total_timeup - $npa_time);
                }
            }
        }
        // exit();
        return $downtime_total;
    }
    public function getplannedProductionData($resource_id){
        // $fromdate = date('Y-m-d');
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $plan_datanew = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"*",array("report_date"=>$fromdate,"production_status"=>"0"),"id","asc","","row");
        $planprod_minutes = $plan_datanew->plan_production_minutes ?? 0;
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        // echo $this->db->last_query();exit();

        $tablename = "plc_floattable_".$resource_id."_countbool"; 
        $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        // echo $this->db->last_query();
        // exit();
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$productionTagList->tag_id;
        }
        // echo $production_tag;exit();
        $minutes_diff_new = $this->ThingsConnectModel->getTotalShiftMinutes($this->company_id);
        // echo $minutes_diff_new;exit();
        $tag_id = !empty($tag_data) ? 'tag'.$tag_data->tag_id : ''; 
        $tagid = !empty($tag_data) ? $tag_data->tag_id : ''; 
        $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$fromdate);

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"desc");
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';
        $shiftstartt = $fromdate.' '.$startTimett;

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
        $model_idn = !empty($plannedProdNdata->mould_id) ? $plannedProdNdata->mould_id : 0;
        $modelNdata = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_idn,"*",array(),"","","","row");

        $active_cavities = !empty($modelNdata) ? $modelNdata->active_cavities : 1;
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
        $production_type = $this->SitefunctionIot->get_data_by_id("companies","company_id",$this->company_id,"production_planning_type as planning_type",array(),"","","","row");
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
                // echo $plannedProd_data;exit();
                // echo $this->db->last_query().'<br>';
                // echo "<pre>";print_r($plannedProd_data);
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
                    $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$this->company_id);

                    // echo 'start datetime : '.$p_start_date.' '.$p_start_time.' end datetime : '.$p_end_time.' '.$p_end_date.'<br>';
                    // echo 'Avalilable Minutes : ' $total_minutes_active.'<br/>';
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
                    // $total_running_time = $total_running_time + $minutes_diff;
                    // $planned_prod_new = $planned_prod_new + $hourly_prod;
                    $shift_hour_prod = ($get_minutes_production * $minutes_diff);
                    $planned_prod_new = $planned_prod_new + $shift_hour_prod;
                }
                $array_arg2 = array("tablename"=>$tablename,"tag_id"=>$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdate,"todate"=>$todate,);
                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                // echo "<pre>";print_r($tag_data);
                // echo $this->db->last_query().'<br>';

                $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdate,"todate"=>$todate,"tag_id"=>$tag_id,"tag_status"=>"1");
                $total_timeup = $this->IOTModel->getUptime($array_arg);
                $uptime_minutes = !empty($total_timeup) ? $total_timeup : 0;

                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
                if(!empty($tagid) && $reason_date != ''){

                    $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tagid,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
                    $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                    $total_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                }else{
                    $total_rejection = 0;
                }

                $tt_actual_prodcution = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;

                $net_prod_count = $tt_actual_prodcution - $total_rejection;

                $difference_count = $hourly_prod - $tt_actual_prodcution;
                $actual_production_count =  $actual_production_count + $tt_actual_prodcution;
                $plnned_production_count = $plnned_production_count + $hourly_prod;
                $difference_production_count = ($difference_production_count + $difference_count);
                $plnned_rejected_qty = $plnned_rejected_qty + $total_rejection;
                $net_production_count = $net_production_count + $net_prod_count;
            }
            // exit();
            $total_running_time = round($working_minutesa - $non_working_time);
            $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$firsttimeshift."', NOW()) * AVG(plan_production_minutes) AS planned_production FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND  starttime_working > '".$firsttimeshift."'";
            $resplant = $this->db->query($sql);
            // echo $this->db->last_query();exit();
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
            // echo $shiftruninng;exit();total_running_time
            $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
            $availability_total = round((($total_today_uptime / $shiftruninng) * 100),2);
        }
        // echo "availability_total = ".$availability_total.', parformance_today = '.$parformance_today.', total_quality = '.$total_quality;exit();
        $oee_total = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //


        // $planned_prod_new => $plannedPordnew plan_product_day_wise
        // "plnned_production_count"=>$plannedPordnew, 10/10/2022
        $data_return = array("actual_production_count"=>$actual_production_count,"plnned_production_count"=>$plan_product_day_wise,"difference_production_count"=>$difference_production_count,"plnned_rejected_qty"=>$plnned_rejected_qty,"net_production_count"=>$net_production_count,"oee_total"=>$oee_total,"availability_total"=>$availability_total,"parformance_today"=>$parformance_today,"total_quality"=>$total_quality,"total_today_uptime"=>$total_today_uptime,"total_running_time"=>$total_running_time);
        // echo "<pre>";print_r($data_return);exit();
        return $data_return;

    }
    public function getModelData(){
        $resource_id = $this->input->get("resource_id");
        $machine_status = $this->input->get("machine_status");
        $plnned_production = $this->input->get("plnned_production");
        $actual_production = $this->input->get("actual_production");
        $difference_production = $this->input->get("difference_production");
        $plnned_rejected = $this->input->get("plnned_rejected");
        $net_production = $this->input->get("net_production");
        $downtime = $this->input->get("downtime");
        $plan_sku = $this->input->get("plan_sku");
        $oee_total = $this->input->get("oee_total");
        $last_active = $this->input->get("last_active");

        $this->data['locations'] = $this->Sitefunction->getIdWiseData("locations","location_id",$resource_id);
        $this->data['resource_id'] = $resource_id;
        $this->data['machine_status'] = $machine_status;
        $this->data['plnned_production'] = $plnned_production;
        $this->data['actual_production'] = $actual_production;
        $this->data['difference_production'] = $difference_production;
        $this->data['plnned_rejected'] = $plnned_rejected;
        $this->data['net_production'] = $net_production;
        $this->data['downtime'] = $downtime;
        $this->data['plan_sku'] = $plan_sku;
        $this->data['oee_total'] = $oee_total;
        $this->data['last_active'] = $last_active;
        $this->load->view("things_connect/dashboard/shop_modal",$this->data);
    }
    public function dashboardThingsConnectSKU() {
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        $data['module_id'] = $this->module_id;
        $data['sku_id'] = $this->input->get('sku_id');
        $data['sku_list'] = $this->Sitefunction->fetchData("sku",array("module_id"=>$this->module_id, "deleted_at"=>"0000-00-00 00:00:00"));
        $data['edit_data'] = $this->Sitefunction->getIdWiseData('sku','sku_id',$data['sku_id']);
        $this->load->view('things_connect/dashboard_things_connect_sku',$data);
    }
    public function dashboardView($dashboard_id){
        $resource_id = $this->input->get("resource_id");
        if(!empty($dashboard_id)){
            $dataList = $this->SitefunctionIot->get_data_by_id("tbl_things_connect_dashboard_labels","id",$dashboard_id,"*",array(),"","","","row");
            $this->data['resource_id'] = $resource_id;
            if($dataList->dashboard_id == 4){
                $this->data['dashboard'] = $dataList;
                // echo "<pre>";print_r($this->data);exit();
                $this->load->view("things_connect/dashboard/performance_dashboard",$this->data);
            }
        }
        exit;
    }

    public function dashboardThingsConnectSKUStore() {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $part_name = $this->input->post('part_name');
        $sku_no = $this->input->post('sku_no');
        $die_type = $this->input->post('die_type');
        $die_name = $this->input->post('die_name');
        $sku_id = $this->input->post('sku_id');
        
        $attach_program = '';
        if(isset($_FILES['attach_program']) && $_FILES['attach_program']['name'] != '') {
            $tmpfile = $_FILES['attach_program']['tmp_name'];
            $filename = basename($_FILES['attach_program']['name']);
            $attach_program = curl_file_create($tmpfile, $_FILES['attach_program']['type'], $filename);
        }

        $params = array('part_name'=>$part_name, 'sku_no'=>$sku_no, 'die_type'=>$die_type, 'die_name'=>$die_name, 'attach_program'=>$attach_program,"module_id"=>$this->module_id,"user_id"=>$this->user_id,"sku_id"=>$sku_id);

        $url = site_url()."api/v2/things/connect/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$params,$this->Authorization,'response');
        //$data = json_decode($api_response);
        
        if($api_response->status == 'exists' || $api_response->status == 'incomplete' || $api_response->status == 'invalid' ) {
            $this->session->set_flashdata('error', $api_response->message);    
        } else {
            $this->session->set_flashdata('success', $api_response->message);
        }
        
        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }

    public function thingsConnectSchedule() {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $data['module_id'] = $this->module_id;
        $data['schedule_id'] = $this->input->get('schedule_id');
        $data['schedule_list'] = $this->Sitefunction->fetchData("performance_schedule",array("module_id"=>$this->module_id, "deleted_at"=>"0000-00-00 00:00:00"));
        $data['edit_data'] = $this->Sitefunction->getIdWiseData('performance_schedule','schedule_id',$data['schedule_id']);
        $data['location_list'] = $this->ModuleModel->getModuleResourceList($this->module_id);
        $data['sku_list'] = $this->Sitefunction->fetchData("sku",array("module_id"=>$this->module_id, "deleted_at"=>"0000-00-00 00:00:00"));
        $this->load->view('things_connect/things_connect_schedule',$data);
    }

    public function dashboardThingsConnectScheduleStore() {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $part_name = $this->input->post('part_name');
        $resource_id = $this->input->post('resource_id');
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $schedule_id = $this->input->post('schedule_id');

        $params = array('part_name'=>$part_name, 'resource_id'=>$resource_id, 'start_date'=>$start_date, 'end_date'=>$end_date, "module_id"=>$this->module_id,"user_id"=>$this->user_id,"schedule_id"=>$schedule_id);

        $url = site_url()."api/v2/things/connect/schedule/store";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$params,$this->Authorization,'response');
        //$data = json_decode($api_response);
        
        if($api_response->status == 'exists' || $api_response->status == 'incomplete' || $api_response->status == 'invalid' ) {
            $this->session->set_flashdata('error', $api_response->message);    
        } else {
            $this->session->set_flashdata('success', $api_response->message);
        }
        
        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }

    public function thingsConnectScheduleView() {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $data['module_id'] = $this->module_id;
        $data['location_list'] = $this->ModuleModel->getModuleResourceList($this->module_id);
        $this->load->view('things_connect/things_connect_schedule_view',$data);
    }

    public function thingsConnectScheduleDetailView() {
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $data['module_id'] = $this->module_id;
        $data['resource_id'] = $this->input->get('location_id');
        $data['resourceTags'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id'=>$data['resource_id'], 'parameter'=>'boolean'));
        $this->load->view('things_connect/things_connect_schedule_details',$data);
    }

    public function thingsConnectScheduleDetailFilter() {
        $data['resource_id'] = $this->input->get('resource_id');
        $data['date'] = $this->input->get("fromdate");
        $data['resourceTags'] = $this->ComputerVisionModel->resourceTagParameterTableData(array('resource_id'=>$data['resource_id'], 'parameter'=>'boolean'));
        $this->load->view('things_connect/things_connect_schedule_details_filter',$data);   
    }

    public function get_downtime_weekly(){
        $resource_id = $this->input->get("resource_id");
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-6 days'));
        $tablename = "plc_floattable_".$resource_id."_countbool"; 
        $startTime = strtotime( $fromdate );
        $endTime = strtotime( $todate );
        $data_array = array();
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? $tagdata->tag_id : '';

        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$productionTagList->tag_id;
        }
        if(!empty($shift_hours)){
            $k = 0;
            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $shift_date = date('Y-m-d', $i);
                $data_array[$k]->date_year = $shift_date;
                $d_count = 0;
                $downtime = 0;
                foreach ($shift_hours as $key => $srow) {    
                    $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                    $next_day = date('Y-m-d',strtotime($shift_date.'+1 day'));
                    if($d_count > 0){
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        $formdates = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                    }else{
                        if( strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time)){
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                            $d_count++;
                        }else{
                            $todate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_end_time));
                        }
                        $formdates = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_start_time));
                    }
                    $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdates,"todate"=>$todate,"tag_id"=>'tag'.$tag_id,"tag_status"=>"0");
                    $total_timeup = $this->IOTModel->getUptime($array_arg);
                    $array_arg2 = array("tablename"=>$tablename,"tag_id"=>'tag'.$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdates,"todate"=>$todate,);
                    $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                    if(!empty($tag_data->tag_data)) {
                        $downtime = $downtime + $total_timeup;
                    }
                }
                $downtime_parcentage = round((($downtime / 1440) * 100),2);
                $data_array[$k]->downtime_parcentage = $downtime_parcentage;
                $data_array[$k]->downtime = !empty($downtime) ? $downtime : 0;
                $k++;
            }
        }
        echo json_encode(array("data_obj"=>$data_array));exit();
    }
    public function get_downtime_daily(){
        $resource_id = $this->input->get("resource_id");
        $fromdate = date('Y-m-d',strtotime('-1 days'));
        $tablename = "plc_floattable_".$resource_id."_countbool"; 
        $startTime = strtotime( $fromdate );
        // $endTime = strtotime( $todate );
        $data_array = array();
        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($this->company_id,0);
        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? $tagdata->tag_id : '';

        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$productionTagList->tag_id;
        }
        if(!empty($shift_hours)){
            $k = 0;
            $d_count = 0;
            foreach ($shift_hours as $key => $srow) {  
                $downtime = 0;  
                $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                $t1 = strtotime($srow->hour_start_time);
                $t2 = strtotime($srow->hour_end_time);
                $duration = abs($t1 - $t2);
                $next_day = date('Y-m-d',strtotime($fromdate.'+1 day'));
                if($d_count > 0){
                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                    $formdates = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                }else{
                    if( strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time)){
                        $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                        $d_count++;
                    }else{
                        $todate = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_end_time));
                    }
                    $formdates = date('Y-m-d H:i:s',strtotime($fromdate.' '.$srow->hour_start_time));
                }
                $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdates,"todate"=>$todate,"tag_id"=>'tag'.$tag_id,"tag_status"=>"0");
                $total_timeup = $this->IOTModel->getUptime($array_arg);
                $array_arg2 = array("tablename"=>$tablename,"tag_id"=>'tag'.$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdates,"todate"=>$todate,);
                $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                if(!empty($tag_data->tag_data) && !empty($total_timeup)) {
                    $data_array[$k]->shift_hour = date('H:i',strtotime($srow->hour_start_time)).'-'.date('H:i',strtotime($srow->hour_end_time));
                    $data_array[$k]->downtime = !empty($total_timeup) ? $total_timeup : 0;
                    $minutes_duration = $duration / 60;
                    $downtime_parcentage  = round((($total_timeup / $minutes_duration)  * 100),2); 
                    $data_array[$k]->downtime_parcentage = $downtime_parcentage;
                    $k++;
                }
            }
        }
        echo json_encode(array("data_obj"=>$data_array));exit();
    }
    public function shopDashboardNew(){

        $module_id = $this->input->get("module_id") ?? $this->module_id;
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($module_id) || empty($module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $this->data['auto_mode'] = $this->input->get("auto_mode");
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['today'] = $fromdate;
        $this->data['formdate'] = $fromdate.' '.$startTimett;

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $this->data['todate'] = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        $this->data['module_id'] = $this->module_id;
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);

        $this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($module_id);
        // $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        // $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        // echo "<pre>";print_r($this->data);exit();
        $this->load->view('things_connect/dashboard/shop_level_dashboard',$this->data);
    }
    public function performanceDashboardNew(){
        $module_id = $this->input->get("module_id") ?? $this->module_id;
        if(!isset($module_id) || empty($module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        if(isset($module_id) && $module_id > 0){
            $resource_id = $this->input->get("resource_id");
            $dashboard_type = $this->input->get("dashboard");
            $this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($module_id);
            $this->data['module_id'] = $module_id;
            $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
            // $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
            // $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
            if(empty($resource_id)){
                $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
            }
            $this->data['resource_id'] = $resource_id;
            $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
            // $dashboard_id = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->dashboard_id : 0;
            if($resource_id > 0){
                $this->data['resource_id'] = $resource_id;
            }
            $this->data['module_url'] = $this->SitefunctionIot->get_data_by_id("modules_url","module_id",$this->module_id,"modules_url_id,url,height,title,url_status");
            $this->load->view('things_connect/dashboard/performance_dashboard_new',$this->data);
        }else{
            redirect('admin/dashboard?clear=1','refresh');
        }
    }
    public function hourlyChartList(){
        $location_id = $this->input->post("location_id");
        $type = $this->input->post("type");
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['graph_list'] = $this->ThingsConnectModel->hourly_chart($location_id,$fromdate,$type);
        echo json_encode($this->data['graph_list']);
        exit();
    }
    public function dailyChartList(){
        $location_id = $this->input->post("location_id");
        $type = $this->input->post("type");
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['graph_list'] = $this->ThingsConnectModel->daily_chart_list($location_id,$fromdate,$type);
        echo json_encode($this->data['graph_list']);
        exit();
    }
    public function textileDashboard(){
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($this->module_id) || empty($this->module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $this->data['auto_mode'] = $this->input->get("auto_mode");
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['today'] = $fromdate;
        $this->data['formdate'] = $fromdate.' '.$startTimett;

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $this->data['todate'] = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        $this->data['module_id'] = $this->module_id;
        // $this->data['machine_list'] = $this->IOTModel->machineListCompanyWise($this->company_id,0,0,0,$this->module_id);
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        // echo "<pre>";print_r($this->data['machine_list']);exit();
        $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $this->load->view('things_connect/dashboard/textile_dashbord',$this->data);
    }
    public function newTextileDashboard(){
        $module_id = $this->input->get("module_id") ?? $this->module_id;
        // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
        if(!isset($module_id) || empty($module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        // $resource_id = $this->input->get("resource_id");
        $this->data['auto_mode'] = $this->input->get("auto_mode");
        $today_date = date('Y-m-d');
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($this->company_id,"asc");
        $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
        $shiftstarttime = $today_date.' '.$startTimett;
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        $this->data['today'] = $fromdate;
        $this->data['formdate'] = $fromdate.' '.$startTimett;

        $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$this->company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
        $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
        $this->data['todate'] = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($fromdate.' '.$startTimett)));

        $this->data['module_id'] = $this->module_id;
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        // $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        // $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        $this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($module_id);
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $this->load->view('things_connect/dashboard/textile_dashbord_new',$this->data);
    }
    public function texPerformanceDashboard(){
        $module_id = $this->input->get("module_id") ?? $this->module_id;
         // @Nilesh@16012025##check-module-session-expiry-redirect-to-dashboard-page
         if(!isset($module_id) || empty($module_id)){
            redirect('admin/dashboard?clear=1','refrsh');
        }
        // end
        $resource_id = $this->input->get("resource_id");
        $this->data['module_id'] = $module_id;
        $this->data['machine_list'] = $this->IOTModel->machineList_New($this->module_id);
        // $this->data['dashboard_list'] = $this->ThingsConnectModel->getDashboardList($this->module_id,$this->company_id);
        // $this->data['dashboard_id'] = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->id : 0; 
        $this->data['dashboard_list'] = $this->ModuleModel->audit_dashboard_list($module_id);
        if(empty($resource_id)){
            $resource_id = !empty($this->data['machine_list'][0]) ? $this->data['machine_list'][0]->location_id : 0;
        }
        $this->data['resource_id'] = $resource_id;
        $this->data['audit_module_id'] = $this->ThingsConnectModel->getActiveModuleId($resource_id);
        $dashboard_id = !empty($this->data['dashboard_list'][0]) ? $this->data['dashboard_list'][0]->dashboard_id : 0;
        if($resource_id > 0){
            $this->data['resource_id'] = $resource_id;
        }
        $this->load->view('things_connect/dashboard/tex_performance_dashboard',$this->data);
    }
}

?>