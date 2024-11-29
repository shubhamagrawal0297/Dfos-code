<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class ServiceTicketApiController extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model('ImageUpload');
        $this->load->model('ServiceTicketModel');
        $techfiles = array();
    }

    public function serviceTickets_get()
    {
        $user_id = trim($this->input->get("user_id"));
                
        if(!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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

        $arg = array("user_id"=>$user_id,"name"=>$decodedToken->firstname.' '.$decodedToken->lastname);
        $tickets = $this->ServiceTicketModel->getServiceTicketsApi($arg);

        if(count($tickets) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $tickets;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function serviceTicketStore_post()
    {
        $user_id = $this->input->post("user_id");
        $module_id = $this->input->post("module_id");
        $service_type = $this->input->post("service_type");
        $user_name = $this->input->post("user_name");
        $service_remark = $this->input->post("service_remark");
        $service_subject = $this->input->post("service_subject");
        // add contact number #vipin@18Jan2024
        $contact_number = $this->input->post("contact_number");
        
        if(!$user_id && !$service_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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

        $service_ticket_no = time().$user_id;
        $service_image = null;
        if($_FILES['service_image'] && $_FILES['service_image']['tmp_name']){
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."service_images/";
            $service_image = $this->ImageUpload->file_upload($upload_path,'service_image');
            $attachment = "uploads/service_images/".$service_image;
        }
        if(!empty($contact_number)){
            $decodedToken->mobile_number = $contact_number;
        }
        $ticket_insert = array(
            "user_id"=>$user_id,
            "module_id"=>($module_id && $module_id !='other') ? $module_id : null,
            "service_type"=>strtolower(trim($service_type)),
            "service_remark"=>$service_remark,
            "service_subject"=>$service_subject,
            "service_image"=>$service_image ?? null,
            "user_name"=>$user_name ?? null,
            "contact_number"=>$decodedToken->mobile_number,
            "status"=>1,
            "service_ticket_no"=>$service_ticket_no,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );

        $inserted_id = $this->Sitefunction->insertData("service_tickets",$ticket_insert);

        if(!$inserted_id){
            $status = "error";
            $message = "Insert error";
            $techfiles = (object)array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        /*@kiran@12-6-2023 Send mail*/
        $subject = 'Regarding Raised Service ticket ('.$service_ticket_no.')';
        $message = "Hi,<br> <br>The following information is given below in respect of the ticket raised :<br><br>Name : ".$decodedToken->firstname." ".$decodedToken->lastname."<br>Contact Number : ".$decodedToken->mobile_number."<br>Email Id : ".$decodedToken->email."<br>Description : ".$service_remark."<br><br>Kindly do the needful.<br><br>Thanks & Regards";
        $email = 'support@designx.in';
        //add attachment in mail #vipin@21Dec2023
        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"attachment"=>$attachment);
        $this->EmailModel->sendMailNew($arg_mail);

        $message_user = 'Hello '.$decodedToken->firstname.',<br><br>Thank you for reaching out to us. We are working on your issue (Ticket No-'.$service_ticket_no.') and will get back to you soon. Please let us know if you have any more questions. We will be happy to help. <br><br>Thanks,<br>Team Designx';
        $arg_mail = (object) array("email"=>$decodedToken->email,"subject"=>$subject,"message"=>$message_user);
        $this->EmailModel->sendMailNew($arg_mail);
        /* end*/

        $status = "success";
        $message = "Service ticket is generated & Ticket No. is this : ".$service_ticket_no;
        $techfiles = (object)array($inserted_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

}

?>