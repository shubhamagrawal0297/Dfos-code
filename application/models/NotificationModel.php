<?php

//@kiran@9092024#newfirebasenotificationnew
$autoloadPath = APPPATH . '../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}
//End@kiran

Class NotificationModel extends CI_Model
{
    protected $table_users = 'users';
    protected $table_notifications = 'notifications';

    public function Iphone($device_token,$message,$notification_key=null){

        //@kiran@09092024#newfirebasenotificationnew
        return $this->sendFCMnotification(array("token"=>$device_token,"message"=>$message,"notification_key"=>$notification_key,"device_type"=>'Iphone'));
        //end

        //echo "<pre>"; print_r($notification_key); die; 
        $this->iphone_FCM($device_token,$message,$notification_key);
        
        return "";

        //ini_set("display_errors", 1);
        
        if(isset($device_token) && $device_token != ""){
            
            $dev  = FCPATH.'pem/techfiles_dev.pem';
            $dist  = FCPATH.'pem/techfiles_dist.pem';

            $badge = (int)0;
            $sound = 'default';

            $body['aps'] = array('alert' => $message);

            if ($badge)
            $body['aps']['badge'] = $badge;
            if ($sound)
            $body['aps']['sound'] = $sound;
            $ctx = stream_context_create();

            if(APP_ENVIRONMENT =='DEV'){
                stream_context_set_option($ctx, 'ssl', 'local_cert', $dev);
                $fp = stream_socket_client('ssl://gateway.sandbox.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx); //dev
            }else{
                stream_context_set_option($ctx, 'ssl', 'local_cert', $dist);
                $fp = stream_socket_client('ssl://gateway.push.apple.com:2195', $err, $errstr, 60, STREAM_CLIENT_CONNECT, $ctx); //live
            }

            if (!$fp) 
            {
                print "Failed to connect $err $errstr \n";
                return;
            }

            $payload = json_encode($body);

            $msg = chr(0) . pack('n', 32) . pack('H*', $device_token) . pack('n', strlen($payload)) . $payload;
            var_dump($msg);
            $result = fwrite($fp, $msg, strlen($msg));
            if (!$result)
                echo '<p>Message not delivered ' . PHP_EOL . '!</p>';
            else
                echo '<p>Message successfully delivered ' . PHP_EOL . '!</p>';
            fclose($fp);
        }
    }

    public function Android($device_token,$message,$data_parameter=null){
        
        //@kiran@09092024#newfirebasenotificationnew
        return $this->sendFCMnotification(array("token"=>$device_token,"message"=>$message,"notification_key"=>$data_parameter,"device_type"=>'Android'));
        //end
        
        $url = 'https://fcm.googleapis.com/fcm/send';

        if($device_token !=''){
            $device_token = array_values(array_filter(explode(',',$device_token)));
        }
        
        $notification_data = (object) array("notification_type"=>"testing app");

        $fields = array (
            'registration_ids' => $device_token,
            'data' => array (
                "message" => $message,
                "notification_data"=>$notification_data
            )
        );

        /*$fields['data']['notification_type'] = "";
        if($data_parameter && $data_parameter['module_type'] == "audit"){
            $notification_type = $data_parameter['notification_type'];
            $module_id = $data_parameter['module_id'];
            $audit_unique_id = $data_parameter['audit_unique_id'] ? $data_parameter['audit_unique_id'] : "";
            $fields['data']['notification_type'] = $notification_type;
            $fields['data']['module_id'] = $module_id;
            $fields['data']['audit_unique_id'] = $audit_unique_id;
            $fields['data']['module_type'] = $data_parameter['module_type'];
        }*/


        if($data_parameter && $data_parameter['type'] == "audit"){
            $notification_type = $data_parameter['notification_type'];
            $module_id = $data_parameter['module_id'];
            $audit_unique_id = $data_parameter['audit_unique_id'] ? $data_parameter['audit_unique_id'] : "";
            $fields['data']['notification_type'] = $notification_type;
            $fields['data']['module_id'] = $module_id;
            $fields['data']['audit_unique_id'] = $audit_unique_id;
            $fields['data']['module_type'] = $data_parameter['module_type'];
            $fields['data']['form_id'] = $data_parameter['form_id'];
        }
        /*
        * Nilesh 24/04/2023
        * redirect to alarm trigger list 
        */
        if($data_parameter && $data_parameter['type'] == "alarm"){
            $notification_type = $data_parameter['notification_type'];
            $module_id = $data_parameter['module_id'];
            $alarm_id = $data_parameter['alarm_id'] ? $data_parameter['alarm_id'] : "";
            $fields['data']['notification_type'] = $notification_type;
            $fields['data']['module_id'] = $module_id;
            $fields['data']['alarm_id'] = $alarm_id;
            // $fields['data']['module_type'] = $data_parameter['module_type'];
        }
        // end

        $fields = json_encode ( $fields );
        
        $this->config->load('firebase');
        $firebaseApiKey = $this->config->item('firebase_legacy_api_key');
        if (empty($firebaseApiKey)) {
            return false;
        }

        $headers = array (
                'Authorization: key=' . $firebaseApiKey,
                'Content-Type: application/json'
        );
        
        $ch = curl_init ();
        curl_setopt ( $ch, CURLOPT_URL, $url );
        curl_setopt ( $ch, CURLOPT_POST, true );
        curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
        curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
        curl_setopt ( $ch, CURLOPT_POSTFIELDS, $fields );

        $result = curl_exec ( $ch );
        
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }
                
        curl_close ( $ch );
        
    }

    //@kiran@09092024#newfirebasenotificationnew
    public function sendFCMnotification($arg){
        try
        {
            //User inputs
            $token = $arg['token'];
            $message = $arg['message'];
            $notification_key = $arg['notification_key'];
            $device_type = $arg['device_type']; // Android , Iphone
            
            //Credentials
            $this->config->load('firebase');
            $projectId = $this->config->item('firebase_project_id');
            $serviceAccountPath = $this->config->item('firebase_service_account_path');
            if (empty($projectId) || empty($serviceAccountPath) || !file_exists($serviceAccountPath)) {
                return false;
            }
            $serviceAccount = json_decode(file_get_contents($serviceAccountPath), true);
            if (empty($serviceAccount)) {
                return false;
            }

            //@kiran@29112024 - Check class added before loading Get access token oauth2
            if (class_exists('Google\Auth\Credentials\ServiceAccountCredentials') && class_exists('GuzzleHttp\Client')) {
                $googleAuthClass = 'Google\Auth\Credentials\ServiceAccountCredentials';
                $guzzleHttpClass = 'GuzzleHttp\Client';
            }
            if (!$googleAuthClass || !$guzzleHttpClass) {
                return false;
            }
            //End

            $googleAuthClass = 'Google\Auth\Credentials\ServiceAccountCredentials';
            $guzzleHttpClass = 'GuzzleHttp\Client';
            $scopes = ['https://www.googleapis.com/auth/firebase.messaging'];
            $credentials = new $googleAuthClass($scopes, $serviceAccount);
            $accessToken = $credentials->fetchAuthToken()['access_token'];

            //Data used in app to redirect to screen
            if($notification_key):
                $notification_data = array(
                    "notification_type" => $notification_key['notification_type'], 
                    "module_id" => $notification_key['module_id'], 
                    "audit_unique_id" => $notification_key['audit_unique_id'], 
                    "module_type" => $notification_key['module_type'], 
                    "form_id" => $notification_key['form_id'],
                    "alarm_id"=>$notification_key['alarm_id'] ? $notification_key['alarm_id'] : ''
                );
            endif;
            $notification_data = $notification_key ? json_encode($notification_key) : '';
            
            // HTTP v1 API (New)
            $url = "https://fcm.googleapis.com/v1/projects/$projectId/messages:send";
            $data = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => 'DFOS',
                        'body' => $message,
                    ],
                    'data' => (object) [
                        'notification_data'=> $notification_data
                    ]
                ]
            ];

            $client = new $guzzleHttpClass();
            $response = $client->post($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ],
                'body' => json_encode($data),
            ]);
            
            //$response->getBody()->getContents()
            return true; //@kiran@11092024 - return true always to store log in to notifications table
        }
        catch(Exception $e)
        {
            return true; //@kiran@11092024 - return true always to store log in to notifications table
        }
    }
    //End

    /* Notification function code start*/
    
    public function checksheetAuditApproverNotificationSend($noti_arg)
    {
        $message = $noti_arg['name']." has submmited audit for your approval.";

        $res = $this->db->query("SELECT approver_id FROM checksheet_approvers WHERE checksheet_id = '".$noti_arg['checksheet_id']."'");
        $result = $res->result();
        if($result && $result !='' && !empty($result)){
            foreach ($result as $key => $value) {

                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);

                /* Store notification*/
                $array_arg = array("sender_id"=>$noti_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>"Audit Approver","message"=>$message,"type"=>"audit_approval");
                /* end */

                if($user_data->device_android !=''){
                    $this->Android($user_data->device_android,$message);
                    $this->storeNotification($array_arg);
                }
                if($user_data->device_iphone !=''){
                    $this->Iphone($user_data->device_iphone,$message);
                    $this->storeNotification($array_arg);
                }
            }
        }
    }
    
    public function sendNotificationTaskResponsibility($noti_arg)
    {
        $message = $noti_arg['name']." has assigned you task.";

        $task_user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$noti_arg['task_responsibility_id']);

        if($task_user_data !=''){

            /* Store notification*/
            $array_arg = array("sender_id"=>$noti_arg['user_id'],"receiver_id"=>$noti_arg['task_responsibility_id'],"subject"=>"Task Assigned","message"=>$message,"type"=>"nc_raised");
            /* end */
            
            if($task_user_data->device_android !=''){
                $this->Android($task_user_data->device_android,$message);
                $this->storeNotification($array_arg);
            }
            if($task_user_data->device_iphone !=''){
                $this->Iphone($task_user_data->device_iphone,$message);
                $this->storeNotification($array_arg);
            }
        }
    }
    
    public function sendNotificationTaskAssigneUser($noti_arg)
    {
        $message = $noti_arg['name']." has completed task which has been assigned by you.";
        
        if(isset($noti_arg['table']) && $noti_arg['table']){
            $table = $noti_arg['table'];
        }else{
            $table = "checksheet_audits";
        }
        
        $res = $this->db->query("SELECT user_id FROM $table WHERE audit_id = '".$noti_arg['audit_id']."'");
        
        if($res->num_rows() > 0){

            $task_assigne_user = $res->row();

            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);

            /* Store notification*/
            $array_arg = array("sender_id"=>$noti_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>"Task Completed","message"=>$message,"type"=>"nc_closed");
            /* end */
            
            if($user_data->device_android !=''){
                $this->Android($user_data->device_android,$message);
                $this->storeNotification($array_arg);
            }
            
            if($user_data->device_iphone !=''){
                $this->Iphone($user_data->device_iphone,$message);
                $this->storeNotification($array_arg);
            }
        }
    }
    
    public function storeNotification($array_arg)
    {
        $insert_data = array(
            "sender_id"=>$array_arg['sender_id'],
            "receiver_id"=>$array_arg['receiver_id'],
            "module_id"=>$array_arg['module_id'] ? $array_arg['module_id'] : null,
            "subject"=>$array_arg['subject'],
            "message"=>$array_arg['message'],
            "notification_type"=>$array_arg['type'] ? $array_arg['type'] : null,
            "parameter_json"=>$array_arg['parameter_json'] ? $array_arg['parameter_json'] : NULL,
            "created_at"=>CURRENT_DATETIME,
        );
        $this->Sitefunction->insertData("notifications",$insert_data);
    }
    
    public function getNotificationHistory()
    {
        $company_id = $this->session->userdata('company_data')['company_id'];
        
        $this->db->select('nt.*,CONCAT(sd.firstname," ",sd.lastname) as sender_name,CONCAT(rv.firstname," ",rv.lastname) as receiver_name,sd.company_id')
            ->from($this->table_notifications." nt")
            ->join("users sd", 'nt.sender_id = sd.user_id')
            ->join("users rv", 'nt.receiver_id = rv.user_id')
            ->where("(sd.company_id = ".$company_id." OR nt.sender_id = 1)")
            ->group_by("nt.id");

        $res = $this->db->get($this->table_notifications);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function sendAuditScheduleNotification($array_arg)
    {
        /* Store notification*/
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$array_arg['user_id']);

        if($user_data !=''){

            $schedule_date = $array_arg['schedule_date'];
            $message = "Admin has assigned you audit schedule for date(".$schedule_date.")";

            $array_arg = array("sender_id"=>1,"receiver_id"=>$user_data->user_id,"subject"=>"Audit Scheduled","message"=>$message,"type"=>"audit_scheduled","module_id"=>$array_arg['module_id']);

            /* end */

            if($user_data->device_android !=''){
                $this->Android($user_data->device_android,$message);
                $this->storeNotification($array_arg);
            }

            if($user_data->device_iphone !=''){
                $this->Iphone($user_data->device_iphone,$message);
                $this->storeNotification($array_arg);
            }
        }
    }

    public function sendDueDateNotificationTaskResponsibility($noti_arg)
    {        
        $task_user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$noti_arg['task_responsibility_id']);

        if($task_user_data !=''){

            $message = $task_user_data->firstname." ".$task_user_data->lastname." please submit your task";

            /* Store notification*/
            $array_arg = array("sender_id"=>$noti_arg['user_id'],"receiver_id"=>$noti_arg['task_responsibility_id'],"subject"=>"Task taget date remainder","message"=>$message,"type"=>"nc_duedate");
            /* end */
            
            if($task_user_data->device_android !=''){
                $this->Android($task_user_data->device_android,$message);
                $this->storeNotification($array_arg);
            }
            if($task_user_data->device_iphone !=''){
                $this->Iphone($task_user_data->device_iphone,$message);
                $this->storeNotification($array_arg);
            }
        }
    }

    public function sendScheduleAuditRemainderNotification($noti_arg)
    {        
        $message = $noti_arg['name']." you have audit schedule today.";
        /* Store notification*/
        $array_arg = array("sender_id"=>1,"receiver_id"=>$noti_arg['user_id'],"subject"=>"Audit schedule remainder","message"=>$message,"type"=>"audit_schedule_remainder");
        /* end */
        
        if($noti_arg['device_android'] !=''){
            $this->Android($noti_arg['device_android'],$message);
            $this->storeNotification($array_arg);
        }
        if($noti_arg['device_iphone'] !=''){
            $this->Iphone($noti_arg['device_iphone'],$message);
            $this->storeNotification($array_arg);
        }
    }

    public function sendNotificationMeetingTaskUser($noti_arg)
    {
        $message = $noti_arg['name']." assigned you task for meeting.";
        /* Store notification*/
        $array_arg = array("sender_id"=>$noti_arg['user_id'],"receiver_id"=>$noti_arg['task_responsibility_id'],"subject"=>"Meeting Task Assigned","message"=>$message,"type"=>"meeting_assigned");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$noti_arg['task_responsibility_id']);

        /* end */
        
        if($user_data->device_android !=''){
            $this->Android($user_data->device_android,$message);
            $this->storeNotification($array_arg);
        }
        if($user_data->device_iphone !=''){
            $this->Iphone($user_data->device_iphone,$message);
            $this->storeNotification($array_arg);
        }
    }

    public function sendTagsResponsibilityNotification($array_arg)
    {
        $message = $noti_arg['assigned_by']." just assigned you tags.";
        $insert_noti = array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$array_arg['assignto_id'],"subject"=>"Tags Assigned","message"=>$message,"type"=>"tags_assigned");
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$noti_arg['assignto_id']);
        if($user_data->device_android !=''){
            $this->Android($user_data->device_android,$message);
            $this->storeNotification($insert_noti);
        }
        if($user_data->device_iphone !=''){
            $this->Iphone($user_data->device_iphone,$message);
            $this->storeNotification($insert_noti);
        }
    }


    public function sendNotificationinfoModelPopup($post = array())
    {
        if(!empty($post)){

            $message = !empty($post['message']) ? $post['message'] : '';
            $subject = !empty($post['subject']) ? $post['subject'] : '';
            $user_id = !empty($post['user_id']) ? $post['user_id'] : '';
            $module_id = !empty($post['module_id']) ? $post['module_id'] : '';
            $alarm_id = !empty($post['alarm_id']) ? $post['alarm_id'] : '';


            $user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
            // echo "<pre>";print_r($user);exit();

            if($user !=''){

                /* Store notification*/
                $array_arg = array("sender_id"=>1, "receiver_id"=>$user_id, "subject"=>$subject, "message"=>$message, "type"=>"info_popup", "module_id"=>$module_id);
                /* end */
                /*
                * Nilesh 24/04/2023
                * redirect to Alarm trigger list page 
                */
                if($alarm_id != ''){
                    $data_parameter = array("type"=>"alarm","notification_type"=>"iot_alarm","module_id"=>$module_id,"alarm_id"=>$alarm_id);
                }else{
                    $data_parameter = NULL;
                }
                // end
                if($user->device_android !=''){
                    $this->Android($user->device_android,$message,$data_parameter);
                    $this->storeNotification($array_arg);
                }
                if($user->device_iphone !=''){
                    $this->Iphone($user->device_iphone,$message,$data_parameter);
                    $this->storeNotification($array_arg);
                }
            }
        }
        
    }
    

    /* New changes 11-01-2021 (kiran) */

    public function sendNotificationToFVFsubFormUsers($array_arg, $data = null)
    {   
        $insert_noti = array("sender_id"=>$array_arg->sender_id,"receiver_id"=>$array_arg->receiver_id,"subject"=>$array_arg->subject,"message"=>$array_arg->message,"type"=>$array_arg->type,"module_id"=>$array_arg->module_id,"notification_parameters"=>$notification_parameters); 
        $this->db->select("module_id,module_name,module_type");
        $this->db->where("module_id",$array_arg->module_id);
        $modulequery = $this->db->get("modules");
        $data_modulequery = $modulequery->num_rows() > 0 ? $modulequery->result() : array(); 
        $module_type = $data_modulequery[0]->module_type ? $data_modulequery[0]->module_type : '';  


        // parameter added while sending notification (subhanshu)
        $data_parameter = array("module_id"=>$array_arg->module_id, "audit_unique_id" => $data['fvf_main_audit_id'], "module_type"=>$module_type, "form_id" => $data['fvf_main_form_id'], "notification_type" => 'mainform_audit_submitted' , "type" => "audit");
                    
        //echo "<pre>"; print_r($data_parameter); die;


        if($array_arg->device_android !=''){
    
            $this->Android($array_arg->device_android,$array_arg->message,$data_parameter);
            $this->storeNotification($insert_noti);
        }
        if($array_arg->device_iphone !=''){
            $this->Iphone($array_arg->device_iphone,$array_arg->message);
            $this->storeNotification($insert_noti);
        }
    }

    public function checksheetAuditNotification($array_arg)
    {
        $user_id = $array_arg['user_id'];
        $audit_unique_id = isset($array_arg['audit_unique_id']) ? $array_arg['audit_unique_id'] : "";
        $name = $array_arg['name'];
        $send_notification = !empty( $array_arg['send_notification']) ? $array_arg['send_notification'] :[];

        if(isset($array_arg['checksheet_id']) && $array_arg['checksheet_id']){
            $checksheet_id = $array_arg['checksheet_id'];
            $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        }
        
        if(in_array('approver', $send_notification)){
            
            $subject_store = "Checksheet Audit Approver";
            $notification_users = $checksheet_data->checksheet_approvers ? explode(',',$checksheet_data->checksheet_approvers) : array();
            $message = $name." has submitted audit for your approval.";

            $parameter_object = array("module_type"=>"audit","notification_type"=>"checksheet_approver","module_id"=>$checksheet_data->module_id,"audit_unique_id"=>$audit_unique_id);

            if($notification_users){
                foreach ($notification_users as $key => $value) {
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
                    if($user_data && $user_data->is_push_notification == 1){
                        $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"audit_approval_complaince","module_id"=>$checksheet_data->module_id);
                        if($user_data->device_android){
                            $this->Android($user_data->device_android,$message,$parameter_object);
                            $this->storeNotification($array_arg);
                        }
                        if($user_data->device_iphone){
                            $this->Iphone($user_data->device_iphone,$message);
                            $this->storeNotification($array_arg);
                        }
                    }
                }
            }
        }
        if(in_array('monitor', $send_notification)){

            $subject_store = "Checksheet Audit Monitor";
            $notification_users = $checksheet_data->checksheet_monitor_users ? explode(',',$checksheet_data->checksheet_monitor_users) : array();
            $message = $name." has submitted audit.";

            $parameter_object = array("module_type"=>"audit","notification_type"=>"checksheet_monitor","module_id"=>$checksheet_data->module_id,"audit_unique_id"=>$audit_unique_id);

            if($notification_users){
                foreach ($notification_users as $key => $value) {
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
                    if($user_data && $user_data->is_push_notification == 1){
                        $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"audit_monitor_complaince","module_id"=>$checksheet_data->module_id);
                        if($user_data->device_android){
                            $this->Android($user_data->device_android,$message,$parameter_object);
                            $this->storeNotification($array_arg);
                        }
                        if($user_data->device_iphone){
                            $this->Iphone($user_data->device_iphone,$message);
                            $this->storeNotification($array_arg);
                        }
                    }
                }
            }
        }
        if(in_array('action_assigned', $send_notification)){
            
            $responsibility_id = $array_arg['responsibility_id'];
            $audit_id = $array_arg['audit_id'];
            
            $subject_store = "Action Assigned";
            $message = $name." has assigned you task.";

            $parameter_object = array("module_type"=>"audit","notification_type"=>"checksheet_action_assigned","module_id"=>$checksheet_data->module_id,"audit_unique_id"=>$audit_unique_id);

            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$responsibility_id);
            if($user_data && $user_data->is_push_notification == 1){
                $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"nc_raised_complaince","module_id"=>$checksheet_data->module_id);
                if($user_data->device_android){
                    $this->Android($user_data->device_android,$message,$parameter_object);
                    $this->storeNotification($array_arg);
                }
                if($user_data->device_iphone){
                    $this->Iphone($user_data->device_iphone,$message);
                    $this->storeNotification($array_arg);
                }
            }
        }
        if(in_array('action_completed', $send_notification)){
            
            $assignee_id = $array_arg['assignee_id'];
            $audit_id = $array_arg['audit_id'];
            
            $subject_store = "Action Completed";
            $message = $name." has completed task which has been assigned by you.";

            $parameter_object=null;
            if($audit_id){
                $audit_data = $this->Sitefunction->getIdWiseData("checksheet_audits","audit_id",$audit_id);
                $parameter_object = array("module_type"=>"audit","notification_type"=>"checksheet_action_completed","module_id"=>$audit_data->module_id,"audit_unique_id"=>$audit_data->audit_unique_id);
            }
            
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$assignee_id);
            if($user_data && $user_data->is_push_notification == 1){
                $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"nc_closed_complaince","module_id"=>$audit_data->module_id);
                if($user_data->device_android){
                    $this->Android($user_data->device_android,$message,$parameter_object);
                    $this->storeNotification($array_arg);
                }
                if($user_data->device_iphone){
                    $this->Iphone($user_data->device_iphone,$message);
                    $this->storeNotification($array_arg);
                }
            }
        }
        if(in_array('audit_approved', $send_notification)){
            
            $res = $this->db->query("SELECT user_id,audit_unique_id,module_id FROM checksheet_audits WHERE audit_unique_id = '".$audit_unique_id."'");

            if($res->num_rows() > 0){

                $audited_user_id = $res->row()->user_id;
                
                $subject_store = "Audit Approved";
                $approve_action_status = $array_arg['approve_status'] == 1 ? "approved" : "rejected";
                $message = "Your audit has been ".$approve_action_status." by ".$name;

                $parameter_object = array("module_type"=>"audit","notification_type"=>"checksheet_audit_approved","module_id"=>$res->row()->module_id,"audit_unique_id"=>$res->row()->audit_unique_id);
                
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$audited_user_id);
                if($user_data && $user_data->is_push_notification == 1){
                    $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"audit_approved_complaince","module_id"=>$res->row()->module_id);
                    if($user_data->device_android){
                        $this->Android($user_data->device_android,$message,$parameter_object);
                        $this->storeNotification($array_arg);
                    }
                    if($user_data->device_iphone){
                        $this->Iphone($user_data->device_iphone,$message);
                        $this->storeNotification($array_arg);
                    }
                }
            }
        }
    }

    public function sendNotificationSubFormSubmission($array_arg)
    {
        $mainaudit = $this->Sitefunction->getIdWiseData("form_via_form_main_audits","fvf_main_audit_id",$array_arg['fvf_main_audit_id']);

        $subform = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$array_arg['fvf_sub_form_id']);

        if($mainaudit && $subform && $mainaudit->user_id){

            $mainaudit_auditor = $mainaudit->user_id;
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$mainaudit_auditor);

            $message = $array_arg['name']." just submitted ".$subform->fvf_sub_form_name. "  form assigned by you.";

            $insert_noti = array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>"Sub Form Audited","message"=>$message,"type"=>"subform_submission","module_id"=>$subform->module_id);

            if($user_data->device_android !=''){
                $this->Android($user_data->device_android,$message);
                $this->storeNotification($insert_noti);
            }
            if($user_data->device_iphone !=''){
                $this->Iphone($user_data->device_iphone,$message);
                $this->storeNotification($insert_noti);
            }
        }
    }
    
    public function getUserNotificationListApi($array_arg){
        $user_id = $array_arg['user_id'];

        $this->db->where("(sender_id = $user_id OR receiver_id = $user_id)");
        if(isset($array_arg['fromdate']) && isset($array_arg['todate'])){
            $this->db->where("DATE(created_at) BETWEEN '".$array_arg['todate']."' AND '".$array_arg['fromdate']."'");
        }

        if(isset($array_arg['offset']) && $array_arg['offset'] >= 0){
            $this->db->limit($array_arg['pagelimit'],$array_arg['offset']);
        }

        $this->db->order_by("created_at","desc");
        $res = $this->db->get("notifications");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function sendProcessScheduleUserNotification($array_arg){
        
        $schedule_user = $array_arg['schedule_user'];
        $mainform = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg['fvf_main_form_id']);
        
        
        $user_query = $this->db->query("SELECT user_id,email,device_iphone,device_android,CONCAT(firstname,lastname) as name,company_id FROM users WHERE user_id IN (".$schedule_user.")");

        if($user_query->num_rows() > 0){

            $schedule_userdata = $user_query->result();
            
            foreach ($schedule_userdata as $key => $value) {
                
                $message = "Admin just assigned you schedule for ".$mainform->fvf_main_form_name;
                $subject = "Form via form : Schedule assigned";
                
                $notification_parameters = json_encode(array("module_id"=>$module_id));
                $insert_noti = array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$value->user_id,"subject"=>$subject,"message"=>$message,"type"=>"mainform_schedule","module_id"=>$array_arg['module_id'],"notification_parameters"=>$notification_parameters);
                if($value->device_android !=''){
                    $this->Android($value->device_android,$message);
                    $this->storeNotification($insert_noti);
                }
                if($value->device_iphone !=''){
                    $this->Iphone($value->device_iphone,$message);
                    $this->storeNotification($insert_noti);
                }

                if($value->email && $value->is_email_notification == 1){
                    $subject = "Form via form : Schedule assigned";
                    $message_email = "";
                    $message_email .="<p>Dear ".$value->name."</p>";
                    $message_email .= "<p>".$message."</p>";
                    $message_email .="<p>Form name : ".$mainform->fvf_main_form_name."</p>";
                    $email = $value->email;
                    $res = $this->EmailModel->sendEmail($email,null,$subject,$message_email);
                    
                    if($res):
                        $arg_lg = array("company_id"=>$value->company_id,"module_id"=>$array_arg['module_id'],"email_id"=>$value->email,"type"=>"mainform_schedule","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }

            }
        }
    }

    public static function iphone_FCM($device_token, $message , $notification_key = null){

        //firebase server url to send the curl request
        $url = 'https://fcm.googleapis.com/fcm/send';
        
        $CI =& get_instance();
        $CI->config->load('firebase');
        $firebaseApiKey = $CI->config->item('firebase_legacy_api_key');
        if (empty($firebaseApiKey)) {
            return false;
        }
        
        //To Do : details added to the array of object type for redirection 
        $notification_data = (object) array("notification_type" => $notification_key['notification_type'], "module_id" => $notification_key['module_id'], "audit_unique_id" => $notification_key['audit_unique_id'], "module_type" => $notification_key['module_type'], "form_id" => $notification_key['form_id']); 

        /*
        * Nilesh 24/04/2023
        * Redirect to Alarm trigger list 
        */
        if($notification_key && $notification_key['type'] == "alarm"){
            $notification_type = $notification_key['notification_type'];
            $module_id = $notification_key['module_id'];
            $alarm_id = $notification_key['alarm_id'] ? $notification_key['alarm_id'] : "";

            $notification_data = (object) array("notification_type"=>$notification_type,"module_id"=>$module_id,"alarm_id"=>$alarm_id,"module_type"=>"");
        }
        // end

        $fields = array(
            'to' => $device_token,
            'priority' => 'high',
            'data' => array(
                'title' => $message, 
                'body' =>$message,
                'notification_data' =>$notification_data
            ),
            'notification' => array('body' => $message, 'title'=>$message)
        );
        
        
        //building headers for the request
        $headers = array(
            'Authorization: key='.$firebaseApiKey,
            'Content-Type: application/json'
        );
        
        
        //To Do : add debugger to render field detail
        //echo "<pre>"; print_r($fields); 
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);#This is required to match some conditions
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
 
        $result = curl_exec($ch);
                
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        return $result;
    }

    #Mitesh-18march2024
    public function assignDynamicVariableValue($text,$data)
    { 
        $dynamicEmailVariables = $this->dynamicEmailVariables();
        foreach ($dynamicEmailVariables as $key=>$value) {
           
            foreach($data as $subDataKey=>$subDataValue)
            {
                if($dynamicEmailVariables[$key]['replaceBy'] == $subDataKey)
                {
                    $replaceText = $subDataValue->{$dynamicEmailVariables[$key]['replaceKey']};

                    if(isset($dynamicEmailVariables[$key]['format']))
                    {
                        if($dynamicEmailVariables[$key]['format']=='datetime')
                        {
                            $replaceText = $replaceText?date("d-m-Y H:i:s",strtotime($replaceText)):' NA';
                        }
                        else if($dynamicEmailVariables[$key]['format']=='date')
                        {
                            $replaceText = $replaceText?date("d-m-Y",strtotime($replaceText)):' NA ';
                        }
                    }

                    $text = str_replace($key, $replaceText , $text);
                }
            }
        }
        return $text;
    }

    public function dynamicRuleNotifyTemplate($arg){
        $templateSlug = $arg['template_slug'];
        $auditData = $arg['audit_data'];
        $approverData = isset($arg['approver_data'])?$arg['approver_data']:false;
        $taskData = isset($arg['task_data'])?$arg['task_data']:false;
        $module_id = $auditData->module_id;
        $type = $arg['type'] ? $arg['type'] : "";
        $emailLogId = (isset($arg['emailLogId']) && $arg['emailLogId']) ? $arg['emailLogId']: null;

        #Step1-Get email trigger data from templateSlug
        $emailTrigger = $this->Sitefunction->fetchDataSingleRow("email_triggers",array(
            "slug"=>$templateSlug,
            "deleted_at"=>"0000-00-00 00:00:00"
        ));
        //print_r($emailTrigger);die;

        if($emailTrigger)
        {
            #step1-get email template rules
            $filterRuleFindInSet = [
                "column"=>"checksheet_id",
                "value"=>$auditData->form_id
            ];
            $emailTemplateRules = $this->Sitefunction->fetchDataSingleRow(
                "module_email_template_rules",
                array(
                    "module_id"=>$module_id,
                    "trigger_on_id"=>$emailTrigger->id,
                    "status"=>1,
                    "deleted_at"=>"0000-00-00 00:00:00"
                ),
                null,
                $filterRuleFindInSet
            );
            //print_r($emailTemplateRules);die;

            if($emailTemplateRules)
            {
                #Step3-get template
                $templateData = $this->Sitefunction->fetchDataSingleRow("module_email_templates",array(
                    "id"=>$emailTemplateRules->template_id,
                    "module_id"=>$module_id,
                    "deleted_at"=>"0000-00-00 00:00:00"
                ));

                if(!$templateData)
                {
                    #Step3-get default template from email trigger if template data not found
                    $templateData = $this->getDefaultEmailTemplate($module_id,$emailTrigger);
                }
            }
            else
            {
                #Step3-get default template from email trigger if emailTemplateRules data not found
                $templateData = $this->getDefaultEmailTemplate($module_id,$emailTrigger);
            }
            //print_r($templateData);die;

            if($templateData)
            {    
                $auditData->site_url = site_url();
                $replaceData = [
                    'audit_data'=>$auditData,
                    'task_data'=>$taskData,
                    'approver_data'=>$approverData,
                ];

                if($emailTrigger->show_to_users_field && $emailTemplateRules && $emailTemplateRules->to_users) #attach to users list
                {
                    $templateData->to_user_ids = $emailTemplateRules->to_users; 
                    $usrq = $this->db->query("SELECT group_concat(email) as email_ids FROM users WHERE user_id IN (".$emailTemplateRules->to_users.") AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = 1");
                    $templateData->to_mailds = $usrq->num_rows() > 0 ? $usrq->row()->email_ids : "";  
                }

                if($type == "mail" || $type == "both"){
                    $content = $this->assignDynamicVariableValue($templateData->mail_content,$replaceData);            
            
                    if($emailLogId)
                    {
                        #identify the <a> tag from content and append email_log_id to it
                        $content = $this->extractAnchorLinks($content,$emailLogId);
                    }

                    $templateData->content = $content;
                    $templateData->cc_mailds = "";

                    if($emailTemplateRules && $emailTemplateRules->cc_users){
                        $usrq = $this->db->query("SELECT group_concat(email) as email_ids FROM users WHERE user_id IN (".$emailTemplateRules->cc_users.") AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = 1");
                        $templateData->cc_mailds = $usrq->num_rows() > 0 ? $usrq->row()->email_ids : "";
                    }

                    $templateData->subject = $this->assignDynamicVariableValue($templateData->mail_subject,$replaceData);
                }
                
                if(($type == 'push_notification' || $type == "both") && $templateData->send_push)
                {
                    $templateData->push_message = $this->assignDynamicVariableValue($templateData->push_message,$replaceData);
                }

                return $templateData;
            }
        }
        return false;
    }

    public function getDefaultEmailTemplate($module_id,$emailTrigger)
    {
        return (object) [
            "module_id"=>$module_id,
            "template_name"=>"Default Template for {$emailTrigger->trigger_name}",
            "send_push"=>1,
            "push_message"=>$emailTrigger->default_push_message,
            "mail_subject"=>$emailTrigger->default_mail_subject,
            "mail_content"=>$emailTrigger->default_mail_content,
            "send_attachment"=>1,
            "default_template"=>true
        ];
    }

    //@kiran@20072023 - Notification Dynamic template
    public function dynamicNotifyTemplate($arg){
        $template_id = $arg['template_id'];
        $module_id = $arg['module_id'];
        $type = $arg['type'] ? $arg['type'] : "";
        $contentvar = $arg['contentvar'];
        $emailLogId = (isset($arg['emailLogId']) && $arg['emailLogId']) ? $arg['emailLogId']: null;

        $templateData = $this->Sitefunction->fetchData("notify_templates",array("template_id"=>$template_id,"module_id"=>$module_id))[0] ?? "";
        
        if(!$templateData)return false;

        if($type == "mail"):
            $content = $templateData->content;            
            foreach ($contentvar as $key => $value) {
                $placeholder = '{' . $key . '}';
                $content = str_replace($placeholder, $value, $content);
            }

            if($emailLogId)
            {
                #identify the <a> tag from content and append email_log_id to it
                $content = $this->extractAnchorLinks($content,$emailLogId);
            }
            $templateData->content = $content;
                        
            $templateData->cc_mailds = "";
            if($templateData->cc_user_ids):
                $usrq = $this->db->query("SELECT group_concat(email) as email_ids FROM users WHERE user_id IN (".$templateData->cc_user_ids.") AND deleted_at = '0000-00-00 00:00:00' AND is_email_notification = 1");
                $templateData->cc_mailds = $usrq->num_rows() > 0 ? $usrq->row()->email_ids : "";
            endif;

        endif;

        $subject = $templateData->subject;
        foreach ($contentvar as $key => $value) {
            $placeholder = '{' . $key . '}';
            $subject = str_replace($placeholder, $value, $subject);
        }
        $templateData->subject = $subject;

        return $templateData;
    }

    function extractAnchorLinks($htmlContent,$emailLogId) {
        // Create a DOMDocument instance
        $dom = new DOMDocument();
        $dom->loadHTML('<?xml encoding="UTF-8">' . $htmlContent);
        // Load HTML content, suppressing errors for malformed HTML
        //@$dom->loadHTML($htmlContent);
    
        // Get all anchor tags
        $anchorTags = $dom->getElementsByTagName('a');
    
        // Iterate over each anchor tag
        foreach ($anchorTags as $tag) {
            // Get the href attribute value
            $href = $tag->getAttribute('href');
            // Add the href to the links array if it's not empty
            if (!empty($href)) {
                // Append the additional GET parameter to the href
                $newHref = $this->addParamToUrl($href, $emailLogId);
                // Update the href attribute of the anchor tag
                $tag->setAttribute('href', $newHref);
            }
        }
        $updatedHtmlContent = $dom->saveHTML();
        return $updatedHtmlContent;
    }
    
    // Function to add a parameter to a URL
    function addParamToUrl($url, $param) {
        // Check if the URL already has a query string
        $separator = (parse_url($url, PHP_URL_QUERY) == NULL) ? '?' : '&';
        // Append the parameter to the URL
        return $url . $separator . http_build_query(array('email_log_id' => $param));
    }

    public function dynamicEmailVariables()
    {
        return [
            #form related fields
            '{form_id}'=>[
                'description'=>'To replace form id',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'form_id'
            ],
            '{form_name}'=>[
                'description'=>'To replace form name',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'form_name'
            ],

            #Audit related fields
            '{audit_id}'=>[
                'description'=>'To replace audit id',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'audit_id'
            ],
            '{audited_by}'=>[
                'description'=>'To replace audited by name',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'audited_by'
            ],
            '{date}'=>[
                'description'=>'To replace audit created at',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'created_at',
                'format'=>'datetime'
            ],

            #Approver related fields
            '{approver_name}'=>[
                'description'=>'To replace approver name',
                'replaceBy'=>'approver_data',
                'replaceKey'=>'name'
            ],
            '{approve_status}'=>[
                'description'=>'To replace approval status',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'approve_status_name',
            ],
            '{approver_remark}'=>[
                'description'=>'To replace approver remark',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'approver_remark'
            ],
            '{approved_at}'=>[
                'description'=>'To replace approval date',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'approved_at',
                'format'=>'datetime'
            ],

            #Task related fields
            '{question_name}'=>[
                'description'=>'To replace question title',
                'replaceBy'=>'task_data',
                'replaceKey'=>'question_name'
            ],
            '{answer}'=>[
                'description'=>'To replace answer',
                'replaceBy'=>'task_data',
                'replaceKey'=>'answer'
            ],
            '{taskuser_name}'=>[
                'description'=>'To replace task user name',
                'replaceBy'=>'task_data',
                'replaceKey'=>'task_user_name'
            ],
            '{target_date}'=>[
                'description'=>'To replace task target date',
                'replaceBy'=>'task_data',
                'replaceKey'=>'task_target_date',
                'format'=>'date'
            ],
            '{task_status}'=>[
                'description'=>'To replace task status name',
                'replaceBy'=>'task_data',
                'replaceKey'=>'task_status_name'
            ],
            '{task_remark}'=>[
                'description'=>'To replace task remark',
                'replaceBy'=>'task_data',
                'replaceKey'=>'remark_field'
            ],
            '{task_completion_image}'=>[
                'description'=>'To replace task completion image url',
                'replaceBy'=>'task_data',
                'replaceKey'=>'task_completion_image_url'
            ],
            '{task_closedby}'=>[
                'description'=>'To replace task closed by name',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'task_closed_by'
            ],
            '{next_form_id}'=>[
                'description'=>'To replace ID of form to be filled next',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'next_form_id'
            ],
            '{next_form_name}'=>[
                'description'=>'To replace Name of form to be filled next',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'next_form_name'
            ],
            '{site_url}'=>[
                'description'=>'To replace Site URL',
                'replaceBy'=>'audit_data',
                'replaceKey'=>'site_url'
            ]
        ];
    }
}

?>