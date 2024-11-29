<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SessionFixationHook {

    public function preventSessionFixation()
    {
        $CI =& get_instance();

        // Load the session library if it's not loaded
        if (!isset($CI->session)) {
            $CI->load->library('session');
        }

        // Check if the user is logged in
        if ($CI->session->userdata('is_user_logged_in')) {

            // Retrieve stored IP and User-Agent from session
            $sessionData = $CI->session->userdata('is_user_logged_in');
            // $sessionUserAgent = $sessionData['useragent'] ?? '';
            // $sessionIpAddress = $sessionData['ipaddress'] ?? '';
            $sessionUserAgent = $CI->session->userdata("is_user_logged_in")['useragent'];
            $sessionIpAddress = $CI->session->userdata("is_user_logged_in")['ipaddress'];
            

            // Get current IP and User-Agent from the request
            $currentUserAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $currentIpAddress = $_SERVER['REMOTE_ADDR'] ?? '';

            // Before the comparison
            log_message('debug', 'Session IP Address: ' . $sessionIpAddress);
            log_message('debug', 'Current IP Address: ' . $currentIpAddress);
            log_message('debug', 'Session User-Agent: ' . $sessionUserAgent);
            log_message('debug', 'Current User-Agent: ' . $currentUserAgent);

            // Check if the IP address or User-Agent has changed
            if (($sessionIpAddress && $currentIpAddress !== $sessionIpAddress) || 
                ($sessionUserAgent && $currentUserAgent !== $sessionUserAgent)) {

                // If they don't match, destroy the session and redirect to the login page
                $CI->session->sess_destroy();
                redirect('login'); // Redirect to login or any appropriate page
            }
        }
    }
}