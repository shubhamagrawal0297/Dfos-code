<?php

if (! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class UserController extends REST_Controller
{

    protected $table_users = 'users';

    public function __construct()
    {
        // ini_set('display_errors', '1');
        // ini_set('display_startup_errors', '1');
        // error_reporting(E_ALL);
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('ImageUpload');
        $this->load->model('ModuleModel');
        $techfiles = array();
    }

    public function resend_otp_post()
    {
        $email = $this->input->post('email_encrypted');

        $key = '07df08a974f8abf0ee3d9b0b067e719bfb9457feee73563f4197281676dcb42e'; // Replace this with the same key used for encryption

        // Decrypt the email
        list($encryptedEmailData, $emailIv) = explode('::', base64_decode($email), 2);
        $email = openssl_decrypt($encryptedEmailData, 'aes-256-cbc', $key, 0, $emailIv);


        if (!$email) {
            $status = 'errror';
            $message = 'Please complete all fieldsd.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $headers = $this->input->request_headers();
        // if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
        //     $status = "header request failed";
        //     $message = '';
        //     $techfiles =  array();
        //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        // }

        // Fetch user data based on email
        $user = $this->Sitefunction->getIdWiseData('users', 'email', $email);

        if ($user) {
            // Generate and send OTP
            $this->generate_and_send_otp($user->user_id, $user->email);

            $this->response(array('status' => 'success', 'message' => 'An OTP has been sent to your registered email ID.', 'Root' => $email), 200);
        } else {
            $this->response(array('status' => 'error', 'message' => 'User not found.'), 404);
        }
    }

    public function verify_otp_post()
    {
        // ini_set('display_errors', '1');
        // ini_set('display_startup_errors', '1');
        // error_reporting(E_ALL);
        $email = trim($this->input->post('userEmail'));
        $otp = trim($this->input->post('otp'));
        $dataValue = $this->input->post('dataValue');

        //$key = bin2hex(random_bytes(32));
        $key = '07df08a974f8abf0ee3d9b0b067e719bfb9457feee73563f4197281676dcb42e'; // Replace this with the same key used for encryption

        // Decrypt the email
        list($encryptedEmailData, $emailIv) = explode('::', base64_decode($email), 2);
        $email = openssl_decrypt($encryptedEmailData, 'aes-256-cbc', $key, 0, $emailIv);

        // Decode base64 data
        list($encryptedData, $iv) = explode('::', base64_decode($dataValue), 2);
        // Decrypt the data
        $decryptedData = openssl_decrypt($encryptedData, 'aes-256-cbc', $key, 0, $iv);
        $dataValue = json_decode($decryptedData);

        if (!$email || !$otp) {
            $status = 'error';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // $headers = $this->input->request_headers();
        // if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
        //     $status = "header request failed";
        //     $message = '';
        //     $techfiles =  array();
        //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        // }

        // Get user by email
        $user = $this->Sitefunction->getIdWiseData('users', 'email', $email);

        if ($user) {
            // Check if OTP is correct and not expired
            //$otp_data = $this->db->get_where('user_otps', array('user_id' => $user->user_id, 'otp' => $otp))->row();
            $otp_data = $this->db->where('user_id', $user->user_id)
                //->where('otp', $otp)
                ->where('used', 0)
                ->order_by('id', 'DESC')   // Order by 'id' in descending order
                ->limit(1)                 // Limit to 1 result
                ->get('user_otps')          // Fetch from 'user_otps' table
                ->row();

            if ($otp_data->otp == $otp) {
                $current_time = date('Y-m-d H:i:s');
                //$this->complete_login($user);
                // $password = 'Dfos@12345';
                // $password = $this->Sitefunction->encrypt($password);
                // $is_admin = 1;
                // $res = $this->User->login_app($user->email, $password,$is_admin);

                //$res->type = 'otp';
                //$dataValue['type'] = 'otp';
                $dataValue->type = 'otp';
                //$redirect_url = $this->User->process_login($dataValue);
                //$this->response(array('status' => 'success', 'message' => 'OTP verified successfully.', 'redirect_url' => $redirect_url), 200);

                if ($current_time <= $otp_data->expires_at) {
                    // OTP is valid, complete the login
                    //$this->complete_login($user);

                    //update otp as used otp
                    $updatedData = array("used" => 1);
                    $this->db->where('id', $otp_data->id);
                    $this->db->update('user_otps', $updatedData);

                    //@gunjan@26092024 - 90 days password Validation
                    $this->db->select('user_id');
                    $this->db->from('users');
                    $this->db->where('email', $email);
                    $this->db->where('deleted_at', '0000-00-00 00:00:00');
                    $query = $this->db->get();
                    $userID = $query->row();

                    $this->db->select('password_updated_at, created_at,enable_password, user_id');
                    $this->db->from('users');
                    $this->db->where('user_id', $userID->user_id);
                    $this->db->where('deleted_at', '0000-00-00 00:00:00');
                    $query = $this->db->get();
                    $result = $query->row();

                    //@gunjan@29102024 - check 90 Days Password Update
                    if ($result->enable_password == 1) {
                        $encrypt_user_id = $this->User->checkPasswordChange($result);
                        if ($encrypt_user_id) {
                            $dataValue->is_new_password_90 = 1;
                            $dataValue->is_new_password_90Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                            //redirect("user/reset/newpassword/".$encrypt_user_id);
                            $redirect_url = site_url("user/reset/newpassword/" . $encrypt_user_id);
                            $this->response(array('status' => 'success', 'message' => 'OTP verified successfully.', 'redirect_url' => $redirect_url), 200);
                        }
                    }
                    //@end

                    $redirect_url = $this->User->process_login($dataValue);
                    $site_url = site_url();
                    // Remove duplicate occurrences of site_url in the URL
                    $redirect_url = preg_replace("#^(" . preg_quote($site_url, '#') . ")+#", $site_url, $redirect_url);

                    $this->response(array('status' => 'success', 'message' => 'OTP verified successfully.', 'redirect_url' => $redirect_url), 200);
                } else {
                    //$this->response(array('status' => 'error', 'message' => 'OTP has expired. Please request a new one.'), 400);
                    $this->response(array('status' => 'error', 'message' => 'OTP has expired. Please request a new one.'), 200);
                }
            } else {
                //$this->response(array('status' => 'error', 'message' => 'Invalid OTP.'), 400);
                $this->response(array('status' => 'error', 'message' => 'Invalid OTP.'), 200);
            }
        } else {
            //$this->response(array('status' => 'error', 'message' => 'User not found.'), 404);
            $this->response(array('status' => 'error', 'message' => 'User not found.'), 200);
        }
    }

    private function complete_login($user)
    {
        // Reset failed login attempts
        $this->User->reset_failed_attempts($user->user_id);

        // Update last login time
        //$this->User->update_last_login($user->user_id);

        // Generate and save JWT token
        $tokenArg = array(
            "user_id" => $user->user_id,
            "email" => $user->email,
            "timestamp" => now(),
            "company_id" => $user->company_id
        );
        $token = $this->User->saveGenerateJwtToken($tokenArg);
        $user->Authorization = $token;

        // Other login-related actions like saving device token
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));
        $this->save_device_token($user->user_id, $device_type, $device_token);
        // $password = 'Dfos@12345';
        // $password = $this->Sitefunction->encrypt($password);
        // $is_admin = 1;
        // $res = $this->User->login_app($user->email, $password,$is_admin);

        // $this->User->process_login($res);

        // Send successful login response
        //$this->response(array('status' => 'success', 'message' => 'Login successful.', 'Root' => $user), 200);
    }

    //@gunjan@01102024 - function for generate and send otp on mail for multifactor authentication
    private function generate_and_send_otp($user_id, $email)
    {
        // Generate a 6-digit OTP
        $otp = random_int(100000, 999999);
        //$otp = 278715;
        // Set expiration time for 10 minutes from now
        $expiry_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Save the OTP in the user_otps table
        $otp_data = array(
            'user_id' => $user_id,
            'otp' => $otp,
            'expires_at' => $expiry_time
        );
        $this->db->insert('user_otps', $otp_data);

        // Send the OTP via email
        $this->send_otp_email($email, $otp);
    }

    private function send_otp_email($email, $otp)
    {
        $subject = "DFOS : Login OTP";
        $email_content = array(
            'otp' => $otp,
        );

        $email_message = $this->load->view('emailtemplate/login_otp_template', $email_content, true);
        $argmail = (object)array(
            "email" => $email,
            "subject" => $subject,
            "message" => $email_message
        );
        $res = $this->EmailModel->sendMailNew($argmail);
    }
    //@end

    function save_device_token($user_id, $device_type, $device_token)
    {

        //@kiran@8-5-23 Logout still push notification issue resolved
        $update_token = array(
            "last_logged_in" => CURRENT_DATETIME,
            "device_android" => $device_token && $device_type == 'Android' ? $device_token : "",
            "device_iphone" => $device_token && $device_type == 'Iphone' ? $device_token : ""
        );
        $this->Sitefunction->updateData("users", "user_id", $user_id, $update_token);
    }

    public function sampleApi_post()
    {
        $this->config->load('integrations', true);
        $host = $this->config->item('sample_api_db_host', 'integrations');
        $dbname = $this->config->item('sample_api_db_name', 'integrations');
        $username = $this->config->item('sample_api_db_user', 'integrations');
        $password = $this->config->item('sample_api_db_password', 'integrations');

        try {
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch data from POST request
            $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
            $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
            $email = isset($_POST['email']) ? $_POST['email'] : '';

            // Insert data into the table
            $sql = "INSERT INTO user_temp (first_name, last_name, email) VALUES (:first_name, :last_name, :email)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':first_name', $first_name);
            $stmt->bindParam(':last_name', $last_name);
            $stmt->bindParam(':email', $email);

            if ($stmt->execute()) {
                // Success response
                $response = [
                    'status' => true,
                    'message' => 'User inserted successfully!',
                    'user_id' => $conn->lastInsertId() // Return the inserted user ID
                ];
            } else {
                // Failure response
                $response = [
                    'status' => false,
                    'message' => 'Failed to insert user.'
                ];
            }
        } catch (PDOException $e) {
            // Error response
            $response = [
                'status' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }

        // Return response as JSON
        header('Content-Type: application/json');
        echo json_encode($response);
    }
}
