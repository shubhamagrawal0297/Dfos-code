<?php 

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
/*
Created By : Kiran-designx
Date : 24-01-2025
Des : Central DB for all users to get login without set config URL in app only.
hashtag : #centraldblogin
*/
//ini_set('display_errors',1);
class CentralDBApiController extends REST_Controller {
    
    protected $centraldb;
    protected $usertablename;
    public function __construct(){ 
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->centraldb = (object)[];
        $this->usertablename = "central_users";
    }

    private function setDBConnection(){
        try{
            $this->config->load('integrations', true);
            $db_config = array(
                'dsn'      => '',
                'hostname' => $this->config->item('central_db_host', 'integrations'),
                'username' => $this->config->item('central_db_user', 'integrations'),
                'password' => $this->config->item('central_db_password', 'integrations'),
                'database' => $this->config->item('central_db_name', 'integrations'),
                'dbdriver' => 'mysqli',
                'dbprefix' => '',
                'pconnect' => FALSE,
                'db_debug' => (ENVIRONMENT !== 'production'),
                'cache_on' => FALSE,
                'cachedir' => '',
                'char_set' => 'utf8',
                'dbcollat' => 'utf8_general_ci',
                'swap_pre' => '',
                'encrypt'  => FALSE,
                'compress' => FALSE,
                'stricton' => FALSE,
                'failover' => array(),
                'save_queries' => TRUE
            );
            // Load the database dynamically
            $dynamic_db = $this->load->database($db_config, TRUE);
            if ($dynamic_db->conn_id) {
                $this->centraldb = $dynamic_db;
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Failed to connect to the database.'
                ];
                $this->response($response, 403);
            }
        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }
    
