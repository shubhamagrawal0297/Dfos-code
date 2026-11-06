<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class FormViaFormMainController extends CI_Controller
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
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        $this->selected_theme = isset($this->session->userdata("is_user_logged_in")['selected_theme']) ? $this->session->userdata("is_user_logged_in")['selected_theme'] : 1;
    }

    /* main form start */
    public function formViaFormMain()
    {
        $fvf_main_form_id = $this->input->get("id");
        if ($fvf_main_form_id != '') {
            $data['edit_data'] = $this->FormViaFormMainModel->getDataOnEditMain($fvf_main_form_id);
            $data['fvf_main_form_id'] = $fvf_main_form_id;
        }
        $data['form_list'] = $this->FormViaFormMainModel->formViaFormMainList(array("company_id" => $this->company_id, "module_id" => $this->module_id));
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $userList = $this->FormViaFormMainModel->getUserListFormViaForm($array_arg);
        $resource_list = $this->LocationModel->getResourceListCompanyWise($array_arg);
        $data['user_list'] = $userList;
        $data['resource_list'] = $resource_list;
        $this->load->view('form_via_form/main/form_via_form_main', $data);
    }

    public function formViaFormMainStore()
    {
        $fvf_main_form_name = $this->input->post("fvf_main_form_name");
        $assigned_users = $this->input->post("assigned_users");
        $approver_users = $this->input->post("approver_users");
        $fvfmain_resources = $this->input->post("fvfmain_resources");
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];

        if (!$fvf_main_form_name) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            $url = "admin/formviaform/main/list/";
            redirect($url);
            die();
        }

        $insert_data = array(
            "fvf_main_form_name" => $fvf_main_form_name,
            "company_id" => $this->company_id,
            "module_id" => $this->module_id,
        );

        $insert_data['assigned_users'] = $assigned_users ? implode(',', $assigned_users) : "";
        $insert_data['approver_users'] = $approver_users ? implode(',', $approver_users) : "";
        $insert_data['fvfmain_resources'] = $fvfmain_resources ? implode(',', $fvfmain_resources) : "";

        $id = $id != '' ? $id : null;
        $array_arg_check = array("table" => "form_via_form_main_forms", "fieldname" => "fvf_main_form_name", "id" => $fvf_main_form_name, "fieldname2" => "company_id", "id2" => $this->company_id, "fieldnotequal" => "fvf_main_form_id", "fieldnotid" => $id);
        $array_arg_check['fieldname3'] = "module_id";
        $array_arg_check['id3'] = $this->module_id;
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if ($already != '') {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg . ' is already exits.');
            redirect($url);
            die();
        }

        if ($id == '' || $id = null) {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("form_via_form_main_forms", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
            redirect($url);
            die();
        }

        $insert_data['updated_at'] = CURRENT_DATETIME;
        $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $insert_data);
        $inserted_id = $id;
        $this->session->set_flashdata('success', 'Updated Successfully.');
        $url = "admin/formviaform/main/list/";
        redirect($url);
    }

    public function formViaFormMainDelete_28082025()
    {
        //Validate CSRF token //@mitesh@30102024
        //validateCsrf("custom_csrf_token_view_controls");

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $id = $this->Sitefunction->decrypt($this->input->post('fvf_main_form_id'));
        if (!$id) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $formdata = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $id), "fvf_main_form_id,clone_reference_id,workflow_version,fvf_main_form_name")[0] ?? "";

        if (!$formdata) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $this->db->trans_start(); #StartTransaction

        #ActivityLog-start
        $logData = [
            "action" => "delete",
            "table_name" => "form_via_form_main_forms",
            "table_id" => $id,
            "log_type" => 'workflow_delete',
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);
        #ActivityLog-end

        $deleteUp = array("deleted_at" => CURRENT_DATETIME);
        $delete_time = CURRENT_DATETIME;

        //@kiran@18062024 - Bug :- After deleting the cloned workflow, main workflow getting deleted automatically from the workflow listing but showing in my forms.
        if ($formdata->workflow_version):
            $lastestForm = $this->db->query("SELECT MAX(fvf_main_form_id) as latest_form,COUNT(fvf_main_form_id) as total_forms FROM form_via_form_main_forms WHERE clone_reference_id = {$id} AND deleted_at = '0000-00-00 00:00:00'")->row();
            if ($lastestForm->latest_form):
                //Update version reference id to Last latest form id
                // $data_up = array("clone_reference_id" => $lastestForm->latest_form, "workflow_approve_status" => 3);//3 as draft
                $data_up = array("clone_reference_id" => $lastestForm->latest_form);//3 as draft  // @maulik@18032025 ## after cloning with new version if i delete new form then approval status of old form should not be changed
                if ($lastestForm->total_forms == 1):
                    $data_up['workflow_version'] = 0;//Set version as 0 if only if version exits
                endif;
                $this->db->where('clone_reference_id', $id);
                $this->db->update('form_via_form_main_forms', $data_up);
                //Set clone refence_id as 0 for lastest version form
                // $data_cln = array("clone_reference_id" => 0, "workflow_approve_status" => 3);
                $data_cln = array("clone_reference_id" => 0); // @maulik@18032025 ## after cloning with new version if i delete new form then approval status of old form should not be changed
                $this->db->where('fvf_main_form_id', $lastestForm->latest_form);
                $this->db->update('form_via_form_main_forms', $data_cln);
            endif;
            $deleteUp['workflow_version'] = 0;
            $deleteUp['clone_reference_id'] = 0;
        endif;
        //end@kiran@18062024

        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $id, $deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_forms", "linked_main_form", $id, $deleteUp);

        //@mitesh@mixpanel
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Workflow Deleted',
            array(
                "Module ID" => $this->module_id,
                "Form Name" => $formdata->fvf_main_form_name,
                "Company ID" => $this->company_id
            )
        );

        //@kiran@13062024 - With the confirmation of Nishant Sir, commenting out the code below to prevent deletion of any other table's data when a workflow is deleted.
        /*$this->Sitefunction->updateData("form_via_form_sub_forms","fvf_main_form_id",$id,$deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_sections","fvf_main_form_id",$id,$deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_fields","fvf_main_form_id",$id,$deleteUp);
        $this->Sitefunction->updateData("form_via_form_schedules","fvf_main_form_id",$id,$deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_form_id",$id,$deleteUp);
        $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_form_id",$id,$deleteUp);
        
        //add by vipin
        $this->db->query("UPDATE form_via_form_sub_fields fsf 
        JOIN form_via_form_sub_forms AS sf ON fsf.fvf_sub_form_id = sf.fvf_sub_form_id 
        SET fsf.deleted_at='".$delete_time."' 
        WHERE fvf_main_form_id =".$id);
        
        // $this->db->query("UPDATE form_via_form_sub_field_options fsfo
        //     JOIN form_via_form_sub_fields fsf 
        //     ON fsfo.fvf_sub_field_id = fsf.fvf_sub_field_id
        //     JOIN form_via_form_sub_forms AS sf 
        //     ON fsf.fvf_sub_form_id = sf.fvf_sub_form_id 
        //     SET fsfo.deleted_at='".$delete_time."'
        //     WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_sub_fields_opt_questions fsoq
        JOIN form_via_form_sub_fields fsf 
        ON fsoq.question_id = fsf.fvf_sub_field_id
        JOIN form_via_form_sub_forms AS sf 
        ON fsf.fvf_sub_form_id = sf.fvf_sub_form_id 
        SET fsoq.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_sub_fields_opt_question_options sfoqo
        JOIN form_via_form_sub_fields_opt_questions fsoq
        ON sfoqo.opt_question_id = fsoq.opt_question_id
        JOIN form_via_form_sub_fields fsf 
        ON fsoq.question_id = fsf.fvf_sub_field_id
        JOIN form_via_form_sub_forms AS sf 
        ON fsf.fvf_sub_form_id = sf.fvf_sub_form_id 
        SET sfoqo.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_main_field_options mfo
        JOIN form_via_form_main_fields mf
        ON mfo.fvf_main_field_id = mf.fvf_main_field_id
        SET mfo.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_main_fields_opt_questions fmoq
        JOIN form_via_form_main_fields fmf 
        ON fmoq.question_id = fmf.fvf_main_field_id
        SET fmoq.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_main_fields_opt_question_options mfoqo
        JOIN form_via_form_main_fields_opt_questions fmoq
        ON mfoqo.opt_question_id = fmoq.opt_question_id
        JOIN form_via_form_main_fields fmf 
        SET mfoqo.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_sub_audits fsa
        JOIN form_via_form_sub_forms fsf
        ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
        SET fsa.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_sub_audit_answers fsa
        JOIN form_via_form_sub_forms fsf
        ON fsa.fvf_sub_form_id = fsf.fvf_sub_form_id
        SET fsa.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_main_opt_quest_audits moqa
        JOIN  form_via_form_main_audit_answers maa
        ON moqa.fvf_main_ans_id = maa.fvf_main_ans_id
        SET moqa.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        
        $this->db->query("UPDATE form_via_form_sub_opt_quest_audits soqa
        JOIN  form_via_form_sub_audit_answers saa
        ON soqa.fvf_sub_ans_id = saa.fvf_sub_ans_id
        JOIN form_via_form_sub_forms sf
        ON saa.fvf_sub_form_id = sf.fvf_sub_form_id
        SET soqa.deleted_at='".$delete_time."'
        WHERE fvf_main_form_id =".$id);
        */
        //End@kiran@13062024

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback(); #Rollback
            $this->session->set_flashdata('error', 'Something went wrong! Please try again');
        } else {
            $this->db->trans_complete(); #Commit
            $this->session->set_flashdata('success', 'Deleted Successfully.');
        }

        // redirect($_SERVER['HTTP_REFERER']);
        redirect(site_url() . "admin/formviaform/gui/flow");
    }
    /* main form end */

    /* mainform field*/
    public function formViaFormMainField($fvf_main_form_id)
    {
        $fvf_main_field_id = $this->input->get("id");
        $module_flow_id = $this->input->get("module_flow_id");
        if ($fvf_main_field_id != '') {
            $data['edit_data'] = $this->Sitefunction->getIdWiseData("form_via_form_main_fields", "fvf_main_field_id", $fvf_main_field_id);
            $data['field_options'] = $this->FormViaFormMainModel->getMainFieldOptions($fvf_main_field_id);
            $data['fvf_main_field_id'] = $fvf_main_field_id;
        }
        $data['module_flow_id'] = $module_flow_id;

        $mainform = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $data['formfield_list'] = $this->FormViaFormMainModel->formViaFormMainFieldsList(array("fvf_main_form_id" => $fvf_main_form_id));
        $data['formfieldtype_list'] = $this->FormViaFormMainModel->formViaFormFieldTypes();

        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "question", "id" => $fvf_main_field_id, "fvf_main_form_id" => $fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);
        $data['is_resource_question'] = $this->FormViaFormMainModel->checkIsResourceQuestion($fvf_main_form_id, $fvf_main_field_id);

        $this->load->view('form_via_form/main/form_via_form_main_field', $data);
    }

    public function formViaFormMainFieldStore()
    {
        $fvf_main_field_name = $this->input->post("fvf_main_field_name");
        $fvf_main_field_type = $this->input->post("fvf_main_field_type");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $global_tag_id = $this->input->post("global_tag_id");
        $is_nc_flag = $this->input->post("is_nc_flag");
        $is_answer_image = $this->input->post("is_answer_image");
        $fvf_main_field_options = $this->input->post("fvf_main_field_options");
        $id = $this->input->post("id");
        $url = $_SERVER['HTTP_REFERER'];

        if (!$fvf_main_field_name || !$fvf_main_form_id || !$fvf_main_field_type) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            $url = "admin/formviaform/main/field/create/" . $fvf_main_form_id;
            redirect($url);
            die();
        }

        $insert_data = array(
            "fvf_main_field_name" => $fvf_main_field_name,
            "fvf_main_field_type" => $fvf_main_field_type,
            "fvf_main_form_id" => $fvf_main_form_id,
            "is_nc_flag" => $is_nc_flag ? 1 : 0,
            "is_answer_image" => $is_answer_image ? 1 : 0,
            "global_tag_id" => $global_tag_id ? $global_tag_id : 0,
        );

        $id = $id != '' ? $id : null;
        $array_arg_check = array("table" => "form_via_form_main_fields", "fieldname" => "fvf_main_field_name", "id" => $fvf_main_field_name, "fieldname2" => "fvf_main_form_id", "id2" => $fvf_main_form_id, "fieldnotequal" => "fvf_main_field_id", "fieldnotid" => $id);
        $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);
        if ($already != '') {
            $msg = "Name";
            $this->session->set_flashdata('error', $msg . ' is already exits.');
            redirect($url);
            die();
        }

        if (!$id || $id == null) {
            $insert_data['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("form_via_form_main_fields", $insert_data);
            $this->session->set_flashdata('success', 'Inserted Successfully.');
        } else {
            $insert_data['updated_at'] = CURRENT_DATETIME;
            $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $id, $insert_data);
            $inserted_id = $id;
            $this->session->set_flashdata('success', 'Updated Successfully.');
            $url = "admin/formviaform/main/field/create/" . $fvf_main_form_id;

            $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id", $inserted_id);
        }

        if ($fvf_main_field_type == "Dropdown" || $fvf_main_field_type == "Radio" || $fvf_main_field_type == "Checkbox") {
            if ($fvf_main_field_options && count($fvf_main_field_options) > 0) {
                $fvf_main_field_options = array_values(array_filter(is_array($fvf_main_field_options) ? $fvf_main_field_options : []));
                foreach ($fvf_main_field_options as $key => $value) {
                    $insert_option = array(
                        "fvf_main_field_option_name" => $value,
                        "fvf_main_field_type" => $fvf_main_field_type,
                        "fvf_main_field_id" => $inserted_id,
                        "created_at" => CURRENT_DATETIME
                    );
                    $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                }
            }
        }
        redirect($url);
    }

    public function formViaFormMainFieldDelete($id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        if ($id != '') {

            $qnData = $this->Sitefunction->fetchData("form_via_form_main_fields", array("fvf_main_field_id" => $id), "fvf_main_form_id,fvf_main_field_name,fvf_main_field_type,fvf_main_field_id")[0] ?? "";

            //@kiran@24022026#newvapt2026 - check workflow access
            $this->UrlAccessModel->validateFormAccess($qnData->fvf_main_form_id);

            $deleteUp = array("deleted_at" => CURRENT_DATETIME);
            $delete_result = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $id, $deleteUp);

            if($delete_result){

                //Also delete if-blocks
                $this->Sitefunction->updateData("form_via_form_if_blocks", "question_id", $id, $deleteUp);

                #ActivityLog-start
                $logData = [
                    "action" => "delete",
                    "table_name" => "form_via_form_main_fields",
                    "table_id" => $id,
                    "log_type" => 'fvf_question_delete',
                    "existing_entry" => 'IF Blocks also deleted'
                ];
                $this->ActivityLogModel->log_activity($logData);
                #ActivityLog-end
            }


            $this->session->set_flashdata('success', 'Deleted Successfully.');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }
    /* mainform field end */

    public function formViaFormFieldMainOrderChange($fvf_main_form_id)
    {
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['section_data'] = $this->FormViaFormMainModel->formviaformMainFieldSectionOrderList($fvf_main_form_id);

        // echo '<pre>';print_r($data);exit;
        $this->load->view('form_via_form/main/form_via_form_main_field_orderchange', $data);
    }

    public function changeMainFieldOrderSequence()
    {
        $position = array_filter(is_array($_POST['position']) ? $_POST['position'] : []);
        $i = 1;
        foreach ($position as $k => $v) {
            if ($v['type'] == 'section') {
                $sql = $this->db->query("UPDATE form_via_form_main_sections SET order_sequence=" . $v['sort'] . " WHERE fvf_section_id=" . $v['section'] . "");
            } else {
                $sql = $this->db->query("UPDATE form_via_form_main_fields SET order_sequence=" . $i . " WHERE fvf_main_field_id=" . $v['question'] . "");
            }

            $i++;
        }
    }


    /*  Change sequence of sections and question on button click
     *   Created By: Vipin Mangla
     *   Created On : 03 May 2023
     */
    public function changeMainFieldOrderSequenceNew()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        // echo '<pre>';print_r($_REQUEST);exit;
        $question = array_filter(is_array($_POST['question']) ? $_POST['question'] : []);
        $q = 1;
        foreach ($question as $key => $value) {
            $q = !$q ? $value['question'] : $q; //@kiran@21032025 - Bug : QA Server : User is unable to change sequence of cloned check sheet 
            $sql = $this->db->query("UPDATE form_via_form_main_fields SET order_sequence=" . $q . " WHERE fvf_main_field_id=" . $value['question'] . "");
            $q++;
        }

        $section = array_filter(is_array($_POST['section']) ? $_POST['section'] : []);
        $s = 1;
        foreach ($section as $k => $v) {
            $v['sort'] = !$v['sort'] ? $v['section'] : $v['sort']; //@kiran@21032025 - Bug : QA Server : User is unable to change sequence of cloned check sheet 
            $sql = $this->db->query("UPDATE form_via_form_main_sections SET order_sequence=" . $v['sort'] . " WHERE fvf_section_id=" . $v['section']);
        }
    }

    public function formViaFormMainQuestionAssign()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        // #maulik#18-03-2024 multi select questions add
        // #maulik#01-04-2024 add answer_prefix
        $fvf_form_main_question = $this->input->post("fvf_form_main_question");
        // add multiple selected questions #Maulik#18-03-2024
        $fvf_form_main_question_str = 0;
        if(!empty($fvf_form_main_question) && is_array($fvf_form_main_question)){
            $fvf_form_main_question = array_filter($fvf_form_main_question);
            $fvf_form_main_question_str = implode(",", $fvf_form_main_question);
        }
        
        //update is_display_resource #vipin@04Oct2023
        $is_display_resource = $this->input->post("is_display_resource");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        // $answer_prefix = $this->input->post("answer_prefix");
        if ($fvf_main_form_id) {
            $array_up = array(
                "fvf_form_main_question" => $fvf_form_main_question_str ? $fvf_form_main_question_str : 0,
                "is_display_resource" => $is_display_resource ? $is_display_resource : 0,
                // "answer_prefix" => $answer_prefix
            );
            $inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);

            $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }
    //to save all checks of comtrol of form #vipin@27mar2023 
    public function formViaFormMainMaskingAssign()
    {
        // print_r($this->input->post());
        // exit;
        // add is_section_shift_audit,is_lastsubmitdate_show #vipin@27Apr2023
        // add is_section_show also bring all checkbox data in this function #vipin@28Apr2023
        //add is enable deep link with android,web, ios and android screen package #vipin@21Apr2023

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $is_checksheet_display_type = $this->input->post("is_checksheet_display_type");
        $is_checksheet_question = $this->input->post("is_checksheet_question");
        $checksheet_masking_name = $this->input->post("checksheet_masking_name");
        $is_enable_deep_link = $this->input->post("is_enable_deep_link");
        //Is "is_section_shift_audit" a flag used for section-wise auditing, where the user will be able to submit saved draft sections by clicking on the checksheet
        $is_section_shift_audit = $this->input->post("is_section_shift_audit");
        //Is "is_lastsubmitdate_show" a flag used to enable/disable the display of the last submission date in the checksheet listing
        $is_lastsubmitdate_show = $this->input->post("is_lastsubmitdate_show");
        $android_package = $this->input->post("android_package");
        $android_screen_package = $this->input->post("android_screen_package");
        $ios_package = $this->input->post("ios_package");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $web_package = $this->input->post("web_package");
        //The 'is_signature' option will be available at the bottom of the question audit creation screen. This option allows users to add a signature.
        $is_signature = $this->input->post("is_signature");
        //Enabling the 'is_section_wise_audit' flag allows users to audit a checksheet by sections. When this flag is enabled, all sections of the checksheet will appear when the user clicks on it, and they can audit any section they choose. If all sections have not been audited, the audit will be saved as a draft. Once all sections have been audited, the audit will be marked as completed.
        $is_section_wise_audit = $this->input->post("is_section_wise_audit");
        //The 'is_hira_checksheet' flag is used to mark a checksheet as a Hira checksheet because there are some calculations specific to Hira checksheets. This is why we have added a separate flag to check if a checksheet is a Hira checksheet or not.
        $is_hira_checksheet = $this->input->post("is_hira_checksheet");
        //Enabling the 'is_ncclose_mandatory' flag prevents users from auditing any subform until all non-conformities (NC) of the main form have been completed."
        $is_ncclose_mandatory = $this->input->post("is_ncclose_mandatory");
        //Is "is_esg_form" a flag used to check whether the form is ESG-based or not? This flag is mostly developed for ESG monitoring related companies like Dabur.
        $is_esg_form = $this->input->post("is_esg_form");
        //Is "is_hide_submit_btn" a flag used to hide the submit button? When this flag is enabled, the submit button will be hidden from the question list audit create screen.
        $is_hide_submit_btn = $this->input->post("is_hide_submit_btn");
        //Is "is_defaultans_accept" a flag used to set the default answer for the question audit create screen? By enabling this flag, all the questions of the checksheet will show the default answer for all questions in the app and web as "NA".
        $is_defaultans_accept = $this->input->post("is_defaultans_accept");
        //is_hide_disabled_subform In the subform list API, there is a condition for disabling a form for users by checking the 'Hide Disabled (Grey) Subform' flag. This flag ensures that disabled forms are not listed in the subform list on the Activity Detail screen in the app.
        $is_hide_disabled_subform = $this->input->post("is_hide_disabled_subform");
        /*The 'is_sequence_wise_audit' parameter is used to audit subforms in a defined sequence from the preview screen of the subforms. When this flag is enabled in the subform list, all subforms except the first one will display as Yellow(Auditable). Once the first one is audited, the second one will be enabled and all others will be disabled.*/
        $is_sequence_wise_audit = $this->input->post("is_sequence_wise_audit");
        //"is_section_show" is a flag used for a dynamic check when users click on the checksheet. When this flag is set to 1, the user will be shown a list of sections. If it is set to 0, the user will be automatically redirected to the first section of the checksheet. This check only works when the "is_section_wise_audit" flag is enabled for the checksheet.
        $is_section_show = $this->input->post("is_section_show");
        $is_allow_multiple_audit = $this->input->post("is_allow_multiple_audit");

        //@kiran@07072023 : Show watermark on image
        $is_watermark = $this->input->post("is_watermark");
        $is_validation_form = $this->input->post("is_validation_form");
        $is_closure_form = $this->input->post("is_closure_form");
        //#vipin@02Jan2024
        $edit_option_disable = $this->input->post("edit_option_disable");
        //Use to check latest model match with given resource id. #vipin@24Jan2024
        $is_soft_interlock = $this->input->post("is_soft_interlock");
        //Use to show total score label in audit form. #vipin@29Jan2024
        $is_total_score = $this->input->post("is_total_score");
        //@kiran@03062026#sectionwisescoredetail - Show section-wise score in audit detail screen
        $is_sectionwise_score_detail = $this->input->post("is_sectionwise_score_detail");
        //Use to show min max and avg in audit form. #vipin@29Jan2024
        $is_min_max_avg = $this->input->post("is_min_max_avg");
        //Used for material,machine,model validation by external api as a hide question. #vipin@12Feb2024
        $is_api_validation = $this->input->post("is_api_validation");
        //Used for secondary form approval. #Maulik@15March2024
        $is_approval_required = $this->input->post("is_approval_required");
        $form_logo_name = $this->input->post("form_logo_name");
        // #M0207@maulik@02072024 - is_audit_clone_feature option added
        $is_audit_clone_feature = $this->input->post("is_audit_clone_feature");
        $is_disable_sno = $this->input->post("is_disable_sno"); // @maulik@20012025 ## disable sno

        //Compare min/max values of radio, Bluetooth, number, and scoring answers with the selected SKU's min/max in infra audit. Prohibit audit submission if SKU limits exceed answer min and max value
        //#vipin@31012024
        $is_min_max_sku = $this->input->post('is_min_max_sku');

        //@kiran@10042024#shifttimecheck
        $is_section_shift_timecheck = $this->input->post("is_section_shift_timecheck");

        //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
        $enable_auto_apply_sku_ranges = $this->input->post("enable_auto_apply_sku_ranges");
        //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API
        $enable_edit_auditing = $this->input->post("enable_edit_auditing");

        //@kiran@14102025#checksheetofflineapi - 393112 - Complete Audit in Local Draft in Mobile App (Offline Mode)
        $is_checksheet_offline = $this->input->post("is_checksheet_offline");
        //@mitesh@06072026#sub_section - Read enable_sub_section toggle from checksheet control form
        $enable_sub_section = $this->input->post("enable_sub_section");

        //@kiran@31122025 - FR - Option to set dynamic information on audit QR code.
        $show_auditqr_dynamicdata = $this->input->post("show_auditqr_dynamicdata");

        //@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
        $enable_conditional_sections = $this->input->post("enable_conditional_sections");

        //@mitesh@21092026#ShowUiNumberInActivity
        $show_ui_number_in_activity = $this->input->post("show_ui_number_in_activity");

        //@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user.
        $allow_main_auditor_secondary_edit = $this->input->post("allow_main_auditor_secondary_edit");
        
        //@mitesh@05052026#PreviewMandatoryFlag
        $is_preview_mandatory = $this->input->post("is_preview_mandatory");

        // @Nilesh@01062026## - watermark for date time and location
        $is_watermark_datetime = $this->input->post("is_watermark_datetime");
        $is_watermark_location = $this->input->post("is_watermark_location");
        // end@Nilesh@01062026##
        // @Nilesh@29052026##-question count flag added
        $is_audit_question_flag_count = $this->input->post("is_audit_question_flag_count");

        //@kiran@28102026#auditQnHide - Secondary form switch for dynamic question hide by main form audit id
        $enable_dynamic_question_hide = $this->input->post("enable_dynamic_question_hide");

        if ($is_enable_deep_link == 'on' && !(empty($android_package) && empty($ios_package) && empty($web_package) && empty($android_screen_package))) {
            $array_up['is_enable_deep_link'] = 1;
            $array_up['android_package'] = $android_package;
            $array_up['android_screen_package'] = $android_screen_package;
            $array_up['ios_package'] = $ios_package;
            $array_up['web_package'] = $web_package;
        } else {
            $array_up['is_enable_deep_link'] = 0;
            $array_up['android_package'] = null;
            $array_up['android_screen_package'] = null;
            $array_up['ios_package'] = null;
            $array_up['web_package'] = null;
        }
        if ($fvf_main_form_id) {
            $array_up['is_checksheet_display_type'] = $is_checksheet_display_type;
            $array_up['is_checksheet_question'] = $is_checksheet_question;
            $array_up['checksheet_masking_name'] = $checksheet_masking_name;
            $array_up['is_section_shift_audit'] = ($is_section_shift_audit == 'on') ? 1 : 0;
            $array_up['is_lastsubmitdate_show'] = ($is_lastsubmitdate_show == 'on') ? 1 : 0;
            $array_up['is_signature'] = ($is_signature == 'on') ? 1 : 0;
            $array_up['is_section_wise_audit'] = ($is_section_wise_audit == 'on') ? 1 : 0;
            $array_up['is_hira_checksheet'] = ($is_hira_checksheet == 'on') ? 1 : 0;
            $array_up['is_ncclose_mandatory'] = ($is_ncclose_mandatory == 'on') ? 1 : 0;
            $array_up['is_esg_form'] = ($is_esg_form == 'on') ? 1 : 0;
            $array_up['is_hide_submit_btn'] = ($is_hide_submit_btn == 'on') ? 1 : 0;
            $array_up['is_defaultans_accept'] = ($is_defaultans_accept == 'on') ? 1 : 0;
            $array_up['is_hide_disabled_subform'] = ($is_hide_disabled_subform == 'on') ? 1 : 0;
            $array_up['is_sequence_wise_audit'] = ($is_sequence_wise_audit == 'on') ? 1 : 0;
            $array_up['is_section_show'] = ($is_section_show == 'on' && $is_section_wise_audit == 'on') ? 1 : 0;
            $array_up['is_allow_multiple_audit'] = ($is_allow_multiple_audit == 'on') ? 1 : 0;
            // #M0207@maulik@02072024 - is_audit_clone_feature option added
            $array_up['is_audit_clone_feature'] = ($is_audit_clone_feature == 'on') ? 1 : 0;
            $array_up['is_disable_sno'] = ($is_disable_sno == 'on') ? 1 : 0; // @maulik@20012025 ## disable sno

            //@kiran@07072023
            $array_up['is_watermark'] = $is_watermark ? 1 : 0;
            $array_up['is_validation_form'] = $is_validation_form ? 1 : 0;
            //@maulik@28112023
            $array_up['is_closure_form'] = $is_closure_form ? 1 : 0;
            //#vipin@02Jan2024
            $array_up['edit_option_disable'] = $edit_option_disable ? 1 : 0;
            //#vipin@24Jan2024
            $array_up['is_soft_interlock'] = $is_soft_interlock ? 1 : 0;

            //#vipin@29Jan2024
            $array_up['is_total_score'] = $is_total_score ? 1 : 0;
            $array_up['is_min_max_avg'] = $is_min_max_avg ? 1 : 0;
            //@kiran@03062026#sectionwisescoredetail
            $array_up['is_sectionwise_score_detail'] = $is_sectionwise_score_detail ? 1 : 0;

            //#vipin@12Feb2024
            $array_up['is_api_validation'] = $is_api_validation ? 1 : 0;

            //#Maulik@15Mar2024
            $array_up['is_approval_required'] = $is_approval_required ? 1 : 0;
            //@kiran@07072023
            $array_up['form_logo'] = $form_logo_name;

            //#vipin@29Mar2024
            $array_up['is_min_max_sku'] = $is_min_max_sku ? 1 : 0;

            //@kiran@10042024#shifttimecheck
            $array_up['is_section_shift_timecheck'] = $is_section_shift_audit == 'on' && $is_section_shift_timecheck == 'on' ? 1 : 0;

            //@kiran@30042025 - 383562 - Min/Max values of a Bluetooth answer type to be auto fetched & displayed while auditing.
            $array_up['enable_auto_apply_sku_ranges'] = $enable_auto_apply_sku_ranges ? 1 : 0;
           
            //@kiran@05052025 - Feature - Repeat Section to work in Audit Editing and allow multiple submission - API
            $array_up['enable_edit_auditing'] = $enable_edit_auditing ? 1 : 0;
            
            //@kiran@31122025 - FR - Option to set dynamic information on audit QR code.
            $array_up['show_auditqr_dynamicdata'] = $show_auditqr_dynamicdata ? 1 : 0;

            //@kiran@20012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
            $array_up['enable_conditional_sections'] = $enable_conditional_sections ? 1 : 0;

            //@mitesh@21092026#ShowUiNumberInActivity
            $array_up['show_ui_number_in_activity'] = $show_ui_number_in_activity ? 1 : 0;

            //@kiran@18022026#allowmainauditorsecondaryedit - Option to edit secondary form answer to the main form audit user by giving special access to the user.
            $array_up['allow_main_auditor_secondary_edit'] = $allow_main_auditor_secondary_edit ? 1 : 0;
            
            //@mitesh@05052026#PreviewMandatoryFlag
            $array_up['is_preview_mandatory'] = $is_preview_mandatory ? 1 : 0;

            $array_up['is_watermark_datetime'] = $is_watermark_datetime ? 1 : 0;
            $array_up['is_watermark_location'] = $is_watermark_location ? 1 : 0;

            //@kiran@16-5-23 Form logo for open url audit
            if ($_FILES['form_logo']['name']) {
                //vipin@19062023
                $valid_img = $this->Sitefunction->uploadFileExtensionValidity($_FILES['form_logo']['name'], 'image');
                if ($valid_img) {
                    $upload_path = "uploads/form_via_form/form_logo/";
                    $array_up['form_logo'] = $this->ImageUpload->file_upload($upload_path, 'form_logo');
                }
            }

            $array_up['is_checksheet_offline'] = $is_checksheet_offline && $array_up['is_section_show'] == 1 ? 1 : 0; //@kiran@14102025#checksheetofflineapi
            //@mitesh@06072026#sub_section - Save only when section-wise audit and section show are both on (same gating as is_checksheet_offline)
            $array_up['enable_sub_section'] = ($enable_sub_section == 'on' && $array_up['is_section_wise_audit'] == 1 && $array_up['is_section_show'] == 1) ? 1 : 0;

            $array_up['is_audit_question_flag_count'] = $is_audit_question_flag_count ? 1 : 0; 
            //@Nilesh@29052026##-question count flag added
            //@kiran@28102026#auditQnHide - Save only for a secondary form. The switch is not posted on a main form.
            if ($this->auditQuestionHideFormIsSecondary($fvf_main_form_id)) {
                $array_up['enable_dynamic_question_hide'] = $enable_dynamic_question_hide ? 1 : 0;
            }

            //update data
            $inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);

            $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        }
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    //@kiran@28102026#auditQnHide - The audit question hide switch is shown only on secondary forms
    private function auditQuestionHideFormIsSecondary($formId)
    {
        $formId = (int) $formId;
        if ($formId < 1) {
            return false;
        }
        $form = $this->db->select('is_secondary')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get()
            ->row();
        return $form && (int) $form->is_secondary === 1;
    }

    public function formViaFormMainImageQuestionAssign()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_form_main_image_question = $this->input->post("fvf_form_main_image_question");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $array_up = array("fvf_form_main_image_question" => $fvf_form_main_image_question);
        $inserted_id = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);
        $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function formExcelGenerate($fvf_main_form_id)
    {
        $array_arg = array("fvf_main_form_id" => $fvf_main_form_id);
        $questions = $this->FormViaFormMainModel->getMainFormFieldsListApi($array_arg);
        if (!$questions) {
            redirect($_SERVER['HTTP_REFERER']);
        }

        $object = new Spreadsheet();
        $object->setActiveSheetIndex(0);

        $table_columns = array("Question Name", "Answer");
        $column = 1; // Start with column index 1 for Excel
        foreach ($table_columns as $field) {
            // Convert the numeric column index to a letter
            $column_letter = Coordinate::stringFromColumnIndex($column);

            // Set the cell value at the appropriate column and row (1 in this case)
            $object->getActiveSheet()->setCellValue($column_letter . '1', $field);

            $column++; // Increment the column index
        }

        $excel_row = 2;
        foreach ($questions as $row) {
            $object->getActiveSheet()->setCellValue(
                Coordinate::stringFromColumnIndex(1) . $excel_row,
                $row->fvf_main_field_name
            );

            // Set value in column B (column index 2) for the current row
            $object->getActiveSheet()->setCellValue(
                Coordinate::stringFromColumnIndex(2) . $excel_row,
                ""
            );
            $excel_row++;
        }

        $object_writer = IOFactory::createWriter($object, 'Excel5');
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="Form Questions.xls"');
        $object_writer->save('php://output');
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

        $mainform = $this->Sitefunction->getIdWiseData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id);
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['fvf_form_main_question'] = $mainform->fvf_form_main_question;

        $data['formfield_list'] = $this->FormViaFormMainModel->formViaFormMainFieldsList(array("fvf_main_form_id" => $fvf_main_form_id));
        $data['formfieldtype_list'] = $this->FormViaFormMainModel->formViaFormFieldTypes();

        $array_arg = array("company_id" => $this->company_id, "global_tag_type" => "question", "id" => $fvf_main_field_id, "fvf_main_form_id" => $fvf_main_form_id);
        $data['globaltag_list'] = $this->FormViaFormMainModel->formviaformMainQuestionTags($array_arg);
        $data['is_resource_question'] = $this->FormViaFormMainModel->checkIsResourceQuestion($fvf_main_form_id, $fvf_main_field_id);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $resource_list = $this->LocationModel->getmapmoduleAllData($this->module_id);
        $data['resource_list'] = $resource_list;

        $company_user_list = $this->CommonConnectionModel->UserList();
        $data['company_user_list'] = $company_user_list;
        $data['material_list'] = $this->MaterialModel->getmapmoduleAllData($this->module_id);

        /* Infra */
        $data['mainform_data'] = $mainform;
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        /* end*/

        $this->load->view('form_via_form/main/form_via_form_main_field_new', $data);
    }

    public function formViaFormMainFieldStoreNew()
    {
        $fvf_main_field_name = $this->input->post("question_name");
        $fvf_main_field_name_edit = $this->input->post("question_name_edit");
        $fvf_main_field_type = $this->input->post("answer_type");
        $fvf_main_field_type_edit = $this->input->post("answer_type_edit");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $global_tag_id = $this->input->post("global_tag_id");
        $is_nc_flag = $this->input->post("is_nc_flag");
        $is_answer_image = $this->input->post("is_answer_image");
        $is_answer_remark = $this->input->post("is_answer_remark");
        $fvf_main_field_options = $this->input->post("answer_option");
        $scoring_min_range = $this->input->post("scoring_min_range");
        $scoring_max_range = $this->input->post("scoring_max_range");
        $scoring_step_range = $this->input->post("scoring_step_range");
        $question_info = $this->input->post('question_info');
        $question_mask = $this->input->post('question_mask');
        $question_nc = $this->input->post('question_nc');
        $image_attachment = $this->input->post('image_attachment');
        $image_attachment_mandatory = $this->input->post('image_attachment_mandatory');
        $is_critical_point_mapping = $this->input->post('is_critical_point_mapping');
        $show_external_view_flag = $this->input->post('show_external_view_flag');
        $is_improvement = $this->input->post('is_improvement');
        $is_rnc = $this->input->post('is_rnc');
        $is_task_completion_image_required = $this->input->post('is_task_completion_image_required');
        $is_dynamic_completion_date = $this->input->post('is_dynamic_completion_date');
        $url = $_SERVER['HTTP_REFERER'];
        //echo '<pre>';print_r($_REQUEST);die();
        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'please complete all fields.');
            $url = "admin/formviaform/main/field/create/" . $fvf_main_form_id;
            redirect($url);
            die();
        }
        //Edit
        foreach ($fvf_main_field_name_edit as $ekey => $evalue) {
            $insert_data = array(
                "fvf_main_field_name" => $evalue,
                "fvf_main_field_type" => !empty($fvf_main_field_type_edit[$ekey]) ? $fvf_main_field_type_edit[$ekey] : "",
                "fvf_main_form_id" => $fvf_main_form_id,
                "is_nc_flag" => !empty($is_nc_flag[$ekey]) ? 1 : 0,
                // "is_critical_point_mapping"=> !empty($is_critical_point_mapping[$ekey]) ? 1 : 0,
                "show_external_view_flag" => !empty($show_external_view_flag[$ekey]) ? 1 : 0,
                "is_improvement" => !empty($is_improvement[$ekey]) ? 1 : 0,
                "is_rnc" => !empty($is_rnc[$ekey]) ? 1 : 0,
                "is_task_completion_image_required" => !empty($is_task_completion_image_required[$ekey]) ? 1 : 0,
                "is_dynamic_completion_date" => !empty($is_dynamic_completion_date[$ekey]) ? 1 : 0,
                "is_answer_image" => !empty($is_answer_image[$ekey]) ? 1 : 0,
                "is_answer_remark" => !empty($is_answer_remark[$ekey]) ? 1 : 0,
                "global_tag_id" => !empty($global_tag_id[$ekey]) ? $global_tag_id[$ekey] : 0,
            );

            $array_arg_check = array("table" => "form_via_form_main_fields", "fieldname" => "fvf_main_field_name", "id" => $evalue, "fieldname2" => "fvf_main_form_id", "id2" => $fvf_main_form_id, "fieldnotequal" => "fvf_main_field_id", "fieldnotid" => $ekey);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if (!empty($fvf_main_field_type_edit[$ekey])) {
                if ($fvf_main_field_type_edit[$ekey] == 'Scoring') {
                    $insert_data['scoring_min_range'] = $scoring_min_range[$ekey];
                    $insert_data['scoring_max_range'] = $scoring_max_range[$ekey];
                    $insert_data['scoring_step_range'] = $scoring_step_range[$ekey];
                }
                if ($fvf_main_field_type_edit[$ekey] == 'Resource') {
                    $insert_data['question_resources'] = implode(',', $_REQUEST['question_resources'][$ekey]);
                }
                if ($fvf_main_field_type_edit[$ekey] == 'Material') {
                    $insert_data['question_material'] = implode(',', $_REQUEST['question_material'][$ekey]);
                }
                if ($fvf_main_field_type_edit[$ekey] == 'User') {
                    $insert_data['question_user'] = implode(',', $_REQUEST['question_user'][$ekey]);
                }
            }
            if ($already != '') {
                $msg = "Name";
                //$this->session->set_flashdata('error', $msg.' is already exits.');
                //redirect($url);
            } else {

                $insert_data['fvf_main_field_info'] = !empty($question_info[$ekey]) ? $question_info[$ekey] : "";
                $insert_data['fvf_main_field_mask_name'] = !empty($question_mask[$ekey]) ? $question_mask[$ekey] : "";
                $insert_data['fvf_main_field_nc_name'] = !empty($question_nc[$ekey]) ? $question_nc[$ekey] : "";
                $insert_data['image_attachment'] = !empty($image_attachment[$ekey]) && $image_attachment[$ekey] == '1' ? $image_attachment[$ekey] : "0";
                $insert_data['image_attachment_mandatory'] = !empty($image_attachment_mandatory[$ekey]) && $image_attachment_mandatory[$ekey] == '1' ? $image_attachment_mandatory[$ekey] : "0";
                $insert_data['is_critical_point_mapping'] = !empty($is_critical_point_mapping[$ekey]) && $is_critical_point_mapping[$ekey] == '1' ? $is_critical_point_mapping[$ekey] : "0";



                if (!empty($_FILES['question_image']['name'][$ekey])) {
                    $_FILES['fvf_main_field_image'] = array(
                        'name' => $_FILES['question_image']['name'][$ekey],
                        'type' => $_FILES['question_image']['type'][$ekey],
                        'tmp_name' => $_FILES['question_image']['tmp_name'][$ekey],
                        'error' => $_FILES['question_image']['error'][$ekey],
                        'size' => $_FILES['question_image']['size'][$ekey]
                    );
                    if ($_FILES['fvf_main_field_image']['name']) {
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_data['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                    }
                    // echo "<pre>";print_r($insert_data);exit();
                }
                $insert_data['updated_at'] = CURRENT_DATETIME;
                $unit_inserted_id = $this->Sitefunction->updateData("form_via_form_main_fields", "fvf_main_field_id", $ekey, $insert_data);
                //$this->session->set_flashdata('success', 'Inserted Successfully.');


                if ($fvf_main_field_type_edit[$ekey] == 'Dropdown' || $fvf_main_field_type_edit[$ekey] == 'Checkbox' || $fvf_main_field_type_edit[$ekey] == 'Radio') {
                    $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id", $ekey);
                    $ans_arr = $fvf_main_field_options[$ekey];
                    foreach ($ans_arr as $edkey => $edvalue) {
                        //echo '<span style="margin-left: 40px;">answer: '. $avalue .'</span></br>';

                        $insert_option = array(
                            "fvf_main_field_option_name" => $edvalue,
                            "fvf_main_field_type" => $fvf_main_field_type_edit[$ekey],
                            "fvf_main_field_id" => $ekey,
                            "created_at" => CURRENT_DATETIME
                        );

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                    }
                }

            }
        }
        //Add
        foreach ($fvf_main_field_name as $key => $value) {
            $insert_data = array(
                "fvf_main_field_name" => $value,
                "fvf_main_field_type" => !empty($fvf_main_field_type[$key]) ? $fvf_main_field_type[$key] : "",
                "fvf_main_form_id" => $fvf_main_form_id,
                "is_nc_flag" => $is_nc_flag[$key] ? 1 : 0,
                "show_external_view_flag" => !empty($show_external_view_flag[$key]) ? 1 : 0,
                "is_improvement" => !empty($is_improvement[$key]) ? 1 : 0,
                "is_rnc" => !empty($is_rnc[$key]) ? 1 : 0,
                "is_task_completion_image_required" => !empty($is_task_completion_image_required[$key]) ? 1 : 0,
                "is_dynamic_completion_date" => !empty($is_dynamic_completion_date[$key]) ? 1 : 0,
                "is_answer_image" => $is_answer_image[$key] ? 1 : 0,
                "is_answer_remark" => !empty($is_answer_remark[$key]) ? 1 : 0,
                "global_tag_id" => $global_tag_id[$key] ? $global_tag_id[$key] : 0,
            );

            $array_arg_check = array("table" => "form_via_form_main_fields", "fieldname" => "fvf_main_field_name", "id" => $value, "fieldname2" => "fvf_main_form_id", "id2" => $fvf_main_form_id, "fieldnotequal" => "fvf_main_field_id", "fieldnotid" => null);
            $already = $this->Sitefunction->checkAlreadyExitsName($array_arg_check);

            if ($fvf_main_field_type[$key] == 'Scoring') {
                $insert_data['scoring_min_range'] = $scoring_min_range[$key];
                $insert_data['scoring_max_range'] = $scoring_max_range[$key];
                $insert_data['scoring_step_range'] = $scoring_step_range[$key];
            }
            if ($fvf_main_field_type[$key] == 'Resource') {
                $insert_data['question_resources'] = implode(',', $_REQUEST['question_resources'][$key]);
            }
            if ($fvf_main_field_type[$key] == 'Material') {
                $insert_data['question_material'] = implode(',', $_REQUEST['question_material'][$key]);
            }
            if ($fvf_main_field_type[$key] == 'User') {
                $insert_data['question_user'] = implode(',', $_REQUEST['question_user'][$key]);
            }

            if ($already != '') {
                $msg = "Name";
                //$this->session->set_flashdata('error', $msg.' is already exits.');
                //redirect($url);
            } else {
                $insert_data['fvf_main_field_info'] = !empty($question_info[$key]) ? $question_info[$key] : "";
                $insert_data['fvf_main_field_mask_name'] = !empty($question_mask[$key]) ? $question_mask[$key] : "";
                $insert_data['fvf_main_field_nc_name'] = !empty($question_nc[$key]) ? $question_nc[$key] : "";
                $insert_data['image_attachment'] = !empty($image_attachment[$key]) && $image_attachment[$key] == '1' ? $image_attachment[$key] : "0";
                $insert_data['image_attachment_mandatory'] = !empty($image_attachment_mandatory[$key]) && $image_attachment_mandatory[$key] == '1' ? $image_attachment_mandatory[$key] : "0";
                $insert_data['is_critical_point_mapping'] = !empty($is_critical_point_mapping[$key]) && $is_critical_point_mapping[$key] == '1' ? $is_critical_point_mapping[$key] : "0";
                if (!empty($_FILES['question_image']['name'][$key])) {
                    $_FILES['fvf_main_field_image'] = array(
                        'name' => $_FILES['question_image']['name'][$key],
                        'type' => $_FILES['question_image']['type'][$key],
                        'tmp_name' => $_FILES['question_image']['tmp_name'][$key],
                        'error' => $_FILES['question_image']['error'][$key],
                        'size' => $_FILES['question_image']['size'][$key]
                    );

                    if ($_FILES['fvf_main_field_image']['name']) {
                        $upload_path = FVF_QUESTION_IMAGE_PATH;
                        $insert_data['fvf_main_field_image'] = $this->ImageUpload->file_upload($upload_path, 'fvf_main_field_image');
                    }
                }

                $insert_data['created_at'] = CURRENT_DATETIME;
                $inserted_id = $this->Sitefunction->insertData("form_via_form_main_fields", $insert_data);
                //$this->session->set_flashdata('success', 'Inserted Successfully.');


                if ($fvf_main_field_type[$key] == 'Dropdown' || $fvf_main_field_type[$key] == 'Checkbox' || $fvf_main_field_type[$key] == 'Radio') {
                    $ans_arr = $fvf_main_field_options[$key];
                    foreach ($ans_arr as $dkey => $dvalue) {
                        //echo '<span style="margin-left: 40px;">answer: '. $avalue .'</span></br>';

                        $insert_option = array(
                            "fvf_main_field_option_name" => $dvalue,
                            "fvf_main_field_type" => $fvf_main_field_type[$key],
                            "fvf_main_field_id" => $inserted_id,
                            "created_at" => CURRENT_DATETIME
                        );

                        $inserted_option = $this->Sitefunction->insertData("form_via_form_main_field_options", $insert_option);
                    }
                }

            }
        }

        $this->session->set_flashdata('success', 'Inserted Successfully.');
        redirect($url);
    }

    public function removeDropdownOption()
    {
        $id = $this->input->post("ans_option_id");
        if ($id) {
            $this->Sitefunction->deleteData("form_via_form_main_field_options", "fvf_main_field_id", $id);
        }
    }
    /** End New Design **/

    public function fvfMainInfraStore()
    {


        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();



        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $is_fvf_main_site = $this->input->post("is_fvf_main_site");
        $fvf_main_sites = $this->input->post("fvf_main_sites");
        $is_fvf_main_plant = $this->input->post("is_fvf_main_plant");
        $fvf_main_plants = $this->input->post("fvf_main_plants");
        $is_fvf_main_area = $this->input->post("is_fvf_main_area");
        $fvf_main_areas = $this->input->post("fvf_main_areas");
        // add line #vipin@05aug2023
        $is_fvf_main_line = $this->input->post("is_fvf_main_line");
        $fvf_main_lines = $this->input->post("fvf_main_lines");

        $fvf_main_resource_question = $this->input->post("fvf_main_resource_question");
        $is_fvf_main_resource = $this->input->post("is_fvf_main_resource");
        $fvf_main_resources = $this->input->post("fvf_main_resources");

        $fvf_main_subresource_question = $this->input->post("fvf_main_subresource_question");
        $is_fvf_main_subresource = $this->input->post("is_fvf_main_subresource");
        $fvf_main_subresources = $this->input->post("fvf_main_subresources");

        $is_fvf_main_proxydate = $this->input->post("is_fvf_main_proxydate");
        // @maulik10072024 - proxy date options for month and date
        $is_enable_proxy = $this->input->post("is_enable_proxy");
        // end@maulik
        $fvf_main_proxydate_question = $this->input->post("fvf_main_proxydate_question");
        //add  is_fvf_main_sku,fvf_main_skus #vipin@27june2023
        $is_fvf_main_sku = $this->input->post("is_fvf_main_sku");
        $fvf_main_skus = $this->input->post("fvf_main_skus");
        //add  fvf_main_sku_question #vipin@21Aug2023
        $fvf_main_sku_question = $this->input->post("fvf_main_sku_question");

        $is_sku_planning = $this->input->post('is_sku_planning');


        if (!$fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Please fill all field.');
            redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
            die();
        }



        $checksheet_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id, "deleted_at" => "0000-00-00 00:00:00"), "is_min_max_avg")[0] ?? "";

        $fvf_main_sites = is_array($fvf_main_sites) ? array_filter($fvf_main_sites) : [];
        $fvf_main_plants = is_array($fvf_main_plants) ? array_filter($fvf_main_plants) : [];
        $fvf_main_areas = is_array($fvf_main_areas) ? array_filter($fvf_main_areas) : [];
        $fvf_main_lines = is_array($fvf_main_lines) ? array_filter($fvf_main_lines) : [];
        $fvf_main_resources = is_array($fvf_main_resources) ? array_filter($fvf_main_resources) : [];
        $fvf_main_subresources = is_array($fvf_main_subresources) ? array_filter($fvf_main_subresources) : [];
        $fvf_main_skus = is_array($fvf_main_skus) ? array_filter($fvf_main_skus) : [];

        $update_check = array(
            "is_fvf_main_site" => $is_fvf_main_site ? 1 : 0,
            "fvf_main_sites" => $fvf_main_sites ? implode(',', $fvf_main_sites) : "",
            "is_fvf_main_plant" => $is_fvf_main_plant ? 1 : 0,
            "fvf_main_plants" => $fvf_main_plants ? implode(',', $fvf_main_plants) : "",
            "is_fvf_main_area" => $is_fvf_main_area ? 1 : 0,
            "fvf_main_areas" => $fvf_main_areas ? implode(',', $fvf_main_areas) : "",
            "is_fvf_main_line" => $is_fvf_main_line ? 1 : 0,
            "fvf_main_lines" => $fvf_main_lines ? implode(',', $fvf_main_lines) : "",
            "fvf_main_resource_question" => $fvf_main_resource_question ? $fvf_main_resource_question : "",
            "is_fvf_main_resource" => $is_fvf_main_resource ? 1 : 0,
            "fvf_main_resources" => $fvf_main_resources ? implode(',', $fvf_main_resources) : "",
            "fvf_main_subresource_question" => $fvf_main_subresource_question ? $fvf_main_subresource_question : "",
            "is_fvf_main_subresource" => $is_fvf_main_subresource ? 1 : 0,
            "fvf_main_subresources" => $fvf_main_subresources ? implode(',', $fvf_main_subresources) : "",
            // "is_fvf_main_proxydate"=>$is_fvf_main_proxydate ? 1 : 0,
            "is_fvf_main_proxydate" => ($is_fvf_main_proxydate == 1) ? $is_enable_proxy : 0, //@maulik@10072024
            "fvf_main_proxydate_question" => $fvf_main_proxydate_question ?? null,
            "is_fvf_main_sku" => $is_fvf_main_sku ? 1 : 0,
            "fvf_main_skus" => $fvf_main_skus ? implode(',', $fvf_main_skus) : "",
            "fvf_main_sku_question" => $fvf_main_sku_question ? $fvf_main_sku_question : "",
            "is_sku_planning" => $is_sku_planning ? 1 : 0
        );


        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        if ($updated) {

            $this->session->set_flashdata('success', 'Updated Successfully.');
        } else {
            $this->session->set_flashdata('error', 'Something went wrong.');
        }
        redirect_back_formviaform('admin/formviaform/main/field/setup-infra', $fvf_main_form_id);
    }

    public function displayResource()
    {
        $value = $this->input->get("value");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $update_check = array("is_display_resource" => $value);
        $updated = $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $update_check);
        //$this->session->set_flashdata('success', 'Updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }

    public function fvfMainInfraView($fvf_main_form_id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        // add is_fvf_main_sku,fvf_main_skus #vipin@27june2023
        // add fvf_main_lines,is_fvf_main_line #vipin@08Aug2023
        $mainform = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $fvf_main_form_id), "fvf_main_form_name,fvf_main_form_id,is_fvf_main_site,is_fvf_main_plant,is_fvf_main_area,fvf_main_sites,fvf_main_plants,fvf_main_areas,fvf_main_lines,is_fvf_main_line,is_fvf_main_resource,fvf_main_resources,fvf_main_resource_question,fvf_main_sku_question,fvf_main_subresource_question,is_fvf_main_subresource,fvf_main_subresources,fvf_main_proxydate_question,is_fvf_main_proxydate,is_fvf_main_sku,fvf_main_skus,is_sku_planning")[0] ?? "";

        /* Infra */
        $data['mainform_data'] = $mainform;
        $data['site_list'] = $this->Sitefunction->getIdWiseDataAllData("sites", "company_id", $this->company_id);
        /* end*/

        /* dynamic label */
        $data['infra_label'] = $this->Sitefunction->infraLabels(array("company_id" => $this->company_id, "label_type" => "infra"));
        /* end */
        /* SKU #vipin@27june2023 */
        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        //$data['sku_list'] = $this->MaterialModel->getAssignedSKUDropdown($array_arg);//@kiran@14052025 - Line commented
        $data['sku_list'] = $this->MaterialModel->getAssignedMaterialsNew($array_arg);//@kiran@13052025 - SKU list status related issue
        // echo '<pre>';
        // print_r($data['sku_list']);
        // die;


        // echo $this->db->last_query();exit();
        /* end */

        $data['fvf_main_form_id'] = $fvf_main_form_id;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){
            $this->load->view('form_via_form/main/new/form_via_form_main_infra_setup_new', $data);
        } else {
            $this->load->view('form_via_form/main/new/form_via_form_main_infra_setup', $data);
        }
    }

    /* Checksheet gallery*/
    public function checksheetGallery($checksheet_id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $checksheet_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $checksheet_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        if (!$checksheet_data) {
            redirect_back_formviaform('admin/formviaform/main/field/sections', $checksheet_id);
        }

        $directory = "uploads/form_via_form/checksheet_gallery/" . $checksheet_id;
        $gallery_images = array();
        foreach (glob($directory . '/*.*') as $file):

            $name_ex = explode("/", $file);
            $file_name = end($name_ex);

            if ($file_name == "index.html"):
                continue;
            endif;

            $gallery_images[] = (object) array("file_url" => site_url() . $file, "file_name" => $file_name, "file_path" => $file);

        endforeach;

        //@bhavesh@01092025 - New design for section questions
        if($this->selected_theme == 2){
            $this->load->view("form_via_form/checksheet_gallery/list_new", ["checksheet_data" => $checksheet_data, "gallery_images" => $gallery_images]);
        } else {
            $this->load->view("form_via_form/checksheet_gallery/list", ["checksheet_data" => $checksheet_data, "gallery_images" => $gallery_images]);
        }
    }

    /* Checksheet control*/
    public function checksheetControl($checksheet_id)
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $checksheet_data = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id" => $checksheet_id, "deleted_at" => "0000-00-00 00:00:00"), "fvf_main_form_id,fvf_main_form_name")[0] ?? "";
        if (!$checksheet_data) {
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $checksheet_id);
        }

        $directory = "uploads/form_via_form/checksheet_gallery/" . $checksheet_id;
        $gallery_images = array();
        foreach (glob($directory . '/*.*') as $file):

            $name_ex = explode("/", $file);
            $file_name = end($name_ex);

            if ($file_name == "index.html"):
                continue;
            endif;

            $gallery_images[] = (object) array("file_url" => site_url() . $file, "file_name" => $file_name, "file_path" => $file);

        endforeach;

        $this->load->view("form_via_form/main/checksheet_control_detail");
    }








    public function checksheetGalleryStore()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        $gallery_images = array_filter(is_array($_FILES['gallery_images']) ? $_FILES['gallery_images'] : []);

        if (!$fvf_main_form_id && count($gallery_images) > 0) {
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect_back_formviaform('admin/formviaform/main/checksheet-gallery', $fvf_main_form_id);
        }

        $upload_path = "uploads/form_via_form/checksheet_gallery/" . $fvf_main_form_id . "/";
        foreach ($gallery_images['name'] as $key => $value) {
            //vipin@19062023
            $valid_img = $this->Sitefunction->uploadFileExtensionValidity($gallery_images['name'][$key], 'image');
            if ($valid_img) {
                $_FILES['gallery_images']['name'] = $gallery_images['name'][$key];
                $_FILES['gallery_images']['type'] = $gallery_images['type'][$key];
                $_FILES['gallery_images']['tmp_name'] = $gallery_images['tmp_name'][$key];
                $_FILES['gallery_images']['error'] = $gallery_images['error'][$key];
                $_FILES['gallery_images']['size'] = $gallery_images['size'][$key];
                $this->ImageUpload->file_upload($upload_path, "gallery_images", $value);
            }
        }

        $this->session->set_flashdata('success', 'Images uploaded to gallery.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-gallery', $fvf_main_form_id);
    }
    public function checksheetGalleryDelete()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $name_url = $this->input->post("name_url");
        if (!$name_url) {
            return;
        }
        if (file_exists($name_url)) {
            unlink($name_url);
        }
        return true;
    }
    /* end */

    /* checksheet tag */
    public function checksheetTagStore()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $global_tag_id = $this->input->post("global_tag_id");
        $universal_tag_id = $this->input->post("universal_tag_id");
        $sap_id = $this->input->post("sap_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!$fvf_main_form_id) {
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }
        $global_tag_id = $global_tag_id ?: NULL; // @maulik@18102024 - add option to deselect global tag id
        $array_up = array(
            "global_tag_id" => $global_tag_id,
            "universal_tag_id"=> $universal_tag_id !== '' ? $universal_tag_id : null,
            "sap_id"=> $sap_id !== '' ? $sap_id : null
        );
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);
        $this->session->set_flashdata('success', 'Checksheet Control Updated Successfully.');
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }
    /* end */



    /* checksheet mpcp flag */
    public function checksheetMpCpInfoStore()
    {

        $is_mpcp_tag_id = $this->input->post("is_mpcp_tag_id");
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        if (!$fvf_main_form_id) {
            redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
        }
        $array_up = array("is_mpcp_tag_id" => $is_mpcp_tag_id ?? NULL);
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_main_form_id, $array_up);
        redirect_back_formviaform('admin/formviaform/main/checksheet-control', $fvf_main_form_id);
    }


    //@kiran@28082025 - Delete form new code
    public function formViaFormMainDelete()
    {
        // Validate CSRF token
        //validateCsrf("custom_csrf_token_view_controls");

        // Validate module access
        $this->UrlAccessModel->validateModuleAccess();

        $id = $this->Sitefunction->decrypt($this->input->post('fvf_main_form_id'));
        if (!$id) {
            redirect_back('admin/formviaform/gui/flow');
        }

        // Fetch form data with specific columns only
        $formdata = $this->Sitefunction->fetchData(
            "form_via_form_main_forms", 
            ["fvf_main_form_id" => $id], 
            "fvf_main_form_id,clone_reference_id,workflow_version,fvf_main_form_name"
        )[0] ?? null;

        if (!$formdata) {
            redirect_back('admin/formviaform/gui/flow');
        }

        $this->db->trans_start(); # Start Transaction

        //@mitesh@20032026#When Delete Verison its linked PQCS should be revert to the previous one
        if($_SERVER['HTTP_HOST'] == HERO_URL)
        {
            $this->db->query("UPDATE form_via_form_main_forms 
                SET pqcs_linked_with = (
                    SELECT t.fvf_main_form_id 
                    FROM (
                        SELECT fvf_main_form_id 
                        FROM form_via_form_main_forms 
                        WHERE clone_reference_id = {$id} 
                        ORDER BY fvf_main_form_id DESC 
                        LIMIT 1
                    ) AS t
                ) 
                WHERE pqcs_linked_with = {$id}
            ");
        }

        # Activity Log
        $logData = [
            "action" => "delete",
            "table_name" => "form_via_form_main_forms",
            "table_id" => $id,
            "log_type" => 'workflow_delete',
            "existing_entry" => null
        ];
        $this->ActivityLogModel->log_activity($logData);

        $deleteUp = ["deleted_at" => CURRENT_DATETIME];
        $delete_time = CURRENT_DATETIME;

        // Handle workflow versioning
        if ($formdata->workflow_version) {
            $this->handleWorkflowVersioning($id, $deleteUp);
        }

        // Update main form and linked forms
        $this->updateForms($id, $deleteUp);

        // Track activity
        $this->MixPanelModal->trackActivity(
            $this->user_id,
            'Admin - Workflow Deleted',
            [
                "Module ID" => $this->module_id,
                "Form Name" => $formdata->fvf_main_form_name,
                "Company ID" => $this->company_id
            ]
        );

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Something went wrong! Please try again');
        } else {
            $this->db->trans_complete();
            $this->deleteWorkflowMainQrFiles($id);
            $this->session->set_flashdata('success', 'Deleted Successfully.');
        }

        redirect(site_url() . "admin/formviaform/gui/flow");
    }
    /** * Handle workflow versioning logic */
    private function handleWorkflowVersioning($id, &$deleteUp)
    {
        // Get latest form data in a single query
        $latestForm = $this->db
            ->select('MAX(fvf_main_form_id) as latest_form, COUNT(fvf_main_form_id) as total_forms')
            ->from('form_via_form_main_forms')
            ->where('clone_reference_id', $id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();

        if ($latestForm->latest_form) {
            // Prepare update data
            $data_up = ["clone_reference_id" => $latestForm->latest_form];

            if ($latestForm->total_forms == 1) {
                $data_up['workflow_version'] = 0;
            }

            // Update all forms with this clone reference
            $this->db
                ->where('clone_reference_id', $id)
                ->where('deleted_at', '0000-00-00 00:00:00') // Only update non-deleted forms
                ->update('form_via_form_main_forms', $data_up);

            // Update the latest form
            $this->db
                ->where('fvf_main_form_id', $latestForm->latest_form)
                ->where('deleted_at', '0000-00-00 00:00:00') // Only update non-deleted forms
                ->update('form_via_form_main_forms', ["clone_reference_id" => 0]);
        }
        
        $deleteUp['workflow_version'] = 0;
        $deleteUp['clone_reference_id'] = 0;
    }
    /*** Update forms with deletion timestamp */
    private function updateForms($id, $deleteUp)
    {
        // Update main form
        $this->db
            ->where('fvf_main_form_id', $id)
            ->update('form_via_form_main_forms', $deleteUp);
        
        // Update linked forms
        $this->db
            ->where('linked_main_form', $id)
            ->update('form_via_form_main_forms', $deleteUp);
    }

    //@mitesh@03112026#workflowQrDelete - Remove the main form QR image after the workflow delete is saved
    private function deleteWorkflowMainQrFiles($formId)
    {
        $formId = (int) $formId;
        if ($formId < 1) {
            return;
        }

        $forms = $this->db
            ->select('fvf_main_form_id, fvf_main_qrcode')
            ->from('form_via_form_main_forms')
            ->group_start()
                ->where('fvf_main_form_id', $formId)
                ->or_where('linked_main_form', $formId)
            ->group_end()
            ->get()
            ->result();

        foreach ($forms as $form) {
            $this->unlinkMainFormQrFile($form->fvf_main_qrcode, (int) $form->fvf_main_form_id);
        }
    }

    //@mitesh@03112026#workflowQrDelete
    private function unlinkMainFormQrFile($storedName, $formId)
    {
        $names = array();
        $storedName = basename((string) $storedName);
        if ($storedName !== '' && preg_match('/^qrcodemain_\d+\.png$/', $storedName) === 1) {
            $names[] = $storedName;
        }
        if ($formId > 0) {
            $names[] = 'qrcodemain_' . $formId . '.png';
        }

        foreach (array_unique($names) as $name) {
            $path = IMAGES_UPLOAD_DISPLAY_PATH . 'form_via_form/qrcodes/' . $name;
            if (is_file($path)) {
                unlink($path);
            }
        }
    }
    //end@kiran@28082025
}

?>