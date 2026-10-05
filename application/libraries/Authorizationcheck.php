<?php

//@kiran@19102023 - Global Authorization Library
// application/libraries/Authorization.php

class Authorizationcheck {

    public function __construct() {
        $this->CI = &get_instance();
    }

    public function checkAuthorization($is_screen=null) { #socialloginenable - is_screen
        
        $user_id = $this->CI->input->get('user_id') ?: $this->CI->input->post('user_id');
        $headers = $this->CI->input->request_headers();
        
        $authorizationHeader = null;
        $api_version = null;
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'api_version') {
                $api_version = $value;
            }
            if (strtolower($key) === 'authorization') {
                $authorizationHeader = $value;
                //break;//@kiran@090124-removed this line for api-version
            }
        }

        if (empty($authorizationHeader)) {
            return false; // Authorization header missing
        }
        
        $tokenData = $this->CI->Sitefunction->validateHeaderToken($authorizationHeader, $user_id, $is_screen);//@kiran@08052025 - Skip new password validation by passing is_screen=1 for company selection list api #socialloginenable
        if(!$tokenData):
            return false;
        endif;

        $api_version = getHeaderDataByName("api_version"); //@kiran@29012026#headernamechangephpfpm
        $platform_type = getHeaderDataByName("platform_type");
        //@mitesh@28092026#webDraftListApiVersion - Web always sends X-Api-Version 7; if only platform header is present, keep current draft-list behaviour
        if (($api_version === null || $api_version === '') && (int) $platform_type === 1) {
            $api_version = 7;
        }
        $tokenData->api_version = $api_version;//@kiran@090124-api-version-4
        $tokenData->platform_type = $platform_type;
                
        return $tokenData;
    }

    public function checkRequiredParameters($requiredParams,$method=null) {
        $method = $method ? $method : 'get';
        $missingParams = [];
        foreach ($requiredParams as $param) {
            if (!$this->CI->input->$method($param)) {
                $missingParams[] = $param;
            }
        }
        
        if($missingParams):
            return array(
                "status"=>'incomplete',
                "message"=>'Please complete all fields.',
                "missing_parameters"=>$missingParams
            );
        endif;

        return false; // No missing param
    }

}

?>