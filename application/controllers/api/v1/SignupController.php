<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class SignupController extends REST_Controller {

    protected $table_users = 'users';

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('Signup');
        $this->load->library('authorizationcheck'); //@kiran@15102024 - NEW api for signup user
        $this->load->library('form_validation'); //@kiran@15102024 - NEW api for signup user
        $techfiles = array();
    }

    public function signUp_15102024_post()
    {
        $firstname = trim($this->input->post('firstname'));
        $lastname = trim($this->input->post('lastname'));
        $email = trim($this->input->post('email'));
        $phone = trim($this->input->post('phone'));
        $password = trim($this->input->post('password'));
        //print_r($_POST);die();
        if ($email != '' || $phone !='')
        {
            $password_en = $this->Sitefunction->encrypt($password);

            $res = $this->Signup->checkUserCredential($email, $phone);
            if($res)
            {   
                $status = "error";
                $message = "Email or Phone already exist.";
                $techfiles = '';
            }
            else
            {
                $resTemp = $this->Signup->checkUserInTemp($email, $phone);
                if($resTemp)
                {   
                    $status = "error";
                    $message = "Your account is inactive";
                    $techfiles = '';
                }
                else
                {
                    $insert_array = array('firstname'=>$firstname,'lastname'=>$lastname,'email'=>$email,'phone'=>$phone,'password'=>$password_en);
                    $inserted_id = $this->Sitefunction->insertData("signup_temp",$insert_array);

                    $status = "success";
                    $message = "Your registration has been done successfully. Your account is under review and we will let you know the status of your account on your registered email address or on your phone number.";
                    $techfiles = $inserted_id;    
                }
            }
        }
        else
        {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    //@kiran@15102024 - NEW api for signup user
    public function signUp_post(){
        
        try{

            $firstname = trim($this->input->post('firstname'));
            $lastname = trim($this->input->post('lastname'));
            $email = trim($this->input->post('email'));
            $phone = trim($this->input->post('phone'));
            $password = trim($this->input->post('password'));

            $param_req = ['firstname', 'email' , 'password' , 'phone'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error) :
                $this->response($param_error, 200);
            endif;

            $this->form_validation->set_rules('email', 'Email', 'valid_email|required');
            $this->form_validation->set_rules('firstname', 'Firstname', 'alpha_numeric_spaces|required');
            $this->form_validation->set_rules('lastname', 'Lastname', 'alpha_numeric_spaces');
            if ($this->form_validation->run() == FALSE) {
                $response = [
                    'status' => 'error',
                    'message' => 'Invalid input.Please try again later.',
                ];
                $this->response($response, 200);
            }

            $this->check_email_phone_exists($email,$phone);
            
            $password_en = $this->Sitefunction->encrypt($password);

            $insert_array = array(
                'firstname'=> $firstname,
                'lastname'=> $lastname,
                'email'=> $email,
                'phone'=> $phone,
                'password'=> $password_en,
                'created_at'=> CURRENT_DATETIME
            );
            $inserted_id = $this->Sitefunction->insertData("signup_temp",$insert_array);
            
            if(!$inserted_id){
                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong.'
                ];
                $this->response($response, 200);
            }
            
            $response = [
                'status' => 'success',
                'message' => 'Your registration has been done successfully. Your account is under review and we will let you know the status of your account on your registered email address or on your phone number.',
                'Root' => $inserted_id
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 200);
        }
    }
    //@kiran@15102024 - NEW api for signup user
    private function check_email_phone_exists($email, $phone) {
        $this->db->select('1');
        $this->db->from('users');
        $this->db->where('email', $email);
        $this->db->or_where('mobile_number', $phone);
        $this->db->or_where('unique_id', $phone);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $response = [
                'status' => 'error',
                'message' => 'The email or phone number you entered is already in use.',
            ];
            $this->response($response, 200);
        }
        
        $this->db->select('1');
        $this->db->from('signup_temp');
        $this->db->where('email', $email);
        $this->db->or_where('phone', $phone);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            $response = [
                'status' => 'error',
                'message' => 'Your account has already been registered, but it is still awaiting approval from the admin.'
            ];
            $this->response($response, 200);
        }
    }

}

?>