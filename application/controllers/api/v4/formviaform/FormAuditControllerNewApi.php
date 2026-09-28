
<?php

if (!defined('BASEPATH')) exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
//error_reporting(E_ALL);
//ini_set('display_errors',1);

class FormAuditControllerNewApi extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('authorizationcheck');
        //$this->load->model('v3/Form_audit_model');
        //$this->load->model('FormViaFormMainModel');
    }
    
    public function auditdetailFormsNew_get($fvf_main_audit_id)
    {

        try {

            $user_id = $this->input->get("user_id");
            $fvf_main_form_id = $this->input->get("fvf_main_form_id");
            $screen_name = $this->input->get("screen_name"); //@mitesh@24062024-Possible value = question_list (To remove pending forms from list)

            //@kiran@21012026 - Improvement: Audit Approval Detail Screen - If the approval is for a secondary form, only display the main form and the current secondary form's submission data.
            $secondary_form_id = $this->input->get("secondary_form_id");
            //end@kiran

            //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails
            $is_open_url = $this->input->get("is_open_url");
            $is_open_url = $is_open_url ? $is_open_url : 0;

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

            //$auditData = $this->Form_audit_model->getAuditData($fvf_main_audit_id);
            $auditData = $this->getAuditData($fvf_main_audit_id); 
            if (!$auditData) :
                $response = [
                    'status' => 'error',
                    'message' => 'No record found'
                ];
                $this->response($response, 404);
            endif;
            
            $fvf_main_form_id = $fvf_main_form_id ? $fvf_main_form_id : $auditData->fvf_main_form_id;

            $mainAuditDetail = (object)array(
                "audited_by" => $auditData->audited_by_name,
                "total_audit" => 1,
                "created_at" => $auditData->created_at,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "linked_mainaudit_id" => ""
            );

            //@mitesh17032026#PQCSLinkage - Get PQCS Linked form details
            if($_SERVER['HTTP_HOST'] == HERO_URL)
            {
                $selectedPqcsId = $this->db->query("SELECT a.fvf_main_field_option_id FROM form_via_form_main_audit_answers a WHERE a.fvf_main_audit_id={$fvf_main_audit_id} AND a.fvf_main_field_name='PQCS'")->row();
                if($selectedPqcsId)
                {
                    $linkedPQCSForms = $this->db->query("SELECT GROUP_CONCAT(f.fvf_main_form_name SEPARATOR ', ') AS linked_pqcs_forms FROM form_via_form_main_forms f WHERE f.pqcs_linked_with={$selectedPqcsId->fvf_main_field_option_id}")->row();
                    if($linkedPQCSForms && $linkedPQCSForms->linked_pqcs_forms)
                    {
                        $mainAuditDetail->linked_pqcs_forms = $linkedPQCSForms->linked_pqcs_forms;
                    }
                }
            }

            //@gunjan@09102024 - get color against question
            $this->load->model('v3/Form_audit_model');
            $getQuestionColor = $this->Form_audit_model->getQuestionColor($fvf_main_audit_id);
            //@end

            //@gunjan@30102024 - Checksheet Masking
                //Get questions Answers 
                $question_ids = [];
                array_push($question_ids, $auditData->is_checksheet_question);
                array_push($question_ids, $auditData->fvf_form_main_image_question);
                $question_ids = implode(',', array_filter($question_ids));
                $questionAnswerAr = [];
                if ($question_ids) :
                    $questionAnswerAr = $this->db->query("SELECT fvf_main_field_id,answer, answer_image FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = {$auditData->fvf_main_audit_id} AND fvf_main_field_id IN ({$question_ids})")->result();
                endif;
                //End
                //Checksheet-Name dynamic
                if ($auditData->is_checksheet_display_type == 2 && $auditData->checksheet_masking_name) :
                    $auditData->fvf_main_form_name = $auditData->checksheet_masking_name;
                endif;
                if ($auditData->is_checksheet_display_type == 3 && $auditData->is_checksheet_question) :
                    $is_checksheet_question = $audit->is_checksheet_question;
                    $mainansData = array_reduce($questionAnswerAr, function ($carry, $item) use ($is_checksheet_question) {
                        if ($item->fvf_main_field_id == $is_checksheet_question) {
                            return $item;
                        }
                        return $carry;
                    }, null);
                    $auditData->fvf_main_form_name = $mainansData->answer ?? $auditData->fvf_main_form_name;
                endif;
                //End checksheet-name
                //@end

            $main_form = (object)array(
                "fvf_main_form_id" => $fvf_main_form_id,
                "fvf_main_audit_id" => $fvf_main_audit_id,
                "fvf_main_form_name" => $auditData->fvf_main_form_name,
                "checksheet_ui_number" => $auditData->checksheet_ui_number ?? '', //@mitesh@21092026#ShowUiNumberInActivity
                "show_ui_number_in_activity" => $auditData->show_ui_number_in_activity ?? 0, //@mitesh@21092026#ShowUiNumberInActivity
                "is_detail_view" => "1",
                "activity_tabstatus_code" => $getQuestionColor->color_code ?? '',
                "lastAuditData" => $mainAuditDetail
            );

            $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role,"secondary_form_id"=>$secondary_form_id);
            //$secondforms = $this->Form_audit_model->getAuditedSecondaryForms($arg);
            $secondforms = $this->getAuditedSecondaryForms($arg);

            //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection
            $repeat_section = $this->input->get('repeat_section');
            if(!$secondforms && $repeat_section == 1)
            {
                $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role,"secondary_form_id"=>$secondary_form_id,"show_draft"=>1);
                $secondforms = $this->getAuditedSecondaryForms($arg);
            }
            //end@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection


            //@mitesh@28042026#OpenUrlSecondaryFormShowMainFormDetails
            if($is_open_url==0) //In case of open url, don't show secondary forms
            {
                $secondforms = $this->getAuditedSecondaryForms($arg);
            }
            else
            {
                $secondforms = [];
            }
            $secondary_list = []; 
            
            /*@kiran@090124-show pending forms*/
            if ($decodedToken->api_version >= 4 && $screen_name!="question_list") :
                //$pendingSecondforms = $this->Form_audit_model->getPendingSecondaryForms($arg);
                $pendingSecondforms = $this->getPendingSecondaryForms($arg);
                if (!empty($pendingSecondforms)) : //@kiran@01032024-Suzuki issue
                    $secondforms = array_merge($secondforms, $pendingSecondforms);
                endif;
            endif;
            /*End*/

            foreach ($secondforms as $secondForm) {
                $secondForm->lastAuditData = (object)[];
                if ($secondForm->auditor_id) :

                    //@gunjan@09102024 - get color against question
                        $this->load->model('v3/Form_audit_model');
                        $getQuestionColor1 = $this->Form_audit_model->getQuestionColor($secondForm->fvf_main_audit_id);
                    //@end

                    $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $secondForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                    //$auditQRcode = $this->Form_audit_model->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $auditQRcode = $this->getAuditQRcode($secondForm->fvf_main_audit_id);
                    $secondForm->lastAuditData = (object)array(
                        "audited_by" => $audited_by,
                        "auditQRcode" => $auditQRcode,
                        "total_audit" => (int)$secondForm->total_audit,
                        "created_at" => $secondForm->audit_date,
                        "fvf_main_audit_id" => $secondForm->fvf_main_audit_id,
                        "activity_tabstatus_code" => $getQuestionColor1->color_code ?? '',
                        "linked_mainaudit_id" => $secondForm->linked_mainaudit_id
                    );
                    unset($secondForm->fvf_main_audit_id);
                    unset($secondForm->linked_mainaudit_id);
                    unset($secondForm->auditor_id);
                    unset($secondForm->audit_date);
                    unset($secondForm->total_audit);
                endif;

                //@kiran@18032024#ifblockapproval - Remove pending forms from list if main-audit is rejected
                if ($secondForm->is_approval_required && !$secondForm->auditor_id) :
                    if ($auditData->approve_status == 2) :
                        continue;
                    endif;
                endif;
                //end@kiran@18032024#ifblockapproval
                $secondForm->activity_tabstatus_code = $getQuestionColor1->color_code ?? '';
                $secondForm->is_detail_view = isset($secondForm->is_detail_view) && $secondForm->is_detail_view == 0 ? "0" : "1";
                $secondary_list[] = $secondForm;
            }

            $subform_list = []; //@mitesh@24062024-To remove sub form list in case of question list screen
            if($screen_name!="question_list")
            {
                $arg = (object) array("user_id" => $user_id, "fvf_main_audit_id" => $fvf_main_audit_id, "fvf_main_form_id" => $fvf_main_form_id, 'user_role' => $decodedToken->user_role);
                //$subforms = $this->Form_audit_model->getAuditedSubForms($arg);
                $subforms = $this->getAuditedSubForms($arg);
                
                foreach ($subforms as $subForm) {
                    $subForm->lastAuditData = (object)[];
                    if ($subForm->auditor_id) :
                        $audited_by = $this->Sitefunction->fetchData("users", array("user_id" => $subForm->auditor_id), "CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                        //$auditQRcode = $this->Form_audit_model->getSubAuditQRcode($subForm->fvf_sub_audit_id);
                        $auditQRcode = $this->getSubAuditQRcode($subForm->fvf_sub_audit_id);
                        $subForm->lastAuditData = (object)array(
                            "audited_by" => $audited_by,
                            "auditQRcode" => $auditQRcode,
                            "total_audit" => (int)$subForm->total_audit,
                            "created_at" => $subForm->audit_date,
                            "fvf_sub_audit_id" => $subForm->fvf_sub_audit_id,
                            "activity_tabstatus_code" => '',
                            "linked_mainaudit_id" => $subForm->fvf_main_audit_id
                        );
                        unset($subForm->auditor_id);
                        unset($subForm->audit_date);
                        unset($subForm->total_audit);
                    endif;
                    $subForm->activity_tabstatus_code = '';
                    $subForm->is_detail_view = "1";
                    $subform_list[] = $subForm;
                }
            }
            
            $response = [
                'status' => 'success',
                'message' => 'Audited forms Listed successfully',
                'Root' => ["main_form" => $main_form, "secondary_forms" => $secondary_list, "sub_forms" => $subform_list, "module_id" => $auditData->module_id]
            ];
            $this->response($response, 200);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
            $this->response($response, 400);
        }
    }

    //@kiran@29-11-2023
    public function getAuditData($fvf_main_audit_id)
    { 
        $this->db->select('a.*, f.fvf_main_form_name,f.fvf_main_form_id, f.nc_form_id, u.user_id, CONCAT(u.firstname," ",u.lastname) as audited_by_name, u.company_id,a.user_id as auditor_id,a.module_id,f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question,CASE WHEN IFNULL(TRIM(a.form_unique_number), \'\') <> \'\' THEN a.form_unique_number ELSE \'\' END as checksheet_ui_number,f.show_ui_number_in_activity,', false); // @gunjan@30102024 -  added f.checksheet_masking_name,f.is_checksheet_display_type,f.is_checksheet_question column for checksheet masking //@mitesh@28092026#ShowUiNumberInActivity - UI number only when this audit has form_unique_number
        $this->db->from('form_via_form_main_audits a');
        $this->db->join('form_via_form_main_forms f', 'a.fvf_main_form_id = f.fvf_main_form_id', 'left');
        $this->db->join('users u', 'a.user_id = u.user_id', 'left');
        $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
        $query = $this->db->get();
        if (!$query->num_rows() > 0) {
            return false;
        }
        return $query->row();
    }

    public function getAuditedSecondaryForms($arg)
    {
        $showDraftAudit = isset($arg->show_draft) ? $arg->show_draft : 0;
        //@mitesh@29122025#ShowPlusIcon - f.is_allow_multiple_audit added to below select list
        $this->db->select('f.fvf_main_form_id,f.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,a.user_id as auditor_id,1 as total_audit,a.created_at as audit_date,f.is_allow_multiple_audit');
        //$this->db->select('*');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_form_id = f.fvf_main_form_id');
        //$this->db->where('f.linked_main_form', $arg->fvf_main_form_id);
        $this->db->where('a.is_draft_save', '0');//@mitesh@07052026#As we allow save as draft in secondary form, but partially filled secondary form also came on audit screen top side. so added this flag to prevnt drafted form came in list
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.linked_mainaudit_id', $arg->fvf_main_audit_id);
        
        //@kiran@21012026 - Improvement: Audit Approval Detail Screen - If the approval is for a secondary form, only display the main form and the current secondary form's submission data.
        if($arg->secondary_form_id){
            $this->db->where('f.fvf_main_form_id', $arg->secondary_form_id);
        }
        //end@kiran

        //$this->db->where('a.is_draft_save',0); //@kiran@19012026#sectionwiseusersecondaryform 
        //@mitesh@28042026#SecondaryFormRepeatSection#getSecondaryFromDetailInRepeatSection -- Added $showDraftAudit dynamic variable
        $this->db->where('a.is_draft_save', $showDraftAudit); //@kiran@19012026#sectionwiseusersecondaryform
        //$this->db->group_by('f.fvf_main_form_id');
        $this->db->order_by('a.created_at', 'asc');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function getAuditedSecondaryForms1($arg)
    {
        $this->db->select('f.fvf_main_form_id,f.fvf_main_form_name,a.fvf_main_audit_id,a.linked_mainaudit_id,a.user_id as auditor_id,MAX(a.created_at) as audit_date,COUNT(a.fvf_main_audit_id) as total_audit');
        $this->db->from('form_via_form_main_forms f');
        $this->db->join('form_via_form_main_audits a', 'a.fvf_main_form_id = f.fvf_main_form_id');
        $this->db->where('f.linked_main_form', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.linked_mainaudit_id', $arg->fvf_main_audit_id);
        //$this->db->group_by('f.fvf_main_form_id');
        $this->db->order_by('a.created_at', 'asc');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    /*@kiran@090124-List pending secondary forms based on status table*/
    public function getPendingSecondaryForms($arg)
    {
        $this->db->select("f.fvf_main_form_id,f.fvf_main_form_name,a.user_id as auditor_id,0 as is_detail_view,f.is_approval_required");
        $this->db->from("form_via_form_ifblock_status fs");
        $this->db->join("form_via_form_main_forms f", "f.fvf_main_form_id = fs.form_id");
        $this->db->join("form_via_form_main_audits a", "a.fvf_main_form_id = f.fvf_main_form_id AND a.linked_mainaudit_id = {$arg->fvf_main_audit_id} AND a.deleted_at = '0000-00-00 00:00:00'", "LEFT");
        $this->db->where('f.linked_main_form', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.fvf_main_audit_id', null);
        $this->db->where("fs.is_auditable", 1);
        $this->db->where("fs.is_terminate", 0);
        $this->db->where("fs.audit_id", $arg->fvf_main_audit_id);
        $this->db->where('f.fvf_main_form_status', 0);
        $this->db->group_by('fs.form_id');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        }
        return $res->result();
    }

    public function getAuditedSubForms($arg)
    {
        $this->db->select('f.fvf_sub_form_id,f.fvf_sub_form_name,a.fvf_sub_audit_id,a.fvf_main_audit_id,a.user_id as auditor_id,a.created_at as audit_date,COUNT(a.fvf_sub_audit_id) as total_audit');
        $this->db->from('form_via_form_sub_forms f');
        $this->db->join('form_via_form_sub_audits a', 'a.fvf_sub_form_id = f.fvf_sub_form_id', 'LEFT');
        $this->db->where('f.fvf_main_form_id', $arg->fvf_main_form_id);
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('a.fvf_main_audit_id', $arg->fvf_main_audit_id);
        $this->db->group_by('f.fvf_sub_form_id');
        $this->db->order_by('a.created_at', 'asc');
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return false;
        }
        return $res->result();
    }

    function getSubAuditQRcode($audit_id)
    {
        $auditQRcodePath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodesubaudit_{$audit_id}.png";
        return file_exists($auditQRcodePath) ? site_url($auditQRcodePath) : '';
    }

    function getAuditQRcode($audit_id)
    {
        $auditQRcodePath = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/audit_qrcodes/qrcodeaudit_{$audit_id}.png";
        return file_exists($auditQRcodePath) ? site_url($auditQRcodePath) : '';
    }

    //@gunjan@09102024 - function to get question color as per answer
    // public function getQuestionColor($fvf_main_audit_id) {
    //     $this->db->select('p.color_code');
    //     $this->db->from('form_via_form_main_audit_answers a');
    //     $this->db->join('form_via_form_processcate_conditions p', 'a.fvf_main_field_id = p.question_id', 'left');
    //     $this->db->where('a.fvf_main_audit_id', $fvf_main_audit_id);
    //     $this->db->where('p.process_type', 5);
    //     $this->db->where('a.answer = p.answer_value'); 
    //     $this->db->order_by('p.id', 'DESC'); 
    //     $this->db->limit(1); 
    //     $query = $this->db->get();
    //     if (!$query->num_rows() > 0) {
    //         return false;
    //     }
    //     return $query->row();
    // }
    //@end

}
