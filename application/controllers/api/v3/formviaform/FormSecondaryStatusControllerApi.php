<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';

class FormSecondaryStatusControllerApi extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_audit_model');
    }

    public function secondaryStatus_post()
    {
        /*
            -   Store secondary form audit status 
            -   Check If-block based conditions
            -   Check Process-termination
            -   Check user in assigned users
        */

        try {

            $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
            $is_edit_mode = $this->input->post('is_edit_mode'); //@kiran@19052025 - Passed on audit answer edit

            $param_req = ['fvf_main_audit_id', 'user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req,'post');
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization(1);
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            //@kiran@14072025 - Stop ifblock api call for android/iOS (intentional):
            // Mobile already triggers ifblock from audit submit API via fnIfblockApiCall (callAPI sends X-Platform-Type: 1).
            // Do NOT write ifblock_status=skipped here — that would overwrite success already logged from submit.
            $platform_type = getHeaderDataByName("platform_type");//@kiran@29012026#headernamechangephpfpm
            if(in_array($platform_type,[2,3])){ //1 : web , 2 : android , 3 : iOS , 4 : Bot
                $response = [
                    'status' => 'success',
                    'message' => 'Skipped api call for android',
                    'Root'=> []
                ];
                $this->response($response, 200);
            }
            //end@kiran@14072025

            $this->db->select('a.fvf_main_form_id, a.fvf_main_audit_id, a.fvf_main_audit_id, a.is_secondary_audit, a.linked_mainaudit_id,f.linked_main_form,a.nc_id,f.company_id');
            $this->db->from('form_via_form_main_audits a');
            $this->db->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id');
            $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
            $this->db->where('a.is_draft_save', 0);
            $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
            //$this->db->where('a.nc_id', NULL);//@kiran@12062024#ncClosureworkflow - NC closure form workflow trigger commented line
            $query = $this->db->get();
            $auditData = $query->row();
            if(!$auditData):
                //@kiran@28072026
                $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                    'ifblock_called_at' => CURRENT_DATETIME,
                    'ifblock_status' => 'failed',
                    'ifblock_skip_reason' => 'Audit not found or deleted or draft save'
                ]);
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            //@kiran@30072024#ncsecondaryclosure
            $nc_answer_id = 0;
            if($auditData->nc_id):
                $nc_answer_id = $auditData->nc_id ? $auditData->nc_id : 0;
            endif;
            if($auditData->linked_mainaudit_id):
                $isNCsecondary = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id"=>$auditData->linked_mainaudit_id],"nc_id")[0] ?? false;
                $nc_answer_id = $isNCsecondary->nc_id ? $isNCsecondary->nc_id : 0;
            endif;
            //end

            $main_form_id = $auditData->linked_main_form ? $auditData->linked_main_form : $auditData->fvf_main_form_id;
            $main_audit_id = $auditData->linked_mainaudit_id ? $auditData->linked_mainaudit_id : $auditData->fvf_main_audit_id;
            //@kiran@10112025 - after submitting the main form, all the attached secondary forms did not trigger in the task to me section.as you can see in the screen shot that the workflow has a lot of secondary forms, but none of them were triggered (Error : Subquery returns more than 1 row error Fixed by adding order by and limit 1)
            $this->db->select("nd.fvf_main_form_id,nd.left_node_id,nd.typeID, (SELECT nodeName FROM form_via_form_node_connector WHERE left_node_id = {$auditData->fvf_main_form_id} AND fvf_main_form_id = {$main_form_id} AND node2 = nd.node1 AND deleted_at = '0000-00-00 00:00:00' ORDER BY fvf_node_connector_id ASC LIMIT 1) AS check_previous_node");
            $this->db->from('form_via_form_node_connector nd');
            $this->db->where('nd.left_node_id', $auditData->fvf_main_form_id);
            $this->db->where('nd.fvf_main_form_id', $main_form_id);
            $this->db->where('nd.nodeName', 'secondary_form');
            $query = $this->db->get();
            $forms = $query->result();

            //@kiran@110124-No secondaryform exits
            if(empty($forms)){
                //@kiran@28072026 - ifblock API executed (no secondary to enable)
                $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                    'ifblock_called_at' => CURRENT_DATETIME,
                    'ifblock_status' => 'success'
                ]);
                //@kiran@14052025 - Flowy level bot call on IFblock API //@kiran@19052025 - Passed on audit answer edit
                if(!$is_edit_mode){
                    $this->callFormLevelBot($auditData);
                }
                //end
                $response = [
                    'status' => 'error',
                    'message' => 'No secondary form found'
                ];
                $this->response($response, 404);
            }

            $answersar = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array('fvf_main_audit_id'=>$fvf_main_audit_id),"fvf_main_ans_id,fvf_main_field_name,fvf_main_field_id,answer");

            /*Deviation-forms*/
            $deviationFormIds = [];
            $form_conditions = [];
            foreach ($forms as $item):
                if ($item->check_previous_node === 'deviation'):
                    $deviationFormIds[] = $item->typeID;
                endif;
            endforeach;

            $conditiongroupar = [];
            if(!empty($deviationFormIds)):
                $this->db->select("id,left_form_id,right_form_id,left_form_type,question_id,answer_value,operator,unique_id,if_block_users");
                $this->db->where_in("right_form_id",$deviationFormIds);
                $this->db->where("right_form_type",3);
                $this->db->where("deleted_at",null);#ifblocksoftdelete - Feature - 398248 - Add soft delete for if-block conditions

                // Add a CASE statement for dynamic ordering - @mitesh@26042025 - PPAP server secondary form issue fixing
                $this->db->order_by(
                    "CASE WHEN if_block_users IS NULL OR if_block_users = '' THEN id ELSE NULL END", 
                    "DESC"
                );

                //$this->db->order_by("id","desc");//@kiran@22042025 - Bug Fix: Clone Issue with Multiple IfBlock Conditions Affecting IfBlock Status for Users
                $res = $this->db->get("form_via_form_if_blocks");
                $form_conditions = $res->result();

                foreach ($form_conditions as $item):
                    $conditiongroupar[$item->right_form_id][$item->unique_id][] = $item;
                endforeach;

            endif;
            /*End*/

            /*Termination-conditions*/
            $is_terminationflow = $this->Sitefunction->fetchData("form_via_form_node_connector",array("nodeName"=>'non-conformity',"fvf_main_form_id"=>$main_form_id),"fvf_main_form_id")[0] ?? "";
            if($is_terminationflow):
                $terminationconditions = $this->Sitefunction->fetchData("form_via_form_processcate_conditions",array("left_form_id"=>$auditData->fvf_main_form_id,"process_type"=>2));
            endif;
            /*End*/

            $insert_bulkar = [];

            //@kiran@09052024#ifblocktriggereditaudit - Trigger the IF block after editing the main form OR secondary form. Add a condition to trigger the block only when any of the right form linked to the main left form is not audited.
            $is_edit_mode = $this->input->post('is_edit_mode');
            if($is_edit_mode == 1):
                $formIDs = array_map(function($obj) {
                    return $obj->typeID;
                }, $forms);
                $this->db->select("fvf_main_audit_id");
                $this->db->from("form_via_form_main_audits");
                $this->db->where("linked_mainaudit_id",$main_audit_id);
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $this->db->where_in("fvf_main_form_id",$formIDs);
                $res = $this->db->get();
                if($res->num_rows() > 0):
                    //@kiran@28072026
                    $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                        'ifblock_called_at' => CURRENT_DATETIME,
                        'ifblock_status' => 'skipped',
                        'ifblock_skip_reason' => 'You cannot change the workflow once one of the relational forms is submitted'
                    ]);
                    $response = [
                        'status' => 'success',
                        'message' => 'You cannot change the workflow once one of the relational form submitted',
                        'Root'=> $data
                    ];
                    $this->response($response, 200);
                endif;
            endif;
            //End

            $next_form_json = []; //@kiran@20032025 - #findnextformidbot - In airflow config, Next form id needs to be sent
        
            foreach($forms as $form){

                $current_formid = $form->typeID;

                //@kiran@25012024- Remove disabled and deleted forms
                $formData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$current_formid,"deleted_at"=>"0000-00-00 00:00:00","fvf_main_form_status"=>0),"fvf_main_form_id,assigned_users")[0] ?? false;
                if(!$formData):
                    continue;
                endif;

                /*Termination-check*/
                $is_terminate = 0;
                if(!empty($terminationconditions)):
                    foreach($terminationconditions as $item):
                        $tm_answer_value = $item->answer_value;
                        $tm_condition_qn_id = $item->question_id;
                        /*$qnanswerData = array_reduce($answersar, function ($carry, $item) use ($tm_condition_qn_id) {
                            if ($item->fvf_main_field_id == $tm_condition_qn_id) { return $item; }
                            return $carry;
                        }, null);*/
                        //@kiran@03032026 - FR - Multiple Secondary forms to be trigger on repeat questions for Mondelez
                        $qnanswerData = array_reduce($answersar, function ($carry, $item) use ($tm_condition_qn_id, $tm_answer_value) {
                            if ($item->fvf_main_field_id == $tm_condition_qn_id && $item->answer == $tm_answer_value) { return $item; }
                            return $carry;
                        }, null);
                        //end@kiran@03032026
                        if($qnanswerData->answer !=='' && $qnanswerData->answer === $tm_answer_value):
                            $is_terminate = 1;
                        endif;
                    endforeach;
                elseif($is_terminationflow):
                    $previous_data = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$main_audit_id,"form_id"=>$form->left_node_id),"is_terminate,id")[0] ?? "";
                    if($previous_data):
                        $is_terminate = $previous_data->is_terminate ?? 0;
                    endif;
                endif;
                /*End*/

                //@kiran@05022025 -  If the previous node is equal to 'deviation,' enable the form for all assigned users. Alternatively, if the previous node is 'deviation' and the if-block conditions are empty, also enable the form for all assigned users.
                if($form->check_previous_node !== 'deviation' || (is_array($conditiongroupar) && empty($conditiongroupar[$current_formid])) ):
                    $insert_data = array(
                        "audit_id"=>$main_audit_id,
                        "form_id"=>$current_formid,
                        "ifblock_id"=>0,
                        "ifblock_users"=>NULL,
                        "is_terminate"=>$is_terminate,
                        "is_auditable"=>1,
                        "ifblock_id"=>0,
                        "created_at"=>CURRENT_DATETIME
                    );
                    $alreadyData = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$insert_data['audit_id'],"form_id"=>$insert_data['form_id']),"id")[0] ?? "";
                    if(!$alreadyData){
                        $insert_bulkar[] = $insert_data;
                        //@kiran@20032025 - #findnextformidbot
                        if($insert_data['is_auditable'] == 1):
                            $next_form_json[] = (object)array(
                                "next_form_id"=>$insert_data['form_id'],
                                "form_users" => $formData->assigned_users
                            );
                        endif;
                        //end
                    }else{
                        $insert_data['id'] = $alreadyData->id;

                        //@kiran@20032025 - #ncassigntab_itc #findnextformidbot - To resolve the ITC multiple submission functionality, I have passed the next_form_id in the already audited entry.
                        if($insert_data['is_auditable'] == 1):
                            $next_form_json[] = (object)array(
                                "next_form_id"=>$insert_data['form_id'],
                                "form_users" => $formData->assigned_users
                            );
                        endif;
                        //end

                        $update_bulkar[] = $insert_data;
                    }
                    //@kiran@30072024#ncsecondaryclosure
                    if($nc_answer_id && !$insert_data['is_terminate']):
                        $nc_secondary_users = $formData->assigned_users;
                        $this->updateNCsecondaryusers($nc_answer_id,$nc_secondary_users);
                    endif;
                    //end@kiran@30072024#ncsecondaryclosure
                    continue;
                endif;

                $conditiongrouparNew = $conditiongroupar[$current_formid];

                $matchFound = false;
                $matchFoundData = false;
                foreach ($conditiongrouparNew as $uniqueId => $conditionalItem){
                    $matchCount = 0;
                    $conditionalItem[0]->operator = isset($conditionalItem[1]) ? $conditionalItem[1]->operator : 'AND';
                    $operator = $conditionalItem[0]->operator;
                    foreach ($conditionalItem as $condition) {
                        $answer_value = $condition->answer_value;
                        $condition_qn_id = $condition->question_id;
                        /*$qnanswerData = array_reduce($answersar, function ($carry, $item) use ($condition_qn_id) {
                            if ($item->fvf_main_field_id == $condition_qn_id) { return $item; }
                            return $carry;
                        }, null);*/
                        //@kiran@03032026 - FR - Multiple Secondary forms to be trigger on repeat questions for Mondelez
                        $qnanswerData = array_reduce($answersar, function ($carry, $item) use ($condition_qn_id, $answer_value) {
                            if ($item->fvf_main_field_id == $condition_qn_id && $item->answer == $answer_value) { return $item; }
                            return $carry;
                        }, null);
                        //end@kiran@03032026
                        if($qnanswerData->answer && $qnanswerData->answer == $answer_value):
                            $matchCount = $matchCount + 1;
                        endif;
                    }
                    if($matchCount > 0 && $operator == 'OR'):
                        $matchFound = true;
                        $matchFoundData = $conditionalItem;
                        break;
                    elseif($matchCount == count($conditionalItem) && $operator == 'AND'):
                        $matchFound = true;
                        $matchFoundData = $conditionalItem;
                        break;
                    endif;
                }
                
                $insert_data = array(
                    "audit_id"=>$main_audit_id,
                    "form_id"=>$current_formid,
                    "ifblock_id"=>$matchFound && $matchFoundData[0]->id ? $matchFoundData[0]->id : 0,
                    "ifblock_users"=>$matchFound && $matchFoundData[0]->if_block_users ? $matchFoundData[0]->if_block_users  : NULL,
                    "is_terminate"=>$is_terminate,
                    "is_auditable"=>$matchFound && $matchFoundData[0]->id ? 1 : 0,
                    "created_at"=>CURRENT_DATETIME
                );

                $alreadyData = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$insert_data['audit_id'],"form_id"=>$insert_data['form_id']),"id")[0] ?? "";
                if(!$alreadyData){
                    $insert_bulkar[] = $insert_data;
                    //@kiran@20032025 - #findnextformidbot
                    if($insert_data['is_auditable'] == 1):
                        $next_form_json[] = (object)array(
                            "next_form_id"=>$insert_data['form_id'],
                            "form_users" =>$insert_data['ifblock_users']
                        );
                    endif;
                    //end
                }else{
                    $insert_data['id'] = $alreadyData->id;
                    //@kiran@21102026 - #findnextformidbot - Pass next form id when the deviation status row already exists
                    if($insert_data['is_auditable'] === 1):
                        $next_form_json[] = (object)array(
                            "next_form_id"=>$insert_data['form_id'],
                            "form_users" =>$insert_data['ifblock_users']
                        );
                    endif;
                    $update_bulkar[] = $insert_data;
                }
                //@kiran@30072024#ncsecondaryclosure
                if($nc_answer_id && !$insert_data['is_terminate']):
                    $nc_secondary_users = $insert_data['ifblock_users'] ? $insert_data['ifblock_users'] : $formData->assigned_users;
                    $this->updateNCsecondaryusers($nc_answer_id,$nc_secondary_users);
                endif;
                //end@kiran@30072024#ncsecondaryclosure
            }
            
            if(!empty($insert_bulkar)):
                $this->db->insert_batch('form_via_form_ifblock_status', $insert_bulkar);
            endif;
            if(!empty($update_bulkar)):
                $this->db->update_batch('form_via_form_ifblock_status', $update_bulkar, 'id');
            endif;

            $this->softDeleteReassignedDraftAudits(
                $main_audit_id,
                $auditData->fvf_main_form_id,
                $insert_bulkar,
                isset($update_bulkar) ? $update_bulkar : []
            );

            //@kiran@20032025#botApiImplementation #findnextformidbot - In airflow config, Next form id needs to be sent
            /*$btnlocationID = 18; //Location Name - Find Next-formID (Audit Submit)
            $findBot = $this->Sitefunction->fetchDataSingleRow("modules_url",["button_url_type"=>'3',"is_button_location"=>$btnlocationID,"company_id"=>$auditData->company_id])?? false;
            if($findBot):
                $argb = array("form_id"=>$auditData->fvf_main_form_id,"audit_id"=>$auditData->fvf_main_audit_id,"audit_date"=>CURRENT_DATETIME,"id"=>$findBot->modules_url_id);
                $argb['next_form_json'] = $next_form_json ? json_encode($next_form_json) : '';
                $this->load->model("v3/BotModel");
                $this->BotModel->dynamicButtonBotApi($argb);
            endif;*/ //Code commented@kiran@15052025
            //End@@kiran@20032025#botApiImplementation #findnextformidbot

            //@kiran@14052025 - Flowy level bot call on IFblock API //@kiran@19052025 - Passed on audit answer edit
            //@kiran@28072026 - Mark ifblock success before bot
            $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                'ifblock_called_at' => CURRENT_DATETIME,
                'ifblock_status' => 'success'
            ]);
            if(!$is_edit_mode){
                $auditData->next_form_json = $next_form_json ? json_encode($next_form_json) : '';
                $this->callFormLevelBot($auditData);
            }
            //end

            $data = $auditData;
            $response = [
                'status' => 'success',
                'message' => 'Status updated successfully',
                'Root'=> $data
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            //@kiran@28072026
            if (!empty($fvf_main_audit_id)) {
                $this->Form_audit_model->upsertAuditTriggerLog($fvf_main_audit_id, [
                    'ifblock_called_at' => CURRENT_DATETIME,
                    'ifblock_status' => 'failed',
                    'ifblock_skip_reason' => 'Error in secondary status update'
                ]);
            }
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //@kiran@30072024#ncsecondaryclosure
    function updateNCsecondaryusers($nc_answer_id,$nc_secondary_users){
        //$this->db->query("UPDATE form_via_form_main_audit_answers SET nc_secondary_users = CONCAT(COALESCE(nc_secondary_users,''), ',{$nc_secondary_users}') WHERE fvf_main_ans_id = {$nc_answer_id}");
        $this->db->query("UPDATE form_via_form_main_audit_answers SET nc_secondary_users = CASE WHEN nc_secondary_users IS NULL THEN '{$nc_secondary_users}' ELSE CONCAT(nc_secondary_users, ',{$nc_secondary_users}') END WHERE fvf_main_ans_id = {$nc_answer_id}");

        $auditIdQueue = $this->Sitefunction->getAuditId($nc_answer_id);
        if($auditIdQueue)
        {
            //@mitesh@16122025#ProcessQueueForFvfCombined
            $this->Sitefunction->addQueueForFvfCombined($auditIdQueue, 'application/controllers/api/v3/formviaform/FormSecondaryStatusControllerApi.php > updateNCsecondaryusers');
            //end@mitesh@16122025#ProcessQueueForFvfCombined
        }
    }

    //@kiran@14052025 - Flowy level bot call on IFblock API
    function callFormLevelBot($data) {
        // @kiran@01072024#botApiImplementation - Call bot API after audit submit
        // @kiran@16082024 - pass nc_id in bot
        $this->load->model("v3/BotModel");

        $nc_id = $data->nc_id; // Default to existing nc_id
        
        if ($data->linked_mainaudit_id && !$data->nc_id) {
            $this->db->select('nc_id')
                    ->from('form_via_form_main_audits')
                    ->where('(nc_id IS NOT NULL OR nc_id != 0)', null, false)
                    ->where('fvf_main_audit_id', $data->linked_mainaudit_id)
                    ->where('deleted_at', '0000-00-00 00:00:00');
            $ncData = $this->db->get()->row();
            $nc_id = ($ncData && $ncData->nc_id) ? $ncData->nc_id : $data->nc_id;
        }
        $argb = array(
            "form_id" => $data->fvf_main_form_id,
            "audit_id" => $data->fvf_main_audit_id,
            "audit_date" => CURRENT_DATETIME,
            "nc_id" => $nc_id,
            "next_form_json" => isset($data->next_form_json) ? $data->next_form_json : '',
            "url" => site_url()
        );
        $this->BotModel->auditSubmitBotApi($argb);
        // End@kiran@01072024#botApiImplementation
    }

    /**
     * After IF-block users are saved, drop a next-form draft when the submitted
     * parent form allows multiple audits and the draft owner is not in the new
     * IF-block user list. Submitted audits are left unchanged. Delete is soft only.
     */
    private function softDeleteReassignedDraftAudits($mainAuditId, $parentFormId, $insertRows, $updateRows)
    {
        if (!$this->parentAllowsMultipleAudit($parentFormId)) {
            return;
        }

        $usersByForm = $this->ifblockUsersByForm(array_merge($insertRows, $updateRows));
        foreach ($usersByForm as $formId => $ifblockUserIds) {
            $this->softDeleteUnassignedDrafts($mainAuditId, $formId, $ifblockUserIds);
        }
    }

    private function parentAllowsMultipleAudit($parentFormId)
    {
        $parentFormId = (int) $parentFormId;
        if ($parentFormId === 0) {
            return false;
        }

        $this->db->select('fvf_main_form_id');
        $this->db->from('form_via_form_main_forms');
        $this->db->where('fvf_main_form_id', $parentFormId);
        $this->db->where('is_allow_multiple_audit', 1);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        return $this->db->get()->num_rows() > 0;
    }

    private function ifblockUsersByForm($statusRows)
    {
        $usersByForm = [];
        foreach ($statusRows as $statusRow) {
            $parsed = $this->assignedIfblockUsers($statusRow);
            if ($parsed === null) {
                continue;
            }
            $usersByForm[$parsed['form_id']] = $parsed['user_ids'];
        }
        return $usersByForm;
    }

    private function assignedIfblockUsers($statusRow)
    {
        if ((int) ($statusRow['is_auditable'] ?? 0) !== 1) {
            return null;
        }
        if ((int) ($statusRow['is_terminate'] ?? 0) === 1) {
            return null;
        }

        $formId = (int) ($statusRow['form_id'] ?? 0);
        $userIds = $this->parseIfblockUserIds($statusRow['ifblock_users'] ?? null);
        if ($formId === 0 || $userIds === []) {
            return null;
        }

        return ['form_id' => $formId, 'user_ids' => $userIds];
    }

    private function parseIfblockUserIds($ifblockUsers)
    {
        if (!is_string($ifblockUsers) || $ifblockUsers === '') {
            return [];
        }

        $userIds = [];
        foreach (explode(',', $ifblockUsers) as $userId) {
            $userId = trim($userId);
            if ($userId === '') {
                continue;
            }
            $userIds[$userId] = $userId;
        }
        return array_values($userIds);
    }

    private function softDeleteUnassignedDrafts($mainAuditId, $formId, array $ifblockUserIds)
    {
        foreach ($this->draftAuditsForForm($mainAuditId, $formId) as $draft) {
            if (in_array((string) $draft->user_id, $ifblockUserIds, true)) {
                continue;
            }
            $this->softDeleteDraftAuditRecords($draft->fvf_main_audit_id);
        }
    }

    private function draftAuditsForForm($mainAuditId, $formId)
    {
        $this->db->select('fvf_main_audit_id, user_id');
        $this->db->from('form_via_form_main_audits');
        $this->db->where('linked_mainaudit_id', $mainAuditId);
        $this->db->where('fvf_main_form_id', $formId);
        $this->db->where('is_draft_save', 1);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        return $this->db->get()->result();
    }

    private function softDeleteDraftAuditRecords($auditId)
    {
        $now = CURRENT_DATETIME;
        $this->db->where('fvf_main_audit_id', $auditId);
        $this->db->where('is_draft_save', 1);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->update('form_via_form_main_audits', ['deleted_at' => $now]);
        if ($this->db->affected_rows() < 1) {
            return;
        }

        $this->db->where('fvf_main_audit_id', $auditId);
        $this->db->update('form_via_form_main_audit_answers', ['deleted_at' => $now]);
        $this->softDeleteCombinedRows($auditId, $now);
    }

    private function softDeleteCombinedRows($auditId, $now)
    {
        if (!isWorkspaceUrl()) {
            return;
        }

        $this->db->where('audit_id', $auditId);
        $this->db->update('fvf_combined', ['deleted_at' => $now]);
    }
}
?>