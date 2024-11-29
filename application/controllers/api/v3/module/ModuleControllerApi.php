<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class ModuleControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model("ModuleModel");
    }
    /*To check module is expired or not #vipin@19Feb2024*/
    public function moduleExpiry_get()
    {
        try {

            $module_id = $this->input->get("module_id");

            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            $status = 'success';
            $message = '';
            $expiry_date = $this->Sitefunction->fetchData("modules",array("module_id"=>$module_id),"expiry_date")[0] ?? "";
            if(!empty($expiry_date->expiry_date)){
                $is_expire = $this->Sitefunction->CheckExpireDate($expiry_date->expiry_date);
                if($is_expire){
                    $status = 'error';
                    $message = 'Subscription of this module is expired';
                }
            }
            $response = [
                'status' => $status,
                'message' => $message,
                'Root'=> []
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

    // @Maulik@02042024-api for module expiry return data in obj
    public function moduleExpiryNew_get()
    {
        try {
            $module_id = $this->input->get("module_id");

            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
            $status = 'success';
            $message = '';
            $expiry_date = $this->Sitefunction->fetchData("modules",array("module_id"=>$module_id),"expiry_date")[0] ?? "";
            if(!empty($expiry_date->expiry_date)){
                $expireData = $this->ModuleModel->checkModuleExpiry($expiry_date->expiry_date);
                $response = [
                    'status' => $status,
                    'message' => $message,
                    'Root'=> $expireData
                ];
            }
            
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