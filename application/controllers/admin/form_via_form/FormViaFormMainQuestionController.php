<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing; //@mitesh@04022026#PFD_validation_pqcs1

if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require FCPATH . 'vendor/autoload.php';
}


class FormViaFormMainQuestionController extends CI_Controller
{

    protected $module_name;
    protected $department;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ImageUpload');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->suppressCorruptXlsReaderWarnings();
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->module_name = $this->session->userdata("is_user_logged_in")['module_name'];
        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
        $this->department = isset($this->session->userdata("is_user_logged_in")['department']) ? $this->session->userdata("is_user_logged_in")['department'] : "";
        $this->group_id = $this->session->userdata("is_user_logged_in")['group_id'];
    }

    /** New Design **/
    public function formViaFormMainFieldNew($fvf_main_form_id)
    {
        $fvf_main_field_id = $this->input->get("id");
        $module_flow_id = $this->input->get("module_flow_id");
        if ($fvf_main_field_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_fields", "fvf_main_field_id", $fvf_main_field_id);
            $data['field_options'] = $this->FormViaFormMainModel->getMainFieldOptions($fvf_main_field_id);
            $data['fvf_main_field_id'] = $fvf_main_field_id;
        }

        $module_flow = $this->Sitefunction->fetchData("form_module_flow", array('form_id' => $fvf_main_form_id));
        $data['module_flow_id'] = ($module_flow_id) ? $module_flow_id : $module_flow[0]->module_flow_id;

        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet")[0] ?? "";

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_field_id,fvf_main_field_name")[0] ?? "";

        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "question", "id" => $fvf_main_field_id, "fvf_main_form_id" => $fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);
        $data['is_resource_question'] = $this->FormViaFormMainModel->checkIsResourceQuestion($fvf_main_form_id, $fvf_main_field_id);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;
        $data['mainform_data'] = $mainform;

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules", array("module_type" => "form_via_form", "deleted_at" => "0000-00-00 00:00:00", "company_id" => $this->company_id, "module_status" => 0), "module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */

        $section_list = $this->FormViaFormMainModel->fvfMaiFormSectionList($fvf_main_form_id);
        $data['section_list'] = $section_list;

        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        /* end */

        $data['flags'] = $this->esgReportFlags();

        $this->load->view('form_via_form/main/new/form_via_form_main_field_new', $data);
    }

    public function formViaFormMainFieldStoreNew()
    {
        // add is_repeat_label in this function #vipin@15Apr2023
        // add fvf_section_user in this function #vipin@27Apr2023
        // echo '<pre>';print_r($this->input->post());die();
        // echo '<pre>';
        // print_r($_FILES);
        // exit;
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        //print_r($fvf_main_form_id);
        //die;

        $section_id_edit = $this->input->post("section_id_edit");
        $section_id = $this->input->post("section_id");
        $question_info = $this->input->post("question_info");
        $question_mask = $this->input->post("question_mask");

        //specification added
        $question_specification1 = $this->input->post("question_specification1");
        $question_specification2 = $this->input->post("question_specification2");
        $question_specification3 = $this->input->post("question_specification3");
        $question_specification4 = $this->input->post("question_specification4");
        $question_specification5 = $this->input->post("question_specification5");


        $global_tag_id = $this->input->post("global_tag_id");
        $question_nc = $this->input->post("question_nc");
        $question_na = $this->input->post("question_na");//@mitesh@19022026#NaLabelDynamic
        $question_not_audited = $this->input->post("question_not_audited");//@mitesh@24022026#NotAuditedButton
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
        $is_autofill_answer = $this->input->post("is_autofill_answer");
        $is_critical_point_mapping = $this->input->post("is_critical_point_mapping");
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $image_attachment = $this->input->post("image_attachment");
        $is_camera_only = $this->input->post("is_camera_only");
        $image_attachment_mandatory = $this->input->post("image_attachment_mandatory");

        $question_resources = $this->input->post("question_resources");
        $question_material = $this->input->post("question_material");
        $question_user = $this->input->post("question_user");

        $is_repeat_section = $this->input->post("is_repeat_section");
        $is_repeat_label = $this->input->post("is_repeat_label");
        $fvf_section_users = $this->input->post("section_users");

        $api_url = $this->input->post("api_url");
        $api_param_name = $this->input->post("api_param_name");
        $api_parameters = $this->input->post("api_parameters");

        $is_notok_flag = $this->input->post("is_notok_flag");
        $ans_option_value = $this->input->post("ans_option_value");

        $is_value = $this->input->post("is_value");

        $fvf_max_question_number = $this->input->post("fvf_max_question_number");

        $is_displayIn_QR = $this->input->post("is_displayIn_QR");
        $displayIngreaterEqual = $this->input->post("is_displayIn_greaterEqual");
        $displayInlesserEqual = $this->input->post("is_displayIn_lesserEqual");



        //add color code feilds
        $enable_color_code_flag = $this->input->post("enable_color_code_flag");
        $is_color_flag = $this->input->post("is_color_flag");

        //echo '<pre>';print_r($is_color_flag);die();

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
        $is_remark_outrange = $this->input->post("is_remark_outrange");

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

        //nc types added
        $is_nc_label_first = $this->input->post("is_nc_label_first");
        $is_nc_label_second = $this->input->post("is_nc_label_second");
        $is_nc_label_third = $this->input->post("is_nc_label_third");
        $is_nc_label_fourth = $this->input->post("is_nc_label_fourth");

        $is_qrcode_answer = $this->input->post("is_qrcode_answer");
        //get qr checklist last #vipin@10Apr2023
        $is_qrcode_showalert = $this->input->post("is_qrcode_showalert");
        $qr_linked_checksheet_id = $this->input->post("qr_linked_checksheet_id");
        $qr_linked_question_id = $this->input->post("qr_linked_question_id");
        // echo "<pre>"; print_r($_POST); die;

        $radio_viewtype = $this->input->post("radio_viewtype");

        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }
        /* Insert code*/
        foreach ($section_id as $key => $value) {
            $array_arg_check = array("table" => "form_via_form_main_sections", "fieldname" => "fvf_section_name", "id" => $value, "fieldname2" => "fvf_main_form_id", "id2" => $fvf_main_form_id, "fieldnotequal" => null, "fieldnotid" => null);
            $already_section = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            $fvf_section_users = $fvf_section_users[$key] ? implode(',', $fvf_section_users[$key]) : '';
            if ($already_section) {
                $sectionID = $already_section->fvf_section_id;
            } else {
                $sectionData = array(
                    "fvf_section_name" => trim($value),
                    "is_repeat_section" => $is_repeat_section[$key] ? 1 : 0,
                    "is_repeat_label" => $is_repeat_section[$key] ? $is_repeat_label[$key] : null,
                    "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
                    "is_hide_section" => $is_hide_section[$key] ? 1 : 0,
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "created_at" => CURRENT_DATETIME
                );
                $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $sectionData);

                $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, array('order_sequence' => $sectionID));
            }

            $sec_que = $question_name[$key];

            foreach ($sec_que as $qkey => $qvalue) {

                $ans_type = $answer_type[$key][$qkey];
                if (!$ans_type) {
                    continue;
                }
                //added by Vipin@25Oct2023
                // print_r($ans_type);
                // exit;
                if ($ans_type == 'Radio') {
                    $is_submit_onselect[$key][$qkey] = 0;
                }

                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "global_tag_id" => $global_tag_id[$key][$qkey] ? $global_tag_id[$key][$qkey] : 0,
                    "fvf_main_field_name" => trim($qvalue),
                    "fvf_main_field_info" => $question_info[$key][$qkey] ? $question_info[$key][$qkey] : '',
                    "fvf_main_field_nc_name" => $question_nc[$key][$qkey],
                    "fvf_main_field_na_name" => $question_na[$key][$qkey],//@mitesh@19022026#NaLabelDynamic
                    "fvf_main_field_not_audited_name" => $question_not_audited[$key][$qkey],//@mitesh@24022026#NotAuditedButton
                    "fvf_main_field_mask_name" => $question_mask[$key][$qkey],

                    "fvf_main_question_specification_first" => $question_specification1[$key][$qkey],
                    "fvf_main_question_specification_second" => $question_specification2[$key][$qkey],
                    "fvf_main_question_specification_third" => $question_specification3[$key][$qkey],
                    "fvf_main_question_specification_fourth" => $question_specification4[$key][$qkey],
                    "fvf_main_question_specification_fifth" => $question_specification5[$key][$qkey],

                    "is_nc_label_first" => $is_nc_label_first[$key][$qkey] ? 1 : 0,
                    "is_nc_label_second" => $is_nc_label_second[$key][$qkey] ? 1 : 0,
                    "is_nc_label_third" => $is_nc_label_third[$key][$qkey] ? 1 : 0,
                    "is_nc_label_fourth" => $is_nc_label_fourth[$key][$qkey] ? 1 : 0,

                    "fvf_main_field_type" => $ans_type ? $ans_type : '',
                    "scoring_min_range" => $scoring_min_range[$key][$qkey] ? $scoring_min_range[$key][$qkey] : 0,
                    "scoring_max_range" => $scoring_max_range[$key][$qkey] ? $scoring_max_range[$key][$qkey] : 0,
                    "scoring_step_range" => $scoring_step_range[$key][$qkey] ? $scoring_step_range[$key][$qkey] : 0,
                    "is_critical_point_mapping" => $is_critical_point_mapping[$key][$qkey] ? $is_critical_point_mapping[$key][$qkey] : 0,
                    "show_external_view_flag" => $show_external_view_flag[$key][$qkey] ? $show_external_view_flag[$key][$qkey] : 0,

                    "image_attachment" => $image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "is_camera_only" => $is_camera_only[$key][$qkey] ? $is_camera_only[$key][$qkey] : 0,
                    "is_answer_image" => $image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "image_attachment_mandatory" => $image_attachment_mandatory[$key][$qkey] ? $image_attachment_mandatory[$key][$qkey] : 0,
                    "question_resources" => $question_resources[$key][$qkey] ? implode(',', $question_resources[$key][$qkey]) : '',
                    "question_material" => $question_material[$key][$qkey] ? implode(',', $question_material[$key][$qkey]) : '',
                    "question_user" => $question_user[$key][$qkey] ? implode(',', $question_user[$key][$qkey]) : '',
                    "is_answer_remark" => $is_question_remark[$key][$qkey] ? $is_question_remark[$key][$qkey] : 0,
                    "is_nc_flag" => $is_question_nc[$key][$qkey] ? $is_question_nc[$key][$qkey] : 0,
                    "is_improvement" => $is_question_improvement[$key][$qkey] ? $is_question_improvement[$key][$qkey] : 0,
                    "is_rnc" => $is_question_rnc[$key][$qkey] ? $is_question_rnc[$key][$qkey] : 0,
                    "is_task_completion_image_required" => $is_task_completion_image_required[$key][$qkey] ? $is_task_completion_image_required[$key][$qkey] : 0,
                    "is_dynamic_completion_date" => $is_dynamic_completion_date[$key][$qkey] ? $is_dynamic_completion_date[$key][$qkey] : 0,
                    "is_autofill_answer" => $is_autofill_answer[$key][$qkey] ? $is_autofill_answer[$key][$qkey] : 0,
                    "is_value" => $is_value[$key][$qkey] ? $is_value[$key][$qkey] : NULL,
                    "api_url" => $api_url[$key][$qkey] ? $api_url[$key][$qkey] : NULL,
                    "api_param_name" => $api_param_name[$key][$qkey] ? $api_param_name[$key][$qkey] : NULL,
                    "api_parameters" => $api_parameters[$key][$qkey] ? implode(',', $api_parameters[$key][$qkey]) : '',
                    "fvf_max_question_number" => $fvf_max_question_number[$key][$qkey] ? $fvf_max_question_number[$key][$qkey] : '',
                    "is_displayIn_QR" => $is_displayIn_QR[$key][$qkey] ? $is_displayIn_QR[$key][$qkey] : NULL,
                    "displayIngreaterEqual" => $displayIngreaterEqual[$key][$qkey] ? $displayIngreaterEqual[$key][$qkey] : NULL,
                    "displayInlesserEqual" => $displayInlesserEqual[$key][$qkey] ? $displayInlesserEqual[$key][$qkey] : NULL,
                    "linked_module_id" => $linked_module_id[$key][$qkey] ? $linked_module_id[$key][$qkey] : '',
                    "linked_checksheet_id" => $linked_checksheet_id[$key][$qkey] ? $linked_checksheet_id[$key][$qkey] : '',
                    "linked_question_id" => $linked_question_id[$key][$qkey] ? implode(',', $linked_question_id[$key][$qkey]) : '',
                    "linked_range_type" => $linked_range_type[$key][$qkey] ? $linked_range_type[$key][$qkey] : '',
                    "special_barcode_module_id" => $special_barcode_module_id[$key][$qkey] ? $special_barcode_module_id[$key][$qkey] : '',
                    "special_barcode_checksheet_id" => $special_barcode_checksheet_id[$key][$qkey] ? $special_barcode_checksheet_id[$key][$qkey] : '',
                    "special_barcode_question_id" => $special_barcode_question_id[$key][$qkey] ? $special_barcode_question_id[$key][$qkey] : '',
                    "special_barcode_parameters" => $special_barcode_parameters[$key][$qkey] ? implode(',', $special_barcode_parameters[$key][$qkey]) : '',
                    "is_concern_question" => $is_concern_question[$key][$qkey] ? $is_concern_question[$key][$qkey] : 0,
                    "is_rpn_question" => $is_rpn_question[$key][$qkey] ? $is_rpn_question[$key][$qkey] : 0,
                    "esg_report_flag" => $esg_report_flag[$key][$qkey] ? $esg_report_flag[$key][$qkey] : null,
                    "esg_answer_formula" => $esg_answer_formula[$key][$qkey] ? $esg_answer_formula[$key][$qkey] : null,
                    "is_hide_question" => $is_hide_question[$key][$qkey] ? $is_hide_question[$key][$qkey] : null,
                    "fvf_main_field_info2" => $question_info_2[$key][$qkey] ? $question_info_2[$key][$qkey] : '',
                    "fvf_main_field_info3" => $question_info_3[$key][$qkey] ? $question_info_3[$key][$qkey] : '',
                    "fvf_main_field_info4" => $question_info_4[$key][$qkey] ? $question_info_4[$key][$qkey] : '',
                    "fvf_main_field_info5" => $question_info_5[$key][$qkey] ? $question_info_5[$key][$qkey] : '',
                    "is_number_value" => $is_number_value[$key][$qkey] ? $is_number_value[$key][$qkey] : '',
                    "is_info_display_view" => $is_info_display_view[$key][$qkey] ? $is_info_display_view[$key][$qkey] : '',
                    "api_view_type" => $api_view_type[$key][$qkey] ? $api_view_type[$key][$qkey] : 1,
                    "number_min_range" => $number_min_range[$key][$qkey] && $ans_type == 'Number' ? $number_min_range[$key][$qkey] : NULL,
                    "number_max_range" => $number_max_range[$key][$qkey] && $ans_type == 'Number' ? $number_max_range[$key][$qkey] : NULL,
                    "is_remark_outrange" => $is_remark_outrange[$key][$qkey] ? $is_remark_outrange[$key][$qkey] : 0,
                    "is_answer_remark_required" => $is_answer_remark_required[$key][$qkey] ? $is_answer_remark_required[$key][$qkey] : NULL,
                    "is_value_operation" => $is_value_operation[$key][$qkey] ? $is_value_operation[$key][$qkey] : 1,
                    "is_option_shuffle" => $is_option_shuffle[$key][$qkey] ? $is_option_shuffle[$key][$qkey] : NULL,
                    "is_local_directory" => $is_local_directory[$key][$qkey] ? $is_local_directory[$key][$qkey] : NULL,
                    "local_directory_path" => $local_directory_path[$key][$qkey] ? $local_directory_path[$key][$qkey] : NULL,
                    "is_value_approval" => $is_value_approval[$key][$qkey] ? $is_value_approval[$key][$qkey] : NULL,
                    "is_fetchqty_btn" => $is_fetchqty_btn[$key][$qkey] ? $is_fetchqty_btn[$key][$qkey] : NULL,
                    "is_energy_consumption_formula" => $is_energy_consumption_formula[$key][$qkey] ? $is_energy_consumption_formula[$key][$qkey] : NULL,
                    "is_energy_difference_report" => $is_energy_difference_report[$key][$qkey] ? $is_energy_difference_report[$key][$qkey] : NULL,
                    "is_submit_onselect" => $is_submit_onselect[$key][$qkey] ? $is_submit_onselect[$key][$qkey] : NULL,
                    "is_na" => $is_na[$key][$qkey] ? $is_na[$key][$qkey] : NULL,
                    "is_countermeasure_required" => $is_countermeasure_required[$key][$qkey] ? $is_countermeasure_required[$key][$qkey] : 0,
                    "is_targetdate_required" => $is_targetdate_required[$key][$qkey] ? $is_targetdate_required[$key][$qkey] : 0,
                    "is_nc_hold" => $is_nc_hold[$key][$qkey] ? $is_nc_hold[$key][$qkey] : NULL,
                    "is_qrcode_answer" => $is_qrcode_answer[$key][$qkey] ? 1 : 0,
                    "is_qrcode_showalert" => $is_qrcode_showalert[$key][$qkey] ? 1 : 0,
                    //qr code show alert save in insert array #vipin@10Apr2023
                    "qr_linked_checksheet_id" => $qr_linked_checksheet_id[$key][$qkey] ? $qr_linked_checksheet_id[$key][$qkey] : '',
                    "qr_linked_question_id" => $qr_linked_question_id[$key][$qkey] ? $qr_linked_checksheet_id[$key][$qkey] : '',
                    "radio_viewtype" => $radio_viewtype[$key][$qkey] ? $radio_viewtype[$key][$qkey] : 0,
                    "created_at" => CURRENT_DATETIME
                );

                $insert_question['is_number_range'] = 0;
                //vipin#01Dec2023
                if ($ans_type == 'Number' && ($number_min_range[$key][$qkey] != 0 || $number_max_range[$key][$qkey] != 0)) {
                    $insert_question['is_number_range'] = 1;
                }

                if (!empty($_FILES['question_image']['name'][$key][$qkey])) {
                    $valid_image = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_image']['name'][$key][$qkey], 'image');
                    if ($valid_image) {
                        $_FILES['fvf_main_field_image'] = array(
                            'name' => $_FILES['question_image']['name'][$key][$qkey],
                            'type' => $_FILES['question_image']['type'][$key][$qkey],
                            'tmp_name' => $_FILES['question_image']['tmp_name'][$key][$qkey],
                            'error' => $_FILES['question_image']['error'][$key][$qkey],
                            'size' => $_FILES['question_image']['size'][$key][$qkey]
                        );
                        if ($_FILES['fvf_main_field_image']['name']) {
                            $upload_path = FVF_QUESTION_IMAGE_PATH;
                            $insert_question['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                        }
                    }
                }

                // add video type question #vipin@20052023
                if (!empty($_FILES['question_video']['name'][$key][$qkey])) {
                    //vipin@22062023
                    $valid_video = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_video']['name'][$key][$qkey], 'video');
                    if ($valid_video) {
                        if ($_FILES['question_video']['size'][$key][$qkey] <= 52428800) {
                            $_FILES['fvf_main_field_video'] = array(
                                'name' => $_FILES['question_video']['name'][$key][$qkey],
                                'type' => $_FILES['question_video']['type'][$key][$qkey],
                                'tmp_name' => $_FILES['question_video']['tmp_name'][$key][$qkey],
                                'error' => $_FILES['question_video']['error'][$key][$qkey],
                                'size' => $_FILES['question_video']['size'][$key][$qkey]
                            );
                            if ($_FILES['fvf_main_field_video']['name']) {
                                $upload_path = 'uploads/form_via_form/question_video/' . date('Y/m/d') . '/';
                                $insert_question['fvf_main_field_video'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_video');
                            }
                        }
                    }
                }

                // add pdf type question #vipin@22062023
                if (!empty($_FILES['question_pdf']['name'][$key][$qkey])) {
                    //vipin@22062023
                    $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_pdf']['name'][$key][$qkey], 'pdf');
                    if ($valid_pdf) {
                        if ($_FILES['question_pdf']['size'][$key][$qkey] <= 10485760) {
                            $_FILES['fvf_main_field_pdf'] = array(
                                'name' => $_FILES['question_pdf']['name'][$key][$qkey],
                                'type' => $_FILES['question_pdf']['type'][$key][$qkey],
                                'tmp_name' => $_FILES['question_pdf']['tmp_name'][$key][$qkey],
                                'error' => $_FILES['question_pdf']['error'][$key][$qkey],
                                'size' => $_FILES['question_pdf']['size'][$key][$qkey]
                            );
                            if ($_FILES['fvf_main_field_pdf']['name']) {
                                $upload_path = 'uploads/form_via_form/question_pdf/' . date('Y/m/d') . '/';
                                $insert_question['fvf_main_field_pdf'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_pdf');
                            }
                        }
                    }
                }

                $ques_insert_id = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);


                $orderSequence = array(
                    "order_sequence" => $ques_insert_id
                );
                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_form_id", $ques_insert_id, $orderSequence);


                if (!$ques_insert_id) {
                    continue;
                }

                if ($ans_type == 'Dropdown' || $ans_type == 'Checkbox' || $ans_type == 'Radio') {
                    $this->db->where('fvf_main_field_id', $ques_insert_id);
                    $this->db->where('fvf_main_field_type !=', $ans_type);
                    $this->db->delete('form_via_form_main_field_options');

                    $ans_arr = $answer_option[$key][$qkey];
                    foreach ($ans_arr as $dkey => $dvalue) {

                        $is_notok_flag_value = $is_notok_flag[$key][$qkey][$dkey];

                        $enable_color_code_flag_value = $enable_color_code_flag[$key][$qkey][$dkey];
                        $is_color_flag_value = $is_color_flag[$key][$qkey][$dkey];

                        $ans_option_value_val = $ans_option_value[$key][$qkey][$dkey];
                        $is_option_remark_required_value = $is_option_remark_required[$key][$qkey][$dkey];

                        $insert_option = array(
                            "fvf_main_field_option_name" => trim($dvalue),
                            "fvf_main_field_type" => $ans_type,
                            "fvf_main_field_id" => $ques_insert_id,
                            "is_notok_flag" => $is_notok_flag_value ? 1 : null,
                            "enable_color_code_flag" => $enable_color_code_flag_value ? 1 : '',
                            "is_color_flag" => $is_color_flag_value ? $is_color_flag_value : '',
                            "fvf_main_field_option_value" => $ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required" => $is_option_remark_required_value ? 1 : 0,
                            "created_at" => CURRENT_DATETIME
                        );

                        if (!empty($_FILES['ans_option_image']['name'][$key][$qkey][$dkey])) {
                            $_FILES['fvf_main_field_option_image'] = array(
                                'name' => $_FILES['ans_option_image']['name'][$key][$qkey][$dkey],
                                'type' => $_FILES['ans_option_image']['type'][$key][$qkey][$dkey],
                                'tmp_name' => $_FILES['ans_option_image']['tmp_name'][$key][$qkey][$dkey],
                                'error' => $_FILES['ans_option_image']['error'][$key][$qkey][$dkey],
                                'size' => $_FILES['ans_option_image']['size'][$key][$qkey][$dkey]
                            );
                            if ($_FILES['fvf_main_field_option_image']['name']) {
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_main_field_option_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_option_image');
                            }
                        }

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                        //print_r($inserted_option); die;
                    }
                } else {
                    $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id ", $ques_insert_id);
                }
            }
        }
        /* Insert end*/


        /* Edit Code*/
        foreach ($section_id_edit as $key => $value) {
            $array_arg_check = array("table" => "form_via_form_main_sections", "fieldname" => "fvf_section_name", "id" => $value, "fieldname2" => "fvf_main_form_id", "id2" => $fvf_main_form_id, "fieldnotequal" => null, "fieldnotid" => null);
            $already_section = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
            $fvf_section_users = $fvf_section_users[$key] ? implode(',', $fvf_section_users[$key]) : '';
            if (!$already_section) {
                $sectionData = array(
                    "fvf_section_name" => trim($value),
                    "is_repeat_section" => $is_repeat_section[$key] ? 1 : 0,
                    "is_repeat_label" => $is_repeat_section[$key] ? $is_repeat_label[$key] : null,
                    "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
                    "is_hide_section" => $is_hide_section[$key] ? 1 : 0,
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "updated_at" => CURRENT_DATETIME
                );
                $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $key, $sectionData);
            } else {
                $sectionData = array(
                    "fvf_section_name" => trim($value), //Update section name on update
                    "is_repeat_section" => $is_repeat_section[$key] ? 1 : 0,
                    "is_repeat_label" => $is_repeat_section[$key] ? $is_repeat_label[$key] : null,
                    "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
                    "is_hide_section" => $is_hide_section[$key] ? 1 : 0,
                );
                $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $key, $sectionData);
            }

            $sectionID = $key;
            //echo '<pre>'; print_r($sectionID);
            $sec_que = $question_name_edit[$key];
            //echo '<pre>';print_r($sec_que);//die();

            $sec_que_new = $question_name[$key];
            //echo '<pre>';print_r($sec_que_new);//die();
            foreach ($sec_que as $qkey => $qvalue) {

                $ans_type = $answer_type_edit[$key][$qkey];
                if (!$ans_type) {
                    continue;
                }
                if ($ans_type != 'Radio') {
                    $is_submit_onselect[$key][$qkey] = 0;
                }
                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "global_tag_id" => $global_tag_id[$key][$qkey] ? $global_tag_id[$key][$qkey] : 0,
                    "fvf_main_field_name" => trim($qvalue),
                    "fvf_main_field_info" => $question_info[$key][$qkey] ? $question_info[$key][$qkey] : '',
                    "fvf_main_field_nc_name" => $question_nc[$key][$qkey],
                    "fvf_main_field_na_name" => $question_na[$key][$qkey],//@mitesh@19022026#NaLabelDynamic
                    "fvf_main_field_not_audited_name" => $question_not_audited[$key][$qkey],//@mitesh@24022026#NotAuditedButton
                    "fvf_main_field_mask_name" => $question_mask[$key][$qkey],

                    "fvf_main_question_specification_first" => $question_specification1[$key][$qkey],
                    "fvf_main_question_specification_second" => $question_specification2[$key][$qkey],
                    "fvf_main_question_specification_third" => $question_specification3[$key][$qkey],
                    "fvf_main_question_specification_fourth" => $question_specification4[$key][$qkey],
                    "fvf_main_question_specification_fifth" => $question_specification5[$key][$qkey],

                    "is_nc_label_first" => $is_nc_label_first[$key][$qkey] ? 1 : 0,
                    "is_nc_label_second" => $is_nc_label_second[$key][$qkey] ? 1 : 0,
                    "is_nc_label_third" => $is_nc_label_third[$key][$qkey] ? 1 : 0,
                    "is_nc_label_fourth" => $is_nc_label_fourth[$key][$qkey] ? 1 : 0,

                    "fvf_main_field_type" => $ans_type ? $ans_type : '',
                    "scoring_min_range" => $scoring_min_range[$key][$qkey] ? $scoring_min_range[$key][$qkey] : 0,
                    "scoring_max_range" => $scoring_max_range[$key][$qkey] ? $scoring_max_range[$key][$qkey] : 0,
                    "scoring_step_range" => $scoring_step_range[$key][$qkey] ? $scoring_step_range[$key][$qkey] : 0,
                    "is_critical_point_mapping" => $is_critical_point_mapping[$key][$qkey] ? $is_critical_point_mapping[$key][$qkey] : 0,
                    "show_external_view_flag" => $show_external_view_flag[$key][$qkey] ? $show_external_view_flag[$key][$qkey] : 0,

                    "image_attachment" => $image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "is_camera_only" => $is_camera_only[$key][$qkey] ? $is_camera_only[$key][$qkey] : 0,
                    "is_answer_image" => $image_attachment[$key][$qkey] ? $image_attachment[$key][$qkey] : 0,
                    "image_attachment_mandatory" => $image_attachment_mandatory[$key][$qkey] ? $image_attachment_mandatory[$key][$qkey] : 0,
                    "question_resources" => $question_resources[$key][$qkey] ? implode(',', $question_resources[$key][$qkey]) : '',
                    "question_material" => $question_material[$key][$qkey] ? implode(',', $question_material[$key][$qkey]) : '',
                    "question_user" => $question_user[$key][$qkey] ? implode(',', $question_user[$key][$qkey]) : '',
                    "is_answer_remark" => $is_question_remark[$key][$qkey] ? $is_question_remark[$key][$qkey] : 0,
                    "is_nc_flag" => $is_question_nc[$key][$qkey] ? $is_question_nc[$key][$qkey] : 0,
                    "is_improvement" => $is_question_improvement[$key][$qkey] ? $is_question_improvement[$key][$qkey] : 0,
                    "is_rnc" => $is_question_rnc[$key][$qkey] ? $is_question_rnc[$key][$qkey] : 0,
                    "is_task_completion_image_required" => $is_task_completion_image_required[$key][$qkey] ? $is_task_completion_image_required[$key][$qkey] : 0,
                    "is_dynamic_completion_date" => $is_dynamic_completion_date[$key][$qkey] ? $is_dynamic_completion_date[$key][$qkey] : 0,
                    "is_autofill_answer" => $is_autofill_answer[$key][$qkey] ? $is_autofill_answer[$key][$qkey] : 0,
                    "is_value" => $is_value[$key][$qkey] ? $is_value[$key][$qkey] : NULL,
                    "api_url" => $api_url[$key][$qkey] ? $api_url[$key][$qkey] : NULL,
                    "api_param_name" => $api_param_name[$key][$qkey] ? $api_param_name[$key][$qkey] : NULL,
                    "api_parameters" => $api_parameters[$key][$qkey] ? implode(',', $api_parameters[$key][$qkey]) : '',
                    "fvf_max_question_number" => $fvf_max_question_number[$key][$qkey] ? $fvf_max_question_number[$key][$qkey] : '',
                    "is_displayIn_QR" => $is_displayIn_QR[$key][$qkey] ? $is_displayIn_QR[$key][$qkey] : NULL,
                    "displayIngreaterEqual" => $displayIngreaterEqual[$key][$qkey] ? $displayIngreaterEqual[$key][$qkey] : NULL,
                    "displayInlesserEqual" => $displayInlesserEqual[$key][$qkey] ? $displayInlesserEqual[$key][$qkey] : NULL,
                    "linked_module_id" => $linked_module_id[$key][$qkey] ? $linked_module_id[$key][$qkey] : '',
                    "linked_checksheet_id" => $linked_checksheet_id[$key][$qkey] ? $linked_checksheet_id[$key][$qkey] : '',
                    "linked_question_id" => $linked_question_id[$key][$qkey] ? implode(',', $linked_question_id[$key][$qkey]) : '',
                    "linked_range_type" => $linked_range_type[$key][$qkey] ? $linked_range_type[$key][$qkey] : '',
                    "special_barcode_module_id" => $special_barcode_module_id[$key][$qkey] ? $special_barcode_module_id[$key][$qkey] : '',
                    "special_barcode_checksheet_id" => $special_barcode_checksheet_id[$key][$qkey] ? $special_barcode_checksheet_id[$key][$qkey] : '',
                    "special_barcode_question_id" => $special_barcode_question_id[$key][$qkey] ? $special_barcode_question_id[$key][$qkey] : '',
                    "special_barcode_parameters" => $special_barcode_parameters[$key][$qkey] ? implode(',', $special_barcode_parameters[$key][$qkey]) : '',
                    "is_concern_question" => $is_concern_question[$key][$qkey] ? $is_concern_question[$key][$qkey] : 0,
                    "is_rpn_question" => $is_rpn_question[$key][$qkey] ? $is_rpn_question[$key][$qkey] : 0,
                    "esg_report_flag" => $esg_report_flag[$key][$qkey] ? $esg_report_flag[$key][$qkey] : null,
                    "esg_answer_formula" => $esg_answer_formula[$key][$qkey] ? $esg_answer_formula[$key][$qkey] : null,
                    "is_hide_question" => $is_hide_question[$key][$qkey] ? $is_hide_question[$key][$qkey] : null,
                    "fvf_main_field_info2" => $question_info_2[$key][$qkey] ? $question_info_2[$key][$qkey] : '',
                    "fvf_main_field_info3" => $question_info_3[$key][$qkey] ? $question_info_3[$key][$qkey] : '',
                    "fvf_main_field_info4" => $question_info_4[$key][$qkey] ? $question_info_4[$key][$qkey] : '',
                    "fvf_main_field_info5" => $question_info_5[$key][$qkey] ? $question_info_5[$key][$qkey] : '',
                    "is_number_value" => $is_number_value[$key][$qkey] ? $is_number_value[$key][$qkey] : '',
                    "is_info_display_view" => $is_info_display_view[$key][$qkey] ? $is_info_display_view[$key][$qkey] : '',
                    "api_view_type" => $api_view_type[$key][$qkey] ? $api_view_type[$key][$qkey] : '',
                    "number_min_range" => $number_min_range[$key][$qkey] && $ans_type == 'Number' ? $number_min_range[$key][$qkey] : NULL,
                    "number_max_range" => $number_max_range[$key][$qkey] && $ans_type == 'Number' ? $number_max_range[$key][$qkey] : NULL,
                    "is_remark_outrange" => $is_remark_outrange[$key][$qkey] ? $is_remark_outrange[$key][$qkey] : 0,
                    "is_answer_remark_required" => $is_answer_remark_required[$key][$qkey] ? $is_answer_remark_required[$key][$qkey] : NULL,
                    "is_value_operation" => $is_value_operation[$key][$qkey] ? $is_value_operation[$key][$qkey] : 1,
                    "is_option_shuffle" => $is_option_shuffle[$key][$qkey] ? $is_option_shuffle[$key][$qkey] : NULL,
                    "is_local_directory" => $is_local_directory[$key][$qkey] ? $is_local_directory[$key][$qkey] : NULL,
                    "local_directory_path" => $local_directory_path[$key][$qkey] ? $local_directory_path[$key][$qkey] : NULL,
                    "is_value_approval" => $is_value_approval[$key][$qkey] ? $is_value_approval[$key][$qkey] : NULL,
                    "is_fetchqty_btn" => $is_fetchqty_btn[$key][$qkey] ? $is_fetchqty_btn[$key][$qkey] : NULL,
                    "is_energy_consumption_formula" => $is_energy_consumption_formula[$key][$qkey] ? $is_energy_consumption_formula[$key][$qkey] : NULL,
                    "is_energy_difference_report" => $is_energy_difference_report[$key][$qkey] ? $is_energy_difference_report[$key][$qkey] : NULL,
                    "is_submit_onselect" => $is_submit_onselect[$key][$qkey] ? $is_submit_onselect[$key][$qkey] : NULL,
                    "is_na" => $is_na[$key][$qkey] ? $is_na[$key][$qkey] : NULL,
                    "is_countermeasure_required" => $is_countermeasure_required[$key][$qkey] ? $is_countermeasure_required[$key][$qkey] : 0,
                    "is_targetdate_required" => $is_targetdate_required[$key][$qkey] ? $is_targetdate_required[$key][$qkey] : 0,
                    "is_nc_hold" => $is_nc_hold[$key][$qkey] ? $is_nc_hold[$key][$qkey] : NULL,
                    "is_qrcode_answer" => $is_qrcode_answer[$key][$qkey] ? 1 : 0,
                    //#vipin@10Apr2023
                    "is_qrcode_showalert" => $is_qrcode_showalert[$key][$qkey] ? 1 : 0,
                    "qr_linked_checksheet_id" => $qr_linked_checksheet_id[$key][$qkey] ? $qr_linked_checksheet_id[$key][$qkey] : '',
                    "qr_linked_question_id" => $qr_linked_question_id[$key][$qkey] ? $qr_linked_question_id[$key][$qkey] : '',
                    "radio_viewtype" => $radio_viewtype[$key][$qkey] ? $radio_viewtype[$key][$qkey] : 0,
                    "created_at" => CURRENT_DATETIME
                );

                //echo '<pre>';print_r($insert_question); die(); 
                //vipin#01Dec2023
                $insert_question['is_number_range'] = 0;
                if ($ans_type == 'Number' && ($number_min_range[$key][$qkey] != 0 || $number_max_range[$key][$qkey] != 0)) {
                    $insert_question['is_number_range'] = 1;
                }

                if (!empty($_FILES['question_image']['name'][$key][$qkey])) {
                    //vipin@22062023
                    $valid_image = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_image']['name'][$key][$qkey], 'image');
                    if ($valid_image) {
                        $_FILES['fvf_main_field_image'] = array(
                            'name' => $_FILES['question_image']['name'][$key][$qkey],
                            'type' => $_FILES['question_image']['type'][$key][$qkey],
                            'tmp_name' => $_FILES['question_image']['tmp_name'][$key][$qkey],
                            'error' => $_FILES['question_image']['error'][$key][$qkey],
                            'size' => $_FILES['question_image']['size'][$key][$qkey]
                        );
                        if ($_FILES['fvf_main_field_image']['name']) {
                            $upload_path = FVF_QUESTION_IMAGE_PATH;
                            $insert_question['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                        }
                    }
                }
                // add video type question #vipin@22062023
                if (!empty($_FILES['question_video']['name'][$key][$qkey])) {
                    //vipin@22062023
                    $valid_video = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_video']['name'][$key][$qkey], 'video');
                    if ($valid_video) {
                        if ($_FILES['question_video']['size'][$key][$qkey] <= 10485760) {
                            $_FILES['fvf_main_field_video'] = array(
                                'name' => $_FILES['question_video']['name'][$key][$qkey],
                                'type' => $_FILES['question_video']['type'][$key][$qkey],
                                'tmp_name' => $_FILES['question_video']['tmp_name'][$key][$qkey],
                                'error' => $_FILES['question_video']['error'][$key][$qkey],
                                'size' => $_FILES['question_video']['size'][$key][$qkey]
                            );

                            if ($_FILES['fvf_main_field_video']['name']) {
                                $upload_path = 'uploads/form_via_form/question_video/' . date('Y/m/d') . '/';
                                //vipin@13june2023
                                $insert_question['fvf_main_field_video'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_video');
                            }
                        }
                    }
                }

                // add pdf type question #vipin@22062023
                if (!empty($_FILES['question_pdf']['name'][$key][$qkey])) {
                    //vipin@22062023
                    $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_pdf']['name'][$key][$qkey], 'pdf');
                    if ($valid_pdf) {
                        if ($_FILES['question_pdf']['size'][$key][$qkey] <= 10485760) {
                            $_FILES['fvf_main_field_pdf'] = array(
                                'name' => $_FILES['question_pdf']['name'][$key][$qkey],
                                'type' => $_FILES['question_pdf']['type'][$key][$qkey],
                                'tmp_name' => $_FILES['question_pdf']['tmp_name'][$key][$qkey],
                                'error' => $_FILES['question_pdf']['error'][$key][$qkey],
                                'size' => $_FILES['question_pdf']['size'][$key][$qkey]
                            );
                            if ($_FILES['fvf_main_field_pdf']['name']) {
                                $upload_path = 'uploads/form_via_form/question_pdf/' . date('Y/m/d') . '/';
                                $insert_question['fvf_main_field_pdf'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_pdf');
                            }
                        }
                    }
                }

                $chkArr = array('fvf_main_field_id' => $qkey, 'fvf_section_id' => $sectionID, 'fvf_main_form_id' => $fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00');
                $check_question = $this->Sitefunction->fetchData("form_via_form_main_fields", $chkArr);
                //echo '<pre>';print_r($check_question);
                if (count($check_question) > 0) {
                    $insert_question['updated_at'] = CURRENT_DATETIME;
                    //echo '<pre>';print_r($insert_question['fvf_main_field_info']); die(); 
                    $this->Sitefunction->updateForMainFieldsData("form_via_form_main_fields", "fvf_main_field_id", $qkey, $insert_question);
                    //echo '<pre>';print_r($this->db->last_query());
                    $ques_insert_id = $qkey;
                } else {
                    $insert_question['created_at'] = CURRENT_DATETIME; //echo '<pre>'; print_r($insert_question);
                    $ques_insert_id = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);


                    $orderSequence = array(
                        "order_sequence" => $ques_insert_id
                    );


                    $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $ques_insert_id, $orderSequence);

                    //print_r($this->db->last_query()); die;
                }

                if (!$ques_insert_id) {
                    continue;
                }

                if ($ans_type == 'Dropdown' || $ans_type == 'Checkbox' || $ans_type == 'Radio') {
                    $this->db->where('fvf_main_field_id', $ques_insert_id);
                    $this->db->where('fvf_main_field_type !=', $ans_type);
                    $this->db->delete('form_via_form_main_field_options');

                    $ans_arr = $answer_option[$key][$qkey];

                    foreach ($ans_arr as $dkey => $dvalue) {

                        $is_notok_flag_value = $is_notok_flag[$key][$qkey][$dkey];
                        $ans_option_value_val = $ans_option_value[$key][$qkey][$dkey];
                        $is_option_remark_required_value = $is_option_remark_required[$key][$qkey][$dkey];

                        $enable_color_code_flag_value = $enable_color_code_flag[$key][$qkey][$dkey];
                        $is_color_flag_value = $is_color_flag[$key][$qkey][$dkey];

                        $insert_option = array(
                            "fvf_main_field_option_name" => trim($dvalue),
                            "fvf_main_field_type" => $ans_type,
                            "fvf_main_field_id" => $ques_insert_id,
                            "is_notok_flag" => $is_notok_flag_value ? 1 : null,
                            "enable_color_code_flag" => $enable_color_code_flag_value ? 1 : '',
                            "is_color_flag" => $is_color_flag_value ? $is_color_flag_value : '',
                            "fvf_main_field_option_value" => $ans_option_value_val ? $ans_option_value_val : null,
                            "is_option_remark_required" => $is_option_remark_required_value ? 1 : 0,
                            "created_at" => CURRENT_DATETIME
                        );

                        if (!empty($_FILES['ans_option_image']['name'][$key][$qkey][$dkey])) {
                            $_FILES['fvf_main_field_option_image'] = array(
                                'name' => $_FILES['ans_option_image']['name'][$key][$qkey][$dkey],
                                'type' => $_FILES['ans_option_image']['type'][$key][$qkey][$dkey],
                                'tmp_name' => $_FILES['ans_option_image']['tmp_name'][$key][$qkey][$dkey],
                                'error' => $_FILES['ans_option_image']['error'][$key][$qkey][$dkey],
                                'size' => $_FILES['ans_option_image']['size'][$key][$qkey][$dkey]
                            );
                            if ($_FILES['fvf_main_field_option_image']['name']) {
                                $upload_path = 'uploads/form_via_form/option_image/';
                                $insert_option['fvf_main_field_option_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_option_image');
                            }
                        }

                        $chkOptArr = array('fvf_main_field_id' => $ques_insert_id, 'fvf_main_field_type' => $ans_type, 'fvf_main_field_option_id' => $dkey, 'deleted_at' => '0000-00-00 00:00:00');
                        $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", $chkOptArr);
                        if (count($check_question_option) > 0) {
                            $inserted_option = $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $dkey, $insert_option);
                            //print_r($this->db->last_query());                                                                              
                        } else {
                            //echo "hey";
                            $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                            /* print_r($this->db->last_query());      
                            print_r($inserted_option); die;*/
                        }
                    }
                } else {
                    $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id ", $ques_insert_id);
                }
            }
        }
        /* Edit end*/
        $this->session->set_flashdata('success', 'Inserted Successfully.');
        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    }

    public function removeDropdownOption()
    {
        $id = $this->input->get("ans_option_id");
        if ($id) {
            //$this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_option_id", $id);//@kiran@07052025 - line commented
            //@kiran@07052025 - Question option delete hard delete removed
            $optionData = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_field_options", ["fvf_main_field_option_id" => $id]);
            if ($optionData) {
                $updateOp = array("deleted_at" => CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $id, $updateOp);
                #ActivityLog-start
                $logData = [
                    "action" => "Delete",
                    "table_name" => "form_via_form_main_field_options",
                    "table_id" => $id,
                    "log_type" => 'question_option_delete',
                    "additional_data" => "question_option_delete old data " . json_encode($optionData) . "",
                    "existing_entry" => null
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
            }
            //end@kiran
        }
    }
    public function QuestionDeleteBasedOnSection()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $secton_id = $this->input->get("section_id");

        if ($secton_id && $fvf_main_form_id) {
            $is_deleted = $this->FormViaFormMainModel->deleteQuestionsFromSection($secton_id, $fvf_main_form_id);

            $delete_section = array("deleted_at" => CURRENT_DATETIME);
            $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $secton_id, $delete_section);

            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /** End New Design **/

    public function answerTypeApiData()
    {
        $apiurl = $this->input->get("apiurl");
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'] ?? false;
        $token = $this->session->userdata("is_user_logged_in")['token'] ?? false;
        $url = site_url();
        // @maulik@01042024 ## append user_id and token and site_url
        if ($user_id) {
            $apiurl .= (strpos($apiurl, '?') !== false) ? "&user_id=$user_id&token=$token&url=$url" : "?user_id=$user_id&token=$token&url=$url";
        }
        // end@maulik
        if ($apiurl) {
            if (strpos($apiurl, 'company_id') !== false) {
                $apiurl = $apiurl;
            } else {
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
                CURLOPT_SSL_VERIFYPEER => dfos_curl_ssl_verify_peer(),
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                    "Authorization:" . $token,
                    "user_id: " . $user_id,
                ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            $data = json_decode($response, true);
            if (!$data) {
                return array();
            }
            //@kiran@24092025 - Use array_keys instead of array_flip to preserve all columns including null/empty
            $data_columns = array_keys($data[0]);
            $data_return = array();

            foreach ($data_columns as $key => $value) {
                $data_return[] = $value;
            }

            print_r(json_encode($data_return));
        }
    }

    public function excelUploadMainForm()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        deny_npd_master_page($fvf_main_form_id, 'excel'); //@mitesh@05112026#NpdMasterPqcsLock
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();  //print_r($highestRow); die;

            $columnLetters = range('A', $highestColumn);
            for ($row = 2; $row <= $highestRow; $row++) {
                $section_name = $worksheet->getCell($columnLetters[0] . $row)->getValue();
                $question_name = $worksheet->getCell($columnLetters[1] . $row)->getValue();
                $question_image = $worksheet->getCell($columnLetters[2] . $row)->getValue();

                $answer_type_valid = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox", "Scoring", "Email");
                $fvf_main_field_type = trim($worksheet->getCell($columnLetters[3] . $row)->getValue());
                if (!in_array($fvf_main_field_type, $answer_type_valid)) {
                    continue;
                }

                $question_options = $worksheet->getCell($columnLetters[4] . $row)->getValue();
                $question_options_images = $worksheet->getCell($columnLetters[5] . $row)->getValue();

                $question_info = $worksheet->getCell($columnLetters[6] . $row)->getValue();
                $question_info_2 = $worksheet->getCell($columnLetters[7] . $row)->getValue();
                $question_info_3 = $worksheet->getCell($columnLetters[8] . $row)->getValue();
                $question_info_4 = $worksheet->getCell($columnLetters[9] . $row)->getValue();
                $question_info_5 = $worksheet->getCell($columnLetters[10] . $row)->getValue();

                $is_hide_question = $worksheet->getCell($columnLetters[11] . $row)->getValue();
                $is_critical_point_mapping = $worksheet->getCell($columnLetters[12] . $row)->getValue();
                $is_info_display_view = $worksheet->getCell($columnLetters[13] . $row)->getValue();
                $image_attachment = $worksheet->getCell($columnLetters[14] . $row)->getValue();
                $image_attachment_mandatory = $worksheet->getCell($columnLetters[15] . $row)->getValue();
                $show_external_view_flag = $worksheet->getCell($columnLetters[16] . $row)->getValue();
                $is_answer_remark = $worksheet->getCell($columnLetters[17] . $row)->getValue();
                $is_number_value = $worksheet->getCell($columnLetters[18] . $row)->getValue();
                $is_nc_flag = $worksheet->getCell($columnLetters[19] . $row)->getValue();
                $is_target_date = $worksheet->getCell($columnLetters[20] . $row)->getValue();
                $is_enable_color_flag = $worksheet->getCell($columnLetters[21] . $row)->getValue();
                $is_color_flag = $worksheet->getCell($columnLetters[22] . $row)->getValue();
                $is_na = $worksheet->getCell($columnLetters[23] . $row)->getValue();

                // TO DO: Checks for other fields can be added here
                $is_option_shuffle = $worksheet->getCell($columnLetters[24] . $row)->getValue();
                $is_submit_onselect = $worksheet->getCell($columnLetters[25] . $row)->getValue();
                $is_countermeasure_required = $worksheet->getCell($columnLetters[26] . $row)->getValue();
                $is_answer_remark_required = $worksheet->getCell($columnLetters[27] . $row)->getValue();
                $is_nc_hold = $worksheet->getCell($columnLetters[28] . $row)->getValue();
                $is_improvement = $worksheet->getCell($columnLetters[29] . $row)->getValue();
                $is_rnc = $worksheet->getCell($columnLetters[30] . $row)->getValue();
                $is_task_completion_image_required = $worksheet->getCell($columnLetters[31] . $row)->getValue();
                $is_dynamic_completion_date = $worksheet->getCell($columnLetters[32] . $row)->getValue();
                $is_nc_label_first = $worksheet->getCell($columnLetters[33] . $row)->getValue();
                $is_nc_label_second = $worksheet->getCell($columnLetters[34] . $row)->getValue();
                $is_nc_label_third = $worksheet->getCell($columnLetters[35] . $row)->getValue();
                $is_nc_label_fourth = $worksheet->getCell($columnLetters[36] . $row)->getValue();
                $is_energy_difference_report = $worksheet->getCell($columnLetters[37] . $row)->getValue();
                $radio_viewtype = $worksheet->getCell($columnLetters[38] . $row)->getValue();

                //"fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                $section_name = trim($section_name);
                $question_name = trim($question_name);
                if (!$section_name || !$question_name) {
                    continue;
                }

                $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "fvf_section_name" => $section_name, "deleted_at" => "0000-00-00 00:00:00");
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_sections", $array_arg)[0] ?? "";
                $sectionID = $checkalready ? $checkalready->fvf_section_id : 0;

                if (!$checkalready) {
                    $insert_section = array(
                        "fvf_section_name" => $section_name,
                        "fvf_main_form_id" => $fvf_main_form_id,
                        "created_at" => CURRENT_DATETIME
                    );
                    $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $insert_section);
                }

                $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, array('order_sequence' => $sectionID));
                // We need to insert same name questions so commented by #vipin@02May2023
                // $array_arg = array("fvf_section_id"=>$sectionID,"fvf_main_field_name"=>$question_name,"fvf_main_form_id"=>$fvf_main_form_id);
                // $checkalready = $this->Sitefunction->fetchData("form_via_form_main_fields",$array_arg)[0] ?? "";

                // if($checkalready){
                //     continue;
                // }

                if ($question_image && $question_image != 'N/A') {
                    $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_image;
                    $question_image_ex = explode('.', $question_image);
                    if ($question_image_ex) {
                        $question_image = time() . bin2hex(random_bytes(4)) . "." . $question_image_ex[1];
                    }
                    $newPath = FCPATH . "/uploads/form_via_form/question_image/" . $question_image;
                    if (!copy($imagePath, $newPath)) {
                        $question_image = "";
                    }
                }

                //To Do : update schecksheet control fields in database  
                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "fvf_main_field_name" => $question_name,
                    "fvf_main_field_image" => $question_image,
                    "fvf_main_field_info" => $question_info ?? null,
                    "fvf_main_field_info2" => $question_info_2 ?? null,
                    "fvf_main_field_info3" => $question_info_3 ?? null,
                    "fvf_main_field_info4" => $question_info_4 ?? null,
                    "fvf_main_field_info5" => $question_info_5 ?? null,
                    "fvf_main_field_type" => $fvf_main_field_type ?? 'Textbox',
                    "is_hide_question" => $is_hide_question ?? NULL,
                    "is_critical_point_mapping" => $is_critical_point_mapping ? 1 : NULL,
                    "is_info_display_view" => $is_info_display_view ? 1 : NULL,
                    "image_attachment" => $image_attachment ? 1 : NULL,
                    "image_attachment_mandatory" => $image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag" => $show_external_view_flag ? 1 : 0,
                    "is_answer_remark" => $is_answer_remark ? 1 : 0,
                    "is_number_value" => $is_number_value ? 1 : NULL,
                    "is_nc_flag" => $is_nc_flag ? 1 : 0,
                    "is_targetdate_required" => $is_target_date ? 1 : 0,
                    "is_na" => $is_na ? 1 : 0,
                    "is_option_shuffle" => $is_option_shuffle ? 1 : 0,
                    "is_submit_onselect" => $is_submit_onselect ? 1 : 0,
                    "is_countermeasure_required" => $is_countermeasure_required ? 1 : 0,
                    "is_answer_remark_required" => $is_answer_remark_required ? 1 : 0,
                    "is_nc_hold" => $is_nc_hold ? 1 : 0,
                    "is_improvement" => $is_improvement ? 1 : 0,
                    "is_rnc" => $is_rnc ? 1 : 0,
                    "is_task_completion_image_required" => $is_task_completion_image_required ? 1 : 0,
                    "is_dynamic_completion_date" => $is_dynamic_completion_date ? 1 : 0,
                    "is_nc_label_first" => $is_nc_label_first ? 1 : 0,
                    "is_nc_label_second" => $is_nc_label_second ? 1 : 0,
                    "is_nc_label_third" => $is_nc_label_third ? 1 : 0,
                    "is_nc_label_fourth" => $is_nc_label_fourth ? 1 : 0,
                    "is_energy_difference_report" => $is_energy_difference_report ? 1 : 0,
                    "displayIngreaterEqual" => 0, //vipin@02May2023
                    "displayInlesserEqual" => 0, //vipin@02May2023
                    "radio_viewtype" => $radio_viewtype, //vipin@02May2023
                    "is_hide_question" => 0, //@kiran@23032024
                    "created_at" => CURRENT_DATETIME
                );

                //@kiran@28072023
                $question_options_number = is_string($question_options) ? array_filter(explode('##', $question_options)) : [];
                if ($fvf_main_field_type == 'Number' && $question_options_number) {
                    $insert_question['number_min_range'] = $question_options_number[0];
                    $insert_question['number_max_range'] = $question_options_number[1];
                    //#vipin@01Feb2024
                    $insert_question['is_number_range'] = 1;
                }

                //@kiran@15032024-Scoring range
                if ($fvf_main_field_type == 'Scoring' && $question_options_number) {
                    $insert_question['scoring_min_range'] = $question_options_number[0];
                    $insert_question['scoring_max_range'] = $question_options_number[1];
                    $insert_question['scoring_step_range'] = $question_options_number[1];
                }

                $array_arg = array("fvf_section_id" => $sectionID, "fvf_main_form_id" => $fvf_main_form_id, "fvf_main_field_name" => $question_name, "deleted_at" => "0000-00-00 00:00:00"); //@kiran@06022025
                $questionAlready = $this->Sitefunction->fetchData("form_via_form_main_fields", $array_arg)[0] ?? "";
                if ($questionAlready) {
                    $questionID = $questionAlready->fvf_main_field_id;
                    $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $insert_question);
                } else {
                    $questionID = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);
                }

                $orderSequence = array(
                    "order_sequence" => $questionID
                );
                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $orderSequence);

                if (!in_array($fvf_main_field_type, array('Dropdown', 'Radio', 'Checkbox'))) {
                    continue;
                }

                //@kiran@24-5-2023 Code commented because of 0 not accepting
                //$question_options_ex = array_filter(explode('##',$question_options));

                //@kiran@24-5-23 Bug: The form question options do not accept the value 0 when uploading via the form question Excel file.
                $question_options_ex = array_filter($question_options ? explode('##', $question_options) : [], function ($value) {
                    return $value !== '';
                });

                $question_options_images_ex = array_filter($question_options_images ? explode('##', $question_options_images) : []);

                //color 
                $is_color_flag_ex = array_filter($is_color_flag ? explode('##', $is_color_flag) : []);
                // print_r($is_color_flag_ex);

                $is_enable_color_flag_ex = array_filter($is_enable_color_flag ? explode('##', $is_enable_color_flag) : []);

                if (!$question_options_ex) {
                    continue;
                }

                foreach ($question_options_ex as $keyop => $value_op) {

                    if ($question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == "Radio") {
                        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_options_images_ex[$keyop];
                        $question_op_image_ex = explode('.', $question_options_images_ex[$keyop]);
                        if ($question_op_image_ex) {
                            $question_options_images_ex[$keyop] = time() . bin2hex(random_bytes(4)) . "." . $question_op_image_ex[1];
                        }
                        $newPath = FCPATH . "/uploads/form_via_form/option_image/" . $question_options_images_ex[$keyop];
                        if (!copy($imagePath, $newPath)) {
                            $question_options_images_ex[$keyop] = "";
                        }
                    }

                    $insert_option = array(
                        "fvf_main_field_option_name" => trim($value_op),
                        "fvf_main_field_type" => $fvf_main_field_type,
                        "fvf_main_field_id" => $questionID,
                        "is_notok_flag" => NULL,
                        "fvf_main_field_option_value" => NULL,
                        "fvf_main_field_option_image" => $question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == 'Radio' ? $question_options_images_ex[$keyop] : NULL,
                        "is_color_flag" => $is_color_flag_ex[$keyop] ? $is_color_flag_ex[$keyop] : '',
                        "enable_color_code_flag" => !empty($is_enable_color_flag_ex[$keyop]) ? '1' : '0',
                        "created_at" => CURRENT_DATETIME
                    );

                    //print_r($insert_option); die;
                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", array('fvf_main_field_id' => $questionID, 'fvf_main_field_type' => $fvf_main_field_type, 'fvf_main_field_option_name' => $fvf_main_field_option_name, 'deleted_at' => '0000-00-00 00:00:00'))[0] ?? "";
                    if ($check_question_option) {
                        continue;
                    }
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                }
            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function ncuserStore()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_nc_users = $this->input->post("fvf_nc_users");
        if ($fvf_main_form_id) {
            $fvf_nc_users = $fvf_nc_users ? implode(',', $fvf_nc_users) : null;
            $updateArray = array("fvf_nc_users" => $fvf_nc_users);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $updateArray);
            $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }
    // add nc monitor user upto 3 level #vipin@04Apr2023

    public function ncmonitoruserStore()
    {
        //get post data
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $fvf_nc_monitor_users_level_1 = $this->input->post("fvf_nc_monitor_users_level_1");
        $fvf_nc_monitor_users_level_2 = $this->input->post("fvf_nc_monitor_users_level_2");
        $fvf_nc_monitor_users_level_3 = $this->input->post("fvf_nc_monitor_users_level_3");
        $fvf_nc_monitor_users_time = $this->input->post("fvf_nc_monitor_users_time");
        if ($fvf_main_form_id) {
            $fvf_nc_monitor_users_level_1 = $fvf_nc_monitor_users_level_1 ? implode(',', $fvf_nc_monitor_users_level_1) : null;
            $fvf_nc_monitor_users_level_2 = $fvf_nc_monitor_users_level_2 ? implode(',', $fvf_nc_monitor_users_level_2) : null;
            $fvf_nc_monitor_users_level_3 = $fvf_nc_monitor_users_level_3 ? implode(',', $fvf_nc_monitor_users_level_3) : null;
            $fvf_nc_monitor_users_time = $fvf_nc_monitor_users_time ? $fvf_nc_monitor_users_time : 0;
            $updateArray = array(
                "fvf_nc_monitor_users_level_1" => $fvf_nc_monitor_users_level_1,
                "fvf_nc_monitor_users_level_2" => $fvf_nc_monitor_users_level_2,
                "fvf_nc_monitor_users_level_3" => $fvf_nc_monitor_users_level_3,
                "fvf_nc_monitor_users_time" => $fvf_nc_monitor_users_time
            );

            //update data
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $updateArray);
        }
        //redirect to prevoius page
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function getModuleChecksheets()
    {
        $module_id = $this->input->get("module_id");
        if (!$module_id) {
            return;
        }
        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $module_id, "deleted_at" => "0000-00-00 00:00:00", "fvf_main_form_status" => 0), "fvf_main_form_id,fvf_main_form_name,linked_main_form,is_secondary");
        $data = [];
        foreach ($forms as $form):
            if ($form->is_secondary == 1 && $form->linked_main_form):
                $mainform_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form->linked_main_form, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_name,deleted_at")[0] ?? "";
                if (!$mainform_data)
                    continue;
                $form->fvf_main_form_name = $form->fvf_main_form_name . " ({$mainform_data->fvf_main_form_name})";
            endif;
            $data[] = $form;
        endforeach;
        echo json_encode($data);
    }

    public function getChecksheetQuestions()
    {
        $checksheet_id = $this->input->get("checksheet_id");
        if (!$checksheet_id) {
            return;
        }
        $questions = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_form_id" => $checksheet_id, "deleted_at" => "0000-00-00 00:00:00", "fvf_main_field_status" => 0), "fvf_main_field_id,fvf_main_field_name");
        echo json_encode($questions);
    }

    public function isEsgFormFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_esg_form" => $value ?? null);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        //$this->session->set_flashdata('success', 'Updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function isSequenceWiseAuditFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_sequence_wise_audit" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        //$this->session->set_flashdata('success', 'Updated Successfully.');

        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function isEnableSignatureFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_signature" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function isEnableSectionWiseFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_section_wise_audit" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function isEnableHiraCheckSheetFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hira_checksheet" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function isEnableNcCloseMandatoryFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_ncclose_mandatory" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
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

    /* New design of question add screen */

    //@mitesh@06072026#sub_section - Optional $parent_section_id loads sub-section list/create UI under a main section
    public function mainSections($fvf_main_form_id, $parent_section_id = null)
    {
        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        $parent_section_id = $parent_section_id ? (int) $parent_section_id : null;

        // @Nilesh@23032026#check form type is secondary form
        $is_secondary_status = $this->input->get('is_secondary');
        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        // @maulik@18102024 - get linked_main_form,is_informationform column
        //@mitesh@06072026#sub_section - enable_sub_section added to select to gate sub-section UI and listing filters
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_form_main_image_question,global_tag_id,is_hide_submit_btn,fvf_nc_approvers,nc_form_id,is_defaultans_accept,is_mpcp_tag_id,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,is_hide_disabled_subform,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,is_secondary,workflow_approve_status,linked_main_form,is_informationform,enable_sub_section")[0] ?? "";

        $is_sub_section_context = false;
        $parent_section_data = null;
        $enable_sub_section = !empty($mainform->enable_sub_section);

        //@mitesh@06072026#sub_section - Validate parent section when URL has parent_section_id; block if feature off or invalid parent
        if ($parent_section_id) {
            if (!$enable_sub_section) {
                show_error('Sub Section feature is not enabled for this form.', 403);
                die;
            }

            $parent_section_data = $this->Sitefunction->fetchData("form_via_form_main_sections", array(
                "fvf_section_id" => $parent_section_id,
                "fvf_main_form_id" => $fvf_main_form_id,
                "deleted_at" => "0000-00-00 00:00:00",
            ), "fvf_section_id,fvf_section_name,parent_section_id,is_sub_section")[0] ?? "";

            if (!$parent_section_data || !empty($parent_section_data->is_sub_section)) {
                show_error('Invalid parent section.', 404);
                die;
            }

            $is_sub_section_context = true;
        }

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_field_id,fvf_main_field_name");

        //$data['sections'] = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id);

        //gunjan@10072024 - Add setting option popup on admin/formviaform/main/field/sections page
        $mainform1 = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status")[0] ?? "";
        //@mitesh@06072026#sub_section - Pass parent filter/count flags only in sub-section or enable_sub_section contexts
        $data['sections'] = $this->FormViaFormMainModel->mainformSections1(
            $fvf_main_form_id,
            $is_sub_section_context ? $parent_section_id : null,
            $enable_sub_section && !$is_sub_section_context,
            $enable_sub_section && !$is_sub_section_context
        );
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform1->assigned_users);
        //@end

        $data['is_secondary_status'] = $is_secondary_status; //@Nilesh@23032026##- secondary form view type pass
        $data['linked_main_form'] = $mainform->linked_main_form ?? 0; //@Nilesh@23032026##-linked main form id
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['mainform_data'] = $mainform;
        //@mitesh@06072026#sub_section - View vars for sub-section labels, menu, row navigation, and create form hidden parent id
        $data['parent_section_id'] = $parent_section_id;
        $data['parent_section_data'] = $parent_section_data;
        $data['is_sub_section_context'] = $is_sub_section_context;
        $data['enable_sub_section'] = $enable_sub_section;

        //@mitesh@06072026#sub_section - move_questions=1 only when first sub-section create should migrate existing questions
        $move_existing_questions = false;
        if ($is_sub_section_context && $this->input->get('move_questions') === '1') {
            $move_existing_questions = $this->shouldMoveQuestionsToFirstSubSection($fvf_main_form_id, $parent_section_id);
        }
        $data['move_existing_questions'] = $move_existing_questions;

        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $this->module_id, "deleted_at" => "0000-00-00 00:00:00", "flowdata !=" => ""), "fvf_main_form_id,fvf_main_form_name") ?? array();
        $data['forms'] = $forms;
        //print_r($data);

        $data['global_tags'] = $this->FormViaFormMainModel->globalTagsForChecksheet(array("fvf_main_form_id" => $fvf_main_form_id, "module_id" => $this->module_id));

        //@kiran@20022026 - Improvement - Add user-persona specific checks in new table UI question screen
        $allowQuestionCreation = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $this->group_id,
            "screen_slug" => 'workflow_control',
            "access_level_slug" => 'workflow_control_qscreate'
        ));
        $data['allowQuestionCreation'] = $allowQuestionCreation;
        //end@kiran@20022026

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){
            $this->load->view('form_via_form/main/new/form_via_form_main_field_sections_new', $data);
        } else {
            $this->load->view('form_via_form/main/new/form_via_form_main_field_sections', $data);
        }
        
    }
    // @maulik@11072024 - view section setting

    public function viewSectionSettings()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $fvf_section_id = $this->input->get("section_id");
        $mainform1 = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status,enable_conditional_sections")[0] ?? "";
        // $data['sections'] = $this->FormViaFormMainModel->mainformSections1($fvf_main_form_id);
        $data['section'] = $this->Sitefunction->fetchData('form_via_form_main_sections', array("fvf_section_id" => $fvf_section_id, "deleted_at" => "0000-00-00 00:00:00"))[0] ?? '';
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform1->assigned_users);
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['enable_conditional_sections'] = $mainform1->enable_conditional_sections;
        // @maulik@25092024 - ##sectionTags
        $data['section_tags'] = $this->fetchSectionTags(array("company_id" => $this->company_id, "module_id" => $this->module_id, "global_tag_type" => "section"));
        //end
        //@kiran@10042025#sectionAnswerReferenceRequired
        $data["section_list"] = $this->Sitefunction->fetchData("form_via_form_main_sections", ["fvf_main_form_id" => $fvf_main_form_id, "fvf_section_id !=" => $fvf_section_id, "deleted_at" => "0000-00-00 00:00:00"], 'fvf_section_id,fvf_section_name');
        //end

        //@kiran@20022026 - Improvement - Add user-persona specific checks in new table UI question screen
        $allowQuestionCreation = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $this->group_id,
            "screen_slug" => 'workflow_control',
            "access_level_slug" => 'workflow_control_qscreate'
        ));
        $data['allowQuestionCreation'] = $allowQuestionCreation;
        //end@kiran@20022026

        //@mitesh@28072026#sub_section - Main section with child sub-sections shows simplified Section Settings popup
        $data['has_sub_sections'] = $this->FormViaFormMainModel->countSubSectionsByParent($fvf_main_form_id, $fvf_section_id) > 0;
        
        $this->load->view('form_via_form/main/new/form_via_form_sectionSettings', $data);
    }
    // end

    // @maulik@25092024 - ##sectionTags
    public function fetchSectionTags($arg)
    {
        $this->db->select("global_tag_id, company_id, module_id, global_tag_name, global_tag_type, status");
        $this->db->from("global_tags");
        $this->db->where("company_id", $arg['company_id']);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");

        $this->db->where("FIND_IN_SET(" . $arg['module_id'] . ", module_id) ");
        $this->db->where("global_tag_type", $arg['global_tag_type']);

        $query = $this->db->get();
        return $query->result();
    }
    // end

    //@mitesh@06072026#sub_section - True when creating the first sub-section under a main section that already has questions
    protected function shouldMoveQuestionsToFirstSubSection($fvf_main_form_id, $parent_section_id)
    {
        if ($this->FormViaFormMainModel->countSubSectionsByParent($fvf_main_form_id, $parent_section_id) > 0) {
            return false;
        }

        return $this->FormViaFormMainModel->countQuestionsBySection($fvf_main_form_id, $parent_section_id) > 0;
    }

    public function mainSectionStore()
    {
        $fvf_section_name = trim($this->input->post("fvf_section_name"));
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        //@mitesh@06072026#sub_section - Hidden parent_section_id from sub-section create form sets child row fields on insert
        $parent_section_id = $this->input->post("parent_section_id");
        $parent_section_id = $parent_section_id ? (int) $parent_section_id : null;
        $is_sub_section_create = false;

        if (!$fvf_section_name || !$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect_back_formviaform('admin/formviaform/main/field/sections', $fvf_main_form_id);
        }

        if ($parent_section_id) {
            //@mitesh@06072026#sub_section - Ensure form has feature on and parent is a valid main section before creating child
            $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "enable_sub_section")[0] ?? "";
            if (empty($mainform->enable_sub_section)) {
                $this->session->set_flashdata('error', 'Sub Section feature is not enabled for this form.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $parent_section = $this->Sitefunction->fetchData("form_via_form_main_sections", array(
                "fvf_section_id" => $parent_section_id,
                "fvf_main_form_id" => $fvf_main_form_id,
                "deleted_at" => "0000-00-00 00:00:00",
            ), "fvf_section_id,is_sub_section")[0] ?? "";

            if (!$parent_section || !empty($parent_section->is_sub_section)) {
                $this->session->set_flashdata('error', 'Invalid parent section.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            $is_sub_section_create = true;
        }

        $duplicate_where = array(
            "deleted_at" => "0000-00-00 00:00:00",
            "fvf_main_form_id" => $fvf_main_form_id,
            "fvf_section_name" => $fvf_section_name,
        );
        if ($is_sub_section_create) {
            $duplicate_where["parent_section_id"] = $parent_section_id; //@mitesh@06072026#sub_section - Duplicate name scoped per parent for sub-sections
        }
        $section_already = $this->Sitefunction->fetchData("form_via_form_main_sections", $duplicate_where, "fvf_section_id,is_sub_section")[0] ?? "";

        if ($section_already) {
            $defaultMessage = $is_sub_section_create ? 'Sub Section already exits.' : 'Section already exits.';
            $this->session->set_flashdata('error', $this->sectionNameAlreadyUsedMessage($fvf_main_form_id, $is_sub_section_create, $section_already, $defaultMessage));
            redirect_back_formviaform('admin/formviaform/main/field/sections', $fvf_main_form_id);
        }

        //@mitesh@06072026#sub_section - Move existing questions only on first sub-section when user confirmed via swal
        $move_existing_questions = (int) $this->input->post('move_existing_questions') === 1;
        $should_move_questions = false;
        if ($is_sub_section_create && $move_existing_questions) {
            $should_move_questions = $this->shouldMoveQuestionsToFirstSubSection($fvf_main_form_id, $parent_section_id);
        }

        $sectionData = array(
            "fvf_section_name" => trim($fvf_section_name),
            "fvf_main_form_id" => $fvf_main_form_id,
            "created_at" => CURRENT_DATETIME
        );
        if ($is_sub_section_create) {
            $sectionData["parent_section_id"] = $parent_section_id; //@mitesh@06072026#sub_section
            $sectionData["is_sub_section"] = 1; //@mitesh@06072026#sub_section - Mark row as sub-section; main section create leaves both unset
        }

        if ($should_move_questions) {
            $this->db->trans_start(); //@mitesh@06072026#sub_section - Sub-section insert + question fvf_section_id update must be atomic
        }

        $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $sectionData);

        $section_up = array("order_sequence" => $sectionID);
        $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, $section_up);

        if ($should_move_questions) {
            $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
            $this->db->where('fvf_section_id', (int) $parent_section_id);
            $this->db->where('deleted_at', '0000-00-00 00:00:00');
            $this->db->update('form_via_form_main_fields', array('fvf_section_id' => $sectionID));

            $this->db->trans_complete();
            if ($this->db->trans_status() === false) {
                $this->session->set_flashdata('error', 'Failed to create sub section. Please try again.');
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        //@mitesh@28072026#sub_section - Main section flags reset when a sub-section is created under it
        if ($is_sub_section_create) {
            $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $parent_section_id, array(
                "is_hide_section" => 0,
                "is_repeat_section" => 0,
                "is_section_na" => 0,
                "is_repeat_label" => null,
                "section_na_label" => null,
                "updated_at" => CURRENT_DATETIME,
            ));
        }

        //@mitesh@22052025#mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            $is_sub_section_create ? 'Admin - Add Sub Section' : 'Admin - Add Section',
            array(
                "Company ID" =>  $this->company_id,
                'User Id' => $user_id,
                'Section ID' => $sectionID,
                'Section Name' => trim($fvf_section_name),
                'Parent Section ID' => $parent_section_id,
            )
        );

        $this->session->set_flashdata('success', $is_sub_section_create ? 'Sub Section Inserted Successfully.' : 'Section Inserted Successfully.');
        if ($is_sub_section_create) {
            //@mitesh@06072026#sub_section - After sub-section create, return to filtered sub-section list for same parent
            redirect(site_url('admin/formviaform/main/field/sections/' . $fvf_main_form_id . '/' . $parent_section_id));
        }
        redirect_back_formviaform('admin/formviaform/main/field/sections', $fvf_main_form_id);
    }

    public function mainSectionQuestionsOld($fvf_main_form_id, $fvf_section_id)
    {
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth")[0] ?? "";

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_section_id'] = $fvf_section_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "question", "id" => $fvf_main_field_id, "fvf_main_form_id" => $fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;
        // get assigned user #vipin@27Apr2023
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform->assigned_users);

        $data['mainform_data'] = $mainform;

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules", array("module_type" => "form_via_form", "deleted_at" => "0000-00-00 00:00:00", "company_id" => $this->company_id, "module_status" => 0), "module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */

        /* Question related to current module id */

        $data['qr_checklist'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $this->module_id, "deleted_at" => "0000-00-00 00:00:00", "fvf_main_form_status" => 0), "fvf_main_form_id,fvf_main_form_name");

        $section_list = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id, $fvf_section_id);
        $data['section_list'] = $section_list;

        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        /* end */

        $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections", array("fvf_section_id" => $fvf_section_id), 'fvf_section_id,fvf_section_name')[0] ?? "";
        //echo "<pre>"; print_r($data); die;
        $this->load->view('form_via_form/main/new/form_via_form_main_field_new_sectionwise', $data);
    }

    public function mainSectionDelete($fvf_section_id)
    {
        //@mitesh@06082026#MainSectionCascadeDelete - Also load parent/sub flags so main-section delete can cascade to children
        $section_data = $this->Sitefunction->fetchData("form_via_form_main_sections", array("fvf_section_id" => $fvf_section_id), 'fvf_main_form_id,fvf_section_name,parent_section_id,is_sub_section')[0] ?? "";
        if (!$fvf_section_id || !$section_data) {
            $this->session->set_flashdata('error', 'Delete error.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($section_data->fvf_main_form_id);

        //@mitesh@06082026#MainSectionCascadeDelete - Main section only: soft-delete each active sub-section + its questions (same helpers as single-section delete). Sub-section delete path unchanged.
        $isMainSection = empty($section_data->is_sub_section)
            && (empty($section_data->parent_section_id) || (int) $section_data->parent_section_id === 0);
        if ($isMainSection) {
            $subSections = $this->Sitefunction->fetchData(
                "form_via_form_main_sections",
                array(
                    "parent_section_id" => $fvf_section_id,
                    "fvf_main_form_id" => $section_data->fvf_main_form_id,
                    "deleted_at" => "0000-00-00 00:00:00"
                ),
                "fvf_section_id,fvf_section_name"
            );
            if (!empty($subSections)) {
                foreach ($subSections as $subSection) {
                    $this->FormViaFormMainModel->deleteQuestionsFromSection($subSection->fvf_section_id, $section_data->fvf_main_form_id);
                    $this->Sitefunction->updateData(
                        "form_via_form_main_sections",
                        "fvf_section_id",
                        $subSection->fvf_section_id,
                        array("deleted_at" => CURRENT_DATETIME)
                    );
                }
            }
        }

        $is_deleted = $this->FormViaFormMainModel->deleteQuestionsFromSection($fvf_section_id, $section_data->fvf_main_form_id);
        $delete_section = array("deleted_at" => CURRENT_DATETIME);
        $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $fvf_section_id, $delete_section);

        #ActivityLog-start
        $logData = [
            "action" => "Delete",
            "table_name" => "form_via_form_main_sections",
            "table_id" => $fvf_section_id,
            "log_type" => 'section_delete',
            "additional_data" => "Section \"{$section_data->fvf_section_name}\" is deleted by user id \"{$this->user_id}\"",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        $this->session->set_flashdata('success', 'Deleted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    //@udit-18112024 new excel code
    public function exportQuestionExcel($form_id)
    {
        // error_reporting(-1);
        // ini_set('display_errors', 1);
        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        if (!$formdata) {
            return;
        }
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        //@mitesh@24072026#sub_sectionExcelExport - Include main + nested sub-sections in hierarchy order; main-only forms keep prior order
        $sections = $this->FormViaFormMainModel->mainformSectionsForExcelExport($form_id);

        $table_columns = array(
            "section_id",
            "section_universal_tag", //@kiran@26082025#standardexcelupload
            //@mitesh@24072026#sub_sectionExcelExport - Hierarchy columns placed before section_name
            "is_sub_section",
            "parent_section_id",
            "parent_section_name",
            "section_name",
            "question_id",
            "question_name",
            "question_universal_tag", //@kiran@26082025#standardexcelupload
            "question_image",
            "answer_type",
            "question_options",
            "option_image",
            "is_info_display_view", //@kiran@28052025-Bug - QA UAT - When user is exporting excel of any check sheet then values of column - Display Question Info column gets shifted
            "question_info1",
            "question_info2",
            "question_info3",
            "question_info4",
            "question_info5",
            "is_hide_question", //15
            "critical_point_mapping", //16
            // "question_info_display", //17
            "image_attachment",  //18
            "image_attachment_mandatory",
            "show_external_view",
            "is_remark",
            "is_number_value",
            "is_NC",
            "is_target_date",
            "is_enable_color_flag",
            "is_color_flag",
            "Is_na",
            "is_option_shuffle",
            "is_submit_onselect",
            "is_countermeasure_required",
            "is_answer_remark_required",
            "is_nc_hold",
            "is_improvement",
            "is_rnc",
            "is_task_completion_image_required",
            "is_dynamic_completion_date",
            "is_nc_label_first",
            "is_nc_label_second",
            "is_nc_label_third",
            "is_nc_label_fourth",
            "is_energy_difference_report",
            "view_as_button", // @maulik@30012025 ## Add column display_type and options_value //display_type(0:Radio, 1:Radio as button) //@kiran@25082025 -Bug : QA server : Check Sheet bulk Upload : Column for - Option Value & View As button are not getting update through bulk upload.
            "number_min_range",
            "number_max_range",
            "is_remark_outrange",
            "scoring_min_range",
            "scoring_max_range",
            "scoring_step_range",
            "is_displayIn_QR",
            "enable_attachment",
            "multi_imageupload_limit",
            "past_days",
            "future_days",
            "type_settings",
            "question_user",
            "question_sku",
            "question_material",
            "question_resources",
            "special_barcode_module_id",
            "special_barcode_checksheet_id",
            "special_barcode_question_id",
            "special_barcode_parameters",
            "is_qrcode_answer",
            "is_qrcode_showalert",
            "qrcode_type",
            "is_notok_flag",
            "is_option_remark_required",
            "is_option_attachment_required", //@Nilesh@28092026#OptionAttachmentRequired
            "displayIngreaterEqual",
            "displayInlesserEqual",
            "is_camera_only",
            "is_autofill_answer",
            "is_repeat_question",//@mitesh@24092025
            "fvf_max_question_number",
            "is_energy_difference_report",
            "is_local_directory",
            "local_directory_path",
            "number_value_label",
            "esg_answer_formula",
            "options_value", // @maulik@30012025 ## Add column display_type and options_value
            "is_outrange_nc_enabled",

            //@kiran@04022026
            "api_url",
            "api_view_type",
            "api_param_name",
            "api_parameters",
            "drilldown_exclude_same_option",
            "drilldown_api",
            //end@kiran@04022026

            "is_not_audited",//@mitesh@02032026#NotAuditedButton
            "is_department_wise_nc",//@bhavesh@18032026#DepartmentWiseNC
            "is_multi_nc_user_selection",//@bhavesh@18032026#MultiNCUserSelection
            "question_level_edit",//@mitesh@15042026#QuestionLevelEdit
        );



        $methods = get_class_methods($sheet);

        $column = 0;
        foreach ($table_columns as $field) {
            $cellCoordinate = Coordinate::stringFromColumnIndex($column + 1) . '1';
            $sheet->setCellValue($cellCoordinate, $field);
            $column++;
        }

        $excel_row = 2;
        foreach ($sections as $key_a => $value_a) {
            $sectionQues = $this->FormViaFormMainModel->fvfQuestionListSectionWise($form_id, $value_a->fvf_section_id);
            // echo "<pre>";
            // print_r($sectionQues);
            // die;
            foreach ($sectionQues as $value) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(1) . $excel_row, $value_a->fvf_section_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(2) . $excel_row, $value_a->universal_tag_id);
                //@mitesh@24072026#sub_sectionExcelExport - Hierarchy columns before section_name
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(3) . $excel_row, !empty($value_a->is_sub_section) ? 1 : 0);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(4) . $excel_row, !empty($value_a->parent_section_id) ? $value_a->parent_section_id : '');
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(5) . $excel_row, isset($value_a->parent_section_name) ? $value_a->parent_section_name : '');
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(6) . $excel_row, $value_a->fvf_section_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(7) . $excel_row, $value->fvf_main_field_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(8) . $excel_row, $value->fvf_main_field_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(9) . $excel_row, $value->universal_tag_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(10) . $excel_row, $value->fvf_main_field_image);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(11) . $excel_row, $value->fvf_main_field_type);

                // Get Options
                $question_options = $this->getFieldOptionsExcelExport($value->fvf_main_field_id, $value->fvf_main_field_type);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(12) . $excel_row, $question_options->options);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(13) . $excel_row, $question_options->option_images);

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(14) . $excel_row, $value->is_info_display_view);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(15) . $excel_row, $value->fvf_main_field_info);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(16) . $excel_row, $value->fvf_main_field_info2);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(17) . $excel_row, $value->fvf_main_field_info3);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(18) . $excel_row, $value->fvf_main_field_info4);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(19) . $excel_row, $value->fvf_main_field_info5);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(20) . $excel_row, $value->is_hide_question);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(21) . $excel_row, $value->is_critical_point_mapping);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(22) . $excel_row, $value->image_attachment);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(23) . $excel_row, $value->image_attachment_mandatory);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(24) . $excel_row, $value->show_external_view_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(25) . $excel_row, $value->is_answer_remark);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(26) . $excel_row, $value->is_number_value);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(27) . $excel_row, $value->is_nc_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(28) . $excel_row, $value->is_targetdate_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(29) . $excel_row, $question_options->enable_color_code_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(30) . $excel_row, $question_options->is_color_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(31) . $excel_row, $value->is_na);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(32) . $excel_row, $value->is_option_shuffle);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(33) . $excel_row, $value->is_submit_onselect);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(34) . $excel_row, $value->is_countermeasure_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(35) . $excel_row, $value->is_answer_remark_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(36) . $excel_row, $value->is_nc_hold);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(37) . $excel_row, $value->is_improvement);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(38) . $excel_row, $value->is_rnc);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(39) . $excel_row, $value->is_task_completion_image_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(40) . $excel_row, $value->is_dynamic_completion_date);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(41) . $excel_row, $value->is_nc_label_first);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(42) . $excel_row, $value->is_nc_label_second);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(43) . $excel_row, $value->is_nc_label_third);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(44) . $excel_row, $value->is_nc_label_fourth);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(45) . $excel_row, $value->is_energy_difference_report);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(46) . $excel_row, $value->radio_viewtype);

                // @maulik@16092024 - ##uploadquestionexcel
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(47) . $excel_row, $value->number_min_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(48) . $excel_row, $value->number_max_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(49) . $excel_row, $value->is_remark_outrange);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(50) . $excel_row, $value->scoring_min_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(51) . $excel_row, $value->scoring_max_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(52) . $excel_row, $value->scoring_step_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(53) . $excel_row, $value->is_displayIn_QR);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(54) . $excel_row, $value->enable_attachment);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(55) . $excel_row, $value->multi_imageupload_limit);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(56) . $excel_row, $value->past_days);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(57) . $excel_row, $value->future_days);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(58) . $excel_row, $value->type_settings);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(59) . $excel_row, $value->question_user);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(60) . $excel_row, $value->question_sku);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(61) . $excel_row, $value->question_material);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(62) . $excel_row, $value->question_resources);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(63) . $excel_row, $value->special_barcode_module_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(64) . $excel_row, $value->special_barcode_checksheet_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(65) . $excel_row, $value->special_barcode_question_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(66) . $excel_row, $value->special_barcode_parameters);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(67) . $excel_row, $value->is_qrcode_answer);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(68) . $excel_row, $value->is_qrcode_showalert);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(69) . $excel_row, $value->qrcode_type);

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(70) . $excel_row, $question_options->is_notok_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(71) . $excel_row, $question_options->is_option_remark_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(72) . $excel_row, $question_options->is_option_attachment_required); //@Nilesh@28092026#OptionAttachmentRequired
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(73) . $excel_row, $value->displayIngreaterEqual);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(74) . $excel_row, $value->displayInlesserEqual);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(75) . $excel_row, $value->is_camera_only);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(76) . $excel_row, $value->is_autofill_answer);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(77) . $excel_row, $value->is_repeat_question);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(78) . $excel_row, $value->fvf_max_question_number);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(79) . $excel_row, $value->is_energy_difference_report);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(80) . $excel_row, $value->is_local_directory);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(81) . $excel_row, $value->local_directory_path);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(82) . $excel_row, $value->number_value_label);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(83) . $excel_row, $value->esg_answer_formula);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(84) . $excel_row, $question_options->options_value);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(85) . $excel_row, $value->is_outrange_nc_enabled);
                // end@maulik

                //@kiran@04022026
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(86) . $excel_row, $value->api_url);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(87) . $excel_row, $value->api_view_type);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(88) . $excel_row, $value->api_param_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(89) . $excel_row, $value->api_parameters);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(90) . $excel_row, $value->drilldown_exclude_same_option);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(91) . $excel_row, $value->drilldown_api);
                //@kiran@04022026

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(92) . $excel_row, $value->is_not_audited);//@mitesh@02032026#NotAuditedButton
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(93) . $excel_row, $value->is_department_wise_nc);//@bhavesh@18032026#DepartmentWiseNC
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(94) . $excel_row, $value->is_multi_nc_user_selection);//@bhavesh@18032026#MultiNCUserSelection
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(95) . $excel_row, $value->question_level_edit);//@mitesh@15042026#QuestionLevelEdit

                // Add other fields as per the original logic
                // Mapping values to corresponding cells based on table_columns...
                // Truncated for brevity but identical to your original logic

                $excel_row++;
            }
        }

        // Download code
        $name = $formdata->fvf_main_form_name . " Questions";
        ob_end_clean();
        header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        header('Content-Disposition: attachment;filename="' . $name . '.xlsx"');
        header("Pragma: no-cache");
        header("Expires: 0");

        $writer = new Xlsx($spreadsheet);
        $writer->save("php://output");
    }
    // @udit new excel code end

    function getFieldOptionsExcelExport($fvf_main_field_id, $fvf_main_field_type)
    {
        $query = $this->db->query("SELECT 
            GROUP_CONCAT(fvf_main_field_option_name SEPARATOR '##') as options,
            GROUP_CONCAT(fvf_main_field_option_value SEPARATOR '##') as options_value,
            GROUP_CONCAT(is_color_flag SEPARATOR '##') as is_color_flag,
            GROUP_CONCAT(enable_color_code_flag SEPARATOR '##') as enable_color_code_flag,
            GROUP_CONCAT(is_notok_flag SEPARATOR '##') as is_notok_flag, /*@maulik@17092024 - ##uploadquestionexcel*/
            GROUP_CONCAT(is_option_remark_required SEPARATOR '##') as is_option_remark_required, /*@maulik@17092024 - ##uploadquestionexcel*/
            GROUP_CONCAT(is_option_attachment_required SEPARATOR '##') as is_option_attachment_required, /*@Nilesh@28092026#OptionAttachmentRequired*/
            GROUP_CONCAT( CASE WHEN (fvf_main_field_option_image IS NOT NULL OR fvf_main_field_option_image !='') THEN fvf_main_field_option_image ELSE 'N/A' END SEPARATOR '##') as option_images 
            FROM form_via_form_main_field_options WHERE fvf_main_field_id = " . $fvf_main_field_id . " AND fvf_main_field_type = '" . $fvf_main_field_type . "' AND deleted_at = '0000-00-00 00:00:00'");
        return $query->num_rows() > 0 ? $query->row() : "";
    }

    public function isHideSubmitBtnFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hide_submit_btn" => $value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    /* Planned value*/
    public function plannedValueView($question_id)
    {
        $filteryear = $this->input->get("filteryear");
        $data['question_data'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $question_id), "fvf_main_field_name,fvf_main_field_id,fvf_section_id,fvf_main_form_id")[0] ?? "";
        if (!$data['question_data']) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        $years = $this->FormViaFormMainModel->financialYears();
        $current_year = $filteryear ? $filteryear : $years[end($years)];
        $data['years'] = $years;
        $data['current_year'] = $current_year;
        $data['question_id'] = $question_id;
        $data['monthly_planned'] = $this->FormViaFormMainModel->getMonthlyPlannedQuestionWise($question_id, $current_year);
        $this->load->view("form_via_form/main/new/form_via_form_main_field_planned_value", $data);
    }

    public function plannedValueStore()
    {
        $planned_value = $this->input->post("planned_value");
        $question_id = $this->input->post("question_id");

        $plan_minimim = $this->input->post("plan_minimim");
        $plan_maximum = $this->input->post("plan_maximum");


        if (!$question_id || !$planned_value) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        foreach ($planned_value as $month_year => $value):
            $planned_data = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues", array("question_id" => $question_id, "monthyear" => $month_year), 'id,planned_value')[0] ?? "";
            if ($planned_data) {
                $update_d = array("planned_value" => $value, "plan_minimim" => $plan_minimim[$month_year], "plan_maximum" => $plan_maximum[$month_year], "updated_at" => CURRENT_DATETIME);
                $this->Sitefunction->updateData("form_via_form_main_field_plannedvalues", "id", $planned_data->id, $update_d);
            } else {
                if ($value) {
                    $insert_ar = array(
                        "question_id" => $question_id,
                        "monthyear" => $month_year,
                        "planned_value" => $value,
                        "plan_minimim" => $plan_minimim[$month_year],
                        "plan_maximum" => $plan_maximum[$month_year],
                        "created_at" => CURRENT_DATETIME
                    );
                    $this->Sitefunction->insertData("form_via_form_main_field_plannedvalues", $insert_ar);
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
        $selfNcApprove = $this->input->post("selfNcApprove");

        if ($fvf_main_form_id) {
            $fvf_nc_approvers = $fvf_nc_approvers ? implode(',', $fvf_nc_approvers) : null;
            // @gunjan@28082024 - Added Self Nc Approve Checkox 
            $selfNcApprove = ($selfNcApprove == 'on') ? 1 : 0;
            $updateArray = array("fvf_nc_approvers" => trim($fvf_nc_approvers), "is_self_nc_approve" => $selfNcApprove);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $updateArray);
            $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function ncformStore()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $nc_form_id = $this->input->post("nc_form_id");
        if ($fvf_main_form_id) {
            $updateArray = array("nc_form_id" => $nc_form_id ?? NULL);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $updateArray);
            $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function defaultAnsAcceptStore()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_defaultans_accept" => $value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function mainSectionQuestionInformationStore()
    {
        $question_specification1 = trim($this->input->post("question_specification1"));
        $question_specification2 = trim($this->input->post("question_specification2"));
        $question_specification3 = trim($this->input->post("question_specification3"));
        $question_specification4 = trim($this->input->post("question_specification4"));
        $question_specification5 = trim($this->input->post("question_specification5"));

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }



        $question_specification_arr = array(
            'fvf_main_question_specification_first' => $question_specification1,
            'fvf_main_question_specification_second' => $question_specification2,
            'fvf_main_question_specification_third' => $question_specification3,
            'fvf_main_question_specification_fourth' => $question_specification4,
            'fvf_main_question_specification_fifth' => $question_specification5
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $question_specification_arr);

        $this->session->set_flashdata('success', 'Question specification updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function checksheetControl($fvf_main_form_id)
    {

        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        //added is_checksheet_display_type,is_checksheet_question,checksheet_masking_name #vipin@27mar2023
        //added fvf_nc_monitor_users_level_1,fvf_nc_monitor_users_level_2,fvf_nc_monitor_users_level_3,fvf_nc_monitor_users_time #vipin@04Apr2023
        //added is_enable_deep_link,android_package,ios_package,web_package,android_screen_package  #vipin@21Apr2023
        //// add is_section_shift_audit,is_lastsubmitdate_show #vipin@27Apr2023
        //// add is_section_show #vipin@28Apr2023
        // add is_validation_form #vipin@22Nov2023
        // add is_soft interlock #vipin@24Jan2024
        // add is_total_score,is_min_max_avg #vipin@29Jan2024
        // add is_api_validation#vipin@12Feb2024
        // add is_approval_required #Maulik@15March2024
        // add is_min_max_sku #Vipin@29March2024
        // add answer_prefix #Maulik@01April2024
        // @Nilesh@01062026##-is_watermark_datetime,is_watermark_location added.
        //@mitesh@06072026#sub_section - enable_sub_section added to select for checksheet control toggle display/save
        //@mitesh@05052026#PreviewMandatoryFlag
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_form_main_image_question,global_tag_id,is_hide_submit_btn,fvf_nc_approvers,nc_form_id,is_defaultans_accept,is_mpcp_tag_id,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,is_hide_disabled_subform,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,is_sequence_wise_audit,is_section_show,is_signature,is_section_wise_audit,is_ncclose_mandatory,is_checksheet_display_type,is_checksheet_question,checksheet_masking_name,fvf_nc_monitor_users_level_1,fvf_nc_monitor_users_level_2,fvf_nc_monitor_users_level_3,fvf_nc_monitor_users_time,is_enable_deep_link,android_package,ios_package,web_package,android_screen_package,is_section_shift_audit,is_lastsubmitdate_show,window_submission_count,window_startdate,window_enddate,is_secondary,is_allow_multiple_audit,form_logo,is_watermark,is_validation_form,process_cate_color,is_closure_form,edit_option_disable,is_soft_interlock,is_total_score,is_min_max_avg,is_api_validation,is_approval_required,is_min_max_sku,answer_prefix,is_section_shift_timecheck,is_self_nc_approve,is_audit_clone_feature,is_disable_sno,universal_tag_id,enable_auto_apply_sku_ranges,enable_edit_auditing,form_hidden_questions,is_checksheet_offline,show_auditqr_dynamicdata,enable_conditional_sections,show_ui_number_in_activity,sap_id,allow_main_auditor_secondary_edit,is_preview_mandatory,is_audit_question_flag_count,is_watermark_datetime,is_watermark_location,is_sectionwise_score_detail,enable_sub_section,enable_dynamic_question_hide")[0] ?? ""; //@gunjan@28082024 - added is_self_nc_approve column to check self Nc approve checkbox //@mitesh@21092026#ShowUiNumberInActivity //@kiran@28102026#auditQnHide

        // @Nilesh@29052026 - Added is_audit_question_flag_count column to show count of questions with flag in audit detail card
        //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard - Added form_hidden_questions column in select query

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['sections'] = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id);

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['mainform_data'] = $mainform;
        
        //@mitesh@25092025#HiddenQuestionAnswerInAuditDetailCard - Fetching parent question of hidden questions
        $data['form_hidden_questions_parent_questions'] = array();
        if($mainform && isset($mainform->form_hidden_questions) && $mainform->form_hidden_questions !=''){
            $hiddenQuestionParentQuestion = $this->db->query("
                SELECT GROUP_CONCAT(DISTINCT question_id) AS question_ids
                FROM form_via_form_main_fields_opt_questions f
                WHERE f.opt_question_id IN ({$mainform->form_hidden_questions})
            ")->row();

            $data['form_hidden_questions_parent_questions'] = $hiddenQuestionParentQuestion?explode(',',$hiddenQuestionParentQuestion->question_ids):array();
        }

        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $this->module_id, "deleted_at" => "0000-00-00 00:00:00", "flowdata !=" => "", "is_closure_form" => 1), "fvf_main_form_id,fvf_main_form_name") ?? array();
        $data['forms'] = $forms;

        $data['global_tags'] = $this->FormViaFormMainModel->globalTagsForChecksheet(array("fvf_main_form_id" => $fvf_main_form_id, "module_id" => $this->module_id));

        /*@kiran@11072023 - Process categorization Checksheet-level*/
        if ($mainform->is_secondary == 0):
            $secondary_forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("linked_main_form" => $fvf_main_form_id, "is_secondary" => 1, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,fvf_main_form_name,process_cate_color");
            array_unshift($secondary_forms, (object) array("fvf_main_form_id" => $mainform->fvf_main_form_id, "fvf_main_form_name" => $mainform->fvf_main_form_name, "process_cate_color" => $mainform->process_cate_color));
            $data['secondary_forms'] = $secondary_forms;

            //@kiran@19032025 - Feature - Display Serial no. in NC Card
            $secondaryFormIds = [];
            if (!empty($secondary_forms)) {
                $secondaryFormIds = array_map(function ($obj) {
                    return $obj->fvf_main_form_id;
                }, $secondary_forms);
            }
            $secondaryFormIds[] = $fvf_main_form_id;
            $formQuestions = $this->db->select('q.fvf_main_field_id,q.fvf_main_field_name,f.fvf_main_form_name as form_name')
                ->from('form_via_form_main_fields q')
                ->join('form_via_form_main_forms f', 'f.fvf_main_form_id = q.fvf_main_form_id', 'inner')
                ->where_in('q.fvf_main_form_id', $secondaryFormIds)
                ->where('q.deleted_at', '0000-00-00 00:00:00')
                ->get()
                ->result();
            $data['formfield_list'] = $formQuestions;
        //end@kiran

        else:
            $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_field_id,fvf_main_field_name");
        endif;
        /*end*/

        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        if(isset($selected_theme) && $selected_theme == 2){
 
          $this->load->view('form_via_form/main/checksheet_control_detail', $data);
       
        }else{
 
            $this->load->view('form_via_form/main/checksheet_control_detail_old_ui', $data);
        }
    }
    // Nilesh 18/04/2023

    public function checksheetSubmissionAdd()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $no_of_submission = $this->input->post("no_of_submission");
        $startdate = $this->input->post("startdate");
        $enddate = $this->input->post("enddate");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }

        $dataArray = array(
            'window_startdate' => !empty($startdate) ? date('Y-m-d', strtotime($startdate)) : '0000-00-00',
            'window_enddate' => !empty($enddate) ? date('Y-m-d', strtotime($enddate)) : '0000-00-00',
            'window_submission_count' => $no_of_submission
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $dataArray);
        $this->session->set_flashdata('success', 'Submission Count updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function mainSectionNcLabelStore()
    {
        $fvf_main_nc_label_first = trim($this->input->post("fvf_main_nc_label_first"));
        $fvf_main_nc_label_second = trim($this->input->post("fvf_main_nc_label_second"));
        $fvf_main_nc_label_third = trim($this->input->post("fvf_main_nc_label_third"));
        $fvf_main_nc_label_fourth = trim($this->input->post("fvf_main_nc_label_fourth"));

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }

        $questionNcLabelArr = array(
            'fvf_main_nc_label_first' => $fvf_main_nc_label_first,
            'fvf_main_nc_label_second' => $fvf_main_nc_label_second,
            'fvf_main_nc_label_third' => $fvf_main_nc_label_third,
            'fvf_main_nc_label_fourth' => $fvf_main_nc_label_fourth
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $questionNcLabelArr);
        $this->session->set_flashdata('success', 'Nc Label updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function subformDisabledHideStore()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hide_disabled_subform" => $value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    //@kiran created function for remove radion option image
    public function removeRadioOptionImage()
    {
        $fvf_main_field_option_id = $this->input->post('fvf_main_field_option_id');
        $fvf_main_field_option_image = $this->input->post('fvf_main_field_option_image');
        if (!$fvf_main_field_option_id || !$fvf_main_field_option_image) {
            return false;
        }

        $upload_file_option = 'uploads/form_via_form/option_image/' . $fvf_main_field_option_image;
        if (file_exists($upload_file_option)) {
            unlink($upload_file_option);
        }

        $update_im = array("fvf_main_field_option_image" => NULL);
        $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $fvf_main_field_option_id, $update_im);
        return 1;
    }

    //@kiran Exportpdf for questions 
    public function questionPdf($form_id)
    {
        //error_reporting(E_ALL);
        //ini_set('display_errors',1);

        $data = array();
        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        //@mitesh@24072026#sub_sectionPdfExport - Same hierarchy set as Excel export (main + nested sub-sections; main-only order unchanged)
        $sections = $this->FormViaFormMainModel->mainformSectionsForExcelExport($form_id);
        $data['formdata'] = $formdata;
        $data['form_id'] = $form_id;
        $data['sections'] = $sections;
        //$html = $this->load->view('form_via_form/main/new/section_question_pdf', $data);
        $html = $this->load->view('form_via_form/main/new/section_question_pdf', $data, true);
        $this->load->library('pdf');
        $dompdf = new Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $pdf_name = "Form-Questions.pdf";
        $dompdf->stream($pdf_name);
    }

    /*  Remove video from database and files
     *   Created By: Vipin 
     *   Created At: 02June2023
     *   
     */
    public function removeQuestionInfoVideo()
    {
        $question_id = $this->input->post('question_id');
        $fileName = $this->input->post('fileName');
        if (!$question_id || !$fileName) {
            return false;
        }
        $upload_file_option = 'uploads/form_via_form/question_video/' . $fileName;
        if (file_exists($upload_file_option)) {
            unlink($upload_file_option);
        }

        $update_im = array("fvf_main_field_video" => NULL);
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $question_id, $update_im);
        return 1;
    }

    /*  Remove pdf from database and files
     *   Created By: Vipin 
     *   Created At: 22June2023
     *   
     */
    public function removeQuestionInfoPDF()
    {
        $question_id = $this->input->post('question_id');
        $fileName = $this->input->post('fileName');
        if (!$question_id || !$fileName) {
            return false;
        }
        $upload_file_option = 'uploads/form_via_form/question_pdf/' . $fileName;
        if (file_exists($upload_file_option)) {
            unlink($upload_file_option);
        }

        $update_im = array("fvf_main_field_pdf" => NULL);
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $question_id, $update_im);
        return 1;
    }

    /*
    *   Remove uploaded excel
    *   @mitesh@28012026#question_excel
    */
    public function removeQuestionInfoExcel()
    {
        $question_id = $this->input->post('question_id');
        $fileName = $this->input->post('fileName');
        if (!$question_id || !$fileName) {
            return false;
        }
        $upload_file_option = 'uploads/form_via_form/question_excel/' . $fileName;
        if (file_exists($upload_file_option)) {
            unlink($upload_file_option);
        }

        $update_im = array("fvf_main_field_excel" => NULL);
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $question_id, $update_im);
        return 1;
    }

    /*  Remove image from database and files
     *   Created By: Vipin 
     *   Created At: 02June2023
     */
    public function removeQuestionInfoImage()
    {
        $question_id = $this->input->post('question_id');
        $fileName = $this->input->post('fileName');
        if (!$question_id || !$fileName) {
            return false;
        }
        $upload_file_option = FVF_QUESTION_IMAGE_PATH . $fileName;
        if (file_exists($upload_file_option)) {
            unlink($upload_file_option);
        }

        $update_im = array("fvf_main_field_image" => NULL);
        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $question_id, $update_im);
        return 1;
    }

    /*
    @kiran@11-07-2023
    -> Process categorization color set form level
    */
    public function processCateChecksheetStore()
    {
        $process_cate_color = $this->input->post('process_cate_color');
        $fvf_main_form_id = $this->input->post('fvf_main_form_id');
        if (!$process_cate_color) {
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }
        foreach ($process_cate_color as $id => $value):
            if (!$id)
                continue;
            $update = array("process_cate_color" => $value);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $update);
        endforeach;
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    /*Vipin #31Oct2023*/
    public function mainSectionQuestionsNew($fvf_main_form_id, $fvf_section_id)
    {
        // error_reporting(-1);
        // ini_set('display_errors', 1);
        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status,is_section_wise_audit,is_section_show")[0] ?? "";

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_section_id'] = $fvf_section_id;
        // $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        //@uditprajapati@20022025 module vise tag should come#
        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "question", "id" => $fvf_main_field_id, "fvf_main_form_id" => $fvf_main_form_id, "module_id" => $this->module_id);
        //        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTagsBymodule($array_arg);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['resource_list'] = $resource_list;
        $data['material_list'] = $this->MaterialModel->getAssignedMaterialDropdown($array_arg);
        //$data['sku_list'] = $this->MaterialModel->getAssignedSKUDropdown($array_arg);//Line commented@kiran@13052025
        //@kiran@13052025 - SKU list status related issue
        $data['sku_list'] = $this->MaterialModel->getAssignedMaterialsNew($array_arg);
        //end@kiran

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        //start@mitesh@26082025#FlowyUserNodeFilter
        $arrayDepartment = $array_arg;
        $arrayDepartment['column'] = "department";
        $user_department = $this->User->getUserDesignationAndDepartment($arrayDepartment);
        $data['user_department'] = $user_department;
        
        $arrayDesignation = $array_arg;
        $arrayDesignation['column'] = "user_designation";
        $user_designation = $this->User->getUserDesignationAndDepartment($arrayDesignation);
        $data['user_designation'] = $user_designation;
        //end@mitesh@26082025#FlowyUserNodeFilter

        // get assigned user #vipin@27Apr2023
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform->assigned_users);

        $data['mainform_data'] = $mainform;

        /* modules fvf */
        $fvf_modules = $this->Sitefunction->fetchData("modules", array("module_type" => "form_via_form", "deleted_at" => "0000-00-00 00:00:00", "company_id" => $this->company_id, "module_status" => 0), "module_id,module_name");
        $data['fvf_modules'] = $fvf_modules;
        /* end */

        /* Question related to current module id */

        $data['qr_checklist'] = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $this->module_id, "deleted_at" => "0000-00-00 00:00:00", "fvf_main_form_status" => 0), "fvf_main_form_id,fvf_main_form_name");

        $section_list = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id, $fvf_section_id);
        $data['section_data'] = $section_list[0];

        $question_list = $this->FormViaFormMainModel->fvfQuestionListSectionWise($fvf_main_form_id, $fvf_section_id);
        $data['question_data'] = $question_list;
        $data['relational_data'] = $question_list;

        // @maulik @05032024 - ## merge all section question in relational questions list in drill down answer type
        if (!$mainform->is_section_wise_audit) {
            $relational_question_list = $this->FormViaFormMainModel->fvfQuestionListRelationalQuestion($fvf_main_form_id);
            $data['relational_data'] = $relational_question_list;
        }
        // end
        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        /* end */

        //@kiran@10012025#questionncapprovers - Question level NC approvers
        $ncapprovers = [];
        if ($company_user_list && is_array($company_user_list)) {
            $ncapprovers = array_filter($company_user_list, function ($object) {
                return $object->user_type == 'Approver';
            });
        }
        $data['ncapprovers'] = $ncapprovers;
        //end

        // $data['section_data'] = $this->Sitefunction->fetchData("form_via_form_main_sections",array("fvf_section_id"=>$fvf_section_id),'fvf_section_id,fvf_section_name')[0] ?? "";
        // echo "<pre>"; print_r($data['question_data']); die;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){
            $this->load->view('form_via_form/main/new/form_via_form_main_field_sectionwise_newV1', $data);
        } else {
            $this->load->view('form_via_form/main/new/form_via_form_main_field_sectionwise_new', $data);
        }
        
    }

    public function getQuestionPopUp()
    {
        $question_id = $this->input->post('question_id');
        $data['inputType'] = $this->input->post('inputType');
        $data['field_data'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $question_id, "deleted_at" => "0000-00-00 00:00:00"), "*")[0];
        $data['answer_options'] = $this->FormViaFormMainModel->getMainFieldOptionsNew($question_id);
        $this->load->view('form_via_form/main/new/main_fields/question_type_pop_up', $data);
    }

    //@mitesh@28092026#sub_sectionNameClash - Message only; the duplicate-name rejection itself is unchanged
    private function sectionNameAlreadyUsedMessage($fvf_main_form_id, $currentIsSubSection, $existingSection, $defaultMessage)
    {
        if (!$this->isMainAndSubSectionNameClash($fvf_main_form_id, $currentIsSubSection, $existingSection)) {
            return $defaultMessage;
        }

        return 'Main Section and Sub Section name should not be same';
    }

    //@mitesh@28092026#sub_sectionNameClash - True only when sub-section is enabled and the two names are main vs sub
    private function isMainAndSubSectionNameClash($fvf_main_form_id, $currentIsSubSection, $existingSection)
    {
        if (empty($existingSection) || empty($fvf_main_form_id)) {
            return false;
        }

        $mainform = $this->Sitefunction->fetchData(
            "form_via_form_main_forms",
            array("fvf_main_form_id" => $fvf_main_form_id),
            "enable_sub_section"
        )[0] ?? "";
        if (empty($mainform->enable_sub_section)) {
            return false;
        }

        $existingIsSubSection = !empty($existingSection->is_sub_section);
        return (bool) $currentIsSubSection !== $existingIsSubSection;
    }

    // @maulik@11072024 - save section settigns
    public function formViaFormMainSectionSettingsStore()
    {
        $section_name = $this->input->post("section_name");
        $section_id = $this->input->post("section_id");
        $is_hide_section = $this->input->post("is_hide_section");
        $is_repeat_section = $this->input->post("is_repeat_section");
        $is_repeat_label = $this->input->post("is_repeat_label");
        $fvf_section_users = $this->input->post("section_users");
        // @maulik@25092024 - ##sectionTags
        $section_tags = $this->input->post("section_tags");

        // @maulik@25022025 - ## section name should not repeated
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //@kiran@10042025#sectionAnswerReferenceRequired
        $required_section_id = $this->input->post("required_section_id");
        $is_referenceaudit_filled = $this->input->post("is_referenceaudit_filled");
        //end

        //@kiran@15042025#universal_tag_id
        $universal_tag_id = $this->input->post("universal_tag_id");

        // @Nilesh@07012026#section value
        $fvf_section_value = $this->input->post("fvf_section_value");

        //@kiran@02032026#sectionwiseNA
        $is_section_na = $this->input->post("is_section_na");
        $section_na_label = $this->input->post("section_na_label");

        // Check if the section already exists (Avoid duplicates)
        $isAlready = $this->Sitefunction->fetchData(
            "form_via_form_main_sections",
            array("fvf_section_name" => $section_name, "fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00")
        )[0] ?? [];
        if (!empty($isAlready) && $isAlready->fvf_section_id != $section_id) {
            $currentSection = $this->Sitefunction->fetchData(
                "form_via_form_main_sections",
                array(
                    "fvf_section_id" => $section_id,
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "deleted_at" => "0000-00-00 00:00:00",
                ),
                "is_sub_section"
            )[0] ?? "";
            $currentIsSubSection = !empty($currentSection->is_sub_section);
            $this->session->set_flashdata('error', $this->sectionNameAlreadyUsedMessage($fvf_main_form_id, $currentIsSubSection, $isAlready, 'Section name already exists.'));
            redirect_back_formviaform('admin/formviaform/main/field/sections', $fvf_main_form_id);
        }
        // end

        //@mitesh@28072026#sub_section - Main sections with sub-sections only persist name and universal tag id
        $has_sub_sections = $this->FormViaFormMainModel->countSubSectionsByParent($fvf_main_form_id, $section_id) > 0;

        if ($has_sub_sections) {
            $sectionData = array(
                "fvf_section_name" => trim($section_name),
                "universal_tag_id" => $universal_tag_id !== '' ? $universal_tag_id : null,
                "updated_at" => CURRENT_DATETIME,
            );
        } else {
            $fvf_section_users = $fvf_section_users ? implode(',', $fvf_section_users) : '';
            $sectionData = array(
                "fvf_section_name" => trim($section_name), //Update section name on update
                "fvf_section_value" => $fvf_section_value ?? 0, #@nilesh@07012026#store section value
                "is_repeat_section" => $is_repeat_section ? 1 : 0,
                "is_repeat_label" => $is_repeat_section ? $is_repeat_label : null,
                "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
                "assigned_tag_id" => $section_tags ? $section_tags : 0,  // @maulik@25092024 - ##sectionTags
                "is_hide_section" => $is_hide_section ? 1 : 0,
                "required_section_id" => $required_section_id ? $required_section_id : null,
                "is_referenceaudit_filled" => $is_referenceaudit_filled ? $is_referenceaudit_filled : 0,
                "universal_tag_id" => $universal_tag_id !== '' ? $universal_tag_id : null,
                "is_section_na" => $is_section_na ? 1 : 0,
                "section_na_label" => $section_na_label && $is_section_na ? $section_na_label : null,
                "updated_at" => CURRENT_DATETIME
            );
        }

        $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $section_id, $sectionData);
        if ($sectionID) {
            $this->session->set_flashdata('success', 'Settings Updated Successfully.');
            redirect_back_formviaform('admin/formviaform/main/field/sections', $fvf_main_form_id);
        }
    }
    // end

    public function formViaFormNewMainFieldStore()
    {
        //echo '<pre>';print_r($_REQUEST);die();

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $section_id = $this->input->post("section_id");
        $question_info = $this->input->post("question_info");
        $question_mask = $this->input->post("question_mask");

        // echo '<pre>'; print_r($_POST); die;
        //specification added
        $question_specification1 = $this->input->post("question_specification1");
        $question_specification2 = $this->input->post("question_specification2");
        $question_specification3 = $this->input->post("question_specification3");
        $question_specification4 = $this->input->post("question_specification4");
        $question_specification5 = $this->input->post("question_specification5");


        $global_tag_id = $this->input->post("global_tag_id");
        $question_nc = $this->input->post("question_nc");
        $question_na = $this->input->post("question_na");//@mitesh@19022026#NaLabelDynamic
        $question_not_audited = $this->input->post("question_not_audited");//@mitesh@24022026#NotAuditedButton
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $image_attachment = $this->input->post("image_attachment");
        $question_name_edit = $this->input->post("question_name_edit");
        $answer_type_edit = $this->input->post("answer_type_edit");
        $answer_option = $this->input->post("answer_option");
        $is_task_completion_image_required = $this->input->post("is_task_completion_image_required");
        $is_dynamic_completion_date = $this->input->post("is_dynamic_completion_date");
        $question_resources = $this->input->post("question_resources");
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");

        $is_question_remark = $this->input->post("is_question_remark");
        $is_question_nc = $this->input->post("is_question_nc");
        $is_department_wise_nc = $this->input->post("is_department_wise_nc"); //@bhavesh@17032026#departmentWiseNc
        $is_multi_nc_user_selection = $this->input->post("is_multi_nc_user_selection"); //@bhavesh@17032026#departmentWiseNc
        //$question_level_edit = $this->input->post("question_level_edit"); //@mitesh@15042026#QuestionLevelEdit
        $is_question_improvement = $this->input->post("is_question_improvement");
        $is_question_rnc = $this->input->post("is_question_rnc");
        $is_task_completion_image_required = $this->input->post("is_task_completion_image_required");
        $is_dynamic_completion_date = $this->input->post("is_dynamic_completion_date");
        $is_autofill_answer = $this->input->post("is_autofill_answer");
        $is_critical_point_mapping = $this->input->post("is_critical_point_mapping");
        $show_external_view_flag = $this->input->post("show_external_view_flag");
        $image_attachment = $this->input->post("image_attachment");
        $is_camera_only = $this->input->post("is_camera_only");
        $image_attachment_mandatory = $this->input->post("image_attachment_mandatory");

        $question_resources = $this->input->post("question_resources");
        $question_material = $this->input->post("question_material");
        // vipin#29Mar2023
        $question_sku = $this->input->post("question_sku");
        $question_user = $this->input->post("question_user");

        $is_repeat_section = $this->input->post("is_repeat_section");
        $is_repeat_label = $this->input->post("is_repeat_label");
        $fvf_section_users = $this->input->post("section_users");

        $api_url = $this->input->post("api_url");
        $api_param_name = $this->input->post("api_param_name");
        $api_parameters = $this->input->post("api_parameters");

        $is_notok_flag = $this->input->post("is_notok_flag");
        $ans_option_value = $this->input->post("ans_option_value");

        $is_value = $this->input->post("is_value");

        $fvf_max_question_number = $this->input->post("fvf_max_question_number");

        $is_displayIn_QR = $this->input->post("is_displayIn_QR");
        $displayIngreaterEqual = $this->input->post("is_displayIn_greaterEqual");
        $displayInlesserEqual = $this->input->post("is_displayIn_lesserEqual");

        //add color code feilds
        $enable_color_code_flag = $this->input->post("enable_color_code_flag");
        $is_color_flag = $this->input->post("is_color_flag");

        //echo '<pre>';print_r($is_color_flag);die();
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
        $is_information_node_qn = $this->input->post("is_information_node_qn"); //@shraddha@06062024
        $number_value_label = $this->input->post("number_value_label"); //@shraddha@15062024

        $is_hide_section = $this->input->post("is_hide_section");

        $question_info_2 = $this->input->post("question_info_2"); //print_r($question_info_2);
        $question_info_3 = $this->input->post("question_info_3");
        $is_number_value = $this->input->post("is_number_value");
        // @maulik@21062024 - enable attachment value store
        $enable_attachment = $this->input->post("enable_attachment");


        $ans_option_image = $this->input->post("ans_option_image");

        $is_info_display_view = $this->input->post("is_info_display_view");

        $api_view_type = $this->input->post("api_view_type");

        $number_min_range = $this->input->post("number_min_range");
        $number_max_range = $this->input->post("number_max_range");
        $is_remark_outrange = $this->input->post("is_remark_outrange");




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
        $is_na = $this->input->post("is_na"); //@mitesh@24022026#NotAuditedButton
        $is_not_audited = $this->input->post("is_not_audited");
        $is_option_remark_required = $this->input->post("is_option_remark_required");
        $is_countermeasure_required = $this->input->post("is_countermeasure_required");
        $is_targetdate_required = $this->input->post("is_targetdate_required");
        $is_nc_hold = $this->input->post("is_nc_hold");

        //nc types added
        $is_nc_label_first = $this->input->post("is_nc_label_first");
        $is_nc_label_second = $this->input->post("is_nc_label_second");
        $is_nc_label_third = $this->input->post("is_nc_label_third");
        $is_nc_label_fourth = $this->input->post("is_nc_label_fourth");

        $is_qrcode_answer = $this->input->post("is_qrcode_answer");
        //get qr checklist last #vipin@10Apr2023
        $is_qrcode_showalert = $this->input->post("is_qrcode_showalert");
        $qr_linked_checksheet_id = $this->input->post("qr_linked_checksheet_id");
        $qr_linked_question_id = $this->input->post("qr_linked_question_id");
        $section_name = $this->input->post("section_name");
        // echo "<pre>"; print_r($_POST); die;

        $radio_viewtype = $this->input->post("radio_viewtype");

        $past_days = $this->input->post("past_days");
        $future_days = $this->input->post("future_days");
        $type_settings_value = $this->input->post("type_settings_value");
        // @maulik 30-04-2024 add multiple image upload limit
        $multi_imageupload_limit = $this->input->post("multi_imageupload_limit");
        // $multi_imageupload_limit = $this->input->post("multi_imageupload_limit_hidden");

        // to show info button in QR Code Answer type vipin#22Jan2024
        $is_view_info_button = $this->input->post("is_view_info_button");
        // to know which type of qrCode is scanned in qrcode type question #Vipin@24Jan2024
        $qrcode_type = $this->input->post("qrcode_type");
        $question_prefix = $this->input->post("question_prefix"); //@maulik@12-11-2024 ##-question-prefix
        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
            die();
        }
        $fvf_section_users = $fvf_section_users ? implode(',', $fvf_section_users) : '';

        #Code by Mitesh 12 April 2024
        $existingQuestionImage = $_POST['existing_question_image']; #Get existing uploaded image url
        $existingQuestionVideo = $_POST['existing_question_video']; #Get existing uploaded video url
        $existingQuestionPDF = $_POST['existing_question_pdf']; #Get existing uploaded pdf url

        $drillDownAPI = $this->input->post("drilldown_api");
        $drillDownRelationQuestionID = $this->input->post("drilldown_relational_qn_id");

        //@kiran@17102024#answerreferenceaudit
        $is_answer_reference_audit = $this->input->post("is_answer_reference_audit");

        //@mitesh@19032025#DrillDownExcludeRepeatSelection
        $drilldown_exclude_same_option = $this->input->post("drilldown_exclude_same_option");

        //@kiran@10012025#questionncapprovers - Question level NC approvers
        $question_nc_approvers = $this->input->post('question_nc_approvers');
        //end@kiran

        $isMultiImageMandatoryRequired = $this->input->post("is_multiimage_mandatory_required_hidden");

        $model_type = $this->input->post("model_type");

        //@kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api
        $bluetooth_min_range = $this->input->post("bluetooth_min_range");
        $bluetooth_max_range = $this->input->post("bluetooth_max_range");
        //end

        //@kiran@15042025#universal_tag_id
        $universal_tag_id = $this->input->post("universal_tag_id");

        //@kiran@16042025- Date Auto select based on flag
        $is_defaultdate_selected = $this->input->post("is_defaultdate_selected");

        //@kiran@23042025 - Feature - 382621 - Need a check to hide and show the NC task responsibility option in the number answer type - API
        $is_outrange_nc_enabled = $this->input->post("is_outrange_nc_enabled");

        //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
        $is_sku_reference_field = $this->input->post("is_sku_reference_field");

        $answer_remark_label = $this->input->post("answer_remark_label"); //@kiran@03072025#feature_answer_remark_label

        //@kiran@01092025#isrepeatquestion
        $is_repeat_question = $this->input->post("is_repeat_question");
        $repeat_question_label = $this->input->post("repeat_question_label");
        //end

        //@mitesh@24112025#QuestionScreenCustomizedUI
        //$customized_question_view = $this->input->post("customized_question_view");
        //end@mitesh@24112025#QuestionScreenCustomizedUI

        //@mitesh@03022026#ApiMultipleSelect
        $allow_multiple_select = $this->input->post("allow_multiple_select");

        //@bhavesh@05022025 - Future time selection for Time answer type
        $is_future_time = $this->input->post("futureTime_selected");
        $is_future_time_submitted = $this->input->post("futureTime_selected_submitted");
        
        //  echo '<pre>';
        // print_r($_POST);
        // die;
        $this->db->trans_start(); #StartTransaction

        $sectionData = array(
            "fvf_section_name" => trim($section_name), //Update section name on update
            "is_repeat_section" => $is_repeat_section ? 1 : 0,
            "is_repeat_label" => $is_repeat_section ? $is_repeat_label : null,
            "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
            "is_hide_section" => $is_hide_section ? 1 : 0,
        );
        $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $section_id, $sectionData);
        $sec_que = $question_name_edit;
        foreach ($sec_que as $qkey => $qvalue) {
            //@shraddha@06062024
            if ($is_number_value[$qkey] == 1) {
                $is_number_value[$qkey] = $this->input->post('is_number_val' . $qkey);
            } //End of shraddha code
            //@maulik@21062024
            if ($enable_attachment[$qkey] == 1) {
                $enable_attachment[$qkey] = $this->input->post('enable_attachment_val' . $qkey);
            } //End of maulik
            $ans_type = $answer_type_edit[$qkey];
            if (!$ans_type) {
                continue;
            }
            if ($ans_type != 'Radio') {
                $is_submit_onselect[$qkey] = 0;
            }

            /*
            if($customized_question_view[$qkey] == 1)
            {
                $customized_question_ui_value[$qkey] = $this->input->post('customized_question_ui_value' . $qkey);
            }
            else
            {
                $customized_question_ui_value[$qkey] = "";
            }
            */

            //@mitesh@19032025#DrillDownExcludeRepeatSelection
            $drilldown_exclude_same_option = $this->input->post("drilldown_exclude_same_option_".strtolower($ans_type)); //@mitesh@23072025#DrillDownExcludeRepeatSelection

            //@gunjan@13072024 - Add informationTextColor,informationCheckbox, specificationTextColor,specificationCheckbox for question informationa nd specification in json format
            $infoData = array();
            for ($i = 1; $i <= 5; $i++) {
                $infoData["info$i"] = array(
                    'color' => $this->input->post("informationTextColor$i")[$qkey],
                    'flag' => $this->input->post("informationCheckbox$i")[$qkey] ? 1 : 0
                );
            }

            // Specification Text Colors and Checkboxes
            $specData = array();
            for ($i = 1; $i <= 5; $i++) {
                $specData["speci$i"] = array(
                    'color' => $this->input->post("specificationTextColor$i")[$qkey],
                    'flag' => $this->input->post("specificationCheckbox$i")[$qkey] ? 1 : 0
                );
            }

            // Combine both sets of data into one array
            $data = array_merge($infoData, $specData);
            // Convert to JSON format
            $jsonData = json_encode($data);
            //@end
            // @maulik@09092024 - ##Replace the specific sequences '-->' and '<--' with an empty string
            $sanitized_question = str_replace(array('-->', '<--'), '', trim($qvalue));
            $insert_question = array(
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_section_id" => $section_id,
                "global_tag_id" => $global_tag_id[$qkey] ? $global_tag_id[$qkey] : 0,
                "fvf_main_field_name" => trim($sanitized_question), // @maulik@09092024 -## remove some spetials characters to be inserted in question name
                // "fvf_main_field_name" => trim($qvalue),
                "fvf_main_field_info" => $question_info[$qkey] ? $question_info[$qkey] : '',
                "fvf_main_field_nc_name" => $question_nc[$qkey],
                "fvf_main_field_na_name" => $question_na[$qkey],//@mitesh@19022026#NaLabelDynamic
                "fvf_main_field_not_audited_name" => $question_not_audited[$qkey],//@mitesh@24022026#NotAuditedButton
                "fvf_main_field_mask_name" => $question_mask[$qkey],

                "fvf_main_question_specification_first" => $question_specification1[$qkey] ? $question_specification1[$qkey] : '',
                "fvf_main_question_specification_second" => $question_specification2[$qkey] ? $question_specification2[$qkey] : '',
                "fvf_main_question_specification_third" => $question_specification3[$qkey] ? $question_specification3[$qkey] : '',
                "fvf_main_question_specification_fourth" => $question_specification4[$qkey] ? $question_specification4[$qkey] : '',
                "fvf_main_question_specification_fifth" => $question_specification5[$qkey] ? $question_specification5[$qkey] : '',

                "is_nc_label_first" => $is_nc_label_first[$qkey] ? 1 : 0,
                "is_nc_label_second" => $is_nc_label_second[$qkey] ? 1 : 0,
                "is_nc_label_third" => $is_nc_label_third[$qkey] ? 1 : 0,
                "is_nc_label_fourth" => $is_nc_label_fourth[$qkey] ? 1 : 0,

                "fvf_main_field_type" => $ans_type ? $ans_type : '',
                "scoring_min_range" => $scoring_min_range[$qkey] ? $scoring_min_range[$qkey] : 0,
                "scoring_max_range" => $scoring_max_range[$qkey] ? $scoring_max_range[$qkey] : 0,
                "scoring_step_range" => $scoring_step_range[$qkey] ? $scoring_step_range[$qkey] : 0,
                "is_critical_point_mapping" => $is_critical_point_mapping[$qkey] ? $is_critical_point_mapping[$qkey] : 0,
                "show_external_view_flag" => $show_external_view_flag[$qkey] ? $show_external_view_flag[$qkey] : 0,

                "image_attachment" => $image_attachment[$qkey] ? $image_attachment[$qkey] : 0,
                "is_camera_only" => $is_camera_only[$qkey] ? $is_camera_only[$qkey] : 0,
                "is_answer_image" => $image_attachment[$qkey] ? $image_attachment[$qkey] : 0,
                "image_attachment_mandatory" => $image_attachment_mandatory[$qkey] ? $image_attachment_mandatory[$qkey] : 0,
                "question_resources" => $question_resources[$qkey] ? implode(',', $question_resources[$qkey]) : '',
                "question_material" => $question_material[$qkey] ? implode(',', $question_material[$qkey]) : '',
                "question_sku" => $question_sku[$qkey] ? implode(',', $question_sku[$qkey]) : '',
                "question_user" => $question_user[$qkey] ? implode(',', $question_user[$qkey]) : '',
                "is_answer_remark" => $is_question_remark[$qkey] ? $is_question_remark[$qkey] : 0,
                "is_nc_flag" => $is_question_nc[$qkey] ? $is_question_nc[$qkey] : 0,
                "is_department_wise_nc" => $is_department_wise_nc[$qkey] ? $is_department_wise_nc[$qkey] : 0, //@bhavesh@17032026#departmentWiseNc  
                "is_multi_nc_user_selection" => $is_multi_nc_user_selection[$qkey] ? $is_multi_nc_user_selection[$qkey] : 0, //@bhavesh@17032026#departmentWiseNc  
                //"question_level_edit" => $question_level_edit[$qkey] ? $question_level_edit[$qkey] : 2, //@mitesh@15042026#QuestionLevelEdit
                "is_improvement" => $is_question_improvement[$qkey] ? $is_question_improvement[$qkey] : 0,
                "is_rnc" => $is_question_rnc[$qkey] ? $is_question_rnc[$qkey] : 0,
                "is_task_completion_image_required" => $is_task_completion_image_required[$qkey] ? $is_task_completion_image_required[$qkey] : 0,
                "is_dynamic_completion_date" => $is_dynamic_completion_date[$qkey] ? $is_dynamic_completion_date[$qkey] : 0,
                "is_autofill_answer" => $is_autofill_answer[$qkey] ? $is_autofill_answer[$qkey] : 0,
                "is_value" => $is_value[$qkey] ? $is_value[$qkey] : NULL,
                "api_url" => $api_url[$qkey] ? $api_url[$qkey] : NULL,
                "api_param_name" => $api_param_name[$qkey] ? $api_param_name[$qkey] : NULL,
                "api_parameters" => $api_parameters[$qkey] ? implode(',', $api_parameters[$qkey]) : '',
                "fvf_max_question_number" => $fvf_max_question_number[$qkey] ? $fvf_max_question_number[$qkey] : '',
                "is_displayIn_QR" => $is_displayIn_QR[$qkey] ? $is_displayIn_QR[$qkey] : NULL,
                "displayIngreaterEqual" => $displayIngreaterEqual[$qkey] ? $displayIngreaterEqual[$qkey] : "0",
                "displayInlesserEqual" => $displayInlesserEqual[$qkey] ? $displayInlesserEqual[$qkey] : "0",
                "linked_module_id" => $linked_module_id[$qkey] ? $linked_module_id[$qkey] : '',
                "linked_checksheet_id" => $linked_checksheet_id[$qkey] ? $linked_checksheet_id[$qkey] : '',
                "linked_question_id" => $linked_question_id[$qkey] ? implode(',', $linked_question_id[$qkey]) : '',
                "linked_range_type" => $linked_range_type[$qkey] ? $linked_range_type[$qkey] : '',
                "special_barcode_module_id" => $special_barcode_module_id[$qkey] ? $special_barcode_module_id[$qkey] : '',
                "special_barcode_checksheet_id" => $special_barcode_checksheet_id[$qkey] ? $special_barcode_checksheet_id[$qkey] : '',
                "special_barcode_question_id" => $special_barcode_question_id[$qkey] ? $special_barcode_question_id[$qkey] : '',
                "special_barcode_parameters" => $special_barcode_parameters[$qkey] ? implode(',', $special_barcode_parameters[$qkey]) : '',
                "is_concern_question" => $is_concern_question[$qkey] ? $is_concern_question[$qkey] : 0,
                "is_rpn_question" => $is_rpn_question[$qkey] ? $is_rpn_question[$qkey] : 0,
                "esg_report_flag" => $esg_report_flag[$qkey] ? $esg_report_flag[$qkey] : null,
                "esg_answer_formula" => $esg_answer_formula[$qkey] ? $esg_answer_formula[$qkey] : null,
                "is_hide_question" => $is_hide_question[$qkey] ? $is_hide_question[$qkey] : null,
                "is_information_node_qn" => $is_information_node_qn[$qkey] ? $is_information_node_qn[$qkey] : null, //@shraddha@06062024
                "number_value_label" => $number_value_label[$qkey] ? $number_value_label[$qkey] : null, //@shraddha@06062024
                "fvf_main_field_info2" => $question_info_2[$qkey] ? $question_info_2[$qkey] : '',
                "fvf_main_field_info3" => $question_info_3[$qkey] ? $question_info_3[$qkey] : '',
                "fvf_main_field_info4" => $question_info_4[$qkey] ? $question_info_4[$qkey] : '',
                "fvf_main_field_info5" => $question_info_5[$qkey] ? $question_info_5[$qkey] : '',
                "is_number_value" => $is_number_value[$qkey] ? $is_number_value[$qkey] : '',
                "enable_attachment" => $enable_attachment[$qkey] ? $enable_attachment[$qkey] : '', //@maulik@21062024
                "is_info_display_view" => $is_info_display_view[$qkey] ? $is_info_display_view[$qkey] : '',
                "api_view_type" => $api_view_type[$qkey] ? $api_view_type[$qkey] : 1,
                "number_min_range" => $number_min_range[$qkey] && $ans_type == 'Number' ? $number_min_range[$qkey] : 0, //@kiran@26062025
                "number_max_range" => $number_max_range[$qkey] && $ans_type == 'Number' ? $number_max_range[$qkey] : 0, //@kiran@26062025
                "is_remark_outrange" => $is_remark_outrange[$qkey] ? $is_remark_outrange[$qkey] : 0,
                "is_answer_remark_required" => $is_answer_remark_required[$qkey] ? $is_answer_remark_required[$qkey] : NULL,
                "is_value_operation" => $is_value_operation[$qkey] ? $is_value_operation[$qkey] : 1,
                "is_option_shuffle" => $is_option_shuffle[$qkey] ? $is_option_shuffle[$qkey] : NULL,
                "is_local_directory" => $is_local_directory[$qkey] ? $is_local_directory[$qkey] : NULL,
                "local_directory_path" => $local_directory_path[$qkey] ? $local_directory_path[$qkey] : NULL,
                "is_value_approval" => $is_value_approval[$qkey] ? $is_value_approval[$qkey] : NULL,
                "is_fetchqty_btn" => $is_fetchqty_btn[$qkey] ? $is_fetchqty_btn[$qkey] : NULL,
                "is_energy_consumption_formula" => $is_energy_consumption_formula[$qkey] ? $is_energy_consumption_formula[$qkey] : NULL,
                "is_energy_difference_report" => $is_energy_difference_report[$qkey] ? $is_energy_difference_report[$qkey] : NULL,
                "is_submit_onselect" => $is_submit_onselect[$qkey] ? $is_submit_onselect[$qkey] : NULL,
                "is_na" => $is_na[$qkey] ? $is_na[$qkey] : NULL,
                "is_not_audited" => $is_not_audited[$qkey] ? $is_not_audited[$qkey] : NULL, //@mitesh@24022026#NotAuditedButton
                "is_countermeasure_required" => $is_countermeasure_required[$qkey] ? $is_countermeasure_required[$qkey] : 0,
                "is_targetdate_required" => $is_targetdate_required[$qkey] ? $is_targetdate_required[$qkey] : 0,
                "is_nc_hold" => $is_nc_hold[$qkey] ? $is_nc_hold[$qkey] : NULL,
                "is_qrcode_answer" => $is_qrcode_answer[$qkey] ? 1 : 0,
                //#vipin@10Apr2023
                "is_qrcode_showalert" => $is_qrcode_showalert[$qkey] ? 1 : 0,
                //#vipin@24Jan2024
                "qrcode_type" => $qrcode_type[$qkey] ? $qrcode_type[$qkey] : '',
                "qr_linked_checksheet_id" => $qr_linked_checksheet_id[$qkey] ? $qr_linked_checksheet_id[$qkey] : '',
                "qr_linked_question_id" => $qr_linked_question_id[$qkey] ? $qr_linked_question_id[$qkey] : '',
                "radio_viewtype" => $radio_viewtype[$qkey] ? $radio_viewtype[$qkey] : 0,
                "past_days" => $past_days[$qkey] ? $past_days[$qkey] : 0,
                "future_days" => $future_days[$qkey] ? $future_days[$qkey] : 0,
                "type_settings" => $type_settings_value[$qkey] ? $type_settings_value[$qkey] : 0,
                "drilldown_api" => $drillDownAPI[$qkey] ? $drillDownAPI[$qkey] : null,
                "drilldown_relational_qn_id" => $drillDownRelationQuestionID[$qkey] ? $drillDownRelationQuestionID[$qkey] : null,
                "is_answer_reference_audit" => $is_answer_reference_audit[$qkey] ? $is_answer_reference_audit[$qkey] : 0, //@kiran@17102024#answerreferenceaudit
                "drilldown_exclude_same_option" => $drilldown_exclude_same_option[$qkey] ? $drilldown_exclude_same_option[$qkey] : 0, //@mitesh@19032025#DrillDownExcludeRepeatSelection
                "allow_multiple_select" => $allow_multiple_select[$qkey] ? $allow_multiple_select[$qkey] : 0, //@mitesh@03022026#ApiMultipleSelect
                //"created_at" => CURRENT_DATETIME,//@kiran@17042025
                "is_question_json" => $jsonData, //@gunjan@13072024 - Add is_question_json column to get text color and checkbox flag for question informationa nd specification
                "question_prefix" => $question_prefix[$qkey] ? $question_prefix[$qkey] : '', //@maulik@12-11-2024 ##-question-prefix
                "question_nc_approvers" => isset($question_nc_approvers[$qkey]) && is_array($question_nc_approvers[$qkey]) ? implode(',', $question_nc_approvers[$qkey]) : null, //@kiran@10012025#questionncapprovers
                "answer_remark_label" => $answer_remark_label[$qkey] ? $answer_remark_label[$qkey] : null, //@kiran@03072025#feature_answer_remark_label
                "is_repeat_question" => $is_repeat_question[$qkey] ? 1 : 0, //@kiran@01092025#isrepeatquestion
                "repeat_question_label" => $repeat_question_label[$qkey] ? $repeat_question_label[$qkey] : null, //@kiran@01092025#isrepeatquestion
                //"customized_question_view" => $customized_question_view[$qkey] ? $customized_question_view[$qkey] : 0, //@mitesh@24112025#QuestionScreenCustomizedUI
                //"customized_question_ui_value" => $customized_question_ui_value[$qkey] ? $customized_question_ui_value[$qkey] : null, //@mitesh@24112025#QuestionScreenCustomizedUI
            );

            if(isset($is_future_time_submitted[$qkey])){
                $insert_question['is_future_time'] = $is_future_time_submitted[$qkey] ?? 0;
            }

            //@udit 17022024  attachment add 
            if (isset($model_type[$qkey]) && $model_type[$qkey] == 'Attachment') {

                $insert_question["attachment_upload_limit"] = $multi_imageupload_limit[$qkey] ? $multi_imageupload_limit[$qkey] : 1;
                $insert_question["is_multiimage_mandatory_required"] =  0;
                $insert_question["multi_imageupload_limit"] = 0;
                $insert_question["is_attachment_mandatory_required"] = $isMultiImageMandatoryRequired[$qkey] == 1 ? 1 : 0;
            } else {

                $insert_question["attachment_upload_limit"] = 0;
                $insert_question["multi_imageupload_limit"] = $multi_imageupload_limit[$qkey] ? $multi_imageupload_limit[$qkey] : 1;
                $insert_question["is_attachment_mandatory_required"] =  0;
                $insert_question["is_multiimage_mandatory_required"] = $isMultiImageMandatoryRequired[$qkey] == 1 ? 1 : 0;
            }

            //@kiran@09092025#isrepeatquestion - Remove repeat question functionality for drilldown answer type
            if ($ans_type == 'DrillDown') {
                $insert_question["is_repeat_question"] = 0;
                $insert_question["repeat_question_label"] = null;
            }
            //end@kiran


            // echo "<pre>";
            // print_r($insert_question);die;
            //vipin#01Dec2023
            $insert_question['is_number_range'] = 0;
            if ($ans_type == 'Number' && ($number_min_range[$qkey] != 0 || $number_max_range[$qkey] != 0)) {
                $insert_question['is_number_range'] = 1;
            }

            if (isset($existingQuestionImage) && isset($existingQuestionImage[$qkey]) && $existingQuestionImage[$qkey]) {
                $insert_question['fvf_main_field_image'] = $existingQuestionImage[$qkey];
            }

            if (isset($existingQuestionVideo) && isset($existingQuestionVideo[$qkey]) && $existingQuestionVideo[$qkey]) {
                $insert_question['fvf_main_field_video'] = $existingQuestionVideo[$qkey];
            }

            if (isset($existingQuestionPDF) && isset($existingQuestionPDF[$qkey]) && $existingQuestionPDF[$qkey]) {
                $insert_question['fvf_main_field_pdf'] = $existingQuestionPDF[$qkey];
            }

            if (!empty($_FILES['question_image']['name'][$qkey])) {
                //vipin@22062023
                $valid_image = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_image']['name'][$qkey], 'image');
                if ($valid_image) {
                    $_FILES['fvf_main_field_image'] = array(
                        'name' => $_FILES['question_image']['name'][$qkey],
                        'type' => $_FILES['question_image']['type'][$qkey],
                        'tmp_name' => $_FILES['question_image']['tmp_name'][$qkey],
                        'error' => $_FILES['question_image']['error'][$qkey],
                        'size' => $_FILES['question_image']['size'][$qkey]
                    );
                    if ($_FILES['fvf_main_field_image']['name']) {
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_question['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                    }
                }
            }

            // add video type question #vipin@22062023
            if (!empty($_FILES['question_video']['name'][$qkey])) {
                //vipin@22062023
                $valid_video = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_video']['name'][$qkey], 'video');
                if ($valid_video) {
                    if ($_FILES['question_video']['size'][$qkey] <= 10485760) {
                        $_FILES['fvf_main_field_video'] = array(
                            'name' => $_FILES['question_video']['name'][$qkey],
                            'type' => $_FILES['question_video']['type'][$qkey],
                            'tmp_name' => $_FILES['question_video']['tmp_name'][$qkey],
                            'error' => $_FILES['question_video']['error'][$qkey],
                            'size' => $_FILES['question_video']['size'][$qkey]
                        );

                        if ($_FILES['fvf_main_field_video']['name']) {
                            $upload_path = 'uploads/form_via_form/question_video/' . date('Y/m/d') . '/';
                            //vipin@13june2023
                            $insert_question['fvf_main_field_video'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_video');
                        }
                    }
                }
            }

            // add pdf type question #vipin@22062023
            if (!empty($_FILES['question_pdf']['name'][$qkey])) {
                //vipin@22062023
                $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_pdf']['name'][$qkey], 'pdf');
                if ($valid_pdf) {
                    if ($_FILES['question_pdf']['size'][$qkey] <= 10485760) {
                        $_FILES['fvf_main_field_pdf'] = array(
                            'name' => $_FILES['question_pdf']['name'][$qkey],
                            'type' => $_FILES['question_pdf']['type'][$qkey],
                            'tmp_name' => $_FILES['question_pdf']['tmp_name'][$qkey],
                            'error' => $_FILES['question_pdf']['error'][$qkey],
                            'size' => $_FILES['question_pdf']['size'][$qkey]
                        );
                        if ($_FILES['fvf_main_field_pdf']['name']) {
                            $upload_path = 'uploads/form_via_form/question_pdf/' . date('Y/m/d') . '/';
                            $insert_question['fvf_main_field_pdf'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_pdf');
                        }
                    }
                }
            }

            //@mitesh@27012026#question_excel
            if (!empty($_FILES['question_excel']['name'][$qkey])) {
                $valid_pdf = $this->Sitefunction->uploadFileExtensionValidity($_FILES['question_excel']['name'][$qkey], 'excel');
                if ($valid_pdf) {
                    if ($_FILES['question_excel']['size'][$qkey] <= 10485760) {
                        $_FILES['fvf_main_field_excel'] = array(
                            'name' => $_FILES['question_excel']['name'][$qkey],
                            'type' => $_FILES['question_excel']['type'][$qkey],
                            'tmp_name' => $_FILES['question_excel']['tmp_name'][$qkey],
                            'error' => $_FILES['question_excel']['error'][$qkey],
                            'size' => $_FILES['question_excel']['size'][$qkey]
                        );
                        if ($_FILES['fvf_main_field_excel']['name']) {
                            $upload_path = 'uploads/form_via_form/question_excel/' . date('Y/m/d') . '/';
                            $insert_question['fvf_main_field_excel'] = date('Y/m/d') . '/' . $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_excel');
                        }
                    }
                }
            }

            //@kiran@11042025 - 381899 - In pcro min and max weight of the selected SKU should be always visible while filling the audit. (Bluetooth answer type) - Admin & Api
            if ($ans_type == 'Bluetooth') {
                $insert_question['number_min_range'] = $bluetooth_min_range[$qkey] !== 0 ? $bluetooth_min_range[$qkey] : NULL;
                $insert_question['number_max_range'] = $bluetooth_max_range[$qkey] !== 0 ? $bluetooth_max_range[$qkey] : NULL;
            }
            //end

            //@kiran@15042025#universal_tag_id
            $insert_question['universal_tag_id'] = $universal_tag_id[$qkey] !== '' ? $universal_tag_id[$qkey] : NULL;
            //end

            //@kiran@16042025- Date Auto select based on flag
            $insert_question['is_defaultdate_selected'] = 0;
            if ($ans_type == 'Date') {
                $insert_question['is_defaultdate_selected'] = $is_defaultdate_selected[$qkey] ? $is_defaultdate_selected[$qkey] : 0;
            }
            //end

            //@kiran@23042025 - Feature - 382621 - Need a check to hide and show the NC task responsibility option in the number answer type - API
            $insert_question['is_outrange_nc_enabled'] = $is_outrange_nc_enabled[$qkey] ? $is_outrange_nc_enabled[$qkey] : 0;
            //end

            //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
            $insert_question['is_sku_reference_field'] = $is_sku_reference_field[$qkey] ? $is_sku_reference_field[$qkey] : 0;
            //end

            $chkArr = array('fvf_main_field_id' => $qkey, 'fvf_section_id' => $section_id, 'fvf_main_form_id' => $fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00');
            $check_question = $this->Sitefunction->fetchData("form_via_form_main_fields", $chkArr);
            //echo '<pre>';print_r($check_question);
            if (count($check_question) > 0) {
                $insert_question['updated_at'] = CURRENT_DATETIME;
                //echo '<pre>';print_r($insert_question['fvf_main_field_info']); die(); 
                $this->Sitefunction->updateForMainFieldsData("form_via_form_main_fields", "fvf_main_field_id", $qkey, $insert_question);
                //echo '<pre>';print_r($this->db->last_query());
                $ques_insert_id = $qkey;
            } else {
                $insert_question['created_at'] = CURRENT_DATETIME; //echo '<pre>'; print_r($insert_question);
                $ques_insert_id = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);

                $orderSequence = array(
                    "order_sequence" => $ques_insert_id
                );

                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $ques_insert_id, $orderSequence);
                //print_r($this->db->last_query()); die;
            }
            
            if (!$ques_insert_id) {
                continue;
            }
            // to save data of QrCode Answer types #vipin@24Jan2023
            if ($ans_type == 'QrCode') {
                $insertData = array();
                $qrCodeData['question_id'] = $ques_insert_id;
                $qrCodeData['question_type'] = 'QrCode';
                $qrCodeData['created_at'] = date('Y-m-d H:i:s');
                $qrCodeData['updated_at'] = date('Y-m-d H:i:s');
                $qrCodeData['configuration_type'] = 'is_view_info_button';
                $qrCodeData['parameter_key'] = '';
                $qrCodeData['parameter_value'] = $is_view_info_button[$qkey] ? $is_view_info_button[$qkey] : NULL;
                $insertData[] = $qrCodeData;
                $this->db->delete('form_via_form_main_field_configurations', array('question_id' => $ques_insert_id));
                $this->db->insert_batch('form_via_form_main_field_configurations', $insertData);
            }

            if ($ans_type == 'Dropdown' || $ans_type == 'Checkbox' || $ans_type == 'Radio') {

                $this->db->where('fvf_main_field_id', $ques_insert_id);
                $this->db->where('fvf_main_field_type !=', $ans_type);
                $this->db->delete('form_via_form_main_field_options');

                $ans_arr = $answer_option[$qkey];

                $insertedOptionVsClonningOptionMapping = $ans_arr;
                foreach ($ans_arr as $dkey => $dvalue) {
                    // if (!$dvalue) {
                    //     continue;
                    // }
                    // @maulik@04122024/11022025 - ## change condition to allow 0 also
                    if ($dvalue === null || $dvalue === '') {
                        continue;
                    }
                    // end@maulik

                    $is_notok_flag_value = $is_notok_flag[$qkey][$dkey];
                    $ans_option_value_val = $ans_option_value[$qkey][$dkey];
                    $is_option_remark_required_value = $is_option_remark_required[$qkey][$dkey];

                    $enable_color_code_flag_value = $enable_color_code_flag[$qkey][$dkey];
                    $is_color_flag_value = $is_color_flag[$qkey][$dkey];

                    $insert_option = array(
                        "fvf_main_field_option_name" => trim($dvalue),
                        "fvf_main_field_type" => $ans_type,
                        "fvf_main_field_id" => $ques_insert_id,
                        "is_notok_flag" => $is_notok_flag_value ? 1 : 0,
                        "enable_color_code_flag" => $enable_color_code_flag_value ? 1 : '',
                        "is_color_flag" => $is_color_flag_value ? $is_color_flag_value : '',
                        "fvf_main_field_option_value" => $ans_option_value_val >=0 ? $ans_option_value_val : null,
                        "is_option_remark_required" => $is_option_remark_required_value ? 1 : 0,
                        "created_at" => CURRENT_DATETIME
                    );

                    if (!empty($_FILES['ans_option_image']['name'][$qkey][$dkey])) {
                        $_FILES['fvf_main_field_option_image'] = array(
                            'name' => $_FILES['ans_option_image']['name'][$qkey][$dkey],
                            'type' => $_FILES['ans_option_image']['type'][$qkey][$dkey],
                            'tmp_name' => $_FILES['ans_option_image']['tmp_name'][$qkey][$dkey],
                            'error' => $_FILES['ans_option_image']['error'][$qkey][$dkey],
                            'size' => $_FILES['ans_option_image']['size'][$qkey][$dkey]
                        );
                        if ($_FILES['fvf_main_field_option_image']['name']) {
                            $upload_path = 'uploads/form_via_form/option_image/';
                            $insert_option['fvf_main_field_option_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_option_image');
                        }
                    }

                    $chkOptArr = array(
                        'fvf_main_field_id' => $ques_insert_id,
                        'fvf_main_field_type' => $ans_type,
                        'fvf_main_field_option_id' => $dkey,
                        'deleted_at' => '0000-00-00 00:00:00'
                    );

                    $inserted_option = false;

                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", $chkOptArr);
                    if (count($check_question_option) > 0) {
                        $inserted_option = $this->Sitefunction->updateData("form_via_form_main_field_options", "fvf_main_field_option_id", $dkey, $insert_option);
                        //print_r($this->db->last_query());                                                                              
                    } else {
                        //echo "hey";
                        $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                        /* print_r($this->db->last_query());      
                        print_r($inserted_option); die;*/
                    }

                    if ($inserted_option) {
                        $insertedOptionVsClonningOptionMapping[$dkey] = $inserted_option;
                    }
                }

                // echo "<br> Mapping Array = ";
                // print_r($inserted_option_array);

                /*
                 ** below lines of code is for clone data from form_via_form_main_fields_opt_questions >> DropDown question value 
                 ** (When there is Dropdown field clonned so that we have to clone its Dropdown Questions as well, so below lines of code is to achive this)
                 ** @mitesh@18102024 - if there is hidden value (is_clonned=1 && is_dropdown_clonned==1) came from post request then and then process the below function
                 */
                $isClonned = $this->input->post("is_clonned");
                $isDropdownClonned = $this->input->post("is_dropdown_clonned");

                if ($isClonned == 1 && $isDropdownClonned == 1 && $ans_type == "Dropdown" && isset($_POST['dropdown_que_id']) && isset($_POST['dropdown_que_id'][$qkey])) {
                    #Check if $ddKey i.e id of question is exist in form_via_form_main_fields_opt_questions
                    $isDDOptionExist = $this->FormViaFormMainModel->getOptionQuestionList($qkey);
                    if (!$isDDOptionExist) #Not exist means have to create new one
                    {
                        $dropdownQueId = $_POST['dropdown_que_id'][$qkey];
                        #get question from form_via_form_main_fields_opt_questions where que id = qvalue

                        $where_option_opq = array(
                            "question_id" => $dropdownQueId,
                            "deleted_at" => "0000-00-00 00:00:00"
                        );

                        $dropdownFieldOptQuestion = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions", $where_option_opq);

                        foreach ($dropdownFieldOptQuestion as $ddVal) {
                            if (isset($insertedOptionVsClonningOptionMapping[$ddVal->option_id]) && $insertedOptionVsClonningOptionMapping[$ddVal->option_id]) {
                                $insert_question = array(
                                    "question_id" => $ques_insert_id,
                                    "option_id" => $insertedOptionVsClonningOptionMapping[$ddVal->option_id], #this is issue
                                    "opt_question_name" => $ddVal->opt_question_name,
                                    "answer_type" => $ddVal->answer_type,
                                    "scoring_min_range" => $ddVal->scoring_min_range,
                                    "scoring_max_range" => $ddVal->scoring_max_range,
                                    "scoring_step_range" => $ddVal->scoring_step_range,
                                    "opt_question_status" => $ddVal->opt_question_status,
                                    "image_attachment_mandatory" => $ddVal->image_attachment_mandatory,
                                    "remark_label" => $ddVal->remark_label
                                );

                                $new_opt_question_id = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions", $insert_question);

                                $where_option_opq_opn = array(
                                    "opt_question_id" => $ddVal->opt_question_id,
                                    "answer_type" => $ddVal->answer_type
                                );
                                $dropdownFieldOptQuestionOptions = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_question_options", $where_option_opq_opn);

                                if ($dropdownFieldOptQuestionOptions) {
                                    foreach ($dropdownFieldOptQuestionOptions as $optKey => $optVal) {
                                        $insertOptionQuestionOption = array();
                                        foreach ($optVal as $key_op_qn_op => $val_op_qn_op) {
                                            if ($key_op_qn_op != "ans_opt_question_id") {
                                                if ($key_op_qn_op == "created_at" || $key_op_qn_op == "updated_at") {
                                                    $val_op_qn_op = CURRENT_DATETIME;
                                                }
                                                if ($key_op_qn_op == "opt_question_id") {
                                                    $val_op_qn_op = $new_opt_question_id;
                                                }
                                                $insertOptionQuestionOption[$key_op_qn_op] = $val_op_qn_op;
                                            }
                                        }
                                        if ($insertOptionQuestionOption) {
                                            $this->db->insert("form_via_form_main_fields_opt_question_options", $insertOptionQuestionOption);
                                            $new_opt_question_option_id = $this->db->insert_id();
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            } else {
                $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id ", $ques_insert_id);
            }
        }
        //@kiran@17042025
        $logData = [
            "action" => "update",
            "table_name" => "form_via_form_main_fields",
            "table_id" => $fvf_main_form_id,
            "log_type" => "question_configuration_change",
            "additional_data" =>  "FVF forms question inserted or updated",
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        //end@kiran@17042025

        //@mitesh@22052025#mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Add Questions',
            array(
                "Company ID" =>  $this->company_id,
                'User Id' => $this->user_id,
                'Section ID' => $section_id,
                'Form ID' => $fvf_main_form_id
            )
        );

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback(); #Rollback
            $this->session->set_flashdata('error', 'Something went wrong! Please try again');
        } else {
            $this->db->trans_complete(); #Commit
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        }

        $url = $_SERVER['HTTP_REFERER'];
        redirect($url);
    } //End

    // @Nilesh@05042024-section quesion excel insert
    // @Maulik@08042024-section quesion excel insert add condition of "!== false"
    public function excelUploadMainFormNew_old()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select an excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // Check file size and extension
        // @Maulik@17092024-uploadquestionexcel
        $ext = pathinfo($_FILES['question_excel_file']['name'], PATHINFO_EXTENSION);
        if ($_FILES['question_excel_file']['size'] <= 0 || $ext != 'xlsx') {
            $this->session->set_flashdata('error', 'Please upload a valid file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // Check for upload errors
        if ($_FILES['question_excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'File upload error. Please try again.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            // $highestColumn = $worksheet->getHighestColumn();

            $columns_array = array();
            for ($crow = 0; $crow <= 100; $crow++) {
                if ($worksheet->getCellByColumnAndRow($crow, 1)->getValue()):
                    $columns_array[] = $worksheet->getCellByColumnAndRow($crow, 1)->getValue();
                endif;
            }

            for ($row = 2; $row <= $highestRow; $row++) {
                $section_index = array_search('section_name', $columns_array) ?? '';
                $section_name = $section_index !== false ? $worksheet->getCellByColumnAndRow($section_index, $row)->getValue() : '';

                $question_name_index = array_search('question_name', $columns_array) ?? '';
                $question_name = $question_name_index !== false ? $worksheet->getCellByColumnAndRow($question_name_index, $row)->getValue() : '';

                $question_image_index = array_search('question_image', $columns_array) ?? '';
                $question_image = $question_image_index !== false ? $worksheet->getCellByColumnAndRow($question_image_index, $row)->getValue() : null;

                $answer_type_valid = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox", "Scoring", "Email", "Time", "Resource", "Material", "sku", "User", "QrCode", "Linked", "MultipleImage", "Shift", "Attachment", "Bluetooth", "SpecialBarcode", "DrillDown");
                $fvf_main_field_type_index = array_search('answer_type', $columns_array) ?? '';
                $fvf_main_field_type = $fvf_main_field_type_index !== false ? trim($worksheet->getCellByColumnAndRow($fvf_main_field_type_index, $row)->getValue()) : '';

                if (!in_array($fvf_main_field_type, $answer_type_valid)) {
                    // continue;
                    $this->session->set_flashdata('error', 'Invalid answer type detected.. Please select valid answer type.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                $question_options_index = array_search('question_options', $columns_array) ?? '';
                $question_options = $question_options_index !== false ? $worksheet->getCellByColumnAndRow($question_options_index, $row)->getValue() : '';

                $question_options_images_index = array_search('option_image', $columns_array) ?? '';
                $question_options_images = $question_options_images_index !== false ? $worksheet->getCellByColumnAndRow($question_options_images_index, $row)->getValue() : '';

                $question_info_index = array_search('question_info1', $columns_array) ?? '';
                $question_info = $question_info_index !== false ? $worksheet->getCellByColumnAndRow($question_info_index, $row)->getValue() : null;

                $question_info_2_index = array_search('question_info2', $columns_array) ?? '';
                $question_info_2 = $question_info_2_index !== false ? $worksheet->getCellByColumnAndRow($question_info_2_index, $row)->getValue() : null;

                $question_info_3_index = array_search('question_info3', $columns_array) ?? '';
                $question_info_3 = $question_info_3_index !== false ? $worksheet->getCellByColumnAndRow($question_info_3_index, $row)->getValue() : null;

                $question_info_4_index = array_search('question_info4', $columns_array) ?? '';
                $question_info_4 = $question_info_4_index !== false ? $worksheet->getCellByColumnAndRow($question_info_4_index, $row)->getValue() : null;

                $question_info_5_index = array_search('question_info5', $columns_array) ?? '';
                $question_info_5 = $question_info_5_index !== false ? $worksheet->getCellByColumnAndRow($question_info_5_index, $row)->getValue() : null;

                $is_hide_question_index = array_search('is_hide_question', $columns_array) ?? '';
                $is_hide_question = $is_hide_question_index !== false ? $worksheet->getCellByColumnAndRow($is_hide_question_index, $row)->getValue() : 0;

                $is_critical_point_mapping_index = array_search('critical_point_mapping', $columns_array) ?? '';
                $is_critical_point_mapping = $is_critical_point_mapping_index !== false ? $worksheet->getCellByColumnAndRow($is_critical_point_mapping_index, $row)->getValue() : null;

                $is_info_display_view_index = array_search('display_info_question', $columns_array) ?? '';
                $is_info_display_view = $is_info_display_view_index !== false ? $worksheet->getCellByColumnAndRow($is_info_display_view_index, $row)->getValue() : null;

                $image_attachment_index = array_search('image_attachment', $columns_array) ?? '';
                $image_attachment = $image_attachment_index !== false ? $worksheet->getCellByColumnAndRow($image_attachment_index, $row)->getValue() : null;

                $image_attachment_mandatory_index = array_search('image_attachment_mandatory', $columns_array) ?? '';
                $image_attachment_mandatory = $image_attachment_mandatory_index !== false ? $worksheet->getCellByColumnAndRow($image_attachment_mandatory_index, $row)->getValue() : null;

                $show_external_view_flag_index = array_search('show_external_view', $columns_array) ?? '';
                $show_external_view_flag = $show_external_view_flag_index !== false ? $worksheet->getCellByColumnAndRow($show_external_view_flag_index, $row)->getValue() : 0;

                $is_answer_remark_index = array_search('is_remark', $columns_array) ?? '';
                $is_answer_remark = $is_answer_remark_index !== false ? $worksheet->getCellByColumnAndRow($is_answer_remark_index, $row)->getValue() : 0;

                $is_number_value_index = array_search('is_number_value', $columns_array) ?? '';
                $is_number_value = $is_number_value_index !== false ? $worksheet->getCellByColumnAndRow($is_number_value_index, $row)->getValue() : null;

                $is_nc_flag_index = array_search('is_NC', $columns_array) ?? '';
                $is_nc_flag = $is_nc_flag_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_flag_index, $row)->getValue() : 0;

                $is_target_date_index = array_search('is_target_date', $columns_array) ?? '';
                $is_target_date = $is_target_date_index !== false ? $worksheet->getCellByColumnAndRow($is_target_date_index, $row)->getValue() : 0;

                $is_enable_color_flag_index = array_search('is_enable_color_flag', $columns_array) ?? '';
                $is_enable_color_flag = $is_enable_color_flag_index !== false ? $worksheet->getCellByColumnAndRow($is_enable_color_flag_index, $row)->getValue() : 0;

                $is_color_flag_index = array_search('is_color_flag', $columns_array) ?? '';
                $is_color_flag = $is_color_flag_index !== false ? $worksheet->getCellByColumnAndRow($is_color_flag_index, $row)->getValue() : 0;

                $is_na_index = array_search('Is_na', $columns_array) ?? '';
                $is_na = $is_na_index !== false ? $worksheet->getCellByColumnAndRow($is_na_index, $row)->getValue() : 0;

                //TO DO : checksheet controls implementation 
                $is_option_shuffle_index = array_search('is_option_shuffle', $columns_array) ?? '';
                $is_option_shuffle = $is_option_shuffle_index !== false ? $worksheet->getCellByColumnAndRow($is_option_shuffle_index, $row)->getValue() : 0;

                $is_submit_onselect_index = array_search('is_submit_onselect', $columns_array) ?? '';
                $is_submit_onselect = $is_submit_onselect_index !== false ? $worksheet->getCellByColumnAndRow($is_submit_onselect_index, $row)->getValue() : 0;

                $is_countermeasure_required_index = array_search('is_countermeasure_required', $columns_array) ?? '';
                $is_countermeasure_required = $is_countermeasure_required_index !== false ? $worksheet->getCellByColumnAndRow($is_countermeasure_required_index, $row)->getValue() : 0;

                $is_answer_remark_required_index = array_search('is_answer_remark_required', $columns_array) ?? '';
                $is_answer_remark_required = $is_answer_remark_required_index !== false ? $worksheet->getCellByColumnAndRow($is_answer_remark_required_index, $row)->getValue() : 0;

                $is_nc_hold_index = array_search('is_nc_hold', $columns_array) ?? '';
                $is_nc_hold = $is_nc_hold_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_hold_index, $row)->getValue() : 0;

                $is_improvement_index = array_search('is_improvement', $columns_array) ?? '';
                $is_improvement = $is_improvement_index !== false ? $worksheet->getCellByColumnAndRow($is_improvement_index, $row)->getValue() : 0;

                $is_rnc_index = array_search('is_rnc', $columns_array) ?? '';
                $is_rnc = $is_rnc_index !== false ? $worksheet->getCellByColumnAndRow($is_rnc_index, $row)->getValue() : 0;

                $is_task_completion_image_required_index = array_search('is_task_completion_image_required', $columns_array) ?? '';
                $is_task_completion_image_required = $is_task_completion_image_required_index !== false ? $worksheet->getCellByColumnAndRow($is_task_completion_image_required_index, $row)->getValue() : 0;

                $is_dynamic_completion_date_index = array_search('is_dynamic_completion_date', $columns_array) ?? '';
                $is_dynamic_completion_date = $is_dynamic_completion_date_index !== false ? $worksheet->getCellByColumnAndRow($is_dynamic_completion_date_index, $row)->getValue() : 0;

                $is_nc_label_first_index = array_search('is_nc_label_first', $columns_array) ?? '';
                $is_nc_label_first = $is_nc_label_first_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_label_first_index, $row)->getValue() : 0;

                $is_nc_label_second_index = array_search('is_nc_label_second', $columns_array) ?? '';
                $is_nc_label_second = $is_nc_label_second_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_label_second_index, $row)->getValue() : 0;

                $is_nc_label_third_index = array_search('is_nc_label_third', $columns_array) ?? '';
                $is_nc_label_third = $is_nc_label_third_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_label_third_index, $row)->getValue() : 0;

                $is_nc_label_fourth_index = array_search('is_nc_label_fourth', $columns_array) ?? '';
                $is_nc_label_fourth = $is_nc_label_fourth_index !== false ? $worksheet->getCellByColumnAndRow($is_nc_label_fourth_index, $row)->getValue() : 0;

                $is_energy_difference_report_index = array_search('is_energy_difference_report', $columns_array) ?? '';
                $is_energy_difference_report = $is_energy_difference_report_index !== false ? $worksheet->getCellByColumnAndRow($is_energy_difference_report_index, $row)->getValue() : 0;

                $radio_viewtype_index = array_search('radio_viewtype', $columns_array) ?? '';
                $radio_viewtype = $radio_viewtype_index !== false ? $worksheet->getCellByColumnAndRow($radio_viewtype_index, $row)->getValue() : 0;

                // @maulik@16092024 - ##uploadquestionexcel
                $number_min_range_index = array_search('number_min_range', $columns_array) ?? '';
                $number_min_range = $number_min_range_index !== false ? $worksheet->getCellByColumnAndRow($number_min_range_index, $row)->getValue() : 0.0000;

                $number_max_range_index = array_search('number_max_range', $columns_array) ?? '';
                $number_max_range = $number_max_range_index !== false ? $worksheet->getCellByColumnAndRow($number_max_range_index, $row)->getValue() : 0.0000;


                $is_remark_outrange_index = array_search('is_remark_outrange', $columns_array) ?? '';
                $is_remark_outrange = $is_remark_outrange_index !== false ? $worksheet->getCellByColumnAndRow($is_remark_outrange_index, $row)->getValue() : 0;

                $scoring_min_range_index = array_search('scoring_min_range', $columns_array) ?? '';
                $scoring_min_range = $scoring_min_range_index !== false ? $worksheet->getCellByColumnAndRow($scoring_min_range_index, $row)->getValue() : 0;

                $scoring_max_range_index = array_search('scoring_max_range', $columns_array) ?? '';
                $scoring_max_range = $scoring_max_range_index !== false ? $worksheet->getCellByColumnAndRow($scoring_max_range_index, $row)->getValue() : 0;

                $scoring_step_range_index = array_search('scoring_step_range', $columns_array) ?? '';
                $scoring_step_range = $scoring_step_range_index !== false ? $worksheet->getCellByColumnAndRow($scoring_step_range_index, $row)->getValue() : 0;

                $is_displayIn_QR_index = array_search('is_displayIn_QR', $columns_array) ?? '';
                $is_displayIn_QR = $is_displayIn_QR_index !== false ? $worksheet->getCellByColumnAndRow($is_displayIn_QR_index, $row)->getValue() : 0;

                $enable_attachment_index = array_search('enable_attachment', $columns_array) ?? '';
                $enable_attachment = $enable_attachment_index !== false ? $worksheet->getCellByColumnAndRow($enable_attachment_index, $row)->getValue() : 0;

                $multi_imageupload_limit_index = array_search('multi_imageupload_limit', $columns_array) ?? '';
                $multi_imageupload_limit = $multi_imageupload_limit_index !== false ? $worksheet->getCellByColumnAndRow($multi_imageupload_limit_index, $row)->getValue() : 0;

                $past_days_index = array_search('past_days', $columns_array) ?? '';
                $past_days = $past_days_index !== false ? $worksheet->getCellByColumnAndRow($past_days_index, $row)->getValue() : 0;

                $future_days_index = array_search('future_days', $columns_array) ?? '';
                $future_days = $future_days_index !== false ? $worksheet->getCellByColumnAndRow($future_days_index, $row)->getValue() : 0;

                $type_settings_index = array_search('type_settings', $columns_array) ?? '';
                $type_settings = $type_settings_index !== false ? $worksheet->getCellByColumnAndRow($type_settings_index, $row)->getValue() : 0;

                $question_user_index = array_search('question_user', $columns_array) ?? '';
                $question_user = $question_user_index !== false ? $worksheet->getCellByColumnAndRow($question_user_index, $row)->getValue() : "";

                $question_sku_index = array_search('question_sku', $columns_array) ?? '';
                $question_sku = $question_sku_index !== false ? $worksheet->getCellByColumnAndRow($question_sku_index, $row)->getValue() : "";

                $question_material_index = array_search('question_material', $columns_array) ?? '';
                $question_material = $question_material_index !== false ? $worksheet->getCellByColumnAndRow($question_material_index, $row)->getValue() : "";

                $question_resources_index = array_search('question_resources', $columns_array) ?? '';
                $question_resources = $question_resources_index !== false ? $worksheet->getCellByColumnAndRow($question_resources_index, $row)->getValue() : "";

                $special_barcode_module_id_index = array_search('special_barcode_module_id', $columns_array) ?? '';
                $special_barcode_module_id = $special_barcode_module_id_index !== false ? $worksheet->getCellByColumnAndRow($special_barcode_module_id_index, $row)->getValue() : 0;

                $special_barcode_checksheet_id_index = array_search('special_barcode_checksheet_id', $columns_array) ?? '';
                $special_barcode_checksheet_id = $special_barcode_checksheet_id_index !== false ? $worksheet->getCellByColumnAndRow($special_barcode_checksheet_id_index, $row)->getValue() : 0;

                $special_barcode_question_id_index = array_search('special_barcode_question_id', $columns_array) ?? '';
                $special_barcode_question_id = $special_barcode_question_id_index !== false ? $worksheet->getCellByColumnAndRow($special_barcode_question_id_index, $row)->getValue() : 0;

                $special_barcode_parameters_index = array_search('special_barcode_parameters', $columns_array) ?? '';
                $special_barcode_parameters = $special_barcode_parameters_index !== false ? $worksheet->getCellByColumnAndRow($special_barcode_parameters_index, $row)->getValue() : "";

                $is_qrcode_answer_index = array_search('is_qrcode_answer', $columns_array) ?? '';
                $is_qrcode_answer = $is_qrcode_answer_index !== false ? $worksheet->getCellByColumnAndRow($is_qrcode_answer_index, $row)->getValue() : 0;

                $is_qrcode_showalert_index = array_search('is_qrcode_showalert', $columns_array) ?? '';
                $is_qrcode_showalert = $is_qrcode_showalert_index !== false ? $worksheet->getCellByColumnAndRow($is_qrcode_showalert_index, $row)->getValue() : 0;

                $qrcode_type_index = array_search('qrcode_type', $columns_array) ?? '';
                $qrcode_type = $qrcode_type_index !== false ? $worksheet->getCellByColumnAndRow($qrcode_type_index, $row)->getValue() : "";

                $is_notok_flag_index = array_search('is_notok_flag', $columns_array) ?? '';
                $is_notok_flag = $is_notok_flag_index !== false ? $worksheet->getCellByColumnAndRow($is_notok_flag_index, $row)->getValue() : 0;

                $is_option_remark_required_index = array_search('is_option_remark_required', $columns_array) ?? '';
                $is_option_remark_required = $is_option_remark_required_index !== false ? $worksheet->getCellByColumnAndRow($is_option_remark_required_index, $row)->getValue() : 0;

                $displayIngreaterEqual_index = array_search('displayIngreaterEqual', $columns_array) ?? '';
                $displayIngreaterEqual = $displayIngreaterEqual_index !== false ? $worksheet->getCellByColumnAndRow($displayIngreaterEqual_index, $row)->getValue() : 0;

                $displayInlesserEqual_index = array_search('displayInlesserEqual', $columns_array) ?? '';
                $displayInlesserEqual = $displayInlesserEqual_index !== false ? $worksheet->getCellByColumnAndRow($displayInlesserEqual_index, $row)->getValue() : 0;

                $is_camera_only_index = array_search('is_camera_only', $columns_array) ?? '';
                $is_camera_only = $is_camera_only_index !== false ? $worksheet->getCellByColumnAndRow($is_camera_only_index, $row)->getValue() : 0;

                $is_autofill_answer_index = array_search('is_autofill_answer', $columns_array) ?? '';
                $is_autofill_answer = $is_autofill_answer_index !== false ? $worksheet->getCellByColumnAndRow($is_autofill_answer_index, $row)->getValue() : 0;

                $fvf_max_question_number_index = array_search('fvf_max_question_number', $columns_array) ?? '';
                $fvf_max_question_number = $fvf_max_question_number_index !== false ? $worksheet->getCellByColumnAndRow($fvf_max_question_number_index, $row)->getValue() : 0;

                $is_local_directory_index = array_search('is_local_directory', $columns_array) ?? '';
                $is_local_directory = $is_local_directory_index !== false ? $worksheet->getCellByColumnAndRow($is_local_directory_index, $row)->getValue() : 0;

                $local_directory_path_index = array_search('local_directory_path', $columns_array) ?? '';
                $local_directory_path = $local_directory_path_index !== false ? $worksheet->getCellByColumnAndRow($local_directory_path_index, $row)->getValue() : "";

                $number_value_label_index = array_search('number_value_label', $columns_array) ?? '';
                $number_value_label = $number_value_label_index !== false ? $worksheet->getCellByColumnAndRow($number_value_label_index, $row)->getValue() : "";

                $esg_answer_formula_index = array_search('esg_answer_formula', $columns_array) ?? '';
                $esg_answer_formula = $esg_answer_formula_index !== false ? $worksheet->getCellByColumnAndRow($esg_answer_formula_index, $row)->getValue() : "";



                // @maulik@16092024 - ##uploadquestionexcel- Answer types to be replaced by 'Textbox'
                $replace_answer_types = array("Resource", "Material", "sku", "QrBarCode", "Linked", "SpecialBarcode");
                if (in_array($fvf_main_field_type, $replace_answer_types)) {
                    // Replace the answer type with 'Textbox'
                    $fvf_main_field_type = "Textbox";
                    $type_settings = 1;
                }

                // end@maulik
                //"fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                $section_name = trim($section_name);
                $question_name = trim($question_name);
                if (!$section_name || !$question_name) {
                    continue;
                }

                // echo $section_name;exit;

                $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "fvf_section_name" => $section_name, "deleted_at" => "0000-00-00 00:00:00");
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_sections", $array_arg)[0] ?? "";
                $sectionID = $checkalready ? $checkalready->fvf_section_id : 0;

                if (!$checkalready) {
                    $insert_section = array(
                        "fvf_section_name" => $section_name ?? null,
                        "fvf_main_form_id" => $fvf_main_form_id,
                        "created_at" => CURRENT_DATETIME
                    );

                    $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $insert_section);
                }

                $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, array('order_sequence' => $sectionID));
                if ($question_image && $question_image != 'N/A') {
                    $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_image;
                    $question_image_ex = explode('.', $question_image);
                    if ($question_image_ex) {
                        $question_image = time() . bin2hex(random_bytes(4)) . "." . $question_image_ex[1];
                    }
                    $newPath = FCPATH . "/uploads/form_via_form/question_image/" . $question_image;
                    if (!copy($imagePath, $newPath)) {
                        $question_image = "";
                    }
                }



                //@kiran@06052024 - Bug: Prevent question creation if there are no options available for the Radio, Dropdown, or Checkbox answer types.
                if (in_array($fvf_main_field_type, ["Dropdown", "Radio", "Checkbox"])):
                    $qnOptions = array_filter(($question_options ? explode('##', $question_options) : []), function ($value) {
                        return $value !== '';
                    });
                    if (empty($qnOptions)):
                        continue; //SKIP question to be inserted
                    endif;
                endif;

                //To Do : update schecksheet control fields in database  
                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "fvf_main_field_name" => $question_name ?? null,
                    "fvf_main_field_image" => $question_image ?? null,
                    "fvf_main_field_info" => $question_info ?? null,
                    "fvf_main_field_info2" => $question_info_2 ?? null,
                    "fvf_main_field_info3" => $question_info_3 ?? null,
                    "fvf_main_field_info4" => $question_info_4 ?? null,
                    "fvf_main_field_info5" => $question_info_5 ?? null,
                    "fvf_main_field_type" => $fvf_main_field_type ?? 'Textbox',
                    "is_hide_question" => $is_hide_question ?? 0,
                    "is_critical_point_mapping" => $is_critical_point_mapping ? 1 : NULL,
                    "is_info_display_view" => $is_info_display_view ? 1 : NULL,
                    "image_attachment" => $image_attachment ? 1 : NULL,
                    "image_attachment_mandatory" => $image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag" => $show_external_view_flag ? 1 : 0,
                    "is_answer_remark" => $is_answer_remark ? 1 : 0,
                    "is_number_value" => $is_number_value ?? 0,
                    "is_nc_flag" => $is_nc_flag ? 1 : 0,
                    "is_targetdate_required" => $is_target_date ? 1 : 0,
                    "is_na" => $is_na ? 1 : 0,
                    "is_option_shuffle" => $is_option_shuffle ? 1 : 0,
                    "is_submit_onselect" => $is_submit_onselect ? 1 : 0,
                    "is_countermeasure_required" => $is_countermeasure_required ? 1 : 0,
                    "is_answer_remark_required" => $is_answer_remark_required ? 1 : 0,
                    "is_nc_hold" => $is_nc_hold ? 1 : 0,
                    "is_improvement" => $is_improvement ? 1 : 0,
                    "is_rnc" => $is_rnc ? 1 : 0,
                    "is_task_completion_image_required" => $is_task_completion_image_required ? 1 : 0,
                    "is_dynamic_completion_date" => $is_dynamic_completion_date ? 1 : 0,
                    "is_nc_label_first" => $is_nc_label_first ? 1 : 0,
                    "is_nc_label_second" => $is_nc_label_second ? 1 : 0,
                    "is_nc_label_third" => $is_nc_label_third ? 1 : 0,
                    "is_nc_label_fourth" => $is_nc_label_fourth ? 1 : 0,
                    "is_energy_difference_report" => $is_energy_difference_report ?? 0,
                    "radio_viewtype" => $radio_viewtype ? 1 : 0, //vipin@02May2023
                    // @maulik@16092024 - ##uploadquestionexcel
                    "number_min_range" => $number_min_range,
                    "number_max_range" => $number_max_range,
                    "is_remark_outrange" => $is_remark_outrange,
                    "scoring_min_range" => $scoring_min_range,
                    "scoring_max_range" => $scoring_max_range,
                    "scoring_step_range" => $scoring_step_range,
                    "is_displayIn_QR" => $is_displayIn_QR,
                    "enable_attachment" => $enable_attachment,
                    "multi_imageupload_limit" => $multi_imageupload_limit,
                    "past_days" => $past_days,
                    "future_days" => $future_days,
                    "type_settings" => $type_settings,
                    "question_user" => $question_user,
                    "question_sku" => $question_sku,
                    "question_material" => $question_material,
                    "question_resources" => $question_resources,
                    "special_barcode_module_id" => $special_barcode_module_id,
                    "special_barcode_checksheet_id" => $special_barcode_checksheet_id,
                    "special_barcode_question_id" => $special_barcode_question_id,
                    "special_barcode_parameters" => $special_barcode_parameters,
                    "is_qrcode_answer" => $is_qrcode_answer,
                    "is_qrcode_showalert" => $is_qrcode_showalert,
                    "qrcode_type" => $qrcode_type,
                    "displayIngreaterEqual" => $displayIngreaterEqual,
                    "displayInlesserEqual" => $displayInlesserEqual,
                    "is_camera_only" => $is_camera_only,
                    "is_autofill_answer" => $is_autofill_answer,
                    "fvf_max_question_number" => $fvf_max_question_number,
                    "is_local_directory" => $is_local_directory,
                    "local_directory_path" => $local_directory_path,
                    "number_value_label" => $number_value_label,
                    "esg_answer_formula" => $esg_answer_formula,

                    //end@maulik
                    // "is_hide_question" => 0, //@kiran@23032024
                    "created_at" => CURRENT_DATETIME
                );


                //@kiran@28072023
                $question_options_number = array_filter($question_options ? explode('##', $question_options) : []);
                if ($fvf_main_field_type == 'Number' && $question_options_number) {
                    $insert_question['number_min_range'] = $question_options_number[0];
                    $insert_question['number_max_range'] = $question_options_number[1];
                    //#vipin@01Feb2024
                    $insert_question['is_number_range'] = 1;
                }

                //@kiran@15032024-Scoring range
                if ($fvf_main_field_type == 'Scoring' && $question_options_number) {
                    $insert_question['scoring_min_range'] = $question_options_number[0];
                    $insert_question['scoring_max_range'] = $question_options_number[1];
                    $insert_question['scoring_step_range'] = $question_options_number[1];
                }

                $array_arg = array("fvf_section_id" => $sectionID, "fvf_main_field_name" => $question_name, "deleted_at" => "0000-00-00 00:00:00");
                // @Maulik 02-05-2024 Removed duplicate question insert check while bulk uploading
                // $questionAlready = $this->Sitefunction->fetchData("form_via_form_main_fields", $array_arg)[0] ?? "";
                // if ($questionAlready) {
                //     $questionID = $questionAlready->fvf_main_field_id;
                //     $questionID = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $insert_question);
                // } else {
                $questionID = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);
                // }

                $orderSequence = array(
                    "order_sequence" => $questionID
                );
                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $orderSequence);

                if (!in_array($fvf_main_field_type, array('Dropdown', 'Radio', 'Checkbox'))) {
                    continue;
                }

                //@kiran@24-5-2023 Code commented because of 0 not accepting
                //$question_options_ex = array_filter(explode('##',$question_options));

                //@kiran@24-5-23 Bug: The form question options do not accept the value 0 when uploading via the form question Excel file.
                $question_options_ex = array_filter(($question_options ? explode('##', $question_options) : []), function ($value) {
                    return $value !== '';
                });

                $question_options_images_ex = array_filter($question_options_images ? explode('##', $question_options_images) : []);

                //color 
                $is_color_flag_ex = array_filter(explode('##', $is_color_flag));

                $is_enable_color_flag_ex = array_filter(explode('##', $is_enable_color_flag));

                // @maulik@17092024 - ##uploadquestionexcel
                $is_notok_flag_ex = array_filter(explode('##', $is_notok_flag));
                $is_option_remark_required_ex = array_filter(explode('##', $is_option_remark_required));
                //end@maulik

                if (!$question_options_ex) {
                    continue;
                }

                foreach ($question_options_ex as $keyop => $value_op) {

                    if ($question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == "Radio") {
                        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_options_images_ex[$keyop];
                        $question_op_image_ex = explode('.', $question_options_images_ex[$keyop]);
                        if ($question_op_image_ex) {
                            $question_options_images_ex[$keyop] = time() . bin2hex(random_bytes(4)) . "." . $question_op_image_ex[1];
                        }
                        $newPath = FCPATH . "/uploads/form_via_form/option_image/" . $question_options_images_ex[$keyop];
                        if (!copy($imagePath, $newPath)) {
                            $question_options_images_ex[$keyop] = "";
                        }
                    }

                    $insert_option = array(
                        "fvf_main_field_option_name" => trim($value_op),
                        "fvf_main_field_type" => $fvf_main_field_type,
                        "fvf_main_field_id" => $questionID,
                        "is_notok_flag" => NULL,
                        "fvf_main_field_option_value" => NULL,
                        "fvf_main_field_option_image" => $question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == 'Radio' ? $question_options_images_ex[$keyop] : NULL,
                        "is_color_flag" => $is_color_flag_ex[$keyop] ? $is_color_flag_ex[$keyop] : '',
                        "enable_color_code_flag" => !empty($is_enable_color_flag_ex[$keyop]) ? '1' : '0',
                        // @maulik@17092024 - ##uploadquestionexcel
                        "is_notok_flag" => $is_notok_flag_ex[$keyop] ? $is_notok_flag_ex[$keyop] : '',
                        "is_option_remark_required" => $is_option_remark_required_ex[$keyop] ? $is_option_remark_required_ex[$keyop] : '',
                        // end@maulik
                        "created_at" => CURRENT_DATETIME
                    );

                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", array('fvf_main_field_id' => $questionID, 'fvf_main_field_type' => $fvf_main_field_type, 'fvf_main_field_option_name' => $fvf_main_field_option_name, 'deleted_at' => '0000-00-00 00:00:00'))[0] ?? "";
                    if ($check_question_option) {
                        continue;
                    }
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                }
            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    // @udit@20112024-new excel code added"

    public function excelUploadMainFormNew()
    {
        //  error_reporting(-1);
        //ini_set('display_errors', 1);

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        deny_npd_master_page($fvf_main_form_id, 'excel'); //@mitesh@05112026#NpdMasterPqcsLock
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select an excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // Check file size and extension
        // @Maulik@17092024-uploadquestionexcel
        $ext = pathinfo($_FILES['question_excel_file']['name'], PATHINFO_EXTENSION);
        if ($_FILES['question_excel_file']['size'] <= 0 || $ext != 'xlsx') {
            $this->session->set_flashdata('error', 'Please upload a valid file.');
            redirect($_SERVER['HTTP_REFERER']);
        }
        // Check for upload errors
        if ($_FILES['question_excel_file']['error'] !== UPLOAD_ERR_OK) {
            $this->session->set_flashdata('error', 'File upload error. Please try again.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        //$this->load->library("SpreadsheetLib");
        $spreadsheet = IOFactory::load($path);

        foreach ($spreadsheet->getWorksheetIterator() as $worksheet) {

            $highestRow = $worksheet->getHighestRow();
            $columns_array = array();

            // Iterate over the first 100 columns (assuming the columns are in row 1)
            for ($crow = 0; $crow < 100; $crow++) {
                // Convert the numeric column index to a letter (e.g., 0 = A, 1 = B, 2 = C, ...)
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($crow + 1);

                // Get the cell value from the first row (e.g., A1, B1, C1, ...)
                $cellValue = $worksheet->getCell($columnLetter . '1')->getValue();

                // If the cell has a value, add it to the columns array
                if ($cellValue) {
                    $columns_array[] = $cellValue;
                }
            }
            // @maulik@17022025 ## show error when empty file uploaded
            if (empty($columns_array)) {
                $this->session->set_flashdata('error', 'Invalid file.Please upload a valid file.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            // end@maulik
            for ($row = 2; $row <= $highestRow; $row++) {

                //@uditprajapati@18072025 enter universal tag ID in section & Questions
                $section_universal_tag_index = array_search('section_universal_tag', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($section_universal_tag_index + 1);
                $section_universal_tag = $section_universal_tag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';


                $section_index = array_search('section_name', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($section_index + 1);
                $section_name = $section_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';


                $question_name_index = array_search('question_name', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_name_index + 1);
                $question_name = $question_name_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';

                //@uditprajapati@18072025 enter universal tag ID in section & Questions
                $question_universal_tag_index = array_search('question_universal_tag', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_universal_tag_index + 1);
                $question_universal_tag = $question_universal_tag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';



                $question_image_index = array_search('question_image', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_image_index + 1);
                $question_image = $question_image_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;


                $answer_type_valid = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox", "Scoring", "Email", "Time", "Resource", "Material", "sku", "User", "QrCode", "Linked", "MultipleImage", "Shift", "Attachment", "Bluetooth", "SpecialBarcode", "DrillDown");
                $fvf_main_field_type_index = array_search('answer_type', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($fvf_main_field_type_index + 1);
                $fvf_main_field_type = $fvf_main_field_type_index !== false ? trim($worksheet->getCell($columnLetter . $row)->getValue()) : '';
                if (!in_array($fvf_main_field_type, $answer_type_valid)) {
                    $this->session->set_flashdata('error', 'Invalid answer type detected.. Please select valid answer type.');
                    redirect($_SERVER['HTTP_REFERER']);
                }
                $question_options_index = array_search('question_options', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_options_index + 1);
                $question_options = $question_options_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';

                $view_as_button_index = array_search('view_as_button', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($view_as_button_index + 1);
                $view_as_button = $question_options_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';


                $question_options_images_index = array_search('option_image', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_options_images_index + 1);
                $question_options_images = $question_options_images_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';

                $question_info_index = array_search('question_info1', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_index + 1);
                $question_info = $question_info_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $question_info_2_index = array_search('question_info2', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_2_index + 1);
                $question_info_2 = $question_info_2_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $question_info_3_index = array_search('question_info3', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_3_index + 1);
                $question_info_3 = $question_info_3_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $question_info_4_index = array_search('question_info4', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_4_index + 1);
                $question_info_4 = $question_info_4_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $question_info_5_index = array_search('question_info5', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_5_index + 1);
                $question_info_5 = $question_info_5_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $is_hide_question_index = array_search('is_hide_question', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_hide_question_index + 1);
                $is_hide_question = $is_hide_question_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_critical_point_mapping_index = array_search('critical_point_mapping', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_critical_point_mapping_index + 1);
                $is_critical_point_mapping = $is_critical_point_mapping_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $is_info_display_view_index = array_search('display_info_question', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_info_display_view_index + 1);
                $is_info_display_view = $is_info_display_view_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $image_attachment_index = array_search('image_attachment', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($image_attachment_index + 1);
                $image_attachment = $image_attachment_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $image_attachment_mandatory_index = array_search('image_attachment_mandatory', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($image_attachment_mandatory_index + 1);
                $image_attachment_mandatory = $image_attachment_mandatory_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $show_external_view_flag_index = array_search('show_external_view', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($show_external_view_flag_index + 1);
                $show_external_view_flag = $show_external_view_flag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_answer_remark_index = array_search('is_remark', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_answer_remark_index + 1);
                $is_answer_remark = $is_answer_remark_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_number_value_index = array_search('is_number_value', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_number_value_index + 1);
                $is_number_value = $is_number_value_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : null;

                $is_nc_flag_index = array_search('is_NC', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_flag_index + 1);
                $is_nc_flag = $is_nc_flag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_target_date_index = array_search('is_target_date', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_target_date_index + 1);
                $is_target_date = $is_target_date_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_enable_color_flag_index = array_search('is_enable_color_flag', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_enable_color_flag_index + 1);
                $is_enable_color_flag = $is_enable_color_flag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_color_flag_index = array_search('is_color_flag', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_color_flag_index + 1);
                $is_color_flag = $is_color_flag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;


                $is_na_index = array_search('Is_na', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_na_index + 1);
                $is_na = $is_na_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;


                //TO DO : checksheet controls implementation 
                $is_option_shuffle_index = array_search('is_option_shuffle', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_option_shuffle_index + 1);
                $is_option_shuffle = $is_option_shuffle_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_submit_onselect_index = array_search('is_submit_onselect', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_submit_onselect_index + 1);
                $is_submit_onselect = $is_submit_onselect_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_countermeasure_required_index = array_search('is_countermeasure_required', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_countermeasure_required_index + 1);
                $is_countermeasure_required = $is_countermeasure_required_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_answer_remark_required_index = array_search('is_answer_remark_required', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_answer_remark_required_index + 1);
                $is_answer_remark_required = $is_answer_remark_required_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_nc_hold_index = array_search('is_nc_hold', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_hold_index + 1);
                $is_nc_hold = $is_nc_hold_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_improvement_index = array_search('is_improvement', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_improvement_index + 1);
                $is_improvement = $is_improvement_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_rnc_index = array_search('is_rnc', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_rnc_index + 1);
                $is_rnc = $is_rnc_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_task_completion_image_required_index = array_search('is_task_completion_image_required', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_task_completion_image_required_index + 1);
                $is_task_completion_image_required = $is_task_completion_image_required_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_dynamic_completion_date_index = array_search('is_dynamic_completion_date', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_dynamic_completion_date_index + 1);
                $is_dynamic_completion_date = $is_dynamic_completion_date_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_nc_label_first_index = array_search('is_nc_label_first', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_label_first_index + 1);
                $is_nc_label_first = $is_nc_label_first_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_nc_label_second_index = array_search('is_nc_label_second', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_label_second_index + 1);
                $is_nc_label_second = $is_nc_label_second_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_nc_label_third_index = array_search('is_nc_label_third', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_label_third_index + 1);
                $is_nc_label_third = $is_nc_label_third_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_nc_label_fourth_index = array_search('is_nc_label_fourth', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_nc_label_fourth_index + 1);
                $is_nc_label_fourth = $is_nc_label_fourth_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_energy_difference_report_index = array_search('is_energy_difference_report', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_energy_difference_report_index + 1);
                $is_energy_difference_report = $is_energy_difference_report_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                // $radio_viewtype_index = array_search('view_as_button', $columns_array) ?? '';
                // $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($radio_viewtype_index + 1);
                // $radio_viewtype = $radio_viewtype_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                // @maulik@16092024 - ##uploadquestionexcel
                $number_min_range_index = array_search('number_min_range', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($number_min_range_index + 1);
                $number_min_range = $number_min_range_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0.0000;

                $number_max_range_index = array_search('number_max_range', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($number_max_range_index + 1);
                $number_max_range = $number_max_range_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0.0000;


                $is_remark_outrange_index = array_search('is_remark_outrange', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_remark_outrange_index + 1);
                $is_remark_outrange = $is_remark_outrange_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $is_remark_outrange = $is_remark_outrange ? $is_remark_outrange : 0;
                $scoring_min_range_index = array_search('scoring_min_range', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($scoring_min_range_index + 1);
                $scoring_min_range = $scoring_min_range_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $scoring_max_range_index = array_search('scoring_max_range', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($scoring_max_range_index + 1);
                $scoring_max_range = $scoring_max_range_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $scoring_step_range_index = array_search('scoring_step_range', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($scoring_step_range_index + 1);
                $scoring_step_range = $scoring_step_range_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_displayIn_QR_index = array_search('is_displayIn_QR', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_displayIn_QR_index + 1);
                $is_displayIn_QR = $is_displayIn_QR_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $enable_attachment_index = array_search('enable_attachment', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($enable_attachment_index + 1);
                $enable_attachment = $enable_attachment_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $multi_imageupload_limit_index = array_search('multi_imageupload_limit', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($multi_imageupload_limit_index + 1);
                $multi_imageupload_limit = $multi_imageupload_limit_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $multi_imageupload_limit = $multi_imageupload_limit ? $multi_imageupload_limit : 0;

                $past_days_index = array_search('past_days', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($past_days_index + 1);
                $past_days = $past_days_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $past_days = $past_days ? $past_days : 0;


                $future_days_index = array_search('future_days', $columns_array) ?? '';

                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($future_days_index + 1);
                $future_days = $future_days_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $future_days = $future_days ? $future_days : 0;

                $type_settings_index = array_search('type_settings', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($type_settings_index + 1);
                $type_settings = $type_settings_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $type_settings = $type_settings ? $type_settings : 0;

                $question_user_index = array_search('question_user', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_user_index + 1);
                $question_user = $question_user_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $question_sku_index = array_search('question_sku', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_sku_index + 1);
                $question_sku = $question_sku_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $question_material_index = array_search('question_material', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_material_index + 1);
                $question_material = $question_material_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $question_resources_index = array_search('question_resources', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_resources_index + 1);
                $question_resources = $question_resources_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $special_barcode_module_id_index = array_search('special_barcode_module_id', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($special_barcode_module_id_index + 1);
                $special_barcode_module_id = $special_barcode_module_id_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $special_barcode_checksheet_id_index = array_search('special_barcode_checksheet_id', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($special_barcode_checksheet_id_index + 1);
                $special_barcode_checksheet_id = $special_barcode_checksheet_id_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $special_barcode_question_id_index = array_search('special_barcode_question_id', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($special_barcode_question_id_index + 1);
                $special_barcode_question_id = $special_barcode_question_id_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $special_barcode_parameters_index = array_search('special_barcode_parameters', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($special_barcode_parameters_index + 1);
                $special_barcode_parameters = $special_barcode_parameters_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $is_qrcode_answer_index = array_search('is_qrcode_answer', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_qrcode_answer_index + 1);
                $is_qrcode_answer = $is_qrcode_answer_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_qrcode_showalert_index = array_search('is_qrcode_showalert', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_qrcode_showalert_index + 1);
                $is_qrcode_showalert = $is_qrcode_showalert_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $qrcode_type_index = array_search('qrcode_type', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($qrcode_type_index + 1);
                $qrcode_type = $qrcode_type_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $is_notok_flag_index = array_search('is_notok_flag', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_notok_flag_index + 1);
                $is_notok_flag = $is_notok_flag_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_option_remark_required_index = array_search('is_option_remark_required', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_option_remark_required_index + 1);
                $is_option_remark_required = $is_option_remark_required_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $displayIngreaterEqual_index = array_search('displayIngreaterEqual', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($displayIngreaterEqual_index + 1);
                $displayIngreaterEqual = $displayIngreaterEqual_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $displayIngreaterEqual = $displayIngreaterEqual ? $displayIngreaterEqual : 0;

                $displayInlesserEqual_index = array_search('displayInlesserEqual', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($displayInlesserEqual_index + 1);
                $displayInlesserEqual = $displayInlesserEqual_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $displayInlesserEqual = $displayInlesserEqual ? $displayInlesserEqual : 0;

                $is_camera_only_index = array_search('is_camera_only', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_camera_only_index + 1);
                $is_camera_only = $is_camera_only_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $is_camera_only = $is_camera_only ? $is_camera_only : 0;

                $is_autofill_answer_index = array_search('is_autofill_answer', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_autofill_answer_index + 1);
                $is_autofill_answer = $is_autofill_answer_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;
                $is_autofill_answer = $is_autofill_answer ? $is_autofill_answer : 0;


                $fvf_max_question_number_index = array_search('fvf_max_question_number', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($fvf_max_question_number_index + 1);
                $fvf_max_question_number = $fvf_max_question_number_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $is_local_directory_index = array_search('is_local_directory', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($is_local_directory_index + 1);
                $is_local_directory = $is_local_directory_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : 0;

                $local_directory_path_index = array_search('local_directory_path', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($local_directory_path_index + 1);
                $local_directory_path = $local_directory_path_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                $number_value_label_index = array_search('number_value_label', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($number_value_label_index + 1);
                $number_value_label = $number_value_label_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";

                // @maulik@07012025 ## - question_info_display
                $question_info_display_index = array_search('question_info_display', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_info_display_index + 1);
                $question_info_display = $question_info_display_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : "";
                $question_info_display = $question_info_display ? $question_info_display : 0;
                // end

                //@kiran@25082025 - Bug : QA server : Check Sheet bulk Upload : Column for - Option Value & View As button are not getting update through bulk upload.
                $question_option_value_index = array_search('options_value', $columns_array) ?? '';
                $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($question_option_value_index + 1);
                $question_option_values = $question_option_value_index !== false ? $worksheet->getCell($columnLetter . $row)->getValue() : '';
                //end@kiran@25082025

                // @maulik@16092024 - ##uploadquestionexcel- Answer types to be replaced by 'Textbox'
                $replace_answer_types = array("Resource", "Material", "sku", "QrBarCode", "Linked", "SpecialBarcode");
                if (in_array($fvf_main_field_type, $replace_answer_types)) {
                    // Replace the answer type with 'Textbox'
                    $fvf_main_field_type = "Textbox";
                    $type_settings = 1;
                }

                // end@maulik
                //"fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
                $section_name = trim($section_name);
                $question_name = trim($question_name);
                if (!$section_name || !$question_name) {
                    continue;
                }

                // echo $section_name;exit;

                $array_arg = array("fvf_main_form_id" => $fvf_main_form_id, "fvf_section_name" => $section_name, "deleted_at" => "0000-00-00 00:00:00");
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_sections", $array_arg)[0] ?? "";
                $sectionID = $checkalready ? $checkalready->fvf_section_id : 0;


                if (!$checkalready) {
                    $insert_section = array(
                        "fvf_section_name" => $section_name ?? null,
                        "fvf_main_form_id" => $fvf_main_form_id,
                        "created_at" => CURRENT_DATETIME,
                        "universal_tag_id" => $section_universal_tag !== '' ? $section_universal_tag : null //@uditprajapati@18072025 enter universal tag ID in section & Questions
                    );

                    $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $insert_section);
                }

                $datasection =  array('order_sequence' => $sectionID);

                if ($section_universal_tag) {
                    $datasection["universal_tag_id"] = $section_universal_tag !== '' ? $section_universal_tag : null; //@uditprajapati@18072025 enter universal tag ID in section & Questions
                }

                $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, $datasection);


                if ($question_image && $question_image != 'N/A') {
                    $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_image;
                    $question_image_ex = explode('.', $question_image);
                    if ($question_image_ex) {
                        $question_image = time() . bin2hex(random_bytes(4)) . "." . $question_image_ex[1];
                    }
                    $newPath = FCPATH . "/uploads/form_via_form/question_image/" . $question_image;
                    if (!copy($imagePath, $newPath)) {
                        $question_image = "";
                    }
                }



                //@kiran@06052024 - Bug: Prevent question creation if there are no options available for the Radio, Dropdown, or Checkbox answer types.
                if (in_array($fvf_main_field_type, ["Dropdown", "Radio", "Checkbox"])):
                    $qnOptions = array_filter(($question_options ? explode('##', $question_options) : []), function ($value) {
                        return $value !== '';
                    });
                    if (empty($qnOptions)):
                        continue; //SKIP question to be inserted
                    endif;
                endif;

                //To Do : update schecksheet control fields in database  
                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "fvf_main_field_name" => $question_name ?? null,
                    "fvf_main_field_image" => $question_image ?? null,
                    "fvf_main_field_info" => $question_info ?? null,
                    "fvf_main_field_info2" => $question_info_2 ?? null,
                    "fvf_main_field_info3" => $question_info_3 ?? null,
                    "fvf_main_field_info4" => $question_info_4 ?? null,
                    "fvf_main_field_info5" => $question_info_5 ?? null,
                    "fvf_main_field_type" => $fvf_main_field_type ?? 'Textbox',
                    "is_hide_question" => $is_hide_question ?? 0,
                    "is_critical_point_mapping" => $is_critical_point_mapping ? 1 : NULL,
                    "universal_tag_id" => $question_universal_tag, //@uditprajapati@18072025 enter universal tag ID in section & Questions
                    // "is_info_display_view" => $is_info_display_view ? 1 : NULL,
                    "image_attachment" => $image_attachment ? 1 : NULL,
                    "image_attachment_mandatory" => $image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag" => $show_external_view_flag ? 1 : 0,
                    "is_answer_remark" => $is_answer_remark ? 1 : 0,
                    "is_number_value" => $is_number_value ?? 0,
                    "is_nc_flag" => $is_nc_flag ? 1 : 0,
                    "is_targetdate_required" => $is_target_date ? 1 : 0,
                    "is_na" => $is_na ? 1 : 0,
                    "is_option_shuffle" => $is_option_shuffle ? 1 : 0,
                    "is_submit_onselect" => $is_submit_onselect ? 1 : 0,
                    "is_countermeasure_required" => $is_countermeasure_required ? 1 : 0,
                    "is_answer_remark_required" => $is_answer_remark_required ? 1 : 0,
                    "is_nc_hold" => $is_nc_hold ? 1 : 0,
                    "is_improvement" => $is_improvement ? 1 : 0,
                    "is_rnc" => $is_rnc ? 1 : 0,
                    "is_task_completion_image_required" => $is_task_completion_image_required ? 1 : 0,
                    "is_dynamic_completion_date" => $is_dynamic_completion_date ? 1 : 0,
                    "is_nc_label_first" => $is_nc_label_first ? 1 : 0,
                    "is_nc_label_second" => $is_nc_label_second ? 1 : 0,
                    "is_nc_label_third" => $is_nc_label_third ? 1 : 0,
                    "is_nc_label_fourth" => $is_nc_label_fourth ? 1 : 0,
                    "is_energy_difference_report" => $is_energy_difference_report ?? 0,
                    "radio_viewtype" =>  $view_as_button ? 1 : 0, //vipin@02May2023
                    // @maulik@16092024 - ##uploadquestionexcel
                    "number_min_range" => $number_min_range,
                    "number_max_range" => $number_max_range,
                    "is_remark_outrange" => $is_remark_outrange,
                    "scoring_min_range" => $scoring_min_range,
                    "scoring_max_range" => $scoring_max_range,
                    "scoring_step_range" => $scoring_step_range,
                    "is_displayIn_QR" => $is_displayIn_QR,
                    "enable_attachment" => $enable_attachment,
                    "multi_imageupload_limit" => $multi_imageupload_limit,
                    "past_days" => $past_days,
                    "future_days" => $future_days,
                    "type_settings" => $type_settings,
                    "question_user" => $question_user,
                    "question_sku" => $question_sku,
                    "question_material" => $question_material,
                    "question_resources" => $question_resources,
                    "special_barcode_module_id" => $special_barcode_module_id,
                    "special_barcode_checksheet_id" => $special_barcode_checksheet_id,
                    "special_barcode_question_id" => $special_barcode_question_id,
                    "special_barcode_parameters" => $special_barcode_parameters,
                    "is_qrcode_answer" => $is_qrcode_answer,
                    "is_qrcode_showalert" => $is_qrcode_showalert,
                    "qrcode_type" => $qrcode_type,
                    "displayIngreaterEqual" => $displayIngreaterEqual,
                    "displayInlesserEqual" => $displayInlesserEqual,
                    "is_camera_only" => $is_camera_only,
                    "is_autofill_answer" => $is_autofill_answer,
                    "fvf_max_question_number" => $fvf_max_question_number,
                    "is_local_directory" => $is_local_directory,
                    "local_directory_path" => $local_directory_path,
                    "number_value_label" => $number_value_label,
                    "esg_answer_formula" => $esg_answer_formula,
                    "is_info_display_view" => $question_info_display, // @maulik@07012025 - ## add is_info_display_view
                    //end@maulik
                    // "is_hide_question" => 0, //@kiran@23032024
                    "is_outrange_nc_enabled" => 0, //@kiran@25072025-Default off outrange NC flag
                    "created_at" => CURRENT_DATETIME
                );


                //@kiran@26082025 - code commented
                //@kiran@28072023
                // $question_options_number = array_filter($question_options ? explode('##', $question_options) : []);
                // if ($fvf_main_field_type == 'Number' && $question_options_number) {
                //     $insert_question['number_min_range'] = $question_options_number[0];
                //     $insert_question['number_max_range'] = $question_options_number[1];
                //     //#vipin@01Feb2024
                //     $insert_question['is_number_range'] = 1;
                // }

                // //@kiran@15032024-Scoring range
                // if ($fvf_main_field_type == 'Scoring' && $question_options_number) {
                //     $insert_question['scoring_min_range'] = $question_options_number[0];
                //     $insert_question['scoring_max_range'] = $question_options_number[1];
                //     $insert_question['scoring_step_range'] = $question_options_number[1];
                // }
                //end@kiran

                //@kiran@26082025 - new code added for is number range
                if($insert_question['fvf_main_field_type'] == 'Number' && $insert_question['number_max_range']){
                    $insert_question['is_number_range'] = 1;
                }
                //end@kiran

                $array_arg = array("fvf_section_id" => $sectionID, "fvf_main_field_name" => $question_name, "deleted_at" => "0000-00-00 00:00:00");
                // @Maulik 02-05-2024 Removed duplicate question insert check while bulk uploading

                //@udit 06/02/2025 questionid changes
                $questionAlready = $this->Sitefunction->fetchData("form_via_form_main_fields", $array_arg)[0] ?? "";
                if ($questionAlready) {
                    $questionID = $questionAlready->fvf_main_field_id;
                    $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $insert_question);
                } else {

                    $questionID = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insert_question);
                }



                $orderSequence = array(
                    "order_sequence" => $questionID
                );
                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionID, $orderSequence);

                if (!in_array($fvf_main_field_type, array('Dropdown', 'Radio', 'Checkbox'))) {
                    continue;
                }

                //@kiran@24-5-2023 Code commented because of 0 not accepting
                //$question_options_ex = array_filter(explode('##',$question_options));

                //@kiran@24-5-23 Bug: The form question options do not accept the value 0 when uploading via the form question Excel file.
                $question_options_ex = array_filter(($question_options ? explode('##', $question_options) : []), function ($value) {
                    return $value !== '';
                });

                $question_options_images_ex = array_filter($question_options_images ? explode('##', $question_options_images) : []);

                //@kiran@26082025
                $question_option_value_ex = array_filter($question_option_values ? explode('##', $question_option_values) : []);
                //end@kiran

                //color
                $is_color_flag_ex = [];
                if ($is_color_flag) {
                    $is_color_flag_ex = array_filter($is_color_flag ? explode('##', $is_color_flag) : []);
                }

                $is_enable_color_flag_ex = [];

                if ($is_enable_color_flag) {
                    $is_enable_color_flag_ex = is_string($is_enable_color_flag) ? array_filter(explode('##', $is_enable_color_flag)) : [];
                }
                // @maulik@17092024 - ##uploadquestionexcel

                $is_notok_flag_ex = [];
                if ($is_notok_flag) {
                    $is_notok_flag_ex = is_string($is_notok_flag) ? array_filter(explode('##', $is_notok_flag)) : [];
                }
                $is_option_remark_required_ex = [];
                if ($is_option_remark_required) {
                    $is_option_remark_required_ex = is_string($is_option_remark_required) ? array_filter(explode('##', $is_option_remark_required)) : [];
                    //end@maulik
                }

                if (!$question_options_ex) {
                    continue;
                }

                foreach ($question_options_ex as $keyop => $value_op) {

                    if ($question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == "Radio") {
                        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_options_images_ex[$keyop];
                        $question_op_image_ex = explode('.', $question_options_images_ex[$keyop]);
                        if ($question_op_image_ex) {
                            $question_options_images_ex[$keyop] = time() . bin2hex(random_bytes(4)) . "." . $question_op_image_ex[1];
                        }
                        $newPath = FCPATH . "/uploads/form_via_form/option_image/" . $question_options_images_ex[$keyop];
                        if (!copy($imagePath, $newPath)) {
                            $question_options_images_ex[$keyop] = "";
                        }
                    }

                    $insert_option = array(
                        "fvf_main_field_option_name" => trim($value_op),
                        "fvf_main_field_type" => $fvf_main_field_type,
                        "fvf_main_field_id" => $questionID,
                        "is_notok_flag" => NULL,
                        "fvf_main_field_option_value" => isset($question_option_value_ex[$keyop]) ? $question_option_value_ex[$keyop] : NULL, //@kiran@25082025
                        "fvf_main_field_option_image" => $question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == 'Radio' ? $question_options_images_ex[$keyop] : NULL,
                        "is_color_flag" => !empty($is_color_flag_ex) && $is_color_flag_ex[$keyop] ? $is_color_flag_ex[$keyop] : '',
                        "enable_color_code_flag" => !empty($is_enable_color_flag_ex[$keyop]) ? '1' : '0',
                        // @maulik@17092024 - ##uploadquestionexcel
                        "is_notok_flag" => $is_notok_flag_ex[$keyop] ? $is_notok_flag_ex[$keyop] : '',
                        "is_option_remark_required" => $is_option_remark_required_ex[$keyop] ? $is_option_remark_required_ex[$keyop] : '',
                        // end@maulik
                        "created_at" => CURRENT_DATETIME
                    );
                    
                    $check_question_option = $this->Sitefunction->fetchData("form_via_form_main_field_options", array('fvf_main_field_id' => $questionID, 'fvf_main_field_type' => $fvf_main_field_type, 'fvf_main_field_option_name' => $fvf_main_field_option_name, 'deleted_at' => '0000-00-00 00:00:00'))[0] ?? "";
                    if ($check_question_option) {
                        continue;
                    }
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                }
            }
        }

        $this->session->set_flashdata('success', 'Excel Imported Successfully');
        redirect($_SERVER['HTTP_REFERER']);
    }

    // A bad BIFF file makes the Xls reader emit one warning per byte and fills the disk.
    private function suppressCorruptXlsReaderWarnings()
    {
        $previous = set_error_handler(function ($severity, $message, $file, $line) use (&$previous) {
            if (is_string($file) && strpos($file, 'PhpSpreadsheet/Reader/Xls.php') !== false) {
                return true;
            }
            if (is_callable($previous)) {
                return $previous($severity, $message, $file, $line);
            }
            return false;
        });
    }

    // Empty upload still sets $_FILES name to "" and tmp_name to "". Do not pass that path to the reader.
    private function pqcsExcelUploadFailureMessage($fileKey)
    {
        if (!isset($_FILES[$fileKey]['error'])) {
            return 'Please select excel file.';
        }

        $error = (int) $_FILES[$fileKey]['error'];
        $tmpName = isset($_FILES[$fileKey]['tmp_name']) ? (string) $_FILES[$fileKey]['tmp_name'] : '';
        if ($error === UPLOAD_ERR_OK && $tmpName !== '' && is_uploaded_file($tmpName)) {
            return '';
        }
        if ($error === UPLOAD_ERR_INI_SIZE || $error === UPLOAD_ERR_FORM_SIZE) {
            return 'Excel file is too large to upload.';
        }
        if ($error === UPLOAD_ERR_NO_TMP_DIR || $error === UPLOAD_ERR_CANT_WRITE) {
            return 'Excel file could not be saved. Please try again.';
        }
        if ($error === UPLOAD_ERR_PARTIAL) {
            return 'Excel file upload was interrupted. Please try again.';
        }
        return 'Please select excel file.';
    }

    // @gunjan@25072024- function to identify merged cell in excel"
    public function isAnyCellMerged($worksheet, $startCell, $endCell, $path, $sheet_name)
    {
        // $this->load->library("SpreadsheetLib");

        //$sheet_name = 'PQCS_1';
        $object = IOFactory::load($path);
        //$worksheet = $object->getActiveSheet();
        $worksheet = $object->getSheetByName($sheet_name);

        // Iterate over each cell in the given range
        for ($col = Coordinate::columnIndexFromString($startCell[0]); $col <= Coordinate::columnIndexFromString($endCell[0]); $col++) {
            for ($row = substr($startCell, 1); $row <= substr($endCell, 1); $row++) {
                // Get the column letter corresponding to the index
                $columnLetter = Coordinate::stringFromColumnIndex($col);
                $cellAddress = $columnLetter . $row;

                // Fetch the cell using getCell()
                $cell = $worksheet->getCell($cellAddress);

                // Check if the cell is part of a merged range
                foreach ($worksheet->getMergeCells() as $mergeRange) {
                    if ($cell->isInRange($mergeRange)) {
                        return true;
                    }
                }
            }
        }
        return false;
    }

    public function excelUploadMainFormNewPQCS()
    {
        try
        {
            $fvf_main_form_id = $this->input->post("fvf_main_form_id");
            $fvf_main_form_name = $this->input->post("fvf_main_form_name");
            if (is_npd_master_page_blocked($fvf_main_form_id, 'excel')) { //@mitesh@05112026#NpdMasterPqcsLock
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Excel upload is not available for NPD Master.', site_url('admin/formviaform/gui/flow'));
            }

            //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
            $uploadErrorMessage = $this->pqcsExcelUploadFailureMessage('question_excel_file');
            if ($uploadErrorMessage !== '') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, $uploadErrorMessage);
            }

            // Get linked form id against main form id
            $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "' ORDER BY fvf_main_form_id DESC LIMIT 1) ")->result();
            $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

            if(!$linkedFormID)
            {
                // $this->session->set_flashdata('error', 'Please upload information form questions using standard excel upload'); //echo "last555";
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Please upload information form questions using standard excel upload';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            // Check entry in audit table for linked form
            $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at='0000-00-00 00:00:00' AND fvf_main_form_id='" . $linkedFormID . "'")->num_rows(); //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition

            // uploaded File name
            $path = $_FILES["question_excel_file"]["tmp_name"];

            // ini_set('display_errors', '1');
            // ini_set('display_startup_errors', '1');
            // error_reporting(E_ALL);
            // $this->load->library("SpreadsheetLib");

            $sheet_name = 'PQCS_1';
            $object = IOFactory::load($path);
            //$worksheet = $object->getActiveSheet();
            $worksheet = $object->getSheetByName($sheet_name);

            if(!$worksheet)
            {
                // $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Sheet ' . $sheet_name . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            // //@mitesh@04022026#PFD_validation_pqcs1
            // $imageFound = false;
            // foreach ($worksheet->getDrawingCollection() as $drawing) {
            //     $drawingCell = $drawing->getCoordinates(); // e.g. B10
                
            //     if ($this->cellInFixedRange($drawingCell, 'A7', 'F26')) {
            //         $imageFound = true;
            //         break;
            //     }
            // }

            // if (!$imageFound) {
            //      $this->session->set_flashdata('error', 'PFD is missing in the Excel file.');
            //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            //     exit;
            // }
            // //end@mitesh@04022026#PFD_validation_pqcs1

            //@mitesh@20012026#PQCS_Material_Vendor_validation
            $this->validatePQCSMaterialVendor($worksheet,$fvf_main_form_id,$fvf_main_form_name);

            if (!$object->sheetNameExists($sheet_name)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                // $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Sheet ' . $sheet_name . ' not found in the Excel file.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //@mitesh@16092026#PQCSMergeStopColumn - use data column so empty styled columns (e.g. V) do not break A:U Legends separator detection
            $highestColumn = $worksheet->getHighestDataColumn() ?: $worksheet->getHighestColumn(); // Last column with data

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $columnLetter = Coordinate::stringFromColumnIndex($col);
                $cellAddress = $columnLetter . '1'; // Assuming we're checking the first row

                $cellValue = $worksheet->getCell($cellAddress)->getValue();
                if (!empty($cellValue)) {
                    $first_filled_column = $columnLetter;
                    break;
                }
            }
            //end

            // validation to check first cell must be A and it should not be blank
            //if($worksheet->getCell($first_filled_column.'1')->getValue()=='' || $first_filled_column!='A' )
            if ($worksheet->getCell('A1')->getValue() == '' || $first_filled_column != 'A') {
                // $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Sheet must be start with A1 column and it cannot be blank and cannot be merged';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='A' || $highestColumn!='T')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to S'); 
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
            // }

            // Define the range to check for merged cells (A1 to F3)
            $startCell = 'A1';
            $endCell = 'F3';

            if ($this->isAnyCellMerged($worksheet, $startCell, $endCell, $path, $sheet_name)) {
                // $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'There is a merged cell within the range ' . $startCell . ':' . $endCell;
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //@gunjan@06082025 - Added validation for Modle,Part Name, Part No, Class, Rev No, Source, Critical Grade, Rev Date, Location 
            $modelValue = $worksheet->getCell('B1')->getValue();
            if (empty($modelValue)) {
                // Handle error: B1 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row B1 cannot be blank in column B for Model.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row B1 cannot be blank in column B for Model.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $partName = $worksheet->getCell('B2')->getValue();
            if (empty($partName)) {
                // Handle error: B2 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row B2 cannot be blank in column B for Part Name.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row B2 cannot be blank in column B for Part Name.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $partNo = $worksheet->getCell('B3')->getValue();
            if (empty($partNo)) {
                // Handle error: B3 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row B3 cannot be blank in column B for Part No.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row B3 cannot be blank in column B for Part No.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $class = $worksheet->getCell('D1')->getValue();
            if (empty($class)) {
                // Handle error: D1 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row D1 cannot be blank in column D for Class.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row D1 cannot be blank in column D for Class.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $revNo = $worksheet->getCell('D2')->getValue();
            if (empty($revNo)) {
                // Handle error: D2 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row D2 cannot be blank in column D for Revision No.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;
                
                $errorMessage = 'Error: Row D2 cannot be blank in column D for Revision No.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $source = $worksheet->getCell('D3')->getValue();
            if (empty($source)) {
                // Handle error: D3 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row D3 cannot be blank in column D for Source');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row D3 cannot be blank in column D for Source';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $criticalGrade = $worksheet->getCell('F1')->getValue();
            if (empty($criticalGrade)) {
                // Handle error: F1 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row F1 cannot be blank in column F for Critical grade');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row F1 cannot be blank in column F for Critical grade';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $revDate = $worksheet->getCell('F2')->getValue();
            if (empty($revDate)) {
                // Handle error: F2 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row F2 cannot be blank in column F for Rev Date');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row F2 cannot be blank in column F for Rev Date';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $location = $worksheet->getCell('F3')->getValue();
            if (empty($location)) {
                // Handle error: F3 colunm is blank
                // $this->session->set_flashdata('error', 'Error: Row F3 cannot be blank in column F for Location');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row F3 cannot be blank in column F for Location';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            //@gunjan@06082025 - end

            $cellValue = $worksheet->getCell('F2')->getValue();
            if (!empty($cellValue) && !is_numeric($cellValue)) {
                // Handle error: Not a valid date in column F
                // $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Row F2 does not contain a valid date in column F.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $cellValue1 = $worksheet->getCell('P4')->getValue();
            if (!empty($cellValue1) && !is_numeric($cellValue1)) {
                // Handle error: Not a valid date in column F
                // $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Cell P4 does not contain a valid date in column P.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //Validation to check Revision history Serial no 
            $revisionSerialNo = $worksheet->getCell('G7')->getValue();
            if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
                // Handle error: Not a valid date in column F
                // $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //Validation to check Part Purchase Serial no 
            $partPurchaseSerialNo = $worksheet->getCell('K7')->getValue();
            if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
                // Handle error: Not a valid date in column F
                // $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            // Validation to check date column for revision history 
            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column I
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('G' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            // Start processing from row 7 in column I to check validation for revision history date
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column I in the current row
                $columnI_value = $worksheet->getCell('I' . $row)->getValue();
                $serialNo_value = $worksheet->getCell('G' . $row)->getValue();

                // Check if column G value is blank or null
                if (empty($serialNo_value)) {
                    break; // Exit the loop if column I value is blank
                }

                if ($columnI_value != '') {
                    if (!is_numeric($columnI_value)) {
                        // Handle error: Not a valid date in column I for revision history
                        // $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                        // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        // exit;

                        $errorMessage = 'Error: Revision History date not contain a valid date in column I.';
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }
                }
            }
            //@end

            // Define the range to check for merged cells (G6 to filled data) for Revision History 
            $revisionStartCell = 'G6';
            $revisionCell = $row - 1;
            $revisionEndCell = 'J' . $revisionCell;

            if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
                // $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            //@end 

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('K' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('K' . $row)->getValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'K' . $row;
                    $getCellNo = $row + '3';  // get complaint handling serial no cell
                    if ($worksheet->getCell('K' . $getCellNo)->getValue() != '1') {
                        // $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                        // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        // exit;

                        $errorMessage = 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.';
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    // validation to check complaint handling date
                    for ($row1 = $getCellNo; $row1 <= $highestRow; $row1++) {
                        // Get value of column I in the current row
                        $columnI_value = $worksheet->getCell('L' . $row1)->getValue();
                        $serialNo_value = $worksheet->getCell('K' . $row1)->getValue();

                        // Check if column G value is blank or null
                        if (empty($serialNo_value)) {
                            break; // Exit the loop if column I value is blank
                        }

                        // if (!is_numeric($columnI_value)) { 
                        //     // Handle error: Not a valid date in column I for revision history
                        //     $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.'); 
                        //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
                        // }

                        if ($columnI_value != '') {
                            if (!is_numeric($columnI_value)) {
                                // Handle error: Not a valid date in column I for revision history
                                // $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                                // exit;

                                $errorMessage = 'Error: Complaint History date not contain a valid date in column L.';
                                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                            }
                        }
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }

                //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
                if ($worksheet->getCell('K' . $row)->getValue() == 'COMPLAINT HANDLING') {
                    // $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                    // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    // exit;

                    $errorMessage = 'Error: One blank row is required before Complaint Handling.';
                    $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                }
                //@end

            }
            //@end

            // Define the range to check for merged cells (G6 to filled data) for Part Purchase
            $complaintCellNo = $getCellNo - 1;
            $complaintStartCell = 'K' . $complaintCellNo;
            $complaintCell = $row1 - 1;
            $complaintEndCell = 'M' . $complaintCell;

            if ($this->isAnyCellMerged($worksheet, $complaintStartCell, $complaintEndCell, $path, $sheet_name)) {
                // $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            //@end 

            // Define the range to check for merged cells (G6 to filled data) for Part Purchase
            $partPurchaseStartCell = 'K6';
            $partPurchaseCell = $row - 1;
            $partPurchaseEndCell = 'S' . $partPurchaseCell;

            if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
                // $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $sheet = $object->getActiveSheet();
            $hasHiddenRows = false;
            $hasHiddenColumns = false;

            // validation to Check hidden rows
            foreach ($sheet->getRowIterator() as $row) {
                $rowIndex = $row->getRowIndex();
                if ($sheet->getRowDimension($rowIndex)->getVisible() === false) {
                    $hasHiddenRows = true;
                    break;
                }
            }
            // Handle validation result
            if ($hasHiddenRows) {
                // $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                // exit;

                $errorMessage = 'Error: Excel file contains hidden rows or columns.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            //@end

            if ($getAuditCount <= '0') {
                $insert_section = array(
                    "module_id" => $this->module_id,
                    "user_id" => $this->user_id,
                    "fvf_main_form_id" => $linkedFormID,
                    "nc_id" => null,
                    "nc_audit_id" => null,
                    "approve_status" => '0',
                    "approval_type" => '0',
                    "approved_at" => '0000-00-00 00:00:00',
                    "approver_id" => '0',
                    "approver_remark" => '',
                    "site_id" => '0',
                    "plant_id" => '0',
                    "area_id" => '0',
                    "line_id" => '0',
                    "resource_id" => '0',
                    "resource_question" => null,
                    "subresource_id" => '0',
                    "subresource_question" => '',
                    "sku_question" => '',
                    "proxydate_question" => '',
                    "proxy_date" => CURRENT_DATETIME,
                    "sku_id" => '0',
                    "form_resource" => null,
                    "form_material" => null,
                    "fvf_qrcode_id" => null,
                    "auditor_signature" => '',
                    "fvf_schedule_id" => '0',
                    "fvf_schedule_interval_id" => null,
                    "is_draft_save" => '1',
                    "alarm_notification_id" => '0',
                    "alarm_type" => '',
                    "is_hide_inserted" => '0',
                    "audit_duration" => '00:00:00',
                    "form_unique_number" => '',
                    "created_at" => CURRENT_DATETIME,
                    "updated_at" => CURRENT_DATETIME, //@gunjan@20092024 - added current date in updated date column to resolve update date issue in pqcs1
                    "deleted_at" => '0000:00:00 00:00:00',
                    "open_url_status" => '0',
                    "mqtt_mould_status" => '0',
                    "nc_level_monitor_mail" => '0',
                    "is_secondary_audit" => '0',
                    "linked_mainaudit_id" => '0',
                    "platform_type" => '1' // @gunjan@24092024 - add platform_type = 1 for web
                );

                $auditID = $this->Sitefunction->insertData("form_via_form_main_audits", $insert_section);

                //Get Audit Id
                // $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID,"deleted_at"=>"0000-00-00 00:00:00"));
                // $auditID = $auditIDDetails['0']->fvf_main_audit_id;
                // Get Questions for PQCS in reference of linked form
                $linkedFormResult = $this->db->query("SELECT f.*, s.fvf_section_name,s.is_repeat_section
                                                        FROM form_via_form_main_fields f
                                                        JOIN form_via_form_main_forms m ON f.fvf_main_form_id = m.fvf_main_form_id
                                                        JOIN form_via_form_main_sections s ON f.fvf_section_id = s.fvf_section_id
                                                        WHERE m.linked_main_form = '" . $fvf_main_form_id . "' AND f.deleted_at='0000-00-00 00:00:00'")->result();
                // uploaded File name
                // $path = $_FILES["question_excel_file"]["tmp_name"];

                // $this->load->library("SpreadsheetLib");
                // $object = IOFactory::load($path);
                // //$worksheet = $object->getActiveSheet();
                // $worksheet = $object->getSheetByName('PQCS_1');

                $i = 1;
                $currentYearMonth = date('Y-m'); // Outputs: "2024-06" (assuming current date is June 2024)
                foreach ($linkedFormResult as $optKey => $values) {

                    //model audit answer
                    if ($i == 1) {
                        $answer = trim($worksheet->getCell('B1')->getValue()); //model audit answer
                    }
                    //class audit answer
                    else if ($i == 2) {
                        $answer = trim($worksheet->getCell('D1')->getValue()); //class audit answer
                    }
                    // criticalGrade audit answer
                    else if ($i == 3) {
                        $answer = trim($worksheet->getCell('F1')->getValue()); // criticalGrade audit answer
                    }
                    // partno audit answer
                    else if ($i == 4) {
                        $answer = trim($worksheet->getCell('B3')->getValue()); // partno audit answer
                    }
                    // part name audit answer
                    else if ($i == 5) {
                        $answer = trim($worksheet->getCell('B2')->getValue()); // part name audit answer
                    }
                    // source audit answer
                    else if ($i == 6) {
                        $answer = trim($worksheet->getCell('D3')->getValue()); // source audit answer
                    }
                    // location audit answer
                    else if ($i == 7) {
                        $answer = trim($worksheet->getCell('F3')->getValue()); // location audit answer
                    }
                    // revision no audit answer
                    else if ($i == 8) {
                        $answer = trim($worksheet->getCell('D2')->getValue()); // revision no audit answer
                    }
                    // revision date audit answer
                    else if ($i == 9) {
                        $excelDate = trim($worksheet->getCell('F2')->getValue());  // revision date audit answer
                        if (strpos($excelDate, '.') !== false) {
                            $answer = $excelDate;
                        } else {
                            if ($excelDate != '') {
                                $unixDate = ($excelDate - 25569) * 86400;
                                $answer = gmdate("d-m-Y", $unixDate);
                            } else {
                                $answer = '';
                            }
                        }
                        //  $typeIs = gettype($answer);
                        //  echo $typeIs;

                    }
                    // process flow diagram audit answer
                    else if ($i == 10) {
                        $answer = '';  // process flow diagram audit answer
                    }
                    // condition for PARTS PURCHASED FROM OUTSIDE VENDOR/ OFFLOADED PROCESS SUPPLIERS section
                    else if ($i >= 11 && $i <= 18) {
                        $j = 7;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 11) {
                                $sNo = 'K' . $j;
                                $rowname = 'L' . $j; //part no for raw materials
                            } else if ($i == 12) {
                                $sNo = 'K' . $j;
                                $rowname = 'M' . $j; //part name for raw materials
                            } else if ($i == 13) {
                                $sNo = 'K' . $j;
                                $rowname = 'N' . $j; //qty for raw materials
                            } else if ($i == 14) {
                                $sNo = 'K' . $j;
                                $rowname = 'O' . $j; //supplier for raw materials
                            } else if ($i == 15) {
                                $sNo = 'K' . $j;
                                $rowname = 'P' . $j; //location for raw materials
                            } else if ($i == 16) {
                                $sNo = 'K' . $j;
                                $rowname = 'Q' . $j; //raw material for raw materials
                            } else if ($i == 17) {
                                $sNo = 'K' . $j;
                                $rowname = 'R' . $j; //supplier rm source for raw materials
                            } else {
                                $sNo = 'K' . $j;
                                $rowname = 'S' . $j; //rm location for raw materials
                            }
                            $answer = trim($worksheet->getCell($rowname)->getValue());
                            $sNo = trim($worksheet->getCell($sNo)->getValue());

                            if ($i == 11 && !$sNo) //@mitesh@02062025#Prevent Red color text line having s No = "", Text is ** Only one blank row to maintain between Part purchased from outside vendor & Complaint handling
                            {
                                $answer = "";
                            }

                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                //     echo "<pre>";
                                // print_r($insert_answer);
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j++;
                        }
                    }
                    // condition for complaint handling section
                    else if ($i >= 19 && $i <= 22) {

                        $val = 7;
                        $nonEmptyValue = true;
                        while ($nonEmptyValue) {
                            if ($worksheet->getCell('K' . $val)->getValue() != '') {
                                $j1 = $val;
                                //$val++; 
                            } else {
                                $nonEmptyValue = false;
                                $j1 = $val;
                            }
                            $val++;
                        }
                        //echo $j1+3;die;

                        //$j1 = 22;
                        $j1 = $j1 + 3;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 19) {
                                $sNo = 'K' . $j1;
                                $rowname = 'L' . $j1; //date for complaint handling
                                $excelDate = trim($worksheet->getCell($rowname)->getValue()); // DATE: audit answer
                                if (strpos($excelDate, '.') !== false) {
                                    $answer = $excelDate;
                                } else {
                                    if ($excelDate != '' && $excelDate != 0) {
                                        $unixDate = (floatval($excelDate) - 25569) * 86400;
                                        $answer = gmdate("d-m-Y", $unixDate);
                                    } else {
                                        $answer = '';
                                    }
                                }
                            } else if ($i == 20) {
                                $sNo = 'K' . $j1;
                                $rowname = 'N' . $j1; //part name for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getValue());
                            } else if ($i == 21) {
                                $sNo = 'K' . $j1;
                                $rowname = 'P' . $j1; //problem for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getValue());
                            } else {
                                $sNo = 'K' . $j1;
                                $rowname = 'M' . $j1; //part no for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getValue());
                            }
                            //$answer = trim($worksheet->getCell($rowname)->getValue()); 
                            $sNo = trim($worksheet->getCell($sNo)->getValue());
                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                                //     echo "<pre>";
                                // print_r($insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j1++;
                        }
                    }
                    // condition for Revision History handling section
                    else if ($i >= 23 && $i <= 25) {
                        $j2 = 7;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 23) {
                                $sNo = 'G' . $j2;
                                $rowname = 'H' . $j2; //revision no for revision history
                                $answer = trim($worksheet->getCell($rowname)->getValue());
                            } else if ($i == 24) {
                                $sNo = 'G' . $j2;
                                $rowname = 'I' . $j2; //revision date for revision history
                                $excelDate = trim($worksheet->getCell($rowname)->getValue());  // revision date audit answer
                                if (strpos($excelDate, '.') !== false) {
                                    $answer = $excelDate;
                                } else {

                                    if ($excelDate != '') {
                                        $unixDate = ($excelDate - 25569) * 86400;
                                        $answer = gmdate("d-m-Y", $unixDate);
                                    } else {
                                        $answer = '';
                                    }
                                }
                            } else {
                                $sNo = 'G' . $j2;
                                $rowname = 'J' . $j2; //remarks for revision history
                                $serialNo = trim($worksheet->getCell($sNo)->getValue());

                                //@mitesh@02062025#Prevent Red color text line having s No = "",
                                /*Text is To Remember:
                                // ** Serial Number to be mentioned
                                // ** No Merging
                                // ** Date format should only use "-"
                                */
                                if ($serialNo != '') {
                                    $answer = trim($worksheet->getCell($rowname)->getValue());
                                } else {
                                    $answer = "";
                                }
                            }
                            //$answer = trim($worksheet->getCell($rowname)->getValue()); 
                            $sNo = trim($worksheet->getCell($sNo)->getValue());
                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                                //     echo "<pre>";
                                // print_r($insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j2++;
                        }
                    } else if ($i == 26) {
                        $answer = trim($worksheet->getCell('G4')->getValue()); // TYPE OF PQCS audit answer
                    }
                    // partno audit answer
                    else if ($i == 27) {
                        $answer = trim($worksheet->getCell('P3')->getValue()); // DOC NO.: audit answer
                    }
                    // part name audit answer
                    else if ($i == 28) {
                        $excelDate = trim($worksheet->getCell('P4')->getValue()); // DATE: audit answer
                        if (strpos($excelDate, '.') !== false) {
                            $answer = $excelDate;
                        } else {
                            if ($excelDate != '') {
                                $unixDate = ($excelDate - 25569) * 86400;
                                $answer = gmdate("d-m-Y", $unixDate);
                            } else {
                                $answer = '';
                            }
                        }
                    }
                    // source audit answer
                    else if ($i == 29) {
                        $answer = trim($worksheet->getCell('R3')->getValue()); // REV NO.: audit answer
                    }
                    // location audit answer
                    else if ($i == 30) {
                        $answer = trim($worksheet->getCell('O2')->getValue()); // FORMAT NO.: audit answer
                    } else {
                    }
                    //echo $answer.'<br>';
                    if ($answer != '') {
                        $insert_answer = array(
                            "user_id" => $this->user_id,
                            "fvf_main_audit_id" => $auditID,
                            "fvf_main_form_id" => $linkedFormID,
                            "fvf_section_id" => $values->fvf_section_id,
                            "fvf_section_name" => $values->fvf_section_name,
                            "fvf_main_field_id" => $values->fvf_main_field_id,
                            "fvf_main_field_name" => $values->fvf_main_field_name,
                            "fvf_main_field_type" => $values->fvf_main_field_type,
                            "answer" => $answer,
                            "answer_remark" => null,
                            "answer_image" => null,
                            "answer_number_value" => null,
                            "answer_option_value" => '0',
                            "is_nc_marked" => '0',
                            "nc_remark" => '',
                            "task_responsibility_id" => '0',
                            "task_target_date" => '0000-00-00',
                            "task_assigned_at" => null,
                            "task_completion_at" => null,
                            "task_status" => '0',
                            "task_completion_date" => '0000-00-00',
                            "task_completion_image" => null,
                            "task_remark" => '',
                            "task_submitted_date" => '0000-00-00',
                            "fvf_main_field_option_id" => '0',
                            "location_id" => '0',
                            "workflow_type" => '0',
                            "workflow_userids" => null,
                            "task_accepted_date" => null,
                            "is_improvement" => '0',
                            "is_rnc" => '0',
                            "is_na" => null,
                            "is_value" => null,
                            "is_value_approved" => '1',
                            "is_value_approvedby" => null,
                            "is_hide_question" => '0',
                            "is_nc_hold" => null,
                            "section_repeat_id" => null,
                            "is_value_exit" => '0',
                            "created_at" => CURRENT_DATETIME,
                            "updated_at" => '0000:00:00 00:00:00',
                            "deleted_at" => '0000:00:00 00:00:00',
                            "open_url_status" => '0',
                            "monthyear" => $currentYearMonth,
                            "is_remark_checked" => '0',
                            "marked_nc_type" => '0',
                            "is_secondary_audit" => '0',
                            "linked_mainaudit_id" => '0',
                            "imgup_flag" => '0',
                            "workflow_ncform_id" => null,
                            "location_latlong" => null,
                        );
                        // echo "<pre>";
                        // print_r($insert_answer);
                        $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                    }
                    $i++;
                }

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditID,'application/controllers/admin/form_via_form/FormViaFormMainQuestionController.php > excelUploadMainFormNewPQCS');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

                //die;
                $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID, "deleted_at" => "0000-00-00 00:00:00"));
                $auditID = $auditIDDetails['0']->fvf_main_audit_id;
                //$this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
                $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
                //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;

                //Below line is commented on 13-01-2026 as we have to get question from "Tier-II Supplier Confirmation" section #@mitesh@13012026#PQCS3NewChecksheetModification
                //$this->create_pqcs1_checksheet($fvf_main_form_id,true);

                //@uditprajapati@22072025 - upload excel file
                $file_type =  $this->input->post("file_type");

                if (!empty($file_type)) {
                    $form_via_form_main_form = $this->db->query("SELECT *  FROM form_via_form_main_forms WHERE fvf_main_form_id =$fvf_main_form_id ")->result();

                    $module_id = $form_via_form_main_form[0]->module_id;
                    $company_id = $this->company_id;
                    // Construct dynamic upload path
                    $uploadPath = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/";
                    //  echo $uploadPath;

                    // Create folder recursively if not exists
                    if (!is_dir($uploadPath)) {
                        mkdir($uploadPath, DIR_WRITE_MODE, true);
                    }
                    // Configure upload
                    $config['upload_path'] = $uploadPath;
                    $config['allowed_types'] = 'xls|xlsx';
                    $config['max_size'] = 5120; // 5 MB
                    $config['file_name'] = $file_type . '.xlsx'; // Unique file name

                    $this->load->library('upload', $config);

                    // Handle file upload
                    if (!$this->upload->do_upload('question_excel_file')) {

                        //return $this->returnJson(["status" => 400, "message" => "File Upload Error: $error"]);
                    }
                    $uploadData = $this->upload->data();
                }

                $redirectionUrl = site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl;
                // echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl;
                // exit;

                $errorMessage = 'PQCS1 Imported Successfully';
                $this->returnResponseExcelUpload($fvf_main_form_id,true,$errorMessage,$redirectionUrl);
            } else {
                // $this->session->set_flashdata('error', 'Something went wrong');
                // echo $_SERVER['HTTP_REFERER'];
                //redirect($_SERVER['HTTP_REFERER']);

                $errorMessage = 'Something went wrong';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
        }
        catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            log_message('error', 'Excel Read Error: ' . $e->getMessage());
            // $this->session->set_flashdata('error', 'Invalid or corrupted Excel file.');
            // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            // exit;

            $errorMessage = 'Excel Read Error: ' . $e->getMessage();
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }
        catch (\mysqli_sql_exception $e) {
            log_message('error', 'DB Error: ' . $e->getMessage());
            // $this->session->set_flashdata('error', 'Database error occurred. Please try again.');
            // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            // exit;

            $errorMessage = 'Database error occurred. Please try again.';
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }
        catch (Exception $e) {
            log_message('error', 'PQCS Upload Error: ' . $e->getMessage());
            // $this->session->set_flashdata('error', $e->getMessage());
            // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            // exit;

            $errorMessage = 'PQCS Upload Error: ' . $e->getMessage();
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }
    }

    //@mitesh@06102026#PqcsPfdImageUploaded - draft audit can still have the process flow image
    private function pqcsProcessFlowDiagramImageExists($auditId)
    {
        $auditId = (int) $auditId;
        if ($auditId <= 0) {
            return false;
        }

        $row = $this->db->query("
            SELECT a.fvf_main_audit_id
            FROM form_via_form_main_audit_answers a
            WHERE a.fvf_main_audit_id = {$auditId}
              AND a.deleted_at = '0000-00-00 00:00:00'
              AND a.fvf_section_name = 'PROCESS FLOW DIAGRAM'
              AND a.answer_image IS NOT NULL
              AND TRIM(a.answer_image) != ''
            LIMIT 1
        ")->row();

        return !empty($row);
    }

    ##Code by Mitesh Panchal 08 April 2024
    function uploadExcel($formId)
    {
        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($formId, 'excel_upload'); //@mitesh@10092026#ExcelUploadHiddenHead
        deny_npd_master_page($formId, 'excel'); //@mitesh@05112026#NpdMasterPqcsLock

        // if($_SERVER['HTTP_HOST'] == HERO_URL)
        // {
        //@gunjan@24062024-Get linked form id and check if audit is done against linked form or not
        $form_via_form_main_form = $this->db->query("SELECT *  FROM form_via_form_main_forms WHERE fvf_main_form_id =$formId ")->row();
        
        //@mitesh17032026#PQCSLinkage
        if($form_via_form_main_form->module_id != $this->module_id)
        {
            if($this->selected_theme == 2)
            {
                $redirectionUrl = 'admin/dashboard/new?clear=1';
            }
            else
            {
                $redirectionUrl = 'admin/dashboard?clear=1';
            }

            redirect(site_url($redirectionUrl));

            //$url = site_url('admin/module/dashboard/selection').'?module_id='.$form_via_form_main_form->module_id;
            //redirect($url);
        }
        $is_informationform = $form_via_form_main_form->is_informationform; 
        $module_id = $form_via_form_main_form->module_id;
        $company_id = $form_via_form_main_form->company_id;

        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $formId . "' and is_informationform='1' order by fvf_main_form_id desc limit 1)")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;
        $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at='0000-00-00 00:00:00' AND fvf_main_form_id='" . $linkedFormID . "'")->num_rows(); //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition
        $getAuditId = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "' AND deleted_at = '0000-00-00 00:00:00'")->result();//@kiran@20082025 - Added deleted_at flag in where condition report link ID

        //@gunjan@24062024-Get main form audit count to check if questions are uploded or not
        $getMainFormAuditCount = $this->db->query("SELECT * FROM form_via_form_main_fields WHERE fvf_main_form_id='" . $formId . "' AND deleted_at = '0000-00-00 00:00:00'")->num_rows(); //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition

        $assignPQCS = $this->db->query("SELECT module_department FROM modules WHERE module_id = (SELECT module_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "' )")->result();
        $modDept = $assignPQCS[0]->module_department;
        // @maulik@06092024 - hide standard excel upload div in hero url
        $workflowApproveStatus = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "'")->row();

        $user = "Select department from users where user_id = ".$this->user_id;
        $user = $this->db->query($user)->row();
        $this->department = $user->department;
        

        // end
        $data = [
            'fvf_main_form_id' => $formId,
            'company_id' => $company_id,
            'is_informationform' => $is_informationform,
            'module_id' =>   $module_id,
            'auditCount' => $getAuditCount,
            'mainFormAuditCount' => $getMainFormAuditCount,
            'auditId' => $getAuditId[0]->fvf_main_audit_id,
            'modDept' => $modDept,
            'workflowApproveStatus' => $workflowApproveStatus->workflow_approve_status,
            'department' => $this->department,
            'form_data'=>$form_via_form_main_form
        ];

        //@kiran@20112025#heronewurlchanges - PQCS bold Report Static Links Hero
        $staticReports = $this->pqcsStaticReports(
            [
                "fvf_main_form_id"=>$data['fvf_main_form_id'],
                "auditId" => $data['auditId']
            ]
        );
        $data['staticReports'] = $staticReports;
        //end@kiran

        $isScpUser = $_SERVER['HTTP_HOST'] == 'devn.dfos.co' ? true : false; //@mitesh@05022026#AllowScpUserToUploadPQCSExcel
        $data['isScpUser'] = $isScpUser;
        $data['isScp2User'] = $isScpUser;
        
        //@mitesh@05022026#AllowScpUserToUploadPQCSExcel - Query suggested by Shivam Rastogi to get scp user against selected module
        if($_SERVER['HTTP_HOST'] == HERO_URL){
            echo $module_id;
            //@mitesh@17092026#ScpMappingSkipDeleted - ignore soft-deleted answers; use latest active mapping
            $getScpUser = $this->db->query("SELECT 
                                        t.fvf_main_audit_id,
                                        t.module_id,
                                        t.scp1_user_id,
                                        u.email as scp1_email,
                                        CONCAT(u.firstname,' ',u.lastname) AS scp1_user_name,
                                        t.scp2_user_id
                                    FROM (
                                        SELECT 
                                            f.fvf_main_audit_id,
                                            MAX(CASE WHEN f.fvf_main_field_id = 5450821 THEN f.fvf_main_field_option_id END) AS module_id,
                                            MAX(CASE WHEN f.fvf_main_field_id = 5450822 THEN f.fvf_main_field_option_id END) AS scp1_user_id,
                                            MAX(CASE WHEN f.fvf_main_field_id = 5450823 THEN f.fvf_main_field_option_id END) AS scp2_user_id
                                        FROM form_via_form_main_audit_answers f 
                                        WHERE f.fvf_main_form_id = 75656
                                        AND f.deleted_at = '0000-00-00 00:00:00'
                                        GROUP BY f.fvf_main_audit_id
                                    ) t
                                    LEFT JOIN users u ON u.user_id = t.scp1_user_id
                                    WHERE t.module_id = {$module_id}
                                    AND t.scp1_user_id IS NOT NULL
                                    ORDER BY t.fvf_main_audit_id DESC
                                    LIMIT 1")->row();
            $data['scp_user_data'] = $getScpUser;  
            if(!empty($getScpUser) && $getScpUser->scp1_user_id == $this->user_id)
            {
                $data['isScpUser'] = true;
            }
            if(!empty($getScpUser) && $getScpUser->scp2_user_id == $this->user_id)
            {
                $data['isScp2User'] = true;
            }

            if($data['isScpUser'] && $form_via_form_main_form->pqcs_confirmation)
            {
                $data['linkedPqcs'] = []; 
                $linkedPqcs = $this->db->query("SELECT GROUP_CONCAT(f.fvf_main_form_id) as fvf_main_form_id 
                                            FROM form_via_form_main_forms f 
                                            WHERE f.pqcs_linked_with = $formId
                                            AND f.clone_reference_id = 0
                                            ;
                                        ")->row();
                if($linkedPqcs)
                {
                    $linkedPqcs = explode(',',$linkedPqcs->fvf_main_form_id);
                    if($linkedPqcs)
                    {
                        $data['linkedPqcs'] = $linkedPqcs;
                    }
                }
                //1=Accepted,2=Rejected,7=Master File,8=Hidden
                $query = "SELECT 
                    f.fvf_main_form_id,
                    f.fvf_main_form_name,
                    f.workflow_approve_status,
                    f.pqcs_linked_with,
                    CASE 
                        WHEN f.workflow_approve_status = 13 THEN lf.fvf_main_form_name
                        ELSE NULL
                    END AS pqcs_linked_form_name,

                    EXISTS(
                        SELECT 1 
                        FROM form_via_form_main_fields mf 
                        WHERE mf.fvf_main_form_id = f.fvf_main_form_id
                        AND mf.deleted_at = '0000-00-00 00:00:00'
                    ) AS pqcs2_uploaded,

                    EXISTS(
                        SELECT 1
                        FROM form_via_form_main_forms pqcs1
                        JOIN form_via_form_main_audits a 
                            ON a.fvf_main_form_id = pqcs1.fvf_main_form_id
                        WHERE pqcs1.linked_main_form = f.fvf_main_form_id
                        AND pqcs1.is_informationform = 1
                    ) AS pqcs1_uploaded

                FROM form_via_form_main_forms f
                LEFT JOIN form_via_form_main_forms lf 
                    ON lf.fvf_main_form_id = f.pqcs_linked_with

                WHERE f.workflow_approve_status NOT IN (2,7,8)
                AND f.deleted_at = '0000-00-00 00:00:00'
                AND f.fvf_main_form_id != $formId
                AND (f.clone_reference_id IS NULL OR f.clone_reference_id = 0)
                AND (f.parent_form_id IS NULL OR f.parent_form_id = 0)
                AND f.module_id = {$this->module_id}

                ORDER BY f.fvf_main_form_id DESC";

                $data['link_pqcs'] = $this->db->query($query)->result();
                // echo "<pre>";
                // print_r($data['link_pqcs']);
                // print_r($linkedPqcs);
                // die;

                if($workflowApproveStatus->workflow_approve_status != 4 && $workflowApproveStatus->workflow_approve_status != 1 && $workflowApproveStatus->workflow_approve_status != 5) //1=Accepted, 4=Sent for acceptance, 5=Pending at Approver 1
                {
                    $data['sentForAcceptance'] = $this->Sitefunction->fetchDataSingleRow(
                        "modules_url",
                        "module_id = " . $this->module_id . " AND FIND_IN_SET(99, is_button_location) > 0 AND title='Send for Acceptance'"
                    );
                }
            }
        }

        $data['processFlowDiagramUploaded'] = true;
        $pqcs1MainForm = $this->db->query("SELECT f.* FROM form_via_form_main_forms f WHERE f.linked_main_form = $formId")->row();
        $pqcs1MainFormId = $pqcs1MainForm->fvf_main_form_id;
        if($pqcs1MainFormId)
        {
            $checkAudited = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $pqcs1MainFormId, 'deleted_at' => '0000-00-00 00:00:00'), "fvf_main_audit_id,is_draft_save")[0] ?? false;
            if($checkAudited && $checkAudited->is_draft_save == 1 && !$this->pqcsProcessFlowDiagramImageExists($checkAudited->fvf_main_audit_id))
            {
                $data['processFlowDiagramUploaded'] = false;
                $informationForm = $pqcs1MainForm;
                $info_audit_url = site_url() . "admin/web/formviaform/main/formfields/" . $informationForm->fvf_main_form_id . "?redirect=workflow_list";//New Audit
                if ($checkAudited->is_draft_save == 1) {//Draft
                    $info_audit_url = site_url() . "admin/web/formviaform/main/draft/section/list/" . $informationForm->fvf_main_form_id . "/" . $checkAudited->fvf_main_audit_id . "?is_informationform=1&redirect=pqcs_upload"; //@gunjan@050620252 - rename redirect=workflow_list with redirect=pqcs_upload
                } elseif ($checkAudited) {//Audit Detail
                    $info_audit_url = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $checkAudited->fvf_main_audit_id . "?is_informationform=1";
                } elseif (!$checkAudited && $informationForm->is_section_wise_audit == 1) {//Section Audit
                    $info_audit_url = site_url() . "admin/web/formviaform/main/section/{$informationForm->fvf_main_form_id}?is_informationform=1&redirect=workflow_list";
                }

                $data['pqcs1_url'] = $info_audit_url;
            }
        }

        $this->load->view('form_via_form/main/new/upload_excel_new', $data);
        //@bhavesh@01092025 - New design for section questions
        // if($this->selected_theme == 2){
        //     $this->load->view('form_via_form/main/new/upload_excel_new', $data);
        // } else {
        //     $this->load->view('form_via_form/main/new/upload_excel', $data);
        // }
        
        // }
        // else
        // {
        //     redirect($_SERVER['HTTP_REFERER']);
        // }
    }

    //@mitesh@16092026#MismatchPqcsViewReport - view/download only (no upload/delete); same report/file URLs as upload_excel_new
    function viewMismatchPqcs($formId)
    {
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin) {
            show_error('Access Denied', 403);
            die;
        }

        $this->UrlAccessModel->validateFormAccess($formId, 'mismatch_pqcs_view');

        $formId = (int) $formId;
        $form_via_form_main_form = $this->db->query("SELECT * FROM form_via_form_main_forms WHERE fvf_main_form_id = {$formId}")->row();
        if (!$form_via_form_main_form) {
            show_404();
            return;
        }

        if ((int) $form_via_form_main_form->module_id !== (int) $this->module_id) {
            $redirectionUrl = ($this->selected_theme == 2) ? 'admin/dashboard/new?clear=1' : 'admin/dashboard?clear=1';
            redirect(site_url($redirectionUrl));
            return;
        }

        $cloneRef = (int) $form_via_form_main_form->clone_reference_id;
        if ($cloneRef <= 0) {
            show_404();
            return;
        }
        $refForm = $this->db->select('fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $cloneRef)
            ->get()
            ->row();
        if (!$refForm || strcasecmp(trim($refForm->fvf_main_form_name), 'Mismatch PQCS') !== 0) {
            show_404();
            return;
        }

        $module_id = $form_via_form_main_form->module_id;
        $company_id = $form_via_form_main_form->company_id;

        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $formId . "' and is_informationform='1' order by fvf_main_form_id desc limit 1)")->result();
        $linkedFormID = !empty($linkedFormResult[0]->fvf_main_form_id) ? $linkedFormResult[0]->fvf_main_form_id : 0;
        $getAuditCount = 0;
        $auditId = 0;
        if ($linkedFormID) {
            $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at='0000-00-00 00:00:00' AND fvf_main_form_id='" . $linkedFormID . "'")->num_rows();
            $getAuditId = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "' AND deleted_at = '0000-00-00 00:00:00'")->result();
            $auditId = !empty($getAuditId[0]->fvf_main_audit_id) ? $getAuditId[0]->fvf_main_audit_id : 0;
        }

        if ((int) $getAuditCount <= 0 || !$auditId) {
            $back = $this->input->get('redirect');
            redirect($back ? urldecode($back) : site_url('admin/formviaform/gui/flow?reference_form_id=' . $cloneRef));
            return;
        }

        $getMainFormAuditCount = $this->db->query("SELECT * FROM form_via_form_main_fields WHERE fvf_main_form_id='" . $formId . "' AND deleted_at = '0000-00-00 00:00:00'")->num_rows();
        $assignPQCS = $this->db->query("SELECT module_department FROM modules WHERE module_id = (SELECT module_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "' )")->result();
        $modDept = !empty($assignPQCS[0]->module_department) ? $assignPQCS[0]->module_department : 0;
        $workflowApproveStatus = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "'")->row();

        $user = $this->db->query("Select department from users where user_id = " . $this->user_id)->row();
        $this->department = isset($user->department) ? $user->department : "";

        $data = [
            'fvf_main_form_id' => $formId,
            'company_id' => $company_id,
            'module_id' => $module_id,
            'auditCount' => $getAuditCount,
            'mainFormAuditCount' => $getMainFormAuditCount,
            'auditId' => $auditId,
            'modDept' => $modDept,
            'workflowApproveStatus' => $workflowApproveStatus ? $workflowApproveStatus->workflow_approve_status : 0,
            'department' => $this->department,
            'form_data' => $form_via_form_main_form,
            'staticReports' => $this->pqcsStaticReports([
                'fvf_main_form_id' => $formId,
                'auditId' => $auditId
            ])
        ];

        $this->load->view('form_via_form/main/new/mismatch_pqcs_view', $data);
    }
    //end@mitesh@16092026

    //@kiran@20112025#heronewurlchanges - PQCS bold Report Static Links Hero
    function pqcsStaticReports($arg)
    {
        //@mitesh@16092026#MismatchPqcsViewReport - reuse shared builder (URLs unchanged)
        return $this->FormViaFormMainModel->pqcsStaticReports($arg);
    }
    //end@kiran@20112025

    public function getQuestionJson($data, $informationTextColor = "#000000")
    {
        #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
        $infoData = array();
        for ($i = 1; $i <= 5; $i++) {
            $infoData["info$i"] = array(
                'color' => $informationTextColor,
                'flag' => (isset($data->{"mainFieldInfo$i"}) && $data->{"mainFieldInfo$i"}) ? 1 : 0
            );
        }

        $specData = array();
        for ($i = 1; $i <= 5; $i++) {
            $specData["speci$i"] = array(
                'color' => $informationTextColor,
                'flag' => 0
            );
        }

        $jsonData = array_merge($infoData, $specData);
        $jsonData = json_encode($jsonData);
        #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024 - End

        return $jsonData;
    }

    public function returnResponseExcelUpload($fvf_main_form_id,$status,$message='',$url='')
    {
        $fallback = 'admin/formviaform/main/field/excel-upload/' . (int) $fvf_main_form_id;
        if (!$url || !is_same_site_url($url)) {
            $url = same_site_back_url($fallback);
        }

        if($message)
        {
            // $this->session->set_flashdata('error', $message);
        }

        $response = [
            'status'=>$status,
            'message'=>$message,
            'url'=>$url
        ];

        echo json_encode($response);
        die;
    }

    //@mitesh@17092026#PqcsLegendsEofMerge - EOF is empty merged row A:U (template), not A:{highestDataColumn}
    private function isPqcsLegendsEndMergedRow($worksheet, $row)
    {
        return array_key_exists('A' . $row . ':U' . $row, $worksheet->getMergeCells());
    }

    //@mitesh@07102026#NpdPqcs2SheetValidation - same PQCS_2 row rules as processExcel. Returns skip, an error, or empty when the row is valid.
    private function validateNpdPqcs2DataRow($worksheet, $rowNumber)
    {
        if ($this->isNpdPqcs2SheetRowEmpty($worksheet, $rowNumber)) {
            return 'skip';
        }

        $serialError = $this->npdPqcs2RequiredCellError($worksheet, 'A', $rowNumber, 'Error: Sequence of process is mandatory it cannot be blank in between at column A, in Row ' . $rowNumber);
        if ($serialError !== '') {
            return $serialError;
        }

        $processError = $this->npdPqcs2RequiredCellError($worksheet, 'C', $rowNumber, 'Error: Process name cannot be blank at column C, in Row ' . $rowNumber);
        if ($processError !== '') {
            return $processError;
        }

        $importantError = $this->npdPqcs2ImportantItemError($worksheet, 'F', $rowNumber);
        if ($importantError !== '') {
            return $importantError;
        }

        $importantError = $this->npdPqcs2ImportantItemError($worksheet, 'N', $rowNumber);
        if ($importantError !== '') {
            return $importantError;
        }

        $quality = $this->npdPqcs2SheetGroupValues($worksheet, $rowNumber, array('H', 'I', 'J', 'K', 'L', 'M'));
        $manufacturing = $this->npdPqcs2SheetGroupValues($worksheet, $rowNumber, array('O', 'P', 'Q', 'R', 'S', 'T'));
        if ($this->npdPqcs2GroupHasEmpty($quality) && $this->npdPqcs2GroupHasEmpty($manufacturing)) {
            return 'Error: At least Quality Characteristics Or Control of Manufacturing Conditions values must be filled in single row, Check Row ' . $rowNumber;
        }

        $partialError = $this->npdPqcs2PartialGroupError($quality, 'Error: Please fill all the values of Quality Characteristics in row ' . $rowNumber);
        if ($partialError !== '') {
            return $partialError;
        }

        return $this->npdPqcs2PartialGroupError($manufacturing, 'Error: Please fill all the values of Control of Manufacturing Conditions in row ' . $rowNumber);
    }

    private function isNpdPqcs2SheetRowEmpty($worksheet, $rowNumber)
    {
        foreach (range('A', 'U') as $column) {
            $value = trim((string) $worksheet->getCell($column . $rowNumber)->getFormattedValue());
            if ($value !== '') {
                return false;
            }
        }
        return true;
    }

    private function npdPqcs2RequiredCellError($worksheet, $column, $rowNumber, $message)
    {
        $value = trim((string) $worksheet->getCell($column . $rowNumber)->getFormattedValue());
        if (empty($value)) {
            return $message;
        }
        return '';
    }

    private function npdPqcs2ImportantItemError($worksheet, $column, $rowNumber)
    {
        $value = strtolower(trim((string) $worksheet->getCell($column . $rowNumber)->getFormattedValue()));
        if ($value === '') {
            return '';
        }
        if (in_array($value, array('ctq', 'ctp', 'p', 'cts'), true)) {
            return '';
        }
        return 'Error: Invalid Important Items value at column ' . $column . ', in Row ' . $rowNumber;
    }

    private function npdPqcs2SheetGroupValues($worksheet, $rowNumber, array $columns)
    {
        $values = array();
        foreach ($columns as $column) {
            $values[] = trim((string) $worksheet->getCell($column . $rowNumber)->getFormattedValue());
        }
        return $values;
    }

    private function npdPqcs2GroupHasEmpty(array $fields)
    {
        foreach ($fields as $field) {
            if (empty($field)) {
                return true;
            }
        }
        return false;
    }

    private function npdPqcs2PartialGroupError(array $fields, $message)
    {
        $filledCount = 0;
        foreach ($fields as $field) {
            if (!empty($field)) {
                $filledCount++;
            }
        }
        if ($filledCount > 0 && $filledCount < count($fields)) {
            return $message;
        }
        return '';
    }

    public function processExcel()
    {
        /*
        @mitesh@29052025# ->getValue() replaced with ->getFormattedValue()
        When you read a cell value using PHPSpreadsheet (which you're using, based on the method getCell()->getValue()), it returns the raw numeric value, not the formatted display (what you see in Excel).
        To get the formatted value (as shown in Excel, e.g. 100%), use: getFormattedValue()

        if cell has value = "100%"
        then getValue() return 1 (75% is stored as 0.75 etc)
        and getFormattedValue() return 100%

        So replaced this change in whole function 
        */
        if ($_SERVER['HTTP_HOST'] == HERO_URL || $_SERVER['HTTP_HOST'] == 'qa.dfos.co') {

            $fvf_main_form_id = $this->input->post("fvf_main_form_id");
            $fvf_main_form_name = $this->input->post("fvf_main_form_name");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            $uploadErrorMessage = $this->pqcsExcelUploadFailureMessage('question_excel_file');
            if ($uploadErrorMessage !== '') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, $uploadErrorMessage, $_SERVER['HTTP_REFERER']);
            }

            //@gunjan@16072024 - Validation added for PQCS1 and PQCS2 sheetname.
            $path = $_FILES["question_excel_file"]["tmp_name"];
            // $this->load->library("SpreadsheetLib");
            $sheet_name = 'PQCS_1';
            $sheet_name2 = 'PQCS_2';
            // $this->load->library("SpreadsheetLib");
            $object = IOFactory::load($path);

            $worksheet = $object->getSheetByName($sheet_name2);
            $worksheet1 = $object->getSheetByName($sheet_name);

            if(!$worksheet)
            {
                $errorMessage = 'Sheet ' . $sheet_name2 . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            else if(!$worksheet1)
            {
                $errorMessage = 'Sheet ' . $sheet_name . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //@mitesh@20012026#PQCS_Material_Vendor_validation
            $this->validatePQCSMaterialVendor($worksheet1,$fvf_main_form_id,$fvf_main_form_name);

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $errorMessage = 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            
            if(!empty($worksheet)){
                //@mitesh@16092026#PQCSMergeStopColumn - use data column so empty styled columns (e.g. V) do not break A:U Legends separator detection
                $highestColumn = $worksheet->getHighestDataColumn() ?: $worksheet->getHighestColumn(); // Last column with data
            }

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 1; $col <= $highestColumnIndex; $col++) { // Start from 1-based index
                $columnLetter = Coordinate::stringFromColumnIndex($col); // Convert index to column letter
                $cellValue = trim($worksheet->getCell($columnLetter . '1')->getFormattedValue()); // Use getCell with coordinate
                if (!empty($cellValue)) {
                    $first_filled_column = $columnLetter; // Set first filled column
                    break;
                }
            }
            // validation to check first cell must be A and it should not be blank
            if (trim($worksheet->getCell('A1')->getFormattedValue()) == '') {
                $errorMessage = 'Sheet must be start with A1 column and it cannot be blank';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            // $isMerged = array_key_exists('A10:U10', $worksheet->getMergeCells());
            // echo "<pre>";
            // print_r($worksheet->getMergeCells());
            // echo "IsMerged = ".($isMerged?'Yes':'No');exit;

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = trim($worksheet->getCell('A' . $row->getRowIndex())->getFormattedValue());

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = trim($worksheet->getCell('A' . $row)->getFormattedValue());

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'A' . $row;
                    $getCellNo = $row + '1';  // get complaint handling serial no cell
                    if (trim($worksheet->getCell('A' . $getCellNo)->getFormattedValue()) == '') {
                        // $errorMessage = 'Error: Only one blank row is allowed before lengends row.';
                        // $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }
                    //@end
                    //break; // Exit the loop if column K value is blank
                }

                //@mitesh@17092026#PqcsLegendsEofMerge - stop at empty merged A:U (template EOF), ignore extra sheet columns
                $isMerged = $this->isPqcsLegendsEndMergedRow($worksheet, $row);
                //log_message('error',"Outer - Checking merged row for = ".'A'.$row.':U'.$row);
                if($isMerged)
                {
                    //log_message('error',"Outer - breaking for = ".'A'.$row.':U'.$row);    
                    break;
                }

                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {

                    //log_message('error',"Inner - Checking merged row for = ".'A'.$row1.':U'.$row1);
                    $isMerged = $this->isPqcsLegendsEndMergedRow($worksheet, $row1);
                    if($isMerged)
                    {
                        //log_message('error',"Inner - Breaking for = ".'A'.$row1.':U'.$row1);
                        break;
                    }
                    // echo "<pre>";
                    // print_r($worksheet->getMergeCells());
                    // echo "IsMerged = ".($isMerged?'Yes':'No');exit;

                    // Get value of column I in the current row
                    $processName_value = trim($worksheet->getCell('C' . $row1)->getFormattedValue()); //get Process name values from column H
                    $serialNo_value = trim($worksheet->getCell('A' . $row1)->getFormattedValue()); //get sequence of process values from column H
                    $machineName_value = trim($worksheet->getCell('B' . $row1)->getFormattedValue()); //get sequence of process values from column H
                    
                    $controlItem_value = trim($worksheet->getCell('H' . $row1)->getFormattedValue()); //get control unit values from column H
                    $controlItem_value2 = trim($worksheet->getCell('O' . $row1)->getFormattedValue()); //get control unit values from column O
                    
                    //@mitesh@05022026#PQCSCallValueValidation
                    $sepcified_value = trim($worksheet->getCell('I' . $row1)->getFormattedValue()); //get specified values from column I
                    $sepcified_value2 = trim($worksheet->getCell('P' . $row1)->getFormattedValue()); //get specified values from column P
                    
                    $inspected_by_value = trim($worksheet->getCell('J' . $row1)->getFormattedValue()); //get inspected by values from column J
                    $inspected_by_value2 = trim($worksheet->getCell('Q' . $row1)->getFormattedValue()); //get inspected by values from column Q
                    
                    $inspected_method_value = trim($worksheet->getCell('K' . $row1)->getFormattedValue()); //get inspected method values from column K
                    $inspected_method_value2 = trim($worksheet->getCell('R' . $row1)->getFormattedValue()); //get inspected method values from column R
                    
                    $inspection_frequency_value = trim($worksheet->getCell('L' . $row1)->getFormattedValue()); //get inspection frequency values from column L
                    $inspection_frequency_value2 = trim($worksheet->getCell('S' . $row1)->getFormattedValue()); //get inspection frequency values from column S
                    
                    $data_from_value = trim($worksheet->getCell('M' . $row1)->getFormattedValue()); //get data from values from column M
                    $data_from_value2 = trim($worksheet->getCell('T' . $row1)->getFormattedValue()); //get data from values from column T
                    //end@mitesh@05022026#PQCSCallValueValidation
                    
                    $importantItem_value = strtolower(trim($worksheet->getCell('F' . $row1)->getFormattedValue())); //get Important Item values from column F
                    $importantItem_value2 = strtolower(trim($worksheet->getCell('N' . $row1)->getFormattedValue())); //get Important Item values from column N

                    //Entire row empty validation
                    $isRowEmpty = true;

                    foreach (range('A', 'U') as $col) {

                        $value = trim((string)$worksheet
                            ->getCell($col . $row1)
                            ->getFormattedValue());

                        if ($value !== '') {
                            $isRowEmpty = false;
                        }
                    }

                    if($isRowEmpty)
                    {
                        continue;
                    }
                    //Entire row empty validation ends here

                    // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    //if (empty($serialNo_value) && empty($processName_value)) {
                        // break; // Exit the loop if column A and C value is blank
                        //log_message("error",'Inner - Skipping for = '.'A'.$row1.':'.$highestColumn.$row1);
                        //continue;
                    //}
                    
                    // Handle error: validation to check Sequence of process value
                    if (empty($serialNo_value)) {
                        $errorMessage = 'Error: Sequence of process is mandatory it cannot be blank in between at column A, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }
                    // else if($serialNo_value && empty($machineName_value)) //@mitesh@09052026#Machine name mandatory removed
                    // {
                    //     $errorMessage = 'Error: Machine name is mandatory it cannot be blank at column B, in Row '.$row1 . " & Is Merged = ".($isMerged?'Yes':'No')." & serialNo_value = ".$serialNo_value;
                    //     $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    // }

                    // Handle error: validation to check Process Name value
                    if (empty($processName_value)) {
                        $errorMessage = 'Error: Process name cannot be blank at column C, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    // Handle error: validation to check Important Items value
                    if ($importantItem_value != '') {
                        if ($importantItem_value != 'ctq' && $importantItem_value != 'ctp' && $importantItem_value != 'p' && $importantItem_value != 'cts') {
                            $errorMessage = 'Error: Invalid Important Items value at column F, in Row '.$row1;
                            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                        }
                    }
                    if ($importantItem_value2 != '') {
                        if ($importantItem_value2 != 'ctq' && $importantItem_value2 != 'ctp' && $importantItem_value2 != 'p' && $importantItem_value2 != 'cts') {
                            $errorMessage = 'Error: Invalid Important Items value at column N, in Row '.$row1;
                            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                        }
                    }

                    /*
                    // Handle error: validation to check Control Items value
                    if (empty($controlItem_value) && empty($controlItem_value2)) {
                        $errorMessage = 'Error: Control Item cannot be blank. Atleast one control item must be fill at column H or column O, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    //@mitesh@05022026#PQCSCallValueValidation
                    if (empty($sepcified_value) && empty($sepcified_value2)) {
                        $errorMessage =  'Error: Specified Value cannot be blank. Atleast one specified value must be fill at column I or column P, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    if (empty($inspected_by_value) && empty($inspected_by_value2)) {
                        $errorMessage =  'Error: Inspected By cannot be blank. Atleast one inspected by must be fill at column J or column Q, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    if (empty($inspected_method_value) && empty($inspected_method_value2)) {
                        $errorMessage =  'Error: Inspected Method cannot be blank. Atleast one inspected method must be fill at column K or column R, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    if (empty($inspection_frequency_value) && empty($inspection_frequency_value2)) {
                        $errorMessage =  'Error: Inspection Frequency cannot be blank. Atleast one inspection frequency must be fill at column L or column S, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }

                    if (empty($data_from_value) && empty($data_from_value2)) {
                        $errorMessage = 'Error: Data From cannot be blank. Atleast one data from must be fill at column M or column T, in Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }
                    */

                    //if any value is partially filled in either of QUALITY CHARACTERISTICS or 
                    // CONTROL OF MANUFACTURING CONDITIONS section then you will get the validation error - @mitesh@27032026
                    if((empty($controlItem_value) || empty($sepcified_value) || empty($inspected_by_value) || empty($inspected_method_value) || empty($inspection_frequency_value) || empty($data_from_value)) && (empty($controlItem_value2) || empty($sepcified_value2) || empty($inspected_by_value2) || empty($inspected_method_value2) || empty($inspection_frequency_value2) || empty($data_from_value2)))    
                    {
                        $errorMessage = 'Error: At least Quality Characteristics Or Control of Manufacturing Conditions values must be filled in single row, Check Row '.$row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                    }
                    
                    $fields = [
                        $controlItem_value,
                        $sepcified_value,
                        $inspected_by_value,
                        $inspected_method_value,
                        $inspection_frequency_value,
                        $data_from_value
                    ];

                    $filledCount = 0;

                    foreach ($fields as $field) {
                        if (!empty($field)) {
                            $filledCount++;
                        }
                    }

                    if ($filledCount > 0 && $filledCount < count($fields)) {
                        $errorMessage = 'Error: Please fill all the values of Quality Characteristics in row ' . $row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id, false, $errorMessage);
                    }

                    $fields = [
                        $controlItem_value2,
                        $sepcified_value2,
                        $inspected_by_value2,
                        $inspected_method_value2,
                        $inspection_frequency_value2,
                        $data_from_value2
                    ];

                    $filledCount = 0;

                    foreach ($fields as $field) {
                        if (!empty($field)) {
                            $filledCount++;
                        }
                    }

                    if ($filledCount > 0 && $filledCount < count($fields)) {
                        $errorMessage = 'Error: Please fill all the values of Control of Manufacturing Conditions in row ' . $row1;
                        $this->returnResponseExcelUpload($fvf_main_form_id, false, $errorMessage);
                    }
                    
                    //end@mitesh@05022026#PQCSCallValueValidation
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $errorMessage =  'There is a merged cell within the range ' . $StartCell . ':' . $EndCell;
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }
            // ini_set('display_errors', '1');
            // ini_set('display_startup_errors', '1');
            // error_reporting(E_ALL);
            $sheet = $object->getActiveSheet();
            $hasHiddenRows = false;
            $hasHiddenColumns = false;

            // validation to Check hidden rows
            foreach ($sheet->getRowIterator() as $row) {
                $rowIndex = $row->getRowIndex();
                if ($sheet->getRowDimension($rowIndex)->getVisible() === false) {
                    $hasHiddenRows = true;
                    break;
                }
            }
            // Handle validation result
            if ($hasHiddenRows) {
                $errorMessage = 'Error: Excel file contains hidden rows or columns.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $pqcs1MainFormId = $this->db->query("SELECT f.fvf_main_form_id FROM form_via_form_main_forms f WHERE f.linked_main_form = $fvf_main_form_id")->row();
            $pqcs1MainFormId = $pqcs1MainFormId->fvf_main_form_id;
            if($pqcs1MainFormId)
            {
                $checkAudited = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $pqcs1MainFormId, 'deleted_at' => '0000-00-00 00:00:00'), "fvf_main_audit_id,is_draft_save")[0] ?? false;
                if($checkAudited && $checkAudited->is_draft_save == 1 && !$this->pqcsProcessFlowDiagramImageExists($checkAudited->fvf_main_audit_id))
                {
                    $errorMessage = 'Error: Please upload the Process Flow Diagram in PQCS1 first';
                    $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
                }
            }
            else
            {
                $errorMessage = 'Error: Please upload PQCS1 - Information form first.';
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            $this->db->trans_start();
            try {
                /*
                #### Save General Section
                */

                $generalSectionName = "General Details";
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

                //Add Api answer type question first
                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = "Api";
                $data->qvalue = 'Select Part Number';
                $data->queSpec1 = "";
                $data->queSpec2 = "";
                $data->queSpec3 = "";
                $data->queSpec4 = "";
                $data->mainFieldInfo1 = "";
                $data->mainFieldInfo2 = "";
                $data->mainFieldInfo3 = "";
                $data->mainFieldInfo4 = "";
                $data->mainFieldInfo5 = "";
                $data->criticalPointMapping = 0;
                $data->is_na = 0;
                $data->is_answer_remark = 0;//Enable Remark
                $data->image_attachment = 0;
                $data->show_external_view_flag = 0;
                $data->is_improvement = 0;
                $data->is_number_value = 0;
                $data->is_rnc = 0;
                $data->is_info_display_view = '';
                #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                $data->is_question_json = $this->getQuestionJson($data);
                $data->api_url = site_url('api/v6/custom/data/Pqcs_linked_with_form_20260902_174454').'?form_id='.$fvf_main_form_id;
                $data->api_param_name = 'form';
                $data->api_view_type = 1;
                $this->insertQuestion($data);
                //end api answer type question

                //Add NO answer type question at second position for remark
                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = "no_answer_type";
                $data->qvalue = 'Remark';
                $data->queSpec1 = "";
                $data->queSpec2 = "";
                $data->queSpec3 = "";
                $data->queSpec4 = "";
                $data->mainFieldInfo1 = "If audit is scheduled for different part, and you're auditing for another part.";
                $data->mainFieldInfo2 = "REMARK MUST BE FILLED.";
                $data->mainFieldInfo3 = "";
                $data->mainFieldInfo4 = "";
                $data->mainFieldInfo5 = "";
                $data->criticalPointMapping = 0;
                $data->is_na = 0;
                $data->is_answer_remark = 1;//Enable Remark
                $data->image_attachment = 1;
                $data->show_external_view_flag = 0;
                $data->is_improvement = 0;
                $data->is_number_value = 0;
                $data->is_rnc = 0;
                $data->is_info_display_view = 1;
                #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                $data->is_question_json = '{"info1": {"flag": 1, "color": "#f72222"}, "info2": {"flag": 1, "color": "#ff0000"}, "info3": {"flag": 0, "color": "#000000"}, "info4": {"flag": 0, "color": "#000000"}, "info5": {"flag": 0, "color": "#000000"}, "speci1": {"flag": 0, "color": "#000000"}, "speci2": {"flag": 0, "color": "#000000"}, "speci3": {"flag": 0, "color": "#000000"}, "speci4": {"flag": 0, "color": "#000000"}, "speci5": {"flag": 0, "color": "#000000"}}';
                $data->api_url = null;
                $data->api_param_name = null;
                $data->api_view_type = null;
                $this->insertQuestion($data);
                //end api answer type question

                $generalSectionQuestion = $this->getGeneralSectionQuestion();
                foreach ($generalSectionQuestion as $question) {
                    $data = new stdClass();
                    $data->fvf_main_form_id = $fvf_main_form_id;
                    $data->section_id = $sectionID;
                    $data->fieldType = $question['question_type'];
                    $data->qvalue = $question['question_name'];
                    $data->queSpec1 = "";
                    $data->queSpec2 = "";
                    $data->queSpec3 = "";
                    $data->queSpec4 = "";
                    $data->mainFieldInfo1 = "";
                    $data->mainFieldInfo2 = "";
                    $data->mainFieldInfo3 = "";
                    $data->mainFieldInfo4 = "";
                    $data->mainFieldInfo5 = "";
                    $data->criticalPointMapping = 0;
                    $data->is_na = 0;
                    $data->is_answer_remark = 0;
                    $data->image_attachment = 0;
                    $data->show_external_view_flag = 0;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $this->insertQuestion($data);
                }
                /*
                #### End - Save General Section
                */

                /*
                #### @gunjan@23062025 -- Save QAV Checklist
                */

                $QAVChecklistSectionName = "QAV Checklist";
                $sectionID = $this->getSectionId($QAVChecklistSectionName, $fvf_main_form_id,false,"",true,"Mark section as NA");

                $generalSectionQuestion = $this->getQAVChecklistQuestion();
                foreach ($generalSectionQuestion as $question) {
                    $data = new stdClass();
                    $data->fvf_main_form_id = $fvf_main_form_id;
                    $data->section_id = $sectionID;
                    $data->fieldType = $question['question_type'];
                    $data->qvalue = $question['question_name'];
                    $data->queSpec1 = "";
                    $data->queSpec2 = "";
                    $data->queSpec3 = "";
                    $data->queSpec4 = "";
                    $data->mainFieldInfo1 = "";
                    $data->mainFieldInfo2 = "";
                    $data->mainFieldInfo3 = "";
                    $data->mainFieldInfo4 = "";
                    $data->mainFieldInfo5 = "";
                    $data->criticalPointMapping = 0;
                    $data->is_na = 1;
                    $data->fvf_main_field_na_name = "Not Applicable";//@mitesh@25022026
                    $data->is_not_audited = 1;//@mitesh@25022026
                    $data->fvf_main_field_not_audited_name = "Not Audited";//@mitesh@25022026
                    $data->is_answer_remark = 1;
                    $data->image_attachment = 1;
                    $data->show_external_view_flag = 1;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 1; //@mitesh@25022026
                    $data->fvf_main_field_rnc_name = "Repeated NC";
                    $data->is_info_display_view = '';
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $questionID = $this->insertQuestion($data);

                    $staticFieldType = "Dropdown";
                    $staticRadioAnswers = [
                        "OK" => [  //@mitesh@11022025#Yes replaced with OK
                            'question' => [],
                            'is_notok_flag' => null,
                            'is_option_remark_required' => 0,
                            'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            'is_color_flag' => '#86B953' #mitesh16072024 - Color hex code
                        ],
                        "NG" => [ //@mitesh@11022025#No replaced with NG
                            'question' => [],
                            'is_notok_flag' => 1,
                            'is_option_remark_required' => 1,
                            'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                            //'nc_form'=>'PQCS_NG_CAPA_FORM'
                        ],
                        "OK - OPFI" => [
                            'question' => [],
                            'is_notok_flag' => 1,
                            'is_option_remark_required' => 1,
                            'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                            //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                        ],
                    ];

                    #Save Dropdown Answers
                    $queAnswer = new stdClass();
                    $queAnswer->questionId = $questionID;
                    $queAnswer->fieldType = $staticFieldType;
                    $queAnswer->answerOption = $staticRadioAnswers;

                    $this->insertQuestionAnswer($queAnswer);
                }
                /*
                #### End - Save QAV Checklist
                */

                //@mitesh@04022026#CopyPqcs1SectionQuestion
            
                if(false) // @mitesh@02042026#CopyPqcs1SectionQuestionRemoved
                {
                    //Step 1 : Get Information Form Id

                    if($pqcs1MainFormId)
                    {
                        $staticFieldType = "Dropdown";

                        $staticDropDownAnswers = [
                            "OK" => [
                                'question' => [],
                                'is_notok_flag' => null,
                                'is_option_remark_required' => 0,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#86B953' #mitesh16072024 - Color hex code
                            ],
                            "NG" => [
                                'question' => [],
                                'is_notok_flag' => 1,
                                'is_option_remark_required' => 1,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                                //'nc_form'=>'PQCS_NG_CAPA_FORM'
                            ],
                            "OK - OPFI" => [
                                'question' => [],
                                'is_notok_flag' => 1,
                                'is_option_remark_required' => 1,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                                //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                            ],
                        ];
                        
                        $pqcs1AuditId = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $pqcs1MainFormId . "' AND deleted_at = '0000-00-00 00:00:00'")->row();
                        if($pqcs1AuditId)
                        {
                            $pqcs1AuditId = $pqcs1AuditId->fvf_main_audit_id;
                        }
                        else
                        {
                            $pqcs1AuditId = 0;
                        }

                        // Step 2 : Get Sections
                        $pqcs1Sections = $this->db->query("SELECT f.fvf_section_id,f.fvf_section_name FROM form_via_form_main_sections f WHERE f.fvf_main_form_id = $pqcs1MainFormId AND f.fvf_section_name NOT LIKE 'RAW MATERIAL%'")->result();

                        //Step 3
                        foreach($pqcs1Sections as $pqcsSection)
                        {
                            $sectionID = $this->getSectionId($pqcsSection->fvf_section_name, $fvf_main_form_id,false,"",true,"Mark section as NA");
                            if($sectionID)
                            {
                                $pqcs1SectionQuestions = $this->db->query("SELECT * FROM form_via_form_main_fields f WHERE f.fvf_section_id = {$pqcsSection->fvf_section_id}")->result();
                                foreach ($pqcs1SectionQuestions as $pqcs1SectionQuestion) {
                                    $pqcs1AuditAnswer = $this->db->query("SELECT answer,answer_image,created_at FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = {$pqcs1SectionQuestion->fvf_main_field_id} AND fvf_main_audit_id = {$pqcs1AuditId}")->row();
                                    $data = clone $pqcs1SectionQuestion; // clone to avoid reference issues
                                    if($pqcs1AuditAnswer)
                                    {
                                        $data->is_info_display_view = 1;
                                        $infoData["info1"] = array(
                                            'color' => "#000000",
                                            'flag' => 1
                                        );
                                        $data->is_question_json = json_encode($infoData);         
                                        $data->fvf_main_field_info = $pqcs1AuditAnswer->answer;
                                        if($pqcs1AuditAnswer->answer_image)
                                        {
                                            $imagePath = FCPATH . "uploads/form_via_form/answer_images/"
                                                    . date('Y/m', strtotime($pqcs1AuditAnswer->created_at)) . "/"
                                                    . $pqcs1AuditAnswer->answer_image;

                                            $newDir  = FCPATH . "uploads/form_via_form/question_image/";
                                            $newPath = $newDir . $pqcs1AuditAnswer->answer_image;

                                            log_message("info", "Image Path: " . $imagePath);
                                            log_message("info", "New Path: " . $newPath);

                                            /* 1. Check source file */
                                            if (file_exists($imagePath)) {
                                                /* 2. Create destination directory if not exists */
                                                if (!is_dir($newDir)) {
                                                    mkdir($newDir, DIR_WRITE_MODE, true);
                                                }

                                                /* 3. Copy file */
                                                if (copy($imagePath, $newPath)) {
                                                    $data->fvf_main_field_image = $pqcs1AuditAnswer->answer_image;
                                                    log_message("info", "Image copied successfully");
                                                } else {
                                                    log_message("error", "Failed to copy image");
                                                }
                                            }
                                        }
                                    }
                                    // 🔴 IMPORTANT: remove primary key
                                    unset($data->fvf_main_field_id);
                                    // Set new values
                                    $data->fvf_main_form_id = $fvf_main_form_id;
                                    $data->fvf_section_id  = $sectionID;
                                    $data->fvf_main_field_type  = $staticFieldType;
                                    $data->image_attachment = 1;
                                    $data->image_attachment_mandatory = 0;
                                    
                                    // ✅ Direct insert
                                    $this->db->insert('form_via_form_main_fields', $data);
                                    $questionID = $this->db->insert_id();

                                    #Save Dropdown Answers
                                    $queAnswer = new stdClass();
                                    $queAnswer->questionId = $questionID;
                                    $queAnswer->fieldType = $staticFieldType;
                                    $queAnswer->answerOption = $staticDropDownAnswers;

                                    $this->insertQuestionAnswer($queAnswer);
                                }
                            }
                        }
                    }
                    //end@mitesh@04022026#CopyPqcs1SectionQuestion
                }

                /*
                #### Tier-II Supplier Confirmation - Start -10062024
                # Read worksheet 1 - Suggested PQCS 1
                */

                $pqcs1SNo = 11; #Column K from Sheet 1
                $partNo = 12; #Column L from Sheet 1
                $partName = 13; #Column M from Sheet 1
                $info1 = 15; #O column from Sheet 1
                $info2 = 16; #P column from Sheet 1
                $info3 = 17; #Q column from Sheet 1
                $info4 = 18; #R column from Sheet 1
                $info5 = 19; #S column from Sheet 1

                $staticFieldType = "Dropdown";

                $staticDropDownAnswers = [
                    "OK" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 0,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#86B953' #mitesh16072024 - Color hex code
                    ],
                    "NG" => [
                        'question' => [],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                        //'nc_form'=>'PQCS_NG_CAPA_FORM'
                    ],
                    "OK - OPFI" => [
                        'question' => [],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                        //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                    ],
                ];

                $sectionName = "Tier-II Supplier Confirmation";
                // $sectionID = $this->getSectionId($sectionName, $fvf_main_form_id,false,"",true,"Mark section as NA");
                $sectionID = $this->getSectionId($sectionName, $fvf_main_form_id,false,"",false,"");
                //$worksheet = $object->getSheet(0); // Index 1 represents the second sheet
                $sheet_name = 'PQCS_1';
                $worksheet = $object->getSheetByName($sheet_name);
                $highestRow = $worksheet->getHighestRow();

                $supplierValueTitle = trim($worksheet->getCell("O6")->getFormattedValue());
                $locationByTitle = trim($worksheet->getCell("P6")->getFormattedValue());
                $rawMaterialMethodTitle = trim($worksheet->getCell("Q6")->getFormattedValue());
                $supplierRMSourceTitle = trim($worksheet->getCell("R6")->getFormattedValue());
                $rmLocationTitle = trim($worksheet->getCell("S6")->getFormattedValue());

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {

                        //for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
                        // {
                        $pqcs1SNoValue = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($pqcs1SNo) . $row)->getFormattedValue() ?? '');
                        if($pqcs1SNoValue)
                        {
                            $partNoValue = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($partNo) . $row)->getFormattedValue() ?? '');
                            $partNameValue = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($partName) . $row)->getFormattedValue() ?? '');
                            $mainFieldInfo1_1 = $supplierValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info1) . $row)->getFormattedValue() ?? '');
                            $mainFieldInfo2_1 = $locationByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info2) . $row)->getFormattedValue() ?? '');
                            $mainFieldInfo3_1 = $rawMaterialMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info3) . $row)->getFormattedValue() ?? '');
                            $mainFieldInfo4_1 = $supplierRMSourceTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info4) . $row)->getFormattedValue() ?? '');
                            $mainFieldInfo5_1 = $rmLocationTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info5) . $row)->getFormattedValue() ?? '');

                            $data = new stdClass();
                            $data->fvf_main_form_id = $fvf_main_form_id;
                            $data->section_id = $sectionID;
                            $data->fieldType = $staticFieldType;

                            $data->queSpec1 = "";
                            $data->queSpec2 = "";
                            $data->queSpec4 = "";

                            $data->is_na = 1;
                            $data->is_answer_remark = 0;
                            $data->image_attachment = 0;
                            $data->enable_attachment = 2; //@mitesh@11022026#EnableAttachmentForTierIISupplierConfirmation
                            $data->is_repeat_question = 1; //@mitesh@11022026#RepeatQuestionForTierIISupplierConfirmation
                            $data->repeat_question_label = "Repeat Question"; //@mitesh@11022026#RepeatQuestionForTierIISupplierConfirmation
                            $data->show_external_view_flag = 0;

                            $data->is_improvement = 0;
                            $data->is_number_value = 0;
                            $data->is_rnc = 0;
                            $data->is_info_display_view = 1;

                            if ($partNoValue || $partNameValue) {
                                $questionTitle = ($partNoValue ? $partNoValue . " - " : "") . $partNameValue;
                                $data->qvalue = $questionTitle;
                                $data->mainFieldInfo1 = $mainFieldInfo1_1;
                                $data->mainFieldInfo2 = $mainFieldInfo2_1;
                                $data->mainFieldInfo3 = $mainFieldInfo3_1;
                                $data->mainFieldInfo4 = $mainFieldInfo4_1;
                                $data->mainFieldInfo5 = $mainFieldInfo5_1;

                                $data->criticalPointMapping = 0;
                                $data->is_na = 0;
                                $data->globalTagId = 29;
                                #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                                $data->is_question_json = $this->getQuestionJson($data);
                                $questionID = $this->insertQuestion($data);

                                #Save Dropdown Answers
                                $queAnswer = new stdClass();
                                $queAnswer->questionId = $questionID;
                                $queAnswer->fieldType = $staticFieldType;
                                $queAnswer->answerOption = $staticDropDownAnswers;

                                $this->insertQuestionAnswer($queAnswer);
                                //echo "questionID = ".$questionID."<br>";
                            } else {
                                break;
                            }
                        }
                        // }
                    }
                }

                /*
                #### Tier-II Supplier Confirmation - End
                */

                //$worksheet = $object->getSheet(1); // Index 1 represents the second sheet
                $sheet_name = 'PQCS_2';
                $worksheet = $object->getSheetByName($sheet_name);
                $highestRow = $worksheet->getHighestRow();
                $currentProcessName = "";

                #StaticColumns
                $processColumn = 3; #C Column
                $seqOfProcessColumn = 1; #A Column

                $questionColumn_1 = 8; #H - Control Item
                $questionColumn_2 = 15;

                $specifiedValue_1 = 9;
                $specifiedValue_2 = 16;

                $inspectedBy_1 = 10;
                $inspectedBy_2 = 17;

                $inspectionMethod_1 = 11;
                $inspectionMethod_2 = 18;

                $inspectionFrquency_1 = 12;
                $inspectionFrquency_2 = 19;

                $dataFrom_1 = 13;
                $dataFrom_2 = 20;

                $queSpec1Col = 5; #E-Trouble Mode
                $queSpec2Col = 4; #D-Cycle Time

                $queSpec3Col_1 = 2; #B-Machine Name/Type
                $queSpec3Col_2 = 2; #B-Machine Name/Type

                $queSpec4Col = 21; #Details of Process/Sketch
                $queSpec5Col_1 = 6; #F-Important Term
                $queSpec5Col_2 = 14; #N-Important Term

                $staticCriticalPointCheckText = [
                    "CTQ" => '#FF0000',
                    "CTS" => '#23DC02',
                    "CTP" => '#FFC000',
                    "P" => '#5C7AA9',
                ];

                $staticFieldType = "Dropdown";

                $specifiedValueTitle = trim($worksheet->getCell("I5")->getFormattedValue());
                $inspectedByTitle = trim($worksheet->getCell("J5")->getFormattedValue());
                $inspectedMethodTitle = trim($worksheet->getCell("K5")->getFormattedValue());
                $inspecttionFrequencyTitle = trim($worksheet->getCell("L5")->getFormattedValue());
                $dataFromTitle = trim($worksheet->getCell("M5")->getFormattedValue());

                $staticCheboxValues = [
                    '1. Adequacy of Product / Process Parameters & Insp Freq',
                    '2. Adherence',
                    '3. Manpower Adequacy',
                    '4. Poka Yoke & its validation',
                    '5. Set up approval.',
                    '6. Insp Method (Gauges / Masters)',
                    '7. Handling /Ergonomics',
                    '8. Daily Maint / PM  (M/c / Jig / Fixture / Die )',
                    '9. CP / CPK (CTQs)',
                    '10. Rejection %',
                    '11. Data Recording',
                    '12. Other Reason (Please Specify in Remarks/Observations)',
                ];

                $staticDropDownAnswers = [
                    "OK" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 0,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                    ],
                    "NG" => [
                        'question' => [
                            'question_name' => 'Category of NCs',
                            'answer_type' => 'Checkbox',
                            'answer_values' => $staticCheboxValues
                        ],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                        //'nc_form'=>'PQCS_NG_CAPA_FORM'
                    ],
                    "OK - OPFI" => [
                        'question' => [
                            /*
                            [
                                'question_name' => 'Category of NCs',
                                'answer_type' => 'Checkbox',
                                'answer_values' => $staticCheboxValues,
                                'is_notok_flag' => 1
                            ],
                            */
                            /*
                            [
                                'question_name' => 'Feasibility Study',
                                'answer_type' => 'Textbox',
                                'answer_values' => [],
                                'is_notok_flag' => 0
                            ],
                            [
                                'question_name' => 'Feasibility Status',
                                'answer_type' => 'Dropdown',
                                'answer_values' => 
                                [
                                    'Yes'=>[
                                        'question_name' => 'Target Date',
                                        'answer_type' => 'Date',
                                        'answer_values' => [],
                                        'is_notok_flag' => 0
                                    ],
                                    'No'=>[]
                                ],
                                'is_notok_flag' => 0
                            ]
                            */
                        ],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                        //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                    ],
                    /*
                    //@mitesh@17022026-Two more options added (Not Audited, Not Applicable)
                    "Not Audited" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#ea66ba' #mitesh16072024 - Color hex code
                    ],
                    "Not Applicable" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 0,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#7e7cfe' #mitesh16072024 - Color hex code
                    ],
                    */
                ];

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {

                        //for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
                        // {
                        #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                        
                        //@mitesh@17092026#PqcsLegendsEofMerge
                        $isMerged = $this->isPqcsLegendsEndMergedRow($worksheet, $row);
                        //log_message('error',"Chunk - Checking merged row for = ".'A'.$row.':U'.$row);
                        if($isMerged)
                        {
                            //log_message('error',"Chunk - breaking for = ".'A'.$row.':U'.$row);    
                            break;
                        }
                        
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getFormattedValue() ?? '');
                        if (!$processName) {
                            // break;
                            //log_message("error",'Data Insertion - Skipping for = '.'A'.$row.':'.$highestColumn.$row);
                            continue;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getFormattedValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id,false,"",true,"Mark section as NA");
                        }

                        $question_1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($questionColumn_1) . $row)->getFormattedValue() ?? '');

                        $mainFieldInfo1_1 = $specifiedValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($specifiedValue_1) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo2_1 = $inspectedByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectedBy_1) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo3_1 = $inspectedMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionMethod_1) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo4_1 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionFrquency_1) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo5_1 = $dataFromTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($dataFrom_1) . $row)->getFormattedValue() ?? '');

                        // echo "<pre>";
                        // echo "Section Name = ".$processName."<br>";
                        // echo "Question 1 = ".$question_1."<br>";
                        // echo "Question 2 = ".$question_2."<br><br>";  

                        $data = new stdClass();
                        $data->fvf_main_form_id = $fvf_main_form_id;
                        $data->section_id = $sectionID;
                        $data->fieldType = $staticFieldType;

                        $data->queSpec1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec1Col) . $row)->getFormattedValue() ?? '');
                        $data->queSpec2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec2Col) . $row)->getFormattedValue() ?? '');
                        $data->queSpec4 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec4Col) . $row)->getFormattedValue() ?? '');

                        $data->is_na = 1;
                        $data->fvf_main_field_na_name = "Not Applicable";//@mitesh@25022026
                        $data->is_not_audited = 1;//@mitesh@25022026
                        $data->fvf_main_field_not_audited_name = "Not Audited";//@mitesh@25022026
                        $data->is_answer_remark = 1;
                        $data->image_attachment = 1;
                        $data->show_external_view_flag = 1;

                        $data->is_improvement = 0;
                        $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                        $data->number_value_label = "Actual Value"; //FRD 302000 @mitesh@05092024
                        $data->is_rnc = 1;
                        $data->fvf_main_field_rnc_name = "Repeated NC";
                        $data->is_info_display_view = 1;

                        if ($question_1) {
                            $data->qvalue = $question_1 . " - QUALITY";
                            $data->mainFieldInfo1 = $mainFieldInfo1_1;
                            $data->mainFieldInfo2 = $mainFieldInfo2_1;
                            $data->mainFieldInfo3 = $mainFieldInfo3_1;
                            $data->mainFieldInfo4 = $mainFieldInfo4_1;
                            $data->mainFieldInfo5 = $mainFieldInfo5_1;
                            $data->queSpec3 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec3Col_1) . $row)->getFormattedValue() ?? '');
                            $data->queSpec5 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec5Col_1) . $row)->getFormattedValue() ?? '');

                            //$data->criticalPointMapping = (in_array($data->queSpec5,$staticCriticalPointCheckText)) ? 1 : 0;
                            $data->criticalPointMapping = 0; //Critical Point Mapping Flag Disabled - FRD 302000 @mitesh@05092024

                            //Set Information Color based on Important Item(F Column Value) - FRD 302000 @mitesh@05092024
                            $informationTextColor = isset($staticCriticalPointCheckText[$data->queSpec5]) ? $staticCriticalPointCheckText[$data->queSpec5] : '';

                            #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                            $data->is_question_json = $this->getQuestionJson($data, $informationTextColor);

                            $data->globalTagId = 29;
                            $questionID = $this->insertQuestion($data);

                            #Save Dropdown Answers
                            $queAnswer = new stdClass();
                            $queAnswer->questionId = $questionID;
                            $queAnswer->fieldType = $staticFieldType;
                            $queAnswer->answerOption = $staticDropDownAnswers;

                            $this->insertQuestionAnswer($queAnswer);
                            //echo "questionID = ".$questionID."<br>";
                        }
                        $currentProcessName = $processName;
                        // }
                    }
                }

                #Part 2
                $currentProcessName = "";

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {
                        // for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
                        // {
                        #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                        
                        //@mitesh@17092026#PqcsLegendsEofMerge
                        $isMerged = $this->isPqcsLegendsEndMergedRow($worksheet, $row);
                        //log_message('error',"Chunk Part 2 - Checking merged row for = ".'A'.$row.':U'.$row);
                        if($isMerged)
                        {
                            //log_message('error',"Chunk Part 2 - breaking for = ".'A'.$row.':U'.$row);    
                            break;
                        }
                        
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getFormattedValue() ?? '');
                        if (!$processName) {
                            // break;
                            //log_message("error",'Data Insertion 2 - Skipping for = '.'A'.$row.':'.$highestColumn.$row);
                            continue;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getFormattedValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id,false,"",true,"Mark section as NA");
                        }

                        $question_2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($questionColumn_2) . $row)->getFormattedValue() ?? '');

                        $mainFieldInfo1_2 = $specifiedValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($specifiedValue_2) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo2_2 = $inspectedByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectedBy_2) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo3_2 = $inspectedMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionMethod_2) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo4_2 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionFrquency_2) . $row)->getFormattedValue() ?? '');
                        $mainFieldInfo5_2 = $dataFromTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($dataFrom_2) . $row)->getFormattedValue() ?? '');

                        $data = new stdClass();
                        $data->fvf_main_form_id = $fvf_main_form_id;
                        $data->section_id = $sectionID;
                        $data->fieldType = $staticFieldType;
                        $data->queSpec1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec1Col) . $row)->getFormattedValue() ?? '');
                        $data->queSpec2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec2Col) . $row)->getFormattedValue() ?? '');
                        $data->queSpec4 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec4Col) . $row)->getFormattedValue() ?? '');

                        $data->is_na = 1;
                        $data->fvf_main_field_na_name = "Not Applicable";//@mitesh@25022026
                        $data->is_not_audited = 1;//@mitesh@25022026
                        $data->fvf_main_field_not_audited_name = "Not Audited";//@mitesh@25022026
                        $data->is_answer_remark = 1;
                        $data->image_attachment = 1;
                        $data->show_external_view_flag = 1;

                        $data->is_improvement = 0;
                        $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                        $data->number_value_label = "Actual Value"; //FRD 302000 @mitesh@05092024
                        $data->is_rnc = 1;
                        $data->fvf_main_field_rnc_name = "Repeated NC";
                        $data->is_info_display_view = 1;

                        if ($question_2) {
                            $data->qvalue = $question_2 . " - MANUFACTURING";
                            $data->mainFieldInfo1 = $mainFieldInfo1_2;
                            $data->mainFieldInfo2 = $mainFieldInfo2_2;
                            $data->mainFieldInfo3 = $mainFieldInfo3_2;
                            $data->mainFieldInfo4 = $mainFieldInfo4_2;
                            $data->mainFieldInfo5 = $mainFieldInfo5_2;
                            $data->queSpec3 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec3Col_2) . $row)->getFormattedValue() ?? '');
                            $data->queSpec5 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec5Col_2) . $row)->getFormattedValue() ?? '');

                            //$data->criticalPointMapping = (in_array($data->queSpec5,$staticCriticalPointCheckText)) ? 1 : 0;
                            $data->criticalPointMapping = 0; //Critical Point Mapping Flag Disabled - FRD 302000 @mitesh@05092024

                            //Set Information Color based on Important Item(F Column Value) - FRD 302000 @mitesh@05092024
                            $informationTextColor = isset($staticCriticalPointCheckText[$data->queSpec5]) ? $staticCriticalPointCheckText[$data->queSpec5] : '';

                            #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                            $data->is_question_json = $this->getQuestionJson($data, $informationTextColor);

                            $data->globalTagId = 30;
                            $questionID = $this->insertQuestion($data);

                            #Save Dropdown Answers
                            $queAnswer = new stdClass();
                            $queAnswer->questionId = $questionID;
                            $queAnswer->fieldType = $staticFieldType;
                            $queAnswer->answerOption = $staticDropDownAnswers;

                            $this->insertQuestionAnswer($queAnswer);
                            //echo "questionID = ".$questionID."<br>";
                        }
                        $currentProcessName = $processName;
                        //}
                    }
                }

                /*
                #### Save General Highlight
                */

                $generalSectionName = "General Highlights";
                // $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id,false,"",true,"Mark section as NA");
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id,false,"",false,"");

                $generalSectionQuestion = $this->getGeneralHighlightQuestion();
                foreach ($generalSectionQuestion as $question) {
                    $data = new stdClass();
                    $data->fvf_main_form_id = $fvf_main_form_id;
                    $data->section_id = $sectionID;
                    $data->fieldType = $question['question_type'];
                    $data->qvalue = $question['question_name'];
                    $data->queSpec1 = "";
                    $data->queSpec2 = "";
                    $data->queSpec3 = "";
                    $data->queSpec4 = "";
                    $data->mainFieldInfo1 = "";
                    $data->mainFieldInfo2 = "";
                    $data->mainFieldInfo3 = "";
                    $data->mainFieldInfo4 = "";
                    $data->mainFieldInfo5 = "";
                    $data->criticalPointMapping = 0; //Updated with 0 on 16072025 as confirmed with Shivam Rastogi //Enable Critical Point Mapping Check - FRD 302000 @mitesh@05092024 
                    $data->is_na = 0;
                    $data->is_answer_remark = 1;
                    $data->image_attachment = 0; //Enable Image Attachment Check - FRD 302000 @mitesh@05092024
                    $data->enable_attachment = 2; //@mitesh@11022026#EnableAttachmentForGeneralHeighlights => 2 = Enable Attachment for with Non mandatory
                    $data->show_external_view_flag = 1;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
                    $data->is_repeat_question = 1; //@mitesh@11022026#RepeatQuestionForGeneralHeighlights
                    $data->repeat_question_label = "Repeat Question"; //@mitesh@11022026#RepeatQuestionForGeneralHeighlights
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $questionID = $this->insertQuestion($data);

                    //@mitesh@16072024 - Save Static Dropdown Answers for General Highlight Section
                    if ($questionID && $question['question_type'] == 'Dropdown') {
                        $staticCheckboxValues = [
                            "Drawing/Specification Change",
                            "Quality Improvement",
                            "New SCP/New Location/New Line/Offloading by HMCL",
                            "Material Change/Alternate Material",
                            "Sub-SCP Change/Location Change",
                            "Manufacturing Method Change",
                            "Die/Mould Change",
                            "Restart of SCP & Parts after discontinuation for Twelve Months",
                            "Manufacturing Process Sequence Change",
                            "Packing Change (With or without Transportation Method Change)",
                            "Offloading By Tier 1 And Tier 2 SCPs",
                            "Same Line/Jigs/Fixtures/Dies shifting to new Location"
                        ];
                        //@gunjan@12082025 - Add dropdown values fot Crital Point Question
                        if($question['question_name'] == 'Critical Point')
                        {
                            $staticDropDownAnswers = [
                            "OK" => [
                                'question' => [],
                                'is_notok_flag' => null,
                                'is_option_remark_required' => 0,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                            ],
                            "NG" => [
                                //@gunjan@01092025 - Relation question is not required for Critical Point question
                                // 'question' => [
                                //     'question_name' => 'IPPT Conditions',
                                //     'answer_type' => 'Checkbox',
                                //     'answer_values' => $staticCheckboxValues
                                // ],
                                'is_notok_flag' => 1,
                                'is_option_remark_required' => 1,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                                //'nc_form'=>'PQCS_NG_CAPA_FORM'
                            ],
                            "OK - OPFI" => [
                                'question' => [],
                                'is_notok_flag' => 1,
                                'is_option_remark_required' => 1,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                                //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                            ],
                            // "Not Needed" => [
                            //     'question' => [],
                            //     'is_notok_flag' => null,
                            //     'is_option_remark_required' => 0,
                            //     'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            //     'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                            // ]
                        ];
                        }
                        else{
                            $staticDropDownAnswers = [
                                "OK" => [ //@mitesh@11022025#No replaced with NG
                                    'question' => [],
                                    'is_notok_flag' => null,
                                    'is_option_remark_required' => 0,
                                    'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                    'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                                ],
                                "NG" => [ //@mitesh@11022025#Yes replaced with OK
                                    'question' => [
                                        'question_name' => 'IPPT Conditions',
                                        'answer_type' => 'Checkbox',
                                        'answer_values' => $staticCheckboxValues
                                    ],
                                    'is_notok_flag' => 1,
                                    'is_option_remark_required' => 1,
                                    'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                    'is_color_flag' => '#ff7d7d', #mitesh16072024 - Color hex code
                                    //'nc_form'=>'PQCS_NG_CAPA_FORM'
                                ],
                                "OK - OPFI" => [
                                    'question' => [],
                                    'is_notok_flag' => 1,
                                    'is_option_remark_required' => 1,
                                    'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                    'is_color_flag' => '#fce49c', #mitesh16072024 - Color hex code
                                    //'nc_form'=>'PQCS_OK-OPFI_CAPA_FORM'
                                ],
                            ];
                        }
                        //@end
                        

                        #Save Dropdown Answers
                        $queAnswer = new stdClass();
                        $queAnswer->questionId = $questionID;
                        $queAnswer->fieldType = $question['question_type'];
                        $queAnswer->answerOption = $staticDropDownAnswers;
                        $this->insertQuestionAnswer($queAnswer);
                    }
                    //end@mitesh@16072024 - Save Static Dropdown Answers for General Highlight Section

                }
                /*
                #### End - Save General Section
                */
                //echo "Done";die;
                //$this->session->set_flashdata('success', 'Excel Imported Successfully');

                //start@mitesh@18082025#PQCS_Create_Checksheet - Create New Checksheet if fvf_main_question_specification_fifth contains "CTQ/CTP"
                //Get all the question which fvf_main_question_specification_fifth (Question Specification 5th) contains "CTQ/CTP"

                /* Code commented on 16-03-2026 - It will prevent dynamic checksheet generation part
                //CTQ
                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'CTQ'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'CTQ');
                
                //CTP
                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'CTP'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'CTP');                
                
                //P
                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'P'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'P');                
                //end@mitesh@18082025 - Create New Checksheet if fvf_main_question_specification_fifth contains "CTQ/CTP"

                #@mitesh@13012026#PQCS3NewChecksheetModification
                $this->create_pqcs1_checksheet($fvf_main_form_id,true);

                $update_qr = array("is_pqcs_processed" => 1);
                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_qr);
                */
                
                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }

            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $errorMessage = 'Excel Imported failed. Error - ' . $e->getMessage();
                $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
            }

            //@uditprajapati@22072025 - upload excel file

            $file_type =  $this->input->post("file_type");

            if (!empty($file_type)) {
                $form_via_form_main_form = $this->db->query("SELECT *  FROM form_via_form_main_forms WHERE fvf_main_form_id =$fvf_main_form_id ")->result();

                $module_id = $form_via_form_main_form[0]->module_id;
                $company_id = $this->company_id;;
                // Construct dynamic upload path
                $uploadPath = FCPATH . "uploads/form_via_form/{$company_id}/{$module_id}/{$fvf_main_form_id}/pqcs-files/";
                //  echo $uploadPath;

                // Create folder recursively if not exists
                if (!is_dir($uploadPath)) {
                    mkdir($uploadPath, DIR_WRITE_MODE, true);
                }
                // Configure upload
                $config['upload_path'] = $uploadPath;
                $config['allowed_types'] = 'xls|xlsx';
                $config['max_size'] = 5120; // 5 MB
                $config['file_name'] = $file_type . '.xlsx'; // Unique file name

                $this->load->library('upload', $config);

                // Handle file upload
                if (!$this->upload->do_upload('question_excel_file')) {

                    //return $this->returnJson(["status" => 400, "message" => "File Upload Error: $error"]);
                }
                $uploadData = $this->upload->data();
            }


            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            $url =  site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id . '?backUrl=' . $backUrl;
            $message = "Excel Imported Successfully";
            $this->returnResponseExcelUpload($fvf_main_form_id,true,$message,$url);

        } else {
            $message = "Unauthorized Access";
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$message);
        }
    }

    public function processExcelNPD()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL || $_SERVER['HTTP_HOST'] == 'qa.dfos.co') {

            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            $uploadErrorMessage = $this->pqcsExcelUploadFailureMessage('question_excel_file');
            if ($uploadErrorMessage !== '') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, $uploadErrorMessage);
            }

            //@gunjan@16072024 - Validation added for PQCS1 and PQCS2 sheetname.
            $path = $_FILES["question_excel_file"]["tmp_name"];
            // $this->load->library("SpreadsheetLib");
            $sheet_name = 'PQCS_1';
            $sheet_name2 = 'PQCS_2';
            // $this->load->library("SpreadsheetLib");
            $object = IOFactory::load($path);

            $worksheet = $object->getSheetByName($sheet_name2);
            $worksheet1 = $object->getSheetByName($sheet_name);

            if(!$worksheet)
            {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet ' . $sheet_name2 . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)');
            }
            else if(!$worksheet1)
            {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet ' . $sheet_name . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)');
            }

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.');
            }

            //@mitesh@16092026#PQCSMergeStopColumn - use data column so empty styled columns (e.g. V) do not break A:U Legends separator detection
            $highestColumn = $worksheet->getHighestDataColumn() ?: $worksheet->getHighestColumn(); // Last column with data

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 1; $col <= $highestColumnIndex; $col++) { // Start from 1-based index
                $columnLetter = Coordinate::stringFromColumnIndex($col); // Convert index to column letter
                $cellValue = $worksheet->getCell($columnLetter . '1')->getValue(); // Use getCell with coordinate
                if (!empty($cellValue)) {
                    $first_filled_column = $columnLetter; // Set first filled column
                    break;
                }
            }
            // validation to check first cell must be A and it should not be blank
            if ($worksheet->getCell('A1')->getValue() == '') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet must be start with A1 column and it cannot be blank');
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column A
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = trim((string) $worksheet->getCell('A' . $row->getRowIndex())->getFormattedValue());

                // Check if the cell in column A is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            //@mitesh@07102026#NpdPqcs2SheetValidation - same PQCS_2 row rules as processExcel; NPD still redirects with a flash error
            for ($row = 7; $row <= $highestRow; $row++) {
                if ($this->isPqcsLegendsEndMergedRow($worksheet, $row)) {
                    break;
                }

                $rowError = $this->validateNpdPqcs2DataRow($worksheet, $row);
                if ($rowError === 'skip') {
                    continue;
                }
                if ($rowError !== '') {
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, $rowError);
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
            }
            // ini_set('display_errors', '1');
            // ini_set('display_startup_errors', '1');
            // error_reporting(E_ALL);
            $sheet = $object->getActiveSheet();
            $hasHiddenRows = false;
            $hasHiddenColumns = false;

            // validation to Check hidden rows
            foreach ($sheet->getRowIterator() as $row) {
                $rowIndex = $row->getRowIndex();
                if ($sheet->getRowDimension($rowIndex)->getVisible() === false) {
                    $hasHiddenRows = true;
                    break;
                }
            }
            // Handle validation result
            if ($hasHiddenRows) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Excel file contains hidden rows or columns.');
            }

            $this->db->trans_start();
            try {
                /*
                #### Save General Section
                */

                $generalSectionName = "General Details";
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

                $generalSectionQuestion = $this->getGeneralSectionQuestionNPD();
                foreach ($generalSectionQuestion as $question) {
                    $data = new stdClass();
                    $data->fvf_main_form_id = $fvf_main_form_id;
                    $data->section_id = $sectionID;
                    $data->fieldType = $question['question_type'];
                    $data->qvalue = $question['question_name'];
                    $data->queSpec1 = "";
                    $data->queSpec2 = "";
                    $data->queSpec3 = "";
                    $data->queSpec4 = "";
                    $data->mainFieldInfo1 = "";
                    $data->mainFieldInfo2 = "";
                    $data->mainFieldInfo3 = "";
                    $data->mainFieldInfo4 = "";
                    $data->mainFieldInfo5 = "";
                    $data->criticalPointMapping = 0;
                    $data->is_na = 0;
                    $data->is_answer_remark = 0;
                    $data->image_attachment = 0;
                    $data->show_external_view_flag = 0;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $this->insertQuestion($data);
                }
                /*
                #### End - Save General Section
                */

                //$path = $_FILES["question_excel_file"]["tmp_name"];

                //$this->load->library("SpreadsheetLib");
                //$object = IOFactory::load($path);

                /*
                #### Tier-II Supplier Confirmation - Start -10062024
                # Read worksheet 1 - Suggested PQCS 1
                */

                $partNo = 12; #Column L from Sheet 1
                $partName = 13; #Column M from Sheet 1
                $info1 = 15; #O column from Sheet 1
                $info2 = 16; #P column from Sheet 1
                $info3 = 17; #Q column from Sheet 1
                $info4 = 18; #R column from Sheet 1
                $info5 = 19; #S column from Sheet 1

                $staticFieldType = "Dropdown";

                $staticDropDownAnswers = [
                    "OK" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 0,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#86B953' #mitesh16072024 - Color hex code
                    ],
                    "NG" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                    ]
                ];

                $sectionName = "Tier-II Supplier Confirmation";
                $sectionID = $this->getSectionId($sectionName, $fvf_main_form_id);
                //$worksheet = $object->getSheet(0); // Index 1 represents the second sheet
                $sheet_name = 'PQCS_1';
                $worksheet = $object->getSheetByName($sheet_name);
                $highestRow = $worksheet->getHighestRow();

                $supplierValueTitle = trim($worksheet->getCell("O6")->getValue());
                $locationByTitle = trim($worksheet->getCell("P6")->getValue());
                $rawMaterialMethodTitle = trim($worksheet->getCell("Q6")->getValue());
                $supplierRMSourceTitle = trim($worksheet->getCell("R6")->getValue());
                $rmLocationTitle = trim($worksheet->getCell("S6")->getValue());

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {

                        //for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
                        // {
                        $partNoValue = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($partNo) . $row)->getValue() ?? '');
                        $partNameValue = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($partName) . $row)->getValue() ?? '');
                        $mainFieldInfo1_1 = $supplierValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info1) . $row)->getValue() ?? '');
                        $mainFieldInfo2_1 = $locationByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info2) . $row)->getValue() ?? '');
                        $mainFieldInfo3_1 = $rawMaterialMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info3) . $row)->getValue() ?? '');
                        $mainFieldInfo4_1 = $supplierRMSourceTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info4) . $row)->getValue() ?? '');
                        $mainFieldInfo5_1 = $rmLocationTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($info5) . $row)->getValue() ?? '');

                        $data = new stdClass();
                        $data->fvf_main_form_id = $fvf_main_form_id;
                        $data->section_id = $sectionID;
                        $data->fieldType = $staticFieldType;

                        $data->queSpec1 = "";
                        $data->queSpec2 = "";
                        $data->queSpec4 = "";

                        $data->is_na = 0;
                        $data->is_answer_remark = 0;
                        $data->image_attachment = 1;
                        $data->show_external_view_flag = 0;

                        $data->is_improvement = 0;
                        $data->is_number_value = 0;
                        $data->is_rnc = 0;
                        $data->is_info_display_view = 1;

                        if ($partNoValue || $partNameValue) {
                            $questionTitle = ($partNoValue ? $partNoValue . " - " : "") . $partNameValue;
                            $data->qvalue = $questionTitle;
                            $data->mainFieldInfo1 = $mainFieldInfo1_1;
                            $data->mainFieldInfo2 = $mainFieldInfo2_1;
                            $data->mainFieldInfo3 = $mainFieldInfo3_1;
                            $data->mainFieldInfo4 = $mainFieldInfo4_1;
                            $data->mainFieldInfo5 = $mainFieldInfo5_1;

                            $data->criticalPointMapping = 0;
                            $data->is_na = 0;
                            $data->globalTagId = 29;
                            #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                            $data->is_question_json = $this->getQuestionJson($data);
                            $questionID = $this->insertQuestion($data);

                            #Save Dropdown Answers
                            $queAnswer = new stdClass();
                            $queAnswer->questionId = $questionID;
                            $queAnswer->fieldType = $staticFieldType;
                            $queAnswer->answerOption = $staticDropDownAnswers;

                            $this->insertQuestionAnswer($queAnswer);
                            //echo "questionID = ".$questionID."<br>";
                        } else {
                            break;
                        }
                        // }
                    }
                }

                /*
                #### Tier-II Supplier Confirmation - End
                */

                //$worksheet = $object->getSheet(1); // Index 1 represents the second sheet
                $sheet_name = 'PQCS_2';
                $worksheet = $object->getSheetByName($sheet_name);
                $highestRow = $worksheet->getHighestRow();
                $currentProcessName = "";

                #StaticColumns
                $processColumn = 3; #C Column
                $seqOfProcessColumn = 1; #A Column

                $questionColumn_1 = 8; #H - Control Item
                $questionColumn_2 = 15;

                $specifiedValue_1 = 9;
                $specifiedValue_2 = 16;

                $inspectedBy_1 = 10;
                $inspectedBy_2 = 17;

                $inspectionMethod_1 = 11;
                $inspectionMethod_2 = 18;

                $inspectionFrquency_1 = 12;
                $inspectionFrquency_2 = 19;

                $dataFrom_1 = 13;
                $dataFrom_2 = 20;

                $queSpec1Col = 5; #E-Trouble Mode
                $queSpec2Col = 4; #D-Cycle Time

                $queSpec3Col_1 = 2; #B-Machine Name/Type
                $queSpec3Col_2 = 2; #B-Machine Name/Type

                $queSpec4Col = 21; #Details of Process/Sketch
                $queSpec5Col_1 = 6; #F-Important Term
                $queSpec5Col_2 = 14; #N-Important Term

                $staticCriticalPointCheckText = [
                    "CTQ" => '#FF0000',
                    "CTS" => '#23DC02',
                    "CTP" => '#FFC000',
                    "P" => '#5C7AA9',
                ];

                $staticFieldType = "Dropdown";

                $specifiedValueTitle = trim($worksheet->getCell("I5")->getValue());
                $inspectedByTitle = trim($worksheet->getCell("J5")->getValue());
                $inspectedMethodTitle = trim($worksheet->getCell("K5")->getValue());
                $inspecttionFrequencyTitle = trim($worksheet->getCell("L5")->getValue());
                $dataFromTitle = trim($worksheet->getCell("M5")->getValue());

                $staticCheboxValues = [
                    '1. Adequacy of Product / Process Parameters & Insp Freq',
                    '2. Adherence',
                    '3. Manpower Adequacy',
                    '4. Poka Yoke & its validation',
                    '5. Set up approval.',
                    '6. Insp Method (Gauges / Masters)',
                    '7. Handling /Ergonomics',
                    '8. Daily Maint / PM  (M/c / Jig / Fixture / Die )',
                    '9. CP / CPK (CTQs)',
                    '10. Rejection %',
                    '11. Data Recording',
                    '12. Other Reason (Please Specify in Remarks/Observations)',
                ];

                $staticDropDownAnswers = [
                    "OK" => [
                        'question' => [],
                        'is_notok_flag' => null,
                        'is_option_remark_required' => 0,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                    ],
                    "NG" => [
                        'question' => [
                            'question_name' => 'Category of NCs',
                            'answer_type' => 'Checkbox',
                            'answer_values' => $staticCheboxValues
                        ],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                    ]
                    /*
                    * * OK - OPFI option commented as per requirement @mitesh@02092025
                    *
                    "OK - OPFI" => [
                        'question' => [
                            'question_name' => 'Category of NCs',
                            'answer_type' => 'Checkbox',
                            'answer_values' => $staticCheboxValues,
                            'is_notok_flag' => 1
                        ],
                        'is_notok_flag' => 1,
                        'is_option_remark_required' => 1,
                        'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                        'is_color_flag' => '#fce49c' #mitesh16072024 - Color hex code
                    ]
                    */
                ];

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {

                        //for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
                        // {
                        #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getValue() ?? '');
                        if (!$processName) {
                            break;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                        }

                        $question_1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($questionColumn_1) . $row)->getValue() ?? '');

                        $mainFieldInfo1_1 = $specifiedValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($specifiedValue_1) . $row)->getValue() ?? '');
                        $mainFieldInfo2_1 = $inspectedByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectedBy_1) . $row)->getValue() ?? '');
                        $mainFieldInfo3_1 = $inspectedMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionMethod_1) . $row)->getValue() ?? '');
                        $mainFieldInfo4_1 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionFrquency_1) . $row)->getValue() ?? '');
                        $mainFieldInfo5_1 = $dataFromTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($dataFrom_1) . $row)->getValue() ?? '');

                        // echo "<pre>";
                        // echo "Section Name = ".$processName."<br>";
                        // echo "Question 1 = ".$question_1."<br>";
                        // echo "Question 2 = ".$question_2."<br><br>";  

                        $data = new stdClass();
                        $data->fvf_main_form_id = $fvf_main_form_id;
                        $data->section_id = $sectionID;
                        $data->fieldType = $staticFieldType;

                        $data->queSpec1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec1Col) . $row)->getValue() ?? '');
                        $data->queSpec2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec2Col) . $row)->getValue() ?? '');
                        $data->queSpec4 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec4Col) . $row)->getValue() ?? '');

                        $data->is_na = 1;
                        $data->is_answer_remark = 1;
                        $data->image_attachment = 1;
                        $data->show_external_view_flag = 1;

                        $data->is_improvement = 0;
                        $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                        $data->number_value_label = "Actual Value"; //FRD 302000 @mitesh@05092024
                        $data->is_rnc = 1;
                        $data->is_info_display_view = 1;

                        if ($question_1) {
                            $data->qvalue = $question_1 . " - QUALITY";
                            $data->mainFieldInfo1 = $mainFieldInfo1_1;
                            $data->mainFieldInfo2 = $mainFieldInfo2_1;
                            $data->mainFieldInfo3 = $mainFieldInfo3_1;
                            $data->mainFieldInfo4 = $mainFieldInfo4_1;
                            $data->mainFieldInfo5 = $mainFieldInfo5_1;
                            $data->queSpec3 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec3Col_1) . $row)->getValue() ?? '');
                            $data->queSpec5 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec5Col_1) . $row)->getValue() ?? '');

                            //$data->criticalPointMapping = (in_array($data->queSpec5,$staticCriticalPointCheckText)) ? 1 : 0;
                            $data->criticalPointMapping = 0; //Critical Point Mapping Flag Disabled - FRD 302000 @mitesh@05092024

                            //Set Information Color based on Important Item(F Column Value) - FRD 302000 @mitesh@05092024
                            $informationTextColor = isset($staticCriticalPointCheckText[$data->queSpec5]) ? $staticCriticalPointCheckText[$data->queSpec5] : '';

                            #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                            $data->is_question_json = $this->getQuestionJson($data, $informationTextColor);

                            $data->globalTagId = 29;
                            $questionID = $this->insertQuestion($data);

                            #Save Dropdown Answers
                            $queAnswer = new stdClass();
                            $queAnswer->questionId = $questionID;
                            $queAnswer->fieldType = $staticFieldType;
                            $queAnswer->answerOption = $staticDropDownAnswers;

                            $this->insertQuestionAnswer($queAnswer);
                            //echo "questionID = ".$questionID."<br>";
                        }
                        $currentProcessName = $processName;
                        // }
                    }
                }

                #Part 2
                $currentProcessName = "";

                $chunkSize = 100;  // Set the chunk size (number of rows to process at a time)
                $startRow = 7;  // Starting row
                $endRow = $highestRow;  // Highest row (you should already have this value from your code)

                for ($chunkStart = $startRow; $chunkStart <= $endRow; $chunkStart += $chunkSize) {
                    // Calculate the chunk end row
                    $chunkEnd = min($chunkStart + $chunkSize - 1, $endRow);
                    // Process the rows from $chunkStart to $chunkEnd
                    for ($row = $chunkStart; $row <= $chunkEnd; $row++) {
                        // for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
                        // {
                        #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getValue() ?? '');
                        if (!$processName) {
                            break;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                        }

                        $question_2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($questionColumn_2) . $row)->getValue() ?? '');

                        $mainFieldInfo1_2 = $specifiedValueTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($specifiedValue_2) . $row)->getValue() ?? '');
                        $mainFieldInfo2_2 = $inspectedByTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectedBy_2) . $row)->getValue() ?? '');
                        $mainFieldInfo3_2 = $inspectedMethodTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionMethod_2) . $row)->getValue() ?? '');
                        $mainFieldInfo4_2 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($inspectionFrquency_2) . $row)->getValue() ?? '');
                        $mainFieldInfo5_2 = $dataFromTitle . " - " . trim($worksheet->getCell(Coordinate::stringFromColumnIndex($dataFrom_2) . $row)->getValue() ?? '');

                        $data = new stdClass();
                        $data->fvf_main_form_id = $fvf_main_form_id;
                        $data->section_id = $sectionID;
                        $data->fieldType = $staticFieldType;
                        $data->queSpec1 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec1Col) . $row)->getValue() ?? '');
                        $data->queSpec2 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec2Col) . $row)->getValue() ?? '');
                        $data->queSpec4 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec4Col) . $row)->getValue() ?? '');

                        $data->is_na = 1;
                        $data->is_answer_remark = 1;
                        $data->image_attachment = 1;
                        $data->show_external_view_flag = 1;

                        $data->is_improvement = 0;
                        $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                        $data->number_value_label = "Actual Value"; //FRD 302000 @mitesh@05092024
                        $data->is_rnc = 1;
                        $data->is_info_display_view = 1;

                        if ($question_2) {
                            $data->qvalue = $question_2 . " - MANUFACTURING";
                            $data->mainFieldInfo1 = $mainFieldInfo1_2;
                            $data->mainFieldInfo2 = $mainFieldInfo2_2;
                            $data->mainFieldInfo3 = $mainFieldInfo3_2;
                            $data->mainFieldInfo4 = $mainFieldInfo4_2;
                            $data->mainFieldInfo5 = $mainFieldInfo5_2;
                            $data->queSpec3 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec3Col_2) . $row)->getValue() ?? '');
                            $data->queSpec5 = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($queSpec5Col_2) . $row)->getValue() ?? '');

                            //$data->criticalPointMapping = (in_array($data->queSpec5,$staticCriticalPointCheckText)) ? 1 : 0;
                            $data->criticalPointMapping = 0; //Critical Point Mapping Flag Disabled - FRD 302000 @mitesh@05092024

                            //Set Information Color based on Important Item(F Column Value) - FRD 302000 @mitesh@05092024
                            $informationTextColor = isset($staticCriticalPointCheckText[$data->queSpec5]) ? $staticCriticalPointCheckText[$data->queSpec5] : '';

                            #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                            $data->is_question_json = $this->getQuestionJson($data, $informationTextColor);

                            $data->globalTagId = 30;
                            $questionID = $this->insertQuestion($data);

                            #Save Dropdown Answers
                            $queAnswer = new stdClass();
                            $queAnswer->questionId = $questionID;
                            $queAnswer->fieldType = $staticFieldType;
                            $queAnswer->answerOption = $staticDropDownAnswers;

                            $this->insertQuestionAnswer($queAnswer);
                            //echo "questionID = ".$questionID."<br>";
                        }
                        $currentProcessName = $processName;
                        //}
                    }
                }

                /*
                #### Save General Highlight
                */

                $generalSectionName = "General Highlights";
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

                $generalSectionQuestion = $this->getGeneralHighlightQuestionNPD();
                foreach ($generalSectionQuestion as $question) {
                    $data = new stdClass();
                    $data->fvf_main_form_id = $fvf_main_form_id;
                    $data->section_id = $sectionID;
                    $data->fieldType = $question['question_type'];
                    $data->qvalue = $question['question_name'];
                    $data->queSpec1 = "";
                    $data->queSpec2 = "";
                    $data->queSpec3 = "";
                    $data->queSpec4 = "";
                    $data->mainFieldInfo1 = "";
                    $data->mainFieldInfo2 = "";
                    $data->mainFieldInfo3 = "";
                    $data->mainFieldInfo4 = "";
                    $data->mainFieldInfo5 = "";
                    $data->criticalPointMapping = 1; //Enable Critical Point Mapping Check - FRD 302000 @mitesh@05092024
                    $data->is_na = 0;
                    $data->is_answer_remark = 0;
                    $data->image_attachment = 1; //Enable Image Attachment Check - FRD 302000 @mitesh@05092024
                    $data->show_external_view_flag = 0;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $this->insertQuestion($data);
                }
                /*
                #### End - Save General Section
                */
                //echo "Done";die;
                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }
                $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
                $this->returnResponseExcelUpload($fvf_main_form_id, true, 'Excel Imported Successfully', site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id . '?backUrl=' . $backUrl);
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Excel Imported failed. Error - ' . $e->getMessage());
            }
        } else {
            $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Something went wrong');
        }
    }
    //@end

    public function getGeneralSectionQuestion()
    {
        $question = [
            //@gunjan@19062025 - question commented for PQCS2 for general section
            // [
            //     'question_name' => 'Company Name (V. Code)',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Audit location',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Day and Date of Audit',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Factory Name',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Model Name',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Part Name',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Part No',
            //     'question_type' => 'Textbox',
            // ], //@end
            [
                'question_name' => 'Auditees Name',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => "Auditee's Position",
            //     'question_type' => 'Textbox',
            // ],
            [
                'question_name' => 'Auditor Name',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => "Auditor's Position",
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Objective',
            //     'question_type' => 'Textbox',
            // ],
        ];
        return $question;
    }

    //@gunjan@23062025 - Added new QAV Checklist section for PQCS2
    public function getQAVChecklistQuestion()
    {
        $question = [
            [
                'question_name' => 'Previous QAV-2 Closure verification',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Incoming Quality - Tier2 Supplier audit plan / Child part layout inspection / Sub supplier source approval verification',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Past failure (Market / HMCL) actions verification for particular part and overall supplier parts.',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Supplier inhouse rejection/rework monitoring system',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Preventive maintenance system (Plan Vs actual adherence, record verification)',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Gauges / Instruments calibration system & verification',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Layout L3 adherence plan & report verification',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'PFE/COP/Type approval verification',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => "Verification of Traceability marking (Safety critical & emission) as per HMCS-Z-0003",
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Latest rev. drawing / ECN confirmation',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => "PokaYoke (Installed vs Working status)",
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Process capability (Plan Vs Actual monitoring)',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Millipore (Plan vs actual verification)',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Material handling condition',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Store FIFO and storage condition',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'System for supplying spare parts to GPC',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Self trials by suppliers - MIN. 3 Trials to be verified (For Multisourcing specially)',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Minimum Trial Lot presence of HMCL - 100 NOS (For Multisourcing specially)',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'PDI Reports Check',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'PQCS Adequacy Check',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Quality Gate Inspection Check',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => 'Is the final product traceable upto raw material/BOP?',
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => "Is the BOP traceable to the supplier's date of manufacturing and dispatch?",
                'question_type' => 'Dropdown',
            ],
            [
                'question_name' => "Are traceability records maintained?",
                'question_type' => 'Dropdown',
            ]
        ];
        return $question;
    }
    //@end - QAV Checklist Section

    public function getGeneralHighlightQuestion()
    {
        $question = [
            [
                'question_name' => 'Other Observations',//@mitesh@09052026-Changed from Critical Point to Other Observations
                //'question_type' => 'Textbox', @gunjan@07082025 - code commented by gunjan
                'question_type' => 'Dropdown', // @gunjan@07082025 - Added answer type dropdown in place 
            ],
            [
                'question_name' => 'IPPT Violation',
                'question_type' => 'Dropdown', 
            ]
        ];
        return $question;
    }

    //@gunjan@04042025 - Pqcs static Question for NPD
    public function getGeneralSectionQuestionNPD()
    {
        $question = [
            [
                'question_name' => 'Vendor Code',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => 'Audit location',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Day and Date of Audit',
            //     'question_type' => 'Textbox',
            // ],
            [
                'question_name' => 'Vendor Name',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => 'Model Name',
            //     'question_type' => 'Textbox',
            // ],
            [
                'question_name' => 'Part Name',
                'question_type' => 'Textbox',
            ],
            [
                'question_name' => 'Part No',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => 'Auditees Name',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => "Auditee's Position",
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Auditor Name',
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => "Auditor's Position",
            //     'question_type' => 'Textbox',
            // ],
            // [
            //     'question_name' => 'Objective',
            //     'question_type' => 'Textbox',
            // ],
        ];
        return $question;
    }

    public function getGeneralHighlightQuestionNPD()
    {
        $question = [
            [
                'question_name' => 'Summary Fields',
                'question_type' => 'Textbox',
            ],
            // [
            //     'question_name' => 'IPPT Violation',
            //     'question_type' => 'Textbox',
            // ]
        ];
        return $question;
    }
    //@end

    public function getSectionId($processName, $fvf_main_form_id, $isRepeatSection = false, $repeatSectionLabel = "", $isSectionNa = false, $sectionNaLabel= "")
    {
        $processName = trim($processName);

        $recordExist = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_sections",
            array(
                "fvf_section_name" => $processName,
                "fvf_main_form_id" => $fvf_main_form_id,
                "deleted_at" => '0000-00-00 00:00:00'
            ),
            "fvf_section_id"
        );

        if (!$recordExist) {
            $insertSection = array(
                "fvf_section_name" => $processName,
                "fvf_main_form_id" => $fvf_main_form_id,
                "created_at" => CURRENT_DATETIME
            );

            if($isRepeatSection){
                $insertSection['is_repeat_section'] = 1;
                $insertSection['is_repeat_label'] = $repeatSectionLabel;
            }

            if($isSectionNa){
                $insertSection['is_section_na'] = 1;
                $insertSection['section_na_label'] = $sectionNaLabel;
            }

            $sectionID = $this->Sitefunction->insertData(
                "form_via_form_main_sections",
                $insertSection
            );
        } else {
            $sectionID = $recordExist->fvf_section_id;
        }

        $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, array('order_sequence' => $sectionID));

        return $sectionID;
    }

    public function insertQuestion($data)
    {
        $insertQuestion = array(
            "fvf_main_form_id" => $data->fvf_main_form_id,
            "fvf_section_id" => $data->section_id,
            "global_tag_id" => isset($data->globalTagId) ? $data->globalTagId : "",
            "fvf_main_field_name" => trim($data->qvalue),
            "fvf_main_field_info" => $data->mainFieldInfo1,
            "fvf_main_field_nc_name" => "",
            "fvf_main_field_na_name" => isset($data->fvf_main_field_na_name) ? $data->fvf_main_field_na_name : "", //@mitesh@25022026
            "is_not_audited" => isset($data->is_not_audited) ? $data->is_not_audited : 0, //@mitesh@25022026
            "fvf_main_field_not_audited_name" => isset($data->fvf_main_field_not_audited_name) ? $data->fvf_main_field_not_audited_name : "", //@mitesh@25022026
            "fvf_main_field_mask_name" => "",

            "fvf_main_question_specification_first" => $data->queSpec1,
            "fvf_main_question_specification_second" => $data->queSpec2,
            "fvf_main_question_specification_third" => isset($data->queSpec3) ? $data->queSpec3 : "",
            "fvf_main_question_specification_fourth" => $data->queSpec4,
            "fvf_main_question_specification_fifth" => isset($data->queSpec5) ? $data->queSpec5 : "",

            "is_nc_label_first" => 0,
            "is_nc_label_second" => 0,
            "is_nc_label_third" => 0,
            "is_nc_label_fourth" => 0,

            "fvf_main_field_type" => $data->fieldType,
            "scoring_min_range" => 0,
            "scoring_max_range" => 0,
            "scoring_step_range" => 0,
            "is_critical_point_mapping" => $data->criticalPointMapping, #1 or 0
            "show_external_view_flag" => $data->show_external_view_flag, //open

            "image_attachment" => $data->image_attachment, //open
            "is_camera_only" => 0,
            "is_answer_image" => 0,
            "image_attachment_mandatory" => 0,
            "question_resources" => '',
            "question_material" => '',
            "question_user" => '',
            "is_answer_remark" => $data->is_answer_remark, //open
            "is_nc_flag" => 0,
            "is_improvement" => $data->is_improvement, //change-23may
            "is_rnc" => $data->is_rnc, //change-23may
            "fvf_main_field_rnc_name" => isset($data->fvf_main_field_rnc_name)?$data->fvf_main_field_rnc_name:'RNC', //@mitesh@26032026
            "is_task_completion_image_required" => 0,
            "is_dynamic_completion_date" => 0,
            "is_autofill_answer" => 0,
            "is_value" => NULL,
            "api_url" => isset($data->api_url)?$data->api_url:NULL,
            "api_param_name" => isset($data->api_param_name)?$data->api_param_name:NULL,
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
            "fvf_main_field_info2" => $data->mainFieldInfo2,
            "fvf_main_field_info3" => $data->mainFieldInfo3,
            "fvf_main_field_info4" => $data->mainFieldInfo4,
            "fvf_main_field_info5" => $data->mainFieldInfo5,
            "is_question_json" => $data->is_question_json,
            "is_number_value" => $data->is_number_value, //Change-23May,
            "number_value_label" => isset($data->number_value_label) ? $data->number_value_label : '', //Change as per FRD 302000 @mitesh@05092024
            "is_info_display_view" => $data->is_info_display_view, //Change-23May
            "api_view_type" => isset($data->api_view_type)?$data->api_view_type:NULL,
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
            "is_na" => $data->is_na, //open
            "is_countermeasure_required" => 0,
            "is_targetdate_required" => 0,
            "is_nc_hold" => NULL,
            "is_qrcode_answer" => 0,
            //#vipin@10Apr2023
            "is_qrcode_showalert" => 0,
            "qr_linked_checksheet_id" => '',
            "qr_linked_question_id" => '',
            "radio_viewtype" => 0,
            "is_outrange_nc_enabled" => 0, //@kiran@25072025-Default off outrange NC flag
            "is_repeat_question" => isset($data->is_repeat_question) ? $data->is_repeat_question : 0, //@mitesh@11022026#RepeatQuestionForGeneralHeighlights
            "repeat_question_label" => isset($data->repeat_question_label) ? $data->repeat_question_label : NULL, //@mitesh@11022026#RepeatQuestionForGeneralHeighlights
            "enable_attachment" => isset($data->enable_attachment) ? $data->enable_attachment : 0, //@mitesh@11022026#EnableAttachmentForGeneralHeighlights
            "created_at" => CURRENT_DATETIME
        );

        $questionId = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields", $insertQuestion);

        $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $questionId, array('order_sequence' => $questionId));

        return $questionId;
    }

    public function insertQuestionAnswer($queAnswer)
    {
        $this->db->where('fvf_main_field_id', $queAnswer->questionId);
        $this->db->where('fvf_main_field_type !=', $queAnswer->fieldType);
        $this->db->delete('form_via_form_main_field_options');

        $answersArray = $queAnswer->answerOption;

        foreach ($answersArray as $dKey => $dvalue) {
            $ncFormId = null;
            if(isset($dvalue['nc_form']) && $dvalue['nc_form'])
            {
                $ncFormId = $this->getNcFormId($dvalue['nc_form']);
            }
            $insertOption = array(
                "fvf_main_field_option_name" => trim($dKey),
                "fvf_main_field_type" => $queAnswer->fieldType,
                "fvf_main_field_id" => $queAnswer->questionId,
                "is_notok_flag" => $dvalue['is_notok_flag'], //change-23May => 1 for On
                "enable_color_code_flag" => isset($dvalue['enable_color_code_flag']) ? $dvalue['enable_color_code_flag'] : 0,
                "is_color_flag" => isset($dvalue['is_color_flag']) ? $dvalue['is_color_flag'] : 0,
                "fvf_main_field_option_value" => null,
                "is_option_remark_required" => isset($dvalue['is_option_remark_required']) ? $dvalue['is_option_remark_required'] : 0,
                "option_nc_form_id" => $ncFormId,
                "created_at" => CURRENT_DATETIME
            );

            $insertedOption = $this->Sitefunction->insertData("form_via_form_main_field_options", $insertOption);

            if (isset($dvalue['question']) && !empty($dvalue['question'])) {
                foreach ($dvalue as $fvfKey => $fvfMainOptQue) {
                    if ($fvfKey == 'question') {
                        //log_message("error","PQCS2:A = ".json_encode($fvfMainOptQue));
                        if(isset($fvfMainOptQue[0]) && is_array($fvfMainOptQue[0]))
                        {
                            foreach($fvfMainOptQue as $singleQuestion)
                            {
                                //log_message("error","PQCS2:B = ".json_encode($singleQuestion));
                                $this->addHiddenQuestionOptions($queAnswer,$insertedOption,$singleQuestion);
                            }
                        }
                        else
                        {
                            $this->addHiddenQuestionOptions($queAnswer,$insertedOption,$fvfMainOptQue);
                        }
                    }
                }
            }
        }

        return true;
    }
    ##End of Code by Mitesh Panchal 08 April 2024

    public function addHiddenQuestionOptions($queAnswer,$insertedOption,$fvfMainOptQue,$level=2,$inserted_option=NULL)
    {
        //log_message("error","PQCS2:C = ".json_encode($fvfMainOptQue));
        $insertQuestion = array(
            "question_id" => $queAnswer->questionId,
            "option_id" => $level==2?$insertedOption:NULL,
            "rel_opt_question_id" => $level==3?$insertedOption:NULL,
            "rel_option_id" => $level==3?$inserted_option:NULL,
            "opt_question_name" => $fvfMainOptQue['question_name'],
            "answer_type" => $fvfMainOptQue['answer_type'],
            "scoring_min_range" => "",
            "scoring_max_range" => "",
            "scoring_step_range" => "",
            "opt_question_status" => 0,
            "image_attachment_mandatory" => 0,
        );

        $fvfMainOptQueId = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions", $insertQuestion);

        foreach ($fvfMainOptQue['answer_values'] as $answer=>$nextLevelQuestion) {
            $insertAnswer = array(
                "ans_opt_question_name" => is_string($answer)?$answer:$nextLevelQuestion,
                "ans_opt_question_value" => 0,
                "answer_type" => $fvfMainOptQue['answer_type'],
                "opt_question_id" => $fvfMainOptQueId
            );
            $inserted_option = $this->Sitefunction->insertData("form_via_form_main_fields_opt_question_options", $insertAnswer);

            //3rd level hidden question
            if(!empty($nextLevelQuestion) && is_array($nextLevelQuestion)){
                //log_message("error","PQCS2:D = ".json_encode($nextLevelQuestion));
                $this->addHiddenQuestionOptions($queAnswer,$fvfMainOptQueId,$nextLevelQuestion,3,$inserted_option);
            }
        }
    }

    public function PqcsNdpExcelUpload()
    {
        try {
            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
            $uploadErrorMessage = $this->pqcsExcelUploadFailureMessage('ndp_excel_file');
            if ($uploadErrorMessage !== '') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, $uploadErrorMessage);
            }

            // Get linked information form id against main form id (same form the upload screen uses)
            $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "' AND is_informationform='1' ORDER BY fvf_main_form_id DESC LIMIT 1)")->result();
            $linkedFormID = isset($linkedFormResult[0]->fvf_main_form_id) ? $linkedFormResult[0]->fvf_main_form_id : 0;

            if(!$linkedFormID)
            {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Please upload information form questions using standard excel upload');
            }

            // Check entry in audit table for linked form
            $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at='0000-00-00 00:00:00' AND fvf_main_form_id='" . $linkedFormID . "'")->num_rows(); #NPD_PQCS_DELETE_AND_REUPLOAD

            // uploaded File name
            $path = $_FILES["ndp_excel_file"]["tmp_name"];

            // ini_set('display_errors', '1');
            // ini_set('display_startup_errors', '1');
            // error_reporting(E_ALL);

            // $this->load->library("SpreadsheetLib");
            $object = IOFactory::load($path);
            $sheet_name = 'PQCS_1';
            $worksheet = $object->getSheetByName($sheet_name);

            if(!$worksheet)
            {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet ' . $sheet_name . ' not found in the Excel file. Pleae check the shee name (case sensitive, Space are not allowed)');
            }

            if (!$object->sheetNameExists($sheet_name)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet ' . $sheet_name . ' not found in the Excel file.');
            }

            //@mitesh@16092026#PQCSMergeStopColumn - use data column so empty styled columns (e.g. V) do not break A:U Legends separator detection
            $highestColumn = $worksheet->getHighestDataColumn() ?: $worksheet->getHighestColumn(); //last column with data

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $columnLetter = Coordinate::stringFromColumnIndex($col);
                $cellValue = $worksheet->getCell($columnLetter . '1')->getFormattedValue();
                if (!empty($cellValue)) {
                    $first_filled_column = $columnLetter;
                    break;
                }
            }
            //end

            // validation to check first cell must be A and it should not be blank
            //if($worksheet->getCell($first_filled_column.'1')->getFormattedValue()=='' || $first_filled_column!='A' )
            if ($worksheet->getCell('A1')->getFormattedValue() == '' || $first_filled_column != 'A') {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Sheet must be start with A1 column and it cannot be blank and cannot be merged');
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='A' || $highestColumn!='T')
            // {
            //     $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Data must be entered between column A to S'); 
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
            // }

            //@gunjan@06082025 - Added validation for Modle,Part Name, Part No, Class, Rev No, Source, Critical Grade, Rev Date, Location 
                $modelValue = $worksheet->getCell('B1')->getValue();
                if (empty($modelValue)) {
                    // Handle error: B1 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row B1 cannot be blank in column B for Model.');
                }

                $partName = $worksheet->getCell('B2')->getValue();
                if (empty($partName)) {
                    // Handle error: B2 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row B2 cannot be blank in column B for Part Name.');
                }

                $partNo = $worksheet->getCell('B3')->getValue();
                if (empty($partNo)) {
                    // Handle error: B3 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row B3 cannot be blank in column B for Part No.');
                }

                $class = $worksheet->getCell('D1')->getValue();
                if (empty($class)) {
                    // Handle error: D1 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row D1 cannot be blank in column D for Class.');
                }

                $revNo = $worksheet->getCell('D2')->getValue();
                if (empty($revNo)) {
                    // Handle error: D2 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row D2 cannot be blank in column D for Revision No.');
                }

                $source = $worksheet->getCell('D3')->getValue();
                if (empty($source)) {
                    // Handle error: D3 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row D3 cannot be blank in column D for Source');
                }

                $criticalGrade = $worksheet->getCell('F1')->getValue();
                if (empty($criticalGrade)) {
                    // Handle error: F1 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row F1 cannot be blank in column F for Critical grade');
                }

                $revDate = $worksheet->getCell('F2')->getValue();
                if (empty($revDate)) {
                    // Handle error: F2 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row F2 cannot be blank in column F for Rev Date');
                }

                $location = $worksheet->getCell('F3')->getValue();
                if (empty($location)) {
                    // Handle error: F3 colunm is blank
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row F3 cannot be blank in column F for Location');
                }
                //@gunjan@06082025 - end

            // Define the range to check for merged cells (A1 to F3)
            $startCell = 'A1';
            $endCell = 'F3';

            if ($this->isAnyCellMerged($worksheet, $startCell, $endCell, $path, $sheet_name)) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            }
            //@gunjan@01112025 - commented validation code for date column
            // $cellValue = $worksheet->getCell('F2')->getFormattedValue();
            // $date = DateTime::createFromFormat('d-m-Y', $cellValue); //@gunjan@04062025 - Updated validation code for date column
            // $cellValue = $date->format('Ymd');
            // if (!empty($cellValue) && !is_numeric($cellValue)) {
            //     // Handle error: Not a valid date in column F
            //     $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Row F2 does not contain a valid date in column F.');
            //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            //     exit;
            // }

            // $cellValue1 = $worksheet->getCell('P4')->getFormattedValue();
            // $date = DateTime::createFromFormat('d-m-Y', $cellValue1); //@gunjan@04062025 - Updated validation code for date column
            // $cellValue1 = $date->format('Ymd');
            // if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            //     // Handle error: Not a valid date in column F
            //     $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            //     exit;
            // }
            //@gunjan@01112025 - end

            //Validation to check Revision history Serial no 
            $revisionSerialNo = $worksheet->getCell('G7')->getFormattedValue();
            if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
                // Handle error: Not a valid date in column F
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            }

            //Validation to check Part Purchase Serial no 
            $partPurchaseSerialNo = $worksheet->getCell('K7')->getFormattedValue();
            if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
                // Handle error: Not a valid date in column F
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            }

            // Validation to check date column for revision history 
            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column I
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('G' . $row->getRowIndex())->getFormattedValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            // Start processing from row 7 in column I to check validation for revision history date
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column I in the current row
                $columnI_value = $worksheet->getCell('I' . $row)->getFormattedValue();
                $serialNo_value = $worksheet->getCell('G' . $row)->getFormattedValue();

                // Check if column G value is blank or null
                if (empty($serialNo_value)) {
                    break; // Exit the loop if column I value is blank
                }
                //@gunjan@01112025 - commented validation code for date column
                // if ($columnI_value != '') {
                //     $date = DateTime::createFromFormat('d-m-Y', $columnI_value); //@gunjan@04062025 - Updated validation code for date column
                //     $columnI_value = $date->format('Ymd');
                //     if (!is_numeric($columnI_value)) {
                //         // Handle error: Not a valid date in column I for revision history
                //         $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Revision History date not contain a valid date in column I.');
                //         echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                //         exit;
                //     }
                // }
                //@gunjan@01112025 - end
            }
            //@end

            // Define the range to check for merged cells (G6 to filled data) for Revision History 
            $revisionStartCell = 'G6';
            $revisionCell = $row - 1;
            $revisionEndCell = 'J' . $revisionCell;

            if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History');
            }
            //@end 

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('K' . $row->getRowIndex())->getFormattedValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('K' . $row)->getFormattedValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'K' . $row;
                    $getCellNo = $row + '3';  // get complaint handling serial no cell
                    if ($worksheet->getCell('K' . $getCellNo)->getFormattedValue() != '1') {
                        $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    }

                    // validation to check complaint handling date
                    for ($row1 = $getCellNo; $row1 <= $highestRow; $row1++) {
                        // Get value of column I in the current row
                        $columnI_value = $worksheet->getCell('L' . $row1)->getFormattedValue();
                        $serialNo_value = $worksheet->getCell('K' . $row1)->getFormattedValue();

                        // Check if column G value is blank or null
                        if (empty($serialNo_value)) {
                            break; // Exit the loop if column I value is blank
                        }

                        //@gunjan@01112025 - commented validation code for date column
                        // if ($columnI_value != '') {
                        //     $date1 = DateTime::createFromFormat('d/m/Y', $columnI_value); //@gunjan@04062025 - Updated validation code for date column
                        //     $columnI_value1 = $date->format('Ymd');
                        //     if (!is_numeric($columnI_value1)) {
                        //         // Handle error: Not a valid date in column I for revision history
                        //         $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Complaint History date not contain a valid date in column L.');
                        //         echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        //         exit;
                        //     }
                        // }
                        //@gunjan@01112025 - end
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }

                //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
                if ($worksheet->getCell('K' . $row)->getFormattedValue() == 'COMPLAINT HANDLING') {
                    $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: One blank row is required before Complaint Handling.');
                }
                //@end

            }
            //@end

            // Define the range to check for merged cells (G6 to filled data) for Part Purchase
            $complaintCellNo = $getCellNo - 1;
            $complaintStartCell = 'K' . $complaintCellNo;
            $complaintCell = $row1 - 1;
            $complaintEndCell = 'M' . $complaintCell;

            if ($this->isAnyCellMerged($worksheet, $complaintStartCell, $complaintEndCell, $path, $sheet_name)) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            }
            //@end 

            // Define the range to check for merged cells (G6 to filled data) for Part Purchase
            $partPurchaseStartCell = 'K6';
            $partPurchaseCell = $row - 1;
            $partPurchaseEndCell = 'S' . $partPurchaseCell;

            if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            }

            $sheet = $object->getActiveSheet();
            $hasHiddenRows = false;
            $hasHiddenColumns = false;

            // validation to Check hidden rows
            foreach ($sheet->getRowIterator() as $row) {
                $rowIndex = $row->getRowIndex();
                if ($sheet->getRowDimension($rowIndex)->getVisible() === false) {
                    $hasHiddenRows = true;
                    break;
                }
            }
            // Handle validation result
            if ($hasHiddenRows) {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Error: Excel file contains hidden rows or columns.');
            }
            //@end

            $searchString = "Specify NPD Level if any? (L30 or L45) - Mandatory";
            foreach ($sheet->getRowIterator() as $row) {
                $rowIndex = $row->getRowIndex();  // Get row index

                // Loop through each cell in the current row
                foreach ($sheet->getRowIterator($rowIndex)->current()->getCellIterator() as $cell) {
                    $cellValue = $cell->getFormattedValue();  // Get cell value

                    // Check if the cell value matches the search string
                    if (stripos($cellValue, $searchString) !== false) {
                        // Content found in this row
                        $found = true;
                        $ndpColumn = $rowIndex;
                        //echo "Content found in row: " . $rowIndex . "<br/>";
                        break 2;  // Exit both loops
                    }
                }
            }


            if ($getAuditCount <= '0') {
                $insert_section = array(
                    "module_id" => $this->module_id,
                    "user_id" => $this->user_id,
                    "fvf_main_form_id" => $linkedFormID,
                    "nc_id" => null,
                    "nc_audit_id" => null,
                    "approve_status" => '0',
                    "approval_type" => '0',
                    "approved_at" => '0000-00-00 00:00:00',
                    "approver_id" => '0',
                    "approver_remark" => '',
                    "site_id" => '0',
                    "plant_id" => '0',
                    "area_id" => '0',
                    "line_id" => '0',
                    "resource_id" => '0',
                    "resource_question" => null,
                    "subresource_id" => '0',
                    "subresource_question" => '',
                    "sku_question" => '',
                    "proxydate_question" => '',
                    "proxy_date" => CURRENT_DATETIME,
                    "sku_id" => '0',
                    "form_resource" => null,
                    "form_material" => null,
                    "fvf_qrcode_id" => null,
                    "auditor_signature" => '',
                    "fvf_schedule_id" => '0',
                    "fvf_schedule_interval_id" => null,
                    "is_draft_save" => '1',
                    "alarm_notification_id" => '0',
                    "alarm_type" => '',
                    "is_hide_inserted" => '0',
                    "audit_duration" => '00:00:00',
                    "form_unique_number" => '',
                    "created_at" => CURRENT_DATETIME,
                    "updated_at" => CURRENT_DATETIME, //@gunjan@20092024 - added current date in updated date column to resolve update date issue in pqcs1
                    "deleted_at" => '0000:00:00 00:00:00',
                    "open_url_status" => '0',
                    "mqtt_mould_status" => '0',
                    "nc_level_monitor_mail" => '0',
                    "is_secondary_audit" => '0',
                    "linked_mainaudit_id" => '0',
                    "platform_type" => '1' // @gunjan@24092024 - add platform_type = 1 for web
                );

                $auditID = $this->Sitefunction->insertData("form_via_form_main_audits", $insert_section);

                //Get Audit Id
                // $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));#NPD_PQCS_DELETE_AND_REUPLOAD
                // $auditID = $auditIDDetails['0']->fvf_main_audit_id;#NPD_PQCS_DELETE_AND_REUPLOAD
                // Get Questions for PQCS in reference of linked form

                $linkedFormResult = $this->db->query("SELECT f.*, s.fvf_section_name,s.is_repeat_section
                                                        FROM form_via_form_main_fields f
                                                        JOIN form_via_form_main_forms m ON f.fvf_main_form_id = m.fvf_main_form_id
                                                        JOIN form_via_form_main_sections s ON f.fvf_section_id = s.fvf_section_id
                                                        WHERE m.linked_main_form = '" . $fvf_main_form_id . "' AND f.deleted_at='0000-00-00 00:00:00'")->result();
                // uploaded File name
                // $path = $_FILES["question_excel_file"]["tmp_name"];

                // $this->load->library("SpreadsheetLib");
                // $object = IOFactory::load($path);
                // //$worksheet = $object->getActiveSheet();
                // $worksheet = $object->getSheetByName('PQCS_1');

                $i = 1;
                $currentYearMonth = date('Y-m'); // Outputs: "2024-06" (assuming current date is June 2024)
                foreach ($linkedFormResult as $optKey => $values) {

                    //model audit answer
                    if ($i == 1) {
                        $answer = trim($worksheet->getCell('B1')->getFormattedValue()); //model audit answer
                    }
                    //class audit answer
                    else if ($i == 2) {
                        $answer = trim($worksheet->getCell('D1')->getFormattedValue()); //class audit answer
                    }
                    // criticalGrade audit answer
                    else if ($i == 3) {
                        $answer = trim($worksheet->getCell('F1')->getFormattedValue()); // criticalGrade audit answer
                    }
                    // partno audit answer
                    else if ($i == 4) {
                        $answer = trim($worksheet->getCell('B3')->getFormattedValue()); // partno audit answer
                    }
                    // part name audit answer
                    else if ($i == 5) {
                        $answer = trim($worksheet->getCell('B2')->getFormattedValue()); // part name audit answer
                    }
                    // source audit answer
                    else if ($i == 6) {
                        $answer = trim($worksheet->getCell('D3')->getFormattedValue()); // source audit answer
                    }
                    // location audit answer
                    else if ($i == 7) {
                        $answer = trim($worksheet->getCell('F3')->getFormattedValue()); // location audit answer
                    }
                    // revision no audit answer
                    else if ($i == 8) {
                        $answer = trim($worksheet->getCell('D2')->getFormattedValue()); // revision no audit answer
                    }
                    // revision date audit answer
                    else if ($i == 9) {
                        $excelDate = trim($worksheet->getCell('F2')->getFormattedValue());  // revision date audit answer
                        if (strpos($excelDate, '.') !== false) {
                            $answer = $excelDate;
                        } else {
                            if ($excelDate != '') {
                                $unixDate = ($excelDate - 25569) * 86400;
                                //$answer = gmdate("d-m-Y", $unixDate);
                                $answer = $excelDate; //@gunjan@04062025 - Updated validation code for date column
                            } else {
                                $answer = '';
                            }
                        }
                        //  $typeIs = gettype($answer);
                        //  echo $typeIs;

                    }
                    // process flow diagram audit answer
                    else if ($i == 10) {
                        $answer = '';  // process flow diagram audit answer
                    }
                    // condition for PARTS PURCHASED FROM OUTSIDE VENDOR/ OFFLOADED PROCESS SUPPLIERS section
                    else if ($i >= 11 && $i <= 18) {
                        $j = 7;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 11) {
                                $sNo = 'K' . $j;
                                $rowname = 'L' . $j; //part no for raw materials
                            } else if ($i == 12) {
                                $sNo = 'K' . $j;
                                $rowname = 'M' . $j; //part name for raw materials
                            } else if ($i == 13) {
                                $sNo = 'K' . $j;
                                $rowname = 'N' . $j; //qty for raw materials
                            } else if ($i == 14) {
                                $sNo = 'K' . $j;
                                $rowname = 'O' . $j; //supplier for raw materials
                            } else if ($i == 15) {
                                $sNo = 'K' . $j;
                                $rowname = 'P' . $j; //location for raw materials
                            } else if ($i == 16) {
                                $sNo = 'K' . $j;
                                $rowname = 'Q' . $j; //raw material for raw materials
                            } else if ($i == 17) {
                                $sNo = 'K' . $j;
                                $rowname = 'R' . $j; //supplier rm source for raw materials
                            } else {
                                $sNo = 'K' . $j;
                                $rowname = 'S' . $j; //rm location for raw materials
                            }
                            $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            $sNo = trim($worksheet->getCell($sNo)->getFormattedValue());
                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                //     echo "<pre>";
                                // print_r($insert_answer);
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j++;
                        }
                    }
                    // condition for complaint handling section
                    else if ($i >= 19 && $i <= 22) {

                        $val = 7;
                        $nonEmptyValue = true;
                        while ($nonEmptyValue) {
                            if ($worksheet->getCell('K' . $val)->getFormattedValue() != '') {
                                $j1 = $val;
                                //$val++; 
                            } else {
                                $nonEmptyValue = false;
                                $j1 = $val;
                            }
                            $val++;
                        }
                        //echo $j1+3;die;

                        //$j1 = 22;
                        $j1 = $j1 + 3;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 19) {
                                $sNo = 'K' . $j1;
                                $rowname = 'L' . $j1; //date for complaint handling
                                $excelDate = trim($worksheet->getCell($rowname)->getFormattedValue()); // DATE: audit answer
                                if (strpos($excelDate, '.') !== false) {
                                    $answer = $excelDate;
                                } else {
                                    if ($excelDate != '') {
                                        $unixDate = ($excelDate - 25569) * 86400;
                                        //$answer = gmdate("d-m-Y", $unixDate);
                                        $date = DateTime::createFromFormat('d/m/Y', $excelDate); //@gunjan@04062025 - Updated validation code for date column
                                        $answer = $date->format('d-m-y');
                                    } else {
                                        $answer = '';
                                    }
                                }
                            } else if ($i == 20) {
                                $sNo = 'K' . $j1;
                                $rowname = 'N' . $j1; //part name for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            } else if ($i == 21) {
                                $sNo = 'K' . $j1;
                                $rowname = 'P' . $j1; //problem for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            } else {
                                $sNo = 'K' . $j1;
                                $rowname = 'M' . $j1; //part no for complaint handling
                                $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            }
                            //$answer = trim($worksheet->getCell($rowname)->getFormattedValue()); 
                            $sNo = trim($worksheet->getCell($sNo)->getFormattedValue());
                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                                //     echo "<pre>";
                                // print_r($insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j1++;
                        }
                    }
                    // condition for Revision History handling section
                    else if ($i >= 23 && $i <= 25) {
                        $j2 = 7;

                        $addingValue = true;
                        while ($addingValue) {
                            if ($i == 23) {
                                $sNo = 'G' . $j2;
                                $rowname = 'H' . $j2; //revision no for revision history
                                $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            } else if ($i == 24) {
                                $sNo = 'G' . $j2;
                                $rowname = 'I' . $j2; //revision date for revision history
                                $excelDate = trim($worksheet->getCell($rowname)->getFormattedValue());  // revision date audit answer
                                if (strpos($excelDate, '.') !== false) {
                                    $answer = $excelDate;
                                } else {

                                    if ($excelDate != '') {
                                        $unixDate = ($excelDate - 25569) * 86400;
                                        //$answer = gmdate("d-m-Y", $unixDate);
                                        $answer = $excelDate; //@gunjan@04062025 - Updated validation code for date column
                                    } else {
                                        $answer = '';
                                    }
                                }
                            } else {
                                $sNo = 'G' . $j2;
                                $rowname = 'J' . $j2; //remarks for revision history
                                $answer = trim($worksheet->getCell($rowname)->getFormattedValue());
                            }
                            //$answer = trim($worksheet->getCell($rowname)->getFormattedValue()); 
                            $sNo = trim($worksheet->getCell($sNo)->getFormattedValue());
                            //if($answer!='') {
                            if ($sNo != '') {
                                $insert_answer = array(
                                    "user_id" => $this->user_id,
                                    "fvf_main_audit_id" => $auditID,
                                    "fvf_main_form_id" => $linkedFormID,
                                    "fvf_section_id" => $values->fvf_section_id,
                                    "fvf_section_name" => $values->fvf_section_name,
                                    "fvf_main_field_id" => $values->fvf_main_field_id,
                                    "fvf_main_field_name" => $values->fvf_main_field_name,
                                    "fvf_main_field_type" => $values->fvf_main_field_type,
                                    "answer" => $answer,
                                    "answer_remark" => null,
                                    "answer_image" => null,
                                    "answer_number_value" => null,
                                    "answer_option_value" => '0',
                                    "is_nc_marked" => '0',
                                    "nc_remark" => '',
                                    "task_responsibility_id" => '0',
                                    "task_target_date" => '0000-00-00',
                                    "task_assigned_at" => null,
                                    "task_completion_at" => null,
                                    "task_status" => '0',
                                    "task_completion_date" => '0000-00-00',
                                    "task_completion_image" => null,
                                    "task_remark" => '',
                                    "task_submitted_date" => '0000-00-00',
                                    "fvf_main_field_option_id" => '0',
                                    "location_id" => '0',
                                    "workflow_type" => '0',
                                    "workflow_userids" => null,
                                    "task_accepted_date" => null,
                                    "is_improvement" => '0',
                                    "is_rnc" => '0',
                                    "is_na" => null,
                                    "is_value" => null,
                                    "is_value_approved" => '1',
                                    "is_value_approvedby" => null,
                                    "is_hide_question" => '0',
                                    "is_nc_hold" => null,
                                    "section_repeat_id" => null,
                                    "is_value_exit" => '0',
                                    "created_at" => CURRENT_DATETIME,
                                    "updated_at" => '0000:00:00 00:00:00',
                                    "deleted_at" => '0000:00:00 00:00:00',
                                    "open_url_status" => '0',
                                    "monthyear" => $currentYearMonth,
                                    "is_remark_checked" => '0',
                                    "marked_nc_type" => '0',
                                    "is_secondary_audit" => '0',
                                    "linked_mainaudit_id" => '0',
                                    "imgup_flag" => '0',
                                    "workflow_ncform_id" => null,
                                    "location_latlong" => null,
                                );
                                $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                                //     echo "<pre>";
                                // print_r($insert_answer);
                            } else {
                                $addingValue = false;
                            }
                            $j2++;
                        }
                    } elseif ($i == 26) {
                        //$answer = '';
                        $answer = trim($worksheet->getCell('G4')->getFormattedValue()); // TYPE OF PQCS audit answer
                    }
                    //@end

                    else if ($i == 27) {
                        $answer = trim($worksheet->getCell('P3')->getFormattedValue()); // DOC NO.: audit answer
                    } else if ($i == 28) {
                        $excelDate = trim($worksheet->getCell('P4')->getFormattedValue()); // DATE: audit answer
                        if (strpos($excelDate, '.') !== false) {
                            $answer = $excelDate;
                        } else {
                            if ($excelDate != '') {
                                $unixDate = ($excelDate - 25569) * 86400;
                                //$answer = gmdate("d-m-Y", $unixDate);
                                $answer = $excelDate;
                            } else {
                                $answer = '';
                            }
                        }
                    } else if ($i == 29) {
                        $answer = trim($worksheet->getCell('R3')->getFormattedValue()); // REV NO.: audit answer
                    } else if ($i == 30) {
                        $answer = trim($worksheet->getCell('O2')->getFormattedValue()); // FORMAT NO.: audit answer
                    }
                    //gunjan@12102024 - QAV Level L30/L45 
                    else if ($i == 31) {
                        $answer = ''; //QAV Level L30/L45 
                        //$answer = trim($worksheet->getCell('B'.$ndpColumn)->getFormattedValue());
                    } else {
                    }
                    //echo $answer.'<br>';
                    if ($answer != '') {
                        $insert_answer = array(
                            "user_id" => $this->user_id,
                            "fvf_main_audit_id" => $auditID,
                            "fvf_main_form_id" => $linkedFormID,
                            "fvf_section_id" => $values->fvf_section_id,
                            "fvf_section_name" => $values->fvf_section_name,
                            "fvf_main_field_id" => $values->fvf_main_field_id,
                            "fvf_main_field_name" => $values->fvf_main_field_name,
                            "fvf_main_field_type" => $values->fvf_main_field_type,
                            "answer" => $answer,
                            "answer_remark" => null,
                            "answer_image" => null,
                            "answer_number_value" => null,
                            "answer_option_value" => '0',
                            "is_nc_marked" => '0',
                            "nc_remark" => '',
                            "task_responsibility_id" => '0',
                            "task_target_date" => '0000-00-00',
                            "task_assigned_at" => null,
                            "task_completion_at" => null,
                            "task_status" => '0',
                            "task_completion_date" => '0000-00-00',
                            "task_completion_image" => null,
                            "task_remark" => '',
                            "task_submitted_date" => '0000-00-00',
                            "fvf_main_field_option_id" => '0',
                            "location_id" => '0',
                            "workflow_type" => '0',
                            "workflow_userids" => null,
                            "task_accepted_date" => null,
                            "is_improvement" => '0',
                            "is_rnc" => '0',
                            "is_na" => null,
                            "is_value" => null,
                            "is_value_approved" => '1',
                            "is_value_approvedby" => null,
                            "is_hide_question" => '0',
                            "is_nc_hold" => null,
                            "section_repeat_id" => null,
                            "is_value_exit" => '0',
                            "created_at" => CURRENT_DATETIME,
                            "updated_at" => '0000:00:00 00:00:00',
                            "deleted_at" => '0000:00:00 00:00:00',
                            "open_url_status" => '0',
                            "monthyear" => $currentYearMonth,
                            "is_remark_checked" => '0',
                            "marked_nc_type" => '0',
                            "is_secondary_audit" => '0',
                            "linked_mainaudit_id" => '0',
                            "imgup_flag" => '0',
                            "workflow_ncform_id" => null,
                            "location_latlong" => null,
                        );
                        // echo "<pre>";
                        // print_r($insert_answer);
                        $insertAnswers = $this->Sitefunction->insertData("form_via_form_main_audit_answers", $insert_answer);
                    }
                    $i++;
                }

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditID,'application/controllers/admin/form_via_form/FormViaFormMainQuestionController.php > PqcsNdpExcelUpload');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

                //die;
                $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID, "deleted_at" => "0000-00-00 00:00:00")); #NPD_PQCS_DELETE_AND_REUPLOAD
                $auditID = $auditIDDetails['0']->fvf_main_audit_id;
                $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
                $this->returnResponseExcelUpload($fvf_main_form_id, true, 'Excel Imported Successfully', site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl);
            } else {
                $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Something went wrong');
            }
        }
        catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {

            log_message('error', 'Excel Read Error: ' . $e->getMessage());
            $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Invalid or corrupted Excel file.');

        }
        catch (\mysqli_sql_exception $e) {

            log_message('error', 'DB Error: ' . $e->getMessage());
            $this->returnResponseExcelUpload($fvf_main_form_id, false, 'Database error occurred. Please try again.');

        }
        catch (Exception $e) {

            log_message('error', 'PQCS Upload Error: ' . $e->getMessage());
            $this->returnResponseExcelUpload($fvf_main_form_id, false, $e->getMessage());

        }
    }
    //@end

    //@mitesh@30112026#PqcsReuploadSameAsUpload - Hero department 2 delete uses the same SCP L1 check as the upload form
    private function userMayReuploadStandardPqcs($formId)
    {
        if ($_SERVER['HTTP_HOST'] !== HERO_URL) {
            return true;
        }

        $formId = (int) $formId;
        if ($formId <= 0) {
            return true;
        }

        $moduleRow = $this->db->query(
            "SELECT m.module_id, m.module_department
            FROM modules m
            INNER JOIN form_via_form_main_forms f ON f.module_id = m.module_id
            WHERE f.fvf_main_form_id = " . $formId
        )->row();

        if (!$moduleRow || (int) $moduleRow->module_department !== 2) {
            return true;
        }

        return $this->loggedInUserCanUploadPqcs((int) $moduleRow->module_id);
    }

    //@mitesh@30112026#PqcsReuploadSameAsUpload - same SCP L1 mapping as the excel upload page
    private function loggedInUserCanUploadPqcs($moduleId)
    {
        if ($_SERVER['HTTP_HOST'] === 'devn.dfos.co') {
            return true;
        }
        if ($_SERVER['HTTP_HOST'] !== HERO_URL) {
            return false;
        }

        $moduleId = (int) $moduleId;
        $getScpUser = $this->db->query("SELECT
                                            t.scp1_user_id
                                        FROM (
                                            SELECT
                                                f.fvf_main_audit_id,
                                                MAX(CASE WHEN f.fvf_main_field_id = 5450821 THEN f.fvf_main_field_option_id END) AS module_id,
                                                MAX(CASE WHEN f.fvf_main_field_id = 5450822 THEN f.fvf_main_field_option_id END) AS scp1_user_id
                                            FROM form_via_form_main_audit_answers f
                                            WHERE f.fvf_main_form_id = 75656
                                            AND f.deleted_at = '0000-00-00 00:00:00'
                                            GROUP BY f.fvf_main_audit_id
                                        ) t
                                        WHERE t.module_id = {$moduleId}
                                        AND t.scp1_user_id IS NOT NULL
                                        ORDER BY t.fvf_main_audit_id DESC
                                        LIMIT 1")->row();

        return !empty($getScpUser) && (int) $getScpUser->scp1_user_id === (int) $this->user_id;
    }

    //@mitesh@14042025#DeletePQCSWorkFlow
    public function deletePqcs($formId)
    {
        $status = "error";
        $message  = "Something went wrong! Please try again";

        if ($formId) {
            $formId = base64_decode($formId);

            //@mitesh@30112026#PqcsReuploadSameAsUpload - standard Hero PQCS delete follows upload access; delete steps unchanged
            if (!$this->userMayReuploadStandardPqcs($formId)) {
                $this->session->set_flashdata($status, "You cannot delete this PQCS because you do not have upload access.");
                redirect($_SERVER['HTTP_REFERER']);
                return;
            }

            $workflowApproveStatus = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "'")->row();

            //@mitesh@06102026#PqcsReuploadAcceptedStatus - same delete; Accepted (1) can re-upload, Rejected (2) cannot
            if ($workflowApproveStatus->workflow_approve_status != 2) #2 = Reject
            {
                $this->db->trans_start(); #StartTransaction

                $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $formId . "' and is_informationform='1' order by fvf_main_form_id desc limit 1)")->result();
                $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;
                $this->db->query("UPDATE form_via_form_main_audits SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_form_id='" . $linkedFormID . "'");
                $this->db->query("UPDATE form_via_form_main_audit_answers SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_form_id='" . $linkedFormID . "'");
                //@mitesh@22092026#NpdDeletePqcsDraftStatus - NPD module (dept 13; QA 70/71) -> NPD Draft (10); dept 2 PQCS stays Draft (3)
                $draftStatus = 3; #3 = Draft
                $moduleDeptRow = $this->db->query("SELECT module_department FROM modules WHERE module_id = (SELECT module_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "')")->row();
                $moduleDepartment = ($moduleDeptRow && isset($moduleDeptRow->module_department)) ? (int) $moduleDeptRow->module_department : 0;
                if (
                    ($_SERVER['HTTP_HOST'] === HERO_URL && $moduleDepartment === 13)
                    || ($_SERVER['HTTP_HOST'] === 'qa.dfos.co' && in_array($moduleDepartment, array(70, 71), true))
                ) {
                    $draftStatus = 10; #10 = NPD Draft
                }
                $this->db->query("UPDATE form_via_form_main_forms SET pqcs_confirmation = 0,workflow_approve_status=" . (int) $draftStatus . " WHERE fvf_main_form_id='" . $formId . "'");
                $this->db->query("UPDATE form_via_form_main_forms SET pqcs_linked_with = NULL,workflow_approve_status = previous_workflow_status WHERE pqcs_linked_with='" . $formId . "'"); //Delete all linkages with this form


                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForDeleteCompany($linkedFormID,'main_form_id');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

                //@mitesh@24082026#DeletePqcsSentForAcceptanceAudits
                // Main Form ID -> aa.fvf_main_field_option_id (global_tag_id = 210) -> fvf_main_audit_id
                $pqcsMainFormId = (int) $formId;
                if ($pqcsMainFormId > 0) {
                    $sentForAcceptanceAudits = $this->db->query("
                        SELECT DISTINCT a.fvf_main_audit_id
                        FROM form_via_form_main_fields ff
                        INNER JOIN form_via_form_main_audit_answers aa
                            ON ff.fvf_main_field_id = aa.fvf_main_field_id
                        INNER JOIN form_via_form_main_audits a
                            ON aa.fvf_main_audit_id = a.fvf_main_audit_id
                        WHERE ff.global_tag_id = 210
                            AND aa.fvf_main_field_option_id = '" . $pqcsMainFormId . "'
                            AND ff.deleted_at = '0000-00-00 00:00:00'
                            AND aa.deleted_at = '0000-00-00 00:00:00'
                            AND a.deleted_at = '0000-00-00 00:00:00'
                    ")->result();

                    if (!empty($sentForAcceptanceAudits)) {
                        foreach ($sentForAcceptanceAudits as $auditRow) {
                            $acceptanceAuditId = (int) $auditRow->fvf_main_audit_id;
                            if ($acceptanceAuditId <= 0) {
                                continue;
                            }

                            $this->db->query("UPDATE form_via_form_main_audits SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_audit_id = '" . $acceptanceAuditId . "'");
                            $this->db->query("UPDATE form_via_form_main_audit_answers SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_audit_id = '" . $acceptanceAuditId . "'");
                            $this->Sitefunction->addQueueForDeleteCompany($acceptanceAuditId, 'audit_id');
                        }
                    }
                }
                //end@mitesh@24082026#DeletePqcsSentForAcceptanceAudits

                // -- Step 1: Update form_via_form_main_fields_opt_questions
                $query = "UPDATE form_via_form_main_fields_opt_questions
                    SET deleted_at = '" . CURRENT_DATETIME . "'
                    WHERE option_id IN (
                        SELECT fvf_main_field_option_id 
                        FROM form_via_form_main_field_options 
                        WHERE fvf_main_field_id IN (
                            SELECT fvf_main_field_id 
                            FROM form_via_form_main_fields 
                            WHERE fvf_main_form_id = $formId
                        )
                    )
                ";
                $this->db->query($query);

                // -- Step 2: Update form_via_form_main_field_options
                $query = "UPDATE form_via_form_main_field_options
                    SET deleted_at = '" . CURRENT_DATETIME . "'
                    WHERE fvf_main_field_id IN (
                        SELECT fvf_main_field_id 
                        FROM form_via_form_main_fields 
                        WHERE fvf_main_form_id = $formId
                    );
                ";
                $this->db->query($query);

                //-- Step 3: Update form_via_form_main_fields
                $query = "UPDATE form_via_form_main_fields
                    SET deleted_at = '" . CURRENT_DATETIME . "'
                    WHERE fvf_main_form_id = $formId
                ";
                $this->db->query($query);

                //-- Step 4: Update form_via_form_main_sections
                $query = "UPDATE form_via_form_main_sections
                    SET deleted_at = '" . CURRENT_DATETIME . "'
                    WHERE fvf_main_form_id = $formId;
                ";
                $this->db->query($query);

                #Delete Dynamically Created Forms
                $query = "SELECT fvf_main_form_id FROM form_via_form_main_forms where parent_form_id = $formId AND deleted_at = '0000-00-00 00:00:00';";
                $dynamicForms = $this->db->query($query)->result_array();
                // echo "<pre>";
                // print_r($dynamicForms);
                // die;
                if ($dynamicForms) {
                    $deleteUp = ["deleted_at" => CURRENT_DATETIME];

                    foreach ($dynamicForms as $form) {
                        // Update main form
                        $this->db
                            ->where('fvf_main_form_id', $form['fvf_main_form_id'])
                            ->update('form_via_form_main_forms', $deleteUp);
                        
                        // Update linked forms
                        $this->db
                            ->where('linked_main_form', $form['fvf_main_form_id'])
                            ->update('form_via_form_main_forms', $deleteUp);
                            
                        //Update form_via_form_node_connector
                        $this->db
                            ->where('fvf_main_form_id', $form['fvf_main_form_id'])
                            ->update('form_via_form_node_connector', $deleteUp);
                    }
                }

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback(); #Rollback
                } else {
                    $this->db->trans_complete(); #Commit
                    $status = "success";
                    $message = "Deleted successfully";
                }
            } else {
                $message  = "You cannot delete this workflow because its status is not in the desired state.";
            }
        }

        $this->session->set_flashdata($status, $message);
        redirect($_SERVER['HTTP_REFERER']);
    }

    // @mitesh@23042025#SaveSectionImageNew
    function saveSectionImage()
    {
        $status = false;
        $message = "Something went wrong! Please try again";

        $section_id = $this->input->post('section_id');
        $fvf_main_form_id = $this->input->post('form_id');

        $section_image = false;
        $delete_existing_image = false;
        $delete_section_image_flag = $this->input->post("delete_section_image_flag");
        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/section_images/' . $this->module_id . "/" . $fvf_main_form_id . "/" . $section_id;

        $sectionData = [];
        if ($delete_section_image_flag) {
            $delete_existing_image = true;
            $sectionData['section_image'] = null;
        }

        if (isset($_FILES['section_image']) && $_FILES['section_image'] && $_FILES['section_image']['tmp_name']) {

            // Check if the uploaded file is an image
            $image_info = getimagesize($_FILES['section_image']['tmp_name']);

            if ($image_info !== false) {
                // It's an image
                $section_image = $this->ImageUpload->file_upload($upload_path, 'section_image');

                if ($section_image) {
                    $delete_existing_image = true;
                    $sectionData['section_image'] = $section_image;
                }
            }
        }

        if ($delete_existing_image) {
            $existingImage = $this->Sitefunction->fetchDataSingleRow(
                "form_via_form_main_sections",
                array("fvf_section_id" => $section_id),
                "section_image"
            );

            $old_image_path = $upload_path . '/' . $existingImage->section_image;
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
        }

        if ($sectionData) {
            $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $section_id, $sectionData);
            if ($sectionID) {
                $status = true;
                $message = "Section image uploaded successfully.";
            }
        } else {
            $status = false;
            $message = "No image data found to be upload";
        }

        echo json_encode(['success' => $status, 'message' => $message]);
    }

    // @mitesh@23042025#SaveSectionImageNew
    function deleteSectionImage()
    {
        $status = false;
        $message = "Something went wrong! Please try again";

        $section_id = $this->input->post('section_id');
        $fvf_main_form_id = $this->input->post('form_id');
        $upload_path = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/section_images/' . $this->module_id . "/" . $fvf_main_form_id . "/" . $section_id;
        $sectionData['section_image'] = null;

        $existingImage = $this->Sitefunction->fetchDataSingleRow(
            "form_via_form_main_sections",
            array("fvf_section_id" => $section_id),
            "section_image"
        );

        if ($existingImage) {
            $old_image_path = $upload_path . '/' . $existingImage->section_image;
            if (file_exists($old_image_path)) {
                unlink($old_image_path);
            }
        }

        $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $section_id, $sectionData);
        if ($sectionID) {
            $status = true;
            $message = "Section image deleted successfully.";
        }

        echo json_encode(['success' => $status, 'message' => $message]);
    }

    //@mitesh@18082025#PQCS_Create_Checksheet
    function getWorkFlowData()
    {
        $jsonString = '{
                        "drawflow": {
                            "Home": {
                                "data": {
                                    "1": {
                                        "id": 1,
                                        "name": "main_form",
                                        "data": {
                                            "name": "Main Form"
                                        },
                                        "class": "main_form",
                                        "html": "<div class=\"main_form\" id=\"check_sheet\"><div class=\"title-box\"><img src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/checksheet.png\" width=\"35px\" class=\"checksheetShow\" data-rel=1><div class=\"checksheet_model modal\" id=\"model_checksheet_1\" data-rel=1 >\n            <div class=\"modal-content\">\n              <span class=\"close\">×</span>\n              <!-- <hr/> -->\n              <div class=\"model-body\" style=\"padding: 0px !important;\">\n                <div class=\"form-group m-form__group\">\n                    <label>Form Name</label>\n                    <input type=\"text\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"password\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"text\" name=\"main_form_name[]\" id=\"main_form_name_1\" value=\"\" class=\"form-control\" data-value=\"\"> \n                </div>\n                <span>\n                    <p id=\"codenwdatanw\" style=\"color:red;display:none;\">Please enter form name</p>\n                </span>\n                <div class=\"form-group m-form__group\">\n                    <label class=\"form-label\">Form Type</label>\n                    <select class=\"form-control select2-hidden-accessible\" id=\"fvf_main_type\" name=\"fvf_main_type\" style=\"width: 100%;\" required=\"\" data-select2-id=\"fvf_main_type\" tabindex=\"-1\" aria-hidden=\"true\">\n                      <option value=\"0\" data-select2-id=\"5\">Regular</option>\n                      <option value=\"1\">Store</option>\n                    </select><span class=\"select2 select2-container select2-container--default\" dir=\"ltr\" data-select2-id=\"4\" style=\"width: 100%;\"><span class=\"selection\"><span class=\"select2-selection select2-selection--single\" role=\"combobox\" aria-haspopup=\"true\" aria-expanded=\"false\" tabindex=\"0\" aria-labelledby=\"select2-fvf_main_type-container\"><span class=\"select2-selection__rendered\" id=\"select2-fvf_main_type-container\" role=\"textbox\" aria-readonly=\"true\" title=\"Regular\">Regular</span><span class=\"select2-selection__arrow\" role=\"presentation\"><b role=\"presentation\"></b></span></span></span><span class=\"dropdown-wrapper\" aria-hidden=\"true\"></span></span>\n                </div>\n                <div class=\"form-group m-form__group\">\n                    <label>Control Number</label>\n                    <input type=\"text\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"password\" style=\"display:none\"><!-- @maulik@18092024 ##disableautofill-->\n                    <input type=\"text\" name=\"control_number\" value=\"\" id=\"control_number\" class=\"form-control\" required=\"\">\n                </div>\n                \n                <div class=\"form-group m-form__group\">\n                    <input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_sequence_wise_audit[]\" id=\"is_sequence_wise_audit_1\" value=\"1\" data-value=\"\">Enable Sequence Wise Audit\n                    <input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;margin-left: 10px;\" class=\"\" name=\"is_signature\" id=\"is_signature\" value=\"1\">Enable Signature\n                    <br><input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_section_wise_audit\" id=\"is_section_wise_audit\" value=\"1\">Enable Section Wise Audit\n                    <!-- <br><input type=\"checkbox\" style=\"width: 20px;height: 18px;margin-right: 8px;\" class=\"\" name=\"is_ncclose_mandatory\" id=\"is_ncclose_mandatory\" value=\"1\"  >Enable Mandatory NC Close -->\n\n                    <input type=\"checkbox\" name=\"is_hira_checksheet\" id=\"is_hira_checksheet\" value=\"1\" style=\"width: 20px;height: 18px;margin-right: 8px;margin-left: 25px;\">Is Hira Checksheet\n\n                </div>\n                <!-- NC TYPES ADDING FOR NEW STRUCTURE -->                <div class=\"form-group m-form__group ncTypesDiv\">\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px;\" class=\"\" name=\"nc_types\" value=\"1\" checked=\"\"><span>Along with NC</span>\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px;margin-left: 10px;\" class=\"\" name=\"nc_types\" value=\"2\"><span>Before NC</span>\n                  <input type=\"radio\" style=\"width: 18px;height: 15px;margin-right: 5px; margin-left: 15px;\" class=\"\" name=\"nc_types\" value=\"3\"><span>After NC</span>\n                </div>\n                <!-- END NC TYPES ADDING FOR NEW STRUCTURE -->\n\n                <input type=\"button\" name=\"btn\" value=\"Add\" class=\"btn btn-primary addChecksheet\" style=\"margin-top: 15px;\">\n              </div>\n           </div>\n        </div><span class=\"checksheetShowText ml-2\" data-rel=1>DICE<color class=\"grayColor\"></color></span> </div></div>",
                                        "typenode": false,
                                        "inputs": {},
                                        "outputs": {
                                            "output_1": {
                                                "connections": [
                                                    {
                                                        "node": "2",
                                                        "output": "input_1"
                                                    },
                                                    {
                                                        "node": "3",
                                                        "output": "input_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "pos_x": 176,
                                        "pos_y": 114
                                    },
                                    "2": {
                                        "id": 2,
                                        "name": "users",
                                        "data": {
                                            "name": "Users"
                                        },
                                        "class": "users",
                                        "html": "<div>                                <div class=\"title-box\"><img class=\"usersShow\" src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/users.png\" width=\"35px\">                                    <div class=\"user_model modal\" id=\"model_user_2\" data-rel=\"2\" >\n            <div class=\"modal-content\" style=\"width: 862px !important;margin-left: 28%;margin-top: 7%;\">\n                <span class=\"close\">×</span>\n                <div class=\"modal-body\" style=\"padding: 0px !important;\">\n                    <div class=\"form-group m-form__group\">\n                      <label>User Group</label>\n                        <input type=\"text\" style=\"display:none\"> <!-- @maulik@18092024 ##disableautofill -->\n                        <input type=\"password\" style=\"display:none\"> <!-- @maulik@18092024 ##disableautofill -->\n                      <input type=\"text\" name=\"user_group[]\" id=\"user_group\" value=\"\" class=\"form-control\">\n                    </div>\n                     <span>\n                           <p id=\"usercodename\" style=\"color:red;display:none;\">Please enter user group name</p>\n                    </span>\n                    <!-- @pravesh@13062024 - Select all functionality  -->\n                    <div class=\"form-group m-form__group\">\n                        <label class=\"form-label\">Users</label>\n                        <div class=\"fm_select_all_user\"><input type=\"checkbox\" class=\"checked_user\">&nbsp; <span style=\"position: absolute;margin-top:-4px;margin-left: 16px;\">Select All User</span></div>\n                        \n                        <select class=\"form-control all_checked_user select2-hidden-accessible\" id=\"selected_user_id\" name=\"selected_user_id[]\" multiple=\"\" multiselect-select-all=\"true\" data-value=\"\" style=\"width: 100%;\" data-select2-id=\"selected_user_id\" tabindex=\"-1\" aria-hidden=\"true\">\n                            \n                                                        <option value=\"7784\">Gunjan Vaishnav</option>\n                                                        <option value=\"8027\">Shivam Rastog</option>\n                                                       \n                        </select><span class=\"select2 select2-container select2-container--default\" dir=\"ltr\" data-select2-id=\"2\" style=\"width: 100%;\"><span class=\"selection\"><span class=\"select2-selection select2-selection--multiple\" role=\"combobox\" aria-haspopup=\"true\" aria-expanded=\"false\" tabindex=\"-1\"><ul class=\"select2-selection__rendered\"><li class=\"select2-search select2-search--inline\"><input class=\"select2-search__field\" type=\"search\" tabindex=\"0\" autocomplete=\"off\" autocorrect=\"off\" autocapitalize=\"none\" spellcheck=\"false\" role=\"textbox\" aria-autocomplete=\"list\" placeholder=\"Select User\" style=\"width: 100px;\"></li></ul></span></span><span class=\"dropdown-wrapper\" aria-hidden=\"true\"></span></span>\n                    </div> \n                    <input type=\"button\" name=\"btn\" value=\"Add Users\" class=\"btn btn-primary addUsers\" style=\"margin-top: 15px;\">\n                </div>\n            </div>\n        </div>                                <span class=\"ml-2\" data-rel=2>Users <color class=\"grayColor\"></color></span>                                </div>                            </div>                            ",
                                        "typenode": false,
                                        "inputs": {
                                            "input_1": {
                                                "connections": [
                                                    {
                                                        "node": "1",
                                                        "input": "output_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "outputs": {},
                                        "pos_x": 600,
                                        "pos_y": 172
                                    },
                                    "3": {
                                        "id": 3,
                                        "name": "schedule",
                                        "data": {
                                            "channel": "channel_3",
                                            "name": "Schedule"
                                        },
                                        "class": "schedule",
                                        "html": "                    <div>                        <div class=\"title-box scheduleDirect\"> <img class=\"scheduleShow\" src=\"https://devn.dfos.co/app/assets/flowy-master/demo/assets/event.png\" width=\"35px\">                            <div class=\"schedule_model modal\" id=\"model_schedule_1\" data-rel=\"1\" >\n            <div class=\"modal-content\">\n                <span class=\"close\">×</span>\n                <div class=\"modal-body\" style=\"padding: 0px !important;\">\n                    <div class=\"form-group m-form__group\">\n                      <label>Schedule Name</label>\n                      <input type=\"text\" name=\"schedule[]\" id=\"schedule\" value=\"\" class=\"form-control\">\n                    </div>\n                    <span><p id=\"codeschedue\" style=\"color:red;display:none;\">Please enter alphanumeric values only</p></span>\n                    <input type=\"button\" name=\"btn\" value=\"Add Schedule\" class=\"btn btn-primary addSchedule\" style=\"margin-top: 15px;\">\n                </div>\n            </div>\n        </div>                            <span class=\"scheduleShowText ml-2\" data-rel=1>Schedule <color class=\"grayColor\"></color></span>                        </div>                    </div>                ",
                                        "typenode": false,
                                        "inputs": {
                                            "input_1": {
                                                "connections": [
                                                    {
                                                        "node": "1",
                                                        "input": "output_1"
                                                    }
                                                ]
                                            }
                                        },
                                        "outputs": {
                                            "output_1": {
                                                "connections": []
                                            }
                                        },
                                        "pos_x": 597,
                                        "pos_y": 42
                                    }
                                }
                            }
                        }
                    }';

        $oldPrefix = "https://devn.dfos.co/app/";
        $newPrefix = base_url();
        // Replace only the prefix
        $updatedJson = str_replace($oldPrefix, $newPrefix, $jsonString);

        return $updatedJson;
    }

    //@mitesh@19082025#PQCS_Create_Checksheet
    function createCheckSheetCTPCTQ($mainFormId, $questions,$type,$workflow_approve_status = 3) #3 = Draft
    {
        if(count($questions) > 0)
        {
            //Get Form Name
            $formName = $this->db->query("SELECT fvf_main_form_name,assigned_users FROM form_via_form_main_forms WHERE fvf_main_form_id = $mainFormId")->row();
            if($formName)
            {
                $checkSheetName = $type ." - ". $formName->fvf_main_form_name;
                $originalName = $checkSheetName;
                $assignedUsers = $formName->assigned_users;
                $counter = 1;

                // Check if the form name already exists
                while (!$this->createUniqueFormName($checkSheetName)) {
                    // Append '-Copy' and a counter to the form name
                    $checkSheetName = $originalName . " - Copy" . ($counter > 1 ? '-' . $counter : '');
                    $counter++;
                }

                //@mitesh@12022026#Global_Tag_Static_Value
                $globalTag = [
                    'CTQ'=>'431',
                    'CTP'=>'432',
                    'P'=>'433'
                ];

                //Create new checksheet
                $insertWorkFlow = [
                    "company_id" => $this->company_id,
                    "module_id" => $this->module_id,
                    "parent_node_no" => "1",
                    "fvf_main_form_name" => $checkSheetName,
                    "fvf_main_form_status" => "0",
                    "assigned_users" => $assignedUsers,
                    "user_node" => "1_2",
                    "is_sequence_wise_audit" => 0,
                    "is_signature" => 0,
                    "control_number" => "",
                    "fvf_main_type" => 0,
                    "flowdata" => $this->getWorkFlowData(),
                    "workflow_thumb" => '',
                    "is_section_wise_audit" => 0,
                    "is_ncclose_mandatory" => 0,
                    "nc_types" =>1,
                    "is_hira_checksheet" => 0,
                    "linked_main_form" => NULL,
                    "is_secondary" => 0,
                    "created_at" => CURRENT_DATETIME,
                    "parent_form_id" => $mainFormId,
                    "workflow_approve_status" => $workflow_approve_status, #3 = Draft
                    "is_schedule_audit_form"=> 1,
                    "global_tag_id"=> $globalTag[$type] //@mitesh@12022026#Global_Tag_Static_Value
                ];

                $fvfMainFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insertWorkFlow);
                if($fvfMainFormId)
                {
                    /** Insert into form_via_form_node_connector */
                    $nodeArray = [
                        [
                            'fvf_main_form_id'=>$fvfMainFormId,
                            'left_node_type'=>'main_form',
                            'left_node_id'=>$fvfMainFormId,
                            'node1'=>'1',
                            'node2'=>'2',
                            'nodeName'=>'users',
                            'created_at'=>CURRENT_DATETIME,
                        ],
                        [
                            'fvf_main_form_id'=>$fvfMainFormId,
                            'left_node_type'=>'main_form',
                            'left_node_id'=>$fvfMainFormId,
                            'node1'=>'1',
                            'node2'=>'3',
                            'nodeName'=>'schedule',
                            'created_at'=>CURRENT_DATETIME,
                        ]
                    ];

                    $this->db->insert_batch('form_via_form_node_connector', $nodeArray);


                    /*Generate QR*/
                    $qrdata = array("fvf_main_form_id" => $fvfMainFormId, "module_id" => $this->module_id);
                    $qrdata['type'] = "main_form";
                    $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
                    $update_qr = array("fvf_main_qrcode" => $fvf_main_qrcode);
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvfMainFormId, $update_qr);
                    
                    //Create Questions
                    foreach ($questions as $question) {

                        //Create Section
                        $sectionId = $this->getSectionId($question['fvf_section_name'], $fvfMainFormId);

                        $fieldOptions = $this->db->query("SELECT * from form_via_form_main_field_options where fvf_main_field_id = '" . $question['fvf_main_field_id'] . "';")->result();

                        // Remove primary key field
                        unset($question['fvf_main_field_id']);
                        unset($question['fvf_section_name']);
                        
                        // Map required values
                        $question['fvf_main_form_id'] = $fvfMainFormId;   // new form id
                        $question['fvf_section_id'] = $sectionId; // new section id

                        $questionID = $this->Sitefunction->insertData("form_via_form_main_fields", $question);

                        if($fieldOptions)
                        {
                            foreach ($fieldOptions as $option) {
                                // Remove primary key field
                                unset($option->fvf_main_field_option_id);
                                $option->fvf_main_field_id = $questionID; // new field id
                                $this->Sitefunction->insertData("form_via_form_main_field_options", $option);
                            }
                        }
                    }
                }
            }
        }
    }

    //@mitesh@19082025#PQCS_Create_Checksheet
    function createUniqueFormName($formName)
    {
        $this->db->select('fvf_main_form_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('fvf_main_form_name', $formName);
        $this->db->where('company_id', $this->company_id);
        $this->db->where('module_id', $this->module_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where('(linked_main_form IS NULL or linked_main_form = 0)');
        $this->db->limit(1);
        $alreadyNameExists = $this->db->get();
        if($alreadyNameExists->num_rows() > 0){
            return false;
        }
        return true;
    }

    //@mitesh@24092025#HiddenQuestionAnswerInAuditDetailCard
    function getHiddenQuestions()
    {
        $response = [
            'status'=> false,
            'message'=> 'Something went wrong! Please try again'
        ];

        $main_questions = $this->input->post('main_questions');
        if($main_questions)
        {
            $selected_hidden_values = $this->input->post('selected_hidden_values');
            $selected_hidden_values = $selected_hidden_values ? explode(",",$selected_hidden_values) : [];  

            $query = $this->db
                ->distinct() // ✅ Add DISTINCT here
                ->select('q.opt_question_id, q.option_id, q.opt_question_name, f.fvf_main_field_name, parent.opt_question_name AS parent_question_name')
                ->from('form_via_form_main_fields_opt_questions q')
                ->join('form_via_form_main_fields f', 'f.fvf_main_field_id = q.question_id')
                ->join('form_via_form_main_fields_opt_questions parent', 'parent.opt_question_id = q.rel_opt_question_id','LEFT')
                ->where_in('q.question_id', $main_questions)
                ->where('q.deleted_at', '0000-00-00 00:00:00')
                ->where('f.deleted_at', '0000-00-00 00:00:00')
                ->get();

            $query = $query->result();
            $view = "";    

            foreach ($query as $row) {
                $selected = in_array($row->opt_question_id, $selected_hidden_values) ? "selected" : "";
                $parentText = !empty($row->parent_question_name) ? " > " . $row->parent_question_name : "";
                $view .= "<option value='" . $row->opt_question_id . "' data-option-id='" . $row->option_id . "' " . $selected . ">" . "(".$row->fvf_main_field_name."".$parentText.") " . $row->opt_question_name ." ". "</option>";
            }

            $response = [
                'status'=> true,
                'message'=> 'Data fetched successfully',
                'data'=> $query,
                'view'=> $view
            ];
        }

        echo json_encode($response);
    }

    public function saveHiddenQuestions()
    {
        $this->UrlAccessModel->validateModuleAccess();

        $hidden_questions = implode(",", $this->input->post("form_hidden_questions"));
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if ($fvf_main_form_id) {
            $array_up = array(
                "form_hidden_questions" => $hidden_questions ? $hidden_questions : 0,
                "updated_at" => CURRENT_DATETIME
            );
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);
            $this->session->set_flashdata('success', 'Form Hidden Question updated successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    #@mitesh@04112025#PQCS_Custom_Script
    public function create_pqcs1_checksheet($fvf_main_form_id,$internal = false)
    {
        if(!$internal)
        {
            if(!$this->module_id)
            {
                echo "Please select module first";
                die;
            }
            
            $sql = "
                ALTER TABLE `form_via_form_main_forms`
                ADD `parent_form_id` INT NULL DEFAULT NULL
                COMMENT 'For PQCS, Main form ID will be stored here when Checksheet created from PQCS 1 and 2';
            ";

            if (!$this->db->field_exists('parent_form_id', 'form_via_form_main_forms')) {
                $this->db->query($sql);
                echo 'parent_form_id column added successfully!';
            }

            $sql = "
                ALTER TABLE `form_via_form_main_forms`
                ADD `is_pqcs_processed` INT NULL DEFAULT NULL
                COMMENT 'For PQCS Custom Script Identification';
            ";

            if (!$this->db->field_exists('is_pqcs_processed', 'form_via_form_main_forms')) {
                $this->db->query($sql);
                echo 'is_pqcs_processed column added successfully!';
            }
        }
    
        $isProcessed = $this->db->query("SELECT * FROM form_via_form_main_forms f WHERE f.is_pqcs_processed = 1 AND f.fvf_main_form_id = $fvf_main_form_id")->row();
        
        if(!$isProcessed || $internal) #UnCommentThis
        {
            $mainFormData = $this->db->query("SELECT * FROM form_via_form_main_forms f WHERE f.fvf_main_form_id = $fvf_main_form_id")->row();
            
            if(!$internal)
            {
                echo "PQCS 1 process started<br>";
            }
            // Get linked form id against main form id
            $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "' ORDER BY fvf_main_form_id DESC LIMIT 1) ")->row();
            if($linkedFormResult)
            {
                $linkedFormID = $linkedFormResult->fvf_main_form_id;

                $linkedFormResult = $this->db->query("SELECT f.*, s.fvf_section_name,s.is_repeat_section
                                                            FROM form_via_form_main_fields f
                                                            JOIN form_via_form_main_forms m ON f.fvf_main_form_id = m.fvf_main_form_id
                                                            JOIN form_via_form_main_sections s ON f.fvf_section_id = s.fvf_section_id
                                                            WHERE m.linked_main_form = '" . $fvf_main_form_id . "' AND f.deleted_at='0000-00-00 00:00:00' AND s.fvf_section_name = 'RAW MATERIAL / PARTS PURCHASED FROM OUTSIDE VENDOR / OFFLOADED PROCESS SUPPLIER'")->result();
                
                $newWorkFlowCreated = false; // Flag to check if new workflow is created @mitesh@18082025#PQCS_Create_Checksheet
                foreach ($linkedFormResult as $optKey => $values) {
                    if(!$newWorkFlowCreated)
                    {
                        $linkedFormName = $this->db->query("SELECT fvf_main_form_name,assigned_users FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $fvf_main_form_id . "';")->row();
                        $assignedUsers = "";
                        $checkSheetName = "Tier II Supplier";
                        if($linkedFormName)
                        {
                            $checkSheetName .= " - " . $linkedFormName->fvf_main_form_name;
                            $assignedUsers = $linkedFormName->assigned_users;
                        }
                        $originalName = $checkSheetName;
                        $counter = 1;

                        // Check if the form name already exists
                        while (!$this->createUniqueFormName($checkSheetName)) {
                            // Append '-Copy' and a counter to the form name
                            $checkSheetName = $originalName . " - Copy" . ($counter > 1 ? '-' . $counter : '');
                            $counter++;
                        }
                        
                        $insertWorkFlow = [
                            "company_id" => $this->company_id,
                            "module_id" => $this->module_id,
                            "parent_node_no" => "1",
                            "fvf_main_form_name" => $checkSheetName,
                            "fvf_main_form_status" => "0",
                            "assigned_users" => $assignedUsers,
                            "user_node" => "1_2",
                            "is_sequence_wise_audit" => 0,
                            "is_signature" => 0,
                            "control_number" => "",
                            "fvf_main_type" => 0,
                            "flowdata" => $this->getWorkFlowData(),
                            "workflow_thumb" => '',
                            "is_section_wise_audit" => 0,
                            "is_ncclose_mandatory" => 0,
                            "nc_types" =>1,
                            "is_hira_checksheet" => 0,
                            "linked_main_form" => NULL,
                            "is_secondary" => 0,
                            "created_at" => CURRENT_DATETIME,
                            "parent_form_id" => $fvf_main_form_id,
                            "workflow_approve_status" => !$internal?($mainFormData->workflow_approve_status):3, #3 = Draft
                            "is_schedule_audit_form" => 1,
                            "global_tag_id" => 430 //@mitesh@12022026#Global_Tag_Static_Value
                        ];

                        $fvfMainFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insertWorkFlow);
                        if(!$internal)
                        {
                            echo "Workflow Created with id = ".$fvfMainFormId."<br>";
                        }

                        if($fvfMainFormId)
                        {
                            /** Insert into form_via_form_node_connector */
                            $nodeArray = [
                                [
                                    'fvf_main_form_id'=>$fvfMainFormId,
                                    'left_node_type'=>'main_form',
                                    'left_node_id'=>$fvfMainFormId,
                                    'node1'=>'1',
                                    'node2'=>'2',
                                    'nodeName'=>'users',
                                    'created_at'=>CURRENT_DATETIME,
                                ],
                                [
                                    'fvf_main_form_id'=>$fvfMainFormId,
                                    'left_node_type'=>'main_form',
                                    'left_node_id'=>$fvfMainFormId,
                                    'node1'=>'1',
                                    'node2'=>'3',
                                    'nodeName'=>'schedule',
                                    'created_at'=>CURRENT_DATETIME,
                                ]
                            ];

                            $this->db->insert_batch('form_via_form_node_connector', $nodeArray);
                            
                            /*Generate QR*/
                            $qrdata = array("fvf_main_form_id" => $fvfMainFormId, "module_id" => $this->module_id);
                            $qrdata['type'] = "main_form";
                            $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
                            $update_qr = array("fvf_main_qrcode" => $fvf_main_qrcode);
                            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvfMainFormId, $update_qr);

                            $newWorkFlowCreated = true;
                            
                            //Create Section
                            $sectionId = $this->getSectionId($values->fvf_section_name, $fvfMainFormId,false, ""); // Added parameter for repeat section name @mitesh@18082025#PQCS_Create_Checksheet
                            if(!$internal)
                            {
                                echo "Section created with id = ".$sectionId."<br>";
                            }
                            
                            //Get Questions for PQCS in reference of linked form
                            
                            //Below line is commented on 13-01-2026 as we have to get question from "Tier-II Supplier Confirmation" section #@mitesh@13012026#PQCS3NewChecksheetModification
                            // $mainFormQuestions = $this->db->query("SELECT * FROM form_via_form_main_fields f WHERE f.fvf_main_form_id = $linkedFormID AND f.fvf_section_id = ".$values->fvf_section_id)->result_array();
                            
                            #@mitesh@13012026#PQCS3NewChecksheetModification
                            $tierIISupplierConfirmationSectionId = $this->db->query("SELECT * FROM form_via_form_main_sections f WHERE f.fvf_main_form_id = $fvf_main_form_id AND f.fvf_section_name = 'Tier-II Supplier Confirmation' ORDER BY f.fvf_section_id DESC LIMIT 1;" )->row()->fvf_section_id;
                            if($tierIISupplierConfirmationSectionId)
                            {  
                                $mainFormQuestions = $this->db->query("SELECT * FROM form_via_form_main_fields f WHERE f.fvf_main_form_id = $fvf_main_form_id AND f.fvf_section_id = ".$tierIISupplierConfirmationSectionId)->result_array();

                                //Create Questions
                                foreach ($mainFormQuestions as $question) {

                                    $fieldOptions = $this->db->query("SELECT * from form_via_form_main_field_options where fvf_main_field_id = '" . $question['fvf_main_field_id'] . "';")->result();
    
                                    // Remove primary key field
                                    unset($question['fvf_main_field_id']);
                                    
                                    // Map required values
                                    $question['fvf_main_form_id'] = $fvfMainFormId;   // new form id
                                    $question['fvf_section_id'] = $sectionId; // new section id
                                    $question['deleted_at'] = '0000-00-00 00:00:00'; #@mitesh@13012026#PQCS3NewChecksheetModification

                                    $questionID =$this->Sitefunction->insertData("form_via_form_main_fields", $question);

                                    if($fieldOptions)
                                    {
                                        foreach ($fieldOptions as $option) {
                                            // Remove primary key field
                                            unset($option->fvf_main_field_option_id);
                                            $option->fvf_main_field_id = $questionID; // new field id
                                            $this->Sitefunction->insertData("form_via_form_main_field_options", $option);
                                        }
                                    }
                                }
                            }

                            if(!$internal)
                            {
                                echo "Checksheet creation done with name = ".$checkSheetName;
                            }
                        }
                    }
                }
            }

            if(!$internal)
            {
                echo "PQCS 1 process end<br>";

                echo "PQCS 2 process started<br>";
                //CTQ

                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'CTQ'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'CTQ',$mainFormData->workflow_approve_status);
                
                //CTP
                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'CTP'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'CTP',$mainFormData->workflow_approve_status);                
                
                //P
                $questions = $this->db->query($this->getCtpCtqQuery($fvf_main_form_id,'P'))->result_array();
                $this->createCheckSheetCTPCTQ($fvf_main_form_id, $questions, 'P',$mainFormData->workflow_approve_status);                
                //end@mitesh@18082025 - Create New Checksheet if fvf_main_question_specification_fifth contains "CTQ/CTP"
                echo "PQCS 2 process end<br>";
            }
            
            $update_qr = array("is_pqcs_processed" => 1);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_qr);
        
        }
        else
        {
            echo "Form Id = $fvf_main_form_id is already processed<br>";
        }
    }

    function getCtpCtqQuery($fvf_main_form_id,$type)
    {
        return "SELECT f.*,s.fvf_section_name FROM form_via_form_main_fields f 
                                        JOIN form_via_form_main_sections s ON f.fvf_section_id = s.fvf_section_id
                                        WHERE f.fvf_main_form_id = $fvf_main_form_id AND 
                                        (f.fvf_main_question_specification_fifth = '$type')";

    }

    function delete_pqcs_processed_forms()
    {
        echo "<h3>Unauthorized Access</h3>";
        die;

        if (empty($this->module_id)) {
            echo "Module ID is missing";
            die;
        }

        $parentFormId = $this->db->query("SELECT GROUP_CONCAT(DISTINCT(parent_form_id)) as parent_form_id FROM form_via_form_main_forms  WHERE parent_form_id IS NOT NULL AND module_id = {$this->module_id} AND DATE(created_at) >= '2026-01-12'")->row()->parent_form_id;
        if($parentFormId)
        {
            $this->db->query("UPDATE form_via_form_main_forms  SET is_pqcs_processed = 0,parent_form_id = NULL 
                WHERE fvf_main_form_id IN (".$parentFormId.")");

            $rows1 = $this->db->affected_rows();

            echo "Total $rows1 rows updated for parent > form_via_form_main_forms<br>";
        }
        else
        {
            echo "Parent form id not found for module ID ".$this->module_id."<br>";
        }
        
        $this->db->query("UPDATE form_via_form_main_forms f
            SET f.is_pqcs_processed = 0, f.parent_form_id = NULL, f.deleted_at = '".date("Y-m-d H:i:s")."'
            WHERE f.parent_form_id IS NOT NULL
            AND f.module_id = {$this->module_id}
            AND DATE(f.created_at) >= '2026-01-12'");

        $rows2 = $this->db->affected_rows();

        echo "Total $rows2 rows updated for child > form_via_form_main_forms<br>";
         
    }

    function bulk_run_legacy_data()
    {
        echo "<h3>Unauthorized Access</h3>";
        die;

        if (empty($this->module_id)) {
            echo "Module ID is missing";
            die;
        }

        $sql = "
            SELECT 
                main.parent_form_id,main.is_pqcs_processed,main.fvf_main_form_id, main.fvf_main_form_name, m.module_id, m.module_name,main.workflow_approve_status,
                MAX(CASE WHEN ans_users.fvf_main_field_id = 5450822 THEN u.user_id END)    AS user1_id,
                MAX(CASE WHEN ans_users.fvf_main_field_id = 5450822 THEN u.email END)      AS user1_email,
                MAX(CASE WHEN ans_users.fvf_main_field_id = 5450823 THEN u.user_id END)    AS user2_id,
                MAX(CASE WHEN ans_users.fvf_main_field_id = 5450823 THEN u.email END)      AS user2_email
            
            FROM modules AS m
            JOIN form_via_form_main_forms AS main ON main.module_id = m.module_id
            JOIN (
                    SELECT 
                        MIN(ans.fvf_main_audit_id) AS fvf_main_audit_id,
                        ans.fvf_main_field_option_id AS module_id
                    FROM form_via_form_main_audit_answers AS ans
                    WHERE ans.fvf_main_field_id = 5450821
                    AND ans.deleted_at = 0
                    GROUP BY ans.fvf_main_field_option_id
            ) AS audit_map ON audit_map.module_id = m.module_id
            JOIN form_via_form_main_audit_answers AS ans_users 
                ON ans_users.fvf_main_audit_id = audit_map.fvf_main_audit_id 
            AND ans_users.deleted_at = 0 
            AND ans_users.fvf_main_field_id IN (5450822, 5450823)
            JOIN users AS u 
                ON u.user_id = ans_users.fvf_main_field_option_id 
            AND u.deleted_at = 0
            WHERE 
                m.deleted_at = 0  
                AND m.module_department = 2 
                AND main.deleted_at = 0 
                AND main.workflow_approve_status NOT IN (7,8,0,2)
                AND main.clone_reference_id = 0 
                AND main.parent_form_id is NULL
                AND (main.is_pqcs_processed IS NULL OR main.is_pqcs_processed = 0) 
                AND main.module_id = ".$this->module_id."
            GROUP BY 
                main.fvf_main_form_id,
                main.fvf_main_form_name, 
                m.module_id, 
                m.module_name;
            ";

            $query = $this->db->query($sql);

            /**
             * Extract only fvf_main_form_id into array
             * CI 3 compatible
             */
            $formIds = array_column($query->result_array(), 'fvf_main_form_id');
            // echo "<pre>";
            // print_r($formIds);
            // die;
            if(count($formIds) == 0)
            {
                echo "All forms are processed for module ID ".$this->module_id."<br>";
                die;
            }

            foreach ($formIds as $fvf_main_form_id) {
            try {
                $this->create_pqcs1_checksheet($fvf_main_form_id);
            } catch (Exception $e) {
                log_message('error', 'PQCS error for form ID '.$fvf_main_form_id.' : '.$e->getMessage());
            }
        }
    }

    //@mitesh@20012026#PQCS_Material_Vendor_validation
    public function validatePQCSMaterialVendor($worksheet,$fvf_main_form_id,$fvf_main_form_name)
    {
        //@mitesh@18092026#PqcsPartNameExact - use DB form name so POST cannot alter special chars; exact part-name match
        $formRow = $this->db->select('fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $fvf_main_form_id)
            ->get()
            ->row();
        if ($formRow && isset($formRow->fvf_main_form_name) && $formRow->fvf_main_form_name !== '') {
            $fvf_main_form_name = $formRow->fvf_main_form_name;
        }

        $cellAddress = 'B3';
        $partNumberCellValue = trim($this->pqcsExcelCellPlainText($worksheet, $cellAddress));
        $partNumbers = array_map('trim', explode(',', $partNumberCellValue)); //B3 value could be comma seperated

        $cellAddress = 'B2';
        //@mitesh@18092026#PqcsPartNameExact - B2: multiple part names separated by ';' (so commas inside a name stay intact)
        $partNameCellValue = $this->pqcsExcelCellPlainText($worksheet, $cellAddress);
        if (strpos($partNameCellValue, ';') !== false) {
            $partNames = array_map('trim', explode(';', $partNameCellValue));
        } else {
            // Single part name: exact match including spaces (no trim)
            $partNames = [$partNameCellValue];
        }

        $parts = explode("_",$fvf_main_form_name);

        $partNameMatched = false;
        $partNumberMatched = false;

        if(isset($parts[2]) && $parts[2] != "")
        {
            $partNumber = trim($parts[2]);

            foreach($partNumbers as $partNum)
            {
                $partNum = trim($partNum);
                if($partNum == $partNumber)
                {
                    $partNumberMatched = true;
                }   
            }
        }

        if(isset($parts[3]) && $parts[3] != "")
        {
            //@mitesh@18092026#PqcsPartNameExact - strict exact match including spaces
            $partName = (string) $parts[3];

            foreach($partNames as $partNameVal)
            {
                if((string) $partNameVal === $partName)
                {
                    $partNameMatched = true;
                }   
            }
        }

        if (empty($partNumbers)) {
            return false;
        }

        $totalMaterial = count($partNumbers);

        $whereInString = '"' . implode('","', $partNumbers) . '"';

        $parts = explode(' - ', $this->module_name);
        $number = trim($parts[0]);

        $query = "SELECT COUNT(DISTINCT p.material) AS is_valid FROM pqcs_vendor_material_validation p WHERE p.scp_vendor = '$number' AND p.material IN ($whereInString) AND p.status = 1 AND p.deleted_at IS NULL";
        //log_message("info","Query = ".$query);
        
        $result = $this->db->query($query);

        if($result->row()->is_valid == $totalMaterial && $partNameMatched && $partNumberMatched)
        {
            return true;
        }
        else if(!$partNameMatched)
        {
            $errorMessage = 'Part name does not exist in PQCS Form Name. Please check and try again';
            //$this->session->set_flashdata('error', $errorMessage);
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }
        else if(!$partNumberMatched)
        {
            $errorMessage = 'Part number does not exist in PQCS Form Name. Please check and try again';
            //$this->session->set_flashdata('error', $errorMessage);
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }
        else
        {
            $errorMessage = 'Vendor code '.$number.' does not have material ' . $cellValue . ' in the database.';
            //$this->session->set_flashdata('error', $errorMessage);
            // echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            // exit;
            $this->returnResponseExcelUpload($fvf_main_form_id,false,$errorMessage);
        }   
    }

    //@mitesh@18092026#PqcsPartNameExact
    private function pqcsExcelCellPlainText($worksheet, $cellAddress)
    {
        $value = $worksheet->getCell($cellAddress)->getValue();
        if ($value instanceof \PhpOffice\PhpSpreadsheet\RichText\RichText) {
            return $value->getPlainText();
        }
        if ($value === null) {
            return '';
        }
        return (string) $value;
    }

    //@mitesh@13022026 - Create missing npd pqcs forms
    function create_missing_pqcs_forms()
    {
        echo "Unauthorized Access";
        die;
        //CompanyId
        //ModuleId

        $query = "SELECT
	f1.company_id,
	f1.module_id
	,f1.fvf_main_form_id,
	f1.fvf_main_form_name
FROM form_via_form_main_forms AS f1
WHERE f1.module_id IN
(
SELECT m.module_id
FROM modules AS m
WHERE m.module_department = 13
AND m.deleted_at = 0
)
AND f1.fvf_main_form_id NOT IN (79275, 80453, 87428, 87484, 87492, 87494, 87496, 87506, 87569, 88176, 88178, 88180, 88190, 89419, 90740, 100154, 100262, 89421, 89423, 89427, 89429, 89529, 89533, 90152, 90509, 90523, 90560, 90564, 89531, 79471, 89535, 90934, 89537, 79365, 89539, 89541, 89543, 89545, 89547, 89549, 89551, 89553, 89555, 89557, 89559, 89561, 89563, 89565, 89567, 90636, 90939, 90949, 91252, 91268, 91304, 89569, 89571, 89573, 89575, 89577, 89579, 89581, 89583, 89585, 89587, 89589, 89591, 89593, 89595, 89597, 89599, 89601, 89603, 89605, 89607, 89609, 89611, 89613, 89615, 89617, 89619, 89621, 89623, 89625, 89627, 100219, 89629, 89631, 89633, 89635, 180333, 89637, 91467, 91555, 99982, 100002, 180472, 180556, 89639, 89641, 87478, 89645, 180304, 180409, 89647, 89649, 89651, 89653, 89655, 89657, 89659, 89661, 89663, 89665, 89667, 89669, 89671, 89673, 89675, 89677, 91236, 100059, 78541, 78551, 78804, 79469, 89679, 89681, 89683, 89685, 89687, 89689, 89691, 89693, 89695, 89697, 89699, 89701, 89703, 89705, 89707, 89709, 89711, 89713, 89715, 89717, 89719, 89721, 89723, 89725, 89497, 99988, 100104, 89727, 89729, 89731, 89733, 89735, 89737, 89739, 89741, 89743, 89745, 89747, 89749, 89751, 89753, 89755, 89757, 89759, 89761, 89763, 89765, 89767, 89769, 89771, 89773, 89775, 89777, 89779, 89781, 89783, 89785, 89787, 89789, 89791, 89793, 89795, 89797, 89799, 89801, 89803, 89805, 89807, 89809, 89811, 89813, 89815, 89817, 89819, 89821, 89823, 90650, 89825, 89827, 89829, 89831, 89833, 89835, 89837, 89839, 179804, 89841, 89843, 89845, 89417, 89849, 89851, 89853, 89855, 89857, 89859, 89861, 89863, 89865, 89867, 89869, 89871, 89873, 89875, 89877, 89879, 89881, 89883, 89885, 89887, 89889, 89891, 89893, 89895, 89897, 89899, 89901, 89903, 89905, 79616, 79957, 89909, 89911, 89913, 89915, 89917, 89919, 89921, 89923, 89925, 89927, 89929, 89931, 89933, 89935, 89937, 89939, 89941, 89943, 89945, 89947, 89949, 89951, 89953, 89955, 89957, 89959, 89961, 89963, 89965, 89967, 89969, 89973, 89975, 89977, 89979, 89981, 89983, 89985, 89987, 89989, 89991, 89993, 89995, 89997, 89999, 90009, 90011, 90013, 91254, 91312, 91329, 91365, 90015, 90017, 90019, 90021, 90023, 90025, 90027, 90029, 90031, 90033, 90035, 79473, 87657, 88208, 90037, 90039, 90041, 180402, 90043, 90045, 90047, 90049, 90051, 90053, 90055, 90057, 179871, 90059, 90061, 90063, 26956, 90069, 90071, 90073, 54916, 90075, 54918, 90077, 54920, 90079, 54922, 90081, 90083, 54926, 90085, 89329, 89364, 90087, 90089, 90091, 90093, 90095, 90097, 90099, 90101, 90103, 90105, 90107, 90109, 90111, 90113, 90115, 180362, 180474, 180491, 180497, 180554, 90117, 90119, 90121, 90123, 90125, 90127, 90129, 90131, 90133, 90135, 90137, 90139, 90141, 90158, 180571, 180573, 90162, 90164, 180384, 90166, 76160, 90168, 90170, 90172, 90174, 90176, 90178, 90180, 90182, 90184, 90186, 90188, 90190, 90192, 90194, 90196, 90198, 90200, 90202, 90204, 90206, 90208, 90210, 79008, 90212, 90214, 90216, 90218, 90220, 90222, 90224, 90226, 90228, 90230, 90232, 90234, 90236, 90238, 180558, 58182, 62746, 90240, 90242, 91337, 91417, 90246, 90248, 90250, 90252, 90254, 90256, 90258, 90260, 80127, 90262, 80194, 90264, 80196, 90266, 89133, 90268, 88440, 90429, 90439, 90477, 90501, 91481, 91487, 91580, 91151) 
AND f1.deleted_at = 0
AND f1.module_id != 618
AND (
    f1.fvf_main_form_name LIKE 'N-%'
    OR f1.fvf_main_form_name LIKE 'NPD M%'
)
ORDER BY f1.module_id ASC";

//         $query = "SELECT f1.company_id,f1.module_id,f1.fvf_main_form_id,f1.fvf_main_form_name 
// FROM form_via_form_main_forms AS f1
// WHERE f1.fvf_main_form_id = 9670";

        $results = $this->db->query($query)->result();

        $questions = "SELECT f.*,s.fvf_section_name FROM form_via_form_main_fields f 
                                        JOIN form_via_form_main_sections s ON f.fvf_section_id = s.fvf_section_id
                                        WHERE f.fvf_main_form_id = 79276";

        $questions = $this->db->query($questions)->result_array();

        foreach($results as $result)
        {    
            $insertWorkFlow = [
                "company_id" => $result->company_id,
                "module_id" => $result->module_id,
                "parent_node_no" => "1",
                "fvf_main_form_name" => "NPD PQCS 1",
                "fvf_main_form_status" => "0",
                "assigned_users" => "",
                "user_node" => NULL,
                "is_sequence_wise_audit" => 0,
                "is_signature" => 0,
                "control_number" => "",
                "fvf_main_type" => 0,
                "flowdata" => NULL,
                "workflow_thumb" => '',
                "is_section_wise_audit" => 1,
                "is_section_show" => 1,
                "fvf_main_form_style" => 1,
                "edit_option_disable" => 1,
                "is_hide_disabled_subform" => 1,
                "is_ncclose_mandatory" => 0,
                "nc_types" => 1,
                "is_checksheet_display_type" => 1,
                "is_informationform" => 1,
                "is_allow_share_report" => 1,
                "is_hira_checksheet" => 0,
                "linked_main_form" => $result->fvf_main_form_id,
                "is_secondary" => 0,
                "created_at" => CURRENT_DATETIME,
                "updated_at" => "2020-02-12 00:00:00",
                "parent_form_id" => NULL,
                "workflow_approve_status" => 0,
                "is_schedule_audit_form"=> NULL,
                "deleted_at"=>'2020-02-12 00:00:00'
            ];

            $fvfMainFormId = $this->Sitefunction->insertData("form_via_form_main_forms", $insertWorkFlow);
            if($fvfMainFormId)
            {
                //Upadate node connector
                $updateQuery = $this->db->query("UPDATE form_via_form_node_connector set `typeId` = $fvfMainFormId where fvf_main_form_id = ".$result->fvf_main_form_id);
                
                //Create Questions
                foreach ($questions as $question) {

                    //Create Section
                    $sectionId = $this->getSectionId($question['fvf_section_name'], $fvfMainFormId);

                    // Remove primary key field
                    unset($question['fvf_main_field_id']);
                    unset($question['fvf_section_name']);
                    
                    // Map required values
                    $question['fvf_main_form_id'] = $fvfMainFormId;   // new form id
                    $question['fvf_section_id'] = $sectionId; // new section id

                    $questionID = $this->Sitefunction->insertData("form_via_form_main_fields", $question);
                }

                echo "Form Created with ID = ".$fvfMainFormId."<br>";
            }
        }
    }

    public function pqcsConfirmation()
    {
        $formId = (int) $this->input->post('fvf_main_form_id');
        $confirmation = $this->input->post('pqcs_confirmation');

        if ($formId <= 0 || (string) $confirmation !== '1') {
            $this->redirectAfterPqcsConfirmation($formId, false, 'PQCS confirmation could not be completed. Please try again.');
            return;
        }

        //@mitesh@30112026#PqcsConfirmNameTransaction - generate name must finish and set gn_api_flg before confirmation is saved
        $generateName = $this->requestPqcsGenerateName($formId);
        if (!$generateName['ok']) {
            $this->redirectAfterPqcsConfirmation($formId, false, $generateName['message']);
            return;
        }

        if (!$this->pqcsGenerateNameFlagIsSet($formId)) {
            $this->redirectAfterPqcsConfirmation($formId, false, 'Generate name could not be completed. PQCS confirmation was not saved.');
            return;
        }

        $this->db->where('fvf_main_form_id', $formId);
        $saved = $this->db->update('form_via_form_main_forms', array('pqcs_confirmation' => 1));
        if (!$saved || !$this->pqcsConfirmationIsSaved($formId)) {
            $this->redirectAfterPqcsConfirmation($formId, false, 'PQCS confirmation could not be saved. Please try again.');
            return;
        }

        $this->redirectAfterPqcsConfirmation($formId, true, 'PQCS confirmation has been completed successfull along with generate name.');
    }

    private function requestPqcsGenerateName($formId)
    {
        $url = site_url() . 'api/v3/formNameAppend?module_id=' . (int) $this->module_id
            . '&form_id=' . (int) $formId
            . '&strict_complete=1';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $curlError !== '' || $httpCode !== 200) {
            return array(
                'ok' => false,
                'message' => 'There is issue with Generate name. PQCS confirmation was not saved.',
            );
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded) || !isset($decoded['status']) || $decoded['status'] !== 'Success') {
            return array(
                'ok' => false,
                'message' => $this->pqcsGenerateNameErrorMessage($decoded),
            );
        }

        return array('ok' => true, 'message' => '');
    }

    private function pqcsGenerateNameErrorMessage($decoded)
    {
        if (!is_array($decoded) || !isset($decoded['message']) || !is_string($decoded['message']) || $decoded['message'] === '') {
            return 'Generate name could not be completed. PQCS confirmation was not saved.';
        }

        if ($decoded['message'] === 'Nothing Found!!' || $decoded['message'] === 'No Result Found!!') {
            return 'Generate name details are not found! Please check and try again. PQCS confirmation was not saved.';
        }

        return $decoded['message'];
    }

    private function pqcsGenerateNameFlagIsSet($formId)
    {
        $row = $this->db->select('gn_api_flg')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $formId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        return $row && (int) $row->gn_api_flg === 1;
    }

    private function pqcsConfirmationIsSaved($formId)
    {
        $row = $this->db->select('pqcs_confirmation')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', (int) $formId)
            ->limit(1)
            ->get()
            ->row();

        return $row && (string) $row->pqcs_confirmation === '1';
    }

    private function redirectAfterPqcsConfirmation($formId, $success, $message)
    {
        $this->session->set_flashdata($success ? 'success' : 'error', $message);
        if ((int) $formId > 0) {
            redirect(site_url('admin/formviaform/main/field/excel-upload/' . (int) $formId));
            return;
        }

        redirect(site_url('admin/formviaform/gui/flow'));
    }

    //@mitesh@22042026#NCFormId
    public function getNcFormId($globalTagName)
    {
        $this->db->select('f.fvf_main_form_id');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('global_tags g', 'g.global_tag_id = f.global_tag_id');
        
        $this->db->where('g.global_tag_name', $globalTagName);
        $this->db->where('f.module_id', $this->module_id);
        $this->db->where("FIND_IN_SET(".$this->module_id.", g.module_id) >", 0, false);

        $query = $this->db->get()->row();

        return $query ? $query->fvf_main_form_id : null;
    }

}
