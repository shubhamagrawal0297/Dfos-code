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

    public function scheduleList_get()
    {
        $module_id = $this->input->get("module_id");
        $user_id = $this->input->get("user_id");
        $date = $this->input->get("date");
        //!$module_id || 
        if(!$user_id){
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
        $date = $date ? $date : date("Y-m-d");
        $monthyear = date("Y-m",strtotime($date));
        $array_arg = array("company_id"=>$decodedToken->company_id,"user_id"=>$user_id,"module_id"=>$module_id,"date"=>$date,"monthyear"=>$monthyear);
        $schedulelist = $this->FormViaFormScheduleModel->getScheduleListFvFApi($array_arg);

        if(count($schedulelist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
                
        $data = array();
        
        foreach ($schedulelist as $key => $value) {
            
            $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$value->fvf_main_form_id);
            if(!$formdata){
                continue;
            }
            
            $value->fvf_main_form_name = $formdata->fvf_main_form_name;
            $value->is_section_wise_audit = $formdata->is_section_wise_audit;

            $schedule_returndata = array(
                "fvf_schedule_id"=>$value->fvf_schedule_id,
                "form_name"=>$value->fvf_main_form_name,
                "is_section_wise_audit"=>$value->is_section_wise_audit,
                "fvf_main_form_id"=>$value->fvf_main_form_id,
                "fvf_schedule_type"=>$value->fvf_schedule_type,
                "fvf_schedule_frequency"=>$value->fvf_schedule_frequency
            );
            
            $first_date_this_month = date('Y-m-01',strtotime($date));
            $last_date_this_month  = date('Y-m-t',strtotime($date));
            $first_day = date("d",strtotime($first_date_this_month));
            $last_day = date("d",strtotime($last_date_this_month));
            $year_month = date("Y",strtotime($date))."-".date("m",strtotime($date));
            
            if($value->fvf_schedule_frequency == "Daily"){

                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){

                        $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));
                        $array_check = array("user_id"=>$user_id,"fvf_main_form_id"=>$value->fvf_main_form_id,"schedule_startdate"=>$schedule_returndata['schedule_date'],"schedule_enddate"=>$schedule_returndata['schedule_date'],"fvf_schedule_id"=>$value->fvf_schedule_id,"is_allow_once"=>$value->is_allow_once);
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
                        $data[] = $schedule_returndata;
                    }
                }
            }else if($value->fvf_schedule_frequency == "Weekly"){
                
                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){
                        
                        $weekdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$loopDate,"WEEK");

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

                        $data[] = $schedule_returndata;

                    }
                }
            }else if($value->fvf_schedule_frequency == "Monthly"){
                
                for ($i=$first_day; $i <= $last_day ; $i++) {
                    
                    $loopDate = $year_month."-".$i;
                    
                    if(strtotime($value->fvf_schedule_startdate) <= strtotime($loopDate) && strtotime($value->fvf_schedule_enddate) >= strtotime($loopDate)){
                        
                        $monthdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$loopDate,"MONTH");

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

                        $data[] = $schedule_returndata;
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
                            if($isformaudited){
                                $schedule_returndata['schedule_audit_status'] = "Completed";
                            }else if($schedule_returndata['schedule_date'] > $date){
                                $schedule_returndata['schedule_audit_status'] = 'Pending';
                            }else if($schedule_returndata['schedule_date'] == $date){
                                $schedule_returndata['schedule_audit_status'] = 'Pending';
                            }else{
                                $schedule_returndata['schedule_audit_status'] = 'Skip';
                            }
                            $data[] = $schedule_returndata;

                        }else{
                            
                            if($compare_date){
                                
                                $schedule_returndata['schedule_date'] = date('Y-m-d', strtotime($loopDate));

                                $Timestamp = strtotime($compare_date);
                                $TotalTimeStamp = strtotime('+ '.$value->fvf_schedule_frequency_days.' days', $Timestamp);
                                $compare_enddate =  date('Y-m-d', $TotalTimeStamp); //Get date after frequency days for is audited or not comparision 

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

                                $data[] = $schedule_returndata;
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

        $status = "success";
        $message = "Audit listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>