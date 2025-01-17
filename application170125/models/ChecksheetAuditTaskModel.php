<?php

Class ChecksheetAuditTaskModel extends CI_Model
{
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";

    public function __destruct() {  
        $this->db->close();  
    }
    
    public function getChecksheetTaskByMeList($user_data)
    {
        /*,(CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status,*/
        $this->db->select('check.checksheet_name,ca.audit_id,ca.audit_unique_id,ca.task_status,ca.created_at,ca.checksheet_id,concat(ca.task_target_date," 00:00:00") as target_at,ca.user_id,ca.task_responsibility_id')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');
        $this->db->where("ca.user_id",$user_data->user_id);
        $this->db->where("ca.ans_option_note","NotOk");
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("check.module_id",$user_data->module_id);   
        $this->db->group_by("ca.audit_unique_id");
        $this->db->order_by("ca.created_at","DESC");
        $res = $this->db->get($this->table_checksheet_audits);
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else
        {
            return false;
        }
    }

    /*public function getChecksheetTaskToMeList($user_data)
    {
        $this->db->select('check.checksheet_name,ca.audit_id,ca.audit_unique_id,ca.task_status,ca.created_at,concat(ca.task_target_date," 00:00:00") as created_at,ca.user_id,ca.checksheet_id')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');
        $this->db->where("ca.ans_option_note","NotOk");
        $this->db->where("(ca.task_responsibility_id = $user_data->user_id OR ca.cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $user_data->user_id) OR find_in_set(".$user_data->user_id.",check.checksheet_workflow_users) )");//workflow
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');
        if(isset($user_data->module_id)){
            $this->db->where("check.module_id",$user_data->module_id);   
        }
        if(isset($user_data->today)){
            $this->db->where('date_format(ca.created_at,"%Y-%m-%d")', 'CURDATE()', FALSE);
        }
        if(isset($user_data->date) && $user_data->date){
            $this->db->where('DATE(ca.task_target_date)', $user_data->date);
        }
        $this->db->group_by("ca.audit_unique_id");
        $this->db->order_by("ca.created_at","DESC");
        $res = $this->db->get($this->table_checksheet_audits);
        
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return false;
        }
    }*/

    public function getChecksheetTaskToMeList($user_data)
    {
        $sql = "SELECT ch.checksheet_name,ca.audit_id,ca.audit_unique_id,ca.task_status,ca.created_at,ca.user_id,ca.checksheet_id,ch.checksheet_main_question,ca.task_target_date,ca.approve_status,ch.checksheet_approvers FROM checksheet_audits as ca JOIN checksheets as ch ON ca.checksheet_id = ch.checksheet_id WHERE ca.ans_option_note = 'NotOk' AND ca.deleted_at = '0000-00-00 00:00:00' AND (ca.task_responsibility_id = $user_data->user_id OR ca.cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $user_data->user_id) OR find_in_set(".$user_data->user_id.",ch.checksheet_workflow_users) OR ca.ans_option_id IN (SELECT ans_option_id FROM question_answer_options WHERE find_in_set(".$user_data->user_id.",workflow_usersids) ) ) ";

        if(isset($user_data->module_id)){
            $sql .=" AND ch.module_id = ".$user_data->module_id."";  
        }
        if(isset($user_data->today)){
            $sql .=" AND date_format(ca.created_at,'%Y-%m-%d') = CURDATE()";
        }
        if(isset($user_data->date) && $user_data->date){
            $sql .=" AND DATE(ca.task_target_date) = '".$user_data->date."'";
        }
        
        $sql .=" GROUP BY ca.audit_unique_id ORDER BY ca.created_at DESC";

        $res = $this->db->query($sql);

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return false;
        }
    }

    public function getAuditViewTaskList($audit_unique_id,$user_id,$task_to_me,$typeview=null)
    {
        $this->db->select('*,(CASE WHEN task_status = 0 THEN "Pending" WHEN task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status');
        $this->db->where("audit_unique_id",$audit_unique_id);
        if($typeview !=null && $typeview == 'notokview'){
           $this->db->where("ans_option_note","NotOk");
        }
        if($task_to_me !=null && $task_to_me !='' && $task_to_me == 'yes'){
            //$this->db->where("task_responsibility_id",$user_id);
            //$this->db->where("(task_responsibility_id = $user_id OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $user_id) )");//workflow
            $this->db->where("(task_responsibility_id = $user_id OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $user_id) OR checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$user_id.",checksheet_workflow_users) ) OR ans_option_id IN (SELECT ans_option_id FROM question_answer_options WHERE find_in_set(".$user_id.",workflow_usersids) ) )");//workflow
        }
        $res = $this->db->get($this->table_checksheet_audits);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }  
    }

    public function getResponsibilityUserList($user_data)
    {    
        
        $this->db->select("CONCAT(firstname,' ',lastname) as name,user_id");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $this->db->where("site_id",$user_data->site_id);
        $this->db->where("plant_id",$user_data->plant_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get($this->table_users);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function checkAuditTaskStatus($audit_unique_id,$task_responsibility_id=null)
    {
        $this->db->select('GROUP_CONCAT(task_status) as task_status');
        $this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->where("ans_option_note","NotOk");
        if($task_responsibility_id !=null){
            
            //$this->db->where("task_responsibility_id",$task_responsibility_id);
            //$this->db->where("(task_responsibility_id = $task_responsibility_id OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $task_responsibility_id) )"); //workflow
            
            $this->db->where("(task_responsibility_id = $task_responsibility_id OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = $task_responsibility_id) OR checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$task_responsibility_id.",checksheet_workflow_users) ) OR ans_option_id IN (SELECT ans_option_id FROM question_answer_options WHERE find_in_set(".$task_responsibility_id.",workflow_usersids) ) )"); //workflow
        }
        $res = $this->db->get($this->table_checksheet_audits);
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }  
    }

    public function getAuditPendingTaskCount($array_arg){
        $query = $this->db->query("SELECT count(audit_id) as task_status FROM checksheet_audits WHERE (task_status = 0 OR task_status = 1) AND checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE module_id = ".$array_arg['module_id'].") AND ans_option_note = 'NotOk' AND (task_responsibility_id = ".$array_arg['user_id']." OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = ".$array_arg['user_id'].") OR checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$array_arg['user_id'].",checksheet_workflow_users) ) OR ans_option_id IN (SELECT ans_option_id FROM question_answer_options WHERE find_in_set(".$array_arg['user_id'].",workflow_usersids) ) )");
        //echo $this->db->last_query();die();
        if($query->num_rows() > 0){
            return $query->row()->task_status;
        }else{
            return "0";
        }
    }

    public function checkTaskAssignedToUser($array_arg){
        $this->db->select('audit_id');
        $this->db->where("audit_id",$array_arg['audit_id']);
        $this->db->where("ans_option_note","NotOk");
        $this->db->where("(task_responsibility_id = ".$array_arg['user_id']." OR cw_unique_id IN (SELECT cw_unique_id FROM checksheet_workflows WHERE user_id = ".$array_arg['user_id'].") OR checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$array_arg['user_id'].",checksheet_workflow_users) ) OR ans_option_id IN (SELECT ans_option_id FROM question_answer_options WHERE find_in_set(".$array_arg['user_id'].",workflow_usersids) ) )"); //workflow
        $res = $this->db->get($this->table_checksheet_audits);
        if ($res->num_rows() > 0){
            return 1;
        }else{
            return 0;
        }  
    }

}

?>