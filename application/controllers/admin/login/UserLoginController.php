<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class UserLoginController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        //@gunjan@10092024 - #vaptreport - Absence of Rate Limit on Sending Password Reset Link
        // $this->load->helper('ratelimit');
        // limitRequests($this->input->ip_address());
        //@end        
    }

    public function login()
    {
        $previousURL = '';
        $isClear = (isset($_GET['clear']) && $_GET['clear'] == 1) ? true : false;
        if (!$isClear && isset($_SERVER['HTTP_REFERER'])) {
            $previousURL = $_SERVER['HTTP_REFERER'];
        }
        // Fixed version - store explode result in variable first
        $pathParts = explode("/", $previousURL);
        $endpoint = end($pathParts);

        $excludedEndpoints = [
            'logout',
            'signup',
            'login',
            'google',
            'outlook',
            'signin'
        ];

        //@kiran@19022026 - URLs that should NOT be stored
        $excludedUrlPatterns = [
            'query/view_file/ems',
            'query/view_file/filter',
            'query/view_file/iot',
            'admin/mandatoryPasswordAlert',
            'user/reset/mandatorypassword',
            'user/reset/newpassword',
            'user/resetpassword'
        ];
        $shouldExclude = false;
        // Check endpoint exclusion
        if (in_array($endpoint, $excludedEndpoints)) {
            $shouldExclude = true;
        }
        // Check URL pattern exclusion
        foreach ($excludedUrlPatterns as $pattern) {
            if (strpos($previousURL, $pattern) !== false) {
                $shouldExclude = true;
                break;
            }
        }
 
        if ($previousURL && !$shouldExclude) {
            $this->session->set_userdata('referrer_url', $previousURL);
        } else {
            $this->session->unset_userdata('referrer_url');
        }

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("admin/dashboard", 'refresh');
            die();
        } else {
            //@kiran@23092024#usersessionlogout
            $returnMsg = $this->input->get('returnMsg') ? strip_tags($this->input->get('returnMsg')) : '';
            if ($returnMsg):
                $this->session->set_flashdata('error', $returnMsg);
            endif;
            //end
            $this->load->view('login/login');
        }
    }

    public function loginAction_17052022()
    {
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        if (!$email && !$password) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin', 'refresh');
            die();
        }

        $res = $this->CommonConnectionModel->login_admin($email, $password);
        // echo "<pre>";print_r($res);exit;
        if (!$res) {
            $usrres = $this->CommonConnectionModel->getIdWiseData("users", "email", $email);
            if ($usrres && $usrres->user_status == 1) {
                $this->session->set_flashdata('error', 'You are not allowed to login into app as your account has been disabled by admin.');
            } else {
                $this->session->set_flashdata('error', 'Incorrect Credentials.');
            }
            redirect('admin', 'refresh');
            die();
        }

        if ($res->company_id != 0) {
            $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $res->company_id);
            if ($company_data != '' && $company_data->company_status == 1) {
                $this->session->set_flashdata('error', 'Your account is pending.');
                redirect('login', 'refresh');
            }
        }

        $session_data = array(
            'USER_ID' => $res->user_id,
            'USER_NAME' => $res->firstname . " " . $res->lastname,
            'USER_EMAIL' => $res->email,
            'logged_in' => TRUE,
            'SITE_ID' => $res->site_id,
            'PLANT_ID' => $res->plant_id,
            'USER_ROLE' => $res->user_role,
            'user_avatar' => $res->user_avatar
        );

        if (in_array($res->user_role, array(2, 3, 4, 5, 6, 7))) {
            $company_session = array("company_id" => $res->company_id, "company_name" => $company_data->company_name, "company_logo" => $company_data->company_logo, "super_dashboard_status" => $company_data->super_dashboard_status);
            $this->session->set_userdata('company_data', $company_session);
        }

        $this->session->set_userdata('is_user_logged_in', $session_data);
        $this->session->set_flashdata('success', 'Login Successfully.');

        if ($res->user_role == 1) {
            redirect("admin/company/list");
        }
        if ($res->user_role == 7) {
            redirect("admin/digital/twin");
        }

        redirect("admin/dashboard");
    }

    public function loginAction_backup04Nov2024()
    {
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        if (!$email && !$password) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('admin', 'refresh');
            die();
        }

        $post_data = array("email" => $email, "password" => $password, "is_admin" => 1);
        $url = site_url() . "api/v1/login";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");
        if ($api_response && $api_response->status != "success") {
            $this->session->set_flashdata('error', $api_response->message);
            $this->session->set_flashdata('email', $email); // @maulik@17072024 - store email in session if email and password not metched and show in email text box
            redirect($_SERVER['HTTP_REFERER']);
        }

        $login_data = $api_response->Root;

        $session_data = array(
            'USER_ID' => $login_data->user_id,
            'SITE_ID' => $login_data->site_id,
            'USER_NAME' => $login_data->firstname . " " . $login_data->lastname,
            'USER_EMAIL' => $login_data->email,
            'logged_in' => TRUE,
            'USER_ROLE' => $login_data->user_role,
            'user_avatar' => $login_data->user_avatar,
            'user_type' => $login_data->user_type,
            "token" => $login_data->Authorization,
            'group_id' => $login_data->group_id, //@maulik@29-08-2024 ##userpersona
            "last_password_update" => $login_data->password_updated_at //@kiran@23092024#usersessionlogout
        );
        // echo "<pre>";print_r($session_data);exit();
        $this->session->set_userdata('is_user_logged_in', $session_data);

        $company_data = $this->CommonConnectionModel->getIdWiseData("companies", "company_id", $login_data->company_id);
        //@gunjan@11062024-Add theme-color in company data session
        $company_session = array("company_id" => $login_data->company_id, "company_name" => $company_data->company_name, "company_logo" => $company_data->company_logo, "super_dashboard_status" => $company_data->super_dashboard_status, "theme_color" => $company_data->theme_color);
        $this->session->set_userdata('company_data', $company_session);

        $this->session->set_flashdata('success', 'Login Successfully.');

        //code added
        $logArr = array(
            'refuser_id' =>  $login_data->user_id,
            'email' => $login_data->email,
            'ip_address' => $this->input->ip_address(),
            'session_intial_datetime' => date('Y-m-d H:i:s')
        );


        $usrid = $this->CommonConnectionModel->insertLogs("login_logs", $logArr);

        $this->session->set_userdata('user_logs', array('logged_user_id' => $usrid));

        #Check if referrer_url (Previous url before login page) was set or nor
        $referrer_url = $this->session->userdata('referrer_url');
        if ($referrer_url) {
            $selectedModuleId = null;

            $urlParts = parse_url($referrer_url);
            $emailLogId = null;

            // Check if the URL has a query string
            if (isset($urlParts['query'])) {
                parse_str($urlParts['query'], $query);

                if (isset($query['module_id']) && $query['module_id']) { #At first check for module_id is exist in query string or not
                    // Retrieve the value of email_log_id parameter
                    $selectedModuleId = $query['module_id'];
                } else if (isset($query['session_module_id']) && $query['session_module_id']) { #@mitesh@13082024 - if session_module_id found from url and assign its value to selectedModulId (Case is :: when user click on email link having session_module_id then set its session acordingly)
                    // Retrieve the value of session_module_id parameter
                    $selectedModuleId = $query['session_module_id'];
                }
                // Check if email_log_id parameter exists in the query string
                else if (isset($query['email_log_id']) && $query['email_log_id']) {
                    // Retrieve the value of email_log_id parameter
                    $emailLogId = $query['email_log_id'];
                }
            }

            #As a priority we check that if link has query string value with key email_log_id exist or not
            #if exist then based on that we will get module_id from email_logs
            if ($emailLogId) {
                $emailLogData = $this->EmailModel->getEmailLog($emailLogId);
                if ($emailLogData && isset($emailLogData->module_id)) {
                    $selectedModuleId = $emailLogData->module_id;
                }
            } else if (!$selectedModuleId) {
                #get user last selected module id
                $webSessionModuleId = $this->User->getSessionModuleId($login_data->user_id);
                if ($webSessionModuleId && isset($webSessionModuleId->web_session_module_id)) {
                    $selectedModuleId = $webSessionModuleId->web_session_module_id;
                }
            }

            if ($selectedModuleId) {
                $moduleData = $this->CommonConnectionModel->getIdWiseData("modules", "module_id", $selectedModuleId);

                if ($moduleData) {
                    $sessionData = $this->session->userdata("is_user_logged_in");

                    #Set last selected module data into session
                    $sessionData['module_id'] = $moduleData->module_id;
                    $sessionData['module_insert_id'] = $moduleData->module_id;
                    $sessionData['module_name'] = $moduleData->module_name;
                    $sessionData['selected_module'] = $moduleData->module_type;
                    $sessionData['module_type'] = $moduleData->module_type;
                    $sessionData['module_group_id'] = $moduleData->module_group_id;
                    $sessionData['is_plant_asset'] = $moduleData->is_plant_asset;
                    $sessionData['is_aggregator'] = $moduleData->is_aggregator;
                    $sessionData['module_weld_dashboard'] = $moduleData->weld_insight_status;
                    $this->session->set_userdata('is_user_logged_in', $sessionData);
                    redirect($referrer_url);
                }
            } else {
                //redirect($referrer_url);
                redirect("admin/dashboard"); //@kiran@11072024 - IF module id not found in reference url then always direct user to dashboard screen
            }
            redirect("admin/dashboard");
        } else if ($login_data->user_role == 1) {
            redirect("admin/company/list");
        } else if ($login_data->user_role == 7) {
            // redirect("admin/digital/twin");
            redirect("admin/dashboard"); // @maulik@18072024 - redirect to module list screen if user role is 7:IT Admin
        } else {
            redirect("admin/dashboard");
        }
    }

    public function loginAction()
    {
        $email = trim($this->input->post('email'));
        $password = trim($this->input->post('password'));

        if (!$email && !$password) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect('login', 'refresh');
            die();
        }
        $ip_address = $this->input->ip_address();//die;
        $post_data = array("email" => $email, "password" => $password, "is_admin" => 1, "ip_address" =>$ip_address);
        //$post_data = array("email" => $email, "password" => $password, "is_admin" => 1);
        $url = site_url() . "api/v1/login";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        // echo "<pre>";print_r($api_response);exit;
        
        //@kiran@25082026#forcedPasswordReset - Admin/forgot flow: show reset screen before MFA or dashboard
        if ($api_response && $api_response->newstatus == "reset_password_required") {
            $redirectUrl = $api_response->Root->redirect_url ?? site_url('login');
            $this->session->set_flashdata('success', $api_response->message ?? 'Please change your password to continue.');
            redirect($redirectUrl);
        }
        //@end

        //@gunjan@14102024 - MFA feature
        if ($api_response && $api_response->newstatus == "otp_success") {
            $otp_verification_url = site_url('user/verifyOtp');

            //@kiran@25082026#mobileMfaOtp - Store the opaque otp_session_token and masked mobile
            //for the dedicated MFA verification screen (api/v1/auth/otp/*).
            $this->session->set_flashdata('success', $api_response->message);
            $this->session->set_userdata('otp_session_token', $api_response->Root->dataValue);
            $this->session->set_userdata('otp_masked_mobile', $api_response->Root->masked_mobile ?? '');
            redirect($otp_verification_url);
        }
        //@end

        if ($api_response && $api_response->status != "success") {
            $this->session->set_flashdata('error', $api_response->message);
            $this->session->set_flashdata('email', $email); // @maulik@17072024 - store email in session if email and password not metched and show in email text box
            //redirect($_SERVER['HTTP_REFERER']);
            redirect('login');
        }

        $login_data = $api_response->Root;

        //@kiran@23052025
        if(!$login_data){
            $this->session->set_flashdata('error', 'Login data not found');
            redirect('login');
        }
        //end

        // create/update a profile @mitesh@mixpanel
        $this->MixPanelModal->setupProfile($login_data);
        //@mitesh@mixpanel - Track Activity
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Login',
            array(
                'Name' => $login_data->firstname . " " . $login_data->lastname,
                "Email" => $login_data->email
            )
        );

        $login_data->type = '';

        //@kiran@08052025 - Feature - Company Listing to be shown if IT Admin mapped with multiple companies - API
        if($login_data->is_companyselect_screen == 1){
            $this->session->set_userdata('login_email_id', $login_data->email);
            $this->session->set_userdata('login_user_id', $login_data->user_id);
            $this->session->set_userdata('is_sociallogin', false);
            redirect("admin/user/outlook/OutlookLoginController/selectCompany");
        }
        //end

        //@gunjan@29102024 - check 90 Days Password Update
        if ($login_data->enable_password == 1) {
            //@gunjan@26092024 - 90 days password Validation
            $encrypt_user_id = $this->User->checkPasswordChange($login_data);
            if ($encrypt_user_id) { //echo "hello";die;
                $login_data->is_new_password = "1";
                $login_data->is_new_password_Msg = 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.';
                redirect("user/reset/newpassword/" . $encrypt_user_id);
            }
        }


        $this->User->process_login($login_data);
    }

    // public function logout()
    // { 
    //     $this->load->helper('cookie'); //@maulik@21092024 - manually clear cookie when user logout
    //     $usid = $this->session->userdata['user_logs']['logged_user_id'];
    //     $updateData['session_logout_datetime'] = date('Y-m-d H:i:s');

    //     $this->CommonConnectionModel->updateLogs('login_logs', $updateData, 'id', $usid);

    //     $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
    //     $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    //     $this->output->set_header('Pragma: no-cache');
    //     $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    //     $this->session->unset_userdata('is_user_logged_in');
    //     $this->session->unset_userdata('company_data');
    //     $this->session->unset_userdata('token');
    //     $this->session->sess_destroy();
    //     delete_cookie('workflow_listing_datatable_state'); //@maulik@21092024 - manually clear cookie of workflow_listing when user logout
    //     redirect('login', 'refresh');
    // }

    //@kiran@03102024 - Bug - Sometimes we have to log out twice. The logout button doesn't work on the first attempt.
    public function logout()
    {

        //Update logout logs
        $updateData = ['session_logout_datetime' => CURRENT_DATETIME];
        $user_id = $this->session->unset_userdata('is_user_logged_in')['USER_ID'];
        $this->CommonConnectionModel->updateLogs('login_logs', $updateData, 'id', $user_id);

        //Delete session data from database
        $sessionId = session_id();
        $this->db->where('id', $sessionId);
        $this->db->delete('ci_sessions');

        //Destroy session
        $this->session->unset_userdata('is_user_logged_in');
        $this->session->unset_userdata('company_data');
        $this->session->unset_userdata('token');

        //Delete-cookie
        $this->load->helper('cookie');
        delete_cookie('workflow_listing_datatable_state');

        //Delete all cookies and session @mitesh@05122024
        delete_cookie('get_ttm_previous_url_cookie');
        $this->session->unset_userdata('referrer_url');
        $this->session->unset_userdata('is_sociallogin');

        // Regenerate the session ID
        $this->session->sess_regenerate();
        
        redirect('login?clear=1');
    }

    public function resetpassword_10022026()
    {
        $link = $this->input->get("link");
        // @gunjan@26112024 - #vaptreport - Reset Password link can be used multiple times
        $explodeUserId = explode('-',$link);
        $link = $explodeUserId[1];

        if ($link != '') {
            $user_id = $this->Sitefunction->decrypt($link);
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
            if ($user_data != '') {
                $data['user_id'] = $user_id;
                $this->load->view('login/resetpassword', $data);
            } else {
                echo "User Not Exits";
            }
        }
    }

    public function resetpassword_action_10022026()
    {
        $user_id = $this->input->post("user_id");
        $password = $this->input->post("password");
        $confirmpassword = $this->input->post("confirmpassword");

        // @gunjan@30092024 - Call the custom helper function to validate the password
        $validation = validate_password($password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect($_SERVER['HTTP_REFERER']);
        }
            //@end

        // @gunjan@10092024 - #vaptreport - update is_reset_password to 1 when forgot link is sent - Reset Password link can be used multiple times
        $user_data = $this->Sitefunction->fetchData("users", array("user_id" => $user_id))[0] ?? '';
        $resetPasswordStatus = $user_data->is_reset_password;
        //@end

        if ($user_id && $password) {
            if($password == $confirmpassword)
            {
                // @gunjan@10092024 - #vaptreport - is_reset_password=1 means reset link is active
                if($resetPasswordStatus == 1)
                {
                    $matchdata = $this->db->query("SELECT password FROM users WHERE user_id = " . $user_id);
                    if ($matchdata->num_rows() > 0) {
                        $currentPassword = $matchdata->row()->password; //@mitesh@28102024
                        //@kiran@22082026#passwordHashMigration - compare via password_verify(), bcrypt hashes are salted and never equality-matchable
                        if (!$this->Sitefunction->verifyPassword($password, $currentPassword)) //@mitesh@28102024
                        {
                            // @gunjan@20092024 - Call the custom helper function to validate the password
                            $validation = validate_password($password);
                            if ($validation !== true) {
                                // session_start();
                                // $this->session->set_flashdata('error', $validation);
                                redirect($_SERVER['HTTP_REFERER'] . '&errormsg=' . $validation);
                            }
                            //@end
                            $update_pass = array("password" => $this->Sitefunction->hashPassword($password));
                            $update_pass['password_updated_at'] = CURRENT_DATETIME; //@kiran@23092024#usersessionlogout
                            $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $update_pass);

                            $updateResetPasswordStatus = array("is_reset_password" => 0,"is_new_password" => 0); //@gunjan@10122024 - Change mandatory password status  is_new_password from enabled to disabled.
                            $this->Sitefunction->updateData("users","user_id",$user_id,$updateResetPasswordStatus);

                            $this->session->set_flashdata('success', 'Password changed Successfully.');
                            redirect("/login");
                        } else {
                            //@mitesh@28102024
                            $this->session->set_flashdata('error', 'The new password cannot be the same as your old password. Please try a different one.');
                            redirect($_SERVER['HTTP_REFERER']);
                        }
                    }
                }
                else{
                    $this->session->set_flashdata('error','Sorry!! This link has been expired.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
            else{
                $this->session->set_flashdata('error','New password and confirm password does not match');
                    redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    //Bhavesh
    public function registerUser()
    {
        if ($this->session->userdata('is_user_logged_in')) {
            redirect("admin/dashboard", 'refresh');
        } else {
            //Generate Custom Csrf Token
            //$token = generate_csrf_token("custom_csrf_token_login_controller");
            //$data['csrf'] = $token;
            $this->load->view('login/register');
        }
    }

    public function registerUserStore()
    {
        //Validate CSRF token
        //validateCsrf("custom_csrf_token_login_controller");
        // Load form validation library
        $this->load->library('form_validation');
        // Set validation rules for text input
        $this->form_validation->set_rules(
            'company_name',
            'Company Name',
            'required|trim|strip_tags|min_length[3]|max_length[100]|is_unique[companies.company_name]',
            array(
                'is_unique' => 'The %s is already taken. Please choose a different company name.'
            )
        );
        $this->form_validation->set_rules('firstname', 'First Name', 'required|trim|strip_tags|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('lastname', 'Last Name', 'required|trim|strip_tags|min_length[3]|max_length[100]');
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|strip_tags|min_length[3]|max_length[100]|is_unique[users.email]',
            array(
                'is_unique' => 'The %s is already taken. Please choose a different email.'
            )
        );

        // Check if validation is successful
        if ($this->form_validation->run() == FALSE) {
            // Validation failed, show errors
            //$token = generate_csrf_token("custom_csrf_token_login_controller");
            //$data['csrf'] = $token;
            $this->load->view('login/register');
        } else {
            $company_name = clean_string(trim($this->input->post('company_name')));
            $company_postal_code = trim($this->input->post('company_postal_code'));
            $company_address = trim($this->input->post('company_address'));
            $industry_id = trim($this->input->post('industry_id'));
            $company_logo = trim($this->input->post('company_logo'));

            $firstname = clean_string(trim($this->input->post('firstname')));
            $lastname = clean_string(trim($this->input->post('lastname')));
            $email = trim($this->input->post('email'));
            $password = trim($this->input->post('password'));
            $company_base_url = trim($this->input->post('company_base_url'));

            $id = trim($this->input->post('company_id'));
            $company_admin_id = trim($this->input->post('company_admin_id'));

            $register_admin = trim($this->input->post('register_admin'));

            // @gunjan@03102024 - Call the custom helper function to validate the password
            if ($password) {
                $validation = validate_password($password);
                if ($validation !== true) {
                    $this->session->set_flashdata('error', $validation);
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
            //@end

            if ($company_name != '' && $firstname != '' && $email != '') {

                $id = $id != null && $id != '' ? $id : null;
                // $company_already = $this->CommonConnectionModel->checkValueAlreadyExits("companies", "company_name", $company_name, "company_id", $id);

                // if ($company_already != '') {
                //     $this->session->set_flashdata('error', 'This company already registered with us.');
                //     redirect($_SERVER['HTTP_REFERER']);
                // }

                //@mitesh@mixpanel
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Signup',
                    array(
                        'Name' => $firstname . " " . $lastname,
                        "Email" => $email
                    )
                );

                $insert_company = array(
                    "company_name" => $company_name,
                    "company_postal_code" => $company_postal_code ? $company_postal_code : '',
                    "company_address" => $company_address ? $company_address : '',
                    "industry_id" => $industry_id ? $industry_id : 1,
                    "company_logo" => $company_logo ? $company_logo : '',
                    "company_status" => $register_admin != null && $register_admin != '' ? 0 : 1,
                    "company_base_url" => $company_base_url != null ? $company_base_url : site_url(),
                );

                if ($id) {
                    $insert_company['updated_at'] = CURRENT_DATETIME;
                    $id_update = $this->CommonConnectionModel->updateData("companies", "company_id", $id, $insert_company);
                    $company_id = $id;
                } else {

                    $insert_company['created_at'] = CURRENT_DATETIME;
                    $company_id = $this->CommonConnectionModel->insertData("companies", $insert_company);
                }

                if ($company_id) {
                    $password_en = $this->Sitefunction->hashPassword($password);

                    $insert_admin = array(
                        "company_id" => $company_id,
                        "firstname" => $firstname,
                        "lastname" => $lastname,
                        "email" => $email,
                        "password" => $password_en,
                        "user_role" => 2,
                        "user_status" => 1, //@kiran@10022026 - Mark signup user as in-active
                    );

                    if ($id != null && $id != '') {
                        $insert_company['updated_at'] = CURRENT_DATETIME;
                        $user_id = $this->CommonConnectionModel->updateData("users", "user_id", $company_admin_id, $insert_admin);
                        $user_id = $company_admin_id;
                    } else {
                        $insert_company['created_at'] = CURRENT_DATETIME;
                        $user_id = $this->CommonConnectionModel->insertData("users", $insert_admin);
                    }

                    if ($user_id) {
                        if ($register_admin != null && $register_admin != '') {
                            if ($id != null && $id != '') {
                                $this->session->set_flashdata('success', 'Updated Successfully.');
                                redirect("login");
                            } else {
                                $this->session->set_flashdata('success', 'Inserted Successfully.');
                                redirect("login");
                            }
                        } else {
                            $this->session->set_flashdata('success', 'You are Successfully registerd with us be patient we are review your account and inform you soon.');
                            redirect('admin', 'refresh');
                        }
                    } else {
                        $this->session->set_flashdata('error', 'Register Fail.');
                        if ($register_admin != null && $register_admin != '') {
                            redirect($_SERVER['HTTP_REFERER']);
                        } else {
                            redirect('signup', 'refresh');
                        }
                    }
                } else {
                    $this->session->set_flashdata('error', 'Something went wrong.');
                    if ($register_admin != null && $register_admin != '') {
                        redirect($_SERVER['HTTP_REFERER']);
                    } else {
                        redirect('signup', 'refresh');
                    }
                }
            } else {
                $this->session->set_flashdata('error', 'Please fill all field.');
                if ($register_admin != null && $register_admin != '') {
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    redirect('user/signup');
                }
            }
        }
    }

    public function checkEmailAlready_26032025()
    {
        $email = $this->input->get("email");
        $user_id = $this->input->get("user_id");
        if ($email) {
            $data = $this->CommonConnectionModel->checkValueAlreadyExits("users", "email", $email, "user_id", $user_id);
        }
        echo $data ? 'false' : 'true';
    }

    //@kiran@26032025 - Company wise unique email
    public function checkEmailAlready()
    {
        $email = $this->input->get("email");
        $user_id = $this->input->get("user_id");
        $company_id = $this->input->get("company_id");
        
        //@kiran@24042025-Improvement - New registration for company can use same email id also Admin
        $register_admin = $this->input->get("register_admin");
        if($register_admin == 'yes' && !$company_id){
            echo 'true';
            return;
        }
        //end@kiran

        if ($email) {
            $this->db->select("email");
            $this->db->from("users");
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $this->db->where("email", $email);

            if (!empty($company_id)) {
                $this->db->where("company_id", $company_id);
            }

            if (!empty($user_id)) {
                if(!is_numeric($user_id)){//@kiran@10042025
                    $user_id = $this->Sitefunction->decrypt($user_id);//@gunjan@18112024 - Decrypt user id
                }
                $this->db->where("user_id !=", $user_id);
            }

            $query = $this->db->get();
            $data = $query->row(); // Fetch single row instead of unnecessary full result set

            log_message("debug",$this->db->last_query());

            echo $data ? 'false' : 'true';
            
            return; // Exit to prevent extra processing
        }

        echo 'true'; // Default to true if no email provided
    }


    public function checkCompanyAlready()
    {
        $company_name = $this->input->get("company_name");
        //@maulik@03122024 ## check if company name is changed or not
        $currentCompanyName = $this->input->get('current_company_name');
        if ($company_name === $currentCompanyName) {
            echo 'true'; // Skip validation if the name matches the current name
            return;
        }
        //end
        $data = $this->CommonConnectionModel->checkValueAlreadyExits("companies", "company_name", $company_name, null, null);
        echo $data ? 'false' : 'true';
    }

    public function checkEmployeeIdAlready()
    {
        $employee_id = $this->input->get("employee_id");
        $emp_id_prefix = $this->input->get("emp_id_prefix");
        $emp_id_prefix = $emp_id_prefix ?? "";
        $user_id = $this->input->get("user_id");
        $check_arg = array("employee_id" => $emp_id_prefix . $employee_id, "deleted_at" => "0000-00-00 00:00:00");
        if ($user_id):
            $check_arg['user_id !='] = $user_id;
        endif;
        $data = $this->Sitefunction->fetchData("users", $check_arg, "user_id")[0] ?? "";
        echo $data ? 'false' : 'true';
    }

    public function checkUserEmailAlready()
    {
        $email = $this->input->get("email");
        $phone = $this->input->get("phone");

        $this->load->model('Signup');

        $data = $this->Signup->checkUserCredential($email, $phone);
        if ($data) {
            echo 'false';
        } else {
            $temp = $this->Signup->checkUserInTemp($email, $phone);
            if ($temp) {
                echo 'false';
            } else {
                echo 'true';
            }
        }
    }

    public function forgetPassword_10022026()
    {
        //@gunjan@10092024 - #vaptreport - Absence of Rate Limit on Sending Password Reset Link
        //$this->load->helper('ratelimit_helper');

        // Get the user's IP address
        //$ip_address = getIpAddress(); // Use your existing function or $_SERVER['REMOTE_ADDR']
    
        // Enforce rate limiting: max 3 requests every 5 minutes (300 seconds)
        //limitRequests($ip_address, 3, 300);
        //@end

        //Validate CSRF token
        //validateCsrf("custom_csrf_token_forgot_password");
        $email = $this->input->post("email");

        //@mitesh@170320255#ResetPasswordChanges
        $type = $this->input->post("type");
        $type = $type?$type:"send_reset_link";
        $description = "";
        if($type == "contact_admin")
        {
            $description = $this->input->post('description');
        }

        $post_data = array(
            "email" => $email,
            "type" => $type,
            "description" => $description
        );
        //End-@mitesh@170320255#ResetPasswordChanges

        $url = site_url() . "api/v1/forgotpassword";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        if ($api_response && $api_response->status != "success") {
            $this->session->set_flashdata('email', $email);
            $this->session->set_flashdata('error', $api_response->message);
        } else {
            //@mitesh@mixpanel
            $this->MixPanelModal->trackActivity(
                $this->user_id,
                'Forgot Password',
                array(
                    "Email" => $email
                )
            );

            $this->session->set_flashdata('success', $api_response->message);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function forgotPassword()
    {
        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("admin/dashboard", 'refresh');
            die();
        } else {
            if ($this->input->get('returnMsg')):
                $this->session->set_flashdata('error', $this->input->get('returnMsg'));
            endif;
            //end
            //$token = generate_csrf_token("custom_csrf_token_forgot_password");
            //$data['csrf'] = $token;
            $this->load->view('login/forgot_password');
        }
    }

    //@gunjan@26092024 - 90 days password Validation
    public function checkPasswordChange($login_data)
    {
        // Check if password_updated_at exists or fallback to created_at
        $checkPasswordDate = $login_data->password_updated_at ?? $login_data->created_at;

        // Check how many days have passed since password was last updated
        $passwordUpdatedAt = strtotime($checkPasswordDate);
        $currentDate = time();
        $daysSinceLastUpdate = ($currentDate - $passwordUpdatedAt) / (60 * 60 * 24); // Convert to days

        // If password is older than 90 days, redirect to reset password page
        if ($daysSinceLastUpdate > 90) {
            $this->session->set_flashdata('error', 'Your password has expired as part of our 90-day security policy. Please update your password to continue accessing your account.');

            // Encrypt user ID and redirect to password reset page
            $encrypt_user_id = $this->Sitefunction->encrypt($login_data->user_id);
            return  $encrypt_user_id;
        }
    }
    //@end

    //@gunjan@30092024 -  function to load verify otp view
    public function verifyOtp()
    {
        $otp_session_token = $this->session->userdata('otp_session_token');
        $otp_masked_mobile = $this->session->userdata('otp_masked_mobile');

        if (empty($otp_session_token)) {
            redirect('login');
        }

        $data['otp_session_token'] = $otp_session_token;
        $data['otp_masked_mobile'] = $otp_masked_mobile;
        $this->load->view('login/verify_otp', $data);
    }

    //@kiran@25082026#mobileMfaOtp - Abandon MFA and return to the sign-in screen
    public function cancelMfaOtp()
    {
        $this->session->unset_userdata('otp_session_token');
        $this->session->unset_userdata('otp_masked_mobile');
        redirect('login');
    }
    //@end

    //@gunjan@16102024 - change password screen for 90 days policy
    public function newPassword($encrypt_user_id)
    {
        $user_id = $this->Sitefunction->decrypt($encrypt_user_id);

        $data['user_id'] = $user_id;
        $data['user_id_new'] = $encrypt_user_id; //@kiran@10022026#impSecurityResetpassword

        //Generate Custom Csrf Token
        //$token = generate_csrf_token("custom_csrf_token_login_controller");
        //$data['csrf'] = $token;
        // $this->load->view('user/login/mandatory_new_password', $data);
        $this->load->view('login/mandatory_new_password', $data); //@mitesh@19112024 - New page for 90 day password page
    }

    public function newPasswordStore()
    {
        //Validate CSRF token
        //validateCsrf("custom_csrf_token_login_controller");
        
        // print_r($this->input->post());
        $user_id = $this->input->post("user_id");
        $password = $this->input->post("password");
        $old_password = $this->input->post("old_password");
        // exit;
        // @gunjan@30092024 - Call the custom helper function to validate the password
        $validation = validate_password($password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect($_SERVER['HTTP_REFERER']);
        }
            //@end

        $user_id = $this->Sitefunction->decrypt($user_id); //@kiran@10022026#impSecurityResetpassword

        if ($user_id && $password && $old_password) {
            $matchdata = $this->db->query("SELECT password FROM users WHERE user_id = " . $user_id);
            if ($matchdata->num_rows() > 0) {
                $currentPassword = $matchdata->row()->password; //@mitesh@28102024
                //@kiran@22082026#passwordHashMigration - compare via password_verify(), bcrypt hashes are salted and never equality-matchable
                if (!$this->Sitefunction->verifyPassword($password, $currentPassword)) //@mitesh@28102024
                {
                    $this->load->model('AuditDashModel');
                    $this->Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
                    $params = array("user_id" => $user_id, 'oldpassword' => $old_password, 'password' => $password);
                    $url  = site_url() . "api/v1/user/changepass";
                    $api_response = $this->Sitefunction->callAPI("POST", $url, $params, $this->Authorization, 'response');
                    if ($api_response->status == 'success') {
                        $successMessage = !empty($api_response->message)
                            ? $api_response->message
                            : 'Your password has been changed successfully. Please log in with your new password.';
                        redirect('login?successMsg=' . rawurlencode($successMessage));
                    } else {
                        $this->session->set_flashdata('error', $api_response->message);
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                    // print_r($api_response);
                    // exit;
                } else {
                    //@mitesh@28102024
                    $this->session->set_flashdata('error', 'The new password cannot be the same as your old password. Please try a different one.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
            else
            {
                //@mitesh@28102024
                $this->session->set_flashdata('error', 'User not found');
                redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            $this->session->set_flashdata('error', 'Something Went Wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    //@kiran@10022026#impSecurityResetpassword
    public function forgetPassword()
    {
        //Validate CSRF token
        //validateCsrf("custom_csrf_token_forgot_password");
        
        // Allow POST only
        if ($this->input->method(TRUE) !== 'POST') {
            show_error('Invalid request method', 405);
        }

        // Input sanitization
        $email = trim($this->input->post('email', TRUE));

        // Basic validation (no enumeration)
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata(
                'success',
                'If your email address is registered with us, you will receive further instructions.'
            );
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Prepare API payload
        $post_data = [
            'email' => $email,
        ];

        // Call updated API
        $url = site_url('api/v1/forgotpassword');
        $api_response = $this->Sitefunction->callAPI(
            'POST',
            $url,
            $post_data,
            $this->Authorization,
            'return_status'
        );

        // Mixpanel (do NOT send email)
        $this->MixPanelModal->trackActivity(
            null,
            'Forgot Password Attempt',
            [
                'Type' => 'email'
            ]
        );

        /*
        * IMPORTANT:
        * Regardless of API response, always show generic success
        * to prevent user enumeration.
        */
        $this->session->set_flashdata(
            'success',
            'If your email address is registered with us, you will receive the password reset instructions.'
        );

        redirect($_SERVER['HTTP_REFERER']);
    }
    public function resetpassword()
    {
        $token = $this->input->get('token', TRUE);

        if (empty($token)) {
            show_error('Invalid password reset link.', 400);
        }

        // Fetch valid token
        $user = $this->db
            ->select('user_id')
            ->where('reset_token', $token)
            ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))
            ->limit(1)
            ->get('users')
            ->row();

        if (!$user) {
            show_error('This password reset link is invalid or expired.', 400);
        }

        // Pass token only (NOT user_id)
        $data['token'] = $token;

        $this->load->view('login/resetpassword', $data);
    }
    public function resetpassword_action()
    {
        $token            = $this->input->post('token', TRUE);
        $password         = $this->input->post('password', TRUE);
        $confirmPassword  = $this->input->post('confirmpassword', TRUE);

        if (empty($token) || empty($password) || empty($confirmPassword)) {
            $this->session->set_flashdata('error', 'Invalid request.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        if ($password !== $confirmPassword) {
            $this->session->set_flashdata('error', 'New password and confirm password do not match.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Password policy
        $validation = validate_password($password);
        if ($validation !== true) {
            $this->session->set_flashdata('error', $validation);
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        // Fetch valid token user
        $user = $this->db
            ->select('user_id, password, email')
            ->where('reset_token', $token)
            ->where('reset_token_expiry >=', date('Y-m-d H:i:s'))
            ->limit(1)
            ->get('users')
            ->row();

        if (!$user) {
            $this->session->set_flashdata('error', 'This reset link has expired or already been used.');
            redirect('/login');
        }

        //@kiran@22082026#passwordHashMigration - compare via password_verify(), bcrypt hashes are salted and never equality-matchable
        // Prevent reuse of old password
        if ($this->Sitefunction->verifyPassword($password, $user->password)) {
            $this->session->set_flashdata(
                'error',
                'The new password cannot be the same as your old password.'
            );
            redirect($_SERVER['HTTP_REFERER']);
        }

        //@bhavesh - 26022026 - password history check
        //@kiran@22082026#passwordHashMigration - 'password' is plaintext (verified against history hashes), 'oldPassword' is already a hash
        $passwordData = [
            'user_id' => $user->user_id,
            'password' => $password,
            'oldPassword' => $user->password
        ];
        $isPasswordUsed = $this->Sitefunction->verifyPasswordHistory($passwordData);
        if($isPasswordUsed == false){
            $this->session->set_flashdata('error', 'You cannot use your previous 5 passwords. Please try a different one.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        //@bhavesh - 26022026 - password history check end

        $newPassword = $this->Sitefunction->hashPassword($password);

        // Update password securely
        $this->db->where('email', $user->email)->update('users', [
            'password'              => $newPassword,
            'password_updated_at'   => date('Y-m-d H:i:s'),
            'reset_token'           => NULL,
            'reset_token_expiry'    => NULL,
            'is_reset_password'     => 0,
            'is_new_password'       => 0,
            'Authorization'         => NULL, // invalidate any active mobile/API session too
        ]);

        // Store log
        $logData = [
            "action" => "Update",
            "table_name" => "users",
            "table_id" => $user->user_id,
            "user_id" => $user->user_id,
            "log_type" => 'user_password_change',
            "additional_data" => "Password has been changed, User id is $user->user_id",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);

        $successMessage = 'Your password has been changed successfully. Please log in with your new password.';
        redirect('login?successMsg=' . rawurlencode($successMessage));
    }
    //end@kiran
}