<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormScheduleControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FormViaFormScheduleModel');
        $this->load->model('FormViaFormMainModel');
        $techfiles = array();
    }
    
    public function scheduleList_get(){

        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $date = $this->input->get("date");
        $offset = $this->input->get("offset");
        $search_value = $this->input->get("search_value");
        $filter_status = $this->input->get("filter_status"); // 1 Pending 2 Completed
        
        if(!$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
        
        $date = $date ? $date : date("Y-m-d");
        $monthyear = date("Y-m",strtotime($date));
        $array_arg = array("company_id"=>$decodedToken->company_id,"user_id"=>$user_id,"module_id"=>$module_id,"date"=>$date,"monthyear"=>$monthyear,"search_value"=>$search_value,"filter_status"=>$filter_status,"offset"=>$offset);
        $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($decodedToken->company_id);
        if($is_schedule):
            $schedules = $this->FormViaFormScheduleModel->getSchedulesCalendarNew($array_arg);
        else:
            $schedules = $this->FormViaFormScheduleModel->getSchedulesCalendar($array_arg);
        endif;
        

        if(!$schedules){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if($offset !==''):
            // $limitvalue = 10;
            // $offset_check = $offset == 1 ? 0 : $offset;
            // $data_return = array_slice($schedules,$offset_check,$limitvalue);
            // $offset = count($schedules) <= $limitvalue ? count($schedules) : $offset_check + count($data_return);
            $offset = count($schedules) + (int) $offset;
        endif;
        
        $status = "success";
        $message = "Schedule listed.";
        $techfiles = $schedules;
        $this->response(array('status'=>$status,'message'=>$message,'offset'=>$offset,'Root'=>$techfiles), 200);
    }

    public function scheduleMarkedNotPlanned_post(){

        $user_id = $this->input->post("user_id");
        $interval_id = $this->input->post("interval_id");
        $planned_remark = $this->input->post("is_notplanned_marked");
        $fvf_schedule_id = $this->input->post("fvf_schedule_id");

        if(!$user_id || !$interval_id || !$fvf_schedule_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        //@kiran@24012024 - validate isnotplanned allowed
        $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules",array("fvf_schedule_id"=>$fvf_schedule_id),"fvf_schedule_id,is_not_planned")[0] ?? false;
        if(!$scheduledata || !$scheduledata->is_not_planned){
            $status = "error";
            $message = "No record found.";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $updateArray = array(
            "is_notplanned_marked"=>$planned_remark ?? 0,
            "updated_at"=>CURRENT_DATETIME
        );

        $res = $this->Sitefunction->updateData("form_via_form_schedule_intervals","id",$interval_id,$updateArray);

        $scheduleIdData = $this->Sitefunction->getScheduleIdFromIntervalId($interval_id);
        if($scheduleIdData)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/api/v2/FormViaFormScheduleControllerApi.php > scheduleMarkedNotPlanned_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        $data_updated = $this->Sitefunction->getIdWiseData("form_via_form_schedule_intervals","id",$interval_id);

        if(!$res || !$data_updated){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Schedule Not Planned Marked Updated Successfully.";
        $techfiles = (object) array("is_notplanned_marked"=>$planned_remark,"is_remove_schedule"=>1);//is_remove_schedule = 0 if not want to remove
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function scheduleListNew_get(){

        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $date = $this->input->get("date");
        $offset = $this->input->get("offset");
        $search_value = $this->input->get("search_value");
        $filter_status = $this->input->get("filter_status"); // 1 Pending 2 Completed
        
        if(!$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
        
        $date = $date ? $date : date("Y-m-d");
        $monthyear = date("Y-m",strtotime($date));
        $array_arg = array("company_id"=>$decodedToken->company_id,"user_id"=>$user_id,"module_id"=>$module_id,"date"=>$date,"monthyear"=>$monthyear,"search_value"=>$search_value,"filter_status"=>$filter_status,"offset"=>$offset);
        $schedules = $this->FormViaFormScheduleModel->getSchedulesCalendarNew($array_arg);

        if(!$schedules){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        if($offset):
            $offset = count($schedules) + (int) $offset;
        endif;
        
        $status = "success";
        $message = "Schedule listed.";
        $techfiles = $schedules;
        $this->response(array('status'=>$status,'message'=>$message,'offset'=>$offset,'Root'=>$techfiles), 200);
    }

    public function scheduleRemarkSubmit_post()
    {
        $user_id = $this->input->post("user_id");
        $fvf_schedule_id = $this->input->post("fvf_schedule_id");
        $schedule_user_remark = $this->input->post("schedule_user_remark");

        if(!$user_id || !$fvf_schedule_id || !$schedule_user_remark)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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

        $task_insert = array(
            "schedule_user_remark"=>$schedule_user_remark,
            "fvf_schedule_id"=>$fvf_schedule_id,
            "user_id"=>$user_id,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );

        if ($this->db->field_exists('created_on', 'schedule_user_remarks')) {
            $created_on = $this->input->post('created_on');
            if ($created_on) {
                $created_on_timestamp = strtotime($created_on);
                $task_insert['created_on'] = ($created_on_timestamp !== false)
                    ? date('Y-m-d', $created_on_timestamp) . ' 00:00:00'
                    : CURRENT_DATETIME;
            } else {
                $task_insert['created_on'] = CURRENT_DATETIME;
            }
        }

        $in_res = $this->Sitefunction->insertData("schedule_user_remarks",$task_insert);

        if(!$in_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $status = "success";
        $message = "Remark inserted Successfully.";
        $techfiles = (object) array("remark"=>$schedule_user_remark);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function scheduleList_27092022_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $date = $this->input->get("date");
        $offset = $this->input->get("offset");
        $search_value = $this->input->get("search_value");
        $filter_status = $this->input->get('filter_status');

        if(!$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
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
        $date = $date ? $date : date("Y-m-d");
        $monthyear = date("Y-m",strtotime($date));
        $array_arg = array("company_id"=>$decodedToken->company_id,"user_id"=>$user_id,"module_id"=>$module_id,"date"=>$date,"monthyear"=>$monthyear,"search_value"=>$search_value);
        $schedulelist = $this->FormViaFormScheduleModel->getScheduleListFvFApi($array_arg);

        if(count($schedulelist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
                
        $data = array();

        //dynamic infra labels
        $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$decodedToken->company_id,"label_type"=>"infra"));
        
        foreach ($schedulelist as $key => $value) {

            $schedule_returndata = array(
                "fvf_schedule_id"=>$value->fvf_schedule_id,
                "form_name"=>$value->fvf_main_form_name,
                "is_section_wise_audit"=>$value->is_section_wise_audit,
                "fvf_main_form_id"=>$value->fvf_main_form_id,
                "fvf_schedule_type"=>$value->fvf_schedule_type,
                "fvf_schedule_frequency"=>$value->fvf_schedule_frequency,
                "schedule_user_remark"=>""
            );

            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$value->plant_id ?? 0),"plant_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$value->subresource_id),"subresource_name")[0] ?? "";
            $schedule_returndata['area_name'] = $value->department_name ?? "";
            $schedule_returndata['resource_name'] = $value->resource_name ?? "";
            $schedule_returndata['subresource_name'] = $subresource_data->subresource_name ?? "";
            $schedule_returndata['plant_name'] = $plant_data->plant_name ?? "";

            $schedule_returndata['plant_label'] = $infra_label->plant;
            $schedule_returndata['area_label'] = $infra_label->area;
            $schedule_returndata['resource_label'] = $infra_label->resource;
            $schedule_returndata['subresource_label'] = $infra_label->subresource;

            $schedule_returndata['audit_done_today'] = "0";

            /*
            //Month wise
            $first_date_this_month = date('Y-m-01',strtotime($date));
            $last_date_this_month  = date('Y-m-t',strtotime($date));
            $first_day = date("d",strtotime($first_date_this_month));
            $last_day = date("d",strtotime($last_date_this_month));*/
            
            //Day wise
            $first_day = date("d",strtotime($date));
            //$last_day = date("d", strtotime("$date +1 WEEK"));
            $last_day = date("d", strtotime($date));

            $year_month = date("Y",strtotime($date))."-".date("m",strtotime($date));
            
            if($value->fvf_schedule_frequency == "Daily"){

                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){

                        //Schedule remark
                        $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$loopDate,"todate"=>$loopDate);
                        $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                        $schedule_returndata['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

                        $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                        $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$schedule_returndata['schedule_date'],"schedule_enddate"=>$schedule_returndata['schedule_date'],"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                        $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);

                        $total_audited = $this->FormViaFormScheduleModel->getTotalAuditsSchedule($array_check);

                        if($value->fvf_schedule_frequency_daily && $total_audited == $value->fvf_schedule_frequency_daily){
                            $schedule_returndata['audit_done_today'] = $total_audited;
                            $schedule_returndata['schedule_audit_status'] = "Completed";
                        }else if(!$value->fvf_schedule_frequency_daily && $isformaudited){
                            $schedule_returndata['schedule_audit_status'] = "Completed";
                        }else if($schedule_returndata['schedule_date'] > $date){
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else if($schedule_returndata['schedule_date'] == $date){
                            $schedule_returndata['audit_done_today'] = $total_audited;
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else{
                            $schedule_returndata['schedule_audit_status'] = 'Skip';
                        }
                        
                        if($filter_status && $filter_status == 1):
                            if($schedule_returndata['schedule_audit_status'] == 'Pending'):
                                $data[] = $schedule_returndata;
                            endif;
                        elseif($filter_status && $filter_status == 2):
                            if($schedule_returndata['schedule_audit_status'] == 'Completed'):
                                $data[] = $schedule_returndata;
                            endif;
                        else:
                            $data[] = $schedule_returndata;
                        endif;
                    }
                }
            }else if($value->fvf_schedule_frequency == "Weekly"){
                
                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){
                        
                        $weekdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$loopDate,"WEEK");

                        if($value->fvf_schedule_type == 1){//Dynamic
                            $array_dyn = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$value->fvf_schedule_startdate,"schedule_enddate"=>$loopDate,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once,"type"=>"WEEK");
                            $dynamic_dates = $this->FormViaFormScheduleModel->getWeekMonthRangeDynamicSchedule($array_dyn);
                            $weekdate_range = $dynamic_dates ? $dynamic_dates : $weekdate_range;
                        }

                        //Schedule remark
                        $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$weekdate_range['start_date'],"todate"=>$weekdate_range['end_date']);
                        $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                        $schedule_returndata['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';
                        
                        $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                        $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$weekdate_range['start_date'],"schedule_enddate"=>$weekdate_range['end_date'],"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                        $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);
                        if($isformaudited){
                            $schedule_returndata['schedule_audit_status'] = "Completed";
                        }else if($schedule_returndata['schedule_date'] > $date){
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else if($schedule_returndata['schedule_date'] == $date){
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else{
                            $schedule_returndata['schedule_audit_status'] = 'Skip';
                        }

                        if($filter_status && $filter_status == 1):
                            if($schedule_returndata['schedule_audit_status'] == 'Pending'):
                                $data[] = $schedule_returndata;
                            endif;
                        elseif($filter_status && $filter_status == 2):
                            if($schedule_returndata['schedule_audit_status'] == 'Completed'):
                                $data[] = $schedule_returndata;
                            endif;
                        else:
                            $data[] = $schedule_returndata;
                        endif;

                    }
                }
            }else if($value->fvf_schedule_frequency == "Monthly"){
                
                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){
                        
                        $monthdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$loopDate,"MONTH");

                        if($value->fvf_schedule_type == 1){//Dynamic
                            $array_dyn = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$value->fvf_schedule_startdate,"schedule_enddate"=>$loopDate,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once,"type"=>"MONTH");
                            $dynamic_dates = $this->FormViaFormScheduleModel->getWeekMonthRangeDynamicSchedule($array_dyn);
                            $monthdate_range = $dynamic_dates ? $dynamic_dates : $monthdate_range;
                        }

                        //Schedule remark
                        $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$monthdate_range['start_date'],"todate"=>$monthdate_range['end_date']);
                        $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                        $schedule_returndata['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

                        $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                        $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$monthdate_range['start_date'],"schedule_enddate"=>$monthdate_range['end_date'],"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                        $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);
                        if($isformaudited){
                            $schedule_returndata['schedule_audit_status'] = "Completed";
                        }else if($schedule_returndata['schedule_date'] > $date){
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else if($schedule_returndata['schedule_date'] == $date){
                            $schedule_returndata['schedule_audit_status'] = 'Pending';
                        }else{
                            $schedule_returndata['schedule_audit_status'] = 'Skip';
                        }

                        if($filter_status && $filter_status == 1):
                            if($schedule_returndata['schedule_audit_status'] == 'Pending'):
                                $data[] = $schedule_returndata;
                            endif;
                        elseif($filter_status && $filter_status == 2):
                            if($schedule_returndata['schedule_audit_status'] == 'Completed'):
                                $data[] = $schedule_returndata;
                            endif;
                        else:
                            $data[] = $schedule_returndata;
                        endif;
                    }
                }
            }else if($value->fvf_schedule_frequency == "Custom"){
                
                $compare_date = "";

                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){

                        $sql = "SELECT DATEDIFF('".$loopDate."', '".$value->fvf_schedule_startdate."') as days";
                        $res = $this->db->query($sql);
                        $days_diff = $res->row()->days;
                        
                        $day_count = 0;
                        if($value->fvf_schedule_frequency_days){
                            $day_count = $days_diff % $value->fvf_schedule_frequency_days;
                        }
                        
                        if($day_count == 0){

                            $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                            $compare_date = $schedule_returndata['schedule_date'];
                            $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$schedule_returndata['schedule_date'],"schedule_enddate"=>$schedule_returndata['schedule_date'],"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                            $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);

                            //Schedule Remark
                            $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$schedule_returndata['schedule_date'],"todate"=>$schedule_returndata['schedule_date']);
                            $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                            $schedule_returndata['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';
                            
                            if($isformaudited){
                                $schedule_returndata['schedule_audit_status'] = "Completed";
                            }else if($schedule_returndata['schedule_date'] > $date){
                                $schedule_returndata['schedule_audit_status'] = 'Pending';
                            }else if($schedule_returndata['schedule_date'] == $date){
                                $schedule_returndata['schedule_audit_status'] = 'Pending';
                            }else{
                                $schedule_returndata['schedule_audit_status'] = 'Skip';
                            }
                            
                            if($filter_status && $filter_status == 1):
                                if($schedule_returndata['schedule_audit_status'] == 'Pending'):
                                    $data[] = $schedule_returndata;
                                endif;
                            elseif($filter_status && $filter_status == 2):
                                if($schedule_returndata['schedule_audit_status'] == 'Completed'):
                                    $data[] = $schedule_returndata;
                                endif;
                            else:
                                $data[] = $schedule_returndata;
                            endif;

                        }else{
                            
                            if($compare_date){
                                
                                $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));

                                $Timestamp = strtotime($compare_date);
                                $TotalTimeStamp = strtotime('+ '.$value->fvf_schedule_frequency_days.' days', $Timestamp);
                                $compare_enddate =  date('Y-m-d', $TotalTimeStamp); //Get date after frequency days for is audited or not comparision 

                                //Schedule remark
                                $argSchRrm = array('fvf_schedule_id'=>$value->fvf_schedule_id,"user_id"=>$user_id,"fromdate"=>$compare_date,"todate"=>$compare_enddate);
                                $scheduleUserRemark = $this->FormViaFormScheduleModel->findScheduleRemark($argSchRrm);
                                $schedule_returndata['schedule_user_remark'] = $scheduleUserRemark ? $scheduleUserRemark->schedule_user_remark : '';

                                $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$compare_date,"schedule_enddate"=>$compare_enddate,"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
                                $isformaudited = $this->FormViaFormScheduleModel->checkFormAuditedforSchedule($array_check);
                                if($isformaudited){
                                    $schedule_returndata['schedule_audit_status'] = "Completed";
                                }else if($schedule_returndata['schedule_date'] > $date){
                                    $schedule_returndata['schedule_audit_status'] = 'Pending';
                                }else if($schedule_returndata['schedule_date'] == $date){
                                    $schedule_returndata['schedule_audit_status'] = 'Pending';
                                }else{
                                    $schedule_returndata['schedule_audit_status'] = 'Skip';
                                }

                                if($filter_status && $filter_status == 1):
                                    if($schedule_returndata['schedule_audit_status'] == 'Pending'):
                                        $data[] = $schedule_returndata;
                                    endif;
                                elseif($filter_status && $filter_status == 2):
                                    if($schedule_returndata['schedule_audit_status'] == 'Completed'):
                                        $data[] = $schedule_returndata;
                                    endif;
                                else:
                                    $data[] = $schedule_returndata;
                                endif;
                            }

                        }

                    }

                }
                
            }
        }

        if(count($data) == 0){
            $status = "error";
            $message = "No schedule found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $data_return = $data;
        if($offset):
            $limitvalue = 20;
            $offset_check = $offset == 1 ? 0 : $offset;
            $data_return = array_slice($data,$offset_check,$limitvalue);
            $offset = count($data) <= $limitvalue ? count($data) : $offset_check + count($data_return);
        endif;

        if(!$data_return){
            $status = "error";
            $message = "No schedule found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Schedule listed.";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'offset'=>$offset,'Root'=>$techfiles), 200);
    }

}

?>