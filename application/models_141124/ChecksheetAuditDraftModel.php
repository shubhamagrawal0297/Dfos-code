<?php

Class ChecksheetAuditDraftModel extends CI_Model
{
    protected $table_checksheet_audit_drafts = 'checksheet_audit_drafts';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";
    protected $table_questions = "questions";

    public function __destruct() {  
        $this->db->close();  
    }
    
    public function getChecksheetAuditDraft($user_data,$typeview=null)
    {
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";

    	$this->db->select('check.checksheet_name,check.is_section_wise_audit,ca.audit_id,ca.audit_unique_id,ca.created_at,ca.department_id,ca.location_id,ca.checksheet_id')
            ->from($this->table_checksheet_audit_drafts." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');

        if($user_data->user_role == 4){ // Site Admin
            //$this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
            $this->db->where("ca.user_id",$user_data->user_id);    
        }else if($user_data->user_role == 5){ // Plant Admin
            //$this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
            $this->db->where("ca.user_id",$user_data->user_id);    
        }else{
            $this->db->where("ca.user_id",$user_data->user_id);    
        }

        if(isset($user_data->module_id)){
            $this->db->where("check.module_id",$user_data->module_id);
        }

        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00')
            ->group_by("ca.audit_unique_id");

        $this->db->order_by("ca.created_at","DESC");

        $res = $this->db->get($this->table_checksheet_audit_drafts);

        //echo $this->db->last_query();die();
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            $data = array();

            foreach ($result as $key => $value) {

                $value->firstname = $user_data->firstname;
                $value->lastname = $user_data->lastname;
                $value->user_avatar = $user_data->user_avatar !='' ? $user_avatar.$user_data->user_avatar : $user_avatar_default;
                
                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    public function checkQuestionInDraft($audit_unique_id,$question_id)
    {
    	$this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->where("question_id",$question_id);
        $res = $this->db->get($this->table_checksheet_audit_drafts);
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }  
    }	

    public function checkDraftAuditSectionCount($audit_unique_id,$checksheet_id)
    {
        $res = $this->db->query("SELECT count(DISTINCT section_id) as total_audited_section FROM $this->table_checksheet_audit_drafts WHERE audit_unique_id = '".$audit_unique_id."' UNION ALL SELECT count(DISTINCT section_id) as total_section FROM $this->table_questions WHERE checksheet_id = '".$checksheet_id."' AND deleted_at = '0000-00-00 00:00:00' AND question_status = 0");
        
        if ($res->num_rows() > 0)
        {
            $data_res = $res->result();

            if(isset($data_res[0]) && $data_res[0]->total_audited_section > 0){

                $total_audit = isset($data_res[0]) ? $data_res[0]->total_audited_section : 0;
                $total_question_section = isset($data_res[1]) ? $data_res[1]->total_audited_section : 0;

                if($total_audit == $total_question_section){

                    $res_q = $this->db->query("SELECT count(question_id) as total_audited_question FROM $this->table_checksheet_audit_drafts WHERE audit_unique_id = '".$audit_unique_id."' UNION ALL SELECT count(question_id) as total_question FROM $this->table_questions WHERE checksheet_id = '".$checksheet_id."' AND deleted_at = '0000-00-00 00:00:00' AND question_status = 0");
                        
                    if ($res_q->num_rows() > 0)
                    {
                        $data_res_q = $res_q->result();
                        
                        $total_audited_question = isset($data_res_q[0]) ? $data_res_q[0]->total_audited_question : 0;
                        $total_question = isset($data_res_q[1]) ? $data_res_q[1]->total_audited_question : 0;

                        if($total_audited_question == $total_question){
                            return "yes";
                        }else{
                            return "";
                        }
                    }
                    else
                    {
                        return "";
                    }
                    
                }else{
                    return "";
                }

            } else{
                return "";
            }
        }
        else
        {
            return "";
        }
    }

    function getTotalScoreForDraftAudit($audit_unique_id)
    {
        $res = $this->db->query("SELECT total_score FROM `checksheet_audit_drafts` WHERE audit_unique_id = ".$audit_unique_id." GROUP BY section_id");
        if ($res->num_rows() > 0) {
            $total_score= 0;
            foreach ($res->result() as $key => $value) {
                $total_score += $value->total_score;
            }
            return $total_score;
        }else{
            return 0;
        }
    }

    public function insertDraftTableDataInAuditTable($array_arg)
    {
        $this->db->where("audit_unique_id",$array_arg['audit_unique_id']);
        $res = $this->db->get($this->table_checksheet_audit_drafts);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $notok_question = "";

            $total_score = $this->getTotalScoreForDraftAudit($array_arg['audit_unique_id']);
            
            foreach ($result as $key => $value) {
                
                $insert_array = array(
                    "audit_unique_id"=>$value->audit_unique_id,
                    "user_id"=>$value->user_id,
                    "module_id"=>$value->module_id,
                    "checksheet_id"=>$value->checksheet_id,
                    "section_id"=>$value->section_id,
                    "department_id"=>$value->department_id,
                    "location_id"=>$value->location_id,
                    "section_name"=>$value->section_name,
                    "question_id"=>$value->question_id,
                    "question_name"=>$value->question_name,
                    "answer_type"=>$value->answer_type,
                    "answer"=>$value->answer,
                    "schedule_id"=>$value->schedule_id,
                    "answer_remark"=>$value->answer_remark,
                    "is_value_comment"=>$value->is_value_comment,
                    "answer_image"=>$value->answer_image,
                    "answer_description"=>$value->answer_description,
                    "approve_status"=>0,
                    "ans_option_note"=>$value->ans_option_note,
                    "total_score"=>$total_score,
                    "audit_image"=>$value->audit_image,
                    "is_scoring_value_comment"=>$value->is_scoring_value_comment,
                    "task_responsibility_id"=>$value->task_responsibility_id,
                    "task_target_date"=>$value->task_target_date ? $value->task_target_date : '',
                    "task_counter_measure"=>$value->task_counter_measure,
                    "task_created_at"=>$value->task_created_at ? $value->task_created_at : '',
                    "task_status"=>$value->task_status,
                    "created_at"=>CURRENT_DATETIME,
                    "updated_at"=>CURRENT_DATETIME,
                );

                $insert_array['schedule_id'] = $array_arg['schedule_id'];

                $created_time = date("H:i:s",strtotime(CURRENT_DATETIME));
                if(isset($array_arg['schedule_date']) && $array_arg['schedule_date'] !=null && $array_arg['schedule_date'] !=''){
                    $created_at = $array_arg['schedule_date']." ".$created_time;
                }else{
                    $created_at = CURRENT_DATETIME;
                }

                $insert_array['created_at'] = $created_at;
                $insert_array['updated_at'] = $created_at;

                $inserted_id = $this->Sitefunction->insertData("checksheet_audits",$insert_array);

                if($value->ans_option_note == 'NotOk'){
                    $notok_question = "yes";
                }
            }

            if(isset($array_arg['user_data']) && $array_arg['user_data'] !=''){
                /* Notification for all approver */
                $noti_arg = array("audit_unique_id"=>$array_arg['audit_unique_id'],"user_id"=>$array_arg['user_id'],"checksheet_id"=>$array_arg['checksheet_id'],"name"=>$array_arg['user_data']->firstname." ".$array_arg['user_data']->lastname);
                $this->NotificationModel->checksheetAuditApproverNotificationSend($noti_arg);
                /* end */
            }

            if($inserted_id !=''){
                $this->Sitefunction->deleteData("checksheet_audit_drafts","audit_unique_id",$array_arg['audit_unique_id']);
            }
            
            return array("notok_question"=>$notok_question);
        }
        else
        {
            return false;
        }  
    }

    public function deleteDraftOldData($audit_unique_id,$section_id)
    {
        $this->db->where("section_id", $section_id);
        $this->db->where("audit_unique_id", $audit_unique_id);
        return $this->db->delete($this->table_checksheet_audit_drafts);
    }

}

?>