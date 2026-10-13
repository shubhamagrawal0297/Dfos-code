<?php
// for mandatory password change #vipin@24Apr2024
class Post_controller_check_password
{
    public function check_password_compulsion()
    {
        $CI =& get_instance();
        $session = $CI->session->userdata('is_user_logged_in');
        $user_id = $session['USER_ID'] ?? null;
        $user_role = $session['USER_ROLE'] ?? null;

        if (!$user_id || $user_role <= 2) {
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return;
        }
        if ($CI->input->is_ajax_request()) {
            return;
        }

        $current_uri = $CI->uri->uri_string();
        if ($this->shouldSkipMandatoryPasswordRedirect($current_uri)) {
            return;
        }

        $data = $CI->db->select('Authorization,is_new_password')->get_where('users', array('user_id' => $user_id))->row();
        if (!$data) {
            return;
        }

        $is_sociallogin = $CI->session->userdata('is_sociallogin'); //@kiran@08052025 #socialloginenable
        if ($data->is_new_password != 1 || $is_sociallogin) { #socialloginenable
            return;
        }

        if (empty($data->Authorization)) {
            redirect('logout');
            return;
        }

        $CI->session->set_flashdata('success', 'Your session has expired. Please change your password for your account security.'); //@gunjan@10122024
        redirect('admin/mandatoryPasswordAlert/'); //@gunjan@12122024
    }

    private function shouldSkipMandatoryPasswordRedirect($current_uri)
    {
        if ($current_uri === 'login' || strpos($current_uri, 'login/') === 0) {
            return true;
        }

        $skipFragments = array(
            'user/reset/mandatorypassword',
            'admin/mandatoryPasswordAlert',
            'logout',
        );
        foreach ($skipFragments as $fragment) {
            if (strpos($current_uri, $fragment) !== false) {
                return true;
            }
        }
        return false;
    }
}
