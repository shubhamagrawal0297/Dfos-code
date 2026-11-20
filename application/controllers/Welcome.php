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
