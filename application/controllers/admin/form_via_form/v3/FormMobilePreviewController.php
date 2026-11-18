<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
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
    protected $Authorization;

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

        //@kiran@31072026#fvfMobilePreviewUseAppApi - Same auth token the mobile/web audit screens use for questions & sections APIs
        $this->Authorization = $this->ensureUserAuthorization();
    }

    //@kiran@31072026#fvfMobilePreviewUseAppApi - Reuse existing users.Authorization, or create one if missing
    private function ensureUserAuthorization()
    {
        $userRow = $this->Sitefunction->fetchDataSingleRow(
            'users',
            array('user_id' => $this->user_id, 'deleted_at' => '0000-00-00 00:00:00'),
            'user_id,email,Authorization'
        );
        if (!$userRow) {
            return false;
        }
        if (!empty($userRow->Authorization)) {
            return $userRow->Authorization;
        }
        return $this->User->saveGenerateJwtToken(array(
            'user_id' => $userRow->user_id,
            'email' => $userRow->email,
            'timestamp' => now()
        ));
    }

    //@kiran@07072026#fvfMobilePreview
    //@kiran@31072026#fvfMobilePreviewUseAppApi - Load preview via api/v3/formviaform/questions + sections (same as mobile app)
    public function mobilePreviewPopup($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_forms",
            array("fvf_main_form_id" => $form_id),
            "fvf_main_form_name,is_section_wise_audit,is_section_show"
        );
        if (!$formData) {
            show_error('Form not found', 404);
            die;
        }

        $sectionData = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_sections",
            array("fvf_section_id" => $section_id, "fvf_main_form_id" => $form_id),
            "fvf_section_name"
        );
        if (!$sectionData) {
            show_error('Section not found', 404);
            die;
        }

        //@kiran@21072026#fvfMobilePreviewSectionList - Section-wise + section list: show Section List first (mobile app UX)
        if ((int)$formData->is_section_wise_audit === 1 && (int)$formData->is_section_show === 1) {
            $sectionList = $this->fetchSectionListFromApi($form_id);

            $data = array(
                'formData' => $formData,
                'form_id' => (int)$form_id,
                'current_section_id' => (int)$section_id,
                'section_list' => $sectionList,
            );

            $this->load->view('form_via_form/main/new/v3/mobile_preview_section_list', $data);
            return;
        }

        $apiRoot = $this->fetchQuestionsFromApi($form_id);
        $previewSections = $this->mapApiSectionsToPreview($apiRoot, $form_id, $section_id, false);
        $totalQuestionCount = $this->countPreviewQuestions($previewSections);
        $otherData = isset($apiRoot->other_data) ? $apiRoot->other_data : null;
        $setupInfraFields = $this->buildSetupInfraFieldsFromOtherData($otherData);

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
            'preview_mode' => 'all-sections',
            'setup_infra_fields' => $setupInfraFields,
            'footer_buttons' => $this->buildFooterButtonsFromOtherData($otherData), //@kiran@31072026#fvfMobilePreviewFooterButtons
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }

    //@kiran@21072026#fvfMobilePreviewSectionList
    //@kiran@31072026#fvfMobilePreviewUseAppApi - Section detail via questions API with fvf_section_id
    public function mobilePreviewSectionDetail($form_id, $section_id)
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formData = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_forms",
            array("fvf_main_form_id" => $form_id),
            "fvf_main_form_name,is_section_wise_audit,is_section_show"
        );
        if (!$formData) {
            show_error('Form not found', 404);
            die;
        }

        $sectionData = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_sections",
            array("fvf_section_id" => $section_id, "fvf_main_form_id" => $form_id),
            "fvf_section_name"
        );
        if (!$sectionData) {
            show_error('Section not found', 404);
            die;
        }

        $apiRoot = $this->fetchQuestionsFromApi($form_id, $section_id);
        $previewSections = $this->mapApiSectionsToPreview($apiRoot, $form_id, $section_id, true);
        $totalQuestionCount = $this->countPreviewQuestions($previewSections);

        //@kiran@21072026#fvfMobilePreviewSetupInfra - Setup Infra only on first section for section-wise audits
        $setupInfraFields = array();
        $otherData = isset($apiRoot->other_data) ? $apiRoot->other_data : null;
        if ($otherData) {
            $isFirstSection = $this->isFirstSectionFromApi($form_id, $section_id);
            if ((int)$formData->is_section_wise_audit !== 1 || $isFirstSection) {
                $setupInfraFields = $this->buildSetupInfraFieldsFromOtherData($otherData);
            }
        }

        $data = array(
            'formData' => $formData,
            'sectionData' => $sectionData,
            'form_id' => (int)$form_id,
            'current_section_id' => (int)$section_id,
            'preview_sections' => $previewSections,
            'total_question_count' => $totalQuestionCount,
            'preview_mode' => 'section-detail',
            'setup_infra_fields' => $setupInfraFields,
            'footer_buttons' => $this->buildFooterButtonsFromOtherData($otherData), //@kiran@31072026#fvfMobilePreviewFooterButtons
        );

        $this->load->view('form_via_form/main/new/v3/mobile_preview_popup', $data);
    }
    //end@kiran@21072026#fvfMobilePreviewSectionList

    //@kiran@31072026#fvfMobilePreviewUseAppApi
    private function fetchSectionListFromApi($form_id)
    {
        $url = site_url() . 'api/v3/formviaform/sections?user_id=' . $this->user_id . '&fvf_main_form_id=' . (int)$form_id;
        $apiRoot = $this->Sitefunction->callAPI('GET', $url, '', $this->Authorization);

        $sectionList = array();
        if (empty($apiRoot) || empty($apiRoot->section_list)) {
            return $sectionList;
        }

        foreach ($apiRoot->section_list as $section) {
            $sectionList[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
                'section_image' => !empty($section->section_image) ? $section->section_image : '',
            );
        }

        return $sectionList;
    }

    private function fetchQuestionsFromApi($form_id, $section_id = null)
    {
        $url = site_url() . 'api/v3/formviaform/questions?fvf_main_form_id=' . (int)$form_id . '&user_id=' . $this->user_id;
        if ($section_id) {
            $url .= '&fvf_section_id=' . (int)$section_id;
        }

        $apiRoot = $this->Sitefunction->callAPI('GET', $url, '', $this->Authorization);
        if (empty($apiRoot) || !is_object($apiRoot)) {
            return (object) array('other_data' => null, 'section_data' => array());
        }

        return $apiRoot;
    }

    private function mapApiSectionsToPreview($apiRoot, $form_id, $current_section_id, $only_current_section = false)
    {
        $previewSections = array();
        $sectionData = (!empty($apiRoot->section_data) && is_array($apiRoot->section_data)) ? $apiRoot->section_data : array();

        foreach ($sectionData as $section) {
            if ($only_current_section && (int)$section->fvf_section_id !== (int)$current_section_id) {
                continue;
            }

            $questions = isset($section->question_data) && is_array($section->question_data)
                ? $section->question_data
                : array();

            //@kiran@22072026#fvfMobilePreviewSectionQuestionsFix - Overlay live builder edits for the open section only
            if ((int)$section->fvf_section_id === (int)$current_section_id) {
                $questions = $this->applyLivePreviewQuestions($questions, $current_section_id);
            }

            if (empty($questions)) {
                continue;
            }

            $sectionNaLabel = trim((string)(isset($section->section_na_label) ? $section->section_na_label : ''));
            $repeatSectionLabel = trim((string)(isset($section->is_repeat_label) ? $section->is_repeat_label : ''));

            $previewSections[] = array(
                'section_id' => $section->fvf_section_id,
                'section_name' => $section->fvf_section_name,
                'is_section_na' => (int)(isset($section->is_section_na) ? $section->is_section_na : 0) === 1,
                'section_na_label' => $sectionNaLabel !== '' ? $sectionNaLabel : 'Section NA',
                'is_repeat_section' => (int)(isset($section->is_repeat_section) ? $section->is_repeat_section : 0) === 1,
                'repeat_section_label' => $repeatSectionLabel !== '' ? $repeatSectionLabel : 'Repeat Section',
                'section_image' => !empty($section->section_image) ? $section->section_image : '',
                'questions' => $questions,
            );
        }

        return $previewSections;
    }

    private function applyLivePreviewQuestions($apiQuestions, $section_id)
    {
        $builderSectionId = (int)$this->input->post('builder_section_id');
        if ($builderSectionId > 0 && $builderSectionId !== (int)$section_id) {
            return $apiQuestions;
        }

        $previewQuestions = $this->input->post('preview_questions');
        if (empty($previewQuestions) || !is_array($previewQuestions)) {
            return $apiQuestions;
        }

        $dbById = array();
        foreach ($apiQuestions as $question) {
            if (!empty($question->fvf_main_field_id)) {
                $dbById[$question->fvf_main_field_id] = $question;
            }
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

            //@kiran@22072026#fvfMobilePreviewHideFlags - Saved field missing from API set = hidden/deleted; skip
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

    //@kiran@31072026#fvfMobilePreviewFooterButtons - Preview / Save as draft / Submit visibility + labels from other_data
    private function buildFooterButtonsFromOtherData($otherData)
    {
        $defaults = array(
            'show_preview' => true,
            'show_draft' => true,
            'show_submit' => true,
            'preview_label' => 'Preview',
            'draft_label' => 'Save as draft',
            'submit_label' => 'Submit',
        );

        if (empty($otherData)) {
            return $defaults;
        }

        $draftLabel = isset($otherData->save_as_draft_button_label) ? trim((string)$otherData->save_as_draft_button_label) : '';
        $submitLabel = isset($otherData->submit_button_label) ? trim((string)$otherData->submit_button_label) : '';

        return array(
            'show_preview' => !isset($otherData->show_preview_button) || (int)$otherData->show_preview_button === 1,
            'show_draft' => !isset($otherData->show_save_as_draft_button) || (int)$otherData->show_save_as_draft_button === 1,
            'show_submit' => empty($otherData->is_hide_submit_btn),
            'preview_label' => 'Preview',
            'draft_label' => $draftLabel !== '' ? $draftLabel : 'Save as draft',
            'submit_label' => $submitLabel !== '' ? $submitLabel : 'Submit',
        );
    }

    private function buildSetupInfraFieldsFromOtherData($otherData)
    {
        $fields = array();
        if (empty($otherData)) {
            return $fields;
        }

        $infraLabel = isset($otherData->infra_label) ? $otherData->infra_label : null;

        if (!empty($otherData->is_fvf_main_site)) {
            $label = !empty($infraLabel->site) ? $infraLabel->site : 'Site';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_plant)) {
            $label = !empty($infraLabel->plant) ? $infraLabel->plant : 'Plant';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_area)) {
            $label = !empty($infraLabel->area) ? $infraLabel->area : 'Area';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_line)) {
            $label = !empty($infraLabel->line) ? $infraLabel->line : 'Line';
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_resource)) {
            $label = !empty($otherData->fvf_main_resource_question)
                ? $otherData->fvf_main_resource_question
                : (!empty($infraLabel->resource) ? $infraLabel->resource : 'Resource');
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_subresource)) {
            $label = !empty($otherData->fvf_main_subresource_question)
                ? $otherData->fvf_main_subresource_question
                : (!empty($infraLabel->subresource) ? $infraLabel->subresource : 'Sub Resource');
            $fields[] = array('type' => 'dropdown', 'label' => $label, 'placeholder' => 'Select ' . $label);
        }
        if (!empty($otherData->is_fvf_main_proxydate)) {
            $defaultLabel = (int)$otherData->is_fvf_main_proxydate === 1 ? 'Select Month' : 'Select Date';
            $label = !empty($otherData->fvf_main_proxydate_question) ? $otherData->fvf_main_proxydate_question : $defaultLabel;
            $fields[] = array('type' => 'proxydate', 'label' => $label, 'placeholder' => $label);
        }

        return $fields;
    }

    private function isFirstSectionFromApi($form_id, $section_id)
    {
        $sectionList = $this->fetchSectionListFromApi($form_id);
        if (empty($sectionList)) {
            return true;
        }
        return (int)$sectionList[0]['section_id'] === (int)$section_id;
    }

    private function countPreviewQuestions($previewSections)
    {
        $total = 0;
        foreach ($previewSections as $previewSection) {
            $total += count($previewSection['questions']);
        }
        return $total;
    }
    //end@kiran@31072026#fvfMobilePreviewUseAppApi
}
?>
