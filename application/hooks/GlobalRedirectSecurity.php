<?php  
//@bhavesh@25032026#newvapt2026 - Global Redirect Security
class GlobalRedirectSecurity {
    
    private $CI;
    private $config;
    
    public function __construct() {
        $this->CI =& get_instance();
        $this->config = $this->CI->config->item('redirect_security');
    }
    
    public function process() {
        if (!$this->config['enabled']) {
            return;
        }
        
        // Clean all redirect parameters
        $this->clean_all_redirects();
        
        // Set security headers
        $this->set_security_headers();
        
        // Check if this is a JSON response
        if ($this->is_json_response()) {
            // Add JavaScript protection
            $this->add_js_protection();
        }
        
    }

    /**
     * Check if response type is JSON
     */
    private function is_json_response() {
        // Check if content type header is set to JSON
        $headers = headers_list();
        foreach ($headers as $header) {
            if (stripos($header, 'Content-Type: application/json') !== false) {
                return true;
            }
        }
        
        // Check output buffer if available
        if (function_exists('get_instance')) {
            $output = $this->CI->output->get_output();
            if (!empty($output)) {
                $trimmed = trim($output);
                // Check if output starts with JSON format
                if (in_array(substr($trimmed, 0, 1), ['{', '['])) {
                    // Try to decode JSON to confirm
                    json_decode($trimmed);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        return true;
                    }
                }
            }
        }
        
        return false;
    }
    
    private function clean_all_redirects() {
        $params = $this->config['redirect_params'];
        
        foreach ($params as $param) {
            $value = $this->CI->input->get($param, TRUE) ?: 
                    $this->CI->input->post($param, TRUE);
            
            if ($value && $this->is_malicious($value)) {
                if ($this->config['log_attempts']) {
                    log_message('error', 'Open redirect blocked: ' . $value);
                }
                
                // Override with safe value
                $this->override_parameter($param, $this->config['default_redirect']);
            }
        }
    }
    
    private function is_malicious($url) {
        // If it's an array, check each value
        if (is_array($url)) {
            foreach ($url as $single_url) {
                if ($this->is_malicious($single_url)) {
                    return true;
                }
            }
            return false;
        }

        // Decode URL
        $url = urldecode($url);
        
        // Check for external domains
        $parsed = parse_url($url);
        if (isset($parsed['host'])) {
            $allowed = false;
            foreach ($this->config['allowed_hosts'] as $host) {
                if ($parsed['host'] === $host) {
                    $allowed = true;
                    break;
                }
            }
            if (!$allowed) {
                return true;
            }
        }
        
        // Check for dangerous protocols
        $dangerous = array('javascript', 'data', 'vbscript', 'file');
        foreach ($dangerous as $protocol) {
            if (stripos($url, $protocol . ':') === 0) {
                return true;
            }
        }
        
        return false;
    }
    
    private function override_parameter($param, $value) {
        if (isset($_GET[$param])) {
            $_GET[$param] = $value;
        }
        if (isset($_POST[$param])) {
            $_POST[$param] = $value;
        }
        if (isset($_REQUEST[$param])) {
            $_REQUEST[$param] = $value;
        }
    }
    
    private function set_security_headers() {
        $this->CI->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $this->CI->output->set_header('Referrer-Policy: same-origin');
    }
    
    private function add_js_protection() {
        $js = "
        <script>
        (function() {
            // Remove redirect parameters from URL
            var params = ['redirect', 'redirect_url', 'return', 'return_url', 'back', 'next', 'goto', 'url'];
            var url = new URL(window.location.href);
            var modified = false;
            
            params.forEach(function(param) {
                if (url.searchParams.has(param)) {
                    var value = url.searchParams.get(param);
                    if (value && (value.startsWith('http') || value.startsWith('//'))) {
                        url.searchParams.delete(param);
                        modified = true;
                    }
                }
            });
            
            if (modified) {
                window.history.replaceState({}, document.title, url.toString());
            }
        })();
        </script>
        ";
        
        $this->CI->output->append_output($js);
    }
}
