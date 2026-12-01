<?php

Class FormViaFormMainModel extends CI_Model
{
    protected $table_form_via_form_field_types = 'form_via_form_field_types';
    
    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
    protected $table_form_via_form_main_fields = 'form_via_form_main_fields';
    protected $table_form_via_form_main_field_options = 'form_via_form_main_field_options';

    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_main_audit_answers = 'form_via_form_main_audit_answers';

    protected $table_form_module_flow = 'form_module_flow';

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

    /* main */
    public function formViaFormMainList($array_arg)
    {
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }



    public function formViaFormMainGuiList($array_arg)
    {
        $this->db->select('f.*,m.module_flow_id,m.workflow_thumb');
        $this->db->from($this->table_form_via_form_main_forms.' f');
        $this->db->join($this->table_form_module_flow.' m','m.form_id = f.fvf_main_form_id');
        $this->db->where("f.deleted_at","0000-00-00 00:00:00");
        $this->db->where("f.company_id",$array_arg['company_id']);
        $this->db->where("f.module_id",$array_arg['module_id']);
        $this->db->order_by('f.fvf_main_form_id','DESC');
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function formViaFormMainGuiTypeList($array_arg)
    {
        $this->db->select('f.*,m.module_flow_id,m.workflow_thumb');
        $this->db->from($this->table_form_via_form_main_forms.' f');
        $this->db->join($this->table_form_module_flow.' m','m.form_id = f.fvf_main_form_id');
        $this->db->where("f.deleted_at","0000-00-00 00:00:00");
        $this->db->where("f.company_id",$array_arg['company_id']);
        $this->db->where("m.type",'1');
        $this->db->where("f.module_id",$array_arg['module_id']);
        $this->db->order_by('f.fvf_main_form_id','DESC');
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function formViaFormMainGuiTypeListNew($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("flowdata !=","");
        $this->db->where("is_secondary",0);//@kiran@3-5-23 only list mainforms
        $this->db->order_by('created_at','DESC');
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    } 








     //To Do : get form via form main list count (subhanshu)
    public function formViaFormMainListCount($array_arg){
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("flowdata !=","");
        $this->db->order_by('created_at','DESC');
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }

    public function getDataOnEditMain($fvf_main_form_id)
    {
        $res = $this->db->query("SELECT fv.*,(SELECT site_id FROM plants where plant_id = fv.plant_id) as site_id FROM $this->table_form_via_form_main_forms fv WHERE fvf_main_form_id = '".$fvf_main_form_id."'");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    /** Added by bhavesh change to get order sequence */
    public function formviaformMainFieldSectionOrderList($fvf_main_form_id)
    {
        $res = $this->db->query("SELECT m.*,s.fvf_section_name,s.order_sequence FROM form_via_form_main_fields as m LEFT JOIN form_via_form_main_sections as s ON m.fvf_section_id = s.fvf_section_id where m.fvf_main_form_id=".$fvf_main_form_id." and m.deleted_at='0000-00-00 00:00:00' group by m.fvf_section_id order by s.order_sequence");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return ""; 
        }   
    }

    public function formViaFormMainFieldsList($array_arg)
    {
        $this->db->select('tg.*,la.fvf_main_form_name')
            ->from($this->table_form_via_form_main_fields." tg")
            ->join($this->table_form_via_form_main_forms." la", 'la.fvf_main_form_id = tg.fvf_main_form_id')
            ->where("tg.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if(isset($array_arg['fvf_section_id'])) {
            $this->db->where("tg.fvf_section_id", $array_arg['fvf_section_id']);
        }
        $this->db->where("tg.deleted_at",'0000-00-00 00:00:00')
            ->order_by("tg.order_sequence","asc")
            ->group_by("tg.fvf_main_field_id");
        $res = $this->db->get($this->table_form_via_form_main_fields);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }
    
    public function getMainFieldOptions($fvf_main_field_id)
    {
        $this->db->select('fvf_main_field_option_id,fvf_main_field_type,fvf_main_field_option_name');
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $res = $this->db->get($this->table_form_via_form_main_field_options);
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    /* end */

    /* Api */
    
    public function getMainFormListApi($array_arg){
        //add fv.is_enable_deep_link,fv.android_package,fv.ios_package,fv.web_package,fv.android_package on #vipin@24Apr2023
        //add fv.is_section_show,fv.is_section_shift_audit,fv.is_lastsubmitdate_show on #vipin@01may2023
        //,fv.window_enddate for bug of window checksheet functionality not working #vipin@17Oct2023
        $query = "SELECT fv.fvf_main_form_id,fv.fvf_main_form_name,fv.is_fvf_main_site,fv.is_fvf_main_plant,fv.is_fvf_main_area,fv.is_signature,fv.control_number,fv.fvf_main_type,fv.is_section_wise_audit,fv.window_submission_count,fv.window_startdate,fv.window_enddate,fv.is_enable_deep_link,fv.android_package,fv.android_screen_package,fv.ios_package,fv.web_package,fv.is_section_show,fv.is_section_shift_audit,fv.is_lastsubmitdate_show,fv.is_section_shift_timecheck,fv.module_id,fv.fvf_main_form_style, fv.fvf_main_form_status,is_checksheet_offline,fv.workflow_approve_status,fv.created_at,'Awaiting UAT' AS uat_status_text FROM $this->table_form_via_form_main_forms fv WHERE company_id = '".$array_arg['company_id']."' AND module_id = '".$array_arg['module_id']."' AND deleted_at = '0000-00-00 00:00:00' AND (fv.assigned_users IS NULL OR fv.assigned_users = '' OR FIND_IN_SET('".$array_arg['user_id']. "', fv.assigned_users)) AND (is_schedule_audit_form IS NULL OR is_schedule_audit_form = 0) AND is_secondary = 0 AND fv.is_closure_form = 0 AND fv.fvf_main_form_status=0";
        //if location id available, then form mapped location id will shown #vipin@28mar2023 
        if(!empty($array_arg['location_qrcode_id'])){
            $form_list = $this->db->select('GROUP_CONCAT(form_id) as forms_id')->get_where('resource_assigned_modules',array('resource_id' => $array_arg['location_qrcode_id'],'module_id' =>$array_arg['module_id'] ))->row();
            $query .= " AND fv.fvf_main_form_id IN (".$form_list->forms_id.")";
        }

        if($array_arg['filter_search'] !== NULL && $array_arg['filter_search'] !== ''){
            $query .= " AND fv.fvf_main_form_name like " . $this->sqlSearchLike($array_arg['filter_search']) . " ";
        }

        //@kiran@24-01-2024-Remove empty form-name forms
        $query .= " AND fv.fvf_main_form_name !=''";

        //@kiran@12102026 - Suzuki - Form form unique number is not empty then allow only access qrcode enabled forms to audit
        if(empty($array_arg['form_unique_number'])){
            $query .= " AND fv.is_fvfmain_only_access_qrcode = 0";
        }

        //@Kiran@18-4-23 form unique number scan multiple form
        if(!empty($array_arg['form_unique_number'])) {
            $barconditions = $this->Sitefunction->fetchData("form_barcode_conditions",array("module_id"=>$array_arg['module_id']));
            if(!$barconditions){
                return array();
            }
            $final_unique_number = "";
            foreach($barconditions as $ctn){
                $sub_res = substr($array_arg['form_unique_number'],$ctn->start,$ctn->end);
                $final_unique_number .= $sub_res;
            }
            $query .= " AND fv.form_unique_number LIKE '".$final_unique_number."'";
        }

        //@kiran@19062024 - Feature: Show only approved checksheets for performing an audit in the app
        //@nilesh - Also show UAT (status 15) forms in My Forms list
        // @Nilesh@01102026#UATStatus - My Forms list includes Accepted (1) and UAT (15)
        $query .= " AND workflow_approve_status IN (1, 15) ";
        //End

        $query .= $this->mainFormListOrderBy(isset($array_arg['sort']) ? $array_arg['sort'] : '');
        //Vipin@23Mar2024
        if ($array_arg['offset'] !== NULL && $array_arg['offset'] !== '') {
            $query .=" LIMIT {$array_arg['pagelimit']} OFFSET {$array_arg['offset']}";
        }
        
        $res = $this->db->query($query);
        $result = $res->result();
        $data = array();
        foreach($result as $value):

            //@kiran check submission limit reached for checksheet between window date
            $date = date('Y-m-d',strtotime(CURRENT_DATETIME));
            if($value->window_submission_count > 0 && ($date >= $value->window_startdate && $date <= $value->window_enddate)):
                $totalq = $this->db->query("SELECT COUNT(fvf_main_audit_id) as total_auditdone FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$value->fvf_main_form_id." AND DATE(created_at) >= '".$value->window_startdate."' AND DATE(created_at) <= '".$value->window_enddate."' AND deleted_at = '0000-00-00 00:00:00'");
                $total_auditdone = $totalq->num_rows() > 0 ? $totalq->row()->total_auditdone : 0;
                if($total_auditdone > 0 && $total_auditdone >= $value->window_submission_count):
                    // continue;//Remove checksheet from list // commented due to offset functionality #Vipin@23Mar2024
                endif;
            endif;
            
            $lastauditq = $this->db->query("SELECT created_at,fvf_main_audit_id,is_draft_save FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$value->fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 0,1");
            $lastaudit_data = $lastauditq->num_rows() > 0 ? $lastauditq->row() : "";
            $value->last_audited_date = $lastaudit_data->created_at ?? "";

            /*$value->fvf_section_id = "";
            if($value->is_section_wise_audit):
                $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"is_first"=>1));
                $value->fvf_section_id = $fvf_section_data->fvf_section_id ?? "";
            endif;*/

            /* @kiran@2-5-23, Check if the last audit of the form is a draft or not. If it is a draft audit, then pass the audit ID of the last audit. At the application end, the section list will always open with remaining sections marked as yellow and completed sections marked as green. */
            $value->fvf_main_audit_id = '';
            if($value->is_section_shift_audit == 1 && $value->is_section_wise_audit == 1 && $lastaudit_data->is_draft_save == 1):
                //@kiran@10042024#shifttimecheck  Get the shift time for the last audit
                if($value->is_section_shift_timecheck == 1){
                    $value->fvf_main_audit_id = "";
                    $currentTime = date('H:i:s');
                    $lastAuditTime = date('H:i:s',strtotime($lastaudit_data->created_at));
                    $auditShift = $this->getShiftTimeAudit($value->module_id,strtotime($lastaudit_data->created_at));
                    // Check if the current time falls within the shift time of the last audit
                    if($auditShift && ($currentTime >= $auditShift->start_time && $currentTime <= $auditShift->end_time)):
                        // Set the audit ID of the last audit , in app existing draft audit will be open on click of Checksheet
                        $value->fvf_main_audit_id = $lastaudit_data->fvf_main_audit_id ?? '';
                    endif;
                }else{
                    // Set the audit ID of the last audit , in app existing draft audit will be open on click of Checksheet
                    $value->fvf_main_audit_id = $lastaudit_data->fvf_main_audit_id ?? '';
                }
            endif;
            //end

            /*
            @kiran@4-5-23 
            -> If the form is marked for section-wise audit and the 'show section list' flag is disabled, then pass the 'fvf_section_id'.
            */
            $value->fvf_section_id = "";
            if($value->is_section_wise_audit == 1 && $value->is_section_show != 1){
                $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"user_id"=>$array_arg['user_id'],"fvf_main_audit_id"=>$value->fvf_main_audit_id ?? ""));
                $value->fvf_section_id = $sectionData->fvf_section_id ?? "";

                //@kiran@17102023 - If there is not any remaining section for user then consider form-audit as new audit and pass audit_id blank and section_id as first assigned section
                if(!$value->fvf_section_id && $value->fvf_main_audit_id):
                    $sectionData = $this->FormViaFormMainModel->nextSectionIdApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"user_id"=>$array_arg['user_id']));
                    $value->fvf_main_audit_id = "";
                    $value->fvf_section_id = $sectionData->fvf_section_id;
                endif;
            }

            // @Nilesh@01102026#UATStatus - keep workflow_approve_status so web and API can show the UAT badge

            $data[] = $value;
            
        endforeach;
        return $data;
    }

    //@mitesh@31072026#MyFormsNewUI - sort options for the web My Forms listing
    private function mainFormListOrderBy($sort)
    {
        switch ($sort) {
            case 'name_asc':
                return " ORDER BY fv.fvf_main_form_name ASC";
            case 'name_desc':
                return " ORDER BY fv.fvf_main_form_name DESC";
            case 'created_asc':
                return " ORDER BY fv.created_at ASC";
            default:
                return " ORDER BY fv.created_at DESC";
        }
    }

    /**
     * @mitesh@31072026#MyFormsNewUI
     * Counts for My Forms summary cards (Total / Live / Under UAT).
     * Uses the same visibility filters as getMainFormListApi.
     */
    public function getMainFormListCountsApi($array_arg)
    {
        $query = "SELECT
            SUM(CASE WHEN workflow_approve_status = 1 THEN 1 ELSE 0 END) AS live_count,
            SUM(CASE WHEN workflow_approve_status = 15 THEN 1 ELSE 0 END) AS uat_count,
            COUNT(*) AS total_count
            FROM $this->table_form_via_form_main_forms fv
            WHERE company_id = '".$array_arg['company_id']."'
            AND module_id = '".$array_arg['module_id']."'
            AND deleted_at = '0000-00-00 00:00:00'
            AND (fv.assigned_users IS NULL OR fv.assigned_users = '' OR FIND_IN_SET('".$array_arg['user_id']. "', fv.assigned_users))
            AND (is_schedule_audit_form IS NULL OR is_schedule_audit_form = 0)
            AND is_secondary = 0
            AND fv.is_closure_form = 0
            AND fv.fvf_main_form_status = 0
            AND fv.fvf_main_form_name != ''
            AND workflow_approve_status IN (1, 15)";

        if (!empty($array_arg['location_qrcode_id'])) {
            $form_list = $this->db->select('GROUP_CONCAT(form_id) as forms_id')->get_where('resource_assigned_modules', array('resource_id' => $array_arg['location_qrcode_id'], 'module_id' => $array_arg['module_id']))->row();
            if (!empty($form_list->forms_id)) {
                $query .= " AND fv.fvf_main_form_id IN (".$form_list->forms_id.")";
            }
        }

        if ($array_arg['filter_search'] !== NULL && $array_arg['filter_search'] !== '') {
            $query .= " AND fv.fvf_main_form_name like " . $this->sqlSearchLike($array_arg['filter_search']) . " ";
        }

        //@kiran@12102026 - Suzuki - Form form unique number is not empty then allow only access qrcode enabled forms to audit
        if(empty($array_arg['form_unique_number'])){
            $query .= " AND fv.is_fvfmain_only_access_qrcode = 0";
        }

        if (!empty($array_arg['form_unique_number'])) {
            $barconditions = $this->Sitefunction->fetchData("form_barcode_conditions", array("module_id" => $array_arg['module_id']));
            if (!$barconditions) {
                return $this->mainFormListCountsPayload(0, 0, 0);
            }
            $final_unique_number = "";
            foreach ($barconditions as $ctn) {
                $sub_res = substr($array_arg['form_unique_number'], $ctn->start, $ctn->end);
                $final_unique_number .= $sub_res;
            }
            $query .= " AND fv.form_unique_number LIKE '".$final_unique_number."'";
        }

        $row = $this->db->query($query)->row();
        return $this->mainFormListCountsPayload(
            $row->live_count ?? 0,
            $row->uat_count ?? 0,
            $row->total_count ?? 0
        );
    }

    /**
     * @mitesh@01102026#MyFormsFooterText
     * Footer copy is returned with the counts so web and app can change it without an app release.
     */
    private function mainFormListCountsPayload($liveCount, $uatCount, $totalCount)
    {
        return (object) array(
            'live_count' => (int) $liveCount,
            'uat_count' => (int) $uatCount,
            'total_count' => (int) $totalCount,
            'footer_title' => 'Awaiting UAT forms are being reviewed.',
            'footer_subtitle' => 'Your feedback and experience help improve the forms before final approval.',
        );
    }

     /*
    *   Description: To get list of secondary form mapped with main form  
    *   secondary_audit_status (1 => pending, 2 => completed, 3 =>disable)
    *   Created By: Vipin Mangla
    *   Created At: 08 May 2023
    */
    public function getSecondaryFormListApi($array_arg){

        $query = "SELECT fv.fvf_main_form_id,fv.fvf_main_form_name,fv.is_secondary,fv.is_section_wise_audit,fv.is_section_show,fv.is_section_shift_audit,fv.is_allow_multiple_audit,fv.is_lastsubmitdate_show,'".$array_arg['fvf_main_audit_id']."' as linked_mainaudit_id FROM $this->table_form_via_form_main_forms fv WHERE company_id = '".$array_arg['company_id']."' AND deleted_at = '0000-00-00 00:00:00' AND fv.linked_main_form = '".$array_arg['fvf_main_form_id']."' AND fv.is_secondary = 1 AND (fv.assigned_users IS NULL OR fv.assigned_users = '' OR FIND_IN_SET('".$array_arg['user_id']."', fv.assigned_users)) AND (is_schedule_audit_form IS NULL OR is_schedule_audit_form = 0) AND is_fvfmain_only_access_qrcode = 0";

        $query .=" ORDER BY fv.created_at DESC";
        $res = $this->db->query($query);
        $result = $res->result();
        $data = $result;
        foreach ($data as $key => $value) {
            $second_form_audit = $this->db->where(array('linked_mainaudit_id' => $array_arg['fvf_main_audit_id'] , 'is_secondary_audit' => 1, 'fvf_main_form_id' => $value->fvf_main_form_id, 'is_draft_save !=' => '1'))->order_by('fvf_main_audit_id','desc')->get('form_via_form_main_audits')->result();
            $total_audit = count($second_form_audit);
            $second_form_audit = $second_form_audit[0];
            if(empty($second_form_audit)){
                $value->secondary_audit_status = '1';
                $value->lastaudit_data = (object)array();
            }
            else
            {
                $auditeduser = $this->Sitefunction->getIdWiseData("users","user_id",$second_form_audit->user_id);
                
                $value->secondary_audit_status = '2';
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$second_form_audit->fvf_main_audit_id.".png";
                // $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';
                $value->lastaudit_data = (object)array(
                    'fvf_main_audit_id'=> $second_form_audit->fvf_main_audit_id,
                    'auditQRcode' => file_exists($auditqrpath) ? site_url().$auditqrpath : '',
                    'audited_by' => $auditeduser ? $auditeduser->firstname." ".$auditeduser->lastname : "",
                    'total_audit' => $total_audit,
                    'created_at' => $second_form_audit->created_at
                );
            }

            $formList[] = $value;

        }
        return $formList;
    }

    public function getMainFormDetailApi($fvf_main_form_id){
        $res = $this->db->query("SELECT fv.fvf_main_form_id,fv.fvf_main_form_name,fv.is_fvf_main_site,fv.is_fvf_main_plant,fv.is_fvf_main_area,fv.is_signature,fv.control_number,fv.fvf_main_type,fv.is_section_wise_audit,fv.module_id,fv.is_section_shift_audit,fv.is_section_show,fv.is_section_shift_timecheck,assigned_users FROM $this->table_form_via_form_main_forms fv WHERE fvf_main_form_id = '".$fvf_main_form_id."'");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    
    public function getMainFormFieldsListApi($array_arg){
        $this->db->select("*");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getMainFieldOptionsApi($fvf_main_field_id){
        $this->db->select("fvf_main_field_option_id,fvf_main_field_type,fvf_main_field_option_name,fvf_main_field_option_value,fvfmain_optionworkflow_users,is_notok_flag,fvf_main_field_option_image,is_option_remark_required,IFNULL(is_option_attachment_required,0) as is_option_attachment_required,enable_color_code_flag,is_color_flag,ifnull(is_process_termination,0) as is_process_termination"); //@mitesh@11082026#AttachmentAtOptionLevel - include option attachment flag for API/mobile consumers
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');//@kiran@02052025
        $res = $this->db->get($this->table_form_via_form_main_field_options);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getMainAuditListApi_23112022($array_arg)
    {
        $this->db->select('fa.user_id,fa.area_id,fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.approve_status,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,fa.approver_remark,fvf.fvf_form_main_question,fvf.is_display_resource,fvf.approver_users,fvf.fvf_form_main_image_question,fa.is_draft_save,fa.resource_id,fa.proxy_date,fa.audit_duration,fa.form_unique_number')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00');
            
        //This audit can view by auditor and sub form assigned users
        //$this->db->where("(FIND_IN_SET(".$array_arg['user_id'].",(SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_sub_forms WHERE fvf_main_form_id = fa.fvf_main_form_id)) OR fa.user_id = ".$array_arg['user_id'].")");

        if($array_arg['user_role'] && $array_arg['user_role'] == 5){
            $this->db->where("fvf.company_id",$array_arg['company_id']);
        }else{
            $this->db->where("(FIND_IN_SET(".$array_arg['user_id'].",(SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_sub_forms WHERE fvf_main_form_id = fa.fvf_main_form_id)) OR fa.user_id = ".$array_arg['user_id'].")");
        }

        if($array_arg['filter_search']){
            $this->db->where("(fvf.fvf_main_form_name LIKE " . $this->sqlSearchLike($array_arg['filter_search']) . " OR fa.form_unique_number = " . $this->db->escape((string) $array_arg['filter_search']) . ")", null, false);
            $this->db->where("fa.is_draft_save !=",1);
        }else{
            //$end_date = date("Y-m-d");
            //$start_date = date("Y-m-d",strtotime('-30 days'));
            //$this->db->where("(DATE(fa.created_at) BETWEEN '".$start_date."' AND '".$end_date."' )");
            //$this->db->limit(100);
        }

        //$this->db->group_by("fa.fvf_main_audit_id");
        $this->db->order_by("fa.created_at","desc");

        if(!$array_arg['filter_search']):
            $this->db->limit(100);
        endif;

        //$res = $this->db->get($this->table_form_via_form_main_audits);
        $res = $this->db->get();
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getMainAuditListApi04072033($array_arg)
    {
        $subq = $this->db->query("SELECT GROUP_CONCAT(DISTINCT assigned_users) as sub_users FROM `form_via_form_sub_forms` WHERE module_id = ".$array_arg['module_id']." AND deleted_at = '0000-00-00 00:00:00'");
        $sub_users = $subq->num_rows() > 0 ? $subq->row()->sub_users : "";

        $this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number');
        $this->db->from($this->table_form_via_form_main_audits);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("is_secondary_audit",0);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("nc_id",NULL);
        
        //condition commented : render the list while closing the alaram in activity as required 
        //$this->db->where("alarm_notification_id",0); 

        if($array_arg['user_role'] && $array_arg['user_role'] == 3){
            
            $sub_q = "(";
            
            /*@kiran@9-5-23 Show audits to audited by and main form users */
            $sub_q .= "( ( user_id = ".$array_arg['user_id']." OR FIND_IN_SET(".$array_arg['user_id'].",(SELECT assigned_users FROM form_via_form_main_forms WHERE fvf_main_form_id = form_via_form_main_audits.fvf_main_form_id ) ) ) )";
            /* end */

            if($sub_users):
                $sub_q .=" OR FIND_IN_SET('".$array_arg['user_id']."','".$sub_users."')";
            endif;

            /* @kiran@15-5-23 Show audit to secondary form users */
            $sub_q .= " OR ( FIND_IN_SET(".$array_arg['user_id'].",(SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_main_forms WHERE linked_main_form = form_via_form_main_audits.fvf_main_form_id AND is_secondary = 1 ) ) )";
            /* end*/
            
            $sub_q .=")";

            $this->db->where($sub_q);
        }
        if($array_arg['filter_search']){
            $this->db->where("(form_unique_number = " . $this->db->escape((string) $array_arg['filter_search']) . ")", null, false);
        }
        
        if($array_arg['activity_type'] == 1)://Audit
            $this->db->where("is_draft_save !=",1);
        endif;
        if($array_arg['activity_type'] == 2)://Draft
            $this->db->where("is_draft_save",1);
        endif;
        if($array_arg['activity_type'] == 3)://Advancedsearch
            $this->db->where("is_draft_save !=",1);
        endif;

        $this->db->order_by("created_at","desc");
        
        if($array_arg['offset'] !==''):
            $this->db->limit($array_arg['pagelimit'], $array_arg['offset']);
        else:
            if(!$array_arg['filter_search']):
                $this->db->limit(100);
            endif;
        endif;

        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    //New created by @kiran@04072023
    public function getMainAuditListApi($array_arg)
    {
        /*$subq = $this->db->query("SELECT GROUP_CONCAT(DISTINCT assigned_users) as sub_users FROM `form_via_form_sub_forms` WHERE module_id = ".$array_arg['module_id']." AND deleted_at = '0000-00-00 00:00:00'");
        $sub_users = $subq->num_rows() > 0 ? $subq->row()->sub_users : "";*/
        
        //@kiran@13072023 - pagination-web
        if(isset($array_arg['is_totalaudit']) && $array_arg['is_totalaudit']):
            $this->db->select("COUNT(fvf_main_audit_id) as total_audits");
        endif;
        // add f.fvf_form_main_question #vipin04Aug2023
        $this->db->select('a.user_id, a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at, a.approve_status, 
            (CASE WHEN a.approve_status = 0 THEN "Pending" WHEN a.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,
            a.approver_remark, a.is_draft_save, a.resource_id, a.sku_id, a.proxy_date, a.audit_duration, a.form_unique_number, f.fvf_main_form_name,f.fvf_form_main_question,f.is_checksheet_display_type,f.is_checksheet_question,f.checksheet_masking_name,a.linked_mainaudit_id,a.area_id,f.answer_prefix',false);
        $this->db->from($this->table_form_via_form_main_audits . ' a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->where("a.module_id", $array_arg['module_id']);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);

        $module_allaudit = [166,106,189,142];//@kiran@14-12-2023
        // Render the list while closing the alarm in activity as required
        // $this->db->where("a.alarm_notification_id", 0);
        if(!in_array($array_arg['company_id'],$module_allaudit)) { // for picl india #vipin@11Dec2023
            if ($array_arg['user_role'] && $array_arg['user_role'] == 3) {
                $sub_q = "(";
                $sub_q .= "a.user_id = " . $array_arg['user_id'] . "";
                /*@kiran@10062023 - commented
                if ($sub_users) {
                    $sub_q .= " OR FIND_IN_SET('" . $array_arg['user_id'] . "', '" . $sub_users . "')";
                }*/
                //@kiran@10062023
                $sub_q .= " OR (FIND_IN_SET(" . $array_arg['user_id'] . ", (SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_sub_forms WHERE fvf_main_form_id = a.fvf_main_form_id)))";
                if ($array_arg['activity_type'] == 2) {
                    $sub_q .= " OR (FIND_IN_SET(" . $array_arg['user_id'] . ", (SELECT GROUP_CONCAT(fvf_section_users) FROM form_via_form_main_sections WHERE fvf_main_form_id = a.fvf_main_form_id)) AND f.is_section_wise_audit = 1)";  
                } // for show audits to mormal user in case of is_section_wise_audit enable  #vipin@18Apr2024
                $sub_q .= " OR (FIND_IN_SET(" . $array_arg['user_id'] . ", (SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_main_forms WHERE linked_main_form = a.fvf_main_form_id AND is_secondary = 1))))";
                $this->db->where($sub_q);
            }
        }
        
        if ($array_arg['filter_search']) {
            $this->db->where("(a.form_unique_number = " . $this->db->escape((string) $array_arg['filter_search']) . " OR ( is_checksheet_display_type = 1 AND f.fvf_main_form_name LIKE " . $this->sqlSearchLike($array_arg['filter_search']) . ") OR a.fvf_main_audit_id = " . $this->db->escape((string) $array_arg['filter_search']) . " OR (is_checksheet_display_type = 2 AND checksheet_masking_name like " . $this->sqlSearchLike($array_arg['filter_search']) . ") OR (is_checksheet_display_type = 3 AND ((select answer from form_via_form_main_audit_answers where fvf_main_field_id = f.is_checksheet_question AND fvf_main_audit_id = a.fvf_main_audit_id) like " . $this->sqlSearchLike($array_arg['filter_search']) . ")))",'',false);
        }

        if ($array_arg['activity_type'] == 1) { // Audit
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);//@kiran@15122023
        }

        if ($array_arg['activity_type'] == 2) { // Draft
            $this->db->where("a.is_draft_save", 1);

            //@kiran@27072023 - My Drafts should be visible to user itself only not to others users
            $this->db->where("(a.user_id = ".$array_arg['user_id']." OR f.is_section_wise_audit = 1)");
        }

        if ($array_arg['activity_type'] == 3) { // Advanced search
            $this->db->where("a.is_draft_save !=", 1);
            $this->db->where("a.is_secondary_audit", 0);//@kiran@15122023
        }

        $this->db->order_by("a.created_at", "desc");
        
        if ($array_arg['offset'] !== '' && !isset($array_arg['is_totalaudit'])) {
            $this->db->limit($array_arg['pagelimit'], $array_arg['offset']);
        }

        $res = $this->db->get();

        if (!$res->num_rows() > 0) {
            return array();
        }
        
        //@kiran@13072023- pagination-web
        if(isset($array_arg['is_totalaudit']) && $array_arg['is_totalaudit'] == 1):
            return $res->row()->total_audits;
        endif;
        
        $data = $res->result();
        return $data;
    }

    /*  Get list of audit of seondary form linked with main form audit id.
    *   
    *   Created By: Vipin Mangla
    *   Created At: 08 May 2023
    */
    public function getSecondaryAuditListApi($array_arg)
    {
        // $subq = $this->db->query("SELECT GROUP_CONCAT(DISTINCT assigned_users) as sub_users FROM `form_via_form_sub_forms` WHERE module_id = ".$array_arg['module_id']." AND deleted_at = '0000-00-00 00:00:00'");
        // $sub_users = $subq->num_rows() > 0 ? $subq->row()->sub_users : "";
        $form_data = $this->db->get_where($this->table_form_via_form_main_forms,array('fvf_main_form_id' => $array_arg['fvf_main_form_id']))->row();
        $this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number');
        $this->db->from($this->table_form_via_form_main_audits);
        // $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("is_secondary_audit",1);
        $this->db->where("linked_mainaudit_id",$array_arg['linked_mainaudit_id']);
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("nc_id",NULL);
        $this->db->order_by("created_at","desc");

        $res = $this->db->get();
        $data = $res->result();
        // print_r($data);
        // exit;
        $audit_list = array();
        foreach ($data as $audit) {
            $audit1 = (object) array();
            $audit1->fvf_main_audit_id = $audit->fvf_main_audit_id;  
            $audit1->fvf_main_form_id = $array_arg['fvf_main_form_id'];  
            $audit1->form_name = $form_data->fvf_main_form_name;  
            $userdata = $this->User->getUserdataFromId($audit->user_id);
            $audit1->audited_by = $userdata ? $userdata->name : "";      
            $audit1->created_at = $audit->created_at;
            $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$audit->fvf_main_audit_id.".png";
            $audit1->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';  
            $audit_list[] =  $audit1;
        }

        return $audit_list;

    }
    
    public function getMainAuditDetailApi($array_arg)
    {
        $this->db->select("fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,answer,answer_image,is_nc_marked,nc_remark,answer_remark");
        $res = $this->db->get_where($this->table_form_via_form_main_audit_answers, $array_arg);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /* end api*/

    public function getMainAuditDetailWeb($fvf_main_audit_id)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.user_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.approve_status,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,fa.approver_remark,fvf.module_id')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.fvf_main_audit_id",$fvf_main_audit_id);
        $res = $this->db->get($this->table_form_via_form_main_audits);
        
        if ($res->num_rows() > 0){
            $data =  $res->row();
            $userdata = $this->User->getUserdataFromId($data->user_id);
            $data->audited_by = $userdata ? $userdata->name : "";
            return $data;
        }else{
            return array();
        }
    }

    public function formviaformMainQuestionTags($array_arg){
        $this->db->select("global_tag_id,global_tag_name");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("global_tag_type",'question');
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        if(isset($array_arg['id']) && $array_arg['id']){
            //$this->db->where("global_tag_id NOT IN (SELECT global_tag_id FROM form_via_form_main_fields WHERE fvf_main_field_id != ".$array_arg['id']." AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_form_id = ".$array_arg['fvf_main_form_id'].")");
        }else{
            //$this->db->where("global_tag_id NOT IN (SELECT global_tag_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id'].")");
        }
        $res = $this->db->get("global_tags");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }


    //@uditprajapati@20022025 module vise tag should come#
    public function formviaformMainQuestionTagsBymodule($array_arg){
        
        if(!$array_arg['module_id']){ //condition added by @mitesh@19072024
            return [];
        }
        $this->db->select("global_tag_id,global_tag_name");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("global_tag_type",'question');
        $this->db->where("FIND_IN_SET({$array_arg['module_id']}, module_id)", null, false);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        if(isset($array_arg['id']) && $array_arg['id']){
            //$this->db->where("global_tag_id NOT IN (SELECT global_tag_id FROM form_via_form_main_fields WHERE fvf_main_field_id != ".$array_arg['id']." AND deleted_at = '0000-00-00 00:00:00' AND fvf_main_form_id = ".$array_arg['fvf_main_form_id'].")");
        }else{
            //$this->db->where("global_tag_id NOT IN (SELECT global_tag_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id'].")");
        }
        $res = $this->db->get("global_tags");

        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function sendNotificationToAssignUsers($array_arg)
    {
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg->fvf_main_form_id);
        if(!$mainformdata){
            return;
        }

        $users_q = $this->db->query("SELECT user_id,email,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,is_email_notification,is_push_notification FROM users WHERE user_id IN (".$array_arg->assignedUsers.")");
        
        if($users_q->num_rows() > 0){
            
            $usersdata = $users_q->result();

            foreach ($usersdata as $keyA => $value_u) {
                
                if($value_u->is_push_notification == 1){
                    
                    $subject_noti = "Form via form : remainder task assigned";
                    $message_noti = $array_arg->name." assigned a task to you for ".$mainformdata->fvf_main_form_name;

                    $notification_parameters = json_encode(array("fvf_main_form_id"=>$array_arg->fvf_main_form_id,"fvf_main_audit_id"=>$array_arg->fvf_main_audit_id,"module_id"=>$array_arg->module_id));

                    $array_noti = (object) array("sender_id"=>$array_arg->user_id,"receiver_id"=>$value_u->user_id,"subject"=>$subject_noti,"message"=>$message_noti,"device_iphone"=>$value_u->device_iphone,"device_android"=>$value_u->device_android,"type"=>"nc_raised","module_id"=>$array_arg->module_id,"notification_parameters"=>$notification_parameters); 

                    $data_parameters = array("type"=>"nc_raised", "module_id"=>$array_arg->module_id, "fvf_main_form_id"=>$array_arg->fvf_main_form_id,"fvf_main_audit_id"=>$array_arg->fvf_main_audit_id );
                    $this->NotificationModel->sendNotificationToFVFsubFormUsers($array_noti,$data_parameters);
                }

                //used
                /*if($value_u->email && $value_u->is_email_notification == 1){
                    $subject = "Form via form : remainder task assigned";
                    $message = "";
                    $message .="<p>Dear ".$value_u->name."</p>";
                    $message .= "<p>".$array_arg->name." has just assigned a task to you for ".$mainformdata->fvf_main_form_name."</p>";
                    $message .="<p>Form name : ".$mainformdata->fvf_main_form_name."</p>";

                    $closurelink = site_url()."admin/web/formviaform/main/auditedform/detail/".$array_arg->fvf_main_audit_id."?mid=".$array_arg->module_id;
                        
                    $message .="<p>Task Closure Link : <a href=".$closurelink.">".$closurelink."</a></p>";

                    $email = $value_u->email;
                    $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                }*/

            }
        }
    }

    public function sendNotificationToInformAssignedUsers($array_arg)
    {
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg->fvf_main_form_id);
        if(!$mainformdata){
            return;
        }

        $users_q = $this->db->query("SELECT user_id,email,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,is_email_notification,is_push_notification,company_id FROM users WHERE user_id IN (".$array_arg->assignedUsers.")");
        
        if($users_q->num_rows() > 0){

            $usersdata = $users_q->result();

            foreach ($usersdata as $keyA => $value_u) {
                
                if($value_u->is_push_notification == 1){
                    $subject_noti = "Form via form : task completion";
                    $message_noti = "NC raised by you for ".$mainformdata->fvf_main_form_name." has been Completed by ".$array_arg->name;
                    $array_noti = (object) array("sender_id"=>$array_arg->user_id,"receiver_id"=>$value_u->user_id,"subject"=>$subject_noti,"message"=>$message_noti,"device_iphone"=>$value_u->device_iphone,"device_android"=>$value_u->device_android,"type"=>"nc_closed","module_id"=>$array_arg->module_id);
                    $this->NotificationModel->sendNotificationToFVFsubFormUsers($array_noti);
                }

                if($value_u->email && $value_u->is_email_notification == 1){
                    $subject = "Form via form : task completion";
                    $message = "";
                    $message .="<p>Dear ".$value_u->name."</p>";
                    $message .= "<p> NC raised by you for ".$mainformdata->fvf_main_form_name." has been Completed by ".$array_arg->name."</p>";
                    $message .="<p>Form name : ".$mainformdata->fvf_main_form_name."</p>";
                    $email = $value_u->email;
                    //$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                    $res = $this->EmailModel->newSendEmail($email,$subject,$message);  
                    if($res):
                        $arg_lg = array("company_id"=>$value_u->company_id,"module_id"=>$mainformdata->module_id,"email_id"=>$value_u->email,"type"=>"nc_closed","success_flag"=>1);
                        $this->EmailModel->storeEmailLog($arg_lg);
                    endif;
                }

            }
        }
    }

    public function sendMainNotificationToSubFormUsers($array_arg)
    {
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg->fvf_main_form_id);
        
        $subforms_q = $this->db->query("SELECT fvf_sub_form_name,fvf_sub_form_id,assigned_users,module_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$array_arg->fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00'");

        if($subforms_q->num_rows() > 0){

            $subforms = $subforms_q->result();

            foreach ($subforms as $key => $value) {

                $assigned_users = $value->assigned_users;

                if($assigned_users){

                    $users_q = $this->db->query("SELECT user_id,email,CONCAT(firstname,' ',lastname) as name,device_iphone,device_android,is_email_notification,is_push_notification FROM users WHERE user_id IN (".$assigned_users.")");

                    if($users_q->num_rows() > 0){

                        $usersdata = $users_q->result();

                        foreach ($usersdata as $keyA => $value_u) {
                            
                            //Mail Notification
                            
                            $subject = $mainformdata->fvf_main_form_name." submitted by ".$array_arg->name;
                            
                            $message = "";
                            $message .="<p>Dear ".$value_u->name."</p>";
                            $message .= "<p>".$array_arg->name." has just submitted ".$mainformdata->fvf_main_form_name.". Please check Activity tab to check and submit ".$value->fvf_sub_form_name." form.</p>";
                            
                            if($value_u->is_email_notification == 1){
                                $email = $value_u->email;
                                //$res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                            }
                            
                            if($value_u->is_push_notification == 1){
                                // Send Notification
                                $subject_noti = "Form via form : remainder to submit sub form";
                                $message_noti = $array_arg->name." has just submitted ".$mainformdata->fvf_main_form_name.". Please check Activity tab to check and submit ".$value->fvf_sub_form_name." form.";

                                $notification_parameters = json_encode(array("fvf_main_audit_id"=>$array_arg->fvf_main_audit_id,"fvf_main_form_id"=>$array_arg->fvf_main_form_id,"module_id"=>$array_arg->module_id));

                                $array_noti = (object) array("sender_id"=>$array_arg->user_id,"receiver_id"=>$value_u->user_id,"subject"=>$subject_noti,"message"=>$message_noti,"device_iphone"=>$value_u->device_iphone,"device_android"=>$value_u->device_android,"type"=>"subform_assignment","module_id"=>$value->module_id,"notification_parameters"=>$notification_parameters);
                                $this->NotificationModel->sendNotificationToFVFsubFormUsers($array_noti);
                            }

                        }
                    }
                }
            }
        }
    }

    public function getMyApprovalsMainAuditApi($array_arg)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,"" as audited_by,fa.approve_status,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,fa.approver_remark')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00');
            
        $this->db->where("FIND_IN_SET('".$array_arg['user_id']."',fvf.approver_users) !=", 0);

        $this->db->group_by("fa.fvf_main_audit_id");
        $this->db->order_by("fa.created_at","desc");
        
        $res = $this->db->get($this->table_form_via_form_main_audits);
                
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function getAnsOptionId($array_arg){
        $field_answer = explode(',',$array_arg['field_answer']);
        if(!$field_answer){ return ""; }
        $this->db->select("GROUP_CONCAT(fvf_main_field_option_id) as optionids,report_usersids,fvf_main_field_option_value");
        $this->db->where("fvf_main_field_id",$array_arg['fvf_main_field_id']);
        $this->db->where_in("fvf_main_field_option_name",$field_answer);
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getDataFromQuestionName($fvf_main_form_id,$question_name)
    {
        $this->db->select("fvf_main_form_id,fvf_main_field_id,fvf_main_field_type,fvf_main_field_name,is_nc_flag,is_answer_image,is_answer_remark,scoring_min_range,scoring_max_range,scoring_step_range,question_resources,question_material,question_user");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_main_field_name",$question_name);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getUserListFormViaForm($array_arg)
    {
        
        $res = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,user_type FROM users where company_id = '".$array_arg['company_id']."' AND (FIND_IN_SET('".$array_arg['module_id']."', user_modules) OR user_modules = '') AND (user_role > 2 AND user_role !=4) AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }
    
    public function checkIsResourceQuestion($fvf_main_form_id,$id=null){
        $this->db->select("fvf_main_field_id");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        if($id){
            $this->db->where("fvf_main_field_id !=",$id);
        }
        $this->db->where("fvf_main_field_type","Resource");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return 1;
        }else{
            return 0;
        } 
    }

    public function getResourceListFvmApi($array_arg){
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->select("location_id as fvf_main_field_option_id,location_name as fvf_main_field_option_name,'Resource' as fvf_main_field_type");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where('location_status', 1);
        if($mainformdata && $mainformdata->fvfmain_resources){
            $fvfmain_resources = explode(',', $mainformdata->fvfmain_resources);
            $this->db->where_in("location_id",$fvfmain_resources);
        }
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    public function getResourceIdFromName($array_arg){
        $this->db->select("location_id,location_name");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("location_name",$array_arg['location_name']);
        $res = $this->db->get("locations");
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }

    /*New api audit detail - 22-12-2020 */
    public function getMainAuditDetailNewApi($array_arg)
    {
        $this->db->select("fvf_main_ans_id,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,answer,answer_image,answer_remark,fvf_section_id,fvf_section_name,task_responsibility_id,workflow_userids,user_id,answer_number_value,is_hide_question,is_value,task_status,is_nc_marked,is_na,fvf_main_field_option_id,created_at");
        $this->db->where('fvf_main_audit_id',$array_arg['fvf_main_audit_id']);
        if($array_arg['is_QRscan']){
            $this->db->where("fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE is_displayIn_QR = 1)");
        }
        if($array_arg['fvf_section_id']){
            $this->db->where("fvf_section_id",$array_arg['fvf_section_id']); 
        }
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getTaskListApi($array_arg)
    {
        $this->db->select("mfa.fvf_main_field_id as question_id,mfa.fvf_main_field_name as question_name,mfa.answer,mfa.fvf_main_ans_id,mfa.task_responsibility_id,mfa.task_target_date,mfa.task_status,mfa.task_completion_date,mfa.task_remark,mfa.nc_remark,mfa.is_nc_marked,mfa.answer_remark,mfa.task_responsibility_id,CASE WHEN mfa.task_status = 0 THEN 'Pending' WHEN mfa.task_status = 1 THEN 'Pending' WHEN mfa.task_status = 2 THEN 'Completed' WHEN mfa.task_status = 3 THEN 'Hold' ELSE '' END as task_status_name,CASE WHEN mfa.task_target_date = '0000-00-00' THEN '' ELSE mfa.task_target_date END as task_target_date,CASE WHEN mfa.task_completion_date = '0000-00-00' THEN '' ELSE mfa.task_completion_date END as task_completion_date,mfa.workflow_type,mfa.workflow_userids,mfa.task_completion_image,mfa.task_completion_at,mfa.answer_remark,mfa.fvf_section_name,mfa.is_nc_hold,mfa.answer_image,mfa.workflow_ncform_id");
        $this->db->from($this->table_form_via_form_main_audit_answers." mfa");
        $this->db->where("mfa.fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("mfa.is_nc_marked",1);
        if(isset($array_arg['user_id']) && $array_arg['user_id']){
            $this->db->where("mfa.task_responsibility_id",$array_arg['user_id']);
        }
        if(isset($array_arg['is_QRscan']) && $array_arg['is_QRscan']){
            $this->db->where("mfa.fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE is_displayIn_QR = 1)");
        }
        if(isset($array_arg['fvf_section_id']) && $array_arg['fvf_section_id']){
            $this->db->where("mfa.fvf_section_id",$array_arg['fvf_section_id']);
        }
        $this->db->group_by("mfa.fvf_main_ans_id");
        $this->db->order_by("mfa.created_at","asc");
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkIsNCAudit($fvf_main_audit_id,$is_QRscan=null)
    {
        $this->db->select("fvf_main_ans_id");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("is_nc_marked",1);
        if($is_QRscan){
            $this->db->where("fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE is_displayIn_QR = 1)");
        }
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return 1;
        }else{
            return 0;
        } 
    }

    public function checkIsApproveTab($arg){
        /*if($arg['user_type'] != 'Approver'){
            return 0;
        }
        $check_area = $this->db->query("SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."' AND area_id = '".$arg['area_id']."'");
        if($check_area->num_rows() > 0){
            return 1;
        }
        $approver_users = $arg['approver_users'] ? array_filter(explode(',',$arg['approver_users'])) : '';
        if($approver_users && in_array($approver_users,$arg['user_id'])) {
            return 1;
        }
        return 0;*/
        /*$approve_stage_check = "";
        if(!$arg['is_stage1_completed']){
            $approve_stage_check = " AND approval_sequence IS NULL";
        }*/

        // if($arg['user_type'] != 'Approver'){
        //     return 0;
        // }
        // //added kiran 30-1-23
        // if(!$arg['is_stage1_completed'] || $arg['area_id'] == 0){
        //     $approver_users = $arg['approver_users'] ? array_filter(explode(',',$arg['approver_users'])) : '';
        //     if($approver_users && in_array($arg['user_id'],$approver_users)) {
        //         return 1;
        //     }
        // }

        // $approve_stage_check = "AND approval_sequence IS NOT NULL";
        // if(!$arg['is_stage1_completed']){
        //     $approve_stage_check = " AND approval_sequence IS NULL";
        // }
        // $check_area = $this->db->query("SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."' AND area_id = '".$arg['area_id']."' ".$approve_stage_check."");
        // if($check_area->num_rows() > 0){
        //     return 1;
        // }
        
        // return 0;

        /*
        @kiran@24-04
        Form via form approval flow:
        -> Area-level flow (based on the selected audit infrastructure area_id, show approval only to users mapped with that area_id).
        -> Form-level flow (list based on users existing in form approver_users).
        */
    
        //If the area has been selected for audits, then the first priority for approval should be assigned to the area's designated approver.

        if($arg['user_type'] != 'Approver'){
            return 0;
        }
        
        if($arg['area_id'] !=0){
            $check_area = $this->db->query("SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."' AND area_id = '".$arg['area_id']."'");
            // echo $this->db->last_query();
            if($check_area->num_rows() > 0){
                return 1;
            }else{
                return 0;
            }
        }
        // echo "<pre>";print_r($arg);
        //else
        $approver_users = $arg['approver_users'] && is_string($arg['approver_users']) ? array_filter(explode(',',$arg['approver_users'])) : [];
        if($approver_users && in_array($arg['user_id'],$approver_users)) {
            return 1;
        }
        return 0;
    }

    public function checkTaskStatus($fvf_main_audit_id){
        $res = $this->db->query("SELECT task_status FROM `form_via_form_main_audit_answers` WHERE fvf_main_audit_id = ".$fvf_main_audit_id." AND is_nc_marked = 1 GROUP BY task_status");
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
            return "Completed"; // 09012022 this parameter is blank before this date
        }
    }

    /* answer types */

    public function getQuestionResourceList($array_arg){
        $this->db->select("location_id as fvf_main_field_option_id,location_name as fvf_main_field_option_name,'Resource' as fvf_main_field_type");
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
        $this->db->select("materialsubsku_id as fvf_main_field_option_id,material_sub_sku as fvf_main_field_option_name,'Material' as fvf_main_field_type");
        $this->db->where_in("materialsubsku_id",explode(',', $array_arg['question_material']));
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("material_subSku");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

     //#skuType #vipin@27Mar2024
    public function getQuestionSKUList($array_arg){
        $this->db->select("materialtype_id as fvf_main_field_option_id,material_type as fvf_main_field_option_name,'sku' as fvf_main_field_type,COALESCE(NULLIF(min_weight, ''), 0) as min,COALESCE(NULLIF(max_weight, ''), 0) as max");
        $this->db->where_in("materialtype_id",explode(',', $array_arg['question_sku']));
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("material_types");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    public function getQuestionUserList($array_arg){
        
        $this->db->select("user_id as fvf_main_field_option_id,CONCAT(firstname,' ',lastname) as fvf_main_field_option_name,'User' as fvf_main_field_type");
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
    // get list of shift within module #vipin@16Jan2024
    public function getQuestionShiftList($array_arg){
        
        $this->db->select("shift_id as fvf_main_field_option_id,shift_name as fvf_main_field_option_name,'Shift' as fvf_main_field_type");
        $this->db->where(array('deleted_at'=>'0000-00-00 00:00:00','module_id'=>$array_arg['module_id']));
        $res = $this->db->get("tbl_shift");
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }
    public function getFvFAnswerColor($fvf_main_audit_id){
        $res = $this->db->query("SELECT fvf_main_field_option_color FROM form_via_form_main_field_options qa JOIN form_via_form_main_audit_answers ca ON ca.fvf_main_field_option_id = qa.fvf_main_field_option_id WHERE ca.fvf_main_audit_id = ".$fvf_main_audit_id." AND fvf_main_field_option_color IS NOT NULL AND fvf_main_field_option_color !=''");
        if ($res->num_rows() > 0){
            return $res->row()->fvf_main_field_option_color;
        }else{
            return "";
        }
    }

    /* Option Question Hide */
    public function getOptionQuestionList($question_id)
    {
        $this->db->select('qa.*,op.fvf_main_field_option_name as option_name');
        $this->db->from("form_via_form_main_fields_opt_questions qa");
        $this->db->join("form_via_form_main_field_options op","op.fvf_main_field_option_id = qa.option_id");
        $this->db->where("qa.question_id", $question_id);
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("qa.opt_question_id");
        $res = $this->db->get("form_via_form_main_fields_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }

    // @mitesh@02072025#HiddenQuestionDrillDown 
    public function getOptionDrilldownQuestionList($question_id)
    {
        $this->db->select('qa.*,op.ans_opt_question_name as option_name');
        $this->db->from("form_via_form_main_fields_opt_questions qa");
        $this->db->join("form_via_form_main_fields_opt_question_options op","op.ans_opt_question_id = qa.rel_option_id");
        $this->db->where("qa.rel_opt_question_id", $question_id);
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("qa.opt_question_id");
        $res = $this->db->get();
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
        $this->db->where("deleted_at",'0000-00-00 00:00:00');//@mitesh@14072025#BugDeleteHiddenOptions - To removed deleted options
        $res_login = $this->db->get("form_via_form_main_fields_opt_question_options");
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }
    public function getFvFOptionAuditListApi($fvf_main_ans_id,$option_id=null){
        $this->db->select("*");
        $this->db->where("fvf_main_ans_id", $fvf_main_ans_id);
        //@kiran@27072023
        //changes  option_id IN (".$option_id.") from  option_id = ".$option_id." #vipin@25Nov2023
        if($option_id):
            $this->db->where("opt_question_id IN (SELECT opt_question_id FROM form_via_form_main_fields_opt_questions WHERE option_id IN (".$option_id."))");
        endif;
        $res = $this->db->get("form_via_form_main_opt_quest_audits");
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
        $res = $this->db->get("form_via_form_main_fields_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFvfOptionQuestionOptionsApi($question_id){
        $this->db->where("opt_question_id", $question_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");//@mitesh@14072025#BugDeleteHiddenOptions - To removed deleted options
        $res = $this->db->get("form_via_form_main_fields_opt_question_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* end*/

    public function generateQRCodeMainForm($qrdata){ 
        $codeContents = json_encode($qrdata);
        $imagedir = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/qrcodes/";
        $image_name = "qrcodemain_".$qrdata['fvf_main_form_id'].".png";
        $data['codeContents'] = $codeContents;
        $data['image_name'] = $image_name;
        $data['imagedir'] = $imagedir;
        $image_name = $this->Sitefunction->generateQRcode($data);
        return $image_name;
    }
    
    public function getfvfMainImageQuestionImage($question_id,$audit_id){
        $this->db->select("answer_image,fvf_main_ans_id");
        $this->db->where("fvf_main_audit_id",$audit_id);
        $this->db->where("fvf_main_field_id",$question_id);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    /* --------------------- Question create section wise Start -------------*/

    public function fvfMaiFormSectionList($fvf_main_form_id){
        $this->db->select("*,fvf_section_id as section_id,fvf_section_name as section_name");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$fvf_main_form_id.")");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_sections");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function mainformSections($fvf_main_form_id,$fvf_section_id=null){
        //add is_repeat_label #vipin@15Apr2023
        //add fvf_section_users #vipin@27Apr2023
        $this->db->select("fvf_section_id,fvf_section_id as section_id,fvf_section_name,fvf_section_name as section_name,is_repeat_section,is_repeat_label,is_hide_section,order_sequence,fvf_main_form_id,openurl_qr_code,open_url_status,nc_form_open_url,fvf_section_users,universal_tag_id");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($fvf_section_id){
            $this->db->where("fvf_section_id",$fvf_section_id);
            // $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$fvf_main_form_id.")");
        }
        $this->db->order_by("fvf_section_id","asc");
        $res = $this->db->get("form_via_form_main_sections");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    //@mitesh@24072026#sub_sectionExcelExport - Same section set as mainformSections, but include hierarchy fields and keep main → child order when sub-sections exist
    public function mainformSectionsForExcelExport($fvf_main_form_id)
    {
        $this->db->select("fvf_section_id,fvf_section_id as section_id,fvf_section_name,fvf_section_name as section_name,is_repeat_section,is_repeat_label,is_hide_section,order_sequence,fvf_main_form_id,openurl_qr_code,open_url_status,nc_form_open_url,fvf_section_users,universal_tag_id,parent_section_id,is_sub_section");
        $this->db->where("fvf_main_form_id", (int) $fvf_main_form_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->order_by("fvf_section_id", "asc");
        $res = $this->db->get("form_via_form_main_sections");
        $sections = $res->num_rows() > 0 ? $res->result() : array();
        if (empty($sections)) {
            return array();
        }

        $hasSubSection = false;
        foreach ($sections as $section) {
            if (!empty($section->parent_section_id) || !empty($section->is_sub_section)) {
                $hasSubSection = true;
                break;
            }
        }
        //@mitesh@24072026#sub_sectionExcelExport - Main-only forms keep original fvf_section_id order (unchanged export behaviour)
        if (!$hasSubSection) {
            return $sections;
        }

        $sectionNameById = array();
        $mainSections = array();
        $childrenByParent = array();
        foreach ($sections as $section) {
            $sectionNameById[(int) $section->fvf_section_id] = $section->fvf_section_name;
            $parentId = !empty($section->parent_section_id) ? (int) $section->parent_section_id : 0;
            if ($parentId > 0 || !empty($section->is_sub_section)) {
                $childrenByParent[$parentId][] = $section;
            } else {
                $mainSections[] = $section;
            }
        }

        usort($mainSections, function ($a, $b) {
            $orderA = (!empty($a->order_sequence) && (int) $a->order_sequence > 0) ? (int) $a->order_sequence : (int) $a->fvf_section_id;
            $orderB = (!empty($b->order_sequence) && (int) $b->order_sequence > 0) ? (int) $b->order_sequence : (int) $b->fvf_section_id;
            return $orderA <=> $orderB;
        });

        $ordered = array();
        $nestedChildIds = array();
        foreach ($mainSections as $mainSection) {
            $mainSection->parent_section_name = '';
            $ordered[] = $mainSection;
            $mainId = (int) $mainSection->fvf_section_id;
            if (empty($childrenByParent[$mainId])) {
                continue;
            }
            $children = $childrenByParent[$mainId];
            usort($children, function ($a, $b) {
                $orderA = (!empty($a->order_sequence) && (int) $a->order_sequence > 0) ? (int) $a->order_sequence : (int) $a->fvf_section_id;
                $orderB = (!empty($b->order_sequence) && (int) $b->order_sequence > 0) ? (int) $b->order_sequence : (int) $b->fvf_section_id;
                return $orderA <=> $orderB;
            });
            foreach ($children as $child) {
                $child->parent_section_name = $sectionNameById[$mainId] ?? '';
                $ordered[] = $child;
                $nestedChildIds[(int) $child->fvf_section_id] = true;
            }
        }

        //@mitesh@24072026#sub_sectionExcelExport - Orphan sub-sections (missing parent in result) still export after mains
        foreach ($sections as $section) {
            $sectionId = (int) $section->fvf_section_id;
            $parentId = !empty($section->parent_section_id) ? (int) $section->parent_section_id : 0;
            if (($parentId > 0 || !empty($section->is_sub_section)) && empty($nestedChildIds[$sectionId])) {
                $section->parent_section_name = $parentId > 0 ? ($sectionNameById[$parentId] ?? '') : '';
                $ordered[] = $section;
            }
        }

        return $ordered;
    }

    //@gunjan@10072024 - function created for Adding setting option at section secreen 
    //@mitesh@06072026#sub_section - Extended with optional parent filter, sub-section count, and main-section-only list when feature enabled
    public function mainformSections1($fvf_main_form_id, $parent_section_id = null, $include_sub_section_count = false, $exclude_sub_sections = false){
        //add is_repeat_label #vipin@15Apr2023
        //add fvf_section_users #vipin@27Apr2023
        $this->db->select("s.fvf_section_id,s.fvf_section_id as section_id,s.fvf_section_name,s.fvf_section_name as section_name,s.is_repeat_section,s.is_repeat_label,s.is_hide_section,s.order_sequence,s.fvf_main_form_id,s.openurl_qr_code,s.open_url_status,s.nc_form_open_url,s.fvf_section_users,s.section_image");// @mitesh@23042025#SaveSectionImageNew - section_image added in select
        //@mitesh@06072026#sub_section - Count child sub-sections per main section for row navigation (only when enable_sub_section=1 on main list)
        if ($include_sub_section_count) {
            $this->db->select("(SELECT COUNT(*) FROM form_via_form_main_sections ss WHERE ss.parent_section_id = s.fvf_section_id AND ss.deleted_at = '0000-00-00 00:00:00') AS sub_section_count", false);
            //@mitesh@06072026#sub_section - Question count per main section for first sub-section move confirmation on Add Sub Section
            $this->db->select("(SELECT COUNT(*) FROM form_via_form_main_fields fq WHERE fq.fvf_section_id = s.fvf_section_id AND fq.fvf_main_form_id = s.fvf_main_form_id AND fq.deleted_at = '0000-00-00 00:00:00') AS question_count", false);
        }
        $this->db->from('form_via_form_main_sections as s');
        $this->db->join('form_via_form_main_sections as s2','s.fvf_section_id = s2.fvf_section_id');
        $this->db->where("s.fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("s.deleted_at","0000-00-00 00:00:00");
        //@mitesh@06072026#sub_section - Sub-section context: list children of parent; main list with feature on: exclude sub-section rows
        if ($parent_section_id !== null && $parent_section_id !== '') {
            $this->db->where('s.parent_section_id', (int) $parent_section_id);
        } elseif ($exclude_sub_sections) {
            $this->db->group_start();
            $this->db->where('s.parent_section_id IS NULL', null, false);
            $this->db->or_where('s.parent_section_id', 0);
            $this->db->group_end();
        }
        
        //$this->db->order_by("s.fvf_section_id","asc");//@kiran@07072025 - line commented
        $this->db->order_by("CASE WHEN (s.order_sequence = 0 OR s.order_sequence IS NULL) THEN s.fvf_section_id ELSE s.order_sequence END", "ASC");//@kiran@07072025 - 389826 - Improvement - Same question preview to be displayed in question creation as selected in change preview

        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    //@end

    //@mitesh@06072026#sub_section - Count helpers for first sub-section question-move confirmation and store validation
    public function countSubSectionsByParent($fvf_main_form_id, $parent_section_id)
    {
        $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
        $this->db->where('parent_section_id', (int) $parent_section_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        return (int) $this->db->count_all_results('form_via_form_main_sections');
    }

    public function countQuestionsBySection($fvf_main_form_id, $fvf_section_id)
    {
        $this->db->where('fvf_main_form_id', (int) $fvf_main_form_id);
        $this->db->where('fvf_section_id', (int) $fvf_section_id);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        return (int) $this->db->count_all_results($this->table_form_via_form_main_fields);
    }

    public function fvfQuestionListSectionWise($fvf_main_form_id,$section_id){
        $this->db->select("*,fvf_section_id as section_id,fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_field_type as answer_type,is_targetdate_required,is_na,is_countermeasure_required,is_option_shuffle,is_submit_onselect,is_nc_hold,is_improvement,is_rnc,is_task_completion_image_required,is_dynamic_completion_date,is_nc_label_first,is_nc_label_second,is_nc_label_third,is_nc_label_fourth,is_energy_difference_report,radio_viewtype,is_not_audited");//@mitesh@02032026#NotAuditedButton
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_section_id",$section_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_main_field_id ELSE order_sequence END", "ASC");//@kiran@07072025 - 389826 - Improvement - Same question preview to be displayed in question creation as selected in change preview
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    // @maulik @05032024 - ## merge all section question in relational questions list in drill down answer type
    public function fvfQuestionListRelationalQuestion($fvf_main_form_id){
        $this->db->select("*,fvf_section_id as section_id,fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_field_type as answer_type,is_targetdate_required,is_na,is_countermeasure_required,is_option_shuffle,is_submit_onselect,is_nc_hold,is_improvement,is_rnc,is_task_completion_image_required,is_dynamic_completion_date,is_nc_label_first,is_nc_label_second,is_nc_label_third,is_nc_label_fourth,is_energy_difference_report,radio_viewtype");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    // end

    public function getMainFieldOptionsNew($fvf_main_field_id){
        $this->db->select('*,fvf_main_field_option_id as ans_option_id,fvf_main_field_type as answer_type,fvf_main_field_option_name as ans_option_name');
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $this->db->where("deleted_at", '0000-00-00 00:00:00');//@kiran@02052025
        $res = $this->db->get($this->table_form_via_form_main_field_options);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        } 
    }

    public function deleteQuestionsFromSection($section_id,$fvf_main_form_id){
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->db->where('fvf_section_id', $section_id);
        $this->db->where('fvf_main_form_id', $fvf_main_form_id);
        $this->db->update($this->table_form_via_form_main_fields, $deleteUp);

        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);
        $this->db->where('fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_section_id = "'.$section_id.'" AND fvf_main_form_id = "'.$fvf_main_form_id.'")');
        $this->db->update($this->table_form_via_form_main_field_options, $deleteUp);

        return true;
    }

    public function getMainFormSectionListApi($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if($array_arg['fvf_section_id']){
            $this->db->where("fvf_section_id",$array_arg['fvf_section_id']);
        }
        //@kiran@03062024 - added is_hide_question check
        $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND deleted_at = '0000-00-00 00:00:00' AND (is_hide_question = 0 || is_hide_question IS NULL) )");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_hide_section",0);
        $this->db->order_by("order_sequence","asc");
        if($array_arg['is_first']):
            $this->db->limit(1);
        endif;
        $res = $this->db->get("form_via_form_main_sections");
        if ($res->num_rows() > 0){
            if($array_arg['is_first']):
                return $res->row();
            endif;
            return $res->result();
        }else{
            return array();
        }
    }

    public function getMainFormFieldsListSectionWiseApi($array_arg){
        $res = $this->db->query("SELECT * FROM $this->table_form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND fvf_section_id = '".$array_arg['fvf_section_id']."' AND deleted_at = '0000-00-00 00:00:00' AND (is_hide_question = 0 || is_hide_question IS NULL) ORDER BY order_sequence ASC");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }


    //code_added
    public function getMainFormFieldsListSectionFieldIDWiseApi($array_arg){
        $res = $this->db->query("SELECT * FROM $this->table_form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND fvf_section_id = '".$array_arg['fvf_section_id']."' AND deleted_at = '0000-00-00 00:00:00' AND (is_hide_question = 0 || is_hide_question IS NULL) ORDER BY fvf_main_field_id ASC");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    
    public function checkAuditedSections_22012026($array_arg){
        //@kiran@24072024 - is_hide_question = 0 added to resolve Bug :- If all the questions of the particular section is hide, in that case audit submission not working it remains draft everytime.
        $res = $this->db->query("SELECT count(DISTINCT fvf_section_id) as total_audited_section FROM $this->table_form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' UNION ALL SELECT count(DISTINCT fvf_section_id) as total_section FROM form_via_form_main_sections WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND is_hide_section = 0 AND deleted_at = '0000-00-00 00:00:00' AND fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00' AND  (is_hide_question = 0 || is_hide_question IS NULL) ) ");
        if ($res->num_rows() > 0){
            $resdata = $res->result();
            if($resdata[0]->total_audited_section == $resdata[1]->total_audited_section){
                return 0;
            }else{
                return 1;
            }
        }else{
            return 1;
        }
    }

    //@kiran@22012026#conditionalsectionopen - Check total sections and audited sections
    public function checkAuditedSections($array_arg) 
    {
        // Validate input
        $audit_id = $array_arg['fvf_main_audit_id'] ?? null;
        $form_id = $array_arg['fvf_main_form_id'] ?? null;
        
        if (!$audit_id || !$form_id) {
            return 1;
        }

        //@kiran@22012026#conditionalsectionopen - Check if all required sections are submitted
        if($array_arg['enable_conditional_sections'] == 1){
            
            // Get required section IDs
            //@mitesh@05082026#IgnoreDeletedSectionForDraft - Required sections must still exist on the form (deleted sections are not counted)
            //@mitesh@11082026#AuditableSectionsForDraftFinalize - Also ignore orphan sub-sections under deleted parents
            $required_result = $this->db->query("
                SELECT GROUP_CONCAT(rs.section_id) as required_sectionids 
                FROM form_via_form_audit_required_sections rs
                INNER JOIN form_via_form_main_sections s ON s.fvf_section_id = rs.section_id
                WHERE rs.audit_id = '{$audit_id}'
                AND rs.deleted_at IS NULL
                AND s.deleted_at = '0000-00-00 00:00:00'
                AND (
                    s.parent_section_id IS NULL
                    OR s.parent_section_id = 0
                    OR EXISTS (
                        SELECT 1
                        FROM form_via_form_main_sections p
                        WHERE p.fvf_section_id = s.parent_section_id
                        AND p.fvf_main_form_id = s.fvf_main_form_id
                        AND p.deleted_at = '0000-00-00 00:00:00'
                    )
                )
            ")->row();
            $required_sections = $required_result->required_sectionids ?? '';
            if(empty($required_sections)){
                return 0; //There is no required section
            }
            
            // Get audited section IDs (only from required sections)
            //@mitesh@05082026#IgnoreDeletedSectionForDraft - Exclude answers in deleted sections from draft completion check
            $audited_result = $this->db->query("
                SELECT GROUP_CONCAT(DISTINCT a.fvf_section_id) as audited_sectionids
                FROM form_via_form_main_audit_answers a
                INNER JOIN form_via_form_main_sections s ON s.fvf_section_id = a.fvf_section_id
                WHERE a.fvf_main_audit_id = '{$audit_id}' 
                AND a.deleted_at = '0000-00-00 00:00:00' 
                AND a.is_draft_answer = 0
                AND s.deleted_at = '0000-00-00 00:00:00'
                AND a.fvf_section_id IN ({$required_sections})
            ")->row();
            $audited_sections = $audited_result->audited_sectionids ?? '';
            if(!$audited_sections){
                return 1; //Not audited
            }
            
            // Convert to arrays
            $required_array = explode(',', $required_sections);
            $audited_array = !empty($audited_sections) ? explode(',', $audited_sections) : [];
            
            // Check if all required sections are in audited sections
            $missing_sections = array_diff($required_array, $audited_array);
            
            if(empty($missing_sections)){
                return 0;
            } else {
                return 1;
            }
        }
        //end@kiran@22012026#conditionalsectionopen
        
        //@mitesh@05082026#IgnoreDeletedSectionForDraft - Count only answers belonging to active (non-deleted) form sections
        //@mitesh@11082026#AuditableSectionsForDraftFinalize - Match questions/section-list rules: ignore orphan subs under deleted parents, and main shells that have active sub-sections (questions live on child ids). Keeps draft finalize aligned with green/completed UI without changing submit/draft rules.
        $auditableSectionSql = "
            AND (
                s.parent_section_id IS NULL
                OR s.parent_section_id = 0
                OR EXISTS (
                    SELECT 1
                    FROM form_via_form_main_sections p
                    WHERE p.fvf_section_id = s.parent_section_id
                    AND p.fvf_main_form_id = s.fvf_main_form_id
                    AND p.deleted_at = '0000-00-00 00:00:00'
                )
            )
            AND NOT EXISTS (
                SELECT 1
                FROM form_via_form_main_sections ss
                WHERE ss.parent_section_id = s.fvf_section_id
                AND ss.fvf_main_form_id = s.fvf_main_form_id
                AND ss.deleted_at = '0000-00-00 00:00:00'
            )
        ";
        $query = "
            SELECT count(DISTINCT a.fvf_section_id) as total_audited_section 
            FROM {$this->table_form_via_form_main_audit_answers} a
            INNER JOIN form_via_form_main_sections s ON s.fvf_section_id = a.fvf_section_id
            WHERE a.fvf_main_audit_id = '{$audit_id}' 
            AND a.deleted_at = '0000-00-00 00:00:00'
            AND s.fvf_main_form_id = '{$form_id}'
            AND s.is_hide_section = 0 
            AND s.deleted_at = '0000-00-00 00:00:00'
            {$auditableSectionSql}
            
            UNION ALL 
            
            SELECT count(DISTINCT s.fvf_section_id) as total_section 
            FROM form_via_form_main_sections s
            WHERE s.fvf_main_form_id = '{$form_id}' 
            AND s.is_hide_section = 0 
            AND s.deleted_at = '0000-00-00 00:00:00' 
            AND s.fvf_section_id IN (
                SELECT fvf_section_id 
                FROM form_via_form_main_fields 
                WHERE fvf_main_form_id = '{$form_id}' 
                AND deleted_at = '0000-00-00 00:00:00' 
                AND (is_hide_question = 0 || is_hide_question IS NULL)
            )
            {$auditableSectionSql}
        ";
        
        $result = $this->db->query($query);

        if ($result->num_rows() == 2) {
            $data = $result->result();
            $audited = (int)$data[0]->total_audited_section;
            $total = (int)$data[1]->total_audited_section;
            
            return ($audited == $total) ? 0 : 1;
        }
        
        return 1;
    }
    //end@kiran@22012026

    //@mitesh@22072024
    public function checkIfAuditHasAnyDraftAnswer_12052025_kiran($array_arg){
        $query = "SELECT COUNT('is_draft_answer') AS total_drafted_answer FROM $this->table_form_via_form_main_audit_answers WHERE fvf_main_audit_id=".$array_arg['fvf_main_audit_id']." AND is_draft_answer=1 AND deleted_at = '0000-00-00 00:00:00'";
        if(isset($array_arg['fvf_section_id']) && $array_arg['fvf_section_id'])
        {
            $query.= "AND fvf_section_id = ".$array_arg['fvf_section_id'];
        }
        
        $res = $this->db->query($query);
        if ($res->num_rows() > 0){
            $resdata = $res->result();
            if(isset($resdata[0]->total_drafted_answer)){
                return $resdata[0]->total_drafted_answer;
            }else{
                return 0;
            }
        }else{
            return 0;
        }
    }

    //@kiran@12052025 - Bug: Audit status remains as "Draft" even after all sections are completed.
    public function checkIfAuditHasAnyDraftAnswer($array_arg) {
        $this->db->select('COUNT(a.is_draft_answer) AS total_drafted_answer');
        $this->db->from($this->table_form_via_form_main_audit_answers . ' a');
        $this->db->join('form_via_form_main_fields f', 'f.fvf_main_field_id = a.fvf_main_field_id');
        //@mitesh@05082026#IgnoreDeletedSectionForDraft - Draft answers in deleted sections must not keep audit in draft
        $this->db->join('form_via_form_main_sections s', 's.fvf_section_id = a.fvf_section_id');
        
        $this->db->where('a.fvf_main_audit_id', $array_arg['fvf_main_audit_id']);
        $this->db->where('a.is_draft_answer', 1);
        $this->db->where('a.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('f.deleted_at', '0000-00-00 00:00:00');
        $this->db->where('s.deleted_at', '0000-00-00 00:00:00');
        
        // Optional: Filter by section ID if provided
        if (isset($array_arg['fvf_section_id']) && $array_arg['fvf_section_id']) {
            $this->db->where('a.fvf_section_id', $array_arg['fvf_section_id']);
        }
        
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return ($row->total_drafted_answer) ? $row->total_drafted_answer : 0;
        } else {
            return 0;
        }
    }

    public function checkFvfSectionAudited($fvf_section_id,$fvf_main_audit_id){
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("fvf_section_id",$fvf_section_id);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        } 
    }

    //@mitesh-14062024-to check if any answer is pending in specific section - For Save as Draft
    public function checkFvfSectionAuditedAllQuestion($fvf_section_id,$fvf_main_audit_id){
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("fvf_section_id",$fvf_section_id);
        $this->db->where('is_draft_answer', 1); 
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        } 
    }

    public function getAnswerApiTypeQuestionDataApi($array_arg){
        
        //$array_arg['company_id'] = 36;
        
        $api_url = $array_arg['api_url'];
        $api_param_name = $array_arg['api_param_name'];
        $company_id = $array_arg['company_id'];
        $api_parameters = $array_arg['api_parameters'] ? explode(',', $array_arg['api_parameters']) : array();

        if (strpos($api_url, 'company_id') !== false) {
            $api_url = $api_url;
        }else{
            //$api_url = $api_url.'?company_id='.$company_id;
        }

        //@kiran@14102026#apiHeader - Add login method and platform type to api header (SJOT - 420466 - I have created APIs in the LIMS module for the Whole Truth company)
        $loginMethod = getHeaderDataByName('login_method');
        $platformType = getHeaderDataByName('platform_type');
        if ($loginMethod === null || $loginMethod === '') {
            $loginMethod = $this->session->userdata('is_sociallogin') ? 1 : 0;
        }
        if ($platformType === null || $platformType === '') {
            $platformType = 1;
        }
        //End@kiran@14102026#apiHeader

        $curl = curl_init();
        curl_setopt_array($curl, array(
          CURLOPT_URL => $api_url,
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_POSTFIELDS => "",
          CURLOPT_SSL_VERIFYPEER => dfos_curl_ssl_verify_peer(),
          CURLOPT_HTTPHEADER => array(
            "Content-Type: application/json",
            "X-Login-Method: " . $loginMethod,
            "X-Platform-Type: " . $platformType,
          ),
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        $data = json_decode($response, true);

        if(!$data){
            return array();
        }

        $data_pass = array();

        foreach ($data as $key => $value) {
            if(isset($value[$api_param_name])){
                $array_return = array(
                    "fvf_main_field_option_id"=>$value['id'] ? $value['id'] : "1",//id parameter is required form call api based on selection
                    "fvf_main_field_option_name"=>$value[$api_param_name],
                    "fvf_main_field_type"=>"Api",
                );
            }
            if($array_return){
                $api_parameters_object = array();
                if($api_parameters){
                    foreach ($api_parameters as $key_param => $value_param) {
                        if(in_array($value_param, $api_parameters)){
                            $api_parameters_object[] = (object) array("key"=>$value_param,"value"=>$value[$value_param]);
                        }
                    }
                }
                $array_return['api_parameters_object'] = $api_parameters_object;
                $data_pass[] = (object) $array_return;
            }
        }

        return $data_pass;
    }
    
    public function getMaterialIdFromName($array_arg){
        /*$this->db->select("material_id,material_name,initial_quantity");
        $this->db->where("material_name",$array_arg['material_name']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("materials_new");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }*/

        //@kiran changes for materials from sku table
        $this->db->select("materialsubsku_id as material_id,material_sub_sku as material_name");
        $this->db->where("material_sub_sku",$array_arg['material_name']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("material_subSku");
        if ($res->num_rows() > 0){
            $data = $res->row();
            $material_description = $this->Sitefunction->fetchData("materials_description",array("materialsubsku_id"=>$data->material_id),"initial_quantity")[0] ?? "";
            $data->initial_quantity = $material_description->initial_quantity ?? 0;
            return $data;
        }else{
            return "";
        }
    }

    public function getOptionQuestionMaterialList($array_arg){
        $this->db->select("material_id as ans_opt_question_id,material_name as ans_opt_question_name,'Material' as answer_type");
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

    public function getUserIdFromName($array_arg){
        $this->db->select("user_id");
        $this->db->where("(CONCAT(firstname,' ',lastname)) = ",$array_arg['username']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->row();
        }
    }

    public function getFormResourceListApi($resources){
        $this->db->select("location_id as resource_id,location_name as resource_name");
        $this->db->where_in("location_id",$resources);
        $this->db->where('location_status', 1);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getFormSubResourceListApi($subresources){
        $this->db->select("subresource_id,subresource_name");
        $this->db->where_in("subresource_id",$subresources);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("subresources");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function sendNotificationToMainFormApproversMonitors($array_arg){

        $fvf_main_form_id = $array_arg['fvf_main_form_id'];
        
        $mainformdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$fvf_main_form_id);

        if(!$mainformdata){
            return;
        }
        
        if($mainformdata->approver_users){

            $subject_store = "Form audit approval";
            $message = $array_arg['name']." has submitted ".$mainformdata->fvf_main_form_name." form audit for your approval.";

            $approver_users = explode(',',$mainformdata->approver_users);

            foreach ($approver_users as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
                if($user_data){
                    $array_arg_ntfy= array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"mainform_approval","module_id"=>$mainformdata->module_id);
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
                        $message_email .= "<p>".$message."</p>";
                        $message_email .="<p>Form name : ".$mainformdata->fvf_main_form_name."</p>";
                        $email = $user_data->email;
                        //$res = $this->EmailModel->sendEmail($email,null,$subject,$message_email);
                        $res = $this->EmailModel->newSendEmail($email,$subject,$message_email);  

                        if($res):
                            $arg_lg = array("company_id"=>$user_data->company_id,"module_id"=>$mainformdata->module_id,"email_id"=>$user_data->email,"type"=>"mainform_approval","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
                    }
                }
            }
        }
        
        if($mainformdata->fvf_monitor_users){

            $subject_store = "Form audit monitor";
            $message = $array_arg['name']." has submitted ".$mainformdata->fvf_main_form_name." form audit.";

            $fvf_monitor_users = explode(',',$mainformdata->fvf_monitor_users);

            foreach ($fvf_monitor_users as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value);
                if($user_data){
                    $array_arg_ntfy= array("sender_id"=>$array_arg['user_id'],"receiver_id"=>$user_data->user_id,"subject"=>$subject_store,"message"=>$message,"type"=>"mainform_monitor","module_id"=>$mainformdata->module_id);
                    if($user_data->device_android){
                        $this->NotificationModel->Android($user_data->device_android,$message);
                        $this->NotificationModel->storeNotification($array_arg_ntfy);
                    }
                    if($user_data->device_iphone){
                        $this->NotificationModel->Iphone($user_data->device_iphone,$message);
                        $this->NotificationModel->storeNotification($array_arg_ntfy);
                    }
                }
            }
        }

    }
    
    public function formMainQuestionAnswer($array_arg){
        // $this->db->select("answer");
        // $this->db->where("fvf_main_field_id",$array_arg['fvf_main_field_id']);
        // $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        // $res = $this->db->get("form_via_form_main_audit_answers");
        // if ($res->num_rows() > 0){
        //     return $res->row()->answer;
        // }else{
        //     return "";
        // }
        //@kiran@19032024#questionmultianswer - multiple question answer separted with \n
        // @maulik@01042024 add answer prefix to answers and join to form_via_form_main_forms table
        $fields = $array_arg['fvf_main_field_id'] && is_string($array_arg['fvf_main_field_id']) ? array_filter(explode(',',$array_arg['fvf_main_field_id'])) : false;
        if(!$fields) return "";
        $this->db->select("GROUP_CONCAT(CONCAT(a.answer_prefix, ' ', answer) SEPARATOR '\n') AS answer");
        $this->db->where_in("fvf_main_field_id", $fields);
        $this->db->where("fvf_main_audit_id", $array_arg['fvf_main_audit_id']);
        $this->db->join('form_via_form_main_forms a', 'a.fvf_main_form_id = aa.fvf_main_form_id');
        $res = $this->db->get("form_via_form_main_audit_answers aa");
        if ($res->num_rows() > 0){
            return $res->row()->answer;
        } else {
            return "";
        }
    }

    public function generateAuditQr($qrdata){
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
        // added by Vipin for latest answer #30062023
        if($array_arg['linked_range_type'] == "latest"){
            $filtelatest = ' order by fvf_main_ans_id desc limit 1';
        }
        
        $query = $this->db->query("SELECT * FROM (SELECT fvf_main_ans_id as fvf_main_field_option_id,fvf_main_field_option_id as option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_main_field_option_name FROM form_via_form_main_audit_answers WHERE (answer !='') ".$filtecheck." AND fvf_main_field_id IN (".$array_arg['linked_question_id'].") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_main_audit_id ".$filtelatest.") as x group by fvf_main_field_option_name");

        return $query->result();
    }

    public function checkLastNCclosed($fvf_main_field_id)
    {
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $this->db->where("is_nc_marked",1);
        $this->db->order_by("fvf_main_ans_id","desc");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getSpecialBarCodeDataApi($array_arg)
    {
        $question_data = $array_arg['question_data'];
        
        if(!$question_data->special_barcode_parameters || !$question_data->special_barcode_question_id){
            return;
        }

        if($array_arg['form_type'] == "mainform" || $array_arg['form_type'] == "subform"){
            $query = $this->db->query("SELECT * FROM ( SELECT GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as barcode_answer FROM form_via_form_main_audit_answers WHERE (answer !='') AND fvf_main_field_id IN (".$question_data->special_barcode_parameters.") AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$question_data->special_barcode_question_id."' AND answer = '".$array_arg['answer']."') GROUP BY fvf_main_audit_id ORDER BY created_at DESC ) as x group by barcode_answer");
            return $query->result();
        }
        
        //This feature is disabled on date : 16-03-2022
        if($array_arg['form_type'] == "subform"){
            $query = $this->db->query("SELECT * FROM ( SELECT GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as barcode_answer FROM form_via_form_sub_audit_answers WHERE (answer !='') AND fvf_sub_field_id IN (".$question_data->special_barcode_parameters.") AND fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audit_answers WHERE fvf_sub_field_id = '".$question_data->special_barcode_question_id."' AND answer = '".$array_arg['answer']."') GROUP BY fvf_sub_audit_id ORDER BY created_at DESC ) as x group by barcode_answer");
            return $query->result();
        }

        return "";
    }

    public function checkHiraChecksheetAnswers($arg)
    {
        //if one of the is_concern_question value if Yes then return 1
        $hira_concern_query = $this->db->query("SELECT answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$arg['fvf_main_audit_id']."' AND fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE is_concern_question = 1) AND (answer = 'Yes' OR answer = 'yes')");
        $hira_concern_answers = $hira_concern_query->num_rows() > 0 ? $hira_concern_query->row() : "";
        if($hira_concern_answers){
            return 1;
        }

        //if multiplication of is_rpn_question is > 12 then return 1
        $hira_rpn_query = $this->db->query("SELECT GROUP_CONCAT(answer) as answer FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$arg['fvf_main_audit_id']."' AND fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE is_rpn_question = 1)");
        $hira_rpn_answers = $hira_rpn_query->num_rows() > 0 ? $hira_rpn_query->row() : "";
        if($hira_rpn_answers){
            $answer_rpn_ex = explode(',',$hira_rpn_answers->answer);
            $rpn_value = 1;
            foreach($answer_rpn_ex as $rpn_ar){
                $rpn_value = $rpn_value * $rpn_ar;
            }
            if($rpn_value >= 12){
                return 1;
            }
        }

        return 0;
    }

    public function getQuestionInfoViewData($arg){
        //@gunjan@13072024 - Add is_question_json column to get text color and checkbox flag for question informationa nd specification
        $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("deleted_at"=>"0000-00-00 00:00:00","fvf_main_field_id"=>$arg['fvf_main_field_id']),"fvf_main_field_name,fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3,fvf_main_field_info4,fvf_main_field_info5,is_question_json")[0] ?? "";
        if(!$question_data){
            return false;
        }

        $question_data->last_audits = array();
        //DATE_FORMAT(created_at,'%d-%M-%Y %h:%i %p')
        $this->db->select("answer,DATE_FORMAT(created_at,'%d-%M-%Y') as created_at");
        $this->db->where("fvf_main_field_id",$arg['fvf_main_field_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("DATE(created_at)","desc");
        $this->db->limit(3);
        $res = $this->db->get("form_via_form_main_audit_answers");
        
        if($res->num_rows() > 0){
            $question_data->last_audits = $res->result();
        }
        
        return $question_data;
    }

    public function getAnswerDataEditView($arg){
        /*$this->db->select("fvf_main_ans_id,answer,fvf_main_field_type,fvf_main_field_name,fvf_main_field_id,is_value as answer_material_value,is_nc_marked,task_responsibility_id,task_target_date,task_status");*/
        #@mitesh@30052025#EditAuditNcButton - Added fd.fvf_main_field_nc_name to get NC label dynamic
        #@Nilesh@23032026#answer type rnc pass ans.is_rnc as is_rnc_ans

        $this->db->select("ans.*,ans.is_value as answer_material_value,ans.is_na as is_na_ans,ans.is_rnc AS is_rnc_ans,fd.is_rnc,fa.form_unique_number,fa.module_id,fd.past_days,fd.future_days,fd.type_settings,fd.multi_imageupload_limit,attachment_upload_limit,fd.enable_attachment,fd.fvf_main_field_nc_name, fd.is_future_time,fd.fvf_main_field_na_name,COALESCE(NULLIF(fd.fvf_main_field_rnc_name, ''), 'RNC') as fvf_main_field_rnc_name,,fd.fvf_main_field_not_audited_name,ans.is_not_audited as is_not_audited_ans"); //@mitesh@24022026#NotAuditedButton - fd.fvf_main_field_not_audited_name,ans.is_not_audited as is_not_audited_ans these two column added in selection
        $this->db->from("form_via_form_main_audit_answers ans");
        $this->db->join("form_via_form_main_audits fa","fa.fvf_main_audit_id = ans.fvf_main_audit_id");
        $this->db->join("form_via_form_main_fields fd","fd.fvf_main_field_id = ans.fvf_main_field_id");
        $this->db->where("ans.fvf_main_ans_id",$arg['fvf_main_ans_id']);
        
        $this->db->limit(1);
        $res = $this->db->get();

        // echo $this->db->last_query();exit;
        
        if(!$res->num_rows() > 0){
            return false;
        }

        $data = $res->row();
        //@kiran@26-6-2023
        $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$data->fvf_main_field_id))[0] ?? "";
        $data->is_nc_flag = $question_data->is_nc_flag;
        $data->is_answer_remark = $question_data->is_answer_remark;
        $data->is_countermeasure_required = $question_data->is_countermeasure_required;
        $data->is_targetdate_required = $question_data->is_targetdate_required;
        $data->show_external_view_flag = $question_data->show_external_view_flag;
        $data->image_attachment = $question_data->image_attachment;
        $data->is_na = $question_data->is_na ?? "0";
        $data->is_not_audited = $question_data->is_not_audited ?? "0";
        $data->scoring_min_range = $question_data->scoring_min_range;
        $data->scoring_max_range = $question_data->scoring_max_range;
        $data->scoring_step_range = $question_data->scoring_step_range;
        $data->is_value = $question_data->is_value;
        $data->is_answer_remark_required = $question_data->is_answer_remark_required;
        //#vipin@08Feb2024
        $data->is_number_range = $question_data->is_number_range;
        $data->number_max_range = $question_data->number_max_range;
        $data->number_min_range = $question_data->number_min_range;
        $data->displayIngreaterEqual = $question_data->displayIngreaterEqual;
        $data->displayInlesserEqual = $question_data->displayInlesserEqual;
        //#vipin@14Feb2024
        $data->radio_viewtype = $question_data->radio_viewtype;
        //end
        $data->is_voice_record = $question_data->is_voice_record ?? 0; //@Nilesh@03072026#VoiceRecording File url passed
        //@kiran@19022025#attachmentmultiselect - Attachment Type Multiselection
        $data->is_multiimage_mandatory_required = $question_data->is_multiimage_mandatory_required;
        $data->is_attachment_mandatory_required = $question_data->is_attachment_mandatory_required;
        $data->image_attachment_mandatory = $question_data->image_attachment_mandatory;
        //end@kiran

        //@kiran@23042025 - @kiran@23042025 - Feature - 382621 - Need a check to hide and show the NC task responsibility option in the number answer type - API
        $data->is_outrange_nc_enabled = $question_data->is_outrange_nc_enabled;
        $data->is_remark_outrange = $question_data->is_remark_outrange; //@mitesh@25042025#is_outrange_nc_enabled
        //end

        //@kiran@21032025 - Bug :- in the question id 482, and in audit ID - 7061, from the activity page, the user is not able to edit the "range" Question, when he does, a pop appears where he cant enter any text except Numbers
        $data->fvf_main_field_type = $question_data->fvf_main_field_type;
        //end

        //@kiran@05072024 - Feature - Number Value to be Added in Edit Option
        $data->is_number_value = $question_data->is_number_value;
        $data->number_value_label = $question_data->number_value_label;

        //@kiran@03072025#feature_answer_remark_label
        $data->answer_remark_label = $question_data->answer_remark_label;

        //@Nilesh@31072026#DynamicRenamingAttachmentLabel
        $data->attachment_label = $question_data->attachment_label ?? '';

        //@kiran@12122025 - is_camera_only added
        $data->is_camera_only = $question_data->is_camera_only;

        //@kiran@06052025 - Bluetooth range issue
        if($data->number_max_range <= 0){
            $data->number_min_range = '0';
            $data->number_max_range = '0';
        }
        //end@kiran
        
        $data->planned_value = $this->FormViaFormMainModel->getQuestionPlannedValueApi($data->fvf_main_field_id);
        //@kiran@12072023 - Watermark
        $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$data->fvf_main_form_id),"is_watermark,is_watermark_datetime,is_watermark_location")[0] ?? "";
        $data->is_watermark = $form_data->is_watermark ? $form_data->is_watermark : "0";

        //@kiran@26102026 - Watermark showing even flag is disabled in hero
        $data->is_watermark_datetime = $form_data->is_watermark_datetime ? $form_data->is_watermark_datetime : '0';
        $data->is_watermark_location = $form_data->is_watermark_location ? $form_data->is_watermark_location : '0';
        //end@kiran@26102026

        //To show image in options#vipin@14Feb2024
        $data->is_option_image = 0;
        $field_options_data = $this->FormViaFormMainModel->getMainFieldOptionsApi($question_data->fvf_main_field_id);
        foreach ($field_options_data as $keyop => $value_aop) {
            $value_aop->fvf_main_field_option_image = $value_aop->fvf_main_field_option_image ?? '';
            if($value_aop->fvf_main_field_option_image){
                $image_url_op = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/option_image/".$value_aop->fvf_main_field_option_image;
                $value_aop->fvf_main_field_option_image = file_exists($image_url_op) ?  site_url().$image_url_op : "";
                if($value_aop->fvf_main_field_option_image){
                    $data->is_option_image = 1;
                }
            }

            //@kiran@04072024#hideqnauditedit - Feature: "Hide Question" should be editable in Audit Edit - API
            $value_aop->is_parent_question = 0;
            if($value_aop->fvf_main_field_type == 'Dropdown'):
                $this->db->select('opt_question_id');
                $this->db->where("question_id", $data->fvf_main_field_id);
                $this->db->where("option_id", $value_aop->fvf_main_field_option_id);
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                $this->db->limit(1);
                $res = $this->db->get("form_via_form_main_fields_opt_questions");
                if($res->num_rows() > 0):
                    //Hide Question Available Based on this parameter hide question api being called on app end
                    $value_aop->is_parent_question = 1;
                endif;
            endif;
            //End@kiran

            $field_options[] = $value_aop;
        }
        //end
                    
        if($question_data->fvf_main_field_type == "Resource" && $question_data->question_resources){
            $array_arg = array("question_resources"=>$question_data->question_resources);
            $resouces_data = $this->FormViaFormMainModel->getQuestionResourceList($array_arg);
            $field_options = $resouces_data;
        }
        if($question_data->fvf_main_field_type == "Material" && $question_data->question_material){
            $array_arg = array("question_material"=>$question_data->question_material);
            $material_data = $this->FormViaFormMainModel->getQuestionMaterialList($array_arg);
            $field_options = $material_data;
        }
        if($question_data->fvf_main_field_type == "User" && $question_data->question_user){
            $array_arg = array("question_user"=>$question_data->question_user);
            $user_data = $this->FormViaFormMainModel->getQuestionUserList($array_arg);
            $field_options = $user_data;
        }

        if($question_data->fvf_main_field_type == "Linked" && $question_data->linked_question_id && $question_data->linked_range_type){
            $array_arg = array("linked_question_id"=>$question_data->linked_question_id,"linked_range_type"=>$question_data->linked_range_type);
            $linked_answers = $this->FormViaFormMainModel->getLinkedQuestionAnswers($array_arg);
            $field_options = $linked_answers;
        }
        // for edit shift type question #vipin@16Jan2024
        if($question_data->fvf_main_field_type == "Shift"){
            $array_arg = array("module_id"=>$data->module_id);
            $user_data = $this->FormViaFormMainModel->getQuestionShiftList($array_arg);
            $field_options = $user_data;
        }
        
        $data->field_options = $field_options ?? array();

        return $data;

    }

    /* clone audit */
    public function cloneAnswerData($arg){
        $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",$arg,"answer,is_value,answer_remark,task_responsibility_id,nc_remark,task_target_date,answer_image,fvf_main_field_type,is_nc_marked,fvf_main_ans_id,fvf_main_field_option_id,is_improvement,is_rnc,answer_number_value,is_nc_hold,created_at,is_na,workflow_type,workflow_userids,workflow_ncform_id,location_latlong,answer_attachment")[0] ?? (object)array();
        if(!$answer_data){
            return $answer_data;
        }
        
        //@kiran@17072023
        $answer_data->is_na = $answer_data->is_na ? "1" : "0";
        $answer_data->is_not_audited = $answer_data->is_not_audited ? "1" : "0";

        $answer_data->answer_attachment_url = "";
        if($answer_data->fvf_main_field_type == "Attachment"){
            $answer_data->answer_attachment_url = $answer_data->answer ?  site_url().MAIN_UPLOAD_PATH."uploads/form_via_form/answertype_attachment/".$answer_data->answer : "";
        }

        $answer_data->answer_multiple_image_url = "";
        if($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer){
            $answer_ex = explode(',',$answer_data->answer);
            $answer_multi = array();
            foreach($answer_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$answer_data->created_at);
                if($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answer_data->answer_multiple_image_url = implode(',',$answer_multi);
        }
        $answer_data->answer_image_url = "";
        if($answer_data->answer_image):
            $answer_image_ex = explode(',',$answer_data->answer_image);
            $answer_multi = array();
            foreach($answer_image_ex as $multi_img):
                $image_url_multi = $this->ImageUpload->getAnswerImageUrl($multi_img,$answer_data->created_at);
                if($image_url_multi):
                    $answer_multi[] = $image_url_multi;
                endif;
            endforeach;
            $answer_data->answer_image_url = implode(',',$answer_multi);
        endif;

        // @Maulik@27062024 - add attachment url in clone audit
        $answer_data->answer_attachment_fileurl = "";
        if($answer_data->answer_attachment){
            $answer_data->answer_attachment_fileurl = $this->ImageUpload->getAnswerImageUrl($answer_data->answer_attachment, $answer_data->created_at);
        }
        //end@maulik
        
        //@kiran@22-08-2023 New action-node workflow
        $workflow_data = null;
        if($answer_data->workflow_type):
            $workflow_data = (object)array(
                "workflow_type"=>(int)$answer_data->workflow_type,
                "workflow_ncform_id"=>$answer_data->workflow_ncform_id,
                "workflow_userids"=>$answer_data->workflow_userids,
                "workflow_target_date"=>$answer_data->task_target_date !='0000-00-00' ? $answer_data->task_target_date : '',
                "workflow_user_names"=>"",
                "is_user_dropdown"=>0,
                "workflow_user_array"=>[]
            );
            if($workflow_data->workflow_type == 3):
                $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                $workflow_data->is_user_dropdown = 1;
            elseif($workflow_data->workflow_type == 5 && $workflow_data->workflow_userids):
                $answerflowData = $this->Sitefunction->fetchData("form_via_form_action_node_conditions",array("question_id"=>$arg['fvf_main_field_id'],"answer_value"=>$answer_data->answer),"id,user_ids,target_date_days,is_user_dropdown,nc_form_id")[0] ?? false;
                if($answerflowData->is_user_dropdown==1):
                    $workflow_data->workflow_user_array = $this->User->getUserdataFromIds($workflow_data->workflow_userids) ?? [];
                    $workflow_data->is_user_dropdown = 1;
                else:
                    $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answer_data->workflow_userids);
                endif;
            else:
                $workflow_data->workflow_user_names = $this->User->getUsernamesFromIds($answer_data->workflow_userids);
            endif;
        endif;
        $answer_data->workflow_data = $workflow_data;

        return $answer_data;
    }
    /* end */

    public function sectionWiseNextSectionId($fvf_main_audit_id,$fvf_main_form_id)
    {
        $this->db->select("fvf_section_id");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_section_id NOT IN (SELECT fvf_section_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$fvf_main_audit_id."')");
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get("form_via_form_main_sections");
        if(!$res->num_rows() > 0) {
            return 0;
        }
        return $res->row()->fvf_section_id;
    }

    // Approval Flow

    public function getAuditApprovalData($arg){
        
        $approve_data = $arg['approve_data'];

        if($arg['is_hierarchical_approval'] && !$approve_data->approve_status){
            $apr_query = $this->db->query("SELECT * FROM form_via_form_audit_approvers WHERE audit_id = ".$arg['audit_id']." AND approver_id = ".$arg['user_id']." ORDER BY id DESC");
            $approve_data = $apr_query->num_rows() > 0 ? $apr_query->row() : $approve_data;

            /*if(!$apr_query->num_rows() > 0){
                $apr_query = $this->db->query("SELECT * FROM form_via_form_audit_approvers WHERE audit_id = ".$arg['audit_id']." ORDER BY id DESC");
                $approve_data = $apr_query->num_rows() > 0 ? $apr_query->row() : $approve_data;
            }*/
        }
        
        $approve_data->approve_date = $approve_data->approved_at != "0000-00-00 00:00:00" ? $approve_data->approved_at : "";
        $approve_data->approve_status = $approve_data->approve_status == 0 ? 'Pending' : ($approve_data->approve_status == 1 ? 'Approved' : 'Rejected');
        $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$approve_data->approver_id,"deleted_at"=>"0000:00:00 00:00:00"),"firstname,lastname")[0] ?? "";
        $approve_data->approver_name = $user_data ? $user_data->firstname." ".$user_data->lastname : '';

        return $approve_data;
    }
    
    public function getAuditApprovals($arg){
        
        $query = $this->db->query("SELECT approver_id,approve_status,approver_remark,approved_at FROM form_via_form_audit_approvers WHERE audit_id = ".$arg['audit_id']." ORDER BY id ASC");
        $result = $query->num_rows() > 0 ? $query->result() : "";
        
        if(!$result){
            return array();
        }
        
        $data = array();
        foreach($result as $row){
            $row->approve_status_name = $row->approve_status == 0 ? 'Pending' : ($row->approve_status == 1 ? 'Approved' : 'Rejected');
            $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$row->approver_id,"deleted_at"=>"0000:00:00 00:00:00"),"firstname,lastname")[0] ?? "";
            $row->approver_name = $user_data ? $user_data->firstname." ".$user_data->lastname : '';
            $row->approve_date = $row->approved_at ?? "";
            $data[] = $row;
        }
        
        return $data;
    }

    public function checkIsHierarchicalApproval($audit_id){
        $audit_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("fvf_main_audit_id"=>$audit_id),"module_id,area_id")[0] ?? "";
        if(!$audit_data){
            return false;
        }
        $module_data = $this->Sitefunction->fetchData("modules",array("module_id"=>$audit_data->module_id),"is_hierarchical_approval")[0] ?? "";
        if(!$module_data->is_hierarchical_approval){
            return false;
        }
        return (object)array("module_id"=>$audit_data->module_id,"area_id"=>$audit_data->area_id,"audit_id"=>$audit_id);
    }

    public function checkIsHierarchicalApprovalDone($hierarchy_obj){
        
        $approval_query = $this->db->query("SELECT MAX(approval_sequence) as max_flow FROM user_areas WHERE area_id = ".$hierarchy_obj->area_id."");
        $max_approval_sequence = $approval_query->num_rows() > 0 ? $approval_query->row()->max_flow : null;
        if(!$max_approval_sequence){
            return false;
        }

        $approved_query = $this->db->query("SELECT COUNT(id) as total_approved FROM form_via_form_audit_approvers WHERE audit_id = ".$hierarchy_obj->audit_id." AND approval_stage = 2");
        $total_approved = $approved_query->num_rows() > 0 ? $approved_query->row()->total_approved : null;
        if($total_approved >= $max_approval_sequence){
            return false;
        }

        return true;
    }

    public function checkIsApproveBtn($arg){
        
        $user_id = $arg['user_id'];
        $audit_id = $arg['audit_id'];
        $area_id = $arg['area_id'];

        $approval_query = $this->db->query("SELECT * FROM user_areas WHERE area_id = ".$area_id." AND approval_sequence > 0 ORDER BY approval_sequence ASC");
        $area_approvals = $approval_query->num_rows() > 0 ? $approval_query->result() : "";

        if(!$area_approvals){
            return 0;
        }

        $key = array_search($user_id, array_column($area_approvals, 'user_id'));
        if(is_numeric($key)){
            $my_approval = $area_approvals[$key];
        }

        if(!$my_approval){
            return 0;
        }

        foreach($area_approvals as $row){
            
            $check_approved = $this->db->query("SELECT * FROM form_via_form_audit_approvers WHERE approver_id = ".$row->user_id." AND audit_id = ".$audit_id." AND approval_stage = 2");
            $is_approved = $check_approved->num_rows() > 0 ? $check_approved->row() : "";
            
            if($is_approved){
                continue;
            }

            if($row->approval_sequence && $row->approval_sequence == $my_approval->approval_sequence){
                return 1;
            }

            return 0;
        }
    }

    public function checkAuditEditBtn($arg){
        $edit_q = $this->db->query("SELECT id FROM form_via_form_audit_approvers WHERE audit_id = ".$arg['audit_id']." AND approval_stage = 1");
        $is_edit = $edit_q->num_rows() > 0 ? $edit_q->row() : "";
        if($is_edit || $arg['approve_status'] > 0){
            return false;
        }
        return true;
    }

    // End approval flow
    
    public function globalTagsForChecksheet($arg){
        if(!$arg['module_id']){ //condition added by @mitesh@19072024
            return [];
        }
        $this->db->select("global_tag_id,global_tag_name");
        //$this->db->where("module_id",$arg['module_id']);
        //$this->db->where_in('module_id',$arg['module_id']);//@pravesh@13062024-Multiple selection of module in Tag creations
        $this->db->where("FIND_IN_SET({$arg['module_id']}, module_id)", null, false);//@kiran@19062024 - Tag assigned to multiple module
        $this->db->where("global_tag_type",'checksheet');
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("global_tags");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /* NC approve*/
    public function ncApproveStatus($arg){
        $this->db->select("nc_approve_status,nc_approver_remark,nc_approver_id,(CASE WHEN nc_approve_status = 1 THEN 'Approved' WHEN nc_approve_status = 2 THEN 'Rejected' WHEN nc_approve_status = 3 THEN 'Return' ELSE 'Pending' END) as nc_approve_status_name");
        $this->db->where("fvf_main_ans_id",$arg['fvf_main_ans_id']);
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_nc_approvers");
        if (!$res->num_rows() > 0){
            return NULL;
        }
        
        $nc_data = $res->row();
        $approver_data = $this->Sitefunction->fetchData("users",array("user_id"=>$nc_data->nc_approver_id,"deleted_at"=>"0000-00-00 00:00:00"),"firstname,lastname,user_id")[0] ?? "";
        $nc_approver_name = $approver_data ? $approver_data->firstname." ".$approver_data->lastname : "";

        return (object) array(
            "nc_approve_status_name"=>$nc_data->nc_approve_status_name,
            "nc_approve_status"=>$nc_data->nc_approve_status,
            "nc_approver_remark"=>$nc_data->nc_approver_remark,
            "nc_approved_by"=>$nc_approver_name
        );
    }
    /* end */

    /* Question Planned Value */
    public function getMonthlyPlannedQuestionWise($question_id,$fy_year){
        $data = array();
        $this->getQuestionPlannedValueApi($question_id);
        $months_ar = $this->financialYearMonths($fy_year);
        foreach($months_ar as $month_year => $month):
            $planned_value = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year),'planned_value')[0]->planned_value ?? "";

            $plan_minimim = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year),'plan_minimim')[0]->plan_minimim ?? "";


            $plan_maximum = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year),'plan_maximum')[0]->plan_maximum ?? "";
            $data[] = (object) array("month_name"=>$month,"month_year"=>$month_year,"planned_value"=>$planned_value,"plan_minimim"=>$plan_minimim,"plan_maximum"=>$plan_maximum);
        endforeach;
        return $data;
    }
    public function getQuestionPlannedValueApi($question_id){
        $month_year = date('Y-m',strtotime('-1 month'));
        $planned_value = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year),'planned_value')[0]->planned_value ?? "";
        return $planned_value;
    }


    //code_added
    public function getQuestionPlanNumberMinimumRange($question_id,$planned_value){
        $month_year = date('Y-m',strtotime('-1 month'));
        $plan_minimim = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year,"planned_value"=>$planned_value),'plan_minimim')[0]->plan_minimim ?? "";
        return $plan_minimim;
    }



    //code_added
    public function getQuestionPlanNumberMaximumRange($question_id,$planned_value){
        $month_year = date('Y-m',strtotime('-1 month'));
        $plan_maximum = $this->Sitefunction->fetchData("form_via_form_main_field_plannedvalues",array("question_id"=>$question_id,"monthyear"=>$month_year,"planned_value"=>$planned_value),'plan_maximum')[0]->plan_maximum ?? "";
        return $plan_maximum;
    }


    function financialYearMonths($year){
        $year_ex = explode("-",$year);
        $months = array();
        $less_than = 12;
        if($year_ex[0] == date('Y')){
            $less_than = date('m');
        }
        //$year_ex[0] = substr( $year_ex[0], -2);
        for ($m=4; $m<=$less_than; $m++) {
            $key = $year_ex[0]."-".($m<10 ? "0".$m : $m); 
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[0];
        }
        $less_than2 = 3;
        if($year_ex[1] > date('Y')){
            $less_than2 = 0;
        }
        //$year_ex[1] = substr( $year_ex[1], -2);
        for ($m=1; $m<=$less_than2; $m++) {
            $key = $year_ex[1]."-0".$m;
            $months[$key] = date('M', mktime(0,0,0,$m, 01, date('Y')))."-".$year_ex[1];
        }
        return $months;
    }
    function financialYears(){
        $year_new = array();
        for($i = date("Y")-1; $i <=date("Y"); $i++){
            $plusyear = $i+1;
            $year_new[$i."-".$plusyear] = $i."-".$plusyear;
        }
        return $year_new;
    }
    /* End Planned value*/
    
    public function totalAuditedQuestions($array_arg){
        $res = $this->db->query("SELECT count(fvf_main_field_id) as total_audited FROM $this->table_form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' UNION ALL SELECT count(fvf_main_field_id) as total FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND (is_hide_question = 0 || is_hide_question IS NULL) AND deleted_at = '0000-00-00 00:00:00'");
        if ($res->num_rows() > 0){
            $resdata = $res->result();
            return (object)array("count_questions_audited"=>$resdata[0]->total_audited,"count_questions_total"=>$resdata[1]->total_audited);
        }else{
            return false;
        }
    }
    public function getModuleWiseUsers($array_arg)
    {
        $res = $this->db->query("SELECT user_id,CONCAT(firstname,' ',lastname) as username,email,user_type,user_modules FROM users where company_id = '".$array_arg['company_id']."' AND FIND_IN_SET('".$array_arg['module_id']."', user_modules) AND is_email_notification = 1 AND deleted_at = '0000-00-00 00:00:00'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    } 

    public function getFormWiseMqttSetting($array_arg)
    {
        $res = $this->db->query("SELECT * FROM form_via_form_main_forms_mqtt_setting where fvf_main_form_id = '".$array_arg['fvf_main_form_id']."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    } 

  
    public function getFormViaFormNcTypes($arr_arguments)
    {   
        $this->db->select("fvf_main_nc_label_first,fvf_main_nc_label_second,fvf_main_nc_label_third,fvf_main_nc_label_fourth");
        $this->db->where("fvf_main_form_id",$arr_arguments['fvf_main_form_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("form_via_form_main_forms");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    
    

    /*public function getAuditFormViaFormDetails($array_arg){
 
        $res = $this->db->query("SELECT * FROM form_via_form_main_audits where fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }       
    }

    public function getAuditedFieldDetails($array_arg){
 
        $res = $this->db->query("SELECT * FROM form_via_form_main_audit_answers where fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }       
    }


    public function getEachAnswerFiledDetailForAnAudit($fvf_main_field_id){

        $res = $this->db->query("SELECT `answer` FROM form_via_form_main_audit_answers where fvf_main_field_id = '".$fvf_main_field_id."'");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }     
    }*/

    /*
    Note) Form via form approval flow:
    -> Used in approval list api
    -> Area-level flow (based on the selected audit infrastructure area_id, show approval only to users mapped with that area_id).
    -> Form-level flow (list based on users exits in form approver_users).
    */
    public function fvfApprovalListNew($arg){
        $approval_check_query = " AND ( CASE WHEN adt.area_id > 0 THEN adt.area_id IN ( SELECT area_id FROM user_areas WHERE user_id = ".$arg->user_id." ) ELSE find_in_set(".$arg->user_id.",fm.approver_users) END )";
        $apr_query = $this->db->query("SELECT adt.user_id,adt.fvf_main_audit_id,adt.fvf_main_form_id,adt.created_at,adt.approver_id,fm.fvf_main_form_name,fm.fvf_main_form_id,adt.approve_status,adt.module_id FROM form_via_form_main_audits adt JOIN
            form_via_form_main_forms fm ON 
            adt.fvf_main_form_id = fm.fvf_main_form_id WHERE 
            adt.approve_status = 0 AND adt.deleted_at = '0000-00-00 00:00:00' AND fm.deleted_at = '0000-00-00 00:00:00' AND adt.module_id = ".$arg->module_id."
            ".$approval_check_query." ORDER BY adt.created_at DESC LIMIT 50");
        if(!$apr_query->num_rows() > 0):
            return array();
        endif;
        return $apr_query->result();
    }

    /*
    @kiran@4-5-23
    -> This function returns the section ID that has not been audited and is assigned to the user.
    */
    public function nextSectionIdApi($arg){
        $this->db->select("fvf_section_id,fvf_section_name,fvf_section_users");
        $this->db->where("fvf_main_form_id",$arg['fvf_main_form_id']);
        $this->db->where("is_hide_section",0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("(fvf_section_users IS NULL OR fvf_section_users = '' OR find_in_set('".$arg['user_id']."',fvf_section_users))");
        if(isset($arg['fvf_main_audit_id']) && $arg['fvf_main_audit_id']):
            $this->db->where("fvf_section_id NOT IN (SELECT fvf_section_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$arg['fvf_main_audit_id']."' AND deleted_at = '0000-00-00 00:00:00')");
        endif;
        //@kiran@22012026#conditionalsectionopen - List only required sections
        if(isset($arg['enable_conditional_sections']) && $arg['enable_conditional_sections'] == 1):
            $this->db->where("fvf_section_id IN (SELECT section_id FROM form_via_form_audit_required_sections WHERE audit_id = '".$arg['fvf_main_audit_id']."' AND deleted_at IS NULL)");
        endif;
        //end@kiran
        $this->db->order_by("order_sequence","asc");
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_main_sections");

        if (!$res->num_rows() > 0){
            return array();
        }
        return $res->row();
    }

    //@mitesh@19062026#AuditEditChanges - Added for audit edit: returns next visible section after current fvf_section_id (by order_sequence). Unlike nextSectionIdApi(), does not skip sections that already have answers, because on edit all sections may be completed but user still needs to move to the next section
    public function nextSectionIdAfterCurrentApi($arg){
        if(empty($arg['fvf_main_form_id']) || empty($arg['user_id']) || empty($arg['fvf_section_id'])){
            return false;
        }

        $currentSection = $this->db->select('fvf_section_id, order_sequence')
            ->from('form_via_form_main_sections')
            ->where('fvf_section_id', $arg['fvf_section_id'])
            ->where('fvf_main_form_id', $arg['fvf_main_form_id'])
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();

        if(!$currentSection){
            return false;
        }

        $currentSort = ($currentSection->order_sequence == 0 || $currentSection->order_sequence === NULL)
            ? (int) $currentSection->fvf_section_id
            : (int) $currentSection->order_sequence;

        $this->db->select('fvf_section_id,fvf_section_name,fvf_section_users');
        $this->db->where('fvf_main_form_id', $arg['fvf_main_form_id']);
        $this->db->where('is_hide_section', 0);
        $this->db->where('deleted_at', '0000-00-00 00:00:00');
        $this->db->where("(fvf_section_users IS NULL OR fvf_section_users = '' OR find_in_set('".$arg['user_id']."',fvf_section_users))");
        $this->db->where('(CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END) > '.$currentSort, NULL, FALSE);

        if(isset($arg['enable_conditional_sections']) && $arg['enable_conditional_sections'] == 1 && !empty($arg['fvf_main_audit_id'])){
            $this->db->where("fvf_section_id IN (SELECT section_id FROM form_via_form_audit_required_sections WHERE audit_id = '".$arg['fvf_main_audit_id']."' AND deleted_at IS NULL)");
        }

        $this->db->order_by('CASE WHEN (order_sequence = 0 OR order_sequence IS NULL) THEN fvf_section_id ELSE order_sequence END', 'ASC');
        $this->db->limit(1, 0);
        $res = $this->db->get('form_via_form_main_sections');

        if(!$res->num_rows()){
            return false;
        }

        return $res->row();
    }

    /*@kiran@15-6-23 Maxrange and score show*/
    public function getFormMaxScore($arg){
        $form_id = $arg['form_id'];
        $audit_id = $arg['audit_id'];
        //Commented @kiran@09102023
        /*$this->db->select("CASE WHEN scoring_max_range >= 0 THEN SUM(scoring_max_range) ELSE '' END as maxscore_sum");
        $this->db->where("fvf_main_form_id", $form_id);
        $this->db->where('fvf_main_field_type', 'Scoring');
        $res = $this->db->get('form_via_form_main_fields');*/
        //New created @kiran@09102023
        $this->db->select('fvf_main_audit_id, SUM(scoring_max_range) AS maxscore_sum');
        $this->db->from('form_via_form_main_audit_answers ans');
        $this->db->join('form_via_form_main_fields fmf', 'ans.fvf_main_field_id = fmf.fvf_main_field_id AND ans.fvf_main_field_type = "Scoring"');
        $this->db->where('ans.fvf_main_audit_id', $arg['audit_id']);
        $this->db->where('fmf.fvf_main_form_id', $form_id);
        $res = $this->db->get();
        return $res->row()->maxscore_sum !== '' ? $res->row()->maxscore_sum : false;
    }
    public function getAuditActualScore($arg){
        $audit_id = $arg['audit_id'];
        $this->db->select("CASE WHEN (answer >= 0 AND answer !='') THEN SUM(answer) ELSE '' END as actualscore_sum");
        $this->db->where("fvf_main_audit_id", $audit_id);
        $this->db->where('fvf_main_field_type', 'Scoring');
        $res = $this->db->get('form_via_form_main_audit_answers');
        return $res->row()->actualscore_sum !== '' ? $res->row()->actualscore_sum : false;
    }
    /*end*/

    /*@kiran@12072023 - Process Categorization color */
    public function getProcessCateAuditColor($arg){
        
        //New : process_cate_auditcolor 
        //Old : fvf_main_field_option_color
        
        $form_id = $arg->form_id;
        $audit_id = $arg->audit_id;
        
        //@kiran@27122023- Process catego form-level removed
        /*$secondadt = $this->db->query("SELECT fvff.process_cate_color
        FROM form_via_form_main_forms AS fvff
        JOIN form_via_form_main_audits AS fvfa ON fvff.fvf_main_form_id = fvfa.fvf_main_form_id
        WHERE (fvff.fvf_main_form_id = ".$form_id." OR fvff.linked_main_form = ".$form_id.")
          AND fvfa.deleted_at = '0000-00-00 00:00:00'
          AND fvff.process_cate_color !=''
        ORDER BY fvfa.created_at DESC
        LIMIT 1");
        $auditForm = $secondadt->num_rows() > 0 ? $secondadt->row() : "";
        if($auditForm){
            return $auditForm->process_cate_color;
        }*/
        
        $secondq = $this->db->query("SELECT fvf.color_code
            FROM form_via_form_processcate_conditions AS fvf
            JOIN form_via_form_main_audit_answers AS fmaa ON fvf.question_id = fmaa.fvf_main_field_id
            WHERE (fmaa.fvf_main_audit_id = ".$audit_id." OR fmaa.linked_mainaudit_id = ".$audit_id.") AND fmaa.deleted_at = '0000-00-00 00:00:00' AND fvf.form_id = ".$form_id." AND fvf.process_type = 1
              AND fmaa.answer = fvf.answer_value
            ORDER BY fmaa.created_at DESC LIMIT 1");
        $lastauditData = $secondq->num_rows() > 0 ? $secondq->row() : "";
        if(!$lastauditData){
            return "";
        }
        return $lastauditData->color_code;
    }
    /* end*/

    /*
    @kiran@25072023 - Audit list screen status data show
    */
    public function getMainAuditListStatusDataApi($array_arg)
    {
        /*$subq = $this->db->query("SELECT GROUP_CONCAT(DISTINCT assigned_users) as sub_users FROM `form_via_form_sub_forms` WHERE module_id = ".$array_arg['module_id']." AND deleted_at = '0000-00-00 00:00:00'");
        $sub_users = $subq->num_rows() > 0 ? $subq->row()->sub_users : "";*/

        $this->db->select('a.user_id, a.fvf_main_audit_id, a.fvf_main_form_id, a.created_at,f.process_cate_color');
        $this->db->from($this->table_form_via_form_main_audits . ' a');
        $this->db->join('form_via_form_main_forms f', 'f.fvf_main_form_id = a.fvf_main_form_id');
        $this->db->where("a.module_id", $array_arg['module_id']);
        $this->db->where("a.is_secondary_audit", 0);
        $this->db->where("a.deleted_at", '0000-00-00 00:00:00');
        $this->db->where("a.nc_id", NULL);

        $module_allaudit = [166,106,189,142];//@kiran@14-12-2023
        if(!in_array($array_arg['company_id'],$module_allaudit)) 
        {
            if ($array_arg['user_role'] && $array_arg['user_role'] == 3) {
                $sub_q = "((";
                $sub_q .= "a.user_id = " . $array_arg['user_id'] . " OR FIND_IN_SET(" . $array_arg['user_id'] . ", f.assigned_users))";
                
                /*if ($sub_users) {
                    $sub_q .= " OR FIND_IN_SET('" . $array_arg['user_id'] . "', '" . $sub_users . "')";
                }*/
                //@kiran@10062023
                $sub_q .= " OR (FIND_IN_SET(" . $array_arg['user_id'] . ", (SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_sub_forms WHERE fvf_main_form_id = a.fvf_main_form_id)))";

                $sub_q .= " OR (FIND_IN_SET(" . $array_arg['user_id'] . ", (SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_main_forms WHERE linked_main_form = a.fvf_main_form_id AND is_secondary = 1))))";
                $this->db->where($sub_q);
            }
        }

        $this->db->where("a.is_draft_save !=", 1);
        $this->db->order_by("a.created_at", "desc");
        if ($array_arg['offset'] !== '') {
            $this->db->limit($array_arg['pagelimit'], $array_arg['offset']);
        }
        $res = $this->db->get();
        if (!$res->num_rows() > 0) {
            return array();
        } 
        $data = $res->result();
        return $data;
    }

    //@kiran@31072023 - Disable edit option for main-form audit based on below conditions
    public function isEditBtnApi_29052024($arg)
    {
        $audit_id = $arg->audit_id;
        $auditor_id = $arg->auditor_id;
        $user_id = $arg->user_id;
        $form_id = $arg->form_id;
        $approve_status = $arg->approve_status;
        $nc_form_id = $arg->nc_form_id;
        
        //@kiran@13032024#supplierapproveredit - Allow approval for approver heromoto
        $is_approver = $arg->is_approver;
        
        //@kiran@08052024 - code commented because already checking at controller level is login user_id match with auditor
        /*if ($user_id != $auditor_id && !$is_approver):
            return "0";
         endif;*/

        $form_ids = $nc_form_id ? "$form_id,$nc_form_id" : $form_id;
        if($approve_status == 1){  // to stop edit if audit is approved by approver
            return 0;
        }
        //If there is no condition then work as old flow
        $is_sndcnd = $this->db->query("SELECT COUNT(*) as count FROM form_via_form_processcate_conditions WHERE form_id IN ($form_ids) AND process_type = 3")->row();
        if ($is_sndcnd->count === 0):
            return $approve_status == 0 ? "1" : "0";
        endif;

        //get last audited audit detail
        $lastAuditData = $this->db->query("SELECT fvf_main_audit_id,is_secondary_audit,nc_id
            FROM form_via_form_main_audits
            WHERE deleted_at = '0000-00-00 00:00:00'
                AND ( linked_mainaudit_id = {$audit_id} OR fvf_main_audit_id = {$audit_id} OR nc_audit_id = {$audit_id} )
            ORDER BY updated_at DESC
            LIMIT 0, 1")->row();
        if ($lastAuditData->is_secondary_audit == 0 && $lastAuditData->nc_id == null):
            return "1";
        endif;
        
        //Match last audited audit detail with process condition answers
        $auditAnsCheck = $this->db->query("SELECT fp.id
            FROM form_via_form_main_audit_answers fmaa
            LEFT JOIN form_via_form_processcate_conditions fp
            ON ( fmaa.fvf_main_field_id = fp.question_id AND fmaa.answer = fp.answer_value AND fp.process_type = 3)
            WHERE fmaa.fvf_main_audit_id = {$lastAuditData->fvf_main_audit_id} HAVING id IS NOT NULL")->row();
        if(!$auditAnsCheck):
            return "1";
        endif;

        return "0";
    }
     
    //@kiran@29052024 - Edit disable secondary and mainform
    public function isEditBtnApi($arg)
    {
        //0 as Disable Audit Edit , 1 as Enable Edit
        $audit_id = $arg->audit_id; // Main form audit ID
        $auditor_id = $arg->auditor_id;
        $user_id = $arg->user_id;
        $form_id = $arg->form_id;
        $approve_status = $arg->approve_status;
        $nc_form_id = $arg->nc_form_id;
        
        //Approved by approver
        if($approve_status == 1){
            return 0;
        }

        //@kiran@13032024#supplierapproveredit - Allow approval for approver heromoto
        $is_approver = $arg->is_approver;
        if($is_approver)return 1;
        
        //Check is there any condition for current form id
        $is_sndcnd = $this->db->query("SELECT COUNT(id) as count FROM form_via_form_processcate_conditions WHERE edit_disable_form_id = {$form_id} AND process_type = 3")->row();
        if ($is_sndcnd->count === 0):
            return $approve_status == 0 ? "1" : "0";
        endif;

        //@kiran@29052024 - Edit disable secondary form
        $checkCondition = $this->db->query("SELECT cd.id FROM form_via_form_processcate_conditions cd JOIN  form_via_form_main_audit_answers ans ON (cd.left_form_id = ans.fvf_main_form_id
        AND ans.fvf_main_field_id = cd.question_id AND ans.answer = cd.answer_value)
        WHERE cd.edit_disable_form_id = {$form_id}
        AND cd.process_type = 3
        AND ans.deleted_at = '0000-00-00 00:00:00'
        AND (linked_mainaudit_id = {$audit_id} OR fvf_main_audit_id = {$audit_id})");
        if($checkCondition->num_rows() > 0):
            return 0;
        endif;
        //End@kiran@29052024 - Edit disable secondary form

        return "1";
    }

    public function formViaFormNewMainGuiTypeListNew($array_arg, $sort_order, $reference_form_id=0)
    {
        // Apply common filtering conditions
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("flowdata !=", "");
        $this->db->where("fvf_main_form_name !=", "");
        $this->db->where("is_secondary", 0);

        //@mitesh@12022026#For-HeroHMCLUser
        if(isset($array_arg['department']) && $array_arg['department'] == "HMCL"){
            $this->db->where_not_in("workflow_approve_status ", [2,3]); //2=Draft,3=Reject
        }

        if($this->user_role == 3 || $this->user_role == 5){ #3=Normal User, 5=Normal Admin
            $this->db->where("workflow_approve_status !=", 12);#12 = Clonned from library
        }
        
        // Use a direct condition for the clone reference ID
        $this->db->where("clone_reference_id", $reference_form_id);

        // Filter by user role, restrict if not company admin
        //@kiran@22112024-Hidden workflow display for IT admin
        //@mitesh@29052026#WorkflowHoldStatus - Hold (14) works like Hidden (8) in workflow listing
        if ($array_arg['user_role'] != 2 && $array_arg['user_role'] !=7) {
            $this->db->where_not_in("workflow_approve_status", [8, 14]); // 8=Hidden, 14=Hold
        }

        // Apply sorting based on 'created_at' if sort order is specified
        if ($sort_order) {
            // $this->db->order_by('created_at', $sort_order);
            $this->db->order_by('fvf_main_form_id', $sort_order);
        }
        
        // Apply search filter if search value is provided
        if (!empty($array_arg['searchValue'])) {
            $searchValue = $array_arg['searchValue'];
            // $this->db->group_start();
            // $this->db->like("fvf_main_form_id", $searchValue, 'after'); // Use 'after' for index utilization
            // $this->db->or_like("fvf_main_form_name", $searchValue, 'after');
            // $this->db->or_like("fvf_main_type", $searchValue, 'after');
            // $this->db->group_end();
            //@kiran@04102024
            $this->db->group_start();
            $this->db->like("fvf_main_form_id", $searchValue);
            $this->db->or_like("fvf_main_form_name", $searchValue);
            $this->db->or_like("fvf_main_type", $searchValue);
            $this->db->group_end();
        }

        // Apply pagination limits if set
        if (!empty($array_arg['is_limit'])) {
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }

        // Execute the query and get the results
        $res = $this->db->get($this->table_form_via_form_main_forms);

        // Return total count if requested
        if ($array_arg['is_total']) {
            return $res->num_rows();
        }
        
        // Return the result set or an empty array if no records found
        return $res->result(); // Use result_array() for better performance over result()
    }

    //@kiran@24022026#newvapt2026 - Check workflow access
    public function checkWorkflowAccess($workflow_id, $array_arg, $reference_form_id = 0){
        $this->db->select('fvf_main_form_id');
        $this->db->where("fvf_main_form_id", (int)$workflow_id);
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("flowdata !=", "");
        $this->db->where("fvf_main_form_name !=", "");
        $this->db->where("is_secondary", 0);
        //@kiran@21102026 - SJOT - 421147 - In HRI while editing workflows in versions. Add questions to a Secondary Form shows a 404
        if($reference_form_id != 0){
            $this->db->where("clone_reference_id", $reference_form_id);
        }
        //end@kiran
        if ($array_arg['user_role'] != 2 && $array_arg['user_role'] != 7) {
            $this->db->where("workflow_approve_status !=", 8);
        }
        return $this->db
            ->limit(1)
            ->get($this->table_form_via_form_main_forms)
            ->row();
    }

    // public function formViaFormNewMainGuiTypeListNew($array_arg, $sort_order, $reference_form_id = 0)
    // {
    //     // Filter only non-deleted records
    //     $this->db->where("deleted_at", "0000-00-00 00:00:00");
        
    //     // Apply company and module filtering
    //     $this->db->where("company_id", $array_arg['company_id']);
    //     $this->db->where("module_id", $array_arg['module_id']);
        
    //     // Filter based on non-empty flowdata and form name
    //     $this->db->where("flowdata !=", "");
    //     $this->db->where("fvf_main_form_name !=", ""); // Avoid empty form names
        
    //     // Ensure only main forms are selected
    //     $this->db->where("is_secondary", 0); 
        
    //     // Handle clone reference ID filtering
    //     $this->db->where("clone_reference_id", $reference_form_id == 0 ? 0 : $reference_form_id);
        
    //     // Restrict visibility based on user role, if not company admin (user_role != 2)
    //     if ($array_arg['user_role'] != 2) {
    //         $this->db->where("workflow_approve_status !=", 8);
    //     }
        
    //     // Apply sorting if provided
    //     if ($sort_order) {
    //         $this->db->order_by('created_at', $sort_order);
    //     }

    //     // Replace HAVING with WHERE for non-aggregated columns filtering
    //     if (!empty($array_arg['searchValue'])) {
    //         $this->db->group_start(); // Start grouping conditions to handle search
    //         $this->db->like("fvf_main_form_id", $array_arg['searchValue']);
    //         $this->db->or_like("fvf_main_form_name", $array_arg['searchValue']);
    //         $this->db->or_like("fvf_main_type", $array_arg['searchValue']);
    //         $this->db->group_end(); // End grouping
    //     }
        
    //     // Apply pagination limits if specified
    //     if (!empty($array_arg['is_limit'])) {
    //         $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
    //     }

    //     // Execute the query
    //     $res = $this->db->get($this->table_form_via_form_main_forms);
        
    //     // Check for result count or total records requested
    //     if ($array_arg['is_total']) {
    //         return $res->num_rows();
    //     }
        
    //     // Return result set or empty array
    //     return $res->num_rows() > 0 ? $res->result() : array();
    // }

    

    public function formViaFormNewGetMainGuiType($array_arg){
        //add edit_disable_option#vipin@19Dec2023
        // @maulik@27012025 ## is_allow_share_report
        $this->db->select('fvf_main_form_id, fvf_main_form_name, fvf_main_qrcode, fvf_main_type, is_fvfmain_only_access_qrcode, is_schedule_audit_form, cronjob_status, fvf_main_form_status, form_unique_number, cronjob_ncremainder_time, open_url_status, openurl_qr_code, nc_form_open_url,fvf_main_form_style,edit_option_disable,workflow_approve_status,is_redirection_url,nc_form_redirect_url,is_allow_share_report,is_secondary,show_preview_button,show_save_as_draft_button,show_clear_button,show_cancel_button,submit_button_label,save_as_draft_button_label,is_audit_question_flag_count');//@mitesh@08052026#AuditScreenSettings - show_preview_button,show_save_as_draft_button,show_clear_button,show_cancel_button,submit_button_label,save_as_draft_button_label columns added
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("fvf_main_form_id", $array_arg['fvf_main_form_id']);
        $this->db->where("flowdata !=", "");
        $this->db->where("is_secondary", 0);

        $this->db->order_by('created_at', 'DESC');

        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function formViaFormNewGetSecondaryFormDetails($array_arg){
        //@mitesh@06012026#SecondaryFormCheckSheetStyle
        $this->db->select('fvf_main_form_id, fvf_main_form_name, fvf_main_qrcode, fvf_main_type, is_fvfmain_only_access_qrcode, is_schedule_audit_form, cronjob_status, fvf_main_form_status, form_unique_number, cronjob_ncremainder_time, open_url_status, openurl_qr_code, nc_form_open_url,fvf_main_form_style,edit_option_disable,workflow_approve_status,is_redirection_url,nc_form_redirect_url,is_allow_share_report, is_secondary,show_preview_button,show_save_as_draft_button,show_clear_button,show_cancel_button,submit_button_label,save_as_draft_button_label,is_audit_question_flag_count');//@mitesh@08052026#AuditScreenSettings - show_preview_button,show_save_as_draft_button,show_clear_button,show_cancel_button,submit_button_label,save_as_draft_button_label columns added
        $this->db->where("deleted_at", "0000-00-00 00:00:00");
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("fvf_main_form_id", $array_arg['fvf_main_form_id']);
        $this->db->order_by('created_at', 'DESC');
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0) {
            return $res->result();
        } else {
            return array();
        }
    }

    public function getDiagramData($fvf_main_form_id){
        $this->db->select('company_id,diagram_data');
        $this->db->where('fvf_main_form_id', $fvf_main_form_id);
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0) {
            return $res->row();
        } else {
            return array();
        }
    }
    public function updateDiagramData($companyId,$fvf_main_form_id,$data){
        $this->db->where('fvf_main_form_id', $fvf_main_form_id);
        $this->db->where('company_id', $companyId);
        $this->db->update($this->table_form_via_form_main_forms, $data);
        return  $this->db->affected_rows();
    }
    
    function getShiftTimeAudit_29052025_kiran($module_id,$lastAuditTime){
        $auditShift = $this->db->query("SELECT * FROM tbl_shift WHERE module_id = {$module_id} AND deleted_at = '0000-00-00 00:00:00' ORDER BY end_day DESC")->result();
        if(!empty($auditShift)):
            $newShifts = array();
            foreach ($auditShift as $shift) {
                $startTime = strtotime(date('H:i',strtotime($shift->start_time)));
                if ($startTime == strtotime('22:00')) {
                    // Change existing shift time to 22:00:00
                    $shift->start_time = '22:00:00';
                    $shift->end_time = '22:59:59';
                    // Create a new shift for the remaining time (00:00:01 to 06:00:00)
                    $newShift = clone $shift;
                    $newShift->start_time = '00:00:01';
                    $newShift->end_time = '06:00:00';
                    // Add new shift to the array
                    $newShifts[] = $newShift;
                }
            }
            $finalShifts = array_merge($auditShift, $newShifts);
            //Now match shifts array with audit time and return shift data
            $matchedShift = array_filter($finalShifts, function($shift) use ($lastAuditTime){
                $startTime = strtotime($shift->start_time);
                $endTime = strtotime($shift->end_time);
                return $lastAuditTime >= $startTime && $lastAuditTime <= $endTime;
            });
            return !empty($matchedShift) ? array_values($matchedShift)[0] : false;
        endif;
        return false;
    }

    //@kiran@29052025 - 386213 - Shift Section Audit was working on Resource QR only, it is to be implemnte on checkhseet QR as well. Module based shift creation was static, it is to be made dynamic.
    function getShiftTimeAudit($module_id, $lastAuditTimestamp) {
        $auditShift = $this->db->query("SELECT * FROM tbl_shift WHERE module_id = {$module_id} AND deleted_at = '0000-00-00 00:00:00' ORDER BY end_day DESC")->result();
        if (!empty($auditShift)) {
            $newShifts = array();
            foreach ($auditShift as $shift) {
                $auditDate = date('Y-m-d', $lastAuditTimestamp);
                if ($shift->end_day == 1) {
                    // Overnight shift: start today, end next day
                    $firstShift = clone $shift;
                    $firstShift->shift_start_datetime = $auditDate . ' ' . $shift->start_time;
                    $firstShift->shift_end_datetime = date('Y-m-d', strtotime($auditDate . ' +1 day')) . ' ' . $shift->end_time;
                    $newShifts[] = $firstShift;
                } else {
                    // Normal shift: start and end same day
                    $firstShift = clone $shift;
                    $firstShift->shift_start_datetime = $auditDate . ' ' . $shift->start_time;
                    $firstShift->shift_end_datetime = $auditDate . ' ' . $shift->end_time;
                    $newShifts[] = $firstShift;
                }
            }
            // Find the shift window that contains the last audit timestamp
            $matchedShift = array_filter($newShifts, function($shift) use ($lastAuditTimestamp) {
                $start = strtotime($shift->shift_start_datetime);
                $end = strtotime($shift->shift_end_datetime);
                return $lastAuditTimestamp >= $start && $lastAuditTimestamp <= $end;
            });
            return !empty($matchedShift) ? array_values($matchedShift)[0] : false;
        }
        return false;
    }

    public function updateformnamevalue($fieldname,$form_name_id,$data,$formtable){
        $this->db->where($fieldname, $form_name_id);
        $this->db->update($formtable, $data);
        return  1;
    }

    //vipin #22May2024
    public function getSKUOptionId($array_arg){
        // $field_answer = explode(',',$array_arg['field_answer']);
        // if(!$field_answer){ return ""; }
        $this->db->select("materialtype_id as optionid");
        $this->db->where("material_type",$array_arg['field_answer']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("material_types");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }


    //@kiran@07112024 - Feature - On scanning the Checksheet QR code, open the existing draft audit if the is_shift_wise_audit check is enabled. - API
    public function getShiftLastAuditID_29052025_kiran($form_data){
        //please check if the last audit of the form is a draft or not. If it is a draft audit, then pass the audit ID of the last audit. At the application end, the section list will always open with remaining sections marked as yellow and completed sections marked as green.
        $lastauditq = $this->db->query("SELECT created_at,fvf_main_audit_id,is_draft_save FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$form_data->fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 0,1");
        if(!$lastauditq->num_rows() > 0){
            return "";
        }
        $lastaudit_data = $lastauditq->row();
        if($lastaudit_data->is_draft_save == 1){
            if($form_data->is_section_shift_timecheck == 1){
                $currentTime = date('H:i:s');
                $lastAuditTime = date('H:i:s',strtotime($lastaudit_data->created_at));
                $auditShift = $this->FormViaFormMainModel->getShiftTimeAudit($form_data->module_id,strtotime($lastaudit_data->created_at));
                // Check if the current time falls within the shift time of the last audit
                if($auditShift && ($currentTime >= $auditShift->start_time && $currentTime <= $auditShift->end_time)){
                    // Set the audit ID of the last audit , in app existing draft audit will be open on click of Checksheet
                    return $lastaudit_data->fvf_main_audit_id ?? '';
                }
            }else{
                return $lastaudit_data->fvf_main_audit_id ?? '';
            }
        }
        return "";
    }

    //@kiran@29052025 - 386213 - Shift Section Audit was working on Resource QR only, it is to be implemnte on checkhseet QR as well. Module based shift creation was static, it is to be made dynamic.
    public function getShiftLastAuditID($form_data){
        $lastauditq = $this->db->query("SELECT created_at,fvf_main_audit_id,is_draft_save FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$form_data->fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 0,1");
        if(!$lastauditq->num_rows() > 0){
            return "";
        }
        $lastaudit_data = $lastauditq->row();
        if($lastaudit_data->is_draft_save == 1){
            if($form_data->is_section_shift_timecheck == 1){
                $currentTimestamp = time();
                $lastAuditTimestamp = strtotime($lastaudit_data->created_at);
                $auditShift = $this->getShiftTimeAudit($form_data->module_id, $lastAuditTimestamp);
                // Check if the current datetime is within the shift window of the last audit
                if($auditShift) {
                    $shiftStart = strtotime($auditShift->shift_start_datetime);
                    $shiftEnd = strtotime($auditShift->shift_end_datetime);
                    if($currentTimestamp >= $shiftStart && $currentTimestamp <= $shiftEnd){
                        return $lastaudit_data->fvf_main_audit_id ?? '';
                    }
                }
            }else{
                return $lastaudit_data->fvf_main_audit_id ?? '';
            }
        }
        return "";
    }

    //@kiran@29012025#checkmodulestatusapi - Bug :- If the module is disabled, the user should not be able to perform submissions
    public function checkModuleStatusApi($module_id=null){
        if(!$module_id){
            return false;
        }
        $moduleData = $this->db->select('module_id,module_name')
            ->from('modules')
            ->where('module_id', $module_id)
            ->where('module_status',0)
            ->where('deleted_at', '0000-00-00 00:00:00')
            ->limit(1)
            ->get()
            ->row();
        if(!$moduleData){
            return false;
        }
        return $moduleData;
    }
    //End@kiran

    // @Nilesh @27102025 get mainform qr_code data 
    public function get_mainform_qr_data($company_id,$module_id,$sort,$limit,$offset,$fvf_main_form_ids = ""){
        $this->db->select("fvf_main_form_id,fvf_main_form_name,fvf_main_qrcode");
        $this->db->where("company_id", $company_id);
        $this->db->where("module_id", $module_id);
        $this->db->where("flowdata !=", "");
        $this->db->where("fvf_main_form_name !=", "");
        $this->db->where("is_secondary", 0);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');

        if(!empty($fvf_main_form_ids)){
            $array_fvf_main_form_ids = explode(",",$fvf_main_form_ids);
            $this->db->where_in('fvf_main_form_id', array_filter($array_fvf_main_form_ids)); // List of machine_ids to update
        }
        if($limit > 0 && $offset >= 0){
            $this->db->limit($limit, $offset);
        }
        // Apply sorting based on 'created_at' if sort order is specified
        if ($sort) {
            $this->db->order_by('created_at', $sort);
        }
        $this->db->order_by("fvf_main_form_id","ASC");
        $res = $this->db->get($this->table_form_via_form_main_forms);
        $result =  $res->num_rows() > 0 ? $res->result() : array();
        $response_array = array();
        foreach ($result as $value) {
            if($value->fvf_main_qrcode != ""){
                $qrImage = IMAGES_UPLOAD_DISPLAY_PATH . "form_via_form/qrcodes/" . $value->fvf_main_qrcode;
                $value->fvf_main_qrcode = file_exists($qrImage) ? site_url().$qrImage : '';
            }else{
                $value->fvf_main_qrcode = "";
            }
            $response_array[] = $value;
        }
        return $response_array;
    }

    //@kiran@22012026#conditionalsectionopen - Feature: Implement Conditional Section Open for Submission Logic Based on Selected Question Answers
    public function findNextConditionalSection($arg){
        
        $form_id = $arg['fvf_main_form_id'];
        $user_id = $arg['user_id'];
        $audit_id = $arg['fvf_main_audit_id'];
        $section_id = $arg['fvf_section_id'];

        if(!$form_id || !$user_id || !$audit_id){
            return false;
        }

        // Check for conditional question
        $conditionalQuestion = $this->getConditionalQuestion([
            "form_id" => $form_id,
            "section_id" => $section_id
        ]);
        if(!$conditionalQuestion){
            // There are no conditional questions in this section then find next section which does not have any conditional questions
            $nextSectionData = $this->getLinearNextSection([
                "form_id" => $form_id,
                "section_id" => $section_id,
                "audit_id" => $audit_id
            ]);
            if(!$nextSectionData){
                return false;
            }
            $requiredSection = [
                "form_id" => $form_id,
                "audit_id" => $audit_id,
                "section_id" => $nextSectionData->fvf_section_id
            ];
            $this->insertRequiredSection($requiredSection);
            
            return (object)["next_section_id" => $nextSectionData->fvf_section_id];
        }
        
        //Find selected next_section_id based on answer 
        $selectedAnswerData = $this->getAuditedAnswer([
            "audit_id" => $audit_id,
            "field_id" => $conditionalQuestion->fvf_main_field_id
        ]);
        if(!$selectedAnswerData){
            return false;
        }
        
        //Find next_section_id
        $conditionalOptions = $this->getConditionalOptions([
            "fvf_main_field_option_id" => $selectedAnswerData->fvf_main_field_option_id
        ]);
        if(!$conditionalOptions){
            $nextSectionData = $this->getLinearNextSection([
                "form_id" => $form_id,
                "section_id" => $section_id,
                "audit_id" => $audit_id
            ]);
            if(!$nextSectionData){
                return false;
            }
            $requiredSection = [
                "form_id" => $form_id,
                "audit_id" => $audit_id,
                "section_id" => $nextSectionData->fvf_section_id
            ];
            $this->insertRequiredSection($requiredSection);
            return $nextSectionData->fvf_section_id;
        }
        
        //Store selected next_section_id
        $next_active_section_id = $conditionalOptions->next_section_id;
        $requiredSection = [
            "form_id" => $form_id,
            "audit_id" => $audit_id,
            "section_id" => $next_active_section_id
        ];
        $this->insertRequiredSection($requiredSection);

        //return next_section_id
        return (object)["next_section_id" => $next_active_section_id];
    }
    function insertRequiredSection($arg){
        $data = [
            "form_id" => $arg['form_id'],
            "audit_id" => $arg['audit_id'],
            "section_id" => $arg['section_id'],
            "created_at" => CURRENT_DATETIME
        ];
        //Check is already exists then skip
        $checkSection = $this->db->select('id')
            ->from('form_via_form_audit_required_sections')
            ->where('form_id',$arg['form_id'])
            ->where('audit_id',$arg['audit_id'])
            ->where('section_id',$arg['section_id'])
            ->where('deleted_at',null)
            ->limit(1)
            ->get()
            ->row();
        if($checkSection){
            return false;
        }
        $this->Sitefunction->insertData('form_via_form_audit_required_sections',$data);
    }
    function getConditionalQuestion($arg){
        $conditionalQuestion = $this->db->select('fvf_main_field_id')
            ->from('form_via_form_main_fields')
            ->where('is_conditional_section_qn',1)
            ->where('fvf_main_form_id',$arg['form_id'])
            ->where('fvf_section_id', $arg['section_id'])
            ->where('deleted_at',0)
            ->limit(1)
            ->get()
            ->row();
        if(!$conditionalQuestion){
            return false;
        }
        return $conditionalQuestion;
    }
    function getAuditedAnswer($arg){
        $auditedAnswer = $this->db->select('fvf_main_field_option_id,answer')
            ->from('form_via_form_main_audit_answers')
            ->where('fvf_main_audit_id',$arg['audit_id'])
            ->where('fvf_main_field_id',$arg['field_id'])
            ->where('deleted_at',0)
            ->limit(1)
            ->get()
            ->row();
        if(!$auditedAnswer){
            return false;
        }
        return $auditedAnswer;
    }
    function getConditionalOptions($arg){
        $conditionalOptions = $this->db->select('fvf_main_field_option_id,next_section_id')
            ->from('form_via_form_main_field_options')
            ->where('next_section_id !=0')
            ->where('fvf_main_field_option_id', $arg['fvf_main_field_option_id'])
            ->where('deleted_at',0)
            ->get()
            ->row();
        if(!$conditionalOptions){
            return false;
        }
        return $conditionalOptions;
    }
    function getLinearNextSection_09022026($arg){
        $nextSection = $this->db->select('s.fvf_section_id')
            ->from('form_via_form_main_sections s')
            ->join('form_via_form_main_fields q','s.fvf_section_id = q.fvf_section_id')
            ->where('s.fvf_main_form_id',$arg['form_id'])
            ->where('q.is_conditional_section_qn',0)
            
            //Exclude sections which are already audited
            ->where('s.fvf_section_id NOT IN (SELECT fvf_section_id FROM form_via_form_main_audit_answers WHERE fvf_main_audit_id = '.$arg['audit_id'].' AND deleted_at = 0 AND is_draft_answer = 0)')
            
            //-- If s.fvf_section_id is in field_options.next_section_id, then check if the FIELD's section is in required_sections
            ->where("(
                CASE 
                    WHEN EXISTS (
                        SELECT 1 
                        FROM form_via_form_main_field_options fo
                        WHERE fo.next_section_id = s.fvf_section_id
                        AND fo.deleted_at = 0 
                        AND fo.next_section_id != 0
                        AND fo.next_section_id IS NOT NULL
                    )
                    THEN EXISTS (
                        SELECT 1 
                        FROM form_via_form_main_field_options fo
                        INNER JOIN form_via_form_main_fields f ON fo.fvf_main_field_id = f.fvf_main_field_id
                        INNER JOIN form_via_form_audit_required_sections rs ON f.fvf_section_id = rs.section_id
                        WHERE fo.next_section_id = s.fvf_section_id
                        AND fo.deleted_at = 0 
                        AND fo.next_section_id != 0
                        AND fo.next_section_id IS NOT NULL
                        AND rs.audit_id = '{$arg['audit_id']}'
                        AND rs.deleted_at IS NULL
                    )
                    ELSE 1 
                END
            ) = 1", null, false)

            //@kiran@03022026#conditionalsectionopen - Validate current_section id should not present in next_section_id of any options of this form
            ->where('s.fvf_section_id NOT IN (SELECT next_section_id FROM form_via_form_main_field_options WHERE next_section_id = s.fvf_section_id AND deleted_at = 0 AND next_section_id != 0 AND next_section_id IS NOT NULL)')
            
            ->where('s.deleted_at',0)
            ->where('q.deleted_at',0)
            ->order_by('s.order_sequence','ASC')
            ->limit(1)
            ->get()
            ->row();
        if(!$nextSection){
            return false;
        }
        return $nextSection;
    }
    function getLinearNextSection($arg)
    {
        $this->db->select('s.fvf_section_id')
            ->from('form_via_form_main_sections s')

            // Ensure section has at least one non-conditional field
            ->join(
                'form_via_form_main_fields q',
                'q.fvf_section_id = s.fvf_section_id 
                AND q.is_conditional_section_qn = 0 
                AND q.deleted_at = 0',
                'INNER'
            )

            ->where('s.fvf_main_form_id', $arg['form_id'])
            ->where('s.deleted_at', 0)

            // Exclude already audited sections
            ->where("
                NOT EXISTS (
                    SELECT 1
                    FROM form_via_form_main_audit_answers aa
                    WHERE aa.fvf_section_id = s.fvf_section_id
                    AND aa.fvf_main_audit_id = {$arg['audit_id']}
                    AND aa.deleted_at = 0
                    AND aa.is_draft_answer = 0
                )
            ", null, false)

            // Conditional next_section logic
            ->where("
                (
                    NOT EXISTS (
                        SELECT 1
                        FROM form_via_form_main_field_options fo
                        WHERE fo.next_section_id = s.fvf_section_id
                        AND fo.deleted_at = 0
                        AND fo.next_section_id IS NOT NULL
                        AND fo.next_section_id != 0
                    )
                    OR EXISTS (
                        SELECT 1
                        FROM form_via_form_main_field_options fo
                        JOIN form_via_form_main_fields f 
                            ON f.fvf_main_field_id = fo.fvf_main_field_id
                        JOIN form_via_form_audit_required_sections rs
                            ON rs.section_id = f.fvf_section_id
                        WHERE fo.next_section_id = s.fvf_section_id
                        AND fo.deleted_at = 0
                        AND fo.next_section_id IS NOT NULL
                        AND fo.next_section_id != 0
                        AND rs.audit_id = {$arg['audit_id']}
                        AND rs.deleted_at IS NULL
                    )
                )
            ", null, false)

            // Exclude sections referenced as next_section_id anywhere
            ->where("
                NOT EXISTS (
                    SELECT 1
                    FROM form_via_form_main_field_options fo2
                    WHERE fo2.next_section_id = s.fvf_section_id
                    AND fo2.deleted_at = 0
                    AND fo2.next_section_id IS NOT NULL
                    AND fo2.next_section_id != 0
                )
            ", null, false)

            ->order_by('s.order_sequence', 'ASC')
            ->limit(1);

        $result = $this->db->get()->row();
        // echo $this->db->last_query(); die();

        return $result ?: false;
    }
    //end@kiran@22012026#conditionalsectionopen

    //@kiran@05022026 - Improvement - Button URL : question_answer_id to be passed as a new parameter using question mark - Sample url https://web.dfos.co/hri/admin/data/model/data/edit/1?question_id=3433&&audit_id={audit_id}&question_answer_id={question_answer_id}
    public function getButtonURLquestionAnswerID($audit_dynamic_button){
        $url_audit_id = $audit_dynamic_button->linked_mainaudit_id ?? ($audit_dynamic_button->fvf_main_audit_id ?: 0);
        $url_contains_placeholders = strpos($audit_dynamic_button->url, "{audit_id}") !== false 
            && strpos($audit_dynamic_button->url, "question_id") !== false 
            && strpos($audit_dynamic_button->url, "{question_answer_id}") !== false;
        if ($url_contains_placeholders && $url_audit_id > 0) 
        {
            // Extract question_id from URL first
            $question_id = 0;
            if (preg_match('/[?&]question_id=(\d+)/', $audit_dynamic_button->url, $matches)) {
                $question_id = (int)$matches[1];
            }

            // Get question answer ID from database
            $buttonAnsData = $this->db->select("fvf_main_ans_id,answer")
                ->from("form_via_form_main_audit_answers")
                ->where("fvf_main_audit_id", $url_audit_id)
                ->where("fvf_main_field_id", $question_id)
                ->get()
                ->row();
            $question_answer_id = $buttonAnsData->answer ?? 0;
            
            if($question_answer_id !== ''){
                // Replace placeholders
                $audit_dynamic_button->url = str_replace(
                    ["{audit_id}", "{question_id}", "{question_answer_id}"],
                    [$url_audit_id, $question_id, $question_answer_id],
                    $audit_dynamic_button->url
                );
            }
        }
        return $audit_dynamic_button->url;
    }
    //end@kiran@05022026

    //@mitesh@29092026#acceptedAuditGate - My Forms lists only Accepted (workflow_approve_status = 1). Direct section/question URLs use the same rule.
    public function isDirectMyFormAuditAllowed($form, $isOpenUrl = false)
    {
        if (empty($form) || $isOpenUrl) {
            return true;
        }
        if ($this->isAuditTypeOutsideMyFormsList($form)) {
            return true;
        }
        //@mitesh@30092026#acceptedAuditGateHidden - Hidden (8) is allowed the same way as Accepted (1); other statuses stay blocked
        //@Nilesh@01102026#UATStatus - UAT (15) is listed in My Forms and can be opened the same way as Accepted (1)
        //@mitesh@01102026#uatAuditAllowed - Under UAT (15) is listed on My Forms and can be audited the same way as Accepted (1)
        $approveStatus = (int) ($form->workflow_approve_status ?? 0);
        return $approveStatus === 1 || $approveStatus === 8 || $approveStatus === 15;
    }

    //@mitesh@29092026#acceptedAuditGate - These forms are audited from their own flows and are excluded from My Forms on purpose
    private function isAuditTypeOutsideMyFormsList($form)
    {
        if (!empty($form->is_secondary)) {
            return true;
        }
        if (!empty($form->is_closure_form)) {
            return true;
        }
        if (!empty($form->is_schedule_audit_form)) {
            return true;
        }
        if (!empty($form->is_informationform)) {
            return true;
        }
        return false;
    }

    //@mitesh@09022026#WorflowVersioning
    public function isPreviousVesrionRejected($form_id)
    {
        $this->db->select('workflow_approve_status');
        $this->db->from($this->table_form_via_form_main_forms);
        $this->db->where('clone_reference_id', $form_id);
        $this->db->order_by('fvf_main_form_id', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        $data = $query->row();

        if($data && $data->workflow_approve_status == 2){
            return 1;
        }else{
            return 0;
        }
    }
    //@kiran@07042026#ncformoptionwise - Get all sections of a form
    public function get_nc_forms($array_arg)
    {
        return $this->db->select('fvf_main_form_id,fvf_main_form_name')
            ->from('form_via_form_main_forms')
            ->where('company_id', $array_arg['company_id'])
            ->where('module_id', $array_arg['module_id'])
            ->where('deleted_at', 0)
            ->where('(linked_main_form IS NULL OR linked_main_form = 0)')
            ->where('fvf_main_form_status', 0)
            ->where('is_closure_form', 1)
            ->get()
            ->result();
    }
    //end@kiran@07042026

    //@mitesh@16092026#MismatchPqcsViewReport - shared PQCS bold report URLs (same as MainQuestionController)
    public function pqcsStaticReports($arg)
    {
        $auditId = $arg['auditId'];
        $fvf_main_form_id = $arg['fvf_main_form_id'];
        $heroUrl = HERO_URL;
        $boldReportSite1URL = "https://xreport.dfos.co/reporting/site/site1";
        $heroUrl .= strpos($_SERVER['REQUEST_URI'], 'hero_qa') ? '/hero_qa' : '/dfos';

        if ($_SERVER['HTTP_HOST'] == 'dfos.heromotocorp.com') {
            $boldReportSite1URL = "https://dfosreport.heromotocorp.com/reporting/site/site1";

            return [
                "npd_pqcs1" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/84cc1323-11f3-4560-95e2-85b08b545508/Hero_moto_corp/NPD%20PQCS%201%20Live?audit_id_pcqs_1={$auditId}",
                "npd_pqcs2" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/f363e469-ae77-4bfb-b4d5-a0fd19d8db21/Hero_moto_corp/NPD%20PQCS%202%20Live?detail={$fvf_main_form_id}",
                "hero_pqcs1_sample" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/052d12fb-52e5-4b9f-9344-447f0984e069/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1={$auditId}",
                "PQCS_2_Satyam_Auto" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/e9724f89-7d43-4b18-bb0f-5b5307542b37/Hero_moto_corp/PQCS_2_Satyam_Auto?detail={$fvf_main_form_id}",
                "pqcs_combined_report" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/142581cb-683a-44ba-b785-ca700e486618/Hero_moto_corp/pqcs_combined_live?detail={$fvf_main_form_id}"
            ];
        }

        return [
            "npd_pqcs1" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/02ec7754-c15a-4863-8302-1eb4be96fc02/Hero_moto_corp/NPD%20PQCS%201%20Live?audit_id_pcqs_1={$auditId}",
            "npd_pqcs2" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/45edff10-e12c-455b-9363-c840b1ee1ae9/Hero_moto_corp/NPD%20PQCS%202%20Live?detail={$fvf_main_form_id}",
            "hero_pqcs1_sample" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/2557e4d9-9635-439d-a4db-1c9c860e825f/Hero_moto_corp/hero_pqcs1_sample?audit_id_pcqs_1={$auditId}",
            "PQCS_2_Satyam_Auto" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/72c90106-ccaa-4ef4-bb09-8f0646f8845e/Hero_moto_corp/PQCS_2_Satyam_Auto?detail={$fvf_main_form_id}",
            "pqcs_combined_report" => "https://{$heroUrl}/admin/bold-report/view?reporturl={$boldReportSite1URL}/reports/142581cb-683a-44ba-b785-ca700e486618/Hero_moto_corp/pqcs_combined_live?detail={$fvf_main_form_id}"
        ];
    }
    //end@mitesh@16092026

    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}
?> 
