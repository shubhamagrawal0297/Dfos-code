<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class UserCreateControllerApi extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
    }
    
    public function insertUser_post()
    {
        try 
        {
            $user_id = $this->input->get("user_id");
            $firstname = $this->input->get("firstname");
            $lastname = $this->input->get("lastname");
            $email = $this->input->get("email");
            $employee_id = $this->input->get("employee_id");
            $company_id = $this->input->get("company_id");
            $user_modules = $this->input->get("user_modules");
            $user_forms = $this->input->get("user_forms");
          

            $param_req = ['user_id','firstname','lastname','email','employee_id','company_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            // $auditData = $this->getAuditData($fvf_main_audit_id); 
            // if (!$auditData) :
            //     $response = [
            //         'status' => 'error',
            //         'message' => 'No record found'
            //     ];
            //     $this->response($response, 404);
            // endif;

            $insertData = array(
                "firstname" => $firstname,
                "lastname" => $lastname,
                "email" => $email,
                "employee_id" => $employee_id,
                "company_id" => $company_id,
                "user_modules" => $user_modules,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            
            $last_insert_id = $this->Sitefunction->insertData("users",$insertData);
            
            $response = [
                'status' => 'success',
                'message' => 'User created successfully',
                'Root' => ['user_id' => $last_insert_id]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
}
?>