<?php

Class CronJobModel extends CI_Model
{
	public function getTaskToMeListForCurrentDate($target_date)
	{
		//SELECT * FROM `checksheet_audits` where task_target_date = '2019-07-15' AND task_status !=2

        $this->db->where('task_target_date', $target_date);
        $this->db->where("task_status !=",2);
        $res_result = $this->db->get("checksheet_audits");

        if ($res_result->num_rows() > 0)
        {
            return $res_result->result();
        }
        else
        {
            return false;
        }
	}

	public function getScheduledUserList($date)
	{
		$res_result = $this->db->query("SELECT * FROM users where user_id IN (SELECT user_id FROM schedules WHERE schedule_date <= '".$date."') AND company_id IN (SELECT company_id FROM companies where email_subscribe = 1)");
		
        if ($res_result->num_rows() > 0)
        {
            return $res_result->result();
        }
        else
        {
            return false;
        }
	}

    public function getUserWiseTaskList($date,$plant_id=null)
    {
        /*$this->db->select("ca.*,CONCAT(ur.firstname,' ',ur.lastname) as auditor_name");
        $this->db->from("checksheet_audits ca");
        $this->db->join("users ur","ca.user_id = ur.user_id");
        $this->db->where('(ca.task_target_date >= "'.$date.'")');
        $this->db->where('(ca.task_target_date <= DATE(NOW()) + INTERVAL 5 MONTH)');
        $this->db->where("ca.task_status",1);
        $this->db->where("(ur.company_id IN (SELECT company_id FROM companies where email_subscribe = 1))");
        $this->db->where("ca.deleted_at","0000-00-00 00:00:00");

        if($plant_id !=null && $plant_id !=''){
            $this->db->where("ur.plant_id",$plant_id);
        }
        
        $this->db->group_by("ca.audit_id");
        $res_result = $this->db->get("checksheet_audits");*/

        $this->db->select("*");
        $this->db->where('(task_target_date >= "'.$date.'")');
        $this->db->where('(task_target_date <= DATE(NOW()) + INTERVAL 5 MONTH)');
        $this->db->where("task_status",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_result = $this->db->get("checksheet_audits");

        if ($res_result->num_rows() > 0)
        {
            $result = $res_result->result();

            $data = array();

            foreach ($result as $key => $value) {

                $user_data = $this->getTaskUserDetail($value->user_id,$plant_id);

                if($user_data !=''){
                    $value->auditor_name = $user_data->auditor_name;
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
    
    function getTaskUserDetail($user_id,$plant_id=null)
    {
        

        $this->db->select("CONCAT(firstname,' ',lastname) as auditor_name");
        $this->db->where("(company_id IN (SELECT company_id FROM companies where email_subscribe = 1))");
        $this->db->where("user_id",$user_id);
        if($plant_id !=null && $plant_id !=''){
            $this->db->where("plant_id",$plant_id);
        }
        $res_result = $this->db->get("users");
        
        if ($res_result->num_rows() > 0)
        {
            return $res_result->row();
        }
        else
        {
            return false;
        }
    }

    public function getPlantAdminList()
    {
        

        $this->db->where('user_role', 5);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        //$this->db->where("(plant_id IN (SELECT plant_id FROM plants where deleted_at = '0000-00-00 00:00:00'))");

        $res_result = $this->db->get("users");

        if ($res_result->num_rows() > 0)
        {
            $result = $res_result->result();

            $data = array();

            foreach ($result as $key => $value) {
                $plant_data = $this->getPlantDetail($value->plant_id);
                if($plant_data !=''){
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

    function getPlantDetail($plant_id)
    {
        $this->db->where('plant_id', $plant_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_result = $this->db->get("plants");

        if ($res_result->num_rows() > 0)
        {
            return $res_result->row();
        }
        else
        {
            return false;
        }
    }

    public function getAuditList($array_arg)
    {
        $this->db->select("ca.*,ifnull(check.checksheet_name,'') as checksheet_name,ifnull(la.location_name,'') as location_name");
        $this->db->from("checksheet_audits ca");
        $this->db->join("checksheets check","ca.checksheet_id = check.checksheet_id");
        $this->db->join("locations la","ca.location_id = la.location_id","LEFT");
        $this->db->where('(DATE(ca.created_at) <= DATE(NOW()) + INTERVAL 7 DAY)');
        $this->db->where("ca.ans_option_note","NotOk");
        $this->db->where("ca.deleted_at","0000-00-00 00:00:00");

        if(isset($array_arg['company_id']) && $array_arg['company_id'] !=''){
            $this->db->where("ur.company_id",$array_arg['company_id']);
        }
        if(isset($array_arg['plant_id']) && $array_arg['plant_id'] !=''){
            $this->db->where("ur.plant_id",$array_arg['plant_id']);
        }

        $this->db->group_by("ca.audit_id");
        $res_result = $this->db->get("checksheet_audits");

        if ($res_result->num_rows() > 0)
        {
            $result = $res_result->result();

            $data = array();
            
            foreach ($result as $key => $value) {

                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                
                if($auditor_data !=''){
                    
                    $value->auditor_name = $auditor_data !='' ? $auditor_data->firstname." ".$auditor_data->lastname : "";

                    $approver_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->approver_id);
                    $value->approver_name = $approver_data !='' ? $approver_data->firstname." ".$approver_data->lastname : "";

                    $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                    $value->task_responsibility_name = $taskuser_data !='' ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";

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

    public function getCompanyPlantAdminData($company_id)
    {
        $this->db->where('company_id', $company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("(company_id IN (SELECT company_id FROM companies where email_subscribe = 1))");
        $this->db->where("user_role",5);
        $res_result = $this->db->get("users");

        if ($res_result->num_rows() > 0)
        {
            return $res_result->result();
        }
        else
        {
            return false;
        }
    }

    public function getMomPendingTaskListCronjob()
    {
        $this->db->select("tk.*");
        $this->db->from("mom_tasks tk");
        $this->db->where("tk.mom_task_status",0);
        $this->db->where("tk.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("tk.mom_task_id");
        $res_result = $this->db->get("mom_tasks");
        
        if ($res_result->num_rows() > 0)
        {
            $result = $res_result->result();

            $data = array();

            foreach ($result as $key => $value) {
                $user_data = $this->getTaskUserDetail($value->user_id);
                if($user_data !=''){
                    $value->assigned_by = $user_data->firstname." ".$user_data->lastname;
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

    public function getPlantFromModuleGroup($module_group_id){
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("FIND_IN_SET('".$module_group_id."', module_group_id)");
        $res_result = $this->db->get("plants");

        if ($res_result->num_rows() > 0)
        {
            return $res_result->row();
        }
        else
        {
            return false;
        }
    }

    /* Task Remainder Notificaiton email - 13112020 */
    public function getUserWiseTagsTaskList($current_date)
    {
        $this->db->where("task_target_date",$current_date);
        $this->db->where("task_target_date !=",'0000-00-00');
        $this->db->where("assignto_id !=",0);
        $this->db->where("task_status",0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_result = $this->db->get("tags_audits");

        if ($res_result->num_rows() > 0){
            $result = $res_result->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->module_type = "tags";
                $value->task_user_id = $value->assignto_id;
                $user_data = $this->getTaskUserDetail($value->user_id);
                if($user_data !=''){
                    $value->auditor_name = $user_data->auditor_name;
                    $data[] = $value;
                }
            }
            return $data;
        }else{
            return array();
        }
    }

    public function getUserWiseCheckAuditTaskList($current_date)
    {
        $this->db->where("task_target_date",$current_date);
        $this->db->where("task_target_date !=",'0000-00-00');
        $this->db->where("task_responsibility_id !=",0);
        $this->db->where("task_status",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res_result = $this->db->get("checksheet_audits");
        
        if ($res_result->num_rows() > 0){
            $result = $res_result->result();
            $data = array();
            foreach ($result as $key => $value) {
                $value->module_type = "audit";
                $checkdata = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$value->checksheet_id);
                $value->checksheet_name = $checkdata ? $checkdata->checksheet_name : "";

                $value->task_user_id = $value->task_responsibility_id;
                $user_data = $this->getTaskUserDetail($value->user_id);
                if($user_data !=''){
                    $value->auditor_name = $user_data->auditor_name;
                    $data[] = $value;
                }
            }
            return $data;
        }else{
            return array();
        }
    }
}
?>