    public function centralConfigData_post(){
        try{
            $input = $this->input->post();
            $requiredFields = [
                'email',
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            //Setup central db connection
            $this->setDBConnection();

            //Validate Email
            $emailData = $this->centraldb->from($this->usertablename)
                ->select('id,email,company_base_url')
                ->group_start()
                ->where("email",$input['email'])
                ->or_where("employee_id",$input['email'])
                ->group_end()
                ->where("(deleted_at IS NULL OR deleted_at = '0000-00-00 00:00:00')")
                ->limit(1)
                ->get()
                ->row();
            if(!$emailData){
                $response = ['status' => 'error', 'message' => 'Email does not exists.'];
                $this->response($response, 404);
            }
            
            $response = [
                'status' => 'success', 
                'message' => 'Email matched successfully.',
                'Root' => $emailData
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

    public function centralAddUser_post(){
        try{
            $input = $this->input->post();
            $requiredFields = [
                'email',
                'employee_id',
                'company_base_url',
                'reference_company_id'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            //Setup central db connection
            $this->setDBConnection();

            //Remove trailing slash
            $input['company_base_url'] = rtrim($input['company_base_url'],'/');
            
            //Validate Email
            $emailData = $this->centraldb->from($this->usertablename)
                ->select('id,email,company_base_url')
                ->group_start()
                ->where("email",$input['email'])
                ->or_where("employee_id",$input['employee_id'])
                ->group_end()
                ->where("TRIM(TRAILING '/' FROM company_base_url) =", $input['company_base_url'])
                ->where("(deleted_at IS NULL OR deleted_at = '0000-00-00 00:00:00')")
                ->limit(1)
                ->get()
                ->row();
            if($emailData){
                $response = [
                    'status' => 'error', 
                    'message' => 'User already exists.',
                ];
                $this->response($response, 404);
            }

            //Add new user
            $data = array(
                "email" => $input['email'],
                "employee_id" => $input['employee_id'],
                "company_base_url" => $input['company_base_url'].'/',
                "reference_company_id" => $input['reference_company_id'], // Reference Company ID
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME,
                "deleted_at" => "0000-00-00 00:00:00"
            );
            $this->centraldb->set($data);
            $this->centraldb->insert($this->usertablename, $data);
            $id = $this->centraldb->insert_id();
            if(!$id){
                $response = ['status' => 'error', 'message' => 'Email does not exists.'];
                $this->response($response, 404);
            }

            $response = [
                'status' => 'success', 
                'message' => 'User added successfully',
                'Root' => (object)array("id"=>$id)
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

    public function centralDeleteUser_post(){
        try{
            $input = $this->input->post();
            $requiredFields = [
                'email',
                'company_base_url'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            //Setup central db connection
            $this->setDBConnection();

            //Remove trailing slash
            $input['company_base_url'] = rtrim($input['company_base_url'],'/');

            //Check email exists
            $emailData = $this->centraldb->from($this->usertablename)
                ->select('id,email,company_base_url')
                ->where('email',$input['email'])
                ->where("TRIM(TRAILING '/' FROM company_base_url) =", $input['company_base_url'])
                ->where("(deleted_at IS NULL OR deleted_at = '0000-00-00 00:00:00')")
                ->limit(1)
                ->get()
                ->row();
            if(!$emailData){
                $response = ['status' => 'error', 'message' => 'Email does not exists.'];
                $this->response($response, 404);
            }
            
            //Update Email deleted_at
            $this->centraldb->where('email',$input['email']);
            $this->centraldb->where("TRIM(TRAILING '/' FROM company_base_url) =", $input['company_base_url']);
            $isupdated = $this->centraldb->update($this->usertablename,array('deleted_at'=>CURRENT_DATETIME));
            
            if(!$isupdated){
                $response = [
                    'status' => 'error', 
                    'message' => 'Something went wrong with delete operation.',
                ];
                $this->response($response, 500);   
            }

            $response = [
                'status' => 'success', 
                'message' => 'Email deleted successfully.',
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

    //@kiran@04022025 - When a user enables the central database functionality from the super admin panel for any company, this API will be called. It will fetch all users from the company and insert them into the central database.
    public function centralImportUser_post(){
        try{
            $input = $this->input->post();
            $requiredFields = [
                'reference_company_id',
                'company_base_url',
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //Setup central db connection
            $this->setDBConnection();

            //Remove trailing slash
            $input['company_base_url'] = rtrim($input['company_base_url'],'/');
            
            //Get All Users
            $companyUsers = $this->db->from('users')
                ->select('email,employee_id')
                ->where("(deleted_at = '0000-00-00 00:00:00')")
                ->where('company_id',$input['reference_company_id'])
                ->get()
                ->result();
            if(empty($companyUsers)){
                $response = [
                    'status' => 'error', 
                    'message' => 'User already exists.',
                ];
                $this->response($response, 404);
            }

            $this->centraldb->trans_start();

            $chunks = array_chunk($companyUsers, 10);
            foreach ($chunks as $chunk) {
                foreach ($chunk as $user) {
                    $alreadyUser = $this->centraldb->from($this->usertablename)
                        ->select('id')
                        ->where('email',$user->email)
                        ->where("TRIM(TRAILING '/' FROM company_base_url) =", $input['company_base_url'])
                        ->where("(deleted_at IS NULL OR deleted_at = '0000-00-00 00:00:00')")
                        ->limit(1)
                        ->get()
                        ->row();
                    if($alreadyUser){
                        continue;
                    }
                    $userInsertAr[] = array(
                        "email" => $user->email,
                        "employee_id" => $user->employee_id,
                        "company_base_url" => $input['company_base_url'].'/',
                        "reference_company_id" => $input['reference_company_id'], // Reference Company ID
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME,
                        "deleted_at" => "0000-00-00 00:00:00"
                    );
                }

                if(isset($userInsertAr) && is_array($userInsertAr) && !empty($userInsertAr)){
                    $this->centraldb->insert_batch($this->usertablename, $userInsertAr);
                    $last_id = $this->centraldb->insert_id();
                    if(!$last_id){
                        $this->centraldb->trans_rollback();
                        $response = [
                            'status' => 'error', 
                            'message' => 'Something went wrong with user import.',
                        ];
                        $this->response($response, 404);
                    }
                }
            }

            $this->centraldb->trans_commit();

            $response = [
                'status' => 'success', 
                'message' => 'User added successfully',
                'Root' => (object)array()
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