<?php

if (! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * SignUpWebController
 *
 * @kiran@24072026#mobileOtpLogin
 *
 * Web signup screen. Form posts here and registers via POST /api/v1/signup
 * (same pattern as LoginController calling api/v1/login).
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

        $token = generate_csrf_token('custom_csrf_token_login_controller');
        $this->load->view('login/register', ['csrf' => $token]);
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
        $this->form_validation->set_rules('country_code', 'Country Code', 'required|trim');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required|trim|strip_tags');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');
        $this->form_validation->set_rules('rpassword', 'Confirm Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $token = generate_csrf_token('custom_csrf_token_login_controller');
            $this->load->view('login/register', ['csrf' => $token]);
            return;
        }

        $password = trim($this->input->post('password'));
        $passwordValidation = validate_password($password);
        if ($passwordValidation !== true) {
            $this->session->set_flashdata('error', $passwordValidation);
            redirect('user/signup');
            return;
        }

        $countryCode  = trim((string) $this->input->post('country_code'));
        $mobileNumber = preg_replace('/\D/', '', (string) $this->input->post('mobile_number'));

        if ($countryCode === '+91' && strlen($mobileNumber) !== 10) {
            $this->session->set_flashdata('error', 'Please enter a valid 10-digit mobile number.');
            redirect('user/signup');
            return;
        }

        if (strlen($mobileNumber) < 6 || strlen($mobileNumber) > 15) {
            $this->session->set_flashdata('error', 'Please enter a valid mobile number.');
            redirect('user/signup');
            return;
        }

        //@kiran@24072026#mobileOtpLogin - Call shared app signup API (same pattern as loginAction -> api/v1/login)
        $post_data = array(
            'firstname' => clean_string(trim($this->input->post('firstname'))),
            'lastname'  => clean_string(trim($this->input->post('lastname'))),
            'email'     => trim($this->input->post('email')),
            'phone'     => $mobileNumber,
            'country_code' => $countryCode,
            'password'  => $password,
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

        $this->session->set_flashdata(
            'error',
            (!empty($api_response) && !empty($api_response->message))
                ? $api_response->message
                : 'Registration failed. Please try again.'
        );
        redirect('user/signup');
    }
}
