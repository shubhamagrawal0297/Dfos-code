<?php

Class Form_externalapi_model extends CI_Model {
	
    public function __destruct() {
        $this->db->close();
    }

    public function callApiExternal($arg)
    {
        $apiURL = $arg['apiURL'];
        $apiMethod = $arg['apiMethod'];
        $api_parameters = $arg['api_parameters'];
        $api_headers = $arg['api_headers'];
        $bodyType = $arg['bodyType'];
        $rawType = $arg['rawType'];

        $ch = curl_init();

        if (strtolower($apiMethod) == 'get') {
            $apiURL = sprintf("%s?%s", $apiURL, http_build_query($api_parameters));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
            curl_setopt($ch, CURLOPT_HTTPHEADER, $api_headers);
        }
        
        curl_setopt($ch, CURLOPT_URL, $apiURL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($apiMethod));
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);   //@gunjan@20012025 - Disable SSL verification #sslverifyfalse

        
        if (strtolower($apiMethod) == 'post') {
            curl_setopt($ch, CURLOPT_POST, 1);
            if ($bodyType === 'x-www-form-urlencoded') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($api_parameters));
            } elseif ($bodyType === 'form-data') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $api_parameters);
            } elseif ($bodyType === 'raw') {
                curl_setopt($ch, CURLOPT_POSTFIELDS, $api_parameters);
            }
            $content_type = $this->getContentType($bodyType, $rawType);
            $api_headers[] = 'Content-Type: ' . $content_type;
            curl_setopt($ch, CURLOPT_HTTPHEADER, $api_headers);
        }
        
        // var_dump(curl_getinfo($ch));

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = 'Curl error: ' . curl_error($ch);
            return array('error' => $error,"status"=>"error");
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        $responseData = json_decode($response, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return array('error' => 'Error decoding JSON response',"status"=>"error");
        }


        if ($httpCode < 200 || $httpCode >= 300) {
            return array('error' => 'HTTP Error: ' . $httpCode, 'httpCode' => $httpCode, 'data' => $responseData,"status"=>"error");
        }

        if (!empty($responseData['code']) && ($responseData['code'] < 200 || $responseData['code'] >= 300)) {
            return array('error' => 'HTTP Error: ' . $responseData['code'], 'httpCode' => $responseData['code'], 'data' => $responseData,"status"=>"error");
        }

        return array('data' => $responseData, 'httpCode' => $httpCode,"status"=>"success");
    }

    function getContentType($bodyType, $rawType = null)
    {
        if ($bodyType == 'form-data') {
            return 'multipart/form-data';
        }
        if ($bodyType == 'x-www-form-urlencoded') {
            return 'application/x-www-form-urlencoded';
        }
        if ($bodyType == 'raw') {
            if ($rawType == 'Text') {
                return 'text/plain';
            }
            if ($rawType == 'Javascript') {
                return 'application/javascript';
            }
            if ($rawType == 'JSON') {
                return 'application/json';
            }
            if ($rawType == 'HTML') {
                return 'text/html';
            }
            if ($rawType == 'XML') {
                return 'application/xml';
            }
        }
        return 'application/json';
    }

}
?>