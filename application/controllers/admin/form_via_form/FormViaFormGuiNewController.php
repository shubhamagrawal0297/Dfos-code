<?php if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class FormViaFormGuiNewController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('FormViaFormMainModel');
        $this->load->model('User');
        $this->load->model('FormViaFormSubModel');
        $this->load->model('LocationModel');
        $this->load->model('MaterialModel');
        $this->load->model('ChecksheetModel');
        $this->load->model('FormViaFormScheduleModel');
        $this->load->library('pagination');
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }

        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
    }

    public function formViaFormGuiFlowNew()
    {
        // @Nilesh@12052025##- get theme type new ui or old ui
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;

        // echo $selected_theme;exit;

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@18022026#userAdminModule
        $isModuleAdmin = $this->User->checkModuleAdmin();
        if(!$isModuleAdmin){
            redirect("admin/web/formviaform/main/formlist", 'refresh');
            die();
        }

        $this->data['currentModuleId'] = $this->module_id;
        $this->data['moduleData'] = $this->Sitefunction->fetchData(
            "modules",
            [
                "company_id" => $this->company_id, #Module  company id should be same as logged user's company id
                "module_type" => "form_via_form", #Module type should be form_via_form
                "module_status" => 0, #Module should be 0
                "deleted_at" => "0000-00-00 00:00:00" #Module shold not be softdeleted
            ],
            "module_id, module_name", #Column to fetch
            "module_name", #Order by column
            "asc" #Order by value
        );
        $this->data['reference_form_id'] = $this->input->get('reference_form_id');
        //@mitesh@16092026#MismatchPqcsViewReport
        $this->data['is_mismatch_pqcs'] = $this->isMismatchPqcsReference($this->data['reference_form_id']) ? 1 : 0;
        /* @Maulik @10062025 show dynamic buttons in workflow screen
        1: NC, 2: Secondary Form, 3: Approval (All), 4: Workflow, 5: Form Audit */
        if ($this->module_id) {
            $this->data['workflow_buttons'] = $this->Sitefunction->fetchData(
                "modules_url",
                "module_id = " . $this->module_id . " AND FIND_IN_SET(4, is_button_location) > 0",
                "",
                "created_at",
                "desc"
            );
        }

        $moduleDepartment = $this->db->query("SELECT module_department FROM modules WHERE module_id = ".$this->module_id)->row();
        $moduleDepartment = $moduleDepartment->module_department;

        $this->data['moduleDepartment'] = $moduleDepartment;
       
        if (isset($selected_theme) && $selected_theme == 2) {
            $this->load->view('form_via_form/gui/form_via_form_flow_new', $this->data);
        } else {
            $this->load->view('form_via_form/gui/form_via_form_flow_old_ui', $this->data);
        }
    }

    //@pravesh @09052024 update Form name value
    public function formViaFormGuiFlowNewFNameUpdate()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $formtable = 'form_via_form_main_forms';
        $form_name_id = $this->input->get("fn_id");
        //$new_form_name = $this->input->get("new_form_name");
        $new_form_name = trim(strip_tags($this->input->get("new_form_name"))); //@gunjan@12082024 - #vaptreport Application Vulnerable to Stored XSS and HTML Injection
        $data = array('fvf_main_form_name' => $new_form_name);
        $fieldname = 'fvf_main_form_id';

        //@gunjan@03102024 - Improvement - Duplicate main form name should not be able to create in same module 
        // Fetch data to check if form name already exists
        $checkFormName = $this->Sitefunction->fetchData(
            "form_via_form_main_forms",
            array(
                "fvf_main_form_name" => $new_form_name,
                "module_id" => $this->module_id,
                "fvf_main_form_id !=" => $form_name_id,//@kiran@17032025
                "deleted_at" => "0000-00-00 00:00:00"  //@gunjan@23102024 - added deleted at flag condition while updating form name in flowy
            ),
            "fvf_main_form_name"
        );

        // Count rows found
        $rowCount = count($checkFormName);

        // If no rows are found, proceed to update the form name
        if ($rowCount == 0) {
            $this->FormViaFormMainModel->updateformnamevalue($fieldname, $form_name_id, $data, $formtable);
            $this->session->set_flashdata('success', "Form name updated successfully");
            return;
        } else {
            $this->session->set_flashdata('error', "The workflow name already exists in the current module");
            return;
        }
        //@end
        //return $this->FormViaFormMainModel->updateformnamevalue($fieldname,$form_name_id,$data,$formtable);  
    }

    //@pravesh @09052024 update remark from module list 
    public function formViaFormGuiFlowNewRemarkUpdate()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $formtable = 'form_via_form_main_forms';
        $form_name_id = $this->input->get("fn_id");
        //$remark = $this->input->get("remark");
        $remark = trim(strip_tags($this->input->get("remark"))); //@gunjan@12082024 - #vaptreport Application Vulnerable to Stored XSS and HTML Injection
        $data = array('clone_remark' => $remark);
        $fieldname = 'fvf_main_form_id';
        return $this->FormViaFormMainModel->updateformnamevalue($fieldname, $form_name_id, $data, $formtable);
    }

    /*@pravesh @09052024 update Sec-Form name value*/
    public function formViaFormGuiFlowNewSecFNameUpdate()
    {

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        $formtable = 'form_via_form_main_forms';
        $form_name_id = $this->input->get("fn_id");
        //$new_form_name = $this->input->get("new_form_name");
        $new_form_name = trim(strip_tags($this->input->get("new_form_name"))); //@gunjan@12082024 - #vaptreport Application Vulnerable to Stored XSS and HTML Injection
        $data = array('fvf_main_form_name' => $new_form_name);
        $fieldname = 'fvf_main_form_id';
        return $this->FormViaFormMainModel->updateformnamevalue($fieldname, $form_name_id, $data, $formtable);
    }

    public function getForms()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $this->data['flag'] = $this->input->get("flag");
        $this->data['sub_forms'] = $this->getSubForms($fvf_main_form_id, 0);
        $this->data['secondary_forms'] = $this->getSecondaryForms($fvf_main_form_id, 0);
        // echo "<pre>";print_r($this->data);exit;
        $this->load->view('form_via_form/gui/form_via_form_sub_form', $this->data);
    }

    public function getFormViaFormGuiFlowNew()
    {
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $rowperpage = $_POST['length']; // Rows display per page
        $columnIndex = $_POST['order'][0]['column']; // Column index
        $columnName = $_POST['columns'][$columnIndex]['data']; // Column name
        $searchValue = $_POST['search']['value']; // Search value

        $sort_order = isset($_POST['sort_order']) ? $_POST['sort_order'] : 'asc';
        $data['fvfflowview'] = $this->input->get("fvfflowview");
        $module_flow_id = $this->input->get('module_flow_id');
        $reference_form_id = $this->input->post('reference_form_id');
        //@mitesh@16092026#MismatchPqcsViewReport
        $isMismatchPqcs = $this->isMismatchPqcsReference($reference_form_id);

        $department = "Select department from users where user_id=".$this->user_id;
        $department = $this->db->query($department)->row();
        $department = isset($department->department)?$department->department:"";

        // Get total records
        $arg_total = [
            "module_id" => $this->module_id,
            "company_id" => $this->company_id,
            "user_id" => $this->user_id,
            "is_total" => 1,
            "user_role" => $this->user_role,
            "department" => $department
        ];
        $totalRecords = $this->FormViaFormMainModel->formViaFormNewMainGuiTypeListNew($arg_total, $sort_order, $reference_form_id);

        // Get main form data
        $arg_main = [
            "company_id" => $this->company_id,
            "module_id" => $this->module_id,
            "is_limit" => 1,
            "searchValue" => $searchValue,
            "rowperpage" => $rowperpage,
            "start" => $start,
            "user_id" => $this->user_id,
            "user_role" => $this->user_role,
            "department" => $department
        ];
        $formList = $this->FormViaFormMainModel->formViaFormNewMainGuiTypeListNew($arg_main, $sort_order, $reference_form_id);
        // Get filtered data
        $arg_main["is_limit"] = 0;
        $arg_main["is_total"] = 1;
        $totalRecordsWithFilter = $this->FormViaFormMainModel->formViaFormNewMainGuiTypeListNew($arg_main, $sort_order, $reference_form_id);


        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter,
            "data" => array(),
        );

        foreach ($formList as $value) {
            // assigned users
            $assignedUsers = $this->User->getUsernamesFromIds($value->assigned_users);

            // approvers users
            $approversUsers = $this->User->getUsernamesFromIds($value->approver_users);

            // is schedules
            //$schedules = $this->getSchedules($value->fvf_main_form_id, 1);//@kiran@23082024-code commented

            // sub forms
            $subForms = $this->getSubForms($value->fvf_main_form_id, 1);

            // secondary forms
            $secondaryForms = $this->getSecondaryForms($value->fvf_main_form_id, 1);

            // @Maulik@17062024 - check if schedule node is connected
            $isScheduleNodeConnected = $this->Sitefunction->fetchData("form_via_form_node_connector", array("left_node_id" => $value->fvf_main_form_id, "nodeName" => 'schedule'));

            // @Nilesh@27102025#qr-code add to show in workflow list 
            $qrName = basename(str_replace('\\', '/', (string) $value->fvf_main_qrcode));
            if ($qrName !== '' && $qrName !== '.' && $qrName !== '..') {
                $qrImage = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/qrcodes/" . $qrName;
                $value->fvf_main_qrcode = file_exists($qrImage) ? site_url() . $qrImage : '';
            } else {
                $value->fvf_main_qrcode = "";
            }
            // end

            $rowData = array(
                "fvf_main_form_id" => $value->fvf_main_form_id,
                "fvf_main_form_name" => $value->fvf_main_form_name,
                "fvf_main_qrcode" => $value->fvf_main_qrcode,
                "fvf_main_type" => $value->fvf_main_type,
                "is_fvfmain_only_access_qrcode" => $value->is_fvfmain_only_access_qrcode,
                "is_schedule_audit_form" => $value->is_schedule_audit_form,
                "cronjob_status" => $value->cronjob_status,
                "assigned_users" => $assignedUsers,
                "approvers_users" => $approversUsers,
                "schedule" => $schedules ?? "",
                "sub_forms" => $subForms,
                "secondary_forms" => $secondaryForms,
                "workflow_approve_status" => $value->workflow_approve_status, //@pravesh@24052024 - For workflow approve status
                "clone_reference_id" => $value->clone_reference_id, //@pravesh@29052024 - For workflow version
                "workflow_version" => $value->workflow_version, //@pravesh@29052024 - For workflow version
                "clone_remark" => $value->clone_remark, //@pravesh@29052024 - For clone remark
                "upload_excel" => true, //@pravesh@12062024 - Upload excel
                "is_schedule_node_connected" => $isScheduleNodeConnected ? true : false, // // @Maulik@17062024 - check if schedule node is connected
                "is_sendtomaster" => $value->is_sendtomaster, // @Maulik@18122024 -##issendtomaster
                "pqcs_linked_with" => $value->pqcs_linked_with //@mitesh@16032026#PQCSLinkage
            );

            //@kiran@23052024#informationForm
            $informationForm = $this->Sitefunction->fetchData("form_via_form_main_forms", array("linked_main_form" => $value->fvf_main_form_id, "is_informationform" => 1), "fvf_main_form_id,fvf_main_form_name,is_section_wise_audit,is_section_show",'fvf_main_form_id','desc')[0] ?? false;
            $checkAudited = $this->Sitefunction->fetchData("form_via_form_main_audits", array("fvf_main_form_id" => $informationForm->fvf_main_form_id, 'deleted_at' => '0000-00-00 00:00:00'), "fvf_main_audit_id,is_draft_save")[0] ?? false; //@mitesh@14042025#DeletePQCSWorkFlow - Added deleted_at flag in where condition
            $info_audit_url = site_url() . "admin/web/formviaform/main/formfields/" . $informationForm->fvf_main_form_id . "?redirect=workflow_list";//New Audit
            $information_audit_status = 0;
            if ($checkAudited->is_draft_save == 1) {//Draft
                $info_audit_url = site_url() . "admin/web/formviaform/main/draft/section/list/" . $informationForm->fvf_main_form_id . "/" . $checkAudited->fvf_main_audit_id . "?is_informationform=1&redirect=pqcs_upload"; //@gunjan@050620252 - rename redirect=workflow_list with redirect=pqcs_upload
            } elseif ($checkAudited) {//Audit Detail
                $info_audit_url = site_url() . "admin/web/formviaform/main/auditedform/list/detail/" . $checkAudited->fvf_main_audit_id . "?is_informationform=1";
                $information_audit_status = 1;
            } elseif (!$checkAudited && $informationForm->is_section_wise_audit == 1) {//Section Audit
                $info_audit_url = site_url() . "admin/web/formviaform/main/section/{$informationForm->fvf_main_form_id}?is_informationform=1&redirect=workflow_list";
            }
            $rowData['information_form_name'] = $informationForm ? $informationForm->fvf_main_form_name : "";
            $rowData['information_audit_status'] = $information_audit_status;
            $rowData['info_audit_url'] = $info_audit_url;
            //End@kiran@23052024

            //@mitesh@16092026#MismatchPqcsViewReport - list-only View Report page (no excel-upload)
            $rowData['is_mismatch_pqcs'] = $isMismatchPqcs ? 1 : 0;
            $rowData['pqcs_view_url'] = '';
            if ($isMismatchPqcs && $information_audit_status === 1) {
                $rowData['pqcs_view_url'] = site_url('admin/formviaform/main/field/mismatch-pqcs-view/' . $value->fvf_main_form_id);
            }

            // @gunjan @100724 - count main form section question
            // $this->db->select("*");
            // $this->db->from('form_via_form_main_sections sec');
            // $this->db->join('form_via_form_main_fields ques', 'ques.fvf_section_id = sec.fvf_section_id');
            // $this->db->where("sec.fvf_main_form_id", $value->fvf_main_form_id);
            // $this->db->where("sec.deleted_at", "0000-00-00 00:00:00");
            // $res = $this->db->get();
            // $rowData['countQuestion'] = $res->num_rows();
            //@kiran@23082024 -Improvement - Workflow listing screen takes too much time to load Heromoto
            $isQnQ = $this->db->query("SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ? AND deleted_at = '0000-00-00 00:00:00' LIMIT 1", array($value->fvf_main_form_id));
            $rowData['countQuestion'] = $isQnQ->num_rows() > 0 ? 1 : 0;
            //end

            $response['data'][] = $rowData;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    //@pravesh@29052024 - For workflow version
    public function workflowVersion($formid, $clone_reference_id)
    {
        echo $formid;
        echo '<br>';
        echo $clone_reference_id;
    }

    function getSchedules($fvfMainFormId, $isCount = null)
    {
        $table_form_via_form_schedules = 'form_via_form_schedules';
        $array_arg = [
            "company_id" => $this->company_id,
            "module_id" => $this->module_id,
            "fvf_main_form_id" => $fvfMainFormId
        ];

        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("fvf_main_form_id", $array_arg['fvf_main_form_id']);

        if ($isCount) {
            // If counting, return the count directly
            return $this->db->count_all_results($table_form_via_form_schedules);
        } else {
            // If not counting, return the schedule list
            return $this->FormViaFormScheduleModel->getScheduleListFvF($array_arg);
        }
    }

    function getSubForms($fvfMainFormId, $isCount = null)
    {
        if ($isCount) {
            $this->db->select("fvf_sub_form_id, fvf_sub_form_name, fvf_sub_form_status");
            $this->db->where("fvf_main_form_id", $fvfMainFormId);
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $result = $this->db->get("form_via_form_sub_forms");
            return $result->num_rows();
        } else {
            return $this->Sitefunction->fetchData(
                "form_via_form_sub_forms",
                [
                    "fvf_main_form_id" => $fvfMainFormId,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_sub_form_id, fvf_sub_form_name, fvf_sub_form_status"
            );
        }
    }

    function getSecondaryForms($fvfMainFormId, $isCount = null)
    {
        if ($isCount) {
            $this->db->where("linked_main_form", $fvfMainFormId);
            $this->db->where("deleted_at", "0000-00-00 00:00:00");
            $this->db->where("is_secondary", 1);
            //@mitesh@25052026#FlowyChanges
            $this->db->order_by("form_sequence", "ASC");
            //end@mitesh@25052026#FlowyChanges
            $this->db->select("fvf_main_form_id, fvf_main_form_name, fvf_main_form_status");
            $result = $this->db->get("form_via_form_main_forms");
            return $result->num_rows();
        } else {
            //@mitesh@25052026#FlowyChanges
            return $this->Sitefunction->fetchData(
                "form_via_form_main_forms",
                [
                    "linked_main_form" => $fvfMainFormId,
                    "is_secondary" => 1,
                    "deleted_at" => "0000-00-00 00:00:00"
                ],
                "fvf_main_form_id, fvf_main_form_name, fvf_main_form_status,assigned_users,approver_users,created_at,form_sequence","form_sequence","ASC"
            );
            //end@mitesh@25052026#FlowyChanges
        }
    }


    public function formViaFormViewControls($fvf_main_form_id)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);

        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['module_id'] = $this->module_id;
        $this->data['reference_form_id'] = $this->input->get('reference_form_id');//@kiran@19062024

        $mainFormDetail = $this->FormViaFormMainModel->formViaFormNewGetMainGuiType(array("module_id" => $this->module_id, "company_id" => $this->company_id, "fvf_main_form_id" => $fvf_main_form_id));
        // echo $this->db->last_query(); die;

        if (empty($mainFormDetail)) {
            //@mitesh@06012026#SecondaryFormCheckSheetStyle
            $mainFormDetail = $this->FormViaFormMainModel->formViaFormNewGetSecondaryFormDetails(array("module_id" => $this->module_id, "company_id" => $this->company_id, "fvf_main_form_id" => $fvf_main_form_id));
        }

        if (!empty($mainFormDetail)) {
            $value = $mainFormDetail[0]; // Access the first item

            $this->data = array_merge($this->data, [
                "fvf_main_form_name" => $value->fvf_main_form_name,
                "fvf_main_qrcode" => $value->fvf_main_qrcode,
                "fvf_main_type" => $value->fvf_main_type,
                "is_fvfmain_only_access_qrcode" => $value->is_fvfmain_only_access_qrcode,
                "is_schedule_audit_form" => $value->is_schedule_audit_form,
                "cronjob_status" => $value->cronjob_status,
                "fvf_main_form_status" => $value->fvf_main_form_status,
                "form_unique_number" => $value->form_unique_number,
                "cronjob_ncremainder_time" => $value->cronjob_ncremainder_time,
                "open_url_status" => $value->open_url_status,
                "openurl_qr_code" => $value->openurl_qr_code,
                "nc_form_open_url" => $value->nc_form_open_url,
                "fvf_main_form_style" => $value->fvf_main_form_style,
                "workflow_approve_status" => $value->workflow_approve_status,
                "is_redirection_url" => $value->is_redirection_url,
                "nc_form_redirect_url" => $value->nc_form_redirect_url,
                "is_allow_share_report" => $value->is_allow_share_report, // @maulik@27012025 ## is_allow_share_report
                "is_secondary" => $value->is_secondary, // @mitesh@06012026#SecondaryFormCheckSheetStyle
                "show_preview_button"=>$value->show_preview_button,
                "show_save_as_draft_button"=>$value->show_save_as_draft_button, // @mitesh@08052026#AuditScreenSettings
                "show_clear_button"=>$value->show_clear_button,// @mitesh@08052026#AuditScreenSettings
                "show_cancel_button"=>$value->show_cancel_button,// @mitesh@08052026#AuditScreenSettings
                "submit_button_label"=>$value->submit_button_label,// @mitesh@08052026#AuditScreenSettings
                "save_as_draft_button_label"=>$value->save_as_draft_button_label,  // @mitesh@08052026#AuditScreenSettings
            ]);
        }

        //@mitesh@30102024
        //$token = generate_csrf_token("custom_csrf_token_view_controls");
        //$this->data['csrf'] = $token;
        $user_data = $this->session->userdata("is_user_logged_in");
        $selected_theme = isset($user_data['selected_theme']) ? $user_data['selected_theme'] : 1;
        if (isset($selected_theme) && $selected_theme == 2) {
            $this->load->view('form_via_form/gui/form_via_form_view_controls', $this->data);
        } else {
            $this->load->view('form_via_form/gui/form_via_form_view_controls_old_ui', $this->data);
        }
    }

    // @Nilesh@20032026## - workflowassignusers
    public function getFormAssignedUsers()
    {
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        
        //@mitesh@30042026#BulkAddRemoveFormUsers
        $is_bulk = $this->input->get("is_bulk");
        $data['is_bulk'] = $is_bulk;
        $bulk_type = $this->input->get("bulk_type");
        $data['bulk_type'] = $bulk_type;
        //end@mitesh@30042026#BulkAddRemoveFormUsers
        
        // Fetch form data
        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms", array("fvf_main_form_id"=>$fvf_main_form_id))[0] ?? "";
        // Convert the assigned_users string to an array of user IDs
        $assignedUserIds = explode(",", $formData->assigned_users);
        // $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        // $userList = $this->User->getUserlistResponsiblity($array_arg);
        // Fetch assigned user details using the array of user IDs
        $assignedUsers = $this->User->getUsernamesFromIds($formData->assigned_users);

        $array_arg = array("company_id" => $this->company_id, "module_id" => $this->module_id);
        $user_list = $this->User->getUserlistResponsiblity($array_arg);
        $data['user_list'] = $user_list;

        $arrayDepartment = $array_arg;
        $arrayDepartment['column'] = "department";
        $user_department = $this->User->getUserDesignationAndDepartment($arrayDepartment);
        $data['user_department'] = $user_department;
        
        $arrayDesignation = $array_arg;
        $arrayDesignation['column'] = "user_designation";
        $user_designation = $this->User->getUserDesignationAndDepartment($arrayDesignation);
        $data['user_designation'] = $user_designation;

        // Pass data to the view
        $data['fvf_main_form_id'] = $fvf_main_form_id;
        $data['assignedUsers'] = $assignedUsers;
        $data['active_users'] = $assignedUserIds;  // Store active user IDs to mark them as selected in the dropdown
        // $data['userList'] = $userList;  // Store active user IDs to mark them as selected in the dropdown

        $this->load->view('form_via_form/gui/form_user_model', $data);
    }

    public function updateAssignedUser()
    {
        $fvf_main_form_id = $this->input->post("fvf_main_form_id");
        
        //@mitesh@30042026#BulkAddRemoveFormUsers
        $is_bulk = $this->input->post("is_bulk");
        $bulk_type = $this->input->post("bulk_type");
        if($is_bulk)
        {
            $formIds = explode(",", $fvf_main_form_id);
            foreach($formIds as $formId)
            {
                $existingUser = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms", array("fvf_main_form_id"=>$formId),"assigned_users");
                $existingUserIds = explode(",", $existingUser->assigned_users);
                if($bulk_type == "bulk_add")
                {
                    $assigned_users_list_arr = array_unique(array_merge($existingUserIds, $this->input->post("assigned_users_list")));
                }
                else
                {
                    $assigned_users_list_arr = array_unique(array_diff($existingUserIds, $this->input->post("assigned_users_list")));
                }
                $this->updateAssignedUserBulk($assigned_users_list_arr,$formId,$bulk_type);
            }
        }
        //end@mitesh@30042026#BulkAddRemoveFormUsers
        else
        {
            $assigned_users_list_arr = $this->input->post("assigned_users_list");
            $this->updateAssignedUserBulk($assigned_users_list_arr,$fvf_main_form_id);
        }
        
        redirect_back('admin/formviaform/gui/flow');
    }

    function updateAssignedUserBulk($assigned_users_list_arr,$fvf_main_form_id,$bulk_type="bulk_add")
    {
        //@mitesh@30042026#BulkAddRemoveFormUsers - $bulk_type added for bulk add and remove users
        if(!empty($assigned_users_list_arr)){
            // $assignedUsers = implode(',', $assigned_users_list_arr); //@mitesh@04052026#BulkAddRemoveMainFormUsers
            $assignedUsers = implode(',', array_filter($assigned_users_list_arr)); //@mitesh@04052026#BulkAddRemoveMainFormUsers
            $update_data = array(
                'assigned_users' => $assignedUsers // This will be the comma-separated user IDs
            );
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,$update_data);
            $this->session->set_flashdata('success', 'User '.($bulk_type == "bulk_add" ? "Added" : "Removed").' Successfully.');
        }else{
            $this->session->set_flashdata('error', 'Please select at least one user for form id : '.$fvf_main_form_id);
        }
    }
    // end

    // @Maulik@18122024 -##issendtomaster
    public function sendToMaster()
    {
        $form_id = $this->input->post('form_id');
        $baseUrl = site_url();
        $user_id = $this->user_id;

        $arg['baseUrl'] = $baseUrl;

        $data["form_id"] = $form_id;
        $data["baseUrl"] = $baseUrl;
        $data["user_id"] = $user_id;
        $data["token"] = $this->generateJWTtoken($arg);
        // echo '<pre>';print_r($data);exit;
        if ($form_id) {
            $url = "https://qa.dfos.co/dfos-master/api/v1/workflow/sendToMaster";
            $api_response = $this->Sitefunction->callAPI("POST", $url, $data, $this->Authorization, "return_status");

            if (isset($api_response->status) && $api_response->status === "success") {
                // Success scenario

                //@mitesh@mixpanel
                $this->MixPanelModal->trackActivity(
                    $this->user_id,
                    'Send To Master',
                    array(
                        "Form Id" => $form_id,
                        "Base URL" => $baseUrl
                    )
                );

                $update_clm = array("is_sendtomaster" => 1);
                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $form_id, $update_clm);
                echo json_encode([
                    'success' => true,
                    'message' => $api_response->message
                ]);
            } else {
                // Error scenario
                echo json_encode([
                    'success' => false,
                    'message' => isset($api_response->message) ? $api_response->message : 'An error occurred'
                ]);
            }
            exit;
        } else {
            echo json_encode([
                'success' => false,
                'message' => "Form id not found"
            ]);
        }
    }

    // @maulik@20122024 ## function to generate token
    public function generateJWTtoken($arg)
    {
        $payload = [
            'iss' => rtrim($arg['baseUrl'], '/'), // Issuer
            'aud' => rtrim($arg['baseUrl'], '/'), // Audience
            'iat' => time(),           // Issued at (current time)
            'exp' => time() + 3600,    // Expiration time (1 hour from now)
            'user_id' => $this->user_id,          // Custom claim: User ID
            'role' => 'admin'          // Custom claim: Role
        ];
        $this->config->load('integrations', true);
        $secretkey = $this->config->item('jwt_hs256_secret', 'integrations');
        $jwt = JWT::encode($payload, $secretkey, 'HS256');
        return $jwt;
    }

    /*mainform qr code pdf generate*/
    public function QRCodePDF()
    {
        $fvf_main_form_ids = $this->input->get("fvf_main_form_ids");
        $off_set = $this->input->get("offset");
        $limit = $this->input->get("limit");
        $sort = $this->input->get('sort');
        $this->data['mainform_qr_list'] = $this->FormViaFormMainModel->get_mainform_qr_data($this->company_id, $this->module_id, $sort, $limit, $off_set, $fvf_main_form_ids);
        // echo "<pre>";print_r($this->data);exit;
        $this->load->view("form_via_form/gui/form_via_form_qr_code", $this->data);
        // $this->load->view("reason_master/model/model_qr_code_pdf",$this->data);
    }
    /*end*/

    //@mitesh@09022026#WorflowVersioning
    public function isPreviousVesrionRejected()
    {
        $form_id = $this->input->get('formId');
        $previous_version_status = $this->FormViaFormMainModel->isPreviousVesrionRejected($form_id);
        echo json_encode(['status'=>$previous_version_status]);

    }

    // @Nilesh@20032026##-secondary-form list view
    public function secondaryFormList($fvf_main_form_id){
        //$this->data['main_form'] = $this->SitefunctionIot->get_data_by_id("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,"fvf_main_form_id,fvf_main_form_name",array(),"","","","row");

        //@kiran@30092026 - [Workflow] Secondary Forms Setting remains accessible for a deleted workflow
        $main_form = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_forms",[
            "fvf_main_form_id" => $fvf_main_form_id,
            "deleted_at" => "0000-00-00 00:00:00"
        ]);
        if(!$main_form){
            $this->session->set_flashdata('error', 'This workflow is not available.');
            redirect(site_url() . 'admin/formviaform/gui/flow');
        }
        $this->data['main_form'] = $main_form;
        //end@kiran@30092026

        $this->data['fvf_main_form_id'] = $fvf_main_form_id;
        $this->data['secondary_forms'] = $this->getSecondaryForms($fvf_main_form_id, 0);
        $this->data['linked_main_form'] = $fvf_main_form_id;
        // echo "<pre>";print_r($this->data);exit;
        $group_id = $this->session->userdata("is_user_logged_in")['group_id'];

        //@mitesh@30042026#BulkAddRemoveFormUsers
        $isEditIconAvailable = $this->UserPersona->getAccessLevelData(array(
            "group_id" => $group_id,
            "screen_slug" => 'workflow_list',
            "access_level_slug" => 'workflow_list_edit'
        ));
        $this->data['isEditIconAvailable'] = $isEditIconAvailable;
        //end@mitesh@30042026#BulkAddRemoveFormUsers
        
        $this->load->view("form_via_form/gui/form_via_form_secondary_form_list", $this->data);
    }

    // @Nilesh@01042026##secondary form name edit
    public function secondaryFormNameUpdate()
    {
        $this->UrlAccessModel->validateModuleAccess();

        $formtable = 'form_via_form_main_forms';
        $form_name_id = $this->input->get("fn_id");
        $linked_main_form = $this->input->get('linked_main_form');
        $new_form_name = trim(strip_tags($this->input->get("new_form_name")));
        if($new_form_name){
            $data = array('fvf_main_form_name' => $new_form_name);
            $fieldname = 'fvf_main_form_id';
            $this->FormViaFormMainModel->updateformnamevalue($fieldname, $form_name_id, $data, $formtable);
            $this->session->set_flashdata('success', "Form name updated successfully");
        }else{
            $this->session->set_flashdata('error', "Secondary Form name is required!");
        }

        return;

        // Fetch data to check if form name already exists
        // $checkFormName = $this->Sitefunction->fetchData(
        //     "form_via_form_main_forms",
        //     array(
        //         "fvf_main_form_name" => $new_form_name,
        //         "module_id" => $this->module_id,
        //         "fvf_main_form_id !=" => $form_name_id,
        //         "linked_main_form" => $linked_main_form,
        //         "deleted_at" => "0000-00-00 00:00:00" 
        //     ),
        //     "fvf_main_form_name"
        // );

        // // Count rows found
        // $rowCount = count($checkFormName);

        // If no rows are found, proceed to update the form name
        // if ($rowCount == 0) {
        //     $this->FormViaFormMainModel->updateformnamevalue($fieldname, $form_name_id, $data, $formtable);
        //     $this->session->set_flashdata('success', "Form name updated successfully");
        //     return;
        // } else {
        //     $this->session->set_flashdata('error', "The workflow name already exists in the current Main Form!");
        //     return;
        // }  
    }
    // end

    //@mitesh@16092026#MismatchPqcsViewReport
    private function isMismatchPqcsReference($reference_form_id)
    {
        $reference_form_id = (int) $reference_form_id;
        if ($reference_form_id <= 0) {
            return false;
        }

        $refForm = $this->db->select('fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $reference_form_id)
            ->get()
            ->row();

        if (!$refForm || empty($refForm->fvf_main_form_name)) {
            return false;
        }

        return strcasecmp(trim($refForm->fvf_main_form_name), 'Mismatch PQCS') === 0;
    }
    //end@mitesh@16092026
}
