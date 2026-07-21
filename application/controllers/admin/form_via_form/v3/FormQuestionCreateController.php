<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
Created by : kiran-designx
Date : 12-12-2025
Des : Used for question create functionality v3 - Template Table Design
Hash : #fvfQuestionCreateTableDesignV3
*/

// For specific long-running scripts
set_time_limit(0); // No time limit
ini_set('max_execution_time', 0);
ini_set('display_errors', 0);
error_reporting(E_ALL);

class FormQuestionCreateController extends CI_Controller {
    
    protected $user_id;
    protected $module_id;
    protected $company_id;
    protected $user_role;

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->group_id = $this->session->userdata("is_user_logged_in")['group_id'];

        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
    }
    
    public function create_question($form_id,$section_id){

        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status,is_section_wise_audit,is_section_show");
        if(!$formData){
            show_error('Form not found', 404);
            die;
        }
        $sectionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_sections", array("fvf_section_id" => $section_id, "fvf_main_form_id" => $form_id), "fvf_section_name,fvf_section_id");
        if(!$sectionData){
            show_error('Section not found', 404);
            die;
        }
        
        $questions = $this->getQuestions($form_id,$section_id);

        //@kiran@20022026 - Improvement - Add user-persona specific checks in new table UI question screen
        $allowQuestionCreation = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $this->group_id,
            "screen_slug" => 'workflow_control',
            "access_level_slug" => 'workflow_control_qscreate'
        ));
        //end@kiran@20022026

        $data = array();
        $data['form_id'] = $form_id;
        $data['section_id'] = $section_id;
        $data['formData'] = $formData;
        $data['sectionData'] = $sectionData;
        $data['existing_questions'] = $questions;
        $data['allowQuestionCreation'] = $allowQuestionCreation;
        $this->load->view('form_via_form/main/new/v3/question_create_v3',$data);
    }

    function getQuestions($form_id,$section_id,$notid=null){
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $form_id);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where('deleted_at', 0);
        $this->db->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC");
        $query = $this->db->get();
        return $query->result();
    }
    function drillDownRelationalQuestions($form_id,$section_id,$notID,$is_section_wise_audit){
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $form_id);
        if($is_section_wise_audit){
            $this->db->where('fvf_section_id', $section_id);
        }
        $this->db->where('deleted_at', 0);
        $this->db->where('fvf_main_field_id !=',$notID);
        $this->db->where('is_hide_question',0);
        $this->db->where_in('fvf_main_field_type',['Api','DrillDown','Dropdown']);
        $this->db->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC");
        $query = $this->db->get();
        return $query->result();
    }
    function get_answer_options($field_id){
        $this->db->select('*,fvf_main_field_option_name as ans_option_name,fvf_main_field_option_id as ans_option_id');
        $this->db->from('form_via_form_main_field_options');
        $this->db->where('fvf_main_field_id', $field_id);
        $this->db->where('deleted_at', 0);
        $this->db->order_by('fvf_main_field_option_id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_question_row_template()
    {
        $row_number = $this->input->post('row_number');
        if (!$row_number) {
            // Generate a unique ID for new rows
            $row_number = time() . rand(100, 999);
        }
        // Generate a temporary field ID for new rows
        $temp_field_id = 'temp_' . time();
        $data['row_number'] = $row_number;
        $data['question_data'] = null;
        // Load the template view
        $this->load->view('form_via_form/main/new/v3/question_row_template', $data);
    }
    
    public function get_answer_settings($field_id)
    {
        $answer_type = $this->input->post('answer_type');
        $question_id = $this->input->post('question_id') ?: $field_id;
        
        // Load question data from database
        $question_data = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", array("fvf_main_field_id" => $question_id), "*");
        
        // Load answer options if exists
        $answer_options = [];
        if (in_array($answer_type, ['Radio', 'Dropdown', 'Checkbox'])) {
            $answer_options = $this->get_answer_options($field_id);
        }

        // @kiran@07042026#ncformoptionwise - FR - To trigger different CAPA forms on the basis of option selected for a question. In case of NG selection, CAPA_1 to be triggered, and in case of OK-OPFI selection CAPA_2 to be selected.
        $nc_forms = [];
        if (in_array($answer_type, ['Radio', 'Dropdown'])) {
            $this->load->model('FormViaFormMainModel');
            $nc_forms = $this->FormViaFormMainModel->get_nc_forms([
                "company_id" => $this->company_id,
                "module_id" => $this->module_id
            ]);
        }
        // end@kiran@07042026#ncformoptionwise

        //@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $question_data->fvf_main_form_id), "fvf_main_form_id,enable_conditional_sections,is_section_wise_audit");
        $allow_next_section_selection = $formData->enable_conditional_sections == 1 ? 1 : 0;
        $sections = [];
        if($allow_next_section_selection){
            $sections = $this->Sitefunction->fetchData("form_via_form_main_sections", array("fvf_main_form_id" => $question_data->fvf_main_form_id,"fvf_section_id !=" => $question_data->fvf_section_id,"deleted_at" => 0), "fvf_section_id,fvf_section_name");
        }
        //end@kiran@20012026#conditionalsectionopen

        //@kiran@20022026 - Improvement - Add user-persona specific checks in new table UI question screen
        $allowQuestionCreation = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $this->group_id,
            "screen_slug" => 'workflow_control',
            "access_level_slug" => 'workflow_control_qscreate'
        ));
        //end@kiran@20022026
        
        // Prepare data for template
        $data = [
            'field_id' => $field_id,
            'user_id' => $this->user_id,
            'token' => $this->session->userdata("is_user_logged_in")['token'] ?? false,
            'question_id' => $question_id,
            'answer_type' => $answer_type,
            'question_data' => $question_data,
            'answer_options' => $answer_options,
            'nc_forms' => $nc_forms,
            'modal_title' => $answer_type,
            'formData' => $formData,
            'sections' => $sections,
            'allow_next_section_selection' => $allow_next_section_selection,
            'allowQuestionCreation' => $allowQuestionCreation,
        ];
        
        // Load the specific settings template
        if(in_array($answer_type, ['Dropdown'])) {
            $template_name = 'dropdown_settings';
        } else if(in_array($answer_type, ['Radio'])) {
            $template_name = 'radio_settings';
        } else if(in_array($answer_type, ['Checkbox'])) {
            $template_name = 'checkbox_settings';
        } else if(in_array($answer_type, ['Textbox'])) {
            $template_name = 'textbox_settings';
        } else if(in_array($answer_type, ['Resource','Material','sku','User'])) {
            if($answer_type == 'Resource'){
                $this->load->model('LocationModel');
                $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
                $answer_options = $this->LocationModel->getResourceListCompanyWise($array_arg);
                $data['answer_options'] = $answer_options ? $answer_options : [];
            }
            if($answer_type == 'Material'){
                $this->load->model('MaterialModel');
                $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
                $answer_options = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);
                $data['answer_options'] = $answer_options ? $answer_options : [];
            }
            if($answer_type == 'sku'){
                $this->load->model('MaterialModel');
                $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
                $answer_options = $this->MaterialModel->getAssignedMaterialsNew($array_arg);
                $data['answer_options'] = $answer_options ? $answer_options : [];
            }
            if($answer_type == 'User'){
                $this->load->model('User');
                $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
                $answer_options = $this->User->getUserlistResponsiblity($array_arg);
                $data['answer_options'] = $answer_options ? $answer_options : [];
            }
            $template_name = 'resource_material_user_sku_settings';
        } else if(in_array($answer_type, ['QrCode','QrBarCode','SpecialBarcode'])) {
            if($answer_type == 'QrCode'):
                $qrConfig = $this->db->select('parameter_value')
                     ->from('form_via_form_main_field_configurations')
                     ->where('question_id', $question_id)
                     ->where('configuration_type', 'is_view_info_button')
                     ->get()
                     ->row();
                $data['is_view_info_button'] = $qrConfig ? $qrConfig->parameter_value : 0;
            endif;
            if($answer_type == 'QrBarCode'):
                $qr_checklist = $this->Sitefunction->fetchData("form_via_form_main_forms", 
                    array(
                        "module_id" => $this->module_id, 
                        "deleted_at" => 0, 
                        "is_secondary" => 0,
                        "is_informationform" => 0,
                        "flowdata !=" => '',
                        "fvf_main_form_status" => 0,
                        "fvf_main_form_name !=" => '',
                    ),
                    "fvf_main_form_id,fvf_main_form_name");
                $data['qr_checklist'] = $qr_checklist;
            endif;
            if($answer_type == 'SpecialBarcode'):
                $fvf_modules = $this->Sitefunction->fetchData(
                    "modules", 
                    array(
                        "module_type" => "form_via_form", 
                        "deleted_at" => 0, 
                        "company_id" => $this->company_id, 
                        "module_status" => 0
                    ), "module_id,module_name");
                $data['fvf_modules'] = $fvf_modules;
            endif;
            $template_name = 'qrcode_settings';
        } else if(in_array($answer_type, ['Linked'])) {
            if($answer_type == 'Linked'):
                $fvf_modules = $this->Sitefunction->fetchData(
                    "modules",
                    array(
                        "module_type" => "form_via_form", 
                        "deleted_at" => 0, 
                        "company_id" => $this->company_id, 
                        "module_status" => 0
                    ), "module_id,module_name");
                $data['fvf_modules'] = $fvf_modules;
            endif;
            $template_name = 'linkedanswer_settings';
        } else if(in_array($answer_type, ['Api','DrillDown','scan_to_api'])) {
            if($answer_type == 'DrillDown'):
                $relational_data = $this->drillDownRelationalQuestions($question_data->fvf_main_form_id,$question_data->fvf_section_id,$question_data->fvf_main_field_id,$formData->is_section_wise_audit);
                $data['relational_data'] = $relational_data;
            endif;
            $template_name = 'apianswer_settings';
        } else {
            $template_name = 'other_option_settings';
        }
        $settings_content = $this->load->view('form_via_form/main/new/v3/field_option/' . $template_name, $data, TRUE);
        
        // Load the common modal layout
        $modal_data = [
            'field_id' => $field_id,
            'answer_type' => $answer_type,
            'modal_title' => $answer_type,
            'modal_content' => $settings_content
        ];
        
        echo $this->load->view('form_via_form/main/new/v3/settings_modal_layout', $modal_data, TRUE);
    }

    public function get_information_settings($field_id)
    {
        $answer_type = $this->input->post('answer_type');
        $question_id = $this->input->post('question_id') ?: $field_id;
        
        // Load question data from database
        $question_data = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", array("fvf_main_field_id" => $question_id), "*,fvf_main_field_id as question_id,fvf_main_field_type as answer_type");
        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $question_data->fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status,is_section_wise_audit,is_section_show,module_id,company_id");
        
        $ncapprovers = $this->getNCApprovers($formData->company_id,$formData->module_id);
        $question_tags = $this->getQuestionTags($formData->company_id,$formData->module_id);
        $Esgflags = $this->esgReportFlags();

        // Drilldown Answer type related tab
        $aPIDataTabStyle = $question_data->fvf_main_field_type == 'DrillDown' ? true : false; 

        //@kiran@20022026 - Improvement - Add user-persona specific checks in new table UI question screen
        $allowQuestionCreation = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $this->group_id,
            "screen_slug" => 'workflow_control',
            "access_level_slug" => 'workflow_control_qscreate'
        ));
        //end@kiran@20022026
        
        // Load the common modal layout
        $modal_data = [
            'field_id' => $question_data->fvf_main_field_id ?? 'new',
            'modal_title' => $question_data->fvf_main_field_name ?? 'New Question',
            'answer_type' => $question_data->fvf_main_field_type ?? 'Textbox',
            'qvalue' => $question_data, // The question data object
            'mainform_data' => $formData ?? null,
            'aPIDataTabStyle' => $aPIDataTabStyle ?? 'none',
            'Esgflags' => $Esgflags ?? [],
            'question_tags' => $question_tags ?? [],
            'ncapprovers' => $ncapprovers ?? [],
            'allowQuestionCreation' => $allowQuestionCreation,
        ];

        echo $this->load->view('form_via_form/main/new/v3/information_modal_layout', $modal_data, TRUE);
    }
    function getNCApprovers($company_id,$module_id){
        $this->db->select("CONCAT(firstname,' ',lastname) as name,user_id,user_type,user_designation,department");
        $this->db->from('users');
        $this->db->where('(user_role > 2 AND user_role !=4)');
        $this->db->where('deleted_at',0);
        $this->db->where('company_id',$company_id);
        $this->db->where("FIND_IN_SET($module_id, user_modules) > 0");
        $this->db->where('user_status',0);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }
    function getQuestionTags($company_id,$module_id){
        $this->db->select("global_tag_id,global_tag_name");
        $this->db->from('global_tags');
        $this->db->where("company_id",$company_id);
        $this->db->where("global_tag_type",'question');
        $this->db->where("FIND_IN_SET({$module_id}, module_id)", null, false);
        $this->db->where("deleted_at",0);
        $res = $this->db->get();
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }
    function esgReportFlags()
    {

        $flag_ar = array(

            "first_aid" => "First Aid Question",
            "rwc" => "RWC",
            "mtc" => "MTC",
            "lta" => "LTA",
            "man_hours_worked" => "Man Hours Worked",

            "production_mt" => "Total Production volume (MT)",
            "production_case" => "Production Volume (Case)",
            "production_each" => "Production Volume (Each)",

            "electricity_renewable" => "Electricity Renewable",
            "electricity_non_renewable" => "Electricity non-renewable",

            "fuel_renewable" => "Fuel Renewable",
            "fuel_non_renewable" => "Fuel non-renewable",

            "water_withdrawn" => "Water withdrawn",
            "water_consumption" => "Water Consumption",
            "effluent_generated" => "Effluent Generated",
            "effluent_recycled" => "Effluent Recycled",

            "waste_sludge" => "Waste STP/ETP Sludge",
            "waste_hazardous" => "Others hazardous waste",
            "waste_plastic" => "Plastic waste (Non-hazardous)",
            "waste_solid" => "Other Solid waste",

            "training_total_ehs_employee" => "Number of EHS training for employees",
            "training_total_ehs_other" => "No of EHS training for others",
            "training_total_employee" => "Total no of employees in EHS Training",
            "training_total_other" => "Total No of others in EHS training",
            "training_total_hour_employee" => "Total EHS training hours for employees",
            "training_total_hour_other" => "Total EHS training hours for others",

        );
        return $flag_ar;
    }
    
    public function deleteQuestion() {
        $question_id = $this->input->post('question_id');
        
        if (!$question_id) {
            echo json_encode(['success' => false, 'message' => 'Question ID is required']);
            return;
        }
        
        // Validate module access if needed
        // $this->UrlAccessModel->validateModuleAccess();
        
        $deleteUp = ["deleted_at" => CURRENT_DATETIME];
        
        try {
            
            // Actually perform the delete/soft delete
            $result = $this->Sitefunction->updateData(
                "form_via_form_main_fields", 
                "fvf_main_field_id", 
                $question_id, 
                $deleteUp
            );

            
            if ($result) {
                
                // Also delete from if blocks
                $this->Sitefunction->updateData("form_via_form_if_blocks", "question_id", $question_id, $deleteUp);
                
                # ActivityLog
                $logData = [
                    "action" => "delete",
                    "table_name" => "form_via_form_main_fields",
                    "table_id" => $question_id,
                    "log_type" => 'fvf_question_delete',
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                
                echo json_encode(['success' => true, 'message' => 'Question deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete question']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    public function storeQuestion() {

        // In your controller's store method
        $form_id = $this->input->post('form_id');
        $section_id = $this->input->post('section_id');
        $field_ids = $this->input->post('field_id');
        $names = $this->input->post('name');
        $types = $this->input->post('type');
        $tag_ids = $this->input->post('tag_id');

        // Map of new_field_id => source_field_id for clone rows
        $clone_source_ids = $this->input->post('clone_source_id') ?: [];

        foreach ($field_ids as $index => $field_id) {

            $sanitized_question = str_replace(array('-->', '<--'), '', trim($names[$index]));
            if(!$sanitized_question)continue;
            
            if (strpos($field_id, 'new_') === 0) {
                $ques_data = array(
                    "fvf_main_form_id" => $form_id,
                    "fvf_section_id" => $section_id,
                    "fvf_main_field_type" => $types[$index] ?? 'Textbox', 
                    "universal_tag_id" => $tag_ids[$index] ? $tag_ids[$index] : null,
                    "fvf_main_field_name" => trim($sanitized_question),
                    "fvf_main_field_nc_name" => "",
                    "fvf_main_field_mask_name" => "",
                    "global_tag_id" => 0,
                    "is_nc_label_first" => 0,
                    "is_nc_label_second" => 0,
                    "is_nc_label_third" => 0,
                    "is_nc_label_fourth" => 0,
                    "scoring_min_range" => 0,
                    "scoring_max_range" => 0,
                    "scoring_step_range" => 0,
                    "is_critical_point_mapping" => 0,
                    "show_external_view_flag" => 0,
                    "is_camera_only" => 0,
                    "is_answer_image" => 0,
                    "image_attachment_mandatory" => 0,
                    "question_resources" => '',
                    "question_material" => '',
                    "question_user" => '',
                    "is_answer_remark" => '',
                    "is_nc_flag" => 0,
                    "is_improvement" => 0,
                    "is_task_completion_image_required" => 0,
                    "is_dynamic_completion_date" => 0,
                    "is_autofill_answer" => 0,
                    "is_value" => NULL,
                    "api_url" => NULL,
                    "api_param_name" => NULL,
                    "api_parameters" => '',
                    "fvf_max_question_number" => '',
                    "is_displayIn_QR" => NULL,
                    "displayIngreaterEqual" => 0,
                    "displayInlesserEqual" => 0,
                    "linked_module_id" => '',
                    "linked_checksheet_id" => '',
                    "linked_question_id" => '',
                    "linked_range_type" => '',
                    "special_barcode_module_id" => '',
                    "special_barcode_checksheet_id" => '',
                    "special_barcode_question_id" => '',
                    "special_barcode_parameters" => '',
                    "is_concern_question" => 0,
                    "is_rpn_question" => 0,
                    "esg_report_flag" => null,
                    "esg_answer_formula" => null,
                    "is_hide_question" => 0,
                    "api_view_type" => '',
                    "number_min_range" => NULL,
                    "number_max_range" => NULL,
                    "is_remark_outrange" => 0,
                    "is_answer_remark_required" => NULL,
                    "is_value_operation" => 1,
                    "is_option_shuffle" => NULL,
                    "is_local_directory" => NULL,
                    "local_directory_path" => NULL,
                    "is_value_approval" => NULL,
                    "is_fetchqty_btn" => NULL,
                    "is_energy_consumption_formula" => NULL,
                    "is_energy_difference_report" => NULL,
                    "is_submit_onselect" => NULL,
                    "is_na" => 0,
                    "is_countermeasure_required" => 0,
                    "is_targetdate_required" => 0,
                    "is_nc_hold" => NULL,
                    "is_qrcode_answer" => 0,
                    "is_qrcode_showalert" => 0,
                    "qr_linked_checksheet_id" => '',
                    "qr_linked_question_id" => '',
                    "radio_viewtype" => 0,
                    "is_outrange_nc_enabled" => 0,
                    "created_at" => CURRENT_DATETIME
                );
                $new_field_id = $this->Sitefunction->insertData("form_via_form_main_fields", $ques_data);

                // If this new question was cloned from an existing one, copy its flags and options
                if (!empty($clone_source_ids[$field_id]) && $new_field_id) {
                    $this->cloneSourceField($new_field_id, (int)$clone_source_ids[$field_id], $types[$index] ?? 'Textbox');
                }
            } else {
                // Existing question - update only the 5 basic fields
                $update_data = array(
                    "fvf_main_form_id" => $form_id,
                    "fvf_section_id" => $section_id,
                    "fvf_main_field_type" => $types[$index] ?? 'Textbox', 
                    "universal_tag_id" => $tag_ids[$index] ? $tag_ids[$index] : null,
                    "fvf_main_field_name" => trim($sanitized_question),
                    "updated_at" => CURRENT_DATETIME
                );
                $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id" , $field_id, $update_data);

                //@kiran@22122025 - Improvement :While adding question, If options once entered lets for say radio, but If I change the answer type to checkbox or dropdown, the options should remain as it is.
                if(in_array($types[$index],['Dropdown','Radio','Checkbox'])){
                    $updateOpn = [
                        'fvf_main_field_type' => $types[$index],
                        'updated_at' => CURRENT_DATETIME
                    ];
                    $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_id" , $field_id, $updateOpn);
                }
                //end@kiran
                //@kiran@31122025 - Remove options if it is not Dropdown/Radio/Checkbox
                if(!in_array($types[$index],['Dropdown','Radio','Checkbox'])){
                    $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_id" , $field_id, array("deleted_at" => CURRENT_DATETIME));
                }
                //end@kiran
            }
        }

        $this->session->set_flashdata('success', 'Questions created Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    /* ----------------------------------- Clone helper --------------------------------*/
    /**
     * Copy flags (settings) and answer options from a source question to a newly inserted question.
     * Called by storeQuestion when saving a cloned row.
     */
    private function cloneSourceField($new_field_id, $source_field_id, $answer_type) {

        // --- Copy flags/settings ---
        $source = $this->db
            ->get_where('form_via_form_main_fields', ['fvf_main_field_id' => $source_field_id])
            ->row_array();

        if ($source) {
            // Skip identity, basic, and timestamp columns — those are already set on the new row
            $skip = [
                'fvf_main_field_id', 'fvf_main_form_id', 'fvf_section_id',
                'fvf_main_field_type', 'fvf_main_field_name', 'universal_tag_id',
                'fvf_main_field_nc_name', 'fvf_main_field_mask_name',
                'order_sequence', 'created_at', 'updated_at', 'deleted_at',
            ];
            $flags = array_diff_key($source, array_flip($skip));
            if (!empty($flags)) {
                $flags['updated_at'] = CURRENT_DATETIME;
                $this->Sitefunction->updateData('form_via_form_main_fields', 'fvf_main_field_id', $new_field_id, $flags);
            }
        }

        // --- Copy answer options (Radio / Dropdown / Checkbox) ---
        if (in_array($answer_type, ['Radio', 'Dropdown', 'Checkbox'])) {
            $source_options = $this->db
                ->where('fvf_main_field_id', $source_field_id)
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->get('form_via_form_main_field_options')
                ->result_array();

            $option_skip = ['fvf_main_field_option_id', 'fvf_main_field_id', 'created_at', 'updated_at', 'deleted_at'];

            foreach ($source_options as $option) {
                $new_option = array_diff_key($option, array_flip($option_skip));
                $new_option['fvf_main_field_id']   = $new_field_id;
                $new_option['fvf_main_field_type']  = $answer_type;
                $new_option['created_at']           = CURRENT_DATETIME;
                $this->Sitefunction->insertData('form_via_form_main_field_options', $new_option);
            }
        }
    }

    /* ----------------------------------- Answer options --------------------------------*/
    public function saveQuestionOptions() {
        // Set JSON header
        header('Content-Type: application/json');
        
        try {
            $field_id = $this->input->post('field_id');
            $answer_type = $this->input->post('answer_type');
            
            if (!$field_id) {
                echo json_encode(['success' => false, 'message' => 'Field ID is required']);
                return;
            }
            // Process based on answer type
            switch ($answer_type) {
                case 'Radio':
                case 'Checkbox':
                case 'Dropdown':
                    $this->saveOptionsWithType($field_id, $answer_type);
                    break;
                case 'Textbox':
                case 'Date':
                case 'Number':
                case 'Scoring':
                case 'Bluetooth':
                case 'Attachment':
                case 'MultipleImage':
                case 'Resource':
                case 'Material':
                case 'sku':
                case 'User':
                case 'QrCode':
                case 'QrBarCode':
                case 'SpecialBarcode':
                case 'Linked':
                    $this->saveRangeFieldOptions($field_id , $answer_type);
                    break;
                case 'Api':
                case 'DrillDown':
                case 'scan_to_api': //@kiran@02012026#scantoapi
                    $this->saveApiFieldOptions($field_id , $answer_type);
                    break;
                case 'Time':
                    $this->saveTime($field_id , $answer_type);
                    break;
                default:
                    echo json_encode(['success' => false, 'message' => 'Unsupported answer type: ' . $answer_type]);
                    return;
            }
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    private function saveOptionsWithType($field_id, $answer_type) {
        // Get all posted data
        $radio_viewtype = $this->input->post('radio_viewtype');
        $answer_options = $this->input->post('answer_option');
        $ans_option_values = $this->input->post('ans_option_value');
        $is_notok_flags = $this->input->post('is_notok_flag');
        $is_option_remark_required = $this->input->post('is_option_remark_required');
        $enable_color_code_flags = $this->input->post('enable_color_code_flag');
        $is_color_flags = $this->input->post('is_color_flag');
        $removed_option_ids = $this->input->post('removed_option_ids');
        
        //@kiran@20012026#conditionalsectionopen
        $next_section_ids = $this->input->post('next_section_id');
        $is_conditional_section_qn = $this->input->post('is_conditional_section_qn');

        //@kiran@07042026#ncformoptionwise
        $option_nc_form_ids = $this->input->post('option_nc_form_id');
        //end@kiran@07042026#ncformoptionwise
        
        // Update main question field if it has viewtype (Radio specific)
        if ($answer_type === 'Radio') {
            $update_data = [
                'radio_viewtype' => $radio_viewtype ? 1 : 0,
                'is_conditional_section_qn' => $is_conditional_section_qn ? 1 : 0,
                'updated_at' => CURRENT_DATETIME
            ];
            $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $field_id, $update_data);
        }
        if($answer_type === 'Dropdown'){
            $update_data = [
                'is_conditional_section_qn' => $is_conditional_section_qn ? 1 : 0,
                'updated_at' => CURRENT_DATETIME
            ];
            $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $field_id, $update_data);
        }
        
        // Get existing option IDs from database
        $existing_options = $this->Sitefunction->fetchData(
            "form_via_form_main_field_options", 
            ['fvf_main_field_id' => $field_id], 
            'fvf_main_field_option_id'
        );
        
        $existing_option_ids = [];
        foreach ($existing_options as $option) {
            $existing_option_ids[] = $option->fvf_main_field_option_id;
        }
        
        // Process deleted options
        $deleted_ids = [];
        if (!empty($removed_option_ids)) {
            $deleted_ids = array_filter(explode(',', $deleted_options));
            foreach ($deleted_ids as $deleted_id) {
                if (is_numeric($deleted_id)) {
                    $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_option_id", $deleted_id);
                }
            }
        }
        
        $processed_ids = [];
        
        // Handle options - both new and existing
        if (!empty($answer_options)) {
            foreach ($answer_options as $option_id => $option_name) {
                
                // Skip empty option names
                if (empty(trim($option_name))) {
                    continue;
                }
                
                $option_data = [
                    'fvf_main_field_option_name' => trim($option_name),
                    'fvf_main_field_option_value' => isset($ans_option_values[$option_id]) ? trim($ans_option_values[$option_id]) : '',
                    'fvf_main_field_type' => $answer_type,
                    'is_notok_flag' => isset($is_notok_flags[$option_id]) ? 1 : 0,
                    'is_option_remark_required' => isset($is_option_remark_required[$option_id]) ? 1 : 0,
                    'enable_color_code_flag' => isset($enable_color_code_flags[$option_id]) ? 1 : 0,
                    'is_color_flag' => isset($is_color_flags[$option_id]) ? $is_color_flags[$option_id] : '#000000',
                    'next_section_id' => $is_conditional_section_qn == 1 ? (isset($next_section_ids[$option_id]) ? $next_section_ids[$option_id] : null) : null,
                    //@kiran@07042026#ncformoptionwise
                    'option_nc_form_id' => isset($option_nc_form_ids[$option_id]) ? $option_nc_form_ids[$option_id] : null,
                    //end@kiran@07042026#ncformoptionwise
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                                
                // Handle existing image removal
                if ($this->input->post('remove_existing_image['.$option_id.']')) {
                    $option_data['fvf_main_field_option_image'] = null;
                }
                
                if (is_numeric($option_id)) {
                    // Update existing option
                    $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $option_id, $option_data);
                    $processed_ids[] = $option_id;
                    $db_option_id = $option_id;
                } else {
                    // Insert new option
                    $option_data['fvf_main_field_id'] = $field_id;
                    $option_data['created_at'] = CURRENT_DATETIME;
                    $new_option_id = $this->Sitefunction->insertData("form_via_form_main_field_options", $option_data);
                    if ($new_option_id) {
                        $processed_ids[] = $new_option_id;
                        $db_option_id = $new_option_id; // Update for file upload
                    }
                }
                
                // Handle image upload //$db_option_id - id which is stored in db , $option_id - it will be like new_434343_34 first time when option is not stored
                $this->handleOptionImageUpload($option_id,$db_option_id);
            }
        }
        
        // Delete options that exist in DB but weren't processed and weren't explicitly deleted
        $options_to_delete = array_diff($existing_option_ids, array_merge($processed_ids, $deleted_ids));
        if (!empty($options_to_delete)) {
            foreach ($options_to_delete as $option_id_to_delete) {
                $deleted_at = array("deleted_at" => CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $option_id_to_delete, $deleted_at);
            }
        }
        
        echo json_encode([
            'success' => true, 
            'message' => ucfirst($answer_type) . ' options saved successfully',
            'field_id' => $field_id,
            'processed' => count($processed_ids),
            'deleted' => count($deleted_ids) + count($options_to_delete)
        ]);
    }
    private function handleOptionImageUpload($optionId, $dbOptionId): bool
    {
        // 1. Validate file upload exists and is valid
        $isFileUploaded = isset($_FILES['ans_option_image']['name'][$optionId]) && 
                        !empty($_FILES['ans_option_image']['name'][$optionId]);
        
        $hasNoUploadErrors = $_FILES['ans_option_image']['error'][$optionId] === 0;
        $hasValidFileSize = $_FILES['ans_option_image']['size'][$optionId] > 0;
        
        if (!$isFileUploaded || !$hasNoUploadErrors || !$hasValidFileSize) {
            return false;
        }

        // 2. Prepare upload data
        $uploadPath = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/option_image/';
        
        $fileData = [
            'name'     => $_FILES['ans_option_image']['name'][$optionId],
            'type'     => $_FILES['ans_option_image']['type'][$optionId],
            'tmp_name' => $_FILES['ans_option_image']['tmp_name'][$optionId],
            'error'    => $_FILES['ans_option_image']['error'][$optionId],
            'size'     => $_FILES['ans_option_image']['size'][$optionId]
        ];
        
        // 3. Upload file
        $_FILES['option_image_temp'] = $fileData;
        $fileName = $this->ImageUpload->file_upload($uploadPath, 'option_image_temp');
        unset($_FILES['option_image_temp']);
        
        if (!$fileName) {
            return false;
        }

        // 4. Update database
        $updateData = [
            'fvf_main_field_option_image' => $fileName,
            'updated_at' => CURRENT_DATETIME
        ];
        
        $this->Sitefunction->updateData(
            "form_via_form_main_field_options", 
            "fvf_main_field_option_id", 
            $dbOptionId, 
            $updateData
        );
        
        return true;
    }
    private function saveRangeFieldOptions($field_id, $answer_type){
        //Number
        $number_min_range = $this->input->post('number_min_range');
        $number_max_range = $this->input->post('number_max_range');
        $is_remark_outrange = $this->input->post('is_remark_outrange');
        $is_outrange_nc_enabled = $this->input->post('is_outrange_nc_enabled');

        //Scoring
        $scoring_min_range = $this->input->post('scoring_min_range');
        $scoring_max_range = $this->input->post('scoring_max_range');
        $scoring_step_range = $this->input->post('scoring_step_range');

        //Bluetooth
        $bluetooth_min_range = $this->input->post('bluetooth_min_range');
        $bluetooth_max_range = $this->input->post('bluetooth_max_range');

        //Date
        $past_days = $this->input->post('past_days');
        $future_days = $this->input->post('future_days');

        //This works for both Attachment & MultiImage answer type
        $multi_imageupload_limit = $this->input->post('multi_imageupload_limit');
        $is_multiimage_mandatory_required = $this->input->post('is_multiimage_mandatory_required');

        //Resoice
        $question_resources = $this->input->post('question_resources');

        //Material
        $question_material = $this->input->post('question_material');
        $is_value = $this->input->post('is_value');
        $is_fetchqty_btn = $this->input->post('is_fetchqty_btn');
        $is_value_approval = $this->input->post('is_value_approval');
        $is_value_operation = $this->input->post('is_value_operation');

        //Sku
        $question_sku = $this->input->post('question_sku');

        //User
        $question_user = $this->input->post('question_user');

        //Qrcode
        $qrcode_type = $this->input->post('qrcode_type');
        $is_view_info_button = $this->input->post('is_view_info_button');

        //QrBarCode
        $is_qrcode_answer = $this->input->post('is_qrcode_answer');
        $is_qrcode_showalert = $this->input->post('is_qrcode_showalert');
        $qr_linked_checksheet_id = $this->input->post('qr_linked_checksheet_id');
        $qr_linked_question_id = $this->input->post('qr_linked_question_id');

        //SpecialBarCode
        $special_barcode_module_id = $this->input->post('special_barcode_module_id');
        $special_barcode_checksheet_id = $this->input->post('special_barcode_checksheet_id');
        $special_barcode_question_id = $this->input->post('special_barcode_question_id');
        $special_barcode_parameters = $this->input->post('special_barcode_parameters');

        //Linked
        $linked_module_id = $this->input->post('linked_module_id');
        $linked_checksheet_id = $this->input->post('linked_checksheet_id');
        $linked_question_id = $this->input->post('linked_question_id');
        $linked_range_type = $this->input->post('linked_range_type');
        $is_sku_reference_field = $this->input->post('is_sku_reference_field');

        //Textbox
        $type_setting_value = $this->input->post('type_setting_value');
        
        if($answer_type == 'Number'):
            $updateQnData = [
                'number_min_range' => $number_min_range !=='' ? $number_min_range : 0,
                'number_max_range' => $number_max_range !=='' ? $number_max_range : 0,
                'is_remark_outrange' => $is_remark_outrange ? 1 : 0,
                'is_outrange_nc_enabled' => $is_outrange_nc_enabled ? 1 : 0,
                'is_number_range' => ($number_min_range != 0 || $number_max_range != 0) ? 1 : 0
            ];
        endif;

        if($answer_type == 'Scoring'):
            $updateQnData = [
                'scoring_min_range' => $scoring_min_range !=='' ? $scoring_min_range : 0,
                'scoring_max_range' => $scoring_max_range !=='' ? $scoring_max_range : 0,
                'scoring_step_range' => $scoring_step_range !=='' ? $scoring_step_range : 0,
            ];
        endif;

        if($answer_type == 'Bluetooth'):
            $updateQnData = [
                'number_min_range' => $bluetooth_min_range !=='' ? $bluetooth_min_range : NULL,
                'number_max_range' => $bluetooth_max_range !=='' ? $bluetooth_max_range : NULL,
            ];
        endif;

        if($answer_type == 'Date'){
            $updateQnData = [
                'past_days' => $past_days && $past_days <= 365 ? $past_days : 0,
                'future_days' => $future_days && $future_days <= 365 ? $future_days : 0,
            ];
        }

        if($answer_type == 'MultipleImage'):
            $updateQnData = [
                'multi_imageupload_limit' => $multi_imageupload_limit,
                'is_multiimage_mandatory_required' => $is_multiimage_mandatory_required ? 1 : 0
            ];
        endif;

        if($answer_type == 'Attachment'):
            $updateQnData = [
                'attachment_upload_limit' => $multi_imageupload_limit,
                'is_attachment_mandatory_required' => $is_multiimage_mandatory_required ? 1 : 0
            ];
        endif;

        if($answer_type == 'Resource'):
            $question_resources = is_array($question_resources) ? implode(',',array_filter($question_resources)) : '';
            $updateQnData = [
                'question_resources' => $question_resources
            ];
        endif;

        if($answer_type == 'Material'):
            $question_material = is_array($question_material) ? implode(',',array_filter($question_material)) : '';
            $updateQnData = [
                'question_material' => $question_material,
                'is_value' => $is_value ? 1 : 0,
                'is_fetchqty_btn' => $is_fetchqty_btn ? 1 : 0,
                'is_value_approval' => $is_value_approval ? 1 : 0,
                'is_value_operation' => $is_value_operation ? $is_value_operation :0 
            ];
        endif;

        if($answer_type == 'sku'):
            $question_sku = is_array($question_sku) ? implode(',',array_filter($question_sku)) : '';
            $updateQnData = [
                'question_sku' => $question_sku
            ];
        endif;

        if($answer_type == 'User'):
            $question_user = is_array($question_user) ? implode(',',array_filter($question_user)) : '';
            $updateQnData = [
                'question_user' => $question_user
            ];
        endif;
        
        if($answer_type == 'QrCode'):
            $updateQnData = [
                'qrcode_type' => $qrcode_type ? $qrcode_type : ''
            ];
            // Prepare QR code configuration data
            $qrCodeData = [
                'question_id' => $field_id,
                'question_type' => 'QrCode',
                'configuration_type' => 'is_view_info_button',
                'parameter_key' => '',
                'parameter_value' => $is_view_info_button ? 1 : NULL,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ];
            // Delete existing configuration for this question
            $this->db->delete('form_via_form_main_field_configurations', 
                ['question_id' => $field_id]
            );
            // Insert single configuration record
            $this->db->insert('form_via_form_main_field_configurations', $qrCodeData);
        endif;

        if($answer_type == 'QrBarCode'):
            $updateQnData = [
                'is_qrcode_answer' => $is_qrcode_answer ? 1 : 0,
                'is_qrcode_showalert' => $is_qrcode_showalert ? 1 : 0,
                'qr_linked_checksheet_id' => $qr_linked_checksheet_id ? $qr_linked_checksheet_id : NULL,
                'qr_linked_question_id' => $qr_linked_question_id ? $qr_linked_question_id : NULL
            ];
        endif;

        if($answer_type == 'SpecialBarcode'):
            $special_barcode_parameters = is_array($special_barcode_parameters) ? implode(',',array_filter($special_barcode_parameters)) : '';
            $updateQnData = [
                'special_barcode_module_id' => $special_barcode_module_id,
                'special_barcode_checksheet_id' => $special_barcode_checksheet_id,
                'special_barcode_question_id' => $special_barcode_question_id,
                'special_barcode_parameters' => $special_barcode_parameters,
            ];
        endif;
        
        if($answer_type == 'Linked'):
            $linked_question_id = is_array($linked_question_id) ? implode(',',array_filter($linked_question_id)) : '';
            $updateQnData = [
                'linked_module_id' => $linked_module_id,
                'linked_checksheet_id' => $linked_checksheet_id,
                'linked_question_id' => $linked_question_id,
                'linked_range_type' => $linked_range_type,
                'is_sku_reference_field' => $is_sku_reference_field
            ];
        endif;
        
        if($answer_type == 'Textbox'){
            $updateQnData = [
              'type_settings' => $type_setting_value ? $type_setting_value : 0
            ];
        }

        if(!empty($updateQnData)){
            $updateQnData['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $field_id, $updateQnData);
            echo json_encode(['success' => true, 'message' => 'Range options updated']);
        }
    }
    private function saveApiFieldOptions($field_id, $answer_type){
        //Api
        $api_url = $this->input->post('api_url');
        $api_view_type = $this->input->post('api_view_type');
        $api_param_name = $this->input->post('api_param_name');
        $api_parameters = $this->input->post('api_parameters');
        $api_exclude_same_option = $this->input->post('api_exclude_same_option');
        $allow_multiple_select = $this->input->post('allow_multiple_select'); //@mitesh@03022026#ApiMultipleSelect

        //DrillDown
        $is_answer_reference_audit = $this->input->post('is_answer_reference_audit');
        $drilldown_exclude_same_option = $this->input->post('drilldown_exclude_same_option');
        $drilldown_api = $this->input->post('drilldown_api');
        $drilldown_relational_qn_id = $this->input->post('drilldown_relational_qn_id');

        //scan_to_api //@kiran@02012026#scantoapi
        $api_url = $this->input->post('api_url');
        $api_view_type = $this->input->post('api_view_type');
        $scan_to_api_exclude_same_option = $this->input->post('scan_to_api_exclude_same_option');
        
        if($answer_type == 'Api'):
            $api_parameters = is_array($api_parameters) ? implode(',',array_filter($api_parameters)) : '';
            $updateQnData = [
                'api_url' => $api_url,
                'api_view_type' => $api_view_type,
                'api_param_name' => $api_param_name,
                'api_parameters' => $api_parameters,
                'drilldown_exclude_same_option' => $api_exclude_same_option ? 1 : 0,
                'allow_multiple_select' => $allow_multiple_select ? 1 : 0  //@mitesh@03022026#ApiMultipleSelect
            ];
        endif;

        if($answer_type == 'DrillDown'):
            $updateQnData = [
                'drilldown_api' => $drilldown_api,
                'is_answer_reference_audit' => $is_answer_reference_audit,
                'drilldown_exclude_same_option' => $drilldown_exclude_same_option ? 1 : 0,
                'drilldown_relational_qn_id' => $drilldown_relational_qn_id
            ];
        endif;

        //@kiran@02012026#scantoapi
        if($answer_type == 'scan_to_api'):
            $updateQnData = [
                'api_url' => $api_url,
                'api_view_type' => $api_view_type,
                'drilldown_exclude_same_option' => $scan_to_api_exclude_same_option ? 1 : 0
            ];
        endif;

        if(!empty($updateQnData)){
            $updateQnData['updated_at'] = CURRENT_DATETIME;
            $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $field_id, $updateQnData);
            echo json_encode(['success' => true, 'message' => 'Range options updated']);
        }
    }
    function getModuleChecksheets(){
        // Get checksheet_id from POST/GET request
        $module_id = $this->input->get('module_id');
        if (empty($module_id)) {
            echo json_encode([]);
            return;
        }
        $checksheets = $this->Sitefunction->fetchData("form_via_form_main_forms", 
            array(
                "module_id" => $module_id, 
                "deleted_at" => 0, 
                "is_secondary" => 0,
                "is_informationform" => 0,
                "flowdata !=" => '',
                "fvf_main_form_status" => 0,
                "fvf_main_form_name !=" => '',
            ),
            "fvf_main_form_id,fvf_main_form_name");
        // Return as JSON
        echo json_encode($checksheets);
    }
    function getChecksheetQuestions(){
        // Get checksheet_id from POST/GET request
        $checksheet_id = $this->input->get('checksheet_id');
        if (empty($checksheet_id)) {
            echo json_encode([]);
            return;
        }
        // Fetch questions for the selected checksheet
        $questions = $this->Sitefunction->fetchData(
            "form_via_form_main_fields", 
            array(
                "fvf_main_form_id" => $checksheet_id,
                "deleted_at" => 0
            ), 
            "fvf_main_field_id,fvf_main_field_name"
        );
        // Return as JSON
        echo json_encode($questions);
    }
    /*-------------------------------End answer options -------------------------------------*/

    /*--------------------------------- Information Popup data store-------------------------*/
    public function saveQuestionInformation()
    {
        // Get POST data
        $postData = $this->input->post();
        
        if (!$postData['field_id']) {
            echo json_encode(['success' => false, 'message' => 'Field ID is required']);
            return;
        }
        
        // Prepare data for insertion
        try{
            
            $updateQnData = array(
                'is_hide_question' => isset($postData['is_hide_question']) ? 1 : 0,
                'is_defaultdate_selected' => isset($postData['is_defaultdate_selected']) ? 1 : 0,
                'is_repeat_question' => isset($postData['is_repeat_question']) ? 1 : 0,
                'is_number_value' => (isset($postData['is_number_value']) && $postData['is_number_value'] == 1 && isset($postData['is_number_val']) ) ? $postData['is_number_val'] : 0,
                'enable_attachment' => (isset($postData['enable_attachment']) && $postData['enable_attachment'] == 1 && isset($postData['enable_attachment_val']) ) ? $postData['enable_attachment_val'] : 0,
                'fvf_max_question_number' => $postData['fvf_max_question_number'] ?? 0,
                'local_directory_path' => $postData['local_directory_path'] ?? NULL,
                'esg_report_flag' => $postData['esg_report_flag'] ?? NULL,
                'fvf_main_field_nc_name' => $postData['question_nc'] ?? NULL,
                'fvf_main_field_na_name' => $postData['question_na'] ?? NULL,//@mitesh@19022026#NaLabelDynamic
                'fvf_main_field_not_audited_name' => $postData['question_not_audited'] ?? NULL,//@mitesh@24022026#NotAuditedButton
                'fvf_main_field_rnc_name' => $postData['question_rnc'] ?? NULL,//@Nilesh@19032026#RCN label Dynamic
                'number_value_label' => $postData['number_value_label'] ?? NULL,
                'answer_remark_label' => $postData['answer_remark_label'] ?? NULL,
                'repeat_question_label' => $postData['repeat_question_label'] ?? NULL,
                'esg_answer_formula' => $postData['esg_answer_formula'] ?? NULL,
                'is_energy_consumption_formula' => isset($postData['is_energy_consumption_formula']) ? 1 : 0,
                'global_tag_id' => $postData['global_tag_id'] ?? NULL,
                'question_prefix' => $postData['question_prefix'] ?? NULL,
                'fvf_main_field_info' => $postData['question_info'] ?? NULL, // Changed from question_info
                'fvf_main_field_info2' => $postData['question_info_2'] ?? NULL,
                'fvf_main_field_info3' => $postData['question_info_3'] ?? NULL,
                'fvf_main_field_info4' => $postData['question_info_4'] ?? NULL,
                'fvf_main_field_info5' => $postData['question_info_5'] ?? NULL,
                'fvf_main_question_specification_first' => $postData['question_specification1'] ?? NULL,
                'fvf_main_question_specification_second' => $postData['question_specification2'] ?? NULL,
                'fvf_main_question_specification_third' => $postData['question_specification3'] ?? NULL,
                'fvf_main_question_specification_fourth' => $postData['question_specification4'] ?? NULL,
                'fvf_main_question_specification_fifth' => $postData['question_specification5'] ?? NULL,
                'is_nc_flag' => isset($postData['is_question_nc']) ? 1 : 0,
                'is_department_wise_nc' => isset($postData['is_department_wise_nc']) ? 1 : 0,   //@bhavesh@17032026 - Department Wise NC
                'is_multi_nc_user_selection' => isset($postData['is_multi_nc_user_selection']) ? 1 : 0,   //@bhavesh@18032026 - Multi User For NC
                'is_nc_hold' => isset($postData['is_nc_hold']) ? 1 : 0,
                'is_answer_remark' => isset($postData['is_question_remark']) ? 1 : 0,
                'is_answer_remark_required' => isset($postData['is_answer_remark_required']) ? 1 : 0,
                'is_improvement' => isset($postData['is_question_improvement']) ? 1 : 0,
                'is_rnc' => isset($postData['is_question_rnc']) ? 1 : 0,
                'is_critical_point_mapping' => isset($postData['is_critical_point_mapping']) ? 1 : 0,
                'show_external_view_flag' => isset($postData['show_external_view_flag']) ? 1 : 0,
                'image_attachment' => isset($postData['image_attachment']) ? 1 : 0,
                'is_camera_only' => isset($postData['is_camera_only']) ? 1 : 0,
                'is_answer_image' => isset($postData['is_answer_image']) ? 1 : 0,
                'image_attachment_mandatory' => isset($postData['image_attachment_mandatory']) ? 1 : 0,
                'is_task_completion_image_required' => isset($postData['is_task_completion_image_required']) ? 1 : 0,
                'is_dynamic_completion_date' => isset($postData['is_dynamic_completion_date']) ? 1 : 0,
                'is_autofill_answer' => isset($postData['is_autofill_answer']) ? 1 : 0,
                'is_displayIn_QR' => isset($postData['is_displayIn_QR']) ? 1 : 0,
                'is_concern_question' => isset($postData['is_concern_question']) ? 1 : 0,
                'is_rpn_question' => isset($postData['is_rpn_question']) ? 1 : 0,
                'is_information_node_qn' => isset($postData['is_information_node_qn']) ? 1 : 0,
                'is_info_display_view' => isset($postData['is_info_display_view']) ? 1 : 0,
                'is_remark_outrange' => isset($postData['is_remark_outrange']) ? 1 : 0,
                'is_value' => isset($postData['is_value']) ? 1 : 0, // Added missing field
                'is_value_operation' => isset($postData['is_value_operation']) ? 1 : 0,
                'is_option_shuffle' => isset($postData['is_option_shuffle']) ? 1 : 0,
                'is_local_directory' => isset($postData['is_local_directory']) ? 1 : 0,
                'is_value_approval' => isset($postData['is_value_approval']) ? 1 : 0,
                'is_fetchqty_btn' => isset($postData['is_fetchqty_btn']) ? 1 : 0,
                'is_energy_difference_report' => isset($postData['is_energy_difference_report']) ? 1 : 0,
                'is_submit_onselect' => isset($postData['is_submit_onselect']) ? 1 : 0,
                'is_na' => isset($postData['is_na']) ? 1 : 0,
                'is_not_audited' => isset($postData['is_not_audited']) ? 1 : 0,//@mitesh@24022026#NotAuditedButton
                'is_countermeasure_required' => isset($postData['is_countermeasure_required']) ? 1 : 0,
                'is_targetdate_required' => isset($postData['is_targetdate_required']) ? 1 : 0,
                'is_qrcode_answer' => isset($postData['is_qrcode_answer']) ? 1 : 0,
                'is_qrcode_showalert' => isset($postData['is_qrcode_showalert']) ? 1 : 0,
                'is_answer_reference_audit' => isset($postData['is_answer_reference_audit']) ? 1 : 0,
                'drilldown_exclude_same_option' => isset($postData['drilldown_exclude_same_option']) ? 1 : 0,
                'is_outrange_nc_enabled' => isset($postData['is_outrange_nc_enabled']) ? 1 : 0,
                'is_sku_reference_field' => isset($postData['is_sku_reference_field']) ? 1 : 0,
                'question_nc_approvers' => $postData['question_nc_approvers'] && is_array($postData['question_nc_approvers']) ? implode(',',$postData['question_nc_approvers']) : NULL,
                'displayIngreaterEqual' => isset($postData['displayIngreaterEqual']) ? 1 : 0,
                'displayInlesserEqual' => isset($postData['displayInlesserEqual']) ? 1 : 0,
                'is_attachment_mandatory_required' => isset($postData['is_attachment_mandatory_required']) ? 1 : 0,
                'is_multiimage_mandatory_required' => isset($postData['is_multiimage_mandatory_required']) ? 1 : 0,
                'is_number_range' => isset($postData['is_number_range']) ? 1 : 0,
                'question_level_edit' => isset($postData['question_level_edit']) ? 1 : 2, //@mitesh@15042026#QuestionLevelEdit - 1=Enable, 2=Disable, 0=Default Disable for exising records
                'type_settings' => $postData['type_settings'] ?? 0,
                'is_voice_record' => isset($postData['is_voice_record']) ? 1 : 0,
                'updated_at' => date('Y-m-d H:i:s')
            );

            //Question specification color & enable flag
            $questionJson = $this->findInfoJsonData();
            $updateQnData['is_question_json'] = $questionJson;

            //File uploads pdf , image , video
            $this->handleQuestionFileUploads($postData['field_id'], $updateQnData);

            $result = $this->Sitefunction->updateData(
                'form_via_form_main_fields',
                'fvf_main_field_id',
                $postData['field_id'],
                $updateQnData
            );

            if(!$result){
                echo json_encode(['success' => false, 'message' => 'Error: Something went wrong']);
            } else {
                echo json_encode(['success' => true, 'message' => 'Flags updated successfully']);
            }

        }catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    function findInfoJsonData(){
        // If you need to store text colors in JSON
        $infoData = array();
        for ($i = 1; $i <= 5; $i++) {
            $infoData["info$i"] = array(
                'color' => $this->input->post("informationTextColor$i"),
                'flag' => $this->input->post("informationCheckbox$i") ? 1 : 0
            );
        }
        // Specification Text Colors and Checkboxes
        $specData = array();
        for ($i = 1; $i <= 5; $i++) {
            $specData["speci$i"] = array(
                'color' => $this->input->post("specificationTextColor$i"),
                'flag' => $this->input->post("specificationCheckbox$i") ? 1 : 0
            );
        }
        // Combine both sets of data into one array
        $data_infojson = array_merge($infoData, $specData);
        $questionJson = json_encode($data_infojson);
        return $questionJson;
    }
    private function handleQuestionFileUploads($field_id, &$updateQnData) {
        try{

            //@kiran@05012026 Remove OLD image/pdf/video
            if(!empty($this->input->post('question_image_remove'))){
                $updateQnData['fvf_main_field_image'] = '';
            }
            if(!empty($this->input->post('question_pdf_remove'))){
                $updateQnData['fvf_main_field_pdf'] = '';
            }
            if(!empty($this->input->post('question_excel_remove'))){
                $updateQnData['fvf_main_field_excel'] = '';
            }
            if(!empty($this->input->post('question_video_remove'))){
                $updateQnData['fvf_main_field_video'] = '';
                $updateQnData['fvf_main_field_video_url'] = '';
            }
            //end@kiran@05012026

            // Handle question image upload
            if (!empty($_FILES['question_image']['name'])) {
                $valid_image = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_image']['name'], 'image');
                if ($valid_image) {
                    $_FILES['fvf_main_field_image'] = array(
                        'name' => $_FILES['question_image']['name'],
                        'type' => $_FILES['question_image']['type'],
                        'tmp_name' => $_FILES['question_image']['tmp_name'],
                        'error' => $_FILES['question_image']['error'],
                        'size' => $_FILES['question_image']['size']
                    );
                    if ($_FILES['fvf_main_field_image']['name']) {
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $updateQnData['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                    }
                }
            }
            // Handle question video upload
            if (!empty($_FILES['question_video']['name'])) {
                $valid_video = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_video']['name'], 'video');
                if ($valid_video) {
                    if ($_FILES['question_video']['size'] <= 10485760) { // 10MB limit
                        $_FILES['fvf_main_field_video'] = array(
                            'name' => $_FILES['question_video']['name'],
                            'type' => $_FILES['question_video']['type'],
                            'tmp_name' => $_FILES['question_video']['tmp_name'],
                            'error' => $_FILES['question_video']['error'],
                            'size' => $_FILES['question_video']['size']
                        );
    
                        if ($_FILES['fvf_main_field_video']['name']) {
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH.'/form_via_form/question_video/' . date('Y/m/d') . '/';
                            $updateQnData['fvf_main_field_video'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_video');
                        }
                    }
                }
            }
            // Handle question PDF upload
            if (!empty($_FILES['question_pdf']['name'])) {
                $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_pdf']['name'], 'pdf');
                if ($valid_pdf) {
                    if ($_FILES['question_pdf']['size'] <= 10485760) { // 10MB limit
                        $_FILES['fvf_main_field_pdf'] = array(
                            'name' => $_FILES['question_pdf']['name'],
                            'type' => $_FILES['question_pdf']['type'],
                            'tmp_name' => $_FILES['question_pdf']['tmp_name'],
                            'error' => $_FILES['question_pdf']['error'],
                            'size' => $_FILES['question_pdf']['size']
                        );
                        if ($_FILES['fvf_main_field_pdf']['name']) {
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH.'/form_via_form/question_pdf/' . date('Y/m/d') . '/';
                            $updateQnData['fvf_main_field_pdf'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_pdf');
                        }
                    }
                }
            }
            // Handle question Excel upload
            if (!empty($_FILES['question_excel']['name'])) {
                $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_excel']['name'], 'excel');
                if ($valid_pdf) {
                    if ($_FILES['question_excel']['size'] <= 10485760) { // 10MB limit
                        $_FILES['fvf_main_field_excel'] = array(
                            'name' => $_FILES['question_excel']['name'],
                            'type' => $_FILES['question_excel']['type'],
                            'tmp_name' => $_FILES['question_excel']['tmp_name'],
                            'error' => $_FILES['question_excel']['error'],
                            'size' => $_FILES['question_excel']['size']
                        );
                        if ($_FILES['fvf_main_field_excel']['name']) {
                            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH.'/form_via_form/question_excel/' . date('Y/m/d') . '/';
                            $updateQnData['fvf_main_field_excel'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_excel');
                        }
                    }
                }
            }
        }catch(Exception $e){
            return false;
        }
    }
    /*--------------------------------- End -------------------------------------------------*/

    public function saveTime($field_id, $answer_type) {
        $future = $this->input->post("futureTime_selected");
        $updateQnData = [
                'is_future_time' => $future ?? 0,
            ];
        $updateQnData['updated_at'] = CURRENT_DATETIME;
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $field_id, $updateQnData);
        echo json_encode(['success' => true, 'message' => 'Future time option updated']);
    }

    //@kiran@07072026#fvfMobilePreview
    public function mobilePreviewPopup($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "fvf_main_form_name");
        if (!$formData) {
            show_error('Form not found', 404);
            die;
        }

        $sectionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_sections", array("fvf_section_id" => $section_id, "fvf_main_form_id" => $form_id), "fvf_section_name");
        if (!$sectionData) {
            show_error('Section not found', 404);
            die;
        }

        $previewSections = $this->buildMobilePreviewSections($form_id, $section_id);
        $totalQuestionCount = 0;
        foreach ($previewSections as $previewSection) {
            $totalQuestionCount += count($previewSection['questions']);
        }

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }

    private function buildMobilePreviewSections($form_id, $current_section_id)
    {
        $sections = $this->db->select('fvf_section_id, fvf_section_name')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $previewSections = array();
        foreach ($sections as $section) {
            $questions = $this->buildSectionPreviewQuestions(
                $form_id,
                $section->fvf_section_id,
                (int)$section->fvf_section_id === (int)$current_section_id
            );

            if (empty($questions)) {
                continue;
            }

            $previewSections[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
                'questions' => $questions,
            );
        }

        return $previewSections;
    }

    private function buildSectionPreviewQuestions($form_id, $section_id, $is_current_section = false)
    {
        $dbQuestions = $this->getQuestions($form_id, $section_id);
        $dbById = array();

        foreach ($dbQuestions as $question) {
            $question->field_options = $this->get_answer_options($question->fvf_main_field_id);
            $dbById[$question->fvf_main_field_id] = $question;
        }

        if (!$is_current_section) {
            return array_values($dbById);
        }

        $previewQuestions = $this->input->post('preview_questions');
        if (empty($previewQuestions) || !is_array($previewQuestions)) {
            return array_values($dbById);
        }

        $questions = array();
        foreach ($previewQuestions as $previewQuestion) {
            $fieldId = isset($previewQuestion['field_id']) ? $previewQuestion['field_id'] : '';
            $questionName = isset($previewQuestion['name']) ? trim($previewQuestion['name']) : '';
            $answerType = isset($previewQuestion['type']) ? $previewQuestion['type'] : 'Textbox';

            if ($fieldId !== '' && isset($dbById[$fieldId])) {
                $question = clone $dbById[$fieldId];
                if ($questionName !== '') {
                    $question->fvf_main_field_name = $questionName;
                }
                if ($answerType !== '') {
                    $question->fvf_main_field_type = $answerType;
                }
                $questions[] = $question;
                continue;
            }

            if ($questionName === '') {
                continue;
            }

            $questions[] = (object) array(
                'fvf_main_field_id' => $fieldId,
                'fvf_main_field_name' => $questionName,
                'fvf_main_field_type' => $answerType,
                'field_options' => array(),
                'is_na' => 0,
                'is_info_icon' => 0,
                'fvf_main_field_na_name' => 'NA',
            );
        }

        return $questions;
    }
    //end@kiran@07072026#fvfMobilePreview
}
?>