<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');
class BoldReportController extends CI_Controller{

    //@kiran@10072024#boldreportdfos
    public function __construct(){
        parent::__construct();
        $this->appLoginEmail = null;
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            //@kiran@25042025 - Feature - 382122 - Route card view button in DFOS phone app - API
            $loginUserid = $this->input->get('login-userid');
            if($loginUserid){
                $loginUserid = $this->Sitefunction->decrypt($loginUserid);
                $loginData = $this->Sitefunction->fetchDataSingleRow("users",["user_id"=>$loginUserid],"email");
                $this->appLoginEmail = $loginData ? $loginData->email : '';
            }else{
                redirect("login", 'refresh');
                die();
                //$this->appLoginEmail = "kiran.suthar@designx.in";
            }
            //end
        }
    }
    
    //@kiran@25072024#boldreportdfos
    public function index(){
        $reporturl = $this->input->get('reporturl');
        $data['report_id'] = "";
        $data['userEmail'] = $this->session->userdata("is_user_logged_in")['USER_EMAIL'] ?? $this->appLoginEmail;
        $data['secretCode'] = 'Rr2lF6lTSpALnjWsDNvd0uGrTcpTy8F';
        if($reporturl):
            $path = parse_url($reporturl, PHP_URL_PATH);
            $parts = explode('/', $path);
            $data['report_id'] = $parts[5];
        endif;
        $data['reporturl'] = $reporturl;//@kiran@11112024
        $this->load->view('bold-report/bold-report-view',$data);
    }
}
?>