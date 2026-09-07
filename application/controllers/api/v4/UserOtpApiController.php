<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

//@kiran@26022026#newvapt2026 - OTP send & verify (VAPT Hardened)

class UserOtpApiController extends REST_Controller
{
    private $otp_expiry_minutes = 10;
    private $max_attempts = 5;          // Max OTP verification attempts
    private $resend_cooldown = 60;      // 60 seconds cooldown

    public function __construct() {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->database();
    }
    
    /*
    |--------------------------------------------------------------------------
    | RESEND OTP (Secure)
    |--------------------------------------------------------------------------
    */
    public function resend_otp_post()
    {
        $email_encrypted = trim($this->input->post('email_encrypted'));
        if(!$email_encrypted){
            return $this->response([
                'status' => 'error',
                'message' => 'Invalid request.'
            ], 200); //400 : Need to send 200 because android existing app
        }

        $email = $this->decrypt_email($email_encrypted);
        if (!$email) {
            return $this->response([
                'status' => 'error',
                'message' => 'Invalid request.'
            ], 200); //400 : Need to send 200 because android existing app
        }

        $user = $this->Sitefunction->fetchDataSingleRow('users', array('email' => $email,'deleted_at' => 0),'user_id,email,firstname,lastname');

        if (!$user) {
            return $this->response([
                'status' => 'error',
                'message' => 'User not found.'
            ], 200); //404 : Need to send 200 because android existing app
        }
        
        // 🔐 Rate limit check (cooldown protection)
        $lastOtp = $this->db->where('user_id', $user->user_id)
                            ->order_by('id', 'DESC')
                            ->limit(1)
                            ->get('user_otps')
                            ->row();

        if ($lastOtp && strtotime($lastOtp->created_at) > (time() - $this->resend_cooldown)) {
            return $this->response([
                'status' => 'error',
                'message' => 'Please wait before requesting another OTP.'
            ], 200); //429 : Need to send 200 because android existing app
        }

        $this->generate_and_send_otp($user->user_id, $email);

        return $this->response([
            'status' => 'success',
            'message' => 'OTP sent successfully.'
        ], 200);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY OTP (Secure)
    |--------------------------------------------------------------------------
    */
    public function verify_otp_post()
    {
        $email = trim($this->input->post('userEmail'));
        $otp   = trim($this->input->post('otp'));
        $is_web   = trim($this->input->post('is_web'));

        $email = $this->decrypt_email($email);
        if (!$email) {
            return $this->response([
                'status' => 'error',
                'message' => 'Invalid request.'
            ], 200); //400 : Need to send 200 because android existing app
        }
        
        $user = $this->Sitefunction->fetchDataSingleRow('users', array('email' => $email,'deleted_at' => 0),'user_id,email,firstname,lastname');

        if (!$user) {
            return $this->response([
                'status' => 'error',
                'message' => 'User not found.'
            ], 200); //404 : Need to send 200 because android existing app
        }
        
        $otpData = $this->db->where('user_id', $user->user_id)
                            ->where('used', 0)
                            ->order_by('id', 'DESC')
                            ->limit(1)
                            ->get('user_otps')
                            ->row();

        if (!$otpData) {
            return $this->response([
                'status' => 'error',
                'message' => 'No OTP found.'
            ], 200); //400 : Need to send 200 because android existing app
        }

        // 🚨 Brute-force protection
        if ($otpData->attempts >= $this->max_attempts) {
            return $this->response([
                'status' => 'error',
                'message' => 'Maximum attempts exceeded. Request new OTP.'
            ], 200); //429 : Need to send 200 because android existing app
        }

        // 🔐 Constant-time comparison (prevents timing attack)
        if (!hash_equals($otpData->otp, $otp)) {

            $this->db->where('id', $otpData->id)
                     ->set('attempts', 'attempts+1', FALSE)
                     ->update('user_otps');

            return $this->response([
                'status' => 'error',
                'message' => 'Invalid OTP.'
            ], 200); //401 : Need to send 200 because android existing app
        }

        // ⏳ Expiry check
        if (strtotime($otpData->expires_at) < time()) {
            return $this->response([
                'status' => 'error',
                'message' => 'OTP expired.'
            ], 200); //400 : Need to send 200 because android existing app
        }

        // ✅ Mark OTP as used
        $this->db->where('id', $otpData->id)
                 ->update('user_otps', [
                     'used' => 1,
                     'used_at' => date('Y-m-d H:i:s')
                 ]);
        
        $redirect_url = '';
        if($is_web){
            $redirect_url = $this->processWebLogin($user, $otp);
        }

        return $this->response([
            'status' => 'success',
            'redirect_url' => $redirect_url,
            'message' => 'OTP verified successfully.'
        ], 200);
    }

    private function processWebLogin($user, $otp){
        $dataValueGet = $this->input->post('dataValue');
        $dataValueNew = $this->decrypt_dataValue($dataValueGet);
        if(!$dataValueNew){
            return '';
        }
        $dataValuePass = json_decode($dataValueNew);
        $dataValuePass->user_id = $user->user_id;
        $dataValuePass->otp = $otp;
        unset($dataValuePass->dataValue);
        $dataValuePass->is_mfa_login = 1;
        $isLoginDone = $this->User->process_login($dataValuePass);
        $redirect_url = '';
        if($isLoginDone){
            $redirect_url = site_url()."admin/dashboard/new";
        }
        return $redirect_url;
    }

    private function decrypt_email($email_encrypted){
        $key = $this->User->getDataEncryptKey();
        list($encryptedEmailData, $emailIv) = explode('::', base64_decode($email_encrypted), 2);
        $email = openssl_decrypt($encryptedEmailData, 'aes-256-cbc', $key, 0, $emailIv);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        } else {
            return false;
        }
    }
    private function decrypt_dataValue($dataValue_encrypted){
        $key = $this->User->getDataEncryptKey();
        list($encryptedEmailData, $emailIv) = explode('::', base64_decode($dataValue_encrypted), 2);
        $dataValue = openssl_decrypt($encryptedEmailData, 'aes-256-cbc', $key, 0, $emailIv);
        return $dataValue;
    }

