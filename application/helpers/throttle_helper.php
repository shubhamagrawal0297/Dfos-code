<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/*
Created by : kiran-designx
Date : 27-11-2024
Desc : To resolve rate-limit VAPT-bug
hashtag : #vaptratelimit
Call : throttle_ratelimit('forgot_password_limit', 30, 60); // 30 request per 60 seconds
*/

function throttle_ratelimit($screen_name, $type = null, $limit = 10, $time_window = 60) {
    $CI =& get_instance();
    $CI->load->library('session');
    $CI->load->driver('cache', ['adapter' => 'file', 'backup' => 'dummy']);
    $CI->load->helper('url');
    
    if ($CI->input->method() !== 'post') {
        log_message('debug', 'Throttle bypassed for non-POST request');
        return true;
    }

    if( (isset($_POST['search']['value']) && $_POST['search']['value'] ) || (isset($_POST['filter_search']) && $_POST['filter_search'] ) || (isset($_POST['search_data']) && $_POST['search_data'] )){
        return true; // Prevent rate-limit check for search related functionality
    }

    $current_time = time();

    $ip_address = $CI->input->ip_address();
    $login_user_id = $CI->session->userdata("is_user_logged_in") ? $CI->session->userdata("is_user_logged_in")['USER_ID'] : null;
    $user_id = (isset($_POST['user_id']) && $_POST['user_id'] ? $_POST['user_id'] : $login_user_id);
    $ip_address = $user_id ? $ip_address.'_'.$user_id : $ip_address;

    $cache_key = 'rate_limit_data_' . date('m') . '_' . date('Y'); // Global cache key
    $current_url = current_url();

    log_message('debug', 'User IP-addresss-'.$ip_address);

    // Exclusion rules
    $excludeUrls = [site_url().'admin/DashboardController/dashboardModule']; // Define excluded URLs if needed
    if (in_array($screen_name, $excludeUrls)) {
        log_message('debug', 'Throttle bypass for excluded screen: ' . $screen_name);
        return true;
    }
    
    // Custom limits for specific endpoints
    $endpoint_limits = [
        'api/v1/forgotpassword' => ['limit' => 10, 'time_window' => 86400], // 10 mail for 24 hours
        'admin/forgetPassword' => ['limit' => 10, 'time_window' => 86400],  // 10 mail for 24 hours
        'api/v3/audit/bot-call-submit' => ['limit' => 200, 'time_window' => 60], // @kiran@28052025 - 100 bot calls for 60 seconds
    ];
    
    foreach ($endpoint_limits as $endpoint => $config) {
        if (strpos($current_url, $endpoint) !== false) {
            log_message("debug","forgot-password-url-found".$ip_address);
            $limit = $config['limit'];
            $time_window = $config['time_window'];
            $email_forgot = $_POST['email'] ? $_POST['email'] : "";
            $ip_address = $ip_address.'_'.$email_forgot; // IP address + Email ID for forgot password
            break;
        }
    }

    // Fetch rate limit data from the cache
    $rate_limit_data = $CI->cache->file->get($cache_key) ?? [];
    $rate_limit_data[$ip_address] = $rate_limit_data[$ip_address] ?? [];

    // Initialize or get the data for the specific screen
    $throttle_data = $rate_limit_data[$ip_address][$screen_name] ?? [
        'requests' => 0,
        'first_request_time' => $current_time,
    ];

    log_message('debug', "Throttle check for screen: $screen_name | IP: $ip_address | Data: " . json_encode($throttle_data));

    // Check if time window has expired
    if ($current_time - $throttle_data['first_request_time'] > $time_window) {
        log_message('debug', "Throttle reset for screen: $screen_name");
        $throttle_data = [
            'requests' => 1,
            'first_request_time' => $current_time,
        ];
    } else {
        $throttle_data['requests']++;

        // Enforce rate limit
        if ($throttle_data['requests'] > $limit) {
            log_message('debug', "Rate limit exceeded for screen: $screen_name | IP: $ip_address");
            return handle_rate_limit_exceeded($type, $screen_name);
        }
    }

    // Save updated data back to the cache
    $rate_limit_data[$ip_address][$screen_name] = $throttle_data;
    $CI->cache->file->save($cache_key, $rate_limit_data, $time_window);

    log_message('debug', "Rate limit data updated for screen: $screen_name");
    return true;
}

/**
 * Handles rate limit exceeded scenarios.
 */
function handle_rate_limit_exceeded($type, $screen_name) {
    $CI =& get_instance();
    if ($type === 'api') {
        http_response_code(429); // Too Many Requests
        echo json_encode(['status' => 'error', 'message' => 'Too many requests. Please try again later.']);
        exit;
    } else {
        $referrer = $_SERVER['HTTP_REFERER'] ?? base_url(); // Fall back to base_url if no referrer
        $CI->session->set_flashdata('error', 'Too many requests. Please try again later.');
        redirect($referrer);
    }
}


?>