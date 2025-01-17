<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

class LoginController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User');
        $this->load->helper('custom'); //Load the custom helper
    }

    public function login()
    {
        $previousURL = $_SERVER['HTTP_REFERER'];
        $endpoint = end(explode("/", $previousURL));
        $excludedEndpoints = [
            'logout',
            'signup',
            'login',
            'google',
            'outlook',
            'signin'
        ];

        if ($previousURL && !in_array($endpoint, $excludedEndpoints)) {
            $this->session->set_userdata('referrer_url', $previousURL);
        } else {
            $this->session->unset_userdata('referrer_url');
        }

        if (isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("admin/dashboard", 'refresh');
            die();
        } else {
            //@kiran@23092024#usersessionlogout
            if ($this->input->get('returnMsg')):
                $this->session->set_flashdata('error', $this->input->get('returnMsg'));
            endif;
            //end
            $this->load->view('user/login/login');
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

        $password_en = $this->Sitefunction->encrypt($password);
        $res = $this->CommonConnectionModel->login_admin($email, $password_en);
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

    public function loginAction()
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

    public function logout_03102024()
    {
        $this->load->helper('cookie'); //@maulik@21092024 - manually clear cookie when user logout
        $usid = $this->session->userdata['user_logs']['logged_user_id'];
        $updateData['session_logout_datetime'] = date('Y-m-d H:i:s');

        $this->CommonConnectionModel->updateLogs('login_logs', $updateData, 'id', $usid);

        $this->output->set_header('Last-Modified: ' . gmdate("D, d M Y H:i:s") . ' GMT');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
        $this->session->unset_userdata('is_user_logged_in');
        $this->session->unset_userdata('company_data');
        $this->session->unset_userdata('token');
        $this->session->sess_destroy();
        delete_cookie('workflow_listing_datatable_state'); //@maulik@21092024 - manually clear cookie of workflow_listing when user logout
        redirect('login', 'refresh');
    }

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

        // Regenerate the session ID
        $this->session->sess_regenerate();

        // Redirect to the login page
        redirect('login');
    }

    public function resetpassword()
    {
        $link = $this->input->get("link");

        if ($link != '') {
            $user_id = $this->Sitefunction->decrypt($link);
            $user_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $user_id);
            if ($user_data != '') {
                $data['user_id'] = $user_id;
                $this->load->view('user/login/resetpassword', $data);
            } else {
                echo "User Not Exits";
            }
        }
    }

    public function resetpassword_action()
    {
        $user_id = $this->input->post("user_id");
        $password = $this->input->post("password");

        if ($user_id && $password) {
            $password = $this->Sitefunction->encrypt($password);
            $update_pass = array("password" => $password);
            $update_pass['password_updated_at'] = CURRENT_DATETIME; //@kiran@23092024#usersessionlogout
            $this->CommonConnectionModel->updateData("users", "user_id", $user_id, $update_pass);
            $this->session->set_flashdata('success', 'Password changed Successfully.');
            redirect("/login");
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
            $token = generate_csrf_token();
            $data['csrf'] = $token;
            $this->load->view('user/login/register',$data);
        }
    }

    public function registerUserStore()
    {
        //Validate CSRF token
        $csrfToken = trim($this->input->post('csrf_token'));
        $cookieCsrfToken = $_COOKIE['custom_csrf_token'];
        generate_csrf_token();
        if ($csrfToken != $cookieCsrfToken) {
            show_error('The action you have requested is not allowed.', 403);
            die;
        }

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
            $token = generate_csrf_token();
            $data['csrf'] = $token;
            $this->load->view('user/login/register', $data);
        } else {

            // $company_name = clean_string(trim($this->input->post('company_name')));
            $company_name = (trim($this->input->post('company_name')));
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


            if ($company_name != '' && $firstname != '' && $email != '') {

                $id = $id != null && $id != '' ? $id : null;
                $company_already = $this->CommonConnectionModel->checkValueAlreadyExits("companies", "company_name", $company_name, "company_id", $id);

                if ($company_already != '') {
                    $this->session->set_flashdata('error', 'This company already registered with us.');
                    redirect($_SERVER['HTTP_REFERER']);
                }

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
                    $password_en = $this->Sitefunction->encrypt($password);

                    $insert_admin = array(
                        "company_id" => $company_id,
                        "firstname" => $firstname,
                        "lastname" => $lastname,
                        "email" => $email,
                        "password" => $password_en,
                        "user_role" => 2,
                        "user_status" => 0,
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

    public function checkEmailAlready()
    {
        $email = $this->input->get("email");
        $user_id = $this->input->get("user_id");
        if ($email) {
            $data = $this->CommonConnectionModel->checkValueAlreadyExits("users", "email", $email, "user_id", $user_id);
        }
        echo $data ? 'false' : 'true';
    }

    public function checkCompanyAlready()
    {
        $company_name = $this->input->get("company_name");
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

    public function forgetPassword()
    {
        $email = $this->input->get("email");
        $post_data = array("email" => $email);
        $url = site_url() . "api/v1/forgotpassword";
        $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

        if ($api_response && $api_response->status != "success") {
            $this->session->set_flashdata('error', $api_response->message);
        } else {
            $this->session->set_flashdata('success', $api_response->message);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }
}
