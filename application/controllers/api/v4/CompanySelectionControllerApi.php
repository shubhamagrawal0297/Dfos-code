<?php
//@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class CompanySelectionControllerApi extends REST_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->library('authorizationcheck'); //@kiran@15102024 - NEW api for signup user
    }
    
    //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
    public function userCompaniesList_get(){
        try
        {
            $input = $this->input->get();
            $requiredFields = [
                'email',
                'user_id'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //Validate Header Auth Token //@kiran@08052025 - Skip new password validation by passing is_screen=1 for company selection list api #socialloginenable
            $decodedToken = $this->authorizationcheck->checkAuthorization(1);
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $headers = $this->input->request_headers();
            //$platform_type = $headers['platform_type'];
            $platform_type = getHeaderDataByName("platform_type"); //@kiran@29012026#headernamechangephpfpm

            $this->db->from('companies c')
                ->select('u.user_id,CONCAT(u.firstname," ",u.lastname) as username,c.company_id,c.company_name,u.user_role,c.company_logo,u.email,u.Authorization')
                ->join('users u','c.company_id = u.company_id','inner')
                ->where('u.email',$input['email'])
                ->where('u.deleted_at','0000-00-00 00:00:00')
                ->where('c.deleted_at','0000-00-00 00:00:00')
                ->where('c.company_status',0)
                ->where('u.user_status',0);
                //@kiran@08052025 - Company admin login disabled for App team #socialloginenable
                if($platform_type != 1){//App
                    $this->db->where_in("u.user_role", [7]);
                }else{
                    $this->db->where_in("u.user_role", [2, 7]);
                }
                //end
            $companies = $this->db->get()->result();
            if(empty($companies)) {
                $response = [
                    'status' => 'error',
                    'message' => 'Companies not found'
                ];
                $this->response($response, 404);
            }

            $data = [];
            foreach($companies as $company){
                $company->company_logo_url = site_url() . "assets/image_used/logo_login.png";
                if ($company->company_logo):
                    $company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $company->company_logo;
                    if (file_exists($company_logo_url)):
                        $company->company_logo_url = site_url() . $company_logo_url;
                    endif;
                endif;

                //Generate Auth Token
                if (!$company->Authorization):
                    $tokenArg = array(
                        "user_id" => $company->user_id, 
                        "email" => $company->email, 
                        "timestamp" => now(), 
                        "company_id" => $company->company_id
                    );
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                    $company->Authorization = $token;
                endif;
                //end
                
                $data[] = $company;
            }

            $response = [
                'status' => 'success',
                'message' => 'Company listed successfully',
                'Root' => $data
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage() //$e->getLine()
            ];
            $this->response($error, 500);
        }
    }

    //@kiran@03042025#companyselectscreenapp - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
    public function companyUserData_get(){
        try
        {
            $input = $this->input->get();
            $requiredFields = [
                'user_id',
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //Validate Header Auth Token //@kiran@08052025 - Skip new password validation by passing is_screen=1 for company selection list api #socialloginenable
            $decodedToken = $this->authorizationcheck->checkAuthorization(1);
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $login_type = strtolower(trim((string) ($input['login_type'] ?? 'email'))); //@kiran@07042025 - Values : (email, apple, google, outlook)

            $userData = $this->db->from('users u')
                ->select('u.*,c.company_id,c.company_name,u.user_role,c.company_logo,c.super_dashboard_status,c.theme_color,c.font_color')
                ->join('companies c','c.company_id = u.company_id','inner')
                ->where('u.user_id',$input['user_id'])
                ->where('u.deleted_at','0000-00-00 00:00:00')
                ->where('c.deleted_at','0000-00-00 00:00:00')
                ->where('c.company_status',0)
                ->where('u.user_status',0)
                ->get()
                ->row();
            if(empty($userData)) {
                $response = [
                    'status' => 'error',
                    'message' => 'User not found'
                ];
                $this->response($response, 404);
            }
            
            unset($userData->device_android);
            unset($userData->device_iphone);
            unset($userData->outlook_token);
            unset($userData->gmail_id);
            unset($userData->password);

            //User Profile Pic
            $userData->user_avatar = $userData->user_avatar != '' ? site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "profile_pic/" . $userData->user_avatar : site_url() . IMAGES_UPLOAD_DISPLAY_PATH . "user_avatar_default.png";
            
            //Company Logo URL return
            $userData->company_logo_url = site_url() . "assets/image_used/logo_login.png";
            if ($userData->company_logo):
                $company_logo_url = IMAGES_UPLOAD_DISPLAY_PATH . "company_logos/" . $userData->company_logo;
                if (file_exists($company_logo_url)):
                    $userData->company_logo_url = site_url() . $company_logo_url;
                endif;
            endif;

            //Generate Auth Token
            //@kiran@21082026#mfaChallenge - When this selection will be gated by an OTP (the same
            //condition used below to send it), the JWT is minted but not written to
            //users.Authorization yet, so it stays inert until api/v4/verify_otp succeeds.
            $mfa_pending_token = null;
            if (!$userData->Authorization):
                $tokenArg = array(
                    "user_id" => $userData->user_id,
                    "email" => $userData->email,
                    "timestamp" => now(),
                    "company_id" => $userData->company_id
                );
                if ($login_type && $login_type == 'email' && $userData->enable_mfa == 1) {
                    $token = AUTHORIZATION::generateToken($tokenArg);
                    $mfa_pending_token = $token;
                } else {
                    $token = $this->User->saveGenerateJwtToken($tokenArg);
                }
                $userData->Authorization = $token;
            endif;
            
            //Return Selected Module Data
            $userData->selected_module_detail = isset($userData->device_type) && strtolower($userData->device_type) == 'iphone' ? (object)array() : null; //@mitesh@08022025
            if ($userData->selected_module_id) {
                $userData->selected_module_detail = $this->Sitefunction->fetchData("modules", array("module_id" => $userData->selected_module_id, "deleted_at" => "0000-00-00 00:00:00"), "module_id,module_name,module_type,selected_tab_id,selected_page_id,is_plant_asset,is_aggregator,weld_insight_status")[0] ?? (strtolower($userData->device_type) == 'iphone' ? (object)array() : null); //@mitesh@08022025
            }
            
            //@kiran@07042025 - SSO: no MFA / password gates after company select (web + app)
            $userData->login_type = $login_type;
            $userData = $this->User->applySocialLoginApiFlags($userData, $login_type);

            //@kiran@08052025 - Send OTP to mobile if MFA enabled #socialloginenable
            if ($login_type === 'email' && $userData->enable_mfa == 1) {
                if (!$this->sendOTP($userData, $mfa_pending_token)) {
                    $message = !empty($userData->mfa_otp_error)
                        ? $userData->mfa_otp_error
                        : 'Unable to send OTP. Please contact your IT Admin.';
                    $this->response([
                        'status' => 'error',
                        'message' => $message,
                        'Root' => null,
                    ], 200);
                    return;
                }
            }

            // @kiran@17102025 - Update device tokens for push notifications
            if (!empty($input['device_token']) && !empty($input['device_type'])) 
            {
                $deviceType = strtolower(trim($input['device_type']));
                $deviceToken = trim($input['device_token']);
                $updateData = [
                    "last_logged_in" => CURRENT_DATETIME,
                    "device_android" => "",
                    "device_iphone" => ""
                ];
                // Set token only for the specified device type
                if ($deviceType === 'android') {
                    $updateData['device_android'] = $deviceToken;
                } elseif ($deviceType === 'iphone') {
                    $updateData['device_iphone'] = $deviceToken;
                }
                $this->Sitefunction->updateData("users", "user_id", $input['user_id'], $updateData);
            }else{
                $updateData = [
                    "last_logged_in" => CURRENT_DATETIME,
                ];
                $this->Sitefunction->updateData("users", "user_id", $input['user_id'], $updateData);
            }
            // end device token update

            //@kiran@25082026#forcedPasswordReset - Native app after company select when MFA was not triggered
            $deviceType = strtolower(trim((string) ($input['device_type'] ?? '')));
            if ($this->User->isNativeAppClient($deviceType)
                && !$this->User->isSocialLoginType($login_type)
                && empty($userData->dataValue)
                && empty($userData->email_encrypted)) {
                $userData = $this->User->applyNativePasswordResetFlags($userData);
            }

            $response = [
                'status' => 'success',
                'message' => 'User detail listed',
                'Root' => $userData
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage() //$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
    
    //@kiran@25082026#mobileMfaOtp - SMS MFA via mobile_otp_sessions; same otp_session_token contract.
    private function sendOTP($userData, $pending_token = null){
        try{
            $this->load->model('OtpServiceModel');

            $otpResult = $this->OtpServiceModel->sendMfaOtp($userData->user_id, $pending_token, [
                'ip_address'  => $this->input->ip_address(),
                'user_agent'  => $this->input->user_agent(),
                'device_type' => $this->input->post('device_type'),
            ]);

            if (($otpResult['body']['status'] ?? '') === 'success'
                && !empty($otpResult['body']['Root']['otp_session_token'])) {
                $sessionToken = $otpResult['body']['Root']['otp_session_token'];
                $userData->email_encrypted = $sessionToken;
                $userData->dataValue       = $sessionToken;
                $userData->masked_mobile   = $otpResult['body']['Root']['masked_mobile'] ?? null;
                return true;
            }

            $userData->mfa_otp_error = $otpResult['body']['message'] ?? 'Unable to send OTP. Please contact your IT Admin.';
            return false;

        }catch(Exception $e){
            $userData->mfa_otp_error = 'Unable to send OTP. Please contact your IT Admin.';
            return false;
        }
    }
}
?>