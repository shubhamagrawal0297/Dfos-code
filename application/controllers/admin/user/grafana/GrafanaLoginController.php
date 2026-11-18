<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
//@kiran@23102024#grafanalogin
class GrafanaLoginController extends CI_Controller {

    protected $user_id;
    private $codeTtlSeconds = 600;

    public function __construct()
    {
        parent::__construct();
        $session = $this->session->userdata("is_user_logged_in");
        $this->user_id = is_array($session) ? ($session['USER_ID'] ?? null) : null;
    }

    // Browser step. Grafana calls this when its dashboard URL is opened.
    public function authorize()
    {
        $clientId = trim((string) $this->input->get('client_id'));
        $redirectUrl = trim((string) $this->input->get('redirect_uri'));
        $state = trim((string) $this->input->get('state'));

        $clientData = $this->clientById($clientId);
        if (!$clientData || !$this->redirectIsAllowed($redirectUrl, $clientData->redirect_uri)) {
            $this->oauthError();
            return;
        }

        if (empty($this->user_id)) {
            $this->rememberAuthorizeReturn($clientId, $redirectUrl, $state);
            redirect('login', 'refresh');
            return;
        }

        try {
            $code = bin2hex(random_bytes(16));
        } catch (Exception $e) {
            $this->oauthError();
            return;
        }

        $this->Sitefunction->insertData('grafana_codes', array(
            "code" => $code,
            "client_id" => $clientId,
            "user_id" => $this->user_id,
            "created_at" => CURRENT_DATETIME
        ));

        redirect($this->appendAuthCode($redirectUrl, $code, $state), 'refresh');
    }

    public function grafanaToken()
    {
        try {
            $basic = $this->readBasicClient();
            $code = trim((string) $this->input->post('code'));
            if ($basic === null || $code === '') {
                $this->oauthError();
                return;
            }

            $clientData = $this->clientById($basic['client_id']);
            if (!$clientData || !hash_equals((string) $clientData->client_secret, $basic['client_secret'])) {
                $this->oauthError();
                return;
            }

            $codesData = $this->Sitefunction->fetchDataSingleRow("grafana_codes", array(
                "client_id" => $basic['client_id'],
                "code" => $code
            ));
            if (!$codesData || !$this->codeIsFresh($codesData)) {
                $this->oauthError();
                return;
            }

            $user_data = $this->Sitefunction->fetchDataSingleRow("users", array("user_id" => $codesData->user_id), 'firstname,lastname,email,user_id');
            if (!$user_data) {
                $this->Sitefunction->deleteData('grafana_codes', 'id', $codesData->id);
                $this->oauthError();
                return;
            }

            $this->issueTokens($basic['client_id'], $codesData, $user_data);
            $this->Sitefunction->deleteData('grafana_codes', 'id', $codesData->id);
        } catch (Exception $e) {
            $this->oauthError();
        }
    }

    public function userInfo()
    {
        $token = $this->bearerToken();
        if ($token === '') {
            $this->oauthError();
            return;
        }

        $tokenRow = $this->Sitefunction->fetchDataSingleRow("grafana_tokens", array("access_token" => $token));
        if (!$tokenRow || (int) $tokenRow->expires < time()) {
            $this->oauthError();
            return;
        }

        $user_data = $this->Sitefunction->fetchDataSingleRow("users", array("user_id" => $tokenRow->user_id), 'firstname,lastname,email,user_id');
        if (!$user_data) {
            $this->oauthError();
            return;
        }

        $this->outputJson(array(
            'sub' => $user_data->user_id,
            'name' => $user_data->firstname . ' ' . $user_data->lastname,
            'email' => $user_data->email,
            'login' => $user_data->email
        ));
    }

    private function issueTokens($clientId, $codesData, $user_data)
    {
        $privateKey = APPPATH . 'config/keys/grafana_private_key.pem';
        $expires = time() + 3600;
        $idTokenPayload = array(
            'iss' => base_url('admin/grafana/login'),
            'aud' => $clientId,
            'iat' => time(),
            'exp' => $expires,
            'sub' => $codesData->user_id,
            'name' => $user_data->firstname . ' ' . $user_data->lastname,
            'email' => $user_data->email,
        );
        $accessTokenPayload = array(
            'iss' => base_url('admin/grafana/login'),
            'aud' => $clientId,
            'iat' => time(),
            'exp' => $expires,
            'scope' => 'read write',
            'sub' => $codesData->user_id
        );

        $idToken = JWT::encode($idTokenPayload, $privateKey);
        $accessToken = JWT::encode($accessTokenPayload, $privateKey);

        $this->Sitefunction->insertData("grafana_tokens", array(
            "access_token" => $accessToken,
            "expires" => $expires,
            "user_id" => $codesData->user_id,
            "client_id" => $clientId,
            "created_at" => CURRENT_DATETIME
        ));

        $this->outputJson(array(
            'id_token' => $idToken,
            'access_token' => $accessToken,
            'token_type' => 'Bearer',
            'expires_in' => 3600
        ));
    }

