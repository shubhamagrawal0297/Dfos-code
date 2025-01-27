<?php

Class ChartModel extends CI_Model
{
    protected $table_checksheet_audits = 'checksheet_audits';
    protected $table_checksheets = 'checksheets';
    protected $table_checksheet_approvers = 'checksheet_approvers';
    protected $table_users = "users";

    public function __destruct() {
        $this->db->close();
    }
    
    public function getChecksheetWiseAuditCount()
    {
        //Get Checksheet wise total audit submmited 

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        
        $this->db->select('check.checksheet_name as name,count(DISTINCT ca.audit_unique_id) as total_audit')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');

        $this->db->where("check.company_id",$company_id);
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.checksheet_id IN (SELECT checksheet_id FROM  '.$this->table_checksheets.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.checksheet_id IN (SELECT checksheet_id FROM  '.$this->table_checksheets.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        $this->db->group_by("ca.checksheet_id");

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

    public function CheckSheetAuditListDashboard($user_data)
    {
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url().IMAGES_UPLOAD_DISPLAY_PATH."user_avatar_default.png";

        //$this->db->select('check.checksheet_name,ca.*,ur.firstname,ur.lastname,CASE WHEN ur.user_avatar !="" THEN CONCAT("'.$user_avatar.'", ur.user_avatar) ELSE "'.$user_avatar_default.'" END AS user_avatar,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,ca.checksheet_id,ifnull(CONCAT(apr.firstname," ",apr.lastname),"") as approved_by')

        $this->db->select('check.checksheet_name,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,ca.checksheet_id')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.checksheet_id IN (SELECT checksheet_id FROM  '.$this->table_checksheets.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.checksheet_id IN (SELECT checksheet_id FROM  '.$this->table_checksheets.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        if(isset($user_data->notok_list) && $user_data->notok_list !=''){
            $this->db->where("ca.ans_option_note","NotOk");
        }

        $this->db->where("check.company_id",$user_data->company_id);    

        //$this->db->where("ca.deleted_at",'0000-00-00 00:00:00');
        $this->db->group_by("ca.audit_id");

        $this->db->order_by("ca.created_at","DESC");

        $res = $this->db->get($this->table_checksheet_audits);

        //echo $this->db->last_query();die();
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();

            $data = array();
            
            foreach ($result as $key => $value) {

                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                
                if($auditor_data !=''){
                    
                    $value->firstname = $auditor_data->firstname;
                    $value->lastname = $auditor_data->lastname;
                    $value->user_avatar = $auditor_data->user_avatar !='' ? $user_avatar.$auditor_data->user_avatar : $user_avatar_default;

                    $approver_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);
                    $value->approved_by = $approver_data !='' ? $approver_data->firstname." ".$approver_data->lastname : "";

                    $data[] = $value;
                }
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getAuditViewList($audit_unique_id,$user_id,$typeview=null)
    {
        $this->db->where("audit_unique_id",$audit_unique_id);
        if($typeview ==null){
           //$this->db->where("user_id",$user_id);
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

    public function getChecksheetAnswerStatusType($question_id,$ans_option_name)
    {
        $audit_answer = $this->db->query("SELECT * FROM question_answer_options where question_id = '".$question_id."' AND ans_option_name = '".$ans_option_name."'");

        if ($audit_answer->num_rows() > 0)
        {
            return $audit_answer->row()->ans_option_note;
        }
        else
        {
            return "";
        } 
    }

    public function getChecksheetWiseNotOkPoints()
    {
        // Get Checkhseet wise Total NotOk Points

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        
        $this->db->select('check.checksheet_name as name,count(DISTINCT ca.audit_unique_id) as total_audit')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id');

        $this->db->where("check.company_id",$company_id);
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        $this->db->where("ca.ans_option_note",'NotOk');

        $this->db->group_by("ca.checksheet_id");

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

    public function getUserWiseAuditsCount()
    {
        // Get Total Audit Count User Wise

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        
        $this->db->select('CONCAT(ur.firstname," ",ur.lastname) as name,count(DISTINCT ca.audit_unique_id) as total_audit')
            ->from($this->table_checksheet_audits." ca")
            ->join("users ur", 'ca.user_id = ur.user_id');

        $this->db->where("ur.company_id",$company_id);
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        $this->db->group_by("ur.user_id");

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

    public function getUserWiseTaskAssignedTaskClosedCount()
    {
        // Get Total Task Assigned and Task closed count User Wise

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        
        $this->db->select('CONCAT(ur.firstname," ",ur.lastname) as name,count(CASE WHEN ca.task_responsibility_id !=0 THEN 1 end) as task_assigned_count,count(CASE WHEN ca.task_status =2 THEN 1 end) as task_closed_count')
            ->from($this->table_checksheet_audits." ca")
            ->join("users ur", 'ca.task_responsibility_id = ur.user_id');

        $this->db->where("ur.company_id",$company_id);
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("ca.task_responsibility_id !=",0);

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        $this->db->group_by("ca.task_responsibility_id");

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

    public function getUserWiseTaskAssignedByMeCount()
    {
        // Get Total Task Assigned Count User Wise

        $company_id = $this->session->userdata("company_data")['company_id'];
        $user_id = $this->session->userdata("is_user_logged_in")['USER_ID'];
        $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$user_id);
        
        $this->db->select('CONCAT(ur.firstname," ",ur.lastname) as name,count(CASE WHEN ca.task_responsibility_id !=0 THEN 1 end) as task_assigned_count')
            ->from($this->table_checksheet_audits." ca")
            ->join("users ur", 'ca.task_responsibility_id = ur.user_id');

        $this->db->where("ur.company_id",$company_id);
        $this->db->where("ca.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("ca.task_responsibility_id !=",0);

        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.')', NULL, FALSE);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('ca.user_id IN (SELECT user_id FROM  '.$this->table_users.' WHERE site_id = '.$user_data->site_id.' AND plant_id = '.$user_data->plant_id.')', NULL, FALSE);
        }

        $this->db->group_by("ca.task_responsibility_id");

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

    public function convertDataToGoogleChartData($data)
    {
        $newData = array();
        $firstLine = true;
        foreach ($data as $dataRow)
        {
            $dataRow = (array) $dataRow;
            if ($firstLine)
            {
                $newData[] = array_keys($dataRow);
                $firstLine = false;
            }
            if(isset($dataRow['total_audit'])){
                $dataRow['total_audit'] = intval($dataRow['total_audit']);   
            }
            if(isset($dataRow['task_assigned_count'])){
                $dataRow['task_assigned_count'] = intval($dataRow['task_assigned_count']);   
            }
            if(isset($dataRow['task_closed_count'])){
                $dataRow['task_closed_count'] = intval($dataRow['task_closed_count']);   
            }
            $newData[] = array_values($dataRow);
        }

        return $newData;
    }
}

?>