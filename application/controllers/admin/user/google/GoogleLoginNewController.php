<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
//@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)
class GoogleLoginNewController extends CI_Controller {

    protected $clientId;
    protected $clientSecret;
    protected $callback;

    public function __construct(){  
        parent::__construct(); 
        require_once APPPATH.'third_party/GoogleLogin/Google_Client.php';
        require_once APPPATH.'third_party/GoogleLogin/contrib/Google_Oauth2Service.php';
        $this->clientId = '501431700801-gka5u55cfarr389vbi3bcomodqlsb673.apps.googleusercontent.com';
        $this->clientSecret = 'LTF8AGzaLUjF43N_-B6GMFdU';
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
                
            $post_data = array("gmail_id"=>$accessToken,"email"=>$email); 
            $url = site_url()."api/v1/login/gmail";
            $api_response = $this->Sitefunction->callAPI("POST",$url,$post_data,$this->Authorization,"return_status");
            if($api_response && $api_response->status != "success"){
                $this->session->set_flashdata('error', $api_response->message);
                redirect('login');
            }

            $login_data = $api_response->Root;
            //@kiran@24032025#ssoMultiEmail
            if (in_array($login_data->user_role, [2, 7])) {
                // Find email users
                $totalEmail = $this->db->from("users u")
                    ->select('u.email')
                    ->join("companies c", "c.company_id = u.company_id", "inner") // Join instead of subquery
                    ->where("u.email", $email)
                    ->where("u.deleted_at", "0000-00-00 00:00:00")
                    ->where("u.user_status", 0)
                    ->where_in("u.user_role", [2, 7])
                    ->where("c.company_status", 0) // Applying company status filter
                    ->where("c.deleted_at", "0000-00-00 00:00:00") // Ensuring company is not deleted
                    ->get()
                    ->result();
                if (count($totalEmail) > 1) {
                    $this->session->set_userdata('login_email_id', $email);
                    $this->session->set_userdata('accessToken', $accessToken);
                    redirect("admin/user/outlook/OutlookLoginController/selectCompany");
                }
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
                'useragent' => $_SERVER['HTTP_USER_AGENT']
            );

            $this->session->set_userdata('is_user_logged_in', $session_data);

            $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$login_data->company_id);
            $company_session = array("company_id"=>$login_data->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo,"super_dashboard_status"=>$company_data->super_dashboard_status,"theme_color"=>$company_data->theme_color);
            $this->session->set_userdata('company_data' ,$company_session);
            $this->session->set_flashdata('success', 'Login Successfully.'); 

            redirect("admin/dashboard");

        }else{
            $url = $gClient->createAuthUrl();
            header("Location: $url");
            exit;
        }

    }

} ?>