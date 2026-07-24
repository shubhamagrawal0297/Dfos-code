<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * OtpServiceModel
 *
 * @kiran@23072026#mobileOtpLogin
 *
 * Business logic for the "Login with mobile number" OTP flow.
 * Kept separate from the controller (application/controllers/api/v1/auth/OtpAuthController.php)
 * so the security rules below are easy to unit test / re-use (e.g. from other channels later).
 *
 * Security features implemented here:
 *  - Rate limiting   : max OTP_MAX_PER_MOBILE_PER_HOUR sends per mobile number/hour
 *                      and max OTP_MAX_PER_IP_PER_HOUR requests per IP/hour.
 *  - Expiry          : OTP valid for OTP_EXPIRY_MINUTES minutes.
 *  - Single use      : OTP is invalidated immediately after a successful verification,
 *                      and any older still-pending OTP for the same number is invalidated
 *                      as soon as a new one is generated.
 *  - Attempt limiting: session is locked after OTP_MAX_ATTEMPTS wrong attempts;
 *                      a fresh OTP request (resend/send) is required afterwards.
 *  - OTP secrecy     : only a bcrypt hash of the OTP is ever stored; the plain OTP is
 *                      never persisted and never returned in the API response in
 *                      production (APP_ENVIRONMENT == 'LIVE').
 *  - Unregistered numbers: /send returns an explicit error immediately (no DB write,
 *                      no rate limit, no OTP session/SMS) when the mobile number isn't
 *                      linked to an active account.
 */
class OtpServiceModel extends CI_Model
{
    //@kiran@23072026#mobileOtpLogin - Mobile number + OTP login API security settings
    // (kept here instead of config/constants.php because that file is gitignored)
    const OTP_LENGTH = 6;
    const OTP_EXPIRY_MINUTES = 5;
    const OTP_MAX_ATTEMPTS = 5;
    const OTP_MAX_PER_MOBILE_PER_HOUR = 10;
    const OTP_MAX_PER_IP_PER_HOUR = 10;
    const OTP_RESEND_COOLDOWN_SECONDS = 60;
    const OTP_ALLOWED_COUNTRY_CODES = '+91,+1,+44,+61,+65,+971';

