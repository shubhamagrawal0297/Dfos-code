<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class NotificationTemplateController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])) {
            redirect("login", 'refresh');
            die();
        }
        $this->load->model('NotificationTemplateModel');
        $this->load->model('NotificationModel');
    }

    public function index($moduleId)
    {
        #New Code
        $data['module_id'] = $moduleId;
        $data['templates'] = $this->Sitefunction->fetchData(
            "email_triggers", #Table
            array( #Where Condition
                "deleted_at" => DELETED_AT_DEFAULT_VAL
            ),
            "id,trigger_name,slug", #SelectFields,
            "id", #OrderByKey
            "asc" #OrderByVal
        );
        $data['active_module'] = 'module_controls';
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        $this->load->view("form_via_form/notification_template/index", $data);
    }

    public function ajaxListData()
    {
        $moduleId = $_POST['module_id'];
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $rowperpage = $_POST['length']; // Rows display per page
        $columnIndex = $_POST['order'][0]['column']; // Column index
        $sortName = $_POST['columns'][$columnIndex]['data']; // Sort name
        $sortValue = $_POST['order'][0]['dir']; // Sort Value
        $searchValue = $_POST['search']['value']; // Search value

        $modelArgs = [
            "module_id" => $moduleId,
            "is_limit" => 1,
            "is_total" => 0,
            "searchValue" => $searchValue,
            "rowperpage" => $rowperpage,
            "start" => $start,
            "sortName" => $sortName,
            "sortValue" => $sortValue
        ];

        $totalRecordsWithFilter = $this->NotificationTemplateModel->getModuleEmailTemplateRules($modelArgs);

        $modelArgs["is_limit"] = 0;
        $modelArgs["is_total"] = 1;
        $totalRecords = $this->NotificationTemplateModel->getModuleEmailTemplateRules($modelArgs);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter ? count($totalRecordsWithFilter) : 0,
            "data" => $totalRecordsWithFilter
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function addNewRule($moduleId, $type)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        if ($type == 'update') {
            $record = $this->Sitefunction->fetchDataSingleRow(
                "module_email_template_rules",
                array(
                    "id" => $moduleId
                ),
                "id,module_id,template_id,checksheet_id,trigger_on_id,rule_name,cc_users,to_users"
            );

            $data['edit_data'] = $record;
            $moduleId = $record->module_id;
        }

        $data['module_id'] = $moduleId;
        $data['module_data'] = $this->Sitefunction->fetchData(
            "modules",
            array(
                "module_id" => $moduleId
            ),
            "module_id,module_name"
        )[0] ?? "";

        $data['templates'] = $this->Sitefunction->fetchData(
            "module_email_templates", #Table
            array( #Where Condition
                "module_id" => $moduleId,
                "deleted_at" => DELETED_AT_DEFAULT_VAL
            ),
            "id,template_name" #SelectFields
        );

        $data['triggers'] = $this->Sitefunction->fetchData(
            "email_triggers", #Table
            array( #Where Condition
                "deleted_at" => DELETED_AT_DEFAULT_VAL
            ),
            "id,trigger_name,slug,show_to_users_field" #SelectFields
        );

        $data['checksheets'] = $this->Sitefunction->fetchData(
            "form_via_form_main_forms", #Table
            array( #Where Condition
                "module_id" => $moduleId,
                "fvf_main_form_name !=" => "",
                "deleted_at" => DELETED_AT_DEFAULT_VAL
            ),
            "fvf_main_form_id,fvf_main_form_name", #SelectFields,
            "created_at", #OrderByKey
            "desc" #OrderByVal
        );

        $arrayArg = array("company_id" => $this->company_id, "module_id" => $moduleId);
        $users = $this->User->getUserlistResponsiblity($arrayArg);
        $data['users'] = $users;
         $data['active_module'] = 'module_controls';
        $this->load->view("form_via_form/notification_template/add_new_rule", $data);
    }

    public function saveNewRule()
    {
        $url = $_SERVER['HTTP_REFERER'];

        $this->session->set_flashdata('formFields', $_POST);

        $this->form_validation->set_rules('module_id', 'Module details', 'required');
        $this->form_validation->set_rules('rule_name', 'Rule name', 'required');
        $this->form_validation->set_rules('template_id', 'Template', 'required');
        $this->form_validation->set_rules('checksheet_id[]', 'Checksheet', 'required');
        $this->form_validation->set_rules('trigger_on_id', 'Trigger', 'required');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('error', $this->form_validation->error_array());
            $i = 0;
            foreach ($this->form_validation->error_array() as $value) {
                if ($i != 0) {
                    continue;
                }
                $this->session->set_flashdata('error', $value);
                $i++;
            }
            redirect($url);
        }

        $id = $this->input->post('id');
        $moduleId = $this->input->post('module_id');
        $ruleName = $this->input->post('rule_name');
        $templateId = $this->input->post('template_id');
        $checksheetId = implode(",", $this->input->post('checksheet_id'));
        $triggerOnId = $this->input->post('trigger_on_id');
        $ccUserId = $this->input->post('cc_user_ids');
        $toUserId = $this->input->post('to_user_ids');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        if (!$moduleId):
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($url);
        endif;

        $filterCondition = array(
            "module_id" => $moduleId,
            "rule_name" => $ruleName,
            "deleted_at" => DELETED_AT_DEFAULT_VAL
        );

        $filterRuleCondition = array(
            "module_id" => $moduleId,
            "template_id" => $templateId,
            "deleted_at" => DELETED_AT_DEFAULT_VAL
        );

        $filterRuleFindInSet = [
            "column" => "checksheet_id",
            "value" => explode(",", $checksheetId)
        ];

        if ($id) {
            $filterCondition['id !='] = $id;
            $filterRuleCondition['id !='] = $id;
        }

        $isTemplateNameExist = $this->Sitefunction->getTableRowCountWithFindInSet("module_email_template_rules", $filterCondition, $filterRuleFindInSet);
        if ($isTemplateNameExist) {
            $this->session->set_flashdata('error', 'Rule name (Per checksheet and per module) must be unique');
            redirect($url);
        }

        $isRuleExist = $this->Sitefunction->getTableRowCountWithFindInSet("module_email_template_rules", $filterRuleCondition, $filterRuleFindInSet);
        if ($isRuleExist) {
            $this->session->set_flashdata('error', 'Rule already created for selected checkseet and template');
            redirect($url);
        }

        $this->session->set_flashdata('formFields', null);

        $insertData = array(
            "module_id" => $moduleId,
            "template_id" => $templateId,
            "checksheet_id" => $checksheetId,
            "trigger_on_id" => $triggerOnId,
            "rule_name" => $ruleName,
            "cc_users" => is_array($ccUserId) ? implode(',', array_filter($ccUserId)) : null,
            "to_users" => is_array($toUserId) ? implode(',', array_filter($toUserId)) : null,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => null
        );

        if ($id):
            $insertData['updated_at'] = CURRENT_DATETIME;
            $this->db->where("id", $id);
            $this->db->update("module_email_template_rules", $insertData);
            $this->session->set_flashdata('success', 'Record updated successfully');
        else:
            $this->db->set($insertData);
            $this->db->insert("module_email_template_rules", $insertData);
            $this->session->set_flashdata('success', 'Record created successfully');
        endif;

        redirect(site_url('admin/formviaform/notification/template/' . $moduleId));
    }

    public function deleteNewRule($recordId)
    {
        $url = $_SERVER['HTTP_REFERER'];
        $record = $this->Sitefunction->fetchDataSingleRow(
            "module_email_template_rules",
            array(
                "id" => $recordId
            ),
            "id,module_id"
        );

        if ($record) {
            #Put some more checks if needed here
            $updateData['deleted_at'] = CURRENT_DATETIME;
            $this->db->where("id", $recordId);
            $this->db->update("module_email_template_rules", $updateData);

            $this->session->set_flashdata('success', 'Record deleted successfully');
            redirect(site_url('admin/formviaform/notification/template/' . $record->module_id));
        } else {
            $this->session->set_flashdata('error', 'No record found');
            redirect($url);
        }
    }

    public function changeRuleStatus($recordId, $status)
    {
        if ($status == 0 || $status == 1) {
            $record = $this->Sitefunction->fetchDataSingleRow("module_email_template_rules", array("id" => $recordId), "id,module_id");
            if ($record) {
                #Put some more checks if needed here
                $updateData['status'] = !$status;
                $this->db->where("id", $recordId);
                $this->db->update("module_email_template_rules", $updateData);

                $response = [
                    'status' => true,
                    'message' => 'Rule #' . $recordId . ' ' . ($status ? 'disabled' : 'enabled') . ' successfully'
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Record not found'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Invalid status'
            ];
        }

        echo json_encode($response);
    }

    public function changePushNotificationStatus($recordId, $status)
    {
        if ($status == 0 || $status == 1) {
            $record = $this->Sitefunction->fetchDataSingleRow("module_email_templates", array("id" => $recordId), "id,module_id");
            if ($record) {
                #Put some more checks if needed here
                $updateData['send_push'] = !$status;
                $this->db->where("id", $recordId);
                $this->db->update("module_email_templates", $updateData);

                $response = [
                    'status' => true,
                    'message' => 'Push notification ' . ($status ? 'disabled' : 'enabled') . ' successfully for Template#' . $recordId . ' '
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Record not found'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Invalid status'
            ];
        }

        echo json_encode($response);
    }

    public function changeAttachmentStatus($recordId, $status)
    {
        if ($status == 0 || $status == 1) {
            $record = $this->Sitefunction->fetchDataSingleRow("module_email_templates", array("id" => $recordId), "id,module_id");
            if ($record) {
                #Put some more checks if needed here
                $updateData['send_attachment'] = !$status;
                $this->db->where("id", $recordId);
                $this->db->update("module_email_templates", $updateData);

                $response = [
                    'status' => true,
                    'message' => 'Send attachment ' . ($status ? 'disabled' : 'enabled') . ' successfully for Template#' . $recordId . ' '
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Record not found'
                ];
            }
        } else {
            $response = [
                'status' => false,
                'message' => 'Invalid status'
            ];
        }

        echo json_encode($response);
    }

    public function manageTemplate($moduleId)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        $data['module_id'] = $moduleId;
        $data['templates'] = $this->templatesArray();
         $data['active_module'] = 'module_controls';
        $this->load->view("form_via_form/notification_template/manage_template", $data);
    }

    public function manageTemplateAjaxList()
    {
        $moduleId = $_POST['module_id'];
        $draw = $_POST['draw'];
        $start = $_POST['start'];
        $rowperpage = $_POST['length']; // Rows display per page
        $columnIndex = $_POST['order'][0]['column']; // Column index
        $sortName = $_POST['columns'][$columnIndex]['data']; // Sort name
        $sortValue = $_POST['order'][0]['dir']; // Sort Value
        $searchValue = $_POST['search']['value']; // Search value

        $modelArgs = [
            "module_id" => $moduleId,
            "is_limit" => 1,
            "is_total" => 0,
            "searchValue" => $searchValue,
            "rowperpage" => $rowperpage,
            "start" => $start,
            "sortName" => $sortName,
            "sortValue" => $sortValue
        ];

        $totalRecordsWithFilter = $this->NotificationTemplateModel->getModuleEmailTemplateList($modelArgs);

        $modelArgs["is_limit"] = 0;
        $modelArgs["is_total"] = 1;
        $totalRecords = $this->NotificationTemplateModel->getModuleEmailTemplateList($modelArgs);

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordsWithFilter ? count($totalRecordsWithFilter) : 0,
            "data" => $totalRecordsWithFilter
        );

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function createNewTemplate($moduleId)
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        $data['dynamicVariables'] = $this->NotificationModel->dynamicEmailVariables();
        $data['module_id'] = $moduleId;
        $data['module_data'] = $this->Sitefunction->fetchDataSingleRow(
            "modules",
            array(
                "module_id" => $moduleId
            ),
            "module_id,module_name"
        ) ?? "";

         $data['active_module'] = 'module_controls';

        $this->load->view("form_via_form/notification_template/create_new_template", $data);
    }

    public function editNewTemplate($recordId)
    {
        $url = $_SERVER['HTTP_REFERER'];
        $record = $this->Sitefunction->fetchDataSingleRow(
            "module_email_templates",
            array(
                "id" => $recordId
            ),
            "id,module_id,template_name,send_push,push_message,mail_subject,mail_content,send_attachment"
        );

        if ($record) {
            $data['edit_data'] = $record;
            $data['dynamicVariables'] = $this->NotificationModel->dynamicEmailVariables();
            $data['module_id'] = $record->module_id;
            $data['module_data'] = $this->Sitefunction->fetchDataSingleRow(
                "modules",
                array(
                    "module_id" => $record->module_id
                ),
                "module_id,module_name"
            ) ?? "";

             $data['active_module'] = 'module_controls';

            $this->load->view("form_via_form/notification_template/create_new_template", $data);
        } else {
            $this->session->set_flashdata('error', 'No record found');
            redirect($url);
        }
    }

    public function saveNewTemplate()
    {
        $url = $_SERVER['HTTP_REFERER'];

        $this->session->set_flashdata('formFields', $_POST);

        $this->form_validation->set_rules('module_id', 'Module Details', 'required');
        $this->form_validation->set_rules('template_name', 'Template Name', 'required');
        $this->form_validation->set_rules('push_message', 'Push notification message', 'required');
        $this->form_validation->set_rules('mail_subject', 'Mail subject', 'required');
        $this->form_validation->set_rules('mail_content', 'Mail content', 'required');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('error', $this->form_validation->error_array());
            $i = 0;
            foreach ($this->form_validation->error_array() as $value) {
                if ($i != 0) {
                    continue;
                }
                $this->session->set_flashdata('error', $value);
                $i++;
            }
            redirect($url);
        }

        $id = $this->input->post('id');
        $moduleId = $this->input->post('module_id');
        $templateName = $this->input->post('template_name');
        $sendPush = $this->input->post('send_push');
        $pushMessage = $this->input->post('push_message');
        $mailSubject = $this->input->post('mail_subject');
        $mailContent = $this->input->post('mail_content');
        $sendAttachment = $this->input->post('send_attachment');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        if (!$moduleId):
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($url);
        endif;

        $filterCondition = array(
            "template_name" => $templateName,
            "module_id" => $moduleId,
            "deleted_at" => DELETED_AT_DEFAULT_VAL
        );

        if ($id) {
            $filterCondition['id !='] = $id;
        }

        $isTemplateNameExist = $this->Sitefunction->getTableRowCount("module_email_templates", $filterCondition);
        if ($isTemplateNameExist) {
            $this->session->set_flashdata('error', 'This template name is already taken! Please try another');
            redirect($url);
        }

        $this->session->set_flashdata('formFields', null);

        $insertData = array(
            "module_id" => $moduleId,
            "template_name" => $templateName,
            "send_push" => $sendPush ? 1 : 0,
            "push_message" => $pushMessage,
            "mail_subject" => $mailSubject,
            "mail_content" => $mailContent,
            "send_attachment" => $sendAttachment ? 1 : 0,
            "created_at" => CURRENT_DATETIME,
            "updated_at" => null
        );

        if ($id):
            $insertData['updated_at'] = CURRENT_DATETIME;
            $this->db->where("id", $id);
            $this->db->update("module_email_templates", $insertData);
            $this->session->set_flashdata('success', 'Record updated successfully');
        else:
            $this->db->set($insertData);
            $this->db->insert("module_email_templates", $insertData);
            $this->session->set_flashdata('success', 'Record created successfully');
        endif;

        redirect($url);
    }

    public function deleteNewTemplate($recordId)
    {
        $url = $_SERVER['HTTP_REFERER'];
        $record = $this->Sitefunction->fetchDataSingleRow(
            "module_email_templates",
            array(
                "id" => $recordId
            ),
            "id,module_id"
        );

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $record->module_id, "is_page" => "module"));

        if ($record) {
            #Check if this template is assigned to any rule

            $filterRuleCondition = array(
                "template_id" => $record->id,
                "deleted_at" => DELETED_AT_DEFAULT_VAL
            );

            $isRuleExist = $this->Sitefunction->fetchDataSingleRow(
                "module_email_template_rules",
                $filterRuleCondition
            );

            if ($isRuleExist) {
                $this->session->set_flashdata('error', 'You cannot delete this template as this template is assiged to Rule(s). Check Rule # ' . $isRuleExist->id . " (" . $isRuleExist->rule_name . ")");
                redirect($url);
            }

            $updateData['deleted_at'] = CURRENT_DATETIME;
            $this->db->where("id", $recordId);
            $this->db->update("module_email_templates", $updateData);

            $this->session->set_flashdata('success', 'Record deleted successfully');
            redirect(site_url('admin/formviaform/notification/template/manage-template/' . $record->module_id));
        } else {
            $this->session->set_flashdata('error', 'No record found');
            redirect($url);
        }
    }

    public function list($moduleId)
    {
        //https://devn.dfos.co/app/admin/formviaform/notification/template/214?template_id=2
        $template_id = $this->input->get('template_id');
        $data['module_id'] = $moduleId;
        $data['module_data'] = $this->Sitefunction->fetchData("modules", array("module_id" => $moduleId), "module_id,module_name")[0] ?? "";
        $data['templates'] = $this->templatesArray();
        $template_id = $template_id ? $template_id : $data['templates'][0]->id;
        $data['template_id'] = $template_id;
        $data['edit_data'] = $this->Sitefunction->fetchData("notify_templates", array("template_id" => $template_id, "module_id" => $moduleId))[0] ?? "";
        $arrayArg = array("company_id" => $this->company_id, "module_id" => $moduleId);
        $users = $this->User->getUserlistResponsiblity($arrayArg);
        $data['users'] = $users;

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        $this->load->view("form_via_form/notification_template/list", $data);
    }

    public function templatesArray()
    {
        $tmtar = array(
            (object)array(
                "id" => 1,
                "name" => "Audit Submission"
            ),
            (object)array(
                "id" => 2,
                "name" => "Audit Task-Raise"
            ),
            (object)array(
                "id" => 3,
                "name" => "Audit Task-Close"
            ),
            (object)array(
                "id" => 4,
                "name" => "Audit Approval"
            ),
            (object)array(
                "id" => 5,
                "name" => "Audit Approved/Rejected"
            ),
            (object)array(
                "id" => 6,
                "name" => "Audit Notify IF Condition"
            )
        );
        return $tmtar;
    }

    public function store()
    {
        $moduleId = $this->input->post('module_id');
        $template_id = $this->input->post('template_id');
        $subject = $this->input->post('subject');
        $content = $this->input->post('message');
        $cc_user_ids = $this->input->post('cc_user_ids');
        $id = $this->input->post('id');

        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess(array("module_id" => $moduleId, "is_page" => "module"));

        if (!$moduleId):
            $this->session->set_flashdata('error', 'Please complete all fields.');
            redirect($_SERVER['HTTP_REFERER']);
        endif;

        $insert_ar = array(
            "module_id" => $moduleId,
            "template_id" => $template_id,
            "subject" => $subject ? $subject : null,
            "content" => $content ? $content : null,
            "cc_user_ids" => is_array($cc_user_ids) ? implode(',', array_filter($cc_user_ids)) : null,
            "created_at" => CURRENT_DATETIME
        );

        if ($id):
            $insert_ar['updated_at'] = CURRENT_DATETIME;
            $this->db->where("id", $id);
            $this->db->update("notify_templates", $insert_ar);
        else:
            $this->db->set($insert_ar);
            $this->db->insert("notify_templates", $insert_ar);
        endif;

        redirect($_SERVER['HTTP_REFERER']);
    }
}
