<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require "vendor/autoload.php";
use myPHPnotes\Microsoft\Auth;
use myPHPnotes\Microsoft\Handlers\Session;
use myPHPnotes\Microsoft\Models\User;
class OutlookLoginController extends CI_Controller {

    public function __construct()
    {   
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');
        

        parent::__construct();
        $this->load->model('User');
        
        $this->site_url = base_url();
        $this->Authorization = '';


        if($this->site_url == 'https://designai.tvsmotor.com/dfos/'){
            $this->clientId = "990178d0-daf8-4c3c-a5df-2f917e154064";
            $this->tenantId = "d30feff3-78f9-476a-81e4-c71b80743988";
            $this->client_secret = "vVa8Q~3NCVKFkL0BjMy5soxPgG2MqE15sQHIobyu";
        }else{

            $this->clientId = "a3b6a9ad-bc76-4498-a83f-252aa47153c6";
            $this->tenantId = "common";//4244aabd-0060-4324-a188-b683e653be9c
            $this->client_secret = "yLZ8Q~~w_svorH2Qfb65nM0.dkaZI5bh2VvOybW_";//BDN8Q~gsGTbXJQn.ct3DrFmTz7wh1r2r8MZxJcec//@kiran@21032025  //@kiran@17092025 - Outlook secret changed due to existing key expired
        }
        $this->callback = base_url()."signin/data";
        $this->scopes = ["User.Read"]; 
    }
    
    public function OutlookLogin(){
        
        $microsoft = new Auth($this->tenantId, $this->clientId,$this->client_secret,$this->callback,$this->scopes);
        
        header("location: " . $microsoft->getAuthUrl());
        
    }





    public function OutlookLoginCallback(){
         
         
         $auth = new Auth(Session::get("tenant_id"),Session::get("client_id"),  Session::get("client_secret"), Session::get("redirect_uri"), Session::get("scopes"));
         $tokens = $auth->getToken($_REQUEST['code'], Session::get("state"));
         $accessToken = $tokens->access_token; 
         $auth->setAccessToken($accessToken);   
         $user = new User;
         $email = $user->data->getUserPrincipalName();  
         
        if(!$email){
            $this->session->set_flashdata('error', $api_response->message);
            redirect('login');
        }

        $this->session->set_userdata('is_sociallogin', 'outlook');//@kiran@16052025

        $post_data = array("outlook_token"=>$accessToken,"email"=>$email); 
        $url = site_url()."api/v1/login/outlook";
        $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
         
        if($api_response && $api_response->status != "success"){
            $this->session->set_flashdata('error', $api_response->message);
            redirect('login');
        }
        
        $login_data = $api_response->Root;
        //@kiran@24032025#ssoMultiEmail //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
        if($login_data->is_companyselect_screen){
            $this->session->set_userdata('login_email_id', $email);
            $this->session->set_userdata('login_user_id', $login_data->user_id);
            $this->session->set_userdata('is_sociallogin', 'outlook');
            redirect("admin/user/outlook/OutlookLoginController/selectCompany");
        }
        // end


         $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname." ".$login_data->lastname,
            'USER_EMAIL'=>$login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar'=>$login_data->user_avatar,
            "token"=>$login_data->Authorization,
            "last_password_update" => $login_data->password_updated_at,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            'ipaddress' => $_SERVER['REMOTE_ADDR'],
            'useragent' => $_SERVER['HTTP_USER_AGENT'],
            'selected_theme' => $this->User->ensureThemeTypeIsNewUi($login_data), //@bhavesh@15072025 //@mitesh@19092026#ForceThemeType2
         );
        
        //@kiran@25112024 - VAPT Session fixation issue resolved
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata('is_user_logged_in', $session_data);
        $this->session->set_userdata('is_sociallogin', 'outlook');

