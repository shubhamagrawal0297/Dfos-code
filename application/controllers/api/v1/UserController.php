<?php

if (! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class UserController extends REST_Controller
{

    protected $table_users = 'users';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->model('Sitefunction');
        $this->load->model('EmailModel');
        $this->load->model('ImageUpload');
        $this->load->model('ModuleModel');
        $this->load->model('LoginAttemptModel');
        $techfiles = array();
    }

    public function login_post_Backup25102024()
    {
        header("Access-Control-Allow-Origin: *");
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $is_admin = trim($this->input->post('is_admin'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $password != '') {
            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en, $is_admin);

            if ($res) {
                $res->company_base_url = "";

                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    if ($company_data != '' && $company_data->valid_till != '0000-00-00') {
                        if (strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)) {
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = array();
                            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);
                }

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if ($company_data->company_logo && file_exists('uploads/company_logos/' . $company_data->company_logo)) {
                    $res->company_logo_url = site_url() . "uploads/company_logos/" . $company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                $res->selected_module_detail = (object)array();
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (object)array();
                    $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                }

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp", "email", $email);

                $message = "Username or password does not match.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                } elseif ($res_temp != null && !$res) {
                    $message = "Your account is inactive";
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function login_post_Backup26112024_withoutSessionIdCode()
    {
        header("Access-Control-Allow-Origin: *");
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $is_admin = trim($this->input->post('is_admin'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $password != '') {
            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en, $is_admin);

            if ($res) {
                $res->company_base_url = "";

                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    if ($company_data != '' && $company_data->valid_till != '0000-00-00') {
                        if (strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)) {
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = array();
                            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);

                    //@gunjan@27092024 - Feature - User login 3 failed attempt lockout user for 10 minutes 
                    // Check if the user has been locked out due to failed attempts
                    if ($res->failed_attempts >= 4) {
                        $lockout_time = strtotime($res->last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                            $response_pass = (object)array();
                            $this->response(array('status' => 'error', 'message' => $message, 'Root' => $response_pass), 200);
                            return;
                        } else {
                            // Reset failed attempts after lockout time expires
                            $this->User->reset_failed_attempts($res->user_id);
                        }
                    }
                    //@end



                }

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if ($company_data->company_logo && file_exists('uploads/company_logos/' . $company_data->company_logo)) {
                    $res->company_logo_url = site_url() . "uploads/company_logos/" . $company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                $res->selected_module_detail = (object)array();
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (object)array();
                    $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                }

                // @gunjan@30092024 -  reset failed_attempts and last_failed_login column while login is successfull after 10 min or before 3 unsuccessfull attempt
                $this->User->reset_failed_attempts($res->user_id);
                //@end

                //@gunjan@14102024 - MFA feature
                //if ($res->enable_mfa == 1 && !$device_type) {
                if ($res->enable_mfa == 1) {

                    //@gunjan@29102024 - check 90 Days Password Update
                    if ($res->enable_password == 1) {
                        //@gunjan@26092024 - 90 days password Validation
                        $encrypt_user_id = $this->User->checkPasswordChange($res); //die;
                        if ($encrypt_user_id) { //echo "hello";die;
                            $res->is_new_password = "1";
                            $res->is_new_password_Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                        }
                    }
                    //@end

                    //@14112024encrypt email :
                    $encryptedEmailPayload = $this->User->encryptEmailsendOtp($res->email);
                    $res->email_encrypted = $encryptedEmailPayload;

                    // Convert $otp_userData to JSON format
                    $dataToEncrypt = json_encode($res);
                    $encryptedPayload = $this->User->encryptData($dataToEncrypt);
                    $res->dataValue = $encryptedPayload;

                    // Send OTP to user's email and redirect to OTP verification page
                    $params = array("user_id" => $res->user_id, 'email' => $encryptedEmailPayload);
                    //$params = array("user_id" => $res->user_id, 'email' => $res->email, 'password' => $password, 'is_admin' => $is_admin, 'device_type' => $device_type, 'device_token' => $device_token);
                    $url  = site_url() . "api/v4/send_otp";
                    $api_response = $this->Sitefunction->callAPI("POST", $url, $res, $this->Authorization, 'response'); //print_r($res);die;
                    $status = $api_response->status;
                    $message = $api_response->message;
                    if ($status == 'success') {
                        $newstatus = 'otp_success';
                    }
                    $this->response(array('status' => $status, 'newstatus' => $newstatus, 'message' => $message, 'Root' => $res), 200);
                    //$this->response(array('status'=>$status,'message'=>$message,'Root'=>$api_response->Root), 200);
                }
                //@end

                //@gunjan@29102024 - check 90 Days Password Update
                if ($res->enable_password == 1) {
                    //@gunjan@26092024 - 90 days password Validation
                    $encrypt_user_id = $this->User->checkPasswordChange($res); //die;
                    if ($encrypt_user_id) { //echo "hello";die;
                        $res->is_new_password = "1";
                        $res->is_new_password_Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                    }
                }
                //@end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp", "email", $email);

                // @gunjan@30092024 -  If the password is wrong, increment failed attempts
                // Check how many failed attempts the user has made
                $remaining_attempts = 4 - $res->failed_attempts - 1;
                if ($remaining_attempts >= 0) {
                    // If the password is wrong, increment failed attempts
                    $this->User->increment_failed_attempts($res->user_id);

                    if ($remaining_attempts > 0) {
                        $message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                    } else {
                        $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                    }
                } else {
                    //@gunjan@19112024 - Condition added after 3 failed attempts if user lockout for 10 minutes and after 10 mins if user enter wrong password again then 3 times countdown will be start again
                    $currentTime = date('Y-m-d H:i:s');
                    $lastFailedLoginWithBuffer = date('Y-m-d H:i:s', strtotime($res->last_failed_login . ' +10 minutes'));

                    if ($lastFailedLoginWithBuffer < $currentTime) {
                        $this->User->reset_failed_attempts($res->user_id);
                        $this->User->increment_failed_attempts($res->user_id);
                        $message = "Username or password does not match. You have 3 remaining attempt(s).";
                    } else {
                        $lockout_time = strtotime($res->last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                        } else {
                            // Reset failed attempts after lockout time expires
                            //$this->User->reset_failed_attempts($res->user_id);
                            $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutescc.";
                        }
                        //$message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                    }
                    //@end
                }
                //$message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                //@end

                //$message = "Username or password does not match.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                } elseif ($res_temp != null && !$res) {
                    $message = "Your account is inactive";
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function login_post()
    {
        header("Access-Control-Allow-Origin: *");
        // Use NULL coalescing operator to provide empty string as default
        $email = trim($this->input->post('email') ?? '');
        $password = trim($this->input->post('password') ?? '');
        $is_admin = trim($this->input->post('is_admin') ?? '');
        $device_type = trim($this->input->post('device_type') ?? '');
        $device_token = trim($this->input->post('device_token') ?? '');
        $ip_address = trim($this->input->post('ip_address') ?? '');
        if ($ip_address == '') {
            $ip_address = getIpAddress();
        }
        //$ip_address = trim($this->input->ip_address());

        //$sessionId =  $this->session->session_id;
        //$ip_address = getIpAddress();
        //$ip_address = $_SERVER['REMOTE_ADDR'];//die;

        if (isset($email) && $email != '' && $password != '') {
            //@kiran@22082026#passwordHashMigration - login_app() now verifies the plaintext password against the stored bcrypt hash itself
            $res = $this->User->login_app($email, $password, $is_admin);

            if ($res) {
                $res->company_base_url = "";

                //@kiran@25032025#ssoMultiEmail
                //if (in_array($res->user_role, [2, 7]) && (($res->user_role == 7 && $res->enable_sso == 1) || $res->user_role == 2)) {
                //@kiran@28042025-Improvement - Allow normal user SSO option : Admin
                if (($res->user_role == 2) || ($res->user_role != 1 && $res->enable_sso == 1)) {
                    $message = "Sign in securely using your Outlook account.";
                    $status = "invalid";
                    $techfiles = (object)$email;
                    $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                }
                //end

                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $res->user_role > 1 && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = strtolower($device_type) == 'iphone' ? array() : null; //@mitesh@12022025
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    if ($company_data != '' && $company_data->valid_till != '0000-00-00') {
                        if (strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)) {
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = strtolower($device_type) == 'iphone' ? array() : null; //@mitesh@12022025
                            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);

                    //@gunjan@27092024 - Feature - User login 3 failed attempt lockout user for 10 minutes 
                    // Check if the user has been locked out due to failed attempts
                    //$ip_address = $this->input->ip_address();//die;
                    $userSession = $this->Sitefunction->fetchData("failed_login_attempts", array("ip_address" => $ip_address, "email" => $email));
                    $failed_attempts = $userSession[0]->failed_attempts; //die;
                    $failed_attemptsId = $userSession[0]->id;
                    $last_failed_login = $userSession[0]->last_failed_login;
                    if (!$userSession) {
                        $insert_userData = array(
                            "email" => $res->email,
                            //"ip_address" => $this->input->ip_address(),
                            "ip_address" => $ip_address,
                            "last_failed_login" => CURRENT_DATETIME,
                            "failed_attempts" => 0,
                        ); //print_r($insert_userData);die;
                        $this->Sitefunction->insertData("failed_login_attempts", $insert_userData);
                        $userSession = $this->Sitefunction->fetchData("failed_login_attempts", array("ip_address" => $ip_address, "email" => $email));
                        $failed_attempts = $userSession[0]->failed_attempts;
                        $failed_attemptsId = $userSession[0]->id;
                        $last_failed_login = $userSession[0]->last_failed_login;
                    }
                    // echo $res->last_failed_login.'<br>';
                    // echo $last_failed_login;
                    if ($failed_attempts >= 4) {
                        $lockout_time = strtotime($last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                            // $response_pass = (object)array();
                            $response_pass = strtolower($device_type) == 'iphone' ? array() : null; //@mitesh@12022025
                            $this->response(array('status' => 'error', 'message' => $message, 'Root' => $response_pass), 200);
                            return;
                        } else {
                            // Reset failed attempts after lockout time expires
                            //$this->User->reset_failed_attempts($res->user_id);
                            $this->LoginAttemptModel->reset_failed_attempts($failed_attemptsId);
                        }
                    }
                    //@end
                }

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if ($company_data->company_logo && file_exists('uploads/company_logos/' . $company_data->company_logo)) {
                    $res->company_logo_url = site_url() . "uploads/company_logos/" . $company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                //@kiran@21082026#mfaChallenge - For MFA users the JWT is minted here but deliberately NOT
                //written to users.Authorization yet. validateHeaderToken() matches against the stored
                //value, so this token stays inert until the OTP verifies. It is still returned in the
                //response body, so existing Android/iOS builds keep working unchanged.
                $mfa_pending_token = null;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    if ($res->enable_mfa == 1) {
                        $token = AUTHORIZATION::generateToken($tokenArg);
                        $mfa_pending_token = $token;
                    } else {
                        $token = $this->User->saveGenerateJwtToken($tokenArg);
                    }
                    $res->Authorization = $token;
                endif;
                //end@kiran

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                $res->selected_module_detail = strtolower($device_type) == 'iphone' ? (object)array() : null; //@mitesh@08022025
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (strtolower($device_type) == 'iphone' ? (object)array() : null); //@mitesh@08022025
                    if ($res->selected_module_detail) {
                        $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                    }
                }

                //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
                $res->is_companyselect_screen = $this->User->isCompanySelectScreenShow($res);

                // @gunjan@30092024 -  reset failed_attempts and last_failed_login column while login is successfull after 10 min or before 3 unsuccessfull attempt
                //$this->User->reset_failed_attempts($res->user_id);
                $this->LoginAttemptModel->reset_failed_attempts($failed_attemptsId);
                //@end

                // @gunjan@12122024 -  to show message for mandatory change password
                if ($res->is_new_password == 1) {
                    //$res->is_new_password_Msg = 'testing message';
                    $res->is_new_password_Msg = "Your password has been expired. Kindly change your password to access your acount."; //@kiran@03022025
                }
                //@end

                //@gunjan@14102024 - MFA feature
                //if ($res->enable_mfa == 1 && !$device_type) {
                if ($res->enable_mfa == 1 && !$res->is_companyselect_screen) { #socialloginenable

                    //@gunjan@29102024 - check 90 Days Password Update
                    if ($res->enable_password == 1) {
                        //@gunjan@26092024 - 90 days password Validation
                        $encrypt_user_id = $this->User->checkPasswordChange($res); //die;
                        if ($encrypt_user_id) { //echo "hello";die;
                            $res->is_new_password = "1";
                            $res->is_new_password_Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                        }
                    }
                    //@end

                    //@kiran@25082026#mobileMfaOtp - SMS MFA via mobile_otp_sessions (purpose=mfa).
                    //dataValue / email_encrypted still carry the opaque otp_session_token so existing
                    //app builds can echo it back to api/v1/auth/otp/verify and resend.
                    $this->load->model('OtpServiceModel');
                    $otpResult = $this->OtpServiceModel->sendMfaOtp($res->user_id, $mfa_pending_token, [
                        'ip_address'  => $ip_address,
                        'user_agent'  => $this->input->user_agent(),
                        'device_type' => $device_type,
                    ]);

                    $status = $otpResult['body']['status'];
                    $message = $otpResult['body']['message'];
                    $newstatus = null;

                    if ($status === 'success' && !empty($otpResult['body']['Root']['otp_session_token'])) {
                        $sessionToken = $otpResult['body']['Root']['otp_session_token'];
                        $res->email_encrypted = $sessionToken;
                        $res->dataValue       = $sessionToken;
                        $res->masked_mobile   = $otpResult['body']['Root']['masked_mobile'] ?? null;
                        $newstatus = 'otp_success';
                    } elseif ($status !== 'success') {
                        // Do not expose whether MFA was triggered if SMS dispatch fails badly;
                        // surface the actionable message (missing mobile, rate limit, etc.).
                        $this->response(array('status' => 'error', 'message' => $message, 'Root' => null), 200);
                        return;
                    }

                    $this->response(array('status' => $status, 'newstatus' => $newstatus, 'message' => $message, 'Root' => $res), 200);
                } elseif ($mfa_pending_token) {
                    //@kiran@21082026#mfaChallenge - MFA branch skipped (company-select flow): the deferred
                    //token has to be activated here or the user would hold an inert one.
                    $this->User->activatePendingToken($res->user_id, $mfa_pending_token);
                }
                //@end

                //@gunjan@29102024 - check 90 Days Password Update
                if ($res->enable_password == 1) {
                    //@gunjan@26092024 - 90 days password Validation
                    $encrypt_user_id = $this->User->checkPasswordChange($res); //die;
                    if ($encrypt_user_id) { //echo "hello";die;
                        $res->is_new_password = "1";
                        $res->is_new_password_Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                    }
                }
                //@end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp", "email", $email);

                // @gunjan@30092024 -  If the password is wrong, increment failed attempts
                // Check how many failed attempts the user has made
                //$sessionId =  $this->session->session_id;
                //$ip_address = $this->input->ip_address();//die;
                $userSession = $this->Sitefunction->fetchData("failed_login_attempts", array("ip_address" => $ip_address, "email" => $email));
                $failed_attempts = $userSession[0]->failed_attempts; //die;
                $failed_attemptsId = $userSession[0]->id;
                $last_failed_login = $userSession[0]->last_failed_login;

                if (!$userSession) {
                    if ($res->email) {
                        $insert_userData = array(
                            "email" => $res->email,
                            //"ip_address" => $this->input->ip_address(),
                            "ip_address" => $ip_address,
                            "last_failed_login" => CURRENT_DATETIME,
                            "failed_attempts" => 0,
                        ); //print_r($insert_userData);die;
                        $this->Sitefunction->insertData("failed_login_attempts", $insert_userData);
                        $userSession = $this->Sitefunction->fetchData("failed_login_attempts", array("ip_address" => $ip_address, "email" => $email));
                        $failed_attempts = $userSession[0]->failed_attempts;
                        $failed_attemptsId = $userSession[0]->id;
                        $last_failed_login = $userSession[0]->last_failed_login;
                    }
                }

                $remaining_attempts = 4 - $failed_attempts - 1;
                if ($remaining_attempts >= 0) {
                    // If the password is wrong, increment failed attempts
                    $this->LoginAttemptModel->increment_failed_attempts($failed_attemptsId);

                    if ($remaining_attempts > 0) {
                        $message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                    } else {
                        $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                    }
                } else {
                    //@gunjan@19112024 - Condition added after 3 failed attempts if user lockout for 10 minutes and after 10 mins if user enter wrong password again then 3 times countdown will be start again
                    $currentTime = date('Y-m-d H:i:s');
                    $lastFailedLoginWithBuffer = date('Y-m-d H:i:s', strtotime($last_failed_login . ' +10 minutes'));

                    if ($lastFailedLoginWithBuffer < $currentTime) {
                        $this->LoginAttemptModel->reset_failed_attempts($failed_attemptsId);
                        $this->LoginAttemptModel->increment_failed_attempts($failed_attemptsId);
                        $message = "Username or password does not match. You have 3 remaining attempt(s).";
                    } else {
                        $lockout_time = strtotime($last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                        } else {
                            // Reset failed attempts after lockout time expires
                            //$this->User->reset_failed_attempts($res->user_id);
                            $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                        }
                        //$message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                    }
                    //@end
                }
                //$message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                //@end

                //$message = "Username or password does not match.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                } elseif ($res_temp != null && !$res) {
                    $message = "Your account is inactive";
                } elseif (!$res->email) {
                    $message = "Invalid details. Please try again.";
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function login_postBackup_11102024()
    {
        header("Access-Control-Allow-Origin: *");
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));
        $is_admin = trim($this->input->post('is_admin'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $password != '') {
            $password_en = $this->Sitefunction->encrypt($password);
            $res = $this->User->login_app($email, $password_en, $is_admin);

            if ($res) {
                $res->company_base_url = "";

                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    if ($company_data != '' && $company_data->valid_till != '0000-00-00') {
                        if (strtotime(date('Y-m-d')) > strtotime($company_data->valid_till)) {
                            $message = "Validity Expired, Please Contact Admin for Renewal.";
                            $status = "error";
                            $techfiles = array();
                            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                        }
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";

                    unset($res->device_android);
                    unset($res->device_iphone);

                    //@gunjan@27092024 - Feature - User login 3 failed attempt lockout user for 10 minutes 
                    // Check if the user has been locked out due to failed attempts
                    if ($res->failed_attempts >= 4) {
                        $lockout_time = strtotime($res->last_failed_login);
                        $current_time = time();
                        $lockout_duration = 10 * 60; // 10 minutes in seconds

                        if (($current_time - $lockout_time) < $lockout_duration) {
                            $remaining_time = ($lockout_duration - ($current_time - $lockout_time)) / 60;
                            $message = 'Too many failed login attempts. Try again in ' . ceil($remaining_time) . ' minutes.';
                            $this->response(array('status' => 'error', 'message' => $message, 'Root' => []), 200);
                            return;
                        } else {
                            // Reset failed attempts after lockout time expires
                            $this->User->reset_failed_attempts($res->user_id);
                        }
                    }
                    //@end



                }

                //@kiran@25092023 - Company-logo-pass
                $res->company_logo_url = "";
                $res->company_name = $company_data->company_name ?? "";
                if ($company_data->company_logo && file_exists('uploads/company_logos/' . $company_data->company_logo)) {
                    $res->company_logo_url = site_url() . "uploads/company_logos/" . $company_data->company_logo;
                }

                // Save Token
                //@kiran@21-6-2023 User must not log out from the app if they log in to the web
                $is_updatetoken = ($is_admin == 1 && $res->Authorization) ? false : true;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                $res->selected_module_detail = (object)array();
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,selected_tab_id,selected_page_id")[0] ?? (object)array();
                    $res->selected_module_detail->app_labels = $this->ModuleModel->getModuleLabel($res->selected_module_id);
                }

                // @gunjan@30092024 -  reset failed_attempts and last_failed_login column while login is successfull after 10 min or before 3 unsuccessfull attempt
                $this->User->reset_failed_attempts($res->user_id);
                //@end

                //@gunjan@14102024 - MFA feature
                if ($res->enable_mfa == 1) {
                    // Send OTP to user's email and redirect to OTP verification page
                    $params = array("user_id" => $res->user_id, 'email' => $res->email);
                    //$params = array("user_id" => $res->user_id, 'email' => $res->email, 'password' => $password, 'is_admin' => $is_admin, 'device_type' => $device_type, 'device_token' => $device_token);
                    $url  = site_url() . "api/v4/send_otp";
                    $api_response = $this->Sitefunction->callAPI("POST", $url, $res, $this->Authorization, 'response');
                    $status = $api_response->status;
                    $message = $api_response->message;
                    $this->response(array('status' => $status, 'message' => $message, 'Root' => $res), 200);
                    //$this->response(array('status'=>$status,'message'=>$message,'Root'=>$api_response->Root), 200);
                }
                //@end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $res_temp = $this->Sitefunction->getIdWiseData("signup_temp", "email", $email);

                // @gunjan@30092024 -  If the password is wrong, increment failed attempts
                // Check how many failed attempts the user has made
                $remaining_attempts = 4 - $res->failed_attempts - 1;
                if ($remaining_attempts >= 0) {
                    // If the password is wrong, increment failed attempts
                    $this->User->increment_failed_attempts($res->user_id);

                    if ($remaining_attempts > 0) {
                        $message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                    } else {
                        $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                    }
                } else {
                    $message = "You have exceeded the maximum number of login attempts. Please try again after 10 minutes.";
                }
                //$message = "Username or password does not match. You have " . $remaining_attempts . " remaining attempt(s).";
                //@end

                //$message = "Username or password does not match.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                } elseif ($res_temp != null && !$res) {
                    $message = "Your account is inactive";
                }

                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function forgotpassword_post()
    {

        $email = trim($this->input->post('email'));

        if (isset($email) && $email != '') {
            //$user_data = $this->Sitefunction->getIdWiseData("users", "email", $email); //@gunjan@19122024 - code commented by gunjan
            //@gunjan@19122024 - get user email with deleted_at check
            $this->db->select('*');
            $this->db->from('users');
            $this->db->where('email', $email);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $query = $this->db->get();
            $user_data = $query->row();
            //@end
            if ($user_data) {
                // $email_content = $this->EmailModel->getEmailContent('1');
                $token = $this->Sitefunction->encrypt($user_data->user_id);
                $subject = "DFOS : Forgot your password";
                // $password_link = site_url() . "user/resetpassword?link=" . $token;
                $password_link = site_url() . "user/resetpassword?link=" . strtotime(date('Y-m-d H:i:s')) . '-' . $token; // @gunjan@26112024 - #vaptreport - Reset Password link can be used multiple times

                $email_content = array(
                    'firstname' => $user_data->firstname,
                    'lastname' => $user_data->lastname,
                    'password_link' => $password_link,
                );
                // $message = str_replace('%firstname%', $email_content['firstname'] . " " . $email_content['lastname'], str_replace('%link_reset%', $password_link, $email_content));

                //@kiran@12072024#phpmailerRemove
                //$res = $this->EmailModel->sendEmailV($email,$subject, $email_content);//commented kiran
                $email_message = $this->load->view('emailtemplate/forgot_password_template', $email_content, true);
                $argmail = (object)array(
                    "email" => $email,
                    "subject" => $subject,
                    "message" => $email_message
                );
                $res = $this->EmailModel->sendMailNew($argmail);
                //End

                if ($res) {

                    $arg_lg = array("company_id" => $user_data->company_id, "module_id" => null, "email_id" => $user_data->email, "type" => "forgot_password", "success_flag" => 1);
                    $this->EmailModel->storeEmailLog($arg_lg);

                    // @gunjan@10092024 - #vaptreport - update is_reset_password to 0 when forgot link is sent - Reset Password link can be used multiple times
                    $updateResetPasswordStatus = array("is_reset_password" => 0);
                    $this->Sitefunction->updateData("users", "user_id", $user_data->user_id, $updateResetPasswordStatus);
                    //@end

                    $status = "success";
                    //$message = "Please check your email to reset your passwordss.";
                    $message = "If your email address is registered with us, you will receive the password request link."; // @gunjan@30102024 - #vaptreport - Username Enumeration on Forgot Password
                    $techfiles = $user_data;
                } else {

                    $status = "error";
                    $message = "Something went wrong.";
                    $techfiles = (object)$email;
                }
            } else {
                $status = "error";
                //$message = "This email not exits.";
                $message = "If your email address is registered with us, you will receive the password request link."; // @gunjan@30102024 - #vaptreport - Username Enumeration on Forgot Password
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    // public function forgotpassword_post()
    // {
    //     $email = trim($this->input->post('email'));

    //     if (isset($email) && $email != '')
    //     {
    //         $user_data = $this->Sitefunction->getIdWiseData("users","email",$email);
    //         if ($user_data)
    //         {  
    //             $email_content = $this->EmailModel->getEmailContent('1');
    //             $token = $this->Sitefunction->encrypt($user_data->user_id);
    //             $subject = $email_content->subject;
    //             $password_link = site_url()."user/resetpassword?link=".$token;

    //             $message = str_replace('%firstname%', $user_data->firstname." ".$user_data->lastname, str_replace('%link_reset%', $password_link, $email_content->message));
    //             $res = $this->EmailModel->sendEmailV($email,$subject,$message);

    //             if($res){

    //                 $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>null,"email_id"=>$user_data->email,"type"=>"forgot_password","success_flag"=>1);
    //                 $this->EmailModel->storeEmailLog($arg_lg);

    //                 $status = "success";
    //                 $message = "Please check your email to reset your password.";
    //                 $techfiles = $user_data;
    //             }else{

    //                 $status = "error";
    //                 $message = "Something went wrong.";
    //                 $techfiles = (object)$email;
    //             }
    //         }
    //         else
    //         {
    //             $status = "error";
    //             $message = "This email not exits.";
    //             $techfiles = (object)$email;
    //         }
    //     }
    //     else
    //     {
    //         $status = "incomplete";
    //         $message = "Please fill all the mandatory fields.";
    //         $techfiles = (object)$email;
    //     }

    //     $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    // }

    public function gmailLogin_post()
    {
        $email = trim($this->input->post('email'));
        $gmail_id = trim($this->input->post('gmail_id'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (isset($email) && $email != '' && $gmail_id != '') {
            //$res = $this->User->checkEmailRegistered($email);
            //@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)
            $res = $this->User->getSocialUserDataApi($email); #socialloginenable
            //End@kiran
            if ($res) {
                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";
                }

                // Save Token
                // $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                // $token = $this->User->saveGenerateJwtToken($tokenArg);
                // $res->Authorization = $token;

                //@kiran@15042025 - User must not log out from the app if they log in to the web
                $headers = $this->input->request_headers();
                //$platform_type = $headers['platform_type'];//1 as web
                $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm
                $is_updatetoken = ($platform_type == 1 && $res->Authorization) ? false : true;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;
                //end

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                if ($gmail_id != '') {
                    $update_id = array("gmail_id" => $gmail_id);
                    $this->Sitefunction->updateData("users", "user_id", $res->user_id, $update_id);
                }

                $res->selected_module_detail = (object)array();
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type")[0] ?? (object)array();
                }

                //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
                $res->is_companyselect_screen = $this->User->isCompanySelectScreenShow($res);

                //@kiran@16052025 - Reset Password and MFA related functionality disable for social login
                $res->is_new_password = '0';
                $res->enable_mfa = '0';
                $res->enable_password = '0';
                //end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $message = "Email Id not found in our records.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                }
                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    function save_device_token($user_id, $device_type, $device_token)
    {

        /*$update_token['last_logged_in'] = CURRENT_DATETIME;
        
        if($device_type == 'Android'){
            $update_token = array("device_android"=>$device_token);
        }
        if($device_type =='Iphone'){
            $update_token = array("device_iphone"=>$device_token);
        }
        if($update_token){
            $this->Sitefunction->updateData("users","user_id",$user_id,$update_token);    
        }*/

        //@kiran@8-5-23 Logout still push notification issue resolved
        $update_token = array(
            "last_logged_in" => CURRENT_DATETIME,
            "device_android" => $device_token && $device_type == 'Android' ? $device_token : "",
            "device_iphone" => $device_token && $device_type == 'Iphone' ? $device_token : ""
        );
        $this->Sitefunction->updateData("users", "user_id", $user_id, $update_token);
    }

    function save_access_token($user_id, $token)
    {
        $res = $this->db->query("UPDATE users SET Authorization = '" . $token . "' WHERE user_id = '" . $user_id . "'");
    }

    public function profileview_get()
    {
        header("Access-Control-Allow-Origin: *");

        $user_id = trim($this->input->get("user_id"));

        if (isset($user_id) && $user_id != '') {
            $headers = $this->input->request_headers();
            //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if ((array_key_exists('Authorization', $headers) && !empty($headers['Authorization']))  || (array_key_exists('authorization', $headers) && !empty($headers['authorization']))) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

                $decodedTokenGenerateForReact = $this->Sitefunction->validateHeaderTokenGenerateForReact($headers['authorization'], $user_id);
                if ($decodedToken != false  || $decodedTokenGenerateForReact != false) {
                    $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);

                    $user_data->is_present = false;
                    $parameters = array("user_id" => $user_id, "attendance_date" => date('Y-m-d'));
                    $attendanceData = $this->Sitefunction->fetchData('user_attendance', $parameters);
                    if (count($attendanceData) > 0) {
                        $user_data->is_present = true;
                    }

                    $plantdata = $this->Sitefunction->getIdWiseData("plants", "plant_id", $user_data->plant_id);
                    $user_data->is_tracking_allowed = $plantdata && $plantdata->is_tracking_allowed ? $plantdata->is_tracking_allowed : 0;

                    if ($user_data) {
                        $user_data->user_avatar = $user_data->user_avatar ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $user_data->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";
                        $status = "success";
                        $message = "Record found Successfully.";
                        $techfiles = $user_data;
                    } else {
                        $status = EMPTY_STATUS;
                        $message = "Record not found.";
                        $techfiles = (object)$user_id;
                    }
                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = (object)$user_id;
                }
            } else {
                $status = "header request failed";
                $message = '';
                $techfiles =  (object)$user_id;
            }
        } else {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object)$user_id;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function editprofile_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $firstname = trim($this->input->post("firstname"));
        $lastname = trim($this->input->post("lastname"));
        $user_avatar = trim($this->input->post("user_avatar"));
        $selected_module_id = trim($this->input->post("selected_module_id"));
        //@kiran@24072026#mobileOtpLogin - Optional mobile + country code on edit profile
        $mobile_number = trim((string) $this->input->post('mobile_number'));
        $country_code = trim((string) $this->input->post('country_code'));
        $mobile_number = $mobile_number !== '' ? preg_replace('/\D/', '', $mobile_number) : '';

        if (isset($user_id) && $user_id != '') {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!empty($headers['Authorization'])) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

                if ($decodedToken != false) {
                    $update_data = array("updated_at" => CURRENT_DATETIME);

                    if (isset($_FILES['user_avatar']) && $_FILES['user_avatar'] != '') {
                        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/";
                        $update_data['user_avatar'] = $this->ImageUpload->file_upload($upload_path, 'user_avatar');
                    }

                    if ($firstname != '') {
                        $update_data['firstname'] = $firstname;//@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API
                    }
                    if ($lastname != '') {
                        $update_data['lastname'] = $lastname;//@kiran@26052025 - 385906 - Edit Profile First name & last name to be disabled - API
                    }

                    $update_data['selected_module_id'] = $selected_module_id;

                    //@kiran@24072026#mobileOtpLogin - Update mobile/country only when both are sent; uniqueness then
                    if ($mobile_number !== '' && $country_code !== '') {
                        $mobileValidation = validate_mobile_number($country_code, $mobile_number, [
                            'require_country_code' => true,
                        ]);
                        if ($mobileValidation !== true) {
                            $this->response([
                                'status'  => 'error',
                                'message' => $mobileValidation,
                                'Root'    => (object) $user_id,
                            ], 200);
                        }

                        //@kiran@28072026#mobileOtpLogin - IT admin (role 7): mobile uniqueness scoped to company_id
                        $currentUser = $this->db->select('user_role, company_id')
                            ->from('users')
                            ->where('user_id', $user_id)
                            ->where('deleted_at', DELETED_AT_DEFAULT_VAL)
                            ->limit(1)
                            ->get()
                            ->row();

                        if ($this->User->isMobileNumberAlreadyInUse(
                            $mobile_number,
                            $user_id,
                            $currentUser ? $currentUser->user_role : null,
                            $currentUser ? $currentUser->company_id : null
                        )) {
                            $this->response([
                                'status'  => 'error',
                                'message' => 'This mobile number is already in use.',
                                'Root'    => (object) $user_id,
                            ], 200);
                        }

                        $update_data['mobile_number'] = $mobile_number;
                        $update_data['country_code']  = $country_code;
                    }else{
                        $update_data['mobile_number'] = '';
                        $update_data['country_code']  = '';
                    }

                    $up_res = $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $update_data);

                    if ($up_res) {

                        $res = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);

                        $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                        $status = "success";
                        $message = "Profile updated successfully.";
                        $techfiles = $res;
                    } else {

                        $status = "error";
                        $message = "Something went wrong.";
                        $techfiles = (object)$res;
                    }
                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = (object)$user_id;
                }
            } else {
                $status = "header request failed";
                $message = '';
                $techfiles =  (object)$user_id;
            }
        } else {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object)$user_id;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function changePassword_post()
    {
        $user_id = trim($this->input->post("user_id"));
        $oldpassword = trim($this->input->post('oldpassword'));
        $password = trim($this->input->post('password'));
        //@kiran@22082026#passwordHashMigration - keep $password plaintext for the reuse-history check; hash only what gets stored

        if (isset($user_id) && $user_id != '' && $oldpassword != '' && $password != '') {
            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!empty($headers['Authorization'])) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id, '1');

                //@kiran@10022026 - ##Super Admin can't change password
                if(isset($decodedToken->user_role) && $decodedToken->user_role == 1){
                    $status = "error";
                    $message = "Super Admin can't change password.";
                    $techfiles = (object)$user_id;
                    $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                }
                //end@kiran

                if ($decodedToken != false) {
                    //@kiran@22082026#passwordHashMigration - oldpasswordcheck() now takes plaintext and verifies against the stored hash itself
                    $oldpasswordcheck = $this->CommonConnectionModel->oldpasswordcheck($user_id, $oldpassword);

                    if (isset($oldpasswordcheck) && $oldpasswordcheck != '') {
                        //@bhavesh - 26022026 - password history check
                        //@kiran@22082026#passwordHashMigration - 'password' is plaintext (verified against history hashes), 'oldPassword' is already a hash (current users.password)
                        $passwordData = [
                            'user_id' => $user_id,
                            'password' => $password,
                            'oldPassword' => $oldpasswordcheck->password
                        ];
                        $isPasswordUsed = $this->Sitefunction->verifyPasswordHistory($passwordData);
                        if($isPasswordUsed == false){
                            $status = "error";
                            $message = 'You cannot use your previous 5 passwords. Please try a different one.';
                            $techfiles = (object)$user_id;
                            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                        }
                        //@bhavesh - 26022026 - password history check end
                        $passwordHash = $this->Sitefunction->hashPassword($password);
                        //$update_data = array("updated_at"=>CURRENT_DATETIME,"password"=>$password,'is_new_password'=>0); //add is_new_password for mandatory password change #vipin@24Apr2024
                        $update_data = array("updated_at" => CURRENT_DATETIME, "password" => $passwordHash, 'is_new_password' => 0, 'failed_attempts' => 0); //add is_new_password for mandatory password change #vipin@24Apr2024
                        $update_data['password_updated_at'] = CURRENT_DATETIME; //@kiran@23092024#usersessionlogout
                        $update_data['Authorization'] = NULL; // force re-login on this and any other device
                        //@kiran@22082026 - change password to all the email ids of this user
                        $up_res = $this->CommonConnectionModel->updateData("users", "email", $decodedToken->email, $update_data);

                        if ($up_res) {

                            $status = "success";
                            $message = "Your password has been changed successfully. Please log in with your new password."; //@gunjan@11122024 - updated password change message
                            $techfiles = array();
                        } else {

                            $status = "error";
                            $message = "Something went wrong.";
                            $techfiles = array();
                        }
                    } else {
                        $status = "error";
                        $message = "Password does not match with current password.";
                        $techfiles = array();
                    }
                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $techfiles = array();
                }
            } else {
                $status = "header request failed";
                $message = '';
                $techfiles =  array();
            }
        } else {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function logout_post()
    {

        $user_id = $this->input->post('user_id');
        $device_type = $this->input->post('device_type');
        //add device token 
        $device_token = $this->input->post('device_token');

        if (!$user_id || !$device_type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        /*$device_type = strtolower($device_type);
        
        if($device_type == "android"){
            $audit_approve = array(
                "device_android"=>"",
                "device_iphone"=>""
            );
            $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$audit_approve);
        }
        if($device_type == "iphone"){
            $audit_approve = array(
                "device_iphone"=>"",
                "device_iphone"=>""
            );
            $up_res = $this->CommonConnectionModel->updateData("users","user_id",$user_id,$audit_approve);
        }*/

        //@kiran@01022024
        $logoutclear = array(
            "device_android" => "",
            "device_iphone" => "",
            "Authorization" => ""
        );
        $up_res = $this->Sitefunction->updateData("users", "user_id", $user_id, $logoutclear);

        $status = "success";
        $message = "Logout successfully.";
        $techfiles = (object) array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    //@kiran@09092024 - Refresh Device token api re-added
    public function refreshToken_post()
    {

        $user_id = $this->input->post('user_id');
        $device_type = $this->input->post('device_type');
        $device_token = $this->input->post('device_token');

        if (!$user_id || !$device_type || !$device_token) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $device_type = strtolower($device_type);

        if ($device_type == "android") {
            $token_up = array(
                "device_android" => $device_token,
            );
            $up_res = $this->Sitefunction->updateData("users", "user_id", $user_id, $token_up);
        }
        if ($device_type == "iphone") {
            $token_up = array(
                "device_iphone" => $device_token
            );
            $up_res = $this->Sitefunction->updateData("users", "user_id", $user_id, $token_up);
        }

        $status = "success";
        $message = "Token refreshed successfully.";
        $techfiles = (object) array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function appleLogin_post()
    {
        $email = trim($this->input->post('email'));
        $apple_id = trim($this->input->post('apple_id'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        if (!$apple_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        if (!$email) {
            $status = 'incomplete';
            $message = 'User does not exist.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        //$res = $this->User->checkEmailRegistered($email);

        //@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)
        $res = $this->User->getSocialUserDataApi($email); #socialloginenable
        //End@kiran

        if (!$res) {
            $status = 'invalid';
            $techfiles = (object)$email;
            $message = "Your account is under approval of admin, we will update you via email for the same.";
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        if ($res->company_id != 0) {
            $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
            if ($company_data && $company_data->company_status == 1) {
                $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                $status = "error";
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }
        }

        // Save Token
        // $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
        // $token = $this->User->saveGenerateJwtToken($tokenArg);
        // $res->Authorization = $token;

        //@kiran@15042025 - User must not log out from the app if they log in to the web
        $headers = $this->input->request_headers();
        //$platform_type = $headers['platform_type'];//1 as web
        $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm
        $is_updatetoken = ($platform_type == 1 && $res->Authorization) ? false : true;
        if ($is_updatetoken):
            $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
            $token = $this->User->saveGenerateJwtToken($tokenArg);
            $res->Authorization = $token;
        endif;
        //end

        $this->save_device_token($res->user_id, $device_type, $device_token);

        $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

        $res->selected_module_detail = (object)array();
        if ($res->selected_module_id) {
            $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type")[0] ?? (object)array();
        }

        unset($res->password);

        $update_id = array("apple_id" => $apple_id);
        $this->Sitefunction->updateData("users", "user_id", $res->user_id, $update_id);

        //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
        $res->is_companyselect_screen = $this->User->isCompanySelectScreenShow($res);

        //@kiran@16052025 - Reset Password and MFA related functionality disable for social login
        $res->is_new_password = '0';
        $res->enable_mfa = '0';
        $res->enable_password = '0';
        //end

        $status = "success";
        $message = "Login Successfully.";
        $techfiles = $res;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    /* Delete account api */

    public function deleteUserAccount_post()
    {
        $user_id = $this->input->post('user_id');

        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        // Delete code here

        /*
        //@kiran@24092025 - Remove hard delete functionality on delete account
        $this->Sitefunction->deleteData("form_via_form_sub_opt_quest_audits", "user_id", $user_id);
        $this->Sitefunction->deleteData("form_via_form_main_opt_quest_audits", "user_id", $user_id);
        $this->Sitefunction->deleteData("form_via_form_sub_audit_answers", "user_id", $user_id);
        $this->Sitefunction->deleteData("form_via_form_sub_audits", "user_id", $user_id);
        $this->Sitefunction->deleteData("form_via_form_main_audit_answers", "user_id", $user_id);
        $this->Sitefunction->deleteData("form_via_form_main_audits", "user_id", $user_id);
        $this->Sitefunction->deleteData("ttat_alarm_notifications", "user_id", $user_id);
        $this->Sitefunction->deleteData("user_areas", "user_id", $user_id);
        $this->Sitefunction->deleteData("users_latitude_longitude", "user_id", $user_id);
        $this->Sitefunction->deleteData("user_attendance", "user_id", $user_id);
        $this->Sitefunction->deleteData("users", "user_id", $user_id);*/


        //$this->db->query("UPDATE form_via_form_main_forms SET assigned_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(assigned_users, '(,(\s)?)?$user_id', ''))");
        //$this->db->query("UPDATE form_via_form_sub_forms SET assigned_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(assigned_users, '(,(\s)?)?$user_id', ''))");
        //$this->db->query("UPDATE form_via_form_schedules SET fvf_schedule_users = TRIM(BOTH ',' FROM REGEXP_REPLACE(fvf_schedule_users, '(,(\s)?)?$user_id', ''))");

        /*
        //@kiran@24092025 - Remove hard delete functionality on delete account
        $this->db->query("UPDATE form_via_form_main_forms SET `assigned_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`assigned_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('" . $user_id . "', `assigned_users`)");
        $this->db->query("UPDATE form_via_form_sub_forms SET `assigned_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`assigned_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('" . $user_id . "', `assigned_users`)");
        $this->db->query("UPDATE form_via_form_schedules SET `fvf_schedule_users` = TRIM(BOTH ',' FROM REPLACE( REPLACE(CONCAT(',',REPLACE(`fvf_schedule_users`, ',', ',,'), ','),',$user_id,', ''), ',,', ',')) WHERE FIND_IN_SET('" . $user_id . "', `fvf_schedule_users`)");*/

        //@kiran@24092025 - Remove hard delete functionality on delete account
        $updateDelete = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("users", "user_id", $user_id,$updateDelete);
        //end@kiran

        //@kiran@19112025 - #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "users",
            "table_id" => $user_id,
            "log_type" => 'user_delete',
            "additional_data" => "users_id = $user_id",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        $status = "success";
        $message = "Account deleted permanently.";
        $techfiles = (object)array("user_id" => $user_id);
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }


    public function outlookLogin_post()
    {
        $email = trim($this->input->post('email'));
        //$outlook_id = trim($this->input->post('outlook_id'));
        $outlook_token = trim($this->input->post('outlook_token'));
        $device_type = trim($this->input->post('device_type'));
        $device_token = trim($this->input->post('device_token'));

        /*if (isset($email) && $email != '' && $outlook_id !='')*/

        if (isset($email) && $email != '' && $outlook_token != '') {
            //$res = $this->User->checkEmailRegistered($email);
            //@kiran@02042025-Feature - 380432 - Sign in With Google SSG (same as outlook)
            $res = $this->User->getSocialUserDataApi($email); #socialloginenable
            //End@kiran
            if ($res) {
                if ($res->company_id != 0) {
                    $company_data = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
                    if ($company_data != '' && $company_data->company_status == 1) {
                        $message = "Your company account has been disabled by the administrator. Please contact support for further assistance.";
                        $status = "error";
                        $techfiles = array();
                        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
                    }
                    $res->company_base_url = $company_data != '' ? $company_data->company_base_url : "";
                }

                // Save Token
                // $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                // $token = $this->User->saveGenerateJwtToken($tokenArg);
                // $res->Authorization = $token;

                //@kiran@15042025 - User must not log out from the app if they log in to the web
                $headers = $this->input->request_headers();
                //$platform_type = $headers['platform_type']; // 1 as web
                $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm
                $is_updatetoken = ($platform_type == 1 && $res->Authorization) ? false : true;
                if ($is_updatetoken):
                    $tokenArg = array("user_id" => $res->user_id, "email" => $res->email, "timestamp" => now(), "company_id" => $res->company_id);
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $res->Authorization = $token;
                endif;
                //end

                $this->save_device_token($res->user_id, $device_type, $device_token);

                $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";

                unset($res->password);

                /*if($outlook_id !=''){
                    $update_id = array("outlook_id"=>$outlook_id);
                    $this->Sitefunction->updateData("users","user_id",$res->user_id,$update_id);
                
                }*/

                if ($outlook_token != '') {
                    $update_id = array("outlook_token" => $outlook_token);
                    $this->Sitefunction->updateData("users", "user_id", $res->user_id, $update_id);
                }

                $res->selected_module_detail = (object)array();
                if ($res->selected_module_id) {
                    $res->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $res->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type")[0] ?? (object)array();
                }

                //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
                $res->is_companyselect_screen = $this->User->isCompanySelectScreenShow($res);

                //@kiran@16052025 - Reset Password and MFA related functionality disable for social login
                $res->is_new_password = '0';
                $res->enable_mfa = '0';
                $res->enable_password = '0';
                //end

                $status = "success";
                $message = "Login Successfully.";
                $techfiles = $res;
            } else {
                $res = $this->Sitefunction->getIdWiseData("users", "email", $email);

                $message = "Email Id not found in our records.";
                if ($res->user_status == 1) {
                    $message = "You are not allowed to login into app as your account has been disabled by admin.";
                }
                $status = "invalid";
                $techfiles = (object)$email;
            }
        } else {
            $status = "incomplete";
            $message = "Please fill all the mandatory fields.";
            $techfiles = (object)$email;
        }

        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    //Update notification of user #vipin@27mar2023
    public function notificationUpdate_post()
    {

        $user_id = $this->input->post('user_id');
        // $id = $this->input->post('id');
        $status = $this->input->post('status');
        $type = $this->input->post('type');

        if (!$user_id || !$type) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
           //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        if ($user_id) {
            //for email notification
            if ($type == "email") {
                $statusData = array("is_email_notification" => $status);
                $update = $this->Sitefunction->updateData("users", "user_id", $user_id, $statusData);
            }
            //for push notification
            if ($type == "push") {
                $statusData = array("is_push_notification" => $status);
                $update = $this->Sitefunction->updateData("users", "user_id", $user_id, $statusData);
            }
        }

        if ($update) {
            $status = "success";
            $message = "Status Change Successfully.";
        } else {
            $status = "error";
            $message = "Some Error Occur.";
        }

        $techfiles = (object) array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    //fetch notification of user #vipin@27mar2023
    public function notificationStatus_get()
    {
        $user_id = $this->input->get('user_id');
        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        // print_r($headers);
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }
        //get user data
        $user_data = $this->db->select('is_email_notification,is_push_notification')->where('user_id', $user_id)->get('users')->result();
        if (!empty($user_data)) {
            $status = "success";
            $message = "Fetch Data Successfully.";
        } else {

            $message = "User not exists.";
            $status = "invalid";
        }

        $techfiles = $user_data;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    //@kiran@17032025 - Feature - Forgot password add contact admin & send reset link option - API
    public function forgotpasswordNew_post_10022026() {
        try {
            $email = trim($this->input->post("email"));
            $type = $this->input->post("type");
            $description = $this->input->post("description");

            if (!$email) {
                return $this->response([
                    'status' => 'error',
                    'message' => 'Please complete all fields.'
                ], 200);
            }

            $user_data = $this->db->select('user_id, firstname, lastname, email, company_id')
                ->from('users')
                ->where('email', $email)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get()
                ->row();

            if (!$user_data) {
                return $this->response([
                    'status' => 'error',
                    'message' => 'No user account found with this email address.'
                ], 200);
            }
            
            if ($type === 'contact_admin') {
                // Send mail to admin
                $subject = "Password Reset Request";
                $email_content = [
                    'customer_name' => $user_data->firstname.' '.$user_data->lastname,
                    'customer_email' => $user_data->email,
                    'description' => $description,
                    'requested_date' => date('d/M/Y h:i A')
                ];
                $email_message = $this->load->view('emailtemplate/forgot_password_admin_template', $email_content, true);
                $adminEmail = "support@designx.in";
                $argmail = (object) [
                    "email" => $adminEmail,
                    "subject" => $subject,
                    "message" => $email_message
                ];
                $this->EmailModel->sendMailNew($argmail);

                //Update customer
                $subject = "Password Reset Request";
                $email_content = [
                    'customer_name' => $user_data->firstname.' '.$user_data->lastname
                ];
                $email_message = $this->load->view('emailtemplate/forgot_password_customerupdate_template', $email_content, true);
                $argmail = (object) [
                    "email" => $user_data->email,
                    "subject" => $subject,
                    "message" => $email_message
                ];
                $isSend = $this->EmailModel->sendMailNew($argmail);
                
                if(!$isSend){
                    return $this->response([
                        'status' => 'error',
                        'message' => 'An error occurred while sending the email. Please try again later.'
                    ], 200);
                }

                return $this->response([
                    'status' => 'success',
                    'message' => 'Your request for a password reset has been accepted. Our admin team will communicate with you.'
                ], 200);

            } else {
                $token = $this->Sitefunction->encrypt($user_data->user_id);
                $subject = "DFOS : Forgot your password";
                $password_link = site_url("user/resetpassword?link=") . strtotime(date('Y-m-d H:i:s')) . '-' . $token;

                $email_content = [
                    'firstname' => $user_data->firstname,
                    'lastname' => $user_data->lastname,
                    'password_link' => $password_link,
                ];

                $email_message = $this->load->view('emailtemplate/forgot_password_template', $email_content, true);

                $argmail = (object) [
                    "email" => $email,
                    "subject" => $subject,
                    "message" => $email_message
                ];

                $isSend = $this->EmailModel->sendMailNew($argmail);

                if(!$isSend){
                    return $this->response([
                        'status' => 'error',
                        'message' => 'An error occurred while sending the email. Please try again later.'
                    ], 200);
                }

                $email_log = [
                    "company_id" => $user_data->company_id,
                    "module_id" => null,
                    "email_id" => $user_data->email,
                    "type" => "forgot_password",
                    "success_flag" => 1
                ];
                $this->EmailModel->storeEmailLog($email_log);

                // Update is_reset_password to 0 when the forgot password link is sent
                $this->Sitefunction->updateData("users", "user_id", $user_data->user_id, ["is_reset_password" => 0]);

                return $this->response([
                    'status' => 'success',
                    'message' => 'If your email address is registered with us, you will receive the password reset link.'
                ], 200);
            }
        } catch (Exception $e) {
            return $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 200);
        }
    }
    //end

    //@kiran@10022026#impSecurityResetpassword
    public function forgotpasswordNew_post()
    {
        try {
            $email = trim($this->input->post('email', TRUE));
            $type  = $this->input->post('type', TRUE) ?: 'send_reset_link';
            $description = trim($this->input->post('description', TRUE));

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return $this->response([
                    'status' => 'success',
                    'message' => 'If your email address is registered with us, you will receive further instructions.'
                ], 200);
            }

            $user = $this->db->select('user_id, firstname, lastname, email, company_id')
                ->from('users')
                ->where('email', $email)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->limit(1)
                ->get()
                ->row();

            /* =====================================================
            CONTACT ADMIN FLOW (unchanged but secured)
            ===================================================== */
            if ($type === 'contact_admin') {

                if ($user) {
                    // Mail admin
                    $adminMessage = $this->load->view(
                        'emailtemplate/forgot_password_admin_template',
                        [
                            'customer_name'  => $user->firstname . ' ' . $user->lastname,
                            'customer_email' => $user->email,
                            'description'    => $description,
                            'requested_date' => date('d/M/Y h:i A')
                        ],
                        true
                    );

                    $this->EmailModel->sendMailNew((object)[
                        'email'   => 'support@designx.in',
                        'subject' => 'Password Reset Request',
                        'message' => $adminMessage
                    ]);

                    // Notify customer
                    $customerMessage = $this->load->view(
                        'emailtemplate/forgot_password_customerupdate_template',
                        [
                            'customer_name' => $user->firstname . ' ' . $user->lastname
                        ],
                        true
                    );

                    $this->EmailModel->sendMailNew((object)[
                        'email'   => $user->email,
                        'subject' => 'Password Reset Request',
                        'message' => $customerMessage
                    ]);
                }

                return $this->response([
                    'status' => 'success',
                    'message' => 'Your request has been submitted. Our support team will contact you.'
                ], 200);
            }

            /* =====================================================
            RESET LINK FLOW (SECURE)
            ===================================================== */
            if ($user) {

                // Generate secure token
                $token = bin2hex(random_bytes(32));

                // Store token + expiry
                $this->db->where('user_id', $user->user_id)->update('users', [
                    'reset_token'        => $token,
                    'reset_token_expiry' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
                    'is_reset_password'  => 0
                ]);

                // Secure reset link
                $password_link = site_url('user/resetpassword?token=' . $token);

                $email_message = $this->load->view(
                    'emailtemplate/forgot_password_template',
                    [
                        'firstname'     => $user->firstname,
                        'lastname'      => $user->lastname,
                        'password_link' => $password_link
                    ],
                    true
                );

                $this->EmailModel->sendMailNew((object)[
                    'email'   => $user->email,
                    'subject' => 'DFOS : Forgot your password',
                    'message' => $email_message
                ]);

                // Email log
                $this->EmailModel->storeEmailLog([
                    'company_id'   => $user->company_id,
                    'module_id'    => null,
                    'email_id'     => $user->email,
                    'type'         => 'forgot_password',
                    'success_flag' => 1
                ]);
            }

            /* =====================================================
            GENERIC RESPONSE (ANTI ENUMERATION)
            ===================================================== */
            return $this->response([
                'status' => 'success',
                'message' => 'If your email address is registered with us, you will receive the password reset link.'
            ], 200);

        } catch (Throwable $e) {
            log_message('error', 'Forgot Password API Error: ' . $e->getMessage());

            return $this->response([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again later.'
            ], 200);
        }
    }
    //end@kiran

    // ========== CHECK FOR OPTIONS REQUEST ========== @bhavesh@01122025 - Predco API
    public function predcoApi_options()
    {
        $this->output->set_header("Access-Control-Allow-Origin: https://app.predco.ai");
        $this->output->set_header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        $this->output->set_header("Access-Control-Allow-Headers: Authorization, authorization, Content-Type, X-API-KEY, X-Requested-With");
        //$this->output->set_header("Access-Control-Allow-Credentials: true");
        //$this->output->set_header("Access-Control-Max-Age: 86400");

        header("Access-Control-Allow-Origin: https://app.predco.ai");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
        header("Access-Control-Allow-Headers: Authorization, authorization, Content-Type, X-API-KEY, X-Requested-With");
        
        $this->response([], 200);
    }

    public function predcoApi_get()
    {
        // CORS headers for actual GET request
        $this->output->set_header("Access-Control-Allow-Origin: https://app.predco.ai");
        $this->output->set_header("Access-Control-Allow-Headers: Authorization, authorization, Content-Type, X-API-KEY, X-Requested-With");

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        // print_r($headers);
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        $res = $this->Sitefunction->getIdWiseData("users", "Authorization", $headers['Authorization']);
        if (!$res) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        if ($res->user_status == 1) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        $status = "success";
        $message = "Success.";
        $techfiles = (object)array("user_id" => $res->user_id, "url" => site_url());
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function dfosChatAiApi_post()
    {
        // CORS headers for actual POST request
        $this->output->set_header("Access-Control-Allow-Origin: *");
        $this->output->set_header("Access-Control-Allow-Headers: Authorization, authorization, Content-Type, X-API-KEY, X-Requested-With");

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        // print_r($headers);
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        $res = $this->Sitefunction->getIdWiseData("users", "Authorization", $headers['Authorization']);
        if (!$res) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        if ($res->user_status == 1) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 401);
        }

        $res->user_avatar = $res->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $res->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";
        $res->url = site_url();

        $companies = $this->Sitefunction->getIdWiseData("companies", "company_id", $res->company_id);
        $res->company_base_url = $companies ? $companies->company_base_url : "";
        $res->company_name = $companies->company_name ?? "";


        // Process the DFOS Chat AI API request here
        $status = "success";
        $message = "Success.";
        $techfiles = $res;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    public function checkDfosChatAiAccess_post(){
        $user_id = $this->input->post('userId');
        $user_role = $this->input->post('user_role');
        $can_access_dfos_chat_ai = true;
        if($user_role != 2)
        {
            $can_access_dfos_chat_ai = false;
            $specialAccessData = $this->db->query("SELECT special_access FROM users WHERE user_id = ".$user_id)->row();
            if($specialAccessData && isset($specialAccessData->special_access) && $specialAccessData->special_access)
            {
                $specialAccessData = json_decode($specialAccessData->special_access);
                if(isset($specialAccessData->can_access_dfos_chat_ai) && $specialAccessData->can_access_dfos_chat_ai == 1)
                {
                    $can_access_dfos_chat_ai = true;
                }
            }
        }

        echo json_encode(['hasAccess' => $can_access_dfos_chat_ai]);
    }
    
    // from iframe url we pass token in encryption format and send email to link server
    public function externalUrlLoginVerify_post(){
        $token = trim($this->input->post('token', TRUE));

        if (empty($token)) {
            return $this->response([
                'status' => 'error',
                'message' => 'Invalid token.'
            ], 200);
        }

        $decryptedUserId = $token;
        if (!$decryptedUserId) {
            return $this->response([
                'status' => 'error',
                'message' => 'Invalid token.'
            ], 200);
        }

        $user = $this->db->select('user_id, firstname, lastname, email')
            ->from('users')
            ->where('Authorization', $decryptedUserId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if (!$user) {
            return $this->response([
                'status' => 'error',
                'message' => 'User not found.'
            ], 200);
        }

        $status = "success";
        $message = "User verification successful.";
        $techfiles = (object) [
            'user_id' => $user->user_id,
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'email' => $user->email
        ];
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
}
