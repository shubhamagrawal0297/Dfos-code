<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class NotificationController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('NotificationModel');
        $this->load->model('EmailModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function notification_list()
    {
        $data['user_list'] = $this->User->UserList();
        $data['notification_list'] = $this->NotificationModel->getNotificationHistory();
        $this->load->view('settings/notification/notification_list',$data);
    }

    public function notification_add()
    {
        if ($this->session->userdata('is_user_logged_in')['USER_ROLE'] != 1) {
            redirect('/', 'refresh');die();
        }

        $notification = $this->input->post("notification");
        $user_ids = $this->input->post("user_id");
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $url = $_SERVER['HTTP_REFERER'];

        if($notification == '')
        {
            redirect($url);die();
        }
            
        foreach ($user_ids as $key => $value) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
            $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>"Send by Admin","message"=>$notification,"type"=>"sendby_admin");

            if($user_data->device_android !=''){
                $this->NotificationModel->Android($user_data->device_android,$notification);
                $this->NotificationModel->storeNotification($array_arg);
            }
            if($user_data->device_iphone !=''){
                $this->NotificationModel->Iphone($user_data->device_android,$notification);
                $this->NotificationModel->storeNotification($array_arg);
            }
        }

        $this->session->set_flashdata('success', 'Notification sent successfully.');
        redirect($url);
    }

    public function sendTestPushNotification()
    {
        $token = $this->input->get("device_token");
        $type = $this->input->get("device_type");
        $message = "Hello,Test Push Notification - New.";
        $title = "Testing by kiran";
        
        if($type == 'Android'){
            echo $this->NotificationModel->Android($token,$message);
        }
        if($type == 'Iphone'){
            //$this->NotificationModel->Iphone($token,$message);
            echo $this->NotificationModel->FCM_test_traceapp($token,$title,$message);
        }
    }

    public function customNotification()
    {
        if (!in_array(($this->session->userdata('is_user_logged_in')['USER_ROLE']), array(2,5))) {
            redirect('/', 'refresh');die();
        }

        $array_arg = array("table"=>"module_groups","fieldname"=>"company_id","id"=>$this->company_id);
        $data['module_groups'] = $this->CommonConnectionModel->getIdWiseDataArrayConditions($array_arg);
        $this->load->view('settings/notification/notification', $data);
    }

    public function userListSitePlantWise()
    {
        $plant_id = $this->input->get("plant_id");
        $module_id = $this->input->get("module_id");
        $module_group_id = $this->input->get("module_group_id");

        $modules_id = '';
        if($module_id){
            $modules_id = implode('|', $module_id);
        }

        $modules_group_id = '';
        if($module_group_id){
            $modules_group_id = implode('|', $module_group_id);
        }

        $parameters = array("plant_id"=>$plant_id, "module_id"=>$modules_id, "module_group_id"=>$modules_group_id);
        $data['user_list'] = $this->CommonConnectionModel->getUserListFromPlantModuleWise($parameters);

        $this->load->view('settings/notification/notification_user_filter',$data);
    }

    public function customNotificationSent()
    {
        if (!in_array(($this->session->userdata('is_user_logged_in')['USER_ROLE']), array(2,5)))
        {
            redirect('/', 'refresh');die();
        }

        $user_ids = $this->input->post("user_ids");
        $title = $this->input->post("title");
        $description = $this->input->post("description");
        $email = $this->input->post("email");

        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];

        if(count($user_ids) == 0 || $description == ''){
            $this->session->set_flashdata('error', 'Please select users.');
            redirect("admin/custom/notification");die();
        }
            
        $user_ids = is_array($user_ids) ? array_filter($user_ids) : [];
        foreach ($user_ids as $key => $value) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
            $array_arg = array("sender_id"=>$user_id,"receiver_id"=>$user_data->user_id,"subject"=>"Send by Admin","message"=>$description,"type"=>"sendby_admin");

            if($user_data->device_android !=''){
                $this->NotificationModel->Android($user_data->device_android,$description);
                $this->NotificationModel->storeNotification($array_arg);
            }
            if($user_data->device_iphone !=''){
                $this->NotificationModel->Iphone($user_data->device_iphone,$description);
                $this->NotificationModel->storeNotification($array_arg);
            }

            //Sent email
            if($mail == 1 && $user_data->email != ''){
                $subject = $title;
                $email = $user_data->email;
                $email_content = $this->EmailModel->getEmailContent(32);
                $message = str_replace('%message%', $description, $email_content->message);
                $this->EmailModel->sendEmail($email,null,$subject,$message);
            }
        }
        $this->session->set_flashdata('success', 'Notification sent successfully.');
        redirect("admin/custom/notification");
    }
    
    public function sendTextMessage(){
        $phone_number = "9913574230";
        $this->Sitefunction->send_text_message_countryapi($phone_number);
    }
}

?>