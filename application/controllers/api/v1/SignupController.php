<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

/**
 * SignupController
 *
 * POST /api/v1/signup — used by Android/iOS app and web SignUpWebController.
 */
class SignupController extends REST_Controller
{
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
        $this->load->helper('custom');
    }

    //@kiran@15102024 - NEW api for signup user
    //@kiran@24072026#mobileOtpLogin - Improved validation; deleted users may re-register
    public function signUp_post()
    {
        try {
            $firstname    = trim((string) $this->getInput('firstname'));
            $lastname     = trim((string) $this->getInput('lastname'));
            $email        = strtolower(trim((string) $this->getInput('email')));
            $phone        = preg_replace('/\D/', '', (string) $this->getInput('phone'));
            $password     = trim((string) $this->getInput('password'));
            $country_code = trim((string) $this->getInput('country_code'));

            // Keep $_POST in sync so CI form_validation / required-param checks still work
            // for both form-urlencoded and JSON clients.
            $_POST['firstname'] = $firstname;
            $_POST['lastname']  = $lastname;
            $_POST['email']     = $email;
            $_POST['phone']     = $phone;
            $_POST['password']  = $password;

            $param_req = ['firstname', 'email', 'password'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            if ($param_error) {
                $this->response($param_error, 200);
            }

            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[150]');
            $this->form_validation->set_rules('firstname', 'First name', 'required|alpha_numeric_spaces|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('lastname', 'Last name', 'alpha_numeric_spaces|max_length[100]');
            //@kiran@18082026#mobileOtpLogin - Phone is optional on api/v1/signup
            $this->form_validation->set_rules('phone', 'Phone', 'min_length[6]|max_length[15]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[10]');

            if ($this->form_validation->run() == FALSE) {
                $this->response([
                    'status'  => 'error',
                    'message' => strip_tags(validation_errors()) ?: 'Invalid input. Please try again.',
                ], 200);
            }

            $passwordValidation = validate_password($password);
            if ($passwordValidation !== true) {
                $this->response([
                    'status'  => 'error',
                    'message' => $passwordValidation,
                ], 200);
            }

            //@kiran@18082026#mobileOtpLogin - Validate phone/country only when phone is provided
            $mobileValidation = validate_mobile_number($country_code, $phone, [
                'required' => false,
            ]);
            if ($mobileValidation !== true) {
                $this->response([
                    'status'  => 'error',
                    'message' => $mobileValidation,
                ], 200);
            }

            $existsError = $this->check_email_phone_exists($email, $phone);
            if ($existsError) {
                $this->response($existsError, 200);
            }

            $insert_array = [
                'firstname'  => $firstname,
                'lastname'   => $lastname,
                'email'      => $email,
                'phone'      => $phone,
                //@kiran@22082026#passwordHashMigration - store password as a one-way bcrypt hash
                'password'   => $this->Sitefunction->hashPassword($password),
                'created_at' => CURRENT_DATETIME,
            ];

            if ($country_code !== '') {
                $insert_array['country_code'] = $country_code;
            }

            $inserted_id = $this->Sitefunction->insertData('signup_temp', $insert_array);
            if (!$inserted_id) {
                $this->response([
                    'status'  => 'error',
                    'message' => 'Something went wrong.',
                ], 200);
            }

            $this->response([
                'status'  => 'success',
                'message' => 'Your registration has been done successfully. Your account is under review and we will let you know the status of your account on your registered email address or on your phone number.',
                'Root'    => $inserted_id,
            ], 200);
        } catch (Exception $e) {
            $this->response([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ], 200);
        }
    }

    /**
     * Returns an error payload if email/phone is already used by an *active* user
     * or a pending (non-deleted) signup_temp row. Soft-deleted users are allowed
     * to register again.
     *
     * @return array|null
     */
    //@kiran@15102024 - NEW api for signup user
    //@kiran@24072026#mobileOtpLogin - Ignore soft-deleted users so they can re-register
    private function check_email_phone_exists($email, $phone)
    {
        // Active users only (deleted_at = 0000-00-00 00:00:00).
        // group_start/end is required so OR phone matches still respect deleted_at.
        $this->db->select('1');
        $this->db->from('users');
        $this->db->where('deleted_at', 0);
        $this->db->group_start();
        $this->db->where('email', $email);
        if ($phone !== '') {
            $this->db->or_where('mobile_number', $phone);
        }
        $this->db->group_end();
        if ($this->db->get()->num_rows() > 0) {
            return [
                'status'  => 'error',
                'message' => 'The email or phone number you entered is already in use.',
            ];
        }

        // Pending signup requests only (soft-deleted temp rows may re-apply).
        $this->db->select('1');
        $this->db->from('signup_temp');
        $this->db->where('deleted_at', 0);
        $this->db->group_start();
        $this->db->where('email', $email);
        if ($phone !== '') {
            $this->db->or_where('phone', $phone);
        }
        $this->db->group_end();
        if ($this->db->get()->num_rows() > 0) {
            return [
                'status'  => 'error',
                'message' => 'Your account has already been registered, but it is still awaiting approval from the admin.',
            ];
        }

        return null;
    }

    /**
     * Reads a parameter from JSON body (apps) or form POST (web).
     */
    private function getInput($key)
    {
        static $jsonBody = null;

        if ($jsonBody === null) {
            $raw = file_get_contents('php://input');
            $decoded = $raw ? json_decode($raw, true) : null;
            $jsonBody = is_array($decoded) ? $decoded : [];
        }

        if (array_key_exists($key, $jsonBody)) {
            return $jsonBody[$key];
        }

        return $this->input->post($key, true);
    }
}