    private function clientById($clientId)
    {
        if ($clientId === '') {
            return false;
        }
        return $this->Sitefunction->fetchDataSingleRow('grafana_clients', array('client_id' => $clientId));
    }

    private function redirectIsAllowed($redirectUrl, $storedUrl)
    {
        $redirect = parse_url($redirectUrl);
        if (!is_array($redirect)) {
            return false;
        }
        $scheme = isset($redirect['scheme']) ? strtolower($redirect['scheme']) : '';
        if ($scheme !== 'http' && $scheme !== 'https') {
            return false;
        }
        if ($this->isGrafanaCallback($redirect)) {
            return true;
        }
        $stored = parse_url((string) $storedUrl);
        if (!is_array($stored) || !$this->sameHttpHost($redirect, $stored)) {
            return false;
        }
        $storedPath = isset($stored['path']) ? rtrim($stored['path'], '/') : '';
        $redirectPath = isset($redirect['path']) ? $redirect['path'] : '';
        if ($storedPath === '') {
            return true;
        }
        return strpos($redirectPath, $storedPath) === 0;
    }

    private function isGrafanaCallback($redirect)
    {
        $scheme = isset($redirect['scheme']) ? strtolower($redirect['scheme']) : '';
        $path = isset($redirect['path']) ? $redirect['path'] : '';
        if ($scheme !== 'https' || substr($path, -20) !== '/login/generic_oauth') {
            return false;
        }
        if ($path === '/login/generic_oauth') {
            return true;
        }
        return strpos($path, '/xplot/') === 0 || strpos($path, '/grafana/') === 0;
    }

    private function sameHttpHost($redirect, $stored)
    {
        $scheme = isset($redirect['scheme']) ? strtolower($redirect['scheme']) : '';
        if ($scheme !== 'http' && $scheme !== 'https') {
            return false;
        }
        if (empty($redirect['host']) || empty($stored['host'])) {
            return false;
        }
        if (strcasecmp($redirect['host'], $stored['host']) !== 0) {
            return false;
        }
        $storedPort = isset($stored['port']) ? (int) $stored['port'] : 0;
        $redirectPort = isset($redirect['port']) ? (int) $redirect['port'] : 0;
        return $storedPort === 0 || $storedPort === $redirectPort;
    }

    private function rememberAuthorizeReturn($clientId, $redirectUrl, $state)
    {
        $query = http_build_query(array(
            'client_id' => $clientId,
            'redirect_uri' => $redirectUrl,
            'state' => $state,
            'response_type' => 'code'
        ));
        $this->session->set_userdata('grafana_auth_return', 'admin/grafana/authorize?' . $query);
    }

    private function appendAuthCode($redirectUrl, $code, $state)
    {
        $separator = (strpos($redirectUrl, '?') === false) ? '?' : '&';
        return $redirectUrl . $separator . 'code=' . rawurlencode($code) . '&state=' . rawurlencode($state);
    }

    private function readBasicClient()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : array();
        if (!is_array($headers)) {
            return null;
        }
        $header = $headers['Authorization'] ?? ($headers['authorization'] ?? '');
        $parts = explode(' ', (string) $header, 2);
        if (count($parts) !== 2 || strcasecmp($parts[0], 'Basic') !== 0) {
            return null;
        }
        $decoded = base64_decode($parts[1], true);
        if ($decoded === false || strpos($decoded, ':') === false) {
            return null;
        }
        $split = explode(':', $decoded, 2);
        return array('client_id' => $split[0], 'client_secret' => $split[1]);
    }

    private function bearerToken()
    {
        $headers = function_exists('getallheaders') ? getallheaders() : array();
        if (!is_array($headers)) {
            return '';
        }
        $header = $headers['Authorization'] ?? ($headers['authorization'] ?? '');
        $parts = explode(' ', (string) $header, 2);
        if (count($parts) !== 2 || strcasecmp($parts[0], 'Bearer') !== 0) {
            return '';
        }
        return trim($parts[1]);
    }

    private function codeIsFresh($codesData)
    {
        if (empty($codesData->created_at)) {
            return false;
        }
        $created = strtotime($codesData->created_at);
        if ($created === false) {
            return false;
        }
        return (time() - $created) <= $this->codeTtlSeconds;
    }

    private function oauthError()
    {
        $this->outputJson(array('error' => 'invalid_request'), 401);
    }

    private function outputJson($payload, $status = 200)
    {
        $this->output
            ->set_status_header($status)
            ->set_content_type('application/json')
            ->set_output(json_encode($payload));
    }
}
