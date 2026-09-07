<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class ChecksheetAuditControllerV2 extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model("ChecksheetAuditModel");
        $this->load->model("CheckOptionQuesModel");
        $this->load->model("ChecksheetWorkflowModel");
        $this->load->model("ChecksheetAuditTaskModel");
        $techfiles = array();
    }

    public function AuditViewNew_get($audit_unique_id)
    {
        $user_id = $this->input->get("user_id");

        if (!$audit_unique_id || !$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $array_arg = array("audit_unique_id" => $audit_unique_id);
        $audit_detail = $this->ChecksheetAuditModel->getCheckAuditDetailNew($array_arg);

        if (count($audit_detail) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $approve_detail = array();

        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets", "checksheet_id", $audit_detail[0]->checksheet_id);

        if ($audit_detail[0]) {
            $approve_status = $audit_detail[0]->approve_status;
            $approve_status_name = "";
            if ($approve_status == "0") {
                $approve_status_name = "Pending";
            } else if ($approve_status == "1") {
                $approve_status_name = "Approved";
            } else if ($approve_status == "2") {
                $approve_status_name = "Rejected";
            }
            $approve_detail['approve_status'] = $approve_status_name;

            $approver_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $audit_detail[0]->approver_id);
            $approver_name = $approver_data ? $approver_data->firstname . " " . $approver_data->lastname : '';
            $approve_detail['approver_name'] = $approver_name;

            $approve_date = $audit_detail[0]->approve_date;
            $approve_detail['approve_date'] = $approve_date != "0000-00-00" ? $approve_date : "";

            $approve_detail['is_apr_rjc_btn'] = 0;
            if ($checksheet_data  && $approve_status == 0 && $checksheet_data->checksheet_approvers && in_array($user_id, explode(',', $checksheet_data->checksheet_approvers))) {
                $approve_detail['is_apr_rjc_btn'] = 1;
            }
        }

        $approve_detail = (object) $approve_detail;

        $audit_detail_data = array();

        foreach ($audit_detail as $key => $value) {
            if ($value->answer_image) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "answer_image/" . $value->answer_image;
                $value->answer_image = file_exists($image_url) ?  site_url() . $image_url : "";
            }
            if ($value->auditor_signature) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "auditor_signature/" . $value->auditor_signature;
                $value->auditor_signature = file_exists($image_url) ?  site_url() . $image_url : "";
            }
            if ($value->task_completion_image) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "task_image/" . $value->task_completion_image;
                $value->task_completion_image = file_exists($image_url) ?  site_url() . $image_url : "";
            }
            $option_audit = $this->CheckOptionQuesModel->getOptionAuditListApi($value->audit_id);
            $value->option_audit = $option_audit;

            $question_data = $this->Sitefunction->getIdWiseData("questions", "question_id", $value->question_id);
            $value->question_name = ($question_data->question_mask) ? $question_data->question_mask : $value->question_name;

            unset($value->approve_status);
            unset($value->approve_date);
            unset($value->approver_id);
            unset($value->question_id);

            $audit_detail_data[] = $value;
        }

        $array_arg = array("audit_unique_id" => $audit_unique_id);
        $audit_tasklist = $this->ChecksheetAuditModel->getCheckAuditTaskDetail($array_arg);

        $audit_taskdetail_data = array();

        foreach ($audit_tasklist as $key => $value) {

            if ($value->task_completion_image) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "task_image/" . $value->task_completion_image;
                $value->task_completion_image = file_exists($image_url) ?  site_url() . $image_url : "";
            }
            if ($value->task_image) {
                $image_url = IMAGES_UPLOAD_DISPLAY_PATH . "task_image/" . $value->task_image;
                $value->task_image = file_exists($image_url) ?  site_url() . $image_url : "";
            }

            $value->task_status_name = "";
            if ($value->task_status == "0") {
                $value->task_status_name = "Pending";
            } else if ($value->task_status == "1") {
                $value->task_status_name = "Submitted";
            } else if ($value->task_status == "2") {
                $value->task_status_name = "Completed";
            }

            $nc_approve_status = $value->nc_approve_status;
            $value->nc_approve_status_name = "";
            if ($nc_approve_status == "0") {
                $value->nc_approve_status_name = "Pending";
            } else if ($nc_approve_status == "1") {
                $value->nc_approve_status_name = "Approved";
            } else if ($nc_approve_status == "2") {
                $value->nc_approve_status_name = "Rejected";
            }

            $task_responsibility_data = $this->CommonConnectionModel->getIdWiseData("users", "user_id", $value->task_responsibility_id);
            $value->task_responsibility_name = $task_responsibility_data != '' ? $task_responsibility_data->firstname . " " . $task_responsibility_data->lastname : 'Not Assigned yet.';
            $value->task_completion_date = $value->task_completion_date == "0000-00-00" ? "" : $value->task_completion_date;
            $value->task_target_date = $value->task_target_date == "0000-00-00" ? "" : $value->task_target_date;

            $value->is_repeated_nc = $value->is_repeated_nc == 0 ? "No" : "Yes";
            $value->is_improvement_point = $value->is_improvement_point == 0 ? "No" : "Yes";

            /* workflow users name */
            if ($value->workflow_type && $value->task_status != 2) {
                if ($value->workflow_type == 1) {
                    $value->task_responsibility_name = $this->ChecksheetWorkflowModel->getChecksheetWorkflowUsers($value->checksheet_id);
                }
                if ($value->workflow_type == 2 && $value->cw_unique_id) {
                    $value->task_responsibility_name = $this->ChecksheetWorkflowModel->getTaskUsersByUniqueId($value->cw_unique_id);
                }
                if ($value->workflow_type == 4) {
                    $value->task_responsibility_name = $this->ChecksheetWorkflowModel->getTaskUsersOfOptionWorkflow($value->ans_option_id);
                }
            }

            $question_data = $this->Sitefunction->getIdWiseData("questions", "question_id", $value->question_id);
            $value->question_name = ($question_data->question_mask) ? $question_data->question_mask : $value->question_name;

            $value->is_task_completion_image_required = $question_data ? $question_data->is_task_completion_image_required : "1";
            $value->is_dynamic_completion_date = $question_data ? $question_data->is_dynamic_completion_date : "0";

            /* end */

            /* Is task*/
            $value->is_task_submit = 0;
            if ($value->task_status != 2) {
                $array_tcheck = array("user_id" => $user_id, "audit_id" => $value->audit_id);
                $value->is_task_submit = $this->ChecksheetAuditTaskModel->checkTaskAssignedToUser($array_tcheck);
            }
            /* end*/

            unset($value->question_id);
            $audit_taskdetail_data[] = $value;
        }

        $array_infra = array("site_id" => $audit_detail[0]->site_id, "plant_id" => $audit_detail[0]->plant_id, "area_id" => $audit_detail[0]->area_id);
        $infra_data = $this->ChecksheetAuditModel->getInfraDataName($array_infra);

        $task_status_name = $this->ChecksheetAuditModel->checkTaskStatusAudit($audit_unique_id);
        $is_approve_tab = !$checksheet_data->checksheet_approvers ? 0 : 1;
        $is_action_tab = !$task_status_name ? 0 : 1;
        $checksheet_name = $checksheet_data ? $checksheet_data->checksheet_name : "";
        $module_id = $checksheet_data ? $checksheet_data->module_id : "";
        $module_type = "audit";
        $is_allow_new_audit = $checksheet_data ? $checksheet_data->is_allow_new_audit : 0;
        $ans_option_color = $this->ChecksheetAuditModel->getAnswerColor($audit_unique_id);
        $is_draft_save = $audit_detail[0]->is_draft_save ? 1 : 0;
        $audited_by = "";
        $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id = '" . $audit_detail[0]->user_id . "'");
        if ($res->num_rows() > 0) {
            $audited_by = $res->row()->name;
        }
        $other_data = (object) array("is_action_tab" => $is_action_tab, "is_approve_tab" => $is_approve_tab, "audit_unique_id" => $audit_unique_id, "checksheet_name" => $checksheet_name, "checksheet_id" => $checksheet_data->checksheet_id, "is_allow_new_audit" => $is_allow_new_audit, "module_id" => $module_id, "module_type" => $module_type, "ans_option_color" => $ans_option_color, "is_draft_save" => $is_draft_save, "audited_by" => $audited_by, "created_at" => $audit_detail[0]->created_at);

        $data = array("audit_detail" => $audit_detail_data, "task_detail" => $audit_taskdetail_data, "approve_detail" => $approve_detail, "infra_data" => $infra_data, "other_data" => $other_data);

        $status = "success";
        $message = "Audit Data listed.";
        $techfiles = $data;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }

    function is_json($string, $return_data = false)
    {
        $data = json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE) ? ($return_data ? $data : TRUE) : FALSE;
    }

    public function approvalListNew_get()
    {
        $user_id = $this->input->get("user_id");
        $module_id = $this->input->get("module_id");

        if (!$user_id) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = !empty($headers['Authorization']) ? $headers['Authorization'] : $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $module_data = $this->Sitefunction->fetchData("modules", array("module_id" => $module_id), "module_type,is_hierarchical_approval,module_id")[0] ?? "";

        /*
        @Kiran@24-4-23 /
        -> This API is used for the approval list throughout the app.
        -> There was an issue with the form approval list, so I changed the code and functions for the "form_via_form" module type.
        */
        if ($module_data && $module_data->module_type == 'form_via_form') {
            /*
            Form via form approval flow:
            -> Area-level flow (based on the selected audit infrastructure area_id, show approval only to users mapped with that area_id).
            -> Form-level flow (list based on users existing in form approver_users).
            */

            $this->load->model('FormViaFormMainModel');

            if ($decodedToken->user_type != 'Approver') {
                $status = "error";
                $message = "No record found";
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $arg = (object) array("user_id" => $user_id, "module_id" => $module_id);
            $listdata = $this->FormViaFormMainModel->fvfApprovalListNew($arg);
            if (!$listdata) {
                $status = "error";
                $message = "No record found";
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $approval_list = array();
            foreach ($listdata as $value):
                $value->id = $value->fvf_main_audit_id;
                $value->checksheet_id = $value->fvf_main_form_id;
                $value->module_type = $module_data->module_type;
                $value->checksheet_name = $value->fvf_main_form_name;
                $value->audit_status_name = "Submitted";
                $value->approve_status_name = "Pending";
                $value->audited_by = $value->user_id;
                $value->approved_by_name = "";
                $auditor_data = $this->Sitefunction->fetchData("users", array("user_id" => $value->user_id), "GROUP_CONCAT(firstname,' ',lastname) as name")[0] ?? "";
                $value->audited_by_name = $auditor_data->name ?? "";
                $approval_list[] = $value;
            endforeach;
        } else {

            $array_arg = array("user_id" => $user_id, "module_id" => $module_id, "area_id" => $decodedToken->department_id, "user_type" => $decodedToken->user_type, "is_hierarchical_approval" => $module_data->is_hierarchical_approval);
            $approval_list = $this->ChecksheetAuditModel->getAuditFVMApprovalList($array_arg);

            if (count($approval_list) == 0) {
                $status = "error";
                $message = "No record found";
                $techfiles = array();
                $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
            }

            $data = array();

            $this->load->model("FormViaFormMainModel");
            $this->load->model("FormViaFormSubModel");

            foreach ($approval_list as $key => $value) {
                $checksheet_id = $value->checksheet_id;
                $value->checksheet_name = "";
                $value->fvf_main_form_name = "";
                $value->fvf_sub_form_id = "";
                if ($value->module_type == "form_via_form") {
                    $res = $this->db->query("SELECT fvf_main_form_name,approver_users FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $checksheet_id . "'");
                    if ($res->num_rows() > 0) {
                        $form_data = $res->row();
                        $value->checksheet_name = $form_data->fvf_main_form_name;
                    }

                    $value->audit_status_name = "Submitted";
                    $value->task_status_name = $this->FormViaFormMainModel->checkTaskStatus($value->id);
                    $value->is_action_tab = $this->FormViaFormMainModel->checkIsNCAudit($value->id);
                    $value->is_approve_tab = (!$form_data->approver_users && !$form_data->fvf_main_areas) ? 0 : 1;

                    $array_arg = array("fvf_main_form_id" => $value->checksheet_id, "fvf_main_audit_id" => $value->id);
                    $value->subform_data = $this->FormViaFormSubModel->getSubFormStatus($array_arg);
                }
                if ($value->module_type == "form_via_form_sub_form") {

                    $value->fvf_sub_form_id = $value->checksheet_id;

                    $res = $this->db->query("SELECT fvf_sub_form_name,fvf_main_form_id,approver_users FROM form_via_form_sub_forms WHERE fvf_sub_form_id = '" . $checksheet_id . "'");
                    if ($res->num_rows() > 0) {

                        $form_data = $res->row();
                        $value->checksheet_name = $form_data->fvf_sub_form_name;
                        $fvf_main_form_id = $form_data->fvf_main_form_id;

                        $res_m = $this->db->query("SELECT fvf_main_form_name FROM form_via_form_main_forms WHERE fvf_main_form_id = '" . $fvf_main_form_id . "'");
                        if ($res_m->num_rows() > 0) {
                            $value->fvf_main_form_name = $res_m->row()->fvf_main_form_name;
                        }

                        $value->audit_status_name = "Submitted";
                        $value->task_status_name = $this->FormViaFormSubModel->checkTaskStatus($value->id);

                        $array_arg_task = array("fvf_sub_audit_id" => $value->id);
                        $task_detail = $this->FormViaFormSubModel->getTaskListApi($array_arg_task);
                        $value->is_action_tab = $task_detail ? 1 : 0;
                        $value->is_approve_tab = $form_data->approver_users ? 1 : 0;
                    }
                }
                if ($value->module_type == "audit") {
                    $res = $this->db->query("SELECT checksheet_name,checksheet_approvers FROM checksheets WHERE checksheet_id = '" . $checksheet_id . "'");
                    if ($res->num_rows() > 0) {
                        $checksheet_data = $res->row();
                        $value->checksheet_name = $checksheet_data->checksheet_name;
                    }
                    $value->audit_status_name = "Submitted";
                    $value->task_status_name = $this->ChecksheetAuditModel->checkTaskStatusAudit($value->id);
                    $value->is_approve_tab = !$checksheet_data->checksheet_approvers ? 0 : 1;
                    $value->is_action_tab = !$value->task_status_name ? 0 : 1;
                }
                $value->approve_status_name = "";
                if ($value->approve_status == "0") {
                    $value->approve_status_name = "Pending";
                }
                if ($value->approve_status == "1") {
                    $value->approve_status_name = "Approved";
                }
                if ($value->approve_status == "2") {
                    $value->approve_status_name = "Rejected";
                }
                $value->audited_by_name = "";
                $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id = '" . $value->audited_by . "'");
                if ($res->num_rows() > 0) {
                    $value->audited_by_name = $res->row()->name;
                }

                $value->approved_by_name = "";
                $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name FROM users WHERE user_id = '" . $value->approver_id . "'");
                if ($res->num_rows() > 0) {
                    $value->approved_by_name = $res->row()->name;
                }

                if ($value->module_type == "form_via_form") {
                    $apr_data = (object) array("approve_status" => $value->approve_status, "approved_at" => $value->approved_at, "approver_id" => $value->approver_id);
                    $arg_f = array("approve_data" => $apr_data, "audit_id" => $value->fvf_main_audit_id, "user_id" => $user_id, "is_hierarchical_approval" => $module_data->is_hierarchical_approval);
                    $approve_data = $this->FormViaFormMainModel->getAuditApprovalData($arg_f);
                    $value->approved_by_name = $approve_data->approver_name ?? $value->approved_by_name;
                    $value->approve_status_name = $approve_data->approve_status ?? $value->approve_status_name;
                }

                $data[] = $value;
            }
        }

        $status = "success";
        $message = "Audit Data listed.";
        $techfiles = $approval_list;
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
    public function approveMultiple_post()
    {
        $user_id = $this->input->post("user_id");
        $approve_status = $this->input->post("approve_status"); //1,2
        $approve_json_array = $this->input->post("approve_json_array");

        if (!$user_id || !$approve_status || !$approve_json_array) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $headers = $this->input->request_headers();
        //09062025@uditprajapati code added for  Authorization and authorization
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (!array_key_exists('Authorization', $headers) || empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);

        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        if (!$this->is_json($approve_json_array)) {
            $status = "error";
            $message = "Wrong Json format.";
            $techfiles = (object) array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        $approve_array = json_decode($approve_json_array);

        if (count($approve_array) == 0) {
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
        }

        foreach ($approve_array as $key => $value) {
            if ($value->module_type == "form_via_form") {
                $audit_approve = array(
                    "approve_status" => $approve_status,
                    "approver_remark" => "",
                    "approver_id" => $user_id,
                    "approved_at" => CURRENT_DATETIME
                );
                $up_res = $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $value->id, $audit_approve);
            }
            if ($value->module_type == "form_via_form_sub_form") {
                $audit_approve = array(
                    "approve_status" => $approve_status,
                    "approver_remark" => "",
                    "approver_id" => $user_id,
                    "approved_at" => CURRENT_DATETIME
                );
                $up_res = $this->Sitefunction->updateData("form_via_form_sub_audits", "fvf_sub_audit_id", $value->id, $audit_approve);
            }
            if ($value->module_type == "audit") {
                $data_update = array(
                    "approve_date" => date("Y-m-d", strtotime(CURRENT_DATETIME)),
                    "approver_id" => $user_id,
                    "approve_status" => $approve_status
                );
                $updated_id = $this->Sitefunction->updateData("checksheet_audits", "audit_unique_id", $value->id, $data_update);

                $noti_arg = array("audit_unique_id" => $value->id, "user_id" => $user_id, "name" => $decodedToken->firstname . " " . $decodedToken->lastname, "approve_status" => $approve_status, "send_notification" => array("audit_approved"));
                $this->NotificationModel->checksheetAuditNotification($noti_arg);
            }
        }

        $status = "success";
        $message = "Submitted Succesfully.";
        $techfiles = (object) array();
        $this->response(array('status' => $status, 'message' => $message, 'Root' => $techfiles), 200);
    }
}
