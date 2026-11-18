<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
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
            $user_id = $this->input->post("user_id");
            $firstname = $this->input->post("firstname");
            $lastname = $this->input->post("lastname");
            $email = $this->input->post("email");
            $employee_id = $this->input->post("employee_id");
            $user_modules = $this->input->post("user_modules");
            $user_forms = $this->input->post("user_forms");

            $param_req = ['user_id','firstname','lastname','email','employee_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'POST');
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

            $company_id = $decodedToken->company_id ?? 0;
            $user_role = 3;
            $this->config->load('integrations', true);
            $password = $this->config->item('user_create_default_password', 'integrations');
            $edit_user_id = 0;

            // Validate email format first
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $response = [
                    'status' => 'error',
                    'message' => 'Invalid email format.',
                    'Root' => ['email' => $email]
                ];
                $this->response($response, 400);
                exit; // Stop further processing
            }

            if (!preg_match('/^[A-Za-z0-9_-]+$/', $employee_id)) {
                $response = [
                    'status' => 'error',
                    'message' => 'Invalid employee ID. Only letters, numbers, and underscores are allowed.',
                    'Root' => ['employee_id' => $employee_id]
                ];
                $this->response($response, 400);
                exit;
            }


            //Check if firstname contain numbers, spaces, or special characters
            $checkFirstName = $this->alpha_space($firstname);
            if(!$checkFirstName){
                $response = [
                    'status' => 'error',
                    'message' => 'The firstname field may only contain letters (no numbers, spaces, or special characters).',
                    'Root' => ['firstname' => $firstname]
                ];
                $this->response($response, 404);
            }

            //Check if lastname contain numbers, spaces, or special characters
            $checkLastName = $this->alpha_space($lastname);
            if(!$checkLastName){
                $response = [
                    'status' => 'error',
                    'message' => 'The firstname field may only contain letters (no numbers, spaces, or special characters).',
                    'Root' => ['firstname' => $lastname]
                ];
                $this->response($response, 404);
            }

            
            $this->db->select("u.user_id");
            $this->db->from('users u');
            $this->db->join('companies c','u.company_id = c.company_id','inner');
            $this->db->where('u.email',$email);
            $this->db->where('u.employee_id',$employee_id);
            $this->db->where('u.deleted_at',"0000-00-00 00:00:00");
            $this->db->where('c.deleted_at',"0000-00-00 00:00:00");
            $this->db->limit(1);
            $user_already = $this->db->get();
           
            if ($user_already->num_rows() > 0) {
                $user_data = $user_already->row();
                $edit_user_id = $user_data->user_id;

            }else{
                //Check if email already exists with join to companies table
                $this->db->select('email');
                $this->db->from('users u');
                $this->db->join('companies c','u.company_id = c.company_id','inner');
                $this->db->where('u.email',$email);
                $this->db->where('u.deleted_at',"0000-00-00 00:00:00");
                $this->db->where('c.deleted_at',"0000-00-00 00:00:00");
                $this->db->limit(1);
                $email_already = $this->db->get();
                if ($email_already->num_rows() > 0) {
                    $response = [
                        'status' => 'error',
                        'message' => 'Email already exists.',
                        'Root' => ['email' => $email]
                    ];
                    $this->response($response, 404);
                }
                //End email

                //Check if employee already exists with join to companies table
                $this->db->select('employee_id');
                $this->db->from('users u');
                $this->db->join('companies c','u.company_id = c.company_id','inner');
                $this->db->where('u.employee_id',$employee_id);
                $this->db->where('u.company_id',$company_id);
                $this->db->where('u.deleted_at',"0000-00-00 00:00:00");
                $this->db->where('c.deleted_at',"0000-00-00 00:00:00");
                $this->db->limit(1);
                $employee_already = $this->db->get();
                if ($employee_already->num_rows() > 0) {
                    $response = [
                        'status' => 'error',
                        'message' => 'Employee ID already exists',
                        'Root' => ['employee_id' => $employee_id]
                    ];
                    $this->response($response, 404);
                }
            }

            if ($password) {
                $password_en = $this->Sitefunction->hashPassword($password);
            }
            $user_modules = !empty($user_modules) && is_array($user_modules) ? implode(',', $user_modules) : ($user_modules ?: "");
            $user_forms = !empty($user_forms) ? (is_array($user_forms) ? $user_forms : explode(',', $user_forms)) : [];

            $insertData = array(
                "firstname" => $firstname,
                "lastname" => $lastname,
                "email" => $email,
                "employee_id" => $employee_id,
                "user_type" => "Normal",
                "user_role" => $user_role,
                "company_id" => $company_id,
                "user_status" => 0,
                "updated_at" => CURRENT_DATETIME
            );

            if ($user_modules) {
                $insertData['user_modules'] = $user_modules;
            }
            if ($password && $edit_user_id == 0) {
                $insertData['password'] = $password_en;
            }
            if($edit_user_id > 0){
                $this->Sitefunction->updateData("users", "user_id", $edit_user_id, $insertData);
                $last_insert_id = $edit_user_id;
                $message = "User updated successfully";
            }else{
                $insertData['created_at'] = CURRENT_DATETIME;
                $last_insert_id = $this->Sitefunction->insertData("users",$insertData);
                $message = "User created successfully";
            }
            if($last_insert_id && !empty($user_forms) && $user_modules != ""){
                $user_modules = !empty($user_modules) ? (is_array($user_modules) ? $user_modules : explode(',', $user_modules)) : [];
                $result = $this->db->select("fvf_main_form_id,assigned_users")->from("form_via_form_main_forms")->where_in("fvf_main_form_id", $user_forms)->where_in("module_id", $user_modules)->get()->result();

                foreach ($result as $row) {
                    // Get existing assigned_users (e.g. "2,5,8")
                    $assigned_users = $row->assigned_users;

                    // Convert to array safely
                    $assigned_array = !empty($assigned_users)
                        ? array_filter(array_map('trim', explode(',', $assigned_users)))
                        : [];

                    // Add the new ID
                    $assigned_array[] = $last_insert_id;

                    // Remove duplicates
                    $assigned_array = array_unique($assigned_array);

                    // Convert back to string
                    $updated_users = implode(',', $assigned_array);

                    // Update the record
                    $this->db->where('fvf_main_form_id', $row->fvf_main_form_id);
                    $this->db->update('form_via_form_main_forms', ['assigned_users' => $updated_users]);
                }
            }
            $response = [
                'status' => 'success',
                'message' => $message,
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

    public function alpha_space($str)
    {
        if (preg_match("/^[A-Za-z]+$/", $str)) {
            return true;
        } else {
            return false;
        }
    }
}
?>