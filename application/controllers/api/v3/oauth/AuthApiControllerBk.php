<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
require_once('vendor/autoload.php');
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class AuthApiController extends REST_Controller {
    
    private $clientId = 'eTtPUPrr8LX1gRzdOd0Lt7KoMFHIDeHs';
    private $clientSecret = 'nAdov74-3LfZeoUGDIJvNJcIok417DE6kPPtOIQGFiurB7RlSFCFT9G6ilRodfbZ';
    private $authUrl;
    private $granted_url = ["https://xreport.dfos.co/signin-oauth"];

    public function __construct(){
        parent::__construct();
        $this->authUrl = site_url()."oauth/authorize";
    }

    public function callback_get()
    {
        echo "<pre>";
        print_r($_REQUEST);
        die;
        $code = $_GET['code'];

        $curl = curl_init();

        $postFields = [
            'grant_type'=>'authorization_code',
            'client_id'=>'eTtPUPrr8LX1gRzdOd0Lt7KoMFHIDeHs',
            'client_secret'=>'nAdov74-3LfZeoUGDIJvNJcIok417DE6kPPtOIQGFiurB7RlSFCFT9G6ilRodfbZ',
            'code'=>$code,
            'redirect_uri'=>'https://devn.dfos.co/dfos-admin/mitesh/oauth/callback'
        ];

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://dev-xkvuhilbnb2135d6.us.auth0.com/oauth/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($postFields),
            CURLOPT_HTTPHEADER => [
                "content-type: application/x-www-form-urlencoded"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
        echo "cURL Error #:" . $err;
        } else {
        echo $response;
        }

        return $response;
    }

    public function oauthLogin_get()
    {
        $client_id = $this->input->get('client_id');
        $redirect_uri = $this->input->get('redirect_uri');
        $response_type = $this->input->get('response_type');
        $state = $this->input->get('state');
        $code = $_SESSION['authorization_code'];### This code will be a valid JWT token having proper user details
        // echo "<pre>IN Login Get";
        // print_r($_GET);
        // die;
        $authorizationUrl = 'https://devn.dfos.co/dfos-admin/mitesh/oauth/authorize?code='.$code.'&state=' . urlencode($state);
        // echo "Inside the lgin function";die;
        header('Location: ' . $authorizationUrl);
        exit;
    }

    public function authorizationPage_get()
    {
        echo "<pre>";
        print_r($_REQUEST);
        //die;

        $authorizationUrl = "https://dev-xkvuhilbnb2135d6.us.auth0.com/authorize?response_type=code&client_id=eTtPUPrr8LX1gRzdOd0Lt7KoMFHIDeHs&redirect_uri=https://devn.dfos.co/dfos-admin/mitesh/oauth/callback&scope=email&state=".$_REQUEST['state']."&approval_prompt=auto";
        
        echo $authorizationUrl;
        header('Location: ' . $authorizationUrl);
        // die;
    }
    public function authorizationPage_get_12feb()
    {
        $provider = new \League\OAuth2\Client\Provider\GenericProvider([
            'clientId'                => 'eTtPUPrr8LX1gRzdOd0Lt7KoMFHIDeHs',    // The client ID assigned to you by the provider
            'clientSecret'            => 'nAdov74-3LfZeoUGDIJvNJcIok417DE6kPPtOIQGFiurB7RlSFCFT9G6ilRodfbZ',    // The client password assigned to you by the provider
            'redirectUri'             => 'https://devn.dfos.co/dfos-admin/mitesh/oauth/callback',
            'urlAuthorize'            => 'https://devn.dfos.co/dfos-admin/mitesh/oauth/authorize',
            'urlAccessToken'          => 'https://devn.dfos.co/dfos-admin/mitesh/oauth/token',
            'urlResourceOwnerDetails' => 'https://devn.dfos.co/dfos-admin/mitesh/oauth/userinfo'
        ]);
        
        // If we don't have an authorization code then get one
        if (!isset($_GET['code'])) {
        
            // Fetch the authorization URL from the provider; this returns the
            // urlAuthorize option and generates and applies any necessary parameters
            // (e.g. state).
           
            $authorizationUrl = $provider->getAuthorizationUrl();
            // Get the state generated for you and store it to the session.
            $_SESSION['oauth2state'] = $provider->getState();
        
            // Optional, only required when PKCE is enabled.
            // Get the PKCE code generated for you and store it to the session.
            $_SESSION['oauth2pkceCode'] = $provider->getPkceCode();

            // echo "<pre>";
            // print_r($_SESSION);
            // die;
            // Redirect the user to the authorization URL.
            header('Location: ' . $authorizationUrl);
            exit;
        
        // Check given state against previously stored one to mitigate CSRF attack
        } elseif (empty($_GET['state']) || empty($_SESSION['oauth2state']) || $_GET['state'] !== $_SESSION['oauth2state']) {
            if (isset($_SESSION['oauth2state'])) {
                unset($_SESSION['oauth2state']);
            }
        
            exit('Invalid state');
        
        } else {
           error_reporting(E_ALL);
            ini_set('display_errors', '1');
            try {
                // Optional, only required when PKCE is enabled.
                // Restore the PKCE code stored in the session.
                $provider->setPkceCode($_SESSION['oauth2pkceCode']);
        // echo "here";die;
        // echo "code = ".$_GET['code'];die;
                // Try to get an access token using the authorization code grant.
                $accessToken = $provider->getAccessToken('authorization_code', [
                    'code' => $_GET['code']
                ]);
        echo "here2";die;

        
                // We have an access token, which we may use in authenticated
                // requests against the service provider's API.
                echo 'Access Token: ' . $accessToken->getToken() . "<br>";
                echo 'Refresh Token: ' . $accessToken->getRefreshToken() . "<br>";
                echo 'Expired in: ' . $accessToken->getExpires() . "<br>";
                echo 'Already expired? ' . ($accessToken->hasExpired() ? 'expired' : 'not expired') . "<br>";
        die;
                // Using the access token, we may look up details about the
                // resource owner.
                $resourceOwner = $provider->getResourceOwner($accessToken);
        
                var_export($resourceOwner->toArray());
        
                // The provider provides a way to get an authenticated API request for
                // the service, using the access token; it returns an object conforming
                // to Psr\Http\Message\RequestInterface.
                $request = $provider->getAuthenticatedRequest(
                    'GET',
                    'https://service.example.com/resource',
                    $accessToken
                );
        
            } catch (\League\OAuth2\Client\Provider\Exception\IdentityProviderException $e) {
        
                // Failed to get the access token or user details.
                exit($e->getMessage());
        
            }
        
        }
    }
    public function authorizationPage_get_kiran() 
    {
        // Validate the authorization request
        $client_id = $this->input->get('client_id');
        $redirect_uri = $this->input->get('redirect_uri');
        $response_type = $this->input->get('response_type');
        $state = $this->input->get('state');

        // Perform additional validation as needed

        // Show login/consent form to the user
        // For simplicity, assuming the user is already logged in
        $user_id = 267;  // Replace with the actual user ID

        // Handle user approval/denial
        $approval = $this->input->post('approval'); // Assuming a form with an 'approval' checkbox
        $approval = 1;

        if (!$approval) {
            // User denied access
            redirect($redirect_uri . '?error=access_denied&state=' . urlencode($state));
            return;
        }

        // Generate authorization code
        $authorization_code = bin2hex(random_bytes(16));

        // Save the authorization code in the session (or database)
        $this->session->set_userdata('authorization_code', $authorization_code);

        // Redirect back to the client with the authorization code
        $redirect_url = $redirect_uri . '?code=' . urlencode($authorization_code) . '&state=' . urlencode($state);
        redirect($redirect_url);
    }

    public function accessToken_get()
    {
        echo "here";die;
        try {
            
            die();
            
            $client_id_receive = $this->input->get('client_id');
            $client_secret_receive = $this->input->get('client_secret');
            $redirect_uri = $this->input->get('redirect_uri');

            if(!$client_id_receive || !$client_secret_receive || !$redirect_uri):
                $response = [
                    'status' => 'invalid',
                    'message' => 'Please fill all fields.'
                ];
                $this->response($response, 403);
            endif;

            //Validate Credentials including URL
            if($client_id_receive != $this->clientId && $client_secret_receive != $this->clientSecret && !is_array($redirect_uri,$this->granted_url)):
                $response = [
                    'status' => 'invalid',
                    'message' => 'access denied.'
                ];
                $this->response($response, 403);
            endif;

            $token = $this->session->userdata('oauth_state');

            $response = [
                'status' => 'success',
                'message' => 'Access token returned.',
                'data' => array("token"=>$token)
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

    public function authorizationPage1_get()
    {
        try {
            
            $client_id_receive = $this->input->get('client_id');
            $redirect_uri = $this->input->get('redirect_uri');
            $state = $this->input->get('state');

            if(!$client_id_receive || !$state || !$redirect_uri):
                $response = [
                    'status' => 'invalid',
                    'message' => 'Please fill all fields.'
                ];
                $this->response($response, 403);
            endif;

            if($client_id_receive != $this->clientId):
                $response = [
                    'status' => 'invalid',
                    'message' => 'access denied auth page.'
                ];
                $this->response($response, 403);
            endif;

            //Validate Credentials including URL
            if($client_id_receive != $this->clientId):
                $response = [
                    'status' => 'invalid',
                    'message' => 'access denied.'
                ];
                $this->response($response, 403);
            endif;

            $state = bin2hex(random_bytes(50));
            $this->session->set_userdata('oauth_state', $state);

            $check_login = $this->session->userdata("is_user_logged_in")['USER_ID'] ?? false;
            if($check_login):
                $response = [
                    'status' => 'success',
                    'message' => 'Already user logged in.',
                    'data'=>array("token"=>$state)
                ];
                $this->response($response, 200);
            endif;

            $data = array(
                'redirect_uri'=>$redirect_uri,
                'code'=>$state
            );

            $this->load->view('user/oauth/oauth-login',$data);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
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

    function createAuthUrl($redirect_uri) 
    {
        $redirectUri = $redirect_uri;
        $authEndpoint = $this->auth_url;
        $state = bin2hex(random_bytes(16));
        $authUrl = $authEndpoint . '?' . http_build_query([
            'client_id'     => $this->clientId,
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'state'         => $state,
        ]);
        session_start();
        $_SESSION['oauth_state'] = $state;// Store the state in the session for later verification
        return $authUrl;
    }
}
?>