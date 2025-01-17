<?php

Class AuditDatabaseModel extends CI_Model
{
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";
    protected $table_schedules = 'schedules';
    protected $table_audit_temp_image = "audit_temp_image";
    protected $table_checksheets = "checksheets";
    protected $table_departments = "departments";
    protected $table_locations = "locations";
    protected $table_questions = "questions";
    protected $table_view_audit_database = "view_audit_database";

    public function getDepartmentListAudited($user_data)
    {   
        $this->db->select("department_id,department_name");
        $this->db->where("department_id IN (SELECT department_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");

        if($user_data->user_role == 4){
            $this->db->where("plant_id IN (SELECT plant_id FROM plants WHERE site_id = '".$user_data->site_id."')");
        }else if($user_data->user_role == 5){
            $this->db->where('plant_id',$user_data->plant_id);
        }else if($user_data->user_role == 6){
           $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_data->user_id."')");
        }else if($user_data->user_role == 2){
           $this->db->where("plant_id IN (SELECT plant_id FROM plants WHERE site_id IN (SELECT site_id FROM sites where company_id = '".$user_data->company_id."'))");
        }

        $res = $this->db->get($this->table_departments);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    public function getLocationListDepartmentWise($department_id)
    {
        $this->db->select("location_id,location_name");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("location_id IN (SELECT location_id FROM checksheet_audits)");
        $this->db->where("department_id",$department_id);
        $res = $this->db->get($this->table_locations);

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }     
    }
    public function getChecksheetListDepartmentLocationWise($department_id,$location_id=null)
    {
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select("checksheet_id,checksheet_name");
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id = '".$department_id."' AND location_id = '".$location_id."') ");
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("module_id",$module_id);
        $res = $this->db->get($this->table_checksheets);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }  
    }

    public function AuditDatabaseFilter($user_data)
    {
        $this->db->select('*');
        
        if($user_data->checksheet_id){
            $this->db->where("ca.checksheet_id",$user_data->checksheet_id);
        }

        if($user_data->question_ids){
            $this->db->where_in("question_id",$user_data->question_ids);
        }

        if(isset($user_data->fromdate) && $user_data->fromdate !=''){
            $this->db->where("DATE(ca.created_at) BETWEEN '".$user_data->fromdate."' AND '".$user_data->todate."'");
        }else{
            $this->db->where("MONTH(ca.created_at)",date("m"));
        }
        
        $this->db->where("ca.module_id",$user_data->module_id);
        $this->db->where("ca.company_id",$user_data->company_id);

        $this->db->group_by("ca.question_id");
        $this->db->order_by("ca.section_id");
        
        $res = $this->db->get($this->table_view_audit_database." ca");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getChecksheetSubmittedRecordDate($user_data)
    {
        $sql = "SELECT ca.*,vad.company_id,vad.plant_id FROM checksheet_audits ca JOIN view_audit_database vad ON vad.checksheet_id = ca.checksheet_id WHERE 1=1 ";

        if($user_data->checksheet_id){
            $sql .= " AND ca.checksheet_id = ".$user_data->checksheet_id."";
        }

        if(isset($user_data->question_id) && $user_data->question_id !=null){
            $sql .=" AND ca.question_id = '".$user_data->question_id."'";
        }
        if(isset($user_data->audit_unique_id) && $user_data->audit_unique_id !=null){
            $sql .=" AND ca.audit_unique_id = '".$user_data->audit_unique_id."'";
        }
        if($user_data->fromdate !=''){
            $sql .=" AND (DATE(ca.created_at) BETWEEN '".$user_data->fromdate."' AND '".$user_data->todate."')";
        }else{
            $sql .=" AND (MONTH(ca.created_at) = '".date("m")."')";
        }

        $sql .= " AND vad.company_id = ".$user_data->company_id."";
        
        $sql .=" GROUP BY ca.audit_unique_id";

        $sql = $this->db->query($sql);

        if ($sql->num_rows() > 0)
        {
            return $sql->result();  
        }
        else
        {
            return "";
        } 
    }


    public function checkNumberNotOkRange($question_id,$answer)
    {
        $sql = $this->db->query("SELECT * FROM `questions` where question_id = '".$question_id."' AND is_number_range = 1 AND ".$answer." NOT BETWEEN number_min_range and number_max_range");
        
        if ($sql->num_rows() > 0)
        {
            return "yes";
        }
        else
        {
            return "";
        } 
    }


    //new functions 

    public function getOutOfValueOfTotalScore($audit_unique_id)
    {
        $this->db->select("SUM(scoring_max_range) as TotalMaxValue");
        $this->db->where("question_id IN (SELECT question_id FROM checksheet_audits WHERE audit_unique_id = '".$audit_unique_id."')");
        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->row()->TotalMaxValue;
        }
        else
        {
            return 0;
        }
    }

    
    public function checkAuditNotOkStatus($audit_unique_id)
    {
        $this->db->select("CASE WHEN ans_option_note = 'NotOk' THEN 'Deviation' ELSE 'All Ok' END as deviation_status");
        $this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->order_by("deviation_status = 'Deviation'","DESC");
        $res = $this->db->get($this->table_checksheet_audits);

        if ($res->num_rows() > 0)
        {
            /*$result = $res->result();
            foreach ($result as $key => $value) {
                if($value->deviation_status == "Deviation"){
                    $deviation_status = "Deviation";
                }
            }
            return isset($deviation_status) ? $deviation_status : "All Ok";*/
            return $res->row()->deviation_status;
        }
        else
        {
            return "";
        }
    }

    public function AuditListUniqueIdWise($audit_unique_id)
    {    
        $module_id = $this->session->userdata("is_user_logged_in")['module_id']; 

        $this->db->select('ca.*,check.checksheet_name,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,(CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status,ifnull(dp.department_name,"") as department_name,ifnull(la.location_name,"") as location_name')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id')
            ->join("departments dp", 'dp.department_id = ca.department_id',"LEFT")
            ->join("locations la", 'la.location_id = ca.location_id',"LEFT");
        
        $this->db->where("ca.audit_unique_id",$audit_unique_id);  

        $this->db->where("ca.module_id",$module_id);

        $this->db->group_by("ca.audit_id");
        $this->db->order_by("ca.created_at","DESC");

        $res = $this->db->get($this->table_checksheet_audits);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $data = array();

            foreach ($result as $key => $value) {

                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->firstname = $auditor_data !='' ? $auditor_data->firstname : "";
                $value->lastname = $auditor_data !='' ? $auditor_data->lastname : "";

                $approver_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);
                $value->approved_by = $approver_data !='' ? $approver_data->firstname." ".$approver_data->lastname : "";

                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->task_responsibility_id = $taskuser_data !='' ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";

                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    public function checkIsRepeatedNCQuestion($question_id)
    {
        //SELECT * FROM `checksheet_audits` where question_id = 57 AND is_repeated_nc = 1 ORDER BY audit_id DESC LIMIT 0,1
        
        $this->db->select("*");
        $this->db->where("question_id",$question_id);
        $this->db->where("is_repeated_nc",1);
        $this->db->order_by("created_at","DESC");
        $this->db->limit(1,0);
        $res = $this->db->get($this->table_checksheet_audits);
        
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }

    }

    public function getAnswerValueFromAudit($audit_unique_id)
    {
        $res = $this->db->query("SELECT SUM(qao.ans_option_value) as ans_option_value FROM checksheet_audits ca JOIN question_answer_options qao ON ca.question_id = qao.question_id AND ca.answer = qao.ans_option_name WHERE ca.audit_unique_id = '".$audit_unique_id."'");
        
        if($res->num_rows() > 0){
            return $res->row()->ans_option_value;
        }else{
            return 0;
        }
    }

    public function getSectionWiseScoreValue($audit_unique_id,$section_id){
        $res = $this->db->query("SELECT SUM(CASE WHEN answer_type = 'Radio' THEN is_scoring_value_comment WHEN answer_type = 'Scoring' THEN answer ELSE 0 END) as score FROM checksheet_audits WHERE audit_unique_id = '".$audit_unique_id."' AND section_id = ".$section_id."");
        if($res->num_rows() > 0){
            return $res->row()->score;
        }else{
            return 0;
        }
    }
}

?>