<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * URL Match Helper
 *
 * This helper provides functions to match the current URL against predefined patterns.
 * It is used to determine if the current URL matches any of the configured patterns.
 * The patterns can include dynamic segments and query parameters.
 *
 * @package     CodeIgniter
 * @subpackage  Helpers
 * @category    Helpers
 */

// Check if the current URL matches a given pattern
// This function compares the current URL with a pattern, allowing for dynamic segments like {id}
// and query parameters. It returns true if the URL matches the pattern, false otherwise.
if (!function_exists('url_matches_pattern')) {
    function url_matches_pattern($current_url, $pattern) {
        // Remove query strings for comparison
        $current_path = strtok($current_url, '?');
        $pattern_path = strtok($pattern, '?');
        
        // Split into segments
        $current_segments = explode('/', trim($current_path, '/'));
        $pattern_segments = explode('/', trim($pattern_path, '/'));
        
        // Check if segment counts match
        if (count($current_segments) !== count($pattern_segments)) {
            return false;
        }
        
        // Compare each segment
        foreach ($pattern_segments as $i => $pattern_segment) {
            if ($pattern_segment !== '{id}' && $pattern_segment !== $current_segments[$i]) {
                return false;
            }
        }
        
        // Compare query parameters if they exist
        $current_query = parse_url($current_url, PHP_URL_QUERY);
        $pattern_query = parse_url($pattern, PHP_URL_QUERY);
        
        if ($current_query || $pattern_query) {
            parse_str($current_query, $current_params);
            parse_str($pattern_query, $pattern_params);
            
            foreach ($pattern_params as $key => $value) {
                if (!isset($current_params[$key])) {
                    return false;
                }
                if ($value !== '{id}' && $current_params[$key] != $value) {
                    return false;
                }
            }
        }
        
        return true;
    }
}

/**
 * Check if the current URL matches any of the predefined patterns.
 *
 * @return bool True if the current URL matches any pattern, false otherwise.
 */
if (!function_exists('is_url_in_patterns')) {
    function is_url_in_patterns() {
        $CI =& get_instance();
        $CI->config->load('url_patterns');
        $patterns = $CI->config->item('url_patterns');
        
        // Get current URI
        $current_uri = uri_string();
        $query_string = $_SERVER['QUERY_STRING'] ?? '';
        $current_url = $current_uri . ($query_string ? '?' . $query_string : '');
        
        foreach ($patterns as $pattern) {
            if (url_matches_pattern($current_url, $pattern)) {
                return true;
            }
        }
        
        return false;
    }
}