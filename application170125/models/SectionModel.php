<?php

Class SectionModel extends CI_Model
{
    protected $table_checksheets = 'checksheets';
    protected $table_questions = 'questions';
    protected $table_sections = 'sections';
    protected $table_checksheet_audit_drafts = "checksheet_audit_drafts";

    public function SectionListChecksheetWise($checksheet_id)
    {
        $this->db->select('sc.*,st.checksheet_name')
            ->from($this->table_sections." sc")
            ->join("sites st", 'st.site_id = sc.site_id')
            ->where("sc.site_id",$site_id)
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

    public function SectionList($company_id)
    {
        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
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

    public function getSectionListDropdown($company_id)
    {
        $this->db->where("company_id", $company_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->select('*');
        $res_login = $this->db->get($this->table_sections);
        if ($res_login->num_rows() > 0)
        {
            return $res_login->result();
        }
        else
        {
            return false;
        }
    }

    public function checkSectionAuditStatus($array_arg)
    {
        $res = $this->db->query("SELECT count(audit_id) as total_audit FROM $this->table_checksheet_audit_drafts WHERE audit_unique_id = '".$array_arg['audit_unique_id']."' AND section_id = '".$array_arg['section_id']."' UNION ALL SELECT count(question_id) as total_question FROM $this->table_questions WHERE section_id = '".$array_arg['section_id']."' AND checksheet_id = '".$array_arg['checksheet_id']."' AND deleted_at = '0000-00-00 00:00:00'");

        if ($res->num_rows() > 0)
        {
            $data_res = $res->result();

            if(isset($data_res[0]) && $data_res[0]->total_audit > 0){

                $total_audit = isset($data_res[0]) ? $data_res[0]->total_audit : 0;
                $total_question = isset($data_res[1]) ? $data_res[1]->total_audit : 0;

                if($total_audit >= $total_question){
                    return "Submitted";
                    //return "Partially Submitted";//"Submitted"; // App site auditor can view old data
                }else{
                    return "Partially Submitted";
                }

            }else{
                return "Pending";
            }
        }
        else
        {
            return "Pending";
        }
    }
}

?>