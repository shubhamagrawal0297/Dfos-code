<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormMainSectionWiseControllerApiV3 extends REST_Controller {

    public function __construct(){  
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('ImageUpload');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('FormViaFormWorkFlowModel');
        $this->load->model('MaterialModel');
        $techfiles = array(); 
    }

    function is_json($string,$return_data = false) {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }
    
    public function mainFormSectionList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id")); //Optional

        if(!$user_id || !$fvf_main_form_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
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
        
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id);
        $sectionlist_data = $this->FormViaFormMainModel->getMainFormSectionListApi($array_arg);
        if(count($sectionlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $data = array();

        foreach ($sectionlist_data as $key => $value) {
            
            //@kiran repeat section dynamic label
            $value_section->is_repeat_label = $value_section->is_repeat_label ?? 'Repeat Questions(s)';

            /* 
            @kiran@2-5-23 New parameter for section status
            section_audit_status_new : 1 (Pending) , 2 (Completed) , 3 (Disabled)
            */
            $value->section_audit_status_new = 1;
            $fvf_section_users_ex = $value->fvf_section_users ? explode(',',$value->fvf_section_users) : array();
            if($fvf_section_users_ex && !in_array($user_id,$fvf_section_users_ex)){
                $value->section_audit_status_new = 3;
            }
            
            $value->section_audit_status = "Pending";
            $value->fvf_main_audit_id = "";
            if($fvf_main_audit_id){
                $status_data = $this->FormViaFormMainModel->checkFvfSectionAudited($value->fvf_section_id,$fvf_main_audit_id);
                $value->section_audit_status = $status_data ? "Completed" : "Pending";

                // @mitesh-saveasdraft
                if($value->section_audit_status == 'Completed')
                {
                    $is_draft_answer = $this->FormViaFormMainModel->checkFvfSectionAuditedAllQuestion($value->fvf_section_id,$fvf_main_audit_id);
                    $value->section_audit_status = $is_draft_answer ? "Pending" : "Completed";//@mitesh-saveasdraft
                }
                //@mitesh-saveasdraft
            
                //check if is there any is_draft_answer in fvf_main_audit_answers table
                $array_arg_audit = array(
                    "fvf_main_audit_id"=>$fvf_main_audit_id,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_section_id"=>$value->fvf_section_id
                );

                $checkIfAuditHasAnyDraftAnswer = $this->FormViaFormMainModel->checkIfAuditHasAnyDraftAnswer($array_arg_audit);
                //@mitesh@31072024 = Section status = 4(Draft) only when it founds from draft and its current status is not disabled (i.e != 3)
                $value->section_audit_status_new = ($checkIfAuditHasAnyDraftAnswer && $value->section_audit_status_new!=3) ? 4 : ($status_data ? 2 : $value->section_audit_status_new);

                $value->fvf_main_audit_id = $fvf_main_audit_id;
            }
            $data[] = $value;
        }

        $data_return = array("section_list"=>$data);

        $status = "success";
        $message = "Record listed";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);

    }

    public function mainFormQuestionsListSectionV3_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
        $fvf_section_id = trim($this->input->get("fvf_section_id"));
        $fvf_qrcode_id = trim($this->input->get("fvf_qrcode_id"));//QR Scan
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));
        $fvf_areaqrcode_id = trim($this->input->get("fvf_areaqrcode_id"));
        $is_clone_icon = trim($this->input->get("is_clone_icon"));
        
        if(!$user_id || !$fvf_main_form_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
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

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_id"=>$fvf_section_id);
        $sectionlist_data = $this->FormViaFormMainModel->getMainFormSectionListApi($array_arg);
        
        if(count($sectionlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
        
        $data = array();

        $nc_count = 0;

        foreach ($sectionlist_data as $keyS => $value_section) {

            //@kiran repeat section dynamic label
            $value_section->is_repeat_label = $value_section->is_repeat_label ?? 'Repeat Questions(s)';
            
            $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_id"=>$value_section->fvf_section_id);
            $fielslist_data = $this->FormViaFormMainModel->getMainFormFieldsListSectionWiseApi($array_arg); 
            $fieldslist_ar = array();

            if($fielslist_data){

                foreach ($fielslist_data as $key => $value) {
                    //#skuType #vipin@27Mar2024
                    $value->is_sku = '0';
                    if($value->fvf_main_field_type == "sku" && $formdata->is_min_max_sku == '1' && $formdata->is_min_max_avg == '1'){
                        $value->is_sku = '1';
                    }
                    //end
                    $field_options = $this->FormViaFormMainModel->getMainFieldOptionsApi($value->fvf_main_field_id);
                    
                    if($value->fvf_main_field_type == "Resource" && $value->question_resources){
                        $array_arg = array("question_resources"=>$value->question_resources);
                        $resouces_data = $this->FormViaFormMainModel->getQuestionResourceList($array_arg);
                        $field_options = $resouces_data;
                    }
                    if($value->fvf_main_field_type == "Material" && $value->question_material){
                        $array_arg = array("question_material"=>$value->question_material);
                        $material_data = $this->FormViaFormMainModel->getQuestionMaterialList($array_arg);
                        $field_options = $material_data;
                    }

                    //#skuType #vipin@27Mar2024
                    if($value->fvf_main_field_type == "sku" && $value->question_sku){
                        $array_arg = array("question_sku"=>$value->question_sku);
                        $sku_data = $this->FormViaFormMainModel->getQuestionSKUList($array_arg);
                        $field_options = $sku_data;
                    }
                    //end

                    if($value->fvf_main_field_type == "User" && $value->question_user){
                        $array_arg = array("question_user"=>$value->question_user);
                        $user_data = $this->FormViaFormMainModel->getQuestionUserList($array_arg);
                        $field_options = $user_data;
                    }
                    if($value->fvf_main_field_type == "Api" && $value->api_url && $value->api_param_name){
                        $array_arg = array("api_url"=>$value->api_url,"api_param_name"=>$value->api_param_name,"api_parameters"=>$value->api_parameters,"company_id"=>$decodedToken->company_id);
                        $apitype_data = $this->FormViaFormMainModel->getAnswerApiTypeQuestionDataApi($array_arg);
                        $field_options = $apitype_data;
                    }
                    // for shift type question #vipin@16Jan2024
                    if($value->fvf_main_field_type == "Shift"){
                        $array_arg = array("module_id"=>$formdata->module_id);
                        $shift_data = $this->FormViaFormMainModel->getQuestionShiftList($array_arg);
                        $field_options = $shift_data;
                    }

                    //vipin@09Jan2024
                    $value->external_api_view_type = '';
                    if($value->fvf_main_field_type == "ExternalApi"){
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations',array('question_id' =>$value->fvf_main_field_id,'configuration_type'=>'api_view_type'))->row_array();
                        $value->external_api_view_type = $external_conf['parameter_value'] ?? '';
                    }


                    //vipin@09Jan2024
                    $value->is_view_info_button = '';
                    if($value->fvf_main_field_type == "QrCode"){
                        $external_conf = $this->db->get_where('form_via_form_main_field_configurations',array('question_id' =>$value->fvf_main_field_id,'configuration_type'=>'is_view_info_button'))->row_array();
                        $value->is_view_info_button = $external_conf['parameter_value'] ?? '';
                    }

                    if($value->fvf_main_field_type == "Linked" && $value->linked_question_id && $value->linked_range_type){
                        $is_sku_linked_question = $this->db->get_where('form_via_form_main_fields',array('fvf_main_field_id' => $value->linked_question_id, 'deleted_at' => '0000-00-00 00:00:00', 'fvf_main_field_type' => 'sku'))->row_array();
                        if(!empty($is_sku_linked_question)){
                            $value->is_sku = '1';
                        }
                        $array_arg = array("linked_question_id"=>$value->linked_question_id,"linked_range_type"=>$value->linked_range_type);
                        $linked_answers = $this->FormViaFormMainModel->getLinkedQuestionAnswers($array_arg);
                        $field_options = $linked_answers;
                    }

                    if($value->fvf_main_field_image){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_image/".$value->fvf_main_field_image;
                        $value->fvf_main_field_image = file_exists($image_url) ?  site_url().$image_url : "";
                    }
                    // add video option in field #vipin@20may2023
                    if($value->fvf_main_field_video){
                        $video_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_video/".$value->fvf_main_field_video;
                        $value->fvf_main_field_video = file_exists($video_url) ?  site_url().$video_url : "";
                    }

                    // add pdf option in field #vipin@22june2023
                    if($value->fvf_main_field_pdf){
                        $pdf_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_pdf/".$value->fvf_main_field_pdf;
                        $value->fvf_main_field_pdf = file_exists($pdf_url) ?  site_url().$pdf_url : "";
                    }

                    /* Clone audit */
                    $value->answer_object = (object)array();
                    if($is_clone_icon && $fvf_main_audit_id){
                        $arg_clone = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_field_id"=>$value->fvf_main_field_id);
                        $value->answer_object = $this->FormViaFormMainModel->cloneAnswerData($arg_clone);
                    }
                    /* end */

                    //Randomise options everytime
                    if($value->is_option_shuffle):
                        shuffle($field_options);
                    endif;

                    $value->is_option_image = 0;
                    $field_options_ar = array();
                    foreach ($field_options as $keyop => $value_aop) {
                        $op_questions_ar = array();
                        $value_aop->task_responsibility_name_workflow = "";
                        $value_aop->workflow_userids = "";
                        if($value_aop->fvfmain_optionworkflow_users){
                            $is_option_workflow = 1;
                            $wk_users = $this->User->getUsernamesFromIds($value_aop->fvfmain_optionworkflow_users);
                            $value_aop->workflow_userids = $value_aop->fvfmain_optionworkflow_users;
                            $value_aop->task_responsibility_name_workflow = $wk_users;
                        }
                        if($value_aop->fvf_main_field_type == "Dropdown"){
                            $op_questions = $this->FormViaFormMainModel->getFvFOptionQuestionsApi($value->fvf_main_field_id,$value_aop->fvf_main_field_option_id);
                            foreach ($op_questions as $keyoqo => $value_oqo) {
                                $option_question_options = $this->FormViaFormMainModel->getFvfOptionQuestionOptionsApi($value_oqo->opt_question_id);
                                //Option question material
                                if($value_oqo->answer_type == "Material" && $value_oqo->question_material){
                                    $array_mt = array("question_material"=>$value_oqo->question_material);
                                    $opt_material_data = $this->FormViaFormMainModel->getOptionQuestionMaterialList($array_mt);
                                    $option_question_options = $opt_material_data;
                                }
                                $value_oqo->option_question_options = $option_question_options;

                                /* Clone audit */
                                $value_oqo->answer_object_hide = (object)array();
                                if($is_clone_icon && $value->answer_object){
                                    $arg_clone_option = array("opt_question_id"=>$value_oqo->opt_question_id,"fvf_main_ans_id"=>$value->answer_object->fvf_main_ans_id);
                                    $value_oqo->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",$arg_clone_option,"fvf_main_op_quest_answer as answer,is_value,'' as answer_type_image_url,created_at")[0] ?? (object)array();
                                    if($value_oqo->answer_type == 'Image' && $value_oqo->answer_object_hide->answer){
                                        $path_hide = $this->ImageUpload->getAnswerImageUrl($value_oqo->answer_object_hide->answer,$value_oqo->answer_object_hide->created_at);
                                        $value_oqo->answer_object_hide->answer_type_image_url = $path_hide ? $path_hide : "";
                                    }
                                }
                                /* end */

                                $op_questions_ar[] = $value_oqo;
                            }
                        }

                        $value_aop->fvf_main_field_option_image = $value_aop->fvf_main_field_option_image ?? '';
                        if($value_aop->fvf_main_field_option_image){
                            $image_url_op = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/option_image/".$value_aop->fvf_main_field_option_image;
                            $value_aop->fvf_main_field_option_image = file_exists($image_url_op) ?  site_url().$image_url_op : "";
                            if($value_aop->fvf_main_field_option_image){
                                $value->is_option_image = 1;
                            }
                        }
                        $value_aop->sku_min_range = $value_aop->min ?? '0';
                        $value_aop->sku_max_range = $value_aop->max ?? '0';
                        //#skuType #vipin@27Mar2024
                        if($value->is_sku == 1 && $value->fvf_main_field_type == 'Linked'){
                            $array_arg = array("question_sku"=>$value_aop->option_id);
                            $linked_sku_data = $this->FormViaFormMainModel->getQuestionSKUList($array_arg);
                            if($linked_sku_data){
                                $value_aop->sku_max_range = $linked_sku_data[0]->max;
                                $value_aop->sku_min_range = $linked_sku_data[0]->min;
                            }    
                        }
                        unset($value_aop->option_id);
                        //end

                        $value_aop->option_questions = $op_questions_ar;
                        $field_options_ar[] = $value_aop;
                    }

                    /* Workflow code */
                    $value->workflow_type = "0";
                    $value->workflow_userids = "";
                    $value->task_responsibility_name_workflow = "";
                    $value->task_target_date_workflow = "";
                    $value->workflow_users = array();

                    /*if($formdata && $formdata->is_fvfmain_workflow ==1 && $formdata->fvfmain_workflow_users){
                        $value->workflow_type = "1";
                        $wk_users = $this->User->getUsernamesFromIds($formdata->fvfmain_workflow_users);
                        $value->task_responsibility_name_workflow = $wk_users;
                        $value->workflow_userids = $formdata->fvfmain_workflow_users;
                    }else if($value->fvf_main_field_workflow_users){
                        $date = date("Y-m-d");
                        $value->fvf_main_field_workflow_targetdate = date("Y-m-d", strtotime("+".$value->fvf_main_field_workflow_targetdate." days", strtotime($date)));
                        if($value->fvf_main_field_workflow_is_volunteer == 1){
                            $value->workflow_type = "3";//question_volunteer_workflow dropdown of user
                            $value->workflow_users = $this->User->getUserdataFromIds($value->fvf_main_field_workflow_users);
                            $value->task_target_date_workflow = $value->fvf_main_field_workflow_targetdate;
                        }else{
                            $value->workflow_type = "2";//question_workflow
                            $wk_users = $this->User->getUsernamesFromIds($value->fvf_main_field_workflow_users);
                            $value->task_target_date_workflow = $value->fvf_main_field_workflow_targetdate;
                            $value->task_responsibility_name_workflow = $wk_users;
                            $value->workflow_userids = $value->fvf_main_field_workflow_users;
                        }
                    }else if($is_option_workflow){
                        $value->workflow_type = "4";
                    }*/
                    /* end */
                    
                    $value->field_options = $field_options_ar ? $field_options_ar : array();
                    
                    $value->fvf_main_field_nc_name = $value->fvf_main_field_nc_name ? $value->fvf_main_field_nc_name : "NC";

                    $nc_count = $value->is_nc_flag ? $nc_count + 1 : $nc_count;

                    /* RNC-Check Last NC Closed*/
                    //@kiran@07062024 - Removed confirmtion with nishant sir
                    // if($value->is_rnc){
                    //     $lastncdata = $this->FormViaFormMainModel->checkLastNCclosed($value->fvf_main_field_id);
                    //     if($lastncdata && $lastncdata->task_status == 1){
                    //         $value->is_rnc = 0;
                    //     }
                    // }
                    /* end */

                    $value->is_info_icon = $value->fvf_main_field_info ? 1 : 1;

                    /* Planned Value*/
                    $value->planned_value = $this->FormViaFormMainModel->getQuestionPlannedValueApi($value->fvf_main_field_id);
                    /* end*/



                    /* Plan minimim*/
                    $value->plan_minimim = $this->FormViaFormMainModel->getQuestionPlanNumberMinimumRange($value->fvf_main_field_id,$value->planned_value );
                    /* end*/

                    /* Plan minimim*/
                    $value->plan_maximum = $this->FormViaFormMainModel->getQuestionPlanNumberMaximumRange($value->fvf_main_field_id,$value->planned_value );
                    /* end*/
                    
                    $value->is_nc_label_name_type1 = "";
                    if($value->is_nc_label_first == 1){
                         $is_nc_label_name_type1 = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id" => $fvf_main_form_id));
                         $value->is_nc_label_name_type1 = $is_nc_label_name_type1->fvf_main_nc_label_first;
                    }
                    
                    $value->is_nc_label_name_type2 = "";
                    if($value->is_nc_label_second == 1){
                        $is_nc_label_name_type2 = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id" => $fvf_main_form_id));
                        $value->is_nc_label_name_type2 = $is_nc_label_name_type2->fvf_main_nc_label_second;
                    }
                    
                    $value->is_nc_label_name_type3 = "";
                    if($value->is_nc_label_third == 1){
                         $is_nc_label_name_type3 = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id" => $fvf_main_form_id));
                         $value->is_nc_label_name_type3 = $is_nc_label_name_type3->fvf_main_nc_label_third;
                    }
                    
                    $value->is_nc_label_name_type4 = "";
                    if($value->is_nc_label_fourth == 1){
                         $is_nc_label_name_type4 = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id" => $fvf_main_form_id));
                         $value->is_nc_label_name_type4 = $is_nc_label_name_type4->fvf_main_nc_label_fourth;
                    }

                    //@kiran@21-6-2023 remark required bug
                    $value->is_answer_remark_required = $value->is_answer_remark == 0 ? 0 : $value->is_answer_remark_required;

                    //vipin#21Nov2023
                    if($formdata->is_validation_form == '1' && !empty($value->esg_answer_formula) && $value->is_hide_question == 0){
                        $value->is_validation = 1;
                        $esg_answer_formula = $value->esg_answer_formula;

                        $pttn='@([()-/+\*])@';
                        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula ), -1, PREG_SPLIT_DELIM_CAPTURE );

                        foreach($formula_split as $fsplit)  
                        {
                            if(strpos($fsplit, "}") !=true){
                                continue;
                            }
                            $value->validation_fields[$value->fvf_main_field_id][] = preg_replace("@([{}])@","",$fsplit);
                            

                        }
                    }
                    else
                    {
                        $value->is_validation = 0;
                    }

                    $fieldslist_ar[] = $value;
                }
                
                $value_section->question_data = $fieldslist_ar;
                
                $data[] = $value_section;
            }
        }
        
        $fetchNcTypes = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id"=>$fvf_main_form_id));
        //add is_secondary #vipin@06May2023
        // add is_total_score,is_min_max_avg #vipin@30Jan2024
        // add is_min_max_sku #vipin@31Jan2024
        $other_data = (object) array("fvf_main_form_id"=>$fvf_main_form_id,"is_signature"=>$formdata->is_signature,"fvf_main_form_name"=>$formdata->fvf_main_form_name,"is_section_wise_audit"=>$formdata->is_section_wise_audit,"is_hide_submit_btn"=>$formdata->is_hide_submit_btn,"is_defaultans_accept"=>$formdata->is_defaultans_accept, "nc_types" => $fetchNcTypes,"is_section_shift_audit"=>$formdata->is_section_shift_audit,"is_secondary" => $formdata->is_secondary,"is_watermark"=>$formdata->is_watermark,"is_validation_form"=>$formdata->is_validation_form,"is_total_score"=>$formdata->is_total_score,"is_min_max_avg"=>$formdata->is_min_max_avg,"is_min_max_sku"=>$formdata->is_min_max_sku,"min_max_sku_msg"=>'Entered weight is out of SKU defined limit.');

        //@kiran@07062024 - Remove signature add option for second section
        if($fvf_main_audit_id && !$is_clone_icon):
            $other_data->is_signature = '0';
        endif;

        /* If QR code scanned*/
        $other_data->form_resource = "";
        $other_data->form_material = "";
        if($fvf_qrcode_id){
            $this->load->model("FormViaFormQRCodeModel");
            $qrdata = $this->FormViaFormQRCodeModel->getQRCodeResourceMaterialApi($fvf_qrcode_id);
            $other_data->form_resource = $qrdata && $qrdata->resource_name ? $qrdata->resource_name : "";
            $other_data->form_material = $qrdata && $qrdata->material_name ? $qrdata->material_name : "";
        }
        /* end */

        // add is_fvf_main_sku #vipin@27june2023
        $other_data->is_fvf_main_sku = "0";
        // add is_fvf_main_line #vipin@07Aug2023
        $other_data->is_fvf_main_line = "0";
        $other_data->is_fvf_main_plant = "0";
        $other_data->is_fvf_main_area = "0";
        $other_data->is_fvf_main_resource = "0";
        $other_data->is_fvf_main_subresource = "0";
        $other_data->is_fvf_main_proxydate = "0";
        $other_data->is_fvf_main_site = "0";
        if(!$fvf_main_audit_id || $is_clone_icon){
            $other_data->is_fvf_main_sku = $formdata->is_fvf_main_sku;
            $other_data->is_fvf_main_plant = $formdata->is_fvf_main_plant;
            $other_data->is_fvf_main_area = $formdata->is_fvf_main_area;
            $other_data->is_fvf_main_line = $formdata->is_fvf_main_line;
            $other_data->is_fvf_main_resource = $formdata->is_fvf_main_resource;
            $other_data->is_fvf_main_subresource = $formdata->is_fvf_main_subresource;
            $other_data->is_fvf_main_proxydate = $formdata->is_fvf_main_proxydate;
            $other_data->is_fvf_main_site = $formdata->is_fvf_main_site;
        }

        //add sku question #vipin@21Aug2023
        $other_data->fvf_main_sku_question = $formdata->fvf_main_sku_question ? $formdata->fvf_main_sku_question : ""; 
        //end
        
        /* Form Resource question */
        $other_data->fvf_main_resources = array();
        $other_data->fvf_main_resource_question = $formdata->fvf_main_resource_question ? $formdata->fvf_main_resource_question : "";
        if($formdata->is_fvf_main_resource && $formdata->fvf_main_resources){
            $exp_resource = explode(',',$formdata->fvf_main_resources);
            $resouces_data = $this->FormViaFormMainModel->getFormResourceListApi($exp_resource);
            $other_data->fvf_main_resources = $resouces_data;
        }
        /* End */

        
        /* Form SubResource question */
        $other_data->fvf_main_proxydate_question = $formdata->fvf_main_proxydate_question ? $formdata->fvf_main_proxydate_question : "Select Month"; // @Maulik@25062024 - add default text if no date label is present
        $other_data->fvf_main_subresources = array();
        $other_data->fvf_main_subresource_question = $formdata->fvf_main_subresource_question ? $formdata->fvf_main_subresource_question : "";
        if($formdata->is_fvf_main_subresource && $formdata->fvf_main_subresources && !$formdata->is_fvf_main_resource){
            $exp_subresource = explode(',',$formdata->fvf_main_subresources);
            $subresouces_data = $this->FormViaFormMainModel->getFormSubResourceListApi($exp_subresource);
            $other_data->fvf_main_subresources = $subresouces_data;
        }
        /* End */

        /*$other_data->is_single_nc = $nc_count == 1 && !$formdata->is_section_wise_audit ? 1 : 0; // Alert msg display while api submit in app for remainder to mark nc*/
        $other_data->is_single_nc = 0;//@kiran@05012024-Feature disabled confirmed with srijan

        /* Form area Qr scanned*/
        $other_data->is_areaQR_scanned = 0;
        $other_data->infra_data = (object) array();
        if($fvf_areaqrcode_id){
            $areaqrdata = $this->Sitefunction->getIdWiseData("form_via_form_areaqrcodes","fvf_areaqrcode_id",$fvf_areaqrcode_id);
            if($areaqrdata->qr_type == "area" && $other_data->is_fvf_main_area){
                $other_data->is_areaQR_scanned = 1;
                $other_data->infra_data = $this->qrScannedInfraData($fvf_areaqrcode_id,$other_data,$areaqrdata);
            }
            if($areaqrdata->qr_type == "resource" && $other_data->is_fvf_main_resource){
                $exp_resource = explode(',',$areaqrdata->area_id);
                $resouces_data = $this->FormViaFormMainModel->getFormResourceListApi($exp_resource);
                $other_data->fvf_main_resources = $resouces_data;
            }
        }
        /* end*/

        $other_data->is_hira_checksheet = $formdata->is_hira_checksheet;

        //dynamic infra labels
        $other_data->infra_label = $this->Sitefunction->infraLabels(array("company_id"=>$formdata->company_id,"label_type"=>"infra"));
        //end

        //@kiran@11072023 - Section wise audit Watermark pass form-unique-number
        $other_data->form_unique_number = "";
        if($fvf_main_audit_id):
            $auditData = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"site_id,plant_id,area_id,line_id,sku_id,resource_id,resource_question,fvf_main_audit_id,subresource_id,subresource_question,proxy_date,proxydate_question,form_unique_number")[0] ?? (object)array();
            $other_data->form_unique_number = $auditData->form_unique_number;
            /* Clone Audit */
            if($is_clone_icon){
                $other_data->audit_data = $auditData;
            }
            /* end */
        endif;
        
        /* Total audited sections count*/
        $count_questions = $this->FormViaFormMainModel->totalAuditedQuestions(array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id));
        $other_data->count_questions_total = $count_questions->count_questions_total ?? "0";
        $other_data->count_questions_audited = $count_questions->count_questions_audited ?? "0";
        /* End*/

        //@kiran@31012024 Pass form-logo
        $other_data->form_logo_url = "";
        if($formdata->form_logo):
            $formlogo_path = "uploads/form_via_form/form_logo/".$formdata->form_logo;
            $other_data->form_logo_url = file_exists($formlogo_path) ? site_url().$formlogo_path : "";
        endif;

        $data_return = array("other_data"=>$other_data,"section_data"=>$data);

        $status = "success";
        $message = "Record listed";
        $techfiles = $data_return;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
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
    
    public function mainformInsertRepeatSection_post(){

        //log_message('info',"AuditSubmissionPayload = ".json_encode($_POST));

        try 
        {
            $isDraft = trim($this->input->post("is_draft"));//@mitesh-saveasdraft
            $user_id = trim($this->input->post("user_id"));
            $module_id = trim($this->input->post("module_id"));
            $fvf_main_form_id = trim($this->input->post("fvf_main_form_id"));
            $form_answer_json = trim($this->input->post("form_answer_json"));
            //add sku_id #vipin@27june2023
            $sku_id = trim($this->input->post("sku_id"));
            $site_id = trim($this->input->post("site_id"));
            $plant_id = trim($this->input->post("plant_id"));
            $area_id = trim($this->input->post("area_id"));
            //add sku_id #vipin@27june2023
            $line_id = trim($this->input->post("line_id"));
            $resource_id = trim($this->input->post("resource_id"));
            $resource_question = trim($this->input->post("resource_question"));

            $fvf_schedule_id = trim($this->input->post("fvf_schedule_id"));

            $fvf_section_id = trim($this->input->post("fvf_section_id"));//Section wise audit
            $fvf_main_audit_id = trim($this->input->post("fvf_main_audit_id"));

            $form_resource = trim($this->input->post("form_resource"));
            $form_material = trim($this->input->post("form_material"));
            $fvf_qrcode_id = trim($this->input->post("fvf_qrcode_id"));

            // Alarm Closure
            $alarm_notification_id = trim($this->input->post("alarm_notification_id"));
            $alarm_type = trim($this->input->post("alarm_type"));

            //subresource and proxy
            $subresource_id = trim($this->input->post("subresource_id"));
            $subresource_question = trim($this->input->post("subresource_question"));
            $proxydate_question = trim($this->input->post("proxydate_question"));
            $sku_question = trim($this->input->post("sku_question"));
            $proxy_date = trim($this->input->post("proxy_date"));
            $is_process_termination = trim($this->input->post("is_process_termination"));

            $audit_duration = trim($this->input->post("audit_duration"));

            $form_unique_number = trim($this->input->post("form_unique_number"));
            //for secondary form, it need to link with main audit id #vipin@06May2023
            $linked_mainaudit_id = trim($this->input->post("linked_mainaudit_id"));
            // checks its secondary form or main form #vipin@06May2023
            $is_secondary_audit = trim($this->input->post("is_secondary_audit"));

            $nc_id = trim($this->input->post('nc_id'));
            //Vipin@01Nov2023
            $is_open_url = trim($this->input->post('is_open_url'));

            //@kiran@17102024#answerreferenceaudit - Feature - Hero Answer Audit Refrence for drill down answer type - API
            $reference_answer_id = trim($this->input->post('reference_answer_id'));
            $isFreshAudit = $fvf_main_audit_id ? 0 : 1;
            //End

            //@mitesh@22072024 - saveasdraft
            $isDraftSave = $fvf_section_id ? ($isDraft?1:0) : 0;

            //@kiran@01012025#auditimageclone - Improvement - Copy Answers images & Documents in Clonning of Audit
            $clone_reference_audit_id = $this->input->post('clone_reference_audit_id');
            $isCloneAudit = $clone_reference_audit_id ? 1 : 0;

            //@kiran@27022025 - Improvement: Modify the local draft API to clear local data upon audit completion using the Audit ID or Linked Audit ID.
            $is_local_sync = $this->input->post('is_local_sync');

            //@kiran@06052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API //Improvement - Repeat section option to delete
            $deleted_answer_ids = $this->input->post('deleted_answer_ids');//Expecting array of fvf_main_ans_id
            $isAuditEditMode = $this->input->post('isAuditEditMode');//@kiran@23052025 - Audit submitted as Edit mode from activity screen
            //end

            //@kiran@26052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API
            $last_section_repeat_id = $this->input->post('last_section_repeat_id');

            //@kiran@06062025#allowauditresubmit - 386658 - Re-submit this audit
            $is_resubmit_icon = $this->input->post('is_resubmit_icon');

            //@kiran@03092025#reschedulebutton - 394460
            $botref_schedule_id = trim($this->input->post("botref_schedule_id"));

            //@kiran@16092025#isrepeatquestion- Repeat Question Button - Store repeat section index in case of section repeated from audit detail screen
            $section_repeat_id_repeatqn = trim($this->input->post("section_repeat_id"));
            //end@kiran

            $fvf_schedule_interval_id = trim($this->input->post("fvf_schedule_interval_id")); //@kiran@22092026 - This is the interval ID for the schedule. This will be used to identify the interval for the schedule. pass same parameter in submit api
            
            if(!$user_id || !$fvf_main_form_id || !$form_answer_json || !$module_id)
            {
                $status = 'incomplete';
                $message = 'Please complete all fields.';
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
            
            $headers = $this->input->request_headers();

            //@gunjan@11092024 - Add platform_type parameter in main audit table where 1:Web , 2:Android , 3:Iphone
            //$platform_type = $headers['platform_type'];
            $platform_type = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm

            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
            if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
                $status = "header request failed";
                $message = '';
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
            
            if (!$decodedToken) {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            if(!$this->is_json($form_answer_json))  {
                $status = "error";
                $message = "Wrong Json format.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }

            $selected_area_id = $area_id; //@kiran@28102025 - Add area level approval only if there is selection of area in audit

            //@kiran@17102024#answerreferenceaudit - Check is already audited //@kiran@15102025 - Retrigger secondary based on resubmission flag
            if($reference_answer_id && $isFreshAudit) {
                $checkAudited = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = {$fvf_main_form_id} AND reference_answer_id = {$reference_answer_id} AND deleted_at ='0000-00-00 00:00:00' AND (enable_audit_resubmission = 0 OR enable_audit_resubmission IS NULL) ORDER BY fvf_main_audit_id DESC LIMIT 1")->row();
                if($checkAudited):
                    $status = "error";
                    $message = "This form has already been audited.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                endif;
            }
            //End

            /*@kiran@01122023 - Check secondary-form already audited*/
            //@kiran@16082024#processcategoryaudit - added linked_main_form
            $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"is_section_show,is_section_shift_audit,is_section_wise_audit,is_sku_planning,is_secondary,is_allow_multiple_audit,is_soft_interlock,is_api_validation,approver_users,linked_main_form,module_id,enable_conditional_sections")[0] ?? "";

            //@mitesh@22062026 - Audit edit section submit redirect fix: When is_audit_edit=1 with is_section_wise_audit=1 and is_section_show=0, treat is_section_show as 1 at runtime (DB unchanged) so next_section_id is not resolved on mainform submit and client redirects to section list instead of auto-opening the next section
            if ($isAuditEditMode == 1 && $formdata->is_section_wise_audit == 1 && $formdata->is_section_show != 1) {
                $formdata->is_section_show = 1;
            }

            //@kiran@29012025#checkmodulestatusapi - Bug :- If the module is disabled, the user should not be able to perform submissions
            $moduleData = $this->FormViaFormMainModel->checkModuleStatusApi($formdata->module_id);
            if(!$moduleData){
                $status = "error";
                $message = "This module has been disabled by admin.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
            //end

            //@kiran28052025 - added isFreshAudit in ifcondtion - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API //@kiran@15102025 - Retrigger secondary based on resubmission flag
            if($linked_mainaudit_id && !$formdata->is_allow_multiple_audit && $isFreshAudit):
                $checkAudited = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id = {$fvf_main_form_id} AND linked_mainaudit_id = {$linked_mainaudit_id} AND deleted_at ='0000-00-00 00:00:00' AND is_draft_save !=1 AND (enable_audit_resubmission = 0 OR enable_audit_resubmission IS NULL) ORDER BY fvf_main_audit_id DESC LIMIT 1")->row();
                if($checkAudited):

                    //@kiran@27022025 - Improvement: Modify the local draft API to clear local data upon audit completion using the Audit ID or Linked Audit ID.
                    $status = "error";
                    if($is_local_sync == 1){
                        $status = 'success';
                    }
                    //End
                    
                    $message = "This form has already been audited.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                endif;
            endif;
            /*end*/
            $form_answer_array = json_decode($form_answer_json);
            $api_version = getHeaderDataByName("api_version"); //@kiran@29012026#headernamechangephpfpm
            // add for Api Validation. To validate through hidden and external api type answer#vipin@13Feb2024
            if($formdata->is_api_validation && $api_version >= 5){
                //$external_api_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,'fvf_main_field_type'=>'ExternalApi','is_hide_question'=>'1'),"fvf_main_field_id")[0] ?? "";
                //@kiran@10042024#torayapivalidation
                $current_sectionID = $form_answer_array[0]->fvf_section_id;
                $external_api_question = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,'fvf_main_field_type'=>'ExternalApi',"fvf_section_id"=>$current_sectionID,'is_hide_question'=>'1',"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id")[0] ?? "";

                //@kiran@03022025 - ifcondition added - Feature - External API validation api for section wise audit
                if($external_api_question){ 

                    $external_api_conf_url = $this->Sitefunction->fetchData("form_via_form_main_field_configurations",array("question_id"=>$external_api_question->fvf_main_field_id,'configuration_type'=>'url'),"parameter_value")[0] ?? "";
    
                    if(empty($external_api_conf_url->parameter_value)){
                        $status = "error";
                        $message = 'Something went wrong with api configuration.';
                        $techfiles = (object) array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                    $external_api_url  = $external_api_conf_url->parameter_value;

                    // @maulik@01042024 ## append user_id and token
                    $token = isset($headers['Authorization']) ? trim($headers['Authorization']) : null;
                    $url = site_url(); // @maulik@24042024 ## append site_url
                    // Append user_id & token to the API URL
                    if ($user_id && $token && $url) {
                        $separator = strpos($external_api_url, '?') !== false ? '&' : '?';
                        $external_api_url .= $separator . "user_id=$user_id&token=$token&url=$url";
                    }
                    // end
                    $api_response = $this->Sitefunction->callAPI("POST", $external_api_url, $this->input->post(), $token, "return_status");
    
                    if($api_response->status == 'error'){
                        $status = "error";
                        $message = $api_response->message;
                        $techfiles = (object) array();
                        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                    }
                }
                
            }

            //end


            // add for soft interlock. To check id model and resource are mapped #vipin@23Jan2024
            $api_version = getHeaderDataByName("api_version"); //@kiran@29012026#headernamechangephpfpm
            if($formdata->is_soft_interlock && $api_version >= 5){
                $resource_field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"qrcode_type" => 'resource'),"fvf_main_field_id,fvf_section_id")[0] ?? "";
                if(empty($resource_field_data)){
                    $status = "error";
                    $message = "No Resource Question Mapped.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
                $model_field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"qrcode_type" => 'model'),"fvf_main_field_id,fvf_section_id")[0] ?? "";
                if(empty($model_field_data)){
                    $status = "error";
                    $message = "No Model Question Mapped.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
                // model value
                $model_section_key = array_search($model_field_data->fvf_section_id, array_column($form_answer_array, 'fvf_section_id'));
                $model_field_key = array_search($model_field_data->fvf_main_field_id, array_column($form_answer_array[$model_section_key]->question_array[0], 'fvf_main_field_id'));
                $model_id = $form_answer_array[$model_section_key]->question_array[0][$model_field_key]->answer;

                // resource value
                $resource_section_key = array_search($resource_field_data->fvf_section_id, array_column($form_answer_array, 'fvf_section_id'));
                $resource_field_key = array_search($resource_field_data->fvf_main_field_id, array_column($form_answer_array[$resource_section_key]->question_array[0], 'fvf_main_field_id'));
                $resource_id = $form_answer_array[$resource_section_key]->question_array[0][$resource_field_key]->answer;
                if(empty($model_id) || empty($resource_id)){
                    $status = "error";
                    $message = "Not Mapped.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
                $planning_data =$this->db->query("SELECT tm.resource_ids,tp.location_id FROM tbl_mould_planning tm JOIN tbl_production_planning tp ON tp.mould_id = tm.mould_id WHERE tm.mould_id = ".$model_id."  ORDER BY tp.id DESC LIMIT 0,1")->row();

                if( !in_array($resource_id, explode(',', $planning_data->resource_ids)) || !($planning_data->location_id == $resource_id)){
                    $status = "error";
                    $message = "Not Mapped.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }

            }

            //end
            
            $auditor_signature = '';
            if (!empty($_FILES['auditor_signature']['tmp_name'])) {
                $pathext = $_FILES['auditor_signature']['name'];
                $ext = pathinfo($pathext, PATHINFO_EXTENSION);
                $signature_image_name = strtotime(CURRENT_DATETIME).".".$ext;
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/";
                $auditor_signature = $this->ImageUpload->file_upload($upload_path,'auditor_signature');
            }
            $auditor_signature_base64 = $this->input->post("auditor_signature_base64");
            if($auditor_signature_base64){
                $signature_image_name = strtotime(CURRENT_DATETIME).".png";
                $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/";
                $auditor_signature = $this->ImageUpload->uploadbase64Image($auditor_signature_base64,$upload_path,$signature_image_name);
            }

            //@mitesh@05102026#ScheduleVsNormalAudit - My Forms (and any web audit without a schedule id) must not be attached to today's schedule. Mobile clients that omit the flag still auto-link.
            $this->load->model("FormViaFormScheduleModel");
            $isExplicitNormalAudit = $this->FormViaFormScheduleModel->shouldStoreAsNormalAudit(
                $this->input->post("is_schedule_audit"),
                $fvf_schedule_id,
                $platform_type
            );
            if ($isExplicitNormalAudit) {
                $fvf_schedule_id = 0;
                $fvf_schedule_interval_id = null;
            } elseif (!$fvf_schedule_id && !$fvf_main_audit_id && !$isCloneAudit) {
                $array_scheck = array("fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"date"=>date("Y-m-d"),"area_id"=>$area_id,"line_id"=>$line_id,"resource_id"=>$resource_id,"subresource_id"=>$subresource_id);
                $schedule_data = $this->FormViaFormScheduleModel->checkAnyScheduleExitsForUserApi($array_scheck);
                if($schedule_data){
                    $fvf_schedule_id = $schedule_data->fvf_schedule_id;
                }
            }

            //@kiran@17032025 - Bug - Schedule ID stored in clonning of audit
            if($isCloneAudit){
                $fvf_schedule_id = 0;
                $fvf_schedule_interval_id = null;
            }
            $isScheduleAudit = (!$isExplicitNormalAudit && !$isCloneAudit && !empty($fvf_schedule_id) && (int) $fvf_schedule_id !== 0) ? 1 : 0;
            //end

            //@kiran@13122024 - Bug :- Audit record still appearing in the draft section. Upon reviewing, audit was found completely submitted.
            $sectionData = false;
            if($fvf_section_id){
                $sectionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_sections",[
                    "fvf_section_id" => $fvf_section_id
                ],'is_repeat_section');
            }
            //End

            //@kiran@13122024#trycatchauditsubmit - Begin transction of audit submission
            $this->db->trans_start();

            if($fvf_main_audit_id):
                $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"audit_duration,is_draft_save")[0] ?? "";
                //@kiran@18072025 - Code added to resolve the audit remain in draft even after submittted all sections
                if(
                    !$isAuditEditMode && 
                    !$isCloneAudit && 
                    !$is_resubmit_icon && 
                    $audit_data && 
                    $audit_data->is_draft_save == 0 &&
                    !$linked_mainaudit_id &&
                    $section_repeat_id_repeatqn =='' && //@kiran@19092025 - IF user repeat question from detail screen then this no need to check below condition
                    !$last_section_repeat_id //@mitesh@09062026#RepeatSectionIssue - Skip "already submitted" check when last_section_repeat_id is passed for repeat section submission
                ){
                    $status = "error";
                    $message = "This audit has already been submitted. You can check it in the activity screen.";
                    $techfiles = (object) array();
                    $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
                }
                //end@kiran@18072025

                if($audit_data->audit_duration && $audit_duration):
                    $audit_duration_old = strtotime($audit_data->audit_duration) - strtotime('TODAY');
                    $audit_duration_final = $audit_duration_old + $audit_duration;
                    $audit_duration_new = gmdate("H:i:s",$audit_duration_final);
                    $update_audit_time = array("audit_duration"=>$audit_duration_new);
                    $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$update_audit_time);
                endif;
            endif;
            
            if(!$fvf_main_audit_id){

                if($area_id || $resource_id){
                    if(!$area_id && $resource_id){
                        $resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$resource_id),"department_id")[0] ?? "";
                        $area_id = $resource_data->department_id;
                    }
                    $area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$area_id),"plant_id")[0] ?? "";
                    $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$area_data->plant_id ?? 0),"plant_id,site_id")[0] ?? "";
                    if($plant_data):
                        $site_id = $plant_data->site_id;
                        $plant_id = $plant_data->plant_id;
                    endif;
                }
                
                $insert_audit = array(
                    "user_id"=>$user_id,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "module_id"=>$module_id,
                    "sku_id"=>$sku_id ? $sku_id : 0,
                    "site_id"=>$site_id ? $site_id : 0,
                    "plant_id"=>$plant_id ? $plant_id : 0,
                    "area_id"=>$area_id ? $area_id : 0,
                    "line_id"=>$line_id ? $line_id : 0,
                    "resource_id"=>$resource_id ? $resource_id : 0,
                    "resource_question"=>$resource_question ? $resource_question : NULL,
                    "auditor_signature"=>$auditor_signature,
                    "fvf_schedule_id"=>$fvf_schedule_id,
                    // "is_draft_save"=>$fvf_section_id ? 1 : 0, //@mitesh-before_saveasdraft
                    "is_draft_save"=>$fvf_section_id ? ($isDraft?1:0) : 0, //@mitesh-saveasdraft
                    "form_resource"=>$form_resource ? $form_resource : null,
                    "form_material"=>$form_material ? $form_material : null,
                    "fvf_qrcode_id"=>$fvf_qrcode_id ? $fvf_qrcode_id : null,
                    "alarm_notification_id"=>$alarm_notification_id ?? null,
                    "alarm_type"=>$alarm_type ?? null,
                    "subresource_question"=>$subresource_question ?? null,
                    "subresource_id"=>$subresource_id ? $subresource_id : 0,
                    "proxydate_question"=>$proxydate_question ?? null,
                    "sku_question"=>$sku_question ?? null,
                    "proxy_date"=>$proxy_date ? $proxy_date.date(' H:i:s') : CURRENT_DATETIME,
                    "audit_duration"=>$audit_duration ? gmdate("H:i:s", $audit_duration) : NULL,
                    "form_unique_number"=>$form_unique_number ?? null,
                    "linked_mainaudit_id"=>$linked_mainaudit_id ? $linked_mainaudit_id : 0,
                    "is_secondary_audit"=>$is_secondary_audit ? $is_secondary_audit : 0,
                    "open_url_status"=>$is_open_url ? 1 : 0,
                    "platform_type"=>$platform_type, //@gunjan@11092024 - Add platform_type parameter in main audit table where 1:Web , 2:Android , 3:Iphone
                    "fvf_schedule_interval_id"=> ($isScheduleAudit && !empty($fvf_schedule_interval_id)) ? $fvf_schedule_interval_id : null, //@mitesh@05102026#ScheduleVsNormalAudit
                    "is_schedule_audit"=>$isScheduleAudit, //@mitesh@05102026#ScheduleVsNormalAudit
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME
                );

                //NC form
                if($nc_id):
                    //@kiran@17102023 - NC audit_id insert
                    $nc_audit_id = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_ans_id"=>$nc_id),"fvf_main_audit_id")[0]->fvf_main_audit_id ?? null;
                    $insert_audit['nc_id'] = $nc_id;
                    $insert_audit['nc_audit_id'] = $nc_audit_id;
                    $insert_audit['fvf_schedule_id'] = 0;
                    $insert_audit['fvf_schedule_interval_id'] = null; //@mitesh@05102026#ScheduleVsNormalAudit
                    $insert_audit['is_schedule_audit'] = 0; //@mitesh@05102026#ScheduleVsNormalAudit
                endif;
                //end

                /*@kiran@22-6-2023 If the shift starts at 10 pm and ends at 6 am, then the "created_at" date to consider as the start of the shift needs to be determined.*/
                if($fvf_schedule_id):
                    $shiftQ = $this->db->query("SELECT * FROM tbl_shift WHERE module_id = ".$module_id." AND deleted_at = '0000-00-00 00:00:00' AND end_day = '1' AND shift_id IN (SELECT shift_id FROM form_via_form_schedules WHERE fvf_schedule_id = ".$fvf_schedule_id." AND deleted_at = '0000-00-00 00:00:00')");
                    if($shiftQ->num_rows() > 0):
                        $shiftData = $shiftQ->row();
                        $currentTimestamp = strtotime(CURRENT_DATETIME);
                        $fxStartTime = strtotime('today midnight');
                        $shiftEndTime = strtotime($shiftData->end_time);
                        if ($currentTimestamp >= $fxStartTime && $currentTimestamp <= $shiftEndTime):
                            $currentDate = date('Y-m-d', strtotime('-1 day', $currentTimestamp));
                            $auditStartTime = $shiftData->start_time ? $shiftData->start_time : date('H:i:s');
                            $insert_audit['created_at'] = $currentDate . ' ' . $auditStartTime;
                            $insert_audit['updated_at'] = $currentDate . ' ' . $auditStartTime;
                            if(!$proxy_date):
                                $insert_audit['proxy_date'] = $insert_audit['created_at'];
                            endif;
                        endif;
                    endif;
                endif;
                /*End*/

                // @kiran@05032024#sequenceapproval-ApprovalType store
                //$insert_audit['approval_type'] = ($area_id > 0) ? 1 : ((!empty($formdata->approver_users)) ? 2 : ($this->Sitefunction->fetchData("form_via_form_main_approvers", ["form_id" => $fvf_main_form_id], 'id')[0] ? 3 : 0));
                // End
                
                //@kiran@15052024#arealevelapprovalcheck - Check user type for area level approval //@kiran@28102025 - Add area level approval only if there is selection of area in audit - selected_area_id
                $insert_audit['approval_type'] = 0;
                if($selected_area_id > 0){
                    $areaLevelApr = $this->db->query("SELECT id FROM user_areas WHERE area_id = ".$area_id." AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver' AND deleted_at = '0000-00-00 00:00:00')")->row();
                    if($areaLevelApr):
                        $insert_audit['approval_type'] = 1;//Area level
                    endif;
                }
                if(!$insert_audit['approval_type'] && !empty($formdata->approver_users)):
                    $insert_audit['approval_type'] = 2;//Approver Node level
                endif;
                if(!$insert_audit['approval_type']):
                    //@kiran@04112025 - Bug Fix - Sequence approval type approver_id > 0 condition added
                    $isSequenceApproval = $this->db->select('id')
                        ->from('form_via_form_main_approvers')
                        ->where('form_id', $fvf_main_form_id)
                        ->where('deleted_at','0000-00-00 00:00:00')
                        ->where('approver_id > ',0)
                        ->get()
                        ->row();
                    if($isSequenceApproval){
                        $insert_audit['approval_type'] = 3;//Sequence Approval
                    }
                    //end@kiran@04112025
                endif;
                //End@kiran@15052024
                
                //@kiran@17102024#answerreferenceaudit
                if($reference_answer_id){
                    $insert_audit['reference_answer_id'] = $reference_answer_id;
                }
                //end

                //@kiran@19032025 - Feature - Flag source audit ID while cloning an audit
                $insert_audit['clone_reference_audit_id'] = $clone_reference_audit_id ? $clone_reference_audit_id : null;
                //end

                //@kiran@06062025#allowauditresubmit - 386658 - Default disable resubmit option
                $insert_audit['enable_audit_resubmission'] = 0;

                //@kiran@13062025#allowauditresubmit - 386658 - Schedule ID to be stored from reference audit Data in case of Re-submit Audit
                if($clone_reference_audit_id && $is_resubmit_icon == 1){
                    $cloneAuditData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits",["fvf_main_audit_id"=>$clone_reference_audit_id],"fvf_schedule_id,fvf_schedule_interval_id,is_schedule_audit");
                    if($cloneAuditData){
                        $insert_audit['fvf_schedule_id'] = $cloneAuditData->fvf_schedule_id;
                        $insert_audit['fvf_schedule_interval_id'] = $cloneAuditData->fvf_schedule_interval_id;
                        $insert_audit['is_schedule_audit'] = $this->FormViaFormScheduleModel->scheduleFlagFromStoredAudit($cloneAuditData); //@mitesh@05102026#ScheduleVsNormalAudit
                    }
                }
                //end@kiran

                //@kiran@03092025#reschedulebutton - 394460 - This field will store the fvf_schedule_id value IF reschedule form is filled from calendar screen
                if($botref_schedule_id){
                    $insert_audit['bot_engine'] = $botref_schedule_id;
                }
                //end@kiran

                $fvf_main_audit_id = $this->Sitefunction->insertData("form_via_form_main_audits",$insert_audit);

                //@kiran@13122024#trycatchauditsubmit - Function check is there any database error
                $error = $this->db->error();
                if ($error['code'] !=0 || !$fvf_main_audit_id) {
                    $this->db->trans_rollback();
                    throw new Exception($error['message'] ? $error['message'] : 'Something went wrong with submission of audit.',0);
                }
                
                if($fvf_schedule_id):
                    $this->load->model('FormViaFormScheduleModel');
                    $arg_int = array("audit_id"=>$fvf_main_audit_id,"fvf_schedule_id"=>$fvf_schedule_id,"user_id"=>$user_id,"date"=>date('Y-m-d'),"fvf_schedule_interval_id"=>$fvf_schedule_interval_id);
                    $this->FormViaFormScheduleModel->updateScheduleIntervalStatus($arg_int);
                endif;   
            }

            if(!$fvf_main_audit_id){
                $status = "error";
                $message = "Something went wrong.";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
            
            //@kiran@01012025#auditimageclone - Get all images & documents of reference auditID
            $cloneAuditAssets = [];
            if($isCloneAudit == 1){
                $resultAssets =$this->db->from('form_via_form_main_audit_answers')
                    ->select('GROUP_CONCAT(answer, answer_image) AS audit_assets,created_at')
                    ->where('fvf_main_audit_id', $clone_reference_audit_id)
                    ->where("(answer_image != '' OR (fvf_main_field_type = 'MultipleImage' AND answer != '') OR (fvf_main_field_type = 'Attachment' AND answer != ''))", null, false)
                    ->limit(1)
                    ->get()
                    ->row();
                $cloneAuditAssets = $resultAssets && $resultAssets->audit_assets ? explode(',',$resultAssets->audit_assets) : [];
            }
            //End

            $send_report_ids = "";
            
            /*
            if($isDraft) //@mitesh@29072024-repeat section delete
            {
                //if is draft then updated deleted_at = Date time to prevent repeat section delete issue. and then in insert/update answer data pass deleted_at = 0000-00-00 00:00:00
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_audit_id",$fvf_main_audit_id,['deleted_at'=>date('Y-m-d H:i:s')]);
            }
            */

            //@kiran@06052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API (Delete answers) //Improvement - Repeat section option to delete
            if($fvf_main_audit_id && !empty($deleted_answer_ids)) {
                $deleted_answer_ids_ar = is_array($deleted_answer_ids) ? $deleted_answer_ids : json_decode($deleted_answer_ids);
                if(!empty($deleted_answer_ids_ar)) {
                    $deleteAnswer = array(
                        'deleted_at' => CURRENT_DATETIME,
                        'deleted_by' => $decodedToken->user_id, //@mitesh@17062026#AuditAnswerDeletedBy
                    );
                    $this->db->where_in('fvf_main_ans_id', $deleted_answer_ids_ar);
                    $this->db->where('fvf_main_audit_id', $fvf_main_audit_id);
                    $this->db->update('form_via_form_main_audit_answers', $deleteAnswer);
                }
            }
            //end@kiran

            //@kiran@16082024#processcategoryaudit - Process categorization to be inserted audits level
            $processCategorizationColorValue = false;
            $processCategorizationAuditData = false;

            //@mitesh@20112026#RepeatSectionCompletedAuditBot - Remember a new answer insert on Repeat Section (Add) of an already submitted audit
            $loadedAuditData = (isset($audit_data) && is_object($audit_data)) ? $audit_data : null;
            $isCompletedAuditSectionRepeat = $this->isCompletedAuditSectionRepeat($isDraft, $isAuditEditMode, $loadedAuditData, $last_section_repeat_id);
            $insertedRepeatAnswerOnCompletedAudit = false;

            foreach ($form_answer_array as $key_s => $value_section) {

                $fvf_section_id = $value_section->fvf_section_id;
                $fvf_section_name = $value_section->fvf_section_name;
                $question_array = $value_section->question_array;

                $is_repeat_section = $value_section->is_repeat_section ? $value_section->is_repeat_section :0;//@mitesh@saveasdraft@09072024 - To identify if section is repeat section or not

                foreach ($question_array as $key_q => $value_question) {
                    
                    //$section_repeat_id = $key_q; //Line commented @kiran@27052025
                    //@kiran@27052025 - 385905 - Audit Level Edit in Secondary form (repeat section) as well same as main form - API
                    $section_repeat_id = $last_section_repeat_id ? ( (int)$last_section_repeat_id + (int)$key_q) : $key_q;

                    //@kiran@16092025#isrepeatquestion- Repeat Question Button - To hide repeat section button
                    if($section_repeat_id_repeatqn){
                        $section_repeat_id = $section_repeat_id_repeatqn;
                    }
                    //end

                    foreach ($value_question as $key_qvalue => $value) {

                        if(!$value->answer && $value->answer != 0):
                            $is_continue = 1;
                            if(in_array($value->fvf_main_field_type,["no_answer_type","SpecialBarcode","Attachment"])) $is_continue = null;
                            if($is_process_termination == 1) $is_continue = null;
                            if($value->is_na || $value->is_na == "0") $is_continue = null; //@mitesh@26022026#SaveAsDraftIssueFix - (Added $value->is_na == "0" in OR conditon)
                            if($value->is_not_audited || $value->is_not_audited == "0") $is_continue = null; //@mitesh@24022026#NotAuditedButton //@mitesh@26022026#SaveAsDraftIssueFix - (Added $value->is_na == "0" in OR conditon)
                            if($is_continue) continue;
                        endif;
                        if($value->is_na):
                            $value->answer = "";
                            $value->answer_remark = ""; //@kiran@17032025 - Bug - In NPD, Questions/Fields in the database and report shows the remark but in attachment it shows NA in report and blank in db. However while auditing if NA is selected remark and attachment are removed.
                            $value->audit_temp_image = "";
                        endif;

                        //@mitesh@24022026#NotAuditedButton
                        if($value->is_not_audited):
                            $value->answer = "";
                            $value->audit_temp_image = "";
                        endif;

                        if($value->fvf_main_field_type == 'MultipleImage' && $value->answer):
                            $value->answer = implode(',',array_filter(explode(',',$value->answer)));
                        endif;
                        if($value->audit_temp_image):
                            $value->audit_temp_image = implode(',',array_filter(explode(',',$value->audit_temp_image)));
                        endif;
                        
                        $requireMonth = date('m',strtotime('-1 month'));
                        $requireYear = date('Y',strtotime('-1 month'));

                        $requireYearMonth = $requireYear.'-'.$requireMonth;

                        //@kiran@04092024 - Bug :- unable to open secondary form after this issue-in text answer type--(In DIY report, wherever there's null value, it should be printed as (-). (Poka Yoke and JH) )
                        $value->answer = str_replace("'", "", $value->answer);
                        $value->answer_remark = str_replace("'", "", $value->answer_remark);
                        $value->nc_remark = str_replace("'", "", $value->nc_remark);
                        //End
                        
                        //@kiran@01012025#auditimageclone - Find common and copy
                        if ($isCloneAudit == 1 && !empty($cloneAuditAssets)) {
                            $argcopy = array("cloneAuditAssets"=>$cloneAuditAssets,"referenceaudit_date"=>$resultAssets->created_at);
                            $this->copyClonnedAuditAssets($value,$argcopy);
                        }
                        //End

                        //@kiran@02032026#secondsselectionhide // Change format from HH:MM:SS to HH:MM // If DateTime and seconds not present, add :00
                        if (
                            $value->fvf_main_field_type == 'DateTime' &&
                            !empty($value->answer) &&
                            strlen($value->answer) == 16
                        ) {
                            $value->answer .= ':00';
                        }
                        //End
                        
                        //@kiran@08092025 - 394296 - Feature - Repeat question feature to added - Admin & API (Store User_id based on answer_json user_id parameter)
                        $answer_user_id = $value->user_id ? $value->user_id : $user_id;
                        //end@kiran

                        //@mitesh@27072026#OptionIdValidation - Allow only numeric or comma-separated numeric option ids
                        $value->fvf_main_field_option_id = $this->sanitizeMainFieldOptionId($value->fvf_main_field_option_id ?? null);

                        //@mitesh@17092026#PhpFpmMaxInputVars - If POST truncated (PHP-FPM default max_input_vars=1000), backfill name/type from master field row
                        $this->fillMissingMainFieldMetaFromDb($value);

                        $insert_ar = array(
                            "user_id"=>$answer_user_id,
                            "fvf_main_form_id"=>$fvf_main_form_id,
                            "fvf_main_audit_id"=>$fvf_main_audit_id,
                            "fvf_main_field_id"=>$value->fvf_main_field_id,
                            "fvf_main_field_name"=>$value->fvf_main_field_name,
                            "fvf_main_field_type"=>$value->fvf_main_field_type,
                            "answer"=>(($value->answer || $value->answer == 0) && $value->answer !=NULL) ? $value->answer : "",
                            "answer_image"=>isset($value->audit_temp_image) && $value->audit_temp_image ? $value->audit_temp_image : "",
                            "answer_remark"=>isset($value->answer_remark) && $value->answer_remark ? $value->answer_remark : "",
                            "fvf_main_field_option_id"=>isset($value->fvf_main_field_option_id) && $value->fvf_main_field_option_id ? $value->fvf_main_field_option_id : 0,
                            "answer_option_value"=>isset($value->fvf_main_field_option_value) && $value->fvf_main_field_option_value ? $value->fvf_main_field_option_value : "",//@kiran@12012024
                            "is_nc_marked"=>isset($value->is_nc_marked) && $value->is_nc_marked ? 1 : 0,
                            "marked_nc_type"=>isset($value->marked_nc_type) && $value->marked_nc_type ? $value->marked_nc_type : 0,
                            "nc_remark"=>isset($value->nc_remark) ? $value->nc_remark : "",
                            "fvf_section_id"=>$fvf_section_id ? $fvf_section_id : 0,
                            "fvf_section_name"=>$fvf_section_name ? $fvf_section_name : "",
                            "is_value"=>isset($value->is_value) ? $value->is_value : NULL,
                            "section_repeat_id"=>$section_repeat_id,
                            "question_repeat_id" => $value->question_repeat_id ? $value->question_repeat_id : 0, //@kiran@18092025#isrepeatquestion
                            "is_rnc"=>$value->is_rnc ?? 0,
                            "is_improvement"=>$value->is_improvement ?? 0,
                            "answer_number_value"=>$value->answer_number_value ?? null,
                            "answer_attachment"=>$value->answer_attachment ?? null, // @maulik@21062024 - answer-attachment
                            "is_na"=>$value->is_na ? 'NA' : null,
                            "is_not_audited"=>$value->is_not_audited ? 'Not Audited' : null, //@mitesh@24022026#NotAuditedButton
                            "linked_mainaudit_id"=>$linked_mainaudit_id ? $linked_mainaudit_id : 0,
                            "is_secondary_audit"=>$is_secondary_audit ? $is_secondary_audit : 0,
                            //"created_at"=>CURRENT_DATETIME,//@kiran@30052024 - Created_at only add on insert data
                            "monthyear" => $requireYearMonth,
                            "location_latlong"=>$value->location_latlong,
                            "voice_recording_file" => $value->voice_recording_file ?? null, //@Nilesh@29062026##VoiceRecordingFileStoreToanswer
                            //"deleted_at"=>"0000-00-00 00:00:00" //@mitesh@29072024-repeat section delete
                        );

                        //@mitesh@15062026#MultiUserSecondaryForm - Skip user_id update for disabled draft answers so original draft saver remains unchanged
                        if($value->is_question_disabled == 1):
                            unset($insert_ar['user_id']);
                        endif;
                        //end@mitesh@15062026

                        if(!$value->fvf_main_field_option_id && in_array($value->fvf_main_field_type,['Dropdown','Radio','Checkbox'])):
                            $array_op = array("fvf_main_field_id"=>$value->fvf_main_field_id,"field_answer"=>$value->answer);
                            $option_data = $this->FormViaFormMainModel->getAnsOptionId($array_op);
                            if($option_data && $option_data->optionids):
                                $insert_ar['fvf_main_field_option_id'] = $option_data->optionids;
                                $insert_ar['answer_option_value'] = $option_data->fvf_main_field_option_value;
                                //$send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                            endif;
                        endif;
                        //#vipin@22May2023
                        if(!$value->fvf_main_field_option_id && in_array($value->fvf_main_field_type,['sku'])):
                            $array_op = array("company_id"=>$decodedToken->company_id,"field_answer"=>$value->answer);
                            $option_data = $this->FormViaFormMainModel->getSKUOptionId($array_op);
                            if($option_data && $option_data->optionid):
                                $insert_ar['fvf_main_field_option_id'] = $option_data->optionid;
                                $insert_ar['answer_option_value'] = $value->answer;
                                //$send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                            endif;
                        endif;

                        if(!$value->fvf_main_field_option_id && $value->fvf_main_field_type == "Resource"){
                            $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                            $resource_data = $this->FormViaFormMainModel->getResourceIdFromName($array_arg);
                            if($resource_data){
                                $insert_ar['location_id'] = $resource_data->location_id;
                                $insert_ar['fvf_main_field_option_id'] = $resource_data->location_id;
                            }
                        }
                        
                        $is_material_qty_add = 0;
                        if(!$value->fvf_main_field_option_id && $value->fvf_main_field_type == "Material"){
                            $array_arg = array("material_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                            $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                            if($material_data){
                                $insert_ar['fvf_main_field_option_id'] = $material_data->material_id;
                                if($value->is_value){
                                    $is_material_qty_add = 1;
                                    if($value->is_value_approval):
                                        $insert_ar['is_value_approved'] = 0;
                                    endif;
                                }
                            }
                        }
                        
                        if(!$value->fvf_main_field_option_id && $value->fvf_main_field_type == "User"){
                            $array_arg = array("username"=>$value->answer,"company_id"=>$decodedToken->company_id);
                            $userdata = $this->FormViaFormMainModel->getUserIdFromName($array_arg);
                            if($userdata){
                                $insert_ar['fvf_main_field_option_id'] = $userdata->user_id;
                            }
                        }
                        $resolvedOptionId = isset($insert_ar['fvf_main_field_option_id']) ? $insert_ar['fvf_main_field_option_id'] : ($value->fvf_main_field_option_id ?? '');
                        $this->applyIdBackedAnswerOptionValue($insert_ar, $value->fvf_main_field_type, $resolvedOptionId, $value->fvf_main_field_option_value ?? '');

                        //@kiran@12012024-option-id passed
                        if($value->fvf_main_field_option_id && $value->fvf_main_field_type == 'Resource'):
                            $insert_ar['location_id'] = $value->fvf_main_field_option_id;
                        endif;
                        if($value->fvf_main_field_option_id && $value->fvf_main_field_type == 'Material' && $value->is_value):
                            $is_material_qty_add = 1;
                            if($value->is_value_approval):
                                $insert_ar['is_value_approved'] = 0;
                            endif;
                        endif;
                        //end
                        
                        if($value->is_nc_marked){
                            $insert_ar['task_responsibility_id'] = $value->task_responsibility_id ? $value->task_responsibility_id : 0;
                            $insert_ar['task_target_date'] = $value->task_target_date ? $value->task_target_date : "0000-00-00";
                            $insert_ar['task_status'] = 1;
                            $insert_ar['task_assigned_at'] = CURRENT_DATETIME;

                            $insert_ar['is_nc_hold'] = NULL;
                            if($value->is_nc_hold){
                                $insert_ar['is_nc_hold'] = 1;
                                $insert_ar['task_status'] = 3;//NC Hold
                            }
                            
                            //@kiran@10-8-2023 - Workflow-new
                            if($value->workflow_type):
                                $insert_ar['workflow_type'] = $value->workflow_type;
                                $insert_ar['workflow_userids'] = $value->workflow_userids;
                                $insert_ar['workflow_ncform_id'] = $value->workflow_ncform_id ?? NULL;
                                if($value->workflow_type && $value->task_responsibility_id):
                                    $insert_ar['workflow_userids'] = $value->task_responsibility_id;
                                endif;
                            endif;
                            //End

                            //@kiran@09012025#questionncapprovers
                            $fieldData = $this->db->from('form_via_form_main_fields')
                                ->select('question_nc_approvers')
                                ->where('fvf_main_field_id', $value->fvf_main_field_id)
                                ->where('fvf_main_form_id', $fvf_main_form_id)
                                ->limit(1)
                                ->get()
                                ->row();
                            if($fieldData->question_nc_approvers){
                                $insert_ar['answer_nc_approvers'] = $fieldData->question_nc_approvers;
                            }
                            //End
                        } else {
                            //@kiran@15042025 - Bug - NC saved in draft - if we select NC option again then name of previous user selected for NC responsibility comes by default
                            $insert_ar['task_responsibility_id'] = 0;
                            $insert_ar['task_target_date'] = '0000-00-00';
                            $insert_ar['task_status'] = 0;
                            $insert_ar['task_assigned_at'] = NULL;
                            $insert_ar['is_nc_hold'] = NULL;
                            $insert_ar['workflow_type'] = 0;
                            $insert_ar['workflow_userids'] = NULL;
                            $insert_ar['workflow_ncform_id'] = NULL;
                            //end
                        }

                        //@mitesh@saveasdraft@08072024
                        $insert_ar['is_draft_answer'] = 0;//@mitesh@saveasdraft-To identify if form is saved as draft from answer table - Default 0
                        if($isDraft == 1)
                        {
                            $insert_ar['is_draft_answer'] = 1;//@mitesh@saveasdraft-To identify if form is saved as draft from answer table
                        }
                        //@mitesh@saveasdraft@08072024

                        //@kiran@13042026#ncformoptionwise - FR - To trigger different CAPA forms on the basis of option selected for a question. In case of NG selection, CAPA_1 to be triggered, and in case of OK-OPFI selection CAPA_2 to be selected.
                        if($value->is_nc_marked == 1 && $insert_ar['fvf_main_field_option_id'] && in_array($value->fvf_main_field_type,['Dropdown','Radio'])){
                            $optionData = $this->db->from('form_via_form_main_field_options')
                                ->select('option_nc_form_id')
                                ->where('fvf_main_field_option_id', $insert_ar['fvf_main_field_option_id'])
                                ->where('fvf_main_field_id', $insert_ar['fvf_main_field_id'])
                                ->where('deleted_at',0)
                                ->limit(1)
                                ->get()
                                ->row();
                            if($optionData && $optionData->option_nc_form_id){
                                $insert_ar['option_nc_form_id'] = $optionData->option_nc_form_id;
                            }
                        }
                        //End

                        //$audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);//@mitesh-before_saveasdraft
                        
                        //@mitesh-saveasdraft
                        $insertAnswersFlag = true;#To identify wheather have to insert the record in form_via_form_main_audit_answers table or update the record

                        //@kiran@13122024 - Bug :- Audit record still appearing in the draft section. Upon reviewing, audit was found completely submitted.
                        /*
                        //@kiran@18072025 - Code commented to resolve the audit remain in draft even after submittted all sections
                        if(!$isDraft && !$isFreshAudit && !$value->fvf_main_ans_id && $formdata->is_section_show == 1 && $fvf_section_id && $sectionData->is_repeat_section == 0) {
                            $answerDataDraft = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audit_answers",
                                array(
                                "fvf_main_audit_id"=>$fvf_main_audit_id,
                                "fvf_main_form_id"=>$fvf_main_form_id,
                                "fvf_section_id"=>$fvf_section_id,
                                "fvf_main_field_id"=>$value->fvf_main_field_id
                            ),
                            "fvf_main_ans_id");
                            if($answerDataDraft){
                                $value->fvf_main_ans_id = $answerDataDraft->fvf_main_ans_id;
                            }
                        }*/
                        // @kiran@18072025 - Ensure draft answer is picked up for update to avoid duplicate entries - Hero audit remain in draft issue
                        if (
                            empty($value->fvf_main_ans_id) &&
                            !$isFreshAudit &&
                            !$isAuditEditMode &&
                            !$isCloneAudit &&
                            !$is_resubmit_icon &&
                            !empty($fvf_main_audit_id) &&
                            !$value->question_repeat_id && //@kiran@18092025#isrepeatquestion
                            !$value->repeat_question_index &&
                            !empty($fvf_section_id) &&
                            ($formdata->is_section_show == 1 || !empty($is_repeat_section)) //@mitesh@22062026#RepeatSectionDraftDuplicate - Repeat section linear flow (is_section_show=0) must resolve existing draft row before insert
                        ) {
                            $draftAnswerWhere = [
                                "fvf_main_audit_id"   => $fvf_main_audit_id,
                                "fvf_main_form_id"    => $fvf_main_form_id,
                                "fvf_section_id"      => $fvf_section_id,
                                "is_draft_answer"     => 1,
                                "section_repeat_id"   => $section_repeat_id ? $section_repeat_id : 0,
                                "fvf_main_field_id"   => $value->fvf_main_field_id,
                                "deleted_at"          => "0000-00-00 00:00:00"
                            ];
                            $answerDataDraft = $this->Sitefunction->fetchDataSingleRow(
                                "form_via_form_main_audit_answers",
                                $draftAnswerWhere,
                                "fvf_main_ans_id"
                            );
                            if ($answerDataDraft && !empty($answerDataDraft->fvf_main_ans_id)) {
                                $value->fvf_main_ans_id = $answerDataDraft->fvf_main_ans_id;
                            }
                        }
                        // @kiran@18072025
                        //End

                        
                        if(isset($value->fvf_main_ans_id) && $value->fvf_main_ans_id) //@mitesh@saveasdraft@12072024 - if $value->fvf_main_ans_id is exist and having some value then update the answer against that id else insert new record
                        {
                        // if($isDraft) //@mitesh-before_saveasdraft
                        // { //@mitesh-before_saveasdraft
                            $audited_id = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audit_answers",
                                array(
                                    "fvf_main_ans_id"=>$value->fvf_main_ans_id,
                                    "fvf_main_form_id"=>$fvf_main_form_id,
                                    "fvf_main_audit_id"=>$fvf_main_audit_id,
                                    "fvf_main_field_id"=>$value->fvf_main_field_id
                                ),
                                "fvf_main_ans_id");
                            if($audited_id)
                            {
                                //@mitesh@1806202 - Update linked_mainaudit_id from audit table value #InoxIssue 
                                if($fvf_main_audit_id)
                                {
                                    $linked_mainaudit_id_from_audit = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audits",
                                        array(
                                            "fvf_main_audit_id"=>$fvf_main_audit_id,
                                        ),
                                        "linked_mainaudit_id");

                                    if($linked_mainaudit_id_from_audit->linked_mainaudit_id)
                                    {
                                        $insert_ar['linked_mainaudit_id'] = $linked_mainaudit_id_from_audit->linked_mainaudit_id;
                                    }
                                }
                                $insertAnswersFlag = false;
                                $insert_ar['updated_at'] = CURRENT_DATETIME;//@kiran@20052025 - update timestamp of updated_at on audit update
                                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$audited_id->fvf_main_ans_id,$insert_ar);
                                $this->softDeleteDuplicateAuditAnswers(
                                    $fvf_main_audit_id,
                                    $fvf_section_id,
                                    $value->fvf_main_field_id,
                                    $section_repeat_id,
                                    $value->question_repeat_id ? $value->question_repeat_id : 0,
                                    $audited_id->fvf_main_ans_id
                                );
                            } 
                        // } //@mitesh-before_saveasdraft
                        }

                        if($insertAnswersFlag)
                        {
                            //@kiran@30052024 - Created_at only add on insert data
                            $insert_ar['created_at'] = CURRENT_DATETIME;
                            
                            $audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);

                            //@kiran@13122024#trycatchauditsubmit - Check if the query failed
                            if(!$audited_id):
                                // If any query fails, rollback the transaction and exit the loop
                                $this->db->trans_rollback();
                                $error = [
                                    'status' => 'error',
                                    'message' => 'Something went wrong with database operation.'
                                ];
                                $this->response($error, 500);
                            endif;

                            if ($isCompletedAuditSectionRepeat) {
                                $insertedRepeatAnswerOnCompletedAudit = true;
                            }

                            $this->softDeleteDuplicateAuditAnswers(
                                $fvf_main_audit_id,
                                $fvf_section_id,
                                $value->fvf_main_field_id,
                                $section_repeat_id,
                                $value->question_repeat_id ? $value->question_repeat_id : 0,
                                $audited_id
                            );
                        }
                        //@mitesh-saveasdraft

                        //@kiran check is Exit form submitted via QRscan then add is exit 1 in fvf_main_ans_id answers table
                        if($value->fvf_qrscan_answer_id):
                            $update_exit_ans = array("is_value_exit"=>1);
                            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$value->fvf_qrscan_answer_id,$update_exit_ans);
                        endif;
                        
                        if($is_material_qty_add):
                            $flag_material = $value->is_value_operation ?? 1;
                            $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$answer_user_id,"flag"=>$flag_material,"answer_id"=>$audited_id,"audit_id"=>$fvf_main_audit_id,"form_id"=>$fvf_main_form_id);
                            if($value->is_value_approval):
                                $material_stock['is_approved'] = 2; // Not approved
                            endif;
                            $this->insertMaterialStock($material_stock);
                        endif;

                        if($audited_id && isset($value->option_question_answer) && $value->option_question_answer){
                            $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$audited_id,"user_id"=>$answer_user_id,"company_id"=>$decodedToken->company_id,'isDraft'=>$isDraft);//@mitesh-saveasdraft
                            //$insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$audited_id,"user_id"=>$user_id,"company_id"=>$decodedToken->company_id); //@mitesh-before_saveasdraft
                            $this->insertFvFOptionQuestionAudit($insert_arg);
                        }

                        //@kiran@16082024#processcategoryaudit - Process categorization to be inserted audits level
                        try {
                            if($insert_ar['answer'] !=='') {
                                $formType = $formdata->linked_main_form ? 3 : 1;
                                $matchAnswer = $insert_ar['answer'];
                                $processCategoryData = $this->db->query(
                                    'SELECT color_code FROM form_via_form_processcate_conditions WHERE left_form_id = ? AND left_form_type = ? AND process_type = 1 AND question_id = ? AND answer_value = ? LIMIT 1',
                                    array((int) $fvf_main_form_id, (int) $formType, (int) $insert_ar['fvf_main_field_id'], (string) $matchAnswer)
                                )->row();
                                if($processCategoryData) {
                                    $processCategorizationAuditData = json_encode(array("audit_id"=>$fvf_main_audit_id,"answer_id"=>$audited_id,"answer"=>$insert_ar['answer']));
                                    $processCategorizationColorValue = $processCategoryData->color_code;
                                }
                            }
                        } catch (Exception $e) {
                            //Some error   
                        }
                        //End@kiran
                        
                    }
                }
            }

            //@kiran@16082024#processcategoryaudit
            if($processCategorizationColorValue):
                $updateCateAudit = array("process_cate_auditcolor"=>$processCategorizationColorValue,"process_cate_auditdata"=>$processCategorizationAuditData);
                $mainAuditID = $linked_mainaudit_id ? $linked_mainaudit_id : $fvf_main_audit_id;
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$mainAuditID,$updateCateAudit);
            endif;
            //end@kiran

            $next_section_id = null; //@mitesh@19062026#AuditEditChanges - Init next_section_id so conditional-section and audit-edit next-section logic share the same variable without undefined notices

            //@kiran@22012026#conditionalsectionopen - if enable_conditional_sections is 1 then check audited sections based on conditions like conditinal question option selection
            if($formdata->enable_conditional_sections == 1 && $fvf_section_id){
                //Insert Current Section in Required Section
                $this->FormViaFormMainModel->insertRequiredSection([
                    "form_id" => $fvf_main_form_id,
                    "audit_id" => $fvf_main_audit_id,
                    "section_id" => $fvf_section_id
                ]);
                //Find next section id if not draft save
                if(!$isDraftSave){
                    $is_final_audited = 0;
                    $arg_cn_sec = array("fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? "","fvf_section_id"=>$fvf_section_id);
                    $nextSectionData = $this->FormViaFormMainModel->findNextConditionalSection($arg_cn_sec);
                    if($nextSectionData){
                        $next_section_id = $nextSectionData->next_section_id;
                    }
                }
            }
            //end@kiran@22012026#conditionalsectionopen
            
            $is_final_audited = 0; //Check is audited or not
            $isDraftSave = 0;
            //Check section count
            if($fvf_section_id){
                $array_arg_sec = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id, "enable_conditional_sections"=> $formdata->enable_conditional_sections); //@kiran@22012026#conditionalsectionopen
                $count_check = $this->FormViaFormMainModel->checkAuditedSections($array_arg_sec);
                if(!$count_check){ //all sections are audited

                    $isDraftSave = $isDraft?1:0;
                    $is_final_audited = 1;
                    if(!$isDraft) //at the time of audit submission (Clicked on submit button) //@mitesh@22072024
                    {
                        //check if is there any is_draft_answer in fvf_main_audit_answers table
                        $checkIfAuditHasAnyDraftAnswer = $this->FormViaFormMainModel->checkIfAuditHasAnyDraftAnswer($array_arg_sec);
                        if($checkIfAuditHasAnyDraftAnswer) //Found that any answer/section is drafted
                        {
                            $isDraftSave = 1;
                            $is_final_audited = 0;
                        }
                    }

                    //$update_draft = array("is_draft_save"=>0,"updated_at"=>CURRENT_DATETIME);//@mitesh-before_saveasdraft
                    //$update_draft = array("is_draft_save"=>($isDraftSave),"updated_at"=>CURRENT_DATETIME); //@mitesh-saveasdraft //Commneted by @mitesh@26072024 
                    //$this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$update_draft);
                }
                else //All sections are not audited @mitesh@25072024
                {
                    $isDraftSave = 1;
                }

                $update_draft = array("is_draft_save"=>($isDraftSave),"updated_at"=>CURRENT_DATETIME); //@mitesh-saveasdraft @mitesh@25072024
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$update_draft); //@mitesh@25072024

                /* If sectionlist show flag in not enabled and this form is marked as section wise audit then pass next section id*/
                //@mitesh@19062026#AuditEditChanges - For section-wise forms without section list: resolve next_section_id for API response (used by web/mobile to open the next section)
                if(!$next_section_id && $formdata->is_section_wise_audit == 1 && $formdata->is_section_show != 1){
                    $nextSectionArg = array(
                        "fvf_main_form_id" => $fvf_main_form_id,
                        "user_id" => $user_id,
                        "fvf_main_audit_id" => $fvf_main_audit_id ?? "",
                        "enable_conditional_sections" => $formdata->enable_conditional_sections
                    );
                    //@mitesh@19062026#AuditEditChanges - Existing flow: first user-assigned section that has no answers yet (works for new audit / in-progress save)
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi($nextSectionArg);
                    $next_section_id = (is_object($sectionData) && !empty($sectionData->fvf_section_id)) ? $sectionData->fvf_section_id : "";

                    //@mitesh@19062026#AuditEditChanges - Audit edit (isAuditEditMode=1): all sections may already have answers so nextSectionIdApi returns empty; fallback returns next section after current fvf_section_id in order_sequence so user can continue editing section-by-section
                    if(!$next_section_id && $fvf_main_audit_id && $fvf_section_id && $isAuditEditMode == 1){
                        $afterCurrentSection = $this->FormViaFormMainModel->nextSectionIdAfterCurrentApi(array_merge($nextSectionArg, array("fvf_section_id" => $fvf_section_id)));
                        $next_section_id = (is_object($afterCurrentSection) && !empty($afterCurrentSection->fvf_section_id)) ? $afterCurrentSection->fvf_section_id : "";
                    }
                }
            }else{
                $is_final_audited = 1;
            }

            //@kiran@28072026 - Capture workflow trigger before next_section UX override (is_final_audited stays for client redirect; ifblock/bot must not depend on it)
            $should_trigger_ifblock = ($is_final_audited == 1) ? 1 : 0;

            if($next_section_id)
            {
                //@mitesh@19062026#AuditEditChanges - Keep audit in non-final state when a next section exists so client can redirect to the next section (especially audit edit where all sections were already answered)
                $is_final_audited = 0;
            }
            /*Generate QR*/
            $qrdata = array("fvf_main_audit_id"=>$fvf_main_audit_id,"type"=>"main_form_audit");
            $this->FormViaFormMainModel->generateAuditQr($qrdata);
            /* end */

            // Alarm Closure Audit
            if($alarm_notification_id && $alarm_type == "alarm_audit"){
                $trigger_closure = array(
                    "alarm_trigger_id"=>$alarm_notification_id,
                    "date"=>date('Y-m-d'),
                    "closure_by"=>$user_id,
                );
                $this->Sitefunction->insertData("alarm_closure",$trigger_closure);
            }
            
            //NC form task complete
            if($nc_id):
                $update_nc = array(
                    "task_responsibility_id"=>$user_id ? $user_id : 0, //@kiran@28062024 - Hide NC accept flow in case of closure form assigned
                    "task_completion_date"=>CURRENT_DATETIME,
                    "task_status"=>2,
                    "task_submitted_date"=>CURRENT_DATETIME,
                    "task_completion_at"=>CURRENT_DATETIME,
                    "is_remark_checked"=>0 //@gunjan@13082024 - add is_remark_checked=0 while completing NC form task
                );
                //@kiran@30072024#ncsecondaryclosure
                $update_nc['nc_secondary_users'] = $user_id ? $user_id : null;
                //End@kiran

                //@kiran@13122024#trycatchauditsubmit
                $isSuccess = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$nc_id,$update_nc);
                if(!$isSuccess):
                    $this->db->trans_rollback();
                    $error = [
                        'status' => 'error',
                        'message' => 'Something went wrong with database operation - NC closure.'
                    ];
                    $this->response($error, 500);
                endif;

            endif;
            // end

            //@kiran@29092023 - Model-planning-sku
            if($formdata->is_sku_planning && $sku_id):
                $this->insertModelPlanningData(array("sku_id"=>$sku_id,"resource_id"=>$resource_id));
            endif;
            //End

            if($isDraft)
            {
                $is_final_audited = 0;//@mitesh@22072024 - Flag set to 0 if isdraft
                $should_trigger_ifblock = 0; //@kiran@28072026 - draft must not trigger ifblock/bot
            }
            
            //@kiran@01072024#botApiImplementation - Call bot api after audit submit
            ////@kiran@14052025 - Flowy level bot call on IFblock API - below code commented
            /*if($is_final_audited):
                $this->load->model("v3/BotModel");
                //@kiran@16082024 - pass nc_id in bot
                if($linked_mainaudit_id && !$nc_id):
                    $ncAuditQry = "SELECT nc_id FROM form_via_form_main_audits  WHERE (nc_id IS NOT NULL OR nc_id !=0) AND fvf_main_audit_id = $linked_mainaudit_id AND deleted_at = '0000-00-00 00:00:00'";
                    $ncData = $this->db->query($ncAuditQry)->row();
                    $nc_id = $ncData && $ncData->nc_id ? $ncData->nc_id : $nc_id;
                endif;
                //End
                $argb = array("form_id"=>$fvf_main_form_id,"audit_id"=>$fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"nc_id"=>$nc_id);
                $this->BotModel->auditSubmitBotApi($argb);
            endif;*/
            //End@kiran@01072024#botApiImplementation

            //@kiran@17102024#answerreferenceaudit
            if($reference_answer_id && $isFreshAudit == 1){
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$reference_answer_id,['reference_audit_id' => $fvf_main_audit_id]);
            }
            //end

            //@kiran@06062025#allowauditresubmit - 386658 - Default disable resubmit option in refenece audit
            if($is_resubmit_icon == 1 && $isFreshAudit == 1 && $clone_reference_audit_id){
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$clone_reference_audit_id,['enable_audit_resubmission' => 0]);
            }
            //end

            //@kiran@20052025 - store audit log
            #ActivityLog-start
            $_POST['platform_type'] = $platform_type;
            $logData = [
                "action" => $isFreshAudit ? 'insert' : 'update',
                "table_name" => "form_via_form_main_audits",
                "table_id" => $fvf_main_audit_id,
                "log_type" => 'form_audit_submission',
                "additional_data" => $_POST ? json_encode($_POST) : null,
                "existing_entry" => null,
                "user_id" => $user_id
            ];
            $this->ActivityLogModel->log_activity($logData);
            #ActivityLog-end
            //end
            
            //@kiran@22052025#botcallsubmit - BOT call on audit submit
            $this->load->model("v3/BotModel");
            $this->BotModel->auditSubmitStaticBot([
                'audit_id' => $fvf_main_audit_id,
                'isFreshAudit' => $isFreshAudit,
                "auditor_id" => $user_id,
                "is_final_audited" => $is_final_audited,
                "fvf_section_id" => $fvf_section_id,
                "isAuditEditMode" => $isAuditEditMode ? $isAuditEditMode : '',
                "nc_id" => $nc_id ? $nc_id : '', //@kiran@05062025#ncauditsclosurestatus- 386659 The NC Audits tab displays the status
            ]);
            //end@kiran

            //@kiran@30062026#botforbuttonNew - Improvement  - Audit level edit - Need to call functionality to add a bot (PICL Requirement)
            if((int)$isAuditEditMode === 1 && !empty($fvf_main_audit_id) && !empty($module_id)){
                $this->triggerAuditAnswerEditBot($module_id, $fvf_main_form_id, $fvf_main_audit_id);
            }
            //end@kiran@30062026#botforbuttonNew

            //@mitesh@20112026#RepeatSectionCompletedAuditBot - Same Audit-Answer Edit bot when a completed audit gets a new repeated section
            if ($insertedRepeatAnswerOnCompletedAudit && !empty($fvf_main_audit_id) && !empty($module_id)) {
                $this->triggerAuditAnswerEditBot($module_id, $fvf_main_form_id, $fvf_main_audit_id);
            }

            //@kiran@9062025#allowauditresubmit - 386659 - The NC Audits tab displays the status based on the NC closure form workflow status
            if($is_resubmit_icon == 1 && $clone_reference_audit_id){
                $updateData = array(
                    "deleted_at" => CURRENT_DATETIME,
                );
                $updateAnswerData = array(
                    "deleted_at" => CURRENT_DATETIME,
                    "deleted_by" => $decodedToken->user_id, //@mitesh@17062026#AuditAnswerDeletedBy
                );
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$clone_reference_audit_id,$updateData);
                $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_audit_id",$clone_reference_audit_id,$updateAnswerData);
            }
            //end@kiran@9062025

            //@kiran@13122024#trycatchauditsubmit - Audit Submission done (Final submit)
            $this->db->trans_commit();

            //@kiran@14072025 - Stop ifblock api call for android //1 : web , 2 : android , 3 : iOS , 4 : Bot
            //@kiran@28072026 - Use should_trigger_ifblock (not is_final_audited) so next_section UX redirect does not skip bot
            if( in_array($platform_type,[1,2,3]) && $should_trigger_ifblock == 1){
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->fnIfblockApiCall($user_id, $fvf_main_audit_id);
            }elseif($should_trigger_ifblock == 1){
                //@kiran@28072026 - Completed audit but platform not eligible for ifblock call
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                    'ifblock_called_at' => CURRENT_DATETIME,
                    'ifblock_status' => 'skipped'
                ]);
            }
            //end@kiran
            
            //@mitesh@09122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id, 'application/controllers/api/v2/FormViaFormMainSectionWiseControllerApiV3.php > mainformInsertRepeatSection_post');
            //end@mitesh@09122025#ProcessQueueForFvfCombined

            if($fvf_schedule_id)
            {
                //@mitesh@29042026#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfScheduleCombined($fvf_schedule_id,'application/controllers/api/v2/FormViaFormMainSectionWiseControllerApiV3.php > mainformInsertRepeatSection_post > schedule_id_exist');
                //end@mitesh@29042026#ProcessQueueForFvfCombined
            }

            //@kiran@02042026#conditionalsectionopen - Message dynamic
            $message = "Audited successfully";
            if($isDraft){
                $message = "Audit Saved In Draft Successfully";
            }else if($fvf_section_id && !$is_final_audited){
                $message = "Section Saved Successfully";
            }
            //end
            
            $status = "success";
            $techfiles = (object) array("fvf_main_audit_id"=>(string)$fvf_main_audit_id,"linked_mainaudit_id"=>$linked_mainaudit_id ? $linked_mainaudit_id : '',"is_final_audited"=>$is_final_audited,"next_section_id"=>$next_section_id ?? 0,"is_section_show"=>$formdata->is_section_show,"isDraftSave"=>$isDraftSave);
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);

        }catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }

    //@mitesh@20112026#RepeatSectionCompletedAuditBot - Repeat Section (Add) on an audit that was already submitted. Audit edit keeps its own call.
    private function isCompletedAuditSectionRepeat($isDraft, $isAuditEditMode, $auditData, $lastSectionRepeatId)
    {
        if ((int) $isDraft === 1 || (int) $isAuditEditMode === 1) {
            return false;
        }
        if (!is_object($auditData) || (int) $auditData->is_draft_save !== 0) {
            return false;
        }
        return $lastSectionRepeatId !== null && $lastSectionRepeatId !== '';
    }

    //@kiran@30062026#botforbuttonNew - Audit-Answer Edit bot (location 10)
    private function triggerAuditAnswerEditBot($moduleId, $formId, $auditId)
    {
        if (empty($moduleId) || empty($auditId)) {
            return;
        }
        try {
            $this->load->model("v3/BotModel");
            $btnlocationID = 10; //Button Location ID defined in dynamic button add screen - Answer Edit
            $findBot = $this->Sitefunction->fetchData("modules_url", [
                "module_id"          => $moduleId,
                "button_url_type"    => '3',
                "is_button_location" => $btnlocationID,
            ])[0] ?? false;
            if (!$findBot || empty($findBot->modules_url_id)) {
                return;
            }
            $argb = [
                "form_id"        => $formId ?? null,
                "audit_id"       => $auditId,
                "audit_date"     => CURRENT_DATETIME,
                "id"             => $findBot->modules_url_id,
                "param_id"       => null,
                "next_form_json" => null,
            ];
            $this->BotModel->dynamicButtonBotApi($argb);
        } catch (\Throwable $e) {
            log_message('error', 'botforbuttonNew audit-edit bot call failed: ' . $e->getMessage());
        }
    }

    //@kiran@29092023 - Insert model-planning data for IOT
    function insertModelPlanningData($data){
        $sku_id = $data['sku_id'];
        $resource_id = $data['resource_id'];
        $cr_date = date('Y-m-d',strtotime(CURRENT_DATETIME));
        $cr_time = date('H:i:s',strtotime(CURRENT_DATETIME));
        $end_date = date('Y-m-d', strtotime(CURRENT_DATETIME . ' +1 week'));

        $material_data = $this->SitefunctionIot->get_data_by_id("material_types","materialtype_id",$sku_id,"material_type")[0] ?? "";
        $material_name = !empty($material_data->material_type) ? $material_data->material_type : '';
        if(!empty($resource_id) && $material_name != ''){

            $modelQ = $this->db->query("SELECT * FROM tbl_mould_planning WHERE mould_name = '".$material_name."'  AND FIND_IN_SET('".$resource_id."',resource_ids)");
            $model_data = $modelQ->num_rows() > 0 ? $modelQ->row() : false;
            $mould_id = $model_data->mould_id ?? "";
        
            $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"company_id")[0] ?? "";
            $company_id = $location_data != "" ? $location_data->company_id : 0;

            $arg_array = array("model_id"=>$sku_id,"start_time"=>$cr_time,"start_date"=>$cr_date,"end_time"=>$cr_time,"end_date"=>$end_date,"company_id"=>$company_id);
            $total_plan_production = $this->SitefunctionIot->planProductionCalculation($arg_array);
            $plan_npa = $this->SitefunctionIot->planNPACalculation($arg_array);
            $insert_planning = array(
                "location_id" => $resource_id ? $resource_id : 0,
                "mould_id" => $sku_id,
                "shift_id" => 0,
                "plan_date" => $cr_date,
                "total_plan_production" => $total_plan_production,
                "start_time" => $cr_time,
                "start_date" => $cr_date,
                "end_time" => $cr_time,
                "end_date" => $end_date,
                "plan_npa" => $plan_npa,
                "plan_production_type" => "time",
                "production_status" => 1,
                "cron_status" => 0,
                "confidence" => 0.00,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->insertData("tbl_production_planning",$insert_planning);
        }
    }
    
    function insertFvFOptionQuestionAudit($array_arg){
        
        //@mitesh-saveasdraft
        $isDraft = isset($array_arg['isDraft'])?$array_arg['isDraft']:0; //@mitesh-saveasdraft
        $fvfMainAnsId = $array_arg['audit_id'];
        if(isset($array_arg['audit_id']->fvf_main_ans_id) && $array_arg['audit_id']->fvf_main_ans_id)
        {
            $fvfMainAnsId = $array_arg['audit_id']->fvf_main_ans_id;
        }
        //@mitesh-saveasdraft
                

        //@mitesh@02072025#HiddenQuestionDrillDown - Soft Delete the existing answers if found
        $existingRefAuditIds = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_opt_quest_audits",['fvf_main_ans_id'=>$fvfMainAnsId],"GROUP_CONCAT(fvf_main_op_quest_audit_id) as fvf_main_op_quest_audit_id_list");
        $existingRefAuditIds = $existingRefAuditIds->fvf_main_op_quest_audit_id_list;
        if($existingRefAuditIds)
        {
            $this->db->query("UPDATE form_via_form_main_opt_quest_audits SET deleted_at = '".CURRENT_DATETIME."' WHERE ref_fvf_main_op_quest_audit_id IN ($existingRefAuditIds)");
        }
        
        foreach ($array_arg['option_question_answer'] as $key => $value) {
            $insert_array = array(
                "user_id"=>$array_arg['user_id'],
                "fvf_main_ans_id"=>$fvfMainAnsId,//@mitesh-saveasdraft
                //"fvf_main_ans_id"=>$array_arg['audit_id'],//@mitesh-before_saveasdraft
                "opt_question_id"=>$value->opt_question_id,
                "opt_question_name"=>$value->opt_question_name,
                "answer_type"=>$value->answer_type,
                //"fvf_main_op_quest_answer"=>isset($value->fvf_main_op_quest_answer) && ($value->fvf_main_op_quest_answer == 0 || $value->fvf_main_op_quest_answer) ? $value->fvf_main_op_quest_answer : "",
                "fvf_main_op_quest_answer" => ($value->fvf_main_op_quest_answer !=='' && $value->fvf_main_op_quest_answer != null) ? $value->fvf_main_op_quest_answer : "",//@kiran@21102024 //@kiran@19112024 - null check added
                //"fvf_main_op_quest_answer_remark"=>$value->fvf_main_op_quest_answer_remark ?? "",
                "is_value"=>$value->is_value ? $value->is_value : NULL,
                "created_at"=>CURRENT_DATETIME
            );

            //Option question Material
            if($value->answer_type == "Material"){
                $array_mt = array("material_name"=>$value->fvf_main_op_quest_answer,"company_id"=>$array_arg['company_id']);
                $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_mt);
                if($material_data){
                    if($value->is_value){
                        $flag_material = $value->is_value_operation ?? 1;
                        $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$array_arg['user_id'],"flag"=>$flag_material);
                        $this->insertMaterialStock($material_stock);
                    }
                }
            }

            //@kiran@30012025#dropdownoptionquestionaudit - Feature - Hide Question option Id to be stored in DB Audits level - API
            $insert_array['ans_opt_question_id'] = $value->ans_opt_question_id ? $value->ans_opt_question_id : null;
            $insert_array['ans_opt_question_value'] = $value->ans_opt_question_value !=='' ? $value->ans_opt_question_value : null;
            $insert_array['fvf_main_op_quest_answer_remark'] = $value->answer_remark !=='' ? $value->answer_remark : null;//@mitesh@24072025#NextLevelHiddenQuestionRemark
            //end

            //$inserted_id = $this->Sitefunction->insertData("form_via_form_main_opt_quest_audits",$insert_array);//@mitesh@22072024 - before save as draft

            //@mitesh-saveasdraft    
            $insertAnswersFlag = true;

            if($value->fvf_main_op_quest_audit_id) //@mitesh@02072025#HiddenQuestionDrillDown - If fvf_main_op_quest_audit_id then check for that record and update if not found
            {
                $dataCheckArray  = array(
                    "user_id"=>$array_arg['user_id'],
                    "fvf_main_op_quest_audit_id"=>$value->fvf_main_op_quest_audit_id
                );
            }
            else //@mitesh@02072025#HiddenQuestionDrillDown - Existing code 
            {
                $dataCheckArray = array(
                    "user_id"=>$array_arg['user_id'],
                    "fvf_main_ans_id"=>$fvfMainAnsId,
                    "opt_question_id"=>$value->opt_question_id,
                );
            }

            $dataExist = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_opt_quest_audits",
                $dataCheckArray, //@mitesh@02072025#HiddenQuestionDrillDown - Provide array variable as created above
                "fvf_main_op_quest_audit_id");

            if($dataExist)
            {
                $insert_array['deleted_at'] = "0000-00-00 00:00:00"; //@mitesh@02072025#HiddenQuestionDrillDown - Update the deleted flag if record matched
                $insertAnswersFlag = false;
                $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$dataExist->fvf_main_op_quest_audit_id,$insert_array);
            }

            if($insertAnswersFlag)
            {
                $inserted_id = $this->Sitefunction->insertData("form_via_form_main_opt_quest_audits",$insert_array);
            }
            //@mitesh-saveasdraft

            // @mitesh@02072025#HiddenQuestionDrillDown
            if($dataExist || $insertAnswersFlag)
            {
                $refHiddenDrilldown = $this->getRefHiddenDrilldown($value->opt_question_id,$fvfMainAnsId);
                if($refHiddenDrilldown && $refHiddenDrilldown->fvf_main_op_quest_audit_id)
                {
                    $ref_fvf_main_op_quest_audit_id = $insertAnswersFlag?$inserted_id:($dataExist->fvf_main_op_quest_audit_id);
                    $updateData = [
                        'ref_fvf_main_op_quest_audit_id'=>$refHiddenDrilldown->fvf_main_op_quest_audit_id,
                        'fvf_main_ans_id'=>null, #Updating fvf_main_ans_id as null due to avoid report related changes, as it fetch all data related to fvf_main_ans_id, To get this ans id we can join on same table with PK =  fvf_main_op_quest_audit_id with ref_fvf_main_op_quest_audit_id
                    ];
                    $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$ref_fvf_main_op_quest_audit_id,$updateData);

                    /*
                    To get all record based on answer id use below query 

                    SELECT a.*
                    FROM form_via_form_main_opt_quest_audits a
                    LEFT JOIN form_via_form_main_opt_quest_audits b 
                        ON a.ref_fvf_main_op_quest_audit_id = b.fvf_main_op_quest_audit_id
                    WHERE a.fvf_main_ans_id = 1442737 OR b.fvf_main_ans_id = 1442737

                    */
                }
            }
            //end@mitesh@02072025#HiddenQuestionDrillDown
        }
    }

    //@mitesh@02072025#HiddenQuestionDrillDown
    public function getRefHiddenDrilldown($opt_question_id,$fvfMainAnsId)
    {
        $this->db->select('a.fvf_main_op_quest_audit_id');
        $this->db->from('form_via_form_main_fields_opt_questions f');
        $this->db->join('form_via_form_main_opt_quest_audits a', 'f.rel_opt_question_id = a.opt_question_id');
        $this->db->where('f.opt_question_id', $opt_question_id);
        $this->db->where('a.fvf_main_ans_id', $fvfMainAnsId);
        $query = $this->db->get();
        return $query->row(); // returns a single object
    }
    
    public function insertMaterialStock($array_arg){
        $data_insert = array(
            "user_id"=>$array_arg['user_id'],   
            "material_id"=>$array_arg['material_id'],
            "quantity"=>$array_arg['quantity'],
            "flag"=>$array_arg['flag'],
            "answer_id"=>$array_arg['answer_id'] ? $array_arg['answer_id'] : NULL,
            "audit_id"=>$array_arg['audit_id'] ? $array_arg['audit_id'] : NULL,
            "form_id"=>$array_arg['form_id'] ? $array_arg['form_id'] : NULL,
            "is_approved"=>$array_arg['is_approved'] == 2 ? 0 : 1,
            'created_at'=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("material_store",$data_insert);
    }

    //@kiran@01012025#auditimageclone
    private function copyClonnedAuditAssets($value,$arg){
        $cloneAuditAssets = $arg['cloneAuditAssets'];
        $referenceaudit_date = $arg['referenceaudit_date']; 
        // Find cloned image in reference audit
        if ($value->fvf_main_field_type == 'MultipleImage' && $value->answer) {
            $multilImageEx = array_filter(explode(',', $value->answer));
            $commonImage = array_intersect($cloneAuditAssets, $multilImageEx);
            if (!empty($commonImage)) {
                foreach ($commonImage as $imgcm) {
                    // Get old image path
                    $oldImagePath = $this->ImageUpload->getAnswerImagePath($imgcm, $referenceaudit_date);
                    
                    // Validate file extension
                    $imgcmEx = explode('.', $imgcm);
                    if (count($imgcmEx) < 2) {
                        continue; // Skip invalid files
                    }
    
                    // Create upload directory if not exists
                    $year = date('Y', strtotime(CURRENT_DATETIME));
                    $month = date('m', strtotime(CURRENT_DATETIME));
                    $upload_path = ANSWER_IMAGE_PATH . $year . '/' . $month . '/';
                    
                    if (!is_dir($upload_path)) :
                        mkdir($upload_path, DIR_WRITE_MODE, true);
                        $this->ImageUpload->createIndexHtml($upload_path);
                    endif;
    
                    // Generate new file name
                    $newFileName = strtotime(CURRENT_DATETIME) . random_int(10, 50) . '.' . $imgcmEx[1];
                    $newImagePath = $upload_path . $newFileName;
    
                    // Attempt to copy the file
                    if (!copy($oldImagePath, $newImagePath)) {
                        $value->answer = str_replace($imgcm, '', $value->answer);
                    }else{
                        // Replace the old image in answer with the new one
                        $value->answer = str_replace($imgcm, $newFileName, $value->answer);
                    }
                }
            }
        }
        if ($value->audit_temp_image) {
            $multilImageEx = array_filter(explode(',', $value->audit_temp_image));
            $commonImage = array_intersect($cloneAuditAssets, $multilImageEx);
            if (!empty($commonImage)) {
                foreach ($commonImage as $imgcm) {
                    // Get old image path
                    $oldImagePath = $this->ImageUpload->getAnswerImagePath($imgcm, $referenceaudit_date);
                    
                    // Validate file extension
                    $imgcmEx = explode('.', $imgcm);
                    if (count($imgcmEx) < 2) {
                        continue; // Skip invalid files
                    }
    
                    // Create upload directory if not exists
                    $year = date('Y', strtotime(CURRENT_DATETIME));
                    $month = date('m', strtotime(CURRENT_DATETIME));
                    $upload_path = ANSWER_IMAGE_PATH . $year . '/' . $month . '/';
                    
                    if (!is_dir($upload_path)) :
                        mkdir($upload_path, DIR_WRITE_MODE, true);
                        $this->ImageUpload->createIndexHtml($upload_path);
                    endif;
    
                    // Generate new file name
                    $newFileName = strtotime(CURRENT_DATETIME) . random_int(10, 50) . '.' . $imgcmEx[1];
                    $newImagePath = $upload_path . $newFileName;
    
                    // Attempt to copy the file
                    if (!copy($oldImagePath, $newImagePath)) {
                        $value->audit_temp_image = str_replace($imgcm, '', $value->audit_temp_image);
                    }else{
                        // Replace the old image in answer with the new one
                        $value->audit_temp_image = str_replace($imgcm, $newFileName, $value->audit_temp_image);
                    }
    
                }
            }
        }
        if ($value->fvf_main_field_type == 'Attachment' && $value->answer) {
            if(in_array($value->answer,$cloneAuditAssets)){
                $oldImagePath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/".$value->answer;
                // Validate file extension
                $answerExattach = explode('.', $value->answer);
                if (count($answerExattach) >= 2) {
                    // Generate new file name
                    $newFileName = strtotime(CURRENT_DATETIME) . random_int(10, 50) . '.' . $answerExattach[1];
                    $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answertype_attachment/";
                    $newImagePath = $upload_path . $newFileName;
                    // Attempt to copy the file
                    if (!copy($oldImagePath, $newImagePath)) {
                        $value->answer = '';
                    }else{
                        // Replace the old image in answer with the new one
                        $value->answer = $newFileName;
                    }
                }else{
                    $value->answer = $newFileName;
                }
            }
        }
    }
    
    public function auditBarcodeDetail_get()
    {
        $question_id = $this->input->get("question_id");
        $user_id = $this->input->get("user_id");
        $barcode_answer = $this->input->get("barcode_answer");
        $form_type = $this->input->get("form_type"); // mainform / subform
        
        if(!$question_id || !$user_id || !$barcode_answer || !$form_type)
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

        if($form_type == "mainform"){
            $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$question_id),"fvf_main_field_id,fvf_main_field_name,special_barcode_question_id,special_barcode_parameters");
        }

        if($form_type == "subform"){
            $question_data = $this->Sitefunction->fetchData("form_via_form_sub_fields",array("fvf_sub_field_id"=>$question_id),"fvf_sub_field_id,fvf_sub_field_name,special_barcode_question_id,special_barcode_parameters");
        }
        
        if(!$question_data){
            $status = "error";
            $message = "No record found-Question";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $array_arg = array("question_id"=>$question_id,"form_type"=>$form_type,"answer"=>$barcode_answer,"question_data"=>$question_data[0]);
        $barcode_data = $this->FormViaFormMainModel->getSpecialBarCodeDataApi($array_arg);

        if(count($barcode_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
            
        $status = "success";
        $message = "Barcode detail listed.";
        $techfiles = $barcode_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function questionInfoView_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_field_id = trim($this->input->get("fvf_main_field_id"));
        
        if(!$user_id || !$fvf_main_field_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = !empty($headers['Authorization'])?$headers['Authorization']:$headers['authorization'];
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

        $question_info_data = $this->FormViaFormMainModel->getQuestionInfoViewData(array("fvf_main_field_id"=>$fvf_main_field_id));

        if(!$question_info_data){
            $status = "error";
            $message = "No record found";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $question_info_data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    private function applyIdBackedAnswerOptionValue(&$updateAns, $fieldType, $optionId, $optionValue)
    {
        $idBackedTypes = array('User', 'Resource', 'Linked', 'Shift', 'Material');
        if (!in_array($fieldType, $idBackedTypes, true)) {
            return;
        }
        $optionId = trim((string) $optionId);
        if ($optionId === '' || $optionId === '0' || !ctype_digit($optionId)) {
            return;
        }
        $optionValue = trim((string) $optionValue);
        if ($optionValue !== '' && $optionValue !== '0' && ctype_digit($optionValue)) {
            return;
        }
        $updateAns['answer_option_value'] = $optionId;
    }

    //@mitesh@27072026#OptionIdValidation - Permit: 1 / 1,2 / 1,2,3 / 0 / NULL
    private function sanitizeMainFieldOptionId($optionId)
    {
        if ($optionId === null || $optionId === '') {
            return 0;
        }

        if (is_array($optionId) || is_object($optionId)) {
            return 0;
        }

        $optionId = str_replace(' ', '', trim((string)$optionId));

        if ($optionId === '' || $optionId === '0') {
            return 0;
        }

        return preg_match('/^\d+(,\d+)*$/', $optionId) ? $optionId : 0;
    }

    //@mitesh@22062026#RepeatSectionDraftDuplicate - Soft-delete stale active rows left when repeat-section submit inserted instead of updating draft (same audit/section/field/repeat index)
    private function softDeleteDuplicateAuditAnswers($fvf_main_audit_id, $fvf_section_id, $fvf_main_field_id, $section_repeat_id, $question_repeat_id, $keep_fvf_main_ans_id)
    {
        if (!$fvf_main_audit_id || !$fvf_section_id || !$fvf_main_field_id || !$keep_fvf_main_ans_id) {
            return;
        }

        $this->db->where('fvf_main_audit_id', $fvf_main_audit_id);
        $this->db->where('fvf_section_id', $fvf_section_id);
        $this->db->where('fvf_main_field_id', $fvf_main_field_id);
        $this->db->where('section_repeat_id', $section_repeat_id ? $section_repeat_id : 0);
        $this->db->where('question_repeat_id', $question_repeat_id ? $question_repeat_id : 0);
        $this->db->where('fvf_main_ans_id !=', $keep_fvf_main_ans_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->update('form_via_form_main_audit_answers', [
            'deleted_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME,
        ]);
    }

    //@mitesh@17092026#PhpFpmMaxInputVars - Restore fvf_main_field_name / fvf_main_field_type from form_via_form_main_fields when POST omitted them
    private function fillMissingMainFieldMetaFromDb($value)
    {
        if (empty($value) || empty($value->fvf_main_field_id)) {
            return;
        }

        $needsName = ($value->fvf_main_field_name === null || $value->fvf_main_field_name === '');
        $needsType = ($value->fvf_main_field_type === null || $value->fvf_main_field_type === '');
        if (!$needsName && !$needsType) {
            return;
        }

        $fieldRow = $this->Sitefunction->fetchDataSingleRow(
            'form_via_form_main_fields',
            array('fvf_main_field_id' => $value->fvf_main_field_id),
            'fvf_main_field_name,fvf_main_field_type'
        );
        if (!$fieldRow) {
            return;
        }

        if ($needsName && !empty($fieldRow->fvf_main_field_name)) {
            $value->fvf_main_field_name = $fieldRow->fvf_main_field_name;
        }
        if ($needsType && !empty($fieldRow->fvf_main_field_type)) {
            $value->fvf_main_field_type = $fieldRow->fvf_main_field_type;
        }
    }

}