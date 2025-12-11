<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
#@mitesh@11122025#DashboardHighlights
class HighlightController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
    }

    public function index()
    {
        $data['data'] = [];
        $this->load->view("admin/settings/manage_highlights", $data); 
    }

}

?>