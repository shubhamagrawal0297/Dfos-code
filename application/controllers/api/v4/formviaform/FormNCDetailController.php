<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
require APPPATH . '/libraries/REST_Controller.php';
// error_reporting(E_ALL);
// ini_set('display_errors',1);

class FormNCDetailController extends REST_Controller {
    
    public function __construct(){
        parent::__construct();
        $this->load->library('authorizationcheck');
        $this->load->model('v3/Form_task_model');
        $this->load->model('v3/Form_audit_model');
        $this->load->model('FormViaFormMainModel');
        
    }

    public function NcClosureForm_get($fvf_main_audit_id)
    {
        $user_id = $this->input->get("user_id");
        //$fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $nc_id = $this->input->get("nc_id");
        $screen_name = $this->input->get("screen_name");
        $this->Authorization = $this->AuditDashModel->getUserAuthToken($user_id);

        $param_req = ['user_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error) :
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken) :
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;
        // query to get audit against nc_id
        $ncAuditsQ = $this->db->query("SELECT fvf_main_audit_id,fvf_main_form_id,module_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND nc_id = ".$nc_id);
        if($ncAuditsQ->num_rows() > 0):
            $ncAuditsData = $ncAuditsQ->result();
            $data = [];
            $data2 = [];
            foreach($ncAuditsData as $ncAudit):
                //api to get audit closure forms.
                //$url = site_url() . "api/v3/formviaform/audit-detail-forms/".$ncAudit->fvf_main_audit_id."?user_id=" . $user_id ."&module_id=".$ncAudit->module_id."&screen_name=question_list";
                $url = site_url() . "api/v4/formviaform/audit-detail-forms-new/".$ncAudit->fvf_main_audit_id."?user_id=" . $user_id ."&module_id=".$ncAudit->module_id."&screen_name=question_list";
                $main_form = $this->Sitefunction->callAPIv5("GET", $url, "", $this->Authorization);
                
            // Initialize result array for each audit with main_form and secondary audit array
            $result = [
                'main_form' => isset($main_form->main_form) ? $main_form->main_form : [],
                'secondary_forms' => isset($main_form->secondary_forms) ? $main_form->secondary_forms : []
            ];

            // Add nc_id to the main_form array
            if (!empty($result['main_form'])) {
                $result['main_form']->nc_id = $nc_id; 
                //@gunjan@09102024 - get color against question
                    $this->load->model('v3/Form_audit_model');
                    $getQuestionColor = $this->Form_audit_model->getQuestionColor($ncAudit->fvf_main_audit_id);
                    $result['main_form']->activity_tabstatus_code = $getQuestionColor->color_code ?? ''; 
                //@end
            }
                 array_push($data, $result);
            endforeach; 

            //foreach for secondary_form array to get all complete and pending closure seconday forms
            $i = 0;
            foreach($data as $key1 => $hasVals){  
                
            if($hasVals['secondary_forms']){ 
            $ncAuditID1 = $hasVals['secondary_forms'][$i]->lastAuditData->linked_mainaudit_id;
                if($ncAuditID1=='')
                {  
                    $ncAuditID = $hasVals['secondary_forms'][0]->lastAuditData->linked_mainaudit_id;
                    $ncAuditForm = $hasVals['secondary_forms'][0]->fvf_main_form_id;
                }
                else
                { 
                    $ncAuditID = $ncAuditID1;
                    $ncAuditForm = $hasVals['secondary_forms'][$i]->fvf_main_form_id;
                }
           

             //api to get all completed secondary closure form
            //for($taskStatus = 2;$taskStatus>=1;$taskStatus--){ 
            $url = site_url() . "api/v4/formviaform/task-to-me/secondaryClosureForms/".$ncAuditID."?user_id=" . $user_id ."&module_id=".$ncAudit->module_id ."&fvf_main_form_id=" . $ncAudit->fvf_main_form_id ."&filter_status=2";
            $secondaryData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
         
                $j = 0;
                
                foreach($secondaryData->forms as $key1 => $hasVals1){ 
                     
                    $form_id = $hasVals1->fvf_main_form_id;
                    $linked_mainaudit_id = $hasVals1->linked_mainaudit_id;
                    //api to get all secondary form audits
                    $url  = site_url() . "api/v4/formviaform/secondary-forms-audit-list?user_id=" . $user_id . "&fvf_main_form_id=" . $form_id . "&linked_mainaudit_id=" . $linked_mainaudit_id . "&screen_name=" . $screen_name;
                    $internalAudit = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization); 
                    // $hasVals['secondary_forms'] = [];
                    // $hasVals['secondary_forms'] = $internalAudit;
                    $hasVals['secondary_forms'] = [];

                   //@gunjan@19092024 - NC audit secondary form updation
                    // Merge the API response into the secondary forms array if the response contains valid data
                    if (!empty($internalAudit)) { 
                        //@gunjan@10102024 - get color against question
                        // Add 'activity_tabstatus_code' to each element in $internalAudit before merging
                        foreach ($internalAudit as &$audit) { 
                            $this->load->model('v3/Form_audit_model');
                            $getQuestionColor = $this->Form_audit_model->getQuestionColor($audit->fvf_main_audit_id);
                            $audit->activity_tabstatus_code = $getQuestionColor->color_code ?? '';
                        }
                        //@end

                        $hasVals['secondary_forms'] = array_merge($hasVals['secondary_forms'], $internalAudit);  // store secondary form value when internal audits are available
                    }
                    else
                    {  
                        //@gunjan@10102024 - get color against question
                        $this->load->model('v3/Form_audit_model');
                        $getQuestionColor = $this->Form_audit_model->getQuestionColor($hasVals1->lastAuditData->fvf_main_audit_id);
                        $hasVals1->activity_tabstatus_code = $getQuestionColor->color_code ?? '';
                        //@end

                        // Merge $hasVals1 into the secondary forms array
                        $hasVals['secondary_forms'][] = $hasVals1; // store secondary form value when internal audits are not available
                    }
                    //@end

                    //$hasVals['secondary_forms'] = array_merge($hasVals['secondary_forms'], $internalAudit); // data is merged and pushed in secondary form array
                    
                    }

                    
                    //api to get all pending secondary closure form with audits
                    $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/".$ncAuditID."?user_id=" . $user_id ."&module_id=".$ncAudit->module_id ."&fvf_main_form_id=" . $ncAudit->fvf_main_form_id ."&filter_status=1";
                    $secondaryData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
                    
                    foreach($secondaryData->forms as $key1 => $hasVals1){   
                        if($hasVals1->secondary_audit_status==1) // secondary_audit_status=1 returns pending forms
                        { 
                            $internalAudit = $hasVals1;
                            //@gunjan@04092024 - Add Screen name parameter due to which if screen name is nc_closure then only pending forms will be visible
                            if($screen_name == 'nc_closure')
                            { 
                                //@gunjan@10102024 - get color against question
                                $this->load->model('v3/Form_audit_model');
                                $getQuestionColor = $this->Form_audit_model->getQuestionColor($hasVals1->lastAuditData->fvf_main_audit_id);
                                $hasVals1->activity_tabstatus_code = $getQuestionColor->color_code ?? '';
                                //$hasVals1->activity_tabstatus_code = '';
                                //@end
                                array_push($hasVals['secondary_forms'], $hasVals1); // pending audits puhsed to secondary form array
                            }
                            else
                            { 
                                //$hasVals['secondary_forms'] = [];
                                //array_push($hasVals['secondary_forms'], $hasVals1);
                            }
                            //@end
                        }
                    }
                    
            //} 
                array_push($data2, $hasVals); // secondary form array push in data2 where main_form and secondary_form array are available for final response
                
            } else { // else condition will run if only pending audit is there against any secondary form
                $ncAuditID = $hasVals['main_form']->fvf_main_audit_id;

                //api to get all pending secondary closure form with audits
                $url = site_url() . "api/v3/formviaform/task-to-me/secondary-closure-forms/".$ncAuditID."?user_id=" . $user_id ."&module_id=".$ncAudit->module_id ."&fvf_main_form_id=" . $ncAudit->fvf_main_form_id ."&filter_status=1";
                $secondaryData = $this->Sitefunction->callAPI("GET", $url, "", $this->Authorization);
                
                if($secondaryData)
                { 
                    
                    foreach($secondaryData->forms as $key1 => $hasVals1){  
                        if($hasVals1->secondary_audit_status==1)
                        { 
                            $hasVals['secondary_forms'] = [];
                            //@gunjan @06Sep2024 - taken another array to store secondory form array values for activity listing and form listing
                            $secondaryFormData['secondary_forms'] = [];
                            $secondaryFormDataValue = $secondaryFormData['secondary_forms'][] = $hasVals1;
                            //@end

                            //@gunjan@04092024 - Add Screen name parameter due to which if screen name is nc_closure then only pending forms will be visible
                            if($screen_name == 'nc_closure') :    

                                //@gunjan@10102024 - get color against question
                                $hasVals1->activity_tabstatus_code = '';
                                //@end

                                $hasVals['secondary_forms'][] = $hasVals1;
                            endif;
                            //@end
                            array_push($data2, $hasVals); // secondary form array push in data2 where main_form and secondary_form array are available for final response
                        }
                    }
                    
                } 
                // else{ // this conditon will run when Nc has no pending forms and to get closure forms
                
                //     foreach($hasVals['main_form'] as $key1 =>$hasVals1): //print_r($hasVals1);
                //         $form_id = $hasVals1->fvf_main_form_id;
                //         echo $fvf_main_audit_id = $hasVals1->fvf_main_audit_id.'<br>';
                        
                //         if($fvf_main_audit_id)
                //         {  //print_r($secondaryFormDataValue->linked_mainaudit_id);
                //             //@gunjan @06Sep2024 - checked with secondary form data  with new array $secondaryFormData['secondary_forms']
                //             //if($secondaryFormDataValue)
                //             if($secondaryFormDataValue->linked_mainaudit_id==$fvf_main_audit_id)
                //             { }
                //             else {  
                //             //to get closure form if secondary form is not available
                //             // $array_arg = (object) array("user_id"=>$user_id,"fvf_main_audit_id" => $fvf_main_audit_id,"fvf_main_form_id" => $form_id);
                //             // $auditlist = $this->getClosureFormsList($array_arg); 
                            
                //             $hasVals['secondary_forms'] = [];
                //             //$hasVals['secondary_forms'] = $auditlist;
                //             array_push($data2, $hasVals);
                            
                //         } 
                //     }
                // endforeach;
                
                //@gunjan@19092024 - reolved NC audit main form issue
                foreach ($hasVals['main_form'] as $key1 => $hasVals1) { 
                    $form_id = $hasVals1->fvf_main_form_id;
                    $fvf_main_audit_id = $hasVals1->fvf_main_audit_id;
                
                    if ($fvf_main_audit_id) {
                        // If the secondary form data doesn't have a matching audit ID, proceed
                        if ($secondaryFormDataValue->linked_mainaudit_id != $fvf_main_audit_id) {  
                            // Initialize the 'secondary_forms' key if not already set
                            $hasVals['secondary_forms'] = [];
                
                            // Check if the current $hasVals already exists in $data2 by checking audit ID or form ID
                            $isDuplicate = false;
                            foreach ($data2 as $existing) {
                                if ($existing['fvf_main_audit_id'] == $fvf_main_audit_id) {
                                    $isDuplicate = true; // Mark as duplicate if found
                                    break; 
                                }
                            }
                
                            // If no duplicate found, push the current $hasVals into $data2
                            if (!$isDuplicate) { 
                                
                                if(isset($hasVals['activity_tabstatus_code']) && is_array($data2))
                                {
                                    //@gunjan@10102024 - get color against question
                                    $hasVals['activity_tabstatus_code'] = '';
                                    //@end
                                    array_push($data2, $hasVals);

                                }
                            }
                        }
                    }
                }
                //@end
            
                //array_push($data2, $hasVals); // secondary_forms has been pushed wil closure forms.
                //} 

                //@kiran@26112025 - Added below code to resolve issue closureform audit data not getting shown
                if(empty($data2)){ // IF there is not any data in data2 then apply below condition
                    array_push($data2, $hasVals);
                }
                //end@kiran@26112025
            }
              $i++;  
            }
        
