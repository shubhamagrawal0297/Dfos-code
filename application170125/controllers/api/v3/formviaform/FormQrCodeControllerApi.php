<?php 

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';

class FormQrCodeControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_qrcode_model');
        $this->load->model('FormViaFormMainModel');
    }
    
    /* To get Detail of QrCode on basis of its type. This is used when 'view info' button clicked in QrCode type Question
    *  Created by: Vipin
    * Created At: 23Jan2024
    */
    public function qrCodeDetail_post()
    {
    	try {
            $user_id = $this->input->post("user_id");
            $question_id = $this->input->post("question_id");
            $qrcode_data = $this->input->post("qrcode_data");

            $param_req = ['question_id', 'user_id'];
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
            $qrcode_data_array = json_decode($qrcode_data);
            $type = $qrcode_data_array->type;
            if($type != ''){
                if($type == 'resource'){
                    $arg['location_id'] = $qrcode_data_array->location_id;
                    $data = $this->Form_qrcode_model->getResourceQrData($arg);
                }
            }
            else
            {
                if($qrcode_data_array->model_id){
                    $arg['model_id'] = $qrcode_data_array->model_id;
                    $data['Model Name'] = $qrcode_data_array->model_name;
                    $data['SAP/FG Code'] = $qrcode_data_array->sap_code;
                    $data['machine_list'] = $this->Form_qrcode_model->getModelQrData($arg);

                }
            }
            if(empty($data)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $response = [
                'status' => 'success',
                'Root'=> [$data]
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

    /* To Validate QrCode on basis of its type. This is used when user scanned QrCode type Question
    *  Created by: Vipin
    * Created At: 23Jan2024
    */
    public function qrCodeValid_post()
    {
        try {
            $user_id = $this->input->post("user_id");
            $question_id = $this->input->post("question_id");
            $qrcode_data = $this->input->post("qrcode_data");
            
            $param_req = ['question_id', 'user_id'];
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
            $status = 'success';
            $qrcode_data_array = json_decode($qrcode_data);
            $question_data = $this->Sitefunction->getIdWiseData('form_via_form_main_fields','fvf_main_field_id',$question_id);
            if(empty($question_data)){
                 $response = [
                    'status' => 'error',
                    'message' => 'Incorrect Question Id'
                ];
                $this->response($response, 404);
            }
            $question_qr_type = $question_data->qrcode_type;

            //@kiran@24042024#qrcoderesourcemodelnamedisplay
            $return_data = array(
                "qrcode_value"=>"",
                "qrcode_display_value"=>"",
            );
            
            if(empty($question_qr_type)){
                if($qrcode_data_array->type == 'main_form_audit'){
                    $return_data['qrcode_value'] = (string)$qrcode_data_array->fvf_main_audit_id;
                }elseif($qrcode_data_array->fvf_main_audit_id !=''){
                    $return_data['qrcode_value'] = (string)$qrcode_data_array->fvf_main_audit_id;
                }else{
                    $return_data['qrcode_value'] = $qrcode_data;
                }
            }
            else
            {
                $type = $qrcode_data_array->type;
                if($question_qr_type == 'resource'){
                    if($type == 'resource'){
                        $return_data['qrcode_value'] = (string)$qrcode_data_array->location_id;
                        //@kiran@24042024#qrcoderesourcemodelnamedisplay
                        $resourceData = $this->Sitefunction->fetchData("locations",array("location_id"=>$return_data['qrcode_value']),"location_name")[0] ?? false;
                        $return_data['qrcode_display_value'] = $resourceData->location_name ?? "";  
                    }
                    else
                    {
                        $status = 'error';
                        $msg = 'Incorrect QR Code';
                    }
                }
                elseif($question_qr_type == 'model')
                {
                    if(!empty($qrcode_data_array->model_id)){
                        $return_data['qrcode_value'] = (string)$qrcode_data_array->model_id;
                        //@kiran@24042024#qrcoderesourcemodelnamedisplay
                        $return_data['qrcode_display_value'] = $qrcode_data_array->model_name ?? "";  
                    }
                    else
                    {
                        $status = 'error';
                        $msg = 'Incorrect QR Code';
                    }
                }
                //@kiran@21022024-Toray material validation : scan inward audit QR
                else if($question_qr_type == 'material'){
                    if(!empty($qrcode_data_array->fvf_main_audit_id)){
                        $return_data['qrcode_value'] = (string)$qrcode_data_array->fvf_main_audit_id;   
                    }else{
                        $status = 'error';
                        $msg = 'Incorrect QR Code';
                    }
                }
                
            }
            if($status == 'success'){
                //@kiran@24042024#qrcoderesourcemodelnamedisplay
                $return_data['qrcode_display_value'] = $return_data['qrcode_display_value'] ? $return_data['qrcode_display_value'] : $return_data['qrcode_value'];
                //end
                $response = [
                    'status' => 'success',
                    'Root'=> $return_data
                ];
                $this->response($response, 200);
            }
            if($status == 'error'){
                $response = [
                    'status' => 'error',
                    'message'=> $msg
                ];
                $this->response($response, 200);
            }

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