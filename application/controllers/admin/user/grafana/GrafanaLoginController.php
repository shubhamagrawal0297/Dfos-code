<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//@kiran@23102024#grafanalogin
class GrafanaLoginController extends CI_Controller {
    
    protected $user_id;
    
    public function __construct()
    {
        parent::__construct();
        $this->user_id = $this->session->userdata("is_user_logged_in") ['USER_ID'];
    }
    
    //The first function is called upon clicking the sign with DFOS.
    public function authorize()
    {
        try{
            
            $clientId = trim($this->input->get('client_id'));
            $redirectUrl = trim($this->input->get('redirect_uri'));
            $state = trim($this->input->get('state'));

            $code = bin2hex(random_bytes(16));//Generate random code

            //Validate client ID
            $clientData = $this->Sitefunction->fetchDataSingleRow('grafana_clients',['client_id'=>$clientId]);
            if(!$clientData){
                http_response_code(401);
                echo json_encode(['error' => 'invalid_request','message'=>'The Client ID does not match our records.']);
                exit();
            }

            //Store token in database
            $insertCode = array("code"=>$code,"client_id"=>$clientId,"user_id"=>$this->user_id,'created_at'=>CURRENT_DATETIME);
            $id = $this->Sitefunction->insertData('grafana_codes',$insertCode);

            //Redirect user to redirect_uri
            redirect($redirectUrl . '?code=' . $code . '&state=' . $state, 'refresh');

        }catch(Exception $e){
            http_response_code(401);
            echo json_encode(['error' => 'invalid_request']);
        }
    }
    public function grafanaToken()
    {
        try{
            
            $privateKey = APPPATH . 'config/keys/grafana_private_key.pem';
            $code = trim($this->input->post('code'));
            $headers = getallheaders();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            list($client_id, $client_secret) = explode(':', base64_decode(explode(' ', $headers['Authorization'])[1]));

            //$getClientID = $this->Sitefunction->fetchDataSingleRow("grafana_codes", ['code' => $code], 'client_id');

            $parameters = ["client_id" => $client_id, "code" => $code];
            $codesData = $this->Sitefunction->fetchDataSingleRow("grafana_codes", $parameters);

            if(!$codesData){
                http_response_code(401);
                echo json_encode(['error' => 'invalid_request']);
                exit();
            }

            $user_data = $this->Sitefunction->fetchDataSingleRow("users", ["user_id"=>$codesData->user_id],'firstname,lastname,email,user_id');

            // Payload for id_token
            $idTokenPayload = [
                'iss' => base_url('admin/grafana/login'),
                'aud' => $client_id,
                'iat' => time(),
                'exp' => time() + 3600,
                'sub' => $codesData->user_id,
                'name' => $user_data->firstname . ' ' . $user_data->lastname,
                'email' => $user_data->email,
            ];

            // Payload for access_token
            $accessTokenPayload = [
                'iss' => base_url('admin/grafana/login'),
                'aud' => $client_id,
                'iat' => time(),
                'exp' => time() + 3600,
                'scope' => 'read write',
                'sub' => $codesData->user_id
            ];

            // Generate JWT tokens
            $idToken = JWT::encode($idTokenPayload, $privateKey);
            $accessToken = JWT::encode($accessTokenPayload, $privateKey);

            // Save the token in the database
            $this->Sitefunction->insertData("grafana_tokens", [
                "access_token" => $accessToken,
                "expires" => time() + 3600,
                "user_id" => $codesData->user_id,
                "client_id" => $client_id,
                "created_at"=>CURRENT_DATETIME
            ]);

            echo json_encode([
                'id_token' => $idToken,
                'access_token' => $accessToken,
                'token_type' => 'Bearer',
                'expires_in' => 3600
            ]);
            
        }catch(Exception $e){
            http_response_code(401);
            echo json_encode(['error' => 'invalid_request']);
        }
    }
    public function userInfo()
    {
        try{
            $publicKey = APPPATH . 'config/keys/grafana_public_key.pem';
            $authHeader = getallheaders()['Authorization'] ?? null;

            if (!$authHeader) {
                http_response_code(401);
                echo json_encode(['error' => 'invalid_request']);
                exit();
            }

            list($type, $token) = explode(' ', $authHeader, 2);
            if(!$type !== 'Bearer'){
                http_response_code(401);
                echo json_encode(['error' => 'invalid_request']);
                exit();
            }
            
            $decoded = JWT::decode($token, new Key($publicKey, 'RS256'));
            $loginUserId = $decoded->sub;

            $user_data = $this->Sitefunction->fetchDataSingleRow("users", ["user_id" => $loginUserId],'firstname,lastname,email,user_id');
            if(!$user_data){
                http_response_code(401);
                echo json_encode(['error' => 'invalid_request']);
                exit();
            }
            
            echo json_encode([
                'sub' => $user_data->user_id,
                'name' => $user_data->firstname . ' ' . $user_data->lastname
            ]);

        }catch(Exception $e){
            http_response_code(401);
            echo json_encode(['error' => 'invalid_request']);
        }
    }
}
?>