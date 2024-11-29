<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class TicketController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('AuditDashModel');
        $this->load->model('CommonConnectionModel');
        $this->load->model('ModuleModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
    }

    // public function ticket(){
    //      $this->load->view('raise_ticket/add_ticket',$data);
    // }

    public function serviceTicket()
    {
        $this->User->canAcessSettings([2,3,5,7]); //@mitesh@14112024#brokenaccesscontrol
        // module list #vipin@18Jan2023
        $url  = site_url() . "api/v1/module/list?user_id=" . $this->user_id;
        $data['module_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // module list #vipin@18Jan2023
        $url  = site_url() . "api/v2/service/tickets?user_id=" . $this->user_id;
        $data['ticket_list'] = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
        $this->load->view('raise_ticket/add_service_ticket', $data);
    }

    public function addServiceTicket()
    {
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
    
}
