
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

//@mitesh@15072026#LongBackUrlManagement - Session-based back URL helpers (avoid URI too long / 419 from nested base64 backbtn)
if (!function_exists('is_audit_intermediate_back_url')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * True when URL is an in-flow audit page (section/form), not the journey origin (activity/detail).
     * Intermediate page backbtns must not overwrite the sticky session origin.
     */
    function is_audit_intermediate_back_url($url) //@mitesh@15072026#LongBackUrlManagement
    {
        if (empty($url) || !is_string($url)) { //@mitesh@15072026#LongBackUrlManagement
            return false; //@mitesh@15072026#LongBackUrlManagement
        }
        $needles = array( //@mitesh@15072026#LongBackUrlManagement
            '/main/draft/section/list', //@mitesh@15072026#LongBackUrlManagement
            '/main/section/', //@mitesh@15072026#LongBackUrlManagement
            '/main/formfields/', //@mitesh@15072026#LongBackUrlManagement
            '/main/auditformfields/', //@mitesh@15072026#LongBackUrlManagement
        );
        foreach ($needles as $needle) { //@mitesh@15072026#LongBackUrlManagement
            if (strpos($url, $needle) !== false) { //@mitesh@15072026#LongBackUrlManagement
                return true; //@mitesh@15072026#LongBackUrlManagement
            }
        }
        return false; //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('decode_audit_backbtn_value')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * Decode backbtn to raw URL; if value is already a URL, return as-is.
     * Returns array: decoded url, encoded backbtn
     */
    function decode_audit_backbtn_value($backbtn) //@mitesh@15072026#LongBackUrlManagement
    {
        $backbtn = trim((string) $backbtn); //@mitesh@26082026#ScheduleBackBtn - strip stray quotes from legacy schedule links
        $backbtn = trim($backbtn, "'\""); //@mitesh@26082026#ScheduleBackBtn

        $decoded = base64_decode($backbtn, true); //@mitesh@15072026#LongBackUrlManagement
        if ($decoded === false || $decoded === '') { //@mitesh@15072026#LongBackUrlManagement
            return array('url' => $backbtn, 'encoded' => base64_encode($backbtn)); //@mitesh@15072026#LongBackUrlManagement
        }
        return array('url' => $decoded, 'encoded' => $backbtn); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('deny_direct_audit_unless_workflow_accepted')) {
    //@mitesh@29092026#acceptedAuditGate - Block section/question pages when My Forms would hide the checksheet (not Accepted)
    function deny_direct_audit_unless_workflow_accepted($form)
    {
        $CI = &get_instance();
        $isOpenUrl = $CI->input->get('is_open_url') ? true : false;
        if ($CI->FormViaFormMainModel->isDirectMyFormAuditAllowed($form, $isOpenUrl)) {
            return;
        }
        $CI->session->set_flashdata('error', 'Unauthorized Access');
        redirect(site_url() . 'admin/web/formviaform/main/formlist');
    }
}

if (!function_exists('npd_master_workflow_status')) {
    //@mitesh@05112026#NpdMasterPqcsLock - workflow_approve_status 9 is NPD Master
    function npd_master_workflow_status($formId)
    {
        $formId = (int) $formId;
        if ($formId <= 0) {
            return 0;
        }
        $CI = &get_instance();
        $row = $CI->db->select('workflow_approve_status')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get('form_via_form_main_forms')
            ->row();
        return $row ? (int) $row->workflow_approve_status : 0;
    }
}

if (!function_exists('is_npd_master_page_blocked')) {
    /**
     * Excel page: block when this form is NPD Master.
     * Information page: block only an information form whose own or linked main form is NPD Master.
     */
    function is_npd_master_page_blocked($formId, $page)
    {
        $formId = (int) $formId;
        if ($formId <= 0) {
            return false;
        }
        if ($page === 'excel') {
            return npd_master_workflow_status($formId) === 9;
        }
        if ($page !== 'information') {
            return false;
        }

        $CI = &get_instance();
        $form = $CI->db->select('is_informationform, linked_main_form, workflow_approve_status')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get('form_via_form_main_forms')
            ->row();
        if (!$form || (int) $form->is_informationform !== 1) {
            return false;
        }
        if ((int) $form->workflow_approve_status === 9) {
            return true;
        }
        $parentId = (int) $form->linked_main_form;
        if ($parentId <= 0) {
            return false;
        }
        return npd_master_workflow_status($parentId) === 9;
    }
}

if (!function_exists('deny_npd_master_page')) {
    function deny_npd_master_page($formId, $page)
    {
        if (!is_npd_master_page_blocked($formId, $page)) {
            return;
        }
        $CI = &get_instance();
        $CI->session->set_flashdata('error', 'Information form and Excel upload are not available for NPD Master.');
        redirect(site_url('admin/formviaform/gui/flow'));
        exit;
    }
}

if (!function_exists('deny_npd_master_information_audit')) {
    function deny_npd_master_information_audit($auditId)
    {
        $auditId = (int) $auditId;
        if ($auditId <= 0) {
            return;
        }
        $CI = &get_instance();
        $audit = $CI->db->select('fvf_main_form_id')
            ->where('fvf_main_audit_id', $auditId)
            ->limit(1)
            ->get('form_via_form_main_audits')
            ->row();
        if (!$audit) {
            return;
        }
        deny_npd_master_page((int) $audit->fvf_main_form_id, 'information');
    }
}

if (!function_exists('store_audit_back_url')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * Persist journey-origin back URL in session from encoded or raw URL.
     * Intermediate section/form URLs do not overwrite an existing origin (sticky).
     * @param bool|null $force true=overwrite, false=only if empty, null=auto (overwrite only for non-intermediate)
     */
    function store_audit_back_url($backbtn, $force = null) //@mitesh@15072026#LongBackUrlManagement
    {
        if (empty($backbtn)) { //@mitesh@15072026#LongBackUrlManagement
            return; //@mitesh@15072026#LongBackUrlManagement
        }

        $parsed = decode_audit_backbtn_value($backbtn); //@mitesh@15072026#LongBackUrlManagement
        $decoded = $parsed['url']; //@mitesh@15072026#LongBackUrlManagement
        $encoded = $parsed['encoded']; //@mitesh@15072026#LongBackUrlManagement

        //@mitesh@15072026#LongBackUrlManagement - auto: never let section/form page backbtn replace sticky origin
        if ($force === null) { //@mitesh@15072026#LongBackUrlManagement
            $force = !is_audit_intermediate_back_url($decoded); //@mitesh@15072026#LongBackUrlManagement
        }

        $CI = &get_instance(); //@mitesh@15072026#LongBackUrlManagement
        if (!$force && $CI->session->userdata('audit_back_url')) { //@mitesh@15072026#LongBackUrlManagement
            return; //@mitesh@15072026#LongBackUrlManagement
        }

        $CI->session->set_userdata('audit_back_url', $decoded); //@mitesh@15072026#LongBackUrlManagement
        $CI->session->set_userdata('audit_back_url_encoded', $encoded); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('get_stored_audit_back_url')) { //@mitesh@15072026#LongBackUrlManagement
    function get_stored_audit_back_url() //@mitesh@15072026#LongBackUrlManagement
    {
        $CI = &get_instance(); //@mitesh@15072026#LongBackUrlManagement
        return $CI->session->userdata('audit_back_url'); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('get_stored_audit_backbtn_encoded')) { //@mitesh@15072026#LongBackUrlManagement
    function get_stored_audit_backbtn_encoded() //@mitesh@15072026#LongBackUrlManagement
    {
        $CI = &get_instance(); //@mitesh@15072026#LongBackUrlManagement
        return $CI->session->userdata('audit_back_url_encoded'); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('resolve_audit_list_back_url')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * BACK target for section/draft list screens.
     * Prefer sticky session origin when query backbtn only points at an intermediate in-flow page.
     */
    function resolve_audit_list_back_url($getBackbtn = null) //@mitesh@15072026#LongBackUrlManagement
    {
        if ($getBackbtn === null && isset($_GET['backbtn'])) { //@mitesh@15072026#LongBackUrlManagement
            $getBackbtn = $_GET['backbtn']; //@mitesh@15072026#LongBackUrlManagement
        }

        if (!empty($getBackbtn)) { //@mitesh@15072026#LongBackUrlManagement
            store_audit_back_url($getBackbtn); //@mitesh@15072026#LongBackUrlManagement
            $decoded = decode_audit_backbtn_value($getBackbtn)['url']; //@mitesh@15072026#LongBackUrlManagement
            if (is_audit_intermediate_back_url($decoded)) { //@mitesh@15072026#LongBackUrlManagement
                $stored = get_stored_audit_back_url(); //@mitesh@15072026#LongBackUrlManagement
                if (!empty($stored) && !is_audit_intermediate_back_url($stored)) { //@mitesh@15072026#LongBackUrlManagement
                    return $stored; //@mitesh@15072026#LongBackUrlManagement
                }
            }
            return $decoded; //@mitesh@15072026#LongBackUrlManagement
        }

        $stored = get_stored_audit_back_url(); //@mitesh@15072026#LongBackUrlManagement
        return !empty($stored) ? $stored : ''; //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('resolve_audit_backbtn')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * Resolve backbtn from request (GET/POST) or session fallback.
     * Persists sticky origin only (intermediate POST/GET does not wipe origin).
     * Returns array: [encoded, decoded_url] for the request value when present (mid-flow page back).
     */
    function resolve_audit_backbtn($backbtn = null, $persist = true) //@mitesh@15072026#LongBackUrlManagement
    {
        if (!empty($backbtn)) { //@mitesh@15072026#LongBackUrlManagement
            if ($persist) { //@mitesh@15072026#LongBackUrlManagement
                store_audit_back_url($backbtn); //@mitesh@15072026#LongBackUrlManagement - smart sticky origin (do not force-overwrite with section URLs)
            }
            $parsed = decode_audit_backbtn_value($backbtn); //@mitesh@26082026#ScheduleBackBtn - same decode path as section list BACK
            return array( //@mitesh@15072026#LongBackUrlManagement
                'encoded' => $parsed['encoded'], //@mitesh@15072026#LongBackUrlManagement
                'url' => $parsed['url'], //@mitesh@15072026#LongBackUrlManagement
            );
        }

        $storedEncoded = get_stored_audit_backbtn_encoded(); //@mitesh@15072026#LongBackUrlManagement
        $storedUrl = get_stored_audit_back_url(); //@mitesh@15072026#LongBackUrlManagement
        if (!empty($storedUrl)) { //@mitesh@15072026#LongBackUrlManagement
            return array( //@mitesh@15072026#LongBackUrlManagement
                'encoded' => $storedEncoded ? $storedEncoded : base64_encode($storedUrl), //@mitesh@15072026#LongBackUrlManagement
                'url' => $storedUrl, //@mitesh@15072026#LongBackUrlManagement
            );
        }

        return array('encoded' => '', 'url' => ''); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('append_audit_backbtn_to_url')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * Append backbtn to URL only when short enough; otherwise keep origin URL in session only.
     * Prevents nested base64 growth that triggers long-URL / 419 failures.
     * Does not overwrite the stored session origin back URL.
     */
    function append_audit_backbtn_to_url($url, $backbtn = null, $maxLength = 1200) //@mitesh@15072026#LongBackUrlManagement
    {
        if (empty($backbtn)) { //@mitesh@15072026#LongBackUrlManagement
            $backbtn = get_stored_audit_backbtn_encoded(); //@mitesh@15072026#LongBackUrlManagement
        }
        if (empty($backbtn)) { //@mitesh@15072026#LongBackUrlManagement
            return $url; //@mitesh@15072026#LongBackUrlManagement
        }

        if (strlen($backbtn) > $maxLength) { //@mitesh@15072026#LongBackUrlManagement
            // Origin already expected in session — skip query append //@mitesh@15072026#LongBackUrlManagement
            store_audit_back_url($backbtn, false); //@mitesh@15072026#LongBackUrlManagement
            return $url; //@mitesh@15072026#LongBackUrlManagement
        }

        $sep = (strpos($url, '?') !== false) ? '&' : '?'; //@mitesh@15072026#LongBackUrlManagement
        return $url . $sep . 'backbtn=' . rawurlencode($backbtn); //@mitesh@15072026#LongBackUrlManagement
    }
}

if (!function_exists('build_audit_backbtn_from_current_request')) { //@mitesh@15072026#LongBackUrlManagement
    /**
     * Encode current URL as backbtn WITHOUT nesting an existing backbtn query param.
     * Does not overwrite the original session back URL (used when long backbtn was omitted from redirects).
     */
    function build_audit_backbtn_from_current_request() //@mitesh@15072026#LongBackUrlManagement
    {
        $params = $_GET; //@mitesh@15072026#LongBackUrlManagement
        unset($params['backbtn']); //@mitesh@15072026#LongBackUrlManagement
        $qs = http_build_query($params); //@mitesh@15072026#LongBackUrlManagement
        $url = current_url() . ($qs !== '' ? '?' . $qs : ''); //@mitesh@15072026#LongBackUrlManagement
        return base64_encode($url); //@mitesh@15072026#LongBackUrlManagement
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

//@kiran@27072026#mobileOtpLogin - Shared mobile validation by country dial code
if (!function_exists('normalize_mobile_number')) {
    /**
     * Strip a mobile number down to digits only.
     *
     * @param string $mobile_number
     * @return string
     */
    function normalize_mobile_number($mobile_number)
    {
        return preg_replace('/\D/', '', (string) $mobile_number);
    }
}

if (!function_exists('validate_mobile_number')) {
    /**
     * Validate mobile number length based on country dial code.
     * - +91 (or empty country code): exactly 10 digits
     * - Other country codes: 6-15 digits
     *
     * @param string $country_code e.g. +91
     * @param string $mobile_number Raw or digit-only mobile number
     * @param array  $options {
     *   @type bool $required Require a non-empty mobile number. Default false.
     *   @type bool $require_country_code Require country code when mobile is present. Default false.
     * }
     * @return true|string Returns true if valid, or an error message if invalid.
     */
    function validate_mobile_number($country_code, $mobile_number, array $options = [])
    {
        $required = !empty($options['required']);
        $requireCountryCode = !empty($options['require_country_code']);
        $country_code = trim((string) $country_code);
        $digits = normalize_mobile_number($mobile_number);

        if ($digits === '') {
            return $required ? 'Please enter a valid mobile number.' : true;
        }

        if ($requireCountryCode && $country_code === '') {
            return 'Please select a country code for the mobile number.';
        }

        if ($country_code === '+91' || $country_code === '') {
            if (strlen($digits) !== 10) {
                return 'Please enter a valid 10-digit mobile number.';
            }
            return true;
        }

        if (strlen($digits) < 6 || strlen($digits) > 15) {
            return 'Please enter a valid mobile number.';
        }

        return true;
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

if (!function_exists('dfos_cors_host_allowed')) {
    function dfos_cors_host_allowed($host, $scheme)
    {
        if ($host === 'app.predco.ai') {
            return $scheme === 'https';
        }
        if ($host === 'dfos.co' || substr($host, -8) === '.dfos.co') {
            return true;
        }
        if (defined('HERO_URL') && $host === strtolower((string) HERO_URL)) {
            return true;
        }
        $serverHost = isset($_SERVER['HTTP_HOST']) ? strtolower($_SERVER['HTTP_HOST']) : '';
        $serverHost = preg_replace('/:\d+$/', '', $serverHost);
        return $serverHost !== '' && $host === $serverHost;
    }
}

if (!function_exists('dfos_cors_origin')) {
    function dfos_cors_origin()
    {
        if (empty($_SERVER['HTTP_ORIGIN'])) {
            return '';
        }
        $parts = parse_url($_SERVER['HTTP_ORIGIN']);
        if (!is_array($parts) || empty($parts['host']) || empty($parts['scheme']) || !empty($parts['port'])) {
            return '';
        }
        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);
        if ($scheme !== 'https' && $scheme !== 'http') {
            return '';
        }
        if (!dfos_cors_host_allowed($host, $scheme)) {
            return '';
        }
        return $scheme . '://' . $host;
    }
}

if (!function_exists('dfos_send_cors_origin_header')) {
    function dfos_send_cors_origin_header()
    {
        $origin = dfos_cors_origin();
        if ($origin === '') {
            return;
        }
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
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

if (!function_exists('isNesaServer')) { //@mitesh@03112026 - hulnesa.dfos.co moved to designx.techfiles.ai/nesa
    function isNesaServer()
    {
        return isset($_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI'])
            && $_SERVER['HTTP_HOST'] === 'designx.techfiles.ai'
            && strpos($_SERVER['REQUEST_URI'], '/nesa') === 0;
    }
}

if (!function_exists('isNirankariDfosServer')) { //@mitesh@04112026 - apps.nirankari.org/dfos
    function isNirankariDfosServer()
    {
        return isset($_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI'])
            && $_SERVER['HTTP_HOST'] === 'apps.nirankari.org'
            && strpos($_SERVER['REQUEST_URI'], '/dfos') === 0;
    }
}

if (!function_exists('isPhpFpmRequest')) { //@mitesh@18032025 - For Login and other page logo URL
    function isPhpFpmRequest()
    {
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $phpFpmHosts = ['staging.dfos.co', 'devn.dfos.co', 'qa.dfos.co'];
        if (in_array($host, $phpFpmHosts, true) || isNesaServer() || isNirankariDfosServer()) {
            return true;
        }

        //@mitesh@21092026 - Treat selected web.dfos.co paths as php-fpm requests
        return isWebDfosPhpFpmPath($host);
    }
}

if (!function_exists('isWebDfosPhpFpmPath')) {
    function isWebDfosPhpFpmPath($host)
    {
        if ($host !== 'web.dfos.co' || !isset($_SERVER['REQUEST_URI'])) {
            return false;
        }

        //@mitesh@27112026 - These web.dfos.co endpoints process jobs via php-fpm
        return webDfosUriMatchesWorkspacePath($_SERVER['REQUEST_URI']);
    }
}

if (!function_exists('isWorkspaceUrl')) { //@mitesh@18032025 - For Login and other page logo URL
    function isWorkspaceUrl($requestFrom = '')
    {
        $host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
        if (isUnconditionalWorkspaceUrl($host, $uri)) {
            return true;
        }
        if ($requestFrom === 'dashboard') {
            return false;
        }
        return isConditionalWorkspaceUrl($host, $uri);
    }
}

if (!function_exists('isUnconditionalWorkspaceUrl')) {
    function isUnconditionalWorkspaceUrl($host, $uri)
    {
        if ($host === 'web.dfos.co' && strpos($uri, 'workspace')) {
            return true;
        }
        return $host === 'dfos.heromotocorp.com' && strpos($uri, 'hero_qa');
    }
}

if (!function_exists('isConditionalWorkspaceUrl')) {
    function isConditionalWorkspaceUrl($host, $uri)
    {
        if ($host === 'web.dfos.co') {
            return webDfosUriMatchesWorkspacePath($uri);
        }

        $hosts = [
            'cdgn-iot.mindacorp.com',
            'dfos.heromotocorp.com',
            'devn.dfos.co',
            'staging.dfos.co',
            'qa.dfos.co',
        ];
        return in_array($host, $hosts, true) || isNesaServer() || isNirankariDfosServer();
    }
}

if (!function_exists('webDfosUriMatchesWorkspacePath')) {
    function webDfosUriMatchesWorkspacePath($uri)
    {
        $paths = [
            'app',
            'badshah_masala',
            'blank_dfos',
            'ceat',
            'comtel',
            'dellorto',
            'hri',
            'inox',
            'itc', 
            'mondelez',
            'naturepearl',
            'picl',
            'ppap', 
            'pravartaka',
            'radiant',
            'sandbox',
            'sidwal',
            'skh',
            'solex',
            'sunplast', 
            'thewholetruth',
            'workspace'
            ];
        foreach ($paths as $path) {
            if (strpos($uri, $path)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('canShowWorkspaceReassignUsersAction')) { //@mitesh@26062026#ChangeUserButtonForWorkspaceOnly - Centralize workspace/module condition
    function canShowWorkspaceReassignUsersAction($moduleId)
    {
        $isWorkspaceRequest = (
            isset($_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI']) &&
            $_SERVER['HTTP_HOST'] == 'web.dfos.co' &&
            strpos($_SERVER['REQUEST_URI'], 'workspace') !== false
        );

        return $isWorkspaceRequest && (int)$moduleId === 2060;
    }
}

if (!function_exists('external_bot_airflow_base_url')) {
    function external_bot_airflow_base_url($botType = '')
    {
        $host = '';
        $hostPath = '';
        if (function_exists('site_url')) {
            $parts = parse_url(site_url());
            $host = isset($parts['host']) ? strtolower((string) $parts['host']) : '';
            $path = isset($parts['path']) ? (string) $parts['path'] : '';
            $hostPath = rtrim($host . '/' . trim($path, '/'), '/');
        }
        if ($host === 'devn.dfos.co' || $host === 'dev.dfos.co' || $host === 'qa.dfos.co') {
            return 'https://qabot.dfos.co:8080/';
        }

        $qaBases = array(
            'web.dfos.co/workspace',
        );
        foreach ($qaBases as $base) {
            if ($hostPath === $base || strpos($hostPath, $base . '/') === 0) {
                return 'https://qabot.dfos.co:8080/';
            }
        }

        if (strcasecmp(trim((string) $botType), 'Machine Offline Alert') === 0) {
            return 'https://airflow-iot.dfos.co:8080/';
        }

        return 'https://bot.dfos.co:8080/';
    }
}

if (!function_exists('unauthorized_access')) { //@mitesh@26062026#ChangeUserButtonForWorkspaceOnly - Shared unauthorized handler
    function unauthorized_access($message = 'Unauthorized Access')
    {
        $CI = &get_instance();
        $data = [
            'message' => $message,
            'back_url' => !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url(),
            'illustration' => site_url('assets/login/media/unauthorized_access.avif')
        ];

        $CI->output->set_status_header(403);
        echo $CI->load->view('errors/html/unauthorized_access', $data, true);
        exit;
    }
}
//@kiran@29012026#headernamechangephpfpm - Improvement - Headers parameter name to be changed for PHP FPM - Admin & API
if (!function_exists('getNormalizedRequestHeaders')) {
    //@mitesh@28092026#webDraftListApiVersion - Lowercase header map from getallheaders + $_SERVER HTTP_* (Apache may title-case; getallheaders can miss keys)
    function getNormalizedRequestHeaders()
    {
        $headers = [];
        if (function_exists('getallheaders')) {
            $allHeaders = getallheaders();
            if (is_array($allHeaders)) {
                $headers = $allHeaders;
            }
        }

        $normalized = [];
        foreach ($headers as $key => $value) {
            $normalized[strtolower((string) $key)] = $value;
        }

        foreach ($_SERVER as $serverKey => $serverValue) {
            if (strpos($serverKey, 'HTTP_') !== 0) {
                continue;
            }
            $headerName = strtolower(str_replace('_', '-', substr($serverKey, 5)));
            if (!isset($normalized[$headerName])) {
                $normalized[$headerName] = $serverValue;
            }
        }

        return $normalized;
    }
}

if(!function_exists('getHeaderDataByName')) {
    function getHeaderDataByName($name) {

        $headers = getNormalizedRequestHeaders();

        $map = [
            'platform_type' => ['x-platform-type','platform_type'],
            'login_method'  => ['x-login-method','login_method'],
            'api_version'   => ['x-api-version','api_version'],
            'user_id'       => ['x-user-id','user_id'],
            'filter_json'   => ['x-filter-json','filter_json'],
            'general_search'=> ['x-general-search','general_search'], //@mitesh@20072026#TTM_Search - Map TTM/Activity general_search header aliases
        ];

        if (isset($map[$name])) {
            foreach ($map[$name] as $h) {
                if (isset($headers[$h])) return $headers[$h];
            }
        }

        $directKey = strtolower((string) $name);
        return isset($headers[$directKey]) ? $headers[$directKey] : null;
    }
}
//end@kiran@29012026#headernamechange

if (!function_exists('activity_process_cate_tone')) {
    /**
     * Classify process categorization color as pass (green) or fail (red) for UI tinting.
     */
    function activity_process_cate_tone($color)
    {
        $color = trim((string) $color);
        if ($color === '') {
            return '';
        }

        if ($color[0] === '#') {
            $color = substr($color, 1);
        }
        if (strlen($color) === 3) {
            $color = $color[0] . $color[0] . $color[1] . $color[1] . $color[2] . $color[2];
        }
        if (strlen($color) !== 6 || !ctype_xdigit($color)) {
            return '';
        }

        $r = hexdec(substr($color, 0, 2)) / 255;
        $g = hexdec(substr($color, 2, 2)) / 255;
        $b = hexdec(substr($color, 4, 2)) / 255;

        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;

        if ($delta < 0.08) {
            return '';
        }

        if ($max == $r) {
            $hue = 60 * fmod((($g - $b) / $delta), 6);
        } elseif ($max == $g) {
            $hue = 60 * ((($b - $r) / $delta) + 2);
        } else {
            $hue = 60 * ((($r - $g) / $delta) + 4);
        }
        if ($hue < 0) {
            $hue += 360;
        }

        if ($hue >= 75 && $hue <= 165) {
            return 'pass';
        }
        if ($hue <= 45 || $hue >= 330) {
            return 'fail';
        }
        if ($hue >= 46 && $hue <= 74) {
            return 'fail';
        }

        return '';
    }
}

//start@mitesh@17062026#AuditEditLoadPreviousAnswers - Shared helper: build activity Edit URL using same section-wise routing as formviaform_mainform_new.php so audit edit opens correct screen and loads previous answers
if (!function_exists('activity_audit_edit_url')) {
    /**
     * Build audit-edit URL using the same section-wise routing as formviaform_mainform_new.php.
     */
    function activity_audit_edit_url($data, $extraQuery = '')
    {
        $formId = $data->fvf_main_form_id;
        $auditId = $data->fvf_main_audit_id;
        $formUniqueNumber = !empty($data->form_unique_number) ? $data->form_unique_number : '';

        $url = site_url() . 'admin/web/formviaform/main/formfields/' . $formId; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Default URL when form is not section-wise (e.g. Validation API)
        if ($formUniqueNumber) {
            $url .= '?form_unique_number=' . $formUniqueNumber; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Preserve barcode/deep-link context on Edit
        }

        if (!empty($data->is_section_wise_audit)) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Apply formlist section-wise conditions only when section-wise audit is enabled
            if ($data->is_section_wise_audit == 1) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Section-wise + section list shown: open section list for existing audit
                $url = site_url() . 'admin/web/formviaform/main/section/' . $formId . '?fvf_main_audit_id=' . $auditId;
                if ($formUniqueNumber) {
                    $url .= '&form_unique_number=' . $formUniqueNumber;
                }
                if ($auditId) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Existing audit: use draft section list (same as formlist when fvf_main_audit_id is set)
                    $url = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $formId . '/' . $auditId;
                    if ($formUniqueNumber) {
                        $url .= '?form_unique_number=' . $formUniqueNumber;
                    }
                }
            } else if ($data->is_section_wise_audit == 0 && $data->is_section_show == 1) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Mirror formlist branch: section screen without section-wise flag
                $url = site_url() . 'admin/web/formviaform/main/section/' . $formId;
                if ($formUniqueNumber) {
                    $url .= '?form_unique_number=' . $formUniqueNumber;
                }
            } else if ($data->is_section_wise_audit == 0 && $data->is_section_show == 0) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Mirror formlist branch: formfields with section id only
                $url = site_url() . 'admin/web/formviaform/main/formfields/' . $formId . '?fvf_section_id=' . $data->fvf_section_id;
                if ($formUniqueNumber) {
                    $url .= '&form_unique_number=' . $formUniqueNumber;
                }
            }
        }

        $url .= (strpos($url, '?') !== false) ? '&is_audit_edit=1' : '?is_audit_edit=1'; //@mitesh@17062026#AuditEditLoadPreviousAnswers - Flag edit mode so form loads saved answers instead of blank form

        $auditIdInPath = $auditId && strpos($url, 'draft/section/list/' . $formId . '/' . $auditId) !== false;
        if ($auditId && !$auditIdInPath && strpos($url, 'fvf_main_audit_id=') === false) { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Append audit id when URL does not already include it (required to load previous answers)
            $url .= '&fvf_main_audit_id=' . $auditId;
        }

        if ($extraQuery !== '') { //@mitesh@17062026#AuditEditLoadPreviousAnswers - Optional extra params (e.g. view=tabular on table activity list)
            $url .= '&' . ltrim($extraQuery, '&');
        }

        return $url;
    }
}
//end@mitesh@17062026#AuditEditLoadPreviousAnswers

//@mitesh@21092026#ShowUiNumberInActivity
if (!function_exists('activity_form_display_name')) {
    /**
     * Append checksheet UI Number to form name when Show UI Number in Activity is enabled.
     */
    function activity_form_display_name($form_name, $data = null)
    {
        if (!is_object($data)) {
            return $form_name;
        }
        $showFlag = isset($data->show_ui_number_in_activity) ? (int) $data->show_ui_number_in_activity : 0;
        $uiNumber = isset($data->checksheet_ui_number) ? trim((string) $data->checksheet_ui_number) : '';
        if ($showFlag === 1 && $uiNumber !== '') {
            return $form_name . ' (' . $uiNumber . ')';
        }
        return $form_name;
    }
}
//end@mitesh@21092026#ShowUiNumberInActivity

//@mitesh@31082026#Announcements
if (!function_exists('enable_announcement_popup')) {
    function enable_announcement_popup()
    {
        $CI = &get_instance();
        $CI->session->set_userdata('announcement_popup_pending', 1);
        $CI->session->unset_userdata('announcement_popup_fetch');
        $CI->session->unset_userdata('announcement_auto_shown_ids');
        $CI->session->unset_userdata('announcement_module_popup_id');
    }
}

if (!function_exists('announcement_popup_is_pending')) {
    function announcement_popup_is_pending()
    {
        $CI = &get_instance();
        if ((int) $CI->session->userdata('announcement_popup_pending') !== 1) {
            return false;
        }
        $CI->session->unset_userdata('announcement_popup_pending');
        $CI->session->set_userdata('announcement_popup_fetch', 1);
        return true;
    }
}

if (!function_exists('consume_announcement_popup')) {
    function consume_announcement_popup()
    {
        $CI = &get_instance();
        if ((int) $CI->session->userdata('announcement_popup_fetch') === 1) {
            $CI->session->unset_userdata('announcement_popup_fetch');
            return true;
        }
        if ((int) $CI->session->userdata('announcement_popup_pending') === 1) {
            $CI->session->unset_userdata('announcement_popup_pending');
            return true;
        }
        return false;
    }
}

if (!function_exists('enable_module_announcement_popup')) {
    function enable_module_announcement_popup($module_id)
    {
        $CI = &get_instance();
        $CI->session->set_userdata('announcement_module_popup_id', (int) $module_id);
    }
}

if (!function_exists('consume_module_announcement_popup')) {
    function consume_module_announcement_popup()
    {
        $CI = &get_instance();
        $moduleId = (int) $CI->session->userdata('announcement_module_popup_id');
        $CI->session->unset_userdata('announcement_module_popup_id');
        return $moduleId;
    }
}

if (!function_exists('announcement_auto_shown_ids')) {
    function announcement_auto_shown_ids()
    {
        $CI = &get_instance();
        $ids = $CI->session->userdata('announcement_auto_shown_ids');
        if (!is_array($ids)) {
            return [];
        }
        return array_values(array_unique(array_map('intval', $ids)));
    }
}

if (!function_exists('announcement_remember_shown')) {
    function announcement_remember_shown($announcement_id)
    {
        $id = (int) $announcement_id;
        if ($id < 1) {
            return;
        }
        $CI = &get_instance();
        $ids = announcement_auto_shown_ids();
        if (in_array($id, $ids, true)) {
            return;
        }
        $ids[] = $id;
        $CI->session->set_userdata('announcement_auto_shown_ids', $ids);
    }
}

if (!function_exists('clear_announcement_popup')) {
    function clear_announcement_popup()
    {
        $CI = &get_instance();
        $CI->session->unset_userdata('announcement_popup_pending');
        $CI->session->unset_userdata('announcement_popup_fetch');
        $CI->session->unset_userdata('announcement_auto_shown_ids');
        $CI->session->unset_userdata('announcement_module_popup_id');
    }
}

if (!function_exists('is_same_site_url')) {
    function is_same_site_url($url)
    {
        if (!is_string($url) || $url === '') {
            return false;
        }
        $base = rtrim(site_url(), '/');
        return strpos($url, $base) === 0;
    }
}

if (!function_exists('same_site_back_url')) {
    function same_site_back_url($fallback = 'admin/dashboard')
    {
        $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
        if (is_same_site_url($referer)) {
            return $referer;
        }

        $CI =& get_instance();
        $redirectParam = $CI->input->post_get('redirect');
        if (is_string($redirectParam) && $redirectParam !== '') {
            $redirectParam = urldecode($redirectParam);
            if (is_same_site_url($redirectParam)) {
                return $redirectParam;
            }
        }

        if (is_same_site_url($fallback)) {
            return $fallback;
        }

        return site_url($fallback);
    }
}

if (!function_exists('redirect_back')) {
    function redirect_back($fallback = 'admin/dashboard', $method = 'auto')
    {
        redirect(same_site_back_url($fallback), $method);
    }
}

if (!function_exists('respond_ajax_or_redirect_back')) {
    function respond_ajax_or_redirect_back($fallback, $payload = null, $method = 'auto')
    {
        $CI =& get_instance();
        if ($CI->input->is_ajax_request()) {
            echo json_encode($payload !== null ? $payload : array('success' => true));
            return;
        }
        redirect_back($fallback, $method);
    }
}

if (!function_exists('formviaform_view_controls_query_hidden_fields')) {
    function formviaform_view_controls_query_hidden_fields($screen = null, $reference_form_id = null)
    {
        $html = '';
        if ($screen !== null && $screen !== false && $screen !== '') {
            $html .= '<input type="hidden" name="screen" value="' . htmlspecialchars((string) $screen, ENT_QUOTES, 'UTF-8') . '">';
        }
        if ($reference_form_id !== null && $reference_form_id !== false && $reference_form_id !== '') {
            $html .= '<input type="hidden" name="reference_form_id" value="' . htmlspecialchars((string) $reference_form_id, ENT_QUOTES, 'UTF-8') . '">';
        }
        return $html;
    }
}

if (!function_exists('redirect_back_formviaform')) {
    function redirect_back_formviaform($base_path, $form_id = null, $method = 'auto')
    {
        $formId = (int) $form_id;
        if ($formId > 0) {
            redirect_back(rtrim($base_path, '/') . '/' . $formId, $method);
            return;
        }
        redirect_back('admin/formviaform/gui/flow', $method);
    }
}

if (!function_exists('append_dashboard_auth_token')) {
    function append_dashboard_auth_token($url, $token)
    {
        $url = trim((string) $url);
        $token = trim((string) $token);
        if ($url === '' || $token === '') {
            return $url;
        }

        $fragment = '';
        $hashPos = strpos($url, '#');
        if ($hashPos !== false) {
            $fragment = substr($url, $hashPos);
            $url = substr($url, 0, $hashPos);
        }

        $query = parse_url($url, PHP_URL_QUERY);
        if (is_string($query) && preg_match('/(^|&)token=/', $query) === 1) {
            return $url . $fragment;
        }

        $separator = strpos($url, '?') !== false ? '&' : '?';
        return $url . $separator . 'token=' . urlencode($token) . $fragment;
    }
}

if (!function_exists('dfos_dashboard_auth_token')) {
    function dfos_dashboard_auth_token($userId = null)
    {
        $CI =& get_instance();
        if ($userId === null || $userId === '') {
            $sessionUser = $CI->session->userdata('is_user_logged_in');
            if (is_array($sessionUser) && isset($sessionUser['USER_ID']) && $sessionUser['USER_ID'] !== '') {
                $userId = $sessionUser['USER_ID'];
            }
        }
        if ($userId === null || $userId === '') {
            return '';
        }
        $token = $CI->AuditDashModel->getUserAuthToken($userId);
        if (!is_string($token)) {
            return '';
        }
        return trim($token);
    }
}

if (!function_exists('is_vish_bi_report_url')) {
    function is_vish_bi_report_url($reporturl)
    {
        $parts = parse_url((string) $reporturl);
        if (!is_array($parts)) {
            return false;
        }
        $scheme = isset($parts['scheme']) ? strtolower((string) $parts['scheme']) : '';
        $host = isset($parts['host']) ? strtolower((string) $parts['host']) : '';
        $path = isset($parts['path']) ? (string) $parts['path'] : '';
        return $scheme === 'https' && $host === 'ai.dfos.co' && strpos($path, '/vish-bi/') === 0;
    }
}

if (!function_exists('bold_report_view_url')) {
    function bold_report_view_url($reportUrl, $userId = null)
    {
        $reportUrl = (string) $reportUrl;
        if (is_vish_bi_report_url($reportUrl)) {
            $reportUrl = append_dashboard_auth_token($reportUrl, dfos_dashboard_auth_token($userId));
        }
        return site_url() . 'admin/bold-report/view?reporturl=' . urlencode($reportUrl);
    }
}

if (!function_exists('browser_tab_page_name')) {
    function browser_tab_page_name()
    {
        $CI = &get_instance();
        $path = trim((string) $CI->uri->uri_string(), '/');
        $query = $CI->input->get();
        if (!is_array($query)) {
            $query = array();
        }
        return browser_tab_name_for($path, $query);
    }
}

if (!function_exists('browser_tab_name_for')) {
    function browser_tab_name_for($path, $query)
    {
        $path = trim((string) $path, '/');
        if (!is_array($query)) {
            $query = array();
        }
        $exact = browser_tab_exact_titles();
        if (isset($exact[$path])) {
            return browser_tab_apply_edit($exact[$path], $query);
        }
        $fromPath = browser_tab_name_from_path($path);
        if ($fromPath === '') {
            $fromPath = 'Dashboard';
        }
        return browser_tab_apply_edit($fromPath, $query);
    }
}

if (!function_exists('browser_tab_exact_titles')) {
    function browser_tab_exact_titles()
    {
        return array(
            'admin/company/list' => 'Companies',
            'admin/company/add-company' => 'Add Company',
            'admin/company/user/list' => 'Users',
            'admin/company/app/user/list' => 'App Users',
            'admin/user/acknowledgement/list' => 'User Consent',
            'admin/user/acknowledgement/add' => 'Add User Consent',
            'admin/industry/list' => 'Industry Add',
            'admin/industry/add' => 'Industry Add',
            'admin/grafana/clients' => 'Grafana Clients',
            'admin/image-repository' => 'Image Repository',
            'admin/module-images/upload' => 'Module Images',
            'admin/company/resource/list' => 'Active Resources',
            'admin/company/resource/view' => 'Deleted Resources',
            'admin/dashboard' => 'Dashboard',
            'admin/dashboard/new' => 'Dashboard',
            'admin/infra/view/new' => 'Setup Infra',
            'admin/infra/view' => 'Setup Infra',
            'admin/digital-twin-new/users' => 'Man',
            'admin/digital-twin-new/machines' => 'Machine',
            'admin/digital-twin-new/materials' => 'Material',
            'admin/digital-twin-new/areas' => 'Area',
            'admin/digital-twin-new/lines' => 'Line',
            'admin/digital-twin-new/shift' => 'Shift',
            'admin/digital-twin-new/sap' => 'API',
            'admin/digital-twin-new/bot' => 'API',
            'admin/material/type' => 'Add SKU',
            'admin/material/subsku' => 'Add SUB SKU',
            'admin/material/type/tag' => 'Add Material Tag',
            'admin/data/model/add' => 'Data Model',
            'admin/module/list/new' => 'Module Setting',
            'admin/reason/master' => 'Rejection Reason',
            'admin/dynamiclabel/new' => 'Dynamic Labels',
            'admin/dynamiclabelnew' => 'Dynamic Module Labels',
            'admin/module/url' => 'Link Dashboard & Reports',
            'admin/bot-api/add' => 'BOT Configuration',
            'admin/raise/ticket' => 'Raise Tickets',
            'admin/iot_data_upload_list' => 'IOT Sample Data',
            'admin/global/question/tag/list' => 'Question Tags',
            'admin/data_api_builder' => 'Data API Builder',
            'admin/bot_api_builder' => 'BOT API Builder',
            'admin/builder' => 'Query Builder',
            'admin/settings/manage-fvf-combined' => 'Manage Supervisor Jobs',
            'admin/settings/announcements' => 'Announcement',
            'admin/pqcs/vendor-material/list' => 'PQCS Vendor Material Management',
            'admin/settings/manage_highlights' => 'Manage Highlights',
            'admin/external/report/add' => 'Link External Reports',
            'admin/formviaform/task-transfer' => 'Task Transfer',
            'admin/user-persona/manage-controls' => 'User Persona',
        );
    }
}

if (!function_exists('browser_tab_name_from_path')) {
    function browser_tab_name_from_path($path)
    {
        $parts = browser_tab_path_parts($path);
        if (count($parts) === 0) {
            return '';
        }
        $last = $parts[count($parts) - 1];
        $split = browser_tab_split_action($last);
        $subject = browser_tab_subject_parts($parts);
        $subject = browser_tab_append_subject($subject, $split['subject']);
        if ($split['action'] === '') {
            return browser_tab_join_parts(array_slice($parts, -2));
        }
        if ($split['action'] === 'New' && browser_tab_join_parts($subject) === 'Infra') {
            return 'Setup Infra';
        }
        if (count($subject) === 0) {
            return $split['action'];
        }
        if ($split['action'] === 'List') {
            return browser_tab_join_parts(array_slice($subject, -2));
        }
        return $split['action'] . ' ' . browser_tab_join_parts(array_slice($subject, -2));
    }
}

if (!function_exists('browser_tab_path_parts')) {
    function browser_tab_path_parts($path)
    {
        $skip = array('admin', 'web', 'digital-twin-new');
        $parts = array();
        foreach (explode('/', (string) $path) as $part) {
            if ($part === '' || ctype_digit($part) || in_array($part, $skip, true)) {
                continue;
            }
            $parts[] = $part;
        }
        return $parts;
    }
}

if (!function_exists('browser_tab_split_action')) {
    function browser_tab_split_action($segment)
    {
        $actions = array(
            'add' => 'Add',
            'create' => 'Add',
            'edit' => 'Edit',
            'update' => 'Edit',
            'view' => 'View',
            'show' => 'View',
            'list' => 'List',
            'listing' => 'List',
            'new' => 'New',
            'upload' => 'Upload',
            'index' => 'List',
        );
        $lower = strtolower((string) $segment);
        if (isset($actions[$lower])) {
            return array('action' => $actions[$lower], 'subject' => '');
        }
        if (preg_match('/^(add|edit|create|update)[-_](.+)$/', $lower, $matches) === 1) {
            $action = ($matches[1] === 'edit' || $matches[1] === 'update') ? 'Edit' : 'Add';
            return array('action' => $action, 'subject' => $matches[2]);
        }
        if (preg_match('/^(.+)[-_](add|edit|create|update|list|view|new)$/', $lower, $matches) === 1) {
            return array('action' => $actions[$matches[2]], 'subject' => $matches[1]);
        }
        return array('action' => '', 'subject' => '');
    }
}

if (!function_exists('browser_tab_append_subject')) {
    function browser_tab_append_subject($subject, $embedded)
    {
        if ($embedded === '') {
            return $subject;
        }
        $current = browser_tab_join_parts(array_slice($subject, -1));
        if (strcasecmp($current, browser_tab_humanize($embedded)) === 0) {
            return $subject;
        }
        $subject[] = $embedded;
        return $subject;
    }
}

if (!function_exists('browser_tab_subject_parts')) {
    function browser_tab_subject_parts($parts)
    {
        $fillers = array('view', 'new', 'list', 'listing', 'index', 'show', 'add', 'edit', 'create', 'update', 'upload');
        $subject = array();
        $lastIndex = count($parts) - 1;
        foreach ($parts as $index => $part) {
            if ($index === $lastIndex || in_array(strtolower($part), $fillers, true)) {
                continue;
            }
            $subject[] = $part;
        }
        return $subject;
    }
}

if (!function_exists('browser_tab_humanize')) {
    function browser_tab_humanize($segment)
    {
        $text = ucwords(str_replace(array('-', '_'), ' ', (string) $segment));
        $replacements = array(
            'Api' => 'API',
            'Sku' => 'SKU',
            'Sap' => 'SAP',
            'Iot' => 'IoT',
            'Qr' => 'QR',
            'Id' => 'ID',
        );
        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }
}

if (!function_exists('browser_tab_join_parts')) {
    function browser_tab_join_parts($parts)
    {
        $words = array();
        foreach ($parts as $part) {
            if ($part !== '') {
                $words[] = browser_tab_humanize($part);
            }
        }
        return trim(implode(' ', $words));
    }
}

if (!function_exists('browser_tab_apply_edit')) {
    function browser_tab_apply_edit($name, $query)
    {
        if (stripos($name, 'Add ') !== 0 || !browser_tab_request_is_edit($query)) {
            return $name;
        }
        return 'Edit ' . substr($name, 4);
    }
}

if (!function_exists('browser_tab_request_is_edit')) {
    function browser_tab_request_is_edit($query)
    {
        if (!is_array($query)) {
            return false;
        }
        foreach ($query as $key => $value) {
            if (browser_tab_is_entity_id($key, $value)) {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('browser_tab_is_entity_id')) {
    function browser_tab_is_entity_id($key, $value)
    {
        $key = (string) $key;
        if ($value === '' || $value === null || $value === '0' || $value === 0) {
            return false;
        }
        $ignored = array('module_id', 'plant_id', 'site_id', 'department_id', 'clear', 'type', 'page', 'offset', 'limit', 'view_type', 'tab');
        if (in_array($key, $ignored, true)) {
            return false;
        }
        return $key === 'id' || substr($key, -3) === '_id';
    }
}

// [Shiv shankar - 27 Nov 2026 - shared trim, empty, spaces, and length check]
if (!function_exists('dfos_text_error')) {
    function dfos_text_error($value, $label, $maxLength = 0)
    {
        $clean = is_string($value) ? trim($value) : '';
        if ($clean === '') {
            return $label . ' cannot contain only spaces.';
        }
        if ($maxLength > 0) {
            $length = function_exists('mb_strlen') ? mb_strlen($clean, 'UTF-8') : strlen($clean);
            if ($length > $maxLength) {
                return $label . ' cannot be longer than ' . $maxLength . ' characters.';
            }
        }
        return '';
    }
}

// [Shiv shankar - 27 Nov 2026 - shared trim and spaces check for a list of fields]
if (!function_exists('dfos_text_list_check')) {
    function dfos_text_list_check($values, $label, $maxLength = 0)
    {
        if (!is_array($values)) {
            return array('error' => $label . ' cannot contain only spaces.', 'values' => array());
        }
        $clean = array();
        foreach ($values as $key => $value) {
            $error = dfos_text_error($value, $label, $maxLength);
            if ($error !== '') {
                return array('error' => $error, 'values' => array());
            }
            $clean[$key] = trim($value);
        }
        return array('error' => '', 'values' => $clean);
    }
}
