<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormMainQuestionController extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    /** New Design **/
    public function formViaFormMainFieldNew($fvf_main_form_id){
        $fvf_main_field_id = $this->input->get("id");
        $module_flow_id = $this->input->get("module_flow_id");
        if($fvf_main_field_id !=''){
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_fields","fvf_main_field_id",$fvf_main_field_id);
            $data['field_options'] = $this->FormViaFormMainModel->getMainFieldOptions($fvf_main_field_id);
            $data['fvf_main_field_id'] = $fvf_main_field_id;
        }

        $module_flow = $this->Sitefunction->fetchData("form_module_flow",array('form_id'=>$fvf_main_form_id));
        $data['module_flow_id'] = ($module_flow_id) ? $module_flow_id : $module_flow[0]->module_flow_id;

        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet")[0] ?? "";

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_main_field_name")[0] ?? "";

        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question","id"=>$fvf_main_field_id,"fvf_main_form_id"=>$fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);
        $data['is_resource_question'] = $this->FormViaFormMainModel->checkIsResourceQuestion($fvf_main_form_id,$fvf_main_field_id);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['mainform_data'] = $mainform;

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules",array("module_type"=>"form_via_form","deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"module_status"=>0),"module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */

        $section_list = $this->FormViaFormMainModel->fvfMaiFormSectionList($fvf_main_form_id);
        $data['section_list'] = $section_list;

        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */

        $data['flags'] = $this->esgReportFlags();

        $this->load->view('form_via_form/main/new/form_via_form_main_field_new',$data);
    }

    public function formViaFormMainFieldStoreNew(){ 
        //echo '<pre>';print_r($_REQUEST);die();
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $section_id_edit = $this->input->post("section_id_edit");
        $section_id = $this->input->post("section_id");
        $question_info = $this->input->post("question_info");
        $question_mask = $this->input->post("question_mask");
        $global_tag_id = $this->input->post("global_tag_id");
        $question_nc = $this->input->post("question_nc");
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $image_attachment = $this->input->post("image_attachment");
        $question_name_edit = $this->input->post("question_name_edit");
        $answer_type_edit = $this->input->post("answer_type_edit");
        $question_name = $this->input->post("question_name");
        $answer_type = $this->input->post("answer_type");
        $answer_option = $this->input->post("answer_option");
        $is_task_completion_image_required = $this->input->post("is_task_completion_image_required");
        $is_dynamic_completion_date = $this->input->post("is_dynamic_completion_date");
        $question_resources = $this->input->post("question_resources");
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");

        $is_question_remark = $this->input->post("is_question_remark");
        $is_question_nc = $this->input->post("is_question_nc");
        $is_question_improvement = $this->input->post("is_question_improvement");
        $is_question_rnc = $this->input->post("is_question_rnc");
        $is_task_completion_image_required = $this->input->post("is_task_completion_image_required");
        $is_dynamic_completion_date = $this->input->post("is_dynamic_completion_date");
        $is_critical_point_mapping = $this->input->post("is_critical_point_mapping");
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $image_attachment = $this->input->post("image_attachment");
        $image_attachment_mandatory = $this->input->post("image_attachment_mandatory");

        $question_resources = $this->input->post("question_resources");
        $question_material = $this->input->post("question_material");
        $question_user = $this->input->post("question_user");

        $is_repeat_section = $this->input->post("is_repeat_section");

        $api_url = $this->input->post("api_url");
        $api_param_name = $this->input->post("api_param_name");
        $api_parameters = $this->input->post("api_parameters");

        $is_notok_flag = $this->input->post("is_notok_flag");
        $ans_option_value = $this->input->post("ans_option_value");

        $is_value = $this->input->post("is_value");

        $fvf_max_question_number = $this->input->post("fvf_max_question_number");

        $is_displayIn_QR = $this->input->post("is_displayIn_QR");

        $linked_module_id = $this->input->post("linked_module_id");
        $linked_checksheet_id = $this->input->post("linked_checksheet_id");
        $linked_question_id = $this->input->post("linked_question_id");
        $linked_range_type = $this->input->post("linked_range_type");

        $special_barcode_module_id = $this->input->post("special_barcode_module_id");
        $special_barcode_checksheet_id = $this->input->post("special_barcode_checksheet_id");
        $special_barcode_question_id = $this->input->post("special_barcode_question_id");
        $special_barcode_parameters = $this->input->post("special_barcode_parameters");

        $is_concern_question = $this->input->post("is_concern_question");
        $is_rpn_question = $this->input->post("is_rpn_question");

        $esg_report_flag = $this->input->post("esg_report_flag");
        $esg_answer_formula = $this->input->post("esg_answer_formula");
        $is_hide_question = $this->input->post("is_hide_question");

        $is_hide_section = $this->input->post("is_hide_section");

        $question_info_2 = $this->input->post("question_info_2");
        $question_info_3 = $this->input->post("question_info_3");
        $is_number_value = $this->input->post("is_number_value");

        $ans_option_image = $this->input->post("ans_option_image");

        $is_info_display_view = $this->input->post("is_info_display_view");

        $api_view_type = $this->input->post("api_view_type");

        $number_min_range = $this->input->post("number_min_range");
        $number_max_range = $this->input->post("number_max_range");

        $is_answer_remark_required = $this->input->post("is_answer_remark_required");

        $question_info_4 = $this->input->post("question_info_4");
        $question_info_5 = $this->input->post("question_info_5");

        $is_value_operation = $this->input->post("is_value_operation");

        $is_option_shuffle = $this->input->post("is_option_shuffle");

        $is_local_directory = $this->input->post("is_local_directory");
        $local_directory_path = $this->input->post("local_directory_path");

        $is_value_approval = $this->input->post("is_value_approval");

        $is_fetchqty_btn = $this->input->post("is_fetchqty_btn");

        $is_energy_consumption_formula = $this->input->post("is_energy_consumption_formula");
        $is_energy_difference_report = $this->input->post("is_energy_difference_report");

        $is_submit_onselect = $this->input->post("is_submit_onselect");

        $is_na = $this->input->post("is_na");

        $is_option_remark_required = $this->input->post("is_option_remark_required");

        $is_countermeasure_required = $this->input->post("is_countermeasure_required");
        $is_targetdate_required = $this->input->post("is_targetdate_required");

        $is_nc_hold = $this->input->post("is_nc_hold");

        if(!$fvf_main_form_id){
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);die();
        }
        
        /* Insert code*/
        foreach ($section_id as $key => $value) {
            $array_arg_check = array("table"=>"form_via_form_main_sections","fieldname"=>"fvf_section_name","id"=>$value,"fieldname2"=>"fvf_main_form_id","id2"=>$fvf_main_form_id,"fieldnotequal"=>null,"fieldnotid"=>null);
            $already_section = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if($already_section){
                $sectionID = $already_section->fvf_section_id;
            }else{
                $sectionData = array(
                    "fvf_section_name"=>trim($value),
                    "is_repeat_section"=>$is_repeat_section[$key] ? 1 : 0,
                    "is_hide_section"=>$is_hide_section[$key] ? 1 : 0,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "created_at"=>CURRENT_DATETIME
                );
                $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections",$sectionData);

                $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$sectionID,array('order_sequence'=>$sectionID));
            }

            $sec_que = $question_name[$key];

            foreach ($sec_que as $qkey => $qvalue) {
                
                $ans_type = $answer_type[$key][$qkey];
                if (!$ans_type) { continue; }

                $insert_question = array(
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_section_id"=>$sectionID,
                    "global_tag_id"=>$global_tag_id[$key][$qkey] ? $global_tag_id[$key][$qkey] : 0,
                    "fvf_main_field_name"=>trim($qvalue),
                    "fvf_main_field_info"=>$question_info[$key][$qkey] ? $question_info[$key][$qkey] : '',
                    "fvf_main_field_nc_name"=>$question_nc[$key][$qkey],
                    "fvf_main_field_mask_name"=>$question_mask[$key][$qkey],
                    "fvf_main_field_type"=>$ans_type ? $ans_type : '',
                    "scoring_min_range"=>$scoring_min_range[$key][$qkey] ? $scoring_min_range[$key][$qkey] : 0,
                    "scoring_max_range"=>$scoring_max_range[$key][$qkey] ? $scoring_max_range[$key][$qkey] : 0, 
                    "scoring_step_range"=>$scoring_step_range[$key][$qkey] ? $scoring_step_range[$key][$qkey] : 0,
                    "is_critical_point_mapping"=>$is_critical_point_mapping[$key][$qkey] ? $is_critical_point_mapping[$key][$qkey] : 0,
                    "show_external_view_flag"=>$show_external_view_flag[$key][$qkey] ? $show_external_view_flag[$key][$qkey] : 0,
                    "order_sequence"=>0,
                    "image_attachment"=>$image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "is_answer_image"=>$image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "image_attachment_mandatory"=>$image_attachment_mandatory[$key][$qkey] ? $image_attachment_mandatory[$key][$qkey] : 0,
                    "question_resources"=>$question_resources[$key][$qkey] ? implode(',',$question_resources[$key][$qkey]) : '',
                    "question_material"=>$question_material[$key][$qkey] ? implode(',',$question_material[$key][$qkey]) : '',
                    "question_user"=>$question_user[$key][$qkey] ? implode(',',$question_user[$key][$qkey]) : '',
                    "is_answer_remark"=>$is_question_remark[$key][$qkey] ? $is_question_remark[$key][$qkey] : 0,
                    "is_nc_flag"=>$is_question_nc[$key][$qkey] ? $is_question_nc[$key][$qkey] : 0,
                    "is_improvement"=>$is_question_improvement[$key][$qkey] ? $is_question_improvement[$key][$qkey] : 0, 
                    "is_rnc"=>$is_question_rnc[$key][$qkey] ? $is_question_rnc[$key][$qkey] : 0,
                    "is_task_completion_image_required"=>$is_task_completion_image_required[$key][$qkey] ? $is_task_completion_image_required[$key][$qkey] : 0,
                    "is_dynamic_completion_date"=>$is_dynamic_completion_date[$key][$qkey] ? $is_dynamic_completion_date[$key][$qkey] : 0,
                    "is_value"=>$is_value[$key][$qkey] ? $is_value[$key][$qkey] : NULL,
                    "api_url"=>$api_url[$key][$qkey] ? $api_url[$key][$qkey] : NULL,
                    "api_param_name"=>$api_param_name[$key][$qkey] ? $api_param_name[$key][$qkey] : NULL,
                    "api_parameters"=>$api_parameters[$key][$qkey] ? implode(',',$api_parameters[$key][$qkey]) : '',
                    "fvf_max_question_number"=>$fvf_max_question_number[$key][$qkey] ? $fvf_max_question_number[$key][$qkey] : '',
                    "is_displayIn_QR"=>$is_displayIn_QR[$key][$qkey] ? $is_displayIn_QR[$key][$qkey] : NULL,
                    "linked_module_id"=>$linked_module_id[$key][$qkey] ? $linked_module_id[$key][$qkey] : '',
                    "linked_checksheet_id"=>$linked_checksheet_id[$key][$qkey] ? $linked_checksheet_id[$key][$qkey] : '',
                    "linked_question_id"=>$linked_question_id[$key][$qkey] ? implode(',',$linked_question_id[$key][$qkey]) : '',
                    "linked_range_type"=>$linked_range_type[$key][$qkey] ? $linked_range_type[$key][$qkey] : '',
                    "special_barcode_module_id"=>$special_barcode_module_id[$key][$qkey] ? $special_barcode_module_id[$key][$qkey] : '',
                    "special_barcode_checksheet_id"=>$special_barcode_checksheet_id[$key][$qkey] ? $special_barcode_checksheet_id[$key][$qkey] : '',
                    "special_barcode_question_id"=>$special_barcode_question_id[$key][$qkey] ? $special_barcode_question_id[$key][$qkey] : '',
                    "special_barcode_parameters"=>$special_barcode_parameters[$key][$qkey] ? implode(',',$special_barcode_parameters[$key][$qkey]) : '',
                    "is_concern_question"=>$is_concern_question[$key][$qkey] ? $is_concern_question[$key][$qkey] : 0,
                    "is_rpn_question"=>$is_rpn_question[$key][$qkey] ? $is_rpn_question[$key][$qkey] : 0,
                    "esg_report_flag"=>$esg_report_flag[$key][$qkey] ? $esg_report_flag[$key][$qkey] : null,
                    "esg_answer_formula"=>$esg_answer_formula[$key][$qkey] ? $esg_answer_formula[$key][$qkey] : null,
                    "is_hide_question"=>$is_hide_question[$key][$qkey] ? $is_hide_question[$key][$qkey] : null,
                    "fvf_main_field_info2"=>$question_info_2[$key][$qkey] ? $question_info_2[$key][$qkey] : '',
                    "fvf_main_field_info3"=>$question_info_3[$key][$qkey] ? $question_info_3[$key][$qkey] : '',
                    "fvf_main_field_info4"=>$question_info_4[$key][$qkey] ? $question_info_4[$key][$qkey] : '',
                    "fvf_main_field_info5"=>$question_info_5[$key][$qkey] ? $question_info_5[$key][$qkey] : '',
                    "is_number_value"=>$is_number_value[$key][$qkey] ? $is_number_value[$key][$qkey] : '',
                    "is_info_display_view"=>$is_info_display_view[$key][$qkey] ? $is_info_display_view[$key][$qkey] : '',
                    "api_view_type"=>$api_view_type[$key][$qkey] ? $api_view_type[$key][$qkey] : '',
                    "number_min_range"=>$number_min_range[$key][$qkey] && $ans_type == 'Number' ? $number_min_range[$key][$qkey] : NULL,
                    "number_max_range"=>$number_max_range[$key][$qkey] && $ans_type == 'Number' ? $number_max_range[$key][$qkey] : NULL,
                    "is_answer_remark_required"=>$is_answer_remark_required[$key][$qkey] ? $is_answer_remark_required[$key][$qkey] : NULL,
                    "is_value_operation"=>$is_value_operation[$key][$qkey] ? $is_value_operation[$key][$qkey] : 1,
                    "is_option_shuffle"=>$is_option_shuffle[$key][$qkey] ? $is_option_shuffle[$key][$qkey] : NULL,
                    "is_local_directory"=>$is_local_directory[$key][$qkey] ? $is_local_directory[$key][$qkey] : NULL,
                    "local_directory_path"=>$local_directory_path[$key][$qkey] ? $local_directory_path[$key][$qkey] : NULL,
                    "is_value_approval"=>$is_value_approval[$key][$qkey] ? $is_value_approval[$key][$qkey] : NULL,
                    "is_fetchqty_btn"=>$is_fetchqty_btn[$key][$qkey] ? $is_fetchqty_btn[$key][$qkey] : NULL,
                    "is_energy_consumption_formula"=>$is_energy_consumption_formula[$key][$qkey] ? $is_energy_consumption_formula[$key][$qkey] : NULL,
                    "is_energy_difference_report"=>$is_energy_difference_report[$key][$qkey] ? $is_energy_difference_report[$key][$qkey] : NULL,
                    "is_submit_onselect"=>$is_submit_onselect[$key][$qkey] ? $is_submit_onselect[$key][$qkey] : NULL,
                    "is_na"=>$is_na[$key][$qkey] ? $is_na[$key][$qkey] : NULL,
                    "is_countermeasure_required"=>$is_countermeasure_required[$key][$qkey] ? $is_countermeasure_required[$key][$qkey] : 0,
                    "is_targetdate_required"=>$is_targetdate_required[$key][$qkey] ? $is_targetdate_required[$key][$qkey] : 0,
                    "is_nc_hold"=>$is_nc_hold[$key][$qkey] ? $is_nc_hold[$key][$qkey] : NULL,
                    "created_at"=>CURRENT_DATETIME
                );

                $insert_question['is_number_range'] = 0;
                if($ans_type == 'Number' && $number_min_range[$key][$qkey] >= 0 && $number_max_range[$key][$qkey] > 0){
                    $insert_question['is_number_range'] = 1;
                }

                if(!empty($_FILES['question_image']['name'][$key][$qkey])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$key][$qkey],
                        'type'=>$_FILES['question_image']['type'][$key][$qkey],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$key][$qkey],
                        'error'=>$_FILES['question_image']['error'][$key][$qkey],
                        'size'=>$_FILES['question_image']['size'][$key][$qkey]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_question['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }

                $ques_insert_id = $this->Sitefunction->insertData("form_via_form_main_fields",$insert_question);

                if(!$ques_insert_id){ continue; }

                if($ans_type == 'Dropdown' || $ans_type == 'Checkbox' || $ans_type == 'Radio'){
                    $this->db->where('fvf_main_field_id', $ques_insert_id);
                    $this->db->where('fvf_main_field_type !=', $ans_type);
                    $this->db->delete('form_via_form_main_field_options');

                    $ans_arr = $answer_option[$key][$qkey];
                    foreach ($ans_arr as $dkey => $dvalue) {
                        
                        $is_notok_flag_value = $is_notok_flag[$key][$qkey][$dkey];
                        $ans_option_value_val = $ans_option_value[$key][$qkey][$dkey];
                        $is_option_remark_required_value = $is_option_remark_required[$key][$qkey][$dkey];

                        $insert_option = array(
                            "fvf_main_field_option_name"=>trim($dvalue),
                            "fvf_main_field_type"=>$ans_type,
                            "fvf_main_field_id"=>$ques_insert_id,
                            "is_notok_flag"=>$is_notok_flag_value ? 1 : null,
                            "fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required"=>$is_option_remark_required_value ? 1 : 0,
                            "created_at"=>CURRENT_DATETIME
                        );

                        if(!empty($_FILES['ans_option_image']['name'][$key][$qkey][$dkey])){
                            $_FILES['fvf_main_field_option_image'] = array(
                                'name'=>$_FILES['ans_option_image']['name'][$key][$qkey][$dkey],
                                'type'=>$_FILES['ans_option_image']['type'][$key][$qkey][$dkey],
                                'tmp_name'=>$_FILES['ans_option_image']['tmp_name'][$key][$qkey][$dkey],
                                'error'=>$_FILES['ans_option_image']['error'][$key][$qkey][$dkey],
                                'size'=>$_FILES['ans_option_image']['size'][$key][$qkey][$dkey]
                            );
                            if($_FILES['fvf_main_field_option_image']['name']){
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_main_field_option_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_option_image');
                            }
                        }

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options",$insert_option);
                    }
                }else{
                    $this->Sitefunction->deleteData("form_via_form_main_field_options","fvf_main_field_id ",$ques_insert_id);        
                }
            }
        }
        /* Insert end*/

        /* Edit Code*/
        foreach ($section_id_edit as $key => $value) {
            $array_arg_check = array("table"=>"form_via_form_main_sections","fieldname"=>"fvf_section_name","id"=>$value,"fieldname2"=>"fvf_main_form_id","id2"=>$fvf_main_form_id,"fieldnotequal"=>null,"fieldnotid"=>null);
            $already_section = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            
            if(!$already_section){
                $sectionData = array(
                    "fvf_section_name"=>trim($value),
                    "is_repeat_section"=>$is_repeat_section[$key] ? 1 : 0,
                    "is_hide_section"=>$is_hide_section[$key] ? 1 : 0,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "updated_at"=>CURRENT_DATETIME
                );
                $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$key,$sectionData);
            }else{
                $sectionData = array(
                    "is_repeat_section"=>$is_repeat_section[$key] ? 1 : 0,
                    "is_hide_section"=>$is_hide_section[$key] ? 1 : 0,
                );
                $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$key,$sectionData);
            }
            
            $sectionID = $key;
            //echo '<pre>'; print_r($sectionID);
            $sec_que = $question_name_edit[$key];
            //echo '<pre>';print_r($sec_que);//die();

            $sec_que_new = $question_name[$key];
            //echo '<pre>';print_r($sec_que_new);//die();
            foreach ($sec_que as $qkey => $qvalue) {
                
                $ans_type = $answer_type_edit[$key][$qkey];
                if (!$ans_type) { continue; }

                $insert_question = array(
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_section_id"=>$sectionID,
                    "global_tag_id"=>$global_tag_id[$key][$qkey] ? $global_tag_id[$key][$qkey] : 0,
                    "fvf_main_field_name"=>trim($qvalue),
                    "fvf_main_field_info"=>$question_info[$key][$qkey] ? $question_info[$key][$qkey] : '',
                    "fvf_main_field_nc_name"=>$question_nc[$key][$qkey],
                    "fvf_main_field_mask_name"=>$question_mask[$key][$qkey],
                    "fvf_main_field_type"=>$ans_type ? $ans_type : '',
                    "scoring_min_range"=>$scoring_min_range[$key][$qkey] ? $scoring_min_range[$key][$qkey] : 0,
                    "scoring_max_range"=>$scoring_max_range[$key][$qkey] ? $scoring_max_range[$key][$qkey] : 0, 
                    "scoring_step_range"=>$scoring_step_range[$key][$qkey] ? $scoring_step_range[$key][$qkey] : 0,
                    "is_critical_point_mapping"=>$is_critical_point_mapping[$key][$qkey] ? $is_critical_point_mapping[$key][$qkey] : 0,
                    "show_external_view_flag"=>$show_external_view_flag[$key][$qkey] ? $show_external_view_flag[$key][$qkey] : 0,
                    "order_sequence"=>0,
                    "image_attachment"=>$image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "is_answer_image"=>$image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "image_attachment_mandatory"=>$image_attachment_mandatory[$key][$qkey] ? $image_attachment_mandatory[$key][$qkey] : 0,
                    "question_resources"=>$question_resources[$key][$qkey] ? implode(',',$question_resources[$key][$qkey]) : '',
                    "question_material"=>$question_material[$key][$qkey] ? implode(',',$question_material[$key][$qkey]) : '',
                    "question_user"=>$question_user[$key][$qkey] ? implode(',',$question_user[$key][$qkey]) : '',
                    "is_answer_remark"=>$is_question_remark[$key][$qkey] ? $is_question_remark[$key][$qkey] : 0,
                    "is_nc_flag"=>$is_question_nc[$key][$qkey] ? $is_question_nc[$key][$qkey] : 0,
                    "is_improvement"=>$is_question_improvement[$key][$qkey] ? $is_question_improvement[$key][$qkey] : 0, 
                    "is_rnc"=>$is_question_rnc[$key][$qkey] ? $is_question_rnc[$key][$qkey] : 0,
                    "is_task_completion_image_required"=>$is_task_completion_image_required[$key][$qkey] ? $is_task_completion_image_required[$key][$qkey] : 0,
                    "is_dynamic_completion_date"=>$is_dynamic_completion_date[$key][$qkey] ? $is_dynamic_completion_date[$key][$qkey] : 0,
                    "is_value"=>$is_value[$key][$qkey] ? $is_value[$key][$qkey] : NULL,
                    "api_url"=>$api_url[$key][$qkey] ? $api_url[$key][$qkey] : NULL,
                    "api_param_name"=>$api_param_name[$key][$qkey] ? $api_param_name[$key][$qkey] : NULL,
                    "api_parameters"=>$api_parameters[$key][$qkey] ? implode(',',$api_parameters[$key][$qkey]) : '',
                    "fvf_max_question_number"=>$fvf_max_question_number[$key][$qkey] ? $fvf_max_question_number[$key][$qkey] : '',
                    "is_displayIn_QR"=>$is_displayIn_QR[$key][$qkey] ? $is_displayIn_QR[$key][$qkey] : NULL,
                    "linked_module_id"=>$linked_module_id[$key][$qkey] ? $linked_module_id[$key][$qkey] : '',
                    "linked_checksheet_id"=>$linked_checksheet_id[$key][$qkey] ? $linked_checksheet_id[$key][$qkey] : '',
                    "linked_question_id"=>$linked_question_id[$key][$qkey] ? implode(',',$linked_question_id[$key][$qkey]) : '',
                    "linked_range_type"=>$linked_range_type[$key][$qkey] ? $linked_range_type[$key][$qkey] : '',
                    "special_barcode_module_id"=>$special_barcode_module_id[$key][$qkey] ? $special_barcode_module_id[$key][$qkey] : '',
                    "special_barcode_checksheet_id"=>$special_barcode_checksheet_id[$key][$qkey] ? $special_barcode_checksheet_id[$key][$qkey] : '',
                    "special_barcode_question_id"=>$special_barcode_question_id[$key][$qkey] ? $special_barcode_question_id[$key][$qkey] : '',
                    "special_barcode_parameters"=>$special_barcode_parameters[$key][$qkey] ? implode(',',$special_barcode_parameters[$key][$qkey]) : '',
                    "is_concern_question"=>$is_concern_question[$key][$qkey] ? $is_concern_question[$key][$qkey] : 0,
                    "is_rpn_question"=>$is_rpn_question[$key][$qkey] ? $is_rpn_question[$key][$qkey] : 0,
                    "esg_report_flag"=>$esg_report_flag[$key][$qkey] ? $esg_report_flag[$key][$qkey] : null,
                    "esg_answer_formula"=>$esg_answer_formula[$key][$qkey] ? $esg_answer_formula[$key][$qkey] : null,
                    "is_hide_question"=>$is_hide_question[$key][$qkey] ? $is_hide_question[$key][$qkey] : null,
                    "fvf_main_field_info2"=>$question_info_2[$key][$qkey] ? $question_info_2[$key][$qkey] : '',
                    "fvf_main_field_info3"=>$question_info_3[$key][$qkey] ? $question_info_3[$key][$qkey] : '',
                    "fvf_main_field_info4"=>$question_info_4[$key][$qkey] ? $question_info_4[$key][$qkey] : '',
                    "fvf_main_field_info5"=>$question_info_5[$key][$qkey] ? $question_info_5[$key][$qkey] : '',
                    "is_number_value"=>$is_number_value[$key][$qkey] ? $is_number_value[$key][$qkey] : '',
                    "is_info_display_view"=>$is_info_display_view[$key][$qkey] ? $is_info_display_view[$key][$qkey] : '',
                    "api_view_type"=>$api_view_type[$key][$qkey] ? $api_view_type[$key][$qkey] : '',
                    "number_min_range"=>$number_min_range[$key][$qkey] && $ans_type == 'Number' ? $number_min_range[$key][$qkey] : NULL,
                    "number_max_range"=>$number_max_range[$key][$qkey] && $ans_type == 'Number' ? $number_max_range[$key][$qkey] : NULL,
                    "is_answer_remark_required"=>$is_answer_remark_required[$key][$qkey] ? $is_answer_remark_required[$key][$qkey] : NULL,
                    "is_value_operation"=>$is_value_operation[$key][$qkey] ? $is_value_operation[$key][$qkey] : 1,
                    "is_option_shuffle"=>$is_option_shuffle[$key][$qkey] ? $is_option_shuffle[$key][$qkey] : NULL,
                    "is_local_directory"=>$is_local_directory[$key][$qkey] ? $is_local_directory[$key][$qkey] : NULL,
                    "local_directory_path"=>$local_directory_path[$key][$qkey] ? $local_directory_path[$key][$qkey] : NULL,
                    "is_value_approval"=>$is_value_approval[$key][$qkey] ? $is_value_approval[$key][$qkey] : NULL,
                    "is_fetchqty_btn"=>$is_fetchqty_btn[$key][$qkey] ? $is_fetchqty_btn[$key][$qkey] : NULL,
                    "is_energy_consumption_formula"=>$is_energy_consumption_formula[$key][$qkey] ? $is_energy_consumption_formula[$key][$qkey] : NULL,
                    "is_energy_difference_report"=>$is_energy_difference_report[$key][$qkey] ? $is_energy_difference_report[$key][$qkey] : NULL,
                    "is_submit_onselect"=>$is_submit_onselect[$key][$qkey] ? $is_submit_onselect[$key][$qkey] : NULL,
                    "is_na"=>$is_na[$key][$qkey] ? $is_na[$key][$qkey] : NULL,
                    "is_countermeasure_required"=>$is_countermeasure_required[$key][$qkey] ? $is_countermeasure_required[$key][$qkey] : 0,
                    "is_targetdate_required"=>$is_targetdate_required[$key][$qkey] ? $is_targetdate_required[$key][$qkey] : 0,
                    "is_nc_hold"=>$is_nc_hold[$key][$qkey] ? $is_nc_hold[$key][$qkey] : NULL,
                    "created_at"=>CURRENT_DATETIME
                );

                $insert_question['is_number_range'] = 0;
                if($ans_type == 'Number' && $number_min_range[$key][$qkey] >= 0 && $number_max_range[$key][$qkey] > 0){
                    $insert_question['is_number_range'] = 1;
                }
                
                if(!empty($_FILES['question_image']['name'][$key][$qkey])){
                    $_FILES['fvf_main_field_image'] = array(
                        'name'=>$_FILES['question_image']['name'][$key][$qkey],
                        'type'=>$_FILES['question_image']['type'][$key][$qkey],
                        'tmp_name'=>$_FILES['question_image']['tmp_name'][$key][$qkey],
                        'error'=>$_FILES['question_image']['error'][$key][$qkey],
                        'size'=>$_FILES['question_image']['size'][$key][$qkey]
                    );
                    if($_FILES['fvf_main_field_image']['name']){
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_question['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_image');
                    }
                }
                
                $chkArr = array('fvf_main_field_id'=>$qkey, 'fvf_section_id'=>$sectionID, 'fvf_main_form_id'=>$fvf_main_form_id, 'deleted_at'=>'0000-00-00 00:00:00');
                $check_question = $this->Sitefunction->fetchData("form_via_form_main_fields",$chkArr);
                //echo '<pre>';print_r($check_question);
                if(count($check_question) > 0){
                    $insert_question['updated_at'] = CURRENT_DATETIME;
                    $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $qkey, $insert_question);
                    $ques_insert_id = $qkey;
                }else{
                    $insert_question['created_at'] = CURRENT_DATETIME; //echo '<pre>'; print_r($insert_question);
                    $ques_insert_id = $this->Sitefunction->insertData("form_via_form_main_fields",$insert_question);   
                }

                if(!$ques_insert_id){ continue; }

                if($ans_type == 'Dropdown' || $ans_type == 'Checkbox' || $ans_type == 'Radio'){
                    $this->db->where('fvf_main_field_id', $ques_insert_id);
                    $this->db->where('fvf_main_field_type !=', $ans_type);
                    $this->db->delete('form_via_form_main_field_options');
                    
                    $ans_arr = $answer_option[$key][$qkey];
                    foreach ($ans_arr as $dkey => $dvalue) {
                        
                        $is_notok_flag_value = $is_notok_flag[$key][$qkey][$dkey];
                        $ans_option_value_val = $ans_option_value[$key][$qkey][$dkey];
                        $is_option_remark_required_value = $is_option_remark_required[$key][$qkey][$dkey];

                        $insert_option = array(
                            "fvf_main_field_option_name"=>trim($dvalue),
                            "fvf_main_field_type"=>$ans_type,
                            "fvf_main_field_id"=>$ques_insert_id,
                            "is_notok_flag"=>$is_notok_flag_value ? 1 : null,
                            "fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required"=>$is_option_remark_required_value ? 1 : 0,
                            "created_at"=>CURRENT_DATETIME
                        );

                        if(!empty($_FILES['ans_option_image']['name'][$key][$qkey][$dkey])){
                            $_FILES['fvf_main_field_option_image'] = array(
                                'name'=>$_FILES['ans_option_image']['name'][$key][$qkey][$dkey],
                                'type'=>$_FILES['ans_option_image']['type'][$key][$qkey][$dkey],
                                'tmp_name'=>$_FILES['ans_option_image']['tmp_name'][$key][$qkey][$dkey],
                                'error'=>$_FILES['ans_option_image']['error'][$key][$qkey][$dkey],
                                'size'=>$_FILES['ans_option_image']['size'][$key][$qkey][$dkey]
                            );
                            if($_FILES['fvf_main_field_option_image']['name']){
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_main_field_option_image'] = $this->ImageUpload->file_upload($upload_path,'fvf_main_field_option_image');
                            }
                        }

                        $chkOptArr = array('fvf_main_field_id'=>$ques_insert_id, 'fvf_main_field_type'=>$ans_type, 'fvf_main_field_option_id'=>$dkey, 'deleted_at'=>'0000-00-00 00:00:00');
                        $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options",$chkOptArr);
                        if(count($check_question_option) > 0){
                            $inserted_option = $this->Sitefunction->updateData("form_via_form_main_field_options","fvf_main_field_option_id",$dkey,$insert_option);
                        }else{
                            $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options",$insert_option);
                        }
                    }
                }else{
                    $this->Sitefunction->deleteData("form_via_form_main_field_options","fvf_main_field_id ",$ques_insert_id);        
                }
            }
        }
        /* Edit end*/
        //die();
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }

    public function removeDropdownOption(){
        $id = $this->input->get("ans_option_id");
        if($id){
            $this->Sitefunction->deleteData("form_via_form_main_field_options","fvf_main_field_option_id",$id);
        }
    }
    public function QuestionDeleteBasedOnSection(){
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $secton_id = $this->input->get("section_id");

        if($secton_id && $fvf_main_form_id){
            $is_deleted = $this->FormViaFormMainModel->deleteQuestionsFromSection($secton_id, $fvf_main_form_id);
           
            $delete_section = array("deleted_at"=>CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$secton_id,$delete_section);
            
            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /** End New Design **/

    public function answerTypeApiData(){
        $apiurl = $this->input->get("apiurl");
        if($apiurl){
            
            if (strpos($apiurl, 'company_id') !== false) {
                $apiurl = $apiurl;
            }else{
                //$apiurl = $apiurl.'?company_id='.$this->company_id;
            }

            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => $apiurl,
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => "",
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 30,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => "GET",
              CURLOPT_POSTFIELDS => "",
              CURLOPT_HTTPHEADER => array(
                "Content-Type: application/json",
              ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            $data = json_decode($response, true);
            if(!$data){
                return array();
            }
            $data_columns = array_flip($data[0]);
            $data_return = array();
            foreach ($data_columns as $key => $value) {
                $data_return[] = $value;
            }
            print_r(json_encode($data_return));
        }
    }

    /* Form via form excel upload questions */
    public function excelUploadMainForm_29082022(){
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if(!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for($row=2; $row<=$highestRow; $row++)
            {
                $section_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $question_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                
                $answer_type_valid = array("Textbox","Number","no_answer_type","DateTime","Date","Location","QrBarCode","Attachment","ocr_scan","rfid","Dropdown","Radio","Checkbox");
                $fvf_main_field_type = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                if(!in_array($fvf_main_field_type,$answer_type_valid)){
                    continue;
                }

                $question_options = $worksheet->getCellByColumnAndRow(3, $row)->getValue();

                $question_info = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $question_info_2 = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                $question_info_3 = $worksheet->getCellByColumnAndRow(6, $row)->getValue();

                $is_hide_question = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                $is_critical_point_mapping = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
                $is_info_display_view = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                $image_attachment = $worksheet->getCellByColumnAndRow(10, $row)->getValue();
                $image_attachment_mandatory = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                $show_external_view_flag = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
                $is_answer_remark = $worksheet->getCellByColumnAndRow(13, $row)->getValue();
                $is_number_value = $worksheet->getCellByColumnAndRow(14, $row)->getValue();

                $section_name = trim($section_name);
                $question_name = trim($question_name);
                if(!$section_name || !$question_name){
                    continue;
                }
                
                $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_name"=>$section_name,"deleted_at"=>"0000-00-00 00:00:00");
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_sections",$array_arg)[0] ?? "";
                $sectionID = $checkalready ? $checkalready->fvf_section_id : 0;
                
                if(!$checkalready){
                    $insert_section = array(
                        "fvf_section_name"=>$section_name,
                        "fvf_main_form_id"=>$fvf_main_form_id,
                        "created_at"=>CURRENT_DATETIME
                    );
                    $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections",$insert_section);
                }
                
                $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$sectionID,array('order_sequence'=>$sectionID));

                $array_arg = array("fvf_section_id"=>$sectionID,"fvf_main_field_name"=>$question_name,"fvf_main_form_id"=>$fvf_main_form_id);
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_fields",$array_arg)[0] ?? "";

                if($checkalready){
                    continue;
                }

                $insert_question = array(
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_section_id"=>$sectionID,
                    "fvf_main_field_name"=>$question_name,
                    "fvf_main_field_info"=>$question_info ?? null,
                    "fvf_main_field_info2"=>$question_info_2 ?? null,
                    "fvf_main_field_info3"=>$question_info_3 ?? null,
                    "fvf_main_field_type"=>$fvf_main_field_type ?? 'Textbox',
                    "is_hide_question"=>$is_hide_question ?? NULL,
                    "is_critical_point_mapping"=>$is_critical_point_mapping ? 1 : NULL,
                    "is_info_display_view"=>$is_info_display_view ? 1 : NULL,
                    "image_attachment"=>$image_attachment ? 1 : NULL,
                    "image_attachment_mandatory"=>$image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag"=>$show_external_view_flag ? 1 : 0,
                    "is_answer_remark"=>$is_answer_remark ? 1 : 0,
                    "is_number_value"=>$is_number_value ? 1 : NULL,
                    "created_at"=>CURRENT_DATETIME
                );
                $questionID = $this->Sitefunction->insertData("form_via_form_main_fields",$insert_question);

                if(!in_array($fvf_main_field_type,array('Dropdown','Radio','Checkbox'))) {
                    continue;
                }

                $question_options_ex = array_filter(explode('##',$question_options));
                if(!$question_options_ex){
                    continue;
                }

                foreach($question_options_ex as $value_op){
                    $insert_option = array(
                        "fvf_main_field_option_name"=>trim($value_op),
                        "fvf_main_field_type"=>$fvf_main_field_type,
                        "fvf_main_field_id"=>$questionID,
                        "is_notok_flag"=>NULL,
                        "fvf_main_field_option_value"=>NULL,
                        "created_at"=>CURRENT_DATETIME
                    );
                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options",array('fvf_main_field_id'=>$questionID,'fvf_main_field_type'=>$fvf_main_field_type,'fvf_main_field_option_name'=>$fvf_main_field_option_name, 'deleted_at'=>'0000-00-00 00:00:00'))[0] ?? "";
                    if($check_question_option){
                        continue;
                    }
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options",$insert_option);
                }
            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    public function excelUploadMainForm(){
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if(!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        $this->load->library("excel");
        $object = PHPExcel_IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for($row=2; $row<=$highestRow; $row++)
            {
                $section_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $question_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_image = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                
                $answer_type_valid = array("Textbox","Number","no_answer_type","DateTime","Date","Location","QrBarCode","Attachment","ocr_scan","rfid","Dropdown","Radio","Checkbox");
                $fvf_main_field_type = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                if(!in_array($fvf_main_field_type,$answer_type_valid)){
                    continue;
                }

                $question_options = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                $question_options_images = $worksheet->getCellByColumnAndRow(5, $row)->getValue();

                $question_info = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                $question_info_2 = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                $question_info_3 = $worksheet->getCellByColumnAndRow(8, $row)->getValue();
                $question_info_4 = $worksheet->getCellByColumnAndRow(9, $row)->getValue();
                $question_info_5 = $worksheet->getCellByColumnAndRow(10, $row)->getValue();

                $is_hide_question = $worksheet->getCellByColumnAndRow(11, $row)->getValue();
                $is_critical_point_mapping = $worksheet->getCellByColumnAndRow(12, $row)->getValue();
                $is_info_display_view = $worksheet->getCellByColumnAndRow(13, $row)->getValue();
                $image_attachment = $worksheet->getCellByColumnAndRow(14, $row)->getValue();
                $image_attachment_mandatory = $worksheet->getCellByColumnAndRow(15, $row)->getValue();
                $show_external_view_flag = $worksheet->getCellByColumnAndRow(16, $row)->getValue();
                $is_answer_remark = $worksheet->getCellByColumnAndRow(17, $row)->getValue();
                $is_number_value = $worksheet->getCellByColumnAndRow(18, $row)->getValue();
                $is_nc_flag = $worksheet->getCellByColumnAndRow(19, $row)->getValue();
                
                $section_name = trim($section_name);
                $question_name = trim($question_name);
                if(!$section_name || !$question_name){
                    continue;
                }
                
                $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_name"=>$section_name,"deleted_at"=>"0000-00-00 00:00:00");
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_sections",$array_arg)[0] ?? "";
                $sectionID = $checkalready ? $checkalready->fvf_section_id : 0;
                
                if(!$checkalready){
                    $insert_section = array(
                        "fvf_section_name"=>$section_name,
                        "fvf_main_form_id"=>$fvf_main_form_id,
                        "created_at"=>CURRENT_DATETIME
                    );
                    $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections",$insert_section);
                }
                
                $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$sectionID,array('order_sequence'=>$sectionID));

                $array_arg = array("fvf_section_id"=>$sectionID,"fvf_main_field_name"=>$question_name,"fvf_main_form_id"=>$fvf_main_form_id);
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_fields",$array_arg)[0] ?? "";

                if($checkalready){
                    continue;
                }
                
                if($question_image && $question_image !='N/A'){
                    $imagePath = FCPATH."/uploads/form_via_form/checksheet_gallery/".$fvf_main_form_id."/".$question_image;
                    $question_image_ex = explode('.',$question_image);
                    if($question_image_ex){
                        $question_image = time().rand(10,50).".".$question_image_ex[1];
                    }
                    $newPath = FCPATH."/uploads/form_via_form/question_image/".$question_image;
                    if( !copy($imagePath, $newPath) ) {
                        $question_image = "";
                    }
                }
                
                $insert_question = array(
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "fvf_section_id"=>$sectionID,
                    "fvf_main_field_name"=>$question_name,
                    "fvf_main_field_image"=>$question_image,
                    "fvf_main_field_info"=>$question_info ?? null,
                    "fvf_main_field_info2"=>$question_info_2 ?? null,
                    "fvf_main_field_info3"=>$question_info_3 ?? null,
                    "fvf_main_field_info4"=>$question_info_4 ?? null,
                    "fvf_main_field_info5"=>$question_info_5 ?? null,
                    "fvf_main_field_type"=>$fvf_main_field_type ?? 'Textbox',
                    "is_hide_question"=>$is_hide_question ?? NULL,
                    "is_critical_point_mapping"=>$is_critical_point_mapping ? 1 : NULL,
                    "is_info_display_view"=>$is_info_display_view ? 1 : NULL,
                    "image_attachment"=>$image_attachment ? 1 : NULL,
                    "image_attachment_mandatory"=>$image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag"=>$show_external_view_flag ? 1 : 0,
                    "is_answer_remark"=>$is_answer_remark ? 1 : 0,
                    "is_number_value"=>$is_number_value ? 1 : NULL,
                    "is_nc_flag"=>$is_nc_flag ? 1 : 0,
                    "created_at"=>CURRENT_DATETIME
                );
                $questionID = $this->Sitefunction->insertData("form_via_form_main_fields",$insert_question);

                if(!in_array($fvf_main_field_type,array('Dropdown','Radio','Checkbox'))) {
                    continue;
                }
                
                $question_options_ex = array_filter(explode('##',$question_options));
                $question_options_images_ex = array_filter(explode('##',$question_options_images));

                if(!$question_options_ex){
                    continue;
                }
                
                foreach($question_options_ex as $keyop => $value_op){

                    if($question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] !='N/A' && $fvf_main_field_type == "Radio"){
                        $imagePath = FCPATH."/uploads/form_via_form/checksheet_gallery/".$fvf_main_form_id."/".$question_options_images_ex[$keyop];
                        $question_op_image_ex = explode('.',$question_options_images_ex[$keyop]);
                        if($question_op_image_ex){
                            $question_options_images_ex[$keyop] = time().rand(10,50).".".$question_op_image_ex[1];
                        }
                        $newPath = FCPATH."/uploads/form_via_form/option_image/".$question_options_images_ex[$keyop];
                        if( !copy($imagePath, $newPath) ) {
                            $question_options_images_ex[$keyop] = "";
                        }
                    }

                    $insert_option = array(
                        "fvf_main_field_option_name"=>trim($value_op),
                        "fvf_main_field_type"=>$fvf_main_field_type,
                        "fvf_main_field_id"=>$questionID,
                        "is_notok_flag"=>NULL,
                        "fvf_main_field_option_value"=>NULL,
                        "fvf_main_field_option_image"=>$question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] !='N/A' && $fvf_main_field_type == 'Radio' ? $question_options_images_ex[$keyop] : NULL, 
                        "created_at"=>CURRENT_DATETIME
                    );
                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options",array('fvf_main_field_id'=>$questionID,'fvf_main_field_type'=>$fvf_main_field_type,'fvf_main_field_option_name'=>$fvf_main_field_option_name, 'deleted_at'=>'0000-00-00 00:00:00'))[0] ?? "";
                    if($check_question_option){
                        continue;
                    }
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options",$insert_option);
                }
            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end*/

    public function ncuserStore()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_nc_users = $this->input->post("fvf_nc_users");
        if($fvf_main_form_id){
            $fvf_nc_users = $fvf_nc_users ? implode(',',$fvf_nc_users) : null;
            $updateArray = array("fvf_nc_users"=>$fvf_nc_users);
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$updateArray);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function getModuleChecksheets(){
        $module_id = $this->input->get("module_id");
        if(!$module_id){
            return;
        }
        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$module_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_form_status"=>0),"fvf_main_form_id,fvf_main_form_name");
        echo json_encode($forms);
    }

    public function getChecksheetQuestions(){
        $checksheet_id = $this->input->get("checksheet_id");
        if(!$checksheet_id){
            return;
        }
        $questions = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$checksheet_id,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_field_status"=>0),"fvf_main_field_id,fvf_main_field_name");
        echo json_encode($questions);
    }

    public function isEsgFormFlag(){
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_esg_form"=>$value ?? null);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        //$this->session->set_flashdata('success', 'Updated Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }
    
    function esgReportFlags(){
        
        $flag_ar = array(
            
            "first_aid"=>"First Aid Question",
            "rwc"=>"RWC",
            "mtc"=>"MTC",
            "lta"=>"LTA",
            "man_hours_worked"=>"Man Hours Worked",

            "production_mt"=>"Total Production volume (MT)",
            "production_case"=>"Production Volume (Case)",
            "production_each"=>"Production Volume (Each)",

            "electricity_renewable"=>"Electricity Renewable",
            "electricity_non_renewable"=>"Electricity non-renewable",

            "fuel_renewable"=>"Fuel Renewable",
            "fuel_non_renewable"=>"Fuel non-renewable",

            "water_withdrawn"=>"Water withdrawn",
            "water_consumption"=>"Water Consumption",
            "effluent_generated"=>"Effluent Generated",
            "effluent_recycled"=>"Effluent Recycled",

            "waste_sludge"=>"Waste STP/ETP Sludge",
            "waste_hazardous"=>"Others hazardous waste",
            "waste_plastic"=>"Plastic waste (Non-hazardous)",
            "waste_solid"=>"Other Solid waste",

            "training_total_ehs_employee"=>"Number of EHS training for employees",
            "training_total_ehs_other"=>"No of EHS training for others",
            "training_total_employee"=>"Total no of employees in EHS Training",
            "training_total_other"=>"Total No of others in EHS training",
            "training_total_hour_employee"=>"Total EHS training hours for employees",
            "training_total_hour_other"=>"Total EHS training hours for others",

        );
        return $flag_ar;
    }

    /* New design of question add screen */

    public function mainSections($fvf_main_form_id)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_form_main_image_question,global_tag_id,is_hide_submit_btn,fvf_nc_approvers,nc_form_id,is_defaultans_accept")[0] ?? "";

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00"),"fvf_main_field_id,fvf_main_field_name");

        $data['sections'] = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id);
        
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['mainform_data'] = $mainform;

        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms",array("module_id"=>$this->module_id,"deleted_at"=>"0000-00-00 00:00:00","flowdata !="=>""),"fvf_main_form_id,fvf_main_form_name") ?? array();
        $data['forms'] = $forms;

        $data['global_tags'] = $this->FormViaFormMainModel->globalTagsForChecksheet(array("fvf_main_form_id"=>$fvf_main_form_id,"module_id"=>$this->module_id));

        $this->load->view('form_via_form/main/new/form_via_form_main_field_sections',$data);
    }

    public function mainSectionStore()
    {
        $fvf_section_name = trim($this->input->post("fvf_section_name"));
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if(!$fvf_section_name || !$fvf_main_form_id){
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $section_already = $this->Sitefunction->fetchData("form_via_form_main_sections",array("deleted_at"=>"0000-00-00 00:00:00","fvf_main_form_id"=>$fvf_main_form_id,"fvf_section_name"=>$fvf_section_name),"fvf_section_id")[0] ?? "";

        if($section_already){
            $this->session->set_flashdata('error', 'Section already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $sectionData = array(
            "fvf_section_name"=>trim($fvf_section_name),
            "fvf_main_form_id"=>$fvf_main_form_id,
            "created_at"=>CURRENT_DATETIME
        );
        $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections",$sectionData);

        $section_up = array("order_sequence"=>$sectionID);
        $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$sectionID,$section_up);

        $this->session->set_flashdata('success', 'Section Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);

    }

    public function mainSectionQuestions($fvf_main_form_id,$fvf_section_id)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$fvf_main_form_id),"fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet")[0] ?? "";

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $array_arg = array("company_id"=>$this->company_id,"global_tag_type"=>"question","id"=>$fvf_main_field_id,"fvf_main_form_id"=>$fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);

        $array_arg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);

        $userArg = array("company_id"=>$this->company_id,"module_id"=>$this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['mainform_data'] = $mainform;

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules",array("module_type"=>"form_via_form","deleted_at"=>"0000-00-00 00:00:00","company_id"=>$this->company_id,"module_status"=>0),"module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */

        $section_list = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id,$fvf_section_id);
        $data['section_list'] = $section_list;

        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id"=>$this->company_id,"label_type"=>"infra"));
        /* end */

        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$fvf_section_id),'fvf_section_id,fvf_section_name')[0] ?? "";

        $this->load->view('form_via_form/main/new/form_via_form_main_field_new_sectionwise',$data);
    }

    public function mainSectionDelete($fvf_section_id){
        $section_data = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$fvf_section_id),'fvf_main_form_id')[0] ?? "";
        if(!$fvf_section_id || !$section_data){
            $this->session->set_flashdata('error', 'Delete error.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        $is_deleted = $this->FormViaFormMainModel->deleteQuestionsFromSection($fvf_section_id, $section_data->fvf_main_form_id);
        $delete_section = array("deleted_at"=>CURRENT_DATETIME);
        $this->Sitefunction->updateData("form_via_form_main_sections","fvf_section_id",$fvf_section_id,$delete_section);
        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function exportQuestionExcel($form_id){
        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_id),"fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        if(!$formdata){
            return;
        }
        $this->load->library("excel");
        $object = new PHPExcel();
        $object->setActiveSheetIndex(0);

        $sections = $this->FormViaFormMainModel->mainformSections($form_id);

        $table_columns = array("section_name","question_name","question_image","answer_type","question_options","option_image","question_info1","question_info2","question_info3","question_info4","question_info5","is_hide_question","critical_point_mapping","display_info_question","image_attachment","image_attachment_mandatory","show_external_view","is_remark","is_number_value","is_NC");
        $column = 0;
        foreach($table_columns as $field){
            $object->getActiveSheet()->setCellValueByColumnAndRow($column, 1, $field);
            $column++;
        }

        $excel_row = 2;
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn();
        
        foreach ($sections as $key_a => $value_a) {
            $sectionQues = $this->FormViaFormMainModel->fvfQuestionListSectionWise($form_id,$value_a->fvf_section_id);
            foreach($sectionQues as $value){
                $object->getActiveSheet()->setCellValueByColumnAndRow(0, $excel_row, $value_a->fvf_section_name);
                $object->getActiveSheet()->setCellValueByColumnAndRow(1, $excel_row, $value->fvf_main_field_name);
                $object->getActiveSheet()->setCellValueByColumnAndRow(2, $excel_row, $value->fvf_main_field_image);
                $object->getActiveSheet()->setCellValueByColumnAndRow(3, $excel_row, $value->fvf_main_field_type);
                //get Options
                $question_options = $this->getFieldOptionsExcelExport($value->fvf_main_field_id,$value->fvf_main_field_type);
                $object->getActiveSheet()->setCellValueByColumnAndRow(4, $excel_row, $question_options->options);
                $object->getActiveSheet()->setCellValueByColumnAndRow(5, $excel_row, $question_options->option_images);
                //end
                $object->getActiveSheet()->setCellValueByColumnAndRow(6, $excel_row, $value->fvf_main_field_info);
                $object->getActiveSheet()->setCellValueByColumnAndRow(7, $excel_row, $value->fvf_main_field_info2);
                $object->getActiveSheet()->setCellValueByColumnAndRow(8, $excel_row, $value->fvf_main_field_info3);
                $object->getActiveSheet()->setCellValueByColumnAndRow(9, $excel_row, $value->fvf_main_field_info4);
                $object->getActiveSheet()->setCellValueByColumnAndRow(10, $excel_row, $value->fvf_main_field_info5);
                $object->getActiveSheet()->setCellValueByColumnAndRow(11, $excel_row, $value->is_hide_question);
                $object->getActiveSheet()->setCellValueByColumnAndRow(12, $excel_row, $value->is_critical_point_mapping);
                $object->getActiveSheet()->setCellValueByColumnAndRow(13, $excel_row, $value->is_info_display_view);
                $object->getActiveSheet()->setCellValueByColumnAndRow(14, $excel_row, $value->image_attachment);
                $object->getActiveSheet()->setCellValueByColumnAndRow(15, $excel_row, $value->image_attachment_mandatory);
                $object->getActiveSheet()->setCellValueByColumnAndRow(16, $excel_row, $value->show_external_view_flag);
                $object->getActiveSheet()->setCellValueByColumnAndRow(17, $excel_row, $value->is_answer_remark);
                $object->getActiveSheet()->setCellValueByColumnAndRow(18, $excel_row, $value->is_number_value);
                $object->getActiveSheet()->setCellValueByColumnAndRow(19, $excel_row, $value->is_nc_flag);
                
                $excel_row++;
            }
        }
        //download code
        $name = $formdata->fvf_main_form_name." Questions";
        $object_writer = PHPExcel_IOFactory::createWriter($object, 'Excel5');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="'.$name.'.xls"');
        $object_writer->save('php://output');
    }
    function getFieldOptionsExcelExport($fvf_main_field_id,$fvf_main_field_type){
        $query = $this->db->query("SELECT 
            GROUP_CONCAT(fvf_main_field_option_name SEPARATOR '##') as options,
            GROUP_CONCAT( CASE WHEN (fvf_main_field_option_image IS NOT NULL OR fvf_main_field_option_image !='') THEN fvf_main_field_option_image ELSE 'N/A' END SEPARATOR '##') as option_images 
            FROM form_via_form_main_field_options WHERE fvf_main_field_id = ".$fvf_main_field_id." AND fvf_main_field_type = '".$fvf_main_field_type."' AND deleted_at = '0000-00-00 00:00:00'");
        return $query->num_rows() > 0 ? $query->row() : "";
    }

    public function isHideSubmitBtnFlag(){
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hide_submit_btn"=>$value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        redirect($_SERVER['HTTP_REFERER']);
    }

    /* Planned value*/
    public function plannedValueView($question_id){
        $filteryear = $this->input->get("filteryear");
        $data['question_data'] = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$question_id),"fvf_main_field_name,fvf_main_field_id,fvf_section_id,fvf_main_form_id")[0] ?? "";
        if(!$data['question_data']){
            redirect($_SERVER['HTTP_REFERER']);
        }
        $years = $this->FormViaFormMainModel->financialYears();
        $current_year = $filteryear ? $filteryear : $years[end($years)];
        $data['years'] = $years;
        $data['current_year'] = $current_year;
        $data['question_id'] = $question_id;
        $data['monthly_planned'] = $this->FormViaFormMainModel->getMonthlyPlannedQuestionWise($question_id,$current_year);
        $this->load->view("form_via_form/main/new/form_via_form_main_field_planned_value",$data);
    }
    public function plannedValueStore(){
        $planned_value = $this->input->post("planned_value");
        $question_id = $this->input->post("question_id");
        
        $plan_minimim = $this->input->post("plan_minimim");  
        $plan_maximum = $this->input->post("plan_maximum"); 


        if(!$question_id || !$planned_value){
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        foreach($planned_value as $month_year => $value):
            $planned_data = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year),'id,planned_value')[0] ?? "";
            if($planned_data){
                $update_d = array("planned_value"=>$value,"plan_minimim"=>$plan_minimim[$month_year],"plan_maximum"=>$plan_maximum[$month_year],"updated_at"=>CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_field_plannedvalues","id",$planned_data->id,$update_d);
            }else{
                if($value){
                    $insert_ar = array(
                        "question_id"=>$question_id,
                        "monthyear"=>$month_year,
                        "planned_value"=>$value,
                        "plan_minimim"=>$plan_minimim[$month_year],
                        "plan_maximum"=>$plan_maximum[$month_year],
                        "created_at"=>CURRENT_DATETIME
                    );
                    $this->Sitefunction->insertData("form_via_form_main_field_plannedvalues",$insert_ar);
                }
            }
        endforeach;

        redirect($_SERVER['HTTP_REFERER']);
    }
    /* end */

    public function ncapproverStore()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_nc_approvers = $this->input->post("fvf_nc_approvers");
        if($fvf_main_form_id){
            $fvf_nc_approvers = $fvf_nc_approvers ? implode(',',$fvf_nc_approvers) : null;
            $updateArray = array("fvf_nc_approvers"=>$fvf_nc_approvers);
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$updateArray);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function ncformStore(){
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $nc_form_id = $this->input->post("nc_form_id");
        if($fvf_main_form_id){
            $updateArray = array("nc_form_id"=>$nc_form_id ?? NULL);
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$updateArray);
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function defaultAnsAcceptStore(){
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_defaultans_accept"=>$value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_check);
        redirect($_SERVER['HTTP_REFERER']);
    }
}

?>
