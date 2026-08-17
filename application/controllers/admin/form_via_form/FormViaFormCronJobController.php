<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//ini_set("display_errors", 1);
require_once (APPPATH . '/libraries/expressions_calculation/Math.php');
/*require "dependecies/vendor/autoload.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;*/
class FormViaFormCronJobController extends CI_Controller {

    public function __construct(){
        //error_reporting(E_ALL);
        //ini_set('display_errors', '1');
        parent::__construct();
    }
    
    function everyXdayDate($start_date,$interval_days){
        $start = strtotime($start_date);
        $end = strtotime(date('Y-m-d'));
        $days_ago = ($end - $start) / 24 / 60 / 60;
        if($days_ago < 0)return date("Y-m-d",$start);
        $remainder_days = $days_ago % $interval_days;
        if($remainder_days > 0){
            $new_date_string = "+" . ($interval_days - $remainder_days) . " days";
        } else {
            $new_date_string = "today";
        }
        return date("Y-m-d",strtotime($new_date_string));
    }

    public function taskRemainder(){
        
        $tasks = $this->db->query("SELECT * FROM form_via_form_main_audit_answers ans WHERE is_nc_marked =1 AND task_status = 1 AND task_responsibility_id !=0 AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE cronjob_status = 1 AND deleted_at = '0000-00-00 00:00:00') ORDER BY task_assigned_at ASC");

        if($tasks->num_rows() > 0){
            
            $result = $tasks->result();

            foreach ($result as $key => $value) {
                
                $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,module_id,cronjob_ncremainder_time");
                $form_data = $form_data ? $form_data[0] : "";

                $user_data = $this->Sitefunction->getIdWiseData("users","user_id",$value->task_responsibility_id);

                // If date between remainder cycle logic
                $form_data->cronjob_ncremainder_time = $form_data->cronjob_ncremainder_time ? $form_data->cronjob_ncremainder_time : 1;
                $date_assigned = $value->task_assigned_at;
                $cronjob_ncremainder_time = $form_data->cronjob_ncremainder_time;
                $today_date = date("Y-m-d");
                $matched_date = $this->everyXdayDate($date_assigned,$cronjob_ncremainder_time);
                if(strtotime($matched_date) != strtotime($today_date)){
                    continue;
                }

                if($user_data){

                    $email = $user_data->email;
                    $device_android = $user_data->device_android;
                    $device_iphone = $user_data->device_iphone;

                    if($email && $user_data->is_email_notification){
                        $task_target_date = $value->task_target_date !='0000-00-00' ? $value->task_target_date : "";
                        $subject = "Form via form : Task Remainder";
                        $message = "";
                        $message .="<p>Dear ".$user_data->firstname."</p>";
                        $message .="<p>This is a reminder you have an task to complete for ".$form_data->fvf_main_form_name.".</p>";
                        $message .= "<p><strong>Task Detail</strong></p>";
                        $message .="<p>Question Name : ".$value->fvf_main_field_name."</p>";
                        $message .="<p>Remark : ".$value->nc_remark."</p>";
                        $message .="<p>Target date : ".$task_target_date."</p>";
                        
                        $closurelink = site_url()."admin/web/formviaform/main/auditedform/detail/".$value->fvf_main_audit_id."?mid=".$form_data->module_id;
                        $message .="<p>Closure link : <a href=".$closurelink.">".$closurelink."</a></p>";

                        $email = $user_data->email;
                        //$is_email_sent = $this->EmailModel->sendEmail($email,null,$subject,$message);

                        //To Do : replace sendEmail function to newSendEmail (email format issue)
                        $is_email_sent = $this->EmailModel->newSendEmail($email,$subject,$message);  
                        if($is_email_sent):
                            $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_remainder","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
                    }
                    if($user_data->is_push_notification){
                        
                        $subject = "Form via form : Task Remainder";
                        $message = "This is a reminder you have an task to complete for ".$form_data->fvf_main_form_name;
                        $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_task_remainder","module_id"=>$form_data->module_id);

                        if($user_data->device_android){
                            $this->NotificationModel->Android($user_data->device_android,$message);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                        if($user_data->device_iphone){
                            $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                    }
                }
            }
        }
    }

    public function scheduleRemainder(){
        
        $date = date("Y-m-d");

        $scheduleslist = $this->db->query("SELECT *,(SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = form_via_form_schedules.fvf_main_form_id) as form_name FROM form_via_form_schedules WHERE deleted_at = '0000-00-00 00:00:00' AND fvf_schedule_frequency = 'Weekly' AND ('".$date."' BETWEEN fvf_schedule_startdate AND fvf_schedule_enddate) AND fvf_schedule_users !='' ORDER BY created_at DESC");
        $scheduleslist = $scheduleslist->num_rows() > 0 ? $scheduleslist->result() : array();

        if(!$scheduleslist){
            return;
        }

        $this->load->model('FormViaFormScheduleModel');

        foreach ($scheduleslist as $key => $schedulevalue) {
            
            $weekdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($schedulevalue->fvf_schedule_startdate,$date,"WEEK");

            $remainder_date = date('Y-m-d', strtotime($weekdate_range['end_date']. ' -1 days'));

            $remainder_date_start = date('Y-m-d', strtotime($weekdate_range['start_date']. ' -1 days'));

            if($date != $remainder_date || $date != $remainder_date_start){
                continue;
            }

            $scheduleusers = $this->db->query("SELECT CONCAT(firstname, ' ',lastname) as name,user_id,device_iphone,device_android,email,is_push_notification,is_email_notification FROM users WHERE user_id IN (".$schedulevalue->fvf_schedule_users.")");
            $scheduleusers = $scheduleusers->num_rows() > 0 ? $scheduleusers->result() : array();

            if(!$scheduleusers){
                continue;
            }

            foreach ($scheduleusers as $user_data) {
                
                $arg_audit = array("fvf_schedule_id"=>$schedulevalue->fvf_schedule_id,"start_date"=>$weekdate_range['start_date'],"end_date"=>$weekdate_range['end_date']);
                $arg_audit['user_id'] = !$schedulevalue->is_allow_once ? $user_data->user_id : NULL;

                $is_audited = $this->isAuditedWeekRange($arg_audit);

                if(!$is_audited){

                    if($user_data->is_push_notification){
                        
                        $subject = "Form via form : Schedule Remainder";
                        $message = "This is a reminder you have an Audit Schedule to complete for ".$schedulevalue->form_name;
                        $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_schedule_remainder","module_id"=>$schedulevalue->module_id);

                        if($user_data->device_android){
                            $this->NotificationModel->Android($user_data->device_android,$message);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                        if($user_data->device_iphone){
                            $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                    }
                }
            }
        }
    }

    function isAuditedWeekRange($array_arg){
        $this->db->select("user_id,DATE(created_at) as created_at");
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->db->where("(DATE(created_at) BETWEEN '".$array_arg['start_date']."' AND '".$array_arg['end_date']."')");
        if($array_arg['user_id']){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function cronjobMailFlowReport()
    {
        $fromdate = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");

        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();

        if(!$audits){
            return;
        }

        $this->load->model('FormViaFormMailFlowModel');
        $this->load->model('FormViaFormMainModel');

        foreach ($audits as $key => $value) {
            
            $assignedquery = $this->db->query("SELECT report_usersids FROM form_via_form_main_field_options WHERE report_usersids !='' AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_field_option_id IN (SELECT fvf_main_field_option_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$value->fvf_main_audit_id.")");
            $report_usersids = $assignedquery->num_rows() > 0 ? $assignedquery->row()->report_usersids : "";

            if($report_usersids){
                $arg_mainflow = array("report_usersids"=>$report_usersids,"fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($arg_mainflow);
            }

            //Area level Report mail flow
            if($value->area_id){
                $array_arg_area = array("form_id"=>$value->fvf_main_form_id,"form_type"=>"main","area_id"=>$value->area_id);
                $is_mailflow = $this->Sitefunction->fetchData("form_via_form_reportflow_area",$array_arg_area);
                if ($is_mailflow && $is_mailflow[0]->user_ids) {
                    $report_usersids = $is_mailflow[0]->user_ids;
                    $arg_areaflow = array("report_usersids"=>$report_usersids,"fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_main_audit_id"=>$value->fvf_main_audit_id);
                    $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($arg_areaflow);
                }
            }

            //Approver Mail
            /*if($value->approve_status == 0){
                $approver_arg = array("audit_data"=>$value);
                $this->approverMailsend($approver_arg);
            }*/
        }

        die("Done");
    }

    function approverMailsend($array_arg){
        $audit_data = $array_arg['audit_data'];
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$audit_data->fvf_main_form_id);
        if($mainformdata && $mainformdata->approver_users){
            $auditor_data = $this->Sitefunction->getIdWiseData("users","user_id",$audit_data->user_id);
            $userquery = "SELECT CONCAT(firstname, ' ',lastname) as name,user_id,email,is_email_notification,company_id FROM users WHERE deleted_at = '0000-00-00 00:00:00' AND user_status = 0 AND (FIND_IN_SET(".$mainformdata->module_id.",user_modules) OR user_modules = '') AND user_id IN (".$mainformdata->approver_users.")";
            $userquery = $this->db->query($userquery);
            if($userquery->num_rows() > 0){
                $users_result = $userquery->result();
                foreach ($users_result as $key => $user_data) {
                    if($user_data->email && $user_data->is_email_notification){
                        $subject = $subject_store;
                        $message_email = "<p><strong>Form audit approval</strong></p>";
                        $message_email .="<p>Dear ".$user_data->name."</p>";
                        $message_email .="<p>Form name : <strong>".$mainformdata->fvf_main_form_name."</strong></p>";
                        $message_email .= $auditor_data->firstname." ".$auditor_data->lastname." has submitted ".$mainformdata->fvf_main_form_name." form audit for your approval.";

                        $closurelink = site_url()."admin/web/formviaform/main/auditedform/detail/".$audit_data->fvf_main_audit_id."?mid=".$mainformdata->module_id."&is_approvedetail=yes";
                        $message_email .="<p>Approval link : <a href=".$closurelink.">".$closurelink."</a></p>";

                        $email = $user_data->email;
                        $is_email_sent = $this->EmailModel->sendEmail($email,null,$subject,$message_email);
                        if($is_email_sent):
                            $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$mainformdata->module_id,"email_id"=>$user_data->email,"type"=>"mainform_audit_approval","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
                    }
                }
            }
        }
    }

    public function taskTargetDateOverReminder(){
        
        $date = date("Y-m-d");

        $tasks = $this->db->query("SELECT ans.*,fm.module_id,fm.fvf_main_form_name,fm.assigned_users,(SELECT module_name FROM modules WHERE module_id = fm.module_id) as module_name,(SELECT CONCAT(firstname, ' ',lastname) as name FROM users WHERE user_id = ans.task_responsibility_id) as assigned_to FROM form_via_form_main_audit_answers ans JOIN form_via_form_main_forms fm ON ans.fvf_main_form_id = fm.fvf_main_form_id WHERE ans.is_nc_marked =1 AND ans.task_status = 1 AND ans.task_responsibility_id !=0 AND ans.deleted_at = '0000-00-00 00:00:00' AND fm.deleted_at = '0000-00-00 00:00:00'  AND (DATE_ADD(ans.task_target_date, INTERVAL 1 DAY)) = '".$date."' ORDER BY ans.task_assigned_at ASC");

        if($tasks->num_rows() > 0){
            
            $result = $tasks->result();

            foreach ($result as $key => $value) {

                $userquery = "SELECT CONCAT(firstname, ' ',lastname) as name,user_id,email,is_email_notification,company_id FROM users WHERE deleted_at = '0000-00-00 00:00:00' AND user_role = 5 AND user_status = 0 AND (FIND_IN_SET(".$value->module_id.",user_modules) OR user_modules = '')";

                if($value->assigned_users){
                    $userquery .= " AND user_id IN (".$value->assigned_users.")";
                }
    
                $userquery = $this->db->query($userquery);

                if($userquery->num_rows() > 0){

                    $users = $userquery->result();

                    foreach ($users as $user_data) {

                        $email = $user_data->email;

                        if($email && $user_data->is_email_notification)
                        {
                            $task_target_date = $value->task_target_date !='0000-00-00' ? date("d/m/Y",strtotime($value->task_target_date)) : "";

                            $subject = "Form via form : ".$value->fvf_main_form_name." target date is overdue.";

                            $message = "";
                            $message .="<p>Dear ".$user_data->name."</p>";
                            $message .="<p>This is a reminder that the ".$value->fvf_main_form_name." task target date is overdue.</p>";
                            $message .="<p><strong>Module name</strong> : ".$value->module_name."</p>";
                            $message .="<p><strong>Form Name </strong>: ".$value->fvf_main_form_name."</p>";
                            $message .="<p><strong>NC Question Name</strong> : ".$value->fvf_main_field_name."</p>";
                            $message .= "<p><strong>----NC Details</strong>----</p>";
                            $message .="<p><strong>Assigned to</strong> : ".$value->assigned_to."</p>";
                            $message .="<p><strong>Target date</strong> : ".$task_target_date."</p>";
                            $message .="<p><strong>Remark </strong>: ".$value->nc_remark."</p>";

                            $closurelink = site_url()."admin/web/formviaform/main/auditedform/detail/".$value->fvf_main_audit_id."?mid=".$value->module_id;
                            $message .="<p>Closure link : <a href=".$closurelink.">".$closurelink."</a></p>";

                            $email = $user_data->email;
                            
                            //$is_email_sent = $this->EmailModel->sendEmail($email,null,$subject,$message); 

                            //To Do : replace sendEmail function to newSendEmail (email format issue)
                            $is_email_sent = $this->EmailModel->newSendEmail($email,$subject,$message);

                            if($is_email_sent):
                                $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$value->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_remainder","success_flag"=>1);
                                $this->EmailModel->storeEmailLog($arg_lg);
                            endif;
                        }

                        /*if($user_data->is_push_notification)
                        {
                            $subject = "Form via form : ".$value->fvf_main_form_name." target date is overdue.";
                            $message .="<p>This is a reminder that the ".$value->fvf_main_form_name." task target date is overdue.</p>";
                            $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_task_remainder","module_id"=>$value->module_id);

                            if($user_data->device_android){
                                $this->NotificationModel->Android($user_data->device_android,$message);
                                $this->NotificationModel->storeNotification($insert_noti);
                            }
                            if($user_data->device_iphone){
                                $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                                $this->NotificationModel->storeNotification($insert_noti);
                            }
                        }*/
                    }
                }

            }
        }
    }
    
    //190123_cronjobAuditPushNotify commented 
    /*public function cronjobAuditPushNotify()
    {
        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));//minutes
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");

        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();

        if(!$audits){
            echo "No data";
            return;
        }

        foreach ($audits as $key => $value) {
                
            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id,fvf_main_form_name,assigned_users,module_id");
            $form_data = $form_data ? $form_data[0] : array();

            $form_assigned_users = explode(',', $form_data->assigned_users);

            if(!$form_assigned_users){
                continue;
            }

            $this->db->select("user_id,device_android,device_iphone,is_push_notification,CONCAT(firstname,' ',lastname) as name");
            $this->db->where_in("user_id",$form_assigned_users);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("CASE WHEN user_id = '".$value->user_id."' THEN 1 ELSE 2 END, user_id");
            $userquery = $this->db->get("users");
            $users = $userquery->num_rows() > 0 ? $userquery->result() : array();

            if(!$users){
                continue;
            }

            foreach($users as $user_data){

                $audited_by = $users[0]->name;

                if($user_data && $user_data->is_push_notification){

                    $subject = "Form via form : Form audited.";
                    $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

                    $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);

                    if($user_data->device_android){
                        $this->NotificationModel->Android($user_data->device_android,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                    if($user_data->device_iphone){
                        $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                }
            }
        }

        echo "Done";

    }




    */  





    /* conditions added for email notification while raising 
       nc and on closing the nc  after auditing */ 
  /* public function cronjobAuditPushNotify()
    {
        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));//minutes
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");

        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();

        if(!$audits){
            echo "No data";
            return;
        }

        foreach ($audits as $key => $value) {
            
            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id,fvf_main_form_name,assigned_users,module_id");
            $form_data = $form_data ? $form_data[0] : array();

            $form_assigned_users = explode(',', $form_data->assigned_users);

            if(!$form_assigned_users){
                continue;
            }

            $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name");
            $this->db->where_in("user_id",$form_assigned_users);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->order_by("CASE WHEN user_id = '".$value->user_id."' THEN 1 ELSE 2 END, user_id");
            $userquery = $this->db->get("users");
            $users = $userquery->num_rows() > 0 ? $userquery->result() : array();
            

 
            //echo "<pre>"; print_r($users); die;
            
            //get form_id and audit id 
            $fvf_main_audit_id = $value->fvf_main_audit_id;
            $this->db->select("user_id,fvf_main_form_id,fvf_main_field_name,is_nc_marked,task_responsibility_id,task_target_date,task_status");
            $this->db->where("task_responsibility_id !=", 0);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
            $auditquery = $this->db->get("form_via_form_main_audit_answers");
            $data_audit = $auditquery->num_rows() > 0 ? $auditquery->result() : array();
            //print_r($data_audit); die;
            $is_nc_marked = $data_audit[0]->is_nc_marked;
            $fvf_main_form_id = $data_audit[0]->fvf_main_form_id;
            $task_target_date = $data_audit[0]->task_target_date;
            $task_status = $data_audit[0]->task_status;
            

            //echo "<pre>"; print_r($task_status); die;
            $fetch_main_form_name = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_name");
            $fetch_main_form_name = $fetch_main_form_name ? $fetch_main_form_name[0] : array();
            $fvf_main_form_name = $fetch_main_form_name->fvf_main_form_name;
            

            $tasks_responsibility_user_details  = $this->Sitefunction->getIdWiseData("users","user_id",$data_audit[0]->task_responsibility_id);
            $tasks_responsibility_user_details = $tasks_responsibility_user_details ? $tasks_responsibility_user_details[0] : array();
            $tasks_responsibility_user_name = $tasks_responsibility_user_details[0]->firstname.' '.$tasks_responsibility_user_details[0]->lastname;
            


            if(!$users){
                continue;
            }

            foreach($users as $user_data){

                $audited_by = $users[0]->name;

                if($user_data && $user_data->is_push_notification){
                    
                    $subject = "Form via form : Form audited.";
                    $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

                    $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);

                    if($user_data->device_android){
                        $this->NotificationModel->Android($user_data->device_android,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                    if($user_data->device_iphone){
                        $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                }



                //send email notification for main form audit submit   nc
                if($user_data->email && $user_data->is_email_notification && $is_nc_marked == 1 && $task_status == 1){

                       $subject = "Form via form : Form audited.";
                       $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

                       $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);

                       if($user_data->device_android){
                         $this->NotificationModel->Android($user_data->device_android,$message);
                         $this->NotificationModel->storeNotification($insert_noti);
                       }
                       if($user_data->device_iphone){
                         $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                         $this->NotificationModel->storeNotification($insert_noti);
                       }


                        //send email notification for main form audit nc 
                        $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
                        $email_subject = "Responsibility has been assigned for the submission of ".$fvf_main_form_name." by ".$audited_by.".";
                        
                        $email_message = "";
                        $email_message .="<p>Dear ".$user_data->firstname."</p>";
                        $email_message .= "<p><strong>Submission Details</strong></p>";
                        $email_message .="<p>Form Name : ".$fvf_main_form_name."</p>";
                        $email_message .="<p>Submitted By : ".$tasks_responsibility_user_name."</p>";
                        $email_message .="<p>Target date : ".$task_target_date."</p>";
                    
                        $email = $user_data->email;
                        
                        $is_email_sent = $this->EmailModel->sendEmail($email,null,$email_subject,$email_message);
                        print_r($is_email_sent);
                        if($is_email_sent):
                            $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_form_audit_nc","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
   
                }


                //send email notification for main form nc audit close
                if($user_data->email && $user_data->is_email_notification && $is_nc_marked == 1 && $task_status == 2){

                       $subject = "Form via form : Form audited.";
                       $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

                       $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);

                       if($user_data->device_android){
                         $this->NotificationModel->Android($user_data->device_android,$message);
                         $this->NotificationModel->storeNotification($insert_noti);
                       }
                       if($user_data->device_iphone){
                         $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                         $this->NotificationModel->storeNotification($insert_noti);
                       }


                        //send email notification for main form audit nc close
                        $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
                        $email_subject = "Responsibility assigned for ".$fvf_main_form_name." has been closed by ".$audited_by."."; 
                        
                        $email_message = "";
                        $email_message .="<p>Dear ".$user_data->firstname."</p>";
                        $email_message .= "<p><strong>Submission Details</strong></p>";
                        $email_message .="<p>Form Name : ".$fvf_main_form_name."</p>";
                        $email_message .="<p>Closed By : ".$tasks_responsibility_user_name."</p>"; 
                    
                        $email = $user_data->email;
                        
                        $is_email_sent = $this->EmailModel->sendEmail($email,null,$email_subject,$email_message);
                        if($is_email_sent):
                            $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_form_audit_close","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
   
                }

            }
        }

        echo "Done";
     

     }*/


    

     // old
    // public function cronjobAuditPushNotify()
    // {   
    //     $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));//minutes
    //     $todate = date('Y-m-d H:i:s');

    //     $auditquery = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");

    //     $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();   //echo "<pre>"; print_r($audits); die;

    //     if(!$audits){
    //         echo "No data";
    //         return;
    //     }
   

    //     foreach ($audits as $key => $value) {
            
    //         $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id,fvf_main_form_name,assigned_users,module_id"); //echo "<pre>"; print_r($form_data); die;
    //         $form_data = $form_data ? $form_data[0] : array();    //echo "<pre>"; print_r($form_data); die;

    //         $form_assigned_users = explode(',', $form_data->assigned_users);

    //         if(!$form_assigned_users){
    //             continue;
    //         }


    //         $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name");
    //         $this->db->where_in("user_id",$form_assigned_users);
    //         $this->db->where("deleted_at","0000-00-00 00:00:00");
    //         $this->db->order_by("CASE WHEN user_id = '".$value->user_id."' THEN 1 ELSE 2 END, user_id");
    //         $userquery = $this->db->get("users");
    //         $users = $userquery->num_rows() > 0 ? $userquery->result() : array();  //echo "<pre>"; print_r($users); die;
            
    //         //get form_id and audit id 
    //         $fvf_main_audit_id = $value->fvf_main_audit_id;  
    //         $this->db->select("user_id,fvf_main_form_id,fvf_main_field_name,is_nc_marked,task_responsibility_id,task_target_date,task_status");
    //         $this->db->where("task_responsibility_id !=", 0);
    //         $this->db->where("deleted_at","0000-00-00 00:00:00");
    //         $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
    //         $auditquery = $this->db->get("form_via_form_main_audit_answers");
    //         $data_audit = $auditquery->num_rows() > 0 ? $auditquery->result() : array(); 
            
    //         $is_nc_marked = $data_audit[0]->is_nc_marked ? $data_audit[0]->is_nc_marked : '';   
    //         $fvf_main_form_id = $data_audit[0]->fvf_main_form_id ? $data_audit[0]->fvf_main_form_id : '';
    //         $task_target_date = $data_audit[0]->task_target_date ? $data_audit[0]->task_target_date : '';
    //         $task_status = $data_audit[0]->task_status ? $data_audit[0]->task_status : '';
            
    //         $fetch_main_form_name = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"*");
    //         $fetch_main_form_name = $fetch_main_form_name ? $fetch_main_form_name[0] : array();
    //         $fvf_main_form_name = $fetch_main_form_name->fvf_main_form_name; 

    //         $this->db->select("module_id,module_name,module_type");
    //         $this->db->where("module_id",$form_data->module_id);
    //         $modulequery = $this->db->get("modules");
    //         $data_modulequery = $modulequery->num_rows() > 0 ? $modulequery->result() : array(); 
    //         $module_type = $data_modulequery[0]->module_type ? $data_modulequery[0]->module_type : '';  

    //         $tasks_responsibility_user_details  = $this->Sitefunction->getIdWiseData("users","user_id",$data_audit[0]->task_responsibility_id);
    //         $user_nc_email = $tasks_responsibility_user_details->email ? $tasks_responsibility_user_details->email : "";
    //         //print_r($user_nc_email); die;
    //         $tasks_responsibility_user_name = $tasks_responsibility_user_details->firstname.' '.$tasks_responsibility_user_details->lastname;
    //         //echo $tasks_responsibility_user_name;
    //         if(!$users){
    //             continue;
    //         }
           
            
    //         //Form users as CC
    //         $main_form_users = $fetch_main_form_name->assigned_users;   
    //         $form_user_mailids = NULL;
    //         if($main_form_users):
    //             $ccquery = $this->db->query("SELECT GROUP_CONCAT(email) as form_users FROM users WHERE user_id IN (".$main_form_users.") AND deleted_at = '0000-00-00 00:00:00'");
    //             $form_user_mailids = $ccquery->num_rows() > 0 ? $ccquery->row()->form_users : NULL;
    //         endif;

    //         foreach($users as $user_data){
              
              
    //            $this->db->select("*");
    //            $this->db->where("user_id",$user_data->user_id);
    //            $companyquery = $this->db->get("users");
    //            $company_user = $companyquery->result();  
    //            $company_id = $company_user[0]->company_id;
    //            $audited_by = $users[0]->name;

    //             if($user_data && $user_data->is_push_notification){
                    
    //                 $subject = "Form via form : Form audited.";
    //                 $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

    //                 $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);
                    
    //                 // parameter added while sending notification
    //                 $data_parameter = array("module_id"=>$form_data->module_id, "audit_unique_id" => $fvf_main_audit_id, "module_type"=>$module_type, "form_id" => $form_data->fvf_main_form_id, "notification_type" => "mainform_audit_submitted" , "type" => "audit");
                    
    //                 //echo "<pre>"; print_r($data_parameter); die;
    //                 if($user_data->device_android){
    //                     $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
    //                     $this->NotificationModel->storeNotification($insert_noti);
    //                 }
    //                 if($user_data->device_iphone){
    //                     $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
    //                     $this->NotificationModel->storeNotification($insert_noti);
    //                 }
    //             }

    //             //send email notification for main form audit submit   nc
    //             //code was commented before 12Apr2023, uncommented by #vipin
    //             if($user_data->email && $user_data->is_email_notification && $is_nc_marked == 1 && $task_status == 1){
                       

    //                    $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;
    //                    $email = $user_nc_email;    
    //                    //$email = "subhanshu.sekhar@designx.in";
    
    //                    $email_subject = "Responsibility has been assigned for the submission of ".$fvf_main_form_name." by ".$audited_by.".";
                       
    //                    //send email notification for main form audit nc 
    //                    $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
    //                    $email_message= '';
    //                    $site_url = site_url();
    //                    $nc_email_data['fvf_main_form_name'] = $fvf_main_form_name;
    //                    $nc_email_data['submitted_by'] = $user_data->name;
    //                    $nc_email_data['tasks_responsibility_user_name'] = $tasks_responsibility_user_name;
    //                    $nc_email_data['task_target_date'] = $task_target_date;
    //                    $nc_email_data['fvf_main_audit_id'] = $fvf_main_audit_id;
    //                    $nc_email_data['site_url'] = $fvf_main_audit_id;
    //                    $email_message = $this->load->view('form_via_form/nc_email/nc_email', $nc_email_data, true); 
                       
    //                    $cc_users = $form_user_mailids ?? NULL;
                       
                
    //                    //$is_email_sent = $this->EmailModel->sendEmail($email,null,$email_subject,$email_message,$cc_users,null,null);  
    //                    //replace send email function  subhanshu
    //                    $is_email_sent = $this->EmailModel->newSendEmail($email,$email_subject,$email_message,$cc_users);
                       
    //                    //print_r($is_email_sent); die; 
    //                     if($is_email_sent):
    //                         $arg_lg = array("company_id"=>$company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_form_audit_nc","success_flag"=>1);
    //                         $this->EmailModel->storeEmailLog($arg_lg);
    //                     endif;
   
    //             }


    //             //send email notification for main form nc audit close
    //             if($user_data->email && $user_data->is_email_notification && $is_nc_marked == 1 && $task_status == 2){

    //                    $subject = "Form via form : Form audited.";
    //                    $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

    //                    //send email notification for main form audit nc close
    //                    $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
    //                    $email_subject = "Responsibility assigned for ".$fvf_main_form_name." has been closed by ".$audited_by."."; 
                        
    //                     $email_message = "";
    //                     $email_message .="<p>Dear, ".$tasks_responsibility_user_name."</p>";
    //                     $email_message .= "<p><strong> Submission Detail </strong></p>";
    //                     $email_message .="<p>Form Name : ".$fvf_main_form_name."</p>";
    //                     $email_message .="<p>Closed By : ".$user_data->name."</p>"; 
        
    //                     $email = $user_nc_email; 

    //                     $cc_users = $form_user_mailids ?? NULL;
                        
                
                        
    //                     //$is_email_sent = $this->EmailModel->sendEmail($email,null,$email_subject,$email_message,$cc_users,null,null); 
    //                     $is_email_sent = $this->EmailModel->newSendEmail($email,$email_subject,$email_message,$cc_users);

    //                     if($is_email_sent):
    //                         $arg_lg = array("company_id"=>$company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_task_form_audit_nc","success_flag"=>1);
    //                         $this->EmailModel->storeEmailLog($arg_lg);
    //                     endif;
   
   
    //             }

    //         }
    //     }

    //     echo "Done";
     

    //  }


    /*  Cronjon for mail and push notification
    *   
    *   This function is used for sending mail of nc to nc users and
    *   audited mail to email notification user only if email notification 
    *   is available,in case of main form.Also push notification send
    *   to assigned user of main form and its all sub form.
    *   In case of subform, audited mail send to auditor and nc mail send to  
    *   nc user.Also push notification is send to user related to sub form and
    *   main form.All notifications are sent only if notifications are enable for
    *   that user.
    *   
    *   Created By: Vipin
    *   Created On: 25 April 2023  
    *   Edited by : Kiran - 17-May-2023 : To send mail to Email answer type 
        answer value
    */
     public function cronjobAuditPushNotify()
    {   
        //get every minute data of main audit
        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));//minutes
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");
        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();   //echo "<pre>"; print_r($audits); die;
        // if(!$audits){
        //     echo "No data";
        //     // return;
        // }

        foreach ($audits as $key => $value) {
            // get auditor detail
            $auditor = $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name,company_id")->get_where('users',array('user_id' => $value->user_id))->row();
            $audited_by = $auditor->name;
            $company_id = $auditor->company_id;

            //get audit id 
            $fvf_main_audit_id = $value->fvf_main_audit_id;



            //get form details
            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_main_form_id, fvf_main_form_name, assigned_users, email_notification_users, module_id"); 
            $form_data = $form_data ? $form_data[0] : array();

            //get module details
            $this->db->select("module_id,module_name,module_type");
            $this->db->where("module_id",$form_data->module_id);
            $modulequery = $this->db->get("modules");
            $data_modulequery = $modulequery->num_rows() > 0 ? $modulequery->result() : array(); 
            $module_type = $data_modulequery[0]->module_type ? $data_modulequery[0]->module_type : '';
            

            // get users set for email notification for this form
            $checkUser = $form_data->email_notification_users ?? '';
            $fvf_main_form_name = $form_data->fvf_main_form_name ?? '';
            
            if(!empty($checkUser)){

                $userids = explode(",",$checkUser);
                //get list of email whoes email notification is enable
                $userslist = $this->db->select("group_concat(email) as email_list")->where(array('is_email_notification'=> '1'))->where_in('user_id',$userids)->get('users')->row();
                //check if email list not empty
               if(!empty($userslist->email_list)){
                    //set mail content
                    $url = site_url().'admin/formviaform/report/view/'.$value->fvf_main_audit_id.'?is_screen=audit';
                    $subject = "Audit Report";
                    $message = "Dear Sir/Ma'am, <br><br> Pls find the Last Audit Report Of ".$fvf_main_form_name." <br><br>";
                    $message .= '<p><a href="'.$url.'">Audit Report</a></p>';
                    $message.= "<p>Thanks !</p>";
                    //send Mail
                    $res = $this->EmailModel->sendEmailV($userslist->email_list,$subject,$message);
                }
            }
            //end of auditor mail


            //push notification to assigned user of form and relative sub form
            $assigned_user  = $form_data->assigned_users;
            $subform = $this->db->select("group_concat(assigned_users) as sub_form_assigned")->from('form_via_form_sub_forms')->where(array('fvf_main_form_id' =>$value->fvf_main_form_id,'deleted_at'=>'0000-00-00 00:00:00'))->get()->row();
            if(!empty($subform->sub_form_assigned)){
                if(empty($assigned_user)){
                    $assigned_user = $subform->sub_form_assigned;
                }
                else
                {
                    $assigned_user = $assigned_user.','.$subform->sub_form_assigned;
                }
            }
            $form_assigned_users = explode(',', $assigned_user);
            
            if(!empty($form_assigned_users)){
                $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name");
                $this->db->where_in("user_id",$form_assigned_users);
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $this->db->where("is_push_notification","1");
                $this->db->order_by("CASE WHEN user_id = '".$value->user_id."' THEN 1 ELSE 2 END, user_id");
                $userquery = $this->db->get("users");
                $users = $userquery->num_rows() > 0 ? $userquery->result() : array();  //echo "<pre>"; print_r($users); die;

                foreach($users as $user_data){

                    // $this->db->select("*");
                    // $this->db->where("user_id",$user_data->user_id);
                    // $companyquery = $this->db->get("users");
                    // $company_user = $companyquery->result();  
                    // $company_id = $company_user[0]->company_id;
                    // check if push notifccation enable
                    // if($user_data){
                        
                        $subject = "Form via form : Form audited.";
                        $message = $audited_by." has performed submission for ".$form_data->fvf_main_form_name;

                        $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$form_data->module_id);
                        
                        // parameter added while sending notification
                        $data_parameter = array("module_id"=>$form_data->module_id, "audit_unique_id" => $fvf_main_audit_id, "module_type"=>$module_type, "form_id" => $form_data->fvf_main_form_id, "notification_type" => "mainform_audit_submitted" , "type" => "audit");
                        
                        if($user_data->device_android){
                            $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                        if($user_data->device_iphone){
                            $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                    // }
                }
            }

            //end of push notification to assigned user of form and relative sub form
            
            //start of nc mail
            //get all nc raised this audit
            $this->db->select("user_id, fvf_main_form_id, fvf_main_field_name, is_nc_marked, task_responsibility_id, task_target_date, workflow_type, workflow_userids");
            $this->db->where("is_nc_marked", 1);
            $this->db->where("task_status", 1);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
            $auditquery = $this->db->get("form_via_form_main_audit_answers");
            $data_audit = $auditquery->num_rows() > 0 ? $auditquery->result() : array(); 
           

            foreach ($data_audit as $dvalue) {
                //get form id and target data
                $fvf_main_form_id = $dvalue->fvf_main_form_id ? $dvalue->fvf_main_form_id : '';
                $task_target_date = $dvalue->task_target_date ? $dvalue->task_target_date : '';

                //if there is any workflow users
                if($dvalue->workflow_type == '1'){
                    $task_resp = $dvalue->workflow_userids;
                }
                else
                {
                    $task_resp = $dvalue->task_responsibility_id;
                }
                
                $task_resp = explode(",",$task_resp);
                //list of user with enabled push notification 
                $task_resp_user = $this->db->select("group_concat(email) as email_list")->where(array('is_email_notification'=> '1'))->where_in('user_id',$task_resp)->get('users')->row();
                
                if(!empty($task_resp_user->email_list)){
                    //set mail data
                    $message = $audited_by." has performed submission for ".$fvf_main_form_name;
                    $email = $task_resp_user->email_list;

                    $email_subject = "Responsibility has been assigned for the submission of ".$fvf_main_form_name." by ".$audited_by.".";

                    //send email notification for main form audit nc 
                    $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
                    $email_message= '';
                    $site_url = site_url();
                    $nc_email_data['fvf_main_form_name'] = $fvf_main_form_name;
                    $nc_email_data['submitted_by'] = $auditor->name;
                    // $nc_email_data['tasks_responsibility_user_name'] = $tasks_responsibility_user_name;
                    $nc_email_data['task_target_date'] = $task_target_date;
                    $nc_email_data['fvf_main_audit_id'] = $fvf_main_audit_id;
                    $nc_email_data['site_url'] = $fvf_main_audit_id;
                    $email_message = $this->load->view('form_via_form/nc_email/nc_email_new', $nc_email_data, true); 
                    //send mail
                    $is_email_sent = $this->EmailModel->sendEmailV($email,$email_subject,$email_message);

                    if($is_email_sent):
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$form_data->module_id,"email_id"=>$email,"type"=>"mainform_task_form_audit_nc","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
                
            }
        }
        
        //============SUB FORM API STARTS =======================================//

        //get all auditedd data of subform
        $subauditquery = $this->db->query("SELECT * FROM form_via_form_sub_audits WHERE deleted_at = '0000-00-00 00:00:00' AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."'");
        $subaudits = $subauditquery->num_rows() > 0 ? $subauditquery->result() : array();   //echo "<pre>"; print_r($audits); die;
        if(!$subaudits){
            echo "No data";
            // return;
        }

        foreach ($subaudits as $key => $value) {
            //get audited detail
            $auditor = $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name,company_id")->get_where('users',array('user_id' => $value->user_id))->row();
            $audited_by = $auditor->name;
            $company_id = $auditor->company_id;

            //get main and sub audit id 
            $fvf_sub_audit_id = $value->fvf_sub_audit_id;
            $fvf_main_audit_id = $value->fvf_main_audit_id;
            //get form data
            $sub_form_data = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$value->fvf_sub_form_id,"deleted_at"=>'0000-00-00 00:00:00'),"fvf_sub_form_id,fvf_main_form_id, fvf_sub_form_name, assigned_users, module_id"); 
            $sub_form_data = $sub_form_data ? $sub_form_data[0] : array();
            
            $fvf_sub_form_name = $sub_form_data->fvf_sub_form_name ?? '';

            $this->db->select("module_id,module_name,module_type");
            $this->db->where("module_id",$sub_form_data->module_id);
            $modulequery = $this->db->get("modules");
            $data_modulequery = $modulequery->num_rows() > 0 ? $modulequery->result() : array(); 
            $module_type = $data_modulequery[0]->module_type ? $data_modulequery[0]->module_type : '';
            
            // auditor mail
            if(!empty($audited_by)){

                $userids = explode(",",$audited_by);
                $userslist = $this->db->select("group_concat(email) as email_list")->where(array('is_email_notification'=> '1'))->where_in('user_id',$userids)->get('users')->row();
               if(!empty($userslist->email_list)){
                    $url = site_url().'admin/formviaform/report/view/'.$value->fvf_main_audit_id.'?is_screen=audit';
                    $subject = "Audit Report";
                    $message = "Dear Sir/Ma'am, <br><br> Pls find the Last Audit Report Of ".$fvf_main_form_name." <br><br>";
                    $message .= '<p><a href="'.$url.'">Audit Report</a></p>';
                    $message.= "<p>Thanks !</p>";
                    $res = $this->EmailModel->sendEmailV($userslist->email_list,$subject,$message);
                }
            }
            //end of auditor mail

            //push notification to assigned user of form and relative sub form
            $assigned_user  = $sub_form_data->assigned_users;
            $mainform = $this->db->select("assigned_users")->from('form_via_form_main_forms')->where(array('fvf_main_form_id' =>$sub_form_data->fvf_main_form_id,'deleted_at'=>'0000-00-00 00:00:00'))->get()->row();
            if(!empty($mainform->assigned_users)){
                if(empty($assigned_user)){
                    $assigned_user = $mainform->assigned_users;
                }
                else
                {
                    $assigned_user = $assigned_user.','.$mainform->assigned_users;
                }
            }
            $form_assigned_users = explode(',', $assigned_user);

            if(!empty($form_assigned_users)){
                $this->db->select("user_id,email,device_android,device_iphone,is_push_notification,is_email_notification,CONCAT(firstname,' ',lastname) as name");
                $this->db->where_in("user_id",$form_assigned_users);
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $this->db->order_by("CASE WHEN user_id = '".$value->user_id."' THEN 1 ELSE 2 END, user_id");
                $userquery = $this->db->get("users");
                $users = $userquery->num_rows() > 0 ? $userquery->result() : array();  //echo "<pre>"; print_r($users); die;
                
                foreach($users as $user_data){

                    $this->db->select("*");
                    $this->db->where("user_id",$user_data->user_id);
                    $companyquery = $this->db->get("users");
                    $company_user = $companyquery->result();  
                    $company_id = $company_user[0]->company_id;

                    if($user_data && $user_data->is_push_notification){
                        
                        $subject = "Form via form : Form audited.";
                        $message = $audited_by." has performed submission for ".$sub_form_data->fvf_sub_form_name;

                        $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$sub_form_data->module_id);
                        
                        // parameter added while sending notification
                        $data_parameter = array("module_id"=>$sub_form_data->module_id, "audit_unique_id" => $fvf_sub_audit_id, "module_type"=>$module_type, "form_id" => $sub_form_data->fvf_sub_form_id, "notification_type" => "subform_audit_submitted" , "type" => "audit");
                        
                        if($user_data->device_android){
                            $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                        if($user_data->device_iphone){
                            $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
                            $this->NotificationModel->storeNotification($insert_noti);
                        }
                    }
                }
            }

            //end of push notification to assigned user of form and relative sub form
            
            //start of nc mail

              
            $this->db->select("user_id, fvf_sub_form_id, fvf_sub_field_name, is_nc_marked, task_responsibility_id, task_target_date");
            $this->db->where("is_nc_marked", 1);
            $this->db->where("task_responsibility_id != ", 0);
            $this->db->where("task_status", 1);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("fvf_sub_audit_id",$fvf_sub_audit_id);
            $subauditquery = $this->db->get("form_via_form_sub_audit_answers");
            $data_audit = $subauditquery->num_rows() > 0 ? $subauditquery->result() : array(); 
           

            foreach ($data_audit as $dvalue) {
                $fvf_sub_form_id = $dvalue->fvf_sub_form_id ? $dvalue->fvf_sub_form_id : '';
                $task_target_date = $dvalue->task_target_date ? $dvalue->task_target_date : '';
              
                $task_resp = $dvalue->task_responsibility_id;
                
                
                $task_resp = explode(",",$task_resp);
                $task_resp_user = $this->db->select("group_concat(email) as email_list")->where(array('is_email_notification'=> '1'))->where_in('user_id',$task_resp)->get('users')->row();
                // print_r($task_resp_user);
                // exit;
                if(!empty($task_resp_user->email_list)){
                    $message = $audited_by." has performed submission for ".$fvf_sub_form_name;
                    $email = $task_resp_user->email_list;

                    $email_subject = "Responsibility has been assigned for the submission of ".$fvf_sub_form_name." by ".$audited_by.".";

                    //send email notification for sub form audit nc 
                    $task_target_date = $task_target_date !='0000-00-00' ? $task_target_date : "";
                    $email_message= '';
                    $site_url = site_url();
                    $nc_email_data['fvf_sub_form_name'] = $fvf_sub_form_name;
                    $nc_email_data['submitted_by'] = $auditor->name;
                    // $nc_email_data['tasks_responsibility_user_name'] = $tasks_responsibility_user_name;
                    $nc_email_data['task_target_date'] = $task_target_date;
                    $nc_email_data['fvf_sub_audit_id'] = $fvf_sub_audit_id;
                    $nc_email_data['fvf_main_audit_id'] = $fvf_main_audit_id;
                    $nc_email_data['site_url'] = $fvf_sub_audit_id;
                    $nc_email_data['fvf_sub_form_id'] = $fvf_sub_form_id;
                    $nc_email_data['data'] = $nc_email_data;
                    $email_message = $this->load->view('form_via_form/nc_email/sub_form_nc_email', $nc_email_data, true); 
                    
                    $is_email_sent = $this->EmailModel->sendEmailV($email,$email_subject,$email_message);

                    if($is_email_sent):
                    $arg_lg = array("company_id"=>$company_id,"module_id"=>$sub_form_data->module_id,"email_id"=>$email,"type"=>"mainform_task_form_audit_nc","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
                
            }

        }

        // =======================END HERE======================================================//

        echo "Done";
     

     }

    /* ESG form hide question insert */
    /* @kiran@30-5-2023 Modified code and changed code to select questions module ID wise */
    public function hideQuestionInsertCron()
    {
        $module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        $auditquery = $this->db->query("SELECT fvf_main_audit_id,fvf_main_form_id,user_id,created_at FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE is_esg_form = 1 AND deleted_at = '0000-00-00 00:00:00' AND module_id = ".$module_id.") AND is_hide_inserted != 1");
        
        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();

        if(!$audits){
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach($audits as $audit){
            $hide_questions = $this->db->query("SELECT fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,esg_answer_formula,fvf_section_id,(SELECT fvf_section_name FROM form_via_form_main_sections WHERE fvf_section_id = form_via_form_main_fields.fvf_section_id) as fvf_section_name FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$audit->fvf_main_form_id."' AND is_hide_question = 1 AND deleted_at = '0000-00-00 00:00:00' ORDER BY order_sequence ASC");
            $hide_questions_result = $hide_questions->num_rows() > 0 ? $hide_questions->result() : "";
            foreach($hide_questions_result as $question){
                $answer_calculated = "";
                if($question->esg_answer_formula){
                    $arg = array("field_data"=>$question,"audit_data"=>$audit);
                    $answer_calculated = $this->calculateAnswer($arg);
                }
                
                $is_already = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_field_id"=>$question->fvf_main_field_id,"fvf_main_audit_id"=>$audit->fvf_main_audit_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_ans_id")[0] ?? "";
                if($is_already){
                    //$audit_up = array("answer"=>$answer_calculated);
                    //$this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_field_id",$is_already->fvf_main_ans_id,$audit_up);
                    $this->db->query("DELETE FROM form_via_form_main_audit_answers WHERE fvf_main_ans_id = ".$is_already->fvf_main_ans_id." AND fvf_main_audit_id = ".$audit->fvf_main_audit_id."");

                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfCombined($audit->fvf_main_audit_id,'application/controllers/admin/form_via_form/FormViaFormCronJobController.php > hideQuestionInsertCron');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined
                }
                
                $insert_ar = array(
                    "user_id"=>$audit->user_id,
                    "fvf_main_form_id"=>$audit->fvf_main_form_id,
                    "fvf_main_audit_id"=>$audit->fvf_main_audit_id,
                    "fvf_main_field_id"=>$question->fvf_main_field_id,
                    "fvf_main_field_name"=>$question->fvf_main_field_name,
                    "fvf_main_field_type"=>$question->fvf_main_field_type,
                    "answer"=>$answer_calculated,
                    "answer_image"=>"",
                    "answer_remark"=>"",
                    "fvf_main_field_option_id"=>0,
                    "is_nc_marked"=>0,
                    "nc_remark"=>"",
                    "fvf_section_id"=>$question->fvf_section_id,
                    "fvf_section_name"=>$question->fvf_section_name,
                    "is_value"=>NULL,
                    "is_rnc"=>0,
                    "is_improvement"=>0,
                    "answer_number_value"=>null,
                    "is_hide_question"=>1,
                    "created_at"=>$audit->created_at,
                );
                $audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);
            }

            $audit_up = array("is_hide_inserted"=>1);
            $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$audit->fvf_main_audit_id,$audit_up);

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($audit->fvf_main_audit_id,'application/controllers/admin/form_via_form/FormViaFormCronJobController.php > hideQuestionInsertCron');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }

        redirect($_SERVER['HTTP_REFERER']);
    }
    function calculateAnswer($arg){
        
        $field_data = $arg['field_data'];
        $audit_data = $arg['audit_data'];
        $esg_answer_formula_new = $field_data->esg_answer_formula;

        $pttn='@([()-/+\*])@';
        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new ), -1, PREG_SPLIT_DELIM_CAPTURE );

        foreach($formula_split as $fsplit)  
        {
            if(strpos($fsplit, "}") !=true){
                continue;
            }

            $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
            $formula_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$fsplit_1,"deleted_at"=>"0000-00-00 00:00:00"),"esg_answer_formula,fvf_main_field_id,is_hide_question")[0] ?? "";
            $q_formula = $this->db->query("SELECT SUM(answer) as answer_formula,fvf_main_field_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$fsplit_1."' AND fvf_main_audit_id = '".$audit_data->fvf_main_audit_id."' AND deleted_at = '0000-00-00 00:00:00'");
            $formula_ans = $q_formula->num_rows() > 0 ? $q_formula->row()->answer_formula : "";
            $esg_answer_formula_new = str_replace($fsplit,$formula_ans,$esg_answer_formula_new);

        }

        if(!$esg_answer_formula_new):
            return '';
        endif;
        
        try {
            $mathCls = new Math();
            $answer_new = $mathCls->evaluate($esg_answer_formula_new);
            if(is_nan($answer_new) != true && is_infinite($answer_new) !=true):
                $final_ans =  $answer_new;
            endif;
        }catch (Exception $e) {
            //
        }catch (Error $e) {
            //
        }
        
        return $final_ans ?? '';
    }
    
    /*public function hideQuestionYearlyInsert1()
    {
        $company_id = $this->session->userdata('company_data')['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
        //$form_q = $this->db->query("SELECT fvf_main_form_id,module_id FROM form_via_form_main_forms WHERE is_esg_form = 1 AND deleted_at = '0000-00-00 00:00:00' AND module_id IN (SELECT module_id FROM modules WHERE deleted_at = '0000-00-00 00:00:00' AND company_id = ".$company_id.")");
        $form_q = $this->db->query("SELECT fvf_main_form_id,module_id FROM form_via_form_main_forms WHERE is_esg_form = 1 AND deleted_at = '0000-00-00 00:00:00' AND module_id IN (SELECT module_id FROM modules WHERE deleted_at = '0000-00-00 00:00:00' AND company_id = ".$company_id.") AND module_id = ".$module_id."");
        $form_data = $form_q->num_rows() > 0 ? $form_q->row() : "";

        if(!$form_data){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        $questions_query = $this->db->query("SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$form_data->fvf_main_form_id." AND is_hide_question != 1 AND deleted_at = '0000-00-00 00:00:00' ORDER BY order_sequence ASC");
        
        // $questions_query = $this->db->query("SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN(4956,4958,4959,4964,4966,4967,4984,4985,7513,7517,7844,7848,8150) AND is_hide_question != 1 AND deleted_at = '0000-00-00 00:00:00' ORDER BY order_sequence ASC");
        $questions = $questions_query->num_rows() > 0 ? $questions_query->result() : array();

        $areas_q = $this->db->query("SELECT department_id as area_id,department_name as area_name FROM departments WHERE deleted_at = '0000-00-00 00:00:00' AND status = 0 AND FIND_IN_SET('".$form_data->module_id."',area_modules)");
        $areas = $questions_query->num_rows() > 0 ? $areas_q->result() : array();

        if(!$areas || !$questions){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        //$this->load->model('FormViaFormAggregatorModel');
        //$years = $this->FormViaFormAggregatorModel->yearAry();

        $year_new = array();
        for($i = date("Y")-5; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        $years = $year_new;
        
        //Remove all entries of table and add fresh entries
        //$this->db->query("TRUNCATE form_via_form_report_esg_yearly");//commented 28-112

        foreach($questions as $question){

            foreach($areas as $area){
                
                foreach($years as $year){
                    
                    $year_ex = explode('-',$year);
                    $year_ex[0] = $year_ex[0]."-04-01";
                    $year_ex[1] = $year_ex[1]."-03-31";
                    
                    $year_filter = " AND ( DATE(proxy_date) >= '".$year_ex[0]."' AND DATE(proxy_date) <= '".$year_ex[1]."' )";
                    $answer_q = $this->db->query("SELECT SUM(answer) as answer FROM form_via_form_main_audit_answers WHERE deleted_at = '0000-00-00 00:00:00' AND fvf_main_field_id = '".$question->fvf_main_field_id."' AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND area_id = '".$area->area_id."' ".$year_filter.")");
                    $answer_res = $answer_q->num_rows() > 0 ? $answer_q->row() : '';

                    if(!$answer_res && $answer_res->answer == 0){
                        continue;
                    }
                    
                    $insert_ar = array(
                        "area_id"=>$area->area_id,
                        "question_id"=>$question->fvf_main_field_id,
                        "company_id"=>$company_id,
                        "fy_year"=>$year,
                        "answer_year"=>$answer_res->answer,
                        "created_at"=>CURRENT_DATETIME
                    );

                    $checkexits = $this->Sitefunction->fetchData("form_via_form_report_esg_yearly",array("question_id"=>$question->fvf_main_field_id,"fy_year"=>$year,"area_id"=>$area->area_id),"id")[0] ?? "";
                    if($checkexits):
                        $update_ar = array("answer_year"=>$answer_res->answer);
                        $this->Sitefunction->updateData("form_via_form_report_esg_yearly","id",$checkexits->id,$update_ar);
                    else:
                        $this->Sitefunction->insertData("form_via_form_report_esg_yearly",$insert_ar);
                    endif;

                }
            }
        }
        
        redirect($_SERVER['HTTP_REFERER']);
    }*/

    //@kiran@23082023 - ESG-complied report yearly data-insert
    public function hideQuestionYearlyInsert()
    {
        $company_id = $this->session->userdata('company_data')['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $form_query = "
            SELECT ffmf.fvf_main_form_id, fvmf.fvf_main_field_id
            FROM form_via_form_main_forms ffmf
            JOIN form_via_form_main_fields fvmf ON ffmf.fvf_main_form_id = fvmf.fvf_main_form_id
            WHERE ffmf.is_esg_form = 1
                AND ffmf.deleted_at = '0000-00-00 00:00:00'
                AND ffmf.module_id = ?
                AND fvmf.is_hide_question != 1
                AND fvmf.deleted_at = '0000-00-00 00:00:00'
            ORDER BY fvmf.order_sequence ASC
        ";

        $form_data = $this->db->query($form_query, [$module_id])->result();

        if (empty($form_data)) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $areas_query = "SELECT department_id as area_id, department_name as area_name
            FROM departments
            WHERE deleted_at = '0000-00-00 00:00:00' AND status = 0 AND FIND_IN_SET(?, area_modules)";
        $areas = $this->db->query($areas_query, [$module_id])->result();

        if (empty($areas)) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $year_new = [];
        for ($i = date("Y") - 5; $i <= date("Y"); $i++) {
            $plusyear = $i + 1;
            $year_new[$i . "-" . $plusyear] = $i . "-" . $plusyear;
            /*if ($i == '2018') {
                break;
            }*/
        }
        $years = $year_new;

        $insert_data = [];
        foreach ($form_data as $row) {
            foreach ($areas as $area) {
                foreach ($years as $year) {
                    
                    $year_ex = explode('-', $year);
                    $start_date = $year_ex[0] . "-04-01";
                    $end_date = $year_ex[1] . "-03-31";

                    $query = "SELECT SUM(CASE WHEN CAST(fmaa.answer AS DECIMAL(10,2)) = fmaa.answer THEN CAST(fmaa.answer AS DECIMAL(10,2)) ELSE 0 END) as  total_answer
                        FROM form_via_form_main_audit_answers AS fmaa
                        JOIN form_via_form_main_audits AS fmma ON fmaa.fvf_main_audit_id = fmma.fvf_main_audit_id
                        WHERE fmaa.deleted_at = '0000-00-00 00:00:00'
                            AND fmaa.fvf_main_field_id = ?
                            AND fmma.deleted_at = '0000-00-00 00:00:00'
                            AND fmma.area_id = ?
                            AND fmma.proxy_date >= ?
                            AND fmma.proxy_date <= ?";
                    $answer_q = $this->db->query($query, [$row->fvf_main_field_id, $area->area_id, $start_date, $end_date]);
                    $answer_res = $answer_q->row();

                    if(!$answer_res || $answer_res->total_answer === '')continue;

                    $existing_entry = $this->db->get_where("form_via_form_report_esg_yearly", ["area_id" => $area->area_id,"question_id" => $row->fvf_main_field_id,"fy_year" => $year
                    ])->row();

                    if ($existing_entry) {
                        // Update existing entry
                        $this->db->where("id", $existing_entry->id);
                        $this->db->update("form_via_form_report_esg_yearly", [
                            "answer_year" => $answer_res->total_answer
                        ]);
                        //echo "Update - ".$existing_entry->id."<br>";
                    } else {
                        // Add to the batch insert data array
                        $insert_data[] = [
                            "area_id" => $area->area_id,
                            "question_id" => $row->fvf_main_field_id,
                            "company_id" => $company_id,
                            "fy_year" => $year,
                            "answer_year" => $answer_res->total_answer,
                            "created_at" => CURRENT_DATETIME
                        ];
                    }
                }
            }
        }
        
        // Batch insert data
        if (!empty($insert_data)) {
            $this->db->insert_batch("form_via_form_report_esg_yearly", $insert_data);
        }

        redirect($_SERVER['HTTP_REFERER']);
    }

    /* end */

    public function cronjobMailApprovers(){

        $fromdate = date('Y-m-d H:i:s', strtotime('-30 minutes'));
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT fvf_main_audit_id,module_id,area_id,created_at,proxy_date,fvf_main_form_id,(SELECT CONCAT(firstname, ' ',lastname) FROM users WHERE user_id = form_via_form_main_audits.user_id) as audited_by FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND created_at >= '".$fromdate."' AND created_at <=  '".$todate."' AND area_id > 0");
        
        $audits = $auditquery->num_rows() > 0 ? $auditquery->result() : array();

        if(!$audits){
            return;
        }
        
        foreach ($audits as $key => $value) {

            $already_approved = $this->Sitefunction->fetchData("form_via_form_audit_approvers",array("audit_id"=>$value->fvf_main_audit_id,"approval_stage"=>1),"id")[0] ?? "";
            if($already_approved){
                continue;
            }

            $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$value->module_id,"deleted_at"=>"0000-00-00 00:00:00"),"module_id,is_hierarchical_approval")[0] ?? "";
            if(!$module_data){
                continue;
            }

            $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_form_id,module_id,fvf_main_form_name")[0] ?? "";
            if(!$form_data){
                continue;
            }
            
            $approve_stage_check = "";
            if(!$module_data->is_hierarchical_approval){
                $approve_stage_check = " AND approval_sequence IS NULL";
            }
            $check_area = $this->db->query("SELECT user_id FROM user_areas WHERE area_id = '".$value->area_id."' ".$approve_stage_check." AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver' AND FIND_IN_SET(".$value->module_id.",user_modules))");
            $approvers = $check_area->num_rows() > 0 ? $check_area->result() : "";
            if(!$approvers){
                continue;
            }
            
            foreach($approvers as $apr_user){

                $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$apr_user->user_id,"deleted_at"=>"0000-00-00 00:00:00"),"CONCAT(firstname, ' ',lastname) as name,user_id,email,is_email_notification,is_push_notification,device_iphone,device_android,company_id")[0] ?? "";
                if(!$user_data){
                    continue;
                }

                if($user_data && $user_data->is_push_notification){

                    $subject = "Form via form : Form audited.";
                    $message = $value->audited_by." has performed ".$form_data->fvf_main_form_name." audit for your approval";

                    $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_audit_submitted","module_id"=>$value->module_id);

                    if($user_data->device_android){
                        $this->NotificationModel->Android($user_data->device_android,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                    if($user_data->device_iphone){
                        $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                        $this->NotificationModel->storeNotification($insert_noti);
                    }
                }
                
                if($user_data->email && $user_data->is_email_notification){
                    $subject = 'Form via form : Audit for approval';
                    $message_email = "<p><strong>".$form_data->fvf_main_form_name." Audit Approval</strong></p>";
                    $message_email .="<p>Dear ".$user_data->name."</p>";
                    $message_email .= $value->audited_by." has submitted ".$form_data->fvf_main_form_name." audit for your approval.";
                    $message_email .="<p>Form name : <strong>".$form_data->fvf_main_form_name."</strong></p>";
                    $message_email .="<p>Audit Date : ".$value->created_at."</p>";
                    
                    //$closurelink = site_url()."admin/web/formviaform/main/auditedform/detail/".$value->fvf_main_audit_id."?mid=".$form_data->module_id."&is_approvedetail=yes";
                    //$message_email .="<p>Approval link : <a href=".$closurelink.">".$closurelink."</a></p>";

                    $email = $user_data->email;
                    
                    //$is_email_sent = $this->EmailModel->sendEmail($email,null,$subject,$message_email);
                    //To Do : replace sendEmail function to newSendEmail (email format issue)
                      $is_email_sent = $this->EmailModel->newSendEmail($email,$subject,$message_email); 

                    if($is_email_sent):
                        $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$form_data->module_id,"email_id"=>$user_data->email,"type"=>"mainform_audit_submitted","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
            }
        }

        echo "Notified successfully.";
    }

    //Schedule Remainder
    public function cronjobScheduleRemainingAudit()
    {
        $date = date('Y-m-d');

        $uquery = $this->db->query("SELECT user_id,email,is_email_notification,CONCAT(firstname,' ',lastname) as name,is_push_notification,device_iphone,device_android,company_id FROM users WHERE deleted_at = '0000-00-00 00:00:00' AND user_status = 0");
        $users = $uquery->num_rows() > 0 ? $uquery->result() : array();
        if(!$users){
            return;
        }
        
        $this->load->model('FormViaFormReportModel');
        
        foreach($users as $user_data){
            
            $mysquery = $this->db->query("SELECT *,(CASE WHEN (fvf_schedule_frequency = 'Monthly') THEN 'MONTH' WHEN (fvf_schedule_frequency = 'Weekly') THEN 'WEEK' WHEN (fvf_schedule_frequency = 'Daily') THEN 'DAY' WHEN (fvf_schedule_frequency = 'Custom') THEN 'DAY' END) as frequency FROM form_via_form_schedules WHERE deleted_at = '0000-00-00 00:00:00' AND ('".$date."' BETWEEN fvf_schedule_startdate AND fvf_schedule_enddate) AND FIND_IN_SET(".$user_data->user_id.",fvf_schedule_users)");
            $myschedules = $mysquery->num_rows() > 0 ? $mysquery->result() : array();
            if(!$myschedules){
                continue;
            }

            $total_schedule = array();
            $audited_schedule = array();

            foreach($myschedules as $schedule){

                $start_date = date('Y-m-01', strtotime($date));
                $end_date = date('Y-m-t', strtotime($date));
                $frequency_days = $schedule->fvf_schedule_frequency == "Custom" ? $schedule->fvf_schedule_frequency_days : 1;
                $array_date = array("start_date"=>$start_date,"end_date"=>$end_date,"frequency"=>$schedule->frequency,"frequency_days"=>$frequency_days,"frequency_value"=>$schedule->fvf_schedule_frequency);
                $schedule_dates = $this->FormViaFormReportModel->findDateRangeBetweenDates($array_date);
                if(!$schedule_dates){
                    continue;
                }
                
                foreach($schedule_dates as $sdate){
                    $audit_check =  $this->db->query("SELECT `fvf_main_audit_id`, `created_at`, `user_id` FROM `form_via_form_main_audits` WHERE DATE(created_at) BETWEEN '".$sdate->start_date."' AND '".$sdate->end_date."' AND `fvf_main_form_id` = '".$schedule->fvf_main_form_id."' AND `fvf_schedule_id` = '".$schedule->fvf_schedule_id."' AND user_id = '".$user_data->user_id."'");
                    $audit_data = $audit_check->num_rows() > 0 ? $audit_check->row() : "";
                    if($audit_data){
                        $audited_schedule[] = 1;
                    }
                    $total_schedule[] = 1;
                }
            }
            
            if($user_data->is_email_notification && $user_data->email){
                $total_schedule_count = count($total_schedule);
                $audited_schedule_count = count($audited_schedule);
                $subject = "Form via form : Schedule remaining audit remainder.";
                $message = "";
                $message .="<p>Dear ".$user_data->name."</p>";
                $message .="<p>This is a reminder that you have below audits to perform this month</p>";
                $message .="<p><strong>Scheduled Audit</strong> : ".$total_schedule_count."</p>";
                $message .="<p><strong>Audit Done</strong>: ".$audited_schedule_count."</p>";
                $email = $user_data->email;
                
  
                //$is_email_sent = $this->EmailModel->sendEmail($email,null,$subject,$message); 

                //To Do : replace sendEmail function to newSendEmail (email format issue)
                $is_email_sent = $this->EmailModel->newSendEmail($email,$subject,$message); 
                


                if($is_email_sent):
                    $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$myschedules[0]->module_id,"email_id"=>$user_data->email,"type"=>"schedule_audit_remainder","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                endif;
            }

            if($user_data->is_push_notification){
                $subject = "Form via form : Schedule remaining audit remainder.";
                $message = $user_data->name." You have done ".$audited_schedule_count." submission out ".$total_schedule_count." planned.";
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$subject,"message"=>$message,"type"=>"schedule_audit_remainder","module_id"=>$myschedules[0]->module_id ?? "");
                if($user_data->device_android){
                    $this->NotificationModel->Android($user_data->device_android,$message);
                    $this->NotificationModel->storeNotification($insert_noti);
                }
                if($user_data->device_iphone){
                    $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                    $this->NotificationModel->storeNotification($insert_noti);
                }
            }
        }
    }

    public function ncMail(){
        //get all nc raised in last 5 minutes
        $date =  date('Y-m-d H:i:s',strtotime('-5 minute'));
        $tasks = $this->db->select('*,ans.created_at as cresa')
        ->join('form_via_form_main_fields AS mf','mf.fvf_main_field_id = ans.fvf_main_field_id')
        ->where(array('is_nc_marked' =>1, 'task_status' => 1,  'mf.deleted_at' => '0000-00-00 00:00:00', 'task_responsibility_id !=' => '0','ans.created_at >' => "$date"))
        ->order_by('ans.fvf_main_audit_id','ASC')
        ->get('form_via_form_main_audit_answers ans');
        if($tasks->num_rows() > 0){
            $form_arr = array();
            $result = $tasks->result();
            foreach ($result as $key => $value) {
                // ceck if pdf of audit id already created
                if(!in_array($value->fvf_main_audit_id, $form_arr)){
                    $form_arr[] = $value->fvf_main_audit_id;
                    $pdf = $this->makePDFAudit($value->fvf_main_audit_id);
                    $pdf_a[$value->fvf_main_audit_id] = $pdf;
                }
                $user_mail = $value->fvfmain_optionworkflow_ncusers;
                if(!empty($value->fvfmain_optionworkflow_ncusers)){
                    $user_mail = $value->fvfmain_optionworkflow_ncusers.','.$value->task_responsibility_id;
                }
                else
                {
                    $user_mail = $value->task_responsibility_id;   
                }
                //get list of users to mail 
                $ccquery = $this->db->query("SELECT GROUP_CONCAT(email) as form_users FROM users WHERE user_id IN (".$user_mail.") AND is_email_notification = '1' AND deleted_at = '0000-00-00 00:00:00'")->row();
                if(!empty($ccquery->form_users)){
                    $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,module_id,cronjob_ncremainder_time");
                    $task_target_date = $value->task_target_date !='0000-00-00' ? $value->task_target_date : "";
                        // $task_target_date = $value->task_target_date !='0000-00-00' ? $value->task_target_date : date('Y-m-d');
                    $subject = "Submission Details";
                    // $message = "Hello,
                    // <br><br>
                    // Please find the attached details of your latest submission.";
                    $message =  $this->load->view('form_via_form/main/cron/nc_mail',array(),true);
                    ob_clean();
                    //create pdf
                    $this->load->library('pdf');
                    $dompdf = new Dompdf\Dompdf();
                    $dompdf->loadHtml($pdf_a[$value->fvf_main_audit_id]);
                    $dompdf->setPaper('A4');
                    $dompdf->render();
                    $output = $dompdf->output();
                    $filename = 'form.pdf';
                    $email = $ccquery->form_users;
                    //sent mail
                    $is_email_sent = $this->EmailModel->sendEmailNew($email,null,$subject,$message,null,$output,'pdf',null,null,$filename);
                    if($is_email_sent):
                        // $arg_lg = array("company_id"=>$form_data->company_id,"module_id"=>$form_data->module_id,"email_id"=>$email,"type"=>"nc_raised","success_flag"=>1);
                        // $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
            }
        }
    }
    // cronjob to monitor user upto 3 level of nc marked answer #vipin@04Apr2023
    public function ncMailEscalation(){
        // get date of last 30 days
        $date =  date('Y-m-d H:i:s',strtotime('-30 days'));
        $current_date =  date('Y-m-d H:i:s');
        //get data of nc marked answer 
        $tasks = $this->db->select('*,ans.created_at as cresa,TIME_FORMAT(TIMEDIFF("'.$current_date.'",task_assigned_at),"%H") AS DATEDIFF')
        ->join('form_via_form_main_fields AS mf','mf.fvf_main_field_id = ans.fvf_main_field_id')
        ->join('form_via_form_main_forms AS mform','mform.fvf_main_form_id = ans.fvf_main_form_id')
        ->where(array('is_nc_marked' =>1, 'task_status' => 1,  'mf.deleted_at' => '0000-00-00 00:00:00', 'task_responsibility_id !=' => '0','mform.fvf_nc_monitor_users_time >' => '0','ans.created_at >' => "$date"),false)
        ->having('DATEDIFF > mform.fvf_nc_monitor_users_time')
        ->order_by('ans.fvf_main_audit_id','ASC')
        ->group_by('ans.fvf_main_audit_id')
        ->get('form_via_form_main_audit_answers ans');
        $access_level_mail = 0;
        if($tasks->num_rows() > 0){
            $audit_arr = array();
            $result = $tasks->result();
            foreach ($result as $key => $value) {
                //check if audit pdf already created
                if(!in_array($value->fvf_main_audit_id, $audit_arr)){
                    $audit_arr[] = $value->fvf_main_audit_id;
                    $pdf = $this->makePDFAudit($value->fvf_main_audit_id);
                    $pdf_a[$value->fvf_main_audit_id] = $pdf;
                }
                //get audit info
                $audit_main_data = $this->db->get_where('form_via_form_main_audits',array('fvf_main_audit_id' => $value->fvf_main_audit_id))->row();
                //check on which level mail already sent
                $already_sent = $audit_main_data->nc_level_monitor_mail;
                
                //get nc raised time
                $pending_time = $value->DATEDIFF;
                //interval of mail to send user to next level
                $interval = $value->fvf_nc_monitor_users_time;
                $escalation_level = (int)($pending_time/$interval);
                $main_user_mail = $value->task_responsibility_id;
                $user_mail = '';
                if($escalation_level >= 1){
                    $access_level_mail = 1;
                    if($already_sent < 1){
                        $user_mail = $value->fvf_nc_monitor_users_level_1;
                    }
                    if($escalation_level >= 2){
                        $access_level_mail = 2;
                        if($already_sent < 2){
                            if(!empty($user_mail)){
                                $user_mail = $user_mail.','.$value->fvf_nc_monitor_users_level_2;
                            }
                            else
                            {
                                $user_mail = $value->fvf_nc_monitor_users_level_2;
                            }
                        }
                        if($escalation_level >= 3){
                            $access_level_mail = 3;
                            if($already_sent < 3){
                                if(!empty($user_mail)){
                                    $user_mail = $user_mail.','.$value->fvf_nc_monitor_users_level_3;
                                }
                                else
                                {
                                    $user_mail = $value->fvf_nc_monitor_users_level_3;
                                }
                            }
                        }
                    }
                }
                $ccquery = array();
                // if there is any mail escalation id met
                if(!empty($user_mail)){
                    $user_mail = $main_user_mail.','.$user_mail;
                    $ccquery = $this->db->query("SELECT GROUP_CONCAT(email) as form_users FROM users WHERE user_id IN (".$user_mail.") AND is_email_notification = '1' AND deleted_at = '0000-00-00 00:00:00'")->row();
                }
               // check if mail users is found
                if(!empty($ccquery->form_users)){
                    // $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,module_id,cronjob_ncremainder_time");
                    $task_target_date = $value->task_target_date !='0000-00-00' ? $value->task_target_date : "";
                    $subject = "NC Escalation";
                    // get mail subject
                    $message =  $this->load->view('form_via_form/main/cron/nc_mail',array(),true);
                    ob_clean();
                    //create pdf
                    $this->load->library('pdf');
                    $dompdf = new Dompdf\Dompdf();
                    $dompdf->loadHtml($pdf_a[$value->fvf_main_audit_id]);
                    $dompdf->setPaper('A4');
                    $dompdf->render();
                    $output = $dompdf->output();
                    $filename = 'form.pdf';
                    //user of mail list
                    $email = $ccquery->form_users;
                    $is_email_sent = $this->EmailModel->sendEmailNew($email,null,$subject,$message,null,$output,'pdf',null,null,$filename);  
                    if($is_email_sent):
                        $this->db->update('form_via_form_main_audits',array('nc_level_monitor_mail' => $access_level_mail),array('fvf_main_audit_id' => $value->fvf_main_audit_id));
                    endif;
                }
            }
        }
    }

    // overdue reminder #vipin@06Apr2023
    public function overdueReminder(){
        //get all schuduled audit done in last 5 minutes
        $date =  date('Y-m-d H:i:s',strtotime('-5 minute'));
        $tasks = $this->db->select('*')
        ->where(array('fvf_schedule_id !=' => 0 ,'created_at >' => "$date", 'deleted_at' => '0000-00-00 00:00:00'))
        ->get('form_via_form_main_audits');
       
        if($tasks->num_rows() > 0){
            $form_arr = array();
            $result = $tasks->result();
            foreach ($result as $key => $value) {
                // check if pdf of audit id already created
                if(!in_array($value->fvf_main_audit_id, $form_arr)){
                    $form_arr[] = $value->fvf_main_audit_id;
                    $pdf = $this->makePDFAudit($value->fvf_main_audit_id);
                    $pdf_a[$value->fvf_main_audit_id] = $pdf;
                }
                //check if schedule is set
                $fvf_schedule_id = $value->fvf_schedule_id;
                if($fvf_schedule_id){
                    $schedule_data = $this->db->join('tbl_shift as ts','fs.shift_id = ts.shift_id')
                    ->get_where('form_via_form_schedules as fs',array('fvf_schedule_id' => $fvf_schedule_id,'fs.deleted_at' => '0000-00-00 00:00:00','ts.deleted_at' => '0000-00-00 00:00:00', 'fs.shift_id !=' => 0,'is_overdue_reminder' => '1'))->row();
                    //if overdue reminder set
                    if(empty($schedule_data)){
                        continue;
                    }
                    $current_time = strtotime(date('H:i:s'));echo '<br>';
                    $expected_time =  strtotime($schedule_data->end_time);
                    // is task overdue
                    if($current_time > $expected_time){
                        $mailUserId = $schedule_data->fvf_overdue_reminder_users;
                        // if users set to overdue reminder
                        if(!empty($mailUserId)){
                            $mail_user = $this->db->query("SELECT GROUP_CONCAT(email) as form_users FROM users WHERE user_id IN (".$mailUserId.") AND is_email_notification = '1' AND deleted_at = '0000-00-00 00:00:00'")->row();
                            $message = 'Hi,<br><br>
                            This is an Overdue Reminder for the task assigned below.
                            As it was closed after the scheduled time.';
                            $subject = 'Overdue Reminder';

                            $this->load->library('pdf');
                            $dompdf = new Dompdf\Dompdf();
                            $dompdf->loadHtml($pdf_a[$value->fvf_main_audit_id]);
                            $dompdf->setPaper('A4');
                            $dompdf->render();
                            $output = $dompdf->output();
                            $filename = 'form.pdf';
                            //user of mail list
                            $email = $mail_user->form_users;
                            $is_email_sent = $this->EmailModel->sendEmailNew($email,null,$subject,$message,null,$output,'pdf',null,null,$filename);  
                            exit;
                        }
                    }
                }
            }
        }
    }



    public function makePDFAudit($audit_id)
    {
        $audit_data = $this->db->order_by('fvf_section_id','ASC')->get_where('form_via_form_main_audit_answers',array('fvf_main_audit_id' => $audit_id))->result();
        $pdf = '';
        $pdf = '<p><center><img src="'.site_url().'/assets/image_used/logo_name.png" height= 100px></center></p>';
        $section_id = 0;
        foreach ($audit_data as $audit) {
            $multiimage = '';
            if($audit->fvf_main_field_type == 'MultipleImage'){
                $images = explode(',',$audit->answer);
                foreach ($images as $image) {
                    $img_url = $this->ImageUpload->getAnswerImageUrl($image,$audit->created_at);
                    if($img_url):
                        $multiimage .= '<img src="'.$img_url.'" height= 100px>';
                    endif;
                }
                $audit->answer = '';
            }
            if(!empty($audit->answer_image)){
                $img_url = $this->ImageUpload->getAnswerImageUrl($audit->answer_image,$audit->created_at);
                if($img_url):
                    $multiimage .= '<img src="'.$img_url.'" height= 100px>';
                endif;
            }
            // $audit_data;
            if($audit->fvf_section_id !=$section_id)
            {
                $section_id =  $audit->fvf_section_id;
                $pdf .= '<h1 style="margin-bottom:-5px"><center><strong>'.$audit->fvf_section_name.'</strong><center></h1><hr>';
                  
            }
            $pdf .= '<p style="margin-bottom:-12px"><strong>Question Name :</strong> '.$audit->fvf_main_field_name.'</p>
            <p><strong>Answer :</strong> '.$audit->answer.' </p>';
            if(!empty($multiimage)){
                $pdf .= '<br><p>'.$multiimage.'</p>';
            }
        }
        return $pdf;
    }
    


     public function newSendEmail($email,$email_subject,$email_message,$cc_users){

         $mail = new PHPMailer(true);

                $mail->isSMTP();                                            
                    $mail->Host       = EMAIL_HOST;                    
                    $mail->SMTPAuth   = true;                             
                    $mail->Username   = EMAIL_USERNAME;                
                    $mail->Password   = EMAIL_PASSWORD;  
                    $mail->SMTPSecure = EMAIL_ENCRYPTION;                           
                    $mail->Port       = EMAIL_PORT;   

                    //Recipients
                    $mail->setFrom(EMAIL_FROM_ADDRESS, EMAIL_FROM_NAME);
                    $mail->addAddress($email);
                    $mail->addCC($cc_users);

                    //Content
                    $mail->isHTML(true);         
                    $mail->Subject = $email_subject;
                    $mail->Body    = $email_message;
                    if($mail->send()){
                        return true;
                    }else{
                        return false;
                    }
     }
}

?>