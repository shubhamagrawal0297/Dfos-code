<?php

Class FormViaFormMailFlowModel extends CI_Model
{
    
    public function getQuestionListAssignReportFlow($array_arg){
        $this->db->select("fvf_main_field_name,fvf_main_field_id");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("fvf_main_field_type","Dropdown");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_fields");
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getQuestionAnsOptions($fvf_main_field_id){
        $this->db->select("fvf_main_field_option_id,fvf_main_field_option_name");
        $this->db->where("fvf_main_field_id",$fvf_main_field_id);
        $res = $this->db->get("form_via_form_main_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getAssignReportUsersList($array_arg)
    {
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_main_forms","fvf_main_form_id",$array_arg['fvf_main_form_id']);
        
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name");
        $this->db->where("company_id",$formdata->company_id);
        $this->db->where("user_status",0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getReportFlowList($fvf_main_form_id)
    {
        $this->db->select('op.*,qa.fvf_main_field_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$fvf_main_form_id);
        $this->db->where("op.report_usersids !=","");
        $this->db->group_by("op.fvf_main_field_option_id");
        $this->db->order_by("qa.created_at","desc");
        $res = $this->db->get("form_via_form_main_field_options");

        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkAlreadyReportFlow($array_arg)
    {
        $this->db->select('op.*,qa.fvf_main_field_name');
        $this->db->from("form_via_form_main_field_options op");
        $this->db->join("form_via_form_main_fields qa", 'op.fvf_main_field_id = qa.fvf_main_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("op.report_usersids !=","");
        if(isset($id) && $id){
            $this->db->where("op.fvf_main_field_option_id !=",$id);
        }
        $this->db->group_by("op.fvf_main_field_option_id");
        $res = $this->db->get("form_via_form_main_field_options");

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_main_field_id == $array_arg['fvf_main_field_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }

    /*-------------------- Report mail send -------------------- */

    public function sendReportToMailFlowUser($array_arg)
    {
        $form_questions = $this->FormViaFormMainModel->getMainFormFieldsListApi($array_arg);
        $audit_data = $this->FormViaFormMainModel->getMainAuditDetailWeb($array_arg['fvf_main_audit_id']);

        $user_id = $audit_data->user_id;

        $this->load->model('FormViaFormReportModel');
        $audit_answers = $this->FormViaFormReportModel->getMainFormDataReport(array("fvf_main_audit_id"=>$array_arg['fvf_main_audit_id']));
        
        $data['audit_data'] = $audit_data;
        $data['audit_answers'] = $audit_answers;

        $content = $this->load->view("form_via_form/report_flow/report_send_design",$data,true);
        
        if($array_arg['report_usersids']){
            
            
            $res = $this->db->query("SELECT user_id,firstname,lastname,email,is_email_notification,company_id FROM users WHERE user_id IN (".$array_arg['report_usersids'].") LIMIT 5");
            
            if($res->num_rows() > 0){

                $result_user = $res->result();

                foreach ($result_user as $key => $value) {
                    $email = $value->email;
                    $subject = $audit_data->fvf_main_form_name." - Inspection";
                    $message = "<p>Hello ".$value->firstname." ".$value->lastname."</p>";
                    $message .= $content;
                    if($value->is_email_notification == 1){
                        $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                        if($res):
                            $arg_lg = array("company_id"=>$value->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$value->email,"type"=>"mainform_mailflow_report","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
                    }
                }
            }
        }
    }

    // Sub form

    public function getQuestionListSubFormAssignReportFlow($array_arg){
        $this->db->select("fvf_sub_field_name,fvf_sub_field_id");
        $this->db->where("fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->where("fvf_sub_field_type","Dropdown");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields");
        
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getQuestionAnsOptionsSubform($fvf_sub_field_id){
        $this->db->select("fvf_sub_field_option_id,fvf_sub_field_option_name");
        $this->db->where("fvf_sub_field_id",$fvf_sub_field_id);
        $res = $this->db->get("form_via_form_sub_field_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getAssignReportUsersListSubform($array_arg)
    {
        $formdata = $this->Sitefunction->getIdWiseData("form_via_form_sub_forms","fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->select("user_id,CONCAT(firstname,' ',lastname) as name");
        $this->db->where("company_id",$formdata->company_id);
        $this->db->where("user_status",0);
        $this->db->where("user_role > ",2);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("users");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getReportFlowListSubForm($fvf_sub_form_id)
    {
        $this->db->select('op.*,qa.fvf_sub_field_name');
        $this->db->from("form_via_form_sub_field_options op");
        $this->db->join("form_via_form_sub_fields qa", 'op.fvf_sub_field_id = qa.fvf_sub_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_sub_form_id",$fvf_sub_form_id);
        $this->db->where("op.report_usersids !=","");
        $this->db->group_by("op.fvf_sub_field_option_id");
        $this->db->order_by("qa.created_at","desc");
        $res = $this->db->get("form_via_form_sub_field_options");

        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function checkAlreadyReportFlowSubform($array_arg)
    {
        $this->db->select('op.*,qa.fvf_sub_field_name');
        $this->db->from("form_via_form_sub_field_options op");
        $this->db->join("form_via_form_sub_fields qa", 'op.fvf_sub_field_id = qa.fvf_sub_field_id');
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->where("op.report_usersids !=","");
        if(isset($id) && $id){
            $this->db->where("op.fvf_sub_field_option_id !=",$id);
        }
        $this->db->group_by("op.fvf_sub_field_option_id");
        $res = $this->db->get("form_via_form_sub_field_options");

        if ($res->num_rows() > 0){
            $data = $res->row();
            if($data->fvf_sub_field_id == $array_arg['fvf_sub_field_id']){
                return "";
            }
            return $data;
        }else{
            return "";
        }
    }

    public function getMainFormQuestionsSubReport($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where_in("fvf_main_field_id",$array_arg['report_mainformquestions']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function sendReportToMailFlowUserSubform($array_arg)
    {
        $form_questions = $this->FormViaFormSubModel->getSubFormFieldsListApi($array_arg);
        
        if(isset($array_arg['report_mainformquestions']) && $array_arg['report_mainformquestions']) {
            $report_mainformquestions_ex = explode (",",$array_arg['report_mainformquestions']);
            if($report_mainformquestions_ex){
                $array_arg_mainq = array("fvf_main_audit_id"=>$array_arg['fvf_main_audit_id'],"report_mainformquestions"=>$report_mainformquestions_ex);
                $data['report_mainformquestions'] = $this->getMainFormQuestionsSubReport($array_arg_mainq);
            }
        }

        $audit_data = $this->FormViaFormSubModel->getSubAuditDetailWeb($array_arg['fvf_sub_audit_id']);

        $user_id = $audit_data->user_id;

        $this->load->model('FormViaFormReportModel');
        $audit_answers = $this->FormViaFormReportModel->getSubFormDataReport(array("fvf_sub_audit_id"=>$array_arg['fvf_sub_audit_id']));

        $data['audit_data'] = $audit_data;
        $data['audit_answers'] = $audit_answers;

        $content = $this->load->view("form_via_form/report_flow/report_send_design_subform",$data,true);

        if($array_arg['report_usersids']){
            
            
            $res = $this->db->query("SELECT user_id,firstname,lastname,email,is_email_notification,company_id FROM users WHERE user_id IN (".$array_arg['report_usersids'].")");
            
            if($res->num_rows() > 0){

                $result_user = $res->result();

                foreach ($result_user as $key => $value) {
                    $email = $value->email;
                    //$email = "abhiswits@gmail.com,abhishek.yadav@designx.in";//die;
                    $subject = $audit_data->fvf_sub_form_name." - Inspection";
                    $message = "<p>Hello ".$value->firstname." ".$value->lastname."</p>";
                    $message .= $content;
                    if($value->is_email_notification == 1){
                        $res = $this->EmailModel->sendEmail($email,null,$subject,$message);
                        if($res):
                            $arg_lg = array("company_id"=>$value->company_id,"module_id"=>$audit_data->module_id,"email_id"=>$value->email,"type"=>"mainform_mailflow_report","success_flag"=>1);
                            $this->EmailModel->storeEmailLog($arg_lg);
                        endif;
                    }
                }
            }
        }
    }

    public function getQuestionnamesFromIds($userids){
        if(!$userids){
            return "";
        }
        $userlist = $this->db->query("SELECT GROUP_CONCAT(distinct(fvf_main_field_name)) as name FROM form_via_form_main_audit_answers WHERE fvf_main_field_id IN ($userids)");
        if($userlist->num_rows() > 0){
            return $userlist->row()->name;
        }else{
            return "";
        }
    }

    /*---------  Area report flow ---------------*/
    public function getReportFlowAreaList($form_id,$form_type){
        $this->db->select("*,(SELECT department_name FROM departments WHERE department_id = form_via_form_reportflow_area.area_id) as area_name");
        $this->db->where_in("form_id",$form_id);
        $this->db->where_in("form_type",$form_type);
        $res = $this->db->get("form_via_form_reportflow_area");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFormAreaList($form_areas){
        if(!$form_areas){ 
            return array();
        }
        $form_areas_ex = explode(',', $form_areas);
        $this->db->where_in("department_id",$form_areas_ex);
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

}
?>