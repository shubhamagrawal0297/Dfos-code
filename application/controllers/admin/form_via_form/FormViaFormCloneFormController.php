<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class FormViaFormCloneFormController extends CI_Controller {

    public function __construct(){
        parent::__construct();
        if (!isset($this->session->userdata("is_user_logged_in")['USER_ID'])){
            redirect("login",'refresh');
            die();
        }
        
        $this->load->model("FormViaFormMainModel");
        $this->load->model("CommonConnectionModel");
        $this->load->model('ChecksheetModel');
        
        $this->user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $this->module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $this->company_id = $this->session->userdata('company_data')['company_id'];
        $this->plant_id = $this->session->userdata("is_user_logged_in")['PLANT_ID'];
        $this->user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];

    }
    
    public function cloneForm($fvf_main_form_id){

        // Add Condition of workflow limit #vipin@17may2023
        $totalCountLists= $this->FormViaFormMainModel->formViaFormMainListCount(array("company_id"=>$this->company_id,"module_id"=>$this->module_id));

        $module_detail = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$this->module_id);
       
        if(($totalCountLists >= $module_detail->workflow_limit_flag)) {
            $msg = "Maximum workflow creation limit exceeded.";
            $this->session->set_flashdata('error', $msg);
            redirect($_SERVER['HTTP_REFERER'],'refresh');  
        }
        //End Add Condition of workflow limit

        $form_data_v = $this->CloneMainForm($fvf_main_form_id);
        $new_fvf_main_form_id = $form_data_v['inserted_id'];
        if(!$new_fvf_main_form_id) {
            $this->session->set_flashdata('error', 'Something went wrong.');
            redirect($_SERVER['HTTP_REFERER']);
        }        

        $array_arg = array("fvf_main_form_id"=>$fvf_main_form_id,"new_fvf_main_form_id"=>$new_fvf_main_form_id);
        $new_fvf_sub_form_id = $this->CloneSubForm($array_arg);
        // $new_fvf_sub_form_id = $this->CloneSecondaryForm($array_arg);
        $questions_main = $this->CloneMainFormQuestions($array_arg);
        //clone secondary form dataquestion #vipin@07june2023
        $secondary_form_list = $this->db->get_where('form_via_form_main_forms',array('linked_main_form' => $new_fvf_main_form_id))->result();
        foreach ($form_data_v['secondary_form_list_create'] as $value) { 
            $array_arg = array("fvf_main_form_id"=>$form_data_v['old_secondary_form_id'],"new_fvf_main_form_id"=>$value['new_secondary_form_id'],"is_secondary"=>1,"mainform_id"=>$new_fvf_main_form_id);
            $questions_main = $this->CloneMainFormQuestions($array_arg);                        
        }

        $this->session->set_flashdata('success', 'Clonned Successfully.');
        redirect($_SERVER['HTTP_REFERER']);
    }

    function cloneChecksheet()
    {
        //@kiran@26112024#brokenaccesscontrol
        $this->UrlAccessModel->validateModuleAccess();
        
        $userRole = $this->user_role;
        $formId = $_POST['form_id'];
        $selectType = $_POST['select_option'];
        // $moduleId = ($userRole == 2 || $userRole == 7) ? $_POST['clone_destination'] : $this->module_id;
        // @maulik@23092024 - clone with copy and different module selection
        $moduleId = (($userRole == 2 || $userRole == 7) && isset($_POST['clone_destination']) && !empty($_POST['clone_destination'])) ? $_POST['clone_destination'] : $this->module_id;
        $cloneType = $_POST['clone_type'];
        $remark = $_POST['remark']; 

        //@kiran@28062024 - Copy&Version issue in information node question for normal admin
        $selectType = $selectType ? $selectType : 'without_question';

        if($formId && $cloneType && $moduleId)
        {
            $this->db->trans_start(); #StartTransaction

            $totalCountLists= $this->FormViaFormMainModel->formViaFormMainListCount(array("company_id"=>$this->company_id,"module_id"=>$moduleId));
            $module_detail = $this->CommonConnectionModel->getIdWiseData("modules","module_id",$moduleId);
        
            if(($totalCountLists >= $module_detail->workflow_limit_flag)) {
                $msg = "Maximum workflow creation limit exceeded.";
                $this->session->set_flashdata('error', $msg);
                redirect($_SERVER['HTTP_REFERER'],'refresh');  
            }
            //End Add Condition of workflow limit

           

            $cloneWithQuestion = $selectType == 'with_question' ? true : false;
            $form_data_v = $this->CloneMainForm($formId, $cloneWithQuestion,$moduleId,$remark,$cloneType);
            $new_fvf_main_form_id = $form_data_v['inserted_id'];
            if(!$new_fvf_main_form_id) {
                $this->session->set_flashdata('error', 'Something went wrong.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            
            // @Maulik@17062024 Update the workflow_approve_status to 3 (draft) after cloning
            // $update_status = array("workflow_approve_status" => 3);
            // $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $new_fvf_main_form_id, $update_status);
            
            $newMainFormData = $this->Sitefunction->fetchDataSingleRow(
                'form_via_form_main_forms',
                [
                    'fvf_main_form_id'=>$new_fvf_main_form_id,
                ], 
                'open_url_status,openurl_qr_code,nc_form_open_url'
            );

            if($newMainFormData && $newMainFormData->open_url_status == 1) {
                $qrdata = array("fvf_main_form_id"=>$new_fvf_main_form_id,"userid"=>$this->user_id);
                $url_str = $new_fvf_main_form_id.'?user_id='.$this->user_id.'&module_id='.($moduleId).'&company_id='.$this->company_id.'&user_role='.$this->user_role;
                $encode_url = base64_encode($url_str);
                $encode_url = str_replace('/', '_', $encode_url);
                $qrdata['nc_form_open_url'] = base_url().'/admin/web/formviaform/openurl/'.$encode_url;
                $openurl_qr_code = $this->ChecksheetModel->generateFormQRCode($qrdata);
                $update_qr = array("openurl_qr_code"=>$openurl_qr_code, "nc_form_open_url"=> $qrdata['nc_form_open_url']);
                $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$new_fvf_main_form_id,$update_qr);
            }

            $array_arg = array(
                "fvf_main_form_id"=>$formId,
                "new_fvf_main_form_id"=>$new_fvf_main_form_id,
                "module_id"=>$moduleId
            );
            $this->CloneSubForm($array_arg);

            if($selectType == 'with_question')
            {
                $this->CloneMainFormQuestions($array_arg);
                
                //clone secondary form dataquestion #vipin@07june2023
                $this->db->get_where('form_via_form_main_forms',array('linked_main_form' => $new_fvf_main_form_id))->result();
                foreach ($form_data_v['secondary_form_list_create'] as $value) { 
                    $array_arg = array("fvf_main_form_id"=>$value['old_secondary_form_id'],"new_fvf_main_form_id"=>$value['new_secondary_form_id'],"is_secondary"=>1,"mainform_id"=>$new_fvf_main_form_id);
                    $this->CloneMainFormQuestions($array_arg);                        
                }

                //@kiran@23052024#informationForm - Clone
                if($form_data_v['new_information_form_id'] && $form_data_v['old_information_form_id']){
                    $array_arg = array("fvf_main_form_id"=>$form_data_v['old_information_form_id'],"new_fvf_main_form_id"=>$form_data_v['new_information_form_id'],"is_informationform"=>1,"mainform_id"=>$new_fvf_main_form_id);
                    $this->CloneMainFormQuestions($array_arg); 
                }
                //End
            }

            //@kiran@06062024#informationForm - Feature: Clone without question must clone information node form questions.
            if($selectType == 'without_question'){
                if($form_data_v['new_information_form_id'] && $form_data_v['old_information_form_id']){
                    $array_arg = array("fvf_main_form_id"=>$form_data_v['old_information_form_id'],"new_fvf_main_form_id"=>$form_data_v['new_information_form_id'],"is_informationform"=>1,"mainform_id"=>$new_fvf_main_form_id);
                    $this->CloneMainFormQuestions($array_arg); 
                }
            }
            //End

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback(); #Rollback
                $this->session->set_flashdata('error', 'Something went wrong! Please try again');
            } else {
                $this->db->trans_complete(); #Commit
                // @maulik@22012025 ## clone from NPD Master workflow status will changed to NPD Draft
                $currentForm = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id" => $formId),"workflow_approve_status")[0] ?? [];
                $currentModule = $this->Sitefunction->fetchData("modules",array('module_id'=>$this->module_id),'module_department')[0]??[];
                if($_SERVER['HTTP_HOST'] == 'dfos.azurewebsites.net' && $currentModule->module_department == 13 && $currentForm->workflow_approve_status == 9) // make module_department 25 for test in digitalfactory@designx.in
                {
                    $this->db->where('fvf_main_form_id', $new_fvf_main_form_id);
                    $this->db->update('form_via_form_main_forms', ['workflow_approve_status' => 10]);
                    // $npdFormStatus = array("workflow_approve_status" => 10);
                    // $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $new_fvf_main_form_id, $npdFormStatus);
                } else {
                    // @Maulik@17062024 Update the workflow_approve_status to 3 (draft) after cloning
                    $this->db->where('fvf_main_form_id', $new_fvf_main_form_id);
                    $this->db->update('form_via_form_main_forms', ['workflow_approve_status' => 3]);
                    // $update_status = array("workflow_approve_status" => 3);
                    // $this->Sitefunction->updateData("form_via_form_main_forms", "fvf_main_form_id", $new_fvf_main_form_id, $update_status);
                }
                // end@maulik
                $this->session->set_flashdata('success', 'Clonned Successfully.');
            }
        }
        else
        {
            $this->session->set_flashdata('success', 'Invalid request');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function checkMainFormCloneName($formName)
    {
        return $this->Sitefunction->fetchDataSingleRow(
            'form_via_form_main_forms',
            [
                'fvf_main_form_name'=>$formName,
                'deleted_at'=>'0000-00-00 00:00:00'
            ], 
            'fvf_main_form_id'
        );
    }

    function CloneMainForm($fvf_main_form_id,$cloneWithQuestion=true,$moduleId = false,$remark=NULL,$cloneType=NULL){
        $this->db->where("fvf_main_form_id", $fvf_main_form_id);
        $query = $this->db->get("form_via_form_main_forms");
        if($query->num_rows() > 0){
            foreach ($query->result() as $row){ 
                foreach($row as $key=>$val) { 
                //   echo $moduleId.'<br>';
                    if($key != "fvf_main_form_id") {
                        if($key == "fvf_main_form_name"){
                            $formName = $val." Copy";
                            while ($this->checkMainFormCloneName($formName))
                            {
                                $formName = $formName." Copy";
                            }
                            $val = $formName;
                        }
                        // @pravesh @22052024 @for clone users
                        else if($key == "assigned_users" && $cloneType=='create_a_copy'){
                            $getCid = $this->db->get_where('form_via_form_main_forms',array('fvf_main_form_id'=>$fvf_main_form_id))->row_array();
                            $userid = '';
                            if(!empty($getCid)){
                                $getAllAssignedUsers = explode(',',$getCid['assigned_users']);
                                $count=0;
                                foreach($getAllAssignedUsers as $value){ 
                                    $getUser = $this->db->get_where('users',array('user_id'=>$value))->row_array();
                                    //@maulik@06092024- Check if user's modules contain the current $moduleId
                                    if(strpos($getUser['user_modules'], $moduleId) !== false){ 
                                        // Concatenate user IDs with a comma
                                        $userid .= ($count == 0) ? $value : ',' . $value;
                                        $count++;
                                    }

                                }
                            } 
                            $val = $userid;  
                        // @pravesh@30052024-Clone add remark   
                        }else if($key == "clone_remark"){
                            $val = $remark; 
                        // @pravesh@30052024-Create a workflow version
                        }else if($cloneType == "create_new_type_version" && $key=="workflow_version"){   
                            $versionQ = $this->db->order_by('fvf_main_form_id', 'DESC')->get_where('form_via_form_main_forms',array('clone_reference_id'=>$fvf_main_form_id))->row_array();
                            if($versionQ['workflow_version']==NULL){$version= 1.1;}else{$version= $versionQ['workflow_version']+0.2;}
                            $val = $version;
                            
                        // @pravesh@30052024-Create a clone reference id
                        }else if($cloneType == "create_new_type_version" && $key=="clone_reference_id"){   
                            $val = '0'; 
                        }else if($key == "fvf_main_qrcode"){
                            $val = NULL;
                        }
                        else if($key == "module_id"){
                            $val = $moduleId?$moduleId:$val;
                        }
                        else if($key == "fvfmain_workflow_users"){
                            //$val = NULL;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        else if($key == "is_fvfmain_workflow"){
                            //$val = 0;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        else if($key == "created_at" || $key == "updated_at"){
                            $val = CURRENT_DATETIME;
                        }
                        else if($key == "openurl_qr_code"  || $key == "nc_form_open_url"){
                            $val = "";
                        }

                        //@kiran@21062024 - Checksheet clone checksheet tag issue
                        if($key == "global_tag_id"):
                            $val = $row->global_tag_id;
                        endif;
                      
                        $this->db->set($key, $val); 
                    }
                }
            }
           
            $this->db->insert("form_via_form_main_forms");
            $inserted_id = $this->db->insert_id();

            if($cloneType == "create_new_type_version"){
                $versionQ = $this->db->order_by('fvf_main_form_id', 'DESC')->get_where('form_via_form_main_forms',array('clone_reference_id'=>$fvf_main_form_id))->row_array();
                if($versionQ['workflow_version']==NULL){$version= 1.0;}else{$version= $versionQ['workflow_version']+0.1;}
                $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id,array('workflow_version'=>$version,'clone_reference_id'=>$fvf_main_form_id));
                $this->db->where('clone_reference_id',$fvf_main_form_id);
                $this->db->where('fvf_main_form_id !=',$inserted_id);
                $this->db->update('form_via_form_main_forms',array('clone_reference_id'=>$inserted_id));
            }
           
            /*Generate QR*/
            $this->load->model("FormViaFormMainModel");
            $qrdata = array("fvf_main_form_id"=>$inserted_id,"module_id"=>$this->module_id);
            $qrdata['type'] = "main_form";
            $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
            $update_qr = array("fvf_main_qrcode"=>$fvf_main_qrcode);
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$inserted_id,$update_qr);
            /* end */

            $array_cont = array("fvf_main_form_id"=>$fvf_main_form_id,"deleted_at"=>"0000-00-00 00:00:00");
            $node_connectors = $this->Sitefunction->fetchData("form_via_form_node_connector",$array_cont);
            $secondary_form_list_create = [];
            if($node_connectors){
                foreach ($node_connectors as $row){ 
                    if($row->nodeName == 'secondary_form'){
                        //clone secondary form #vipin@07june2023
                        $old_secondary_form_id = $row->typeID;
                        $array_arg = array("fvf_main_form_id"=>$inserted_id,"fvf_second_form_id"=>$row->typeID);
                        $new_secondary_form_id = $this->CloneSecondaryForm($array_arg,$moduleId);
                        $row->typeID = $new_secondary_form_id;
                        $secondary_form_list_create[] = array('old_secondary_form_id' => $old_secondary_form_id,'new_secondary_form_id' => $new_secondary_form_id);
                    }
                    if($row->left_node_type == 'main_form'){
                        $row->left_node_id = $inserted_id;
                    }
                    
                    //@kiran@23052024#informationForm - Clone Info node
                    if($row->nodeName == 'information_form'){
                        $old_information_form_id = $row->typeID;
                        $array_arg = array("fvf_main_form_id"=>$inserted_id,"fvf_second_form_id"=>$row->typeID);
                        $new_information_form_id = $this->CloneInformationForm($array_arg,$moduleId);
                        $row->typeID = $new_information_form_id;
                    }
                    //End

                    /*@kiran@25082023 - Clone-Node-Secondary-form issue*/
                    if($row->left_node_type == 'secondary_form'){
                        $old_leftid = $row->left_node_id;
                        if(!empty($secondary_form_list_create)){
                            $matchingItem = array_reduce($secondary_form_list_create, function ($carry, $item) use ($old_leftid) {
                                if ($item['old_secondary_form_id'] == $old_leftid) {
                                    $carry = $item;
                                }
                                return $carry;
                            });
                            if(!empty($matchingItem)){
                                $row->left_node_id = $matchingItem['new_secondary_form_id'];
                            }
                        }
                    }
                    /*--- end---*/

                    $insert_connet = array();
                    foreach($row as $key=>$val) { 
                        if($key != "fvf_node_connector_id") {
                            if($key == "fvf_main_form_id"){
                                $val = $inserted_id;
                            }
                            if($key == "created_at" || $key == "updated_at"){
                                $val = CURRENT_DATETIME;
                            }            
                            $insert_connet[$key] = $val; 
                        }
                    }
                    $this->db->insert("form_via_form_node_connector",$insert_connet);
                }
            }
            // to clone if block conditions #vipin@07june2023
            $array_cont = array("fvf_main_form_id"=>$inserted_id,"deleted_at"=>"0000-00-00 00:00:00");
            $node_connectors1 = $this->Sitefunction->fetchData("form_via_form_node_connector",$array_cont);

            //@kiran@10072024#botApiImplementation - Clone Bot node
            $oldConnectorData = $this->Sitefunction->fetchData("form_via_form_node_connector",["fvf_main_form_id"=>$fvf_main_form_id]);
            log_message("debug","oldConnectorData-".json_encode($oldConnectorData));
            //End

            if($node_connectors1){
                foreach ($node_connectors1 as $key1 => $row){ 
                    if($row->nodeName == 'deviation'){
                        $old_row = $node_connectors[$key1];
                        $array_cont1 = array("connector_id"=>$old_row->fvf_node_connector_id);
                        $if_block_data = $cloneWithQuestion ? $this->Sitefunction->fetchData("form_via_form_if_blocks",$array_cont1) : false;
                        if($if_block_data){
                            $unique_id = 0;
                            $previous_connector_id = 0;
                            foreach ($if_block_data as $if_block) {
                                if($if_block->operator == null){
                                    $unique_id = 0;
                                }
                                $if_block->form_id = $row->fvf_main_form_id;
                                if($row->left_node_type == 'main_form'){
                                    $if_block->left_form_id = $row->left_node_id;
                                }
                                if($row->left_node_type == 'secondary_form'){
                                    // $second_left_node = $this->db->get_where('form_via_form_node_connector',array('fvf_main_form_id' => $row->fvf_main_form_id,'node2' =>$row->left_node_id))->row();
                                    // $if_block->left_form_id = $second_left_node->typeID;
                                    //@kiran@09042024-IF block conditions clone issue leftformid
                                    $second_left_node = $this->db->get_where('form_via_form_node_connector',array('fvf_main_form_id' => $row->fvf_main_form_id,'node1' =>$row->node2))->row();
                                    $if_block->left_form_id = $row->left_node_id;
                                    $if_block->right_form_id = $second_left_node->typeID;
                                }
                                if($row->right_node_type == 'secondary_form'){
                                    $second_right_node = $this->db->get_where('form_via_form_node_connector',array('fvf_main_form_id' => $row->fvf_main_form_id,'node1' =>$row->node2,'nodeName' => 'secondary_form'))->row();
                                    $if_block->right_form_id = $second_right_node->typeID;
                                }
                                $if_block->connector_id = $row->fvf_node_connector_id;
                                $if_block->unique_id = $unique_id;
                                $if_block->created_at = CURRENT_DATETIME;
                                $insert_block = array();
                                foreach($if_block as $key=>$val) { 
                                    if($key != "id") {
                                        $insert_block[$key] = $val; 
                                    }
                                }
                                // @maulik@29112024 ##Get user IDs mapped to the current module
                                // Remove IF block users when cloning a checksheet from one module to another in cases where the module is not assigned to the IF block user.
                                $this->db->select('user_id');
                                $this->db->from('users');
                                $this->db->where("FIND_IN_SET($moduleId, user_modules) > 0");
                                $module_users_query = $this->db->get();
                                $module_users = $module_users_query->result_array();
                                $module_user_ids = array_column($module_users, 'user_id'); // Extract user IDs

                                // Check if if_block_users is set and matches the module users
                                if (!empty($insert_block['if_block_users'])) {
                                    $if_block_users = explode(',', $insert_block['if_block_users']);
                                    $valid_users = array_intersect($if_block_users, $module_user_ids); // Get valid users

                                    if (!empty($valid_users)) {
                                        $insert_block['if_block_users'] = implode(',', $valid_users); // Keep only valid users
                                    } else {
                                        $insert_block['if_block_users'] = null; // No match, set to null
                                    }
                                } else {
                                    $insert_block['if_block_users'] = null; // No if_block_users, set to null
                                }
                                $this->db->insert('form_via_form_if_blocks',$insert_block);
                                $l_id = $this->db->insert_id();
                                if($unique_id == 0){
                                    $this->db->update('form_via_form_if_blocks',array('unique_id' => $l_id),array('id' => $l_id));
                                    $unique_id = $l_id;
                                }

                            }
                        }
                    }

                    //@kiran@10072024#botApiImplementation - Clone Bot node
                    if($row->nodeName == 'bot'){
                        $old_connectorRow = $oldConnectorData[$key1];
                        $NewbotFormid = $row->left_node_id;
                        $oldFormId = $old_connectorRow->left_node_id;
                        $botExitsData = $this->Sitefunction->fetchData("bot_configurations",["form_id"=>$oldFormId,"modules_url_id"=>null,"deleted_at"=>null])[0] ?? false;
                        if($botExitsData):
                            $botInsertData = array(
                                "bot_name"=>$botExitsData->bot_name,
                                "bot_url"=>$botExitsData->bot_url,
                                "bot_conf"=>$botExitsData->bot_conf,"bot_note"=>$botExitsData->bot_note,"bot_user"=>$botExitsData->bot_user,"bot_pass"=>$botExitsData->bot_pass,
                                "form_id"=>$NewbotFormid,
                                "created_at"=>CURRENT_DATETIME,
                                "updated_at"=>CURRENT_DATETIME
                            );
                            $this->Sitefunction->insertData("bot_configurations",$botInsertData);
                        endif;
                    }
                    //End@kiran@10072024
                }
            }

            $return_data = array('inserted_id' => $inserted_id, 'secondary_form_list_create' => $secondary_form_list_create);
            
            //@kiran@23052024#informationForm - Clone
            $return_data['new_information_form_id'] = $new_information_form_id;
            $return_data['old_information_form_id'] = $old_information_form_id ?? 0;
            //End

            return $return_data;
        }
        return;
    }
    /* To clone secondary form
    *   Created By: Vipin
    *   Created On: 07 June 2023
    */
    function CloneSecondaryForm($array_arg,$moduleId=false){
        $this->db->where("fvf_main_form_id", $array_arg['fvf_second_form_id']);
        $query = $this->db->get("form_via_form_main_forms");
        if($query->num_rows() > 0){
            foreach ($query->result() as $row){ 
                foreach($row as $key=>$val) { 
                    if($key != "fvf_main_form_id") {
                        if($key == "fvf_main_form_name"){
                            $val = $val;
                        }
                        if($key == "module_id"){
                            $val = $moduleId ? $moduleId : $val;
                        }
                        if($key == "fvf_main_qrcode"){
                            $val = NULL;
                        }
                        if($key == "fvfmain_workflow_users"){
                            //$val = NULL;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        if($key == "is_fvfmain_workflow"){
                            //$val = 0;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        if($key == "linked_main_form"){
                            $val = $array_arg['fvf_main_form_id'];
                        }
                        if($key == "created_at" || $key == "updated_at"){
                            $val = CURRENT_DATETIME;
                        } 
                        
                        //@kiran@21062024 - Checksheet clone checksheet tag issue
                        if($key == "global_tag_id"):
                            $val = $row->global_tag_id;
                        endif;
                        
                        $this->db->set($key, $val); 
                    }
                }
            }
            $this->db->insert("form_via_form_main_forms");
            $inserted_id = $this->db->insert_id();

            /*Generate QR*/
            $this->load->model("FormViaFormMainModel");
            $qrdata = array("fvf_main_form_id"=>$inserted_id,"module_id"=>$this->module_id);
            $qrdata['type'] = "main_form";
            $fvf_main_qrcode = $this->FormViaFormMainModel->generateQRCodeMainForm($qrdata);
            $update_qr = array("fvf_main_qrcode"=>$fvf_main_qrcode);
            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$inserted_id,$update_qr);
            /* end */
            return $inserted_id;
        }
        return;
    }
     
    //@kiran@23052024#informationForm
    function CloneInformationForm($array_arg,$moduleId=false){
        $this->db->where("fvf_main_form_id", $array_arg['fvf_second_form_id']);
        $query = $this->db->get("form_via_form_main_forms");
        if($query->num_rows() > 0){
            foreach ($query->result() as $row){ 
                foreach($row as $key=>$val) {
                    if($key != "fvf_main_form_id") {
                        if($key == "fvf_main_form_name"){
                            $val = $val;
                        }
                        if($key == "module_id"){
                            $val = $moduleId ? $moduleId : $val;
                        }
                        if($key == "fvf_main_qrcode"){
                            $val = NULL;
                        }
                        if($key == "fvfmain_workflow_users"){
                            //$val = NULL;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        if($key == "is_fvfmain_workflow"){
                            //$val = 0;//@kiran@05072024 - Bug: The workflow action form-level data is not getting stored when a checksheet is cloned.
                        }
                        if($key == "linked_main_form"){
                            $val = $array_arg['fvf_main_form_id'];
                        }
                        if($key == "created_at" || $key == "updated_at"){
                            $val = CURRENT_DATETIME;
                        }            
                        $this->db->set($key, $val); 
                    }
                }
            }
            $this->db->insert("form_via_form_main_forms");
            $inserted_id = $this->db->insert_id();
            return $inserted_id;
        }
        return;
    }

    function CloneSubForm($array_arg){
        
        $this->db->where("fvf_main_form_id", $array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $query = $this->db->get("form_via_form_sub_forms");

        $moduleId = (isset($array_arg['module_id']) && $array_arg['module_id']) ? $array_arg['module_id'] : false;

        if($query->num_rows() > 0){
            
            $result = $query->result();   

            foreach ($result as $row){
                
                $insert_array = array();
                foreach($row as $key=>$val) { 
                    if($key != "fvf_sub_form_id") {
                        if($key == "created_at" || $key == "updated_at"){
                            $val = CURRENT_DATETIME;
                        }   
                        if($key == "fvf_main_form_id"){
                            $val = $array_arg['new_fvf_main_form_id'];
                        }
                        if($key == "module_id"){
                            $val = $moduleId ? $moduleId: $val->module_id;
                        }
                        $insert_array[$key] = $val;
                    }
                }

                if($insert_array){

                    $this->db->insert("form_via_form_sub_forms",$insert_array);
                    $new_fvf_sub_form_id = $this->db->insert_id();

                    $array_sub = array("subdata"=>$row,"new_fvf_sub_form_id"=>$new_fvf_sub_form_id);
                    $questions_sub = $this->CloneSubFormQuestions($array_sub);

                }
            }
        }
        return;
    }

    function CloneSubFormQuestions($array_arg){

        $where_question = array("fvf_sub_form_id"=>$array_arg['subdata']->fvf_sub_form_id,"deleted_at"=>"0000-00-00 00:00:00");
        $form_questions = $this->Sitefunction->fetchData("form_via_form_sub_fields",$where_question);

        if($form_questions){

            foreach ($form_questions as $value) {
                
                $insert_question = array();

                foreach($value as $key=>$val) { 
                    if($key != "fvf_sub_field_id") {
                        if($key == "created_at" || $key == "updated_at"){
                            $val = CURRENT_DATETIME;
                        }   
                        if($key == "fvf_sub_form_id"){
                            $val = $array_arg['new_fvf_sub_form_id'];
                        }
                        $insert_question[$key] = $val;
                    }
                }
                
                if($insert_question){
                    
                    $this->db->insert("form_via_form_sub_fields",$insert_question);
                    $new_fvf_sub_field_id = $this->db->insert_id();

                    $where_option = array("fvf_sub_field_id"=>$value->fvf_sub_field_id);
                    $question_options = $this->Sitefunction->fetchData("form_via_form_sub_field_options",$where_option);

                    if($question_options){
                        foreach ($question_options as $value_op) {

                            $insert_option = array();
                            foreach($value_op as $key_op=>$val_op) { 
                                if($key_op != "fvf_sub_field_option_id") {
                                    if($key_op == "created_at" || $key_op == "updated_at"){
                                        $val_op = CURRENT_DATETIME;
                                    }   
                                    if($key_op == "fvf_sub_field_id"){
                                        $val_op = $new_fvf_sub_field_id;
                                    }
                                    if($key_op == "is_process_termination"){
                                        $val_op = 0;
                                    }
                                    $insert_option[$key_op] = $val_op;
                                }
                            }

                            if($insert_option){

                                $this->db->insert("form_via_form_sub_field_options",$insert_option);
                                $new_fvf_sub_field_option_id = $this->db->insert_id();

                                $where_option_opq = array("option_id"=>$value_op->fvf_sub_field_option_id,"question_id"=>$value->fvf_sub_field_id,"deleted_at"=>"0000-00-00 00:00:00");
                                $option_questions = $this->Sitefunction->fetchData("form_via_form_sub_fields_opt_questions",$where_option_opq);

                                if($option_questions){
                                    foreach ($option_questions as $value_op_qn) {
                                        
                                        $insert_option_question = array();
                                        foreach($value_op_qn as $key_op_qn=>$val_op_qn) { 
                                            if($key_op_qn != "opt_question_id") {
                                                if($key_op_qn == "created_at" || $key_op_qn == "updated_at"){
                                                    $val_op_qn = CURRENT_DATETIME;
                                                }   
                                                if($key_op_qn == "question_id"){
                                                    $val_op_qn = $new_fvf_sub_field_id;
                                                }
                                                if($key_op_qn == "option_id"){
                                                    $val_op_qn = $new_fvf_sub_field_option_id;
                                                }
                                                $insert_option_question[$key_op_qn] = $val_op_qn;
                                            }
                                        }

                                        if($insert_option_question){

                                            $this->db->insert("form_via_form_sub_fields_opt_questions",$insert_option_question);
                                            $new_opt_question_id = $this->db->insert_id();

                                            $where_option_opq_opn = array("opt_question_id"=>$value_op_qn->opt_question_id);
                                            $option_question_options = $this->Sitefunction->fetchData("form_via_form_sub_fields_opt_question_options",$where_option_opq_opn);

                                            if($option_question_options){
                                                foreach ($option_question_options as  $value_opqn_opn) {
                                                    $insert_option_question_opn = array();
                                                    foreach($value_opqn_opn as $key_op_qn_op=>$val_op_qn_op) { 
                                                        if($key_op_qn_op != "ans_opt_question_id") {
                                                            if($key_op_qn_op == "created_at" || $key_op_qn_op == "updated_at"){
                                                                $val_op_qn_op = CURRENT_DATETIME;
                                                            }
                                                            if($key_op_qn_op == "opt_question_id"){
                                                                $val_op_qn_op = $new_opt_question_id;
                                                            }
                                                            $insert_option_question_opn[$key_op_qn_op] = $val_op_qn_op;
                                                        }
                                                    }
                                                    if($insert_option_question_opn){
                                                        $this->db->insert("form_via_form_sub_fields_opt_question_options",$insert_option_question_opn);
                                                        $new_opt_question_option_id = $this->db->insert_id();
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }

    function CloneMainFormQuestions($array_arg){

        $this->db->where("fvf_main_form_id", $array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $query = $this->db->get("form_via_form_main_sections");

        if($query->num_rows() > 0){

            $result = $query->result();

            foreach ($result as $value_section) {

                $insert_section = array();
                foreach($value_section as $key_stn=>$val_section) { 
                    if($key_stn != "fvf_section_id") {
                        if($key_stn == "created_at" || $key_stn == "updated_at"){
                            $val_section = CURRENT_DATETIME;
                        }
                        if($key_stn == "fvf_main_form_id"){
                            $val_section = $array_arg['new_fvf_main_form_id'];
                        }
                        $insert_section[$key_stn] = $val_section;
                    }
                }

                if($insert_section){
                    
                    $this->db->insert("form_via_form_main_sections",$insert_section);
                    $new_fvf_section_id = $this->db->insert_id();

                    $where_question = array("fvf_main_form_id"=>$array_arg['fvf_main_form_id'],"fvf_section_id"=>$value_section->fvf_section_id,"deleted_at"=>"0000-00-00 00:00:00");
                    $form_questions = $this->Sitefunction->fetchData("form_via_form_main_fields",$where_question);

                    $mappingFormQueId = []; #to store old form's question ids with new form ques ids

                    // Process questions in chunks
                    $chunks = array_chunk($form_questions, 10); // Break into chunks of 100 //@kiran@16012025 - To resolve lock table issue
                    
                    foreach ($chunks as $chunk) {
                        foreach ($chunk as $value) {
                            $insert_question = array();
                            foreach($value as $key=>$val) { 
                                if($key != "fvf_main_field_id") {
                                    if($key == "created_at" || $key == "updated_at"){
                                        $val = CURRENT_DATETIME;
                                    }   
                                    if($key == "fvf_main_form_id"){
                                        $val = $array_arg['new_fvf_main_form_id'];
                                    }
                                    if($key == "fvf_section_id"){
                                        $val = $new_fvf_section_id;
                                    }
                                    if($key == "fvf_main_field_workflow_targetdate"){
                                        $val = 0;
                                    }
                                    if($key == "fvf_main_field_workflow_targetdate" || $key == "fvf_main_field_workflow_is_volunteer"){
                                        $val = 0;
                                    }
                                    if($key == "fvf_main_field_workflow_users"){
                                        $val = "";
                                    }
                                    if($key == "drilldown_relational_qn_id"){ //@mitesh-21062024- while clone dont save any relational answer id for drill down
                                        $val = 0;
                                    }
                                    $insert_question[$key] = $val;
                                }
                            }
                            
                            if($insert_question){
                                
                                $this->db->insert("form_via_form_main_fields",$insert_question);
                                $new_fvf_main_field_id = $this->db->insert_id();

                                $mappingFormQueId[$value->fvf_main_field_id] = $new_fvf_main_field_id;

                                //@kiran@16012025
                                $checkIFData = $this->Sitefunction->fetchDataSingleRow("form_via_form_if_blocks",["question_id"=>$new_fvf_main_field_id,"left_form_id"=>$array_arg['new_fvf_main_form_id']],"id");
                                if($checkIFData){
                                    $this->db->update('form_via_form_if_blocks',array('question_id' => $new_fvf_main_field_id),array('left_form_id' => $array_arg['new_fvf_main_form_id'], 'question_id' => $value->fvf_main_field_id));
                                }
                                //end

                                //@kiran@22082023 - Clone process cate-terminate
                                $arg_pcr = array('question_id'=>$value->fvf_main_field_id,"new_question_id"=>$new_fvf_main_field_id,"mainform_id"=>$array_arg['new_fvf_main_form_id'],"left_form_id"=>$array_arg['new_fvf_main_form_id'],"left_form_type"=>1);
                                if($array_arg['is_secondary'] == 1):
                                    $arg_pcr['left_form_type'] = 3;
                                    $arg_pcr['mainform_id'] = $array_arg['mainform_id'];
                                endif;
                                $this->cloneProcessQuestions($arg_pcr);
                                $this->cloneActionNode($arg_pcr);
                                //End

                                $where_option = array("fvf_main_field_id"=>$value->fvf_main_field_id,"deleted_at"=>"0000-00-00 00:00:00");
                                $question_options = $this->Sitefunction->fetchData("form_via_form_main_field_options",$where_option);

                                if($question_options){
                                    foreach ($question_options as $value_op) {

                                        $insert_option = array();
                                        foreach($value_op as $key_op=>$val_op) { 
                                            if($key_op != "fvf_main_field_option_id") {
                                                if($key_op == "created_at" || $key_op == "updated_at"){
                                                    $val_op = CURRENT_DATETIME;
                                                }   
                                                if($key_op == "fvf_main_field_id"){
                                                    $val_op = $new_fvf_main_field_id;
                                                }
                                                if($key_op == "fvfmain_optionworkflow_users"){
                                                    $val_op = NULL;
                                                }
                                                if($key_op == "fvf_main_field_option_color"){
                                                    $val_op = NULL;
                                                }
                                                $insert_option[$key_op] = $val_op;
                                            }
                                        }

                                        if($insert_option){

                                            $this->db->insert("form_via_form_main_field_options",$insert_option);
                                            $new_fvf_main_field_option_id = $this->db->insert_id();

                                            $where_option_opq = array("option_id"=>$value_op->fvf_main_field_option_id,"question_id"=>$value->fvf_main_field_id,"deleted_at"=>"0000-00-00 00:00:00");
                                            $option_questions = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_questions",$where_option_opq);

                                            if($option_questions){
                                                foreach ($option_questions as $value_op_qn) {
                                                    
                                                    $insert_option_question = array();
                                                    foreach($value_op_qn as $key_op_qn=>$val_op_qn) { 
                                                        if($key_op_qn != "opt_question_id") {
                                                            if($key_op_qn == "created_at" || $key_op_qn == "updated_at"){
                                                                $val_op_qn = CURRENT_DATETIME;
                                                            }   
                                                            if($key_op_qn == "question_id"){
                                                                $val_op_qn = $new_fvf_main_field_id;
                                                            }
                                                            if($key_op_qn == "option_id"){
                                                                $val_op_qn = $new_fvf_main_field_option_id;
                                                            }
                                                            $insert_option_question[$key_op_qn] = $val_op_qn;
                                                        }
                                                    }

                                                    if($insert_option_question){

                                                        $this->db->insert("form_via_form_main_fields_opt_questions",$insert_option_question);
                                                        $new_opt_question_id = $this->db->insert_id();
                                                        //remove deleted at beacause it is not used any other place #vipin@09june2023
                                                        // $where_option_opq_opn = array("opt_question_id"=>$value_op_qn->opt_question_id,"deleted_at"=>"0000-00-00 00:00:00");
                                                        $where_option_opq_opn = array("opt_question_id"=>$value_op_qn->opt_question_id);
                                                        $option_question_options = $this->Sitefunction->fetchData("form_via_form_main_fields_opt_question_options",$where_option_opq_opn);

                                                        if($option_question_options){
                                                            foreach ($option_question_options as  $value_opqn_opn) {
                                                                
                                                                $insert_option_question_opn = array();
                                                                foreach($value_opqn_opn as $key_op_qn_op=>$val_op_qn_op) { 
                                                                    if($key_op_qn_op != "ans_opt_question_id") {
                                                                        if($key_op_qn_op == "created_at" || $key_op_qn_op == "updated_at"){
                                                                            $val_op_qn_op = CURRENT_DATETIME;
                                                                        }
                                                                        if($key_op_qn_op == "opt_question_id"){
                                                                            $val_op_qn_op = $new_opt_question_id;
                                                                        }
                                                                        $insert_option_question_opn[$key_op_qn_op] = $val_op_qn_op;
                                                                    }
                                                                }
                                                                if($insert_option_question_opn){
                                                                    $this->db->insert("form_via_form_main_fields_opt_question_options",$insert_option_question_opn);
                                                                    $new_opt_question_option_id = $this->db->insert_id();
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                    $clonningFormViaFormData = $this->Sitefunction->fetchDataSingleRow('form_via_form_main_forms',[
                        "fvf_main_form_id"=> $array_arg['fvf_main_form_id']
                    ],
                    '*'
                    );

                    if($clonningFormViaFormData)
                    {
                        $fvf_form_main_question = explode(",",$clonningFormViaFormData->fvf_form_main_question);#It could be comma seperated in case of multiple
                        $fvf_form_main_question_new = "";

                        foreach($mappingFormQueId as $mapId=>$newId)
                        {
                            if(in_array($mapId,$fvf_form_main_question))
                            {
                                $fvf_form_main_question_new .= "$newId,";
                            }
                            
                            if($clonningFormViaFormData->fvf_form_main_image_question == $mapId)
                            {
                                $updateData = array("fvf_form_main_image_question"=>$newId);
                                $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$array_arg['new_fvf_main_form_id'],$updateData);
                            }

                        }

                        if($fvf_form_main_question_new)
                        {
                            $fvf_form_main_question_new = rtrim($fvf_form_main_question_new, ',');

                            $updateData = array("fvf_form_main_question"=>$fvf_form_main_question_new);
                            $this->Sitefunction->updateData("form_via_form_main_forms","fvf_main_form_id",$array_arg['new_fvf_main_form_id'],$updateData);
                        }
                    }
                }
            }
        }
    }

    //@kiran@22082023 - Clone process categorization and termination
    function cloneProcessQuestions($arg){
        $question_id = $arg['question_id'];
        $new_question_id = $arg['new_question_id'];
        $form_id = $arg['mainform_id'];
        $left_form_id = $arg['left_form_id'];
        $left_form_type = $arg['left_form_type'];
        $current_datetime = CURRENT_DATETIME;
        $query = 'INSERT INTO form_via_form_processcate_conditions (form_id, left_form_id, left_form_type, answer_value, question_id, color_code, process_type, created_at, updated_at)
            SELECT "'.$form_id.'", "'.$left_form_id.'", "'.$left_form_type.'", answer_value, "'.$new_question_id.'", color_code, process_type, "'.$current_datetime.'", "'.$current_datetime.'" FROM form_via_form_processcate_conditions WHERE question_id = '.$question_id;
        $this->db->query($query);
    }
    //@kiran@22082023 - Clone Action-node workflows
    function cloneActionNode($arg){
        $question_id = $arg['question_id'];
        $new_question_id = $arg['new_question_id'];
        $form_id = $arg['mainform_id'];
        $left_form_id = $arg['left_form_id'];
        $current_datetime = CURRENT_DATETIME;
        $query = 'INSERT INTO form_via_form_action_node_conditions (form_id, left_form_id, question_id, answer_value, user_ids, target_date_days, is_user_dropdown, nc_form_id, created_at, updated_at)
            SELECT "'.$form_id.'", "'.$left_form_id.'", "'.$new_question_id.'", answer_value, user_ids, target_date_days,is_user_dropdown,nc_form_id, "'.$current_datetime.'", "'.$current_datetime.'" FROM form_via_form_action_node_conditions WHERE question_id = '.$question_id;
        $this->db->query($query);
    }
}

?>