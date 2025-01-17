<?php

require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

Class FormViaFormDateWiseReportModel extends CI_Model
{
    // protected $table_form_via_form_field_types = 'form_via_form_field_types';
    
    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
    protected $table_form_via_form_main_fields = 'form_via_form_main_fields';
    protected $table_form_via_form_main_sections = 'form_via_form_main_sections';

    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_main_audit_answers = 'form_via_form_main_audit_answers';

    // protected $table_form_via_form_sub_forms = 'form_via_form_sub_forms';
    // protected $table_form_via_form_sub_fields = 'form_via_form_sub_fields';
    // protected $table_form_via_form_sub_field_options = 'form_via_form_sub_field_options';
    
    // protected $table_form_via_form_sub_audits = 'form_via_form_sub_audits';
    // protected $table_form_via_form_sub_audit_answers = 'form_via_form_sub_audit_answers';

    public function getReportAuditList($array_arg)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00')
            ->where("fvf.company_id",$array_arg['company_id'])
            ->where("fvf.is_secondary",0)   //add condition for main form audit #vipin@16may2023
            ->group_by('fa.fvf_main_form_id');
        $res = $this->db->get();
        // print_r($res->result());
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getReportAuditData($array_arg)
    {
        $filter_date = explode('-', $array_arg['filter_date']);
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,CONCAT(ur.firstname," ",ur.lastname) audited_by,fa.area_id,fa.resource_id')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.fvf_main_form_id",$array_arg['fvf_main_form_id'])
            ->join("users ur", 'fa.user_id = ur.user_id')
            ->where("fa.deleted_at",'0000-00-00 00:00:00')
            ->where("fvf.company_id",$array_arg['company_id']);
            $this->db->where("MONTH(fa.created_at)",$filter_date['0']);
            $this->db->where("YEAR(fa.created_at)",$filter_date['1']);
        $res = $this->db->get();
        $data = $res->result_array();
        $i = 0;
        $start_date = "01-".$filter_date['0']."-".$filter_date['1'];
        $start_time = strtotime($start_date);

        $end_time = strtotime("+1 month", $start_time);

        for($i=$start_time; $i<$end_time; $i+=86400)
        {
            $date_list[] = $date = date('Y-m-d', $i);
            if($date >= date('Y-m-d')){
                break;
            }
        }
        foreach ($data as $value) {

            $key_date = substr($value['created_at'],0,10);
            $this->db->select("*");
            $this->db->where("fvf_main_audit_id",$value['fvf_main_audit_id']);
            $result[$key_date] = $value;
            $result[$key_date]['answers'] = $this->db->get($this->table_form_via_form_main_audit_answers)->result_array();
        }

        $all_question = $this->db->select('fmf.*,fms.fvf_section_name')
            ->from($this->table_form_via_form_main_fields." as fmf")
            ->join($this->table_form_via_form_main_sections." fms",'fmf.fvf_section_id = fms.fvf_section_id')
            ->where(array('fmf.fvf_main_form_id' => $array_arg['fvf_main_form_id'],"fmf.deleted_at" => "0000-00-00 00:00:00","fms.deleted_at" => "0000-00-00 00:00:00"))->order_by('fmf.fvf_section_id')->get()->result();
        $response['result'] = $result;
        $response['all_question'] = $all_question;
        $response['date_list'] = $date_list;
        return $response;
    }
}