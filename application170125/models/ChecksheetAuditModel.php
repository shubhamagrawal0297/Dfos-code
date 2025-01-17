<?php

Class ChecksheetAuditModel extends CI_Model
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
    protected $table_mview_audit = "mview_audit";

    
    public function getChecksheetAudit($user_data,$typeview=null)
    {
        # Query Change By Ankit
		#$sql = "SELECT audit_unique_id,audit_id,checksheet_id,department_id,location_id,approve_status,user_id,created_at,audit_duration,auditor_signature FROM `checksheet_audits` WHERE 1=1";
		
		$sql = "SELECT audit_unique_id,audit_id,checksheet_id,department_id,location_id,approve_status,user_id,created_at,audit_duration,auditor_signature,question_id, (SELECT Concat (control_number, '/', checksheet_id) FROM checksheets WHERE checksheet_id = checksheet_audits.checksheet_id) AS control_no  FROM `checksheet_audits` WHERE 1=1";

        if($typeview !=null && $typeview == 'Approver'){
            $sql .=" AND checksheet_id IN (SELECT checksheet_id FROM checksheet_approvers WHERE approver_id = '".$user_data->user_id."')";
        }else{
            $sql .=" AND (user_id = '".$user_data->user_id."' OR checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$user_data->user_id.",checksheet_monitor_users) ))";
        }

        if(isset($user_data->module_id) && $user_data->module_id !='')
        {
            $sql .=" AND module_id = '".$user_data->module_id."'";
        }

        $sql .=" AND deleted_at = '0000-00-00 00:00:00'";
        $sql .=" GROUP BY audit_unique_id";
        $sql .=" ORDER BY created_at DESC";
        $sql .=" LIMIT 0,50";

        $res = $this->db->query($sql);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            $data = array();

            foreach ($result as $key => $value) {

                $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
                $user_avatar_default = site_url()."user_avatar_default.png";
                $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$value->checksheet_id);
                $value->checksheet_name = $checksheet_data !='' ? $checksheet_data->checksheet_name : "";
				
				# Add By Ankit
				$value->control_no = $checksheet_data !='' ? $value->control_no : "";
				# End Add By Ankit
				
                $value->is_allow_update_audit = $checksheet_data ? $checksheet_data->is_allow_update_audit : 0;
                $value->is_allow_new_audit = $checksheet_data ? $checksheet_data->is_allow_new_audit : 0; 

                $value->department_name = "";
                $value->location_name = "";
                if($value->department_id){
                    $department_data = $this->Sitefunction->getIdWiseData("departments","department_id",$value->department_id);
                    $value->department_name = $department_data !='' ? $department_data->department_name : "";
                }
                if($value->location_id){
                    $location_data = $this->Sitefunction->getIdWiseData("locations","location_id",$value->location_id);
                    $value->location_name = $location_data !='' ? $location_data->location_name : "";
                }
                
                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->firstname = $auditor_data->firstname;
                $value->lastname = $auditor_data->lastname;
                $value->user_avatar = $auditor_data->user_avatar !='' ? $user_avatar.$auditor_data->user_avatar : $user_avatar_default;

                /* Status */
                if($value->approve_status == 0){
                    $value->approve_status = "Pending";
                }else if($value->approve_status == 1){
                    $value->approve_status = "Approved";
                }else{
                    $value->approve_status = "Rejected";
                }
                $value->audit_status_name = "Submitted";
                $value->task_status_name = $this->checkTaskStatusAudit($value->audit_unique_id);

                $value->is_approve_tab = !$checksheet_data->checksheet_approvers ? 0 : 1;
                $value->is_action_tab = !$value->task_status_name ? 0 : 1;
                
                /*end*/

                $value->audit_duration = $value->audit_duration !="00:00:00" ? $value->audit_duration : "N/A";
                if($value->auditor_signature){
                    $image_url = IMAGES_UPLOAD_DISPLAY_PATH."auditor_signature/".$value->auditor_signature;
                    $value->auditor_signature = file_exists($image_url) ?  site_url().$image_url : "";
                }

                /* main question*/
                $value->checksheet_main_question_answer = "";
                if($checksheet_data && $checksheet_data->checksheet_main_question){
                    $array_mans = array("audit_unique_id"=>$value->audit_unique_id,"question_id"=>$checksheet_data->checksheet_main_question);
                    $value->checksheet_main_question_answer = $this->getMainQuestionAnswer($array_mans);
                }
                /* end */

                $value->ans_option_color = $this->getAnswerColor($value->audit_unique_id);
                
                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getAnswerColor($audit_unique_id){
        $res = $this->db->query("SELECT ans_option_color FROM question_answer_options qa JOIN checksheet_audits ca ON ca.ans_option_id = qa.ans_option_id WHERE ca.audit_unique_id = ".$audit_unique_id." AND ans_option_color IS NOT NULL AND ans_option_color !=''");
        if ($res->num_rows() > 0){
            return $res->row()->ans_option_color;
        }else{
            return "";
        }
    }

    public function getMainQuestionAnswer($array_arg){
        $res = $this->db->query("SELECT answer FROM `checksheet_audits` WHERE audit_unique_id = ".$array_arg['audit_unique_id']." AND question_id = '".$array_arg['question_id']."'");
        if ($res->num_rows() > 0){
            return $res->row()->answer;
        }else{
            return "";
        }
    }

    public function checkTaskStatusAudit($audit_unique_id){
        $res = $this->db->query("SELECT task_status FROM `checksheet_audits` WHERE audit_unique_id = ".$audit_unique_id." AND ans_option_note = 'NotOk' GROUP BY task_status");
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
       
    public function PlantWiseAllAuditData($array_arg)
    {   
        $this->db->select('*');
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("audit_deleted_at","0000-00-00 00:00:00");
        $this->db->where('DATE(audit_created_at) >=',$array_arg['fromdate']);
        $this->db->where('DATE(audit_created_at) <=',$array_arg['todate']);
        $this->db->order_by('audit_created_at','desc');
        
        $this->db->group_by('audit_unique_id');
        $res_login = $this->db->get("mview_audit");

        if ($res_login->num_rows() > 0)
        {
            $result = $res_login->result();
            
            $data = array();

            foreach ($result as $key => $value) {
                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->firstname = $auditor_data !='' ? $auditor_data->firstname : "";
                $value->lastname = $auditor_data !='' ? $auditor_data->lastname : "";
                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }
    public function PlantIDWiseAuditData($array_arg)
    {   
        $this->db->select('*');
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("audit_id", $array_arg['audit_id']);
        $this->db->where("audit_deleted_at","0000-00-00 00:00:00");
        $this->db->where('DATE(audit_created_at) >=',$array_arg['fromdate']);
        $this->db->where('DATE(audit_created_at) <=',$array_arg['todate']);
        $this->db->order_by('audit_created_at','desc');
        
        $this->db->group_by('audit_unique_id');
        $res_login = $this->db->get("mview_audit");

        if ($res_login->num_rows() > 0)
        {
            return $res_login->row();
        }
        else
        {
            return false;
        }
    }
   
    public function getAuditNotOkQuestionListNCReport($array_arg)
    {   
        $this->db->select('*');
        $this->db->where("module_id", $array_arg['module_id']);
        $this->db->where("company_id", $array_arg['company_id']);
        $this->db->where("audit_deleted_at","0000-00-00 00:00:00");
        $this->db->where("ans_option_note","NotOk");
        $this->db->where('DATE(audit_created_at) >=',$array_arg['fromdate']);
        $this->db->where('DATE(audit_created_at) <=',$array_arg['todate']);
        if(isset($array_arg['location_name'])){
            $this->db->where("location_name",$array_arg['location_name']);
        }
        $this->db->order_by('audit_created_at','desc');
        $res_login = $this->db->get("mview_audit");
        
        if ($res_login->num_rows() > 0)
        {
            $result = $res_login->result();

            $data = array();

            foreach ($result as $key => $value) {
                
                $auditor_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->firstname = $auditor_data ? $auditor_data->firstname : "";
                $value->lastname = $auditor_data ? $auditor_data->lastname : "";

                $taskuser_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->task_responsibility_id);
                $value->task_responsibility = $taskuser_data ? $taskuser_data->firstname." ".$taskuser_data->lastname : "";

                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    public function getNCStatus($audit_unique_id)
    {
        $this->db->select('*');
        $this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->where("ans_option_note","NotOk");
        $this->db->where("audit_deleted_at","0000-00-00 00:00:00");
        $this->db->from('mview_audit');
        $res_login = $this->db->get()->num_rows();
        if ($res_login)
        {
                return $res_login;
        }
        else
        {
                return false;
        }
    }

    //Records Checksheet Audits
public function getRecordChecksheetAudit($user_data,$typeview=null)
    {
        $sql = "SELECT audit_unique_id,audit_id,checksheet_id,user_id,created_at FROM `records_checksheet_audits` WHERE 1=1";

        if(isset($user_data->module_id) && $user_data->module_id !='')
        {
            $sql .=" AND module_id = '".$user_data->module_id."'";
        }

        $sql .=" AND deleted_at = '0000-00-00 00:00:00'";
        $sql .=" GROUP BY audit_unique_id";
        $sql .=" ORDER BY created_at DESC";
        $sql .=" LIMIT 0,50";

        $res = $this->db->query($sql);

        if ($res->num_rows() > 0)
        {
            $result = $res->result();
            $data = array();

            foreach ($result as $key => $value) {

                
                $checksheet_data = $this->Sitefunction->getIdWiseData("records_checksheet","checksheet_id",$value->checksheet_id);
                $value->checksheet_name = $checksheet_data !='' ? $checksheet_data->checksheet_name : "";

                $value->firstname = $user_data->firstname;
                $value->lastname = $user_data->lastname;
                
                $data[] = $value;
            }

            return $data;
        }
        else
        {
            return false;
        }
    }

    //not used
    public function CheckSheetAuditListDashboard($user_data)
    {
        /*
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $sql = "SELECT * FROM `checksheet_audits` WHERE 1=1 AND module_id = '".$module_id."'";

        if($typeview !=null && $typeview == 'Approver'){
            $sql .=" AND checksheet_id IN (SELECT checksheet_id FROM checksheet_approvers WHERE approver_id = '".$user_data->user_id."')";
        }else{
            $sql .=" AND user_id = '".$user_data->user_id."'";
        }

        if($user_data->user_role == 4){ // Site Admin
            $sql .=" AND checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE site_id = '".$user_data->site_id."')";
        }else if($user_data->user_role == 5){ // Plant Admin
            $sql .=" AND checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE plant_id = '".$user_data->plant_id."')";
        }else if($user_data->user_role == 6){ // Department Admin
            $sql .=" AND department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_data->user_id."')";
        }else{
            $sql .=" AND checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE company_id = '".$user_data->company_id."')";
        }
        
        if(isset($user_data->notok_list) && $user_data->notok_list !=''){
            $sql .=" AND ans_option_note = 'NotOk'";
        }

        if(isset($user_data->audit_detail) && $user_data->audit_detail == "yes"){
            $sql .=" AND checksheet_id = '".$checksheet_id."'";
            if($user_data->filter_audit_month == 'Date'){
                $sql .=" AND (DATE(created_at) = '".date("Y-m-d")."')";
            }else{
                $sql .=" AND (MONTH(created_at) = '".$user_data->filter_audit_month."')";
            }
            $sql .=" GROUP BY question_id";
            $sql .=" ORDER BY created_at ASC";
        }else{
            $sql .=" GROUP BY checksheet_id";
            $sql .=" ORDER BY created_at ASC";
        }
        */

        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select('check.checksheet_name,ca.*,ur.firstname,ur.lastname,CASE WHEN ur.user_avatar !="" THEN CONCAT("'.$user_avatar.'", ur.user_avatar) ELSE "'.$user_avatar_default.'" END AS user_avatar,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,ca.checksheet_id,ifnull(CONCAT(apr.firstname," ",apr.lastname),"") as approved_by,(CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status,ifnull(CONCAT(trs.firstname," ",trs.lastname),"") as task_responsibility_id,ifnull(dp.department_name,"") as department_name,ifnull(la.location_name,"") as location_name,ifnull(qa.question_name,qa.question_name) as question_name')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id')
            ->join("questions qa", 'ca.question_id = qa.question_id','LEFT')
            ->join("users apr", 'ca.approver_id = apr.user_id','LEFT')
            ->join("users trs", 'ca.task_responsibility_id = trs.user_id','LEFT')
            ->join("users ur", 'ur.user_id = ca.user_id')
            ->join("departments dp", 'dp.department_id = ca.department_id',"LEFT")
            ->join("locations la", 'la.location_id = ca.location_id',"LEFT");
            
        if(isset($user_data->notok_list) && $user_data->notok_list !=''){
            $this->db->where("ca.ans_option_note","NotOk");
        }
        
        $this->db->where("check.company_id",$user_data->company_id);  

        $this->db->where("ca.module_id",$module_id);  

        if(isset($user_data->audit_detail) && $user_data->audit_detail == "yes"){
            $this->db->where("ca.checksheet_id",$user_data->checksheet_id);

            //Location Filter
            if(isset($user_data->checksheet_id) && $user_data->checksheet_id !=''){
                $this->db->where("ca.checksheet_id",$user_data->checksheet_id);
            }
            //end

            if($user_data->filter_audit_month == 'Date'){
                $this->db->where("DATE(ca.created_at)",date("Y-m-d"));
            }else{
                $this->db->where("MONTH(ca.created_at)",$user_data->filter_audit_month);
            }
            $this->db->group_by("qa.question_id");
            $this->db->order_by("ca.created_at","ASC");
        }else{
            $this->db->group_by("check.checksheet_id");
            $this->db->order_by("ca.created_at","DESC");
        }
        
        $res = $this->db->get($this->table_checksheet_audits);

        //echo $this->db->last_query();die();
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function CheckSheetAuditListDashboardView($user_data)
    {
        /*
        CREATE VIEW view_audit_database AS SELECT ifnull(qa.question_name, qa.question_name) as question_name_value,qa.question_name,qa.question_id as question_id_qa,ca.section_name,ca.question_id,ca.audit_id,ca.audit_unique_id,ca.checksheet_id,ca.created_at FROM `checksheet_audits` `ca` LEFT JOIN `questions` `qa` ON `ca`.`question_id` = `qa`.`question_id`
        */

        $this->db->select('*');
        $this->db->where("checksheet_id",$user_data->checksheet_id);
        
        if($user_data->filter_audit_month == 'Date'){
            $this->db->where("DATE(created_at)",date("Y-m-d"));
        }else{
            $this->db->where("MONTH(created_at)",$user_data->filter_audit_month);
        }

        $this->db->where("YEAR(created_at)",$user_data->year);
        
        $this->db->group_by("question_id_qa");
        $this->db->order_by("ca.created_at","ASC");
        
        $res = $this->db->get($this->table_view_audit_database." ca");
        
        //echo $this->db->last_query();die();
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getDateWiseAuditAnswer($question_id,$user_id,$date)
    {
        $this->db->select("answer,ans_option_note,audit_id");
        $this->db->where("question_id",$question_id);
        $this->db->where("user_id",$user_id);
        $this->db->where("DATE(created_at)",$date);
        $res = $this->db->get($this->table_checksheet_audits);
        //echo $this->db->last_query();//die();
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return "";
        } 
    }

    public function getAuditViewList($audit_unique_id,$user_id,$typeview=null)
    {
        $this->db->where("audit_unique_id",$audit_unique_id);
        if($typeview !=null && $typeview == 'notokview'){
           $this->db->where("ans_option_note","NotOk");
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

    public function checkAnyScheduleForAudit($user_id,$checksheet_id)
    {
        $this->db->where("user_id",$user_id);
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_schedules);
        
        if ($res->num_rows() > 0)
        {
            $result = $res->row();

            $pass_argument = array("schedule_id"=>$result->schedule_id,"date"=>date("Y-m-d"),"frequency"=>$result->frequency,"schedule_date"=>$result->schedule_date,'schedule_type'=>$result->schedule_type,'user_id'=>$user_id);

            $status_audit = $this->ScheduleModel->checkAuditSubmitedForSchedule($pass_argument);

            if($status_audit !=''){
                $schedule_audit_status = "Completed";
            }else if($status_audit == ""){
                $schedule_audit_status = "Pending";
            }else{
                $schedule_audit_status = "Skip";
            }
            
            if($schedule_audit_status == 'Pending'){
                return $result->schedule_id;
            }else{
                return "";
            }
        }
        else
        {
            return false;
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

    public function getChecksheetSubmittedRecordDate($array_arg)
    {
        $sql = "SELECT ca.*,la.location_name FROM checksheet_audits ca LEFT JOIN locations la ON ca.location_id = la.location_id WHERE checksheet_id = ".$array_arg['checksheet_id']."";

        if(isset($array_arg['question_id']) && $array_arg['question_id'] !=null){
            $sql .=" AND question_id = '".$array_arg['question_id']."'";
        }

        if(isset($array_arg['audit_unique_id']) && $array_arg['audit_unique_id'] !=null){
            $sql .=" AND ca.audit_unique_id = '".$array_arg['audit_unique_id']."'";
        }

        if(isset($array_arg['month']) && $array_arg['month'] !=null){
            $sql .=" AND MONTH(ca.created_at) = '".$array_arg['month']."'";
        }else{
            $date = date("Y-m-d");
            $sql .=" AND DATE(ca.created_at) = '".$date."'";
        }

        if(isset($array_arg['year']) && $array_arg['year'] !=null){
            $sql .=" AND YEAR(ca.created_at) = '".$array_arg['year']."'";
        }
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

    public function getAuditNotOkQuestion($question_id,$user_id)
    {
        $this->db->select("*");
        $this->db->where("question_id",$question_id);
        $this->db->where("user_id",$user_id);
        //$this->db->where("checksheet_id",$checksheet_id);
        $res = $this->db->get($this->table_audit_temp_image);
        
        if ($res->num_rows() > 0)
        {
            $this->Sitefunction->deleteData("audit_temp_image","temp_image_id",$res->row()->temp_image_id);//Delete Image
            return $res->row()->audit_temp_image;
        }
        else
        {
            return "";
        }    
    }
    
    public function deleteAlreadyUploadedNotOkImage($checksheet_id,$question_id,$user_id)
    {
        //$this->db->where("checksheet_id", $checksheet_id);
        $this->db->where("question_id", $question_id);
        $this->db->where("user_id", $user_id);
        $res = $this->db->get($this->table_audit_temp_image);
        if ($res->num_rows() > 0)
        {
            $this->Sitefunction->deleteData("audit_temp_image","temp_image_id",$res->row()->temp_image_id);//Delete Image
            $image_url = IMAGES_UPLOAD_DISPLAY_PATH."answer_image/".$res->row()->audit_temp_image;
            if(file_exists($image_url))
            {
                unlink($image_url);
            }
        }
        else
        {
            return "";
        } 
    }

    public function getAuditNotOkQuestionListDashboard($user_data)
    {
        $user_avatar = site_url().IMAGES_UPLOAD_DISPLAY_PATH."profile_pic/";
        $user_avatar_default = site_url()."user_avatar_default.png";
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select('ca.*,check.checksheet_name,(CASE WHEN ca.approve_status = 0 THEN "Pending" WHEN ca.approve_status = 1 THEN "Approved" ELSE "Rejected" END)  as approve_status,(CASE WHEN ca.task_status = 0 THEN "Pending" WHEN ca.task_status = 1 THEN "Submitted" ELSE "Completed" END)  as task_status,ifnull(dp.department_name,"") as department_name,ifnull(la.location_name,"") as location_name')
            ->from($this->table_checksheet_audits." ca")
            ->join("checksheets check", 'ca.checksheet_id = check.checksheet_id')
            ->join("departments dp", 'dp.department_id = ca.department_id',"LEFT")
            ->join("locations la", 'la.location_id = ca.location_id',"LEFT")
            ->join("plants pl", 'pl.plant_id = check.plant_id',"LEFT");
        
        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('pl.site_id',$user_data->site_id);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('pl.plant_id',$user_data->plant_id);
        }else if($user_data->user_role == 6){ // Plant Admin
            $this->db->where('ca.department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '.$user_data->user_id.')', NULL, FALSE);
        }else{
            $this->db->where('pl.site_id IN (SELECT site_id FROM sites WHERE company_id = '.$user_data->company_id.')', NULL, FALSE);
        }
        
        $this->db->where("ca.ans_option_note","NotOk");
        
        //$this->db->where("check.company_id",$user_data->company_id);  

        $this->db->where("ca.module_id",$module_id);

        if(isset($user_data->interval_month) && $user_data->interval_month == 1)
        {
            $this->db->where("DATE(ca.created_at) > DATE_SUB(CURDATE(), INTERVAL 1 MONTH)");  
        }

        if(isset($user_data->fromdate) && $user_data->fromdate !='' && $user_data->todate !=''){

            $fromdate = date("Y-m-d",strtotime($user_data->fromdate));
            $todate = date("Y-m-d",strtotime($user_data->todate));

            $this->db->where("DATE(ca.created_at) BETWEEN '".$fromdate."' AND '".$todate."'");
        }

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


    public function getChecksheetListAudited($user_data)
    {
        if($user_data->user_role == 4){ // Site Admin
            $this->db->where('site_id',$user_data->site_id);
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('plant_id',$user_data->plant_id);
        }else if($user_data->user_role == 6){ // Department Admin
           $this->db->where('plant_id',$user_data->plant_id); 
        }else if($user_data->user_role == 2){ // Company Admin
           $this->db->where('company_id',$user_data->company_id); 
        }

        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");

        $res = $this->db->get($this->table_checksheets);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function getDepartmentListAudited($user_data)
    {
        if($user_data->user_role == 4){ // Site Admin
            $this->db->where("plant_id IN (SELECT plant_id FROM plants WHERE site_id = '".$user_data->site_id."')");
        }else if($user_data->user_role == 5){ // Plant Admin
            $this->db->where('plant_id',$user_data->plant_id);
        }else if($user_data->user_role == 6){ // Department Admin
           $this->db->where('plant_id',$user_data->plant_id); 
           $this->db->where("department_id IN (SELECT department_id FROM user_department_locations WHERE user_id = '".$user_data->user_id."')");
        }else if($user_data->user_role == 2){ // Company Admin
           $this->db->where("plant_id IN (SELECT plant_id FROM plants WHERE site_id IN (SELECT site_id FROM sites where company_id = '".$user_data->company_id."'))");
        }
        
        $this->db->where("department_id IN (SELECT department_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");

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

    //not used
    public function getLocationListChecksheetWise($checksheet_id,$department_id=null)
    {
        $this->db->where("location_id IN (SELECT location_id FROM checksheet_department_locations WHERE checksheet_id = '".$checksheet_id."') ");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($department_id !=null){
            $this->db->where("department_id",$department_id);
        }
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

    public function getLocationListDepartmentWise($department_id)
    {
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
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_department_locations WHERE department_id = '".$department_id."' AND location_id = '".$location_id."') ");
        $this->db->where("checksheet_id IN (SELECT checksheet_id FROM checksheet_audits)");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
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

    public function getQuestionDataAudited($audit_unique_id,$question_id)
    {
        $this->db->select("*");
        $this->db->where("audit_unique_id",$audit_unique_id);
        $this->db->where("question_id",$question_id);
        $res = $this->db->get($this->table_checksheet_audits);
        if($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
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

    /* New checksheet audit view - 09-12-2020 : kiran */
    public function getCheckAuditDetailNew($array_arg)
    {
        $this->db->select("audit_id,question_id,question_name,answer_type,answer,answer_remark,is_scoring_value_comment,answer_image,answer_description,audit_duration,auditor_signature,ans_option_note,total_score,approve_status,approver_id,approve_date,checksheet_id,task_completion_image,site_id,plant_id,area_id,is_draft_save,user_id,created_at");
        $this->db->where("audit_unique_id",$array_arg['audit_unique_id']);
        $res = $this->db->get("checksheet_audits");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getCheckAuditTaskDetail($array_arg)
    {
        $this->db->select("audit_id,question_id,question_name,answer_type,answer,task_completion_image,task_image,task_responsibility_id,task_target_date,task_status,task_completion_date,task_counter_measure,nc_approve_status,is_repeated_nc,is_improvement_point,cw_unique_id,workflow_type");
        $this->db->where("audit_unique_id",$array_arg['audit_unique_id']);
        $this->db->where("ans_option_note",'NotOk');
        $res = $this->db->get("checksheet_audits");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getAuditFVMApprovalList($array_arg){  
        
        //OR checksheet_approvers =''
        //OR approver_users =''
        //find_in_set(".$array_arg['user_id'].",checksheet_approvers) ) ---> AND task_status NOT IN ('1','0') 

        $module_check = "";
        if(isset($array_arg['module_id']) && $array_arg['module_id']){
            $module_check =" AND module_id = '".$array_arg['module_id']."'";
        }

        $fvf_query_apr = " AND 1 != 1";
        if($array_arg['user_type'] == 'Approver'){
            //$fvf_query_apr = " AND ( ( fma.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$array_arg['user_id']."') ) OR ( fma.fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE find_in_set(".$array_arg['user_id'].",approver_users) ) ) )";            
            //$fvf_query_apr = " AND ( ( fma.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$array_arg['user_id']."' ".$sequence_check." ) ) OR ( fma.fvf_main_audit_id IN (SELECT audit_id FROM form_via_form_audit_approvers) ) )";
            
            //$fvf_query_apr = " AND ( ( fma.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$array_arg['user_id']."' ".$sequence_check." ) ) )"; // Kiran commented 30-1-23
            
            $sequence_check = "";
            if($array_arg['is_hierarchical_approval']){
                $sequence_check = " AND approval_sequence IS NULL";
            }
            $fvf_query_apr = " AND ( CASE WHEN fma.area_id > 0 THEN ( fma.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$array_arg['user_id']."' ".$sequence_check." ) ) ELSE fma.fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE find_in_set(".$array_arg['user_id'].",approver_users) ) END )"; // Kiran changed query 30-1-23
        }
        
        $res = $this->db->query("SELECT * FROM ( (SELECT ca.user_id,ca.audit_unique_id as id, ca.checksheet_id AS checksheet_id, ca.approve_status AS approve_status, ca.user_id as audited_by,'audit' as module_type,ca.created_at,ca.approver_id,'' as fvf_main_audit_id,ca.module_id FROM checksheet_audits ca WHERE checksheet_id IN (SELECT checksheet_id FROM checksheets WHERE find_in_set(".$array_arg['user_id'].",checksheet_approvers) ) ".$module_check." GROUP BY ca.audit_unique_id)
            UNION ALL (SELECT fma.user_id,fma.fvf_main_audit_id AS audit_unique_id, fma.fvf_main_form_id as checksheet_id, fma.approve_status, fma.user_id as audited_by,'form_via_form' as module_type,fma.created_at,fma.approver_id,fma.fvf_main_audit_id,fma.module_id FROM form_via_form_main_audits fma WHERE fma.deleted_at = '0000-00-00 00:00:00' ".$fvf_query_apr." ".$module_check." ) 
            UNION ALL (SELECT fsa.user_id,fsa.fvf_sub_audit_id AS audit_unique_id, fsa.fvf_sub_form_id as checksheet_id, fsa.approve_status, fsa.user_id as audited_by,'form_via_form_sub_form' as module_type,fsa.created_at,fsa.approver_id,fsa.fvf_main_audit_id as fvf_main_audit_id,fsa.module_id FROM form_via_form_sub_audits fsa WHERE fsa.fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE find_in_set(".$array_arg['user_id'].",approver_users) ) ".$module_check." ) ) results ORDER BY CASE WHEN approve_status = 0 THEN 0 ELSE 1 END,created_at DESC LIMIT 100");
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* end*/

    public function getAnsOptionId($array_arg){
        $answer = explode(',',$array_arg['answer']);
        if(!$answer){ return ""; }
        $this->db->select("GROUP_CONCAT(ans_option_id) as optionids,report_usersids");
        $this->db->where("question_id",$array_arg['question_id']);
        $this->db->where_in("ans_option_name",$answer);
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getInfraDataName($array_arg){
        
        $site_name = "";
        $plant_name = "";
        $area_name = "";
        //add line_name #vipin@08aug2023
        $line_name = "";
        $resource_name = "";
        $subresource_name = "";
        //add sku_name #vipin@27june2023
        $res_sku = $this->db->query("SELECT material_type as sku_name FROM material_types WHERE materialtype_id = ".$array_arg['sku_id']."");
        if ($res_sku->num_rows() > 0){
            $sku_name = $res_sku->row()->sku_name;
        }

        $res_site = $this->db->query("SELECT site_name as site_name FROM sites WHERE site_id = ".$array_arg['site_id']."");
        if ($res_site->num_rows() > 0){
            $site_name = $res_site->row()->site_name;
        }
        $res_plant = $this->db->query("SELECT plant_name FROM plants WHERE plant_id = ".$array_arg['plant_id']."");
        if ($res_plant->num_rows() > 0){
            $plant_name = $res_plant->row()->plant_name;
        }
        $res_area = $this->db->query("SELECT department_name FROM departments WHERE department_id = ".$array_arg['area_id']."");
        if ($res_area->num_rows() > 0){
            $area_name = $res_area->row()->department_name;
        }

        $res_line = $this->db->query("SELECT line_name FROM `lines` WHERE line_id = ".$array_arg['line_id']."");
        if ($res_line->num_rows() > 0){
            $line_name = $res_line->row()->line_name;
        }

        if($array_arg['resource_id']){
            $res_resource = $this->db->query("SELECT location_name FROM locations WHERE location_id = ".$array_arg['resource_id']."");
            if ($res_resource->num_rows() > 0){
                $resource_name = $res_resource->row()->location_name;
            }
        }
        if($array_arg['subresource_id']){
            $res_subresource = $this->db->query("SELECT subresource_name FROM subresources WHERE subresource_id = ".$array_arg['subresource_id']."");
            if ($res_subresource->num_rows() > 0){
                $subresource_name = $res_subresource->row()->subresource_name;
            }
        }
        
        return (object) array("sku_name"=>$sku_name,"site_name"=>$site_name,"plant_name"=>$plant_name,"area_name"=>$area_name,"line_name"=>$line_name,"resource_name"=>$resource_name,"subresource_name"=>$subresource_name);
    }
}

?>