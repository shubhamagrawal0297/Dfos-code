<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)
class GoogleLoginNewController extends CI_Controller {

    protected $clientId;
    protected $clientSecret;
    protected $callback;

    public function __construct(){  
        parent::__construct(); 
        require_once APPPATH.'third_party/GoogleLogin/Google_Client.php';
        require_once APPPATH.'third_party/GoogleLogin/contrib/Google_Oauth2Service.php';
        $this->config->load('integrations', true);
        $this->clientId = $this->config->item('google_client_id', 'integrations');
        $this->clientSecret = $this->config->item('google_client_secret', 'integrations');
        $this->callback = base_url()."signin/google";
    }
    
    public function GoogleLoginCallbackNew(){
        
        $gClient = new Google_Client();
        $gClient->setApplicationName('Login');
        $gClient->setClientId($this->clientId);
        $gClient->setClientSecret($this->clientSecret);
        $gClient->setRedirectUri($this->callback);
        $google_oauthV2 = new Google_Oauth2Service($gClient);

        if(isset($_GET['code'])) {
            $gClient->authenticate($_GET['code']);
            $_SESSION['token'] = $gClient->getAccessToken();
            header('Location: ' . filter_var($this->callback, FILTER_SANITIZE_URL));
        }
        if($_SESSION['token']) {
            $gClient->setAccessToken($_SESSION['token']);
        }

        if ($gClient->getAccessToken()) {
            
            $userProfile = $google_oauthV2->userinfo->get();
            $email = $userProfile['email'];
            $accessToken = $_SESSION['token'];
            if(!$email){
                $this->session->set_flashdata('error', 'No record found.');
                redirect('login');
            }

            $this->session->set_userdata('is_sociallogin', 'google');//@kiran@16052025
                
            $tokenData = json_decode($accessToken);//@kiran@04042025
            $post_data = array("gmail_id"=>$tokenData->access_token ?? '',"email"=>$email);
            $url = site_url()."api/v1/login/gmail";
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
                $this->session->set_userdata('is_sociallogin', 'google');//@kiran@04042025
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
            $this->session->set_userdata('is_sociallogin', 'google');
            //@kiran@23042025-Improvement - Welcome text color set option for either white or black
            $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$login_data->company_id);
            $company_session = array("company_id"=>$login_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color,"font_color"=>$company_data->font_color);
            $this->session->set_userdata('company_data' ,$company_session);
            enable_announcement_popup();
            $this->session->set_flashdata('success', 'Login Successfully.'); 
            if($login_data->theme_type == 2) {
                redirect("admin/dashboard/new"); //@bhavesh@15072025-new design dashboard redirection
            } else {
                redirect("admin/dashboard");
            }

        }else{
            $url = $gClient->createAuthUrl();
            header("Location: $url");
            exit;
        }

    }

    //@kiran@18112026- SAML login callback code added to this new controller file
    public function samlCallback()
    {
        $SAMLResponse = $_REQUEST['SAMLResponse'];

        if (!$SAMLResponse) {
            echo "Something went wrong! Can't login";
        }

        $xmlPayload = base64_decode($_REQUEST['SAMLResponse']);
        $doc = new DOMDocument();
        $doc->loadXML($xmlPayload);

        $data = array();
        foreach ($doc->getElementsByTagName('Attribute') as $attribute) {
            $data[$attribute->getAttribute('Name')] = $attribute->nodeValue;
        }

        if (!$data || !$data['email']) {
            echo "Can't find email id.";
        }

        $arraylg = array("email" => $data['email']);
        $this->loginSetup($arraylg);
    }
    public function loginSetup($arraylg)
    {
        $email = $arraylg['email'];

        $userData = $this->Sitefunction->fetchData("users", array("email" => $email, "deleted_at" => "0000-00-00 00:00:00"));

        if (!$userData) {
            $this->session->unset_userdata('token');
            $this->session->set_flashdata('error', 'Email id does not exist.');
            redirect("/login");
        }

        $res = $userData[0];

        if ($res->user_status == 1) {
            $this->session->unset_userdata('token');
            $this->session->set_flashdata('error', 'You are not allowed to login into app as your account has been disabled by admin.');
            redirect("/login");
        }

        if ($res->company_id) {
            $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $res->company_id);
            if ($company_data && $company_data->company_status == 1) {
                $this->session->unset_userdata('token');
                $this->session->set_flashdata('error', 'Your account is pending.');
                redirect("/login");
            }
        }

        $session_data = array(
            'USER_ID' => $res->user_id,
            'USER_NAME' => $res->firstname . " " . $res->lastname,
            'USER_EMAIL' => $res->email,
            'logged_in' => TRUE,
            'SITE_ID' => $res->site_id,
            'PLANT_ID' => $res->plant_id,
            'USER_ROLE' => $res->user_role,
            'user_avatar' => $res->user_avatar,
            "last_password_update" => $res->password_updated_at
        );

        if (in_array($res->user_role, array(2, 3, 4, 5, 6, 7))) {
            $company_session = array(
                "company_id" => $res->company_id,
                "company_name" => $company_data->company_name,
                "company_logo" => $company_data->company_logo
            );
            $this->session->set_userdata('company_data', $company_session);
        }

        $this->session->set_userdata('is_user_logged_in', $session_data);
        enable_announcement_popup();
        $this->session->set_flashdata('success', 'Login Successfully.');

        if ($res->user_role == 1) {
            redirect("admin/company/list");
        }
        if ($res->user_role == 7) {
            redirect("admin/digital/twin");
        }

        redirect("admin/dashboard");
    }
    //@kiran@18112026- end

} ?>