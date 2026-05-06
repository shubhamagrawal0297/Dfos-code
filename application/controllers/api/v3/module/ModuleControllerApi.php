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
        //@kiran@16072025 - Subscription module expiry check functionality removed that's why sending success always
        $response = [
            'status' => 'success',
            'message' => 'Module is active',
            'Root'=> []
        ];
        $this->response($response, 200);
        //end
        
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

    // @nilesh@14072025-api for active machine list active users 
    public function getCompanyActiveData_get()
    {
        try {
            $company_id = $this->input->get("company_id");

            $param_req = ['company_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // $decodedToken = $this->authorizationcheck->checkAuthorization();
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;

            $response_data = array();

            $response_data['connected_user'] = $this->db->query("SELECT COUNT(user_id) AS total_users FROM users WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' AND user_role > 2 ")->row()->total_users ?? 0;

            $response_data['connected_location'] = $this->db->query("SELECT COUNT(location_id) AS location_count FROM locations WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00'")->row()->location_count ?? 0;

            $response_data['connected_process'] = $this->db->query("SELECT COUNT(fvf_main_form_id) AS process_count FROM form_via_form_main_forms WHERE company_id = ".$company_id." AND flowdata != '' AND fvf_main_form_name != '' AND is_secondary = 0  AND deleted_at = '0000-00-00 00:00:00' AND workflow_approve_status = 1 AND (linked_main_form IS NULL OR linked_main_form = 0) AND fvf_main_form_status = 0")->row()->process_count ?? 0;

            $response_data['connected_material'] = $this->db->query("SELECT COUNT(md.material_id) AS materials_count FROM materials_description AS md  LEFT JOIN material_types AS mt ON md.materialtype_id = mt.materialtype_id LEFT JOIN material_subSku AS ms ON md.materialsubsku_id = ms.materialsubsku_id WHERE md.company_id = ".$company_id." AND md.deleted_at = '0000-00-00 00:00:00' AND (mt.deleted_at = '0000-00-00 00:00:00' OR mt.deleted_at IS NULL) AND (ms.deleted_at = '0000-00-00 00:00:00' OR ms.deleted_at IS NULL OR ms.materialsubsku_id IS NULL)")->row()->materials_count ?? 0;

            // @nilesh@06052026 - live app count query added
            $response_data['live_app_count'] = $this->db->query("SELECT COUNT(*) AS live_app_count FROM users WHERE company_id = ".$company_id." AND deleted_at = '0000-00-00 00:00:00' AND user_status = 0 AND ((device_android IS NOT NULL AND device_android <> '') OR (device_iphone IS NOT NULL AND device_iphone <> '') )")->row()->live_app_count ?? 0;
            // @end@nilesh@06052026

            $status = 'success';
            $message = '';
            $response = [
                'status' => $status,
                'message' => $message,
                'Root'=> $response_data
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