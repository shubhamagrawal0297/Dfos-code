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
        $this->db->order_by('created_at','DESC');
        $res = $this->db->get($this->table_form_via_form_main_forms);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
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
        
        $res = $this->db->query("SELECT fv.fvf_main_form_id,fv.fvf_main_form_name,fv.is_fvf_main_site,fv.is_fvf_main_plant,fv.is_fvf_main_area,fv.is_signature,fv.control_number,fv.fvf_main_type,fv.is_section_wise_audit FROM $this->table_form_via_form_main_forms fv WHERE company_id = '".$array_arg['company_id']."' AND module_id = '".$array_arg['module_id']."' AND deleted_at = '0000-00-00 00:00:00' AND (fv.assigned_users IS NULL OR fv.assigned_users = '' OR FIND_IN_SET('".$array_arg['user_id']."', fv.assigned_users)) AND (is_schedule_audit_form IS NULL OR is_schedule_audit_form = 0) AND is_fvfmain_only_access_qrcode = 0 ORDER BY fv.created_at DESC");
        if (!$res->num_rows() > 0){
            return array();
        }
        $result = $res->result();
        $data = array();
        foreach($result as $value):
            
            $lastauditq = $this->db->query("SELECT created_at FROM form_via_form_main_audits WHERE fvf_main_form_id = ".$value->fvf_main_form_id." AND deleted_at = '0000-00-00 00:00:00' ORDER BY created_at DESC LIMIT 0,1");
            $lastaudit_data = $lastauditq->num_rows() > 0 ? $lastauditq->row() : "";
            $value->last_audited_date = $lastaudit_data->created_at ?? "";

            $value->fvf_section_id = "";
            if($value->is_section_wise_audit):
                $fvf_section_data = $this->FormViaFormMainModel->getMainFormSectionListApi(array("fvf_main_form_id"=>$value->fvf_main_form_id,"is_first"=>1));
                $value->fvf_section_id = $fvf_section_data->fvf_section_id ?? "";
            endif;
            $data[] = $value;
            
        endforeach;
        return $data;
    }

    public function getMainFormDetailApi($fvf_main_form_id){
        $res = $this->db->query("SELECT fv.fvf_main_form_id,fv.fvf_main_form_name,fv.is_fvf_main_site,fv.is_fvf_main_plant,fv.is_fvf_main_area,fv.is_signature,fv.control_number,fv.fvf_main_type,fv.is_section_wise_audit,fv.module_id FROM $this->table_form_via_form_main_forms fv WHERE fvf_main_form_id = '".$fvf_main_form_id."'");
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
        $this->db->select("fvf_main_field_option_id,fvf_main_field_type,fvf_main_field_option_name,fvfmain_optionworkflow_users,is_notok_flag,fvf_main_field_option_image,is_option_remark_required,enable_color_code_flag,is_color_flag");
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $res = $this->db->get($this->table_form_via_form_main_field_options);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getMainAuditListApi_23112022($array_arg)
    {
        $this->db->select('fa.user_id,fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.approve_status,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,fa.approver_remark,fvf.fvf_form_main_question,fvf.is_display_resource,fvf.approver_users,fvf.fvf_form_main_image_question,fa.is_draft_save,fa.resource_id,fa.proxy_date,fa.audit_duration,fa.form_unique_number')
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
            $this->db->where("(fvf.fvf_main_form_name LIKE '%".$array_arg['filter_search']."%' OR fa.form_unique_number = '".$array_arg['filter_search']."')");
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

    public function getMainAuditListApi($array_arg)
    {
        $subq = $this->db->query("SELECT GROUP_CONCAT(DISTINCT assigned_users) as sub_users FROM `form_via_form_sub_forms` WHERE module_id = ".$array_arg['module_id']." AND deleted_at = '0000-00-00 00:00:00'");
        $sub_users = $subq->num_rows() > 0 ? $subq->row()->sub_users : "";

        $this->db->select('user_id,fvf_main_audit_id,fvf_main_form_id,created_at,approve_status,(CASE WHEN approve_status = 0 THEN "Pending" WHEN approve_status = 1 THEN "Approved" ELSE "Rejected" END) as approve_status_name,approver_remark,is_draft_save,resource_id,proxy_date,audit_duration,form_unique_number');
        $this->db->from($this->table_form_via_form_main_audits);
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("nc_id",NULL);
        $this->db->where("alarm_notification_id",0);
        if($array_arg['user_role'] && $array_arg['user_role'] == 3){
            //$this->db->where("(FIND_IN_SET(".$array_arg['user_id'].",(SELECT GROUP_CONCAT(assigned_users) FROM form_via_form_sub_forms WHERE fvf_main_form_id = form_via_form_main_audits.fvf_main_form_id)) OR user_id = ".$array_arg['user_id'].")");
            $sub_q = "(user_id = ".$array_arg['user_id']."";
            if($sub_users):
                $sub_q .=" OR FIND_IN_SET('".$array_arg['user_id']."','".$sub_users."')";
            endif;
            $sub_q .=")";
            $this->db->where($sub_q);
        }
        if($array_arg['filter_search']){
            $this->db->where("(form_unique_number = '".$array_arg['filter_search']."')");
            $this->db->where("is_draft_save !=",1);
        }
        $this->db->order_by("created_at","desc");
        if(!$array_arg['filter_search']):
            $this->db->limit(50);
        endif;
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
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
                    $this->NotificationModel->sendNotificationToFVFsubFormUsers($array_noti);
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
                    $res = $this->EmailModel->sendEmail($email,null,$subject,$message);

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
        $this->db->select("fvf_main_ans_id,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,answer,answer_image,answer_remark,fvf_section_id,fvf_section_name,task_responsibility_id,workflow_userids,user_id,answer_number_value,is_hide_question,is_value,task_status,is_nc_marked");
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
        $this->db->select("mfa.fvf_main_field_id as question_id,mfa.fvf_main_field_name as question_name,mfa.answer,mfa.fvf_main_ans_id,mfa.task_responsibility_id,mfa.task_target_date,mfa.task_status,mfa.task_completion_date,mfa.task_remark,mfa.nc_remark,mfa.is_nc_marked,mfa.answer_remark,mfa.task_responsibility_id,CASE WHEN mfa.task_status = 0 THEN 'Pending' WHEN mfa.task_status = 1 THEN 'Pending' WHEN mfa.task_status = 2 THEN 'Completed' WHEN mfa.task_status = 3 THEN 'Hold' ELSE '' END as task_status_name,CASE WHEN mfa.task_target_date = '0000-00-00' THEN '' ELSE mfa.task_target_date END as task_target_date,CASE WHEN mfa.task_completion_date = '0000-00-00' THEN '' ELSE mfa.task_completion_date END as task_completion_date,mfa.workflow_type,mfa.workflow_userids,mfa.task_completion_image,mfa.task_completion_at,mfa.answer_remark,mfa.fvf_section_name,mfa.is_nc_hold");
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

        if($arg['user_type'] != 'Approver'){
            return 0;
        }
        $approve_stage_check = "";
        if(!$arg['is_stage1_completed']){
            $approve_stage_check = " AND approval_sequence IS NULL";
        }
        $check_area = $this->db->query("SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."' AND area_id = '".$arg['area_id']."' ".$approve_stage_check."");
        if($check_area->num_rows() > 0){
            return 1;
        }
        /*$approver_users = $arg['approver_users'] ? array_filter(explode(',',$arg['approver_users'])) : '';
        if($approver_users && in_array($approver_users,$arg['user_id'])) {
            return 1;
        }*/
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
        $this->db->select("material_id as fvf_main_field_option_id,material_name as fvf_main_field_option_name,'Material' as fvf_main_field_type");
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
    public function getOptQuesOptions($question_id,$type)
    {
        $this->db->select('*');
        $this->db->where("opt_question_id", $question_id);
        $this->db->where("answer_type",$type);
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
    public function getFvFOptionAuditListApi($fvf_main_ans_id){
        $path = site_url()."uploads/form_via_form/answer_images/";
        $this->db->select("*,CASE WHEN (answer_type = 'Image' AND fvf_main_op_quest_answer !='') THEN CONCAT('".$path."','',fvf_main_op_quest_answer) ELSE fvf_main_op_quest_answer END as fvf_main_op_quest_answer");
        $this->db->where("fvf_main_ans_id", $fvf_main_ans_id);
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
        $this->db->select("fvf_section_id,fvf_section_id as section_id,fvf_section_name,fvf_section_name as section_name,is_repeat_section,is_hide_section,order_sequence,fvf_main_form_id,openurl_qr_code,open_url_status,nc_form_open_url");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($fvf_section_id){
            $this->db->where("fvf_section_id",$fvf_section_id);
            $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$fvf_main_form_id.")");
        }
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get("form_via_form_main_sections");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function fvfQuestionListSectionWise($fvf_main_form_id,$section_id){
        $this->db->select("*,fvf_section_id as section_id,fvf_main_field_id as question_id,fvf_main_field_name as question_name,fvf_main_field_type as answer_type");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("fvf_section_id",$section_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_form_via_form_main_fields);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getMainFieldOptionsNew($fvf_main_field_id){
        $this->db->select('*,fvf_main_field_option_id as ans_option_id,fvf_main_field_type as answer_type,fvf_main_field_option_name as ans_option_name');
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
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
        $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND deleted_at = '0000-00-00 00:00:00')");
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
    
    public function checkAuditedSections($array_arg){
        $res = $this->db->query("SELECT count(DISTINCT fvf_section_id) as total_audited_section FROM $this->table_form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' UNION ALL SELECT count(DISTINCT fvf_section_id) as total_section FROM form_via_form_main_sections WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND is_hide_section = 0 AND deleted_at = '0000-00-00 00:00:00' AND fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND deleted_at = '0000-00-00 00:00:00') ");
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
          CURLOPT_HTTPHEADER => array(
            "Content-Type: application/json",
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
                    "fvf_main_field_option_id"=>"1",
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
        $this->db->select("material_id,material_name,initial_quantity");
        $this->db->where("material_name",$array_arg['material_name']);
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("materials_new");
        if ($res->num_rows() > 0){
            return $res->row();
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
                        $res = $this->EmailModel->sendEmail($email,null,$subject,$message_email);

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
        $this->db->select("answer");
        $this->db->where("fvf_main_field_id",$array_arg['fvf_main_field_id']);
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row()->answer;
        }else{
            return "";
        }
    }

    public function generateAuditQr($qrdata){ 
        $codeContents = json_encode($qrdata);
        $imagedir = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/";
        $image_name = "qrcodeaudit_".$qrdata['fvf_main_audit_id'].".png";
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
        
        $query = $this->db->query("SELECT * FROM (SELECT fvf_main_ans_id as fvf_main_field_option_id,GROUP_CONCAT(DISTINCT(answer) SEPARATOR '-') as fvf_main_field_option_name FROM form_via_form_main_audit_answers WHERE (answer !='') ".$filtecheck." AND fvf_main_field_id IN (".$array_arg['linked_question_id'].") AND deleted_at = '0000-00-00 00:00:00' GROUP BY fvf_main_audit_id) as x group by fvf_main_field_option_name");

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
        
        $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("deleted_at"=>"0000-00-00 00:00:00","fvf_main_field_id"=>$arg['fvf_main_field_id']),"fvf_main_field_name,fvf_main_field_info,fvf_main_field_info2,fvf_main_field_info3,fvf_main_field_info4,fvf_main_field_info5")[0] ?? "";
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

        $this->db->select("fvf_main_ans_id,answer,fvf_main_field_type,fvf_main_field_name,fvf_main_field_id,is_value as answer_material_value,is_nc_marked,task_responsibility_id,task_target_date,task_status,(SELECT `is_nc_flag` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `is_nc_flag`,(SELECT `is_answer_remark` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `is_answer_remark`, (SELECT `is_countermeasure_required` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `is_countermeasure_required`, (SELECT `is_targetdate_required` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `is_targetdate_required`, (SELECT `show_external_view_flag` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `show_external_view_flag`,(SELECT `answer_remark` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `answer_remark`,(SELECT `image_attachment` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `image_attachment`,(SELECT `answer_image` FROM `form_via_form_main_fields` WHERE `fvf_main_field_id` = form_via_form_main_audit_answers.fvf_main_field_id) as `answer_image`");
        $this->db->where("fvf_main_ans_id",$arg['fvf_main_ans_id']);
        $this->db->limit(1);
        $res = $this->db->get("form_via_form_main_audit_answers");
        
        if(!$res->num_rows() > 0){
            return false;
        }

        $data = $res->row();

        $question_data = $this->Sitefunction->fetchData("form_via_form_main_fields",array("fvf_main_field_id"=>$data->fvf_main_field_id))[0] ?? "";

        $data->scoring_min_range = $question_data->scoring_min_range;
        $data->scoring_max_range = $question_data->scoring_max_range;
        $data->scoring_step_range = $question_data->scoring_step_range;
        $data->is_value = $question_data->is_value;

        $field_options = $this->FormViaFormMainModel->getMainFieldOptionsApi($question_data->fvf_main_field_id);
                    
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
        
        $data->field_options = $field_options ?? array();

        return $data;

    }

    /* clone audit */
    public function cloneAnswerData($arg){
        $answer_data = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",$arg,"answer,is_value,answer_remark,task_responsibility_id,nc_remark,task_target_date,answer_image,fvf_main_field_type,is_nc_marked,fvf_main_ans_id,fvf_main_field_option_id,is_improvement,is_rnc,answer_number_value,is_nc_hold")[0] ?? (object)array();
        if(!$answer_data){
            return $answer_data;
        }
        
        $answer_data->answer_attachment_url = "";
        if($answer_data->fvf_main_field_type == "Attachment"){
            $answer_data->answer_attachment_url = $answer_data->answer ?  site_url()."uploads/form_via_form/answertype_attachment/".$answer_data->answer : "";
        }

        $answer_data->answer_multiple_image_url = "";
        if($answer_data->fvf_main_field_type == "MultipleImage" && $answer_data->answer){
            $answer_ex = explode(',',$answer_data->answer);
            $answer_multi = array();
            foreach($answer_ex as $multi_img):
                $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                if(file_exists($image_url_multi)):
                    $answer_multi[] = site_url().$image_url_multi;
                endif;
            endforeach;
            $answer_data->answer_multiple_image_url = implode(',',$answer_multi);
        }
        $answer_data->answer_image_url = "";
        if($answer_data->answer_image):
            $answer_image_ex = explode(',',$answer_data->answer_image);
            $answer_multi = array();
            foreach($answer_image_ex as $multi_img):
                $image_url_multi = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/answer_images/".$multi_img;
                if(file_exists($image_url_multi)):
                    $answer_multi[] = site_url().$image_url_multi;
                endif;
            endforeach;
            $answer_data->answer_image_url = implode(',',$answer_multi);
        endif;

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
        $this->db->select("global_tag_id,global_tag_name");
        $this->db->where("module_id",$arg['module_id']);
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
        $res = $this->db->query("SELECT count(fvf_main_field_id) as total_audited FROM $this->table_form_via_form_main_audit_answers WHERE fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."' UNION ALL SELECT count(fvf_main_field_id) as total FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND is_hide_question = 0 AND deleted_at = '0000-00-00 00:00:00'");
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
}

?>