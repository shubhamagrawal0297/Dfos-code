<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * OtpServiceModel
 *
 * @kiran@23072026#mobileOtpLogin
 *
 * Business logic for mobile OTP flows:
 *   - purpose=login  : primary sign-in with mobile number (API only; not on web login screen)
 *   - purpose=mfa    : second factor after email/password when users.enable_mfa = 1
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
 *                      send/resend is blocked for OTP_LOCKOUT_MINUTES afterwards.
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
    const OTP_MAX_PER_MOBILE_PER_HOUR = 30; // for devn server for testing purpose else make it 10
    const OTP_MAX_PER_IP_PER_HOUR = 30; // for devn server for testing purpose else make it 10
    const OTP_RESEND_COOLDOWN_SECONDS = 60;
    /** Max resends per MFA session (on top of the initial send). */
    const MFA_MAX_RESENDS = 3;
    /** Per-IP verify budget, independent of the per-session attempt cap. */
    const VERIFY_PER_IP_LIMIT = 20;
    const VERIFY_PER_IP_WINDOW = 300; // 5 minutes
    /** Per-IP budget for token-based password reset submits. */
    const RESET_PWD_IP_LIMIT = 20;
    const RESET_PWD_IP_WINDOW = 300;
    const PURPOSE_LOGIN          = 'login';
    const PURPOSE_MFA            = 'mfa';
    const PURPOSE_PASSWORD_RESET = 'password_reset';
    //@kiran@06082026#mobileOtpLogin - After max wrong attempts, block new OTP send/resend
    const OTP_LOCKOUT_MINUTES = 5;
    //@kiran@27072026#mobileOtpLogin - Allowed dial codes for OTP login (India, UAE, Japan, USA)
    const OTP_ALLOWED_COUNTRY_CODES = '+91,+971,+81,+1';

    // SMSCountry REST API — OTP template:
    // "Dear Customer, Your OTP for login is {#num#} and it will be valid for {#num#} Mins - Df-OS Powered by NRV DESIGNX."
    // Docs: https://www.smscountry.com/restapidoc.html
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
     *
     * @kiran@27072026#mobileOtpLogin - India, UAE, Japan, USA + flag images
     */
    public function getCountryCodes()
    {
        $countries = [
            [
                'code'     => '+91',
                'name'     => 'India',
                'label'    => '+91',
                'flag'     => 'in.png',
            ],
            // [
            //     'code'     => '+971',
            //     'name'     => 'UAE',
            //     'label'    => '+971',
            //     'flag'     => 'ae.png',
            // ],
            // [
            //     'code'     => '+81',
            //     'name'     => 'Japan',
            //     'label'    => '+81',
            //     'flag'     => 'jp.png',
            // ],
            // [
            //     'code'     => '+1',
            //     'name'     => 'USA',
            //     'label'    => '+1',
            //     'flag'     => 'us.png',
            // ],
        ];

        $codes = [];
        foreach ($countries as $country) {
            $codes[] = [
                'code'     => $country['code'],
                'name'     => $country['name'],
                'label'    => $country['label'],
                'flag_url' => site_url('assets/flags/' . $country['flag']),
            ];
        }

        return $this->result(true, 200, 'Country codes fetched successfully.', [
            'country_codes' => $codes,
            'default'       => '+91',
        ]);
    }

    /**
     * Issue an MFA OTP to the user's registered mobile after password verification.
     * Called server-side from api/v1/login and company-select — never from raw user_id
     * supplied by the client.
     *
     * @return array Same shape as other service methods: ['http_code' => int, 'body' => array]
     */
    public function sendMfaOtp($userId, $pendingToken = null, array $params = [])
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return $this->result(false, 400, 'Invalid user.');
        }

        $user = $this->getMfaEligibleUser($userId);
        if (!$user) {
            return $this->result(false, 404, 'User not found or inactive.');
        }

        if (empty($user->mobile_number)) {
            return $this->result(false, 422, 'No mobile number is registered on your account. Please contact your admin to update your profile.');
        }

        $countryCode  = $this->resolveUserCountryCode($user);
        $mobileNumber = $this->normalizeMobile($user->mobile_number);
        $ipAddress    = (string) ($params['ip_address'] ?? '');

        $validationError = $this->validateMobileInput($countryCode, $mobileNumber);
        if ($validationError) {
            return $this->result(false, 422, 'Your registered mobile number is invalid. Please contact your IT Admin.');
        }

        if ($this->isMobileRateLimited($mobileNumber)) {
            return $this->result(false, 429, 'Too many OTP requests for this mobile number. Please try again after some time.');
        }

        if ($this->isIpRateLimited($ipAddress)) {
            return $this->result(false, 429, 'Too many OTP requests from this network. Please try again after some time.');
        }

        $lockoutRemaining = $this->getAttemptLockoutRemainingSecondsForMobile($mobileNumber, self::PURPOSE_MFA);
        if ($lockoutRemaining > 0) {
            return $this->lockoutResult($lockoutRemaining);
        }

        $this->invalidateActiveSessions($mobileNumber, self::PURPOSE_MFA);
        $this->invalidateActiveMfaSessionsForUser($userId);

        $otp          = $this->generateOtpCode();
        $sessionToken = $this->generateSessionToken();
        $expiresAt    = date('Y-m-d H:i:s', strtotime('+' . self::OTP_EXPIRY_MINUTES . ' minutes'));

        $insertData = [
            'session_token' => $sessionToken,
            'user_id'       => $userId,
            'country_code'  => $countryCode,
            'mobile_number' => $mobileNumber,
            'otp_hash'      => password_hash($otp, PASSWORD_BCRYPT),
            'purpose'       => self::PURPOSE_MFA,
            'max_attempts'  => self::OTP_MAX_ATTEMPTS,
            'ip_address'    => $ipAddress,
            'user_agent'    => substr((string) ($params['user_agent'] ?? ''), 0, 255),
            'device_type'   => $this->normalizeDeviceType($params['device_type'] ?? null),
            'expires_at'    => $expiresAt,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if ($this->db->field_exists('pending_token', 'mobile_otp_sessions') && $pendingToken) {
            $insertData['pending_token'] = $pendingToken;
        }

        $this->db->insert('mobile_otp_sessions', $insertData);
        $this->logDispatchEvent($mobileNumber, $countryCode, $ipAddress, 'send', $sessionToken);

        if (!$this->dispatchOtpSms($countryCode, $mobileNumber, $otp)) {
            $this->db->where('session_token', $sessionToken)->update('mobile_otp_sessions', [
                'is_locked'      => 1,
                'invalidated_at' => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
            return $this->result(false, 502, 'Unable to send OTP SMS right now. Please try again.');
        }

        $payload = $this->buildDispatchResponse($sessionToken, $otp);
        $payload['masked_mobile'] = $this->maskMobileForDisplay($countryCode, $mobileNumber);

        return $this->result(true, 200, 'OTP has been sent to your registered mobile number.', $payload);
    }

    /**
     * POST /api/v1/auth/otp/send
     */
    public function sendOtp(array $params)
    {
        $countryCode  = trim((string) ($params['country_code'] ?? ''));
        $mobileNumber = trim((string) ($params['mobile_number'] ?? ''));
        $ipAddress    = (string) ($params['ip_address'] ?? '');
        $purpose      = $this->normalizeSendPurpose($params['purpose'] ?? null);

        $validationError = $this->validateMobileInput($countryCode, $mobileNumber);
        if ($validationError) {
            return $this->result(false, 400, $validationError);
        }

        $mobileNumber = $this->normalizeMobile($mobileNumber);

        //@kiran@06082026#mobileOtpLogin - Match both mobile number and selected country code
        $user = $this->findActiveUserByMobile($mobileNumber, $countryCode);
        if (!$user) {
            // No DB writes and no rate limiting for unregistered numbers.
            return $this->result(false, 404, 'Your mobile number is not registered with us. Please log in using your email ID and password to update your mobile number from the Profile section, or contact your IT Admin or Df-OS Support team for assistance.');
        }

        //@kiran@18082026#mobileOtpLogin - Company must have mobile OTP login enabled (login purpose only)
        if ($purpose === self::PURPOSE_LOGIN && !$this->isCompanyMobileOtpLoginEnabled($user->company_id)) {
            return $this->result(false, 403, 'Login with mobile number is not enabled for your account. Please contact your IT Support team for assistance.');
        }

        if ($this->isMobileRateLimited($mobileNumber)) {
            return $this->result(false, 429, 'Too many OTP requests for this mobile number. Please try again after some time.');
        }

        if ($this->isIpRateLimited($ipAddress)) {
            return $this->result(false, 429, 'Too many OTP requests from this network. Please try again after some time.');
        }

        //@kiran@06082026#mobileOtpLogin - Block new OTP while attempt-lockout is active
        $lockoutRemaining = $this->getAttemptLockoutRemainingSecondsForMobile($mobileNumber, $purpose);
        if ($lockoutRemaining > 0) {
            return $this->lockoutResult($lockoutRemaining);
        }

        // A fresh OTP supersedes any earlier, still-pending OTP for this number/purpose.
        $this->invalidateActiveSessions($mobileNumber, $purpose);

        $otp          = $this->generateOtpCode();
        $sessionToken = $this->generateSessionToken();
        $expiresAt    = date('Y-m-d H:i:s', strtotime('+' . self::OTP_EXPIRY_MINUTES . ' minutes'));

        $this->db->insert('mobile_otp_sessions', [
            'session_token' => $sessionToken,
            'user_id'       => $user->user_id,
            'country_code'  => $countryCode,
            'mobile_number' => $mobileNumber,
            'otp_hash'      => password_hash($otp, PASSWORD_BCRYPT),
            'purpose'       => $purpose,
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

        $payload = $this->buildDispatchResponse($sessionToken, $otp);
        $payload['masked_mobile'] = $this->maskMobileForDisplay($countryCode, $mobileNumber);

        $message = $purpose === self::PURPOSE_PASSWORD_RESET
            ? 'OTP has been sent to your registered mobile number.'
            : 'OTP has been sent to your mobile number.';

        return $this->result(true, 200, $message, $payload);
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

        $isMfaSession = $this->isMfaPurpose($session->purpose);

        //@kiran@18082026#mobileOtpLogin - Block resend if company disabled OTP login (login purpose only)
        if (!$isMfaSession
            && !$this->isPasswordResetPurpose($session->purpose)
            && !empty($session->user_id)) {
            $sessionUser = $this->db->select('company_id')
                ->from('users')
                ->where('user_id', $session->user_id)
                ->limit(1)
                ->get()
                ->row();
            if (!$sessionUser || !$this->isCompanyMobileOtpLoginEnabled($sessionUser->company_id)) {
                return $this->result(false, 403, 'Login with mobile number is not enabled for your account. Please contact your IT Support team for assistance.');
            }
        }

        if ($isMfaSession) {
            if ($session->resend_count >= self::MFA_MAX_RESENDS) {
                return $this->result(false, 429, 'You have reached the maximum number of OTP requests. Please sign in again.');
            }

            $cooldownRemaining = $this->getResendCooldownRemainingSeconds($session);
            if ($cooldownRemaining > 0) {
                return $this->result(false, 429, 'Please wait ' . $cooldownRemaining . ' second' . ($cooldownRemaining === 1 ? '' : 's') . ' before requesting another OTP.', [
                    'retry_after' => $cooldownRemaining,
                ]);
            }
        }

        //@kiran@06082026#mobileOtpLogin - Do not resend while attempt-lockout is active
        $lockoutRemaining = $this->getAttemptLockoutRemainingSeconds($session);
        if ($lockoutRemaining > 0) {
            return $this->lockoutResult($lockoutRemaining);
        }

        if ($this->isMobileRateLimited($session->mobile_number)) {
            return $this->result(false, 429, 'Too many OTP requests for this mobile number. Please try again after some time.');
        }

        if ($this->isIpRateLimited($ipAddress)) {
            return $this->result(false, 429, 'Too many OTP requests from this network. Please try again after some time.');
        }

        $otp       = $this->generateOtpCode();
        $expiresAt = date('Y-m-d H:i:s', strtotime('+' . self::OTP_EXPIRY_MINUTES . ' minutes'));

        //@kiran@14082026#mobileOtpLogin - Keep attempts across normal resends; reset only after lockout window ends
        $hadHitMaxAttempts = ((int) $session->is_locked === 1
            || (int) $session->attempts >= (int) $session->max_attempts);

        $updateData = [
            'otp_hash'     => password_hash($otp, PASSWORD_BCRYPT),
            'is_locked'    => 0,
            'resend_count' => $session->resend_count + 1,
            'expires_at'   => $expiresAt,
            'ip_address'   => $ipAddress,
            'device_type'  => $this->normalizeDeviceType($params['device_type'] ?? null) ?: $session->device_type,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];
        if ($hadHitMaxAttempts) {
            $updateData['attempts'] = 0;
        }

        $this->db->where('id', $session->id)->update('mobile_otp_sessions', $updateData);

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

        //@kiran@25082026#mobileMfaOtp - Per-IP ceiling on verify attempts (same budget as legacy api/v4/verify_otp).
        $ipAddress = (string) ($params['ip_address'] ?? $this->input->ip_address());
        $this->load->helper('throttle');
        if (!strict_ratelimit('otp_verify_ip_' . $ipAddress, self::VERIFY_PER_IP_LIMIT, self::VERIFY_PER_IP_WINDOW)) {
            return $this->result(false, 429, 'Too many verification attempts. Please try again later.');
        }

        $session = $this->getSessionByToken($sessionToken);
        if (!$session || $session->invalidated_at) {
            return $this->result(false, 401, 'Invalid or expired OTP session. Please request a new OTP.');
        }

        if ($session->is_verified) {
            return $this->result(false, 401, 'This OTP has already been used. Please request a new OTP.');
        }

        //@kiran@06082026#mobileOtpLogin - Locked after max wrong attempts; block verify/resend for OTP_LOCKOUT_MINUTES
        $lockoutRemaining = $this->getAttemptLockoutRemainingSeconds($session);
        if ($lockoutRemaining > 0) {
            return $this->lockoutResult($lockoutRemaining);
        }

        // Lockout window ended — clear stale lock so verify can proceed if OTP still valid
        if ((int) $session->is_locked === 1 || (int) $session->attempts >= (int) $session->max_attempts) {
            return $this->result(false, 429, 'Too many incorrect attempts. Please request a new OTP.');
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
                return $this->lockoutResult(self::OTP_LOCKOUT_MINUTES * 60);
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

        if (!empty($session->user_id)) {
            $this->markMobileAsVerified((int) $session->user_id);
        }

        if (!$session->user_id) {
            // Ownership of the number is now proven, so it's safe to say no account exists.
            return $this->result(false, 404, 'No account found for this mobile number.');
        }

        $user = $this->db->select('user_id, firstname, lastname, email, user_avatar, user_type, mobile_number, company_id, user_role, selected_module_id, site_id, Authorization, is_new_password, group_id, password_updated_at, created_at, failed_attempts, last_failed_login, enable_mfa, enable_password, enable_sso, theme_type')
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

        if ($this->isMfaPurpose($session->purpose)) {
            return $this->completeMfaVerification($user, $session, $params);
        }

        if ($this->isPasswordResetPurpose($session->purpose)) {
            return $this->completePasswordResetVerification($user);
        }

        //@kiran@18082026#mobileOtpLogin - Re-check company flag in case it was disabled mid-session
        if (!$this->isCompanyMobileOtpLoginEnabled($user->company_id)) {
            return $this->result(false, 403, 'Login with mobile number is not enabled for your account. Please contact your IT Support team for assistance.');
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

        //@kiran@24072026#mobileOtpLogin - Same login payload shape as api/v1/login (Root + data)
        $loginPayload = $this->buildAppLoginPayload($user, $token, $params['device_type'] ?? null);

        //@kiran@14082026#mobileOtpLogin - Mobile OTP already authenticates; skip MFA / password screens
        $loginPayload['enable_mfa'] = '0';
        $loginPayload['enable_password'] = '0';
        $loginPayload['is_new_password'] = '0';
        $loginPayload['is_reset_password'] = '0';

        if ($user->is_companyselect_screen) {
            // Same session bootstrap admin/login/UserLoginController::loginAction() uses
            // before sending a browser to the company-selection screen.
            $this->session->set_userdata('login_email_id', $user->email);
            $this->session->set_userdata('login_user_id', $user->user_id);
            $this->session->set_userdata('is_sociallogin', 'mobile');

            $loginPayload['is_companyselect_screen'] = 1;
            $loginPayload['redirect_url'] = site_url('admin/user/outlook/OutlookLoginController/selectCompany');

            return $this->result(true, 200, 'OTP verified successfully.', $loginPayload);
        }

        // Setting type=otp makes process_login() RETURN a redirect URL (while still
        // establishing the web session cookie for browser clients) instead of issuing
        // an HTTP redirect itself — the same contract the existing email-OTP flow relies
        // on. Native apps ignore redirect_url and just use the Authorization token above.
        // Password expiry / MFA screens are intentionally skipped for mobile OTP login.
        $user->type = 'otp';
        $redirectUrl = $this->User->process_login($user);
        $loginPayload['redirect_url'] = $redirectUrl;

        return $this->result(true, 200, 'OTP verified successfully.', $loginPayload);
    }

    /**
     * Finish MFA after a correct OTP: activate the deferred JWT and establish the session.
     * Root is a post-auth user payload — no MFA or company-select gates.
     */
    private function completeMfaVerification($user, $session, array $params)
    {
        $pendingToken = !empty($session->pending_token) ? $session->pending_token : null;
        $deviceType   = trim((string) ($params['device_type'] ?? ''));
        $isNative     = $this->User->isNativeAppClient($deviceType);
        $loginMessage = 'Login Successfully.';

        $user->type        = 'otp';
        $user->device_type = $deviceType;

        //@kiran@25082026#forcedPasswordReset - Web: password screen before session or active JWT
        if (!$isNative) {
            $mandatoryUrl = $this->User->redirectWebToMandatoryPasswordIfRequired($user);
            if (is_string($mandatoryUrl)) {
                $root = $this->buildLoginSuccessRoot($user, $deviceType, ['redirect_url' => $mandatoryUrl]);
                return $this->result(true, 200, $loginMessage, $root);
            }
            if ($mandatoryUrl === true) {
                return $this->result(true, 200, $loginMessage, []);
            }

            $ninetyDayUrl = $this->User->redirectWebTo90DayPasswordIfRequired($user);
            if (is_string($ninetyDayUrl)) {
                $root = $this->buildLoginSuccessRoot($user, $deviceType, ['redirect_url' => $ninetyDayUrl]);
                return $this->result(true, 200, $loginMessage, $root);
            }
            if ($ninetyDayUrl === true) {
                return $this->result(true, 200, $loginMessage, []);
            }
        }

        if ($pendingToken) {
            $this->User->activatePendingToken($user->user_id, $pendingToken);
            $user->Authorization = $pendingToken;
        } else {
            $token = $this->User->saveGenerateJwtToken([
                'user_id'    => $user->user_id,
                'email'      => $user->email,
                'timestamp'  => now(),
                'company_id' => $user->company_id,
            ]);
            $user->Authorization = $token;
        }

        $this->saveDeviceToken($user->user_id, $params['device_type'] ?? null, $params['device_token'] ?? null);
        $this->resetLoginAttemptsAfterSuccess($user, $params);

        $extras = [];
        if (!$isNative) {
            $redirectUrl = $this->User->process_login($user);
            $extras['redirect_url'] = preg_replace(
                '#^(' . preg_quote(site_url(), '#') . ')+#',
                site_url(),
                $redirectUrl
            );
        }

        $root = $this->buildLoginSuccessRoot($user, $deviceType, $extras);

        return $this->result(true, 200, $loginMessage, $root);
    }

    /**
     * Root payload for POST /api/v1/auth/otp/verify after MFA succeeds.
     * Omits pre-auth gates (MFA, company-select) that login returns before OTP.
     */
    private function buildLoginSuccessRoot($user, $deviceType, array $extras = [])
    {
        $user          = (object) $user;
        $deviceType    = trim((string) $deviceType);
        $authorization = $user->Authorization ?? null;

        $root = $this->User->getLoginDataById((int) ($user->user_id ?? 0));
        if (!$root) {
            $root = $user;
        }

        if ($authorization) {
            $root->Authorization = $authorization;
        }

        $root->company_base_url = '';
        $root->company_logo_url = '';
        $root->company_name     = '';

        if (!empty($root->company_id)) {
            $this->load->model('Sitefunction');
            $companyData = $this->Sitefunction->getIdWiseData('companies', 'company_id', $root->company_id);
            if ($companyData) {
                $root->company_base_url = $companyData->company_base_url ?? '';
                $root->company_name     = $companyData->company_name ?? '';
                if (!empty($companyData->company_logo) && file_exists('uploads/company_logos/' . $companyData->company_logo)) {
                    $root->company_logo_url = site_url() . 'uploads/company_logos/' . $companyData->company_logo;
                }
            }
        }

        unset($root->password);

        $this->load->model('ModuleModel');
        $root->selected_module_detail = strtolower($deviceType) === 'iphone' ? (object) [] : null;
        if (!empty($root->selected_module_id)) {
            $moduleRow = $this->Sitefunction->fetchData(
                'modules',
                ['module_id' => $root->selected_module_id, 'deleted_at' => '0000-00-00 00:00:00'],
                'module_id,module_name,module_type,selected_tab_id,selected_page_id'
            )[0] ?? (strtolower($deviceType) === 'iphone' ? (object) [] : null);

            if ($moduleRow) {
                $moduleRow->app_labels = $this->ModuleModel->getModuleLabel($root->selected_module_id);
                $root->selected_module_detail = $moduleRow;
            }
        }

        if (!empty($root->enable_password) && (int) $root->enable_password === 1) {
            $encryptUserId = $this->User->checkPasswordChange($root);
            if ($encryptUserId) {
                $root->is_new_password      = '1';
                $root->is_new_password_Msg  = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
            }
        }

        if ($this->User->isNativeAppClient($deviceType)) {
            $root = $this->User->applyNativePasswordResetFlags($root);
        } else {
            $root = $this->User->refreshPasswordResetFlags($root);
        }

        if (!empty($root->is_new_password) && (int) $root->is_new_password === 1 && empty($root->is_new_password_Msg)) {
            $root->is_new_password_Msg = 'Your password has been expired. Kindly change your password to access your acount.';
        }

        unset($root->type, $root->device_type);

        foreach ($extras as $key => $value) {
            $root->$key = $value;
        }

        return $this->stripPostMfaVerifyRoot($root);
    }

    /**
     * MFA is complete — do not re-expose login-time gates or OTP handles in verify response.
     */
    private function stripPostMfaVerifyRoot($root)
    {
        $root = (object) $root;

        $root->enable_mfa              = '0';
        $root->is_companyselect_screen = 0;

        foreach ([
            'dataValue',
            'email_encrypted',
            'masked_mobile',
            'otp_session_token',
            'newstatus',
            'mfa_otp_error',
        ] as $field) {
            unset($root->$field);
        }

        return $root;
    }

    private function resetLoginAttemptsAfterSuccess($user, array $params)
    {
        $email = trim((string) ($user->email ?? ''));
        if ($email === '') {
            return;
        }

        $this->load->model(['Sitefunction', 'LoginAttemptModel']);
        $ipAddress = trim((string) ($params['ip_address'] ?? $this->input->ip_address()));
        $sessions  = $this->Sitefunction->fetchData('failed_login_attempts', [
            'ip_address' => $ipAddress,
            'email'      => $email,
        ]);

        if (!empty($sessions[0]->id)) {
            $this->LoginAttemptModel->reset_failed_attempts($sessions[0]->id);
        }
    }

    /**
     * Build the same user/company payload apps already consume from POST /api/v1/login.
     *
     * @kiran@24072026#mobileOtpLogin
     */
    private function buildAppLoginPayload($user, $token, $deviceType = null)
    {
        $deviceType = strtolower(trim((string) $deviceType));
        $companyData = null;
        $companyBaseUrl = '';
        $companyLogoUrl = '';
        $companyName = '';

        if (!empty($user->company_id)) {
            $companyData = $this->Sitefunction->getIdWiseData('companies', 'company_id', $user->company_id);
            if ($companyData) {
                $companyBaseUrl = $companyData->company_base_url ?? '';
                $companyName = $companyData->company_name ?? '';
                if (!empty($companyData->company_logo) && file_exists('uploads/company_logos/' . $companyData->company_logo)) {
                    $companyLogoUrl = site_url() . 'uploads/company_logos/' . $companyData->company_logo;
                }
            }
        }

        $selectedModuleDetail = ($deviceType === 'iphone') ? (object) [] : (object) [];
        if (!empty($user->selected_module_id)) {
            $moduleRow = $this->Sitefunction->fetchData(
                'modules',
                ['module_id' => $user->selected_module_id, 'deleted_at' => '0000-00-00 00:00:00'],
                'module_id,module_name,module_type,selected_tab_id,selected_page_id'
            )[0] ?? null;

            if ($moduleRow) {
                $moduleRow->app_labels = $this->ModuleModel->getModuleLabel($user->selected_module_id);
                $selectedModuleDetail = $moduleRow;
            }
        }

        $userAvatar = !empty($user->user_avatar)
            ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'profile_pic/' . $user->user_avatar
            : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . 'user_avatar_default.png';

        return [
            'Authorization'           => (string) $token,
            'company_base_url'        => (string) $companyBaseUrl,
            'company_id'              => (string) (isset($user->company_id) ? (int) $user->company_id : 0),
            'company_logo_url'        => (string) $companyLogoUrl,
            'company_name'            => (string) $companyName,
            'created_at'              => $user->created_at !== null ? (string) $user->created_at : null,
            'email'                   => $user->email !== null ? (string) $user->email : null,
            'enable_mfa'              => (string) (isset($user->enable_mfa) ? (int) $user->enable_mfa : 0),
            'enable_password'         => (string) (isset($user->enable_password) ? (int) $user->enable_password : 0),
            'enable_sso'              => (string) (isset($user->enable_sso) ? (int) $user->enable_sso : 0),
            'failed_attempts'         => (string) (isset($user->failed_attempts) ? (int) $user->failed_attempts : 0),
            'firstname'               => $user->firstname !== null ? (string) $user->firstname : null,
            'group_id'                => $user->group_id !== null && $user->group_id !== '' ? (string) $user->group_id : null,
            'is_companyselect_screen' => isset($user->is_companyselect_screen) ? (int) $user->is_companyselect_screen : 0,
            'is_new_password'         => (string) (isset($user->is_new_password) ? (int) $user->is_new_password : 0),
            'last_failed_login'       => $user->last_failed_login !== null ? (string) $user->last_failed_login : null,
            'lastname'                => $user->lastname !== null ? (string) $user->lastname : null,
            'mobile_number'           => $user->mobile_number !== null ? (string) $user->mobile_number : null,
            'password_updated_at'     => $user->password_updated_at !== null ? (string) $user->password_updated_at : null,
            'selected_module_detail'  => $selectedModuleDetail,
            'selected_module_id'      => (string) (isset($user->selected_module_id) ? (int) $user->selected_module_id : 0),
            'site_id'                 => (string) (isset($user->site_id) ? (int) $user->site_id : 0),
            //@mitesh@19092026#ForceThemeType2
            'theme_type'              => (string) $this->User->ensureThemeTypeIsNewUi($user),
            'user_avatar'             => (string) $userAvatar,
            'user_id'                 => (string) (isset($user->user_id) ? (int) $user->user_id : 0),
            'user_role'               => (string) (isset($user->user_role) ? (int) $user->user_role : 0),
            'user_type'               => $user->user_type !== null ? (string) $user->user_type : null,
        ];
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

        //@kiran@27072026#mobileOtpLogin - Length rules shared via custom_helper
        $mobileValidation = validate_mobile_number($countryCode, $mobileNumber, [
            'required' => true,
            'require_country_code' => true,
        ]);

        return $mobileValidation === true ? null : $mobileValidation;
    }

    private function normalizeMobile($mobileNumber)
    {
        return normalize_mobile_number($mobileNumber);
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

    /**
     * Remaining lockout seconds for an attempt-locked session (not invalidated).
     * Uses updated_at as the lock start time. Only is_locked=1 counts as lockout
     * (attempts alone must not restart the timer after a post-lockout resend).
     */
    private function getAttemptLockoutRemainingSeconds($session)
    {
        if (!$session) {
            return 0;
        }

        $isAttemptLocked = ((int) $session->is_locked === 1) && empty($session->invalidated_at);

        if (!$isAttemptLocked) {
            return 0;
        }

        $lockedAt = !empty($session->updated_at) ? strtotime($session->updated_at) : strtotime($session->created_at);
        if (!$lockedAt) {
            return 0;
        }

        $unlockAt = $lockedAt + (self::OTP_LOCKOUT_MINUTES * 60);
        $remaining = $unlockAt - time();

        return $remaining > 0 ? $remaining : 0;
    }

    private function getAttemptLockoutRemainingSecondsForMobile($mobileNumber, $purpose = null)
    {
        $this->db->select('id, attempts, max_attempts, is_locked, invalidated_at, updated_at, created_at, purpose')
            ->from('mobile_otp_sessions')
            ->where('mobile_number', $mobileNumber)
            ->where('is_verified', 0)
            ->where('invalidated_at IS NULL', null, false)
            ->where('is_locked', 1);

        if ($purpose !== null) {
            $this->db->where('purpose', $purpose);
        }

        $session = $this->db->order_by('updated_at', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        return $this->getAttemptLockoutRemainingSeconds($session);
    }

    private function lockoutResult($remainingSeconds)
    {
        $remainingSeconds = max(1, (int) $remainingSeconds);
        $minutes = (int) ceil($remainingSeconds / 60);
        $message = $minutes <= 1
            ? 'Too many incorrect attempts. Please try again after 1 minute.'
            : "Too many incorrect attempts. Please try again after {$minutes} minutes.";

        return $this->result(false, 429, $message, [
            'lockout_seconds' => $remainingSeconds,
            'lockout_minutes' => self::OTP_LOCKOUT_MINUTES,
        ]);
    }

    private function invalidateActiveSessions($mobileNumber, $purpose = null)
    {
        $this->db->where('mobile_number', $mobileNumber)
            ->where('is_verified', 0)
            ->where('is_locked', 0)
            ->where('expires_at >', date('Y-m-d H:i:s'));

        if ($purpose !== null) {
            $this->db->where('purpose', $purpose);
        }

        $this->db->update('mobile_otp_sessions', [
                'is_locked'       => 1,
                'invalidated_at'  => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ]);
    }

    private function invalidateActiveMfaSessionsForUser($userId)
    {
        $this->db->where('user_id', (int) $userId)
            ->where('purpose', self::PURPOSE_MFA)
            ->where('is_verified', 0)
            ->where('is_locked', 0)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->update('mobile_otp_sessions', [
                'is_locked'      => 1,
                'invalidated_at' => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ]);
    }

    private function getMfaEligibleUser($userId)
    {
        return $this->db->select('user_id, firstname, lastname, email, mobile_number, country_code, company_id, enable_mfa, enable_password, password_updated_at, created_at')
            ->from('users')
            ->where('user_id', (int) $userId)
            ->where('user_status', 0)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->where('enable_mfa', 1)
            ->limit(1)
            ->get()
            ->row();
    }

    private function resolveUserCountryCode($user)
    {
        $countryCode = trim((string) ($user->country_code ?? ''));
        return $countryCode !== '' ? $countryCode : '+91';
    }

    private function isMfaPurpose($purpose)
    {
        return trim((string) $purpose) === self::PURPOSE_MFA;
    }

    private function isPasswordResetPurpose($purpose)
    {
        return trim((string) $purpose) === self::PURPOSE_PASSWORD_RESET;
    }

    private function normalizeSendPurpose($purpose)
    {
        $purpose = trim((string) $purpose);
        if ($purpose === self::PURPOSE_PASSWORD_RESET) {
            return self::PURPOSE_PASSWORD_RESET;
        }

        return self::PURPOSE_LOGIN;
    }

    /**
     * POST /api/v1/auth/reset-password
     * Complete forgot-password (email link or mobile OTP) using reset_token.
     */
    public function resetPasswordWithToken(array $params)
    {
        $this->load->helper('throttle');
        $this->load->model(['Sitefunction', 'ActivityLogModel']);

        $token           = trim((string) ($params['token'] ?? ''));
        $password        = (string) ($params['password'] ?? '');
        $confirmPassword = (string) ($params['confirm_password'] ?? $params['confirmpassword'] ?? '');
        $ipAddress       = (string) ($params['ip_address'] ?? $this->input->ip_address());

        if ($token === '' || $password === '' || $confirmPassword === '') {
            return $this->result(false, 400, 'Token, password, and confirm password are required.');
        }

        if (!strict_ratelimit('reset_pwd_ip_' . $ipAddress, self::RESET_PWD_IP_LIMIT, self::RESET_PWD_IP_WINDOW)) {
            return $this->result(false, 429, 'Too many attempts. Please try again later.');
        }

        if ($password !== $confirmPassword) {
            return $this->result(false, 422, 'New password and confirm password do not match.');
        }

        $validation = validate_password($password);
        if ($validation !== true) {
            return $this->result(false, 422, $validation);
        }

        $user = $this->db->select('user_id, password, email')
            ->from('users')
            ->where('reset_token', $token)
            ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->limit(1)
            ->get()
            ->row();

        if (!$user) {
            return $this->result(false, 410, 'This reset link has expired or already been used.');
        }

        if ($this->Sitefunction->verifyPassword($password, $user->password)) {
            return $this->result(false, 422, 'The new password cannot be the same as your old password.');
        }

        $passwordData = [
            'user_id'     => $user->user_id,
            'password'    => $password,
            'oldPassword' => $user->password,
        ];
        if ($this->Sitefunction->verifyPasswordHistory($passwordData) == false) {
            return $this->result(false, 422, 'You cannot use your previous 5 passwords. Please try a different one.');
        }

        $newPasswordHash = $this->Sitefunction->hashPassword($password);

        $this->db->where('email', $user->email)->update('users', [
            'password'            => $newPasswordHash,
            'password_updated_at' => date('Y-m-d H:i:s'),
            'reset_token'         => null,
            'reset_token_expiry'  => null,
            'is_reset_password'   => 0,
            'is_new_password'     => 0,
            'Authorization'       => null,
        ]);

        $this->ActivityLogModel->log_activity([
            'action'          => 'Update',
            'table_name'      => 'users',
            'table_id'        => $user->user_id,
            'user_id'         => $user->user_id,
            'log_type'        => 'user_password_change',
            'additional_data' => 'Password has been changed, User id is ' . $user->user_id,
            'existing_entry'  => null,
        ]);

        return $this->result(
            true,
            200,
            'Your password has been changed successfully. Please log in with your new password.'
        );
    }

    /**
     * After OTP proof for forgot-password: mint the same reset token used by the email link flow.
     * @kiran@26082026#forgotPwdFlag - Do not set is_reset_password here; reset_token + expiry gate the flow.
     */
    private function completePasswordResetVerification($user)
    {
        $token = bin2hex(random_bytes(32));

        $this->db->where('user_id', $user->user_id)->update('users', [
            'reset_token'        => $token,
            'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
        ]);

        return $this->result(true, 200, 'OTP verified successfully.', [
            'token'        => $token,
            'redirect_url' => site_url('user/resetpassword?token=' . $token),
        ]);
    }

    private function getResendCooldownRemainingSeconds($session)
    {
        if (!$session || empty($session->updated_at)) {
            return 0;
        }

        $elapsed = time() - strtotime($session->updated_at);
        $remaining = self::OTP_RESEND_COOLDOWN_SECONDS - $elapsed;

        return $remaining > 0 ? $remaining : 0;
    }

    /**
     * True when the user's mobile was verified via OTP (login, MFA, or password reset).
     */
    public function isMobileVerifiedViaOtpLogin($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return false;
        }

        if ($this->db->field_exists('is_mobile_verified', 'users')) {
            $row = $this->db->select('is_mobile_verified')
                ->from('users')
                ->where('user_id', $userId)
                ->limit(1)
                ->get()
                ->row();

            if ($row && (int) $row->is_mobile_verified === 1) {
                return true;
            }else{
                return false;
            }
        }

        if (!$this->db->table_exists('mobile_otp_sessions')) {
            return false;
        }

        return $this->db
            ->from('mobile_otp_sessions')
            ->where('user_id', $userId)
            ->where('is_verified', 1)
            ->where_in('purpose', [
                self::PURPOSE_LOGIN,
                self::PURPOSE_MFA,
                self::PURPOSE_PASSWORD_RESET,
            ])
            ->limit(1)
            ->count_all_results() > 0;
    }

    /**
     * Persist mobile verification on the user row after any successful OTP verify.
     */
    private function markMobileAsVerified($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0 || !$this->db->field_exists('is_mobile_verified', 'users')) {
            return;
        }

        $this->db->where('user_id', $userId)->update('users', [
            'is_mobile_verified' => 1,
            'updated_at'         => date('Y-m-d H:i:s'),
        ]);
    }

    public function getMaskedMobileForUser($user)
    {
        if (!$user || empty($user->mobile_number)) {
            return '';
        }

        $countryCode = trim((string) ($user->country_code ?? ''));
        if ($countryCode === '') {
            $countryCode = '+91';
        }

        return $this->maskMobileForDisplay($countryCode, $user->mobile_number);
    }

    public function maskMobileForDisplay($countryCode, $mobileNumber)
    {
        $digits = preg_replace('/\D/', '', (string) $mobileNumber);
        if (strlen($digits) <= 4) {
            return trim($countryCode . ' ' . $digits);
        }

        $first = substr($digits, 0, 2);
        $last  = substr($digits, -2);
        $masked = $first . str_repeat('•', max(strlen($digits) - 4, 0)) . $last;

        return trim($countryCode . ' ' . (strlen($masked) > 5 ? substr($masked, 0, 5) . ' ' . substr($masked, 5) : $masked));
    }

    /**
     * Find an active user by mobile number and country dial code.
     * Legacy users with empty/NULL country_code are treated as +91.
     */
    private function findActiveUserByMobile($mobileNumber, $countryCode = null)
    {
        $countryCode = trim((string) $countryCode);

        $this->db->select('user_id, firstname, lastname, email, mobile_number, company_id, country_code');
        $this->db->from('users');
        $this->db->where('mobile_number', $mobileNumber);
        $this->db->where('user_status', 0);
        $this->db->where('deleted_at', DELETED_AT_DEFAULT_VAL);

        if ($countryCode !== '') {
            $this->db->group_start();
            $this->db->where('country_code', $countryCode);
            // Legacy rows without country_code are treated as India (+91)
            if ($countryCode === '+91') {
                $this->db->or_where('country_code', '');
                $this->db->or_where('country_code IS NULL', null, false);
            }
            $this->db->group_end();
        }

        return $this->db->limit(1)->get()->row();
    }

    //@kiran@18082026#mobileOtpLogin - companies.is_mobile_otp_login must be 1 (default 0 = off)
    private function isCompanyMobileOtpLoginEnabled($companyId)
    {
        $companyId = (int) $companyId;
        if ($companyId <= 0) {
            return false;
        }

        if (!$this->db->field_exists('is_mobile_otp_login', 'companies')) {
            return false;
        }

        $row = $this->db->select('is_mobile_otp_login')
            ->from('companies')
            ->where('company_id', $companyId)
            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
            ->limit(1)
            ->get()
            ->row();

        return $row && (int) $row->is_mobile_otp_login === 1;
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

        $this->config->load('integrations', true);
        $authKey = $this->config->item('sms_rest_api_auth_key', 'integrations');
        $authToken = $this->config->item('sms_rest_api_auth_token', 'integrations');
        $authorization = base64_encode($authKey . ':' . $authToken);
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
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());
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

        //@kiran@24072026#mobileOtpLogin - All OTP API success payloads use Root (same as api/v1/login)
        if ($data !== null) {
            $body['Root'] = $data;
        }

        return ['http_code' => $httpCode, 'body' => $body];
    }
}
