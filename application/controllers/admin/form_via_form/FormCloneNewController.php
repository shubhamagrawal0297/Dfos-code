<?php 
if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}
/*
Created by : kiran-designx
Date : 21-01-2025
Des : Used for clonning workflow
Hash : #checksheetclonenewkiran
*/

// For specific long-running scripts
set_time_limit(0); // No time limit
ini_set('max_execution_time', 0);

class FormCloneNewController extends CI_Controller {
    
    protected $user_id;
    protected $module_id;
    protected $company_id;
    protected $user_role;

    public function __construct(){
        parent::__construct();

        //@mitesh@09032026#GenerateMasterForms
        $internalRequest = false;
        if(isset($_POST['request_from']) && $_POST['request_from'] == 'internal'){
            $internalRequest = true;
        }
        if (!$internalRequest && !isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

        //@mitesh@09032026#GenerateMasterForms
        if($internalRequest)
        {
            $this->module_id = $this->input->post('module_id');
            $this->company_id = $this->input->post('company_id');
        }
    }

    public function cloneFormNew(){
        //@mitesh@09032026#GenerateMasterForms
        $internalRequest = $this->input->post('request_from');
        $cloneStatus = false;
        if($internalRequest!='internal')
        {
            //@kiran@26112024#brokenaccesscontrol
            $this->UrlAccessModel->validateModuleAccess();
        }

        $fvf_main_form_id = $this->input->post('form_id') ? strip_tags($this->input->post('form_id')) : '';
        $selectType = $this->input->post('select_option') ? strip_tags($this->input->post('select_option')) : '';

        //@kiran@24022026#newvapt2026 - check workflow access
        $this->UrlAccessModel->validateFormAccess($fvf_main_form_id);
        
        //Clone workflow to diffrent module
        $clone_destination = $this->input->post('clone_destination') ? strip_tags($this->input->post('clone_destination')) : '';
        $moduleID = ( ($this->user_role == 2 || $this->user_role == 7) && $clone_destination ? $clone_destination : $this->module_id);

        $cloneType = $this->input->post('clone_type') ? strip_tags($this->input->post('clone_type')) : '';
        $remark = $this->input->post('remark') ? strip_tags($this->input->post('remark')) : '';
        $selectType = $selectType ? $selectType : 'without_question';

        $clone_assigned_users = $this->input->post('clone_assigned_users') ? strip_tags($this->input->post('clone_assigned_users')) : '';

        //@mitesh@09032026#GenerateMasterForms
        $checksheet_name = $this->input->post('checksheet_name');
        
        if(!$fvf_main_form_id || !$moduleID || !$cloneType){
            $this->session->set_flashdata('error', 'Invalid request');
            redirect($_SERVER['HTTP_REFERER'],'refresh');  
        }

        //Check workflow limit
        $totalForms = $this->db->select('COUNT(f.fvf_main_form_id) as total_workflow,m.workflow_limit_flag')
            ->from('form_via_form_main_forms f')
            ->join('modules m','m.module_id = f.module_id')
            ->where('f.company_id', $this->company_id)
            ->where('f.module_id', $moduleID)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)')
            ->where('f.deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();
        if($internalRequest != 'internal' && $totalForms->total_workflow > 0 && ($totalForms->total_workflow >= $totalForms->workflow_limit_flag)) {
            $this->session->set_flashdata('error', 'Maximum workflow creation limit exceeded.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');  
        }
        //End check limit

        $formData = $this->db->select('f.fvf_main_form_id,f.fvf_main_form_name,f.module_id,f.linked_main_form,is_secondary,is_informationform,workflow_approve_status,openurl_qr_code,nc_form_open_url,f.enable_conditional_sections')
            ->from('form_via_form_main_forms f')
            ->where('f.fvf_main_form_id', $fvf_main_form_id)
            ->where('f.deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->row();
        if(!$formData){
            if($internalRequest == 'internal')
            {
                $response = [
                    'status'=>false,
                    'message'=>'Record not found.'
                ];
                echo json_encode($response);
                die;
            }
            $this->session->set_flashdata('error', 'Record not found.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');     
        }

        // Start Clone Transaction
        $this->db->trans_start();

        try {

            $formData->moduleID = $moduleID;
            $formData->clone_remark = $remark;
            $formData->cloneType = $cloneType;
            $formData->selectType = $selectType;
            $formData->clone_assigned_users = $clone_assigned_users;

            //@mitesh@10032026#GenerateMasterForms
            if($internalRequest == 'internal')
            {
                $formData->is_internally_created = 1;
            }

            //@mitesh@09032026#GenerateMasterForms
            if($checksheet_name)
            {
                $formData->checksheet_name = $checksheet_name;
            }
            
            //Clone main-form-data
            $mainFormID = $this->CloneFormData($formData,null); 
            if (!$mainFormID) {
                if($internalRequest == 'internal')
                {
                    $response = [
                        'status'=>false,
                        'message'=>'Failed to clone main form data.'
                    ];
                    echo json_encode($response);
                    die;
                }
                throw new Exception("Failed to clone main form data.");
            }
            
            // Clone node connectors flowy
            if (!$this->cloneConnectorData($formData, $mainFormID)) {
                if($internalRequest == 'internal')
                {
                    $response = [
                        'status'=>false,
                        'message'=>'Failed to clone connector data.'
                    ];
                    echo json_encode($response);
                    die;
                }
                throw new Exception("Failed to clone connector data.");
            }

            // Clone secondary form data
            if (!$this->cloneSecondaryForms($formData, $mainFormID)) {
                if($internalRequest == 'internal')
                {
                    $response = [
                        'status'=>false,
                        'message'=>'Failed to clone secondary form data.'
                    ];
                    echo json_encode($response);
                    die;
                }
                throw new Exception("Failed to clone secondary form data.");
            }

            /// Clone information form data
            if (!$this->cloneInformationForm($formData, $mainFormID)) {
                if($internalRequest == 'internal')
                {
                    $response = [
                        'status'=>false,
                        'message'=>'Failed to clone information form data.'
                    ];
                    echo json_encode($response);
                    die;
                }
                throw new Exception("Failed to clone information form data.");
            }
            
            //Generate Form QR-code (No need to stop clonning if error ocurre in QR-code generation)
            $this->generateFormQRcode($mainFormID,$moduleID);

            //@kiran@01072025 - Generate Open URL QR code for cloned form
            if($formData->openurl_qr_code && $formData->nc_form_open_url){
                $this->generateOpenURLQRCode($mainFormID,$moduleID);
            }

            // Commit transaction
            $this->db->trans_complete();

            // Check if transaction succeeded
            if ($this->db->trans_status() === FALSE) {
                if($internalRequest == 'internal')
                {
                    $response = [
                        'status'=>false,
                        'message'=>'Transaction failed. Changes rolled back.'
                    ];
                    echo json_encode($response);
                    die;
                }
                throw new Exception("Transaction failed. Changes rolled back.");
            }

            $this->session->set_flashdata('success', 'Cloned successfully.');

            //@mitesh@09032026#GenerateMasterForms
            $cloneStatus = true;

        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', "Clone Transaction Failed: " . $e->getMessage());
            if($internalRequest == 'internal')
            {
                $response = [
                    'status'=>false,
                    'message'=>'Cloning failed. Error - '.$e->getMessage()
                ];
                echo json_encode($response);
                die;
            }
            $this->session->set_flashdata('error', 'Cloning failed. Error - '.$e->getMessage());
        }

        //@mitesh@09032026#GenerateMasterForms
        if($internalRequest == 'internal')
        {
            $response = [
                'status'=>$cloneStatus
            ];

            echo json_encode($response);
            die;
        }
        else
        {
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
    }

    public function getUsersList() {
        $module_id = $this->input->get('module_id');
        
        // Validate module_id
        if (!$module_id) {
            echo json_encode(["success" => false, "message" => "Module ID is required."]);
            http_response_code(400); // Bad Request
            return;
        }
        
        // Query the database
        $users = $this->db->from('users')
            ->select('user_id, CONCAT(firstname, " ", lastname) as name')
            ->where('user_status', 0)
            ->where('user_role !=', 2)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where("FIND_IN_SET('".$module_id."', user_modules) !=", 0)
            ->get()
            ->result();
    
        // Check if users exist
        if (empty($users)) {
            echo json_encode(["success" => false, "message" => "No users found."]);
            http_response_code(404); // Not Found
            return;
        }
        
        // Return users as JSON
        echo json_encode(["success" => true, "data" => $users]);
        http_response_code(200);
    }    
    
    //Clone Form data
    private function CloneFormData($formData,$linkedMainForm=null){
        try{
            
            $query = $this->db->get_where("form_via_form_main_forms", [
                "fvf_main_form_id" => $formData->fvf_main_form_id
            ]);
            $existingFormId = $formData->fvf_main_form_id;//@mitesh@18032026#PQCSLinkage

            $formInsert = $query->row_array(); // Get the form data as an associative array

            unset($formInsert['fvf_main_form_id']);
            
            if($formData->linked_main_form){
                $formInsert['linked_main_form'] = $linkedMainForm ? $linkedMainForm : 0;
            }else{
                $formInsert['workflow_approve_status'] = 3;//Cloned From library
            }

            //@mitesh@09032026#GenerateMasterForms
            $mainFormName = $formData->linked_main_form ? $formInsert['fvf_main_form_name'] : $formInsert['fvf_main_form_name'] .'-Copy';
            if($formData->checksheet_name)
            {
                $mainFormName = $formData->checksheet_name;
            }
            $formInsert['fvf_main_form_name'] =  $mainFormName;
            $formInsert['module_id'] = $formData->moduleID;
            $formInsert['created_at'] =  CURRENT_DATETIME;
            $formInsert['updated_at'] =  CURRENT_DATETIME;
            $formInsert['openurl_qr_code'] =  "";
            $formInsert['nc_form_open_url'] =  "";
            $formInsert['pqcs_confirmation'] =  0;//@mitesh@18032026#PQCSLinkage - reset pqcs_confirmation to 0 
            if (!$formData->linked_main_form) {
                if (array_key_exists('pqcs_linked_with', $formInsert)) {
                    $formInsert['pqcs_linked_with'] = null;
                }
                if (array_key_exists('previous_workflow_status', $formInsert)) {
                    $formInsert['previous_workflow_status'] = 0;
                }
            } 
            if(isset($formData->is_internally_created)){
                $formInsert['is_internally_created'] = $formData->is_internally_created;
            }
            
            /**
             * @kiran@24092025 - Requirement for Hero
             * NC Form ID Validation Logic
             * When cloning a form that has an NC (Non-Conformance) form ID reference,
             * we need to ensure the referenced closure form exists in the target module.
             * This prevents orphaned NC form relationships after cloning.
             */
            if($formInsert['nc_form_id']){
                // Query to verify existence of a valid closure form in target module
                $checkNCForm = $this->db->select('fvf_main_form_id')
                    ->from('form_via_form_main_forms')
                    ->where('module_id',$formInsert['module_id'])
                    ->where('deleted_at','0000-00-00 00:00:00')
                    ->where('is_closure_form', 1)
                    ->limit(1)
                    ->get()
                    ->row();
                /**
                 * Decision Logic:
                 * - If closure form exists: preserve nc_form_id to maintain relationship
                 * - If no closure form: clear nc_form_id to prevent invalid reference
                 */
                if(empty($checkNCForm)){
                    $formInsert['nc_form_id'] = NULL;
                }
            }
            //end@kiran

            //$formInsert['global_tag_id'] =  ""; //@gunjan@13022025 - code commented by gunjan to resolve global tag clonning issue.
            $formInsert['clone_remark'] =  $formData->clone_remark ? $formData->clone_remark : '';
            $formInsert['workflow_version'] =  0;
            $formInsert['clone_reference_id'] =  0;
            $formInsert['fvf_form_main_question'] =  "";
            $formInsert['is_sendtomaster'] = 0;

            //Remove setup infra data on clonning form to diffrent module
            if($formData->moduleID != $formData->module_id){
                $formInsert['is_fvf_main_site'] =  0;
                $formInsert['is_fvf_main_plant'] =  0;
                $formInsert['is_fvf_main_area'] =  0;
                $formInsert['is_fvf_main_line'] =  0;
                $formInsert['is_fvf_main_sku'] =  0;
                $formInsert['is_fvf_main_resource'] =  0;
                $formInsert['is_fvf_main_subresource'] =  0;
                $formInsert['fvf_main_sites'] =  null;
                $formInsert['fvf_main_plants'] =  null;
                $formInsert['fvf_main_areas'] =  null;
                $formInsert['fvf_main_lines'] =  null;
                $formInsert['fvf_main_skus'] =  null;
                $formInsert['fvf_main_resources'] =  null;
                $formInsert['fvf_main_subresources'] =  null;
                $formInsert['fvf_main_resource_question'] =  null;
                $formInsert['fvf_main_subresource_question'] =  null;
                $formInsert['fvf_main_sku_question'] =  null;
                $formInsert['nc_form_id'] = null;
            }

            //@kiran@24012025
            $formInsert['cronjob_ncremainder_time'] =  $formInsert['cronjob_ncremainder_time'] ? $formInsert['cronjob_ncremainder_time'] : 0;
            
            //Remove users in case of clone to other module
            if(!$formData->linked_main_form && $formData->moduleID != $formData->module_id){
                //$formInsert['assigned_users'] = ''; //@kiran@28022025 - clone_assigned_users is non-mandatory, meaning the users will remain the same as in the cloned form.
                if(is_array($formData->clone_assigned_users) && !empty($formData->clone_assigned_users)){
                    $formInsert['assigned_users'] = implode(',',$formData->clone_assigned_users);
                }
                $formInsert['fvfmain_workflow_users'] = '';
                $formInsert['approver_users'] = '';
                $formInsert['fvf_nc_users'] = '';
                $formInsert['fvf_nc_approvers'] = '';
                $formInsert['email_notification_users'] = '';
            }

            //Clone version
            $versionData = null;
            if(!$formData->linked_main_form && $formData->cloneType == 'create_new_type_version'){
                //Last clonned version
                $versionData = $this->db->select('count(workflow_version) as workflow_version')
                    ->from('form_via_form_main_forms')
                    ->where('clone_reference_id', $formData->fvf_main_form_id)
                    ->where('workflow_approve_status !=', '2') //2 = Rejected
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->order_by('fvf_main_form_id', 'desc')
                    ->get()
                    ->row();
                
                $rejectedVersionData = $this->db->select('workflow_version as rejected_workflow_version')
                    ->from('form_via_form_main_forms')
                    ->where('fvf_main_form_id', $formData->fvf_main_form_id)
                    ->where('workflow_approve_status', '2') //2 = Rejected
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->order_by('fvf_main_form_id', 'asc')
                    ->get()
                    ->row();

                // echo "<pre>";
                // print_r($versionData);
                // print_r($rejectedVersionData);
                $newVersion = $versionData && $versionData->workflow_version != 0 ? $versionData->workflow_version + 2 : 2;
                if($rejectedVersionData)
                {
                    $newVersion = $rejectedVersionData->rejected_workflow_version == 0 ? 1 : $rejectedVersionData->rejected_workflow_version;
                }

                // echo "New Version = ".$newVersion;
                // die;
                //$formInsert['workflow_version'] = $versionData && $versionData->workflow_version != 0 ? $versionData->workflow_version+0.2 : 1.1;
                // $formInsert['workflow_version'] = $versionData && $versionData->workflow_version != 0 ? ($formData->workflow_approve_status==2 ? ($versionData->workflow_version + 1) : ($versionData->workflow_version+2)) : 2;//@mitesh@09022026#WorflowVersioning 
                // $formInsert['workflow_version'] = $versionData && $versionData->workflow_version != 0 ? ($formData->workflow_approve_status==2 ? ($versionData->workflow_version + 1) : ($versionData->workflow_version+2)) : 1;//@mitesh@09022026#WorflowVersioning 
                $formInsert['workflow_version'] = $newVersion;//@mitesh@13042026#WorflowVersioning 
                $formInsert['clone_reference_id'] = 0;

                // print_r($formInsert);
                // die;
            }

            //@maulik@23012025 - on clonning NPD master (9) status workflow set new form workflow status as NPD draft hero
            // if(!$formData->linked_main_form && $_SERVER['HTTP_HOST'] == 'dfos.azurewebsites.net' && $formData->workflow_approve_status == 9){
            if(!$formData->linked_main_form && $_SERVER['HTTP_HOST'] == HERO_URL){ //@maulik@07032025 ## hero url department id 13 while cloning using new version checksheet make its status as NPD DRAFT
                $currentModuleData = $this->db->select('module_id,module_department')
                    ->from('modules')
                    ->where('module_id', $this->module_id)
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    ->limit(1)
                    ->get()
                    ->row();

                if ($currentModuleData && $currentModuleData->module_department == 13) {
                // if ($currentModuleData ) {
                    if ($formData->cloneType === 'create_new_type_version' || $formData->workflow_approve_status == 9) {
                        $formInsert['workflow_approve_status'] = 10; // NPD Draft for both conditions
                    }
                }
                
                // if ($currentModuleData) {
                //     $formInsert['workflow_approve_status'] = 10; // NPD Draft
                // }
            }
            //end@maulik

            $this->db->set($formInsert);
            $this->db->insert("form_via_form_main_forms");
            $new_form_id = $this->db->insert_id();
            
            if(!$new_form_id){
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Something went wrong with clonning of forms.');
                redirect($_SERVER['HTTP_REFERER'],'refresh');
            }

            //@mitesh@18032026#PQCSLinkage - reset pqcs_confirmation to 0 
            $this->db->query("UPDATE form_via_form_main_forms SET pqcs_linked_with = $new_form_id WHERE pqcs_linked_with = $existingFormId");

            //@mitesh@09022026#WorflowVersioning 
            if($formData->cloneType == 'create_new_type_version'){
                // Update the current versioning with 1,2,3 ...
                $this->updateWorkflowVersion($formData->fvf_main_form_id);
            }

            //@kiran@23012025 - copy ifblock conditions
            if(!$linkedMainForm){
                if($formData->selectType == 'with_question'){
                    //Clone ifblock conditions
                    $this->cloneIFblockconditions($formData,$new_form_id);
                    //Clone process category , termination , edit-disable conditions
                    $this->cloneProcessConditions($formData,$new_form_id);
                }
            }
            //End

            //@kiran@24012025 - Clone sequence approvers
            $this->cloneSequenceApprovers($formData,$new_form_id);

            //Update clone version to all clone reference forms
            if(!$formData->linked_main_form && $formData->cloneType == 'create_new_type_version'){
                //Update lastest version in main form formData form
                // $versionNew = $versionData && $versionData->workflow_version != 0 ? $versionData->workflow_version+0.1 : 1.0;
                $versionNew = $versionData && $versionData->workflow_version != 0 ? $versionData->workflow_version+1 : 1;//@mitesh@09022026#WorflowVersioning 
                $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$formData->fvf_main_form_id,array('workflow_version'=>$versionNew,'clone_reference_id'=>$formData->fvf_main_form_id));
                //Update clone reference ID
                $this->db->where('clone_reference_id',$formData->fvf_main_form_id);
                $this->db->where('fvf_main_form_id !=',$new_form_id);
                $this->db->update('form_via_form_main_forms',array('clone_reference_id'=>$new_form_id));
            }
            
            //Update connector Data for secondary form
            if($linkedMainForm && $formData->is_secondary == 1){
                $this->updateIFblockProcessConditions($formData,$linkedMainForm,$new_form_id);
            }

            //@kiran@19022025 - Update TypeID for information Form Node
            if($linkedMainForm && $formData->is_informationform == 1){
                $this->db->query("UPDATE form_via_form_node_connector SET typeID = {$new_form_id} WHERE fvf_main_form_id = {$linkedMainForm} AND typeID = {$formData->fvf_main_form_id}");
            }
            
            //Clone bot data
            if(!$formData->is_informationform){
                $this->cloneBotData($formData,$new_form_id);
            }

            //Clone form-questions for with_question and information form
            if($formData->selectType == 'with_question' || $formData->is_informationform !=0){
                $this->cloneSectionQuestions($formData,$new_form_id);
            }

            return $new_form_id;

        }catch (Exception $e) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Something went wrong with clonning of forms.');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
    }

    //@mitesh@09022026#WorflowVersioning
    private function updateWorkflowVersion($fvf_main_form_id){
        $query = "SELECT f.fvf_main_form_id,f.clone_reference_id,f.workflow_version 
            FROM form_via_form_main_forms f 
            WHERE f.clone_reference_id=$fvf_main_form_id 
            AND f.workflow_approve_status!='2'
            AND f.deleted_at='0000-00-00 00:00:00' 
            ORDER BY f.fvf_main_form_id ASC";
            
        $result = $this->db->query($query)->result();
        $version = 1;
        foreach($result as $row){
            $this->db->where('fvf_main_form_id',$row->fvf_main_form_id);
            $this->db->update('form_via_form_main_forms',array('workflow_version'=>$version));
            $version++;
        }
    }

    //Find secondary forms
    private function cloneSecondaryForms($formData,$new_form_id,$sendcompanyData=null){
        $sndforms = $this->db->from('form_via_form_main_forms')
            ->select('fvf_main_form_id,linked_main_form,is_secondary,is_informationform,company_id')
            ->where('linked_main_form', $formData->fvf_main_form_id)
            ->where('is_secondary', 1)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get()
            ->result();
        if (!$sndforms) {
            return true; // Secondary form not found
        }
        foreach($sndforms as $form){
            $form->moduleID = $formData->moduleID;
            $form->clone_remark = '';
            $form->cloneType = $formData->cloneType;
            $form->selectType = $formData->selectType;
            $form->clone_assigned_users = $formData->clone_assigned_users;
            $new_secondary_form_id =$this->CloneFormData($form,$new_form_id);
            if (!$new_secondary_form_id) {  // Return false only if cloning fails
                return false;
            }
        }
        return true;  // Successfully cloned all secondary forms
    }

    //Find information forms
    private function cloneInformationForm($formData,$new_form_id){
        $infoforms = $this->db->from('form_via_form_main_forms')
            ->select('fvf_main_form_id,linked_main_form,is_secondary,is_informationform,company_id')
            ->where('linked_main_form', $formData->fvf_main_form_id)
            ->where('is_informationform', 1)
            ->get()
            ->result();
        if (!$infoforms) {
            return true; // Information form not found
        }
        foreach($infoforms as $form){
            $form->moduleID = $formData->moduleID;
            $form->clone_remark = '';
            $form->cloneType = $formData->cloneType;
            $form->selectType = $formData->selectType;
            $form->clone_assigned_users = $formData->clone_assigned_users;
            $new_secondary_form_id =$this->CloneFormData($form,$new_form_id);
            if (!$new_secondary_form_id) {  // Return false only if cloning fails
                return false;
            }
        }
        return true;
    }

    //Clone Sections
    private function cloneSectionQuestions($formData,$new_form_id){
        $sections = $this->db->from('form_via_form_main_sections')
            ->where('fvf_main_form_id', $formData->fvf_main_form_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            //->order_by('order_sequence', 'asc') //@kiran@18032025-Order sequence issue resolved
            ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END", "ASC") //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
            ->get()
            ->result();
        if (empty($sections)) return false;
        
        foreach ($sections as $section) {
            $dataSection = $this->prepareInsertData((array)$section, [
                'fvf_section_id' => null,
                'fvf_main_form_id' => $new_form_id,
                'order_sequence' => 0, //@kiran@18032025-Order sequence issue resolved
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_main_sections', $dataSection);
            $new_section_id = $this->db->insert_id();
            if ($new_section_id) {
                $questions = $this->db->from('form_via_form_main_fields')
                    ->where('fvf_main_form_id', $formData->fvf_main_form_id)
                    ->where('fvf_section_id', $section->fvf_section_id)
                    ->where('deleted_at', '0000-00-00 00:00:00')
                    //->order_by('order_sequence', 'asc') //@kiran@18032025-Order sequence issue resolved
                    ->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC") //@kiran@13052025-Bug - Hero - While cloning check sheet, sequence of sections is getting changed
                    ->get()
                    ->result();
                $this->cloneQuestions($questions, $new_form_id, $new_section_id);

                //@kiran@02022026#conditionalsectionopen - Update next section id options
                $this->updateNextSectionIdOptions($formData,$new_form_id,$section->fvf_section_id,$new_section_id);
            }
        }
    }

    //@kiran@02022026#conditionalsectionopen - Update next section id options in clonning functionality
    private function updateNextSectionIdOptions($formData,$new_form_id,$old_section_id,$new_section_id) {
        if($formData->enable_conditional_sections == 1){
            $this->db->select("GROUP_CONCAT(o.fvf_main_field_option_id) as field_option_ids");
            $this->db->from("form_via_form_main_field_options AS o");
            $this->db->join('form_via_form_main_fields AS f','f.fvf_main_field_id = o.fvf_main_field_id','inner');
            $this->db->where('f.fvf_main_form_id', $new_form_id);
            $this->db->where('f.is_conditional_section_qn',1);
            $this->db->where("o.next_section_id",$old_section_id);
            $this->db->where('o.deleted_at', '0000-00-00 00:00:00');
            $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
            $query = $this->db->get();
            $data = $query->row();
            if($data && $data->field_option_ids){
                $field_option_ids = explode(',', $data->field_option_ids);
                if(!$field_option_ids){
                    return false;
                }
                $this->db->where_in('fvf_main_field_option_id', $field_option_ids);
                $this->db->update('form_via_form_main_field_options', ['next_section_id' => $new_section_id]);
            }
            return true;
        }
        return false;
    }

    //Clone Section-questions
    private function cloneQuestions($questions, $new_form_id, $new_section_id) {
        $chunks = array_chunk($questions, 10);
        foreach ($chunks as $chunk) {
            foreach ($chunk as $question) {
                $data = $this->prepareInsertData((array)$question, [
                    'fvf_main_field_id' => null,
                    'fvf_main_form_id' => $new_form_id,
                    'fvf_section_id' => $new_section_id,
                    //'global_tag_id' => 0, //@gunjan@11022025 - code commented by gunjan to resolve global tag clonning issue.
                    'question_resources' => null,
                    'question_material' => null,
                    'question_sku' => null,  
                    'question_user' => null,
                    'created_at' => CURRENT_DATETIME,
                    'updated_at' => CURRENT_DATETIME,
                    'fvf_main_field_workflow_targetdate' => 0,
                    'fvf_main_field_workflow_is_volunteer' => 0,
                    'fvf_main_field_workflow_users' => '',
                    'fvfmain_optionworkflow_ncusers' => '',
                    'drilldown_relational_qn_id' => 0,
                    'fvf_main_field_image'=>'',
                    'fvf_main_field_video'=>'',
                    'fvf_main_field_pdf'=>'',
                    'fvf_main_field_excel'=>'', //@mitesh@28012026#question_excel
                    'order_sequence' => 0, //@kiran@18032025-Order sequence issue resolved
                ]);
                unset($data['parent_question_id']); // Column not exists
                unset($data['parent_question_opn_id']); // Column not exists
                unset($data['column_width']); // Column not exists
                $this->db->insert('form_via_form_main_fields', $data);
                $new_question_id = $this->db->insert_id();
                
                if ($new_question_id) {
                    
                    //Update ifblock conditions question ID #updateblockupdate //@kiran@28082025 - check any conditions exists before update
                    $ifblockExists = $this->db->where('left_form_id', $new_form_id)
                        ->where('question_id', $question->fvf_main_field_id)
                        ->where('deleted_at',null) //@kiran@12112025#ifblocksoftdelete
                        ->count_all_results('form_via_form_if_blocks');
                    if ($ifblockExists > 0) {
                        $this->db->query("UPDATE form_via_form_if_blocks SET question_id = {$new_question_id} WHERE left_form_id = {$new_form_id} AND question_id = {$question->fvf_main_field_id}");
                    }

                    //Update process conditions question ID //@kiran@28082025 - check any conditions exists before update
                    $processExists = $this->db->where('left_form_id', $new_form_id)
                        ->where('question_id', $question->fvf_main_field_id)
                        ->count_all_results('form_via_form_processcate_conditions');
                    if ($processExists > 0) {
                        $this->db->query("UPDATE form_via_form_processcate_conditions SET question_id = {$new_question_id} WHERE left_form_id = {$new_form_id} AND question_id = {$question->fvf_main_field_id}");
                    }

                    $options = $this->db->get_where('form_via_form_main_field_options', [
                        'fvf_main_field_id' => $question->fvf_main_field_id,
                        'deleted_at' => '0000-00-00 00:00:00'
                    ])->result();
                    $this->cloneOptions($options, $new_question_id);
                }
            }
        }
    }

    //Clone Question-options
    private function cloneOptions($options, $new_question_id) {
        foreach ($options as $option) {
            $data = $this->prepareInsertData((array)$option, [
                'fvf_main_field_option_id' => null,
                'fvf_main_field_id' => $new_question_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'fvfmain_optionworkflow_users' => null
            ]);
            $this->db->insert('form_via_form_main_field_options', $data);
            $new_option_id = $this->db->insert_id();
            if ($new_option_id) {
                $opt_questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                    'option_id' => $option->fvf_main_field_option_id,
                    'question_id' => $option->fvf_main_field_id,
                    'deleted_at' => '0000-00-00 00:00:00'
                ])->result();
                $this->cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id);
            }
        }
    }

    //Clone Option-questions (Relation questions)
    private function cloneOptionQuestions($opt_questions, $new_question_id, $new_option_id) {
        foreach ($opt_questions as $opt_question) {
            $data = $this->prepareInsertData((array)$opt_question, [
                'opt_question_id' => null,
                'question_id' => $new_question_id,
                'option_id' => $new_option_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
            $new_opt_question_id = $this->db->insert_id();
            
            if ($new_opt_question_id) {
                $opt_question_options = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                    'opt_question_id' => $opt_question->opt_question_id,
                    'deleted_at' => '0000-00-00 00:00:00' //@kiran@08092025
                ])->result();
                $this->cloneOptionQuestionOptions($opt_question_options, $new_opt_question_id, $new_question_id);
            }

            #@mitesh@17092025 - Add Level2 Dropdown Questions
            $level2Questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                    'option_id' => null,
                    'question_id' => $opt_question->question_id,
                    'rel_opt_question_id' => $opt_question->opt_question_id,
                    'deleted_at' => '0000-00-00 00:00:00'
                ])->result();

            foreach($level2Questions as $level2Question)
            {
                $newRelOptionId = "";
                if($level2Question->rel_option_id)
                {
                    $level2OptionData = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                        'ans_opt_question_id' => $level2Question->rel_question_id,
                        'opt_question_id' => $level2Question->rel_opt_question_id,
                        'deleted_at' => '0000-00-00 00:00:00'
                    ])->row();

                    if($level2OptionData)
                    {
                        $data = $this->prepareInsertData((array)$level2OptionData, [
                            'ans_opt_question_id' => null,
                            'opt_question_id' => $new_opt_question_id,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME
                        ]);
                        $newRelOptionId = $this->db->insert('form_via_form_main_fields_opt_question_options', $data);
                    }
                }

                if($newRelOptionId)
                {
                    $data = $this->prepareInsertData((array)$level2Question, [
                        'opt_question_id' => null,
                        'question_id' => $new_question_id,
                        'rel_opt_question_id' => $new_opt_question_id,
                        'rel_option_id' => $newRelOptionId,
                        'created_at' => CURRENT_DATETIME,
                        'updated_at' => CURRENT_DATETIME
                    ]);

                    $this->db->insert('form_via_form_main_fields_opt_questions', $data);
                    $level2OptQuestionId = $this->db->insert_id();

                    $level2QuestionOptions = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                        'opt_question_id' => $level2Question->opt_question_id,
                        'deleted_at' => '0000-00-00 00:00:00'
                    ])->result();

