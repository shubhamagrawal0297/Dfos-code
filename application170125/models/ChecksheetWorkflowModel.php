<?php

Class ChecksheetWorkflowModel extends CI_Model
{
    public function questionlist($checksheet_id)
    {
        $this->db->select("question_id,question_name,answer_type");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("question_status",0);
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->order_by("order_sequence","ASC");
        $res = $this->db->get("questions");
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        } 
    }

    public function userlist()
    {

        
        
        $user_role = $this->session->userdata("is_user_logged_in")['USER_ROLE'];
        $company_id = $this->session->userdata("company_data")['company_id'];
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];

        $this->db->select("CONCAT(firstname,' ',lastname) as name,user_id");
        $this->db->where("(user_role = 3 OR user_role = 5 OR user_role = 6)");
        $this->db->where("company_id",$company_id);
        $this->db->where("(FIND_IN_SET('".$module_id."', user_modules) OR user_modules = '')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("user_status",0);
        $res = $this->db->get("users");

        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return array();
        }
    }

    public function checkAlreadyAssigned($array_arg)
    {
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("question_id",$array_arg['question_id']);
        if(isset($array_arg['user_id'])){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        $res = $this->db->get("checksheet_workflows");
                
        if ($res->num_rows() > 0)
        {
            if(isset($array_arg['alldata']) && $array_arg['alldata'] == "yes"){
                return $res->result();
            }
            return $res->row();
        }
        else
        {
            return array();
        } 
    }

    public function getChecksheetWorkflowApi($array_arg)
    {
        $array_arg['alldata'] = "yes";
        $already_assigned = $this->checkAlreadyAssigned($array_arg);
        if(!$already_assigned){
            return array();
        }
        $date = date("Y-m-d");
        $cw_targetdate_day = $already_assigned[0]->cw_targetdate;
        $cw_targetdate = date("Y-m-d", strtotime("+".$cw_targetdate_day." days", strtotime($date)));
        $already_assigned[0]->cw_targetdate = $cw_targetdate;
        return $already_assigned;
    }

    public function AssignChecksheetQuestionWorkflow($answer_array)
    {
        /* check for workflow*/
        $array_arg = array("question_id"=>$answer_array['question_id']);
        $alreadyworkflow = $this->getChecksheetWorkflowApi($array_arg);
        if($alreadyworkflow){
            $insert_task = array(
                "cw_unique_id"=>$alreadyworkflow[0]->cw_unique_id,
                "task_created_at"=>CURRENT_DATETIME,
                "task_target_date"=>$alreadyworkflow[0]->cw_targetdate,
                "task_counter_measure"=>$answer_array['task_counter_measure'],
                "task_status"=>0
            );
            $inserted_id = $this->Sitefunction->updateData("checksheet_audits","audit_id",$answer_array['audit_id'],$insert_task);

            /* send mail*/
            foreach ($alreadyworkflow as $key => $value) {
                
                $email_arg = array("user_id"=>$answer_array['user_id'],"task_responsibility_id"=>$value->user_id,"audit_id"=>$answer_array['audit_id'],"name"=>$answer_array['name'],"target_date"=>$alreadyworkflow[0]->cw_targetdate);
                $this->EmailModel->sendEmailTaskResponsibility($email_arg);
                
                $noti_arg = array("user_id"=>$answer_array['user_id'],"name"=>$answer_array['name'],"responsibility_id"=>$value->user_id,"audit_id"=>$answer_array['audit_id'],"audit_unique_id"=>$answer_array['audit_unique_id'],"send_notification"=>array("action_assigned"));
                $this->NotificationModel->checksheetAuditNotification($noti_arg);

            }
            /* end */
            
            return "";
        }
        /* end */
    }

    public function getAssingedResponsiblityName($array_arg)
    {
        $this->db->select("cw.cw_targetdate as task_target_date_workflow,GROUP_CONCAT(user_id) as user_ids");
        $this->db->from("checksheet_workflows cw");
        $this->db->where("cw.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("cw.question_id",$array_arg['question_id']);
        $res = $this->db->get("checksheet_workflows");
        
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->user_ids){
                
                $usernames = $this->User->getUsernamesFromIds($data->user_ids);
                $data->task_responsibility_name_workflow = $usernames;

                $date = date("Y-m-d");
                $cw_targetdate_day = $data->task_target_date_workflow;
                $cw_targetdate = date("Y-m-d", strtotime("+".$cw_targetdate_day." days", strtotime($date)));
                $data->task_target_date_workflow = $cw_targetdate;
                return $data;
            }else{
                return array();
            }
        }else{
            return array();
        } 
    }

    public function getTaskUsersByUniqueId($cw_unique_id){
        $this->db->select("GROUP_CONCAT(user_id) as user_ids");
        $this->db->from("checksheet_workflows cw");
        $this->db->where("cw.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("cw.cw_unique_id",$cw_unique_id);
        $res = $this->db->get("checksheet_workflows");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->user_ids){
                $usernames = $this->User->getUsernamesFromIds($data->user_ids);
                $task_responsibility_name_workflow = $usernames;
                return $task_responsibility_name_workflow;
            }else{
                return "";
            }
        }else{
            return "";
        }
    }

    /* new changes*/

    public function checksheetListWorkflowDropdown($array_arg){
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("checksheet_status",0);
        if($array_arg['is_question']){
            $this->db->where("is_checksheet_flow",0);
        }
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("checksheets");
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        } 
    }

    public function checksheetLevelWorkflowList(){
        $module_id = $this->session->userdata("is_user_logged_in")['module_id'];
        $company_id = $this->session->userdata('company_data')['company_id'];   
        $this->db->where("company_id",$company_id);
        $this->db->where("checksheet_status",0);
        $this->db->where("module_id",$module_id);
        $this->db->where("checksheet_workflow_users !=","");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("checksheets");
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        } 
    }

    public function checkAnyQuestionWorkflow($array_arg){
        $this->db->select("*,GROUP_CONCAT(user_id) as users");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("question_id",$array_arg['question_id']);
        $res = $this->db->get("checksheet_workflows");
        if ($res->num_rows() > 0 && $res->row()->cw_unique_id){
            $data = $res->row();
            $date = date("Y-m-d");
            if($data->cw_targetdate){
                $cw_targetdate_day = $data->cw_targetdate;
                $data->cw_targetdate = date("Y-m-d", strtotime("+".$cw_targetdate_day." days", strtotime($date)));
            }else{
                $data->cw_targetdate = $date;
            }
            return $data;
        }else{
            return "";
        }
    }
    public function getChecksheetWorkflowUsers($checksheet_id){
        $this->db->select("checksheet_id,checksheet_workflow_users");
        $this->db->where("checksheet_id",$checksheet_id);
        $res = $this->db->get("checksheets");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $this->User->getUsernamesFromIds($data->checksheet_workflow_users);
        }else{
            return "";
        } 
    }

    public function getQuestionAnsOptions($question_id){
        $this->db->where("question_id",$question_id);
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkAlreadyReportFlow($array_arg){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$array_arg['checksheet_id']);
        $this->db->where("op.report_usersids !=","");
        if(isset($id) && $id){
            $this->db->where("op.ans_option_id !=",$id);
        }
        $this->db->group_by("op.ans_option_id");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->question_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }

    public function getReportFlowList($checksheet_id){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$checksheet_id);
        $this->db->where("op.report_usersids !=","");
        $this->db->group_by("op.ans_option_id");
        $this->db->order_by("qa.created_at","desc");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /* Mail report send */
    public function sendReportToMailFlowUser($array_arg)
    {
        $user_id = $array_arg['user_id'];
        $checksheet_id = $array_arg['checksheet_id'];
        $audit_unique_id = $array_arg['audit_unique_id'];

        $Authorization = $this->AuditDashModel->getUserAuthToken($user_id);
        $url  = site_url()."api/v1/checksheet/audit/view/".$audit_unique_id."?user_id=".$user_id;
        $audit_answers = $this->Sitefunction->callAPI("GET",$url,"",$Authorization);
        
        $checksheet_data = $this->Sitefunction->getIdWiseData("checksheets","checksheet_id",$checksheet_id);
        $audit_data = (object) array("audited_by"=>$array_arg['audited_by'],"checksheet_name"=>$checksheet_data->checksheet_name,"audit_unique_id"=>$audit_unique_id);
        $data['audit_data'] = $audit_data;
        $data['audit_answers'] = $audit_answers;

        $content = $this->load->view("checksheet_workflow/report_send_design",$data,true);
                
        if($array_arg['report_usersids']){
            
            
            $res = $this->db->query("SELECT user_id,firstname,lastname,email FROM users WHERE user_id IN (".$array_arg['report_usersids'].")");
            
            if($res->num_rows() > 0){

                $result_user = $res->result();

                foreach ($result_user as $key => $value) {
                    $email = $value->email;
                    $subject = "Checksheet audit - ".$audit_data->checksheet_name;
                    $message = "<p>Hello ".$value->firstname." ".$value->lastname."</p>";
                    $message .= $content;
                    $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                }
            }
        }
    }
    /* end*/

    public function checkAlreadyOptionWorkFlow($array_arg){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$array_arg['checksheet_id']);
        $this->db->where("op.workflow_usersids !=","");
        if(isset($id) && $id){
            $this->db->where("op.ans_option_id !=",$id);
        }
        $this->db->group_by("op.ans_option_id");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->question_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }

    public function getOptionWorkFlowList($checksheet_id){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$checksheet_id);
        $this->db->where("op.workflow_usersids !=","");
        $this->db->group_by("op.ans_option_id");
        $this->db->order_by("qa.created_at","desc");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getTaskUsersOfOptionWorkflow($ans_option_id){
        $this->db->select("workflow_usersids");
        $this->db->where("ans_option_id",$ans_option_id);
        $this->db->where("workflow_usersids !=","");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            return $this->User->getUsernamesFromIds($data->workflow_usersids);
        }else{
            return "";
        } 
    }

    /*color flow*/
    public function getOptionColorsList($checksheet_id){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$checksheet_id);
        $this->db->where("op.ans_option_color !=","");
        $this->db->group_by("op.ans_option_id");
        $this->db->order_by("qa.created_at","desc");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function checkAlreadyOptionColor($array_arg){
        $this->db->select('op.*,qa.question_name');
        $this->db->from("question_answer_options op");
        $this->db->join("questions qa", 'op.question_id = qa.question_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.checksheet_id",$array_arg['checksheet_id']);
        $this->db->where("op.ans_option_color !=","");
        if(isset($id) && $id){
            $this->db->where("op.ans_option_id !=",$id);
        }
        $this->db->group_by("op.ans_option_id");
        $res = $this->db->get("question_answer_options");
        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->question_id == $array_arg['question_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }
    /*end*/

}

?>