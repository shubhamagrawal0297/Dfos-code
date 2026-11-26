<?php 
//@kiran@16092024#newsubmissionapi

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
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
    
    public function auditSubmit_post()
    {
        try 
        {

            $input = $this->input->post();
            $requiredFields = [
                'user_id',
                'fvf_main_form_id',
                'form_answer_json',
                'module_id'
            ];
            $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;
            
            //Validate Header Auth Token
            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            // Validate JSON format
            if (!$this->isValidJson($input['form_answer_json'])):
                $response = [
                    'status' => 'error',
                    'message' => 'Wrong JSON format.'
                ];
                $this->response($response, 403);
            endif;

            //Basic required param
            $user_id = $input['user_id'];
            $fvf_main_form_id = $input['fvf_main_form_id'];
            $form_answer_json = $input['form_answer_json'];
            $fvf_main_audit_id = $input['fvf_main_audit_id'] ?? null;
            $module_id = $input['module_id'] ?? null;

            //Infra Param
            $sku_id = $input['sku_id'] ?? 0;
            $site_id = $input['site_id'] ?? 0;
            $plant_id = $input['plant_id'] ?? 0;
            $area_id = $input['area_id'] ?? 0;
            $line_id = $input['line_id'] ?? 0;
            $resource_id = $input['resource_id'] ?? 0;
            $resource_question = $input['resource_question'] ?? null;
            $subresource_id = $input['subresource_id'] ?? null;
            $subresource_question = $input['subresource_question'] ?? null;
            $sku_question = $input['sku_question'] ?? null;
            $proxydate_question = $input['proxydate_question'] ?? null;
            $proxy_date = $input['proxy_date'] ?? null;

            //Schedule Param
            $fvf_schedule_id = $input['fvf_schedule_id'] ?? null;
            $fvf_schedule_interval_id = $input['fvf_schedule_interval_id'] ?? null;

            //Section-wise submission & draft submission
            $fvf_section_id = $input['fvf_section_id'] ?? null;
            $fvf_main_audit_id = $input['fvf_main_audit_id'] ?? null;
            $isDraft = $input['is_draft'] ?? 0;
            $isDraftSave = $fvf_section_id ? ($isDraft?1:0) : 0;
            
            //QRcode scan based audit data
            $form_resource = $input['form_resource'] ?? null;
            $form_material = $input['form_material'] ?? null;
            $fvf_qrcode_id = $input['fvf_qrcode_id'] ?? null;
            
            //IOT alarm based parameters
            $alarm_notification_id = $input['alarm_notification_id'] ?? null;
            $alarm_type = $input['alarm_type'] ?? null;
            
            //Process question level termination & form unique number scan parameters
            $is_process_termination = $input['is_process_termination'] ?? null;
            $audit_duration = $input['audit_duration'] ?? null;
            $form_unique_number = $input['form_unique_number'] ?? null;

            //Secondary form & NC closure form submission
            $linked_mainaudit_id = $input['linked_mainaudit_id'] ?? null;
            $is_secondary_audit = $input['is_secondary_audit'] ?? null;
            $nc_id = $input['nc_id'] ?? null;
            $nc_audit_id = $input['nc_audit_id'] ?? null;
            $is_open_url = $input['is_open_url'] ?? null;
            
            //Get checksheet data
            $formdata = $this->getFormDetails($fvf_main_form_id);
            
            //Check secondary form already audited when multiple submission not allowed
            $this->checkSecondaryFormSubmission($formdata, $input);

            //De-code Question Answer JSON
            $form_answer_array = json_decode($form_answer_json); // dataformat array object

            //Validated submission data in case External Api answer type Exists and Api validation flag enabled
            $findSectionID = $form_answer_array[0]->fvf_section_id;
            $this->validateExternalApi($formdata, $input, $findSectionID);

            //(Resource & Model Selection Mapping check on submit)
            $this->checkSoftInterlock($formdata, $form_answer_array);

            //Upload signature of auditor Note) base64 upload removed
            if(isset($_FILES['auditor_signature']) && $_FILES['auditor_signature']):
                $auditSignature = $this->uploadSignature($_FILES['auditor_signature']);
            endif;

            //Check is new(fresh) audit
            $isFreshAudit = !$fvf_main_audit_id ? 1 : 0;

            //Begin transction of audit submission
            $this->db->trans_start();

            //Fresh audit submission code start based on commit & rollback
            if($isFreshAudit){

                $current_datetime = CURRENT_DATETIME;

                //Store Plant & Site ID based on area or resource ID
                $plant_id = "";
                $site_id = "";
                if ($area_id || $resource_id):
                    $this->getPlantAndSiteIds($area_id, $resource_id, $plant_id, $site_id);
                endif;

                //@kiran@15052024#arealevelapprovalcheck - Check user type for area level approval
                $approval_type = $this->getApprovalType($input['area_id'], $formdata);
                //End@kiran@15052024

                //@gunjan@11092024 - Add platform_type parameter in main audit table where 1:Web , 2:Android , 3:Iphone
                $platform_type = $this->getPlatformType();

                // Find schedule for today
                $this->findScheduleForToday($input,$fvf_schedule_id,$fvf_schedule_interval_id);

                //Find Current active shift
                if($fvf_schedule_id):
                    $shiftTime = $this->findActiveShiftTime($module_id,$fvf_schedule_id);
                    if($shiftTime):
                        $current_datetime = $shiftTime;
                    endif;
                endif;

                $insert_audit = array(
                    "user_id"=>$user_id,
                    "fvf_main_form_id"=>$fvf_main_form_id,
                    "module_id"=>$module_id,
                    "sku_id"=>$sku_id ? $sku_id : 0,
                    "site_id"=>$site_id ? $site_id : 0,
                    "plant_id"=>$plant_id ? $plant_id : 0,
                    "area_id"=>$area_id ? $area_id : 0,
                    "line_id"=>$line_id ? $line_id : 0,
                    "resource_id"=>$resource_id ? $resource_id : 0,
                    "resource_question"=>$resource_question ?? NULL,
                    "auditor_signature"=>$auditSignature ?? '',
                    "fvf_schedule_id"=>$fvf_schedule_id,
                    "is_draft_save"=>$fvf_section_id ? ($isDraft?1:0) : 0, //@mitesh-saveasdraft
                    "form_resource"=>$form_resource ? $form_resource : null,
                    "form_material"=>$form_material ? $form_material : null,
                    "fvf_qrcode_id"=>$fvf_qrcode_id ? $fvf_qrcode_id : null,
                    "alarm_notification_id"=>$alarm_notification_id ?? 0,
                    "alarm_type"=>$alarm_type ?? null,
                    "subresource_question"=>$subresource_question ?? null,
                    "subresource_id"=>$subresource_id ?? 0,
                    "proxydate_question"=>$proxydate_question ?? null,
                    "sku_question"=>$sku_question ?? null,
                    "proxy_date"=>isset($proxy_date) && $proxy_date ? $proxy_date.date(' H:i:s') : $current_datetime,
                    "audit_duration"=>$audit_duration ? gmdate("H:i:s", $audit_duration) : NULL,
                    "form_unique_number"=>$form_unique_number ?? null,
                    "linked_mainaudit_id"=>$linked_mainaudit_id ? $linked_mainaudit_id : 0,
                    "is_secondary_audit"=>$is_secondary_audit ? $is_secondary_audit : 0,
                    "open_url_status"=>$is_open_url ? 1 : 0,
                    "approval_type"=>$approval_type,
                    "approve_status"=>0,
                    "platform_type"=>$platform_type ?? null,
                    "fvf_schedule_interval_id"=>$fvf_schedule_interval_id ?? null,
                    "fvf_schedule_id"=>$fvf_schedule_id ?? 0,
                    "is_schedule_audit"=>(!empty($fvf_schedule_id) && (int) $fvf_schedule_id !== 0) ? 1 : 0, //@mitesh@05102026#ScheduleVsNormalAudit
                    "nc_id" => $nc_id ?? null,
                    "nc_audit_id" => $nc_audit_id ?? null,
                    "created_at"=>$current_datetime,
                    "updated_at"=>$current_datetime
                );

                $fvf_main_audit_id = $this->Sitefunction->insertData("form_via_form_main_audits",$insert_audit);
                
                //Function check is there any database error
                $error = $this->db->error();
                if ($error['code'] !=0 || !$fvf_main_audit_id) {
                    $this->db->trans_rollback();
                    throw new Exception($error['message'] ? $error['message'] : 'Something went wrong with submission of audit.',0);
                }

                //Update auditID in schedule intervals table
                if($fvf_schedule_interval_id):
                    $this->Sitefunction->updateData("form_via_form_schedule_intervals","id",$fvf_schedule_interval_id,['audit_id'=>$fvf_main_audit_id]);

                    $scheduleIdData = $this->Sitefunction->getScheduleIdFromIntervalId($fvf_schedule_interval_id);
                    if($scheduleIdData)
                    {
                        //@mitesh@16122025#ProcessQueueForFvfCombined
                        $this->Sitefunction->addQueueForFvfScheduleCombined($scheduleIdData,'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi.php > auditSubmit_post');
                        //end@mitesh@16122025#ProcessQueueForFvfCombined
                    }
                endif;

            }else{
                $updateAuditData = [];
                $auditData = $this->db->table('form_via_form_main_audits')
                    ->select('fvf_main_audit_id')
                    ->where('fvf_main_form_id', $fvf_main_form_id)
                    ->where('fvf_main_audit_id', $fvf_main_audit_id)
                    ->limit(1)
                    ->get()
                    ->row();

                //Find audit_duration and add current section submission duration in existing entry
                if($audit_duration && $auditData->audit_duration):
                    $audit_duration_old = strtotime($auditData->audit_duration) - strtotime('TODAY');
                    $audit_duration_final = $audit_duration_old + $audit_duration;
                    $audit_duration_new = gmdate("H:i:s",$audit_duration_final);
                    $updateAuditData['audit_duration'] = $audit_duration_new;
                endif;
            }

            //@kiran@16082024#processcategoryaudit - Process categorization to be inserted audits level
            $processCategorizationColorValue = false;
            $processCategorizationAuditData = false;
            $isProcessCateNode = $this->Sitefunction->fetchDataSingleRow("form_via_form_node_connector", array("left_node_id" => $fvf_main_form_id, "nodeName" => 'withdraw'),'fvf_node_connector_id');
            //End

            //Answer Data Submission Code started
            $answerInsertArray = [];
            $answerUpdateArray = [];
            
            foreach ($form_answer_array as $keys => $vsection) {
                
                $fvf_section_id_loop = $vsection->fvf_section_id;
                $fvf_section_name = $vsection->fvf_section_name;
                $is_repeat_section = $vsection->is_repeat_section ? $vsection->is_repeat_section :0;
                $questionArray = $vsection->question_array;

                foreach ($questionArray as $keyq => $repeatQuestionArray) {
                    
                    $section_repeat_id = $keyq;

                    foreach($repeatQuestionArray as $keya => $vquestion) {
                    
                        if (!$vquestion->answer && $vquestion->answer !== 0) :
                            $is_continue = 1;
                            if (in_array($vquestion->fvf_main_field_type, ["no_answer_type", "SpecialBarcode", "Attachment"]) || $is_process_termination == 1 || $vquestion->is_na) {
                                $is_continue = null;
                            }
                            if ($is_continue) continue;
                        endif;
                        $vquestion->answer = isset($vquestion->is_na) && $vquestion->is_na ? "" : $vquestion->answer;

                        if($vquestion->fvf_main_field_type == 'MultipleImage' && $vquestion->answer):
                            $vquestion->answer = implode(',',array_filter(explode(',',$vquestion->answer)));
                        endif;
                        if($vquestion->audit_temp_image):
                            $vquestion->audit_temp_image = implode(',',array_filter(explode(',',$vquestion->audit_temp_image)));
                        endif;

                        //NC marked
                        $task_responsibility_id = 0;
                        $task_target_date = '0000-00-00';
                        $task_assigned_at = '0000-00-00 00:00:00';
                        $task_status = 0;
                        $workflow_type = 0;
                        $workflow_userids = NULL;
                        $workflow_ncform_id = NULL;
                        if($vquestion->is_nc_marked):
                            $workflow_type = $vquestion->workflow_type ?? $workflow_type;
                            $task_responsibility_id = $vquestion->task_responsibility_id ?? $task_responsibility_id;
                            $task_target_date = $vquestion->task_target_date ?? $task_target_date;
                            $task_assigned_at = CURRENT_DATETIME;
                            $task_status = 1;
                            $workflow_ncform_id = $vquestion->workflow_ncform_id ?? $workflow_ncform_id;
                            if($workflow_type && $task_responsibility_id):
                                $workflow_userids = $task_responsibility_id;
                            endif;
                        endif;
                        
                        //Don't who used this columna and who added
                        $requireYearMonth = date('Y',strtotime('-1 month')).'-'.date('m',strtotime('-1 month'));

                        //Location ID Store for Resource Answer
                        $location_id_answer = $vquestion->fvf_main_field_type == 'Resource' ? $vquestion->fvf_main_field_option_id : 0;

                        $insertAnsArray = array(
                            "user_id"=> $user_id,
                            "fvf_main_form_id"=> $fvf_main_form_id,
                            "fvf_main_audit_id"=> $fvf_main_audit_id,
                            "fvf_main_field_id"=> $vquestion->fvf_main_field_id,
                            "fvf_main_field_name"=> $vquestion->fvf_main_field_name,
                            "fvf_main_field_type"=> $vquestion->fvf_main_field_type,
                            "answer"=> ($vquestion->answer !== '') ? $vquestion->answer : '',
                            "answer_image"=> $vquestion->audit_temp_image ?? '',
                            "answer_remark"=> $vquestion->answer_remark ?? '',
                            "fvf_main_field_option_id"=> $vquestion->fvf_main_field_option_id ?? 0,
                            "answer_option_value"=> $vquestion->fvf_main_field_option_value ?? '',
                            "is_nc_marked"=> $vquestion->is_nc_marked ? 1 : 0,
                            "marked_nc_type"=> $vquestion->marked_nc_type ?? 0,
                            "nc_remark"=> $vquestion->nc_remark ?? '',
                            "fvf_section_id"=> $fvf_section_id_loop ? $fvf_section_id_loop : 0,
                            "fvf_section_name"=> $fvf_section_name ? $fvf_section_name : "",
                            "is_value"=> $vquestion->is_value ?? NULL,
                            "section_repeat_id"=> $section_repeat_id,
                            "is_rnc"=> $vquestion->is_rnc ?? 0,
                            "is_improvement"=> $vquestion->is_improvement ?? 0,
                            "answer_number_value"=> $vquestion->answer_number_value ?? null,
                            "answer_attachment"=> $vquestion->answer_attachment ?? null,
                            "is_na"=> $vquestion->is_na ? 'NA' : null,
                            "linked_mainaudit_id"=> $linked_mainaudit_id ? $linked_mainaudit_id : 0,
                            "is_secondary_audit"=> $is_secondary_audit ? $is_secondary_audit : 0,
                            "monthyear" => $requireYearMonth,
                            "location_latlong"=> $vquestion->location_latlong,
                            "location_id"=> $location_id_answer,
                            "task_responsibility_id"=> $task_responsibility_id,
                            "task_target_date"=> $task_target_date,
                            "task_assigned_at"=> $task_assigned_at,
                            "task_status"=> $task_status,
                            "workflow_type"=> $workflow_type,
                            "workflow_userids"=> $workflow_userids,
                            "workflow_ncform_id"=> $workflow_ncform_id,
                            "is_draft_answer"=> $isDraft == 1 ? 1 : 0,
                            "updated_at"=> CURRENT_DATETIME
                        );

                        //UPDATE audit if answer id available
                        if(isset($vquestion->fvf_main_ans_id) && $vquestion->fvf_main_ans_id):
                            $insertAnsArray['created_at'] = CURRENT_DATETIME;
                            $this->Sitefunction->updateData("form_via_form_main_audit_answers","fvf_main_ans_id",$vquestion->fvf_main_ans_id,$insertAnsArray);
                            $insertedID = $vquestion->fvf_main_ans_id;
                        else:
                            $insertedID = $this->Sitefunction->insertData("form_via_form_main_audit_answers",$insertAnsArray);
                            $vquestion->fvf_main_ans_id = $insertedID;
                        endif;
                        
                        //Check if the query failed
                        if(!$insertedID):
                            // If any query fails, rollback the transaction and exit the loop
                            $this->db->trans_rollback();
                            $error = [
                                'status' => 'error',
                                'message' => 'Something went wrong with database operation.'
                            ];
                            $this->response($error, 500);
                        endif;

                        //Relational Question (Hide Question) for Dropdown
                        if($vquestion->fvf_main_field_type == 'Dropdown' && $vquestion->option_question_answer && $vquestion->fvf_main_ans_id):
                            $insertHideQn = [];
                            foreach($vquestion->option_question_answer as $opquestion):
                                $hideQnAnswer = ($opquestion->fvf_main_op_quest_answer !=='') ? $opquestion->fvf_main_op_quest_answer : "";
                                $insertHideQn = array(
                                    'user_id'=>$user_id,
                                    'fvf_main_ans_id'=>$vquestion->fvf_main_ans_id,
                                    'opt_question_id'=>$opquestion->opt_question_id,
                                    'opt_question_name'=>$opquestion->opt_question_name,
                                    'answer_type'=>$opquestion->answer_type,
                                    'fvf_main_op_quest_answer'=>$hideQnAnswer,
                                    'fvf_main_op_quest_answer_remark'=>$opquestion->fvf_main_op_quest_answer_remark ?? '',
                                    'is_value'=>$opquestion->is_value ?? NULL,
                                    'created_at'=>CURRENT_DATETIME
                                );
                                $dataHideExist = $this->Sitefunction->fetchDataSingleRow    
                                ("form_via_form_main_opt_quest_audits", array(
                                    "user_id"=>$user_id,
                                    "fvf_main_ans_id"=>$vquestion->fvf_main_ans_id,
                                    "opt_question_id"=>$opquestion->opt_question_id,
                                ),"fvf_main_op_quest_audit_id");
                                if($dataHideExist):
                                    $isSuccess = $this->Sitefunction->updateData("form_via_form_main_opt_quest_audits","fvf_main_op_quest_audit_id",$dataHideExist->fvf_main_op_quest_audit_id,$insertHideQn);
                                    if($isSuccess):
                                        $insertedHideID = $dataHideExist->fvf_main_op_quest_audit_id;
                                    endif;
                                else:
                                    $insertedHideID = $this->Sitefunction->insertData("form_via_form_main_opt_quest_audits",$insertHideQn);
                                endif;

                                if(!$insertedHideID):
                                    $this->db->trans_rollback();
                                    $error = [
                                        'status' => 'error',
                                        'message' => 'Something went wrong with database operation - Hide.'
                                    ];
                                    $this->response($error, 500);
                                endif;
                            endforeach;
                        endif;

                        //@kiran@16082024#processcategoryaudit - Process categorization to be inserted audits level
                        if($insertAnsArray['answer'] !=='' && $isProcessCateNode && !$nc_id):
                            $formType = $formdata->linked_main_form ? 3 : 1;
                            $matchAnswer = $insertAnsArray['answer'];
                            $processCategoryData = $this->db->query(
                                'SELECT color_code FROM form_via_form_processcate_conditions WHERE left_form_id = ? AND left_form_type = ? AND process_type = 1 AND question_id = ? AND answer_value = ? LIMIT 1',
                                array((int) $fvf_main_form_id, (int) $formType, (int) $insertAnsArray['fvf_main_field_id'], (string) $matchAnswer)
                            )->row();
                            if($processCategoryData) {
                                $processCategorizationAuditData = json_encode(array("audit_id"=>$fvf_main_audit_id,"answer_id"=>$vquestion->fvf_main_ans_id,"answer"=>$insertAnsArray['answer']));
                                $processCategorizationColorValue = $processCategoryData->color_code;
                            }
                        endif;
                        //End@kiran
                    }
                }
            }

            //Check Is section wise audit submission
            $isAuditFinalSubmit = 0;
            $next_section_id = '';
            if($fvf_section_id && !$isDraftSave):
                $isAllSectionDone = $this->checkAllSectionSubmitted($fvf_main_form_id,$fvf_main_audit_id);
                if($isAllSectionDone):
                    //Check is there any question in draft IF yes then consider audit as draft audit
                    $checkDraftAnswer = $this->db->query("SELECT fvf_main_ans_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$fvf_main_audit_id} AND is_draft_answer = 1 AND deleted_at = '0000-00-00 00:00:00'");
                    if($checkDraftAnswer->num_rows() == 0):
                        $isAuditFinalSubmit = 1; // Change audit status from Draft to Audit Done
                    endif;
                endif;
                $updateAuditData['is_draft_save'] = !$isAuditFinalSubmit ? 1 : 0; //1 as Draft audit
                $updateAuditData['updated_at'] = CURRENT_DATETIME;
                
                if($formdata->is_section_wise_audit == 1 && $formdata->is_section_show != 1):
                    $next_section_id = $this->findNextSection($fvf_main_form_id,$fvf_main_audit_id,$user_id);
                endif;
            else:
                $isAuditFinalSubmit = 1;
            endif;

            //Check is alarm closure audit
            if($alarm_notification_id && $alarm_type == "alarm_audit"):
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
            endif;
            
            //Check is nc_id based closure form audit
            if($nc_id):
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
                        $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi.php > auditSubmit_post > For NC');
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
            endif;

            //Check is SKU based planning audit
            if($formdata->is_sku_planning && $sku_id):
                $this->insertModelPlanningData(array("sku_id"=>$sku_id,"resource_id"=>$resource_id));
            endif;

            //Generate Audit QR-code
            $this->generateAuditQR($fvf_main_audit_id);

            //@kiran@16082024#processcategoryaudit
            if($processCategorizationColorValue):
                if(!$linked_mainaudit_id):
                    //Main form audit
                    $updateAuditData['process_cate_auditcolor'] = $processCategorizationColorValue;
                    $updateAuditData['process_cate_auditdata'] = $processCategorizationAuditData;
                else:
                    //Secondary form-audit
                    $updateCateAudit = array("process_cate_auditcolor"=>$processCategorizationColorValue,"process_cate_auditdata"=>$processCategorizationAuditData);
                    $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$linked_mainaudit_id,$updateCateAudit);
                endif;
            endif;
            //end@kiran

            //Audit Data update
            if(!empty($updateAuditData)):
                $isSuccess = $this->Sitefunction->updateData("form_via_form_main_audits","fvf_main_audit_id",$fvf_main_audit_id,$updateAuditData);
                if(!$isSuccess):
                    $this->db->trans_rollback();
                    throw new Exception($error['message'] ? $error['message'] : 'Something went wrong with submission of audit.',0);
                endif;
            endif;
            
            //@kiran@01072024#botApiImplementation - Call bot api after audit submit
            if($isAuditFinalSubmit):
                $this->load->model("v3/BotModel");
                if($linked_mainaudit_id && !$nc_id):
                    $ncAuditQry = "SELECT nc_id FROM form_via_form_main_audits  WHERE (nc_id IS NOT NULL OR nc_id !=0) AND fvf_main_audit_id = $linked_mainaudit_id AND deleted_at = '0000-00-00 00:00:00'";
                    $ncData = $this->db->query($ncAuditQry)->row();
                    $nc_id = $ncData && $ncData->nc_id ? $ncData->nc_id : $nc_id;
                endif;
                $argb = array("form_id"=>$fvf_main_form_id,"audit_id"=>$fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"nc_id"=>$nc_id);
                $this->BotModel->auditSubmitBotApi($argb);
            endif;
            //End@kiran@01072024#botApiImplementation

            //Audit Submission done (Final submit)
            $this->db->trans_commit();

            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($fvf_main_audit_id,'application/controllers/api/v4/formviaform/FormAuditSubmissionControllerApi.php > auditSubmit_post');
            //end@mitesh@16122025#ProcessQueueForFvfCombined

            $returnData = (object) array(
                "fvf_main_audit_id" => (string)$fvf_main_audit_id,
                "linked_mainaudit_id" => $linked_mainaudit_id ? $linked_mainaudit_id : '',
                "is_final_audited" => $isAuditFinalSubmit,
                "next_section_id" => $next_section_id ?? 0,
                "is_section_show" => $formdata->is_section_show,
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
    private function checkSoftInterlock($formdata,$answerJson){
        if($formdata->is_soft_interlock) {
            
            $form_id = $formdata->fvf_main_form_id;

            $resourceField = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields",array("fvf_main_form_id"=>$form_id,"qrcode_type" => 'resource'),"fvf_main_field_id,fvf_section_id");
            if(empty($resourceField)){
                $response = [
                    'status' => 'error',
                    'message' => 'Resource Question not found.'
                ];
                $this->response($response, 403);
            }
            $modelField = $this->Sitefunction->fetchDataSingleRow("form_via_form_main_fields",array("fvf_main_form_id"=>$form_id,"qrcode_type" => 'model'),"fvf_main_field_id,fvf_section_id");
            if(empty($modelField)){
                $response = [
                    'status' => 'error',
                    'message' => 'Model Question not found.'
                ];
                $this->response($response, 403);
            }
    
            $model_section_key = array_search($modelField->fvf_section_id, array_column($answerJson, 'fvf_section_id'));
            $model_field_key = array_search($modelField->fvf_main_field_id, array_column($answerJson[$model_section_key]->question_array[0], 'fvf_main_field_id'));
            $model_id = $answerJson[$model_section_key]->question_array[0][$model_field_key]->answer;
            if(empty($model_id)):
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any mapping exists with scanned model.'
                ];
                $this->response($response, 403);
            endif;
    
            $resource_section_key = array_search($resourceField->fvf_section_id, array_column($answerJson, 'fvf_section_id'));
            $resource_field_key = array_search($resourceField->fvf_main_field_id, array_column($answerJson[$resource_section_key]->question_array[0], 'fvf_main_field_id'));
            $resource_id = $answerJson[$resource_section_key]->question_array[0][$resource_field_key]->answer;
            if(empty($model_id)):
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any mapping exists with scanned machine.'
                ];
                $this->response($response, 403);
            endif;
    
            $planning_data =$this->db->query("SELECT tm.resource_ids,tp.location_id FROM tbl_mould_planning tm JOIN tbl_production_planning tp ON tp.mould_id = tm.mould_id WHERE tm.mould_id = ".$model_id."  ORDER BY tp.id DESC LIMIT 0,1")->row();
            if(!$planning_data):
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any planning exists against scanned model.'
                ];
                $this->response($response, 403);
            endif;
    
            if( !in_array($resource_id, explode(',', $planning_data->resource_ids)) || !($planning_data->location_id == $resource_id)) :
                $response = [
                    'status' => 'error',
                    'message' => 'There are not any planning exists against scanned model & machine.'
                ];
                $this->response($response, 403);
            endif;
        }
    }
    private function getPlantAndSiteIds(&$area_id,&$resource_id,&$site_id,&$plant_id){
        if (!$area_id && $resource_id) {
            $resourceData = $this->Sitefunction->fetchData("locations", ["location_id" => $resource_id], "department_id")[0] ?? '';
            $area_id = $resourceData->department_id;
        }
        $areaData = $this->Sitefunction->fetchData("departments", ["department_id" => $area_id], "plant_id")[0] ?? '';
        $plantData = $this->Sitefunction->fetchData("plants", ["plant_id" => $areaData->plant_id ?? 0], "plant_id,site_id")[0] ?? '';
        if ($plantData) {
            $site_id = $plantData->site_id;
            $plant_id = $plantData->plant_id;
        }
    }
    private function getApprovalType($areaId, $formdata) {
        $approvalType = 0;
        if ($areaId > 0) {
            $areaLevelApr = $this->db->query("SELECT id FROM user_areas WHERE area_id = " . $areaId . " AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver' AND deleted_at = '0000-00-00 00:00:00') LIMIT 1")->row();
            if ($areaLevelApr) {
                $approvalType = 1; // Area level
            }
        }
        if (!$approvalType && !empty($formdata->approver_users)) {
            $approvalType = 2; // Approver Node level
        }
        if (!$approvalType) {
            $approvalType = $this->Sitefunction->fetchData("form_via_form_main_approvers", ["form_id" => $formdata->fvf_main_form_id], 'id')[0] ? 3 : $approvalType;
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
        $platformType = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm
        return $platformType;
    }
    private function findScheduleForToday($input, &$fvf_schedule_id, &$fvf_schedule_interval_id) {
        //@mitesh@05102026#ScheduleVsNormalAudit - Web My Forms audits stay off the schedule. Mobile clients that omit the flag still auto-link.
        $this->load->model("FormViaFormScheduleModel");
        if ($this->FormViaFormScheduleModel->shouldStoreAsNormalAudit(
            $input['is_schedule_audit'] ?? null,
            $fvf_schedule_id,
            $this->getPlatformType()
        )) {
            $fvf_schedule_id = 0;
            $fvf_schedule_interval_id = null;
            return;
        }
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
        try{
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
            return false;
        }catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }

    function checkAllSectionSubmitted($form_id,$audit_id){
        try{
            //@mitesh@11082026#AuditableSectionsForDraftFinalize - Same auditable-section set as FormViaFormMainModel::checkAuditedSections (exclude orphan subs + main shells with active children)
            $this->db->select("
                (SELECT COUNT(DISTINCT a.fvf_section_id)
                FROM form_via_form_main_audit_answers a
                INNER JOIN form_via_form_main_sections s ON s.fvf_section_id = a.fvf_section_id
                WHERE a.fvf_main_audit_id = {$audit_id}
                AND a.deleted_at = '0000-00-00 00:00:00'
                AND s.fvf_main_form_id = {$form_id}
                AND s.is_hide_section = 0
                AND s.deleted_at = '0000-00-00 00:00:00'
                AND (
                    s.parent_section_id IS NULL
                    OR s.parent_section_id = 0
                    OR EXISTS (
                        SELECT 1 FROM form_via_form_main_sections p
                        WHERE p.fvf_section_id = s.parent_section_id
                        AND p.fvf_main_form_id = s.fvf_main_form_id
                        AND p.deleted_at = '0000-00-00 00:00:00'
                    )
                )
                AND NOT EXISTS (
                    SELECT 1 FROM form_via_form_main_sections ss
                    WHERE ss.parent_section_id = s.fvf_section_id
                    AND ss.fvf_main_form_id = s.fvf_main_form_id
                    AND ss.deleted_at = '0000-00-00 00:00:00'
                )) AS total_audited_section,
                (SELECT COUNT(DISTINCT s.fvf_section_id) 
                FROM form_via_form_main_sections s
                WHERE s.fvf_main_form_id = {$form_id}
                AND s.is_hide_section = 0 
                AND s.deleted_at = '0000-00-00 00:00:00'
                AND s.fvf_section_id IN (
                    SELECT fvf_section_id 
                    FROM form_via_form_main_fields 
                    WHERE fvf_main_form_id = {$form_id} 
                    AND deleted_at = '0000-00-00 00:00:00' 
                    AND (is_hide_question = 0 OR is_hide_question IS NULL))
                AND (
                    s.parent_section_id IS NULL
                    OR s.parent_section_id = 0
                    OR EXISTS (
                        SELECT 1 FROM form_via_form_main_sections p
                        WHERE p.fvf_section_id = s.parent_section_id
                        AND p.fvf_main_form_id = s.fvf_main_form_id
                        AND p.deleted_at = '0000-00-00 00:00:00'
                    )
                )
                AND NOT EXISTS (
                    SELECT 1 FROM form_via_form_main_sections ss
                    WHERE ss.parent_section_id = s.fvf_section_id
                    AND ss.fvf_main_form_id = s.fvf_main_form_id
                    AND ss.deleted_at = '0000-00-00 00:00:00'
                )) AS total_section"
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
    function generateAuditQR($audit_id){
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
    function findNextSection($form_id,$audit_id,$user_id){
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
    function insertModelPlanningData($data){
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
    
    function isValidJson($string,$return_data=false){
        $data = json_decode($string, true);
        $error = json_last_error();
        if ($error === JSON_ERROR_NONE) {
            $isValid = true;
            foreach ($data as $section) {
                if (!isset($section['fvf_section_id']) || !isset($section['fvf_section_name']) || !isset($section['question_array'])) {
                    $isValid = false;
                    break;
                }
                foreach ($section['question_array'] as $question) {
                    foreach ($question as $field) {
                        if (!isset($field['fvf_main_field_id']) || !isset($field['fvf_main_field_name']) || !isset($field['fvf_main_field_type']) || !isset($field['answer'])) {
                            $isValid = false;
                            break;
                        }
                        if (empty($field['fvf_main_field_id']) || empty($field['fvf_main_field_name']) || empty($field['fvf_main_field_type']) || ($field['answer'] === '' && !$field['is_na']) ) {
                            $isValid = false;
                            break;
                        }
                        if(in_array($field['fvf_main_field_type'],['Dropdown','Radio','Checkbox','sku','Resource','Material','User'])):
                            if(!$field['fvf_main_field_option_id']):
                                $isValid = false;
                                break;
                            endif;
                        endif;
                        if($field['is_nc_marked']):
                            if(!$field['task_responsibility_id'] && (!$field['workflow_userids'] || !$field['workflow_type'])):
                                $isValid = false;
                                break;
                            endif;
                        endif;
                    }
                }
            }
            return $isValid ? ($return_data ? $data : true) : false;
        } else {
            return false;
        }
    }
    function isValidInfraJson($string){
        $data = json_decode($string, true);
        $error = json_last_error();
        if ($error === JSON_ERROR_NONE) {
            return $data;
        } else {
            return false;
        }
    }
    function uploadSignature($file){
        try{
            $pathext = $file['name'];
            $ext = pathinfo($pathext, PATHINFO_EXTENSION);
            $signature_image_name = strtotime(CURRENT_DATETIME).".".$ext;
            $upload_path = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/auditor_signature/";
            return $this->ImageUpload->file_upload($upload_path,'auditor_signature');
        }catch (Exception $e) {
            $error = [
                'status' => 'error',
                'message' => $e->getMessage()//$e->getLine()
            ];
            $this->response($error, 500);
        }
    }
}
?>