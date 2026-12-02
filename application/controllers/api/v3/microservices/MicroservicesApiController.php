<?php
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class MicroservicesApiController extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('FormViaFormScheduleModel');
        $this->load->model('FormViaFormMainModel');
        $this->load->model('Sitefunction');
        $this->load->model('v3/BotModel');
        $techfiles = array();
    }

    //@gunjan@20062024-function to create schedule.
    public function scheduleStores_post()
    {
        // Start transaction
        $this->db->trans_begin();

        try {
            $json = file_get_contents('php://input');

            // Decode the JSON data into a PHP array
            $data = json_decode($json, true);

            $fvf_schedule_by = $data['schedule_by'];
            $fvf_main_form_id = $data['FORM_ID'];
            $fvf_schedule_type = '0';
            $fvf_schedule_users = $data['scheduled_User'];
            $fvf_overdue_reminder_users = 0;
            $fvf_schedule_startdate = $data['audit date'];
            //$fvf_schedule_enddate = $data['audit date'];
            $fvf_schedule_enddate = $data['endDate'];
            $fvf_schedule_frequency = $data['Frequency'];
            $fvf_schedule_description = $data['schedule_description'];
            //$fvf_schedule_frequency_days = '1';
            $fvf_schedule_frequency_days = isset($data['fvf_schedule_frequency_days']) ? $data['fvf_schedule_frequency_days'] : '1';
            $fvf_schedule_frequency_daily = '1';
            $company_id = $data['Company_ID'];
            $module_id = $data['Module_id'];
            $is_allow_once = $data['AllowOnce'];
            $is_not_planned = 0;
            $is_overdue_reminder = 0;
            $area_id = 0;
            $plant_id = 0;
            $site_id = 0;
            $shift_id = 0;
            $resource_id = 0;
            $subresource_id = 0;
            $reference_audit_id = $data['reference_audit_id']; //@gunjan@19112024 - added reference_audit_id column to store reference_audit_id
            $schedule_json_data = $data['schedule_json_data']; //@gunjan@28112024 - added schedule_json_data column to store schedule json data

            // @maulik@12082025 - add check to verify form id exists in module and module id exist in company or not
            $module_exists = $this->Sitefunction->fetchData("modules",array("module_id" => $module_id, "company_id" => $company_id, "deleted_at" => '0000-00-00 00:00:00'),"module_id")[0]??[];
            if (!$module_exists) {
                $this->response([
                    'status' => 'error',
                    'message' => 'Module does not exist for the given company or has been deleted.'
                ], 400);
                return;
            }

            $form_exists = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id" => $fvf_main_form_id, "module_id" => $module_id, "deleted_at" => '0000-00-00 00:00:00'),"fvf_main_form_id")[0]??[];
            if (!$form_exists) {
                $this->response([
                    'status' => 'error',
                    'message' => 'Form does not exist for the given module or has been deleted.'
                ], 400);
                return;
            }
            // @maulik@12082025 - schedule end date must be greater then start date
            if (strtotime($fvf_schedule_enddate) < strtotime($fvf_schedule_startdate)) {
                $this->response([
                    'status' => 'error',
                    'message' => 'Schedule end date must be greater then start date.'
                ], 400);
                return;
            }
            // end
            
            $is_schedule = $this->FormViaFormScheduleModel->checkScheduleEnabled($company_id);
            if (!$is_schedule):
                $status = "error";
                $message = "Schedule feature is not enabled for your company.";
                $techfiles = $fvf_schedule_enddate;
            endif;

            $fvf_schedule_startdate = $fvf_schedule_startdate ? date("Y-m-d", strtotime($fvf_schedule_startdate)) : date("Y-m-d");
            $fvf_schedule_enddate = $fvf_schedule_enddate ? date("Y-m-d", strtotime($fvf_schedule_enddate)) : $fvf_schedule_startdate;

            $array_insert = array(
                "fvf_schedule_scheduled_by" => $fvf_schedule_by,
                "module_id" => $module_id,
                "company_id" => $company_id,
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_schedule_type" => $fvf_schedule_type,
                "fvf_schedule_users" => $fvf_schedule_users,
                "fvf_overdue_reminder_users" => $fvf_overdue_reminder_users,
                "fvf_schedule_frequency" => $fvf_schedule_frequency,
                "fvf_schedule_startdate" => $fvf_schedule_startdate,
                "fvf_schedule_enddate" => $fvf_schedule_enddate,
                "fvf_schedule_frequency_days" => $fvf_schedule_frequency_days,
                "is_allow_once" => $is_allow_once ? 1 : 0,
                "is_not_planned" => $is_not_planned ? 1 : 0,
                "is_overdue_reminder" => $is_overdue_reminder ? 1 : 0,
                "site_id" => $site_id ?? null,
                "plant_id" => $plant_id ?? null,
                "area_id" => $area_id ? $area_id : 0,
                "shift_id" => $shift_id ?? 0,
                "resource_id" => $resource_id ? $resource_id : 0,
                "subresource_id" => $subresource_id ? $subresource_id : 0,
                "fvf_schedule_frequency_daily" => $fvf_schedule_frequency_daily ?? 1, //@gunjan@23052025 - Added fvf_schedule_frequency_daily as per json or else it will be 1
                "schedule_description" => $fvf_schedule_description,
                "reference_audit_id" => $reference_audit_id, //@gunjan@19112024 - added reference_audit_id column to store reference_audit_id
                "schedule_json_data" => $schedule_json_data //@gunjan@28112024 - added schedule_json_data column to store schedule json data
            );

            $array_insert['created_at'] = CURRENT_DATETIME;
            $inserted_id = $this->Sitefunction->insertData("form_via_form_schedules", $array_insert);

            if ($fvf_schedule_users):
                $scheduledata = $this->Sitefunction->fetchData("form_via_form_schedules", array("fvf_schedule_id" => $inserted_id))[0] ?? "";
                $date_intervals = $this->FormViaFormScheduleModel->createScheduleIntervals($scheduledata);
            endif;

            if (!$inserted_id) {
                $status = "error";
                $message = "Assign error";
                // Rollback transaction on error
                $this->db->trans_rollback();
                return;
            }
            
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfScheduleCombined($inserted_id, 'application/controllers/api/v3/microservices/MicroservicesApiController.php > createSchedule_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
            
            if ($fvf_schedule_users && $fvf_main_form_id) {
                $array_noti = array("user_id" => $fvf_schedule_by, "schedule_user" => $fvf_schedule_users, "module_id" => $module_id, "fvf_main_form_id" => $fvf_main_form_id, "fvf_schedule_id" => $inserted_id);
                $this->NotificationModel->sendProcessScheduleUserNotification($array_noti);
                $status = "success";
                $message = "Successfully assigned.";
            }
            // Commit transaction if all good
            $this->db->trans_commit();

            //@kiran@07082025 - If schedule is created successfully, then return in response
            $data_return = array("fvf_schedule_id"=>$inserted_id,"fvf_schedule_enddate"=>$fvf_schedule_enddate);

            $this->response(array('status' => $status, 'message' => $message, 'Root' => $data_return), 200);
        } catch (Exception $e) {
            $this->response(array('status' => "error", 'message' => $e->getMessage()), 500);
        }
    }

    //@gunjan@20062024-function to update workflow status on basis of main form id.
    public function workFlowStatus_post()
    {
        $json = file_get_contents('php://input');

        // Decode the JSON data into a PHP array
        $data = json_decode($json, true);

        $fvf_form_id = $data['formId'];
        $workflowStatus = $data['status'];

        if ($fvf_form_id != '' && $workflowStatus != '') {
            $update_workflow = array("workflow_approve_status" => $workflowStatus);
            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $fvf_form_id, $update_workflow);
            $status = "success";
            $message = "Status Updated Sucessfully.";
        } else {
            $status = "error";
            $message = "Something went wrong.Try again later";
        }


        $this->response(array('status' => $status, 'message' => $message), 200);
    }

    //@gunjan@21062024-function to approve audit on basis of audit id.
    public function auditApprove_post()
    {
        $json = file_get_contents('php://input');

        // Decode the JSON data into a PHP array
        $data = json_decode($json, true);

        $fvf_main_audit_id = $data['auditId'];
        $approve_status = $data['approve_status'];
        $approver_id = $data['approver_id'];
        $approved_at = CURRENT_DATETIME;

        if ($fvf_main_audit_id != '' && $approver_id != '' && $approve_status) {
            $updateAuditStatus = array("approve_status" => $approve_status, "approver_id" => $approver_id, "approved_at" => $approved_at);
            $this->Sitefunction->updateData("form_via_form_main_audits", "fvf_main_audit_id", $fvf_main_audit_id, $updateAuditStatus);
            $status = "success";
            $message = "Status Updated Sucessfully.";
        } else {
            $status = "error";
            $message = "Something went wrong.Try again later";
        }


        $this->response(array('status' => $status, 'message' => $message), 200);
    }

    //@gunjan@20062024-function for creating form name on basis of appending audit answers.
    public function formNameAppendBackup_18Sep2024_get()
    {
        $moduleId = $_GET['module_id'];
        $informationNodeForms = $this->db->query("
            SELECT DISTINCT 
                audit.fvf_main_audit_id as auditId
            FROM 
                form_via_form_main_fields AS f 
            JOIN 
                form_via_form_main_audits AS audit 
            ON 
                f.fvf_main_form_id = audit.fvf_main_form_id 
            
            WHERE 
                f.is_information_node_qn = 1 and audit.module_id = ?
        ", array($moduleId))->result();
        if ($informationNodeForms) {
            foreach ($informationNodeForms as $info) {
                //Get main form ID

                $formId = $this->db->query("
                SELECT fvf_main_form_id 
                FROM form_via_form_main_audits WHERE fvf_main_audit_id = ?
                ", array($info->auditId))->result();
                //Get Answers as per audit ID with is_information_node_qn=1
                $answers = $this->db->query("
                SELECT ans.answer, ans.fvf_main_field_name, ans.fvf_main_field_id, ans.fvf_main_audit_id ,f.global_tag_id
                FROM form_via_form_main_audit_answers as ans JOIN form_via_form_main_fields as f on f.fvf_main_field_id = ans.fvf_main_field_id
                WHERE ans.fvf_main_audit_id = ? and f.is_information_node_qn='1'
            ", array($info->auditId))->result();

                $arr = array();
                $concat = "";
                foreach ($answers as $answer) {
                    //if ($answer->global_tag_id == '570' || $answer->global_tag_id == '571') {
                    $concat .= $answer->answer . "-";
                    //}

                }
                // Append $concat to $arr if $concat is not empty
                if (!empty($concat)) {
                    array_push($arr, rtrim($concat, "-")); // Remove trailing "-" before pushing
                }
                // Remove duplicates from $arr
                $arr = array_unique($arr);
                $getModuleName = $this->Sitefunction->fetchData("modules", array("module_id" => $moduleId))[0] ?? "";

                $modName = $getModuleName->module_name;
                $moduleName = substr($modName, 0, 6);
                if ($arr[0] != '') {
                    $formName = 'P-' . $moduleName . '-' . $arr[0] . '<br>';

                    $linkedFormResult = $this->db->query("SELECT linked_main_form FROM form_via_form_main_forms WHERE fvf_main_form_id = ? and is_informationform='1'", array($formId[0]->fvf_main_form_id))->result();
                    $moduleupdate = array("fvf_main_form_name" => $formName);
                    $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $linkedFormResult[0]->linked_main_form, $moduleupdate);
                }
            }
            $status = "Sucess";
            $message = "Form Name Appended Sucessfully";
        } else {
            $status = "Error";
            $message = "Nothing Found!!";
        }

        $this->response(array('status' => $status, 'message' => $message), 200);
    }

    //@gunjan@18092024-function for creating form name on basis of appending audit answers.
    public function formNameAppend_get()
    {
        $moduleId = $_GET['module_id']; //Get module Id

        $formId = isset($_GET['form_id'])?$_GET['form_id']:false; //Get form Id //@mitesh17032026#PQCSLinkage
        //@mitesh@30112026#PqcsConfirmNameTransaction - confirmation passes this; other callers keep the existing path
        $strictComplete = isset($_GET['strict_complete']) && (string) $_GET['strict_complete'] === '1';
        $requestedMainFormId = isset($_GET['form_id']) ? (int) $_GET['form_id'] : 0;

        //@mitesh@30112026#PqcsGenerateNameAlreadyFlagged - flag already 1: success so confirmation can continue
        if ($requestedMainFormId > 0 && $this->mainFormGenerateNameFlagIsSet($requestedMainFormId)) {
            //@mitesh@02122026#PqcsCopyFormName - confirmation only: drop a trailing -Copy before success
            if ($strictComplete) {
                $this->renameMainFormWhenNameEndsWithCopy($requestedMainFormId, $moduleId);
            }
            $this->response(array(
                'status' => 'Success',
                'message' => 'Form Name Appended Sucessfully',
                'gn_api_flg' => 1,
            ), 200);
        }

        $getModuleName = $this->Sitefunction->fetchData("modules", array("module_id" => $moduleId))[0] ?? "";
        $modName = $getModuleName->module_name; //Get module name
        $moduleName = substr($modName, 0, 6); // Get first 6 letter of Module name
        // Get information forms of module

        //@mitesh17032026#PQCSLinkage
        $whereSql = "f.module_id = ? and f.is_informationform='1' ";
        $whereBinds = array($moduleId);
        if($formId)
        {
            $whereSql .= " and f.linked_main_form = ? ";
            $whereBinds[] = $formId;
        }
       
        $informationFormResult = $this->db->query("SELECT f.fvf_main_form_id,f.linked_main_form FROM form_via_form_main_forms as f 
        Join form_via_form_main_audits as a on f.fvf_main_form_id = a.fvf_main_form_id  WHERE  $whereSql   
        and f.gn_api_flg = '0' ", $whereBinds)->result(); //@gunjan@24022025 - add gn_api_flg column to fetch only those forms gn_api_flg is 0
        
        if ($informationFormResult) {
            $form_ids = array_column($informationFormResult, "fvf_main_form_id"); //Get form id in array
            if ($form_ids) {
                //Query to get answers of information node audit and is_info_node_qn flag enabled : concat function of mysql used here to get is_info_node_qn=1 answers
                $FormResult = $this->informationNodeFormNames($form_ids, '_');
                $repeatName = 0;
                $strictFailed = false;
                if ($strictComplete) {
                    $this->db->trans_begin();
                }
                foreach ($informationFormResult as $info) {

                    $formId = $info->fvf_main_form_id;
                    $answerData = array_reduce($FormResult, function ($carry, $item) use ($formId) {
                        if ($item->fvf_main_form_id == $formId) {
                            $carry = $item;
                        }
                        return $carry;
                    });

                    $nameApplied = false;
                    if ($answerData && $answerData->new_form_name) {
                        //Concate audit answsers with module first 6 letters and with static P letter in statrting.
                        $formName = 'P_' . $moduleName . '_' . $answerData->new_form_name; //@mitesh@18032026#PQCSLinkage

                        //@gunjan@18122024 - Remove special characters from $formName
                        //@mitesh@17092026#FormNameAppendKeepAllChars - allow all special chars; only collapse 2+ spaces to one
                        $formName = preg_replace('/ {2,}/', ' ', $formName);
                        //@mitesh@02122026#PqcsCopyFormName - confirmation only: store a generated name without a trailing -Copy
                        if ($strictComplete) {
                            $formName = $this->availableMainFormNameWithoutCopy($moduleId, $formName, (int) $info->linked_main_form);
                        }

                        //@gunjan@03102024 - Improvement - Duplicate main form name should not be able to create in same module 
                        // Fetch data to check if form name already exists
                        $checkFormName = $this->Sitefunction->fetchData(
                            "form_via_form_main_forms",
                            array(
                                "fvf_main_form_name" => $formName,
                                "clone_reference_id" => 0,//@mitesh@17032026#PQCSLinkage - It should not check for clonned form 
                                "module_id" => $moduleId,
                                "deleted_at" => "0000-00-00 00:00:00"
                            ), //@gunjan@23102024 - added deleted at flag condition while updating form name in flowy
                            "fvf_main_form_name"
                        );

                        // Count rows found
                        $rowCount = count($checkFormName);

                        // If no rows are found, proceed to update the form name
                        if ($rowCount == 0) {
                            // Updated linked form name with created new form name
                            $moduleupdate = array(
                                "fvf_main_form_name" => $formName,
                                "gn_api_flg" => 1
                            ); //@gunjan@24022025 - add gn_api_flg=1 when forms names are appended sucessfully
                            $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $info->linked_main_form, $moduleupdate);
                            $nameApplied = true;

                        } else if ($strictComplete && $this->assignNameFlagWhenNameAlreadyOnForm($moduleId, $formName, $info->linked_main_form)) {
                            //@mitesh@30112026#PqcsConfirmNameTransaction - same form already has this name; set the flag only
                            $nameApplied = true;
                        } else if ($strictComplete && $this->renameMainFormWhenNameEndsWithCopy((int) $info->linked_main_form, $moduleId)) {
                            //@mitesh@02122026#PqcsCopyFormName - confirmation only: copied name already exists, so use the next _1/_2 name
                            $nameApplied = true;
                        } else {
                            $repeatName++;
                        }
                    }
                    if ($strictComplete && !$nameApplied) {
                        $strictFailed = true;
                    }
                }

                if ($strictComplete && ($strictFailed || !$this->mainFormGenerateNameFlagIsSet($requestedMainFormId))) {
                    $this->abortStrictGenerateName($this->strictGenerateNameFailureMessage($repeatName > 0));
                }

                //@gunjan@11012026 - added condition to update PQCS processed secondary forms
                
                // RE-FETCH with updated names - this ensures we always get the latest data
                $informationFormResult = $this->db->query("SELECT f.fvf_main_form_id, f.fvf_main_form_name 
                    FROM form_via_form_main_forms as f 
                    WHERE f.module_id = ? 
                    AND is_pqcs_processed = 1", array($moduleId))->result(); 

                // Only process if we have results
                if ($informationFormResult && !empty($informationFormResult)) {
                    // Create a lookup array: form_id => form_name (now with UPDATED names)
                    $form_names_lookup = [];
                    foreach ($informationFormResult as $form) {
                        $form_names_lookup[$form->fvf_main_form_id] = $form->fvf_main_form_name;
                    }
                    
                    $form_ids = array_column($informationFormResult, "fvf_main_form_id");
                    
                    if (!empty($form_ids)) {
                        foreach ($form_ids as $single_form_id) {
                            // Get parent form name from lookup array (this will be the UPDATED name)
                            $parent_form_name = $form_names_lookup[$single_form_id];
                            
                            $getLinkedForm = $this->db->query("SELECT f.fvf_main_form_id, f.fvf_main_form_name 
                                FROM form_via_form_main_forms as f 
                                WHERE f.parent_form_id = ? 
                                AND deleted_at='0000-00-00 00:00:00'", array($single_form_id))->result(); 
                            
                            if ($getLinkedForm && !empty($getLinkedForm)) {
                            foreach($getLinkedForm as $getLinkedFormData) {
                                $linkedFormName = $getLinkedFormData->fvf_main_form_name;
                                $linkedFormId = $getLinkedFormData->fvf_main_form_id;
                                
                                // Define the prefixes to check for (case-insensitive)
                                $prefixes = ['CTP', 'CTQ', 'Tier II Supplier', 'P'];
                                
                                $matchedPrefix = null;
                                
                                // Check which prefix exists in the linked form name (case-insensitive)
                                foreach ($prefixes as $prefix) {
                                    // Remove spaces for comparison and check if it starts with the prefix
                                    $cleanLinkedName = preg_replace('/\s+/', ' ', trim($linkedFormName));
                                    $cleanPrefix = preg_replace('/\s+/', ' ', trim($prefix));
                                    
                                    // Check if it starts with the prefix (case-insensitive)
                                    if (stripos($cleanLinkedName, $cleanPrefix) === 0) {
                                        $matchedPrefix = $prefix; // Store original case
                                        break;
                                    }
                                }
                                
                                if ($matchedPrefix) {
                                    // Create new name: Prefix - Parent Form Name
                                    $updatedLinkedFormName = $matchedPrefix . ' - ' . $parent_form_name;
                                    
                                    // Check if the name is actually different
                                    if ($linkedFormName !== $updatedLinkedFormName) {
                                        $moduleupdate = array(
                                            "fvf_main_form_name" => $updatedLinkedFormName
                                        ); 
                                        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $linkedFormId, $moduleupdate);
                                    }
                                }
                            }
                            }
                        }
                    }
                }
                //@end

                if ($strictComplete) {
                    if ($this->db->trans_status() === false || !$this->mainFormGenerateNameFlagIsSet($requestedMainFormId)) {
                        $this->abortStrictGenerateName('Generate name could not be completed. PQCS confirmation was not saved.');
                    }
                    $this->db->trans_commit();
                }
                            
                //echo 'rr==>'.$repeatName;
                if ($repeatName > 0) {
                    $showMessage = "Some form name are appended sucessfully and some are not updated as duplicate form names are not allowed";
                } else {
                    $showMessage = "Form Name Appended Sucessfully";
                }
                $status = "Success";
                $message = $showMessage;
                $this->response(array('status' => $status, 'message' => $message), 200);
                die;
                //@end
            }

            $status = "Error";
            $message = "No Result Found!!";
            $this->response(array('status' => $status, 'message' => $message), 200);
            die;
        } else {
            
            $status = "Error";
            $message = "Nothing Found!!";
            $this->response(array('status' => $status, 'message' => $message), 200);
            die;
        
        }
    }

    //@gunjan@02072024-function to update secondary form status in form_via_form_ifblock_status table on basis of form id and audit_id.
    public function secondaryAuditable_post()
    {
        $json = file_get_contents('php://input');

        // Decode the JSON data into a PHP array
        $data = json_decode($json, true);

        $linked_mainaudit_id = $data['linked_mainaudit_id'];
        $fvf_form_id = $data['formId'];
        $userId = $data['user_ids'];

        // @kiran@13052025 - Replace nc_secondary_users with conditional bot user in form_via_form_main_audit_answers for Hero NPD CAPA form
        // Note: The $userId here refers to the main form auditor
        $is_npd_ncclosure = $data['is_npd_ncclosure'];
        $nc_id = $data['nc_id'];
        //end@kiran

        if ($fvf_form_id != '' && $userId != '' && $linked_mainaudit_id != '') {
            $query = "UPDATE form_via_form_ifblock_status 
            SET ifblock_users = ? 
            WHERE audit_id = ? AND form_id = ?";

            $this->db->query($query, array($userId, $linked_mainaudit_id, $fvf_form_id));

            if ($this->db->affected_rows() > 0) {

                // @kiran@13052025 - Replace nc_secondary_users with conditional bot user in form_via_form_main_audit_answers for Hero NPD CAPA form
                // Note: The $userId here refers to the main form auditor
                if ($is_npd_ncclosure == 1 && $nc_id) {
                    $this->db->where('fvf_main_ans_id', $nc_id);
                    $this->db->update('form_via_form_main_audit_answers', array('nc_secondary_users' => $userId));

                    $auditIdQueue = $this->Sitefunction->getAuditId($nc_id);
                    if($auditIdQueue)
                    {
                        //@mitesh@16122025#ProcessQueueForFvfCombined
                        $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/microservices/MicroservicesApiController.php > secondaryAuditable_post');
                        //end@mitesh@16122025#ProcessQueueForFvfCombined
                    }
                }
                //end@kiran

                $status = "success";
                $message = "Users Updated Successfully.";
            } else {
                $status = "error";
                $message = "Update failed. No matching record found or data is unchanged.";
            }
        } else {
            $status = "error";
            $message = "Kindly fill all details.";
        }


        $this->response(array('status' => $status, 'message' => $message), 200);
    }


    //@gunjan@24082024-function to update tag_serial_id on basis of audit id.
    public function updateTagSerialID_post()
    {
        $result = [];
        $code = 200; //success

        try {

            $audit_id = $this->input->post("audit_id"); // Audit Id
            $tag_serial_id = $this->input->post("tag_serial_id"); // Tag Serial Id

            if ($audit_id != '' && $tag_serial_id != '') {

                //$areaName= $con->query("update form_via_form_main_audits set tag_serial_id='".$tag_serial_id."' where fvf_main_audit_id = $audit_id ");
                $query = "UPDATE form_via_form_main_audits 
                SET tag_serial_id = ? 
                WHERE fvf_main_audit_id = ?";

                $this->db->query($query, array($tag_serial_id, $audit_id));
                $response = [
                    'status' => 'success',
                    'message' => "Data updated sucessfully",

                ];

                http_response_code(200); //success
                echo json_encode($response);
                die;
            } else {
                $response = [
                    'status' => 'error',
                    'message' => "Invalid Parameter",
                    'data' => ['records' => []]
                ];
                http_response_code(400); //Method not allowed
                echo json_encode($response);
                die;
            }
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            http_response_code(400); //error
            echo json_encode($response);
            die;
        }
    }


    //@gunjan@27012025-function for creating NPD form name on basis of appending audit answers.
    public function formNameAppendNpd_get()
    {
        try {

            $param_req = ['module_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            // $decodedToken = $this->authorizationcheck->checkAuthorization(); 
            // if (!$decodedToken):
            //     $response = [
            //         'status' => 'invalid',
            //         'message' => SESSION_EXPIRE_MSG
            //     ];
            //     $this->response($response, 403);
            // endif;


            $moduleId = $_GET['module_id']; //Get module Id
            $getModuleName = $this->Sitefunction->fetchData("modules", array("module_id" => $moduleId))[0] ?? "";
            $modName = $getModuleName->module_name; //Get module name

            $moduleName = substr($modName, 0, 6); // Get first 6 letter of Module name

            // Get information forms of module
            $informationFormResult = $this->db->query("SELECT f.fvf_main_form_id,f.linked_main_form FROM form_via_form_main_forms as f 
            Join form_via_form_main_audits as a on f.fvf_main_form_id = a.fvf_main_form_id  WHERE f.module_id = ? and f.is_informationform='1'
            and f.gn_api_flg = '0' ", array($moduleId))->result(); //@gunjan@24022025 - add gn_api_flg column to fetch only those forms gn_api_flg is 0
            if ($informationFormResult) {
                $form_ids = array_column($informationFormResult, "fvf_main_form_id"); //Get form id in array
                if ($form_ids) {
                    //Query to get answers of information node audit and is_info_node_qn flag enabled : concat function of mysql used here to get is_info_node_qn=1 answers
                    $FormResult = $this->informationNodeFormNames($form_ids, '-');
                    $repeatName = 0;
                    foreach ($informationFormResult as $info) {

                        $formId = $info->fvf_main_form_id;
                        $answerData = array_reduce($FormResult, function ($carry, $item) use ($formId) {
                            if ($item->fvf_main_form_id == $formId) {
                                $carry = $item;
                            }
                            return $carry;
                        });

                        //@mitesh@07042026 - if answerData is not set then continue
                        if (!$answerData || !isset($answerData->new_form_name)) {
                            continue;
                        }

                        // Step 1: Split the string into parts using the hyphen as delimiter
                        $parts = explode("-", $answerData->new_form_name);

                        // Step 2: Rearrange parts by moving the last part (L30) to the front
                        $l30 = array_pop($parts); // Removes and stores the last part (L30)
                        array_unshift($parts, $l30); // Adds L30 to the front

                        // Step 3: Join the parts back into a string
                        $reorderedFormName = implode("-", $parts);

                        //if($answerData->new_form_name)
                        if ($reorderedFormName) {
                            //Concate audit answsers with module first 6 letters and with static P letter in statrting.
                            $formName = 'N-' . $moduleName . '-QAV-L45-' . $reorderedFormName;

                            //@gunjan@18122024 - Remove special characters from $formName
                            $formName = preg_replace('/[^A-Za-z0-9\-]/', '', $formName); // Keeps letters, numbers, and dashes

                            //@gunjan@03102024 - Improvement - Duplicate main form name should not be able to create in same module 
                            // Fetch data to check if form name already exists
                            $checkFormName = $this->Sitefunction->fetchData(
                                "form_via_form_main_forms",
                                array("fvf_main_form_name" => $formName, "module_id" => $moduleId, "deleted_at" => "0000-00-00 00:00:00"), //@gunjan@23102024 - added deleted at flag condition while updating form name in flowy
                                "fvf_main_form_name"
                            );

                            // Count rows found
                            $rowCount = count($checkFormName);

                            // If no rows are found, proceed to update the form name
                            if ($rowCount == 0) {
                                // Updated linked form name with created new form name
                                $moduleupdate = array(
                                    "fvf_main_form_name" => $formName,
                                    "gn_api_flg" => 1
                                ); //@gunjan@24022025 - add gn_api_flg=1 when forms names are appended sucessfully
                                $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $info->linked_main_form, $moduleupdate);
                            } else {
                                $repeatName++;
                            }
                        }
                    }
                    //echo 'rr==>'.$repeatName;
                    if ($repeatName > 0) {
                        $showMessage = "Some form name are appended sucessfully and some are not updated as duplicate form names are not allowed";
                    } else {
                        $showMessage = "Form Name Appended Sucessfully";
                    }
                    $status = "Success";
                    $message = $showMessage;
                    $this->response(array('status' => $status, 'message' => $message), 200);
                    die;
                    //@end
                }

                $status = "Error";
                $message = "No Result Found!!";
                $this->response(array('status' => $status, 'message' => $message), 200);
                die;
            } else {
                $status = "Error";
                $message = "Nothing Found!!";
                $this->response(array('status' => $status, 'message' => $message), 200);
                die;
            }
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }



    //@uditPrajapati@10022025.
    public function formAnswerUpdate_post()
    {
        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            // Ensure JSON data is received properly
            if (is_array($data)) {
                $audit_id = $data['audit_id'] ?? null;
                $form_id = $data['form_id'] ?? null;
                $field_ids = $data['field_id'] ?? null;
                $answer = $data['answer'] ?? null;
            } else {
                $audit_id = $_POST['audit_id'] ?? null;
                $form_id = $_POST['form_id'] ?? null;
                $field_ids = $_POST['field_id'] ?? null;
                $answer = $_POST['answer'] ?? null;
            }

            if (empty($audit_id) || empty($form_id) || empty($field_ids) || !isset($answer)) {
                $this->response([
                    'status' => 'Error',
                    'message' => 'Please enter all required fields'
                ], 200);
                die;
            }

            $field_ids = explode(',', $field_ids);
            $answer = explode(',', $answer);

            if (count($field_ids) !== count($answer)) {
                $this->response([
                    'status' => 'Error',
                    'message' => 'The number of answers must match the number of field IDs.'
                ], 200);
                die;
            }
            $updated_fields = [];
            $not_updated_fields = [];

            foreach ($field_ids as $key => $field_id) {
                $where = [
                    "fvf_main_audit_id" => $audit_id,
                    "fvf_main_form_id" => $form_id,
                    "fvf_main_field_id" => $field_id
                ];

                // Check if entry exists
                $isEntryFound = $this->Sitefunction->fetchData("form_via_form_main_audit_answers", $where)[0] ?? null;


                if ($isEntryFound) {
                    $update = ["answer" => $answer[$key]];
                    $status = $this->Sitefunction->update_data("form_via_form_main_audit_answers", $where, $update);

                    if ($status) {
                        $updated_fields[] = $field_id;
                    } else {
                        $not_updated_fields[] = $field_id;
                    }
                } else {
                    $not_updated_fields[] = $field_id;
                }
            }

            if (!empty($updated_fields)) {
                $status = "Success";
                $message = "Updated fields: " . implode(', ', $updated_fields);
            } else {
                $status = "Error";
                $message = "Nothing updated!";
            }

            if (!empty($not_updated_fields)) {
                $message .= " | Not updated fields: " . implode(', ', $not_updated_fields);
            }

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($audit_id,'application/controllers/api/v3/microservices/MicroservicesApiController.php > formAnswerUpdate_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $this->response([
                'status' => $status,
                'message' => $message
            ], 200);
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    //@maulik@21022025 - api for updating task responsibility id, task_assigned_At
    public function updateResponsibilityId_post()
    {
        try {
            $user_id = trim($this->input->post("user_id"));
            $audit_id = $this->input->post("audit_id");
            $answer_id = $this->input->post("answer_id");
            $form_id = $this->input->post("form_id");
            $task_responsibility_id = $this->input->post("task_responsibility_id");
            $task_assigned_at = $this->input->post("task_assigned_at");
            $is_nc_marked = $this->input->post("is_nc_marked");


            $param_req = ['answer_id', 'task_responsibility_id', 'audit_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            if ($audit_id != '' && $answer_id != '' && $audit_id && $user_id) {
                $headers = $this->input->request_headers();
                $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];

                if (!empty($headers['Authorization'])) {
                    $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                    if ($decodedToken) {
                        $update_data = array(
                            "task_responsibility_id" => $task_responsibility_id,
                            "is_nc_marked" => $is_nc_marked,
                            "task_assigned_at" => date("Y-m-d H:i:s", strtotime($task_assigned_at))
                        );

                        $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $answer_id, $update_data);
                        $status = "success";
                        $message = "Updated Sucessfully.";
                        
                        $auditIdQueue = $this->Sitefunction->getAuditId($answer_id);
                        if($auditIdQueue)
                        {
                            //@mitesh@16122025#ProcessQueueForFvfCombined
                            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/microservices/MicroservicesApiController.php > updateResponsibilityId_post');
                            //end@mitesh@16122025#ProcessQueueForFvfCombined
                        }

                    } else {
                        $status = "invalid";
                        $message = SESSION_EXPIRE_MSG;
                    }
                } else {
                    $status = "error";
                    $message = "header request failed";
                }
            } else {
                $status = "error";
                $message = "Something went wrong.Try again later";
            }


            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    //@gunjan@20022025 - Api to update form status  in main form table
    public function formStatusUpdate_post()
    {
        try {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            // Ensure JSON data is received properly
            if (is_array($data)) {

                $form_id = $data['form_id'] ?? null;
                $form_status = $data['form_status'] ?? null;
                $user_id = $data['user_id'] ?? null;
            } else {
                $form_id = $_POST['form_id'] ?? null;
                $form_status = $_POST['form_status'] ?? null;
                $user_id = $_POST['user_id'] ?? null;
            }

            // if (empty($form_id) || empty($form_status) || empty($user_id)) {
            //     $this->response([
            //         'status' => 'Error',
            //         'message' => 'Please enter all required fields'
            //     ], 200);
            //     die;
            // }

            $param_req = ['form_id', 'form_status', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            if ($form_id != '' && $user_id != '') {
                $headers = $this->input->request_headers();
                //$headers = getallheaders(); print_r($headers);
                $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];

                if (!empty($headers['Authorization'])) {
                    $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                    if ($decodedToken) {
                        $form_id = explode(',', $form_id);
                        $form_status = explode(',', $form_status);

                        $updated_fields = [];
                        $not_updated_fields = [];

                        foreach ($form_id as $key => $form_id) {
                            $where = [
                                "fvf_main_form_id" => $form_id,
                            ];

                            // Check if entry exists
                            $isEntryFound = $this->Sitefunction->fetchData("form_via_form_main_forms", $where)[0] ?? null;


                            if ($isEntryFound) {
                                $update = [
                                    "fvf_main_form_status" => $form_status[$key],
                                    "updated_at" => date("Y-m-d H:i:s")
                                ];
                                $status = $this->Sitefunction->update_data("form_via_form_main_forms", $where, $update);

                                if ($status) {
                                    $updated_fields[] = $form_id;
                                } else {
                                    $not_updated_fields[] = $form_id;
                                }
                            } else {
                                $not_updated_fields[] = $form_id;
                            }

                            if (!empty($updated_fields)) {
                                $status = "Success";
                                $message = "Updated Forms: " . implode(', ', $updated_fields);
                            } else {
                                $status = "Error";
                                $message = "No Records Found!";
                            }

                            if (!empty($not_updated_fields)) {
                                $message .= " | Not updated forms: " . implode(', ', $not_updated_fields);
                            }
                        }
                    } else {
                        $status = "invalid";
                        $message = SESSION_EXPIRE_MSG;
                    }
                } else {
                    $status = "error";
                    $message = "header request failed";
                }
            } else {
                $status = "error";
                $message = "Something went wrong.Try again later";
            }

            $this->response([
                'status' => $status,
                'message' => $message
            ], 200);
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    //@gunjan@12032025 - Api to update closed_at,updated_at,bau_username,closed_remark in service_tickets table to close raise ticket with bot
    public function closedServiceTicket_post()
    {
        try {
            $closed_remark = trim($this->input->post("closed_remark"));
            $closed_at = $this->input->post("closed_at");
            $updated_at = $this->input->post("updated_at");
            $bau_username = $this->input->post("bau_username");
            $service_id = $this->input->post("service_id");
            $user_id = $this->input->post("user_id");

            $param_req = ['closed_remark', 'closed_at', 'updated_at', 'bau_username', 'service_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            //@Nilesh@03062026## - Static Authorization Check
            $static_token = $this->Sitefunction->getSecretApiKey();
            $headers = $this->input->request_headers();
            $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? "";

            if (empty($auth_header)) {
                return $this->response([
                    'status'  => 'error',
                    'message' => 'Authorization header is missing',
                    'Root'    => []
                ], 200);
            }

            if ($auth_header !== $static_token) {
                return $this->response([
                    'status'  => 'invalid',
                    'message' => 'Unauthorized access or session expired',
                    'Root'    => []
                ], 200);
            }

            if ($service_id != '' && $user_id != '') {
                // Fetch service ticket details based on user_id and ticket_id if necessary
                $ticket_details = $this->SitefunctionIot->get_data_by_id("service_tickets","service_ticket_no",$service_id)[0] ?? [];

                $service_ticket_id = $ticket_details->id ?? 0;  

                $update_data = array(
                    "status" => 2,
                    "closed_by" => $user_id,
                    "closed_remark" => $closed_remark,
                    "bau_username" => $bau_username,
                    "closed_at" => date("Y-m-d H:i:s", strtotime($closed_at)),
                    "updated_at" => date("Y-m-d H:i:s", strtotime($updated_at))
                );

                $this->Sitefunction->updateData("service_tickets", "id", $service_ticket_id, $update_data);

                // echo $this->db->last_query();exit;

                // @Nilesh@02062026## - Bot integration for closed ticket
                $botdataarg = array(
                    "ticket_id" => $ticket_details->id ?? '',
                    "service_ticket_no" => $service_id,
                    "created_at" => CURRENT_DATETIME,
                    "ticket_status" => "Closed",
                    "url" => site_url()
                );
                $this->BotModel->raisedTicketBot($botdataarg);

                $service_ticket_history_id = $this->SitefunctionIot->get_data_by_id("service_ticket_history","tickets_id",$service_ticket_id,"id",array("ticket_status"=>1),"id","DESC","","row")->id ?? 0;

                if($service_ticket_history_id){
                    $update_history_data = array(
                        "close_description" => $closed_remark ?? '',
                        // "close_images" => $closure_attachment ?? null,
                        "ticket_status" => 2, // 1 as reopen, 2 as closed
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->SitefunctionIot->updateData("service_ticket_history","id",$service_ticket_history_id,$update_history_data);
                }
                // end@Nilesh

                $status = "success";
                $message = "Updated Sucessfully.";
            } else {
                $status = "error";
                $message = "Something went wrong.Try again later";
            }


            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function checkAuth_post()
    {
        $inputJSON = file_get_contents('php://input');
        $input = json_decode($inputJSON, true);

        // Retrieve values from the decoded JSON
        $user_id = isset($input['user_id']) ? trim($input['user_id']) : null;
        $token = isset($input['token']) ? $input['token'] : null;

        $data = [];

        if (!isset($user_id) || !isset($token)) {
            $status = 'error';
            $message = 'Missing required parameters: token or user_id';
        } else {

            $decodedToken = $this->Sitefunction->validateHeaderToken($token, $user_id);
            if ($decodedToken) {

                $status = "success";
                $message = "Updated Sucessfully.";
                $data = $decodedToken;
            } else {
                $status = "error";
                $message = "user session expire or invalid session";
                $data = [];
            }
        }
        $this->response(array('status' => $status, 'message' => $message, 'data' => $data), 200);
    }

    //@udit@29042025 - a dynamic Api to update any field using dynamic condition   
    public function updateData_get()
    {
        try {
            $table     = $_GET['table']     ?? null;
            $field     = $_GET['field']     ?? null;
            $value     = $_GET['value']     ?? null;
            $condField = $_GET['condField'] ?? null;
            $condValue = $_GET['condValue'] ?? null;
            $user_id =  $_GET['user_id'];

            // Validate required inputs
            if (!$table || !$field || !isset($value) || !$condField || !$condValue) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing required parameters.']);
                exit;
            }

            $headers = $this->input->request_headers();
            //$headers = getallheaders(); print_r($headers);
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];



            if (!empty($headers['Authorization'])) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                if ($decodedToken) {

                    $update_data = array(
                        $field => $this->blankToNullIfAllowed($table, $field, $value),
                    );
                    $this->Sitefunction->updateData($table, $condField, $condValue, $update_data);
                    // echo  $this->db->last_query();
                    echo json_encode([
                        'status' => 'success',
                        'message' => htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') . ' updated successfully.',
                    ]);
                    die;
                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                }
            } else {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
            }


            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    //@maulik@19052025 - Api to change task status 
    public function changeTaskStatus_post()
    {
        try {
            $user_id = trim($this->input->post("user_id"));
            $nc_id = $this->input->post("nc_id");

            $param_req = ['nc_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req, 'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            if ($nc_id != '' && $user_id != '') {
                $headers = $this->input->request_headers();
                $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];

                if (!empty($headers['Authorization'])) {
                    $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                    if ($decodedToken) {
                        $update_data = array(
                            "task_status" => 1,
                            "task_completion_at" => "0000-00-00 00:00:00",
                            "task_completion_date" => '0000-00-00'
                        );

                        $this->Sitefunction->updateData("form_via_form_main_audit_answers", "fvf_main_ans_id", $nc_id, $update_data);
                        $status = "success";
                        $message = "Task Status updated successfully.";

                        $auditIdQueue = $this->Sitefunction->getAuditId($nc_id);
                        if($auditIdQueue)
                        {
                            //@mitesh@16122025#ProcessQueueForFvfCombined
                            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/microservices/MicroservicesApiController.php > changeTaskStatus_post');
                            //end@mitesh@16122025#ProcessQueueForFvfCombined
                        }
                    } else {
                        $status = "invalid";
                        $message = SESSION_EXPIRE_MSG;
                    }
                } else {
                    $status = "error";
                    $message = "header request failed";
                }
            } else {
                $status = "error";
                $message = "Something went wrong.Try again later";
            }


            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            $this->response([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }




    //@udit@12062025 - update form_via_form_main_audits table -> audit_approvers field    
    public function updateAuditApprovers_post()
    {
        try {
            $table     = 'form_via_form_main_audits';
            $field     = 'audit_approvers';
            $value     = $this->input->post("audit_approvers");
            $condField = 'fvf_main_audit_id';
            $condValue = $this->input->post("fvf_main_audit_id") ?? null;
            $user_id =  $this->input->post("user_id");

            // Validate required inputs
            if (!$table || !$field || !isset($value) || !$condField || !$condValue) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing required parameters.']);
                exit;
            }

            $headers = $this->input->request_headers();
            //$headers = getallheaders(); print_r($headers);
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];



            if (!empty($headers['Authorization'])) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                if ($decodedToken) {

                    $update_data = array(
                        $field => $value,
                    );
                    $this->Sitefunction->updateData($table, $condField, $condValue, $update_data);
                    // echo  $this->db->last_query();
                    echo json_encode([
                        'status' => 'success',
                        'message' => htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') . ' updated successfully.',
                    ]);
                    die;
                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                }
            } else {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
            }


            $this->response(array('status' => $status, 'message' => $message), 200);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
    }

    // @maulik@25072025 ## insert query script
    public function insertScript_post()
    {
        try
        {
            $table = $this->input->post("table");
            $columns = $this->input->post("columns");
            $values = $this->input->post("values");
            $user_id =  $this->input->post("user_id");


            if (!isset($table) || !isset($columns) || !isset($values)) {
                http_response_code(400);
                echo json_encode(['status' => 'error', 'message' => 'Missing required parameters: table, columns or values']);
                exit;
            }

            $headers = $this->input->request_headers();
            $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];

            if (!empty($headers['Authorization'])) {
                $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
                if ($decodedToken) {
                    // Convert columns and values to arrays
                    $columnsArray = array_map('trim', explode(',', $columns));
                    $valuesArray  = array_map('trim', explode(',', $values));

                    // Check for equal column-value count
                    if (count($columnsArray) !== count($valuesArray)) {
                        http_response_code(400);
                        $this->response(
                                array(
                                    'status'  => 'error',
                                    'message' => 'Mismatch between number of columns and values',
                                    'columns' => $columnsArray,
                                    'columnsCount' => count($columnsArray),
                                    'values'  => $valuesArray,
                                    'valuesCount' => count($valuesArray),
                                ),
                                400
                            );
                        exit;
                    }
                    // Combine columns and values into associative array
                    $dataArray = array_combine($columnsArray, $valuesArray);
                    // $dataArray = array_combine($columnsArray, $valuesArray);
                    foreach ($dataArray as $key => $val) {
                        $cleanVal = strip_tags($val); // removes <script> tags and others
                        $cleanVal = htmlspecialchars($cleanVal, ENT_QUOTES, 'UTF-8'); // encodes quotes and special chars
                        $dataArray[$key] = $cleanVal;
                    }
                    // echo '<pre>';print_r($dataArray);exit;

                    // Insert into DB
                    $inserted_id = $this->Sitefunction->insertData("$table", $dataArray);
                    if($inserted_id){
                        $status = 'success';
                        $message = "Data Inserted Successfully.";
                        $code = 200;
                    } else {
                        $status = 'error';
                        $message = "Something Went Wrong.";
                        $code = 400;
                    }

                } else {
                    $status = "invalid";
                    $message = SESSION_EXPIRE_MSG;
                    $code = 400;
                }
            } else {
                $status = "invalid";
                $message = SESSION_EXPIRE_MSG;
                $code = 400;
            }
            $this->response(array('status' => $status, 'message' => $message), $code);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => 'error',
                'message' => $e->getMessage()
            ]);
        }
        
    }

    private function blankToNullIfAllowed($table, $field, $value)
    {
        if (!is_string($value) || trim($value) !== '') {
            return $value;
        }
        if ($this->columnAllowsNull($table, $field)) {
            return null;
        }
        return '';
    }

    private function columnAllowsNull($table, $field)
    {
        if ($table === '' || $field === '') {
            return false;
        }
        $sql = 'SHOW COLUMNS FROM ' . $this->db->protect_identifiers($table, true, null, false)
            . ' LIKE ' . $this->db->escape($field);
        $query = $this->db->query($sql);
        if (!$query || $query->num_rows() === 0) {
            return false;
        }
        return strtoupper((string) $query->row()->Null) === 'YES';
    }

    //@mitesh@02122026#PqcsCopyFormName
    private function availableMainFormNameWithoutCopy($moduleId, $formName, $formId)
    {
        $this->load->model('PqcsCopyFormNameModel');
        return $this->PqcsCopyFormNameModel->availableMainFormNameWithoutCopy($moduleId, $formName, $formId);
    }

    /**
     * @return bool True when this form's name ended with -Copy and was saved without it.
     */
    //@mitesh@02122026#PqcsCopyFormName
    private function renameMainFormWhenNameEndsWithCopy($mainFormId, $moduleId)
    {
        $this->load->model('PqcsCopyFormNameModel');
        return $this->PqcsCopyFormNameModel->renameIfNameEndsWithCopy($mainFormId, $moduleId) !== '';
    }

    /**
     * Strict confirmation only. The generated name is already this form's name, so set gn_api_flg without renaming.
     */
    private function assignNameFlagWhenNameAlreadyOnForm($moduleId, $formName, $linkedMainFormId)
    {
        $linkedMainFormId = (int) $linkedMainFormId;
        if ($linkedMainFormId <= 0) {
            return false;
        }

        $owners = $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_name', $formName)
            ->where('clone_reference_id', 0)
            ->where('module_id', (int) $moduleId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();

        if (count($owners) !== 1 || (int) $owners[0]->fvf_main_form_id !== $linkedMainFormId) {
            return false;
        }

        $this->Sitefunction->updateData(
            'form_via_form_main_forms',
            'fvf_main_form_id',
            $linkedMainFormId,
            array('gn_api_flg' => 1)
        );

        return true;
    }

    private function mainFormGenerateNameFlagIsSet($mainFormId)
    {
        $mainFormId = (int) $mainFormId;
        if ($mainFormId <= 0) {
            return false;
        }

        $row = $this->db->select('gn_api_flg')
            ->from('form_via_form_main_forms')
            ->where('fvf_main_form_id', $mainFormId)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        return $row && (int) $row->gn_api_flg === 1;
    }

    private function strictGenerateNameFailureMessage($nameAlreadyExists)
    {
        if ($nameAlreadyExists) {
            return 'Generate name could not be completed because this form name already exists. PQCS confirmation was not saved.';
        }

        return 'Generate name details are not found! Please check and try again. PQCS confirmation was not saved.';
    }

    private function abortStrictGenerateName($message)
    {
        $this->db->trans_rollback();
        $this->response(array(
            'status' => 'Error',
            'message' => $message,
            'gn_api_flg' => 0,
        ), 200);
    }

    private function informationNodeFormNames(array $formIds, $separator)
    {
        $nameSeparator = $separator === '-' ? '-' : '_';
        $this->db->reset_query();
        $this->db->select(
            "GROUP_CONCAT(ans.answer SEPARATOR '" . $nameSeparator . "') AS new_form_name, qn.fvf_main_form_id",
            false
        );
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_fields qn', 'ans.fvf_main_field_id = qn.fvf_main_field_id');
        $this->db->where_in('ans.fvf_main_form_id', $formIds);
        $this->db->where('qn.is_information_node_qn', 1);
        $this->db->where('qn.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('ans.deleted_at', '0000-00-00 00:00:00');
        $this->db->group_by('qn.fvf_main_form_id');
        return $this->db->get()->result();
    }

}