                    foreach($level2QuestionOptions as $level2QuestionOption)
                    {
                        $data = $this->prepareInsertData((array)$level2QuestionOption, [
                            'ans_opt_question_id' => null,
                            'opt_question_id' => $level2OptQuestionId,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME
                        ]);
                        $this->db->insert('form_via_form_main_fields_opt_question_options', $data);
                    }   
                }   
            } 
            #end@mitesh@17092025 - Add Level2 Dropdown Questions 
        }
    }

    //Clone option-questions options
    private function cloneOptionQuestionOptions($opt_question_options, $new_opt_question_id, $new_question_id=null) {
        foreach ($opt_question_options as $opt_question_option) {
            $data = $this->prepareInsertData((array)$opt_question_option, [
                'ans_opt_question_id' => null,
                'opt_question_id' => $new_opt_question_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_main_fields_opt_question_options', $data);
            //@kiran@21072025 - Improvement : When we clone any checksheet which has second level drilldown in dropdown answer type, then second level conditions should also be copied in case of send to master and workflow clone.
            $new_qn_opt_id = $this->db->insert_id();
            if ($new_qn_opt_id) {
                $opt_relation_questions = $this->db->get_where('form_via_form_main_fields_opt_questions', [
                    'rel_opt_question_id' => $opt_question_option->opt_question_id,
                    'rel_option_id' => $opt_question_option->ans_opt_question_id,
                    'deleted_at' => '0000-00-00 00:00:00'
                ])->result();
                $this->cloneSecondLevelRelationQuestion($opt_relation_questions, ["rel_opt_question_id"=>$new_opt_question_id,"rel_option_id"=>$new_qn_opt_id,"new_question_id"=> $new_question_id]);
            }
            //end@kiran
        }
    }

    //@kiran@21072025 - Improvement : When we clone any checksheet which has second level drilldown in dropdown answer type, then second level conditions should also be copied in case of send to master and workflow clone.
    private function cloneSecondLevelRelationQuestion($relation_questions,$newData){
        foreach ($relation_questions as $rel_question) {
            $data = $this->prepareInsertData((array)$rel_question, [
                'opt_question_id' => null,
                'question_id' => $newData['new_question_id'],
                'rel_opt_question_id' => $newData['rel_opt_question_id'],
                'rel_option_id' => $newData['rel_option_id'],
                'option_id' => null,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_main_fields_opt_questions', $data);
            $new_opt_question_id = $this->db->insert_id();
            if ($new_opt_question_id) {
                $relational_question_options = $this->db->get_where('form_via_form_main_fields_opt_question_options', [
                    'opt_question_id' => $rel_question->opt_question_id,
                ])->result();
                if(!empty($relational_question_options)) {
                    foreach ($relational_question_options as $opt_question_option) {
                        $data = $this->prepareInsertData((array)$opt_question_option, [
                            'ans_opt_question_id' => null,
                            'opt_question_id' => $new_opt_question_id,
                            'created_at' => CURRENT_DATETIME,
                            'updated_at' => CURRENT_DATETIME
                        ]);
                        $this->db->insert('form_via_form_main_fields_opt_question_options', $data);
                    }
                }
            }
        }
    }
    //end@kiran@21072025
    
    private function prepareInsertData($data, $overrides) {
        foreach ($overrides as $key => $value) {
            $data[$key] = $value;
        }
        return $data;
    }
    
    private function cloneConnectorData_21022025($formData,$new_form_id){
        $connectors = $this->db->get_where('form_via_form_node_connector', [
            'deleted_at' => '0000-00-00 00:00:00',
            'fvf_main_form_id' => $formData->fvf_main_form_id,
        ])->result();
        if(!$connectors){
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Connector data not found');
            redirect($_SERVER['HTTP_REFERER'],'refresh');
        }
        foreach ($connectors as $connectorData) {
            $oldConnectorID = $connectorData->fvf_node_connector_id;
            unset($connectorData->fvf_node_connector_id);
            $data = $this->prepareInsertData((array)$connectorData, [
                'fvf_main_form_id' => $new_form_id,
                'left_node_id' => $connectorData->left_node_id == $formData->fvf_main_form_id ? $new_form_id : $connectorData->left_node_id, 
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_node_connector', $data);
            $insertedId = $this->db->insert_id();
            //Update IFblock conditions connectorID #updateblockupdate
            $this->db->where('connector_id', $oldConnectorID);
            $this->db->where('form_id',$new_form_id);
            $this->db->where('deleted_at',null); //@kiran@12112025#ifblocksoftdelete
            $this->db->update('form_via_form_if_blocks', ['connector_id' => $insertedId]);
        }
    }

    //@kiran@21022025 - New function created and code modified due to deadlock table issue
    private function cloneConnectorData_10042025_ifblockissue($formData, $new_form_id) {
        $connectors = $this->db->get_where('form_via_form_node_connector', [
            'deleted_at' => '0000-00-00 00:00:00',
            'fvf_main_form_id' => $formData->fvf_main_form_id,
        ])->result_array(); // Get as array for better handling
    
        if (empty($connectors)) {
            return false;
        }
    
        $old_to_new_connector_ids = [];
        $cloned_data = [];
    
        // Prepare batch insert data
        foreach ($connectors as $connector) {
            $oldConnectorID = $connector['fvf_node_connector_id'];
            unset($connector['fvf_node_connector_id']); // Remove old ID
            
            $connector['fvf_main_form_id'] = $new_form_id;
            $connector['left_node_id'] = ($connector['left_node_id'] == $formData->fvf_main_form_id) ? $new_form_id : $connector['left_node_id'];
            $connector['created_at'] = CURRENT_DATETIME;
            $connector['updated_at'] = CURRENT_DATETIME;
    
            $cloned_data[] = $connector;
            $old_to_new_connector_ids[$oldConnectorID] = null; // Placeholder for new ID
        }
        
        $batchSize = 5; // Adjust based on performance testing
        $chunks = array_chunk($cloned_data, $batchSize);
        foreach ($chunks as $batch) {
            $this->db->insert_batch('form_via_form_node_connector', $batch);
        }
    
        // Fetch newly inserted IDs
        $last_insert_id = $this->db->insert_id();
        foreach ($old_to_new_connector_ids as $old_id => $new_id) {
            $old_to_new_connector_ids[$old_id] = $last_insert_id++;
        }
    
        // Update IF block conditions with new connector IDs
        foreach ($old_to_new_connector_ids as $old_id => $new_id) {
            $this->db->where('connector_id', $old_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->where('deleted_at',null); //@kiran@12112025#ifblocksoftdelete
            $this->db->update('form_via_form_if_blocks', ['connector_id' => $new_id]);
        }
    
        return true;
    }

    //@kiran@10042025 - Bug :- If-Block conditions do not appear when cloning from one module to another for the first time. However, working fine on the second attempt.
    private function cloneConnectorData($formData, $new_form_id) {
        $connectors = $this->db->get_where('form_via_form_node_connector', [
            'deleted_at' => '0000-00-00 00:00:00',
            'fvf_main_form_id' => $formData->fvf_main_form_id,
        ])->result_array();
    
        if (empty($connectors)) {
            return false;
        }
        
        $old_to_new_connector_ids = [];
        $cloned_data = [];
    
        // Prepare batch insert data and maintain mapping
        foreach ($connectors as $connector) {
            $oldConnectorID = $connector['fvf_node_connector_id'];
            unset($connector['fvf_node_connector_id']);
            
            $connector['fvf_main_form_id'] = $new_form_id;
            $connector['left_node_id'] = ($connector['left_node_id'] == $formData->fvf_main_form_id) ? $new_form_id : $connector['left_node_id'];
            $connector['created_at'] = CURRENT_DATETIME;
            $connector['updated_at'] = CURRENT_DATETIME;
    
            $cloned_data[] = $connector;
            $old_to_new_connector_ids[$oldConnectorID] = null;
        }
    
        // Insert records one by one to properly track IDs
        foreach ($cloned_data as $index => $data) {
            $this->db->insert('form_via_form_node_connector', $data);
            $new_id = $this->db->insert_id();
            
            // Update the mapping with the actual new ID
            $old_id = array_keys($old_to_new_connector_ids)[$index];
            $old_to_new_connector_ids[$old_id] = $new_id;
        }
    
        // Update IF block conditions with new connector IDs
        foreach ($old_to_new_connector_ids as $old_id => $new_id) {
            $this->db->where('connector_id', $old_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->where('deleted_at',null); //@kiran@12112025#ifblocksoftdelete
            $this->db->update('form_via_form_if_blocks', ['connector_id' => $new_id]);
        }
    
        return true;
    }

    private function cloneIFblockconditions_21022025($formData,$new_form_id){
        $ifconditions = $this->db->get_where('form_via_form_if_blocks', [
            'form_id' => $formData->fvf_main_form_id,
        ])->result();
        if(!$ifconditions){
            return false;
        }
        foreach ($ifconditions as $ifblockdata) {
            unset($ifblockdata->id);
            $data = $this->prepareInsertData((array)$ifblockdata, [
                'form_id' => $new_form_id,
                'left_form_id' => $ifblockdata->left_form_id == $formData->fvf_main_form_id ? $new_form_id : $ifblockdata->left_form_id, 
                'created_at' => CURRENT_DATETIME,
                'if_block_users' => $formData->module_id != $formData->moduleID ? '' : $ifblockdata->if_block_users,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('form_via_form_if_blocks', $data);
            $insertedId = $this->db->insert_id();
            //Update uniqueID to new entries #updateblockupdate
            $this->db->where('unique_id', $ifblockdata->unique_id);
            $this->db->where('form_id',$new_form_id);
            $this->db->where('deleted_at',null); //@kiran@12112025#ifblocksoftdelete
            $this->db->update('form_via_form_if_blocks', ['unique_id' => $insertedId]);
        }
    }

    //@kiran@21022025 - New function created and code modified due to deadlock table issue
    private function cloneIFblockconditions($formData, $new_form_id) {
        $ifconditions = $this->db->get_where('form_via_form_if_blocks', [
            'form_id' => $formData->fvf_main_form_id,
            'deleted_at' => null //@kiran@12112025#ifblocksoftdelete
        ])->result_array(); // Fetch as array
    
        if (empty($ifconditions)) {
            return false;
        }
    
        $old_to_new_unique_ids = [];
        $cloned_data = [];
    
        // Prepare batch insert data
        foreach ($ifconditions as $ifblock) {
            $oldUniqueID = $ifblock['unique_id'];
            unset($ifblock['id']); // Remove old primary key
    
            $ifblock['form_id'] = $new_form_id;
            $ifblock['left_form_id'] = ($ifblock['left_form_id'] == $formData->fvf_main_form_id) ? $new_form_id : $ifblock['left_form_id'];
            $ifblock['if_block_users'] = ($formData->module_id != $formData->moduleID) ? '' : $ifblock['if_block_users'];
            $ifblock['created_at'] = CURRENT_DATETIME;
            $ifblock['updated_at'] = CURRENT_DATETIME;
    
            $cloned_data[] = $ifblock;
            $old_to_new_unique_ids[$oldUniqueID] = null; // Placeholder
        }
        
        $batchSize = 5; // Adjust based on performance testing
        $chunks = array_chunk($cloned_data, $batchSize);
        foreach ($chunks as $batch) {
            $this->db->insert_batch('form_via_form_if_blocks', $batch);
        }
        
        // Fetch newly inserted IDs
        $last_insert_id = $this->db->insert_id();
        foreach ($old_to_new_unique_ids as $old_id => $new_id) {
            $old_to_new_unique_ids[$old_id] = $last_insert_id++;
        }
        
        // Update new records with the new unique_id values
        foreach ($old_to_new_unique_ids as $old_id => $new_id) {
            $this->db->where('unique_id', $old_id);
            $this->db->where('form_id', $new_form_id);
            $this->db->where('deleted_at',null); //@kiran@12112025#ifblocksoftdelete
            $this->db->update('form_via_form_if_blocks', ['unique_id' => $new_id]);
        }
    
        return true;
    }
    
    private function cloneProcessConditions($formData,$new_form_id){
        $processconditions = $this->db->get_where('form_via_form_processcate_conditions', [
            'form_id' => $formData->fvf_main_form_id,
        ])->result();
        if(!$processconditions){
            return false;
        }
        foreach ($processconditions as $processdata) {
            unset($processdata->id);
            $data = $this->prepareInsertData((array)$processdata, [
                'form_id' => $new_form_id,
                'left_form_id' => $processdata->left_form_id == $formData->fvf_main_form_id ? $new_form_id : $processdata->left_form_id,
                'edit_disable_form_id' => $processdata->edit_disable_form_id == $formData->fvf_main_form_id ? $new_form_id : $processdata->edit_disable_form_id, 
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            unset($data['retrigger_form_id']); // Column not exists
            $this->db->insert('form_via_form_processcate_conditions', $data);
        }
    }
    private function cloneBotData($formData,$new_form_id){
        $botlist = $this->db->get_where('bot_configurations', [
            'form_id' => $formData->fvf_main_form_id,
            'modules_url_id' => null,
            'deleted_at' => null
        ])->result();
        if(!$botlist){
            return false;
        }
        foreach ($botlist as $botdata) {
            unset($botdata->id);
            $data = $this->prepareInsertData((array)$botdata, [
                'form_id' => $new_form_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME
            ]);
            $this->db->insert('bot_configurations', $data);
        }
    }
    private function updateIFblockProcessConditions($formData,$linkedMainForm,$new_form_id){
        // Update Node-connectors: left_node_id //@kiran@28082025 - check any conditions exists before update
        $exists = $this->db->where('fvf_main_form_id', $linkedMainForm)
            ->where('left_node_id', $formData->fvf_main_form_id)
            ->count_all_results('form_via_form_node_connector');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_node_connector SET left_node_id = {$new_form_id} WHERE fvf_main_form_id = {$linkedMainForm} AND left_node_id = {$formData->fvf_main_form_id}");
        }

        // Update Node-connectors: typeID //@kiran@28082025 - check any conditions exists before update
        $exists = $this->db->where('fvf_main_form_id', $linkedMainForm)
            ->where('typeID', $formData->fvf_main_form_id)
            ->count_all_results('form_via_form_node_connector');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_node_connector SET typeID = {$new_form_id} WHERE fvf_main_form_id = {$linkedMainForm} AND typeID = {$formData->fvf_main_form_id}");
        }

        // Update ifblock conditions: left_form_id //@kiran@28082025 - check any conditions exists before update
        $exists = $this->db->where('form_id', $linkedMainForm)
            ->where('left_form_id', $formData->fvf_main_form_id)
            ->where('deleted_at',null) //@kiran@12112025#ifblocksoftdelete
            ->count_all_results('form_via_form_if_blocks');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_if_blocks SET left_form_id = {$new_form_id} WHERE form_id = {$linkedMainForm} AND left_form_id = {$formData->fvf_main_form_id}");
        }

        // Update ifblock conditions: right_form_id //@kiran@28082025 - check any conditions exists before update
        $exists = $this->db->where('form_id', $linkedMainForm)
            ->where('right_form_id', $formData->fvf_main_form_id)
            ->where('deleted_at',null) //@kiran@12112025#ifblocksoftdelete
            ->count_all_results('form_via_form_if_blocks');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_if_blocks SET right_form_id = {$new_form_id} WHERE form_id = {$linkedMainForm} AND right_form_id = {$formData->fvf_main_form_id}");
        }

        // Update process conditions: left_form_id //@kiran@28082025 - check any conditions exists before update
        $exists = $this->db->where('form_id', $linkedMainForm)
            ->where('left_form_id', $formData->fvf_main_form_id)
            ->count_all_results('form_via_form_processcate_conditions');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_processcate_conditions SET left_form_id = {$new_form_id} WHERE form_id = {$linkedMainForm} AND left_form_id = {$formData->fvf_main_form_id}");
        }

        // Update process conditions: edit_disable_form_id
        $exists = $this->db->where('form_id', $linkedMainForm)
            ->where('edit_disable_form_id', $formData->fvf_main_form_id)
            ->count_all_results('form_via_form_processcate_conditions');
        if ($exists > 0) {
            $this->db->query("UPDATE form_via_form_processcate_conditions SET edit_disable_form_id = {$new_form_id} WHERE form_id = {$linkedMainForm} AND edit_disable_form_id = {$formData->fvf_main_form_id}");
        }
    }

    //@kiran@24102025 - Clone sequencial approvers
    private function cloneSequenceApprovers($formData,$new_form_id){
        $seqaprs = $this->db->get_where('form_via_form_main_approvers', [
            'form_id' => $formData->fvf_main_form_id,
            'deleted_at' => '0000-00-00 00:00:00'
        ])->result();
        if(!$seqaprs){
            return false;
        }
        foreach ($seqaprs as $seqapr) {
            unset($seqapr->id);
            $data = $this->prepareInsertData((array)$seqapr, [
                'form_id' => $new_form_id,
                'approver_id' => $formData->module_id != $formData->moduleID ? 0 : $seqapr->approver_id,
                'created_at' => CURRENT_DATETIME,
                'updated_at' => CURRENT_DATETIME,
                'deleted_at' => '0000-00-00 00:00:00'
            ]);
            $this->db->insert('form_via_form_main_approvers', $data);
        }
    }

    //@kiran@28022025 - Generate QRcode on clone
    private function generateFormQRcode($new_form_id,$module_id){
        $this->load->model("FormViaFormMainModel");
        $qrdata = array(
            "fvf_main_form_id"=>$new_form_id,
            "module_id"=>$module_id,
            "type" => "main_form"
        );
        $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
        if($fvf_main_qrcode){
            $this->db->where('fvf_main_form_id',$new_form_id);
            $this->db->update('form_via_form_main_forms',array('fvf_main_qrcode'=>$fvf_main_qrcode));
        }
        //End
    }

    //@kiran@01072025 - Generate Open URL qrcode on clone
    private function generateOpenURLQRCode($new_form_id, $module_id) {
        // Build the base URL for the open URL QR code
        $this->load->model('ChecksheetModel');

        // Prepare the URL string
        $url_str = $new_form_id . '?user_id=' . $this->user_id . '&module_id=' . $module_id . '&company_id=' . $this->company_id . '&user_role=' . $this->user_role;

        // Encode the URL string
        $encode_url = base64_encode($url_str);
        $encode_url = str_replace('/', '_', $encode_url);

        // Build the open URL
        $nc_form_open_url = base_url() . '/admin/web/formviaform/openurl/' . $encode_url;

        // @maulik@06-06-2024 - append is_open_url parameter
        $nc_form_open_url .= '?is_open_url=1';

        // Generate the QR code
        $qrdata = array(
            "fvf_main_form_id" => $new_form_id,
            "userid" => $this->user_id,
            "nc_form_open_url" => $nc_form_open_url
        );
        $openurl_qr_code = $this->ChecksheetModel->generateFormQRCode($qrdata);

        // Prepare update data
        $update_qr = array(
            "openurl_qr_code" => $openurl_qr_code,
            "nc_form_open_url" => $nc_form_open_url
        );

        // Update the form record with the new QR code and URL
        $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $new_form_id, $update_qr);
    }
            
}
?>