<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require FCPATH.'vendor/autoload.php';
use Jumbojett\OpenIDConnectClient;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Jose\Component\Core\JWK;
use Jose\Component\Core\JWKSet;
use Jose\Component\KeyManagement\KeyConverter\RSAKey;
//@bhavesh@23102024#grafanalogin
class GafanaController extends CI_Controller {

    public function __construct()
    {
        // error_reporting(E_ALL);
        // ini_set('display_errors', '1');

        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->model('CommonConnectionModel');
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
        $this->user_name = $this->session->userdata("is_user_logged_in") ['USER_NAME'];
        $this->user_email = $this->session->userdata("is_user_logged_in") ['USER_EMAIL'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data') ['company_id'];
    }

    public function gafanaLogin()
    {
        // Initialize OpenID Connect client
        /*$oidc = new OpenIDConnectClient(
            base_url('admin/gafana/login'), // Replace with your OpenID provider's URL
            '123esdrt34d',                   // Replace with your client ID
            'sdfrtfgtyhuj3452edrftgyh'                // Replace with your client secret
        );

        // Manually set the endpoints
        $oidc->providerConfigParam([
            'authorization_endpoint' => base_url('admin/gafana/authorize'),
            'token_endpoint' => base_url('admin/gafana/token'),
            'userinfo_endpoint' => base_url('admin/gafana/userinfo'),
            'jwks_uri' => base_url('admin/gafana/jwks')
        ]);

        // Authenticate and get the user information
        $oidc->authenticate();

        $code = trim($this->input->get('code'));
        if (!empty($code)) {
            echo "Already Logged-in!"; exit;
        }
        */

        //$this->load->view('gafana/gafanaLogin');
        $redirectUrl = base_url('admin/gafana/callback');
        $state = bin2hex(random_bytes(16));

        redirect('admin/gafana/authorize?client_id=123esdrt34d&redirect_uri='.$redirectUrl.'&response_type=code&state=' . $state . '&user_id=' .$this->user_id, 'refresh');
    }   
    
    public function authorize()
    {
        $clientId = trim($this->input->get('client_id'));
        $redirectUrl = trim($this->input->get('redirect_uri'));
        $state = trim($this->input->get('state'));
        $userId = $this->user_id;
        $code = bin2hex(random_bytes(16)); // Generate a random authorization code

        $insertData = array();
        $insertData['code'] = $code;
        $insertData['client_id'] = $clientId;
        $insertData['user_id'] = $userId;

        $id = $this->Sitefunction->insertData("grafana_codes", $insertData);

        redirect($redirectUrl . '?code=' . $code . '&state=' . $state, 'refresh');
    }

    public function gafanaToken()
    {
        $privateKey = file_get_contents(base_url('assets/gafana/private_key.pem'));

        $code = trim($this->input->post('code'));
        $headers = getallheaders();
        list($client_id, $client_secret) = explode(':', base64_decode(explode(' ', $headers['Authorization'])[1]));

        $parameters = array("client_id" => $client_id, "code" => $code);
        $codesData = $this->Sitefunction->fetchData("grafana_codes", $parameters);
        if (count($codesData) > 0) {
            foreach ($codesData as $key => $value) {
                $user_id = $value->user_id;

                $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $user_id);

                // Payload for id_token
                $idTokenPayload = [
                    'iss' => base_url('admin/gafana/login'),
                    'aud' => $client_id,
                    'iat' => time(),
                    'exp' => time() + 3600,
                    'sub' => $user_id,
                    'name' => $user_data->firstname.' '.$user_data->lastname,
                    'email' => $user_data->email,         //'bhavesh.patel@designx.in'
                ];
                
                // Payload for access_token
                $accessTokenPayload = [
                    'iss' => base_url('admin/gafana/login'),
                    'aud' => $client_id,
                    'iat' => time(),
                    'exp' => time() + 3600,
                    'scope' => 'read write',
                    'sub' => $user_id
                ];

                // Generate JWT id token
                //['sub' => $user_id, 'name' => 'bhavesh', 'email' =>'bhavesh@designx.in', 'iat' => time(), 'exp' => time() + 3600]
                $idToken = JWT::encode($idTokenPayload, $privateKey, 'RS256');

                // Generate JWT access token
                //['user_id' => $user_id, 'exp' => time() + 3600]
                $accessToken = JWT::encode($accessTokenPayload, $privateKey, 'RS256');

                // Save the token in the database
                $tokenid = $this->Sitefunction->insertData("grafana_tokens", array("access_token"=>$accessToken, "expires"=>time() + 3600, "user_id"=>$user_id, "client_id"=>$client_id));

                echo json_encode(['id_token' => $idToken, 'access_token' => $accessToken, 'token_type' => 'Bearer', 'expires_in' => 3600]);
                exit();
            }
        }
    }

