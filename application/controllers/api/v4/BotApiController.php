<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class BotApiController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->library('authorizationcheck'); //@kiran@15102024 - NEW api for signup user

    }

    public function saveBotUrl_post()
    {
        try {

            $input = $this->input->post();
            $requiredFields = [
                'id',
                'url'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //Validate Header Auth Token
            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;

            $response = [
                'status' => 'error',
                'message' => 'Something went wrong! Please try again'
            ];

            $id = (int) $input['id'];
            $url = (string) $input['url'];

            $botAPIData = $this->db->query('SELECT * FROM modules_url m WHERE m.modules_url_id = ?', array($id));
            $botAPIData = $botAPIData->num_rows() > 0 ? $botAPIData->result() : false;
            
            if($botAPIData)
            {
                $isUrlExist = $this->db->query('SELECT * FROM modules_url m WHERE m.url = ? AND m.modules_url_id != ?', array($url, $id));
                $isUrlExist = $isUrlExist->num_rows() > 0 ? $isUrlExist->result() : false;
                if(!$isUrlExist)
                {
                    $this->db->query('UPDATE modules_url SET url = ? WHERE modules_url_id = ?', array($url, $id));
                    $this->db->query('UPDATE bot_configurations SET bot_url = ? WHERE modules_url_id = ?', array($url, $id));
                    $response = [
                        'status' => 'success',
                        'message' => 'Url updated successfully.',
                        'redirection_url' => site_url('admin/bot-api/add')
                    ];
                }
                else
                {
                    $response = [
                        'status' => 'error',
                        'message' => 'Given URL is exist in our system, Please check the URL and try again.'
                    ];
                }
            }
            else
            {
                $response = [
                    'status' => 'error',
                    'message' => 'Record not found'
                ];
            }
            $this->response($response, 200);
        } catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage() //$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
}
