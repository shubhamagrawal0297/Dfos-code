<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
Created by : kiran-designx
Date : 07-07-2026
Des : Mobile Preview tool for checksheet question builder (simulates mobile app rendering)
Hash : #fvfMobilePreview
*/

class FormMobilePreviewController extends CI_Controller {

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

    //@kiran@07072026#fvfMobilePreview
    public function mobilePreviewPopup($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "fvf_main_form_name,is_section_wise_audit,is_section_show");
        if (!$formData) {
            show_error('Form not found', 404);
            die;
        }

        $sectionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_sections", array("fvf_section_id" => $section_id, "fvf_main_form_id" => $form_id), "fvf_section_name");
        if (!$sectionData) {
            show_error('Section not found', 404);
            die;
        }

        //@kiran@21072026#fvfMobilePreviewSectionList - If checksheet is section-wise-audit and section list is enabled,
        //show the Section List screen first (matching the mobile app UX); questions of a section load on section click.
        if ((int)$formData->is_section_wise_audit === 1 && (int)$formData->is_section_show === 1) {
            $sectionList = $this->buildMobilePreviewSectionList($form_id);

            $data = array(
                'formData' => $formData,
                'form_id' => (int)$form_id,
                'current_section_id' => (int)$section_id,
                'section_list' => $sectionList,
            );

            $this->load->view('form_via_form/main/new/v3/mobile_preview_section_list', $data);
            return;
        }
        //end@kiran@21072026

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
            'preview_mode' => 'all-sections',
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }

    //@kiran@21072026#fvfMobilePreviewSectionList - Section-detail screen shown after clicking a section in the Section List.
    public function mobilePreviewSectionDetail($form_id, $section_id)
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

        $previewSections = $this->buildMobilePreviewSections($form_id, $section_id, true);
        $totalQuestionCount = 0;
        foreach ($previewSections as $previewSection) {
            $totalQuestionCount += count($previewSection['questions']);
        }

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'form_id' => (int)$form_id,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
            'preview_mode' => 'section-detail',
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }
    //end@kiran@21072026#fvfMobilePreviewSectionList

    private function buildMobilePreviewSectionList($form_id)
    {
        $sections = $this->db->select('fvf_section_id, fvf_section_name')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $sectionList = array();
        foreach ($sections as $section) {
            $sectionList[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
            );
        }

        return $sectionList;
    }

    private function buildMobilePreviewSections($form_id, $current_section_id, $only_current_section = false)
    {
        //@kiran@21072026#fvfMobilePreviewSectionNA - fetch section-level NA flag/label to render the "Section NA" button
        //@kiran@21072026#fvfMobilePreviewRepeatSection - fetch section-level repeat flag/label to render the "Repeat Section" button
        $sections = $this->db->select('fvf_section_id, fvf_section_name, is_section_na, section_na_label, is_repeat_section, is_repeat_label')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $previewSections = array();
        foreach ($sections as $section) {
            //@kiran@21072026#fvfMobilePreviewSectionList - Restrict preview to only the clicked section when viewing section detail
            if ($only_current_section && (int)$section->fvf_section_id !== (int)$current_section_id) {
                continue;
            }
            //end@kiran@21072026

            $questions = $this->buildSectionPreviewQuestions(
                $form_id,
                $section->fvf_section_id,
                (int)$section->fvf_section_id === (int)$current_section_id
            );

            if (empty($questions)) {
                continue;
            }

            $sectionNaLabel = trim((string)$section->section_na_label);
            $repeatSectionLabel = trim((string)$section->is_repeat_label);
            $previewSections[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
                'is_section_na' => (int)$section->is_section_na === 1,
                'section_na_label' => $sectionNaLabel !== '' ? $sectionNaLabel : 'Section NA',
                'is_repeat_section' => (int)$section->is_repeat_section === 1,
                'repeat_section_label' => $repeatSectionLabel !== '' ? $repeatSectionLabel : 'Repeat Section',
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

    private function getQuestions($form_id, $section_id, $notid = null)
    {
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $form_id);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where('deleted_at', 0);
        $this->db->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC");
        $query = $this->db->get();
        return $query->result();
    }

    private function get_answer_options($field_id)
    {
        $this->db->select('*,fvf_main_field_option_name as ans_option_name,fvf_main_field_option_id as ans_option_id');
        $this->db->from('form_via_form_main_field_options');
        $this->db->where('fvf_main_field_id', $field_id);
        $this->db->where('deleted_at', 0);
        $this->db->order_by('fvf_main_field_option_id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
    //end@kiran@07072026#fvfMobilePreview
}
?>