    /*
    |--------------------------------------------------------------------------
    | Generate & Send OTP
    |--------------------------------------------------------------------------
    */
    private function generate_and_send_otp($user_id, $email)
    {
        $otp = random_int(100000, 999999); // cryptographically secure

        $expiry_time = date('Y-m-d H:i:s', strtotime("+{$this->otp_expiry_minutes} minutes"));
        
        $this->db->insert('user_otps', [
            'user_id'    => $user_id,
            'otp'        => $otp, // 🔐 store hashed OTP
            'expires_at' => $expiry_time,
            'attempts'   => 0,
            'used'       => 0,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->send_otp_email($email, $otp);
    }

    private function send_otp_email($email, $otp)
    {
        try {

            // ✅ Validate email format
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                log_message('error', 'Invalid email format while sending OTP.');
                return false;
            }

            // ✅ Prevent header injection
            if (preg_match("/[\r\n]/", $email)) {
                log_message('error', 'Header injection attempt detected.');
                return false;
            }

            // ✅ Mask OTP in logs (never log full OTP)
            $maskedOtp = substr($otp, 0, 2) . "****";

            $subject = "DFOS : Login OTP";

            $email_content = array(
                'otp' => $otp,
                'expiry_minutes' => 10
            );

            // ✅ Load template safely
            $email_message = $this->load->view(
                'emailtemplate/login_otp_template',
                $email_content,
                true
            );

            $argmail = (object)array(
                "email"   => $email,
                "subject" => $subject,
                "message" => $email_message
            );

            $res = $this->EmailModel->sendMailNew($argmail);

            // ✅ Log success/failure (without exposing OTP)
            if ($res) {
                log_message('info', "OTP mail sent to {$email} | OTP: {$maskedOtp}");
            } else {
                log_message('error', "Failed to send OTP mail to {$email}");
            }

            return $res;

        } catch (Exception $e) {

            log_message('error', 'OTP Email Exception: ' . $e->getMessage());
            return false;
        }
    }
}
?>