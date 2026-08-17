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
        $this->load->model('v3/Form_externalapi_model');
    }

    /*
    Created by : Kiran S
    Date : 10-Jan-2024
    Use : External answer type fetch data api call 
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

            $qnConfigData = $this->Sitefunction->fetchData("form_via_form_main_field_configurations",array("question_id"=>$question_id));
            if(!$qnConfigData):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data_config = [];
            foreach($qnConfigData as $item):
                if($item->parameter_value == '{answer}'):
                    $item['parameter_value'] = $answer;
                endif;
                if($item->parameter_value != '{answer}'):
                    $item->parameter_value = str_replace('{answer}', $answer, $item->parameter_value);
                endif;
                $data_config[$item->configuration_type][] = $item;
            endforeach;

            //Api enabled(1)/disabled(0)
            $apiStatus = $data_config['apiStatus'][0]->parameter_value;
            //Replace existing stored response with new-one (1 : New-Replace)
            $alwaysNew = $data_config['alwaysNew'][0]->parameter_value;

            if(!$apiStatus):
                $response = [
                    'status' => 'success',
                    'message' => 'This api is disabled by admin.',
                ];
                $this->response($response, 200);
            endif;

            //Return existing stored response in case of != 1
            if($alwaysNew != 1):
                $checkdata = $this->Sitefunction->fetchData("form_via_form_api_responses",["question_id"=>$question_id,"answer"=>$answer])[0] ?? false;
                if($checkdata->response):
                    $response = json_decode($checkdata->response,true);
                endif;
            endif;

            //Call api if alwaysNew == 1 and there is no value in stored response
            if($alwaysNew == 1 || !$response):
                $api_headers = [];
                foreach ($data_config['header'] as $key => $item):
                    if(empty($item))continue;
                    if($item->parameter_key == "Authorization" && $item->parameter_value == '{Authorization}'):
                        $item->parameter_value = $decodedToken->Authorization;
                    endif;
                    $api_headers[] = $item->parameter_key.':'.$item->parameter_value;
                endforeach;

                $api_parameters = [];
                foreach ($data_config['parameter'] as $key => $item):
                    if(empty($item))continue;
                    $api_parameters[$item->parameter_key] = $item->parameter_value;
                endforeach;

                $return_parameters = [];
                foreach ($data_config['api_parameters'] as $key => $item):
                    if($item->parameter_value):
                        $return_parameters = explode(',',$item->parameter_value);
                    endif;
                endforeach;

                $apiURL = $data_config['url'][0]->parameter_value;
                $apiMethod = $data_config['method'][0]->parameter_value;
                $bodyType = $data_config['bodyType'][0]->parameter_value;
                $rawType = $data_config['rawType'][0]->parameter_value;

                if($bodyType == 'raw'){
                    $api_parameters = '';
                    $api_parameters = $data_config['raw'][0]->parameter_value;
                }
                
                $argcall = array("apiURL"=>$apiURL,"apiMethod"=>$apiMethod,"api_parameters"=>$api_parameters,"api_headers"=>$api_headers,"bodyType"=>$bodyType,"rawType"=>$rawType);
                $response = $this->Form_externalapi_model->callApiExternal($argcall);

                if($response['status'] == 'error'):
                    $response = [
                        'status' => 'error',
                        'message' => 'Something went wrong',
                    ];
                    $this->response($response, 403);
                endif;
                                
                $checkdata = $this->Sitefunction->fetchData("form_via_form_api_responses",["question_id"=>$question_id,"answer"=>$answer])[0] ?? false;
                $insert_data['question_id'] = $question_id;
                $insert_data['answer'] = $answer;
                $insert_data['response'] = json_encode($response);
                $insert_data['created_at'] = CURRENT_DATETIME;
                if($checkdata):
                    $this->Sitefunction->updateData("form_via_form_api_responses","id",$checkdata->id,$insert_data);
                else:
                    $this->db->insert('form_via_form_api_responses',$insert_data);
                endif;
            endif;

            $responseData = $response['data'];
            $data = $responseData['Root'] ?? $responseData['data'] ?? $responseData['root'] ?? $responseData['result'] ?? $responseData;

            //@kiran@110124-Return only selected parameters
            if(!count(array_filter((is_array($data)?$data:[]), 'is_array')) > 0){
                //This is not a multi dimensional array
                $data = [$data];
            }

            //Return only selected parameter data
            if(!empty($return_parameters)):
                $filteredData = array_map(function($item) use ($return_parameters) {
                    return array_intersect_key($item, array_flip($return_parameters));
                }, $data);
                $data = $filteredData;
            endif;
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data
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
}
?>