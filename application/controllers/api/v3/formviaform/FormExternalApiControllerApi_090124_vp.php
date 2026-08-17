<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormExternalApiControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel');
    }
    

    /* API to fetch data of external api with some variables like {answer}
        #vipin@09Jan2023
    */
    public function fetchData_post()
    {
    	try {

            $user_id = $this->input->post("user_id");
            $question_id = $this->input->post("question_id");
            $answer = $this->input->post("answer");

            $param_req = ['question_id', 'user_id', 'answer'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            // $question_data = $this->db->get_where('form_via_form_main_fields',array('fvf_main_field_id' => $question_id))->row_array();
            $question_conf = $this->db->get_where('form_via_form_main_field_configurations',array('question_id' => $question_id))->result_array();
            if(!$question_conf):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            foreach ($question_conf as $item) {
                $configurationType = $item['configuration_type'];
                if($item['parameter_value'] == '{answer}'){
                    $item['parameter_value'] = $answer;
                }
                if($item['configuration_type'] == 'raw'){
                    $item['parameter_value'] = str_replace('{answer}', $answer, $item['parameter_value']);
                }
                $resultArray[$configurationType][] = $item;
            }

            // if($resultArray['bodyType'][0]['parameter_value'] == 'raw'){

            // }
            $apiURL = $resultArray['url'][0]['parameter_value'];
            $api_parameters = $resultArray['api_parameters'][0]['parameter_value'];
            $apiMethod = $resultArray['method'][0]['parameter_value'];
            foreach ($resultArray['header'] as $key => $value) {
                if(!empty($value)){
                    if($value['parameter_key'] == 'Authorization' && $value['parameter_value'] == '{Authorization}'){
                        $headers[] = $value['parameter_key'].': '.$decodedToken->Authorization;    
                    }
                    else
                    {
                        $headers[] = $value['parameter_key'].': '.$value['parameter_value'];
                    }
                }
            }

            foreach ($resultArray['parameter'] as $key => $value) {
                if(!empty($value)){
                    $parameters[$value['parameter_key']] = $value['parameter_value'];
                }
            }

            $bodyVal = $resultArray['bodyType'][0]['parameter_value'];

            if($bodyVal == 'form-data'){
                foreach ($resultArray['form-data'] as $key => $value) {
                    if(!empty($value)){
                        $formData[$value['parameter_key']] = $value['parameter_value'];
                    }
                }
                $contentType = 'multipart/form-data';
            }
            else if($bodyVal == 'x-www-form-urlencoded'){
                foreach ($extapiData['x-www-form-urlencoded'] as $key => $value) {
                    if(!empty($value)){
                        $formData[$value['parameter_key']] = $value['parameter_value'];
                    }
                }
                $contentType = 'application/x-www-form-urlencoded';
            }
            else if($bodyVal == 'raw')
            {
                $rawType = $extapiData['rawType'][0]['parameter_value'];
                $formData = $extapiData['raw'][0]['parameter_value'];
                $contentType = 'raw';
                if($rawType = 'Text'){
                    $rowContentType = 'Content-Type: text/plain';
                }
                if($rawType = 'Javascript'){
                    $rowContentType = 'Content-Type: application/javascript';
                }
                if($rawType = 'JSON'){
                    $rowContentType = 'Content-Type: application/json';
                }
                if($rawType = 'HTML'){
                    $rowContentType = 'Content-Type: text/html';
                }
                if($rawType = 'XML'){
                    $rowContentType = 'Content-Type: application/xml';   
                }
            }

            if(!empty($parameters)){
                $apiURL = $apiURL.'?'.http_build_query($parameters);
            }
            $response = $this->callApiExternal($apiURL,$apiMethod,$formData,$headers,$contentType,$rowContentType);
            // print_r($response);
            $httpCode = !empty($response['httpCode']) ? $response['httpCode']: 200;
            if(!empty($response['data']['Root']) && is_array($response['data']['Root'])) {
                $req_array = $response['data']['Root'];
            }

            if(!empty($response['data']['data']) && is_array($response['data']['data'])) {
                $req_array = $response['data']['data'];
            }
            if(!empty($req_array)){
                $is_multiDim = $this->is_multidimensional_array($req_array);
                if($is_multiDim === false){
                    $req_array = [$req_array];
                }
            }

            if(empty($api_parameters)){
                $res_data = $req_array;
            }
            else
            {
                $api_parameters =  explode(',', $api_parameters);
                $i = 0;
                foreach ($req_array as $req_key => $req_value) {

                    foreach ($api_parameters as $value) {
                        $r_data[$i][$value] = $req_value[$value];
                    }
                    $i++;
                }
                $res_data = $r_data;
            }

            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $res_data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    function callApiExternal($url, $method = 'GET', $data = array(), $headers = array(), $contentType = 'application/json',$rawType='') {
        $ch = curl_init($url);
        

        // Set cURL options
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        // Add data to the request based on content type
        if ($contentType === 'application/x-www-form-urlencoded') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(array('Content-Type: application/x-www-form-urlencoded'), $headers));
        } elseif ($contentType === 'multipart/form-data') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(array('Content-Type: multipart/form-data'), $headers));
        } elseif ($contentType === 'raw') {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(array($rowContentType), $headers));
        }

        // Add headers to the request
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        // Execute the cURL session
        $response = curl_exec($ch);

        var_dump(curl_getinfo($ch));die();

        // Check for cURL errors
        if (curl_errno($ch)) {
            $error = 'Curl error: ' . curl_error($ch);
            return array('error' => $error);
        }

        // Get HTTP status code
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        // Close cURL session
        curl_close($ch);

        // Parse the response
        $responseData = json_decode($response, true);

        // Check for JSON decoding errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            return array('error' => 'Error decoding JSON response');
        }

        // Check for non-successful HTTP status codes
        if ($httpCode < 200 || $httpCode >= 300) {
            return array('error' => 'HTTP Error: ' . $httpCode,'httpCode' => $httpCode, 'data' => $responseData);
        }

        return array('data' => $responseData,'httpCode' => $httpCode);
    }
    function is_multidimensional_array($array) {
        if (!is_array($array)) {
            return false;
        }

        foreach ($array as $index => $element) {
            if (is_array($element)) {
                return $index;
            }
        }

        return false;
    }

}
?>