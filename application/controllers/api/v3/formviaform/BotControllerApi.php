<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class BotControllerApi extends REST_Controller {
    
    /*
        Created By : Kiran-designx
        Comment : #botforbutton
        Date : 05-July-2024
        Reason : Creating new api for dynamic-bot-api-call
    */
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/BotModel');
    }
    
    public function botBtnApi_get(){
        try{
            
            $id = $this->input->get("id"); // Modules url table pkey
            $param_req = ['id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $apiCallStatus = $this->BotModel->dynamicButtonBotApi(array("id"));
            
            if(!$apiCallStatus){
                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong'
                ];
                $this->response($response, 400);
            }

            $response = [
                'status' => 'success',
                'message' => 'Api called successfully',
                'Root' => []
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
}
?>