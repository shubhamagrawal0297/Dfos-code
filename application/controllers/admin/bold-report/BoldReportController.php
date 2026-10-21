<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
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

        //@kiran@11112025 - Hero - Code changes required for New URL related to Bold Report
        $boldReportCredentials = $this->Sitefunction->fetchData("dfos_credentials",["deleted_at"=>null,"cred_type"=>"bold_report"]);
        if($boldReportCredentials){
            foreach($boldReportCredentials as $credential){
                if($credential->slug == 'boldreport_secretCode'){
                    $secretCode = $credential->value;
                }
                if($credential->slug == 'boldreport_secretCode_site2'){
                    $secretCode_site2 = $credential->value;
                }
                if($credential->slug == 'boldreport_baseurl_site1'){
                    $site1BaseUrl = $credential->value;
                }
                if($credential->slug == 'boldreport_baseurl_site2'){
                    $site2BaseUrl = $credential->value;
                }
            }
        }
        if(!isset($secretCode)){
            echo "Bold Report Secret Code not found. Please contact administrator.";
            return false;
        }
        $data['boldReportHostname'] = parse_url($site1BaseUrl, PHP_URL_HOST);

        //@kiran@19112025 - Static URL added to resolve authorization issue for bold-report 11.1.10 version which is installed in hero-new instance
        if($_SERVER['HTTP_HOST'] == 'dfos.heromotocorp.com'){
            $reportServerBaseUrlViewer = "http://localhost:6551/reporting/api/site/site1";
        }else{
            $reportServerBaseUrlViewer = $site1BaseUrl;
        }
        $data['reportServerBaseUrlViewer'] = $reportServerBaseUrlViewer;
        //end@kiran@19112025

        //end@kiran@11112025

        $data['secretCode'] = $secretCode;
        $data['reportServerBaseUrl'] = $site1BaseUrl;//@kiran@13062025#boldreportsite2 - 387441 - Without login needs to implement in Xreport Site 2 
        if($reporturl):
            $path = parse_url($reporturl, PHP_URL_PATH);
            $parts = explode('/', $path);
            $data['report_id'] = $parts[5];
            //@kiran@13062025#boldreportsite2 - 387441 - Without login needs to implement in Xreport Site 2 
            if(is_array($parts) && in_array('site2',$parts)){
                $data['reportServerBaseUrl'] = $site2BaseUrl;
                $data['secretCode'] = $secretCode_site2;//@kiran@24062025#boldreportsite2
                $data['reportServerBaseUrlViewer'] = $site2BaseUrl; //@kiran@20032026 - Bold report site2 report loading issue resolved
            }
            //end
        endif;
        $data['reporturl'] = $reporturl;//@kiran@11112024
        $this->load->view('bold-report/bold-report-view',$data);
    }
}
?>