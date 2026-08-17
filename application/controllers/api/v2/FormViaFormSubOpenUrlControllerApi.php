<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormSubOpenUrlControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormWorkFlowModel');
        $this->load->model('FormViaFormMainModel');
        
        $techfiles = array();
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    
    public function subFormList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));
        
        if(!$user_id || !$fvf_main_form_id || !$fvf_main_audit_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $array_arg = array("plant_id"=>$decodedToken->plant_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"user_id"=>$user_id);
        $formlist_data = $this->FormViaFormSubModel->getSubFormListApi($array_arg);
        
        if(count($formlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $formlist_data;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function subFormQuestionsList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_sub_form_id = trim($this->input->get("fvf_sub_form_id"));

        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
        
        if(!$user_id || !$fvf_sub_form_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $array_arg = array("fvf_sub_form_id"=>$fvf_sub_form_id);
        $fielslist_data = $this->FormViaFormSubModel->getSubFormFieldsListApi($array_arg);
        
        if(count($fielslist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $data = array();
        foreach ($fielslist_data as $key => $value) {

            $value->prefilled_answer = "";

            if($value->global_tag_id && $fvf_main_form_id && $fvf_main_audit_id && ($value->fvf_sub_field_type == "Textbox" || $value->fvf_sub_field_type == "Number")) {
                $array_arg = array("global_tag_id"=>$value->global_tag_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id);
                $value->prefilled_answer = $this->FormViaFormSubModel->getPrefilledAnswerApi($array_arg);
            }
            
            $field_options = $this->FormViaFormSubModel->getSubFieldOptionsApi($value->fvf_sub_field_id);

            if($value->fvf_sub_field_type == "Resource"){
                $array_arg = array("question_resources"=>$value->question_resources);
                $resouces_data = $this->FormViaFormSubModel->getQuestionResourceList($array_arg);
                $field_options = $resouces_data;
            }
            if($value->fvf_sub_field_type == "Material"){
                $array_arg = array("question_material"=>$value->question_material);
                $material_data = $this->FormViaFormSubModel->getQuestionMaterialList($array_arg);
                $field_options = $material_data;
            }
            if($value->fvf_sub_field_type == "User"){
                $array_arg = array("question_user"=>$value->question_user);
                $user_data = $this->FormViaFormSubModel->getQuestionUserList($array_arg);
                $field_options = $user_data;
            }

            if($value->fvf_sub_field_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_image/".$value->fvf_sub_field_image;
                $value->fvf_sub_field_image = file_exists($image_url) ?  site_url().$image_url : "";
            }

            $value->fvf_sub_field_nc_name = $value->fvf_sub_field_nc_name ? $value->fvf_sub_field_nc_name : "NC";

            /* Hide question */
            $field_options_ar = array();
            foreach ($field_options as $keyop => $value_aop) {
                $op_questions_ar = array();
                if($value_aop->fvf_sub_field_type == "Dropdown"){
                    $op_questions = $this->FormViaFormSubModel->getFvFOptionQuestionsApi($value->fvf_sub_field_id,$value_aop->fvf_sub_field_option_id);
                    foreach ($op_questions as $keyoqo => $value_oqo) {
                        $option_question_options = $this->FormViaFormSubModel->getFvfOptionQuestionOptionsApi($value_oqo->opt_question_id);
                        //Option question material
                        if($value_oqo->answer_type == "Material" && $value_oqo->question_material){
                            $array_mt = array("question_material"=>$value_oqo->question_material);
                            $opt_material_data = $this->FormViaFormMainModel->getOptionQuestionMaterialList($array_mt);
                            $option_question_options = $opt_material_data;
                        }

                        //Option question Subresource
                        if($value_oqo->answer_type == "Subresource"){
                            $array_mt = array("question_material"=>$value_oqo->question_material);
                            $resource_id = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"resource_id")[0]->resource_id ?? "";
                            if($resource_id){
                                $arg_sub = array("resource_id"=>$resource_id);
                                $option_question_options = $this->FormViaFormSubModel->getHidQuestionSubResources($arg_sub);
                            }
                        }

                        $value_oqo->option_question_options = $option_question_options;
                        $op_questions_ar[] = $value_oqo;
                    }
                }
                $value_aop->option_questions = $op_questions_ar;
                $field_options_ar[] = $value_aop;
            }
            /* end hide*/

            $value->field_options = $field_options_ar ? $field_options_ar : array();
            $data[] = $value;
        }
        $status = "success";
        $message = "Record listed";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function subFormAuditOpenUrlInsert_post()
    {
        //[{"fvf_field_id":"1","fvf_field_name":"test question","answer":"my first answer","fvf_field_option_id":"1"}]

        $user_id = trim($this->input->post("user_id"));
        $module_id = trim($this->input->post("module_id"));
        $fvf_sub_form_id = trim($this->input->post("fvf_sub_form_id"));
        $fvf_main_audit_id = trim($this->input->post("fvf_main_audit_id"));
        $form_answer_json = trim($this->input->post("form_answer_json"));
        $company_id =  trim($this->input->post("company_id"));
        $site_id = trim($this->input->post("site_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $area_id = trim($this->input->post("area_id"));

        if(!$user_id || !$fvf_sub_form_id || !$form_answer_json || !$fvf_main_audit_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        
        
        if(!$this->is_json($form_answer_json))  {
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        /* Check Material QTY */
        $form_answer_array = json_decode($form_answer_json);
        $this->load->model("MaterialModel");
        foreach ($form_answer_array as $key => $value) {
            
            if($value->fvf_sub_field_type == "Material"){

                $fielddata = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$value->fvf_sub_field_id);

                if($fielddata->is_value){

                    if(!$value->is_value){
                        $status = "error";
                        $message = "Please enter material quantity.";
                        $techfiles = (object) array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }

                    $array_arg = array("material_name"=>$value->answer,"company_id"=>$company_id);
                    $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                    if($material_data){
                        $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
                        if($value->is_value > $available_qty){
                            $is_not_qty = 1;
                        }
                    }
                }
            }
                
            $hide_question_ar = $value->option_question_answer;
            if($hide_question_ar && !$is_not_qty){
                foreach($hide_question_ar as $key_h => $value_hide){
                    
                    if($value_hide->answer_type == "Material"){

                        $hidefielddata = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields_opt_questions","opt_question_id",$value_hide->opt_question_id);

                        if($hidefielddata->is_value){

                            if(!$value_hide->is_value){
                                $status = "error";
                                $message = "Please enter material quantity.";
                                $techfiles = (object) array();
                                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                            }

                            $array_arg = array("material_name"=>$value_hide->fvf_sub_op_quest_answer,"company_id"=>$decodedToken->company_id);
                            $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                            if($material_data){
                                $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
                                if($value_hide->is_value > $available_qty){
                                    $is_not_qty = 1;
                                }
                            }
                        }
                    }
                }
            }
            
            if($is_not_qty){
                $status = "error";
                $message = "Selected material is out of stock. So you are not allowed to proceed for this audit. ";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        /* End */

        $insert_audit = array(
            "user_id"=>$user_id,
            "fvf_sub_form_id"=>$fvf_sub_form_id,
            "fvf_main_audit_id"=>$fvf_main_audit_id,
            "module_id"=>$module_id,
            "site_id"=>$site_id ? $site_id : 0,
            "plant_id"=>$plant_id ? $plant_id : 0,
            "area_id"=>$area_id ? $area_id : 0,
            "created_at"=>CURRENT_DATETIME,
            "updated_at"=>CURRENT_DATETIME
        );
        $fvf_sub_audit_id = $this->Sitefunction->insertData("form_via_form_sub_audits",$insert_audit);

        if(!$fvf_sub_audit_id){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $report_mainformquestions = "";

        $temp_question_id = "";
        $temp_repeat_id = 0;

        foreach ($form_answer_array as $key => $value) {
            if($value->answer || $value->answer == 0 || $value->fvf_sub_field_type == "no_answer_type" || $value->fvf_sub_field_type == "Attachment" || $value->fvf_sub_field_type == "SpecialBarcode"){
                $insert_ar = array(
                    "user_id"=>$user_id,
                    "fvf_sub_form_id"=>$fvf_sub_form_id,
                    "fvf_sub_audit_id"=>$fvf_sub_audit_id,
                    "fvf_sub_field_id"=>$value->fvf_sub_field_id,
                    "fvf_sub_field_name"=>$value->fvf_sub_field_name,
                    "fvf_sub_field_type"=>$value->fvf_sub_field_type,
                    "answer"=>(($value->answer || $value->answer == 0) && $value->answer !=NULL) ? $value->answer : "",
                    "answer_image"=>isset($value->audit_temp_image) && $value->audit_temp_image ? $value->audit_temp_image : "",
                    "answer_remark"=>isset($value->answer_remark) && $value->answer_remark ? $value->answer_remark : "",
                    "fvf_sub_field_option_id"=>isset($value->fvf_sub_field_option_id) && $value->fvf_sub_field_option_id ? $value->fvf_sub_field_option_id : 0,
                    "is_nc_marked"=>isset($value->is_nc_marked) && $value->is_nc_marked ? 1 : 0,
                    "nc_remark"=>isset($value->nc_remark) ? $value->nc_remark : "",
                    "is_improvement"=>isset($value->is_improvement) && $value->is_improvement ? 1 : 0,
                    "is_rnc"=>isset($value->is_rnc) && $value->is_rnc ? 1 : 0,
                    "is_value"=>isset($value->is_value) ? $value->is_value : NULL,
                    "created_at"=>CURRENT_DATETIME,
                );

                if($value->fvf_sub_field_type == "Dropdown" || $value->fvf_sub_field_type == "Radio" || $value->fvf_sub_field_type == "Checkbox") 
                {
                    $array_op = array("fvf_sub_field_id"=>$value->fvf_sub_field_id,"field_answer"=>$value->answer);
                    $option_data = $this->FormViaFormSubModel->getAnsOptionId($array_op);
                    if($option_data && $option_data->optionids){
                        $insert_ar['fvf_sub_field_option_id'] = $option_data->optionids;
                        $send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                        $report_mainformquestions = $option_data->report_mainformquestions ? $option_data->report_mainformquestions : $report_mainformquestions;
                    }
                }

                if($value->fvf_sub_field_type == "Resource"){
                    $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $resource_data = $this->FormViaFormMainModel->getResourceIdFromName($array_arg);
                    if($resource_data){
                        $insert_ar['fvf_sub_field_option_id'] = $resource_data->location_id;
                    }
                }
                if($value->fvf_sub_field_type == "Material"){
                    $array_arg = array("material_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                    if($material_data){
                        $insert_ar['fvf_sub_field_option_id'] = $material_data->material_id;
                        if($value->is_value){
                            $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$user_id,"flag"=>2);
                            $this->insertMaterialStock($material_stock);
                        }
                    }
                }

                if($value->is_nc_marked){
                    $insert_ar['task_responsibility_id'] = $value->task_responsibility_id ? $value->task_responsibility_id : 0;
                    $insert_ar['task_target_date'] = $value->task_target_date ? $value->task_target_date : "0000-00-00";
                    $insert_ar['task_status'] = 1;
                    $insert_ar['task_assigned_at'] = CURRENT_DATETIME;
                }

                /* Repeat Question*/
                if($temp_question_id == $value->fvf_sub_field_id){
                    $temp_repeat_id = $temp_repeat_id+1;
                    $temp_question_id = $value->fvf_sub_field_id;
                }else{
                    $temp_repeat_id = 0;
                    $temp_question_id = $value->fvf_sub_field_id;
                }
                $insert_ar['question_repeat_id'] = $temp_repeat_id;
                /* End */

                $audited_id = $this->Sitefunction->insertData("form_via_form_sub_audit_answers",$insert_ar);
                
                if($audited_id && isset($value->option_question_answer) && $value->option_question_answer){
                    $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$audited_id,"user_id"=>$user_id,"company_id"=>$decodedToken->company_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                    $this->insertFvFSubOptionQuestionAudit($insert_arg);
                }
            }
        }

        /*if($send_report_ids){
            $this->load->model('FormViaFormMailFlowModel');
            $array_arg = array("report_usersids"=>$send_report_ids,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"report_mainformquestions"=>$report_mainformquestions);
            $this->FormViaFormMailFlowModel->sendReportToMailFlowUserSubform($array_arg);
        }*/

        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"fvf_sub_form_id"=>$fvf_sub_form_id,"module_id"=>$module_id);
        $this->NotificationModel->sendNotificationSubFormSubmission($array_arg);

        $array_ntap = array("fvf_sub_audit_id"=>$fvf_sub_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
        $this->FormViaFormSubModel->sendNotificationToSubFormApprovers($array_ntap);
        
        //Area level mail flow
        /*if($area_id){
            $this->load->model('FormViaFormMailFlowModel');
            $array_arg_area = array("form_id"=>$fvf_sub_form_id,"form_type"=>"sub","area_id"=>$area_id);
            $is_mailflow = $this->Sitefunction->fetchData("form_via_form_reportflow_area",$array_arg_area);
            if ($is_mailflow && $is_mailflow[0]->user_ids) {
                $report_usersids = $is_mailflow[0]->user_ids;
                $array_arg = array("report_usersids"=>$report_usersids,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                $this->FormViaFormMailFlowModel->sendReportToMailFlowUserSubform($array_arg);
            }
        }*/
        
        $status = "success";
        $message = "Audited successfully.";
        $techfiles = (object) array("fvf_sub_audit_id"=>$fvf_sub_audit_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    function insertFvFSubOptionQuestionAudit($array_arg){
        //"option_question_answer":[{"opt_question_id":8,"opt_question_name":"Test","answer_type":"Radio","fvf_sub_op_quest_answer":"yes","fvf_sub_op_quest_answer_remark":"test remark","is_value":"4"}]
        foreach ($array_arg['option_question_answer'] as $key => $value) {
            $insert_array = array(
                "user_id"=>$array_arg['user_id'],
                "fvf_sub_ans_id"=>$array_arg['audit_id'],
                "opt_question_id"=>$value->opt_question_id,
                "opt_question_name"=>$value->opt_question_name,
                "answer_type"=>$value->answer_type,
                "fvf_sub_op_quest_answer"=>$value->fvf_sub_op_quest_answer,
                "fvf_sub_op_quest_answer_remark"=>$value->fvf_sub_op_quest_answer_remark,
                "is_value"=>$value->is_value ? $value->is_value : NULL,
                "created_at"=>CURRENT_DATETIME
            );
            //Option question Material
            if($value->answer_type == "Material"){
                $array_mt = array("material_name"=>$value->answer,"company_id"=>$array_arg['company_id']);
                $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_mt);
                if($material_data){
                    if($value->is_value){
                        $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$array_arg['user_id'],"flag"=>2);
                        $this->insertMaterialStock($material_stock);
                    }
                }
            }

            if($value->answer_type == 'Subresource'):
                $resource_id = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']),"resource_id")[0]->resource_id ?? "";
                if($resource_id):
                    $insert_array['fvf_sub_op_quest_option_id'] = $this->Sitefunction->fetchData("subresources",array("resource_id"=>$resource_id,"subresource_name"=>$value->fvf_sub_op_quest_answer),"subresource_id")[0]->subresource_id ?? NULL;
                endif;
            endif;
            
            $inserted_id = $this->Sitefunction->insertData("form_via_form_sub_opt_quest_audits",$insert_array);
        }
    }

    public function insertMaterialStock($array_arg){
        $data_insert = array(
            "user_id"=>$array_arg['user_id'],   
            "material_id"=>$array_arg['material_id'],
            "quantity"=>$array_arg['quantity'],
            "flag"=>$array_arg['flag'],
            'created_at'=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("material_store",$data_insert);
    }

    public function subFormAuditList_get()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $user_id = $this->input->get("user_id");

        if(!$fvf_main_audit_id || !$user_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $array_arg = array("user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
        $subauditlist = $this->FormViaFormSubModel->getSubAuditListApi($array_arg); 

        if(count($subauditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $status = "success";
        $message = "Audit listed.";
        $techfiles = $subauditlist;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    public function fvmSubAuditApprove_post()
    {
        $user_id = $this->input->post("user_id");
        $approve_status = $this->input->post("approve_status");// 1,2
        $approver_remark = $this->input->post("approver_remark");
        $fvf_sub_audit_id = $this->input->post("fvf_sub_audit_id");

        if(!$approve_status || !$user_id || !$fvf_sub_audit_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //0 as Pending , 1 as Approved 2 as Rejected

        $audit_approve = array(
            "approve_status"=>$approve_status,
            "approver_remark"=>$approver_remark ? $approver_remark : "",
            "approver_id"=>$user_id,
            "approved_at"=>CURRENT_DATETIME
        );
        $up_res = $this->Sitefunction->updateData("form_via_form_sub_audits","fvf_sub_audit_id",$fvf_sub_audit_id,$audit_approve);

        if(!$up_res){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $approve_status_name  = $approve_status == 1 ? "Approved" : "Rejected";

        $status = "success";
        $message = $approve_status_name." successfully.";
        $techfiles = (object) array("fvf_sub_audit_id"=>$fvf_sub_audit_id);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    /* New changes */
    public function subFormAuditDetailStepWiseNew_get()
    {
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $fvf_sub_audit_id = $this->input->get("fvf_sub_audit_id");
        $user_id = $this->input->get("user_id");

        if(!$fvf_main_audit_id || !$user_id || !$fvf_sub_form_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $array_arg = array("user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id,"fvf_sub_audit_id"=>$fvf_sub_audit_id);
        $subauditlist = $this->FormViaFormSubModel->getSubAuditListNewApi($array_arg);

        if(count($subauditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $data = array();

        foreach ($subauditlist as $key => $value) {

            $approve_data = array();
            $approve_detail = $this->Sitefunction->getIdWiseData("form_via_form_sub_audits","fvf_sub_audit_id",$value->fvf_sub_audit_id);
            if($approve_detail){

                $form_data = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$approve_detail->fvf_sub_form_id);

                $approve_status = $approve_detail->approve_status;
                $approve_status_name = "";
                if($approve_status == "0"){
                    $approve_status_name = "Pending";
                }else if($approve_status == "1"){
                    $approve_status_name = "Approved";
                }else if($approve_status == "2"){
                    $approve_status_name = "Rejected";
                }
                $approve_data['approve_status'] = $approve_status_name;

                $approver_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$approve_detail->approver_id);
                $approver_name = $approver_data ? $approver_data->firstname." ".$approver_data->lastname : '';
                $approve_data['approver_name'] = $approver_name;
                $approve_date = $approve_detail->approved_at;
                $approve_data['approve_date'] = $approve_date != "0000-00-00" ? $approve_date : "";

                $approve_data['is_apr_rjc_btn'] = 0;
                if($form_data  && $approve_status == 0 && $form_data->approver_users && in_array($user_id, explode(',',$form_data->approver_users))){
                    $approve_data['is_apr_rjc_btn'] = 1;
                }
                
            }
            $approve_data = (object) $approve_data;

            $auditdata = array();
            $subauditdetail = $this->FormViaFormSubModel->getSubAuditDetailNewApi($value->fvf_sub_audit_id);
            foreach ($subauditdetail as $key => $value_d) {

                if($value_d->fvf_sub_field_type == "Attachment"){
                    $value_d->answer = $value_d->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$value_d->answer : "";
                }

                $value_d->answer_image = $value_d->answer_image ?  site_url()."uploads/form_via_form/answer_images/".$value_d->answer_image : "";
                $option_audit = $this->FormViaFormSubModel->getFvFOptionAuditListApi($value_d->fvf_sub_ans_id);
                $value_d->option_audit = $option_audit;

                $auditdata[] = $value_d;
            }

            $array_arg_task = array("fvf_sub_audit_id"=>$value->fvf_sub_audit_id);
            $task_data = $this->FormViaFormSubModel->getTaskListApi($array_arg_task);

            $task_detail = array();
            foreach ($task_data as $keytask => $value_task) {
                $value_task->is_task_submit = 0;
                if($value_task->task_responsibility_id == $user_id && $value_task->task_status !=2){
                    $value_task->is_task_submit = 1;
                }

                if($value_task->task_completion_image){
                    $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$value_task->task_completion_image;
                    $value_task->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
                }

                $question_data = $this->Sitefunction->getIdWiseData("form_via_form_sub_fields","fvf_sub_field_id",$value_task->question_id);
                $value_task->is_task_completion_image_required = $question_data ? $question_data->is_task_completion_image_required : "1";
                $value_task->is_dynamic_completion_date = $question_data ? $question_data->is_dynamic_completion_date : "0";

                $value_task->task_responsibility_name = $value_task->task_responsibility_name ? $value_task->task_responsibility_name : "";

                if($value_task->task_completion_at){
                    $value_task->task_completion_date = $value_task->task_completion_date." ".date("h:i A",strtotime($value_task->task_completion_at));
                }

                $task_detail[] = $value_task;
            }

            $value->is_action_tab = $task_detail ? 1 : 0;
            $value->is_approve_tab = $value->approver_users ? 1 : 0;

            $value->audit_status_name = "Submitted";
            $value->task_status_name = $this->FormViaFormSubModel->checkTaskStatus($value->fvf_sub_audit_id);
            
            $value->audited_by = "";
            $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id = '".$value->user_id."'");
            if($res->num_rows() > 0){
                $value->audited_by = $res->row()->name;
            }

            $value->audit_data = (object) array("audit_detail"=>$auditdata,"task_detail"=>$task_detail,"approve_detail"=>$approve_data);

            $data[] = $value;

        }
        

        $status = "success";
        $message = "Audit detail listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function subFormAuditListNew_get(){

        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_sub_form_id = $this->input->get("fvf_sub_form_id");
        $user_id = $this->input->get("user_id");

        if(!$fvf_main_audit_id || !$user_id || !$fvf_sub_form_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $array_arg = array("user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_sub_form_id"=>$fvf_sub_form_id);
        $subauditlist = $this->FormViaFormSubModel->getSubFormAuditsApi($array_arg); 

        if(count($subauditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  

        $status = "success";
        $message = "Audit listed.";
        $techfiles = (object) array("audit_list"=>$subauditlist);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>