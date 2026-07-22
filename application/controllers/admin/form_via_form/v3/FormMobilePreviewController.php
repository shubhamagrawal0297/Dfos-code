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

        //@kiran@21072026#fvfMobilePreviewSetupInfra - Needed to build the Setup Infra (Site/Plant/Area/... ) card
        $this->load->model('v3/Form_audit_model');
    }

    //@kiran@07072026#fvfMobilePreview
    public function mobilePreviewPopup($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), $this->setupInfraSelectColumns() . ",fvf_main_form_name,is_section_wise_audit,is_section_show");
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

        //@kiran@21072026#fvfMobilePreviewSetupInfra - This branch always renders every section in one continuous
        //scroll (not the Section List flow above), so the Setup Infra card - if enabled - is shown once at the top.
        $setupInfraFields = $this->buildSetupInfraFields($formData);

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
            'preview_mode' => 'all-sections',
            'setup_infra_fields' => $setupInfraFields,
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }

    //@kiran@21072026#fvfMobilePreviewSectionList - Section-detail screen shown after clicking a section in the Section List.
    public function mobilePreviewSectionDetail($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), $this->setupInfraSelectColumns() . ",fvf_main_form_name,is_section_wise_audit");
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

        //@kiran@21072026#fvfMobilePreviewSetupInfra - In section-wise audits, Setup Infra is answered once at the
        //start of the whole audit, so only show it here when the section being viewed is the checksheet's first one.
        $isFirstSection = (int)$section_id === $this->getFirstSectionId($form_id);
        $setupInfraFields = ((int)$formData->is_section_wise_audit !== 1 || $isFirstSection)
            ? $this->buildSetupInfraFields($formData)
            : array();

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'form_id' => (int)$form_id,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
            'preview_mode' => 'section-detail',
            'setup_infra_fields' => $setupInfraFields,
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }
    //end@kiran@21072026#fvfMobilePreviewSectionList

    //@kiran@21072026#fvfMobilePreviewSetupInfra
    private function setupInfraSelectColumns()
    {
        return 'is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,is_fvf_main_line,is_fvf_main_resource,is_fvf_main_subresource,is_fvf_main_proxydate,fvf_main_resource_question,fvf_main_subresource_question,fvf_main_proxydate_question';
    }

    private function getFirstSectionId($form_id)
    {
        $row = $this->db->select('fvf_section_id')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->limit(1)
            ->get()
            ->row();

        return $row ? (int)$row->fvf_section_id : 0;
    }

    //Builds the Setup Infra field list (Site/Plant/Area/Line/Resource/Sub Resource/Proxy Date) shown as a card
    //at the top of the mobile preview, based on the checksheet's setup-infra flags/labels - matches the mobile app.
    private function buildSetupInfraFields($formData)
    {
        $fields = array();
        if (empty($formData)) {
            return $fields;
        }

        $infraLabel = $this->Form_audit_model->getInfraLabels($this->company_id);

        if (!empty($formData->is_fvf_main_site)) {
            $label = !empty($infraLabel->site) ? $infraLabel->site : 'Site';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_plant)) {
            $label = !empty($infraLabel->plant) ? $infraLabel->plant : 'Plant';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_area)) {
            $label = !empty($infraLabel->area) ? $infraLabel->area : 'Area';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_line)) {
            $label = !empty($infraLabel->line) ? $infraLabel->line : 'Line';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_resource)) {
            $label = !empty($formData->fvf_main_resource_question) ? $formData->fvf_main_resource_question : (!empty($infraLabel->resource) ? $infraLabel->resource : 'Resource');
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_subresource)) {
            $label = !empty($formData->fvf_main_subresource_question) ? $formData->fvf_main_subresource_question : (!empty($infraLabel->subresource) ? $infraLabel->subresource : 'Sub Resource');
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($formData->is_fvf_main_proxydate)) {
            $defaultLabel = (int)$formData->is_fvf_main_proxydate === 1 ? 'Select Month' : 'Select Date';
            $label = !empty($formData->fvf_main_proxydate_question) ? $formData->fvf_main_proxydate_question : $defaultLabel;
            $fields[] = array('type' => 'proxydate', 'label' => $label, 'placeholder' => $label);
        }

        return $fields;
    }
    //end@kiran@21072026#fvfMobilePreviewSetupInfra

    private function buildMobilePreviewSectionList($form_id)
    {
        //@kiran@22072026#fvfMobilePreviewHideFlags - Skip sections with is_hide_section enabled
        //@kiran@22072026#fvfMobilePreviewSectionImage - Include section_image for section list icon
        $sections = $this->db->select('fvf_section_id, fvf_section_name, section_image')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(is_hide_section = 0 OR is_hide_section IS NULL)')
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC")
            ->get()
            ->result();

        $sectionList = array();
        foreach ($sections as $section) {
            $sectionList[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
                'section_image' => $this->resolveSectionImageUrl($form_id, $section->fvf_section_id, $section->section_image),
            );
        }

        return $sectionList;
    }

    private function buildMobilePreviewSections($form_id, $current_section_id, $only_current_section = false)
    {
        //@kiran@21072026#fvfMobilePreviewSectionNA - fetch section-level NA flag/label to render the "Section NA" button
        //@kiran@21072026#fvfMobilePreviewRepeatSection - fetch section-level repeat flag/label to render the "Repeat Section" button
        //@kiran@22072026#fvfMobilePreviewHideFlags - Skip sections with is_hide_section enabled
        //@kiran@22072026#fvfMobilePreviewSectionImage - Include section_image for section bar
        $sections = $this->db->select('fvf_section_id, fvf_section_name, is_section_na, section_na_label, is_repeat_section, is_repeat_label, section_image')
            ->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('(is_hide_section = 0 OR is_hide_section IS NULL)')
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
                'section_image' => $this->resolveSectionImageUrl($form_id, $section->fvf_section_id, $section->section_image),
                'questions' => $questions,
            );
        }

        return $previewSections;
    }

    //@kiran@22072026#fvfMobilePreviewSectionImage - Build public URL only when section_image file exists
    private function resolveSectionImageUrl($form_id, $section_id, $section_image)
    {
        $section_image = trim((string)$section_image);
        if ($section_image === '') {
            return '';
        }
        if (preg_match('#^https?://#i', $section_image)) {
            return $section_image;
        }
        $relativePath = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/section_images/' . $this->module_id . '/' . $form_id . '/' . $section_id . '/' . $section_image;
        return file_exists($relativePath) ? site_url() . $relativePath : '';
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

        //@kiran@22072026#fvfMobilePreviewSectionQuestionsFix - preview_questions belong to the builder section only.
        //When opening another section from the Section List, do not overlay the builder section's live questions.
        $builderSectionId = (int)$this->input->post('builder_section_id');
        if ($builderSectionId > 0 && $builderSectionId !== (int)$section_id) {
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

            //@kiran@22072026#fvfMobilePreviewHideFlags - Saved field missing from visible DB set = hidden/deleted; do not re-add
            if ($fieldId !== '') {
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
        //@kiran@22072026#fvfMobilePreviewHideFlags - Skip questions with is_hide_question enabled
        $this->db->select('*');
        $this->db->from('form_via_form_main_fields');
        $this->db->where('fvf_main_form_id', $form_id);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where('deleted_at', 0);
        $this->db->where('(is_hide_question = 0 OR is_hide_question IS NULL)');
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
