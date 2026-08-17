<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
require_once 'vendor/autoload.php';

class AuthApiController extends REST_Controller {
    
    private $oauthConfig;
    
    public function __construct(){
        parent::__construct();
        $this->authUrl = site_url()."/authorize";
        $this->oauthConfig = [
            // 'domain' => 'devn.dfos.co/dfos-admin/mitesh',
            'domain'=>'dev-xkvuhilbnb2135d6.us.auth0.com',
            'client_id' => 'eTtPUPrr8LX1gRzdOd0Lt7KoMFHIDeHs',
            'client_secret' => 'nAdov74-3LfZeoUGDIJvNJcIok417DE6kPPtOIQGFiurB7RlSFCFT9G6ilRodfbZ',
            'redirect_uri' => 'https://xreport.dfos.co/signin-oauth',
            'scope' => 'openid profile email',
        ];
        error_reporting(E_ALL);
        ini_set('display_errors', '1');
    }

    public function authorizationPage_get()
    {
        $clientId = $this->input->get('client_id');
        $redirectURI = $this->input->get('redirect_uri');
        if($clientId == $this->oauthConfig['client_id'] && $redirectURI == $this->oauthConfig['redirect_uri'])
        {
            log_message('debug', 'AuthAPI - Step 1 executed');
            $auth0 = new \Auth0\SDK\Auth0($this->oauthConfig);
            $loginUrl = $auth0->getLoginUrl();
            redirect($loginUrl);
        }
        else
        {
            $redirect_url = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : base_url();
            redirect($redirect_url,403);
        }
    }

    public function openLoginPage_get()
    {
        $state = $_GET['state'];
        $data = array(
            'redirect_uri'=>$_GET['redirect_uri'],
            'code'=>$state
        );

        $this->session->set_userdata('oauth_state', $state);
        $this->load->view('user/oauth/oauth-login',$data);
    }

    public function accessToken_get()
    { 
        #function to be call while hit token end point 
    }

    public function callback_get()
    {
        echo "<pre>";
        print_r($_GET);
        die;
    }

    public function authorization_post() 
    {
        try {
            
            $redirect_uri = $this->input->post('redirect_uri');
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $code = $this->input->post('code');

            if (!$email || !$password || !$redirect_uri || !$code) {
                $this->response(['status' => 'invalid', 'message' => 'Login fail.'], 403);
            }

            // Validate the provided code against the stored session code
            if ($code != $this->session->userdata('oauth_state')) {
                $this->response(['status' => 'invalid', 'message' => 'Invalid code.'], 403);
            }

            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en,1);

            if (!$res){
                $this->response(['status' => 'invalid', 'message' => 'Login fail.'], 403);
            } 
            
            $this->Sitefunction->updateData("users", "user_id", $res->user_id, ["Authorization" => $code, "last_logged_in" => CURRENT_DATETIME]);
            $response = [
                'status' => 'success',
                'message' => 'Logged IN.',
                'data' => ['token' => $code]
            ];

            #After successful login what next
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = ['status' => 'error', 'message' => $e->getMessage()];
            $this->response($response, 400);
        }
    }

    public function authUserInfo_get()
    {
        try {
            
            $token = $this->input->get('token');

            if(!$token):
                $response = [
                    'status' => 'invalid',
                    'message' => 'Please fill all fields.'
                ];
                $this->response($response, 403);
            endif;

            $userData = $this->Sitefunction->fetchData("users",array("Authorization"=>$token,"deleted_at"=>"0000-00-00 00:00:00","email,firstname,lastname")) [0] ?? false;
            if(!$userData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found.'
                ];
                $this->response($response, 403);
            endif;

            $userinfo = array(
                "email"=>$userData->email,
                "firstname"=>$userData->firstname,
                "lastname"=>$userData->lastname
            );

            $response = [
                'status' => 'success',
                'message' => 'User data.',
                'data' => $userinfo
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    #DB connection API
    public function dbLoginFn_get()
    {
        $response = [];

        log_message('debug', 'dbLoginFn_get function call from oauth2.0 console');
        try{

            $email = $_SERVER['PHP_AUTH_USER'];
            $password = $_SERVER['PHP_AUTH_PW'];

            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en,1);

            if (!$res){
                log_message('debug', 'Login Failed');
                $this->response($response, 403);
            }
            else
            {
                log_message('debug', 'Login success');
                $response = [
                    'user_id'=>$res->user_id,
                    'nickname'=>ucwords($res->firstname." ".$res->lastname),
                    'email'=>$res->email,
                    'profile'=> $res->user_avatar !='' ? site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/".$res->user_avatar : site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png"
                ];
                $this->response($response, 200);
            }
        }
        catch(Exception $e) {
            $this->response($response, 403);
        }
    }
}
?>