    public function callback()
    {
        // Initialize OpenID Connect client
        $oidc = new OpenIDConnectClient(
            base_url('admin/gafana/login'), // Replace with your OpenID provider's URL
            '123esdrt34d',                   // Replace with your client ID
            'sdfrtfgtyhuj3452edrftgyh'                // Replace with your client secret
        );

        // Manually set the endpoints
        $oidc->providerConfigParam([
            'authorization_endpoint' => base_url('admin/gafana/authorize'),
            'token_endpoint' => base_url('admin/gafana/token'),
            'userinfo_endpoint' => base_url('admin/gafana/userinfo'),
            'jwks_uri' => base_url('admin/gafana/jwks')
        ]);

        // Set the redirect URI
        $oidc->setRedirectURL(base_url('admin/gafana/callback')); // Replace with your redirect URI

        // Authenticate and get the user information
        $oidc->authenticate();
        $name = $oidc->requestUserInfo('name');
        //$email = $oidc->requestUserInfo('email');
        // Fetch the tokens
        //$idToken = $oidc->getIdToken();
        //$accessToken = $oidc->getAccessToken();

        //echo 'ID Token: ' . $idToken . "\n <br/>";
        //echo 'Access Token: ' . $accessToken . "\n <br/>";

        // Use $name and $email to log the user in or create a new account
        //echo "Hello, " . htmlspecialchars($name) . "! Your email is " . htmlspecialchars($email) . ".";

        echo "Hello, " . htmlspecialchars($name) . "!";
    }

