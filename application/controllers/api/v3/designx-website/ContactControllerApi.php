<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class ContactControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');

        // Allow from any origin
        if (isset($_SERVER['HTTP_ORIGIN'])) {
            header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        }
    }

    /*
    For dxwebsite contact form
    Created by : Vipin
    created At : 27Jan2024 
    */

    public function saveContactDetail_post()
    {
        try {

            $name = $this->input->post("name");
            $email = $this->input->post("email");
            $phone = $this->input->post("phone");
            $company_name = $this->input->post("company_name");
            $subscribe_news = $this->input->post("subscribe_news");
            $remark = $this->input->post("remark");

            $param_req = ['name', 'email'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $insert_data = $this->input->post();
            $insert_data['created_at'] = CURRENT_DATETIME;

            $is_inserted = $this->db->insert('contact_us_dxwebsite',$insert_data);

            if($is_inserted){
                $email_id = 'info@designx.in';
                $subject = 'Contact Us';
                $message = "A new enquiry has been submitted through our website.<br><br>Enquiry Details:<br><br>From : $name <br>Email : $email";
                if(!empty($phone)){
                    $message .=" <br>Phone Number: $phone";
                }
                if(!empty($company_name)){
                    $message .=" <br>Company Name: $company_name";
                }

                $message .=" <br>Remarks : $remark<br><br>Please review the details and follow up with the user promptly.<br><br>Thank You.<br><br>Best Regards,<br>NRV Designx Pvt Ltd<br><br><img src='".base_url()."assets/image_used/new-logo-designx-1024x313.png' width='159' height='49'>";
                $arg_mail = (object) array("email"=>$email_id,"subject"=>$subject,"message"=>$message);
                $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);

                $email_id = $email;
                $subject = 'Contact Us';
                $message = "Dear $name ,<br><br> Thank you for reaching out. We have received your message and will respond to you as soon as possible.<br><br>Best Regards, <br> NRV Designx Pvt Ltd<br><br><img src='".base_url()."assets/image_used/new-logo-designx-1024x313.png' width='159' height='49'>";
                $arg_mail = (object) array("email"=>$email_id,"subject"=>$subject,"message"=>$message);
                $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);

            }

            if(empty($is_inserted)):
                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong.',
                ];
                $this->response($response, 403);
            else:
                $response = [
                    'status' => 'success',
                    'message' => 'Thanks for contacting us.We will reach you soon.',
                ];
                $this->response($response, 200);
            endif;

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>