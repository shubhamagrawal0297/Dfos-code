<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class RaiseTicketEscalationcontrollerApi extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('v3/BotModel');
    }

    public function escalateTicket_post()
    {
        // Get POST data
        $user_id = $this->input->post('user_id');
        $ticket_id = $this->input->post('ticket_id');

        if(!$user_id && !$ticket_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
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

        // Fetch service ticket details based on user_id and ticket_id if necessary
        $ticket_details = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        if (empty($ticket_details)) {
            echo json_encode(['status' => 'failure', 'message' => 'Ticket not found']);
            return;
        }

        // Calculate time difference in hours between the ticket creation time and current time
        $created_at = new DateTime($ticket_details->created_at); // Convert the created_at to DateTime object
        $now = new DateTime(); // Get the current time
        $interval = $created_at->diff($now); // Get the difference
        $hours_passed = $interval->days * 24 + $interval->h; // Calculate total hours


        // Compose email content using a view file
        $email_data = [
            'service_ticket_no' => $ticket_details->service_ticket_no,
            'service_subject' => $ticket_details->service_subject,
            'user_name' => $ticket_details->user_name,
            'hours_passed' => $hours_passed
        ];
        
        // Load the email content from the view
        // $message = $this->load->view('emailtemplate/escalation_email_view', $email_data, TRUE);
        $message = $this->load->view('emailtemplate/escalation_email_view', ['ticket_details'=>$ticket_details], TRUE);

        // Send email to support team
        // $email = 'support@designx.in';
        // $cc = ['shivam.rastogi@dfos.ai', 'srijan.srivastava@designx.in']; //@maulik@15102024 - ##add cc mails
        $email = "mayank.kumar@dfos.ai,srijan.srivastava@designx.in";
        $cc = ['support@designx.in', $decodedToken->email];

        // @Nilesh@21042026##add module base account manager mail to cc
        if (!empty($ticket_details->module_id)) {
            // 1. Get the data
            $module_data = $this->SitefunctionIot->get_data_by_id("module_details", "module_id", $ticket_details->module_id, "consultant_name");

            // 2. Check if the array is not empty before accessing index [0]
            if (!empty($module_data) && isset($module_data[0]->consultant_name)) {
                $account_manager_mail = trim($module_data[0]->consultant_name);

                // 3. Validate format and add to CC
                if ($account_manager_mail !== '' && filter_var($account_manager_mail, FILTER_VALIDATE_EMAIL)) {
                    $cc[] = $account_manager_mail;
                }
            }
        }
        // End@nilesh

        // Prepare the email arguments
        $arg_mail = (object) [
            'email'     => $email,
            'subject'   => "Escalation: Pending Ticket(s) Requiring Immediate Attention",
            'message'   => $message,
            'cc'        => $cc
        ];
        // Send the email

        if ($this->EmailModel->sendMailNew($arg_mail)) {
            // If email sent successfully, update the field 'is_escalation_send' to 1
            $update_data = array('is_escalation_send' => 1, "updated_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);

            $botdataarg = array(
                "ticket_id" => $ticket_id,
                "service_ticket_no" => $ticket_details->service_ticket_no ?? '',
                "created_at" => CURRENT_DATETIME,
                "ticket_status" => "Escalated",
                "url" => site_url()
            );
            $this->BotModel->raisedTicketBot($botdataarg);

            $status = "success";
            $message = "Escalation mail sent successfully.";
        } else {
            // If email sending fails, return failure status
            $status = "failure";
            $message = "Failed to send escalation mail.";
        }
        echo json_encode(['status' => $status, 'message' => $message]);
    }
}