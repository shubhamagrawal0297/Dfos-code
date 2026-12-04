<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class BoldReportController extends CI_Controller{

    //@kiran@10072024#boldreportdfos
    public function __construct(){
        parent::__construct();
        $this->appLoginEmail = null;
        $this->appLoginUserId = null;
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            //@kiran@25042025 - Feature - 382122 - Route card view button in DFOS phone app - API
            $loginUserid = $this->input->get('login-userid');
            if($loginUserid){
                $loginUserid = $this->Sitefunction->decrypt($loginUserid);
                $loginData = $this->Sitefunction->fetchDataSingleRow("users",["user_id"=>$loginUserid],"email");
                $this->appLoginEmail = $loginData ? $loginData->email : '';
                $this->appLoginUserId = $loginData ? $loginUserid : null;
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
        if (!$this->isBoldReportServerUrl($reporturl) && $this->viewOtherReport($reporturl)) {
            return;
        }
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

    //@bhavesh@23112026 - xreport site1/site2 stays on the existing viewer; other hosts are handled separately
    private function isBoldReportServerUrl($reporturl)
    {
        $path = parse_url((string) $reporturl, PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            return false;
        }
        return strpos($path, '/reporting/site/site1/reports/') !== false
            || strpos($path, '/reporting/site/site2/reports/') !== false;
    }

    private function viewOtherReport($reporturl)
    {
        if ($this->isVishBiUrl($reporturl)) {
            $this->viewBoldBi($reporturl);
            return true;
        }
        return false;
    }

    private function isVishBiUrl($reporturl)
    {
        $parts = parse_url((string) $reporturl);
        if (!is_array($parts)) {
            return false;
        }
        $scheme = isset($parts['scheme']) ? strtolower((string) $parts['scheme']) : '';
        $host = isset($parts['host']) ? strtolower((string) $parts['host']) : '';
        $path = isset($parts['path']) ? (string) $parts['path'] : '';
        return $scheme === 'https' && $host === 'ai.dfos.co' && strpos($path, '/vish-bi/') === 0;
    }

    private function viewBoldBi($reporturl)
    {
        $reporturl = (string) $reporturl;
        $token = $this->dashboardAuthToken();
        $reporturlWithToken = append_dashboard_auth_token($reporturl, $token);
        if ($reporturlWithToken !== $reporturl) {
            $this->redirectVishReport($reporturlWithToken);
            return;
        }
        $data['reporturl'] = $reporturlWithToken;
        $this->load->view('bold-report/bold-bi-view', $data);
    }

    private function redirectVishReport($reporturl)
    {
        $target = site_url('admin/bold-report/view') . '?reporturl=' . urlencode($reporturl);
        $loginUserId = $this->input->get('login-userid');
        if (is_string($loginUserId) && $loginUserId !== '') {
            $target .= '&login-userid=' . urlencode($loginUserId);
        }
        redirect($target);
    }

    private function dashboardAuthToken()
    {
        $userId = $this->currentUserId();
        if ($userId === null || $userId === '') {
            return '';
        }
        $token = $this->AuditDashModel->getUserAuthToken($userId);
        if (!is_string($token)) {
            return '';
        }
        return trim($token);
    }

    private function currentUserId()
    {
        $sessionUser = $this->session->userdata('is_user_logged_in');
        if (is_array($sessionUser) && isset($sessionUser['USER_ID']) && $sessionUser['USER_ID'] !== '') {
            return $sessionUser['USER_ID'];
        }
        return $this->appLoginUserId;
    }
}
?>