<?php

Class CheckOptionQuesModel extends CI_Model
{
    protected $table_question_answer_options = "question_answer_options";

    public function getOptQuesOptions($question_id,$type)
    {
        $this->db->where("opt_question_id", $question_id);
        $this->db->where("answer_type",$type);
        $this->db->select('*');
        $res_login = $this->db->get("quest_opt_question_answer_options");
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
                return false;
        }
    }
    
    public function getOptionQuestionList($question_id)
    {
        $this->db->select('qa.*,op.ans_option_name as option_name');
        $this->db->from("quest_opt_questions qa");
        $this->db->join("question_answer_options op","op.ans_option_id = qa.option_id");
        $this->db->where("qa.question_id", $question_id);
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("qa.opt_question_id");
        $res = $this->db->get("quest_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }

    public function getOptionQuestionsApi($question_id,$option_id)
    {
        $this->db->where("question_id", $question_id);
        $this->db->where("option_id", $option_id);
        $res = $this->db->get("quest_opt_questions");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getOptionQuestionOptionsApi($opt_question_id)
    {
        $this->db->where("opt_question_id", $opt_question_id);
        $res = $this->db->get("quest_opt_question_answer_options");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getOptionAuditListApi($audit_id)
    {
        $this->db->where("audit_id", $audit_id);
        $res = $this->db->get("checksheet_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
}

?>