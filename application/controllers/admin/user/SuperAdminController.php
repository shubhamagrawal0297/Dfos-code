<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class SuperAdminController extends CI_Controller {

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('CompanyModel');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) || $this->session->userdata('is_user_logged_in')['USER_ROLE'] != 1) {
            redirect("/");die();
        }
    }

    public function clearAuditScreen()
    {
        $data['company_list'] = $this->Sitefunction->getIdWiseAllData("companies");
        $this->load->view('settings/data_clear/data_clear_audit',$data);
    }

    public function auditDataClear()
    {
        $this->load->view('company/company_select_list',$data);
    }

}

?>