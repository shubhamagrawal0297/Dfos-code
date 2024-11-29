<?php

Class QuestionModel extends CI_Model
{
    protected $table_checksheets = 'checksheets';
    protected $table_questions = 'questions';
    protected $table_sections = 'sections';
    protected $table_question_answer_options = "question_answer_options";


    public function QuestionListChecksheetWise($checksheet_id)
    {
        $this->db->select('qs.*,sc.section_name,check.checksheet_name')
            ->from($this->table_questions." qs")
            ->join("sections sc", 'qs.section_id = sc.section_id')
            ->join("checksheets check", 'qs.checksheet_id = check.checksheet_id')
            ->where("qs.checksheet_id",$checksheet_id)
            ->where("qs.answer_type !=",'')
            ->where("qs.deleted_at",'0000-00-00 00:00:00')
            ->group_by("qs.question_id");

        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function QuestionListChecksheetWiseWithoutAnswer($checksheet_id)
    {
        $this->db->select('qs.*,sc.section_name,check.checksheet_name')
            ->from($this->table_questions." qs")
            ->join("sections sc", 'qs.section_id = sc.section_id')
            ->join("checksheets check", 'qs.checksheet_id = check.checksheet_id')
            ->where("qs.checksheet_id",$checksheet_id)
            ->where("qs.answer_type",'')
            ->where("qs.deleted_at",'0000-00-00 00:00:00')
            ->group_by("qs.question_id");

        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function SectionListChecksheetWise($checksheet_id)
    {
        $this->db->select('sc.*,check.checksheet_name')
            ->from($this->table_sections." sc")
            ->join("checksheets check", 'sc.checksheet_id = check.checksheet_id')
            ->where("sc.checksheet_id",$checksheet_id)
            ->where("sc.deleted_at",'0000-00-00 00:00:00')
            ->group_by("sc.section_id");

        $res = $this->db->get($this->table_sections);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    
    public function getSectionListApi($checksheet_id,$section_id=null)
    {
        $sql = "SELECT section_name,sa.section_id,ifnull(so.order_sequence,'') as order_sequence FROM `sections` sa LEFT JOIN sections_order so ON sa.section_id = so.section_id AND so.checksheet_id = '".$checksheet_id."' where sa.section_id IN (SELECT section_id FROM questions where checksheet_id = '".$checksheet_id."' AND deleted_at = '0000-00-00 00:00:00')";

        if($section_id !=null && $section_id !='')
        {
            $sql .=" AND sa.section_id = '".$section_id."'";
        }
        
        $sql .=" GROUP BY sa.section_id ORDER BY CASE WHEN so.order_sequence IS NOT NULL THEN so.order_sequence ELSE sa.section_id END ASC";

        $res = $this->db->query($sql);
        
        if($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }


    public function getQuestionListApi($section_id,$checksheet_id)
    {
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->where("question_status",0);
        $this->db->where("section_id",$section_id);
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->order_by("order_sequence","ASC");
        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }   
    }

    public function getQuestionAnswerOptionApi($question_id,$answer_type=null)
    {
        $this->db->where("question_id",$question_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($answer_type){
            $this->db->where("answer_type",$answer_type);
        }
        $res = $this->db->get($this->table_question_answer_options);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        } 
    }
    
    public function checkAlreadyInsertedQuestion($question_name,$checksheet_id,$section_id,$question_id=null)
    {
        if($question_id !=null){
            $this->db->where("question_id !=",$question_id);
        }
        $this->db->where("question_name",$question_name);
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("section_id",$section_id);
        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->row();
        }
        else
        {
            return false;
        }
    }

    /*New changes */
    public function checkIsResourceQuestion($checksheet_id,$question_id=null){
        $this->db->select("question_id");
        $this->db->where("checksheet_id",$checksheet_id);
        if($question_id){
            $this->db->where("question_id !=",$question_id);
        }
        $this->db->where("answer_type","Resource");
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get($this->table_questions);
        if ($res->num_rows() > 0){
            return 1;
        }else{
            return 0;
        } 
    }
    
    public function getQuestionResourceList($array_arg){
        $question_resources = array();
        if($array_arg['question_resources']){
            $question_resources = array_filter(explode(',', $array_arg['question_resources']));
        }
        $this->db->select("location_id as ans_option_id,location_name as ans_option_name,'' as ans_option_note,0 as ans_option_value,'Resource' as answer_type");
        $this->db->where_in("location_id",$question_resources);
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
        $this->db->select("material_id as ans_option_id,material_name as ans_option_name,'' as ans_option_note,0 as ans_option_value,'Material' as answer_type");
        $this->db->where_in("material_id",explode(',', $array_arg['question_material']));
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $res = $this->db->get("materials_new");
        //echo $this->db->last_query();die();
        if ($res->num_rows() > 0){
            $result = $res->result();
            return $result;
        }else{
            return array();
        }
    }

    public function getQuestionUserList($array_arg){
        
        $this->db->select("user_id as ans_option_id,CONCAT(firstname,' ',lastname) as ans_option_name,'' as ans_option_note,0 as ans_option_value,'User' as answer_type");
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
    /*end*/

    //New Design
    public function SectionBasedOnChecksheet($checksheet_id)
    {
        $this->db->select('q.section_id,s.section_name')
            ->from($this->table_questions." q")
            ->join("sections s", 's.section_id = q.section_id')
            ->where("q.checksheet_id",$checksheet_id)
            ->where("q.deleted_at",'0000-00-00 00:00:00')
            ->group_by("q.section_id");

        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }

    public function QuestionListChecksheetAndSectionWise($checksheet_id,$section_id)
    {
        $this->db->where("checksheet_id",$checksheet_id);
        $this->db->where("section_id",$section_id);
        $this->db->where("question_status",0);
        $this->db->where("answer_type !=",'');
        $this->db->where("deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("order_sequence","ASC");

        $res = $this->db->get($this->table_questions);
        
        if ($res->num_rows() > 0)
        {
            return $res->result();
        }
        else
        {
            return false;
        }
    }
    
    public function deleteQuestionsFromSection($section_id, $checksheet_id)
    {
        $deleteUp = array("deleted_at"=>CURRENT_DATETIME);

        $this->db->where('section_id', $section_id);
        $this->db->where('checksheet_id', $checksheet_id);
        $this->db->update($this->table_questions, $deleteUp);
        return true;
    }
}

?>