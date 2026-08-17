<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ThingsConnectDashboardController extends REST_Controller {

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
        $this->load->model('DigitalTwinModel');
        $this->load->model('IOTModel');
        $techfiles = array();
    }
    
    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function dashboardGraph_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get('module_id');
        $resource_id = $this->input->get('resource_id');

        if(!$resource_id && !$module_id && !$user_id ){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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
        $company_id = $decodedToken->company_id;
        $todate = date('Y-m-d');
        $fromdate = date('Y-m-d',strtotime('-5 days'));

        // $todate = date('Y-m-d',strtotime('-3 days'));
        // $fromdate = date('Y-m-d',strtotime('-8 days'));
        $tablename = "plc_floattable_".$resource_id."_countbool"; 
        
        $startTime = strtotime( $fromdate );
        $endTime = strtotime( $todate );
        $data_array = array();
        $daily_array = array();
        $rejection_array = array();
        $daily_rejection = array();
        $productive_arr = array();
        $hourly_uptime_trend = array();$shift_wise_prod = array();$oee_trend = array();
        $today_production = 0;$today_rejection = 0;
        $today_downtime = 0;
        $time_up_min = 0;
        $ideal_cycle_time = 0;

        $shift_hours = $this->ComputerVisionModel->shift_Hours_list($company_id,0);
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shift_start_time = !empty($shiftdays) ? $todate.' '.$shiftdays->start_time : $todate.' '.'00:00:00';
        $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();

        $tagdata = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,'tag_id,tag_type',array("parameter_name"=>"boolean","deleted_at"=>"0000-00-00 00:00:00","virtual_production_status"=>"1"),"","","","row");
        $tag_id = !empty($tagdata) ? $tagdata->tag_id : '';

        $productionTagList = $this->Sitefunction->fetchDataSingleRow('ank_tags', array('deleted_at'=>'0000-00-00 00:00:00', 'resource_id'=>$resource_id, 'parameter_datatype'=>1,'parameter_name'=>'counter'));
        $production_tag = "";
        $rCheck = $this->db->query("SHOW COLUMNS FROM $tablename LIKE 'tag".$productionTagList->tag_id."' ");
        if($rCheck->num_rows() > 0) {
            $production_tag = "tag".$productionTagList->tag_id;
        }
        // downtime calculation new
        $total_today_production = 0;
        $total_today_uptime = 0;
        $seleday = date('l', strtotime($todate));
        $working_minutesa = 0;
        $non_working_time = 0;
        $plannedPordnew = 0;
        if(in_array($seleday,$working_days)){
            $table_name = "plc_floattable_".$resource_id."_boolean_dashboard";
            $total_hours = $this->SitefunctionIot->get_data_by_id("tbl_shift","company_id",$company_id,"SUM(total_hours) as total_hours",array(),"","","","row");
            $working_hor = !empty($total_hours) && !empty($total_hours->total_hours) ? $total_hours->total_hours : 0;
            $shiftEnd = $this->SitefunctionIot->get_id_wise_shift($company_id,"desc");
            $end_time_shift = !empty($shiftEnd->end_time) ? $shiftEnd->end_time : '00:00:00';
            $startTimett = !empty($shiftdays->start_time) ? $shiftdays->start_time : '00:00:00';
            $shiftstartt = $todate.' '.$startTimett;
            $shiftendt = date("Y-m-d H:i:s", strtotime('+'.$working_hor.' hours', strtotime($shiftstartt)));
            $shiftendit = date('Y-m-d',strtotime($shiftendt)).' '.$end_time_shift;
            // $where_arr = array("table_name"=>$table_name,"fromdate"=>$shiftstartt,"todate"=>$shiftendit,"tag_data"=>"0");
            // $total_downtime_mt = $this->IOTModel->getMasterDowntime($where_arr);
            $array_arg2 = array("tablename"=>$tablename,"tag_id"=>'tag'.$tag_id,"production_tag"=>$production_tag,"fromdate"=>$shiftstartt,"todate"=>$shiftendt,);
            $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);

            $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$todate);
            $plannedProdNdata = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
            $model_idn = !empty($plannedProdNdata->mould_id) ? $plannedProdNdata->mould_id : 0;
            $modelNdata = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_idn,"*",array(),"","","","row");
            // print_r($modelNdata);exit();

            $active_cavities = !empty($modelNdata) ? $modelNdata->active_cavities : 1;
            $total_today_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag : 0;
            // * $active_cavities

            $uptimearg = array("table_name"=>$tablename,"fromdate"=>$shiftstartt,"todate"=>$shiftendt,"tag_id"=>'tag'.$tag_id,"tag_status"=>"1");
            $total_upminutes = $this->IOTModel->getUptime($uptimearg);
            // echo $this->db->last_query();exit();
            $total_today_uptime = !empty($total_upminutes) ? $total_upminutes : 0; 

            $to_time = strtotime(CURRENT_DATETIME);
            $from_time = strtotime($shiftstartt);
            $working_minutesa = round(abs($to_time - $from_time) / 60);

            $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$shiftstartt."', NOW()) * AVG(plan_production_minutes) AS planned_production FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND  starttime_working > '".$shiftstartt."'";
            $resplant = $this->db->query($sql);
            $plannedPordnew = $resplant->num_rows() > 0 ? round($resplant->row()->planned_production) : 0;
        }else{
            // $total_downtime_mt = 0;
        }
        // end downtime 
        // echo "<pre>";print_r($shift_hours);exit();
        $shift_running_time = 0;
        $actual_productionn_count = 0;
        $total_downtime_mt = 0;
        if(!empty($shift_hours)){
            $k = 0;
            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $shift_date = date('Y-m-d', $i);
                $selected_day = date('l', strtotime($shift_date));
                $day_wise_planned = 0;
                

                $arr_arg = array("resource_id"=>$resource_id,"fromdate"=>$shift_date);
                $plannedProd_data = $this->ThingsConnectModel->getPlannedProduction($arr_arg);
                $active_cavities = 1;
                $target_prod = 1;
                
                // $ideal_cycle_time = $ideal_cycle_time + $today_ideal_cycle_time;
                if(!empty($plannedProd_data)){
                    $model_id = !empty($plannedProd_data->mould_id) ? $plannedProd_data->mould_id : 0;
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                    $active_cavities = !empty($model_data) ? $model_data->active_cavities : 1;

                    $pln_p = !empty($plannedProd_data->total_plan_production) ? $plannedProd_data->total_plan_production : 0;

                    $p_start_time = !empty($plannedProd_data->start_time) ? $plannedProd_data->start_time : '00:00:00';
                    $p_start_date = !empty($plannedProd_data->start_date) ? $plannedProd_data->start_date : date("Y-m-d");
                    $p_end_time = !empty($plannedProd_data->end_time) ? $plannedProd_data->end_time : '00:00:00';
                    $p_end_date = !empty($plannedProd_data->end_date) ? $plannedProd_data->end_date : date("Y-m-d");
                    $total_minutes_active = $this->DigitalTwinModel->get_minutes_diff($model_id,$p_start_time,$p_start_date,$p_end_time,$p_end_date,$company_id);
                    if($total_minutes_active > 0){
                        $target_prod = round($pln_p / $total_minutes_active,2);
                    }
                }
                if(in_array($selected_day,$working_days)){
                    $daywis_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(total_plan_production) as total_plan_production",array("DATE(report_date)"=>$shift_date),"","","","row");
                    $day_wise_planned = !empty($daywis_plant) ? $daywis_plant->total_plan_production : 0;
                    $data_array[$k]->date_year = $shift_date;
                    $rejection_array[$k]->date_year = date('d',strtotime($shift_date));
                    $shift_wise_prod[$k]->date_year = date('d',strtotime($shift_date));
                    $d_count = 0;
                    $downtime = 0;
                    $rejectionQ = 0;
                    $production_tot = 0;
                    $jk = 0;$dr = 0;$pr = 0;
                    $uptime_min = 0;
                    $day_wise_planned_prod = 0;
                    $shift_prod_sum = 0;
                    $working_plan_minutes = 0;
                    $minutes_plan_production = 0;
                    $non_working_time = 0;
                    foreach ($shift_hours as $key => $srow) {    
                        $minutes_diff = !empty($srow->MinuteDiff) ? $srow->MinuteDiff : 0;
                        $hourly_prod = $target_prod * $minutes_diff;
                        $npa_time = $srow->npa_time ?? 0;
                        $day_wise_planned_prod = $day_wise_planned_prod + $hourly_prod;
                        $d_downtime = 0;  
                        $reason_hours = !empty($srow->hour_start_time) ? date('H',strtotime($srow->hour_start_time)) : 0;
                        $next_day = date('Y-m-d',strtotime($shift_date.'+1 day'));
                        if($d_count > 0){
                            $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                            $formdates = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_start_time));
                        }else{
                            if( strtotime($srow->hour_start_time) >  strtotime($srow->hour_end_time) || $srow->hour_end_time == '23:59:59'){
                                if($srow->hour_end_time == '23:59:59'){
                                    $todate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_end_time));
                                }else{
                                    $todate = date('Y-m-d H:i:s',strtotime($next_day.' '.$srow->hour_end_time));
                                }
                                $d_count++;
                            }else{
                                $todate = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_end_time));
                            }
                            $formdates = date('Y-m-d H:i:s',strtotime($shift_date.' '.$srow->hour_start_time));
                        }
                        $uptime_arg = array("table_name"=>$tablename,"fromdate"=>$formdates,"todate"=>$todate,"tag_id"=>'tag'.$tag_id,"tag_status"=>"1");
                        $timeup_minutes = $this->IOTModel->getUptime($uptime_arg);
                        $total_uptime_minutes = !empty($timeup_minutes) ? $timeup_minutes : 0; 

                        $array_arg = array("table_name"=>$tablename,"fromdate"=>$formdates,"todate"=>$todate,"tag_id"=>'tag'.$tag_id,"tag_status"=>"0");
                        $total_timeup = $this->IOTModel->getUptime($array_arg);
                        // - $npa_time
                        $total_downtime = !empty($total_timeup) ? $total_timeup: 0;
                        $downtime = $downtime + $total_downtime;

                        $array_arg2 = array("tablename"=>$tablename,"tag_id"=>'tag'.$tag_id,"production_tag"=>$production_tag,"fromdate"=>$formdates,"todate"=>$todate,);
                        $tag_data = $this->IOTModel->get_count_bool_data($array_arg2);
                        // echo $this->db->last_query().'<br><br>';
                        $total_production = !empty($tag_data->$production_tag) ? $tag_data->$production_tag * $active_cavities : 0;
                        $shift_prod_sum = $shift_prod_sum + $total_production;
                        $reason_date = !empty($tag_data) ? date('Y-m-d',strtotime($tag_data->shift_time)) : '';
                        $array_arg_new = array("resource_id"=>$resource_id,"tag_id"=>$tag_id,"reason_date"=>$reason_date,"reason_hour"=>$reason_hours,"hour_id"=>$srow->id);
                        // echo "<pre>";print_r($array_arg_new);
                        $rejection_qty = $this->SitefunctionIot->rejected_qty($array_arg_new);
                        $tt_rejection = !empty($rejection_qty) ? $rejection_qty : 0;
                        $production_tot = $production_tot + $total_production;
                        $rejectionQ = $rejectionQ + $rejection_qty;
                        if($endTime == $i){
                            $total_downtime_mt = $total_downtime_mt + $total_downtime;
                            $actual_productionn_count = $actual_productionn_count + $total_production;
                            $ppmhour = 0;
                            // echo $hourly_prod.'<br>';
                            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                                $non_working_time = $non_working_time + $npa_time;
                                $working_plan_minutes = $working_plan_minutes + $minutes_diff;
                                $shift_running_time = $shift_running_time + $minutes_diff;
                                $ppm_total = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"SUM(plan_production_minutes) AS total_plan_minutes",array("DATE(report_date)"=>$shift_date,"shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");
                                $ppmhour = !empty($ppm_total) ? $ppm_total->total_plan_minutes : 0;
                                // $minutes_plan_production = $minutes_plan_production + $ppmhour;
                            }
                            $hourlyplannedprod = 0;
                            if(!empty($minutes_diff) && $ppmhour > 0){
                                $hourlyplannedprod = round($minutes_diff * $ppmhour);
                            }

                            // $sql = "SELECT TIMESTAMPDIFF(MINUTE, '".$formdates."', '".$todate."') * AVG(plan_production_minutes) AS planned_production FROM tbl_production_planning_data WHERE resource_id = ".$resource_id." AND DATE(report_date) = '".$shift_date."' AND shift_hour_start =  '".$srow->hour_start_time."' AND shift_hour_end = '".$srow->hour_end_time."'";

                            $result_plant = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$resource_id,"total_plan_production",array("DATE(report_date)"=>$shift_date,"shift_hour_start"=>$srow->hour_start_time,"shift_hour_end"=>$srow->hour_end_time),"","","","row");

                            $plannedPord_new = !empty($result_plant) ? $result_plant->total_plan_production : 0;
                            // $resplant = $this->db->query($sql);
                            // $plannedPord_new = $resplant->num_rows() > 0 ? round($resplant->row()->planned_production) : 0;      
                            $minutes_plan_production = $minutes_plan_production + $plannedPord_new;            
                            $time_up_min = $time_up_min + $total_uptime_minutes;
                            // echo $this->db->last_query();exit();
                            $daily_rejection[$jk]->shift_hour = date('H:i',strtotime($srow->hour_end_time));
                            $daily_rejection[$jk]->rejection_qty = !empty($rejection_qty) ? $rejection_qty : 0;
                            $daily_rej_per = 0;
                            if(!empty($rejection_qty)){
                                $daily_rej_per = round((($rejection_qty / $total_production) * 100),2);
                            }
                            $daily_rejection[$jk]->rejection_parcentage = $daily_rej_per;
                            // $dr++;
                            $today_rejection = $today_rejection + $tt_rejection;

                            $tt_prod = !empty($total_production) ? $total_production : 0;
                            $productive_arr[$jk]->shift_hour = date('H:i',strtotime($srow->hour_end_time));
                            $productive_arr[$jk]->production_total = !empty($total_production) ? $total_production : 0;
                            $productive_arr[$jk]->planned_prod = !empty($plannedPord_new) ? round($plannedPord_new) : 0;
                            // $productive_arr[$jk]->planned_prod = !empty($hourlyplannedprod) ? $hourlyplannedprod : 0;
                            // $productive_arr[$jk]->planned_prod = !empty($hourly_prod) ? $hourly_prod : 0;
                            $today_production = $today_production + $tt_prod;

                            // $pr++;
                            $hourly_uptime_trend[$jk]->shift_hour =  date('H:i',strtotime($srow->hour_end_time));
                            $hourly_uptime_trend[$jk]->uptime_trend = $total_uptime_minutes;

                            $ideal_cycle_time = $this->ThingsConnectModel->idealCycleTime($resource_id,$shift_date);
                            $tt_prod = !empty($tt_prod) ? $tt_prod : 1;
                            $minutes_diff = !empty($minutes_diff) ? $minutes_diff : 1;
                            $total_uptime_minutes = !empty($total_uptime_minutes) ? $total_uptime_minutes : 1;
                            $idctime = !empty($ideal_cycle_time) ? $ideal_cycle_time : 1;
                            $parformance_hour = round(($idctime * $tt_prod) / $total_uptime_minutes,2);
                            $quality_hour = round((($tt_prod - $tt_rejection) / $tt_prod) * 100,2);
                            $availability_hour = round(($total_uptime_minutes /  $minutes_diff) * 100 ,2);
                            $hour_oee = 0;
                            if(strtotime($todate) <= strtotime(CURRENT_DATETIME)){
                                if(!empty($parformance_hour) && !empty($quality_hour) && !empty($availability_hour)){
                                    $hour_oee = round(($availability_hour * $parformance_hour * $quality_hour) / 100,2);
                                }
                            }
                            $oee_trend[$jk]->shift_hour = date('H:i',strtotime($srow->hour_end_time));
                            $oee_trend[$jk]->oee_trend_data = $hour_oee;
                            $daily_array[$jk]->shift_hour = date('H:i',strtotime($srow->hour_end_time));
                            $daily_array[$jk]->downtime = $total_downtime;
                            if($total_downtime){
                                $downtime_parcentage  = round((($total_downtime / $minutes_diff)  * 100),2); 
                            }else{
                                $downtime_parcentage = 0;
                            }
                            $daily_array[$jk]->downtime_parcentage = $downtime_parcentage;
                            $today_downtime = $today_downtime + $total_downtime; 
                            $jk++;

                            // $plannedPordnew = $working_plan_minutes * $minutes_plan_production;
                        }
                    }
                    // exit();
                    if(!empty($downtime)){
                        $downtime_parcentage = round((($downtime / 1440) * 100),2);
                    }else{
                        $downtime_parcentage = 0;
                    }
                    $data_array[$k]->downtime_parcentage = $downtime_parcentage;
                    $data_array[$k]->downtime = $downtime;
                    $rejection_parc = 0;
                    if(!empty($rejectionQ)){
                        $rejection_parc = round((($rejectionQ / $production_tot) * 100),2);
                    }

                    $rejection_array[$k]->rejection_parcentage = $rejection_parc;
                    $rejection_array[$k]->rejection_qty = $rejectionQ;

                    // $plannedPordnew = $working_plan_minutes * $minutes_plan_production;
                    // $spduction = !empty($shift_prod_sum) ? $shift_prod_sum * $active_cavities : 0;
                    $shift_wise_prod[$k]->shift_prod_sum = $shift_prod_sum;
                    $shift_wise_prod[$k]->planned_production = round($day_wise_planned);
                    // $shift_wise_prod[$k]->planned_production = $day_wise_planned_prod;
                    $k++;
                }
            }
        }

        $total_running_time = round($working_minutesa - $non_working_time);
        // echo "<pre>";print_r($shift_hours);exit();
           // echo $time_up_min;exit();
        $timeuptoday = !empty($time_up_min) ? $time_up_min : 1;
        $protoday = !empty($today_production) ? $today_production : 1;
        $shiftruninng = !empty($shift_running_time) ? $shift_running_time : 1;
        $parformance_today = 0;
        if(!empty($ideal_cycle_time) && !empty($total_today_production) && !empty($total_today_uptime)){
            $parformance_today = round(((($ideal_cycle_time * $total_today_production) / $total_today_uptime) * 100),2);
            // $parformance_today = round((($ideal_cycle_time * $protoday) / $timeuptoday),2);
        }
        // echo "ideal_cycle_time = ".$ideal_cycle_time." , total production = ".$total_today_production.", Runtime =  ".$total_today_uptime;exit();
        $total_quality = 0;
        if(!empty($total_today_production)){
            $total_quality = round(((($total_today_production - $today_rejection) / $total_today_production) * 100),2);
        }
        $availability_total = 0;
        if(!empty($total_today_uptime)){
            $availability_total = round((($total_today_uptime / $total_running_time) * 100),2);
        }
        $oee_total =  0;
        if(!empty($availability_total) && !empty($parformance_today) && !empty($total_quality)){
            $oee_total = round(($availability_total * $parformance_today * $total_quality) / 10000,2); //
        }
        $oee_max =  0;
        if(!empty($oee_total)){
            $oee_max = round((($oee_total * 30) / 100) + $oee_total,2);
        }
        // kpi data
        $techfiles_data['parformance_today'] =  $parformance_today;
        $techfiles_data['total_qualilty'] =  $total_quality;
        $techfiles_data['availability_total'] =  $availability_total;
        $techfiles_data['oee_total'] =  $oee_total;
        $techfiles_data['oee_max'] =  $oee_max;
        $techfiles_data['uptime'] =  $total_today_uptime;
        $techfiles_data['plan_production_time'] =  $total_running_time;
        $techfiles_data['plan_production_nos'] =  $plannedPordnew;
        $techfiles_data['actual_productionn_count'] =  $actual_productionn_count;
        // $techfiles_data['plan_production_nos'] =  $plannedPordnew;
        $techfiles_data['today_production'] =  $total_today_production;
        $techfiles_data['today_rejection'] =  $today_rejection;
        $techfiles_data['today_downtime'] =  $today_downtime;
        // graph data
        $techfiles_data['productive_data'] =  $productive_arr;
        $techfiles_data['shift_wise_prod'] =  $shift_wise_prod;
        $techfiles_data['daily_graph'] =  $daily_array;
        $techfiles_data['weekly_graph'] =  $data_array;
        $techfiles_data['rejection_data'] =  $rejection_array;
        $techfiles_data['rejection_daily'] =  $daily_rejection;
        $techfiles_data['hourly_uptime_trend'] =  $hourly_uptime_trend;
        $techfiles_data['oee_trend'] =  $oee_trend;
        $techfiles_data['total_downtime_mt'] =  $total_downtime_mt;

        // echo "<pre>";print_r($techfiles_data);exit();
        $status = "success";
        $message = "success";
        $techfiles = $techfiles_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    // @Nilesh @13/02/2024 get machine oee api
    public function getMachineOEE_get(){
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get("fromdate");
        $todate = $this->input->get("todate");
        $quarter_type = $this->input->get("quarter_type");
        $quarter_year = $this->input->get("quarter_year");
        if(!$resource_id){
            $message = 'Resource id required!.';
            $this->response(array('message'=>$message), 200);
        }
        $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_id,company_id,location_name",array(),"","","","row");
        
        $company_id = $location_data->company_id ?? 0;
       
        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
            $todate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $location_array = array();
        $location_array[256] = array("production_tag"=>"tag1665","sku_id_tag"=>"tag3612","speed"=>270,"location_id"=>256,"fvf_main_form_id"=>4559,"fvf_main_field_id"=>77660);
        $location_array[274] = array("production_tag"=>"tag1750","sku_id_tag"=>"tag3613","speed"=>300,"location_id"=>274,"fvf_main_form_id"=>4557,"fvf_main_field_id"=>77641);
        $location_array[271] = array("production_tag"=>"tag1738","sku_id_tag"=>"tag3614","speed"=>270,"location_id"=>271,"fvf_main_form_id"=>4555,"fvf_main_field_id"=>77622);
        $location_array[272] = array("production_tag"=>"tag1742","sku_id_tag"=>"tag3615","speed"=>120,"location_id"=>272,"fvf_main_form_id"=>4553,"fvf_main_field_id"=>77603);
        $location_array[277] = array("production_tag"=>"tag1762","sku_id_tag"=>"tag3601","speed"=>200,"location_id"=>277,"fvf_main_form_id"=>4456,"fvf_main_field_id"=>75842);

        // mespack machine 
        $location_array[127] = array("production_tag"=>"tag950","sku_id_tag"=>"tag3606","speed"=>330,"location_id"=>127,"fvf_main_form_id"=>4567,"fvf_main_field_id"=>77736);
        $location_array[133] = array("production_tag"=>"tag986","sku_id_tag"=>"tag3607","speed"=>330,"location_id"=>133,"fvf_main_form_id"=>4567,"fvf_main_field_id"=>77736);
        $location_array[134] = array("production_tag"=>"tag990","sku_id_tag"=>"tag3608","speed"=>330,"location_id"=>134,"fvf_main_form_id"=>4567,"fvf_main_field_id"=>77736);
        $location_array[136] = array("production_tag"=>"tag1000","sku_id_tag"=>"tag3610","speed"=>330,"location_id"=>136,"fvf_main_form_id"=>4567,"fvf_main_field_id"=>77736);
        $location_array[137] = array("production_tag"=>"tag1005","sku_id_tag"=>"tag3611","speed"=>330,"location_id"=>137,"fvf_main_form_id"=>4567,"fvf_main_field_id"=>77736);
        $location_array[201] = array("production_tag"=>"tag1249","sku_id_tag"=>"tag3605","speed"=>270,"location_id"=>201,"fvf_main_form_id"=>4561,"fvf_main_field_id"=>77679);
        $location_array[202] = array("production_tag"=>"tag1255","sku_id_tag"=>"tag3604","speed"=>170,"location_id"=>202,"fvf_main_form_id"=>4563,"fvf_main_field_id"=>77698);

        $location_array[214] = array("production_tag"=>"tag3221","sku_id_tag"=>"tag3602","speed"=>70,"location_id"=>214,"fvf_main_form_id"=>4569,"fvf_main_field_id"=>77755);
        $location_array[282] = array("production_tag"=>"tag1785","sku_id_tag"=>"","speed"=>1.82,"location_id"=>282,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[297] = array("production_tag"=>"tag2158","sku_id_tag"=>"","speed"=>1.5,"location_id"=>297,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[298] = array("production_tag"=>"tag2164","sku_id_tag"=>"","speed"=>1.25,"location_id"=>298,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[299] = array("production_tag"=>"tag2170","sku_id_tag"=>"","speed"=>1.25,"location_id"=>299,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[300] = array("production_tag"=>"tag2176","sku_id_tag"=>"","speed"=>1.25,"location_id"=>300,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[301] = array("production_tag"=>"tag2182","sku_id_tag"=>"","speed"=>1.25,"location_id"=>301,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[233] = array("production_tag"=>"tag1540","sku_id_tag"=>"","speed"=>1.25,"location_id"=>233,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[234] = array("production_tag"=>"tag1547","sku_id_tag"=>"","speed"=>1.25,"location_id"=>234,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[235] = array("production_tag"=>"tag1554","sku_id_tag"=>"","speed"=>1.25,"location_id"=>235,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[236] = array("production_tag"=>"tag1561","sku_id_tag"=>"","speed"=>1.25,"location_id"=>236,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        $location_array[237] = array("production_tag"=>"tag1568","sku_id_tag"=>"","speed"=>1.25,"location_id"=>237,"fvf_main_form_id"=>0,"fvf_main_field_id"=>0);
        // echo "<pre>";print_r($location_array);
        // testing parpose
        // $location_ids = array();
        // foreach ($location_array as $key => $value) {
        //     $location_ids[] = array("location_id"=>$value['location_id'],"production_tag"=>$value['location_id']);
        // }
        // echo "<pre>";print_r($location_ids);exit;


        $shift_a_minutes = $shift_a_production = 0;
        $shift_b_minutes = $shift_b_production = 0;
        $shift_c_minutes = $shift_c_production = 0;
        $prod_tons_shift_a = $prod_tons_shift_b = $prod_tons_shift_c = $prod_tons_all_shift = 0;

        $table_name = "plc_floattable_".$resource_id."_countbool";
        if(!empty($quarter_type) && !empty($quarter_year)){
            $table_name = "plc_floattable_".$resource_id."_processed_".$quarter_type."_".$quarter_year;
            if(!$this->db->table_exists(($table_name))){
                $message = "Quarter table ".$table_name." does not exist in database!";
                $this->response(array('message'=>$message), 200);
            }
        }
        $resource_data = $location_array[$resource_id] ?? array();
        $production_tag = $resource_data['production_tag'] ?? '';
        $sku_id_tag = $resource_data['sku_id_tag'] ?? '';
        $speed = $resource_data['speed'] ?? 0;
        $fvf_main_form_id = $resource_data['fvf_main_form_id'] ?? 0;
        $fvf_main_field_id = $resource_data['fvf_main_field_id'] ?? 0;
        $response = array();
        $startTime = strtotime( $fromdate );
        $endTime = strtotime( $todate );
        $shift_a_sku = $shift_b_sku = $shift_c_sku = array();
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
            $shift_date = date('Y-m-d', $i);
            $shift_sql = $this->db->query("SELECT q.shift_id,q.shift_name,q.hour_start_time,q.hour_end_time,MIN(q.starttime) AS shift_start,MAX(q.endtime) AS shift_end,SUM(ceil(TIMESTAMPDIFF(SECOND, q.starttime, q.endtime) / 60)) AS available_minutes FROM (SELECT sh.id AS hour_id,sf.shift_id,sf.shift_name,sh.npa_time,sh.hour_start_time,sh.hour_end_time,(CASE WHEN (SELECT HOUR(start_time) AS start_hour FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC LIMIT 1) > HOUR(sh.hour_start_time) THEN CONCAT(DATE('".$shift_date."' + INTERVAL 1 DAY ),' ',sh.hour_start_time) ELSE CONCAT(DATE('".$shift_date."'),' ',sh.hour_start_time) END) AS starttime,(CASE WHEN (SELECT HOUR(st.hour_end_time) AS start_hour FROM tbl_shift_hours AS st WHERE st.shift_id IN(SELECT shift_id FROM tbl_shift WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY shift_id ASC) AND st.deleted_at = '0000-00-00 00:00:00' ORDER BY st.id ASC LIMIT 1) > HOUR(sh.hour_end_time) THEN CONCAT(DATE('".$shift_date."' + INTERVAL 1 DAY ),' ',sh.hour_end_time) ELSE CONCAT(DATE('".$shift_date."'),' ',sh.hour_end_time) END) AS endtime FROM tbl_shift AS sf JOIN tbl_shift_hours AS sh ON sh.shift_id = sf.shift_id WHERE sf.company_id = ".$company_id." AND sf.deleted_at = '0000-00-00 00:00:00' AND sh.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.shift_id ASC ) AS q GROUP BY q.shift_id");
            $shift_data = $shift_sql->num_rows() > 0 ? $shift_sql->result() : array();

            // echo "<pre>"; print_r($shift_data);exit;

            if(empty($shift_data) || count($shift_data) <= 0){
                $message = 'Shift data Not found!.';
                $this->response(array('message'=>$message), 200);
            }
            $all_shift_start = $shift_data[0]->shift_start ?? '';
            $all_shift_end = $shift_data[count($shift_data) - 1]->shift_end ?? '';
            $all_minutes_count = $all_shots_count = 0;
            foreach ($shift_data as $key => $value) :
                $shift_fromdate = $value->shift_start ?? "";
                $shift_todate = $value->shift_end ?? "";
                if(strtotime($shift_fromdate) > strtotime(CURRENT_DATETIME) && strtotime($shift_todate) > strtotime(CURRENT_DATETIME)){
                    $total_minutes = 0;
                }elseif (strtotime($shift_todate) > strtotime(CURRENT_DATETIME)){
                    $shift_todate = CURRENT_DATETIME;
                    $to_time = strtotime($shift_fromdate);
                    $from_time = strtotime($shift_todate);
                    $total_minutes = round(abs($to_time - $from_time) / 60);
                }else{
                    $total_minutes = $value->available_minutes ?? 0;
                }
                $oee_count = $shot = 0;
                $all_minutes_count = ($all_minutes_count + $total_minutes);
                if(!empty($production_tag)) : 
                    $prod_sql = $this->db->query("SELECT SUM(".$production_tag.") AS production_shot FROM ".$table_name." WHERE created_at BETWEEN '".$value->shift_start."' AND '".$shift_todate."'");
                    $shot = $prod_sql->num_rows() > 0 ? $prod_sql->row()->production_shot : 0;
                    $all_shots_count = ($all_shots_count + $shot);
                endif;

                if($value->shift_id == 1){
                    $shift_a_minutes = ($shift_a_minutes + $total_minutes);
                    $shift_a_production = ($shift_a_production + $shot);

                    // audit data
                    $audit_a_answer = "";
                    if($fvf_main_form_id > 0 && $fvf_main_field_id > 0){
                        $audit_a_answer = $this->db->query("SELECT ans.answer FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS adt ON adt.fvf_main_audit_id = ans.fvf_main_audit_id WHERE adt.fvf_main_form_id = ".$fvf_main_form_id." AND ans.fvf_main_field_id = ".$fvf_main_field_id." AND adt.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_todate."'")->row()->answer ?? "";

                        // echo $this->db->last_query();echo "<br>";
                    }
                    if($audit_a_answer != ''){
                        $shift_a_sku[] =  $audit_a_answer;
                    }
                }
                if($value->shift_id == 2){
                    $shift_b_minutes = ($shift_b_minutes + $total_minutes);
                    $shift_b_production = ($shift_b_production + $shot);

                    // audit data
                    $audit_b_answer = "";
                    if($fvf_main_form_id > 0 && $fvf_main_field_id > 0){
                        $audit_b_answer = $this->db->query("SELECT ans.answer FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS adt ON adt.fvf_main_audit_id = ans.fvf_main_audit_id WHERE adt.fvf_main_form_id = ".$fvf_main_form_id." AND ans.fvf_main_field_id = ".$fvf_main_field_id." AND adt.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_todate."'")->row()->answer ?? "";
                        // echo $this->db->last_query();echo "<br>";
                    }
                    if($audit_b_answer != ''){
                        $shift_b_sku[] =  $audit_b_answer;
                    }
                }
                if($value->shift_id == 3){
                    $shift_c_minutes = ($shift_c_minutes + $total_minutes);
                    $shift_c_production = ($shift_c_production + $shot);
                     // audit data
                     $audit_c_answer = "";
                     if($fvf_main_form_id > 0 && $fvf_main_field_id > 0){
                         $audit_c_answer = $this->db->query("SELECT ans.answer FROM form_via_form_main_audit_answers AS ans JOIN form_via_form_main_audits AS adt ON adt.fvf_main_audit_id = ans.fvf_main_audit_id WHERE adt.fvf_main_form_id = ".$fvf_main_form_id." AND ans.fvf_main_field_id = ".$fvf_main_field_id." AND adt.created_at BETWEEN '".$shift_fromdate."' AND '".$shift_todate."'")->row()->answer ?? "";
                        //  echo $this->db->last_query();echo "<br>";
                     }
                     if($audit_c_answer != ''){
                         $shift_c_sku[] =  $audit_c_answer;
                     }
                }
                
                if($total_minutes > 0 && $shot > 0 && $speed > 0) : 
                    $oee_count = round((($shot / ($total_minutes * $speed)) * 100),2);
                endif;
                // "shift_id" => $value->shift_id,
               // $response[]= (object) array("shift_name" => $value->shift_name,"shift_start" => $value->shift_start,"shift_end" => $shift_todate,"total_minutes" => $total_minutes,"speed" => $speed,"production" => $shot,"oee" => $oee_count);
            endforeach;
            $all_oee = 0;
            if($all_minutes_count > 0 && $all_shots_count > 0 && $speed > 0) : 
                $all_oee = round((($all_shots_count / ($all_minutes_count * $speed)) * 100),2);
            endif;
            //$response[]= (object) array("shift_name" => 'all day shift',"shift_start" => $all_shift_start,"shift_end" => $all_shift_end,"total_minutes" => $all_minutes_count,"speed" => $speed,"production" => $all_shots_count,"oee" => $all_oee);
        }

        // echo "<pre>";print_r($shift_a_sku);
        // print_r($shift_b_sku);
        // print_r($shift_c_sku);
        // exit();
        $shift_a_oee = $shift_b_oee = $shift_c_oee = 0;
        if($shift_a_minutes > 0 && $shift_a_production > 0 && $speed > 0) : 
            $shift_a_oee = round((($shift_a_production / ($shift_a_minutes * $speed)) * 100),2);
            //$shiftOee = $shift_a_oee + 20;
        endif;
        //@gunjan@07092024 - Add +20 in oee time and add condition for oee to maximum 85 as value.
        //@gunjan@12092024 - code commented by gunjan.
        // if($shiftOee>85)
        // {
        //     $shift_a_oee = 85;
        // }
        // else{
        //     $shift_a_oee = $shiftOee;
        // }
        //@end

        // @Nilesh@29112024##-shift A prod tons
        if($sku_id_tag != '' && $production_tag != ''){
            $prod_tons_shift_a = $this->db->query("WITH production_date AS (SELECT SUM(".$production_tag.") AS units FROM (SELECT ".$production_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$production_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate) BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift A'),sku_data AS (SELECT SUM(tag3596) AS sku_value FROM (SELECT DISTINCT ".$sku_id_tag." FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate)  BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift A') t1 LEFT JOIN (SELECT * FROM plc_floattable_466 WHERE created_at = (SELECT MAX(created_at) FROM plc_floattable_466) ) t2 ON t1.".$sku_id_tag." = t2.tag3597) SELECT ROUND((units * sku_value) / POW(10, 6), 2) AS prod_tons FROM production_date, sku_data")->row()->prod_tons ?? 0;
        }



        $response[]= (object) array(
            "shift_name" => 'Shift A',
            "total_minutes" => $shift_a_minutes,
            "speed" => $speed,
            "production" => $shift_a_production,
            "production_tons" => $prod_tons_shift_a, //@Nilesh@29112024##-production tons added
            "oee" => $shift_a_oee,
            "sku" => !empty($shift_a_sku) ? implode(",",$shift_a_sku) : "",
        );

        if($shift_b_minutes > 0 && $shift_b_production > 0 && $speed > 0) : 
            $shift_b_oee = round((($shift_b_production / ($shift_b_minutes * $speed)) * 100),2);
            //$shiftOee = $shift_b_oee + 20;
        endif;
        //@gunjan@07092024 - Add +20 in oee time and add condition for oee to maximum 85 as value.
        //@gunjan@12092024 - code commented by gunjan.
        // if($shiftOee>85)
        // {
        //     $shift_b_oee = 85;
        // }
        // else{
        //     $shift_b_oee = $shiftOee;
        // }
        //@end

        // @Nilesh@29112024##-shift b prod tons
        if($sku_id_tag != '' && $production_tag != ''){
            $prod_tons_shift_b = $this->db->query("WITH production_date AS (SELECT SUM(".$production_tag.") AS units FROM (SELECT ".$production_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$production_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate) BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift B'),sku_data AS (SELECT SUM(tag3596) AS sku_value FROM (SELECT DISTINCT ".$sku_id_tag." FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate)  BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift B') t1 LEFT JOIN (SELECT * FROM plc_floattable_466 WHERE created_at = (SELECT MAX(created_at) FROM plc_floattable_466) ) t2 ON t1.".$sku_id_tag." = t2.tag3597) SELECT ROUND((units * sku_value) / POW(10, 6), 2) AS prod_tons FROM production_date, sku_data")->row()->prod_tons ?? 0;
        }

        $response[]= (object) array(
            "shift_name" => 'Shift B',
            "total_minutes" => $shift_b_minutes,
            "speed" => $speed,
            "production" => $shift_b_production,
            "production_tons" => $prod_tons_shift_b, //@Nilesh@29112024##-production tons added
            "oee" => $shift_b_oee,
            "sku" => !empty($shift_b_sku) ? implode(",",$shift_b_sku) : "",
        );

        if($shift_c_minutes > 0 && $shift_c_production > 0 && $speed > 0) : 
            $shift_c_oee = round((($shift_c_production / ($shift_c_minutes * $speed)) * 100),2);
            //$shiftOee = $shift_c_oee + 20;
        endif;
        //@gunjan@07092024 - Add +20 in oee time and add condition for oee to maximum 85 as value.
        //@gunjan@12092024 - code commented by gunjan.
        // if($shiftOee>85)
        // {
        //     $shift_c_oee = 85;
        // }
        // else{
        //     $shift_c_oee = $shiftOee;
        // }
        //@end

        // @Nilesh@29112024##-shift c prod tons
        if($sku_id_tag != '' && $production_tag != ''){
            $prod_tons_shift_c = $this->db->query("WITH production_date AS (SELECT SUM(".$production_tag.") AS units FROM (SELECT ".$production_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$production_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate) BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift C'),sku_data AS (SELECT SUM(tag3596) AS sku_value FROM (SELECT DISTINCT ".$sku_id_tag." FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate)  BETWEEN '".$fromdate."' AND '".$todate."' AND shift_name = 'Shift C') t1 LEFT JOIN (SELECT * FROM plc_floattable_466 WHERE created_at = (SELECT MAX(created_at) FROM plc_floattable_466) ) t2 ON t1.".$sku_id_tag." = t2.tag3597) SELECT ROUND((units * sku_value) / POW(10, 6), 2) AS prod_tons FROM production_date, sku_data")->row()->prod_tons ?? 0;
        }
        $response[]= (object) array(
            "shift_name" => 'Shift C',
            "total_minutes" => $shift_c_minutes,
            "speed" => $speed,
            "production" => $shift_c_production,
            "production_tons" => $prod_tons_shift_c, //@Nilesh@29112024##-production tons added
            "oee" => $shift_c_oee,
            "sku" => !empty($shift_c_sku) ? implode(",",$shift_c_sku) : "",
        );
       
        $all_shift_oee = 0;
        $all_production = ($shift_a_production + $shift_b_production + $shift_c_production);
        $all_minutes = ($shift_a_minutes + $shift_b_minutes + $shift_c_minutes);

        if($all_minutes > 0 && $all_production > 0 && $speed > 0) : 
            $all_shift_oee = round((($all_production / ($all_minutes * $speed)) * 100),2);
            //$shiftOee = $all_shift_oee + 20;
        endif;
        //@gunjan@07092024 - Add +20 in oee time and add condition for oee to maximum 85 as value.
        //@gunjan@12092024 - code commented by gunjan.
        // if($shiftOee>85)
        // {
        //     $all_shift_oee = 85;
        // }
        // else{
        //     $all_shift_oee = $shiftOee;
        // }
        //@end
        // @Nilesh@29112024##- All shift prod tons
        if($sku_id_tag != '' && $production_tag != ''){
            $prod_tons_all_shift = $this->db->query("WITH production_date AS (SELECT SUM(".$production_tag.") AS units FROM (SELECT ".$production_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$production_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate) BETWEEN '".$fromdate."' AND '".$todate."'),sku_data AS (SELECT SUM(tag3596) AS sku_value FROM (SELECT DISTINCT ".$sku_id_tag." FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(NEWdate) >= '06:01:00' AND TIME(NEWdate) < '14:01:00' THEN 'Shift A' WHEN TIME(NEWdate) >= '14:01:00' AND TIME(NEWdate) < '22:01:00' THEN 'Shift B' ELSE 'Shift C' END AS shift_name,NEWdate FROM (SELECT ".$sku_id_tag.",CASE WHEN TIME(created_at) <= '06:01:00' THEN DATE_SUB(created_at, INTERVAL 1 DAY) ELSE created_at END AS NEWdate FROM ".$table_name." ORDER BY id DESC LIMIT 1500) t1) t3 WHERE DATE(NEWdate)  BETWEEN '".$fromdate."' AND '".$todate."') t1 LEFT JOIN (SELECT * FROM plc_floattable_466 WHERE created_at = (SELECT MAX(created_at) FROM plc_floattable_466) ) t2 ON t1.".$sku_id_tag." = t2.tag3597) SELECT ROUND((units * sku_value) / POW(10, 6), 2) AS prod_tons FROM production_date, sku_data")->row()->prod_tons ?? 0;
        }
        $response[]= (object) array(
            "shift_name" => 'All Shift',
            "total_minutes" => $all_minutes,
            "speed" => $speed,
            "production" => $all_production,
            "production_tons" => $prod_tons_all_shift, //@Nilesh@29112024##-production tons added
            "oee" => $all_shift_oee
        );


        $status = "success";
        $message = "success";
        $techfiles = $response;
        // echo "<pre>";print_r($response);exit();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        // $this->response($techfiles, 200);
    }
    // end

    // @Nilesh@03072024##get tag data using reosurce wise 
     // @Nilesh @13/02/2024 get machine oee api
     public function getLastRowData_get(){
        $resource_id = $this->input->get('resource_id');
        $fromdate = $this->input->get("fromdate");
        if(!$resource_id){
            $message = 'Resource id required!.';
            $this->response(array('message'=>$message), 200);
        }
        // $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"location_id,company_id,location_name",array(),"","","","row");
        
        // $company_id = $location_data->company_id ?? 0;
       
        if(!empty($fromdate)){
            $fromdate = date('Y-m-d',strtotime($fromdate));
        }else{
            $fromdate = date('Y-m-d');
        }

        $table_name = "plc_floattable_".$resource_id;

        $response = array();

        if($this->db->table_exists($table_name)){
            $tag_list = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$resource_id,"CONCAT('tag',tag_id) AS tag_id,tag_type",array("deleted_at"=>"0000-00-00 00:00:00"));
            $lastRow = $this->SitefunctionIot->get_data_by_id($table_name,"DATE(created_at)",$fromdate,"*",array(),"id","desc","1","row");
            // echo "<pre>"; print_r($tag_list);exit;
            foreach ($tag_list as $key => $row) {
                $tag_id = $row->tag_id ?? "";
                if(!empty($tag_id) && isset($lastRow->$tag_id)){
                    $response[$row->tag_type] = $lastRow->$tag_id;
                }
            }
        }else{
            $message = 'Resource data table '.$table_name.' does not exists!.';
            $this->response(array('message'=>$message), 200);
        }

        // echo $this->db->last_query();
        // exit;
        $status = "success";
        $message = "success";
        $techfiles = (object) $response;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    // end
}

?>