            if(empty($data2)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
                        
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> $data2,
            ];
            $this->response($response, 200);
        endif;
    }
    
    
    public function secondaryFormAuditList_get()
    {
        $user_id = $this->input->get("user_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");
        $screen_name = $this->input->get("screen_name");
        
        if(!$user_id || !$fvf_main_form_id || !$linked_mainaudit_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $array_arg = (object) array("user_id"=>$user_id,"linked_mainaudit_id" => $linked_mainaudit_id,"fvf_main_form_id" => $fvf_main_form_id, "screen_name" => $screen_name);
        $auditlist = $this->getSecondaryAuditListApi($array_arg); 

        if(count($auditlist) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }  


        $status = "success";
        $message = "Audit listed.";
        $techfiles = $auditlist;
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    public function getSecondaryAuditListApi($arg)
	{
		$this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number,2 as secondary_audit_status');
		$this->db->from("form_via_form_main_audits");
		$this->db->where("is_secondary_audit",1);
        $this->db->where("linked_mainaudit_id",$arg->linked_mainaudit_id);
        //$this->db->where("fvf_main_form_id",$arg->fvf_main_form_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("nc_id",NULL);
        $this->db->order_by("created_at","asc");
        $res = $this->db->get();
        if(!$res->num_rows() > 0){
        	return array();
        }
        $result = $res->result(); 
        $data = array();

        //$form_data = $this->db->get_where("form_via_form_main_forms",array('fvf_main_form_id' => $arg->fvf_main_form_id))->row();
        

        foreach ($result as $audit) {
            $form_data = $this->db->get_where("form_via_form_main_forms",array('fvf_main_form_id' => $audit->fvf_main_form_id))->row();
            $audit->fvf_main_form_id = $audit->fvf_main_form_id;  
            $audit->fvf_main_form_name = $form_data->fvf_main_form_name; 

            if($arg->screen_name=='nc_closure')
            {
                $audit->is_allow_multiple_audit = $form_data->is_allow_multiple_audit; 
            }
            else{
                $audit->is_allow_multiple_audit = 0;
            }

            //@kiran@02122024 - Bug :- A user who is not assigned to a secondary form is able to audit that form via multiple audit in Android and iOS
            if($form_data->is_allow_multiple_audit == 1 && !empty($form_data->assigned_users)) {
                $statusData = $this->Sitefunction->fetchData('form_via_form_ifblock_status',['audit_id'=>$arg->linked_mainaudit_id,'form_id'=>$form_data->fvf_main_form_id])[0] ?? "";
                $assigned_users = $statusData->ifblock_users ? $statusData->ifblock_users : $form_data->assigned_users;
                $assigned_users_ex = $assigned_users ? array_filter(explode(',',$assigned_users)) : [];
                if($assigned_users_ex && !in_array($arg->user_id,$assigned_users_ex)){
                    $audit->is_allow_multiple_audit = '0'; // Remove multiple audit icon
                }
            }
            //End

            $audit->linked_mainaudit_id = $arg->linked_mainaudit_id;
            $audit->linked_main_form = $arg->fvf_main_form_id;
            $audit->is_section_show = $form->is_section_show ? $form->is_section_wise_audit : 0;
            $audit->is_section_wise_audit = $form->is_section_wise_audit ? $form->is_section_wise_audit : 0;
            $audit->audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$audit->user_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$audit->fvf_main_audit_id.".png";
            $audit->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
            $data[] =  $audit;
        }
        return $data;
	}

    //
    public function secondaryFormsClosure_get($fvf_main_audit_id)
    {
        /*
            - @kiran@31-10-2023
            - List secondaryforms belongs to main-audit
        */
        try {
            
            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");
            $filter_status = $this->input->get("filter_status");//1 Pending 2 Completed

            $param_req = ['user_id','fvf_main_form_id'];
            $param_error = $this->authorizationcheck->checkRequiredParameters($param_req);
            if ($param_error):
                $this->response($param_error, 403);
            endif;

            $decodedToken = $this->authorizationcheck->checkAuthorization();
            if (!$decodedToken):
                $response = [
                    'status' => 'invalid',
                    'message' => SESSION_EXPIRE_MSG
                ];
                $this->response($response, 403);
            endif;

            $arg = (object) array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id,"user_id"=>$user_id,"filter_status"=>$filter_status);
            $secondforms = $this->getSecondaryFormsListApi($arg);
             //echo '<pre>';print_r($secondforms); echo '</pre>';exit;
            if(!$secondforms):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;

            $data = [];
            foreach($secondforms as $secondForm):
                
                if(!$secondForm->linked_mainaudit_id):
                    $secondForm->linked_mainaudit_id = $fvf_main_audit_id;
                endif;
                
                $secondForm->lastAuditData = (object)[];
                $statusData = $this->Sitefunction->fetchData('form_via_form_ifblock_status',['audit_id'=>$fvf_main_audit_id,'form_id'=>$secondForm->fvf_main_form_id])[0] ?? "";

                //@kiran@02122024 - Bug :- A user who is not assigned to a secondary form is able to audit that form via multiple audit in Android and iOS
                if($secondForm->is_allow_multiple_audit == 1 && !empty($secondForm->assigned_users)) {
                    $assigned_users = $statusData->ifblock_users ? $statusData->ifblock_users : $secondForm->assigned_users;
                    $assigned_users_ex = $assigned_users ? array_filter(explode(',',$assigned_users)) : [];
                    if($assigned_users_ex && !in_array($user_id,$assigned_users_ex)){
                        $secondForm->is_allow_multiple_audit = '0'; // Remove multiple audit icon
                    }
                }
                //End

                $secondForm->secondary_audit_status = "1";
                if($secondForm->auditor_id):
                    $secondForm->secondary_audit_status = "2";
                    $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$secondForm->auditor_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    $auditQRcode = $this->Form_audit_model->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $secondForm->lastAuditData = (object)array(
                        "audited_by"=>$audited_by,
                        "auditQRcode"=>$auditQRcode,
                        "created_at"=>$secondForm->audit_date,
                        "total_audit"=>(int)$secondForm->total_audit,
                        "fvf_main_audit_id"=>$secondForm->fvf_main_audit_id,
                        "linked_mainaudit_id"=>$secondForm->linked_mainaudit_id
                    );
                    unset($secondForm->fvf_main_audit_id);
                    unset($secondForm->auditor_id);
                    unset($secondForm->audit_date);
                    unset($secondForm->total_audit);

                    $secondForm->fvf_section_id = "";
                    if($secondForm->is_allow_multiple_audit && $secondForm->is_section_wise_audit == 1 && $secondForm->is_section_show != 1){
                        $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondForm->fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                        $secondForm->fvf_section_id = $sectionData->fvf_section_id ?? "";
                    }

                    $data[] = $secondForm;
                    continue;
                endif;

                
                
                //@kiran@18032024#ifblockapproval - Hide form if main-form audit not approved
                if($secondForm->is_approval_required == 1):
                    $linkAudit = $this->Sitefunction->fetchData("form_via_form_main_audits",["fvf_main_audit_id"=>$secondForm->linked_mainaudit_id],"approve_status")[0] ?? false;
                    if($linkAudit && $linkAudit->approve_status != 1):
                        continue; // Remove form form list if main-audit is not approved
                    endif;
                endif;
                //End@kiran@@18032024#ifblockapproval

                $secondForm->fvf_section_id = "";
                if($secondForm->is_section_wise_audit == 1 && $secondForm->is_section_show != 1){
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondForm->fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                    $secondForm->fvf_section_id = $sectionData->fvf_section_id ?? "";
                }

                if($statusData->is_terminate == 1):
                    $secondForm->secondary_audit_status = "3";//Terminated
                    continue;//Remove terminated forms
                elseif($statusData->ifblock_users):
                    $ifblock_users_ex = array_filter(explode(',',$statusData->ifblock_users));
                    $secondForm->secondary_audit_status = in_array($user_id,$ifblock_users_ex) ? "1" : "3";
                elseif($statusData->ifblock_id == 0 && $statusData->is_auditable == 0):
                    $secondForm->secondary_audit_status = "3";//Disabled
                endif;

                //Remove disabled forms from list if disabled flag enabled
                if($secondForm->is_hide_disabled_subform == 1 && $secondForm->secondary_audit_status == 3):
                    continue;
                endif;

                unset($secondForm->fvf_main_audit_id);
                unset($secondForm->auditor_id);
                unset($secondForm->audit_date);
                unset($secondForm->total_audit);
                
                $data[] = $secondForm;

            endforeach;

            if(empty($data)):
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $other_data = (object)array();

            //View-detail btn NC-closure screen
            $moduleData = $this->Sitefunction->fetchData("modules",array("module_id"=>$secondforms[0]->module_id),"is_detailbtn_form")[0] ?? "";
            $other_data->is_detailbtn_form = $moduleData->is_detailbtn_form ?? "0";
            
            $response = [
                'status' => 'success',
                'message' => 'Listed successfully',
                'Root'=> ["forms"=>$data,"other_data"=>$other_data],
            ];
            $this->response($response, 200);

        }catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    public function getSecondaryFormsListApi($arg){

        $this->db->select("sf.fvf_main_form_id,lsf.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,MAX(a.created_at) as audit_date,a.user_id as auditor_id,sf.is_allow_multiple_audit,sf.is_section_show,sf.is_section_wise_audit,COUNT(a.fvf_main_audit_id) as total_audit,sf.module_id,sf.is_hide_disabled_subform,sf.is_approval_required, sf.linked_main_form, sf.is_ncclose_mandatory,1 as is_detail_view,sf.assigned_users");
        $this->db->from("form_via_form_main_forms sf");
        $this->db->join("form_via_form_main_forms lsf","sf.fvf_main_form_id = lsf.fvf_main_form_id");
        $this->db->join("form_via_form_main_audits a","a.fvf_main_form_id = sf.fvf_main_form_id AND a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND a.deleted_at = '0000-00-00 00:00:00'","LEFT");
        $this->db->where("sf.linked_main_form",$arg->fvf_main_form_id);


        //code commented //@kiran@30072024#ncsecondaryclosure
        //$this->db->like('sf.assigned_users', $arg->user_id, 'both');

        $this->db->where('sf.deleted_at','0000-00-00 00:00:00');
        $this->db->where('sf.fvf_main_form_status',0);

        if(!$arg->filter_status || $arg->filter_status == 1):
            $this->db->where("a.fvf_main_audit_id",null);
            //@kiran@30072024#ncsecondaryclosure
            $this->db->like('sf.assigned_users', $arg->user_id, 'both');
        endif;
        if($arg->filter_status == 2):
            $this->db->where("a.fvf_main_audit_id !=",null);
        endif;
        
        $this->db->group_by('sf.fvf_main_form_id');
        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return false;
        }

        $data = $res->result();
        return $data;
    }


    public function getClosureFormsList($arg){
//print_r($arg);
        $this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number,2 as secondary_audit_status');
		$this->db->from("form_via_form_main_audits");
		//$this->db->where("is_secondary_audit",1);
        $this->db->where("fvf_main_audit_id",$arg->fvf_main_audit_id);
        //$this->db->where("fvf_main_form_id",$arg->fvf_main_form_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        //$this->db->where("nc_id",NULL);
        $this->db->order_by("created_at","asc");
        $res = $this->db->get();
        if(!$res->num_rows() > 0){
        	return array();
        }
        $result = $res->result(); 
        $data = array();
        
        //$form_data = $this->db->get_where("form_via_form_main_forms",array('fvf_main_form_id' => $arg->fvf_main_form_id))->row();
        

        foreach ($result as $audit) {
            $form_data = $this->db->get_where("form_via_form_main_forms",array('fvf_main_form_id' => $audit->fvf_main_form_id))->row();
            $audit->fvf_main_form_id = $audit->fvf_main_form_id;  
            $audit->fvf_main_form_name = $form_data->fvf_main_form_name; 
            $audit->is_allow_multiple_audit = $form_data->is_allow_multiple_audit; 
            $audit->linked_mainaudit_id = $arg->linked_mainaudit_id ? $arg->linked_mainaudit_id : 0;
            $audit->linked_main_form = $arg->fvf_main_form_id ? $arg->fvf_main_form_id : 0;
            $audit->is_section_show = $form->is_section_show ? $form->is_section_wise_audit : 0;
            $audit->is_section_wise_audit = $form->is_section_wise_audit ? $form->is_section_wise_audit : 0;
            $audit->audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$audit->user_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$audit->fvf_main_audit_id.".png";
            $audit->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';

            $audit->fvf_section_id = "";
            if($audit->is_allow_multiple_audit && $audit->is_section_wise_audit == 1 && $audit->is_section_show != 1){
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$secondForm->fvf_main_form_id,"user_id"=>$user_id,"fvf_main_audit_id"=>$fvf_main_audit_id ?? ""));
                $secondForm->fvf_section_id = $sectionData->fvf_section_id ?? "";
            }

            $data[] =  $audit;
        }
        return $data;
    }

    }
?>
