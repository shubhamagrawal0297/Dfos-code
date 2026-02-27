
<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('set_ttm_previous_url_cookie')) {
    /**
     * Set a cookie with the specified URL
     *
     * @param string $url The URL to be stored in the cookie
     * @param int $expire Cookie expiration time in seconds (default: 3600 seconds)
     * @param bool $secure Whether the cookie should only be sent over secure connections (default: TRUE)
     */
    function set_ttm_previous_url_cookie($url, $expire = 3600, $secure = TRUE)
    {
        $CI = &get_instance();
        $CI->load->helper('cookie');

        $cookie = array(
            'name'   => 'ttm_previous_url',
            'value'  => $url,
            'expire' => $expire,
            'secure' => $secure
        );

        set_cookie($cookie);
    }
}

if (!function_exists('get_ttm_previous_url_cookie')) {
    /**
     * Set a cookie with the specified URL
     *
     * @param string $url The URL to be stored in the cookie
     * @param int $expire Cookie expiration time in seconds (default: 3600 seconds)
     * @param bool $secure Whether the cookie should only be sent over secure connections (default: TRUE)
     */
    function get_ttm_previous_url_cookie()
    {
        $CI = &get_instance();
        $CI->load->helper('cookie');

        // Get the previous URL from the cookie
        return get_cookie('ttm_previous_url');
    }
}

if (!function_exists('set_audit_previous_url_cookie')) {
    /**
     * Set a cookie with the specified URL
     *
     * @param string $url The URL to be stored in the cookie
     * @param int $expire Cookie expiration time in seconds (default: 3600 seconds)
     * @param bool $secure Whether the cookie should only be sent over secure connections (default: TRUE)
     */
    //set_audit_previous_url_cookie(current_url().'?'.$_SERVER['QUERY_STRING']);
    function set_audit_previous_url_cookie($url, $expire = 3600, $secure = TRUE)
    {
        /*
        * // As this function creating issue in generate csrf so its commented by @mitesh@21112024
        $CI = &get_instance();
        $CI->load->helper('cookie');
        
        $cookie = array(
            'name'   => 'audit_previous_url',
            'value'  => $url,
            'expire' => $expire,
            'secure' => $secure
        );

        set_cookie($cookie);
        */
    }
}

if (!function_exists('get_audit_previous_url_cookie')) {
    /**
     * Set a cookie with the specified URL
     *
     * @param string $url The URL to be stored in the cookie
     * @param int $expire Cookie expiration time in seconds (default: 3600 seconds)
     * @param bool $secure Whether the cookie should only be sent over secure connections (default: TRUE)
     */
    function get_audit_previous_url_cookie()
    {
        $CI = &get_instance();
        $CI->load->helper('cookie');

        // Get the previous URL from the cookie
        return get_cookie('audit_previous_url');
    }
}

//@gunjan@20092024 - function to validate password
if (!function_exists('validate_password')) {
    /**
     * Validate password based on specific criteria:
     * - At least one uppercase letter
     * - At least one lowercase letter
     * - At least one digit
     * - At least one special character
     * - Minimum length of 10 characters
     *
     * @param string $password
     * @return bool|string Returns true if valid, or an error message if invalid.
     */
    function validate_password($password)
    {
        //$pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{10,}$/';
        $pattern = '/^(?!.*\s)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{10,}$/';
        if (!preg_match($pattern, $password)) {
            return 'Make sure you use at least 10 characters.Your password should have at least one capital letter, one small letter, one special character (~`!@#$%^&*()-_+={}[]|\;:"<>,./?), and one numeric. ';
        }
        return true; // Password is valid
    }
}
//@end

if (!function_exists('generate_csrf_token')) {

    function generate_csrf_token($name = "custom_csrf_token", $time = 3600)
    {
        $token = bin2hex(random_bytes(32));
        $CI = &get_instance();
        $CI->load->helper('cookie');

        $cookie = array(
            'name'   => $name,
            'value'  => $token,
            'expire' => $time,
            'secure' => true
        );

        set_cookie($cookie);

        return $token;
    }
}


if (!function_exists('clean_string')) {

    function clean_string($string)
    {
        return preg_replace("/[^a-zA-Z0-9-_ ]/", "", $string);
    }
}
if (!function_exists('validateCsrf')) {

    function validateCsrf($name = "custom_csrf_token", $isAjaxCall = false)
    {
        //Validate CSRF token
        $CI = &get_instance();
        $CI->load->helper('cookie');

        $csrfToken = trim($_POST['csrf_token']);
        $cookieCsrfToken = $_COOKIE[$name];
        if (!$isAjaxCall) {
            generate_csrf_token($name);
        }
        if ($csrfToken != $cookieCsrfToken) {
            show_error('The action you have requested is not allowed.', 403);
            die;
        }
    }
}

if (!function_exists('getIpAddress')) { //@mitesh@24102024 - For mixpanel

    function getIpAddress()
    {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip_address = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip_address = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip_address = $_SERVER['REMOTE_ADDR'];
        }
        return $ip_address;
    }
}

