<?php

require_once (APPPATH . '/libraries/expressions_calculation/Math.php');

Class FormViaFormReportModel extends CI_Model
{
    protected $table_form_via_form_field_types = 'form_via_form_field_types';
    
    protected $table_form_via_form_main_forms = 'form_via_form_main_forms';
    protected $table_form_via_form_main_fields = 'form_via_form_main_fields';
    protected $table_form_via_form_main_field_options = 'form_via_form_main_field_options';

    protected $table_form_via_form_main_audits = 'form_via_form_main_audits';
    protected $table_form_via_form_main_audit_answers = 'form_via_form_main_audit_answers';

    protected $table_form_via_form_sub_forms = 'form_via_form_sub_forms';
    protected $table_form_via_form_sub_fields = 'form_via_form_sub_fields';
    protected $table_form_via_form_sub_field_options = 'form_via_form_sub_field_options';
    
    protected $table_form_via_form_sub_audits = 'form_via_form_sub_audits';
    protected $table_form_via_form_sub_audit_answers = 'form_via_form_sub_audit_answers';

    public function getReportAuditList($array_arg)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,CONCAT(ur.firstname," ",ur.lastname) audited_by,fa.proxy_date')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->join("users ur", 'fa.user_id = ur.user_id')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00')
            ->where("fvf.company_id",$array_arg['company_id']);

        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->order_by("fa.created_at","desc");
        $res = $this->db->get();

        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    // function to make filter and pagintion of audit report #vipin@14Apr2023
    public function getReportAuditListFilter($array_arg)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,CONCAT(ur.firstname," ",ur.lastname) audited_by,fa.proxy_date,fa.is_draft_save',false)
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->join("users ur", 'fa.user_id = ur.user_id','left')
            ->where("fa.module_id",$array_arg['module_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00')
            ->where("fvf.company_id",$array_arg['company_id'])
            ->where("fvf.is_secondary",0); // add condition for main form audit #vipin@16may2023
        if($array_arg['is_limit']){
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        if(!empty($array_arg['searchValue'])){
            $this->db->group_start();
            $this->db->like('fa.fvf_main_audit_id',$array_arg['searchValue'] );
            $this->db->or_like('fvf.fvf_main_form_name', $array_arg['searchValue']); 
            $this->db->or_like('CONCAT(ur.firstname," ",ur.lastname)', $array_arg['searchValue']);
            $this->db->or_like("date_format(fa.created_at, '%d/%m/%Y')", $array_arg['searchValue']);
            $this->db->group_end();
        }
        $this->db->order_by("fa.created_at","desc");
        $res = $this->db->get();
        if($array_arg['is_total']){
            return $res->num_rows();
        }

        if ($res->num_rows() > 0){
            $data = $res->result();
            $result = array();
            foreach ($data as $value) {
                $auditqrpath = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
                $value->auditQRcode = file_exists($auditqrpath) ? site_url().$auditqrpath : '';

                $result[] = $value;
            }

            return $result;







            // return $res->result();
        }else{
            return array();
        }
    }

    public function getMainAuditDataReport($fvf_main_audit_id)
    {
        // @Nilesh@13032024-is_draft_save,approver_users,approve_status
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id,fvf.view_score_form,fa.site_id,fa.plant_id,fa.area_id,fvf.control_number,fa.resource_question,fa.resource_id,fa.subresource_question,fa.subresource_id,fa.proxy_date,fa.form_unique_number,fa.approve_status,fa.is_draft_save,fvf.approver_users,fa.module_id')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->where("fa.fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("fa.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("fa.fvf_main_audit_id");
        $res = $this->db->get($this->table_form_via_form_main_audits);
        if ($res->num_rows() > 0)
        {
            $data =  $res->row();
            $userdata = $this->User->getUserdataFromId($data->user_id);
            $data->audited_by = $userdata ? $userdata->name : "";
            return $data;
        }
        else
        {
            return "";
        }
    }
    
    public function getMainFormDataReport($array_arg)
    {
        $this->db->select("fvf_section_name,fvf_section_id,fvf_main_field_id,fvf_main_field_name,fvf_main_field_type,answer,answer_remark,answer_image,is_nc_marked,task_status,task_responsibility_id,task_completion_date,task_remark,task_target_date,task_completion_image,nc_remark,(SELECT fvf_main_field_info FROM form_via_form_main_fields WHERE fvf_main_field_id = form_via_form_main_audit_answers.fvf_main_field_id) as question_info");
        $res = $this->db->get_where($this->table_form_via_form_main_audit_answers, $array_arg);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getMainAuditSectionsNames($fvf_main_audit_id){
        $this->db->select("fvf_section_id,fvf_section_name");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->group_by("fvf_section_id");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getMainAuditReportSectionQuestionanswers($array_arg){
        $this->db->select("*");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("fvf_section_id",$array_arg['fvf_section_id']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }




    public function getMainAuditReportRemarksSectionQuestionanswers($array_arg){
        $this->db->select("*");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_section_id",$array_arg['fvf_section_id']);
        $this->db->where("answer_remark !=",'');
        $this->db->group_by('answer_remark'); 
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        } }

    
    public function fvfMainMaxQuestionNumberValue($question_id){
        $this->db->select("fvf_max_question_number");
        $this->db->where("fvf_main_field_id",$question_id);
        $res = $this->db->get("form_via_form_main_fields");
        if ($res->num_rows() > 0){
            $fvf_max_question_number = $res->row()->fvf_max_question_number;
            return $fvf_max_question_number ? $fvf_max_question_number : "";
        }else{
            return 0;
        }
    }
    public function fvfSubMaxQuestionNumberValue($question_id){
        $this->db->select("fvf_max_question_number");
        $this->db->where("fvf_sub_field_id",$question_id);
        $res = $this->db->get("form_via_form_sub_fields");
        if ($res->num_rows() > 0){
            $fvf_max_question_number = $res->row()->fvf_max_question_number;
            return $fvf_max_question_number ? $fvf_max_question_number : "";
        }else{
            return 0;
        }
    }

    public function getSubFormAuditsReport($array_arg)
    {
        $this->db->select('fa.fvf_sub_audit_id,fa.fvf_sub_form_id,fa.created_at,fvf.fvf_sub_form_name,CONCAT(ur.firstname," ",ur.lastname) audited_by')
            ->from($this->table_form_via_form_sub_audits." fa")
            ->join($this->table_form_via_form_sub_forms." fvf", 'fa.fvf_sub_form_id = fvf.fvf_sub_form_id')
            ->join("users ur", 'fa.user_id = ur.user_id')
            ->where("fa.fvf_main_audit_id",$array_arg['fvf_main_audit_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("fa.created_at","asc");
        $this->db->group_by("fa.fvf_sub_audit_id");
        $res = $this->db->get($this->table_form_via_form_sub_audits);

        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    /*  get secondary form audit data with filter with linked_mainaudit_id
    *   Created By: Vipin
    *   Created At: 16 May 2023
    */
    public function getSecondaryFormAuditsReport($array_arg)
    {
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,CONCAT(ur.firstname," ",ur.lastname) audited_by')
            ->from($this->table_form_via_form_main_audits." fa")
            ->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id')
            ->join("users ur", 'fa.user_id = ur.user_id')
            ->where("fa.linked_mainaudit_id",$array_arg['fvf_main_audit_id'])
            ->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->order_by("fa.created_at","asc");
        $this->db->group_by("fa.fvf_main_audit_id");
        $res = $this->db->get($this->table_form_via_form_main_audits);

        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    public function getSubFormDataReport($array_arg)
    {
        $this->db->select("fvf_sub_ans_id,fvf_sub_field_id,fvf_sub_field_name,fvf_sub_field_type,answer,answer_image,answer_remark,is_nc_marked,nc_remark,(SELECT fvf_sub_field_info FROM form_via_form_sub_fields WHERE fvf_sub_field_id = form_via_form_sub_audit_answers.fvf_sub_field_id) as question_info");
        $res = $this->db->get_where($this->table_form_via_form_sub_audit_answers, $array_arg);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*Nilesh Work Start*/
    public function getFormList($array_arg = array()){
        $this->db->select('f.*')
            ->from($this->table_form_via_form_main_forms." f")
            ->where("f.deleted_at",'0000-00-00 00:00:00')
            ->where("f.company_id",$array_arg['company_id']);
        $this->db->order_by("f.fvf_main_form_id","DESC");
        $result = $this->db->get()->result_array();
        return $result;
    }
    public function getMainformQueData($data = array()){

        $this->db->select("*");
        $this->db->from($this->table_form_via_form_main_fields);
        $this->db->where('fvf_main_form_id',$data['form_id']);
        $this->db->where('deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('fvf_main_field_id','ASC');
        $result = $this->db->get()->result_array();
        return $result;
    }
    public function getConsolidatedReportAuditlist($array_arg)
    {
        $this->db->select("fa.*");
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->where('fa.fvf_main_form_id',$array_arg['form_id']);
        $this->db->where('fa.deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('fa.created_at','ASC');
        $result = $this->db->get()->result();
        
        $data = array();
        foreach ($result as $key => $value) {
            $userdata = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
            $value->firstname = $userdata ? $userdata->firstname : "";
            $value->lastname = $userdata ? $userdata->lastname : "";
            $data[] = $value;
        }
        return $data;

    }
    public function getQuestionAnswer($array_arg){
        $this->db->select('*');
        $this->db->from($this->table_form_via_form_main_audit_answers);
        $this->db->where('fvf_main_audit_id',$array_arg['fvf_main_audit_id']);
        $this->db->where('fvf_main_field_id',$array_arg['fvf_main_field_id']);
        $res = $this->db->get();
        if($res->num_rows() > 0){
            return $res->row();
        }
        else{
            return '';
        }
    }
    public function getAuditQueAns($array_arg = array()){
        $this->db->select("fa.*,ur.firstname,ur.lastname");
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join("users ur", 'fa.user_id = ur.user_id');
        $this->db->where('fa.fvf_main_form_id',$array_arg['form_id']);
        $this->db->where('fa.deleted_at','0000-00-00 00:00:00');
        $this->db->order_by('fa.created_at','ASC');
        $result = $this->db->get()->result();
    }
    /*Nilesh Work end*/
    
    /* Detailed Report Kiran */
    public function detailedReportFormlist($array_arg){
        $this->db->select("fvf_main_form_id,fvf_main_form_name,module_id");
        $this->db->where("module_id",$array_arg['module_id']);
        $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_secondary",0); // add condition for main form audit #vipin@16may2023
        $res = $this->db->get("form_via_form_main_forms");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*@Nilesh 09/10/2023*/
    /*get secondary form question list */
    public function getSecondaryFormQues($array_arg){
        $this->db->select("fvf_main_field_id,fvf_main_form_id,fvf_main_field_name,fvf_main_field_type");
        $this->db->from("form_via_form_main_fields");
        $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_forms WHERE linked_main_form = ".$array_arg['fvf_main_form_id']." AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("fvf_main_form_id,order_sequence","ASC");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*Nilesh @27/07/2023*/
    public function get_audit_form_list($array_arg){
        $this->db->select("mf.fvf_main_form_id,mf.fvf_main_form_name,mf.module_id,ad.fvf_main_audit_id,ad.created_at");
        $this->db->from("form_via_form_main_forms AS mf");
        $this->db->join("form_via_form_main_audits AS ad","ad.fvf_main_form_id = mf.fvf_main_form_id");
        $this->db->where("mf.module_id",$array_arg['module_id']);
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mf.is_secondary",0); // add condition for main form audit #vipin@16may2023
        $this->db->group_by("mf.fvf_main_form_id");
        $this->db->order_by("ad.fvf_main_audit_id","DESC");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*@Nilesh 27/07/2023 get Secondary form list audit wise*/
    public function get_secondary_form_data($fvf_main_audit_id){
        $this->db->select("GROUP_CONCAT(mf.fvf_main_form_name) AS secondary_form");
        $this->db->from("form_via_form_main_forms AS mf");
        $this->db->join("form_via_form_main_audits AS ad","ad.fvf_main_form_id = mf.fvf_main_form_id");
        $this->db->where("ad.linked_mainaudit_id",$fvf_main_audit_id);
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("mf.is_secondary",1); // add condition for main form audit #vipin@16may2023
        // $this->db->group_by("mf.fvf_main_form_id");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->row()->secondary_form;
        }else{
            return "";
        }
    }
    public function detailedReportFormQuestions($array_arg){
        //Get Section Sequence
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("fvf_section_id IN (SELECT fvf_section_id FROM form_via_form_main_fields WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("order_sequence","asc");
        $res = $this->db->get("form_via_form_main_sections");
        $questionArr = array();
        if ($res->num_rows() > 0){
            $result = $res->result();
            
            foreach ($result as $key => $value) {
                $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
                $this->db->where("fvf_section_id",$value->fvf_section_id);
                $this->db->where("deleted_at","0000-00-00 00:00:00");
                if(!empty($array_arg['field_id1']) && !empty($array_arg['field_id2'])){
                    $this->db->where('fvf_main_field_id !=',$array_arg['field_id1']);
                    $this->db->where('fvf_main_field_id !=',$array_arg['field_id2']);
                }
                $this->db->order_by("order_sequence","asc");
                $question = $this->db->get("form_via_form_main_fields");
                // echo $this->db->last_query();
                if ($question->num_rows() > 0){
                    $questionList = $question->result();
                    foreach ($questionList as $qkey => $qvalue) {
                        $questionArr[] = $qvalue;
                    }
                }
            }
        }

        return $questionArr;
    }

    public function detailedReportFormAudits($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if(isset($array_arg['start_date']) && $array_arg['start_date']){
            $this->db->where('DATE(created_at) BETWEEN "'.date('Y-m-d',strtotime($array_arg['start_date'])).'" AND "'.date('Y-m-d',strtotime($array_arg['end_date'])).'" ');    
        }
        if(isset($array_arg['fvf_main_audit_id']) && !empty($array_arg['fvf_main_audit_id'])){
            $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        }
        if(isset($array_arg['area_id']) && !empty($array_arg['area_id'])){
            $this->db->where("area_id",$array_arg['area_id']);
        }
        if(isset($array_arg['module_id']) && !empty($array_arg['module_id'])){
            $this->db->where("module_id",$array_arg['module_id']);
        }
        if($array_arg["user_role"] && $array_arg["user_role"] == 3){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }

    // vipinnew #04Mar2024
    public function detailedReportFormAuditsNew($array_arg){
        $this->db->select('a.*,d.department_name,m.material_type,u.firstname,u.lastname');
        $this->db->where("a.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->join('departments d','d.department_id = a.area_id','left'); 
        $this->db->join('material_types m','m.materialtype_id = a.sku_id','left'); 
        $this->db->join('users u','u.user_id = a.user_id','left'); 
        if(isset($array_arg['start_date']) && $array_arg['start_date']){
            $this->db->where('DATE(a.created_at) BETWEEN ' . $this->db->escape(date('Y-m-d', strtotime($array_arg['start_date']))) . ' AND ' . $this->db->escape(date('Y-m-d', strtotime($array_arg['end_date']))), null, false);    
        }
        if(isset($array_arg['searchValue']) && $array_arg['searchValue']){
            $like = $this->sqlSearchLike($array_arg['searchValue']);
            $exact = $this->db->escape((string) $array_arg['searchValue']);
            $where_search = "(d.department_name like " . $like . " OR m.material_type like " . $like . " OR a.fvf_main_audit_id = " . $exact . " OR a.created_at like " . $like . " OR CONCAT(u.firstname, ' ', u.lastname) like " . $like . " )";
            $this->db->where($where_search, null, false);    
        }
        if(isset($array_arg['fvf_main_audit_id']) && !empty($array_arg['fvf_main_audit_id'])){
            $this->db->where("a.fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        }
        if($array_arg["user_role"] && $array_arg["user_role"] == 3){
            $this->db->where("a.user_id",$array_arg['user_id']);
        }
        if($array_arg['is_limit']){
            $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        }
        $this->db->where("a.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("a.created_at","desc");
        
        $res = $this->db->get("form_via_form_main_audits a");
        if (!$res->num_rows() > 0){
            return $array_arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
        if($array_arg['is_total']){
            return count($result);
        }
        return $result;
    }

    public function all_audit_id($array_arg){
        $this->db->select('group_concat(fvf_main_audit_id)');
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if(isset($array_arg['start_date']) && $array_arg['start_date']){
            $this->db->where('DATE(created_at) BETWEEN "'.date('Y-m-d',strtotime($array_arg['start_date'])).'" AND "'.date('Y-m-d',strtotime($array_arg['end_date'])).'" ');    
        }
        // if(isset($array_arg['fvf_main_audit_id']) && !empty($array_arg['fvf_main_audit_id'])){
        //     $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        // }
        // if(isset($array_arg['area_id']) && !empty($array_arg['area_id'])){
        //     $this->db->where("area_id",$array_arg['area_id']);
        // }
        // if(isset($array_arg['module_id']) && !empty($array_arg['module_id'])){
        //     $this->db->where("module_id",$array_arg['module_id']);
        // }
        if($array_arg["user_role"] && $array_arg["user_role"] == 3){
            $this->db->where("user_id",$array_arg['user_id']);
        }
        // if($array_arg['is_limit']){
        //     $this->db->limit($array_arg['rowperpage'], $array_arg['start']);
        // }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        
        $res = $this->db->get("form_via_form_main_audits");
        $result = $res->result();
        return $result;
    }

    /* Get Audit detail of sub form by sub audit id
    Created By: Vipin
    Created At: 03Oct2023
    */
    public function detailedReportSubFormAudits($array_arg){
        
        $this->db->where("fvf_sub_audit_id",$array_arg['fvf_sub_audit_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_sub_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }


    public function detailedReportFormAuditAnswers($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'open_nc'){
            $where = "task_completion_at is null";
            $this->db->where($where);
            $this->db->where("task_status",'1');
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'close_nc'){
            $where = "task_completion_at is not null";
            $this->db->where($where);
            $this->db->where("task_status",'2');
        }
        if(isset($array_arg['form_type']) && $array_arg['form_type'] == 'total_nc'){
            $where = '(task_status="2" or task_status = "1")';
            $this->db->where($where);
        }
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }   
    }
    public function detailedReportSubFormQuestions($array_arg){
        $this->db->where("fvf_sub_form_id IN (SELECT fvf_sub_form_id FROM form_via_form_sub_forms WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND deleted_at = '0000-00-00 00:00:00')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    /* Get SubForm Question by subform id
    Created By: Vipin
    Created At: 03Oct2023
    */
    public function subFormQuestions($array_arg){
        $this->db->where("fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_sub_fields");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function detailedReportSubFormAuditAnswers($array_arg){
        $this->db->where("fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$array_arg['fvf_main_audit_id'].")");
        $this->db->where("fvf_sub_field_id",$array_arg['question_id']);
        $res = $this->db->get("form_via_form_sub_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function detailedReportlastAuditedSubForm($fvf_main_audit_id){
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->order_by("created_at","desc");
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_sub_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function detailedReportFormMachines($array_arg){
        $this->db->select("la.location_name as machine_name,GROUP_CONCAT(fa.created_at) as created_at_audit");
        $this->db->from("form_via_form_main_audits fa");
        $this->db->join("locations la","la.location_id = fa.resource_id");
        $this->db->where("fa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("fa.deleted_at","0000-00-00 00:00:00");
        if($array_arg['filterMonth']){
            $this->db->where("MONTH(fa.created_at)",$array_arg['filterMonth']);
        }
        if($array_arg['filterYear']){
            $this->db->where("YEAR(fa.created_at)",$array_arg['filterYear']);
        }
        $this->db->group_by("fa.resource_id");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getLastClosedNCDetail($fvf_main_audit_id){
        $this->db->select("task_responsibility_id,fvf_main_field_name,task_assigned_at,task_completion_at,task_remark,task_completion_image");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status",2);
        $this->db->where("task_completion_at !=",NULL);
        $this->db->order_by("task_completion_at","desc");
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            $data = $res->row();
            $closer_user = $this->CommonConnectionModel->getIdWiseData("users","user_id",$data->task_responsibility_id);
            $data->closed_by = $closer_user ? $closer_user->firstname." ".$closer_user->lastname : "";
            return $data;
        }else{
            return "";
        }
    }
    public function sparePartUsedNameHideQuestion($fvf_sub_ans_id){
        $this->db->where("fvf_sub_ans_id",$fvf_sub_ans_id);
        $this->db->where("answer_type","Material");
        $res = $this->db->get("form_via_form_sub_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function sparePartUsedNameMainformHideQuestion($fvf_main_ans_id){
        $this->db->where("fvf_main_ans_id",$fvf_main_ans_id);
        $this->db->where("answer_type","Material");
        $res = $this->db->get("form_via_form_main_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function hideQuestionAuditData($fvf_main_ans_id){
        $this->db->where("fvf_main_ans_id",$fvf_main_ans_id);
        $res = $this->db->get("form_via_form_main_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }
    }
    public function hideQuestionAuditDataSub($fvf_sub_ans_id){
        $this->db->where("fvf_sub_ans_id",$fvf_sub_ans_id);
        $res = $this->db->get("form_via_form_sub_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }
    }
    public function detailedReportFormAuditAnswersNew($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }

    //vipin @03Oct2023
    public function detailedReportSubFormAuditAnswers1($array_arg){
        $this->db->where("fvf_sub_audit_id",$array_arg['fvf_sub_audit_id']);
        $this->db->where("fvf_sub_field_id",$array_arg['question_id']);
        $res = $this->db->get("form_via_form_sub_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    /*to get the answer of a field in a audit
    * Created By: Vipin 
    * Created At: 24 July 2023 
    */
    public function detailedReportSecondaryFormAuditAnswersNew($array_arg){ 
        $this->db->where("linked_mainaudit_id",$array_arg['linked_mainaudit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        // $this->db->group_by("fvf_main_field_id");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }   
    }
    public function detailedReportSubFormAuditAnswersNew($array_arg){
        $this->db->where("fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$array_arg['fvf_main_audit_id'].")");
        $this->db->where("fvf_sub_field_id",$array_arg['question_id']);
        $res = $this->db->get("form_via_form_sub_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return "";
        }
    }
    
    /* end - detailed report*/

    /* Machine audit report*/
    public function getMachineReportAuditList($array_arg){
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fvf.fvf_main_form_name,fa.user_id');
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fa.fvf_main_form_id = fvf.fvf_main_form_id');
        $this->db->where("fa.module_id",$array_arg['module_id']);
        $this->db->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("fvf.company_id",$array_arg['company_id']);
        //$this->db->where("(fa.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_type = 'Radio') AND fa.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_type = 'Resource'))");

        $this->db->where("(fa.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_type IN ('Radio','Resource')))");
        $this->db->group_by("fa.fvf_main_audit_id");
        $this->db->order_by("fa.created_at","desc");
        $res = $this->db->get($this->table_form_via_form_main_audits);
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $user_data = $this->CommonConnectionModel->getIdWiseData("users","user_id",$value->user_id);
                $value->audited_by = $user_data ? $user_data->firstname." ".$user_data->lastname : "";
                $data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
    }

    public function getMachineReportMachineData($fvf_main_audit_id){
        $this->db->select("answer,created_at");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("fvf_main_field_type","Resource");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function getMachineReportSectionNames($fvf_main_audit_id){
        $this->db->select("fvf_section_id,fvf_section_name");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $this->db->where("fvf_main_field_type","Radio");
        $this->db->group_by("fvf_section_id");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getMachineReportSectionQuestionanswers($array_arg){
        $this->db->select("form_via_form_main_audit_answers.*,(SELECT fvf_main_field_option_value FROM form_via_form_main_field_options WHERE fvf_main_field_option_id = form_via_form_main_audit_answers.fvf_main_field_option_id) as fvf_main_field_option_value");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_section_id",$array_arg['fvf_section_id']);
        $this->db->where("fvf_main_field_type","Radio");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* end*/

    /* Checksheet audit report*/
    public function getReportChecksheetAuditList($arg){
        // @Nilesh@12032024-approved_draft_status 
        $this->db->select('fa.fvf_main_audit_id,fa.fvf_main_form_id,fa.created_at,fa.user_id,fa.approve_status,fa.auditor_signature,fa.form_unique_number,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" WHEN fa.approve_status = 2 THEN "Rejected" END) as approve_status_name,(CASE WHEN fa.is_draft_save = 1 THEN "Draft" WHEN fa.is_draft_save = 0 THEN "Completed" END) as approved_draft_status,fa.site_id,fa.plant_id,fa.area_id,fa.is_draft_save,mf.fvf_main_form_name');
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join($this->table_form_via_form_main_forms." mf","mf.fvf_main_form_id = fa.fvf_main_form_id");
        $this->db->where("fa.deleted_at",'0000-00-00 00:00:00');
        $this->db->where("mf.is_secondary",0); // add condition for main form audit #vipin@16may2023
        if($arg['fvf_main_form_id']){
            $this->db->where("fa.fvf_main_form_id",$arg['fvf_main_form_id']);
        }
        if($arg['module_id']){
            $this->db->where("fa.module_id",$arg['module_id']);
        }
        if($arg['fromdate'] && $arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $arg['fromdate']) . " AND " . $this->db->escape((string) $arg['todate']) . ")", null, false);
        }
        if($arg['searchValue']){
            $this->db->having("(approve_status_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fa.fvf_main_audit_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fa.form_unique_number LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        $this->db->order_by("fa.created_at","desc");
        
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }

        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }
        
        $data = array();
        foreach ($result as $key => $value) {
            
            $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),'firstname,lastname,user_id')[0] ?? "";
            $value->audited_by = $user_data ? $user_data->firstname." ".$user_data->lastname : "";
            
            $nc_status = $this->checkAnyNCinAudit($value->fvf_main_audit_id);
            $value->nc_status = $nc_status ? "contain_nc" : "allok";
            $value->nc_status_name = $nc_status ? "Contain NC" : "AllOk";
            
            $value->audited_date = date("d/m/Y h:i A",strtotime($value->created_at));
            $value->auditor_signature_url = $value->auditor_signature && file_exists("uploads/form_via_form/auditor_signature/".$value->auditor_signature) ?  site_url()."uploads/form_via_form/auditor_signature/".$value->auditor_signature : "";
        
            $audit_qrcode = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
            $value->is_qrcode = file_exists($audit_qrcode) ? "yes" : NULL;

            // $value->fvf_main_form_name = $arg['formdata']->fvf_main_form_name;
            $value->fvf_main_form_name = $value->fvf_main_form_name ?? '';

            $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,'area_id'=>$value->area_id);
            $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
            $value->site_name = $infra_data->site_name ?? "";
            $value->plant_name = $infra_data->plant_name ?? "";
            $value->area_name = $infra_data->area_name ?? "";

            $data[] = $value;
        }
        return $data;
    }

    public function getReportCombineChecksheetAuditList($arg){
        $this->db->select('fa.fvf_main_audit_id,fa.resource_id,fa.fvf_main_form_id,fa.created_at,fa.user_id,fa.approve_status,fa.auditor_signature,fa.form_unique_number,(CASE WHEN fa.approve_status = 0 THEN "Pending" WHEN fa.approve_status = 1 THEN "Approved" WHEN fa.approve_status = 2 THEN "Rejected" END) as approve_status_name,fa.site_id,fa.plant_id,mf.fvf_main_form_name');
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join($this->table_form_via_form_main_forms." mf","mf.fvf_main_form_id = fa.fvf_main_form_id");
        $this->db->where("fa.deleted_at",'0000-00-00 00:00:00');
        if($arg['fvf_main_form_id']){
            $this->db->where_in("fa.fvf_main_form_id",$arg['fvf_main_form_id'],false);
        }
        if($arg['module_id']){
            $this->db->where("fa.module_id",$arg['module_id']);
        }
        if($arg['fromdate'] && $arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $arg['fromdate']) . " AND " . $this->db->escape((string) $arg['todate']) . ")", null, false);
        }
        if($arg['searchValue']){
            $this->db->having("(approve_status_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fa.fvf_main_audit_id LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fa.form_unique_number LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        $this->db->order_by("fa.created_at","desc");
        
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }

        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }
        
        $data = array();
        foreach ($result as $key => $value) {
            
            $user_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),'firstname,lastname,user_id')[0] ?? "";
            $value->audited_by = $user_data ? $user_data->firstname." ".$user_data->lastname : "";
            // add resource name #vipin@01Aug2023
            $value->resource_name = '';
            if($value->resource_id){
                $location_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id),'location_name')[0] ?? "";
                if(!empty($location_data)){
                    $value->resource_name = $location_data->location_name;
                }
            }
            //end
            $nc_status = $this->checkAnyNCinAudit($value->fvf_main_audit_id);
            $value->nc_status = $nc_status ? "contain_nc" : "allok";
            $value->nc_status_name = $nc_status ? "Contain NC" : "AllOk";
            
            $value->audited_date = date("d/m/Y h:i A",strtotime($value->created_at));
            $value->auditor_signature_url = $value->auditor_signature && file_exists("uploads/form_via_form/auditor_signature/".$value->auditor_signature) ?  site_url()."uploads/form_via_form/auditor_signature/".$value->auditor_signature : "";
        
            $audit_qrcode = IMAGES_UPLOAD_DISPLAY_PATH."form_via_form/audit_qrcodes/qrcodeaudit_".$value->fvf_main_audit_id.".png";
            $value->is_qrcode = file_exists($audit_qrcode) ? "yes" : NULL;

            // $value->fvf_main_form_name = $arg['formdata']->fvf_main_form_name;
            $value->fvf_main_form_name = $value->fvf_main_form_name ?? '';

            $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,'area_id'=>$value->area_id);
            $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
            $value->site_name = $infra_data->site_name ?? "";
            $value->plant_name = $infra_data->plant_name ?? "";
            $value->area_name = $infra_data->area_name ?? "";

            $data[] = $value;
        }
        return $data;
    }
    public function checkAnyNCinAudit($fvf_main_audit_id){
        $this->db->select("fvf_main_audit_id");
        $this->db->where("is_nc_marked",1);
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function fvfAuditSitePlantName($array_arg){
        $data = (object)array("site_name"=>"","plant_name"=>"","area_name"=>"","resource_name"=>"","subresource_name"=>"","sku_name"=>"");
        if($array_arg['site_id']){
            $res = $this->db->query("SELECT site_name FROM sites WHERE site_id = '".$array_arg['site_id']."'");
            $data->site_name = $res->num_rows() > 0 ? $res->row()->site_name : "";
        }
        if($array_arg['plant_id']){
            $res = $this->db->query("SELECT plant_name FROM plants WHERE plant_id = '".$array_arg['plant_id']."'");
            $data->plant_name = $res->num_rows() > 0 ? $res->row()->plant_name : "";
        }
        if($array_arg['area_id']){
            $res = $this->db->query("SELECT department_name as area_name FROM departments WHERE department_id = '".$array_arg['area_id']."'");
            $data->area_name = $res->num_rows() > 0 ? $res->row()->area_name : "";
        }
        if($array_arg['resource_id']){
            $res = $this->db->query("SELECT location_name as resource_name FROM locations WHERE location_id = '".$array_arg['resource_id']."'");
            $data->resource_name = $res->num_rows() > 0 ? $res->row()->resource_name : "";
        }
        if($array_arg['subresource_id']){
            $res = $this->db->query("SELECT subresource_name as subresource_name FROM subresources WHERE subresource_id = '".$array_arg['subresource_id']."'");
            $data->subresource_name = $res->num_rows() > 0 ? $res->row()->subresource_name : "";
        }
        if($array_arg['sku_id']){
            $res = $this->db->query("SELECT material_type FROM material_types WHERE materialtype_id = '".$array_arg['sku_id']."'");
            $data->sku_name = $res->num_rows() > 0 ? $res->row()->material_type : "";
        }
        return $data;
    }
    /* end*/
    /* NC report*/
    public function getNCReportNClist($array_arg){
        $this->db->select("fvf.fvf_main_form_name,fa.user_id,fan.*,(CASE WHEN fa.approve_status = 0 THEN 'Pending' WHEN fa.approve_status = 1 THEN 'Approved' WHEN fa.approve_status = 2 THEN 'Rejected' END) as approve_status_name,(CASE WHEN fan.task_status = 0 OR fan.task_status = 1 THEN 'Pending' WHEN fan.task_status = 2 THEN 'Completed' WHEN fan.task_status = 3 THEN 'Hold' END) as task_status_name,fa.created_at as audit_date,fa.approved_at,fa.site_id,fa.plant_id,fa.area_id");
        $this->db->from($this->table_form_via_form_main_audit_answers." fan");
        $this->db->join($this->table_form_via_form_main_audits." fa", 'fa.fvf_main_audit_id = fan.fvf_main_audit_id');
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fa.fvf_main_form_id');
        $this->db->where("fan.is_nc_marked",1);
        if(isset($array_arg['report_type']) && $array_arg['report_type'] != ''){
            if($array_arg['report_type'] == 'nc_close'){
                // $this->db->where('fan.task_status','2');
                $this->db->where("fan.task_status",2);
                $this->db->where("fan.is_nc_marked = ",1);
            }
            if($array_arg['report_type'] == 'nc_open'){
                $this->db->where("fan.task_status = ",1);
                $this->db->where("fan.is_nc_marked = ",1);
                // $where_in = '(fan.task_status="0" or fan.task_status = "1")';
                // $this->db->where($where_in);
            }
        }
        $this->db->where("fvf.module_id",$array_arg['module_id']);
        $this->db->where("fvf.company_id",$array_arg['company_id']);
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(fan.created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->where("fa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fan.deleted_at","0000-00-00 00:00:00");
        $this->db->group_by("fan.fvf_main_ans_id");
        $this->db->order_by("fan.created_at","desc");
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    
    public function getNCReportNClistNew($array_arg){

        $ncsql = "SELECT fma.*,fa.updated_at as audit_date,fa.user_id as auditor_id,fa.approve_status,fa.approved_at,fa.site_id,fa.plant_id,fa.area_id,fa.resource_id FROM form_via_form_main_audit_answers fma JOIN form_via_form_main_audits fa ON fma.fvf_main_audit_id = fa.fvf_main_audit_id WHERE fma.is_nc_marked = 1 AND fa.module_id = '".$array_arg['module_id']."' AND fa.deleted_at = '0000-00-00 00:00:00' AND fma.deleted_at = '0000-00-00 00:00:00'"; // add condition is_secondary_audit for main form audit #vipin@16may2023
        if($array_arg['fromdate'] && $array_arg['todate']) {
            $ncsql .= " AND (DATE(fa.updated_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")";
        }
        if($array_arg['report_type'] == 'nc_close'){
            $ncsql .= " AND (fma.task_status = 2)";
        }
        if($array_arg['report_type'] == 'nc_open'){
            $ncsql .= " AND (fma.task_status = 1)";
        }


         if($array_arg['checksheet_type'] == 'secondary_form'){
            $ncsql .= " AND fa.is_secondary_audit = 1";
        }
        else
        {
            $ncsql .= " AND fa.is_secondary_audit = 0";
        }
        
        $ncsql .=" ORDER BY fa.updated_at DESC";
        
        $ncdata = $this->db->query($ncsql);

        if($ncdata->num_rows() > 0){

            $results = $ncdata->result();
            $data = array();

            foreach ($results as $key => $value) {

                $value->task_completion_date = $value->task_completion_date !='0000-00-00' ? $value->task_completion_date : '';

                $form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$value->fvf_main_form_id),"fvf_main_form_name,deleted_at,nc_form_id");
                $form_data = $form_data ? $form_data[0] : "";
                if($form_data->deleted_at !='0000-00-00 00:00:00'){
                    continue;
                }
                $value->fvf_main_form_name = $form_data->fvf_main_form_name;
                
                $value->task_responsibility_name = "";

                if($value->task_responsibility_id){
                    $taskuser_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->task_responsibility_id),"firstname,lastname,user_id");
                    $value->task_responsibility_name = $taskuser_data ? $taskuser_data[0]->firstname." ".$taskuser_data[0]->lastname : "";
                }else{
                    if($value->workflow_userids){
                        $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);
                    }
                }
                $value->nc_audit_id = '';
                $value->nc_audit_form_name = '';
                if(!empty($form_data->nc_form_id)){
                    $nc_data = $this->Sitefunction->fetchData("form_via_form_main_audits",array("nc_id"=>$value->fvf_main_ans_id),"fvf_main_audit_id");
                    $nc_form_data = $this->Sitefunction->fetchData("form_via_form_main_forms",array("fvf_main_form_id"=>$form_data->nc_form_id),"fvf_main_form_name");
                         $value->nc_audit_form_name = $nc_form_data[0]->fvf_main_form_name;
                         $value->nc_form_id = $form_data->nc_form_id;
                     
                    if(!empty($nc_data)){
                        $value->nc_audit_id = $nc_data[0]->fvf_main_audit_id;
                         
                    }
                }
                else
                {
                    $value->nc_audit_id = 'NA';
                }

                $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),"firstname,lastname,user_id");
                $value->audited_by = $auditor_data ? $auditor_data[0]->firstname." ".$auditor_data[0]->lastname : "";
                
                $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,"area_id"=>$value->area_id,"resource_id"=>$value->resource_id);
                $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
                $value->site_name = $infra_data->site_name;
                $value->plant_name = $infra_data->plant_name;
                $value->area_name = $infra_data->area_name;
                $value->resource_name = $infra_data->resource_name;

                $value->task_status_name = $value->task_status == 0 || $value->task_status == 1 ? "Pending" : ( $value->task_status == 3 ? "Hold" : "Completed" );

                $value->approve_status_name = $value->approve_status == 0 ? 'Pending' : ($value->approve_status == 1 ? 'Approved' : 'Rejected');

                $data[] = $value;
            }
            
            return $data;

        }else{
            return array();
        }
    }

    /* end*/

    /* Machine history report */
    public function getMachineHistoryStaticReportAudits($array_arg){
        $this->db->select("fvf.fvf_main_form_name,fa.*");
        $this->db->from($this->table_form_via_form_main_audits." fa");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fa.fvf_main_form_id');
        $this->db->where_in("fvf.module_id",$array_arg['module_id']);
        $this->db->where("fvf.company_id",$array_arg['company_id']);
        //$this->db->where("fvf.user_id",$array_arg['user_id']);
        $this->db->where("fa.deleted_at","0000-00-00 00:00:00");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->order_by("fa.created_at","desc");
        $this->db->group_by("fa.fvf_main_audit_id");
        $res = $this->db->get($this->table_form_via_form_main_audits);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getMachineHistoryBreakdownMainQuestionAnswer($array_arg){
        $this->db->select("answer");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['fvf_main_field_id']);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getMachineHistorySubformData($array_arg){
        $this->db->select("answer");
        $this->db->where("fvf_sub_audit_id IN (SELECT fvf_sub_audit_id FROM form_via_form_sub_audits WHERE fvf_main_audit_id = ".$array_arg['fvf_main_audit_id'].")");
        $this->db->where("fvf_sub_form_id",$array_arg['fvf_sub_form_id']);
        $this->db->where("fvf_sub_field_id",$array_arg['fvf_sub_field_id']);
        $res = $this->db->get($this->table_form_via_form_sub_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }

    public function getMachineHistoryMaintenanceMainQuestionAnswer($array_arg)
    {
        $this->db->select("answer,fvf_main_field_name,fvf_main_ans_id");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("answer",$array_arg['option_name']);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function getMachineHistoryMaitenanceCorrectiveActionData($array_arg){
        $this->db->select("fvf_main_op_quest_audit_id,fvf_main_op_quest_answer");
        $this->db->where("fvf_main_ans_id",$array_arg['fvf_main_ans_id']);
        $this->db->where("answer_type","Material");
        $res = $this->db->get("form_via_form_main_opt_quest_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function getMachineHistoryMachineQuestionData($array_arg){
        $this->db->select("answer");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_name",$array_arg['question_name']);
        $res = $this->db->get($this->table_form_via_form_main_audit_answers);
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    public function getMachineHistoryMaterialDataFromName($array_arg){
        $company_id = $this->session->userdata('company_data')['company_id'];
        $this->db->where("material_name",$array_arg['material_name']);
        $this->db->where("company_id",$company_id);
        $res = $this->db->get("materials_new");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    /* End*/

    /* Scheduling Report */
    public function schedulingReportList($array_arg){
        $this->db->select("fvf.fvf_main_form_name,fs.*");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        $this->db->where("fs.module_id",$array_arg['module_id']);
        $this->db->where("fs.fvf_schedule_enddate >=",date("Y-m-d"));
        $this->db->where("fs.fvf_schedule_startdate <=",date("Y-m-d"));
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("fs.created_at","desc");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function totalScheduleBetweenDate($array_arg){
        
        $start_date = $array_arg['start_date'];
        $end_date = $array_arg['end_date'];
        $frequency = $array_arg['frequency'];
        $frequency_days = $array_arg['frequency_days'];
        $total_schedule = 0;

        if($start_date == $end_date){
            return 1;
        }

        if($frequency == "Monthly"){
            $months = ((strtotime($end_date) - strtotime($start_date))/(60*60*24*30));
            $total_schedule = $months ? ceil($months) : 1;
        }

        if($frequency == "Weekly"){
            $sql = "SELECT DATEDIFF('".$end_date."', '".$start_date."')/7 AS weeks";
            $res = $this->db->query($sql);
            $weeks = $res->row()->weeks;
            $total_schedule = $weeks && $weeks > 0 ? ceil($weeks) : 1;
        }

        if($frequency == "Daily"){
            $sql = "SELECT DATEDIFF('".$end_date."', '".$start_date."') as days";
            $res = $this->db->query($sql);
            $total_schedule = $res->row()->days;
        }

        if($frequency == "Custom"){
            $sql = "SELECT DATEDIFF('".$end_date."', '".$start_date."') as days";
            $res = $this->db->query($sql);
            $days_diff = $res->row()->days;
            $total_schedule = $days_diff > $frequency_days ? floor($days_diff / $frequency_days) : 1;
        }

        return $total_schedule;

    }
    public function totalAuditedSchedule($schedule_id){
        $this->db->where("fvf_schedule_id",$schedule_id);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    /* end*/

    /* Pdf modification for display score */
    public function fvfAuditOverallScore($array_arg){
        $sql = "SELECT IFNULL(SUM(answer),0) as total_score FROM form_via_form_main_audit_answers WHERE answer REGEXP '^[0-9]+$' AND fvf_main_audit_id = '".$array_arg['fvf_main_audit_id']."'";
        if($array_arg['fvf_section_id']){
            $sql .=" AND fvf_section_id = '".$array_arg['fvf_section_id']."'";
        }
        $res = $this->db->query($sql);
        if ($res->num_rows() > 0){
            return $res->row()->total_score;
        }else{
            return 0;
        }
    }
    /* end */

    /* ------------------------- 10-07-2021 -------------------------------- */

    /* MTTR Report */
    public function mttrReportMachineList($array_arg){
        $month_check = "";
        if($array_arg['filterMonth']){ 
            $month_check .= " AND (MONTH(created_at) = ".$array_arg['filterMonth'].")";
        }
        if($array_arg['filterYear']){ 
            $month_check .= " AND (YEAR(created_at) = ".$array_arg['filterYear'].")";
        }
        $this->db->select("location_id as machine_id,location_name as machine_name");
        $this->db->where("location_id IN (SELECT resource_id FROM form_via_form_main_audits WHERE 1=1 ".$month_check.")");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("location_status",1);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function mttrReportFindMTTR($array_arg){
        $month_check = "";
        if($array_arg['filterMonth']){ 
            $month_check .= " AND (MONTH(created_at) = ".$array_arg['filterMonth'].")";
        }
        if($array_arg['filterYear']){ 
            $month_check .= " AND (YEAR(created_at) = ".$array_arg['filterYear'].")";
        }
        $res = $this->db->query("SELECT fvf_main_audit_id,created_at,AVG(TIMESTAMPDIFF(MINUTE,
            (SELECT MAX(created_at) FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND
            (resource_id = ".$array_arg['resource_id']." AND module_id = ".$array_arg['module_id'].") ".$month_check." AND created_at < t.created_at),created_at )) time_diff
            FROM form_via_form_main_audits t WHERE deleted_at = '0000-00-00 00:00:00' AND (resource_id = ".$array_arg['resource_id']." AND module_id = ".$array_arg['module_id']." ".$month_check.") ORDER BY fvf_main_audit_id DESC");
        if ($res->num_rows() > 0){
            return $res->row()->time_diff;
        }else{
            return "";
        }
    }
    /* End */

    /* Section peformance report */
    public function getAuditedForms($array_arg){
        $this->db->select("fvf_main_form_id,fvf_main_form_name");
        $this->db->where("module_id",$array_arg['module_id']);

        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE (DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ") AND deleted_at = '0000-00-00 00:00:00')", null, false);
        }else{
            $this->db->where("fvf_main_form_id IN (SELECT fvf_main_form_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00')");
        }
        
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_secondary",0); // add condition for main form audit #vipin@16may2023
        $res = $this->db->get("form_via_form_main_forms");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFormAudits($array_arg){
        $this->db->select("*,(SELECT department_name FROM departments WHERE department_id = fa.area_id) as area_name");
        $this->db->from("form_via_form_main_audits fa");
        $this->db->where("fa.fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("fa.deleted_at","0000-00-00 00:00:00");
        
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(fa.created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }

        $this->db->order_by("created_at","DESC");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function getFormSections($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("form_via_form_main_sections");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* End */

    /* Summary Report */
    public function fvfTotalAudits($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function fvfTotalNC($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_nc_marked",1);
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00')");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function fvfTotalNcPending($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status !=",2);
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00')");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    public function fvfTotalNcClosed($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status",2);
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00')");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->num_rows();
        }else{
            return 0;
        }
    }
    /* End */

    /* Scoring report */
    public function getAuditedAreas($array_arg){
        $date_check = "";
        if($array_arg['fromdate']) { 
            $date_check .= " AND (DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")";
        }
        $this->db->select("department_id as area_id,department_name as area_name");
        $this->db->where("department_id IN (SELECT area_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND module_id = '".$array_arg['module_id']."' ".$date_check.")");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function scoringReportTotalScore($array_arg){
        $date_check = "";
        if($array_arg['fromdate']) { 
            $date_check .= " AND (DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")";
        }
        $this->db->select("SUM(ff.fvf_max_question_number) as total_score,SUM(faa.answer) as actual_score");
        $this->db->from("form_via_form_main_audit_answers faa");
        $this->db->join("form_via_form_main_fields ff ","ff.fvf_main_field_id = faa.fvf_main_field_id");
        $this->db->where_in("faa.fvf_main_field_type",array("Radio","Scoring"));
        $this->db->where("faa.fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND module_id = '".$array_arg['module_id']."' AND area_id = '".$array_arg['area_id']."' ".$date_check.")");
        $this->db->where("ff.deleted_at","0000-00-00 00:00:00");
        $this->db->where("faa.deleted_at","0000-00-00 00:00:00");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    /* end */

    /* Scheduling status report */
    public function schedulingStatusReportList($array_arg){
        $this->db->select("fvf.fvf_main_form_name,fs.*");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        $this->db->where("fs.module_id",$array_arg['module_id']);
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf.deleted_at","0000-00-00 00:00:00");
        if($array_arg['filterMonth']){
            $this->db->where("MONTH(fs.fvf_schedule_startdate)",$array_arg['filterMonth']);
        }
        $this->db->order_by("fs.created_at","desc");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function schedulingStatusReportFormWiseList($array_arg){
        $this->db->select("*,(CASE WHEN (fvf_schedule_frequency = 'Monthly') THEN 'MONTH' WHEN (fvf_schedule_frequency = 'Weekly') THEN 'WEEK' WHEN (fvf_schedule_frequency = 'Daily') THEN 'DAY' WHEN (fvf_schedule_frequency = 'Custom') THEN 'DAY' END) as frequency");
        $this->db->where("fvf_main_form_id",$array_arg['form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_schedules");
        if ($res->num_rows() > 0){
            $result = $res->result();
            $data = array();
            foreach ($result as $key => $value) {
                $start_date = $value->fvf_schedule_startdate;
                if($value->fvf_schedule_frequency == "Custom"){
                    $end_date_str = strtotime($value->fvf_schedule_enddate);
                    $start_date_str = strtotime($value->fvf_schedule_startdate);
                    $datediff = $end_date_str - $start_date_str;
                    $daydiff = round($datediff / (60 * 60 * 24));
                    if($daydiff > 3){
                        $start_date = date('Y-m-d', strtotime('-3 days', strtotime($value->fvf_schedule_startdate)));
                    }
                }
                $frequency_days = $value->fvf_schedule_frequency == "Custom" ? $value->fvf_schedule_frequency_days : 1;
                $array_date = array("start_date"=>$start_date,"end_date"=>$value->fvf_schedule_enddate,"frequency"=>$value->frequency,"frequency_days"=>$frequency_days,"frequency_value"=>$value->fvf_schedule_frequency);
                $dates = $this->findDateRangeBetweenDates($array_date);
                $value->dates = $dates;
                $data[] = $value;
            }
            return $data;
        }else{
            return array();
        }
    }

    function findDateRangeBetweenDates($arraycheck){
        $res = $this->db->query("SELECT ADDDATE('".$arraycheck['start_date']."', INTERVAL @i:=@i+".$arraycheck['frequency_days']." ".$arraycheck['frequency'].") AS date
        FROM (
        SELECT a.a
        FROM (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS a
        CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS b
        CROSS JOIN (SELECT 0 AS a UNION ALL SELECT 1 UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9) AS c
        ) a
        JOIN (SELECT @i := -1) r1
        WHERE
        @i <= TIMESTAMPDIFF(".$arraycheck['frequency'].",'".$arraycheck['start_date']."', '".$arraycheck['end_date']."')");
        if ($res->num_rows() > 0){
            $dates = $res->result();
            $temp = '';
            $data = array();
            foreach ($dates as $key => $value) {
                $array_new = array();
                if($key == 0){
                    $array_new['start_date'] = $value->date;
                }else{
                    $temp = $value->date;
                    $array_new['start_date'] = $arraycheck['frequency_value'] != 'Daily' ? date('Y-m-d', strtotime('+1 days', strtotime($value->date))) : $value->date;
                }

                $array_new['end_date'] = $arraycheck['frequency_value'] != 'Daily' ?$dates[$key+1]->date : $value->date;

                $is_value = 1;
                if($array_new['end_date'] >= $arraycheck['end_date']){
                    $array_new['end_date'] = $arraycheck['end_date'];
                    $is_value = 0;
                }
                $data[] = (object) $array_new;
                if(!$is_value){
                    break;
                }
            }
            return $data;
        }else{
            return array();
        }
    }
    public function checkScheduleAuditStatus($array_arg){
        $this->db->select('fvf_main_audit_id,created_at,user_id');
        $this->db->where("DATE(created_at) BETWEEN '".$array_arg['start_date']."' AND '".$array_arg['end_date']."'");
        $this->db->where('fvf_main_form_id',$array_arg['fvf_main_form_id']);
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return false;
        }
    }
    /* end*/

   /* Closure report task */
    public function closureReportFormAudits($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function closureReportAuditsTask($array_arg){
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL)");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function closureTimeReportLastClosedNC($array_arg){
        $this->db->select("task_responsibility_id,fvf_main_field_name,task_assigned_at,task_completion_at,task_remark,task_completion_image");
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("task_completion_at !=",NULL);
        $this->db->where("is_nc_marked",1);
        $this->db->where("task_status",2);
        $this->db->order_by("task_completion_at","desc");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(task_completion_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->limit(1,0);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    /* end */

    /* MTBF advanced */
    public function mtbfAdvancedAudits($array_arg){
        $this->db->select("fvf_main_audit_id,created_at,fvf_main_form_id");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("resource_id !=",0);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL)");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->order_by("created_at","asc");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function mtbfAdvancedAuditsMtbf($array_arg){
        $this->db->select("fvf_main_audit_id,created_at,fvf_main_form_id");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        $this->db->where("resource_id",$array_arg['resource_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL)");
        if($array_arg['fromdate'] && $array_arg['todate']){
            $this->db->where("(DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")", null, false);
        }
        $this->db->order_by("created_at","asc");
        $res = $this->db->get("form_via_form_main_audits");

        if ($res->num_rows() > 0){
            
            $result = $res->result();

            $data_array = array();
            
            $temp_sub = 1;
            $last_audit_date = "";
            $temp_mttr = 0;
            $fix_value = 22.5;

            $avg_array = array();

            foreach ($result as $key => $value) {
                
                //Find MTTR
                $array_nc = $array_arg;
                $array_nc['fvf_main_audit_id'] = $value->fvf_main_audit_id;
                $lastclosedNc = $this->FormViaFormReportModel->closureTimeReportLastClosedNC($array_nc);
                if(!$lastclosedNc){
                    continue;
                }
                
                $value->lastclosedNc = $lastclosedNc->task_completion_at;
                $hours_diff = round(abs(strtotime($lastclosedNc->task_completion_at) - strtotime($value->created_at))/(60*60));
                $current_mttr = $hours_diff;

                if(!$temp_mttr){
                    $temp_mttr = $current_mttr;
                }
                
                if($last_audit_date){
                    if( date("m",strtotime($value->created_at)) == date("m",strtotime($last_audit_date)) ){
                        $temp_sub = $temp_sub+1;
                        $temp_mttr = $temp_mttr + $current_mttr;
                    }
                    if( date("m",strtotime($value->created_at)) != date("m",strtotime($last_audit_date)) ){
                        $temp_sub = 1;
                        $temp_mttr = $current_mttr;
                    }
                }

                $last_audit_date = $value->created_at;
                $value->last_audit_date = $last_audit_date;

                $value->mttr = $temp_mttr;
                $value->submission_count = $temp_sub;
                $value->current_mttr = $current_mttr;

                $mtbf_value = ($value->submission_count  *  $fix_value )  -  ($value->mttr)  /  ($value->submission_count);

                $value->mtbf = number_format(abs($mtbf_value),2);

                if($value->mtbf){
                    $avg_array[] = $value->mtbf;
                }

                $data_array[$value->fvf_main_audit_id] = $value;
            }

            if($avg_array){
                $data_array['avg']->avg_value = number_format(array_sum($avg_array) / count($avg_array),2);
            }
            
            return $data_array;

        }else{
            return array();
        }
    }
    public function mtbfAdvancedMachines($array_arg){
        $date_check = "";
        if($array_arg['fromdate']) { 
            $date_check .= " AND (DATE(created_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")";
        }
        $this->db->select("location_id as machine_id,location_name as machine_name");
        $this->db->where("location_id IN (SELECT resource_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' ".$date_check." AND fvf_main_form_id = '".$array_arg['fvf_main_form_id']."' AND fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE is_nc_marked = 1 AND task_status = 2 AND deleted_at = '0000-00-00 00:00:00' AND task_completion_at IS NOT NULL))");
        $this->db->where("company_id",$array_arg['company_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("location_status",1);
        $res = $this->db->get("locations");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /* End */

    /* Scheduling Maitenance Report - 07-09-2021*/
    public function scheduleMaintenanceReportList($array_arg){
        $this->db->select("fvf.fvf_main_form_name,fs.*,(CASE WHEN (fs.fvf_schedule_frequency = 'Monthly') THEN 'MONTH' WHEN (fs.fvf_schedule_frequency = 'Weekly') THEN 'WEEK' WHEN (fs.fvf_schedule_frequency = 'Daily') THEN 'DAY' WHEN (fs.fvf_schedule_frequency = 'Custom') THEN 'DAY' END) as frequency");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        $this->db->where("fs.module_id",$array_arg['module_id']);
        if(!empty($array_arg['month']) && !empty($array_arg['year'])){
            $this->db->where("(DATE_FORMAT(fs.fvf_schedule_startdate,'%m-%Y') = '".$array_arg['month']."-".$array_arg['year']."' OR DATE_FORMAT(fs.fvf_schedule_enddate,'%m-%Y') >= '".$array_arg['month']."-".$array_arg['year']."' )");
        }else{
            $this->db->where("(YEAR(fs.fvf_schedule_startdate) = ".$array_arg['year']." OR YEAR(fs.fvf_schedule_enddate) >= ".$array_arg['year']." )");
        }
        if(!empty($array_arg['area_id']) && $array_arg['area_id'] > 0){
            $this->db->where("fs.area_id",$array_arg['area_id']);
        }
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("(fs.fvf_schedule_frequency = 'Monthly' OR fs.fvf_schedule_frequency = 'Weekly' OR fs.fvf_schedule_frequency_days >= 7)");
        $this->db->order_by("fs.created_at","desc");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*@Nilesh Area LIst 08/06/203*/
    public function moduleWiseAreaList($module_id){
        $this->db->select("department_id,department_name");
        $this->db->from("departments");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("FIND_IN_SET('".$module_id."',area_modules) !=", 0);
        $res = $this->db->get();
        return $res->num_rows() > 0 ? $res->result() : false;
    }
    public function checkAnyActiveSchedule($array_arg){
        $start_date = $array_arg['start_date'];
        $end_date = $array_arg['end_date'];
        $schedule_data = $array_arg['schedule_data'];
        $is_data = array();
        if($schedule_data->fvf_schedule_frequency == "Monthly"){
            $frequency_days = 1;
            $array_date = array("start_date"=>$schedule_data->fvf_schedule_startdate,"end_date"=>$schedule_data->fvf_schedule_enddate,"frequency"=>$schedule_data->frequency,"frequency_days"=>$frequency_days,"frequency_value"=>$schedule_data->fvf_schedule_frequency);
            $dates = $this->findDateRangeBetweenDates($array_date);
            foreach ($dates as $key => $value) {
                if($value->start_date >= $start_date && $value->start_date <= $end_date){
                    $isaudited = $this->checkScheduleAuditStatus(array("start_date"=>$value->start_date,"end_date"=>$value->end_date,"fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"fvf_main_form_id"=>$schedule_data->fvf_main_form_id));
                    $is_data=(object) array("fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"isaudited"=>$isaudited);
                    break;
                }
            }
        }
        if($schedule_data->fvf_schedule_frequency == "Weekly"){
            $frequency_days = 1;
            $array_date = array("start_date"=>$schedule_data->fvf_schedule_startdate,"end_date"=>$schedule_data->fvf_schedule_enddate,"frequency"=>$schedule_data->frequency,"frequency_days"=>$frequency_days,"frequency_value"=>$schedule_data->fvf_schedule_frequency);
            $dates = $this->findDateRangeBetweenDates($array_date);
            foreach ($dates as $key => $value) {
                if($value->start_date >= $start_date && $value->start_date <= $end_date){
                    $isaudited = $this->checkScheduleAuditStatus(array("start_date"=>$value->start_date,"end_date"=>$value->end_date,"fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"fvf_main_form_id"=>$schedule_data->fvf_main_form_id));
                    $is_data=(object) array("fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"isaudited"=>$isaudited);
                    break;
                }
            }
        }
        if($schedule_data->fvf_schedule_frequency == "Custom"){
            $frequency_days = $schedule_data->fvf_schedule_frequency_days;
            $start_date_schedule = date('Y-m-d', strtotime('-'.$frequency_days.' days', strtotime($schedule_data->fvf_schedule_startdate)));
            $array_date = array("start_date"=>$start_date_schedule,"end_date"=>$schedule_data->fvf_schedule_enddate,"frequency"=>$schedule_data->frequency,"frequency_days"=>$frequency_days,"frequency_value"=>$schedule_data->fvf_schedule_frequency);
            $dates = $this->findDateRangeBetweenDates($array_date);
            foreach ($dates as $key => $value) {
                if($value->start_date >= $start_date && $value->start_date <= $end_date){
                    $isaudited = $this->checkScheduleAuditStatus(array("start_date"=>$value->start_date,"end_date"=>$value->end_date,"fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"fvf_main_form_id"=>$schedule_data->fvf_main_form_id));
                    $is_data=(object) array("fvf_schedule_id"=>$schedule_data->fvf_schedule_id,"isaudited"=>$isaudited);
                    break;
                }
            }
        }
        return $is_data;
    }
    /* end */

    /* Schedule weekly report */
    public function scheduleWeeklyReport($array_arg){
        // echo "<pre>";print_r($array_arg);exit();
        $current_week = $array_arg['current_week'];
        $week_start = $array_arg['weekdates']['week_start'];
        $week_end = $array_arg['weekdates']['week_end'];
        $previous_start = $array_arg['previous_weekdates']['week_start'];
        $previous_end = $array_arg['previous_weekdates']['week_end'];
        
        $this->db->select("fvf.fvf_main_form_name,fs.*,(CASE WHEN (fs.fvf_schedule_frequency = 'Monthly') THEN 'MONTH' WHEN (fs.fvf_schedule_frequency = 'Weekly') THEN 'WEEK' WHEN (fs.fvf_schedule_frequency = 'Daily') THEN 'DAY' WHEN (fs.fvf_schedule_frequency = 'Custom') THEN 'DAY' END) as frequency");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join($this->table_form_via_form_main_forms." fvf", 'fvf.fvf_main_form_id = fs.fvf_main_form_id');
        $this->db->where("fs.module_id",$array_arg['module_id']);
        
        //$this->db->where("( (fs.fvf_schedule_startdate <= '".$array_arg['weekdates']['week_start']."' AND fs.fvf_schedule_enddate >= '".$array_arg['weekdates']['week_end']."') )");

        $this->db->where("( ( ( fs.fvf_schedule_enddate >= '".$week_start."' OR fs.fvf_schedule_enddate >= '".$week_end."' ) AND (fs.fvf_schedule_startdate <= '".$week_start."' OR fs.fvf_schedule_startdate <= '".$week_end."') ) )");
        
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fvf.deleted_at","0000-00-00 00:00:00");
        
        $this->db->where("(fs.fvf_schedule_frequency = 'Monthly' OR fs.fvf_schedule_frequency = 'Weekly' OR fs.fvf_schedule_frequency_days >= 7)");

        $this->db->order_by("fs.created_at","desc");

        $res = $this->db->get();

        //echo $this->db->last_query();die();

        if ($res->num_rows() > 0){

            $result = $res->result();
            $data = array();
            // echo "<pre>";print_r($result);exit();
            $this->load->model("FormViaFormScheduleModel");
            
            /*foreach ($result as $key => $value) {
                
                $weekdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$week_end,"WEEK");
                
                if($weekdate_range['start_date'] >= $week_start && !$weekdate_range['end_date'] <= $week_end){

                    // Latest C&D
                    $audit_arg = array("fvf_schedule_id"=>$value->fvf_schedule_id,"start_date"=>$week_start,"end_date"=>$week_end);
                    $currentweek_audit = $this->lastAuditDataWeekDateRange($audit_arg);
                    $value->latest_cd = $currentweek_audit ? $currentweek_audit->created_at : "";
                    $value->audited_by = $currentweek_audit ? $currentweek_audit->audited_by : "";

                    $value->due_date = $week_end;
                    $value->new_week_start = "";
                    $value->new_week_end = "";

                    if($currentweek_audit && $value->fvf_schedule_type == 1){
                        $value->new_week_start = date("Y-m-d",strtotime("+1 day",strtotime($currentweek_audit->created_at)));
                        $value->new_week_end = date("Y-m-d",strtotime("+6 days",strtotime($value->new_week_start)));
                        $value->due_date = $value->new_week_end;

                        $previous_start = date("Y-m-d",strtotime("-7 day",strtotime($currentweek_audit->created_at)));
                        $previous_end = date("Y-m-d",strtotime("-1 day",strtotime($currentweek_audit->created_at)));
                    }

                    //Previos C&D
                    $audit_arg = array("fvf_schedule_id"=>$value->fvf_schedule_id,"start_date"=>$previous_start,"end_date"=>$previous_end);
                    $previousweek_audit = $this->lastAuditDataWeekDateRange($audit_arg);
                    $value->previous_cd = $previousweek_audit ? $previousweek_audit->created_at : "";

                    $daydiff = $this->dayDiffWeekReport(date("Y-m-d"),$week_end);

                    //$value->remark = $currentweek_audit ? "OK" : ($week_end == date("Y-m-d")  ? "Today Due" : $daydiff." Day over");

                    if($currentweek_audit && $currentweek_audit->created_at == $week_start){
                        $value->remark = "OK";
                        $value->font_color = "green";
                    }else if($currentweek_audit){
                        $audit_date = $currentweek_audit->created_at;
                        $secondsDue = strtotime($audit_date) - strtotime($week_start);
                        $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                        $value->remark = $duedays." Over Due";
                        $value->font_color = "red";
                    }else if($week_end == date('Y-m-d')){
                        $value->remark = "Today Due";
                        $value->font_color = "yellow";
                    }else{
                        $value->remark = $daydiff." Days to over";
                        $value->font_color = "blue";
                    }

                    $data[] = $value;

                }
            }*/

            foreach ($result as $key => $value) {

                $fvf_schedule_startdate = $value->fvf_schedule_startdate ? $value->fvf_schedule_startdate : '';
                $fvf_schedule_enddate = $value->fvf_schedule_enddate ? $value->fvf_schedule_enddate : '';
                
                $weekdate_range = $this->FormViaFormScheduleModel->getWeekMonthDateFromScheduleDate($value->fvf_schedule_startdate,$week_end,"WEEK");
                
                if($weekdate_range['start_date'] >= $week_start && !$weekdate_range['end_date'] <= $week_end){


                    // Latest C&D
                    $audit_arg = array("fvf_schedule_id"=>$value->fvf_schedule_id,"start_date"=>$week_start,"end_date"=>$week_end);
                    $currentweek_audit = $this->lastAuditDataWeekDateRange($audit_arg);



                    $value->latest_cd = $currentweek_audit ? $currentweek_audit->created_at : "";
                    $value->audited_by = $currentweek_audit ? $currentweek_audit->audited_by : "";

                    $value->due_date = $week_end;
                    // $value->gmp_frequency = ($value->frequency == "WEEK" || $value->frequency == 'MONTH') ? "1 ".$value->frequency : $value->fvf_schedule_frequency_days;

                    $value->gmp_frequency = $value->frequency == "WEEK" ? "7" : ($value->frequency == "MONTH" ? date('t') : $value->fvf_schedule_frequency_days);

                    $value->previous_start = date("Y-m-d",strtotime("-7 day",strtotime($week_start)));
                    $value->previous_end = date("Y-m-d",strtotime("-1 day",strtotime($week_start)));
                    
                    // Previos Week Audit
                    $previousWeekAdt = array("fvf_schedule_id"=>$value->fvf_schedule_id,"start_date"=>$value->previous_start,"end_date"=>$value->previous_end);

                    $previousweek_audit = $this->lastAuditDataWeekDateRange($previousWeekAdt);

                    //Previos C&D
                    $audit_arg = array("fvf_schedule_id"=>$value->fvf_schedule_id,"start_date"=>$week_start);
                    $lastaudit = $this->lastAuditedData($audit_arg);
                    // echo $this->db->last_query();exit();
                    $value->previous_cd = $lastaudit ? $lastaudit->created_at : "";
                    // $value->latest_cd = $lastaudit ? $lastaudit->created_at : "";

                    if($previousweek_audit){
                        $lastAuditedDate = date("Y-m-d",strtotime("+1 day",strtotime($previousweek_audit->created_at)));
                        $new_due_date = date("Y-m-d",strtotime("+6 days",strtotime($lastAuditedDate)));
                        $value->due_date = $new_due_date;
                    }
                    if(!$previousweek_audit && !$currentweek_audit && $lastaudit){
                        $lastAuditedDate = date("Y-m-d",strtotime("+1 day",strtotime($lastaudit->created_at)));
                        $new_due_date = date("Y-m-d",strtotime("+6 days",strtotime($lastAuditedDate)));
                        $value->due_date = $new_due_date;
                    }
                    if(!$previousweek_audit && !$currentweek_audit && !$lastaudit && $fvf_schedule_startdate){
                        $lastAuditedDate = date("Y-m-d",strtotime("+1 day",strtotime($fvf_schedule_startdate)));
                        $new_due_date = date("Y-m-d",strtotime("+".$value->gmp_frequency." days",strtotime($lastAuditedDate)));
                        $value->due_date = $new_due_date;
                        // echo $value->fvf_schedule_id.'<br/>';
                    }
                    $active_date = date('Y-m-d');
                    $weeklist = new DateTime($active_date);
                    $week = $weeklist->format("W");
                    if($current_week == $week){
                        if($currentweek_audit && $previousweek_audit){
                            $value->remark = "OK";
                            $value->font_color = "";
                        } else if($currentweek_audit && !$previousweek_audit){
                            $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_startdate;
                            $lastauditedCurrentweek = date('Y-m-d',strtotime($value->latest_cd));
                            $secondsDue = strtotime($lastauditedCurrentweek) - strtotime($lastaudited);
                            $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                            $value->remark = $duedays." overdue";
                            $value->font_color = "red";
                        }else if($previousweek_audit && !$currentweek_audit){
                            $currentDate = date("Y-m-d");
                            if(strtotime($currentDate) > strtotime($value->due_date)){
                                $secondsDue = strtotime($currentDate) - strtotime($value->due_date);
                                $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                                $value->remark = $duedays." overdue";
                                $value->font_color = "red";
                            }else if(strtotime($currentDate) == strtotime($value->due_date)){
                                $value->remark = "Due Today";
                                $value->font_color = "yellow";
                            }else{
                                if(strtotime($value->due_date) > strtotime($currentDate)){
                                    $secondsDue = strtotime($value->due_date) - strtotime($currentDate);
                                    $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                                    $value->remark = "Due in ".$duedays;
                                    $value->font_color = "";
                                }else{
                                    $secondsDue = strtotime($currentDate) - strtotime($value->due_date);
                                    $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                                    $value->remark = $duedays." overdue";
                                    $value->font_color = "red";
                                }
                            }
                        }else if(!$previousweek_audit && !$currentweek_audit){
                            $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_startdate;
                            $currentDate = date("Y-m-d");
                            if(strtotime($value->due_date) > strtotime($currentDate)){
                                $secondsDue = strtotime($value->due_date) - strtotime($currentDate);
                                $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                                $value->remark = "Due in ".$duedays;
                                $value->font_color = "";
                            }else{
                                $secondsDue = strtotime($currentDate) - strtotime($value->due_date);
                                $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                                $value->remark = $duedays." overdue";
                                $value->font_color = "red";
                            }
                            
                        }
                    }else{
                        if($currentweek_audit && $previousweek_audit){
                            $value->remark = "OK";
                            $value->font_color = "";
                        } else if($currentweek_audit && !$previousweek_audit){
                            $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_startdate;
                            $lastauditedCurrentweek = date('Y-m-d',strtotime($value->latest_cd));
                            $secondsDue = strtotime($lastauditedCurrentweek) - strtotime($lastaudited);
                            $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                            $value->remark = "OK";//$duedays.
                            $value->font_color = "";
                        }else if($previousweek_audit && !$currentweek_audit){

                            // $secondsDue = strtotime($week_end) - strtotime(date('Y-m-d'));
                            $secondsDue = strtotime($currentDate) - strtotime($value->due_date);
                            $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                            $value->remark = $duedays." overdue";
                            $value->font_color = "red";
                        }else if(!$previousweek_audit && !$currentweek_audit){
                            $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_startdate;
                            $currentDate = date("Y-m-d");
                            $secondsDue = strtotime($currentDate) - strtotime($value->due_date);
                            $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                            $value->remark = $duedays." overdue";
                            $value->font_color = "red";
                        }
                    }
                    

                    // $todate = date('Y-m-d');
                    // if($currentweek_audit && $previousweek_audit){
                    //     $value->remark = "OK";
                    //     $value->font_color = "";
                    // } else if($currentweek_audit && !$previousweek_audit){
                    //     $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_startdate;
                    //     $lastauditedCurrentweek = date('Y-m-d',strtotime($value->latest_cd));
                    //     $secondsDue = strtotime($lastauditedCurrentweek) - strtotime($lastaudited);
                    //     $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                    //     $value->remark = $duedays." overdue";
                    //     $value->font_color = "red";
                    // }
                    // else if(!$previousweek_audit && !$currentweek_audit){
                    //     if ((strtotime($todate) >= strtotime($week_start)) && (strtotime($todate) <= strtotime($week_end))){
                    //         $secondsDue = strtotime($week_end) - strtotime(date('Y-m-d'));
                    //         $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                    //         $value->remark = $duedays." Due";
                    //         $value->font_color = "";
                    //     }
                    // }
                    // else if(!$currentweek_audit && $previousweek_audit){
                    //     $currentDate = date("Y-m-d");
                    //     $lastaudited = $value->previous_cd ? date('Y-m-d',strtotime($value->previous_cd)) : $value->fvf_schedule_enddate;
                    //     if (strtotime($lastaudited) > strtotime($value->due_date)){
                    //         $secondsDue = strtotime($lastaudited) - strtotime($value->due_date);
                    //         $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                    //         $value->remark = $duedays." overdue";
                    //         $value->font_color = "red";
                    //     }else if( strtotime($lastaudited) ==  strtotime($value->due_date)){
                    //         $value->remark = "Due Today";
                    //         $value->font_color = "yellow";
                    //     }
                    //     else{
                    //         $secondsDue = strtotime($value->due_date) - strtotime(date('Y-m-d'));
                    //         $duedays = $this->Sitefunction->convertSecondsToFormats(array("seconds"=>$secondsDue));
                    //         $value->remark = $duedays." Due";
                    //         $value->font_color = "";
                    //     }
                    // }
                    // else if($value->previous_cd == '' && strtotime($value->due_date) == strtotime($todate) ){
                    //     $value->remark = "Due Today";
                    //     $value->font_color = "yellow";
                    // }
                    $data[] = $value;

                }
            }
            // exit();
            return $result;
        }else{
            return array();
        }
    }
    function dayDiffWeekReport($start_date,$end_date){
        $start_date = strtotime($start_date);
        $end_date = strtotime($end_date);
        $datediff = $end_date - $start_date;
        return round($datediff / (60 * 60 * 24));
    }
    function lastAuditDataWeekDateRange($array_arg){
        $this->db->select("user_id,DATE(created_at) as created_at,(SELECT CONCAT(firstname, ' ',lastname) FROM users WHERE user_id = form_via_form_main_audits.user_id) as audited_by");
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->db->where("(DATE(created_at) BETWEEN '".$array_arg['start_date']."' AND '".$array_arg['end_date']."')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    function lastAuditedData($array_arg){
        $this->db->select("user_id,DATE(created_at) as created_at,(SELECT CONCAT(firstname, ' ',lastname) FROM users WHERE user_id = form_via_form_main_audits.user_id) as audited_by");
        $this->db->where("fvf_schedule_id",$array_arg['fvf_schedule_id']);
        $this->db->where("(DATE(created_at) < '".$array_arg['start_date']."')");
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return "";
        }
    }
    /* end */

    public function getListofAuditFormWise($fvf_main_form_id){
        $this->db->select("*");
        $this->db->where("fvf_main_form_id",$fvf_main_form_id);
        // $this->db->where("fvf_main_form_id",1020);
        // $this->db->where("DATE(created_at)",$today);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $this->db->group_by("fvf_main_audit_id");
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }
    }

    public function mainFormAuditListSectionWise($array_arg){
        // select fvf_main_audit_id,fvf_main_form_id,fvf_main_field_id,section_repeat_id from form_via_form_main_audit_answers where fvf_main_form_id = 1021 group by fvf_main_audit_id,section_repeat_id
        $this->db->select("fvf_main_audit_id,fvf_main_form_id,fvf_main_field_id,section_repeat_id");
        $this->db->from("form_via_form_main_audit_answers");
        $this->db->where("fvf_main_form_id",$array_arg['fvf_main_form_id']);
        if(!empty($array_arg['location_id'])){
            $this->db->where_in("location_id",$array_arg['location_id']);
        }
        if(!empty($array_arg['product_type'])){
            $this->db->where_in("answer",$array_arg['product_type']);
        }
        if(!empty($array_arg['fromdate']) && $array_arg['fromdate'] != ''){
            $this->db->where('DATE(created_at)',$array_arg['fromdate']);
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->order_by("created_at","desc");
        $this->db->group_by("fvf_main_audit_id,section_repeat_id");
        $res = $this->db->get();
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    public function mainFormAnswerListSectionWise($array_arg){
        $this->db->where("fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("fvf_main_field_id",$array_arg['question_id']);
        $this->db->where("section_repeat_id",$array_arg['section_repeat_id']);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            return $res->row();
        }else{
            return array();
        }   
    }
    public function getSubmittedResourceList($fvf_main_form_id){
        $res = $this->db->query("select answer as location_name,location_id from form_via_form_main_audit_answers where fvf_main_form_id  = ".$fvf_main_form_id." and deleted_at = '0000-00-00 00:00:00' and (location_id is not null and location_id != 0) group by location_id order by location_id asc");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function getSubmittedProductList($fvf_main_form_id){
        $res = $this->db->query("select answer as product_type FROM form_via_form_main_audit_answers where fvf_main_form_id  = ".$fvf_main_form_id." and deleted_at = '0000-00-00 00:00:00' and fvf_main_field_id = 28524 group by answer");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }

    /* PM schedule */
    public function pmScheduleReportList($arg){
        $this->db->select("fs.fvf_schedule_id,fs.fvf_main_form_id,fs.plant_id,fs.area_id,fs.resource_id,fs.subresource_id,fs.fvf_schedule_users,fs.fvf_schedule_frequency,fs.fvf_schedule_startdate,fs.fvf_schedule_frequency_days,fs.fvf_schedule_enddate,fs.created_at,fm.fvf_main_form_name");
        $this->db->from("form_via_form_schedules fs");
        $this->db->join("form_via_form_main_forms fm","fs.fvf_main_form_id = fm.fvf_main_form_id");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.module_id",$arg['module_id']);
        if($arg['fromdate'] && $arg['todate']){
            $this->db->where("((fs.fvf_schedule_startdate >= " . $this->db->escape((string) $arg['fromdate']) . " AND fs.fvf_schedule_startdate <= " . $this->db->escape((string) $arg['todate']) . ") OR (fs.fvf_schedule_enddate >= " . $this->db->escape((string) $arg['fromdate']) . " AND fs.fvf_schedule_startdate <= " . $this->db->escape((string) $arg['todate']) . "))", null, false);
        }
        if($arg['plant_id'] && !$arg['area_id']){
            $this->db->where("fs.area_id IN (SELECT department_id FROM departments WHERE plant_id = '".$arg['plant_id']."')");
        }
        if($arg['area_id']){
            $this->db->where("fs.area_id",$arg['area_id']);
        }else{
            if($arg['user_role'] > 2){
                $this->db->where("fs.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."')");
            }
        }
        if($arg['resource_id']){
            $this->db->where("fs.resource_id",$arg['resource_id']);
        }
        if($arg['subresource_id']){
            $this->db->where("fs.subresource_id",$arg['subresource_id']);
        }
        if($arg['frequency_type']){
            $this->db->where("fs.fvf_schedule_frequency",$arg['frequency_type']);
        }
        if(!empty($arg['audit_type']) && $arg['audit_type'] == 'done'){
            $this->db->where("fs.fvf_schedule_id IN (SELECT fvf_schedule_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND DATE(created_at) >= " . $this->db->escape((string) $arg['fromdate']) . " AND DATE(created_at) <= " . $this->db->escape((string) $arg['todate']) . ")", null, false);
        }else if(!empty($arg['audit_type']) && $arg['audit_type'] == 'not_done'){
            $this->db->where("fs.fvf_schedule_id NOT IN (SELECT fvf_schedule_id FROM form_via_form_main_audits WHERE deleted_at = '0000-00-00 00:00:00' AND DATE(created_at) >= " . $this->db->escape((string) $arg['fromdate']) . " AND DATE(created_at) <= " . $this->db->escape((string) $arg['todate']) . ")", null, false);
        }
        if($arg['searchValue']){
            $this->db->where("(fm.fvf_main_form_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fs.fvf_schedule_frequency LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fs.fvf_schedule_startdate LIKE " . $this->sqlSearchLike(date('Y-m-d', strtotime($arg['searchValue']))) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $res = $this->db->get();
        // echo $this->db->last_query(); exit();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();

        if($arg['is_total']){
            return count($result);
        }
        $data = array();
        foreach($result as $value){

            //Nilesh Work Start 15/12/2022
           /* $check_audit = array("fromdate"=>$arg['fromdate'],"todate"=>$arg['todate'],"schedule_id"=>$value->fvf_schedule_id);
            $audit_data = $this->pmScheduleLastAuditData($check_audit);
            $fvf_frequency = $value->fvf_schedule_frequency ?? '';
            $custome_view = true;
            if($audit_data = false && $fvf_frequency == 'Custom'){
                $sch_fromdate = strtotime($value->fvf_schedule_startdate);
                $sch_todate = strtotime($value->fvf_schedule_enddate);
                $datediff = $sch_todate - $sch_fromdate;
                $scheule_days = round($datediff / (60 * 60 * 24)); 
                $fq_day = $value->fvf_schedule_frequency_days ?? 0;
                $interval_days = ceil($scheule_days / $fq_day);
                $interval_fromdate = $value->fvf_schedule_startdate;
                $interval_todate = date('Y-m-d',strtotime($interval_fromdate . ' +'.$fq_day.' day'));
                $int_from = strtotime($arg['fromdate']);
                $int_to = strtotime($arg['todate']);
                if($interval_days > 1){
                    $i_fromdate =  strtotime($interval_fromdate);
                    $i_todate =  strtotime($interval_todate);
                    for ($i=0; $i < $interval_days; $i++) { 
                        if(($i_fromdate >= $int_from && $i_fromdate <= $int_to) || ($i_todate >= $int_from && $i_fromdate <= $int_to)){
                            $f_date = date('Y-m-d',$i_fromdate);
                            $t_date = date('Y-m-d',$i_todate);
                            $auditwhrr = array("fromdate"=>$f_date,"todate"=>$t_date,"schedule_id"=>$value->fvf_schedule_id);
                            $auditdata = $this->pmScheduleLastAuditData($auditwhrr);
                            if(!$auditdata){
                                $custome_view = true;
                            }else{
                                $custome_view = false;
                            }
                            break;
                        }else{
                            $i_fromdate =  $i_todate;
                            $next_date = date('Y-m-d',strtotime(date('Y-m-d',$i_fromdate) . ' +'.$fq_day.' day'));
                            $i_todate = strtotime($next_date);
                        }
                    }
                }else{
                    $int_start = strtotime($interval_fromdate);
                    $ind_end = strtotime($interval_todate);
                    if(($int_start >= $int_from && $int_start <= $int_to) || ($ind_end >= $int_from && $int_start <= $int_to)){
                        $audit1 = array("fromdate"=>$interval_fromdate,"todate"=>$interval_todate,"schedule_id"=>$value->fvf_schedule_id);
                        $audit1_data = $this->pmScheduleLastAuditData($audit1);
                        if(!$audit1_data){
                            $custome_view = true;
                        }else{
                            $custome_view = false;
                        }
                    }
                }
            }
            if($custome_view == false){
                continue;
            }*/
            // end 15/12/2022
            $users = $this->User->getUsernamesFromIds($value->fvf_schedule_users);
            $value->fvf_schedule_users = $users;

            $plant_data = $this->Sitefunction->fetchData("plants",array("plant_id"=>$value->plant_id),"plant_name")[0] ?? "";
            $area_data = $this->Sitefunction->fetchData("departments",array("department_id"=>$value->area_id),"department_name")[0] ?? "";
            $resource_data = $this->Sitefunction->fetchData("locations",array("location_id"=>$value->resource_id),"location_name")[0] ?? "";
            $subresource_data = $this->Sitefunction->fetchData("subresources",array("subresource_id"=>$value->subresource_id),"subresource_name")[0] ?? "";

            $value->plant_name = $plant_data->plant_name ?? "";
            $value->area_name = $area_data->department_name ?? "";
            $value->resource_name = $resource_data->location_name ?? "";
            $value->subresource_name = $subresource_data->subresource_name ?? "";
            
            $value->fvf_schedule_startdate = date('m/d/Y',strtotime($value->fvf_schedule_startdate));
            $value->fvf_schedule_enddate = date('m/d/Y',strtotime($value->fvf_schedule_enddate));

            $value->approver_users = "";
            if($value->area_id){
                $approver_q = $this->db->query("SELECT GROUP_CONCAT(user_id) as approvers FROM `user_areas` WHERE area_id = ".$value->area_id." AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver')");
                $approver_users_ids = $approver_q->num_rows() > 0 ? $approver_q->row()->approvers : "";
                $value->approver_users = $this->User->getUsernamesFromIds($approver_users_ids);
            }

            $arg_audit = array("fromdate"=>$arg['fromdate'],"todate"=>$arg['todate'],"schedule_id"=>$value->fvf_schedule_id);
            $value->last_audit = $this->pmScheduleLastAuditData($arg_audit);
            $value->last_audit_date = $value->last_audit->created_at ?? "";
            $value->last_audited_by = $value->last_audit->audited_by ?? "";
            $value->approval_status = $value->last_audit->approve_status > 0 ? 'Done' : 'Not Done';

            $value->fvf_schedule_frequency = $value->fvf_schedule_frequency == 'Custom' ? $value->fvf_schedule_frequency." ( ".$value->fvf_schedule_frequency_days." Days)" : $value->fvf_schedule_frequency;
            
            if($arg['pm_done_status'] == 1){
                if($value->last_audit){
                    $data[] = $value;
                }
            }else if($arg['pm_done_status'] == 2){
                if(!$value->last_audit){
                    $data[] = $value;
                }
            }else{
                $data[] = $value;
            }
        }
        
        return $data;
    }
    public function pmScheduleLastAuditData($arg){
        $this->db->select("fvf_main_audit_id,user_id,created_at,approve_status,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = form_via_form_main_audits.user_id) as audited_by");
        $this->db->where("fvf_schedule_id",$arg['schedule_id']);
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("DATE(created_at) >=",$arg['fromdate']);
        $this->db->where("DATE(created_at) <=",$arg['todate']);
        $this->db->order_by("created_at","desc");
        $this->db->limit(1);
        $res = $this->db->get("form_via_form_main_audits");
        if(!$res->num_rows() > 0){
            return false;
        }
        return $res->row();
    }
    public function pmSchedulePlantList($arg){
        $this->db->select("plant_id,plant_name");
        $this->db->where("plant_id IN (SELECT plant_id FROM departments WHERE find_in_set('".$arg['module_id']."',area_modules) )");
        if($arg['user_role'] > 2){
            $this->db->where("plant_id IN (SELECT plant_id FROM user_plants WHERE user_id = '".$arg['user_id']."')");
        }
        $this->db->where("deleted_at","0000-00-00 00:00:00");
        $this->db->where("plant_status",0);
        $res = $this->db->get("plants");
        if(!$res->num_rows() > 0){
            return array();
        }
        return $res->result();
    }
    public function getPlantUsers($plant_ids){
        if(!$plant_ids){
            return array();
        }
        $uquery = $this->db->query("SELECT CONCAT(firstname,' ',lastname) as name,user_id,email FROM users WHERE user_id IN (SELECT user_id FROM user_plants WHERE plant_id IN ($plant_ids)) AND email !=''");
        if ($uquery->num_rows() > 0){
            return $uquery->result();
        }else{
            return array();
        }
    }

    //@kiran@21092023 - PM-schedule Report New
    public function pmScheduleReportListNew($arg){
        $this->db->select("inter.audit_id,fs.*,fm.fvf_main_form_name");
        $this->db->from("form_via_form_schedule_intervals inter");
        $this->db->join("form_via_form_schedules fs","inter.fvf_schedule_id = fs.fvf_schedule_id");
        $this->db->join("form_via_form_main_forms fm","fs.fvf_main_form_id = fm.fvf_main_form_id");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fm.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.module_id",$arg['module_id']);

        //Filter list based on schedule between from-to date
        if($arg['fromdate'] && $arg['todate']){
            //$this->db->where("('{$arg['fromdate']}' BETWEEN inter.startdate AND enddate OR '{$arg['todate']}' BETWEEN inter.startdate AND enddate)", null, false);
            $this->db->where("((inter.startdate >= " . $this->db->escape((string) $arg['fromdate']) . " AND inter.startdate <= " . $this->db->escape((string) $arg['todate']) . ") OR (inter.enddate >= " . $this->db->escape((string) $arg['fromdate']) . " AND inter.enddate <= " . $this->db->escape((string) $arg['todate']) . "))", null, false);//@kiran@11122023
        }
        //Filter plant_id
        if($arg['plant_id'] && !$arg['area_id']){
            $this->db->where("fs.area_id IN (SELECT department_id FROM departments WHERE plant_id = '".$arg['plant_id']."')");
        }
        //Filter area_id
        if($arg['area_id']){
            $this->db->where("fs.area_id",$arg['area_id']);
        }else{
            //Filter list records based on area assign to login user
            if($arg['user_role'] > 2){
                $this->db->where("fs.area_id IN (SELECT area_id FROM user_areas WHERE user_id = '".$arg['user_id']."')");
            }
        }
        if($arg['resource_id']){
            $this->db->where("fs.resource_id",$arg['resource_id']);
        }
        if($arg['subresource_id']){
            $this->db->where("fs.subresource_id",$arg['subresource_id']);
        }
        if($arg['frequency_type']){
            $this->db->where("fs.fvf_schedule_frequency",$arg['frequency_type']);
        }
        
        //Check schedule is audited or not based on auditid
        if($arg['audit_type'] == 'done'){
            $this->db->where("inter.audit_id >",0);
        }else if($arg['audit_type'] == 'not_done'){
            $this->db->where("(inter.audit_id = 0 OR inter.audit_id IS NULL)");
        }

        if($arg['searchValue']){
            $this->db->where("(fm.fvf_main_form_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fs.fvf_schedule_frequency LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR fs.fvf_schedule_startdate LIKE " . $this->sqlSearchLike(date('Y-m-d', strtotime($arg['searchValue']))) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $this->db->group_by("inter.fvf_schedule_id");
        $res = $this->db->get();

        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        
        $result = $res->result();
        
        if($arg['is_total']){
            return count($result);
        }

        $data = array();
        foreach($result as $value){
            $users = $this->User->getUsernamesFromIds($value->fvf_schedule_users);
            $value->fvf_schedule_users = $users;

            $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,"area_id"=>$value->area_id,"resource_id"=>$value->resource_id,"subresource_id"=>$value->subresource_id);
            $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
            $value->site_name = $infra_data->site_name;
            $value->plant_name = $infra_data->plant_name;
            $value->area_name = $infra_data->area_name;
            $value->resource_name = $infra_data->resource_name;
            $value->subresource_name = $infra_data->subresource_name;

            $value->approver_users = "";
            if($value->area_id){
                //approvers based on assigned schedule-area to user
                $approver_q = $this->db->query("SELECT GROUP_CONCAT(user_id) as approvers FROM `user_areas` WHERE area_id = ".$value->area_id." AND user_id IN (SELECT user_id FROM users WHERE user_type = 'Approver')");
                $approver_users_ids = $approver_q->num_rows() > 0 ? $approver_q->row()->approvers : "";
                $value->approver_users = $this->User->getUsernamesFromIds($approver_users_ids);
            }

            $value->fvf_schedule_frequency = $value->fvf_schedule_frequency == 'Custom' ? $value->fvf_schedule_frequency." ( ".$value->fvf_schedule_frequency_days." Days)" : $value->fvf_schedule_frequency;

            $value->last_audit = false;
            $value->last_audit_date = "";
            $value->last_audited_by = "";
            $value->approval_status = "Not-Done";
            if($value->audit_id > 0){
                $auditdata = $this->db->query("SELECT fvf_main_audit_id,user_id,created_at,approve_status,(SELECT CONCAT(firstname,' ',lastname) FROM users WHERE user_id = form_via_form_main_audits.user_id) as audited_by FROM form_via_form_main_audits WHERE fvf_main_audit_id = {$value->audit_id} AND deleted_at = '0000-00-00 00:00:00'")->row();
                $value->last_audit = $auditdata ?? false;
                $value->approval_status = $auditdata->approve_status > 0 ? 'Done' : $value->approve_status;
                $value->last_audit_date = $auditdata->created_at ?? "";
                $value->last_audited_by = $auditdata->audited_by ?? "";
            }

            //Mail-send function changes
            if($arg['is_mail'] == 1){
                if($arg['pm_done_status'] == 1 && $value->last_audit){
                    $data[] = $value;
                }
                if($arg['pm_done_status'] == 2 && !$value->last_audit){
                    $data[] = $value;
                }
                continue;
            }

            $data[] = $value;
        }
        return $data;
    }

    /* end */

    /*PM Compliance report*/
    public function pmComplianceReportList($arg){
        /*
        $this->db->select("a.fvf_main_form_name,a.plant_name,a.department_id,a.department_name,a.resource_id,a.resource_name,a.subresource_id,a.subresource_name,b.username,a.fvf_schedule_frequency,a.audits_planned_count,b.no_of_audits,a.Month_Year");
        $this->db->from("fvf_audit_planned_count_monthly a");
        $this->db->join("fvf_audit_actual_count_monthly b","b.fvf_schedule_id=a.fvf_schedule_id","left");
        $this->db->where("a.module_id",$arg['module_id']);
        if($arg['month_date']){
            $this->db->where("a.Month_Year",$arg['month_date']);
        }
        if($arg['searchValue']){
            $this->db->where("(a.fvf_main_form_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR a.fvf_schedule_frequency LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR a.resource_name LIKE " . $this->sqlSearchLike(date('Y-m-d', strtotime($arg['searchValue']))) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }

        $res = $this->db->get();
        // echo $this->db->last_query(); exit();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        if($arg['is_total']){
            return $res->num_rows();
        }
        return $res->result();*/

        $this->db->select("t1.fvf_schedule_id,t1.fvf_main_form_id,fv.fvf_main_form_name,t1.module_id,t1.site_id,t1.plant_id,,t1.plant_name,t1.department_id,dt.department_name,t1.resource_id,ls.location_name AS resource_name,t1.subresource_id,sr.subresource_name,t1.Month_Year,sum(t1.audits_planned_count)  AS Planned,sum(t2.no_of_audits) AS Actual,t1.fvf_schedule_frequency,t2.username");
        $this->db->from("fvf_audit_planned_count_monthly AS t1");
        $this->db->join("form_via_form_main_forms AS fv","fv.fvf_main_form_id = t1.fvf_main_form_id");
        $this->db->join("plants AS pt","pt.plant_id = t1.plant_id","left");
        $this->db->join("departments AS dt","dt.department_id = t1.department_id","left");
        $this->db->join("locations AS ls","ls.location_id = t1.resource_id","left");
        $this->db->join("subresources AS sr","sr.subresource_id = t1.subresource_id","left");
        $this->db->join("(SELECT fvf_main_form_id,module_id,site_id,plant_id,department_id,resource_id,subresource_id,Month_Year,sum(no_of_audits) AS no_of_audits,username FROM fvf_audit_actual_count_monthly GROUP BY fvf_main_form_id,module_id,site_id,plant_id,department_id,resource_id,subresource_id,Month_Year) AS t2","(t1.fvf_main_form_id = t2.fvf_main_form_id AND t1.module_id=t2.module_id AND t1.site_id=t2.site_id AND t1.plant_id=t2.plant_id AND t1.resource_id=t2.resource_id AND t1.subresource_id = t2.subresource_id AND t1.Month_Year=t2.Month_Year)","left");
        $this->db->where("t1.module_id",$arg['module_id']);
        if($arg['month_date']){
            $this->db->where("t1.Month_Year",$arg['month_date']);
        }
        if($arg['plant_id']){
            // $this->db->where("fs.area_id IN (SELECT department_id FROM departments WHERE plant_id = '".$arg['plant_id']."')");
            $this->db->where("t1.plant_id",$arg['plant_id']);
        }
        if($arg['area_id']){
            $this->db->where("t1.department_id",$arg['area_id']);
        }
        if($arg['resource_id']){
            $this->db->where("t1.resource_id",$arg['resource_id']);
        }
        if($arg['subresource_id']){
            $this->db->where("t1.subresource_id",$arg['subresource_id']);
        }
        // if($arg['frequency_type']){
        //     $this->db->where("fs.fvf_schedule_frequency",$arg['frequency_type']);
        // }
        if(!empty($arg['audit_type']) && $arg['audit_type'] == 'done'){
            $this->db->where("(t2.no_of_audits IS NOT NULL AND t2.no_of_audits > 0)");
        }else if(!empty($arg['audit_type']) && $arg['audit_type'] == 'not_done'){
            $this->db->where("(t2.no_of_audits IS NULL)");
        }
        $this->db->group_by("t1.fvf_main_form_id,t1.module_id,t1.site_id,t1.plant_id,t1.department_id,t1.resource_id,t1.subresource_id,t1.Month_Year");
        if($arg['searchValue']){
            $this->db->where("(fv.fvf_main_form_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR t1.fvf_schedule_frequency LIKE " . $this->sqlSearchLike($arg['searchValue']) . " OR ls.location_name LIKE " . $this->sqlSearchLike(date('Y-m-d', strtotime($arg['searchValue']))) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();
        // echo $this->db->last_query(); exit();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        if($arg['is_total']){
            return $res->num_rows();
        }
        // echo "<pre>";print_r($res->result());exit();
        return $res->result();
    }
    /*end*/

    public function calculateEsgFormula($arg){

        $fvf_main_audit_id = $arg['fvf_main_audit_id'];
        $esg_answer_formula = $arg['esg_answer_formula'];
        $answer = $arg['answer'];
        
        $final_ans = $answer;
        $esg_answer_formula_new = $esg_answer_formula;

        $pttn='@([()-/+\*])@';
        $formula_split=preg_split( $pttn, preg_replace( '@\s@', '', $esg_answer_formula_new), -1, PREG_SPLIT_DELIM_CAPTURE );
        foreach($formula_split as $fsplit)  {
            if(strpos($fsplit, "}") !=false){
                $fsplit_1 = preg_replace("@([{}])@","",$fsplit);
                $q_formula = $this->db->query("SELECT answer as answer_formula FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = '".$fsplit_1."' AND fvf_main_audit_id = $fvf_main_audit_id AND deleted_at = '0000-00-00 00:00:00'");
                $formula_ans = $q_formula->num_rows() > 0 ? $q_formula->row()->answer_formula : "";
                $esg_answer_formula_new = str_replace($fsplit,$formula_ans,$esg_answer_formula_new);
            }
        }
        if($esg_answer_formula_new):
            try {
                $mathCls = new Math();
                $answer_new = $mathCls->evaluate($esg_answer_formula_new);
                if(is_nan($answer_new) != true && is_infinite($answer_new) !=true):
                    $final_ans =  $answer_new;
                endif;
            }catch (Exception $e) {
            }catch (Error $e) {
            }
        endif;
        return $final_ans;
    }
    public function general_section_data($fvf_main_audit_id = 1172,$fvf_section_id = 147){
        $res = $this->db->query("SELECT fvf_main_field_name as Vendor_Details, answer as Details, answer_image as Confirmations FROM audit_detail_new where fvf_section_id = ".$fvf_section_id." and fvf_main_audit_id = ".$fvf_main_audit_id);
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    /*Nilesh code Start*/
    public function product_control_data_new($fvf_main_audit_id){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id IN(1695,1696,1697,1698,1699,1700,1701) and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    
    public function process_control_data_new($fvf_main_audit_id){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id IN(1702,1703,1704,1705,1706,1707,1708) and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function system_control_data_new($fvf_main_audit_id){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id IN(1709,1710,1711,1712,1713,1714,1715,1716) and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function audit_summary_data_new($fvf_main_audit_id = 0,$section_ids = ""){
        $wh = "";
        if($fvf_main_audit_id > 0){
            $wh = ' AND fvf_main_audit_id = '.$fvf_main_audit_id;
        }
        if($section_ids != ""){
            $wh = " AND fvf_section_id IN(".$section_ids.") ";
        }else{
            $wh = " AND fvf_section_id IN(1695,1696,1697,1698,1699,1700,1701,1702,1703,1704,1705,1706,1707,1708,1709,1710,1711,1712,1713,1714,1715,1716) ";
        }
        $res = $this->db->query("SELECT fvf_section_id AS area_of_evaluation,SUM(scoring_max_range) AS max_score,sum(answer) as actual_score,round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where (answer != '' AND answer != 'NA' ) ".$wh." group by fvf_section_id ");

        // echo $this->db->last_query();exit;
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function audit_summary_section_data($fvf_main_audit_id = 0,$fvf_section_id){
        $wh = "";
        if($fvf_main_audit_id > 0){
            $wh = ' AND fvf_main_audit_id = '.$fvf_main_audit_id;
        }
        $res = $this->db->query("SELECT fvf_section_id AS area_of_evaluation,fvf_section_name as global_tag_name,SUM(scoring_max_range) AS max_score,sum(answer) as Details,round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id IN (".$fvf_section_id.") ".$wh." AND (answer != '' AND answer != 'NA')  group by fvf_section_id ");
        // echo $this->db->last_query();exit();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function summary_data($fvf_main_audit_id){
        $sql = $this->db->query("SELECT 'Product Control' AS section_name,sum(q.max_score) AS max_score,sum(q.Details) AS Details,ROUND(((sum(q.Details)/sum(q.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (1695,1696,1697,1698,1699,1700,1701) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q UNION ALL SELECT 'Process Control' AS section_name,sum(q1.max_score) AS max_score,sum(q1.Details) AS Details,ROUND(((SUM(q1.Details)/SUM(q1.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (1702,1703,1704,1705,1706,1707,1708) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q1 UNION ALL SELECT 'System Control' AS section_name,ROUND(sum(q2.max_score),2) AS max_score,ROUND(sum(q2.Details),2) AS Details,ROUND(((SUM(q2.Details)/SUM(q2.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (1709,1710,1711,1712,1713,1714,1715,1716) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q2");
        // echo $this->db->last_query();exit;
        if ($sql->num_rows() > 0){
            return $sql->result();
        }else{
            return false;
        }   
    }
    public function summary_data_newModule($fvf_main_audit_id){
        $sql = $this->db->query("SELECT 'Product Control' AS section_name,sum(q.max_score) AS max_score,sum(q.Details) AS Details,ROUND(((sum(q.Details)/sum(q.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (4953,4954,4955,4956,4957,4958,4959) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q UNION ALL SELECT 'Process Control' AS section_name,sum(q1.max_score) AS max_score,sum(q1.Details) AS Details,ROUND(((SUM(q1.Details)/SUM(q1.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (4960,4961,4962,4963,4964,4965,4966) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q1 UNION ALL SELECT 'System Control' AS section_name,ROUND(sum(q2.max_score),2) AS max_score,ROUND(sum(q2.Details),2) AS Details,ROUND(((SUM(q2.Details)/SUM(q2.max_score))*100),2) AS score_percent FROM (SELECT fvf_section_name AS global_tag_name, SUM(scoring_max_range) AS max_score, SUM(answer) AS Details, ROUND((SUM(answer)/ SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new WHERE fvf_section_id IN (4967,4968,4969,4970,4971,4972,4973,4974) AND (answer != '' AND answer != 'NA') AND fvf_main_audit_id = ".$fvf_main_audit_id." GROUP BY fvf_section_id) AS q2");
        if ($sql->num_rows() > 0){
            return $sql->result();
        }else{
            return false;
        }   
    }
    public function getMainAuditReportSectionQuestionanswersNew($array_arg){
        //@kiran@29082024 - BUG - Sequencing Issue in Supplier Audit Report  / Hero Supplier audit - Changed sections join with fields table join for proper sequence of questions
        $this->db->select("mf.*");
        $this->db->from("form_via_form_main_audit_answers AS mf");
        //$this->db->join("form_via_form_main_sections AS fs","fs.fvf_section_id = mf.fvf_section_id");
        $this->db->join("form_via_form_main_fields AS fs","fs.fvf_main_field_id = mf.fvf_main_field_id");
        $this->db->where("mf.fvf_main_audit_id",$array_arg['fvf_main_audit_id']);
        $this->db->where("mf.deleted_at","0000-00-00 00:00:00");
        $this->db->where("fs.deleted_at","0000-00-00 00:00:00");
        if(!empty($array_arg['fvf_main_field_type']) && $array_arg['fvf_main_field_type'] == 'Number'){
            $this->db->where("(mf.fvf_main_field_type = 'Number' || mf.fvf_main_field_type = 'Scoring')");
            // $this->db->where("fvf_main_field_type",$array_arg['fvf_main_field_type']);
        }
        if(!empty($array_arg['fvf_main_field_type']) && $array_arg['fvf_main_field_type'] == 'Dropdown'){
            $this->db->where("(mf.fvf_main_field_type = 'Dropdown' || mf.fvf_main_field_type = 'Radio')");
            // $this->db->where("fvf_main_field_type",$array_arg['fvf_main_field_type']);
        }
        $this->db->where_in("mf.fvf_section_id",explode(",",$array_arg['fvf_section_id']));
        $this->db->order_by("fs.order_sequence","ASC");
        $res = $this->db->get();
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return array();
        }
    }
    /*Code End*/
    public function product_control_data($fvf_main_audit_id = 1172,$fvf_section_id = 147){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id = ".$fvf_section_id." and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function process_control_data($fvf_main_audit_id = 1172,$fvf_section_id = 163){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id = ".$fvf_section_id." and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function system_control_data($fvf_main_audit_id = 1172,$fvf_section_id = 164){
        $res = $this->db->query("SELECT global_tag_name,sum(answer) as Details,SUM(scoring_max_range) AS max_score, round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id = ".$fvf_section_id." and fvf_main_audit_id = ".$fvf_main_audit_id." group by global_tag_id");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }
    public function audit_summary_data($fvf_main_audit_id = 0){
        $wh = "";
        if($fvf_main_audit_id > 0){
            $wh = ' AND fvf_main_audit_id = '.$fvf_main_audit_id;
        }
        $res = $this->db->query("SELECT fvf_section_id AS area_of_evaluation,SUM(scoring_max_range) AS max_score,sum(answer) as actual_score,round((sum(answer)/SUM(scoring_max_range))*100) AS score_percent FROM audit_detail_new where fvf_section_id IN (148,163,164) ".$wh." group by fvf_section_id ");
        if ($res->num_rows() > 0){
            return $res->result();
        }else{
            return false;
        }   
    }


    /* Process Stock Report */
    public function getProcessStockReport($arg){

        $material_q = $this->db->query("SELECT * FROM materials_new WHERE FIND_IN_SET(material_id,(SELECT question_material FROM form_via_form_main_fields WHERE fvf_main_form_id = '".$arg['form_id']."' AND fvf_main_field_type = 'Material'))");
        $materials = $material_q->num_rows() > 0 ? $material_q->result() : "";
        if(!$materials){
            return array();
        }

        $data = array();

        $authorization = $this->AuditDashModel->getUserAuthToken($arg['user_id']);

        foreach($materials as $material):
            
            $available_qty = $this->findAvailableQty($material->material_id,$authorization);
            $material_audit = array("material_id"=>$material->material_id,"material_name"=>$material->material_name,"available_qty"=>$available_qty);

            $this->db->select("fvf_main_audit_id,created_at");
            $this->db->where("fvf_main_form_id",$arg['form_id']);
            $this->db->where("fvf_main_audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE fvf_main_field_type = 'Material' AND fvf_main_field_option_id = '".$material->material_id."')");
            $res = $this->db->get("form_via_form_main_audits");
            $audits = $res->num_rows() > 0 ? $res->result() : array();
            foreach($audits as $audit):
                $answers_ar = array();
                $answers = $this->Sitefunction->fetchData("form_via_form_main_audit_answers",array("fvf_main_audit_id"=>$audit->fvf_main_audit_id),"answer,is_value");
                $is_value = 0;
                foreach($answers as $answer):
                    if($answer->is_value):
                        $is_value = $answer->is_value;
                    else:
                        $answers_ar[] = $answer->answer;
                    endif;
                endforeach;
                array_push($answers_ar,date('d-M-Y H:i A',strtotime($audit->created_at)));
                array_push($answers_ar,$is_value);
                $audit->answers_ar = $answers_ar;
                $material_audit[] = $audit;
            endforeach;
            $data[] = $material_audit;
        endforeach;

        return $data;
    }
    function findAvailableQty($material_id,$authorization){
        $url  = site_url()."api/v2/material/availableQty?user_id=".$this->user_id."&material_id=".$material_id;
        $qtydata = $this->Sitefunction->callAPI("GET",$url,"",$authorization);
        $available_qty = $qtydata->available_qty ? preg_replace('/[^0-9]/', '', $qtydata->available_qty) : 0;
        return $available_qty > 0 ? $available_qty : 'Out of stock';
    }

    public function processReport($arg){
        
        $this->load->model('MaterialModel');
        $materials = $this->MaterialModel->getAssignedMaterialDropdown($arg);
        if(!$materials){
            return array();
        }

        $data = array();
        $form_ids = '2238,2239,2251';
        $consider_plus_id = 2237;
        $production_form_id = 2251;
        $authorization = $this->AuditDashModel->getUserAuthToken($arg['user_id']);
        
        $year_check = "";
        if($arg['year']){
            $year_check = " AND YEAR(created_at) = ".$arg['year']."";
        }
        $month_check = "";
        if($arg['month']){
            $month_check = " AND MONTH(created_at) = ".$arg['month']."";
        }

        foreach($materials as $material):
            
            $qty_query = $this->db->query("SELECT SUM(CASE WHEN flag = 1 THEN quantity ELSE 0 END) as quantity_minus,SUM(CASE WHEN flag = 2 THEN quantity ELSE 0 END) as quantity_plus FROM material_store WHERE material_id = ".$material->materialsubsku_id." ".$year_check." ".$month_check."  AND is_approved = 1 AND form_id IN (".$form_ids.") AND deleted_at IS NULL");
            $qtydata = $qty_query->num_rows() > 0 ? $qty_query->row() : "";
            $total_minus_qty = $qtydata->quantity_minus;
            $total_plus_qty = $qtydata->quantity_plus;

            // First initial value plus issue : consider this form value as plus everytime
            $firstform_qty = $this->db->query("SELECT SUM(quantity) as quantity FROM material_store WHERE material_id = ".$material->materialsubsku_id." ".$year_check." ".$month_check."  AND is_approved = 1 AND form_id = ".$consider_plus_id." AND deleted_at IS NULL ");
            $initial_form_qty = $firstform_qty->num_rows() > 0 ? $firstform_qty->row()->quantity : 0;
            $total_plus_qty = $total_plus_qty + $initial_form_qty;
            //end
            $material->process_qty = ($total_plus_qty - $total_minus_qty);

            $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2251],'minus_forms'=>[2772]);//[2638,2772]
            $material->production_qty = $this->materialRMStockQty($arg_stock);
            
            $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2236],"minus_forms"=>[2237,2285]);
            $material->rm_stock_qty = $this->materialRMStockQty($arg_stock);

            $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2238],"minus_forms"=>[2239]);
            $material->rework_qty = $this->materialRMStockQty($arg_stock);

            $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2285]);
            $material->rejection_qty = $this->materialRMStockQty($arg_stock);

            $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2772],"minus_forms"=>[2638]);
            $material->fg_qty = $this->materialRMStockQty($arg_stock);
            $material->material_name = $material->material_sub_sku;

            $data[] = $material;

        endforeach;

        return $data;
    }

    function materialRMStockQty($arg){
        
        $material_id = $arg['material_id'];
        $plus_forms = $arg['plus_forms'];
        $minus_forms = $arg['minus_forms'];

        //$this->db->select_sum('quantity');
        $this->db->select('SUM(CASE WHEN form_id = 2772 AND flag = 1 THEN 0 ElSE quantity END ) as quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_id);
        $this->db->where("is_approved",1);
        $this->db->where('deleted_at',null);
        $this->db->where_in("form_id",$plus_forms);
        $query = $this->db->get();
        $total_qty = $query->row() ? $query->row()->quantity : 0;
        
        $total_consumed_qty = 0;
        if($minus_forms):
            $this->db->select('SUM(CASE WHEN form_id = 2772 AND flag = 2 THEN 0 ElSE quantity END ) as quantity');
            $this->db->from('material_store');
            $this->db->where("material_id",$material_id);
            $this->db->where("is_approved",1);
            $this->db->where('deleted_at',null);
            $this->db->where_in("form_id",$minus_forms);
            $query = $this->db->get();
            $total_consumed_qty = $query->row() ? $query->row()->quantity : 0;
        endif;
        
        $total_available_qty = ($total_qty - $total_consumed_qty);
        
        return $total_available_qty;
    }

    public function materialReworkReport($arg){

        $this->load->model('MaterialModel');
        $materials = $this->MaterialModel->getAssignedMaterialDropdown($arg);
        if(!$materials){
            return array();
        }

        $form_ids = "2238,2239";
        $option_query = $this->db->query("SELECT fvf_main_field_option_name as option_name,GROUP_CONCAT(fvf_main_field_option_id) as option_ids FROM form_via_form_main_field_options WHERE fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN (".$form_ids.") AND fvf_main_field_type = 'Dropdown') GROUP BY fvf_main_field_option_name");
        $form_options = $option_query->num_rows() > 0 ? $option_query->result() : array();

        $data = array();
        foreach($materials as $material):
            foreach($form_options as $option):
                $return_data = (object) array("material_id"=>$material->materialsubsku_id,"material_name"=>$material->material_sub_sku,"rework_type"=>$option->option_name);
                $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2238],"minus_forms"=>[2239],"option_name"=>$option->option_name,"year"=>$arg['year'],"month"=>$arg['month']);
                $return_data->rework_qty = $this->materialReworkReportQty($arg_stock);
                $data[] = $return_data;
            endforeach;
        endforeach;

        return $data;
    }
    public function materialReworkTotalReport($arg){
        
        $this->load->model('MaterialModel');
        $materials = $this->MaterialModel->getAssignedMaterialDropdown($arg);
        if(!$materials){
            return array();
        }

        $form_ids = "2238,2239";
        $option_query = $this->db->query("SELECT fvf_main_field_option_name as option_name,GROUP_CONCAT(fvf_main_field_option_id) as option_ids FROM form_via_form_main_field_options WHERE fvf_main_field_id IN (SELECT fvf_main_field_id FROM form_via_form_main_fields WHERE fvf_main_form_id IN (".$form_ids.") AND fvf_main_field_type = 'Dropdown') GROUP BY fvf_main_field_option_name");
        $form_options = $option_query->num_rows() > 0 ? $option_query->result() : array();
        $data = array();
        foreach($form_options as $option):
            $return_data = (object) array("rework_type"=>$option->option_name);
            $rework_qty = array();
            foreach($materials as $material):
                $arg_stock = array("material_id"=>$material->materialsubsku_id,"plus_forms"=>[2238],"minus_forms"=>[2239],"option_name"=>$option->option_name,"year"=>$arg['year'],"month"=>$arg['month']);
                $rework_qty[] = $this->materialReworkReportQty($arg_stock);
            endforeach;
            $return_data->rework_qty = array_sum($rework_qty);
            $data[] = $return_data;
        endforeach;

        return $data;
    }

    function materialReworkReportQty($arg){
        
        $material_id = $arg['material_id'];
        $plus_forms = $arg['plus_forms'];
        $minus_forms = $arg['minus_forms'];
        $option_name = $arg['option_name'];

        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_id);
        if($arg['year']):
            $this->db->where("YEAR(created_at)",$arg['year']);
        endif;
        if($arg['month']):
            $this->db->where("MONTH(created_at)",$arg['month']);
        endif;
        $this->db->where("is_approved",1);
        $this->db->where('deleted_at',null);
        $this->db->where_in("form_id",$plus_forms);
        $this->db->where("audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE answer = '".$option_name."')");
        $query = $this->db->get();
        $total_qty = $query->row() ? $query->row()->quantity : 0;

        $this->db->select_sum('quantity');
        $this->db->from('material_store');
        $this->db->where("material_id",$material_id);
        if($arg['year']):
            $this->db->where("YEAR(created_at)",$arg['year']);
        endif;
        if($arg['month']):
            $this->db->where("MONTH(created_at)",$arg['month']);
        endif;
        $this->db->where("is_approved",1);
        $this->db->where('deleted_at',null);
        $this->db->where_in("form_id",$minus_forms);
        $this->db->where("audit_id IN (SELECT fvf_main_audit_id FROM form_via_form_main_audit_answers WHERE answer = '".$option_name."')");
        $query = $this->db->get();
        $total_consumed_qty = $query->row() ? $query->row()->quantity : 0;
        
        $total_available_qty = ($total_qty - $total_consumed_qty);
        
        return $total_available_qty;
    }

    /* End process stock */

    /* Energy consumption report */
    public function energyConsumptionReport($arg){
        $this->db->select("qa.fvf_main_field_id,qa.fvf_main_field_name,qa.is_energy_consumption_formula,qa.is_energy_difference_report");
        $this->db->from("form_via_form_main_fields qa");
        $this->db->where("qa.deleted_at","0000-00-00 00:00:00");
        $this->db->where("qa.fvf_main_form_id",$arg['form_id']);
        if($arg['searchValue']){
            $this->db->where("(qa.fvf_main_field_name LIKE " . $this->sqlSearchLike($arg['searchValue']) . ")", null, false);
        }
        if($arg['is_limit']){
            $this->db->limit($arg['rowperpage'], $arg['start']);
        }
        $res = $this->db->get();
        if (!$res->num_rows() > 0){
            return $arg['is_total'] ? 0 : array();
        }
        $result = $res->result();
        if($arg['is_total']){
            return count($result);
        }
        $data = array();
        foreach($result as $value){
            $object_new = (object) array("question_name"=>$value->fvf_main_field_name);
            $arg_check = array("fvf_main_field_id"=>$value->fvf_main_field_id,"date"=>$arg['filter_date'],"type"=>"today");
            $today_reading = $this->energyConsumptionAudit($arg_check);;
            $object_new->totay_reading = $today_reading->answer;
            $arg_check['type'] = 'last_sub';
            $yesterday_reading = $this->energyConsumptionAudit($arg_check);
            $object_new->yesterday_reading = $yesterday_reading->answer;
            $difference = is_numeric($object_new->totay_reading) && is_numeric($object_new->yesterday_reading) ? $object_new->totay_reading - $object_new->yesterday_reading : "";
            $object_new->difference = round($difference,3);
            $object_new->consumption = round($object_new->totay_reading,3);
            if($value->is_energy_difference_report):
                $arg_f = array("is_energy_consumption_formula"=>$value->is_energy_consumption_formula,"totay_reading"=>$object_new->totay_reading,"yesterday_reading"=>$object_new->yesterday_reading);
                $object_new->consumption = $this->energyConsumptionValueFormula($arg_f);
            endif;
            $data['consumption'][] = $object_new;
            $data['yesterday_date'] = $yesterday_reading->date1;
        }
        return $data;
    }

     
     //added
     public function getFormListCondition($array_arg = array()){
        $this->db->select('f.*')
            ->from($this->table_form_via_form_main_forms." f")
            ->where("f.deleted_at",'0000-00-00 00:00:00')
            ->where("f.company_id",$array_arg['company_id'])
            ->where("f.module_id",$array_arg['module_id']);
        $this->db->order_by("f.fvf_main_form_id","DESC");
        $result = $this->db->get()->result_array();
        return $result;
    }

    function energyConsumptionValueFormula($arg){
        $formula = $arg['is_energy_consumption_formula'];
        $formdata_new = str_replace('A',$arg['totay_reading'],$formula);
        $formdata_new = str_replace('B',$arg['yesterday_reading'],$formdata_new);
        $mathCls = new Math();
        $consumption_final = "";
        try {
            $mathCls = new Math();
            $consumption_new = $mathCls->evaluate($formdata_new);
            if(is_nan($consumption_new) != true && is_infinite($consumption_new) !=true):
                $consumption_final = $consumption_new;
            endif;
        }catch (Exception $e) {
        }catch (Error $e) {
        }
        return $consumption_final;
    }
    function energyConsumptionAudit($arg){
        $date_check = "";
        if($arg['type'] == 'today'){
            $date_check = " AND DATE(created_at) = '".$arg['date']."'";
        }
        $order_by = " ORDER BY created_at DESC LIMIT 0,1";
        if($arg['type'] == 'last_sub'){
            $date_check = " AND DATE(created_at) < '".$arg['date']."'";
        }
        $query = $this->db->query("SELECT answer,DATE(created_at) as date1 FROM form_via_form_main_audit_answers WHERE fvf_main_field_id = ".$arg['fvf_main_field_id']." ".$date_check." ".$order_by."");
        // return $query->num_rows() > 0 ? $query->row()->answer : "";
        return $query->num_rows() > 0 ? $query->row() : array();
    }
    /* end */
 
      public function getLocationId($fvf_main_audit_id){
        $this->db->select("location_id");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $res = $this->db->get("form_via_form_main_audit_answers");
        if ($res->num_rows() > 0){
            $location_id = $res->row()->location_id;
            return $location_id ? $location_id : 0;
        }else{
            return 0;
        }
      }


      

      
       public function getLocationName($locationId){
        $this->db->select("location_name");
        $this->db->where("location_id",$locationId);
        $res = $this->db->get("locations");
        if ($res->num_rows() > 0){
            $location_name = $res->row()->location_name;
            return $location_name ? $location_name : "";
        }else{
            return 0;
        }
      } 



      public function getAreaId($fvf_main_audit_id){
        $this->db->select("area_id");
        $this->db->where("fvf_main_audit_id",$fvf_main_audit_id);
        $res = $this->db->get("form_via_form_main_audits");
        if ($res->num_rows() > 0){
            $area_id = $res->row()->area_id;
            return $area_id ? $area_id : 0;
        }else{
            return 0;
        }
      }
     

      public function getAreaName($department_id){
        $this->db->select("department_name");
        $this->db->where("department_id",$department_id);
        $res = $this->db->get("departments");
        if ($res->num_rows() > 0){
            $department_name = $res->row()->department_name;
            return $department_name ? $department_name : "";
        }else{
            return 0;
        }
      } 

      public function getLogoDetail($company_id){
        $this->db->select("company_logo");
        $this->db->where("company_id",$company_id);
        $res = $this->db->get("companies");
        if ($res->num_rows() > 0){
            $company_logo = $res->row()->company_logo;
            return $company_logo ? $company_logo : "";
        }else{
            return 0;
        }
      } 

      function updatetable($table='', $updateData, $col, $colval)
      {
        
        $this->db->where($col, $colval);
        $check = $this->db->update($table, $updateData);

        if($check)
        {
           return 1;
        }
        else{
            return 0;
        }
      }
    // retur checksheet wise section list ids 
    /*developer Nilesh Pandit*/
    public function get_section_data($fvf_main_form_id){
        $res = $this->db->query("SELECT GROUP_CONCAT(DISTINCT(fvf_section_id)) AS section_data FROM form_via_form_main_sections WHERE fvf_main_form_id = ".$fvf_main_form_id);
        // echo $this->db->last_query();exit();
        return $res->num_rows() > 0 ? $res->row()->section_data : false;
    }
    // return NC count list checksheet wise
    public function get_nc_count($array_arg = array()){
        $res = $this->db->query("SELECT COUNT(fvf_main_ans_id) AS nc_mark FROM form_via_form_main_audit_answers WHERE fvf_main_form_id = ".$array_arg['fvf_main_form_id']." AND is_nc_marked = '1' AND fvf_main_field_id = ".$array_arg['fvf_main_field_id']." AND DATE(created_at) = '".$array_arg['filter_date']."';");
        return $res->num_rows() > 0 ? $res->row()->nc_mark : 0;
    }
    /*end*/


    /* Get List of nc raised in subform with filter of time
    Created By: Vipin
    Created At: 03Oct2023
    */
    public function getNCReportNClistSubForm($array_arg){

        $ncsql = "SELECT fma.*,fma.fvf_sub_ans_id as fvf_main_ans_id,fma.fvf_sub_field_name as fvf_main_field_name,fa.updated_at as audit_date,fa.fvf_main_audit_id,fa.user_id as auditor_id,fa.approve_status,fa.approved_at,fa.site_id,fa.plant_id,fa.area_id FROM form_via_form_sub_audit_answers fma JOIN form_via_form_sub_audits fa ON fma.fvf_sub_audit_id = fa.fvf_sub_audit_id WHERE fma.is_nc_marked = 1 AND fa.module_id = '".$array_arg['module_id']."' AND fa.deleted_at = '0000-00-00 00:00:00' AND fma.deleted_at = '0000-00-00 00:00:00'"; // add condition is_secondary_audit for main form audit #vipin@16may2023
        if($array_arg['fromdate'] && $array_arg['todate']) {
            $ncsql .= " AND (DATE(fa.updated_at) BETWEEN " . $this->db->escape((string) $array_arg['fromdate']) . " AND " . $this->db->escape((string) $array_arg['todate']) . ")";
        }
        if($array_arg['report_type'] == 'nc_close'){
            $ncsql .= " AND (fma.task_status = 2)";
        }
        if($array_arg['report_type'] == 'nc_open'){
            $ncsql .= " AND (fma.task_status = 1)";
        }


        //  if($array_arg['checksheet_type'] == 'secondary_form'){
        //     $ncsql .= " AND fa.is_secondary_audit = 1";
        // }
        // else
        // {
        //     $ncsql .= " AND fa.is_secondary_audit = 0";
        // }
        
        $ncsql .=" ORDER BY fa.updated_at DESC";
        
        $ncdata = $this->db->query($ncsql);

        if($ncdata->num_rows() > 0){

            $results = $ncdata->result();
            $data = array();

            foreach ($results as $key => $value) {

                $value->task_completion_date = $value->task_completion_date !='0000-00-00' ? $value->task_completion_date : '';

                $form_data = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$value->fvf_sub_form_id),"fvf_sub_form_name,deleted_at,nc_form_id");
                $form_data = $form_data ? $form_data[0] : "";
                if($form_data->deleted_at !='0000-00-00 00:00:00'){
                    continue;
                }
                $value->fvf_main_form_name = $form_data->fvf_sub_form_name;
                
                $value->task_responsibility_name = "";

                if($value->task_responsibility_id){
                    $taskuser_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->task_responsibility_id),"firstname,lastname,user_id");
                    $value->task_responsibility_name = $taskuser_data ? $taskuser_data[0]->firstname." ".$taskuser_data[0]->lastname : "";
                }else{
                    if($value->workflow_userids){
                        $value->task_responsibility_name = $this->User->getUsernamesFromIds($value->workflow_userids);
                    }
                }
                $value->nc_audit_id = '';
                $value->nc_audit_form_name = '';
                
                $value->task_status_name = $value->task_status == 0 || $value->task_status == 1 ? "Pending" : ( $value->task_status == 3 ? "Hold" : "Completed" );

                if(!empty($form_data->nc_form_id)){
                    $nc_data = $this->Sitefunction->fetchData("form_via_form_sub_audits",array("nc_id"=>$value->fvf_sub_field_id,"fvf_main_audit_id" => $value->fvf_main_audit_id),"fvf_sub_audit_id");
                    $nc_form_data = $this->Sitefunction->fetchData("form_via_form_sub_forms",array("fvf_sub_form_id"=>$form_data->nc_form_id),"fvf_sub_form_name");
                         $value->nc_audit_form_name = $nc_form_data[0]->fvf_sub_form_name;
                         $value->nc_form_id = $form_data->nc_form_id;
                     
                    if(!empty($nc_data)){
                        $value->task_status_name = 'Completed';
                        $value->nc_audit_id = $nc_data[0]->fvf_sub_audit_id;
                         
                    }
                }
                else
                {
                    $value->nc_audit_id = 'NA';
                }

                $auditor_data = $this->Sitefunction->fetchData("users",array("user_id"=>$value->user_id),"firstname,lastname,user_id");
                $value->audited_by = $auditor_data ? $auditor_data[0]->firstname." ".$auditor_data[0]->lastname : "";
                
                $array_arg = array("site_id"=>$value->site_id,"plant_id"=>$value->plant_id,"area_id"=>$value->area_id,"resource_id"=>$value->resource_id);
                $infra_data = $this->FormViaFormReportModel->fvfAuditSitePlantName($array_arg);
                $value->site_name = $infra_data->site_name;
                $value->plant_name = $infra_data->plant_name;
                $value->area_name = $infra_data->area_name;
                $value->resource_name = $infra_data->resource_name;

                

                $value->approve_status_name = $value->approve_status == 0 ? 'Pending' : ($value->approve_status == 1 ? 'Approved' : 'Rejected');

                $data[] = $value;
            }
            
            return $data;

        }else{
            return array();
        }
    }
    /*@Nilesh @24/11/2023 */
    public function get_nc_data($arg){
        // print_r($arg);exit();
        $res = $this->db->query("SELECT COUNT(fvf_main_ans_id) AS nc_count ,fvf_main_field_id,DATE(created_at) AS audit_date FROM form_via_form_main_audit_answers WHERE fvf_main_form_id = ".$arg['fvf_main_form_id']." AND is_nc_marked = '1' AND YEAR(created_at) = '".$arg['year']."' AND MONTH(created_at) = '".$arg['month']."' GROUP BY fvf_main_field_id,DATE(created_at)");
        $data = $res->num_rows() > 0 ? $res->result() : array();
        $result = array();
        foreach ($data as $value) {
            $key_date = strtotime($value->audit_date)."_".$value->fvf_main_field_id;
            $result[$key_date] = $value;
        }
        return $result;
    }

    private function sqlSearchLike($value)
    {
        return $this->db->escape('%' . (string) $value . '%');
    }

}

?>