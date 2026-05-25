<?php

use Mpdf\Mpdf;

 if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormNotificationController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('FormViaFormReportModel');
        $this->load->model('FormViaFormMainModel');
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        require 'vendor/autoload.php';
    }

    /*
        Controller Created by @kiran-designx@5-6-2023
        -> This controller used to send notification to users based on
        audit submission , task raise , task close , approval notify via cronjob
    */

    public function auditPushNotification() {

        //http://localhost/dfos/cronjob/formviaform/audit-push-notify
        //Every 1 minutes
        /*
        ----------- Audit Notitication --------
        -> Mainform submission send push to Mainform users , subform users , secondary form users
        -> Subform or Secondary form submission send push to This sub/secondary form , Linked mainform
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');
        $argAudit = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($argAudit);

        if (empty($audits)) {
            return false;
        }

        foreach($audits as $audit_data):

            //@kiran@15092023//Anupam Rasayan India Ltd.
            if ($audit_data->company_id == 170)return false;//Disable mail

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            //@kiran@27072023 - Send audit push to only auditor
            $audit_data->form_users = $audit_data->user_id;

            //This condition true when formtype is subform OR secondaryform
            /* 
            * Code commented on 04 April 2024 by Mitesh 
            * 
            if ($audit_data->is_formtype != 1):
                $subq = $this->db->query("SELECT assigned_users as users FROM form_via_form_main_forms WHERE fvf_main_form_id = ".$audit_data->linked_main_form." AND deleted_at = '0000-00-00 00:00:00'");
                if ($subq->num_rows() > 0):
                    $sub_users = $subq->row()->users;
                    $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                endif;
            else: #mainform
                $subq = $this->db->query("SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00' 
                    UNION ALL
                    SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_main_forms WHERE linked_main_form = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00'");
                if ($subq->num_rows() > 0):
                    $sub_users = $subq->result()[0]->users;
                    $secondary_users = $subq->result()[1]->users;
                    //$audit_data->form_users = $audit_data->form_users.",".$sub_users.",".$secondary_users;
                    //@kiran@10102023 - Ceat notify issue
                    if ($sub_users):
                        $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                    endif;
                    if ($secondary_users):
                        $audit_data->form_users = $audit_data->form_users.",".$secondary_users;
                    endif;
                endif;
            endif;
            * End of Code commented on 04 April 2024 by Mitesh  
            */

            if($audit_data->linked_mainaudit_id) #Add auditor email id if form is secondary or sub form 
            {
                $auditUser = $this->Sitefunction->fetchDataSingleRow(
                    "form_via_form_main_audits",
                    array(
                        "fvf_main_audit_id"=>$audit_data->linked_mainaudit_id
                    ),
                    "user_id"
                );

                if($auditUser)
                {
                    $audit_data->form_users .= ",".$auditUser->user_id;
                }
            }

            $argn = array(
                "template_slug"=>'audit_submission',
                "audit_data"=>$audit_data,
                "type"=>"push_notification",
                /*
                "contentvar"=>array(
                    "audited_by"=>$audit_data->audited_by,
                    "form_name"=>$audit_data->form_name
                )
                */
            );
            
            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);#ForPushNotification
           
            if(isset($templateData->to_user_ids) && $templateData->to_user_ids)
            {
                $audit_data->form_users .= ",".$templateData->to_user_ids;
            }
            
            //Unique users
            $form_users_ex = is_string($audit_data->form_users) ? array_filter(array_unique(explode(',', $audit_data->form_users))) : [];
            if (empty($form_users_ex)):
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
                #Mitesh-18march2024
                #$argn = array("template_id"=>1,"module_id"=>$audit_data->module_id,"contentvar"=>array("audited_by"=>$audit_data->audited_by,"form_name"=>$audit_data->form_name));
                
                if ($templateData->send_push) {

                    $title = $templateData->push_message;
                    $message = $title;

                    $notification_type = $audit_data->is_formtype == 2 ? 'subform_audit_submitted' : 'mainform_audit_submitted';
                    $insertNotification = array(
                        "sender_id"=>1,
                        "receiver_id"=>$user_data->user_id,
                        "subject"=>$title,
                        "message"=>$message,
                        "type"=>$notification_type,
                        "module_id"=>$audit_data->module_id
                    );
                    
                    $dataParameter = null;
                    
                    if ($user_data->device_android):
                        $this->NotificationModel->Android($user_data->device_android, $message, $dataParameter);
                        $this->NotificationModel->storeNotification($insertNotification);
                    endif;
                    if ($user_data->device_iphone):
                        $this->NotificationModel->Iphone($user_data->device_iphone, $message, $dataParameter);
                        $this->NotificationModel->storeNotification($insertNotification);
                    endif;
                }
            endforeach;
        endforeach;
    }

    public function getMainFormAuditUser($linkedMainAuditId)
    {
        $auditUser = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_audits",
            array(
                "fvf_main_audit_id"=>$linkedMainAuditId
            ),
            "fvf_main_audit_id,user_id,linked_mainaudit_id"
        );
        return $auditUser;
    }

    public function auditMailNotification() {

        // @Nilesh@25052026##// Skip entire function execution for module_id 2060 in workspace environment
        // 1. Detect if running via Command Line (Cron) vs Web Request
        $is_cli = (php_sapi_name() === 'cli' || defined('STDIN'));
        
        $isWorkspace = false;
        $isDevNilesh = false;
        if ($is_cli) {
            // CRON JOB LOGIC: Evaluate the absolute file path of the application
            // FCPATH contains the absolute path to your index.php (e.g., /var/www/html/workspace/)
            if (strpos(FCPATH, '/workspace') !== false) {
                $isWorkspace = true;
            }elseif (strpos(FCPATH, '/master') !== false) {
                $isDevNilesh = true;
            }
        } else {
            // WEB REQUEST LOGIC: Standard HTTP verification
            $http_host   = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
            if ($http_host == 'web.dfos.co' && strpos($request_uri, '/workspace') !== false) {
                $isWorkspace = true;
            }elseif ($http_host == 'devn.dfos.co' && strpos($request_uri, '/master') !== false) {
                $isDevNilesh = true;
            }
        }
        
        //http://localhost/dfos/cronjob/formviaform/audit-mail-notify
        //Every 5 minutes
        /*
        ----------- Audit Mail Notitication --------
        -> Mainform submission send mail to Mainform users , subform users , secondary form users
        -> Subform or Secondary form submission send mail to This sub/secondary form , Linked mainform
        */

        //echo "<pre>";

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');

        //@kiran@17102025 - Define time interval run cronjob every 5 minutes
        $fromdate = date('Y-m-d H:i:s', strtotime('-6 minutes'));
        $todate = date('Y-m-d H:i:s',strtotime('-1 minutes'));

        $argAudit = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($argAudit);
       
        //print_r($audits);
        //die;
        if (!empty($audits)){
            foreach($audits as $audit_data):

                $module_id = $audit_data->module_id;

                //@kiran@15092023//Anupam Rasayan India Ltd.
                if ($audit_data->company_id == 170)return false;//Disable mail

                $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
                $audit_data->audited_by = $auditor_data->name;

                //@kiran@27072023 - Send audit mail to only auditor
                $audit_data->form_users = $audit_data->user_id;

                /*@kiran@03082023 - Twilio text-message*/
                $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$audit_data->module_id),"is_message_alert")[0] ?? false;
                if ($module_data->is_message_alert == 1):
                    $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"User"),"fvf_main_field_option_id")[0] ?? false;
                    if ($answer_data->fvf_main_field_option_id):
                        $mobileNumber = $this->Sitefunction->fetchData("users",array("user_id"=>$answer_data->fvf_main_field_option_id),"mobile_number")[0]->mobile_number ?? false;
                        if ($mobileNumber):
                            $cleanedNumber = preg_replace('/[^0-9]/', '', $mobileNumber);
                            if (strlen($cleanedNumber) === 10):
                                $this->Sitefunction->send_text_message_countryapi($cleanedNumber);
                            endif;
                        endif;
                    endif;
                endif;
                /*end@text-message*/
                
                /* 
                * Code commented on 04 April 2024 by Mitesh 
                * 
                //This condition true when formtype is subform OR secondaryform
                if ($audit_data->is_formtype != 1):
                    $subq = $this->db->query("SELECT assigned_users as users FROM form_via_form_main_forms WHERE fvf_main_form_id = ".$audit_data->linked_main_form." AND deleted_at = '0000-00-00 00:00:00'");
                    if ($subq->num_rows() > 0):
                        $sub_users = $subq->row()->users;
                        $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                    endif;
                else:
                    $subq = $this->db->query("SELECT GROUP_CONCAT(assigned_users) as users FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00' 
                        UNION ALL
                        SELECT GROUP_CONCAT(assigned_users) as sub_users FROM form_via_form_main_forms WHERE linked_main_form = ".$audit_data->form_id." AND deleted_at = '0000-00-00 00:00:00'");
                    if ($subq->num_rows() > 0):
                        $sub_users = $subq->result()[0]->users;
                        $secondary_users = $subq->result()[1]->users;
                        //$audit_data->form_users = $audit_data->form_users.",".$sub_users.",".$secondary_users;
                        //@kiran@10102023 - ceat mail issue
                        if ($sub_users):
                            $audit_data->form_users = $audit_data->form_users.",".$sub_users;
                        endif;
                        if ($secondary_users):
                            $audit_data->form_users = $audit_data->form_users.",".$secondary_users;
                        endif;
                    endif;
                endif;
                * End of Code commented on 04 April 2024 by Mitesh 
                */ 

                if($audit_data->linked_mainaudit_id) #Add auditor email id if form is secondary or sub form 
                {
                    $auditUser = $this->getMainFormAuditUser($audit_data->linked_mainaudit_id);

                    if($auditUser)
                    {
                        $audit_data->form_users .= ",".$auditUser->user_id;
                    }
                }

                //Email Notification users
                if (isset($audit_data->email_notification_users) && $audit_data->email_notification_users):
                    $audit_data->form_users = $audit_data->form_users.",".$audit_data->email_notification_users;
                endif;

                //Unique users
                $form_users_ex = is_string($audit_data->form_users) ? array_filter(array_unique(explode(',',$audit_data->form_users))) :[];
                if (empty($form_users_ex)):
                    continue;
                endif;

                // echo "From User Ids<br>";
                // print_r($form_users_ex);
        
                ## Also attached linked main_form id user == {Pending}
                //Get users to send notification
                $this->db->select("GROUP_CONCAT(email) as email_ids");
                $this->db->where_in("user_id",$form_users_ex);
                $this->db->where("is_email_notification",1);
                $this->db->where("email !=",'');
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $userq = $this->db->get("users");
                $email_ids =  $userq->row()->email_ids ? $userq->row()->email_ids : '';

                //Send mail to Email answer type answer
                if ($audit_data->open_url_status == 1):
                    // @Nilesh@29042026##-- commentted Send mail to Email answer type answer
                    $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                    // $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
                    $audit_data->audited_by = $email_answerdata->answer;
                endif;
                //@kiran@04122023
                if ($audit_data->open_url_status !=1 && !$audit_data->is_secondary):
                    //  @Nilesh@29042026##-- remove secondary form email answer type from mail 
                    // $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                    // $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
                endif;
                //end
                if ($audit_data->is_secondary && $audit_data->linked_mainaudit_id):
                    // @Nilesh@29042026##-- remove main form email answer type from mail 
                    // $email_answerdata = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->linked_mainaudit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? "";
                    // $email_ids = $email_answerdata ? $email_ids.",".$email_answerdata->answer : $email_ids;
                    $audit_data->audited_by = $audit_data->audited_by." (".$auditor_data->email.")";
                endif;
                //End

                // @Nilesh@25052026##// Skip sending email for module_id 2060 in workspace environment
                if($isWorkspace && $module_id == 2060)
                {
                    continue; 
                }
                if($isDevNilesh && $module_id == 1428)
                {
                    continue; 
                }
                // end@Nilesh

                //@kiran@04012024
                $emailArray = explode(',', $email_ids);
                $emailArray = is_array($emailArray) ? array_filter(array_unique($emailArray)) : [];
                $email_ids = implode(',', $emailArray);

                // echo "To Email ids<br>";
                // print_r($email_ids);die;                
                if (!$email_ids)continue;
                
                #SaveEmailLog
                $emailLogId = $this->saveEmailLogFn($audit_data, $email_ids, 'mainform_audit_submitted');
                log_message('debug', '#1-mainform_audit_submitted :: saveEmailLogFn function call - emailLogId '.$emailLogId);
                #End-SaveEmailLog

                #Mitesh-18march2024
                $argn = array(
                    "template_slug"=>'audit_submission',
                    "audit_data"=>$audit_data,
                    "type"=>"mail",
                    'emailLogId'=>$emailLogId
                );
                
                $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
                if(isset($templateData->to_mailds) && $templateData->to_mailds)
                {
                    $email_ids .= ",".$templateData->to_mailds;
                }

                $subject = $templateData->subject;
                $message = $templateData->content;
                $cc_mailds = $templateData->cc_mailds;
            
                $argMail = (object) array(
                    "email"=>$email_ids,
                    "subject"=>$subject,
                    "message"=>$message,
                    "cc"=>$cc_mailds
                );

                if ($templateData->send_attachment) {
                    try { //@kiran@03102025 - added Try catch block to resolve pdf file related issue
                        #PDF attachment
                        $pdfoutput = $this->generateAuditDetailPDF($audit_data);
                        $argMail->attachment = $pdfoutput;
                        $argMail->attachment_name = "Audit Report.pdf";
                        $argMail->attachment_type = "pdf";
                    } catch (\Throwable $e) {
                        // Log the error if needed, but do not stop the process
                        log_message('error', 'Notification error: ' . $e->getMessage());
                    }
                }

                $is_email_sent = $this->EmailModel->sendMailNew($argMail);
                if ($is_email_sent) {
                    #updateEmailLog
                    $this->updateEmailLogFn($emailLogId);
                    log_message('debug', '#1-mainform_audit_submitted :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                    #End-updateEmailLog
                }
            endforeach;
        }

        ## Push & Mail to be send on basis of If Block User & Auditor ##
    
        $last5MinuteAudits = $this->getIfBlockAudits($argAudit);
       
        // echo "<pre>";
        // print_r($last5MinuteAudits);

        if (!empty($last5MinuteAudits)){
            foreach($last5MinuteAudits as $audit)
            {
                // echo "Audit Data = ";
                // print_r($audit);

                $module_id = $audit->module_id;

                $auditId = "";
                if($audit->is_secondary_audit == 1) {
                    #SecondaryFormSubmitted
                    $auditId = $audit->linked_mainaudit_id;
                }
                else {
                    #MainFormSubmitted
                    $auditId = $audit->audit_id;
                }

                $argAudit->audit_id = $auditId;
                
                $ifBlockData = $this->getIfBlockData($argAudit);
                // echo "<br>ifBlockData = ";
                // print_r($ifBlockData);

                if(!empty($ifBlockData))
                {
                    foreach($ifBlockData as $ifbData)
                    {
                        if(!$ifbData->ma_form_id) #If form is not submitted then it will send email
                        {
                            $users = $ifbData->ifblock_users ? $ifbData->ifblock_users : $ifbData->assigned_users;
                            if($users)
                            {
                                // echo "<br>Users = ";
                                // print_r($users);
                                
                                $emailIds = $this->getUserEmailFromUserIds(explode(',',$users));
                                $deviceTokens = $this->getUserDeviceTokenFromUserId(explode(',',$users));

                                // echo "<br>deviceTokens = ";
                                // print_r($deviceTokens);

                                if($emailIds || $deviceTokens)
                                {
                                    $audit->next_form_id = $ifbData->next_form_id;
                                    $audit->next_form_name = $ifbData->next_form_name;

                                    $argn = array(
                                        "template_slug"=>'notify_next_form_users',
                                        "audit_data"=>$audit,
                                        "type"=>"both"
                                    );

                                    if($emailIds) {
                                        #SaveEmailLog
                                        $emailLogId = $this->saveEmailLogFn($audit, $emailIds, 'notify_next_form_users');
                                        log_message('debug', '#1-mainform_audit_submitted-if block conndition :: saveEmailLogFn function call - emailLogId '.$emailLogId);
                                        #End-SaveEmailLog
                                        $argn['emailLogId'] = $emailLogId;
                                    }

                                    // echo "<br>Arguments for Email and Push Notification= ";
                                    // print_r($argn);

                                    $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
                                }

                                if($emailIds)
                                {   
                                    if(isset($templateData->to_mailds) && $templateData->to_mailds)
                                    {
                                        $emailIds .= ",".$templateData->to_mailds;
                                    }

                                    // echo "<br>emailIds = ";
                                    // print_r($emailIds);    

                                    // echo "<br>templateData = ";
                                    // print_r($templateData);

                                    $subject = $templateData->subject;
                                    $message = $templateData->content;
                                    $ccMailIds = $templateData->cc_mailds;
                                
                                    $argMail = (object) array(
                                        "email"=>$emailIds,
                                        "subject"=>$subject,
                                        "message"=>$message,
                                        "cc"=>$ccMailIds
                                    );

                                    // echo "<br>argMail = ";
                                    // print_r($argMail);

                                    /*
                                    if ($templateData->send_attachment) {
                                        #Send Attachment code here if any
                                    }*/

                                    //@Nilesh@25052026##// Skip sending email for module_id 2060 in workspace environment 
                                    if($isWorkspace && $module_id == 2060)
                                    {
                                        // log_message('debug', '#1-mainform_audit_submitted-if block conndition :: Skipping email send for module_id 2060 in workspace environment');
                                        // continue;
                                    }else{

                                        #Send Email
                                        $is_email_sent = $this->EmailModel->sendMailNew($argMail);
                                        if ($is_email_sent) {
                                            #updateEmailLog
                                            $this->updateEmailLogFn($emailLogId);
                                            log_message('debug', '#1-mainform_audit_submitted :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                                            #End-updateEmailLog
                                        }

                                    } 
                                }
                                if($deviceTokens)
                                {
                                    if ($templateData->send_push) {
                                        $pushMessage = $templateData->push_message;
                                        foreach($deviceTokens as $userToken):
                                            #Send-Push-Notification
                                            $pushArgs = new stdClass();
                                            $pushArgs->sender = 1;
                                            $pushArgs->receiver_id = $userToken->device_android;
                                            $pushArgs->device_android = $userToken->device_android;
                                            $pushArgs->device_iphone = $userToken->device_iphone;
                                            $pushArgs->subject = $pushMessage;
                                            $pushArgs->message = $pushMessage;
                                            $pushArgs->type = "notify_next_form_users";
                                            $pushArgs->module_id = $audit->module_id;
                                            $pushArgs->push_message = $pushMessage;
                                            $pushArgs->data_parameter = null;

                                            // echo "<br>argPushNotification = ";
                                            // print_r($pushArgs);

                                            #Send-Push-Notification
                                            $this->sendPushNotification($pushArgs);
                                        endforeach;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    public function sendPushNotification($arguments)
    {
        $sender = $arguments->sender;
        $receiverId = $arguments->receiver_id;
        $deviceAndroid = $arguments->device_android;
        $deviceIphone = $arguments->device_iphone;
        $subject = $arguments->subject;
        $message = $arguments->message;
        $type = $arguments->type;
        $moduleId = $arguments->module_id;
        $pushMessage = $arguments->push_message;
        $dataParameter = $arguments->data_parameter;

        $insertNotification = array(
            "sender_id"=>$sender,
            "receiver_id"=>$receiverId,
            "subject"=>$subject,
            "message"=>$message,
            "type"=>$type,
            "module_id"=>$moduleId
        );
        
        if ($deviceAndroid):
            $this->NotificationModel->Android($deviceAndroid, $pushMessage, $dataParameter);
            $this->NotificationModel->storeNotification($insertNotification);
        endif;
        
        if ($deviceIphone):
            $this->NotificationModel->Iphone($deviceIphone, $pushMessage, $dataParameter);
            $this->NotificationModel->storeNotification($insertNotification);
        endif;
    }

    public function getUserEmailFromUserIds($commaSeperatedIds)
    {
        $this->db->select("GROUP_CONCAT(email) as email_ids");
        $this->db->where_in("user_id",$commaSeperatedIds);
        $this->db->where("is_email_notification",1);
        $this->db->where("email !=",'');
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $userQuery = $this->db->get("users");
        return $userQuery->row()->email_ids ? $userQuery->row()->email_ids : '';
    }

    public function getUserDeviceTokenFromUserId($commaSeperatedIds)
    {
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone");
        $this->db->where_in("user_id",$commaSeperatedIds);
        $this->db->where("is_push_notification",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("(device_iphone !='' OR device_android !='')");
        $userQuery = $this->db->get("users");
        return $userQuery->num_rows() > 0 ? $userQuery->result() : false;
    }

    public function getIfBlockData($argAudit)
    {
        $auditId = $argAudit->audit_id;
        $fromdate = $argAudit->fromdate;
        $todate = $argAudit->todate;

        $ifBlockData = [];
        $query = $this->db->query("SELECT 
        
        ifb.audit_id,
        ifb.ifblock_id,
        ifb.ifblock_users,
        ma.fvf_main_form_id as ma_form_id,
        fvf.assigned_users,
        fvf.fvf_main_form_name as next_form_name,
        ifb.form_id as next_form_id

        FROM form_via_form_ifblock_status ifb 
        LEFT JOIN form_via_form_main_audits ma 
            ON ma.linked_mainaudit_id = ifb.audit_id 
            AND ma.fvf_main_form_id = ifb.form_id 
            AND ma.deleted_at = '0000-00-00 00:00:00'
        JOIN form_via_form_main_forms fvf
            ON fvf.fvf_main_form_id = ifb.form_id    
        WHERE ifb.audit_id = $auditId
        AND ifb.is_auditable = 1
        AND ifb.created_at >= '".$fromdate."' AND ifb.created_at <=  '".$todate."' 
        ");

        if ($query->num_rows() > 0) {
            $ifBlockData = $query->result();
        }

        return $ifBlockData;
    }

    public function getIfBlockAudits($argAudit) {
        $fromdate = $argAudit->fromdate;
        $todate = $argAudit->todate;

        $audits = array();

        $auditquery = $this->db->query("SELECT 
        adt.module_id,
        adt.fvf_main_form_id as form_id,
        adt.is_secondary_audit,
        adt.fvf_main_audit_id as audit_id,
        fm.is_secondary,
        adt.linked_mainaudit_id,
        fm.fvf_main_form_name as form_name,
        CONCAT(users.firstname,' ',users.lastname) as audited_by,
        adt.created_at 
        FROM form_via_form_main_audits adt         
        JOIN
            form_via_form_main_forms fm ON 
            adt.fvf_main_form_id = fm.fvf_main_form_id
        JOIN users ON
            users.user_id = adt.user_id
        WHERE adt.deleted_at = '0000-00-00 00:00:00'
        -- AND adt.fvf_main_audit_id = 74928 #ForTesting
        AND adt.is_draft_save = 0 AND adt.updated_at >= '".$fromdate."' AND adt.updated_at <=  '".$todate."' 
        ");

        if ($auditquery->num_rows() > 0) {
            $audits = $auditquery->result();
        }
        return $audits;
    }
    
    public function auditTaskRaiseNotification() {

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
        $argAudit = (object) array("fromdate"=>$fromdate,"todate"=>$todate,"is_task"=>1);
        $audits = $this->getAuditsNotify($argAudit);

        if (empty($audits)) {
            return false;
        }

        foreach($audits as $audit_data):

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            if ($audit_data->is_formtype != 2):
                $taskq = $this->db->query("SELECT user_id, fvf_main_field_name as question_name, is_nc_marked, task_responsibility_id,workflow_userids, task_target_date,nc_remark,answer,'1' as is_formtype FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$audit_data->audit_id." AND is_nc_marked = 1");
                $tasks = $taskq->num_rows() > 0 ? $taskq->result() : "";
            else:
                $taskq = $this->db->query("SELECT user_id, fvf_sub_form_id, fvf_sub_field_name, is_nc_marked, task_responsibility_id, task_target_date,nc_remark,answer,'2' as is_formtype FROM form_via_form_sub_audit_answers WHERE fvf_sub_audit_id = ".$audit_data->audit_id." AND is_nc_marked = 1");
                $tasks = $taskq->num_rows() > 0 ? $taskq->result() : "";
            endif;

            $task_user_ids = [];
           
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
                if (!$email_ids)continue;
            
                #SaveEmailLog
                $emailLogId = $this->saveEmailLogFn($audit_data, $email_ids, 'nc_raised');
                log_message('debug', '#2-nc_raised :: saveEmailLogFn function call - emailLogId '.$emailLogId);
                #End-SaveEmailLog

                $task->remark_field = $task->nc_remark;

                $argn = array(
                    "template_slug"=>'audit_task_raise',
                    "audit_data"=>$audit_data,
                    "task_data"=>$task,
                    "module_id"=>$audit_data->module_id,
                    "type"=>"mail",
                    'emailLogId'=>$emailLogId
                );
                

                $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
                $subject = $templateData->subject;
                $message = $templateData->content;
                $cc_mailds = $templateData->cc_mailds;

                #when templatedata came from email triggers default as default template then 
                #bind below view file as message
                
                if (isset($templateData->default_template) && $templateData->default_template):
                    $data_tmpt['task'] = $task;
                    $data_tmpt['audit_data'] = $audit_data;
                    $task_template = $this->load->view("form_via_form/emailtemplate/audit_task_raised", $data_tmpt, true);
                    $message = $task_template;
                endif;

                $cc_mailds = $cc_mailds ? $cc_mailds.",".$auditor_data->email : $auditor_data->email;
                $argMail = (object) array("email"=>$email_ids,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($argMail);
                
                if ($is_email_sent) {
                    #updateEmailLog
                    $this->updateEmailLogFn($emailLogId);
                    log_message('debug', '#2-nc_raised :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                    #End-updateEmailLog
                }

            endforeach;

            $task_user_ids = is_array($task_user_ids) ? array_unique(array_filter($task_user_ids)) : [];
            if (empty($task_user_ids)):
                continue;
            endif;

            $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone");
            $this->db->where_in("user_id",$task_user_ids);
            $this->db->where("is_push_notification",1);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("(device_iphone !='' OR device_android !='')");
            $userq = $this->db->get("users");
            $task_users_data = $userq->num_rows() > 0 ? $userq->result() : false;

            #For Push Notification
            $argn = array(
                "template_slug"=>'audit_task_raise',
                "audit_data"=>$audit_data,
                "module_id"=>$audit_data->module_id,
                "type"=>"push_notification"
            );

            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
            if ($templateData->send_push)
            {
                $title = $templateData->push_message;

                foreach($task_users_data as $user_data):
                    $message = $title;
                    $notification_type = 'nc_raised';

                    $notification_parameters = json_encode(array("fvf_main_form_id"=>$audit_data->form_id,"fvf_main_audit_id"=>$audit_data->audit_id,"module_id"=>$audit_data->module_id));
                    $insertNotification = array(
                        "sender_id"=>1,
                        "receiver_id"=>$user_data->user_id,
                        "subject"=>$title,
                        "message"=>$message,
                        "type"=>$notification_type,
                        "module_id"=>$audit_data->module_id,
                        "notification_parameters"=>$notification_parameters
                    );

                    $dataParameter = null;

                    if ($user_data->device_android):
                        $this->NotificationModel->Android($user_data->device_android, $message, $dataParameter);
                        $this->NotificationModel->storeNotification($insertNotification);
                    endif;
                    if ($user_data->device_iphone):
                        $this->NotificationModel->Iphone($user_data->device_iphone, $message, $dataParameter);
                        $this->NotificationModel->storeNotification($insertNotification);
                    endif;
                endforeach;
            }

        endforeach;
    }

    public function auditApprovalNotification() {
        
        //http://localhost/dfos/cronjob/formviaform/audit-approver-notify
        //Every 5 minutes
        /*  
            -> Send push notification to area_id approver 
            -> Send push notification to checksheet approver if not area_id
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        $argAudit = (object) array("fromdate"=>$fromdate,"todate"=>$todate);
        $audits = $this->getAuditsNotify($argAudit);

        if (empty($audits)) {
            return false;
        }

        foreach($audits as $audit_data):
            if (!$audit_data->area_id && !$audit_data->approver_users):
                continue;
            endif;

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;
            $approver_users_ids = $audit_data->approver_users;
            if ($audit_data->area_id > 0):
                $check_area = $this->db->query("SELECT GROUP_CONCAT(user_id) as area_approvers FROM user_areas WHERE area_id = ".$audit_data->area_id."");
                $approver_users_ids = $check_area->num_rows() > 0 ? $check_area->row()->area_approvers : "";
            endif;
            
            $approver_users_ids_ex = is_string($approver_users_ids) ? array_filter(array_unique(explode(',',$approver_users_ids))) : [];
            if (empty($approver_users_ids_ex)):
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
            
            $argn = array(
                "template_slug"=>'audit_approval',
                "module_id"=>$audit_data->module_id,
                "type"=>"both",
                "audit_data"=>$audit_data
            );

            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
            
            $subject = $templateData->subject;
            $title = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;
            
            $email_ids = [];

            foreach($users_list as $user_data):
                if ($user_data->is_email_notification && $user_data->email):
                    $email_ids[] = $user_data->email;
                endif;

                if (!$templateData->send_push) { #Check template data send push flag
                    continue;
                }

                if (!$user_data->is_push_notification && ( !$user_data->device_android || !$user_data->device_iphone)):
                    continue;
                endif;

                $notification_message = $title;
                $notification_type = 'audit_approval';
                $insertNotification = array(
                    "sender_id"=>1,
                    "receiver_id"=>$user_data->user_id,
                    "subject"=>$title,
                    "message"=>$notification_message,
                    "type"=>$notification_type,
                    "module_id"=>$audit_data->module_id
                );
                
                $dataParameter = null;
                
                if ($user_data->device_android):
                    $this->NotificationModel->Android($user_data->device_android, $title, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
                if ($user_data->device_iphone):
                    $this->NotificationModel->Iphone($user_data->device_iphone, $title, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
            endforeach;
            
            /* Send Mail to approver */
            if (empty($email_ids)) {
                continue;
            }
            $email_ids_im = is_array($email_ids) ? implode(',', array_filter($email_ids)) : '';
            //Send mail

            #SaveEmailLog
            $emailLogId = $this->saveEmailLogFn($audit_data, $email_ids_im, 'audit_approval');
            log_message('debug', '#3-audit_approval :: saveEmailLogFn function call - emailLogId '.$emailLogId);
            #End-SaveEmailLog
           
            #replace content's anchor links only - to attach email id
            $templateDataContent = $this->NotificationModel->extractAnchorLinks($templateData->content, $emailLogId);
            
            if ($templateDataContent)
            {
                $message = $templateData->content = $templateDataContent;
            }
            
            $argMail = (object) array(
                "email"=>$email_ids_im,
                "subject"=>$subject,
                "message"=>$message,
                "cc"=>$cc_mailds ? $cc_mailds : null
            );

            if ($templateData->send_attachment) {
                try { //@kiran@03102025 - added Try catch block to resolve pdf file related issue
                    #PDF attachment
                    $pdfoutput = $this->generateAuditDetailPDF($audit_data);
                    $argMail->attachment = $pdfoutput;
                    $argMail->attachment_name = "Audit Report.pdf";
                    $argMail->attachment_type = "pdf";
                } catch (\Throwable $e) {
                    // Log the error if needed, but do not stop the process
                    log_message('error', 'Notification error: ' . $e->getMessage());
                }
            }

            $is_email_sent = $this->EmailModel->sendMailNew($argMail);
            
            if ($is_email_sent) {
                #updateEmailLog
                $this->updateEmailLogFn($emailLogId);
                log_message('debug', '#3-audit_approval :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                #End-updateEmailLog
            }

            /* end */
        endforeach;
    }

    public function auditApprovalActionNotification() {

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
            WHERE adt.deleted_at = '0000-00-00 00:00:00' 
            AND adt.is_draft_save = 0 AND adt.approved_at >= '".$fromdate."' AND adt.approved_at <=  '".$todate."' AND adt.approve_status > 0 AND adt.approver_id > 0
            ");
        if (!$auditquery->num_rows() > 0) {
            return false;
        }
        $audits = $auditquery->result();
        
        foreach($audits as $audit_data):
            
            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            $approver_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->approver_id),"CONCAT(firstname,' ',lastname) as name,user_id,email,device_iphone,device_android,is_push_notification,is_email_notification")[0] ?? "";
            $audit_data->approved_by_name = $approver_data->name;

            $approve_status_name = $audit_data->approve_status == 1 ? 'Approved' : 'Rejected';

            $audit_data->approve_status_name = $approve_status_name;
            //@kiran@21072023
            
            #SaveEmailLog
            $emailLogId = $this->saveEmailLogFn($audit_data, $auditor_data->email, 'mainform_audit_approved');
            log_message('debug', '#4-mainform_audit_approved :: saveEmailLogFn function call - emailLogId '.$emailLogId);
            #End-SaveEmailLog
            
            $argn = array(
                "template_slug"=>"audit_approved_rejected",
                "module_id"=>$audit_data->module_id,
                "audit_data"=>$audit_data,
                "approver_data"=>$approver_data,
                "type"=>"both",
                'emailLogId'=>$emailLogId
            );
            
            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
            $subject = $templateData->subject;
            $title = $templateData->subject;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;
            $pushMessage = $templateData->push_message;

            if (!$pushMessage) {
                $pushMessage = $title;
            }

            $dataParameter = null;

            if ($auditor_data->is_push_notification && $templateData->send_push):
                $insertNotification = array(
                    "sender_id"=>$approver_data->user_id,
                    "receiver_id"=>$auditor_data->user_id,
                    "subject"=>$title,
                    "message"=>$title,
                    "type"=>"mainform_audit_approved",
                    "module_id"=>$audit_data->module_id
                );
                
                if ($auditor_data->device_android):
                    $this->NotificationModel->Android($auditor_data->device_android, $pushMessage, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
                if ($auditor_data->device_iphone):
                    $this->NotificationModel->Iphone($auditor_data->device_iphone, $pushMessage, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
            endif;

            #query
            if ($approver_data->is_push_notification):
                $title_ap = "You have ".$approve_status_name." audit submitted by ".$auditor_data->name;
                $insertNotification = array(
                    "sender_id"=>1,
                    "receiver_id"=>$approver_data->user_id,
                    "subject"=>$title_ap,
                    "message"=>$title_ap,
                    "type"=>"mainform_audit_approved",
                    "module_id"=>$audit_data->module_id
                );

                if ($approver_data->device_android):
                    $this->NotificationModel->Android($approver_data->device_android, $title_ap, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
                if ($approver_data->device_iphone):
                    $this->NotificationModel->Iphone($approver_data->device_iphone, $title_ap, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
            endif;

            if ($auditor_data->is_email_notification):
                $subject = $title;

                if (isset($templateData->default_template) && $templateData->default_template):
                    $data_tmpt['auditor_data'] = $auditor_data;
                    $data_tmpt['audit_data'] = $audit_data;
                    $data_tmpt['approver_data'] = $approver_data;
                    $data_tmpt['approve_status_name'] = $approve_status_name;
                    $approval_template = $this->load->view("form_via_form/emailtemplate/audit_approval", $data_tmpt, true);
                    $message = $approval_template;
                endif;

                $cc_mailds = $cc_mailds ? $approver_data->email.",".$cc_mailds : $approver_data->email;
                $argMail = (object) array("email"=>$auditor_data->email,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($argMail);

                if ($is_email_sent) {
                    #updateEmailLog
                    $this->updateEmailLogFn($emailLogId);
                    log_message('debug', '#4-mainform_audit_approved :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                    #End-updateEmailLog
                }

            endif;
        endforeach;
    }

    public function auditTaskCloseNotification() {
        //http://localhost/dfos/cronjob/formviaform/audit-task-close-notify
        //Every 1 minutes
        /*  -> Send push notification to auditor
            -> Send push notification to task closing user
        */

        $fromdate = date('Y-m-d H:i:s', strtotime('-1 minutes'));
        $todate = date('Y-m-d H:i:s');
        $audits = array();
        $auditquery = $this->db->query("SELECT ans.fvf_main_audit_id as audit_id,ans.fvf_main_form_id as form_id,ans.user_id,ans.created_at,ans.answer,ans.fvf_main_field_name as question_name,ans.task_completion_date,ans.task_target_date,ans.task_responsibility_id,ans.task_completion_image,ans.task_remark,fm.fvf_main_form_name as form_name,CASE WHEN fm.is_secondary = 1 THEN '3' ELSE '1' END as is_formtype,fm.module_id FROM form_via_form_main_audit_answers as ans JOIN  form_via_form_main_forms fm ON ans.fvf_main_form_id = fm.fvf_main_form_id WHERE is_nc_marked = 1 AND ans.deleted_at = '0000-00-00 00:00:00' AND ans.task_completion_at >= '".$fromdate."' AND ans.task_completion_at <=  '".$todate."'");
        if ($auditquery->num_rows() > 0) {
            $audits = $auditquery->result();
        }
        $auditSubquery = $this->db->query("SELECT ans.fvf_sub_audit_id as audit_id,ans.fvf_sub_form_id as form_id,ans.user_id,ans.answer,ans.created_at,ans.fvf_sub_field_name as question_name,ans.task_completion_date,ans.task_target_date,ans.task_responsibility_id,ans.task_completion_image,ans.task_remark,fm.fvf_sub_form_name as form_name,'2' as is_formtype,fm.module_id FROM form_via_form_sub_audit_answers as ans JOIN  form_via_form_sub_forms fm ON ans.fvf_sub_form_id = fm.fvf_sub_form_id WHERE is_nc_marked = 1 AND ans.deleted_at = '0000-00-00 00:00:00' AND ans.task_completion_at >= '".$fromdate."' AND ans.task_completion_at <=  '".$todate."'");
        if ($auditSubquery->num_rows() > 0) {
            $audits_sub = $auditSubquery->result();
            $audits = array_merge($audits, $audits_sub);
        }
        if (empty($audits)) {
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
            if ($audit_data->task_completion_image):
                $task_completion_image_url = " <a href=".site_url().MAIN_UPLOAD_PATH."uploads/form_via_form/task_images/".$audit_data->task_completion_image.">";
                $task_completion_image_url.= " Click here to view Task Completion Image</a>";
            endif;

            //@kiran@21072023

            #SaveEmailLog
            $emailLogId = $this->saveEmailLogFn($audit_data, $auditor_data->email, 'nc_closed');
            log_message('debug', '#5-nc_closed :: saveEmailLogFn function call - emailLogId '.$emailLogId);
            #End-SaveEmailLog

            #Change/Assign values to task data as per constant.php mappings
            $taskData = $taskuser_data;
            $taskData->task_user_name = $taskData->name;
            $taskData->task_status_name = $task_status_name;
            $taskData->question_name = $audit_data->question_name;
            $taskData->answer = $audit_data->answer;
            $taskData->task_completion_image_url = $task_completion_image_url;
            $taskData->task_target_date = $audit_data->task_target_date;
            $taskData->remark_field = $audit_data->task_remark;

            $argn = array(
                "template_slug"=>"audit_task_close",
                "module_id"=>$audit_data->module_id,
                "audit_data"=>$audit_data,
                "task_data"=>$taskData,
                "type"=>"both",
                'emailLogId'=>$emailLogId
            );
            
            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
            $subject = $templateData->subject;
            $pushMessage = $templateData->push_message;
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;

            $title_taskuser = "You have has just ".strtolower($task_status_name)." the task assigned ".$auditor_data->name;

            $dataParameter = null;
            
            if ($auditor_data->is_push_notification && $templateData->send_push):
                $insertNotification = array(
                    "sender_id"=>$taskuser_data->user_id,
                    "receiver_id"=>$auditor_data->user_id,
                    "subject"=>$pushMessage,
                    "message"=>$pushMessage,
                    "type"=>"nc_closed",
                    "module_id"=>$audit_data->module_id
                );

                if ($auditor_data->device_android):
                    $this->NotificationModel->Android($auditor_data->device_android, $pushMessage, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
                if ($auditor_data->device_iphone):
                    $this->NotificationModel->Iphone($auditor_data->device_iphone, $pushMessage, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
            endif;

            #query
            if ($taskuser_data->is_push_notification):
                $insertNotification = array(
                    "sender_id"=>1,
                    "receiver_id"=>$taskuser_data->user_id,
                    "subject"=>$title_taskuser,
                    "message"=>$title_taskuser,
                    "type"=>"task_closed",
                    "module_id"=>$audit_data->module_id
                );

                if ($taskuser_data->device_android):
                    $this->NotificationModel->Android($taskuser_data->device_android, $title_taskuser, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
                if ($taskuser_data->device_iphone):
                    $this->NotificationModel->Iphone($taskuser_data->device_iphone, $title_taskuser, $dataParameter);
                    $this->NotificationModel->storeNotification($insertNotification);
                endif;
            endif;

            //@kiran@101023 - Send mail to Open-url audit email answer type email-id
            $auditDataNew = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$audit_data->audit_id),"open_url_status")[0] ?? "";
            $open_url_email = false;
            if ($auditDataNew->open_url_status == 1) {
                $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit_data->audit_id,"fvf_main_field_type"=>"Email"),"answer")[0] ?? false;
                if ($answer_data->answer):
                    $open_url_email = $answer_data->answer;
                    $auditor_data->email = $auditor_data->is_email_notification ? $auditor_data->email.",".$open_url_email : $open_url_email;
                endif;
            }
            //End Open-url mail
            
            if ($auditor_data->is_email_notification || $open_url_email):
                
                if (!$templateData->content):
                    $data_tmpt['audit_data'] = $audit_data;
                    $data_tmpt['task_status_name'] = $task_status_name;
                    $data_tmpt['subject'] = $subject;
                    $approval_template = $this->load->view("form_via_form/emailtemplate/audit_task_closed", $data_tmpt, true);
                    $message = $approval_template;
                endif;

                $cc_mailds = $cc_mailds ? $taskuser_data->email.",".$cc_mailds : $taskuser_data->email;
                $argMail = (object) array("email"=>$auditor_data->email,"subject"=>$subject,"message"=>$message,"cc"=>$cc_mailds);
                $is_email_sent = $this->EmailModel->sendMailNew($argMail);

                if ($is_email_sent) {
                    #updateEmailLog
                    $this->updateEmailLogFn($emailLogId);
                    log_message('debug', '#5-nc_closed :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                    #End-updateEmailLog
                }
            endif;
        endforeach;
    }

    public function auditNotifyIcon() {
        //cronjob/formviaform/audit-mail-notify-icon
        //Every 5 minutes
        /* ->  Send notification to user assigned against notification icon */
        
        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        $argAudit = (object) array("fromdate"=>$fromdate,"todate"=>$todate,"is_onlymain"=>1);
        $audits = $this->getAuditsNotify($argAudit);

        if (empty($audits)) {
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
            if ($res->num_rows() === 0) {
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
                        if ($isMatchedQ):
                            $isUniqueMatched[] = true;
                        endif;
                    }
                }
                if ($isOrCondition && $orConditionsQuery) {
                    $orConditionsQuery = rtrim($orConditionsQuery, ' OR ');
                    $orConditionsQuery = '(' . $orConditionsQuery . ')';
                    $isMatchedQ = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$audit_data->audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$orConditionsQuery)->num_rows() > 0;
                    if ($isMatchedQ):
                        $isUniqueMatched[] = true;
                    endif;
                }

                if ($isOrCondition && count($isUniqueMatched) > 0):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                elseif ($isAndCondition && count($isUniqueMatched) == count($conditionArray)):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                elseif (!$isAndCondition && !$isOrCondition && count($isUniqueMatched) > 0):
                    $conditionMatch = true;
                    $conditionData = $conditionArray[0];
                    break;
                endif;
            endforeach;

            if (!$conditionMatch):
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
            if (!$userq->num_rows() > 0) {
                continue;
            }
            $email_ids = $userq->row()->email_ids;
            
            if (!$email_ids)continue;

            $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$audit_data->user_id),"CONCAT(firstname,' ',lastname) as name,user_id,email")[0] ?? "";
            $audit_data->audited_by = $auditor_data->name;

            //@kiran@20072023

            #SaveEmailLog
            $emailLogId = $this->saveEmailLogFn($audit_data, $email_ids, 'notify_icon_mail');
            log_message('debug', '#6-notify_icon_mail :: saveEmailLogFn function call - emailLogId '.$emailLogId);
            #End-SaveEmailLog

            $argn = array(
                "template_slug"=>'audit_notify_if_condition',
                "audit_data"=>$audit_data,
                "module_id"=>$audit_data->module_id,
                "type"=>"mail",
                "emailLogId"=>$emailLogId
            );
            
            $templateData = $this->NotificationModel->dynamicRuleNotifyTemplate($argn);
            $message = $templateData->content;
            $cc_mailds = $templateData->cc_mailds;
            $subject = $templateData->subject;

            $audit_data->selected_question_ids = is_string($nodeData->notification_question) ? array_filter(explode(',',$nodeData->notification_question)) : [];
           
            $argMail = (object) array(
                "email"=>$email_ids,
                "subject"=>$subject,
                "message"=>$message,
                "cc"=>$cc_mailds ? $cc_mailds : null
            );
            
            if ($templateData->send_attachment) {
                try { //@kiran@03102025 - added Try catch block to resolve pdf file related issue
                    #PDF attachment
                    $pdfoutput = $this->generateAuditDetailPDF($audit_data);
                    $argMail->attachment = $pdfoutput;
                    $argMail->attachment_name = "Notification Audit Report.pdf";
                    $argMail->attachment_type = "pdf";
                } catch (\Throwable $e) {
                    // Log the error if needed, but do not stop the process
                    log_message('error', 'Notification error: ' . $e->getMessage());
                }
            }

            $is_email_sent = $this->EmailModel->sendMailNew($argMail);
            
            if ($is_email_sent) {
                #updateEmailLog
                $this->updateEmailLogFn($emailLogId);
                log_message('debug', '#6-notify_icon_mail :: updateEmailLogFn function call - emailLogId '.$emailLogId);
                #End-updateEmailLog
            }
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
        $this->db->where("fm.deleted_at", "0000-00-00 00:00:00");
        $this->db->where("nd.nodeName", 'delayNotify');
        $this->db->where("nd.notification_timing >",0);
        $this->db->where("nd.notification_name !=",'');
        $res = $this->db->get();
        
        if (!$res->num_rows() > 0) {
            return false;
        }

        $delayForms = $res->result();

        foreach ($delayForms as $nodeData) {

            //Get Left-form data of delay icon
            $leftFormData = $this->Sitefunction->fetchData("form_via_form_node_connector", array("node2" => $nodeData->node1, "fvf_main_form_id" => $nodeData->fvf_main_form_id), "left_node_id,node1")[0] ?? "";
            if (!$leftFormData) continue;

            //Get all audits done within 1 days for left-form of delay-icon
            $days = ceil($nodeData->notification_timing / 24);
            $fromdate = date('Y-m-d', strtotime("-{$days} days"));
            $todate = date('Y-m-d');
            $audits = $this->db->query("SELECT fvf_main_audit_id,module_id,fvf_main_form_id,created_at,updated_at,linked_mainaudit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = {$leftFormData->left_node_id} AND deleted_at = '0000-00-00 00:00:00' AND is_draft_save = 0 AND DATE(updated_at) BETWEEN '{$fromdate}' AND '{$todate}' ")->result();
            if (empty($audits)) continue;

            $notify_users = $nodeData->notification_user ? $nodeData->notification_user : $nodeData->assigned_users;
            $user_ids = is_string($notify_users) ? array_filter(explode(',', $notify_users)) : [];
            if (!$user_ids) continue;

            //Get selected users data of delay icon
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

                //Check form enabled for audit based on ifblock status
                $check_ifblock = $this->Sitefunction->fetchData("form_via_form_ifblock_status", array("form_id" => $nodeData->left_node_id, "audit_id" => $audit_id), "id,ifblock_id,ifblock_users,is_auditable")[0] ?? "";
                if ($check_ifblock):
                    $ifblock_users = $check_ifblock->ifblock_users ? explode(',',$check_ifblock->ifblock_users) : false;
                    if (!$check_ifblock->is_auditable):
                        continue;//This form is disabled for auditing
                    endif;
                    if ($ifblock_users && !array_intersect($user_ids, $ifblock_users)):
                        continue;
                    endif;
                endif;
                //End

                // Check if the delay node connected form is audited or not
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
                    if (!$notify_frequency)continue;
                    $compare_date_time = strtotime($notifyq->created_at);
                    $notify_timing = $notify_frequency;
                }

                $current_time = strtotime(CURRENT_DATETIME);
                $timeDifferenceInSeconds = abs($current_time - $compare_date_time);
                //Diffrence between (audit time or last notified time) and current time
                $hoursDiff = floor($timeDifferenceInSeconds / 3600);

                //Check if last notified time is less than notify timing range then ignore this audit
                if ($hoursDiff < $notify_timing) {
                    continue;
                }
                                
                foreach($userq->result() as $user):
                    
                    $push_message = $notify_message;
                    $parameter_json = json_encode(array("audit_id"=>$audit_id,"form_id"=>$nodeData->left_node_id,"type"=>"fvf"));
                    $insertNotification = array(
                        "sender_id"=>1,
                        "receiver_id"=>$user->user_id,
                        "subject"=>$push_message,
                        "message"=>$push_message,
                        "type"=>"delay_notify_icon",
                        "module_id"=>$audit->module_id,
                        "parameter_json"=>$parameter_json
                    );

                    $this->NotificationModel->storeNotification($insertNotification);
                    if ($user->device_android):
                        $this->NotificationModel->Android($user->device_android, $push_message);
                    endif;
                    if ($user->device_iphone):
                        $this->NotificationModel->Iphone($user->device_iphone, $push_message);
                    endif;

                    /*if ($user->is_email_notification && $user->email):
                        $subject = $notify_message;
                        $message = $notify_message;
                        $argMail = (object) array("email" => $email_ids, "subject" => $subject, "message" => $message);
                        $is_email_sent = 1;//$this->EmailModel->sendMailNew($argMail);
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

    public function getAuditsNotify($arg) {
        
        $fromdate = $arg->fromdate;
        $todate = $arg->todate;
        $is_task = $arg->is_task ?? 0;

        $audits = array();

        $check_task_main = "";//NC
        $check_task_sub = "";//NC
        if ($is_task):
            $check_task_main = " AND adt.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1)";
            $check_task_sub = " AND adt.fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audit_answers WHERE is_nc_marked = 1)";
        endif;

        $auditquery = $this->db->query("SELECT adt.area_id,fm.approver_users,fm.company_id,adt.module_id,adt.fvf_main_audit_id as audit_id,adt.user_id,adt.fvf_main_form_id as form_id,adt.created_at,fm.is_secondary,adt.linked_mainaudit_id,fm.linked_main_form,fm.fvf_main_form_name as form_name,fm.email_notification_users,fm.assigned_users as form_users,adt.open_url_status,CASE WHEN fm.is_secondary = 1 THEN '3' ELSE '1' END as is_formtype FROM form_via_form_main_audits adt 
            JOIN
            form_via_form_main_forms fm ON 
            adt.fvf_main_form_id = fm.fvf_main_form_id
            WHERE adt.deleted_at = '0000-00-00 00:00:00'
            -- AND adt.fvf_main_audit_id = 74962 #ForTesting
            AND adt.is_draft_save = 0 AND adt.updated_at >= '".$fromdate."' AND adt.updated_at <=  '".$todate."' ".$check_task_main." 
            "
            );
        if ($auditquery->num_rows() > 0) {
            $audits = $auditquery->result();
        }

        if (isset($arg->is_onlymain) && $arg->is_onlymain == 1):
            return $audits;
        endif;

        $auditSubquery = $this->db->query("SELECT adt.module_id,adt.fvf_sub_audit_id as audit_id,fm.company_id,adt.user_id,adt.fvf_sub_form_id as form_id,adt.created_at,fm.fvf_sub_form_name as form_name,fm.assigned_users as form_users,'2' as is_formtype,fm.fvf_main_form_id as linked_main_form FROM form_via_form_sub_audits adt 
            JOIN
            form_via_form_sub_forms fm ON 
            adt.fvf_sub_form_id = fm.fvf_sub_form_id
            WHERE adt.deleted_at = '0000-00-00 00:00:00' 
            AND adt.updated_at >= '".$fromdate."' AND adt.updated_at <=  '".$todate."' ".$check_task_sub." ");
        if ($auditSubquery->num_rows() > 0) {
            $audits_sub = $auditSubquery->result();
            $audits = array_merge($audits, $audits_sub);
        }

        return $audits;
    }
    
    public function generateAuditDetailPDF($audit_data)
    {
        $selected_question_ids = $audit_data->selected_question_ids;
        if ($audit_data->is_formtype == 2):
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
        //#vipin@19Feb2024
        $data['checksheetNameDynamicLabel'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'pdf_checksheet_name','module_id'=>$audit_data->module_id,'company_id'=>$audit_data->company_id));
        $data['auditDateDynamicLabel'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'pdf_audit_date','module_id'=>$audit_data->module_id,'company_id'=>$audit_data->company_id));
        $data['auditedByDynamicLabel'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'pdf_audited_by','module_id'=>$audit_data->module_id,'company_id'=>$audit_data->company_id));
        $data['questionDynamicLabel'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'pdf_question','module_id'=>$audit_data->module_id,'company_id'=>$audit_data->company_id));
        $data['answerDynamicLabel'] = $this->Sitefunction->dynamicLabelWithDisplay(array('labelKey' => 'pdf_answer','module_id'=>$audit_data->module_id,'company_id'=>$audit_data->company_id));
        $data['company_id'] = $audit_data->company_id;
        //end

        if ($audit_data->is_formtype == 2):
            $auditpdfhtml = $this->load->view("form_via_form/emailtemplate/audit_detail_subform_pdf", $data, true);
        else:
            $auditpdfhtml = $this->load->view("form_via_form/emailtemplate/audit_detail_pdf", $data, true);
        endif;

        try { //@kiran@03102025 - added Try catch block to resolve pdf file related issue
            ob_clean();
            $pdf = new Mpdf();
            $pdf->WriteHTML($auditpdfhtml);
            $pdf->SetTitle("Audit Report");
            return $pdf->Output('Audit Report.pdf','S');
        } catch (\Throwable $e) {
            return true;
        }
        
        //below code is for DOMPDF
        // $this->load->library('pdf');
        // $dompdf = new Dompdf\Dompdf();
        // $dompdf->loadHtml($auditpdfhtml);
        // $dompdf->setPaper('A4');
        // $dompdf->render();
        // $output = $dompdf->output();
        // return $output;
    }

    /*
    @kiran@18092023
    -   Cronjob : every 1 minutes
    -   Schedule Notification Reminder/Escalation
    -   Reminder : Notify user based on reminders (Not Audited)
    -   Escalation : Notify user based on reminders (Audited)
    -   Next Day Logic : Check is next day is true then remaind user before 1 day of schedule 
    */
    public function scheduleNotify() {
        try
        {
            /*
            #$localTimezone = new DateTimeZone('Asia/Kolkata');
            #$localDatetime = new DateTime('now', $localTimezone);
            #$utcTimezone = new DateTimeZone('UTC');
            #$localDatetime->setTimezone($utcTimezone);
            #$currentDate = $localDatetime->format('Y-m-d H:i:s');
            */

            $current_time = date('H:i:00',strtotime(CURRENT_DATETIME));
            $date = date('Y-m-d',strtotime(CURRENT_DATETIME));
            $nextday = date('Y-m-d',strtotime($date." +1 DAY"));
            
            $reminders = $this->db->query("SELECT rm.*,sd.fvf_schedule_users,sd.fvf_main_form_id,sd.module_id
            FROM form_via_form_schedule_reminders rm
            JOIN form_via_form_schedules sd ON rm.fvf_schedule_id = sd.fvf_schedule_id
            WHERE rm.reminder_time = '{$current_time}'
            AND sd.deleted_at = '0000-00-00 00:00:00'
            ORDER BY id DESC")->result();

            if (empty($reminders)) {
                $responseMessage = "No reminders";
                $responseStatus = false;
            }
            else
            {
                $notiAr = [];
                foreach($reminders as $reminder):
                    $user_ids = $reminder->user_ids ? $reminder->user_ids : $reminder->fvf_schedule_users;
                    if (!$user_ids) {
                        continue;
                    }

                    $users = $this->db->query("SELECT
                        user_id,
                        email,device_iphone,
                        device_android,
                        is_email_notification,
                        is_push_notification
                    FROM users
                    WHERE user_id IN (".$user_ids.")
                    AND deleted_at = '0000-00-00 00:00:00'
                    ")
                    ->result();

                    if (!$users) {
                        continue;
                    }

                    foreach($users as $user_data):
                        $where = $reminder->reminder_type == 2 ?
                        " AND audit_id IS NOT NULL AND audit_id !=0 AND is_skip = 0 " :
                        " AND (audit_id IS NULL OR audit_id = 0)";

                        $datecheck = $reminder->is_next_day ? $nextday : $date;
                        $is_schedule = $this->db->query("SELECT id,audit_id,is_skip 
                        FROM form_via_form_schedule_intervals
                        WHERE fvf_schedule_id = ".$reminder->fvf_schedule_id."
                        AND find_in_set({$user_data->user_id},user_id) 
                        AND '".$datecheck."' BETWEEN startdate and enddate {$where}")
                        ->row();

                        if (!$is_schedule) {
                            continue;
                        }

                        $notiAr[] = 1;

                        $dataParameter = null;

                        #Send Push notification to user
                        if ($user_data->is_push_notification):
                            $message = $reminder->reminder_message;
                            $notification_type = 'schedule_reminder';
                            $notification_parameters = json_encode(array(
                                "fvf_main_form_id"=>$reminder->fvf_main_form_id,
                                "fvf_schedule_id"=>$reminder->fvf_schedule_id,
                                "module_id"=>$reminder->module_id)
                            );

                            $insertNotification = array(
                                "sender_id"=>1,
                                "receiver_id"=>$user_data->user_id,
                                "subject"=>$message,
                                "message"=>$message,
                                "type"=>$notification_type,
                                "module_id"=>$reminder->module_id,
                                "notification_parameters"=>$notification_parameters
                            );
                            
                            if ($user_data->device_android):
                                $this->NotificationModel->Android($user_data->device_android, $message, $dataParameter);
                            endif;

                            if ($user_data->device_iphone):
                                $this->NotificationModel->Iphone($user_data->device_iphone, $message, $dataParameter);
                            endif;

                            $this->NotificationModel->storeNotification($insertNotification);
                        endif;

                        #Send Email to User
                        if ($user_data->is_email_notification && $reminder->reminder_mail_content):
                            $subject = $reminder->reminder_message;
                            $cc_mailds = null;
                            $argMail = (object) array(
                                "email"=> $user_data->email,
                                "subject"=> $subject,
                                "message"=>  $reminder->reminder_mail_content,
                                "cc"=>$cc_mailds
                            );

                            $this->EmailModel->sendMailNew($argMail);
                            
                        endif;
                    endforeach;
                endforeach;

                if (empty($notiAr)) {
                    $responseMessage = "No User Reminders";
                    $responseStatus = false;
                }
                else
                {
                    $responseMessage = "Notified Successfully";
                    $responseStatus = true;
                }
            }
        } catch (Exception $e) {
            $responseMessage = "An error occurred: " . $e->getMessage();
            $responseStatus = false;
        }

        echo $responseMessage;
        return $responseStatus;
    }
    
    public function auditWhatsAppNotificationPCRO(){
        //http://localhost/dfos/cronjob/formviaform/pcro/audit-whatsapp
        //Every 5 minutes
        /*
        -> To send whatsapp notification for PCRO&EGA
        */

        return false;//@kiran@25062024 Whatsapp alert disabled for PCRO module NESA
        
        $module_id = '1';
        $company_id = '1';
        $mobile_number_array = array('8766312432','9706235229','8392900118','9455840436','9717519902'); 
        $template_id = '1914401488995009';
        $approval_template_id = '768555748192738';
        
        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        

        $where['fma.updated_at >='] = $fromdate;
        $where['fma.updated_at <='] = $todate;
        $where['fma.deleted_at'] = '0000-00-00 00:00:00';
        $where['fma.is_draft_save'] = '0';
        $where['fma.is_secondary_audit'] = '1';
        $where['fma.module_id'] = $module_id;

        $this->db->select("fma.updated_at,fma.fvf_main_audit_id,fma.module_id,,fma.fvf_main_form_id AS secondary_form_id,fma.linked_mainaudit_id, group_concat(TRIM(TRIM('+' FROM answer))) as all_answers");
        $this->db->join('form_via_form_main_audits fma','fmaa.fvf_main_audit_id = fma.fvf_main_audit_id');
        $this->db->where($where);
        $this->db->group_by('fma.fvf_main_audit_id');
        $secondary_audit_data = $this->db->get('form_via_form_main_audit_answers AS fmaa')->result();

        //logo
        $logo = $this->FormViaFormReportModel->getLogoDetail($company_id);
        $logoCompany = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $logo;
        $logoUrl = (!empty($logo) && file_exists($logoCompany)) ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH.'company_logos/' . $logo : site_url() . "assets/image_used/logo_name.png";

        foreach($secondary_audit_data as $secondary_data){
            $all_number = $mobile_number_array;
            $approval_data = '';
            $this->db->select('fvf_main_field_name,answer,fvf_main_field_option_id,fvf_main_field_type,created_at');
            $main_audit_answer_data = $this->db->get_where('form_via_form_main_audit_answers fmaa',array('fmaa.fvf_main_audit_id' =>$secondary_data->linked_mainaudit_id))->result();
            $user_answers = reset(array_filter((is_array($main_audit_answer_data)?$main_audit_answer_data:[]), function($detail) {
                return $detail->fvf_main_field_type === "User";
            }));

            if(!empty($user_answers)){
                $user_details = $this->db->select('mobile_number')->get_where('users',array('deleted_at' => '0000-00-00 00:00:00','user_id'=>$user_answers->fvf_main_field_option_id))->row();
                if(!empty($user_details->mobile_number)){
                    $all_number[] = $user_details->mobile_number;
                    $all_number = array_unique($all_number);
                }
            }
            
            $this->db->select('(SELECT plant_name FROM plants WHERE plant_id = fma.plant_id) as plant_name,(SELECT department_name FROM departments WHERE department_id = fma.area_id) as area_name,(SELECT material_type FROM material_types WHERE materialtype_id = fma.sku_id) as sku_name');
            $main_audit_data = $this->db->get_where('form_via_form_main_audits fma',array('fma.fvf_main_audit_id' =>$secondary_data->linked_mainaudit_id))->row();
            
            $all_answers_array = $secondary_data->all_answers && is_string($secondary_data->all_answers) ? explode(',',$secondary_data->all_answers) : [];
            $avg_ans = array_sum($all_answers_array)/count($all_answers_array);
            $var = 0;
            foreach($all_answers_array as $answer)
            {
                $var += pow(($answer - $avg_ans), 2);
            }

            $secondary_form_data = $this->db->select('fvf_main_form_name,is_section_wise_audit,is_section_show')->get_where('form_via_form_main_forms',array('fvf_main_form_id'=>$secondary_data->secondary_form_id))->row();

            // find last secondary 
            $next_secondary_form = $this->db->get_where('form_via_form_node_connector',array('left_node_id' => $secondary_data->secondary_form_id , 'nodeName'=> 'secondary_form'))->row();
            if(empty($next_secondary_form)){
                continue;
            }
            else{
                $next_next_secondary_form = $this->db->get_where('form_via_form_node_connector',array('left_node_id' => $next_secondary_form->typeID , 'nodeName'=> 'secondary_form'))->row();
                if(empty($next_next_secondary_form)){
                    $approval_secondary_form_data = $this->db->select('fvf_main_form_name,is_section_wise_audit,is_section_show,assigned_users')->get_where('form_via_form_main_forms',array('fvf_main_form_id'=>$secondary_data->secondary_form_id))->row();

                    $json_data['type'] = 'secondary_form';
                    $json_data['secondary_form_id'] = $next_secondary_form->typeID;
                    $json_data['linked_mainaudit_id'] = $secondary_data->linked_mainaudit_id;
                    $json_data['fvf_section_id'] = '';
                    $json_data['is_section_show'] = '0';
                    $json_data['is_section_wise_audit'] = '0';
                    $json_data['module_id'] = $secondary_data->module_id;
                    $json_data['user_ids'] = $user_answers->fvf_main_field_option_id;
                    $json_data['base_path'] = 'https://hulnesa.dfos.co/app/';

                    $encodedJson = base64_encode(json_encode($json_data));
                    $approval_form_url = 'app/formviaform/wp_url?encoded_json='.$encodedJson;
                    $template_id = $approval_template_id;

                    $approval_data = ',
                    {
                        "type": "button",
                        "sub_type": "url",
                        "index": 0,
                        "parameters": [
                            {
                                "type": "text",
                                "text": "'.$approval_form_url.'"
                            }
                        ]
                    }';
                }
                else
                {
                    //not approval form
                }
            }
            //end

            $std_dev = (float)sqrt($var/count($all_answers_array));
            $encodedJson = 'Test';
            foreach ($all_number as $mobile_number) {   
                $whatsAppData = '{
                    "mobile": "'.$mobile_number.'",
                    "templateid": "'.$template_id.'", 
                    "template": {
                        "components": [{
                                "type": "header",
                                "parameters": [{
                                        "type": "image",
                                        "image": {
                                            "link": "'.$logoUrl.'"
                                        }
                                    }
                                ]
                            },
                            {
                                "type": "body",
                                "parameters": [
                                    {"type": "text","text": "'.$main_audit_data->plant_name.'"},
                                    {"type": "text","text": "'.$main_audit_data->area_name.'"},
                                    {"type": "text","text": "'.$main_audit_data->sku_name.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[0]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[1]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[2]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[3]->answer.'"},
                                    {"type": "text","text": "'.$secondary_data->updated_at.'"},
                                    {"type": "text","text": "'.$secondary_form_data->fvf_main_form_name.'"},
                                    {"type": "text","text": "'.count($all_answers_array).'"},
                                    {"type": "text","text": "'.(float)min($all_answers_array).'"},
                                    {"type": "text","text": "'.(float)max($all_answers_array).'"},
                                    {"type": "text","text": "'.round($avg_ans,2).'"},
                                    {"type": "text","text": "'.round($std_dev,2).' "}
                                ]
                            }'.$approval_data.'
                        ]
                    }
                }';
                $sendWhatsAppReturn = $this->sendWhatsAppMessage(json_decode($whatsAppData));
            }
           
        }
    }

    public function auditWhatsAppNotificationCRQS(){
        //http://localhost/dfos/cronjob/formviaform/crqs/audit-whatsapp
        //Every 5 minutes
        /*
        ----------- Audit Notitication --------
        -> To send whatsapp notification for CRQS
        */
        
        $module_id = '2';
        $company_id = '1';
        $mobile_number_array = array('8766312432','9706235229','8392900118','9455840436','9717519902');
        $nc_template_id = '1358901298150202';
        $non_nc_template_id = '766336015115822';

        $fromdate = date('Y-m-d H:i:s', strtotime('-5 minutes'));
        $todate = date('Y-m-d H:i:s');
        
        
        $where['fmas.updated_at >='] = $fromdate;
        $where['fmas.updated_at <='] = $todate;
        $where['fmas.deleted_at'] = '0000-00-00 00:00:00';
        $where['fmas.is_draft_save'] = '0';
        $where['fmas.is_secondary_audit'] = '1';
        $where['fmas.module_id'] = $module_id;

        $this->db->select("fmas.fvf_main_form_id AS secondary_form_id,fmap.fvf_main_form_id AS main_form_id,fmas.user_id AS secondary_user_id,fmas.module_id AS module_id,(SELECT plant_name FROM plants WHERE plant_id = fmap.plant_id) as plant_name,(SELECT department_name FROM departments WHERE department_id = fmap.area_id) as area_name,(SELECT material_type FROM material_types WHERE materialtype_id = fmap.sku_id) as sku_name,fmas.linked_mainaudit_id,fmas.fvf_main_audit_id as secondary_audit_id,fmas.created_at as secondary_created_at,fmas.updated_at as secondary_updated_at");
        $this->db->where($where);
        $this->db->join('form_via_form_main_audits AS fmap','fmas.linked_mainaudit_id = fmap.fvf_main_audit_id');
        $secondary_audit_data = $this->db->get('form_via_form_main_audits AS fmas')->result();
        
        $logo = $this->FormViaFormReportModel->getLogoDetail($company_id);
        $logoCompany = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $logo;
        $logoUrl = (!empty($logo) && file_exists($logoCompany)) ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH.'company_logos/' . $logo : site_url() . "assets/image_used/logo_name.png";
        
        foreach($secondary_audit_data as $secondary_data){
            $all_number = $mobile_number_array;
            $next_secondary_form = $this->db->get_where('form_via_form_node_connector',array('left_node_id' => $secondary_data->secondary_form_id , 'nodeName'=> 'secondary_form'))->row();
            if(empty($next_secondary_form)){
                continue;
            }
            $template_id = $non_nc_template_id;
            $this->db->select('fvf_main_field_name,answer,created_at,fvf_main_field_type,fvf_main_field_option_id');
            $main_audit_answer_data = $this->db->get_where('form_via_form_main_audit_answers fmaa',array('fmaa.fvf_main_audit_id' =>$secondary_data->linked_mainaudit_id))->result();
            $user_answers = reset(array_filter((is_array($main_audit_answer_data)?$main_audit_answer_data:[]), function($detail) {
                return $detail->fvf_main_field_type === "User";
            }));
            
            if(!empty($user_answers)){
                $user_details = $this->db->select('mobile_number')->get_where('users',array('deleted_at' => '0000-00-00 00:00:00','user_id'=>$user_answers->fvf_main_field_option_id))->row();
                if(!empty($user_details->mobile_number)){
                    $all_number[] = $user_details->mobile_number;
                    $all_number = array_unique($all_number);
                }
            }

            $this->db->select('fvf_main_field_name,answer,fvf_main_field_id,created_at');
            $secondary_audit_answer_data = $this->db->get_where('form_via_form_main_audit_answers fmaa',array('fmaa.fvf_main_audit_id' =>$secondary_data->secondary_audit_id))->result();
            
            $secondary_form_data = $this->db->select('fvf_main_form_name,is_section_wise_audit,is_section_show')->get_where('form_via_form_main_forms',array('fvf_main_form_id'=>$secondary_data->secondary_form_id))->row();
            

            // fvf_section_id
            $fvf_section_id = "";
            if($secondary_form_data->is_section_wise_audit == 1 && $secondary_form_data->is_section_show != 1){
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondary_data->secondary_form_id,"user_id"=>$secondary_data->user_id,"fvf_main_audit_id"=>$secondary_data->secondary_audit_id ?? ""));
                $fvf_section_id = $sectionData->fvf_section_id ?? "";

                if(!$fvf_section_id && $secondary_data->secondary_audit_id):
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondary_data->secondary_form_id,"user_id"=>$secondary_data->user_id));
                    $fvf_section_id = $sectionData->fvf_section_id;
                endif;
            }
            //end
            
            $no_answer_field_data = $this->db->select('fvf_main_field_info')->get_where('form_via_form_main_fields',array('fvf_main_field_id'=>$secondary_audit_answer_data[0]->fvf_main_field_id))->row();
            
            $image_answer = $secondary_audit_answer_data[5]->answer;
            $image_answer_array = explode(',',$image_answer);

            $this->load->model('ImageUpload');
            $answer_multi = array();
            foreach ($image_answer_array as $image) {
                $image_url_multi = '';
                if(!empty($image)){
                    $image_url_multi = $this->ImageUpload->getAnswerImageUrl($image,$secondary_data->secondary_created_at);
                }
                if($image_url_multi){
                    $answer_multi[] = $image_url_multi;
                }
            }
            $images = !empty($answer_multi)?implode(' ',$answer_multi):'No image Attached';
            //clearance form
            $this->db->select('*');
            $this->db->where("node1 = (SELECT node2 FROM form_via_form_node_connector WHERE fvf_main_form_id= ".$secondary_data->main_form_id." AND left_node_type = 'secondary_form' AND left_node_id = ".$secondary_data->secondary_form_id." AND nodeName = 'secondary_form')");
            $this->db->where(array('fvf_main_form_id' => $secondary_data->main_form_id,'left_node_type' => 'secondary_form'));
            $clearance_form = $this->db->get('form_via_form_node_connector')->row();

            $clearance_form_user = $this->db->select('assigned_users')->get_where('form_via_form_main_forms',array('fvf_main_form_id' => $clearance_form->fvf_main_form_id))->row();
            $json_data['type'] = 'secondary_form';
            $json_data['secondary_form_id'] = $clearance_form->left_node_id;
            $json_data['linked_mainaudit_id'] = $secondary_data->linked_mainaudit_id;
            $json_data['fvf_section_id'] = $fvf_section_id;
            $json_data['is_section_show'] = $secondary_form_data->is_section_show;
            $json_data['is_section_wise_audit'] = $secondary_form_data->is_section_wise_audit;
            $json_data['module_id'] = $secondary_data->module_id;
            $json_data['user_ids'] = $clearance_form_user->assigned_users;
            $json_data['base_path'] = 'https://hulnesa.dfos.co/app/';//site_url();;

            $encodedJson = base64_encode(json_encode($json_data));
            $clearance_form_url = 'app/formviaform/wp_url?encoded_json='.$encodedJson;
            //end

            //nc form
            $nc_where['fmaa.fvf_main_audit_id'] = $secondary_data->secondary_audit_id;
            $nc_where['fmaa.task_status <'] = 2;
            $nc_where['fmaa.is_nc_marked'] = 1;

            $this->db->select('fmaa.fvf_main_ans_id,fmaa.task_responsibility_id,mf.nc_form_id');
            $this->db->join('form_via_form_main_forms mf','mf.fvf_main_form_id = fmaa.fvf_main_form_id');
            $nc_form_data = $this->db->get_where('form_via_form_main_audit_answers fmaa',$nc_where)->row();

            $index = 0;
            $nc_template_data = '';
            if(!empty($nc_form_data)){
                $template_id = $nc_template_id;
                $nc_json_data['type'] = 'nc_closure';
                $nc_json_data['nc_id'] = $nc_form_data->fvf_main_ans_id;
                $nc_json_data['nc_form_id'] = $nc_form_data->nc_form_id;
                $nc_json_data['module_id'] = $secondary_data->module_id;
                $nc_json_data['user_ids'] = $nc_form_data->task_responsibility_id;
                $nc_json_data['base_path'] = 'https://hulnesa.dfos.co/app/';//site_url();
                 
                $ncEncodedJson = base64_encode(json_encode($nc_json_data));
                $nc_form_url = 'app/formviaform/wp_url?encoded_json='.$ncEncodedJson;


              
                if(!empty($nc_form_data->task_responsibility_id)){
                    $nc_user_details = $this->db->select('mobile_number')->get_where('users',array('mobile_number !='=>'','deleted_at' => '0000-00-00 00:00:00','user_id'=>$nc_form_data->task_responsibility_id))->row();
                    if(!empty($nc_user_details->mobile_number)){
                        $all_number[] = $nc_user_details->mobile_number;
                        $all_number = array_unique($all_number);
                    }
                } 


                $nc_template_data = '{
                    "type": "button",
                    "sub_type": "url",
                    "index": '.$index.',
                    "parameters": [
                        {
                            "type": "text",
                            "text": "'.$nc_form_url.'"
                        }
                    ]
                },';
                $index++;
            }
            foreach ($all_number as $mobile_number) {
                
                $whatsAppData = '
                {
                    "mobile": "'.$mobile_number.'",
                    "templateid": "'.$template_id.'",
                    "template": {
                        "components": [
                            {
                                "type": "header",
                                "parameters": [
                                    {
                                        "type": "image",
                                        "image": {
                                            "link": "'.$logoUrl.'"
                                        }
                                    }
                                ]
                            },
                            {
                                "type": "body",
                                "parameters": [
                                    {"type": "text","text": "'.$secondary_data->plant_name.'"},
                                    {"type": "text","text": "'.$secondary_data->area_name.'"},
                                    {"type": "text","text": "'.$secondary_data->sku_name.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[0]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[2]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[1]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[3]->answer.'"},
                                    {"type": "text","text": "'.$main_audit_answer_data[4]->answer.'"},
                                    {"type": "text","text": "'.$secondary_data->secondary_updated_at.'"},
                                    {"type": "text","text": "'.$secondary_form_data->fvf_main_form_name.'"},
                                    {"type": "text","text": "'.$no_answer_field_data->fvf_main_field_info.'"},
                                    {"type": "text","text": "'.$secondary_audit_answer_data[1]->answer.'"},
                                    {"type": "text","text": "'.$secondary_audit_answer_data[2]->answer.'"},
                                    {"type": "text","text": "'.$secondary_audit_answer_data[3]->answer.'"},
                                    {"type": "text","text": "'.$secondary_audit_answer_data[4]->answer.'"},
                                    {"type": "text","text": "'.$secondary_audit_answer_data[6]->answer.'"},
                                    {"type": "text","text": "'.$images.'"}
                                ]
                            },
                            '.$nc_template_data.'
                            {
                                "type": "button",
                                "sub_type": "url",
                                "index": '.$index.',
                                "parameters": [
                                    {
                                        "type": "text",
                                        "text": "'.$clearance_form_url.'"
                                    }
                                ]
                            }
                        ]
                    }
                }';
                $sendWhatsAppReturn = $this->sendWhatsAppMessage(json_decode($whatsAppData));
            }
            
        }
    }

    public function sendWhatsAppMessage($data){
        $apiKey = 'a0988915b63f6900312aa4f41c7c6d42a907a6e4';
    
        $curl = curl_init();
        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://app2.cunnekt.com/v1/sendnotification",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
                "API-KEY:{$apiKey}"
            ),
        ));
    
        $response = curl_exec($curl);
    
        curl_close($curl);
    
        return $response;
    }

    public function wp_url() {
        //do not delete this function #vipin
    }

    public function saveEmailLogFn($audit_data, $email_ids, $type)#SaveEmailLog
    {
        $argLog = array(
            "company_id"=>$audit_data->company_id,
            "module_id"=>$audit_data->module_id,
            "email_id"=>$email_ids,
            "type"=>$type,
            "success_flag"=>0
        );

        return $this->EmailModel->storeEmailLog($argLog);
    }

    public function updateEmailLogFn($emailLogId)#UpdateEmailLog
    {
        $argLog = array(
            "success_flag"=>1
        );
        
        $this->EmailModel->updateEmailLog($argLog, $emailLogId);
    }
}

?>