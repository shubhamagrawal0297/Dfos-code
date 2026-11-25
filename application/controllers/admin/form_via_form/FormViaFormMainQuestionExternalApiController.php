<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormViaFormMainQuestionExternalApiController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        $this->load->model('v3/Form_externalapi_model');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
    }

    /* add and edit view of external api configuration
        #vipin@09Jan2023
    */
    public function externalApiAdd($form_id,$section_id,$fvf_main_field_id)
    {
        $externalApiData = $this->db->get_where("form_via_form_main_field_configurations",array("question_id"=>$fvf_main_field_id))->result_array();
        foreach ($externalApiData as $item) {
            $configurationType = $item['configuration_type'];
            $resultArray[$configurationType][] = $item;
        }

        $btype = $resultArray['bodyType'][0]['parameter_value'];
        if($btype == 'raw'){
            $btype = 'rawData';
        }else if($btype == 'x-www-form-urlencoded')
        {
            $btype = 'urlencodeData';
        }
        else
        {
            $btype = 'formData';
        }

        $formData = $this->db->get_where('form_via_form_main_forms', array('fvf_main_form_id'=>$form_id))->row_array();
        $data['extapiData'] = $resultArray;
        $data['fvf_main_field_id'] = $fvf_main_field_id;
        $data['form_id'] = $form_id;
        $data['form_name'] = $formData['fvf_main_form_name'];
        $data['section_id'] = $section_id;
        $data['btype'] = $btype;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){ 
            $this->load->view('form_via_form/question/externalApi/external_api_new',$data);
        } else {
            $this->load->view('form_via_form/question/externalApi/external_api',$data);
        }

    }


    /* save external api configuration in database
        #vipin@09Jan2023
    */
    public function externalApiStore()
    {
        
        $fvf_main_field_id = $this->input->post("fvf_main_field_id");
        $apiMethod = $this->input->post("apiMethod");
        $apiURL = $this->input->post("apiURL");
        $parameterKey = $this->input->post("parameterKey");
        $parameterVal = $this->input->post("parameterVal");
        $headerKey = $this->input->post("headerKey");
        $headerVal = $this->input->post("headerVal");
        $bodyVal = $this->input->post("bodyVal");
        $rawType = $this->input->post("rawType");
        $rawData = $this->input->post("rawData");
        $formDataKey = $this->input->post("formDataKey");
        $formDataVal = $this->input->post("formDataVal");
        $urlencodeDataKey = $this->input->post("urlencodeDataKey");
        $urlencodeDataVal = $this->input->post("urlencodeDataVal");
        $saveResponse = $this->input->post("saveResponse");
        $apiStatus = $this->input->post("apiStatus");
        $alwaysNew = $this->input->post("alwaysNew");
        $responseData = $this->input->post("responseData");
        $api_view_type = $this->input->post("api_view_type");
        $api_parameters = $this->input->post("api_parameters");
        

        $data['question_id'] = $fvf_main_field_id;
        $data['question_type'] = 'ExternalApi';
        $data['created_at'] = date('Y-m-d H:i:s'); 
        $data['updated_at'] = date('Y-m-d H:i:s'); 
        
        //url
        $data['configuration_type'] = 'url';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $apiURL;
        $insertData[] = $data;

        //method
        $data['configuration_type'] = 'method';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $apiMethod;
        $insertData[] = $data;

        //parameter
        foreach ($parameterKey as $key => $value) {
            if(!empty($value)){
                $data['configuration_type'] = 'parameter';
                $data['parameter_key'] = $value;
                $data['parameter_value'] = $parameterVal[$key];
                $insertData[] = $data;
            }
        }

        //header
        foreach ($headerKey as $key => $value) {
            if(!empty($value)){
                $data['configuration_type'] = 'header';
                $data['parameter_key'] = $value;
                $data['parameter_value'] = $headerVal[$key];
                $insertData[] = $data;
            }
        }

        //body Type
        $data['configuration_type'] = 'bodyType';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $bodyVal;
        $insertData[] = $data;

        //api_view_type
        $data['configuration_type'] = 'api_view_type';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $api_view_type;
        $insertData[] = $data;

        //api_parameters
        $data['configuration_type'] = 'api_parameters'; 
        $data['parameter_key'] = '';
        $data['parameter_value'] = ($api_parameters && is_array($api_parameters)) ?implode(',', $api_parameters) : ''; #php8error - External api resolved
        $insertData[] = $data;

        //body data
        $data['configuration_type'] = $bodyVal;
        if($bodyVal == 'form-data'){
            foreach ($formDataKey as $key => $value) {
                if(!empty($value)){
                    $data['parameter_key'] = $value;
                    $data['parameter_value'] = $formDataVal[$key];
                    $insertData[] = $data;
                }
            }
        }
        else if($bodyVal == 'x-www-form-urlencoded'){
            foreach ($urlencodeDataKey as $key => $value) {
                if(!empty($value)){
                    $data['parameter_key'] = $value;
                    $data['parameter_value'] = $urlencodeDataVal[$key];
                    $insertData[] = $data;
                }
            }
        }
        else if($bodyVal == 'raw'){
                $data['parameter_key'] = '';
                $data['parameter_value'] = $rawData;
                $insertData[] = $data;

                $data['configuration_type'] = 'rawType';
                $data['parameter_key'] = '';
                $data['parameter_value'] = $rawType;
                $insertData[] = $data;
            
        }

        //save response
        if($saveResponse == '1'){
            $data['configuration_type'] = 'responseSave';
            $data['parameter_key'] = '';
            $data['parameter_value'] = '1';
            $insertData[] = $data;

            $data['configuration_type'] = 'response';
            $data['parameter_key'] = '';
            $data['parameter_value'] = $responseData;
            $insertData[] = $data;
        }

        //API Status
        $data['configuration_type'] = 'apiStatus';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $apiStatus;
        $insertData[] = $data;

        //alwaysNew
        $data['configuration_type'] = 'alwaysNew';
        $data['parameter_key'] = '';
        $data['parameter_value'] = $alwaysNew;
        $insertData[] = $data;

        $this->db->delete('form_via_form_main_field_configurations',array('question_id'=>$fvf_main_field_id));
        $this->db->insert_batch('form_via_form_main_field_configurations',$insertData);

        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }
    
    /* Fetch external api data
        #vipin@09Jan2023
    */
    public function externalApiFetch()
    {
        $data = $this->input->post('data');
        $dataArray = array();
        // Parse the URL-encoded string into an associative array
        parse_str($data, $dataArray);
        $apiMethod = $dataArray["apiMethod"];
        $apiURL = $dataArray["apiURL"];
        $parameterKey = $dataArray["parameterKey"];
        $parameterVal = $dataArray["parameterVal"];
        $headerKey = $dataArray["headerKey"];
        $headerVal = $dataArray["headerVal"];
        $bodyVal = $dataArray["bodyVal"];
        $rawType = $dataArray["rawType"];
        $formDataKey = $dataArray["formDataKey"];
        $formDataVal = $dataArray["formDataVal"];
        $urlencodeDataKey = $dataArray["urlencodeDataKey"];
        $urlencodeDataVal = $dataArray["urlencodeDataVal"];
        $rawData = $dataArray["rawData"]; 

        foreach ($headerKey as $key => $value) {
            if(!empty($value)){
                $headers[] = $value.': '.$headerVal[$key];
            }
        }
        //@kiran@03112026#apiHeader - pass login method and platform type on External API Fetch Data
        $headers = $headers ?? array();
        $loginMethod = $this->session->userdata('is_sociallogin') ? 1 : 0;
        $headers[] = 'X-Login-Method: ' . $loginMethod;
        $headers[] = 'X-Platform-Type: 1';


        foreach ($parameterKey as $key => $value) {
            if(!empty($value)){
                $parameters[$value] = $parameterVal[$key];
            }
        }


        if($bodyVal == 'form-data'){
            foreach ($formDataKey as $key => $value) {
                if(!empty($value)){
                    $formData[$value] = $formDataVal[$key];
                }
            }
            $contentType = 'multipart/form-data';
        }
        else if($bodyVal == 'x-www-form-urlencoded'){
            foreach ($urlencodeDataKey as $key => $value) {
                if(!empty($value)){
                    $formData[$value] = $urlencodeDataVal[$key];
                }
            }
            $contentType = 'application/x-www-form-urlencoded';
        }
        else if($bodyVal == 'raw')
        {
            $formData = $rawData;
            $contentType = 'raw';
            if($rawType == 'Text'){
                $rowContentType = 'Content-Type: text/plain';
            }
            if($rawType == 'Javascript'){
                $rowContentType = 'Content-Type: application/javascript';
            }
            if($rawType == 'JSON'){
                $rowContentType = 'Content-Type: application/json';
            }
            if($rawType == 'HTML'){
                $rowContentType = 'Content-Type: text/html';
            }
            if($rawType == 'XML'){
                $rowContentType = 'Content-Type: application/xml';   
            }
        }
        if(!empty($parameters)){
            $apiURL = $apiURL.'?'.http_build_query($parameters);
        }
        $response = $this->callApiExternal($apiURL,$apiMethod,$formData,$headers,$contentType,$rowContentType);
        $responseData = $response['data'];
        $data = $responseData['Root'] ?? $responseData['data'] ?? $responseData['root'] ?? $responseData;
        $is_multiDim = $this->is_multidimensional_array($data);
        if($is_multiDim === false){
            $data_columns = array_keys($data);
        }
        else
        {
            $data_columns = array_keys($data[$is_multiDim]);
        }
        foreach ($data_columns as $key => $value) {
            $data_return[] = $value;
        }
        $response_data['all_data'] = $response;
        $response_data['parameter'] = $data_return;
        echo json_encode($response_data);
    }


    /* To call api for external api question type
        #vipin@09Jan2023
    */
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
                curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(array($rawType), $headers));
        }

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, dfos_curl_ssl_verify_peer());

        // Add headers to the request
        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }
        // Execute the cURL session
        $response = curl_exec($ch);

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
            return array('error' => 'HTTP Error: ' . $httpCode, 'data' => $responseData);
        }

        return array('data' => $responseData);
    }

    /* check if array is single dimension or multidimension
        #vipin@09Jan2023
    */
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
