<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FormViaFormNotificationController extends CI_Controller {

    public function __construct(){
        parent::__construct();
    }

    /*
        Controller Created by @kiran-designx@5-6-2023
        -> This controller used to send notification to users based on
        audit submission , task raise , task close , approval notify via cronjob
    */

    public function auditPushNotification(){

        //http://localhost/dfos/cronjob/formviaform/audit-push-notify
        //Every 1 minutes
        /*
        ----------- Audit Notitication --------
        -> Mainform submission send push to Mainform users , subform users , secondary form users
        -> Subform or Secondary form submission send push to This sub/secondary form , Linked mainform
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');
        $arg_adt = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($arg_adt);

        if(empty($audits)){
            return false;
        }

        foreach($audits as $audit_data):

            //@kiran@15092023//Anupam Rasayan India Ltd.
            if($audit_data->company_id == 170)return false;//Disable mail

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            //@kiran@27072023 - Send audit push to only auditor
            $audit_data->form_users = $audit_data->user_id;

            //This condition true when formtype is subform OR secondaryform
            if($audit_data->is_formtype != 1):
                $subq = $this->db->query("SELECT assigned_users as users FROM form_via_form_main_forms WHERE fvf_main_form_id = ".$audit_data->linked_main_form." AND deleted_at = '0000-00-00 00:00:00'");
                if($subq->num_rows() > 0):
                    $sub_users = $subq->row()->users;
                    $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                endif;
            else:
                $subq = $this->db->query("SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00' 
                    UNION ALL
                    SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_main_forms WHERE linked_main_form = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00'");
                if($subq->num_rows() > 0):
                    $sub_users = $subq->result()[0]->users;
                    $secondary_users = $subq->result()[1]->users;
                    //$audit_data->form_users = $audit_data->form_users.",".$sub_users.",".$secondary_users;
                    //@kiran@10102023 - Ceat notify issue
                    if($sub_users):
                        $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                    endif;
                    if($secondary_users):
                        $audit_data->form_users = $audit_data->form_users.",".$secondary_users;
                    endif;
                endif;
            endif;

            //Unique users
            $form_users_ex = is_string($audit_data->form_users) ? array_filter(array_unique(explode(',', $audit_data->form_users))) : [];
            if(empty($form_users_ex)):
                continue;
            endif;

            //Get users to send notification
            $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone");
            $this->db->where_in("user_id",$form_users_ex);
            $this->db->where("is_push_notification",1);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("(device_iphone !='' OR device_android !='')");
            $userq = $this->db->get("users");
            $form_users_list = $userq->num_rows() > 0 ? $userq->result() : false;
            
            foreach($form_users_list as $user_data):

                //@kiran@20072023
                $argn = array("template_id"=>1,"module_id"=>$audit_data->module_id,"contentvar"=>array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name));
                $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
                $title = $templateData->subject;
                if(!$templateData->subject):
                    $title = $audit_data->audited_by." has performed submission for ".$audit_data->form_name;
                endif;

                $message = $title;
                $notification_type = $audit_data->is_formtype == 2 ? 'subform_audit_submitted' : 'mainform_audit_submitted';
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$title,"message"=>$message,"type"=>$notification_type,"module_id"=>$audit_data->module_id);
                if($user_data->device_android):
                    $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($user_data->device_iphone):
                    $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endforeach;
        endforeach;
    }

    public function auditMailNotification(){
        
        //http://localhost/dfos/cronjob/formviaform/audit-mail-notify
        //Every 5 minutes
        /*
        ----------- Audit Mail Notitication --------
        -> Mainform submission send mail to Mainform users , subform users , secondary form users
        -> Subform or Secondary form submission send mail to This sub/secondary form , Linked mainform
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        $arg_adt = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($arg_adt);

        if(empty($audits)){
            return false;
        }
        
        foreach($audits as $audit_data):

            //@kiran@15092023//Anupam Rasayan India Ltd.
            if($audit_data->company_id == 170)return false;//Disable mail

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            //@kiran@27072023 - Send audit mail to only auditor
            $audit_data->form_users = $audit_data->user_id;

            /*@kiran@03082023 - Twilio text-message*/
            $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$audit_data->module_id),"is_message_alert")[0] ?? false;
            if($module_data->is_message_alert == 1):
                $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"User"),"fvf_main_field_option_id")[0] ?? false;
                if($answer_data->fvf_main_field_option_id):
                    $mobileNumber = $this->Sitefunction->fetchData("users",array("user_id"=>$answer_data->fvf_main_field_option_id),"mobile_number")[0]->mobile_number ?? false;
                    if($mobileNumber):
                        $cleanedNumber = preg_replace('/[^0-9]/', '', $mobileNumber);
                        if(strlen($cleanedNumber) === 10):
                            $this->Sitefunction->send_text_message_countryapi($cleanedNumber);
                        endif;
                    endif;
                endif;
            endif;
            /*end@text-message*/
            
            //This condition true when formtype is subform OR secondaryform
            if($audit_data->is_formtype != 1):
                $subq = $this->db->query("SELECT assigned_users as users FROM form_via_form_main_forms WHERE fvf_main_form_id = ".$audit_data->linked_main_form." AND deleted_at = '0000-00-00 00:00:00'");
                if($subq->num_rows() > 0):
                    $sub_users = $subq->row()->users;
                    $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                endif;
            else:
                $subq = $this->db->query("SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00' 
                    UNION ALL
                    SELECT GROUP_CONCAT(assigned_users) as sub_users FROM form_via_form_main_forms WHERE linked_main_form = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00'");
                if($subq->num_rows() > 0):
                    $sub_users = $subq->result()[0]->users;
                    $secondary_users = $subq->result()[1]->users;
                    //$audit_data->form_users = $audit_data->form_users.",".$sub_users.",".$secondary_users;
                    //@kiran@10102023 - ceat mail issue
                    if($sub_users):
                        $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                    endif;
                    if($secondary_users):
                        $audit_data->form_users = $audit_data->form_users.",".$secondary_users;
                    endif;
                endif;
            endif;

            //Email Notification users
            if(isset($audit_data->email_notification_users) && $audit_data->email_notification_users):
                $audit_data->form_users = $audit_data->form_users.",".$audit_data->email_notification_users;
            endif;

            //Unique users
            $form_users_ex = is_string($audit_data->form_users) ? array_filter(array_unique(explode(',', $audit_data->form_users))) : [];
            if(empty($form_users_ex)):
                continue;
            endif;

            //Get users to send notification
            $this->db->select("GROUP_CONCAT(email) as email_ids");
            $this->db->where_in("user_id",$form_users_ex);
            $this->db->where("is_email_notification",1);
            $this->db->where("email !=",'');
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $userq = $this->db->get("users");
            $email_ids =  $userq->row()->email_ids ? $userq->row()->email_ids : '';

            //Send mail to Email answer type answer
            if($audit_data->open_url_status == 1):
                $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
                $audit_data->audited_by = $email_answerdata->answer;
            endif;
            //@kiran@04122023
            if($audit_data->open_url_status !=1 && !$audit_data->is_secondary):
                $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
            endif;
            //end
            if($audit_data->is_secondary && $audit_data->linked_mainaudit_id):
                $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->linked_mainaudit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
                $audit_data->audited_by = $audit_data->audited_by." (".$auditor_data->email.")";
            endif;
            //End

            if(!$email_ids)continue;
            

            //@kiran@20072023
            $argn = array("template_id"=>1,"module_id"=>$audit_data->module_id,"type"=>"mail","contentvar"=>array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name));
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $subject = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;
            
            if(!$templateData->content):
                $subject = $audit_data->audited_by." has performed submission for ".$audit_data->form_name;
                $message ="<p>Dear Sir</p>";
                $message .="<p>Please find attached the details of the submitted audit.</p>";
            endif;

            //PDF attachment
            $pdfoutput = $this->generateAuditDetailPDF($audit_data);
            $attachment_name = "Audit Report.pdf";

            $arg_mail = (object) array("email"=>$email_ids,"subject"=>$subject,"message"=>$message,"attachment"=>$pdfoutput,"attachment_name"=>$attachment_name,"attachment_type"=>"pdf","cc"=>$cc_mailds);
            $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
            if($is_email_sent):
                $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$email_ids,"type"=>"mainform_audit_submitted","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;

        endforeach;
    }
    
    public function auditTaskRaiseNotification(){

        //http://localhost/dfos/cronjob/formviaform/audit-task-raise-notify
        //Every 1 minutes
        
        /*  -> Send push notification to task responsible user 
            -> Send push notification to task raised user
            -> Send mail notification to task responsible user
            -> Send mail notification to task workflow users
            -> Send mail notification to task raised user as CC 
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');
        $arg_adt = (object) array("fromdate"=>$fromdate,"todate"=>$todate,"is_task"=>1);
        $audits = $this->getAuditsNotify($arg_adt);

        if(empty($audits)){
            return false;
        }

        foreach($audits as $audit_data):

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            if($audit_data->is_formtype != 2):
                $taskq = $this->db->query("SELECT user_id, fvf_main_field_name as question_name, is_nc_marked, task_responsibility_id,workflow_userids, task_target_date,nc_remark,answer,'1' as is_formtype FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$audit_data->audit_id." AND is_nc_marked = 1");
                $tasks = $taskq->num_rows() > 0 ? $taskq->result() : "";
            else:
                $taskq = $this->db->query("SELECT user_id, fvf_sub_form_id, fvf_sub_field_name, is_nc_marked, task_responsibility_id, task_target_date,nc_remark,answer,'2' as is_formtype FROM form_via_form_sub_audit_answers WHERE fvf_sub_audit_id = ".$audit_data->audit_id." AND is_nc_marked = 1");
                $tasks = $taskq->num_rows() > 0 ? $taskq->result() : "";
            endif;

            $task_user_ids = [];

            //@kiran@20072023
            $argn = array("template_id"=>2,"module_id"=>$audit_data->module_id,"type"=>"mail","contentvar"=>array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name));
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $subject = $templateData->subject;
            $title = $templateData->subject;
            $cc_mailds = $templateData->cc_mailds;

            foreach($tasks as $task):
                
                $task_user_this = [$task->task_responsibility_id];
                if ($task->workflow_userids):
                    array_push($task_user_this, ...explode(',', $task->workflow_userids));
                endif;
                $task_user_ids = array_merge($task_user_ids, $task_user_this);

                $this->db->select("GROUP_CONCAT(email) as email_ids");
                $this->db->where_in("user_id",$task_user_this);
                $this->db->where("is_email_notification",1);
                $this->db->where("email !=",'');
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $userq = $this->db->get("users");
                $email_ids = $userq->num_rows() > 0 ? $userq->row()->email_ids : false;
                if(!$email_ids)continue;
                
                if(!$templateData->subject):
                    $subject = $auditor_data->name." assigned a task to you for ".$audit_data->form_name;
                endif;

                //@kiran@20072023
                $argn['contentvar'] = array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name,"date"=>$audit_data->created_at,"question_name"=>$task->question_name,"answer"=>$task->answer,"target_date"=>$task->task_target_date,"task_remark"=>$task->nc_remark);
                $templateTaskData = $this->NotificationModel->dynamicNotifyTemplate($argn);
                $message = $templateTaskData->content;

                if(!$templateTaskData):
                    $data_tmpt['task'] = $task;
                    $data_tmpt['audit_data'] = $audit_data;
                    $task_template = $this->load->view("form_via_form/emailtemplate/audit_task_raised",$data_tmpt,true);
                    $message = $task_template;
                endif;

                $cc_mailds = $cc_mailds ? $cc_mailds.",".$auditor_data->email : $auditor_data->email;
                $arg_mail = (object) array("email"=>$email_ids,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
                if($is_email_sent):
                    $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$email_ids,"type"=>"nc_raised","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                endif;

            endforeach;

            $task_user_ids = is_array($task_user_ids) ? array_unique(array_filter($task_user_ids)) : [];
            if(empty($task_user_ids)):
                continue;
            endif;

            $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone");
            $this->db->where_in("user_id",$task_user_ids);
            $this->db->where("is_push_notification",1);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("(device_iphone !='' OR device_android !='')");
            $userq = $this->db->get("users");
            $task_users_data = $userq->num_rows() > 0 ? $userq->result() : false;

            foreach($task_users_data as $user_data):

                if(!$templateData->subject):
                    $title = $auditor_data->name." assigned a task to you for ".$audit_data->form_name;
                endif;

                $message = $title;
                $notification_type = 'nc_raised';

                $notification_parameters = json_encode(array("fvf_main_form_id"=>$audit_data->form_id,"fvf_main_audit_id"=>$audit_data->audit_id,"module_id"=>$audit_data->module_id));
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$title,"message"=>$message,"type"=>$notification_type,"module_id"=>$audit_data->module_id,"notification_parameters"=>$notification_parameters);

                if($user_data->device_android):
                    $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($user_data->device_iphone):
                    $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endforeach;

        endforeach;
    }

    public function auditApprovalNotification(){
        
        //http://localhost/dfos/cronjob/formviaform/audit-approver-notify
        //Every 5 minutes
        /*  
            -> Send push notification to area_id approver 
            -> Send push notification to checksheet approver if not area_id
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        $arg_adt = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($arg_adt);

        if(empty($audits)){
            return false;
        }

        foreach($audits as $audit_data):
            if(!$audit_data->area_id && !$audit_data->approver_users):
                continue;
            endif;
            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;
            $approver_users_ids = $audit_data->approver_users;
            if($audit_data->area_id > 0):
                $check_area = $this->db->query("SELECT GROUP_CONCAT(user_id) as area_approvers FROM user_areas WHERE area_id = ".$audit_data->area_id."");
                $approver_users_ids = $check_area->num_rows() > 0 ? $check_area->row()->area_approvers : "";
            endif;
            
            $approver_users_ids_ex = is_string($approver_users_ids) ?  array_filter(array_unique(explode(',',$approver_users_ids))) : [];
            if(empty($approver_users_ids_ex)):
                continue;
            endif;

            
            //Get users to send notification/mail
            $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone,is_email_notification,is_push_notification,email");
            $this->db->where_in("user_id",$approver_users_ids_ex);
            $this->db->where("user_type","Approver");
            $this->db->where("user_status",0);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $userq = $this->db->get("users");
            $users_list = $userq->num_rows() > 0 ? $userq->result() : false;
            $email_ids = array();

            //@kiran@21072023
            $argn = array("template_id"=>4,"module_id"=>$audit_data->module_id,"type"=>"mail","contentvar"=>array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name));
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $subject = $templateData->subject;
            $title = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;

            foreach($users_list as $user_data):
                if($user_data->is_email_notification && $user_data->email):
                    $email_ids[] = $user_data->email;
                endif;
                if(!$user_data->is_push_notification && ( !$user_data->device_android || !$user_data->device_iphone)):
                    continue;
                endif;
                
                if(!$templateData->subject):
                    $title = $audit_data->form_name." has submitted by ".$audit_data->audited_by." for your approval";
                endif;

                $notification_message = $title;
                $notification_type = $audit_data->is_formtype == 2 ? 'audit_approval' : 'audit_approval';
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$title,"message"=>$notification_message,"type"=>$notification_type,"module_id"=>$audit_data->module_id);
                if($user_data->device_android):
                    $this->NotificationModel->Android($user_data->device_android,$title, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($user_data->device_iphone):
                    $this->NotificationModel->Iphone($user_data->device_iphone,$title, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endforeach;
                        
            /* Send Mail to approver */
            if(empty($email_ids)){
                continue;
            }
            $email_ids_im = is_array($email_ids) ? implode(',', array_filter($email_ids)) : '';
            //Send mail

            if(!$templateData->content):
                $subject = $audit_data->form_name." has submitted by ".$audit_data->audited_by." for your approval";
                $message ="<p>Dear Sir</p>";
                $message .="<p>Please find attached details of the audit submission for your approval</p>";
            endif;
            //PDF attachment
            $pdfoutput = $this->generateAuditDetailPDF($audit_data);
            $attachment_name = "Audit Report.pdf";
            $arg_mail = (object) array("email"=>$email_ids_im,"subject"=>$subject,"message"=>$message,"attachment"=>$pdfoutput,"attachment_name"=>$attachment_name,"attachment_type"=>"pdf","cc"=>$cc_mailds ? $cc_mailds : NULL);
            $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
            if($is_email_sent):
                $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$email_ids_im,"type"=>"audit_approval","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
            /* end */
        endforeach;
    }

    public function auditApprovalActionNotification(){

        /* https://devn.dfos.co/app/cronjob/formviaform/audit-auditor-approval-notify : Every 1 minutes
        */
        /*
        - Send notification to audits table approver_id
        - Send notification to auditor
        */
        
        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');

        $auditquery = $this->db->query("SELECT adt.approved_at,adt.approve_status,adt.approver_id,adt.approver_remark,fm.company_id,adt.module_id,adt.fvf_main_audit_id as audit_id,adt.user_id,adt.fvf_main_form_id as form_id,adt.created_at,fm.is_secondary,fm.linked_main_form,fm.fvf_main_form_name as form_name,CASE WHEN fm.is_secondary = 1 THEN '3' ELSE '1' END as is_formtype FROM form_via_form_main_audits adt 
            JOIN
            form_via_form_main_forms fm ON 
            adt.fvf_main_form_id = fm.fvf_main_form_id
            JOIN
            modules md ON 
            md.module_id = adt.module_id
            WHERE adt.deleted_at = '0000-00-00 00:00:00' 
            AND adt.is_draft_save = 0 and md.notification_status = '1' AND adt.approved_at >= '".$fromdate."' AND adt.approved_at <=  '".$todate."' AND adt.approve_status > 0 AND adt.approver_id > 0");
        if(!$auditquery->num_rows() > 0){
            return false;
        }
        $audits = $auditquery->result();

        foreach($audits as $audit_data):
            
            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            $approver_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->approver_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->approved_by_name = $approver_data->name;

            $approve_status_name = $audit_data->approve_status == 1 ? 'Approved' : 'Rejected';

            //@kiran@21072023
            $argn = array("template_id"=>5,"module_id"=>$audit_data->module_id,"type"=>"mail","contentvar"=>array("approver_name"=>$approver_data->name,"approve_status"=>$approve_status_name,"form_name"=>$audit_data->form_name,"date"=>$audit_data->created_at,"audited_by"=>$audit_data->audited_by,"approver_remark"=>$audit_data->approver_remark,"approved_at"=>$audit_data->approve_at));
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $subject = $templateData->subject;
            $title = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;

            if(!$templateData->subject):
                $title = $approver_data->name." has just ".strtolower($approve_status_name)." the audit submitted by you";
            endif;

            if($auditor_data->is_push_notification):
                $insert_noti = array("sender_id"=>$approver_data->user_id,"receiver_id"=>$auditor_data->user_id,"subject"=>$title,"message"=>$title,"type"=>"mainform_audit_approved","module_id"=>$audit_data->module_id);
                if($auditor_data->device_android):
                    $this->NotificationModel->Android($auditor_data->device_android,$title, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($auditor_data->device_iphone):
                    $this->NotificationModel->Iphone($auditor_data->device_iphone,$title, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endif;

            if($approver_data->is_push_notification):
                $title_ap = "You have ".$approve_status_name." audit submitted by ".$auditor_data->name;
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$approver_data->user_id,"subject"=>$title_ap,"message"=>$title_ap,"type"=>"mainform_audit_approved","module_id"=>$audit_data->module_id);
                if($approver_data->device_android):
                    $this->NotificationModel->Android($approver_data->device_android,$title_ap, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($approver_data->device_iphone):
                    $this->NotificationModel->Iphone($approver_data->device_iphone,$title_ap, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endif;

            if($auditor_data->is_email_notification):
                $subject = $title;
                if(!$templateData->content):
                    $data_tmpt['auditor_data'] = $auditor_data;
                    $data_tmpt['audit_data'] = $audit_data;
                    $data_tmpt['approver_data'] = $approver_data;
                    $data_tmpt['approve_status_name'] = $approve_status_name;
                    $approval_template = $this->load->view("form_via_form/emailtemplate/audit_approval",$data_tmpt,true);
                    $message = $approval_template;
                endif;
                $cc_mailds = $cc_mailds ? $approver_data->email.",".$cc_mailds : $approver_data->email;
                $arg_mail = (object) array("email"=>$auditor_data->email,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
                if($is_email_sent):
                    $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$auditor_data->email,"type"=>"mainform_audit_approved","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                endif;
            endif;
        endforeach;
    }

    public function auditTaskCloseNotification(){
        //http://localhost/dfos/cronjob/formviaform/audit-task-close-notify
        //Every 1 minutes
        /*  -> Send push notification to auditor
            -> Send push notification to task closing user
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');
        $audits = array();
        $auditquery = $this->db->query("SELECT ans.fvf_main_audit_id as audit_id,ans.user_id,ans.created_at,ans.answer,ans.fvf_main_field_name as question_name,ans.task_completion_date,ans.task_target_date,ans.task_responsibility_id,ans.task_completion_image,ans.task_remark,fm.fvf_main_form_name as form_name,CASE WHEN fm.is_secondary = 1 THEN '3' ELSE '1' END as is_formtype FROM form_via_form_main_audit_answers as ans JOIN  form_via_form_main_forms fm ON ans.fvf_main_form_id = fm.fvf_main_form_id JOIN modules md ON md.module_id = fm.module_id WHERE is_nc_marked = 1  and md.notification_status = '1' AND ans.deleted_at = '0000-00-00 00:00:00' AND ans.task_completion_at >= '".$fromdate."' AND ans.task_completion_at <=  '".$todate."'");
        if($auditquery->num_rows() > 0){
            $audits = $auditquery->result();
        }
        $auditSubquery = $this->db->query("SELECT ans.fvf_sub_audit_id as audit_id,ans.user_id,ans.answer,ans.created_at,ans.fvf_sub_field_name as question_name,ans.task_completion_date,ans.task_target_date,ans.task_responsibility_id,ans.task_completion_image,ans.task_remark,fm.fvf_sub_form_name as form_name,'2' as is_formtype FROM form_via_form_sub_audit_answers as ans JOIN  form_via_form_sub_forms fm ON ans.fvf_sub_form_id = fm.fvf_sub_form_id JOIN modules md ON md.module_id = fm.module_id WHERE is_nc_marked = 1  and md.notification_status = '1' AND ans.deleted_at = '0000-00-00 00:00:00' AND ans.task_completion_at >= '".$fromdate."' AND ans.task_completion_at <=  '".$todate."'");
        if($auditSubquery->num_rows() > 0){
            $audits_sub = $auditSubquery->result();
            $audits = array_merge($audits, $audits_sub);
        }
        if(empty($audits)){
            return false;
        }

        foreach($audits as $audit_data):

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            $taskuser_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->task_responsibility_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->task_closed_by = $taskuser_data->name;
            $audit_data->task_closed_by_email = $taskuser_data->email;

            $task_status_name = 'Completed';

            $task_completion_image_url = "";
            if($audit_data->task_completion_image):
                $task_completion_image_url = site_url()."uploads/form_via_form/task_images/".$audit_data->task_completion_image;
            endif;

            //@kiran@21072023
            $argn = array("template_id"=>3,"module_id"=>$audit_data->module_id,"type"=>"mail","contentvar"=>array("taskuser_name"=>$taskuser_data->name,"task_status"=>$task_status_name,"form_name"=>$audit_data->form_name,"date"=>$audit_data->created_at,"question_name"=>$audit_data->question_name,"answer"=>$audit_data->answer,"audited_by"=>$audit_data->audited_by,"task_closedby"=>$audit_data->task_closed_by,"task_completion_image"=>$task_completion_image_url,"task_remark"=>$audit_data->task_remark,"target_date"=>$audit_data->task_target_date));
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $subject = $templateData->subject;
            $title_auditor = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;

            if(!$templateData->subject):
                $title_auditor = $taskuser_data->name." has just ".strtolower($task_status_name)." the task assigned by you";
            endif;

            $title_taskuser = "You have has just ".strtolower($task_status_name)." the task assigned ".$auditor_data->name;

            if($auditor_data->is_push_notification):
                $insert_noti = array("sender_id"=>$taskuser_data->user_id,"receiver_id"=>$auditor_data->user_id,"subject"=>$title_auditor,"message"=>$title_auditor,"type"=>"nc_closed","module_id"=>$audit_data->module_id);
                if($auditor_data->device_android):
                    $this->NotificationModel->Android($auditor_data->device_android,$title_auditor, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($auditor_data->device_iphone):
                    $this->NotificationModel->Iphone($auditor_data->device_iphone,$title_auditor, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endif;
            if($taskuser_data->is_push_notification):
                $insert_noti = array("sender_id"=>1,"receiver_id"=>$taskuser_data->user_id,"subject"=>$title_taskuser,"message"=>$title_taskuser,"type"=>"task_closed","module_id"=>$audit_data->module_id);
                if($taskuser_data->device_android):
                    $this->NotificationModel->Android($taskuser_data->device_android,$title_taskuser, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
                if($taskuser_data->device_iphone):
                    $this->NotificationModel->Iphone($taskuser_data->device_iphone,$title_taskuser, $data_parameter);
                    $this->NotificationModel->storeNotification($insert_noti);
                endif;
            endif;

            //@kiran@101023 - Send mail to Open-url audit email answer type email-id
            $auditDataNew = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$audit_data->audit_id),"open_url_status")[0] ?? "";
            $open_url_email = false;
            if($auditDataNew->open_url_status == 1){
                $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? false;
                if($answer_data->answer):
                    $open_url_email = $answer_data->answer;
                    $auditor_data->email = $auditor_data->is_email_notification ? $auditor_data->email.",".$open_url_email : $open_url_email;
                endif;
            }
            //End Open-url mail
            
            if($auditor_data->is_email_notification || $open_url_email):
                
                $subject = $title_auditor;

                if(!$templateData->content):
                    $data_tmpt['audit_data'] = $audit_data;
                    $data_tmpt['task_status_name'] = $task_status_name;
                    $data_tmpt['subject'] = $subject;
                    $approval_template = $this->load->view("form_via_form/emailtemplate/audit_task_closed",$data_tmpt,true);
                    $message = $approval_template;
                endif;

                $cc_mailds = $cc_mailds ? $taskuser_data->email.",".$cc_mailds : $taskuser_data->email;
                $arg_mail = (object) array("email"=>$auditor_data->email,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
                if($is_email_sent):
                    $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$auditor_data->email,"type"=>"nc_closed","success_flag"=>1);
                    $this->EmailModel->storeEmailLog($arg_lg);
                endif;
            endif;

        endforeach;
    }

    public function auditNotifyIcon(){
        
        //cronjob/formviaform/audit-mail-notify-icon
        //Every 5 minutes
        /* ->  Send notification to user assigned against notification icon */
        
        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        $arg_adt = (object) array("fromdate"=>$fromdate,"todate"=>$todate,"is_onlymain"=>1);
        $audits = $this->getAuditsNotify($arg_adt);

        if(empty($audits)){
            return false;
        }

        foreach($audits as $audit_data):
            
            $form_id = $audit_data->form_id;
            $form_type = $audit_data->is_formtype;

            $this->db->select("id,left_form_id,left_form_type,question_id,answer_value,operator,unique_id,connector_id,if_block_users");
            $this->db->where("left_form_id",$form_id);
            $this->db->where("left_form_type",$form_type);
            $this->db->where("right_form_type",4);//Notification
            $res = $this->db->get("form_via_form_if_blocks");
            if ($res->num_rows() === 0){
                continue;
            }
            $notifyConditions = $res->result();
            $conditionGroup = [];
            foreach ($notifyConditions as $item) {
                $conditionGroup[$item->unique_id][] = $item;
            }
            
            $conditionMatch = false;
            $conditionMatchUsers = false;
            foreach ($conditionGroup as $conditionArray) :
                $isOrCondition = false;
                $isAndCondition = false;
                $isUniqueMatched = [];
                $orConditionsQuery = "";

                $is_first_or = $conditionArray[1]->operator == 'OR' ?? false;
                $is_first_and = $conditionArray[1]->operator == 'AND' ?? false;

                foreach ($conditionArray as $keyC => $condition) {
                    if ($condition->operator == 'OR' || $is_first_or == true) {
                        $isOrCondition = true;
                        $orConditionsQuery .= "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.") OR ";
                    }
                    if ($condition->operator == 'AND' || count($conditionArray) == 1 || $is_first_and == true) {
                        $isAndCondition = true;
                        $conditionQuery = "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.")";
                        $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$audit_data->audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$conditionQuery)->num_rows() > 0;
                        if($isMatchedQ):
                            $isUniqueMatched[] = true;
                        endif;
                    }
                }
                if ($isOrCondition && $orConditionsQuery) {
                    $orConditionsQuery = rtrim($orConditionsQuery, ' OR ');
                    $orConditionsQuery = '(' . $orConditionsQuery . ')';
                    $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$audit_data->audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$orConditionsQuery)->num_rows() > 0;
                    if($isMatchedQ):
                        $isUniqueMatched[] = true;
                    endif;
                }

                if($isOrCondition && count($isUniqueMatched) > 0):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                elseif($isAndCondition && count($isUniqueMatched) == count($conditionArray)):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                elseif(!$isAndCondition && !$isOrCondition && count($isUniqueMatched) > 0):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                endif;
            endforeach;

            if(!$conditionMatch):
                continue;
            endif;

            $nodeContData = $this->Sitefunction->fetchData("form_via_form_node_connector",array("fvf_node_connector_id"=>$conditionData->connector_id),"node1,node2,left_node_id")[0] ?? "";
            $nodeData = $this->Sitefunction->fetchData("form_via_form_node_connector",array("node1"=>$nodeContData->node2,"left_node_id"=>$nodeContData->left_node_id),"notification_user,notification_name,notification_question")[0] ?? "";
            $notification_users = $conditionData->if_block_users ? $conditionData->if_block_users : $nodeData->notification_user;
            $conditionMatchUsers = is_string($notification_users) ? array_filter(explode(',',$notification_users)) : [];

            $this->db->select("GROUP_CONCAT(email) as email_ids");
            $this->db->where_in("user_id",$conditionMatchUsers);
            $this->db->where("is_email_notification",1);
            $this->db->where("email !=",'');
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $userq = $this->db->get("users");
            if(!$userq->num_rows() > 0){
                continue;
            }
            $email_ids = $userq->row()->email_ids;
            
            if(!$email_ids)continue;

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            //@kiran@20072023
            $argn = array("template_id"=>6,"module_id"=>$audit_data->module_id,"type"=>"mail");
            $templateData = $this->NotificationModel->dynamicNotifyTemplate($argn);
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;

            //PDF attachment
            $subject = $nodeData->notification_name ? $nodeData->notification_name : 'Mail Notify';
            if(!$templateData->content):
                $message ="<p>Dear Sir</p>";
                $message .="<p>Please find attached details of the audit submission</p>";
            endif;

            //$audit_data->selected_question_ids = $nodeData->notification_question ? array_filter(explode(',',$nodeData->notification_question)) : NULL;
            $audit_data->selected_question_ids = is_string($nodeData->notification_question) ? array_filter(explode(',', $nodeData->notification_question)) : [];
            $pdfoutput = $this->generateAuditDetailPDF($audit_data);
            $attachment_name = "Notification Audit Report.pdf";
            $arg_mail = (object) array("email"=>$email_ids,"subject"=>$subject,"message"=>$message,"attachment"=>$pdfoutput,"attachment_name"=>$attachment_name,"attachment_type"=>"pdf","cc"=>$cc_mailds ? $cc_mailds : NULL);
            $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
            if($is_email_sent):
                $arg_lg = array("company_id"=>$audit_data->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$email_ids,"type"=>"notify_icon_mail","success_flag"=>1);
                $this->EmailModel->storeEmailLog($arg_lg);
            endif;
        endforeach;
    }

    //@kiran@11102023 - Delay-notify Secondary-form
    public function auditDelayNotify() 
    {
        // List forms with delayNode
        // Get previous form of delayNode secondary form
        // Get all audits done within 1 one day for the previous form
        // Check if the delayNode form is audited or not for all previous form-audits
        // If it is audited, then no need to check anything
        // If the form is not audited and the time difference between the previous form-audit time and the current time is greater than the delayNode notification_timing, send a delay-notification to the user.
        //Notification Frequency: Check if there is any alert sent to the user for the given audit_id. If yes, then compare the last sent time with the current time and ensure that the hour difference matches.

        $this->db->select("nd.*,fm.fvf_main_form_name,fm.assigned_users");
        $this->db->from("form_via_form_node_connector nd");
        $this->db->join("form_via_form_main_forms fm", "nd.left_node_id = fm.fvf_main_form_id");
        $this->db->join("modules md", "md.module_id = fm.module_id");
        $this->db->where("fm.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("md.notification_status", "1");
        $this->db->where("nd.nodeName", 'delayNotify');
        $this->db->where("nd.notification_timing >",0);
        $this->db->where("nd.notification_name !=",'');
        $res = $this->db->get();
        
        if (!$res->num_rows() > 0) {
            return false;
        }

        $delayForms = $res->result();

        foreach ($delayForms as $nodeData) {

            $leftFormData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("node2" => $nodeData->node1, "fvf_main_form_id" => $nodeData->fvf_main_form_id), "left_node_id,node1")[0] ?? "";
            if (!$leftFormData) continue;

            $days = ceil($nodeData->notification_timing / 24);
            $fromdate = date('Y-m-d', strtotime('-{$days} days'));
            $todate = date('Y-m-d');
            $audits = $this->db->query("SELECT fvf_main_audit_id,module_id,fvf_main_form_id,created_at,updated_at,linked_mainaudit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = {$leftFormData->left_node_id} AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND DATE(updated_at) BETWEEN '{$fromdate}' AND '{$todate}' ")->result();
            if (empty($audits)) continue;

            $notify_users = $nodeData->notification_user ? $nodeData->notification_user : $nodeData->assigned_users;
            $user_ids = is_string($notify_users) ? array_filter(explode(',', $notify_users)) : [];
            if (!$user_ids) continue;

            $this->db->select("user_id,email,device_android,device_iphone,CONCAT(firstname,' ',lastname) as name,is_push_notification,is_email_notification");
            $this->db->where_in("user_id", $user_ids);
            $this->db->where('is_push_notification',1);
            $this->db->where("(device_iphone !='' OR device_android !='')");
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $userq = $this->db->get("users");

            if (!$userq->num_rows() > 0) {
                continue;
            }

            $notify_message = $nodeData->notification_name;
            $notify_timing = $nodeData->notification_timing;
            $notify_frequency = $nodeData->notification_frequency;

            if (!$notify_message || !$notify_timing) continue;

            foreach ($audits as $audit) {

                
                $audit_id = $audit->linked_mainaudit_id ? $audit->linked_mainaudit_id : $audit->fvf_main_audit_id;

                //IF-block based form-logic
                $check_ifblock = $this->Sitefunction->fetchData("form_via_form_ifblock_status", array("form_id" => $nodeData->left_node_id, "audit_id" => $audit_id), "id,ifblock_id,ifblock_users")[0] ?? "";
                if($check_ifblock):
                    $ifblock_users = $check_ifblock->ifblock_users ? explode(',',$check_ifblock->ifblock_users) : false;
                    if($check_ifblock->ifblock_id == 0):
                        continue;//This form is disabled for auditing
                    endif;
                    if($ifblock_users && !array_intersect($user_ids, $ifblock_users)):
                        continue;
                    endif;
                endif;
                //End

                // Check if the delay-node form is audited
                $delayauditcheck = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $nodeData->left_node_id, "linked_mainaudit_id" => $audit_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_audit_id,module_id")[0] ?? "";
                if ($delayauditcheck) {
                    // Audit done, no need to notify
                    continue;
                }

                $compare_date_time = strtotime($audit->updated_at);

                // Check if there are existing logs of notification to the user , If yes, then get the last notified date
                $notifyq = $this->db->query("SELECT * FROM notifications WHERE notification_type = 'delay_notify_icon' AND module_id = {$audit->module_id} AND JSON_CONTAINS(parameter_json, '{\"audit_id\": \"{$audit_id}\"}') AND JSON_CONTAINS(parameter_json, '{\"form_id\": \"{$nodeData->left_node_id}\"}') ORDER BY id DESC LIMIT 1")->row();
                if ($notifyq) {
                    //frequency is not defined in that case no need to remind user frequently
                    if(!$notify_frequency)continue;
                    $compare_date_time = strtotime($notifyq->created_at);
                    $notify_timing = $notify_frequency;
                }

                $current_time = strtotime(CURRENT_DATETIME);
                $timeDifferenceInSeconds = abs($current_time - $compare_date_time);
                $hoursDiff = floor($timeDifferenceInSeconds / 3600);

                if ($hoursDiff < $notify_timing) {
                    continue;
                }
                
                foreach($userq->result() as $user):
                    
                    $push_message = $notify_message;
                    $parameter_json = json_encode(array("audit_id"=>$audit_id,"form_id"=>$nodeData->left_node_id,"type"=>"fvf"));
                    $insert_noti = array("sender_id"=>1,"receiver_id"=>$user->user_id,"subject"=>$push_message,"message"=>$push_message,"type"=>"delay_notify_icon","module_id"=>$audit->module_id,"parameter_json"=>$parameter_json);
                    $this->NotificationModel->storeNotification($insert_noti);
                    if($user->device_android):
                        $this->NotificationModel->Android($user->device_android,$push_message);
                    endif;
                    if($user->device_iphone):
                        $this->NotificationModel->Iphone($user->device_iphone,$push_message);
                    endif;

                    /*if($user->is_email_notification && $user->email):
                        $subject = $notify_message;
                        $message = $notify_message;
                        $arg_mail = (object) array("email" => $email_ids, "subject" => $subject, "message" => $message);
                        $is_email_sent = 1;//$this->EmailModel->sendMailNew($arg_mail);
                        if ($is_email_sent) {
                            $parameter_json = json_encode(array("audit_id"=>$audit_id,"form_id"=>$nodeData->left_node_id,"type"=>"fvf"));
                            $arg_lg = array("company_id" => $userq->row()->company_id, "module_id" => $audit->module_id, "email_id" => $user->email, "type" => "delay_notify_icon", "success_flag" => 1,"parameter_json"=>$parameter_json);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        }
                    endif;*/
                endforeach;
            }
        }
    }

    
    function getAuditsNotify($arg){
        
        $fromdate = $arg->fromdate;
        $todate = $arg->todate;
        $is_task = $arg->is_task ?? 0;

        $audits = array();

        $check_task_main = "";//NC
        $check_task_sub = "";//NC
        if($is_task):
            $check_task_main = " AND adt.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1)";
            $check_task_sub = " AND adt.fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audit_answers WHERE is_nc_marked = 1)";
        endif;
        
        $auditquery = $this->db->query("SELECT adt.area_id,fm.approver_users,fm.company_id,adt.module_id,adt.fvf_main_audit_id as audit_id,adt.user_id,adt.fvf_main_form_id as form_id,adt.created_at,fm.is_secondary,adt.linked_mainaudit_id,fm.linked_main_form,fm.fvf_main_form_name as form_name,fm.email_notification_users,fm.assigned_users as form_users,adt.open_url_status,CASE WHEN fm.is_secondary = 1 THEN '3' ELSE '1' END as is_formtype FROM form_via_form_main_audits adt 
            JOIN
            form_via_form_main_forms fm ON 
            adt.fvf_main_form_id = fm.fvf_main_form_id
            JOIN
            modules md ON 
            md.module_id = adt.module_id
            WHERE adt.deleted_at = '0000-00-00 00:00:00' 
            AND adt.is_draft_save = 0 and md.notification_status = '1' AND adt.created_at >= '".$fromdate."' AND adt.created_at <=  '".$todate."' ".$check_task_main." ");
        if($auditquery->num_rows() > 0){
            $audits = $auditquery->result();
        }

        if(isset($arg->is_onlymain) && $arg->is_onlymain == 1):
            return $audits;
        endif;

        $auditSubquery = $this->db->query("SELECT adt.module_id,adt.fvf_sub_audit_id as audit_id,fm.company_id,adt.user_id,adt.fvf_sub_form_id as form_id,adt.created_at,fm.fvf_sub_form_name as form_name,fm.assigned_users as form_users,'2' as is_formtype,fm.fvf_main_form_id as linked_main_form FROM form_via_form_sub_audits adt 
            JOIN
            form_via_form_sub_forms fm ON 
            adt.fvf_sub_form_id = fm.fvf_sub_form_id
            JOIN
            modules md ON 
            md.module_id = adt.module_id
            WHERE adt.deleted_at = '0000-00-00 00:00:00' and md.notification_status = '1'
            AND adt.created_at >= '".$fromdate."' AND adt.created_at <=  '".$todate."' ".$check_task_sub." ");
        if($auditSubquery->num_rows() > 0){
            $audits_sub = $auditSubquery->result();
            $audits = array_merge($audits, $audits_sub);
        }

        return $audits;
    }
    
    function generateAuditDetailPDF($audit_data)
    {
        $selected_question_ids = $audit_data->selected_question_ids;
        if($audit_data->is_formtype == 2):
            $this->db->select("fvf_sub_ans_id, fvf_sub_field_name,fvf_sub_field_id, answer, answer_image, answer_remark,created_at");
            $this->db->from("form_via_form_sub_audit_answers");
            $this->db->where("fvf_sub_audit_id", $audit_data->audit_id);
            if ($selected_question_ids):
                $this->db->where_in("fvf_sub_field_id", $selected_question_ids);
            endif;
        else:
            $this->db->select("fvf_main_ans_id, fvf_main_field_name, fvf_section_id, fvf_section_name, fvf_main_field_id, answer, answer_image, answer_remark,created_at");
            $this->db->from("form_via_form_main_audit_answers");
            $this->db->where("fvf_main_audit_id", $audit_data->audit_id);
            if ($selected_question_ids):
                $this->db->where_in("fvf_main_field_id", $selected_question_ids);
            endif;
        endif;
        $audit_ansQ = $this->db->get();
        if ($audit_ansQ->num_rows() === 0):
            return false;
        endif;
        $audit_answers = $audit_ansQ->result();
                
        $data = array();
        $data['audit_data'] = $audit_data;
        $data['audit_answers'] = $audit_answers;
        if($audit_data->is_formtype == 2):
            $auditpdfhtml = $this->load->view("form_via_form/emailtemplate/audit_detail_subform_pdf",$data,true);
        else:
            $auditpdfhtml = $this->load->view("form_via_form/emailtemplate/audit_detail_pdf",$data,true);
        endif;
        ob_clean();
        $this->load->library('pdf');
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($auditpdfhtml);
        $dompdf->setPaper('A4');
        $dompdf->render();
        $output = $dompdf->output();
        return $output;
    }

    /*
    @kiran@18092023
    -   Cronjob : every 1 minutes
    -   Schedule Notification Reminder/Escalation
    -   Reminder : Notify user based on reminders (Not Audited)
    -   Escalation : Notify user based on reminders (Audited)
    -   Next Day Logic : Check is next day is true then remaind user before 1 day of schedule 
    */
    public function scheduleNotify(){
        try
        {
            /*$localTimezone = new DateTimeZone('Asia/Kolkata');
            $localDatetime = new DateTime('now', $localTimezone);
            $utcTimezone = new DateTimeZone('UTC');
            $localDatetime->setTimezone($utcTimezone);
            $currentDate = $localDatetime->format('Y-m-d H:i:s');*/

            $current_time = date('H:i:00',strtotime(CURRENT_DATETIME));
            $date = date('Y-m-d',strtotime(CURRENT_DATETIME));
            $nextday = date('Y-m-d',strtotime($date." +1 DAY"));
            
            $reminders = $this->db->query("SELECT rm.*,sd.fvf_schedule_users,sd.fvf_main_form_id,sd.module_id FROM form_via_form_schedule_reminders rm JOIN form_via_form_schedules sd ON rm.fvf_schedule_id = sd.fvf_schedule_id WHERE rm.reminder_time = '{$current_time}' AND sd.deleted_at = '0000-00-00 00:00:00' ORDER BY id DESC")->result();
            if(empty($reminders)){
                echo "No reminders";
                return false;
            }

            $notiAr = [];

            foreach($reminders as $reminder):
                
                $user_ids = $reminder->user_ids ? $reminder->user_ids : $reminder->fvf_schedule_users;
                if(!$user_ids)continue;

                $users = $this->db->query("SELECT user_id,email,device_iphone,device_android,is_email_notification,is_push_notification FROM users WHERE user_id IN (".$user_ids.") AND deleted_at = '0000-00-00 00:00:00'")->result();
                if(!$users)continue;

                foreach($users as $user_data):
                    
                    $where = $reminder->reminder_type == 2 ? " AND audit_id IS NOT NULL AND audit_id !=0 AND is_skip = 0 " : " AND (audit_id IS NULL OR audit_id = 0)";
                    $datecheck = $reminder->is_next_day ? $nextday : $date;
                    $is_schedule = $this->db->query("SELECT id,audit_id,is_skip FROM form_via_form_schedule_intervals WHERE fvf_schedule_id = ".$reminder->fvf_schedule_id." AND find_in_set({$user_data->user_id},user_id) AND '".$datecheck."' BETWEEN startdate and enddate {$where}")->row();
                    if(!$is_schedule)continue;

                    $notiAr[] = 1;

                    if($user_data->is_push_notification):
                        $message = $reminder->reminder_message;
                        $notification_type = 'schedule_reminder';
                        $notification_parameters = json_encode(array("fvf_main_form_id"=>$reminder->fvf_main_form_id,"fvf_schedule_id"=>$reminder->fvf_schedule_id,"module_id"=>$reminder->module_id));
                        $insert_noti = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>$message,"message"=>$message,"type"=>$notification_type,"module_id"=>$reminder->module_id,"notification_parameters"=>$notification_parameters);
                        if($user_data->device_android):
                            $this->NotificationModel->Android($user_data->device_android,$message, $data_parameter);
                        endif;
                        if($user_data->device_iphone):
                            $this->NotificationModel->Iphone($user_data->device_iphone,$message, $data_parameter);
                        endif;
                        $this->NotificationModel->storeNotification($insert_noti);
                    endif;
                    if($user_data->is_email_notification):
                    endif;
                endforeach;
            endforeach;

            if(empty($notiAr)){
                echo "No User Reminders";return false;
            }

            echo "Notified Successfully";return true;

        } catch (Exception $e) {
            echo "An error occurred: " . $e->getMessage();
            return false;
        }
    }
}

?>