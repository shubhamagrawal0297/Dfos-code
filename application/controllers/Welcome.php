<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    // testing Nilesh.designx vipin
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	 public function __construct()
    {
        parent::__construct();
        // ini_set('display_errors', '1');
        // error_reporting(E_ALL);
        //Testing by Kiran-designx
        
        $this->load->model('EmailModel');
        $this->load->helper('react');
    }


	public function index()
	{
		if ($this->session->userdata('is_user_logged_in'))
        {
            redirect("admin/dashboard",'refresh');
        }
        else
        {
            redirect("/login");
        }	
	}




    public function emailCheck()
    {
         $this->load->library('email');
         $config = array();
         // $config['protocol'] = 'smtp';
         // $config['smtp_host'] = 'us2.smtp.mailhostbox.com';
         // $config['smtp_user'] = 'donotreply@dfos.co';
         // $config['smtp_pass'] = 'q!OC$m!lA5';
         // $config['smtp_port'] = 587;


         // $email_code = $this->generate_rand_six_digit_opte(); 
         // $this->email->initialize($config);
         // $this->email->set_newline("\r\n");
         // $this->email->from($config['smtp_user'], 'DesignX');
         // $this->email->to($email);

        $config['protocol'] = 'smtp';
        $config['smtp_host'] = 'smtp.gmail.com';	
        $config['smtp_user'] = 'ifactory@dfos.co';	
        $config['smtp_pass'] = 'Ifact123456#@!';
        $config['smtp_port'] = '587';
        $config['mailtype'] = 'html';
        $config['send_multipart'] = FALSE;
        $config['charset'] = 'utf-8';
        $config['wordwrap'] = TRUE;
        $email_code = $this->generate_rand_six_digit_opte(); 
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        $this->email->from($config['smtp_user'], 'DesignX');
         // $this->email->to($email);
        $email = "chandrma.verma@designx.in,admin@dfos.co"; 
        $this->email->to($email);

	    // $config['_smtp_auth'] = TRUE;
	    // $config['smtp_crypto'] = 'tls';
	
	
	    $this->email->set_newline("\r\n");
 

        $this->email->subject('OTP verification code');
        $this->email->message('Enter this verification code :'. $email_code .' into the corresponding box');

        if($this->email->send() == TRUE)
        {   

            $sessionarray = array('email_code'  => $email_code);

 

             
            $this->session->set_userdata('user_email_code',$sessionarray);
            return true; 
               // echo "Check your email inbox for the OTP verification code and then enter the code into the corresponding box and click the Submit button";
        }
        else
        { 
            return false; 
               // echo "Something went wrong. Not able to send email";
        }
    }



	public function testmail()
	{

		// echo "Hello";
        $email = "chandrma.verma@designx.in,himanshu.rana@designx.in,amit.kumar@designx.in,kiran.suthar@designx.in"; ///chandrma.verma@designx.in
        $subject = "Gsuite Report";
        $message = "<p>Hello Gsuite</p>";
        $message .= "<p>Testing SES</p>";


        $res = $this->EmailModel->sendEmail($email,null,$subject,$message,null,null,null);
        if($res)
        echo "Email send successfully";
        else
        echo $this->email->print_debugger();                      
	}



    public  function send() 
    {       

        $this->load->library('email');
        $config = array();
        $config['protocol'] = 'smtp'; 
        $config['smtp_host'] = 'smtp.gmail.com';        
        $config['smtp_user'] = 'ifactory@dfos.co';	
        $config['smtp_pass'] = 'Ifact123456#@!';
        $config['smtp_port'] = 465;                    
        $config['smtp_crypto'] = 'tls';
        $config['mailtype'] = 'text';
        $config['charset'] = 'iso-8859-1';
        $this->email->initialize($config);
        $this->email->set_newline("\r\n");
        $this->email->from('ifactory@dfos.co', 'DFOS DesignX AWS');
        $this->email->to('chandrma.verma@designx.in');

        $this->email->subject('Email Test');
        $this->email->message('Testing the email class.');

        // $this->email->send();

        echo $this->email->print_debugger();

            // $this->load->view('email_view');
        if($this->email->send())
            echo "Email send successfully";
        else
            echo"error";
    }

    public function password_info(){
        $password = $this->input->get("password");
        $password_en = $this->Sitefunction->decrypt($password);
        echo $password_en;exit;
    }

    public function reactTest() {
        //echo 'test';die();
        $this->load->view('welcome');
    }
 
    public function userProfile() {
        $this->load->view('react-app/user-profile');
    }
 
    public function botEditor() {
        $this->load->view('react-app/bot-editor');
    }
    public function getSessionData() {
        $userID = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $token = $this->session->userdata("is_user_logged_in")['token'];
        //echo '<pre>'; print_r($userID); echo '<br/>';  print_r($token); die();
        echo json_encode([
            'user_id' => $userID,
            'token' => $token,
        ]);
    }

    public function reactDemo() {
        $this->load->view('react-app/react-demo');
    }
}
