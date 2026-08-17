<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

//session_start();

class EmailTemplateController extends CI_Controller {

	public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('User');
        $this->load->model("EmailModel");
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
    }

	public function email_template_list($template_id)
    {        
    	$data['template_id'] = $template_id;      
        $data['template_data'] = $this->EmailModel->getEmailContent($template_id);
        $data['template_list'] = $this->EmailModel->getEmailContent();
        $this->load->view('emailtemplate/emailtemplate',$data);	
    }

    public function email_template_edit($template_id)
    {
        $subject = $this->input->post("subject");
        $message = $this->input->post("message");

        if($subject !='' && $message !='')
        {
            $insertData = array(
                "subject"=>$subject,
                "message"=>$message,
            );

            $template_data = $this->Sitefunction->updateData("email_templates","email_template_id",$template_id,$insertData);
            $this->session->set_flashdata('success', 'Template updated Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function sendTestEmail()
    {
        $email = $this->input->get("email");
        if(!$email) {
            echo "Please add email";die();
        }

        $cc = NULL;//"kiran.suthar@designx.in,deep.sheth@designx.in,bhavesh.patel@designx.in";

        $subject = "Testing email from Kiran-Designx";
        $message = "Test email test message : Kiran-Designx";

        $arg_mail = (object) array("email"=>$email,"subject"=>$subject,"message"=>$message,"is_debug"=>1);
        $is_email_sent = $this->EmailModel->sendMailNew($arg_mail);

        print_r($is_email_sent);
    }
}
