<?php

//@kiran@19102023 - Global Authorization Library
// application/libraries/Authorization.php

class Authorizationcheck {

    public function __construct() {
        $this->CI = &get_instance();
    }

    public function checkAuthorization() {
        
        $user_id = $this->CI->input->get('user_id') ?: $this->CI->input->post('user_id');
        $headers = $this->CI->input->request_headers();
        
        $authorizationHeader = null;
        foreach ($headers as $key => $value) {
            if (strtolower($key) === 'authorization') {
                $authorizationHeader = $value;
                break;
            }
        }

        if (empty($authorizationHeader)) {
            return false; // Authorization header missing
        }

        return $this->CI->Sitefunction->validateHeaderToken($authorizationHeader, $user_id);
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