    public function userInfo()
    {
        $publicKey = file_get_contents(base_url('assets/gafana/public_key.pem'));
        $authHeader = getallheaders()['Authorization'];

        if ($authHeader) {
            list($type, $token) = explode(' ', $authHeader, 2);
        
            if ($type === 'Bearer') {
                try {
                    $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));  // JWT::decode($token, $publicKey, ['RS256']);
                    //echo json_encode(['authCode' => $decoded]);exit();
                    $user_id = $decoded->sub;   //echo json_encode(['authCode' => $user_id]);exit();

                    $user_data = $this->Sitefunction->getIdWiseData("users", "user_id", $user_id);
                    if ($user_data) {
                        echo json_encode(['sub' => $user_data->user_id, 'name' => $user_data->firstname.' '.$user_data->lastname]);
                        exit();
                    }
        
                } catch (Exception $e) {
                    http_response_code(401);
                    echo json_encode(['error' => 'invalid_token '. $e]);
                    exit();
                }
            }
        }
        
        http_response_code(401);
        echo json_encode(['error' => 'invalid_request']);
    }

    public function jwks()
    {
        // Path to your public key
        $publicKeyPath = base_url('assets/gafana/public_key.pem');

        // Create JWK
        $jwk = $this->createJWKFromPublicKey($publicKeyPath);

        // Create JWKSet
        $jwkSet = new JWKSet([$jwk]);

        // Output JWKS as JSON
        //header('Content-Type: application/json');
        echo json_encode($jwkSet->jsonSerialize());
    }

    public function createJWKFromPublicKey($publicKeyPath) {
        $publicKey = file_get_contents($publicKeyPath);
        $jwkArray = RSAKey::createFromPEM($publicKey)->toArray();
    
        // Add necessary key parameters
        $jwkArray['use'] = 'sig'; // Indicate this key is for signature
        $jwkArray['kid'] = '1234abc'; // Key ID (unique identifier for this key)
    
        return new JWK($jwkArray);
    }

    public function gafanaLoggedOut() 
    {
        // Initialize OpenID Connect client
        $oidc = new OpenIDConnectClient(
            base_url('admin/gafana/login'), // Replace with your OpenID provider's URL
            '123esdrt34d',                   // Replace with your client ID
            'sdfrtfgtyhuj3452edrftgyh'                // Replace with your client secret
        );

        // Manually set the endpoints
        $oidc->providerConfigParam([
            'authorization_endpoint' => base_url('admin/gafana/authorize'),
            'token_endpoint' => base_url('admin/gafana/token'),
            'userinfo_endpoint' => base_url('admin/gafana/userinfo'),
            'jwks_uri' => base_url('admin/gafana/jwks'),
            'end_session_endpoint' => base_url('admin/gafana/logoutRequest'),
        ]);

        // Authenticate and get the user information
        $oidc->authenticate();
        //$name = $oidc->requestUserInfo('name');
        //$email = $oidc->requestUserInfo('email');
        
        // Fetch the tokens
        $idToken = $oidc->getIdToken();
        $accessToken = $oidc->getAccessToken();

        echo 'ID Token: ' . $idToken . "\n <br/>";
        echo 'Access Token: ' . $accessToken . "\n <br/>";

        // Set the redirect URI after logout
        //$oidc->setRedirectURL(base_url('admin/gafana/logout'));

        // Get the end session endpoint from the OIDC provider's metadata
        //echo $oidc->revokeToken($idToken, '','123esdrt34d','sdfrtfgtyhuj3452edrftgyh');
        //$oidc->signOut($idToken, base_url('admin/gafana/logout'));

        // Construct the logout URL
        $endSessionEndpoint = site_url().'admin/gafana/logoutRequest';
        $logoutUrl = $endSessionEndpoint . '?id_token_hint=' . urlencode($idToken) . '&post_logout_redirect_uri=https://xplotnew.dfos.co/logout';

        redirect('https://xplotnew.dfos.co/logout');

        echo $logoutUrl;die();

        // Redirect the user to the logout URL
        redirect($logoutUrl, 'refresh');
    }

    public function gafanaLogout() 
    {
        echo 'Logged out successfully!';
        exit;
    }

    public function gafanaLogoutRequest() 
    {
        echo $idToken = trim($this->input->get('id_token_hint')); echo '<br/>';
        echo $redirectUrl = trim($this->input->get('post_logout_redirect_uri'));
        $oidc = new OpenIDConnectClient(
            base_url('admin/gafana/login'), // Replace with your OpenID provider's URL
            '123esdrt34d',                   // Replace with your client ID
            'sdfrtfgtyhuj3452edrftgyh'                // Replace with your client secret
        );
        $oidc->providerConfigParam([
            'authorization_endpoint' => base_url('admin/gafana/authorize'),
            'token_endpoint' => base_url('admin/gafana/token'),
            'userinfo_endpoint' => base_url('admin/gafana/userinfo'),
            'jwks_uri' => base_url('admin/gafana/jwks'),
            'end_session_endpoint' => base_url('admin/gafana/logoutRequest'),
        ]);
        echo $oidc->revokeToken($idToken, '','123esdrt34d','sdfrtfgtyhuj3452edrftgyh');
    }

    public function backchannelLogout()
    {
        // Capture the logout token from the POST request
        echo $logoutToken = $this->input->post('logout_token'); die;

        /*if ($logoutToken) {
            // Attempt to verify the logout token
            if ($this->verifyLogoutToken($logoutToken)) {
                // Perform the logout action (e.g., destroy session)
                $this->logoutUser();
                echo "Logout token is valid. User logged out.";
            } else {
                echo "Invalid logout token.";
            }
        } else {
            echo "No logout token received.";
        }*/
    }
}