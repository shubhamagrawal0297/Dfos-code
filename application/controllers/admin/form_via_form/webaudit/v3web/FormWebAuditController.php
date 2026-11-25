<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
class FormWebAuditController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $is_open_url = $this->input->get('is_open_url') ?: $this->input->post('is_open_url');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID']) && !$is_open_url) {
            if($this->input->is_ajax_request())#@mitesh@26062025 - To show proper message in case of session expired
            {
                $ajaxResponse = [
                    'status' => false,
                    'message' => 'Your session has expired. Please log in again to continue.',
                    'redirection_url' => false,
                    'csrf_token' => ''
                ];
                echo json_encode($ajaxResponse);
                die;
            }
            redirect("login", 'refresh');
            die();
        }

        $this->load->model('AuditDashModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('FormViaFormSubModel');

        //For open url vipin@01Nov2023
        if ($is_open_url) :
            $openURLpass = $this->session->userdata('audit_open_url');
            $this->startOpenURLsession($openURLpass);
        endif;

        if (!$is_open_url) :
            $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
            $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            $closure_module_id = $this->input->get("closure_module_id"); //Alarm-closure
            $this->module_id = $closure_module_id ? $closure_module_id : $this->module_id;
            $this->company_id = $this->session->userdata('company_data')['company_id'];
        endif;
    }

    function startOpenURLsession($openURL = null)
    {
        if (empty($openURL)) :
            $openURL = $this->uri->segment($this->uri->total_segments());
        endif;
        $openURL_ex = explode('?', base64_decode(str_replace('_', '/', $openURL)));
        if (!empty($openURL_ex)) :
            $fvf_main_form_id = $openURL_ex[0];
            $alldata = explode("&", $openURL_ex[1]);
            $open_data = ['fvf_main_form_id' => $fvf_main_form_id, 'openURL' => $openURL, 'is_open_url' => 1];
            $this->user_id = explode("=", $alldata[0])[1];
            $this->module_id = explode("=", $alldata[1])[1];
            $this->company_id = explode("=", $alldata[2])[1];
            $this->user_role = explode("=", $alldata[3])[1];
            $this->Authorization = $this->AuditDashModel->getUserAuthToken($this->user_id);
            $this->session->set_userdata('audit_open_url', $openURL);
            return ['fvf_main_form_id' => $fvf_main_form_id];
        endif;
    }

    public function mainFormFields($fvf_main_form_id)
    {
        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        if ($mainFormlist && $mainFormlist->fvf_main_form_style != 4) //Desktop view check
        {
            if (isset($_SERVER['HTTP_REFERER'])) {
                return redirect($_SERVER['HTTP_REFERER']);
            } else {
                return redirect('admin/web/formviaform/main/formlist');
            }
        }
        // openurl vipin@01Nov2023
        $is_open_url = $this->input->get('is_open_url');
        if ($is_open_url) {
            $last_audit_data = $this->session->userdata('is_open_audit');
            if ($last_audit_data) {
                redirect('admin/web/formviaform/main/formaudit/success?is_open_url=1');
            }

            #@mitesh@03042025#Style4OpenURL - below 3 line commented
            //$openData = $this->startOpenURLsession($fvf_main_form_id);
            //$encode_url = $fvf_main_form_id;
            //$fvf_main_form_id = $openData['fvf_main_form_id'];
        }
        // end

        $referenceModuleId = $this->input->get('ref_module_id');
        if ($referenceModuleId && $referenceModuleId != $this->module_id) {
            $this->module_id = $referenceModuleId;
        }

        $fvf_section_id = $this->input->get("fvf_section_id");
        $fvf_main_audit_id = $this->input->get("fvf_main_audit_id");
        $fvf_schedule_id = $this->input->get("fvf_schedule_id");
        $fvf_schedule_interval_id = $this->input->get("fvf_schedule_interval_id"); //@mitesh@05102026#ScheduleVsNormalAudit
        $location_id = $this->input->get("location_id");
        $form_unique_number = $this->input->get("form_unique_number");
        $nc_id = $this->input->get("nc_id");
        // add linked_mainaudit_id for secondary form #vipin@15may2023
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");

        //NC form
        $data['nc_id'] = $nc_id;

        //Alarm Closure
        $alarm_notification_id = $this->input->get("alarm_notification_id");
        $alarm_type = $this->input->get("alarm_type");
        $closure_module_id = $this->input->get("closure_module_id");
        $data['alarm_notification_id'] = $alarm_notification_id;
        $data['alarm_type'] = $alarm_type;
        $data['closure_module_id'] = $closure_module_id;


        //$url  = site_url() . "api/v2/formviaform/mainform/questions/new/sectionwise?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id;
        //@mitesh@02072024-New API to get question list
        $url  = site_url() . "api/v3/formviaform/questions?fvf_main_form_id=" . $fvf_main_form_id . "&user_id=" . $this->user_id . "&fvf_section_id=" . $fvf_section_id . "&fvf_main_audit_id=" . $fvf_main_audit_id."&is_open_url=".$is_open_url;#@mitesh@03042025#Style4OpenURL - &is_open_url added
        $apidata = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        // echo "<pre>"; print_r($apidata); die;
        //To Do : Comment Debugger for rendeing Api data
        $url  = site_url() . "api/v1/checksheet/audit/task/responsibility_list?user_id=" . $this->user_id . "&module_id=" . $this->module_id . "&form_id=" . $fvf_main_form_id;
        $apidata_responsbility = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);

        /* infra */
        $other_data = $apidata->other_data;
        $form_id = $fvf_main_form_id;
        if ($other_data->is_fvf_main_sku) {
            $url_infra = site_url() . "api/v2/infra/skulist?user_id=" . $this->user_id . "&id=" . $form_id;
            $skulist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['skulist'] = $skulist;
        }
        if ($other_data->is_fvf_main_site) {
            $url_infra = site_url() . "api/v2/infra/sitelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $sitelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['sitelist'] = $sitelist;
        }

        if (!$other_data->is_fvf_main_site && $other_data->is_fvf_main_plant) {
            $url_infra = site_url() . "api/v2/infra/plantlist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $plantlist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['plantlist'] = $plantlist;
        }
        if (!$other_data->is_fvf_main_plant && $other_data->is_fvf_main_area) {
            $url_infra = site_url() . "api/v2/infra/arealist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $arealist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['arealist'] = $arealist;
        }
        // get line data #vipin@08Aug2023
        if (!$other_data->is_fvf_main_area && $other_data->is_fvf_main_line) {
            $url_infra = site_url() . "api/v2/infra/linelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id . "&is_open_url=" . $is_open_url;
            $linelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['linelist'] = $linelist;
        }

        if (!$other_data->is_fvf_main_line && $other_data->is_fvf_main_resource) {
            $url_infra = site_url() . "api/v2/infra/resourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $resourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['resourcelist'] = $resourcelist;
        }
        if (!$other_data->is_fvf_main_resource && $other_data->is_fvf_main_subresource) {
            $url_infra = site_url() . "api/v2/infra/subresourcelist?user_id=" . $this->user_id . "&id=" . $form_id . "&type=form_via_form_mainform&schedule_id=" . $fvf_schedule_id;
            $subresourcelist = $this->Sitefunction->callAPI("GET", $url_infra, "", $this->Authorization);
            $data['subresourcelist'] = $subresourcelist;
        }
        /* end */

        $isValidSubmission = false;
        if ($mainFormlist) {
            if (($mainFormlist->module_id == $this->module_id && $mainFormlist->company_id == $this->company_id) || $is_open_url) { #@mitesh@03042025#Style4OpenURL - OR condition added with $is_open_url
                $isValidSubmission = true;
            }
        }

        $nc_id = $this->input->post('nc_id');

        if (!$isValidSubmission && !$nc_id) {
            $this->session->set_flashdata('error', "Invalid request! Please re-select the module and try again");
            redirect(site_url() . "admin/web/formviaform/main/formlist");
            die;
        }

        $columnstyle = $mainFormlist->fvf_main_form_style == 1 ? 'col-md-12' : ($mainFormlist->fvf_main_form_style == 2 ? 'col-md-6' : 'col-md-4');

        $moduledata = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "module_id,module_name,audit_form_style");

        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['sectionlist'] = $apidata->section_data;   //echo "<pre>"; print_r($apidata->section_data);die();
        $data['other_data'] = $apidata->other_data;
        $data['responsibility_list'] = $apidata_responsbility;
        $data['is_signature'] = $apidata->other_data->is_signature;
        $data['is_section_wise_audit'] = $apidata->other_data->is_section_wise_audit;
        $data['fvf_main_audit_id'] = $fvf_main_audit_id;
        $data['fvf_section_id_audit'] = $fvf_section_id;
        $data['fvf_schedule_id'] = $fvf_schedule_id;
        $data['fvf_schedule_interval_id'] = $fvf_schedule_interval_id; //@mitesh@05102026#ScheduleVsNormalAudit
        $data['is_schedule_audit'] = (!empty($fvf_schedule_id) && (int) $fvf_schedule_id !== 0) ? 1 : 0;
        $data['columnstyle'] = $columnstyle;
        $data['location_id'] = $location_id;
        $data['form_unique_number'] = $form_unique_number;
        $data['linked_mainaudit_id'] = $linked_mainaudit_id;
        $data['previous_url'] = $_SERVER['HTTP_REFERER'];
        //vipin@01Nov2023
        $data['is_open_url'] = $is_open_url;
        $data['encode_url'] = $encode_url;
        //end
        //$data['image_question_data'] = ($apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'MultipleImage' OR $apidata->section_data[0]->question_data[0]->fvf_main_field_type == 'no_answer_type' OR $apidata->section_data[0]->question_data[0]->image_attachment) ? $apidata->section_data[0]->question_data[0] : "";
        //@kiran@30-5-23 camera open default onpage load
        $firstQuestionData = $apidata->section_data[0]->question_data[0];
        $data['image_question_data'] = ($firstQuestionData->fvf_main_field_type == 'MultipleImage' || $firstQuestionData->image_attachment == 1) ?  $firstQuestionData : "";

        // echo "<pre>";
        // print_r($data);
        // die;

        /* @Maulik@10062024 - show dynamic report button in audit screen
        1: NC, 2: Secondary Form, 3: Approval (All), 4: Workflow, 5: Form Audit */
        if ($this->module_id) {
            $formIdMain = $mainFormlist->linked_main_form ? $mainFormlist->linked_main_form : $fvf_main_form_id;
            $data['audit_form_dynamic_buttons'] = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(5, is_button_location) > 0 AND checksheet_id = " . $formIdMain,
                "",
                "created_at",
                "desc"
            );
            //@Maulik@10062024 - Add Secondary form button here for secondary form audit
            if ($linked_mainaudit_id):
                $data['audit_form_dynamic_buttons'] = $this->Sitefunction->fetchData(
                    "modules_url",
                    "module_id = " . $this->module_id . " AND FIND_IN_SET(2, is_button_location) > 0 AND checksheet_id = " . $formIdMain,
                    "",
                    "created_at",
                    "desc"
                );
            endif;
        }
        //@end@maulik

        //@mitesh@mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Form Click',
            array(
                "Form Name" => $mainFormlist->fvf_main_form_name,
                "Form Id" => $mainFormlist->fvf_main_form_id,
                "Section Wise Audit" => $mainFormlist->is_section_wise_audit,
                "Section Show" => $mainFormlist->is_section_show
            )
        );

        $this->load->view('form_via_form/webaudit/main/formviaform_mainform_fields_style_4', $data);
    }

    public function mainFormAuditStore()
    {
        $is_open_url = $this->input->post('is_open_url');
        $isAjaxCall = $this->input->is_ajax_request(); //@mitesh@08012025
        $ajaxResponse = [
            'status' => false,
            'is_open_url' => $is_open_url,
            'message' => 'Something went wrong! Please try again',
            'redirection_url' => site_url() . "admin/web/formviaform/main/formlist",
            'csrf_token' => ''
        ];

        /*
        ** @mitesh@23092024 - get back url value from hidden input 
        ** Purpose : After submission redirect the user to back page
        */
        $backbtn = $this->input->post("backbtn");

        /*
        ** @mitesh@18102024 - reference_answer_id 
        */
        $referenceAnswerId = $this->input->post('reference_answer_id');
        $referenceModuleId = $this->input->post('ref_module_id');
        if ($referenceModuleId && $referenceModuleId != $this->module_id) {
            $this->module_id = $referenceModuleId;
        }

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $mainFormlist = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $isValidSubmission = false;
        if ($mainFormlist) {
            if ($mainFormlist->module_id == $this->module_id && $mainFormlist->company_id == $this->company_id) {
                $isValidSubmission = true;
            }
        }

        $nc_id = $this->input->post('nc_id');

        if (!$isValidSubmission && !$nc_id) {
            $errorMessage = "Invalid submission! Please re-select the module and try again";

            if ($isAjaxCall) {
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirection_url'] = site_url() . "admin/web/formviaform/main/formlist";
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect(site_url() . "admin/web/formviaform/main/formlist");
            }
        }

        $this->db->trans_start(); #StartTransaction
        // echo "<pre>New Controller";
        // print_r($_POST);
        // die;
        //open url vipin@01Nov2023
        $encode_url = $this->input->post('encode_url');

        //end
        $fvf_section_id = $this->input->post("fvf_section_id");
        $fvf_section_name = $this->input->post("fvf_section_name");
        $fvf_main_field_id = $this->input->post("fvf_main_field_id");
        $fvf_main_field_name = $this->input->post("fvf_main_field_name");
        $fvf_main_field_type = $this->input->post("fvf_main_field_type");
        $answer = $this->input->post("answer");

        $audit_temp_image = $this->input->post("audit_temp_image");
        $is_nc_marked = $this->input->post("is_nc_marked");
        $nc_remark = $this->input->post("nc_remark");
        $is_rnc = $this->input->post("is_rnc");
        $answer_remark = $this->input->post("answer_remark");
        $is_improvement = $this->input->post("is_improvement");

        $workflow_userids = $this->input->post("workflow_userids");
        $workflow_type = $this->input->post("workflow_type");
        $workflow_target_date = $this->input->post("workflow_target_date");
        $workflow_manual_targetdate = $this->input->post("workflow_manual_targetdate");
        $workflow_manual_user_id = $this->input->post("workflow_manual_user_id");
        $workflow_ncform_id = $this->input->post('workflow_ncform_id');

        $task_responsibility_id = $this->input->post("task_responsibility_id");
        $task_target_date = $this->input->post("task_target_date");
        $auditor_signature = $this->input->post("auditor_signature");

        $opt_question_id = $this->input->post("opt_question_id");
        $opt_question_name = $this->input->post("opt_question_name");
        $answer_type = $this->input->post("answer_type");
        $option_question_answer = $this->input->post("option_question_answer");
        $option_question_answer = ($option_question_answer && is_array($option_question_answer)) ? array_filter($option_question_answer) : [];

        $fvf_section_id_audit = $this->input->post("fvf_section_id_audit");
        $fvf_main_audit_id = $this->input->post("fvf_main_audit_id");

        $fvf_schedule_id = $this->input->post("fvf_schedule_id");
        $fvf_schedule_interval_id = $this->input->post("fvf_schedule_interval_id"); //@mitesh@05102026#ScheduleVsNormalAudit

        $is_value = $this->input->post("is_value");
        $is_value_hideq = $this->input->post("is_value_hideq");
        //add sku id #vipin@27june2023
        $sku_id = $this->input->post("sku_id");
        $site_id = $this->input->post("site_id");
        $plant_id = $this->input->post("plant_id");
        $area_id = $this->input->post("area_id");
        //add line id #vipin@08Aug2023
        $line_id = $this->input->post("line_id");
        $resource_question = $this->input->post("resource_question");
        $resource_id = $this->input->post("resource_id");

        $subresource_question = $this->input->post("subresource_question");
        $subresource_id = $this->input->post("subresource_id");
        $proxydate_question = $this->input->post("proxydate_question");
        $sku_question = $this->input->post("sku_question");
        $proxy_date = $this->input->post("proxy_date");
        $is_process_termination = $this->input->post("is_process_termination_val");

        //Alarm Closure
        $alarm_notification_id = $this->input->post("alarm_notification_id");
        $alarm_type = $this->input->post("alarm_type");
        $closure_module_id = $this->input->post("closure_module_id");

        $answer_number_value = $this->input->post("answer_number_value");

        $audit_duration = $this->input->post("audit_duration");

        $is_nc_hold = $this->input->post("is_nc_hold");

        $form_unique_number = $this->input->post("form_unique_number");

        $answer_image_local = $this->input->post("answer_image_local");
        $is_local_directory = $this->input->post("is_local_directory");
        $marked_nc_type = $this->input->post("marked_nc_type");
        //print_r($marked_nc_type); die; 
        $is_na = $this->input->post("is_na");

        $nc_id = $this->input->post('nc_id');
        //add is_secondary_audit,linked_mainaudit_id,previous_url for secondary form data submission #vipin@15may2023
        $is_secondary_audit = $this->input->post('is_secondary_audit');
        $linked_mainaudit_id = $this->input->post('linked_mainaudit_id');
        $previous_url = $this->input->post('previous_url');
        //add fvf_main_field_option_id #vipin@16Jan2024
        $fvf_main_field_option_id = $this->input->post('fvf_main_field_option_id');
        if (empty($is_secondary_audit)) {
            $is_secondary_audit = 0;
        }

        if (empty($linked_mainaudit_id)) {
            $linked_mainaudit_id = 0;
        }
        if (!$fvf_main_form_id || !$fvf_main_field_id) {
            $errorMessage = "Requested form is not found. Please check and try again";
            if ($isAjaxCall) {
                $ajaxResponse['message'] = $errorMessage;
                $ajaxResponse['redirection_url'] = $_SERVER['HTTP_REFERER'];
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                $this->session->set_flashdata('error', $errorMessage);
                redirect($_SERVER['HTTP_REFERER']);
            }
        }

        $form_answer_json = array();

        foreach ($fvf_main_field_id as $key => $section_value) {

            $array_final = array();

            $array_final['fvf_section_id'] = $key;
            $array_final['fvf_section_name'] = $fvf_section_name[$key];

            $question_ar = array();

            foreach ($section_value as $keyA => $value_key) {

                $data_ar = array();

                foreach ($value_key as $keyQ => $value_qkey) {
                    // print_r($answer[$key][$keyA][$keyQ]);die;
                    $field_array = array(
                        "fvf_main_field_id" => $fvf_main_field_id[$key][$keyA][$keyQ],
                        "fvf_main_field_name" => $fvf_main_field_name[$key][$keyA][$keyQ],
                        "fvf_main_field_type" => $fvf_main_field_type[$key][$keyA][$keyQ],
                        "answer" => isset($answer[$key][$keyA][$keyQ]) ? $answer[$key][$keyA][$keyQ] : ""
                    );

                    //Multi Answer
                    if ($fvf_main_field_type[$key][$keyA][$keyQ] == 'MultipleImage' && $answer[$key][$keyA][$keyQ]) {
                        //$field_array['answer'] = implode(',', $answer[$key][$keyA][$keyQ]);
                    }

                    //Multi Answer Image
                    if ($audit_temp_image[$key][$keyA][$keyQ]) {
                        $field_array['audit_temp_image'] = implode(',', $audit_temp_image[$key][$keyA][$keyQ]);
                    }

                    $field_array['is_nc_marked'] = isset($is_nc_marked[$key][$keyA][$keyQ]) ? $is_nc_marked[$key][$keyA][$keyQ] : 0;

                    $field_array['answer_number_value'] = "";
                    if ($answer_number_value[$key][$keyA][$keyQ]) {
                        $field_array['answer_number_value'] = is_array($answer_number_value[$key][$keyA][$keyQ]) ? implode(',', array_filter($answer_number_value[$key][$keyA][$keyQ])) : [];
                    }

                    $field_array['answer_remark'] = isset($answer_remark[$key][$keyA][$keyQ]) ? $answer_remark[$key][$keyA][$keyQ] : "";

                    $field_array['is_rnc'] = isset($is_rnc[$key][$keyA][$keyQ]) ? $is_rnc[$key][$keyA][$keyQ] : 0;

                    $field_array['is_na'] = isset($is_na[$key][$keyA][$keyQ]) ? $is_na[$key][$keyA][$keyQ] : 0;

                    $field_array['is_improvement'] = isset($is_improvement[$key][$keyA][$keyQ]) ? $is_improvement[$key][$keyA][$keyQ] : 0;

                    $field_array['is_nc_hold'] = isset($is_nc_hold[$key][$keyA][$keyQ]) ? $is_nc_hold[$key][$keyA][$keyQ] : 0;

                    if ($field_array['is_nc_marked']) {

                        $field_array['task_target_date'] = isset($task_target_date[$key][$keyA][$keyQ]) ? $task_target_date[$key][$keyA][$keyQ] : "";
                        $field_array['task_responsibility_id'] = isset($task_responsibility_id[$key][$keyA][$keyQ]) ? $task_responsibility_id[$key][$keyA][$keyQ] : "";
                        $field_array['nc_remark'] = isset($nc_remark[$key][$keyA][$keyQ]) ? $nc_remark[$key][$keyA][$keyQ] : "";
                        $field_array['marked_nc_type'] = isset($marked_nc_type[$key][$keyA][$keyQ]) ? $marked_nc_type[$key][$keyA][$keyQ] : 0;

                        //@kiran@11082023 - Action-new workflow
                        $field_array['workflow_type'] = isset($workflow_type[$key][$keyA][$keyQ]) ? $workflow_type[$key][$keyA][$keyQ] : 0;
                        $field_array['workflow_userids'] = "";
                        if ($field_array['workflow_type']) {
                            $field_array['workflow_userids'] = isset($workflow_userids[$key][$keyA][$keyQ]) ? $workflow_userids[$key][$keyA][$keyQ] : "";
                            if (isset($workflow_target_date[$key][$keyA][$keyQ]) && $workflow_target_date[$key][$keyA][$keyQ]) :
                                $field_array['task_target_date'] = $workflow_target_date[$key][$keyA][$keyQ];
                            endif;
                            if (isset($workflow_manual_targetdate[$key][$keyA][$keyQ]) && $workflow_manual_targetdate[$key][$keyA][$keyQ]) :
                                $field_array['task_target_date'] = $workflow_manual_targetdate[$key][$keyA][$keyQ];
                            endif;
                            if (isset($workflow_manual_user_id[$key][$keyA][$keyQ]) && $workflow_manual_user_id[$key][$keyA][$keyQ]) :
                                $field_array['task_responsibility_id'] = $workflow_manual_user_id[$key][$keyA][$keyQ];
                            endif;
                            if (isset($workflow_ncform_id[$key][$keyA][$keyQ]) && $workflow_ncform_id[$key][$keyA][$keyQ]) :
                                $field_array['workflow_ncform_id'] = $workflow_ncform_id[$key][$keyA][$keyQ];
                            endif;
                        }
                        if (!$field_array['workflow_userids'] && !$field_array['task_responsibility_id']) :
                            $field_array['is_nc_marked'] = 0;
                        endif;
                        //End@kiran@11082023
                    }

                    $field_array['is_value'] = isset($is_value[$key][$keyA][$keyQ]) ? $is_value[$key][$keyA][$keyQ] : 0;
                    //add fvf_main_field_option_id #vipin@16Jan2024
                    $field_array['fvf_main_field_option_id'] = isset($fvf_main_field_option_id[$key][$keyA][$keyQ]) ? $fvf_main_field_option_id[$key][$keyA][$keyQ] : 0;
                    /* Hide question */
                    if (isset($option_question_answer[$key][$keyA][$keyQ]) && $option_question_answer[$key][$keyA][$keyQ]) {

                        $option_question_answer_pass = array();
                        $option_question_answer_new = is_array($option_question_answer[$key][$keyA][$keyQ]) ? array_filter($option_question_answer[$key][$keyA][$keyQ]) : [];

                        foreach ($option_question_answer_new as $keyoq => $value_opq) {

                            if ($value_opq) {
                                $ar_add = array();
                                $ar_add['fvf_main_op_quest_answer'] = $value_opq;
                                $ar_add['fvf_main_op_quest_answer_remark'] = '';
                                $ar_add['answer_type'] = $answer_type[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['opt_question_name'] = $opt_question_name[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['opt_question_id'] = $opt_question_id[$key][$keyA][$keyQ][$keyoq];
                                $ar_add['is_value'] = $is_value_hideq[$key][$keyA][$keyQ][$keyoq];
                                $option_question_answer_pass[] = $ar_add;
                            }
                        }

                        $field_array['option_question_answer'] = $option_question_answer_pass;
                    }

                    /* Hide question end */

                    $data_ar[] = $field_array;
                }

                $question_ar[] = $data_ar;
            }

            $array_final['question_array'] = $question_ar;

            $form_answer_json[] = $array_final;
        }

        $fvf_section_id_audit = $fvf_section_id_audit ? $fvf_section_id_audit : "";
        // add "proxy_date"=>$proxy_date,"proxydate_question"=>$proxydate_question, #vipin@13Apr2023 
        $post_data = array(
            "user_id" => $this->user_id,
            "module_id" => $this->module_id,
            "fvf_main_form_id" => $fvf_main_form_id,
            "auditor_signature_base64" => $auditor_signature,
            "fvf_section_id" => $fvf_section_id_audit,
            "fvf_main_audit_id" => $fvf_main_audit_id,
            "fvf_schedule_id" => $fvf_schedule_id,
            "sku_id" => $sku_id,
            "site_id" => $site_id,
            "plant_id" => $plant_id,
            "area_id" => $area_id,
            "line_id" => $line_id,
            "resource_id" => $resource_id,
            "resource_question" => $resource_question,
            "form_unique_number" => $form_unique_number,
            "proxy_date" => $proxy_date,
            "proxydate_question" => $proxydate_question,
            "sku_question" => $sku_question,
            "form_answer_json" => json_encode($form_answer_json)
        );
        if ($fvf_schedule_id && $fvf_schedule_interval_id) { //@mitesh@05102026#ScheduleVsNormalAudit
            $post_data['fvf_schedule_interval_id'] = $fvf_schedule_interval_id;
        }
        $postedScheduleAuditFlag = $this->input->post("is_schedule_audit"); //@mitesh@05102026#ScheduleVsNormalAudit
        if ($postedScheduleAuditFlag !== null && $postedScheduleAuditFlag !== '') {
            $post_data['is_schedule_audit'] = $postedScheduleAuditFlag;
        }

        $post_data['subresource_id'] = $subresource_id;
        $post_data['subresource_question'] = $subresource_question;
        $post_data['proxydate_question'] = $proxydate_question;
        $post_data['sku_question'] = $sku_question;
        $post_data['is_process_termination'] = $is_process_termination;

        //Alarm Closure
        $post_data['alarm_notification_id'] = $alarm_notification_id;
        $post_data['alarm_type'] = $alarm_type;
        $post_data['module_id'] = $closure_module_id ? $closure_module_id : $this->module_id;

        //Nc form
        $post_data['nc_id'] = $nc_id;
        //End
        $post_data['is_secondary_audit'] = $is_secondary_audit;
        $post_data['linked_mainaudit_id'] = $linked_mainaudit_id;
        $post_data['is_open_url'] = $is_open_url;

        if ($audit_duration) {
            $post_data['audit_duration'] = time() - $audit_duration;
        }

        $post_data['reference_answer_id'] = $referenceAnswerId; #@mitesh@18102024

        // echo "<br>POST DATA<br>";
        // print_r($form_answer_json);
        // die;

        $multipleAuditSubmitStatus = true;

        //echo "<pre>";
        foreach ($_POST['no_of_clone'] as $cloneKey => $cloneVal) {
            // echo "<br>Form Answer Json<br>";
            $singleFormAnswer = $this->manageMultipleAudit($form_answer_json, $cloneKey);
            // print_r($singleFormAnswer);
            // die;
            $post_data['form_answer_json'] = json_encode($singleFormAnswer);
            // echo "<br>NEW POST DATA<br>";
            // print_r($post_data);
            // die;

            $url = site_url() . "api/v3/formviaform/mainform/audit/insert/repeatsection";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $post_data, $this->Authorization, "return_status");

            if ($api_response && $api_response->status == "error") {
                $multipleAuditSubmitStatus = false;

                if ($isAjaxCall) {
                    $ajaxResponse['message'] = $api_response->message;
                    $ajaxResponse['redirection_url'] = "";
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    $this->session->set_flashdata('error', $api_response->message);
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }

            $api_responsedata = $api_response->Root;

            //@kiran@26042024#ifblockapicall
            /*if ($api_responsedata->is_final_audited):
                $this->load->model("v3/Form_audit_model");
                $this->Form_audit_model->fnIfblockApiCall($this->user_id, $api_responsedata->fvf_main_audit_id, $isAjaxCall);
            endif;*/ //@kiran@01092025 - IFblock api call moved to auditsubmit api
            //End

        }

        // die;
        /*
        if ($api_response && $api_response->status == "error") {
            $this->session->set_flashdata('error', $api_response->message);
            redirect($_SERVER['HTTP_REFERER']);
        }

        $api_responsedata = $api_response->Root;

        //vipin@01Nov2023
        if ($api_responsedata->is_final_audited && $is_open_url) {
            $this->session->set_userdata('is_open_audit', '1'); //@vipin@01Dec2023
            $this->session->set_userdata('last_auditid', $api_responsedata->fvf_main_audit_id); //@kiran@07112023
            redirect('admin/web/formviaform/main/formaudit/success?is_open_url=1');
            exit;
        }
        //end

        if (!$api_responsedata->is_final_audited) {
            if ($api_responsedata->next_section_id) {
                redirect("admin/web/formviaform/main/formfields/" . $fvf_main_form_id . "?fvf_main_audit_id=" . $api_responsedata->fvf_main_audit_id . "&fvf_section_id=" . $api_responsedata->next_section_id . "&linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id);
            }
            if ($api_responsedata->is_section_show) :
                redirect("admin/web/formviaform/main/section/" . $fvf_main_form_id . "?fvf_main_audit_id=" . $api_responsedata->fvf_main_audit_id . "&linked_mainaudit_id=" . $api_responsedata->linked_mainaudit_id);
            endif;
            redirect("admin/web/formviaform/main/auditedforms");
        }

        // Alarm Closure
        if ($alarm_notification_id) {
            $this->session->set_flashdata('success', 'Alarm Closed Successfully');
            echo "<script>window.history.go(-2);</script>";
            die();
        }

        if ($nc_id) :
            $this->session->set_flashdata('success', 'Alarm Closed Successfully');
            echo "<script>window.history.go(-2);</script>";
            die();
        endif;
        */

        $transactionMessage = "";
        if ($this->db->trans_status() === FALSE && !$multipleAuditSubmitStatus) {
            $this->db->trans_rollback(); #Rollback
            $transactionMessage = "Something went wrong! Please try again";
            if (!$isAjaxCall) {
                $this->session->set_flashdata('error', $transactionMessage);
            }
        } else {
            $this->db->trans_complete(); #Commit
            $transactionMessage = "Audit Submitted Successfully";
            if (!$isAjaxCall) {
                $this->session->set_flashdata('success', $transactionMessage);
            }
            $this->session->set_userdata('last_auditid', $api_responsedata->fvf_main_audit_id);
        }

        // echo "Ends";die;

        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $this->module_id), "selected_page_id")[0] ?? "";
        if ($is_secondary_audit) :
            if ($api_responsedata->is_final_audited) :
                $previous_url = "admin/web/formviaform/main/auditedform/detail/" . $api_responsedata->linked_mainaudit_id;
            endif;
            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $transactionMessage;
                $ajaxResponse['redirection_url'] = site_url($previous_url);
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                redirect($previous_url);
            }
        endif;
        if ($module_data && $module_data->selected_page_id == 1) :

            $redirectionUrl = 'admin/web/formviaform/main/scan-unique-number';

            if ($isAjaxCall) {
                $ajaxResponse['status'] = true;
                $ajaxResponse['message'] = $transactionMessage;
                $ajaxResponse['redirection_url'] = site_url($redirectionUrl);
                $this->sendSaveAuditAjaxResponse($ajaxResponse);
            } else {
                redirect($redirectionUrl);
            }
        else:
            if ($referenceAnswerId) {
                //@mitesh@21102024 - If reference audit id found then get the audit id from it and redirect it to audit detail page
                $auditDetails = $this->getReferenceAuditDetails($referenceAnswerId);

                $redirectionUrl = 'admin/web/formviaform/main/auditedform/list/detail/' . $auditDetails->fvf_main_audit_id;
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $transactionMessage;
                    $ajaxResponse['redirection_url'] = site_url($redirectionUrl);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    redirect($redirectionUrl);
                }
            } else {
                $redirectionUrl = "admin/web/formviaform/main/auditedforms";
                if ($isAjaxCall) {
                    $ajaxResponse['status'] = true;
                    $ajaxResponse['message'] = $transactionMessage;
                    $ajaxResponse['redirection_url'] = site_url($redirectionUrl);
                    $this->sendSaveAuditAjaxResponse($ajaxResponse);
                } else {
                    redirect($redirectionUrl);
                }
            }
        endif;
    }

    //@mitesh@03022025 #Style4Submission-ViaAjax
    public function sendSaveAuditAjaxResponse($ajaxResponse)
    {
        $openURLRedirection = 'admin/web/formviaform/main/formaudit/success?is_open_url=1';
        if($ajaxResponse['is_open_url'] == 1)
        {
            $ajaxResponse['redirection_url'] = $openURLRedirection;
        }
        if ($ajaxResponse['status'] && $ajaxResponse['message']) {
            $this->session->set_flashdata('success', $ajaxResponse['message']);
        }
        echo json_encode($ajaxResponse);
        die;
    }

    public function getReferenceAuditDetails($referenceAnswerId)
    {
        return $this->Sitefunction->fetchDataSingleRow("form_via_form_main_audit_answers", array("fvf_main_ans_id" => $referenceAnswerId), "fvf_main_audit_id");
    }

    public function manageMultipleAudit($answers, $key)
    {
        // echo "Inside new funciton <br>";
        // echo "Cone Key = $key <br>";
        // print_r($answers);

        $response = $answers;

        foreach ($response as $sectionKey => $sectionVal) {
            foreach ($sectionVal['question_array'] as $questionsKey => $questions) {
                // echo "Question <br><br>";
                foreach ($questions as $questionKey => $question) {
                    $answersReIndex = array_values($question['answer']);
                    $fvf_main_field_option_idReIndex = array_values($question['fvf_main_field_option_id']);

                    // echo "ReIndexed answers<br>";
                    // print_r($answersReIndex);
                    // print_r($response[$sectionKey]['question_array'][$questionsKey][$questionKey]['answer']);die;
                    // echo "Single Answer = <br>";
                    // echo $question['answer'][$key]."<br><br>";
                    $response[$sectionKey]['question_array'][$questionsKey][$questionKey]['answer'] = $answersReIndex[$key];
                    $response[$sectionKey]['question_array'][$questionsKey][$questionKey]['fvf_main_field_option_id'] = $fvf_main_field_option_idReIndex[$key];
                }
            }
        }

        return $response;
    }
}
