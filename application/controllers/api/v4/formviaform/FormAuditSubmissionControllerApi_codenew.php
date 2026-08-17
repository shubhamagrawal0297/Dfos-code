<?php 
//@kiran@16092024#newsubmissionapi

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
ini_set('display_errors',1);
require APPPATH . '/libraries/REST_Controller.php';

//----------------- Things to confirm in code
//- should be find scheduled scheduled when ever perform audit via myforms screen (Remove : Confirmed)
//- Web auditor signature base64 upload code remove (Remove : Confirmed)
//- SHIFT - If the shift starts at 10 pm and ends at 6 am, then the "created_at" date to consider as the start of the shift needs to be determined.
//- option_id of selected dropdown find and store based on name code should be removed from api (Remove:Confirmed)
//- Qty approval flow should be removed , Qty add plus,minus flow (Remove:Confirmed)
//- NC hold feature (Remove:Confirmed)
//- Worklow based NC submission Task Accept Button : (Remove:Confirmed)
//- IS is_sku_planning via main form is still used in any company? (Need to confirm)
//- What is monthyear column in audits table and why we are storing 1 month before entry in this column (Need to confirm)
//- What is is_soft_interlock functionaliy is it still used in any company? (Need to confirm)
//- Hide question Material answer type Qty plus,minus functionality : (Remove:Confirmed)

//- Add timeout for submission if the audit takes more than that timeout then do not store audit

// Features to add
// - Verify JSON before storing it in the database : Done
// - There should be a proper error message on submission failure : Done
// - Set a timeout for the submission API (e.g., 60 seconds) : add it to android,ios,web
// - Remove inserted audit data if any error occurs during submission. In the case of section-wise submission, remove only the data for that section : Done
// - Pass selection data (site, plant, area,proxydate,sku etc.) in   : Done
// - Create documentation for the Submission API  : on-going
// - is_soft_interlock create separte function : Done
// - Process categorization : Done

class FormAuditSubmissionControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
    }
    
    public function auditSubmit_post(){
        try 
        {

            $input = $this->input->post();

            $this->validateInput($input);
            
            $decodedToken = $this->validateToken();

            $this->validateJsonFormat($input['form_answer_json']);

            $formDetails = $this->getFormDetails($input['fvf_main_form_id']);

            $this->checkSecondaryFormSubmission($formDetails, $input);

            $formAnswerArray = json_decode($input['form_answer_json']);

            $findSectionID = $formAnswerArray[0]->fvf_section_id;
            $this->validateExternalApi($formDetails, $input, $findSectionID);

            $this->checkSoftInterlock($formDetails, $formAnswerArray);

            $auditSignature = $this->uploadSignatureIfExists();

            $isFreshAudit = !$input['fvf_main_audit_id'];

            $currentDateTime = CURRENT_DATETIME;
            
            $this->db->trans_start();
            
            if ($isFreshAudit) {
                $plantId = '';
                $siteId = '';
                $approvalType = 0;
                $platformType = 0;
                $fvf_schedule_id = 0;
                $fvf_schedule_interval_id = 0;
                
                // Get plant and site IDs
                $this->getPlantAndSiteIds($input['area_id'], $input['resource_id'], $plantId, $siteId);

                // Check user type for area level approval
                $approvalType = $this->getApprovalType($input['area_id'], $formDetails);

                // Add platform_type parameter in main audit table
                $platformType = $this->getPlatformType();

                // Find schedule for today
                $this->findScheduleForToday($input,$fvf_schedule_id,$fvf_schedule_interval_id);

                // Find Current active shift
                if ($fvf_schedule_id) {
                    $shiftTime = $this->findActiveShiftTime($input['module_id'], $fvf_schedule_id);
                    if ($shiftTime) {
                        $currentDateTime = $shiftTime;
                    }
                }

                $newData = [
                    "fvf_schedule_id" => $fvf_schedule_id ?? $input['fvf_schedule_id'],
                    "fvf_schedule_interval_id" => $fvf_schedule_interval_id ?? $input['fvf_schedule_interval_id'],
                    "approval_type" => $approvalType,
                    "platformType" => $platformType,
                    "site_id" => $siteId,
                    "plantId" => $plantId,
                    "auditSignature" => $auditSignature,
                    "currentDateTime" => $currentDateTime
                ];

                $fvf_main_audit_id = $this->createNewAudit($input, $newData);

                if(!$fvf_main_audit_id) {
                    $error = $this->db->error();
                    $this->db->trans_rollback();
                    throw new Exception($error['message'] ? $error['message'] : 'Something went wrong with submission of audit.',0);
                }

                // Update auditID in schedule intervals table
                if ($newData['fvf_schedule_interval_id']) {
                    $this->Sitefunction->updateData("form_via_form_schedule_intervals", "id", $fvf_schedule_interval_id, ["audit_id" => $fvf_main_audit_id]);
                    $scheduleIdData = $this->Sitefunction->getScheduleIdFromIntervalId($fvf_schedule_interval_id);
                    if($scheduleIdData)
                    {
                        //@mitesh@16122025#ProcessQueueForFvfCombined
                        $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi_codenew.php > auditSubmit_post');
                        //end@mitesh@16122025#ProcessQueueForFvfCombined
                    }
                }
            }
            else {
                $fvf_main_audit_id = $input['fvf_main_audit_id'];
                $auditData = $this->validateAuditID($input['fvf_main_audit_id'],$input['fvf_main_form_id']);

                $updateAuditData = [];
                if ($input['audit_duration'] && $auditData->audit_duration) {
                    $currentTime = time();
                    $auditDurationSeconds = strtotime($auditData->audit_duration) - $currentTime;
                    $newDurationSeconds = $auditDurationSeconds + $input['audit_duration'];
                    $updateAuditData['audit_duration'] = gmdate("H:i:s", $newDurationSeconds);
                }
            }
            
            $argDynamic = ['fvf_main_audit_id'=> $fvf_main_audit_id , 'currentDateTime' => $currentDateTime];
            $this->processAnswerData($formAnswerArray, $input, $argDynamic, $formDetails);

            $isDraftSave = $input['fvf_section_id'] ? ( $input['isDraft'] ? 1 : 0) : 0;
            $argFinalize = [
                'fvf_section_id' => $input['fvf_section_id'] , 
                'fvf_main_form_id' => $input['fvf_main_form_id'] , 
                'fvf_main_audit_id' => $fvf_main_audit_id, 
                'isDraftSave' => $isDraftSave,
                'updateAuditData' => $updateAuditData,
                'user_id' => $input['user_id']
            ];
            $finalizeData = $this->finalizeAudit($formDetails,$argFinalize);
            
            $this->checkAlarmClosureSubmission($input['user_id'],$input['alarm_notification_id'],$input['alarm_type']);

            $this->checkNCclosureSubmission($input['user_id'],$input['nc_id']);
            
            $this->insertModelPlanningData(array("sku_id"=>$input['sku_id'],"resource_id"=>$input['resource_id'],"is_sku_planning"=>$formDetails->is_sku_planning));

            $this->generateAuditQR($fvf_main_audit_id);

            $this->updateAuditDetail($finalizeData['updateAuditData']);

            $argBot = [ 
                'isAuditFinalSubmit' => $finalizeData['isAuditFinalSubmit'],
                'linked_mainaudit_id'=>$input['linked_mainaudit_id'],
                'nc_id'=>$input['nc_id'],
                'fvf_main_form_id'=>$input['fvf_main_form_id'],
                'fvf_main_audit_id'=>$fvf_main_audit_id
            ];
            $this->callSubmissionBot($argBot);

            $this->db->trans_commit();

            $returnData = (object) array(
                "fvf_main_audit_id" => (string)$fvf_main_audit_id,
                "linked_mainaudit_id" => $input['linked_mainaudit_id'] ? $input['linked_mainaudit_id'] : '',
                "is_final_audited" => $finalizeData['isAuditFinalSubmit'],
                "next_section_id" => $next_section_id ?? 0,
                "is_section_show" => $formDetails->is_section_show,
                "isDraftSave" => $isDraftSave
            );
            $response = [
                'status' => 'success',
                'message' => 'This audit has submitted successfully.',
                'Root' => $returnData
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
    private function validateInput($input) {
        $requiredFields = ['user_id', 'fvf_main_form_id', 'form_answer_json', 'module_id'];
        $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'post');
        if ($param_error) {
            $this->response($param_error, 403);
        }
    }
    private function validateToken() {
        $decodedToken = $this->authorizationcheck->checkAuthorization();
        if (!$decodedToken) {
            $response = ['status' => 'invalid', 'message' => SESSION_EXPIRE_MSG];
            $this->response($response, 403);
        }
        return $decodedToken;
    }
    private function validateJsonFormat($string, $returnData = false) {
        
        $data = json_decode($string, true);
        $error = json_last_error();
    
        if ($error !== JSON_ERROR_NONE) {
            return false;
        }
    
        $isValid = true;
    
        foreach ($data as $section) {
            if (!isset($section['fvf_section_id'], $section['fvf_section_name'], $section['question_array'])) {
                $isValid = false;
                break;
            }
    
            foreach ($section['question_array'] as $question) {
                foreach ($question as $field) {
                    if (!isset($field['fvf_main_field_id'], $field['fvf_main_field_name'], $field['fvf_main_field_type'], $field['answer'])) {
                        $isValid = false;
                        break;
                    }
    
                    if (empty($field['fvf_main_field_id']) || empty($field['fvf_main_field_name']) || empty($field['fvf_main_field_type']) || ($field['answer'] === '' && !$field['is_na'])) {
                        $isValid = false;
                        break;
                    }
    
                    if (in_array($field['fvf_main_field_type'], ['Dropdown', 'Radio', 'Checkbox', 'sku', 'Resource', 'Material', 'User'])) {
                        if (!$field['fvf_main_field_option_id']) {
                            $isValid = false;
                            break;
                        }
                    }
    
                    if ($field['is_nc_marked']) {
                        if (!$field['task_responsibility_id'] && (!$field['workflow_userids'] || !$field['workflow_type'])) {
                            $isValid = false;
                            break;
                        }
                    }
                }
            }
        }
    
        return $isValid ? ($returnData ? $data : true) : false;
    }
    private function getFormDetails($formId) {
        $formDetails = $this->db->from('form_via_form_main_forms')
            ->select('is_section_show, is_section_shift_audit, is_section_wise_audit, is_sku_planning, is_secondary, is_allow_multiple_audit, is_soft_interlock, is_api_validation, approver_users, linked_main_form')
            ->where('fvf_main_form_id', $formId)
            ->limit(1)
            ->get()
            ->row();
        if (!$formDetails) {
            $response = ['status' => 'error', 'message' => 'Checksheet not found'];
            $this->response($response, 404);
        }
        return $formDetails;
    }
    private function checkSecondaryFormSubmission($formDetails, $input) {
        if($input['linked_mainaudit_id'] && !$formDetails->is_allow_multiple_audit)
        {
            $checkAudited = $this->db->table('form_via_form_main_audits')
                ->select('fvf_main_audit_id')
                ->where('fvf_main_form_id', $formDetails->fvf_main_form_id)
                ->where('linked_mainaudit_id', $input['linked_mainaudit_id'])
                ->where('deleted_at', '0000-00-00 00:00:00')
                ->where('is_draft_save !=', 1)
                ->limit(1)
                ->get()
                ->row();
            if ($checkAudited) {
                $response = [
                    'status' => 'error',
                    'message' => 'This form has already been audited.'
                ];
                $this->response($response, 403);
            }
        }
    }
    private function validateExternalApi($formDetails,$input,$sectionID){
        if ($formDetails->is_api_validation) {
            $externalApiData = $this->db->select('fields.fvf_main_field_id, config.parameter_value')
                ->from('form_via_form_main_fields as fields')
                ->join('form_via_form_main_field_configurations as config', 'fields.fvf_main_field_id = config.question_id AND config.configuration_type = "url"', 'left')
                ->where('fields.fvf_main_form_id', $input['fvf_main_form_id'])
                ->where('fields.fvf_section_id', $sectionID)
                ->where('fields.fvf_main_field_type', 'ExternalApi')
                ->where('fields.is_hide_question', 1)
                ->where('fields.deleted_at', '0000-00-00 00:00:00')
                ->limit(1)
                ->get()
                ->row();
            
            if (!$externalApiData || !$externalApiData->parameter_value) {
                $response = [
                    'status' => 'error',
                    'message' => 'Something went wrong with External API configuration.'
                ];
                $this->response($response, 403);
            }
            
            // Call External API and check the result
            $api_response = $this->Sitefunction->callAPI("POST", $externalApiData->parameter_value, $input, '', 'return_status');
            if ($api_response->status == 'error') {
                $response = [
                    'status' => 'error',
                    'message' => $api_response->message ?? 'External API not working'
                ];
                $this->response($response, 403);
            }
        }
    }
    private function checkSoftInterlock($formDetails,$formAnswerArray){
        if($formDetails->is_soft_interlock) {
            
            $resourceField = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", ["fvf_main_form_id" => $formDetails->fvf_main_form_id, "qrcode_type" => "resource"], "fvf_main_field_id,fvf_section_id");
            if (!$resourceField) {
                $response = [
                    'status' => 'error',
                    'message' => 'Resource Question not found.'
                ];
                $this->response($response, 403);
            }

            $modelField = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields", ["fvf_main_form_id" => $formDetails->fvf_main_form_id, "qrcode_type" => "model"], "fvf_main_field_id,fvf_section_id");
            if (!$modelField) {
                $response = [
                    'status' => 'error',
                    'message' => 'Model Question not found.'
                ];
                $this->response($response, 403);
            }

            $modelJson = $formAnswerArray[$modelField->fvf_section_id];
            $modelFieldJson = $modelJson['question_array'][0][array_search($modelField->fvf_main_field_id, array_column($modelJson['question_array'][0], 'fvf_main_field_id'))];
            $model_id = $modelFieldJson['answer'];
            if (empty($model_id)) {
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any mapping exists with scanned model.'
                ];
                $this->response($response, 403);
            }

            $resourceJson = $formAnswerArray[$resourceField->fvf_section_id];
            $resourceFieldJson = $resourceJson['question_array'][0][array_search($resourceField->fvf_main_field_id, array_column($resourceJson['question_array'][0], 'fvf_main_field_id'))];
            $resource_id = $resourceFieldJson['answer'];
            if (empty($resource_id)) {
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any mapping exists with scanned machine.'
                ];
                $this->response($response, 403);
            }

            $planning_data = $this->db->query("SELECT tm.resource_ids,tp.location_id FROM tbl_mould_planning tm JOIN tbl_production_planning tp ON tp.mould_id = tm.mould_id WHERE tm.mould_id = ? ORDER BY tp.id DESC LIMIT 0,1", array($model_id))->row();
            if (!$planning_data) {
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any planning exists against scanned model.'
                ];
                $this->response($response, 403);
            }

            $resource_ids = explode(',', $planning_data->resource_ids);

            if (!in_array($resource_id, $resource_ids) || $planning_data->location_id != $resource_id) {
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any planning exists against scanned model & machine.'
                ];
                $this->response($response, 403);
            }
        }
    }
    private function uploadSignatureIfExists(){
        if(isset($_FILES['auditor_signature']) && $_FILES['auditor_signature']):
            $pathext = $_FILES['auditor_signature']['name'];
            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
            $signature_image_name = strtotime(CURRENT_DATETIME).".".$ext;
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/";
            return $this->ImageUpload->file_upload($upload_path,'auditor_signature');
        endif;
        return false;
    }
    private function getPlantAndSiteIds($areaId, $resourceId, &$plantId, &$siteId) {
        if ($areaId || $resourceId) {
            if (!$areaId && $resourceId) {
                $resourceData = $this->Sitefunction->fetchData("locations", ["location_id" => $resourceId], "department_id")[0] ?? '';
                $areaId = $resourceData->department_id;
            }
            $areaData = $this->Sitefunction->fetchData("departments", ["department_id" => $areaId], "plant_id")[0] ?? '';
            $plantData = $this->Sitefunction->fetchData("plants", ["plant_id" => $areaData->plant_id ?? 0], "plant_id,site_id")[0] ?? '';
            if ($plantData) {
                $siteId = $plantData->site_id;
                $plantId = $plantData->plant_id;
            }
        }
    }
    private function getApprovalType($areaId, $formDetails) {
        $approvalType = 0;
        if ($areaId > 0) {
            $areaLevelApr = $this->db->query("SELECT id FROM user_areas WHERE area_id = " . $areaId . " AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver' AND deleted_at = '0000-00-00 00:00:00') LIMIT 1")->row();
            if ($areaLevelApr) {
                $approvalType = 1; // Area level
            }
        }
        if (!$approvalType && !empty($formDetails->approver_users)) {
            $approvalType = 2; // Approver Node level
        }
        if (!$approvalType) {
            $approvalType = $this->Sitefunction->fetchData("form_via_form_main_approvers", ["form_id" => $formDetails->fvf_main_form_id], 'id')[0] ? 3 : $approvalType;
        }
        return $approvalType;
    }
    private function getPlatformType() {
        //$headers = $this->input->request_headers();
        //$platformType = 0; // 1 : Web , 2 : Android , 3 : Iphone
        //$if (isset($headers['platform_type']) && $headers['platform_type']) {
        //$platformType = $headers['platform_type'];
        //$}
        //$return $platformType;
        // 1 : Web , 2 : Android , 3 : Iphone
        $platformType = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm
        return $platformType;
    }
    private function findScheduleForToday($input, &$fvf_schedule_id, &$fvf_schedule_interval_id) {
        if (!$input['fvf_schedule_id']) {
            $isScheduleNode = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", ["left_node_id" => $input['fvf_main_form_id'], "nodeName" => 'schedule']);
            if ($isScheduleNode) {
                $this->load->model("FormViaFormScheduleModel");
                $array_scheck = [
                    "fvf_main_form_id" => $input['fvf_main_form_id'],
                    "user_id" => $input['user_id'],
                    "date" => date("Y-m-d"),
                    "area_id" => $input['area_id'],
                    "line_id" => $input['line_id'],
                    "resource_id" => $input['resource_id'],
                    "subresource_id" => $input['subresource_id']
                ];
                $scheduleData = $this->FormViaFormScheduleModel->checkAnyScheduleExitsForUserApi($array_scheck);
                if ($scheduleData) {
                    $currentDate = date('Y-m-d');
                    $fvf_schedule_id = $scheduleData->fvf_schedule_id;
                    $this->db->select("id");
                    $this->db->where("FIND_IN_SET(" . $input['user_id'] . ",user_id) !=", 0);
                    $this->db->where("('" . $currentDate . "' BETWEEN startdate AND enddate)");
                    $this->db->where("fvf_schedule_id", $fvf_schedule_id);
                    $res = $this->db->get("form_via_form_schedule_intervals");
                    if ($res->num_rows() > 0) {
                        $fvf_schedule_interval_id = $res->row()->id;
                    }
                }
            }
        }
    }
    private function findActiveShiftTime($module_id,$fvf_schedule_id){
        $shiftQ = $this->db->query("SELECT * FROM tbl_shift WHERE module_id = ".$module_id." AND deleted_at = '0000-00-00 00:00:00' AND end_day = '1' AND shift_id IN (SELECT shift_id FROM form_via_form_schedules WHERE fvf_schedule_id = ".$fvf_schedule_id." AND deleted_at = '0000-00-00 00:00:00') LIMIT 1");
        if($shiftQ->num_rows() > 0):
            $shiftData = $shiftQ->row();
            $currentTimestamp = strtotime(CURRENT_DATETIME);
            $fxStartTime = strtotime('today midnight');
            $shiftEndTime = strtotime($shiftData->end_time);
            if ($currentTimestamp >= $fxStartTime && $currentTimestamp <= $shiftEndTime):
                $currentDate = date('Y-m-d', strtotime('-1 day', $currentTimestamp));
                $auditStartTime = $shiftData->start_time ? $shiftData->start_time : date('H:i:s');
                $shiftTime = $currentDate . ' ' . $auditStartTime;
                return $shiftTime;
            endif;
        endif;
    }
    private function createNewAudit($input, $newData) {
        
        $data = [
            'user_id' => $input['user_id'],
            'fvf_main_form_id' => $input['fvf_main_form_id'],
            'module_id' => $input['module_id'],
            'sku_id' => $input['sku_id'],
            'site_id' => $newData['site_id'],
            'plant_id' => $newData['plant_id'],
            'area_id' => $input['area_id'],
            'line_id' => $input['line_id'],
            'resource_id' => $input['resource_id'],
            'fvf_qrcode_id' => $input['fvf_qrcode_id'],
            'alarm_notification_id' => $input['alarm_notification_id'],
            'alarm_type' => $input['alarm_type'],
            'fvf_schedule_id' => $newData['fvf_schedule_id'],
            'fvf_schedule_interval_id' => $newData['fvf_schedule_interval_id'],
            'fvf_section_id' => $input['fvf_section_id'],
            'fvf_main_audit_id' => null,
            'is_draft_save' => $input['is_draft'] ? 1 : 0,
            'form_resource' => $input['form_resource'],
            'form_material' => $input['form_material'],
            'audit_duration' => $input['audit_duration'],
            'form_unique_number' => $input['form_unique_number'],
            'linked_mainaudit_id' => $input['linked_mainaudit_id'],
            'is_secondary_audit' => $input['is_secondary_audit'],
            'is_open_url' => $input['is_open_url'],
            'created_at' => $newData['currentDateTime'],
            'updated_at' => $newData['currentDateTime'],
            'auditor_signature' => $newData['auditSignature']
        ];
        
        // Insert the new audit data into the database
        $this->db->insert('form_via_form_main_audits', $data);

        return $this->db->insert_id();
    }
    private function validateAuditID($audit_id,$form_id){
        $auditData = $this->db->table('form_via_form_main_audits')
            ->select('fvf_main_audit_id')
            ->where('fvf_main_form_id', $form_id)
            ->where('fvf_main_audit_id', $audit_id)
            ->limit(1)
            ->get()
            ->row();
        if(!$auditData){
            $response = [
                'status' => 'error',
                'message' => 'Audit Data not found.'
            ];
            $this->response($response, 403);
        }
        return $auditData;
    }
    
    private function processAnswerData($formAnswerArray, $input, $argDynamic, $formDetails){
        
        $fvf_main_audit_id = $argDynamic['fvf_main_audit_id'];
        $currentDateTime = $argDynamic['currentDateTime'];
        
        foreach ($formAnswerArray as $section) {
            foreach ($section->question_array as $question) {
                foreach ($question as $answerData) {
                    if (!$answerData->answer && $answerData->answer !== 0) :
                        $is_continue = 1;
                        if (in_array($answerData->fvf_main_field_type, ["no_answer_type", "SpecialBarcode", "Attachment"]) || $input['is_process_termination'] == 1 || $answerData->is_na) {
                            $is_continue = null;
                        }
                        if ($is_continue) {
                            $param_error = [
                                'status' => 'error',
                                'message' => 'Answer is required for this question.',
                            ];
                            $this->response($param_error, 403);
                        }
                    endif;
                    
                    $answerData->answer = isset($answerData->is_na) && $answerData->is_na ? "" : $answerData->answer;

                    if($answerData->fvf_main_field_type == 'MultipleImage' && $answerData->answer):
                        $answerData->answer = implode(',',array_filter(explode(',',$answerData->answer)));
                    endif;
                    if($answerData->audit_temp_image):
                        $answerData->audit_temp_image = implode(',',array_filter(explode(',',$answerData->audit_temp_image)));
                    endif;

                    //NC marked
                    $task_responsibility_id = 0;
                    $task_target_date = '0000-00-00';
                    $task_assigned_at = '0000-00-00 00:00:00';
                    $task_status = 0;
                    $workflow_type = 0;
                    $workflow_userids = NULL;
                    $workflow_ncform_id = NULL;
                    if($answerData->is_nc_marked):
                        $workflow_type = $answerData->workflow_type ?? $workflow_type;
                        $task_responsibility_id = $answerData->task_responsibility_id ?? $task_responsibility_id;
                        $task_target_date = $answerData->task_target_date ?? $task_target_date;
                        $task_assigned_at = CURRENT_DATETIME;
                        $task_status = 1;
                        $workflow_ncform_id = $answerData->workflow_ncform_id ?? $workflow_ncform_id;
                        if($workflow_type && $task_responsibility_id):
                            $workflow_userids = $task_responsibility_id;
                        endif;
                    endif;

                    // Create answer data array
                    $insertAnswerData = [
                        'user_id' => $input['user_id'],
                        'fvf_main_form_id' => $input['fvf_main_form_id'],
                        'fvf_main_audit_id' => $fvf_main_audit_id,
                        'fvf_main_field_id' => $answerData->fvf_main_field_id,
                        'fvf_main_field_name' => $answerData->fvf_main_field_name,
                        'fvf_main_field_type' => $answerData->fvf_main_field_type,
                        'answer' => $answerData->answer,
                        'answer_image' => $answerData->audit_temp_image,
                        'answer_remark' => $answerData->answer_remark,
                        'fvf_main_field_option_id' => $answerData->fvf_main_field_option_id,
                        'answer_option_value' => $answerData->fvf_main_field_option_value,
                        'marked_nc_type' => $answerData->marked_nc_type,
                        'nc_remark' => $answerData->nc_remark,
                        'fvf_section_id' => $section->fvf_section_id,
                        'fvf_section_name' => $section->fvf_section_name,
                        'is_value' => $answerData->is_value,
                        'section_repeat_id' => $section->section_repeat_id,
                        'is_rnc' => $answerData->is_rnc,
                        'is_improvement' => $answerData->is_improvement,
                        'answer_number_value' => $answerData->answer_number_value,
                        'answer_attachment' => $answerData->answer_attachment,
                        'is_na' => $answerData->is_na ? 'NA' : null,
                        'linked_mainaudit_id' => $input['linked_mainaudit_id'],
                        'is_secondary_audit' => $input['is_secondary_audit'],
                        'monthyear' => date('Y', strtotime('-1 month')) . '-' . date('m', strtotime('-1 month')),
                        'location_latlong' => $answerData->location_latlong,
                        'location_id' => $answerData->location_id,
                        'is_nc_marked' => $answerData->is_nc_marked ? 1 : 0,
                        'task_responsibility_id' => $task_responsibility_id,
                        'task_target_date' => $task_target_date,
                        'task_assigned_at' => $task_assigned_at,
                        'task_status' => $task_status,
                        'workflow_type' => $workflow_type,
                        'workflow_userids' => $workflow_userids,
                        'workflow_ncform_id' => $workflow_ncform_id,
                        'is_draft_answer' => $input['isDraft'] ? 1 : 0,
                        'updated_at' => $currentDateTime
                    ];

                    // Insert or update answer in database
                    if (isset($answerData->fvf_main_ans_id) && $answerData->fvf_main_ans_id) {
                        $this->Sitefunction->updateData('form_via_form_main_audit_answers', 'fvf_main_ans_id', $answerData->fvf_main_ans_id, $insertAnswerData);
                        $insertedId = $answerData->fvf_main_ans_id;
                    } else {
                        $insertAnswerData['created_at'] = $currentDateTime;
                        $insertedId = $this->Sitefunction->insertData('form_via_form_main_audit_answers', $insertAnswerData);
                        $answerData->fvf_main_ans_id = $insertedId;
                    }

                    // Check if query failed
                    if (!$insertedId) {
                        $this->db->trans_rollback();
                        $error = [
                            'status' => 'error',
                            'message' => 'Something went wrong with database operation.',
                        ];
                        $this->response($error, 500);
                    }

                    //@mitesh@16122025#ProcessQueueForFvfCombined
                    $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi_codenew.php > processAnswerData');
                    //end@mitesh@16122025#ProcessQueueForFvfCombined

                    // Handle relational questions (hide questions) for dropdown answers
                    if ($answerData->fvf_main_field_type == 'Dropdown' && $answerData->option_question_answer && $answerData->fvf_main_ans_id) {
                        $argDataHide = ["answerId" => $answerData->fvf_main_ans_id, "user_id" => $input['user_id'],"currentDateTime"=> $currentDateTime];
                        $this->handleRelationalQuestions($answerData->option_question_answer, $argDataHide);
                    }

                }
            }
        }
    }
    private function handleRelationalQuestions($hideQnAnswers, $argData) {
        // Define a function to handle relational questions (hide questions) for dropdown answers
        foreach ($hideQnAnswers as $opQuestion) {
            $hideQnAnswer = ($opQuestion->fvf_main_op_quest_answer !=='') ? $opQuestion->fvf_main_op_quest_answer : "";
            $hideQuestion = [
                'user_id' => $argData['user_id'],
                'fvf_main_ans_id' => $argData['answerId'],
                'opt_question_id' => $opQuestion->opt_question_id,
                'opt_question_name' => $opQuestion->opt_question_name,
                'answer_type' => $opQuestion->answer_type,
                'fvf_main_op_quest_answer' => $hideQnAnswer,
                'fvf_main_op_quest_answer_remark' => $opQuestion->fvf_main_op_quest_answer_remark,
                'is_value' => $opQuestion->is_value,
                'created_at' => $argData['currentDateTime'],
            ];
            $dataExist = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_opt_quest_audits', [
                'user_id' => $argData['user_id'],
                'fvf_main_ans_id' => $argData['answerId'],
                'opt_question_id' => $opQuestion->opt_question_id,
            ], 'fvf_main_op_quest_audit_id');
            if ($dataExist) {
                $isSuccess = $this->Sitefunction->updateData('form_via_form_main_opt_quest_audits', 'fvf_main_op_quest_audit_id', $dataExist->fvf_main_op_quest_audit_id, $hideQuestion);
                if($isSuccess):
                    $insertedHideID = $dataHideExist->fvf_main_op_quest_audit_id;
                endif;
            } else {
                $insertedHideID = $this->Sitefunction->insertData('form_via_form_main_opt_quest_audits', $hideQuestion);
            }
            if(!$insertedHideID):
                $this->db->trans_rollback();
                $error = [
                    'status' => 'error',
                    'message' => 'Something went wrong with database operation - Hide.'
                ];
                $this->response($error, 500);
            endif;
        }
    }
    
    private function finalizeAudit($formdata,$argData) {
        
        $fvf_section_id = $argData['fvf_section_id'];
        $fvf_main_form_id = $argData['fvf_main_form_id'];
        $fvf_main_audit_id = $argData['fvf_main_audit_id'];
        $isDraftSave = $argData['isDraftSave'];
        $user_id = $argData['user_id'];

        $isAuditFinalSubmit = 0;
        $updateAuditData = $argData['updateAuditData'];
    
        if ($fvf_section_id && !$isDraftSave) {
            $isAllSectionDone = $this->checkAllSectionSubmitted($fvf_main_form_id, $fvf_main_audit_id);
            
            if ($isAllSectionDone) {
                $checkDraftAnswer = $this->db->query("SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$fvf_main_audit_id} AND is_draft_answer = 1 AND deleted_at = '0000-00-00 00:00:00'");
                
                if ($checkDraftAnswer->num_rows() == 0) {
                    $isAuditFinalSubmit = 1;
                }
            }
            
            $updateAuditData['is_draft_save'] = !$isAuditFinalSubmit ? 1 : 0;
            $updateAuditData['updated_at'] = CURRENT_DATETIME;
            
            if ($formdata->is_section_wise_audit == 1 && $formdata->is_section_show != 1) {
                $next_section_id = $this->findNextSection($fvf_main_form_id, $fvf_main_audit_id, $user_id);
            }
        } else {
            $isAuditFinalSubmit = 1;
        }
        
        return [
            'updateAuditData' => $updateAuditData,
            'isAuditFinalSubmit' => $isAuditFinalSubmit,
        ];
    }
    private function checkAllSectionSubmitted($form_id,$audit_id){
        try{
            $this->db->select("
                (SELECT COUNT(DISTINCT fvf_section_id)
                FROM form_via_form_main_audit_answers
                WHERE fvf_main_audit_id = {$audit_id}) AS total_audited_section,
                (SELECT COUNT(DISTINCT fvf_section_id) 
                FROM form_via_form_main_sections 
                WHERE fvf_main_form_id = {$form_id}
                AND is_hide_section = 0 
                AND deleted_at = '0000-00-00 00:00:00'
                AND fvf_section_id IN (
                    SELECT fvf_section_id 
                    FROM form_via_form_main_fields 
                    WHERE fvf_main_form_id = {$form_id} 
                    AND deleted_at = '0000-00-00 00:00:00' 
                    AND (is_hide_question = 0 OR is_hide_question IS NULL))) AS total_section"
            );
            $res = $this->db->get();
            if($res->num_rows() > 0){
                $resdata = $res->row();
                return $resdata->total_audited_section < $resdata->total_section ? 1 : 0;
            }
        }catch(Exception $e){
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
    private function findNextSection($form_id,$audit_id,$user_id){
        try{
            $this->db->select("fvf_section_id,fvf_section_name,fvf_section_users");
            $this->db->where("fvf_main_form_id",$form_id);
            $this->db->where("is_hide_section",0);
            $this->db->where("deleted_at","0000-00-00 00:00:00");
            $this->db->where("(fvf_section_users IS NULL OR fvf_section_users = '' OR find_in_set('".$user_id."',fvf_section_users))");
            if($audit_id):
                $this->db->where("fvf_section_id NOT IN (SELECT fvf_section_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$audit_id} AND deleted_at = '0000-00-00 00:00:00')");
            endif;
            $this->db->order_by("order_sequence","asc");
            $this->db->limit(1,0);
            $res = $this->db->get("form_via_form_main_sections");
            if (!$res->num_rows() > 0){
                return '';
            }
            return $res->row()->fvf_section_id;
        }catch(Exception $e){
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }

    private function checkAlarmClosureSubmission($user_id,$alarm_notification_id,$alarm_type){
        if($alarm_notification_id && $alarm_type == 'alarm_audit'){
            $trigger_closure = array(
                "alarm_trigger_id"=>$alarm_notification_id,
                "date"=>date('Y-m-d'),
                "closure_by"=>$user_id
            );
            $isSuccess = $this->Sitefunction->insertData("alarm_closure",$trigger_closure);
            if(!$isSuccess):
                $this->db->trans_rollback();
                $error = [
                    'status' => 'error',
                    'message' => 'Something went wrong with database operation - Alarm closure.'
                ];
                $this->response($error, 500);
            endif;
        }
    }
    private function checkNCclosureSubmission($user_id,$nc_id){
        $update_nc = array(
            "task_responsibility_id" => $user_id ? $user_id : 0, //@kiran@28062024 - Hide NC accept flow in case of closure form assigned
            "task_completion_date" => CURRENT_DATETIME,
            "task_status" => 2,
            "task_submitted_date" => CURRENT_DATETIME,
            "task_completion_at" => CURRENT_DATETIME,
            "nc_secondary_users" => $user_id ? $user_id : null,
            "is_remark_checked" => 0 //@gunjan@13082024 - add is_remark_checked=0 while completing NC form task
        );
        $isSuccess = $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$nc_id,$update_nc);
        
        if($isSuccess)
        {
            $auditIdQueue = $this->Sitefunction->getAuditId($nc_id);
            if($auditIdQueue)
            {
                //@mitesh@16122025#ProcessQueueForFvfCombined
                $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi_codenew.php > checkNCclosureSubmission');
                //end@mitesh@16122025#ProcessQueueForFvfCombined
            }
        }
        
        if(!$isSuccess):
            $this->db->trans_rollback();
            $error = [
                'status' => 'error',
                'message' => 'Something went wrong with database operation - NC closure.'
            ];
            $this->response($error, 500);
        endif;
    }
    private function insertModelPlanningData($data){
        if($data['is_sku_planning'] == 1) {
            //IOT based code copied from nilesh code @kiran
            try{
                $sku_id = $data['sku_id'];
                $resource_id = $data['resource_id'];
                $cr_date = date('Y-m-d',strtotime(CURRENT_DATETIME));
                $cr_time = date('H:i:s',strtotime(CURRENT_DATETIME));
                $end_date = date('Y-m-d', strtotime(CURRENT_DATETIME . ' +1 week'));
    
                $material_data = $this->SitefunctionIot->get_data_by_id("material_types","materialtype_id",$sku_id,"material_type")[0] ?? "";
                $material_name = !empty($material_data->material_type) ? $material_data->material_type : '';
                if(!empty($resource_id) && $material_name != ''){
    
                    $modelQ = $this->db->query("SELECT * FROM tbl_mould_planning WHERE mould_name = '".$material_name."'  AND FIND_IN_SET('".$resource_id."',resource_ids)");
                    $model_data = $modelQ->num_rows() > 0 ? $modelQ->row() : false;
                    $mould_id = $model_data->mould_id ?? "";
                    
                    $location_data = $this->SitefunctionIot->get_data_by_id("locations","location_id",$resource_id,"company_id")[0] ?? "";
                    $company_id = $location_data != "" ? $location_data->company_id : 0;
    
                    $arg_array = array("model_id"=>$sku_id,"start_time"=>$cr_time,"start_date"=>$cr_date,"end_time"=>$cr_time,"end_date"=>$end_date,"company_id"=>$company_id);
                    $total_plan_production = $this->SitefunctionIot->planProductionCalculation($arg_array);
                    $plan_npa = $this->SitefunctionIot->planNPACalculation($arg_array);
                    $insert_planning = array(
                        "location_id" => $resource_id ? $resource_id : 0,
                        "mould_id" => $sku_id,
                        "shift_id" => 0,
                        "plan_date" => $cr_date,
                        "total_plan_production" => $total_plan_production,
                        "start_time" => $cr_time,
                        "start_date" => $cr_date,
                        "end_time" => $cr_time,
                        "end_date" => $end_date,
                        "plan_npa" => $plan_npa,
                        "plan_production_type" => "time",
                        "production_status" => 1,
                        "cron_status" => 0,
                        "confidence" => 0.00,
                        "created_at" => CURRENT_DATETIME,
                        "updated_at" => CURRENT_DATETIME
                    );
                    $this->Sitefunction->insertData("tbl_production_planning",$insert_planning);
                }
            }catch (Exception $e) {
                $error = [
                    'status' => 'error',
                    'message' => $e->getMessage()//$e->getLine()
                ];
                $this->response($error, 500);
            }
        }
    }
    private function generateAuditQR($audit_id){
        $qrdata = array("fvf_main_audit_id"=>$audit_id,"type"=>"main_form_audit");
        $codeContents = json_encode($qrdata);
        $imagedir = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/";
        if($qrdata['type'] == 'sub_audit'){
            $image_name = "qrcodesubaudit_".$qrdata['fvf_sub_audit_id'].".png";
        }else{
            $image_name = "qrcodeaudit_".$qrdata['fvf_main_audit_id'].".png";
        }
        // $image_name = "qrcodeaudit_".$qrdata['fvf_main_audit_id'].".png";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }
    private function updateAuditDetail($updateAuditData){
        if(!empty($updateAuditData)){
            $isSuccess = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$updateAuditData);
            if(!$isSuccess):
                $this->db->trans_rollback();
                throw new Exception('Something went wrong with submission of audit.',0);
            endif;
        }
    }
    private function callSubmissionBot($botArg){
        if($botArg['isAuditFinalSubmit']):
            $this->load->model("v3/BotModel");
            if($botArg['linked_mainaudit_id'] && !$botArg['nc_id']):
                $ncAuditQry = "SELECT nc_id FROM form_via_form_main_audits  WHERE (nc_id IS NOT NULL OR nc_id !=0) AND fvf_main_audit_id = ".$botArg['linked_mainaudit_id']." AND deleted_at = '0000-00-00 00:00:00'";
                $ncData = $this->db->query($ncAuditQry)->row();
                $botArg['nc_id'] = $ncData && $ncData->nc_id ? $ncData->nc_id : $botArg['nc_id'];
            endif;
            $argb = array("form_id"=>$botArg['fvf_main_form_id'],"audit_id"=>$botArg['fvf_main_audit_id'],"audit_date"=>CURRENT_DATETIME,"nc_id"=>$botArg['nc_id']);
            $this->BotModel->auditSubmitBotApi($argb);
        endif;
    }
}
?>