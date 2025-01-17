<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class GoogleLoginController extends CI_Controller {

    protected $table_users = 'users';
    
    public function __construct(){
        parent::__construct();
        $this->load->model('Sitefunction');
        require_once APPPATH.'third_party/GoogleLogin/Google_Client.php';
        require_once APPPATH.'third_party/GoogleLogin/contrib/Google_Oauth2Service.php';
    }

    public function GoogleLoginCallback()
    {
       /* $clientId = '501431700801-gka5u55cfarr389vbi3bcomodqlsb673.apps.googleusercontent.com'; 
        $clientSecret = 'LTF8AGzaLUjF43N_-B6GMFdU';*/
        //To Do : clientId and clientSecret config added                  
        $clientId = '502478998646-uanvrhsli60ihjm1lqh5n55j7684pr83.apps.googleusercontent.com';
        $clientSecret = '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'; 
        $redirectURL = base_url() .'signin/google';
        
        //https://curl.haxx.se/docs/caextract.html

        $gClient = new Google_Client();
        $gClient->setApplicationName('Login');
        $gClient->setClientId($clientId);
        $gClient->setClientSecret($clientSecret);
        $gClient->setRedirectUri($redirectURL);
        $google_oauthV2 = new Google_Oauth2Service($gClient); 
        
        if(isset($_GET['code'])) {
            $gClient->authenticate($_GET['code']);

            //get access token 
            $_SESSION['token'] = $gClient->getAccessToken();
            header('Location: ' . filter_var($redirectURL, FILTER_SANITIZE_URL));
        }

        if($_SESSION['token']) {
            //set access token 
            $gClient->setAccessToken($_SESSION['token']);
        }

        if ($gClient->getAccessToken()) {
            
            $userProfile = $google_oauthV2->userinfo->get();
            $email = $userProfile['email'];
            $arraylg = array("email"=>$email);
            $this->loginSetup($arraylg);

        }else{
            $url = $gClient->createAuthUrl();
            header("Location: $url");
            exit;
        }

    }

    public function loginSetup($arraylg)
    {
        $email = $arraylg['email'];

        $userData = $this->Sitefunction->fetchData("users",array("email"=>$email,"deleted_at"=>"0000-00-00 00:00:00"));
        
        if(!$userData){
            $this->session->unset_userdata('token');
            //$this->session->set_flashdata('error', 'Email id does not exits.');
            $this->session->set_flashdata('error', 'Email id does not exist.'); //@gunjan@08012025 - corrected exist word.
            redirect("/login");
        }

        $res = $userData[0];

        if($res->user_status == 1){
            $this->session->unset_userdata('token');
            $this->session->set_flashdata('error', 'You are not allowed to login into app as your account has been disabled by admin.');
            redirect("/login");
        }

        if($res->company_id){
            $company_data = $this->CommonConnectionModel->getIdWiseData("companies","company_id",$res->company_id);
            if($company_data && $company_data->company_status ==1){
                $this->session->unset_userdata('token');
                $this->session->set_flashdata('error', 'Your account is pending.');
                redirect("/login");
            }
        }

        $session_data = array(
            'USER_ID' => $res->user_id,
            'USER_NAME' => $res->firstname." ".$res->lastname,
            'USER_EMAIL'=>$res->email,
            'logged_in' => TRUE,
            'SITE_ID'=>$res->site_id,
            'PLANT_ID'=>$res->plant_id,
            'USER_ROLE' => $res->user_role,
            'user_avatar'=>$res->user_avatar,
            "last_password_update" => $res->password_updated_at
        );
        
        if(in_array($res->user_role, array(2,3,4,5,6,7))){
            $company_session = array("company_id"=>$res->company_id,"company_name"=>$company_data->company_name,"company_logo"=>$company_data->company_logo);
            $this->session->set_userdata('company_data' ,$company_session); 
        }

        $this->session->set_userdata('is_user_logged_in', $session_data);
        $this->session->set_flashdata('success', 'Login Successfully.');
        
        if($res->user_role == 1){
            redirect("admin/company/list");
        }
        if($res->user_role == 7){
            redirect("admin/digital/twin");
        }

        redirect("admin/dashboard");
    }

    public function samlCallback()
    {
        $SAMLResponse = $_REQUEST['SAMLResponse'];

        if(!$SAMLResponse){
            echo "Something went wrong! Can't login";
        }

        $xmlPayload = base64_decode($_REQUEST['SAMLResponse']);
        $doc = new DOMDocument();
        $doc->loadXML($xmlPayload);
        
        // Traverse User elements
        $data = array();
        foreach ($doc->getElementsByTagName('Attribute') as $attribute) {
            $data[$attribute->getAttribute('Name')] = $attribute->nodeValue;
        }

        if(!$data || !$data['email']){
            echo "Can't find email id.";
        }

        $arraylg = array("email"=>$data['email']);
        $this->loginSetup($arraylg);

    }
}

?>