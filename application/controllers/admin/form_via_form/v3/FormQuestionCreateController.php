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

        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            //show_error('Access Denied', 403);
            //die;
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

        $data = array();
        $data['form_id'] = $form_id;
        $data['section_id'] = $section_id;
        $data['formData'] = $formData;
        $data['sectionData'] = $sectionData;
        $data['existing_questions'] = $questions;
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
    function drillDownRelationalQuestions($form_id,$section_id,$notID){
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $form_id);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where('deleted_at', 0);
        $this->db->where('fvf_main_field_id !=',$notID);
        $this->db->where('is_hide_question',0);
        $this->db->where_in('fvf_main_field_type',['Api','DrillDown']);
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
        
        // Prepare data for template
        $data = [
            'field_id' => $field_id,
            'question_id' => $question_id,
            'answer_type' => $answer_type,
            'question_data' => $question_data,
            'answer_options' => $answer_options,
            'modal_title' => $answer_type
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
        $question_data = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", array("fvf_main_field_id" => $question_id), "*");
        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $question_data->fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status,is_section_wise_audit,is_section_show,module_id,company_id");
        $relational_data = $this->drillDownRelationalQuestions($question_data->fvf_main_form_id,$question_data->fvf_section_id,$question_data->fvf_main_field_id);

        $this->load->model('FormViaFormMainModel');
        $array_arg = array("company_id" => $formData->company_id, "global_tag_type" => "question", "id" => $question_id, "fvf_main_form_id" => $formData->fvf_main_form_id, "module_id" => $formData->module_id);
        $globaltag_list = $this->FormViaFormMainModel->formviaformMainQuestionTagsBymodule($array_arg);

        // Drilldown Answer type related tab
        $aPIDataTabStyle = $question_data->fvf_main_field_type == 'DrillDown' ? true : false; 

        // Load the common modal layout
        $modal_data = [
            'field_id' => $question_data->fvf_main_field_id ?? 'new',
            'modal_title' => $question_data->fvf_main_field_name ?? 'New Question',
            'answer_type' => $question_data->fvf_main_field_type ?? 'Textbox',
            'qvalue' => $question_data, // The question data object
            'mainform_data' => $formData ?? null,
            'aPIDataTabStyle' => $aPIDataTabStyle ?? 'none',
            'Esgflags' => $Esgflags ?? [],
            'globaltag_list' => $globaltag_list ?? [],
            'ncapprovers' => $ncapprovers ?? [],
            'relational_data' => $relational_data ?? []
        ];

        echo $this->load->view('form_via_form/main/new/v3/information_modal_layout', $modal_data, TRUE);
    }
    
    public function deleteQuestion() 
    {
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
    
    public function store_question(){
        // In your controller's store method
        $field_ids = $this->input->post('field_id');
        $names = $this->input->post('name');
        $types = $this->input->post('type');
        $tag_ids = $this->input->post('tag_id');

        foreach ($field_ids as $index => $field_id) {
            if (strpos($field_id, 'temp_') === 0) {
                // New question - insert
                $this->formviaform_model->insert_question($field_id, $names[$index], $types[$index], $tag_ids[$index]);
            } else {
                // Existing question - update
                $this->formviaform_model->update_question($field_id, $names[$index], $types[$index], $tag_ids[$index]);
            }
        }
    }
}
?>