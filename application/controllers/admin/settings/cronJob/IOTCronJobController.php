<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class IOTCronJobController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        $this->load->model('ComputerVisionModel');
        $this->load->model('IOTModel');
        $this->load->model("ThingsConnectModel");
    }

    // @Nilesh@11092024##-plan production transfer machine wise to tbl_production_planning_data for all company 
    public function iotPlanProductionTransfer(){
        
        $today_date = date('Y-m-d');
        $company_id = $this->input->get("company_id");
        $resource_id = $this->input->get("resource_id");
        if(!$company_id){
            echo "Company Id required!";
            return false;
        }
        // $this->addCronLog(24,$company_id);
        $where_array = array("location_status"=>"1","compatibility_status"=>"1","deleted_at"=>"0000-00-00 00:00:00");
        if(!empty($resource_id) && $resource_id > 0){
            $where_array['location_id'] = $resource_id;
        }
        $locationList = $this->SitefunctionIot->get_data_by_id("locations","company_id",$company_id,"*",$where_array);
        // echo $this->db->last_query();exit();
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        // $working_days = !empty($shiftStart->working_days) ? explode(",", $shiftStart->working_days) : array();

        $shiftstarttime = !empty($shiftStart->start_time) ? $today_date.' '.$shiftStart->start_time : '';
        $checkToday = strtotime(CURRENT_DATETIME); // CURRENT_DATETIME
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d');
            // $fromdate = date('Y-m-d',strtotime('2022-12-23'));
        }else{
            // $fromdate = date('Y-m-d',strtotime('2022-12-23'));
            $fromdate = date('Y-m-d',strtotime('-1 day'));
        }
        if(!$locationList){
            echo "error data not found!";
            return false;
        }

        $holiday_data = $this->SitefunctionIot->get_data_by_id("tbl_shift_holidays","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","holiday_date"=>$fromdate),"","","","row");
        if(!empty($holiday_data) && $holiday_data != false){
            echo $holiday_data->holiday_remark.' Holiday date '.$holiday_data->holiday_date.'.';
            return false;exit();
        }
        $planned_typet = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"production_planning_type as planned_type",array(),"","","","row");
        $planned_type = !empty($planned_typet) ? $planned_typet->planned_type : 'time'; 

        $shift_data = $this->SitefunctionIot->get_shift_data($company_id,$fromdate,CURRENT_DATETIME);
        if(empty($shift_data)) {
            echo "error shift data not found!";
            return false;
        }

        $shift_id = $shift_data->shift_id ?? 0;
        $shift_name = $shift_data->shift_name ?? "";
        $hour_start_time = $shift_data->hour_start_time ?? "";
        $hour_end_time = $shift_data->hour_end_time ?? "";
        $formdate = $shift_data->starttime ?? "";
        $todate = $shift_data->endtime ?? "";
        // $npa_start_time = $shift_data->npa_start_time ?? "";
        // $npa_end_time = $shift_data->npa_end_time ?? "";
        $minutes_diff = $shift_data->available_minutes ?? 0;
        $npa_diff = $shift_data->npa_time ?? 0;
        foreach ($locationList as $lkey => $lrow) {
            $location_id = $lrow->location_id;
            $location_name = $lrow->location_name ?? '';
            $active_cavities = 1;
            $mould_name = '';
            $arr_arg = array("resource_id"=>$location_id,"fromdate"=>$formdate,"todate"=>$todate,"planned_type"=>$planned_type,"planned_date"=>$fromdate);
            $plannedProd_data = $this->ThingsConnectModel->getplanned_list($arr_arg);

            // echo "<pre>";print_r($plannedProd_data);exit;

            if(!empty($plannedProd_data)) {
                foreach ($plannedProd_data as $pkey => $prow) { 
                    $isPlanExtend = false;
                    $starttimeWorking = "";
                    $endtimeWorking = "";
                    if(strtotime($formdate) > strtotime($prow->startdate)){
                        $starttimeWorking = $formdate; 
                    }else{
                        $starttimeWorking = $prow->startdate; 
                    }
                    if(strtotime($todate) < strtotime($prow->enddate)){
                        $endtimeWorking = $todate; 
                    }else{
                        $endtimeWorking = $prow->enddate; 
                    }

                    $extstarttimeWorking = "";
                    $extendtimeWorking = "";

                    if($prow->extend_status == 1 && !empty($prow->extend_date_start) && !empty($prow->extend_date_end)){
                        
                        if(strtotime($formdate) > strtotime($prow->extend_date_start)){
                            $extstarttimeWorking = $formdate; 
                        }else{
                            $extstarttimeWorking = $prow->extend_date_start; 
                        }
                        if(strtotime($todate) < strtotime($prow->extend_date_end)){
                            $extendtimeWorking = $todate; 
                        }else{
                            $extendtimeWorking = $prow->extend_date_end; 
                        }
                        
                    }
                    if(strtotime($starttimeWorking) == strtotime($extstarttimeWorking) && strtotime($endtimeWorking) == strtotime($extendtimeWorking)){
                        $isPlanExtend = true;
                    }

                    if($prow->extend_status == 1 && strtotime($starttimeWorking) < strtotime($extstarttimeWorking) && strtotime($todate) > strtotime($extstarttimeWorking)){
                        $endtimeWorking = $extstarttimeWorking;
                    }
                    if($prow->cron_status == 0){
                        $this->Sitefunction->updateData("tbl_production_planning","id",$prow->id,array("cron_status"=>1));
                    }
                    $model_id = !empty($prow->mould_id) ? $prow->mould_id : 0;
                    $model_data = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$model_id,"*",array(),"","","","row");
                    $mould_name = !empty($model_data) ? $model_data->mould_name : '';
                    $active_cavities = !empty($model_data) && $model_data->active_cavities > 0 ? $model_data->active_cavities : 1;
                    $ideal_cycle_time = !empty($model_data) && $model_data->ideal_cycle_time > 0 ? $model_data->ideal_cycle_time / 60000 : 1;


                    $to_time = strtotime($endtimeWorking);
                    $from_time = strtotime($starttimeWorking);
                    $working_data_min = round(abs($to_time - $from_time) / 60);
                    $working_per_npa = 0;
                    $total_npa_minutes_wise = 0;
                    if($npa_diff > 0){
                        $fromtime1 = strtotime($formdate);
                        $totime1 = strtotime($todate);
                        $hourlyminutes = round(abs($totime1 - $fromtime1) / 60);
                        $working_per_npa = round($npa_diff / $hourlyminutes, 2);
                        $total_npa_minutes_wise = round($working_per_npa * $working_data_min ,2); 
                    }
                    $working_minutes = round($working_data_min - $total_npa_minutes_wise);
                    $hourl_production = round(($working_minutes / $ideal_cycle_time) * $active_cavities,2);
                    if($hourl_production > 0 && $working_minutes > 0){
                        $plan_production_minutes = round($hourl_production / $working_minutes,2);
                    }else{
                        $plan_production_minutes = 0;
                    }
                    $last_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$starttimeWorking,"endtime_working"=>$endtimeWorking))[0] ?? "";

                    // echo $this->db->last_query();
                    // echo "<pre>";print_r($last_record);exit;
                    // echo $isPlanExtend;exit;
                    if(!$isPlanExtend && empty($last_record) && $last_record == "" && !empty($hourl_production) && $hourl_production > 0) {
                        // echo $hourl_production;exit;
                        $data_insert = array(
                            "planned_id" => $prow->id,
                            "shift_id" => $shift_id,
                            "shift_name" => $shift_name,
                            "resource_id" => $location_id,
                            "resource_name" => $location_name,
                            "model_id" => $model_id,
                            "mould_name" => $mould_name,
                            "sap_code" => $model_data->sap_code ?? '',
                            "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                            "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                            "active_cavities" => $model_data->active_cavities ?? 0,
                            "cavity_weight" => $model_data->cavity_weight ?? 0,
                            "energy_multipler" => $model_data->energy_multipler ?? 0,
                            "ict_frequency" => $model_data->ict_frequency ?? 0,
                            "model_image" => $model_data->model_image ?? '',
                            "report_date" => $fromdate,
                            "shift_hour_start" => $hour_start_time,
                            "shift_hour_end" => $hour_end_time,
                            "starttime_working" => $starttimeWorking,
                            "endtime_working" => $endtimeWorking,
                            "total_plan_production" => $hourl_production,
                            "plan_production_minutes" => $plan_production_minutes,
                            "available_minutes" => $working_minutes,
                            "total_hourly_npa" => !empty($total_npa_minutes_wise) ? $total_npa_minutes_wise : 0,
                            "created_at" => CURRENT_DATETIME,
                            "updated_at" => CURRENT_DATETIME,
                        );

                        // echo "<br>plan data : ";
                        // echo "<pre>";print_r($data_insert);
                        $this->Sitefunction->insertData("tbl_production_planning_data",$data_insert);
                    }
                    if($prow->extend_status == 1 && !empty($extstarttimeWorking) && !empty($extendtimeWorking)){

                        $extend_last_record = $this->SitefunctionIot->get_data_by_id("tbl_production_planning_data","resource_id",$location_id,"*",array("report_date"=>$fromdate,"model_id"=>$model_id,"starttime_working"=>$extstarttimeWorking,"endtime_working"=>$extendtimeWorking,"extend_status"=>1))[0] ?? "";
                        // echo "<pre>";print_r($shift_data);exit;

                        if(empty($extend_last_record) && strtotime($starttimeWorking) < strtotime($extstarttimeWorking) && strtotime($endtimeWorking) < strtotime($extendtimeWorking)){

                            $to_time1 = strtotime($extendtimeWorking);
                            $from_time1 = strtotime($extstarttimeWorking);
                            $working_data_min1 = round(abs($to_time1 - $from_time1) / 60);
                            $total_npa_minutes_wise1 = 0;
                            if($npa_diff > 0){ 
                                $total_npa_minutes_wise1 = round($working_per_npa * $working_data_min1 ,2);
                            }
                            $working_minutes_ext = round($working_data_min1 - $total_npa_minutes_wise1);
                            $ext_data_insert = array(
                                "planned_id" => $prow->id,
                                "shift_id" => $shift_id,
                                "shift_name" => $shift_name,
                                "resource_id" => $location_id,
                                "resource_name" => $location_name,
                                "model_id" => $model_id,
                                "mould_name" => $mould_name,
                                "sap_code" => $model_data->sap_code ?? '',
                                "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                "active_cavities" => $model_data->active_cavities ?? 0,
                                "cavity_weight" => $model_data->cavity_weight ?? 0,
                                "energy_multipler" => $model_data->energy_multipler ?? 0,
                                "ict_frequency" => $model_data->ict_frequency ?? 0,
                                "model_image" => $model_data->model_image ?? '',
                                "report_date" => $fromdate,
                                "shift_hour_start" => $hour_start_time,
                                "shift_hour_end" => $hour_end_time,
                                "starttime_working" => $extstarttimeWorking,
                                "endtime_working" => $extendtimeWorking,
                                "total_plan_production" => 0,
                                "plan_production_minutes" => 0,
                                "available_minutes" => $working_minutes_ext,
                                "total_hourly_npa" => !empty($total_npa_minutes_wise1) ? $total_npa_minutes_wise1 : 0,
                                "extend_status" => 1,
                                "created_at" => CURRENT_DATETIME,
                                "updated_at" => CURRENT_DATETIME,
                            );

                            // echo "<br>Extend data : ";
                            // echo "<pre>";print_r($ext_data_insert);exit;
                            $this->Sitefunction->insertData("tbl_production_planning_data",$ext_data_insert);
                        }else{
                            if($isPlanExtend == true && empty($extend_last_record)){
                                $to_time1 = strtotime($extendtimeWorking);
                                $from_time1 = strtotime($extstarttimeWorking);
                                $working_data_min1 = round(abs($to_time1 - $from_time1) / 60);
                                $total_npa_minutes_wise1 = 0;
                                if($npa_diff > 0){ 
                                    $total_npa_minutes_wise1 = round($working_per_npa * $working_data_min1 ,2);
                                }
                                $working_minutes_ext = round($working_data_min1 - $total_npa_minutes_wise1);
                                $ext_data_insert = array(
                                    "planned_id" => $prow->id,
                                    "shift_id" => $shift_id,
                                    "shift_name" => $shift_name,
                                    "resource_id" => $location_id,
                                    "resource_name" => $location_name,
                                    "model_id" => $model_id,
                                    "mould_name" => $mould_name,
                                    "sap_code" => $model_data->sap_code ?? '',
                                    "ideal_cycle_time" => $model_data->ideal_cycle_time ?? 0,
                                    "no_of_cavities" => $model_data->no_of_cavities ?? 0,
                                    "active_cavities" => $model_data->active_cavities ?? 0,
                                    "cavity_weight" => $model_data->cavity_weight ?? 0,
                                    "energy_multipler" => $model_data->energy_multipler ?? 0,
                                    "ict_frequency" => $model_data->ict_frequency ?? 0,
                                    "model_image" => $model_data->model_image ?? '',
                                    "report_date" => $fromdate,
                                    "shift_hour_start" => $hour_start_time,
                                    "shift_hour_end" => $hour_end_time,
                                    "starttime_working" => $extstarttimeWorking,
                                    "endtime_working" => $extendtimeWorking,
                                    "total_plan_production" => 0,
                                    "plan_production_minutes" => 0,
                                    "available_minutes" => $working_minutes_ext,
                                    "total_hourly_npa" => !empty($total_npa_minutes_wise1) ? $total_npa_minutes_wise1 : 0,
                                    "extend_status" => 1,
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => CURRENT_DATETIME,
                                );

                                // echo "<br>Extend data : ";
                                // echo "<pre>";print_r($ext_data_insert);exit;
                                $this->Sitefunction->insertData("tbl_production_planning_data",$ext_data_insert);
                            }
                        }
                    }
                }
            }
        }
        echo "success";
    }
    // end 


    // @Nilesh@30042024#send push notification and mail to alaram alert and udpate last alaram trigger minutes different 
    public function cronJobOnChnagePlcData()
    {
        $todate = date('Y-m-d'); //defulat current date
        $company_id = $this->input->get('company_id'); // requried parameter 
        if(!$company_id) {
            echo "Company Id required!";
            return false;
        }
        // check company shift wise date
        $shiftStart = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $shiftstarttime = !empty($shiftStart->start_time) ? $todate.' '.$shiftStart->start_time : '';
        $checkToday = strtotime(CURRENT_DATETIME);
        if(strtotime($shiftstarttime) <= $checkToday){
            $fromdate = date('Y-m-d',strtotime($todate));
        }else{
            $fromdate = date('Y-m-d',strtotime('-1 day',strtotime($todate)));
        }

        // get current shift hour and date
        $shift_list = $this->SitefunctionIot->get_shift_data($company_id,$fromdate,CURRENT_DATETIME);

        if(empty($shift_list)){
            echo "Company Shift data not found!";
            return false;   
        }
        // check current datetime in shift npa time cron execution stop 
        if($shift_list->npa_start_time != '0000-00-00 00:00:00' && $shift_list->npa_end_time != '0000-00-00 00:00:00'){
            if(strtotime(CURRENT_DATETIME) >= strtotime($shift_list->npa_start_time) && strtotime(CURRENT_DATETIME) <= strtotime($shift_list->npa_end_time)){
                echo "Company shift NPA time active!";
                echo "NPA Starttime : ".$shift_list->npa_start_time.", NPA Endtime : ".$shift_list->npa_end_time;
                return false;
            }
        }

        $company_status = $this->SitefunctionIot->get_data_by_id("companies","company_id",$company_id,"email_notification",array(),"","","","row")->email_notification ?? 0;
        // check Company Email Notification Enable/Disabled
        if($company_status == 0){
            // echo "Company Email Notification Disabled!<br>";
            // return false;
        }
        // get Company Wise Shift Data
        $shiftdays = $this->SitefunctionIot->get_id_wise_shift($company_id,"asc");
        $working_days = !empty($shiftdays->working_days) ? explode(",", $shiftdays->working_days) : array();
        $seleday = date('l', strtotime($fromdate));
        // check Working Days 
        if(in_array($seleday,$working_days)){
            // get IOT alaram list company wise 
            $array_arg = array('company_id'=>$company_id,"compatibility_status"=>1,"batch_compatible"=>1); 
            // ,"alarm_id"=>20
            $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
            if($viewData) {
                foreach ($viewData as $key => $value) {
                    // check alaram type allowed only boolean and on change 
                    if($value->alarm_type != 'boolean' || $value->trigger_condition != 'On change') {
                        continue;
                    }

                    // check resource plan exists 
                    $plant_check = $this->db->query("SELECT * FROM tbl_production_planning_data WHERE resource_id = ".$value->resource_id." AND '".CURRENT_DATETIME."' BETWEEN starttime_working AND endtime_working")->row() ?? "";
                    if(empty($plant_check) || $plant_check == ""){
                        continue;
                    }
                    
                    $time_duration = $value->delay_minutes > 0 ? $value->delay_minutes + 1 : 2; //interval time duration
                    $analog_id = $value->analog_id ?? 0;
                    $end_at = $value->end_at ?? '';
                    $fromValue = $value->from_value ?? '';
                    $toValue = $value->to_value ?? '';

                    // get last row data from the table 
                    $tag_id = 'tag'.$value->tag_id;
                    $raw_arg = array('resource_id'=>$value->resource_id, 'limit'=>$time_duration, 'start'=>0);
                    $raw_data = $this->ComputerVisionModel->resourceRawTableData($raw_arg);

                    $lastRow = $raw_data[$time_duration - 1] ?? array(); // first row to get from value  

                    // echo "<pre>";print_r($raw_data[0]);exit;
                    
                    $lastActiveTime = $lastRow->created_at;
                    $lastRawData = $raw_data[0]->$tag_id;
                    $row_id = $raw_data[0]->id ?? 0;
                    $currentDateTime =  date("Y-m-d H:i:s");
                    $condition = false;
                   
                    // check already alarm triggerd
                    $checkAlreadySend = $this->SitefunctionIot->get_data_by_id("ank_trigger_push_notification","alarm_id",$value->alarm_id,"*",array("analog_id"=>$analog_id,"row_id"=>$row_id));
                    // echo "from value = ".$fromValue." lastvalue = ".$lastRow->$tag_id;exit;
                    if($fromValue == $lastRow->$tag_id && empty($checkAlreadySend)){
                        // check last rows values condition match in alaram trigger condition
                        for ($i=0; $i < ($time_duration  - 1); $i++) { 
                            if($toValue != $raw_data[$i]->$tag_id){
                                $condition = false;
                                break;
                            }else{
                                $condition = true;
                            }
                        }
                        
                        // check alaram fromvalue and to value exists 
                        if($condition != false){
                            $plc_resorce_table = 'plc_floattable_'.$value->resource_id;
                            $onchangeChk = $this->db->query("SELECT * FROM (SELECT id,created_at, ".$tag_id." FROM $plc_resorce_table order by created_at desc limit ".$time_duration.") as x group by ".$tag_id." ");
                            if($onchangeChk->num_rows() > 1) {
                                $condition = true;
                            }else{
                                $condition = false;
                            }
                        }
                    }else{
                        if($analog_id){
                            sort($raw_data); // short array to asc
                            $last_end_at = NULL; // defualt last value change null
                            for ($i=1; $i < ($time_duration); $i++) { 
                                if($toValue != $raw_data[$i]->$tag_id){
                                    $last_end_at = $raw_data[$i]->created_at;
                                    break;
                                }
                            }
                            // check trigger value chagne then udpate end_at and time difference column
                            if($last_end_at != NULL){
                                // get last trigger data 
                                $checkTime = $this->db->query("SELECT T.id,T.alarm_id,T.created_at FROM ank_trigger_push_notification T WHERE T.alarm_id = ".$value->alarm_id." AND T.analog_id = ".$analog_id." AND T.end_at = '0000-00-00 00:00:00'  ORDER BY T.id DESC LIMIT 1")->row();
                                if(!empty($checkTime)){ 
                                    $to_time = strtotime($checkTime->created_at);
                                    $from_time = strtotime($last_end_at);
                                    $diff_time = round(abs($to_time - $from_time) / 60); // get minutes diff
                                    $updateArray = array("end_at"=> $last_end_at,"time_difference"=>$diff_time);
                                    $this->SitefunctionIot->updateData("ank_trigger_push_notification","id",$checkTime->id,$updateArray); //update minutes diff
                                }
                            }
                        }
                    }
                    //If any condition get satisfied
                    if($condition) {
                        $tag_list = $value->tag_ids ? explode(",",$value->tag_ids) : array();
                        $temp_data = "";
                        if(!empty($tag_list)){
                            foreach ($tag_list as $tg_key => $tg_value) {
                                $id_t = 'tag'.$tg_value;
                                $tag_data = $this->SitefunctionIot->get_data_by_id("ank_tags","tag_id",$tg_value,"tag_id,tag_type",array("deleted_at"=>"0000-00-00 00:00:00"),"","","","row");
                                $temp_data .= ', '.$tag_data->tag_type.' : '.$raw_data[0]->$id_t;
                            }
                        }
                        if($value->alarm_users) {
                            $UserID=array();
                            $userArr = explode(',', $value->alarm_users);
                            foreach ($userArr as $uKey => $uValue) {
                                $userData = $this->SitefunctionIot->get_data_by_id("users","user_id",$uValue,"*",array("deleted_at"=>"0000-00-00 00:00:00","is_email_notification"=>"1"))[0] ?? "";
                                if(!empty($userData) && $userData->is_email_notification == '1'){
                                    $email = ($userData) ? $userData->email : '';
                                    // $email = 'nilesh.pandit@designx.in';
                                    $created_at = $raw_data[0]->created_at;
                                    
                                    $subject = $value->alarm_name.' On '.$value->location_name;
                                    $tag_value = $lastRawData;
                                    $notificationMessage  = $value->message.' On '. $value->location_name.', '.$tag_value.' '.$temp_data.' at '.$created_at;
                                    $message = "Dear Sir/Ma'am, <br><br> Pls find the Parameter Details Below, <br><br>
                                    Alarm Name : ".$value->alarm_name." <br>
                                    Current Value : ".$tag_value." <br>
                                    Message : ".$notificationMessage." <br>
                                    <br>
                                    Thanks ! <br>";
                                    $pushData = $this->db->query("SELECT COUNT(alarm_id) AS cnt FROM ank_trigger_push_notification WHERE alarm_id = ".$value->alarm_id." ")->row();
                                    $pushCount = $pushData->cnt; //exit;
                                    // echo $pushCount;exit;
                                    // check push trigger count if first time then send mail 
                                    if($pushCount == 0) {
                                        // Send Email to Alarm users
                                        // $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                        $res = 1;
                                        if($res)
                                        {
                                            $alarm_id = $value->alarm_id;
                                            $module_id = $value->module_id;
                                            $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                            // add email send log
                                            $this->EmailModel->storeEmailLog($arg_lg);
                                            // notification data
                                            $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                            // Send User Notification Manully 
                                            $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                            $UserID[] = $uValue;
                                            
                                        }
                                    } else {
                                        // check interval minutes if active 
                                        $interval_minutes = $value->interval_time_min ?? 0;
                                        if($interval_minutes > 0) {
                                            $checkTime = $this->db->query("SELECT alarm_id, TIMESTAMPDIFF(MINUTE,T.created_at,'".$currentDateTime."') AS minuts from ank_trigger_push_notification T WHERE alarm_id = ".$value->alarm_id." ORDER BY id DESC LIMIT 1")->row();
                                            $diff_time = ($checkTime->minuts > 0 ? $checkTime->minuts : 0);
                                            // check interval minutes condition 
                                            if($diff_time > $interval_minutes) {
                                                // send mail
                                                // $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                                $res = 1;
                                                if($res)
                                                {
                                                    $alarm_id = $value->alarm_id;
                                                    $module_id = $value->module_id;

                                                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                                    $this->EmailModel->storeEmailLog($arg_lg);
                                                    // notification data
                                                    $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                                    // send push Notification
                                                    $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                                    $UserID[] = $uValue;
                                                }
                                            }    
                                        } else {
                                            // comment 21/09/2022 
                                            // $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null); 
                                            $res = 1;
                                            if($res)
                                            {
                                                $alarm_id = $value->alarm_id;
                                                $module_id = $value->module_id;
                                                $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$email,"type"=>"iot_alarm","success_flag"=>1);
                                                // notification data
                                                $this->EmailModel->storeEmailLog($arg_lg);
                                                $whereArray = array('user_id'=>$uValue,'message'=>$notificationMessage,'subject'=>$subject,"module_id"=>$module_id,"alarm_id"=>$alarm_id);
                                                // send push Notification
                                                $this->NotificationModel->sendNotificationinfoModelPopup($whereArray);
                                                $UserID[] = $uValue;
                                            }
                                        }
                                    }
                                }
                            }
                            // check mail send users list 
                            if(count($UserID) > 0)
                            {
                                $user_imp = implode(',', $UserID);
                                $insertData = array("user_id"=>$user_imp,"title"=>$subject,"description"=>$notificationMessage,"alarm_id"=>$value->alarm_id,"module_id"=>$value->module_id,"tag_value"=>$lastRawData,"notification_type"=>"auto","row_id"=>$row_id,"analog_id"=>$analog_id);
                                $insertData['created_at'] = !empty($lastActiveTime) ? $lastActiveTime : CURRENT_DATETIME;
                                // insert push notification and mail into trigger notification list 
                                $data_insert_id = $this->Sitefunction->insertData("ank_trigger_push_notification",$insertData);
                            }
                        }
                        echo 'CronJob created Successfully.<br>';
                    }else{
                        echo "Alarm trigger condition mismatch.<br>";
                    }
                } //End foreach block
            }else{
                echo "Alarm trigger list not found!<br>";
            }
        }else{
            echo "Today as non working day.<br>";
        }
        echo "success<br>";
    }
    // end

    // @Nilesh@24052024##send machine offline alert 
    public function sendOfflineMachineReport(){
        $company_id = $this->input->get('company_id');  //company id requierd
        if(!$company_id) {
            echo "Company Id required!";
            return false;
        }

        // offline alert list 
        $alert_list = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","alert_type"=>"machine_offline","module_id"=>1358));
        if(empty($alert_list)){
            echo "Machine offline alert Not found.";
            return false;
        }

        // echo "<pre>";print_r($alert_list);exit;
        $subject = "Machine offline Alert";
        foreach ($alert_list as $kkey => $value) {
            $resources_ids = $value->resource_ids ?? "";
            $locationIds = "";
            if($resources_ids != ""){
                $arrayFilter = array_filter(explode(",",$resources_ids));
                $locationIds = implode(",", $arrayFilter);
                // print_r($locationIds);exit();
            }
            if($locationIds == ""){
                continue;
            }
            $user_ids = $value->user_ids ?? "";
            
            $time_duration = !empty($value->time_duration) && $value->time_duration > 0 ? $value->time_duration : 30;
            $module_id = $value->module_id ?? "";
            $locationList = $this->db->query("SELECT location_id,location_name,company_id,asset_current_location FROM locations WHERE location_id IN(".$locationIds.") AND compatibility_status = '1' AND company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ")->result() ?? "";
            if(!$locationList){
                continue;
            }
            
            $users_list = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) AS username,email
            FROM users WHERE is_email_notification = 1 AND user_id IN(".$user_ids.") AND deleted_at = '0000-00-00 00:00:00' ")->result() ?? "";
            if(empty($users_list)){
                continue;
            }
            $newLocationList = array();
            foreach ($locationList as $key => $lrow) {
                // $machine_tag = $this->SitefunctionIot->get_data_by_id("ank_tags","resource_id",$lrow->location_id,"CONCAT('tag',tag_id) AS tag_id",array("virtual_production_status"=>"1","deleted_at"=>"0000-00-00 00:00:00","parameter_name"=>"boolean"),"","","","row")->tag_id ?? "";
                // if($machine_tag == ""){
                //     continue;
                // }
                
                $machine_status = $this->IOTModel->checkLastIntervaldata($lrow->location_id);
                if(!$machine_status){
                    continue;
                }
               
                $check_plan_exists = $this->db->query("SELECT * FROM tbl_production_planning_data WHERE resource_id = ".$lrow->location_id." AND '".CURRENT_DATETIME."' BETWEEN starttime_working AND endtime_working")->row() ?? "";

                if(empty($check_plan_exists) || $check_plan_exists == ""){
                    // echo "<pre>";print_r($check_plan_exists);
                    continue;
                }

                $last_notification_status = $this->IOTModel->lastNotiInterval($value->id,$lrow->location_id,$time_duration);
                if(!$last_notification_status){
                    continue;
                }
                $last_seen = $this->IOTModel->checkLastSeenData($lrow->location_id);
                if(!$last_seen){
                    continue;
                }
                $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$lrow->company_id);
                $lrow->company_name = (!empty($company_data) ? $company_data->company_name : '');
                $lrow->last_seen_created_at = $last_seen->created_at ?? "";

                // alert log ganarate...
                $logData = array(
                    "alert_id" => $value->id,
                    "company_id" => $lrow->company_id,
                    "module_id" => $module_id,
                    "location_id" => $lrow->location_id,
                    "notification_title" => $lrow->location_name ?? "",
                    "multiple_users_ids" => $user_ids,
                    "notification_type" => "offline_machine_alert_module_wise",
                    "notification_status" => 1,
                    "created_at" => CURRENT_DATETIME
                );

                $this->SitefunctionIot->insertData("tbl_iot_trigger_notification",$logData);
                // echo "<pre>";print_r($logData);exit;
                $newLocationList[] = $lrow;
            }
           
            if(empty($newLocationList) && count($newLocationList) <= 0){
                echo "Machine offline Not found.<br />";
                continue;
            }

            if(!empty($newLocationList)) {
                $data['time_duration'] = $time_duration;
                $data['module_name'] = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_name",array())[0]->module_name ?? "";
                $data['locationList'] = $newLocationList; 
                $html_data =  $this->load->view("cronJob/offline_machine_alert", $data,true);
               
                $cc_mail = "jaideep.yalavarthi@designx.in";
                foreach ($users_list as $ekey => $erow) {

                    $arg = (object)array(
                        "email" => trim($erow->email),
                        "subject" => $subject,
                        "message" => $html_data,
                        "cc" => $cc_mail,
                        // "is_debug" => true
                    );

                    $res = $this->EmailModel->sendMailNew($arg); //@Nilesh@200525## added new send mail function 
                    // $res = $this->EmailModel->sendEmail($erow->email, null, $subject, $html_data,$cc_mail); //
                    // $res = $this->EmailModel->newSendEmail($erow->email, $subject, $html_data,$cc_mail);
                    if($res){
                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$erow->email,"type"=>"machine_offline_designx","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                        echo "Email send successfully to ".$erow->email."<br>";
                    }else{
                        $error_json = $this->email->print_debugger();

                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$erow->email,"type"=>"machine_offline_designx","success_flag"=>0,"parameter_json" => $error_json);
                        $this->EmailModel->storeEmailLog($arg_lg);

                        echo "Error sending mail to ".$erow->email."<br>";
                    }
                }
            }else{
                 echo "Machine offline Not found.<br/>";
            }
        }
        echo "success";
        exit();
    }

    // @Nilesh@24062024##breakdown micro service for amber jhajjar for 3 mintues 
    public function amberMicroService(){
        $todate = date('Y-m-d');
        $company_id = $this->input->get('company_id'); // company id required parameter 
        $module_id = $this->input->get("module_id");
        // check company id reqired
        if(!$module_id) {
            echo "Module Id required!";
            return false;
        }

        $company_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"company_id")[0]->company_id ?? 0;
        // echo $company_id;exit;
        // check current shift NPA activated 
        $shift_list = $this->SitefunctionIot->get_shift_data($company_id,$todate,CURRENT_DATETIME);
        if(empty($shift_list)){
            echo "Company Shift data not found!";
            return false;   
        }
        // check npa time 
        if($shift_list->npa_start_time != '0000-00-00 00:00:00' && $shift_list->npa_end_time != '0000-00-00 00:00:00'){
            if(strtotime(CURRENT_DATETIME) >= strtotime($shift_list->npa_start_time) && strtotime(CURRENT_DATETIME) <= strtotime($shift_list->npa_end_time)){
                echo "Company shift NPA time active! <br />";
                echo "NPA Starttime : ".$shift_list->npa_start_time.", NPA Endtime : ".$shift_list->npa_end_time;
                return false;
            }
        }

        // get iot alaram list 
        $array_arg = array('company_id'=>$company_id,"module_id"=>$module_id,"compatibility_status"=>1,"batch_compatible"=>1); 
        $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
        // echo "<pre>"; print_r($viewData);exit;
        $subject = "No Action taken against breakdown"; // subject 
        foreach ($viewData as $key => $value) {
            // check alram allowed only type boolean and onchange
            if($value->alarm_type != 'boolean' || $value->trigger_condition != 'On change') {
                continue;
            }

            $analog_id = $value->analog_id ?? 0;
            // get alaram data 
            $alaram_data = $this->SitefunctionIot->get_data_by_id("alarms","alarm_id",$value->alarm_id,"alarm_id,resource_id,alarm_name,alarm_users,approver_users,closure_module_id,closure_form_id,created_at",array("deleted_at"=>"0000-00-00 00:00:00"))[0] ?? "";
            if($alaram_data == ""){
                continue;
            }
            $notification_users = $alaram_data->alarm_users ?? ""; //notificaiton send user list 
            $closure_form_id = $alaram_data->closure_form_id ?? 0; // closuer form id
            $last_audit_data = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_form_id",$closure_form_id)[0] ?? ""; // last audit data from 
            $last_audit_date = $last_audit_data->created_at ?? ""; // last audit created at 

            // last notificaiton data 
            $lastNoti = $this->SitefunctionIot->get_data_by_id("ank_trigger_push_notification","alarm_id",$value->alarm_id,"*",array("module_id"=>$value->module_id,"notification_type"=>"auto","analog_id"=>$analog_id),"id","DESC","","row");

            // check last notification or closer form audited or not 
            $Notification_status = false;
            if($notification_users != "" && $last_audit_date != "" && !empty($lastNoti) && !empty($lastNoti->created_at)){
                if(strtotime($last_audit_date) < strtotime($lastNoti->created_at)){
                    $Notification_status = true;
                }
            }else{
                if($last_audit_date == ""){
                    $Notification_status = true;
                }
            }
            if($Notification_status != true){
                continue;
            }
            // mail message
            $message = "Dear Sir/Ma'am, <br><br>No Action taken against breakdown
            ".$lastNoti->title."<br><br>
            Since ".$lastNoti->created_at."<br><br>
            Thanks ! <br>";

            $notif_sms = "Dear Sir/Ma'am, No Action taken against breakdown ".$lastNoti->title." Since ".$lastNoti->created_at." Thanks!";

            // get user list 
            $user_list = $this->db->query("SELECT user_id,email,device_android,device_iphone,is_email_notification,is_push_notification FROM users WHERE user_id IN(".$notification_users.") AND deleted_at = '0000-00-00 00:00:00'")->result() ?? "";

            // $user_list = array(
            //     (object) array("email"=>"nilesh.pandit@designx.in","is_push_notification"=>0,"is_email_notification"=>1),
            //     (object) array("email"=>"jaideep.yalavarthi@designx.in","is_push_notification"=>0,"is_email_notification"=>1),
            // );

            foreach ($user_list as $ukey => $uvalue) {
                // check push Notification user staus 
                if($uvalue->is_push_notification == 1){
                    if($uvalue->device_android != ''){
                        // send android device notification 
                        $this->NotificationModel->Android($uvalue->device_android,$notif_sms);
                    }
                    if($uvalue->device_iphone != ''){
                        // send Iphone device notification 
                        $this->NotificationModel->Iphone($uvalue->device_iphone,$notif_sms);
                    }
                }
                // check Email Notification status  
                if($uvalue->is_email_notification == 1){
                    $email = $uvalue->email ?? '';
                    $cc_mail = '';
                    // send mail to users 
                    $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message,$cc_mail); 
                    if($res){
                        echo "Email send successfully to ".$email.".<br>";
                    }else{
                        echo "Email send error to ".$email.".<br>";
                    }
                }
            }
        }
        echo "success.";
        exit;
    }
    // end
    // @Nilesh@20062024##breakdown micro service for 20 minutes 
    public function amberBreakdownMicroService(){
        $todate = date('Y-m-d');
        $company_id = $this->input->get('company_id'); // company id required parameter 
        $module_id = $this->input->get("module_id"); // Module id required parameter 
        // check company id reqired
        if(!$module_id) {
            echo "Module Id required!";
            return false;
        }

        $company_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"company_id")[0]->company_id ?? 0;
        // echo $company_id;exit;
        // check current shift NPA activated 
        $shift_list = $this->SitefunctionIot->get_shift_data($company_id,$todate,CURRENT_DATETIME);
        if(empty($shift_list)){
            echo "Company Shift data not found!";
            return false;   
        }
        // check npa time 
        if($shift_list->npa_start_time != '0000-00-00 00:00:00' && $shift_list->npa_end_time != '0000-00-00 00:00:00'){
            if(strtotime(CURRENT_DATETIME) >= strtotime($shift_list->npa_start_time) && strtotime(CURRENT_DATETIME) <= strtotime($shift_list->npa_end_time)){
                echo "Company shift NPA time active! <br />";
                echo "NPA Starttime : ".$shift_list->npa_start_time.", NPA Endtime : ".$shift_list->npa_end_time;
                return false;
            }
        }

        // get iot alaram list 
        $array_arg = array('company_id'=>$company_id,"module_id"=>$module_id,"compatibility_status"=>1,"batch_compatible"=>1); 
        $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
        // echo "<pre>"; print_r($viewData);exit;
        $subject = "No Action taken against breakdown"; // subject 
        foreach ($viewData as $key => $value) {
            // check alram allowed only type boolean and onchange
            if($value->alarm_type != 'boolean' || $value->trigger_condition != 'On change') {
                continue;
            }

            $analog_id = $value->analog_id ?? 0;
            // get alaram data 
            $alaram_data = $this->SitefunctionIot->get_data_by_id("alarms","alarm_id",$value->alarm_id,"alarm_id,resource_id,alarm_name,alarm_users,approver_users,closure_module_id,closure_form_id,created_at",array("deleted_at"=>"0000-00-00 00:00:00"))[0] ?? "";
            if($alaram_data == ""){
                continue;
            }
            $notification_users = $alaram_data->alarm_users ?? ""; //notificaiton send user list 
            $closure_form_id = $alaram_data->closure_form_id ?? 0; // closuer form id
            $last_audit_data = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_form_id",$closure_form_id)[0] ?? ""; // last audit data from 
            $last_audit_date = $last_audit_data->created_at ?? ""; // last audit created at 
            // last notificaiton data 
            $lastNoti = $this->SitefunctionIot->get_data_by_id("ank_trigger_push_notification","alarm_id",$value->alarm_id,"*",array("module_id"=>$value->module_id,"notification_type"=>"auto","analog_id"=>$analog_id),"id","DESC","","row");

            // print_r($lastNoti);exit;
            // echo $last_audit_date;exit;
            // check last notification or closer form audited or not 
            $Notification_status = false;
            if($notification_users != "" && $last_audit_date != "" && !empty($lastNoti) && !empty($lastNoti->created_at)){
                if(strtotime($last_audit_date) < strtotime($lastNoti->created_at)){
                    $Notification_status = true;
                }
            }else{
                if($last_audit_date == ""){
                    $Notification_status = true;
                }
            }
            if($Notification_status != true){
                continue;
            }
            // mail message
            $message = "Dear Sir/Ma'am, <br><br>No Action taken against breakdown
            ".$lastNoti->title."<br><br>
            Since ".$lastNoti->created_at."<br><br>
            Thanks ! <br>";

            // get user list 
            // $user_list = $this->db->query("SELECT user_id,email,device_android,device_iphone,is_email_notification,is_push_notification FROM users WHERE user_id IN(".$notification_users.") AND deleted_at = '0000-00-00 00:00:00'")->result() ?? "";

            $user_list = array(
                // (object) array("email"=>"nilesh.pandit@designx.in"),
                // (object) array("email"=>"vikassiwach@ambergroupindia.com"),
                // (object) array("email"=>"vinitchaudhary@ambergroupindia.com"),
                (object) array("email"=>"sagar.maurya@designx.in"),
            );

            foreach ($user_list as $ukey => $uvalue) {
                // check Email Notification status  
                $email = $uvalue->email ?? '';
                // send mail to users 
                $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message); 
                if($res){
                    echo "Email send successfully to ".$email.".<br>";
                }else{
                    echo "Email send error to ".$email.".<br>";
                }
            }
        }
        echo "success.";
        exit;
    }

    // Nilesh@28062024##Amber micro service for secondry form audit testing url. for 5 minutes 
    public function ambermicroserviceSecondryFormSumbissionTest(){
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if(!$fvf_main_form_id){
            echo "fvf Main Form id Not found!";
            return false;
        }
        $lastAudit = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_form_id",$fvf_main_form_id,"fvf_main_audit_id,user_id,proxy_date,created_at",array("deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_audit_id","DESC","1","row");
        
        $fvf_main_audit_id = $lastAudit->fvf_main_audit_id ?? "";
        // echo $fvf_main_audit_id;
        $checkAudit = $this->db->query("SELECT * FROM form_via_form_ifblock_status WHERE audit_id = ".$fvf_main_audit_id." AND is_auditable = 1 AND form_id NOT IN(SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE linked_mainaudit_id = ".$fvf_main_audit_id.")")->row() ?? array();

        $secondry_form_id = $checkAudit->form_id ?? 0;
        $secondry_form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$secondry_form_id);
        // echo "<pre>";print_r($secondry_form_data);exit;

        // $user_list = array("nilesh.pandit@designx.in","harman.singh@designx.in");
        $user_list = array();
        if($secondry_form_id > 0 && $secondry_form_id == 9461){
            $user_list[] = "sagar.maurya@designx.in";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9464){
            $user_list[] = "sagar.maurya@designx.in";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9465){
            $user_list[] = "sagar.maurya@designx.in";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9467){
            $user_list[] = "sagar.maurya@designx.in";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9469){
            $user_list[] = "sagar.maurya@designx.in";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9471){
            $user_list[] = "sagar.maurya@designx.in";
        }
        if(!empty($user_list)){
            // subject 
            $subject = "No Action taken against Breakdown";
            // mail message
            $message = "Dear Sir/Ma'am, <br><br>No Action taken against breakdown
            ".$secondry_form_data->fvf_main_form_name."<br><br>
            Since ".$lastAudit->created_at."<br><br>
            Thanks ! <br>";
            foreach ($user_list as $ukey => $email) {
                // send mail to users 
                $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message); 
                if($res){
                    echo "Email send successfully to ".$email.".<br>";
                }else{
                    echo "Email send error to ".$email.".<br>";
                }
            }
        }
        echo "success.";
        // echo "<pre>";print_r($checkAudit);exit;
        // echo $fvf_main_form_id;exit;
    }
    // end

    // Nilesh@28062024##Amber micro service for secondry form audit final url. for 5 minutes 
    public function ambermicroserviceSecondryFormSumbission(){
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        if(!$fvf_main_form_id){
            echo "fvf Main Form id Not found!";
            return false;
        }
        $lastAudit = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_form_id",$fvf_main_form_id,"fvf_main_audit_id,user_id,proxy_date,created_at",array("deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_audit_id","DESC","1","row");
        
        $fvf_main_audit_id = $lastAudit->fvf_main_audit_id ?? "";
        // echo $fvf_main_audit_id;
        $checkAudit = $this->db->query("SELECT * FROM form_via_form_ifblock_status WHERE audit_id = ".$fvf_main_audit_id." AND is_auditable = 1 AND form_id NOT IN(SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE linked_mainaudit_id = ".$fvf_main_audit_id.")")->row() ?? array();

        $secondry_form_id = $checkAudit->form_id ?? 0;
        $secondry_form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$secondry_form_id);
        // echo "<pre>";print_r($secondry_form_data);exit;

        $user_list = array();
        if($secondry_form_id > 0 && $secondry_form_id == 9391){
            $user_list[] = "toolroom_jh2@ambergroupindia.com";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9399){
            $user_list[] = "ashish.goyal@ambergroupindia.com";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9401){
            $user_list[] = "naresh.kumar@ambergroupindia.com";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9403){
            $user_list[] = "nitinoberoi@ambergroupindia.com";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9405){
            $user_list[] = "satyendrayadav@ambergroupindia.com";
        }else if($secondry_form_id > 0 && $secondry_form_id == 9407){
            $user_list[] = "mahesh@ambergroupindia.com";
        }
        if(!empty($user_list)){
            // subject 
            $subject = "No Action taken against Breakdown";
            // mail message
            $message = "Dear Sir/Ma'am, <br><br>No Action taken against breakdown
            ".$secondry_form_data->fvf_main_form_name."<br><br>
            Since ".$lastAudit->created_at."<br><br>
            Thanks ! <br>";
            foreach ($user_list as $ukey => $email) {
                // send mail to users 
                $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message); 
                if($res){
                    echo "Email send successfully to ".$email.".<br>";
                }else{
                    echo "Email send error to ".$email.".<br>";
                }
            }
        }
        echo "success.";
        // echo "<pre>";print_r($checkAudit);exit;
        // echo $fvf_main_form_id;exit;
    }
    // end

    // @Nilesh@15072024##send plan expiry offline alert 
    public function planExpiryAlert(){
        $company_id = $this->input->get('company_id');  //company id requierd
        if(!$company_id) {
            echo "Company Id required!";
            return false;
        }

        // offline alert list 
        $alert_list = $this->SitefunctionIot->get_data_by_id("tbl_machine_offline_alert_data","company_id",$company_id,"*",array("deleted_at"=>"0000-00-00 00:00:00","alert_type"=>"plan_expiry"));
        // echo $this->db->last_query();exit;
        if(empty($alert_list)){
            echo "Machine offline alert Not found.";
            return false;
        }
        // echo "<pre>";print_r($alert_list);exit;
        $subject = "Plan Expiry Alert";
        foreach ($alert_list as $kkey => $value) {
            $resources_ids = $value->resource_ids ?? "";
            $user_ids = $value->user_ids ?? "";
            $time_duration = !empty($value->time_duration) && $value->time_duration > 0 ? $value->time_duration : 30;
            $module_id = $value->module_id ?? "";
            $locationList = $this->db->query("SELECT location_id,location_name,company_id,asset_current_location FROM locations WHERE location_id IN(".$resources_ids.") AND compatibility_status = '1' AND company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' ")->result() ?? "";
            if(!$locationList){
                continue;
            }

            $users_list = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) AS username,email
            FROM users WHERE is_email_notification = 1 AND user_id IN(".$user_ids.") AND deleted_at = '0000-00-00 00:00:00' ")->result() ?? "";
            // echo $this->db->last_query();exit;
            // echo "<pre>";print_r($users_list);exit;
            if(empty($users_list)){
                continue;
            }
            $newLocationList = array();
            foreach ($locationList as $key => $lrow) {

                $current_plan = $this->SitefunctionIot->plan_expiry_minutes($lrow->location_id);
                if(empty($current_plan) || $current_plan == ""){
                    continue;
                }
                $minuteToExpiry = $current_plan->minute_difference ?? 0;
                if($time_duration <= $minuteToExpiry){
                    continue;
                }
                $plan_id = $current_plan->id ?? 0;

                $last_notification = $this->SitefunctionIot->get_data_by_id("tbl_iot_trigger_notification","notification_type","plan_expiry_alert","*",array("location_id"=>$lrow->location_id,"plan_id"=>$plan_id))[0] ?? "";

                if(!empty($last_notification) || $last_notification != ""){
                    continue;
                }

                $lrow->model_name = $this->SitefunctionIot->get_data_by_id("tbl_mould_planning","mould_id",$current_plan->mould_id,"mould_name")[0]->mould_name ?? "";
                $lrow->plan_date = $current_plan->plan_date ?? "";
                $lrow->plan_start = $current_plan->plan_start ?? "";
                $lrow->plan_end = $current_plan->plan_end ?? "";
                $lrow->total_plan_production = $current_plan->total_plan_production ?? "";
                
                $company_data = $this->Sitefunction->getIdWiseData("companies","company_id",$lrow->company_id);
                $lrow->company_name = (!empty($company_data) ? $company_data->company_name : '');
                $lrow->last_seen_created_at = $last_seen->created_at ?? "";
                // alert log ganarate...
                $logData = array(
                    "alert_id" => $value->id,
                    "company_id" => $lrow->company_id,
                    "module_id" => $module_id,
                    "location_id" => $lrow->location_id,
                    "plan_id" => $plan_id,
                    "notification_title" => $lrow->location_name ?? "",
                    "multiple_users_ids" => $user_ids,
                    "notification_type" => "plan_expiry_alert",
                    "notification_status" => 1,
                    "created_at" => CURRENT_DATETIME
                );

                $this->SitefunctionIot->insertData("tbl_iot_trigger_notification",$logData);
                $newLocationList[] = $lrow;
            }
            if(!empty($newLocationList)) {
                $data['time_duration'] = $time_duration;
                $data['module_name'] = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"module_name",array())[0]->module_name ?? "";
                $data['locationList'] = $newLocationList; 
                $html_data =  $this->load->view("cronJob/plan_expiry_alert_model", $data,true);
                $cc_mail = ""; //nilesh.pandit@designx.in
                foreach ($users_list as $ekey => $erow) {

                    $arg = (object)array(
                        "email" => trim($erow->email),
                        "subject" => $subject,
                        "message" => $html_data,
                        "cc" => $cc_mail,
                        // "is_debug" => true
                    );

                    $res = $this->EmailModel->sendMailNew($arg); //@Nilesh@200525## added new send mail function 

                    // $res = $this->EmailModel->sendEmail($erow->email, null, $subject, $html_data,$cc_mail);
                    if($res){
                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$erow->email,"type"=>"plan_expiry_alert","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                        echo "Email send successfully to ".$erow->email."<br>";
                    }else{
                        $error_json = $this->email->print_debugger();

                        $arg_lg = array("company_id"=>$company_id,"module_id"=>$module_id,"email_id"=>$erow->email,"type"=>"plan_expiry_alert","success_flag"=>0,"parameter_json" => $error_json);
                        $this->EmailModel->storeEmailLog($arg_lg);
                        echo "Error sending mail to ".$erow->email."<br>";
                    }
                }
            }else{
                 echo "Plan Expiry Not found.<br/>";
            }
        }
        echo "success";
        exit();
    }


    // @Nilesh@06092024##-Amber jhajjar plant2 form submission micro cron 
    public function formsubmissiontriggercheck(){
        $todate = date('Y-m-d');
        $company_id = $this->input->get('company_id'); // company id required parameter 
        $module_id = $this->input->get("module_id"); // Module id required parameter 
        // check company id reqired
        if(!$module_id) {
            echo "Module Id required!";
            return false;
        }

        $company_id = $this->SitefunctionIot->get_data_by_id("modules","module_id",$module_id,"company_id")[0]->company_id ?? 0;
        // echo $company_id;exit;
        // check current shift NPA activated 
        $shift_list = $this->SitefunctionIot->get_shift_data($company_id,$todate,CURRENT_DATETIME);
        if(empty($shift_list)){
            echo "Company Shift data not found!";
            return false;   
        }
        // check npa time 
        if($shift_list->npa_start_time != '0000-00-00 00:00:00' && $shift_list->npa_end_time != '0000-00-00 00:00:00'){
            if(strtotime(CURRENT_DATETIME) >= strtotime($shift_list->npa_start_time) && strtotime(CURRENT_DATETIME) <= strtotime($shift_list->npa_end_time)){
                echo "Company shift NPA time active! <br />";
                echo "NPA Starttime : ".$shift_list->npa_start_time.", NPA Endtime : ".$shift_list->npa_end_time;
                return false;
            }
        }

        // get iot alaram list 
        $array_arg = array('company_id'=>$company_id,"module_id"=>$module_id,"compatibility_status"=>1,"compatibility_status"=>1); 
        $viewData = $this->ComputerVisionModel->recordsFromViewPlcCronTable($array_arg);
        // echo "<pre>"; print_r($viewData);exit;
        $subject = "No Action taken against breakdown"; // subject 
        foreach ($viewData as $key => $value) {
            // check alram allowed only type boolean and onchange
            if($value->alarm_type != 'boolean' || $value->trigger_condition != 'On change') {
                continue;
            }

            $analog_id = $value->analog_id ?? 0;
            // get alaram data 
            $alaram_data = $this->SitefunctionIot->get_data_by_id("alarms","alarm_id",$value->alarm_id,"alarm_id,resource_id,alarm_name,alarm_users,approver_users,closure_module_id,closure_form_id,created_at",array("deleted_at"=>"0000-00-00 00:00:00"))[0] ?? "";
            if($alaram_data == ""){
                continue;
            }

            $lastNoti = $this->SitefunctionIot->get_data_by_id("ank_trigger_push_notification","alarm_id",$value->alarm_id,"*",array("module_id"=>$value->module_id,"notification_type"=>"auto","analog_id"=>$analog_id),"id","DESC","","row");
            if(!empty($lastNoti)){
                continue;
            }

            $notification_users = $alaram_data->alarm_users ?? ""; //notificaiton send user list 
            $closure_form_id = $alaram_data->closure_form_id ?? 0; // closuer form id
            $last_audit_data = $this->SitefunctionIot->get_data_by_id("form_via_form_main_audits","fvf_main_form_id",$closure_form_id)[0] ?? ""; // last audit data from 
            $last_audit_date = $last_audit_data->created_at ?? ""; // last audit created at 

            if(empty($last_audit_data) && $last_audit_date == ""){
                $last_notifi_date = $lastNoti->created_at ?? "";
                $current_datetime = CURRENT_DATETIME;

                $to_time = strtotime($current_datetime);
                $from_time = strtotime($last_notifi_date);
                $total_minute_diff = round(abs($to_time - $from_time) / 60);

                $message = "Dear Sir/Ma'am, <br><br>No Action taken against breakdown
                    ".$lastNoti->title."<br><br>
                    Since ".$lastNoti->created_at."<br><br>
                    Thanks ! <br>";

                if($total_minute_diff >= 5){
                    $user_list = array(
                        (object) array("email"=>"pressshop_jhr2@ambergroupindia.com"),
                        (object) array("email"=>"pressshopjhr2@ambergroupindia.com"),
                        (object) array("email"=>"abhishek@ambergroupindia.com"),
                    );
        
                    foreach ($user_list as $ukey => $uvalue) {
                        // check Email Notification status  
                        $email = $uvalue->email ?? '';
                        // send mail to users 
                        $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message); 
                        if($res){
                            echo "Email send successfully to ".$email.".<br>";
                        }else{
                            echo "Email send error to ".$email.".<br>";
                        }
                    }
                }
                if($total_minute_diff >= 20){
                    $user_list = array(
                        (object) array("email"=>"satyendrayadav@ambergroupindia.com"),
                    );
        
                    foreach ($user_list as $ukey => $uvalue) {
                        // check Email Notification status  
                        $email = $uvalue->email ?? '';
                        $res = $this->EmailModel->sendAutoEmailReport($email,null,$subject,$message); 
                        if($res){
                            echo "Email send successfully to ".$email.".<br>";
                        }else{
                            echo "Email send error to ".$email.".<br>";
                        }
                    }
                }
            }
        }
        echo "success.";
        exit;
    }

    // @Nilesh@10102024##-wip traceability assembly line 5 data transrer cron
    public function wipTraceabilityAssemblyLine(){

        // PSC Assembly Line 5 data-insert query
        $current_dateTimeChk = date('Y-m-d H:00:00',strtotime('-1 days'));

        $last_updated_datetime = $this->SitefunctionIot->get_data_by_id("wip_traceability_assembly_line_5","created_at != ",NULL,"shell_press_time",array(),"id","desc",1,"row")->shell_press_time ?? $current_dateTimeChk;
    
        $result5 = $this->db->query("SELECT 'PSC Assembly Line 5' AS line_name,a.mould_name AS model,a.wip_label AS wip,CASE WHEN customer.customer_label IS NULL THEN 'N/A' ELSE customer.customer_label END AS c_no,CASE WHEN CAST(a.created_at AS time) BETWEEN '08:30:01' AND '20:30:00' THEN 'A' ELSE 'B' END AS shift,CASE WHEN CAST(customer.updated_at AS date) IS NULL THEN 'N/A' ELSE CAST(customer.updated_at AS date) END AS production_date,CASE WHEN CAST(customer.updated_at AS time) IS NULL THEN 'N/A' ELSE CAST(customer.updated_at AS time) END AS production_time,a.updated_at AS shell_press_time,CASE WHEN hvir.tag7202 IS NULL THEN 'N/A' ELSE hvir.tag7202 END AS Hvir_result,CASE WHEN hvir.created_at IS NULL THEN 'N/A' ELSE hvir.created_at END AS hvir_datetime,CASE WHEN noise.tag7207 IS NULL THEN 'N/A' ELSE noise.tag7207 END AS noise_result,CASE WHEN noise.created_at IS NULL THEN 'N/A' ELSE noise.created_at END AS noise_datetime,CASE WHEN panel.tag7222 IS NULL THEN 'N/A' ELSE panel.tag7222 END AS panel_result,CASE WHEN panel.created_at IS NULL THEN 'N/A' ELSE panel.created_at END AS panel_datetime,CASE WHEN customer.customer_label IS NULL THEN 'N/A' ELSE 'Pass' END AS customer_result,CASE WHEN customer.updated_at IS NULL THEN 'N/A' ELSE customer.updated_at END AS customer_time,'".CURRENT_DATETIME."' AS created_at FROM wip_label_1 a LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag7202 AS tag7202,abc.tag7201 AS tag7201,row_number() OVER (PARTITION BY abc.tag7201 ORDER BY abc.created_at DESC) AS rnk FROM plc_floattable_16737 AS abc) hvir ON a.wip_label = hvir.tag7201 AND hvir.rnk = 1 LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag7207 AS tag7207,abc.tag7206 AS tag7206,row_number() OVER (PARTITION BY abc.tag7206 ORDER BY abc.created_at DESC) AS rnk FROM plc_floattable_16738 AS abc) noise ON a.wip_label = noise.tag7206 AND noise.rnk = 1 LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag7222 AS tag7222,abc.tag7221 AS tag7221,row_number() OVER (PARTITION BY abc.tag7221 ORDER BY abc.created_at DESC) AS rnk FROM plc_floattable_16739 AS abc) panel ON a.wip_label = panel.tag7221 AND panel.rnk = 1 LEFT JOIN customer_label_1 customer ON a.wip_label = customer.wip_label WHERE a.updated_at > '".$last_updated_datetime."'")->result() ?? array();

        if(!empty($result5) && count($result5) > 0){
            $this->db->insert_batch("wip_traceability_assembly_line_5",$result5);
            echo "PSC Assembly Line 5 data inserted successfully.<br />";
        }else{
            echo "PSC Assembly Line 5 data not found!<br />";
        }
        // end

        // PSC Assembly Line 2 data-insert query

        $last_updated_datetime2 = $this->SitefunctionIot->get_data_by_id("wip_traceability_assembly_line_2","created_at != ",NULL,"shell_press_time",array(),"id","desc",1,"row")->shell_press_time ?? $current_dateTimeChk;
    
        $result2 = $this->db->query("SELECT 'PSC Assembly Line 2' AS line_name,a.mould_name AS model,a.wip_label AS wip,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE customer.customer_label END AS c_no,CASE WHEN (CAST(a.created_at AS TIME) BETWEEN '08:30:01' AND '20:30:00') THEN 'A' ELSE 'B' END AS shift,CASE WHEN (CAST(customer.updated_at AS DATE) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS DATE) END AS production_date,CASE WHEN (CAST(customer.updated_at AS TIME) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS TIME) END AS production_time,a.updated_at AS shell_press_time,CASE WHEN (hvir.tag8111 IS NULL) THEN 'N/A' ELSE hvir.tag8111 END AS Hvir_result,CASE WHEN (hvir.created_at IS NULL) THEN 'N/A' ELSE hvir.created_at END AS hvir_datetime,CASE WHEN (noise.tag8115 IS NULL) THEN 'N/A' ELSE noise.tag8115 END AS noise_result,CASE WHEN (noise.created_at IS NULL) THEN 'N/A' ELSE noise.created_at END AS noise_datetime,CASE WHEN (panel.tag8122 IS NULL) THEN 'N/A' ELSE panel.tag8122 END AS panel_result,CASE WHEN (panel.created_at IS NULL) THEN 'N/A' ELSE panel.created_at END AS panel_datetime,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE 'Pass' END AS customer_result,CASE WHEN (customer.updated_at IS NULL) THEN 'N/A' ELSE customer.updated_at END AS customer_time,'".CURRENT_DATETIME."' AS created_at FROM wip_label_4 a LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8113 AS tag8113,abc.tag8112 AS tag8112,abc.tag8111 AS tag8111,abc.tag8110 AS tag8110,abc.rnk AS rnk FROM (SELECT plc_floattable_16790.id AS id,plc_floattable_16790.created_at AS created_at,plc_floattable_16790.tag8113 AS tag8113,plc_floattable_16790.tag8112 AS tag8112,plc_floattable_16790.tag8111 AS tag8111,plc_floattable_16790.tag8110 AS tag8110,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16790.tag8110 ORDER BY plc_floattable_16790.created_at DESC) AS rnk FROM plc_floattable_16790) abc WHERE (abc.rnk = 1)) hvir ON (a.wip_label = hvir.tag8110) LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8117 AS tag8117,abc.tag8116 AS tag8116,abc.tag8115 AS tag8115,abc.tag8114 AS tag8114,abc.rnk AS rnk FROM (SELECT plc_floattable_16791.id AS id,plc_floattable_16791.created_at AS created_at,plc_floattable_16791.tag8117 AS tag8117,plc_floattable_16791.tag8116 AS tag8116,plc_floattable_16791.tag8115 AS tag8115,plc_floattable_16791.tag8114 AS tag8114,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16791.tag8114 ORDER BY plc_floattable_16791.created_at DESC) AS rnk FROM plc_floattable_16791) abc WHERE (abc.rnk = 1)) noise ON (a.wip_label = noise.tag8114)LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8124 AS tag8124,abc.tag8123 AS tag8123,abc.tag8122 AS tag8122,abc.tag8121 AS tag8121,abc.rnk AS rnk FROM (SELECT plc_floattable_16792.id AS id,plc_floattable_16792.created_at AS created_at,plc_floattable_16792.tag8124 AS tag8124,plc_floattable_16792.tag8123 AS tag8123,plc_floattable_16792.tag8122 AS tag8122,plc_floattable_16792.tag8121 AS tag8121,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16792.tag8121 ORDER BY plc_floattable_16792.created_at DESC) AS rnk FROM plc_floattable_16792 ) abc WHERE (abc.rnk = 1)) panel ON (a.wip_label = panel.tag8121) LEFT JOIN customer_label_4 customer ON (a.wip_label = customer.wip_label) WHERE a.updated_at > '".$last_updated_datetime2."'")->result() ?? array();

        if(!empty($result2) && count($result2) > 0){
            $this->db->insert_batch("wip_traceability_assembly_line_2",$result2);
            echo "PSC Assembly Line 2 data inserted successfully.<br />";
        }else{
            echo "PSC Assembly Line 2 data not found!<br />";
        }
        // end

        // PSC Assembly Line 4 data-insert query

        $last_updated_datetime4 = $this->SitefunctionIot->get_data_by_id("wip_traceability_assembly_line_4","created_at != ",NULL,"shell_press_time",array(),"id","desc",1,"row")->shell_press_time ?? $current_dateTimeChk;
    
        $result4 = $this->db->query("SELECT 'PSC Assembly Line 4' AS line_name,a.mould_name AS model,a.wip_label AS wip,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE customer.customer_label END AS c_no,CASE WHEN (CAST(a.created_at AS TIME) BETWEEN '08:30:01' AND '20:30:00') THEN 'A' ELSE 'B' END AS Shift,CASE WHEN (CAST(customer.updated_at AS DATE) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS DATE) END AS production_date,CASE WHEN (CAST(customer.updated_at AS TIME) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS TIME) END AS production_time,a.updated_at AS shell_press_time,CASE WHEN (hvir.tag8023 IS NULL) THEN 'N/A' ELSE hvir.tag8023 END AS Hvir_result,CASE WHEN (hvir.created_at IS NULL) THEN 'N/A' ELSE hvir.created_at END AS hvir_datetime,CASE WHEN (noise.tag8027 IS NULL) THEN 'N/A' ELSE noise.tag8027 END AS noise_result,CASE WHEN (noise.created_at IS NULL) THEN 'N/A' ELSE noise.created_at END AS noise_datetime,CASE WHEN (panel.tag8031 IS NULL) THEN 'N/A' ELSE panel.tag8031 END AS panel_result,CASE WHEN (panel.created_at IS NULL) THEN 'N/A' ELSE panel.created_at END AS panel_datetime,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE 'Pass' END AS customer_result,CASE WHEN (customer.updated_at IS NULL) THEN 'N/A' ELSE customer.updated_at END AS customer_time,'".CURRENT_DATETIME."' AS created_at FROM wip_label_6 a LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8025 AS tag8025,abc.tag8024 AS tag8024,abc.tag8023 AS tag8023,abc.tag8022 AS tag8022,abc.tag8014 AS tag8014,abc.tag8013 AS tag8013,abc.tag8012 AS tag8012,abc.tag8011 AS tag8011,abc.rnk AS rnk FROM (SELECT plc_floattable_16800.id AS id,plc_floattable_16800.created_at AS created_at,plc_floattable_16800.tag8025 AS tag8025,plc_floattable_16800.tag8024 AS tag8024,plc_floattable_16800.tag8023 AS tag8023,plc_floattable_16800.tag8022 AS tag8022,plc_floattable_16800.tag8014 AS tag8014,plc_floattable_16800.tag8013 AS tag8013,plc_floattable_16800.tag8012 AS tag8012,plc_floattable_16800.tag8011 AS tag8011,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16800.tag8022 ORDER BY plc_floattable_16800.created_at DESC) AS rnk FROM plc_floattable_16800) abc WHERE (abc.rnk = 1)) hvir ON (a.wip_label = hvir.tag8022)LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8029 AS tag8029,abc.tag8028 AS tag8028,abc.tag8027 AS tag8027,abc.tag8026 AS tag8026,abc.tag8018 AS tag8018,abc.tag8017 AS tag8017,abc.tag8016 AS tag8016,abc.tag8015 AS tag8015,abc.rnk AS rnk FROM (SELECT plc_floattable_16801.id AS id,plc_floattable_16801.created_at AS created_at,plc_floattable_16801.tag8029 AS tag8029,plc_floattable_16801.tag8028 AS tag8028,plc_floattable_16801.tag8027 AS tag8027,plc_floattable_16801.tag8026 AS tag8026,plc_floattable_16801.tag8018 AS tag8018,plc_floattable_16801.tag8017 AS tag8017,plc_floattable_16801.tag8016 AS tag8016,plc_floattable_16801.tag8015 AS tag8015,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16801.tag8026 ORDER BY plc_floattable_16801.created_at DESC) AS rnk FROM plc_floattable_16801) abc WHERE (abc.rnk = 1)) noise ON (a.wip_label = noise.tag8026) LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8033 AS tag8033,abc.tag8032 AS tag8032,abc.tag8031 AS tag8031,abc.tag8030 AS tag8030,abc.rnk AS rnk FROM (SELECT plc_floattable_16802.id AS id,plc_floattable_16802.created_at AS created_at,plc_floattable_16802.tag8033 AS tag8033,plc_floattable_16802.tag8032 AS tag8032,plc_floattable_16802.tag8031 AS tag8031,plc_floattable_16802.tag8030 AS tag8030,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16802.tag8030 ORDER BY plc_floattable_16802.created_at DESC) AS rnk FROM plc_floattable_16802) abc WHERE (abc.rnk = 1)) panel ON (a.wip_label = panel.tag8030) LEFT JOIN customer_label_6 customer ON (a.wip_label = customer.wip_label) WHERE a.updated_at > '".$last_updated_datetime4."'")->result() ?? array();

        // echo $this->db->last_query();exit;

        if(!empty($result4) && count($result4) > 0){
            $this->db->insert_batch("wip_traceability_assembly_line_4",$result4);
            echo "PSC Assembly Line 4 data inserted successfully.<br />";
        }else{
            echo "PSC Assembly Line 4 data not found!<br />";
        }
        // end

        // PSC Assembly Line 7 data-insert query

        $last_updated_datetime7 = $this->SitefunctionIot->get_data_by_id("wip_traceability_assembly_line_7","created_at != ",NULL,"shell_press_time",array(),"id","desc",1,"row")->shell_press_time ?? $current_dateTimeChk;

        $result7 = $this->db->query("SELECT 'PSC Assembly Line 7' AS line_name,a.mould_name AS model,a.wip_label AS wip,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE customer.customer_label END AS c_no,CASE WHEN (CAST(a.created_at AS TIME) BETWEEN '08:30:01' AND '20:30:00') THEN 'A' ELSE 'B' END AS shift,a.updated_at AS shell_press_time,CASE WHEN (CAST(customer.updated_at AS DATE) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS DATE) END AS production_date,CASE WHEN (CAST(customer.updated_at AS TIME) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS TIME) END AS production_time,CASE WHEN (hvir.tag8178 IS NULL) THEN 'N/A' ELSE hvir.tag8178 END AS Hvir_result,CASE WHEN (hvir.created_at IS NULL) THEN 'N/A' ELSE hvir.created_at END AS hvir_datetime,CASE WHEN (noise.tag8182 IS NULL) THEN 'N/A' ELSE noise.tag8182 END AS noise_result,CASE WHEN (noise.created_at IS NULL) THEN 'N/A' ELSE noise.created_at END AS noise_datetime,CASE WHEN (panel.tag8190 IS NULL) THEN 'N/A' ELSE panel.tag8190 END AS panel_result,CASE WHEN (panel.created_at IS NULL) THEN 'N/A' ELSE panel.created_at END AS panel_datetime,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE 'Pass' END AS customer_result,CASE WHEN (customer.updated_at IS NULL) THEN 'N/A' ELSE customer.updated_at END AS customer_time,'".CURRENT_DATETIME."' AS created_at FROM wip_label_7 a LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8180 AS tag8180,abc.tag8179 AS tag8179,abc.tag8178 AS tag8178,abc.tag8177 AS tag8177,abc.rnk AS rnk FROM (SELECT plc_floattable_16815.id AS id,plc_floattable_16815.created_at AS created_at,plc_floattable_16815.tag8180 AS tag8180,plc_floattable_16815.tag8179 AS tag8179,plc_floattable_16815.tag8178 AS tag8178,plc_floattable_16815.tag8177 AS tag8177,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16815.tag8177 ORDER BY plc_floattable_16815.created_at DESC) AS rnk FROM plc_floattable_16815) abc WHERE (abc.rnk = 1)) hvir ON (a.wip_label = hvir.tag8177) LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8184 AS tag8184,abc.tag8183 AS tag8183,abc.tag8182 AS tag8182,abc.tag8181 AS tag8181,abc.rnk AS rnk FROM (SELECT plc_floattable_16816.id AS id,plc_floattable_16816.created_at AS created_at,plc_floattable_16816.tag8184 AS tag8184,plc_floattable_16816.tag8183 AS tag8183,plc_floattable_16816.tag8182 AS tag8182,plc_floattable_16816.tag8181 AS tag8181,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16816.tag8181 ORDER BY plc_floattable_16816.created_at DESC) AS rnk FROM plc_floattable_16816) abc WHERE (abc.rnk = 1)) noise ON (a.wip_label = noise.tag8181) LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8192 AS tag8192,abc.tag8191 AS tag8191,abc.tag8190 AS tag8190,abc.tag8189 AS tag8189,abc.rnk AS rnk FROM (SELECT plc_floattable_16817.id AS id,plc_floattable_16817.created_at AS created_at,plc_floattable_16817.tag8192 AS tag8192,plc_floattable_16817.tag8191 AS tag8191,plc_floattable_16817.tag8190 AS tag8190,plc_floattable_16817.tag8189 AS tag8189,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16817.tag8189 ORDER BY plc_floattable_16817.created_at DESC) AS rnk FROM plc_floattable_16817) abc WHERE (abc.rnk = 1)) panel ON (a.wip_label = panel.tag8189) LEFT JOIN customer_label_7 customer ON (a.wip_label = customer.wip_label) WHERE a.updated_at > '".$last_updated_datetime7."'")->result() ?? array();

        if(!empty($result7) && count($result7) > 0){
            $this->db->insert_batch("wip_traceability_assembly_line_7",$result7);
            echo "PSC Assembly Line 7 data inserted successfully.<br />";
        }else{
            echo "PSC Assembly Line 7 data not found!<br />";
        }
        // end

         // PSC Assembly Line 7 data-insert query

         $last_updated_datetime8 = $this->SitefunctionIot->get_data_by_id("wip_traceability_assembly_line_8","created_at != ",NULL,"shell_press_time",array(),"id","desc",1,"row")->shell_press_time ?? $current_dateTimeChk;

         $result8 = $this->db->query("SELECT 'PSC Assembly Line 8' AS line_name,a.mould_name AS model,a.wip_label AS wip,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE customer.customer_label END AS c_no,CASE WHEN (CAST(a.created_at AS TIME) BETWEEN '08:30:01' AND '20:30:00') THEN 'A' ELSE 'B' END AS shift,CASE WHEN (CAST(customer.updated_at AS DATE) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS DATE) END AS production_date,CASE WHEN (CAST(customer.updated_at AS TIME) IS NULL) THEN 'N/A' ELSE CAST(customer.updated_at AS TIME) END AS production_time,a.updated_at AS shell_press_time,CASE WHEN (hvir.tag8126 IS NULL) THEN 'N/A' ELSE hvir.tag8126 END AS Hvir_result,CASE WHEN (hvir.created_at IS NULL) THEN 'N/A' ELSE hvir.created_at END AS hvir_datetime,CASE WHEN (noise.tag8130 IS NULL) THEN 'N/A' ELSE noise.tag8130 END AS noise_result,CASE WHEN (noise.created_at IS NULL) THEN 'N/A' ELSE noise.created_at END AS noise_datetime,CASE WHEN (panel.tag8134 IS NULL) THEN 'N/A' ELSE panel.tag8134 END AS panel_result,CASE WHEN (panel.created_at IS NULL) THEN 'N/A' ELSE panel.created_at END AS panel_datetime,CASE WHEN (customer.customer_label IS NULL) THEN 'N/A' ELSE 'Pass' END AS customer_result,CASE WHEN (customer.updated_at IS NULL) THEN 'N/A' ELSE customer.updated_at END AS customer_time,'".CURRENT_DATETIME."' AS created_at FROM wip_label_8 a LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8128 AS tag8128,abc.tag8127 AS tag8127,abc.tag8126 AS tag8126,abc.tag8125 AS tag8125,abc.rnk AS rnk FROM (SELECT plc_floattable_16820.id AS id,plc_floattable_16820.created_at AS created_at,plc_floattable_16820.tag8128 AS tag8128,plc_floattable_16820.tag8127 AS tag8127,plc_floattable_16820.tag8126 AS tag8126,plc_floattable_16820.tag8125 AS tag8125,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16820.tag8125 ORDER BY plc_floattable_16820.created_at DESC) AS rnk FROM plc_floattable_16820) abc WHERE (abc.rnk = 1)) hvir ON (a.wip_label = hvir.tag8125)LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8132 AS tag8132,abc.tag8131 AS tag8131,abc.tag8130 AS tag8130,abc.tag8129 AS tag8129,abc.rnk AS rnk FROM (SELECT plc_floattable_16821.id AS id,plc_floattable_16821.created_at AS created_at,plc_floattable_16821.tag8132 AS tag8132,plc_floattable_16821.tag8131 AS tag8131,plc_floattable_16821.tag8130 AS tag8130,plc_floattable_16821.tag8129 AS tag8129,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16821.tag8129 ORDER BY plc_floattable_16821.created_at DESC) AS rnk FROM plc_floattable_16821) abc WHERE (abc.rnk = 1)) noise ON (a.wip_label = noise.tag8129)LEFT JOIN (SELECT abc.id AS id,abc.created_at AS created_at,abc.tag8136 AS tag8136,abc.tag8135 AS tag8135,abc.tag8134 AS tag8134,abc.tag8133 AS tag8133,abc.rnk AS rnk FROM (SELECT plc_floattable_16822.id AS id,plc_floattable_16822.created_at AS created_at,plc_floattable_16822.tag8136 AS tag8136,plc_floattable_16822.tag8135 AS tag8135,plc_floattable_16822.tag8134 AS tag8134,plc_floattable_16822.tag8133 AS tag8133,ROW_NUMBER() OVER (PARTITION BY plc_floattable_16822.tag8133 ORDER BY plc_floattable_16822.created_at DESC) AS rnk FROM plc_floattable_16822) abc WHERE (abc.rnk = 1)) panel ON (a.wip_label = panel.tag8133)LEFT JOIN customer_label_8 customer ON (a.wip_label = customer.wip_label) WHERE a.updated_at > '".$last_updated_datetime8."'")->result() ?? array();
 
         if(!empty($result8) && count($result8) > 0){
             $this->db->insert_batch("wip_traceability_assembly_line_8",$result8);
             echo "PSC Assembly Line 8 data inserted successfully.<br />";
         }else{
             echo "PSC Assembly Line 8 data not found!<br />";
         }
         // end
    }
    // end
}