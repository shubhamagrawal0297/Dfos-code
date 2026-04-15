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
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->user_name = $this->session->userdata("is_user_logged_in")['USER_NAME']; //@maulik@30102024 - ## raise ticket new changes
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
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

        // echo $this->db->last_query();
        // echo '<pre>';print_r($data['user_list']);exit;

        // module list #vipin@18Jan2023 // @maulik@20/12/2024 - ## commented
        // $url  = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id;
        // $data['ticket_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // @maulik@30102024 - ## raise ticket new changes
        $data['username'] = $this->user_name;

        // echo '<pre>';print_r($data['ticket_list']);exit;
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
        $insert_data['service_severity'] = $this->input->post('severity');
        $insert_data['service_category'] = $this->input->post('category');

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
            "closed_at" => CURRENT_DATETIME
        );
        
        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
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

        if(!empty($fromdate) && !empty($todate)){
            $fromdate = date("Y-m-d",strtotime($fromdate));
            $todate = date("Y-m-d",strtotime($todate));
        }else{
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d");
        }

        // Call API for paginated data
        $url = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id. "&start=$start&length=$rowperpage&search=" . urlencode($searchValue) . "&fromdate=".$fromdate."&todate=".$todate;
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
            $update_data = array("status" => 3);
            $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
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
            'feedback_date'=> CURRENT_DATETIME
        );

        $this->Sitefunction->updateData("service_tickets","id",$ticket_id,$update_data);
        $this->session->set_flashdata('success', 'Thank you for your feedback!');
        redirect('admin/raise/ticket');
    }
}
