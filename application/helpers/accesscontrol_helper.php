
<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('check_access_control')) {
    function check_access_control($allowed_roles = array(2, 7)) {
        // Get CodeIgniter instance
        $CI = &get_instance();

        // Access session data
        $user_data = $CI->session->userdata('is_user_logged_in');
        $user_role = isset($user_data['USER_ROLE']) ? $user_data['USER_ROLE'] : null;

        // Check if user role is allowed
        if (!in_array($user_role, $allowed_roles)) {
            show_error('Access Denied', 403);
            exit;
        }
    }
}