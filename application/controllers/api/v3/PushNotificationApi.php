<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
// error_reporting(E_ALL);
// ini_set('display_errors',1);

class PushNotificationApi extends REST_Controller {
    
    public function __construct(){  
        parent::__construct();
        $this->load->library('authorizationcheck');
        //$this->load->model('v3/Dynamic_label_model');
    }
    /*  Post API To send push notification
    *   Created By: Gunjan
    *   Created At: 08oct2024
    */
    public function pushNotification_post()
    {
        try {
            $user_id = $this->input->post("user_id");  
            $notify_user_ids = $this->input->post("notify_user_ids");
            $notification_message = $this->input->post("notification_message");  
            $notification_type = $this->input->post("notification_type");  //@gunjan@14102024 -  add parameter notification_type for dymanic value
    
            if(!$user_id || !$notify_user_ids || !$notification_message){
                $param_req = [ 'user_id', 'notify_user_ids', 'notification_message'];
                $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
                if ($param_error):
                    $this->response($param_error, 403);
                endif;
            }
            
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            
    
            // Convert comma-separated user_ids to an array
            $notify_user_ids = isset($notify_user_ids) ? explode(',', $notify_user_ids) : [];
            
            foreach ($notify_user_ids as $uid) {
                $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name,device_android,device_iphone");
                $this->db->where_in("user_id", $uid);
                $this->db->where("is_push_notification", 1);
                $this->db->where("deleted_at", "0000-00-00 00:00:00");
                $this->db->where("(device_iphone != '' OR device_android != '')");
                $userq = $this->db->get("users");
                $form_users_list = $userq->num_rows() > 0 ? $userq->result() : false;
    
                // Check if there are users to send notifications
                if ($form_users_list) {
                    foreach($form_users_list as $user_data) {
                        //$notification_message = $message;  // Set the notification message
                        
                        // Prepare the notification data
                        $dataParameter = ['user_id' => $user_data->user_id, 'message' => $notification_message];
                        $insertNotification = [
                            'user_id' => $user_data->user_id,
                            'message' => $notification_message,
                            'sent_at' => date("Y-m-d H:i:s"),
                            'sender_id' => $user_id,
                            'receiver_id' => $uid,
                            'subject' => 'Push Notification',
                            'type' => $notification_type, //@gunjan@14102024 -  add parameter notification_type for dymanic value
                        ];
    
                        // Send notification based on device type
                        if ($user_data->device_android) {
                            $this->NotificationModel->Android($user_data->device_android, $notification_message, $dataParameter);
                            $this->NotificationModel->storeNotification($insertNotification);
                        }
                        if ($user_data->device_iphone) {
                            $this->NotificationModel->Iphone($user_data->device_iphone, $notification_message, $dataParameter);
                            $this->NotificationModel->storeNotification($insertNotification);
                        }
                    }
                }
                /*
                //@kiran@02122025 - Commented code to avoid error response if user not found in push notification
                else{
                    $response = [
                        'status' => 'error',
                        'message' => 'User not found',
                    ];
                    $this->response($response, 404);
                }*/
            }
    
            // Response success
            $response = [
                'status' => 'success',
                'message' => 'Push Notification sent successfully',
            ];
            $this->response($response, 200);
    
        } catch (Exception $e) {
            // Response error
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

}
?>