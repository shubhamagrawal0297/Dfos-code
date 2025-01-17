<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
    created by Maulik 28March2024
    Use: Created for module cronjob 
*/
class ModuleCronjobController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('Sitefunction');
        $this->load->model("EmailModel");
        $this->load->model("ModuleModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function sendModuleExpirationMail()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        // $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $this->user_id);
        // $user_data = $this->Sitefunction->fetchData("users", array("user_id" => $this->user_id));
        $array_arg = array("company_id" => $this->company_id);
        $module_list = $this->ModuleModel->getAssignedModule($array_arg);
        foreach ($module_list as $key => $value) {
            $expiryStatus = $this->ModuleModel->checkModuleExpiry($value->expiry_date);
            if (
                $expiryStatus && $expiryStatus['status_label'] !== 'Deactivated'
                && $expiryStatus['status_label'] !== 'Expired'
            ) {
                $daysLeft = $expiryStatus['days_left'];
                if ($daysLeft <= 30 && $daysLeft >= 0) {
                    $this->sendMail($value, $daysLeft, $this->user_id);
                }
            }
        }
    }

    public function sendMail($module, $daysLeft, $user_id)
    {
        $userData = $this->Sitefunction->fetchData("users", array("company_id" => $module->company_id, 'user_role' => 2))[0] ?? '';
        if ($userData) {
            $email = $userData->email; // Change this to the actual company admin email
            $subject = 'Module Expiry Reminder';

            // Load the email template
            $email_template = $this->load->view(
                'emailtemplate/module_expiry_reminder',
                array(
                    'module_name' => $module->module_name,
                    'daysLeft' => $daysLeft
                ),
                true
            );

            // Compose the email message using the template
            $message = $email_template;
            $arg_mail = (object) array(
                "email" => $email,
                "subject" => $subject,
                "message" => $message
            );
            $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);
            if ($is_email_sent) {
                $arg_email_log = array(
                    "company_id" => $this->company_id,
                    "module_id" => $module->module_id,
                    "email_id" => $email,
                    "type" => "module_expiry_notification",
                    "success_flag" => 1
                );
                $this->EmailModel->storeEmailLog($arg_email_log);
                echo '<div style="color: green;">Email sent successfully!</div>';
            } else {
                // Show error message
                echo '<div style="color: red;">Failed to send email. Please try again later.</div>';
            }
        }
    }
}
