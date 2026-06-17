<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class TicketController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ModuleModel');
        $this->load->model('ImageUpload');// @maulik@25-11-2024 - ## raise ticket ui changes
        $this->load->model('ServiceTicketModel');
        $this->load->model('v3/BotModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_name = $this->session->userdata("is_user_logged_in")['USER_NAME']; //@maulik@30102024 - ## raise ticket new changes
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);

        // echo $this->user_id.'  -  '.$this->Authorization;exit;
    }

    // public function ticket(){
    //      $this->load->view('raise_ticket/add_ticket',$data);
    // }

    public function serviceTicket()
    {
        $this->UrlAccessModel->canAcessSettings([2,3,5,7,8]); //@mitesh@14112024#brokenaccesscontrol @maulik@17122024 - add user role 8: machine manager to access raise ticket
        // module list #vipin@18Jan2023
        $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id;
        $data['module_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        $data['user_list'] = $this->SitefunctionIot->get_data_by_id("users","company_id",$this->company_id,"user_id,CONCAT(firstname,' ',lastname) AS username,user_role",array('deleted_at'=>'0000-00-00 00:00:00','user_status'=> 0 , 'user_role NOT IN (1,2)' => NULL));

        // @maulik@30102024 - ## raise ticket new changes
        $data['username'] = $this->user_name;

        $data['severity_category'] = $this->ServiceTicketModel->getSeverityCategoryList();
        $this->load->view('raise_ticket/add_service_ticket', $data);
    }

    // @maulik@30102024 - ## raise ticket new changes
    public function addServiceTicket()
    {
        $onbehalf = $this->input->post('onbehalf');
        if(isset($onbehalf) && $onbehalf == 'other'){
            $insert_data['service_type'] = 'other';
            $insert_data['user_id'] = $this->input->post('user_id');
            $insert_data['user_name'] = $this->input->post('username');
            $insert_data['requester_id'] = $this->user_id;
        }else{
            $insert_data['user_name'] = $this->input->post('name');
            $insert_data['user_id'] = $this->user_id;
            $insert_data['service_type'] = 'self';
        }

        $insert_data['module_id'] = $this->input->post('module_id');
        $insert_data['service_subject'] = $this->input->post('subject');
        $insert_data['service_remark'] = $this->input->post('description');
        $insert_data['contact_number'] = $this->input->post('contact_number');
        // $insert_data['service_severity'] = $this->input->post('severity');
        // $insert_data['service_category'] = $this->input->post('category');
        $insert_data['insert_type'] = 'web';
        // $insert_data['severity_id'] = $this->input->post('severity_id');
        $insert_data['category_id'] = $this->input->post('category_id');

        if (empty($insert_data['user_id']) || empty($insert_data['user_name']) || empty($insert_data['service_remark'])) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('admin/raise/ticket');
            die();
        }

        // Process multiple images
        $imagesArray = [];
        if (isset($_FILES["service_images"]) && is_array($_FILES["service_images"]["tmp_name"])) {
            foreach ($_FILES["service_images"]["tmp_name"] as $index => $tmpName) {
                if ($_FILES["service_images"]["error"][$index] == UPLOAD_ERR_OK) {
                    $imagesArray["service_images[$index]"] = new CURLFile($tmpName, $_FILES["service_images"]["type"][$index], $_FILES["service_images"]["name"][$index]);
                }
            }
        }

        // Add images array to insert data
        $insert_data = array_merge($insert_data, $imagesArray);

        // echo '<pre>';print_r($insert_data);exit;
        // Send API request with multiple images
        $url = site_url() . "api/v2/service/tickets/store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        // echo '<pre>';print_r($api_response);exit;
        
        if ($api_response->status == 'success') {
            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        
        redirect('admin/raise/ticket');
    }

    public function addServiceTicket30102024()
    {
        // echo '<pre>';print_r($_REQUEST);exit;
        $insert_data['user_id'] = $this->user_id;
        $insert_data['module_id'] = $this->input->post('module_id');
        $insert_data['service_subject'] = $this->input->post('subject');
        $insert_data['service_type'] = 'self';
        $insert_data['user_name'] = $this->input->post('name');
        $insert_data['service_remark'] = $this->input->post('description');
        $insert_data['contact_number'] = $this->input->post('contact_number');
        // $insert_data['ticket_name'] = $this->input->post('name');
        // $insert_data['ticket_email_id'] = $this->input->post('email_id');
        // $insert_data['created_at'] = CURRENT_DATETIME;
        if (empty($insert_data['user_id']) || empty($insert_data['user_name']) || empty($insert_data['service_remark'])) {
            $this->session->set_flashdata('error', 'Please fill all required fields.');
            redirect('admin/raise/ticket');
            die();
            exit;
        }

        // @Maulik@09-04-2024 add default value null to service image
        if (isset($_FILES["imageFile"]) && $_FILES["imageFile"]["error"] == UPLOAD_ERR_OK) {
            $file = $_FILES["imageFile"];
            $insert_data['service_image'] = new CURLFile($file['tmp_name'], $file['type'], $file['name']);
        } else {
            $insert_data['service_image'] = null;
        }
        //#vipin@18Jan2023
        $url = site_url() . "api/v2/service/tickets/store";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        if ($api_response->status == 'success') {

            //@mitesh@mixpanel
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Contact Support',
                array(
                    "Creator" => $insert_data['user_name'],
                    "Module Name" => $this->input->post('module_name'),
                    "Module Type" => $this->input->post('module_type'),
                    "Issue Subject" => $insert_data['service_subject'],
                    "Issue Description" => $insert_data['service_remark']
                )
            );

            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        redirect('admin/raise/ticket');
        // print_r($api_response);
    }


    // public function add(){
    //     $insert_data['user_id'] = $this->user_id;
    //     $insert_data['ticket_name'] = $this->input->post('name');
    //     $insert_data['ticket_contact_number'] = $this->input->post('contact_number');
    //     $insert_data['ticket_name'] = $this->input->post('name');
    //     $insert_data['ticket_email_id'] = $this->input->post('email_id');
    //     $insert_data['ticket_description'] = $this->input->post('description');
    //     $insert_data['created_at'] = CURRENT_DATETIME;
    //     if(empty($insert_data['ticket_name']) || empty($insert_data['ticket_contact_number']) || empty($insert_data['ticket_description'])){
    //         $this->session->set_flashdata('error', 'Please fill all required fields.');
    //         redirect('admin/raise/ticket');die();
    //         exit;
    //     }

    //     $is_inserted = $this->db->insert('tickets',$insert_data);

    //     $last_id = $this->db->insert_id();
    //     $update_data['ticket_number'] = 'T'.str_pad($last_id,6,"0",STR_PAD_LEFT);
    //     $image_attach = null;
    //     if(isset($_FILES['imageFile']) && $_FILES['imageFile'] !='' && $_FILES['imageFile']['name'] !=''){
    //         //vipin@19062023
    //         $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['imageFile']['name'],'image');
    //         if($valid_img){
    //             $upload_path = 'uploads/tickets/';
    //             if (!file_exists($upload_path)) {
    //                 mkdir($upload_path, 0777, true);
    //             }
    //             $this->load->model("ImageUpload");
    //             $update_data['ticket_image'] = $this->ImageUpload->file_upload($upload_path,'imageFile');
    //             $image_attach = site_url().'uploads/tickets/'.$update_data['ticket_image'];
    //             $new_image_attach = 'uploads/tickets/'.$update_data['ticket_image'];
    //         } 
    //     }
    //     $this->db->update('tickets',$update_data,array('ticket_id' => $last_id));
    //     if($is_inserted){
    //         $subject = 'Regarding Raised ticket ('.$update_data['ticket_number'].')';
    //         $message = "Hi,<br> <br>The following information is given below in respect of the ticket raised :<br><br>Name : ".$this->input->post('name')."<br>Contact Number : ".$this->input->post('contact_number')."<br>Email Id : ".$this->input->post('email_id')."<br>Description : ".$this->input->post('description')."<br><br>Kindly do the needful.<br><br>Thanks & Regards";
    //         $email = 'support@designx.in';


    //         $res = $this->EmailModel->newSendEmail($email,$subject,$message,null,$new_image_attach);
    //         if($res){

    //             $msg = 'Hello '.$this->input->post('name').',<br><br>Thank you for reaching out to us. We are working on your issue ('.$update_data['ticket_number'].') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team Designx';
    //             $email_to = $this->input->post('email_id');
    //             if(!empty($email_to)){

    //                 //$this->EmailModel->sendEmail($email_to,null,$subject,$msg,null,null,null);
    //                 //$this->EmailModel->newSendEmail($email_to,$subject,$msg); 
    //                 $this->EmailModel->newSendEmail($email_to,$subject,$msg);
    //             }
    //             $this->session->set_flashdata('success', 'Query Raised Successfully.');
    //         }else{
    //             $this->session->set_flashdata('success', 'Query Raised Successfully.But there is some problem in sending mail');
    //         }
    //     }
    //     else
    //     {
    //         $this->session->set_flashdata('error', 'Something went wrong.Please try again!!!');
    //     }
    //     redirect('admin/raise/ticket');die();

    // }
    // @maulik@15102024 - ##new api for service ticket escalation
    public function serviceTicketEscalation($ticket_id)
    {
        $insert_data['user_id'] = $this->user_id;
        $insert_data['ticket_id'] = $ticket_id;
        $url = site_url() . "api/v3/setting/ticket/escalation";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $insert_data, $this->Authorization, "return_status");
        if ($api_response->status == 'success') {
            $this->session->set_flashdata('success', $api_response->message);
        } else {
            $this->session->set_flashdata('error', $api_response->message);
        }
        redirect('admin/raise/ticket');
    }
    
    // @maulik@25-11-2024 - ## raise ticket ui changes
    public function viewTicketClosure()
    {
        $service_ticket_id = $this->input->get("ticket_id");
        $ticket_data = $this->Sitefunction->fetchData("service_tickets",array("id"=>$service_ticket_id))[0] ?? '';
        // echo '<pre>';print_r($ticket_data);exit;
        $data['ticket_data'] = $ticket_data;
        $this->load->view('raise_ticket/service_ticket_closure', $data);
    }

    public function closeTicket(){
        // echo '<pre>';print_r($_REQUEST);exit;
        // $service_ticket_id = $this->input->post("ticket_id");
        $ticket_id = $this->input->post("ticket_id");
        $issue_related_to = $this->input->post("issue_related_to");
        $closure_remark = $this->input->post("closure_remark");

         // Validation: Ensure we have a ticket ID and a reason
        if (empty($ticket_id)) {
            $this->session->set_flashdata('error', 'Ticket ID is required.');
            redirect('admin/raise/ticket');
            die();
        }

        $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];

        // echo '<pre>';print_r($_FILES['closure_attachment']);exit;
        $closure_attachment = null;
        if (isset($_FILES['closure_attachment']) && $_FILES['closure_attachment']['tmp_name']) {
            if ($_FILES['closure_attachment'] && $_FILES['closure_attachment']['tmp_name']) {
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "closure_attachment/";
                $closure_attachment = $this->ImageUpload->file_upload($upload_path, 'closure_attachment');
            }
        }
        $update_data = array(
            "id" => $ticket_id,
            "issue_related_to" => $issue_related_to ?? '',
            "closed_remark" => $closure_remark ?? '',
            "closed_by" => $this->user_id,
            "status" => 2,
            "issue_attachment" => $closure_attachment ?? null,
            "closed_at" => CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );
        
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);

        $botdataarg = array(
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Closed",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        $service_ticket_history_id = $this->SitefunctionIot->get_data_by_id("service_ticket_history","tickets_id",$ticket_id,"id",array("ticket_status"=>1),"id","DESC","","row")->id ?? 0;

        if($service_ticket_history_id){
            $update_history_data = array(
                "issue_related_to" => $issue_related_to ?? '',
                "close_description" => $closure_remark ?? '',
                "close_images" => $closure_attachment ?? null,
                "ticket_status" => 2, // 1 as reopen, 2 as closed
                "updated_at" => CURRENT_DATETIME
            );
            $this->SitefunctionIot->updateData("service_ticket_history","id",$service_ticket_history_id,$update_history_data);
        }

        $this->session->set_flashdata('success', "Ticket Closed Successfully");
        redirect('admin/raise/ticket');
        
    }

    // @maulik@20122024 ## raise ticket ajax pagination
    public function listFilter()
    {
        $postData = $this->input->post();

        ## Read value
        $draw = $postData['draw'];
        $start = $postData['start'];
        $rowperpage = $postData['length']; // Rows display per page
        $searchValue = $postData['search']['value']; // Search value

        $fromdate = $postData['fromdate'];
        $todate = $postData['todate'];

        $filter_status = $postData['status_filter'];

        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }else{
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d");
        }

        // Call API for paginated data
        $url = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id. "&start=$start&length=$rowperpage&search=" . urlencode($searchValue) ."&filter_status=".$filter_status."&fromdate=".$fromdate."&todate=".$todate."&platform_type=1";
        $apiResponse = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        // echo "<pre>"; print_r($apiResponse);exit;
        if($apiResponse){
            $response = array(
                "draw" => intval($draw),
                "recordsTotal" => $apiResponse->recordsTotal,
                "recordsFiltered" => $apiResponse->recordsFiltered,
                "data" => $apiResponse->ticket_data
            );
        } else {
            $response = array(
                "draw" => intval($draw),
                "recordsTotal" => 0,
                "recordsFiltered" => 0,
                "data" => array(),
            );    
        }
        
        // echo '<pre>';print_r($apiResponse);exit;
        // $apiData = json_decode($apiResponse, true);
		// error_reporting(-1);
		// ini_set('display_errors', 1);
        

        echo json_encode($response);
    }

    // @Nilesh@30032026##-update ticket status to Acknowledgment
    public function updteticketStatus(){
        $ticket_id = $this->input->get("ticket_id");
        if($ticket_id){
            
            $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];

            $update_data = array("status" => 3,"updated_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
            $botdataarg = array(
                "ticket_id" => $ticket_id,
                "service_ticket_no" => $ticket_details->service_ticket_no,
                "created_at" => CURRENT_DATETIME,
                "ticket_status" => "Acknowledged",
                "url" => site_url()
            );
            $this->BotModel->raisedTicketBot($botdataarg);
            // $this->session->set_flashdata('success', "Ticket Acknowledgment Successfully");
            $this->session->set_flashdata('success', "Ticket Acknowledged Successfully");
            // Send a success signal back to AJAX
            echo json_encode(array(
                'status' => 'success',
                'redirect_url' => base_url('admin/raise/ticket')
            ));
        }else{
            // Send an error signal back to AJAX
            echo json_encode(array(
                'status' => 'error',
                'message' => 'Invalid Ticket ID'
            ));
            // $this->session->set_flashdata('error', "Error sending Acknowledgment");
        }
        exit();
        // redirect('admin/raise/ticket');
        
    }

    // @Nilesh@30032026##-store feedback & rating for raised ticket...
    public function serviceTicketFeedbackStore(){
        $rating = $this->input->post('product_rating'); // Will be 1, 2, 3, 4, or 5
        $feedback   = $this->input->post('feedback');
        $ticket_id    = $this->input->post('ticket_id');

        if(empty($rating)) {
            // Handle error: Rating is required
            $this->session->set_flashdata('error', 'Please select a star rating.');
            redirect('admin/raise/ticket');
        }

        $update_data = array(
            'rating'    => $rating ?? 0,
            'feedback_description'  => $feedback ?? "",
            'feedback_date'=> CURRENT_DATETIME,
            "updated_at" => CURRENT_DATETIME
        );

        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
        $this->session->set_flashdata('success', 'Thank you for your feedback!');
        redirect('admin/raise/ticket');
    }

    public function viewTemplete($ticket_id){
        $ticket_details = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        // echo $this->db->last_query();
        // echo "<pre>"; print_r($ticket_details);exit;
        $this->load->view('emailtemplate/escalation_email_view',['ticket_details'=>$ticket_details]);
    }

    // @Nilesh@17042026##-re-open service ticket 
    public function reOpenServiceTicket(){
        // 1. Collect basic inputs
        $ticket_id = $this->input->post('ticket_id');
        $description = $this->input->post('description');

        // Validation: Ensure we have a ticket ID and a reason
        if (empty($ticket_id) || empty($description)) {
            $this->session->set_flashdata('error', 'Ticket ID and Description are required.');
            redirect('admin/raise/ticket');
            die();
        }

        $get_ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","id",$ticket_id)[0] ?? [];
        // 2. Process Images using your custom logic
        $service_images = [];
        
        // Note: I am using 'ticket_images' here to match your HTML form name attribute
        if (isset($_FILES['ticket_images']) && is_array($_FILES['ticket_images']['tmp_name'])) {
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "service_images/";

            foreach ($_FILES["ticket_images"]['tmp_name'] as $index => $tmp_name) {
                if ($_FILES["ticket_images"]['error'][$index] == UPLOAD_ERR_OK) {
                    
                    // Re-indexing for your helper function
                    $_FILES['single_image']['name']     = $_FILES['ticket_images']['name'][$index];
                    $_FILES['single_image']['type']     = $_FILES['ticket_images']['type'][$index];
                    $_FILES['single_image']['tmp_name'] = $_FILES['ticket_images']['tmp_name'][$index];
                    $_FILES['single_image']['error']    = $_FILES['ticket_images']['error'][$index];
                    $_FILES['single_image']['size']     = $_FILES['ticket_images']['size'][$index];

                    // Uploading via your ImageUpload library
                    $file_path = $this->ImageUpload->file_upload($upload_path, 'single_image', null);
                    if ($file_path) {
                        $service_images[] = $file_path;
                    }
                }
            }
        }

        // Convert image array to a comma-separated string for database storage
        $service_images_text = implode(',', $service_images);

        // 3. Prepare Update Data
        $update_data = [
            'status' => 1, // Update to your specific "Re-open" status value
            'reopen_description' => $description,
            'reopen_images' => $service_images_text,
            'reopen_created_at' => CURRENT_DATETIME,
            'is_escalation_send' => 0,
            // 'closed_by' => null,
            // 'closed_remark' => null,
            // 'closed_at' => null,
            // 'issue_related_to' => null,
            // 'issue_attachment' => null,
            'updated_at' => CURRENT_DATETIME,
        ];

        $this->Sitefunction->updateData("service_tickets", 'id', $ticket_id ,$update_data);
        $botdataarg = array(
            "ticket_id" => $ticket_id,
            "service_ticket_no" => $get_ticket_details->service_ticket_no,
            "created_at" => CURRENT_DATETIME,
            "ticket_status" => "Reopened",
            "url" => site_url()
        );
        $this->BotModel->raisedTicketBot($botdataarg);

        $reopen_data = [
            'tickets_id' => $ticket_id,
            'reopen_description' => $description,
            'reopen_images' => $service_images_text,
            'ticket_status' => 1, // 1 as reopen, 2 as closed
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME,
        ];

        $this->SitefunctionIot->insertData("service_ticket_history", $reopen_data);

        $this->sendReopenMail($ticket_id,$service_images_text);
        $this->session->set_flashdata('success', 'Ticket has been re-opened successfully.');
        redirect('admin/raise/ticket');
    }

    public function sendReopenMail($ticket_id,$service_images_text){
        $ticket_details = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        $base_url = site_url() . 'uploads/service_images/';

        $module_id = $ticket_details->module_id ?? 0;

        $company = $this->Sitefunction->fetchData('companies',array('company_id' => $this->company_id, 'deleted_at' => '0000-00-00 00:00:00'),'company_name')[0]??[];
        $module = $this->Sitefunction->fetchData('modules',array('module_id' => $module_id, 'deleted_at' => '0000-00-00 00:00:00'),'module_name,show_expiry_alert_on_click,expiring_soon')[0]??[];

        $users_data = $this->Sitefunction->fetchData('users',array('user_id' => $ticket_details->user_id, 'deleted_at' => '0000-00-00 00:00:00'),'firstname,lastname,email,mobile_number')[0]??[];


        $subject = "Update on Your Support Ticket (". $ticket_details->service_ticket_no .") - Reopened";


        // --- Styling and Header ---
        $message = "<div style='background-color: #f4f7f6; padding: 30px; font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
            <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #e0e0e0; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>
        
            <div style='background-color: #1a73e8; padding: 20px; text-align: center;'>
                <h2 style='color: #ffffff; margin: 0; font-size: 20px;'>Ticket Confirmation</h2>
            </div>
            <div style='padding: 30px;'>
                <div style='text-align: center; margin-bottom: 20px;'>
                    <img src='" . site_url('assets/image_used/logo_name.png') . "' alt='Logo' style='max-height: 50px; width: auto;'>
                </div>
                <p style='font-size: 16px;'>Dear <strong>". $users_data->firstname . " " . $users_data->lastname ."</strong>,</p>
                <p>Thank you for reaching out to us.</p>

                <p>This is to inform you that your service ticket in the Df-OS system has been successfully <strong>reopened</strong> based on your request.</p>

                <p>A Customer Success Representative will continue to assist you to ensure a timely resolution. Please find the ticket details below for your reference:</p>
                
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>

                <table style='width: 100%; border-collapse: collapse; border: 1px solid #DEDEDE;'>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;width: 140px;'>Ticket ID:</td>
                        <td style='padding: 16px; font-weight: bold; color: #1a73e8;'>" . $ticket_details->service_ticket_no . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Company:</td>
                        <td style='padding: 16px;'>" . ($company->company_name ?? 'N/A') . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Raised By:</td>
                        <td style='padding: 16px;'>" . ($users_data->firstname . " " . $users_data->lastname) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Contact Number:</td>
                        <td style='padding: 16px;'>" . $ticket_details->contact_number . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Email ID:</td>
                        <td style='padding: 16px;'>" . ($users_data->email) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Module:</td>
                        <td style='padding: 16px;'><span style='background: #e8f0fe; color: #1a73e8; padding: 2px 8px; border-radius: 4px; font-size: 12px;'>" . ($module && $module != 'other' ? $module->module_name : 'N/A') . "</span></td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Severity:</td>
                        <td style='padding: 16px;'>" . $ticket_details->service_severity . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0;'>Category:</td>
                        <td style='padding: 16px;'>" . $ticket_details->service_category . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0; vertical-align: top;'>Issue Description:</td>
                        <td style='padding: 16px;'>" . nl2br($ticket_details->service_remark) . "</td>
                    </tr>
                    <tr style='border: 1px solid #DEDEDE;'>
                        <td style='padding: 16px; color: #000;background-color: #F0F0F0; vertical-align: top;'>Reason for reopen:</td>
                        <td style='padding: 16px;'>" . nl2br($ticket_details->reopen_description) . "</td>
                    </tr>
                </table>
                <div style='margin-top: 25px; background-color: #F0F0F0; border-left: 4px solid #856404; padding: 15px; border-radius: 4px;'>
                    <p style='margin-top: 0; font-weight: bold; color: #856404;'>Resolution Timeline:</p>
                    <p style='font-size: 14px; margin-bottom: 10px;'>The resolution timeline for your ticket will depend on the severity of the issue, as defined below:</p>
                    <ul style='font-size: 14px; margin: 0; padding-left: 20px; color: #333;'>
                        <li><strong>Critical:</strong> 4 working hours</li>
                        <li><strong>High:</strong> 16 working hours</li>
                        <li><strong>Medium:</strong> 24 working hours</li>
                        <li><strong>Low:</strong> 32 working hours</li>
                    </ul>
                    <p style='font-size: 13px; margin-top: 15px; font-style: italic; color: #666;'>
                        <strong>Working hours:</strong> Monday to Saturday, 9:30 AM to 6:30 PM.
                    </p>
                </div>

                <p style='margin-top: 20px; font-size: 15px;'>We appreciate your continued patience and assure you that we are committed to resolving your issue at the earliest.</p>
                <hr style='border: 0; border-top: 1px solid #eee; margin: 25px 0;'>";

                $attachment = "";
                // --- Attachments Section ---
                if (!empty($service_images_text)) {
                    $upload_path = FCPATH . 'uploads/service_images/';
                    $image_names = explode(',', $service_images_text);
                    $message .= "<p style='font-weight: bold; margin-bottom: 10px; font-size: 14px; color: #555;'>Attachments:</p>";
                    $message .= "<div style='display: flex; flex-wrap: wrap;'>";
                    
                    foreach ($image_names as $image_name) {
                        $image_url = $base_url . trim($image_name);
                        $message .= "
                        <a href='" . $image_url . "' target='_blank' style='margin-right: 10px; text-decoration: none;'>
                            <img src='" . $image_url . "' style='width: 80px; height: 80px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;' alt='Attachment'>
                        </a>";
                        $full_path = $upload_path . trim($image_name);
                        if (file_exists($full_path)) {
                            $attachment = $full_path;
                        }
                    }
                    $message .= "</div><br>";
                }
            // --- Footer ---
            $message .= "<p style='font-size: 14px;'>If you have any additional information or clarification, please feel free to reply to this email.</p>
                        <div style='margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee;'>
                            <p style='margin: 0; font-size: 14px;'>Regards,</p>
                            <p style='margin: 0; font-weight: bold; color: #1a73e8;'>Team Customer Success</p>
                        </div>
                    </div>
                </div>
            </div>";

        $email = $users_data->email;
        // $cc = 'support@dfos.ai';
        $cc = ['shivam.rastogi@dfos.ai', 'srijan.srivastava@dfos.ai','support@dfos.ai'];
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"cc"=>$cc); 
        //"attachment"=>$attachment,
        $this->EmailModel->sendMailNew($arg_mail);
    }
    // @end@nilesh

    // @Nilesh@22052026##service ticket history details view
    public function serviceTicketHistory($ticket_id){
        $ticket_history = $this->ServiceTicketModel->getServiceTicketHistoryByTicketNo($ticket_id);
        $data['ticket_history'] = $ticket_history;
        $data['service_ticket_data'] = $this->Sitefunction->fetchData("service_tickets",array("id"=>$ticket_id))[0] ?? [];
        // echo '<pre>';print_r($data['service_ticket_data']->user_name);exit;
        $this->load->view('raise_ticket/service_ticket_history_view', $data);
    }
}
