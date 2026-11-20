<?php 


if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require APPPATH . '/libraries/REST_Controller.php';

class FormViaFormSecondaryFormControllerApi extends REST_Controller {

    public function __construct()
    {  
        parent::__construct();
        $this->load->model('FormViaFormSecondaryModel');
        $techfiles = array();
    }

    /*
    *   Description: To get list of secondary form mapped with main form  
    *   Query String Parameters: user_id, module_id, fvf_main_form_id, fvf_main_audit_id
    *   Method: GET
    *   Created By: Vipin Mangla
    *   Created At: 06 May 2023
    */
    public function secondaryFormList_get()
    {
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id")); // main form id
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id")); // main form audit id
                
        if(!$user_id || !$fvf_main_form_id || !$fvf_main_audit_id ) { // check if any required field not exist
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //condition parameter
        $array_arg = (object) array("user_id"=>$user_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
        $formlist_data = $this->FormViaFormSecondaryModel->getSecondaryFormListApi($array_arg);

        if(count($formlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $formlist_data;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }

    /* @kiran@04092023 - Secondary-form list new api status wise*/
    public function secondaryFormsNew_get(){
        
        $user_id = trim($this->input->get("user_id"));
        $fvf_main_form_id = trim($this->input->get("fvf_main_form_id"));
        $fvf_main_audit_id = trim($this->input->get("fvf_main_audit_id"));

        if(!$user_id || !$fvf_main_form_id || !$fvf_main_audit_id ) {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        //condition parameter
        $array_arg = (object) array("user_id"=>$user_id,"fvf_main_form_id"=>$fvf_main_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
        $formlist_data = $this->FormViaFormSecondaryModel->getSecondaryFormListNewApi($array_arg);

        if(count($formlist_data) == 0){
            $status = "error";
            $message = "No record found";
            $techfiles = (object)array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $status = "success";
        $message = "Record listed";
        $techfiles = $formlist_data;

        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }


    /*  Get list of audit of seondary form linked with main form audit id.
    *   Query String Parameters: user_id, fvf_main_form_id, linked_mainaudit_id
    *   Method: GET
    *   
    *   Created By: Vipin Mangla
    *   Created At: 08 May 2023
    */

    public function secondaryFormAuditList_get()
    {
        $user_id = $this->input->get("user_id");
        $fvf_main_form_id = $this->input->get("fvf_main_form_id");
        $linked_mainaudit_id = $this->input->get("linked_mainaudit_id");
        
        if(!$user_id || !$fvf_main_form_id || !$linked_mainaudit_id)
        {
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }
        
        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles =  array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'],$user_id);
        
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $array_arg = (object) array("user_id"=>$user_id,"user_role"=>$decodedToken->user_role,"linked_mainaudit_id" => $linked_mainaudit_id,"fvf_main_form_id" => $fvf_main_form_id);
        $auditlist = $this->FormViaFormSecondaryModel->getSecondaryAuditListApi($array_arg); 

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

    /*
    -   @kiran@16082023
    -   Based on ifblock conditions store secondary-form status
    -   api/v2/formviaform/secondary/ifblock-status
    */
    public function ifblockSecondaryFormStatus_post()
    {
        $fvf_main_audit_id = $this->input->post('fvf_main_audit_id');
        $user_id = $this->input->post('user_id');

        if(!$fvf_main_audit_id || !$user_id){
            $status = 'incomplete';
            $message = 'Please complete all fields.';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $headers = $this->input->request_headers();
        $headers['Authorization'] = $headers['Authorization'] ?? $headers['authorization'];
        if (empty($headers['Authorization'])) {
            $status = "header request failed";
            $message = '';
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $decodedToken = $this->Sitefunction->validateHeaderToken($headers['Authorization'], $user_id);
        if (!$decodedToken) {
            $status = "invalid";
            $message = SESSION_EXPIRE_MSG;
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $this->db->select('fvf_main_form_id,fvf_main_audit_id,fvf_main_audit_id as audit_id,is_secondary_audit,linked_mainaudit_id');
        $this->db->from('form_via_form_main_audits');
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("is_draft_save", 0);
        $this->db->where("nc_id",NULL);
        $this->db->where('fvf_main_audit_id',$fvf_main_audit_id);
        $res = $this->db->get();
        if($res->num_rows() === 0){
            $status = "error";
            $message = "Audit not found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        }

        $audit_data = $res->row();

        $form_id = $audit_data->fvf_main_form_id;
        if($audit_data->is_secondary_audit == 1):
            $linkFormData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$audit_data->fvf_main_form_id),"linked_main_form")[0] ?? "";
            $form_id = $linkFormData->linked_main_form;
            $audit_data->audit_id = $audit_data->linked_mainaudit_id;
        endif;

        $this->db->select("id,left_form_id,right_form_id,left_form_type,question_id,answer_value,operator,unique_id,if_block_users");
        $this->db->where("form_id",$form_id);
        $this->db->where("right_form_type",3);
        $this->db->where("deleted_at",null); //@kiran@12112025#ifblocksoftdelete
        $res = $this->db->get("form_via_form_if_blocks");
        if (!$res->num_rows() > 0):
            $status = "error";
            $message = "Conditions not found";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        endif;

        $condtion_res = $res->result();
        $conditions = array();
        foreach($condtion_res as $keyc => $cnd):
            $conditions[$cnd->right_form_id][$cnd->unique_id][] = $cnd;
        endforeach;

        $subquery = $this->db->select('fvf_main_form_id')
            ->from('form_via_form_main_audits')
            ->where('linked_mainaudit_id', $audit_data->audit_id)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->get_compiled_select();
        $this->db->select('fvf_main_form_id, fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->where('linked_main_form', $form_id)
            ->where("fvf_main_form_id NOT IN ($subquery)", null, false);
        $query = $this->db->get();
        
        if (!$query->num_rows() > 0):
            $status = "error";
            $message = "No secondary forms";
            $techfiles = array();
            $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
        endif;
        $forms = $query->result();

        $insert_bulkar = [];
        $update_bulkar = [];

        foreach($forms as $form):
            $form_conditions = $conditions[$form->fvf_main_form_id] ?? false;
            if(!$form_conditions)continue;
            
            $conditionMatch = false;
            foreach($form_conditions as $conditionArray):
                $isOrCondition = false;
                $isAndCondition = false;
                $isUniqueMatched = [];
                $orConditionsQuery = "";
                $is_first_or = isset($conditionArray[1]) && $conditionArray[1]->operator == 'OR' ?? false;
                $is_first_and = isset($conditionArray[1]) && $conditionArray[1]->operator == 'AND' ?? false;
                foreach ($conditionArray as $condition):
                    if ($condition->operator == 'OR' || $is_first_or == true):
                        $isOrCondition = true;
                        $orConditionsQuery .= "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.") OR ";
                    endif;
                    if ($condition->operator == 'AND' || count($conditionArray) == 1 || $is_first_and == true):
                        $isAndCondition = true;
                        $conditionQuery = "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.")";
                        $argcheck = $condition;
                        $argcheck->fvf_main_audit_id = $audit_data->audit_id;
                        $argcheck->conditionQuery = $conditionQuery;
                        $isMatchedQ = $this->FormViaFormSecondaryModel->checkIFConditionApi($argcheck);
                        if($isMatchedQ):
                            $isUniqueMatched[] = true;
                        endif;
                    endif;
                endforeach;

                if ($isOrCondition && $orConditionsQuery) {
                    $orConditionsQuery = rtrim($orConditionsQuery, ' OR ');
                    $orConditionsQuery = '(' . $orConditionsQuery . ')';
                    $argcheck = $conditionArray[0];
                    $argcheck->fvf_main_audit_id = $audit_data->audit_id;
                    $argcheck->conditionQuery = $orConditionsQuery;
                    $isMatchedQ = $this->FormViaFormSecondaryModel->checkIFConditionApi($argcheck);
                    if($isMatchedQ):
                        $isUniqueMatched[] = true;
                    endif;
                }

                if($isOrCondition && count($isUniqueMatched) > 0):
                    $conditionMatch = $conditionArray[0];
                    break;
                elseif($isAndCondition && count($isUniqueMatched) == count($conditionArray)):
                    $conditionMatch = $conditionArray[0];
                    break;
                endif;
            endforeach;

            $ifblock_id = $conditionMatch ? $conditionMatch->id : NULL;
            $insert_data = array(
                "audit_id"=>$audit_data->audit_id,
                "form_id"=>$form->fvf_main_form_id,
                "ifblock_id"=>$conditionMatch->id ? $conditionMatch->id : 0,
                "ifblock_users"=>$conditionMatch->if_block_users ? $conditionMatch->if_block_users : NULL,
                "created_at"=>CURRENT_DATETIME
            );
            $alreadyData = $this->Sitefunction->fetchData("form_via_form_ifblock_status",array("audit_id"=>$insert_data['audit_id'],"form_id"=>$insert_data['form_id']),"id")[0] ?? "";
            if(!$alreadyData){
                $insert_bulkar[] = $insert_data;
            }else{
                $insert_data['id'] = $alreadyData->id;
                $update_bulkar[] = $insert_data;
            }
        endforeach;

        //@kiran@05092023 - bulk insert-update
        //Bulk-update
        if(!empty($update_bulkar)):
            $this->db->update_batch('form_via_form_ifblock_status', $update_bulkar, 'id');
        endif;
        //Bulk-insert
        if(!empty($insert_bulkar)):
            $this->db->insert_batch('form_via_form_ifblock_status', $insert_bulkar);
        endif;

        $status = "success";
        $message = "Audit if-block status updated.";
        $techfiles = (object)array();
        $this->response(array('status'=>$status,'message'=>$message,'Root'=>$techfiles), 200);
    }
}

?>