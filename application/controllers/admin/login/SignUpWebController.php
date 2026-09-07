<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

/**
 * SignUpWebController
 *
 * @kiran@24072026#mobileOtpLogin
 *
 * Web signup screen. Form posts here and registers via POST /api/v1/signup
 * (same pattern as LoginController calling api/v1/login).
 *
 * Error handling uses Post-Redirect-Get so a browser reload does not re-POST
 * (which would fail CSRF with "The action you have requested is not allowed.").
 */
class SignUpWebController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['form', 'url']);
        $this->load->library('form_validation');
        $this->load->model('Sitefunction');
    }

    //@kiran@24072026#mobileOtpLogin - Show web signup form
    public function index()
    {
        if ($this->session->userdata('is_user_logged_in')) {
            redirect('admin/dashboard', 'refresh');
            return;
        }

        // Restore posted values after PRG redirect so set_value() still works.
        $signupForm = $this->session->flashdata('signup_form');
        if (is_array($signupForm)) {
            foreach ($signupForm as $key => $value) {
                $_POST[$key] = $value;
            }
        }

        $token = generate_csrf_token('custom_csrf_token_login_controller');
        $this->load->view('login/register', [
            'csrf'                => $token,
            'signup_field_errors' => $this->session->flashdata('signup_field_errors') ?: [],
        ]);
    }

    //@kiran@24072026#mobileOtpLogin - Validate form then call api/v1/signup
    public function store()
    {
        validateCsrf('custom_csrf_token_login_controller');

        if ($this->session->userdata('is_user_logged_in')) {
            redirect('admin/dashboard', 'refresh');
            return;
        }

        $this->form_validation->set_rules('firstname', 'First Name', 'required|trim|strip_tags|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('lastname', 'Last Name', 'required|trim|strip_tags|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|strip_tags|valid_email|max_length[100]');
        //@kiran@18082026#mobileOtpLogin - Mobile number and country code are optional on web signup
        $this->form_validation->set_rules('country_code', 'Country Code', 'trim');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'trim|strip_tags');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');
        $this->form_validation->set_rules('rpassword', 'Confirm Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $this->reloadSignupForm(null, true);
            return;
        }

        $password = trim($this->input->post('password'));
        $passwordValidation = validate_password($password);
        if ($passwordValidation !== true) {
            $this->reloadSignupForm($passwordValidation);
            return;
        }

        $countryCode  = trim((string) $this->input->post('country_code'));
        $mobileNumber = normalize_mobile_number($this->input->post('mobile_number'));

        //@kiran@18082026#mobileOtpLogin - Validate only when mobile is provided
        $mobileValidation = validate_mobile_number($countryCode, $mobileNumber, [
            'required' => false,
            'require_country_code' => false,
        ]);
        if ($mobileValidation !== true) {
            $this->reloadSignupForm($mobileValidation);
            return;
        }

        //@kiran@24072026#mobileOtpLogin - Call shared app signup API (same pattern as loginAction -> api/v1/login)
        $post_data = array(
            'firstname'    => clean_string(trim($this->input->post('firstname'))),
            'lastname'     => clean_string(trim($this->input->post('lastname'))),
            'email'        => trim($this->input->post('email')),
            'phone'        => $mobileNumber,
            'country_code' => $countryCode,
            'password'     => $password,
        );
        $url = site_url() . 'api/v1/signup';
        $api_response = $this->Sitefunction->callAPI('POST', $url, $post_data, $this->Authorization, 'return_status');

        if ($api_response && isset($api_response->status) && $api_response->status === 'success') {
            $this->session->set_flashdata(
                'success',
                !empty($api_response->message)
                    ? $api_response->message
                    : 'Your registration has been done successfully. Your account is under review.'
            );
            redirect('login');
            return;
        }

        $this->reloadSignupForm(
            (!empty($api_response) && !empty($api_response->message))
                ? $api_response->message
                : 'Registration failed. Please try again.'
        );
    }

    /**
     * Flash submitted values + error, then redirect to GET /user/signup (PRG).
     * Prevents CSRF failure on browser reload of a POST response.
     */
    private function reloadSignupForm($errorMessage = null, $captureFieldErrors = false)
    {
        $this->session->set_flashdata('signup_form', [
            'firstname'     => $this->input->post('firstname'),
            'lastname'      => $this->input->post('lastname'),
            'email'         => $this->input->post('email'),
            'country_code'  => $this->input->post('country_code'),
            'mobile_number' => $this->input->post('mobile_number'),
        ]);

        if ($captureFieldErrors) {
            $this->session->set_flashdata('signup_field_errors', [
                'firstname'     => form_error('firstname', '', ''),
                'lastname'      => form_error('lastname', '', ''),
                'email'         => form_error('email', '', ''),
                'country_code'  => form_error('country_code', '', ''),
                'mobile_number' => form_error('mobile_number', '', ''),
                'password'      => form_error('password', '', ''),
                'rpassword'     => form_error('rpassword', '', ''),
            ]);
        }

        if ($errorMessage) {
            $this->session->set_flashdata('error', $errorMessage);
        }

        redirect('user/signup');
    }
}
