<?php

use Mpdf\Tag\Em;


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class FormQuestionNewControllerApi extends REST_Controller {
    
    /*
        Created By : Kiran-designx
        Comment : #hidequestionapi
        Date : 05-Jun-2024
        Reason : Creating new api for hide-question and Question list screen (v3)
    */
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
    }
    
    public function hideQuestionApi_get(){
        
        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_field_id = $this->input->get("fvf_main_field_id");
            $fvf_main_field_option_id = $this->input->get("fvf_main_field_option_id");
            $fvf_main_ans_id = $this->input->get("fvf_main_ans_id"); //@kiran@04072024#hideqnauditedit 

            $param_req = ['fvf_main_field_id', 'fvf_main_field_option_id','user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // Query to get question data
            $hideQuestions = $this->getHideQuestions($fvf_main_field_id,$fvf_main_field_option_id);
            if(empty($hideQuestions)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];

            foreach($hideQuestions as $value){
                //@kiran@04072024#hideqnauditedit
                $value->answer_object_hide = (object)array();
                if($fvf_main_ans_id):
                    $arg_clone_option = array("opt_question_id"=>$value->opt_question_id,"fvf_main_ans_id"=>$fvf_main_ans_id);
                    $value->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",$arg_clone_option,"fvf_main_op_quest_answer as answer,is_value,'' as answer_type_image_url,created_at")[0] ?? (object)array();
                    if($value->answer_type == 'Image' && $value->answer_object_hide->answer){
                        $path_hide = $this->ImageUpload->getAnswerImageUrl($value->answer_object_hide->answer,$value->answer_object_hide->created_at);
                        $value->answer_object_hide->answer_type_image_url = $path_hide ? $path_hide : "";
                    }
                endif;
                //End

                $questionOptions = [];
                if(in_array($value->answer_type,["Dropdown","Radio","Checkbox"])):
                    $questionOptions = $this->getHideQuestionOptions(array("answer_type"=>$value->answer_type,"opt_question_id"=>$value->opt_question_id));
                endif;
                if($value->answer_type == 'Material' && $value->question_material):
                    $questionOptions = $this->getHideQuestionOptions(array("answer_type"=>$value->answer_type,"question_material"=>$value->question_material));
                endif;
                $value->option_question_options = $questionOptions;
                $data[] = $value;
            }

            $response = [
                'status' => 'success',
                'message' => 'Hide question listed successfully',
                'Root' => ["records"=>$data]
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
    function getHideQuestions($question_id,$option_id){
        $this->db->select('*,IFNULL(is_value,0) as is_value,IFNULL(is_value_operation,0) as is_value_operation');
        $this->db->where("question_id", $question_id);
        $this->db->where("option_id", $option_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_fields_opt_questions");
        if ($res->num_rows() == 0){
            return false;
        }
        return $res->result();
    }
    function getHideQuestionOptions($arg){
        $options = [];
        if(in_array($arg['answer_type'],["Dropdown","Radio","Checkbox"])):
            $this->db->select("*");
            $this->db->where("opt_question_id", $arg['opt_question_id']);
            $res = $this->db->get("form_via_form_main_fields_opt_question_options");
            if ($res->num_rows() > 0):
                $options = $res->result();
            endif;
        endif;
        if($arg['answer_type'] == 'Material'):
            $this->db->select("material_id as ans_opt_question_id,material_name as ans_opt_question_name,'Material' as answer_type");
            $this->db->where_in("material_id",explode(',', $arg['question_material']));
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("materials_new");
            if ($res->num_rows() > 0):
                $options = $res->result();
            endif;
        endif;
        return $options;
    }

    public function questionListApi_get(){
        try {
            
            $user_id = trim($this->input->get("user_id"));
            $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
            $fvf_section_id = trim($this->input->get("fvf_section_id")); //Section wise Audit Get single Section Ques
            $fvf_qrcode_id = trim($this->input->get("fvf_qrcode_id")); // QR scan on app home screen
            $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id")); //Passed in case of save draft and Clone
            $fvf_areaqrcode_id = trim($this->input->get("fvf_areaqrcode_id")); // Area level QRcode scan
            $is_clone_icon = trim($this->input->get("is_clone_icon")); //While clone screen
            $linked_mainaudit_id =  trim($this->input->get("linked_mainaudit_id")); //@mitesh@30072024 - To identify if secondary form audit exist or not - to show draft popup

            //@kiran@09072024#saveasdraft - kiran-changes
            $is_draft_audit = trim($this->input->get("is_draft_audit"));

            $param_req = ['user_id', 'fvf_main_form_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'get');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            //@kiran@09072024#saveasdraft - kiran-changes New argument passed
            $argsn = (object) array("form_id"=>$fvf_main_form_id,"section_id"=>$fvf_section_id,"is_draft_audit"=>$is_draft_audit,"audit_id"=>$fvf_main_audit_id,'is_clone_icon'=>$is_clone_icon);
            
            // echo "<pre>";
            // print_r($argsn);
            //die;
            
            $sections = $this->getSections($argsn);
            if(empty($sections)):
                $response = [
                    'status' => 'error',
                    'message' => 'Sections not found'
                ];
                $this->response($response, 404);
            endif;

            $formData = $this->getFormData($fvf_main_form_id);
            if(!$formData):
                $response = [
                    'status' => 'error',
                    'message' => 'Form data not found'
                ];
                $this->response($response, 404);
            endif;

            $formQuestions = $this->getQuestions($argsn);
            if(!$formData):
                $response = [
                    'status' => 'error',
                    'message' => 'Questions data not found'
                ];
                $this->response($response, 404);
            endif;

            //Get answers incase of clone of audit
            $answersArray = false;
            $auditData = null;
            if(($is_clone_icon || $is_draft_audit) && $fvf_main_audit_id):
                $answersArray = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",["fvf_main_audit_id"=>$fvf_main_audit_id],"fvf_main_field_id,answer,is_value,answer_remark,task_responsibility_id,nc_remark,task_target_date,answer_image,fvf_main_field_type,is_nc_marked,fvf_main_ans_id,fvf_main_field_option_id,is_improvement,is_rnc,answer_number_value,is_nc_hold,created_at,is_na,workflow_type,workflow_userids,workflow_ncform_id,location_latlong,answer_attachment,section_repeat_id");
            endif;
            if($fvf_main_audit_id):
                $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"site_id,plant_id,area_id,line_id,sku_id,resource_id,resource_question,fvf_main_audit_id,subresource_id,subresource_question,proxy_date,proxydate_question,form_unique_number")[0] ?? null;
                $form_unique_number = $auditData->form_unique_number;//@kiran@11072023 - Section wise audit Watermark pass form-unique-number
            endif;

            $data = [];

            foreach($sections as $key => $section)
            {
                $fvf_section_id = $section->fvf_section_id;
                //Get Questions from formQuestions based on ID

                //@kiran@09072024#saveasdraft - kiran-changes array_values used
                $questions = array_values(array_filter($formQuestions,function ($item) use ($fvf_section_id){
                    return $item->fvf_section_id == $fvf_section_id;
                }));
                $questionArray = [];
                foreach($questions as $keyqn => $question)
                {
                    //Default parameters
                    $question->module_id = $formData->module_id;//@kiran@09072024 - Shift answer type
                    $question->is_sku = '0'; //Used to identify is Sku Question
                    $question->is_option_image = 0;// for appteam showing option image
                    $question->external_api_view_type = '';//ExternalApi
                    $question->is_view_info_button = '';//QrCode
                    $question->fvf_main_field_nc_name = $question->fvf_main_field_nc_name ? $question->fvf_main_field_nc_name : "NC";
                    $question->is_info_icon = 1; // Show Information icon in Question list screen
                    $question->is_answer_remark_required = $question->is_answer_remark == 0 ? 0 : $question->is_answer_remark_required;
                    $question->is_validation = 0; //Validate Form on submit

                    $fvf_main_field_type = $question->fvf_main_field_type;
                    $fvf_main_field_id = $question->fvf_main_field_id;

                    if($question->fvf_main_field_image){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_image/".$question->fvf_main_field_image;
                        $question->fvf_main_field_image = file_exists($image_url) ?  site_url().$image_url : "";
                    }

                    if($question->fvf_main_field_video){
                        $video_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_video/".$question->fvf_main_field_video;
                        $question->fvf_main_field_video = file_exists($video_url) ?  site_url().$video_url : "";
                    }

                    if($question->fvf_main_field_pdf){
                        $pdf_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_pdf/".$question->fvf_main_field_pdf;
                        $question->fvf_main_field_pdf = file_exists($pdf_url) ?  site_url().$pdf_url : "";
                    }

                    //Clone Audit
                    $question->answer_object = (object)array();
                    if(($is_clone_icon || $is_draft_audit) && $fvf_main_audit_id):
                        if(($is_clone_icon || $is_draft_audit)):
                            //@kiran@09072024#saveasdraft - kiran-changes
                            $section_repeat_id = $section->section_repeat_id ? $section->section_repeat_id : 0;
                            $answerData = array_reduce($answersArray, function ($carry, $item) use ($fvf_main_field_id,$section_repeat_id) {
                                if ($item->fvf_main_field_id == $fvf_main_field_id && $item->section_repeat_id == $section_repeat_id) {
                                    return $item;
                                }
                                return $carry;
                            }, null);
                            //End@kiran
                        else:
                            $answerData = array_reduce($answersArray, function ($carry, $item) use ($fvf_main_field_id) {
                                if ($item->fvf_main_field_id == $fvf_main_field_id) {
                                    return $item;
                                }
                                return $carry;
                            }, null);
                        endif;
                        if($answerData):
                            $answerData->fvf_main_field_workflow_targetdate = $question->fvf_main_field_workflow_targetdate;//TargetDate issue workflow
                            $question->answer_object = $this->getAuditCloneData($answerData);
                        endif;
                    endif;
                    //End Clone

                    $field_options = [];
                    $optnAnsType = ['Dropdown','Radio','Checkbox','Resource','Material','sku','User','Shift','Linked'];
                    if(in_array($fvf_main_field_type,$optnAnsType)):
                        $field_options = $this->getQuestionOptions($question);
                    endif;
                    if($fvf_main_field_type == 'Linked'):
                        if($question->is_min_max_sku == 1 && $question->is_min_max_avg):
                            $question->is_sku = '1';
                        endif;
                        if($question->linked_question_id && $question->linked_range_type):
                            $linked_question_id = $question->linked_question_id;
                            $is_linkedQn = $this->Sitefunction->fetchData("form_via_form_main_fields",["fvf_main_field_id"=>$question->linked_question_id,"deleted_at"=>'0000-00-00 00:00:00',"fvf_main_field_type"=>'sku'],"fvf_main_field_id")[0] ?? false;
                            if($is_linkedQn):
                                $question->is_sku = '1';
                            endif;
                            $argLinkQ = array("linked_question_id"=>$question->linked_question_id,"linked_range_type"=>$question->linked_range_type);
                            $field_options = $this->getLinkedAnswerOptions($argLinkQ);
                        endif;
                    endif;
                    if($fvf_main_field_type == "ExternalApi"){
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations',array('question_id' =>$fvf_main_field_id,'configuration_type'=>'api_view_type'))->row_array();
                        $question->external_api_view_type = $external_conf['parameter_value'] ?? '';
                    }
                    if($fvf_main_field_type == "QrCode"){
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations',array('question_id' =>$fvf_main_field_id,'configuration_type'=>'is_view_info_button'))->row_array();
                        $question->is_view_info_button = $external_conf['parameter_value'] ?? '';
                    }
                    if($fvf_main_field_type == 'sku' && $question->is_sku == 1):
                        //#skuType #vipin@27Mar2024
                        $fieldNewData = [];
                        foreach($field_options as $keyop => $fieldop):
                            $fieldop->sku_max_range = $field_options[0]->sku_max_range;
                            $fieldop->sku_min_range = $field_options[0]->sku_min_range;
                            $fieldNewData[] = $fieldop;
                        endforeach;
                        $field_options = $fieldNewData;
                        //End
                    endif;
                    if(in_array($fvf_main_field_type,['Radio','Dropdown'])):
                        $fieldNewData = [];
                        foreach($field_options as $keyop => $fieldop):
                            if($fieldop->fvf_main_field_option_image){
                                $image_url_op = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/option_image/".$fieldop->fvf_main_field_option_image;
                                $fieldop->fvf_main_field_option_image = file_exists($image_url_op) ?  site_url().$image_url_op : "";
                                if($fieldop->fvf_main_field_option_image){
                                    $question->is_option_image = 1;
                                }
                            }
                            if($fvf_main_field_type == 'Dropdown'):
                                //Clone Audit Hide-questions
                                if(($is_clone_icon || $is_draft_audit) && $fvf_main_audit_id && !empty($question->answer_object)):
                                    $hideQuestions = $this->getHideQuestions($fvf_main_field_id,$fieldop->fvf_main_field_option_id);
                                    $optionQuestionsAr = [];
                                    if($hideQuestions && !empty($hideQuestions)):
                                        $fieldop->is_parent_question = 1;
                                        foreach($hideQuestions as $hideOp){
                                            $questionOptions = [];
                                            if(in_array($hideOp->answer_type,["Dropdown","Radio","Checkbox"])):
                                                $questionOptions = $this->getHideQuestionOptions(array("answer_type"=>$hideOp->answer_type,"opt_question_id"=>$hideOp->opt_question_id));
                                            endif;
                                            if($hideOp->answer_type == 'Material' && $hideOp->question_material):
                                                $questionOptions = $this->getHideQuestionOptions(array("answer_type"=>$hideOp->answer_type,"question_material"=>$hideOp->question_material));
                                            endif;
                                            
                                            //CloneData
                                            $arg_clone_option = array("opt_question_id"=>$hideOp->opt_question_id,"fvf_main_ans_id"=>$question->answer_object->fvf_main_ans_id);
                                            $hideOp->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",$arg_clone_option,"fvf_main_op_quest_answer as answer,is_value,'' as answer_type_image_url,created_at")[0] ?? (object)array();
                                            if($hideOp->answer_type == 'Image' && $hideOp->answer_object_hide->answer){
                                                $path_hide = $this->ImageUpload->getAnswerImageUrl($hideOp->answer_object_hide->answer,$hideOp->answer_object_hide->created_at);
                                                $hideOp->answer_object_hide->answer_type_image_url = $path_hide ? $path_hide : "";
                                            }
                                            //End clonedata

                                            $hideOp->option_question_options = $questionOptions;
                                            $optionQuestionsAr[] = $hideOp;
                                        }
                                    endif;
                                else:
                                    //Check Hide Question available query
                                    $this->db->select('opt_question_id');
                                    $this->db->where("question_id", $fvf_main_field_id);
                                    $this->db->where("option_id", $fieldop->fvf_main_field_option_id);
                                    $this->db->where("deleted_at","0000-00-00 00:00:00");
                                    $this->db->limit(1);
                                    $res = $this->db->get("form_via_form_main_fields_opt_questions");
                                    if($res->num_rows() > 0):
                                        $fieldop->is_parent_question = 1;//Hide Question Available Based on this parameter hide question api being called on app end
                                    endif;
                                endif;
                            endif;
                            $fieldop->option_questions = $optionQuestionsAr ?? [];
                            $fieldNewData[] = $fieldop;
                        endforeach;
                        $field_options = $fieldNewData;
                    endif;
                    if($fvf_main_field_type == 'Api' && $question->api_url && $question->api_param_name):
                        $this->load->model('FormViaFormMainModel');
                        $apiArg = array("api_url"=>$question->api_url,"api_param_name"=>$question->api_param_name,"api_parameters"=>$question->api_parameters,"company_id"=>$decodedToken->company_id);
                        $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($apiArg);
                        $field_options = $apitype_data;
                    endif;
                    
                    //Check Form Validation on submit based on defined fields //vipin#21Nov2023
                    if($formData->is_validation_form == 1 && !empty($question->esg_answer_formula) && $question->is_hide_question == 0):
                        $question->is_validation = 1;
                        $esg_answer_formula = $question->esg_answer_formula;
                        $pttn='@([()-/+\*])@';
                        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula ), -1, PREG_SPLIT_DELIM_CAPTURE );
                        foreach($formula_split as $fsplit):
                            if(strpos($fsplit, "}") !=true)continue;
                            $question->validation_fields[$fvf_main_field_id][] = preg_replace("@([{}])@","",$fsplit);
                        endforeach;
                    endif;

                    //@kiran@07062024-Removed logic with confirmation with nishant sir
                    //RNC Hide based on last audit NC //NC label Rename //Plan min , max , value

                    $question->field_options = $field_options;
                    $questionArray[] = $question;
                }
                $section->question_data = $questionArray;
                $section->is_repeat_label = $section->is_repeat_label ?? 'Repeat Questions(s)';
                
                if(($is_clone_icon || $is_draft_audit))
                {
                    $data[] = json_encode($section);//@mitesh@saveasdraft@10072024-To overcome the issue of object that override the value of another object
                }
                else
                {
                    $data[] = $section;//default
                }
            }

            if(($is_clone_icon || $is_draft_audit))
            {
                //@mitesh@saveasdraft@10072024-To overcome the issue of object that override the value of another object
                foreach($data as $dataKey=>$dataVal)
                {
                    $data[$dataKey] = json_decode($dataVal);
                }
            }
            
            if($formData->form_logo):
                $formlogo_path = "uploads/form_via_form/form_logo/".$formData->form_logo;
                $form_logo_url = file_exists($formlogo_path) ? site_url().$formlogo_path : "";
            endif;
            
            //Need confirmation Code
            if($fvf_qrcode_id){
                $this->load->model("FormViaFormQRCodeModel");
                $qrdata = $this->FormViaFormQRCodeModel->getQRCodeResourceMaterialApi($fvf_qrcode_id);
                $form_resource = $qrdata && $qrdata->resource_name ? $qrdata->resource_name : "";
                $form_material = $qrdata && $qrdata->material_name ? $qrdata->material_name : "";
            }
            if($fvf_areaqrcode_id){
                $areaqrdata = $this->Sitefunction->fetchData("form_via_form_areaqrcodes",["fvf_areaqrcode_id"=>$fvf_areaqrcode_id],"qr_type,area_id")[0] ?? false;
                if($areaqrdata->qr_type == "area" && $formData->is_fvf_main_area){
                    $is_areaQR_scanned = 1;
                    $infra_data = $this->qrScannedInfraData($fvf_areaqrcode_id,$formData,$areaqrdata);
                }
                if($areaqrdata->qr_type == "resource" && $formData->is_fvf_main_resource){
                    $exp_resource = explode(',',$areaqrdata->area_id);
                    $this->db->select("location_id as resource_id,location_name as resource_name");
                    $this->db->where_in("location_id",$exp_resource);
                    $this->db->where('location_status', 1);
                    $this->db->where("deleted_at",'0000-00-00 00:00:00');
                    $res = $this->db->get("locations");
                    if($res->num_rows() > 0):
                        $fvf_main_resources = $res->result();
                    endif;
                }
            }
            //End confirmation code

            //@kiran@09072024
            $infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$formData->company_id,"label_type"=>"infra"));

            $other_data = (object) array(
                "fvf_main_form_id"=>$fvf_main_form_id,
                "fvf_main_form_name"=>$formData->fvf_main_form_name,
                "nc_types" => "",
                "form_logo_url"=>$form_logo_url ?? "",
                

                // @maulik@18072024 - show default text based on is_fvf_main_proxydate value
                "fvf_main_proxydate_question" => $formData->fvf_main_proxydate_question ? $formData->fvf_main_proxydate_question : ($formData->is_fvf_main_proxydate == 1 ? 'Select Month' : ($formData->is_fvf_main_proxydate == 2 ? "Select Date" : "")),
                // end@maulik
                
                // old
                // "fvf_main_proxydate_question"=>$formData->fvf_main_proxydate_question ?? "Select Month",
                "fvf_main_subresource_question"=>$formData->fvf_main_subresource_question ?? "",
                "fvf_main_resource_question"=>$formData->fvf_main_resource_question ?? "",
                "fvf_main_sku_question"=>$formData->fvf_main_sku_question ?? "",
                
                "is_fvf_main_site"=>$formData->is_fvf_main_site && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_fvf_main_site : '0',
                "is_fvf_main_plant"=>$formData->is_fvf_main_plant  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_plant : '0',
                "is_fvf_main_area"=>$formData->is_fvf_main_area  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_area : '0',
                "is_fvf_main_line"=>$formData->is_fvf_main_line  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_line : '0',
                "is_fvf_main_resource"=>$formData->is_fvf_main_resource  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_resource : '0',
                "is_fvf_main_subresource"=>$formData->is_fvf_main_subresource  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_subresource : '0',
                "is_fvf_main_sku"=>$formData->is_fvf_main_sku  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_sku : '0',
                "is_fvf_main_proxydate"=>$formData->is_fvf_main_proxydate  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_fvf_main_proxydate : '0',
                "is_min_max_avg"=>$formData->is_min_max_avg  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_min_max_avg : '0',
                "is_min_max_sku"=>$formData->is_min_max_sku  && (!$fvf_main_audit_id || $is_clone_icon)? $formData->is_min_max_sku : '0',
                "min_max_sku_msg"=>'Entered weight is out of SKU defined limit.',
                "is_signature"=>$formData->is_signature && (!$fvf_main_audit_id || $is_clone_icon) ? $formData->is_signature : '0',

                "is_section_wise_audit"=>$formData->is_section_wise_audit ?? '0',"is_hide_submit_btn"=>$formData->is_hide_submit_btn ?? '0',"is_defaultans_accept"=>$formData->is_defaultans_accept ?? '0', 
                "is_hira_checksheet"=>$formData->is_hira_checksheet ?? '0',
                "is_section_shift_audit"=>$formData->is_section_shift_audit ?? '0',
                "is_secondary" => $formData->is_secondary ?? '0',
                "is_watermark"=>$formData->is_watermark ?? '0',"is_validation_form"=>$formData->is_validation_form ?? '0',"is_total_score"=>$formData->is_total_score ?? '0',

                //Need confirmation
                "form_material"=>$form_material ?? "",
                "form_resource"=>$form_resource ?? "",
                "form_unique_number"=>$form_unique_number ?? "",
                "is_areaQR_scanned"=>$is_areaQR_scanned ?? 0,
                "audit_data"=>$auditData,//Clone audit data
                "infra_data"=>$infra_data ?? (object)[],
                "infra_label"=>$infra_label,
                
                "fvf_main_resources"=>$fvf_main_resources ? $fvf_main_resources : [],
                "fvf_main_subresources"=>[],
                'is_draft_alert'=>0,//@mitesh@24072024 - Default value
                'is_draft_message'=>0,//@mitesh@24072024 - Default value
            );

            if(!$is_draft_audit && !$fvf_main_audit_id) //@mitesh@24072024 - Logic for open a draft or fresh question list in case of any draft exist for selected checksheet
            {
                //Check is there any existing draft audit for this user  + form_id // Check in form_via_form_main_audits
                $this->db->select('a.fvf_main_audit_id as total_draft');
                $this->db->from('form_via_form_main_audits a');
                $this->db->where([
                    'a.fvf_main_form_id' => $fvf_main_form_id,
                    'a.user_id' => $user_id,
                    'a.is_draft_save' => 1,
                    'a.deleted_at' => '0000-00-00 00:00:00'
                ]);

                if($linked_mainaudit_id)
                {
                    $this->db->where('a.linked_mainaudit_id',$linked_mainaudit_id);//@mitesh@30072024 - To identify if same secondary form draft exist or not
                }
                //$this->db->group_by('a.fvf_main_form_id');
                $query = $this->db->get();
                $isDraftExist = $query->row();
                
                // Check if the row exists and print the value of total_draft
                if($isDraftExist)
                {
                    // $other_data['draft_count'] = $isDraftExist->total_draft; //Count of total available draft for same form and same user
                    $other_data->is_draft_alert = 1;
                    $other_data->is_draft_message = "Draft exist for the same checksheet, Do you want to continue with fresh audit?";
                }
               
            }

            $data_return = array("other_data"=>$other_data,"section_data"=>$data);

            $response = [
                'status' => 'success',
                'message' => 'Question listed successfully',
                'Root' => $data_return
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
    function getSections($arg){
        //@kiran@09072024#saveasdraft - kiran-changes
        // if($arg->is_draft_audit == 1):
        //     //query#1
        //     //@mitesh@22072024 - When there is no any section details found from audit_answers then in case of section wise audit - there is no section details found .
        //     //so added below query to check if any section details are there in audit answer then and then query#2 will be executed else normal section list will be returned
        //     $this->db->select('a.fvf_main_audit_id');
        //     $this->db->from('form_via_form_main_audit_answers a');
        //     $this->db->where([
        //         'a.fvf_main_audit_id' => $arg->audit_id,
        //         'a.deleted_at' => '0000-00-00 00:00:00',
        //     ]);
        //     if ($arg->section_id) :
        //         $this->db->where("a.fvf_section_id", $arg->section_id);
        //     endif;
        //     $isAuditExist = $this->db->get();
        //     //End-query#1
            
        //     if($isAuditExist->num_rows())
        //     {
        //         //query#2
        //         $this->db->select('fs.*,a.fvf_main_audit_id,a.section_repeat_id');
        //         $this->db->from('form_via_form_main_audit_answers a');
        //         $this->db->join('form_via_form_main_sections fs', 'fs.fvf_section_id = a.fvf_section_id');

        //         $this->db->where([
        //             'a.fvf_main_audit_id' => $arg->audit_id,
        //             'fs.fvf_main_form_id' => $arg->form_id,
        //             // 'a.deleted_at' => '0000-00-00 00:00:00',
        //             'fs.deleted_at' => '0000-00-00 00:00:00',
        //             'fs.is_hide_section' => 0,
        //         ]);

        //         if ($arg->section_id) :
        //             $this->db->where("a.fvf_section_id", $arg->section_id);
        //         endif;
                
        //         $this->db->group_by('fs.fvf_section_id');
        //         $this->db->group_by('a.section_repeat_id');
        //         $this->db->order_by('fs.order_sequence', 'asc');
        //         $res = $this->db->get();

        //         return $res->num_rows() > 0 ? $res->result() : false;
        //     }
        // endif;    

        if($arg->is_draft_audit == 1 || $arg->is_clone_icon == 1):
            $this->db->select('fs.*,a.fvf_main_audit_id,a.section_repeat_id');
            $this->db->from('form_via_form_main_audit_answers a');
            $this->db->join('form_via_form_main_sections fs', 'fs.fvf_section_id = a.fvf_section_id');

            $this->db->where([
                'a.fvf_main_audit_id' => $arg->audit_id,
                'fs.fvf_main_form_id' => $arg->form_id,
                'a.deleted_at' => '0000-00-00 00:00:00',
                'fs.deleted_at' => '0000-00-00 00:00:00',
                'fs.is_hide_section' => 0,
            ]);

            if ($arg->section_id) :
                $this->db->where("a.fvf_section_id", $arg->section_id);
            endif;
            
            $this->db->group_by('fs.fvf_section_id');
            $this->db->group_by('a.section_repeat_id');
            $this->db->order_by('fs.order_sequence', 'asc');
            $res = $this->db->get();
            if($res->num_rows()>0)
            {
                return $res->num_rows() > 0 ? $res->result() : false;
            }
        endif;

        $this->db
            ->select('fvfms.*')
            ->from('form_via_form_main_sections fvfms')
            ->join('form_via_form_main_fields fvfmf', 'fvfms.fvf_section_id = fvfmf.fvf_section_id', 'inner')
            ->where('fvfms.fvf_main_form_id', $arg->form_id)
            ->where('fvfmf.deleted_at', '0000-00-00 00:00:00')
            ->where('(fvfmf.is_hide_question = 0 OR fvfmf.is_hide_question IS NULL)')
            ->where('fvfms.deleted_at', '0000-00-00 00:00:00')
            ->where('fvfms.is_hide_section', 0)
            ->order_by('fvfms.order_sequence', 'asc');
        if($arg->section_id){
            $this->db->where("fvfms.fvf_section_id",$arg->section_id);
        }
        $this->db->group_by('fvfms.fvf_section_id');

        $res = $this->db->get();
        if ($res->num_rows() == 0)return array();
        return $res->result();
    }

    function getFormData($form_id){
        $this->db->select("*");
        $this->db->from('form_via_form_main_forms');
        $this->db->where("fvf_main_form_id",$form_id);
        //$this->db->where("deleted_at","0000-00-00 00:00:00");//@kiran@05072024 - Commented because information form creating issue
        $this->db->limit(1);
        $res = $this->db->get();
        if ($res->num_rows() == 0)return false;
        return $res->row();
    }
    function getQuestions($arg){
        $this->db
            ->select('*,IFNULL(fvf_main_field_image,"") as fvf_main_field_image,IFNULL(fvf_main_field_video,"") as fvf_main_field_video,IFNULL(fvf_main_field_pdf,"") as fvf_main_field_pdf,IFNULL(fvf_main_field_workflow_targetdate,"") as fvf_main_field_workflow_targetdate')
            ->from('form_via_form_main_fields')
            ->where('fvf_main_form_id', $arg->form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(is_hide_question = 0 OR is_hide_question IS NULL)') // use FALSE for exact match
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by('order_sequence', 'asc');
        if($arg->section_id){
            $this->db->where("fvf_section_id",$arg->section_id);
        }
        $res = $this->db->get();
        if ($res->num_rows() == 0)return array();
        return $res->result();
    }
    function getQuestionOptions($questionData){
        $question_id = $questionData->fvf_main_field_id;
        $answer_type = $questionData->fvf_main_field_type;

        $this->db->select('0 as is_parent_question');
        if(in_array($answer_type,['Dropdown','Radio','Checkbox'])){
            $this->db->select("fvf_main_field_option_id,fvf_main_field_type,fvf_main_field_option_name,IFNULL(fvf_main_field_option_value,0) as fvf_main_field_option_value,fvfmain_optionworkflow_users,IFNULL(is_notok_flag,0) as is_notok_flag,IFNULL(fvf_main_field_option_image,'') as fvf_main_field_option_image,is_option_remark_required,enable_color_code_flag,is_color_flag,ifnull(is_process_termination,0) as is_process_termination");
            $this->db->where("fvf_main_field_id",$question_id);
            $res = $this->db->get("form_via_form_main_field_options");
        }
        if($answer_type == 'Material'){
            $this->db->select("materialsubsku_id as fvf_main_field_option_id,material_sub_sku as fvf_main_field_option_name,'Material' as fvf_main_field_type");
            $this->db->where_in("materialsubsku_id",explode(',', $questionData->question_material));
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("material_subSku");
        }
        if($answer_type == 'Resource'){
            $this->db->select("location_id as fvf_main_field_option_id,location_name as fvf_main_field_option_name,'Resource' as fvf_main_field_type");
            $this->db->where_in("location_id",explode(',',$questionData->question_resources));
            $this->db->where('location_status', 1);
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("locations");
        }
        if($answer_type == 'sku'){
            $this->db->select("materialtype_id as fvf_main_field_option_id,material_type as fvf_main_field_option_name,'sku' as fvf_main_field_type,COALESCE(NULLIF(min_weight, ''), 0) as sku_min_range,COALESCE(NULLIF(max_weight, ''), 0) as sku_max_range");
            $this->db->where_in("materialtype_id",explode(',', $questionData->question_sku));
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("material_types");
        }
        if($answer_type == 'User'){
            $this->db->select("user_id as fvf_main_field_option_id,CONCAT(firstname,' ',lastname) as fvf_main_field_option_name,'User' as fvf_main_field_type");
            $this->db->where_in("user_id",explode(',', $questionData->question_user));
            $this->db->where("deleted_at",'0000-00-00 00:00:00');
            $res = $this->db->get("users");
        }
        if($answer_type == 'Shift'){
            $this->db->select("shift_id as fvf_main_field_option_id,shift_name as fvf_main_field_option_name,'Shift' as fvf_main_field_type");
            $this->db->where(array('deleted_at'=>'0000-00-00 00:00:00','module_id'=>$questionData->module_id));
            $res = $this->db->get("tbl_shift");
        }
        if(!$res):
            return [];
        endif;
        if ($res->num_rows() == 0)return array();
        return $res->result();
    }
    function getLinkedAnswerOptions($arg){
        if(!$arg['linked_question_id']){
            return array();
        }
        $filtecheck = "";
        if($arg['linked_range_type'] == "today"){
            $filtecheck = ' AND ( DATE(created_at) = DATE(NOW()) )';
        }
        if($arg['linked_range_type'] == "week"){
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 WEEK)';
        }
        if($arg['linked_range_type'] == "month"){
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 MONTH)';
        }
        // added by Vipin for latest answer #30062023
        if($arg['linked_range_type'] == "latest"){
            $filtelatest = ' ORDER BY fvf_main_ans_id DESC LIMIT 1';
        }
        $query = $this->db->query("SELECT * FROM (SELECT fvf_main_ans_id as fvf_main_field_option_id,fvf_main_field_option_id as option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_main_field_option_name FROM form_via_form_main_audit_answers WHERE (answer !='') ".$filtecheck." AND fvf_main_field_id IN (".$arg['linked_question_id'].") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_main_audit_id ".$filtelatest.") as x GROUP BY fvf_main_field_option_name");
        return $query->result();
    }
    function qrScannedInfraData($fvf_areaqrcode_id,$other_data,$areaqrdata){
        
        $area_list = array();

        if($areaqrdata){
            $areas = $this->db->query("SELECT department_id,department_name,plant_id FROM departments WHERE department_id = '".$areaqrdata->area_id."'");
            $area_list = $areas->num_rows() > 0 ? $areas->result() : array();
        }
        
        $plant_list = array();
        if($other_data->is_fvf_main_plant && $area_list){
            $plants = $this->db->query("SELECT plant_id,plant_name,site_id FROM plants WHERE plant_id = '".$area_list[0]->plant_id."'");
            $plant_list = $plants->num_rows() > 0 ? $plants->result() : array();
        }

        $site_list = array();
        if($other_data->is_fvf_main_site && $plant_list){
            $sites = $this->db->query("SELECT site_id,site_name FROM sites WHERE site_id = '".$plant_list[0]->site_id."'");
            $site_list = $sites->num_rows() > 0 ? $sites->result() : array();
        }

        return array("site_list"=>$site_list,"plant_list"=>$plant_list,"area_list"=>$area_list);
    }
    function getAuditCloneData($answerData){
        $answerData->is_na = $answerData->is_na ? "1" : "0";
        $answerData->answer_attachment_url = "";
        if($answerData->fvf_main_field_type == "Attachment"){
            $answerData->answer_attachment_url = $answerData->answer ?  site_url().MAIN_UPLOAD_PATH."uploads/form_via_form/answertype_attachment/".$answerData->answer : "";
        }

        $answerData->answer_attachment_fileurl = "";
        if ($answerData->answer_attachment) :
            $answerData->answer_attachment_fileurl = $this->ImageUpload->getAnswerImageUrl($answerData->answer_attachment, $answerData->created_at);
        endif;

        $answerData->answer_multiple_image_url = "";
        if($answerData->fvf_main_field_type == "MultipleImage" && $answerData->answer){
            $answer_ex = explode(',',$answerData->answer);
            $answer_multi = array();
            foreach($answer_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$answerData->created_at);
                if($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answerData->answer_multiple_image_url = implode(',',$answer_multi);
        }
        $answerData->answer_image_url = "";
        if($answerData->answer_image):
            $answer_image_ex = explode(',',$answerData->answer_image);
            $answer_multi = array();
            foreach($answer_image_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$answerData->created_at);
                if($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answerData->answer_image_url = implode(',',$answer_multi);
        endif;

        //@kiran@22-08-2023 New action-node workflow
        $workflow_data = null;
        if($answerData->workflow_type):
            $workflow_data = (object)array(
                "workflow_type"=>(int)$answerData->workflow_type,
                "workflow_ncform_id"=>$answerData->workflow_ncform_id,
                "workflow_userids"=>$answerData->workflow_userids,
                "workflow_target_date"=>"",//TargetDate issue workflow
                "workflow_user_names"=>"",
                "is_user_dropdown"=>0,
                "workflow_user_array"=>[]
            );
            if($workflow_data->workflow_type == 3):
                $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                $workflow_data->is_user_dropdown = 1;
            elseif($workflow_data->workflow_type == 2 &&  $answerData->fvf_main_field_workflow_targetdate !==''):
                $workflow_data->workflow_target_date = date('Y-m-d',strtotime('+ '.$answerData->fvf_main_field_workflow_targetdate." days"));//TargetDate issue workflow
            elseif($workflow_data->workflow_type == 5 && $workflow_data->workflow_userids):
                $answerflowData = $this->Sitefunction->fetchData("form_via_form_action_node_conditions",array("question_id"=>$answerData->fvf_main_field_id,"answer_value"=>$answerData->answer),"id,user_ids,target_date_days,is_user_dropdown,nc_form_id")[0] ?? false;
                if($answerflowData->target_date_days !=='' && $answerflowData->target_date_days !==null):
                    $workflow_data->workflow_target_date = date('Y-m-d',strtotime('+ '.$answerflowData->target_date_days." days"));//TargetDate issue workflow
                endif;
                if($answerflowData->is_user_dropdown==1):
                    $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                    $workflow_data->is_user_dropdown = 1;
                else:
                    $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answerData->workflow_userids);
                endif;
            else:
                $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answerData->workflow_userids);
            endif;
        endif;
        $answerData->workflow_data = $workflow_data;

        return $answerData;
    }
}

?>