         $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$login_data->company_id);
         //@kiran@23042025-Improvement - Welcome text color set option for either white or black
         $company_session = array("company_id"=>$login_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color,
         "font_color"=>$company_data->font_color);
         $this->session->set_userdata('company_data' ,$company_session);
         enable_announcement_popup();
         $this->session->set_flashdata('success', 'Login Successfully.'); 

        //  if($login_data->user_role == 1){
        //     redirect("admin/company/list");
        //  }
        //  if($login_data->user_role == 7){
        //     redirect("admin/digital/twin");
        //  }
         
        if($login_data->theme_type == 2) {
            redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
        } else {
            redirect("admin/dashboard");  
        }
    
    }

    //@kiran@24032025#ssoMultiEmail //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
    public function selectCompany(){
        
        $login_email_id = $this->session->userdata('login_email_id');
        $login_user_id = $this->session->userdata('login_user_id');

        if(!$login_email_id || !$login_user_id){
            //$this->session->set_flashdata('error', 'UserId not found'); 
            redirect('login');
        }
        
        $authorization = $this->AuditDashModel->getUserAuthToken($login_user_id);
        
        $url  = site_url()."api/v4/user/companies?email=".$login_email_id."&user_id=".$login_user_id;
        $companies = $this->Sitefunction->callAPI("GET",$url,"",$authorization);
        if(!$companies){
            $this->session->set_flashdata('error', 'Companies not found for this user.'); 
            redirect('login');
        }

        $data = [];
        $data['companies'] = $companies;
        $data['username'] = $companies ? $companies[0]->username : $login_email_id;
        $this->load->view('login/select_company',$data);
    }

    //@kiran@24032025#ssoMultiEmail //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
    public function selectCompanyStore($company_id,$login_user_id){ 

        if(!$company_id || !$login_user_id){
            redirect('login');
        }

        $authorization = $this->AuditDashModel->getUserAuthToken($login_user_id);

        //@kiran@07042025
        $is_sociallogin = $this->session->userdata('is_sociallogin');
        $login_type = !$is_sociallogin ? 'email' : $is_sociallogin;

        $url  = site_url()."api/v4/user/company-user-data?user_id=".$login_user_id."&login_type=".$login_type;
        $api_response = $this->Sitefunction->callAPI("GET",$url,"",$authorization,"return_status");
        if(!$api_response || $api_response->status != 'success' || empty($api_response->Root)){
            $message = ($api_response && !empty($api_response->message))
                ? $api_response->message
                : 'Record not found for this user.';
            $this->session->set_flashdata('error', $message);
            if ($this->session->userdata('login_email_id')) {
                $this->session->set_flashdata('email', $this->session->userdata('login_email_id'));
            }
            redirect('login');
        }

        $login_data = $api_response->Root;

        //@kiran@040402025 - Improvement - Implement Outlook login reference URL redirection functionalit
        $is_sociallogin = $this->session->userdata('is_sociallogin');
        if(!$is_sociallogin){
            //@kiran@25082026#forcedPasswordReset - 90-day policy handled in process_login / resolvePostLoginPasswordReset after auth
            //@kiran@08052025#socialloginenable - Check MFA and Verify OTP
            if($login_data->enable_mfa == 1){
                if (empty($login_data->dataValue)) {
                    $this->session->set_flashdata(
                        'error',
                        !empty($login_data->mfa_otp_error)
                            ? $login_data->mfa_otp_error
                            : 'No mobile number is registered on your account. Please contact your admin to update your profile.'
                    );
                    if ($this->session->userdata('login_email_id')) {
                        $this->session->set_flashdata('email', $this->session->userdata('login_email_id'));
                    }
                    redirect('login');
                }

                $otp_verification_url = site_url('user/verifyOtp');
                $this->session->set_flashdata('success', 'An OTP has been sent to your registered mobile number.');
                $this->session->set_userdata('otp_session_token', $login_data->dataValue);
                $this->session->set_userdata('otp_masked_mobile', $login_data->masked_mobile ?? '');
                redirect($otp_verification_url);
            }
            //end@kiran
        }
        //End

        //@kiran@25082026#forcedPasswordReset - Web: no session until password is changed (email login only)
        if (!$this->User->isSocialLoginContext($login_data)) {
            $login_data->type = '';
            $login_data->login_type = $login_type;
            if ($this->User->redirectWebToMandatoryPasswordIfRequired($login_data) === true) {
                return;
            }
            if ($this->User->redirectWebTo90DayPasswordIfRequired($login_data) === true) {
                return;
            }
        }

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname." ".$login_data->lastname,
            'USER_EMAIL'=>$login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar'=>$login_data->user_avatar,
            "token"=>$login_data->Authorization,
            "last_password_update" => $login_data->password_updated_at,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            'ipaddress' => $_SERVER['REMOTE_ADDR'],
            'useragent' => $_SERVER['HTTP_USER_AGENT'],
            'selected_theme' => $this->User->ensureThemeTypeIsNewUi($login_data), //@bhavesh@15072025 //@mitesh@19092026#ForceThemeType2
        );
        //@kiran@25112024 - VAPT Session fixation issue resolved
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata('is_user_logged_in', $session_data);
        if ($is_sociallogin) {
            $this->session->set_userdata('is_sociallogin', $is_sociallogin);
        }

        $company_data = $login_data;
        //@kiran@23042025-Improvement - Welcome text color set option for either white or black
        $company_session = array("company_id"=>$company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color,"font_color"=>$company_data->font_color);
        $this->session->set_userdata('company_data' ,$company_session);
        enable_announcement_popup();
        $this->session->set_flashdata('success', 'Login Successfully.');

        if($login_data->user_role == 1){ //Super-admin
            redirect("admin/company/list");
        }

        //@kiran@040402025 - Improvement - Implement Outlook login reference URL redirection functionalit
        $referrer_url = $this->session->userdata('referrer_url');

        //@kiran@10022026#impSecurityResetpassword
        if ($referrer_url && strpos($referrer_url, 'user/resetpassword') !== false) {
            redirect('admin/dashboard');
            exit;
        }
        //end@kiran

        //@kiran@24042025 - Select company redirect issue
        $this->load->library('user_agent');
        $previous_url = $this->agent->referrer();
        $hostname = isset($_SERVER['SERVER_NAME']) ? $_SERVER['SERVER_NAME'] : gethostname();
        if($referrer_url == $previous_url || $referrer_url == $hostname){
            $referrer_url = null;
        }
        //end
        
        if($referrer_url){
            $this->User->redirectToRefererUrl(
                [
                    "referrer_url"=>$referrer_url,
                    "user_id"=>$login_user_id,
                    "login_data"=>$login_data
                ]
            );
        }
        //End
        
        if($login_data->theme_type == 2) {
            redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
        } else {
            redirect("admin/dashboard");  
        }
    
    }


} ?>