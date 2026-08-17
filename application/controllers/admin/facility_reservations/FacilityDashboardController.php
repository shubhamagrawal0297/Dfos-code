<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class FacilityDashboardController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->module_id = $this->session->userdata("is_user_logged_in") ['module_id'];
    }
    
    public function dashboard(){
        $dashboardurls = $this->Sitefunction->fetchData("modules_url",array("module_id"=>$this->module_id));
        $this->load->view('facility_reservations/dashboard/dashboard',["dashboardurls"=>$dashboardurls]);
    }
}

?>