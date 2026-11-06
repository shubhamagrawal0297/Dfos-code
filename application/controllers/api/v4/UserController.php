<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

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

    /**
     * Maximum wrong OTP entries allowed against a single login challenge.
     * Not reset by a resend, so the cap holds for the life of the challenge.
     */
    const MAX_OTP_ATTEMPTS = 5;

    //@kiran@21082026#mfaRateLimit - OTP issue/verify budgets
    /** Minimum gap between two OTP sends on the same challenge. */
    const RESEND_COOLDOWN_SECONDS = 60;
    /** Total resends allowed per challenge, on top of the initial send. */
    const MAX_OTP_RESENDS = 3;
    /** Per-IP resend budget, so one host cannot mail-bomb across many challenges. */
    const RESEND_PER_IP_LIMIT = 10;
    const RESEND_PER_IP_WINDOW = 600;   // 10 minutes
    /** Per-IP verify budget, independent of the per-challenge attempt cap. */
    const VERIFY_PER_IP_LIMIT = 20;
    const VERIFY_PER_IP_WINDOW = 300;   // 5 minutes

    public function resend_otp_post()
    {
        //@kiran@21082026#mfaChallenge - `email_encrypted` now carries the opaque challenge handle
        //rather than an AES blob of the address. The parameter name is unchanged so existing
        //Android/iOS builds keep working; they only ever echo back what login returned.
        //An OTP can therefore only be sent to someone who has already passed the password check.
        $challenge_token = $this->input->post('email_encrypted');
        $challenge = $this->User->getMfaChallenge($challenge_token);

        if (!$challenge) {
            $this->response(array(
                'status' => 'error',
                'message' => 'Your verification session has expired. Please sign in again.',
                'Root' => array(),
            ), 200);
        }

        //@kiran@21082026#mfaRateLimit
        //A NULL otp_sent_at means this is the first send, which arrives over the internal
        //cURL call from api/v1/login - i.e. from the server's own IP. Only genuine resends
        //(from a browser or the app) are cooled down and counted, otherwise a per-IP budget
        //would throttle every user's initial OTP against the one server address.
        $is_resend = !empty($challenge->otp_sent_at);

        if ($is_resend) {
            $elapsed = time() - strtotime($challenge->otp_sent_at);

            if ($elapsed < self::RESEND_COOLDOWN_SECONDS) {
                $wait = self::RESEND_COOLDOWN_SECONDS - $elapsed;
                $this->response(array(
                    'status' => 'error',
                    'message' => 'Please wait ' . $wait . ' second' . ($wait == 1 ? '' : 's') . ' before requesting another OTP.',
                    'retry_after' => $wait,
                    'Root' => array(),
                ), 200);
            }

            if ($challenge->resend_count >= self::MAX_OTP_RESENDS) {
                $this->response(array(
                    'status' => 'error',
                    'message' => 'You have reached the maximum number of OTP requests. Please sign in again.',
                    'Root' => array(),
                ), 200);
            }

            if (!strict_ratelimit('mfa_resend_ip_' . $this->input->ip_address(), self::RESEND_PER_IP_LIMIT, self::RESEND_PER_IP_WINDOW)) {
                $this->response(array(
                    'status' => 'error',
                    'message' => 'Too many OTP requests. Please try again later.',
                    'Root' => array(),
                ), 200);
            }
        }

        // Identity is read from the database, never from the request.
        $user = $this->User->getLoginDataById($challenge->user_id);

        if ($user) {
            $this->generate_and_send_otp($challenge, $user->email, $is_resend);

            $this->response(array('status' => 'success', 'message' => 'An OTP has been sent to your registered email ID.', 'Root' => $user->email), 200);
        } else {
            $this->response(array('status' => 'error', 'message' => 'User not found.'), 404);
        }
    }

    public function verify_otp_post()
    {
        //@kiran@21082026#mfaChallenge - Rewritten so the session is built from the database rather than
        //from a client-supplied blob. `userEmail` and `dataValue` keep their names and are still both
        //accepted, so existing Android/iOS builds need no change; they now carry the opaque challenge
        //handle that login returned instead of AES-encrypted user data.
        $otp = trim((string) $this->input->post('otp'));
        $challenge_token = $this->input->post('dataValue') ?: $this->input->post('userEmail');

        if (!$challenge_token || !$otp) {
            $this->response(array('status' => 'error', 'message' => 'Please complete all fields.', 'Root' => array()), 200);
        }

        //@kiran@21082026#mfaRateLimit - Per-IP ceiling on top of the per-challenge attempt cap.
        //The per-challenge cap alone can be sidestepped by cycling through fresh challenges;
        //this bounds total guesses from one host. Unlike verify, this endpoint is always called
        //directly by the browser or app, so ip_address() is the real client here.
        if (!strict_ratelimit('mfa_verify_ip_' . $this->input->ip_address(), self::VERIFY_PER_IP_LIMIT, self::VERIFY_PER_IP_WINDOW)) {
            $this->response(array(
                'status' => 'error',
                'message' => 'Too many verification attempts. Please try again later.',
                'Root' => array(),
            ), 200);
        }

        $challenge = $this->User->getMfaChallenge($challenge_token);

        if (!$challenge) {
            // Unknown, already-used or malformed handle - all indistinguishable to the caller.
            $this->response(array('status' => 'error', 'message' => 'Your verification session has expired. Please sign in again.'), 200);
        }

        // Bounded guessing: burn the challenge rather than allow unlimited tries.
        if ($challenge->attempts >= self::MAX_OTP_ATTEMPTS) {
            $this->User->consumeMfaChallenge($challenge->id);
            $this->response(array('status' => 'error', 'message' => 'Too many incorrect attempts. Please sign in again to request a new OTP.'), 200);
        }

        $this->User->incrementMfaAttempts($challenge->id);

        // Constant-time compare against the stored hash; no plaintext OTP at rest.
        if (empty($challenge->otp_hash) || !hash_equals($challenge->otp_hash, hash('sha256', $otp))) {
            $this->response(array('status' => 'error', 'message' => 'Invalid OTP.'), 200);
        }

        if (date('Y-m-d H:i:s') > $challenge->expires_at) {
            $this->response(array('status' => 'error', 'message' => 'OTP has expired. Please request a new one.'), 200);
        }

        // The identity for the session - read from the database, with the same status
        // guards login_app() applies, so a disabled or soft-deleted row cannot log in.
        $login_data = $this->User->getLoginDataById($challenge->user_id);

        if (!$login_data) {
            $this->User->consumeMfaChallenge($challenge->id);
            $this->response(array('status' => 'error', 'message' => 'User not found.'), 200);
        }

        $device_type  = trim((string) $this->input->post('device_type'));
        $device_token = trim((string) $this->input->post('device_token'));
        $pending_token = $challenge->pending_token;

        // Single use: consumed before the session is built, so a replay finds nothing.
        $this->User->consumeMfaChallenge($challenge->id);

        $login_data->type        = 'otp';
        $login_data->device_type = $device_type;

        //@kiran@25082026#forcedPasswordReset - Web: password screen before session or active JWT
        if (!$this->User->isNativeAppClient($device_type)) {
            $mandatoryUrl = $this->User->redirectWebToMandatoryPasswordIfRequired($login_data);
            if (is_string($mandatoryUrl)) {
                $root = $this->buildOtpVerifyRoot($login_data, $mandatoryUrl);
                $this->response(array(
                    'status'       => 'success',
                    'message'      => 'OTP verified successfully.',
                    'redirect_url' => $mandatoryUrl,
                    'Root'         => $root,
                ), 200);
                return;
            }
            if ($mandatoryUrl === true) {
                return;
            }

            $ninetyDayUrl = $this->User->redirectWebTo90DayPasswordIfRequired($login_data);
            if (is_string($ninetyDayUrl)) {
                $root = $this->buildOtpVerifyRoot($login_data, $ninetyDayUrl);
                $this->response(array(
                    'status'       => 'success',
                    'message'      => 'OTP verified successfully.',
                    'redirect_url' => $ninetyDayUrl,
                    'Root'         => $root,
                ), 200);
                return;
            }
            if ($ninetyDayUrl === true) {
                return;
            }
        }

        // MFA is complete - only now does the JWT minted at login become usable.
        if ($pending_token) {
            $this->User->activatePendingToken($login_data->user_id, $pending_token);
            $login_data->Authorization = $pending_token;
        }

        $this->save_device_token($login_data->user_id, $device_type, $device_token);

        $redirect_url = $this->User->process_login($login_data);
        $site_url = site_url();
        // Remove duplicate occurrences of site_url in the URL
        $redirect_url = preg_replace("#^(" . preg_quote($site_url, '#') . ")+#", $site_url, $redirect_url);

        if ($this->User->isNativeAppClient($device_type)) {
            $login_data = $this->User->applyNativePasswordResetFlags($login_data);
        } else {
            $login_data = $this->User->refreshPasswordResetFlags($login_data);
        }

        $root = $this->buildOtpVerifyRoot($login_data, $redirect_url);

        $this->response(array(
            'status'        => 'success',
            'message'       => 'OTP verified successfully.',
            'redirect_url'  => $redirect_url,
            // Additive: lets a future app build take the token from here instead of from login.
            'Authorization' => $login_data->Authorization ?? '',
            'Root'          => $root,
        ), 200);
    }

    /**
     * Same shape as api/v1/login Root: user fields plus optional redirect_url.
     */
    private function buildOtpVerifyRoot($login_data, $redirect_url = null)
    {
        $login_data = $this->User->refreshPasswordResetFlags($login_data);

        if (!empty($login_data->company_id)) {
            $company_data = $this->Sitefunction->getIdWiseData('companies', 'company_id', $login_data->company_id);
            if ($company_data) {
                $login_data->company_base_url = $company_data->company_base_url ?? '';
                $login_data->company_name     = $company_data->company_name ?? '';
                $login_data->company_logo_url = '';
                if (!empty($company_data->company_logo) && file_exists('uploads/company_logos/' . $company_data->company_logo)) {
                    $login_data->company_logo_url = site_url() . 'uploads/company_logos/' . $company_data->company_logo;
                }
            }
        }

        if ($redirect_url !== null) {
            $login_data->redirect_url = $redirect_url;
        }

        return $login_data;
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
    //@kiran@21082026#mfaChallenge - now attaches the OTP to an existing challenge row instead of
    //inserting a free-standing one, uses a CSPRNG, and stores only a hash.
    private function generate_and_send_otp($challenge, $email, $is_resend = false)
    {
        // Generate a 6-digit OTP. random_int() is cryptographically secure; rand() was not.
        $otp = random_int(100000, 999999);

        // Set expiration time for 10 minutes from now
        $expiry_time = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Stored as a sha256 hash, so a database read does not disclose live OTPs.
        // Stamps otp_sent_at for the cooldown, and counts the send if it is a resend.
        $this->User->attachOtpToChallenge($challenge->id, $otp, $expiry_time, $is_resend);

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

    //     try {
    //         $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    //         $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    //         // Fetch data from POST request
    //         $first_name = isset($_POST['first_name']) ? $_POST['first_name'] : '';
    //         $last_name = isset($_POST['last_name']) ? $_POST['last_name'] : '';
    //         $email = isset($_POST['email']) ? $_POST['email'] : '';

    //         // Insert data into the table
    //         $sql = "INSERT INTO user_temp (first_name, last_name, email) VALUES (:first_name, :last_name, :email)";
    //         $stmt = $conn->prepare($sql);
    //         $stmt->bindParam(':first_name', $first_name);
    //         $stmt->bindParam(':last_name', $last_name);
    //         $stmt->bindParam(':email', $email);

    //         if ($stmt->execute()) {
    //             // Success response
    //             $response = [
    //                 'status' => true,
    //                 'message' => 'User inserted successfully!',
    //                 'user_id' => $conn->lastInsertId() // Return the inserted user ID
    //             ];
    //         } else {
    //             // Failure response
    //             $response = [
    //                 'status' => false,
    //                 'message' => 'Failed to insert user.'
    //             ];
    //         }
    //     } catch (PDOException $e) {
    //         // Error response
    //         $response = [
    //             'status' => false,
    //             'message' => 'Database error: ' . $e->getMessage()
    //         ];
    //     }

    //     // Return response as JSON
    //     header('Content-Type: application/json');
    //     echo json_encode($response);
    // }
    }
}
