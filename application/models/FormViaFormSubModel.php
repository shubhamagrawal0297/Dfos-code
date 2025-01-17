<?php

Class FormViaFormSubModel extends CI_Model
{
    protected $table_form_via_form_field_types = 'form_via_form_field_types';
    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';

    protected $table_form_via_form_sub_forms = 'form_via_form_sub_forms';
    protected $table_form_via_form_sub_fields = 'form_via_form_sub_fields';
    protected $table_form_via_form_sub_field_options = 'form_via_form_sub_field_options';
    
    protected $table_form_via_form_sub_audits = 'form_via_form_sub_audits';
    protected $table_form_via_form_sub_audit_answers = 'form_via_form_sub_audit_answers';

    public function formViaFormFieldTypes()
    {
        $this->db->select('*');
        $this->db->where("fvf_field_type_status",0);
        $res = $this->db->get($this->table_form_via_form_field_types);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    /* sub */
    public function formViaFormSubList($array_arg)
    {
        $this->db->select('fv.*,mf.fvf_main_form_name');
        $this->db->from($this->table_form_via_form_sub_forms." fv");
        $this->db->join($this->table_form_via_form_main_forms." mf", 'fv.fvf_main_form_id = mf.fvf_main_form_id');
        $this->db->where("fv.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fv.company_id",$array_arg['company_id']);
        $this->db->where("fv.module_id",$array_arg['module_id']);
        if(!empty($array_arg['fvf_main_form_id'])){
            $this->db->where("mf.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        }
        $this->db->group_by("fv.fvf_sub_form_id");
        $this->db->order_by("fv.order_sequence","ASC");
        $res = $this->db->get($this->table_form_via_form_sub_forms);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function formviaformSubFormListOrder($array_arg)
    {
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get($this->table_form_via_form_sub_forms);
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getDataOnEditSub($fvf_sub_form_id)
    {
        $res = $this->db->query("SELECT fv.*,(SELECT site_id FROM plants where plant_id = fv.plant_id) as site_id FROM $this->table_form_via_form_sub_forms fv WHERE fvf_sub_form_id = '".$fvf_sub_form_id."'");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    
    public function getMainFormsPlantWise($company_id){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $res = $this->db->query("SELECT fv.* FROM $this->table_form_via_form_main_forms fv WHERE company_id = '".$company_id."' AND fv.module_id = ".$module_id." AND deleted_at = '0000-00-00 00:00:00'");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }
    }
    public function getSubFormMainFormWise($fvf_main_form_id = 0){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $res = $this->db->query("SELECT sf.* FROM form_via_form_sub_forms sf WHERE sf.fvf_main_form_id = '".$fvf_main_form_id."' AND sf.module_id = ".$module_id." AND sf.deleted_at = '0000-00-00 00:00:00' ORDER BY sf.order_sequence ASC");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }
    }

    public function formViaFormSubFieldsList($array_arg)
    {
        $order_by = !empty($array_arg['order_by']) ? 'tg.'.$array_arg['order_by'] : 'tg.fvf_sub_field_id';
        $this->db->select('tg.*,la.fvf_sub_form_name')
            ->from($this->table_form_via_form_sub_fields." tg")
            ->join($this->table_form_via_form_sub_forms." la", 'la.fvf_sub_form_id = tg.fvf_sub_form_id')
            ->where("tg.fvf_sub_form_id",$array_arg['fvf_sub_form_id'])
            ->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->order_by($order_by,"asc")
            ->group_by("tg.fvf_sub_field_id");
        $res = $this->db->get($this->table_form_via_form_sub_fields);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getSubFieldOptions($fvf_sub_field_id)
    {
        $this->db->select('fvf_sub_field_option_id,fvf_sub_field_type,fvf_sub_field_option_name,is_notok_flag,enable_color_code_flag,is_color_flag,fvf_sub_field_option_value,is_option_remark_required,fvf_sub_field_option_image');
        $this->db->where("fvf_sub_field_id",$fvf_sub_field_id);
        $res = $this->db->get($this->table_form_via_form_sub_field_options);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    /* end sub*/

    /* Api */
    
    public function getSubFormListApi21052021($array_arg){

        //$res = $this->db->query("SELECT fv.fvf_sub_form_id,fv.fvf_main_form_id,fv.fvf_sub_form_name FROM $this->table_form_via_form_sub_forms fv WHERE plant_id = '".$array_arg['plant_id']."' AND fv.fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND FIND_IN_SET('".$array_arg['user_id']."', fv.assigned_users) AND deleted_at = '0000-00-00 00:00:00' ORDER BY fv.order_sequence ASC");
        
        $res = $this->db->query("SELECT fv.fvf_sub_form_id,fv.fvf_main_form_id,fv.fvf_sub_form_name,fv.assigned_users,fv.is_allow_multiple_audit,fv.order_sequence,fv.is_fvf_sub_site,fv.is_fvf_sub_plant,fv.is_fvf_sub_area FROM $this->table_form_via_form_sub_forms fv WHERE fv.fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00' ORDER BY fv.order_sequence ASC");
        
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();

            $mformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg['fvf_main_form_id']);

            /* Workflow logic*/
            $workflow_main = "";
            $workflow_sub = array();
            if($mformdata->is_sequence_wise_audit == "0"){
                $workflowlist = $this->FormViaFormWorkFlowModel->getWorkflowlistApi($array_arg['fvf_main_form_id']);
                if($workflowlist){
                    foreach ($workflowlist as $key => $value) {
                        if($value->form_type == "main"){
                            $array_arg_flow = array("fvf_main_audit_id"=>$array_arg['fvf_main_audit_id'],"question_id"=>$value->question_id,"option_id"=>$value->option_id);
                            $flowdata = $this->FormViaFormWorkFlowModel->checkAuditAnswerForWorkflow($array_arg_flow);
                            if($flowdata){
                                $workflow_main = $value;
                            }
                        }else{
                            $workflow_sub[] = $value;
                        }
                    }
                }
            }
            /* end workflow */

            $is_process_termination_check = 0;
            
            foreach ($result as $key => $value) {

                $value->audit_status = "Pending";
                $value->fvf_sub_audit_id = "";
                $value->audited_by = "";
                $value->audit_date_time = "";

                $alreadydata = $this->checkAlreadyAudited($value->fvf_sub_form_id,$array_arg['fvf_main_audit_id']);

                if($alreadydata){

                    $value->audit_status = "Completed";
                    $value->fvf_sub_audit_id = $alreadydata->fvf_sub_audit_id;
                    $value->audit_date_time = $alreadydata->created_at;
                    
                    $auditeduser = $this->Sitefunction->getIdWiseData("users","user_id",$alreadydata->user_id);
                    $value->audited_by = $auditeduser ? $auditeduser->firstname." ".$auditeduser->lastname : "";
                    
                }

                $value->is_auditable_form = 0;

                if($value->assigned_users){
                    $assigned_users = $value->assigned_users ? explode(',', $value->assigned_users) : [];
                    if(in_array($array_arg['user_id'], $assigned_users)){
                        $value->is_auditable_form = 1;
                    }

                    $condition_sequence = 1;
                    if($result[0]->order_sequence == 0){
                        $condition_sequence = 0;
                    }
                    
                    if($value->order_sequence > $condition_sequence && $mformdata->is_sequence_wise_audit == "1" && $value->is_auditable_form == 1 && $value->audit_status !='Completed'){
                        $array_arg_p = array("order_sequence"=>$value->order_sequence,"fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']);
                        $previous_submitted = $this->checkPreviousFormSubmitted($array_arg_p);
                        if(!$previous_submitted){
                            $value->is_auditable_form = 0;
                        }
                    }

                    /* Process termination flow check */
                    if($is_process_termination_check == 0 && $value->fvf_sub_audit_id){
                        $array_arg_term = array("fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_sub_audit_id"=>$value->fvf_sub_audit_id);
                        $term_flowdata = $this->FormViaFormWorkFlowModel->checkTerminationProcessFlow($array_arg_term);
                        $is_process_termination_check = $term_flowdata ? 1 : 0;
                    }
                    if($is_process_termination_check == 1){
                        $value->is_auditable_form = 0;
                    }
                    /*end*/

                    /* Workflow logic*/
                    if($mformdata->is_sequence_wise_audit == "0" && $value->audit_status !='Completed' && $value->is_auditable_form == 1){
                        if($workflow_main){
                            if($value->fvf_sub_form_id == $workflow_main->subform_id){
                                $value->is_auditable_form = 1;
                            }else{
                                $array_arg_assigned = array("subform_id"=>$workflow_main->subform_id,"fvf_main_form_id"=>$array_arg['fvf_main_form_id'],"fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']);
                                $audited_data_assigned = $this->FormViaFormWorkFlowModel->checkWorkflowAssinedFormAudited($array_arg_assigned);
                                if(!$audited_data_assigned){
                                    $value->is_auditable_form = 0;
                                }
                            }
                        }

                        if($workflow_sub){
                            // Check Workflow question form audited : form_id
                            $array_arg_sub = array("subform_id"=>$workflow_sub[0]->form_id,"fvf_main_form_id"=>$array_arg['fvf_main_form_id'],"fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']);
                            $workflowdata_filter = $this->FormViaFormWorkFlowModel->getSubFormWorkflowsApi($array_arg_sub);

                            if($workflowdata_filter){
                                
                                //Get data of audited worflow form : form_id
                                $array_w_arg = array("subform_id"=>$workflow_sub[0]->form_id,"fvf_main_audit_id"=>$array_arg['fvf_main_audit_id'],"question_id"=>$workflow_sub[0]->question_id);
                                $workflow_auditdata = $this->FormViaFormWorkFlowModel->getWorkflowAuditData($array_w_arg);

                                $workflow_auditdata->fvf_sub_form_id = $value->fvf_sub_form_id;

                                //Match audited data option id with workflow data option_id
                                $workflowdata_filter_new = array_filter($workflowdata_filter, function ($var) use (&$workflow_auditdata) {
                                    return ($var->option_id == $workflow_auditdata->fvf_sub_field_option_id);
                                });

                                if($workflowdata_filter_new){

                                    // Check worfklow matched option_id data audited or not
                                    $workflowdata_filter_new = array_values(array_filter($workflowdata_filter_new));
                                    $array_arg_assigned = array("subform_id"=>$workflowdata_filter_new[0]->subform_id,"fvf_main_form_id"=>$array_arg['fvf_main_form_id'],"fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']);
                                    $audited_data_assigned = $this->FormViaFormWorkFlowModel->checkWorkflowAssinedFormAudited($array_arg_assigned);
                                    if($audited_data_assigned){
                                        $value->is_auditable_form = 1;
                                    }else{
                                        //Check matched option id audited or not for subform id
                                        if($value->fvf_sub_form_id == $workflowdata_filter_new[0]->subform_id){
                                            $value->is_auditable_form = 1;
                                        }else{
                                            $value->is_auditable_form = 0;
                                        }
                                    }
                                }else{
                                    $value->is_auditable_form = 1;
                                }

                            }else{
                                if($workflow_sub[0]->form_id == $value->fvf_sub_form_id){
                                    $value->is_auditable_form = 1;
                                }else{
                                    $value->is_auditable_form = 0;
                                }
                            }
                        }
                    }
                    /* end workflow */

                    $value->is_allow_multiple_audit = 0;
                }

                $data[] = $value;
            }

            //die();

            return $data;
        }else{
            return array();
        }
    }
    
    public function getSubFormListApi($array_arg){

        $fvf_main_form_id = $array_arg['fvf_main_form_id'];
        $fvf_main_audit_id = $array_arg['fvf_main_audit_id'];
        $user_id = $array_arg['user_id'];

        $res = $this->db->query("SELECT fv.fvf_sub_form_id,fv.fvf_main_form_id,fv.fvf_sub_form_name,fv.assigned_users,fv.is_allow_multiple_audit,fv.order_sequence,fv.is_fvf_sub_site,fv.is_fvf_sub_plant,fv.is_fvf_sub_area FROM $this->table_form_via_form_sub_forms fv WHERE fv.fvf_main_form_id = '".$fvf_main_form_id."' AND fv.deleted_at = '0000-00-00 00:00:00' AND fv.fvf_sub_form_status = 0 ORDER BY fv.order_sequence ASC");
        if ($res->num_rows() > 0){
            
            $result = $res->result();
            $data = array();
            $is_process_termination_check = 0;

            $mformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);
            
            /* Check NC mandatory*/
            $is_mainform_ncclosed = 0;
            if($mformdata->is_ncclose_mandatory){
                $nc_closed_status = $this->FormViaFormMainModel->checkTaskStatus($fvf_main_audit_id);
                $is_mainform_ncclosed = $nc_closed_status == "Pending" ? 1 : 0;
            }
            /* End */

            /* Hira checksheet */
            $is_hira_subform_enable = 0;
            if($mformdata->is_hira_checksheet){
                $arg_hira = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id);
                $is_hira_subform_enable = $this->FormViaFormMainModel->checkHiraChecksheetAnswers($arg_hira);
            }
            /* end */

            if(!$mformdata->is_sequence_wise_audit && !$is_mainform_ncclosed && !$mformdata->is_hira_checksheet){
                
                $array_wmain = array("fvf_main_audit_id"=>$fvf_main_audit_id,"fvf_main_form_id"=>$fvf_main_form_id);
                
                $workflow_main = $this->FormViaFormWorkFlowModel->getWorkflowMainFormQuestion($array_wmain);
                $workflow_main->subform_ids = $workflow_main && $workflow_main->subform_ids ? explode(',',$workflow_main->subform_ids) : array();

                $workflow_sub = $this->FormViaFormWorkFlowModel->getWorkflowSubFormQuestion($array_wmain);
                $workflow_sub->subform_ids = $workflow_sub && $workflow_sub->subform_ids ? explode(',',$workflow_sub->subform_ids) : array();
            }
            
            foreach ($result as $key => $value) {
                
                $value->is_auditable_form = 0;
                $value->audit_status = "Pending";
                $value->fvf_sub_audit_id = "";
                $value->audited_by = "";
                $value->audit_date_time = "";
                $value->is_subform_nc_marked = 0;
                $value->auditQRcode = "";
                
                $alreadydata = $this->checkAlreadyAudited($value->fvf_sub_form_id,$fvf_main_audit_id);
                if($alreadydata){
                    $value->audit_status = "Completed";
                    $value->fvf_sub_audit_id = $alreadydata->fvf_sub_audit_id;
                    $value->audit_date_time = $alreadydata->created_at;
                    $auditeduser = $this->CommonConnectionModel->getIdWiseData("users","user_id",$alreadydata->user_id);

                    $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodesubaudit_".$value->fvf_sub_audit_id.".png";
                    $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                    
                    //add chnages for subform audit count
                    $res_count = $this->db->query("SELECT COUNT(`fvf_sub_audit_id`) as subform_audit_count FROM form_via_form_sub_audits WHERE fvf_sub_form_id = '".$value->fvf_sub_form_id."' AND fvf_main_audit_id = '".$fvf_main_audit_id."'");
                    $audit_count = $res_count->result()[0]->subform_audit_count;
                    $value->total_audit_count = $audit_count ? $audit_count : ""; 
                    $value->audited_by = $auditeduser ? $auditeduser->firstname." ".$auditeduser->lastname : "";
                    $value->is_auditable_form = 1;
                    $res_subform_nc = $this->db->query("SELECT is_nc_marked FROM form_via_form_sub_audit_answers WHERE fvf_sub_form_id = '".$value->fvf_sub_form_id."' AND fvf_sub_audit_id = '".$value->fvf_sub_audit_id."'");
                    $value->is_subform_nc_marked = $res_subform_nc->result()[0]->is_nc_marked;
                }

                if($value->assigned_users && !$value->is_auditable_form){
                    
                    // Check user_id in Assigned user
                    $assigned_users = $value->assigned_users ? explode(',', $value->assigned_users): [];
                    if(in_array($user_id, $assigned_users)){

                        $value->is_auditable_form = 1;

                        /* Check NC closed */
                        if($value->is_auditable_form && $is_mainform_ncclosed){
                            $value->is_auditable_form = 0;
                        }
                        /* End */

                        // Sub form sequence wise audit check
                        $condition_sequence = 1;
                        if($result[0]->order_sequence == 0){
                            $condition_sequence = 0;
                        }
                        if($mformdata->is_sequence_wise_audit == "1" && $value->order_sequence > $condition_sequence){
                            $array_arg_pre = array("order_sequence"=>$value->order_sequence,"fvf_main_form_id"=>$value->fvf_main_form_id,"fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_main_audit_id"=>$fvf_main_audit_id);
                            $previous_submitted = $this->checkPreviousFormSubmitted($array_arg_pre);
                            if(!$previous_submitted){
                                $value->is_auditable_form = 0;
                            }
                        }

                        //Process terminate or not check
                        if($is_process_termination_check == 0 && $value->fvf_sub_audit_id){
                            $array_arg_term = array("fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_sub_audit_id"=>$value->fvf_sub_audit_id);
                            $term_flowdata = $this->FormViaFormWorkFlowModel->checkTerminationProcessFlow($array_arg_term);
                            $is_process_termination_check = $term_flowdata ? 1 : 0;
                        }
                        if($is_process_termination_check == 1){
                            $value->is_auditable_form = 0;
                        }
                        
                        // Sub form workflow logic
                        if(!$mformdata->is_sequence_wise_audit && $value->is_auditable_form){
                            // Check main form level workflow
                            if($workflow_main && $workflow_main->subform_ids){
                                $value->is_auditable_form = 0;
                                if( !empty($workflow_main->subform_ids) && in_array($value->fvf_sub_form_id, $workflow_main->subform_ids)){
                                    $value->is_auditable_form = 1;
                                }
                            }
                            // Check sub form level workflow
                            if($workflow_sub && $workflow_sub->subform_ids){
                                $value->is_auditable_form = 0;
                                if( !empty($workflow_sub->subform_ids) && in_array($value->fvf_sub_form_id, $workflow_sub->subform_ids)){
                                    $value->is_auditable_form = 1;
                                }
                            }
                            
                        }

                        /* check Hira subform */
                        if($mformdata->is_hira_checksheet){
                            $value->is_auditable_form = $is_hira_subform_enable ? 1 : 0;
                        }
                        /* end */

                    }
                }

                //Subform multiple audit flag
                $value->is_allow_multiple_audit_new = ($value->is_allow_multiple_audit && $value->audit_status == 'Completed') ? 1 : 0;
                $value->is_allow_multiple_audit = 0;//feature is disabled

                if($mformdata->is_hira_checksheet){
                    if($value->is_auditable_form){
                        $data[] = $value;
                        continue;
                    }
                    continue;
                }

                //Hide disabled grey color subform 03022023
                if($mformdata->is_hide_disabled_subform):
                    if($value->is_auditable_form):
                        $data[] = $value;
                        continue;
                    endif;
                    continue;
                endif;

                $data[] = $value;
            }
            
            return $data;
        }else{
            return array();
        }
    }
    
    
    function checkAlreadyAudited($fvf_sub_form_id,$fvf_main_audit_id)
    {   
        //add chnages result set order 
        $res = $this->db->query("SELECT fvf_sub_audit_id,user_id,created_at FROM $this->table_form_via_form_sub_audits WHERE fvf_sub_form_id = '".$fvf_sub_form_id."' AND fvf_main_audit_id ='".$fvf_main_audit_id."' ORDER BY fvf_sub_audit_id DESC");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    function checkPreviousFormSubmitted($array_arg)
    {
        $res = $this->db->query("SELECT GROUP_CONCAT(fvf_sub_form_id) as ids FROM `form_via_form_sub_forms` WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND order_sequence < ".$array_arg['order_sequence']." AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0 && $res->row()->ids){
            $ids = $res->row()->ids;
            $res_s = $this->db->query("SELECT GROUP_CONCAT(DISTINCT fvf_sub_form_id) as ids FROM form_via_form_sub_audits WHERE fvf_sub_form_id IN (".$ids.") AND fvf_main_audit_id = ".$array_arg['fvf_main_audit_id']."");
            if($res_s->num_rows() > 0){
                $ids_submitted = $res_s->row()->ids;
                if($ids_submitted){
                    $ids_ex = explode(',', $ids);
                    $ids_submitted = explode(',', $ids_submitted);
                    if(count($ids_ex) == count($ids_submitted)){
                        return $ids_submitted;
                    }else{
                        return "";
                    }
                }
            }
            return "";
        }else{
            return "";
        }
    }

    public function getSubFormFieldsListApi($array_arg){
        $this->db->select("*");
        $this->db->where("fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get($this->table_form_via_form_sub_fields);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getSubFieldOptionsApi($fvf_sub_field_id){
        $this->db->select("*");
        $this->db->where("fvf_sub_field_id",$fvf_sub_field_id);
        $res = $this->db->get($this->table_form_via_form_sub_field_options);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getSubAuditListApi($array_arg)
    {
        $this->db->select('fa.fvf_sub_audit_id,fa.fvf_main_audit_id,fa.fvf_sub_form_id,fa.created_at,fvf.fvf_sub_form_name')
            ->from($this->table_form_via_form_sub_audits." fa")
            ->join($this->table_form_via_form_sub_forms." fvf", 'fa.fvf_sub_form_id = fvf.fvf_sub_form_id')
            ->where("(fa.user_id = '".$array_arg['user_id']."' OR fvf.fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE find_in_set(".$array_arg['user_id'].",fvf_monitor_users) ))")//Check monitor user
            ->where("fa.fvf_main_audit_id",$array_arg['fvf_main_audit_id'])
            ->where("fa.fvf_sub_form_id",$array_arg['fvf_sub_form_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00')
            ->group_by("fa.fvf_sub_audit_id")
            ->order_by("fa.created_at","desc");
        $res = $this->db->get($this->table_form_via_form_sub_audits);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodesubaudit_".$value->fvf_sub_audit_id.".png";
                $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $userdata = $this->User->getUserdataFromId($value->user_id);
                $value->audited_by = $userdata ? $userdata->name : "";
                $data[] = $value;
            }

            return $data;

        }
        else
        {
            return array();
        }
    }
    
    public function getSubAuditDetailApi($array_arg)
    {
        $answer_image_url = site_url()."uploads/form_via_form/answer_images/";
        $this->db->select("fvf_sub_field_id,fvf_sub_field_name,fvf_sub_field_type,answer,answer_image,is_nc_marked,nc_remark,answer_remark,CASE WHEN answer_image !='' THEN CONCAT('".$answer_image_url."','',answer_image) ELSE '' END as answer_image");
        $res = $this->db->get_where($this->table_form_via_form_sub_audit_answers, $array_arg);
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getPrefilledAnswerApi($array_arg)
    {
        $fvf_main_form_id = $array_arg['fvf_main_form_id'];
        $fvf_main_audit_id = $array_arg['fvf_main_audit_id'];
        $global_tag_id = $array_arg['global_tag_id'];

        $this->db->select("fvf_main_field_id")->where("deleted_at","0000-00-00 00:00:00")->where("fvf_main_form_id",$fvf_main_form_id)->where("global_tag_id",$global_tag_id);
        $res = $this->db->get("form_via_form_main_fields");

        if ($res->num_rows() == 0){
            return "";
        }

        $data =  $res->row();

        $fvf_main_field_id = $data->fvf_main_field_id;

        $this->db->select("answer")->where("fvf_main_audit_id",$fvf_main_audit_id)->where("fvf_main_field_id",$fvf_main_field_id);
        $res_ans = $this->db->get("form_via_form_main_audit_answers");
        
        if ($res_ans->num_rows() == 0){
            return "";
        }

        $data_ans = $res_ans->row();

        return $data_ans->answer;
    }

    /* end api*/

    public function getDataFromQuestionName($fvf_sub_form_id,$question_name)
    {
        $this->db->select("fvf_sub_form_id,fvf_sub_field_id,fvf_sub_field_type,fvf_sub_field_name,is_nc_flag,is_answer_image,is_answer_remark");
        $this->db->where("fvf_sub_form_id",$fvf_sub_form_id);
        $this->db->where("fvf_sub_field_name",$question_name);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_form_via_form_sub_fields);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getAnsOptionId($array_arg)
    {
        $field_answer = explode(',',$array_arg['field_answer']);
        if(!$field_answer){ return ""; }
        $this->db->select("GROUP_CONCAT(fvf_sub_field_option_id) as optionids,report_usersids,report_mainformquestions");
        $this->db->where("fvf_sub_field_id",$array_arg['fvf_sub_field_id']);
        $this->db->where_in("fvf_sub_field_option_name",$field_answer);
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getSubAuditDetailWeb($fvf_sub_audit_id)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_sub_audit_id,fa.user_id,fa.fvf_sub_form_id,fa.created_at,fvf.fvf_sub_form_name,fvf.module_id')
            ->from($this->table_form_via_form_sub_audits." fa")
            ->join($this->table_form_via_form_sub_forms." fvf", 'fa.fvf_sub_form_id = fvf.fvf_sub_form_id')
            ->where("fa.fvf_sub_audit_id",$fvf_sub_audit_id);
        $res = $this->db->get($this->table_form_via_form_sub_audits);
                
        if ($res->num_rows() > 0){
            $data =  $res->row();
            $userdata = $this->User->getUserdataFromId($data->user_id);
            $data->audited_by = $userdata ? $userdata->name : "";
            return $data;
        }else{
            return array();
        }
    }

    /* new changes*/
    public function getSubAuditListNewApi($array_arg)
    {
        $this->db->select("fa.fvf_sub_audit_id,fa.fvf_main_audit_id,fa.user_id,fa.created_at,(SELECT approver_users FROM form_via_form_sub_forms WHERE fvf_sub_form_id = fa.fvf_sub_form_id) as approver_users,(CASE WHEN fa.approve_status = 0 THEN 'Pending' WHEN fa.approve_status = 1 THEN 'Approved' ELSE 'Rejected' END) as approve_status_name");
        $this->db->from($this->table_form_via_form_sub_audits." fa");
        if($array_arg['fvf_sub_audit_id']){
            $this->db->where("fa.fvf_sub_audit_id",$array_arg['fvf_sub_audit_id']);
        }else{
            $this->db->where("fa.fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
            $this->db->where("fa.fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        }
        $this->db->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("fa.fvf_sub_audit_id");
        $this->db->order_by("fa.created_at","desc");
        $res = $this->db->get($this->table_form_via_form_sub_audits);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getSubAuditDetailNewApi($fvf_sub_audit_id)
    {
        $this->db->select("fvf_sub_field_id,fvf_sub_field_name,fvf_sub_field_type,answer,answer_image,fvf_sub_ans_id,created_at");
        $this->db->where("fvf_sub_audit_id",$fvf_sub_audit_id);
        $res = $this->db->get($this->table_form_via_form_sub_audit_answers);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

     public function getSubAuditDetailApiCond($array_arg)
    {
        $this->db->select("fvf_sub_field_id,fvf_sub_field_name,fvf_sub_field_type,answer,answer_image,fvf_sub_ans_id");
        $this->db->where("fvf_sub_audit_id",$array_arg['fvf_sub_audit_id']);
        if($array_arg['is_QRscan']){
            $this->db->where("fvf_sub_field_id IN (SELECT fvf_sub_field_id FROM form_via_form_sub_fields WHERE is_displayIn_QR = 1)");
        }
        $res = $this->db->get($this->table_form_via_form_sub_audit_answers);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }


    public function getTaskListApi($array_arg)
    {
        $this->db->select("mfa.fvf_sub_field_id as question_id,mfa.fvf_sub_field_name as question_name,mfa.answer,mfa.fvf_sub_ans_id,mfa.task_responsibility_id,mfa.task_target_date,mfa.task_status,mfa.task_completion_date,mfa.task_remark,mfa.nc_remark,mfa.is_nc_marked,mfa.answer_remark,CASE WHEN mfa.task_status = 0 THEN 'Pending' WHEN mfa.task_status = 1 THEN 'Pending' WHEN mfa.task_status = 2 THEN 'Completed' ELSE '' END as task_status_name,CASE WHEN mfa.task_target_date = '0000-00-00' THEN '' ELSE mfa.task_target_date END as task_target_date,CASE WHEN mfa.task_completion_date = '0000-00-00' THEN '' ELSE mfa.task_completion_date END as task_completion_date,mfa.task_completion_image,mfa.task_completion_at");
        $this->db->from($this->table_form_via_form_sub_audit_answers." mfa");
        $this->db->where("mfa.fvf_sub_audit_id",$array_arg['fvf_sub_audit_id']);
        $this->db->where("mfa.is_nc_marked",1);
        if(isset($array_arg['user_id']) && $array_arg['user_id']){
            $this->db->where("mfa.task_responsibility_id",$array_arg['user_id']);
        }
        $this->db->group_by("mfa.fvf_sub_ans_id");
        $this->db->order_by("mfa.created_at","asc");
        $res = $this->db->get($this->table_form_via_form_sub_audit_answers);
        if ($res->num_rows() > 0){
            
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {
                $userdata = $this->User->getUserdataFromId($value->task_responsibility_id);
                $value->task_responsibility_name = $userdata ? $userdata->name : "";
                $data[] = $value;
            }
            
            return $data;
        }else{
            return array();
        }
    }

    public function checkTaskStatus($fvf_sub_audit_id){
        $res = $this->db->query("SELECT task_status FROM `form_via_form_sub_audit_answers` WHERE fvf_sub_audit_id = ".$fvf_sub_audit_id." AND is_nc_marked = 1 GROUP BY task_status");
        if ($res->num_rows() > 0){
            $result = $res->result();
            if(count($result) > 1){
                return "Pending";
            }else{
                if($result[0]->task_status == 2){
                    return "Completed";
                }else{
                    return "Pending";
                }
            }
        }else{
            return "";
        }
    }

    public function getSubFormStatus($array_arg)
    {
        $res = $this->db->query("SELECT fv.fvf_sub_form_id,fv.fvf_sub_form_name,fv.fvf_sub_auditcolor FROM $this->table_form_via_form_sub_forms fv WHERE fv.fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00' ORDER BY fv.order_sequence ASC");
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $pass_data = array("fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_sub_form_name"=>$value->fvf_sub_form_name,"fvf_sub_auditcolor"=>$value->fvf_sub_auditcolor,"fvf_sub_audit_id"=>$fvf_sub_audit_id,"sub_audit_status_name"=>"Pending");
                $res_q = $this->db->query("SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_sub_form_id = '".$value->fvf_sub_form_id."' AND fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'");
                if ($res_q->num_rows() > 0){
                    $sub_auditdata = $res_q->row();
                    $pass_data['fvf_sub_audit_id'] = $sub_auditdata->fvf_sub_audit_id;
                    $pass_data['sub_audit_status_name'] = "Completed";
                }
                $data[] = (object) $pass_data;
            }

            array_multisort( array_column($data, "fvf_sub_audit_id"), SORT_DESC, $data );

            return $data;
        }else{
            return array();
        }
    }

    public function getSubFormStatusTodoList($array_arg){
        $data_subform = $this->getSubFormListApi($array_arg);
        $data = array();
        $data_status = array();
        foreach ($data_subform as $key => $value) {
            $is_auditable_form = $value->audit_status =='Completed' ? 0 : $value->is_auditable_form;
            $data_return = array("fvf_sub_form_id"=>$value->fvf_sub_form_id,"fvf_sub_form_name"=>$value->fvf_sub_form_name,"sub_audit_status_name"=>$value->audit_status,"is_auditable_form"=>$is_auditable_form);
            $data_status[] = $is_auditable_form;
            $data[] = (object) $data_return;
        }
        $data_status_uniq = array_unique($data_status);
        if(count($data_status_uniq) > 1){
            return $data;
        }else{
            if($data_status_uniq[0] == 0){
                return "";
            }else{
                return $data;
            }
        }
    }

    public function getOrderSequenceNumberSubForm($fvf_main_form_id){
        $res = $this->db->query("SELECT MAX(order_sequence) as order_sequence FROM `form_via_form_sub_forms` where fvf_main_form_id = ".$fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00'");
        if ($res->num_rows() > 0){
            $data = $res->row()->order_sequence;
            return $data+1;
        }else{
            return 0;
        }
    }

    /* answer types */

    public function getQuestionResourceList($array_arg){
        $this->db->select("location_id as fvf_sub_field_option_id,location_name as fvf_sub_field_option_name,'Resource' as fvf_sub_field_type");
        $this->db->where_in("location_id",explode(',',$array_arg['question_resources']));
        $this->db->where('location_status', 1);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    public function getQuestionMaterialList($array_arg){
        $this->db->select("material_id as fvf_sub_field_option_id,material_name as fvf_sub_field_option_name,'Material' as fvf_sub_field_type");
        $this->db->where_in("material_id",explode(',', $array_arg['question_material']));
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("materials_new");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    public function getQuestionUserList($array_arg){
        
        $this->db->select("user_id as fvf_sub_field_option_id,CONCAT(firstname,' ',lastname) as fvf_sub_field_option_name,'User' as fvf_sub_field_type");
        $this->db->where_in("user_id",explode(',', $array_arg['question_user']));
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }



     public function getLinkedQuestionAnswers($array_arg)
    {
        if(!$array_arg['linked_question_id']){
            return array();
        }
        
        $filtecheck = "";
        if($array_arg['linked_range_type'] == "today"){
            $filtecheck = ' AND ( DATE(created_at) = DATE(NOW()) )';
        }
        if($array_arg['linked_range_type'] == "week"){
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 WEEK)';
        }
        if($array_arg['linked_range_type'] == "month"){
            $filtecheck = ' AND (DATE(created_at) <= DATE(NOW()) + INTERVAL 1 MONTH)';
        }
        
        /*$query = $this->db->query("SELECT * FROM (SELECT fvf_main_ans_id as fvf_main_field_option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_main_field_option_name FROM form_via_form_main_audit_answers WHERE (answer !='') ".$filtecheck." AND fvf_main_field_id IN (".$array_arg['linked_question_id'].") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_main_audit_id) as x group by fvf_main_field_option_name");*/
        $query = $this->db->query("SELECT * FROM (SELECT fvf_sub_ans_id as fvf_sub_field_option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_sub_field_option_name FROM form_via_form_sub_audit_answers WHERE (answer !='') ".$filtecheck." AND fvf_sub_field_id IN (".$array_arg['linked_question_id'].") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_sub_audit_id) as x group by fvf_sub_field_option_name");

        return $query->result();
    }

    /* Option Question Hide */
    public function getOptionQuestionList($question_id)
    {
        $this->db->select('qa.*,op.fvf_sub_field_option_name as option_name');
        $this->db->from("form_via_form_sub_fields_opt_questions qa");
        $this->db->join("form_via_form_sub_field_options op","op.fvf_sub_field_option_id = qa.option_id");
        $this->db->where("qa.question_id", $question_id);
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("qa.opt_question_id");
        $res = $this->db->get("form_via_form_sub_fields_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    public function getOptQuesOptions($question_id,$type)
    {
        $this->db->select('*');
        $this->db->where("opt_question_id", $question_id);
        $this->db->where("answer_type",$type);
        $res_login = $this->db->get("form_via_form_sub_fields_opt_question_options");
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }
    public function getFvFOptionAuditListApi($fvf_sub_ans_id){
        $this->db->where("fvf_sub_ans_id", $fvf_sub_ans_id);
        $res = $this->db->get("form_via_form_sub_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFvFOptionQuestionsApi($question_id,$option_id){
        $this->db->where("question_id", $question_id);
        $this->db->where("option_id", $option_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFvfOptionQuestionOptionsApi($question_id){
        $this->db->where("opt_question_id", $question_id);
        $res = $this->db->get("form_via_form_sub_fields_opt_question_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* end hide question */

    public function sendNotificationToSubFormApprovers($array_arg){

        $fvf_sub_form_id = $array_arg['fvf_sub_form_id'];
        
        $subformdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$fvf_sub_form_id);
        if(!$subformdata || !$subformdata->approver_users){
            return "";
        }

        $subject_store = "Form audit approval";
        $message = $array_arg['name']." has submitted audit for your approval.";

        $approver_users = explode(',',$subformdata->approver_users);

        foreach ($approver_users as $key => $value) {
            $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
            if($user_data){
                $array_arg_ntfy = array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"subform_approval","module_id"=>$subformdata->module_id);
                if($user_data->device_android){
                    $this->NotificationModel->Android($user_data->device_android,$message);
                    $this->NotificationModel->storeNotification($array_arg_ntfy);
                }
                if($user_data->device_iphone){
                    $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                    $this->NotificationModel->storeNotification($array_arg_ntfy);
                }
                if($user_data->email){
                    $subject = $subject_store;
                    $message_email = "";
                    $message_email .="<p>Dear ".$user_data->firstname." ".$user_data->lastname."</p>";
                    $message_email .= "<p>".$array_arg['name']." has submitted audit for your approval.</p>";
                    $email = $user_data->email;
                    $res = $this->EmailModel->sendEmail($email,null,$subject,$message_email);

                    if($res):
                        $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$subformdata->module_id,"email_id"=>$user_data->email,"type"=>"subform_approval","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }
            }
        }
    }

    public function getFvFAuditColorSubform($subforms,$maincolor){
        foreach ($subforms as $key => $value) {
            if($value->fvf_sub_auditcolor && $value->sub_audit_status_name == 'Completed'){
                return $value->fvf_sub_auditcolor;
                break;
            }
        }
    }

    public function getSubFormAuditsApi($arg){
        $this->db->select("fvf_sub_audit_id,fvf_sub_form_id,created_at,user_id,(SELECT fvf_sub_form_name FROM form_via_form_sub_forms WHERE fvf_sub_form_id = form_via_form_sub_audits.fvf_sub_form_id) as fvf_sub_form_name,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = form_via_form_sub_audits.user_id) as audited_by");
        $this->db->where("fvf_sub_form_id",$arg['fvf_sub_form_id']);
        $this->db->where("fvf_main_audit_id",$arg['fvf_main_audit_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("created_at","DESC");
        $res = $this->db->get("form_via_form_sub_audits");
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodesubaudit_".$value->fvf_sub_audit_id.".png";
                $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $userdata = $this->User->getUserdataFromId($value->user_id);
                $value->audited_by = $userdata ? $userdata->name : "";
                $data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
    }

    public function getHidQuestionSubResources($array_arg){
        $this->db->select("subresource_id as ans_opt_question_id,subresource_name as ans_opt_question_name,'Subresource' as answer_type");
        $this->db->where("resource_id",$array_arg['resource_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("subresources");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    /*
    @kiran@25-5-2023
    -> Created new API function for subform list.
    -> Implemented subform list based on IF block conditions.
    -> Implemented subform list based on Sequence wise audit flag
    -> Implemented subform list based on Hira checksheet flag
    */
    public function getSubFormListNewApi($arg){
        
        $res = $this->db->query("SELECT fvf_sub_form_id,fvf_sub_form_name,fvf_main_form_id,assigned_users,is_allow_multiple_audit,order_sequence,is_fvf_sub_site,is_fvf_sub_plant,is_fvf_sub_area FROM form_via_form_sub_forms WHERE fvf_main_form_id = '".$arg->fvf_main_form_id."' AND deleted_at = '0000-00-00 00:00:00' AND fvf_sub_form_status = 0 AND FIND_IN_SET(".$arg->user_id.",assigned_users) ORDER BY order_sequence ASC");

        if (!$res->num_rows() > 0){
            return array();
        }

        $forms = $res->result();

        $formData = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$arg->fvf_main_form_id),"fvf_main_form_id,fvf_main_form_name,is_ncclose_mandatory,is_sequence_wise_audit,is_hira_checksheet")[0] ?? "";

        /*
        HIRA Checksheet:
        The logic of the HIRA Checksheet is as follows: If the sum of the answers for "is_rpn_question" exceeds 12, then enable the subform; otherwise, disable it. However, if the HIRA Checksheet flag is enabled, the conditions within the if block will not be evaluated.
        */
        $IsHiraFormActive = 0;
        if($formData->is_hira_checksheet == 1):
            $arg_hira = array("fvf_main_audit_id"=>$arg->fvf_main_audit_id,"fvf_main_form_id"=>$arg->fvf_main_form_id);
            $IsHiraFormActive = $this->FormViaFormMainModel->checkHiraChecksheetAnswers($arg_hira);
        endif;

        $previousFormAudited = false;

        $data = array();

        foreach($forms as $form):

            $form->audit_status = 0;
            $form->is_auditable_form = 0;
            $form->lastaudit_data = (object)array();

            /*
            If the form sub is audited, there is no need to check other conditions. Simply return the data of the subform audit.
            */
            $checkAuditQ = $this->db->query("SELECT fvf_sub_audit_id,created_at,user_id,COUNT(*) as total_audit FROM form_via_form_sub_audits WHERE fvf_sub_form_id = ".$form->fvf_sub_form_id." AND fvf_main_audit_id = ".$arg->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC");
            $auditData = $checkAuditQ->num_rows() > 0 ? $checkAuditQ->row() : false;
            if($auditData && $auditData->total_audit > 0):
                $previousFormAudited = true;
                $form->audit_status = 1;
                $audited_by = $this->Sitefunction->fetchData("users",array("user_id"=>$auditData->user_id),"CONCAT(firstname,' ',lastname) as name")[0]->name ?? "";
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodesubaudit_".$value->fvf_sub_audit_id.".png";
                $auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $form->lastaudit_data = (object) array(
                    "fvf_sub_audit_id"=>$auditData->fvf_sub_audit_id,
                    "created_at"=>$auditData->created_at,
                    "total_audit"=>$auditData->total_audit,
                    "auditQRcode"=>$auditQRcode,
                    "audited_by"=>$audited_by
                );
                $data[] = $form;
                continue;
            endif;

            if($formData->is_hira_checksheet == 1):
                if(!$IsHiraFormActive):
                    $form->is_auditable_form = 0;
                    $data[] = $form;
                    continue;
                else:
                    $form->is_auditable_form = 1;
                    $data[] = $form;
                    continue;
                endif;
            endif;
            //End

            /*
            If the sequence-wise audit flag is enabled, users must fill out the forms in sequence. All other forms in the list will be disabled, except for the form that is currently in sequence. In this case, the if block conditions will not be evaluated.
            */
            if($formData->is_sequence_wise_audit == 1):
                if($previousFormAudited){
                    $previousFormAudited = false;
                    $formData->is_auditable_form = 1;
                    $data[] = $form;
                    continue;
                }else{
                    $previousFormAudited = false;
                    $formData->is_auditable_form = 0;
                    $data[] = $form;
                    continue;
                }
            endif;

            /* Subform if conditions code start */
            $conditions = $this->getFormIfConditions($form->fvf_sub_form_id);
            if(!$conditions){
                $form->is_auditable_form = 1;
                $data[] = $form;
            }

            $conditionMatch = []; // Initialize an empty array to store the condition match results
            
            foreach ($conditions as $conditionArray) {
                
                $isOrCondition = false; // Flag to track if the condition array contains an "OR" operator
                $isAndCondition = false;//Flag to track if the condition array contains an "AND" operator
                $isUniqueMatched = []; // Array to store unique matched conditions within the array
                
                foreach ($conditionArray as $condition) {
                    
                    if ($condition->operator == 'OR') {
                        $isOrCondition = true; // Set the flag if the condition array has an "OR" operator
                    }
                    if ($condition->operator == 'AND') {
                        $isAndCondition = true; // Set the flag if the condition array has an "AND" operator
                    }

                    // Create the query condition based on the condition values
                    $groupConditions = "(answer = '".$condition->answer_value."' AND fvf_main_field_id = ".$condition->question_id.")";

                    // Check the condition in the database for the answer type
                    if(in_array($condition->left_node_type,[1,3])):
                        $isMatched = $this->db->query("SELECT * FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = ".$arg->fvf_main_audit_id." AND deleted_at = '0000-00-00 00:00:00' AND ".$groupConditions)->num_rows() > 0;
                    endif;
                    if(in_array($condition->left_node_type,[2])):
                        $isMatched = $this->db->query("SELECT * FROM form_via_form_sub_audit_answers WHERE fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$arg->fvf_main_audit_id." AND fvf_sub_form_id = ".$condition->left_form_id." AND deleted_at = '0000-00-00 00:00:00') AND deleted_at = '0000-00-00 00:00:00' AND ".$groupConditions)->num_rows() > 0;
                    endif;

                    if ($isMatched) {
                        $isUniqueMatched[] = $isMatched; // Store the matched condition
                    }
                }

                // Check the condition match based on the operator and the number of unique matches
                if ($isOrCondition && count($isUniqueMatched) > 0) {
                    $conditionMatch[] = true; // Add true to the result array if there is an "OR" operator and at least one unique match
                }
                
                if (!$isOrCondition && ( ($isAndCondition && count($isUniqueMatched) > 1) || (!$isAndCondition && count($isUniqueMatched) > 0) ) ) {
                    $conditionMatch[] = true; // Add true to the result array if there is no "OR" operator and there are more than one unique matches
                }
            }

            // Set the form's is_auditable_form property if there are any condition matches
            if (!empty($conditionMatch)) {
                $form->is_auditable_form = 1;
            }

            /* End subform if conditions */

            $data[] = $form;

        endforeach;
        
        return $data;
    }

    function getFormIfConditions($form_id){
        $this->db->select("*");
        $this->db->where("right_form_id",$form_id);
        $this->db->where("right_form_type",2);
        $res = $this->db->get("form_via_form_if_blocks");
        if (!$res->num_rows() > 0){
            return false;
        }
        $data = $res->result();
        $groupedArray = array_reduce($data, function ($result, $item) {
            $result[$item->unique_id][] = $item;
            return $result;
        }, []);
        return $groupedArray;
    }
}

?>