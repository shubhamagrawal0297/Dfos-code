<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
/*
    created by Maulik 6Feb2025
    Use: Created for Module Approval Feature ## module_approval
*/
class ModuleApprovalController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        $this->load->model('Sitefunction');
        $this->load->model("DynamicLabelingNewModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function fetchQuestions()
    {
        $data['module_id'] = $this->input->post('module_id');
        $questionsList = $this->db->select('*')->get('module_approval_questions')->result_array();
        $data['questionList'] = $questionsList;
        $this->load->view("module/module_new/module_approval_questions", $data);
    }

    public function questionSubmit()
    {
        $module_id = $this->input->post('module_id');
        $answers = $this->input->post('answers'); // Array of answers
        
        $yesCount = $noCount = 0;
        if (!empty($answers)) {
            foreach ($answers as $answer) {
                $yesCount += ($answer == "yes") ? 1 : 0;
                $noCount += ($answer == "no") ? 1 : 0;
            }
        }
        
        $module_data = $this->Sitefunction->fetchData("modules", ["module_id" => $module_id])[0] ?? [];
        $currentUserData = $this->Sitefunction->fetchData("users", ["user_id" => $this->user_id])[0] ?? [];
        $moduleDetails = $this->Sitefunction->fetchData("module_details", ["module_id" => $module_id])[0] ?? [];
        
        // Define email recipients
        $email_recipients = ['support@designx.in'];
        // $email_recipients = ['maulik.moradiya@designx.in'];
        if (!empty($currentUserData->email)) {
            $email_recipients[] = $currentUserData->email;
        }
        
        if ($yesCount >= 5 || $noCount >= 2) {
            $isApproved = ($yesCount >= 5);
            $status = $isApproved ? 'BAU' : 'WIP';
            $subject = $isApproved ? "UAT Sign-Off Confirmation" : "UAT Feedback Received - Further Action Required";
            $mailBody = $isApproved
                ? "Thank you for providing your User Acceptance Testing (UAT) sign-off for <b>{$module_data->module_name}</b>. <br><br>
                    We appreciate your time and effort in reviewing the application and confirming its functionality.<br><br>
                    Your approval confirms that the application meets the expected requirements. With this confirmation, we would like to inform you that the Annual Maintenance Contract (AMC) will commence from " . date('d-m-Y') . ". <br><br>
                    Our team will be available to provide ongoing support and ensure smooth operations."
                : "Thank you for reviewing <b>{$module_data->module_name}</b> and providing your User Acceptance Testing (UAT) feedback. <br><br>
                    We acknowledge that certain concerns have been raised, and we will work on addressing them promptly.
                    Our team will review the reported issues and take the necessary corrective actions. Once resolved, we will notify you for further verification.<br><br>
                    We appreciate your support and patience. Please feel free to share any additional details that might help us improve the application further.";
            
            if (!$isApproved && !empty($moduleDetails->consultant_name)) {
                $email_recipients[] = $moduleDetails->consultant_name;
            }
            
            // Prepare and send email
            $email_data = ['mailBody' => $mailBody];
            $message = $this->load->view('emailtemplate/module_approval_email_view', $email_data, TRUE);
            $arg_mail = (object) [
                'email'   => implode(',', $email_recipients),
                'subject' => "$subject - {$module_data->module_name}",
                'message' => $message,
            ];
            
            if ($this->EmailModel->sendMailNew($arg_mail)) {
                $updateData = ['project_status' => $status];
                if ($isApproved) {
                    $updateData['last_amc_date'] = date('Y-m-d');
                }
                $this->Sitefunction->updateData("module_details", "id", $moduleDetails->id, $updateData);
                $this->session->set_flashdata('success', 'Mail Sent Successfully.');
            } else {
                $this->session->set_flashdata('error', 'Mail Not Sent.');
            }
        }
        
        redirect('admin/dashboard');
    }
    // public function questionSubmit()
    // {
    //     $module_id = $this->input->post('module_id');
    //     $answers = $this->input->post('answers'); // This will be an array
    //     // echo '<pre>';print_r($answers);
    //     $yesCount = 0;
    //     $noCount = 0;

    //     if (!empty($answers)) {
    //         foreach ($answers as $question_id => $answer) {
    //             if ($answer == "yes") {
    //                 $yesCount++;
    //             } elseif ($answer == "no") {
    //                 $noCount++;
    //             }
    //         }
    //     }

    //     $module_data = $this->Sitefunction->fetchData("modules", ["module_id" => $module_id])[0] ?? [];
    //     $currentUserData = $this->Sitefunction->fetchData("users",array("user_id"=>$this->user_id))[0]??[];
    //     $moduleDetails = $this->Sitefunction->fetchData("module_details",array("module_id"=>$module_id))[0]??[];

    //     // Define email recipients
    //     $email_recipients = ['maulikmoradiya6@gmail.com']; // support email

    //     if (!empty($currentUserData->email)) {
    //         $email_recipients[] = $currentUserData->email; // Add current user's email if available
    //     }

    //     if ($yesCount >= 5) {
    //         // Compose email content for YES condition
    //         $email_data = [
    //             'mailBody' => 'Thank you for providing your User Acceptance Testing (UAT) sign-off for <b>'. $module_data->module_name .'</b>. <br><br>We appreciate your time and effort in reviewing the application and confirming its functionality.<br><br>
    //                             Your approval confirms that the application meets the expected requirements, With this confirmation, we would like to inform you that the Annual Maintenance Contract (AMC) will commence from '.date('d-m-Y').'. <br><br>Our team will be available to provide ongoing support and ensure smooth operations.'
    //         ];

    //         // Load email template
    //         $message = $this->load->view('emailtemplate/module_approval_email_view', $email_data, TRUE);

    //         // Prepare email arguments
    //         $arg_mail = (object) [
    //             'email'   => implode(',', $email_recipients), // Convert array to comma-separated string
    //             'subject' => "UAT Sign-Off Confirmation - " . $module_data->module_name,
    //             'message' => $message,
    //         ];
    //         // echo '<pre>';print_r($arg_mail);exit;
    //         // Send the email
    //         if ($this->EmailModel->sendMailNew($arg_mail)) {
    //             $updateData = array('project_status'=>'BAU', 'last_amc_date'=>date('Y-m-d'));
    //             $this->Sitefunction->updateData("module_details","id",$moduleDetails->id,$updateData);
    //             $this->session->set_flashdata('success', 'Mail Sent Successfully.');
    //         } else {
    //             $this->session->set_flashdata('error', 'Mail Not Sent.');
    //         }
    //         redirect('admin/dashboard');
    //     } elseif ($noCount >= 2) {
    //         // Compose email content for NO condition
    //         $email_data = [
    //             'mailBody' => 'Thank you for reviewing <b>'. $module_data->module_name .'</b> and providing your User Acceptance Testing (UAT) feedback. <br><br>We acknowledge that certain concerns have been raised, and we will work on addressing them promptly.
    //                             Our team will review the reported issues and take the necessary corrective actions. Once resolved, we will notify you for further verification.<br><br>
    //                             We appreciate your support and patience. Please feel free to share any additional details that might help us improve the application further.'
    //         ];

    //         // Load email template
    //         $message = $this->load->view('emailtemplate/module_approval_email_view', $email_data, TRUE);

    //         // Prepare email arguments
    //         $email_recipients [] = $moduleDetails->consultant_name;
    //         // echo '<pre>';print_r($email_recipients);exit;
    //         $arg_mail = (object) [
    //             'email'   => implode(',', $email_recipients),
    //             'subject' => "UAT Feedback Received - Further Action Required",
    //             'message' => $message,
    //         ];
    //         // echo '<pre>';print_r($arg_mail);exit;
    //         // Send the email
    //         if ($this->EmailModel->sendMailNew($arg_mail)) {
    //             $updateData = array('project_status'=>'WIP');
    //             $this->Sitefunction->updateData("module_details","id",$moduleDetails->id,$updateData);
    //             $this->session->set_flashdata('success', 'Mail Sent Successfully.');
    //         } else {
    //             $this->session->set_flashdata('error', 'Mail Not Sent.');
    //         }
    //         redirect('admin/dashboard');
    //     }
    // }
}