    // SMSCountry REST API — OTP template:
    // "Dear Customer, Your OTP for login is {#num#} and it will be valid for {#num#} Mins - Df-OS Powered by NRV DESIGNX."
    // Docs: https://www.smscountry.com/restapidoc.html
    const SMS_REST_API_AUTH_KEY = 'D8CwoF3GokkQ7QRfkySF';
    const SMS_REST_API_AUTH_TOKEN = 'hoPh2rqbUy1ovjMBNJlYJiNMItOYwgT1fhvrNWFJ';
    const SMS_OTP_TEMPLATE_ID = '1777178478915394644';
    const SMS_SENDER_ID = 'NRVDEX';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
    }

    // ---------------------------------------------------------------------
    // Public API
    // ---------------------------------------------------------------------

    /**
     * GET /api/v1/auth/otp/country-codes
     * Shared list for login + signup country-code dropdowns (web/app).
     */
    public function getCountryCodes()
    {
        $labels = [
            '+91'  => 'India',
            '+1'   => 'USA / Canada',
            '+44'  => 'United Kingdom',
            '+61'  => 'Australia',
            '+65'  => 'Singapore',
            '+971' => 'UAE',
        ];

        $codes = [];
        foreach (explode(',', self::OTP_ALLOWED_COUNTRY_CODES) as $code) {
            $code = trim($code);
            if ($code === '') {
                continue;
            }
            $codes[] = [
                'code' => $code,
                'name' => $labels[$code] ?? $code,
                'label' => $code,
            ];
        }

        return $this->result(true, 200, 'Country codes fetched successfully.', [
            'country_codes' => $codes,
            'default'       => '+91',
        ]);
    }

    /**
     * POST /api/v1/auth/otp/send
     */
    public function sendOtp(array $params)
    {
        $countryCode  = trim((string) ($params['country_code'] ?? ''));
        $mobileNumber = trim((string) ($params['mobile_number'] ?? ''));
        $ipAddress    = (string) ($params['ip_address'] ?? '');

        $validationError = $this->validateMobileInput($countryCode, $mobileNumber);
        if ($validationError) {
            return $this->result(false, 400, $validationError);
        }

        $mobileNumber = $this->normalizeMobile($mobileNumber);

        $user = $this->findActiveUserByMobile($mobileNumber);
        if (!$user) {
            // No DB writes and no rate limiting for unregistered numbers.
            return $this->result(false, 404, 'This mobile number is not registered with us.');
        }

        if ($this->isMobileRateLimited($mobileNumber)) {
            return $this->result(false, 429, 'Too many OTP requests for this mobile number. Please try again after some time.');
        }

        if ($this->isIpRateLimited($ipAddress)) {
            return $this->result(false, 429, 'Too many OTP requests from this network. Please try again after some time.');
        }

        // A fresh OTP supersedes any earlier, still-pending OTP for this number.
        $this->invalidateActiveSessions($mobileNumber);

        $otp          = $this->generateOtpCode();
        $sessionToken = $this->generateSessionToken();
        $expiresAt    = date('Y-m-d H:i:s', strtotime('+' . self::OTP_EXPIRY_MINUTES . ' minutes'));

        $this->db->insert('mobile_otp_sessions', [
            'session_token' => $sessionToken,
            'user_id'       => $user->user_id,
            'country_code'  => $countryCode,
            'mobile_number' => $mobileNumber,
            'otp_hash'      => password_hash($otp, PASSWORD_BCRYPT),
            'purpose'       => 'login',
            'max_attempts'  => self::OTP_MAX_ATTEMPTS,
            'ip_address'    => $ipAddress,
            'user_agent'    => substr((string) ($params['user_agent'] ?? ''), 0, 255),
            'device_type'   => $this->normalizeDeviceType($params['device_type'] ?? null),
            'expires_at'    => $expiresAt,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);

        $this->logDispatchEvent($mobileNumber, $countryCode, $ipAddress, 'send', $sessionToken);

        if (!$this->dispatchOtpSms($countryCode, $mobileNumber, $otp)) {
            $this->db->where('session_token', $sessionToken)->update('mobile_otp_sessions', [
                'is_locked'      => 1,
                'invalidated_at' => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
            return $this->result(false, 502, 'Unable to send OTP SMS right now. Please try again.');
        }

        return $this->result(true, 200, 'OTP has been sent to your mobile number.', $this->buildDispatchResponse($sessionToken, $otp));
    }

    /**
     * POST /api/v1/auth/otp/resend (also aliased to /api/auth/otp/resend)
     */
    public function resendOtp(array $params)
    {
        $sessionToken = trim((string) ($params['session_token'] ?? ''));
        $ipAddress    = (string) ($params['ip_address'] ?? '');

        if ($sessionToken === '') {
            return $this->result(false, 400, 'otp_session_token is required.');
        }

        $session = $this->getSessionByToken($sessionToken);
        if (!$session || $session->invalidated_at) {
            return $this->result(false, 401, 'Invalid OTP session. Please request a new OTP.');
        }

        if ($session->is_verified) {
            return $this->result(false, 401, 'This OTP session has already been used. Please request a new OTP.');
        }

        if ($this->isMobileRateLimited($session->mobile_number)) {
            return $this->result(false, 429, 'Too many OTP requests for this mobile number. Please try again after some time.');
        }

        if ($this->isIpRateLimited($ipAddress)) {
            return $this->result(false, 429, 'Too many OTP requests from this network. Please try again after some time.');
        }

        $otp       = $this->generateOtpCode();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . self::OTP_EXPIRY_MINUTES . ' minutes'));

        $this->db->where('id', $session->id)->update('mobile_otp_sessions', [
            'otp_hash'     => password_hash($otp, PASSWORD_BCRYPT),
            'attempts'     => 0,
            'is_locked'    => 0,
            'resend_count' => $session->resend_count + 1,
            'expires_at'   => $expiresAt,
            'ip_address'   => $ipAddress,
            'device_type'  => $this->normalizeDeviceType($params['device_type'] ?? null) ?: $session->device_type,
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        $this->logDispatchEvent($session->mobile_number, $session->country_code, $ipAddress, 'resend', $sessionToken);

        if (!$this->dispatchOtpSms($session->country_code, $session->mobile_number, $otp)) {
            return $this->result(false, 502, 'Unable to resend OTP SMS right now. Please try again.');
        }

        return $this->result(true, 200, 'A new OTP has been sent.', $this->buildDispatchResponse($sessionToken, $otp));
    }

    /**
     * POST /api/v1/auth/otp/verify
     */
    public function verifyOtp(array $params)
    {
        $sessionToken = trim((string) ($params['session_token'] ?? ''));
        $otp          = trim((string) ($params['otp'] ?? ''));

        if ($sessionToken === '' || $otp === '') {
            return $this->result(false, 400, 'otp_session_token and otp are required.');
        }

        $session = $this->getSessionByToken($sessionToken);
        if (!$session || $session->invalidated_at) {
            return $this->result(false, 401, 'Invalid or expired OTP session. Please request a new OTP.');
        }

        if ($session->is_verified) {
            return $this->result(false, 401, 'This OTP has already been used. Please request a new OTP.');
        }

        if ($session->is_locked || $session->attempts >= $session->max_attempts) {
            return $this->result(false, 423, 'Too many incorrect attempts. Please request a new OTP.');
        }

        if (strtotime($session->expires_at) < time()) {
            return $this->result(false, 410, 'This OTP has expired. Please request a new OTP.');
        }

        if (!password_verify($otp, $session->otp_hash)) {
            $attempts = (int) $session->attempts + 1;
            $isLocked = $attempts >= (int) $session->max_attempts;

            $this->db->where('id', $session->id)->update('mobile_otp_sessions', [
                'attempts'   => $attempts,
                'is_locked'  => $isLocked ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($isLocked) {
                return $this->result(false, 423, 'Too many incorrect attempts. Please request a new OTP.');
            }

            $remaining = (int) $session->max_attempts - $attempts;
            return $this->result(false, 401, "Invalid OTP. {$remaining} attempt(s) remaining.");
        }

        // Correct OTP — mark this session single-use / invalidated immediately.
        $this->db->where('id', $session->id)->update('mobile_otp_sessions', [
            'is_verified' => 1,
            'verified_at' => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        if (!$session->user_id) {
            // Ownership of the number is now proven, so it's safe to say no account exists.
            return $this->result(false, 404, 'No account found for this mobile number.');
        }

        $user = $this->db->select('user_id, site_id, firstname, lastname, email, mobile_number, user_role, company_id, user_type, user_avatar, group_id, theme_type, password_updated_at, created_at, enable_password')
            ->from('users')
            ->where('user_id', $session->user_id)
            ->where('user_status', 0)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->limit(1)
            ->get()
            ->row();

        if (!$user) {
            return $this->result(false, 404, 'No active account found for this mobile number.');
        }

        // Issue the same stateless auth token used across the rest of the platform's APIs
        // (Android/iOS store and send this back as the Authorization header).
        $token = $this->User->saveGenerateJwtToken([
            'user_id'    => $user->user_id,
            'email'      => $user->email,
            'timestamp'  => now(),
            'company_id' => $user->company_id,
        ]);
        $user->Authorization = $token;

        $this->saveDeviceToken($user->user_id, $params['device_type'] ?? null, $params['device_token'] ?? null);

        // @kiran@23072026#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies
        $user->is_companyselect_screen = $this->User->isCompanySelectScreenShow($user);

        if ($user->is_companyselect_screen) {
            // Same session bootstrap admin/login/UserLoginController::loginAction() uses
            // before sending a browser to the company-selection screen.
            $this->session->set_userdata('login_email_id', $user->email);
            $this->session->set_userdata('login_user_id', $user->user_id);
            $this->session->set_userdata('is_sociallogin', false);

            return $this->result(true, 200, 'OTP verified successfully.', [
                'user_id'                 => $user->user_id,
                'email'                   => $user->email,
                'Authorization'           => $token,
                'is_companyselect_screen' => 1,
                'redirect_url'            => site_url('admin/user/outlook/OutlookLoginController/selectCompany'),
            ]);
        }

        // Mirrors the existing email-OTP (MFA) flow: enforce the 90-day password
        // policy before establishing a session — see api/v4/UserController::verify_otp_post().
        if ($user->enable_password == 1) {
            $encryptUserId = $this->User->checkPasswordChange($user);
            if ($encryptUserId) {
                return $this->result(true, 200, 'OTP verified successfully.', [
                    'user_id'            => $user->user_id,
                    'Authorization'      => $token,
                    'is_new_password_90' => 1,
                    'message'            => 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.',
                    'redirect_url'       => site_url('user/reset/newpassword/' . $encryptUserId),
                ]);
            }
        }

        // Setting type=otp makes process_login() RETURN a redirect URL (while still
        // establishing the web session cookie for browser clients) instead of issuing
        // an HTTP redirect itself — the same contract the existing email-OTP flow relies
        // on. Native apps ignore redirect_url and just use the Authorization token above.
        $user->type = 'otp';
        $redirectUrl = $this->User->process_login($user);

        return $this->result(true, 200, 'OTP verified successfully.', [
            'user_id'                 => $user->user_id,
            'firstname'               => $user->firstname,
            'lastname'                => $user->lastname,
            'email'                   => $user->email,
            'mobile_number'           => $user->mobile_number,
            'user_role'               => $user->user_role,
            'company_id'              => $user->company_id,
            'site_id'                 => $user->site_id,
            'user_type'               => $user->user_type,
            'Authorization'           => $token,
            'is_companyselect_screen' => 0,
            'redirect_url'            => $redirectUrl,
        ]);
    }

    // ---------------------------------------------------------------------
    // Validation helpers
    // ---------------------------------------------------------------------

    private function validateMobileInput($countryCode, $mobileNumber)
    {
        $allowedCodes = explode(',', self::OTP_ALLOWED_COUNTRY_CODES);

        if ($countryCode === '' || !in_array($countryCode, $allowedCodes, true)) {
            return 'Please provide a valid country code.';
        }

        $digits = $this->normalizeMobile($mobileNumber);

        if ($countryCode === '+91' && strlen($digits) !== 10) {
            return 'Please enter a valid 10-digit mobile number.';
        }

        if (strlen($digits) < 6 || strlen($digits) > 15) {
            return 'Please enter a valid mobile number.';
        }

        return null;
    }

    private function normalizeMobile($mobileNumber)
    {
        return preg_replace('/\D/', '', (string) $mobileNumber);
    }

    private function normalizeDeviceType($deviceType)
    {
        $deviceType = strtolower(trim((string) $deviceType));
        return in_array($deviceType, ['android', 'ios', 'web'], true) ? $deviceType : null;
    }

    // ---------------------------------------------------------------------
    // Rate limiting (backed by the append-only mobile_otp_requests log)
    // ---------------------------------------------------------------------

    private function isMobileRateLimited($mobileNumber)
    {
        $count = $this->db->where('mobile_number', $mobileNumber)
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 hour')))
            ->count_all_results('mobile_otp_requests');

        return $count >= self::OTP_MAX_PER_MOBILE_PER_HOUR;
    }

    private function isIpRateLimited($ipAddress)
    {
        if (empty($ipAddress)) {
            return false;
        }

        $count = $this->db->where('ip_address', $ipAddress)
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-1 hour')))
            ->count_all_results('mobile_otp_requests');

        return $count >= self::OTP_MAX_PER_IP_PER_HOUR;
    }

    private function logDispatchEvent($mobileNumber, $countryCode, $ipAddress, $type, $sessionToken)
    {
        $this->db->insert('mobile_otp_requests', [
            'mobile_number' => $mobileNumber,
            'country_code'  => $countryCode,
            'ip_address'    => $ipAddress,
            'request_type'  => $type,
            'session_token' => $sessionToken,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    // ---------------------------------------------------------------------
    // Session helpers
    // ---------------------------------------------------------------------

    private function getSessionByToken($sessionToken)
    {
        return $this->db->where('session_token', $sessionToken)
            ->get('mobile_otp_sessions')
            ->row();
    }

    private function invalidateActiveSessions($mobileNumber)
    {
        $this->db->where('mobile_number', $mobileNumber)
            ->where('is_verified', 0)
            ->where('is_locked', 0)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->update('mobile_otp_sessions', [
                'is_locked'       => 1,
                'invalidated_at'  => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
    }

    private function findActiveUserByMobile($mobileNumber)
    {
        return $this->db->select('user_id, firstname, lastname, email, mobile_number, company_id')
            ->from('users')
            ->where('mobile_number', $mobileNumber)
            ->where('user_status', 0)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->limit(1)
            ->get()
            ->row();
    }

    private function saveDeviceToken($userId, $deviceType, $deviceToken)
    {
        if (empty($deviceToken)) {
            return;
        }

        $normalizedType = $this->normalizeDeviceType($deviceType);
        $update = ['last_logged_in' => date('Y-m-d H:i:s')];

        if ($normalizedType === 'android') {
            $update['device_android'] = $deviceToken;
        } elseif ($normalizedType === 'ios') {
            $update['device_iphone'] = $deviceToken;
        }

        $this->db->where('user_id', $userId)->update('users', $update);
    }

    // ---------------------------------------------------------------------
    // OTP generation / delivery
    // ---------------------------------------------------------------------

    private function generateOtpCode()
    {
        return (string) random_int(100000, 999999);
    }

    private function generateSessionToken()
    {
        return bin2hex(random_bytes(32));
    }

    /**
     * Send OTP via SMSCountry REST API (DLT template SMS).
     * Template: Dear Customer, Your OTP for login is {#num#} and it will be valid for {#num#} Mins - Df-OS Powered by NRV DESIGNX.
     *
     * Note: TemplateVariables returns "Invalid Payload" for this template on SMSCountry.
     * Sending the fully rendered Text + TemplateId is the working format (Success=True / Messages Queued).
     *
     * @see https://www.smscountry.com/restapidoc.html
     */
    private function dispatchOtpSms($countryCode, $mobileNumber, $otp)
    {        
        $destination = $this->formatSmsCountryNumber($countryCode, $mobileNumber);
        if (!$destination) {
            log_message('error', "[OtpServiceModel] Invalid mobile for SMSCountry: {$countryCode}{$mobileNumber}");
            return false;
        }

        $authKey = self::SMS_REST_API_AUTH_KEY;
        $authorization = base64_encode($authKey . ':' . self::SMS_REST_API_AUTH_TOKEN);
        $apiUrl = "https://restapi.smscountry.com/v0.1/Accounts/{$authKey}/SMSes/";

        // Must match the approved DLT template text exactly (only the {#num#} values change).
        $text = 'Dear Customer, Your OTP for login is ' . $otp
            . ' and it will be valid for ' . self::OTP_EXPIRY_MINUTES
            . ' Mins - Df-OS Powered by NRV DESIGNX.';

        $params = [
            'Number' => $destination,
            'Text' => $text,
            'TemplateId' => self::SMS_OTP_TEMPLATE_ID,
            'SenderId' => self::SMS_SENDER_ID,
            'tool' => 'API',
            'DRNotifyHttpMethod' => 'post',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization:Basic ' . $authorization,
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false) {
            log_message('error', "[OtpServiceModel] SMSCountry curl error for {$destination}: {$curlError}");
            return false;
        }

        $jsonResponse = json_decode($response, true);
        // SMSCountry may return Success as boolean true or string "True"
        $isSuccess = is_array($jsonResponse) && (
            $jsonResponse['Success'] === true
            || $jsonResponse['Success'] === 'True'
            || $jsonResponse['Success'] === 'true'
        );

        if ($isSuccess) {
            $messageUuid = $jsonResponse['MessageUUID'] ?? '';
            log_message('info', "[OtpServiceModel] SMSCountry OTP queued for {$destination}. MessageUUID={$messageUuid}. Response: {$response}");
            return true;
        }

        log_message('error', "[OtpServiceModel] SMSCountry OTP failed for {$destination}. HTTP {$httpCode}. Response: {$response}");
        return false;
    }

    /**
     * SMSCountry expects the number with country code and without a leading '+',
     * e.g. 919876543210 (same format used in the existing Postman "Send SMS" request).
     */
    private function formatSmsCountryNumber($countryCode, $mobileNumber)
    {
        $digits = preg_replace('/\D/', '', (string) $countryCode . (string) $mobileNumber);
        if ($digits === '' || strlen($digits) < 10 || strlen($digits) > 15) {
            return false;
        }
        return $digits;
    }

    private function buildDispatchResponse($sessionToken, $otp)
    {
        $data = [
            'otp_session_token' => $sessionToken,
            'otp_length'        => self::OTP_LENGTH,
            'expires_in'        => self::OTP_EXPIRY_MINUTES * 60,
            'resend_allowed_in' => self::OTP_RESEND_COOLDOWN_SECONDS,
        ];

        // Never exposed once APP_ENVIRONMENT is switched to 'LIVE' (production default).
        if (APP_ENVIRONMENT !== 'LIVE') {
            $data['debug_otp'] = $otp;
        }

        return $data;
    }

    // ---------------------------------------------------------------------
    // Response helper
    // ---------------------------------------------------------------------

    private function result($success, $httpCode, $message, $data = null)
    {
        $body = [
            'status'  => $success ? 'success' : 'error',
            'message' => $message,
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        return ['http_code' => $httpCode, 'body' => $body];
    }
}
