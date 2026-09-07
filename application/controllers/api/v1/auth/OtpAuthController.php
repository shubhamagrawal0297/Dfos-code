<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

/**
 * OtpAuthController
 *
 * @kiran@23072026#mobileOtpLogin
 *
 * "Login with mobile number" OTP API. Used by the Android app, the iOS app and
 * the web login screen (application/views/login/login.php).
 *
 * Routes (see application/config/routes.php):
 *   GET  /api/v1/auth/otp/country-codes
 *   POST /api/v1/auth/otp/send
 *   POST /api/v1/auth/otp/verify
 *   POST /api/v1/auth/otp/resend
 *   POST /api/v1/auth/reset-password
 *
 * All the security rules (rate limiting, expiry, single-use, attempt lockout)
 * live in application/models/OtpServiceModel.php so this controller only deals
 * with request parsing and translating the service result into an HTTP response.
 */
class OtpAuthController extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('OtpServiceModel');
    }

    //@kiran@24072026#mobileOtpLogin - Country code list for login/signup dropdowns
    public function countryCodes_get()
    {
        try {
            $result = $this->OtpServiceModel->getCountryCodes();
            $this->response($result['body'], $result['http_code']);
        } catch (Throwable $e) {
            log_message('error', 'OTP Country Codes API Error: ' . $e->getMessage());
            $this->response(['status' => 'error', 'message' => 'Something went wrong. Please try again later.'], 500);
        }
    }

    public function send_post()
    {
        try {
            $result = $this->OtpServiceModel->sendOtp([
                'country_code'  => $this->getInput('country_code'),
                'mobile_number' => $this->getInput('mobile_number'),
                'purpose'       => $this->getInput('purpose'),
                'ip_address'    => $this->input->ip_address(),
                'device_type'   => $this->getInput('device_type'),
                'user_agent'    => $this->input->user_agent(),
            ]);

            $this->response($result['body'], $result['http_code']);
        } catch (Throwable $e) {
            log_message('error', 'OTP Send API Error: ' . $e->getMessage());
            $this->response(['status' => 'error', 'message' => 'Something went wrong. Please try again later.'], 500);
        }
    }

    public function verify_post()
    {
        try {
            $result = $this->OtpServiceModel->verifyOtp([
                'session_token' => $this->getInput('otp_session_token'),
                'otp'           => $this->getInput('otp'),
                'ip_address'    => $this->input->ip_address(),
                'device_type'   => $this->getInput('device_type'),
                'device_token'  => $this->getInput('device_token'),
            ]);

            $this->response($result['body'], $result['http_code']);
        } catch (Throwable $e) {
            log_message('error', 'OTP Verify API Error: ' . $e->getMessage());
            $this->response(['status' => 'error', 'message' => 'Something went wrong. Please try again later.'], 500);
        }
    }

    public function resend_post()
    {
        try {
            $result = $this->OtpServiceModel->resendOtp([
                'session_token' => $this->getInput('otp_session_token'),
                'ip_address'    => $this->input->ip_address(),
                'device_type'   => $this->getInput('device_type'),
                'user_agent'    => $this->input->user_agent(),
            ]);

            $this->response($result['body'], $result['http_code']);
        } catch (Throwable $e) {
            log_message('error', 'OTP Resend API Error: ' . $e->getMessage());
            $this->response(['status' => 'error', 'message' => 'Something went wrong. Please try again later.'], 500);
        }
    }

    /**
     * Token-based password reset after forgot-password (email link or mobile OTP verify).
     */
    public function resetPassword_post()
    {
        try {
            $result = $this->OtpServiceModel->resetPasswordWithToken([
                'token'            => $this->getInput('token'),
                'password'         => $this->getInput('password'),
                'confirm_password' => $this->getInput('confirm_password') ?: $this->getInput('confirmpassword'),
                'ip_address'       => $this->input->ip_address(),
            ]);

            $this->response($result['body'], $result['http_code']);
        } catch (Throwable $e) {
            log_message('error', 'Reset Password API Error: ' . $e->getMessage());
            $this->response(['status' => 'error', 'message' => 'Something went wrong. Please try again later.'], 500);
        }
    }

    /**
     * Reads a parameter from either a standard form-encoded POST body (used by
     * the web login form) or a raw JSON body (typically used by the Android/iOS
     * apps), so both integration styles work without any client-side change.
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
