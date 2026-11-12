<?php
/*
Created by : kiran-designx
Date : 26-08-2025
Des : Used for clonning standard excel upload
Hash : #standardexcelupload
*/

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require FCPATH . 'vendor/autoload.php';
}
//error_reporting(E_ALL);
//ini_set("display_errors",1);

class FormStandardExcelController extends CI_Controller {
    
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
    }

    public function standardExcelUpload()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        deny_npd_master_page($fvf_main_form_id, 'excel'); //@mitesh@05112026#NpdMasterPqcsLock
        $fallback = 'admin/formviaform/main/field/excel-upload/' . (int) $fvf_main_form_id;

        // Validate file upload
        if (!$this->validateFileUpload()) {
            redirect_back($fallback);
            return;
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        $success = true;
        $errorMessage = '';
    
        try 
        {
            // Begin transaction manually
            $this->db->trans_begin();

            $spreadsheet = IOFactory::load($path);
            $worksheet = $spreadsheet->getActiveSheet();
                        
            // Get column mappings
            $columns_array = $this->getColumnMappings($worksheet);
            // Validate columns
            if (empty($columns_array)) {
                $this->session->set_flashdata('error', 'Invalid file. Please upload a valid file.');
                redirect_back($fallback);
                return;
            }

            // Process worksheet rows
            $foundSubSection = $this->processWorksheetRows($worksheet, $columns_array, $fvf_main_form_id);

            //@mitesh@24072026#sub_sectionExcelUpload - If any nested sub-section row was applied, enable related checksheet-control flags
            if ($foundSubSection) {
                $this->enableFormFlagsForSubSectionUpload((int) $fvf_main_form_id);
            }

            // Check if transaction should be committed or rolled back
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $success = false;
                $errorMessage = 'Database transaction failed.';
            } else {
                $this->db->trans_commit();
            }

            $this->session->set_flashdata('success', 'Excel Imported Successfully');
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $this->db->trans_rollback();
            $success = false;
            $errorMessage = 'Error processing file: ' . $e->getMessage();
        }
        
        if ($success) {
            $this->session->set_flashdata('success', 'Excel Imported Successfully');
        } else {
            $this->session->set_flashdata('error', $errorMessage);
        }
        
        redirect_back($fallback);
    }

    /**
     * Validate file upload
     */
    private function validateFileUpload()
    {
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select an excel file.');
            return false;
        }

        // Check file extension
        $ext = pathinfo($_FILES['question_excel_file']['name'], PATHINFO_EXTENSION);
        if ($ext != 'xlsx') {
            $this->session->set_flashdata('error', 'Please upload a valid XLSX file.');
            return false;
        }

        // Check file size
        if ($_FILES['question_excel_file']['size'] <= 0) {
            $this->session->set_flashdata('error', 'The uploaded file is empty.');
            return false;
        }

        // Check for upload errors
        if ($_FILES['question_excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'File upload error. Please try again.');
            return false;
        }

        return true;
    }

    /**
     * Get column mappings from the worksheet
     */
    private function getColumnMappings($worksheet)
    {
        $columns_array = array();
        
        // Iterate over the first 100 columns
        for ($crow = 0; $crow < 100; $crow++) {
            $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($crow + 1);
            $cellValue = $worksheet->getCell($columnLetter . '1')->getValue();

            if ($cellValue) {
                $columns_array[] = $cellValue;
            }
        }
        
        return $columns_array;
    }

    /**
     * Process worksheet rows
     * @return bool True when at least one sub-section row was successfully applied
     */
    private function processWorksheetRows($worksheet, $columns_array, $fvf_main_form_id)
    {
        $highestRow = $worksheet->getHighestRow();
        $valid_answer_types = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox", "Scoring", "Email", "Time", "Resource", "Material", "sku", "User", "QrCode", "Linked", "MultipleImage", "Shift", "Attachment", "Bluetooth", "SpecialBarcode", "DrillDown", "Api", "scan_to_api");
        
        $replace_answer_types = array("Resource", "Material", "sku", "QrBarCode", "Linked", "SpecialBarcode");
        $foundSubSection = false;
        
        for ($row = 2; $row <= $highestRow; $row++) {
            try {
                // Extract row data

                $rowData = $this->extractRowData($worksheet, $columns_array, $row);

                // Skip empty rows
                if (empty(trim($rowData['section_name'])) || empty(trim($rowData['question_name']))) {
                    continue;
                }
                
                // Validate answer type
                if (!in_array($rowData['answer_type'], $valid_answer_types)) {
                    throw new Exception('Invalid answer type detected in row ' . $row . '. Please select valid answer type.');
                }
                
                // Handle answer type replacements
                if (in_array($rowData['answer_type'], $replace_answer_types)) {
                    $rowData['answer_type'] = "Textbox";
                    $rowData['type_settings'] = 1;
                }
                
                // Process section
                //@mitesh@24072026#sub_sectionExcelUpload - Pass hierarchy fields when present; older Excel without these columns stays unchanged
                $sectionResult = $this->processSection(
                    $rowData['section_name'],
                    $rowData['section_universal_tag'],
                    $fvf_main_form_id,
                    array(
                        'is_sub_section' => $rowData['is_sub_section'],
                        'parent_section_id' => $rowData['parent_section_id'],
                        'parent_section_name' => $rowData['parent_section_name'],
                        'has_hierarchy_columns' => (
                            in_array('is_sub_section', $columns_array, true)
                            || in_array('parent_section_id', $columns_array, true)
                            || in_array('parent_section_name', $columns_array, true)
                        ),
                    )
                );
                $sectionID = is_array($sectionResult) ? $sectionResult['section_id'] : $sectionResult;
                if (is_array($sectionResult) && !empty($sectionResult['is_sub_section'])) {
                    $foundSubSection = true;
                }
                
                // Process question
                $this->processQuestion($rowData, $sectionID, $fvf_main_form_id);
                
            } catch (Exception $e) {
                // Log error but continue processing other rows
                log_message('error', 'Error processing row ' . $row . ': ' . $e->getMessage());
                // You might want to collect these errors and show them at the end
            }
        }

        return $foundSubSection;
    }

    /**
     * Extract data from a row
     */
    private function extractRowData($worksheet, $columns_array, $row)
    {
        $data = [];
        
        // Define all possible columns with their default values
        $columnDefinitions = [
            'section_universal_tag' => ['default' => ''],
            'section_name' => ['default' => ''],
            'question_name' => ['default' => ''],
            'question_universal_tag' => ['default' => ''],
            'question_image' => ['default' => null],
            'answer_type' => ['default' => ''],
            'question_options' => ['default' => ''],
            'view_as_button' => ['default' => ''],
            'option_image' => ['default' => ''],
            'question_info1' => ['default' => null],
            'question_info2' => ['default' => null],
            'question_info3' => ['default' => null],
            'question_info4' => ['default' => null],
            'question_info5' => ['default' => null],
            'is_hide_question' => ['default' => 0],
            'critical_point_mapping' => ['default' => null],
            'display_info_question' => ['default' => null],
            'is_info_display_view' => ['default' => 0],
            'image_attachment' => ['default' => null],
            'image_attachment_mandatory' => ['default' => null],
            'show_external_view' => ['default' => 0],
            'is_remark' => ['default' => 0],
            'is_number_value' => ['default' => null],
            'is_NC' => ['default' => 0],
            'is_target_date' => ['default' => 0],
            'is_enable_color_flag' => ['default' => 0],
            'is_color_flag' => ['default' => 0],
            'Is_na' => ['default' => 0],
            'is_option_shuffle' => ['default' => 0],
            'is_submit_onselect' => ['default' => 0],
            'is_countermeasure_required' => ['default' => 0],
            'is_answer_remark_required' => ['default' => 0],
            'is_nc_hold' => ['default' => 0],
            'is_improvement' => ['default' => 0],
            'is_rnc' => ['default' => 0],
            'is_task_completion_image_required' => ['default' => 0],
            'is_dynamic_completion_date' => ['default' => 0],
            'is_nc_label_first' => ['default' => 0],
            'is_nc_label_second' => ['default' => 0],
            'is_nc_label_third' => ['default' => 0],
            'is_nc_label_fourth' => ['default' => 0],
            'is_energy_difference_report' => ['default' => 0],
            'number_min_range' => ['default' => 0.0000],
            'number_max_range' => ['default' => 0.0000],
            'is_remark_outrange' => ['default' => 0],
            'is_outrange_nc_enabled' => ['default' => 0],
            'scoring_min_range' => ['default' => 0],
            'scoring_max_range' => ['default' => 0],
            'scoring_step_range' => ['default' => 0],
            'is_displayIn_QR' => ['default' => 0],
            'enable_attachment' => ['default' => 0],
            'multi_imageupload_limit' => ['default' => 0],
            'past_days' => ['default' => 0],
            'future_days' => ['default' => 0],
            'type_settings' => ['default' => 0],
            'question_user' => ['default' => ""],
            'question_sku' => ['default' => ""],
            'question_material' => ['default' => ""],
            'question_resources' => ['default' => ""],
            'special_barcode_module_id' => ['default' => 0],
            'special_barcode_checksheet_id' => ['default' => 0],
            'special_barcode_question_id' => ['default' => 0],
            'special_barcode_parameters' => ['default' => ""],
            'is_qrcode_answer' => ['default' => 0],
            'is_qrcode_showalert' => ['default' => 0],
            'qrcode_type' => ['default' => ""],
            'is_notok_flag' => ['default' => 0],
            'is_option_remark_required' => ['default' => 0],
            'is_option_attachment_required' => ['default' => 0], //@Nilesh@28092026#OptionAttachmentRequired
            'displayIngreaterEqual' => ['default' => 0],
            'displayInlesserEqual' => ['default' => 0],
            'is_camera_only' => ['default' => 0],
            'is_autofill_answer' => ['default' => 0],
            'is_repeat_question' => ['default' => 0],
            'fvf_max_question_number' => ['default' => 0],
            'is_local_directory' => ['default' => 0],
            'local_directory_path' => ['default' => ""],
            'number_value_label' => ['default' => ""],
            'question_info_display' => ['default' => 0],
            'options_value' => ['default' => ''],
            'api_url' => ['default' => ''],
            'api_view_type' => ['default' => ''],
            'api_param_name' => ['default' => ''],
            'api_parameters' => ['default' => ''],
            'drilldown_exclude_same_option' => ['default' => 0],
            'drilldown_api' => ['default' => ''],
            'is_not_audited' => ['default' => 0], //@mitesh@02032026#NotAuditedButton
            'is_department_wise_nc' => ['default' => 0], //@bhavesh@17032026 - Department Wise NC
            'is_multi_nc_user_selection' => ['default' => 0], //@bhavesh@23032026 - End Department Wise N
            'question_level_edit' => ['default' => 0], //@mitesh@15042026#QuestionLevelEdit
            //@mitesh@24072026#sub_sectionExcelUpload - Optional hierarchy columns from export (absent in older files → defaults keep prior behaviour)
            'is_sub_section' => ['default' => 0],
            'parent_section_id' => ['default' => ''],
            'parent_section_name' => ['default' => ''],
        ];
        
        // Extract values for each column
        foreach ($columnDefinitions as $columnName => $definition) {
            $index = array_search($columnName, $columns_array);
            if ($index !== false) {
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                $value = $worksheet->getCell($columnLetter . $row)->getValue();
                $data[$columnName] = $value !== null ? $value : $definition['default'];
            } else {
                $data[$columnName] = $definition['default'];
            }
        }
        
        return $data;
    }

    /**
     * Process section
     * //@mitesh@24072026#sub_sectionExcelUpload - Optional $hierarchy supports main + nested sub-sections from export; omitted/empty keeps original behaviour
     */
    private function processSection($section_name, $section_universal_tag, $fvf_main_form_id, $hierarchy = array())
    {
        $section_name = trim($section_name);
        if (!$section_name) {
            throw new Exception('Section name is required');
        }

        $hasHierarchyColumns = !empty($hierarchy['has_hierarchy_columns']);
        $isSubSectionFlag = $this->normalizeExcelFlag($hierarchy['is_sub_section'] ?? 0);
        $parentSectionIdExcel = isset($hierarchy['parent_section_id']) ? (int) $hierarchy['parent_section_id'] : 0;
        $parentSectionName = isset($hierarchy['parent_section_name']) ? trim((string) $hierarchy['parent_section_name']) : '';

        $is_sub_section = 0;
        $parent_section_id = null;
        if ($hasHierarchyColumns && $isSubSectionFlag) {
            $parent_section_id = $this->resolveParentSectionIdForExcelUpload(
                $fvf_main_form_id,
                $parentSectionIdExcel,
                $parentSectionName
            );
            if ($parent_section_id) {
                $is_sub_section = 1;
            }
            //@mitesh@24072026#sub_sectionExcelUpload - If parent cannot be resolved, fall back to main-section create (do not fail whole upload)
        }

        //@mitesh@24072026#sub_sectionExcelUpload - Without hierarchy columns: exact prior lookup (name + form only)
        if (!$hasHierarchyColumns) {
            $array_arg = array(
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_section_name" => $section_name,
                "deleted_at" => "0000-00-00 00:00:00"
            );
            $existingSection = $this->Sitefunction->fetchData("form_via_form_main_sections", $array_arg)[0] ?? null;
        } else {
            $existingSection = $this->findExistingSectionForExcelUpload(
                $fvf_main_form_id,
                $section_name,
                $is_sub_section,
                $parent_section_id
            );
        }

        if ($existingSection) {
            $sectionID = $existingSection->fvf_section_id;

            // Update section if universal tag is provided
            if ($section_universal_tag) {
                $updateData = [
                    'universal_tag_id' => $section_universal_tag !== '' ? $section_universal_tag : null,
                    'order_sequence' => $sectionID
                ];
                $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, $updateData);
            }

            return array(
                'section_id' => $sectionID,
                'is_sub_section' => $is_sub_section ? 1 : (!empty($existingSection->is_sub_section) ? 1 : 0),
            );
        }

        // Create new section
        $insert_section = array(
            "fvf_section_name" => $section_name,
            "fvf_main_form_id" => $fvf_main_form_id,
            "universal_tag_id" => $section_universal_tag !== '' ? $section_universal_tag : null,
            "created_at" => CURRENT_DATETIME
        );
        if ($is_sub_section && $parent_section_id) {
            $insert_section["parent_section_id"] = (int) $parent_section_id;
            $insert_section["is_sub_section"] = 1;
        }

        $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $insert_section);

        // Update order sequence
        $this->Sitefunction->updateData(
            "form_via_form_main_sections",
            "fvf_section_id",
            $sectionID,
            array('order_sequence' => $sectionID)
        );

        return array(
            'section_id' => $sectionID,
            'is_sub_section' => ($is_sub_section && $parent_section_id) ? 1 : 0,
        );
    }

    //@mitesh@24072026#sub_sectionExcelUpload - When upload includes nested sub-sections, turn on related checksheet-control flags
    private function enableFormFlagsForSubSectionUpload($fvf_main_form_id)
    {
        if ((int) $fvf_main_form_id <= 0) {
            return;
        }

        $this->Sitefunction->updateData(
            "form_via_form_main_forms",
            "fvf_main_form_id",
            (int) $fvf_main_form_id,
            array(
                "is_section_wise_audit" => 1,
                "is_section_show" => 1,
                "enable_sub_section" => 1,
            )
        );
    }

    //@mitesh@24072026#sub_sectionExcelUpload - Normalize Excel flag values (1 / "1")
    private function normalizeExcelFlag($value)
    {
        if ($value === null || $value === '') {
            return 0;
        }
        if (is_bool($value)) {
            return $value ? 1 : 0;
        }
        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, array('1', 'true', 'yes', 'y'), true) ? 1 : 0;
    }

    //@mitesh@24072026#sub_sectionExcelUpload - Find existing main/sub section with hierarchy-aware scope
    private function findExistingSectionForExcelUpload($fvf_main_form_id, $section_name, $is_sub_section, $parent_section_id)
    {
        $this->db->from('form_via_form_main_sections');
        $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
        $this->db->where('fvf_section_name', $section_name);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        if ($is_sub_section && $parent_section_id) {
            $this->db->where('parent_section_id', (int) $parent_section_id);
        } else {
            $this->db->group_start();
            $this->db->where('parent_section_id IS NULL', null, false);
            $this->db->or_where('parent_section_id', 0);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('is_sub_section IS NULL', null, false);
            $this->db->or_where('is_sub_section', 0);
            $this->db->group_end();
        }
        $this->db->limit(1);
        return $this->db->get()->row();
    }

    //@mitesh@24072026#sub_sectionExcelUpload - Resolve/create parent main section for a sub-section row (id on same form, else name, else create by name)
    private function resolveParentSectionIdForExcelUpload($fvf_main_form_id, $parent_section_id_excel, $parent_section_name)
    {
        if ($parent_section_id_excel > 0) {
            $this->db->from('form_via_form_main_sections');
            $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
            $this->db->where('fvf_section_id', (int) $parent_section_id_excel);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->group_start();
            $this->db->where('parent_section_id IS NULL', null, false);
            $this->db->or_where('parent_section_id', 0);
            $this->db->group_end();
            $this->db->group_start();
            $this->db->where('is_sub_section IS NULL', null, false);
            $this->db->or_where('is_sub_section', 0);
            $this->db->group_end();
            $this->db->limit(1);
            $byId = $this->db->get()->row();
            if ($byId) {
                return (int) $byId->fvf_section_id;
            }
        }

        if ($parent_section_name === '') {
            return null;
        }

        $existingParent = $this->findExistingSectionForExcelUpload($fvf_main_form_id, $parent_section_name, 0, null);
        if ($existingParent) {
            return (int) $existingParent->fvf_section_id;
        }

        //@mitesh@24072026#sub_sectionExcelUpload - Parent main may have no questions (no export row); create shell so sub-section can nest
        $insert_parent = array(
            "fvf_section_name" => $parent_section_name,
            "fvf_main_form_id" => (int) $fvf_main_form_id,
            "created_at" => CURRENT_DATETIME
        );
        $newParentId = $this->Sitefunction->insertData("form_via_form_main_sections", $insert_parent);
        if ($newParentId) {
            $this->Sitefunction->updateData(
                "form_via_form_main_sections",
                "fvf_section_id",
                $newParentId,
                array('order_sequence' => $newParentId)
            );
            return (int) $newParentId;
        }

        return null;
    }

    /**
     * Process question
     */
    private function processQuestion($rowData, $sectionID, $fvf_main_form_id)
    {
        $question_name = trim($rowData['question_name']);
        if (!$question_name) {
            throw new Exception('Question name is required');
        }
        
        // Handle question image
        $question_image = $this->handleQuestionImage(
            $rowData['question_image'], 
            $fvf_main_form_id
        );
        
        // Validate options for specific question types
        if (in_array($rowData['answer_type'], ["Dropdown", "Radio", "Checkbox"])) {
            $qnOptions = array_filter(($rowData['question_options'] ? explode('##', $rowData['question_options']) : []), 
                function ($value) { return $value !== ''; });
            
            if (empty($qnOptions)) {
                throw new Exception('No options available for ' . $rowData['answer_type'] . ' question: ' . $question_name);
            }
        }
        
        // Prepare question data
        $questionData = $this->prepareQuestionData($rowData, $sectionID, $fvf_main_form_id, $question_image);
        
        // Check if question already exists
        $array_arg = array(
            "fvf_section_id" => $sectionID, 
            "fvf_main_field_name" => $question_name, 
            "deleted_at" => "0000-00-00 00:00:00"
        );
        
        $existingQuestion = $this->Sitefunction->fetchData("form_via_form_main_fields", $array_arg)[0] ?? null;
        
        if ($existingQuestion) {
            // Update existing question
            $questionID = $existingQuestion->fvf_main_field_id;
            $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $questionData);
        } else {
            // Insert new question
            $questionID = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $questionData);
        }
        
        // Update order sequence
        $this->Sitefunction->updateData(
            "form_via_form_main_fields", 
            "fvf_main_field_id", 
            $questionID, 
            array("order_sequence" => $questionID)
        );
        
        // Process options for specific question types
        if (in_array($rowData['answer_type'], array('Dropdown', 'Radio', 'Checkbox'))) {
            $this->processQuestionOptions($rowData, $questionID, $fvf_main_form_id);
        }
        
        return $questionID;
    }

    /**
     * Handle question image processing
     */
    private function handleQuestionImage($question_image, $fvf_main_form_id)
    {
        if (!$question_image || $question_image == 'N/A') {
            return null;
        }
        
        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_image;
        $question_image_ex = explode('.', $question_image);
        
        if (!$question_image_ex || !file_exists($imagePath)) {
            return null;
        }
        
        $newImageName = time() . rand(10, 50) . "." . end($question_image_ex);
        $newPath = FCPATH . "/uploads/form_via_form/question_image/" . $newImageName;
        
        if (copy($imagePath, $newPath)) {
            return $newImageName;
        }
        
        return null;
    }

    /**
     * Prepare question data for insertion/update
     */
    private function prepareQuestionData($rowData, $sectionID, $fvf_main_form_id, $question_image)
    {
        $data = array(
            "fvf_main_form_id" => $fvf_main_form_id,
            "fvf_section_id" => $sectionID,
            "fvf_main_field_name" => $rowData['question_name'] ?? null,
            "fvf_main_field_image" => $question_image,
            "fvf_main_field_info" => $rowData['question_info1'] ?? null,
            "fvf_main_field_info2" => $rowData['question_info2'] ?? null,
            "fvf_main_field_info3" => $rowData['question_info3'] ?? null,
            "fvf_main_field_info4" => $rowData['question_info4'] ?? null,
            "fvf_main_field_info5" => $rowData['question_info5'] ?? null,
            "fvf_main_field_type" => $rowData['answer_type'] ?? 'Textbox',
            "is_hide_question" => $rowData['is_hide_question'] ?? 0,
            "is_critical_point_mapping" => $rowData['critical_point_mapping'] ? 1 : NULL,
            "universal_tag_id" => $rowData['question_universal_tag'],
            "image_attachment" => $rowData['image_attachment'] ? 1 : NULL,
            "image_attachment_mandatory" => $rowData['image_attachment_mandatory'] ? 1 : NULL,
            "show_external_view_flag" => $rowData['show_external_view'] ? 1 : 0,
            "is_answer_remark" => $rowData['is_remark'] ? 1 : 0,
            "is_number_value" => $rowData['is_number_value'] ?? 0,
            "is_nc_flag" => $rowData['is_NC'] ? 1 : 0,
            "is_targetdate_required" => $rowData['is_target_date'] ? 1 : 0,
            "is_na" => $rowData['Is_na'] ? 1 : 0,
            "is_not_audited" => $rowData['is_not_audited'] ? 1 : 0,//@mitesh@02032026#NotAuditedButton
            "is_option_shuffle" => $rowData['is_option_shuffle'] ? 1 : 0,
            "is_submit_onselect" => $rowData['is_submit_onselect'] ? 1 : 0,
            "is_countermeasure_required" => $rowData['is_countermeasure_required'] ? 1 : 0,
            "is_answer_remark_required" => $rowData['is_answer_remark_required'] ? 1 : 0,
            "is_nc_hold" => $rowData['is_nc_hold'] ? 1 : 0,
            "is_improvement" => $rowData['is_improvement'] ? 1 : 0,
            "is_rnc" => $rowData['is_rnc'] ? 1 : 0,
            "is_task_completion_image_required" => $rowData['is_task_completion_image_required'] ? 1 : 0,
            "is_dynamic_completion_date" => $rowData['is_dynamic_completion_date'] ? 1 : 0,
            "is_nc_label_first" => $rowData['is_nc_label_first'] ? 1 : 0,
            "is_nc_label_second" => $rowData['is_nc_label_second'] ? 1 : 0,
            "is_nc_label_third" => $rowData['is_nc_label_third'] ? 1 : 0,
            "is_nc_label_fourth" => $rowData['is_nc_label_fourth'] ? 1 : 0,
            "is_energy_difference_report" => $rowData['is_energy_difference_report'] ?? 0,
            "radio_viewtype" => $rowData['view_as_button'] ? 1 : 0,
            "number_min_range" => $rowData['number_min_range'],
            "number_max_range" => $rowData['number_max_range'],
            "is_remark_outrange" => $rowData['is_remark_outrange'],
            "scoring_min_range" => $rowData['scoring_min_range'],
            "scoring_max_range" => $rowData['scoring_max_range'],
            "scoring_step_range" => $rowData['scoring_step_range'],
            "is_displayIn_QR" => $rowData['is_displayIn_QR'],
            "enable_attachment" => $rowData['enable_attachment'],
            "multi_imageupload_limit" => $rowData['multi_imageupload_limit'],
            "past_days" => $rowData['past_days'],
            "future_days" => $rowData['future_days'],
            "type_settings" => $rowData['type_settings'],
            "question_user" => $rowData['question_user'],
            "question_sku" => $rowData['question_sku'],
            "question_material" => $rowData['question_material'],
            "question_resources" => $rowData['question_resources'],
            "special_barcode_module_id" => $rowData['special_barcode_module_id'],
            "special_barcode_checksheet_id" => $rowData['special_barcode_checksheet_id'],
            "special_barcode_question_id" => $rowData['special_barcode_question_id'],
            "special_barcode_parameters" => $rowData['special_barcode_parameters'],
            "is_qrcode_answer" => $rowData['is_qrcode_answer'],
            "is_qrcode_showalert" => $rowData['is_qrcode_showalert'],
            "qrcode_type" => $rowData['qrcode_type'],
            "displayIngreaterEqual" => $rowData['displayIngreaterEqual'],
            "displayInlesserEqual" => $rowData['displayInlesserEqual'],
            "is_camera_only" => $rowData['is_camera_only'],
            "is_autofill_answer" => $rowData['is_autofill_answer'],
            "is_repeat_question" => $rowData['is_repeat_question'],//@mitesh@23092025
            "fvf_max_question_number" => $rowData['fvf_max_question_number'],
            "is_local_directory" => $rowData['is_local_directory'],
            "local_directory_path" => $rowData['local_directory_path'],
            "number_value_label" => $rowData['number_value_label'],
            "is_info_display_view" => $rowData['is_info_display_view'],
            "is_outrange_nc_enabled" => $rowData['is_outrange_nc_enabled'] ?? 0,
            "created_at" => CURRENT_DATETIME,
            //@bhavesh@17032026 - Department Wise NC
            "is_department_wise_nc" => $rowData['is_department_wise_nc'] ?? 0,
            "is_multi_nc_user_selection" => $rowData['is_multi_nc_user_selection'] ?? 0,
            //@bhavesh@23032026 - End Department Wise N
            "question_level_edit" => $rowData['question_level_edit'] ?? 0, //@mitesh@15042026#QuestionLevelEdit
        );
        
        // Handle number range setting
        if ($data['fvf_main_field_type'] == 'Number' && $data['number_max_range']) {
            $data['is_number_range'] = 1;
        }

        //@kiran@04022026 - Api , Drilldown , scan_to_api
        if ($data['fvf_main_field_type'] == 'Api' || $data['fvf_main_field_type'] == 'DrillDown' || $data['fvf_main_field_type'] == 'scan_to_api') {
            $data['api_url'] = $rowData['api_url'] ? $rowData['api_url'] : '';
            $data['api_view_type'] = $rowData['api_view_type'] ? $rowData['api_view_type'] : '';
            $data['api_param_name'] = $rowData['api_param_name'] ? $rowData['api_param_name'] : '';
            $data['api_parameters'] = $rowData['api_parameters'] ? $rowData['api_parameters'] : '';
            $data['drilldown_exclude_same_option'] = $rowData['drilldown_exclude_same_option'] ? $rowData['drilldown_exclude_same_option'] : 0;
            $data['drilldown_api'] = $rowData['drilldown_api'] ? $rowData['drilldown_api'] : '';
        }
        //end@kiran@04022026
                
        return $data;
    }

    /**
     * Process question options
     */
    private function processQuestionOptions($rowData, $questionID, $fvf_main_form_id)
    {
        $question_options_ex = array_filter(($rowData['question_options'] ? explode('##', $rowData['question_options']) : []), 
            function ($value) { return $value !== ''; });
        
        $question_options_images_ex = array_filter($rowData['option_image'] ? explode('##', $rowData['option_image']) : []);
        $question_option_value_ex = array_filter(
            $rowData['options_value'] ? explode('##', $rowData['options_value']) : [],
            function($value) {
                return $value !== '' && $value !== null;
            }
        ); //@kiran@03122025 - option values allow 0
        
        // Process color flags
        $is_color_flag_ex = [];
        if ($rowData['is_color_flag']) {
            $is_color_flag_ex = array_filter($rowData['is_color_flag'] ? explode('##', $rowData['is_color_flag']) : []);
        }
        
        $is_enable_color_flag_ex = [];
        if ($rowData['is_enable_color_flag']) {
            $is_enable_color_flag_ex = is_string($rowData['is_enable_color_flag']) ? 
                array_filter(explode('##', $rowData['is_enable_color_flag'])) : [];
        }
        
        // Process notok flags
        $is_notok_flag_ex = [];
        if ($rowData['is_notok_flag']) {
            $is_notok_flag_ex = is_string($rowData['is_notok_flag']) ? 
                array_filter(explode('##', $rowData['is_notok_flag'])) : [];
        }
        
        $is_option_remark_required_ex = [];
        if ($rowData['is_option_remark_required']) {
            $is_option_remark_required_ex = is_string($rowData['is_option_remark_required']) ? 
                array_filter(explode('##', $rowData['is_option_remark_required'])) : [];
        }

        // @Nilesh@28092026#OptionAttachmentRequired
        $is_option_attachment_required_ex = [];
        if ($rowData['is_option_attachment_required']) {
            $is_option_attachment_required_ex = is_string($rowData['is_option_attachment_required']) ? 
                array_filter(explode('##', $rowData['is_option_attachment_required'])) : [];
        }
        // end@Nilesh@28092026#OptionAttachmentRequired
        
        foreach ($question_options_ex as $keyop => $value_op) {
            $option_image = $this->handleOptionImage(
                $question_options_images_ex[$keyop] ?? null,
                $fvf_main_form_id,
                $rowData['answer_type']
            );
            
            $insert_option = array(
                "fvf_main_field_option_name" => trim($value_op),
                "fvf_main_field_type" => $rowData['answer_type'],
                "fvf_main_field_id" => $questionID,
                "fvf_main_field_option_value" => $question_option_value_ex[$keyop] !== '' ? $question_option_value_ex[$keyop] : NULL,
                "fvf_main_field_option_image" => $option_image,
                "is_color_flag" => $is_color_flag_ex[$keyop] ?? '',
                "enable_color_code_flag" => !empty($is_enable_color_flag_ex[$keyop]) ? '1' : '0',
                "is_notok_flag" => $is_notok_flag_ex[$keyop] ?? '',
                "is_option_remark_required" => $is_option_remark_required_ex[$keyop] ?? '',
                "is_option_attachment_required" => $is_option_attachment_required_ex[$keyop] ?? '', //@Nilesh@28092026#OptionAttachmentRequired
                "created_at" => CURRENT_DATETIME
            );
            
            // Check if option already exists
            $check_question_option = $this->Sitefunction->fetchData(
                "form_via_form_main_field_options", 
                array(
                    'fvf_main_field_id' => $questionID, 
                    'fvf_main_field_type' => $rowData['answer_type'], 
                    'fvf_main_field_option_name' => trim($value_op), 
                    'deleted_at' => '0000-00-00 00:00:00'
                )
            )[0] ?? "";
            
            if (!$check_question_option) {
                $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
            }
        }
    }

    /**
     * Handle option image processing
     */
    private function handleOptionImage($option_image, $fvf_main_form_id, $field_type)
    {
        if (!$option_image || $option_image == 'N/A' || $field_type != "Radio") {
            return null;
        }
        
        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $option_image;
        $option_image_ex = explode('.', $option_image);
        
        if (!$option_image_ex || !file_exists($imagePath)) {
            return null;
        }
        
        $newImageName = time() . rand(10, 50) . "." . end($option_image_ex);
        $newPath = FCPATH . "/uploads/form_via_form/option_image/" . $newImageName;
        
        if (copy($imagePath, $newPath)) {
            return $newImageName;
        }
        
        return null;
    }
}
?>