if (!function_exists('getBrowserData')) { //@mitesh@24102024 - For mixpanel

    function getBrowserData()
    {
        $browser =  $_SERVER['HTTP_USER_AGENT'];
        return $browser;
    }
}

if (!function_exists('getPageLogo')) { //@mitesh@18032025 - For Login and other page logo URL
    function getPageLogo()
    {
        if($_SERVER['HTTP_HOST'] != HERO_URL)
        {
            return site_url()."assets/login/media/DFOS_Full_new.svg"; //@kiran@30052025-logo changed
        }
        else{
            return site_url()."assets/login/media/hero.svg";
        }
    }
}

if (!function_exists('getMobilePageLogo')) { //@mitesh@18032025 - For Login and other page logo URL
    function getMobilePageLogo()
    {
        if($_SERVER['HTTP_HOST'] != HERO_URL)
        {
            return site_url()."assets/login/media/DFOS_Full_White.svg"; //@kiran@30052025-logo changed
        }
        else{
            return site_url()."assets/login/media/hero.svg";
        }
    }
}

if (!function_exists('getWebDescription')) { //@mitesh@18032025 - For Login and other page logo URL
    function getWebDescription()
    {
        return "DFOS (Digital Factory Operating System) is a SaaS-based DIY platform to design, analyse, automate, and measure shop floor processes.";
    }
}

if (!function_exists('getFavIcon')) { //@mitesh@18032025 - For Login and other page logo URL
    function getFavIcon()
    {
        return site_url("assets/image_used/logo_login.png");
    }
}

if (!function_exists('canAccess')) { //@mitesh@18032025 - For Login and other page logo URL
    function canAccess()
    {
        return site_url("assets/image_used/logo_login.png");
    }
}

if (!function_exists('isPhpFpmRequest')) { //@mitesh@18032025 - For Login and other page logo URL
    function isPhpFpmRequest()
    {
        $server = ['staging.dfos.co','devn.dfos.co'];
        if(in_array($_SERVER['HTTP_HOST'], $server))
        {
            return true;
        }
        return false;
    }
}

if (!function_exists('isWorkspaceUrl')) { //@mitesh@18032025 - For Login and other page logo URL
    function isWorkspaceUrl($requestFrom = '')
    {
        $flag = false;
        if($_SERVER['HTTP_HOST'] == 'web.dfos.co' && strpos($_SERVER['REQUEST_URI'], 'workspace'))
        {
            $flag = true;
        }
        else if($_SERVER['HTTP_HOST'] == 'web.dfos.co' && strpos($_SERVER['REQUEST_URI'], 'itc'))
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'web.dfos.co' && strpos($_SERVER['REQUEST_URI'], 'sandbox')) //Added on 30012026
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'web.dfos.co' && strpos($_SERVER['REQUEST_URI'], 'hri'))
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'cdgn-iot.mindacorp.com')
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'dfos.heromotocorp.com')
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'devn.dfos.co')
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'staging.dfos.co')
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        else if($_SERVER['HTTP_HOST'] == 'qa.dfos.co') #Added on 17022026
        {
            if($requestFrom != 'dashboard')
            {
                $flag = true;
            }
        }
        // else //For all other server
        // {
        //     if($requestFrom != 'dashboard')
        //     {
        //         $flag = true;
        //     }
        // }
        return $flag;
    }
}
//@kiran@29012026#headernamechangephpfpm - Improvement - Headers parameter name to be changed for PHP FPM - Admin & API
if(!function_exists('getHeaderDataByName')) {
    function getHeaderDataByName($name) {

        $headers = function_exists('getallheaders') ? getallheaders() : [];

        $map = [
            'platform_type' => ['X-Platform-Type','x-platform-type','platform_type'],
            'login_method'  => ['X-Login-Method','x-login-method','login_method'],
            'api_version'   => ['X-Api-Version','x-api-version','api_version'],
            'user_id'       => ['X-User-Id','x-user-id','user_id'],
            'filter_json'   => ['X-Filter-Json','x-filter-json','filter_json'],
        ];

        if (isset($map[$name])) {
            foreach ($map[$name] as $h) {
                if (isset($headers[$h])) return $headers[$h];
            }
        }

        return isset($headers[$name]) ? $headers[$name] : null;
    }
}
//end@kiran@29012026#headernamechange

//@kiran@27022026#newvapt2026 #fileuploadvapt
if(!function_exists('isFileAllowed')) {
    function isFileAllowed(string $tmpPath, string $originalName): bool{
        $blockedExtensions = [
            'svg',
            'swf',
            'php',
            'php3',
            'php4',
            'php5',
            'phtml',
            'octet-stream',
            'exe',
            'js',
            'html',
            'htm'
        ];

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        // Block dangerous extensions
        if (in_array($extension, $blockedExtensions, true)) {
            return false;
        }

        // Validate MIME type (VERY IMPORTANT)
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $tmpPath);
        finfo_close($finfo);

        $blockedMimeTypes = [
            'image/svg+xml',
            'application/x-shockwave-flash',
            'text/html',
            'application/javascript'
        ];

        if (in_array($mimeType, $blockedMimeTypes, true)) {
            return false;
        }

        log_message('debug', 'File is allowed: ' . $originalName);

        return true;
    }
}