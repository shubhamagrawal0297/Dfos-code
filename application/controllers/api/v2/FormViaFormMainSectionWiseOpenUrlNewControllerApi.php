<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormMainSectionWiseOpenUrlNewControllerApi extends REST_Controller {
 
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
            $value->section_audit_status = "Pending";
            $value->fvf_main_audit_id = "";
            if($fvf_main_audit_id){
                $status_data = $this->FormViaFormMainModel->checkFvfSectionAudited($value->fvf_section_id,$fvf_main_audit_id);
                $value->section_audit_status = $status_data ? "Completed" : "Pending";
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
        $is_clone_icon = trim($this->input->get("is_clone_icon"));              //echo "<pre>"; print_r($_GET); die;
        

        //$array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_id"=>$fvf_section_id); 
        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id); 
        $sectionlist_data = $this->FormViaFormMainModel->getMainFormSectionListApi($array_arg);    //print_r($this->db->last_query()); die;
        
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
            
            $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_id"=>$value_section->fvf_section_id);
            $fielslist_data = $this->FormViaFormMainModel->getMainFormFieldsListSectionWiseApi($array_arg); 
            $fieldslist_ar = array();

            if($fielslist_data){

                foreach ($fielslist_data as $key => $value) {
                    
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

                    if($value->fvf_main_field_type == "Linked" && $value->linked_question_id && $value->linked_range_type){
                        $array_arg = array("linked_question_id"=>$value->linked_question_id,"linked_range_type"=>$value->linked_range_type);
                        $linked_answers = $this->FormViaFormMainModel->getLinkedQuestionAnswers($array_arg);
                        $field_options = $linked_answers;
                    }

                    if($value->fvf_main_field_image){
                        $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_image/".$value->fvf_main_field_image;
                        $value->fvf_main_field_image = file_exists($image_url) ?  site_url().$image_url : "";
                    }
                    // for video reference #vipin24May2023
                    if($value->fvf_main_field_video){
                        $video_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/question_video/".$value->fvf_main_field_video;
                        $value->fvf_main_field_video = file_exists($video_url) ?  site_url().$video_url : "";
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
                                    $value_oqo->answer_object_hide = $this->Sitefunction->fetchData("form_via_form_main_opt_quest_audits",$arg_clone_option,"fvf_main_op_quest_answer as answer,is_value,'' as answer_type_image_url")[0] ?? (object)array();
                                    if($value_oqo->answer_type == 'Image' && $value_oqo->answer_object_hide->answer){
                                        $path = site_url()."uploads/form_via_form/answer_images/";
                                        $value_oqo->answer_object_hide->answer_type_image_url = $path.$value_oqo->answer_object_hide->answer;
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

                        $value_aop->option_questions = $op_questions_ar;
                        $field_options_ar[] = $value_aop;
                    }

                    /* Workflow code */
                    $value->workflow_type = "0";
                    $value->workflow_userids = "";
                    $value->task_responsibility_name_workflow = "";
                    $value->task_target_date_workflow = "";
                    $value->workflow_users = array();

                    if($formdata && $formdata->is_fvfmain_workflow ==1 && $formdata->fvfmain_workflow_users){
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
                    }
                    /* end */
                    
                    $value->field_options = $field_options_ar ? $field_options_ar : array();
                    
                    $value->fvf_main_field_nc_name = $value->fvf_main_field_nc_name ? $value->fvf_main_field_nc_name : "NC";

                    $nc_count = $value->is_nc_flag ? $nc_count + 1 : $nc_count;

                    /* RNC-Check Last NC Closed*/
                    if($value->is_rnc){
                        $lastncdata = $this->FormViaFormMainModel->checkLastNCclosed($value->fvf_main_field_id);
                        if($lastncdata && $lastncdata->task_status == 1){
                            $value->is_rnc = 0;
                        }
                    }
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
                    
                    $fieldslist_ar[] = $value;
                }
                
                $value_section->question_data = $fieldslist_ar;
                
                $data[] = $value_section;
            }
        }
        
        $fetchNcTypes = $this->FormViaFormMainModel->getFormViaFormNcTypes(array("fvf_main_form_id"=>$fvf_main_form_id));
        $other_data = (object) array("fvf_main_form_id"=>$fvf_main_form_id,"is_signature"=>$formdata->is_signature,"fvf_main_form_name"=>$formdata->fvf_main_form_name,"is_section_wise_audit"=>$formdata->is_section_wise_audit,"is_hide_submit_btn"=>$formdata->is_hide_submit_btn,"is_defaultans_accept"=>$formdata->is_defaultans_accept, "nc_types" => $fetchNcTypes);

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

        $other_data->is_fvf_main_site = "0";
        $other_data->is_fvf_main_plant = "0";
        $other_data->is_fvf_main_area = "0";
        $other_data->is_fvf_main_resource = "0";
        $other_data->is_fvf_main_subresource = "0";
        $other_data->is_fvf_main_proxydate = "0";
        if(!$fvf_main_audit_id || $is_clone_icon){
            $other_data->is_fvf_main_site = $formdata->is_fvf_main_site;
            $other_data->is_fvf_main_plant = $formdata->is_fvf_main_plant;
            $other_data->is_fvf_main_area = $formdata->is_fvf_main_area;
            $other_data->is_fvf_main_resource = $formdata->is_fvf_main_resource;
            $other_data->is_fvf_main_subresource = $formdata->is_fvf_main_subresource;
            $other_data->is_fvf_main_proxydate = $formdata->is_fvf_main_proxydate;
        }
        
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
        $other_data->fvf_main_proxydate_question = $formdata->fvf_main_proxydate_question ? $formdata->fvf_main_proxydate_question : "";
        $other_data->fvf_main_subresources = array();
        $other_data->fvf_main_subresource_question = $formdata->fvf_main_subresource_question ? $formdata->fvf_main_subresource_question : "";
        if($formdata->is_fvf_main_subresource && $formdata->fvf_main_subresources && !$formdata->is_fvf_main_resource){
            $exp_subresource = explode(',',$formdata->fvf_main_subresources);
            $subresouces_data = $this->FormViaFormMainModel->getFormSubResourceListApi($exp_subresource);
            $other_data->fvf_main_subresources = $subresouces_data;
        }
        /* End */

        $other_data->is_single_nc = $nc_count == 1 && !$formdata->is_section_wise_audit ? 1 : 0; // Alert msg display while api submit in app for remainder to mark nc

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

        /* Clone Audit */
        if($is_clone_icon && $fvf_main_audit_id){
            $other_data->audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"site_id,plant_id,area_id,resource_id,resource_question,fvf_main_audit_id,subresource_id,subresource_question,proxy_date,proxydate_question")[0] ?? (object)array();
        }
        /* end */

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
    
    //Not used
    public function mainformInsertSectionWise_post(){

        $user_id = trim($this->input->post("user_id"));
        $module_id = trim($this->input->post("module_id"));
        $fvf_main_form_id = trim($this->input->post("fvf_main_form_id"));
        $form_answer_json = trim($this->input->post("form_answer_json"));

        $site_id = trim($this->input->post("site_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $area_id = trim($this->input->post("area_id"));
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
        $proxy_date = trim($this->input->post("proxy_date"));
        
        if(!$user_id || !$fvf_main_form_id || !$form_answer_json)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
         //09062025@uditprajapati code added for  Authorization and authorization
             $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  (object) array();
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

        /* Check Material QTY */
        $form_answer_array = json_decode($form_answer_json);
        foreach ($form_answer_array as $key => $value) {

            if($value->fvf_main_field_type == "Material"){
                $array_arg = array("material_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                if($material_data){
                    $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
                    if($value->is_value > $available_qty){
                        $is_not_qty = 1;
                    }
                }
            }

            $hide_question_ar = $value->option_question_answer;
            if($hide_question_ar && !$is_not_qty){
                foreach($hide_question_ar as $key_h => $value_hide){
                    if($value_hide->answer_type == "Material"){
                        $array_arg = array("material_name"=>$value_hide->fvf_main_op_quest_answer,"company_id"=>$decodedToken->company_id);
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

            if($is_not_qty){
                $status = "error";
                $message = "Selected material is out of stock. So you are not allowed to proceed for this audit. ";
                $techfiles = (object) array();
                $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
            }
        }
        /* End */

        $auditor_signature = '';
        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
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

        if(!$fvf_schedule_id && !$fvf_main_audit_id){
            $this->load->model("FormViaFormScheduleModel");
            $array_scheck = array("fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"date"=>date("Y-m-d"));
            $schedule_data = $this->FormViaFormScheduleModel->checkAnyScheduleExitsForUserApi($array_scheck);
            if($schedule_data){
                $fvf_schedule_id = $schedule_data->fvf_schedule_id;
            }
        }
        
        if(!$fvf_main_audit_id){

            if($area_id){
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
                "site_id"=>$site_id ? $site_id : 0,
                "plant_id"=>$plant_id ? $plant_id : 0,
                "area_id"=>$area_id ? $area_id : 0,
                "resource_id"=>$resource_id ? $resource_id : 0,
                "resource_question"=>$resource_question ? $resource_question : NULL,
                "auditor_signature"=>$auditor_signature,
                "fvf_schedule_id"=>$fvf_schedule_id,
                "is_draft_save"=>$fvf_section_id ? 1 : 0,
                "form_resource"=>$form_resource ? $form_resource : null,
                "form_material"=>$form_material ? $form_material : null,
                "fvf_qrcode_id"=>$fvf_qrcode_id ? $fvf_qrcode_id : null,
                "alarm_notification_id"=>$alarm_notification_id ?? null,
                "alarm_type"=>$alarm_type ?? null,
                "subresource_question"=>$subresource_question ?? null,
                "subresource_id"=>$subresource_id ? $subresource_id : 0,
                "proxydate_question"=>$proxydate_question ?? null,
                "proxy_date"=>$proxy_date ? $proxy_date.date(' H:i:s') : CURRENT_DATETIME,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );
            $fvf_main_audit_id = $this->Sitefunction->insertData("form_via_form_main_audits",$insert_audit);
        }

        if(!$fvf_main_audit_id){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $send_report_ids = "";
        
        foreach ($form_answer_array as $key => $value) {

            if($value->answer || $value->fvf_main_field_type == "no_answer_type" || $value->answer == 0 || $value->fvf_main_field_type == "Attachment" || $value->fvf_main_field_type == "SpecialBarcode"){

                $insert_ar = array(
                    "user_id"=>$user_id,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_main_audit_id"=>$fvf_main_audit_id,
                    "fvf_main_field_id"=>$value->fvf_main_field_id,
                    "fvf_main_field_name"=>$value->fvf_main_field_name,
                    "fvf_main_field_type"=>$value->fvf_main_field_type,
                    "answer"=>(($value->answer || $value->answer == 0) && $value->answer !=NULL) ? $value->answer : "",
                    "answer_image"=>isset($value->audit_temp_image) && $value->audit_temp_image ? $value->audit_temp_image : "",
                    "answer_remark"=>isset($value->answer_remark) && $value->answer_remark ? $value->answer_remark : "",
                    "fvf_main_field_option_id"=>isset($value->fvf_main_field_option_id) && $value->fvf_main_field_option_id ? $value->fvf_main_field_option_id : 0,
                    "is_nc_marked"=>isset($value->is_nc_marked) && $value->is_nc_marked ? 1 : 0,
                    "nc_remark"=>isset($value->nc_remark) ? $value->nc_remark : "",
                    "fvf_section_id"=>$value->fvf_section_id ? $value->fvf_section_id : 0,
                    "fvf_section_name"=>$value->fvf_section_name,
                    "is_value"=>isset($value->is_value) ? $value->is_value : NULL,
                    "is_rnc"=>$value->is_rnc ?? 0,
                    "is_improvement"=>$value->is_improvement ?? 0,
                    "answer_number_value"=>$value->answer_number_value ?? null,
                    "created_at"=>CURRENT_DATETIME,
                );
                
                if($value->fvf_main_field_type == "Dropdown" || $value->fvf_main_field_type == "Radio" || $value->fvf_main_field_type == "Checkbox") 
                {
                    $array_op = array("fvf_main_field_id"=>$value->fvf_main_field_id,"field_answer"=>$value->answer);
                    $option_data = $this->FormViaFormMainModel->getAnsOptionId($array_op);
                    if($option_data && $option_data->optionids){
                        $insert_ar['fvf_main_field_option_id'] = $option_data->optionids;
                        $send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                    }
                }

                if($value->fvf_main_field_type == "Resource"){
                    $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $resource_data = $this->FormViaFormMainModel->getResourceIdFromName($array_arg);
                    if($resource_data){
                        $insert_ar['location_id'] = $resource_data->location_id;
                        $insert_ar['fvf_main_field_option_id'] = $resource_data->location_id;
                    }
                }

                if($value->fvf_main_field_type == "Material"){
                    $array_arg = array("material_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                    if($material_data){
                        $insert_ar['fvf_main_field_option_id'] = $material_data->material_id;
                        if($value->is_value){
                            $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$user_id,"flag"=>2);
                            $material_stock['open_url_status'] = 1;
                            $this->insertMaterialStock($material_stock);
                        }
                    }
                }

                if($value->fvf_main_field_type == "User"){
                    $array_arg = array("username"=>$value->answer,"company_id"=>$decodedToken->company_id);
                    $userdata = $this->FormViaFormMainModel->getUserIdFromName($array_arg);
                    if($userdata){
                        $insert_ar['fvf_main_field_option_id'] = $userdata->user_id;
                    }
                }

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

                    $task_users = $value->task_responsibility_id;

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

                    /*//@kiran@17082023 $array_assign = (object) array("user_id"=>$user_id,"assignedUsers"=>$task_users,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                    $this->FormViaFormMainModel->sendNotificationToAssignUsers($array_assign);*/
                }
                
                $audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);

                if($audited_id && isset($value->option_question_answer) && $value->option_question_answer){
                    $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$audited_id,"user_id"=>$user_id,"company_id"=>$decodedToken->company_id);
                    $this->insertFvFOptionQuestionAudit($insert_arg);
                }
            }
        }
        
        $array_arg = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id);
        //$this->FormViaFormMainModel->sendMainNotificationToSubFormUsers($array_arg);

       /* if($send_report_ids){
            $this->load->model('FormViaFormMailFlowModel');
            $array_arg = array("report_usersids"=>$send_report_ids,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
            $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($array_arg);
        }*/

        $is_final_audited = 0; //Check is audited or not

        //Check section count
        if($fvf_section_id){
            $array_arg_sec = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id);
            $count_check = $this->FormViaFormMainModel->checkAuditedSections($array_arg_sec);
            if(!$count_check){
                $update_draft = array("is_draft_save"=>0,"updated_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$update_draft);
                $is_final_audited = 1;
            }
        }else{
            $is_final_audited = 1;
        }

        if($is_final_audited){

            $array_ntap = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
            //$this->FormViaFormMainModel->sendNotificationToMainFormApproversMonitors($array_ntap);

            //Area level Report mail flow
            /*if($area_id){
                $this->load->model('FormViaFormMailFlowModel');
                $array_arg_area = array("form_id"=>$fvf_main_form_id,"form_type"=>"main","area_id"=>$area_id);
                $is_mailflow = $this->Sitefunction->fetchData("form_via_form_reportflow_area",$array_arg_area);
                if ($is_mailflow && $is_mailflow[0]->user_ids) {
                    $report_usersids = $is_mailflow[0]->user_ids;
                    $array_arg = array("report_usersids"=>$report_usersids,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                    $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($array_arg);
                }
            }*/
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
        
        $status = "success";
        $message = "Audited successfully.";
        $techfiles = (object) array("fvf_main_audit_id"=>(string)$fvf_main_audit_id,"is_final_audited"=>$is_final_audited);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function mainformInsertRepeatSection_post(){
        

        $user_id = trim($this->input->post("user_id"));
        $module_id = trim($this->input->post("module_id"));
        $fvf_main_form_id = trim($this->input->post("fvf_main_form_id"));
        $form_answer_json = trim($this->input->post("form_answer_json"));

        $site_id = trim($this->input->post("site_id"));
        $plant_id = trim($this->input->post("plant_id"));
        $area_id = trim($this->input->post("area_id"));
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
        $proxy_date = trim($this->input->post("proxy_date"));

        $audit_duration = trim($this->input->post("audit_duration"));

        $form_unique_number = trim($this->input->post("form_unique_number"));

        $nc_id = trim($this->input->post('nc_id'));
        
        if(!$user_id || !$fvf_main_form_id || !$form_answer_json)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = (object) array();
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
        foreach ($form_answer_array as $key_s => $value_section) {
            $question_array = $value_section->question_array;
            foreach ($question_array as $key_q => $value_question) {
                foreach ($value_question as $key_qvalue => $value) {

                    if($value->fvf_main_field_type == "Material" && $value->is_value){
                        
                        $array_arg = array("material_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                        $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                        $field_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$value->fvf_main_field_id),"is_value_operation,is_value,is_value_approval")[0] ?? "";
                        $form_answer_array[$key_s]->question_array[$key_q][$key_qvalue]->is_value_operation = $field_data->is_value_operation;
                        $form_answer_array[$key_s]->question_array[$key_q][$key_qvalue]->is_value_approval = $field_data->is_value_approval;
                        if($material_data){
                            //Static condition check for jorrs company
                            $material_data->form_id = $fvf_main_form_id;
                            if(in_array($fvf_main_form_id,[2237,2238,2251,2239,2285,2638])):
                                $available_qty = $this->MaterialModel->getMaterialAvalQtyJorrsStaticApi($material_data);
                                if($value->is_value > $available_qty && ( strval($value->is_value) != strval($available_qty) ) ):
                                    $is_not_qty = 1;
                                endif;
                            else:
                                if($field_data->is_value_operation == 1):
                                    $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
                                    if($value->is_value > $available_qty && ( strval($value->is_value) != strval($available_qty) ) ):
                                        $is_not_qty = 1;
                                    endif;
                                endif;
                            endif;
                        }
                    }
                    
                    $hide_question_ar = $value->option_question_answer;
                    if($hide_question_ar && !$is_not_qty){
                        foreach($hide_question_ar as $key_h => $value_hide){
                            if($value_hide->answer_type == "Material"){
                                
                                $array_arg = array("material_name"=>$value_hide->fvf_main_op_quest_answer,"company_id"=>$decodedToken->company_id);
                                $material_data = $this->FormViaFormMainModel->getMaterialIdFromName($array_arg);
                                $hide_field_data = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions",array("opt_question_id"=>$value_hide->opt_question_id),"is_value_operation,is_value")[0] ?? "";
                                $form_answer_array[$key_s]->question_array[$key_q][$key_qvalue]->option_question_answer[$key_h]->is_value_operation = $hide_field_data->is_value_operation;

                                if($material_data && $hide_field_data->is_value_operation == 1){
                                    $available_qty = $this->MaterialModel->getMaterialAvalQtyApi($material_data);
                                    if($value_hide->is_value > $available_qty){
                                        $is_not_qty = 1;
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
            }
        }
        /* End */

        $auditor_signature = '';
        if($_FILES['auditor_signature'] && $_FILES['auditor_signature']['tmp_name']){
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

        if(!$fvf_schedule_id && !$fvf_main_audit_id){
            $this->load->model("FormViaFormScheduleModel");
            $array_scheck = array("fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"date"=>date("Y-m-d"),"area_id"=>$area_id,"resource_id"=>$resource_id,"subresource_id"=>$subresource_id);
            $schedule_data = $this->FormViaFormScheduleModel->checkAnyScheduleExitsForUserApi($array_scheck);
            if($schedule_data){
                $fvf_schedule_id = $schedule_data->fvf_schedule_id;
            }
        }

        if($fvf_main_audit_id && $audit_duration):
            $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$fvf_main_audit_id),"audit_duration")[0] ?? "";
            if($audit_data->audit_duration):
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
                "site_id"=>$site_id ? $site_id : 0,
                "plant_id"=>$plant_id ? $plant_id : 0,
                "area_id"=>$area_id ? $area_id : 0,
                "resource_id"=>$resource_id ? $resource_id : 0,
                "resource_question"=>$resource_question ? $resource_question : NULL,
                "auditor_signature"=>$auditor_signature,
                "fvf_schedule_id"=>$fvf_schedule_id,
                "is_draft_save"=>$fvf_section_id ? 1 : 0,
                "form_resource"=>$form_resource ? $form_resource : null,
                "form_material"=>$form_material ? $form_material : null,
                "fvf_qrcode_id"=>$fvf_qrcode_id ? $fvf_qrcode_id : null,
                "alarm_notification_id"=>$alarm_notification_id ?? null,
                "alarm_type"=>$alarm_type ?? null,
                "subresource_question"=>$subresource_question ?? null,
                "subresource_id"=>$subresource_id ? $subresource_id : 0,
                "proxydate_question"=>$proxydate_question ?? null,
                "proxy_date"=>$proxy_date ? $proxy_date.date(' H:i:s') : CURRENT_DATETIME,
                "audit_duration"=>$audit_duration ? gmdate("H:i:s", $audit_duration) : NULL,
                "form_unique_number"=>$form_unique_number ?? null,
                "created_at"=>CURRENT_DATETIME,
                "updated_at"=>CURRENT_DATETIME
            );

            //NC form
            if($nc_id):
                $insert_audit['nc_id'] = $nc_id;
                $insert_audit['fvf_schedule_id'] = 0;
            endif;
            //end
  



            $insert_audit['open_url_status'] = 1;
            $fvf_main_audit_id = $this->Sitefunction->insertData("form_via_form_main_audits",$insert_audit);
        }

        if(!$fvf_main_audit_id){
            $status = "error";
            $message = "Something went wrong.";
            $techfiles = (object) array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $send_report_ids = "";
        
        foreach ($form_answer_array as $key_s => $value_section) {

            $fvf_section_id = $value_section->fvf_section_id;
            $fvf_section_name = $value_section->fvf_section_name;
            $question_array = $value_section->question_array;

            foreach ($question_array as $key_q => $value_question) {
                
                $section_repeat_id = $key_q;

                foreach ($value_question as $key_qvalue => $value) {

                    if(!$value->answer && $value->answer != 0):
                        $is_continue = 1;
                        if(in_array($value->fvf_main_field_type,["no_answer_type","SpecialBarcode","Attachment"])) $is_continue = null;
                        if($value->is_na) $is_continue = null;
                        if($is_continue) continue;
                    endif;
                    if($value->is_na):
                        $value->answer = "";
                    endif;

                    if($value->fvf_main_field_type == 'MultipleImage' && $value->answer):
                        $value->answer = implode(',',array_filter(explode(',',$value->answer)));
                    endif;
                    if($value->audit_temp_image):
                        $value->audit_temp_image = implode(',',array_filter(explode(',',$value->audit_temp_image)));
                    endif;
                    
                    $insert_ar = array(
                        "user_id"=>$user_id,
                        "fvf_main_form_id"=>$fvf_main_form_id,
                        "fvf_main_audit_id"=>$fvf_main_audit_id,
                        "fvf_main_field_id"=>$value->fvf_main_field_id,
                        "fvf_main_field_name"=>$value->fvf_main_field_name,
                        "fvf_main_field_type"=>$value->fvf_main_field_type,
                        "answer"=>(($value->answer || $value->answer == 0) && $value->answer !=NULL) ? $value->answer : "",
                        "answer_image"=>isset($value->audit_temp_image) && $value->audit_temp_image ? $value->audit_temp_image : "",
                        "answer_remark"=>isset($value->answer_remark) && $value->answer_remark ? $value->answer_remark : "",
                        "fvf_main_field_option_id"=>isset($value->fvf_main_field_option_id) && $value->fvf_main_field_option_id ? $value->fvf_main_field_option_id : 0,
                        "is_nc_marked"=>isset($value->is_nc_marked) && $value->is_nc_marked ? 1 : 0,
                        "nc_remark"=>isset($value->nc_remark) ? $value->nc_remark : "",
                        "fvf_section_id"=>$fvf_section_id ? $fvf_section_id : 0,
                        "fvf_section_name"=>$fvf_section_name ? $fvf_section_name : "",
                        "is_value"=>isset($value->is_value) ? $value->is_value : NULL,
                        "section_repeat_id"=>$section_repeat_id,
                        "is_rnc"=>$value->is_rnc ?? 0,
                        "is_improvement"=>$value->is_improvement ?? 0,
                        "answer_number_value"=>$value->answer_number_value ?? null,
                        "is_na"=>$value->is_na ? 'NA' : null,
                        "created_at"=>CURRENT_DATETIME,
                    );

                    if(in_array($value->fvf_main_field_type,['Dropdown','Radio','Checkbox'])):
                        $array_op = array("fvf_main_field_id"=>$value->fvf_main_field_id,"field_answer"=>$value->answer);
                        $option_data = $this->FormViaFormMainModel->getAnsOptionId($array_op);
                        if($option_data && $option_data->optionids):
                            $insert_ar['fvf_main_field_option_id'] = $option_data->optionids;
                            $insert_ar['answer_option_value'] = $option_data->fvf_main_field_option_value;
                            //$send_report_ids = $option_data->report_usersids ? $option_data->report_usersids : $send_report_ids;
                        endif;
                    endif;

                    if($value->fvf_main_field_type == "Resource"){
                        $array_arg = array("location_name"=>$value->answer,"company_id"=>$decodedToken->company_id);
                        $resource_data = $this->FormViaFormMainModel->getResourceIdFromName($array_arg);
                        if($resource_data){
                            $insert_ar['location_id'] = $resource_data->location_id;
                            $insert_ar['fvf_main_field_option_id'] = $resource_data->location_id;
                        }
                    }
                    
                    $is_material_qty_add = 0;
                    if($value->fvf_main_field_type == "Material"){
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
                    
                    if($value->fvf_main_field_type == "User"){
                        $array_arg = array("username"=>$value->answer,"company_id"=>$decodedToken->company_id);
                        $userdata = $this->FormViaFormMainModel->getUserIdFromName($array_arg);
                        if($userdata){
                            $insert_ar['fvf_main_field_option_id'] = $userdata->user_id;
                        }
                    }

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

                        $task_users = $value->task_responsibility_id;
                        
                        //Workflow type and user insert
                        if(isset($value->workflow_type) && $value->workflow_type){ 
                            $insert_ar['workflow_type'] = $value->workflow_type;
                            $insert_ar['workflow_userids'] = $value->workflow_userids;
                            if($value->workflow_type==3){
                                $insert_ar['workflow_userids'] = $value->task_responsibility_id;
                            }
                            $task_users = $insert_ar['workflow_userids'];
                        }
                        
                        $array_assign = (object) array("user_id"=>$user_id,"assignedUsers"=>$task_users,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"module_id"=>$module_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                        $this->FormViaFormMainModel->sendNotificationToAssignUsers($array_assign);
                    }
                    
                    $insert_ar['open_url_status'] = 1;
                    $audited_id = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insert_ar);
                    
                    if($is_material_qty_add):
                        $flag_material = $value->is_value_operation ?? 1;
                        $material_stock = array("material_id"=>$material_data->material_id,"quantity"=>$value->is_value,"user_id"=>$user_id,"flag"=>$flag_material,"answer_id"=>$audited_id);
                        if($value->is_value_approval):
                            $material_stock['is_approved'] = 2; // Not approved
                        endif;
                        $this->insertMaterialStock($material_stock);
                    endif;

                    if($audited_id && isset($value->option_question_answer) && $value->option_question_answer){
                        $insert_arg = array("option_question_answer"=>$value->option_question_answer,"audit_id"=>$audited_id,"user_id"=>$user_id,"company_id"=>$decodedToken->company_id);
                        $this->insertFvFOptionQuestionAudit($insert_arg);
                    }
                }
            }
        }
        
        //$array_arg = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id);
        //$this->FormViaFormMainModel->sendMainNotificationToSubFormUsers($array_arg);

        /*if($send_report_ids){
            $this->load->model('FormViaFormMailFlowModel');
            $array_arg = array("report_usersids"=>$send_report_ids,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
            $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($array_arg);
        }*/

        $is_final_audited = 0; //Check is audited or not

        //Check section count
        if($fvf_section_id){
            $array_arg_sec = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id);
            $count_check = $this->FormViaFormMainModel->checkAuditedSections($array_arg_sec);
            if(!$count_check){
                $update_draft = array("is_draft_save"=>0,"updated_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$update_draft);
                $is_final_audited = 1;
            }
            $next_section_id = $this->FormViaFormMainModel->sectionWiseNextSectionId($fvf_main_audit_id,$fvf_main_form_id);
        }else{
            $is_final_audited = 1;
        }

        if($is_final_audited){
            
            //$array_ntap = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"name"=>$decodedToken->firstname." ".$decodedToken->lastname);
            //$this->FormViaFormMainModel->sendNotificationToMainFormApproversMonitors($array_ntap);

            //Area level Report mail flow
            /*if($area_id){
                $this->load->model('FormViaFormMailFlowModel');
                $array_arg_area = array("form_id"=>$fvf_main_form_id,"form_type"=>"main","area_id"=>$area_id);
                $is_mailflow = $this->Sitefunction->fetchData("form_via_form_reportflow_area",$array_arg_area);
                if ($is_mailflow && $is_mailflow[0]->user_ids) {
                    $report_usersids = $is_mailflow[0]->user_ids;
                    $array_arg = array("report_usersids"=>$report_usersids,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                    $this->FormViaFormMailFlowModel->sendReportToMailFlowUser($array_arg);
                }
            }*/
            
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
                "task_completion_date"=>CURRENT_DATETIME,
                "task_status"=>2,
                "task_submitted_date"=>CURRENT_DATETIME,
                "task_completion_at"=>CURRENT_DATETIME
            );
            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$nc_id,$update_nc);

            $auditIdQueue = $this->Sitefunction->getAuditId($nc_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v2/FormViaFormMainSectionWiseOpenUrlNewControllerApi.php > mainformInsertRepeatSection_post > For NC ID');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        endif;
        // end

        //@mitesh@16122025#ProcessQueueForFvfCombined
        $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id, 'application/controllers/api/v2/FormViaFormMainSectionWiseOpenUrlNewControllerApi.php > mainformInsertRepeatSection_post > For Main Audit');
        //end@mitesh@16122025#ProcessQueueForFvfCombined

        $status = "success";
        $message = "Audited successfully.";
        $techfiles = (object) array("fvf_main_audit_id"=>(string)$fvf_main_audit_id,"is_final_audited"=>$is_final_audited,"next_section_id"=>$next_section_id ?? 0);
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
    
    function insertFvFOptionQuestionAudit($array_arg){
        //"option_question_answer":[{"opt_question_id":8,"opt_question_name":"Test","answer_type":"Radio","fvf_main_op_quest_answer":"yes","fvf_main_op_quest_answer_remark":"test remark","is_value":"4"}]
        foreach ($array_arg['option_question_answer'] as $key => $value) {
            $insert_array = array(
                "user_id"=>$array_arg['user_id'],
                "fvf_main_ans_id"=>$array_arg['audit_id'],
                "opt_question_id"=>$value->opt_question_id,
                "opt_question_name"=>$value->opt_question_name,
                "answer_type"=>$value->answer_type,
                "fvf_main_op_quest_answer"=>($value->fvf_main_op_quest_answer == 0 || $value->fvf_main_op_quest_answer) ? $value->fvf_main_op_quest_answer : "",
                "fvf_main_op_quest_answer_remark"=>$value->fvf_main_op_quest_answer_remark ?? "",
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
            $inserted_id = $this->Sitefunction->insertData("form_via_form_main_opt_quest_audits",$insert_array);
        }
    }
    
    public function insertMaterialStock($array_arg){
        $data_insert = array(
            "user_id"=>$array_arg['user_id'],   
            "material_id"=>$array_arg['material_id'],
            "quantity"=>$array_arg['quantity'],
            "flag"=>$array_arg['flag'],
            "answer_id"=>$array_arg['answer_id'] ? $array_arg['answer_id'] : NULL,
            "is_approved"=>$array_arg['is_approved'] == 2 ? 0 : 1,
            'created_at'=>CURRENT_DATETIME
        );
        $this->Sitefunction->insertData("material_store",$data_insert);
    }
    
    public function mainFormAuditDetailNewRepeat_get()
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
        
        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id);
        $sections_list = $this->FormViaFormMainModel->getMainAuditedSections($array_arg);

        if(count($sections_list) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $approve_data = array();

        $approve_detail = $this->Sitefunction->getIdWiseData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id);
        
        $form_data = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$approve_detail->fvf_main_form_id);

        if($approve_detail){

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

        /*$auditdata = array();
        foreach ($auditdetail as $key => $value) {
            $value->answer_image = $value->answer_image ?  site_url()."uploads/form_via_form/answer_images/".$value->answer_image : "";
            $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id);
            $value->option_audit = $option_audit;
            $auditdata[] = $value;
        }*/

        $auditdata = array();
        foreach ($sections_list as $key => $value_section) {
            $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_section_id"=>$value_section->fvf_section_id);
            $audit_data = $this->FormViaFormMainModel->getMainAuditedSectionQuestions($array_arg);
            $audited_questions = array();
            foreach ($audit_data as $keyA => $value) {
                $value->answer_image = $value->answer_image ?  site_url()."uploads/form_via_form/answer_images/".$value->answer_image : "";
                $option_audit = $this->FormViaFormMainModel->getFvFOptionAuditListApi($value->fvf_main_ans_id);
                $value->option_audit = $option_audit;
                $audited_questions[] = $value;
            }
            $value_section->audited_questions = $audited_questions; 
            $auditdata[] = $value_section;
        }

        $array_arg = array("fvf_main_audit_id"=>$fvf_main_audit_id);
        $task_data = $this->FormViaFormMainModel->getTaskListApi($array_arg);

        $task_detail = array();
        foreach ($task_data as $key => $value) {
            $value->is_task_submit = 0;
            $value->is_task_accept_btn = 0;
            $workflow_userids_ex = $value->workflow_userids ? explode(',', $value->workflow_userids) : array();
            if(($value->task_responsibility_id == $user_id || in_array($user_id,$workflow_userids_ex)) && $value->task_status !=2){
                $value->is_task_submit = 1;
            }
            if($value->workflow_userids && $value->workflow_type && $value->task_status !=2){
                $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);
                if(!$value->task_responsibility_id && count($workflow_userids_ex) > 1 && $value->is_task_submit){
                    $value->is_task_accept_btn = 1;
                    $value->is_task_submit = 0;
                }
            }
            if($value->task_responsibility_id && $value->task_responsibility_id != $user_id){
                $value->is_task_submit = 0;
            }

            if($value->task_completion_image){
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/task_images/".$value->task_completion_image;
                $value->task_completion_image = file_exists($image_url) ?  site_url().$image_url : "";
            }
            
            $question_data = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$value->question_id);
            $value->is_task_completion_image_required = $question_data ? $question_data->is_task_completion_image_required : "1";
            $value->is_dynamic_completion_date = $question_data ? $question_data->is_dynamic_completion_date : "0";

            $task_detail[] = $value;
        }

        $is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($fvf_main_audit_id);
        $is_approve_tab = !$form_data->approver_users ? 0 : 1;
        $fvf_main_form_name = $form_data ? $form_data->fvf_main_form_name : "";
        $module_id = $form_data ? $form_data->module_id : "";
        $fvf_main_form_id = $form_data ? $form_data->fvf_main_form_id : "";
        
        $auditor_signature = "";
        if($approve_detail->auditor_signature){
            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/".$approve_detail->auditor_signature;
            $auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
        }

        $other_data = (object) array("is_action_tab"=>$is_action_tab,"is_approve_tab"=>$is_approve_tab,"fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_name"=>$fvf_main_form_name,"fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$module_id,"auditor_signature"=>$auditor_signature,"is_draft_save"=>$approve_detail->is_draft_save,"is_section_wise_audit"=>$form_data->is_section_wise_audit);
        
        $data = array("audit_detail"=>$auditdata,"task_detail"=>$task_detail,"approve_detail"=>$approve_data,"other_data"=>$other_data);

        $status = "success";
        $message = "Audit detail listed.";
        $techfiles = $data;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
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
}

?>