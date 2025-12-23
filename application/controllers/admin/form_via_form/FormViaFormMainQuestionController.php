<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

if (file_exists(FCPATH . 'vendor/autoload.php')) {
    require FCPATH . 'vendor/autoload.php';
}


class FormViaFormMainQuestionController extends CI_Controller
{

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
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];

        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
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
                CURLOPT_SSL_VERIFYPEER => "false", //@gunjan@20012025 - Disable SSL verification #sslverifyfalse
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

    public function answerTypeApiData12032025()
    {
        $apiurl = $this->input->get("apiurl");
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
                CURLOPT_SSL_VERIFYPEER => "false", //@gunjan@20012025 - Disable SSL verification #sslverifyfalse
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                ),
            ));
            $response = curl_exec($curl);
            $err = curl_error($curl);
            $data = json_decode($response, true);
            if (!$data) {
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
    public function excelUploadMainForm_29082022()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();

            for ($row = 2; $row <= $highestRow; $row++) {
                $section_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $question_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();

                $answer_type_valid = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox");
                $fvf_main_field_type = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                if (!in_array($fvf_main_field_type, $answer_type_valid)) {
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

                $array_arg = array("fvf_section_id" => $sectionID, "fvf_main_field_name" => $question_name, "fvf_main_form_id" => $fvf_main_form_id);
                $checkalready = $this->Sitefunction->fetchData("form_via_form_main_fields", $array_arg)[0] ?? "";

                if ($checkalready) {
                    continue;
                }

                $insert_question = array(
                    "fvf_main_form_id" => $fvf_main_form_id,
                    "fvf_section_id" => $sectionID,
                    "fvf_main_field_name" => $question_name,
                    "fvf_main_field_info" => $question_info ?? null,
                    "fvf_main_field_info2" => $question_info_2 ?? null,
                    "fvf_main_field_info3" => $question_info_3 ?? null,
                    "fvf_main_field_type" => $fvf_main_field_type ?? 'Textbox',
                    "is_hide_question" => $is_hide_question ?? NULL,
                    "is_critical_point_mapping" => $is_critical_point_mapping ? 1 : NULL,
                    "is_info_display_view" => $is_info_display_view ? 1 : NULL,
                    "image_attachment" => $image_attachment ? 1 : NULL,
                    "image_attachment_mandatory" => $image_attachment_mandatory ? 1 : NULL,
                    "show_external_view_flag" => $show_external_view_flag ? 1 : 0,
                    "is_answer_remark" => $is_answer_remark ? 1 : 0,
                    "is_number_value" => $is_number_value ? 1 : NULL,
                    "created_at" => CURRENT_DATETIME
                );
                $questionID = $this->Sitefunction->insertData("form_via_form_main_fields", $insert_question);

                if (!in_array($fvf_main_field_type, array('Dropdown', 'Radio', 'Checkbox'))) {
                    continue;
                }

                $question_options_ex = is_string($question_options) ? array_filter(explode('##', $question_options)) : [];
                if (!$question_options_ex) {
                    continue;
                }

                foreach ($question_options_ex as $value_op) {
                    $insert_option = array(
                        "fvf_main_field_option_name" => trim($value_op),
                        "fvf_main_field_type" => $fvf_main_field_type,
                        "fvf_main_field_id" => $questionID,
                        "is_notok_flag" => NULL,
                        "fvf_main_field_option_value" => NULL,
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
    /*public function excelUploadMainForm(){
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if(!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];
        
        //echo "<pre>"; print_r($_FILES["question_excel_file"]["name"]); die;
        $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);

        foreach($object->getWorksheetIterator() as $worksheet)
        {
            $highestRow = $worksheet->getHighestRow();  //print_r($highestRow); die;
            $highestColumn = $worksheet->getHighestColumn();  //print_r($highestColumn); die;

            for($row=2; $row<=$highestRow; $row++)
            {
                $section_name = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
                $question_name = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                $question_image = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                
                $answer_type_valid = array("Textbox","Number","no_answer_type","DateTime","Date","Location","QrBarCode","Attachment","ocr_scan","rfid","Dropdown","Radio","Checkbox","Scoring");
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
                $is_target_date = $worksheet->getCellByColumnAndRow(20, $row)->getValue();
                $is_color_flag  = $worksheet->getCellByColumnAndRow(21, $row)->getValue(); 
                $is_na = $worksheet->getCellByColumnAndRow(22, $row)->getValue();

                //TO DO : checksheet controls implementation 
                $is_option_shuffle = $worksheet->getCellByColumnAndRow(23, $row)->getValue();
                $is_submit_onselect = $worksheet->getCellByColumnAndRow(24, $row)->getValue();
                $is_countermeasure_required = $worksheet->getCellByColumnAndRow(25, $row)->getValue();
                //$is_targetdate_required = $worksheet->getCellByColumnAndRow(25, $row)->getValue();
                $is_answer_remark_required = $worksheet->getCellByColumnAndRow(26, $row)->getValue();
                $is_nc_hold = $worksheet->getCellByColumnAndRow(27, $row)->getValue();
                $is_improvement = $worksheet->getCellByColumnAndRow(28, $row)->getValue();
                $is_rnc = $worksheet->getCellByColumnAndRow(29, $row)->getValue();
                $is_task_completion_image_required = $worksheet->getCellByColumnAndRow(30, $row)->getValue();
                $is_dynamic_completion_date = $worksheet->getCellByColumnAndRow(31, $row)->getValue();
                $is_nc_label_first = $worksheet->getCellByColumnAndRow(31, $row)->getValue();
                $is_nc_label_second = $worksheet->getCellByColumnAndRow(32, $row)->getValue();
                $is_nc_label_third = $worksheet->getCellByColumnAndRow(33, $row)->getValue();
                $is_nc_label_fourth = $worksheet->getCellByColumnAndRow(34, $row)->getValue(); 
                $is_energy_difference_report = $worksheet->getCellByColumnAndRow(35, $row)->getValue(); 

                //"fvf_main_field_option_value"=>$ans_option_value_val ? $ans_option_value_val : null,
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
                
                //To Do : update schecksheet control fields in database  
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
                    "created_at"=>CURRENT_DATETIME
                );
                //$questionID = $this->Sitefunction->insertData("form_via_form_main_fields",$insert_question);
                $questionID = $this->Sitefunction->insertForMainFieldsData("form_via_form_main_fields",$insert_question);
                
                $orderSequence = array(
                      "order_sequence"=> $questionID
                    );
                $datasequence = $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$questionID,$orderSequence);

                $question_options_radio = array_filter(explode('#',$question_options));
                if($fvf_main_field_type == 'Number'){
                    $radio_values = array(
                      "number_min_range"=> $question_options_radio[1],
                      "number_max_range"=> $question_options_radio[2]
                    );

                    
                    $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_field_id",$questionID,$radio_values);
                }


                if(!in_array($fvf_main_field_type,array('Dropdown','Radio','Checkbox'))) {
                    continue;
                }
                
                $question_options_ex = array_filter(explode('##',$question_options));
                $question_options_images_ex = array_filter(explode('##',$question_options_images));
                
                //color 
                $is_color_flag_ex = array_filter(explode('##',$is_color_flag ));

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
                        "is_color_flag" => $is_color_flag_ex[$keyop] ? $is_color_flag_ex[$keyop] : NULL,  
                        "created_at"=>CURRENT_DATETIME
                    );

                    //print_r($insert_option); die;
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
    }*/
    /* end*/

    public function excelUploadMainForm()
    {

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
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
                        $question_image = time() . rand(10, 50) . "." . $question_image_ex[1];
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
                            $question_options_images_ex[$keyop] = time() . rand(10, 50) . "." . $question_op_image_ex[1];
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
        redirect($_SERVER['HTTP_REFERER']);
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
        redirect($_SERVER['HTTP_REFERER']);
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
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function isSequenceWiseAuditFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_sequence_wise_audit" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        //$this->session->set_flashdata('success', 'Updated Successfully.');

        redirect($_SERVER['HTTP_REFERER']);
    }


    public function isEnableSignatureFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_signature" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
    }


    public function isEnableSectionWiseFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_section_wise_audit" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
    }



    public function isEnableHiraCheckSheetFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hira_checksheet" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function isEnableNcCloseMandatoryFlag()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_ncclose_mandatory" => $value ? 1 : 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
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

    public function mainSections($fvf_main_form_id)
    {

        //@kiran@20062024#userAdminModule - @kiran@14112024#brokenaccesscontrol
        $isAdmin = $this->User->checkModuleAdmin();
        if (!$isAdmin):
            show_error('Access Denied', 403);
            die;
        endif;
        //End

        // @maulik@18102024 - get linked_main_form,is_informationform column
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_form_main_image_question,global_tag_id,is_hide_submit_btn,fvf_nc_approvers,nc_form_id,is_defaultans_accept,is_mpcp_tag_id,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,is_hide_disabled_subform,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,is_secondary,workflow_approve_status,linked_main_form,is_informationform")[0] ?? "";

        $userArg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $company_user_list = $this->User->getUserlistResponsiblity($userArg);
        $data['company_user_list'] = $company_user_list;

        $data['formfield_list'] = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_field_id,fvf_main_field_name");

        //$data['sections'] = $this->FormViaFormMainModel->mainformSections($fvf_main_form_id);

        //gunjan@10072024 - Add setting option popup on admin/formviaform/main/field/sections page
        $mainform1 = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status")[0] ?? "";
        $data['sections'] = $this->FormViaFormMainModel->mainformSections1($fvf_main_form_id);
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform1->assigned_users);
        //@end

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['mainform_data'] = $mainform;
        $forms = $this->Sitefunction->fetchData("form_via_form_main_forms", array("module_id" => $this->module_id, "deleted_at" => "0000-00-00 00:00:00", "flowdata !=" => ""), "fvf_main_form_id,fvf_main_form_name") ?? array();
        $data['forms'] = $forms;
        //print_r($data);

        $data['global_tags'] = $this->FormViaFormMainModel->globalTagsForChecksheet(array("fvf_main_form_id" => $fvf_main_form_id, "module_id" => $this->module_id));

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
        $mainform1 = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "is_informationform,fvf_main_form_name,fvf_main_form_id,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,assigned_users,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,workflow_approve_status")[0] ?? "";
        // $data['sections'] = $this->FormViaFormMainModel->mainformSections1($fvf_main_form_id);
        $data['section'] = $this->Sitefunction->fetchData('form_via_form_main_sections', array("fvf_section_id" => $fvf_section_id, "deleted_at" => "0000-00-00 00:00:00"))[0] ?? '';
        $data['assigned_user'] = $this->User->getUserdataFromIds($mainform1->assigned_users);
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        // @maulik@25092024 - ##sectionTags
        $data['section_tags'] = $this->fetchSectionTags(array("company_id" => $this->company_id, "module_id" => $this->module_id, "global_tag_type" => "section"));
        //end
        //@kiran@10042025#sectionAnswerReferenceRequired
        $data["section_list"] = $this->Sitefunction->fetchData("form_via_form_main_sections", ["fvf_main_form_id" => $fvf_main_form_id, "fvf_section_id !=" => $fvf_section_id, "deleted_at" => "0000-00-00 00:00:00"], 'fvf_section_id,fvf_section_name');
        //end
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


    public function mainSectionStore()
    {
        $fvf_section_name = trim($this->input->post("fvf_section_name"));
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        if (!$fvf_section_name || !$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $section_already = $this->Sitefunction->fetchData("form_via_form_main_sections", array("deleted_at" => "0000-00-00 00:00:00", "fvf_main_form_id" => $fvf_main_form_id, "fvf_section_name" => $fvf_section_name), "fvf_section_id")[0] ?? "";

        if ($section_already) {
            $this->session->set_flashdata('error', 'Section already exits.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $sectionData = array(
            "fvf_section_name" => trim($fvf_section_name),
            "fvf_main_form_id" => $fvf_main_form_id,
            "created_at" => CURRENT_DATETIME
        );
        $sectionID = $this->Sitefunction->insertData("form_via_form_main_sections", $sectionData);

        $section_up = array("order_sequence" => $sectionID);
        $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $sectionID, $section_up);

        //@mitesh@22052025#mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Add Section',
            array(
                "Company ID" =>  $this->company_id,
                'User Id' => $user_id,
                'Section ID' => $sectionID,
                'Section Name' => trim($fvf_section_name)
            )
        );

        $this->session->set_flashdata('success', 'Section Inserted Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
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
        $section_data = $this->Sitefunction->fetchData("form_via_form_main_sections", array("fvf_section_id" => $fvf_section_id), 'fvf_main_form_id,fvf_section_name')[0] ?? "";
        if (!$fvf_section_id || !$section_data) {
            $this->session->set_flashdata('error', 'Delete error.');
            redirect($_SERVER['HTTP_REFERER']);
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

    public function exportQuestionExcelOld($form_id)
    {
        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $form_id), "fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        if (!$formdata) {
            return;
        }
        // $this->load->library("SpreadsheetLib");
        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);

        $sections = $this->FormViaFormMainModel->mainformSections($form_id);

        // $table_columns = array("section_id", "section_name", "question_id", "question_name", "question_image", "answer_type", "question_options", "option_image", "question_info1", "question_info2", "question_info3", "question_info4", "question_info5", "is_hide_question", "critical_point_mapping", "display_info_question", "image_attachment", "image_attachment_mandatory", "show_external_view", "is_remark", "is_number_value", "is_NC", "is_target_date", "is_enable_color_flag", "is_color_flag", "Is_na", "is_option_shuffle", "is_submit_onselect", "is_countermeasure_required", "is_answer_remark_required", "is_nc_hold", "is_improvement", "is_rnc", "is_task_completion_image_required", "is_dynamic_completion_date", "is_nc_label_first", "is_nc_label_second", "is_nc_label_third", "is_nc_label_fourth", "is_energy_difference_report", "radio_viewtype");
        $table_columns = array(
            "section_id",
            "section_name",
            "question_id",
            "question_name",
            "question_image",
            "answer_type",
            "question_options",
            "option_image",
            "question_info1",
            "question_info2",
            "question_info3",
            "question_info4",
            "question_info5",
            "is_hide_question",
            "critical_point_mapping",
            "display_info_question",
            "image_attachment",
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
            "radio_viewtype",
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
            "displayIngreaterEqual",
            "displayInlesserEqual",
            "is_camera_only",
            "is_autofill_answer",
            "fvf_max_question_number",
            "is_energy_difference_report",
            "is_local_directory",
            "local_directory_path",
            "number_value_label",
            "esg_answer_formula"
        );
        $column = 1; // Start with column index 1 (Excel columns start from 1, not 0)
        foreach ($table_columns as $field) {
            // Convert column index to Excel column letter
            $column_letter = Coordinate::stringFromColumnIndex($column);

            // Set the cell value
            $object->getActiveSheet()->setCellValue($column_letter . '1', $field);

            $column++; // Move to the next column
        }
        $excel_row = 2;
        $highestColumn = $object->getActiveSheet()->getHighestDataColumn();

        foreach ($sections as $key_a => $value_a) {
            $sectionQues = $this->FormViaFormMainModel->fvfQuestionListSectionWise($form_id, $value_a->fvf_section_id);

            foreach ($sectionQues as $value) {

                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(1) . $excel_row, $value_a->fvf_section_id);


                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(2) . $excel_row, $value_a->fvf_section_name);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(3) . $excel_row, $value->fvf_main_field_id);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(4) . $excel_row, $value->fvf_main_field_name);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(5) . $excel_row, $value->fvf_main_field_image);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(6) . $excel_row, $value->fvf_main_field_type);
                //get Options
                $question_options = $this->getFieldOptionsExcelExport($value->fvf_main_field_id, $value->fvf_main_field_type);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(7) . $excel_row, $question_options->options);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(8) . $excel_row, $question_options->option_images);
                //end
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(9) . $excel_row, $value->fvf_main_field_info);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(10) . $excel_row, $value->fvf_main_field_info2);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(11) . $excel_row, $value->fvf_main_field_info3);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(12) . $excel_row, $value->fvf_main_field_info4);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(13) . $excel_row, $value->fvf_main_field_info5);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(14) . $excel_row, $value->is_hide_question);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(15) . $excel_row, $value->is_critical_point_mapping);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(16) . $excel_row, $value->is_info_display_view);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(17) . $excel_row, $value->image_attachment);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(18) . $excel_row, $value->image_attachment_mandatory);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(19) . $excel_row, $value->show_external_view_flag);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(20) . $excel_row, $value->is_answer_remark);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(21) . $excel_row, $value->is_number_value);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(22) . $excel_row, $value->is_nc_flag);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(23) . $excel_row, $value->is_targetdate_required);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(24) . $excel_row, $question_options->enable_color_code_flag);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(25) . $excel_row, $question_options->is_color_flag);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(26) . $excel_row, $value->is_na);

                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(27) . $excel_row, $value->is_option_shuffle);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(28) . $excel_row, $value->is_submit_onselect);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(29) . $excel_row, $value->is_countermeasure_required);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(30) . $excel_row, $value->is_answer_remark_required);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(31) . $excel_row, $value->is_nc_hold);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(32) . $excel_row, $value->is_improvement);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(33) . $excel_row, $value->is_rnc);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(34) . $excel_row, $value->is_task_completion_image_required);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(35) . $excel_row, $value->is_dynamic_completion_date);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(36) . $excel_row, $value->is_nc_label_first);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(37) . $excel_row, $value->is_nc_label_second);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(38) . $excel_row, $value->is_nc_label_third);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(39) . $excel_row, $value->is_nc_label_fourth);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(40) . $excel_row, $value->is_energy_difference_report);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(41) . $excel_row, $value->radio_viewtype);

                // @maulik@16092024 - ##uploadquestionexcel
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(43), $value->number_min_range);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(43), $value->number_max_range);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(44), $value->is_remark_outrange);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(45), $value->scoring_min_range);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(46), $value->scoring_max_range);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(47), $value->scoring_step_range);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(48), $value->is_displayIn_QR);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(49), $value->enable_attachment);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(50), $value->multi_imageupload_limit);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(51), $value->past_days);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(52), $value->future_days);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(53), $value->type_settings);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(54), $value->question_user);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(55), $value->question_sku);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(56), $value->question_material);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(56), $value->question_resources);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(57), $value->special_barcode_module_id);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(58), $value->special_barcode_checksheet_id);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(59), $value->special_barcode_question_id);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(60), $value->special_barcode_parameters);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(61), $value->is_qrcode_answer);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(62), $value->is_qrcode_showalert);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(63), $value->qrcode_type);

                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(64), $question_options->is_notok_flag);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(65), $question_options->is_option_remark_required);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(66), $value->displayIngreaterEqual);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(67), $value->displayInlesserEqual);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(68), $value->is_camera_only);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(69), $value->is_autofill_answer);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(70), $value->fvf_max_question_number);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(71), $value->is_energy_difference_report);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(72), $value->is_local_directory);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(73), $value->local_directory_path);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(74), $value->number_value_label);
                $object->getActiveSheet()->setCellValue(Coordinate::stringFromColumnIndex(75), $value->esg_answer_formula);

                // end@maulik
                $excel_row++;
            }
        }
        //download code
        $name = $formdata->fvf_main_form_name . " Questions";



        ob_end_clean();
        header("Content-type: application/vnd.ms-excel");
        header('Content-Disposition: attachment;filename="' . $name . '.xlsx"');
        header("Pragma: no-cache");
        header("Expires: 0");
        ob_end_clean();
        $object_writer = IOFactory::createWriter($object, 'Excel2007');

        $object_writer->save('php://output');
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
        $sections = $this->FormViaFormMainModel->mainformSections($form_id);

        $table_columns = array(
            "section_id",
            "section_universal_tag", //@kiran@26082025#standardexcelupload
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
            foreach ($sectionQues as $value) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(1) . $excel_row, $value_a->fvf_section_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(2) . $excel_row, $value_a->universal_tag_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(3) . $excel_row, $value_a->fvf_section_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(4) . $excel_row, $value->fvf_main_field_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(5) . $excel_row, $value->fvf_main_field_name);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(6) . $excel_row, $value->universal_tag_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(7) . $excel_row, $value->fvf_main_field_image);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(8) . $excel_row, $value->fvf_main_field_type);

                // Get Options
                $question_options = $this->getFieldOptionsExcelExport($value->fvf_main_field_id, $value->fvf_main_field_type);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(9) . $excel_row, $question_options->options);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(10) . $excel_row, $question_options->option_images);

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(11) . $excel_row, $value->is_info_display_view);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(12) . $excel_row, $value->fvf_main_field_info);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(13) . $excel_row, $value->fvf_main_field_info2);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(14) . $excel_row, $value->fvf_main_field_info3);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(15) . $excel_row, $value->fvf_main_field_info4);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(16) . $excel_row, $value->fvf_main_field_info5);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(17) . $excel_row, $value->is_hide_question);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(18) . $excel_row, $value->is_critical_point_mapping);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(19) . $excel_row, $value->image_attachment);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(20) . $excel_row, $value->image_attachment_mandatory);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(21) . $excel_row, $value->show_external_view_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(22) . $excel_row, $value->is_answer_remark);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(23) . $excel_row, $value->is_number_value);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(24) . $excel_row, $value->is_nc_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(25) . $excel_row, $value->is_targetdate_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(26) . $excel_row, $question_options->enable_color_code_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(27) . $excel_row, $question_options->is_color_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(28) . $excel_row, $value->is_na);

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(29) . $excel_row, $value->is_option_shuffle);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(30) . $excel_row, $value->is_submit_onselect);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(31) . $excel_row, $value->is_countermeasure_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(32) . $excel_row, $value->is_answer_remark_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(33) . $excel_row, $value->is_nc_hold);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(34) . $excel_row, $value->is_improvement);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(35) . $excel_row, $value->is_rnc);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(36) . $excel_row, $value->is_task_completion_image_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(37) . $excel_row, $value->is_dynamic_completion_date);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(38) . $excel_row, $value->is_nc_label_first);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(39) . $excel_row, $value->is_nc_label_second);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(40) . $excel_row, $value->is_nc_label_third);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(41) . $excel_row, $value->is_nc_label_fourth);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(42) . $excel_row, $value->is_energy_difference_report);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(43) . $excel_row, $value->radio_viewtype);

                // @maulik@16092024 - ##uploadquestionexcel
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(44) . $excel_row, $value->number_min_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(45) . $excel_row, $value->number_max_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(46) . $excel_row, $value->is_remark_outrange);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(47) . $excel_row, $value->scoring_min_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(48) . $excel_row, $value->scoring_max_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(49) . $excel_row, $value->scoring_step_range);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(50) . $excel_row, $value->is_displayIn_QR);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(51) . $excel_row, $value->enable_attachment);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(52) . $excel_row, $value->multi_imageupload_limit);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(53) . $excel_row, $value->past_days);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(54) . $excel_row, $value->future_days);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(55) . $excel_row, $value->type_settings);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(56) . $excel_row, $value->question_user);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(57) . $excel_row, $value->question_sku);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(58) . $excel_row, $value->question_material);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(59) . $excel_row, $value->question_resources);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(60) . $excel_row, $value->special_barcode_module_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(61) . $excel_row, $value->special_barcode_checksheet_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(62) . $excel_row, $value->special_barcode_question_id);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(63) . $excel_row, $value->special_barcode_parameters);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(64) . $excel_row, $value->is_qrcode_answer);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(65) . $excel_row, $value->is_qrcode_showalert);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(66) . $excel_row, $value->qrcode_type);

                $sheet->setCellValue(Coordinate::stringFromColumnIndex(67) . $excel_row, $question_options->is_notok_flag);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(68) . $excel_row, $question_options->is_option_remark_required);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(69) . $excel_row, $value->displayIngreaterEqual);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(70) . $excel_row, $value->displayInlesserEqual);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(71) . $excel_row, $value->is_camera_only);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(72) . $excel_row, $value->is_autofill_answer);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(73) . $excel_row, $value->is_repeat_question);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(74) . $excel_row, $value->fvf_max_question_number);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(75) . $excel_row, $value->is_energy_difference_report);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(76) . $excel_row, $value->is_local_directory);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(77) . $excel_row, $value->local_directory_path);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(78) . $excel_row, $value->number_value_label);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(79) . $excel_row, $value->esg_answer_formula);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(80) . $excel_row, $question_options->options_value);
                $sheet->setCellValue(Coordinate::stringFromColumnIndex(81) . $excel_row, $value->is_outrange_nc_enabled);
                // end@maulik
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
        redirect($_SERVER['HTTP_REFERER']);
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
        redirect($_SERVER['HTTP_REFERER']);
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
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function defaultAnsAcceptStore()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_defaultans_accept" => $value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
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
            redirect($_SERVER['HTTP_REFERER']);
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
        redirect($_SERVER['HTTP_REFERER']);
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
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,fvf_form_main_question,is_display_resource,is_esg_form,fvf_nc_users,is_hira_checksheet,fvf_form_main_image_question,global_tag_id,is_hide_submit_btn,fvf_nc_approvers,nc_form_id,is_defaultans_accept,is_mpcp_tag_id,fvf_main_question_specification_first,fvf_main_question_specification_second,fvf_main_question_specification_third,fvf_main_question_specification_fourth,fvf_main_question_specification_fifth,is_hide_disabled_subform,fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth,is_sequence_wise_audit,is_section_show,is_signature,is_section_wise_audit,is_ncclose_mandatory,is_checksheet_display_type,is_checksheet_question,checksheet_masking_name,fvf_nc_monitor_users_level_1,fvf_nc_monitor_users_level_2,fvf_nc_monitor_users_level_3,fvf_nc_monitor_users_time,is_enable_deep_link,android_package,ios_package,web_package,android_screen_package,is_section_shift_audit,is_lastsubmitdate_show,window_submission_count,window_startdate,window_enddate,is_secondary,is_allow_multiple_audit,form_logo,is_watermark,is_validation_form,process_cate_color,is_closure_form,edit_option_disable,is_soft_interlock,is_total_score,is_min_max_avg,is_api_validation,is_approval_required,is_min_max_sku,answer_prefix,is_section_shift_timecheck,is_self_nc_approve,is_audit_clone_feature,is_disable_sno,universal_tag_id,enable_auto_apply_sku_ranges,enable_edit_auditing,form_hidden_questions,is_checksheet_offline")[0] ?? ""; //@gunjan@28082024 - added is_self_nc_approve column to check self Nc approve checkbox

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
            redirect($_SERVER['HTTP_REFERER']);
        }

        $dataArray = array(
            'window_startdate' => !empty($startdate) ? date('Y-m-d', strtotime($startdate)) : '0000-00-00',
            'window_enddate' => !empty($enddate) ? date('Y-m-d', strtotime($enddate)) : '0000-00-00',
            'window_submission_count' => $no_of_submission
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $dataArray);
        $this->session->set_flashdata('success', 'Submission Count updated Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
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
            redirect($_SERVER['HTTP_REFERER']);
        }

        $questionNcLabelArr = array(
            'fvf_main_nc_label_first' => $fvf_main_nc_label_first,
            'fvf_main_nc_label_second' => $fvf_main_nc_label_second,
            'fvf_main_nc_label_third' => $fvf_main_nc_label_third,
            'fvf_main_nc_label_fourth' => $fvf_main_nc_label_fourth
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $questionNcLabelArr);
        $this->session->set_flashdata('success', 'Nc Label updated Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function subformDisabledHideStore()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_hide_disabled_subform" => $value ?? 0);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        redirect($_SERVER['HTTP_REFERER']);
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
        $sections = $this->FormViaFormMainModel->mainformSections($form_id);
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
        if (!$process_cate_color) {
            redirect($_SERVER['HTTP_REFERER']);
        }
        foreach ($process_cate_color as $id => $value):
            if (!$id)
                continue;
            $update = array("process_cate_color" => $value);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $update);
        endforeach;
        redirect($_SERVER['HTTP_REFERER']);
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

        // Check if the section already exists (Avoid duplicates)
        $isAlready = $this->Sitefunction->fetchData(
            "form_via_form_main_sections",
            array("fvf_section_name" => $section_name, "fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00")
        )[0] ?? [];
        if (!empty($isAlready) && $isAlready->fvf_section_id != $section_id) {
            // Section name already exists, return an error message
            $this->session->set_flashdata('error', 'Section name already exists.');
            redirect($_SERVER['HTTP_REFERER']);
            // return;
        }
        // end

        $fvf_section_users = $fvf_section_users ? implode(',', $fvf_section_users) : '';
        $sectionData = array(
            "fvf_section_name" => trim($section_name), //Update section name on update
            "is_repeat_section" => $is_repeat_section ? 1 : 0,
            "is_repeat_label" => $is_repeat_section ? $is_repeat_label : null,
            "fvf_section_users" => $fvf_section_users ? $fvf_section_users : null,
            "assigned_tag_id" => $section_tags ? $section_tags : 0,  // @maulik@25092024 - ##sectionTags
            "is_hide_section" => $is_hide_section ? 1 : 0,
            "required_section_id" => $required_section_id ? $required_section_id : null,
            "is_referenceaudit_filled" => $is_referenceaudit_filled ? $is_referenceaudit_filled : 0,
            "universal_tag_id" => $universal_tag_id !== '' ? $universal_tag_id : null
        );

        $sectionID = $this->Sitefunction->updateData("form_via_form_main_sections", "fvf_section_id", $section_id, $sectionData);
        if ($sectionID) {
            $this->session->set_flashdata('success', 'Settings Updated Successfully.');
            $url = $_SERVER['HTTP_REFERER'];
            redirect($url);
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
                //"created_at" => CURRENT_DATETIME,//@kiran@17042025
                "is_question_json" => $jsonData, //@gunjan@13072024 - Add is_question_json column to get text color and checkbox flag for question informationa nd specification
                "question_prefix" => $question_prefix[$qkey] ? $question_prefix[$qkey] : '', //@maulik@12-11-2024 ##-question-prefix
                "question_nc_approvers" => isset($question_nc_approvers[$qkey]) && is_array($question_nc_approvers[$qkey]) ? implode(',', $question_nc_approvers[$qkey]) : null, //@kiran@10012025#questionncapprovers
                "answer_remark_label" => $answer_remark_label[$qkey] ? $answer_remark_label[$qkey] : null, //@kiran@03072025#feature_answer_remark_label
                "is_repeat_question" => $is_repeat_question[$qkey] ? 1 : 0, //@kiran@01092025#isrepeatquestion
                "repeat_question_label" => $repeat_question_label[$qkey] ? $repeat_question_label[$qkey] : null, //@kiran@01092025#isrepeatquestion
            );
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
                        $question_image = time() . rand(10, 50) . "." . $question_image_ex[1];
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
                            $question_options_images_ex[$keyop] = time() . rand(10, 50) . "." . $question_op_image_ex[1];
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
                        $question_image = time() . rand(10, 50) . "." . $question_image_ex[1];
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
                            $question_options_images_ex[$keyop] = time() . rand(10, 50) . "." . $question_op_image_ex[1];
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

    public function excelUploadMainFormNewBackup16092024()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);

        foreach ($object->getWorksheetIterator() as $worksheet) {
            $highestRow = $worksheet->getHighestRow();
            // $highestColumn = $worksheet->getHighestColumn();

            $columns_array = array();
            for ($crow = 0; $crow <= 50; $crow++) {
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

                $answer_type_valid = array("Textbox", "Number", "no_answer_type", "DateTime", "Date", "Location", "QrBarCode", "Attachment", "ocr_scan", "rfid", "Dropdown", "Radio", "Checkbox", "Scoring", "Email");
                $fvf_main_field_type_index = array_search('answer_type', $columns_array) ?? '';
                $fvf_main_field_type = $fvf_main_field_type_index !== false ? trim($worksheet->getCellByColumnAndRow($fvf_main_field_type_index, $row)->getValue()) : '';

                if (!in_array($fvf_main_field_type, $answer_type_valid)) {
                    continue;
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
                        $question_image = time() . rand(10, 50) . "." . $question_image_ex[1];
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
                    "radio_viewtype" => $radio_viewtype ? 1 : 0, //vipin@02May2023
                    // "is_hide_question" => 0, //@kiran@23032024
                    "created_at" => CURRENT_DATETIME
                );


                //@kiran@28072023
                $question_options_number = array_filter(explode('##', $question_options));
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
                $question_options_ex = array_filter(explode('##', $question_options), function ($value) {
                    return $value !== '';
                });

                $question_options_images_ex = array_filter(explode('##', $question_options_images));

                //color 
                $is_color_flag_ex = array_filter(explode('##', $is_color_flag));
                // print_r($is_color_flag_ex);

                $is_enable_color_flag_ex = array_filter(explode('##', $is_enable_color_flag));

                if (!$question_options_ex) {
                    continue;
                }

                foreach ($question_options_ex as $keyop => $value_op) {

                    if ($question_options_images_ex[$keyop] && $question_options_images_ex[$keyop] != 'N/A' && $fvf_main_field_type == "Radio") {
                        $imagePath = FCPATH . "/uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/" . $question_options_images_ex[$keyop];
                        $question_op_image_ex = explode('.', $question_options_images_ex[$keyop]);
                        if ($question_op_image_ex) {
                            $question_options_images_ex[$keyop] = time() . rand(10, 50) . "." . $question_op_image_ex[1];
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


        $fvf_main_form_id = $this->input->post("fvf_main_form_id");






        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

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

        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //@gunjan@06082025 - Added validation for Modle,Part Name, Part No, Class, Rev No, Source, Critical Grade, Rev Date, Location 
        $modelValue = $worksheet->getCell('B1')->getValue();
        if (empty($modelValue)) {
            // Handle error: B1 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row B1 cannot be blank in column B for Model.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $partName = $worksheet->getCell('B2')->getValue();
        if (empty($partName)) {
            // Handle error: B2 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row B2 cannot be blank in column B for Part Name.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $partNo = $worksheet->getCell('B3')->getValue();
        if (empty($partNo)) {
            // Handle error: B3 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row B3 cannot be blank in column B for Part No.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $class = $worksheet->getCell('D1')->getValue();
        if (empty($class)) {
            // Handle error: D1 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row D1 cannot be blank in column D for Class.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $revNo = $worksheet->getCell('D2')->getValue();
        if (empty($revNo)) {
            // Handle error: D2 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row D2 cannot be blank in column D for Revision No.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $source = $worksheet->getCell('D3')->getValue();
        if (empty($source)) {
            // Handle error: D3 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row D3 cannot be blank in column D for Source');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $criticalGrade = $worksheet->getCell('F1')->getValue();
        if (empty($criticalGrade)) {
            // Handle error: F1 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row F1 cannot be blank in column F for Critical grade');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $revDate = $worksheet->getCell('F2')->getValue();
        if (empty($revDate)) {
            // Handle error: F2 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row F2 cannot be blank in column F for Rev Date');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $location = $worksheet->getCell('F3')->getValue();
        if (empty($location)) {
            // Handle error: F3 colunm is blank
            $this->session->set_flashdata('error', 'Error: Row F3 cannot be blank in column F for Location');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@gunjan@06082025 - end

        $cellValue = $worksheet->getCell('F2')->getValue();
        if (!empty($cellValue) && !is_numeric($cellValue)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue1 = $worksheet->getCell('P4')->getValue();
        if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Revision history Serial no 
        $revisionSerialNo = $worksheet->getCell('G7')->getValue();
        if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }
            }
        }
        //@end

        // Define the range to check for merged cells (G6 to filled data) for Revision History 
        $revisionStartCell = 'G6';
        $revisionCell = $row - 1;
        $revisionEndCell = 'J' . $revisionCell;

        if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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
                            $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
                //@end
                break; // Exit the loop if column K value is blank
            }

            //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
            if ($worksheet->getCell('K' . $row)->getValue() == 'COMPLAINT HANDLING') {
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;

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
                    mkdir($uploadPath, 0777, true);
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



            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl;
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }







    public function excelUploadMainFormNewPQCS_backup22072025()
    {




        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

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

        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue = $worksheet->getCell('F2')->getValue();
        if (!empty($cellValue) && !is_numeric($cellValue)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue1 = $worksheet->getCell('P4')->getValue();
        if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Revision history Serial no 
        $revisionSerialNo = $worksheet->getCell('G7')->getValue();
        if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }
            }
        }
        //@end

        // Define the range to check for merged cells (G6 to filled data) for Revision History 
        $revisionStartCell = 'G6';
        $revisionCell = $row - 1;
        $revisionEndCell = 'J' . $revisionCell;

        if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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
                            $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
                //@end
                break; // Exit the loop if column K value is blank
            }

            //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
            if ($worksheet->getCell('K' . $row)->getValue() == 'COMPLAINT HANDLING') {
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                                if ($excelDate != '') {
                                    $unixDate = ($excelDate - 25569) * 86400;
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
            //die;
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID, "deleted_at" => "0000-00-00 00:00:00"));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl;
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }


    // @gunjan@17062024-Excel insert for answers for PQCS2"
    public function excelUploadMainFormNewPQCS_Backup12Sep2024()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

        // Check entry in audit table for linked form
        $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "'")->num_rows();

        // uploaded File name
        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $sheet_name = 'PQCS_1';
        $object = IOFactory::load($path);
        //$worksheet = $object->getActiveSheet();
        $worksheet = $object->getSheetByName($sheet_name);

        //@pqcs excel validation starts here 
        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            //}
            //Get Audit Id
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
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
                                if ($excelDate != '') {
                                    $unixDate = ($excelDate - 25569) * 86400;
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
            //die;
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=workflow_list';
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }
    //end

    // @gunjan@17062024-Excel insert for answers for PQCS2"
    public function excelUploadMainFormNewPQCS_BackupWithValidation02Aug2024()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["question_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

        // Check entry in audit table for linked form
        $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "'")->num_rows();

        // uploaded File name
        $path = $_FILES["question_excel_file"]["tmp_name"];

        // $this->load->library("SpreadsheetLib");
        $sheet_name = 'PQCS_1';
        $object = IOFactory::load($path);
        //$worksheet = $object->getActiveSheet();
        $worksheet = $object->getSheetByName($sheet_name);

        // ini_set('display_errors', '1');
        // ini_set('display_startup_errors', '1');
        // error_reporting(E_ALL);

        //@pqcs excel validation starts here 
        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); //last column with data

        // Iterate through columns to find the first filled column
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $first_filled_column = null;

        for ($col = 0; $col < $highestColumnIndex; $col++) {
            $cellValue = $worksheet->getCellByColumnAndRow($col + 1, 1)->getValue();
            if (!empty($cellValue)) {
                $first_filled_column = Coordinate::stringFromColumnIndex($col);
                break;
            }
        }
        //end

        // validation to check first cell must be A and it should not be blank
        //if($worksheet->getCell($first_filled_column.'1')->getValue()=='' || $first_filled_column!='A' )
        if ($worksheet->getCell('A1')->getValue() == '' || $first_filled_column != 'A') {
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        // validation to check column start with column A and ends with column S
        if ($first_filled_column != 'A' || $highestColumn != 'T') {
            $this->session->set_flashdata('error', 'Data must be entered between column A to S');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        // Define the range to check for merged cells (A1 to F3)
        $startCell = 'A1';
        $endCell = 'F3';

        if ($this->isAnyCellMerged($worksheet, $startCell, $endCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue = $worksheet->getCell('F2')->getValue();
        if (!empty($cellValue) && !is_numeric($cellValue)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell F2 does not contain a valid date in column F.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue1 = $worksheet->getCell('P4')->getValue();
        if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Revision history Serial no 
        $revisionSerialNo = $worksheet->getCell('G7')->getValue();
        if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }
            }
        }
        //@end

        // Define the range to check for merged cells (G6 to filled data) for Revision History 
        $revisionStartCell = 'G6';
        $revisionCell = $row - 1;
        $revisionEndCell = 'J' . $revisionCell;

        if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
        for ($row = 7; $row <= $highestRow; $row++) { //echo $row; die;
            // Get value of column K in the current row
            $serialNo_value = $worksheet->getCell('K' . $row)->getValue();

            // Check if column K value is blank or null
            if (empty($serialNo_value)) {
                $getEmptyCellNo = 'K' . $row;
                $getCellNo = $row + '3'; // get complaint handling serial no cell
                if ($worksheet->getCell('K' . $getCellNo)->getValue() != '1') {
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no cannot be blank and it must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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

                    if ($columnI_value != '') {
                        if (!is_numeric($columnI_value)) {
                            // Handle error: Not a valid date in column I for revision history
                            $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
                //@end
                break; // Exit the loop if column K value is blank
            }

            if ($worksheet->getCell('K' . $row)->getValue() == 'COMPLAINT HANDLING') {
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
        }
        //@end
        //echo 'ddd'.$row; die;
        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $complaintCellNo = $getCellNo - 1;
        $complaintStartCell = 'K' . $complaintCellNo;
        $complaintCell = $row1 - 1;
        $complaintEndCell = 'M' . $complaintCell;

        if ($this->isAnyCellMerged($worksheet, $complaintStartCell, $complaintEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end

        //pqcs excel validation ends here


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
            //}
            //Get Audit Id
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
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
                                if ($excelDate != '') {
                                    $unixDate = ($excelDate - 25569) * 86400;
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
            //die;
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=workflow_list';
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }
    //end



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

        // if($_SERVER['HTTP_HOST'] == HERO_URL)
        // {
        //@gunjan@24062024-Get linked form id and check if audit is done against linked form or not
        $form_via_form_main_form = $this->db->query("SELECT *  FROM form_via_form_main_forms WHERE fvf_main_form_id =$formId ")->result();

        $is_informationform = $form_via_form_main_form[0]->is_informationform; 
        $module_id = $form_via_form_main_form[0]->module_id;
        $company_id = $form_via_form_main_form[0]->company_id;

        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $formId . "' and is_informationform='1' order by fvf_main_form_id desc limit 1)")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;
        $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE deleted_at='0000-00-00 00:00:00' AND fvf_main_form_id='" . $linkedFormID . "'")->num_rows(); //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition
        $getAuditId = $this->db->query("SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "' AND deleted_at = '0000-00-00 00:00:00'")->result();//@kiran@20082025 - Added deleted_at flag in where condition report link ID

        //@gunjan@24062024-Get main form audit count to check if questions are uploded or not
        $getMainFormAuditCount = $this->db->query("SELECT * FROM form_via_form_main_fields WHERE fvf_main_form_id='" . $formId . "' AND deleted_at = '0000-00-00 00:00:00'")->num_rows(); //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition

        $assignPQCS = $this->db->query("SELECT module_department FROM modules WHERE module_id = (SELECT module_id FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "' )")->result();
        $modDept = $assignPQCS[0]->module_department;
        // @maulik@06092024 - hide standard excel upload div in hero url
        $workflowApproveStatus = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "'")->result();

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
            'workflowApproveStatus' => $workflowApproveStatus[0]->workflow_approve_status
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

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){
            $this->load->view('form_via_form/main/new/upload_excel_new', $data);
        } else {
            $this->load->view('form_via_form/main/new/upload_excel', $data);
        }
        
        // }
        // else
        // {
        //     redirect($_SERVER['HTTP_REFERER']);
        // }
    }

    //@kiran@20112025#heronewurlchanges - PQCS bold Report Static Links Hero
    function pqcsStaticReports($arg)
    {
        $auditId = $arg['auditId'];
        $fvf_main_form_id = $arg['fvf_main_form_id'];
        $heroUrl = HERO_URL; // Assuming HERO_URL is defined as a constant
        $boldReportSite1URL = "https://xreport.dfos.co/reporting/site/site1";
        
        if($_SERVER['HTTP_HOST'] == 'dfos.heromotocorp.com')
        {
            $boldReportSite1URL = "https://dfosreport.heromotocorp.com/reporting/site/site1";

            $reportUrls = [
                "npd_pqcs1" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/84cc1323-11f3-4560-95e2-85b08b545508/Hero_moto_corp/NPD%20PQCS%201%20Live?audit_id_pcqs_1={$auditId}",
                "npd_pqcs2" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/f363e469-ae77-4bfb-b4d5-a0fd19d8db21/Hero_moto_corp/NPD%20PQCS%202%20Live?detail={$fvf_main_form_id}",
                "hero_pqcs1_sample" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/052d12fb-52e5-4b9f-9344-447f0984e069/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1={$auditId}",
                "PQCS_2_Satyam_Auto" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/e9724f89-7d43-4b18-bb0f-5b5307542b37/Hero_moto_corp/PQCS_2_Satyam_Auto?detail={$fvf_main_form_id}"
            ];
        }
        else
        {
            $reportUrls = [
                "npd_pqcs1" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/02ec7754-c15a-4863-8302-1eb4be96fc02/Hero_moto_corp/NPD%20PQCS%201%20Live?audit_id_pcqs_1={$auditId}",
                "npd_pqcs2" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/45edff10-e12c-455b-9363-c840b1ee1ae9/Hero_moto_corp/NPD%20PQCS%202%20Live?detail={$fvf_main_form_id}",
                "hero_pqcs1_sample" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1={$auditId}",
                "PQCS_2_Satyam_Auto" => "https://{$heroUrl}/dfos/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?detail={$fvf_main_form_id}"
            ];
        }

        return $reportUrls;
    }
    //end@kiran@20112025

    public function processExcel_meetesh()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                redirect($_SERVER['HTTP_REFERER']);
            }

            /*
            #### Save General Section
            */

            $generalSectionName = "General Details";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                $this->insertQuestion($data);
            }
            /*
            #### End - Save General Section
            */

            $path = $_FILES["question_excel_file"]["tmp_name"];

            // $this->load->library("SpreadsheetLib");
            $object = IOFactory::load($path);

            /*
            #### Tier-II Supplier Confirmation - Start -10062024
            # Read worksheet 1 - Suggested PQCS 1
            */

            $partNo = 11; #Column L from Sheet 1
            $partName = 12; #Column M from Sheet 1
            $info1 = 14; #O column from Sheet 1
            $info2 = 15; #P column from Sheet 1
            $info3 = 16; #Q column from Sheet 1
            $info4 = 17; #R column from Sheet 1
            $info5 = 18; #S column from Sheet 1

            $staticFieldType = "Dropdown";

            $staticDropDownAnswers = [
                "Conforming" => [
                    'question' => [],
                    'is_notok_flag' => null,
                    'is_option_remark_required' => 0
                ],
                "Non-Conforming" => [
                    'question' => [],
                    'is_notok_flag' => null,
                    'is_option_remark_required' => 1
                ]
            ];

            $sectionName = "Tier-II Supplier Confirmation";
            $sectionID = $this->getSectionId($sectionName, $fvf_main_form_id);
            $worksheet = $object->getSheet(0); // Index 1 represents the second sheet
            $highestRow = $worksheet->getHighestRow();

            $supplierValueTitle = trim($worksheet->getCell("O6")->getValue());
            $locationByTitle = trim($worksheet->getCell("P6")->getValue());
            $rawMaterialMethodTitle = trim($worksheet->getCell("Q6")->getValue());
            $supplierRMSourceTitle = trim($worksheet->getCell("R6")->getValue());
            $rmLocationTitle = trim($worksheet->getCell("S6")->getValue());

            for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
            {
                $partNoValue = trim($worksheet->getCellByColumnAndRow($partNo, $row)->getValue());
                $partNameValue = trim($worksheet->getCellByColumnAndRow($partName, $row)->getValue());

                $mainFieldInfo1_1 = $supplierValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($info1, $row)->getValue());
                $mainFieldInfo2_1 = $locationByTitle . " - " . trim($worksheet->getCellByColumnAndRow($info2, $row)->getValue());
                $mainFieldInfo3_1 = $rawMaterialMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($info3, $row)->getValue());
                $mainFieldInfo4_1 = $supplierRMSourceTitle . " - " . trim($worksheet->getCellByColumnAndRow($info4, $row)->getValue());
                $mainFieldInfo5_1 = $rmLocationTitle . " - " . trim($worksheet->getCellByColumnAndRow($info5, $row)->getValue());

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;

                $data->queSpec1 = "";
                $data->queSpec2 = "";
                $data->queSpec4 = "";

                $data->is_na = 0;
                $data->is_answer_remark = 0;
                $data->image_attachment = 0;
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

            /*
            #### Tier-II Supplier Confirmation - End
            */

            //$worksheet = $object->getSheet(1); // Index 1 represents the second sheet
            $sheet_name = 'PQCS_2';
            $worksheet = $object->getSheetByName($sheet_name);
            $highestRow = $worksheet->getHighestRow();
            $currentProcessName = "";

            #StaticColumns
            $processColumn = 2; #C Column
            $seqOfProcessColumn = 0; #A Column

            $questionColumn_1 = 7; #H - Control Item
            $questionColumn_2 = 14;

            $specifiedValue_1 = 8;
            $specifiedValue_2 = 15;

            $inspectedBy_1 = 9;
            $inspectedBy_2 = 16;

            $inspectionMethod_1 = 10;
            $inspectionMethod_2 = 17;

            $inspectionFrquency_1 = 11;
            $inspectionFrquency_2 = 18;

            $dataFrom_1 = 12;
            $dataFrom_2 = 19;

            $queSpec1Col = 4; #E-Trouble Mode
            $queSpec2Col = 3; #D-Cycle Time

            $queSpec3Col_1 = 1; #B-Machine Name/Type
            $queSpec3Col_2 = 1; #B-Machine Name/Type

            $queSpec4Col = 20; #Details of Process/Sketch
            $queSpec5Col_1 = 5; #F-Important Term
            $queSpec5Col_2 = 13; #N-Important Term

            $staticCriticalPointCheckText = ["CTQ", "CTS", "CTP", "P"];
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
                "Conforming" => [
                    'question' => [],
                    'is_notok_flag' => null,
                    'is_option_remark_required' => 0
                ],
                "Non-Conforming" => [
                    'question' => [
                        'question_name' => 'Category of NCs',
                        'answer_type' => 'Checkbox',
                        'answer_values' => $staticCheboxValues
                    ],
                    'is_notok_flag' => 1,
                    'is_option_remark_required' => 1
                ],
                "Needs Improvement" => [
                    'question' => [
                        'question_name' => 'Category of NCs',
                        'answer_type' => 'Checkbox',
                        'answer_values' => $staticCheboxValues,
                        'is_notok_flag' => 1
                    ],
                    'is_notok_flag' => 1,
                    'is_option_remark_required' => 1
                ]
            ];

            for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_1 = trim($worksheet->getCellByColumnAndRow($questionColumn_1, $row)->getValue());

                $mainFieldInfo1_1 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_1, $row)->getValue());
                $mainFieldInfo2_1 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_1, $row)->getValue());
                $mainFieldInfo3_1 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_1, $row)->getValue());
                $mainFieldInfo4_1 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_1, $row)->getValue());
                $mainFieldInfo5_1 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_1, $row)->getValue());

                // echo "<pre>";
                // echo "Section Name = ".$processName."<br>";
                // echo "Question 1 = ".$question_1."<br>";
                // echo "Question 2 = ".$question_2."<br><br>";   

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;

                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

                $data->is_na = 1;
                $data->is_answer_remark = 1;
                $data->image_attachment = 1;
                $data->show_external_view_flag = 1;

                $data->is_improvement = 0;
                $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                $data->is_rnc = 1;
                $data->is_info_display_view = 1;

                if ($question_1) {
                    $data->qvalue = $question_1 . " - QUALITY";
                    $data->mainFieldInfo1 = $mainFieldInfo1_1;
                    $data->mainFieldInfo2 = $mainFieldInfo2_1;
                    $data->mainFieldInfo3 = $mainFieldInfo3_1;
                    $data->mainFieldInfo4 = $mainFieldInfo4_1;
                    $data->mainFieldInfo5 = $mainFieldInfo5_1;
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_1, $row)->getValue());

                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_1, $row)->getValue());
                    $data->criticalPointMapping = (in_array($data->queSpec5, $staticCriticalPointCheckText)) ? 1 : 0;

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
            }

            #Part 2
            $currentProcessName = "";
            for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_2 = trim($worksheet->getCellByColumnAndRow($questionColumn_2, $row)->getValue());

                $mainFieldInfo1_2 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_2, $row)->getValue());
                $mainFieldInfo2_2 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_2, $row)->getValue());
                $mainFieldInfo3_2 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_2, $row)->getValue());
                $mainFieldInfo4_2 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_2, $row)->getValue());
                $mainFieldInfo5_2 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_2, $row)->getValue());

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;
                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

                $data->is_na = 1;
                $data->is_answer_remark = 1;
                $data->image_attachment = 1;
                $data->show_external_view_flag = 1;

                $data->is_improvement = 0;
                $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                $data->is_rnc = 1;
                $data->is_info_display_view = 1;

                if ($question_2) {
                    $data->qvalue = $question_2 . " - MANUFACTURING";
                    $data->mainFieldInfo1 = $mainFieldInfo1_2;
                    $data->mainFieldInfo2 = $mainFieldInfo2_2;
                    $data->mainFieldInfo3 = $mainFieldInfo3_2;
                    $data->mainFieldInfo4 = $mainFieldInfo4_2;
                    $data->mainFieldInfo5 = $mainFieldInfo5_2;
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_2, $row)->getValue());

                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_2, $row)->getValue());
                    $data->criticalPointMapping = (in_array($data->queSpec5, $staticCriticalPointCheckText)) ? 1 : 0;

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
            }

            /*
            #### Save General Highlight
            */

            $generalSectionName = "General Highlights";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                $data->criticalPointMapping = 0;
                $data->is_na = 0;
                $data->is_answer_remark = 0;
                $data->image_attachment = 0;
                $data->show_external_view_flag = 0;
                $data->is_improvement = 0;
                $data->is_number_value = 0;
                $data->is_rnc = 0;
                $data->is_info_display_view = '';
                $this->insertQuestion($data);
            }
            /*
            #### End - Save General Section
            */

            //echo "Done";die;
            $this->session->set_flashdata('success', 'Excel Imported Successfully');

            redirect(site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id);
        } else {
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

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

    public function processExcel_backup22012025()
    {

        if ($_SERVER['HTTP_HOST'] == HERO_URL) {

            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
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

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U'); 
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'A' . $row;
                    $getCellNo = $row + '1';  // get complaint handling serial no cell
                    if ($worksheet->getCell('A' . $getCellNo)->getValue() == '') {
                        $this->session->set_flashdata('error', 'Error: Only one blank row is allowed before lengends row.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    // Get value of column I in the current row
                    $processName_value = $worksheet->getCell('C' . $row1)->getValue(); //get Process name values from column H
                    $serialNo_value = $worksheet->getCell('A' . $row1)->getValue(); //get sequence of process values from column H
                    $controlItem_value = $worksheet->getCell('H' . $row1)->getValue(); //get control unit values from column H
                    $controlItem_value2 = $worksheet->getCell('O' . $row1)->getValue(); //get control unit values from column O
                    $importantItem_value = $worksheet->getCell('F' . $row1)->getValue(); //get Important Item values from column O

                    // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    if (empty($serialNo_value) && empty($processName_value)) {
                        break; // Exit the loop if column A and C value is blank
                    }
                    // Handle error: validation to check Sequence of process value
                    if (empty($serialNo_value)) {
                        $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Process Name value
                    if (empty($processName_value)) {
                        $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Control Items value
                    if (empty($controlItem_value) && empty($controlItem_value2)) {
                        $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Important Items value
                    if ($importantItem_value != '') {
                        if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                            $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            /*
            #### Save General Section
            */

            $generalSectionName = "General Details";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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

            //$path = $_FILES["question_excel_file"]["tmp_name"];

            //$this->load->library("SpreadsheetLib");
            //$object = IOFactory::load($path);

            /*
            #### Tier-II Supplier Confirmation - Start -10062024
            # Read worksheet 1 - Suggested PQCS 1
            */

            $partNo = 11; #Column L from Sheet 1
            $partName = 12; #Column M from Sheet 1
            $info1 = 14; #O column from Sheet 1
            $info2 = 15; #P column from Sheet 1
            $info3 = 16; #Q column from Sheet 1
            $info4 = 17; #R column from Sheet 1
            $info5 = 18; #S column from Sheet 1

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

            for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
            {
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
            $processColumn = 2; #C Column
            $seqOfProcessColumn = 0; #A Column

            $questionColumn_1 = 7; #H - Control Item
            $questionColumn_2 = 14;

            $specifiedValue_1 = 8;
            $specifiedValue_2 = 15;

            $inspectedBy_1 = 9;
            $inspectedBy_2 = 16;

            $inspectionMethod_1 = 10;
            $inspectionMethod_2 = 17;

            $inspectionFrquency_1 = 11;
            $inspectionFrquency_2 = 18;

            $dataFrom_1 = 12;
            $dataFrom_2 = 19;

            $queSpec1Col = 4; #E-Trouble Mode
            $queSpec2Col = 3; #D-Cycle Time

            $queSpec3Col_1 = 1; #B-Machine Name/Type
            $queSpec3Col_2 = 1; #B-Machine Name/Type

            $queSpec4Col = 20; #Details of Process/Sketch
            $queSpec5Col_1 = 5; #F-Important Term
            $queSpec5Col_2 = 13; #N-Important Term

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
                ],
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
            ];

            for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getValue() ?? '');
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getValue() ?? '');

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
            }

            #Part 2
            $currentProcessName = "";
            for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
            {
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
            }

            /*
            #### Save General Highlight
            */

            $generalSectionName = "General Highlights";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
            $this->session->set_flashdata('success', 'Excel Imported Successfully');
            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function processExcel_backup21042025()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL || $_SERVER['HTTP_HOST'] == 'qa.dfos.co' || $_SERVER['HTTP_HOST'] == 'devn.dfos.co') {

            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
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

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue();

                $processName_value = $worksheet->getCell('C' . $row)->getValue(); //get Process name values from column H
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue(); //get sequence of process values from column H
                $controlItem_value = $worksheet->getCell('H' . $row)->getValue(); //get control unit values from column H
                $controlItem_value2 = $worksheet->getCell('O' . $row)->getValue(); //get control unit values from column O
                $importantItem_value = $worksheet->getCell('F' . $row)->getValue(); //get Important Item values from column O

                // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                if (empty($serialNo_value) && empty($processName_value)) {
                    $this->session->set_flashdata('error', 'Error: Sequence of process and Process name cannot be blank.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                    //break; // Exit the loop if column A and C value is blank
                }
                // Handle error: validation to check Sequence of process value
                if (empty($serialNo_value)) {
                    $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Process Name value
                if (empty($processName_value)) {
                    $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Control Items value
                if (empty($controlItem_value) && empty($controlItem_value2)) {
                    $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Important Items value
                if ($importantItem_value != '') {
                    if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                        $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                }

                // Check if column K value is blank or null
                // if (empty($serialNo_value)) {
                //     $getEmptyCellNo = 'A' . $row;
                //     $getCellNo = $row + '1';  // get complaint handling serial no cell
                //     $value = $worksheet->getCell('A' . $getCellNo)->getValue();
                //     if ($value === '' || $value === 0 ) { echo "hello";
                //         $this->session->set_flashdata('error', 'Error: Sequence of Process can not be 0 or blank.');
                //         echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                //         exit;
                //     }
                //     //@end
                //     break; // Exit the loop if column K value is blank
                // }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    echo $row1;
                    // Get value of column I in the current row
                    // $processName_value = $worksheet->getCell('C' . $row1)->getValue(); //get Process name values from column H
                    // $serialNo_value = $worksheet->getCell('A' . $row1)->getValue(); //get sequence of process values from column H
                    // $controlItem_value = $worksheet->getCell('H' . $row1)->getValue(); //get control unit values from column H
                    // $controlItem_value2 = $worksheet->getCell('O' . $row1)->getValue(); //get control unit values from column O
                    // $importantItem_value = $worksheet->getCell('F' . $row1)->getValue(); //get Important Item values from column O

                    // // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    // if (empty($serialNo_value) && empty($processName_value)) {
                    //     break; // Exit the loop if column A and C value is blank
                    // } echo $serialNo_value;
                    // // Handle error: validation to check Sequence of process value
                    // if (empty($serialNo_value)) { echo "fff";
                    //     $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                    //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    //     exit;
                    // }

                    // // Handle error: validation to check Process Name value
                    // if (empty($processName_value)) {
                    //     $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                    //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    //     exit;
                    // }

                    // // Handle error: validation to check Control Items value
                    // if (empty($controlItem_value) && empty($controlItem_value2)) {
                    //     $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                    //     echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    //     exit;
                    // }

                    // // Handle error: validation to check Important Items value
                    // if ($importantItem_value != '') {
                    //     if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                    //         $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                    //         echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    //         exit;
                    //     }
                    // }
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            die;
            $this->db->trans_start();
            try {
                /*
                #### Save General Section
                */

                $generalSectionName = "General Details";
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                    ],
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
                $this->session->set_flashdata('success', 'Excel Imported Successfully');

                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $this->session->set_flashdata('error', 'Excel Imported failed. Error - ' . $e->getMessage());
            }

            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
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

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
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

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            
            if(!empty($worksheet)){
                $highestColumn = $worksheet->getHighestColumn(); // Last column with data
            }

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 1; $col <= $highestColumnIndex; $col++) { // Start from 1-based index
                $columnLetter = Coordinate::stringFromColumnIndex($col); // Convert index to column letter
                $cellValue = $worksheet->getCell($columnLetter . '1')->getFormattedValue(); // Use getCell with coordinate
                if (!empty($cellValue)) {
                    $first_filled_column = $columnLetter; // Set first filled column
                    break;
                }
            }
            // validation to check first cell must be A and it should not be blank
            if ($worksheet->getCell('A1')->getFormattedValue() == '') {
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getFormattedValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getFormattedValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'A' . $row;
                    $getCellNo = $row + '1';  // get complaint handling serial no cell
                    if ($worksheet->getCell('A' . $getCellNo)->getFormattedValue() == '') {
                        $this->session->set_flashdata('error', 'Error: Only one blank row is allowed before lengends row.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    // Get value of column I in the current row
                    $processName_value = $worksheet->getCell('C' . $row1)->getFormattedValue(); //get Process name values from column H
                    $serialNo_value = $worksheet->getCell('A' . $row1)->getFormattedValue(); //get sequence of process values from column H
                    $controlItem_value = $worksheet->getCell('H' . $row1)->getFormattedValue(); //get control unit values from column H
                    $controlItem_value2 = $worksheet->getCell('O' . $row1)->getFormattedValue(); //get control unit values from column O
                    $importantItem_value = $worksheet->getCell('F' . $row1)->getFormattedValue(); //get Important Item values from column O

                    // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    if (empty($serialNo_value) && empty($processName_value)) {
                        break; // Exit the loop if column A and C value is blank
                    }
                    // Handle error: validation to check Sequence of process value
                    if (empty($serialNo_value)) {
                        $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Process Name value
                    if (empty($processName_value)) {
                        $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Control Items value
                    if (empty($controlItem_value) && empty($controlItem_value2)) {
                        $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Important Items value
                    if ($importantItem_value != '') {
                        if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                            $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $this->db->trans_start();
            try {
                /*
                #### Save General Section
                */

                $generalSectionName = "General Details";
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                $sectionID = $this->getSectionId($QAVChecklistSectionName, $fvf_main_form_id);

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
                    $data->is_answer_remark = 1;
                    $data->image_attachment = 1;
                    $data->show_external_view_flag = 1;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
                    #Json Data for Question Specification Flag and color code - FRD 302000 @mitesh@05092024
                    $data->is_question_json = $this->getQuestionJson($data);
                    $questionID = $this->insertQuestion($data);

                    $staticFieldType = "Dropdown";
                    $staticRadioAnswers = [
                        "Yes" => [
                            'question' => [],
                            'is_notok_flag' => null,
                            'is_option_remark_required' => 0,
                            'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            'is_color_flag' => '#86B953' #mitesh16072024 - Color hex code
                        ],
                        "No" => [
                            'question' => [],
                            'is_notok_flag' => null,
                            'is_option_remark_required' => 1,
                            'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                            'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                        ]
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
                        'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                    ],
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
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getFormattedValue() ?? '');
                        if (!$processName) {
                            break;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getFormattedValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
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
                        $processName = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($processColumn) . $row)->getFormattedValue() ?? '');
                        if (!$processName) {
                            break;
                        }

                        $sequenceProcess = trim($worksheet->getCell(Coordinate::stringFromColumnIndex($seqOfProcessColumn) . $row)->getFormattedValue() ?? '');

                        if ($sequenceProcess) {
                            $processName = $sequenceProcess . " - " . $processName;
                        }

                        if ($currentProcessName != $processName) {
                            $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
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
                $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                    $data->image_attachment = 1; //Enable Image Attachment Check - FRD 302000 @mitesh@05092024
                    $data->show_external_view_flag = 1;
                    $data->is_improvement = 0;
                    $data->is_number_value = 0;
                    $data->is_rnc = 0;
                    $data->is_info_display_view = '';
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
                                'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                            ],
                            "Not Needed" => [
                                'question' => [],
                                'is_notok_flag' => null,
                                'is_option_remark_required' => 0,
                                'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                            ]
                        ];
                        }
                        else{
                            $staticDropDownAnswers = [
                                "Yes" => [
                                    'question' => [
                                        'question_name' => 'IPPT Conditions',
                                        'answer_type' => 'Checkbox',
                                        'answer_values' => $staticCheckboxValues
                                    ],
                                    'is_notok_flag' => 1,
                                    'is_option_remark_required' => 1,
                                    'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                    'is_color_flag' => '#ff7d7d' #mitesh16072024 - Color hex code
                                ],
                                "No" => [
                                    'question' => [],
                                    'is_notok_flag' => null,
                                    'is_option_remark_required' => 0,
                                    'enable_color_code_flag' => 1, #mitesh@16072024 - Enable color code
                                    'is_color_flag' => '#c5e0b4' #mitesh16072024 - Color hex code
                                ]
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
                $this->session->set_flashdata('success', 'Excel Imported Successfully');

                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $this->session->set_flashdata('error', 'Excel Imported failed. Error - ' . $e->getMessage());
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
                    mkdir($uploadPath, 0777, true);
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
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id . '?backUrl=' . $backUrl;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

    //@gunjan@04042025 - PQCS2 upload for NPD
    public function processExcelNPD_backup21042025()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL || $_SERVER['HTTP_HOST'] == 'qa.dfos.co') {

            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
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

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue();
                $processName_value = $worksheet->getCell('C' . $row)->getValue(); //get Process name values from column H
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue(); //get sequence of process values from column H
                $controlItem_value = $worksheet->getCell('H' . $row)->getValue(); //get control unit values from column H
                $controlItem_value2 = $worksheet->getCell('O' . $row)->getValue(); //get control unit values from column O
                $importantItem_value = $worksheet->getCell('F' . $row)->getValue(); //get Important Item values from column O

                // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                if (empty($serialNo_value) && empty($processName_value)) {
                    $this->session->set_flashdata('error', 'Error: Sequence of process and Process name cannot be blank.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                    //break; // Exit the loop if column A and C value is blank
                }
                // Handle error: validation to check Sequence of process value
                if (empty($serialNo_value)) {
                    $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Process Name value
                if (empty($processName_value)) {
                    $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Control Items value
                if (empty($controlItem_value) && empty($controlItem_value2)) {
                    $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }

                // Handle error: validation to check Important Items value
                if ($importantItem_value != '') {
                    if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                        $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                }
                // Check if column K value is blank or null
                // if (empty($serialNo_value)) {
                //     $getEmptyCellNo = 'A' . $row;
                //     $getCellNo = $row + '1';  // get complaint handling serial no cell
                //     if ($worksheet->getCell('A' . $getCellNo)->getValue() == '') {
                //         $this->session->set_flashdata('error', 'Error: Sequence of Process can not be 0 or blank.');
                //         echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                //         exit;
                //     }
                //     //@end
                //     break; // Exit the loop if column K value is blank
                // }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    // Get value of column I in the current row

                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                    ],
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
                $this->session->set_flashdata('success', 'Excel Imported Successfully');

                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $this->session->set_flashdata('error', 'Excel Imported failed. Error - ' . $e->getMessage());
            }

            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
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

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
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

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestColumn = $worksheet->getHighestColumn(); // Last column with data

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
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            // validation to check column start with column A and ends with column S
            // if($first_filled_column!='C' || $highestColumn!='U')
            // {
            //     $this->session->set_flashdata('error', 'Data must be entered between column A to U');
            //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit;
            // }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }

            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'A' . $row;
                    $getCellNo = $row + '1';  // get complaint handling serial no cell
                    if ($worksheet->getCell('A' . $getCellNo)->getValue() == '') {
                        $this->session->set_flashdata('error', 'Error: Only one blank row is allowed before lengends row.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    // Get value of column I in the current row
                    $processName_value = $worksheet->getCell('C' . $row1)->getValue(); //get Process name values from column H
                    $serialNo_value = $worksheet->getCell('A' . $row1)->getValue(); //get sequence of process values from column H
                    $controlItem_value = $worksheet->getCell('H' . $row1)->getValue(); //get control unit values from column H
                    $controlItem_value2 = $worksheet->getCell('O' . $row1)->getValue(); //get control unit values from column O
                    $importantItem_value = $worksheet->getCell('F' . $row1)->getValue(); //get Important Item values from column O

                    // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    if (empty($serialNo_value) && empty($processName_value)) {
                        break; // Exit the loop if column A and C value is blank
                    }
                    // Handle error: validation to check Sequence of process value
                    if (empty($serialNo_value)) {
                        $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Process Name value
                    if (empty($processName_value)) {
                        $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Control Items value
                    if (empty($controlItem_value) && empty($controlItem_value2)) {
                        $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Important Items value
                    if ($importantItem_value != '') {
                        if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                            $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                    ],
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
                $this->session->set_flashdata('success', 'Excel Imported Successfully');

                // Commit transaction
                $this->db->trans_complete();

                // Check if transaction succeeded
                if ($this->db->trans_status() === FALSE) {
                    throw new Exception("Transaction failed. Changes rolled back.");
                }
            } catch (Exception $e) {
                $this->db->trans_rollback();
                log_message('error', "Excel Import failed : " . $e->getMessage());
                $this->session->set_flashdata('error', 'Excel Imported failed. Error - ' . $e->getMessage());
            }

            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id . '?backUrl=' . $backUrl;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }
    //@end

    public function processExcel_Backup12Sep2024()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
            }

            //@gunjan@16072024 - Validation added for PQCS1 and PQCS2 sheetname.
            $path = $_FILES["question_excel_file"]["tmp_name"];
            // $this->load->library("SpreadsheetLib");
            $sheet_name = 'PQCS_1';
            $sheet_name2 = 'PQCS_2';
            $object = IOFactory::load($path);
            $worksheet = $object->getSheetByName($sheet_name2);
            $worksheet1 = $object->getSheetByName($sheet_name);

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            /*
            #### Save General Section
            */

            $generalSectionName = "General Details";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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

            //$path = $_FILES["question_excel_file"]["tmp_name"];

            //$this->load->library("SpreadsheetLib");
            //$object = IOFactory::load($path);

            /*
            #### Tier-II Supplier Confirmation - Start -10062024
            # Read worksheet 1 - Suggested PQCS 1
            */

            $partNo = 11; #Column L from Sheet 1
            $partName = 12; #Column M from Sheet 1
            $info1 = 14; #O column from Sheet 1
            $info2 = 15; #P column from Sheet 1
            $info3 = 16; #Q column from Sheet 1
            $info4 = 17; #R column from Sheet 1
            $info5 = 18; #S column from Sheet 1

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

            for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
            {
                $partNoValue = trim($worksheet->getCellByColumnAndRow($partNo, $row)->getValue());
                $partNameValue = trim($worksheet->getCellByColumnAndRow($partName, $row)->getValue());

                $mainFieldInfo1_1 = $supplierValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($info1, $row)->getValue());
                $mainFieldInfo2_1 = $locationByTitle . " - " . trim($worksheet->getCellByColumnAndRow($info2, $row)->getValue());
                $mainFieldInfo3_1 = $rawMaterialMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($info3, $row)->getValue());
                $mainFieldInfo4_1 = $supplierRMSourceTitle . " - " . trim($worksheet->getCellByColumnAndRow($info4, $row)->getValue());
                $mainFieldInfo5_1 = $rmLocationTitle . " - " . trim($worksheet->getCellByColumnAndRow($info5, $row)->getValue());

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
            $processColumn = 2; #C Column
            $seqOfProcessColumn = 0; #A Column

            $questionColumn_1 = 7; #H - Control Item
            $questionColumn_2 = 14;

            $specifiedValue_1 = 8;
            $specifiedValue_2 = 15;

            $inspectedBy_1 = 9;
            $inspectedBy_2 = 16;

            $inspectionMethod_1 = 10;
            $inspectionMethod_2 = 17;

            $inspectionFrquency_1 = 11;
            $inspectionFrquency_2 = 18;

            $dataFrom_1 = 12;
            $dataFrom_2 = 19;

            $queSpec1Col = 4; #E-Trouble Mode
            $queSpec2Col = 3; #D-Cycle Time

            $queSpec3Col_1 = 1; #B-Machine Name/Type
            $queSpec3Col_2 = 1; #B-Machine Name/Type

            $queSpec4Col = 20; #Details of Process/Sketch
            $queSpec5Col_1 = 5; #F-Important Term
            $queSpec5Col_2 = 13; #N-Important Term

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
                ],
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
            ];

            for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_1 = trim($worksheet->getCellByColumnAndRow($questionColumn_1, $row)->getValue());

                $mainFieldInfo1_1 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_1, $row)->getValue());
                $mainFieldInfo2_1 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_1, $row)->getValue());
                $mainFieldInfo3_1 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_1, $row)->getValue());
                $mainFieldInfo4_1 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_1, $row)->getValue());
                $mainFieldInfo5_1 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_1, $row)->getValue());

                // echo "<pre>";
                // echo "Section Name = ".$processName."<br>";
                // echo "Question 1 = ".$question_1."<br>";
                // echo "Question 2 = ".$question_2."<br><br>";   

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;

                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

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
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_1, $row)->getValue());
                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_1, $row)->getValue());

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
            }

            #Part 2
            $currentProcessName = "";
            for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_2 = trim($worksheet->getCellByColumnAndRow($questionColumn_2, $row)->getValue());

                $mainFieldInfo1_2 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_2, $row)->getValue());
                $mainFieldInfo2_2 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_2, $row)->getValue());
                $mainFieldInfo3_2 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_2, $row)->getValue());
                $mainFieldInfo4_2 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_2, $row)->getValue());
                $mainFieldInfo5_2 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_2, $row)->getValue());

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;
                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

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
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_2, $row)->getValue());
                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_2, $row)->getValue());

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
            }

            /*
            #### Save General Highlight
            */

            $generalSectionName = "General Highlights";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
            $this->session->set_flashdata('success', 'Excel Imported Successfully');
            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function processExcel_BackupWithValidation02Aug2024()
    {
        if ($_SERVER['HTTP_HOST'] == HERO_URL) {
            $fvf_main_form_id = $this->input->post("fvf_main_form_id");

            #Update main form flags => is_section_wise_audit and is_section_show
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, array(
                'is_section_wise_audit' => 1,
                'is_section_show' => 1,
            ));

            if (!isset($_FILES["question_excel_file"]["name"]) || !$_FILES["question_excel_file"]["name"]) {
                $this->session->set_flashdata('error', 'Please select excel file.');
                //redirect($_SERVER['HTTP_REFERER']);
                echo $_SERVER['HTTP_REFERER'];
            }

            //@gunjan@16072024 - Validation added for PQCS1 and PQCS2 sheetname.
            $path = $_FILES["question_excel_file"]["tmp_name"];
            // $this->load->library("SpreadsheetLib");
            $sheet_name = 'PQCS_1';
            $sheet_name2 = 'PQCS_2';
            $object = IOFactory::load($path);
            $worksheet = $object->getSheetByName($sheet_name2);
            $worksheet1 = $object->getSheetByName($sheet_name);

            //@gunjan@25072024 - Validation for  PQCS 2 starts here
            if (!$object->sheetNameExists($sheet_name) && !$object->sheetNameExists($sheet_name2)) {
                //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
                $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' and ' . $sheet_name2 . ' not found in the Excel file.'); //echo "last555";
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $cellValue = $worksheet1->getCell('F2')->getValue();
            if (!empty($cellValue) && !is_numeric($cellValue)) {
                // Handle error: Not a valid date in column F
                $this->session->set_flashdata('error', 'Error: Cell F2 does not contain a valid date in sheet PQCS1.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $cellValue1 = $worksheet1->getCell('P4')->getValue();
            if (!empty($cellValue1) && !is_numeric($cellValue1)) {
                // Handle error: Not a valid date in column F
                $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in sheet PQCS1.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestColumn = $worksheet->getHighestColumn(); //last column with data

            // Iterate through columns to find the first filled column
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
            $first_filled_column = null;

            for ($col = 0; $col < $highestColumnIndex; $col++) {
                $cellValue = $worksheet->getCellByColumnAndRow($col + 1, 1)->getValue();
                if (!empty($cellValue)) {
                    $first_filled_column = Coordinate::stringFromColumnIndex($col);
                    break;
                }
            }
            // validation to check first cell must be A and it should not be blank
            if ($worksheet->getCell('A1')->getValue() == '') {
                $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            } //echo 'ff==>'.$first_filled_column;
            // validation to check column start with column A and ends with column S
            if ($first_filled_column != 'C' || $highestColumn != 'U') {
                $this->session->set_flashdata('error', 'Data must be entered between column A to U');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $highestRow = 0;
            // Iterate through the rows to find the highest row number in column K
            foreach ($worksheet->getRowIterator() as $row) {
                $cellValue = $worksheet->getCell('A' . $row->getRowIndex())->getValue();

                // Check if the cell in column G(Serial No) is not empty and the row number is higher than current highest
                if (!empty($cellValue) && $row->getRowIndex() > $highestRow) {
                    $highestRow = $row->getRowIndex();
                }
            }
            // Start processing from row 7 in column K to check validation for spacing after part purchase
            for ($row = 7; $row <= $highestRow; $row++) {
                // Get value of column K in the current row
                $serialNo_value = $worksheet->getCell('A' . $row)->getValue();

                // Check if column K value is blank or null
                if (empty($serialNo_value)) {
                    $getEmptyCellNo = 'A' . $row;
                    $getCellNo = $row + '1';  // get complaint handling serial no cell
                    if ($worksheet->getCell('A' . $getCellNo)->getValue() == '') {
                        $this->session->set_flashdata('error', 'Error: Only one blank row is allowed before lengends row.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }
                    //@end
                    break; // Exit the loop if column K value is blank
                }
                // validation to check complaint handling date
                for ($row1 = $row; $row1 <= $highestRow; $row1++) {
                    // Get value of column I in the current row
                    $processName_value = $worksheet->getCell('C' . $row1)->getValue(); //get Process name values from column C
                    $serialNo_value = $worksheet->getCell('A' . $row1)->getValue(); //get sequence of process values from column A
                    $controlItem_value = $worksheet->getCell('H' . $row1)->getValue(); //get control unit values from column H
                    $controlItem_value2 = $worksheet->getCell('O' . $row1)->getValue(); //get control unit values from column O
                    $importantItem_value = $worksheet->getCell('F' . $row1)->getValue(); //get Important Item values from column F
                    $importantItem_value1 = $worksheet->getCell('N' . $row1)->getValue(); //get Important Item values from column N

                    // Check if column A(sequence of process) and C(Process name) value is blank or null. If both colum are null then it will count the blank rows
                    if (empty($serialNo_value) && empty($processName_value)) {
                        break; // Exit the loop if column A and C value is blank
                    }
                    // Handle error: validation to check Sequence of process value
                    if (empty($serialNo_value)) {
                        $this->session->set_flashdata('error', 'Error: Sequence of process is mandatory it cannot be blank in between at column A.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Process Name value
                    if (empty($processName_value)) {
                        $this->session->set_flashdata('error', 'Error: Process name cannot be blank at column C.');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Control Items value
                    if (empty($controlItem_value) && empty($controlItem_value2)) {
                        $this->session->set_flashdata('error', 'Error: Control Item cannot be blank.Atleast one control item must be fill at column H or column O');
                        echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                        exit;
                    }

                    // Handle error: validation to check Important Items value
                    if ($importantItem_value != '') {
                        if ($importantItem_value != 'CTQ' && $importantItem_value != 'CTP' && $importantItem_value != 'P' && $importantItem_value != 'CTS') {
                            $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column F');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }

                    if ($importantItem_value1 != '') {
                        if ($importantItem_value1 != 'CTQ' && $importantItem_value1 != 'CTP' && $importantItem_value1 != 'P' && $importantItem_value1 != 'CTS') {
                            $this->session->set_flashdata('error', 'Error: Invalid Important Items value at column N');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
            }
            //@end
            // Define the range to check for merged cells (A7 to filled data)  
            $StartCell = 'A7';
            $cell = $row - 1;
            $EndCell = 'U' . $cell;

            if ($this->isAnyCellMerged($worksheet, $StartCell, $EndCell, $path, $sheet_name2)) {
                $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $StartCell . ':' . $EndCell);
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
                $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            // Check for hidden columns
            // foreach ($sheet->getColumnIterator() as $column) {
            //     $columnIndex = Coordinate::columnIndexFromString($column->getColumn());
            //     if ($sheet->getColumnDimensionByColumn($columnIndex)->getVisible() === false) {
            //         $hasHiddenColumns = true;
            //         break;
            //     }
            // }

            //@gunjan@25072024 - Validation for  PQCS 2 ends here

            /*
            #### Save General Section
            */

            $generalSectionName = "General Details";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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

            $partNo = 11; #Column L from Sheet 1
            $partName = 12; #Column M from Sheet 1
            $info1 = 14; #O column from Sheet 1
            $info2 = 15; #P column from Sheet 1
            $info3 = 16; #Q column from Sheet 1
            $info4 = 17; #R column from Sheet 1
            $info5 = 18; #S column from Sheet 1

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

            for ($row = 7; $row <= $highestRow; $row++) #Sheet 1
            {
                $partNoValue = trim($worksheet->getCellByColumnAndRow($partNo, $row)->getValue());
                $partNameValue = trim($worksheet->getCellByColumnAndRow($partName, $row)->getValue());

                $mainFieldInfo1_1 = $supplierValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($info1, $row)->getValue());
                $mainFieldInfo2_1 = $locationByTitle . " - " . trim($worksheet->getCellByColumnAndRow($info2, $row)->getValue());
                $mainFieldInfo3_1 = $rawMaterialMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($info3, $row)->getValue());
                $mainFieldInfo4_1 = $supplierRMSourceTitle . " - " . trim($worksheet->getCellByColumnAndRow($info4, $row)->getValue());
                $mainFieldInfo5_1 = $rmLocationTitle . " - " . trim($worksheet->getCellByColumnAndRow($info5, $row)->getValue());

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;

                $data->queSpec1 = "";
                $data->queSpec2 = "";
                $data->queSpec4 = "";

                $data->is_na = 0;
                $data->is_answer_remark = 0;
                $data->image_attachment = 0;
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

            /*
            #### Tier-II Supplier Confirmation - End
            */

            //$worksheet = $object->getSheet(1); // Index 1 represents the second sheet
            $sheet_name = 'PQCS_2';
            $worksheet = $object->getSheetByName($sheet_name);
            $highestRow = $worksheet->getHighestRow();
            $currentProcessName = "";

            #StaticColumns
            $processColumn = 2; #C Column
            $seqOfProcessColumn = 0; #A Column

            $questionColumn_1 = 7; #H - Control Item
            $questionColumn_2 = 14;

            $specifiedValue_1 = 8;
            $specifiedValue_2 = 15;

            $inspectedBy_1 = 9;
            $inspectedBy_2 = 16;

            $inspectionMethod_1 = 10;
            $inspectionMethod_2 = 17;

            $inspectionFrquency_1 = 11;
            $inspectionFrquency_2 = 18;

            $dataFrom_1 = 12;
            $dataFrom_2 = 19;

            $queSpec1Col = 4; #E-Trouble Mode
            $queSpec2Col = 3; #D-Cycle Time

            $queSpec3Col_1 = 1; #B-Machine Name/Type
            $queSpec3Col_2 = 1; #B-Machine Name/Type

            $queSpec4Col = 20; #Details of Process/Sketch
            $queSpec5Col_1 = 5; #F-Important Term
            $queSpec5Col_2 = 13; #N-Important Term

            $staticCriticalPointCheckText = ["CTQ", "CTS", "CTP", "P"];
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
                ],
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
            ];

            for ($row = 7; $row <= $highestRow; $row++) #For - QUALITY CHARACTERISTICS- Part 1
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_1 = trim($worksheet->getCellByColumnAndRow($questionColumn_1, $row)->getValue());

                $mainFieldInfo1_1 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_1, $row)->getValue());
                $mainFieldInfo2_1 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_1, $row)->getValue());
                $mainFieldInfo3_1 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_1, $row)->getValue());
                $mainFieldInfo4_1 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_1, $row)->getValue());
                $mainFieldInfo5_1 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_1, $row)->getValue());

                // echo "<pre>";
                // echo "Section Name = ".$processName."<br>";
                // echo "Question 1 = ".$question_1."<br>";
                // echo "Question 2 = ".$question_2."<br><br>";   

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;

                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

                $data->is_na = 1;
                $data->is_answer_remark = 1;
                $data->image_attachment = 1;
                $data->show_external_view_flag = 1;

                $data->is_improvement = 0;
                $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                $data->is_rnc = 1;
                $data->is_info_display_view = 1;

                if ($question_1) {
                    $data->qvalue = $question_1 . " - QUALITY";
                    $data->mainFieldInfo1 = $mainFieldInfo1_1;
                    $data->mainFieldInfo2 = $mainFieldInfo2_1;
                    $data->mainFieldInfo3 = $mainFieldInfo3_1;
                    $data->mainFieldInfo4 = $mainFieldInfo4_1;
                    $data->mainFieldInfo5 = $mainFieldInfo5_1;
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_1, $row)->getValue());

                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_1, $row)->getValue());
                    $data->criticalPointMapping = (in_array($data->queSpec5, $staticCriticalPointCheckText)) ? 1 : 0;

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
            }

            #Part 2
            $currentProcessName = "";
            for ($row = 7; $row <= $highestRow; $row++) # For - CONTROL OF MANUFACTURING CONDITIONS
            {
                #getCellByColumnAndRow(Column, Row), Column starts from 0, Row starts from 1
                $processName = trim($worksheet->getCellByColumnAndRow($processColumn, $row)->getValue());
                if (!$processName) {
                    break;
                }

                $sequenceProcess = trim($worksheet->getCellByColumnAndRow($seqOfProcessColumn, $row)->getValue());

                if ($sequenceProcess) {
                    $processName = $sequenceProcess . " - " . $processName;
                }

                if ($currentProcessName != $processName) {
                    $sectionID = $this->getSectionId($processName, $fvf_main_form_id);
                }

                $question_2 = trim($worksheet->getCellByColumnAndRow($questionColumn_2, $row)->getValue());

                $mainFieldInfo1_2 = $specifiedValueTitle . " - " . trim($worksheet->getCellByColumnAndRow($specifiedValue_2, $row)->getValue());
                $mainFieldInfo2_2 = $inspectedByTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectedBy_2, $row)->getValue());
                $mainFieldInfo3_2 = $inspectedMethodTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionMethod_2, $row)->getValue());
                $mainFieldInfo4_2 = $inspecttionFrequencyTitle . " - " . trim($worksheet->getCellByColumnAndRow($inspectionFrquency_2, $row)->getValue());
                $mainFieldInfo5_2 = $dataFromTitle . " - " . trim($worksheet->getCellByColumnAndRow($dataFrom_2, $row)->getValue());

                $data = new stdClass();
                $data->fvf_main_form_id = $fvf_main_form_id;
                $data->section_id = $sectionID;
                $data->fieldType = $staticFieldType;
                $data->queSpec1 = trim($worksheet->getCellByColumnAndRow($queSpec1Col, $row)->getValue());
                $data->queSpec2 = trim($worksheet->getCellByColumnAndRow($queSpec2Col, $row)->getValue());
                $data->queSpec4 = trim($worksheet->getCellByColumnAndRow($queSpec4Col, $row)->getValue());

                $data->is_na = 1;
                $data->is_answer_remark = 1;
                $data->image_attachment = 1;
                $data->show_external_view_flag = 1;

                $data->is_improvement = 0;
                $data->is_number_value = 2; #0=Default-Nothing, 1=Number, 2=Alphanumeric
                $data->is_rnc = 1;
                $data->is_info_display_view = 1;

                if ($question_2) {
                    $data->qvalue = $question_2 . " - MANUFACTURING";
                    $data->mainFieldInfo1 = $mainFieldInfo1_2;
                    $data->mainFieldInfo2 = $mainFieldInfo2_2;
                    $data->mainFieldInfo3 = $mainFieldInfo3_2;
                    $data->mainFieldInfo4 = $mainFieldInfo4_2;
                    $data->mainFieldInfo5 = $mainFieldInfo5_2;
                    $data->queSpec3 = trim($worksheet->getCellByColumnAndRow($queSpec3Col_2, $row)->getValue());

                    $data->queSpec5 = trim($worksheet->getCellByColumnAndRow($queSpec5Col_2, $row)->getValue());
                    $data->criticalPointMapping = (in_array($data->queSpec5, $staticCriticalPointCheckText)) ? 1 : 0;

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
            }

            /*
            #### Save General Highlight
            */

            $generalSectionName = "General Highlights";
            $sectionID = $this->getSectionId($generalSectionName, $fvf_main_form_id);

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
                $data->criticalPointMapping = 0;
                $data->is_na = 0;
                $data->is_answer_remark = 0;
                $data->image_attachment = 0;
                $data->show_external_view_flag = 0;
                $data->is_improvement = 0;
                $data->is_number_value = 0;
                $data->is_rnc = 0;
                $data->is_info_display_view = '';
                $this->insertQuestion($data);
            }
            /*
            #### End - Save General Section
            */

            //echo "Done";die;
            $this->session->set_flashdata('success', 'Excel Imported Successfully');
            //redirect(site_url().'admin/formviaform/main/field/sections/'.$fvf_main_form_id);
            echo site_url() . 'admin/formviaform/main/field/sections/' . $fvf_main_form_id;
            exit;
        } else {
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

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
            [
                'question_name' => "Auditee's Position",
                'question_type' => 'Textbox',
            ],
            [
                'question_name' => 'Auditor Name',
                'question_type' => 'Textbox',
            ],
            [
                'question_name' => "Auditor's Position",
                'question_type' => 'Textbox',
            ],
            [
                'question_name' => 'Objective',
                'question_type' => 'Textbox',
            ],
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
        ];
        return $question;
    }
    //@end - QAV Checklist Section

    public function getGeneralHighlightQuestion()
    {
        $question = [
            [
                'question_name' => 'Critical Point',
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

    public function getSectionId($processName, $fvf_main_form_id)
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
            "fvf_main_field_info2" => $data->mainFieldInfo2,
            "fvf_main_field_info3" => $data->mainFieldInfo3,
            "fvf_main_field_info4" => $data->mainFieldInfo4,
            "fvf_main_field_info5" => $data->mainFieldInfo5,
            "is_question_json" => $data->is_question_json,
            "is_number_value" => $data->is_number_value, //Change-23May,
            "number_value_label" => isset($data->number_value_label) ? $data->number_value_label : '', //Change as per FRD 302000 @mitesh@05092024
            "is_info_display_view" => $data->is_info_display_view, //Change-23May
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
            $insertOption = array(
                "fvf_main_field_option_name" => trim($dKey),
                "fvf_main_field_type" => $queAnswer->fieldType,
                "fvf_main_field_id" => $queAnswer->questionId,
                "is_notok_flag" => $dvalue['is_notok_flag'], //change-23May => 1 for On
                "enable_color_code_flag" => isset($dvalue['enable_color_code_flag']) ? $dvalue['enable_color_code_flag'] : 0,
                "is_color_flag" => isset($dvalue['is_color_flag']) ? $dvalue['is_color_flag'] : 0,
                "fvf_main_field_option_value" => null,
                "is_option_remark_required" => isset($dvalue['is_option_remark_required']) ? $dvalue['is_option_remark_required'] : 0,
                "created_at" => CURRENT_DATETIME
            );

            $insertedOption = $this->Sitefunction->insertData("form_via_form_main_field_options", $insertOption);

            if ($dvalue['question']) {
                foreach ($dvalue as $fvfKey => $fvfMainOptQue) {
                    if ($fvfKey == 'question') {
                        $insertQuestion = array(
                            "question_id" => $queAnswer->questionId,
                            "option_id" => $insertedOption,
                            "opt_question_name" => $fvfMainOptQue['question_name'],
                            "answer_type" => $fvfMainOptQue['answer_type'],
                            "scoring_min_range" => "",
                            "scoring_max_range" => "",
                            "scoring_step_range" => "",
                            "opt_question_status" => 0,
                            "image_attachment_mandatory" => 0,
                        );

                        $fvfMainOptQueId = $this->Sitefunction->insertData("form_via_form_main_fields_opt_questions", $insertQuestion);

                        foreach ($fvfMainOptQue['answer_values'] as $answer) {
                            $insertAnswer = array(
                                "ans_opt_question_name" => $answer,
                                "ans_opt_question_value" => 0,
                                "answer_type" => $fvfMainOptQue['answer_type'],
                                "opt_question_id" => $fvfMainOptQueId
                            );
                            $inserted_option = $this->Sitefunction->insertData("form_via_form_main_fields_opt_question_options", $insertAnswer);
                        }
                    }
                }
            }
        }

        return true;
    }
    ##End of Code by Mitesh Panchal 08 April 2024

    //@gunjan@17102024 - function for PQCS NDP excel upload
    public function PqcsNdpExcelUpload_Backup03022025()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["ndp_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

        // Check entry in audit table for linked form
        $getAuditCount = $this->db->query("SELECT * FROM form_via_form_main_audits WHERE fvf_main_form_id='" . $linkedFormID . "'")->num_rows();

        // uploaded File name
        $path = $_FILES["ndp_excel_file"]["tmp_name"];

        // ini_set('display_errors', '1');
        // ini_set('display_startup_errors', '1');
        // error_reporting(E_ALL);

        // $this->load->library("SpreadsheetLib");
        $object = IOFactory::load($path);
        $sheet_name = 'PQCS_1';
        $worksheet = $object->getSheetByName($sheet_name);


        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); //last column with data

        // Iterate through columns to find the first filled column
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $first_filled_column = null;

        for ($col = 0; $col < $highestColumnIndex; $col++) {
            $cellValue = $worksheet->getCell(Coordinate::stringFromColumnIndex($col + 1) . 1)->getValue();
            if (!empty($cellValue)) {
                $first_filled_column = Coordinate::stringFromColumnIndex($col);
                break;
            }
        }
        //end

        // validation to check first cell must be A and it should not be blank
        //if($worksheet->getCell($first_filled_column.'1')->getValue()=='' || $first_filled_column!='A' )
        if ($worksheet->getCell('A1')->getValue() == '' || $first_filled_column != 'Z') {
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue = $worksheet->getCell('F2')->getValue();
        if (!empty($cellValue) && !is_numeric($cellValue)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue1 = $worksheet->getCell('P4')->getValue();
        if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Revision history Serial no 
        $revisionSerialNo = $worksheet->getCell('G7')->getValue();
        if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }
            }
        }
        //@end

        // Define the range to check for merged cells (G6 to filled data) for Revision History 
        $revisionStartCell = 'G6';
        $revisionCell = $row - 1;
        $revisionEndCell = 'J' . $revisionCell;

        if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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
                            $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
                //@end
                break; // Exit the loop if column K value is blank
            }

            //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
            if ($worksheet->getCell('K' . $row)->getValue() == 'COMPLAINT HANDLING') {
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end

        $searchString = "Specify NPD Level if any? (L30 or L45) - Mandatory";
        foreach ($sheet->getRowIterator() as $row) {
            $rowIndex = $row->getRowIndex();  // Get row index

            // Loop through each cell in the current row
            foreach ($sheet->getRowIterator($rowIndex)->current()->getCellIterator() as $cell) {
                $cellValue = $cell->getValue();  // Get cell value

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
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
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
                                if ($excelDate != '') {
                                    $unixDate = ($excelDate - 25569) * 86400;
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
                        $j2++;
                    }
                }

                //gunjan@12102024 - QAV Level L30/L45 
                elseif ($i == 26) {
                    $answer = '';
                    //$answer = trim($worksheet->getCell('B'.$ndpColumn)->getValue());
                }
                //@end
                else if ($i == 27) {
                    $answer = trim($worksheet->getCell('G4')->getValue()); // TYPE OF PQCS audit answer
                }
                // partno audit answer
                else if ($i == 28) {
                    $answer = trim($worksheet->getCell('P3')->getValue()); // DOC NO.: audit answer
                }
                // part name audit answer
                else if ($i == 29) {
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
                else if ($i == 30) {
                    $answer = trim($worksheet->getCell('R3')->getValue()); // REV NO.: audit answer
                }
                // location audit answer
                else if ($i == 31) {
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
            //die;
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID));
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            //redirect(site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list');exit;
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=workflow_list';
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function PqcsNdpExcelUpload11111111111111()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["ndp_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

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


        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); //last column with data

        // Iterate through columns to find the first filled column
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $first_filled_column = null;

        for ($col = 0; $col < $highestColumnIndex; $col++) {
            $cellValue = $worksheet->getCell(Coordinate::stringFromColumnIndex($col + 1) . 1)->getFormattedValue();
            if (!empty($cellValue)) {
                $first_filled_column = Coordinate::stringFromColumnIndex($col);
                break;
            }
        }
        //end

        // validation to check first cell must be A and it should not be blank
        //if($worksheet->getCell($first_filled_column.'1')->getFormattedValue()=='' || $first_filled_column!='A' )
        if ($worksheet->getCell('A1')->getFormattedValue() == '' || $first_filled_column != 'Z') {
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue = $worksheet->getCell('F2')->getFormattedValue();
        if (!empty($cellValue) && !is_numeric($cellValue)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $cellValue1 = $worksheet->getCell('P4')->getFormattedValue();
        if (!empty($cellValue1) && !is_numeric($cellValue1)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Cell P4 does not contain a valid date in column P.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Revision history Serial no 
        $revisionSerialNo = $worksheet->getCell('G7')->getFormattedValue();
        if ($revisionSerialNo == '' || !is_numeric($revisionSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getFormattedValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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

            if ($columnI_value != '') {
                if (!is_numeric($columnI_value)) {
                    // Handle error: Not a valid date in column I for revision history
                    $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
                }
            }
        }
        //@end

        // Define the range to check for merged cells (G6 to filled data) for Revision History 
        $revisionStartCell = 'G6';
        $revisionCell = $row - 1;
        $revisionEndCell = 'J' . $revisionCell;

        if ($this->isAnyCellMerged($worksheet, $revisionStartCell, $revisionEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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

                    // if (!is_numeric($columnI_value)) { 
                    //     // Handle error: Not a valid date in column I for revision history
                    //     $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.'); 
                    //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
                    // }

                    if ($columnI_value != '') {
                        if (!is_numeric($columnI_value)) {
                            // Handle error: Not a valid date in column I for revision history
                            $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
                            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                            exit;
                        }
                    }
                }
                //@end
                break; // Exit the loop if column K value is blank
            }

            //@gunjan-@20092024 - Add validation for blank rowbefore Complaint Handling
            if ($worksheet->getCell('K' . $row)->getFormattedValue() == 'COMPLAINT HANDLING') {
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                                    $answer = gmdate("d-m-Y", $unixDate);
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
                                    $answer = gmdate("d-m-Y", $unixDate);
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
                            $answer = gmdate("d-m-Y", $unixDate);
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
            //die;
            $auditIDDetails = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $linkedFormID, "deleted_at" => "0000-00-00 00:00:00")); #NPD_PQCS_DELETE_AND_REUPLOAD
            $auditID = $auditIDDetails['0']->fvf_main_audit_id;
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=workflow_list&backUrl=' . $backUrl;
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function PqcsNdpExcelUpload()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");

        //echo site_url().'admin/web/formviaform/main/draft/section/list/'.$linkedFormID.'/'.$auditID.'?is_informationform=1&redirect=workflow_list';exit;die;
        if (!isset($_FILES["ndp_excel_file"]["name"])) {
            $this->session->set_flashdata('error', 'Please select excel file.');
            redirect($_SERVER['HTTP_REFERER']);
        }

        // Get linked form id against main form id
        $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $fvf_main_form_id . "') ")->result();
        $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;

        if(!$linkedFormID)
        {
            $this->session->set_flashdata('error', 'Please upload information form questions using standard excel upload'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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


        if (!$object->sheetNameExists($sheet_name)) {
            //throw new Exception("Sheet '{$sheet_name}' not found in the Excel file.");
            $this->session->set_flashdata('error', 'Sheet ' . $sheet_name . ' not found in the Excel file.'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        $highestColumn = $worksheet->getHighestColumn(); //last column with data

        // Iterate through columns to find the first filled column
        $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);
        $first_filled_column = null;

        for ($col = 0; $col < $highestColumnIndex; $col++) {
            $cellValue = $worksheet->getCell(Coordinate::stringFromColumnIndex($col + 1) . 1)->getFormattedValue();
            if (!empty($cellValue)) {
                $first_filled_column = Coordinate::stringFromColumnIndex($col);
                break;
            }
        }
        //end

        // validation to check first cell must be A and it should not be blank
        //if($worksheet->getCell($first_filled_column.'1')->getFormattedValue()=='' || $first_filled_column!='A' )
        if ($worksheet->getCell('A1')->getFormattedValue() == '' || $first_filled_column != 'Z') {
            $this->session->set_flashdata('error', 'Sheet must be start with A1 column and it cannot be blank and cannot be merged'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        // validation to check column start with column A and ends with column S
        // if($first_filled_column!='A' || $highestColumn!='T')
        // {
        //     $this->session->set_flashdata('error', 'Data must be entered between column A to S'); 
        //     echo site_url().'admin/formviaform/main/field/excel-upload/'.$fvf_main_form_id;exit; 
        // }

        //@gunjan@06082025 - Added validation for Modle,Part Name, Part No, Class, Rev No, Source, Critical Grade, Rev Date, Location 
            $modelValue = $worksheet->getCell('B1')->getValue();
            if (empty($modelValue)) {
                // Handle error: B1 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row B1 cannot be blank in column B for Model.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $partName = $worksheet->getCell('B2')->getValue();
            if (empty($partName)) {
                // Handle error: B2 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row B2 cannot be blank in column B for Part Name.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $partNo = $worksheet->getCell('B3')->getValue();
            if (empty($partNo)) {
                // Handle error: B3 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row B3 cannot be blank in column B for Part No.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $class = $worksheet->getCell('D1')->getValue();
            if (empty($class)) {
                // Handle error: D1 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row D1 cannot be blank in column D for Class.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $revNo = $worksheet->getCell('D2')->getValue();
            if (empty($revNo)) {
                // Handle error: D2 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row D2 cannot be blank in column D for Revision No.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $source = $worksheet->getCell('D3')->getValue();
            if (empty($source)) {
                // Handle error: D3 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row D3 cannot be blank in column D for Source');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $criticalGrade = $worksheet->getCell('F1')->getValue();
            if (empty($criticalGrade)) {
                // Handle error: F1 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row F1 cannot be blank in column F for Critical grade');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $revDate = $worksheet->getCell('F2')->getValue();
            if (empty($revDate)) {
                // Handle error: F2 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row F2 cannot be blank in column F for Rev Date');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }

            $location = $worksheet->getCell('F3')->getValue();
            if (empty($location)) {
                // Handle error: F3 colunm is blank
                $this->session->set_flashdata('error', 'Error: Row F3 cannot be blank in column F for Location');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
            }
            //@gunjan@06082025 - end

        // Define the range to check for merged cells (A1 to F3)
        $startCell = 'A1';
        $endCell = 'F3';

        if ($this->isAnyCellMerged($worksheet, $startCell, $endCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $startCell . ':' . $endCell);
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@gunjan@01112025 - commented validation code for date column
        // $cellValue = $worksheet->getCell('F2')->getFormattedValue();
        // $date = DateTime::createFromFormat('d-m-Y', $cellValue); //@gunjan@04062025 - Updated validation code for date column
        // $cellValue = $date->format('Ymd');
        // if (!empty($cellValue) && !is_numeric($cellValue)) {
        //     // Handle error: Not a valid date in column F
        //     $this->session->set_flashdata('error', 'Error: Row F2 does not contain a valid date in column F.');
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
            $this->session->set_flashdata('error', 'Error: Revison history serial no(G7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }

        //Validation to check Part Purchase Serial no 
        $partPurchaseSerialNo = $worksheet->getCell('K7')->getFormattedValue();
        if ($partPurchaseSerialNo == '' || !is_numeric($partPurchaseSerialNo)) {
            // Handle error: Not a valid date in column F
            $this->session->set_flashdata('error', 'Error: Part Purchase serial no(K7 cell) can not be blank. Kindly enter one numeric value.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            //         $this->session->set_flashdata('error', 'Error: Revision History date not contain a valid date in column I.');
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $revisionStartCell . ':' . $revisionEndCell . ' for Revision History'); //echo "last555";
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
                    $this->session->set_flashdata('error', 'Error: Only one space is allowed before Complaint Handling and Serial no must be numeric.');
                    echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                    exit;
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
                    //         $this->session->set_flashdata('error', 'Error: Complaint History date not contain a valid date in column L.');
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
                $this->session->set_flashdata('error', 'Error: One blank row is required before Complaint Handling.');
                echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
                exit;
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
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $complaintStartCell . ':' . $complaintEndCell . ' for complaint Handling');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
        }
        //@end 

        // Define the range to check for merged cells (G6 to filled data) for Part Purchase
        $partPurchaseStartCell = 'K6';
        $partPurchaseCell = $row - 1;
        $partPurchaseEndCell = 'S' . $partPurchaseCell;

        if ($this->isAnyCellMerged($worksheet, $partPurchaseStartCell, $partPurchaseEndCell, $path, $sheet_name)) {
            $this->session->set_flashdata('error', 'There is a merged cell within the range ' . $partPurchaseStartCell . ':' . $partPurchaseEndCell . ' for Part Purchase');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('error', 'Error: Excel file contains hidden rows or columns.');
            echo site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id;
            exit;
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
            $this->session->set_flashdata('success', 'Excel Imported Successfully'); //echo "last555";
            $backUrl = site_url() . 'admin/formviaform/main/field/excel-upload/' . $fvf_main_form_id; //@gunjan@23052025 - Added redirection url
            echo site_url() . 'admin/web/formviaform/main/draft/section/list/' . $linkedFormID . '/' . $auditID . '?is_informationform=1&redirect=pqcs_upload&backUrl=' . $backUrl;
            exit;
        } else {
            $this->session->set_flashdata('error', 'Something went wrong');
            echo $_SERVER['HTTP_REFERER'];
            //redirect($_SERVER['HTTP_REFERER']);
        }
    }
    //@end

    //@mitesh@14042025#DeletePQCSWorkFlow
    public function deletePqcs($formId)
    {
        $status = "error";
        $message  = "Something went wrong! Please try again";

        if ($formId) {
            $formId = base64_decode($formId);

            $workflowApproveStatus = $this->db->query("SELECT workflow_approve_status FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $formId . "'")->row();

            if ($workflowApproveStatus->workflow_approve_status == 10 || $workflowApproveStatus->workflow_approve_status == 3) #3 = Draft, 10 = NPD Draft
            {
                $this->db->trans_start(); #StartTransaction

                $linkedFormResult = $this->db->query("SELECT distinct fvf_main_form_id  FROM form_via_form_main_fields WHERE fvf_main_form_id = (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = '" . $formId . "' and is_informationform='1' order by fvf_main_form_id desc limit 1)")->result();
                $linkedFormID = $linkedFormResult[0]->fvf_main_form_id;
                $this->db->query("UPDATE form_via_form_main_audits SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_form_id='" . $linkedFormID . "'");
                $this->db->query("UPDATE form_via_form_main_audit_answers SET deleted_at = '" . CURRENT_DATETIME . "' WHERE fvf_main_form_id='" . $linkedFormID . "'");

                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForDeleteCompany($linkedFormID,'main_form_id');
                //end@mitesh@16122025#ProcessQueueForFvfCombined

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
        redirect($_SERVER['HTTP_REFERER']);
    }
}
